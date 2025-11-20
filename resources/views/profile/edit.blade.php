{{-- Pilih layout berdasarkan role --}}
@if(Auth::user()->role === 'admin')
    @extends('layouts.app')
@else
    @extends('layouts.user')
@endif

@section('title', 'Edit Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-10">
        
        <!-- Header untuk Admin -->
        @if(Auth::user()->role === 'admin')
        <div class="d-flex justify-content-between align-items-center mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Profil</li>
                </ol>
            </nav>
        </div>
        @endif

        <!-- Main Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">
                <span class="text-muted fw-light">Profil /</span> Edit Profil
            </h4>
            <a href="{{ Auth::user()->role === 'admin' ? route('dashboard') : route('home') }}" 
               class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i>Kembali
            </a>
        </div>

        <!-- LANGSUNG INCLUDE TANPA CARD WRAPPER LAGI -->
        <!-- Karena file Breeze sudah punya card wrapper sendiri -->
        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')
        @include('profile.partials.delete-user-form')
        
    </div>
</div>
@endsection