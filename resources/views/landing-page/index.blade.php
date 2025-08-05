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

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
            position: relative;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            width: 100%;
            height: 110vh;
            overflow: hidden;
            padding-top: 120px;
            margin: 0;
        }

        .background-video-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .blur-effect {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: blur(10px);
            transform: scale(1.1);
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
        }

        .foreground-video-container {
            width: 70%;
            margin: 0 auto;
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .featured-video {
            width: 100%;
            display: block;
            border-radius: 15px;
        }

       
/* Botão Link - Descubra como começar */
.comece-agora {
    font-size: 1.1rem;
    font-weight: 600;
    color: #fff;
    background: rgba(255, 255, 255, 0.1);
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.comece-agora:hover {
    background: rgba(255, 255, 255, 0.2);
    color: var(--primary-color);
    border-color: rgba(255, 255, 255, 0.5);
}

.seta-animada {
    transition: transform 0.3s ease;
}

.comece-agora:hover .seta-animada {
    transform: translateX(6px);
}

/* Botão - Iniciar teste grátis */
.teste-gratis {
    background: linear-gradient(135deg, var(--primary-color), var(--purple-color));
    border: none;
    padding: 0.85rem 1.75rem;
    border-radius: 50px;
    color: white;
    font-weight: 700;
    font-size: 1.05rem;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
}

.teste-gratis:hover {
    background: linear-gradient(135deg, var(--primary-hover), var(--purple-hover));
    text-decoration: none;
    color: #fff;
}


@media (max-width: 576px) {
    .botoes-container {
        flex-direction: column;
        text-align: center;
    }

    .comece-agora,
    .teste-gratis {
        width: 100%;
        justify-content: center;
    }
}

        

        @media (max-width: 768px) {
            .foreground-video-container {
                width: 90%;
            }
            
           
        }

    </style>
</head>
<body>


    <!-- Header -->
    @include('components.landing-page.header')

    <!-- Hero Section -->
    <section class="hero-section">
        <!-- Background Video with Blur -->
        <div class="background-video-container">
            <video class="hero-video blur-effect" autoplay muted loop>
                <source src="{{ asset('assets/videos/video-home.mp4') }}" type="video/mp4">
                Seu navegador não suporta vídeos HTML5.
            </video>
            <div class="hero-overlay"></div>
        </div>
        
        <!-- Content -->
        <div class="container position-relative">
            <div class="row justify-content-center">
                <div class="col-12">
                    <!-- Foreground Video Container -->
                    <div class="foreground-video-container">
                        <video class="featured-video" autoplay muted loop>
                            <source src="{{ asset('assets/videos/video-home.mp4') }}" type="video/mp4">
                            Seu navegador não suporta vídeos HTML5.
                        </video>
                    </div>
                    
                    <!-- Buttons Container -->
                    <div class="botoes-container d-flex justify-content-center align-items-center gap-3 mt-4 flex-wrap">
    <div class="comece-agora d-flex align-items-center">
        <span>Descubra como começar</span>
        <i class="fas fa-arrow-right ms-2 seta-animada"></i>
    </div>
    <a href="#" class="teste-gratis">
        <i class="fas fa-rocket me-2"></i>
        Iniciar teste grátis
    </a>
</div>


                </div>
            </div>
        </div>
    </section>


    <!-- Seção Modelos de Vendas -->
    @include('components.landing-page.modelos-de-vendas')

    <!-- Seção Omnichannel -->
    @include('components.landing-page.omnichannel')

    <!-- Seção Live Preview -->     
    @include('components.landing-page.live-preview')

    <!-- Seção Inteligência Guia -->
    @include('components.landing-page.inteligencia-guia')

    <!-- Seção Promocões -->
    @include('components.landing-page.promocoes')

    <!-- Seção Apps Nativos -->
    @include('components.landing-page.app-nativos')

    <!-- Seção Operizy Academy -->
    @include('components.landing-page.operizy-academy')

    <!-- Seção WhatsApp -->
    @include('components.landing-page.whatsapp-container')

    <!-- Newsletter Section -->
    @include('components.landing-page.newsletter')

    <!-- Footer -->
    @include('components.landing-page.footer')

</body>
</html>
