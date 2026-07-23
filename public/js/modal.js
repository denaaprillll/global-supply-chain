/**
 * Professional Modal System for DaisyRisk Landing Page
 * Handles About Platform and Contact modals with smooth animations
 */

class DaisyModal {
    constructor() {
        this.activeModal = null;
        this.originalBodyOverflow = null;
        this.init();
    }

    init() {
        // Bind events
        this.bindEvents();
        
        // Create backdrop if not exists
        this.createBackdrop();
    }

    bindEvents() {
        // Open modal buttons - support multiple buttons with same ID
        const aboutBtns = document.querySelectorAll('#openAboutModal, [id="openAboutModal"]');
        const contactBtns = document.querySelectorAll('#openContactModal, [id="openContactModal"]');
        
        aboutBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.openModal('aboutModal');
            });
        });
        
        contactBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.openModal('contactModal');
            });
        });

        // Close buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-close')) {
                this.closeModal();
            }
        });

        // Backdrop click
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-backdrop')) {
                this.closeModal();
            }
        });

        // ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.activeModal) {
                this.closeModal();
            }
        });

        // Contact form submission
        const contactForm = document.getElementById('contactModalForm');
        if (contactForm) {
            contactForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleContactSubmit(e);
            });
        }
    }

    createBackdrop() {
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop';
        backdrop.innerHTML = `
            <div class="modal-container">
                <div class="modal-content" id="modalContent">
                    <!-- Content will be injected here -->
                </div>
            </div>
        `;
        document.body.appendChild(backdrop);
    }

    openModal(modalId) {
        const modalElement = document.getElementById(modalId);
        const backdrop = document.querySelector('.modal-backdrop');
        const modalContent = document.getElementById('modalContent');
        
        if (!modalElement || !backdrop || !modalContent) return;

        // Store current modal
        this.activeModal = modalId;
        
        // Prevent body scroll
        this.originalBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        
        // Copy content to modal
        modalContent.innerHTML = modalElement.innerHTML;
        
        // Show backdrop
        backdrop.classList.add('active');
        
        // Enterprise animation: fade + slide up
        requestAnimationFrame(() => {
            backdrop.classList.add('visible');
        });

        // Add professional entrance animation to modal content
        const container = backdrop.querySelector('.modal-container');
        container.style.animation = 'enterpriseSlideIn 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards';
        
        // Stagger animation for content elements with enterprise timing
        setTimeout(() => {
            this.animateModalContent();
        }, 200);
    }

    closeModal() {
        const backdrop = document.querySelector('.modal-backdrop');
        if (!backdrop || !this.activeModal) return;

        const container = backdrop.querySelector('.modal-container');
        
        // Enterprise animation: fade + scale down
        container.style.animation = 'enterpriseSlideOut 0.4s cubic-bezier(0.55, 0.06, 0.68, 0.19) forwards';
        backdrop.classList.remove('visible');
        
        // Clean up after animation with enterprise timing
        setTimeout(() => {
            backdrop.classList.remove('active');
            this.activeModal = null;
            
            // Restore body scroll
            document.body.style.overflow = this.originalBodyOverflow || '';
        }, 400);
    }

    animateModalContent() {
        const elements = document.querySelectorAll('.modal-animate');
        elements.forEach((el, index) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                el.style.transition = 'all 0.6s cubic-bezier(0.16, 1, 0.3, 1)';
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, 200 + (index * 100));
        });
    }

    handleContactSubmit(e) {
        const form = e.target;
        const submitBtn = form.querySelector('.submit-btn');
        const originalText = submitBtn.innerHTML;
        
        // Simple validation
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.style.borderColor = '#ef4444';
                field.classList.add('shake');
                setTimeout(() => field.classList.remove('shake'), 500);
            } else {
                field.style.borderColor = '#d1d5db';
            }
        });
        
        if (isValid) {
            // Animate button
            submitBtn.innerHTML = '✓ Pesan Terkirim!';
            submitBtn.style.background = '#10b981';
            
            // Show success message
            setTimeout(() => {
                this.showSuccessMessage();
                form.reset();
                
                // Reset button after delay
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.style.background = '';
                }, 2000);
            }, 1000);
        } else {
            // Shake form for invalid submission
            const formContainer = form.closest('.modal-form-container');
            if (formContainer) {
                formContainer.classList.add('shake');
                setTimeout(() => formContainer.classList.remove('shake'), 500);
            }
        }
    }

    showSuccessMessage() {
        const successDiv = document.createElement('div');
        successDiv.className = 'success-toast';
        successDiv.innerHTML = `
            <div class="success-content">
                <span class="success-icon">✅</span>
                <span>Pesan berhasil dikirim! Tim kami akan merespons dalam 24 jam.</span>
            </div>
        `;
        
        document.body.appendChild(successDiv);
        
        // Animate in
        setTimeout(() => successDiv.classList.add('show'), 100);
        
        // Remove after delay
        setTimeout(() => {
            successDiv.classList.remove('show');
            setTimeout(() => document.body.removeChild(successDiv), 300);
        }, 4000);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new DaisyModal();
});

// CSS Animations - Inject into page
const modalStyles = `
<style>
/* Modal Backdrop */
.modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    padding: 20px;
}

.modal-backdrop.active {
    visibility: visible;
}

.modal-backdrop.visible {
    opacity: 1;
}

.modal-container {
    width: 100%;
    max-width: 1200px;
    max-height: 90vh;
    background: #FFFDF7;
    border-radius: 24px;
    box-shadow: 
        0 25px 50px -12px rgba(0, 0, 0, 0.25),
        0 0 0 1px rgba(255, 255, 255, 0.2);
    overflow: hidden;
    transform: scale(0.95) translateY(20px);
    opacity: 0;
}

.modal-content {
    height: 100%;
    overflow-y: auto;
}

/* Enterprise Animations */
@keyframes enterpriseSlideIn {
    0% {
        transform: scale(0.9) translateY(40px);
        opacity: 0;
    }
    50% {
        transform: scale(0.95) translateY(20px);
        opacity: 0.7;
    }
    100% {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
}

@keyframes enterpriseSlideOut {
    0% {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
    100% {
        transform: scale(0.92) translateY(-30px);
        opacity: 0;
    }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

.shake {
    animation: shake 0.5s ease-in-out;
}

/* Success Toast */
.success-toast {
    position: fixed;
    top: 30px;
    right: 30px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 16px 24px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    z-index: 10001;
    transform: translateX(400px);
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.success-toast.show {
    transform: translateX(0);
    opacity: 1;
}

.success-content {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
}

.success-icon {
    font-size: 18px;
}

/* Responsive */
@media (max-width: 1024px) {
    .modal-container {
        max-width: 95%;
        border-radius: 20px;
    }
}

@media (max-width: 768px) {
    .modal-backdrop {
        padding: 10px;
    }
    
    .modal-container {
        max-width: 100%;
        max-height: 95vh;
        border-radius: 16px;
    }
    
    .success-toast {
        top: 20px;
        right: 20px;
        left: 20px;
        transform: translateY(-100px);
    }
    
    .success-toast.show {
        transform: translateY(0);
    }
}
</style>
`;

// Inject styles
document.head.insertAdjacentHTML('beforeend', modalStyles);