<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login - SIAP UMKM KLU</title>
    <link rel="icon" type="image/png" href="{{ asset('upload/image/klu-1699326413.png') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --primary-light: #22c55e;
            --accent: #0ea5e9;
            --bg-dark: #0f172a;
            --bg-card: rgba(255, 255, 255, 0.95);
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            overflow: hidden;
            position: relative;
        }

        /* === UMKM Product Background === */
        .bg-products {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }
        .bg-products .product-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-template-rows: repeat(3, 1fr);
            width: 100%;
            height: 100%;
            gap: 4px;
            opacity: 0.25;
            filter: saturate(0.6);
            transform: rotate(-3deg) scale(1.15);
            animation: bgPan 40s ease-in-out infinite alternate;
        }
        .bg-products .product-grid .pg-item {
            overflow: hidden;
            border-radius: 4px;
        }
        .bg-products .product-grid .pg-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 6s ease;
        }
        .bg-products .product-grid .pg-item:hover img {
            transform: scale(1.1);
        }
        @keyframes bgPan {
            0% { transform: rotate(-3deg) scale(1.15) translate(0, 0); }
            100% { transform: rotate(-3deg) scale(1.15) translate(-2%, -1%); }
        }

        /* Dark overlay on top of product background */
        .bg-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            background:
                radial-gradient(ellipse at 30% 40%, rgba(22, 163, 74, 0.25) 0%, transparent 60%),
                radial-gradient(ellipse at 70% 60%, rgba(14, 165, 233, 0.15) 0%, transparent 50%),
                linear-gradient(135deg, rgba(15, 23, 42, 0.82) 0%, rgba(15, 23, 42, 0.65) 50%, rgba(22, 163, 74, 0.3) 100%);
        }

        /* === Animated Background === */
        .bg-orbs {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 3;
        }
        .bg-orbs .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: floatOrb 20s ease-in-out infinite;
        }
        .bg-orbs .orb:nth-child(1) {
            width: 600px; height: 600px;
            background: radial-gradient(circle, #22c55e, transparent);
            top: -10%; left: -10%;
            animation-delay: 0s;
            animation-duration: 18s;
        }
        .bg-orbs .orb:nth-child(2) {
            width: 500px; height: 500px;
            background: radial-gradient(circle, #0ea5e9, transparent);
            bottom: -15%; right: -10%;
            animation-delay: -5s;
            animation-duration: 22s;
        }
        .bg-orbs .orb:nth-child(3) {
            width: 350px; height: 350px;
            background: radial-gradient(circle, #a78bfa, transparent);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
            animation-duration: 25s;
        }
        .bg-orbs .orb:nth-child(4) {
            width: 250px; height: 250px;
            background: radial-gradient(circle, #fbbf24, transparent);
            top: 20%; right: 20%;
            animation-delay: -3s;
            animation-duration: 20s;
            opacity: 0.25;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(60px, -40px) scale(1.1); }
            50% { transform: translate(-30px, 50px) scale(0.95); }
            75% { transform: translate(40px, 20px) scale(1.05); }
        }

        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 2;
            pointer-events: none;
        }

        /* === Main Container === */
        .login-wrapper {
            position: relative;
            z-index: 20;
            width: 100%;
            max-width: 1060px;
            margin: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 0 0 1px rgba(255,255,255,0.1),
                0 25px 50px -12px rgba(0,0,0,0.5),
                0 0 100px rgba(34,197,94,0.15);
            animation: cardEntry 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(30px) scale(0.97);
            min-height: 600px;
        }

        @keyframes cardEntry {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* === Left Panel (Branding) === */
        .brand-panel {
            position: relative;
            background: #0a2e1a;
            display: flex;
            flex-direction: column;
            padding: 40px;
            overflow: hidden;
            overflow-y: auto;
        }

        /* Product images collage background */
        .brand-panel .brand-bg-products {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }
        .brand-panel .brand-bg-products .brand-product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(6, 1fr);
            width: 120%;
            height: 120%;
            gap: 3px;
            transform: rotate(-5deg) translate(-8%, -8%);
            animation: brandBgPan 50s ease-in-out infinite alternate;
        }
        .brand-panel .brand-bg-products .brand-product-grid .bpg-item {
            overflow: hidden;
            border-radius: 2px;
        }
        .brand-panel .brand-bg-products .brand-product-grid .bpg-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        @keyframes brandBgPan {
            0% { transform: rotate(-5deg) translate(-8%, -8%); }
            100% { transform: rotate(-5deg) translate(-4%, -4%); }
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(34,197,94,0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(14,165,233,0.15) 0%, transparent 50%),
                linear-gradient(180deg, rgba(10, 46, 26, 0.85) 0%, rgba(10, 46, 26, 0.7) 40%, rgba(10, 46, 26, 0.9) 100%);
            z-index: 1;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 1;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            animation: logoFloat 3s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .brand-logo img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .brand-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,0.6);
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 500;
        }

        .brand-hero {
            position: relative;
            z-index: 2;
            margin-top: 20px;
        }

        .brand-hero h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 36px;
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 16px;
        }

        .brand-hero h2 span {
            background: linear-gradient(135deg, #86efac, #67e8f9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-hero p {
            font-size: 15px;
            line-height: 1.7;
            color: rgba(255,255,255,0.7);
            max-width: 380px;
        }

        /* Decorative floating shapes */
        .floating-shapes {
            position: absolute;
            z-index: 1;
            inset: 0;
            pointer-events: none;
        }
        .floating-shapes .shape {
            position: absolute;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: shapeFloat 15s ease-in-out infinite;
        }
        .floating-shapes .shape:nth-child(1) {
            width: 120px; height: 120px;
            top: 15%; right: -20px;
            animation-delay: 0s;
        }
        .floating-shapes .shape:nth-child(2) {
            width: 80px; height: 80px;
            top: 55%; right: 30%;
            border-radius: 16px;
            transform: rotate(45deg);
            animation-delay: -5s;
        }
        .floating-shapes .shape:nth-child(3) {
            width: 60px; height: 60px;
            bottom: 25%; right: 15%;
            animation-delay: -10s;
            border-color: rgba(34,197,94,0.3);
        }

        @keyframes shapeFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); opacity: 0.5; }
            33% { transform: translate(10px, -15px) rotate(5deg); opacity: 0.8; }
            66% { transform: translate(-5px, 10px) rotate(-3deg); opacity: 0.4; }
        }

        .brand-footer {
            position: relative;
            z-index: 2;
            margin-top: auto;
            padding-top: 20px;
        }

        .brand-footer p {
            font-size: 12px;
            color: rgba(255,255,255,0.75);
            letter-spacing: 0.5px;
        }

        /* === Right Panel (Form) === */
        .form-panel {
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 44px;
            position: relative;
        }

        .form-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #16a34a, #0ea5e9, #a78bfa);
        }

        .mobile-header {
            display: none;
        }

        .form-header {
            margin-bottom: 36px;
            animation: fadeInUp 0.6s 0.2s both;
        }

        .form-header h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Error alert */
        .error-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 24px;
            animation: shakeX 0.5s ease-out;
        }
        .error-alert ul {
            list-style: none;
            padding: 0;
        }
        .error-alert li {
            font-size: 13px;
            color: #dc2626;
            padding: 2px 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .error-alert li::before {
            content: '•';
            color: #dc2626;
            font-weight: bold;
        }

        @keyframes shakeX {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(4px); }
        }

        /* Form */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .input-group {
            animation: fadeInUp 0.6s calc(var(--i, 0) * 0.1s + 0.3s) both;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
            letter-spacing: 0.01em;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: #94a3b8;
            transition: color 0.3s;
            pointer-events: none;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 14px 14px 46px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            background: #f8fafc;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
        }

        .input-wrapper input::placeholder {
            color: #cbd5e1;
        }

        .input-wrapper input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        }

        .input-wrapper .toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .input-wrapper .toggle-btn:hover {
            background: #f1f5f9;
        }

        .input-wrapper .toggle-btn .material-symbols-outlined {
            font-size: 20px;
            color: #94a3b8;
            transition: color 0.2s;
        }

        .input-wrapper .toggle-btn:hover .material-symbols-outlined {
            color: var(--text-main);
        }

        /* Options row */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: fadeInUp 0.6s 0.6s both;
        }

        .remember-check {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            border: 2px solid #cbd5e1;
            cursor: pointer;
            accent-color: var(--primary);
            transition: all 0.2s;
        }

        .remember-check input[type="checkbox"]:checked {
            background: var(--primary);
            border-color: var(--primary);
        }

        .remember-check span {
            font-size: 13px;
            color: var(--text-muted);
        }

        .forgot-link {
            font-size: 13px;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.2s;
            padding: 4px 0;
            position: relative;
        }

        .forgot-link::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 1px;
        }

        .forgot-link:hover::after {
            width: 100%;
        }

        .forgot-link:hover {
            color: var(--primary-dark);
        }

        /* Submit button */
        .submit-wrapper {
            margin-top: 8px;
            animation: fadeInUp 0.6s 0.7s both;
        }

        .submit-btn {
            width: 100%;
            padding: 15px 24px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(22, 163, 74, 0.5);
        }

        .submit-btn:hover::before {
            opacity: 1;
        }

        .submit-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px -2px rgba(22, 163, 74, 0.4);
        }

        .submit-btn .material-symbols-outlined {
            font-size: 20px;
            transition: transform 0.3s;
        }

        .submit-btn:hover .material-symbols-outlined {
            transform: translateX(4px);
        }

        /* Footer CTA */
        .form-footer {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            animation: fadeInUp 0.6s 0.8s both;
        }

        .form-footer p {
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .form-footer .material-symbols-outlined {
            font-size: 18px;
            color: #22c55e;
        }

        /* === Mobile Product Strip === */
        .mobile-products {
            display: none;
            overflow-x: auto;
            gap: 10px;
            padding: 4px 0 16px;
            margin-bottom: 20px;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .mobile-products::-webkit-scrollbar {
            display: none;
        }

        .mobile-product-item {
            flex: 0 0 72px;
            scroll-snap-align: start;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .mobile-product-item .mp-img {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid #e2e8f0;
            transition: all 0.3s;
        }

        .mobile-product-item .mp-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mobile-product-item:active .mp-img {
            border-color: var(--primary);
            transform: scale(0.95);
        }

        .mobile-product-item .mp-name {
            font-size: 10px;
            font-weight: 500;
            color: var(--text-muted);
            text-align: center;
            white-space: nowrap;
        }

        /* === Responsive === */
        @media (max-width: 768px) {
            body {
                align-items: stretch;
                padding: 0;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                border-radius: 0;
                max-width: 100%;
                margin: 0;
                min-height: 100vh;
            }

            .brand-panel {
                display: none;
            }

            .mobile-header {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 32px;
            }

            .mobile-logo {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                background: linear-gradient(135deg, #16a34a, #15803d);
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
            }

            .mobile-logo img {
                width: 26px;
                height: 26px;
                object-fit: contain;
            }

            .mobile-header .mobile-text h1 {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 17px;
                font-weight: 800;
                color: var(--text-main);
            }

            .mobile-header .mobile-text p {
                font-size: 11px;
                color: var(--text-muted);
                letter-spacing: 1px;
                text-transform: uppercase;
            }

            .form-panel {
                padding: 32px 24px;
                justify-content: flex-start;
                padding-top: 48px;
            }

            .mobile-products {
                display: flex !important;
            }
        }

        /* === Loading state === */
        .submit-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .submit-btn.loading .btn-text {
            opacity: 0;
        }

        .submit-btn.loading::after {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>

<body>
    <!-- UMKM Product Background -->
    <div class="bg-products">
        <div class="product-grid">
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=600&h=400&fit=crop" alt="Tenun" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=600&h=400&fit=crop" alt="Keripik" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc?w=600&h=400&fit=crop" alt="Pertanian" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=600&h=400&fit=crop" alt="Anyaman" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1610450949065-1f2841536c88?w=600&h=400&fit=crop" alt="Kopi" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=400&fit=crop" alt="Kuliner" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1555507036-ab1f4038024a?w=600&h=400&fit=crop" alt="Kerajinan Tangan" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1587049352851-8d4e89133924?w=600&h=400&fit=crop" alt="Madu" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1611143669185-af224c5e3252?w=600&h=400&fit=crop" alt="Garam" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=600&h=400&fit=crop" alt="Pasar Tradisional" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=600&h=400&fit=crop" alt="Batik" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=600&h=400&fit=crop" alt="Furnitur" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=600&h=400&fit=crop" alt="Olahan Kelapa" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=600&h=400&fit=crop" alt="Kain" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=600&h=400&fit=crop" alt="Rotan" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600&h=400&fit=crop" alt="Olahan Pangan" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1610450949065-1f2841536c88?w=600&h=400&fit=crop" alt="Kopi Lokal" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1587049352851-8d4e89133924?w=600&h=400&fit=crop" alt="Hasil Hutan" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc?w=600&h=400&fit=crop" alt="Sayuran" /></div>
            <div class="pg-item"><img src="https://images.unsplash.com/photo-1555507036-ab1f4038024a?w=600&h=400&fit=crop" alt="Bambu" /></div>
        </div>
    </div>

    <!-- Dark Overlay -->
    <div class="bg-overlay"></div>

    <!-- Decorative Grid -->
    <div class="bg-grid"></div>
    <div class="bg-orbs">
        <div class="orb"></div>
        <div class="orb"></div>
        <div class="orb"></div>
        <div class="orb"></div>
    </div>

    <!-- Main Card -->
    <div class="login-wrapper">
        <!-- Left: Brand Panel -->
        <div class="brand-panel">
            <!-- UMKM Product Images Background -->
            <div class="brand-bg-products">
                <div class="brand-product-grid">
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1610450949065-1f2841536c88?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1555507036-ab1f4038024a?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1587049352851-8d4e89133924?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1611143669185-af224c5e3252?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1610450949065-1f2841536c88?w=300&h=300&fit=crop" alt="" /></div>
                    <div class="bpg-item"><img src="https://images.unsplash.com/photo-1555507036-ab1f4038024a?w=300&h=300&fit=crop" alt="" /></div>
                </div>
            </div>

            <div class="floating-shapes">
                <div class="shape"></div>
                <div class="shape"></div>
                <div class="shape"></div>
            </div>

            <div class="brand-content">
                <div class="brand-logo">
                    <img src="{{ asset('upload/image/klu-1699326413.png') }}" alt="Logo KLU" />
                </div>
                <div class="brand-title">DISKOPERINDAG</div>
                <div class="brand-subtitle">Kabupaten Lombok Utara</div>
            </div>

            <div class="brand-hero">
                <h2>Sistem Informasi<br /><span>UMKM Siap</span></h2>
                <p>Platform terpadu untuk pemberdayaan, pengelolaan data, dan promosi Usaha Mikro Kecil dan Menengah di wilayah Kabupaten Lombok Utara.</p>
            </div>

            <div class="brand-footer">
                <p>&copy; DISKOPERINDAG Lombok Utara {{ date('Y') }}</p>
            </div>
        </div>

        <!-- Right: Form Panel -->
        <div class="form-panel">
            <!-- Mobile Header -->
            <div class="mobile-header">
                <div class="mobile-logo">
                    <img src="{{ asset('upload/image/klu-1699326413.png') }}" alt="Logo" />
                </div>
                <div class="mobile-text">
                    <h1>SIAP UMKM KLU</h1>
                    <p>DISKOPERINDAG</p>
                </div>
            </div>

            <!-- Mobile Product Strip -->
            <div class="mobile-products">
                <div class="mobile-product-item">
                    <div class="mp-img"><img src="https://images.unsplash.com/photo-1558618666-fcd25c85f82e?w=150&h=150&fit=crop" alt="Tenun" /></div>
                    <span class="mp-name">Tenun</span>
                </div>
                <div class="mobile-product-item">
                    <div class="mp-img"><img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=150&h=150&fit=crop" alt="Keripik" /></div>
                    <span class="mp-name">Keripik</span>
                </div>
                <div class="mobile-product-item">
                    <div class="mp-img"><img src="https://images.unsplash.com/photo-1606787366850-de6330128bfc?w=150&h=150&fit=crop" alt="Pertanian" /></div>
                    <span class="mp-name">Pertanian</span>
                </div>
                <div class="mobile-product-item">
                    <div class="mp-img"><img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=150&h=150&fit=crop" alt="Anyaman" /></div>
                    <span class="mp-name">Anyaman</span>
                </div>
                <div class="mobile-product-item">
                    <div class="mp-img"><img src="https://images.unsplash.com/photo-1610450949065-1f2841536c88?w=150&h=150&fit=crop" alt="Kopi" /></div>
                    <span class="mp-name">Kopi</span>
                </div>
            </div>

            <div class="form-header">
                <h2>Selamat Datang 👋</h2>
                <p>Silakan masuk ke akun Anda untuk melanjutkan.</p>
            </div>

            @if ($errors->any())
                <div class="error-alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="login-form" method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <!-- Username -->
                <div class="input-group" style="--i: 1;">
                    <label for="username">Username atau Email</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined icon">person</span>
                        <input
                            id="username"
                            name="username"
                            type="text"
                            placeholder="Masukkan username atau email"
                            value="{{ old('username') }}"
                            required
                            autofocus
                        />
                    </div>
                </div>

                <!-- Password -->
                <div class="input-group" style="--i: 2;">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="material-symbols-outlined icon">lock</span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan password"
                            required
                        />
                        <button type="button" class="toggle-btn" id="togglePassword" aria-label="Toggle password visibility">
                            <span class="material-symbols-outlined" id="toggleIcon">visibility_off</span>
                        </button>
                    </div>
                </div>

                <!-- Remember & Forgot -->
                <div class="form-options">
                    <label class="remember-check">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} />
                        <span>Ingat Saya</span>
                    </label>
                    <a href="{{ route('web.login.lupa') }}" class="forgot-link">Lupa Password?</a>
                </div>

                <!-- Submit -->
                <div class="submit-wrapper">
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span class="btn-text">Masuk</span>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <div class="form-footer">
                <p>
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">verified</span>
                    Dukung Produk Lokal Lombok Utara
                </p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleIcon.textContent = isPassword ? 'visibility' : 'visibility_off';
        });

        // Form submit loading state
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', () => {
            submitBtn.classList.add('loading');
        });

        // Input focus animation — lift the icon
        document.querySelectorAll('.input-wrapper input').forEach(input => {
            input.addEventListener('focus', () => {
                input.closest('.input-wrapper').querySelector('.icon').style.color = '#16a34a';
            });
            input.addEventListener('blur', () => {
                input.closest('.input-wrapper').querySelector('.icon').style.color = '#94a3b8';
            });
        });
    </script>
</body>

</html>