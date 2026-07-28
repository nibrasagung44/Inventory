@extends('layouts.app')

@section('content')
    <section class="auth-panel">
        <h1>Masuk Inventory</h1>
        <p class="muted">Gunakan akun Google untuk mengakses pencatatan, laporan, notifikasi, dan chat.</p>
        <p>
            <a class="button google-button" href="{{ route('auth.google.redirect') }}">
                Masuk dengan Google
            </a>
        </p>
    </section>
@endsection
