<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ProdukSepatu;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman Checkout.
     */
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja kamu masih kosong.');
        }

        $metodeBayar = $request->session()->get(
            'checkout.metode_bayar',
            'transfer_bank'
        );

        $user = auth()->user();

        $total = 0;
        $totalItems = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $totalItems += $item['quantity'];
        }

        return view('customer.checkout', compact(
            'cart',
            'user',
            'total',
            'totalItems',
            'metodeBayar'
        ));
    }


    /**
     * Memperbarui nomor HP dan alamat pelanggan.
     */
    public function updateCustomerDetails(Request $request)
    {
        $validated = $request->validate([
            'no_hp' => [
                'required',
                'string',
                'max:15',
                'regex:/^[0-9+\-\s()]+$/',
            ],

            'alamat' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 15 karakter.',
            'no_hp.regex' => 'Format nomor HP tidak valid.',
            'alamat.required' => 'Alamat pengiriman wajib diisi.',
            'alamat.max' => 'Alamat maksimal 1000 karakter.',
        ]);

        auth()->user()->update([
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
        ]);

        return redirect()
            ->route('checkout')
            ->with('success', 'Data pengiriman berhasil diperbarui.');
    }


    /**
     * Menyimpan pilihan metode pembayaran sementara di Session.
     */
    public function savePaymentMethod(Request $request)
    {
        $validated = $request->validate([
            'metode_bayar' => [
                'required',
                'in:transfer_bank,ewallet,cod',
            ],
        ], [
            'metode_bayar.required' => 'Silakan pilih metode pembayaran.',
            'metode_bayar.in' => 'Metode pembayaran tidak valid.',
        ]);

        $request->session()->put(
            'checkout.metode_bayar',
            $validated['metode_bayar']
        );

        return redirect()
            ->route('checkout')
            ->with('success', 'Metode pembayaran berhasil dipilih.');
    }


    /**
     * Membuat pesanan dan menyimpan detail transaksi.
     */
    public function placeOrder(Request $request)
    {
        $user = auth()->user();

        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang belanja kamu masih kosong.');
        }

        if (empty($user->no_hp) || empty($user->alamat)) {
            return redirect()
                ->route('checkout')
                ->with('error', 'Lengkapi nomor HP dan alamat pengiriman terlebih dahulu.');
        }

        $metodeBayar = $request->session()->get('checkout.metode_bayar');

        if (!in_array($metodeBayar, [
            'transfer_bank',
            'ewallet',
            'cod',
        ], true)) {
            return redirect()
                ->route('checkout')
                ->with('error', 'Silakan pilih metode pembayaran.');
        }

        try {
            $pesananId = DB::transaction(function () use (
                $cart,
                $user,
                $metodeBayar
            ) {
                $total = 0;
                $detailProduk = [];

                // Memeriksa stok dan harga terbaru setiap produk.
                foreach ($cart as $item) {

                    $produk = ProdukSepatu::where(
                        'id_produk',
                        $item['product_id']
                    )->lockForUpdate()->first();

                    if (!$produk) {
                        throw new \RuntimeException(
                            'Salah satu produk sudah tidak tersedia.'
                        );
                    }

                    $jumlah = (int) $item['quantity'];

                    if ($jumlah < 1) {
                        throw new \RuntimeException(
                            'Jumlah produk tidak valid.'
                        );
                    }

                    if ($produk->stok < $jumlah) {
                        throw new \RuntimeException(
                            'Stok ' . $produk->nama_sepatu .
                            ' tidak mencukupi. Stok tersedia: ' .
                            $produk->stok
                        );
                    }

                    $harga = (float) $produk->harga;
                    $subtotal = $harga * $jumlah;

                    $total += $subtotal;

                    $detailProduk[] = [
                        'produk' => $produk,
                        'jumlah' => $jumlah,
                        'harga_satuan' => $harga,
                        'subtotal' => $subtotal,
                        'ukuran' => $item['size'],
                        'warna' => $item['color'],
                    ];
                }

                // Membuat data utama pesanan.
                $pesananId = DB::table('pesanan')->insertGetId([
                    'id_user' => $user->id_user,
                    'alamat_pengiriman' => $user->alamat,
                    'tgl_pesanan' => now(),
                    'total_harga' => $total,
                    'status_pengiriman' => 'Diproses',
                    'resi' => null,
                    'metode_bayar' => $metodeBayar,
                    'status_bayar' => 'Pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Menyimpan detail dan mengurangi stok.
                foreach ($detailProduk as $detail) {

                    DB::table('detail_pesanan')->insert([
                        'id_pesanan' => $pesananId,
                        'id_produk' => $detail['produk']->id_produk,
                        'ukuran' => $detail['ukuran'],
                        'warna' => $detail['warna'],
                        'jumlah' => $detail['jumlah'],
                        'harga_satuan' => $detail['harga_satuan'],
                        'subtotal' => $detail['subtotal'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $detail['produk']->decrement(
                        'stok',
                        $detail['jumlah']
                    );
                }

                return $pesananId;
            });

            // Mengosongkan keranjang setelah transaksi berhasil.
            $request->session()->forget([
                'cart',
                'checkout.metode_bayar',
            ]);

            return redirect()
                ->route('checkout.success', $pesananId)
                ->with('success', 'Pesanan berhasil dibuat.');

        } catch (\RuntimeException $e) {
            return redirect()
                ->route('checkout')
                ->with('error', $e->getMessage());
        }
    }


    /**
     * Menampilkan konfirmasi pesanan.
     */
    public function success($id)
    {
        $pesanan = DB::table('pesanan')
            ->where('id_pesanan', $id)
            ->where('id_user', auth()->user()->id_user)
            ->first();

        if (!$pesanan) {
            abort(404);
        }

        $detailPesanan = DB::table('detail_pesanan')
            ->join(
                'produk_sepatu',
                'detail_pesanan.id_produk',
                '=',
                'produk_sepatu.id_produk'
            )
            ->where('detail_pesanan.id_pesanan', $id)
            ->select(
                'detail_pesanan.*',
                'produk_sepatu.nama_sepatu'
            )
            ->get();

        return view('customer.checkout-success', compact(
            'pesanan',
            'detailPesanan'
        ));
    }


    /**
     * Membatalkan pesanan dan mengembalikan stok produk.
     *
     * Pembatalan manual hanya diperbolehkan sebelum
     * Snap Token dibuat.
     */
    public function cancelOrder($id)
    {
        try {
            DB::transaction(function () use ($id) {

                $pesanan = DB::table('pesanan')
                    ->where('id_pesanan', $id)
                    ->where('id_user', auth()->user()->id_user)
                    ->lockForUpdate()
                    ->first();

                if (!$pesanan) {
                    abort(404);
                }

                if ($pesanan->status_pengiriman === 'Dibatalkan') {
                    throw new \RuntimeException(
                        'Pesanan ini sudah dibatalkan sebelumnya.'
                    );
                }

                if (
                    $pesanan->status_bayar !== 'Pending' ||
                    $pesanan->status_pengiriman !== 'Diproses'
                ) {
                    throw new \RuntimeException(
                        'Pesanan tidak dapat dibatalkan karena sudah diproses lebih lanjut atau sudah dibayar.'
                    );
                }

                // Jika Snap Token sudah dibuat, transaksi pembayaran
                // mungkin masih aktif di Midtrans.
                if (!empty($pesanan->snap_token)) {
                    throw new \RuntimeException(
                        'Transaksi pembayaran sudah dimulai. Selesaikan atau tunggu kedaluwarsa transaksi Midtrans terlebih dahulu.'
                    );
                }

                $detailPesanan = DB::table('detail_pesanan')
                    ->where('id_pesanan', $id)
                    ->lockForUpdate()
                    ->get();

                if ($detailPesanan->isEmpty()) {
                    throw new \RuntimeException(
                        'Detail pesanan tidak ditemukan.'
                    );
                }

                // Mengembalikan stok setiap produk.
                foreach ($detailPesanan as $detail) {

                    $produk = ProdukSepatu::where(
                        'id_produk',
                        $detail->id_produk
                    )->lockForUpdate()->first();

                    if (!$produk) {
                        throw new \RuntimeException(
                            'Produk tidak ditemukan. Pengembalian stok dibatalkan.'
                        );
                    }

                    $produk->increment(
                        'stok',
                        $detail->jumlah
                    );
                }

                DB::table('pesanan')
                    ->where('id_pesanan', $id)
                    ->update([
                        'status_pengiriman' => 'Dibatalkan',
                        'updated_at' => now(),
                    ]);
            });

            return redirect()
                ->route('checkout.success', $id)
                ->with(
                    'success',
                    'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.'
                );

        } catch (\RuntimeException $e) {

            return redirect()
                ->route('checkout.success', $id)
                ->with('error', $e->getMessage());
        }
    }


    /**
     * Memulai pembayaran menggunakan Midtrans Snap.
     */
    public function payWithMidtrans($id)
    {
        $pesanan = DB::table('pesanan')
            ->where('id_pesanan', $id)
            ->where('id_user', auth()->user()->id_user)
            ->first();

        if (!$pesanan) {
            abort(404);
        }

        // COD tidak menggunakan Midtrans.
        if ($pesanan->metode_bayar === 'cod') {
            return redirect()
                ->route('checkout.success', $id)
                ->with('error', 'Pesanan COD tidak memerlukan pembayaran Midtrans.');
        }

        if ($pesanan->status_pengiriman === 'Dibatalkan') {
            return redirect()
                ->route('checkout.success', $id)
                ->with('error', 'Pesanan yang sudah dibatalkan tidak dapat dibayar.');
        }

        if ($pesanan->status_bayar === 'Lunas') {
            return redirect()
                ->route('checkout.success', $id)
                ->with('success', 'Pesanan ini sudah dibayar.');
        }

        // Jika Snap Token sudah tersedia, gunakan token yang sama.
        if (!empty($pesanan->snap_token)) {
            return redirect()->route('checkout.success', $id);
        }

        try {
            // Memastikan konfigurasi Midtrans tersedia.
            $serverKey = config('services.midtrans.server_key');

            if (empty($serverKey)) {
                throw new \RuntimeException(
                    'Midtrans Server Key belum dikonfigurasi.'
                );
            }

            Config::$serverKey = $serverKey;
            Config::$isProduction = (bool) config(
                'services.midtrans.is_production'
            );
            Config::$isSanitized = true;
            Config::$is3ds = true;

            // Mengambil detail produk pesanan.
            $details = DB::table('detail_pesanan')
                ->join(
                    'produk_sepatu',
                    'detail_pesanan.id_produk',
                    '=',
                    'produk_sepatu.id_produk'
                )
                ->where('detail_pesanan.id_pesanan', $id)
                ->select(
                    'detail_pesanan.*',
                    'produk_sepatu.nama_sepatu'
                )
                ->get();

            if ($details->isEmpty()) {
                throw new \RuntimeException(
                    'Detail pesanan tidak ditemukan.'
                );
            }

            $itemDetails = [];
            $totalItem = 0;

            foreach ($details as $item) {

                $harga = (int) round($item->harga_satuan);
                $jumlah = (int) $item->jumlah;

                $itemDetails[] = [
                    'id' => (string) $item->id_produk,
                    'price' => $harga,
                    'quantity' => $jumlah,
                    'name' => substr($item->nama_sepatu, 0, 50),
                ];

                $totalItem += $harga * $jumlah;
            }

            $totalPesanan = (int) round($pesanan->total_harga);

            // Memastikan total item sama dengan total pesanan.
            if ($totalItem !== $totalPesanan) {
                throw new \RuntimeException(
                    'Total detail produk tidak sama dengan total pesanan.'
                );
            }

            // ID transaksi unik dan maksimal 50 karakter.
            $orderId = 'STEPUP-' . $pesanan->id_pesanan;

            $user = auth()->user();

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $totalPesanan,
                ],

                'item_details' => $itemDetails,

                'customer_details' => [
                    'first_name' => $user->nama,
                    'email' => $user->email,
                    'phone' => $user->no_hp,
                ],
            ];

            // Meminta Snap Token ke Midtrans.
            $snapToken = Snap::getSnapToken($params);

            if (empty($snapToken)) {
                throw new \RuntimeException(
                    'Midtrans tidak memberikan Snap Token.'
                );
            }

            // Menyimpan ID transaksi dan Snap Token.
            DB::table('pesanan')
                ->where('id_pesanan', $id)
                ->where('id_user', $user->id_user)
                ->whereNull('snap_token')
                ->update([
                    'midtrans_order_id' => $orderId,
                    'snap_token' => $snapToken,
                    'updated_at' => now(),
                ]);

            return redirect()
                ->route('checkout.success', $id)
                ->with('success', 'Pembayaran berhasil disiapkan. Silakan lanjutkan pembayaran.');

        } catch (\Throwable $e) {

            Log::error('Midtrans Snap Token Error', [
                'pesanan_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('checkout.success', $id)
                ->with(
                    'error',
                    'Gagal menghubungkan pembayaran ke Midtrans. Silakan coba kembali.'
                );
        }
    }


    /**
     * Menerima dan memverifikasi notifikasi pembayaran Midtrans.
     */
    public function handleNotification(Request $request)
    {
        $notification = $request->all();

        $orderId = $notification['order_id'] ?? '';
        $statusCode = (string) ($notification['status_code'] ?? '');
        $grossAmount = $notification['gross_amount'] ?? '';
        $signatureKey = $notification['signature_key'] ?? '';

        if (
            empty($orderId) ||
            empty($statusCode) ||
            empty($grossAmount) ||
            empty($signatureKey)
        ) {
            return response()->json([
                'message' => 'Data notifikasi tidak lengkap.',
            ], 400);
        }

        // Memastikan Signature Secret Key tersedia.
        $signatureSecret = config(
            'services.midtrans.signature_key'
        );

        if (empty($signatureSecret)) {
            Log::error('Midtrans Signature Secret Key belum dikonfigurasi.');

            return response()->json([
                'message' => 'Konfigurasi signature tidak tersedia.',
            ], 500);
        }

        // Verifikasi signature dari Midtrans.
        $signatureInput =
            $orderId .
            $statusCode .
            $grossAmount .
            $signatureSecret;

        $expectedSignature = hash('sha512', $signatureInput);

        if (!hash_equals($expectedSignature, $signatureKey)) {

            Log::warning('Midtrans notification signature tidak valid.', [
                'order_id' => $orderId,
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        try {

            DB::transaction(function () use (
                $notification,
                $orderId,
                $grossAmount
            ) {

                // Mengunci pesanan agar tidak diproses bersamaan.
                $pesanan = DB::table('pesanan')
                    ->where('midtrans_order_id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if (!$pesanan) {
                    throw new \RuntimeException(
                        'Pesanan tidak ditemukan.'
                    );
                }

                // Memeriksa nominal pembayaran.
                if (
                    (int) round((float) $grossAmount) !==
                    (int) round((float) $pesanan->total_harga)
                ) {
                    throw new \RuntimeException(
                        'Nominal pembayaran tidak sesuai.'
                    );
                }

                $transactionStatus =
                    $notification['transaction_status'] ?? '';

                $fraudStatus =
                    $notification['fraud_status'] ?? '';

                // Pembayaran berhasil.
                $isPaid =
                    $transactionStatus === 'settlement' ||
                    (
                        $transactionStatus === 'capture' &&
                        $fraudStatus === 'accept'
                    );

                if ($isPaid) {

                    // Jika pesanan sudah dibatalkan, perlu pemeriksaan admin.
                    // Jangan otomatis mengaktifkan pesanan kembali.
                    if ($pesanan->status_pengiriman === 'Dibatalkan') {

                        DB::table('pesanan')
                            ->where('id_pesanan', $pesanan->id_pesanan)
                            ->update([
                                'status_bayar' => 'Perlu Pemeriksaan',
                                'updated_at' => now(),
                            ]);

                        Log::warning(
                            'Pembayaran diterima untuk pesanan yang sudah dibatalkan.',
                            [
                                'order_id' => $orderId,
                            ]
                        );

                        return;
                    }

                    // Notifikasi berhasil yang berulang tidak mengubah apa pun.
                    if ($pesanan->status_bayar === 'Lunas') {
                        return;
                    }

                    if (
                        (string) ($notification['status_code'] ?? '') !== '200'
                    ) {
                        throw new \RuntimeException(
                            'Status kode pembayaran tidak valid.'
                        );
                    }

                    DB::table('pesanan')
                        ->where('id_pesanan', $pesanan->id_pesanan)
                        ->update([
                            'status_bayar' => 'Lunas',
                            'updated_at' => now(),
                        ]);

                    return;
                }

                // Pembayaran masih menunggu.
                if ($transactionStatus === 'pending') {
                    return;
                }

                // Pembayaran ditolak, dibatalkan, atau kedaluwarsa.
                if (in_array($transactionStatus, [
                    'deny',
                    'cancel',
                    'expire',
                ], true)) {

                    // Jangan mengembalikan stok dua kali.
                    if (
                        $pesanan->status_pengiriman === 'Dibatalkan'
                    ) {
                        return;
                    }

                    // Pesanan yang sudah lunas tidak boleh dibatalkan.
                    if ($pesanan->status_bayar === 'Lunas') {
                        return;
                    }

                    $detailPesanan = DB::table('detail_pesanan')
                        ->where('id_pesanan', $pesanan->id_pesanan)
                        ->lockForUpdate()
                        ->get();

                    if ($detailPesanan->isEmpty()) {
                        throw new \RuntimeException(
                            'Detail pesanan tidak ditemukan.'
                        );
                    }

                    // Mengembalikan stok produk satu kali.
                    foreach ($detailPesanan as $detail) {

                        $produk = ProdukSepatu::where(
                            'id_produk',
                            $detail->id_produk
                        )->lockForUpdate()->first();

                        if (!$produk) {
                            throw new \RuntimeException(
                                'Produk tidak ditemukan saat mengembalikan stok.'
                            );
                        }

                        $produk->increment(
                            'stok',
                            $detail->jumlah
                        );
                    }

                    // Menandai pesanan dibatalkan.
                    DB::table('pesanan')
                        ->where('id_pesanan', $pesanan->id_pesanan)
                        ->update([
                            'status_bayar' => 'Gagal',
                            'status_pengiriman' => 'Dibatalkan',
                            'updated_at' => now(),
                        ]);
                }

            });

            return response()->json([
                'message' => 'Notifikasi berhasil diproses.',
            ], 200);

        } catch (\Throwable $e) {

            Log::error('Midtrans Notification Error', [
                'order_id' => $orderId,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memproses notifikasi.',
            ], 500);
        }
    }
}
