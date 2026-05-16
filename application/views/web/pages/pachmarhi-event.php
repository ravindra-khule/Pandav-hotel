<!--<img src="<?php echo base_url(); ?>web_components/images/events-banner.webp" class="w-100" alt="Events at Madhai & Pachmarhi">-->

<img src="https://pandavhotels.com/web_components/images/bannerimagepchmarhi.jpg" class="w-100" alt="About Us - Pachmarhi scenery">
   

<section id="breadcrumb"><div class="container"><div class="row"><div class="col-md-12"><ol class="breadcrumb">

    <li><a href="<?php echo base_url(); ?>"><i class="fa fa-home" aria-hidden="true"></i></a></li>

  <li><a href="<?php echo base_url(); ?>events">Events</a></li>

  </ol>   </div>  

</div></div></section>



<style>
    
    
    .hero-section {
      background: linear-gradient(rgba(0, 0, 0, 0.5), url('<?php echo base_url(); ?>web_components/images/pandav-events.webp') no-repeat center center;
      background-size: cover;
      color: white;
      padding: 100px 0;
      position: relative;
    }
    
    .green-bg {
      background-color: var(--primary-green);
      color: white;
      position: relative;
      overflow: hidden;
    }
    
    .green-bg::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://images.unsplash.com/photo-1476231682828-37e571bc172f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80') no-repeat center center;
      background-size: cover;
      opacity: 0.1;
    }
    
    .green-text { color: var(--primary-green); }
    .golden-text { color: var(--gold); }
    
    .card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
    }
    
    .feature-icon {
      font-size: 2.5rem;
      margin-bottom: 1rem;
      color: var(--primary-green);
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: var(--primary-green);
      border-radius: 50%;
      padding: 15px;
    }
    
    .price-table th {
      background-color: var(--primary-green);
      color: white;
    }
    
    .price-table tr:nth-child(even) {
      background-color: #f8f9fa;
    }
    
    .contact-icon {
      width: 50px;
      height: 50px;
      background-color: var(--light-green);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
    }
    
    .section-title {
      position: relative;
      margin-bottom: 3rem;
    }
    
    .section-title:after {
      content: "";
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--gold);
    }
    
    .btn-primary {
      background-color: var(--primary-green);
      border-color: var(--primary-green);
    }
    
    .btn-outline-primary {
      color: var(--primary-green);
      border-color: var(--primary-green);
    }
    
    .btn-outline-primary:hover {
      background-color: var(--primary-green);
    }
  </style>


<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 mx-auto text-center"><br>
        <h1 class="display-3  mb-4" style="color:#134c49">Host Your Next Event in Nature</h1>
        <p class="lead mb-5">Whether you're planning an education Event, a business workshop, a joyous celebration, or a social gathering, Pandav Retreat offers the perfect blend of tranquility, professionalism, and fun amidst lush green surroundings</p>
       <a href="#contact" class="btn btn-success btn-lg px-4 me-3" style="background-color: #134c49; color: white;">Plan Your Event</a>
<a href="#packages" class="btn btn-outline-success btn-lg px-4" style="border-color: #134c49; color: #2e7d32;">View Packages</a>
      </div>
    </div>
  </div>
</section><br><br>

<!-- Event Types -->
<section class="py-5 green-bg">
  <div class="container position-relative">
    <div class="section-title text-center">
      <h2 class="text-white mb-4" style="font-size:48px">Types of Events We Host</h2>
      <!-- <p class="lead text-light">From corporate retreats to joyful celebrations</p> -->
    </div>
    
    <div class="row g-4">
      <!-- ----------------------------- -->
      <div class="col-md-12 col-lg-6">
        <div class="card h-100 border-0 shadow card-hover">
    <div id="carousel11" class="carousel slide shadow-lg rounded-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded-3">
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events.webp" class="d-block w-100" alt="Event at Gourissa Resort"></div>
            <div class="carousel-item active"><img src="https://pandavhotels.com/web_components/images/pandav-events1.webp" class="d-block w-100" alt="Corporate Event"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events2.webp" class="d-block w-100" alt="Celebration"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events3.webp" class="d-block w-100" alt="Workshop"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events4.webp" class="d-block w-100" alt="Social Gathering"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel11" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel11" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
          <div class="card-body text-center p-4">
           <i class="fas fa-graduation-cap feature-icon"></i>
            <h4>Educational Events</h4>
            <p>Student camps, workshops, training sessions with nature's inspiration</p>
          </div>
        </div>
      </div>
      <!-- --------------------------------------- -->
      
      <div class="col-md-12 col-lg-6">
        <div class="card h-100 border-0 shadow card-hover">
           <div id="carousel22" class="carousel slide shadow-lg rounded-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded-3">
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/BusinessEventspachmarhi.jpg" class="d-block w-100" alt="Event at Gourissa Resort"></div>
            <div class="carousel-item active"><img src="https://pandavhotels.com/web_components/images/BusinessEventspachmarhi.jpg" class="d-block w-100" alt="Corporate Event"></div>
            <!-- <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events2.webp" class="d-block w-100" alt="Celebration"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events3.webp" class="d-block w-100" alt="Workshop"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events4.webp" class="d-block w-100" alt="Social Gathering"></div>
 -->          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel22" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel22" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
          <div class="card-body text-center p-4">
            <i class="fas fa-briefcase feature-icon"></i>
            <h4>Business Events</h4>
            <p>Corporate meetings, team-building, offsites that boost creativity</p>
          </div>
        </div>
      </div>
      
     
    </div>

    <!-- ----------2nd row-------------------------- -->
    <div class="row g-4" style ="padding-top: 23px;">
     <div class="col-md-12 col-lg-6">
        <div class="card h-100 border-0 shadow card-hover">
           <div id="carousel33" class="carousel slide shadow-lg rounded-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded-3">
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/Memorylaneescapepachmarhi1.jpg" class="d-block w-100" alt="Event at Gourissa Resort"></div>
            <div class="carousel-item active"><img src="https://pandavhotels.com/web_components/images/Memorylaneescapepachmarhi2.jpg" class="d-block w-100" alt="Corporate Event"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/Memorylaneescapepachmarhi3.jpg" class="d-block w-100" alt="Celebration"></div>
           <!--  <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events3.webp" class="d-block w-100" alt="Workshop"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events4.webp" class="d-block w-100" alt="Social Gathering"></div> -->
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel33" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel33" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
          <div class="card-body text-center p-4">
            <i class="fas fa-glass-cheers feature-icon"></i>
            <h4>Memory lane escape</h4>
            <p>Birthdays, anniversaries, family gatherings in scenic surroundings</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-12 col-lg-6">
        <div class="card h-100 border-0 shadow card-hover">
           <div id="carousel44" class="carousel slide shadow-lg rounded-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded-3">
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/Wellbeinggetawaypachmarhi4.jpg" class="d-block w-100" alt="Event at Gourissa Resort"></div>
            <div class="carousel-item active"><img src="https://pandavhotels.com/web_components/images/Wellbeinggetawaypachmarhi3.jpg" class="d-block w-100" alt="Corporate Event"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/Wellbeinggetawaypachmarhi2.jpg" class="d-block w-100" alt="Celebration"></div>
            <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/Wellbeinggetawaypachmarhi1.jpg" class="d-block w-100" alt="Workshop"></div>
            <!-- <div class="carousel-item"><img src="https://pandavhotels.com/web_components/images/pandav-events4.webp" class="d-block w-100" alt="Social Gathering"></div> -->
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel44" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel44" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
          <div class="card-body text-center p-4">
            <i class="fas fa-users feature-icon"></i>
            <h4>Well being get away</h4>
            <p>Community events, reunions, wellness camps that reconnect</p>
          </div>
        </div>
      </div>
    </div>

     <!-- ----------2nd row end-------------------------- -->
  </div>
</section>

<!-- Why Choose Us -->
<section class="py-5" id="about-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="section-title">
          <h2 class="green-text" style="font-size:48px">Why Choose Us?</h2>
        </div>
        
        <div class="d-flex mb-4">
          <div class="me-3 text-success">
            
          </div>
          <div>
            <!-- <h5>Immersive Natural Setting</h5> -->
            <p class="text-muted">Work—and breathe—amid Pachmarhi’s mist‑draped Satpura hills. At Peace Work a Peaceful Nature, we host compact student workshops, faculty development days, and corporate retreats where learning pairs with wellbeing. Between sessions in eco‑friendly venues overlooking waterfalls and ancient sandstone caves, guests recharge through nature walks, pottery, bonfires, stargazing under India’s first Biosphere Reserve sky, and friendly outdoor games. The result: sharper focus, stronger bonds, and ideas as fresh as the forest air.</p>
          </div>
        </div>
        
        <!-- <div class="d-flex mb-4">
          <div class="me-3 text-success">
            <i class="fas fa-check-circle fa-2x"></i>
          </div>
          <div>
            <h5>Professional Facilities</h5>
            <p class="text-muted">Fully equipped spaces for training, conferences, and workshops</p>
          </div>
        </div> -->
        
        <!-- <div class="d-flex mb-4">
          <div class="me-3 text-success">
            <i class="fas fa-check-circle fa-2x"></i>
          </div>
          <div>
            <h5>Unique Activities</h5>
            <p class="text-muted">Stargazing, pottery, nature walks, and more to enrich your experience</p>
          </div>
        </div> -->
        
       <!--  <div class="d-flex">
          <div class="me-3 text-success">
            <i class="fas fa-check-circle fa-2x"></i>
          </div>
          <div>
            <h5>Customizable Packages</h5>
            <p class="text-muted">Tailored solutions for groups of all sizes and needs</p>
          </div>
        </div> -->
      </div>
      
      <div class="col-lg-6">
        <div id="carousel4" class="carousel slide shadow-lg rounded-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded-3">
            <div class="carousel-item active"><img src="<?php echo base_url(); ?>web_components/images/pandav-events.webp" class="d-block w-100" alt="Event at Gourissa Resort"></div>
            <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/pandav-events1.webp" class="d-block w-100" alt="Corporate Event"></div>
            <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/pandav-events2.webp" class="d-block w-100" alt="Celebration"></div>
            <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/pandav-events3.webp" class="d-block w-100" alt="Workshop"></div>
            <div class="carousel-item"><img src="<?php echo base_url(); ?>web_components/images/pandav-events4.webp" class="d-block w-100" alt="Social Gathering"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carousel4" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carousel4" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Packages -->
<section class="py-5 bg-light" id="packages">
  <div class="container">
    <div class="section-title text-center">
      <h2 class="green-text" style="font-size:48px">Pachmarhi Experience Packages</h2>
      <p class="lead">All-inclusive options for your perfect getaway</p>
    </div>
    
    <div class="table-responsive">
  <table class="table price-table table-bordered">
    <thead>
      <tr>
        <th>Inclusion</th>
        <th>Day Visit</th>
        <th>1 Night</th>
        <th>2 Nights</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>Stay + Meals</td><td>₹1,200</td><td>₹3,000</td><td>₹6,000</td></tr>
      <tr><td>Non Forest Gypsy</td><td>₹500</td><td>₹600</td><td>₹500</td></tr>
      <tr><td>Forest Gypsy</td><td>₹550</td><td>₹550</td><td>₹550</td></tr>
     
      <tr><td>Stargazing</td><td>₹700</td><td>₹700</td><td>₹700</td></tr>
      <tr><td>Top Hill High Tea</td><td>Complimentary</td><td>Complimentary</td><td>Complimentary</td></tr>
     
      <tr><td>Jacuzzi</td><td>Complimentary</td><td>Complimentary</td><td>Complimentary</td></tr>
     
      <tr class="table-success"><td><b>Total Cost</b></td><td><b>₹2,950</b></td><td><b>₹4,750</b></td><td><b>₹7,750</b></td></tr>
    </tbody>
  </table>
</div>


 <div class="row mt-4">
      <div class="col-md-6">
        <div class="alert alert-success">
          <h5><i class="fas fa-info-circle me-2"></i> Additional Services</h5>

          <ul class="mb-0">
             <li style="list-style-type:  disc;">The meals provided,
i.e., Breakfast, Lunch, and Dinner.</li>
            <li style="list-style-type:  disc;">Conference Hall: ₹25,000 (includes pen, notepad, mic, water bottle)</li>
            <li style="list-style-type:  disc;">Sound System: ₹15,000</li>
            <li style="list-style-type:  disc;">Conference Hall size - 1250 sq ft</li>
            
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="alert alert-success">
          <h5><i class="fas fa-star me-2"></i> Package Notes</h5>
          <ul class="mb-0">
            <li style="list-style-type:  disc;">All rates include applicable taxes</li>
            <li style="list-style-type:  disc;">Marked activities are optional add-ons</li>
            <li style="list-style-type:  disc;">Custom packages available on request</li>
            <li style="list-style-type:  disc;">A minimum of 30 guests is required to host this event.</li>
            <li style="list-style-type:  disc;">50 person sitting space available</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Experience -->
<section class="py-5">
  <div class="container">
    <div class="section-title text-center">
      <h2 class="golden-text" style="font-size:48px">Create, Connect & Celebrate</h2>
      <p class="lead">Let your team or group experience growth, relaxation, and joy — all in one place. Our events are crafted to make every moment meaningful and memorable.</p>
    </div>
    
    
  </div>
</section>

<!-- Contact -->
<section class="py-5 bg-light" id="contact">
  <div class="container">
    <div class="row">
      <div class="col-lg-5 mb-4 mb-lg-0">
        <div class="section-title">
          <h2 class=" green-text" style="font-size:48px">Let's Plan Your Event</h2>
        </div>
        
        <div class="d-flex align-items-start mb-4">
          <div class="contact-icon">
            <i class="fas fa-phone-alt text-white"></i>
          </div>
          <div>
            <h4>Call Us</h4>
            <a style ="color:#d0a737" href="tel:++91 72230 32222" class="text-decoration-none h5"> +91 72230 32222</a>
          </div>
        </div>
        
        <div class="d-flex align-items-start mb-4">
          <div class="contact-icon">
            <i class="fas fa-envelope text-white"></i>
          </div>
          <div>
            <h4>Email Us</h4>
            <a style ="color:#d0a737" href="mailto:reservations@pandavhotels.com" class="text-decoration-none h5">reservations@pandavhotels.com</a>
          </div>
        </div>
        
        <div class="d-flex align-items-start">
          <div class="contact-icon">
            <i class="fas fa-map-marker-alt text-white"></i>
          </div>
          <div>
            <h4>Visit Us</h4>
            <p class="mb-0">Pandav Retreat<br></p>
          </div>
        </div>
      </div>
      
      <div class="col-lg-7">
        <div class="ratio ratio-16x9 shadow rounded overflow-hidden">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3686.86404108076!2d78.4262621!3d22.4717429!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x397e3b6444c55c8b%3A0x3875734fc9df3ab9!2sPandav%20Retreat!5e0!3m2!1sen!2sin!4v1747829097051!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>








