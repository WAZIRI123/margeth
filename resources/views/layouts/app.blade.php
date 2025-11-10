<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maria Margareth Foundation Tanzania</title>
    <meta description="Maria Margareth Foundation Tanzania is a legally registered nonprofit organization committed to creating sustainable change through education, healthcare, and community development initiatives. Since our establishment, we have been working tirelessly to empower vulnerable communities across Tanzania.">
    <meta keywords="Maria Margareth Foundation Tanzania">
    <meta name="author" content="Maria Margareth Foundation Tanzania">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header class="header">
        <!-- Top Row -->
        <div class="top-header">
            <div class="container">
                <div class="top-header-content">
                    <a href="index.html" class="logo">
                        <div class="logo">
                            <img src="images/Maria Margareth.png" alt="Maria Margareth Foundation Tanzania" style="max-height: 60px;">
                        </div>
                    </a>

                    <div class="phone-number" id="phone-number">
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:+255123456789">+255 715 986 016</a>
                    </div>

                </div>
            </div>
        </div>
        <!-- navigation menu and donate -->
        <nav class="main-navigation">
            <div class="container">
                <div class="navbar">
                    <!-- Logo (visible on mobile) -->
                    <a href="index.html" class="mobile-logo">
                        <div class="logo">
                            <img src="images/Maria Margareth.png" alt="Maria Margareth Foundation Tanzania" style="max-height: 80px;">
                        </div>
                    </a>
                    
                    <!-- Mobile menu toggle button -->
                    <div id="menuToggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    
                    <!-- Desktop Navigation -->
                    <div class="desktop-nav">
                        <ul class="nav-links">
                            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
                            <li><a href="{{ route('programs') }}" class="{{ request()->routeIs('programs') ? 'active' : '' }}">Programs</a></li>
                            <li><a href="{{ route('schools') }}" class="{{ request()->routeIs('schools') ? 'active' : '' }}">Our Schools</a></li>
                            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
                            <li><a href="{{ route('volunteer') }}" class="{{ request()->routeIs('volunteer') ? 'active' : '' }}">Volunteer</a></li>
                            <li><a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a></li>
                            <li class="nav-donate"><a href="{{route('donate')}}" class="btn btn-secondary" style="padding: 12px 20px;">Donate Now
                            </a></li>
                        </ul>
                    </div>
                    
                    <!-- Mobile Navigation -->
                    <div class="mobile-nav" id="mobileNav">
                        <button class="close-menu" id="closeMenu" aria-label="Close menu">
                            <i class="fas fa-times"></i>
                        </button>
                        <ul class="nav-links" style="padding-top: 100px;">
                            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
                            <li><a href="{{ route('programs') }}" class="{{ request()->routeIs('programs') ? 'active' : '' }}">Programs</a></li>
                            <li><a href="{{ route('schools') }}" class="{{ request()->routeIs('schools') ? 'active' : '' }}">Our Schools</a></li>
                            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
                            <li><a href="{{ route('volunteer') }}" class="{{ request()->routeIs('volunteer') ? 'active' : '' }}">Volunteer</a></li>
                            <li><a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a></li>
                            <li class="nav-donate"><a href="{{route('donate')}}" class="btn btn-secondary" style="padding: 8px 20px;">Donate Now
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

    </header>
    <div class="min-h-screen bg-gray-100">
        <!-- Page Content -->
        <main>
                @yield('content')
        </main>
    </div>

<!-- Footer -->
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <div class="logo">
                        <img src="images/Maria Margareth.png" alt="Maria Margareth Foundation Tanzania" style="max-height: 100px;">
                    </div>
                    <p style="padding-top: 20px;">Empowering communities through education, healthcare, and sustainable development initiatives.</p>
                    <!-- <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div> -->
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="{{route('home')}}">Home</a></li>
                        <li><a href="{{route('about')}}">About Us</a></li>
                        <li><a href="{{route('schools')}}">Our Schools</a></li>
                        <li><a href="{{route('programs')}}">Programs</a></li>
                        <li><a href="{{route('volunteer')}}">Volunteer</a></li>
                        <li><a href="{{route('donate')}}">Donate Now</a></li>
                        <li><a href="{{route('contact')}}">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-address">
                    <h3>Contact Us</h3>
                        <p><i class="fas fa-map-marker-alt"></i> P.O. Box 7624, Moshi, Tanzania</p>
                        <p><i class="fas fa-phone"></i> +255 715 986 016</p>
                        <p><i class="fas fa-envelope"></i> info@mariamargareth.or.tz</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Maria Margareth Foundation Tanzania. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="js/main.js"></script>
    
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=YOUR-GA-ID"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'YOUR-GA-ID');
    </script>
</html>