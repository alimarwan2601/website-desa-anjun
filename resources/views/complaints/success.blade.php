@extends('layouts.app')
@section('title','Pengaduan Terkirim')
@section('content')<section class="success-wrap"><div class="success-icon">✓</div><div class="section-kicker">PENGADUAN TERCATAT</div><h1>Terima kasih telah<br>menyampaikan laporan.</h1><p>Pengaduan Anda sudah tersimpan. Simpan nomor tiket berikut untuk referensi saat menghubungi pihak desa.</p><div class="ticket-box"><small>NOMOR TIKET</small><strong>{{ $complaint->ticket_number }}</strong></div><a class="btn btn-primary" href="{{ route('home') }}">Kembali ke Beranda</a></section>@endsection
