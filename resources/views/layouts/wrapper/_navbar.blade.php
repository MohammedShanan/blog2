<header class="border-bottom lh-1 py-3 sticky-top bg-white shadow-sm">
    <div class="container">
        <div class="row flex-nowrap justify-content-between align-items-center">
            {{-- Logo / Blog name --}}
            <div class="col-4 d-flex align-items-center">
                <a class="blog-header-logo text-body-emphasis text-decoration-none d-flex align-items-center"
                    href="{{ route('main.index') }}"
                    style="font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.5rem;">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQUPIfiGgUML8G3ZqsNLHfaCnZK3I5g4tJabQ&s"
                        alt="Logo" class="me-2" style="height: 40px;">
                    My Blog
                </a>
            </div>
            {{-- Navigation --}}
            <div class="col-4 d-flex justify-content-center">
                <nav class="nav nav-underline">
                    <a class="nav-item nav-link link-body-emphasis" href="{{ route('main.index') }}">Home</a>
                    <a class="nav-item nav-link link-body-emphasis" href="{{ route('about.index') }}">About</a>
                    <a class="nav-item nav-link link-body-emphasis" href="{{ route('contact.index') }}">Contact</a>
                </nav>
            </div>

            {{-- Authentication --}}
            <div class="col-4 d-flex justify-content-end align-items-center">
                @auth
                    <div class="dropdown">
                        <a class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill px-4 d-flex align-items-center"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg rounded-3">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2"
                                    href="{{ route('personal.main.index') }}">
                                    <i class="bi bi-person"></i> Profile
                                </a>
                            </li>

                            {{-- Show Admin Dashboard link only if user is administrator --}}
                            @if (Auth::check() && Auth::user()->role === 'administrator')
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2"
                                        href="{{ route('admin.main.index') }}">
                                        <i class="bi bi-speedometer2"></i> Admin Dashboard
                                    </a>
                                </li>
                            @endif

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="btn btn-sm bg-primary text-white rounded-pill px-4 d-flex align-items-center"
                        href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Log in
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
