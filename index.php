<?php
$pageTitle = "RuralNet Installers | Professional Starlink Satellite Setup";
$metaDescription = "High-speed broadband internet setup. Professional local installation, custom mounts, and mesh router optimizations for Starlink in Hayward, California.";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg-glow"></div>
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <div class="hero-badge">
                    <i data-feather="rss"></i>
                    <span>Local Installer & Retailer</span>
                </div>
                <h1 class="hero-title">
                    Professional Starlink <br>
                    <span class="text-gradient-primary">Installation Services</span>
                </h1>
                <p class="subtitle">
                    Need clear sightlines for your Starlink? We specialize in custom roof mounts, chimney straps, concrete ground poles, and mesh network optimization in Hayward and the surrounding East Bay areas.
                </p>
                <div class="hero-cta-group">
                    <a href="contact.php" class="btn btn-primary">
                        Book Starlink Survey
                        <i data-feather="arrow-right"></i>
                    </a>
                    <a href="plans.php" class="btn btn-secondary">
                        View Mount Packages
                    </a>
                </div>
            </div>
            <div class="hero-image-wrapper">
                <img src="assets/hero.png" alt="Connected rural house in forest with satellite dish" class="hero-img" width="550" height="550">
            </div>
        </div>
    </div>
</section>

<!-- Partner/Provider Logos -->
<section class="partners-section">
    <div class="container">
        <p class="text-center" style="font-size: 0.85rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 0.1em; margin-bottom: 0.5rem; font-weight: 600;">
            Expert Installations Across All Starlink Hardware Versions
        </p>
        <div class="partners-flex" style="justify-content: center; gap: 4rem;">
            <div class="partner-logo starlink" style="opacity: 0.85; font-size: 1.25rem;">
                <i data-feather="send" style="color: var(--color-primary);"></i>
                <span>Starlink Residential</span>
            </div>
            <div class="partner-logo starlink" style="opacity: 0.85; font-size: 1.25rem;">
                <i data-feather="briefcase" style="color: var(--color-primary);"></i>
                <span>Starlink Business</span>
            </div>
            <div class="partner-logo starlink" style="opacity: 0.85; font-size: 1.25rem;">
                <i data-feather="navigation" style="color: var(--color-primary);"></i>
                <span>Starlink Roam / Flat</span>
            </div>
        </div>
    </div>
</section>

<!-- Core Services Grid -->
<section class="section" id="services">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 700px; margin-bottom: 5rem;">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Our Professional Services</h2>
            <p style="color: var(--text-secondary);">We resolve line-of-sight obstacles, signal attenuation, and coverage limitations to deliver reliable connectivity.</p>
        </div>
        
        <div class="grid-3">
            <!-- Service Card 1 -->
            <div class="card">
                <div class="card-content">
                    <div class="card-icon">
                        <i data-feather="home"></i>
                    </div>
                    <h3 class="card-title">Roof & Eave Mounts</h3>
                    <p class="card-text">
                        Secure mounting using heavy-duty flashing, chimney straps, or non-penetrating roof ridge frames to ensure clear northerly line of sight.
                    </p>
                </div>
            </div>
            
            <!-- Service Card 2 -->
            <div class="card">
                <div class="card-content">
                    <div class="card-icon">
                        <i data-feather="anchor"></i>
                    </div>
                    <h3 class="card-title">Ground Pole Mounts</h3>
                    <p class="card-text">
                        Custom ground installations utilizing concrete-anchored steel poles, ideal for bypassing tall tree canopy obstructions around your property.
                    </p>
                </div>
            </div>
            
            <!-- Service Card 3 -->
            <div class="card">
                <div class="card-content">
                    <div class="card-icon">
                        <i data-feather="wifi"></i>
                    </div>
                    <h3 class="card-title">Mesh Wi-Fi Extensions</h3>
                    <p class="card-text">
                        Eliminate indoor dead zones. We configure Starlink mesh nodes, ethernet bypass adapters, and wireless bridges for nearby outbuildings.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Coverage Checker Section -->
<section class="section checker-section">
    <div class="container">
        <div class="checker-container">
            <div class="text-center mx-auto" style="max-width: 600px; margin-bottom: 2rem;">
                <h2 style="font-size: 2.25rem; margin-bottom: 1rem;">Is High-Speed Available at Your Address?</h2>
                <p style="color: var(--text-secondary); font-size: 0.95rem;">
                    Our checker simulates local signal strength based on elevation and satellite orbit models.
                </p>
            </div>
            
            <!-- Checking Form -->
            <form id="checker-form" class="checker-form">
                <div class="checker-input-wrapper">
                    <i data-feather="map-pin"></i>
                    <input type="text" id="zip-code-input" class="checker-input" placeholder="Enter 5-digit zip code" pattern="\d{5}" required>
                </div>
                <button type="submit" class="btn btn-primary">Check Signal Availability</button>
            </form>
            
            <!-- Scanning Loader UI -->
            <div id="scanner-animation" class="scanner-animation-wrapper">
                <p id="scanner-status" class="scanner-text">Initializing satellite coordinates...</p>
                <div class="scanner-progress-bar">
                    <div id="scanner-progress-fill" class="scanner-progress-fill"></div>
                </div>
                <div class="scanner-grid-effect">
                    <div class="scanner-line"></div>
                </div>
            </div>
            
            <!-- Scanning Results Display -->
            <div id="checker-results" class="checker-results">
                <div class="result-card">
                    <span class="result-badge"><i data-feather="check-circle" style="vertical-align: middle; margin-right: 0.25rem;"></i> SIGNAL ANALYSIS COMPLETE</span>
                    <h3 id="res-plan-title" class="result-title">Starlink Pro Installation <span>Available</span></h3>
                    <p id="res-plan-desc" class="result-desc">
                        Excellent elevation angle. Direct line of sight to low-Earth orbit satellite constellations available.
                    </p>
                    
                    <div class="result-speed-grid">
                        <div class="speed-metric">
                            <p class="speed-label">Est. Download</p>
                            <p id="res-dl" class="speed-val">220 <span>Mbps</span></p>
                        </div>
                        <div class="speed-metric">
                            <p class="speed-label">Est. Upload</p>
                            <p id="res-ul" class="speed-val">30 <span>Mbps</span></p>
                        </div>
                        <div class="speed-metric">
                            <p class="speed-label">Est. Latency</p>
                            <p id="res-lat" class="speed-val">28 <span>ms</span></p>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1.5rem; justify-content: center;">
                        <a href="contact.php" class="btn btn-primary">Book Professional Install</a>
                        <button type="button" id="reset-checker" class="btn btn-secondary">Check Another Zip</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section testimonial-section">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 700px; margin-bottom: 5rem;">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Stories of Connected Homes</h2>
            <p style="color: var(--text-secondary);">Read how our local Hayward installation specialists resolved tree obstructions and set up clear signals.</p>
        </div>
        
        <div class="testimonial-carousel-container">
            <div class="testimonial-track" id="testimonial-track">
                <!-- Testimonial 1 -->
                <div class="testimonial-slide">
                    <p class="testimonial-quote">
                        "We were told we couldn't get internet because of our redwood tree canopy. RuralNet came out, installed a custom 30-foot ground pole mount, and now we get 200 Mbps! A complete game changer for working from home."
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-author-info">
                            <p class="testimonial-author-name">Sarah Mitchell</p>
                            <p class="testimonial-author-location">Hayward Hills, CA</p>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 2 -->
                <div class="testimonial-slide">
                    <p class="testimonial-quote">
                        "Our ranch covers 40 acres and we needed Wi-Fi in the horse barn. They set up an outdoor wireless bridge that works flawlessly, giving us stable connections for security cameras and equipment."
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-author-info">
                            <p class="testimonial-author-name">David Vance</p>
                            <p class="testimonial-author-location">Castro Valley, CA</p>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 3 -->
                <div class="testimonial-slide">
                    <p class="testimonial-quote">
                        "We had slow DSL for years. RuralNet upgraded us to a 5G fixed wireless setup with an outdoor antenna. The service is incredibly stable, and the installation was extremely clean and professional."
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-author-info">
                            <p class="testimonial-author-name">Marcus Brody</p>
                            <p class="testimonial-author-location">San Lorenzo, CA</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="carousel-dots">
                <button class="carousel-dot active" aria-label="Slide 1"></button>
                <button class="carousel-dot" aria-label="Slide 2"></button>
                <button class="carousel-dot" aria-label="Slide 3"></button>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="section" style="background: radial-gradient(circle at bottom, rgba(16, 185, 129, 0.06) 0%, rgba(248, 250, 252, 0) 70%); border-top: 1px solid var(--border-light);">
    <div class="container text-center">
        <h2 style="font-size: 2.75rem; margin-bottom: 1.5rem;">Ready to Get Your Starlink Installed?</h2>
        <p class="subtitle mx-auto">
            Book an onsite look-angle survey and obstruction audit in Hayward or surrounding areas today.
        </p>
        <a href="contact.php" class="btn btn-primary" style="margin-top: 1rem;">
            Schedule Starlink Survey
            <i data-feather="calendar"></i>
        </a>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
