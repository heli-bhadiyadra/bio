//Init lozad(Lazyload)

$(function() {

  const observer = lozad();

  observer.observe();



  if ($('.wow').length) {

    new WOW().init();

  }



  //Navigation Menu-trigger

  $(".menu-trigger").on("click", function() {

    $("body").toggleClass("menu--open");

    $("html").removeClass("search--open");

  });



  // search trigger

  $(".search-trigger").on("click", function() {

    $("body").removeClass("menu--open");

    $("html").toggleClass("search--open");

    $('.header-main__search-form').find('form .form-control').focus();

  });



  //sub menu

  $(".nav-arrow").on("click", function() {

    $(this).parent().siblings("li").removeClass("sub--open").find("ul").slideUp();

    $(this).parent().toggleClass("sub--open").find("ul").first().slideToggle();

  });



  nav_height();

  $(".navigation nav > ul").mCustomScrollbar();



  // Go to top

  $(".goto-top").on("click", function() {

    $("html, body").animate({ scrollTop: 0 }, 1000);

    return false;

  });



  startAnimation();

  $(".anim-arrows-prev , .anim-arrows-next").click(function() {

    $(".slide-progress").removeClass("progress");

  });



  //Fancybox

  $('[data-fancybox="gallery"]').fancybox({

    transitionDuration: 700,

    animationDuration: 700,

    animationEffect: "fade",

    buttons: [

      "slideShow",

      "fullScreen",

      "share",

      "download",

      "zoom",

      "close",

      "thumbs"

    ],

    caption: function() {

      return $(this).find("div").html();

    }

  });



  go_bottom();

  isotope_masonry();

  post_slider();

  testimonial_slider();

  social_popup();

  social_slider();

  header_headroom();



  if ($(".video-embed .video-embed-item").length) {

    $(".video-embed .video-embed-item source").each(function() {

      var src = $(this).attr('src');

      var newSrc = src + '#t=0.001'

      $(this).attr('src', newSrc)

      $(this).parents('video').attr('playsinline', '');

      $(this).parents('video').attr('muted', 'muted');

    });

  }

});





$(window).on("load", function() {

  var observer = lozad();

  observer.observe();

  isotope_masonry();

  $('.grid').animate({opacity: 1.0}, 300);

  $(".slide-progress").addClass("progress");

  nav_height();

});





$(window).on("resize", function() {

  nav_height();

  isotope_masonry();

});





var stickyOffset = $("header").height();

var previousScroll = 0;

$(window).on('scroll', function() {

  var scroll = $(window).scrollTop();

  // Fixed Menu

  if (scroll >= 100) {

    $("body").addClass("fixed-header");

  } else {

    $("body").removeClass("fixed-header");

  }



  /* for go to top arrow */

  var currentScroll = $(this).scrollTop();

  if (currentScroll > previousScroll) {

    if (scroll >= stickyOffset + 100) {

      $(".goto-top").addClass("visible");

    }

  } else {

    $(".goto-top").removeClass("visible");

  }

  if ($(".progress-block").length) {

    $(".progress-block")

      .parents("section")

      .addClass("progress-section");

    var progress_scroll =

      $(".progress-section").offset().top - win_height() / 2;



    if (scroll > progress_scroll) {

      progress_count();

    }

  }



  // code for counter

  if ($(".animation-counter-box").length) {

    var count_scroll = $(".animation-counter-box").offset().top - win_height();

    if (scroll > count_scroll) {

      $(".animation-counter").each(function(index) {

        init_odometer(this);

      });

    }

  }

});



$(document).on("touchstart click", function (e) {

  container = $('.navigation, .header-main__search-form form');

  contactInfo = $('.navigation, .search-trigger, .menu-trigger');

  if (!container.is(e.target) // if the target of the click isn't the container...

    && container.has(e.target).length === 0 && !contactInfo.is(e.target) && contactInfo.has(e.target).length === 0) {

    $('body').removeClass('menu--open');

    $('html').removeClass('search--open');

  }

});



//Functions

function nav_height() {

  $(".navigation nav").css("height", win_height() - header_height() - 50);

}

function win_height() {

  return $(window).outerHeight();

}

function win_width() {

  return $(window).outerWidth();

}

function header_height() {

  return $("header.page").outerHeight();

}

var bar = $(".slide-progress").find(".bar");

function startAnimation() {

  bar.animate({ width: win_width() }, 6000);

  bar.animate({ width: 0 }, 100, startAnimation);

}



//Go to bottom

function go_bottom() {

  $(".scroll-bottom").on("click", function(e) {

    e.preventDefault();

    $("html, body").stop().animate({

          scrollTop:$(this).parents("section").next().offset().top

        },

        800

    );

  });

}



//Isotop

function isotope_masonry() {

  $grid = $(".grid").isotope({

    layoutMode: "packery",

    itemSelector: ".grid-item"

  });

  var $img = $('img');

  $grid.imagesLoaded(function () {

    var observer = lozad();

    observer.observe();

    $img.on('load', function () {

      $grid.isotope('layout');

    });

    $grid.isotope('layout');

  });

  // filter items on button click

  $(".js-filter").on("click", "button", function() {

    var filterValue = $(this).attr("data-filter");

    $grid.isotope({

      filter: filterValue

    });

    $(".js-filter button").removeClass("is-active");

    $(this).addClass("is-active");

  });

}



//Post Slider

function post_slider() {

  var relatedPostSlider = $(".related-post-slider");

  if (relatedPostSlider.length) {

    if (relatedPostSlider.find(".project-pp-posts").length > 1) {

      relatedPostSlider.owlCarousel({

        loop: true,

        autoplay: false,

        nav: true,

        touchDrag: true,

        mouseDrag: true,

        dots: false,

        margin: 20,

        autoplayTimeout: 3000,

        responsive: {

          0: {

            items: 1

          },

          520: {

            items: 2

          },

          768: {

            items: 3

          },

          1024: {

            items: 4

          }

        },

        onInitialize: function() {

          if (relatedPostSlider.find(".project-pp-posts").length === 1) {

            this.settings.loop = false;

            this.settings.nav = false;

          }

        }

      });

    } else {

      relatedPostSlider.show();

    }

  }

}



//Social Slider

function social_slider() {

  var socialSlider = $(".social-slider-init");

  if (socialSlider.length) {

    var loopVar;

    if (socialSlider.find(".social-slide").length > 4) {

      loopVar = true;

    } else  {

      loopVar = false;

    }

    if (socialSlider.find(".social-slide").length > 1) {

      socialSlider.owlCarousel({

        loop: loopVar,

        autoplay: false,

        nav: true,

        touchDrag: true,

        mouseDrag: true,

        dots: false,

        margin: 30,

        autoplayTimeout: 3000,

        responsive: {

          0: {

            items: 1

          },

          520: {

            items: 2

          },

          1024: {

            items: 3

          },

          1200:{

            items: 4

          }

        },

        onInitialize: function() {

          if (socialSlider.find(".social-slide").length < 4) {

            this.settings.loop = false;

            this.settings.nav = false;

            this.settings.touchDrag = false;

            this.settings.mouseDrag = false;

          }

        }

      });

    } else {

      socialSlider.show();

    }

  }

}



//Progress Counter

function progress_count() {

  $(".progress-count").each(function() {

    var $this = $(this),

    countValue = $this.attr("data-count");

    $this.parents(".progress-block").find(".progress-bar").css("width", countValue + "%");

    $({ progressNum: $this.text() }).animate(

      {

        progressNum: countValue

      },

      {

        duration: 3000,

        easing: "linear",

        step: function() {

          $this.text(Math.floor(this.progressNum));

        },

        complete: function() {

          $this.text(this.progressNum);

        }

      }

    );

  });

}



//counter Block

function counter_block() {

  $(".count").each(function() {

    var $this = $(this),

        countTo = $this.attr("data-count");

    $({ countNum: $this.text() }).animate(

      {

        countNum: countTo

      },

      {

        duration: 10000,

        easing: "linear",

        step: function() {

          $this.text(Math.floor(this.countNum));

        },

        complete: function() {

          $this.text(this.countNum);

        }

      }

    );

  });

}



//Testimonial slider

function testimonial_slider() {

  //timetable-slider

  var testimonialSlider = $(".testimonial-slider");

  if (testimonialSlider.length) {

    if (testimonialSlider.find(".testimonial-slide").length > 1) {

      testimonialSlider.owlCarousel({

        nav: true,

        dots: false,

        loop: true,

        items: 1

      });

    } else {

      testimonialSlider.show();

    }

  }

}



//Animation counter

function init_odometer(el) {

  if ($(".animation-counter-odometer", el).length == 0) return;

  var odometer = $(".animation-counter-odometer", el).get(0);

  var format = $(el)

    .closest(".animation-counter-box")

    .data("number-format");

  format = format ? format : "(ddd).ddd";

  var od = new Odometer({

    el: odometer,

    value: $(odometer).text(),

    format: format

  });

  od.update($(odometer).data("to"));

}



//Social Popup

function social_popup() {

  $('.share-icons-group .btn-share').on('click',function(){

      $(this).parent('.share-icons-group').toggleClass('social-active');

      return false;

  });

}



//Headroom Js

function header_headroom() {



// Headroom JS

var myElement = document.querySelector("header");

var headroom = new Headroom(myElement);

headroom.init();

}

//# sourceMappingURL=script.js.map

