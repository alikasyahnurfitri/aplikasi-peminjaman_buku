<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container-fluid px-4">
        <span class="navbar-text text-dark">
            <i class="fas fa-user-circle mr-1"></i> 
            Logged in as: <strong>{{ Auth::user()->name }}</strong> 
            <span class="badge badge-primary ml-1">{{ ucfirst(Auth::user()->role) }}</span>
        </span>
        
        <div class="ml-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm shadow-sm" 
                        onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>