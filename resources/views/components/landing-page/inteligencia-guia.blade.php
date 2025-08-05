<section class="inteligencia-hero-section">
  <div class="container inteligencia-hero-container">
    <!-- Texto principal -->
    <div class="ecom-text text-center mb-5">
      <h2 class="ecom-title">Inteligência que guia</h2>
      <p class="ecom-subtitle">Nada de achismo. Com Operizy, você entende e age com precisão.</p>
      <a href="#" class="btn inteligencia-btn-cta mt-3">Começar agora</a>
    </div>

    <!-- Linha com as 4 imagens organizadas -->
    <div class="row ecom-image-row justify-content-center align-items-center position-relative">
      <!-- Imagem 1 -->
      <div class="col-md-3 mb-4 mb-md-0 d-flex justify-content-center">
        <img src="{{ asset('assets/img/Design-premium/Design-premium.webp') }}" alt="Relatórios de Favoritos" class="img-fluid ecom-img ecom-img-side">
      </div>

      <!-- Imagem central maior -->
      <div class="col-md-4 mb-4 mb-md-0 text-center d-flex justify-content-center align-items-center">
        <img src="{{ asset('assets/img/Design-premium/Design-premium.webp') }}" class="img-fluid ecom-img-central">
      </div>

      <!-- Imagem 3 com sobreposição -->
      <div class="col-md-3 position-relative mb-4 mb-md-0 d-flex justify-content-center">
        <img src="{{ asset('assets/img/Design-premium/Design-premium.webp') }}" class="img-fluid ecom-img ecom-img-side">
        <!-- Imagem sobreposta -->
        <img src="{{ asset('assets/img/Design-premium/Design-premium.webp') }}" class="ecom-overlay-img">
      </div>
    </div>
  </div>
</section>

<style>
.inteligencia-hero-section {
  min-height: 100vh;
  height: 100vh;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(120deg, #10192a 0%, #232946 100%);
  color: #fff;
  font-family: 'Inter', sans-serif;
  padding: 0;
  box-shadow: 0 0 32px rgba(30,25,60,0.10);
  overflow: hidden;
}
.inteligencia-hero-container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
  overflow: visible;
}
.ecom-title {
  font-size: 2.8rem;
  font-weight: 800;
  background: linear-gradient(90deg, #ff6b35 10%, #fff 60%, #8b5cf6 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin-bottom: 18px;
  letter-spacing: 1.2px;
  text-shadow: 0 2px 12px rgba(30,25,60,0.10), 0 1px 2px rgba(0,0,0,0.08);
  position: relative;
}
.ecom-title::after {
  content: '';
  display: block;
  width: 60px;
  height: 4px;
  margin: 16px auto 0 auto;
  border-radius: 2px;
  background: linear-gradient(90deg, #ff6b35 10%, #8b5cf6 100%);
  opacity: 0.7;
  margin-top: 12px;
}
.ecom-subtitle {
  font-size: 1.25rem;
  color: #fff3e0;
  margin-bottom: 24px;
  letter-spacing: 0.5px;
  text-shadow: 0 1px 8px rgba(30,25,60,0.10);
}
.ecom-btn-primary {
  background: linear-gradient(90deg, #ff6b35 10%, #8b5cf6 100%);
  color: #fff;
  border: none;
  border-radius: 24px;
  padding: 14px 44px;
  font-size: 1.15rem;
  font-weight: bold;
  margin-bottom: 32px;
  margin-top: 8px;
  cursor: pointer;
  box-shadow: 0 2px 12px rgba(30,25,60,0.10);
  transition: background 0.3s, box-shadow 0.3s;
  text-decoration: none;
}
.ecom-btn-primary:hover {
  background: linear-gradient(90deg, #8b5cf6 10%, #ff6b35 100%);
  box-shadow: 0 4px 24px rgba(30,25,60,0.18);
}
.inteligencia-btn-cta {
  display: inline-block;
  background: linear-gradient(90deg, #ff6b35 0%, #8b5cf6 100%);
  color: #fff;
  border: none;
  border-radius: 32px;
  padding: 10px 28px;
  font-size: 1rem;
  font-weight: 600;
  margin-bottom: 40px;
  margin-top: 16px;
  cursor: pointer;
  box-shadow: 0 6px 32px rgba(139,92,246,0.18), 0 2px 8px rgba(255,107,53,0.10);
  transition: background 0.3s, box-shadow 0.3s, color 0.3s, transform 0.2s;
  text-decoration: none;
  letter-spacing: 0.7px;
  text-shadow: 0 2px 8px rgba(30,25,60,0.10);
  position: relative;
  overflow: hidden;
}
.inteligencia-btn-cta::after {
  content: '';
  position: absolute;
  left: 0; top: 0; right: 0; bottom: 0;
  background: linear-gradient(120deg, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0.04) 100%);
  opacity: 0.5;
  border-radius: 32px;
  pointer-events: none;
}
.inteligencia-btn-cta:hover, .inteligencia-btn-cta:focus {
  background: linear-gradient(90deg, #8b5cf6 0%, #ff6b35 100%);
  color: #fff;
  box-shadow: 0 8px 40px rgba(139,92,246,0.28), 0 4px 16px rgba(255,107,53,0.18);
  transform: translateY(-2px) scale(1.04);
  text-decoration: none;
}
.ecom-img-central {
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(30,25,60,0.18);
  max-width: 340px;
  width: 100%;
  height: 260px;
  object-fit: cover;
  transform: scale(1.10);
  z-index: 2;
}
.ecom-img-side {
  border-radius: 12px;
  box-shadow: 0 4px 18px rgba(255,107,53,0.10);
  max-width: 180px;
  width: 100%;
  height: 140px;
  object-fit: cover;
  transform: scale(1.05);
  z-index: 1;
}
.ecom-overlay-img {
  position: absolute;
  bottom: 0;
  right: 0;
  width: 60%;
  border-radius: 10px;
  box-shadow: 0 8px 32px rgba(255,107,53,0.18);
  transform: translate(30%, 30%) scale(1.05);
  z-index: 3;
}
@media (max-width: 1200px) {
  .inteligencia-hero-container {
    max-width: 98vw;
    padding: 0 8px;
  }
  .ecom-img-central {
    max-width: 260px;
    height: 160px;
  }
  .ecom-img-side {
    max-width: 120px;
    height: 90px;
  }
}
@media (max-width: 991px) {
  .ecom-title {
    font-size: 2.1rem;
  }
}
@media (max-width: 768px) {
  .inteligencia-hero-section {
    min-height: 60vh;
    padding: 40px 0;
  }
  .ecom-title {
    font-size: 1.5rem;
  }
  .ecom-img-central {
    transform: scale(1);
    max-width: 140px;
    height: 80px;
  }
  .ecom-img-side {
    transform: scale(1);
    max-width: 60px;
    height: 40px;
  }
  .ecom-overlay-img {
    position: static;
    transform: none;
    width: 100%;
    margin-top: 1rem;
  }
}
</style>