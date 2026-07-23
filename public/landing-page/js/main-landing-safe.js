/*  ===============================
    DAISYRISK LANDING PAGE JS - SAFE VERSION
    Only essential functionality for landing page
    All functions use defensive programming
    =============================== */

/*  STATE  */
let isDark = true;

/*  THEME TOGGLE (if exists) */
function toggleTheme() {
    isDark = !isDark;
    const htmlRoot = document.getElementById('htmlRoot');
    if (htmlRoot) htmlRoot.classList.toggle('lm', !isDark);
    
    // Landing theme icons (if exist)
    const sunIcon = document.getElementById('suni');
    const moonIcon = document.getElementById('mooni');
    if (sunIcon && moonIcon) {
        sunIcon.style.display = isDark ? 'none' : 'inline';
        moonIcon.style.display = isDark ? 'inline' : 'none';
    }
    
    // Dashboard icons (if exist) - for template compatibility
    const dashSunIcon = document.getElementById('dbSunI');
    const dashMoonIcon = document.getElementById('dbMoonI');
    if (dashSunIcon && dashMoonIcon) {
        dashSunIcon.style.display = isDark ? 'none' : 'inline';
        dashMoonIcon.style.display = isDark ? 'inline' : 'none';
    }
    
    // Dark mode toggle (if exists)
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (darkModeToggle) darkModeToggle.checked = isDark;
    
    // Update charts if they exist
    if (typeof updateChartColors === 'function') {
        try {
            updateChartColors();
        } catch (e) {
            console.warn('Chart colors update failed:', e.message);
        }
    }
}

// Safely attach theme button listener
function initThemeToggle() {
    const themeBtn = document.getElementById('thbtn');
    if (themeBtn) {
        themeBtn.addEventListener('click', toggleTheme);
    }
}

/*  NAVBAR STICKY & MOBILE MENU */
function initNavbar() {
    const navbar = document.getElementById('nbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scr', window.scrollY > 40);
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    }
    
    // Mobile menu toggle
    let mobileMenuOpen = false;
    const mobileToggle = document.getElementById('mbtog');
    const mobileMenu = document.getElementById('mbmenu');
    const barIcon = document.getElementById('barIcon');
    const xIcon = document.getElementById('xIcon');
    
    if (mobileToggle && mobileMenu && barIcon && xIcon) {
        mobileToggle.addEventListener('click', () => {
            mobileMenuOpen = !mobileMenuOpen;
            mobileMenu.classList.toggle('open', mobileMenuOpen);
            mobileMenu.classList.toggle('show', mobileMenuOpen);
            barIcon.style.display = mobileMenuOpen ? 'none' : 'inline';
            xIcon.style.display = mobileMenuOpen ? 'inline' : 'none';
        });
        
        // Close mobile menu when clicking links
        const menuLinks = document.querySelectorAll('#mbmenu a, #mbmenu button');
        menuLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenuOpen = false;
                mobileMenu.classList.remove('open', 'show');
                barIcon.style.display = 'inline';
                xIcon.style.display = 'none';
            });
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', (event) => {
            if (mobileMenuOpen && !mobileMenu.contains(event.target) && !mobileToggle.contains(event.target)) {
                mobileMenuOpen = false;
                mobileMenu.classList.remove('open', 'show');
                barIcon.style.display = 'inline';
                xIcon.style.display = 'none';
            }
        });
    }
}

/*  REVEAL ANIMATIONS (IntersectionObserver for .rv elements) */
function initRevealAnimations() {
    try {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                    }
                });
            }, 
            {
                threshold: 0.1,
                rootMargin: '0px 0px -40px 0px'
            }
        );
        
        const revealElements = document.querySelectorAll('.rv');
        revealElements.forEach(el => revealObserver.observe(el));
    } catch (e) {
        console.warn('Reveal animations failed to initialize:', e.message);
    }
}

/*  VIDEO POPUP (if jQuery and MagnificPopup exist) */
function initVideoPopup() {
    if (typeof $ !== 'undefined' && typeof $.fn.magnificPopup === 'function') {
        try {
            $('.vidpop').magnificPopup({
                type: 'iframe',
                iframe: {
                    patterns: {
                        youtube: {
                            index: 'youtube.com/',
                            id: 'v=',
                            src: 'https://www.youtube.com/embed/%id%?autoplay=1&rel=0'
                        }
                    }
                },
                mainClass: 'mfp-fade',
                removalDelay: 160
            });
        } catch (e) {
            console.warn('Video popup failed to initialize:', e.message);
        }
    }
}

/*  PRICING TOGGLE (if exists - template compatibility) */
function initPricingToggle() {
    const pricingToggle = document.getElementById('ptog');
    if (pricingToggle) {
        pricingToggle.addEventListener('change', function() {
            const isYearly = this.checked;
            const toggleThumb = document.getElementById('ptogThumb');
            if (toggleThumb) {
                toggleThumb.style.transform = isYearly ? 'translateX(24px)' : 'translateX(0)';
            }
            
            // Update pricing values
            const priceValues = document.querySelectorAll('.pv');
            priceValues.forEach(el => {
                if (el.dataset) {
                    el.textContent = isYearly ? (el.dataset.y || el.textContent) : (el.dataset.m || el.textContent);
                }
            });
            
            // Update pricing periods
            const pricePeriods = document.querySelectorAll('.pper');
            pricePeriods.forEach((el, index) => {
                if (index < 2) {
                    el.textContent = isYearly ? 'per month, billed yearly' : 'per month, billed monthly';
                }
            });
        });
    }
}

/*  TAB SWITCHING (for offcanvas login/register - if exists) */
function switchTab(tab) {
    const loginTab = document.getElementById('tabLogin');
    const registerTab = document.getElementById('tabRegister');
    const loginForm = document.getElementById('fLogin');
    const registerForm = document.getElementById('fRegister');
    
    if (!loginTab || !registerTab || !loginForm || !registerForm) {
        return; // Elements don't exist, skip
    }
    
    try {
        if (tab === 'login') {
            loginTab.classList.add('active', 'on');
            registerTab.classList.remove('active', 'on');
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
        } else {
            registerTab.classList.add('active', 'on');
            loginTab.classList.remove('active', 'on');
            registerForm.style.display = 'block';
            loginForm.style.display = 'none';
        }
        
        // Hide error messages
        const loginErr = document.getElementById('loginErr');
        const signupErr = document.getElementById('signupErr');
        if (loginErr) loginErr.style.display = 'none';
        if (signupErr) signupErr.style.display = 'none';
    } catch (e) {
        console.warn('Tab switching failed:', e.message);
    }
}

// Make switchTab globally available for onclick handlers
window.switchTab = switchTab;

function switchToRegister() {
    switchTab('register');
}

// Make switchToRegister globally available
window.switchToRegister = switchToRegister;

/*  SMOOTH SCROLL FUNCTION */
function smoothScrollTo(targetId, event) {
    if (event) event.preventDefault();
    
    const target = document.getElementById(targetId);
    if (!target) return;
    
    try {
        const navbar = document.getElementById('nbar');
        const navbarHeight = navbar ? navbar.offsetHeight : 72;
        const targetTop = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight - 16;
        
        window.scrollTo({
            top: targetTop,
            behavior: 'smooth'
        });
        
        // Close mobile menu if open
        const mobileMenu = document.getElementById('mbmenu');
        const barIcon = document.getElementById('barIcon');
        const xIcon = document.getElementById('xIcon');
        
        if (mobileMenu && mobileMenu.classList.contains('show', 'open')) {
            mobileMenu.classList.remove('show', 'open');
            if (barIcon) barIcon.style.display = 'inline';
            if (xIcon) xIcon.style.display = 'none';
        }
    } catch (e) {
        console.warn('Smooth scroll failed:', e.message);
        // Fallback to regular scroll
        target.scrollIntoView({ behavior: 'smooth' });
    }
}

// Make smoothScrollTo globally available for onclick handlers  
window.smoothScrollTo = smoothScrollTo;

/*  INITIALIZATION */
function initLandingPage() {
    // Initialize all components safely
    initThemeToggle();
    initNavbar(); 
    initRevealAnimations();
    initVideoPopup();
    initPricingToggle();
    
    console.log('DaisyRisk Landing Page initialized successfully');
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLandingPage);
} else {
    initLandingPage();
}

// Also initialize on window load as fallback
window.addEventListener('load', () => {
    // Double-check critical components are working
    const navbar = document.getElementById('nbar');
    if (navbar && !navbar.classList.contains('scr')) {
        // Re-trigger scroll event to ensure navbar state is correct
        window.dispatchEvent(new Event('scroll'));
    }
});

/*  CHART COLORS UPDATE (if charts exist) */
function updateChartColors() {
    // This is a placeholder for chart color updates
    // Only executes if chart instances exist
    try {
        if (typeof ovChartInst !== 'undefined' && ovChartInst) {
            // Update overview chart colors if it exists
        }
        if (typeof anChartInst !== 'undefined' && anChartInst) {
            // Update analytics chart colors if it exists  
        }
    } catch (e) {
        // Silently ignore chart update errors
    }
}

// Make updateChartColors available globally
window.updateChartColors = updateChartColors;