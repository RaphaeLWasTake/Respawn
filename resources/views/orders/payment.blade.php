@extends('layouts.app')
@section('title', 'Pembayaran '.$order->transaction_id.' — Respawn')
@section('content')
<section class="game-page">
    <a href="{{ route('home') }}" class="back-link">← Kembali ke katalog</a>
    @include('partials.flash')
    <div class="payment-card">
        <div class="payment-card-header">
            <div class="eyebrow">DETAIL TRANSAKSI</div>
            <h1 class="payment-title">{{ $order->game }}</h1>
            <p class="payment-player">{{ $order->package }} · {{ $order->player_id }}@if($order->server) ({{ $order->server }})@endif</p>
        </div>
        <div class="payment-card-body">
            <div class="summary-line payment-id"><span>ID transaksi</span><strong>{{ $order->transaction_id }}</strong></div>
            <div class="summary-line"><span>Email detail transaksi</span><strong>{{ $order->email }}</strong></div>
            <div class="summary-line"><span>Harga produk (belum pajak)</span><strong>Rp {{ number_format($order->original_amount, 0, ',', '.') }}</strong></div>
            <div class="summary-line"><span>Pajak 11%</span><strong>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</strong></div>
            <div class="summary-total"><span>Total pembayaran</span><strong>Rp {{ number_format($order->amount, 0, ',', '.') }}</strong></div>
            <div class="payment-qr-notice">
                <strong>Pembayaran melalui {{ $order->payment_method }}</strong>
                <p class="payment-qr-copy">Pindai kode QR demo berikut menggunakan aplikasi pembayaran pilihanmu. QR ini hanya contoh tampilan dan tidak dapat digunakan untuk membayar.</p>
            </div>
            <div class="payment-qr-container">
                <div class="demo-qr" role="img" aria-label="Kode QR demo, bukan kode pembayaran">
                    <span class="demo-qr-pattern"></span>
                    <i class="demo-qr-corner demo-qr-corner-top-left"></i>
                    <i class="demo-qr-corner demo-qr-corner-top-right"></i>
                    <i class="demo-qr-corner demo-qr-corner-bottom-left"></i>
                    <span class="demo-qr-label">DEMO</span>
                </div>
                <strong class="payment-payee">Bayar dengan {{ $order->payment_method }}</strong>
                <span class="payment-total">Total Rp {{ number_format($order->amount, 0, ',', '.') }}</span>
            </div>
            <p class="payment-warning">Jangan transfer uang sungguhan — ini hanya halaman simulasi pembayaran.</p>
        </div>
    </div>
</section>
@endsection
