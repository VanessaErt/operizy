<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function landing_page_index() { return view('landing-page.index'); }
    public function landing_page_favoritos() { return view('landing-page.favoritos'); }
    public function landing_page_avaliacoes() { return view('landing-page.avaliacoes'); }
    public function landing_page_planos() { return view('landing-page.planos'); }
    public function landing_page_aprenda() { return view('landing-page.aprenda'); }
    public function landing_page_video_ecommerce() { return view('landing-page.video-ecommerce'); }
    public function landing_page_izy_lead() { return view('landing-page.izy-lead'); }
    public function landing_page_buscas_inteligentes() { return view('landing-page.buscas-inteligentes'); }
    public function landing_page_vitrine_recomendacoes() { return view('landing-page.vitrine-recomendacoes'); }
    public function landing_page_crm() { return view('landing-page.crm'); }
    public function landing_page_cadastro_inteligente() { return view('landing-page.cadastro-inteligente'); }
    public function landing_page_trocas_devolucoes() { return view('landing-page.trocas-devolucoes'); }
    public function landing_page_live_shop() { return view('landing-page.live-shop'); }
    public function landing_page_promocoes_marketing() { return view('landing-page.promocoes-marketing'); }
    public function landing_page_afiliados() { return view('landing-page.afiliados'); }
    public function landing_page_print_demand() { return view('landing-page.print-demand'); }
    public function landing_page_dropshipping() { return view('landing-page.dropshipping'); }
    public function landing_page_atacado_b2b() { return view('landing-page.atacado-b2b'); }
    public function landing_page_trade() { return view('landing-page.trade'); }
    public function landing_page_pdv() { return view('landing-page.pdv'); }
    public function landing_page_marketplaces() { return view('landing-page.marketplaces'); }
    public function landing_page_analise_performance() { return view('landing-page.analise-performance'); }
    public function landing_page_multi_contas() { return view('landing-page.multi-contas'); }

    public function aprenda_categoria($categoria)
    {
        $artigos = $this->getArtigosPorCategoria($categoria);
        
        // Use a view específica para marketing
        if ($categoria === 'marketing') {
            return view('aprenda.marketing', [
                'categoria' => $categoria,
                'artigos' => $artigos
            ]);
        }
        
        return view('aprenda.categoria', [
            'categoria' => $categoria,
            'artigos' => $artigos
        ]);
    }

    public function aprenda_artigo($categoria, $slug)
    {
        $artigo = $this->getArtigo($categoria, $slug);
        
        if (!$artigo) {
            abort(404);
        }
        
        return view('aprenda.artigo', [
            'artigo' => $artigo,
            'categoria' => $categoria
        ]);
    }

    private function getArtigosPorCategoria($categoria)
    {
        $artigos = $this->getTodosArtigos();
        return $artigos[$categoria] ?? [];
    }

    private function getArtigo($categoria, $slug)
    {
        $artigos = $this->getArtigosPorCategoria($categoria);
        return collect($artigos)->firstWhere('slug', $slug);
    }

    private function getTodosArtigos()
    {
        return [
            'produtos' => [
                [
                    'id' => 1,
                    'titulo' => 'Como cadastrar produtos no Operizy',
                    'slug' => 'como-cadastrar-produtos',
                    'descricao' => 'Aprenda o passo a passo para adicionar produtos à sua loja virtual',
                    'conteudo' => '<h2>Como cadastrar produtos no Operizy</h2><p>Neste guia, você aprenderá como cadastrar produtos de forma eficiente na plataforma Operizy...</p>',
                    'imagem' => 'produtos-cadastro.jpg',
                    'tempo_leitura' => '5 min'
                ],
                [
                    'id' => 2,
                    'titulo' => 'Organizando categorias de produtos',
                    'slug' => 'organizando-categorias-produtos',
                    'descricao' => 'Estruture melhor sua loja organizando produtos por categorias',
                    'conteudo' => '<h2>Organizando categorias de produtos</h2><p>Uma boa organização de categorias é fundamental para o sucesso da sua loja...</p>',
                    'imagem' => 'categorias-produtos.jpg',
                    'tempo_leitura' => '8 min'
                ],
                [
                    'id' => 3,
                    'titulo' => 'Otimização de imagens de produtos',
                    'slug' => 'otimizacao-imagens-produtos',
                    'descricao' => 'Aprenda a otimizar imagens para melhorar a performance da sua loja',
                    'conteudo' => '<h2>Otimização de imagens de produtos</h2><p>Imagens otimizadas são essenciais para uma boa experiência do usuário...</p>',
                    'imagem' => 'otimizacao-imagens.jpg',
                    'tempo_leitura' => '6 min'
                ]
            ],
            'vendas' => [
                [
                    'id' => 4,
                    'titulo' => 'Estratégias para aumentar vendas',
                    'slug' => 'estrategias-aumentar-vendas',
                    'descricao' => 'Técnicas comprovadas para impulsionar suas vendas online',
                    'conteudo' => '<h2>Estratégias para aumentar vendas</h2><p>Descubra as melhores práticas para aumentar suas conversões...</p>',
                    'imagem' => 'estrategias-vendas.jpg',
                    'tempo_leitura' => '12 min'
                ],
                [
                    'id' => 5,
                    'titulo' => 'Análise de métricas de vendas',
                    'slug' => 'analise-metricas-vendas',
                    'descricao' => 'Como interpretar dados de vendas para tomar melhores decisões',
                    'conteudo' => '<h2>Análise de métricas de vendas</h2><p>Entenda os principais indicadores que você deve acompanhar...</p>',
                    'imagem' => 'metricas-vendas.jpg',
                    'tempo_leitura' => '10 min'
                ]
            ],
            'integracao' => [
                [
                    'id' => 6,
                    'titulo' => 'Integrando com marketplaces',
                    'slug' => 'integrando-marketplaces',
                    'descricao' => 'Conecte sua loja aos principais marketplaces do Brasil',
                    'conteudo' => '<h2>Integrando com marketplaces</h2><p>Expanda seu alcance vendendo nos principais marketplaces...</p>',
                    'imagem' => 'integracao-marketplaces.jpg',
                    'tempo_leitura' => '15 min'
                ]
            ],
            'marketing' => [
                [
                    'id' => 7,
                    'titulo' => 'Criando campanhas de email marketing',
                    'slug' => 'campanhas-email-marketing',
                    'descricao' => 'Aprenda a criar campanhas eficazes de email marketing',
                    'conteudo' => '<h2>Criando campanhas de email marketing</h2><p>O email marketing ainda é uma das ferramentas mais eficazes para e-commerce. Neste guia completo, você aprenderá desde os fundamentos até estratégias avançadas.</p><h3>Por que o email marketing funciona?</h3><p>Com um ROI médio de $42 para cada $1 investido, o email marketing oferece o melhor retorno sobre investimento entre todos os canais de marketing digital.</p><h3>Tipos de campanhas essenciais</h3><ul><li>Emails de boas-vindas</li><li>Campanhas promocionais</li><li>Newsletters informativas</li><li>Emails de carrinho abandonado</li><li>Campanhas de reativação</li></ul><h3>Melhores práticas</h3><p>Para criar campanhas eficazes, foque em personalização, segmentação adequada e teste A/B constante. Lembre-se: o assunto é crucial para a taxa de abertura.</p>',
                    'imagem' => 'email-marketing.jpg',
                    'tempo_leitura' => '12 min'
                ],
                [
                    'id' => 8,
                    'titulo' => 'Como recuperar carrinhos abandonados',
                    'slug' => 'recuperar-carrinhos-abandonados',
                    'descricao' => 'Estratégias eficazes para recuperar vendas perdidas',
                    'conteudo' => '<h2>Como recuperar carrinhos abandonados</h2><p>O abandono de carrinho é um dos maiores desafios do e-commerce, com taxa média de 70%. Descubra como recuperar essas vendas perdidas.</p><h3>Principais causas do abandono</h3><ul><li>Custos de frete altos</li><li>Processo de checkout complexo</li><li>Falta de opções de pagamento</li><li>Preocupações com segurança</li><li>Apenas navegando, sem intenção de compra</li></ul><h3>Estratégias de recuperação</h3><p>Implemente uma sequência de emails automatizada: primeiro email em 1 hora, segundo em 24h e terceiro em 72h. Ofereça incentivos progressivos e remova barreiras identificadas.</p>',
                    'imagem' => 'carrinho-abandonado.jpg',
                    'tempo_leitura' => '10 min'
                ],
                [
                    'id' => 9,
                    'titulo' => 'SEO para e-commerce: guia completo',
                    'slug' => 'seo-ecommerce-guia',
                    'descricao' => 'Otimize sua loja para aparecer no Google',
                    'conteudo' => '<h2>SEO para e-commerce: guia completo</h2><p>O SEO é fundamental para atrair tráfego orgânico qualificado para sua loja virtual. Aprenda as melhores práticas específicas para e-commerce.</p><h3>SEO técnico para lojas virtuais</h3><ul><li>Velocidade de carregamento</li><li>Mobile-first indexing</li><li>Estrutura de URLs amigáveis</li><li>Schema markup para produtos</li><li>Otimização de imagens</li></ul><h3>Otimização de produtos</h3><p>Cada página de produto deve ser otimizada com título único, descrição detalhada, imagens otimizadas e reviews de clientes. Use palavras-chave de cauda longa.</p>',
                    'imagem' => 'seo-ecommerce.jpg',
                    'tempo_leitura' => '15 min'
                ],
                [
                    'id' => 10,
                    'titulo' => 'Google Ads para e-commerce',
                    'slug' => 'google-ads-ecommerce',
                    'descricao' => 'Primeiros passos com anúncios pagos',
                    'conteudo' => '<h2>Google Ads para e-commerce</h2><p>Os anúncios do Google podem acelerar significativamente o crescimento da sua loja virtual quando bem configurados.</p><h3>Tipos de campanhas essenciais</h3><ul><li>Google Shopping (produtos)</li><li>Campanhas de Pesquisa (palavras-chave)</li><li>Display (remarketing)</li><li>YouTube (vídeos promocionais)</li></ul><h3>Configuração inicial</h3><p>Comece com o Google Shopping conectando seu feed de produtos. Configure o acompanhamento de conversões e defina um orçamento inicial conservador para testes.</p>',
                    'imagem' => 'google-ads.jpg',
                    'tempo_leitura' => '11 min'
                ]
            ]
        ];
    }
} 