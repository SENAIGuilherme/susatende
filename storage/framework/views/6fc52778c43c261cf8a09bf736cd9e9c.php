<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUSatende Municipal - Telemedicina Inovadora para o SUS</title>
    <meta name="description"
        content="Plataforma inovadora de telemedicina que une tecnologia de ponta e humanização para revolucionar o atendimento de saúde pública no Brasil">
    <meta name="keywords" content="telemedicina, SUS, saúde pública, inteligência artificial, IoT, atendimento médico">

    <!-- Open Graph -->
    <meta property="og:title" content="SUSatende Municipal - Telemedicina Inovadora">
    <meta property="og:description"
        content="Revolucionando o atendimento de saúde pública com tecnologia de ponta e humanização">
    <meta property="og:type" content="website">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">

    <!-- CSS -->
    <style>
        /* SUSatende Municipal - Professional Healthcare Website Styles */

        /* ================================
   RESET & BASE STYLES
   ================================ */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            font-size: 16px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            overflow-x: hidden;
        }

        /* ================================
   CSS VARIABLES (DESIGN SYSTEM)
   ================================ */

        :root {
            /* Primary Colors - Medical & Trust */
            --primary-blue: #2c5aa0;
            --primary-blue-light: #3d6bb3;
            --primary-blue-dark: #1e3f72;

            /* Accent Colors - Life & Health */
            --accent-teal: #17a2b8;
            --accent-green: #28a745;
            --accent-orange: #fd7e14;

            /* Neutral Colors */
            --white: #ffffff;
            --gray-50: #f8f9fa;
            --gray-100: #e9ecef;
            --gray-200: #dee2e6;
            --gray-300: #ced4da;
            --gray-400: #adb5bd;
            --gray-500: #6c757d;
            --gray-600: #495057;
            --gray-700: #343a40;
            --gray-800: #212529;
            --gray-900: #1a1e21;

            /* Text Colors */
            --text-primary: #2c3e50;
            --text-secondary: #5a6c7d;
            --text-muted: #7b8794;
            --text-white: #ffffff;

            /* Gradients */
            --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-teal) 100%);
            --gradient-success: linear-gradient(135deg, var(--accent-green) 0%, var(--accent-teal) 100%);
            --gradient-hero: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            /* Shadows */
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 8px 25px rgba(0, 0, 0, 0.15);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.2);

            /* Spacing */
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 2rem;
            --spacing-xl: 3rem;
            --spacing-xxl: 4rem;

            /* Border Radius */
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;

            /* Transitions */
            --transition-fast: all 0.2s ease;
            --transition-normal: all 0.3s ease;
            --transition-slow: all 0.5s ease;

            /* Container Sizes */
            --container-sm: 540px;
            --container-md: 720px;
            --container-lg: 960px;
            --container-xl: 1140px;
            --container-xxl: 1320px;
        }

        /* ================================
   TYPOGRAPHY
   ================================ */

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 600;
            line-height: 1.2;
            margin-bottom: var(--spacing-sm);
            color: var(--text-primary);
        }

        h1 {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 700;
            line-height: 1.1;
        }

        h2 {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 600;
        }

        h3 {
            font-size: clamp(1.25rem, 2.5vw, 1.75rem);
            font-weight: 600;
        }

        h4 {
            font-size: 1.25rem;
            font-weight: 500;
        }

        p {
            margin-bottom: var(--spacing-sm);
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.7;
        }

        .lead {
            font-size: 1.25rem;
            font-weight: 400;
            color: var(--text-secondary);
        }

        /* ================================
   UTILITY CLASSES
   ================================ */

        .container {
            width: 100%;
            max-width: var(--container-xl);
            margin: 0 auto;
            padding: 0 var(--spacing-sm);
        }

        .section-header {
            text-align: center;
            max-width: 800px;
            margin: 0 auto var(--spacing-xxl) auto;
        }

        .section-header h2 {
            margin-bottom: var(--spacing-md);
        }

        .section-header p {
            font-size: 1.125rem;
            color: var(--text-muted);
        }

        .highlight {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        /* ================================
   BUTTONS
   ================================ */

        .btn {
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-xs);
            padding: var(--spacing-sm) var(--spacing-lg);
            border: none;
            border-radius: var(--radius-md);
            font-family: inherit;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: var(--transition-normal);
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: var(--text-white);
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }

        .btn-outline:hover {
            background: var(--primary-blue);
            color: var(--text-white);
            transform: translateY(-2px);
        }

        .btn-large {
            padding: var(--spacing-md) var(--spacing-xl);
            font-size: 1.125rem;
        }

        /* ================================
   HEADER & NAVIGATION
   ================================ */

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--gray-200);
            z-index: 1000;
            transition: var(--transition-normal);
        }

        .navbar {
            display: flex;
            padding: var(--spacing-sm) 0;
        }

        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            text-decoration: none;
        }

        .logo {
            height: 40px;
            width: auto;
        }

        .brand-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .municipal {
            color: var(--accent-teal);
            font-weight: 400;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            gap: var(--spacing-lg);
            margin: 0;
        }

        .navbar-nav a {
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 500;
            transition: var(--transition-fast);
            position: relative;
        }

        .navbar-nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: var(--transition-fast);
        }

        .navbar-nav a:hover::after {
            width: 100%;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-blue);
            cursor: pointer;
        }

        .auth-buttons {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            margin-right: 5vh;
        }

        .auth-buttons .btn {
            padding: var(--spacing-xs) var(--spacing-md);
            font-size: 0.9rem;
            border-radius: var(--radius-sm);
        }

        /* ================================
   HERO SECTION
   ================================ */

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: var(--spacing-xxl) 0;
            margin-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="%23ffffff" stroke-width="0.5" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.1;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-xxl);
            align-items: center;
        }

        .hero-text {
            z-index: 2;
        }

        .hero h1 {
            margin-bottom: var(--spacing-md);
            animation: fadeInUp 1s ease;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: var(--spacing-xl);
            color: var(--text-secondary);
            animation: fadeInUp 1s 0.2s both;
        }

        .hero-stats {
            display: grid;
            gap: var(--spacing-md);
            margin-bottom: var(--spacing-xl);
        }

        .stat {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            padding: var(--spacing-sm);
            background: rgba(255, 255, 255, 0.7);
            border-radius: var(--radius-lg);
            backdrop-filter: blur(10px);
            animation: fadeInUp 1s 0.4s both;
        }

        .stat i {
            font-size: 1.5rem;
            color: var(--primary-blue);
            min-width: 40px;
        }

        .stat strong {
            display: block;
            color: var(--text-primary);
            font-weight: 600;
        }

        .stat span {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .hero-cta {
            display: flex;
            gap: var(--spacing-md);
            animation: fadeInUp 1s 0.6s both;
        }

        .hero-visual {
            position: relative;
            z-index: 2;
        }

        .hero-image-container {
            position: relative;
            animation: fadeInRight 1s 0.3s both;
        }

        .hero-image {
            width: 100%;
            height: auto;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
        }

        .floating-card {
            position: absolute;
            background: var(--white);
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            font-weight: 500;
            animation: float 3s ease-in-out infinite;
        }

        .floating-card i {
            font-size: 1.25rem;
        }

        .tech-card {
            top: 10%;
            right: -10%;
            color: var(--primary-blue);
            animation-delay: 0s;
        }

        .iot-card {
            left: -10%;
            top: 50%;
            color: var(--accent-green);
            animation-delay: 1s;
        }

        .data-card {
            bottom: 10%;
            right: 10%;
            color: var(--accent-teal);
            animation-delay: 2s;
        }

        /* ================================
   MISSION SECTION
   ================================ */

        .mission {
            padding: var(--spacing-xxl) 0;
            background: var(--white);
        }

        .mission-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .mission-problem {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xxl);
        }

        .problem-card {
            padding: var(--spacing-xl);
            background: var(--gray-50);
            border-radius: var(--radius-xl);
            text-align: center;
            transition: var(--transition-normal);
            border: 1px solid var(--gray-200);
        }

        .problem-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .problem-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto var(--spacing-md);
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .problem-icon i {
            font-size: 2rem;
            color: var(--white);
        }

        .problem-card h3 {
            color: var(--text-primary);
            margin-bottom: var(--spacing-sm);
        }

        .mission-solution {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .mission-solution h3 {
            font-size: 2rem;
            margin-bottom: var(--spacing-md);
            color: var(--primary-blue);
        }

        .mission-solution>p {
            font-size: 1.125rem;
            margin-bottom: var(--spacing-xl);
        }

        .tech-pillars {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-lg);
            margin-top: var(--spacing-xl);
        }

        .pillar {
            padding: var(--spacing-lg);
            background: var(--white);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            transition: var(--transition-normal);
        }

        .pillar:hover {
            border-color: var(--primary-blue);
            transform: translateY(-3px);
        }

        .pillar-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto var(--spacing-sm);
            background: var(--gradient-success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pillar-icon i {
            font-size: 1.5rem;
            color: var(--white);
        }

        .pillar h4 {
            text-align: center;
            margin-bottom: var(--spacing-sm);
            color: var(--text-primary);
        }

        .pillar p {
            text-align: center;
            font-size: 0.875rem;
        }

        /* ================================
   TECHNOLOGY SECTION
   ================================ */

        .technology {
            padding: var(--spacing-xxl) 0;
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--white) 100%);
        }

        .tech-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--spacing-xl);
        }

        .tech-card {
            background: var(--white);
            padding: var(--spacing-xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            transition: var(--transition-normal);
            border: 1px solid var(--gray-200);
        }

        .tech-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .tech-icon {
            width: 70px;
            height: 70px;
            margin-bottom: var(--spacing-md);
            background: var(--gradient-primary);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tech-icon i {
            font-size: 1.75rem;
            color: var(--white);
        }

        .tech-card h3 {
            margin-bottom: var(--spacing-md);
            color: var(--text-primary);
        }

        .tech-card p {
            margin-bottom: var(--spacing-md);
        }

        .tech-card ul {
            list-style: none;
            padding: 0;
        }

        .tech-card li {
            padding: var(--spacing-xs) 0;
            position: relative;
            padding-left: var(--spacing-md);
            color: var(--text-secondary);
        }

        .tech-card li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--accent-green);
            font-weight: bold;
        }

        /* ================================
   SOLUTION SECTION
   ================================ */

        .solution {
            padding: var(--spacing-xxl) 0;
            background: var(--white);
        }

        .solution-workflow {
            max-width: 900px;
            margin: 0 auto var(--spacing-xxl);
        }

        .workflow-step {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: var(--spacing-lg);
            margin-bottom: var(--spacing-xl);
            position: relative;
        }

        .workflow-step:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 30px;
            top: 70px;
            bottom: -30px;
            width: 2px;
            background: var(--gradient-primary);
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            z-index: 2;
            position: relative;
        }

        .step-content {
            padding-top: var(--spacing-xs);
        }

        .step-content h3 {
            margin-bottom: var(--spacing-sm);
            color: var(--primary-blue);
        }

        .step-features {
            display: flex;
            flex-wrap: wrap;
            gap: var(--spacing-xs);
            margin-top: var(--spacing-sm);
        }

        .feature {
            background: var(--gray-100);
            padding: var(--spacing-xs) var(--spacing-sm);
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .solution-benefits h3 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: var(--spacing-xl);
            color: var(--primary-blue);
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--spacing-lg);
        }

        .benefit-card {
            text-align: center;
            padding: var(--spacing-xl);
            background: var(--gray-50);
            border-radius: var(--radius-lg);
            transition: var(--transition-normal);
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .benefit-card i {
            font-size: 3rem;
            color: var(--accent-teal);
            margin-bottom: var(--spacing-md);
        }

        .benefit-card h4 {
            margin-bottom: var(--spacing-sm);
            color: var(--text-primary);
        }

        /* ================================
   IMPACT SECTION
   ================================ */

        .impact {
            padding: var(--spacing-xxl) 0;
            background: linear-gradient(135deg, var(--gray-50) 0%, var(--white) 100%);
        }

        .impact-areas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--spacing-xl);
            margin-bottom: var(--spacing-xxl);
        }

        .impact-card {
            background: var(--white);
            padding: var(--spacing-xl);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            transition: var(--transition-normal);
        }

        .impact-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .impact-icon {
            width: 70px;
            height: 70px;
            margin-bottom: var(--spacing-md);
            background: var(--gradient-success);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .impact-icon i {
            font-size: 1.75rem;
            color: var(--white);
        }

        .impact-card h3 {
            margin-bottom: var(--spacing-md);
            color: var(--text-primary);
        }

        .impact-card ul {
            list-style: none;
            padding: 0;
        }

        .impact-card li {
            padding: var(--spacing-xs) 0;
            position: relative;
            padding-left: var(--spacing-md);
            color: var(--text-secondary);
        }

        .impact-card li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: var(--accent-teal);
            font-weight: bold;
        }

        .impact-vision {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .vision-content h3 {
            font-size: 2rem;
            margin-bottom: var(--spacing-md);
            color: var(--primary-blue);
        }

        .vision-content p {
            font-size: 1.125rem;
            margin-bottom: var(--spacing-lg);
        }

        blockquote {
            font-size: 1.25rem;
            font-style: italic;
            color: var(--text-secondary);
            border-left: 4px solid var(--accent-teal);
            padding-left: var(--spacing-md);
            margin: var(--spacing-lg) 0;
            background: var(--gray-50);
            padding: var(--spacing-lg);
            border-radius: var(--radius-md);
        }

        /* ================================
   CTA SECTION
   ================================ */

        .cta-section {
            padding: var(--spacing-xxl) 0;
            background: var(--gradient-primary);
            color: var(--white);
            text-align: center;
        }

        .cta-content h2 {
            color: var(--white);
            margin-bottom: var(--spacing-md);
        }

        .cta-content p {
            font-size: 1.125rem;
            margin-bottom: var(--spacing-xl);
            color: rgba(255, 255, 255, 0.9);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: var(--spacing-md);
            flex-wrap: wrap;
        }

        .cta-section .btn-primary {
            background: var(--white);
            color: var(--primary-blue);
        }

        .cta-section .btn-primary:hover {
            background: var(--gray-100);
        }

        .cta-section .btn-outline {
            border-color: var(--white);
            color: var(--white);
        }

        .cta-section .btn-outline:hover {
            background: var(--white);
            color: var(--primary-blue);
        }

        /* ================================
   FOOTER
   ================================ */

        .footer {
            background: var(--gray-900);
            color: var(--white);
            padding: var(--spacing-xxl) 0 var(--spacing-lg);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-xl);
            margin-bottom: var(--spacing-xl);
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            margin-bottom: var(--spacing-md);
        }

        .footer-logo {
            height: 40px;
            width: auto;
            filter: brightness(0) invert(1);
        }

        .footer-brand h3 {
            color: var(--white);
            margin: 0;
        }

        .footer-section h4 {
            color: var(--white);
            margin-bottom: var(--spacing-md);
            font-size: 1.125rem;
        }

        .footer-section p {
            color: var(--gray-300);
            margin-bottom: var(--spacing-md);
        }

        .social-links {
            display: flex;
            gap: var(--spacing-sm);
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: var(--gray-700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-decoration: none;
            transition: var(--transition-fast);
        }

        .social-links a:hover {
            background: var(--primary-blue);
            transform: translateY(-2px);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-sm);
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            color: var(--gray-300);
        }

        .contact-item i {
            color: var(--accent-teal);
            width: 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: var(--spacing-xs);
        }

        .footer-links a {
            color: var(--gray-300);
            text-decoration: none;
            transition: var(--transition-fast);
        }

        .footer-links a:hover {
            color: var(--accent-teal);
        }

        .footer-bottom {
            border-top: 1px solid var(--gray-700);
            padding-top: var(--spacing-lg);
            text-align: center;
            color: var(--gray-400);
        }

        /* ================================
   ANIMATIONS
   ================================ */

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* ================================
   RESPONSIVE DESIGN
   ================================ */

        @media (max-width: 1200px) {
            .container {
                max-width: var(--container-lg);
            }
        }

        @media (max-width: 992px) {
            .container {
                max-width: var(--container-md);
            }

            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: var(--spacing-xl);
            }

            .hero-visual {
                order: -1;
            }

            .floating-card {
                position: relative;
                display: none;
            }

            .tech-grid {
                grid-template-columns: 1fr;
            }

            .workflow-step {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .workflow-step::after {
                display: none;
            }

            .step-number {
                margin: 0 auto var(--spacing-md);
            }
        }

        @media (max-width: 768px) {
            .container {
                max-width: var(--container-sm);
                padding: 0 var(--spacing-md);
            }

            .navbar-nav {
                display: none;
            }

            .auth-buttons {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero {
                padding: var(--spacing-xl) 0;
                min-height: auto;
            }

            .hero-stats {
                grid-template-columns: 1fr;
            }

            .hero-cta {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .mission-problem {
                grid-template-columns: 1fr;
            }

            .tech-pillars {
                grid-template-columns: 1fr;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .impact-areas {
                grid-template-columns: 1fr;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            :root {
                --spacing-xs: 0.375rem;
                --spacing-sm: 0.75rem;
                --spacing-md: 1rem;
                --spacing-lg: 1.5rem;
                --spacing-xl: 2rem;
                --spacing-xxl: 2.5rem;
            }

            .section-header {
                margin-bottom: var(--spacing-xl);
            }

            h1 {
                font-size: 2rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .problem-card,
            .tech-card,
            .impact-card,
            .benefit-card {
                padding: var(--spacing-md);
            }

            .step-features {
                justify-content: center;
            }
        }

        /* ================================
   ACCESSIBILITY IMPROVEMENTS
   ================================ */

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Focus styles for better accessibility */
        a:focus,
        button:focus,
        .btn:focus {
            outline: 2px solid var(--accent-teal);
            outline-offset: 2px;
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            :root {
                --gray-100: #000000;
                --gray-200: #ffffff;
                --text-secondary: #000000;
            }
        }

        /* ================================
   PRINT STYLES
   ================================ */

        @media print {

            .header,
            .footer,
            .cta-section,
            .floating-card,
            .btn {
                display: none !important;
            }

            .hero {
                margin-top: 0;
            }

            * {
                background: white !important;
                color: black !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="navbar-brand">
                    <span class="brand-text">SUSatende<span class="municipal">Municipal</span></span>
                </div>

                <ul class="navbar-nav">
                    <li><a href="#inicio">Início</a></li>
                    <li><a href="#missao">Nossa Missão</a></li>
                    <li><a href="#tecnologia">Tecnologia</a></li>
                    <li><a href="#solucao">Nossa Solução</a></li>
                    <li><a href="#impacto">Impacto</a></li>
                    <li><a href="#contato">Contato</a></li>
                </ul>



                <button class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <div class="auth-buttons">
                <a href="/login" class="btn btn-outline">
                    <i class="fas fa-sign-in-alt"></i>
                    Entrar
                </a>
                <a href="/register" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Cadastrar
                </a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Revolucionando o <span class="highlight">Atendimento de Saúde</span> com Tecnologia e
                        Humanização</h1>
                    <p class="hero-subtitle">O SUSatende Municipal é uma plataforma inovadora de telemedicina híbrida
                        que combina inteligência artificial, IoT e cuidado humano para levar atendimento médico
                        especializado a todos os cantos do Brasil.</p>

                    <div class="hero-stats">
                        <div class="stat">
                            <i class="fas fa-users"></i>
                            <div>
                                <strong>Mais Acesso</strong>
                                <span>Especialidades médicas em lugares remotos</span>
                            </div>
                        </div>
                        <div class="stat">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Menos Filas</strong>
                                <span>Redução significativa no tempo de espera</span>
                            </div>
                        </div>
                        <div class="stat">
                            <i class="fas fa-heart"></i>
                            <div>
                                <strong>Mais Humanização</strong>
                                <span>Atendimento presencial com suporte tecnológico</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-cta">
                        <a href="#solucao" class="btn btn-primary">Conheça Nossa Solução</a>
                        <a href="#contato" class="btn btn-outline">Fale Conosco</a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="hero-image-container">
                        <img src="<?php echo e(asset('images/img.webp')); ?>"
                            alt="Médica realizando teleconsulta com tecnologia avançada" class="hero-image">
                        <div class="floating-card tech-card">
                            <i class="fas fa-robot"></i>
                            <span>IA Médica</span>
                        </div>
                        <div class="floating-card iot-card">
                            <i class="fas fa-heartbeat"></i>
                            <span>IoT Saúde</span>
                        </div>
                        <div class="floating-card data-card">
                            <i class="fas fa-chart-line"></i>
                            <span>Big Data</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section id="missao" class="mission">
        <div class="container">
            <div class="section-header">
                <h2>Por que existimos?</h2>
                <p>A atual estrutura de saúde pública enfrenta desafios que podem ser superados com tecnologia e
                    humanização</p>
            </div>

            <div class="mission-content">
                <div class="mission-problem">
                    <div class="problem-card">
                        <div class="problem-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h3>Dimensões Continentais</h3>
                        <p>O Brasil possui dimensões continentais que dificultam o acesso à saúde especializada em
                            regiões remotas, onde a retenção de profissionais é desafiadora.</p>
                    </div>

                    <div class="problem-card">
                        <div class="problem-icon">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <h3>Longas Filas de Espera</h3>
                        <p>A população SUS dependente enfrenta longas filas para atendimento especializado,
                            comprometendo a qualidade do cuidado de saúde.</p>
                    </div>

                    <div class="problem-card">
                        <div class="problem-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h3>Escassez de Especialistas</h3>
                        <p>Dificuldades econômicas, de segurança e acesso limitam a presença de especialistas em
                            diversas regiões do país.</p>
                    </div>
                </div>

                <div class="mission-solution">
                    <h3>Nossa Resposta Tecnológica</h3>
                    <p>O SUSatende Municipal surge como uma solução inovadora que aproveita o amadurecimento das
                        tecnologias de IA, IoT e Big Data para criar uma ponte entre o conhecimento médico especializado
                        e as comunidades que mais precisam de cuidados de qualidade.</p>

                    <div class="tech-pillars">
                        <div class="pillar">
                            <div class="pillar-icon">
                                <i class="fas fa-brain"></i>
                            </div>
                            <h4>Inteligência Artificial</h4>
                            <p>Algoritmos avançados que auxiliam no diagnóstico e análise de dados médicos,
                                proporcionando insights valiosos aos profissionais.</p>
                        </div>

                        <div class="pillar">
                            <div class="pillar-icon">
                                <i class="fas fa-network-wired"></i>
                            </div>
                            <h4>Internet das Coisas</h4>
                            <p>Dispositivos conectados que coletam dados biométricos em tempo real, transmitindo
                                informações precisas aos médicos remotos.</p>
                        </div>

                        <div class="pillar">
                            <div class="pillar-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <h4>Big Data</h4>
                            <p>Processamento de grandes volumes de dados de saúde para identificar padrões e melhorar
                                continuamente os cuidados.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Section -->
    <section id="tecnologia" class="technology">
        <div class="container">
            <div class="section-header">
                <h2>Tecnologia de Ponta a Serviço da Vida</h2>
                <p>Combinamos as mais avançadas tecnologias para criar uma experiência de cuidado único e eficaz</p>
            </div>

            <div class="tech-grid">
                <div class="tech-card">
                    <div class="tech-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <h3>Dispositivos Biométricos Inteligentes</h3>
                    <p>Sensores e dispositivos IoT que capturam sinais vitais com precisão hospitalar, transmitindo
                        dados em tempo real para análise médica especializada.</p>
                    <ul>
                        <li>Estetoscópios digitais de alta precisão</li>
                        <li>Monitores de pressão arterial conectados</li>
                        <li>Oxímetros e termômetros inteligentes</li>
                        <li>Dispositivos de ECG portáteis</li>
                    </ul>
                </div>

                <div class="tech-card">
                    <div class="tech-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <h3>Plataforma de Teleconsulta Híbrida</h3>
                    <p>Aplicação exclusiva que integra videochamada, prontuário eletrônico e monitoramento em tempo
                        real, criando uma experiência de consulta completa.</p>
                    <ul>
                        <li>Videochamada HD com baixa latência</li>
                        <li>Prontuário eletrônico integrado</li>
                        <li>Painel de dados vitais em tempo real</li>
                        <li>Transcrição automática de consultas</li>
                    </ul>
                </div>

                <div class="tech-card">
                    <div class="tech-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <h3>Análise Inteligente por IA</h3>
                    <p>Inteligência artificial que analisa dados históricos, identifica padrões e oferece insights para
                        apoiar o diagnóstico médico especializado.</p>
                    <ul>
                        <li>Análise de séries históricas de saúde</li>
                        <li>Detecção de padrões anômalos</li>
                        <li>Sugestões de diagnóstico diferencial</li>
                        <li>Alertas de risco automatizados</li>
                    </ul>
                </div>

                <div class="tech-card">
                    <div class="tech-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Segurança e Compliance</h3>
                    <p>Toda a plataforma é desenvolvida seguindo rigorosos padrões de segurança, privacidade e
                        compliance exigidos pela área de saúde.</p>
                    <ul>
                        <li>Conformidade total com LGPD</li>
                        <li>Assinatura digital certificada</li>
                        <li>Criptografia de dados de ponta</li>
                        <li>Integração com sistemas do MS</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Solution Section -->
    <section id="solucao" class="solution">
        <div class="container">
            <div class="section-header">
                <h2>Nossa Solução: Polos Assistenciais Tecnológicos</h2>
                <p>Levamos o conhecimento médico especializado para perto do paciente através de estruturas híbridas
                    inovadoras</p>
            </div>

            <div class="solution-workflow">
                <div class="workflow-step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Cadastro e Agendamento</h3>
                        <p>O município cadastra seus usuários na plataforma. Cidadãos acessam facilmente o app e
                            escolhem entre especialidades oferecidas, agendando consultas de forma simples e intuitiva.
                        </p>
                        <div class="step-features">
                            <span class="feature">App intuitivo</span>
                            <span class="feature">Múltiplas especialidades</span>
                            <span class="feature">Agendamento fácil</span>
                        </div>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Pré-consulta Inteligente</h3>
                        <p>Antes da consulta, o paciente preenche um formulário de pré-consulta com histórico médico,
                            pode enviar imagens de lesões, resultados de exames e informações relevantes. A IA processa
                            e organiza essas informações.</p>
                        <div class="step-features">
                            <span class="feature">Histórico digital</span>
                            <span class="feature">Upload de imagens</span>
                            <span class="feature">Análise por IA</span>
                        </div>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Atendimento no Polo</h3>
                        <p>O paciente se dirige ao Núcleo Assistencial Tecnológico (NAT), onde é recebido por enfermeira
                            ou técnico de enfermagem que o conduz a um consultório equipado com tecnologia de ponta.</p>
                        <div class="step-features">
                            <span class="feature">Acolhimento humanizado</span>
                            <span class="feature">Equipamentos IoT</span>
                            <span class="feature">Suporte profissional</span>
                        </div>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h3>Consulta Especializada</h3>
                        <p>A teleconsulta híbrida conecta o paciente com médico especialista remoto. Dispositivos
                            biométricos transmitem dados em tempo real, enquanto a IA oferece insights baseados no
                            histórico do paciente.</p>
                        <div class="step-features">
                            <span class="feature">Especialista remoto</span>
                            <span class="feature">Dados em tempo real</span>
                            <span class="feature">Insights de IA</span>
                        </div>
                    </div>
                </div>

                <div class="workflow-step">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h3>Acompanhamento Contínuo</h3>
                        <p>Após a consulta, o paciente recebe prescrições com assinatura digital válida, tem acesso ao
                            histórico completo e pode acompanhar sua evolução através do app pessoal de saúde.</p>
                        <div class="step-features">
                            <span class="feature">Prescrição digital</span>
                            <span class="feature">Histórico completo</span>
                            <span class="feature">Acompanhamento contínuo</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="solution-benefits">
                <h3>Diferenciais da Nossa Abordagem</h3>
                <div class="benefits-grid">
                    <div class="benefit-card">
                        <i class="fas fa-handshake"></i>
                        <h4>Humanização + Tecnologia</h4>
                        <p>Combinamos o melhor da tecnologia com o cuidado humano, garantindo que o paciente não se
                            sinta isolado durante o atendimento.</p>
                    </div>

                    <div class="benefit-card">
                        <i class="fas fa-graduation-cap"></i>
                        <h4>IA que Aprende</h4>
                        <p>Nossa inteligência artificial se aprimora constantemente com cada atendimento, tornando-se
                            mais precisa e eficaz ao longo do tempo.</p>
                    </div>

                    <div class="benefit-card">
                        <i class="fas fa-mobile-alt"></i>
                        <h4>App Pessoal de Saúde</h4>
                        <p>O cidadão tem acesso completo ao seu histórico médico, podendo apresentá-lo quando necessário
                            em qualquer estabelecimento de saúde.</p>
                    </div>

                    <div class="benefit-card">
                        <i class="fas fa-file-signature"></i>
                        <h4>Documentos Válidos</h4>
                        <p>Todas as prescrições e atestados possuem assinatura digital certificada, sendo válidos em
                            estabelecimentos públicos e privados.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Section -->
    <section id="impacto" class="impact">
        <div class="container">
            <div class="section-header">
                <h2>Transformando Vidas e Comunidades</h2>
                <p>Nosso impacto vai além dos números - estamos construindo um futuro mais saudável e acessível para
                    todos</p>
            </div>

            <div class="impact-areas">
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3>Para os Cidadãos</h3>
                    <ul>
                        <li>Acesso a especialidades médicas sem deslocamentos longos</li>
                        <li>Redução significativa no tempo de espera</li>
                        <li>Atendimento de qualidade com tecnologia de ponta</li>
                        <li>Histórico médico sempre acessível</li>
                        <li>Economia em deslocamentos e custos</li>
                    </ul>
                </div>

                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-city"></i>
                    </div>
                    <h3>Para os Municípios</h3>
                    <ul>
                        <li>Otimização dos recursos de saúde pública</li>
                        <li>Redução de custos operacionais</li>
                        <li>Melhoria nos indicadores de saúde</li>
                        <li>Facilidade na prestação de contas ao MS</li>
                        <li>Atração de profissionais especialistas</li>
                    </ul>
                </div>

                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Para os Profissionais</h3>
                    <ul>
                        <li>Flexibilidade para atender de qualquer localização</li>
                        <li>Suporte de IA para diagnósticos mais precisos</li>
                        <li>Acesso a dados completos do paciente</li>
                        <li>Oportunidade de impactar mais vidas</li>
                        <li>Ambiente tecnológico avançado de trabalho</li>
                    </ul>
                </div>
            </div>

            <div class="impact-vision">
                <div class="vision-content">
                    <h3>Nossa Visão de Futuro</h3>
                    <p>Acreditamos em um Brasil onde a tecnologia não substitui o cuidado humano, mas o potencializa.
                        Onde cada cidadão, independente de onde more, tenha acesso a cuidados de saúde de qualidade.
                        Onde a inovação serve à vida e à dignidade humana.</p>

                    <blockquote>
                        "O SUSatende Municipal representa mais que uma evolução tecnológica na saúde - é uma revolução
                        na forma como cuidamos uns dos outros, unindo o melhor da ciência com o calor humano que todo
                        paciente merece."
                    </blockquote>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Faça Parte da Revolução da Saúde</h2>
                <p>Junte-se a nós na missão de democratizar o acesso à saúde de qualidade, combinando tecnologia de
                    ponta com o cuidado humano que cada pessoa merece.</p>

                <div class="cta-buttons">
                    <a href="#contato" class="btn btn-primary btn-large">
                        <i class="fas fa-rocket"></i>
                        Implementar em Seu Município
                    </a>
                    <a href="mailto:contato@susatende.com.br" class="btn btn-outline btn-large">
                        <i class="fas fa-envelope"></i>
                        Entre em Contato
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contato" class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-brand">
                        <h3>SUSatende<span class="municipal">Municipal</span></h3>
                    </div>
                    <p>Revolucionando o atendimento de saúde pública através da união entre tecnologia de ponta e
                        cuidado humano.</p>

                    <div class="social-links">
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Contato</h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>contato@susatende.com.br</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+55 (11) 0000-0000</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>São Paulo, SP - Brasil</span>
                        </div>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Links Importantes</h4>
                    <ul class="footer-links">
                        <li><a href="#missao">Nossa Missão</a></li>
                        <li><a href="#tecnologia">Tecnologia</a></li>
                        <li><a href="#solucao">Nossa Solução</a></li>
                        <li><a href="#impacto">Impacto Social</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Compliance e Segurança</h4>
                    <ul class="footer-links">
                        <li><a href="#">Política de Privacidade</a></li>
                        <li><a href="#">Termos de Uso</a></li>
                        <li><a href="#">Conformidade LGPD</a></li>
                        <li><a href="#">Certificações</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 SUSatende Municipal. Todos os direitos reservados. Desenvolvido com ❤️ para transformar a
                    saúde pública no Brasil.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        /**
         * SUSatende Municipal - Main JavaScript
         * Professional Healthcare Website Interactive Features
         */

        (function() {
            'use strict';

            // ================================
            // UTILITY FUNCTIONS
            // ================================

            const utils = {
                // Debounce function for performance optimization
                debounce: function(func, wait, immediate) {
                    let timeout;
                    return function executedFunction() {
                        const context = this;
                        const args = arguments;
                        const later = function() {
                            timeout = null;
                            if (!immediate) func.apply(context, args);
                        };
                        const callNow = immediate && !timeout;
                        clearTimeout(timeout);
                        timeout = setTimeout(later, wait);
                        if (callNow) func.apply(context, args);
                    };
                },

                // Throttle function for scroll events
                throttle: function(func, limit) {
                    let inThrottle;
                    return function() {
                        const args = arguments;
                        const context = this;
                        if (!inThrottle) {
                            func.apply(context, args);
                            inThrottle = true;
                            setTimeout(() => inThrottle = false, limit);
                        }
                    };
                },

                // Check if element is in viewport
                isInViewport: function(element, offset = 0) {
                    const rect = element.getBoundingClientRect();
                    return (
                        rect.top >= offset &&
                        rect.left >= 0 &&
                        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) - offset &&
                        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
                    );
                },

                // Smooth scroll to element
                scrollToElement: function(element, offset = 80) {
                    const elementPosition = element.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            };

            // ================================
            // MOBILE NAVIGATION
            // ================================

            const mobileNavigation = {
                init: function() {
                    this.createMobileMenu();
                    this.bindEvents();
                },

                createMobileMenu: function() {
                    const navbar = document.querySelector('.navbar');
                    const navbarNav = document.querySelector('.navbar-nav');

                    if (!navbar || !navbarNav) return;

                    // Create mobile menu overlay
                    const mobileMenuOverlay = document.createElement('div');
                    mobileMenuOverlay.classList.add('mobile-menu-overlay');
                    mobileMenuOverlay.innerHTML = `
                <div class="mobile-menu-content">
                    <div class="mobile-menu-header">
                        <span class="mobile-menu-title">Menu</span>
                        <button class="mobile-menu-close">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <nav class="mobile-nav">
                        ${navbarNav.outerHTML}
                        <div class="mobile-auth-buttons">
                            <a href="/login" class="mobile-auth-btn mobile-auth-btn-login">
                                <i class="fas fa-sign-in-alt"></i>
                                Entrar
                            </a>
                            <a href="/register" class="mobile-auth-btn mobile-auth-btn-register">
                                <i class="fas fa-user-plus"></i>
                                Cadastrar
                            </a>
                        </div>
                    </nav>
                </div>
            `;

                    document.body.appendChild(mobileMenuOverlay);

                    // Add CSS for mobile menu
                    const style = document.createElement('style');
                    style.textContent = `
                .mobile-menu-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0, 0, 0, 0.8);
                    z-index: 9999;
                    opacity: 0;
                    visibility: hidden;
                    transition: all 0.3s ease;
                }

                .mobile-menu-overlay.active {
                    opacity: 1;
                    visibility: visible;
                }

                .mobile-menu-content {
                    position: absolute;
                    right: 0;
                    top: 0;
                    bottom: 0;
                    width: 280px;
                    max-width: 90vw;
                    background: white;
                    transform: translateX(100%);
                    transition: transform 0.3s ease;
                    box-shadow: -2px 0 10px rgba(0, 0, 0, 0.1);
                }

                .mobile-menu-overlay.active .mobile-menu-content {
                    transform: translateX(0);
                }

                .mobile-menu-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 1.5rem;
                    border-bottom: 1px solid #e9ecef;
                }

                .mobile-menu-title {
                    font-size: 1.25rem;
                    font-weight: 600;
                    color: #2c5aa0;
                }

                .mobile-menu-close {
                    background: none;
                    border: none;
                    font-size: 1.25rem;
                    color: #6c757d;
                    cursor: pointer;
                    padding: 0.5rem;
                    border-radius: 0.375rem;
                    transition: background-color 0.2s ease;
                }

                .mobile-menu-close:hover {
                    background: #f8f9fa;
                }

                .mobile-nav .navbar-nav {
                    flex-direction: column;
                    padding: 1rem 0;
                    gap: 0;
                }

                .mobile-nav .navbar-nav a {
                    display: block;
                    padding: 1rem 1.5rem;
                    border-bottom: 1px solid #f8f9fa;
                    font-weight: 500;
                    transition: background-color 0.2s ease;
                }

                .mobile-nav .navbar-nav a:hover {
                    background: #f8f9fa;
                }

                .mobile-nav .navbar-nav a::after {
                    display: none;
                }

                .mobile-auth-buttons {
                    display: flex;
                    flex-direction: column;
                    gap: 1rem;
                    padding: 1.5rem;
                    border-top: 1px solid #f8f9fa;
                    margin-top: 1rem;
                }

                .mobile-auth-btn {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.5rem;
                    padding: 0.875rem 1.5rem;
                    border-radius: 0.5rem;
                    text-decoration: none;
                    font-weight: 500;
                    font-size: 1rem;
                    transition: all 0.2s ease;
                    border: 2px solid transparent;
                    text-align: center;
                }

                .mobile-auth-btn i {
                    font-size: 0.875rem;
                }

                .mobile-auth-btn-login {
                    background-color: transparent;
                    color: #2c5aa0;
                    border-color: #2c5aa0;
                }

                .mobile-auth-btn-login:hover {
                    background-color: #2c5aa0;
                    color: white;
                    text-decoration: none;
                }

                .mobile-auth-btn-register {
                    background-color: #2c5aa0;
                    color: white;
                    border-color: #2c5aa0;
                }

                .mobile-auth-btn-register:hover {
                    background-color: #1e3f72;
                    border-color: #1e3f72;
                    color: white;
                    text-decoration: none;
                }

                @media (min-width: 993px) {
                    .mobile-menu-overlay {
                        display: none !important;
                    }
                }
            `;
                    document.head.appendChild(style);
                },

                bindEvents: function() {
                    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
                    const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
                    const mobileMenuClose = document.querySelector('.mobile-menu-close');
                    const mobileNavLinks = document.querySelectorAll('.mobile-nav .navbar-nav a');

                    if (!mobileMenuBtn || !mobileMenuOverlay) return;

                    // Open mobile menu
                    mobileMenuBtn.addEventListener('click', () => {
                        mobileMenuOverlay.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    });

                    // Close mobile menu
                    const closeMobileMenu = () => {
                        mobileMenuOverlay.classList.remove('active');
                        document.body.style.overflow = '';
                    };

                    if (mobileMenuClose) {
                        mobileMenuClose.addEventListener('click', closeMobileMenu);
                    }

                    // Close on overlay click
                    mobileMenuOverlay.addEventListener('click', (e) => {
                        if (e.target === mobileMenuOverlay) {
                            closeMobileMenu();
                        }
                    });

                    // Close on navigation link click
                    mobileNavLinks.forEach(link => {
                        link.addEventListener('click', () => {
                            closeMobileMenu();
                        });
                    });

                    // Close on escape key
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape' && mobileMenuOverlay.classList.contains('active')) {
                            closeMobileMenu();
                        }
                    });
                }
            };

            // ================================
            // SMOOTH SCROLLING NAVIGATION
            // ================================

            const smoothScrolling = {
                init: function() {
                    this.bindEvents();
                },

                bindEvents: function() {
                    // Handle navigation links
                    const navLinks = document.querySelectorAll('a[href^="#"]');

                    navLinks.forEach(link => {
                        link.addEventListener('click', (e) => {
                            const href = link.getAttribute('href');

                            // Skip if it's just a hash
                            if (href === '#') return;

                            const targetElement = document.querySelector(href);

                            if (targetElement) {
                                e.preventDefault();
                                utils.scrollToElement(targetElement);
                            }
                        });
                    });
                }
            };

            // ================================
            // HEADER SCROLL EFFECTS
            // ================================

            const headerEffects = {
                init: function() {
                    this.header = document.querySelector('.header');
                    if (!this.header) return;

                    this.bindEvents();
                },

                bindEvents: function() {
                    const scrollHandler = utils.throttle(() => {
                        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                        if (scrollTop > 100) {
                            this.header.classList.add('scrolled');
                        } else {
                            this.header.classList.remove('scrolled');
                        }
                    }, 10);

                    window.addEventListener('scroll', scrollHandler);

                    // Add CSS for scrolled state
                    const style = document.createElement('style');
                    style.textContent = `
                .header.scrolled {
                    background: rgba(255, 255, 255, 0.98);
                    backdrop-filter: blur(20px);
                    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
                }
            `;
                    document.head.appendChild(style);
                }
            };

            // ================================
            // SCROLL ANIMATIONS
            // ================================

            const scrollAnimations = {
                init: function() {
                    this.observeElements();
                    this.addAnimationStyles();
                },

                observeElements: function() {
                    // Elements to animate on scroll
                    const animatedElements = document.querySelectorAll(`
                .problem-card,
                .tech-card,
                .pillar,
                .workflow-step,
                .benefit-card,
                .impact-card,
                .section-header
            `);

                    // Intersection Observer for scroll animations
                    const observerOptions = {
                        threshold: 0.1,
                        rootMargin: '0px 0px -50px 0px'
                    };

                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('animate-in');
                                observer.unobserve(entry.target);
                            }
                        });
                    }, observerOptions);

                    animatedElements.forEach(element => {
                        element.classList.add('animate-on-scroll');
                        observer.observe(element);
                    });
                },

                addAnimationStyles: function() {
                    const style = document.createElement('style');
                    style.textContent = `
                .animate-on-scroll {
                    opacity: 0;
                    transform: translateY(30px);
                    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
                }

                .animate-on-scroll.animate-in {
                    opacity: 1;
                    transform: translateY(0);
                }

                .workflow-step.animate-on-scroll {
                    transform: translateX(-30px);
                }

                .workflow-step.animate-on-scroll.animate-in {
                    transform: translateX(0);
                }

                /* Stagger animation for grid items */
                .problem-card:nth-child(1) { transition-delay: 0.1s; }
                .problem-card:nth-child(2) { transition-delay: 0.2s; }
                .problem-card:nth-child(3) { transition-delay: 0.3s; }

                .tech-card:nth-child(1) { transition-delay: 0.1s; }
                .tech-card:nth-child(2) { transition-delay: 0.2s; }
                .tech-card:nth-child(3) { transition-delay: 0.3s; }
                .tech-card:nth-child(4) { transition-delay: 0.4s; }

                .benefit-card:nth-child(1) { transition-delay: 0.1s; }
                .benefit-card:nth-child(2) { transition-delay: 0.2s; }
                .benefit-card:nth-child(3) { transition-delay: 0.3s; }
                .benefit-card:nth-child(4) { transition-delay: 0.4s; }

                .impact-card:nth-child(1) { transition-delay: 0.1s; }
                .impact-card:nth-child(2) { transition-delay: 0.2s; }
                .impact-card:nth-child(3) { transition-delay: 0.3s; }
            `;
                    document.head.appendChild(style);
                }
            };

            // ================================
            // LOADING ANIMATIONS
            // ================================

            const loadingAnimations = {
                init: function() {
                    this.createLoader();
                    this.hideLoaderWhenReady();
                },

                createLoader: function() {
                    const loader = document.createElement('div');
                    loader.id = 'page-loader';
                    loader.innerHTML = `
                <div class="loader-content">
                    <div class="loader-logo">
                        <div class="pulse-ring"></div>
                        <div class="pulse-ring delay-1"></div>
                        <div class="pulse-ring delay-2"></div>
                        <div class="loader-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                    </div>
                    <h3>SUSatende Municipal</h3>
                    <p>Carregando...</p>
                </div>
            `;

                    document.body.insertBefore(loader, document.body.firstChild);

                    // Add loader CSS
                    const style = document.createElement('style');
                    style.textContent = `
                #page-loader {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: linear-gradient(135deg, #2c5aa0 0%, #17a2b8 100%);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    z-index: 10000;
                    transition: opacity 0.5s ease, visibility 0.5s ease;
                }

                #page-loader.hide {
                    opacity: 0;
                    visibility: hidden;
                }

                .loader-content {
                    text-align: center;
                    color: white;
                }

                .loader-logo {
                    position: relative;
                    width: 80px;
                    height: 80px;
                    margin: 0 auto 1.5rem;
                }

                .pulse-ring {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 80px;
                    height: 80px;
                    border: 2px solid rgba(255, 255, 255, 0.3);
                    border-radius: 50%;
                    animation: pulse-ring 2s ease-out infinite;
                }

                .pulse-ring.delay-1 {
                    animation-delay: 0.5s;
                }

                .pulse-ring.delay-2 {
                    animation-delay: 1s;
                }

                .loader-icon {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    font-size: 2rem;
                    color: white;
                    animation: pulse-icon 1.5s ease-in-out infinite;
                }

                .loader-content h3 {
                    margin: 0 0 0.5rem 0;
                    font-size: 1.5rem;
                    font-weight: 600;
                }

                .loader-content p {
                    margin: 0;
                    opacity: 0.8;
                    animation: fade-text 2s ease-in-out infinite;
                }

                @keyframes pulse-ring {
                    0% {
                        transform: scale(0.8);
                        opacity: 1;
                    }
                    100% {
                        transform: scale(1.5);
                        opacity: 0;
                    }
                }

                @keyframes pulse-icon {
                    0%, 100% {
                        transform: translate(-50%, -50%) scale(1);
                    }
                    50% {
                        transform: translate(-50%, -50%) scale(1.1);
                    }
                }

                @keyframes fade-text {
                    0%, 100% {
                        opacity: 0.8;
                    }
                    50% {
                        opacity: 0.4;
                    }
                }
            `;
                    document.head.appendChild(style);
                },

                hideLoaderWhenReady: function() {
                    const hideLoader = () => {
                        const loader = document.getElementById('page-loader');
                        if (loader) {
                            loader.classList.add('hide');
                            setTimeout(() => {
                                loader.remove();
                            }, 500);
                        }
                    };

                    // Hide loader when page is fully loaded
                    if (document.readyState === 'complete') {
                        setTimeout(hideLoader, 1000);
                    } else {
                        window.addEventListener('load', () => {
                            setTimeout(hideLoader, 1000);
                        });
                    }
                }
            };

            // ================================
            // FORM ENHANCEMENTS (if forms exist)
            // ================================

            const formEnhancements = {
                init: function() {
                    this.enhanceContactForms();
                    this.addFormValidation();
                },

                enhanceContactForms: function() {
                    // Add floating label effect to forms
                    const formGroups = document.querySelectorAll('.form-group');

                    formGroups.forEach(group => {
                        const input = group.querySelector('input, textarea, select');
                        const label = group.querySelector('label');

                        if (input && label) {
                            input.addEventListener('focus', () => {
                                group.classList.add('focused');
                            });

                            input.addEventListener('blur', () => {
                                if (!input.value) {
                                    group.classList.remove('focused');
                                }
                            });

                            // Check if field has value on load
                            if (input.value) {
                                group.classList.add('focused');
                            }
                        }
                    });
                },

                addFormValidation: function() {
                    const forms = document.querySelectorAll('form');

                    forms.forEach(form => {
                        form.addEventListener('submit', (e) => {
                            e.preventDefault();

                            // Basic validation
                            const requiredFields = form.querySelectorAll('[required]');
                            let isValid = true;

                            requiredFields.forEach(field => {
                                if (!field.value.trim()) {
                                    isValid = false;
                                    field.classList.add('error');
                                } else {
                                    field.classList.remove('error');
                                }
                            });

                            if (isValid) {
                                // Show success message
                                this.showFormMessage('Mensagem enviada com sucesso!', 'success');
                                form.reset();
                            } else {
                                this.showFormMessage('Por favor, preencha todos os campos obrigatórios.', 'error');
                            }
                        });
                    });
                },

                showFormMessage: function(message, type) {
                    // Remove existing messages
                    const existingMessages = document.querySelectorAll('.form-message');
                    existingMessages.forEach(msg => msg.remove());

                    // Create new message
                    const messageElement = document.createElement('div');
                    messageElement.className = `form-message ${type}`;
                    messageElement.textContent = message;

                    // Add message styles
                    const style = document.createElement('style');
                    style.textContent = `
                .form-message {
                    padding: 1rem;
                    margin: 1rem 0;
                    border-radius: 0.5rem;
                    font-weight: 500;
                    animation: slideDown 0.3s ease;
                }
                
                .form-message.success {
                    background: #d4edda;
                    color: #155724;
                    border: 1px solid #c3e6cb;
                }
                
                .form-message.error {
                    background: #f8d7da;
                    color: #721c24;
                    border: 1px solid #f5c6cb;
                }
                
                @keyframes slideDown {
                    from {
                        opacity: 0;
                        transform: translateY(-10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                
                .form-group input.error,
                .form-group textarea.error {
                    border-color: #dc3545;
                    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
                }
            `;
                    if (!document.getElementById('form-styles')) {
                        style.id = 'form-styles';
                        document.head.appendChild(style);
                    }

                    // Insert message into form
                    const forms = document.querySelectorAll('form');
                    if (forms.length > 0) {
                        forms[0].insertBefore(messageElement, forms[0].firstChild);
                    }

                    // Auto remove after 5 seconds
                    setTimeout(() => {
                        messageElement.remove();
                    }, 5000);
                }
            };

            // ================================
            // PERFORMANCE OPTIMIZATIONS
            // ================================

            const performanceOptimizations = {
                init: function() {
                    this.lazyLoadImages();
                    this.preloadCriticalResources();
                },

                lazyLoadImages: function() {
                    const images = document.querySelectorAll('img[data-src]');

                    const imageObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const img = entry.target;
                                img.src = img.dataset.src;
                                img.classList.remove('lazy');
                                imageObserver.unobserve(img);
                            }
                        });
                    });

                    images.forEach(img => {
                        img.classList.add('lazy');
                        imageObserver.observe(img);
                    });

                    // Add lazy loading CSS
                    const style = document.createElement('style');
                    style.textContent = `
                .lazy {
                    opacity: 0;
                    transition: opacity 0.3s ease;
                }
                
                .lazy:not([src]) {
                    background: #f8f9fa;
                }
            `;
                    document.head.appendChild(style);
                },

                preloadCriticalResources: function() {
                    // Preload hero image and critical assets
                    const criticalImages = [
                        'images/telemedicina-hero.jpg',
                        'images/logo-susatende.svg'
                    ];

                    criticalImages.forEach(src => {
                        const link = document.createElement('link');
                        link.rel = 'preload';
                        link.as = 'image';
                        link.href = src;
                        document.head.appendChild(link);
                    });
                }
            };

            // ================================
            // ACCESSIBILITY ENHANCEMENTS
            // ================================

            const accessibility = {
                init: function() {
                    this.addSkipLinks();
                    this.enhanceKeyboardNavigation();
                    this.addAriaLabels();
                },

                addSkipLinks: function() {
                    const skipLink = document.createElement('a');
                    skipLink.href = '#main-content';
                    skipLink.className = 'skip-link';
                    skipLink.textContent = 'Pular para o conteúdo principal';

                    document.body.insertBefore(skipLink, document.body.firstChild);

                    // Add skip link CSS
                    const style = document.createElement('style');
                    style.textContent = `
                .skip-link {
                    position: absolute;
                    top: -40px;
                    left: 6px;
                    background: #2c5aa0;
                    color: white;
                    padding: 8px 12px;
                    border-radius: 0 0 4px 4px;
                    text-decoration: none;
                    font-weight: 500;
                    z-index: 10001;
                    transition: top 0.3s ease;
                }
                
                .skip-link:focus {
                    top: 0;
                }
            `;
                    document.head.appendChild(style);
                },

                enhanceKeyboardNavigation: function() {
                    // Add visible focus indicators
                    const style = document.createElement('style');
                    style.textContent = `
                .navbar-nav a:focus,
                .btn:focus,
                .footer-links a:focus {
                    outline: 2px solid #17a2b8;
                    outline-offset: 2px;
                    border-radius: 4px;
                }
            `;
                    document.head.appendChild(style);
                },

                addAriaLabels: function() {
                    // Add missing ARIA labels
                    const navLinks = document.querySelectorAll('.navbar-nav a');
                    navLinks.forEach(link => {
                        if (!link.getAttribute('aria-label')) {
                            const text = link.textContent.trim();
                            link.setAttribute('aria-label', `Navegar para ${text}`);
                        }
                    });

                    // Add main content ID for skip links
                    const hero = document.querySelector('.hero');
                    if (hero && !document.getElementById('main-content')) {
                        hero.id = 'main-content';
                    }
                }
            };

            // ================================
            // INITIALIZE ALL MODULES
            // ================================

            function init() {
                // Wait for DOM to be ready
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initModules);
                } else {
                    initModules();
                }
            }

            function initModules() {
                try {
                    loadingAnimations.init();
                    mobileNavigation.init();
                    smoothScrolling.init();
                    headerEffects.init();
                    scrollAnimations.init();
                    formEnhancements.init();
                    performanceOptimizations.init();
                    accessibility.init();

                    console.log('SUSatende Municipal: All modules initialized successfully');
                } catch (error) {
                    console.error('SUSatende Municipal: Error initializing modules', error);
                }
            }

            // Start initialization
            init();

            // ================================
            // GLOBAL UTILITIES (if needed by other scripts)
            // ================================

            window.SUSatende = {
                utils: utils,
                scrollToElement: utils.scrollToElement
            };

        })();
    </script>
</body>

</html><?php /**PATH C:\projetos\susatende\resources\views/home.blade.php ENDPATH**/ ?>