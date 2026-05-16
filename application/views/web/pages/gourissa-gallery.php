<section id="breadcrumb"><div class="container"><div class="row"><div class="col-md-12"><ol class="breadcrumb">
    <li><a href="<?php echo base_url(); ?>"><i class="fa fa-home" aria-hidden="true"></i></a></li>
    <li><a href="<?php echo base_url(); ?>pandav-retreat-tarrif">Gourissa Gallery</a></li>
  </ol>     </div>  
</div></div></section>

<style>
       
    h5 {
        font-size: 2rem; /* Responsive font size */
        text-align: center; /* Center align on smaller screens */
        font-weight: 700;
        margin-bottom: 20px;
    }
    .container {
        max-width: 100%;
        padding: 20px;
    }
    .row-container {
        display: flex;
        flex-wrap: wrap;
        gap: 36px;
        justify-content: center;
        margin-bottom: 40px;
    }
    .card {
         background-color: #ffff;
        color: white;
        border: 2px solid whitesmoke;
        text-align: center;
        border-radius: 10px;
        overflow: hidden;
        width: 100%; /* Full width on small screens */
        margin-bottom: 20px; /* Spacing between cards */
    }
    @media (min-width: 576px) {
        .card {
            width: 48%; /* Two cards per row on tablets */
        }
    }
    @media (min-width: 992px) {
        .card {
            width: 30%; /* Three cards per row on desktops */
        }
    }
    .card img {
        width: 100%;
        height: 200px; /* Adjust height for smaller screens */
        object-fit: cover;
        border-bottom: 2px solid white;

    }
    @media (min-width: 768px) {
        .card img {
            height: 300px; /* Larger height for larger screens */
        }
    }
    .card h3 {
        font-size: 25px; /* Responsive font size */
        margin: 2px 0;
        color: #D4AF37;
    }
    .button {
        display: inline-block;
        padding: 10px 15px;
        margin-bottom: 20px;
        background-color: #134c49;
        color: #204B40;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
    }

    button.btn.btn-primary:hover {
background: #d0a737;
}



    .btn-primary {
color: #fff;
background-color: #0f5132;
border-color: #cea637;
}
    .btn-primary {
        width: auto;
        margin: 10px auto; /* Center button */
        --bs-btn-bg: #e4d6ad;
        --bs-btn-border-color: #60bd1d;
        --bs-btn-hover-color: #134c49;
        --bs-btn-hover-bg: #134c49;
        --bs-btn-hover-border-color: #6c757d;
    }
    .modal-content {
        background-color: #204B40;
        color: white;
    }
    .modal-body img {
        width: 100%;
        height: auto;
        border-radius: 5px;
        margin-bottom: 10px;
        border: 1px solid #fff;
    }
    .modal-header  {
        border-bottom: 1px solid #134c49;}
    

.modal-lg, .modal-xl {
max-width: 1230px; /* Set max width for large screens */
width: 90%; /* Ensure responsiveness on smaller screens */
}

@media (max-width: 1400px) {
.modal-lg, .modal-xl {
    max-width: 90%; /* Adjust width for medium screens */
}
}

@media (max-width: 768px) {
.modal-lg, .modal-xl {
    max-width: 95%; /* Adjust width for tablets */
}
}

@media (max-width: 576px) {
.modal-lg, .modal-xl {
    max-width: 100%; /* Full width for mobile */
    padding: 10px; /* Add some padding */
}
}


</style>

<section class="p70">
<div class="row">
<!-- -----------------------------new gallary add gorisa------------------------------ -->
<div class="col-md-12" style="padding-top: 30px; padding-bottom: 30px;">


<section class="p70 green-bg " id="gallery-2">
<div class="container-fluid container-fluid1"><div class="row">
<div class="col-sm-12"><div class="section-title text-center"><h2 class=" white-text">Gourissa Resort</h2>
    <p class="white-text">Experience the irresistible allure of our stunning visuals that will leave you with an insatiable desire to come and stay with us.</p></div>

    <div class="container">
        <!-- First Row -->
        <div class="row-container">
              <!-- Card 33 -->
            <div class="card">
                <img src="web_components/images/gourisaflagship333.jpg" alt="Lehar-sa Experience">
                <h3>  Lake View Room </h3>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal33">View More</button>
            </div>
            <!-- Card 31 -->
            <div class="card">
                <img src="web_components/images/gourisaflagship331.jpg" alt="Lehar-sa Experience">
                <h3>Bamboo Cottage Room</h3>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal31">View More</button>
            </div>

             <!-- Card 35 -->
            <div class="card">
                <img src="web_components/images/gourisaflagship335.jpg" alt="Lehar-sa Experience">
                <h3>Pine Cottage Room</h3>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal34">View More</button>
            </div>

    
        </div>

        <!-- Second Row -->
        <div class="row-container">
            <!-- Card 32 -->
            <div class="card">
                <img src="web_components/images/gourisaflagship332.jpg" alt="Lehar-sa Experience">
                <h3>  Facade, Pool</h3>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal32">View More</button>
            </div>

            <!-- Card 34 -->
            <div class="card">
                <img src="web_components/images/gourisaflagship334.jpg" alt="Lehar-sa Experience">
                <h3> Restaurant</h3>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modal35">View More</button>
            </div>
           
        </div>
    </div>


    <!-- Modals for Multiple Images -->
    <!-- Modal 31 -->
    <div class="modal fade" id="modal31" tabindex="-1" aria-labelledby="modal31Label1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal31Label1">Bamboo Cottage Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model31.jpg" alt="Image 1">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model32.jpg" alt="Image 2">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model33.jpg" alt="Image 3">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model34.jpg" alt="Image 4">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model35.jpg" alt="Image 5">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model36.jpg" alt="Image 6">
                        </div>
                         <div class="col-md-4 col-6">
                            <img src="web_components/images/model37.jpg" alt="Image 7">
                        </div>
                         <div class="col-md-4 col-6">
                            <img src="web_components/images/model38.jpg" alt="Image 8">
                        </div>
                         <div class="col-md-4 col-6">
                            <img src="web_components/images/model39.jpg" alt="Image 9">
                        </div>
                        
                        <!-- Add more images as needed -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 32 -->
    <div class="modal fade" id="modal32" tabindex="-1" aria-labelledby="modal32Label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal32Label"> Facade, Pool</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model311.jpg" alt="Image 4">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model312.jpg" alt="Image 5">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model313.jpg" alt="Image 6">
                        </div>

                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model314.jpg" alt="Image 4">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model315.jpg" alt="Image 5">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model316.jpg" alt="Image 6">
                        </div>

                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model317.jpg" alt="Image 4">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model318.jpg" alt="Image 5">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model319.jpg" alt="Image 6">
                        </div>
                                               
                        <!-- Add more images as needed -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 33 -->
    <div class="modal fade" id="modal33" tabindex="-1" aria-labelledby="modal33Label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal33Label"> Lake View Room
</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model331.jpg" alt="Image 7">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model332.jpg" alt="Image 8">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model333.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model334.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model335.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model336.jpg" alt="Image 9">
                        </div>
                       

                        <!-- Add more images as needed -->
                    </div>
                </div>
            </div>
        </div>
    </div>

     <!-- Modal 34 -->
     <div class="modal fade" id="modal34" tabindex="-1" aria-labelledby="modal34Label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal34Label">Pine Cottage Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model341.jpg" alt="Image 7">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model342.jpg" alt="Image 8">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model343.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model344.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model345.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model346.jpg" alt="Image 9">
                        </div>

                         

                        <!-- Add more images as needed -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 35 -->
    <div class="modal fade" id="modal35" tabindex="-1" aria-labelledby="modal35Label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal35Label">Restaurant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model351.jpg" alt="Image 7">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model352.jpg" alt="Image 8">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model353.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model354.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model355.jpg" alt="Image 9">
                        </div>
                        <div class="col-md-4 col-6">
                            <img src="web_components/images/model356.jpg" alt="Image 9">
                        </div>

                        <!-- Add more images as needed -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add more modals as needed for other cards -->
<!-- --------------------------add close------------------------ -->
</div></div> 
</div>
</section></div>

</div>


</section>