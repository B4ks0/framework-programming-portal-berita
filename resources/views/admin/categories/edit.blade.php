@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="card max-w-2xl">
        <div class="card-body lg:p-8">
            <h2 class="card-title mb-4 text-xl">Edit Kategori</h2>

            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')
                @include('admin.categories._form')
            </form>
        </div>
    </div>
@endsection
