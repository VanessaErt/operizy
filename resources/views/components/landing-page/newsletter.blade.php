<div class="cta-section">
        <div class="container">
            <div class="cta-wrapper">
                <div class="cta-heading has_blurred_anim">
                    <h2 class="all-headingtitle cta-title">Inscreva-se e receba nossa newsletter</h2>
                    <p class="cta-para">Receba novidades e dicas sobre o mercado de vendas online. <br />Cadastre-se e não perca nada.<br /></p>
                    <form id="newsletterForm" class="cta-newsletter-form" style="margin-top: 32px; display: flex; flex-direction: column; align-items: center; gap: 18px; max-width: 420px; width: 100%; margin-left: auto; margin-right: auto;">
                        <input type="text" name="nome" placeholder="Seu nome" required style="width: 100%; padding: 14px 18px; border-radius: 25px; border: 1px solid #ddd; font-size: 1.1rem; outline: none; font-family: 'Roboto', sans-serif;">
                        <input type="email" name="email" placeholder="Seu e-mail" required style="width: 100%; padding: 14px 18px; border-radius: 25px; border: 1px solid #ddd; font-size: 1.1rem; outline: none; font-family: 'Roboto', sans-serif;">
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 0.95rem; color: #fff; font-family: 'Roboto', sans-serif;">
                            <input type="checkbox" name="concordo" required style="accent-color: #4443a7; width: 18px; height: 18px;">
                            Concordo em receber promoções por e-mail
                        </label>
                        <button type="submit" style="background: linear-gradient(45deg, #4443a7, #3d5afc); color: #fff; border: none; border-radius: 25px; padding: 12px 32px; font-size: 1.1rem; font-family: 'Roboto', sans-serif; font-weight: 600; cursor: pointer; transition: all 0.2s; margin-top: 8px; height: 52px;">Quero receber novidades</button>
                    </form>
                    <div id="newsletterSuccess"><span class="success-icon"><i class="fa fa-check-circle"></i></span>Enviado com sucesso!</div>
                </div>
                <div class="cta-overlay"><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686f8da09f0dfff8d20cfc7b_Special%20layer.png" loading="lazy" alt="Cta cirele shape one" class="cta-cirele-shape-one img_anim_one" /><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686f90b69c9032f54a0a2f9e_Special%20layer.png" loading="lazy" alt="Cta cirele shape two" class="cta-cirele-shape-two img_anim_one" /><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686f95e17081059cf43598c2_Special%20layer.png" loading="lazy" alt="Cta cirele shape three" class="cta-cirele-shape-three img_anim_one" /><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdbd21b63e17a96583013_star-img.svg" loading="lazy" alt="Cta cirele shape four" class="cta-cirele-shape-four shiny_star" /><img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686f53ca6bde17eefcc0e376_star-img.svg" loading="lazy" alt="Cta cirele shape five" class="cta-cirele-shape-five has_rotate_anim" /></div>
            </div>
        </div>
    </div>


    <style>
        #newsletterSuccess {
            display: none;
            background: #eafaf1;
            color: #219150;
            border: 1.5px solid #27ae60;
            border-radius: 18px;
            font-size: 1.12rem;
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            text-align: center;
            margin-top: 16px;
            padding: 16px 18px 16px 18px;
            box-shadow: 0 2px 12px #27ae6022;
            position: relative;
            opacity: 0;
            transition: opacity 0.4s;
            width: auto;
            max-width: 30%;
            margin-left: auto;
            margin-right: auto;
            display: table;
        }
        #newsletterSuccess.show {
            display: block;
            opacity: 1;
        }
        #newsletterSuccess .success-icon {
            color: #27ae60;
            font-size: 1.5rem;
            margin-right: 8px;
            vertical-align: middle;
        }
    </style>