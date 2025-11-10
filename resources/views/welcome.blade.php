@extends('layouts.app')
@section('content')
    <!-- Hero Section -->
    <section class="hero hero-section" id="home" style="background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), url('{{ asset('images/hero.jpg') }}') center/cover no-repeat; width: auto; height:auto;">
        <!-- navigation menu and donate -->
        <div class="hero-slider">
            <!-- Slide 1 -->
            <div class="hero-slide active">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="fade-in delay-1" style="color: var(--white); text-align: center;">
                            Empowering Communities Through Education</h1>
                        <!-- donate button -->
                        <div class="hero-buttons">
                            <a href="donate.html" class="btn btn-primary">Donate Now</a>
                            <a href="volunteer.html" class="btn btn-secondary">Volunteer</a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Additional slides can be added here -->
        </div>
        
       
    </section>

    <!-- About Section -->
    <section class="about section-padding" id="about" style="background: url('{{ asset('images/section-background.png') }}') center/cover no-repeat; width: auto; height:auto;">
        <div class="container">
            <div class="section-header">
                <h2 class="scale-in">Welcome to Maria Margareth Foundation Tanzania</h2>
            </div>
            <div class="about-content">
                <div class="about-text scale-in">
                    <p style="text-align: justify;"> <strong>At Maria Margareth Foundation Tanzania (MMFT),</strong> we believe that education is more than a basic right and is the gate way to dignity, opportunity and independence. Guided by compassion, inclusion and empowerment. Our mission is to break the cycle of poverty by offering life changing opportunities to vulnerable individuals and communities.</p>
                    <p style="text-align: justify;">Through sustainable, community led initiatives, we deliver education, health services and hope to underserved populations across Tanzania. Our work transforms communities one child, one woman and one youth at a time.</p>
                    <p style="text-align: center;"> <strong>Empowering Communities | Transforming Lives | Building a Brighter Future.</strong> </p>
                        <!-- donate button -->
                        <div class="hero-buttons" style="margin-top: 30px;">
                            <a href="donate.html" class="btn btn-primary">Donate Now</a>
                            <a href="volunteer.html" class="btn" style="background-color: var(--secondary-color); color: var(--white);">Volunteer</a>
                        </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs section-padding" id="programs">
        <div class="container">
            <div class="section-header">
                <h2>Our Programs</h2>
            </div>
            <div class="programs-grid">
                <div class="program-card scale-in">
                    <div class="program-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Education & Skills Development</h3>
                    <p>Providing opportunities for lifelong learning, from early childhood education to adult literacy and vocational training.</p>
                </div>
                <div class="program-card scale-in">
                    <div class="program-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h3>Community Health & Nutrition</h3>
                    <p>Promoting access to essential health services, sexual and reproductive health education, and nutrition for vulnerable families.</p>
                </div>
                <div class="program-card scale-in">
                    <div class="program-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3>Women & Youth Empowerment</h3>
                    <p>Empowering women and young people through leadership programs, financial literacy workshops, and mentorship.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Gallery Section -->
    <section class="gallery section-padding" id="gallery">
        <div class="container">
            <div class="section-header">
                <h3 class="section-subtitle">Our Gallery</h3>
                <h2>Moments of Impact</h2>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item scale-in">
                    <img src="{{ asset('images/hero.jpg') }}" alt="Community Education" loading="lazy">
     
                </div>
                <div class="gallery-item scale-in">
                    <img src="{{ asset('images/teacher-class-compressed.jpg') }}" alt="Children Learning" loading="lazy">

                </div>
                <div class="gallery-item scale-in">
                    <img src="{{ asset('images/demo.jpg') }}" alt="School Activities" loading="lazy">
                </div>
                <div class="gallery-item scale-in">
                    <img src="{{ asset('images/WhatsApp Image 2025-10-03 at 16.30.25_52810ca0.jpg') }}" alt="Community Support" loading="lazy">
                </div>
                <div class="gallery-item scale-in">
                    <img src="{{ asset('images/children3-compressed.jpg') }}" alt="Education for All" loading="lazy">
                </div>
                <div class="gallery-item scale-in">
                    <img src="{{ asset('images/children2.jpg') }}" alt="Learning Together" loading="lazy">
                </div>
            </div>
        </div>
    </section>

        <!-- CTA Section -->
    <section class="cta section-padding">
        <div class="container">
            <div class="cta-content">
                <h2>Join Us in Making a Difference</h2>
                <p>Every effort counts. Every donation empowers. Every volunteer brings hope.</p>
                <a href="donate.html" class="btn btn-secondary" style="color:white">Donate Now</a>
            </div>
        </div>
    </section>
    
    <!-- Why Work With Us Section -->
    <section class="programs section-padding" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="section-header">
                <h2>Why Work With Us?</h2>
            </div>
            <div class="programs-grid">
                <div class="program-card scale-in">
                    <div class="program-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Transparent Reporting</h3>
                    <p>We provide clear, measurable results and full financial transparency for all our programs.</p>
                </div>
                <div class="program-card scale-in">
                    <div class="program-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3>Strong Local Presence</h3>
                    <p>Deeply rooted in communities with established trust and grassroots connections.</p>
                </div>
                <div class="program-card scale-in">
                    <div class="program-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Passionate Team</h3>
                    <p>Dedicated professionals committed to sustainable development and real impact.</p>
                </div>
            </div>
        </div>
    </section>

@endsection