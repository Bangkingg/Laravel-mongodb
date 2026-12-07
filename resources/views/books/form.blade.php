
@php
    $book = $book ?? null;
@endphp

<form action="{{ $book
    ? route('books.update', $book->_id)
    : route('books.store') }}"
    method="POST">

    @csrf

    @if ($book)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Judul Buku</label>

        <input type="text"
               name="judul"
               class="form-control @error('judul') is-invalid @enderror"
               value="{{ old('judul', $book->judul ?? '') }}"
               placeholder="Contoh: Belajar Laravel 11">

        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Penulis</label>

        <input type="text"
               name="penulis"
               class="form-control @error('penulis') is-invalid @enderror"
               value="{{ old('penulis', $book->penulis ?? '') }}"
               placeholder="Masukkan nama penulis">

        @error('penulis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Penerbit</label>

        <input type="text"
               name="penerbit"
               class="form-control @error('penerbit') is-invalid @enderror"
               value="{{ old('penerbit', $book->penerbit ?? '') }}"
               placeholder="Masukkan nama penerbit">

        @error('penerbit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tahun Terbit</label>

        <input type="number"
               name="tahun_terbit"
               class="form-control @error('tahun_terbit') is-invalid @enderror"
               value="{{ old('tahun_terbit', $book->tahun_terbit ?? '') }}"
               placeholder="Contoh: 2025">

        @error('tahun_terbit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kategori</label>

        <select name="kategori_id"
                class="form-select @error('kategori_id') is-invalid @enderror">

            <option value="">-- Pilih Kategori --</option>

            @foreach ($categories as $category)
                <option value="{{ $category->_id }}"
                    {{ old('kategori_id', (string) ($book->kategori_id ?? '')) == (string) $category->_id ? 'selected' : '' }}>

                    {{ $category->nama_kategori }}

                </option>
            @endforeach

        </select>

        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>

        <textarea name="deskripsi"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  rows="4"
                  placeholder="Masukkan deskripsi buku">{{ old('deskripsi', $book->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex gap-2">

        <button type="submit" class="btn btn-primary">
            {{ $book ? 'Update' : 'Simpan' }}
        </button>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </div>

</form>
