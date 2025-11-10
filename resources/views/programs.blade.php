@extends('layouts.app')

@section('content')
 <!-- Hero Section -->
    <section class="hero hero-section" id="home" style="background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), url('https://waziri123.github.io/ngo/images/children2.jpg') center/cover no-repeat; width: auto; height:auto;">
        <!-- navigation menu and donate -->
        <div class="hero-slider">
            <!-- Slide 1 -->
            <div class="hero-slide active">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="fade-in delay-1" style="color: var(--white); text-align: center;">
                            Programs we offer!</h1>
                    </div>
                </div>
            </div>
            <!-- Additional slides can be added here -->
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

@endsection
