<div class="navbar-container">
    <div class="container">
        <!-- Logo -->
        <div id="logo">
            <a href="">
                <img src="{{ asset('assets/images/logo.jpg') }}" alt="Logo">
            </a>
        </div>

        <!-- Navigation -->
        <nav class="primary-menu" id="navbar">
            <ul>
                <li><a href="">About Us</a></li>
                <li><a href="">Our Work</a></li>
                <li><a href="{{ route('reports') }}">Report & Publications</a></li>
                <li><a href="">Team Members</a></li>
                <li><a href="">Projects</a></li>
                <li><a href="">Get Involved</a></li>
                <li><a href="">Media & Gallery</a></li>
                <li><a href="">Blog</a></li>
                <li><a href="">Events</a></li>
                <li><a href="">Contact Us</a></li>
            </ul>
        </nav>

        <!-- Mobile Navigation Toggle -->
        <div class="primary-menu-trigger" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
