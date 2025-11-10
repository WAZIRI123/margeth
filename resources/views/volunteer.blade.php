@extends('layouts.app')

@section('content')


<!-- Volunteer Form Section -->
    <section class="volunteer-form-section">
        <div class="container">
            <div class="form-container">
                <div class="form-info">
                    <h2>Join Our Volunteer Team</h2>
                    <p>Fill out the form below to apply as a volunteer. Our team will review your application and get back to you shortly.</p>
                    <div class="benefits">
                        <h3>Why Volunteer With Us?</h3>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Make a real difference in people's lives</li>
                            <li><i class="fas fa-check-circle"></i> Gain valuable experience and skills</li>
                            <li><i class="fas fa-check-circle"></i> Join a community of like-minded individuals</li>
                            <li><i class="fas fa-check-circle"></i> Receive a certificate of appreciation</li>
                            <li><i class="fas fa-check-circle"></i> Flexible scheduling options</li>
                        </ul>
                    </div>
                </div>
                
                <form id="volunteerForm" class="volunteer-form" action="{{ route('volunteer.submit') }}" method="POST">
                    @csrf

                    <h3>Volunteer Application</h3>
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
                        <label for="occupation">Occupation/Profession</label>
                        <input type="text" id="occupation" name="occupation">
                    </div>
                    
                    <div class="form-group">
                        <label for="interests">Areas of Interest <span class="required">*</span></label>
                        <div class="checkbox-group">
                            <label class="checkbox-container">Teaching
                                <input type="checkbox" name="interests" value="teaching">
                                <span class="checkmark"></span>
                            </label>
                            <label class="checkbox-container">Community Work
                                <input type="checkbox" name="interests" value="community">
                                <span class="checkmark"></span>
                            </label>
                            <label class="checkbox-container">Tech Support
                                <input type="checkbox" name="interests" value="tech">
                                <span class="checkmark"></span>
                            </label>
                            <label class="checkbox-container">Mentorship
                                <input type="checkbox" name="interests" value="mentorship">
                                <span class="checkmark"></span>
                            </label>
                            <label class="checkbox-container">Creative Arts
                                <input type="checkbox" name="interests" value="arts">
                                <span class="checkmark"></span>
                            </label>
                            <label class="checkbox-container">Fundraising
                                <input type="checkbox" name="interests" value="fundraising">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="availability">Availability <span class="required">*</span></label>
                        <select id="availability" name="availability" required>
                            <option value="">Select your availability</option>
                            <option value="weekdays">Weekdays</option>
                            <option value="weekends">Weekends</option>
                            <option value="evenings">Evenings</option>
                            <option value="flexible">Flexible</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="experience">Previous Volunteer Experience (if any)</label>
                        <textarea id="experience" name="experience" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="skills">Skills and Qualifications</label>
                        <textarea id="skills" name="skills" rows="3" placeholder="List any relevant skills, certifications, or qualifications"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="reference">Reference (Name and Contact)</label>
                        <input type="text" id="reference" name="reference">
                    </div>
                    
                    <div class="form-group terms">
                        <label class="checkbox-container">I agree to the terms and conditions
                            <input type="checkbox" name="terms" required>
                            <span class="checkmark"></span>
                        </label>
                        <p class="small">By submitting this form, you agree to our <a href="#">privacy policy</a> and <a href="#">terms of service</a>.</p>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Submit Application</button>
                </form>
            </div>
        </div>
    </section>

@endsection