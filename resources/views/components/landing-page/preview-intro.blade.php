<!-- resources/views/components/preview-intro.blade.php -->
<div class="preview-wrapper">
  <div class="preview-image-container">
    <img src="{{ asset('assets/preview-intro.webp') }}" alt="Prévia do site">
  </div>
</div>

<style>
  .preview-wrapper {
    width: 100%;
    height: 100vh;
    position: relative;
    z-index: 100;
    overflow: hidden;
  }

  .preview-image-container {
    width: 100%;
    height: 100vh;
    position: absolute;
    top: 0;
    left: 0;
    perspective: 500px;
    z-index: 100;
  }

  .preview-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
  }
</style>

<script src="https://unpkg.com/gsap@3/dist/gsap.min.js"></script>
<script src="https://unpkg.com/gsap@3/dist/ScrollTrigger.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    gsap.registerPlugin(ScrollTrigger);

    gsap.timeline({
      scrollTrigger: {
        trigger: ".preview-wrapper",
        start: "top top",
        end: "+=150%",
        pin: true,
        scrub: true
      }
    })
    .to(".preview-image-container img", {
      scale: 2,
      transformOrigin: "center center",
      ease: "power1.inOut"
    });
  });
</script>
