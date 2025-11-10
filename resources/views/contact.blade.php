@extends('layouts.app')

@section('content')
   <!-- Contact Section -->
    <section class="contact section-padding" id="contact">
        <div class="container">
            <div class="section-header scale-in">
                <h2>Contact Us</h2>
            </div>
            <div class="contact-content">
                <div class="contact-info scale-in">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div class="slide-in">
                            <h4>Head Office</h4>
                            <p>P. O BOX 7624, Muungano Street,<br>Mabogini ward, Moshi District,<br>Kilimanjaro Region</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <div class="slide-in">
                            <h4>Phone</h4>
                            <p>+255 620 132 085</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div class="slide-in">
                            <h4>Email</h4>
                            <p>info@mariamargareth.or.tz</p>
                        </div>
                    </div>
                </div>
                <form class="contact-form scale-in">
                    <div class="form-group">
                        <input type="text" class="slide-in" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" class="slide-in" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="text" placeholder="Subject">
                    </div>
                    <div class="form-group">
                        <textarea placeholder="Your Message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </section>

@endsection
