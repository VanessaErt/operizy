<section class="explicacao-section">
  <div class="explicacao-video-demo">
    <h2 class="explicacao-video-title">Como funciona o vídeo e-commerce?</h2>
    <p class="explicacao-video-subtitle">Veja uma demonstração rápida para entender como ficaria no seu e-commerce</p>
    <div class="explicacao-video-box">
      <video src="/assets/img/video-explicacao/video-explicacao.mp4" controls></video>
    </div>
  </div>
</section>

<style>
.explicacao-section {
  width: 100%;
  background: #0d0f1c;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 64px 0;
}
.explicacao-video-demo {
  width: 100%;
  max-width: 1400px;
  margin: 48px auto;
  text-align: center;
}
.explicacao-video-title {
  font-family: 'Inter', sans-serif;
  font-size: 2.5rem;
  font-weight: 900;
  background: linear-gradient(90deg, #8e2de2, #4a00e0, #00f2fe);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  text-fill-color: transparent;
  margin-bottom: 0.7rem;
}
.explicacao-video-subtitle {
  color: #e3e6f3;
  font-size: 1.2rem;
  margin-bottom: 2.5rem;
}
.explicacao-video-box {
  width: 100%;
  max-width: 700px;
  margin: 0 auto;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(127,95,255,0.10), 0 2px 16px rgba(0,0,0,0.10);
}
.explicacao-video-box video {
  width: 100%;
  height: 400px;
  object-fit: cover;
  display: block;
}

@media (max-width: 900px) {
  .explicacao-video-box { max-width: 98vw; }
  .explicacao-video-box video { height: 220px; }
  .explicacao-video-title { font-size: 1.5rem; }
}
@media (max-width: 600px) {
  .explicacao-section { padding: 32px 0; }
  .explicacao-video-demo { margin: 24px auto; }
  .explicacao-video-box video { height: 120px; }
  .explicacao-video-title { font-size: 1.1rem; }
}
</style>
