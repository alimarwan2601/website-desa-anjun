@extends('layouts.app')
@section('title', $potential->title)
@section('content')
<article class="article-wrap">
    <a href="{{ route('potentials.index') }}" class="back-link">← Kembali ke Potensi Desa</a>
    <div class="section-kicker">{{ strtoupper($potential->category) }}</div>
    <h1>{{ $potential->title }}</h1>
    <p class="article-lead">{{ $potential->summary }}</p>

    @if($potential->location)
        <p class="potential-detail-meta"><strong>Lokasi:</strong> {{ $potential->location }}</p>
    @endif

    @if($potential->image)
        <img class="article-image" src="{{ asset('storage/'.$potential->image) }}" alt="{{ $potential->title }}">
    @endif

    <div class="article-content">
        {!! nl2br(e($potential->description)) !!}
    </div>

    <div class="article-bottom">
        <a href="{{ route('potentials.index') }}" class="inline-link">← Jelajahi potensi lainnya</a>
    </div>
</article>

@if($others->isNotEmpty())
<section class="section-wrap potential-related">
    <div class="section-heading">
        <div>
            <div class="section-kicker">POTENSI LAINNYA</div>
            <h2>Lihat potensi lain di Desa Anjun.</h2>
        </div>
    </div>
    <div class="potential-grid">
        @foreach($others as $item)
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
                    <a href="{{ route('potentials.show', $item->slug) }}" class="inline-link">Lihat detail <span>↗</span></a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
@endsection