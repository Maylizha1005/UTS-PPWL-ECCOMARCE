@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Sementara comment breadcrumb dulu -->
{{-- <x-breadcrumb :items="[
    'Dashboard' => ''
]" /> --}}

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Welcome Card -->
        <div class="col-lg-8 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat datang Admin! 🎉</h5>
                            <p class="mb-4">
                                Halo <span class="fw-bold">{{ Auth::user()->name }}</span>, 
                                selamat datang di panel administrasi.
                            </p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('category.index') }}" class="btn btn-sm btn-outline-primary">
                                    Kelola Kategori
                                </a>
                                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">
                                    Kelola Produk
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img
                                src="{{ asset('assets/img/illustrations/man-with-laptop-light.png') }}"
                                height="140"
                                alt="Admin Dashboard"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="col-lg-4 col-md-4 order-1">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <span class="fw-semibold d-block mb-1">Total Kategori</span>
                            <h3 class="card-title mb-2">{{ \App\Models\Category::count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <span>Total Produk</span>
                            <h3 class="card-title text-nowrap mb-1">{{ \App\Models\Product::count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection