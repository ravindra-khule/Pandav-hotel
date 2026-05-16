
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lehar Sa Resort | Best Spa Resort in Madhai</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4A5D4E; /* Sage Green */
            --accent: #C5A059;  /* Gold/Sand */
            --light: #F9F7F2;
            --dark: #2C332D;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        /* Hero Section */
        .hero {
            height: 80vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&q=80&w=2070') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            padding: 20px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 10px;
        }

        .hero-content p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 20px;
            font-weight: 300;
        }

        .btn {
            background-color: var(--accent);
            color: var(--white);
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn:hover {
            background-color: #b08e4a;
            transform: translateY(-2px);
        }

        /* Intro Section */
        .intro {
            padding: 80px 10%;
            text-align: center;
        }

        .intro h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        /* Spa Grid */
        .spa-section {
            padding: 60px 5%;
            background-color: var(--white);
        }

        .section-title {
            text-align: center;
            font-size: 2.8rem;
            margin-bottom: 50px;
            color: var(--primary);
        }

        .spa-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr); /* 4 Column Grid */
            gap: 25px;
        }

        .spa-card {
            background: var(--light);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .spa-card:hover {
            transform: translateY(-10px);
        }

        .card-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .card-body {
            padding: 20px;
            flex-grow: 1;
        }

        .card-body h3 {
            margin-bottom: 10px;
            color: var(--primary);
            font-size: 1.3rem;
        }

        .card-body p {
            font-size: 0.9rem;
            color: #666;
        }

        /* Quality Section */
        .quality {
            padding: 80px 10%;
            background-color: var(--primary);
            color: var(--white);
            text-align: center;
        }

        .quality h2 {
            margin-bottom: 20px;
        }

        /* Footer */
        

        /* Responsive */
        @media (max-width: 1200px) {
            .spa-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .spa-grid { grid-template-columns: 1fr; }
            .hero-content h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>

    <section class="hero">
        <div class="hero-content">
            <h1>Lehar Sa Resort</h1>
            <p>Where wellness meets nature. The best spa resort in Madhai.</p>
            <a href="#booking" class="btn">Book Your Retreat</a>
        </div>
    </section>

    <section class="intro">
        <h2>Discover a World of Relaxation</h2>
        <p>Surrounded by serene landscapes, our resort and spa offer a peaceful escape for those seeking rejuvenation, balance, and comfort. Whether you're planning a refreshing holiday or a soothing spa retreat, our curated therapies are designed to relax your body and calm your mind.</p>
    </section>

    <section class="spa-section">
        <h2 class="section-title">Our Signature Spa Therapies</h2>
        <div class="spa-grid">
            
            <div class="spa-card">
                <img src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&q=80&w=600" alt="Swedish Therapy" class="card-img">
                <div class="card-body">
                    <h3>Swedish Therapy</h3>
                    <p>Gentle full body relaxation ideal for first-time guests. Improves circulation and eases muscle tension.</p>
                </div>
            </div>

            <div class="spa-card">
                <img src="https://images.unsplash.com/photo-1519823551278-64ac92734fb1?auto=format&fit=crop&q=80&w=600" alt="Deep Tissue" class="card-img">
                <div class="card-body">
                    <h3>Deep Tissue Massage</h3>
                    <p>Intensive relief for chronic tension and muscle stiffness. Restores mobility after long travel.</p>
                </div>
            </div>

            <div class="spa-card">
                <img src="https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?auto=format&fit=crop&q=80&w=600" alt="Aroma Therapy" class="card-img">
                <div class="card-body">
                    <h3>Aroma Therapy</h3>
                    <p>Sensory healing using essential oils to reduce stress and enhance emotional well-being.</p>
                </div>
            </div>

            <div class="spa-card">
                <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&q=80&w=600" alt="Body Scrub" class="card-img">
                <div class="card-body">
                    <h3>Body Scrub Therapy</h3>
                    <p>Skin rejuvenation ritual that exfoliates and nourishes, leaving your body smooth and glowing.</p>
                </div>
            </div>

            <div class="spa-card">
                <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&q=80&w=600" alt="Body Scrub" class="card-img">
                <div class="card-body">
                    <h3>Balinese Massage</h3>
                    <p>Traditional healing combining stretching and acupressure for a deeply holistic experience.</p>
                </div>
            </div>

            <div class="spa-card">
                <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&q=80&w=600" alt="Body Scrub" class="card-img">
                <div class="card-body">
                    <h3>Foot Relaxation</h3>
                    <p>Pressure point relief that enhances circulation and reduces fatigue after exploring Madhai.</p>
                </div>
            </div>

            <div class="spa-card">
                <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&q=80&w=600" alt="Body Scrub" class="card-img">
                <div class="card-body">
                    <h3>Instant Stress Relief</h3>
                    <p>Focused massage targeting head, neck, and shoulders to reduce tension for busy travelers.</p>
                </div>
            </div>

            <div class="spa-card">
               <img src="https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&q=80&w=600" alt="Body Scrub" class="card-img">
                <div class="card-body">
                    <h3>Couple Spa Experience</h3>
                    <p>Romantic shared wellness journeys perfect for anniversaries and peaceful connections.</p>
                </div>
            </div>

        </div>
    </section>

    <section class="quality">
        <h2>Premium Spa in Madhai – Wellness You Can Trust</h2>
        <p>At Lehar Sa Resort we maintain high standards of hygiene, expert therapists, and personalized care. Every treatment is thoughtfully designed to deliver safe, effective, and deeply relaxing results.</p>
    </section>

    

    <script>
        // Smooth scroll effect for the button
        document.querySelector('.btn').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollBy({ top: 700, behavior: 'smooth' });
        });
    </script>
</body>
</html>


