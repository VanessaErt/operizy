<!-- Adiciona Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
<section class="modelos-container">
  <div class="topo">
    <h2>
      <span>Todos</span> <span>os</span> <span>modelos</span> <span>de</span> <span>venda</span> <span>em</span> <span>um</span> <span>só</span> <span>lugar</span>
    </h2>
    <p>
      <span>Com</span> <span>a</span> <span>Operizy,</span> <span>você</span> <span>escolhe</span> <span>como</span> <span>quer</span> <span>vender</span> <span>e</span> <span>nós</span> <span>cuidamos</span> <span>do</span> <span>resto.</span>
    </p>
  </div>

  <div class="box-conteudo">
    <div class="carrossel"></div>
  </div>
  <div class="cards-modelos">
    <div class="card reveal-card">
      <h3><span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;"><i class="fas fa-store fa-lg" style="color:#f25c24;"></i></span> <span style="color:#e6369b;">Loja física e virtual</span></h3>
      <p>Controle físico e online num só lugar, com estoque e vendas integrados.</p>
      <button>Vender Presencial</button>
    </div>
    <div class="card reveal-card">
      <h3><span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;"><i class="fas fa-shopping-basket fa-lg" style="color:#f25c24;"></i></span> <span style="color:#e6369b;">Marketplaces</span></h3>
      <p>Venda na Shopee, Mercado Livre, Amazon e outros sem complicação.</p>
      <button>Vender em Marketplaces</button>
    </div>
    <div class="card reveal-card">
      <h3><span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;"><i class="fas fa-truck-loading fa-lg" style="color:#f25c24;"></i></span> <span style="color:#e6369b;">Dropshipping</span></h3>
      <p>Venda sem estoque com fornecedores prontos para despachar.</p>
      <button>Começar Dropshipping</button>
    </div>
    <div class="card reveal-card">
      <h3><span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;"><i class="fas fa-tshirt fa-lg" style="color:#f25c24;"></i></span> <span style="color:#e6369b;">Print on Demand</span></h3>
      <p>Monte sua marca sem estoque, com produtos personalizados.</p>
      <button>Criar Marca</button>
    </div>
    <div class="card reveal-card">
      <h3><span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;"><i class="fas fa-briefcase fa-lg" style="color:#f25c24;"></i></span> <span style="color:#e6369b;">B2B com regras por cliente</span></h3>
      <p>Ofereça catálogos, preços e condições exclusivas para vendas no atacado.</p>
      <button>Vender no Atacado</button>
    </div>
    <div class="card reveal-card">
      <h3><span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;"><i class="fas fa-users fa-lg" style="color:#f25c24;"></i></span> <span style="color:#e6369b;">Afiliados</span></h3>
      <p>Tenha parceiros vendendo por você e ganhando comissões.</p>
      <button>Ativar Afiliados</button>
    </div>
  </div>
</section>




<style>
 .modelos-container {
  padding: 80px 40px;
  background: linear-gradient(to right, #0d0d0d, #1a1f30);
  color: #fff;
  font-family: 'Inter', sans-serif;
  text-align: center;
}

/* Centralizar melhor o título e subtítulo */
.modelos-container .topo {
  max-width: 700px;
  margin: 0 auto 50px auto;
}

.modelos-container .topo h2 {
  font-size: 2.8rem;
  font-weight: 800;
  background: linear-gradient(90deg, #f25c24 10%, #e6369b 60%, #7f5fff 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin-bottom: 16px;
  letter-spacing: 1.5px;
  text-shadow: 0 2px 16px rgba(230,54,155,0.10), 0 1px 2px rgba(0,0,0,0.10);
  position: relative;
}

/* Linha decorativa animada abaixo do título */
.modelos-container .topo h2::after {
  content: '';
  display: block;
  width: 80px;
  height: 4px;
  margin: 18px auto 0 auto;
  border-radius: 2px;
  background: linear-gradient(90deg, #f25c24 10%, #e6369b 60%, #7f5fff 100%);
  animation: destaqueLinha 2s infinite alternate;
}

@keyframes destaqueLinha {
  0% { width: 60px; opacity: 0.7; }
  100% { width: 120px; opacity: 1; }
}

.modelos-container .topo p {
  font-size: 1.18rem;
  color: #fff;
  line-height: 1.7;
  letter-spacing: 0.5px;
  margin-bottom: 0;
  text-shadow: 0 1px 8px rgba(230,54,155,0.10);
}

.modelos-container .topo p span {
  background: none !important;
  color: #fff !important;
  -webkit-background-clip: initial !important;
  -webkit-text-fill-color: #fff !important;
  transition: color 0.2s, -webkit-text-fill-color 0.2s;
  cursor: pointer;
}

.modelos-container .topo p span:hover {
  background: linear-gradient(90deg, #f25c24 10%, #e6369b 60%, #7f5fff 100%) !important;
  -webkit-background-clip: text !important;
  -webkit-text-fill-color: transparent !important;
  color: transparent !important;
}

/* Novo container com fundo claro dentro do container principal */
.box-conteudo {
  background: linear-gradient(135deg, #f25c24 0%, #e6369b 100%); /* cor de destaque bonita */
  padding: 40px 10px; /* padding reduzido */
  border-radius: 24px;
  max-width: 1200px;
  margin: 0 auto;
  box-shadow: 0 0 30px rgba(255, 255, 255, 0.04);
  min-height: 400px; /* garantir altura maior */
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

/* Carrossel */
.carrossel {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1px;
  overflow: hidden;
  border-radius: 20px;
  height: 320px;
  max-width: 100%;
  margin-left: auto;
  margin-right: auto;
  padding: 0;
}

.carrossel img {
  width: 29%;
  max-height: 90%;
  height: auto;
  border-radius: 12px;
  opacity: 0;
  transform: translateY(30px) scale(0.95);
  transition: all 0.8s cubic-bezier(.4,2,.6,1);
  position: relative;
  object-fit: contain;
  display: block;
  margin: 0 auto;
}

.carrossel img.ativo {
  opacity: 1;
  transform: translateY(0) scale(1);
}

/* Cards de modelos */
.cards-modelos {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px; 
  text-align: left;
  margin-top: 50px;
  justify-items: center;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
}

@media (max-width: 1100px) {
  .cards-modelos {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (max-width: 700px) {
  .cards-modelos {
    grid-template-columns: 1fr;
  }
}

.cards-modelos .card {
  background: rgba(30, 32, 38, 0.55);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border-radius: 16px;
  border-top: 4px solid #e6369b;
  border-bottom: none;
  border-left: none;
  border-right: none;
  box-shadow: 0 4px 24px 0 rgba(0,0,0,0.10);
  padding: 30px 16px;
  max-width: 100%;
  width: 100%;
  min-height: 260px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: box-shadow 0.3s, transform 0.3s, opacity 0.6s, filter 0.6s;
}

/* Animação de entrada dos cards */
.reveal-card {
    opacity: 0;
    transform: translateY(40px) scale(0.98);
    filter: blur(2px);
    transition: opacity 0.7s cubic-bezier(.4,2,.6,1), transform 0.7s cubic-bezier(.4,2,.6,1), filter 0.7s;
}
.reveal-card.active {
    opacity: 1;
    transform: translateY(0) scale(1);
    filter: blur(0);
}

.cards-modelos .card:hover {
  box-shadow: 0 8px 32px 0 rgba(230,54,155,0.18), 0 1.5px 8px 0 rgba(242,92,36,0.10);
  transform: translateY(-6px) scale(1.03);
}

.cards-modelos .card button {
  background: linear-gradient(to right, #f25c24, #e6369b);
  border: none;
  color: white;
  padding: 8px 0; /* menos alto */
  border-radius: 30px;
  font-weight: bold;
  cursor: pointer;
  font-size: 0.88rem;
  transition: background 0.3s, box-shadow 0.3s;
  box-shadow: 0 2px 8px 0 rgba(230,54,155,0.10);
  width: 80%;
  min-width: 180px;
  max-width: 260px;
  display: block;
  margin: 0 auto;
  white-space: nowrap;
}

.cards-modelos .card button:hover {
  background: linear-gradient(to right, #e6369b, #f25c24);
  box-shadow: 0 4px 16px 0 rgba(230,54,155,0.18);
}

.cards-modelos .card h3 {
  color: #e6369b;
  font-size: 1.25rem; /* título maior */
  margin-bottom: 10px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.cards-modelos .card p {
  color: #ccc;
  font-size: 0.95rem;
  margin-bottom: 20px;
  min-height: 48px; /* altura mínima para alinhar textos */
  display: flex;
  align-items: center;
}

.modelos-container .topo h2 span,
.modelos-container .topo p span {
  transition: color 0.2s, -webkit-text-fill-color 0.2s;
  cursor: pointer;
}

.modelos-container .topo h2 span:hover,
.modelos-container .topo p span:hover {
  color: #fff !important;
  -webkit-text-fill-color: #fff !important;
  background: none !important;
}

.modelos-container .topo h2,
.modelos-container .topo p {
  text-shadow:
    0 2px 12px rgba(0,0,0,0.10),
    0 1px 2px rgba(0,0,0,0.08);
}

@media (max-width: 1200px) {
  .carrossel img {
    flex: 0 0 45vw;
    max-width: 45vw;
  }
}
@media (max-width: 900px) {
  .modelos-container {
    padding: 32px 4px;
  }
  .modelos-container .topo {
    max-width: 98vw;
    margin-bottom: 32px;
  }
  .modelos-container .topo h2 {
    font-size: 2rem;
    margin-bottom: 10px;
  }
  .modelos-container .topo p {
    font-size: 1rem;
  }
  .box-conteudo {
    padding: 12px 0;
    min-height: 180px;
  }
  .carrossel {
    display: flex;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    gap: 0;
    height: 180px;
    padding: 0 8vw;
    -webkit-overflow-scrolling: touch;
  }
  .carrossel img {
    flex: 0 0 80vw;
    max-width: 80vw;
    margin: 0 2vw;
    scroll-snap-align: center;
    border-radius: 16px;
    box-shadow: 0 4px 24px 0 rgba(0,0,0,0.10);
    transition: transform 0.4s;
  }
  .cards-modelos {
    grid-template-columns: 1fr;
    gap: 18px;
    margin-top: 24px;
    padding-left: 10px;
    padding-right: 10px;
  }
  .cards-modelos .card {
    min-width: 0;
    max-width: 100%;
    padding: 20px 10px;
  }
  .cards-modelos .card h3 {
    font-size: 1.05rem;
    gap: 8px;
  }
  .cards-modelos .card p {
    font-size: 0.92rem;
    min-height: 36px;
  }
  .cards-modelos .card button {
    font-size: 0.85rem;
    min-width: 120px;
    max-width: 100%;
    padding: 8px 0;
  }
}
@media (max-width: 600px) {
  .modelos-container .topo h2 {
    font-size: 1.3rem;
  }
  .carrossel {
    height: 120px;
    padding: 0 4vw;
  }
  .carrossel img {
    flex: 0 0 90vw;
    max-width: 90vw;
    margin: 0 1vw;
  }
  .cards-modelos {
    gap: 10px;
    padding-left: 4px;
    padding-right: 4px;
  }
  .cards-modelos .card {
    padding: 12px 4px;
  }
}
</style>

<script>
  const imagens = [
    "{{ asset('assets/img/modelos-de-venda/1.png') }}",
    "{{ asset('assets/img/modelos-de-venda/2.png') }}",
    "{{ asset('assets/img/modelos-de-venda/3.png') }}",
    "{{ asset('assets/img/modelos-de-venda/4.png') }}",
    "{{ asset('assets/img/modelos-de-venda/5.png') }}",
    "{{ asset('assets/img/modelos-de-venda/6.png') }}"
  ];

  const carrossel = document.querySelector('.carrossel');
  let currentIndex = 0;
  const imagensPorVez = 3;
  const tempoTroca = 3000; // ms

  function mostrarImagens() {
    carrossel.innerHTML = '';
    for (let i = 0; i < imagensPorVez; i++) {
      const imgIndex = (currentIndex + i) % imagens.length;
      const img = document.createElement('img');
      img.src = imagens[imgIndex];
      img.alt = `Modelo ${imgIndex + 1}`;
      if (imgIndex >= 3) { // imagens 4, 5, 6 (índice 3, 4, 5)
        img.classList.add('menor');
      }
      carrossel.appendChild(img);
      setTimeout(() => img.classList.add('ativo'), 100 + i * 150);
    }
  }

  function proxima() {
    currentIndex = (currentIndex + imagensPorVez) % imagens.length;
    mostrarImagens();
  }

  mostrarImagens();
  setInterval(proxima, tempoTroca);
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.reveal-card');
    const observer = new window.IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Adiciona delay incremental para cada card
                const index = Array.from(cards).indexOf(entry.target);
                entry.target.style.transitionDelay = (index * 0.18) + 's';
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15
    });
    cards.forEach(card => {
        observer.observe(card);
    });
});
</script>