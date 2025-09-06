@include('ecom.layout.navbar')






    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="contact-hero">
            <div class="hero-image">
                <img src="{{asset('ecom/images/contact.jpg')}}" alt="Contact Medo Brand" class="hero-img">
                <div class="hero-overlay">
                    <div class="container">
                        <h1 class="hero-title">Get in Touch</h1>
                        <p class="hero-subtitle">We'd love to hear from you</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Content -->
        <section class="contact-content">
            <div class="container">
                <div class="contact-layout">
                    <!-- Contact Form -->
                    <div class="contact-form-section">
                        <h2 class="section-title">Send us a Message</h2>

                          <div class="call" style="color: red , background-color:black , width:75%"></div>




                        <form class="contact-form _form">

                            <div class="form-group">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" id="name" name="name"  class="form-input _name" placeholder="Enter your full name">
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="text" id="email" name="email"  class="form-input _email" placeholder="Enter your email address">
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label">Subject</label>
                                <select id="subject" name="subject" class="form-select _subject">
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="product">Product Question</option>
                                    <option value="order">Order Status</option>
                                    <option value="returns">Returns & Exchanges</option>
                                    <option value="feedback">Feedback</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message" class="form-label">Message</label>
                                <textarea id="message" name="message" rows="6"  class="form-textarea _message" placeholder="Tell us how we can help you..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-large btn-full">Send Message</button>


                        </form>





<!-- مهم: ميتا توكن -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script src="{{ asset('ecom/jquery-3.7.1.min.js') }}"></script>

<!-- مهم: URL مظبوط حسب بيئة لارافيل -->
<script>
   window.SAVE_URL = "{{ url('/save_ms') }}";
</script>

<script src="{{ asset('ecom/contact.js') }}"></script>




                    </div>

                    <!-- Contact Info -->
                    <div class="contact-info-section">
                        <h2 class="section-title">Contact Information</h2>
                        <div class="contact-info">
                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Our Location</h3>
                                    <p>123 Fashion Street<br>Style City, SC 12345<br>United States</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Email Us</h3>
                                    <p>info@medobrand.com</p>
                                    <p>support@medobrand.com</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Call Us</h3>
                                    <p>+1 (555) 123-4567</p>
                                    <p>Mon-Fri: 9AM-6PM EST</p>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="info-content">
                                    <h3>Business Hours</h3>
                                    <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                                    <p>Saturday: 10:00 AM - 4:00 PM</p>
                                    <p>Sunday: Closed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="map-section">
            <div class="container">
                <h2 class="section-title">Find Us</h2>
                <div class="map-container">
                    <img src="https://source.unsplash.com/800x400/?map,city" alt="Medo Brand Location Map" class="map-image">
                    <div class="map-overlay">
                        <div class="map-info">
                            <h3>Visit Our Showroom</h3>
                            <p>Experience our collections in person at our flagship location in Style City.</p>
                            <a href="#" class="btn btn-secondary">Get Directions</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>





@include('ecom.layout.footer')
