<h1>Detail transaksi Respawn</h1>
<p>Pesanan kamu sudah dibuat dan menunggu pembayaran.</p>
<p><strong>ID transaksi:</strong> {{ $order->transaction_id }}</p>
<p><strong>Game:</strong> {{ $order->game }} — {{ $order->package }}</p>
<p><strong>ID akun:</strong> {{ $order->player_id }}@if($order->server) ({{ $order->server }})@endif</p>
<p><strong>Metode pembayaran:</strong> {{ $order->payment_method }}</p>
<p><strong>Harga produk (belum pajak):</strong> Rp {{ number_format($order->original_amount, 0, ',', '.') }}</p>
<p><strong>Pajak (11%):</strong> Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</p>
<p><strong>Total pembayaran:</strong> Rp {{ number_format($order->amount, 0, ',', '.') }}</p>
<p><a href="{{ $paymentUrl }}">Lihat detail dan instruksi pembayaran demo</a></p>
<p>QR pada halaman tersebut hanya contoh tampilan, bukan kode pembayaran yang dapat digunakan.</p>
