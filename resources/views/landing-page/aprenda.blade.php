<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprenda - Operizy</title>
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

        /* Remove larguras fixas conflitantes */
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
    </style>
</head>

<body>
    <header class="navber">
        <div class="container">
            <div data-collapse="medium" data-animation="default" data-duration="400" data-easing="ease" data-easing2="ease" role="banner" class="ns_navigation w-nav">
                <div class="ns_navigation_flex_box_one" style="position:relative;">
                    <div class="navigation-left"><a href="/" aria-current="page" class="brand w-nav-brand w--current"><img loading="lazy" src="{{ asset('assets/imagens/logo.png') }}" alt="Operizy" class="global-logo" /></a></div>
                    <div class="navigation-right">
                        <nav role="navigation" class="nav-menu-two w-nav-menu">
                            <a href="/" aria-current="page" class="navigation-link w-nav-link w--current">Home</a>
                            <a href="/about-us" class="navigation-link w-nav-link">Planos</a>
                            <a href="/tokens" class="navigation-link w-nav-link">Temas</a>
                            <a href="/tokens" class="navigation-link w-nav-link">Aprenda</a>
                            <div class="dropdown-toggle w-dropdown-toggle" id="recursosMenuBtn">
                                <div class="menu-icon-drodown w-icon-dropdown-toggle"></div>
                                <div>Recursos</div>
                            </div>
                        </nav>
                        <div class="mega-menu" id="megaMenu">
                            <div class="mega-menu-content">
                                <div class="nav-column canais-column">
                                    <div class="dropdown-title">
                                        <span class="icon-col"><i class="fas fa-shopping-cart"></i></span>
                                        <strong class="container-title">Canais de vendas</strong>
                                    </div>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Marketplaces</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Afiliados</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>PDV</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Google</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Meta</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Tiktok shop</div></a>
                                </div>
                                <div class="nav-column solucoes-column">
                                    <div class="dropdown-title">
                                        <span class="icon-col"><i class="fas fa-cogs"></i></span>
                                        <strong class="container-title">Soluções</strong>
                                    </div>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Dropshipping - By Operizy</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Print on demand - By Operizy</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Trade - By Operizy</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Atacado & B2B</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Multi-Contas</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Integração</div></a>
                                    <div class="laranja-stack">
                                        <a href="#" class="dropdown-link w-inline-block"><div>Migre sua loja</div></a>
                                        <a href="#" class="dropdown-link w-inline-block"><div>Aplicativo Operizy</div></a>
                                    </div>
                                </div>
                                <div class="nav-column ecossistema-column">
                                    <div class="dropdown-title">
                                        <span class="icon-col"><i class="fas fa-network-wired"></i></span>
                                        <strong class="container-title">Ecossistema</strong>
                                    </div>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Análise de performance & Dados</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Vídeo e-commerce</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Favoritos (Lista de desejos)</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Avaliações & Reviews</div></a>
                                    <div class="laranja-stack">
                                        <a href="#" class="dropdown-link w-inline-block"><div>Live shop</div></a>
                                        <a href="#" class="dropdown-link w-inline-block"><div>Provador virtual</div></a>
                                    </div>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Izy Lead (Pop-ups)</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Buscas inteligentes</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Vitrine de recomendações</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Cadastro inteligente de produtos</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Trocas e devoluções</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>CRM & atendimento</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Promoções e Marketing</div></a>
                                </div>
                                <div class="nav-column parceiros-column">
                                    <div class="dropdown-title">
                                        <span class="icon-parceiro"><i class="fas fa-handshake"></i></span>
                                        <strong class="container-title">Parceiros</strong>
                                    </div>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Loja de serviços</div></a>
                                    <a href="#" class="dropdown-link w-inline-block"><div>Quero ser parceiro</div></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="nav_button_box" style="display: flex; gap: 10px; align-items: center;">
                        <a href="/login" class="login-header-btn">
                            <i class="fa fa-user"></i> Login
                        </a>
                        <a data-w-id="e605fac6-f5f8-976f-9aff-b4d534862aca" href="/contact" class="button cryptocurrency-button w-inline-block">
                            <div class="button-linear-gradient-color white"></div>
                            <div class="button-title-two about-button-text-color">Cadastre-se</div>
                        </a>
                    </div>
                </div>
            </div>
            <div data-collapse="medium" data-animation="default" data-duration="400" data-easing="ease-out" data-easing2="ease-out" role="banner" class="navigation-mob w-nav">
                <div class="ns_navigation_flex_box"><a href="/" aria-current="page" class="mobail_global_logo w-nav-brand w--current"><img alt="mian_logo" src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/6857de9e45d4f64366472317_Logo.svg" class="mobile-logo" /></a>
                    <nav role="navigation" class="mobile-nav w-nav-menu"><a href="/" aria-current="page" class="mobile-nav-link w-nav-link w--current">Home</a><a href="/about-us" class="mobile-nav-link w-nav-link">About Us</a><a href="/tokens" class="mobile-nav-link w-nav-link">Tokens</a><a href="/blog" class="mobile-nav-link w-nav-link">Blogs</a><a href="/contact" class="mobile-nav-link w-nav-link">Contact</a>
                        <div data-delay="0" data-hover="false" class="mobile-dropdown w-dropdown">
                            <div class="mobile-toggle w-dropdown-toggle">
                                <div class="w-icon-dropdown-toggle"></div>
                                <div>Pages</div>
                            </div>
                            <nav class="dropdown-list w-dropdown-list"><a href="/pricing" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">Pricing</div>
                                    </div>
                                </a><a href="/solutions" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">Solutions</div>
                                    </div>
                                </a><a href="https://tokenix-flowze.webflow.io/401" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">Password Protected</div>
                                    </div>
                                </a><a href="https://tokenix-flowze.webflow.io/404" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">404</div>
                                    </div>
                                </a><a href="/utility/style-guide" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">Style Guide</div>
                                    </div>
                                </a><a href="/utility/instruction" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">Instructions</div>
                                    </div>
                                </a><a href="/utility/changelog" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">Changelog</div>
                                    </div>
                                </a><a href="/utility/license" class="dropdown-link-mobile w-inline-block">
                                    <div class="nav-content-wrap">
                                        <div class="dropdown-title">License</div>
                                    </div>
                                </a></nav>
                        </div>
                    </nav>
                    <div class="lm_mobail_menu_button w-nav-button"><img loading="lazy" src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/6871f3a0907dcf5126939bc1_menu.svg" alt="menu" class="lm_mobail_menu" /></div>
                </div>
            </div>
        </div>
    </header>
    
    <section class="hero-area-section">
        <div class="container">
            <div class="hero-wrapper">
                <div class="hero-athour-wrap has_blurred_anim">
                    <div class="hero-athour">
                        <div class="hero-athour-images-wrap">
                            <div class="hero-athour-images"><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/6857e641a71bb0fcad0ef5a1_Ellipse%203.png" loading="lazy" alt="Hero img" class="hero-img" /></div>
                            <div class="hero-athour-images"><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/6857e64113760a2f76f5f5d7_Ellipse%204.png" loading="lazy" alt="Hero img" class="hero-img" /></div>
                            <div class="hero-athour-images"><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/6857e64045d4f6436649963c_Ellipse%205.png" loading="lazy" alt="Hero img" class="hero-img" /></div>
                        </div>
                        <div class="hero-athour-text">Operizy já ultrapassou 3000+ usuários</div>
                    </div>
                </div>
                <div class="hero-heading has_blurred_anim">
                    <h1 class="hero-title">Como podemos ajudar você hoje?</h1>
                    <p class="hero-para">Encontre tudo o que você precisa para aproveitar ao máximo a plataforma
                    Operizy e impulsionar seu negócio</p>
                </div>
                <div class="hero-search has_blurred_anim" style="margin: 48px auto 0 auto; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 24px; width: 100%; max-width: 700px;">
                    <form class="hero-search-bar" style="width: 100%; display: flex; align-items: center; background: #fff; border-radius: 32px; box-shadow: 0 2px 12px #0001; border: 1px solid #e0e0e0; padding: 0 8px;">
                        <span style="color: #888; font-size: 1.3rem; margin-left: 16px; display: flex; align-items: center;"><i class="fa fa-search"></i></span>
                        <input type="text" class="hero-search-input" placeholder="Buscar por tutoriais, guias ou tópicos de ajuda..." style="flex: 1; border: none; outline: none; background: transparent; padding: 18px 12px 18px 12px; font-size: 1.15rem; font-family: 'Roboto', sans-serif; color: #222;">
                        <button type="submit" style="background: linear-gradient(45deg, #4443a7, #3d5afc); color: #fff; border: none; border-radius: 24px; padding: 10px 28px; font-size: 1rem; font-family: 'Roboto', sans-serif; font-weight: 500; margin-left: 8px; cursor: pointer; transition: all 0.2s;">Buscar</button>
                    </form>
                    <div class="hero-quick-access" style="display: flex; gap: 16px; flex-wrap: nowrap; justify-content: center; width: 100%;">
                        <button class="hero-quick-btn" style="background: linear-gradient(45deg, #4443a7, #3d5afc); color: #fff; border: none; border-radius: 20px; padding: 10px 28px; font-size: 1rem; font-family: 'Roboto', sans-serif; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: all 0.2s;"><i class="fa fa-th-large"></i> Todos</button>
                        <button class="hero-quick-btn" style="background: #f3f4f6; color: #222; border: none; border-radius: 20px; padding: 10px 28px; font-size: 1rem; font-family: 'Roboto', sans-serif; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: all 0.2s;"><i class="fa fa-box"></i> Produtos</button>
                        <button class="hero-quick-btn" style="background: #f3f4f6; color: #222; border: none; border-radius: 20px; padding: 10px 28px; font-size: 1rem; font-family: 'Roboto', sans-serif; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: all 0.2s;"><i class="fa fa-chart-line"></i> Vendas</button>
                        <button class="hero-quick-btn" style="background: #f3f4f6; color: #222; border: none; border-radius: 20px; padding: 10px 28px; font-size: 1rem; font-family: 'Roboto', sans-serif; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: all 0.2s;"><i class="fa fa-plug"></i> Integração</button>
                        <button class="hero-quick-btn" style="background: #f3f4f6; color: #222; border: none; border-radius: 20px; padding: 10px 28px; font-size: 1rem; font-family: 'Roboto', sans-serif; cursor: pointer; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: all 0.2s;"><i class="fa fa-bullhorn"></i> Marketing</button>
                    </div>
                </div>
            </div>
            <div class="hero-broder-shep-wrappwr">
                <div class="hero-border-one"></div>
                <div class="hero-boeder-around"></div>
                <div class="hero-border"></div>
            </div>
        </div>
        <div class="hero-overlay"><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdbd21b63e17a96583013_star-img.svg" loading="lazy" alt="star" class="hero-star-shape-one shiny_star" /><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdda12eac88a665aeff51_star-img%20(1).svg" loading="lazy" alt="star" class="here-star-shape-two has_rotate_anim" /><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bef9d0e346edc93576ee3_39a3c6089ba636aabc72d7af8aca79be_Special%20layer.png" loading="lazy" alt="shape" class="hero_circle_shape img_anim_one" /></div>
    </section>

    @include('components.landing-page.counter-section')

    @include('components.landing-page.cryptocurrency-section')

    @include('components.landing-page.testimoniel-section')
    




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
                        toggleActions: "play none none none", // animation triggers once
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

        gsap.to(".img_anim_one", {
            keyframes: {
                "0%": {
                    x: 0,
                    y: 0
                },
                "25%": {
                    x: -8,
                    y: -8
                },
                "50%": {
                    x: -15,
                    y: -15
                },
                "75%": {
                    x: -8,
                    y: 8
                },
                "100%": {
                    x: 0,
                    y: 0
                }
            },
            duration: 5,
            ease: "none",
            repeat: -1
        });

        gsap.to(".img_anim_two", {
            x: -15,
            y: -15,
            duration: 2.5,
            ease: "power1.inOut",
            yoyo: true,
            repeat: -1
        });

        const tl = gsap.timeline({
            repeat: -1,
            yoyo: true
        });

        tl.to(".img_anim_three", {
                x: -10,
                y: -5,
                duration: 1.2,
                ease: "sine.inOut"
            })
            .to(".img_anim_three", {
                x: -15,
                y: 10,
                duration: 1.4,
                ease: "sine.inOut"
            })
            .to(".img_anim_three", {
                x: 0,
                y: 0,
                duration: 1.2,
                ease: "sine.inOut"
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