<style>
    /* ===== LOGIN PAGE: Force full-page black background ===== */
    body:has(#moto-login-root),
    html:has(#moto-login-root) {
        background-color: #000000 !important;
    }

    /* Target all Filament layout wrappers on login page */
    #moto-login-root ~ * { display: none; }

    .fi-layout:has(#moto-login-root),
    .fi-body:has(#moto-login-root),
    .fi-main:has(#moto-login-root) {
        background-color: #000000 !important;
        background-image: none !important;
    }

    /* Override Filament's white panel login wrapper */
    .fi-simple-main,
    .fi-page-login,
    .fi-simple-page {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        max-width: none !important;
    }

    /* Hide Filament's default background image/decorators on login */
    .fi-simple-layout {
        background-color: #000000 !important;
        background-image: none !important;
        min-height: 100vh !important;
    }

    /* Override the outer Filament container background */
    body .fi-body,
    body .fi,
    main.fi-main {
        background-color: #000000 !important;
    }

    /* ===== MAIN DASHBOARD STYLES ===== */
    /* MotoVortex Neon Red Dashboard Styles */
    :root {
        --primary-red: #B91C1C;
        --primary-red-glow: rgba(185, 28, 28, 0.2);
    }

    /* Sidebar Active States */
    .fi-sidebar-item-active {
        border-right: 2px solid var(--primary-red) !important;
        background: linear-gradient(90deg, transparent, rgba(185, 28, 28, 0.05)) !important;
    }
    
    .fi-sidebar-item-active .fi-sidebar-item-button {
        color: var(--primary-red) !important;
    }

    /* Card Glows */
    .fi-wi-stats-overview-stat, .fi-wi-widget, .fi-ta-content {
        transition: all 0.3s ease !important;
        border: 1px solid rgba(185, 28, 28, 0.1) !important;
    }

    .fi-wi-stats-overview-stat:hover, .fi-wi-widget:hover {
        border-color: var(--primary-red) !important;
        box-shadow: 0 0 15px var(--primary-red-glow) !important;
    }

    /* Header Tint */
    .fi-header {
        border-bottom: 1px solid rgba(185, 28, 28, 0.1) !important;
    }

    /* Buttons */
    .fi-btn-primary {
        background-color: var(--primary-red) !important;
        box-shadow: 0 0 10px var(--primary-red-glow) !important;
    }
    
    .fi-btn-primary:hover {
        box-shadow: 0 0 20px var(--primary-red-glow) !important;
    }

    /* Table Header */
    .fi-ta-header-cell {
        color: var(--primary-red) !important;
        font-family: 'Orbitron', sans-serif !important;
        letter-spacing: 0.05em !important;
        text-transform: uppercase !important;
        font-size: 0.7rem !important;
    }

    /* Welcome Widget Override */
    .moto-welcome-card {
        background: linear-gradient(135deg, rgba(255, 23, 68, 0.05) 0%, rgba(0, 0, 0, 0.8) 100%) !important;
        border: 1px solid var(--primary-red) !important;
    }

    /* Sidebar & Header Backgrounds */
    .fi-sidebar, .fi-topbar {
        background-color: #0a0000 !important; /* Darkest Red */
    }
    
    .fi-main-ctn {
        background-color: #050000 !important; /* Main content background */
    }
</style>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
