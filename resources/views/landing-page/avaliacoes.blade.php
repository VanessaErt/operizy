<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliações - Operizy</title>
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
            min-height: 100vh;
            background: linear-gradient(180deg, #000 0%, #1a1f35 100%); /* preto para azul marinho/cinza */
        }
        .hero-title {
            font-size: 2.8rem;
            line-height: 1.15;
            color: #fff;
            filter: drop-shadow(0 0 18px #6a7bbd80);
            opacity: 0;
            z-index: 2;
            position: relative;
            transition: 
                opacity 0.7s cubic-bezier(.4,0,.2,1),
                color 0.4s,
                background 0.4s,
                -webkit-text-fill-color 0.4s;
            background: none;
            -webkit-background-clip: initial;
            -webkit-text-fill-color: #fff;
        }
        .hero-title:hover {
            background: linear-gradient(90deg,#bfc9e6 0%,#6a7bbd 60%,#3d5afc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
        }
        .titulo-degrade {
            font-size:2.2rem;
            font-weight:800;
            line-height:1.2;
            background: linear-gradient(90deg, #3d5afc 0%, #6a7bbd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            display: inline-block;
        }
        .titulo-degrade i {
            color: inherit !important;
            margin-right: 0.5rem;
            font-size: 2.1rem;
            vertical-align: middle;
        }
        /* Degradês individuais para cada título */
        .titulo-degrade-1 {
            background: linear-gradient(90deg, #ff6b35, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            display: inline-block;
        }
        .titulo-degrade-2 {
            background: linear-gradient(90deg, #3d5afc, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            display: inline-block;
        }
        .titulo-degrade-3 {
            background: linear-gradient(90deg, #ff6b35, #ffb385);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            display: inline-block;
        }
        .titulo-degrade-4 {
            background: linear-gradient(90deg, #60a5fa, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            display: inline-block;
        }
        .titulo-degrade-5 {
            background: linear-gradient(90deg, #2563eb 0%, #06d6a0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            display: inline-block;
        }
        .titulo-degrade-1 i,
        .titulo-degrade-2 i,
        .titulo-degrade-3 i,
        .titulo-degrade-4 i,
        .titulo-degrade-5 i {
            color: inherit !important;
            margin-right: 0.5rem;
            font-size: 2.1rem;
            vertical-align: middle;
        }
        .reaction-balloons {
            position: absolute;
            bottom: 0;
            width: 0;
            height: 100%;
            pointer-events: none;
            z-index: 10;
        }
        .reaction-balloons.left  { left: -100px; }
        .reaction-balloons.right { right: -100px; }
        .balloon {
            position: absolute;
            bottom: 0;
            opacity: 0;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            animation: floatBalloonSide 4s linear infinite;
        }
        .reaction-balloons.left  .balloon { left: 0; }
        .reaction-balloons.right .balloon { right: 0; }
        .balloon-star   { background: #ffb84c; color: #fff; animation-delay: 0s; }
        .balloon-smile  { background: #4cd964; color: #fff; animation-delay: 2s; }
        .balloon-heart  { background: #ff6b81; color: #fff; animation-delay: 1s; }
        .balloon-like   { background: #3d5afc; color: #fff; animation-delay: 3s; }
        @keyframes floatBalloonSide {
            0%   { opacity: 0; transform: translateY(0) scale(0.7);}
            10%  { opacity: 1; }
            80%  { opacity: 1; }
            100% { opacity: 0; transform: translateY(-340px) scale(1.1);}
        }
        @media (max-width: 900px) {
            .reaction-balloons { width: 98vw; }
        }
        #light-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none;
            background: radial-gradient(circle at 5% 5%, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0.08) 100%, transparent 10%);
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 2;
        }
        .prova-social-section:hover #light-overlay {
            opacity: 1;
        }
        /* Padronização dos containers para 100vh e centralização vertical */
        .avaliacoes-destaque-section,
        .avaliacoes-depoimentos-section,
        .avaliacoes-incentivo-section,
        .avaliacoes-import-section,
        .avaliacoes-dados-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
    @include('components.landing-page.header')

    <!-- Hero Section Animado com Quadriculado e Iluminação -->
    <section class="prova-social-section position-relative" style="width:100vw;left:50%;right:50%;margin-left:-50vw;margin-right:-50vw;overflow:hidden;background:linear-gradient(90deg,#000,#1a1f35 80%,#232b4d 100%);height:100vh;display:flex;align-items:center;justify-content:center;">
        <div class="prova-social-bg position-absolute w-100 h-100" style="top:0;left:0;z-index:1;pointer-events:none;">
            <canvas id="quadriculado-bg" style="width:100%;height:100%;position:absolute;top:0;left:0;opacity:0.18;"></canvas>
            <div id="light-overlay"></div>
        </div>
        <div class="container position-relative d-flex flex-column align-items-center justify-content-center h-100" style="z-index:2;">
            <div id="hero-anim-container" class="d-flex flex-column align-items-center justify-content-center" style="position:relative;">
                <div id="hero-highlight" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) scaleX(0);width:800px;height:340px;background:rgba(30,64,175,0.10);border:2.5px solid #3b82f6;box-shadow:0 0 32px 8px #3b82f6a0;filter:blur(0.5px);border-radius:22px;z-index:1;opacity:0;transition:opacity 0.5s,transform 1.1s cubic-bezier(.4,0,.2,1);"></div>
                <h2 id="hero-title" class="fw-bold text-center mb-3 hero-title">
                    Transforme avaliações<br>em prova social que vende
                </h2>
                <p id="hero-subtitle" class="text-center mb-0" style="font-size:1.35rem;color:rgba(255,255,255,0.92);max-width:600px;margin-left:auto;margin-right:auto;filter:drop-shadow(0 0 12px #6a7bbd60);opacity:0;z-index:2;position:relative;transition:opacity 0.7s cubic-bezier(.4,0,.2,1);margin-top:1.2rem;">
                    Implemente na sua loja e veja os resultados na prática
                </p>
                <div class="reaction-balloons left">
                    <div class="balloon balloon-star"><i class="fa fa-star"></i></div>
                    <div class="balloon balloon-smile"><i class="fa fa-smile"></i></div>
                </div>
                <div class="reaction-balloons right">
                    <div class="balloon balloon-heart"><i class="fa fa-heart"></i></div>
                    <div class="balloon balloon-like"><i class="fa fa-thumbs-up"></i></div>
                </div>
            </div>
        </div>
        <style>
            @media (max-width: 600px) {
                #hero-title { font-size: 2rem; }
                #hero-highlight { padding: 1.2rem 0.7rem; min-width: 0; max-width: 98vw; }
            }
        </style>
        <script>
        // Quadriculado Canvas
        window.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('quadriculado-bg');
            if(canvas) {
                const ctx = canvas.getContext('2d');
                function resizeCanvas() {
                    canvas.width = canvas.offsetWidth;
                    canvas.height = canvas.offsetHeight;
                }
                resizeCanvas();
                window.addEventListener('resize', resizeCanvas);
                function drawGrid() {
                    ctx.clearRect(0,0,canvas.width,canvas.height);
                    ctx.strokeStyle = '#6a7bbd33';
                    ctx.lineWidth = 1;
                    const step = 32;
                    for(let x=0;x<canvas.width;x+=step){ctx.beginPath();ctx.moveTo(x,0);ctx.lineTo(x,canvas.height);ctx.stroke();}
                    for(let y=0;y<canvas.height;y+=step){ctx.beginPath();ctx.moveTo(0,y);ctx.lineTo(canvas.width,y);ctx.stroke();}
                }
                drawGrid();
                window.addEventListener('resize', drawGrid);
            }
        });
        // Animação sequencial
        window.addEventListener('DOMContentLoaded', function() {
            setTimeout(()=>{
                document.getElementById('hero-title').style.opacity = 1;
                setTimeout(()=>{
                    document.getElementById('hero-subtitle').style.opacity = 1;
                    setTimeout(()=>{
                        const highlight = document.getElementById('hero-highlight');
                        highlight.style.opacity = 1;
                        highlight.style.transform = 'translate(-50%,-50%) scaleX(1)';
                    }, 600);
                }, 600);
            }, 300);
        });
        // Iluminação que segue o mouse
        const provaSection = document.querySelector('.prova-social-section');
        const overlay = document.getElementById('light-overlay');
        if(provaSection && overlay) {
            provaSection.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                overlay.style.background = `radial-gradient(circle at ${x}% ${y}%, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0.08) 40%, transparent 70%)`;
            });
            provaSection.addEventListener('mouseleave', function() {
                overlay.style.opacity = 0;
            });
            provaSection.addEventListener('mouseenter', function() {
                overlay.style.opacity = 1;
            });
        }
        </script>
    </section>

    <!-- Container de destaque Avaliações -->
    <section class="avaliacoes-destaque-section py-5" style="background: linear-gradient(135deg, #1a1f35 0%, #232b4d 100%);">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6">
                    <div class="avaliacoes-destaque-content pe-lg-5">
                        <h2 class="mb-3" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                            <span class="titulo-degrade-1"><i class="fa fa-star me-2"></i>Mostre que sua loja é confiável de verdade</span>
                        </h2>
                        <p style="font-size:1.15rem;color:#fff;opacity:0.92;line-height:1.6;max-width:520px;">
                            Exiba comentários reais de clientes satisfeitos logo na página inicial. Ao ver outras pessoas recomendando, novos visitantes se sentem mais seguros para comprar. Transforme visitantes em compradores fiéis com avaliações autênticas. Conquiste credibilidade e aumente sua autoridade automaticamente.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 mb-lg-0 text-center d-flex align-items-center justify-content-center">
                    <div class="avaliacoes-destaque-image" style="width:100%;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ asset('assets/img/favoritos/avaliacoes.png') }}" alt="Avaliações Destaque" class="img-fluid" style="max-width:620px;max-height:500px;border-radius:24px;box-shadow:0 8px 32px rgba(61,90,252,0.10);">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Container de depoimentos Avaliações -->
    <section class="avaliacoes-depoimentos-section py-5" style="background: linear-gradient(135deg, #1a1f35 0%, #232b4d 100%);">
        <div class="container">
            <div class="row align-items-center flex-column flex-lg-row">
                <div class="col-lg-6 mb-lg-0 text-center order-1 order-lg-1 d-flex align-items-center justify-content-center">
                    <div class="avaliacoes-depoimentos-image" style="width:100%;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ asset('assets/img/favoritos/avaliacoes.png') }}" alt="Avaliações Produto" class="img-fluid" style="max-width:620px;max-height:500px;border-radius:24px;box-shadow:0 8px 32px rgba(139,92,246,0.10);">
                    </div>
                </div>
                <div class="col-lg-6 order-2 order-lg-2">
                    <div class="avaliacoes-depoimentos-content ps-lg-5 text-start">
                        <h2 class="mb-3" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                            <span class="titulo-degrade-2"><i class="fa fa-comments me-2"></i>Mostre avaliações reais de clientes nas páginas dos produtos</span>
                        </h2>
                        <p style="font-size:1.15rem;color:#fff;opacity:0.92;line-height:1.6;max-width:520px;">
                            Ao exibir depoimentos autênticos, você reduz objeções e encurta o caminho até a conversão. Clientes indecisos se sentem mais seguros ao ver que outras pessoas tiveram uma boa experiência. A prova social gera confiança imediata e reduz as dúvidas na hora da decisão.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Container de incentivo Avaliações -->
    <section class="avaliacoes-incentivo-section py-5" style="background: linear-gradient(135deg, #1a1f35 0%, #232b4d 100%);">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6">
                    <div class="avaliacoes-incentivo-content pe-lg-5">
                        <h2 class="mb-3" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                            <span class="titulo-degrade-3"><i class="fa fa-gift me-2"></i>Incentive avaliações com recompensas</span>
                        </h2>
                        <p style="font-size:1.15rem;color:#fff;opacity:0.92;line-height:1.6;max-width:520px;">
                            Ofereça cupons de desconto para quem avaliar seus produtos. Essa estratégia estimula mais feedbacks, aumenta a prova social e impulsiona suas vendas com credibilidade real.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 mb-lg-0 text-center d-flex align-items-center justify-content-center">
                    <div class="avaliacoes-incentivo-image" style="width:100%;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ asset('assets/img/favoritos/avaliacoes.png') }}" alt="Incentivo Avaliações" class="img-fluid" style="max-width:620px;max-height:500px;border-radius:24px;box-shadow:0 8px 32px rgba(255,107,53,0.10);">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Container de importação de avaliações -->
    <section class="avaliacoes-import-section py-5" style="background: linear-gradient(135deg, #1a1f35 0%, #232b4d 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0 text-center d-flex align-items-center justify-content-center">
                    <div class="avaliacoes-import-image" style="width:100%;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ asset('assets/img/favoritos/avaliacoes.png') }}" alt="Importe Avaliações" class="img-fluid" style="max-width:620px;max-height:500px;border-radius:24px;box-shadow:0 8px 32px rgba(30,41,59,0.10);">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="avaliacoes-import-content ps-lg-5">
                        <h2 class="mb-3" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                            <span class="titulo-degrade-4"><i class="fa fa-cloud-upload-alt me-2"></i>Aproveite as avaliações que você já conquistou</span>
                        </h2>
                        <p style="font-size:1.15rem;color:#fff;opacity:0.92;line-height:1.6;max-width:520px;">
                            Importe facilmente os comentários e avaliações da sua loja na Shein, AliExpress ou Temu. Reforce sua credibilidade desde o primeiro dia, usando provas reais que você já tem para aumentar a confiança e acelerar as vendas na sua nova loja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Container de dados e confiança -->
    <section class="avaliacoes-dados-section py-5" style="background: linear-gradient(135deg, #1a1f35 0%, #232b4d 100%);">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6">
                    <div class="avaliacoes-dados-content pe-lg-5">
                        <h2 class="mb-3" style="font-size:2.2rem;font-weight:800;line-height:1.2;">
                            <span class="titulo-degrade-5"><i class="fa fa-chart-line me-2"></i>Dados que geram confiança e aumentam suas conversões</span>
                        </h2>
                        <p style="font-size:1.15rem;color:#fff;opacity:0.92;line-height:1.6;max-width:520px;">
                            Acompanhe quais produtos recebem mais avaliações, comentários positivos e engajamento dos clientes. Use esses dados para destacar produtos estratégicos, reforçar a prova social e impulsionar as vendas com base na credibilidade da sua loja.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 mb-lg-0 text-center d-flex align-items-center justify-content-center">
                    <div class="avaliacoes-dados-image" style="width:100%;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ asset('assets/img/favoritos/avaliacoes.png') }}" alt="Dados e Confiança" class="img-fluid" style="max-width:620px;max-height:500px;border-radius:24px;box-shadow:0 8px 32px rgba(37,99,235,0.10);">
                    </div>
                </div>
            </div>
        </div>
    </section>



    @include('components.landing-page.footer')
</body>
</html>
