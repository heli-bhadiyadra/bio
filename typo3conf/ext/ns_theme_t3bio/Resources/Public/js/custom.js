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
