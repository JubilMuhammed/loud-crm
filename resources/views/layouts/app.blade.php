<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loud CRM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @PwaHead
    
        <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="assets/img/dloud.png" type="image/x-icon">
    
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#aec736">
    <meta name="mobile-web-app-capable" content="yes">
    
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="CRM App">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        :root {
            /* HSL-based Primary Colors for easy manipulation */
            --primary-hsl: 71, 54%, 50%;
            --primary: hsl(var(--primary-hsl));
            --primary-dark: hsl(71, 54%, 35%);
            --primary-light: hsl(71, 54%, 70%);
            --primary-ultra-light: hsl(71, 54%, 95%);
            
            /* Semantic Colors */
            --success: hsl(142, 71%, 45%);
            --warning: hsl(38, 92%, 50%);
            --danger: hsl(0, 84%, 60%);
            --info: hsl(217, 91%, 60%);
            
            /* Base Colors */
            --secondary: #1e293b;
            --bg-main: #f8fafc;
            --bg-card: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            
            /* Enhanced Shadow System with layered depth */
            --shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-sm: 0 2px 4px 0 rgba(0, 0, 0, 0.06), 0 1px 2px 0 rgba(0, 0, 0, 0.03);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-inner: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
            
            /* Colored Shadows for premium feel */
            --shadow-primary: 0 10px 20px -5px rgba(174, 199, 54, 0.3);
            --shadow-success: 0 10px 20px -5px rgba(34, 197, 94, 0.3);
            
            /* Border Radius */
            --radius-sm: 8px;
            --radius: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-full: 9999px;
            
            /* Transitions with different speeds */
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-base: 250ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 350ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-bounce: 500ms cubic-bezier(0.68, -0.55, 0.265, 1.55);
            
            /* Glassmorphism */
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.18);
            --glass-blur: 10px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            background-attachment: fixed;
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            margin: 0;
            position: relative;
        }
        
        /* Subtle pattern overlay for premium feel */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(174, 199, 54, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(174, 199, 54, 0.02) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* ===== DARK MODE ===== */
        body.dark-mode {
            --bg-main: #0f172a;
            --bg-card: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border: #334155;
            --shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.3);
            --shadow-sm: 0 2px 4px 0 rgba(0, 0, 0, 0.4), 0 1px 2px 0 rgba(0, 0, 0, 0.2);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.5), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.6), 0 4px 6px -2px rgba(0, 0, 0, 0.4);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.7), 0 10px 10px -5px rgba(0, 0, 0, 0.5);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.8);
            --glass-bg: rgba(30, 41, 59, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            background-attachment: fixed;
        }
        
        body.dark-mode::before {
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(174, 199, 54, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(174, 199, 54, 0.03) 0%, transparent 50%);
        }

        body.dark-mode .content h2.mb-0 {
            color: #ffffff !important;
        }

        body.dark-mode .card,
        body.dark-mode .list-group-item {
            background-color: var(--bg-card);
            border-color: var(--border);
            color: var(--text-primary);
        }

        body.dark-mode .text-muted,
        body.dark-mode .notification-item small.text-muted {
            color: #999 !important;
        }

        body.dark-mode #install-app-working {
            background: var(--bg-card) !important;
            box-shadow: var(--shadow-xl) !important;
        }

        body.dark-mode #install-app-working h5,
        body.dark-mode #install-app-working p {
            color: var(--text-primary) !important;
        }

        body.dark-mode #dismiss-btn {
            background: var(--bg-main) !important;
            color: var(--text-secondary) !important;
        }

        /* ===== LAYOUT ===== */
        .layout {
            display: flex;
            flex-direction: column;
            height: 100vh;
            min-height: 100vh;
            overflow: hidden;
        }

        .main-container {
            display: flex;
            flex: 1;
            min-width: 0;
            min-height: 0;
            overflow: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            z-index: 100;
            flex-shrink: 0;
            height: 100%;
        }

        .logo-section {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #afc7363a;
            box-shadow: var(--shadow-md);
        }

        .logo-icon img {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        .logo-text {
            font-weight: 700;
            font-size: 18px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 2px;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            border-radius: var(--radius);
            transition: var(--transition-base);
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }
        
        /* Ripple effect on sidebar links */
        .sidebar a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(174, 199, 54, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .sidebar a:active::after {
            width: 300px;
            height: 300px;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--primary);
            transform: scaleY(0);
            transition: transform var(--transition-base);
        }

        .sidebar a:hover {
            background: linear-gradient(90deg, rgba(174, 199, 54, 0.12) 0%, rgba(174, 199, 54, 0.04) 100%);
            color: var(--primary);
            transform: translateX(4px);
            box-shadow: var(--shadow-sm);
        }

        .sidebar a.active {
            background: linear-gradient(90deg, rgba(174, 199, 54, 0.2) 0%, rgba(174, 199, 54, 0.08) 100%);
            color: var(--primary);
            font-weight: 600;
            box-shadow: var(--shadow-sm);
        }

        .sidebar a.active::before {
            transform: scaleY(1);
        }

        .sidebar a i {
            margin-right: 12px;
            font-size: 18px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
            transition: transform var(--transition-base);
        }
        
        .sidebar a:hover i {
            transform: scale(1.1);
        }

        /* ===== MAIN CONTENT AREA ===== */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: var(--bg-main);
        }

        /* ===== TOPBAR ===== */
        .topbar {
            height: 72px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            position: relative;
            z-index: 50;
            flex-shrink: 0;
            width: 100%;
        }

        .logo-desktop {
            display: flex;
            align-items: center;
            margin-right: 24px;
        }

        .logo-desktop .logo-icon {
            background: none;
        }

        .logo-desktop img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .search-container {
            flex: 1;
            max-width: 480px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-size: 14px;
            background: var(--bg-main);
            color: var(--text-primary);
            transition: var(--transition);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        }

        .search-input::placeholder {
            color: var(--text-secondary);
        }

        .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 16px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .theme-toggle {
            width: 40px;
            height: 40px;
            border-radius: var(--radius);
            background: var(--bg-main);
            border: 1.5px solid var(--border);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition-base);
            font-size: 18px;
            position: relative;
        }
        
        .theme-toggle::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: var(--radius);
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            opacity: 0;
            transition: opacity var(--transition-base);
            z-index: -1;
        }

        .theme-toggle:hover {
            background: var(--primary);
            color: white !important;
            border-color: var(--primary);
           transform: rotate(180deg) scale(1.05);
            box-shadow: var(--shadow-primary);
        }
        
        .theme-toggle:hover::before {
            opacity: 0.2;
        }

        /* ===== NOTIFICATIONS ===== */
        .notification-wrapper {
            position: relative;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--bg-main);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .notification-icon:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .notification-icon .badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: var(--bg-card);
            box-shadow: var(--shadow-xl);
            width: 380px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
            z-index: 1000;
            max-height: 400px;
        }

        .notification-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--bg-main);
            font-size: 14px;
        }

        .notification-header strong {
            font-weight: 600;
            color: var(--text-primary);
        }

        .notification-footer {
            border-top: 1px solid var(--border);
        }

        .notification-body {
            max-height: 320px;
            overflow-y: auto;
            font-size: 13px;
        }

        .notification-body::-webkit-scrollbar {
            width: 4px;
        }

        .notification-body::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 2px;
        }

        .notification-item {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            transition: var(--transition);
        }

        .notification-item:hover {
            background: var(--bg-main);
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .group-label {
            padding: 8px 20px;
            background: var(--bg-main);
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
        }

        /* ===== USER DROPDOWN ===== */
        .user-dropdown {
            position: relative;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
        }

        .user-avatar:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-xl);
            min-width: 200px;
            z-index: 1000;
            display: none;
            overflow: hidden;
        }

        .dropdown-menu.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 14px;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: var(--bg-main);
            color: var(--primary);
        }

        .dropdown-item i {
            margin-right: 10px;
            width: 16px;
        }

        .dropdown-divider {
            height: 1px;
            background: var(--border);
            margin: 4px 0;
        }

        /* ===== CONTENT AREA ===== */
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 32px;
            background: var(--bg-main);
            min-height: 0;
        }

        .content::-webkit-scrollbar {
            width: 8px;
        }

        .content::-webkit-scrollbar-track {
            background: transparent;
        }

        .content::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .content::-webkit-scrollbar-thumb:hover {
            background: var(--text-secondary);
        }

        .card-header:first-child {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .mb-0 {
            color: #ffffff;
        }

        /* ===== INSTALL PROMPTS ===== */
        #install-prompt {
            display: none !important;
        }

        #install-app-working {
            display: none;
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--bg-card);
            padding: 24px;
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
            text-align: center;
            z-index: 9999;
            width: 320px;
            border: 1px solid var(--border);
        }

        #install-app-working img {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        #install-app-working h5 {
            margin: 0 0 8px 0;
            font-weight: 600;
            color: var(--text-primary);
        }

        #install-app-working p {
            margin: 0 0 16px 0;
            font-size: 14px;
            color: var(--text-secondary);
        }

        #install-now-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            margin-right: 8px;
            font-weight: 500;
            transition: var(--transition);
        }

        #install-now-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        #dismiss-btn {
            background: var(--bg-main);
            color: var(--text-secondary);
            border: 1px solid var(--border);
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }

        #dismiss-btn:hover {
            background: var(--border);
        }

        #permanent-install-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }

        #permanent-install-btn button {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 50px;
            box-shadow: var(--shadow-lg);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            transition: var(--transition);
        }

        #permanent-install-btn button:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        /* ===== COLLAPSE CONTENT ===== */
        .collapse-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-in-out;
        }

        .collapse-content.expanded {
            max-height: 2000px;
        }

        /* ===== MOBILE STYLES ===== */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--text-primary);
            cursor: pointer;
            padding: 8px;
        }

        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
        }

        .logo-mobile-only {
            display: none;
            align-items: center;
            gap: 8px;
        }

        .logo-mobile-only .logo-icon {
            background: none;
        }

        .logo-mobile-only img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .chat-toggle-box {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 300px;
            background: var(--bg-card);
            border-radius: 10px;
            z-index: 9999;
            box-shadow: var(--shadow-lg);
        }

        @media (max-width: 768px) {
            .layout {
                height: 100vh;
                height: 100dvh;
            }

            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                width: 280px;
                height: 100vh;
                height: 100dvh;
                z-index: 999;
                box-shadow: var(--shadow-xl);
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .sidebar.show {
                left: 0;
            }

            .sidebar .logo-section {
                padding: 20px 24px;
            }

            .sidebar .logo-text {
                font-size: 18px;
            }

            .sidebar a {
                padding: 16px 24px;
                font-size: 16px;
                border-left: 4px solid transparent;
            }

            .sidebar a.active {
                border-left-color: var(--primary);
            }

            .sidebar a i {
                margin-right: 16px;
                font-size: 18px;
                width: 20px;
            }

            .mobile-overlay {
                display: none;
            }

            .mobile-overlay.show {
                display: block;
            }

            .mobile-menu-toggle {
                display: block;
                margin-right: 12px;
            }

            .logo-mobile-only {
                display: flex !important;
                margin-left: 12px;
            }

            .logo-desktop {
                display: none !important;
            }

            .topbar {
                height: 64px;
                padding: 0 16px;
            }

            .search-container {
                display: none !important;
            }

            .topbar-actions {
                gap: 12px;
            }

            .theme-toggle,
            .notification-icon,
            .user-avatar {
                width: 40px;
                height: 40px;
                min-height: 44px;
                min-width: 44px;
            }

            .notification-wrapper {
                margin-right: 0;
            }

            .notification-dropdown {
                width: 90vw;
                max-width: 360px;
                right: -50px;
            }

            .dropdown-menu {
                right: -10px;
                min-width: 180px;
                box-shadow: var(--shadow-xl);
            }

            .dropdown-item {
                padding: 12px 16px;
                font-size: 16px;
            }

            .main {
                flex: 1;
                display: flex;
                flex-direction: column;
                min-height: 0;
            }

            .content {
                padding: 20px;
                flex: 1;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .content::-webkit-scrollbar {
                width: 3px;
            }

            .notification-body::-webkit-scrollbar {
                width: 3px;
            }

            .chat-toggle-box {
                bottom: 20px;
                right: 16px;
                left: 16px;
                width: auto;
                max-height: 60vh;
            }

            #install-app-working {
                left: 16px !important;
                right: 16px !important;
                width: auto !important;
                bottom: 16px !important;
            }

            .sidebar a,
            .topbar-actions > * {
                -webkit-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
            }

            @supports (-webkit-touch-callout: none) {
                .layout {
                    height: 100vh;
                    height: -webkit-fill-available;
                }
               
                .sidebar {
                    height: 100vh;
                    height: -webkit-fill-available;
                }
            }
        }

        @media (max-width: 480px) {
            .topbar {
                padding: 0 12px;
            }

            .topbar-actions {
                gap: 8px;
            }

            .theme-toggle,
            .notification-icon,
            .user-avatar {
                width: 36px;
                height: 36px;
            }

            .sidebar {
                width: 100vw;
                left: -100vw;
            }

            .sidebar.show {
                left: 0;
            }

            .content {
                padding: 16px;
            }

            .notification-dropdown {
                width: 95vw;
                right: -70px;
            }
        }

        @media (max-height: 500px) and (orientation: landscape) {
            .topbar {
                height: 48px;
            }

            .sidebar a {
                padding: 12px 24px;
            }

            .content {
                padding: 12px;
            }
        }
        /* Specific style for logout button */
        .sidebar a.logout-btn {
            color: #dc3545; /* Red color for logout */
        }
        
        .sidebar a.logout-btn:hover {
            background: rgba(220, 53, 69, 0.1);
            color: #c82333;
        }
        
        .page-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            letter-spacing: -0.5px;
        }
        
        /* ===== ENHANCED UTILITY CLASSES ===== */
        
        /* Premium Button Styles */
        .btn-glass {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(var(--glass-blur));
            -webkit-backdrop-filter: blur(var(--glass-blur));
            border: 1px solid var(--glass-border) !important;
            transition: var(--transition-base);
        }
        
        .btn-glass:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }
        
        /* Glassmorphic Card */
        .card-glass {
            background: var(--glass-bg);
            backdrop-filter: blur(var(--glass-blur));
            -webkit-backdrop-filter: blur(var(--glass-blur));
            border: 1px solid var(--glass-border);
            box-shadow: var(--shadow-xl);
        }
        
        /* Enhanced Card Hover */
        .card-hover {
            transition: var(--transition-base);
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }
        
        /* Gradient Overlays */
        .gradient-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        }
        
        .gradient-success {
            background: linear-gradient(135deg, var(--success), hsl(142, 71%, 35%));
        }
        
        /* Smooth Fade-in Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }
        
        /* Pulse Animation for badges */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }
        
        .pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Shimmer Loading Effect */
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        
        .shimmer {
            background: linear-gradient(90deg, 
                var(--bg-card) 0%, 
                var(--bg-main) 50%, 
                var(--bg-card) 100%);
            background-size: 1000px 100%;
            animation: shimmer 2s infinite;
        }
        
        /* Smooth Transitions */
        .transition-all {
            transition: all var(--transition-base);
        }
        
        .transition-fast {
            transition: all var(--transition-fast);
        }
        
        .transition-slow {
            transition: all var(--transition-slow);
        }
        
        /* Shadow Utilities */
        .shadow-primary {
            box-shadow: var(--shadow-primary) !important;
        }
        
        .shadow-success {
            box-shadow: var(--shadow-success) !important;
        }
        
        /* Border Radius Utilities */
        .rounded-sm {
            border-radius: var(--radius-sm) !important;
        }
        
        .rounded {
            border-radius: var(--radius) !important;
        }
        
        .rounded-lg {
            border-radius: var(--radius-lg) !important;
        }
        
        .rounded-xl {
            border-radius: var(--radius-xl) !important;
        }
        
        .rounded-full {
            border-radius: var(--radius-full) !important;
        }
        
        /* Text Gradient */
        .text-gradient-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Enhanced Focus States */
        .focus-ring:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.15);
        }
        
        /* Backdrop Blur for Modals */
        .backdrop-blur {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        
        /* Interactive Element Touch Optimization */
        @media (hover: none) and (pointer: coarse) {
            .interactive-touch {
                min-height: 44px;
                min-width: 44px;
            }
        }
    
    </style>
</head>

<body>
<div class="layout">
    <div class="mobile-overlay" id="mobileOverlay" onclick="closeMobileMenu()"></div>

    <div class="topbar">
    <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
        <i class="bi bi-list"></i>
    </button>
    
    <div class="search-container d-none d-md-flex me-auto">
        <i class="bi bi-search search-icon"></i>
        <input type="text" class="search-input" placeholder="Mega Search">
    </div>

    <div class="logo-mobile-only d-flex d-md-none align-items-center me-auto">
        
    </div>
        
        <div class="topbar-actions">
            <div class="theme-toggle" id="themeToggle" onclick="toggleDarkMode()">
                <i class="bi bi-moon-fill"></i>
            </div>

            <div class="notification-wrapper">
                <div class="notification-icon" onclick="toggleNotifications()">
                    <i class="bi bi-bell-fill" style="font-size: 18px;"></i>
                    @if(auth()->check() && auth()->user()->unreadNotifications->count())
                        <span class="badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </div>

                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header d-flex justify-content-between align-items-center">
                        <strong>Notifications</strong>
                        <div class="d-flex gap-2 align-items-center">
                            <a href="{{ route('notifications.markAllAsRead') }}" class="text-primary small" style="text-decoration: none;">Mark all read</a>
                            <span class="text-muted" style="font-size: 10px;">|</span>
                            <form action="{{ route('notifications.clearAll') }}" method="POST" style="display: inline; margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link text-danger small p-0" 
                                        style="text-decoration: none; border: none; background: none; cursor: pointer;"
                                        onclick="return confirm('Clear all notifications? This cannot be undone.')">Clear all</button>
                            </form>
                        </div>
                    </div>
                    <div class="notification-body">
                        @php
                            use Carbon\Carbon;
                            $notifications = auth()->check()
                                ? auth()->user()->notifications->take(10)->groupBy(function($item) {
                                    $date = Carbon::parse($item->created_at);
                                    return $date->isToday() ? 'Today' : ($date->isYesterday() ? 'Yesterday' : $date->format('d M Y'));
                                })
                                : collect();
                        @endphp

                        @forelse($notifications as $group => $items)
                            <div class="notification-group">
                                <div class="group-label">{{ $group }}</div>
                                @foreach($items as $notification)
                                    <div class="notification-item">
                                        <div>{{ $notification->data['message'] }}</div>
                                        <small class="text-muted d-block">
                                            {{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                @endforeach
                            </div>
                        @empty
                            <div class="notification-item text-muted text-center">No notifications</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="user-dropdown">
                <div class="user-avatar" onclick="toggleDropdown()">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="{{ route('profile.show') }}" class="dropdown-item">
                        <i class="bi bi-person me-2"></i>Profile
                    </a>
                    <a href="{{ route('settings.index') }}" class="dropdown-item">
                        <i class="bi bi-gear me-2"></i>Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-container">
        <div class="sidebar" id="mobileSidebar">
            <div class="logo-section d-flex align-items-center justify-content-center">
                <div class="logo-icon" style="background: none; box-shadow: none; width: 64px; height: 64px;">
                    <img src="{{ asset('assets/img/dloud2.png') }}" alt="Logo" style="width: 126px; height: 126px; object-fit: contain;">
                </div>


            </div>

       
<nav class="sidebar-nav">
    @php
        $userRole = auth()->user()->role;
        $dashboardRoute = 'user.dashboard';
        $dashboardActiveCheck = 'user.dashboard';
        
        // 1. Determine the primary dashboard route
        if ($userRole == 2) {
            $dashboardRoute = 'superadmin.dashboard';
            $dashboardActiveCheck = 'superadmin.dashboard';
        } elseif ($userRole == 1) {
            $dashboardRoute = 'admin.dashboard'; 
            $dashboardActiveCheck = 'admin.dashboard';
        } elseif ($userRole == 4) { // HR Dashboard redirect
            $dashboardRoute = 'hr.dashboard'; 
            $dashboardActiveCheck = 'hr.dashboard';
        }
        
        // 2. Team Leader Scope Logic for Core CRM Links
        $isTeamLeader = ($userRole == 3);
        $contactRoute = $isTeamLeader ? route('contacts.page', ['scope' => 'self']) : route('contacts.page');
        $leadRoute = $isTeamLeader ? route('leads.index', ['scope' => 'self']) : route('leads.index');

        // Helper to check if a route is the active one *with* the self scope
        $isContactSelfActive = request()->routeIs('contacts.page') && request('scope') == 'self';
        $isLeadSelfActive = request()->routeIs('leads.index') && request('scope') == 'self';
    @endphp

    {{-- 1. Dashboard Link (Shared) --}}
    <div class="nav-item">
        <a href="{{ route($dashboardRoute) }}" 
           class="nav-link {{ request()->routeIs($dashboardActiveCheck) ? 'active' : '' }}" 
           data-route="{{ $dashboardRoute }}"
           onclick="setActiveNav(event, this)">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </div>
    
    {{-- 2. HR Specific Links (Role 4 only) --}}
    @if($userRole == 4)
    <div class="nav-item">
        <a href="{{ route('hr.cvs.index') }}" 
           class="nav-link {{ request()->routeIs('hr.cvs.index') ? 'active' : '' }}" 
           data-route="hr.cvs.index"
           onclick="setActiveNav(event, this)">
            <i class="bi bi-file-earmark-person"></i> CV Management
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('hr.cvs.create') }}" 
           class="nav-link {{ request()->routeIs('hr.cvs.create') ? 'active' : '' }}" 
           data-route="hr.cvs.create"
           onclick="setActiveNav(event, this)">
            <i class="bi bi-file-earmark-arrow-up"></i> Upload CV
        </a>
    </div>


    @endif
    
    {{-- 3. Core CRM Links (Contacts/Leads/Activities) - HIDDEN FOR HR (Role 4) --}}
    @if ($userRole != 4)
        {{-- Contacts: Team Leaders are routed to their self-scoped view --}}
        <div class="nav-item">
            <a href="{{ $contactRoute }}" 
               class="nav-link {{ $isContactSelfActive ? 'active' : '' }}" 
               data-route="contacts.page"
               onclick="setActiveNav(event, this)">
                <i class="bi bi-person-lines-fill"></i> Contacts
            </a>
        </div>
        {{-- Leads: Team Leaders are routed to their self-scoped view --}}
        <div class="nav-item">
            <a href="{{ $leadRoute }}" 
               class="nav-link {{ $isLeadSelfActive ? 'active' : '' }}" 
               data-route="leads.index"
               onclick="setActiveNav(event, this)">
                <i class="bi bi-people"></i> Leads
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('activities.index') }}" 
               class="nav-link {{ request()->routeIs('activities.index') ? 'active' : '' }}" 
               data-route="activities.index"
               onclick="setActiveNav(event, this)">
                <i class="bi bi-clock-history"></i> Activities
            </a>
        </div>
        <div class="sidebar-divider my-2"></div> {{-- Add separator after CRM links --}}
    @endif
    
    {{-- 4. Team Leader Specific Section (Role 3 only) --}}
    @if($userRole == 3)
    @php
        $override = Auth::user()->accessOverrides;
        $canTransfer = $override ? ($override->can_transfer_assets ?? true) : true;
        $canDivide = $override ? ($override->can_divide_assets ?? true) : true;
    @endphp
    
    @if ($userRole != 4)
    <div class="sidebar-divider my-2"></div> 
    @endif
    
    <div class="nav-item">
        <a href="{{ route('teamleader.members.index') }}" 
           class="nav-link {{ request()->routeIs('teamleader.members.index') ? 'active' : '' }}" 
           data-route="teamleader.members.index"
           onclick="setActiveNav(event, this)">
            <i class="bi bi-people-fill"></i> Team Members
        </a>
    </div>
    
    {{-- Divide Assets Link (with permission check) --}}
    @if($canDivide)
    <div class="nav-item">
        <a href="{{ route('teamleader.assets.divide') }}" 
           class="nav-link {{ request()->routeIs('teamleader.assets.divide') ? 'active' : '' }}" 
           data-route="teamleader.assets.divide"
           onclick="setActiveNav(event, this)">
            <i class="bi bi-arrow-down-up"></i> Divide Assets
        </a>
    </div>
    @endif
    
    {{-- Transfer Assets Link (with permission check) --}}
    @if($canTransfer)
    <div class="nav-item">
        <a href="{{ route('assets.transfer') }}" 
           class="nav-link {{ request()->routeIs('assets.transfer') ? 'active' : '' }}" 
           data-route="assets.transfer"
           onclick="setActiveNav(event, this)">
            <i class="bi bi-arrow-left-right"></i> Transfer Assets
        </a>
    </div>
    @endif
@endif
    
    {{-- 5. SuperAdmin Links (Role 2 only) --}}
    @if($userRole == 2)
        <div class="sidebar-divider my-2"></div>
        <div class="nav-item">
            <a href="{{ route('superadmin.access.users') }}" 
               class="nav-link {{ request()->routeIs('superadmin.access.users') ? 'active' : '' }}" 
               data-route="superadmin.access.users"
               onclick="setActiveNav(event, this)">
                <i class="bi bi-person-fill-gear"></i> User Permissions
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('superadmin.hr.index') }}" 
               class="nav-link {{ request()->routeIs('superadmin.hr.*') ? 'active' : '' }}" 
               data-route="superadmin.hr.index"
               onclick="setActiveNav(event, this)">
                <i class="bi bi-briefcase-fill"></i> HR Controls
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('users.control') }}" 
               class="nav-link {{ request()->routeIs('users.control') ? 'active' : '' }}" 
               data-route="users.control"
               onclick="setActiveNav(event, this)">
                <i class="bi bi-person-circle"></i> User Control
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('users.create') }}" 
               class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}" 
               data-route="users.create"
               onclick="setActiveNav(event, this)">
                <i class="bi bi-person-plus-fill me-1"></i> &nbsp;&nbsp;Create New User
            </a>
        </div> 
    @endif
<!--   @if($userRole == 2 || $userRole == 3)-->
<!--    <div class="nav-item">-->
<!--        <a href="{{ route('assets.transfer') }}" -->
<!--           class="nav-link {{ request()->routeIs('assets.transfer') ? 'active' : '' }}" -->
<!--           data-route="assets.transfer"-->
<!--           onclick="setActiveNav(event, this)">-->
<!--            <i class="bi bi-arrow-left-right"></i> Transfer Assets-->
<!--        </a>-->
<!--    </div>-->
<!--@endif-->
    {{-- 6. Logout Button (Shared) --}}
    <div class="nav-footer">
        <a href="#" class="logout-btn" 
            onclick="event.preventDefault(); 
                     document.getElementById('logout-form').submit();
                     closeMobileMenu();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
    
</nav>
        </div>

        <div class="main">
            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
<!--{{-- For SuperAdmin --}}-->
<!--@if(auth()->user()->role === 2)-->
<!--    <li class="nav-item">-->
<!--        <a class="nav-link" href="{{ route('assets.transfer') }}">-->
<!--            <i class="bi bi-arrow-left-right"></i> Transfer Assets-->
<!--        </a>-->
<!--    </li>-->
<!--@endif-->

<!--{{-- For Team Leader --}}-->
<!--@if(auth()->user()->role === 3)-->
<!--    <li class="nav-item">-->
<!--        <a class="nav-link" href="{{ route('assets.transfer') }}">-->
<!--            <i class="bi bi-arrow-left-right"></i> Transfer Assets-->
<!--        </a>-->
<!--    </li>-->
<!--@endif-->

<div id="install-app-working">
    <img src="{{ asset('assets/img/dloud2.png') }}" alt="Loud CRM">
    <h5>Download Loud CRM</h5>
    <p>Install our app for better experience</p>
    <button id="install-now-btn">Install</button>
    <button id="dismiss-btn">Later</button>
</div>

<!--<div id="permanent-install-btn">-->
<!--    <button onclick="forceInstall()">-->
<!--        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">-->
<!--            <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>-->
<!--            <path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z"/>-->
<!--        </svg>-->
<!--        Install App-->
<!--    </button>-->
<!--</div>-->

<script>
function toggleMobileMenu() {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.getElementById('mobileOverlay');
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
    document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
}

function closeMobileMenu() {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.getElementById('mobileOverlay');
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
}

function toggleDropdown() {
    document.getElementById('userDropdown').classList.toggle('show');
}

function toggleNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function(event) {
    const userDropdown = document.querySelector('.user-dropdown');
    if (userDropdown && !userDropdown.contains(event.target)) {
        document.getElementById('userDropdown').classList.remove('show');
    }

    const notifWrapper = document.querySelector('.notification-wrapper');
    if (notifWrapper && !notifWrapper.contains(event.target)) {
        document.getElementById('notificationDropdown').style.display = 'none';
    }
});

function setDarkMode(isDark) {
    const body = document.body;
    const toggle = document.getElementById('themeToggle');
    const icon = toggle.querySelector('i');

    if (isDark) {
        body.classList.add('dark-mode');
        icon.classList.remove('bi-moon-fill');
        icon.classList.add('bi-sun-fill');
    } else {
        body.classList.remove('dark-mode');
        icon.classList.remove('bi-sun-fill');
        icon.classList.add('bi-moon-fill');
    }
}

function toggleDarkMode() {
    const isDark = !document.body.classList.contains('dark-mode');
    setDarkMode(isDark);
    localStorage.setItem('darkMode', isDark ? 'enabled' : 'disabled');
}

function toggleChat() {
    const chatBox = document.getElementById('chatBox');
    if (chatBox) {
        chatBox.style.display = chatBox.style.display === 'none' ? 'block' : 'none';
    }
}

window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        closeMobileMenu();
    }
});

document.addEventListener('touchstart', function() {}, true);

document.addEventListener('DOMContentLoaded', function() {
    const savedMode = localStorage.getItem('darkMode');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const initialDark = savedMode === 'enabled' || (savedMode === null && prefersDark);
    setDarkMode(initialDark);

    const todayFollowUps = @json($todayFollowUps ?? []);
    if (todayFollowUps.length > 0) {
        const list = document.getElementById('followUpList');
        if (list) {
            list.innerHTML = '';
            todayFollowUps.forEach(followUp => {
                const listItem = document.createElement('li');
                listItem.className = 'list-group-item';
                listItem.innerHTML = `
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">${followUp.status}</h6>
                        <small class="text-muted">${new Date(followUp.follow_up_date).toLocaleDateString()}</small>
                    </div>
                    <p class="mb-1">${followUp.remarks}</p>
                    <small class="text-muted">Contact: ${followUp.contact ? followUp.contact.name : 'N/A'}</small>
                `;
                list.appendChild(listItem);
            });
            const myModal = new bootstrap.Modal(document.getElementById('followUpAlertModal'));
            myModal.show();
        }
    }
});

// Add this script to replace the existing install prompt logic

let deferredPrompt = null;

// Check if we should show the install prompt
function shouldShowInstallPrompt() {
    const lastShown = localStorage.getItem('installPromptLastShown');
    const currentPage = window.location.pathname;
    
    // Check if we're on dashboard or login page
    const isDashboard = currentPage.includes('dashboard');
    const isLogin = currentPage.includes('login');
    
    if (!isDashboard && !isLogin) {
        return false;
    }
    
    // If never shown, allow it
    if (!lastShown) {
        return true;
    }
    
    // Parse the last shown data
    const lastShownData = JSON.parse(lastShown);
    const lastShownDate = new Date(lastShownData.date);
    const lastShownPage = lastShownData.page;
    const now = new Date();
    
    // Show once per session on dashboard
    if (isDashboard && lastShownPage !== 'dashboard') {
        return true;
    }
    
    // Show again after 24 hours
    const hoursSinceLastShown = (now - lastShownDate) / (1000 * 60 * 60);
    if (hoursSinceLastShown >= 24) {
        return true;
    }
    
    return false;
}

// Mark that we've shown the prompt
function markPromptAsShown() {
    const currentPage = window.location.pathname;
    const pageType = currentPage.includes('dashboard') ? 'dashboard' : 'login';
    
    localStorage.setItem('installPromptLastShown', JSON.stringify({
        date: new Date().toISOString(),
        page: pageType
    }));
}

// Handle the beforeinstallprompt event
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    
    // Only show if conditions are met
    if (shouldShowInstallPrompt()) {
        document.getElementById('install-app-working').style.display = 'block';
        markPromptAsShown();
    }
});

// Install button click handler
document.getElementById('install-now-btn')?.addEventListener('click', async function() {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        const result = await deferredPrompt.userChoice;
        if (result.outcome === 'accepted') {
            document.getElementById('install-app-working').style.display = 'none';
            // Clear the tracking since app is now installed
            localStorage.removeItem('installPromptLastShown');
        }
        deferredPrompt = null;
    } else {
        alert('To install:\nChrome: Menu → "Install Loud CRM"\nSafari: Share → "Add to Home Screen"');
    }
});

// Dismiss button click handler
document.getElementById('dismiss-btn')?.addEventListener('click', function() {
    document.getElementById('install-app-working').style.display = 'none';
    markPromptAsShown();
});

// Force install button (the permanent one at bottom right)
function forceInstall() {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((result) => {
            if (result.outcome === 'accepted') {
                document.getElementById('permanent-install-btn').style.display = 'none';
                localStorage.removeItem('installPromptLastShown');
            }
        });
    } else {
        showManualInstallGuide();
    }
}

function showManualInstallGuide() {
    const guide = document.createElement('div');
    guide.style.cssText = `
        position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
        background: var(--bg-card); padding: 32px; border-radius: 16px; 
        box-shadow: var(--shadow-xl); z-index: 10000; 
        max-width: 400px; text-align: center; border: 1px solid var(--border);
    `;
    guide.innerHTML = `
        <img src="/assets/img/dloud2.png" style="width: 64px; height: 64px; margin-bottom: 16px; border-radius: 12px;">
        <h4 style="margin: 0 0 20px 0; color: var(--text-primary);">Install Loud CRM</h4>
        <div style="text-align: left; margin-bottom: 24px; font-size: 14px; color: var(--text-secondary);">
            <p><strong style="color: var(--text-primary);">Chrome/Edge:</strong><br>• Address bar → Install icon<br>• Menu (⋮) → "Install Loud CRM"</p>
            <p><strong style="color: var(--text-primary);">Safari (Mobile):</strong><br>• Share button → "Add to Home Screen"</p>
            <p><strong style="color: var(--text-primary);">Firefox:</strong><br>• Menu → "Install App"</p>
        </div>
        <button onclick="this.parentElement.remove()" 
                style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; border: none; padding: 12px 24px; border-radius: 10px; cursor: pointer; font-weight: 500;">
            Got it
        </button>
    `;
    document.body.appendChild(guide);
}

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register("{{ asset('serviceworker.js') }}")
        .then(reg => console.log('SW registered', reg))
        .catch(err => console.error('SW registration failed', err));
}
</script>
<script>
/**
 * Restricts input to only digits, backspace, delete, arrow keys, and tab.
 */
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;

    // Allow: backspace (8), delete (46), Tab (9), Esc (27)
    // Allow: home (36), end (35), left arrow (37), up arrow (38), right arrow (39), down arrow (40)
    if (charCode === 8 || charCode === 46 || charCode === 9 || charCode === 27 || 
        (charCode >= 35 && charCode <= 40)) {
        return true;
    }

    // Allow: Numeric keypad (96-105)
    // Allow: Numbers (48-57)
    // Allow: + (107 or 187), - (109 or 189), . (110 or 190) - Optional, useful for phone formats.
    // We will restrict to basic digits (0-9) for a strict "only digits" requirement.
    if ((charCode >= 48 && charCode <= 57) || (charCode >= 96 && charCode <= 105)) {
        return true;
    }
    
    // For all other key presses, prevent the default action (typing the character)
    return false;
}
</script>

<script>
// Toggle source input field
function toggleSourceInput(selectElement) {
    const sourceOther = document.getElementById('sourceOther');
    const sourceSelect = document.getElementById('sourceSelect');
    
    if (selectElement.value === 'Other') {
        sourceOther.style.display = 'block';
        sourceOther.required = true;
        sourceSelect.removeAttribute('name');
        sourceOther.setAttribute('name', 'source');
    } else {
        sourceOther.style.display = 'none';
        sourceOther.required = false;
        sourceOther.removeAttribute('name');
        sourceSelect.setAttribute('name', 'source');
    }
}
// ... rest of the existing script content
</script>
<script>
/**
 * Restricts keyboard input to only numeric digits (0-9) and control keys.
 * This is necessary for the phone and alt_phone fields.
 */
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;

    // Allow control keys: backspace (8), tab (9), enter (13), delete (46)
    // Allow arrow keys, Home, End (35-40)
    if (charCode === 8 || charCode === 9 || charCode === 13 || charCode === 46 || 
        (charCode >= 35 && charCode <= 40)) {
        return true;
    }

    // Allow digits 0-9 (48-57) and numpad digits (96-105)
    if ((charCode >= 48 && charCode <= 57) || (charCode >= 96 && charCode <= 105)) {
        return true;
    }
    
    // Prevent all other characters (letters, symbols, etc.)
    return false;
}
</script>
<script>
// Store active nav in session storage
function setActiveNav(event, element) {
    // Remove active class from all nav links
    const allLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    allLinks.forEach(link => link.classList.remove('active'));
    
    // Add active class to clicked element
    element.classList.add('active');
    
    // Store the active route in session storage
    const route = element.getAttribute('data-route');
    if (route) {
        sessionStorage.setItem('activeNavRoute', route);
    }
    
    // Close mobile menu if open
    closeMobileMenu();
    
    // Allow default navigation to proceed
    return true;
}

// Restore active state on page load
document.addEventListener('DOMContentLoaded', function() {
    const activeRoute = sessionStorage.getItem('activeNavRoute');
    if (activeRoute) {
        const activeLink = document.querySelector(`.sidebar-nav .nav-link[data-route="${activeRoute}"]`);
        if (activeLink) {
            // Remove active from all
            document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
                link.classList.remove('active');
            });
            // Add active to the stored one
            activeLink.classList.add('active');
        }
    }
});
</script>
@RegisterServiceWorkerScript
@include('partials.followup_modal')

</body>
</html>


