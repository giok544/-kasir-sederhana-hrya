<div class="container-fluid pt-4">
    <!-- Dekorasi blob latar belakang -->
    <div class="decor-blob decor-blob-1"></div>
    <div class="decor-blob decor-blob-2"></div>

    <!-- Selamat datang -->
    <div class="row mb-4 animate-fade-in-up">
        <div class="col-12">
            <div class="alert alert-success shadow-glow">
                <div class="d-flex align-items-center">
                    <div class="bg-white p-2 rounded-lg me-3 shadow-sm">
                        <i class="fas fa-user-circle text-success fa-2x"></i>
                    </div>
                    <div>
                        <h4 class="mb-1 text-gradient">Halo, {{ auth()->user()->name }}!</h4>
                        <small class="opacity-80">Selamat datang di Halaman Dashboard &nbsp;|&nbsp; Role: <strong>{{ ucfirst(auth()->user()->role) }}</strong></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu statistik -->
    <div class="row g-4">
        <div class="col-md-3 animate-fade-in-up" style="animation-delay:0.1s;">
            <div class="stat-card">
                <div class="card-body">
                    <span class="stat-icon"><i class="fas fa-users"></i></span>
                    <p class="stat-label">Total User</p>
                    <h2 class="stat-value">{{ \App\Models\User::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate-fade-in-up" style="animation-delay:0.2s;">
            <div class="stat-card cyan">
                <div class="card-body">
                    <span class="stat-icon"><i class="fas fa-tags"></i></span>
                    <p class="stat-label">Total Kategori</p>
                    <h2 class="stat-value">{{ \App\Models\Kategori::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate-fade-in-up" style="animation-delay:0.3s;">
            <div class="stat-card blue">
                <div class="card-body">
                    <span class="stat-icon"><i class="fas fa-box"></i></span>
                    <p class="stat-label">Total Produk</p>
                    <h2 class="stat-value">{{ \App\Models\Produk::count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 animate-fade-in-up" style="animation-delay:0.4s;">
            <div class="stat-card indigo">
                <div class="card-body">
                    <span class="stat-icon"><i class="fas fa-money-bill-wave"></i></span>
                    <p class="stat-label">Total Transaksi</p>
                    <h2 class="stat-value">{{ \App\Models\Transaksi::count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol aksi cepat -->
    <div class="row mt-4 animate-fade-in-up" style="animation-delay:0.5s;">
        <div class="col-12">
            <div class="d-flex gap-2 flex-wrap">
                @auth
                @if(auth()->user()->role === 'admin')
                    <a href="/admin/user" class="btn btn-outline-lively">
                        <i class="fas fa-users me-2"></i>Kelola User
                    </a>
                    <a href="/admin/kategori" class="btn btn-outline-lively">
                        <i class="fas fa-tags me-2"></i>Kelola Kategori
                    </a>
                    <a href="/admin/produk" class="btn btn-outline-lively">
                        <i class="fas fa-box me-2"></i>Kelola Produk
                    </a>
                @endif
                <a href="/admin/transaksi" class="btn btn-lively">
                    <i class="fas fa-money-bill-wave me-2"></i>Transaksi
                </a>
                @endauth
            </div>
        </div>
    </div>
</div>

