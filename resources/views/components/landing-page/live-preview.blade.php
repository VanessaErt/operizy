<section class="live-preview-container-custom">
    <div class="live-preview-header-flex">
        <div class="live-preview-header-text">
            <h2 class="live-preview-title">Design premium que realmente converte</h2>
            <p class="live-preview-subtitle">Arraste, solte, personalize. Seu site com cara de marca grande — sem código, sem agência.</p>
        </div>
        <div class="live-preview-header-btn">
            <button class="live-preview-button">Começar agora</button>
        </div>
    </div>

    <div class="live-preview-mockup-wrapper">
        <div class="live-mockup-container">
        <img src="{{ asset('assets/img/Design-premium/Design-premium.webp') }}" alt="Relatórios de Favoritos" class="img-fluid">
        </div>
    </div>
</section>

<style>
.live-preview-container-custom {
    width: 100%;
    background: linear-gradient(135deg, #0b0f24 0%, #141b42 50%, #0b0f24 100%);
    background-size: 200% 200%;
    animation: gradientMove 10s ease infinite;
    color: #fff;
    padding: 80px 20px;
    text-align: center;
    font-family: 'Inter', sans-serif;
    position: relative;
}

.live-preview-header-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 1200px;
    margin: 0 auto 0 auto;
    text-align: left;
    gap: 32px;
    flex-wrap: wrap;
}

.live-preview-header-text {
    flex: 1 1 300px;
    min-width: 220px;
}

.live-preview-header-btn {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex: 0 0 auto;
    min-width: 200px;
}

@media (max-width: 900px) {
    .live-preview-header-flex {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        gap: 24px;
    }
    .live-preview-header-btn {
        width: 100%;
        justify-content: flex-start;
        margin-top: 12px;
    }
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.live-preview-title {
    font-size: 2.8rem;
    font-weight: 800;
    letter-spacing: 1px;
    color: transparent;
    margin-bottom: 20px;
    background: linear-gradient(90deg, #ff6a00, #ffc400);
    background-clip: text;
    -webkit-background-clip: text;
    text-transform: none;
    text-shadow: 0 2px 12px rgba(255, 106, 0, 0.18), 0 1.5px 8px rgba(0,0,0,0.10);
}

.live-preview-subtitle {
    font-size: 1.25rem;
    color: #ffe0b2;
    max-width: 800px;
    margin: 0 auto 40px 0;
    line-height: 1.6;
    font-weight: 600;
    text-shadow: 0 1.5px 8px rgba(255, 106, 0, 0.10), 0 1px 4px rgba(0,0,0,0.08);
}

.live-preview-button {
    background: linear-gradient(90deg, #ff6a00, #ffc400);
    color: #fff;
    font-size: 1rem;
    font-weight: 600;
    padding: 10px 28px;
    border-radius: 50px;
    border: none;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    box-shadow: 0 2px 12px 0 rgba(255, 106, 0, 0.13), 0 1px 4px 0 rgba(0,0,0,0.08);
    font-family: 'Inter', sans-serif;
    text-shadow: 0 1.5px 8px rgba(255, 106, 0, 0.10), 0 1px 2px rgba(0,0,0,0.08);
}

.live-preview-button:hover {
    background: linear-gradient(90deg, #ffc400, #ff6a00);
    transform: scale(1.07);
}

.live-preview-mockup-wrapper {
    margin-top: 60px;
    width: 100%;
}

.live-mockup-image {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    display: block;
}

.live-mockup-container img,
.img-fluid {
    width: 80%;
    max-width: none;
    margin: 0 auto;
    display: block;
}

</style>