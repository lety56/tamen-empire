<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAMEN EMPIRE - Votre Passerelle vers le Monde</title>
    <meta name="description" content="TAMEN EMPIRE - Expert en voyages internationaux, visas business, études et travail. Destinations: Chine, Canada, Luxembourg. Service professionnel et personnalisé.">
    <meta name="keywords" content="visa, voyage, Chine, Canada, Luxembourg, études, business, achat Chine">
    <meta name="author" content="TAMEN EMPIRE">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://tamenempire.com/">
    <meta property="og:title" content="TAMEN EMPIRE - Votre Passerelle vers le Monde">
    <meta property="og:description" content="Expert en voyages internationaux, visas business, études et travail. Destinations: Chine, Canada, Luxembourg.">
    <meta property="og:image" content="https://tamenempire.com/images/og-image.jpg">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://tamenempire.com/">
    <meta property="twitter:title" content="TAMEN EMPIRE - Votre Passerelle vers le Monde">
    <meta property="twitter:description" content="Expert en voyages internationaux, visas business, études et travail. Destinations: Chine, Canada, Luxembourg.">
    <meta property="twitter:image" content="https://tamenempire.com/images/twitter-image.jpg">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0066CC;
            --dark-blue: #003366;
            --accent-gold: #FFD700;
            --black: #000000;
            --white: #FFFFFF;
            --light-gray: #f8f9fa;
            --whatsapp-green: #25D366;
            --success-green: #34a853;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--black);
            background-color: var(--white);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--dark-blue);
        }

        /* WhatsApp Fixed Button */
        .whatsapp-float {
            position: fixed;
            width: 70px;
            height: 70px;
            bottom: 30px;
            right: 30px;
            background-color: var(--whatsapp-green);
            color: white;
            border-radius: 50%;
            text-align: center;
            font-size: 35px;
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            animation: pulse 2s infinite;
        }

        .whatsapp-float:hover {
            background-color: #128C7E;
            transform: scale(1.1);
            box-shadow: 0 12px 30px rgba(37, 211, 102, 0.6);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
            }
        }

        /* Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-bottom: 3px solid var(--primary-blue);
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 10px 0;
            background-color: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-blue) !important;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        .navbar-brand i {
            color: var(--primary-blue);
            margin-right: 10px;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .nav-link {
            color: var(--black) !important;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding: 8px 16px !important;
            margin: 0 5px;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 50%;
            background-color: var(--primary-blue);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover:after, .nav-link.active:after {
            width: 80%;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-blue) !important;
        }

        /* Hero Section - Style Club Travalia Professionnel */
        .hero-section {
            position: relative;
            padding: 100px 0 80px;
            background: #f8f9fa;
            overflow: hidden;
             background-color: var(--white);
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #ffffff 0%, #f0f4ff 100%);
        }

        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(26, 115, 232, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(52, 168, 83, 0.05) 0%, transparent 50%);
        }

        .hero-row {
            min-height: 85vh;
            padding: 60px 0;
        }

        .hero-content {
            position: relative;
            z-index: 10;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--success-green) 100%);
            color: white;
            padding: 10px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(26, 115, 232, 0.3);
        }

        .hero-badge i {
            font-size: 16px;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            color: #1a1a1a;
            line-height: 1.15;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .hero-title .highlight {
            color: var(--primary-blue);
            position: relative;
            display: inline-block;
        }

        .hero-title .highlight::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            right: 0;
            height: 12px;
            background: rgba(0, 102, 204, 0.15);
            z-index: -1;
        }

        .hero-lead {
            font-size: 1.5rem;
            color: var(--success-green);
            font-weight: 600;
            margin-bottom: 25px;
            font-style: italic;
        }

        .hero-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #5f6368;
            margin-bottom: 35px;
        }

        .hero-highlights {
            display: grid;
            gap: 20px;
            margin-bottom: 35px;
        }

        .highlight-item {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 18px 22px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .highlight-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 20px rgba(0, 102, 204, 0.15);
        }

        .highlight-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #e8f0fe 0%, #d2e3fc 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .highlight-icon i {
            font-size: 22px;
            color: var(--primary-blue);
        }

        .highlight-text strong {
            display: block;
            color: #1a1a1a;
            font-size: 1rem;
            margin-bottom: 3px;
        }

        .highlight-text span {
            color: #5f6368;
            font-size: 0.9rem;
        }

        .hero-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .btn-main {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: white;
            padding: 16px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.05rem;
            text-decoration: none;
            box-shadow: 0 8px 24px rgba(0, 102, 204, 0.35);
            transition: all 0.3s ease;
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0, 102, 204, 0.45);
            color: white;
        }

        .btn-main i {
            font-size: 18px;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: var(--primary-blue);
            padding: 16px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.05rem;
            text-decoration: none;
            border: 2px solid #e8f0fe;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #f8fbff;
            border-color: var(--primary-blue);
            transform: translateY(-3px);
            color: var(--dark-blue);
        }

        .hero-trust {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #5f6368;
            font-size: 0.95rem;
        }

        .trust-item i {
            color: var(--success-green);
            font-size: 18px;
        }

        .hero-visual {
            position: relative;
            padding: 20px;
        }

        .hero-image-main {
            position: relative;
            z-index: 2;
        }

        .main-image {
            width: 100%;
            height: auto;
            border-radius: 25px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
            display: block;
        }

        .floating-card {
            position: absolute;
            background: white;
            padding: 18px 20px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: float 4s ease-in-out infinite;
            z-index: 3;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .card-top {
            top: 10%;
            left: -40px;
            animation-delay: 0s;
        }

        .card-bottom {
            bottom: 15%;
            left: -50px;
            animation-delay: 1.5s;
        }

        .card-right {
            top: 25%;
            right: -40px;
            animation-delay: 3s;
        }

        .card-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #e8f0fe 0%, #d2e3fc 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .card-icon.success {
            background: linear-gradient(135deg, #e6f4ea 0%, #ceead6 100%);
        }

        .card-icon i {
            font-size: 20px;
            color: var(--primary-blue);
        }

        .card-icon.success i {
            color: var(--success-green);
        }

        .card-content strong {
            display: block;
            color: #1a1a1a;
            font-size: 0.95rem;
            margin-bottom: 2px;
        }

        .card-content p {
            margin: 0;
            color: #5f6368;
            font-size: 0.8rem;
        }

        .card-badge {
            width: 28px;
            height: 28px;
            background: var(--success-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
        }

        .card-badge i {
            color: white;
            font-size: 14px;
        }

        .card-number {
            text-align: center;
            margin-left: 10px;
            padding-left: 12px;
            border-left: 2px solid #e8f0fe;
        }

        .card-number span {
            display: block;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-blue);
            line-height: 1;
        }

        .card-number small {
            font-size: 0.75rem;
            color: #5f6368;
        }

        .deco-circle {
            position: absolute;
            border-radius: 50%;
            z-index: 1;
        }

        .circle-1 {
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, rgba(0, 102, 204, 0.08) 0%, transparent 100%);
            top: -50px;
            right: 50px;
        }

        .circle-2 {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, rgba(52, 168, 83, 0.08) 0%, transparent 100%);
            bottom: 50px;
            left: -30px;
        }

        /* Services */
        .section-title {
            font-size: 2.8rem;
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-gold));
            border-radius: 2px;
        }

        .service-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            text-align: center;
            transition: all 0.4s ease;
            height: 100%;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(0,102,204,0.05), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
        }

        .service-card:hover::before {
            left: 100%;
        }

        .service-card:hover {
            transform: translateY(-15px);
            border-color: var(--primary-blue);
            box-shadow: 0 15px 50px rgba(0,102,204,0.2);
        }

        .service-card i {
            font-size: 3.5rem;
            color: var(--primary-blue);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .service-card:hover i {
            transform: scale(1.2);
            color: var(--accent-gold);
        }

        .service-card h4 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: var(--dark-blue);
        }

        /* Order Form */
        .order-form {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.1);
            border: 3px solid var(--primary-blue);
        }

        .order-form h2 {
            color: var(--dark-blue);
            margin-bottom: 30px;
            font-size: 2.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(0,102,204,0.25);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border: none;
            padding: 15px 50px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,102,204,0.3);
            width: 100%;
            margin-top: 20px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,102,204,0.5);
        }

        /* Announcement */
        .announcement {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            padding: 60px 40px;
            border-radius: 25px;
            margin: 50px 0;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }

        .announcement::before {
            content: '✨';
            position: absolute;
            font-size: 150px;
            opacity: 0.1;
            top: -30px;
            right: -20px;
            animation: float 3s ease-in-out infinite;
        }

        .announcement h2 {
            color: white;
            font-size: 2.8rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        /* Carousel */
        .carousel-item img {
            height: 550px;
            object-fit: cover;
            border-radius: 20px;
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.7);
            border-radius: 15px;
            padding: 20px 30px;
            bottom: 40px;
        }

        .carousel-caption h5 {
            color: white;
            font-size: 1.8rem;
        }

        /* Contact */
        .contact-info {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            padding: 50px;
            border-radius: 25px;
            margin: 50px 0;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            border: 2px solid var(--primary-blue);
        }

        .contact-info i {
            color: var(--primary-blue);
            font-size: 1.8rem;
            margin-right: 15px;
        }

        .social-links a {
            display: inline-block;
            width: 50px;
            height: 50px;
            background: var(--primary-blue);
            color: white;
            text-align: center;
            line-height: 50px;
            border-radius: 50%;
            margin: 0 10px;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .social-links a:hover {
            background: var(--accent-gold);
            color: var(--dark-blue);
            transform: translateY(-8px) rotate(360deg);
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--dark-blue), #001a33);
            color: white;
            padding: 80px 0 30px;
        }

        .footer h5 {
            color: white;
            margin-bottom: 20px;
        }

        .footer a {
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: var(--accent-gold);
            padding-left: 5px;
        }

        /* Testimonials */
        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            margin: 20px 0;
            border-left: 5px solid var(--primary-blue);
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
        }

        .testimonial-author {
            font-weight: 600;
            color: var(--dark-blue);
        }

        /* Stats */
        .stats-section {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            padding: 80px 0;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-blue);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 999;
        }

        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: var(--dark-blue);
            transform: translateY(-5px);
        }

        /* Loading animation */
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loader.hidden {
            opacity: 0;
            pointer-events: none;
        }

        .loader-spinner {
            width: 80px;
            height: 80px;
            border: 8px solid #f3f3f3;
            border-top: 8px solid var(--primary-blue);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Visa Section */
        .visa-section {
            padding: 80px 0;
            background-color: var(--light-gray);
        }

        .visa-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .visa-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.15);
        }

        .visa-photo-container {
            height: 250px;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 3px solid var(--primary-blue);
        }

        .visa-photo-placeholder {
            text-align: center;
            color: var(--dark-blue);
        }

        .visa-photo-placeholder i {
            font-size: 4rem;
            margin-bottom: 15px;
            color: var(--primary-blue);
        }

        .visa-info {
            padding: 25px;
        }

        /* Flyer Section */
        .flyer-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #e6f0ff 0%, #f0f7ff 100%);
        }

        .flyer-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .flyer-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .flyer-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            padding: 25px;
            text-align: center;
        }

        .flyer-body {
            padding: 30px;
        }

        .destination-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .destination-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .destination-flag {
            font-size: 2rem;
            margin-right: 15px;
        }

        .destination-info h5 {
            margin-bottom: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            .carousel-item img {
                height: 300px;
            }
            .order-form {
                padding: 30px 20px;
            }
            .whatsapp-float {
                width: 60px;
                height: 60px;
                font-size: 28px;
                bottom: 20px;
                right: 20px;
            }
            .back-to-top {
                bottom: 90px;
                right: 20px;
            }
            
            /* Responsive Hero */
            .hero-section {
                padding: 80px 0 60px;
            }
            
            .hero-row {
                min-height: auto;
            }
            
            .hero-title {
                font-size: 2.8rem;
            }
            
            .hero-content {
                text-align: center;
                margin-bottom: 50px;
            }
            
            .hero-actions {
                justify-content: center;
            }
            
            .hero-trust {
                justify-content: center;
            }
            
            .floating-card {
                position: static;
                margin: 15px auto;
                max-width: 350px;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.9rem;
            }
            
            .hero-badge {
                font-size: 12px;
                padding: 8px 18px;
            }
        }
    </style>
</head>
<body>

    <!-- Loading Animation -->
    <div class="loader" id="loader">
        <div class="loader-spinner"></div>
    </div>

    <!-- WhatsApp Fixed Button -->
    <a href="https://wa.me/237694991990" target="_blank" class="whatsapp-float" title="Contactez-nous sur WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Back to Top Button -->
    <div class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top" id="navbar">
    <div class="container">
        <!-- Logo TAMEN EMPIRE -->
      <a class="navbar-brand" href="#">
    <img src="{{ asset('assets/img/g0.jpeg') }}" alt="TAMEN EMPIRE Logo" width="120" height="50" class="d-inline-block align-text-top me-3">
    TAMEN EMPIRE
</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#home">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#visa">Visa</a></li>
                <li class="nav-item"><a class="nav-link" href="#flyer">Destinations</a></li>
                <li class="nav-item"><a class="nav-link" href="#order">Commander</a></li>
                <li class="nav-item"><a class="nav-link" href="#stats">Chiffres</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Témoignages</a></li>
                <li class="nav-item"><a class="nav-link" href="#carousel">Photos</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

   <!-- Hero Section -->
<section id="home" class="hero-section">
    <div class="hero-background">
        <div class="hero-pattern"></div>
    </div>
    
    <div class="container">
        <div class="row align-items-center hero-row">
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    <span>Votre partenaire de confiance</span>
                </div>
                
                <h1 class="hero-title">
                    Voyagez avec <span class="highlight">Tamen Empire</span>
                </h1>
                
                <p class="hero-lead">
                    Oser aller plus loin, ensemble
                </p>
                
                <p class="hero-description">
                    Expert en voyages internationaux, <strong>Tamen Empire</strong> vous accompagne vers vos destinations privilégiées : 
                    <strong>Chine</strong>, <strong>Canada</strong> et <strong>Luxembourg</strong>. De la préparation à l'arrivée, 
                    nous garantissons un service complet et personnalisé.
                </p>
                
                <div class="hero-highlights">
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="highlight-text">
                            <strong>Voyages d'affaires</strong>
                            <span>Solutions professionnelles</span>
                        </div>
                    </div>
                    
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="highlight-text">
                            <strong>Séjours d'études</strong>
                            <span>Accompagnement étudiant</span>
                        </div>
                    </div>
                    
                    <div class="highlight-item">
                        <div class="highlight-icon">
                            <i class="fas fa-umbrella-beach"></i>
                        </div>
                        <div class="highlight-text">
                            <strong>Voyages loisirs</strong>
                            <span>Séjours sur mesure</span>
                        </div>
                    </div>
                </div>
                
                <div class="hero-actions">
                    <a href="#contact" class="btn-main">
                        <i class="fas fa-phone-alt"></i>
                        <span>Appelez-nous : 694 991 990</span>
                    </a>
                    <a href="#services" class="btn-secondary">
                        <span>Découvrir nos services</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                
                <div class="hero-trust">
                    <div class="trust-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Service fiable et rapide</span>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>100% sécurisé</span>
                    </div>
                </div>
            </div>
            
            <!-- === COLONNE DROITE : VISUEL + PHOTO HÔTESSE === -->
            <div class="col-lg-6">
                <div class="hero-visual">
                    <div class="hero-image-main">
                        <img src="https://via.placeholder.com/550x650/1a73e8/FFFFFF?text=TAMEN+EMPIRE" 
                             alt="Services Tamen Empire" 
                             class="main-image">
                        
                        <!-- Carte flottante 1 -->
                        <div class="floating-card card-top">
                            <div class="card-icon">
                                <i class="fas fa-passport"></i>
                            </div>
                            <div class="card-content">
                                <strong>Visa & Documents</strong>
                                <p>Traitement rapide</p>
                            </div>
                            <div class="card-badge">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                        
                        <!-- Carte flottante 2 -->
                        <div class="floating-card card-bottom">
                            <div class="card-icon">
                                <i class="fas fa-plane-departure"></i>
                            </div>
                            <div class="card-content">
                                <strong>Réservation facile</strong>
                                <p>En quelques clics</p>
                            </div>
                            <div class="card-number">
                                <span>+100</span>
                                <small>Clients</small>
                            </div>
                        </div>
                        
                        <!-- Carte flottante 3 -->
                        <div class="floating-card card-right">
                            <div class="card-icon success">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="card-content">
                                <strong>Excellence</strong>
                                <p>Service 5 étoiles</p>
                            </div>
                        </div>
                    </div>

                    <!-- === NOUVELLE PARTIE RÉSERVÉE : PHOTO HÔTESSE DE L'AIR === -->
                    <div class="hostess-photo-container">
                        <div class="hostess-photo-frame">
                         <img src="{{ asset('assets/img/g11.jpg') }}" alt="TAMEN EMPIRE">
                               
                            {{-- <div class="hostess-badge">
                                <i class="fas fa-plane"></i>
                                {{-- <span>Votre hôtesse dédiée</span> --}}
                            </div>  
                        </div>
                        {{-- <div class="hostess-quote">
                            <p><em>"À vos côtés, à chaque étape du voyage."</em></p>
                            <strong>— Marie, Hôtesse Tamen Empire</strong>
                        </div> --}}
                    </div>
                    <!-- Fin de la partie hôtesse -->

                    <!-- Éléments décoratifs -->
                    <div class="deco-circle circle-1"></div>
                    <div class="deco-circle circle-2"></div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <h2 class="section-title text-center">Nos Services ✈️</h2>
            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <div class="service-card">
                        <i class="fas fa-passport"></i>
                        <h4>Visa Business</h4>
                        <p>Chine, Luxembourg, Canada</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card">
                        <i class="fas fa-graduation-cap"></i>
                        <h4>Visa Études</h4>
                        <p>Accompagnement complet pour vos études à l'étranger</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-card">
                        <i class="fas fa-briefcase"></i>
                        <h4>Visa Travail</h4>
                        <p>Contrat de travail & formalités administratives</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="service-card">
                        <i class="fas fa-plane-departure"></i>
                        <h4>Voyages & Accompagnement</h4>
                        <p>Projets internationaux et voyages d'affaires</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="service-card">
                        <i class="fas fa-shopping-bag"></i>
                        <h4>Achat en Chine</h4>
                        <p>Perruques, chaussures, sacs, vêtements à prix d'usine</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- Visa Section -->
<section id="visa" class="visa-section py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Services Visa 📋</h2>
        <div class="row g-4 mt-4 justify-content-center">

            <!-- Visa Business -->
            <div class="col-md-4 col-sm-6">
                <div class="visa-card shadow-lg rounded-4 overflow-hidden h-100 d-flex flex-column">
                    <div class="visa-photo-container position-relative">
                        <img src="{{ asset('assets/img/g1.jpeg') }}" 
                             alt="Visa Business" 
                             class="visa-photo img-fluid w-100 h-100 object-fit-cover"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="visa-photo-placeholder d-none justify-content-center align-items-center flex-column bg-secondary text-white">
                            <i class="fas fa-camera fa-3x mb-3"></i>
                            <p class="mb-0">Espace pour photo visa</p>
                        </div>
                    </div>
                    <div class="visa-info p-4 flex-grow-1 bg-white">
                        <h4 class="text-primary fw-bold">Visa Business</h4>
                        <p class="text-muted">Pour vos voyages d'affaires en Chine, Canada et Luxembourg</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Assistance complète</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Documents préparés</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Accompagnement personnalisé</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Visa Études -->
            <div class="col-md-4 col-sm-6">
                <div class="visa-card shadow-lg rounded-4 overflow-hidden h-100 d-flex flex-column">
                    <div class="visa-photo-container position-relative">
                        <img src="{{ asset('assets/img/g4.jpeg') }}" 
                             alt="Visa Études" 
                             class="visa-photo img-fluid w-100 h-100 object-fit-cover"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="visa-photo-placeholder d-none justify-content-center align-items-center flex-column bg-secondary text-white">
                            <i class="fas fa-camera fa-3x mb-3"></i>
                            <p class="mb-0">Espace pour photo visa</p>
                        </div>
                    </div>
                    <div class="visa-info p-4 flex-grow-1 bg-white">
                        <h4 class="text-primary fw-bold">Visa Études</h4>
                        <p class="text-muted">Pour poursuivre vos études à l'étranger</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Inscription universitaire</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Hébergement</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Suivi académique</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Visa Travail -->
            <div class="col-md-4 col-sm-6">
                <div class="visa-card shadow-lg rounded-4 overflow-hidden h-100 d-flex flex-column">
                    <div class="visa-photo-container position-relative">
                        <img src="{{ asset('assets/img/g3.jpeg') }}" 
                             alt="Visa Travail" 
                             class="visa-photo img-fluid w-100 h-100 object-fit-cover"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="visa-photo-placeholder d-none justify-content-center align-items-center flex-column bg-secondary text-white">
                            <i class="fas fa-camera fa-3x mb-3"></i>
                            <p class="mb-0">Espace pour photo visa</p>
                        </div>
                    </div>
                    <div class="visa-info p-4 flex-grow-1 bg-white">
                        <h4 class="text-primary fw-bold">Visa Travail</h4>
                        <p class="text-muted">Pour travailler légalement à l'étranger</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Contrats de travail</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Formalités administratives</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Intégration professionnelle</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- Flyer Section -->
    <section id="flyer" class="flyer-section">
        <div class="container">
            <h2 class="section-title text-center">Destinations de Voyage ✈️</h2>
            <div class="row justify-content-center mt-5">
                <div class="col-lg-8">
                    <div class="flyer-card">
                        <div class="flyer-header">
                            <h3 class="mb-0">TAMEN EMPIRE VOYAGES</h3>
                            <p class="mb-0">Vente de billets d'avion et organisation de voyages</p>
                        </div>
                        <div class="flyer-body">
                            <h4 class="text-center mb-4">Nos Destinations Phares</h4>
                            
                            <div class="destination-item">
                                <div class="destination-flag">🇨🇳</div>
                                <div class="destination-info">
                                    <h5>Chine</h5>
                                    <p>Découvrez la richesse culturelle et économique de la Chine. Voyages d'affaires, études ou tourisme.</p>
                                </div>
                            </div>
                            
                            <div class="destination-item">
                                <div class="destination-flag">🇨🇦</div>
                                <div class="destination-info">
                                    <h5>Canada</h5>
                                    <p>Explorez les opportunités infinies du Canada. Études, travail et immigration.</p>
                                </div>
                            </div>
                            
                            <div class="destination-item">
                                <div class="destination-flag">🇱🇺</div>
                                <div class="destination-info">
                                    <h5>Luxembourg</h5>
                                    <p>Destination européenne d'excellence pour les affaires et la qualité de vie.</p>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <p class="mb-0"><strong>PROFESSIONNEL</strong> - Votre satisfaction est notre priorité</p>
                                <p class="mb-0">Contact WhatsApp: <strong>694 991 990</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Order Form Section -->
    <section id="order" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="order-form">
                        <h2 class="text-center">📋 Formulaire de Commande</h2>
                        <p class="text-center mb-4">Remplissez ce formulaire pour passer votre commande ou demander un service</p>
                        <form id="orderForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom Complet *</label>
                                    <input type="text" class="form-control" required placeholder="Votre nom">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Téléphone *</label>
                                    <input type="tel" class="form-control" required placeholder="694 991 990">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" placeholder="votre@email.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Type de Service *</label>
                                <select class="form-select" required>
                                    <option value="">Sélectionnez un service</option>
                                    <option value="visa-business">Visa Business (Chine, Luxembourg, Canada)</option>
                                    <option value="visa-etudes">Visa Études</option>
                                    <option value="visa-travail">Visa Travail</option>
                                    <option value="voyage">Voyage & Accompagnement</option>
                                    <option value="achat-chine">Achat en Chine (Marchandises)</option>
                                    <option value="autre">Autre demande</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pays de Destination</label>
                                <select class="form-select">
                                    <option value="">Sélectionnez un pays</option>
                                    <option value="chine">Chine 🇨🇳</option>
                                    <option value="luxembourg">Luxembourg 🇱🇺</option>
                                    <option value="canada">Canada 🇨🇦</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Détails de votre demande *</label>
                                <textarea class="form-control" rows="5" required placeholder="Décrivez votre projet, vos besoins, les articles souhaités, etc."></textarea>
                            </div>
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-paper-plane me-2"></i> Envoyer ma Demande
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="stats-section py-5">
        <div class="container">
            <h2 class="text-center mb-5 text-white">Nos Chiffres Clés 📊</h2>
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-number">20+</div>
                    <div class="stat-label">Clients Satisfaits</div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">3+</div>
                    <div class="stat-label">Pays Desservis</div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Taux de Réussite Visa</div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">5+</div>
                    <div class="stat-label">Années d'Expérience</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title text-center">Témoignages 💬</h2>
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "TAMEN EMPIRE m'a aidé à obtenir mon visa pour le Canada en un temps record. Un service professionnel et efficace !"
                        </div>
                        {{-- <div class="testimonial-author">- Jean K.</div> --}}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "J'ai commandé des perruques via leur service d'achat en Chine. La qualité est exceptionnelle et les prix imbattables !"
                        </div>
                        {{-- <div class="testimonial-author">- Marie L.</div> --}}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "Grâce à TAMEN EMPIRE, j'ai pu réaliser mon rêve d'étudier en Chine. Un accompagnement personnalisé du début à la fin."
                        </div>
                        {{-- <div class="testimonial-author">- Paul D.</div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Grande Annonce -->
    <section id="announcement" class="py-5">
        <div class="container">
            <div class="announcement">
                <h2>✨ TAMEN EMPIRE – Votre passerelle vers le monde ! ✨</h2>
                <p class="lead">
                    Vous rêvez d'un <strong>visa Business, visa Études ou visa Contrat de travail</strong> ?<br>
                    Que ce soit pour la <strong>Chine, le Luxembourg ou le Canada</strong>, <span style="color: var(--accent-gold);">TAMEN EMPIRE</span> vous accompagne à chaque étape jusqu'à la réussite.
                </p>
                <p class="mb-0" style="font-size: 1.2rem;">
                    <strong>Votre satisfaction est notre priorité !</strong>
                </p>
            </div>
        </div>
    </section>

  <!-- Carousel Photos -->
<section id="carousel" class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center">Nos Moments Forts 📸</h2>
       <div id="travelCarousel" class="carousel slide mt-5" data-bs-ride="carousel" data-bs-interval="3000">
            
            <!-- Indicateurs -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="3"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="4"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="5"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="6"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="7"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="8"></button>
                <button type="button" data-bs-target="#travelCarousel" data-bs-slide-to="9"></button>
            </div>
            
            <!-- Slides -->
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <img src="{{ asset('assets/img/g1.jpeg') }}" class="d-block w-100" alt="TAMEN EMPIRE">
                    {{-- <div class="carousel-caption">
                        <h5>TAMEN EMPIRE Voyages</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g2.jpeg') }}" class="d-block w-100" alt="TAMEN EMPIRE">
                    {{-- <div class="carousel-caption">
                        <h5>TAMEN EMPIRE Voyages</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g3.jpeg') }}" class="d-block w-100" alt="Destinations">
                    {{-- <div class="carousel-caption">
                        <h5>Découvrez nos destinations</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 4 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g4.jpeg') }}" class="d-block w-100" alt="Services">
                    {{-- <div class="carousel-caption">
                        <h5>Services premium</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 5 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g5.jpeg') }}" class="d-block w-100" alt="Équipe">
                    {{-- <div class="carousel-caption">
                        <h5>L'Équipe TAMEN EMPIRE</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 6 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g5.jpeg') }}" class="d-block w-100" alt="Voyage">
                    {{-- <div class="carousel-caption">
                        <h5>Aventures inoubliables</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 7 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g4.jpeg') }}" class="d-block w-100" alt="Expériences">
                    {{-- <div class="carousel-caption">
                        <h5>Expériences uniques</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 8 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g3.jpeg') }}" class="d-block w-100" alt="Découvertes">
                    {{-- <div class="carousel-caption">
                        <h5>Nouvelles découvertes</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 9 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g2.jpeg') }}" class="d-block w-100" alt="Souvenirs">
                    {{-- <div class="carousel-caption">
                        <h5>Souvenirs mémorables</h5>
                    </div> --}}
                </div>
                
                <!-- Slide 10 -->
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/g1.jpeg') }}" class="d-block w-100" alt="Moments">
                    {{-- <div class="carousel-caption">
                        <h5>Moments précieux</h5>
                    </div> --}}
                </div>
            </div>
            
            <!-- Contrôles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#travelCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#travelCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </div>
</section>

    <!-- Contact -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="contact-info">
                <h2 class="text-center mb-5">Contactez-nous Dès Maintenant ! 📞</h2>
                <div class="row text-center mb-4">
                    <div class="col-md-4 mb-3">
                        <p><i class="fas fa-phone"></i> <strong style="font-size: 1.3rem;">694 991 990</strong></p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <p><i class="fas fa-envelope"></i> empiretamen12@gmail.com</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <p><i class="fas fa-map-marker-alt"></i> Douala-akwa nord, Cameroun 🇨🇲</p>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <p class="lead mb-4">
                        <strong>Suivez-nous sur nos réseaux sociaux :</strong>
                    </p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/MadameTamenEmpire" target="_blank" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://wa.me/qr/BGDK25YRUPQRF1" target="_blank" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://www.tiktok.com/@tamen.empire237?_r=1&_t=ZM-91HWaSS7MSG" target="_blank" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="https://www.instagram.com/tamen.empire237?igsh=eXVnbHIzbWFsMjM5" target="_blank" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                    <p class="mt-4" style="font-size: 1.1rem;">
                        Recherchez : <strong style="color: var(--primary-blue);">TAMEN EMPIRE</strong>
                    </p>
                    <p class="mt-2">
                        <strong>PROFESSIONNEL</strong> - Votre satisfaction est notre priorité
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-globe me-2"></i> TAMEN EMPIRE</h5>
                    <p>Votre passerelle vers le monde. Spécialistes en voyages, visas et achats internationaux.</p>
                    <p><strong>PROFESSIONNEL</strong></p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Liens Rapides</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home">Accueil</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#visa">Visa</a></li>
                        <li><a href="#flyer">Destinations</a></li>
                        <li><a href="#order">Commander</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Nos Réseaux Sociaux</h5>
                    <ul class="list-unstyled">
                        <li><a href="https://www.facebook.com/MadameTamenEmpire" target="_blank"><i class="fab fa-facebook me-2"></i> Facebook</a></li>
                        <li><a href="https://wa.me/qr/BGDK25YRUPQRF1" target="_blank"><i class="fab fa-whatsapp me-2"></i> WhatsApp</a></li>
                        <li><a href="https://www.tiktok.com/@tamen.empire237?_r=1&_t=ZM-91HWaSS7MSG" target="_blank"><i class="fab fa-tiktok me-2"></i> TikTok</a></li>
                        <li><a href="https://www.instagram.com/tamen.empire237?igsh=eXVnbHIzbWFsMjM5" target="_blank"><i class="fab fa-instagram me-2"></i> Instagram</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            <div class="text-center">
                <p>&copy; 2023 TAMEN EMPIRE. Tous droits réservés. | <strong>PROFESSIONNEL</strong></p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Loading animation
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader');
            setTimeout(function() {
                loader.classList.add('hidden');
            }, 1000);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Back to top button
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopButton.classList.add('active');
            } else {
                backToTopButton.classList.remove('active');
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Form submission
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci pour votre demande ! Nous vous contacterons très rapidement.');
            this.reset();
        });

        // Active nav link on scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (scrollY >= (sectionTop - 100)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>