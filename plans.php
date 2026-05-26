<?php
$pageTitle = "Starlink Installation Packages & Cost Estimator | RuralNet Installers";
$metaDescription = "Compare our Starlink installation packages including eave mounts, concrete ground poles, and multi-room mesh setups. Get a live estimate.";
include 'includes/header.php';
?>

<!-- Pricing Intro Section -->
<section class="section" style="padding-top: 6rem; padding-bottom: 4rem;">
    <div class="container text-center mx-auto" style="max-width: 800px;">
        <h1 style="font-size: 3rem; margin-bottom: 1.5rem;">Starlink Installation Packages</h1>
        <p class="subtitle mx-auto">
            Choose the mounting package that fits your home's layout. We handle obstruction mapping, cable runs, routing, and alignment.
        </p>
    </div>
</section>

<!-- Plans Grid -->
<section class="section" style="padding-top: 0; padding-bottom: 6rem;">
    <div class="container">
        <div class="plans-grid">
            <!-- Plan 1 -->
            <div class="plan-card">
                <div class="plan-icon">
                    <i data-feather="home"></i>
                </div>
                <h3 class="plan-name">Standard Eave Mount</h3>
                <p class="plan-desc">Best for homes with clear roof look-angles and no tall tree blockages.</p>
                <div class="plan-price-block">
                    <span class="plan-price-currency">$</span>
                    <span class="plan-price-amount">199</span>
                    <span class="plan-price-period">one-time</span>
                </div>
                <ul class="plan-features">
                    <li><i data-feather="check"></i> Under-eave heavy-duty bracket</li>
                    <li><i data-feather="check"></i> Standard adapter fitment</li>
                    <li><i data-feather="check"></i> Up to 75ft shielded cabling run</li>
                    <li><i data-feather="check"></i> Starlink router boot & test</li>
                </ul>
                <a href="contact.php" class="btn btn-secondary" style="width: 100%; justify-content: center;">Choose Eave Mount</a>
            </div>
            
            <!-- Plan 2 (Popular) -->
            <div class="plan-card popular">
                <div class="plan-icon">
                    <i data-feather="anchor"></i>
                </div>
                <h3 class="plan-name">Ground Pole Mount</h3>
                <p class="plan-desc">Best for heavily wooded yards. Dish is mounted on a steel pole set in concrete.</p>
                <div class="plan-price-block">
                    <span class="plan-price-currency">$</span>
                    <span class="plan-price-amount">349</span>
                    <span class="plan-price-period">one-time</span>
                </div>
                <ul class="plan-features">
                    <li><i data-feather="check"></i> 10-20ft schedule-40 steel pole</li>
                    <li><i data-feather="check"></i> Concrete footing foundation pour</li>
                    <li><i data-feather="check"></i> Topography lookup & angle check</li>
                    <li><i data-feather="check"></i> Waterproof cabling protection</li>
                </ul>
                <a href="contact.php" class="btn btn-primary" style="width: 100%; justify-content: center;">Choose Ground Pole</a>
            </div>
            
            <!-- Plan 3 -->
            <div class="plan-card">
                <div class="plan-icon">
                    <i data-feather="wifi"></i>
                </div>
                <h3 class="plan-name">Mesh Wi-Fi & Bridge</h3>
                <p class="plan-desc">Best for large ranches or outbuildings requiring wireless links to barns.</p>
                <div class="plan-price-block">
                    <span class="plan-price-currency">$</span>
                    <span class="plan-price-amount">499</span>
                    <span class="plan-price-period">one-time</span>
                </div>
                <ul class="plan-features">
                    <li><i data-feather="check"></i> Starlink alignment & eave mount</li>
                    <li><i data-feather="check"></i> Ethernet bypass adapter integration</li>
                    <li><i data-feather="check"></i> Point-to-point bridge config</li>
                    <li><i data-feather="check"></i> Multi-router mesh setup</li>
                </ul>
                <a href="contact.php" class="btn btn-secondary" style="width: 100%; justify-content: center;">Choose Mesh Setup</a>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Cost Estimator Section -->
<section class="section" style="background-color: var(--bg-tertiary); border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 700px; margin-bottom: 4rem;">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Installation Cost Estimator</h2>
            <p style="color: var(--text-secondary);">
                Estimate hardware mounts and cabling costs. Slide for custom cable run lengths and select optional signal boosters.
            </p>
        </div>
        
        <div class="estimator-container">
            <!-- Left Side: Config Controls -->
            <div class="estimator-config">
                <!-- Cable Run Slider -->
                <div class="estimator-group">
                    <label class="estimator-label">
                        <span>Cable Run Distance</span>
                        <span id="cable-val" class="estimator-val-bubble">50 ft</span>
                    </label>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">
                        Determines the outdoor-grade shielded Ethernet cable required from the mounting array to your indoor router. (First 50ft is included in base fee).
                    </p>
                    <input type="range" id="cable-range" class="slider-input" min="50" max="300" step="10" value="50">
                </div>
                
                <!-- Additional Hardware Upgrades -->
                <div class="estimator-group">
                    <label class="estimator-label">Mounting & Networking Upgrades</label>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem;">
                        Select specialized installation hardware and Wi-Fi extension units below.
                    </p>
                    
                    <div class="checkbox-grid">
                        <!-- Upgrade 1 -->
                        <div class="checkbox-card">
                            <input type="checkbox" id="pole-mount">
                            <div class="custom-checkbox-indicator">
                                <i data-feather="check" style="width: 12px; height: 12px;"></i>
                            </div>
                            <div class="checkbox-info">
                                <p class="checkbox-label-text">Custom Ground Pole Mount</p>
                                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.15rem;">Bypasses tree canopy (+$149)</p>
                            </div>
                        </div>
                        
                        <!-- Upgrade 2 -->
                        <div class="checkbox-card">
                            <input type="checkbox" id="booster">
                            <div class="custom-checkbox-indicator">
                                <i data-feather="check" style="width: 12px; height: 12px;"></i>
                            </div>
                            <div class="checkbox-info">
                                <p class="checkbox-label-text">Wi-Fi Signal Booster</p>
                                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.15rem;">Covers barns & outbuildings (+$129)</p>
                            </div>
                        </div>
                        
                        <!-- Upgrade 3 -->
                        <div class="checkbox-card">
                            <input type="checkbox" id="surge">
                            <div class="custom-checkbox-indicator">
                                <i data-feather="check" style="width: 12px; height: 12px;"></i>
                            </div>
                            <div class="checkbox-info">
                                <p class="checkbox-label-text">Inline Surge Protector</p>
                                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.15rem;">Lightning strike protection (+$49)</p>
                            </div>
                        </div>
                        
                        <!-- Upgrade 4 -->
                        <div class="checkbox-card">
                            <input type="checkbox" id="multi-router">
                            <div class="custom-checkbox-indicator">
                                <i data-feather="check" style="width: 12px; height: 12px;"></i>
                            </div>
                            <div class="checkbox-info">
                                <p class="checkbox-label-text">Dual Mesh Routers</p>
                                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.15rem;">Eliminates dead zones inside (+$199)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side: Estimate Breakdown Summary -->
            <div class="estimator-summary">
                <div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-light); padding-bottom: 0.75rem;">
                        Pricing Estimate
                    </h3>
                    
                    <ul class="price-breakdown">
                        <li class="price-item">
                            <span>Standard Onsite Labor & Setup</span>
                            <span id="price-base">$199</span>
                        </li>
                        <li class="price-item">
                            <span>Shielded Cable Extension</span>
                            <span id="price-cable">$0.00</span>
                        </li>
                        <li class="price-item">
                            <span>Selected Mounts & Networking</span>
                            <span id="price-options">$0</span>
                        </li>
                        <li class="price-item total">
                            <span>Estimated Upfront Cost</span>
                            <span id="total-amount" class="total-amount">$199</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <p style="font-size: 0.8rem; color: var(--text-muted); line-height: 1.4; margin-bottom: 1.5rem;">
                        *Estimated price does not include provider monthly service subscription plans or official manufacturer hardware kits (such as Starlink Flat High Performance kit). Final site quote depends on canopy obstructions.
                    </p>
                    <a href="contact.php" class="btn btn-accent" style="width: 100%; justify-content: center;">
                        Book Site Alignment Survey
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
