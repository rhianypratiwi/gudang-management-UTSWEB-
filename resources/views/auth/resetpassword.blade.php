@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="card col-md-5 mx-auto shadow">
            <div class="card-header bg-success text-center">
                <h4>Reset Password</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ $email ?? old('email') }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
@endsection