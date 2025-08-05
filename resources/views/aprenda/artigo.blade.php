<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artigo['titulo'] }} - Aprenda - Operizy</title>
    <link href="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/css/tokenix-template.webflow.shared.fb7293760.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js" type="text/javascript"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/scrollbar.css') }}">
    <style>
.dropdown-wrapper {
    background-color: #fff;
    border: 1px solid #021619;
    border-radius: 8px;
    margin-top: 0;
    padding-top: 20px;
    padding-bottom: 20px;
    overflow: hidden;
    width: 100vw;
}

        .button.cryptocurrency-button.w-inline-block.login-btn-custom {
            background-color:rgba(24, 23, 23, 0.1) !important;
            color: #fff;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            font-size: 14px;
        }
        .button.cryptocurrency-button.w-inline-block.login-btn-custom:hover {
            transform: translateY(-2px);
            background-color: linear-gradient(214deg, #1d83a8, #a06fd6);
        }
        
        .hero-wrapper {
            padding-top: 190px !important;
        }
        .login-header-btn,
        .nav_button_box .button.cryptocurrency-button.w-inline-block {
            height: 52px !important;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .nav_button_box .button.cryptocurrency-button.w-inline-block .button-title-two {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }
        .login-header-btn {
            background: #11111180;
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 0 32px;
            font-size: 1.1rem;
            font-family: 'Roboto', sans-serif;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            box-shadow: none;
            border-bottom: none;
        }
        .login-header-btn:hover {
            background: #fff;
            color: #111;
        }
        .login-header-btn:hover i {
            color: #111;
        }
        .login-header-btn, .login-header-btn *, .login-header-btn i {
            text-decoration: none !important;
            border-bottom: none !important;
        }
        
        .footer-logo-img {
            max-height: 46.65px !important;
            height: 46.65px !important;
            width: auto !important;
        }
        .custom-footer-cols {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: space-between;
            max-width: 1100px;
            margin: 0 auto;
            padding-left: 32px;
            padding-right: 32px;
        }
        .custom-footer-col {
            min-width: 180px;
            flex: 1 1 0;
        }
        @media (max-width: 900px) {
            .custom-footer-cols {
                flex-direction: column;
                gap: 16px;
                padding-left: 12px;
                padding-right: 12px;
            }
        }
        .footer-section, .footer-section * {
            font-family: 'Roboto', sans-serif !important;
        }
        .footer-top {
            display: flex;
            flex-direction: row;
            justify-content: flex-start;
            align-items: flex-start;
            gap: 32px;
        }
        .custom-footer-logo-col {
            flex: 0 0 520px;
            max-width: 520px;
            padding-left: 32px;
        }
        @media (max-width: 900px) {
            .custom-footer-logo-col {
                max-width: 100%;
                width: 100%;
                padding-left: 0;
            }
        }
        .footer-links-cols {
            display: flex;
            flex: 1 1 0;
            justify-content: flex-end;
            gap: 32px;
        }
        .footer-links-cols .custom-footer-col {
            min-width: 150px;
            flex: 0 1 180px;
        }
        @media (max-width: 900px) {
            .footer-top {
                flex-direction: column;
                gap: 16px;
            }
            .footer-links-cols {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            .custom-footer-logo-col {
                max-width: 100%;
                width: 100%;
            }
        }
        
        .ns_navigation_flex_box_one {
            position: relative;
        }

        .navigation-dropdown, .dropdown-wrapper {
            position: absolute !important;
            left: 0;
            top: 100%;
            width: 100% !important;
            min-width: 0;
            max-width: none;
            z-index: 1000;
            box-sizing: border-box;
        }

        .dropdown-wrapper[style] {
            width: 100% !important;
        }

/* --- MEGA MENU --- */
.mega-menu {
    position: absolute;
    left: 0;
    top: 100%;
    width: 100%;
    min-width: 900px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 32px #0002;
    padding: 1.5rem 3rem;
    display: none;
    z-index: 1000;
    box-sizing: border-box;
}
.mega-menu.open {
    display: flex;
}
.mega-menu-content {
    display: flex;
    gap: 32px;
    width: 100%;
}
.mega-menu .nav-column {
    flex: 1 1 0;
    min-width: 180px;
    margin-right: 32px;
}
.mega-menu .nav-column:last-child {
    margin-right: 0;
}
@media (max-width: 1100px) {
    .mega-menu {
        flex-direction: column;
        min-width: 0;
        padding: 1rem;
    }
    .mega-menu-content {
        flex-direction: column;
        gap: 16px;
    }
}
.mega-menu .nav-column.parceiros-column .icon-parceiro {
    color: #ff6b35;
    font-size: 1.3rem;
    background: rgba(255, 107, 53, 0.1);
    padding: 0.4rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    margin-right: 8px;
}
.mega-menu .nav-column.parceiros-column .icon-parceiro:hover {
    background: #ff6b35;
    color: #fff;
    transform: scale(1.1);
}
.mega-menu .nav-column .icon-col {
    font-size: 1.3rem;
    background: rgba(255, 107, 53, 0.1);
    padding: 0.4rem;
    border-radius: 10px;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    margin-right: 8px;
    color: #ff6b35;
}
.mega-menu .nav-column .icon-col:hover {
    background: #ff6b35;
    color: #fff;
    transform: scale(1.1);
}
.mega-menu .dropdown-title, .mega-menu .dropdown-title strong, .mega-menu .dropdown-link, .mega-menu .dropdown-link div {
    color: #1a1a1a !important;
}
.mega-menu .dropdown-link.laranja-container {
    color: #ff6b35 !important;
    font-weight: 600;
    background: rgba(255, 107, 53, 0.05);
    border: 1px solid rgba(255, 107, 53, 0.2);
    border-radius: 8px;
    padding: 5px 10px;
    margin-top: 5px;
    transition: all 0.3s ease;
    display: inline-block;
}
.mega-menu .dropdown-link.laranja-container:hover {
    background: #ff6b35;
    color: #fff !important;
}
.mega-menu .laranja-stack {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin: 10px 0 0 0;
}
.mega-menu .laranja-stack .dropdown-link {
    color: #ff6b35 !important;
    background: rgba(255, 107, 53, 0.05);
    border: 1px solid rgba(255, 107, 53, 0.2);
    border-radius: 8px;
    padding: 0.5rem 1rem;
    transition: background 0.3s, color 0.3s, transform 0.3s;
    display: block;
    width: 100%;
}
.mega-menu .laranja-stack .dropdown-link div {
    color: inherit !important;
    background: transparent !important;
    transition: none;
}
.mega-menu .laranja-stack .dropdown-link:hover,
.mega-menu .laranja-stack .dropdown-link:focus {
    background: #ff6b35 !important;
    color: #fff !important;
    transform: translateX(5px);
}
.mega-menu .laranja-stack .dropdown-link:hover div,
.mega-menu .laranja-stack .dropdown-link:focus div {
    color: #fff !important;
    background: transparent !important;
}
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):hover,
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):focus {
    background: rgba(255, 107, 53, 0.1) !important;
    color: #ff6b35 !important;
    transform: translateX(5px);
    border-radius: 8px;
    transition: background 0.3s, color 0.3s, transform 0.3s, border-radius 0.3s;
}
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link) div {
    color: inherit !important;
    background: transparent !important;
    transition: none;
}
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):hover div,
.mega-menu .dropdown-link.w-inline-block:not(.laranja-stack .dropdown-link):focus div {
    color: #ff6b35 !important;
    background: transparent !important;
}

    .dropdown-title {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.75rem 0.75rem 1rem 16px;
        border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        margin-bottom: 0.95rem;
    }
    .container-title {
        font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
    }   
    
    .article-content-wrapper {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 2rem;
    }
    
    /* Article Hero Section */
    .article-hero-section {
        height: 65vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .article-hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 25% 25%, rgba(68, 67, 167, 0.2) 0%, transparent 50%),
            radial-gradient(circle at 75% 75%, rgba(61, 90, 252, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 50% 50%, rgba(168, 85, 247, 0.08) 0%, transparent 70%),
            linear-gradient(45deg, transparent 30%, rgba(68, 67, 167, 0.05) 50%, transparent 70%);
        animation: subtleGlow 8s ease-in-out infinite alternate;
    }
    
    .article-hero-section::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }
    
    @keyframes subtleGlow {
        0% { opacity: 0.7; }
        100% { opacity: 1; }
    }
    
    @keyframes movePattern {
        0% { transform: translate(0, 0); }
        100% { transform: translate(40px, 60px); }
    }
    
    .article-hero-content {
        text-align: center;
        color: white;
        z-index: 2;
        position: relative;
        max-width: 900px;
        padding: 0 40px;
        width: 100%;
    }
    
    .article-hero-title {
        font-size: 4rem;
        font-weight: 800;
        margin-bottom: 2rem;
        background: #fff;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
        text-shadow: 0 0 40px rgba(168, 85, 247, 0.3);
        position: relative;
        animation: titleGlow 3s ease-in-out infinite alternate;
    }
    
    .article-hero-title::before {
        content: attr(data-text);
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(168, 85, 247, 0.2) 50%, rgba(76, 110, 245, 0.1) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        filter: blur(1px);
        z-index: -1;
        opacity: 0.5;
    }
    
    @keyframes titleGlow {
        0% { 
            text-shadow: 0 0 20px rgba(168, 85, 247, 0.2), 0 0 40px rgba(76, 110, 245, 0.1);
        }
        100% { 
            text-shadow: 0 0 30px rgba(168, 85, 247, 0.4), 0 0 60px rgba(76, 110, 245, 0.2);
        }
    }
    
    
    .breadcrumb {
        font-size: 1rem;
        color: #718096;
        margin-bottom: 40px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
    }
    
    .breadcrumb a {
        color: #a0aec0;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .breadcrumb a:hover {
        color: #e2e8f0;
    }
    
    .breadcrumb span {
        color: #4c6ef5;
    }
    
    
    /* Content Section */
    .article-content-section {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 50%, #f8fafc 100%);
        padding: 0;
        min-height: 100vh;
        position: relative;
        z-index: 3;
    }
    
    
    
    .article-layout {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 80px;
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 40px 80px 40px;
        position: relative;
        z-index: 5;
    }
    
    .article-main {
        max-width: none;
        background: transparent;
    }
    
    .article-header {
        margin-bottom: 40px;
    }
    
    .article-hero-image {
        width: 100%;
        height: 300px;
        background: linear-gradient(45deg, #4443a7, #3d5afc);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
        margin-bottom: 2rem;
    }
    
    .article-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    
    .article-meta {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 2rem;
        color: #666;
        font-size: 1rem;
        margin-bottom: 3rem;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .article-content {
        line-height: 1.8;
        color: #333;
        font-size: 1.1rem;
    }
    
    .article-content h2 {
        color: #1a1a1a;
        font-size: 1.8rem;
        font-weight: 600;
        margin: 2.5rem 0 1rem 0;
        line-height: 1.3;
    }
    
    .article-content h3 {
        color: #1a1a1a;
        font-size: 1.4rem;
        font-weight: 600;
        margin: 2rem 0 1rem 0;
        line-height: 1.3;
    }
    
    .article-content p {
        margin-bottom: 1.5rem;
    }
    
    .article-content ul, .article-content ol {
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }
    
    .article-content li {
        margin-bottom: 0.5rem;
    }
    
    .breadcrumb {
        margin-bottom: 2rem;
    }
    
    .breadcrumb a {
        color: #4443a7;
        text-decoration: none;
    }
    
    .breadcrumb a:hover {
        text-decoration: underline;
    }
    
    .back-to-category {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #4443a7;
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }
    
    .back-to-category:hover {
        color: #3d5afc;
        transform: translateX(-5px);
    }
    
    @media (max-width: 768px) {
        .article-content-wrapper {
            padding: 0 1rem;
        }
        
        .article-title {
            font-size: 2rem;
        }
        
        .article-hero-image {
            height: 200px;
            font-size: 3rem;
        }
        
        .article-meta {
            flex-direction: column;
            gap: 1rem;
        }
    }
    
    .back-to-category {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: #4443a7;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 30px;
        transition: all 0.3s;
        padding: 12px 20px;
        background: rgba(68, 67, 167, 0.1);
        border-radius: 25px;
        border: 1px solid rgba(68, 67, 167, 0.2);
    }
    
    .back-to-category:hover {
        color: white;
        background: #4443a7;
        transform: translateX(-5px);
        box-shadow: 0 4px 12px rgba(68, 67, 167, 0.3);
    }
    
    .article-meta {
        display: flex;
        gap: 24px;
        margin-bottom: 40px;
        padding: 20px;
        background: #f7fafc;
        border-radius: 12px;
    }
    
    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1rem;
        color: #2d3748;
        font-weight: 500;
    }
    
    .meta-item i {
        color: #4443a7;
        font-size: 1.1rem;
    }
    
    .article-content {
        line-height: 1.8;
        font-size: 1.1rem;
        color: #2d3748;
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    }
    
    .article-content h1,
    .article-content h2,
    .article-content h3,
    .article-content h4 {
        color: #1a202c;
        margin-top: 40px;
        margin-bottom: 24px;
        font-weight: 700;
        line-height: 1.3;
    }
    
    .article-content h1 { 
        font-size: 2.5rem; 
        color: #4443a7;
        border-bottom: 3px solid #4443a7;
        padding-bottom: 16px;
        margin-bottom: 32px;
    }
    .article-content h2 { 
        font-size: 2rem; 
        color: #2d3748;
        position: relative;
        padding-left: 16px;
    }
    .article-content h2::before {
        content: '';
        position: absolute;
        left: 0;
        top: 4px;
        width: 4px;
        height: 28px;
        background: #4443a7;
        border-radius: 2px;
    }
    .article-content h3 { 
        font-size: 1.6rem; 
        color: #2d3748;
        margin-top: 32px;
    }
    .article-content h4 { 
        font-size: 1.3rem; 
        color: #4a5568;
        margin-top: 28px;
    }
    
    .article-content p {
        margin-bottom: 24px;
        color: #2d3748;
        font-weight: 400;
        line-height: 1.7;
    }
    
    .article-content ul,
    .article-content ol {
        margin: 24px 0;
        padding-left: 28px;
        color: #2d3748;
    }
    
    .article-content li {
        margin-bottom: 12px;
        line-height: 1.6;
        color: #2d3748;
    }
    
    .article-content li::marker {
        color: #4443a7;
    }
    
    .article-content strong,
    .article-content b {
        color: #1a202c;
        font-weight: 700;
    }
    
    .article-content em,
    .article-content i {
        color: #4443a7;
        font-style: italic;
    }
    
    .article-content blockquote {
        border-left: 4px solid #4443a7;
        padding: 16px 20px;
        margin: 24px 0;
        background: #f7fafc;
        color: #2d3748;
        font-style: italic;
        border-radius: 0 8px 8px 0;
    }
    
    .article-content code {
        background: #edf2f7;
        color: #4443a7;
        padding: 2px 6px;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
        font-size: 0.9em;
    }
    
    .article-content pre {
        background: #1a202c;
        color: #e2e8f0;
        padding: 20px;
        border-radius: 8px;
        overflow-x: auto;
        margin: 24px 0;
    }
    
    .article-content a {
        color: #4443a7;
        text-decoration: underline;
        font-weight: 500;
        transition: color 0.3s;
    }
    
    .article-content a:hover {
        color: #3d5afc;
        text-decoration: none;
    }
    
    /* Sidebar */
    .article-sidebar {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        height: fit-content;
        position: sticky;
        top: 40px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    
    .sidebar-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #4443a7;
        text-align: center;
    }
    
    .related-articles {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .related-article {
        display: block;
        padding: 20px;
        background: #f7fafc;
        border-radius: 12px;
        text-decoration: none;
        color: #2d3748;
        transition: all 0.3s;
        border-left: 4px solid transparent;
        font-weight: 500;
        position: relative;
        overflow: hidden;
    }
    
    .related-article::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(68, 67, 167, 0.05), rgba(61, 90, 252, 0.05));
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .related-article:hover::before {
        opacity: 1;
    }
    
    .related-article:hover {
        background: #fff;
        border-left-color: #4443a7;
        transform: translateX(8px);
        color: #4443a7;
        box-shadow: 0 4px 16px rgba(68, 67, 167, 0.15);
    }
    
    .related-article span {
        font-weight: 600;
        line-height: 1.5;
        position: relative;
        z-index: 1;
    }
    
    @media (max-width: 1024px) {
        .article-layout {
            grid-template-columns: 1fr;
            gap: 60px;
        }
        
        .article-sidebar {
            position: static;
        }
    }
    
    @media (max-width: 768px) {
        .article-hero-section {
            height: 50vh;
        }
        
        .article-hero-title {
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
        }
        
        .article-hero-content {
            padding: 0 20px;
        }
        
        .hero-star-shape-one {
            width: 50px;
            height: 50px;
            top: 10%;
            left: 5%;
        }
        
        .here-star-shape-two {
            width: 40px;
            height: 40px;
            top: 75%;
            right: 5%;
        }
        
        .particle {
            width: 3px;
            height: 3px;
        }
        
        .article-content-section::before {
            height: 80px;
            border-radius: 40px 40px 0 0;
        }
        
        .article-content-section::after {
            width: 40px;
            height: 4px;
        }
        
        .article-layout {
            gap: 40px;
            padding: 20px 20px 60px 20px;
        }
        
        .article-sidebar {
            padding: 25px 20px;
        }
        
        .article-meta {
            flex-direction: column;
            gap: 15px;
        }
        
        .breadcrumb {
            font-size: 0.9rem;
            padding: 0 20px;
        }
    }
    .hero-bg-grid {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
        pointer-events: none;
    }
    .article-hero-content {
        position: relative;
        z-index: 2;
    }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <section class="article-hero-section">
        <div class="article-hero-content">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('landing-page.aprenda') }}">Aprenda</a> /
                    @if($categoria === 'marketing' && $artigo['slug'] === 'recuperar-carrinhos-abandonados')
                        <a href="/aprenda/marketing">Marketing</a> /
                    @else
                        <a href="{{ route('aprenda.categoria', $categoria) }}">{{ ucfirst($categoria) }}</a> /
                    @endif
                    <span>{{ $artigo['titulo'] }}</span>
                </div>
                
                <div class="article-hero-heading">
                    <h1 class="article-hero-title">{{ $artigo['titulo'] }}</h1>
                </div>
            </div>
        </div>
        <img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdb5612f3ceb87940b7f5_bg-img.svg" alt="Grid background" class="hero-bg-grid" />
        <div class="hero-overlay">
            <img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdbd21b63e17a96583013_star-img.svg" loading="lazy" alt="star" class="hero-star-shape-one shiny_star" />
            <img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bdda12eac88a665aeff51_star-img%20(1).svg" loading="lazy" alt="star" class="here-star-shape-two has_rotate_anim" />
            <img src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/686bef9d0e346edc93576ee3_39a3c6089ba636aabc72d7af8aca79be_Special%20layer.png" loading="lazy" alt="shape" class="hero_circle_shape img_anim_one" />
        </div>
    </section>

    <!-- Content Section -->
    <section class="article-content-section">
        <div class="container">
            <div class="article-layout">
                <div class="article-main">
                    <div class="article-header">
                        <a href="{{ route('aprenda.categoria', $categoria) }}" class="back-to-category">
                            <i class="fa fa-arrow-left"></i> Voltar para {{ ucfirst($categoria) }}
                        </a>
                        <div class="article-meta">
                            <div class="meta-item">
                                <i class="fa fa-clock"></i>
                                <span>{{ $artigo['tempo_leitura'] }} de leitura</span>
                            </div>
                            <div class="meta-item">
                                <i class="fa fa-tag"></i>
                                <span>{{ ucfirst($categoria) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="article-content">
                        {!! $artigo['conteudo'] !!}
                        
                        <h3>Próximos passos</h3>
                        <p>Agora que você aprendeu sobre {{ $artigo['titulo'] }}, que tal explorar outros artigos relacionados em nossa seção de {{ ucfirst($categoria) }}? Temos muito mais conteúdo para ajudar você a dominar a plataforma Operizy.</p>
                        
                        <p>Se você tiver dúvidas ou precisar de ajuda adicional, não hesite em entrar em contato com nossa equipe de suporte. Estamos aqui para ajudá-lo a ter sucesso!</p>
                    </div>
                </div>
                
                <div class="article-sidebar">
                    <div class="sidebar-section">
                        <h3 class="sidebar-title">Artigos Relacionados</h3>
                        <div class="related-articles">
                            <a href="#" class="related-article">
                                <span>Estratégias de segmentação de email</span>
                            </a>
                            <a href="#" class="related-article">
                                <span>Como aumentar taxa de abertura</span>
                            </a>
                            <a href="#" class="related-article">
                                <span>Automação de email marketing</span>
                            </a>
                            <a href="#" class="related-article">
                                <span>Métricas importantes para email</span>
                            </a>
                            <a href="#" class="related-article">
                                <span>Templates de email que convertem</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section">
        <div class="container">
            <div class="footer-wrapper has_blurred_anim">
                <div class="footer-top">
                    <div class="footer-logo custom-footer-logo-col">
                        <div class="footer-logo-wrap"><a href="/" aria-current="page" class="footer-logo w-inline-block w--current"><img src="{{ asset('assets/imagens/logo.png') }}" loading="lazy" alt="Footer Logo img" class="footer-logo-img" /></a>
                            <p class="footer-para">A Operizy é uma plataforma de e-commerce completa que permite criar, gerenciar e escalar sua loja online com autonomia e inteligência. Com recursos como dropshipping nacional, print on demand, B2B, afiliados e campanhas personalizadas, atende desde iniciantes até quem já vende em alto volume. A solução ideal para quem busca uma loja virtual profissional, fácil de usar e pronta para crescer.<br /></p>
                        </div>
                    </div>
                    <div class="footer-links-cols">
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Institucional</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="/" aria-current="page" class="unoder-link-text w--current">Planos</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Quem somos</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Termos de uso</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Privacidade</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Ouvidoria</a></li>
                            </ul>
                        </div>
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Aprenda</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Blog</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Materiais</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Comunidade</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Central de ajuda</a></li>
                            </ul>
                        </div>
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Serviços</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Loja de aplicativos</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Loja de temas</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Loja de serviços e soluções</a></li>
                                <li class="unoder-list-item"><a href="/" class="unoder-link-text">Quero ser parceiro</a></li>
                            </ul>
                        </div>
                        <div class="footer-single-item custom-footer-col">
                            <h4 class="footer-heading-four">Social</h4>
                            <ul role="list" class="list-wrapper w-list-unstyled">
                                <li class="unoder-list-item"><a href="https://www.instagram.com/" target="_blank" class="unoder-link-text">Instagram</a></li>
                                <li class="unoder-list-item"><a href="https://www.linkedin.com/" target="_blank" class="unoder-link-text">LinkedIn</a></li>
                                <li class="unoder-list-item"><a href="https://www.facebook.com/" target="_blank" class="unoder-link-text">Facebook</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="testimoniel-border-wrapper footer-border">
                    <div class="testimoniel-border-line-left"></div>
                    <div class="testimoniel-border"></div>
                    <div class="testimoniel-border-line-right"></div>
                </div>
                <div class="copy-right">
                    <div class="copy-right-text">© 2025 Operizy. Todos os direitos reservados.</div>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=6857c979dd78e3f5bf316236" type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
    <script src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/js/webflow.schunk.36b8fb49256177c8.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/js/webflow.schunk.2f6736166c8a42f7.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/6857c979dd78e3f5bf316236/js/webflow.2209c6cf.1c596a33b4a7baac.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/gsap/3.13.0/gsap.min.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/gsap/3.13.0/ScrollTrigger.min.js" type="text/javascript"></script>
    <script src="https://cdn.prod.website-files.com/gsap/3.13.0/SplitText.min.js" type="text/javascript"></script>
    <script type="text/javascript">
        gsap.registerPlugin(ScrollTrigger, SplitText);
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            gsap.registerPlugin(ScrollTrigger);

            const blurredItems = document.querySelectorAll(".has_blurred_anim");

            blurredItems.forEach((el, index) => {
                const delayAttr = el.getAttribute("data-delay");
                const delay = delayAttr ? parseFloat(delayAttr) : 0.05 * index;

                gsap.fromTo(el, {
                    scale: 0.7,
                    filter: "blur(100px)",
                    opacity: 0,
                    transformPerspective: 1000
                }, {
                    scale: 1,
                    filter: "blur(0px)",
                    opacity: 1,
                    duration: 1.4,
                    ease: "power3.out",
                    delay: delay,
                    scrollTrigger: {
                        trigger: el,
                        start: "top 90%",
                        toggleActions: "play none none none",
                        once: true
                    }
                });
            });
        });
    </script>
    <script type="text/javascript">
        WebFont.load({
            google: {
                families: ["Manrope:regular,500,600,700,800"]
            }
        });
    </script>
    <script type="text/javascript">
        ! function(o, c) {
            var n = c.documentElement,
                t = " w-mod-";
            n.className += t + "js", ("ontouchstart" in o || o.DocumentTouch && c instanceof DocumentTouch) && (n.className += t + "touch")
        }(window, document);
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('newsletterForm');
        var successMsg = document.getElementById('newsletterSuccess');
        if(form && successMsg) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                form.reset();
                successMsg.classList.add('show');
                setTimeout(function() {
                    successMsg.classList.remove('show');
                }, 3500);
            });
        }
    });
    </script>
</body>
</html>