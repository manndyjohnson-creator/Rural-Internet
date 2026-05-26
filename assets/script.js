document.addEventListener('DOMContentLoaded', () => {
    
    /* ==========================================
       1. GLOBAL NAVIGATION & SCROLL EFFECT
       ========================================== */
    const header = document.querySelector('.header');
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.getElementById('nav-menu');

    // Sticky header on scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 30) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }
    });

    // Mobile nav toggle
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            
            // Toggle hamburger icon between menu and close
            const icon = menuToggle.querySelector('i');
            if (icon) {
                if (navMenu.classList.contains('active')) {
                    icon.setAttribute('data-feather', 'x');
                } else {
                    icon.setAttribute('data-feather', 'menu');
                }
                feather.replace();
            }
        });
    }


    /* ==========================================
       2. INTERACTIVE TESTIMONIAL CAROUSEL
       ========================================== */
    const track = document.getElementById('testimonial-track');
    const dots = document.querySelectorAll('.carousel-dot');
    
    if (track && dots.length > 0) {
        let currentIndex = 0;
        let slideInterval;

        const updateCarousel = (index) => {
            currentIndex = index;
            // Shift the track
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            
            // Update dots
            dots.forEach((dot, idx) => {
                if (idx === currentIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        };

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                clearInterval(slideInterval);
                updateCarousel(index);
                startAutoSlide();
            });
        });

        const startAutoSlide = () => {
            slideInterval = setInterval(() => {
                let nextIndex = (currentIndex + 1) % dots.length;
                updateCarousel(nextIndex);
            }, 6000);
        };

        startAutoSlide();
    }


    /* ==========================================
       3. COVERAGE CHECKER SIMULATION (HOME PAGE)
       ========================================== */
    const checkerForm = document.getElementById('checker-form');
    const scannerWrapper = document.getElementById('scanner-animation');
    const progressFill = document.getElementById('scanner-progress-fill');
    const scannerStatus = document.getElementById('scanner-status');
    const checkerResults = document.getElementById('checker-results');

    if (checkerForm) {
        checkerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const zipInput = document.getElementById('zip-code-input');
            const zipValue = zipInput.value.trim();

            if (!/^\d{5}$/.test(zipValue)) {
                alert('Please enter a valid 5-digit zip code.');
                return;
            }

            // Hide form and results
            checkerForm.style.display = 'none';
            checkerResults.style.display = 'none';
            scannerWrapper.style.display = 'block';

            // Reset loader
            progressFill.style.width = '0%';
            
            const statusMessages = [
                { time: 0, text: 'Initializing satellite connectivity...' },
                { time: 800, text: 'Scanning topography & forest canopy density...' },
                { time: 1600, text: 'Calculating elevation angle and coordinates...' },
                { time: 2400, text: 'Finalizing broadband network availability...' }
            ];

            statusMessages.forEach(msg => {
                setTimeout(() => {
                    scannerStatus.textContent = msg.text;
                }, msg.time);
            });

            // Animate progress bar
            let width = 0;
            const interval = setInterval(() => {
                width += 1.5;
                if (width >= 100) {
                    width = 100;
                    clearInterval(interval);
                }
                progressFill.style.width = `${width}%`;
            }, 40);

            // Simulation finish
            setTimeout(() => {
                clearInterval(interval);
                progressFill.style.width = '100%';
                
                setTimeout(() => {
                    scannerWrapper.style.display = 'none';
                    displayResults(zipValue);
                }, 300);
            }, 3000);
        });

        const displayResults = (zip) => {
            const planTitle = document.getElementById('res-plan-title');
            const planDesc = document.getElementById('res-plan-desc');
            const dlVal = document.getElementById('res-dl');
            const ulVal = document.getElementById('res-ul');
            const latVal = document.getElementById('res-lat');
            
            // Randomly customize recommended packages based on zip
            const lastDigit = parseInt(zip.charAt(4));
            
            if (lastDigit % 3 === 0) {
                // Standard Eave Mount
                planTitle.innerHTML = 'Standard Eave Mount <span class="text-gradient-primary">Available</span>';
                planDesc.textContent = 'Clear northern sightlines. Standard roof-eave bracket installation recommended.';
                dlVal.innerHTML = '220 <span>Mbps</span>';
                ulVal.innerHTML = '30 <span>Mbps</span>';
                latVal.innerHTML = '28 <span>ms</span>';
            } else if (lastDigit % 3 === 1) {
                // Ground Pole Mount
                planTitle.innerHTML = 'Ground Pole Mount <span class="text-gradient-primary">Available</span>';
                planDesc.textContent = 'Partial tree obstruction detected. Concrete ground pole mount recommended to bypass branches.';
                dlVal.innerHTML = '180 <span>Mbps</span>';
                ulVal.innerHTML = '25 <span>Mbps</span>';
                latVal.innerHTML = '30 <span>ms</span>';
            } else {
                // Mesh & Bridge
                planTitle.innerHTML = 'Mesh & Outbuilding Bridge <span class="text-gradient-primary">Available</span>';
                planDesc.textContent = 'Excellent line-of-sight across property. Starlink setup with wireless outbuilding bridges recommended.';
                dlVal.innerHTML = '220 <span>Mbps</span>';
                ulVal.innerHTML = '30 <span>Mbps</span>';
                latVal.innerHTML = '28 <span>ms</span>';
            }

            checkerResults.style.display = 'block';
            checkerResults.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        };

        // Reset button on result card
        const resetBtn = document.getElementById('reset-checker');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                checkerResults.style.display = 'none';
                checkerForm.style.display = 'flex';
                document.getElementById('zip-code-input').value = '';
            });
        }
    }


    /* ==========================================
       4. INTERACTIVE COST ESTIMATOR (PLANS PAGE)
       ========================================== */
    const cableSlider = document.getElementById('cable-range');
    const cableValBubble = document.getElementById('cable-val');
    const checkboxCards = document.querySelectorAll('.checkbox-card');
    
    if (cableSlider) {
        const updateBubble = () => {
            const val = cableSlider.value;
            cableValBubble.textContent = `${val} ft`;
        };
        
        cableSlider.addEventListener('input', () => {
            updateBubble();
            calculateEstimate();
        });
        updateBubble();
    }

    checkboxCards.forEach(card => {
        const checkbox = card.querySelector('input[type="checkbox"]');
        if (checkbox) {
            card.addEventListener('click', (e) => {
                // Prevent double trigger if clicking input directly
                if (e.target !== checkbox) {
                    checkbox.checked = !checkbox.checked;
                }
                
                if (checkbox.checked) {
                    card.classList.add('active');
                } else {
                    card.classList.remove('active');
                }
                calculateEstimate();
            });
        }
    });

    const calculateEstimate = () => {
        const baseCost = 199;
        
        // Cable cost calculation (first 50ft included, then $1.50 per ft)
        const cableLength = cableSlider ? parseInt(cableSlider.value) : 50;
        const extraCableLength = Math.max(0, cableLength - 50);
        const cableCost = extraCableLength * 1.5;

        // Check options
        let optionCosts = 0;

        checkboxCards.forEach(card => {
            const checkbox = card.querySelector('input[type="checkbox"]');
            if (checkbox && checkbox.checked) {
                const type = checkbox.id;
                if (type === 'pole-mount') {
                    optionCosts += 149;
                } else if (type === 'booster') {
                    optionCosts += 129;
                } else if (type === 'surge') {
                    optionCosts += 49;
                } else if (type === 'multi-router') {
                    optionCosts += 199;
                }
            }
        });

        const totalCost = baseCost + cableCost + optionCosts;

        // Update UI breakdown values
        const basePriceEl = document.getElementById('price-base');
        const cablePriceEl = document.getElementById('price-cable');
        const optionsPriceEl = document.getElementById('price-options');
        const totalAmountEl = document.getElementById('total-amount');

        if (basePriceEl) basePriceEl.textContent = `$${baseCost}`;
        if (cablePriceEl) cablePriceEl.textContent = `$${cableCost.toFixed(2)}`;
        if (optionsPriceEl) optionsPriceEl.textContent = `$${optionCosts}`;
        
        if (totalAmountEl) {
            // Animate cost change
            const currentTotal = parseInt(totalAmountEl.textContent.replace('$', '')) || 0;
            animatePriceCounter(totalAmountEl, currentTotal, totalCost);
        }
    };

    const animatePriceCounter = (element, start, end) => {
        let startTimestamp = null;
        const duration = 200; // ms
        
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = `$${value}`;
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                element.textContent = `$${end.toFixed(0)}`;
            }
        };
        
        window.requestAnimationFrame(step);
    };

    // Run initial estimate calculation on plans page load
    if (document.getElementById('total-amount')) {
        calculateEstimate();
    }


    /* ==========================================
       5. FAQ ACCORDION (ABOUT PAGE)
       ========================================== */
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentElement;
            const answer = item.querySelector('.faq-answer');
            const isActive = item.classList.contains('active');
            
            // Close all other FAQs
            document.querySelectorAll('.faq-item').forEach(faqItem => {
                faqItem.classList.remove('active');
                faqItem.querySelector('.faq-answer').style.maxHeight = null;
            });
            
            if (!isActive) {
                item.classList.add('active');
                answer.style.maxHeight = answer.scrollHeight + 'px';
            }
        });
    });


    /* ==========================================
       6. AJAX CONTACT & QUOTE FORM VALIDATION
       ========================================== */
    const quoteForm = document.getElementById('quote-form');
    const formStatus = document.getElementById('form-status');

    if (quoteForm) {
        quoteForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const name = document.getElementById('q-name').value.trim();
            const email = document.getElementById('q-email').value.trim();
            const phone = document.getElementById('q-phone').value.trim();
            const zip = document.getElementById('q-zip').value.trim();

            if (!name || !email || !phone || !zip) {
                showFormStatus('Please fill in all required fields.', 'error');
                return;
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showFormStatus('Please enter a valid email address.', 'error');
                return;
            }

            if (!/^\d{5}$/.test(zip)) {
                showFormStatus('Please enter a valid 5-digit zip code.', 'error');
                return;
            }

            showFormStatus('Submitting your site survey request...', 'info');
            const submitBtn = quoteForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            // Submit using Fetch API
            const formData = new FormData(quoteForm);
            fetch('submit_quote.php', {
                method: 'POST',
                body: formData
            })
            .then(res => {
                if (!res.ok) throw new Error('Network response not ok');
                return res.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    showFormStatus(data.message, 'success');
                    quoteForm.reset();
                    document.querySelectorAll('.checkbox-card').forEach(card => card.classList.remove('active'));
                    if (document.getElementById('total-amount')) {
                        calculateEstimate();
                    }
                } else {
                    showFormStatus(data.message, 'error');
                }
            })
            .catch(err => {
                showFormStatus('An error occurred while submitting. Please check your network and try again.', 'error');
            })
            .finally(() => {
                if (submitBtn) submitBtn.disabled = false;
            });
        });

        const showFormStatus = (msg, type) => {
            if (!formStatus) return;
            formStatus.className = 'form-status'; // reset
            formStatus.textContent = msg;
            
            if (type === 'success') {
                formStatus.classList.add('success');
            } else if (type === 'error') {
                formStatus.classList.add('error');
            } else {
                formStatus.style.display = 'block';
                formStatus.style.backgroundColor = 'rgba(6, 182, 212, 0.1)';
                formStatus.style.color = 'var(--color-secondary)';
                formStatus.style.border = '1px solid rgba(6, 182, 212, 0.2)';
            }
        };
    }
});
