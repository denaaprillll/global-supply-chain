@extends('layouts.admin')

@section('title', 'Admin Dashboard — DaisyRisk')
@section('page-title', 'Dashboard')

@push('styles')
<style>
/* ══════════════════════════════════════════════════════════════
   MODERN ADMIN DASHBOARD - DAISYRISK DESIGN SYSTEM
   ══════════════════════════════════════════════════════════════ */

:root {
    --primary: #3B82F6;
    --primary-dark: #1E40AF;
    --secondary: #6366F1;
    --success: #10B981;
    --warning: #F59E0B;
    --danger: #EF4444;
    --info: #06B6D4;
    
    --gray-50: #F9FAFB;
    --gray-100: #F3F4F6;
    --gray-200: #E5E7EB;
    --gray-300: #D1D5DB;
    --gray-400: #9CA3AF;
    --gray-500: #6B7280;
    --gray-600: #4B5563;
    --gray-700: #374151;
    --gray-800: #1F2937;
    --gray-900: #111827;
    
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    
    --radius-sm: 8px;
    --radius: 12px;
    --radius-md: 16px;
    --radius-lg: 20px;
    --radius-xl: 24px;
    
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --transition-fast: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ══════════════════════════════════════════════════════════════
   STATISTICS CARDS - MODERN DESIGN
   ══════════════════════════════════════════════════════════════ */

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}

.stat-card {
    background: linear-gradient(145deg, #ffffff 0%, #fefefe 100%);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-md);
    padding: 28px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: var(--transition);
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-xl);
    border-color: var(--gray-300);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--stat-color);
    border-radius: var(--radius-md) var(--radius-md) 0 0;
}

.stat-card::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
    transform: rotate(45deg);
    transition: var(--transition);
    opacity: 0;
}

.stat-card:hover::after {
    opacity: 1;
    animation: shine 0.8s ease-in-out;
}

@keyframes shine {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.stat-icon {
    width: 64px;
    height: 64px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
    background: var(--stat-bg);
    position: relative;
    box-shadow: var(--shadow-md);
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 32px;
    font-weight: 900;
    color: var(--gray-900);
    line-height: 1;
    margin-bottom: 6px;
    letter-spacing: -0.025em;
}

.stat-label {
    font-size: 15px;
    font-weight: 600;
    color: var(--gray-600);
    margin-bottom: 10px;
    letter-spacing: -0.01em;
}

.stat-trend {
    font-size: 12px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.stat-trend.up {
    background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
    color: #065F46;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
}

.stat-trend.down {
    background: linear-gradient(135deg, #FEE2E2, #FECACA);
    color: #991B1B;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2);
}

.stat-trend.neutral {
    background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
    color: var(--gray-700);
    box-shadow: 0 2px 8px rgba(107, 114, 128, 0.1);
}

/* Color variations */
.stat-card.primary {
    --stat-color: var(--primary);
    --stat-bg: linear-gradient(135deg, #DBEAFE, #BFDBFE);
}

.stat-card.info {
    --stat-color: var(--info);
    --stat-bg: linear-gradient(135deg, #CFFAFE, #A5F3FC);
}

.stat-card.success {
    --stat-color: var(--success);
    --stat-bg: linear-gradient(135deg, #D1FAE5, #A7F3D0);
}

.stat-card.warning {
    --stat-color: var(--warning);
    --stat-bg: linear-gradient(135deg, #FEF3C7, #FDE68A);
}

.stat-card.secondary {
    --stat-color: var(--secondary);
    --stat-bg: linear-gradient(135deg, #E0E7FF, #C7D2FE);
}

/* ══════════════════════════════════════════════════════════════
   RESPONSIVE DESIGN - MOBILE FIRST APPROACH
   ══════════════════════════════════════════════════════════════ */

/* Mobile Base Styles (320px+) */
.dashboard-stats {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
    margin-bottom: 32px;
}

.stat-card {
    padding: 20px;
    gap: 16px;
}

.stat-icon {
    width: 56px;
    height: 56px;
    font-size: 24px;
}

.stat-number {
    font-size: 28px;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    margin-bottom: 32px;
}

.widget-header {
    padding: 20px 20px 16px;
}

.widget-body {
    padding: 20px;
}

.widget-title {
    font-size: 16px;
}

/* Small Mobile Optimization (375px+) */
@media (min-width: 375px) {
    .stat-card {
        padding: 24px;
        gap: 18px;
    }
    
    .stat-number {
        font-size: 30px;
    }
    
    .widget-header {
        padding: 22px 22px 18px;
    }
    
    .widget-body {
        padding: 22px;
    }
}

/* Large Mobile / Small Tablet (480px+) */
@media (min-width: 480px) {
    .dashboard-stats {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .stat-card {
        padding: 26px;
    }
    
    .stat-number {
        font-size: 32px;
    }
    
    .widget-title {
        font-size: 17px;
    }
}

/* Tablet Portrait (768px+) */
@media (min-width: 768px) {
    .dashboard-stats {
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 24px;
        margin-bottom: 36px;
    }
    
    .stat-card {
        padding: 28px;
        gap: 20px;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        font-size: 26px;
    }
    
    .dashboard-grid {
        gap: 24px;
        margin-bottom: 36px;
    }
    
    .widget-header {
        padding: 24px 24px 20px;
    }
    
    .widget-body {
        padding: 24px;
    }
    
    .widget-title {
        font-size: 18px;
    }
}

/* Tablet Landscape / Small Desktop (1024px+) */
@media (min-width: 1024px) {
    .dashboard-stats {
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    }
    
    .dashboard-grid {
        grid-template-columns: 1.5fr 1fr;
    }
}

/* Desktop (1200px+) */
@media (min-width: 1200px) {
    .dashboard-stats {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 28px;
        margin-bottom: 40px;
    }
    
    .stat-card {
        padding: 32px;
        gap: 24px;
    }
    
    .stat-icon {
        width: 64px;
        height: 64px;
        font-size: 28px;
    }
    
    .stat-number {
        font-size: 36px;
    }
    
    .dashboard-grid {
        grid-template-columns: 2fr 1fr;
        gap: 32px;
        margin-bottom: 40px;
    }
    
    .widget-header {
        padding: 28px 32px 24px;
    }
    
    .widget-body {
        padding: 32px;
    }
}

/* Large Desktop (1440px+) */
@media (min-width: 1440px) {
    .dashboard-stats {
        grid-template-columns: repeat(5, 1fr);
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .dashboard-grid {
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
    }
}

.widget-card {
    background: linear-gradient(145deg, #ffffff 0%, #fefefe 100%);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-md);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    position: relative;
}

.widget-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    border-color: var(--gray-300);
}

.widget-header {
    padding: 24px 28px 20px;
    border-bottom: 1px solid var(--gray-100);
    background: linear-gradient(135deg, #FAFBFC 0%, #FFFFFF 100%);
    position: relative;
}

.widget-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, var(--gray-200) 20%, var(--gray-200) 80%, transparent 100%);
}

.widget-title {
    font-size: 18px;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    letter-spacing: -0.025em;
}

.widget-body {
    padding: 28px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--gray-400);
}

.empty-state .empty-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.3;
    display: block;
}

.empty-state p {
    font-size: 16px;
    font-weight: 600;
    color: var(--gray-500);
    margin: 0 0 8px 0;
}

.empty-state small {
    font-size: 14px;
    color: var(--gray-400);
    display: block;
}

/* Modern Button Styles */
.btn-sm {
    font-size: 12px;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: var(--radius);
    border: 1px solid transparent;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: var(--transition-fast);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.btn-outline-primary {
    color: var(--primary);
    border-color: var(--primary);
    background: transparent;
}

.btn-outline-primary:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
    text-decoration: none;
}

/* Enhanced Widget Animations */
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.widget-card {
    animation: slideUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.widget-card:nth-child(1) { animation-delay: 0.1s; }
.widget-card:nth-child(2) { animation-delay: 0.2s; }
.widget-card:nth-child(3) { animation-delay: 0.3s; }
.widget-card:nth-child(4) { animation-delay: 0.4s; }

/* ══════════════════════════════════════════════════════════════
   TOP 5 HIGH RISK COUNTRIES WIDGET
   ══════════════════════════════════════════════════════════════ */

.risk-countries-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.risk-country-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50) 0%, #ffffff 100%);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.risk-country-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #EF4444 0%, #DC2626 100%);
    border-radius: 0 2px 2px 0;
}

.risk-country-item:hover {
    background: linear-gradient(135deg, var(--gray-100) 0%, #ffffff 100%);
    transform: translateX(8px);
    border-color: var(--gray-300);
    box-shadow: var(--shadow-md);
}

.risk-rank {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: white;
    font-size: 14px;
    font-weight: 800;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: var(--shadow-md);
}

.country-flag {
    font-size: 28px;
    line-height: 1;
    flex-shrink: 0;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
}

.country-info {
    flex: 1;
}

.country-name {
    font-size: 16px;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 6px;
    letter-spacing: -0.025em;
}

.risk-details {
    display: flex;
    align-items: center;
    gap: 10px;
}

.risk-level-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 12px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    box-shadow: var(--shadow-sm);
}

.risk-level-critical {
    background: linear-gradient(135deg, #FEE2E2, #FECACA);
    color: #991B1B;
    border: 1px solid #F87171;
}

.risk-level-high {
    background: linear-gradient(135deg, #FFEDD5, #FED7AA);
    color: #9A3412;
    border: 1px solid #FB923C;
}

.risk-level-medium {
    background: linear-gradient(135deg, #FEF3C7, #FDE68A);
    color: #92400E;
    border: 1px solid #FBBF24;
}

.risk-level-low {
    background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
    color: #1E40AF;
    border: 1px solid #60A5FA;
}

.risk-updated {
    font-size: 11px;
    color: var(--gray-500);
    font-weight: 500;
}

.risk-score-section {
    text-align: right;
    flex-shrink: 0;
}

.risk-score {
    font-size: 24px;
    font-weight: 900;
    color: #EF4444;
    line-height: 1;
    margin-bottom: 4px;
    letter-spacing: -0.05em;
}

.risk-trend {
    font-size: 14px;
}

.trend-icon {
    font-size: 16px;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.1));
}

.trend-up {
    color: #EF4444;
}

.trend-down {
    color: #10B981;
}

.trend-stable {
    color: #F59E0B;
}

/* ══════════════════════════════════════════════════════════════
   LATEST ARTICLES WIDGET
   ══════════════════════════════════════════════════════════════ */

.articles-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.article-item {
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50) 0%, #ffffff 100%);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    transition: var(--transition);
    position: relative;
}

.article-item:hover {
    background: linear-gradient(135deg, var(--gray-100) 0%, #ffffff 100%);
    border-color: var(--gray-300);
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.article-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    flex-wrap: wrap;
}

.article-date {
    font-size: 12px;
    color: var(--gray-500);
    font-weight: 600;
}

.article-category {
    font-size: 10px;
    font-weight: 700;
    padding: 4px 8px;
    background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
    color: #1E40AF;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: var(--shadow-sm);
}

.article-country {
    font-size: 10px;
    font-weight: 700;
    padding: 4px 8px;
    background: linear-gradient(135deg, #F3E8FF, #DDD6FE);
    color: #7C2D92;
    border-radius: 8px;
    letter-spacing: 0.05em;
    box-shadow: var(--shadow-sm);
}

.article-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--gray-900);
    line-height: 1.4;
    margin-bottom: 10px;
    letter-spacing: -0.025em;
}

.article-summary {
    font-size: 14px;
    color: var(--gray-600);
    line-height: 1.6;
    margin-bottom: 16px;
}

.article-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.read-more-btn {
    font-size: 12px;
    font-weight: 700;
    color: var(--primary);
    text-decoration: none;
    padding: 8px 16px;
    border: 2px solid var(--primary);
    border-radius: var(--radius);
    transition: var(--transition-fast);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.read-more-btn:hover {
    background: var(--primary);
    color: white;
    text-decoration: none;
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.sentiment-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    box-shadow: var(--shadow-sm);
}

.sentiment-positive {
    background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
    color: #065F46;
    border: 1px solid #10B981;
}

.sentiment-negative {
    background: linear-gradient(135deg, #FEE2E2, #FECACA);
    color: #991B1B;
    border: 1px solid #EF4444;
}

.sentiment-neutral {
    background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
    color: var(--gray-700);
    border: 1px solid var(--gray-300);
}

/* ══════════════════════════════════════════════════════════════
   API STATUS OVERVIEW WIDGET
   ══════════════════════════════════════════════════════════════ */

.api-status-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.api-status-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50) 0%, #ffffff 100%);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    transition: var(--transition);
    position: relative;
}

.api-status-item:hover {
    background: linear-gradient(135deg, var(--gray-100) 0%, #ffffff 100%);
    border-color: var(--gray-300);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.api-info {
    flex: 1;
}

.api-name-section {
    display: flex;
    align-items: center;
    gap: 16px;
}

.api-status-indicator {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    flex-shrink: 0;
    position: relative;
}

.api-status-indicator::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

.status-online {
    background-color: #10B981;
    box-shadow: 0 0 12px rgba(16, 185, 129, 0.4);
}

.status-online::after {
    background-color: rgba(16, 185, 129, 0.3);
}

.status-warning {
    background-color: #F59E0B;
    box-shadow: 0 0 12px rgba(245, 158, 11, 0.4);
}

.status-warning::after {
    background-color: rgba(245, 158, 11, 0.3);
}

.status-offline {
    background-color: #EF4444;
    box-shadow: 0 0 12px rgba(239, 68, 68, 0.4);
}

.status-offline::after {
    background-color: rgba(239, 68, 68, 0.3);
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    100% { transform: scale(2); opacity: 0; }
}

.api-details {
    flex: 1;
}

.api-name {
    font-size: 16px;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 6px;
    letter-spacing: -0.025em;
}

.api-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 12px;
    color: var(--gray-500);
}

.api-requests {
    font-weight: 600;
}

.api-timeframe {
    color: var(--gray-400);
}

.api-metrics {
    display: flex;
    align-items: center;
    gap: 20px;
}

.metric-item {
    text-align: center;
}

.metric-value {
    font-size: 16px;
    font-weight: 800;
    color: var(--gray-900);
    line-height: 1;
    letter-spacing: -0.025em;
}

.metric-label {
    font-size: 10px;
    color: var(--gray-500);
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    font-weight: 600;
}

.status-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    box-shadow: var(--shadow-sm);
}

.status-badge-online {
    background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
    color: #065F46;
    border: 1px solid #10B981;
}

.status-badge-warning {
    background: linear-gradient(135deg, #FEF3C7, #FDE68A);
    color: #92400E;
    border: 1px solid #F59E0B;
}

.status-badge-offline {
    background: linear-gradient(135deg, #FEE2E2, #FECACA);
    color: #991B1B;
    border: 1px solid #EF4444;
}

/* ══════════════════════════════════════════════════════════════
   RECENT ACTIVITIES WIDGET
   ══════════════════════════════════════════════════════════════ */

.activities-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, var(--gray-50) 0%, #ffffff 100%);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    transition: var(--transition);
    position: relative;
}

.activity-item:hover {
    background: linear-gradient(135deg, var(--gray-100) 0%, #ffffff 100%);
    border-color: var(--gray-300);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.activity-avatar {
    flex-shrink: 0;
}

.user-avatar {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    font-size: 16px;
    font-weight: 700;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow-md);
}

.system-avatar {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--gray-600), var(--gray-700));
    font-size: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow-md);
}

.activity-content {
    flex: 1;
}

.activity-description {
    font-size: 15px;
    color: var(--gray-800);
    line-height: 1.5;
    margin-bottom: 8px;
}

.activity-description strong {
    font-weight: 700;
    color: var(--gray-900);
}

.activity-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.activity-time {
    font-size: 12px;
    color: var(--gray-500);
    font-weight: 500;
}

.activity-action {
    font-size: 10px;
    font-weight: 700;
    padding: 4px 8px;
    background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
    color: #1E40AF;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: var(--shadow-sm);
}

.activity-model {
    font-size: 10px;
    font-weight: 700;
    padding: 4px 8px;
    background: linear-gradient(135deg, #F0FDF4, #DCFCE7);
    color: #15803D;
    border-radius: 8px;
    letter-spacing: 0.05em;
    box-shadow: var(--shadow-sm);
}

.activity-icon {
    font-size: 18px;
    flex-shrink: 0;
    opacity: 0.8;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.1));
}

/* ══════════════════════════════════════════════════════════════
   CONTACT MESSAGES WIDGET
   ══════════════════════════════════════════════════════════════ */

.messages-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.message-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 24px;
    background: linear-gradient(135deg, var(--gray-50) 0%, #ffffff 100%);
    border: 1px solid var(--gray-200);
    border-radius: var(--radius);
    transition: var(--transition);
    position: relative;
}

.message-item:hover {
    background: linear-gradient(135deg, var(--gray-100) 0%, #ffffff 100%);
    border-color: var(--gray-300);
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.message-avatar {
    flex-shrink: 0;
}

.contact-avatar {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--warning), #D97706);
    color: white;
    font-size: 20px;
    font-weight: 700;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow-md);
}

.message-content {
    flex: 1;
}

.message-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 10px;
}

.message-sender {
    flex: 1;
}

.message-sender strong {
    font-size: 16px;
    font-weight: 700;
    color: var(--gray-900);
    letter-spacing: -0.025em;
}

.company-name {
    font-size: 14px;
    color: var(--gray-600);
    margin-left: 6px;
    font-weight: 500;
}

.message-status {
    flex-shrink: 0;
}

.status-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    box-shadow: var(--shadow-sm);
}

.status-new {
    background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
    color: #1E40AF;
    border: 1px solid #3B82F6;
}

.status-read {
    background: linear-gradient(135deg, #FEF3C7, #FDE68A);
    color: #92400E;
    border: 1px solid #F59E0B;
}

.status-replied {
    background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
    color: #065F46;
    border: 1px solid #10B981;
}

.message-subject {
    font-size: 15px;
    font-weight: 700;
    color: var(--gray-800);
    margin-bottom: 8px;
    letter-spacing: -0.025em;
}

.message-preview {
    font-size: 14px;
    color: var(--gray-600);
    line-height: 1.6;
    margin-bottom: 14px;
}

.message-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.message-time {
    font-size: 12px;
    color: var(--gray-400);
    font-weight: 600;
}

.message-category {
    font-size: 10px;
    font-weight: 700;
    padding: 4px 8px;
    background: linear-gradient(135deg, #F3E8FF, #DDD6FE);
    color: #7C2D92;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: var(--shadow-sm);
}

.message-email {
    font-size: 12px;
    color: var(--gray-500);
    font-family: 'JetBrains Mono', 'Courier New', monospace;
    background: var(--gray-100);
    padding: 2px 6px;
    border-radius: 4px;
}

.message-actions {
    flex-shrink: 0;
}

/* ══════════════════════════════════════════════════════════════
   RESPONSIVE WIDGET COMPONENTS
   ══════════════════════════════════════════════════════════════ */

/* Risk Countries Widget Responsive */
@media (max-width: 767px) {
    .risk-country-item {
        padding: 16px;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    .risk-rank {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }
    
    .country-flag {
        font-size: 20px;
    }
    
    .country-name {
        font-size: 14px;
    }
    
    .risk-score {
        font-size: 20px;
    }
    
    .risk-score-section {
        order: -1;
        margin-left: auto;
        text-align: right;
        min-width: 60px;
    }
}

/* Articles Widget Responsive */
@media (max-width: 767px) {
    .article-item {
        padding: 16px;
    }
    
    .article-meta {
        gap: 8px;
        margin-bottom: 8px;
    }
    
    .article-title {
        font-size: 14px;
        margin-bottom: 8px;
    }
    
    .article-summary {
        font-size: 13px;
        margin-bottom: 12px;
    }
    
    .article-actions {
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .read-more-btn {
        flex: 1;
        justify-content: center;
        min-width: 120px;
    }
}

/* API Status Widget Responsive */
@media (max-width: 767px) {
    .api-status-item {
        padding: 16px;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .api-name-section {
        gap: 12px;
        width: 100%;
    }
    
    .api-metrics {
        gap: 16px;
        align-self: flex-end;
        flex-wrap: wrap;
    }
    
    .status-badge {
        margin-top: 8px;
    }
}

/* Activities Widget Responsive */
@media (max-width: 767px) {
    .activity-item {
        padding: 16px;
        gap: 12px;
    }
    
    .user-avatar, .system-avatar {
        width: 40px;
        height: 40px;
        font-size: 14px;
    }
    
    .activity-description {
        font-size: 14px;
    }
    
    .activity-meta {
        gap: 8px;
    }
    
    .activity-icon {
        font-size: 16px;
    }
}

/* Contact Messages Widget Responsive */
@media (max-width: 767px) {
    .message-item {
        padding: 16px;
        gap: 12px;
        flex-direction: column;
    }
    
    .message-avatar {
        align-self: flex-start;
    }
    
    .contact-avatar {
        width: 48px;
        height: 48px;
        font-size: 18px;
    }
    
    .message-header {
        flex-direction: column;
        gap: 8px;
        align-items: flex-start;
    }
    
    .message-sender strong {
        font-size: 15px;
    }
    
    .message-subject {
        font-size: 14px;
    }
    
    .message-preview {
        font-size: 13px;
    }
    
    .message-meta {
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .message-actions {
        align-self: flex-start;
        margin-top: 8px;
    }
}

/* Chart Container Responsive */
@media (max-width: 767px) {
    .widget-card canvas {
        max-height: 250px !important;
    }
    
    .row.mt-4 {
        margin-top: 1rem !important;
    }
    
    .d-flex.justify-content-center.flex-wrap.gap-4 {
        gap: 1rem !important;
        font-size: 12px;
    }
}

/* Touch Optimization for Mobile */
@media (hover: none) {
    .stat-card:hover,
    .widget-card:hover,
    .risk-country-item:hover,
    .article-item:hover,
    .api-status-item:hover,
    .activity-item:hover,
    .message-item:hover {
        transform: none;
    }
    
    .btn-sm,
    .read-more-btn,
    .status-badge {
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        touch-action: manipulation;
    }
}

/* High DPI / Retina Display Optimization */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .stat-icon,
    .country-flag,
    .activity-icon {
        image-rendering: -webkit-optimize-contrast;
    }
}

/* Reduced Motion Accessibility */
@media (prefers-reduced-motion: reduce) {
    .stat-card,
    .widget-card,
    .risk-country-item,
    .article-item,
    .api-status-item,
    .activity-item,
    .message-item {
        transition: none;
        animation: none;
    }
    
    .stat-card::after,
    .api-status-indicator::after {
        animation: none;
    }
}
</style>
@endpush

@section('content')

{{-- ══════════════════════════════════════════════════════════════
     STATISTICS CARDS (5 Cards)
     ══════════════════════════════════════════════════════════════ --}}
<div class="dashboard-stats">
    
    {{-- Card 1: Total Users --}}
    <div class="stat-card primary">
        <div class="stat-icon">{{ $statsCards['users']['icon'] }}</div>
        <div class="stat-content">
            <div class="stat-number">{{ number_format($statsCards['users']['total']) }}</div>
            <div class="stat-label">{{ $statsCards['users']['label'] }}</div>
            @if($statsCards['users']['new_today'] > 0)
                <div class="stat-trend up">
                    ↗ {{ $statsCards['users']['new_today'] }} new today
                </div>
            @else
                <div class="stat-trend neutral">
                    {{ $statsCards['users']['trend'] }}% from last month
                </div>
            @endif
        </div>
    </div>

    {{-- Card 2: Total Ports --}}
    <div class="stat-card info">
        <div class="stat-icon">{{ $statsCards['ports']['icon'] }}</div>
        <div class="stat-content">
            <div class="stat-number">{{ number_format($statsCards['ports']['total']) }}</div>
            <div class="stat-label">{{ $statsCards['ports']['label'] }}</div>
            <div class="stat-trend {{ $statsCards['ports']['percentage'] > 80 ? 'up' : 'neutral' }}">
                {{ $statsCards['ports']['percentage'] }}% active ports
            </div>
        </div>
    </div>

    {{-- Card 3: Total Articles --}}
    <div class="stat-card success">
        <div class="stat-icon">{{ $statsCards['articles']['icon'] }}</div>
        <div class="stat-content">
            <div class="stat-number">{{ number_format($statsCards['articles']['total']) }}</div>
            <div class="stat-label">{{ $statsCards['articles']['label'] }}</div>
            @if($statsCards['articles']['today'] > 0)
                <div class="stat-trend up">
                    ↗ {{ $statsCards['articles']['today'] }} published today
                </div>
            @else
                <div class="stat-trend neutral">
                    {{ number_format($statsCards['articles']['published']) }} published
                </div>
            @endif
        </div>
    </div>

    {{-- Card 4: Contact Messages --}}
    <div class="stat-card warning">
        <div class="stat-icon">{{ $statsCards['messages']['icon'] }}</div>
        <div class="stat-content">
            <div class="stat-number">{{ number_format($statsCards['messages']['total']) }}</div>
            <div class="stat-label">{{ $statsCards['messages']['label'] }}</div>
            @if($statsCards['messages']['unread'] > 0)
                <div class="stat-trend up">
                    ⚠ {{ $statsCards['messages']['unread'] }} unread
                </div>
            @else
                <div class="stat-trend neutral">
                    All messages read
                </div>
            @endif
        </div>
    </div>

    {{-- Card 5: API Requests --}}
    <div class="stat-card secondary">
        <div class="stat-icon">{{ $statsCards['api_requests']['icon'] }}</div>
        <div class="stat-content">
            <div class="stat-number">{{ number_format($statsCards['api_requests']['today']) }}</div>
            <div class="stat-label">{{ $statsCards['api_requests']['label'] }}</div>
            <div class="stat-trend {{ $statsCards['api_requests']['success_rate'] > 95 ? 'up' : 'neutral' }}">
                {{ $statsCards['api_requests']['success_rate'] }}% success rate
            </div>
        </div>
    </div>

</div>

{{-- ══════════════════════════════════════════════════════════════
     DASHBOARD WIDGETS
     ══════════════════════════════════════════════════════════════ --}}
<div class="dashboard-grid">
    
    {{-- Left Column --}}
    <div>
        
        {{-- Risk Distribution Chart --}}
        <div class="widget-card mb-4">
            <div class="widget-header">
                <h3 class="widget-title">
                    📊 Risk Level Distribution (by Countries)
                </h3>
            </div>
            <div class="widget-body">
                @if(!empty($riskDistribution))
                    <div style="position: relative; height: 300px;">
                        <canvas id="riskDistributionChart"></canvas>
                    </div>
                    
                    {{-- Chart Statistics Summary --}}
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-center flex-wrap gap-4">
                                @php
                                    $totalCountries = array_sum($riskDistribution);
                                @endphp
                                @foreach($riskDistribution as $riskLevel => $count)
                                    @php
                                        $percentage = $totalCountries > 0 ? round(($count / $totalCountries) * 100, 1) : 0;
                                        $badgeColor = match($riskLevel) {
                                            'Critical', 'High' => 'danger',
                                            'Medium' => 'warning', 
                                            'Low' => 'info',
                                            default => 'success'
                                        };
                                    @endphp
                                    <div class="text-center">
                                        <span class="badge bg-{{ $badgeColor }} mb-1 px-3 py-2">{{ $riskLevel }}</span>
                                        <div class="fw-bold">{{ $count }}</div>
                                        <small class="text-muted">({{ $percentage }}%)</small>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📊</div>
                        <p>No risk data available</p>
                        <small class="text-muted">Risk scores will appear here once countries are analyzed</small>
                    </div>
                @endif
            </div>
        </div>

        {{-- Top 5 High Risk Countries --}}
        <div class="widget-card">
            <div class="widget-header">
                <h3 class="widget-title">
                    🚨 Top 5 High Risk Countries
                </h3>
            </div>
            <div class="widget-body">
                @if(is_array($topRiskCountries) && count($topRiskCountries) > 0)
                    <div class="risk-countries-list">
                        @foreach($topRiskCountries as $index => $risk)
                            @php
                                $riskData = is_array($risk) ? $risk : [];
                                $countryData = $riskData['country'] ?? [];
                                $totalScore = $riskData['total_score'] ?? 0;
                                $riskLevel = $riskData['risk_level'] ?? 'Unknown';
                                $calculatedAt = $riskData['calculated_at'] ?? null;
                            @endphp
                            <div class="risk-country-item">
                                <div class="risk-rank">{{ $index + 1 }}</div>
                                
                                <div class="country-flag">
                                    {{ $countryData['flag_emoji'] ?? '🌍' }}
                                </div>
                                
                                <div class="country-info">
                                    <div class="country-name">{{ $countryData['name'] ?? 'Unknown Country' }}</div>
                                    <div class="risk-details">
                                        <span class="risk-level-badge risk-level-{{ strtolower($riskLevel) }}">
                                            {{ $riskLevel }}
                                        </span>
                                        @if($calculatedAt)
                                            <span class="risk-updated">{{ \Carbon\Carbon::parse($calculatedAt)->format('M d') }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="risk-score-section">
                                    <div class="risk-score">{{ number_format($totalScore, 1) }}</div>
                                    <div class="risk-trend">
                                        @php
                                            // Get previous risk score for trend (simplified)
                                            $trend = $totalScore > 70 ? 'up' : ($totalScore > 50 ? 'stable' : 'down');
                                        @endphp
                                        <span class="trend-icon trend-{{ $trend }}">
                                            @if($trend === 'up')
                                                ↗️
                                            @elseif($trend === 'down') 
                                                ↘️
                                            @else
                                                →
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    {{-- View All Button --}}
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.risk_scores.index') }}" class="btn btn-sm btn-outline-primary">
                            View All Risk Scores
                        </a>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">🚨</div>
                        <p>No risk data available</p>
                        <small class="text-muted">Risk assessments will appear here once countries are analyzed</small>
                    </div>
                @endif
            </div>
        </div>

    </div>
    
    {{-- Right Column --}}
    <div>
        
        {{-- API Status Overview --}}
        <div class="widget-card mb-4">
            <div class="widget-header">
                <h3 class="widget-title">
                    📡 API Status Overview
                </h3>
            </div>
            <div class="widget-body">
                @if(is_array($apiStatus) && count($apiStatus) > 0)
                    <div class="api-status-list">
                        @foreach($apiStatus as $api)
                            @php
                                $apiData = is_array($api) ? $api : [];
                                $apiName = $apiData['api_name'] ?? 'Unknown API';
                                $totalRequests = $apiData['total_requests'] ?? 0;
                                $successRate = $apiData['success_rate'] ?? 0;
                                $avgResponseTime = $apiData['avg_response_time'] ?? 0;
                            @endphp
                            <div class="api-status-item">
                                <div class="api-info">
                                    <div class="api-name-section">
                                        <div class="api-status-indicator status-{{ $successRate >= 95 ? 'online' : ($successRate >= 80 ? 'warning' : 'offline') }}"></div>
                                        <div class="api-details">
                                            <div class="api-name">{{ $apiName }}</div>
                                            <div class="api-meta">
                                                <span class="api-requests">{{ number_format($totalRequests) }} requests</span>
                                                <span class="api-timeframe">Last 24h</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="api-metrics">
                                    <div class="metric-item">
                                        <div class="metric-value">{{ number_format($successRate, 1) }}%</div>
                                        <div class="metric-label">Success Rate</div>
                                    </div>
                                    
                                    <div class="metric-item">
                                        <div class="metric-value">{{ number_format($avgResponseTime) }}ms</div>
                                        <div class="metric-label">Avg Response</div>
                                    </div>
                                    
                                    <div class="status-badge status-badge-{{ $successRate >= 95 ? 'online' : ($successRate >= 80 ? 'warning' : 'offline') }}">
                                        @if($successRate >= 95)
                                            🟢 Online
                                        @elseif($successRate >= 80)
                                            🟡 Warning
                                        @else
                                            🔴 Offline
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    {{-- View All Button --}}
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.api-logs.index') }}" class="btn btn-sm btn-outline-primary">
                            View All API Logs
                        </a>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📡</div>
                        <p>No API logs available</p>
                        <small class="text-muted">API monitoring data will appear here once endpoints are called</small>
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent Activities --}}
        <div class="widget-card">
            <div class="widget-header">
                <h3 class="widget-title">
                    📋 Recent Activities
                </h3>
            </div>
            <div class="widget-body">
                @if(is_array($recentActivities) && count($recentActivities) > 0)
                    <div class="activities-list">
                        @foreach($recentActivities as $activity)
                            @php
                                $activityData = is_array($activity) ? $activity : [];
                                $userData = $activityData['user'] ?? [];
                                $userName = $userData['name'] ?? 'Unknown User';
                                $description = $activityData['description'] ?? 'No description';
                                $action = $activityData['action'] ?? 'unknown';
                                $modelType = $activityData['model_type'] ?? null;
                                $createdAt = $activityData['created_at'] ?? null;
                            @endphp
                            <div class="activity-item">
                                <div class="activity-avatar">
                                    @if(!empty($userData))
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($userName, 0, 1)) }}
                                        </div>
                                    @else
                                        <div class="system-avatar">
                                            🤖
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="activity-content">
                                    <div class="activity-description">
                                        @if(!empty($userData))
                                            <strong>{{ $userName }}</strong>
                                        @else
                                            <strong>System</strong>
                                        @endif
                                        {{ $description }}
                                    </div>
                                    
                                    <div class="activity-meta">
                                        <span class="activity-time">{{ $createdAt ? \Carbon\Carbon::parse($createdAt)->diffForHumans() : 'Unknown time' }}</span>
                                        @if($action)
                                            <span class="activity-action">{{ ucfirst($action) }}</span>
                                        @endif
                                        @if($modelType)
                                            <span class="activity-model">{{ class_basename($modelType) }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="activity-icon">
                                    @switch($action)
                                        @case('login')
                                            🔑
                                            @break
                                        @case('logout')
                                            🚪
                                            @break
                                        @case('created')
                                            ➕
                                            @break
                                        @case('updated')
                                            ✏️
                                            @break
                                        @case('deleted')
                                            🗑️
                                            @break
                                        @case('viewed')
                                            👁️
                                            @break
                                        @default
                                            📝
                                    @endswitch
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    {{-- View All Button --}}
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm btn-outline-primary">
                            View All Activities
                        </a>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📋</div>
                        <p>No recent activities</p>
                        <small class="text-muted">User activities and system events will appear here</small>
                    </div>
                @endif
            </div>
        </div>

    </div>
    
</div>

{{-- Latest Articles --}}
<div class="widget-card">
    <div class="widget-header">
        <h3 class="widget-title">
            📰 Latest Articles
        </h3>
    </div>
    <div class="widget-body">
        @if(is_array($latestArticles) && count($latestArticles) > 0)
            <div class="articles-list">
                @foreach($latestArticles as $article)
                    @php
                        $articleData = is_array($article) ? $article : [];
                        $title = $articleData['title'] ?? 'Untitled';
                        $content = $articleData['content'] ?? '';
                        $status = $articleData['status'] ?? 'draft';
                        $createdAt = $articleData['created_at'] ?? null;
                        $userData = $articleData['user'] ?? [];
                        $userName = $userData['name'] ?? 'Unknown Author';
                        $articleId = $articleData['id'] ?? 0;
                    @endphp
                    <div class="article-item">
                        <div class="article-meta">
                            <span class="article-date">
                                {{ $createdAt ? \Carbon\Carbon::parse($createdAt)->format('M d, Y') : 'No date' }}
                            </span>
                            <span class="article-status">{{ ucfirst($status) }}</span>
                        </div>
                        
                        <h4 class="article-title">
                            {{ Str::limit($title, 80) }}
                        </h4>
                        
                        @if($content)
                            <p class="article-summary">
                                {{ Str::limit(strip_tags($content), 120) }}
                            </p>
                        @endif
                        
                        <div class="article-actions">
                            <a href="{{ route('admin.articles.show', $articleId) }}" class="read-more-btn">
                                View Article ↗️
                            </a>
                            <span class="article-author">
                                By {{ $userName }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
            
            {{-- View All Button --}}
            <div class="text-center mt-3">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-primary">
                    View All Articles
                </a>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">📰</div>
                <p>No published articles available</p>
                <small class="text-muted">Recent articles will appear here once they are published</small>
            </div>
        @endif
    </div>
</div>

{{-- Contact Messages --}}
<div class="widget-card mt-4">
    <div class="widget-header">
        <h3 class="widget-title">
            💬 Recent Contact Messages
        </h3>
    </div>
    <div class="widget-body">
        @if(is_array($recentMessages) && count($recentMessages) > 0)
            <div class="messages-list">
                @foreach($recentMessages as $message)
                    @php
                        $messageData = is_array($message) ? $message : [];
                        $name = $messageData['name'] ?? 'Unknown';
                        $email = $messageData['email'] ?? '';
                        $company = $messageData['company'] ?? null;
                        $subject = $messageData['subject'] ?? 'No subject';
                        $messageText = $messageData['message'] ?? 'No message';
                        $status = $messageData['status'] ?? 'new';
                        $category = $messageData['category'] ?? null;
                        $createdAt = $messageData['created_at'] ?? null;
                        $messageId = $messageData['id'] ?? 0;
                    @endphp
                    <div class="message-item">
                        <div class="message-avatar">
                            <div class="contact-avatar">
                                {{ strtoupper(substr($name, 0, 1)) }}
                            </div>
                        </div>
                        
                        <div class="message-content">
                            <div class="message-header">
                                <div class="message-sender">
                                    <strong>{{ $name }}</strong>
                                    @if($company)
                                        <span class="company-name">from {{ $company }}</span>
                                    @endif
                                </div>
                                <div class="message-status">
                                    <span class="status-badge status-{{ $status }}">
                                        @switch($status)
                                            @case('new')
                                                🔵 New
                                                @break
                                            @case('read')
                                                👁️ Read
                                                @break
                                            @case('replied')
                                                ✅ Replied
                                                @break
                                            @default
                                                📝 Pending
                                        @endswitch
                                    </span>
                                </div>
                            </div>
                            
                            <div class="message-subject">{{ Str::limit($subject, 60) }}</div>
                            
                            <div class="message-preview">
                                {{ Str::limit($messageText, 100) }}
                            </div>
                            
                            <div class="message-meta">
                                <span class="message-time">{{ $createdAt ? \Carbon\Carbon::parse($createdAt)->diffForHumans() : 'Unknown time' }}</span>
                                @if($category)
                                    <span class="message-category">{{ $category }}</span>
                                @endif
                                <span class="message-email">{{ $email }}</span>
                            </div>
                        </div>
                        
                        <div class="message-actions">
                            <a href="{{ route('admin.contact-messages.show', $messageId) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            {{-- View All Button --}}
            <div class="text-center mt-3">
                <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-outline-primary">
                    View All Messages
                </a>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">💬</div>
                <p>No contact messages</p>
                <small class="text-muted">Contact form submissions will appear here</small>
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ═══════════════════════════════════════════════════════════════
    // PERFORMANCE OPTIMIZED DASHBOARD SCRIPTS
    // ═══════════════════════════════════════════════════════════════
    
    // Lazy load chart initialization for better performance
    const chartContainer = document.getElementById('riskDistributionChart');
    if (chartContainer) {
        // Use Intersection Observer for lazy loading
        const chartObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    initializeRiskChart();
                    chartObserver.unobserve(entry.target);
                }
            });
        });
        
        chartObserver.observe(chartContainer);
    }
    
    // Add cache refresh functionality
    const refreshBtn = document.createElement('button');
    refreshBtn.innerHTML = '🔄 Refresh Data';
    refreshBtn.className = 'btn btn-sm btn-outline-secondary position-fixed';
    refreshBtn.style.cssText = 'top: 20px; right: 20px; z-index: 1000;';
    refreshBtn.addEventListener('click', refreshDashboardData);
    document.body.appendChild(refreshBtn);
    
    /**
     * Initialize risk distribution chart with performance optimization
     */
    function initializeRiskChart() {
        const riskData = @json($riskDistribution);
        
        // Only proceed if we have valid data
        if (!riskData || Object.keys(riskData).length === 0) {
            console.warn('No risk data available for chart');
            return;
        }
        
        // Prepare chart data efficiently
        const labels = [];
        const data = [];
        const backgroundColor = [];
        const borderColor = [];
        
        // Pre-defined color mapping for better performance
        const colorMap = {
            'Critical': { bg: '#DC2626', border: '#B91C1C' },
            'High': { bg: '#EF4444', border: '#DC2626' },
            'Medium': { bg: '#F59E0B', border: '#D97706' },
            'Low': { bg: '#3B82F6', border: '#2563EB' },
            'Minimal': { bg: '#10B981', border: '#059669' }
        };
        
        // Process data efficiently
        for (const [level, count] of Object.entries(riskData)) {
            if (count > 0) { // Only include non-zero values
                labels.push(level);
                data.push(count);
                const colors = colorMap[level] || { bg: '#6B7280', border: '#4B5563' };
                backgroundColor.push(colors.bg);
                borderColor.push(colors.border);
            }
        }
        
        const total = data.reduce((sum, value) => sum + value, 0);
        
        // Initialize chart with optimized config
        const ctx = chartContainer.getContext('2d');
        const riskChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColor,
                    borderColor: borderColor,
                    borderWidth: 2,
                    cutout: '60%',
                    hoverOffset: 4 // Reduced for better performance
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: {
                    duration: 800, // Faster animation
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            font: {
                                family: 'Inter, sans-serif',
                                size: 12,
                                weight: '500'
                            },
                            generateLabels: function(chart) {
                                const data = chart.data;
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return {
                                        text: `${label} (${percentage}%)`,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        strokeStyle: data.datasets[0].borderColor[i],
                                        pointStyle: 'circle',
                                        hidden: false,
                                        index: i
                                    };
                                });
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const value = context.parsed || 0;
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${context.label}: ${value} countries (${percentage}%)`;
                            }
                        }
                    }
                }
            },
            plugins: [{
                id: 'centerText',
                beforeDraw: function(chart) {
                    if (total === 0) return; // Skip if no data
                    
                    const ctx = chart.ctx;
                    const centerX = chart.chartArea.left + (chart.chartArea.right - chart.chartArea.left) / 2;
                    const centerY = chart.chartArea.top + (chart.chartArea.bottom - chart.chartArea.top) / 2;
                    
                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    
                    // Total number
                    ctx.fillStyle = '#1F2937';
                    ctx.font = 'bold 24px Inter, sans-serif';
                    ctx.fillText(total, centerX, centerY - 6);
                    
                    // Label
                    ctx.fillStyle = '#6B7280';
                    ctx.font = '500 12px Inter, sans-serif';
                    ctx.fillText('Countries', centerX, centerY + 14);
                    
                    ctx.restore();
                }
            }]
        });
        
        // Add click handler for navigation
        chartContainer.addEventListener('click', (event) => {
            const points = riskChart.getElementsAtEventForMode(event, 'nearest', { intersect: true }, true);
            if (points.length) {
                const label = riskChart.data.labels[points[0].index];
                console.log(`Clicked ${label} risk level`);
                // Add navigation logic here if needed
            }
        });
    }
    
    /**
     * Refresh dashboard data via AJAX
     */
    function refreshDashboardData() {
        refreshBtn.disabled = true;
        refreshBtn.innerHTML = '🔄 Refreshing...';
        
        // Clear cache first
        fetch('{{ route("admin.dashboard.clear-cache") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload page to get fresh data
                window.location.reload();
            } else {
                throw new Error('Cache clear failed');
            }
        })
        .catch(error => {
            console.error('Refresh failed:', error);
            alert('Failed to refresh data. Please try again.');
        })
        .finally(() => {
            refreshBtn.disabled = false;
            refreshBtn.innerHTML = '🔄 Refresh Data';
        });
    }
    
    // Performance monitoring
    if (typeof performance !== 'undefined') {
        window.addEventListener('load', function() {
            const perfData = performance.timing;
            const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
            console.log(`Dashboard loaded in ${pageLoadTime}ms`);
            
            // Log slow loading times
            if (pageLoadTime > 3000) {
                console.warn(`Dashboard loading is slow: ${pageLoadTime}ms`);
            }
        });
    }
});
</script>
@endpush