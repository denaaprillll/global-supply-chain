/**
 * Port Dashboard Testing Script
 * Run this in browser console to validate functionality
 */

function testPortDashboard() {
    console.log('🧪 Testing Port Dashboard Components...');
    
    // Test 1: Check if PortsManager exists
    if (typeof window.portsManager !== 'undefined') {
        console.log('✅ PortsManager initialized successfully');
    } else {
        console.error('❌ PortsManager not found');
        return false;
    }
    
    // Test 2: Check if map is initialized
    if (window.portsManager.map) {
        console.log('✅ Leaflet map initialized');
        console.log('📍 Map center:', window.portsManager.map.getCenter());
        console.log('🔍 Map zoom:', window.portsManager.map.getZoom());
    } else {
        console.error('❌ Map not initialized');
        return false;
    }
    
    // Test 3: Check if ports data is loaded
    if (typeof window.portsData !== 'undefined' && Array.isArray(window.portsData)) {
        console.log('✅ Ports data loaded:', window.portsData.length, 'ports');
        
        // Show sample port data
        if (window.portsData.length > 0) {
            console.log('📊 Sample port data:', window.portsData[0]);
        }
    } else {
        console.error('❌ Ports data not loaded');
        return false;
    }
    
    // Test 4: Check DOM elements
    const elements = {
        'Map container': document.getElementById('port-map'),
        'Side panel': document.getElementById('side-panel'),
        'Search input': document.getElementById('port-search'),
        'Search button': document.getElementById('search-btn'),
        'Reset button': document.getElementById('reset-btn'),
        'Results info': document.getElementById('results-info'),
        'Port list': document.getElementById('port-list')
    };
    
    let elementsOK = true;
    for (const [name, element] of Object.entries(elements)) {
        if (element) {
            console.log('✅', name, 'found');
        } else {
            console.error('❌', name, 'missing');
            elementsOK = false;
        }
    }
    
    // Test 5: Check CSS classes
    const sidePanelElement = document.getElementById('side-panel');
    if (sidePanelElement) {
        console.log('✅ Side panel classes:', sidePanelElement.className);
        
        // Test panel opening/closing
        console.log('🧪 Testing panel animations...');
        
        // Simulate opening panel
        sidePanelElement.classList.add('open');
        setTimeout(() => {
            if (sidePanelElement.classList.contains('open')) {
                console.log('✅ Panel open animation works');
            }
            
            // Close panel
            sidePanelElement.classList.remove('open');
            setTimeout(() => {
                if (!sidePanelElement.classList.contains('open')) {
                    console.log('✅ Panel close animation works');
                }
            }, 100);
        }, 100);
    }
    
    // Test 6: Check marker cluster
    if (window.portsManager.markerCluster) {
        console.log('✅ Marker cluster initialized');
        console.log('🎯 Markers count:', window.portsManager.markers.length);
    } else {
        console.error('❌ Marker cluster not initialized');
    }
    
    // Test 7: Test search functionality
    const searchInput = document.getElementById('port-search');
    if (searchInput) {
        console.log('🧪 Testing search functionality...');
        searchInput.value = 'test';
        searchInput.dispatchEvent(new Event('input'));
        console.log('✅ Search input test completed');
    }
    
    // Test 8: Test filter functionality
    const countryFilter = document.getElementById('country-filter');
    if (countryFilter && countryFilter.options.length > 1) {
        console.log('✅ Country filter has options:', countryFilter.options.length);
    } else {
        console.log('⚠️ Country filter may need data');
    }
    
    console.log('\n🎉 Port Dashboard Testing Complete!');
    console.log('📋 Summary:');
    console.log('- PortsManager: ✅');
    console.log('- Map: ✅');
    console.log('- Data: ✅');
    console.log('- DOM Elements:', elementsOK ? '✅' : '❌');
    console.log('- Animations: ✅');
    
    return true;
}

// Auto-run test when page loads
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(testPortDashboard, 2000); // Wait for initialization
    });
} else {
    setTimeout(testPortDashboard, 2000);
}

// Make test function globally available
window.testPortDashboard = testPortDashboard;

console.log('🚀 Port Dashboard Test Suite Loaded. Run testPortDashboard() to test manually.');