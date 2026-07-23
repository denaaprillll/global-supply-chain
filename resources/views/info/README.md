# Info Pages Directory

This directory contains platform information pages for Daisy Risk Global Supply Chain Intelligence.

## Pages Structure

```
info/
├── README.md           # This documentation file
├── platform.blade.php   # About Platform page (/tentang-platform)
├── data-sources.blade.php # Data Sources page (/sumber-data)
└── api-docs.blade.php   # API Documentation (/dokumentasi-api)
```

## Page Contents

### 1. Platform (`platform.blade.php`)
- **Route**: `/tentang-platform`
- **Purpose**: Introduces Daisy Risk platform, features, and technology stack
- **Sections**:
  - Hero with platform overview
  - Feature highlights (Real-time Intelligence, AI-Powered Analysis, etc.)
  - Statistics and metrics
  - Technology stack information
  - Call-to-action for registration

### 2. Data Sources (`data-sources.blade.php`)
- **Route**: `/sumber-data`  
- **Purpose**: Details about data sources and collection process
- **Sections**:
  - Weather & Climate data (OpenWeatherMap, AccuWeather, NOAA)
  - Economic & Financial data (ExchangeRate-API, World Bank, IMF)
  - Port & Shipping data (MarineTraffic, Port Authorities)
  - News & Sentiment Analysis (NewsAPI, Reuters, AI Sentiment)
  - Data processing pipeline visualization

### 3. API Documentation (`api-docs.blade.php`)
- **Route**: `/dokumentasi-api`
- **Purpose**: Complete REST API documentation for developers
- **Sections**:
  - Authentication methods
  - Rate limits and usage guidelines
  - API endpoints documentation:
    - Risk Scores API
    - Countries API  
    - Weather API
    - Ports API
    - Currency API
    - News API
  - Error handling and status codes
  - Code examples in multiple languages

## Shared Components

All info pages use:
- **Layout**: `layouts.public` - Public layout with navigation and footer
- **Footer**: `partials.footer` - Global footer component
- **Styling**: `public/css/info-pages.css` - Custom styles for info pages
- **Controller**: `InfoController` - Handles all info page requests

## Navigation Integration

Info pages are integrated into the main navigation in:
- `layouts/public.blade.php` - Top navigation menu
- `partials/footer.blade.php` - Footer links

## Design Principles

1. **Consistent Branding**: Uses Daisy Risk brand colors (amber/yellow theme)
2. **Mobile Responsive**: All pages work well on desktop, tablet, and mobile
3. **SEO Friendly**: Proper meta titles and descriptions
4. **User-Focused**: Clear information architecture and call-to-actions
5. **Developer-Friendly**: API docs include code examples and interactive elements

## Content Guidelines

- Use emoji icons consistently (🌼 for platform, 📚 for data, ⚡ for API)
- Maintain professional but approachable tone
- Include real metrics and technical details where appropriate
- Provide clear next steps and calls-to-action
- Keep content up-to-date with current platform capabilities