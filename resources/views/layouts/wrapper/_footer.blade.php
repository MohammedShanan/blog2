<div class="mt-5">
    <footer class="bg-dark-gradient py-5">
        <div class="container text-center">

            {{-- Row 1: Logo --}}
            <div class="mb-4">
                <a href="{{ route('main.index') }}" class="d-inline-flex align-items-center text-decoration-none">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQUPIfiGgUML8G3ZqsNLHfaCnZK3I5g4tJabQ&s"
                        alt="Logo" style="height: 50px;" class="me-2">
                    <span class="fs-3 fw-bold text-white" style="font-family: 'Playfair Display', serif;">
                        My Personal Blog
                    </span>
                </a>
            </div>

            {{-- Row 2: Navigation --}}
            <div class="mb-3">
                <ul class="nav justify-content-center gap-4">
                    <li class="nav-item">
                        <a href="{{ route('main.index') }}" class="nav-link px-2 link-light">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about.index') }}" class="nav-link px-2 link-light">About</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact.index') }}" class="nav-link px-2 link-light">Contact</a>
                    </li>
                </ul>
            </div>

            {{-- Row 3: Social Media --}}
            <div class="mb-4">
                <a href="#" class="text-light fs-4 me-3"><i class="bi bi-github"></i></a>
                <a href="#" class="text-light fs-4 me-3"><i class="bi bi-linkedin"></i></a>
                <a href="#" class="text-light fs-4"><i class="bi bi-twitter-x"></i></a>
            </div>

            {{-- Bottom line --}}
            <div class="border-top border-dark pt-3">
                <p class="text-secondary mb-0">
                    © {{ date('Y') }} My Personal Blog. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</div>

<style>
    .bg-dark-gradient {
        background: linear-gradient(160deg, #1a1a1a 0%, #0d0d0d 100%);
        width: 100%;
    }
</style>
