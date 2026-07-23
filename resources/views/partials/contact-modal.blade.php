{{-- Contact Modal Content --}}
<div id="contactModal" style="display: none;">
    {{-- Modal Header --}}
    <div class="contact-modal-header">
        <div class="contact-header-content">
            <div class="contact-title">
                <span class="contact-icon">📞</span>
                <div>
                    <h1>Hubungi Kami</h1>
                    <p>Tim support kami siap membantu Anda 24/7</p>
                </div>
            </div>
            <button class="modal-close" aria-label="Close Modal">
                <span>&times;</span>
            </button>
        </div>
    </div>

    {{-- Modal Body --}}
    <div class="contact-modal-body">
        <div class="contact-grid">
            {{-- Contact Form --}}
            <div class="contact-form-section modal-animate">
                <div class="form-header">
                    <h2>💬 Kirim Pesan</h2>
                    <p>Isi form di bawah ini dan tim kami akan merespons dalam waktu 24 jam.</p>
                </div>

                <div class="modal-form-container">
                    <form id="contactModalForm" class="contact-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_name" class="form-label">Nama Lengkap *</label>
                                <input type="text" id="contact_name" name="name" class="form-input" placeholder="Masukkan nama lengkap Anda" required>
                            </div>

                            <div class="form-group">
                                <label for="contact_email" class="form-label">Email *</label>
                                <input type="email" id="contact_email" name="email" class="form-input" placeholder="nama@perusahaan.com" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_company" class="form-label">Perusahaan</label>
                                <input type="text" id="contact_company" name="company" class="form-input" placeholder="Nama perusahaan atau organisasi">
                            </div>

                            <div class="form-group">
                                <label for="contact_subject" class="form-label">Subjek *</label>
                                <select id="contact_subject" name="subject" class="form-input" required>
                                    <option value="">Pilih kategori pertanyaan</option>
                                    <option value="technical">🔧 Bantuan Teknis</option>
                                    <option value="business">💼 Konsultasi Bisnis</option>
                                    <option value="api">⚡ API & Integrasi</option>
                                    <option value="billing">💳 Billing & Pembayaran</option>
                                    <option value="partnership">🤝 Partnership</option>
                                    <option value="other">❓ Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contact_message" class="form-label">Pesan *</label>
                            <textarea id="contact_message" name="message" class="form-textarea" 
                                      placeholder="Jelaskan pertanyaan atau kebutuhan Anda dengan detail..." required></textarea>
                        </div>

                        <button type="submit" class="submit-btn">
                            📤 Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Contact Information --}}
            <div class="contact-info-section modal-animate">
                <div class="info-header">
                    <h2>📍 Informasi Kontak</h2>
                    <p>Berbagai cara untuk terhubung dengan tim Daisy Risk.</p>
                </div>

                <div class="contact-methods">
                    {{-- Email Support --}}
                    <div class="contact-method modal-animate">
                        <div class="method-icon">📧</div>
                        <div class="method-details">
                            <h4>Email Support</h4>
                            <div class="method-links">
                                <a href="mailto:support@daisyrisk.com">support@daisyrisk.com</a>
                                <a href="mailto:info@daisyrisk.com">info@daisyrisk.com</a>
                            </div>
                            <p class="method-note">Response: < 24 jam</p>
                        </div>
                    </div>

                    {{-- Phone & WhatsApp --}}
                    <div class="contact-method modal-animate">
                        <div class="method-icon">📱</div>
                        <div class="method-details">
                            <h4>Phone & WhatsApp</h4>
                            <div class="method-links">
                                <a href="tel:+628001234567">+62 800 123 4567</a>
                                <a href="https://wa.me/628001234567" target="_blank">WhatsApp Business</a>
                            </div>
                            <p class="method-note">Available: 24/7</p>
                        </div>
                    </div>

                    {{-- Live Chat --}}
                    <div class="contact-method modal-animate">
                        <div class="method-icon">💬</div>
                        <div class="method-details">
                            <h4>Live Chat</h4>
                            <div class="method-links">
                                <span>Chat langsung di platform</span>
                                <span>Available di dashboard user</span>
                            </div>
                            <p class="method-note">Response: < 5 menit</p>
                        </div>
                    </div>

                    {{-- Office Address --}}
                    <div class="contact-method modal-animate">
                        <div class="method-icon">🏢</div>
                        <div class="method-details">
                            <h4>Kantor Pusat</h4>
                            <div class="method-links">
                                <span>Jl. Sudirman No. 123</span>
                                <span>Jakarta Pusat 10220, Indonesia</span>
                            </div>
                            <p class="method-note">Kunjungan by appointment only</p>
                        </div>
                    </div>
                </div>

               
                {{-- Social Media --}}
                <div class="social-section modal-animate">
                    <h3>🌐 Social Media</h3>
                    <div class="social-links">
                        <a href="#" class="social-link" title="LinkedIn">💼</a>
                        <a href="#" class="social-link" title="Twitter">🐦</a>
                        <a href="#" class="social-link" title="YouTube">📺</a>
                        <a href="#" class="social-link" title="GitHub">⚙️</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Contact Modal Styles */
.contact-modal-header {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    padding: 2rem;
    border-bottom: 1px solid #10b981;
}

.contact-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.contact-title {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.contact-icon {
    font-size: 3rem;
}

.contact-title h1 {
    font-size: 2.5rem;
    font-weight: 800;
    color: #1F2937;
    margin: 0;
}

.contact-title p {
    font-size: 1rem;
    color: #6B7280;
    margin: 0;
}

.contact-modal-body {
    padding: 2rem;
    max-height: 60vh;
    overflow-y: auto;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}

/* Form Section */
.form-header {
    margin-bottom: 1.5rem;
}

.form-header h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.5rem;
}

.form-header p {
    color: #6B7280;
    line-height: 1.5;
}

.modal-form-container {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #10b981;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.5rem;
}

.form-input,
.form-textarea {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #d1d5db;
    border-radius: 8px;
    font-size: 0.875rem;
    transition: all 0.2s;
    box-sizing: border-box;
}

.form-input:focus,
.form-textarea:focus {
    outline: none;
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 120px;
    font-family: inherit;
}

.submit-btn {
    width: 100%;
    padding: 0.75rem 1.5rem;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.submit-btn:hover {
    background: linear-gradient(135deg, #059669, #047857);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.response-info {
    text-align: center;
    margin-top: 1rem;
}

.response-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: linear-gradient(45d, #ecfdf5, #d1fae5);
    border: 1px solid #10b981;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #065f46;
}

/* Info Section */
.info-header {
    margin-bottom: 1.5rem;
}

.info-header h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.5rem;
}

.info-header p {
    color: #6B7280;
    line-height: 1.5;
}

.contact-methods {
    margin-bottom: 2rem;
}

.contact-method {
    display: flex;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border-radius: 12px;
    margin-bottom: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border-left: 4px solid #10b981;
    transition: all 0.2s;
}

.contact-method:hover {
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
}

.method-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.method-details h4 {
    font-size: 1.125rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.5rem;
}

.method-links {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    margin-bottom: 0.5rem;
}

.method-links a {
    color: #10b981;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.875rem;
}

.method-links a:hover {
    text-decoration: underline;
}

.method-links span {
    color: #6B7280;
    font-size: 0.875rem;
}

.method-note {
    color: #9CA3AF;
    font-size: 0.75rem;
    margin: 0;
}

/* Office Hours */
.office-hours {
    background: linear-gradient(135deg, #ecfdf5, #d1fae5);
    border: 1px solid #a7f3d0;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.hours-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.hours-header span {
    font-size: 1.25rem;
}

.hours-header h3 {
    font-size: 1.125rem;
    font-weight: 700;
    color: #065f46;
    margin: 0;
}

.hours-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.hours-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem;
    background: rgba(255,255,255,0.5);
    border-radius: 6px;
    font-size: 0.875rem;
}

.hours-item.highlight {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.hours-day {
    font-weight: 600;
    color: #374151;
}

.hours-time {
    color: #6B7280;
}

/* Social Media */
.social-section h3 {
    font-size: 1.125rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 1rem;
}

.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6B7280;
    text-decoration: none;
    transition: all 0.2s;
    font-size: 1.25rem;
}

.social-link:hover {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
}

/* Responsive */
@media (max-width: 1024px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .contact-modal-header,
    .contact-modal-body {
        padding: 1.5rem;
    }
    
    .contact-header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .contact-title h1 {
        font-size: 2rem;
    }
    
    .modal-form-container {
        padding: 1.5rem;
    }
    
    .hours-list {
        gap: 0.25rem;
    }
    
    .social-links {
        justify-content: center;
    }
}
</style>