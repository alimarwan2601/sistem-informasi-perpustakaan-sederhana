@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('header', 'Edit Kategori')

@section('content')

<div class="content-card">

    <h2>Form Edit Kategori</h2>
    <p>Perbarui informasi kategori buku.</p>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label>Nama Kategori</label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $category->name) }}"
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
                      style="display:block; width:100%; padding:10px; margin-top:5px;">{{ old('description', $category->description) }}</textarea>

            @error('description')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit"
                style="background:#2563eb; color:white; padding:10px 18px; border:none; border-radius:6px; cursor:pointer;">
            Perbarui Kategori
        </button>

        <a href="{{ route('categories.index') }}"
           style="margin-left:10px;">
            Kembali
        </a>

    </form>

</div>

@endsection
