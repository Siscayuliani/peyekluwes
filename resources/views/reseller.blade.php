@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container">

        <h2 class="section-title">Mitra Peyek Luwes</h2>

        <h3 class="section-subtitle mt">Pendaftaran Ritel dan Reseller</h3>
        <div class="container testimonial-actions">
            <div id="successMessage" class="alert-success" style="display:none; position: relative; padding: 15px 40px 15px 15px; border-radius: 5px; background-color: #d4edda; color: #155724; margin-bottom: 20px;">
                ✅ Pendaftaran berhasil! Data Anda sudah terdaftar.
                <span id="closeAlert" style="position: absolute; top: 10px; right: 10px; cursor: pointer; font-weight: bold;">&times;</span>
            </div>

            <form id="testiForm" class="testi-form">
                <div class="form-grid">
                    <label>
                        Nama
                        <input type="text" id="testiName" placeholder="Nama Anda" required>
                    </label>
                    <label>
                        Nomor WhatsApp
                        <input type="text" name="whatsapp" placeholder="0812xxxxxx" required>
                    </label>
                    <label>
                    Jenis Mitra
                    <select id="testiRating" required>
                        <option value="Pilih">Pilih</option>
                        <option value="Ritel">Ritel</option>
                        <option value="Reseller">Reseller</option>
                    </select>
                </label>
                </div>
                <label>
                    Alamat
                    <textarea name="address" placeholder="Alamat lengkap" required></textarea>
                </label>
                <button type="submit" class="btn solid mt">Daftar Sekarang</button>
            </form>
        </div>
    </div>
<section>

<section class="section alt">
    <div class="container">
        <h3 class="section-subtitle mt">Daftar Reseller saat ini</h3>
        <div class="cards-grid mt">
            @foreach($resellers as $r)
                <div class="about-card">
                    <p><strong>{{ $r['name'] }}</strong></p>
                    <p>Alamat: {{ $r['address'] }}</p>
                    <a class="btn solid" target="_blank" href="https://wa.me/{{ preg_replace('/\D/', '', $r['whatsapp']) }}" target="_blank" class="btn ghost">Hubungi WA</a>
                </div>
            @endforeach
        </div>

        <h3 class="section-subtitle mt">Daftar Ritel saat ini</h3>
        <div class="cards-grid mt">
            @foreach($retails as $r)
                <div class="about-card">
                    <p><strong>{{ $r['name'] }}</strong></p>
                    <p>Alamat: {{ $r['address'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('testiForm');
        const successMessage = document.getElementById('successMessage');
        const closeAlert = document.getElementById('closeAlert');

        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault(); 

            successMessage.style.display = 'block';

            form.reset();

            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 5000);
        });

        // tombol close
        closeAlert.addEventListener('click', () => {
            successMessage.style.display = 'none';
        });
    });
</script>
@endsection