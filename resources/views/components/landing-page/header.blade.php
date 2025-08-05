 <!-- Header -->
<nav class="operizy-navbar">
    <div class="operizy-header-container">
        <a class="operizy-brand" href="{{ route('landing-page') }}">
            <img src="{{ asset('assets/imagens/logo.png') }}" alt="Operizy" class="operizy-brand-img">
        </a>
        
        <button class="operizy-mobile-toggle d-lg-none" type="button" id="sidebarToggle">
            <span class="operizy-mobile-icon"></span>
        </button>
        
        <div class="operizy-nav-collapse" id="navbarNav">
            <ul class="operizy-nav-list">
                <li class="operizy-nav-item">
                    <a class="operizy-nav-link" href="{{ route('landing-page') }}">Home</a>
                </li>
                <li class="operizy-nav-item">
                    <a class="operizy-nav-link" href="{{ route('landing-page.planos') }}">Planos</a>
                </li>
                <li class="operizy-nav-item operizy-mega-menu d-none d-lg-block">
                    <a class="operizy-nav-link" href="#" role="button" onclick="toggleMenu(event, this)">
                        Recursos
                        <i class="fas fa-chevron-down operizy-dropdown-icon"></i>
                    </a>
                    <div class="operizy-mega-dropdown">
                        <div class="container-fluid">
                            <div class="row">
                                <!-- Canais de vendas -->
                                <div class="col-md-3">
                                    <h6 class="operizy-dropdown-title">
                                        <i class="fas fa-shopping-cart"></i>
                                        Canais de vendas
                                    </h6>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.marketplaces') }}">Marketplaces</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.afiliados') }}">Afiliados</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.pdv') }}">PDV</a>
                                    <a class="operizy-dropdown-link" href="#">Google</a>
                                    <a class="operizy-dropdown-link" href="#">Meta</a>
                                    <a class="operizy-dropdown-link" href="#">Tiktok shop</a>
                                </div>
                                
                                <!-- Soluções -->
                                <div class="col-md-3">
                                    <h6 class="operizy-dropdown-title">
                                        <i class="fas fa-cogs"></i>
                                        Soluções
                                    </h6>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.dropshipping') }}">Dropshipping - By Operizy</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.print-demand') }}">Print on demand - By Operizy</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.trade') }}">Trade - By Operizy</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.atacado-b2b') }}">Atacado & B2B</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.multi-contas') }}">Multi-Contas</a>
                                    <a class="operizy-dropdown-link" href="#">Integração</a>
                                    <div class="operizy-dropdown-divider"></div>
                                    <a class="operizy-dropdown-link operizy-featured" href="#">Migre sua loja</a>
                                    <a class="operizy-dropdown-link operizy-featured" href="#">Aplicativo Operizy</a>
                                </div>
                                
                                <!-- Ecossistema -->
                                <div class="col-md-3">
                                    <h6 class="operizy-dropdown-title">
                                        <i class="fas fa-network-wired"></i>
                                        Ecossistema
                                    </h6>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.analise-performance') }}">Análise de performance & Dados</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.video-ecommerce') }}">Vídeo e-commerce</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.favoritos') }}">Favoritos (Lista de desejos)</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.avaliacoes') }}">Avaliações & Reviews</a>
                                    <a class="operizy-dropdown-link operizy-featured" href="{{ route('landing-page.live-shop') }}">Live shop</a>
                                    <a class="operizy-dropdown-link operizy-featured" href="#">Provador virtual</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.izy-lead') }}">Izy Lead (Pop-ups)</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.buscas-inteligentes') }}">Buscas inteligentes</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.vitrine-recomendacoes') }}">Vitrine de recomendações</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.cadastro-inteligente') }}">Cadastro inteligente de produtos</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.trocas-devolucoes') }}">Trocas e devoluções</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.crm') }}">CRM & atendimento</a>
                                    <a class="operizy-dropdown-link" href="{{ route('landing-page.promocoes-marketing') }}">Promoções e Marketing</a>
                                </div>
                                
                                <!-- Parceiros -->  
                                <div class="col-md-3">
                                    <h6 class="operizy-dropdown-title">
                                        <i class="fas fa-handshake"></i>
                                        Parceiros
                                    </h6>
                                    <a class="operizy-dropdown-link" href="#">Loja de serviços</a>
                                    <a class="operizy-dropdown-link" href="#">Quero ser parceiro</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="operizy-nav-item">
                    <a class="operizy-nav-link" href="#">Temas</a>
                </li>
                <li class="operizy-nav-item">
                    <a class="operizy-nav-link" href="{{ route('landing-page.aprenda') }}">Aprenda</a>
                </li>
            </ul>
            
            <div class="operizy-nav-actions">
                <div class="operizy-nav-divider"></div>
                <button class="operizy-btn-login">
                    <i class="far fa-user-circle me-2"></i>
                    Login
                </button>
                <button class="operizy-btn-register">
                    Cadastre-se
                </button>
            </div>
        </div>
    </div>
</nav>

<script>
// Função para controlar o scroll
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.operizy-navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

function toggleMenu(event, element) {
    event.preventDefault();
    const menuItem = element.closest('.operizy-mega-menu');
    
    // Se já estiver aberto, fecha com animação
    if (menuItem.classList.contains('show')) {
        menuItem.classList.remove('show');
    } else {
        // Fecha outros menus que possam estar abertos
        document.querySelectorAll('.operizy-mega-menu.show').forEach(item => {
            item.classList.remove('show');
        });
        // Abre este menu
        menuItem.classList.add('show');
    }
}

// Fecha o menu quando clicar fora dele
document.addEventListener('click', function(event) {
    if (!event.target.closest('.operizy-mega-menu')) {
        document.querySelectorAll('.operizy-mega-menu.show').forEach(item => {
            item.classList.remove('show');
        });
    }
});

// Mantém o menu aberto quando o mouse está sobre ele
const megaMenu = document.querySelector('.operizy-mega-menu');
let timeoutId;

megaMenu.addEventListener('mouseenter', function() {
    if (timeoutId) {
        clearTimeout(timeoutId);
    }
    this.classList.add('show');
});

megaMenu.addEventListener('mouseleave', function() {
    timeoutId = setTimeout(() => {
        if (!this.contains(document.activeElement)) {
            this.classList.remove('show');
        }
    }, 300); // Pequeno delay para uma experiência mais suave
});
</script> 