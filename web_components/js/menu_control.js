
$(function() {
 

    //close overlay popup
    $('.overlay .button-close').on('click', function(){
        $(this).closest('.video-popup').find('iframe').attr('src', '');
        if($('.overlay.active').length===1) $('html').removeClass('overflow-hidden');
        $(this).closest('.overlay').removeClass('active');
    });
 
    //overlay hamburger-icon
    $('.hamburger-icon').on('click', function(){
        $('.overlay-wrapper').addClass('active');
        if($('.overlay-wrapper.video').hasClass('active')){
            $('.overlay-wrapper.video').removeClass('active');
        };
    });

   //overlay btn-close
    $('.btn-close').on('click', function(){
        $('.overlay-wrapper').removeClass('active');
        $(this).closest('.overlay-wrapper.video').find('iframe').attr('src', '');
        $('.overlay-wrapper.video').removeClass('active');
    });
 
    // hamburger-icon-2
    $('.hamburger-icon-2').on('click', function(){
        if($(this).hasClass('active')){
            $(this).removeClass('active');
        } else $(this).addClass('active');
        if($('.header-style-2').hasClass('active')){
            $('.header-style-2').removeClass('active');
        } else $('.header-style-2').addClass('active');
    });
    //open and close popup
    $('.open-popup').on( 'click', function() {
        $('.popup-content').removeClass('active');
        $('.popup-wrapper, .popup-content[data-rel="'+$(this).data('rel')+'"]').addClass('active');
        $('html').addClass('overflow-hidden');
        return false;
    });


 
});
 