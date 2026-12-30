@extends('layouts.app')
@section('title', 'Potensi Desa')
@section('content')
<section class="page-hero">
    <p class="eyebrow light">POTENSI & KEUNGGULAN LOKAL</p>
    <h1>Potensi Desa Anjun.</h1>
    <p>Ragam warisan kerajinan, daya tarik wisata, dan peluang pengembangan ekonomi masyarakat di Kecamatan Plered, Kabupaten Purwakarta.</p>
</section>

<section class="section-wrap listing-section">
    <div class="potential-grid listing-grid">
        @forelse($potentials as $item)
            <article class="potential-card">
                <a href="{{ route('potentials.show', $item->slug) }}" class="potential-image potential-link-img">
                    @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}">
                    @else
                        <div class="image-placeholder"><span>{{ strtoupper(substr($item->title, 0, 1)) }}</span></div>
                    @endif
                    <span class="image-tag">{{ $item->category }}</span>
                </a>
                <div class="potential-body">
                    <h3><a href="{{ route('potentials.show', $item->slug) }}">{{ $item->title }}</a></h3>
                    <p>{{ $item->summary }}</p>
                    <div class="potential-footer">
                        <span class="muted-location">{{ $item->location }}</span>
                        <a href="{{ route('potentials.show', $item->slug) }}" class="inline-link">Lihat detail <span>↗</span></a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">Informasi potensi desa sedang disiapkan.</div>
        @endforelse
    </div>
</section>
@endsection