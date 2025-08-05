

<!-- Footer Component -->
<footer class="op-footer">
    <div class="op-footer-container container-fluid px-4">
        <div class="op-footer-row row justify-content-between px-md-4">
            <!-- Logo e Descrição -->
            <div class="op-footer-col op-footer-col-brand col-12 col-md-4 mb-6 mb-md-0">
                <div class="op-footer-brand">
                    <img src="{{ asset('assets/imagens/logo.png') }}" alt="Operizy" class="op-footer-logo">
                    <p class="op-footer-description">
                        A Operizy é uma plataforma de e-commerce completa que permite criar, gerenciar e escalar sua loja online com autonomia e inteligência. Com recursos como dropshipping nacional, print on demand, B2B, afiliados e campanhas personalizadas, atende desde iniciantes até quem já vende em alto volume. A solução ideal para quem busca uma loja virtual profissional, fácil de usar e pronta para crescer.
                    </p>
                </div>
                <div class="op-footer-social">
                    <a href="#" class="op-footer-social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="op-footer-social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="op-footer-social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="op-footer-social-link" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-7">
                <div class="row justify-content-end">
                    <!-- Links OPERIZY -->
                    <div class="op-footer-col op-footer-col-links col-12 col-md-4 mb-4">
                        <h4 class="op-footer-title">Institucional</h4>
                        <ul class="op-footer-links">
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Planos</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Quem somos</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Termos de uso</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Privacidade</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Ouvidoria</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Status</a></li>
                        </ul>
                    </div>

                    <!-- Links PRODUTOS -->
                    <div class="op-footer-col op-footer-col-links col-12 col-md-4 mb-4">
                        <h4 class="op-footer-title">Aprenda</h4>
                        <ul class="op-footer-links">
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Materiais</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Blog</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Comunidade</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Central de ajuda</a></li>
                        </ul>
                    </div>

                    <!-- Links SUPORTE -->
                    <div class="op-footer-col op-footer-col-links col-12 col-md-4 mb-4">
                        <h4 class="op-footer-title">SERVIÇOS</h4>
                        <ul class="op-footer-links">
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Loja de aplicativos</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Loja de temas</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Loja de serviços e soluções</a></li>
                            <li class="op-footer-link-item"><a href="#" class="op-footer-link">Quero ser parceiro</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Linha divisória -->
        <div class="op-footer-divider-container">
            <div class="op-footer-divider"></div>
        </div>

        <!-- Copyright e Links Legais -->
        <div class="op-footer-bottom row text-center">
            <div class="op-footer-col col-12 col-md-6 mb-3 mb-md-0">
                <p class="op-footer-copyright">© {{ date('Y') }} Operizy. Todos os direitos reservados.</p>
            </div>
            <div class="op-footer-col col-12 col-md-6">
                <div class="op-footer-legal">
                    <a href="#" class="op-footer-legal-link">Termos</a>
                    <a href="#" class="op-footer-legal-link">Privacidade</a>
                    <a href="#" class="op-footer-legal-link">Cookies</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Botão Voltar ao Topo -->
    <button id="voltarAoTopo" class="voltar-ao-topo" aria-label="Voltar ao topo">
        <i class="fas fa-arrow-up"></i>
    </button>

    <style>
        .voltar-ao-topo {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #0066FF;
            color: white;
            border: none;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            z-index: 1000;
            font-family: 'Inter', sans-serif;        }

        .voltar-ao-topo:hover {
            background-color: #0052CC;
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .voltar-ao-topo.mostrar {
            display: flex;
        }

        @media (max-width: 991px) {
            .op-footer-col-brand {
                text-align: center;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
                margin-bottom: 3rem;
            }

            .op-footer-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .op-footer-logo {
                margin-bottom: 1.5rem;
            }

            .op-footer-description {
                text-align: center;
                max-width: 600px;
                margin: 0 auto 2rem;
            }

            .op-footer-social {
                display: flex;
                justify-content: center;
                gap: 1.5rem;
            }

            .op-footer-social-link {
                margin: 0;
            }
        }

        @media (max-width: 768px) {
            .voltar-ao-topo {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
                font-size: 18px;
            }

            .op-footer-col-links {
                text-align: center;
                margin-bottom: 2rem !important;
            }

            .op-footer-title {
                margin-bottom: 1rem;
            }

            .op-footer-links {
                padding-left: 0;
            }

            .op-footer-link-item {
                margin-bottom: 0.8rem;
            }

            .op-footer-col-brand {
                text-align: center;
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            .op-footer-social {
                justify-content: center;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const botaoTopo = document.getElementById('voltarAoTopo');
            
            // Mostrar/ocultar o botão baseado na posição da página
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    botaoTopo.classList.add('mostrar');
                } else {
                    botaoTopo.classList.remove('mostrar');
                }
            });

            // Função para rolar suavemente ao topo
            botaoTopo.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>
</footer>

