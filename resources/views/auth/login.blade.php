@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0 p-4">
                <h3 class="fw-bold text-center mb-4"><i class="fas fa-sign-in-alt me-2 text-primary"></i>Masuk</h3>
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mb-3">Masuk Sekarang</button>
                    
                    <div class="text-center">
                        <p class="text-muted">Atau masuk dengan</p>
                        <a href="{{ url('/auth/google') }}" class="btn btn-outline-danger w-100 mb-3">
                            <i class="fab fa-google me-2"></i> Google
                        </a>
                    </div>
                </form>
                
                <p class="text-center mt-3 text-muted">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
