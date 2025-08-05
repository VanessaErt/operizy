<!-- Mobile Sidebar -->
<div class="mobile-sidebar" id="mobileSidebar">
    <div class="mobile-sidebar-header">
        <img src="{{ asset('assets/imagens/logo.png') }}" alt="Operizy" class="mobile-logo">
        <button class="close-sidebar" id="closeSidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="mobile-sidebar-content">
        <div class="mobile-nav-item">
            <a href="#" class="mobile-nav-link">Planos</a>
        </div>
        
        <!-- Recursos -->
        <div class="mobile-nav-section">
            <div class="mobile-nav-section-header" data-bs-toggle="collapse" data-bs-target="#recursosCollapse">
                <span>Recursos</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="collapse" id="recursosCollapse">
                <!-- Canais de vendas -->
                <div class="mobile-nav-subsection">
                    <div class="mobile-nav-section-header">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Canais de vendas</span>
                    </div>
                    <a href="#" class="mobile-nav-section-item">Marketplaces</a>
                    <a href="#" class="mobile-nav-section-item">Afiliados</a>
                    <a href="#" class="mobile-nav-section-item">PDV</a>
                    <a href="#" class="mobile-nav-section-item">Google</a>
                    <a href="#" class="mobile-nav-section-item">Meta</a>
                    <a href="#" class="mobile-nav-section-item">Tiktok shop</a>
                </div>
                
                <!-- Soluções -->
                <div class="mobile-nav-subsection">
                    <div class="mobile-nav-section-header">
                        <i class="fas fa-cogs"></i>
                        <span>Soluções</span>
                    </div>
                    <a href="#" class="mobile-nav-section-item">Dropshipping - By Operizy</a>
                    <a href="#" class="mobile-nav-section-item">Print on demand - By Operizy</a>
                    <a href="#" class="mobile-nav-section-item">Trade - By Operizy</a>
                    <a href="#" class="mobile-nav-section-item">Atacado & B2B</a>
                    <a href="#" class="mobile-nav-section-item">Multi-Contas</a>
                    <a href="#" class="mobile-nav-section-item">Integração</a>
                    <a href="#" class="mobile-nav-section-item featured">Migre sua loja</a>
                    <a href="#" class="mobile-nav-section-item featured">Aplicativo Operizy</a>
                </div>
                
                <!-- Ecossistema -->
                <div class="mobile-nav-subsection">
                    <div class="mobile-nav-section-header">
                        <i class="fas fa-network-wired"></i>
                        <span>Ecossistema</span>
                    </div>
                    <a href="#" class="mobile-nav-section-item">Análise de performance & Dados</a>
                    <a href="#" class="mobile-nav-section-item">Vídeo e-commerce</a>
                    <a href="#" class="mobile-nav-section-item">Favoritos (Lista de desejos)</a>
                    <a href="{{ route('landing-page.avaliacoes') }}" class="mobile-nav-section-item">Avaliações & Reviews</a>
                    <a href="#" class="mobile-nav-section-item featured">Live shop</a>
                    <a href="#" class="mobile-nav-section-item featured">Provador virtual</a>
                    <a href="#" class="mobile-nav-section-item">Izy Lead (Pop-ups)</a>
                    <a href="#" class="mobile-nav-section-item">Buscas inteligentes</a>
                    <a href="#" class="mobile-nav-section-item">Vitrine de recomendações</a>
                    <a href="#" class="mobile-nav-section-item">Cadastro inteligente de produtos</a>
                    <a href="#" class="mobile-nav-section-item">Trocas e devoluções</a>
                    <a href="#" class="mobile-nav-section-item">CRM & atendimento</a>
                    <a href="#" class="mobile-nav-section-item">Promoções e Marketing</a>
                </div>
                
                <!-- Parceiros -->
                <div class="mobile-nav-subsection">
                    <div class="mobile-nav-section-header">
                        <i class="fas fa-handshake"></i>
                        <span>Parceiros</span>
                    </div>
                    <a href="#" class="mobile-nav-section-item">Loja de serviços</a>
                    <a href="#" class="mobile-nav-section-item">Quero ser parceiro</a>
                </div>
            </div>
        </div>
        
        <div class="mobile-nav-item">
            <a href="#" class="mobile-nav-link">Temas</a>
        </div>
        <div class="mobile-nav-item">
            <a href="#" class="mobile-nav-link">Aprenda</a>
        </div>
        
        <!-- Botões de ação -->
        <div class="mobile-action-buttons">
            <button class="btn btn-login w-100 mb-2">
                <i class="fas fa-user me-2"></i>
                Login
            </button>
            <button class="btn btn-register w-100">
                Cadastre-se
            </button>
        </div>
    </div>
</div> 