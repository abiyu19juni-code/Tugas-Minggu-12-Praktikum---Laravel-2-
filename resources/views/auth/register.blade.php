@extends('layout')

@section('title', 'Daftar akun')
@section('page_class', 'page-auth')
@section('content')
    <div class="page-heading">
        <h1>Daftar akun</h1>
    </div>
    <div class="panel">
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            @include('auth.fields', ['register' => true])
            <button class="action action-primary" type="submit">Daftar</button>
        </form>
        <p class="account-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
@endsection
