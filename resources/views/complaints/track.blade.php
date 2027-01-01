@extends('layouts.app')

@section('title', 'Cek Status Pengaduan | Pemerintah Desa Anjun')

@section('content')
<section class="track-section">
    <div class="track-container">
        <span class="track-eyebrow">LAYANAN ASPIRASI WARGA</span>
        <h1 class="track-title">Cek Status Tiket Pengaduan</h1>
        <p class="track-sub">Masukkan nomor tiket yang Anda terima saat mengirim laporan (contoh: <code>ANJ-270101-DY2K4</code>).</p>

        <form action="{{ route('complaints.track') }}" method="GET" class="track-form">
            <input
                type="text"
                name="tiket"
                value="{{ $ticket }}"
                placeholder="Masukkan Nomor Tiket..."
                required
            >
            <button type="submit">Lacak Tiket</button>
        </form>

        @if ($ticket !== '')
            @if ($complaint)
                <div class="track-card">
                    <div class="track-card-head">
                        <div>
                            <small>NOMOR TIKET</small>
                            <strong>{{ $complaint->ticket_number }}</strong>
                        </div>
                        <span class="track-badge status-{{ strtolower($complaint->status ?? 'baru') }}">
                            {{ ucfirst($complaint->status ?? 'Baru') }}
                        </span>
                    </div>

                    <div class="track-meta">
                        <div>
                            <span>Pelapor</span>
                            <strong>{{ $complaint->reporter_name ?? $complaint->name ?? '-' }}</strong>
                        </div>
                        <div>
                            <span>Kategori</span>
                            <strong>{{ $complaint->category ?? '-' }}</strong>
                        </div>
                        <div>
                            <span>Tanggal Lapor</span>
                            <strong>{{ optional($complaint->created_at)->format('d/m/Y H:i') }}</strong>
                        </div>
                    </div>

                    @if (!empty($complaint->admin_response ?? $complaint->response ?? $complaint->notes))
                        <div class="track-reply">
                            <span>Tanggapan Pemerintah Desa:</span>
                            <p>{{ $complaint->admin_response ?? $complaint->response ?? $complaint->notes }}</p>
                        </div>
                    @else
                        <p class="track-pending">Laporan Anda sudah tercatat dan sedang dalam antrean peninjauan perangkat desa.</p>
                    @endif
                </div>
            @else
                <div class="track-empty">
                    Nomor tiket <strong>{{ $ticket }}</strong> tidak ditemukan. Pastikan penulisan huruf dan tanda hubung sudah sesuai.
                </div>
            @endif
        @endif

        <div class="track-footer-link">
            Belum membuat laporan? <a href="{{ route('complaints.create') }}">Kirim Pengaduan Baru &rarr;</a>
        </div>
    </div>
</section>
@endsection