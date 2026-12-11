@extends('layout')

@section('title', 'Masuk')
@section('page_class', 'page-auth')
@section('content')
    <div class="page-heading">
        <h1>Masuk</h1>
        <p>Masuk untuk membuka daftar tugas Anda.</p>
    </div>
    <div class="panel">
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            @include('auth.fields', ['register' => false])
            <button class="action action-primary" type="submit">Masuk</button>
        </form>
        <p class="account-link">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
@endsection
