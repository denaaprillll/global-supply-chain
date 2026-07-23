{{-- Footer Component --}}
<footer class="footer-section">
    <div class="footer-main">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="footer-top grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 py-12">
                {{-- Brand Column --}}
                <div class="footer-brand">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center text-xl">
                            🌼
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">
                                Daisy<span class="text-yellow-600">Risk</span>
                            </h3>
                            <p class="text-sm text-gray-500">Supply Chain Intelligence</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        Platform intelligence rantai pasok global yang membantu bisnis membuat keputusan yang lebih cerdas dengan data real-time dan analitik prediktif.
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="social-link w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 hover:bg-yellow-500 hover:text-white transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="social-link w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 hover:bg-yellow-500 hover:text-white transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="#" class="social-link w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 hover:bg-yellow-500 hover:text-white transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.083.346-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.399-.629l-.651 2.432c-.235.909-.870 2.049-1.297 2.749C9.57 23.812 10.763 24.009 12.017 24c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.001z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Platform Links --}}
                <div class="footer-column">
                    <div class="footer-links">
                        <h4 class="text-lg font-semibold text-gray-800 mb-6">Platform</h4>
                        <div class="space-y-3">
                            <button class="footer-link nav-btn" id="openAboutModal">Tentang Platform</button>
                            <a href="{{ route('public.landing') }}" class="footer-link">Dashboard Live</a>
                            <a href="{{ route('login') }}" class="footer-link">Masuk ke Platform</a>
                            <a href="{{ route('register') }}" class="footer-link">Daftar Akun</a>
                        </div>
                    </div>
                </div>

                {{-- Resources Links --}}
                <div class="footer-column">
                    <div class="footer-links">
                        <h4 class="text-lg font-semibold text-gray-800 mb-6">Resources</h4>
                        <div class="space-y-3">
                            <a href="{{ route('info.data-sources') }}" class="footer-link">Sumber Data</a>
                            <a href="{{ route('info.api-docs') }}" class="footer-link">Dokumentasi API</a>
                            <a href="#" class="footer-link">Help Center</a>
                            <a href="#" class="footer-link">Tutorial</a>
                        </div>
                    </div>
                </div>

                {{-- Contact & Legal --}}
                <div class="footer-column">
                    <div class="footer-links">
                        <h4 class="text-lg font-semibold text-gray-800 mb-6">Perusahaan</h4>
                        <div class="space-y-3">
                            <button class="footer-link nav-btn" id="openContactModal">Hubungi Kami</button>
                            <a href="#" class="footer-link">Tentang Kami</a>
                            <a href="#" class="footer-link">Privacy Policy</a>
                            <a href="#" class="footer-link">Terms of Service</a>
                        </div>
                    </div>

                    {{-- Contact Info --}}
                    <div class="mt-8">
                        <h5 class="text-sm font-semibold text-gray-700 mb-3">Kontak Cepat</h5>
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="contact-item">
                                <span>📧</span>
                                <span>info@daisyrisk.com</span>
                            </div>
                            <div class="contact-item">
                                <span>📞</span>
                                <span>+62 800 123 4567</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Bottom --}}
    <div class="footer-bottom">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center py-6 text-sm text-gray-600">
                <div class="mb-4 md:mb-0">
                    <p>&copy; {{ date('Y') }} DaisyRisk. All rights reserved.</p>
                </div>
                <div class="flex items-center gap-6">
                    <span class="text-xs">🌍 Global Supply Chain Intelligence Platform</span>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        <span>System Status: Online</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-section {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 50%, #e2e8f0 100%);
        border-top: 1px solid #e2e8f0;
        margin-top: auto;
    }

    .footer-main {
        position: relative;
    }

    .footer-main::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, #f59e0b, transparent);
        opacity: 0.6;
    }

    .footer-links h4 {
        position: relative;
        padding-bottom: 8px;
    }

    .footer-links h4::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 30px;
        height: 2px;
        background: linear-gradient(90deg, #f59e0b, #fbbf24);
        border-radius: 1px;
    }

    .footer-link {
        color: #64748b;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        display: block;
        padding: 2px 0;
        text-decoration: none;
        background: none;
        border: none;
        font-family: inherit;
        cursor: pointer;
        text-align: left;
    }

    .footer-link:hover {
        color: #f59e0b;
        padding-left: 4px;
    }

    .footer-bottom {
        background: rgba(15, 23, 42, 0.05);
        border-top: 1px solid #e2e8f0;
    }

    .social-link:hover .w-8 {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(245, 158, 11, 0.2);
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    @media (max-width: 768px) {
        .footer-top {
            grid-template-columns: 1fr;
            gap: 35px;
        }

        .footer-bottom {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>