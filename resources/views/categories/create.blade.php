@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('header', 'Tambah Kategori')

@section('content')

<div class="content-card">

    <h2>Form Tambah Kategori</h2>
    <p>Masukkan informasi kategori buku yang ingin ditambahkan.</p>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div style="margin-bottom:15px;">
            <label>Nama Kategori</label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   style="display:block; width:100%; padding:10px; margin-top:5px;">

            @error('name')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label>Deskripsi</label>

            <textarea name="description"
                      rows="4"
                      style="display:block; width:100%; padding:10px; margin-top:5px;">{{ old('description') }}</textarea>

            @error('description')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit"
                style="background:#2563eb; color:white; padding:10px 18px; border:none; border-radius:6px; cursor:pointer;">
            Simpan Kategori
        </button>

        <a href="{{ route('categories.index') }}"
           style="margin-left:10px;">
            Kembali
        </a>

    </form>

</div>

@endsection
