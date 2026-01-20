@extends('layouts.app')

@section('content')
<section id="produk" class="section">
    @php
        $categories = collect($products)->pluck('subcategory')->filter()->unique()->values();
    @endphp
    <div class="section-title">Produk Peyek Luwes</div>
    <div class="container section-head">
        <div>
            <h2>Pilih varian andalanmu.</h2>
            <p class="muted">Cari produk dengan harga, kategori, rating, dan urutan yang kamu inginkan.</p>
        </div>
        <a class="mini-link" href="https://wa.me/6281913846514?text=Halo%20Peyek%20Luwes,%20saya%20mau%20order">Butuh rekomendasi? Chat kami →</a>
    </div>

    <div class="container filter-bar">
        <div>
            <label class="filter-label">Rentang harga (Rp)</label>
            <div class="filter-inline">
                <input type="number" id="minPrice" placeholder="Min">
                <input type="number" id="maxPrice" placeholder="Maks">
            </div>
        </div>
        <div>
            <label class="filter-label">Kategori produk</label>
            <select id="category">
                <option value="">Semua</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="filter-label">Rating</label>
            <select id="rating">
                <option value="0">Semua</option>
                <option value="1">1+</option>
                <option value="2">2+</option>
                <option value="3">3+</option>
                <option value="4">4+</option>
                <option value="4.5">4.5+</option>
                <option value="5">5</option>
            </select>
        </div>
        <div>
            <label class="filter-label">Urutkan</label>
            <select id="sort">
                <option value="terbaru">Terbaru</option>
                <option value="termurah">Termurah</option>
                <option value="termahal">Termahal</option>
                <option value="populer">Populer</option>
            </select>
        </div>
        <button class="btn solid sm" id="applyFilters">Terapkan</button>
    </div>

    <div class="container cards-grid" id="productCards"></div>
    <div class="container muted" id="emptyState" style="display:none;">Produk tidak ditemukan dengan filter ini.</div>
</section>

<script>
(() => {
    const products = @json($products);
    const cardsEl = document.querySelector('#productCards');
    const emptyEl = document.querySelector('#emptyState');
    const els = {
        min: document.querySelector('#minPrice'),
        max: document.querySelector('#maxPrice'),
        cat: document.querySelector('#category'),
        rating: document.querySelector('#rating'),
        sort: document.querySelector('#sort'),
        apply: document.querySelector('#applyFilters'),
    };

    const formatIDR = (n) => new Intl.NumberFormat('id-ID').format(n);

    const render = (items) => {
        if (!items.length) {
            cardsEl.innerHTML = '';
            emptyEl.style.display = 'block';
            return;
        }
        emptyEl.style.display = 'none';
        cardsEl.innerHTML = items.map(p => `
            <div class="card">
                <img src="${p.image}" alt="${p.name}" class="card-img">
                <div class="card-body">
                    <div class="card-title">${p.name}</div>
                    <div class="muted">${p.flavor ?? ''} • ${p.weight ?? ''}</div>
                    <p class="card-text">${p.description ?? ''}</p>
                    <div class="card-footer">
                        <div>
                            <div class="price">Rp ${formatIDR(p.price)}</div>
                            <div class="muted">⭐ ${p.rating ?? '-'} • ${p.status === 'soldout' ? 'Sold out' : 'Ready'}</div>
                        </div>
                        <div class="card-actions">
                            <a class="btn ghost sm" href="/products/${p.slug}">Detail</a>
                            <a class="btn solid sm" target="_blank" href="https://wa.me/6281913846514?text=Halo%20Peyek%20Luwes,%20saya%20mau%20order%20${encodeURIComponent(p.name)}">Order</a>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    };

    const apply = () => {
        const min = Number(els.min.value) || 0;
        const max = Number(els.max.value) || Number.MAX_SAFE_INTEGER;
        const cat = els.cat.value;
        const minRating = Number(els.rating.value) || 0;
        const sort = els.sort.value;

        let items = products.filter(p =>
            p.price >= min &&
            p.price <= max &&
            (!cat || p.subcategory === cat || p.category === cat) &&
            (p.rating ?? 0) >= minRating
        );

        const dateVal = (d) => d ? new Date(d).getTime() : 0;
        switch (sort) {
            case 'termurah': items = items.sort((a, b) => a.price - b.price); break;
            case 'termahal': items = items.sort((a, b) => b.price - a.price); break;
            case 'populer': items = items.sort((a, b) => (b.popularity ?? 0) - (a.popularity ?? 0)); break;
            default: items = items.sort((a, b) => dateVal(b.created_at) - dateVal(a.created_at)); break;
        }
        render(items);
    };

    els.apply.addEventListener('click', apply);
    apply();
})();
</script>
@endsection