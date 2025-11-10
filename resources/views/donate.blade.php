@extends('layouts.app')


@section('content')
 <!-- Donation Form Section -->
    <section class="volunteer-form-section">
        <div class="container">
            <div class="form-container">
                <div class="form-info">
                    <h2>Support Our Cause</h2>
                    <p>Your generous donation will help us continue our mission to empower communities through education and sustainable development.</p>
                    <div class="benefits">
                        <h3>How Your Donation Helps</h3>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Provide school supplies for underprivileged children</li>
                            <li><i class="fas fa-check-circle"></i> Support educational programs and scholarships</li>
                            <li><i class="fas fa-check-circle"></i> Fund community development initiatives</li>
                            <li><i class="fas fa-check-circle"></i> Improve access to clean water and sanitation</li>
                            <li><i class="fas fa-check-circle"></i> Support healthcare and nutrition programs</li>
                        </ul>
                    </div>
                </div>
                
                <form id="donationForm" class="volunteer-form" action="{{ route('donate.submit') }}" method="POST">
                    @csrf

                    <h3>Make a Donation</h3>
                    <!-- display errors -->
                    @if ($errors->any())
                        <div style="color: red;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <!-- display success message -->
                    @if (session('success'))
                        <div style="color: green;">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                     <div class="form-group">
                        <label for="donationAmount">Currency Type <span class="required">*</span></label>
                        <input type="text" id="currency" name="currency" maxlength="3" placeholder="Enter currency" required>
                    </div>
                    <div class="form-group">
                        <label for="donationAmount">Donation Amount <span class="required">*</span></label>
                        <input type="number" id="donationAmount" name="donationAmount" placeholder="Enter custom amount" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="donationType">Donation Type <span class="required">*</span></label>
                        <select id="donationType" name="donationType" required>
                            <option value="">Select donation type</option>
                            <option value="one-time">One-time Donation</option>
                            <option value="monthly">Monthly Donation</option>
                            <option value="quarterly">Quarterly Donation</option>
                            <option value="yearly">Yearly Donation</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="fullName">Full Name <span class="required">*</span></label>
                        <input type="text" id="fullName" name="fullName" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message (Optional)</label>
                        <textarea id="message" name="message" rows="3" placeholder="Add a personal message or note with your donation"></textarea>
                    </div>
                    
                    <div class="form-group terms">
                        <label class="checkbox-container">I would like to receive updates about how my donation is being used
                            <input type="checkbox" name="receiveUpdates" checked>
                            <span class="checkmark"></span>
                        </label>
                        <p class="small">By donating, you agree to our <a href="#">privacy policy</a> and <a href="#">terms of service</a>.</p>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Donate Now</button>
              
                </form>
            </div>
        </div>
    </section>


@endsection