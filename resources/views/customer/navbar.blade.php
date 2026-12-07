
<nav class="navbar navbar-expand-lg anchora-navbar">
    <div class="container">

        <a class="navbar-brand" href="{{ route('customer.home') }}">
            ANCHORA RESORT
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#anchoraNavbar"
            aria-controls="anchoraNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="anchoraNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.home') ? 'active' : '' }}"
                       href="{{ route('customer.home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}"
                       href="{{ url('/about') }}">
                        About Us
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('cottages') ? 'active' : '' }}"
                       href="{{ url('/cottages') }}">
                        Cottages
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('entrance-fees') ? 'active' : '' }}"
                       href="{{ url('/entrance-fees') }}">
                        Entrance Fees
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('news*') ? 'active' : '' }}"
                       href="{{ route('customer.announcements') }}">
                        Announcements
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}"
                       href="{{ url('/contact') }}">
                        Contact
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="{{ route('customer.booking') }}" class="btn-nav">
                        Book Now
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>
