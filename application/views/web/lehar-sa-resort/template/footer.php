<footer><div class="container"><div class="row">

<!--<div class="col-sm-5"><ul class="socials">

<li><a href="https://www.facebook.com/pandavhotels" target="_blank"><i class="fa fa-facebook footer-icon" aria-hidden="true"></i></a></li>

<li><a href="https://www.instagram.com/pandavhotels/" target="_blank"><i class="fa fa-instagram footer-icon" aria-hidden="true"></i></a></li>

<li><a href="https://www.youtube.com/@pandavhotels" target="_blank"><i class="fa fa-youtube footer-icon" aria-hidden="true"></i></a></li>

<li><a href="https://wa.me/9425634444" target="_blank"><i class="fa fa-whatsapp footer-icon" aria-hidden="true"></i></a></li>

</ul></div>-->



<div class="col-sm-4">

<h6> Head Office Address:</h6>

<p><a style="color:white;" href="https://www.google.com/maps/place/Pandav+Holidays+-+Travel+Agency+Bhopal/@23.233028,77.438867,17z/data=!3m1!4b1!4m6!3m5!1s0x397c43001406229f:0xb2d488bbb9826206!8m2!3d23.233028!4d77.438867!16s%2Fg%2F11ltv8l5p8?entry=ttu&g_ep=EgoyMDI1MDMyNS4xIKXMDSoJLDEwMjExNjM5SAFQAw%3D%3D"> A-27, Kasturba Nagar Bhopal Pincode 462023<br>Land mark - Near Hotel Oasis Blue Chetak Bridge</a></p>

<h6>For sales and reservations:</h6>

<a style="color:white;"  href="tel:+91 7223032222">Pandav retreat Pachmarhi: +91 7223032222</a><br>

<a  style="color:white;" href="tel:+91 7470974444">Lehar sa resort madhai: +91 94256 34444 </a><br>
<a  style="color:white;" href="tel:+91 7470974444">Gourissa resort madhai: +91 7470974444 </a><br>
<a  style="color:white;" href="tel:+91 9770925591">B2B Enquiries: +91 97709 25591 </a>
</div>



<div class="col-sm-6 offset-md-1"><h6>Quick Links</h6><div class="row">

<div class="col-sm-4 col-6"><ul class="links-footer">

<li><a href="<?php echo base_url(); ?>career">Career</a></li>
<li><a href="https://pandavhotels.com/about-us">About</a></li>


<li><a href="hhttps://pandavhotels.com/lehar-sa-gallery">Gallery</a></li>
<li><a href="https://pandavhotels.com/blogs/">Blogs</a></li>


 <li><a href="https://pandavhotels.com/offers">Offers</a></li>

 <li><a href="<?php echo base_url(); ?>contact-us">Contact Us</a></li>



<!-- <li><a href="#">Blogs</a></li></li>-->

</ul>

</div>

<div class="col-sm-4 col-6"><ul class="links-footer">



  <li><a href="<?php echo base_url(); ?>privacy">Privacy Policy</a></li>

 <li><a href="<?php echo base_url(); ?>disclaimer">Disclaimer</a></li>

  <li><a href="terms-conditions">Terms &amp; Conditions</a></li></ul>

</div>

<!-- -----socials icon------- -->

<div class="col-sm-4 col-6"><ul class="socials">

<li><a href="https://www.facebook.com/pandavhotels" target="_blank"><i class="fa fa-facebook footer-icon" aria-hidden="true"></i></a></li>

<li><a href="https://www.instagram.com/pandavhotels/" target="_blank"><i class="fa fa-instagram footer-icon" aria-hidden="true"></i></a></li>

<li><a href="https://www.youtube.com/@pandavhotels" target="_blank"><i class="fa fa-youtube footer-icon" aria-hidden="true"></i></a></li>

<li><a href="https://wa.me/9425634444" target="_blank"><i class="fa fa-whatsapp footer-icon" aria-hidden="true"></i></a></li>


<li><a href="https://www.linkedin.com/company/pandav-hotels/" target="_blank"><i class="fa fa-linkedin footer-icon" aria-hidden="true"></i></a></li>



</ul></div>
<!-- -----socials icon------- -->
</div></div>









</div></div>

</div></div></footer>

<!-- --add whatsapp button-- -->
    <!-- Sticky WhatsApp Button Section -->
<section id="sticky-whatsapp-footer">
  <!-- Font Awesome (load only if not already included globally) -->
  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" /> -->

  <style>
    .sticky-whatsapp {
      display: flex;
      width: 40px;
      height: 40px;
      justify-content: center;
      align-items: center;
      color: #fff;
      border-radius: 50%;
      background-color: #25D366;
      position: fixed;
      z-index: 100;
      bottom: 100px;
      right: 20px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
      cursor: grab;
    }

    .sticky-whatsapp:hover {
      color: #fff;
    }

    .sticky-whatsapp::before {
      content: "";
      display: block;
      width: 250%;
      height: 250%;
      border-radius: 50%;
      border: 1px solid #25D366;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      animation: whatsapp-circle-animate 1s ease-in-out infinite;
    }

    .sticky-whatsapp__icon {
      display: flex;
      width: 100%;
      height: 100%;
      color: #fff;
      justify-content: center;
      align-items: center;
      font-size: 20px;
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1;
      animation: whatsapp-icon-animate 1s ease-in-out infinite;
      background-color: #25D366;
      border-radius: 50%;
    }

    @keyframes whatsapp-circle-animate {
      0% {
        transform: translate(-50%, -50%) scale(0.5);
        opacity: 0.1;
      }
      30% {
        transform: translate(-50%, -50%) scale(0.7);
        opacity: 0.5;
      }
      100% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.1;
      }
    }

    @keyframes whatsapp-icon-animate {
      0%, 100% {
        transform: rotate(0) scale(1);
      }
      10% {
        transform: rotate(-20deg) scale(1);
      }
      20%, 40% {
        transform: rotate(20deg) scale(1);
      }
      30% {
        transform: rotate(-20deg) scale(1);
      }
      50% {
        transform: rotate(0) scale(1);
      }
    }

    @media (max-width: 767px) {
      .sticky-whatsapp {
        left: 15px;
        bottom: 70px;
      }
    }
  </style>

  <!-- Sticky WhatsApp Button -->
  <a class="sticky-whatsapp js-sticky-whatsapp" href="https://wa.me/919425634444" target="_blank">
    <span class="sticky-whatsapp__icon"><i class="fab fa-whatsapp"></i></span>
  </a>

  <!-- jQuery (if not already loaded) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Drag Script -->
  <script>
    jQuery(function () {
      var el = document.querySelector(".js-sticky-whatsapp");
      if (!el) return;

      var startX = 0, startY = 0, downX = 0, downY = 0, dragX = 0, dragY = 0;

      const dragMouseDown = (e) => {
        e.preventDefault();
        downX = e.clientX;
        downY = e.clientY;
        document.onmouseup = closeDragElement;
        document.onmousemove = elementDrag;
      };

      const elementDrag = (e) => {
        e.preventDefault();
        dragX = downX - e.clientX;
        dragY = downY - e.clientY;
        downX = e.clientX;
        downY = e.clientY;
        startX += dragX;
        startY += dragY;
        jQuery(el).css({
          transform: `translate(${-startX}px, ${-startY}px)`
        });
      };

      const closeDragElement = () => {
        document.onmouseup = null;
        document.onmousemove = null;
      };

      el.onmousedown = dragMouseDown;
    });
  </script>
</section>

    <!-- --------add whatsapp-- button-- -->

<section class="copyright"><div class="container-fluid container-fluid1"><div class="row">

<div class="col-md-12 text-right">Pandav Hotels © 2026 &nbsp;/&nbsp;Managed by<a href="https://www.10xdigitals.com/">10xdigitals</a></div>
<!-- ------footer--interlinking----------------- -->
<div class="col-md-12 text-right">
  <a href="https://pandavhotels.com/" title="Best Hotels and Resorts in Pachmarhi">Best Hotels And Resorts In Pachmarhi</a> |
  <a href="https://pandavhotels.com/pachmarhi" title="Hotels in Pachmarhi">Hotels in Pachmarhi</a> |
  <a href="https://pandavhotels.com/pandav-retreat" title="Luxury Resorts in Pachmarhi">Luxury Resorts in Pachmarhi</a> |
  <a href="https://pandavhotels.com/pandav-greens" title="Homestay in Pachmarhi">Homestay in Pachmarhi</a> |
  <a href="https://pandavhotels.com/madhai" title="Resorts in Madhai">Resorts in Madhai</a> |
  <a href="https://pandavhotels.com/lehar-sa-resort" title="Best Resort in Madhai">Best Resort in Madhai</a> |
  <a href="https://pandavhotels.com/gourissa" title="Madhai Jungle Resort">Madhai Jungle Resort</a>
</div>

<!-- ------footer--interlinking----------------- -->

</div></div></section>





<!--<div class="whatsapp-wrap cursor-pointer">

        <a href="https://wa.me/919425634444/?text=hello" target="_blank">

            <img loading="lazy" src="<?php echo base_url(); ?>web_components/images/whatsapp.svg" class="img-fluid">

        </a>

</div>-->





<script>

 function goto_booking(hotel_url)

  {

   var baseUrl = "https://live.ipms247.com/booking/";

   //window.location = baseUrl+hotel_url;

   window.open(baseUrl+hotel_url , '_blank');

  }

</script>



