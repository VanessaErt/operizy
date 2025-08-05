<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planos - Operizy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
    
    <style>
        :root {
            --primary-color: #ff6b35;
            --primary-hover: #e55a2e;
            --purple-color: #8b5cf6;
            --purple-hover: #7c3aed;
            --dark-color: #1a1a1a;
            --light-gray: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            background: #000;
            min-height: 100vh;
            color: white;
        }

        .planos-section {
            padding-top: 90px;
            min-height: calc(100vh - 90px);
            position: relative;
            background: linear-gradient(180deg, #000000 0%, #1a1a1a 100%);
        }

        .hero-planos {
            position: relative;
            padding: 6rem 0 3rem;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .hero-planos::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(255, 107, 53, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.15) 0%, transparent 40%);
            pointer-events: none;
        }

        .hero-planos::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
            pointer-events: none;
        }

        .planos-title-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .planos-subtitle {
            font-size: 1.1rem;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            opacity: 0.9;
            position: relative;
            display: inline-block;
        }

        .planos-subtitle::before,
        .planos-subtitle::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30px;
            height: 1px;
            background: var(--primary-color);
            opacity: 0.5;
        }

        .planos-subtitle::before {
            right: calc(100% + 15px);
        }

        .planos-subtitle::after {
            left: calc(100% + 15px);
        }

        .planos-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #fff 0%, rgba(255, 255, 255, 0.7) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
            position: relative;
        }

        .planos-description {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 700px;
            margin: 0 auto 3rem;
            line-height: 1.8;
        }

        .planos-options {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            max-width: 400px;
            margin: 0 auto 3rem;
            position: relative;
            padding: 0;
            background: transparent;
            border: none;
            width: fit-content;
        }

        .planos-options::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background-color: rgba(255, 255, 255, 0.1);
            width: 100%;
        }

        .plano-option {
            padding: 1rem 0;
            font-size: 1.3rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            color: rgba(255, 255, 255, 0.6);
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            z-index: 1;
            min-width: 100px;
            text-align: center;
        }

        .plano-option.active {
            color: var(--primary-color);
            background: transparent;
            box-shadow: none;
            border-bottom: 2px solid var(--primary-color);
        }

        .plano-option:not(.active):hover {
            color: white;
            background: transparent;
        }

        .plano-option-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 1rem;
            margin-left: 0.5rem;
            color: var(--primary-color);
            font-weight: 600;
            box-shadow: none;
        }

        .planos-banner-wrapper {
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
            background: linear-gradient(90deg, var(--primary-color), var(--purple-color));
            padding: 0.8rem 0;
            margin-bottom: 3rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .planos-banner {
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .planos-banner-content {
            display: inline-flex;
            white-space: nowrap;
            animation: scrollText 60s linear infinite;
            padding: 0;
        }

        .banner-text {
            display: inline-flex;
            align-items: center;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            padding: 0 2rem;
            letter-spacing: 1px;
        }

        .banner-text i {
            margin-left: 0.5rem;
            animation: bounceArrow 1s infinite;
        }

        @keyframes scrollText {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes bounceArrow {
            0%, 100% {
                transform: translateX(0);
            }
            50% {
                transform: translateX(5px);
            }
        }

        /* Decorative elements */
        .gradient-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            margin: 3rem 0;
        }

        .section-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.1) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Container breaks */
        .container-break {
            position: relative;
            margin: 3rem 0;
            padding: 3rem 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.05) 0%, transparent 100%);
        }

        .container-break::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }


        .planos-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin: 0 auto;
            padding: 0 3rem;
        }

        .plano-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 1.5rem;
            position: relative;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            backdrop-filter: blur(10px);
            color: white;
            min-width: 320px;
            min-height: 800px;
            padding-bottom: 60px;
        }

        .plano-card.destaque {
            border: 2px solid var(--primary-color);
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.1);
            background: rgba(255, 255, 255, 0.05);
        }

        .plano-card.destaque::before {
            content: 'Mais escolhido';
            position: absolute;
            top: -1rem;
            right: 1rem;
            background: var(--primary-color);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 1rem;
            font-weight: 600;
        }

        .plano-nome {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.75rem;
        }

        .plano-preco-antigo {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: line-through;
            margin-bottom: 0.3rem;
        }

        .plano-preco {
            display: flex;
            align-items: baseline;
            gap: 0.3rem;
            margin-bottom: 1rem;
        }

        .plano-preco .moeda {
            font-size: 1rem;
            font-weight: 600;
            color: white;
        }

        .plano-preco .valor {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            line-height: 1;
        }

        .plano-preco .periodo {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .plano-btn {
            display: inline-block;
            width: 100%;
            padding: 0.8rem;
            border-radius: 25px;
            text-align: center;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            margin-bottom: 1.5rem;
            background: var(--primary-color);
            color: white;
            border: none;
            cursor: pointer;
            box-shadow: 0 0 0 rgba(255, 107, 53, 0);
        }

        .plano-btn:hover {
            background: var(--primary-hover);
            color: white;
            transform: none;
            box-shadow: 0 0 15px rgba(255, 107, 53, 0.3);
        }

        .plano-features {
            list-style: none;
            padding: 0;
            margin: 0;
            flex-grow: 1;
        }

        .plano-features ol,
        .plano-features ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .plano-features li {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            margin-bottom: 0.75rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            line-height: 1.3;
        }

        .plano-features li i {
            color: var(--primary-color);
            font-size: 1rem;
            margin-top: 0.2rem;
            flex-shrink: 0;
        }

        .plano-features li .feature-content {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            flex: 1;
            align-items: baseline;
        }

        .plano-features li .feature-text {
            flex: 1 1 auto;
            min-width: 0;
        }

        .saiba-mais {
            color: #3d5afc;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            white-space: nowrap;
            font-size: 0.9rem;
        }

        .saiba-mais:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .saiba-mais {
                margin-left: 0; /* Remove a margem em telas menores */
            }
        }

        .plano-features-group {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
        }

        .plano-features-group:last-child {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 0;
        }

        .plano-features-title {
            display: flex;
            align-items: flex-start;
            gap: 0.8rem;
            color: white;
            font-weight: 600;
            margin-bottom: 0.75rem;
            margin-top: 1.5rem;
            font-size: 1rem;
            line-height: 1.4;
        }

        .plano-features-title i {
            color: var(--primary-color);
            margin-top: 0.2rem;
            font-size: 1.2rem;
        }

        .plano-features-title span {
            display: inline-flex;
            align-items: center;
        }

        .plano-features li.destaque-mais {
            font-size: 1.1rem;
            font-weight: 700;
            color: white;
            margin-top: 0.75rem;
        }

        .plano-features li.destaque-mais i {
            font-size: 1.3rem;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .hero-planos {
                padding: 4rem 0 2rem;
            }

            .planos-title {
                font-size: 2.5rem;
            }

            .planos-subtitle {
                font-size: 1rem;
            }

            .planos-description {
                font-size: 1.1rem;
                padding: 0 1rem;
            }

            .container-break {
                margin: 2rem 0;
                padding: 2rem 0;
            }

            .planos-options {
                flex-direction: row;
                width: 100%;
                max-width: 300px;
                gap: 1.5rem;
                margin-bottom: 2rem;
            }

            .plano-option {
                flex: 1;
                text-align: center;
                padding: 0.8rem 0;
                font-size: 1.2rem;
            }

            .plano-option-badge {
                font-size: 0.9rem;
            }

            .plano-card {
                padding: 1.5rem;
            }
        }

        .ver-mais-btn {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #3d5afc;
            color: white;
            padding: 10px 50px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .ver-mais-btn:hover {
            color: white;
            background-color: #2a3eb1;
            transform: translateX(-50%) scale(1.05);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 1000;
        }

        .modal-content {
            position: relative;
            width: 80%;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }

        .close-modal {
            position: absolute;
            right: 10px;
            top: 10px;
            color: white;
            font-size: 30px;
            cursor: pointer;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        /* Estilos para o container de comparação */
        .compare-section {
            padding: 8rem 0;
            background: #0F172A;
            position: relative;
            overflow: hidden;
            margin-top: -4rem;
        }

        .compare-section::before {
            content: '';
            position: absolute;
            width: 120%;
            height: 120%;
            top: -10%;
            left: -10%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(255, 107, 53, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.15) 0%, transparent 40%);
            filter: blur(60px);
            animation: gradientMove 20s ease-in-out infinite alternate;
        }

        @keyframes gradientMove {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }
            100% {
                transform: translate(2%, 2%) rotate(5deg);
            }
        }

        .compare-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
        }

        .compare-section-title {
    font-size: 3.8rem;
    font-weight: 800;
    text-align: center;
    margin-bottom: 1.5rem;
    color: white;
    font-family: 'Poppins', sans-serif;
}

        .compare-section-title span {
            background: linear-gradient(135deg, #ff6b35 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .compare-section-description {
    text-align: center;
    color: rgba(255,255,255,0.75);
    font-size: 1.2rem;
    max-width: 720px;
    margin: 0 auto 3rem;
    font-family: 'Inter', sans-serif;
}

        .compare-wrapper {
    display: flex;
    flex-direction: row;
    background: linear-gradient(145deg, #1E1B2E, #111827);
    border-radius: 32px;
    padding: 3rem;
    gap: 3rem;
    box-shadow: 0 0 0 1px rgba(255,255,255,0.04), 0 16px 40px rgba(0,0,0,0.4);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border: 1px solid rgba(255,255,255,0.05);
}

        .compare-menu {
            width: 300px;
            flex-shrink: 0;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            padding-right: 2rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .compare-menu-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    font-weight: 500;
    color: rgba(255,255,255,0.6);
    background: rgba(255,255,255,0.02);
    border-radius: 16px;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
}

        .compare-menu-item::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 16px;
            padding: 2px;
            background: linear-gradient(135deg, transparent, transparent);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            transition: all 0.4s ease;
        }

        .compare-menu-item:hover,
.compare-menu-item.active {
    background: linear-gradient(135deg, #ff6b35 0%, #8b5cf6 100%);
    color: #fff;
    transform: scale(1.03);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
}

        .compare-menu-item.active::before {
            background: linear-gradient(135deg, #ff6b35, #8b5cf6);
        }

        .compare-menu-item i {
    font-size: 1.3rem;
    opacity: 0.8;
    transition: transform 0.3s;
}

.compare-menu-item:hover i {
    transform: scale(1.2);
}

        .compare-content {
            flex: 1;
            min-width: 0;
        }

        .compare-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .compare-table th {
    background: rgba(255,255,255,0.03);
    color: #fff;
    font-weight: 600;
    font-size: 1.15rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding: 1rem 1.2rem;
}

        .compare-table th:first-child {
            text-align: left;
            padding-left: 0;
        }

        .compare-table td {
    color: rgba(255,255,255,0.9);
    font-size: 1rem;
    padding: 1rem 1.2rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    transition: background 0.3s;
}

.compare-table tr:hover td {
    background: rgba(255,255,255,0.025);
}

        .compare-table td:first-child {
            font-weight: 500;
            color: white;
            text-align: left;
            padding-left: 0;
        }

        .compare-check {
    color: #22C55E;
    font-size: 1.3rem;
}

.compare-x {
    color: #FF6B6B;
    font-size: 1.3rem;
}

        .price {
    font-size: 1.2rem;
    background: linear-gradient(135deg, #ff6b35, #8b5cf6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 600;
}

        .price small {
            font-size: 1rem;
            opacity: 0.8;
            font-weight: normal;
        }

        .compare-table-container {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .compare-table-container.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1200px) {
            .compare-container {
                padding: 0 2rem;
            }

            .compare-section-title {
                font-size: 3.5rem;
            }
        }

        @media (max-width: 991px) {
            .compare-wrapper {
                flex-direction: column;
                padding: 2rem;
            }

            .compare-menu {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                padding: 0 0 2rem 0;
                flex-direction: row;
                flex-wrap: wrap;
            }

            .compare-menu-item {
                flex: 1;
                min-width: calc(33.333% - 1rem);
                padding: 1rem;
                justify-content: center;
                text-align: center;
            }

            .compare-menu-item i {
                display: none;
            }

            .compare-section-title {
                font-size: 3rem;
            }
        }

        @media (max-width: 768px) {
            .compare-section {
                padding: 6rem 0;
            }

            .compare-section-title {
                font-size: 2.5rem;
            }

            .compare-menu-item {
                min-width: calc(50% - 0.75rem);
            }

            .compare-table th,
            .compare-table td {
                padding: 1.25rem 1rem;
                font-size: 1rem;
            }

            .price {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 480px) {
            .compare-wrapper {
                padding: 1.5rem;
                border-radius: 20px;
            }

            .compare-menu-item {
                min-width: 100%;
            }

            .compare-section-title {
                font-size: 2rem;
            }

            .compare-table td:first-child {
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <x-landing-page.header />

    <!-- Main Content -->
    <main class="planos-section">
        <div class="section-overlay"></div>
        
        <div class="hero-planos">
            <div class="planos-title-container">
                <h2 class="planos-subtitle">Planos Operizy</h2>
                <h1 class="planos-title">Escolha o plano ideal para seu e-commerce</h1>
                <p class="planos-description">Transforme sua ideia em realidade com nossa plataforma completa. Escolha o plano que melhor se adapta ao seu negócio e comece a vender online hoje mesmo.</p>
            </div>
        </div>

        <div class="planos-banner-wrapper">
            <div class="planos-banner">
                <div class="planos-banner-content">
                    <div class="banner-text">
                        APROVEITE A AVALIAÇÃO GRATUITA DA OPERIZY
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="banner-text">
                        APROVEITE A AVALIAÇÃO GRATUITA DA OPERIZY
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="banner-text">
                        APROVEITE A AVALIAÇÃO GRATUITA DA OPERIZY
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="banner-text">
                        APROVEITE A AVALIAÇÃO GRATUITA DA OPERIZY
                        <i class="fas fa-arrow-right"></i>
                    </div>
                    <div class="banner-text">
                        APROVEITE A AVALIAÇÃO GRATUITA DA OPERIZY
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="planos-container">
            <div class="container-break">
                <div class="planos-options">
                    <div class="plano-option active" data-plano="mensal">Mensal</div>
                    <div class="plano-option" data-plano="anual">
                        Anual
                        <span class="plano-option-badge">25% OFF</span>
                    </div>
                </div>

                <div class="planos-grid">

                    <!-- Card Todos os planos -->
                    <div class="plano-card">
                        <h3 class="plano-nome">Todos os planos contam com:</h3>

                        <div class="plano-features">
                            <div class="plano-features-group">
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Produtos, visitas e usuários ilimitados;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        0% de tarifas ou comissões sob vendas;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Acesso aos principais Marketplaces;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Acesso ao Dropshipping nacional - By Operizy;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Acesso ao Print on demand - By Operizy;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Recursos extras com:
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    PDV:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Pedido direto com link de pagamento;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Recuperação de carrinho abandonado;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Automações de whatsapp e e-mails transacionais;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Checkout transparente;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Personalização de produtos;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Guia de tamanhos;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Notas em (notificações);
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Tags e Selos customizados;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Captura de e-mail (Pop-up);
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        App iOS e Android para gestão da loja;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        PWA da loja;
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos promocionais como:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Desconto progressivo;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Leve mais e pague menos;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Brinde no carrinho;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Upsell;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Order bump;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Cross-sell;
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Compre junto;
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group" style="border-bottom: none; margin-bottom: 0;">
                                <ul>
                                    <li class="destaque-mais">
                                        <i class="fas fa-check"></i>
                                        E muito mais!
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <a href="#" class="ver-mais-btn" onclick="openModal('video-todos-planos')">Ver mais</a>
                    </div>

                    <!-- Plano Essencial -->
                    <div class="plano-card">
                        <h3 class="plano-nome">Plano essencial + Bônus</h3>
                        <div class="plano-preco-antigo">De R$ 444,00 por</div>
                        <div class="plano-preco">
                            <span class="moeda">R$</span>
                            <span class="valor" data-mensal="169" data-anual="143.65">169</span>
                            <span class="periodo">/mês</span>
                        </div>
                        <a href="#" class="plano-btn">Teste Grátis</a>
                        <a href="#" class="ver-mais-btn" onclick="openModal('video-essencial')">Ver mais</a>

                        <div class="plano-features">
                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos do plano:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        Sistema base: (R$ 99,00)
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Relatórios avançados com: <span style="color: red; text-decoration: line-through;">(R$ 159,00)</span>
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            APPs <span style="color: red; text-decoration: line-through;">(R$ 179,00)</span>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Favoritos <span style="color: red; text-decoration: line-through;">(R$ 39,00)</span>
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Avaliações <span style="color: red; text-decoration: line-through;">(R$ 39,00)</span>
                                            <a href="{{ route('landing-page.avaliacoes') }}" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Troca e devolução <span style="color: red; text-decoration: line-through;">(R$ 59,00)</span>
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Chatbot de atendimento <span style="color: red; text-decoration: line-through;">(R$ 39,00)</span>
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title" style="display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center;">
                                        <i class="fas fa-check-circle"></i>
                                        <span style="margin-left: 8px;">Recursos de loja inteligente:</span>
                                    </div>
                                    <div style="color: #ff6b35; padding-left: 24px;">(60 dias grátis)</div>
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            <span class="feature-text">Buscas inteligente- R$ 99,00</span>
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Vitrine de recomendação -
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Cadastro de produto inteligente -
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Enriquecimento de produtos -
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Plano Aceleração -->
                    <div class="plano-card">
                        <h3 class="plano-nome">Plano aceleração + Bônus</h3>
                        <div class="plano-preco-antigo">De R$ 1.394,00 por</div>
                        <div class="plano-preco">
                            <span class="moeda">R$</span>
                            <span class="valor" data-mensal="399" data-anual="339.15">399</span>
                            <span class="periodo">/mês</span>
                        </div>
                        <a href="#" class="plano-btn">Teste Grátis</a>
                        <a href="#" class="ver-mais-btn" onclick="openModal('video-aceleracao')">Ver mais</a>

                        <div class="plano-features">
                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos do plano:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Sistema base: (R$ 99,00)
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Relatórios avançados com: (R$ 159,00)
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise RFV (Segmentação de clientes);
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise COHORT (Retenção e receita);
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise de tendência de recompra;
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise de curva ABC de produtos;
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Multi-CDs - (R$ 59,00)
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Multi-CDs
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Venda de atacado (B2B) - (R$ 159,00)
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Venda de atacado (B2B)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos promocionais:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Cashback e Cashback progressivo - (R$ 99,00)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Afiliados - (R$ 99,00)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Indique e ganhe - (R$ 99,00)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos Bônus:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            APPs (R$ 621,00)
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Favoritos- R$ 39,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Avaliações- R$ 39,00
                                            <a href="{{ route('landing-page.avaliacoes') }}" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Troca e devolução- R$ 59,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Chatbot de atendimento- R$ 39,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Notificações inteligentes- R$ 159,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            CRM de atendimento Omnichannel- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Izy lead- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Widget do instagram e do Tiktok- R$ 29,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Live shop- R$ 59,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title" style="display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center;">
                                        <i class="fas fa-check-circle"></i>
                                        <span style="margin-left: 8px;">Recursos de loja inteligente:</span>
                                    </div>
                                    <div style="color: #ff6b35; padding-left: 24px;">(60 dias grátis)</div>
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            <span class="feature-text">Buscas inteligente- R$ 99,00</span>
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Vitrines de recomendação
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Cadastro de produto inteligente
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Enriquecimento de produtos
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Plano Elite -->
                    <div class="plano-card destaque">
                        <h3 class="plano-nome">Plano Elite + <br>Bônus</h3>
                        <div class="plano-preco-antigo">De R$ 2.359,00 por</div>
                        <div class="plano-preco">
                            <span class="moeda">R$</span>
                            <span class="valor" data-mensal="999" data-anual="849.15">999</span>
                            <span class="periodo">/mês</span>
                        </div>
                        <a href="#" class="plano-btn">Teste Grátis</a>
                        <a href="#" class="ver-mais-btn" onclick="openModal('video-elite')">Ver mais</a>

                        <div class="plano-features">
                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos do plano:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Sistema base: (R$ 99,00)
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Relatórios avançados com: (R$ 159,00)
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise RFV (Segmentação de clientes);
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise COHORT (Retenção e receita);
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise de tendência de recompra;
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Análise de curva ABC de produtos;
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Multi-CDs - (R$ 59,00)
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Multi-CDs
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Venda de atacado (B2B) - (R$ 159,00)
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Venda de atacado (B2B)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos promocionais:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Cashback e Cashback progressivo - (R$ 99,00)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Afiliados - (R$ 99,00)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Indique e ganhe - (R$ 99,00)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Clube de benefícios - (R$ 99,00)
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                            <div class="plano-features-group">
                                <div class="plano-features-title" style="display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center;">
                                        <i class="fas fa-check-circle"></i>
                                        <span style="margin-left: 8px;">Recursos de loja inteligente:</span>
                                    </div>
                                    <div style="color: #ff6b35; padding-left: 24px;">(60 dias grátis)</div>
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            <span class="feature-text">Buscas inteligente- R$ 99,00</span>
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Vitrines de recomendação- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Cadastro de produto inteligente- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Enriquecimento de produtos- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>


                            <div class="plano-features-group">
                                <div class="plano-features-title">
                                    <i class="fas fa-check-circle"></i>
                                    Recursos Bônus:
                                </div>
                                <ul>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            APPs (R$ 919,00)
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Favoritos- R$ 39,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Avaliações- R$ 39,00
                                            <a href="{{ route('landing-page.avaliacoes') }}" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Troca e devolução- R$ 59,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Chatbot de atendimento- R$ 39,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Notificações inteligentes- R$ 159,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            CRM de atendimento Omnichannel- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Izy lead- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Widget do instagram e do Tiktok- R$ 29,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Live shop- R$ 59,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                            Video e-commerce- R$ 199,00
                                            <a href="{{ route('landing-page.video-ecommerce') }}" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                    <li>
                                        <i class="fas fa-check"></i>
                                        <span class="feature-content">
                                           Provador Virtual- R$ 99,00
                                            <a href="/landing-page/favoritos" class="saiba-mais">Saiba mais</a>
                                        </span>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="gradient-divider"></div>
        </div>

        <!-- Seção de Comparação de Planos -->
        <section class="compare-section">
            <div class="compare-container">
                <h2 class="compare-section-title">Compare os Planos</h2>
                <p class="compare-section-description">Escolha o plano ideal para o seu negócio crescer com todas as ferramentas necessárias</p>
                
                <div class="compare-wrapper">
                    <div class="compare-menu">
                        <div class="compare-menu-item active" data-category="recursos">
                            <i class="fas fa-cog"></i>
                            Recursos gerais
                        </div>
                        <div class="compare-menu-item" data-category="gestao">
                            <i class="fas fa-store"></i>
                            Gestão da loja
                        </div>
                        <div class="compare-menu-item" data-category="integracoes">
                            <i class="fas fa-plug"></i>
                            Integrações
                        </div>
                        <div class="compare-menu-item" data-category="personalizacao">
                            <i class="fas fa-paint-brush"></i>
                            Personalização
                        </div>
                        <div class="compare-menu-item" data-category="pagamentos">
                            <i class="fas fa-credit-card"></i>
                            Formas de pagamento
                        </div>
                        <div class="compare-menu-item" data-category="logistica">
                            <i class="fas fa-truck"></i>
                            Logística
                        </div>
                        <div class="compare-menu-item" data-category="marketing">
                            <i class="fas fa-bullhorn"></i>
                            Marketing
                        </div>
                    </div>

                    <div class="compare-content">
                        <!-- Container de Recursos Gerais -->
                        <div class="compare-table-container active" data-category="recursos">
                            <table class="compare-table">
                                <thead>
                                    <tr>
                                        <th>Recursos gerais</th>
                                        <th>Essencial<br><span class="price">R$59<small>/mês</small></span></th>
                                        <th>Escala<br><span class="price">R$389<small>/mês</small></span></th>
                                        <th>Infinity<br><span class="price">R$139<small>/mês</small></span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Domínio personalizado</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>SSL gratuito</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Hospedagem incluída</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Backups automáticos</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Container de Gestão da Loja -->
                        <div class="compare-table-container" data-category="gestao">
                            <table class="compare-table">
                                <thead>
                                    <tr>
                                        <th>Gestão da loja</th>
                                        <th>Essencial<br><span class="price">R$59<small>/mês</small></span></th>
                                        <th>Escala<br><span class="price">R$389<small>/mês</small></span></th>
                                        <th>Infinity<br><span class="price">R$139<small>/mês</small></span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Painel de estatísticas</td>
                                        <td>Profissional</td>
                                        <td>Profissional</td>
                                        <td>Profissional</td>
                                    </tr>
                                    <tr>
                                        <td>Edição de Pedidos</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Possibilidade de restringir permissões dos usuários</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Recursos de IA para gestão e configuração de produtos</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Uso mensal dos recursos de IA</td>
                                        <td>30 tokens</td>
                                        <td>150 tokens</td>
                                        <td>150 tokens</td>
                                    </tr>
                                    <tr>
                                        <td>Quantidade ilimitada de produtos, vendas e visitas</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Usuários ilimitados com acesso total</td>
                                        <td>5</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>App iOS/Android para gestão do negócio</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Container de Integrações -->
                        <div class="compare-table-container" data-category="integracoes">
                            <table class="compare-table">
                                <thead>
                                    <tr>
                                        <th>Integrações</th>
                                        <th>Essencial<br><span class="price">R$59<small>/mês</small></span></th>
                                        <th>Escala<br><span class="price">R$389<small>/mês</small></span></th>
                                        <th>Infinity<br><span class="price">R$139<small>/mês</small></span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Integração com Google Analytics 4</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Integração com Google Tag Manager e acesso à camada de dados</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Integração com WhatsApp</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Integrações com marketpaces</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Pixel e API do Facebook</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Container de Personalização -->
                        <div class="compare-table-container" data-category="personalizacao">
                            <table class="compare-table">
                                <thead>
                                    <tr>
                                        <th>Personalização</th>
                                        <th>Essencial<br><span class="price">R$59<small>/mês</small></span></th>
                                        <th>Escala<br><span class="price">R$389<small>/mês</small></span></th>
                                        <th>Infinity<br><span class="price">R$139<small>/mês</small></span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Acesso ao código-fonte (HTML/CSS/JS)</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Time técnico para customizações sob medida</td>
                                        <td><i class="fas fa-times compare-x"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Layouts e temas responsivos</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Criação de diferentes páginas</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Barras de navegação personalizadas</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Edição de e-mails automáticos</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Mensagens informativas</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Personalização de checkout da loja</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Container de Formas de Pagamento -->
                        <div class="compare-table-container" data-category="pagamentos">
                            <table class="compare-table">
                                <thead>
                                    <tr>
                                        <th>Formas de pagamento</th>
                                        <th>Essencial<br><span class="price">R$59<small>/mês</small></span></th>
                                        <th>Escala<br><span class="price">R$389<small>/mês</small></span></th>
                                        <th>Infinity<br><span class="price">R$139<small>/mês</small></span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Tarifa por venda concluída com outros meios de pagamento</td>
                                        <td>0%</td>
                                        <td>0%</td>
                                        <td>0%</td>
                                    </tr>
                                    <tr>
                                        <td>Tarifa por venda concluída</td>
                                        <td>Grátis</td>
                                        <td>Grátis</td>
                                        <td>Grátis</td>
                                    </tr>
                                    <tr>
                                        <td>Checkout transparente</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Container de Logística -->
                        <div class="compare-table-container" data-category="logistica">
                            <table class="compare-table">
                                <thead>
                                    <tr>
                                        <th>Logística</th>
                                        <th>Essencial<br><span class="price">R$59<small>/mês</small></span></th>
                                        <th>Escala<br><span class="price">R$389<small>/mês</small></span></th>
                                        <th>Infinity<br><span class="price">R$139<small>/mês</small></span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Centros de Distribuição</td>
                                        <td>2</td>
                                        <td>5</td>
                                        <td>5</td>
                                    </tr>
                                    <tr>
                                        <td>Integração com Correios</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Integração com +30 opções de envio</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Filtro e pesquisa de envios</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Ações em massa</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Container de Marketing -->
                        <div class="compare-table-container" data-category="marketing">
                            <table class="compare-table">
                                <thead>
                                    <tr>
                                        <th>Marketing</th>
                                        <th>Essencial<br><span class="price">R$59<small>/mês</small></span></th>
                                        <th>Escala<br><span class="price">R$389<small>/mês</small></span></th>
                                        <th>Infinity<br><span class="price">R$139<small>/mês</small></span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Cupons, promoções e frete grátis</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Google Shopping</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Instagram Shopping e Facebook Store</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Recuperação de carrinhos abandonados</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                    <tr>
                                        <td>Acesso a trilhas de conhecimento</td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                        <td><i class="fas fa-check compare-check"></i></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Seleciona todos os itens do menu e containers de tabela
                const menuItems = document.querySelectorAll('.compare-menu-item');
                const tableContainers = document.querySelectorAll('.compare-table-container');

                // Função para ativar um item do menu e mostrar sua tabela correspondente
                function activateMenuItem(menuItem) {
                    // Remove a classe active de todos os itens do menu
                    menuItems.forEach(item => item.classList.remove('active'));
                    // Adiciona a classe active ao item clicado
                    menuItem.classList.add('active');

                    // Remove a classe active de todos os containers de tabela
                    tableContainers.forEach(container => container.classList.remove('active'));
                    
                    // Pega o data-category do item clicado
                    const category = menuItem.getAttribute('data-category');
                    
                    // Encontra e ativa o container correspondente
                    const targetContainer = document.querySelector(`.compare-table-container[data-category="${category}"]`);
                    if (targetContainer) {
                        targetContainer.classList.add('active');
                    }
                }

                // Adiciona evento de clique a cada item do menu
                menuItems.forEach(menuItem => {
                    menuItem.addEventListener('click', () => activateMenuItem(menuItem));
                });

                // Ativa o primeiro item do menu por padrão
                if (menuItems.length > 0) {
                    activateMenuItem(menuItems[0]);
                }
            });
        </script>
    </main>

    <!-- Footer -->
    @include('components.landing-page.footer')
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    <script>
        // Função para atualizar os preços
        function atualizarPrecos(isAnual) {
            const valores = document.querySelectorAll('.plano-preco .valor');
            valores.forEach(valor => {
                const precoMensal = parseFloat(valor.getAttribute('data-mensal'));
                // Calcula o preço anual com 25% de desconto
                const precoAnual = precoMensal * 0.75; // 25% de desconto
                valor.textContent = isAnual ? precoAnual.toFixed(2) : precoMensal.toFixed(2);
            });
        }

        // Toggle dos planos (Mensal/Anual)
        const planoOptions = document.querySelectorAll('.plano-option');
        planoOptions.forEach(option => {
            option.addEventListener('click', () => {
                planoOptions.forEach(opt => opt.classList.remove('active'));
                option.classList.add('active');
                const isAnual = option.getAttribute('data-plano') === 'anual';
                atualizarPrecos(isAnual);
            });
        });

        // Duplica o conteúdo da faixa para criar um efeito de rolagem infinita
        function setupInfiniteScroll() {
            const bannerContent = document.querySelector('.planos-banner-content');
            if (!bannerContent) return;

            const originalContent = bannerContent.innerHTML;
            // Adiciona mais repetições para garantir uma rolagem suave
            bannerContent.innerHTML = originalContent.repeat(4);

            // Pausa a animação quando o mouse estiver sobre a faixa
            bannerContent.addEventListener('mouseenter', () => {
                bannerContent.style.animationPlayState = 'paused';
            });

            bannerContent.addEventListener('mouseleave', () => {
                bannerContent.style.animationPlayState = 'running';
            });
        }

        // Inicializa a rolagem infinita quando a página carregar
        window.addEventListener('load', setupInfiniteScroll);

        // Atualiza quando a janela for redimensionada
        window.addEventListener('resize', setupInfiniteScroll);

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            const iframe = modal.querySelector('iframe');
            const videoUrl = iframe.getAttribute('data-src');
            
            iframe.setAttribute('src', videoUrl);
            modal.style.display = 'block';
            
            // Previne o scroll da página quando o modal está aberto
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            const iframe = modal.querySelector('iframe');
            
            iframe.setAttribute('src', '');
            modal.style.display = 'none';
            
            // Restaura o scroll da página
            document.body.style.overflow = 'auto';
        }

        // Fecha o modal quando clicar fora dele
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                const iframe = event.target.querySelector('iframe');
                iframe.setAttribute('src', '');
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }
    </script>
    
    <!-- Modais dos vídeos -->
    <div id="video-essencial" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('video-essencial')">&times;</span>
            <div class="video-container">
                <iframe src="" data-src="URL_DO_VIDEO_ESSENCIAL" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <div id="video-aceleracao" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('video-aceleracao')">&times;</span>
            <div class="video-container">
                <iframe src="" data-src="URL_DO_VIDEO_ACELERACAO" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <div id="video-elite" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('video-elite')">&times;</span>
            <div class="video-container">
                <iframe src="" data-src="URL_DO_VIDEO_ELITE" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Modal para Todos os planos -->
    <div id="video-todos-planos" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('video-todos-planos')">&times;</span>
            <div class="video-container">
                <iframe src="" data-src="URL_DO_VIDEO_TODOS_PLANOS" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>

</body>
</html> 