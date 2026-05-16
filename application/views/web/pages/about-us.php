<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
/* 1. GLOBAL VARIABLES & RESET */
:root {
    --ph-primary: #1e331b;
    --ph-accent: #c5a059;
    --ph-text: #2d2d2d;
    --ph-bg-light: #f8f9f5;
    --ph-white: #ffffff;
    --ph-forest-green: #2d5a27;
    --ph-font-main: 'Poppins', sans-serif;
    --ph-font-serif: 'Playfair Display', serif;
}

.ph-wrapper {
    font-family: var(--ph-font-main);
    color: var(--ph-text);
    overflow-x: hidden;
    line-height: 1.6;
}

/* 2. UNIFIED TYPOGRAPHY */
.ph-wrapper h1, 
.ph-wrapper h2, 
.ph-wrapper h3, 
.ph-wrapper h4,
.ph-wrapper .node-content h3,
.ph-wrapper .section-header h1 {
    font-family: var(--ph-font-serif) !important;
    color: var(--ph-primary);
    font-weight: 700;
    margin-bottom: 20px;
}

.ph-wrapper h1 { font-size: clamp(2.5rem, 5vw, 3.5rem); }
.ph-wrapper h2 { font-size: clamp(2rem, 4vw, 2.5rem); text-align: center; }
.ph-wrapper h3 { font-size: 1.75rem; }
.ph-wrapper h4 { font-size: 1.25rem; }

.ph-wrapper p, 
.ph-wrapper .node-content p, 
.ph-wrapper .ph-edge-card p,
.ph-wrapper .ph-model-card p,
.ph-wrapper .vmv-list li {
    font-family: var(--ph-font-main) !important;
    font-size: 1rem !important;
    color: #444;
    line-height: 1.8;
}

/* 3. LAYOUT & GRID DEFAULTS */
.ph-section { padding: 80px 0; }
.ph-container { max-width: 1200px; margin: 0 auto; padding: 0 25px; }
.ph-center { text-align: center; }
.ph-bg-light { background: var(--ph-bg-light); }
.ph-wrapper img { width: 100%; height: 100%; object-fit: cover; display: block; }

/* HERO */
/*.ph-hero {
    height: 70vh;
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://pandavhotels.com/web_components/images/lehersa-banner.webp');
    background-size: cover; background-position: center; background-attachment: fixed;
    display: flex; align-items: center; justify-content: center; text-align: center; color: white;
}*/
.ph-hero {
    height: 70vh;
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://pandavhotels.com/web_components/images/lehersa-banner.webp');
    background-size: cover; background-position: center; 
    display: flex; align-items: center; justify-content: center; text-align: center; color: white;
}
.ph-hero-box { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); padding: 50px; border: 1px solid rgba(255, 255, 255, 0.2); }
.ph-hero h1 { color: white !important; }
.ph-sub-tag { color: var(--ph-accent); text-transform: uppercase; letter-spacing: 5px; font-weight: 600; display: block; font-size: 0.85rem; }

/* GRID 2 */
.ph-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
.ph-img-wrapper { border-radius: 4px; overflow: hidden; box-shadow: 20px 20px 0 var(--ph-primary); height: 450px; }

/* TIMELINE - EQUAL HEIGHT FIX */
#journey-timeline { background: linear-gradient(135deg, #f5f7fa 0%, #e4ebe9 100%); position: relative; }
.bg-leaf { position: absolute; color: rgba(45, 90, 39, 0.05); font-size: 100px; z-index: 0; animation: float 10s infinite ease-in-out; }

.timeline-wrapper { 
    display: flex; 
    justify-content: space-between; 
    position: relative; 
    z-index: 1; 
    align-items: stretch; /* Forces equal height children */
}
.timeline-wrapper::before { content: ''; position: absolute; top: 35px; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, transparent, var(--ph-forest-green), var(--ph-accent), transparent); border-radius: 10px; }

.timeline-node { 
    flex: 1; 
    text-align: center; 
    padding: 0 15px; 
    display: flex; 
    flex-direction: column; 
}
.icon-box { width: 70px; height: 70px; background: white; margin: 0 auto 30px; border-radius: 50% 0 50% 0; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(0,0,0,0.1); border: 2px solid var(--ph-forest-green); transition: 0.5s; position: relative; z-index: 2; flex-shrink: 0; }
.timeline-node:hover .icon-box { background: var(--ph-forest-green); transform: rotate(45deg); }
.timeline-node:hover .icon-box i { color: white; transform: rotate(-45deg); }

.node-content { 
    background: rgba(255,255,255,0.9); 
    padding: 25px 15px; 
    border-radius: 20px; 
    transition: 0.4s; 
    height: 100%; /* Makes box fill the node height */
}
.highlight { font-size: 0.75rem; text-transform: uppercase; color: var(--ph-accent); font-weight: 700; margin-bottom: 8px; display: block; }

/* PROPERTIES - BACKGROUND IMAGE FIX */
.ph-properties-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 40px; }
.ph-property-card { 
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height: 280px; /* Essential to show background */
    display: flex;
    flex-direction: column;
    justify-content: flex-end; /* Text at bottom */
    padding: 30px; 
    border: 2px solid #02323c; 
    text-align: center; 
    transition: 0.3s; 
    border-radius: 21px; 
    position: relative;
    overflow: hidden;
    z-index: 1;
}

/* Dark gradient overlay for text readability */
.ph-property-card::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.2) 60%, transparent 100%);
    z-index: -1;
}

.ph-property-card h4 { color: #fff !important; margin-bottom: 5px; }
.ph-property-card span { font-size: 0.8rem; text-transform: uppercase; color: var(--ph-accent); font-weight: 600; }

.ph-property-card:hover { transform: translateY(-5px); border-color: var(--ph-accent); }

/* PHILOSOPHY (VMV) */
#core-philosophy { background-color: #f8f9f8; }
.philosophy-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 40px; }
.vmv-card { position: relative; background: #ffffff; padding: 60px 40px; border-radius: 30px; text-align: center; border: 1px solid #eaeaea; transition: 0.5s; overflow: hidden; }
.vmv-card:hover { transform: translateY(-10px); border-color: var(--ph-accent); }
.vmv-icon { width: 80px; height: 80px; background: #f4f6f4; margin: 0 auto 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; color: var(--ph-primary); transition: 0.4s; }
.vmv-card:hover .vmv-icon { background: var(--ph-primary); color: var(--ph-accent); }
.vmv-list { list-style: none; padding: 0; text-align: left; display: inline-block; }
.vmv-list li { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; opacity: 0.8; }
.vmv-list li::before { content: '❧'; color: var(--ph-accent); }

/* EDGE CARDS */
.ph-edge-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 40px; }
.ph-edge-card { padding: 30px; background: white; border-radius: 8px; border-top: 4px solid var(--ph-accent); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

/* PRESENCE */
.ph-presence-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; margin-top: 40px; }
.ph-p-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: 0.3s; }
.ph-p-card:hover { transform: translateY(-10px); }
.ph-p-img { height: 250px; position: relative; }
.ph-badge { position: absolute; top: 20px; right: 20px; background: var(--ph-accent); color: white; padding: 6px 15px; border-radius: 30px; font-size: 0.7rem; z-index: 2; }

/* USP HEX GRID */
.ph-usp-section { padding: 100px 0; background: #fff; }
.ph-usp-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 50px; }
.ph-usp-card { position: relative; padding: 40px; background: var(--ph-bg-light); border-radius: 20px; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); border: 1px solid #e0e4d9; overflow: hidden; z-index: 1; }
.ph-usp-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 0%; background: var(--ph-primary); transition: all 0.4s ease; z-index: -1; }
.ph-usp-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(30,51,27,0.15); }
.ph-usp-card:hover::before { height: 100%; }
.ph-usp-card:hover h3, .ph-usp-card:hover p, .ph-usp-card:hover i { color: white !important; }
.ph-usp-icon-circle { width: 60px; height: 60px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; color: var(--ph-primary); margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

/* OWNER SPLIT */
.ph-owner-split { display: flex; background: var(--ph-primary); border-radius: 30px; overflow: hidden; margin: 60px 0; min-height: 500px; }
.ph-owner-content { flex: 1; padding: 60px; color: white; }
.ph-owner-image { flex: 1; background: url('https://pandavhotels.com/web_components/images/jacuzzi-c1.webp'); background-size: cover; background-position: center; position: relative; }
.ph-owner-image::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to right, var(--ph-primary), transparent); }
.ph-model-tag { display: inline-block; padding: 8px 20px; border: 1px solid var(--ph-accent); color: var(--ph-accent); border-radius: 50px; margin-bottom: 20px; font-size: 0.8rem; text-transform: uppercase; font-weight: 600; }

/* CHIPS & BANNER */
.ph-strength-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; margin-top: 30px; }
.ph-strength-chip { padding: 12px 25px; background: white; border: 1px solid var(--ph-primary); border-radius: 50px; font-weight: 500; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
.ph-strength-chip:hover { background: var(--ph-primary); color: white; }
.ph-vision-banner { text-align: center; padding: 100px 25px; background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&q=80&w=1200'); background-size: cover; background-attachment: fixed; border-radius: 20px; color: white; margin-bottom: 80px; }

@keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(10deg); } }

@media (max-width: 992px) {
    .ph-grid-2 { grid-template-columns: 1fr; }
    .ph-owner-split { flex-direction: column; }
    .ph-owner-image { height: 300px; order: -1; }
    .ph-owner-image::after { background: linear-gradient(to bottom, transparent, var(--ph-primary)); }
    .timeline-wrapper { flex-direction: column; align-items: center; }
    .timeline-wrapper::before { left: 50%; width: 4px; height: 100%; transform: translateX(-50%); }
    .timeline-node { width: 100%; margin-bottom: 50px; }
}
</style>

<div class="ph-wrapper">
    <div class="ph-hero">
        <div class="ph-hero-box" data-aos="zoom-out">
            <span class="ph-sub-tag">Legacy Since 1997</span>
            <h1>Pandav Hotels</h1>
            <p style="color:white !important;">Boutique Hospitality | Thoughtfully Refined</p>
        </div>
    </div>

    <div class="ph-section ph-container">
        <div class="ph-grid-2">
            <div data-aos="fade-right">
                <h2>About Us</h2>
                <p><strong>Welcome to Pandav Hotels,</strong> a distinguished name in boutique and wildlife hospitality, where legacy meets refined luxury, and every experience is shaped with intention.</p>
                <p>Founded in 1997, Pandav Hotels was envisioned by five brothers inspired by the enduring values of unity, resilience, and purpose embodied by the Pandavas of the Mahabharata. From its origins as a single, family-owned hotel, the brand has evolved into a professionally managed hospitality group.</p>
                <p>With an established presence in Pachmarhi, the Queen of Satpura, and the pristine wilderness of the Satpura Tiger Reserve, Madhai, Pandav Hotels offers immersive stays that harmoniously blend understated luxury, natural beauty, and gracious hospitality.</p>
            </div>
            <div class="ph-img-wrapper" data-aos="fade-left">
                <img src="https://pandavhotels.com/web_components/images/greens-banner.webp">
            </div>
        </div>
    </div>

    <section id="journey-timeline" class="ph-section">
        <i class="fas fa-leaf bg-leaf" style="top: 10%; left: 5%;"></i>
        <div class="ph-container">
            <h2>Our Legacy in Bloom</h2>
            <p class="ph-center" style="margin-bottom: 60px;">From a humble beginning to a majestic presence in India's most scenic landscapes.</p>
            <div class="timeline-wrapper">
                <div class="timeline-node" data-aos="fade-up">
                    <div class="icon-box"><i class="fas fa-seedling"></i></div>
                    <div class="node-content">
                        <h3>1997</h3>
                        <p>The journey of Pandav Hotels begins</p>
                    </div>
                </div>
                <div class="timeline-node" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-box"><i class="fas fa-seedling"></i></div>
                    <div class="node-content">
                        <h3>2007</h3>
                        <p>Launched our second property, Gokul Dham, now known as Pandav Residency</p>
                    </div>
                </div>
                <div class="timeline-node" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-box"><i class="fas fa-seedling"></i></div>
                    <div class="node-content">
                        <h3>2013</h3>
                        <p>Introduced Pandav Inn</p>
                    </div>
                </div>
                <div class="timeline-node" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-box"><i class="fas fa-seedling"></i></div>
                    <div class="node-content">
                        <h3>2020</h3>
                        <p>Opened Pandav Retreat, offering a serene getaway amidst nature</p>
                    </div>
                </div>
                <div class="timeline-node" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-box"><i class="fas fa-seedling"></i></div>
                    <div class="node-content">
                        <h3>2021</h3>
                        <p>Ventured into the wilderness with our property in Madhai, Lehar Sa</p>
                    </div>
                </div>
                <div class="timeline-node" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon-box"><i class="fas fa-seedling"></i></div>
                    <div class="node-content">
                        <h3>2022</h3>
                        <p>Came up with new properties: Gourissa in Madhai (February) and Pandav Greens (August)</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ph-usp-section ph-container">
        <div class="ph-center" data-aos="fade-up">
            <h2>What Makes Pandav Hotels Different</h2>
            <p>A specialized approach to boutique hospitality that balances nature with luxury.</p>
        </div>
        <div class="ph-usp-grid">
            <div class="ph-usp-card" data-aos="fade-up">
                <div class="ph-usp-icon-circle"><i class="fas fa-leaf"></i></div>
                <h3>Jungle Expertise</h3>
                <p>4+ years of boots-on-the-ground experience in wildlife tourism operations, navigating the unique challenges of forest-side hospitality.</p>
            </div>
            <div class="ph-usp-card" data-aos="fade-up" data-aos-delay="100">
                <div class="ph-usp-icon-circle"><i class="fas fa-concierge-bell"></i></div>
                <h3>Boutique Specialists</h3>
                <p>Mastery over small-inventory properties (9–17 rooms), ensuring every guest feels like the only guest.</p>
            </div>
            <div class="ph-usp-card" data-aos="fade-up" data-aos-delay="200">
                <div class="ph-usp-icon-circle"><i class="fas fa-sync-alt"></i></div>
                <h3>Transformational Management</h3>
                <p>We don't just manage; we evolve. Implementation of physical upgrades paired with world-class SOPs.</p>
            </div>
            <div class="ph-usp-card" data-aos="fade-up">
                <div class="ph-usp-icon-circle"><i class="fas fa-globe"></i></div>
                <h3>Foreign Attraction (FTA)</h3>
                <p>Our properties are designed to meet international standards, drawing global clientele within 3 years of takeover.</p>
            </div>
            <div class="ph-usp-card" data-aos="fade-up" data-aos-delay="100">
                <div class="ph-usp-icon-circle"><i class="fas fa-users"></i></div>
                <h3>People-Centric Philosophy</h3>
                <p>A strong HR culture that aligns team passion with your property’s goals, reducing turnover and increasing warmth.</p>
            </div>
            <div class="ph-usp-card" data-aos="fade-up" data-aos-delay="200">
                <div class="ph-usp-icon-circle"><i class="fas fa-handshake"></i></div>
                <h3>Owner-Centric Approach</h3>
                <p>Total transparency and collaborative decision-making. We treat your property with the care of a founder.</p>
            </div>
        </div>
    </section>

    <div class="ph-section ph-container">
        <h2>Our Properties</h2>
        <p class="ph-center">Our carefully curated portfolio includes premium properties across Central India.</p>
        <div class="ph-properties-grid" data-aos="fade-up">
            <div class="ph-property-card" style="background-image: url('https://pandavhotels.com/web_components/images/about-Properties1.jpg');"><h4>Lehar Sa Resort</h4><span>Madhai</span></div>
            <div class="ph-property-card" style="background-image: url('https://pandavhotels.com/web_components/images/about-Properties2.jpg');"><h4>Gourissa Resort</h4><span>Madhai</span></div>
            <div class="ph-property-card" style="background-image: url('https://pandavhotels.com/web_components/images/about-Properties3.jpg');"><h4>Pandav Retreat</h4><span>Pachmarhi</span></div>
            <div class="ph-property-card" style="background-image: url('https://pandavhotels.com/web_components/images/about-Properties4.jpg');"><h4>Pandav Greens</h4><span>Pachmarhi</span></div>
            <div class="ph-property-card" style="background-image: url('https://pandavhotels.com/web_components/images/about-Properties5.jpg');"><h4>Pandav Residency</h4><span>Pachmarhi</span></div>
            <div class="ph-property-card" style="background-image: url('https://pandavhotels.com/web_components/images/about-Properties6.jpg');"><h4>Pandav Inn</h4><span>Pachmarhi</span></div>
        </div>
        <p class="ph-center" style="font-size: 0.85rem !important; color: #666; margin-top: 30px; font-style: italic;">* Properties such as Pandav Inn are operated in association with OYO’s premium collections.</p>
    </div>

    <div class="ph-section ph-bg-light">
        <div class="ph-container">
            <h2>Our Presence</h2>
            <div class="ph-presence-grid">
                <div class="ph-p-card" data-aos="fade-up">
                    <div class="ph-p-img"><img src="https://pandavhotels.com/web_components/images/bade-mahadev.webp"></div>
                    <div style="padding: 30px;"><h3>Pachmarhi</h3><p>A timeless hill retreat celebrated for its verdant landscapes and heritage charm.</p></div>
                </div>
                <div class="ph-p-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="ph-p-img"><img src="https://pandavhotels.com/web_components/images/madhai-gate.webp"></div>
                    <div style="padding: 30px;"><h3>Madhai</h3><p>An exclusive wilderness destination revered by wildlife enthusiasts.</p></div>
                </div>
                <div class="ph-p-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="ph-p-img"><span class="ph-badge">Coming Soon</span><img src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&q=80&w=600"></div>
                    <div style="padding: 30px;"><h3>Churna</h3><p>A pristine forest enclave offering unparalleled serenity and biodiversity.</p></div>
                </div>
            </div>
        </div>
    </div>

    <section id="core-philosophy" class="ph-section">
        <div class="ph-container">
            <div class="ph-center" style="margin-bottom: 60px;">
                <span style="color: var(--ph-accent); text-transform: uppercase; letter-spacing: 4px; font-weight: 700; font-size: 0.85rem;">The Soul of Pandav</span>
                <h2>Vision, Mission & Values</h2>
            </div>
            <div class="philosophy-grid">
                <div class="vmv-card">
                    <div class="vmv-icon"><i class="fas fa-lightbulb"></i></div>
                    <h3>Vision</h3>
                    <ul class="vmv-list"><li>Personalized Hospitality</li><li>Consistent Quality</li></ul>
                </div>
                <div class="vmv-card">
                    <div class="vmv-icon"><i class="fas fa-bullseye"></i></div>
                    <h3>Mission</h3>
                    <ul class="vmv-list"><li>Guest Fulfillment</li><li>Care & Warmth</li></ul>
                </div>
                <div class="vmv-card">
                    <div class="vmv-icon"><i class="fas fa-gem"></i></div>
                    <h3>Values</h3>
                    <ul class="vmv-list"><li>Joy of Togetherness</li><li>Wisdom of Learning</li></ul>
                </div>
            </div>
        </div>
    </section>

    <section class="ph-container">
        <div class="ph-owner-split" data-aos="fade-right">
            <div class="ph-owner-content">
                <span class="ph-model-tag">Investor Relations</span>
                <h2 style="color:white !important; text-align: left;">Introduction for Owners</h2>
                <p style="color: rgba(255,255,255,0.8) !important;">We relieve owners from day-to-day operational stress while maximizing returns through proven boutique and wildlife hospitality expertise.</p>
                <div style="margin: 30px 0;">
                    <div style="margin-bottom: 25px;">
                        <h4 style="color:var(--ph-accent) !important;">Management Contract</h4>
                        <p style="font-size: 0.9rem; opacity: 0.9; color:#fff;">Revenue/profit-sharing basis for owners wanting a growth partner.</p>
                    </div>
                    <div>
                        <h4 style="color:var(--ph-accent) !important;">Long-Term Lease</h4>
                        <p style="font-size: 0.9rem; opacity: 0.9; color:#fff;">Fixed return model for owners seeking guaranteed, stable income.</p>
                    </div>
                </div>
            </div>
            <div class="ph-owner-image"></div>
        </div>
    </section>

    <section class="ph-container">
        <div class="ph-vision-banner" data-aos="zoom-out">
            <h2 style="color:white !important;">Future Expansion Vision</h2>
            <h3 style="color:var(--ph-accent) !important;">Pan-India Growth</h3>
            <p style="max-width: 650px; margin: 20px auto; font-size: 1.1rem; color: white !important;">
                Building a chain of boutique jungle and cultural resorts across India. We invite property owners to join us in this collaborative journey of expansion and excellence.
            </p>
            <a href="#" style="display:inline-block; margin-top:20px; padding: 15px 40px; background:var(--ph-accent); color:var(--ph-primary); text-decoration:none; font-weight:700; border-radius: 5px; text-transform:uppercase; letter-spacing:1px;">Partner With Us</a>
        </div>
    </section>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true, offset: 100 });</script>