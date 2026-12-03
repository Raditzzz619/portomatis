@extends('layouts.account')
@section('title', 'Daftar Portofolio')
@section('content')
@php($timezone = config('app.analytics_timezone'))
<a class="back-link" href="{{ route('admin.index') }}">&larr; Kembali ke dashboard</a>
<div class="admin-heading">
    <div><span class="account-eyebrow">PORTOFOLIO TERSIMPAN</span><h1>Daftar Portofolio</h1><p>Seluruh portofolio buatan pengguna dan admin, termasuk draft dan portofolio yang dipublikasikan.</p></div>
    <a class="account-button" href="{{ route('portfolio.create') }}">Tambah Portofolio</a>
</div>
<p class="account-muted">{{ $portfolios->total() }} portofolio tersimpan. Diurutkan berdasarkan pembaruan terbaru.</p>

@if(session('success'))<div class="account-notice" role="status">{{ session('success') }}</div>@endif

@forelse ($portfolios as $portfolio)
    @php($isBuilder = $portfolio instanceof \App\Models\BuilderPortfolio)
    <article class="account-card">
        <div class="section-heading">
            <h2>{{ $isBuilder ? ($portfolio->name ?: 'Draft tanpa nama') : $portfolio->title }}</h2>
            <span class="status-badge">{{ $isBuilder ? ($portfolio->published_token ? 'Dipublikasikan' : ($portfolio->completed_at ? 'Pratinjau tersedia' : 'Draft')) : 'Tersimpan' }}</span>
        </div>
        <p>{{ $portfolio->description }}</p>
        <dl class="detail-grid">
            <div><dt>Pembuat</dt><dd>@if($isBuilder)<a href="{{ route('admin.users.show', $portfolio->user) }}">{{ $portfolio->user->name }}</a> ({{ $portfolio->user->role === 'admin' ? 'Admin' : 'Pengguna' }})<br>{{ $portfolio->user->email }}@else Admin (data lama) @endif</dd></div>
            <div><dt>Diperbarui</dt><dd>{{ $portfolio->updated_at->timezone($timezone)->format('d/m/Y H:i') }}</dd></div>
            @if($isBuilder)
                <div><dt>Profesi & email portofolio</dt><dd>{{ $portfolio->profession ?: 'Belum diisi' }}<br>{{ $portfolio->portfolio_email ?: 'Belum diisi' }}</dd></div>
                <div><dt>Template</dt><dd>{{ \App\Http\Controllers\BuilderController::TEMPLATES[$portfolio->template ?? 'minimalist']['name'] ?? 'Belum dipilih' }}</dd></div>
            @endif
        </dl>
        <div class="portfolio-actions">
            @if($isBuilder)
                <a class="account-button secondary" href="{{ route('admin.users.show', $portfolio->user) }}#portfolio-{{ $portfolio->id }}">Detail</a>
                @if($portfolio->user_id === auth()->id())
                    <a class="account-button secondary" href="{{ route('builder.resume', $portfolio->id) }}">Lanjutkan / Edit</a>
                @endif
                @if($portfolio->published_token)
                    <a class="account-button secondary" href="{{ route('builder.public', $portfolio->published_token) }}" target="_blank" rel="noopener">Buka portofolio publik &nearr;</a>
                @endif
            @else
                <a class="account-button secondary" href="{{ route('portfolio.show', $portfolio->id) }}">Detail</a>
                <a class="account-button secondary" href="{{ route('portfolio.edit', $portfolio->id) }}">Edit</a>
                <form action="{{ route('portfolio.destroy', $portfolio->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="account-button danger" type="submit" onclick="return confirm('Yakin ingin menghapus portfolio ini?')">Hapus</button>
                </form>
            @endif
        </div>
    </article>
@empty
    <div class="account-card empty-state"><h2>Belum ada portofolio.</h2><p>Portofolio akan muncul otomatis setelah pengguna atau admin membuatnya.</p></div>
@endforelse
@if($portfolios->hasPages())
    <nav class="simple-pagination" aria-label="Halaman portofolio">
        @if($portfolios->previousPageUrl())<a href="{{ $portfolios->previousPageUrl() }}">&larr; Sebelumnya</a>@endif
        <span>Halaman {{ $portfolios->currentPage() }} / {{ $portfolios->lastPage() }}</span>
        @if($portfolios->nextPageUrl())<a href="{{ $portfolios->nextPageUrl() }}">Berikutnya &rarr;</a>@endif
    </nav>
@endif
@endsection
