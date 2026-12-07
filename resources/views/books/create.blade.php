
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Tambah Buku</h5>
    </div>

    <div class="card-body">

        @include('books.form', ['book' => null])

    </div>
</div>

@endsection
