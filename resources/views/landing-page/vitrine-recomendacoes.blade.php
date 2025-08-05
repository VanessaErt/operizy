<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vídeo e-commerce | Operizy</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/scrollbar.css') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
        }
        .video-ecommerce-section {
            padding: 60px 0 40px 0;
            min-height: 60vh;
        }
        .video-ecommerce-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .video-ecommerce-desc {
            font-size: 1.2rem;
            color: #333;
            text-align: center;
            max-width: 700px;
            margin: 0 auto 2rem auto;
        }
        @media (max-width: 768px) {
            .video-ecommerce-title {
                font-size: 2rem;
            }
            .video-ecommerce-section {
                padding: 40px 0 20px 0;
            }
        }
    </style>
</head>
<body>
    @include('components.landing-page.header')
    <section class="video-ecommerce-section">
        <div class="container">
            <h1 class="video-ecommerce-title">Vídeo e-commerce</h1>
            <p class="video-ecommerce-desc">
                Em breve, conteúdos exclusivos sobre vídeo e-commerce para impulsionar suas vendas online!
            </p>
        </div>
    </section>
    @include('components.landing-page.footer')
</body>
</html> 