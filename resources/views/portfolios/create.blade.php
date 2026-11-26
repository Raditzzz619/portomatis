@extends('layouts.account')
@section('title', 'Tambah Portfolio')
@section('content')
<a class="back-link" href="{{ route('portfolio.index') }}">Kembali ke daftar portfolio</a>
<section class="account-card">
    <span class="account-eyebrow">PORTOFOLIO TERSIMPAN</span>
    <h1>Tambah Portfolio</h1>
    @if($errors->any())<div class="account-errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form class="portfolio-form" action="{{ route('portfolio.store') }}" method="POST">
        @csrf
        <label for="title">Judul Portfolio</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}" maxlength="255" required>
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
        <div class="portfolio-actions">
            <button class="account-button" type="submit">Simpan</button>
            <a class="account-button secondary" href="{{ route('portfolio.index') }}">Kembali</a>
        </div>
    </form>
</section>
@endsection
