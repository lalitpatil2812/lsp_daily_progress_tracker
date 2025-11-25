<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" role="button" href="#">
                <i class="fas fa-user-circle"></i> {{ auth()->user()->name ?? 'User' }}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-danger" href="{{ route('logout') }}">
                <i class="fas fa-power-off"></i>
            </a>
        </li>
    </ul>
</nav>
