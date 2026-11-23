@extends('layouts.app')
@section('title', 'Pembayaran '.$order->transaction_id.' — Respawn')
@section('content')
<section class="game-page">
    <a href="{{ route('home') }}" class="back-link">← Kembali ke katalog</a>
    @include('partials.flash')
    <div style="max-width:760px;margin:20px auto;background:#17171b;border:1px solid #303037;border-radius:10px;overflow:hidden">
        <div style="padding:24px 28px;background:#1d1d22;border-bottom:1px solid #303037">
            <div class="eyebrow">DETAIL TRANSAKSI</div>
            <h1 style="font-family:'Space Grotesk',sans-serif;font-size:25px;margin:10px 0">{{ $order->game }}</h1>
            <p style="color:#aaaab3;margin:0">{{ $order->package }} · {{ $order->player_id }}@if($order->server) ({{ $order->server }})@endif</p>
        </div>
        <div style="padding:24px 28px">
            <div class="summary-line" style="padding-top:0"><span>ID transaksi</span><strong>{{ $order->transaction_id }}</strong></div>
            <div class="summary-line"><span>Email detail transaksi</span><strong>{{ $order->email }}</strong></div>
            <div class="summary-line"><span>Harga produk (belum pajak)</span><strong>Rp {{ number_format($order->original_amount, 0, ',', '.') }}</strong></div>
            <div class="summary-line"><span>Pajak 11%</span><strong>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</strong></div>
            <div class="summary-total"><span>Total pembayaran</span><strong>Rp {{ number_format($order->amount, 0, ',', '.') }}</strong></div>
            <div style="margin-top:24px;padding:15px 17px;border-radius:7px;background:#202124;color:#ddd">
                <strong>Pembayaran melalui {{ $order->payment_method }}</strong>
                <p style="color:#a5a5ae;font-size:12px;line-height:1.6;margin:8px 0 0">Pindai kode QR demo berikut menggunakan aplikasi pembayaran pilihanmu. QR ini hanya contoh tampilan dan tidak dapat digunakan untuk membayar.</p>
            </div>
            <div style="display:grid;place-items:center;padding:24px 0 10px">
                <div role="img" aria-label="Kode QR demo, bukan kode pembayaran" style="width:230px;height:230px;padding:18px;border:12px solid #fff;border-radius:18px;background-color:#fff;background-image:repeating-conic-gradient(#101013 0% 25%,#fff 0% 50%);background-size:18px 18px;position:relative">
                    <span style="position:absolute;inset:18px;background:repeating-conic-gradient(#101013 0% 25%,transparent 0% 50%);background-size:13px 13px"></span>
                    <i style="position:absolute;z-index:1;left:8px;top:8px;width:43px;height:43px;border:8px solid #101013;background:#fff;box-shadow:0 0 0 5px #fff"></i>
                    <i style="position:absolute;z-index:1;right:8px;top:8px;width:43px;height:43px;border:8px solid #101013;background:#fff;box-shadow:0 0 0 5px #fff"></i>
                    <i style="position:absolute;z-index:1;left:8px;bottom:8px;width:43px;height:43px;border:8px solid #101013;background:#fff;box-shadow:0 0 0 5px #fff"></i>
                    <span style="position:absolute;z-index:2;inset:auto 0 92px;text-align:center;background:#fff;color:#b00020;font-size:11px;font-weight:700">DEMO</span>
                </div>
                <strong style="margin-top:17px">Bayar dengan {{ $order->payment_method }}</strong>
                <span style="color:#92929f;font-size:11px;margin-top:5px">Total Rp {{ number_format($order->amount, 0, ',', '.') }}</span>
            </div>
            <p style="text-align:center;color:#ffca7a;font-size:11px;margin:10px 0 0">Jangan transfer uang sungguhan — ini hanya halaman simulasi pembayaran.</p>
        </div>
    </div>
</section>
@endsection
