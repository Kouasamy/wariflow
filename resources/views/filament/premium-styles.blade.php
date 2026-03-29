<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap');

    :root { 
        --primary: #34d399; 
        --primary-glow: rgba(52, 211, 153, 0.4); 
    }

    body { 
        font-family: 'Outfit', sans-serif !important; 
        background: radial-gradient(circle at center, #064e3b, #000) !important;
        background-attachment: fixed !important;
        color: #fff !important;
        overflow-x: hidden;
    }

    /* CARD CENTERING */
    .fi-simple-main-ctn { 
        min-height: 100vh !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .fi-simple-main {
        background: rgba(10, 10, 10, 0.95) !important;
        backdrop-filter: blur(40px) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 40px !important;
        padding: 3.5rem !important;
        max-width: 550px !important;
        width: 100% !important;
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.9) !important;
    }

    /* TEXTS */
    .fi-simple-main * { color: #fff !important; }
    .fi-simple-header-heading { font-size: 2.75rem !important; font-weight: 900 !important; margin-bottom: 2.5rem !important; text-align: center !important; }
    
    .fi-link, a { color: var(--primary) !important; font-weight: 800 !important; }

    /* INPUTS - FULL RESET */
    .fi-input-wrp {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 20px !important;
        height: auto !important; /* Laisse le padding respirer */
        padding: 0.75rem !important;
        margin-top: 0.5rem !important;
        display: flex !important;
        align-items: center !important;
    }

    input.fi-input, 
    .fi-fo-text-input input {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #fff !important;
        font-size: 1.25rem !important;
        width: 100% !important;
        outline: none !important;
        padding-left: 0.5rem !important;
    }

    /* KILL ANY INTERNAL RECTANGLES/OVERLAPS */
    .fi-fo-text-input div, 
    .fi-fo-text-input { background: transparent !important; }

    /* SIGN IN BUTTON - NUCLEAR FIX */
    .fi-simple-main form button,
    .fi-btn-color-primary,
    button[type="submit"] {
        display: block !important;
        width: 100% !important;
        height: 70px !important; /* Hauteur fixe pour éviter le collapse */
        background-color: var(--primary) !important;
        color: #000 !important;
        font-weight: 900 !important;
        font-size: 1.5rem !important;
        text-transform: uppercase !important;
        border-radius: 20px !important;
        margin-top: 3rem !important;
        box-shadow: 0 20px 40px var(--primary-glow) !important;
        border: none !important;
        cursor: pointer !important;
        text-align: center !important;
    }

    /* Force visibility of label inside button */
    .fi-btn-label,
    span.fi-btn-label {
        color: #000 !important;
        display: inline-block !important;
    }

    /* Checkbox Fix */
    .fi-checkbox { width: 22px !important; height: 22px !important; accent-color: var(--primary) !important; opacity: 1 !important; }

    /* GLOBAL OVERRIDES FOR PANEL AUTHENTICATED */
    .fi-layout { background: transparent !important; }
    
    .fi-sidebar { 
        background: rgba(0, 0, 0, 0.45) !important; 
        backdrop-filter: blur(25px) !important; 
        border-right: 1px solid rgba(255, 255, 255, 0.05) !important; 
    }
    
    .fi-sidebar-item-active { 
        background: rgba(52, 211, 153, 0.1) !important; 
        border-right: 3px solid var(--primary) !important; 
    }
    
    .fi-topbar { 
        background: rgba(0, 0, 0, 0.4) !important; 
        backdrop-filter: blur(20px) !important; 
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; 
    }

    /* CARDS & SECTIONS */
    .fi-section, 
    .fi-ta-ctn, 
    .fi-wi-stats-overview-stat-wrp,
    .fi-card {
        background: rgba(15, 15, 15, 0.5) !important;
        backdrop-filter: blur(30px) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 30px !important;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5) !important;
    }

    /* STATS OVERVIEW WIDGETS */
    .fi-wi-stats-overview-stat {
        border: none !important;
        transition: all 0.3s ease;
    }
    .fi-wi-stats-overview-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(52, 211, 153, 0.1) !important;
    }

    /* TABLES */
    .fi-ta-header-cell { background: rgba(255,255,255,0.03) !important; border-bottom: 2px solid rgba(255,255,255,0.05) !important; }
    .fi-ta-row { transition: background 0.2s; }
    .fi-ta-row:hover { background: rgba(255,255,255,0.02) !important; }

    /* SHARED PREMIUM UTILITIES (FROM BILLING) */
    .premium-card {
        background: rgba(15, 15, 15, 0.4) !important;
        backdrop-filter: blur(25px) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        transform: translateY(0);
    }

    .premium-card:hover {
        border-color: var(--primary) !important;
        transform: translateY(-10px);
        box-shadow: 0 30px 60px rgba(52, 211, 153, 0.15) !important;
    }

    .premium-badge {
        background: linear-gradient(135deg, var(--primary), #10b981) !important;
        box-shadow: 0 10px 20px var(--primary-glow);
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(52, 211, 153, 0); }
        100% { box-shadow: 0 0 0 0 rgba(52, 211, 153, 0); }
    }

    .hero-banner {
        background: linear-gradient(90deg, rgba(52, 211, 153, 0.1), transparent) !important;
        border-left: 4px solid var(--primary) !important;
        backdrop-filter: blur(10px);
    }

    .price-text {
        background: linear-gradient(to right, #fff, var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 950;
    }

    .premium-btn {
        background-color: var(--primary) !important;
        color: #000 !important;
        font-weight: 900 !important;
        text-transform: uppercase !important;
        box-shadow: 0 10px 30px var(--primary-glow) !important;
        transition: all 0.3s ease;
    }

    .premium-btn:hover {
        transform: scale(1.05) !important;
        box-shadow: 0 20px 40px var(--primary-glow) !important;
    }
    /* NUCLEAR FIX FOR SVG SIZING */
    .premium-card svg,
    .hero-banner svg,
    .fi-wi-stats-overview-stat svg,
    .premium-btn svg,
    .premium-badge svg {
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        min-height: 32px !important;
        flex-shrink: 0 !important;
    }

    /* Small feature icons */
    .premium-card .group svg {
        width: 20px !important;
        height: 20px !important;
        min-width: 20px !important;
        min-height: 20px !important;
    }

    /* HEADER Icons */
    .premium-card h4 + svg,
    .hero-banner .p-5 svg {
        width: 48px !important;
        height: 48px !important;
        min-width: 48px !important;
        min-height: 48px !important;
    }

    /* FORCED GRID LAYOUT */
    .premium-grid {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 2.5rem !important;
        width: 100% !important;
    }

    @media (max-width: 1023px) {
        .premium-grid {
            grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
        }
    }
</style>
