@extends('layouts.admin')

@section('title', 'Tulis Berita')

@section('content')
    {{-- enctype wajib ada agar form bisa mengirim file --}}
    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.posts._form', ['post' => null])
    </form>
@endsection
