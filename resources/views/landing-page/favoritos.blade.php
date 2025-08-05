<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operizy - Plataforma de E-commerce</title>
    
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
        }

        /* Favoritos Section */
        .favoritos-section {
            position: relative;
            width: 100%;
            height: 110vh;
            overflow: hidden;
            padding-top: 120px; 
        }

        /* Hero Section Styles */
        .hero-shopify {
            min-height: 100vh;
            background: radial-gradient(circle at 30% 40%, rgba(255, 255, 255, 0.03), transparent),
                        radial-gradient(circle at 70% 60%, rgba(255, 255, 255, 0.03), transparent),
                        linear-gradient(135deg, #000000 0%, #0b0f1f 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-grid-container {
            position: relative;
            width: 80%;
            max-width: 1200px;
            height: 70vh;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 30px;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.12) 0%, 
                rgba(255, 255, 255, 0.05) 50%,
                rgba(255, 255, 255, 0.02) 100%
            );
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            background-position: center center;
            transition: all 0.3s ease;
            padding: 40px;
            backdrop-filter: blur(10px);
            box-shadow: 
                0 0 40px rgba(0, 0, 0, 0.2),
                inset 0 0 100px rgba(255, 255, 255, 0.02);
        }

        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            max-width: 800px;
            z-index: 2;
            padding: 2rem;
            background: radial-gradient(circle at center, 
                rgba(255, 255, 255, 0.1) 0%, 
                transparent 70%
            );
        }

        .hero-title-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 2rem;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
            opacity: 0;
            animation: titleFadeIn 0.8s ease forwards 0.5s;
            position: relative;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transition: background 0.5s, -webkit-text-fill-color 0.5s;
        }
        .word-gradient {
            color: #fff;
            display: inline-block;
            transition: background 0.5s, color 0.5s;
            cursor: pointer;
        }
        .word-gradient:hover {
            background: linear-gradient(45deg, #FF7E1B, #FF1B82);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }
        .text-gradient {
            background: linear-gradient(45deg, #FF7E1B, #FF1B82);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            transition: background 0.5s;
        }
        .text-gradient-hover:hover {
            background: linear-gradient(90deg, #FF1B82, #FF7E1B);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-title::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 140%;
            height: 140%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            transform: translate(-50%, -50%) scale(0);
            opacity: 0;
            z-index: -1;
            animation: glowEffect 1.5s ease-out forwards 1s;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 700px;
            margin: 0 auto;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards 1.8s;
        }

        .floating-card {
            position: absolute;
            width: 160px;
            height: 160px;
            border-radius: 12px;
            overflow: hidden;
            opacity: 0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .floating-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .top-left {
            top: -30px;
            left: -30px;
            animation: fadeInSlide 0.6s ease forwards 1s;
        }

        .top-right {
            top: -30px;
            right: -30px;
            animation: fadeInSlide 0.6s ease forwards 1.3s;
        }

        .bottom-right {
            bottom: -30px;
            right: -30px;
            animation: fadeInSlide 0.6s ease forwards 1.6s;
        }

        .bottom-left {
            bottom: -30px;
            left: -30px;
            animation: fadeInSlide 0.6s ease forwards 1.9s;
        }

        .animated-border-box {
            display: inline-block;
            padding: 25px 40px;
            position: relative;
        }

        .animated-border-box::before,
        .animated-border-box::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            background: linear-gradient(to right, #ffffff, #8b5cf6);
            top: 0;
            left: 0;
            animation: border-top 2s ease forwards;
        }

        .animated-border-box::after {
            top: auto;
            bottom: 0;
            animation: border-bottom 2s ease forwards 0.5s;
        }

        .hero-btn {
            background-color: #ffffff;
            color: #000000;
            font-weight: 600;
            padding: 14px 36px;
            border-radius: 40px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .hero-btn:hover {
            background-color: #f1f1f1;
            transform: scale(1.05);
        }

        /* Cards flutuantes */
        .floating-card {
            position: absolute;
            width: 140px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            animation: float 6s ease-in-out infinite;
            opacity: 0.95;
        }

        .top-left {
            top: 80px;
            left: 40px;
        }

        .top-right {
            top: 60px;
            right: 60px;
        }

        .bottom-right {
            bottom: 60px;
            right: 100px;
        }

        /* Animações */
        @keyframes fadeInSlide {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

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

        @keyframes border-top {
            0% {
                width: 0%;
                left: 0;
            }
            100% {
                width: 100%;
                left: 0;
            }
        }

        @keyframes border-bottom {
            0% {
                width: 0%;
                right: 0;
            }
            100% {
                width: 100%;
                right: 0;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-12px);
            }
        }

        @keyframes titleFadeIn {
            0% {
                opacity: 0;
                transform: scale(0.95);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes glowEffect {
            0% {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0);
            }
            50% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.2);
            }
            100% {
                opacity: 0.5;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        /* Responsivo */
        @media (max-width: 991px) {
            .hero-grid-container {
                width: 90%;
                height: 80vh;
                padding: 20px;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
                padding: 0 20px;
            }

            .floating-card {
                width: 120px;
                height: 120px;
            }

            .top-left {
                top: -20px;
                left: -20px;
            }

            .top-right {
                top: -20px;
                right: -20px;
            }

            .bottom-right {
                bottom: -20px;
                right: -20px;
            }

            .bottom-left {
                bottom: -20px;
                left: -20px;
            }
        }

        /* Seção de Features dos Favoritos */
        .favoritos-features {
            background: linear-gradient(135deg, #0b0f1f 0%, #000000 100%);
            padding: 100px 0;
        }

        .features-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .features-description {
            font-size: 1.2rem;
            color: #cccccc;
            margin-top: 1.5rem;
            line-height: 1.6;
        }

        .features-image img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
        }

        .features-image img:hover {
            transform: translateY(-10px);
        }

        @media (max-width: 991px) {
            .favoritos-features {
                padding: 60px 0;
            }

            .features-content {
                text-align: center;
                margin-bottom: 0;
                order: 2;
            }

            .features-image {
                order: 1;
                margin-bottom: 2rem;
                height: auto;
            }

            .row {
                display: flex;
                flex-direction: column;
            }

            .row > [class*="col-"] {
                width: 100%;
            }

            .features-title {
                min-height: auto;
                margin-bottom: 1.5rem;
                justify-content: center;
                font-size: 2rem;
            }

            .features-description {
                min-height: auto;
                margin-bottom: 2rem;
                font-size: 1.1rem;
                padding: 0 1rem;
            }
        }

        /* Seção de Notificações */
        .favoritos-notifications {
            background: linear-gradient(135deg, #000000 0%, #0b0f1f 100%);
            padding: 100px 0;
        }

        .notifications-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .notifications-description {
            font-size: 1.2rem;
            color: #cccccc;
            margin-top: 1.5rem;
            line-height: 1.6;
        }

        .notifications-image img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .notifications-image img:hover {
            transform: translateY(-10px);
        }

        @media (max-width: 991px) {
            .notifications-content {
                text-align: center;
            }

            .notifications-title {
                font-size: 2rem;
            }

            .notifications-description {
                font-size: 1.1rem;
            }
        }

        /* Seção de Notificações Inteligentes */
        .favoritos-smart-notifications {
            background: linear-gradient(135deg, #0b0f1f 0%, #000000 100%);
            padding: 100px 0;
        }

        .smart-notifications-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .smart-notifications-description {
            font-size: 1.2rem;
            color: #cccccc;
            margin-top: 1.5rem;
            line-height: 1.6;
        }

        .smart-notifications-image img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .smart-notifications-image img:hover {
            transform: translateY(-10px);
        }

        @media (min-width: 992px) {
            .smart-notifications-content {
                text-align: left;
            }
        }

        @media (max-width: 991px) {
            .smart-notifications-content {
                text-align: center;
            }
        }

        @media (max-width: 991px) {
            .smart-notifications-image {
                margin-bottom: 3.5rem;
            }

            .smart-notifications-content {
                text-align: center;
                padding: 0 1rem;
            }
        }

        /* Seção de Relatórios */
        .favoritos-reports {
            background: linear-gradient(135deg, #000000 0%, #0b0f1f 100%);
            padding: 100px 0;
        }

        .reports-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .reports-description {
            font-size: 1.2rem;
            color: #cccccc;
            margin-top: 1.5rem;
            line-height: 1.6;
        }

        .reports-image img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .reports-image img:hover {
            transform: translateY(-10px);
        }

        @media (max-width: 991px) {
            .reports-content {
                text-align: center;
                padding: 0 1rem;
            }

            .reports-image {
                margin-bottom: 2rem;
            }

            .reports-title {
                font-size: 2rem;
                margin-bottom: 1.5rem;
                justify-content: center;
            }

            .reports-description {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 991px) {
            .reports-image {
                margin-bottom: 3.5rem;
            }

            .reports-content {
                text-align: center;
                padding: 0 1rem;
            }
        }

        /* Seção de Cards Benefícios */
        .favoritos-benefits {
            position: relative;
            padding: 120px 0;
            background: linear-gradient(135deg, #1a1f35 0%, #0d1117 100%);
            overflow: hidden;
        }

        .benefits-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(255, 107, 53, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.1) 0%, transparent 40%);
            opacity: 0.6;
            z-index: 1;
        }

        .benefits-title-wrapper {
            position: relative;
            z-index: 2;
            margin-bottom: 5rem;
        }

        .subtitle-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 107, 53, 0.1);
            border: 1px solid rgba(255, 107, 53, 0.2);
            padding: 0.6rem 1.8rem;
            border-radius: 50px;
            color: #ff6b35;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            transition: all 0.3s ease;
        }

        .subtitle-badge:hover {
            background: rgba(255, 107, 53, 0.15);
            transform: translateY(-2px);
        }

        .benefits-main-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .benefits-main-title .text-primary {
            color: #ff6b35 !important;
            position: relative;
            display: inline-block;
            font-weight: 900;
        }

        .benefits-main-title .text-primary::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #ff6b35, transparent);
        }

        .title-highlight {
            background: linear-gradient(90deg, rgba(255, 107, 53, 0.1), transparent);
            padding: 0.2em 0.5em;
            border-radius: 4px;
        }

        .decorative-element {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(255, 255, 255, 0.03) 25%, transparent 25%);
            background-size: 60px 60px;
            opacity: 0.3;
            z-index: 1;
        }

        .benefit-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 20px;
            padding: 1.8rem;
            transition: all 0.3s cubic-bezier(.4,0,.2,1);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            margin: 0 auto;
            max-width: 100%;
            box-shadow: 0 0 0 0 rgba(255,107,53,0);
        }
        .benefit-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 6px 1px #ff6b3522, 0 0 10px 2px #8b5cf622;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--purple-color) 0%, var(--primary-color) 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 40%, rgba(255, 255, 255, 0.2) 50%, transparent 60%);
            transform: translateX(-100%);
            animation: shimmer 3s infinite;
        }

        .card-icon i {
            font-size: 24px;
            color: #fff;
            position: relative;
            z-index: 1;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .card-description {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            margin: 0;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        @media (max-width: 991px) {
            .favoritos-benefits {
                padding: 80px 0;
            }

            .benefits-main-title {
                font-size: 2.8rem;
            }

            .col-lg-3 {
                width: 50%;
            }

            .benefit-card {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .benefits-main-title {
                font-size: 2.2rem;
            }

            .col-lg-3 {
                width: 100%;
            }

            .benefit-card {
                padding: 1.8rem;
            }
        }

        /* Padronização dos containers de features */
        .favoritos-features,
        .favoritos-notifications,
        .favoritos-smart-notifications,
        .favoritos-reports {
            min-height: 600px;
            display: flex;
            align-items: center;
        }

        .features-content,
        .notifications-content,
        .smart-notifications-content,
        .reports-content {
            max-width: 540px;
        }


        .features-description,
        .notifications-description,
        .smart-notifications-description,
        .reports-description {
            min-height: 120px;
        }

        .features-image,
        .notifications-image,
        .smart-notifications-image,
        .reports-image {
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .features-image img,
        .notifications-image img,
        .smart-notifications-image img,
        .reports-image img {
            max-height: 100%;
            object-fit: contain;
        }

        /* Estilos comuns para todas as imagens dos containers */
        .features-image,
        .notifications-image,
        .smart-notifications-image,
        .reports-image {
            padding: 0.5rem;
            position: relative;
            border-radius: 32px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Imagens das seções Favoritos ocupando 100% do container e sem efeito */
        .features-image,
        .notifications-image,
        .smart-notifications-image,
        .reports-image {
            padding: 0 !important;
            border: none !important;
            background: none !important;
            border-radius: 32px; /* igual ao container cinza, ajuste se necessário */
            overflow: hidden;
            box-shadow: none !important;
        }
        .features-image img,
        .notifications-image img,
        .smart-notifications-image img,
        .reports-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            transition: none !important;
            filter: none !important;
            background: none !important;
        }
        .features-image img:hover,
        .notifications-image img:hover,
        .smart-notifications-image img:hover,
        .reports-image img:hover {
            filter: none !important;
            transition: none !important;
            transform: none !important;
        }

        @media (max-width: 991px) {
            .features-image,
            .notifications-image,
            .smart-notifications-image,
            .reports-image {
                border-radius: 32px;
                margin-bottom: 3.5rem;
            }

            .features-image img,
            .notifications-image img,
            .smart-notifications-image img,
            .reports-image img {
                border-radius: 32px;
            }
        }

        @media (max-width: 991px) {
            .favoritos-features,
            .favoritos-notifications,
            .favoritos-smart-notifications,
            .favoritos-reports {
                min-height: auto;
                padding: 60px 0;
            }

            .features-title,
            .notifications-title,
            .smart-notifications-title,
            .reports-title {
                min-height: auto;
                margin-bottom: 1.5rem;
            }

            .features-description,
            .notifications-description,
            .smart-notifications-description,
            .reports-description {
                min-height: auto;
                margin-bottom: 2rem;
            }

            .features-image,
            .notifications-image,
            .smart-notifications-image,
            .reports-image {
                height: 300px;
                margin: 2rem 0;
            }
        }

        @media (max-width: 991px) {
            /* Estilos comuns para todos os containers em mobile */
            .reports-image,
            .smart-notifications-image,
            .notifications-image,
            .features-image {
                margin-bottom: 3.5rem !important;
                height: auto;
            }

            .reports-content,
            .smart-notifications-content,
            .notifications-content,
            .features-content {
                text-align: center;
                padding: 0 1rem;
            }

            .reports-title,
            .smart-notifications-title,
            .notifications-title,
            .features-title {
                font-size: 2rem;
                margin-bottom: 1.5rem;
                justify-content: center;
                min-height: auto;
            }

            .reports-description,
            .smart-notifications-description,
            .notifications-description,
            .features-description {
                font-size: 1.1rem;
                margin-bottom: 1rem;
                min-height: auto;
            }

            .row {
                display: flex;
                flex-direction: column;
            }

            .row > [class*="col-"] {
                width: 100%;
            }
        }


        /* Animação de entrada sequencial para imagens flutuantes */
        .floating-fade-in {
            opacity: 0;
            transform: translateY(40px) scale(0.98);
            transition: opacity 0.7s cubic-bezier(.4,2,.6,1), transform 0.7s cubic-bezier(.4,2,.6,1);
        }
        .floating-fade-in.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Animação sequencial para título, subtítulo e imagens flutuantes */
        .fade-seq {
            opacity: 0;
            transform: translateY(40px) scale(0.98);
            transition: opacity 0.7s cubic-bezier(.4,2,.6,1), transform 0.7s cubic-bezier(.4,2,.6,1);
        }
        .fade-seq.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

    </style>
</head>
<body>
    <!-- Header -->
    @include('components.landing-page.header')

    <!-- Hero Section -->
    <section class="hero-shopify">
        <div class="hero-grid-container">
            <div class="hero-content text-center">
                <div class="hero-title-wrapper">
                    <h1 class="hero-title fade-seq">
                        <span class="word-gradient">Favoritos:</span>
                        <span class="word-gradient">transforme</span>
                        <span class="word-gradient">cliques</span><br>
                        <span class="word-gradient">em</span>
                        <span class="word-gradient">conversões</span>
                    </h1>
                </div>
                <p class="hero-subtitle fade-seq">
                    Permita que seus clientes salvem produtos com facilidade, oferecendo uma navegação mais prática e aumentando suas chances de venda.
                </p>
            </div>

            <!-- Cards flutuantes -->
            <div class="floating-card top-left fade-seq">
                <img src="{{ asset('assets/img/favoritos/itens-favoritos.png') }}" alt="Itens Favoritos">
            </div>
            <div class="floating-card top-right fade-seq">
                <img src="{{ asset('assets/img/favoritos/compra-favoritos.png') }}" alt="Compra Favoritos">
            </div>
            <div class="floating-card bottom-right fade-seq">
                <img src="{{ asset('assets/img/favoritos/notification-favoritos.png') }}" alt="Notificações inteligentes">
            </div>
            <div class="floating-card bottom-left fade-seq">
              <img src="{{ asset('assets/img/favoritos/analytics-favoritos.png') }}" alt="Análise de Produtos Favoritos">
          </div>
        </div>
    </section>

<!-- Seção Favoritos -->
<section class="favoritos-features py-5">
    <div class="container">
        <div class="row align-items-center flex-column-reverse flex-lg-row">
            <div class="col-lg-6">
                <div class="features-content pe-lg-5">
                <h2 class="mb-3" style="font-size:2.2rem;font-weight:800;line-height:1.2;color:var(--purple-color);">
                    <i class="fa fa-heart me-2" style="color:var(--primary-color);"></i>
                    <span style="background:linear-gradient(90deg,var(--primary-color),var(--purple-color));-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Deixe seus clientes salvarem</span> para comprar depois
                </h2>
                    <p class="features-description">Permita que seus clientes salvem os produtos que mais gostam e retornem facilmente quando estiverem prontos para comprar</p>
                </div>
            </div>
            <div class="col-lg-6 mb-lg-0">
                <div class="features-image">
                    <img src="{{ asset('assets/img/favoritos/favoritado.png') }}" alt="Favoritos Preview" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Seção Notificações -->
<section class="favoritos-notifications py-5">
    <div class="container">
        <div class="row align-items-center flex-column flex-lg-row">
            <div class="col-lg-6 order-1 order-lg-1">
                <div class="notifications-image">
                    <img src="{{ asset('assets/img/favoritos/favoritado.png') }}" alt="Notificações Inteligentes" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6 order-2 order-lg-2">
                <div class="notifications-content ps-lg-5">
                    <h2 class="notifications-title mb-4" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                        <span style="background:linear-gradient(90deg,var(--primary-color),var(--purple-color));-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                            <i class="fa fa-bell me-2" style="color:inherit;"></i>Ative o desejo de compra com notificações inteligentes
                        </span>
                    </h2>
                    <p class="notifications-description">Com a lista de desejos, seus clientes podem agrupar os produtos favoritos em um só lugar, de forma organizada e acessível. Isso facilita a comparação, o planejamento de compras e aumenta as chances de conversão no momento certo.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Seção Notificações Inteligentes -->
<section class="favoritos-smart-notifications py-5">
    <div class="container">
        <div class="row align-items-center flex-column flex-lg-row">
            <div class="col-lg-6 order-2 order-lg-1">
                <div class="smart-notifications-content">
                    <h2 class="smart-notifications-title mb-4" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                        <span style="background:linear-gradient(90deg,var(--purple-color),var(--primary-color));-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                            <i class="fa fa-bell me-2" style="color:inherit;"></i>Ative o desejo de compra com notificações e inteligência
                        </span>
                    </h2>
                    <p class="smart-notifications-description">Seus clientes terão acesso rápido aos produtos que salvaram e serão lembrados automaticamente por meio de notificações personalizadas. Sempre que você lançar uma promoção ou aplicar descontos em um item favoritado, eles serão avisados, aumentando as chances de conversão no momento certo.</p>
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2">
                <div class="smart-notifications-image">
                    <img src="{{ asset('assets/img/favoritos/favoritado.png') }}" alt="Notificações Inteligentes" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Seção Relatórios -->
<section class="favoritos-reports py-5">
    <div class="container">
        <div class="row align-items-center flex-column flex-lg-row">
            <div class="col-lg-6 order-1 order-lg-1">
                <div class="reports-image">
                    <img src="{{ asset('assets/img/favoritos/favoritado.png') }}" alt="Relatórios de Favoritos" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6 order-2 order-lg-2">
                <div class="reports-content ps-lg-5">
                    <h2 class="reports-title mb-4" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                        <span style="background:linear-gradient(90deg,var(--primary-color),var(--purple-color));-webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                            <i class="fa fa-chart-line me-2" style="color:inherit;"></i>Saiba o que seus clientes realmente desejam
                        </span>
                    </h2>
                    <p class="reports-description">O relatório do app favoritos revela os produtos e categorias mais salvos da sua loja. Use essas informações para criar campanhas certeiras, destacar os itens com maior potencial e vender mais com base no interesse real dos seus clientes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Seção Cards Benefícios -->
<section class="favoritos-benefits py-5">
    <div class="benefits-background"></div>
    <div class="container position-relative">
        <div class="benefits-title-wrapper text-center mb-5">
            <h2 class="benefits-main-title">
                Como o <span class="text-primary">favoritos</span><br>
                <span class="title-highlight">impactará nas suas vendas</span>
            </h2>
        </div>
        <div class="row g-4 position-relative justify-content-center">
            <!-- Elemento decorativo -->
            <div class="decorative-element"></div>
            
            <!-- Card 1 -->
            <div class="col-lg-3">
                <div class="benefit-card h-100">
                    <div class="card-icon mb-4">
                        <i class="fas fa-redo-alt"></i>
                    </div>
                    <h3 class="card-title mb-3">Faz o cliente voltar para comprar mais</h3>
                    <p class="card-description">O botão de favoritos mantém sua loja na mente do cliente, incentivando visitas recorrentes.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-3">
                <div class="benefit-card h-100">
                    <div class="card-icon mb-4">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="card-title mb-3">Estimula a recompra com base no interesse real</h3>
                    <p class="card-description">Ao salvar produtos, o cliente sinaliza o que deseja. Você pode agir com ofertas certeiras.</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-3">
                <div class="benefit-card h-100">
                    <div class="card-icon mb-4">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="card-title mb-3">Revela quais produtos têm maior potencial de venda</h3>
                    <p class="card-description">Com base nos itens mais favoritos, você entende o que realmente atrai sua audiência.</p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-lg-3">
                <div class="benefit-card h-100">
                    <div class="card-icon mb-4">
                        <i class="fas fa-route"></i>
                    </div>
                    <h3 class="card-title mb-3">Cria uma jornada de compra contínua e personalizada</h3>
                    <p class="card-description">Clientes acessam seus produtos salvos com facilidade e recebem alertas no momento ideal para comprar.</p>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Footer -->
    @include('components.landing-page.footer')
</body>
<script>
// Animação sequencial: título, subtítulo, imagens flutuantes
window.addEventListener('DOMContentLoaded', function() {
  const seq = document.querySelectorAll('.fade-seq');
  seq.forEach((el, i) => {
    setTimeout(() => {
      el.classList.add('visible');
    }, 400 * i);
  });
});
</script>
</html>
