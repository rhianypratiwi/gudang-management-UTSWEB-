@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <div class="row g-4">

            <!-- Statistik -->
            <div class="col-md-4">
                <div class="card shadow-sm rounded-3"
                    style="background: linear-gradient(135deg, #ffe4e1, #ffd1dc); color: #4a4a4a;">
                    <div class="card-body text-center py-4">
                        <h6 class="card-title text-uppercase fw-bold">Total Produk</h6>
                        <p class="card-text fs-2 fw-bold">{{ \App\Models\Product::count() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm rounded-3"
                    style="background: linear-gradient(135deg, #ffd1dc, #ffc0cb); color: #4a4a4a;">
                    <div class="card-body text-center py-4">
                        <h6 class="card-title text-uppercase fw-bold">Stok Habis</h6>
                        <p class="card-text fs-2 fw-bold">{{ \App\Models\Product::where('stock', '<=', 0)->count() }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm rounded-3"
                    style="background: linear-gradient(135deg, #ffc0cb, #ffb6c1); color: #4a4a4a;">
                    <div class="card-body text-center py-4">
                        <h6 class="card-title text-uppercase fw-bold">Pengguna Aktif</h6>
                        <p class="card-text fs-2 fw-bold">{{ \App\Models\User::count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigasi Cepat -->
        <div class="row g-4 mt-4">
            <div class="col-md-6">
                <div class="card shadow-sm rounded-3 h-100" style="background: #ffe4e1;">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <h5 class="card-title fw-bold">Kelola Produk</h5>
                        <p class="card-text text-muted">Tambahkan, edit, lihat, atau hapus produk di sistem gudang.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary mt-3 rounded-pill">Masuk ke
                            Produk</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm rounded-3 h-100" style="background: #ffd1dc;">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <h5 class="card-title fw-bold">Profil Pengguna</h5>
                        <p class="card-text text-muted">Perbarui data profil Anda, termasuk mengganti password.</p>
                        <a href="{{ route('profile.edit') }}" class="btn btn-warning mt-3 rounded-pill">Kelola Profil</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection