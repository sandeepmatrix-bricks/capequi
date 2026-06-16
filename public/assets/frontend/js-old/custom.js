function homeSlider(){
    
    // main-silder-swiper
    if(jQuery('.main-silder-swiper').length > 0){
        var swiper = new Swiper('.main-silder-swiper', {
            speed: 1500,
            parallax: true,
            loop:true,
            autoplay: {
               delay: 3000,
            },
            navigation: {
                nextEl: '.swiper-button-next1',
                prevEl: '.swiper-button-prev1',
            },
        });
    }
}
// main-silder-swiper
    if(jQuery('.main-silder-swiper-04').length > 0){
        var swiper = new Swiper('.main-silder-swiper-04', {
            speed: 1500,
            parallax: true,
            loop:true,
            autoplay:true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    }


$(document).ready(function() {
    var owl = $('.industires');
    owl.owlCarousel({
        margin: 20,
        loop: true,
        dots: true,
        autoplay: false,
        autoplayTimeout: 4500,
        navText : ["<i class='fa fa-angle-left'></i>","<i class='fa fa-angle-right'></i>"], 
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 1
            },
            768: {
                items: 2,
                nav: false,
            },
            992: {
                items: 3,
                nav: true,
            },
            1200: {
                items: 3,
                nav: true,
            },
            1440: {
                items: 3,
                nav: true,
            }
        }
    })
})


$('.property-slider-area').owlCarousel({
  loop:true,
  margin:30,
  nav:false,
  dots:true,
  items:10,
  autoplay:false,
  autoplayTimeout:3000,
  responsiveClass:true,
  responsive:{
      0:{
          items:1,
      },
      600:{
          items:1,
      },
      1000:{
          items:1,
      }
  }
});

/* Scroll Up */
$.scrollUp({
  easingType: 'linear',
  scrollSpeed: 900,
  animation: 'fade',
  scrollText: '<i class="fa fa-angle-up"></i>',
});


// sticky
$(window).on('scroll', function () {
  var scroll = $(window).scrollTop();
  if (scroll < 200) {
    $("#header-sticky").removeClass("sticky-menu");
  } else {
    $("#header-sticky").addClass("sticky-menu");
  }
});



AOS.init({
  once: true
})


