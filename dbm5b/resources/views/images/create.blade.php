
@extends('layouts.app')

@section('title', 'Tambah Gambar')

@section('content')

    <h3 class="mb-3">Tambah Gambar</h3>

    {{-- Form tambah gambar --}}
    {{-- enctype wajib agar form dapat mengirim file gambar --}}
    <form
        action="{{ route('images.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="card card-body col-md-8"
    >

        @csrf

        {{-- Nama gambar --}}
        <div class="mb-3">
            <label class="form-label">Nama Gambar</label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
            >
        </div>

        {{-- Deskripsi gambar --}}
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>

            <textarea
                name="description"
                class="form-control"
                rows="3"
            >{{ old('description') }}</textarea>
        </div>

        {{-- File gambar --}}
        <div class="mb-3">
            <label class="form-label">
                File Gambar (jpg, jpeg, png - maks. 2 MB)
            </label>

            <input
                type="file"
                name="image"
                class="form-control"
                accept="image/*"
            >
        </div>

        {{-- Tombol aksi --}}
        <div>
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('images.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>

@endsection
