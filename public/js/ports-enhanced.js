/**
 * Enhanced Ports Feature JavaScript
 * Handles map interactions, clustering, filtering, and side panel display
 */

class PortsManager {
    constructor() {
        this.map = null;
        this.markers = [];
        this.markerCluster = null;
        this.allPorts = [];
        this.filteredPorts = [];
        this.selectedPort = null;
        this.isSearching = false;
        this.sidePanel = null;
        this.mapContainer = null;
        
        this.initializeElements();
        this.initializeMap();
        this.initializeEventListeners();
        this.loadPortData();
    }

    /**
     * Initialize DOM elements
     */
    initializeElements() {
        this.sidePanel    = document.getElementById('side-panel');      // .port-side-panel
        this.mapContainer = document.getElementById('map-section');      // .map-section
        this.panelClose   = document.getElementById('panel-close');
        this.panelTitle   = document.getElementById('psp-port-name');   // header port name
        this.panelCountry = document.getElementById('psp-port-country');// header country
        this.panelContent = document.getElementById('panel-content');   // .psp-body
    }

    /**
     * Initialize Leaflet map with enhanced controls
     */
    initializeMap() {
        // Initialize map
        this.map = L.map('port-map', {
            zoomControl: false,
            fullscreenControl: false,
        }).setView([20, 0], 2);

        // Add zoom control to top right
        L.control.zoom({
            position: 'topright'
        }).addTo(this.map);

        // Base layers
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        });

        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '© Esri',
            maxZoom: 19
        });

        const terrainLayer = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenTopoMap contributors',
            maxZoom: 17
        });

        // Add default layer
        osmLayer.addTo(this.map);

        // Layer control
        const baseLayers = {
            "Street": osmLayer,
            "Satellite": satelliteLayer,
            "Terrain": terrainLayer
        };

        L.control.layers(baseLayers, null, {
            position: 'topright'
        }).addTo(this.map);

        // Scale control
        L.control.scale({
            position: 'bottomleft',
            imperial: false
        }).addTo(this.map);

        // Fullscreen control
        this.addFullscreenControl();

        // Locate me control
        this.addLocateControl();

        // Initialize marker cluster group
        this.markerCluster = L.markerClusterGroup({
            chunkedLoading: true,
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: true,
            zoomToBoundsOnClick: true,
            maxClusterRadius: 50,
            iconCreateFunction: (cluster) => {
                const count = cluster.getChildCount();
                let className = 'marker-cluster-small';
                
                if (count >= 100) className = 'marker-cluster-large';
                else if (count >= 10) className = 'marker-cluster-medium';

                return L.divIcon({
                    html: `<div><span>${count}</span></div>`,
                    className: `marker-cluster ${className}`,
                    iconSize: new L.Point(40, 40)
                });
            }
        });

        this.map.addLayer(this.markerCluster);

        // Map event listeners
        this.map.on('resize', () => {
            setTimeout(() => {
                this.map.invalidateSize();
            }, 100);
        });
    }

    /**
     * Add fullscreen control
     */
    addFullscreenControl() {
        const fullscreenControl = L.Control.extend({
            onAdd: (map) => {
                const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');
                container.style.backgroundColor = 'white';
                container.style.cursor = 'pointer';
                container.innerHTML = '⛶';
                container.style.width = '30px';
                container.style.height = '30px';
                container.style.display = 'flex';
                container.style.alignItems = 'center';
                container.style.justifyContent = 'center';
                container.title = 'Toggle Fullscreen';
                
                container.onclick = () => {
                    this.toggleFullscreen();
                };

                return container;
            }
        });

        new fullscreenControl({ position: 'topright' }).addTo(this.map);
    }

    /**
     * Add locate me control
     */
    addLocateControl() {
        const locateControl = L.Control.extend({
            onAdd: (map) => {
                const container = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');
                container.style.backgroundColor = 'white';
                container.style.cursor = 'pointer';
                container.innerHTML = '🎯';
                container.style.width = '30px';
                container.style.height = '30px';
                container.style.display = 'flex';
                container.style.alignItems = 'center';
                container.style.justifyContent = 'center';
                container.title = 'Locate Me';
                
                container.onclick = () => {
                    this.locateUser();
                };

                return container;
            }
        });

        new locateControl({ position: 'topright' }).addTo(this.map);
    }

    /**
     * Initialize event listeners for search, filters, and interactions
     */
    initializeEventListeners() {
        // Search button
        const searchBtn = document.getElementById('search-btn');
        if (searchBtn) {
            searchBtn.addEventListener('click', () => this.performSearch());
        }

        // Reset button  
        const resetBtn = document.getElementById('reset-btn');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => this.resetFilters());
        }

        // Enter key on search input
        const searchInput = document.getElementById('port-search');
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.performSearch();
                }
            });
        }

        // Reset view button
        const resetViewBtn = document.getElementById('reset-view');
        if (resetViewBtn) {
            resetViewBtn.addEventListener('click', () => {
                this.map.setView([20, 0], 2);
                this.closeSidePanel();
            });
        }

        // Panel close button
        if (this.panelClose) {
            this.panelClose.addEventListener('click', () => {
                this.closeSidePanel();
            });
        }

        // Map filters
        this.initializeMapFilters();

        // Window resize handler
        window.addEventListener('resize', () => {
            this.resizeMap();
        });
    }

    /**
     * Initialize map filter checkboxes
     */
    initializeMapFilters() {
        const filterCheckboxes = document.querySelectorAll('.map-filter-checkbox');
        filterCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateMapFilters();
            });
        });
    }

    /**
     * Load port data from the page or API
     */
    loadPortData() {
        // Get ports data from page variables
        if (typeof window.portsData !== 'undefined') {
            this.allPorts = window.portsData;
        } else {
            // Fallback to collect from DOM if data not available
            this.allPorts = this.collectPortsFromDOM();
        }

        this.filteredPorts = [...this.allPorts];
        this.renderMarkers();
        this.renderPortList();
    }

    /**
     * Collect ports data from DOM elements
     */
    collectPortsFromDOM() {
        const ports = [];
        const portItems = document.querySelectorAll('.port-item');
        
        portItems.forEach(item => {
            const port = {
                id: item.dataset.id || Math.random().toString(36).substr(2, 9),
                name: item.dataset.name || '',
                country: item.dataset.country || '',
                size: item.dataset.size || '',
                status: item.dataset.status || 'Open',
                lat: parseFloat(item.dataset.lat || 0),
                lng: parseFloat(item.dataset.lng || 0),
                code: item.dataset.code || '',
                capacity: item.dataset.capacity || 0,
                congestion_level: item.dataset.congestionLevel || 0
            };
            
            if (port.lat && port.lng) {
                ports.push(port);
            }
        });

        return ports;
    }

    /**
     * Show port details in the DaisyRisk side panel
     */
    showPortInPanel(port) {
        if (!this.sidePanel || !this.panelContent) return;

        this.selectedPort = port;

        const size      = this.getPortSize(port.capacity);
        const riskLevel = this.getRiskLevel(port.congestion_level);
        const riskIcon  = this.getRiskIcon(riskLevel);
        const statusKey = (port.status || 'open').toLowerCase();
        const riskKey   = riskLevel.toLowerCase();

        // Update panel header
        if (this.panelTitle)   this.panelTitle.textContent  = port.name;
        if (this.panelCountry) {
            this.panelCountry.innerHTML = port.flag_url
                ? `<img src="${port.flag_url}" alt="${port.country}"> <span>${port.country}</span>`
                : `<span>🌍 ${port.country}</span>`;
        }

        // Capacity formatted
        const cap = port.capacity ? port.capacity.toLocaleString() + ' TEU' : 'N/A';

        // Panel body HTML using psp-* classes
        const html = `
            <div style="animation: pspFadeIn 250ms ease-out;">

                <!-- Stats grid -->
                <div class="psp-stat-grid">
                    <div class="psp-stat">
                        <div class="psp-stat-label">UNLOCODE</div>
                        <div class="psp-stat-value">${port.code || '—'}</div>
                    </div>
                    <div class="psp-stat">
                        <div class="psp-stat-label">Port Size</div>
                        <div class="psp-stat-value">${size}</div>
                    </div>
                    <div class="psp-stat">
                        <div class="psp-stat-label">Status</div>
                        <div class="psp-stat-value">
                            <span class="psp-status-${statusKey}">${port.status}</span>
                        </div>
                    </div>
                    <div class="psp-stat">
                        <div class="psp-stat-label">Risk</div>
                        <div class="psp-stat-value">
                            <span class="psp-risk-${riskKey}">${riskIcon} ${riskLevel}</span>
                        </div>
                    </div>
                    <div class="psp-stat">
                        <div class="psp-stat-label">Capacity</div>
                        <div class="psp-stat-value" style="font-size:12px;">${cap}</div>
                    </div>
                    <div class="psp-stat">
                        <div class="psp-stat-label">Congestion</div>
                        <div class="psp-stat-value">${port.congestion_level}%</div>
                    </div>
                </div>

                <!-- Coordinates -->
                <div class="psp-coord-box">
                    <div class="psp-coord-title">📍 Coordinates</div>
                    <div class="psp-coord-row">
                        <span>Latitude</span>
                        <span>${port.lat.toFixed(5)}°</span>
                    </div>
                    <div class="psp-coord-row">
                        <span>Longitude</span>
                        <span>${port.lng.toFixed(5)}°</span>
                    </div>
                </div>

                <!-- Risk context -->
                <div class="psp-impact-box">
                    <div class="psp-impact-title">📊 Operational Context</div>
                    <div style="margin-top:6px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                            <span style="color:#6B7280;">Congestion Index</span>
                            <span style="font-weight:700;">${port.congestion_level}/100</span>
                        </div>
                        <div style="height:6px;background:#F3F4F6;border-radius:99px;overflow:hidden;">
                            <div style="height:100%;width:${port.congestion_level}%;border-radius:99px;
                                background:${riskKey === 'high' ? '#EF4444' : riskKey === 'medium' ? '#F59E0B' : '#10B981'};
                                transition:width 600ms ease;"></div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="psp-actions">
                    <button class="psp-btn psp-btn-secondary"
                            onclick="window.portsManager && window.portsManager.centerOnPort(${JSON.stringify(port.id)})">
                        🎯 Center
                    </button>
                    <a href="/user/ports/${port.id}" class="psp-btn psp-btn-primary">
                        ℹ️ Details
                    </a>
                </div>

            </div>
        `;

        // Fade body out → swap content → fade in
        this.panelContent.style.opacity = '0';
        this.panelContent.style.transform = 'translateY(6px)';
        this.panelContent.style.transition = 'opacity 150ms ease, transform 150ms ease';

        setTimeout(() => {
            this.panelContent.innerHTML = html;
            this.panelContent.style.opacity = '1';
            this.panelContent.style.transform = 'translateY(0)';
        }, 150);

        // Open the panel
        this.openSidePanel();
    }

    /**
     * Open the inline side panel (Weather-style — flex width expansion)
     */
    openSidePanel() {
        if (!this.sidePanel) return;
        this.sidePanel.classList.add('open');
        // Leaflet needs to know the map element resized
        setTimeout(() => { this.map.invalidateSize(); }, 350);
    }

    /**
     * Close the inline side panel
     */
    closeSidePanel() {
        if (!this.sidePanel) return;
        this.sidePanel.classList.remove('open');
        this.selectedPort = null;
        setTimeout(() => { this.map.invalidateSize(); }, 350);
        this.clearSelection();
    }

    /**
     * Center map on specific port
     */
    centerOnPort(portId) {
        const port = this.filteredPorts.find(p => p.id === portId);
        if (port) {
            this.map.flyTo([port.lat, port.lng], 12, {
                duration: 1.5,
                easeLinearity: 0.25
            });
        }
    }

    /**
     * Create individual port marker
     */
    createPortMarker(port) {
        // Determine marker color based on status
        const color = this.getStatusColor(port.status);

        // Create custom icon
        const icon = L.divIcon({
            html: `
                <div class="port-marker" style="
                    background: ${color};
                    border: 2px solid white;
                    border-radius: 50%;
                    width: 20px;
                    height: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 10px;
                    color: white;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
                ">⚓</div>
            `,
            className: 'port-custom-marker',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        });

        const marker = L.marker([port.lat, port.lng], { 
            icon: icon,
            portData: port
        });

        // Marker events - show in side panel instead of popup
        marker.on('click', () => {
            this.showPortInPanel(port);
            this.selectPort(port, marker);
        });

        marker.on('mouseover', () => {
            marker.getElement().style.transform = 'scale(1.2)';
        });

        marker.on('mouseout', () => {
            if (this.selectedPort?.id !== port.id) {
                marker.getElement().style.transform = 'scale(1)';
            }
        });

        return marker;
    }

    /**
     * Perform search with loading state
     */
    async performSearch() {
        if (this.isSearching) return;

        this.isSearching = true;
        this.setLoadingState(true);

        try {
            // Simulate API delay
            await new Promise(resolve => setTimeout(resolve, 500));

            // Get filter values
            const searchTerm = document.getElementById('port-search')?.value.toLowerCase() || '';
            const countryFilter = document.getElementById('country-filter')?.value || '';
            const sizeFilter = document.getElementById('size-filter')?.value || '';
            const statusFilter = document.getElementById('status-filter')?.value || '';

            // Filter ports
            this.filteredPorts = this.allPorts.filter(port => {
                const matchesSearch = !searchTerm || 
                    port.name.toLowerCase().includes(searchTerm) ||
                    port.country.toLowerCase().includes(searchTerm) ||
                    port.code.toLowerCase().includes(searchTerm);

                const matchesCountry = !countryFilter || port.country === countryFilter;
                const matchesSize = !sizeFilter || this.getPortSize(port.capacity) === sizeFilter;
                const matchesStatus = !statusFilter || port.status === statusFilter;

                return matchesSearch && matchesCountry && matchesSize && matchesStatus;
            });

            // Update displays
            this.renderMarkers();
            this.renderPortList();
            this.updateResultsInfo();

        } catch (error) {
            console.error('Search error:', error);
        } finally {
            this.isSearching = false;
            this.setLoadingState(false);
        }
    }

    /**
     * Reset all filters
     */
    resetFilters() {
        // Clear form inputs
        const searchInput = document.getElementById('port-search');
        const countrySelect = document.getElementById('country-filter');
        const sizeSelect = document.getElementById('size-filter');
        const statusSelect = document.getElementById('status-filter');

        if (searchInput) searchInput.value = '';
        if (countrySelect) countrySelect.value = '';
        if (sizeSelect) sizeSelect.value = '';
        if (statusSelect) statusSelect.value = '';

        // Clear map filters
        const filterCheckboxes = document.querySelectorAll('.map-filter-checkbox');
        filterCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });

        // Reset data
        this.filteredPorts = [...this.allPorts];
        this.renderMarkers();
        this.renderPortList();
        this.updateResultsInfo();
        this.clearSelection();
    }

    /**
     * Set loading state for search button
     */
    setLoadingState(loading) {
        const searchBtn = document.getElementById('search-btn');
        const resetBtn = document.getElementById('reset-btn');
        
        if (searchBtn) {
            searchBtn.disabled = loading;
            if (loading) {
                searchBtn.innerHTML = '<div class="loading-spinner"></div> Searching...';
            } else {
                searchBtn.innerHTML = '🔍 Search';
            }
        }

        if (resetBtn) {
            resetBtn.disabled = loading;
        }
    }

    /**
     * Update results information display
     */
    updateResultsInfo() {
        const resultsInfo = document.getElementById('results-info');
        if (resultsInfo) {
            const total = this.allPorts.length;
            const showing = this.filteredPorts.length;
            resultsInfo.innerHTML = `
                <span>📊</span>
                Showing <strong>${showing.toLocaleString()}</strong> of <strong>${total.toLocaleString()}</strong> ports
            `;
            resultsInfo.style.display = 'flex';
        }
    }

    /**
     * Render port markers on map
     */
    renderMarkers() {
        // Clear existing markers
        this.markerCluster.clearLayers();
        this.markers = [];

        // Create markers for filtered ports
        this.filteredPorts.forEach(port => {
            if (!port.lat || !port.lng) return;

            const marker = this.createPortMarker(port);
            this.markers.push(marker);
            this.markerCluster.addLayer(marker);
        });
    }

    /**
     * Select port from list and highlight on map
     */
    selectPortFromList(port) {
        this.showPortInPanel(port);
        this.selectPort(port);
        
        // Find and highlight marker
        const marker = this.markers.find(m => m.options.portData.id === port.id);
        if (marker) {
            // Fly to marker
            this.map.flyTo([port.lat, port.lng], 10, {
                duration: 1.5,
                easeLinearity: 0.25
            });
            
            // Animate marker after flight
            setTimeout(() => {
                this.animateMarker(marker);
            }, 1500);
        }
    }

    /**
     * Show port on map (called from "Show on Map" button)
     */
    showOnMap(portId) {
        const port = this.filteredPorts.find(p => p.id === portId);
        if (!port) return;

        // Scroll to map
        const mapElement = document.getElementById('port-map');
        if (mapElement) {
            mapElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        // Select and show port
        setTimeout(() => {
            this.selectPortFromList(port);
        }, 500);
    }

    /**
     * Perform search with loading state
     */
    async performSearch() {
        if (this.isSearching) return;

        this.isSearching = true;
        this.setLoadingState(true);

        try {
            // Simulate API delay
            await new Promise(resolve => setTimeout(resolve, 500));

            // Get filter values
            const searchTerm = document.getElementById('port-search')?.value.toLowerCase() || '';
            const countryFilter = document.getElementById('country-filter')?.value || '';
            const sizeFilter = document.getElementById('size-filter')?.value || '';
            const statusFilter = document.getElementById('status-filter')?.value || '';

            // Filter ports
            this.filteredPorts = this.allPorts.filter(port => {
                const matchesSearch = !searchTerm || 
                    port.name.toLowerCase().includes(searchTerm) ||
                    port.country.toLowerCase().includes(searchTerm) ||
                    port.code.toLowerCase().includes(searchTerm);

                const matchesCountry = !countryFilter || port.country === countryFilter;
                const matchesSize = !sizeFilter || this.getPortSize(port.capacity) === sizeFilter;
                const matchesStatus = !statusFilter || port.status === statusFilter;

                return matchesSearch && matchesCountry && matchesSize && matchesStatus;
            });

            // Update displays
            this.renderMarkers();
            this.renderPortList();
            this.updateResultsInfo();

            // Close panel if selected port is no longer in filtered results
            if (this.selectedPort && !this.filteredPorts.some(p => p.id === this.selectedPort.id)) {
                this.closeSidePanel();
            }

        } catch (error) {
            console.error('Search error:', error);
        } finally {
            this.isSearching = false;
            this.setLoadingState(false);
        }
    }

    /**
     * Reset all filters
     */
    resetFilters() {
        // Clear form inputs
        const searchInput = document.getElementById('port-search');
        const countrySelect = document.getElementById('country-filter');
        const sizeSelect = document.getElementById('size-filter');
        const statusSelect = document.getElementById('status-filter');

        if (searchInput) searchInput.value = '';
        if (countrySelect) countrySelect.value = '';
        if (sizeSelect) sizeSelect.value = '';
        if (statusSelect) statusSelect.value = '';

        // Clear map filters
        const filterCheckboxes = document.querySelectorAll('.map-filter-checkbox');
        filterCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });

        // Reset data
        this.filteredPorts = [...this.allPorts];
        this.renderMarkers();
        this.renderPortList();
        this.updateResultsInfo();
        this.closeSidePanel();
    }

    /**
     * Set loading state for search button
     */
    setLoadingState(loading) {
        const searchBtn = document.getElementById('search-btn');
        const resetBtn = document.getElementById('reset-btn');
        
        if (searchBtn) {
            searchBtn.disabled = loading;
            if (loading) {
                searchBtn.innerHTML = '<div class="loading-spinner"></div> Searching...';
            } else {
                searchBtn.innerHTML = '🔍 Search';
            }
        }

        if (resetBtn) {
            resetBtn.disabled = loading;
        }
    }

    /**
     * Update results information display
     */
    updateResultsInfo() {
        const resultsInfo = document.getElementById('results-info');
        if (resultsInfo) {
            const total = this.allPorts.length;
            const showing = this.filteredPorts.length;
            resultsInfo.innerHTML = `
                <span>📊</span>
                Showing <strong>${showing.toLocaleString()}</strong> of <strong>${total.toLocaleString()}</strong> ports
            `;
            resultsInfo.style.display = 'flex';
        }
    }

    /**
     * Render port markers on map
     */
    renderMarkers() {
        // Clear existing markers
        this.markerCluster.clearLayers();
        this.markers = [];

        // Create markers for filtered ports
        this.filteredPorts.forEach(port => {
            if (!port.lat || !port.lng) return;

            const marker = this.createPortMarker(port);
            this.markers.push(marker);
            this.markerCluster.addLayer(marker);
        });
    }

    /**
     * Render port list in sidebar
     */
    renderPortList() {
        const portList = document.getElementById('port-list');
        if (!portList) return;

        const html = this.filteredPorts.map(port => {
            const size = this.getPortSize(port.capacity);
            const riskLevel = this.getRiskLevel(port.congestion_level);
            const isSelected = this.selectedPort?.id === port.id;

            return `
                <div class="port-card ${isSelected ? 'selected' : ''}" data-port-id="${port.id}">
                    <div class="port-header">
                        <div class="port-icon">⚓</div>
                        <div class="port-info">
                            <h4>${port.name}</h4>
                            <div class="port-country">
                                <span>🌍 ${port.country}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="port-details">
                        <div class="port-detail-item">
                            <span class="port-detail-label">UNLOCODE</span>
                            <span class="port-detail-value">${port.code || 'N/A'}</span>
                        </div>
                        <div class="port-detail-item">
                            <span class="port-detail-label">Port Size</span>
                            <span class="port-detail-value">${size}</span>
                        </div>
                        <div class="port-detail-item">
                            <span class="port-detail-label">Status</span>
                            <span class="status-badge status-${port.status.toLowerCase()}">${port.status}</span>
                        </div>
                        <div class="port-detail-item">
                            <span class="port-detail-label">Risk Score</span>
                            <span class="risk-badge risk-${riskLevel.toLowerCase()}">
                                ${this.getRiskIcon(riskLevel)} ${riskLevel}
                            </span>
                        </div>
                    </div>
                    
                    <div class="port-actions">
                        <button class="port-btn port-btn-primary" onclick="portsManager.showOnMap('${port.id}')">
                            📍 Show on Map
                        </button>
                        <a href="/user/ports/${port.id}" class="port-btn port-btn-secondary">
                            ℹ️ View Details
                        </a>
                    </div>
                </div>
            `;
        }).join('');

        portList.innerHTML = html;

        // Update port count
        const portCount = document.getElementById('port-count');
        if (portCount) {
            portCount.textContent = `${this.filteredPorts.length} ports`;
        }

        // Add click listeners to port cards
        this.addPortCardListeners();
    }

    /**
     * Add click listeners to port cards for selection
     */
    addPortCardListeners() {
        const portCards = document.querySelectorAll('.port-card');
        portCards.forEach(card => {
            card.addEventListener('click', (e) => {
                // Don't trigger if clicking on buttons
                if (e.target.closest('.port-btn')) return;
                
                const portId = card.dataset.portId;
                const port = this.filteredPorts.find(p => p.id === portId);
                if (port) {
                    this.selectPortFromList(port);
                }
            });
        });
    }

    /**
     * Select a port and update UI
     */
    selectPort(port, marker = null) {
        this.selectedPort = port;
        
        // Update port list selection
        document.querySelectorAll('.port-card').forEach(card => {
            card.classList.remove('selected');
            if (card.dataset.portId === port.id) {
                card.classList.add('selected');
            }
        });

        // Highlight marker
        if (marker) {
            this.animateMarker(marker);
        }
    }

    /**
     * Clear all selections
     */
    clearSelection() {
        this.selectedPort = null;
        document.querySelectorAll('.port-card').forEach(card => {
            card.classList.remove('selected');
        });
    }

    /**
     * Animate marker with bounce and pulse effect
     */
    animateMarker(marker) {
        const element = marker.getElement();
        if (!element) return;

        // Add bounce animation
        element.classList.add('marker-bounce');
        
        // Add pulse animation
        element.style.animation = 'none';
        setTimeout(() => {
            element.style.animation = 'pulse 2s infinite';
        }, 10);

        // Remove bounce after animation
        setTimeout(() => {
            element.classList.remove('marker-bounce');
        }, 3000);

        // Remove pulse after 6 seconds
        setTimeout(() => {
            element.style.animation = 'none';
        }, 6000);
    }

    /**
     * Update map filters based on checkboxes
     */
    updateMapFilters() {
        const activeFilters = [];
        const checkboxes = document.querySelectorAll('.map-filter-checkbox:checked');
        
        checkboxes.forEach(checkbox => {
            activeFilters.push(checkbox.value);
        });

        // Filter markers based on active filters
        this.markerCluster.clearLayers();
        
        const filteredMarkers = this.markers.filter(marker => {
            const port = marker.options.portData;
            const status = port.status.toLowerCase();
            const size = this.getPortSize(port.capacity).toLowerCase();
            const risk = this.getRiskLevel(port.congestion_level).toLowerCase();
            
            return activeFilters.includes(status) || 
                   activeFilters.includes(size) || 
                   activeFilters.includes(risk);
        });

        filteredMarkers.forEach(marker => {
            this.markerCluster.addLayer(marker);
        });
    }

    /**
     * Toggle fullscreen mode
     */
    toggleFullscreen() {
        const mapContainer = document.getElementById('port-map');
        
        if (!document.fullscreenElement) {
            mapContainer.requestFullscreen().then(() => {
                setTimeout(() => this.map.invalidateSize(), 100);
            });
        } else {
            document.exitFullscreen().then(() => {
                setTimeout(() => this.map.invalidateSize(), 100);
            });
        }
    }

    /**
     * Locate user position
     */
    locateUser() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by this browser.');
            return;
        }

        navigator.geolocation.getCurrentPosition((position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            this.map.flyTo([lat, lng], 10);
            
            L.marker([lat, lng])
                .addTo(this.map)
                .bindPopup('📍 Your Location')
                .openPopup();
        }, (error) => {
            console.error('Error getting location:', error);
            alert('Unable to retrieve your location.');
        });
    }

    /**
     * Resize map handler
     */
    resizeMap() {
        setTimeout(() => {
            if (this.map) {
                this.map.invalidateSize();
            }
        }, 100);
    }

    /**
     * Get status color
     */
    getStatusColor(status) {
        const colors = {
            'Open': '#10b981',
            'Limited': '#f59e0b', 
            'Congested': '#ea580c',
            'Closed': '#ef4444'
        };
        return colors[status] || '#6b7280';
    }

    /**
     * Get port size category
     */
    getPortSize(capacity) {
        if (!capacity || capacity === 0) return 'Unknown';
        if (capacity >= 50000) return 'Large';
        if (capacity >= 10000) return 'Medium';
        return 'Small';
    }

    /**
     * Get risk level
     */
    getRiskLevel(congestionLevel) {
        if (congestionLevel >= 70) return 'High';
        if (congestionLevel >= 30) return 'Medium';
        return 'Low';
    }

    /**
     * Get risk icon
     */
    getRiskIcon(riskLevel) {
        const icons = {
            'High': '🔴',
            'Medium': '🟡', 
            'Low': '🟢'
        };
        return icons[riskLevel] || '⚪';
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize PortsManager
    window.portsManager = new PortsManager();
    
    // Make it globally accessible
    window.showOnMap = (portId) => {
        window.portsManager.showOnMap(portId);
    };
});

// Handle page visibility changes
document.addEventListener('visibilitychange', function() {
    if (!document.hidden && window.portsManager) {
        setTimeout(() => {
            window.portsManager.resizeMap();
        }, 100);
    }
});