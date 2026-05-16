<!--<img src="<?php echo base_url(); ?>web_components/images/events-banner.webp" class="w-100" alt="Events at Madhai & Pachmarhi">-->
<!-- <img src="https://pandavhotels.com/web_components/images/madhaieventpagebanner.jpg" class="w-100" alt="About Us - Pachmarhi scenery"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   




<!-- Hero Section -->


<!-- Event Types -->






<!-- Contact -->
<section class="py-5 bg-light" id="contact">
 
    
    <style>
        /* Global Styles */
        :root {
            --primary: #4a6f28;
            --secondary: #8ba888;
            --accent: #e3b505;
            --dark: #1a1a1a;
            --light: #f8f8f8;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        section {
            padding: 60px 0;
        }
        
        h1, h2, h3 {
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        h1 {
            font-size: 2.8rem;
        }
        
        h2 {
            font-size: 43px;
            color: var(--primary);
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--accent);
        }
        
        h3 {
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        p {
            margin-bottom: 15px;
        }
        
        .btn {
            display: inline-block;
            background-color: var(--accent);
            color: var(--dark);
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-large {
            padding: 15px 40px;
            font-size: 1.1rem;
        }
        
        .text-center {
            text-align: center;
        }
        
        /* Hero Section */
        .hero {
            height: 100vh;
            min-height: 600px;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://pandavhotels.com/web_components/images/bannerimagesevent4.jpg') no-repeat center center/cover;
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
            position: relative;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        
        /* About Section */
        .about {
            background-color: var(--light);
        }
        
        .about-content {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-image {
            flex: 1;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        /* Mentors Section */
        .mentors {
            background-color: white;
        }
        
        .mentors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .mentor-card {
            background-color: var(--light);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .mentor-card:hover {
            transform: translateY(-10px);
        }
        
        .mentor-image {
            height: 300px;
            overflow: hidden;
        }
        
        .mentor-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .mentor-card:hover .mentor-image img {
            transform: scale(1.1);
        }
        
        .mentor-info {
            padding: 20px;
        }
        
        .mentor-social {
            margin-top: 15px;
        }
        
        .mentor-social a {
            color: var(--primary);
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        /* Itinerary Section */
        .itinerary {
            background-color: var(--light);
        }
        
        .itinerary-day {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .itinerary-day h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .itinerary-item {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #ddd;
        }
        
        .itinerary-time {
            font-weight: 600;
            min-width: 120px;
            color: var(--primary);
        }
        
       
        .inclusions {
            text-align: left;
            margin: 30px 0;
        }
        
        .inclusions h4 {
            margin-bottom: 10px;
            color: var(--primary);
        }
        
        /* What to Bring Section */
        .bring {
            background-color: white;
        }
        
        .bring-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        
        .bring-item {
            background-color: var(--light);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .bring-item:hover {
            background-color: var(--primary);
            color: white;
        }
       
        
        /* CTA Section */
        .cta {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://pandavhotels.com/web_components/images/bannerimagesevent3.jpg') no-repeat center center/cover;
            color: white;
            text-align: center;
            padding: 80px 0;
        }
        
        .cta h2 {
            color: white;
        }
        
        .cta h2:after {
            background-color: var(--accent);
        }
        
        .cta p {
            max-width: 700px;
            margin: 0 auto 30px;
            font-size: 1.2rem;
        }
        
        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .btn-whatsapp {
            background-color: #25D366;
            color: white;
        }
        
        .btn-whatsapp:hover {
            background-color: #128C7E;
            color: white;
        }
        
        .btn-call {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-call:hover {
            background-color: var(--dark);
        }
        
        
        
       
        
       
        
       
        
        
        
        .copyright {
            margin-top: 20px;
            font-size: 0.9rem;
            color: #aaa;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            h1 {
                font-size: 2.2rem;
            }
            
            h2 {
                font-size: 1.8rem;
            }
            
            .about-content {
                flex-direction: column;
            }
            
            .hero {
                min-height: 500px;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
        }
    </style>

<body>
    

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Explore the Tiny Wonders of the Wild</h1>
            <p>Macro Photography Workshop<br>  stay tuned for dates
 | Gourissa Resort, Madhai |Satpura Tiger Reserve</p>
            <a href="#booking" class="btn btn-large">Book Now</a>
        </div>
    </section>
    <!-- ---mini navbar add-- -->
    <div><ul class="nav nav-pills justify-content-center">
  
 
      <li class="nav-item"><a class="nav-link" href="#mentors">Mentors</a></li>
  
  <li class="nav-item"><a class="nav-link" href="#WorkshopItinerary">Workshop Itinerary</a></li>
    <li class="nav-item"><a class="nav-link" href="#Naturalist">Naturalist</a></li>
     <li class="nav-item"><a class="nav-link" href="#tariff">Tariff</a></li> 
  <li class="nav-item"><a class="nav-link" href="#Outcomes">Outcomes</a></li>
   <li class="nav-item"><a class="nav-link" href="#Bringables">Bringables</a></li>
  <li class="nav-item"><a class="nav-link" href="#gallary">Gallery</a></li>
    
    <li class="nav-item"><a class="nav-link" href="#booking">Contact</a></li>
        
    
</ul></div>
     <!-- ---mini navbar add-- -->
    
    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <h2>Purpose &
Philosophy</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>The monsoon season transforms Madhai into a
vibrant, living canvas — with <b>lush greens, misty
mornings, and a burst of macro life like insects,
mushrooms, and textures </b>that are rarely seen in
other seasons, making it the most visually rewarding
time for nature photography.</p>
                    <p>As part of our commitment to sustainability, this
workshop will be conducted as a <b> plastic-free and
environmentally responsible experience,</b>
encouraging participants to engage with nature
mindfully and capture the wild without disturbing
its balance.</p>
                    <a href="#booking" class="btn">Reserve Your Spot</a>
                </div>
                <div class="about-image">
                    <img src="web_components/images/Philosophy.jpg" alt="Photographer using macro lens">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Mentors Section -->
    <section class="mentors" id="mentors">
        <div class="container">
            <h2>Meet Your Mentors</h2>
            <div class="mentors-grid">
                <div class="mentor-card">
                    <div class="mentor-image">
                        <img src="https://pandavhotels.com/web_components/images/yuvaraja.png" alt="Yuwaraj Gurjar">
                    </div>
                    <div class="mentor-info">
                        <h3>Mr.Yuwaraj Gurjar</h3>

                        <p><b style="font-weight: 500; ">Nature Conservationist | Acclaimed Wildlife Photographer</b><br>Yuwaraj Gurjar works with Raymond Limited - a renowned textile manufacturing company, but his love for nature always drives him to go places into wild India – being hugely diversified habitats. He has traveled across the country, Kuwait, Kenya, Tanzania & Sri Lanka for nature observations and photography. His photographs have won many national and international awards; have been exhibited across the world. Some photos were included in field guides, educational websites and magazines. He had published more than 1000 articles in newspaper on smaller fauna. He actively spreads the awareness & knowledge about the nature, wildlife & photography especially Macro Photography. He is Mentor for many camera brands like Nikon, Tamron, Godox, NiSi etc. and doing workshop for them.
</p>
<!-- <ul style="list-style: none; padding-left: 0;">
  <li><i class="fas fa-map-marker-alt"></i> A/24, Vishwajeet, Veer Sawarkar Road, Naupada, Thane – 400 602. Maharashtra, INDIA.</li>
  <li><i class="fas fa-phone-alt"></i> 
    <a href="tel:+912223566586">+91-22-2356 6586</a> / 
    <a href="tel:+912261527494">+91-22-6152 7494</a>
  </li>
  <li><i class="fas fa-mobile-alt"></i> <a href="tel:+919892138338">+91-9892138338</a></li>
  <li><i class="fas fa-globe"></i> <a href="http://www.yuwarajgurjar.com" target="_blank">www.yuwarajgurjar.com</a></li>
  <li><i class="fas fa-envelope"></i> <a href="mailto:ygurjar@gmail.com">ygurjar@gmail.com</a></li>
</ul> -->

                        <div class="mentor-social">
                            <a href="https://www.instagram.com/yuwarajg/?igsh=MTNlNjVtNG5sZ2NscA%3D%3D#" target="_blank"><i class="fab fa-instagram"></i>Mr.Yuwaraj Gurjar</a>
                        </div>
                    </div>
                </div>
                
                <div class="mentor-card">
                    <div class="mentor-image">
                        <img src="https://pandavhotels.com/web_components/images/pandav-photos03.jpg" alt="Siddharth Biniwale">
                    </div>
                    <div class="mentor-info">
                        <h3>Mr.Siddharth Biniwale</h3>
                        <p><b style="font-weight: 500; ">Naturalist | Bioacoustics Researcher | Avian Ecologist</b><br>Mr. Siddharth Biniwale is a naturalist and researcher with a
deep interest in avian ecology, bioacoustics, and habitat
restoration. His journey began in the Satpura Tiger Reserve,
where bird calls first drew him into the world of wildlife study.
As a mentor at the macro photography workshop, he brings a
rare blend of scientific insight and storytelling — helping
participants see and hear the wild in new ways.</p>
                        <div class="mentor-social">
                            <a href="https://www.instagram.com/sakha_siddha/?igsh=Mmt3Zzhmc3NucGhw#" target="_blank"><i class="fab fa-instagram"></i>Mr.Siddharth Biniwale</a>
                        </div>
                    </div>
                </div>
                
                <!-- <div class="mentor-card">
                    <div class="mentor-image">
                        <img src="https://images.unsplash.com/photo-1568602471122-7832951cc4c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Harendra Sahu">
                    </div>
                    <div class="mentor-info">
                        <h3>Mr. Harendra Sahu</h3>
                        <p>With over 13 years as a naturalist and 2 years at Pandav, Harendra makes every walk meaningful. He also trains forest guides with the MP Forest Department. His storytelling brings life to leaves, trails, and sounds in the forest.</p>
                        <div class="mentor-social">
                            <a href="https://instagram.com/harendra.sahu17" target="_blank"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    
    <!-- Itinerary Section -->
  <!-- Itinerary Section -->
<section  class="itinerary" id="WorkshopItinerary">
    <div class="container">
        <h2>Workshop Itinerary</h2>
        <p class="text-center subtitle">A carefully crafted 4-day immersive experience in the heart of Satpura</p>
        
        <!-- Day 1 -->
        <div class="itinerary-day">
            <div class="day-header">
                <div class="day-number"></div>
                <div class="day-title">
                    <h3>Day-1</h3>
                    <div class="day-date">stay tuned for dates</div>
                </div>
            </div>
            <div class="day-content">
                <div class="day-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos04.jpg" alt="Nature walk">
                    <div class="image-caption">Sunset at Satpura Tiger Reserve</div>
                </div>
                <div class="day-schedule">
                    <div class="schedule-item">
                        <div class="time-badge">02:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Check-in at Gourissa Resort</span>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">02:30 PM</div>
                        <div class="activity">
                            <span class="activity-title">Welcome Lunch</span>
                        </div>
                    </div>
                    <div class="schedule-item highlight">
                        <div class="time-badge">03:00 – 06:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Introduction session + Nature walk (5–10 km)</span>
                            <div class="activity-desc">Get acquainted with the landscape and your fellow participants</div>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">06:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Hi-Tea</span>
                        </div>
                    </div>
                    <div class="schedule-item highlight">
                        <div class="time-badge">07:00 – 09:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Night walk (focus on moths & insects)</span>
                            <div class="activity-desc">Your first encounter with Satpura's nocturnal wonders</div>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">09:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Dinner</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Day 2 -->
        <div class="itinerary-day">
            <div class="day-header">
                <div class="day-number"></div>
                <div class="day-title">
                    <h3>Day-2</h3>
                    <div class="day-date">stay tuned for dates</div>
                </div>
            </div>
            <div class="day-content reverse">
                <div class="day-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos05.jpg" alt="Jeep Safari">
                    <div class="image-caption">Morning safari in Satpura</div>
                </div>
                <div class="day-schedule">
                    <div class="schedule-item highlight">
                        <div class="time-badge">06:00 – 10:00 AM</div>
                        <div class="activity">
                            <span class="activity-title">Morning Jeep Safari with packed breakfast</span>
                            <div class="activity-desc">Explore the wilderness with expert naturalists</div>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">01:30 – 02:30 PM</div>
                        <div class="activity">
                            <span class="activity-title">Lunch</span>
                        </div>
                    </div>
                    <div class="schedule-item highlight">
                        <div class="time-badge">02:30 – 05:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Indoor session with presentations</span>
                            <div class="activity-desc">Learn advanced macro photography techniques</div>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">05:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Hi-Tea</span>
                        </div>
                    </div>
                    <div class="schedule-item highlight">
                        <div class="time-badge">07:00 – 09:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Village night walk (reptiles & amphibians)</span>
                            <div class="activity-desc">Discover hidden creatures around the village</div>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">09:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Dinner</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Day 3 -->
        <div class="itinerary-day">
            <div class="day-header">
                <div class="day-number"></div>
                <div class="day-title">
                    <h3>Day-3</h3>
                    <div class="day-date">stay tuned for dates</div>
                </div>
            </div>
            <div class="day-content">
                <div class="day-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos06.jpg" alt="Denwa Lake Trail">
                    <div class="image-caption">Denwa Lake at sunrise</div>
                </div>
                <div class="day-schedule">
                    <div class="schedule-item highlight">
                        <div class="time-badge">06:00 – 10:00 AM</div>
                        <div class="activity">
                            <span class="activity-title">Denwa Lake trail</span>
                            <div class="activity-desc">Capture stunning reflections and water-edge macro subjects</div>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">01:00 – 02:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Lunch</span>
                        </div>
                    </div>
                    <div class="schedule-item highlight">
                        <div class="time-badge">02:30 – 05:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Presentation & group sharing session</span>
                            <div class="activity-desc">Review your best shots and learn from others</div>
                        </div>
                    </div>
                    <div class="schedule-item highlight">
                        <div class="time-badge">05:30 – 09:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Jeep buffer safari with Hi-Tea</span>
                            <div class="activity-desc">Night safari & macro photography in Paraswani & Jamantdev buffer zones</div>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">09:00 PM</div>
                        <div class="activity">
                            <span class="activity-title">Dinner</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Day 4 -->
        <div class="itinerary-day">
            <div class="day-header">
                <div class="day-number"></div>
                <div class="day-title">
                    <h3>Day-4</h3>
                    <div class="day-date">stay tuned for dates</div>
                </div>
            </div>
            <div class="day-content reverse">
                <div class="day-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos07.jpg" alt="Award ceremony">
                    <div class="image-caption">Celebrating your achievements</div>
                </div>
                <div class="day-schedule">
                    <div class="schedule-item">
                        <div class="time-badge">Morning</div>
                        <div class="activity">
                            <span class="activity-title">Breakfast</span>
                        </div>
                    </div>
                    <div class="schedule-item">
                        <div class="time-badge">11:00 AM</div>
                        <div class="activity">
                            <span class="activity-title">Check-out</span>
                        </div>
                    </div>
                    <div class="schedule-item highlight">
                        <div class="time-badge">11:30 – 12:30 PM</div>
                        <div class="activity">
                            <span class="activity-title">Award ceremony with certificates and mementos</span>
                            <div class="activity-desc">Celebrate your achievements and new skills</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Itinerary Styles */
    .itinerary {
        padding: 80px 0;
        background-color: #f9f9f9;
    }
    
    .subtitle {
        font-size: 1.2rem;
        color: #555;
        margin-bottom: 40px;
        font-weight: 300;
        letter-spacing: 0.5px;
    }
    
    .itinerary-day {
        background-color: rgb(7 37 47);
        border-radius: 8px;
        padding: 30px;
        margin-bottom: 40px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        overflow: hidden;
        border-left: 4px solid #8aaf88;
    }
    
    .day-header {
        display: flex;
        align-items: flex-start;
        margin-bottom: 25px;
    }
    
    .day-number {
        font-size: 2.8rem;
        font-weight: 700;
        color: #8aaf88;
        margin-right: 20px;
        line-height: 1;
    }
    
    .day-title {
        flex: 1;
    }
    
    .day-header h3 {
        margin: 5px 0 0 0;
        color: #fff;
        font-size: 1.8rem;
    }
    
    .day-date {
        color: #fff;
        font-size: 0.95rem;
        margin-top: 5px;
    }
    
    .day-content {
        display: flex;
        gap: 30px;
    }
    
    .day-content.reverse {
        flex-direction: row-reverse;
    }
    
    .day-image {
        flex: 1;
        border-radius: 6px;
        overflow: hidden;
        position: relative;
        min-height: 350px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    
    .day-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .day-image:hover img {
        transform: scale(1.03);
    }
    
    .image-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.7));
        color: white;
        padding: 15px;
        font-size: 0.95rem;
    }
    
    .day-schedule {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .schedule-item {
        padding: 18px 20px;
        border-radius: 6px;
        background-color: #fdfdfd;
        border: 1px solid #eee;
        transition: all 0.3s ease;
    }
    
    .schedule-item:hover {
        border-color: #ddd;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
    
    .schedule-item.highlight {
        background-color: #f8f9f5;
        border-left: 3px solid #8aaf88;
    }
    
    .time-badge {
        display: inline-block;
        background-color: #07252f;
        color: white;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 0.85rem;
        margin-bottom: 8px;
        font-weight: 500;
    }
    
    .activity-title {
        font-weight: 600;
        color: #333;
        display: block;
        margin-bottom: 5px;
        font-size: 1.1rem;
    }
    
    .activity-desc {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.5;
        margin-top: 8px;
    }
    
    @media (max-width: 768px) {
        .day-content {
            flex-direction: column;
        }
        
        .day-image {
            min-height: 250px;
        }
        
        .day-number {
            font-size: 2.2rem;
        }
        
        .day-header h3 {
            font-size: 1.5rem;
        }
    }
</style>

    
    <!-- Skills Section -->
    <section id="Outcomes" class="skills" id="skills">
    <div class="container">
        <h2 >What You'll <span class="highlight">Learn</span></h2>
        <p class="section-subtitle">Master the art of macro photography with our comprehensive curriculum</p>
        
        <div class="skills-grid">
            <!-- Skill 1 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos08.jpg" alt="Macro Techniques">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Close-UpTechniques</h3>
                    <p>Learn how to capture tiny subjects — insects,
flowers, textures — in stunning detail with sharp
focus.</p>
                </div>
            </div>
            
            <!-- Skill 2 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos013.jpg" alt="Lighting Mastery">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Lightingskills </h3>
                    <p>Understand how to use natural light and flash
effectively, and how to control shadows and
highlights for perfect exposure.
</p>
                </div>
            </div>
            
            <!-- Skill 3 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos012.jpg" alt="Focus & Depth">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Depth offield</h3>
                    <p>Master the art of keeping your subject sharp while
beautifully blurring the background (bokeh),
especially when working with low apertures.</p>
                </div>
            </div>
            
            <!-- Skill 4 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos011.jpg" alt="Artistic Composition">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Composition and Framing</h3>
                    <p>Learn how to tell a visual story — position your
subject, play with angles, and balance elements
for powerful frames.</p>
                </div>
            </div>
            
            <!-- Skill 5 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos04.jpg" alt="Field Observation">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>PostProduction</h3>
                    <p>Refine your shots with thoughtful adjustments
that enhance clarity, mood, and intention — while
staying true to the moment.
</p>
                </div>
            </div>
            
            <!-- Skill 6 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos09.jpg" alt="Post-Processing">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>EcologicalUnderstanding</h3>
                    <p>Go beyond the lens — understand the behavior,
habitat, and role of your subjects to photograph
them ethically and responsibly.
</p>
                </div>
            </div>
            
            <!-- Skill 7 -->
           <!--  <div class="skill-card">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Ecosystem Awareness">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Ecosystem Awareness</h3>
                    <p>Understand the crucial role of insects and biodiversity in our environment.</p>
                </div>
            </div> -->
            
            <!-- Skill 8 -->
            <!-- <div class="skill-card">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Ethical Practices">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Ethical Practices</h3>
                    <p>Learn responsible field techniques to minimize your impact on nature.</p>
                </div>
            </div> -->
        </div>
    </div>
</section>

<style>
.skills {
    padding: 80px 0;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
    position: relative;
    overflow: hidden;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 1;
}

.section-title {
    text-align: center;
    font-size: 2.5rem;
    margin-bottom: 15px;
    color: #2c3e50;
    font-weight: 700;
    position: relative;
}

.section-title .highlight {
    color: #07252f;
    position: relative;
}

.section-title .highlight::after {
    content: "";
    position: absolute;
    bottom: 5px;
    left: 0;
    width: 100%;
    height: 8px;
    background: rgba(52, 152, 219, 0.3);
    z-index: -1;
}

.section-subtitle {
    text-align: center;
    color: #7f8c8d;
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto 50px;
    line-height: 1.6;
}

.skills-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.skill-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
}

.skill-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.card-image {
    height: 180px;
    position: relative;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.skill-card:hover .card-image img {
    transform: scale(1.1);
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.3));
}

.card-content {
    padding: 25px;
    position: relative;
    text-align: center;
}

.skill-card h3 {
    font-size: 1.3rem;
    margin-bottom: 15px;
    color: #2c3e50;
    position: relative;
    padding-bottom: 10px;
}

.skill-card h3::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 2px;
    background: #3498db;
}

.skill-card p {
    color: #7f8c8d;
    line-height: 1.6;
    font-size: 0.95rem;
    margin-bottom: 0;
}

/* Responsive Design */
@media (max-width: 992px) {
    .skills-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .section-title {
        font-size: 2rem;
    }
    
    .skills-grid {
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }
    
    .card-image {
        height: 160px;
    }
}

@media (max-width: 576px) {
    .skills {
        padding: 60px 0;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .section-subtitle {
        font-size: 1rem;
        margin-bottom: 30px;
    }
    
    .skills-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
        margin: 0 auto;
    }
}
</style>
       <!-- Skills Section close -->
   
    <!-- Pricing Section -->

    <div id="tariff" class="pricing-section">
      <h2 style="color:#07252f;">Charges for the
workshop</h2>
    <div class="pricing-cards">

        <!-- Double Occupancy Card -->
        <div class="pricing-card">
            <div class="pricing-header">
                <i class="fas fa-user-friends"></i>
                <h3>Double Occupancy</h3>
                <div class="price-tag">₹21,500/-</div>
            </div>
            <div class="pricing-features">
                <p><i class="fas fa-check"></i> Shared Room</p>
                <p><i class="fas fa-check"></i> All Meals Included</p>
                <p><i class="fas fa-check"></i> Full Workshop Access</p>
                <p><i class="fas fa-check"></i> Photography Guidance</p>
            </div>
            <a href="#booking" class="btn pricing-btn">
                <i class="fas fa-calendar-alt"></i> Reserve Now
            </a>
        </div>
        
        <!-- Single Occupancy Card -->
        <div class="pricing-card featured">
            <div class="pricing-badge">Most Popular</div>
            <div class="pricing-header">
                <i class="fas fa-user"></i>
                <h3>Single Occupancy</h3>
                <div class="price-tag">₹27,500/-</div>
            </div>
            <div class="pricing-features">
                <p><i class="fas fa-check"></i> Private Room</p>
                <p><i class="fas fa-check"></i> All Meals Included</p>
                <p><i class="fas fa-check"></i> Full Workshop Access</p>
                <p><i class="fas fa-check"></i> One-on-One Mentoring</p>
            </div>
            <a href="#booking" class="btn pricing-btn">
                <i class="fas fa-calendar-alt"></i> Reserve Now
            </a>
        </div>
    </div>
</div>

<style>
.pricing-section {
    padding: 50px 20px;
    background-color: white;
}

.pricing-cards {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
    max-width: 1000px;
    margin: 0 auto;
}

.pricing-card {
    background: white;
    border-radius: 8px;
    padding: 30px;
    width: 100%;
    max-width: 350px;
    box-shadow: 0 5px 15px rgba(7, 37, 47, 0.1);
    border: 1px solid rgba(7, 37, 47, 0.1);
    position: relative;
    transition: all 0.3s ease;
}

.pricing-card.featured {
    border: 2px solid #07252f;
    transform: scale(1.02);
}

.pricing-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(7, 37, 47, 0.15);
}

.pricing-badge {
    position: absolute;
    top: -12px;
    right: 20px;
    background: #07252f;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
    text-transform: uppercase;
}

.pricing-header {
    text-align: center;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 20px;
}

.pricing-header::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 2px;
    background: #07252f;
}

.pricing-header i {
    font-size: 2.2rem;
    color: #07252f;
    margin-bottom: 15px;
}

.pricing-header h3 {
    color: #07252f;
    margin-bottom: 10px;
    font-size: 1.4rem;
    font-weight: 600;
}

.price-tag {
    font-size: 1.8rem;
    font-weight: bold;
    color: #07252f;
    margin-top: 5px;
}

.pricing-features {
    margin: 25px 0;
}

.pricing-features p {
    color: #555;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.95rem;
}

.pricing-features i {
    color: #07252f;
    font-size: 0.9rem;
}

.pricing-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 12px;
    background: #07252f;
    color: white;
    border: none;
    border-radius: 4px;
    font-weight: 500;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
}

.pricing-btn:hover {
    background: rgba(7, 37, 47, 0.9);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(7, 37, 47, 0.2);
}

.pricing-btn i {
    font-size: 1rem;
}

@media (max-width: 768px) {
    .pricing-cards {
        flex-direction: column;
        align-items: center;
    }
    
    .pricing-card.featured {
        transform: none;
    }
    
    .pricing-card {
        max-width: 100%;
    }
}
</style>

 <!-- ---------new section ---------- -->
 <section id="Naturalist" class="about" id="about">
        <div class="container">
            <h2>Harendraji Sahu</h2>
            <p class="section-subtitle">Naturalist, Pandav Hotels</p>
            
            <div class="about-content">
                <div class="about-text">
                    <p>At Pandav Hotels, our experiences are only as rich as the people who lead them, and Harendraji brings the forest to life. As a naturalist with over two years at Pandav, he doesn't just point out wildlife; he tells the stories of the land, the leaves, and every sound between the trees. His passion for nature is not just visible, it’s contagious.<br>

What makes him unforgettable isn’t just what he knows, but what he believes: that we are guests in the wild, not JUST spectators.
</p>
                    <p><b>Why guests remember Harendraji:</b>
 <br><ul>
  <li>Turns every safari into a mindful, immersive experience</li>
  <li>Deeply knowledgeable about the flora and fauna of Satpura</li>
  <li>Encourages guests to respect the forest — silence, no plastic, no disturbance</li>
  <li>Captures nature through photography when not guiding</li>
  <li>Inspires guests to feel the forest, not just see it</li>
</ul><br>At Pandav Hotels, we’re proud to build a team culture rooted in passion, purpose, and respect, both for people and for the planet. Harendraji embodies that spirit in every journey he leads.
</p>
                   <a style="color:#4a6f28" href="https://www.instagram.com/harendra.sahu17/?igsh=NGd0enR4ajJzZDIz#" target="_blank"><i class="fab fa-instagram"></i> &nbsp;Harendraji Sahu</a>
                </div>
                <div class="about-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos01.jpg" class="d-block w-100" alt="Corporate Event">
                </div>
            </div>
        </div>
    </section>
<!-- ---------new section close ---------- -->
    
    <!-- What to Bring Section -->
    <section id="Bringables" class="packing-list">
    <h2  >Special Requirements for
Participants</h2>
    <div class="packing-list__grid">
        <div class="packing-list__item">
            <i class="fas fa-umbrella" aria-hidden="true"></i>
            <span>Raincoat or umbrella</span>
        </div>
        <div class="packing-list__item">
            <i class="fas fa-wine-bottle" aria-hidden="true"></i>
            <span>Water bottle</span>
        </div>
        <div class="packing-list__item">
            <i class="fas fa-camera" aria-hidden="true"></i>
            <span>Camera, macro lens, protection cover</span>
        </div>
        <div class="packing-list__item">
            <i class="fas fa-pills" aria-hidden="true"></i>
            <span>Snacks, medicines</span>
        </div>
        <div class="packing-list__item">
            <i class="fas fa-lightbulb" aria-hidden="true"></i>
            <span>Torch with spare batteries</span>
        </div>
        <div class="packing-list__item">
            <i class="fas fa-shoe-prints" aria-hidden="true"></i>
            <span>Sturdy walking shoes</span>
        </div>
        <div class="packing-list__item">
            <i class="fas fa-hat-cowboy" aria-hidden="true"></i>
            <span>Cap, towel, mask</span>
        </div>
        <div class="packing-list__item">
            <i class="fas fa-ban" aria-hidden="true"></i>
            <span>Note: Alcohol is strictly not allowed during the workshop.</span>
        </div>
    </div>
</section>

<style>
    .packing-list {
        max-width: 800px;
        margin: 2rem auto;
        padding: 2rem;
        background: #f8f9fa;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .packing-list__title {
        margin: 0 0 1.5rem 0;
        color: #2c3e50;
        font-size: 1.8rem;
        text-align: center;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .packing-list__title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: #3498db;
    }

    .packing-list__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.2rem;
    }

    .packing-list__item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.8rem 1rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .packing-list__item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .packing-list__item i {
        color: #32585e;
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }

    .packing-list__item span {
        color: #32585e;
        font-size: 1rem;
    }

    @media (max-width: 600px) {
        .packing-list__grid {
            grid-template-columns: 1fr;
        }
        
        .packing-list {
            padding: 1.5rem;
            margin: 1rem;
        }
    }
</style>
    
    <!-- Gallery Section -->
    <section class="skills" id="skills">
    <div class="container">
        <h2 id="gallary">Gallery</h2>
        <p class="section-subtitle">Master the art of macro photography with our comprehensive curriculum</p>
        
        <div class="skills-grid">
            <!-- Skill 1 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos012.jpg" alt="Macro Techniques">
                    <div class="image-overlay"></div>
                </div>
               
            </div>
            
            <!-- Skill 2 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos04.jpg" alt="Lighting Mastery">
                    <div class="image-overlay"></div>
                </div>
              
            </div>
            
            <!-- Skill 3 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos05.jpg" alt="Focus & Depth">
                    <div class="image-overlay"></div>
                </div>
              
            </div>
            
            <!-- Skill 4 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos06.jpg" alt="Artistic Composition">
                    <div class="image-overlay"></div>
                </div>
                
            </div>
            
            <!-- Skill 5 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos08.jpg" alt="Field Observation">
                    <div class="image-overlay"></div>
                </div>
               

            </div>
            
            <!-- Skill 6 -->
            <div class="skill-card">
                <div class="card-image">
                    <img src="https://pandavhotels.com/web_components/images/pandav-photos09.jpg" alt="Post-Processing">
                    <div class="image-overlay"></div>
                </div>
               

            </div>
            
            <!-- Skill 7 -->
           <!--  <div class="skill-card">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Ecosystem Awareness">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Ecosystem Awareness</h3>
                    <p>Understand the crucial role of insects and biodiversity in our environment.</p>
                </div>
            </div> -->
            
            <!-- Skill 8 -->
            <!-- <div class="skill-card">
                <div class="card-image">
                    <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Ethical Practices">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <h3>Ethical Practices</h3>
                    <p>Learn responsible field techniques to minimize your impact on nature.</p>
                </div>
            </div> -->
        </div>
    </div>
</section>


    
    <!-- CTA Section -->
    <section class="cta" id="booking">
        <div class="container">
            <h2>Ready to dive into the wild side of nature?</h2>
            <p>Reserve your spot today and explore a world that's often overlooked but never less fascinating. Only 20 spots available for this exclusive workshop.</p>
            <div class="cta-buttons">
                <a href="https://wa.me/917470974444" class="btn btn-whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
                <a href="tel:+917470974444" class="btn btn-call"><i class="fas fa-phone"></i> Call +91 74709 74444</a>
                <a href="http://www.pandavhotels.com" class="btn">Visit Website</a>
            </div>
        </div>
    </section>
    
    

</section>








