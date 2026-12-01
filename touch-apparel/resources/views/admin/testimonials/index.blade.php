@extends('layouts.admin')

@section('title', 'Testimoni — Administrator TOUCH')
@section('heading', 'Testimoni')

@section('content')
    <p class="mb-6 text-sm text-muted">Setujui testimoni sebelum tampil di website. Testimoni ditolak disembunyikan.</p>

    <livewire:admin.testimonial-table />
@endsection
