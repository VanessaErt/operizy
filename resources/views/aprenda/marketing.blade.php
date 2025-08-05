<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing - Aprenda - Operizy</title>
    <link href="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/css/tokenix-template.webflow.shared.fb7293760.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/scrollbar.css') }}">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .marketing-hero-section {
            height: 100vh;
            background: url('https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdb5612f3ceb87940b7f5_bg-img.svg') center center/cover no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .marketing-hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }
        
        
        .marketing-hero-content {
            text-align: center;
            color: white;
            z-index: 2;
            position: relative;
            max-width: 800px;
            padding: 0 20px;
        }
        
        .marketing-hero-title {
            font-size: 4.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .marketing-hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 3rem;
            color: white;
            opacity: 1;
            line-height: 1.6;
        }
        
        .marketing-search-container {
            margin: 48px auto 0 auto; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            gap: 24px; 
            width: 100%; 
            max-width: 700px;
        }
        
        .marketing-search-form {
            width: 100%; 
            display: flex; 
            align-items: center; 
            background: #fff; 
            border-radius: 32px; 
            box-shadow: 0 2px 12px rgba(0,0,0,0.1); 
            border: 1px solid #e0e0e0; 
            padding: 0 8px;
        }
        
        .marketing-search-icon {
            color: #888; 
            font-size: 1.3rem; 
            margin-left: 16px; 
            display: flex; 
            align-items: center;
        }
        
        .marketing-search-box {
            flex: 1; 
            border: none; 
            outline: none; 
            background: transparent; 
            padding: 18px 12px 18px 12px; 
            font-size: 1.15rem; 
            font-family: 'Roboto', sans-serif; 
            color: #222;
        }
        
        .marketing-search-btn {
            background: linear-gradient(45deg, #4443a7, #3d5afc); 
            color: #fff; 
            border: none; 
            border-radius: 24px; 
            padding: 10px 28px; 
            font-size: 1rem; 
            font-family: 'Roboto', sans-serif; 
            font-weight: 500; 
            margin-left: 8px; 
            cursor: pointer; 
            transition: all 0.2s;
        }
        
        
        .marketing-articles-section {
            background: white;
            min-height: 100vh;
            padding: 80px 0;
        }
        
   
        
        .marketing-articles-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: start;
        }
        
        .marketing-article-column {
            padding: 0;
        }
        
        .marketing-column-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            border-bottom: 3px solid #4443a7;
            padding-bottom: 20px;
        }
        
        .marketing-column-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #4443a7, #3d5afc);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 16px;
            font-size: 1.3rem;
        }
        
        .marketing-article-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .marketing-article-item {
            margin-bottom: 24px;
            position: relative;
            padding-left: 24px;
        }
        
        .marketing-article-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 12px;
            width: 8px;
            height: 8px;
            background: #4443a7;
            border-radius: 50%;
        }
        
        .marketing-article-link {
            text-decoration: none;
            color: #333;
            font-size: 1.1rem;
            line-height: 1.7;
            transition: all 0.3s;
            display: block;
            padding: 12px 0;
            border-radius: 8px;
            padding-left: 16px;
            margin-left: -16px;
            font-weight: 500;
        }
        
        .marketing-article-link:hover {
            color: #4443a7;
            background: rgba(68, 67, 167, 0.05);
            transform: translateX(8px);
            padding-left: 24px;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 1;
        }
        
        .hero-star-shape-one {
            position: absolute;
            top: 15%;
            left: 10%;
            width: 60px;
            height: 60px;
        }
        
        .here-star-shape-two {
            position: absolute;
            top: 70%;
            right: 15%;
            width: 40px;
            height: 40px;
        }
        
        
        @media (max-width: 768px) {
            .marketing-hero-title {
                font-size: 2.5rem;
            }
            
            .marketing-hero-subtitle {
                font-size: 1.1rem;
            }
            
            .marketing-articles-grid {
                grid-template-columns: 1fr;
                gap: 60px;
            }
            
            .marketing-column-title {
                font-size: 1.6rem;
            }
        }
.dropdown-wrapper {
    background-color: #fff;
    border: 1px solid #021619;
    border-radius: 8px;
    margin-top: 0;
    padding-top: 20px;
    padding-bottom: 20px;
    overflow: hidden;
    width: 100vw;
}

        .button.cryptocurrency-button.w-inline-block.login-btn-custom {
            background-color:rgba(24, 23, 23, 0.1) !important;
            color: #fff;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            font-size: 14px;
        }
        .button.cryptocurrency-button.w-inline-block.login-btn-custom:hover {
            transform: translateY(-2px);
            background-color: linear-gradient(214deg, #1d83a8, #a06fd6);
        }
        
        .hero-wrapper {
            padding-top: 190px !important;
        }
        .login-header-btn,
        .nav_button_box .button.cryptocurrency-button.w-inline-block {
            height: 52px !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .nav_button_box .button.cryptocurrency-button.w-inline-block .button-title-two {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }
        .login-header-btn {
            background: #11111180;
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 0 32px;
            font-size: 1.1rem;
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            box-shadow: none;
            border-bottom: none;
        }
        .login-header-btn:hover {
            background: #fff;
            color: #111;
        }
        .login-header-btn:hover i {
            color: #111;
        }
        .login-header-btn, .login-header-btn *, .login-header-btn i {
            text-decoration: none !important;
            border-bottom: none !important;
        }
        
        .ns_navigation_flex_box_one {
            position: relative;
        }

        .navigation-dropdown, .dropdown-wrapper {
            position: absolute !important;
            left: 0;
            top: 100%;
            width: 100% !important;
            min-width: 0;
            max-width: none;
            z-index: 1000;
            box-sizing: border-box;
        }

        .dropdown-wrapper[style] {
            width: 100% !important;
        }

/* --- MEGA MENU --- */
.mega-menu {
    position: absolute;
    left: 0;
    top: 100%;
    width: 100%;
    min-width: 900px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 32px #0002;
    padding: 1.5rem 3rem;
    display: none;
    z-index: 1000;
    box-sizing: border-box;
}
.mega-menu.open {
    display: flex;
}
.mega-menu-content {
    display: flex;
    gap: 32px;
    width: 100%;
}
.mega-menu .nav-column {
    flex: 1 1 0;
    min-width: 180px;
    margin-right: 32px;
}
.mega-menu .nav-column:last-child {
    margin-right: 0;
}
@media (max-width: 1100px) {
    .mega-menu {
        flex-direction: column;
        min-width: 0;
        padding: 1rem;
    }
    .mega-menu-content {
        flex-direction: column;
        gap: 16px;
    }
}
.mega-menu .nav-column.parceiros-column .icon-parceiro {
    color: #ff6b35;
    font-size: 1.3rem;
    background: rgba(255, 107, 53, 0.1);
    padding: 0.4rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    margin-right: 8px;
}
.mega-menu .nav-column.parceiros-column .icon-parceiro:hover {
    background: #ff6b35;
    color: #fff;
    transform: scale(1.1);
}
.mega-menu .nav-column .icon-col {
    font-size: 1.3rem;
    background: rgba(255, 107, 53, 0.1);
    padding: 0.4rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    margin-right: 8px;
    color: #ff6b35;
}
.mega-menu .nav-column .icon-col:hover {
    background: #ff6b35;
    color: #fff;
    transform: scale(1.1);
}
.mega-menu .dropdown-title, .mega-menu .dropdown-title strong, .mega-menu .dropdown-link, .mega-menu .dropdown-link div {
    color: #1a1a1a !important;
}
.mega-menu .dropdown-link.laranja-container {
    color: #ff6b35 !important;
    font-weight: 600;
    background: rgba(255, 107, 53, 0.05);
    border: 1px solid rgba(255, 107, 53, 0.2);
    border-radius: 8px;
    padding: 5px 10px;
    margin-top: 5px;
    transition: all 0.3s ease;
    display: inline-block;
}
.mega-menu .dropdown-link.laranja-container:hover {
    background: #ff6b35;
    color: #fff !important;
}
.mega-menu .laranja-stack {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin: 10px 0 0 0;
}
.mega-menu .laranja-stack .dropdown-link {
    color: #ff6b35 !important;
    background: rgba(255, 107, 53, 0.05);
    border: 1px solid rgba(255, 107, 53, 0.2);
    border-radius: 8px;
    padding: 0.5rem 1rem;
    transition: background 0.3s, color 0.3s, transform 0.3s;
    display: block;
    width: 100%;
}
.mega-menu .laranja-stack .dropdown-link div {
    color: inherit !important;
    background: transparent !important;
    transition: none;
}
.mega-menu .laranja-stack .dropdown-link:hover,
.mega-menu .laranja-stack .dropdown-link:focus {
    background: #ff6b35 !important;
    color: #fff !important;
    transform: translateX(5px);
}
.mega-menu .laranja-stack .dropdown-link:hover div,
.mega-menu .laranja-stack .dropdown-link:focus div {
    color: #fff !important;
    background: transparent !important;
}
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):hover,
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):focus {
    background: rgba(255, 107, 53, 0.1) !important;
    color: #ff6b35 !important;
    transform: translateX(5px);
    border-radius: 8px;
    transition: background 0.3s, color 0.3s, transform 0.3s, border-radius 0.3s;
}
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link) div {
    color: inherit !important;
    background: transparent !important;
    transition: none;
}
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):hover div,
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):focus div {
    color: #ff6b35 !important;
    background: transparent !important;
}

    .dropdown-title {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.75rem 0.75rem 1rem 16px;
        border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        margin-bottom: 0.95rem;
    }
    .container-title {
        font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
    }
        
        .marketing-articles-section {
            padding: 60px 0 80px 0;
            background: #fff;
        }
        
        .marketing-articles-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
        }
        
        .marketing-article-column {
            padding: 0;
        }
        
        .marketing-column-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #4443a7;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }
        
        .marketing-column-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4443a7, #3d5afc);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        .marketing-article-list {
            list-style: none;
        }
        
        .marketing-article-item {
            margin-bottom: 20px;
            position: relative;
            padding-left: 20px;
            display: flex;
            align-items: flex-start;
        }
        
        .marketing-article-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            background: #4443a7;
            border-radius: 50%;
            margin-top: 2px;
        }
        
        .marketing-article-link {
            text-decoration: none;
            color: #495057;
            font-size: 1.05rem;
            line-height: 1.6;
            transition: all 0.3s;
            display: block;
            padding: 8px 12px 8px 0;
            border-radius: 8px;
            margin: -8px -12px -8px 0;
            flex: 1;
        }
        
        .marketing-article-link:hover {
            color: #4443a7;
            background: rgba(68, 67, 167, 0.05);
            transform: translateX(5px);
            padding-left: 8px;
        }
        
        .marketing-view-all-container {
            text-align: center;
            margin-top: 50px;
        }
        
        .marketing-view-all-btn {
            display: inline-flex;
            align-items: center;
            padding: 15px 30px;
            background: linear-gradient(135deg, #4443a7, #3d5afc);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(68, 67, 167, 0.3);
        }
        
        .marketing-view-all-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(68, 67, 167, 0.4);
            text-decoration: none;
            color: white;
        }
        
        .marketing-view-all-btn i {
            margin-left: 8px;
        }
        
        @media (max-width: 768px) {
            .marketing-articles-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .marketing-article-column {
                padding: 0;
            }
        }

  
        
        .container {
            max-width: 1680px;
    margin-left: auto;
    margin-right: auto;
    padding-bottom: 0;
    padding-left: 40px;
    padding-right: 40px;
        }

        .footer-logo-img {
            max-height: 46.65px !important;
            height: 46.65px !important;
            width: auto !important;
        }
        .custom-footer-cols {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: space-between;
            max-width: 1100px;
            margin: 0 auto;
            padding-left: 32px;
            padding-right: 32px;
        }
        .custom-footer-col {
            min-width: 180px;
            flex: 1 1 0;
        }
        @media (max-width: 900px) {
            .custom-footer-cols {
                flex-direction: column;
                gap: 16px;
                padding-left: 12px;
                padding-right: 12px;
            }
        }
        .footer-section, .footer-section * {
            font-family: 'Roboto', sans-serif !important;
        }
        .footer-top {
            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            align-items: flex-start;
            gap: 32px;
        }
        .custom-footer-logo-col {
            flex: 0 0 520px;
            max-width: 520px;
            padding-left: 32px;
        }
        @media (max-width: 900px) {
            .custom-footer-logo-col {
                max-width: 100%;
                width: 100%;
                padding-left: 0;
            }
        }
        .footer-links-cols {
            display: flex;
            flex: 1 1 0;
            justify-content: flex-end;
            gap: 32px;
        }
        .footer-links-cols .custom-footer-col {
            min-width: 150px;
            flex: 0 1 180px;
        }
        @media (max-width: 900px) {
            .footer-top {
                flex-direction: column;
                gap: 16px;
            }
            .footer-links-cols {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            .custom-footer-logo-col {
                max-width: 100%;
                width: 100%;
            }
        }

    </style>
</head>

<body>
    <section class="marketing-hero-section">
        <div class="marketing-hero-content">
            <div class="hero-heading has_blurred_anim">
                <h1 class="marketing-hero-title">Marketing e Estratégias de Vendas</h1>
                <p class="marketing-hero-subtitle">Descubra as melhores estratégias de marketing digital e técnicas de conversão para impulsionar suas vendas online</p>
            </div>
            <div class="marketing-search-container has_blurred_anim">
                <form class="marketing-search-form">
                    <span class="marketing-search-icon"><i class="fa fa-search"></i></span>
                    <input type="text" class="marketing-search-box" placeholder="Buscar por estratégias de marketing...">
                    <button type="submit" class="marketing-search-btn">Buscar</button>
                </form>
            </div>
        </div>
        <div class="hero-overlay"><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdbd21b63e17a96583013_star-img.svg" loading="lazy" alt="star" class="hero-star-shape-one shiny_star" /><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdda12eac88a665aeff51_star-img%20(1).svg" loading="lazy" alt="star" class="here-star-shape-two has_rotate_anim" /></div>
    </section>

    <section class="marketing-articles-section">
        <div class="container">
            <div class="marketing-articles-grid">
                <div class="marketing-article-column">
                    <h2 class="marketing-column-title">
                        <div class="marketing-column-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        Estratégias de Marketing
                    </h2>
                    <ul class="marketing-article-list">
                        <li class="marketing-article-item">
                            <a href="{{ route('aprenda.artigo', ['categoria' => 'marketing', 'slug' => 'campanhas-email-marketing']) }}" class="marketing-article-link">
                                Como criar campanhas de email marketing eficazes
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Estratégias de marketing digital para e-commerce
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Como usar redes sociais para promover sua loja
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Marketing de conteúdo para aumentar vendas
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="{{ route('aprenda.artigo', ['categoria' => 'marketing', 'slug' => 'seo-ecommerce-guia']) }}" class="marketing-article-link">
                                SEO para lojas virtuais: guia completo
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="{{ route('aprenda.artigo', ['categoria' => 'marketing', 'slug' => 'google-ads-ecommerce']) }}" class="marketing-article-link">
                                Google Ads para e-commerce: primeiros passos
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="marketing-article-column">
                    <h2 class="marketing-column-title">
                        <div class="marketing-column-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        Conversão e Vendas
                    </h2>
                    <ul class="marketing-article-list">
                        <li class="marketing-article-item">
                            <a href="{{ route('aprenda.artigo', ['categoria' => 'marketing', 'slug' => 'recuperar-carrinhos-abandonados']) }}" class="marketing-article-link">
                                Como recuperar carrinhos abandonados
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Técnicas de cross-sell e up-sell
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Otimização da taxa de conversão (CRO)
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Como criar promoções que convertem
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Personalização da experiência do cliente
                            </a>
                        </li>
                        <li class="marketing-article-item">
                            <a href="#" class="marketing-article-link">
                                Métricas de marketing que realmente importam
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
        </div>
    </section>

    <footer class="footer-section">
        <div class="container">
            <div class="footer-wrapper has_blurred_anim">
                <div class="footer-top">
                    <div class="footer-logo custom-footer-logo-col">
                        <div class="footer-logo-wrap"><a href="/" aria-current="page" class="footer-logo w-inline-block w--current"><img src="{{ asset('assets/imagens/logo.png') }}" loading="lazy" alt="Footer Logo img" class="footer-logo-img" /></a>
                            <p class="footer-para">A Operizy é uma plataforma de e-commerce completa que permite criar, gerenciar e escalar sua loja online com autonomia e inteligência. Com recursos como dropshipping nacional, print on demand, B2B, afiliados e campanhas personalizadas, atende desde iniciantes até quem já vende em alto volume. A solução ideal para quem busca uma loja virtual profissional, fácil de usar e pronta para crescer.<br /></p>
                        </div>
                    </div>
                    <div class="footer-links-cols">
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Institucional</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="/" aria-current="page" class="unoder-link-text w--current">Planos</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Quem somos</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Termos de uso</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Privacidade</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Ouvidoria</a></li>
                            </ul>
                        </div>
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Aprenda</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Blog</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Materiais</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Comunidade</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Central de ajuda</a></li>
                            </ul>
                        </div>
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Serviços</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Loja de aplicativos</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Loja de temas</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Loja de serviços e soluções</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Quero ser parceiro</a></li>
                            </ul>
                        </div>
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Social</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="https://www.instagram.com/" target="_blank" class="unoder-link-text">Instagram</a></li>
                                <li class="unoder-list-item"><a href="https://www.linkedin.com/" target="_blank" class="unoder-link-text">LinkedIn</a></li>
                                <li class="unoder-list-item"><a href="https://www.facebook.com/" target="_blank" class="unoder-link-text">Facebook</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="testimoniel-border-wrapper footer-border">
                    <div class="testimoniel-border-line-left"></div>
                    <div class="testimoniel-border"></div>
                    <div class="testimoniel-border-line-right"></div>
                </div>
                <div class="copy-right">
                    <div class="copy-right-text">© 2025 Operizy. Todos os direitos reservados.</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=6857c979dd78e3f5bf316236" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/js/webflow.schunk.36b8fb49256177c8.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/js/webflow.schunk.2f6736166c8a42f7.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/js/webflow.2209c6cf.1c596a33b4a7baac.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/gsap/3.13.0/gsap.min.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/gsap/3.13.0/ScrollTrigger.min.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/gsap/3.13.0/SplitText.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        gsap.registerPlugin(ScrollTrigger, SplitText);
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            gsap.registerPlugin(ScrollTrigger);

            const blurredItems = document.querySelectorAll(".has_blurred_anim");

            blurredItems.forEach((el, index) => {
                const delayAttr = el.getAttribute("data-delay");
                const delay = delayAttr ? parseFloat(delayAttr) : 0.05 * index;

                gsap.fromTo(el, {
                    scale: 0.7,
                    filter: "blur(100px)",
                    opacity: 0,
                    transformPerspective: 1000
                }, {
                    scale: 1,
                    filter: "blur(0px)",
                    opacity: 1,
                    duration: 1.4,
                    ease: "power3.out",
                    delay: delay,
                    scrollTrigger: {
                        trigger: el,
                        start: "top 90%",
                        toggleActions: "play none none none",
                        once: true
                    }
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            gsap.utils.toArray(".has_rotate_anim").forEach((el) => {
                const speedAttr = el.getAttribute("data-speed");
                const speed = speedAttr ? parseFloat(speedAttr) : 20;

                gsap.to(el, {
                    rotation: 360,
                    duration: speed,
                    ease: "linear",
                    repeat: -1,
                    transformOrigin: "50% 50%"
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            gsap.utils.toArray(".shiny_star").forEach((star) => {
                gsap.to(star, {
                    scale: 1.2,
                    opacity: 1,
                    duration: 0.5,
                    ease: "power1.inOut",
                    yoyo: true,
                    repeat: -1,
                    stagger: {
                        each: 0.2,
                        repeat: -1
                    }
                });
            });
        });

    </script>
    <script type="text/javascript">
        WebFont.load({
            google: {
                families: ["Manrope:regular,500,600,700,800"]
            }
        });
    </script>
    <script type="text/javascript">
        ! function(o, c) {
            var n = c.documentElement,
                t = " w-mod-";
            n.className += t + "js", ("ontouchstart" in o || o.DocumentTouch && c instanceof DocumentTouch) && (n.className += t + "touch")
        }(window, document);
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const recursosBtn = document.getElementById('recursosMenuBtn');
    const megaMenu = document.getElementById('megaMenu');
    recursosBtn.addEventListener('mouseenter', () => megaMenu.classList.add('open'));
    recursosBtn.addEventListener('mouseleave', () => megaMenu.classList.remove('open'));
    megaMenu.addEventListener('mouseenter', () => megaMenu.classList.add('open'));
    megaMenu.addEventListener('mouseleave', () => megaMenu.classList.remove('open'));
});
</script>
    
</body>
</html>