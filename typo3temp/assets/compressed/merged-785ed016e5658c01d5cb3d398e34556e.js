
if (typeof $ === 'undefined') {
    alert('JQuery is not defined');
} else {
    $(function() {
        submitComment();
        hashValue();
        onFocusValidation();
        let $parentCommentId = '';
        replyComment();
    });
}

function replyComment() {
    $(document).on("click", '.comment-btn.reply', function(event) {
        var parentCommentId = $(this).parent().attr('id');
        $('#'+ parentCommentId + ' .comment-btn.reply').hide();
    });
}

// Scroll to paramlink
function hashValue() {
    // get hash value
    var hash = window.location.hash;
    // now scroll to element with that id
    if (hash != '') {
        $('html, body').stop().animate({
            scrollTop: ($(hash).offset().top)
        }, 2000);
    }
}

// Submit form using ajax
function submitComment() {

    // Submit comment
    $(document).on('submit', '.tx_nsnewscomments #comment-form', function(event) {
        var captcha = $('.tx_nsnewscomments #captcha').val();
        var ajaxURL = $(this).attr('action');
        var datatype = $('.tx_nsnewscomments #dataType').val();
        var commentHTML = $('.active-comment-form').html();
        if (!event.isDefaultPrevented()) {
            if (validateField()) {
                $.ajax({
                    type: 'POST',
                    url: ajaxURL,
                    dataType: datatype,
                    cache:true,
                    data: $(this).serialize(),
                    beforeSend: function() {
                        $('.tx_nsnewscomments #submit').attr('disabled', true);
                        $('.tx_nsnewscomments #submit').css('cursor', 'default');
                    },
                    success: function(response) {
                        // GET HTML for comment list
                        $(".tx_nsnewscomments #comments-list").load(location.href + " .tx_nsnewscomments #comments-list>*", function(responseTxt, statusTxt, jqXHR) {
                           if(statusTxt == "success"){
                                // Scroll to comment
                                $.each(response, function(key, val) {
                                    if (val.parentId == '') {
                                        $('.tx_nsnewscomments .thanksmsg').show();
                                        $('html, body').stop().animate({
                                            scrollTop: ($('.tx_nsnewscomments .thanksmsg').offset().top)
                                        }, 2000);
                                        setTimeout(function() {
                                            $('.tx_nsnewscomments .thanksmsg').fadeOut("slow");
                                        }, 7000);
                                    } else {

                                        $('.tx_nsnewscomments .thanksmsg-' + val.parentId).show();
                                        $('html, body').stop().animate({
                                            scrollTop: ($('.tx_nsnewscomments .thanksmsg-' + val.parentId).offset().top)
                                        }, 2000);
                                        setTimeout(function() {
                                            $('.tx_nsnewscomments .thanksmsg-' + val.parentId).fadeOut("slow");
                                        }, 7000);
                                        $('.tx_nsnewscomments #comments-' + val.parentId).fadeIn('slow');
                                        $('.tx_nsnewscomments #parentId').val('');
                                    }
                                });
                            }
                            if(statusTxt == "error"){
                                alert("Error: " + jqXHR.status + " " + jqXHR.statusText);
                            }
                        });
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert(textStatus + " " + errorThrown);
                    },
                    complete: function(response) {
                        $('.tx_nsnewscomments #comment-form')[0].reset();
                        var captcha = document.getElementById("captcha");
                        if(captcha){
                            refreshCaptcha();
                        }
                        $('.tx_nsnewscomments #submit').attr('disabled', false);
                        $('.tx_nsnewscomments #submit').css('cursor', 'pointer');
                        addForm();
                    },
                });
                event.preventDefault();
            } else {
                return false;
            }
        }
    });

    // Reply form
    $(document).on("click", '.reply', function(event) {
        var parentCommentId = $(this).parent().attr('id');
        var commentHTML = $('.active-comment-form').html();
        $('.active-comment-form .comment-form')[0].reset();
        $('.active-comment-form').html('');
        $('.active-comment-form').removeClass('active-comment-form');
        $(this).parent().parent().parent().parent().find('#reply-form-' + parentCommentId).append(commentHTML);
        $(this).parent().parent().parent().parent().find('#reply-form-' + parentCommentId).addClass('active-comment-form');
        $('#comment-form-close-btn').show();
        removeDefaultValidation();

        // Scroll to form position
        $('html, body').stop().animate({
            scrollTop: ($('.tx_nsnewscomments #reply-form-' + parentCommentId).offset().top)
        }, 1000);

        // Set hidden parentId
        $('.tx_nsnewscomments #parentId').val(parentCommentId);
        onFocusValidation();
    });

    // Close form
    $(document).on("click", ".tx_nsnewscomments #comment-form-close-btn", function(event) {
        var parentCommentIdClose = $('#parentId').val();;
        $('#'+ parentCommentIdClose + ' .comment-btn.reply').show();
        addForm();
    });
}

// Open form on close button click
function addForm() {
    var commentHTML = $('.active-comment-form').html();
    $('.tx_nsnewscomments .active-comment-form').html('');
    $('.tx_nsnewscomments .active-comment-form').removeClass('active-comment-form');
    $('.tx_nsnewscomments #form-comment-view').html(commentHTML);
    $('.tx_nsnewscomments #form-comment-view').addClass('active-comment-form');
    $('.tx_nsnewscomments #comment-form-close-btn').hide();
    $('.tx_nsnewscomments #parentId').val('');
    removeDefaultValidation();
    onFocusValidation();
}

// Custom Validation 
function validateField() {
    var flag = 1;
    var elementObj;
    var captcha = document.getElementById("captcha");
    var terms = document.getElementsByName('tx_nsnewscomments_newscomment[newComment][terms]').length;

    if (!$('.tx_nsnewscomments #name').val()) {
        $(".tx_nsnewscomments #name").parent().addClass('has-error');
        $('.tx_nsnewscomments #name_error').show();
        var flag = 0;
    } else {
        if (!validateName($('.tx_nsnewscomments #name').val())) {
            $(".tx_nsnewscomments #name_error_msg").show();
            $(".tx_nsnewscomments #name_error").hide();
            $(".tx_nsnewscomments #name").parent().addClass('has-error');
            var flag = 0;
        } else {
            $(".tx_nsnewscomments #name").parent().removeClass('has-error');
            $(".tx_nsnewscomments #name_error_msg").hide();
            $(".tx_nsnewscomments #name_error").hide();
        }
    }

    if (!$('.tx_nsnewscomments #email').val()) {
        $(".tx_nsnewscomments #email").parent().addClass('has-error');
        $(".tx_nsnewscomments #email_error").show();
        $(".tx_nsnewscomments #email_error_msg").hide();
        var flag = 0;
    } else {
        if (!validateEmail($('.tx_nsnewscomments #email').val())) {
            $(".tx_nsnewscomments #email_error_msg").show();
            $(".tx_nsnewscomments #email_error").hide();
            $(".tx_nsnewscomments #email").parent().addClass('has-error');
            var flag = 0;
        } else {
            $(".tx_nsnewscomments #email").parent().removeClass('has-error');
        }
    }

    if (!$('.tx_nsnewscomments #comment').val()) {
        $(".tx_nsnewscomments #comment").parent().addClass('has-error');
        $(".tx_nsnewscomments #comment_error").show();
        var flag = 0;
    } else {
        var length = $.trim($(".tx_nsnewscomments #comment").val()).length;
        if (length == 0) {
            $(".tx_nsnewscomments #comment_error").show();
            $(".tx_nsnewscomments #comment").parent().addClass('has-error');
            var flag = 0;
        } else {
            $(".tx_nsnewscomments #comment").parent().removeClass('has-error'); // remove it
        }
    }

    if(captcha){
        if (!$('.tx_nsnewscomments #captcha').val()) {
            $(".tx_nsnewscomments #captcha").parent().addClass('has-error');
            $(".tx_nsnewscomments #captcha_error").show();
            $(".tx_nsnewscomments #captcha_valid_error").hide();
            var flag = 0;
        } else {
            if (validateCaptcha($('.tx_nsnewscomments #captcha').val()) == 'true') {
                $(".tx_nsnewscomments #captcha").parent().removeClass('has-error'); // remove it
            } else {
                $(".tx_nsnewscomments #captcha_valid_error").show();
                $(".tx_nsnewscomments #captcha_error").hide();
                $(".tx_nsnewscomments #captcha").parent().addClass('has-error');
                var flag = 0;
            }
        }
    }

    if (terms) {
        if ( !$('.tx_nsnewscomments input[name="tx_nsnewscomments_newscomment[newComment][terms]"]:checked').length ) {
            $(".tx_nsnewscomments #terms").closest('.ns-form-group').addClass('has-error');
            $(".tx_nsnewscomments #terms_error").show();
            var flag = 0;
        } else {
            $(".tx_nsnewscomments #terms").closest('.ns-form-group').removeClass('has-error');
            $(".tx_nsnewscomments #terms_error").hide();
        }
    }

    if (flag == 1) {
        return true;
    }
}

// Custom validation for onfocus
function onFocusValidation() {

    $(".tx_nsnewscomments #name").focusout(function() {
        elementObj = $(this);
        if (elementObj.val() != '') {
            if (!validateName($('.tx_nsnewscomments #name').val())) {
                $(".tx_nsnewscomments #name_error_msg").show();
                $(".tx_nsnewscomments #name_error").hide();
                $(".tx_nsnewscomments #name").parent().addClass('has-error');
                var flag = 0;
            } else {
                elementObj.parent().removeClass('has-error');
                $(".tx_nsnewscomments #name_error_msg").hide();
                $(".tx_nsnewscomments #name_error").hide();
            }
        } else {
            $(".tx_nsnewscomments #name").parent().addClass('has-error');
            $(".tx_nsnewscomments #name_error").show();
            $(".tx_nsnewscomments #name_error_msg").hide();
        }
    });

    $(".tx_nsnewscomments #email").focusout(function() {
        elementObj = $(this);
        if (elementObj.val() != '') {
            if (!validateEmail($('.tx_nsnewscomments #email').val())) {
                $(".tx_nsnewscomments #email_error_msg").show();
                $(".tx_nsnewscomments #email_error").hide();
                $(".tx_nsnewscomments #email").parent().addClass('has-error');
                var flag = 0;
            } else {
                elementObj.parent().removeClass('has-error');
                $(".tx_nsnewscomments #email_error_msg").hide();
                $(".tx_nsnewscomments #email_error").hide();
            }
        } else {
            $(".tx_nsnewscomments #email").parent().addClass('has-error');
            $(".tx_nsnewscomments #email_error").show();
            $(".tx_nsnewscomments #email_error_msg").hide();
        }
    });

    $(".tx_nsnewscomments #comment").focusout(function() {
        elementObj = $(this);
        if (elementObj.val() != '') {
            var length = $.trim($(".tx_nsnewscomments #comment").val()).length;
            if (length == 0) {
                $(".tx_nsnewscomments #comment_error").show();
                $(".tx_nsnewscomments #comment").parent().addClass('has-error');
                var flag = 0;
            } else {
                $(".tx_nsnewscomments #comment").parent().removeClass('has-error'); // remove it
                $(".tx_nsnewscomments #comment_error").hide();
            }

        } else {
            $(".tx_nsnewscomments #comment").parent().addClass('has-error');
            $(".tx_nsnewscomments #comment_error").show();
        }
    });

    $(".tx_nsnewscomments #captcha").focusout(function() {
        elementObj = $(this);
        if (elementObj.val() != '') {
            var length = $.trim($(".tx_nsnewscomments #captcha").val()).length;
            if (length == 0) {
                $(".tx_nsnewscomments #captcha_error").show();
                $(".tx_nsnewscomments #captcha").parent().addClass('has-error');
                var flag = 0;
            } else {
                $(".tx_nsnewscomments #captcha").parent().removeClass('has-error'); // remove it
                $(".tx_nsnewscomments #captcha_error").hide();
                $(".tx_nsnewscomments #captcha_valid_error").hide();
            }
        } else {
            $(".tx_nsnewscomments #captcha").parent().addClass('has-error');
            $(".tx_nsnewscomments #captcha_error").show();
        }
    });

    $('.tx_nsnewscomments input[name="tx_nsnewscomments_newscomment[newComment][terms]"]').on('change', function(){
        if ( !$('.tx_nsnewscomments input[name="tx_nsnewscomments_newscomment[newComment][terms]"]:checked').length ) {
            $(".tx_nsnewscomments #terms").closest('.ns-form-group').addClass('has-error');
            $(".tx_nsnewscomments #terms_error").show();
            var flag = 0;
        } else {
            $(".tx_nsnewscomments #terms").closest('.ns-form-group').removeClass('has-error');
            $(".tx_nsnewscomments #terms_error").hide();
        }
    });

}

// Remove Default Validation in reply form
function removeDefaultValidation() {
    $(".tx_nsnewscomments #name").parent().removeClass('has-error'); // remove it
    $(".tx_nsnewscomments #name_error").hide();
    $(".tx_nsnewscomments #name_error_msg").hide();

    $(".tx_nsnewscomments #email").parent().removeClass('has-error');
    $(".tx_nsnewscomments #email_error").hide();
    $(".tx_nsnewscomments #email_error_msg").hide();

    $(".tx_nsnewscomments #comment").parent().removeClass('has-error');
    $(".tx_nsnewscomments #comment_error").hide();

    $(".tx_nsnewscomments #captcha").parent().removeClass('has-error');
    $(".tx_nsnewscomments #captcha_error").hide();
    $(".tx_nsnewscomments #captcha_valid_error").hide();
}

// Validate Captcha field using ajax request
function validateCaptcha(captcha) {

    var dataString = 'captcha=' + captcha;
    var url = $('.verification').val();
    var response = $.ajax({
        type: 'POST',
        async: false,
        url: url,
        data: dataString,
        success: function(response) {

        },
        error: function() {
            alert('Captcha not Mathched');
        }
    });
    return response.responseText;
}

// Validate Email field
function validateEmail($email) {
    var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
    return emailReg.test($email);
}

// Validate Name field
function validateName($name) {
    var nameReg = /[^0-9]/g;
    return nameReg.test($name);
}

// Referech Captcha
function refreshCaptcha() {
    var img = document.images['captchaimg'];
    img.src = img.src.substring(0, img.src.lastIndexOf("?")) + "?rand=" + Math.random() * 1000;
}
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


$(".style-switcher-open").bind('click', function (event) {
    $(this).parent().toggleClass("active");
    event.preventDefault();
});

$(".boxed").on('click', function(){
    $("html").addClass("boxed-view");
    $(this).parents('.style-switcher').removeClass('active');
    window.dispatchEvent(new Event('resize'));
});
$(".wide").on('click',function(){
    $("html").removeClass("boxed-view");
    $(this).parents('.style-switcher').removeClass('active');
    window.dispatchEvent(new Event('resize'));
});
$('.header-switcher').on('change',function(){
    if($(this).is(":checked")) {
        $('.header-main').addClass("flex-row-reverse");
        $(this).parents('.style-switcher').removeClass('active');
    } else {
        $('.header-main').removeClass("flex-row-reverse");
        $(this).parents('.style-switcher').removeClass('active');
    }
});
const url = window.location.href;
const navigationLinks = document.querySelectorAll('.navigation nav a, .brand-logo');
navigationLinks.forEach((element) => {
  if (element.href === url && element.closest('.has-sub-menu')) {
    element.closest('.has-sub-menu').classList.add('active');
  }
});

$(function() {

    var styleSwitcher = document.getElementById("styleSwitcher");
    if (styleSwitcher) {
        // Panel Configuration
        // Color Picker
        $(".primary-color-select").on('change', function () {
            $(".primary-color-input").val($(".primary-color-select").val());
        });
        $(".secondary-color-select").on('change', function () {
            $(".secondary-color-input").val($(".secondary-color-select").val());
        }); 
        $(".body-color-select").on('change', function () {
            $(".body-color-input").val($(".body-color-select").val());
        });
        $(".input-color-select").on('change', function () {
            $(".input-color-input").val($(".input-color-select").val());
        });
        $(".text-color-select").on('change', function () {
            $(".text-color-input").val($(".text-color-select").val());
        });
        $(".red-color-select").on('change', function () {
            $(".red-color-input").val($(".red-color-select").val());
        });

        
        // Input buttons
        $(".primary-color-input").on('keyup', function () {
            $(".primary-color-select").val($(".primary-color-input").val());
        });
        $(".secondary-color-input").on('keyup', function () {
            $(".secondary-color-select").val($(".secondary-color-input").val());
        });
        $(".body-color-input").on('keyup', function () {
            $(".body-color-select").val($(".body-color-input").val());
        });
        $(".text-color-input").on('keyup', function () {
            $(".text-color-select").val($(".text-color-input").val());
        });
        $(".input-color-input").on('keyup', function () {
            $(".input-color-select").val($(".input-color-input").val());
        });
        $(".red-color-input").on('keyup', function () {
            $(".red-color-select").val($(".red-color-input").val());
        });
        
        
        // if ($('#typo3-preview-info').length != 0) {
        //     $('#styleSwitcher').removeAttr('style');
        // }
        $('#bootstrap-panel-rest').on('click', function (event) {
            window.location.href = '?tx_style[reset]=1&no_cache=1';
        });
    }
});
