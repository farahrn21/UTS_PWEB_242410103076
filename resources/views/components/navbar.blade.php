@props(['username', 'nim', 'prodi'])

@if(isset($username))
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard', ['username' => $username, 'nim' => $nim, 'prodi' => $prodi]) }}">
            <i class="bi bi-book-half me-2" style="color: var(--bs-primary);"></i>
            Portal Jadwal
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard', ['username' => $username, 'nim' => $nim, 'prodi' => $prodi]) }}">
                        <i class="bi bi-grid-fill me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pengelolaan') ? 'active fw-bold' : '' }}" href="{{ route('pengelolaan', ['username' => $username, 'nim' => $nim, 'prodi' => $prodi]) }}">
                        <i class="bi bi-calendar-week-fill me-1"></i> Jadwal Kuliah
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile') ? 'active fw-bold' : '' }}" href="{{ route('profile', ['username' => $username, 'nim' => $nim, 'prodi' => $prodi]) }}">
                        <i class="bi bi-person-circle me-1"></i> Profile
                    </a>
                </li>
            </ul>
            <span class="navbar-text me-3 text-muted">
                Hi, <strong class="text-dark">{{ $username }}</strong>
            </span>
             <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
             </a>
        </div>
    </div>
</nav>
@endif
