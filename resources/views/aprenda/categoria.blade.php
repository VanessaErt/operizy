<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($categoria) }} - Aprenda - Operizy</title>
    <link href="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/css/tokenix-template.webflow.shared.fb7293760.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/scrollbar.css') }}">
    <style>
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
    
    .articles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }
    
    .article-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    
    .article-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    }
    
    .article-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(45deg, #4443a7, #3d5afc);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        position: relative;
    }
    
    .article-content {
        padding: 1.5rem;
    }
    
    .article-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 0.75rem;
        line-height: 1.4;
    }
    
    .article-description {
        color: #666;
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    
    .article-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid #f0f0f0;
    }
    
    .read-time {
        color: #888;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .breadcrumb {
        margin-bottom: 2rem;
    }
    
    .breadcrumb a {
        color: #4443a7;
        text-decoration: none;
    }
    
    .breadcrumb a:hover {
        text-decoration: underline;
    }
    
    .category-title {
        color: #1a1a1a;
        margin-bottom: 1rem;
    }
    
    .category-description {
        color: #666;
        font-size: 1.1rem;
        line-height: 1.6;
    }
    </style>
</head>

<body>
    @include('components.landing-page.header')
    
    <section class="hero-area-section" style="padding-bottom: 80px;">
        <div class="container">
            <div class="hero-wrapper" style="padding-top: 140px;">
                <div class="breadcrumb">
                    <a href="/landing-page/aprenda">Aprenda</a> / {{ ucfirst($categoria) }}
                </div>
                
                <div class="hero-heading has_blurred_anim">
                    <h1 class="hero-title category-title">Artigos sobre {{ ucfirst($categoria) }}</h1>
                    <p class="hero-para category-description">
                        @if($categoria == 'produtos')
                            Tudo sobre gerenciamento de produtos, cadastro, otimização e organização da sua loja virtual.
                        @elseif($categoria == 'vendas')
                            Estratégias e técnicas para aumentar suas vendas e melhorar suas conversões.
                        @elseif($categoria == 'integracao')
                            Guias para integrar sua loja com marketplaces e outras plataformas.
                        @elseif($categoria == 'marketing')
                            Campanhas de marketing, email marketing e estratégias para promover sua loja.
                        @endif
                    </p>
                </div>
                
                <div class="articles-grid">
                    @foreach($artigos as $artigo)
                    <div class="article-card" onclick="window.location.href='{{ route('aprenda.artigo', ['categoria' => $categoria, 'slug' => $artigo['slug']]) }}'">
                        <div class="article-image">
                            @if($categoria == 'produtos')
                                <i class="fa fa-box"></i>
                            @elseif($categoria == 'vendas')
                                <i class="fa fa-chart-line"></i>
                            @elseif($categoria == 'integracao')
                                <i class="fa fa-plug"></i>
                            @elseif($categoria == 'marketing')
                                <i class="fa fa-bullhorn"></i>
                            @endif
                        </div>
                        <div class="article-content">
                            <h3 class="article-title">{{ $artigo['titulo'] }}</h3>
                            <p class="article-description">{{ $artigo['descricao'] }}</p>
                            <div class="article-meta">
                                <span class="read-time">
                                    <i class="fa fa-clock"></i>
                                    {{ $artigo['tempo_leitura'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('components.landing-page.newsletter')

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
        var form = document.getElementById('newsletterForm');
        var successMsg = document.getElementById('newsletterSuccess');
        if(form && successMsg) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                form.reset();
                successMsg.classList.add('show');
                setTimeout(function() {
                    successMsg.classList.remove('show');
                }, 3500);
            });
        }
    });
    </script>
</body>
</html>