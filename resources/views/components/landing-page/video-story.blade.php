<section class="video-stories-section">
  <div class="container-fluid px-0">
    <div class="swiper video-stories-swiper">
      <div class="swiper-wrapper">

        <!-- Slide 1 -->
        <div class="swiper-slide">
          <div class="video-card">
            <video class="story-video" preload="metadata" muted playsinline loop>
              <source src="/assets/img/video-story/video1.mp4" type="video/mp4">
            </video>
            <button class="play-toggle" aria-label="Play/Pause">
              <i class="fa-solid fa-play"></i>
            </button>
            <button class="volume-toggle" aria-label="Ativar áudio">
              <i class="fa-solid fa-volume-xmark"></i>
            </button>
            <div class="brand-footer">
              <img src="/assets/img/video-story/logos/cadiveu.png" alt="Cadiveu" class="brand-logo">
              <span class="brand-name">Cadiveu</span>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="swiper-slide">
          <div class="video-card">
            <video class="story-video" preload="metadata" muted playsinline loop>
              <source src="/assets/img/video-story/video2.mp4" type="video/mp4">
            </video>
            <button class="play-toggle" aria-label="Play/Pause">
              <i class="fa-solid fa-play"></i>
            </button>
            <button class="volume-toggle" aria-label="Ativar áudio">
              <i class="fa-solid fa-volume-xmark"></i>
            </button>
            <div class="brand-footer">
              <img src="/assets/img/video-story/logos/salon-line.png" alt="Salon Line" class="brand-logo">
              <span class="brand-name">Salon Line</span>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="swiper-slide">
          <div class="video-card">
            <video class="story-video" preload="metadata" muted playsinline loop>
              <source src="/assets/img/video-story/video3.mp4" type="video/mp4">
            </video>
            <button class="play-toggle" aria-label="Play/Pause">
              <i class="fa-solid fa-play"></i>
            </button>
            <button class="volume-toggle" aria-label="Ativar áudio">
              <i class="fa-solid fa-volume-xmark"></i>
            </button>
            <div class="brand-footer">
              <img src="/assets/img/video-story/logos/kerastase.png" alt="Kerastase" class="brand-logo">
              <span class="brand-name">Kerastase</span>
            </div>
          </div>
        </div>

        <!-- Slide 4 -->
        <div class="swiper-slide">
          <div class="video-card">
            <video class="story-video" preload="metadata" muted playsinline loop>
              <source src="/assets/img/video-story/video4.mp4" type="video/mp4">
            </video>
            <button class="play-toggle" aria-label="Play/Pause">
              <i class="fa-solid fa-play"></i>
            </button>
            <button class="volume-toggle" aria-label="Ativar áudio">
              <i class="fa-solid fa-volume-xmark"></i>
            </button>
            <div class="brand-footer">
              <img src="/assets/img/video-story/logos/melissa.png" alt="Melissa" class="brand-logo">
              <span class="brand-name">Melissa</span>
            </div>
          </div>
        </div>

        <!-- Slide 5 -->
        <div class="swiper-slide">
          <div class="video-card">
            <video class="story-video" preload="metadata" muted playsinline loop>
              <source src="/assets/img/video-story/video5.mp4" type="video/mp4">
            </video>
            <button class="play-toggle" aria-label="Play/Pause">
              <i class="fa-solid fa-play"></i>
            </button>
            <button class="volume-toggle" aria-label="Ativar áudio">
              <i class="fa-solid fa-volume-xmark"></i>
            </button>
            <div class="brand-footer">
              <img src="/assets/img/video-story/logos/eco-flame.png" alt="Eco Flame Garden" class="brand-logo">
              <span class="brand-name">Eco Flame Garden</span>
            </div>
          </div>
        </div>

        <!-- Slide 6 -->
        <div class="swiper-slide">
          <div class="video-card">
            <video class="story-video" preload="metadata" muted playsinline loop>
              <source src="/assets/img/video-story/video6.mp4" type="video/mp4">
            </video>
            <button class="play-toggle" aria-label="Play/Pause">
              <i class="fa-solid fa-play"></i>
            </button>
            <button class="volume-toggle" aria-label="Ativar áudio">
              <i class="fa-solid fa-volume-xmark"></i>
            </button>
            <div class="brand-footer">
              <img src="/assets/img/video-story/logos/bourbon.png" alt="Bourbon" class="brand-logo">
              <span class="brand-name">Bourbon</span>
            </div>
          </div>
        </div>

      </div>

      <div class="swiper-button-prev video-stories-prev"></div>
      <div class="swiper-button-next video-stories-next"></div>

    </div>
  </div>
</section>

<style>
.video-stories-section {
  width: 100%;
  background: #0d0f1c;
  padding: 2rem 0;
  overflow: visible;
  min-height: 600px;
  display: flex;
  align-items: center;
}

.video-stories-swiper {
  width: 100%;
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 80px 0 80px;
  box-sizing: border-box;
}

.swiper-slide {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 220px !important;
  max-width: 90vw;
}

.video-card {
  position: relative;
  width: 220px;
  height: 390px;
  border-radius: 20px;
  background: #1b1f37;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35); 
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.video-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 30px rgba(0, 0, 0, 0.3);
}

.story-video {
  width: 100%;
  height: 100%;
  border-radius: 20px;
  object-fit: cover;
}

.play-toggle {
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  width: 56px;
  height: 56px;
  border: none;
  border-radius: 50%;
  background: rgba(0,0,0,0.45);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  cursor: pointer;
  z-index: 2;
  transition: background 0.2s;
}

.play-toggle:hover {
  background: rgba(0,0,0,0.7);
}

.volume-toggle {
  position: absolute;
  top: 14px;
  right: 14px;
  width: 36px;
  height: 36px;
  border: none;
  border-radius: 50%;
  background: rgba(0,0,0,0.55);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
  cursor: pointer;
  z-index: 2;
  transition: background 0.2s;
}

.volume-toggle:hover {
  background: rgba(0,0,0,0.8);
}

.brand-footer {
  position: absolute;
  left: 12px;
  right: 12px;
  bottom: 12px;
  background: rgba(0,0,0,0.55);
  border-radius: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 10px;
  z-index: 2;
}

.brand-logo {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  background: #fff;
  object-fit: contain;
}

.brand-name {
  color: #fff;
  font-size: 0.95rem;
  font-weight: 600;
  flex: 1;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.video-stories-prev,
.video-stories-next {
  color: #fff;
  width: 44px;
  height: 44px;
  background: rgba(0,0,0,0.25);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  top: 50%;
  transform: translateY(-50%);
  position: absolute;
  z-index: 10;
}

.video-stories-prev { left: 16px; }
.video-stories-next { right: 16px; }
.video-stories-prev:after,
.video-stories-next:after {
  font-size: 22px;
}

@media (max-width: 1200px) {
  .video-card, .story-video { width: 180px; height: 320px; }
  .play-toggle { width: 44px; height: 44px; font-size: 1.4rem; }
  .swiper-slide { width: 180px !important; }
  .video-stories-swiper { padding: 0 40px 0 40px; }
  .video-stories-prev { left: 4px; }
  .video-stories-next { right: 4px; }
}

@media (max-width: 900px) {
  .video-stories-swiper { padding: 0 0.5rem; }
  .video-card, .story-video { width: 120px; height: 220px; }
  .play-toggle { width: 36px; height: 36px; font-size: 1.1rem; }
  .volume-toggle { width: 28px; height: 28px; font-size: 1rem; top: 8px; right: 8px; }
  .swiper-slide { width: 120px !important; }
  .brand-footer { left: 4px; right: 4px; bottom: 4px; padding: 4px 4px; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  new Swiper('.video-stories-swiper', {
    slidesPerView: 'auto',
    spaceBetween: 16,
    navigation: {
      nextEl: '.video-stories-next',
      prevEl: '.video-stories-prev'
    },
    centeredSlides: false,
    breakpoints: {
      320: { slidesPerView: 1.2, spaceBetween: 8 },
      576: { slidesPerView: 2 },
      768: { slidesPerView: 3 },
      1024: { slidesPerView: 4 },
      1400: { slidesPerView: 'auto' }
    }
  });

  document.querySelectorAll('.video-card').forEach(function(card) {
    const video = card.querySelector('video');
    const playBtn = card.querySelector('.play-toggle');
    const volumeBtn = card.querySelector('.volume-toggle');

    playBtn.addEventListener('click', function () {
      if (video.paused) {
        video.play();
        playBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
      } else {
        video.pause();
        playBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
      }
    });

    volumeBtn.addEventListener('click', function () {
      video.muted = !video.muted;
      volumeBtn.innerHTML = video.muted
        ? '<i class="fa-solid fa-volume-xmark"></i>'
        : '<i class="fa-solid fa-volume-high"></i>';
    });
  });
});
</script>
