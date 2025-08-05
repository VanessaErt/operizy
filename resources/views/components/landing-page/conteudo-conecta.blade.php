<section class="conecta-section">
  <div class="conecta-titulo-fixo">Conquiste, Converta e Venda Mais</div>
  <div class="conecta-titulo-animado">
    <span id="conecta-titulo-texto">Conteúdo que conecta, retém e vende</span>
  </div>
  <div class="conecta-cards">
    <!-- Card 1 -->
    <div class="conecta-card">
      <img src="/assets/img/conteudo-conecta/conteudo-conecta.png" alt="Feed da loja">
      <h3>Feed da loja</h3>
      <p>Exiba seus produtos em um feed de vídeos com rolagem contínua, semelhante às redes sociais. Mantenha o cliente assistindo por mais tempo, gerando mais interesse e aumentando suas chances de conversão.</p>
      <button class="conecta-card-btn">Começar agora</button>
    </div>
    <!-- Card 2 -->
    <div class="conecta-card">
      <img src="/assets/img/conteudo-conecta/conteudo-conecta.png" alt="Stories">
      <h3>Stories</h3>
      <p>Ofereça uma experiência interativa com vídeos curtos em todas as páginas do seu site. Capture a atenção do cliente e esclareça dúvidas com conteúdos visuais e envolventes, incentivando a tomada de decisão.</p>
      <button class="conecta-card-btn">Começar agora</button>
    </div>
    <!-- Card 3 -->
    <div class="conecta-card">
      <img src="/assets/img/conteudo-conecta/conteudo-conecta.png" alt="Vitrine Dinâmica">
      <h3>Vitrine Dinâmica</h3>
      <p>Destaque seus produtos de forma moderna e atrativa. Apresente seus itens através de um formato visual prático, incentivando os visitantes a explorar mais e impulsionando suas vendas.</p>
      <button class="conecta-card-btn">Começar agora</button>
    </div>
    <!-- Card 4 -->
    <div class="conecta-card">
      <img src="/assets/img/conteudo-conecta/conteudo-conecta.png" alt="Destaques da Loja">
      <h3>Destaques da Loja</h3>
      <p>Mostre conteúdos em vídeo inspirados nas redes sociais para responder às dúvidas mais frequentes e acelerar o processo de decisão de compra de forma simples e eficiente.</p>
      <button class="conecta-card-btn">Começar agora</button>
    </div>
    <!-- Card 5 -->
    <div class="conecta-card">
      <img src="/assets/img/conteudo-conecta/conteudo-conecta.png" alt="Destaques de Produto">
      <h3>Destaques de Produto</h3>
      <p>Quebre objeções dos clientes com vídeos organizados por temas. Responda perguntas comuns de forma clara e objetiva diretamente na página do produto, facilitando a conversão.</p>
      <button class="conecta-card-btn">Começar agora</button>
    </div>
  </div>
</section>

<style>
.conecta-section {
  background: linear-gradient(135deg, #000000, #0e1124);
  padding: 64px 24px 48px 24px;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.conecta-titulo-fixo {
  font-family: 'Inter', sans-serif;
  font-size: 3rem;
  font-weight: 900;
  color: #fff;
  text-align: center;
  text-shadow:
    0 3px 6px rgba(0, 0, 0, 0.6),
    0 8px 20px rgba(0, 0, 0, 0.4);
}
.conecta-titulo-animado {
  font-family: 'Inter', sans-serif;
  font-size: 2.4rem;
  font-weight: 800;
  color: #fff;
  text-align: center;
  margin-bottom: 3rem;
  min-height: 60px;
  letter-spacing: -1px;
  background: linear-gradient(90deg, #f25c24 10%, #e6369b 60%, #7f5fff 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  transition: all 0.5s;
}
#conecta-titulo-texto {
  transition: opacity 0.5s;
  display: inline-block;
}
.conecta-cards {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 25px;
  width: 100%;
  max-width: 1400px;
}
.conecta-card {
    background: #ffffff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
  backdrop-filter: blur(16px);
  border-radius: 18px;
  padding: 0 0 28px 0;
  max-width: 270px;
  min-width: 200px;
  width: 100%;
  display: flex;
  flex-direction: column;
  align-items: stretch;
  text-align: left;
  transition: box-shadow 0.3s, transform 0.3s;
  height: 100%;
  color: #1A1A1A;
}
.conecta-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 18px 18px 0 0;
  margin-bottom: 18px;
  background: none;
}
.conecta-card h3 {
  font-size: 1.18rem;
  font-weight: 700;
  color: #7f5fff;
  margin-bottom: 10px;
  margin-top: 0;
  padding: 0 22px;
}
.conecta-card p {
    color: #333333;
  font-size: 0.98rem;
  line-height: 1.5;
  margin: 0 0 18px 0;
  padding: 0 22px;
  min-height: 90px;
}
.conecta-card:hover {
    box-shadow: 0 16px 40px rgba(127, 95, 255, 0.18); 
    transform: translateY(-6px) scale(1.03);
}
.conecta-card-btn {
  margin: 0 22px 0 22px;
  background: #7f5fff;
  color: #fff;
  border: none;
  border-radius: 999px;
  font-size: 1rem;
  font-weight: 700;
  padding: 12px 0;
  box-shadow: 0 2px 8px 0 rgba(44,193,255,0.10);
  cursor: pointer;
  transition: background 0.3s, box-shadow 0.3s;
  display: block;
  width: calc(100% - 44px);
  margin-top: auto;
}
.conecta-card-btn:hover {
    background: #6a4ee6;
  box-shadow: 0 4px 16px 0 rgba(44,193,255,0.18);
}
@media (max-width: 1100px) {
  .conecta-cards {
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
  }
  .conecta-card { max-width: 220px; padding: 24px 10px; }
}
@media (max-width: 700px) {
  .conecta-cards {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  .conecta-card { width: 100%; max-width: 400px; margin: 0 auto; }
  .conecta-titulo-animado { font-size: 1.3rem; }
}
</style>
<script>
const frases = [
  'Conteúdo que conecta, retém e vende',
  'Mais conversão, menos CAC',
  'Carrinho no vídeo, compra sem barreiras'
];
let idx = 0;
const el = document.getElementById('conecta-titulo-texto');
setInterval(() => {
  el.style.opacity = 0;
  setTimeout(() => {
    idx = (idx + 1) % frases.length;
    el.textContent = frases[idx];
    el.style.opacity = 1;
  }, 400);
}, 3500);
</script>
