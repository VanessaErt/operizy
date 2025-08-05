<!-- AOS para animações -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
  .academy-section {
    background: linear-gradient(to right, #1a1f30, #0d0d0d);
    padding: 60px 20px;
    color: white;
    font-family: 'Poppins', sans-serif;
  }

  .academy-header {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 35px;
  }

  .academy-header svg {
  width: 50px;
  height: 50px;
  flex-shrink: 0;
  filter: drop-shadow(0 3px 3px rgba(0, 0, 0, 0.5));
}

.academy-title {
  font-size: 2.8rem;
  font-weight: 800;
  color: white;
  margin: 0;
  text-shadow:
     0 4px 24px rgba(0,0,0,0.35),
     0 1.5px 0 #222,
     0 0 8px rgba(31,38,135,0.18);
}

.academy-subtitle {
  text-align: center;
  font-size: 1.2rem;
  color: #bbb;
  max-width: 650px;
  margin: 15px auto 35px;
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.4);
}

  .academy-cards-row {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
    box-shadow: 0 8px 32px 0 rgba(31,38,135,0.10), 0 1.5px 8px 0 rgba(0,0,0,0.10);
    border-radius: 24px;
    padding: 10px 0;
  }

  .academy-card {
    background: #202437;
    border: 1px solid #333;
    border-radius: 20px;
    max-width: 340px;
    width: 100%;
    text-align: center;
    padding: 25px 20px 30px;
    transition: 0.4s;
    position: relative;
    overflow: hidden;
  }

  .academy-card:hover {
    border: 2px solid transparent;
    background:
      linear-gradient(#202437, #202437) padding-box,
      linear-gradient(45deg, #00f0ff, #f700ff) border-box;
    background-clip: padding-box, border-box;
  }

  .academy-card:hover .academy-card-button {
    opacity: 1;
    transform: translateY(0);
  }

  .academy-card img {
  width: 100%;
  max-height: 180px;
  object-fit: contain;
  margin-bottom: 15px;
  display: block;
  margin-left: auto;
  margin-right: auto;
  filter: drop-shadow(0 10px 10px rgba(0, 0, 0, 0.4));
}

  .academy-premium {
    font-size: 0.7rem;
    background-color: #f1c40f;
    color: black;
    padding: 4px 10px;
    border-radius: 12px;
    font-weight: bold;
    margin-bottom: 10px;
    display: inline-block;
  }

  .academy-card-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 10px;
    color: white;
  }

  .academy-card-text {
    font-size: 1rem;
    color: #bbb;
  }

  .academy-card-button {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 25px;
    background-color: white;
    color: black;
    font-weight: 600;
    border-radius: 25px;
    font-size: 0.95rem;
    transition: 0.3s;
    opacity: 0;
    transform: translateY(10px);
  }

  .academy-card-button:hover {
    background-color: #e4e4e4;
  }

  @media (max-width: 768px) {
    .academy-header {
      flex-direction: column;
    }
  }
</style>

<section class="academy-section">
  <div class="academy-header" data-aos="fade-right">
    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M32 4L2 16L32 28L62 16L32 4Z" fill="#ffffff"/>
      <path d="M12 24V36C12 43.732 20.954 50 32 50C43.046 50 52 43.732 52 36V24L32 32L12 24Z" fill="#ffffff"/>
      <path d="M32 28V60" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>
      <circle cx="32" cy="60" r="2" fill="#ffffff"/>
    </svg>
    <h2 class="academy-title">Operizy Academy</h2>
  </div>

  <p class="academy-subtitle" data-aos="fade-up">
    Aprenda, evolua e venda mais com treinamentos práticos que te ajudam a crescer.
  </p>

  <div class="academy-cards-row">
    <div class="academy-card" data-aos="fade-up">
      <img src="{{ asset('assets/img/operizy-academy/1.png') }}" alt="Imagem Mentoria">
      <span class="academy-premium">Premium</span>
      <div class="academy-card-title">Lives e Mentoria</div>
      <p class="academy-card-text">
        Conteúdos e lives divididas em Trilha de Negócio e Trilha Técnica, para te ajudar a subir de nível.
      </p>
      <a href="#" class="academy-card-button">Teste Grátis</a>
    </div>

    <div class="academy-card" data-aos="fade-up" data-aos-delay="150">
      <img src="{{ asset('assets/img/operizy-academy/2.png') }}" alt="Imagem Comunidade">
      <span class="academy-premium">Premium</span>
      <div class="academy-card-title">Comunidade</div>
      <p class="academy-card-text">
        Encontros frequentes para troca de experiências e crescimento conjunto.
      </p>
      <a href="#" class="academy-card-button">Teste Grátis</a>
    </div>
  </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true });</script>
