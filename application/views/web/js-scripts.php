<script src='<?php echo base_url(); ?>web_components/js/jquery.min.js'></script><script src="<?php echo base_url(); ?>web_components/js/bootstrap.min.js"></script><script src="<?php echo base_url(); ?>web_components/js/bootstrap.bundle.min.js"></script><script src='<?php echo base_url(); ?>web_components/js/owl.carousel.min.js'></script>
<script src="<?php echo base_url(); ?>web_components/js/wow.js"></script><script src="<?php echo base_url(); ?>web_components/js/menu_control.js"></script>


<script>
function openNav() {
  document.getElementById("mySidepanel").style.width = "250px";
}

function closeNav() {
  document.getElementById("mySidepanel").style.width = "0";
}
</script>

<script>
	$(".awards").owlCarousel({
	items: 3,margin:30,center: false,
	loop: true,dots:false,
    autoplay: true, nav: true, smartSpeed:1000,
	autoplayTimeout: 7000, autoplayHoverPause: true, 
	responsiveClass:true,
	navText: [ '<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>' ],
	responsive:{
        0:{
            items:1,
        },
        768:{
            items:2,
        },
        1000:{
            items:3,
        },
		1200:{
            items:3,
        }
    }
		});
	$(".testimonials").owlCarousel({
	items: 2,margin:30,center: false,
	loop: true,dots:true,
    autoplay: true, nav: false, smartSpeed:1000,
	autoplayTimeout: 7000, autoplayHoverPause: true, 
	responsiveClass:true,
	navText: [ '<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>' ],
	responsive:{
        0:{
            items:1,
        },
        768:{
            items:2,
        },
        1000:{
            items:2,
        },
		1200:{
            items:2,
        }
    }
		});
	$(".testimonials1").owlCarousel({
	items: 1,margin:30,center: false,
	loop: true,dots:true,
    autoplay: true, nav: false, smartSpeed:1000,
	autoplayTimeout: 7000, autoplayHoverPause: true, 
	responsiveClass:true,
	navText: [ '<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>' ],
		});
	$(".banner").owlCarousel({
	items: 1,margin:0,center: false,
	loop: true,dots:false,
    autoplay: true, nav: true, smartSpeed:1000,
	autoplayTimeout: 7000, autoplayHoverPause: true, 
	responsiveClass:true,
	navText: [ '<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>' ],
		});
	$(".gallery").owlCarousel({
	items: 3,margin:30,center: false,
	loop: false,dots:false,
    autoplay: true, nav: true, smartSpeed:1000,
	autoplayTimeout: 7000, autoplayHoverPause: true, 
	responsiveClass:true,
	navText: [ '<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>' ],
	responsive:{
        0:{
            items:1,
        },
        768:{
            items:2,
        },
        1000:{
            items:3,
        },
		1200:{
            items:3,
        }
    }
		});
	$(".clients").owlCarousel({
	items: 5,margin:30,center: false,
	loop: false,dots:true,
    autoplay: true, nav:false , smartSpeed:1000,
	autoplayTimeout: 7000, autoplayHoverPause: true, 
	responsiveClass:true,
	navText: [ '<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>' ],
	responsive:{
        0:{
            items:2,
        },
        768:{
            items:3,
        },
        1000:{
            items:4,
        },
		1200:{
            items:5,
        }
    }
		});

</script>		



<script>
 (function($) {
  $(function() {
    $('nav ul li > a:not(:only-child)').click(function(e) {
      $(this)
        .siblings('.nav-dropdown')
        .slideToggle()
      $('.nav-dropdown')
        .not($(this).siblings())
        .hide()
      e.stopPropagation()
    })
    $('html').click(function() {
      $('.nav-dropdown').hide()
    })
    $('#nav-toggle').click(function() {
      $('nav ul').slideToggle();
    });
    $('#nav-toggle').on('click', function() {
      this.classList.toggle('active')
    })
  })
})(jQuery)

</script>




<script>
window.onscroll = function() {myFunction()};
var header = document.getElementById("myHeader");
var sticky = header.offsetTop;
function myFunction() {
  if (window.pageYOffset > sticky) {
    header.classList.add("sticky");
  } else {
    header.classList.remove("sticky");
  }
}
</script>




<script>
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.nav-bar').addClass('sticky-top');
        } else {
            $('.nav-bar').removeClass('sticky-top');
        }
    });
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });
</script>

<link rel="stylesheet" href="<?php echo base_url(); ?>web_components/css/fancybox.css"/><script src="<?php echo base_url(); ?>web_components/js/fancybox.umd.js" defer></script>


<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5BG2LD99"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


<script>
$(window).on('load',function(){
    var delayMs = 5000; // delay in milliseconds
    
    setTimeout(function(){
        $('#myModal').modal('show');
    }, delayMs);
});  
</script>

<div class="modal fade" id="myModal">
      <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">My Modal</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary mx-auto" data-dismiss="modal">Close</button>
                </div>
            </div>
      </div>
</div>
</body>
</html>
