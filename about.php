<?php
$pageTitle = "About Our Mission & FAQ | RuralNet Installers";
$metaDescription = "Professional Starlink satellite mounting and cabling specialists in Hayward, California. Learn about our roof, eave, and pole alignment standards.";
include 'includes/header.php';
?>

<!-- About Hero Section -->
<section class="section" style="padding-top: 6rem; padding-bottom: 4rem; background: var(--gradient-dark);">
    <div class="container text-center mx-auto" style="max-width: 800px;">
        <h1 style="font-size: 3rem; margin-bottom: 1.5rem;">Connecting Rural Communities</h1>
        <p class="subtitle mx-auto">
            We believe that living in a remote, beautiful area shouldn't limit your ability to work, study, or stream.
        </p>
    </div>
</section>

<!-- Company Details Grid -->
<section class="section">
    <div class="container">
        <div class="grid-2" style="align-items: center; margin-bottom: 5rem;">
            <div>
                <h2 style="font-size: 2rem; margin-bottom: 1.5rem;">The RuralNet Mission</h2>
                <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.95rem; line-height: 1.7;">
                    RuralNet Installers was founded in Hayward, CA, to solve a critical issue faced by remote residents: major telecom providers refuse to run high-speed lines to low-density areas, leaving families with few options. 
                </p>
                <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.95rem; line-height: 1.7;">
                    Standard satellite installers often refuse to work on high roofs, climb tall masts, or perform the detailed obstruction mapping required to bypass heavy forest canopies. We step in where they won't, using specialized technology to guarantee a clear signal path.
                </p>
            </div>
            
            <div class="card" style="background: var(--bg-secondary); border-color: rgba(16, 185, 129, 0.25);">
                <h3 style="font-size: 1.25rem; margin-bottom: 1.25rem; color: var(--color-primary);">Our Core Commitments</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 1rem; font-size: 0.9rem; color: var(--text-secondary);">
                    <li style="display: flex; gap: 0.75rem; align-items: flex-start;">
                        <i data-feather="target" style="color: var(--color-primary); width: 18px; min-width: 18px; margin-top: 2px;"></i>
                        <span><strong>Precision Alignment:</strong> We calibrate Starlink look-angles within 0.5 degrees for maximum speed.</span>
                    </li>
                    <li style="display: flex; gap: 0.75rem; align-items: flex-start;">
                        <i data-feather="shield" style="color: var(--color-primary); width: 18px; min-width: 18px; margin-top: 2px;"></i>
                        <span><strong>Surge Protection:</strong> Full electrical grounding on all external coax and CAT6 cabling.</span>
                    </li>
                    <li style="display: flex; gap: 0.75rem; align-items: flex-start;">
                        <i data-feather="cloud-rain" style="color: var(--color-primary); width: 18px; min-width: 18px; margin-top: 2px;"></i>
                        <span><strong>Weatherproofing:</strong> Industrial silicone sealant and drip loops on entry portals.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section (Interactive Accordion) -->
<section class="section" style="background-color: var(--bg-tertiary); border-top: 1px solid var(--border-light); border-bottom: 1px solid var(--border-light);">
    <div class="container">
        <div class="text-center mx-auto" style="max-width: 700px; margin-bottom: 4rem;">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Frequently Asked Questions</h2>
            <p style="color: var(--text-secondary);">Find answers to common questions about Starlink installation, hardware mounts, and configurations.</p>
        </div>
        
        <div class="faq-list">
            <!-- FAQ Item 1 -->
            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>Do I need to buy the Starlink equipment myself?</span>
                    <i data-feather="chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        Yes. Because satellite equipment is linked directly to your billing account, you should order the kit (satellite dish and router) directly from Starlink.com. Once you receive your order tracking confirmation, contact us to schedule our team for the mounting and cabling.
                    </div>
                </div>
            </div>
            
            <!-- FAQ Item 2 -->
            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>What happens if trees are blocking my roof's line-of-sight?</span>
                    <i data-feather="chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        Redwood and pine tree canopies are the most common challenges in rural California. We handle this by using roof-eave extension mounts, chimney brackets, or setting up a dedicated ground pole mount (typically a 10 to 20-foot galvanized steel pipe anchored in concrete) at a distance where the trees do not obstruct the satellite horizon.
                    </div>
                </div>
            </div>
            
            <!-- FAQ Item 3 -->
            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>Does heavy rain or wind affect the Starlink connection?</span>
                    <i data-feather="chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        Modern Starlink terminal dishes are extremely rugged. They include automatic heading tracking motors and active heaters to melt frost and snow. While heavy East Bay downpours can cause slight signal attenuation (rain fade), they rarely lead to total connection outages.
                    </div>
                </div>
            </div>
            
            <!-- FAQ Item 4 -->
            <div class="faq-item">
                <button type="button" class="faq-question">
                    <span>Can you extend the Starlink Wi-Fi signal to my barn or workshop?</span>
                    <i data-feather="chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        Absolutely. We install high-performance point-to-point wireless transceivers to bridge the Starlink signal between outbuildings without having to trench physical lines. This allows you to extend high-speed Starlink Wi-Fi from your main house up to 10 miles away, enabling security cameras and smart systems.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
