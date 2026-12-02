@extends('layouts.account')
@section('title', 'Detail Portfolio')
@section('content')
<a class="back-link" href="{{ route('portfolio.index') }}">Kembali ke daftar portfolio</a>
<section class="account-card">
    <span class="account-eyebrow">DETAIL PORTOFOLIO</span>
    <h1>{{ $portfolio->title }}</h1>
    <p>{{ $portfolio->description }}</p>
    <div class="portfolio-actions">
        <a class="account-button" href="{{ route('portfolio.edit', $portfolio->id) }}">Edit</a>
        <a class="account-button secondary" href="{{ route('portfolio.index') }}">Kembali</a>
    </div>
</section>
@endsection
