<section class="promocoes-section">
  <div class="promocoes-container">
    <div class="promocoes-text text-center mb-5">
      <h2 class="promocoes-title">Promoções de alta performance</h2>
      <p class="promocoes-subtitle">
        Venda mais com inteligência. Estimule recorrência e aumente seu ticket médio.
      </p>
      <a href="#" class="promocoes-btn">Começar agora</a>
    </div>
    <div class="promocoes-img-wrapper d-flex justify-content-center">
      <img src="{{ asset('assets/img/promocoes/sua loja izy.png') }}" alt="Promoções de alta performance" class="promocoes-img img-fluid">
    </div>
  </div>
</section>

<style>
.promocoes-section {
  width: 100%;
  display: flex;
  justify-content: center;
  background: linear-gradient(135deg, #0d0e15 0%, #1a1c29 100%);
  color: #fff;
  font-family: 'Inter', sans-serif;
  padding: 80px 20px;
}

.promocoes-container {
  width: 100%;
  max-width: 1140px;
  margin: 0 auto;
}

.promocoes-title {
  font-size: 2.6rem;
  font-weight: 800;
  color: #ffffff;
  margin-bottom: 16px;
  line-height: 1.2;
}

.promocoes-title::after {
  content: '';
  display: block;
  width: 60px;
  height: 3px;
  background: #4FD1C5;
  margin: 14px auto 0;
  border-radius: 2px;
}

.promocoes-subtitle {
  font-size: 1.2rem;
  color: #c9cdda;
  max-width: 600px;
  margin: 0 auto 32px;
  line-height: 1.6;
}

.promocoes-btn {
  display: inline-block;
  background: linear-gradient(90deg, #4FD1C5, #2c9ab7);
  color: #ffffff;
  border: none;
  border-radius: 50px;
  padding: 16px 42px;
  font-size: 1rem;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 4px 20px rgba(79, 209, 197, 0.35);
}

.promocoes-btn:hover {
  background: linear-gradient(90deg, #2c9ab7, #4FD1C5);
  transform: translateY(-2px);
  box-shadow: 0 6px 28px rgba(79, 209, 197, 0.45);
}

.promocoes-img-wrapper {
  margin-top: 32px;
}

.promocoes-img {
  width: 80%;
  max-width: 420px;
  border-radius: 12px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
  object-fit: cover;
}

@media (max-width: 991px) {
  .promocoes-title {
    font-size: 2rem;
  }
  .promocoes-img {
    max-width: 300px;
  }
}

@media (max-width: 768px) {
  .promocoes-title {
    font-size: 1.5rem;
  }
  .promocoes-subtitle {
    font-size: 1rem;
  }
  .promocoes-btn-modern {
    padding: 12px 32px;
    font-size: 0.95rem;
  }
  .promocoes-img {
    max-width: 200px;
  }
}
</style>
