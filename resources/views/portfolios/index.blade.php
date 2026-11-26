@extends('layouts.account')
@section('title', 'Portfolio')
@section('content')
<div class="admin-heading">
    <div><span class="account-eyebrow">PORTOFOLIO TERSIMPAN</span><h1>Daftar Portfolio</h1></div>
    <a class="account-button" href="{{ route('portfolio.create') }}">Tambah Portfolio</a>
</div>

@if(session('success'))<div class="account-notice" role="status">{{ session('success') }}</div>@endif

@forelse ($portfolios as $portfolio)
    <article class="account-card">
        <h2>{{ $portfolio->title }}</h2>
        <p>{{ $portfolio->description }}</p>
        <div class="portfolio-actions">
            <a class="account-button secondary" href="{{ route('portfolio.show', $portfolio->id) }}">Detail</a>
            <a class="account-button secondary" href="{{ route('portfolio.edit', $portfolio->id) }}">Edit</a>
            <form action="{{ route('portfolio.destroy', $portfolio->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="account-button danger" type="submit" onclick="return confirm('Yakin ingin menghapus portfolio ini?')">Hapus</button>
            </form>
        </div>
    </article>
@empty
    <div class="account-card empty-state"><h2>Belum ada portfolio.</h2></div>
@endforelse
@endsection
