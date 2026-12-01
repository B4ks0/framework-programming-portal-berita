@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="card max-w-2xl">
        <div class="card-body lg:p-8">
            <h2 class="card-title mb-4 text-xl">Tambah Kategori</h2>

            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                @include('admin.categories._form')
            </form>
        </div>
    </div>
@endsection
