<div class="d-flex flex-column flex-shrink-0 p-3 vh-100 position-sticky top-0" style="width: 280px; background-color: #212121">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fa-solid fa-sneaker-running"></i>
        <span class="fs-4">&nbsp;&nbsp;Footlocker</span></a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto gap-2">
        <li class="nav-item">
            <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }} text-white">
                <i class="fa-solid fa-house-night"></i>
                Home
            </a>
        </li>
        <li>
            <a href="/posts" class="nav-link {{ request()->is('posts') || request()->is('post/*') ? 'active' : '' }}  text-white">
                <i class="fa-regular fa-shield-halved"></i>
                Blog
            </a>
        </li>
        <li>
            <a href="/about" class="nav-link {{ request()->is('about') ? 'active' : '' }}  text-white">
                <i class=" fa-solid fa-address-card"></i>
                About
            </a>
        </li>
        <li>
            <a href="/shirts" class="nav-link {{ request()->is('shirts') || request()->is('shirt/*') ? 'active' : '' }}  text-white">
                <i class=" fa-solid fa-sneaker-running "></i>
                Shoes
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown"> <a href="#"
            class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown"
            aria-expanded="false"> <img src="img/zaky.jpeg" alt="" width="32" height="32"
                class="rounded-circle me-2">
            <strong>Our Boss</strong> </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
            <li><a class="dropdown-item" href="#">New project...</a></li>
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="#">Sign out</a></li>
        </ul>
    </div>
</div>
