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

$(document).ready(function() {
    // When any panel link is clicked
    $('#accordion1 .acod-head a').on('click', function() {
      var target = $($(this).attr('href'));  // Get the target panel

      // If the target panel is open (contains the 'in' class)
      if (target.hasClass('in')) {
        // Close the panel by removing the 'in' class
        target.collapse('hide');
      } else {
        // Open the panel
        target.collapse('show');
      }
    });
  });
  
  document.addEventListener("DOMContentLoaded", function () {
    // Get the elements for toggling
    const searchToggle = document.querySelector('.search-toggle');
    const searchForm = document.querySelector('.search_form');

    // Add click event listener
    searchToggle.addEventListener('click', function () {
      // Toggle the visibility of the search form
      searchForm.style.display = (searchForm.style.display === 'none' || searchForm.style.display === '') ? 'block' : 'none';
    });
  });

  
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



$("document").ready(function() {
    var owl = $('.eventsnews');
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
                items: 1,
                nav: false,
            },
            992: {
                items: 1,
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

$(document).ready(function() {

	$('.image-popup-vertical-fit').magnificPopup({
		type: 'image',
		closeOnContentClick: true,
		mainClass: 'mfp-img-mobile',
		image: {
			verticalFit: true
		}
		
	});

	$('.image-popup-fit-width').magnificPopup({
		type: 'image',
		closeOnContentClick: true,
		image: {
			verticalFit: false
		}
	});

	$('.image-popup-no-margins').magnificPopup({
		type: 'image',
		closeOnContentClick: true,
		closeBtnInside: false,
		fixedContentPos: true,
		mainClass: 'mfp-no-margins mfp-with-zoom', // class to remove default margin from left and right side
		image: {
			verticalFit: true
		},
		zoom: {
			enabled: true,
			duration: 300 // don't foget to change the duration also in CSS
		}
	});

});



// ======= Pop Up Js
jQuery(document).ready(function($) {
    // Function to set a cookie (with minutes support)
    function setCookie(name, value, minutes) {
        var expires = "";
        if (minutes) {
            var date = new Date();
            date.setTime(date.getTime() + (minutes * 60 * 1000)); // minutes to milliseconds
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    // Function to get a cookie
    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    // Show modal only if cookie is not set
    if (!getCookie('imageModalClosed')) {
        setTimeout(function() {
            $('#imageModal').modal('show');
        }, 2000); // 2 seconds delay
    }

    // When user closes the modal, set cookie for 10 minutes
    $('#imageModal').on('hide.bs.modal', function () {
        setCookie('imageModalClosed', 'true', 10); // 10 minutes
    });
});

