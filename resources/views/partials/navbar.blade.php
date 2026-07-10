<nav class="navbar navbar-expand-lg navbar-dark fixed-top custom-navbar">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <div class="logo-circle">
                <i class="fa-solid fa-bolt"></i>
            </div>

            <div class="ms-2">
                <div class="logo-title">
                    ECO<span>SYNC</span>
                </div>
                <small>HYBRID ENERGY</small>
            </div>
        </a>

        <!-- Tombol saat layar kecil -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        <i class="fa-solid fa-house"></i><br>
                        HOME
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mobile-power') ? 'active' : '' }}"
                       href="{{ route('mobile-power') }}">
                        <i class="fa-solid fa-bolt"></i><br>
                        MOBILE POWER
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dc-ecosystem') ? 'active' : '' }}"
                       href="{{ route('dc-ecosystem') }}">
                        <i class="fa-solid fa-layer-group"></i><br>
                        DC ECOSYSTEM
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('product') ? 'active' : '' }}"
                       href="{{ route('product') }}">
                        <i class="fa-solid fa-cube"></i><br>
                        PRODUCT
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                       href="{{ route('contact') }}">
                        <i class="fa-regular fa-envelope"></i><br>
                        CONTACT US
                    </a>
                </li>

            </ul>

            <a href="#" class="btn quote-btn">
                <i class="fa-regular fa-comment"></i>
                GET A QUOTE
            </a>

        </div>

    </div>
</nav>