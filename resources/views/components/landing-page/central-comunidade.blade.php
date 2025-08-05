<section class="central-comunidade-section">
    <div class="container central-comunidade-container">
        <div class="central-comunidade-header">
            <div class="central-comunidade-badge">
                <i class="fas fa-sparkles"></i> Comunidade Operizy
            </div>
            <h2 class="central-comunidade-title">
                Aprenda com quem já <span class="central-comunidade-orange">domina o mercado</span>
            </h2>
            <p class="central-comunidade-desc">
                Nossa base de conhecimento é constantemente atualizada com novos conteúdos<br>
                para ajudar você a aproveitar ao máximo nossa plataforma.
            </p>
            <div class="central-comunidade-underline"></div>
        </div>
        <div class="row central-comunidade-cards gx-4 gy-4">
            <div class="col-md-4">
                <div class="comunidade-card comunidade-card-blue">
                    <div class="comunidade-card-icon"><i class="fas fa-file-alt"></i></div>
                    <div class="comunidade-card-value">200+</div>
                    <div class="comunidade-card-label">Artigos e tutoriais</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="comunidade-card comunidade-card-green">
                    <div class="comunidade-card-icon"><i class="fas fa-users"></i></div>
                    <div class="comunidade-card-value">15.000+</div>
                    <div class="comunidade-card-label">Lojistas ativos</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="comunidade-card comunidade-card-purple">
                    <div class="comunidade-card-icon"><i class="fas fa-bolt"></i></div>
                    <div class="comunidade-card-value">24/7</div>
                    <div class="comunidade-card-label">Suporte disponível</div>
                </div>
            </div>
        </div>
        <div class="central-comunidade-btn-container">
            <a href="#" class="central-comunidade-btn">Fale com nosso suporte <span class="central-comunidade-btn-arrow">→</span></a>
        </div>
    </div>
</section>
<style>
.central-comunidade-section {
    background: #19191c;
    color: #fff;
    font-family: 'Inter', sans-serif;
    padding: 0 0 60px 0;
}
.central-comunidade-container {
    max-width: 1100px;
    margin: 0 auto;
    text-align: center;
}
.central-comunidade-header {
    margin-bottom: 36px;
}
.central-comunidade-badge {
    display: inline-block;
    background: #2d2320;
    color: #ff9900;
    font-weight: 500;
    border-radius: 20px;
    padding: 8px 22px;
    font-size: 1rem;
    margin-bottom: 22px;
    letter-spacing: 0.01em;
}
.central-comunidade-badge i {
    margin-right: 8px;
}
.central-comunidade-title {
    font-size: 2.3rem;
    font-weight: 700;
    margin-bottom: 10px;
}
.central-comunidade-orange {
    color: #ff9900;
}
.central-comunidade-desc {
    color: #e0e0e0;
    font-size: 1.13rem;
    margin-bottom: 18px;
}
.central-comunidade-underline {
    width: 60px;
    height: 4px;
    background: #ff9900;
    border-radius: 2px;
    margin: 18px auto 0 auto;
}
.central-comunidade-cards {
    margin: 0 auto 32px auto;
    max-width: 950px;
}
.comunidade-card {
    background: linear-gradient(135deg, rgba(36,37,42,0.98) 80%, rgba(36,37,42,0.7) 100%);
    border: 1px solid #232326;
    border-radius: 18px;
    padding: 36px 18px 28px 18px;
    min-height: 180px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: box-shadow 0.2s, border 0.2s;
}
.comunidade-card:hover {
    box-shadow: 0 6px 24px rgba(255,153,0,0.10);
    border: 1.5px solid #ff9900;
}
.comunidade-card-icon {
    font-size: 2.2rem;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 54px;
    height: 54px;
    border-radius: 50%;
    margin-left: auto;
    margin-right: auto;
}
.comunidade-card-blue .comunidade-card-icon { background: #1a2b4c; color: #2e8bff; }
.comunidade-card-green .comunidade-card-icon { background: #0e2e1e; color: #1ecb7b; }
.comunidade-card-purple .comunidade-card-icon { background: #2a1a3c; color: #a259ff; }
.comunidade-card-value {
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    background: #1652c7;
    border-radius: 6px;
    padding: 2px 18px;
    margin-bottom: 6px;
    display: inline-block;
}
.comunidade-card-blue .comunidade-card-value { background: #1652c7; }
.comunidade-card-green .comunidade-card-value { background: #0e7c3a; }
.comunidade-card-purple .comunidade-card-value { background: #6c3fc7; }
.comunidade-card-label {
    font-size: 1.05rem;
    color: #bdbdbd;
    font-weight: 500;
}
.central-comunidade-btn-container {
    margin-top: 18px;
}
.central-comunidade-btn {
    background: #ff9900;
    color: #fff;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    padding: 12px 38px;
    font-size: 1.1rem;
    text-decoration: none;
    transition: background 0.2s;
    display: inline-block;
    margin: 0 auto;
}
.central-comunidade-btn:hover {
    background: #e57c00;
    color: #fff;
}
.central-comunidade-btn-arrow {
    font-size: 1.2em;
    margin-left: 6px;
}
@media (max-width: 991px) {
    .central-comunidade-container { padding: 0 10px; }
    .central-comunidade-cards { max-width: 100%; }
}
@media (max-width: 768px) {
    .central-comunidade-title { font-size: 1.3rem; }
    .comunidade-card { padding: 18px 8px 14px 8px; }
    .central-comunidade-header { margin-bottom: 18px; }
}
@media (max-width: 480px) {
    .central-comunidade-title { font-size: 1.05rem; }
    .comunidade-card-value { font-size: 1.2rem; padding: 2px 10px; }
    .comunidade-card-label { font-size: 0.95rem; }
}
</style> 