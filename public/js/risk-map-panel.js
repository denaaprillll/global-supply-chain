/**
 * Risk Map Panel Manager - Weather-style UX for Risk Maps
 */
class RiskMapManager {
    constructor(containerId, options = {}) {
        this.containerId = containerId;
        this.map = null;
        this.markers = [];
        this.selectedCountry = null;
        this.countriesData = options.countriesData || [];
        this.riskBreakdownData = options.riskBreakdownData || {};
        this.isPublicMode = options.isPublicMode || false;
        
        this.initializeElements();
        this.initializeMap();
        this.setupEventListeners();
    }

    initializeElements() {
        this.riskPanel = document.getElementById('risk-panel');
        this.panelClose = document.getElementById('risk-panel-close');
        this.countryName = document.getElementById('rsp-country-name');
        this.countryRegion = document.getElementById('rsp-country-region');
        this.countryFlag = document.getElementById('rsp-flag');
        this.riskScoreSection = document.getElementById('rsp-risk-score');
        this.riskScoreValue = document.getElementById('risk-score-value');
        this.riskScoreLevel = document.getElementById('risk-score-level');
        this.panelContent = document.getElementById('risk-panel-content');
        this.actionsSection = document.getElementById('rsp-actions');
        this.detailButton = document.getElementById('rsp-btn-detail');
    }

    initializeMap() {
        this.map = L.map(this.containerId).setView([20, 0], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 18,
        }).addTo(this.map);

        this.addMarkers();
        this.addLegend();

        // Handle map resize when panel opens/closes
        const resizeObserver = new ResizeObserver(entries => {
            setTimeout(() => {
                this.map.invalidateSize();
            }, 300); // Match panel animation duration
        });
        
        const mapSection = document.getElementById('risk-map-section') || document.getElementById('public-map-section');
        if (mapSection) {
            resizeObserver.observe(mapSection);
        }
    }

    setupEventListeners() {
        if (this.panelClose) {
            this.panelClose.addEventListener('click', () => this.closeRiskPanel());
        }
    }

    addMarkers() {
        this.countriesData.forEach(country => {
            this.createCountryMarker(country);
        });
    }

    createCountryMarker(country) {
        // Determine color based on risk level
        let color = '#10B981'; // green (low)
        if (country.risk_score >= 70) {
            color = '#EF4444'; // red (high/critical)
        } else if (country.risk_score >= 40) {
            color = '#F59E0B'; // yellow (medium)
        }

        // Create marker
        const markerSize = 20;
        const marker = L.marker([country.lat, country.lng], {
            icon: L.divIcon({
                className: 'custom-risk-marker',
                html: `
                    <div style="
                        width: ${markerSize}px;
                        height: ${markerSize}px;
                        background: radial-gradient(circle, ${color}, ${color}cc);
                        border: 3px solid white;
                        border-radius: 50%;
                        box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 2px ${color}44;
                        cursor: pointer;
                        transition: all 0.2s ease;
                        position: relative;
                    " onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                `,
                iconSize: [markerSize + 8, markerSize + 8],
                iconAnchor: [(markerSize + 8)/2, (markerSize + 8)/2]
            })
        }).addTo(this.map);

        // Handle click - Show in side panel
        marker.on('click', () => {
            this.showCountryRisk(country);
        });

        // Tooltip on hover
        marker.bindTooltip(`<strong>${country.name}</strong><br>Risk Score: ${country.risk_score.toFixed(1)}`, {
            direction: 'top',
            offset: [0, -5]
        });

        this.markers.push({ marker, country });
    }

    addLegend() {
        const legend = L.control({ position: 'bottomright' });
        legend.onAdd = function() {
            const div = L.DomUtil.create('div', 'legend');
            div.style.cssText = `
                background: rgba(15, 23, 42, 0.95);
                padding: 12px;
                border-radius: 8px;
                border: 1px solid #334155;
                color: #e2e8f0;
                font-size: 12px;
            `;
            div.innerHTML = `
                <div style="font-weight: 600; margin-bottom: 8px;">Risk Level</div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <div style="width: 16px; height: 16px; border-radius: 50%; background: #10B981; border: 2px solid rgba(255,255,255,0.3);"></div>
                    <span>Low (0-39)</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <div style="width: 16px; height: 16px; border-radius: 50%; background: #F59E0B; border: 2px solid rgba(255,255,255,0.3);"></div>
                    <span>Medium (40-69)</span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <div style="width: 16px; height: 16px; border-radius: 50%; background: #EF4444; border: 2px solid rgba(255,255,255,0.3);"></div>
                    <span>High (70-100)</span>
                </div>
            `;
            return div;
        };
        legend.addTo(this.map);
    }

    openRiskPanel() {
        if (this.riskPanel) {
            this.riskPanel.classList.add('open');
        }
    }

    closeRiskPanel() {
        if (this.riskPanel) {
            this.riskPanel.classList.remove('open');
        }
        this.selectedCountry = null;
    }

    showCountryRisk(country) {
        this.selectedCountry = country;

        // Get risk breakdown data
        const breakdown = this.riskBreakdownData[country.iso2] || {
            weather: 0, economy: 0, inflation: 0, currency: 0, port: 0, total: country.risk_score || 0
        };

        // Update header
        if (this.countryName) this.countryName.textContent = country.name;
        if (this.countryRegion) this.countryRegion.textContent = country.region || 'Unknown Region';
        
        if (this.countryFlag && country.flag_url) {
            this.countryFlag.src = country.flag_url;
            this.countryFlag.style.display = 'block';
        } else if (this.countryFlag) {
            this.countryFlag.style.display = 'none';
        }

        // Update risk score
        const totalScore = breakdown.total;
        if (this.riskScoreValue) this.riskScoreValue.textContent = totalScore.toFixed(0);
        
        // Determine risk level and color
        let riskLevel, levelClass;
        if (totalScore >= 70) {
            riskLevel = 'High Risk';
            levelClass = 'risk-level-high';
        } else if (totalScore >= 40) {
            riskLevel = 'Medium Risk';
            levelClass = 'risk-level-medium';
        } else {
            riskLevel = 'Low Risk';
            levelClass = 'risk-level-low';
        }
        
        if (this.riskScoreLevel) {
            this.riskScoreLevel.textContent = riskLevel;
            this.riskScoreLevel.className = `risk-score-level ${levelClass}`;
        }

        if (this.riskScoreSection) this.riskScoreSection.style.display = 'block';

        // Update breakdown content
        this.updateRiskBreakdown(breakdown);

        // Update detail button
        if (this.detailButton && !this.isPublicMode) {
            this.detailButton.href = `/user/countries/${country.iso2}`;
        } else if (this.detailButton && this.isPublicMode) {
            this.detailButton.href = `/login?redirect=${encodeURIComponent(`/user/countries/${country.iso2}`)}`;
            this.detailButton.textContent = '🔓 Login to View Details';
        }

        if (this.actionsSection) this.actionsSection.style.display = 'block';

        // Open panel with animation
        this.openRiskPanel();
    }

    updateRiskBreakdown(breakdown) {
        if (!this.panelContent) return;

        const breakdownHTML = `
            <div class="risk-breakdown">
                <div class="breakdown-title">
                    📊 Risk Score Breakdown
                </div>
                
                <div class="breakdown-item">
                    <div>
                        <div class="breakdown-label">🌤️ Weather</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <div class="breakdown-value">${breakdown.weather.toFixed(1)}</div>
                        <div class="breakdown-bar">
                            <div class="breakdown-fill" style="width: ${Math.min((breakdown.weather/20)*100, 100)}%; background: #3B82F6;"></div>
                        </div>
                    </div>
                </div>

                <div class="breakdown-item">
                    <div>
                        <div class="breakdown-label">💰 Economy</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <div class="breakdown-value">${breakdown.economy.toFixed(1)}</div>
                        <div class="breakdown-bar">
                            <div class="breakdown-fill" style="width: ${Math.min((breakdown.economy/20)*100, 100)}%; background: #10B981;"></div>
                        </div>
                    </div>
                </div>

                <div class="breakdown-item">
                    <div>
                        <div class="breakdown-label">📈 Inflation</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <div class="breakdown-value">${breakdown.inflation.toFixed(1)}</div>
                        <div class="breakdown-bar">
                            <div class="breakdown-fill" style="width: ${Math.min((breakdown.inflation/20)*100, 100)}%; background: #F59E0B;"></div>
                        </div>
                    </div>
                </div>

                <div class="breakdown-item">
                    <div>
                        <div class="breakdown-label">💱 Currency</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <div class="breakdown-value">${breakdown.currency.toFixed(1)}</div>
                        <div class="breakdown-bar">
                            <div class="breakdown-fill" style="width: ${Math.min((breakdown.currency/20)*100, 100)}%; background: #8B5CF6;"></div>
                        </div>
                    </div>
                </div>

                <div class="breakdown-item">
                    <div>
                        <div class="breakdown-label">⚓ Port</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <div class="breakdown-value">${breakdown.port.toFixed(1)}</div>
                        <div class="breakdown-bar">
                            <div class="breakdown-fill" style="width: ${Math.min((breakdown.port/20)*100, 100)}%; background: #EF4444;"></div>
                        </div>
                    </div>
                </div>

                <div class="breakdown-item breakdown-total">
                    <div>
                        <div class="breakdown-label">🎯 Total Risk</div>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <div class="breakdown-value">${breakdown.total.toFixed(1)}</div>
                        <div class="breakdown-bar">
                            <div class="breakdown-fill" style="width: ${Math.min((breakdown.total/100)*100, 100)}%; background: linear-gradient(135deg, #F59E0B, #D97706);"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        this.panelContent.innerHTML = breakdownHTML;
    }

    // Public methods for external usage
    showCountryByIso2(iso2) {
        const countryData = this.countriesData.find(c => c.iso2 === iso2);
        if (countryData) {
            this.showCountryRisk(countryData);
        }
    }

    closePanel() {
        this.closeRiskPanel();
    }

    getSelectedCountry() {
        return this.selectedCountry;
    }
}