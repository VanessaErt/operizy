<!-- Componente Omnichannel Moderno com Tailwind -->
<section class="min-h-screen w-full bg-gradient-to-br from-[#181c2a] to-[#233a5d] flex flex-col items-center py-20 px-4 relative font-['Inter',sans-serif]">
  <!-- Elemento decorativo gradiente no fundo -->
  <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-gradient-to-br from-cyan-400/20 via-indigo-500/10 to-transparent rounded-full blur-3xl z-0 pointer-events-none"></div>
  <div class="w-full max-w-4xl flex flex-col items-center text-center mb-12 z-10">
    <h2 class="text-[2.8rem] md:text-[2.8rem] font-extrabold bg-gradient-to-r from-cyan-400 via-white to-indigo-500 bg-clip-text text-transparent drop-shadow-lg tracking-tight mb-3 shadow-text-omni" style="text-shadow: 0 4px 24px rgba(44,193,255,0.25), 0 1.5px 8px rgba(0,0,0,0.25);">
      Plataforma de e-commerce <br>omnichannel
    </h2>
    <div class="w-20 h-1 rounded-full bg-gradient-to-r from-cyan-400 to-indigo-500 mx-auto mb-6"></div>
    <p class="text-2xl md:text-3xl text-cyan-100 mb-8 font-semibold max-w-2xl mx-auto shadow-text-omni" style="text-shadow: 0 2px 12px rgba(44,193,255,0.18), 0 1px 4px rgba(0,0,0,0.18), 0 4px 24px rgba(44,193,255,0.18);">
      Mais canais, mais consumidores, mais vendas.
    </p>
    <button class="mt-2 px-8 py-2 rounded-full bg-gradient-to-r from-cyan-400 to-indigo-500 text-white font-bold text-lg shadow-md hover:from-indigo-500 hover:to-cyan-400 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-cyan-400 shadow-[0_4px_24px_rgba(44,193,255,0.22)] botao-comecar-agora" style="box-shadow: 0 6px 32px 0 rgba(44,193,255,0.22), 0 2px 8px 0 rgba(0,0,0,0.18); text-shadow: 0 2px 12px rgba(44,193,255,0.18), 0 1px 4px rgba(0,0,0,0.18);">
      Começar agora
    </button>
  </div>

  <div class="w-full max-w-6xl flex flex-wrap justify-center gap-8 pb-8 z-10">
    <!-- Card 1 -->
    <div class="group omni-card reveal-omni-card bg-white/10 rounded-3xl shadow-2xl border border-cyan-400/20 w-full max-w-xs h-[420px] flex flex-col items-center justify-center overflow-hidden transform transition-all duration-300 hover:scale-105 hover:shadow-[0_8px_40px_0_rgba(44,193,255,0.18)] hover:border-cyan-400 relative backdrop-blur-md">
      <img src="{{ asset('assets/img/favoritos/analytics-favoritos.png') }}" alt="Exemplo de vendas no WhatsApp" class="w-11/12 h-[85%] object-contain transition-all duration-300 group-hover:scale-110 group-hover:brightness-110 z-10" />
      <span class="absolute top-4 left-4 bg-cyan-400 text-white text-xs font-bold px-3 py-1 rounded-full shadow group-hover:bg-indigo-500 transition-all duration-300 z-20">WhatsApp</span>
      <!-- Efeito de brilho -->
      <div class="absolute inset-0 pointer-events-none z-0" style="background: radial-gradient(circle at 70% 20%, rgba(44,193,255,0.10) 0%, transparent 70%);"></div>
    </div>
    <!-- Card 2 -->
    <div class="group omni-card reveal-omni-card bg-white/10 rounded-3xl shadow-2xl border border-pink-500/20 w-full max-w-xs h-[420px] flex flex-col items-center justify-center overflow-hidden transform transition-all duration-300 hover:scale-105 hover:shadow-[0_8px_40px_0_rgba(230,54,155,0.18)] hover:border-pink-500 relative backdrop-blur-md">
      <img src="{{ asset('assets/img/favoritos/analytics-favoritos.png') }}" alt="Exemplo de vendas no Instagram" class="w-11/12 h-[85%] object-contain transition-all duration-300 group-hover:scale-110 group-hover:brightness-110 z-10" />
      <span class="absolute top-4 left-4 bg-pink-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow group-hover:bg-indigo-500 transition-all duration-300 z-20">Instagram</span>
      <div class="absolute inset-0 pointer-events-none z-0" style="background: radial-gradient(circle at 70% 20%, rgba(230,54,155,0.10) 0%, transparent 70%);"></div>
    </div>
    <!-- Card 3 -->
    <div class="group omni-card reveal-omni-card bg-white/10 rounded-3xl shadow-2xl border border-black/20 w-full max-w-xs h-[420px] flex flex-col items-center justify-center overflow-hidden transform transition-all duration-300 hover:scale-105 hover:shadow-[0_8px_40px_0_rgba(0,0,0,0.18)] hover:border-black relative backdrop-blur-md">
      <img src="{{ asset('assets/img/favoritos/analytics-favoritos.png') }}" alt="Exemplo de vendas no Tik Tok" class="w-11/12 h-[85%] object-contain transition-all duration-300 group-hover:scale-110 group-hover:brightness-110 z-10" />
      <span class="absolute top-4 left-4 bg-black text-white text-xs font-bold px-3 py-1 rounded-full shadow group-hover:bg-indigo-500 transition-all duration-300 z-20">TikTok</span>
      <div class="absolute inset-0 pointer-events-none z-0" style="background: radial-gradient(circle at 70% 20%, rgba(0,0,0,0.10) 0%, transparent 70%);"></div>
    </div>
  </div>
</section>
<style>
/* Animação de entrada dos cards omnichannel */
.reveal-omni-card {
  opacity: 0;
  transform: translateY(40px) scale(0.98);
  filter: blur(2px);
  transition: opacity 0.7s cubic-bezier(.4,2,.6,1), transform 0.7s cubic-bezier(.4,2,.6,1), filter 0.7s;
}
.reveal-omni-card.active {
  opacity: 1;
  transform: translateY(0) scale(1);
  filter: blur(0);
}
.botao-comecar-agora:hover {
  transform: scale(1.07);
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const cards = document.querySelectorAll('.reveal-omni-card');
  const observer = new window.IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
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
<script src="https://cdn.tailwindcss.com"></script>