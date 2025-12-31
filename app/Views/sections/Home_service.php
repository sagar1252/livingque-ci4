<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Interior Design Services</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Reset only for this section */
        .home-service,
        .home-service * { margin: 0; padding: 0; box-sizing: border-box; }

        .home-service { 
            font-family: 'Inter', sans-serif; 
            color: #333; 
            line-height: 1.6; 
            display: flex;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
            background: #fefefe;
        }
        /* Particle Background */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0;
            opacity: 0.5;
        }

        /* Decorative background elements */
        .home-service::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(212, 175, 55, 0.05) 0%, transparent 50%);
            z-index: -1;
            animation: gradientMove 20s ease infinite alternate;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 0%; }
            100% { background-position: 100% 100%; }
        }

        /* Left Hero Section with enhanced design */
        .home-service__hero {
            flex: 1;
            background-image: url('https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&w=1600');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: flex-end;
            padding: 60px;
            overflow: hidden;
        }
        

        /* Parallax effect for hero background */
        .home-service__hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 120%;
            background-image: url('https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg?auto=compress&cs=tinysrgb&w=1600');
            background-size: cover;
            background-position: center;
            will-change: transform;
            z-index: -2;
        }

        /* Animated gradient overlay */
        .home-service__hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 100%);
            animation: gradientShift 8s ease-in-out infinite alternate;
            z-index: -1;
        }

        @keyframes gradientShift {
            0% { background: linear-gradient(45deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 100%); }
            100% { background: linear-gradient(225deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 100%); }
        }

        /* Floating decorative elements - Enhanced with more elements */
        .home-service__hero-decor {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            z-index: 1;
        }

        .home-service__decor-1 {
            width: 120px;
            height: 120px;
            background: #D4AF37;
            top: 10%;
            right: 15%;
            animation: float 6s ease-in-out infinite, glow 3s ease-in-out infinite alternate;
        }

        .home-service__decor-2 {
            width: 80px;
            height: 80px;
            background: #fff;
            bottom: 20%;
            left: 10%;
            animation: float 8s ease-in-out infinite reverse, pulse 4s infinite;
        }

        .home-service__decor-3 {
            width: 60px;
            height: 60px;
            background: #D4AF37;
            top: 40%;
            right: 5%;
            animation: float 10s ease-in-out infinite, spin 20s linear infinite;
        }

        .home-service__decor-4 {
            width: 40px;
            height: 40px;
            background: #fff;
            bottom: 10%;
            right: 20%;
            animation: float 7s ease-in-out infinite reverse, pulse 3s infinite alternate;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
        }

        @keyframes glow {
            0% { box-shadow: 0 0 5px rgba(212, 175, 55, 0.3); }
            100% { box-shadow: 0 0 20px rgba(212, 175, 55, 0.6); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.1; }
            50% { transform: scale(1.2); opacity: 0.2; }
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ENHANCED LEFT SIDE TEXT ANIMATIONS */
        .home-service__hero-content {
            position: relative;
            z-index: 2;
            color: #fff;
            max-width: 600px;
            opacity: 0;
            animation: contentEntrance 1.5s cubic-bezier(0.215, 0.610, 0.355, 1) 0.5s forwards;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        @keyframes contentEntrance {
            0% {
                opacity: 0;
                transform: translateY(50px) rotateX(-20deg);
            }
            100% {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        /* Animated background for text container */
        .home-service__hero-content::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: -20px;
            bottom: -20px;
            background: linear-gradient(45deg, 
                rgba(255, 255, 255, 0.05) 0%, 
                rgba(255, 255, 255, 0.1) 25%, 
                rgba(255, 255, 255, 0.05) 50%, 
                rgba(255, 255, 255, 0.1) 75%, 
                rgba(255, 255, 255, 0.05) 100%);
            border-radius: 20px;
            z-index: -1;
            opacity: 0;
            animation: backgroundFadeIn 1s ease-out 1s forwards, 
                       backgroundShimmer 8s linear infinite;
            background-size: 200% 200%;
        }

        @keyframes backgroundFadeIn {
            to { opacity: 1; }
        }

        @keyframes backgroundShimmer {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 200%; }
        }

        /* Enhanced Title with Glowing White Text */
        .home-service__hero-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.4rem;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: 1px;
            position: relative;
            display: inline-block;
            overflow: hidden;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.3),
                         0 0 20px rgba(255, 255, 255, 0.2),
                         0 0 30px rgba(255, 255, 255, 0.1);
            animation: titleGlow 3s ease-in-out infinite alternate,
                       titleFloat 6s ease-in-out infinite;
            transform-style: preserve-3d;
        }

        @keyframes titleGlow {
            0% {
                text-shadow: 0 0 10px rgba(255, 255, 255, 0.3),
                             0 0 20px rgba(255, 255, 255, 0.2),
                             0 0 30px rgba(255, 255, 255, 0.1);
            }
            100% {
                text-shadow: 0 0 20px rgba(255, 255, 255, 0.6),
                             0 0 40px rgba(255, 255, 255, 0.4),
                             0 0 60px rgba(255, 255, 255, 0.2),
                             0 0 80px rgba(255, 255, 255, 0.1);
            }
        }

        @keyframes titleFloat {
            0%, 100% { transform: translateY(0) rotateX(0); }
            50% { transform: translateY(-10px) rotateX(5deg); }
        }

        /* Character-by-character reveal with white sparkle effect */
        .home-service__hero-content h1 span {
            display: inline-block;
            opacity: 0;
            transform: translateY(30px) rotateY(90deg);
            animation: charReveal 0.6s cubic-bezier(0.215, 0.610, 0.355, 1) forwards,
                       charSparkle 2s ease-in-out infinite;
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
        }

        /* Staggered character animations */
        .home-service__hero-content h1 span:nth-child(1) { animation-delay: 0.1s, 0.5s; }
        .home-service__hero-content h1 span:nth-child(2) { animation-delay: 0.2s, 0.6s; }
        .home-service__hero-content h1 span:nth-child(3) { animation-delay: 0.3s, 0.7s; }
        .home-service__hero-content h1 span:nth-child(4) { animation-delay: 0.4s, 0.8s; }
        .home-service__hero-content h1 span:nth-child(5) { animation-delay: 0.5s, 0.9s; }
        .home-service__hero-content h1 span:nth-child(6) { animation-delay: 0.6s, 1.0s; }
        .home-service__hero-content h1 span:nth-child(7) { animation-delay: 0.7s, 1.1s; }
        .home-service__hero-content h1 span:nth-child(8) { animation-delay: 0.8s, 1.2s; }
        .home-service__hero-content h1 span:nth-child(9) { animation-delay: 0.9s, 1.3s; }
        .home-service__hero-content h1 span:nth-child(10) { animation-delay: 1.0s, 1.4s; }
        .home-service__hero-content h1 span:nth-child(11) { animation-delay: 1.1s, 1.5s; }

        @keyframes charReveal {
            to {
                opacity: 1;
                transform: translateY(0) rotateY(0);
            }
        }

        @keyframes charSparkle {
            0%, 100% {
                text-shadow: 0 0 8px rgba(255, 255, 255, 0.5);
                transform: scale(1);
            }
            50% {
                text-shadow: 0 0 20px rgba(255, 255, 255, 0.8),
                             0 0 30px rgba(255, 255, 255, 0.6);
                transform: scale(1.05);
                color: #ffffff;
            }
        }

        /* Enhanced Underline Animation */
        .home-service__hero-content h1::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 0;
            height: 4px;
            background: linear-gradient(90deg, 
                transparent, 
                #ffffff, 
                #D4AF37, 
                #ffffff, 
                transparent);
            animation: expandWidth 1.5s ease-out 1.8s forwards,
                       underlineShimmer 3s linear infinite;
            border-radius: 2px;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        @keyframes underlineShimmer {
            0% { background-position: -200px 0; }
            100% { background-position: 200px 0; }
        }

        @keyframes expandWidth {
            to { width: 100%; }
        }

        /* Enhanced Paragraph with Typewriter Effect */
        .home-service__hero-content p {
            font-size: 1.15rem;
            margin-bottom: 35px;
            opacity: 0.95;

            position: relative;
            color:white;
            line-height: 1.8;
            padding: 15px;
            border-left: 3px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.05);
            border-radius: 0 10px 10px 0;
            overflow: hidden;
            animation: paragraphReveal 2s ease-out 1.5s forwards,
                       paragraphGlow 4s ease-in-out infinite alternate;
            opacity: 0;
            transform: translateX(-20px);
        }

        @keyframes paragraphReveal {
            to {
                opacity: 0.95;
                transform: translateX(0);
            }
        }

        @keyframes paragraphGlow {
            0% {
                box-shadow: 0 0 20px rgba(255, 255, 255, 0.05);
                border-left-color: rgba(255, 255, 255, 0.3);
            }
            100% {
                box-shadow: 0 0 40px rgba(255, 255, 255, 0.15);
                border-left-color: #ffffff;
            }
        }

        /* Typewriter cursor effect */
        .home-service__hero-content p::after {
            content: '|';
            position: absolute;
            right: 10px;
            bottom: 15px;
            animation: cursorBlink 1s infinite;
            color: #ffffff;
            font-weight: bold;
        }

        @keyframes cursorBlink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }

        /* Enhanced CTA Button with White Elegance */
        .home-service__cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.9) 0%, 
                rgba(255, 255, 255, 0.95) 100%);
            color: #1a1a1a;
            padding: 18px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.4s ease;
            border: 2px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
            animation: ctaEntrance 1s ease-out 2s forwards,
                       ctaGlow 3s ease-in-out infinite alternate;
            opacity: 0;
            transform: translateY(20px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        @keyframes ctaEntrance {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes ctaGlow {
            0% {
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2),
                            0 0 20px rgba(255, 255, 255, 0.1);
            }
            100% {
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3),
                            0 0 40px rgba(255, 255, 255, 0.3);
            }
        }

        .home-service__cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.4), 
                transparent);
            transition: left 0.7s ease;
        }

        .home-service__cta::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                transparent,
                rgba(255, 255, 255, 0.8),
                rgba(212, 175, 55, 0.6),
                rgba(255, 255, 255, 0.8),
                transparent 70%
            );
            animation: rotate 4s linear infinite;
            z-index: -1;
            opacity: 0.5;
        }

        .home-service__cta:hover::before {
            left: 100%;
        }

        .home-service__cta:hover {
            background: linear-gradient(135deg, 
                #ffffff 0%, 
                #f8f8f8 100%);
            color: #1a1a1a;
            transform: translateY(-5px) scale(1.05);
            border-color: rgba(255, 255, 255, 0.8);
            letter-spacing: 1.5px;
        }

        .home-service__cta i {
            transition: all 0.4s ease;
            font-size: 1.1rem;
        }

        .home-service__cta:hover i {
            transform: translateX(8px) rotate(360deg);
            color: #D4AF37;
        }

        /* Floating text particles */
        .text-particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1;
        }

        /* Right Content Section */
        .home-service__content {
            flex: 1;
            background: #fff;
            padding: 80px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated background pattern */
        .home-service__pattern {
            position: absolute;
            width: 300px;
            height: 300px;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23D4AF37' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.7;
            z-index: 0;
        }

        .home-service__pattern-1 {
            top: -50px;
            right: -50px;
            animation: rotate 30s linear infinite, pulsePattern 4s infinite alternate;
        }

        .home-service__pattern-2 {
            bottom: -100px;
            left: -100px;
            animation: rotate 40s linear infinite reverse, pulsePattern 5s infinite alternate;
        }

        @keyframes pulsePattern {
            0% { opacity: 0.3; transform: scale(1); }
            100% { opacity: 0.7; transform: scale(1.1); }
        }

        .home-service__title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            margin-bottom: 15px;
            font-weight: 700;
            position: relative;
            z-index: 1;
            opacity: 0;
            transform: translateX(-30px);
            animation: slideInRight 0.8s ease-out 0.3s forwards, textShine 3s infinite alternate;
        }

        @keyframes textShine {
            0% { color: #333; }
            100% { color: #D4AF37; }
        }

        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .home-service__title::after {
            content: "";
            display: block;
            width: 0;
            height: 4px;
            background: #D4AF37;
            margin-top: 12px;
            animation: expandWidth 1s ease-out 0.8s forwards, widthPulse 3s infinite;
        }

        @keyframes widthPulse {
            0%, 100% { width: 100%; }
            50% { width: 90%; }
        }

        .home-service__subtitle {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 50px;
            max-width: 700px;
            position: relative;
            z-index: 1;
            opacity: 0;
            animation: fadeIn 1s ease-out 0.6s forwards, subtitleFloat 5s infinite ease-in-out;
        }

        @keyframes subtitleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        /* Services Grid - Enhanced with hover effects */
        .home-service__services {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
            position: relative;
            z-index: 1;
        }

        .home-service__service-box {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            opacity: 0;
            transform: translateY(30px);
        }

        /* Staggered animation for service boxes */
        .home-service__service-box:nth-child(1) {
            animation: boxFadeIn 0.8s ease-out 0.5s forwards, boxFloat 6s infinite ease-in-out;
        }
        .home-service__service-box:nth-child(2) {
            animation: boxFadeIn 0.8s ease-out 0.7s forwards, boxFloat 7s infinite ease-in-out 0.5s;
        }
        .home-service__service-box:nth-child(3) {
            animation: boxFadeIn 0.8s ease-out 0.9s forwards, boxFloat 8s infinite ease-in-out 1s;
        }
        .home-service__service-box:nth-child(4) {
            animation: boxFadeIn 0.8s ease-out 1.1s forwards, boxFloat 9s infinite ease-in-out 1.5s;
        }

        @keyframes boxFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes boxFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .home-service__service-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom right, #D4AF37, #b8941f);
            opacity: 0;
            z-index: 1;
            transition: opacity 0.4s ease;
        }

        .home-service__service-box::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #D4AF37, #fff, #D4AF37);
            z-index: -1;
            border-radius: 18px;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .home-service__service-box:hover::before {
            opacity: 0.1;
        }

        .home-service__service-box:hover::after {
            opacity: 1;
            animation: borderRotate 3s linear infinite;
        }

        @keyframes borderRotate {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .home-service__service-box:hover {
            transform: translateY(-12px) scale(1.03);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .home-service__service-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform 0.7s ease, filter 0.7s ease;
            filter: brightness(0.95) sepia(0.1);
            transform-origin: center;
        }

        .home-service__service-box:hover .home-service__service-image {
            transform: scale(1.15) rotate(2deg);
            filter: brightness(1.1) sepia(0);
        }

        .home-service__service-content {
            padding: 32px;
            position: relative;
            z-index: 2;
            background: #fff;
        }

        .home-service__service-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            margin-bottom: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .home-service__service-box:hover .home-service__service-content h3 {
            color: #D4AF37;
            transform: translateX(10px);
        }

        .home-service__service-content h3::before {
            content: '';
            display: inline-block;
            width: 12px;
            height: 12px;
            background: #D4AF37;
            border-radius: 50%;
            transition: transform 0.3s ease, background 0.3s ease;
        }

        .home-service__service-box:hover .home-service__service-content h3::before {
            transform: scale(1.8);
            background: #1a1a1a;
        }

        .home-service__service-content p {
            color: #666;
            font-size: 1rem;
            transition: color 0.3s ease, transform 0.3s ease;
            transform-origin: left;
        }

        .home-service__service-box:hover .home-service__service-content p {
            color: #555;
            transform: scale(1.05);
        }

        /* Service number badge */
        .home-service__service-number {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #D4AF37;
            color: #1a1a1a;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            z-index: 3;
            font-size: 0.9rem;
            box-shadow: 0 4px 8px rgba(212, 175, 55, 0.3);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: numberPulse 2s infinite;
        }

        @keyframes numberPulse {
            0%, 100% { box-shadow: 0 4px 8px rgba(212, 175, 55, 0.3); }
            50% { box-shadow: 0 4px 15px rgba(212, 175, 55, 0.6); }
        }

        .home-service__service-box:hover .home-service__service-number {
            transform: scale(1.5) rotate(360deg);
            background: #1a1a1a;
            color: #D4AF37;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.8);
        }

        /* Bottom CTA */
        .home-service__bottom-cta {
            margin-top: 70px;
            text-align: center;
            position: relative;
            z-index: 1;
            opacity: 0;
            animation: fadeIn 1s ease-out 1.3s forwards, slideUpDown 4s infinite ease-in-out;
        }

        @keyframes slideUpDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .home-service__hero-content h1 { font-size: 2.9rem; }
            .home-service__title { font-size: 2.5rem; }
        }

        @media (max-width: 1024px) {
            .home-service { flex-direction: column; }
            .home-service__hero { min-height: 70vh; padding: 50px; align-items: flex-start; }
            .home-service__hero-content h1 { font-size: 2.8rem; }
            .home-service__content { padding: 70px 50px; }
            .home-service__services { grid-template-columns: 1fr; }
            .home-service__decor-1, .home-service__decor-2 { display: none; }
        }

        @media (max-width: 768px) {
            .home-service__hero-content h1 { font-size: 2.4rem; }
            .home-service__title { font-size: 2.2rem; }
            .home-service__services { gap: 30px; }
            .home-service__service-image { height: 220px; }
            .home-service__content { padding: 60px 30px; }
            .home-service__cta { padding: 14px 28px; }
        }

        @media (max-width: 480px) {
            .home-service__hero { padding: 40px 30px; }
            .home-service__hero-content h1 { font-size: 2rem; }
            .home-service__title { font-size: 1.8rem; }
            .home-service__service-content { padding: 24px; }
            .home-service__service-content h3 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>
    <section class="home-service">
        <!-- Particle Background -->
        <div id="particles-js"></div>
        
        <!-- Left Hero -->
        <div class="home-service__hero">
            <div class="home-service__hero-bg" id="parallax-bg"></div>
            <div class="home-service__hero-overlay"></div>
            <div class="home-service__hero-decor home-service__decor-1"></div>
            <div class="home-service__hero-decor home-service__decor-2"></div>
            <div class="home-service__hero-decor home-service__decor-3"></div>
            <div class="home-service__hero-decor home-service__decor-4"></div>
            <div class="home-service__hero-content">
                <h1 id="animated-title">
                    Professional Interior Design Services
                </h1>
                <p>
                    We deliver professionally curated interior design services that seamlessly blend aesthetics, functionality and execution excellence. Every space we design is tailored, intentional and built to perform whether it's a home, office or commercial environment.
                </p>
                <a href="#" class="home-service__cta">
                    <span>View Our Portfolio</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Right Services -->
        <div class="home-service__content">
            <!-- Animated background patterns -->
            <div class="home-service__pattern home-service__pattern-1"></div>
            <div class="home-service__pattern home-service__pattern-2"></div>
            
            <h2 class="home-service__title">Our Services</h2>
            <p class="home-service__subtitle">Complete Interior Solutions Under One Roof</p>

            <div class="home-service__services">
                <!-- Residential -->
                <div class="home-service__service-box">
                    <div class="home-service__service-number">1</div>
                    <img src="<?= base_url('assets/Images/Home/14.webp') ?>" alt="Residential Interiors" class="home-service__service-image">
                    <div class="home-service__service-content">
                        <h3>Residential Interiors</h3>
                        <p>Personalized home interiors crafted for comfort, elegance and everyday living.</p>
                    </div>
                </div>

                <!-- Office -->
                <div class="home-service__service-box">
                    <div class="home-service__service-number">2</div>
                    <img src="<?= base_url('assets/Images/Home/15.webp') ?>" alt="Office Interiors" class="home-service__service-image">
                    <div class="home-service__service-content">
                        <h3>Office Interiors</h3>
                        <p>Smart, ergonomic and brand aligned workspaces designed to inspire productivity.</p>
                    </div>
                </div>

                <!-- Commercial -->
                <div class="home-service__service-box">
                    <div class="home-service__service-number">3</div>
                    <img src="<?= base_url('assets/Images/Home/16.webp') ?>" alt="Commercial Fit-Outs" class="home-service__service-image">
                    <div class="home-service__service-content">
                        <h3>Commercial Fit-Outs</h3>
                        <p>Functional and visually impactful interiors for retail, hospitality and business spaces.</p>
                    </div>
                </div>

                <!-- Turnkey -->
                <div class="home-service__service-box">
                    <div class="home-service__service-number">4</div>
                    <img src="<?= base_url('assets/Images/Home/17.webp') ?>" alt="Turnkey Interior Solutions" class="home-service__service-image">
                    <div class="home-service__service-content">
                        <h3>Turnkey Interior Solutions</h3>
                        <p>End-to-end execution from design to handover with a single point of accountability.</p>
                    </div>
                </div>
            </div>

            <div class="home-service__bottom-cta">
                <a href="#" class="home-service__cta">
                    Schedule a Consultation <i class="fas fa-calendar-alt"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Particles.js library -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    
    <script>
        // Initialize particles.js
        document.addEventListener('DOMContentLoaded', function() {
            // Particles.js configuration - White particles for left side
            particlesJS("particles-js", {
                particles: {
                    number: { value: 60, density: { enable: true, value_area: 800 } },
                    color: { value: "#ffffff" },
                    shape: { type: "circle" },
                    opacity: { value: 0.3, random: true },
                    size: { value: 2, random: true },
                    line_linked: { 
                        enable: true, 
                        distance: 150, 
                        color: "#ffffff", 
                        opacity: 0.1, 
                        width: 1 
                    },
                    move: { 
                        enable: true, 
                        speed: 1, 
                        direction: "none", 
                        random: true, 
                        straight: false, 
                        out_mode: "out", 
                        bounce: false 
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: {
                        onhover: { enable: true, mode: "repulse" },
                        onclick: { enable: true, mode: "push" },
                        resize: true
                    }
                },
                retina_detect: true
            });

            // Parallax effect for hero background
            const parallaxBg = document.getElementById('parallax-bg');
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.5;
                parallaxBg.style.transform = `translate3d(0px, ${rate}px, 0px)`;
            });

            // Add scroll-triggered animations for service boxes
            const serviceBoxes = document.querySelectorAll('.home-service__service-box');
            
            // Create an Intersection Observer to animate elements when they come into view
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (getComputedStyle(entry.target).opacity !== '1') {
                            const delay = Array.from(serviceBoxes).indexOf(entry.target) * 0.1;
                            entry.target.style.animation = `boxFadeIn 0.8s ease-out ${delay}s forwards, boxFloat 6s infinite ease-in-out ${delay}s`;
                        }
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.2 });
            
            // Observe each service box
            serviceBoxes.forEach(box => observer.observe(box));
            
            // Enhanced character-by-character title animation
            function createTitleAnimation() {
                const title = document.getElementById('animated-title');
                if (!title) return;
                
                const text = title.textContent;
                title.innerHTML = '';
                
                // Split text into words and characters
                const words = text.split(' ');
                
                words.forEach((word, wordIndex) => {
                    const wordSpan = document.createElement('span');
                    wordSpan.className = 'word';
                    wordSpan.style.display = 'inline-block';
                    wordSpan.style.marginRight = '8px';
                    
                    for (let i = 0; i < word.length; i++) {
                        const charSpan = document.createElement('span');
                        charSpan.textContent = word[i];
                        charSpan.style.display = 'inline-block';
                        charSpan.style.opacity = '0';
                        charSpan.style.transform = 'translateY(20px) rotateX(90deg)';
                        
                        // Staggered animation for each character
                        const charDelay = wordIndex * 0.05 + i * 0.03;
                        charSpan.style.animation = `charReveal 0.5s cubic-bezier(0.215, 0.610, 0.355, 1) ${charDelay}s forwards, 
                                                   charSparkle 2s ease-in-out ${charDelay + 0.5}s infinite`;
                        
                        wordSpan.appendChild(charSpan);
                    }
                    
                    title.appendChild(wordSpan);
                    
                    // Add space after word (except last)
                    if (wordIndex < words.length - 1) {
                        const space = document.createElement('span');
                        space.innerHTML = '&nbsp;';
                        title.appendChild(space);
                    }
                });
            }
            
            // Initialize title animation
            setTimeout(createTitleAnimation, 300);
            
            // Create floating text particles on mouse move
            const heroContent = document.querySelector('.home-service__hero-content');
            let particleTimeout;
            
            heroContent.addEventListener('mousemove', function(e) {
                clearTimeout(particleTimeout);
                
                // Create particles around mouse
                for (let i = 0; i < 3; i++) {
                    setTimeout(() => {
                        const particle = document.createElement('div');
                        particle.className = 'text-particle';
                        
                        const x = e.clientX + (Math.random() - 0.5) * 50;
                        const y = e.clientY + (Math.random() - 0.5) * 50;
                        
                        particle.style.left = x + 'px';
                        particle.style.top = y + 'px';
                        particle.style.opacity = '0.8';
                        particle.style.transform = 'scale(0)';
                        
                        document.body.appendChild(particle);
                        
                        // Animate particle
                        particle.animate([
                            { 
                                transform: 'scale(0) translate(0, 0)',
                                opacity: 0.8 
                            },
                            { 
                                transform: `scale(1) translate(${(Math.random() - 0.5) * 20}px, ${(Math.random() - 0.5) * 20}px)`,
                                opacity: 0.4 
                            },
                            { 
                                transform: `scale(0) translate(${(Math.random() - 0.5) * 40}px, ${(Math.random() - 0.5) * 40}px)`,
                                opacity: 0 
                            }
                        ], {
                            duration: 1000 + Math.random() * 500,
                            easing: 'cubic-bezier(0.215, 0.610, 0.355, 1)'
                        });
                        
                        // Remove particle after animation
                        setTimeout(() => {
                            if (particle.parentNode) {
                                particle.parentNode.removeChild(particle);
                            }
                        }, 1500);
                    }, i * 100);
                }
                
                // Create text glow effect on hover
                particleTimeout = setTimeout(() => {
                    heroContent.style.animation = 'none';
                    setTimeout(() => {
                        heroContent.style.animation = 'contentEntrance 1.5s cubic-bezier(0.215, 0.610, 0.355, 1) forwards, 
                                                        backgroundShimmer 8s linear infinite';
                    }, 10);
                }, 100);
            });
            
            // Enhanced click animation to CTA buttons
            const ctas = document.querySelectorAll('.home-service__cta');
            ctas.forEach(cta => {
                cta.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Create multiple ripple effects
                    for (let i = 0; i < 3; i++) {
                        setTimeout(() => {
                            const ripple = document.createElement('span');
                            const rect = this.getBoundingClientRect();
                            const size = Math.max(rect.width, rect.height) * (1 + i * 0.3);
                            const x = e.clientX - rect.left - size / 2;
                            const y = e.clientY - rect.top - size / 2;
                            
                            ripple.style.cssText = `
                                position: absolute;
                                border-radius: 50%;
                                background: rgba(255, 255, 255, ${0.5 - i * 0.1});
                                width: ${size}px;
                                height: ${size}px;
                                top: ${y}px;
                                left: ${x}px;
                                transform: scale(0);
                                animation: ripple 0.8s ease-out;
                                z-index: -1;
                            `;
                            
                            this.appendChild(ripple);
                            
                            // Remove ripple after animation
                            setTimeout(() => ripple.remove(), 800);
                        }, i * 100);
                    }
                    
                    // Add a burst of white particles on click
                    for (let i = 0; i < 15; i++) {
                        const particle = document.createElement('div');
                        particle.style.cssText = `
                            position: absolute;
                            width: 6px;
                            height: 6px;
                            background: #ffffff;
                            border-radius: 50%;
                            top: ${e.clientY}px;
                            left: ${e.clientX}px;
                            pointer-events: none;
                            z-index: 1000;
                            box-shadow: 0 0 10px #ffffff;
                        `;
                        
                        document.body.appendChild(particle);
                        
                        // Animate particle
                        const angle = Math.random() * Math.PI * 2;
                        const speed = 2 + Math.random() * 3;
                        const distance = 50 + Math.random() * 100;
                        
                        const animation = particle.animate([
                            { transform: `translate(0, 0) scale(1)`, opacity: 1 },
                            { transform: `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px) scale(0)`, opacity: 0 }
                        ], {
                            duration: 800 + Math.random() * 400,
                            easing: 'cubic-bezier(0.215, 0.610, 0.355, 1)'
                        });
                        
                        animation.onfinish = () => particle.remove();
                    }
                    
                    // Simulate navigation after animation
                    setTimeout(() => {
                        alert('Thank you for your interest! This would navigate to the appropriate page in a real implementation.');
                    }, 500);
                });
            });
            
            // Add floating effect to decorative elements on mouse move
            document.querySelector('.home-service__hero').addEventListener('mousemove', function(e) {
                const decor1 = document.querySelector('.home-service__decor-1');
                const decor2 = document.querySelector('.home-service__decor-2');
                
                if (decor1 && decor2) {
                    const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
                    const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
                    
                    decor1.style.transform = `translateY(${yAxis}px) translateX(${xAxis}px)`;
                    decor2.style.transform = `translateY(${-yAxis}px) translateX(${-xAxis}px)`;
                }
            });
            
            // Add CSS for animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                
                @keyframes rotate {
                    from { transform: rotate(0deg); }
                    to { transform: rotate(360deg); }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>