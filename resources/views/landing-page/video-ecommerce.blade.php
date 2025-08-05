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
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        .hero-video-commerce {
            height: 100vh;
            background: linear-gradient(135deg, #000000, #0e1124);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-container {
            height: calc(100vh - 80px);
            max-width: 1400px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 10rem;
            padding: 40px;
        }

        .text-content {
            max-width: 600px;
        }

        .gradient-title {
            font-weight: 800;
            font-size: 2.8rem;
            background: linear-gradient(90deg, #8e2de2 0%, #4a00e0 50%, #00f2fe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.2rem; 
        }

        .gradient-subtitle {
            font-size: 1.6rem;
            font-weight: 700;
            color: #f2f4f8; 
            margin-bottom: 1.5rem; 
        }

        .text-content p {
            font-size: 1.15rem;
            color: #cfd8e3; 
            line-height: 1.6;
        }


        .image-wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 500px; 
        }

        /* Container de fundo torto */
        .image-container {
            background: #1b1f37;
            width: 580px;  
            height: 400px;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
            transform: rotate(-6deg); 
            position: absolute;
            z-index: 1; 
        }

        /* Vídeo reto */
        .video-box {
            width: 550px;   
            height: 400px;  
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            z-index: 2; 
        }

        .video-box video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        @media (max-width: 992px) {
            .hero-container {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 24px 8px;
                margin-top: 4rem;
            }

            .text-content {
                max-width: 100%;
                padding: 0 8px;
            }
            .image-wrapper {
                height: 320px;
            }
            .image-container {
                width: 95vw;
                max-width: 400px;
                height: 220px;
                border-radius: 16px;
            }
            .video-box {
                width: 92vw;
                max-width: 380px;
                height: 220px;
                border-radius: 14px;
            }
            .gradient-title {
                font-size: 2rem;
            }
            .gradient-subtitle {
                font-size: 1.1rem;
            }
            .text-content p {
                font-size: 1rem;
            }
        }
        @media (max-width: 600px) {
            .hero-container {
                padding: 12px 2px;
                margin-top: 2rem;
            }
            .image-wrapper {
                height: 180px;
            }
            .image-container {
                width: 98vw;
                max-width: 98vw;
                height: 110px;
                border-radius: 10px;
            }
            .video-box {
                width: 96vw;
                max-width: 96vw;
                height: 110px;
                border-radius: 8px;
            }
            .gradient-title {
                font-size: 1.1rem;
            }
            .gradient-subtitle {
                font-size: 0.95rem;
            }
            .text-content p {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>
    @include('components.landing-page.header')

    <section class="hero-video-commerce">
        <div class="hero-container">
            <div class="text-content">
                <h1 class="gradient-title">🚀 Coloque sua loja em movimento com vídeos que vendem por você</h1>
                <h2 class="gradient-subtitle">Transforme visitantes em compradores com vídeos estratégicos em cada etapa da jornada</h2>
                <p>
                    Leve a experiência de compra para outro nível com <strong>vídeos imersivos, interativos e dinâmicos</strong>, direto no seu e-commerce. Mostre seus produtos em ação, tire dúvidas com vídeos demonstrativos e permita que o cliente compre <strong>sem sair do vídeo</strong>.
                </p>
            </div>
            <div class="image-wrapper">
    <div class="image-container"></div>
    <div class="video-box">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('assets/img/video-ecommerce/ecommerce.mp4') }}" type="video/mp4">
            Seu navegador não suporta a tag de vídeo.
        </video>
    </div>
</div>
        </div>
    </section>

    @include('components.video-story')
    @include('components.conteudo-conecta')
    @include('components.video-explicacao')

    @include('components.landing-page.footer')
</body>

</html>
