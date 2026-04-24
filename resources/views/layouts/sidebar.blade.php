<div class="bg-white border-right" id="sidebar-wrapper" style="width: 250px; min-height: 100vh;">
    <div class="sidebar-heading p-4 text-primary font-weight-bold">
        <i class="fas fa-bolt"></i> PerpusHub
    </div>
    
    <div class="list-group list-group-flush">
        @if(Auth::user()->role === 'admin')
            {{-- MENU KHUSUS ADMIN --}}
            <small class="text-muted px-4 pt-3 text-uppercase font-weight-bold">Menu Utama</small>
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-home mr-2"></i> Dashboard Admin
            </a>
            <a href="{{ route('admin.buku.index') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-book mr-2"></i> Kelola Buku
            </a>
            <a href="{{ route('admin.anggota.index') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-users mr-2"></i> Kelola Anggota
            </a>

            <small class="text-muted px-4 pt-3 text-uppercase font-weight-bold">Transaksi</small>
            <a href="{{ route('admin.peminjaman.index') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-paper-plane mr-2"></i> Peminjaman
            </a>
            <a href="{{ route('admin.denda.index') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-money-bill mr-2"></i> Denda
            </a>
            <a href="{{ route('admin.transaksi.index') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-history mr-2"></i> Riwayat Transaksi
            </a>
        @else
            {{-- MENU KHUSUS SISWA --}}
            <small class="text-muted px-4 pt-3 text-uppercase font-weight-bold">Menu Siswa</small>
            <a href="{{ route('user.dashboard') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-house-user mr-2"></i> Dashboard
            </a>
            <a href="{{ route('user.buku') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-search mr-2"></i> Cari Buku
            </a>
            <a href="{{ route('user.riwayat') }}" class="list-group-item list-group-item-action border-0 px-4">
                <i class="fas fa-book-reader mr-2"></i> Pinjaman Saya
            </a>
        @endif
    </div>
</div>