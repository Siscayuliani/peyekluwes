@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container product-detail">
        <div class="product-media">
            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="hero-img">
            <div class="thumbs">
                @foreach ($product['gallery'] as $photo)
                    <img src="{{ $photo }}" alt="{{ $product['name'] }}" class="thumb">
                @endforeach
            </div>
        </div>
        <div class="product-info">
            <p class="pill">Detail Produk</p>
            <h1>{{ $product['name'] }}</h1>
            <p class="lead">{{ $product['description'] }}</p>
            <div class="price">Rp {{ number_format($product['price'], 0, ',', '.') }}</div>
            <ul class="list">
                <li>Berat: {{ $product['weight'] }}</li>
                <li>Rasa/varian: {{ $product['flavor'] }}</li>
                <li>Bahan: {{ $product['ingredients'] }}</li>
            </ul>
            <div class="product-actions">
                <a class="btn solid" target="_blank" href="https://wa.me/6281234567890?text=Halo%20Peyek%20Luwes,%20saya%20mau%20order%20{{ urlencode($product['name']) }}">Order via WhatsApp</a>
                <a class="btn ghost" href="{{ route('featured-products.index') }}">Kembali ke katalog</a>
            </div>
            <div class="info-box">
                <div class="info-title">Cara pemesanan cepat</div>
                <ol class="list num">
                    <li>Kirim pesan WA dengan format: Nama - Varian - Jumlah - Alamat.</li>
                    <li>Pilih pengiriman (instan / reguler) & pembayaran.</li>
                    <li>Tunggu konfirmasi total & jadwal kirim.</li>
                </ol>
            </div>
        </div>
    </div>
</section>
@endsection