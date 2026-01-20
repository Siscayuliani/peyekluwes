@extends('layouts.app')

@section('content')
<section id="beranda" class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <h1>Kriuk gurih yang ramah kantong, <span class="accent">teman semua momen</span>.</h1>
            <p class="lead">Dari cemilan santai sampai hampers kantor, Peyek Luwes siap hadir dengan tekstur tipis, tidak gampang remuk, dan rasa rempah yang pas.</p>
            <div class="hero-actions">
                <a class="btn solid" href="{{ route('featured-products.index') }}">Lihat Produk</a>
            </div>
            <div class="meta">
                <div><strong>5000+</strong><span>pack terjual</span></div>
                <div><strong>4.9/5</strong><span>rating pelanggan</span></div>
                <div><strong>Tersebar</strong><span>Surabaya Raya</span></div>
            </div>
        </div>
        <div class="hero-media">
            <div class="hero-card">
                <img src="https://down-id.img.susercontent.com/file/id-11134207-7r990-ltb1ixurk0al57.webp" alt="Peyek Luwes" class="card-img">
                <div class="card-overlay">
                    <div>
                        <div class="card-title">Peyek Kacang Ijo</div>
                        <div class="card-sub">Dari kacang ijo pilihan</div>
                    </div>
                    <div class="badge">Produk Terlaris</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section alt">
    <div class="section-title">Tentang Kami</div>
    <p> </P>
    <div class="container about-grid">
        <div>
            <p class="lead">Peyek Luwes adalah UMKM lokal yang memproduksi dan menjual berbagai macam keripik peyek khas Gresik dengan cita rasa gurih dan renyah. Dibuat dari bahan pilihan dan resep tradisional, setiap peyek kami diolah secara higienis untuk menjaga kualitas dan rasa.</p>
            <p class="lead">Kami menghadirkan beragam varian peyek yang cocok dinikmati kapan saja, baik sebagai camilan maupun pelengkap hidangan. Peyek Luwes berkomitmen menghadirkan produk berkualitas dengan rasa khas lokal yang selalu luwes di lidah.</p>
        </div>
        <div class="about-card">
            <div class="about-title">Kenapa Namanya Peyek Luwes?</div>
            <p class="lead">Karena kami visi kami adalah agar peyek menjadi camilan di setiap saat, kapanpun, dan dimanapun. Bisa jadi camilan teman ngeteh, lauk dadakan, atau oleh-oleh.</p>
            <ul class="list">
                <li>Diproses harian, digoreng dengan minyak berkualitas tinggi</li>
                <li>Rasa konsisten, tanpa bahan pengawet</li>
                <li>Packaging rapi & cocok untuk oleh-oleh</li>
            </ul>
        </div>
    </div>
</section>

<section id="produk-unggulan-home" class="section">
    <div class="section-title">Produk Unggulan</div>
    <div class="container section-head">
        <div>
            <h2>Pilih varian andalanmu.</h2>
            <p class="muted">Produk terbaik kami, siap menemani momenmu.</p>
        </div>
        <a class="btn solid" href="{{ route('featured-products.index') }}">Lihat semua produk</a>
    </div>

    <div class="container cards-grid">
        @foreach ($products->take(4) as $p)
            <div class="card">
                <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="card-img">
                <div class="card-body">
                    <div class="card-title">{{ $p['name'] }}</div>
                    <div class="muted">{{ $p['flavor'] ?? '' }} • {{ $p['weight'] ?? '' }}</div>
                    <p class="card-text">{{ $p['description'] ?? '' }}</p>
                    <div class="card-footer">
                        <div>
                            <div class="price">Rp {{ number_format($p['price'], 0, ',', '.') }}</div>
                            <div class="muted">⭐ {{ $p['rating'] ?? '-' }} • {{ $p['status'] === 'soldout' ? 'Sold out' : 'Ready' }}</div>
                        </div>
                        <div class="card-actions">
                            <a class="btn ghost sm" href="/products/{{ $p['slug'] }}">Detail</a>
                            <a class="btn solid sm" target="_blank" href="https://wa.me/6281913846514?text=Halo%20Peyek%20Luwes,%20saya%20mau%20order%20{{ urlencode($p['name']) }}">Order</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section id="cara-order" class="section alt">
    <div class="section-title">Cara Order</div>
    <div class="container section-head">
        <div>
            <h2>Order dengan mudah, jelas, dan anti ribet</h2>
            <p class="muted">melalui berbagai e-commerce Peyek Luwes atau hubungi langsung ownernya dengan cara:</p>
        </div>
    </div>
    <div class="container steps">
        <div class="step">
            <div class="step-number">1</div>
            <div>
                <div class="step-title">Lihat Produk</div>
                <p class="muted">Masuk ke menu Produk dan lihat produk apa saja yang tersedia.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-number">2</div>
            <div>
                <div class="step-title">Masuk e-commerce</div>
                <p class="muted">Pilih e-commerce yang paling cocok denganmu atau pesan via Whatsapp.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <div>
                <div class="step-title">Pilih Produk</div>
                <p class="muted">Pilih produk apa saja yang ingin kamu beli, beli sebanyak-banyaknya yaaa.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-number">4</div>
            <div>
                <div class="step-title">Selesaikan Pembelian</div>
                <p class="muted">Selesaikan pembelian kamu dengan mengikuti step by step yang ada di setiap e-commerce.</p>
            </div>
        </div>
        <div class="step">
            <div class="step-number">5</div>
            <div>
                <div class="step-title">Dikirim</div>
                <p class="muted">Jika sudah selesai melakukan seluruh step byu step, maka produk kamu langsung akan dikirim oleh owener.</p>
            </div>
        </div>
    </div>
    <div class="container">
        <p>e-commerce yang bisa kamu akses:</p>
    </div>
    <div class="container section-head">
        <div>
            <a class="btn ghost" style="--btn-ghost-color: #25D366" href="https://wa.me/6281913846514" target="_blank">
                <img src="https://pngimg.com/uploads/whatsapp/whatsapp_PNG21.png" alt="WhatsApp Logo">Order via WhatsApp</a>
        </div>
        <div>
            <a class="btn ghost" style="--btn-ghost-color: #DD2A7B" href="https://www.instagram.com/luwesgiri.snack/" target="_blank">
                <img src="https://i.pinimg.com/736x/19/42/d5/1942d5deb0f788e6228054cd92767ff6.jpg" alt="Instagram Logo">Order via Instagram</a>
        </div>
        <div>
            <a class="btn ghost" style="--btn-ghost-color: #000000" href="https://www.tiktok.com/@luwesgiri.snack?_r=1&_t=ZS-93BSR34gmKP" target="_blank">
                <img src="https://i.pinimg.com/736x/4a/5b/c3/4a5bc3e4077e343d5c249e6c60f3d1c2.jpg" alt="TikTok Logo">Order via Tiktok</a>
        </div>
        <div>
            <a class="btn ghost" style="--btn-ghost-color: #EE4D2D" href="https://shopee.co.id/luwesgiri.snack?entryPoint=ShopBySearch&searchKeyword=luwesgiri.snack" target="_blank">
                <img src="https://i.pinimg.com/1200x/2b/a1/5b/2ba15b21e397a2e9e4f92422b4518604.jpg" alt="Shopee Logo">Order via Shopee</a>
        </div>
        <div>
            <a class="btn ghost" style="--btn-ghost-color: #00AB55" href="https://www.tokopedia.com/luwes-giri-snack" target="_blank">
                <img src="https://i.pinimg.com/1200x/b7/12/16/b71216d70f75db6cf218bb1949bacf76.jpg" alt="Tokopedia Logo">Order via Tokopedia</a>
        </div>
    </div>
</section>

<section id="pengiriman" class="section">
    <div class="section-title">Pengiriman dan Pembayaran</div>
    <div class="container logistics">
        <div class="logistics-card">
            <h2>Kurir favorit, sampai cepat.</h2>
            <p class="lead">{{ $shipping['eta'] }}</p>
            <p class="muted">{{ $shipping['note'] }}</p>
            <div class="couriers">
                @foreach ($shipping['couriers'] as $courier)
                    <button class="chip ship-chip" data-courier="{{ $courier }}">{{ $courier }}</button>
                @endforeach
            </div>
        </div>
        <div class="logistics-card">
            <h2>Metode Pembayaran</h2>
            <ul class="list">
                <li>Transfer bank: BCA, BRI, SeaBank</li>
                <li>E-wallet: OVO, DANA, Shopee-Pay</li>
                <li>COD: area Surabaya Raya (instan/same day)</li>
            </ul>
        </div>
    </div>
</section>

<section id="testimoni" class="section alt">
    <div class="section-title">Testimoni</div>
    <div class="container section-head">
        <div>
            <h2>Kepercayaan pelanggan nomor satu</h2>
            <p class="muted">untuk menjaga kepercayaan pelanggan, anda bisa memberikan testimoni kepada kami</p>
        </div>
    </div>
    <div class="container testimonial-actions">
        <form id="testiForm" class="testi-form">
            <div class="form-grid">
                <label>
                    Nama
                    <input type="text" id="testiName" placeholder="Nama Anda" required>
                </label>
                <label>
                    Rating
                    <select id="testiRating" required>
                        <option value="" disabled selected>Beri Rating</option>
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                    </select>
                </label>
            </div>
            <label>
                Testimoni
                <textarea id="testiQuote" rows="3" placeholder="Bagikan pengalaman Anda..." required></textarea>
            </label>
            <label>
                Upload Gambar (opsional)
                <input type="file" id="testiImage" accept="image/*">
            </label>
            <button type="submit" class="btn solid sm">Kirim Testimoni</button>
        </form>
    </div>
    <div class="container testimonial-grid" id="testiList"></div>
</section>
    <div class="container testimonial-grid" id="testiList"></div>
</section>

<section id="kebijakan" class="section alt">
    <div class="section-title">Kebijakan</div>
    <p> </P>
    <div class="container about-grid">
        <div>
            <h2>Privasi & Pengembalian.</h2>
            <p class="muted">Kami menjaga data pelanggan dan menjamin produk sampai dengan aman.</p>
            <ul class="list">
                <li>Data hanya dipakai untuk pengiriman & invoice.</li>
                <li>Jika produk rusak saat tiba, foto + kirim dalam 24 jam untuk klaim.</li>
                <li>Refund/retur sesuai bukti resi & foto kerusakan.</li>
            </ul>
        </div>
        <div class="about-card" id="syarat">
            <div class="about-title">Syarat & Ketentuan</div>
            <ul class="list">
                <li>Pembayaran lunas sebelum pengiriman (kecuali COD).</li>
                <li>Estimasi pengiriman mengikuti kurir yang dipilih.</li>
                <li>Harga dapat berubah mengikuti bahan baku, diinformasikan sebelumnya.</li>
            </ul>
        </div>
    </div>
</section>

<section id="kontak" class="section contact">
    <div class="container contact-grid">
        <div>
            <h2>Butuh bantuan cepat?</h2>
            <p class="lead">Langsung hubungi kami paada kontak berikut</p>
            <div class="contact-actions">
                <a class="btn solid" target="_blank" href="https://wa.me/81913846514?text=Halo%20Peyek%20Luwes">WhatsApp</a>
            </div>
            <p class="lead">Tim CS kami aktif pada 08.00 - 21.00 WIB</p>
        </div>
        <div class="contact-card">
            <div class="about-title">Lokasi & Kontak</div>
            <p>Lokasi: Jalan Sunan Prapen Gang IV, Pendukuhan, Desa Klangonan, Kecamatan Kebomas, Kabupaten Gresik, Jawa Timur</p>
            <div class="about-title">Kontak</div>
            <p>Instagram/TikTok: @luwesgiri.snack</p>
        </div>
    </div>
</section>
<script>
    (() => {
        const products = @json($products);
        let testimonials = @json($testimonials);
        
        console.log('Products loaded:', products.length);
        console.log('Testimonials loaded:', testimonials);
        
        const cardsEl = document.querySelector('#productCards');
        const emptyEl = document.querySelector('#emptyState');
        const els = {
            min: document.querySelector('#minPrice'),
            max: document.querySelector('#maxPrice'),
            cat: document.querySelector('#category'),
            rating: document.querySelector('#rating'),
            stock: document.querySelector('#inStock'),
            sort: document.querySelector('#sort'),
            apply: document.querySelector('#applyFilters'),
        };
        const testiList = document.querySelector('#testiList');
        const testiForm = document.querySelector('#testiForm');
        const testiName = document.querySelector('#testiName');
        const testiRating = document.querySelector('#testiRating');
        const testiQuote = document.querySelector('#testiQuote');
        const testiImage = document.querySelector('#testiImage');

        const formatIDR = (n) => new Intl.NumberFormat('id-ID').format(n);

        // Fungsi render products
        const render = (items) => {
            if (!cardsEl) return;
            
            if (!items.length) {
                cardsEl.innerHTML = '';
                if (emptyEl) emptyEl.style.display = 'block';
                return;
            }
            if (emptyEl) emptyEl.style.display = 'none';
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
                                <a class="btn solid sm" target="_blank" href="https://wa.me/81913846514?text=Halo%20Peyek%20Luwes,%20saya%20mau%20order%20${encodeURIComponent(p.name)}">Order</a>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        };

        // Fungsi apply filter
        const apply = () => {
            if (!els.apply) return;
            
            const min = Number(els.min?.value) || 0;
            const max = Number(els.max?.value) || Number.MAX_SAFE_INTEGER;
            const cat = els.cat?.value;
            const minRating = Number(els.rating?.value) || 0;
            const inStock = els.stock?.checked;
            const sort = els.sort?.value;

            let items = products.filter(p =>
                p.price >= min &&
                p.price <= max &&
                (!cat || p.subcategory === cat || p.category === cat) &&
                (p.rating ?? 0) >= minRating &&
                (!inStock || (p.status ?? '') !== 'soldout')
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

        if (els.apply) {
            els.apply.addEventListener('click', apply);
            apply();
        }

        // ============================================
        // BAGIAN TESTIMONI
        // ============================================
        
        // Fungsi render testimoni
        const renderTesti = () => {
            console.log('🔄 Rendering testimonials...', testimonials);
            
            if (!testiList) {
                console.warn('⚠️ Element #testiList tidak ditemukan');
                return;
            }
            
            if (!testimonials || testimonials.length === 0) {
                testiList.innerHTML = '<div style="text-align: center; padding: 3rem; color: #999;"><p>Belum ada testimoni. Jadilah yang pertama memberikan testimoni! 🌟</p></div>';
                console.log('ℹ️ Tidak ada testimoni untuk ditampilkan');
                return;
            }
            
            testiList.innerHTML = testimonials.map(t => `
                <div class="testimonial-card">
                    ${t.image ? `<img src="${t.image}" alt="Foto ${t.name}" class="testimonial-image">` : ''}
                    <div class="stars">${'★'.repeat(Math.round(t.rating ?? 5))}</div>
                    <p class="quote">"${t.quote ?? ''}"</p>
                    <div class="name">${t.name ?? 'Anonim'}</div>
                </div>
            `).join('');
            
            console.log('✅ Berhasil render', testimonials.length, 'testimoni');
        };

        // Handle upload gambar dan preview
        if (testiImage) {
            testiImage.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (!file) return;
                
                // Validasi tipe file
                if (!file.type.startsWith('image/')) {
                    alert('⚠️ File harus berupa gambar (JPG, PNG, dll)');
                    testiImage.value = '';
                    return;
                }
                
                // Validasi ukuran file (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('⚠️ Ukuran gambar maksimal 5MB');
                    testiImage.value = '';
                    return;
                }
                
                console.log('📷 Gambar dipilih:', file.name, '(' + (file.size / 1024).toFixed(2) + ' KB)');
            });
        }

        // Handle submit form testimoni
        if (testiForm) {
            testiForm.addEventListener('submit', (e) => {
                e.preventDefault();
                
                const name = (testiName?.value || 'Anonim').trim();
                const rating = Number(testiRating?.value) || 5;
                const quote = (testiQuote?.value || '').trim();
                const imageFile = testiImage?.files[0];
                
                if (!quote) {
                    alert('⚠️ Mohon isi testimoni Anda terlebih dahulu');
                    return;
                }
                
                // Fungsi untuk menambahkan testimoni
                const addTestimonial = (imageDataUrl = null) => {
                    const newTestimonial = { 
                        name, 
                        rating, 
                        quote,
                        image: imageDataUrl // Bisa null jika tidak ada gambar
                    };
                    
                    console.log('➕ Menambah testimoni baru:', newTestimonial);
                    
                    testimonials.unshift(newTestimonial);
                    renderTesti();
                    testiForm.reset();
                    
                    testiList.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    alert('🎉 Terima kasih atas testimoni Anda!');
                };
                
                // Jika ada gambar, convert ke base64
                if (imageFile) {
                    const reader = new FileReader();
                    
                    reader.onload = (event) => {
                        const imageDataUrl = event.target.result;
                        console.log('📷 Gambar berhasil diupload');
                        addTestimonial(imageDataUrl);
                    };
                    
                    reader.onerror = () => {
                        console.error('❌ Gagal membaca gambar');
                        alert('⚠️ Gagal mengupload gambar. Testimoni akan ditambahkan tanpa gambar.');
                        addTestimonial(null);
                    };
                    
                    reader.readAsDataURL(imageFile);
                } else {
                    // Tidak ada gambar
                    addTestimonial(null);
                }
            });
            
            console.log('✅ Event listener form testimoni berhasil ditambahkan');
        } else {
            console.warn('⚠️ Form testimoni (#testiForm) tidak ditemukan');
        }

        // Panggil render testimoni saat halaman dimuat
        if (testiList) {
            renderTesti();
        }

    })();
</script>
@endsection