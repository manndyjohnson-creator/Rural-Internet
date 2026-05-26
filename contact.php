<?php
$pageTitle = "Request Onsite Survey & Quote | RuralNet Installers";
$metaDescription = "Ready to set up your Starlink? Contact our local Hayward specialists for obstruction mapping, cabling, and mounting installs.";
include 'includes/header.php';
?>

<!-- Contact Header Section -->
<section class="section" style="padding-top: 6rem; padding-bottom: 4rem; background: var(--gradient-dark);">
    <div class="container text-center mx-auto" style="max-width: 800px;">
        <h1 style="font-size: 3rem; margin-bottom: 1.5rem;">Request an Onsite Survey</h1>
        <p class="subtitle mx-auto">
            Ready to secure a stable connection? Provide details about your property terrain below, and our technicians will run a topographic look-angle analysis.
        </p>
    </div>
</section>

<!-- Contact Info & Form -->
<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Left Side: Office Info -->
            <div class="contact-info-panel">
                <h2 style="font-size: 2.25rem; margin-bottom: 1rem;">Local Hayward Office</h2>
                <p style="color: var(--text-secondary); margin-bottom: 3rem; font-size: 0.95rem;">
                    Have questions regarding Starlink accounts, custom poles, or outbuilding Wi-Fi mesh bridges? Reach out directly.
                </p>
                
                <!-- Info 1 -->
                <div class="info-item">
                    <div class="info-icon">
                        <i data-feather="map-pin"></i>
                    </div>
                    <div>
                        <h4 class="info-title">Service Location</h4>
                        <p class="info-text">631 Foster Ct, Hayward, CA 94544</p>
                    </div>
                </div>
                
                <!-- Info 2 -->
                <div class="info-item">
                    <div class="info-icon">
                        <i data-feather="phone"></i>
                    </div>
                    <div>
                        <h4 class="info-title">Call Our Dispatcher</h4>
                        <p class="info-text">510-363 0608 (Mon-Sat, 8am - 6pm)</p>
                    </div>
                </div>
                
                <!-- Info 3 -->
                <div class="info-item">
                    <div class="info-icon">
                        <i data-feather="mail"></i>
                    </div>
                    <div>
                        <h4 class="info-title">Technical Support Email</h4>
                        <p class="info-text">contat@ruralnetinstallers.com</p>
                    </div>
                </div>
            </div>
            
            <!-- Right Side: Form Card -->
            <div class="contact-card">
                <h3 style="font-size: 1.5rem; margin-bottom: 2rem;">Site Survey Quote Form</h3>
                
                <form id="quote-form" autocomplete="on">
                    <div class="form-row">
                        <!-- Name -->
                        <div class="form-group">
                            <label for="q-name" class="form-label">Full Name *</label>
                            <input type="text" id="q-name" name="name" class="form-input" placeholder="John Doe" required>
                        </div>
                        
                        <!-- Email -->
                        <div class="form-group">
                            <label for="q-email" class="form-label">Email Address *</label>
                            <input type="email" id="q-email" name="email" class="form-input" placeholder="john@example.com" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <!-- Phone -->
                        <div class="form-group">
                            <label for="q-phone" class="form-label">Phone Number *</label>
                            <input type="tel" id="q-phone" name="phone" class="form-input" placeholder="(510) 555-0199" required>
                        </div>
                        
                        <!-- Zip Code -->
                        <div class="form-group">
                            <label for="q-zip" class="form-label">Zip Code *</label>
                            <input type="text" id="q-zip" name="zip" class="form-input" placeholder="94541" pattern="\d{5}" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <!-- Current Provider -->
                        <div class="form-group">
                            <label for="q-provider" class="form-label">Current Internet</label>
                            <select id="q-provider" name="current_provider" class="form-select">
                                <option value="none">No internet provider</option>
                                <option value="dsl">DSL / Dial-up</option>
                                <option value="satellite">HughesNet / Viasat</option>
                                <option value="lte">4G/LTE Hotspot</option>
                            </select>
                        </div>
                        
                        <!-- Canopy Density -->
                        <div class="form-group">
                            <label for="q-canopy" class="form-label">Tree Canopy Density</label>
                            <select id="q-canopy" name="canopy_density" class="form-select">
                                <option value="clear">Clear (Open sky visibility)</option>
                                <option value="light">Light (Few branches/trees)</option>
                                <option value="dense">Dense (Heavily wooded)</option>
                                <option value="unknown">Not sure / Need assessment</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Preferred Mount -->
                    <div class="form-group">
                        <label for="q-mount" class="form-label">Desired Mounting Array</label>
                        <select id="q-mount" name="mount_type" class="form-select">
                            <option value="eave">Standard Starlink Roof-Eave Mount</option>
                            <option value="chimney">Starlink Chimney Strap Bracket</option>
                            <option value="pole">Starlink Ground Pole Mount (Concrete)</option>
                            <option value="bridge">Outbuilding Point-to-Point Wireless Bridge</option>
                            <option value="unknown">Unsure (Request technician recommendation)</option>
                        </select>
                    </div>
                    
                    <!-- Project Details -->
                    <div class="form-group full-width">
                        <label for="q-details" class="form-label">Special Installation Requests</label>
                        <textarea id="q-details" name="details" class="form-textarea" placeholder="Example: Need to wire connections to an outbuilding barn 200 feet away, or specify custom look-angle concerns..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                        Submit Survey Request
                        <i data-feather="send"></i>
                    </button>
                    
                    <!-- Status message display -->
                    <div id="form-status" class="form-status"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
