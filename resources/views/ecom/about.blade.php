@include('ecom.layout.navbar')





    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="about-hero">
            <div class="hero-image">
                <img src="{{asset('ecom/images/about.jpg')}}" alt="Medo Brand Model" class="hero-img">
                <div class="hero-overlay">
                    <div class="container">
                        <h1 class="hero-title">Our Story</h1>
                        <p class="hero-subtitle">Crafting premium fashion for the modern individual</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brand Story Section -->
        <section class="brand-story">
            <div class="container">
                <div class="story-content">
                    <h2 class="section-title">The Medo Brand Story</h2>
                    <div class="story-text">
                        <p>Founded in 2020, Medo Brand emerged from a simple yet powerful vision: to create clothing that transcends trends and speaks to the essence of modern elegance. We believe that true style is not about following fashion, but about expressing your authentic self through thoughtfully designed pieces.</p>

                        <p>Our journey began in a small studio where we experimented with fabrics, cuts, and designs that would become the foundation of our signature aesthetic. Every piece we create is a testament to our commitment to quality, craftsmanship, and contemporary design.</p>

                        <p>Today, Medo Brand stands as a symbol of refined taste and uncompromising quality. We continue to push boundaries while staying true to our core values of sustainability, innovation, and timeless elegance.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mission & Values Section -->
        <section class="mission-values">
            <div class="container">
                <h2 class="section-title">Our Mission & Values</h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Sustainability</h3>
                        <p>We're committed to reducing our environmental impact through responsible sourcing, eco-friendly materials, and sustainable production practices.</p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h3>Quality</h3>
                        <p>Every garment is crafted with premium materials and meticulous attention to detail, ensuring lasting beauty and comfort.</p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3>Innovation</h3>
                        <p>We continuously explore new techniques, materials, and designs to push the boundaries of contemporary fashion.</p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3>Authenticity</h3>
                        <p>We believe in creating pieces that reflect genuine style and help individuals express their true selves.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <div class="container">
                <h2 class="section-title">Meet Our Team</h2>
                <div class="team-grid">
                    <div class="team-member">
                        <div class="member-photo">
                            <img src="{{asset('ecom/images/medo.jpeg')}}" alt="Sarah Johnson - Creative Director" class="member-img">
                        </div>
                        <div class="member-info">
                            <h3> Medo Ahmed </h3>
                            <p class="member-role">He owns a Medo Brand</p>
                            <p class="member-bio">With over 15 years in fashion design, Sarah leads our creative vision and ensures every collection reflects our brand's sophisticated aesthetic.</p>
                        </div>
                    </div>

                    <div class="team-member">
                        <div class="member-photo">
                            <img src="{{asset('ecom/images/owner2.jpg')}}" alt="Michael Chen - Head of Design" class="member-img">
                        </div>
                        <div class="member-info">
                            <h3>Michael Chen</h3>
                            <p class="member-role">Head of Design</p>
                            <p class="member-bio">Michael brings his expertise in contemporary design and sustainable fashion to create pieces that are both beautiful and responsible.</p>
                        </div>
                    </div>

                    <div class="team-member">
                        <div class="member-photo">
                            <img src="{{asset('ecom/images/owner3.jpg')}}" alt="Emma Rodriguez - Brand Manager" class="member-img">
                        </div>
                        <div class="member-info">
                            <h3>Emma Rodriguez</h3>
                            <p class="member-role">Brand Manager</p>
                            <p class="member-bio">Emma oversees our brand strategy and ensures that every touchpoint reflects our commitment to excellence and authenticity.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>




@include('ecom.layout.footer')

