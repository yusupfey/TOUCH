@extends('layouts.admin')

@section('title', 'Pengguna — Administrator TOUCH')
@section('heading', 'Pengguna')

@section('content')
    <p class="mb-6 text-sm text-muted">Kelola role dan status akun. Registrasi publik selalu membuat role member.</p>

    <livewire:admin.user-table />
@endsection
