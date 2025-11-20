@extends('layouts.user')

@section('title', 'Home')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body text-center py-5">
                <h1 class="card-title text-primary">🎉 Selamat Datang di halaman Dashboard UTS PPWL.</h1>
                <p class="card-text fs-5">
                    Halo <strong>{{ Auth::user()->name }}</strong>! 
                    Anda login sebagai <span class="badge bg-primary">User</span>
                </p>
                
                <div class="mt-4">
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-lg me-3">
                        <i class="bx bx-user"></i> Edit Profil
                    </a>
                    
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg">
                            <i class="bx bx-dashboard"></i> Admin Dashboard
                        </a>
                    @endif
                </div>

                <!-- Info tambahan -->
                <div class="mt-5 p-4 bg-light rounded">
                    <h5>Fitur yang tersedia:</h5>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class='bx bx-user text-primary me-2 fs-4'></i>
                                <span>Edit Profil</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class='bx bx-lock text-success me-2 fs-4'></i>
                                <span>Ganti Password</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection