@extends('layouts.app')

@section('title', 'Pengaduan')

@section('content')
<section class="page-hero complaint-hero">
    <div class="section-kicker light">KANAL ASPIRASI MASYARAKAT</div>
    <h1>Suara warga,<br>perhatian desa.</h1>
    <p>Gunakan formulir ini untuk menyampaikan pengaduan, masukan, atau informasi kepada Pemerintah Desa Anjun.</p>
</section>

<section class="section-wrap form-section">
    <div class="form-intro">
        <div class="section-kicker">FORM PENGADUAN</div>
        <h2>Sampaikan laporan Anda.</h2>
        <p>Isi informasi dengan jelas agar dapat ditindaklanjuti oleh perangkat desa. Hindari mengirimkan data pribadi yang tidak diperlukan.</p>

        <div class="privacy-note">
            <strong>Perlu diketahui</strong>
            <span>Pengaduan akan diterima oleh pengelola desa. Jangan mengirimkan informasi darurat melalui formulir ini.</span>
        </div>

        <div class="privacy-note" style="margin-top: 14px; border-left: 3px solid #1f6f50;">
            <strong>Sudah pernah mengirim laporan?</strong>
            <span>Pantau perkembangan laporan Anda menggunakan nomor tiket pengaduan.</span>
            <a href="{{ route('complaints.track') }}" class="inline-link" style="display: inline-flex; margin-top: 10px; font-weight: 600; color: #1f6f50;">
                Cek status tiket pengaduan <span>↗</span>
            </a>
        </div>
    </div>

    <form class="public-form" method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-row">
            <label>
                Nama lengkap <em>*</em>
                <input name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Masukkan nama Anda">
                @error('name')<small class="error">{{ $message }}</small>@enderror
            </label>
            <label>
                Nomor telepon / WhatsApp <em>*</em>
                <input name="phone" value="{{ old('phone') }}" required maxlength="30" placeholder="08xxxxxxxxxx">
                @error('phone')<small class="error">{{ $message }}</small>@enderror
            </label>
        </div>

        <label>
            Kategori pengaduan <em>*</em>
            <select name="category" required>
                <option value="">Pilih kategori pengaduan</option>
                @foreach(['Pelayanan', 'Infrastruktur', 'Kebersihan', 'Keamanan', 'Lingkungan', 'Lainnya'] as $category)
                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')<small class="error">{{ $message }}</small>@enderror
        </label>

        <label>
            Isi pengaduan <em>*</em>
            <textarea name="message" required minlength="10" maxlength="3000" rows="6" placeholder="Ceritakan pengaduan atau informasi secara jelas...">{{ old('message') }}</textarea>
            @error('message')<small class="error">{{ $message }}</small>@enderror
        </label>

        <label>
            Lampiran <span class="optional">(opsional)</span>
            <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf">
            <small class="field-help">Format JPG, PNG, atau PDF. Maksimal 3 MB.</small>
            @error('attachment')<small class="error">{{ $message }}</small>@enderror
        </label>

        <button class="btn btn-primary" type="submit">Kirim Pengaduan <span>↗</span></button>
    </form>
</section>
@endsection