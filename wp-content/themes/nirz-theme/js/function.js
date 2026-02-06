(function ($) {
  $(function () {
	  
	$("a.ss_item").click(function(){
		var _href = $(this).attr("href");
		$("html, body").animate({scrollTop: $(_href).offset().top-150+"px"});
		return false;
	});
	  
if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
	$("a.ss_item").click(function(){
		var _href = $(this).attr("href");
		$("html, body").animate({scrollTop: $(_href).offset().top-10+"px"});
		return false;
	});   
  } else {
	$("a.ss_item").click(function(){
		var _href = $(this).attr("href");
		$("html, body").animate({scrollTop: $(_href).offset().top-150+"px"});
		return false;
	});
}  
	  
	  
	  
	  
    $(".gallery").each(function (index, obj) {
      var galleryid = Math.floor(Math.random() * 10000);
      $(obj).find("a").colorbox({ rel: galleryid, maxWidth: "95%", maxHeight: "95%" });
    });
    $("a.lightbox").colorbox({ maxWidth: "95%", maxHeight: "95%" });

    //object nirZ_i18n (contains all text string for translation) is defined in wp_localize_script(in functions.php )

    // top nav
    var menuItems = $('.menu-item-has-children'),
      isMobile = $('body').hasClass('is-mobile');
    if (isMobile) {
      $('#toptel').hide();
      $('.mobile-mark .mobile-item').on('click', function () {
        $(this).toggleClass('active');
      });
      $('.mobile-mark .mobile-item-search').on('click', function () {
        $('#searchbox').toggleClass('active');
        if ($(this).hasClass('active')) {
          $('#s').focus();
          if ($('.navbar .nav').hasClass('active')) {
            $('.mobile-mark .mobile-item-nav').trigger('click');
          }
        }
      });
      $('.mobile-mark .mobile-item-phone').on('click', function () {
        window.open('callto:' + $(this).attr("callto"), '_blank');
      });
      $('.mobile-mark .mobile-item-nav').on('click', function () {
        $('.navbar .nav').toggleClass('active');
        menuItems.removeClass('active');
        if ($(this).hasClass('active') && $('#searchbox').hasClass('active')) {
          $('.mobile-mark .mobile-item-search').trigger('click');
        }
      });
      menuItems.each(function () {
        var _this = $(this);
        aTag = _this.children('a');
        aTag.on('click', function (e) {
          if (!_this.hasClass('active')) {
            e.preventDefault();
            _this.toggleClass('active');
          }
        });
      });
    } else {
      menuItems.each(function (i) {
        var _this = $(this);
        _this.hover(function () {
          _this.toggleClass('active');
        });
      });
    }

    //show site tagline(description) if it's hidden by option 
    if ($('.tagline-hidden').length != 0) {
      $('#header .brand').hover(function () {
        $('.tagline-hidden').animate({ 'top': '+=35' });
      }, function () {
        $('.tagline-hidden').animate({ 'top': '-=35' });
      });
    }

    //slider
    if ($('#zSlider').length != 0) {
      $('#zSlider').carousel({ interval: parseInt(nirZ_i18n.slider_pause_time) }).bind('slid', function () {
        $('#zSlider .description li.active').removeClass('active');
        $('#zSlider .description li:eq(' + $('#zSlider .carousel-inner .active').index('#zSlider .carousel-inner .item') + ')').addClass('active');
      });
      $('#zSlider .description li').click(function () {
        //  $('#zSlider').carousel($(this).index('#zSlider .description li'));
        location = $(".carousel-inner div").eq($(this).index('#zSlider .description li')).children('a').attr("href");
      });
      $('#zSlider .description li').hover(
        function () { $(this).addClass('over') },
        function () { $(this).removeClass('over') }
      );
    }

    //set custom hot commented articles and random articles widget visible only on desktop 
    $('#sidebar .widget_nirz_widget_mostcommentedandrandomarticles').addClass('visible-desktop');

    //set custom recent comments widget visible only on desktop 
    $('.widget_nirz_widget_recentcomments img').addClass('visible-desktop');

    //gotop
    if ($.isFunction($.scrollUp)) {
      $.scrollUp({
        scrollName: 'goTop', // Element ID
        topDistance: '300', // Distance from top before showing element (px)
        topSpeed: 300, // Speed back to top (ms)
        animation: 'fade', // Fade, slide, none
        animationInSpeed: 200, // Animation in speed (ms)
        animationOutSpeed: 200, // Animation out speed (ms)
        scrollText: nirZ_i18n.gotop, // Text for element
        activeOverlay: false // Set CSS color to display scrollUp active point, e.g '#00FFFF'
      });
    }

    //beautify the form and submit button on respond form
    $('#respond .form-submit').addClass('row-fluid').prepend('<div class="span2 divider"></div>');
    $('#respond  #submit').addClass('btn pull-left');

    //submit comment by using Ctrl+Enter shortcut
    $('#commentform').keypress(function (e) {
      if (e.ctrlKey && e.which == 13 || e.which == 10) {
        $('#submit').click();
      }
    });

  });

   // MENU
   $.fn.menumaker = function (options) {
      var cssmenu = $(this), settings = $.extend({
         title: "Menu",
         format: "dropdown",
         sticky: false
      }, options);

      return this.each(function () {
         $(".burger").on('click', function () {
            $(this).toggleClass('menu-opened');
            var mainmenu = $("#cssmenu").find('ul:first');
            if (mainmenu.hasClass('open')) {
               mainmenu.hide().removeClass('open');
            }
            else {
               mainmenu.show().addClass('open');
               if (settings.format === "dropdown") {
                  //mainmenu.find('ul').show();
               }
            }
         });

         cssmenu.find('li').on('click', function (e) {
            e.stopPropagation();
            $(this).find('>ul').each(function () {
               e.preventDefault();
               if ($(this).hasClass('open')) {
                  $(this).hide().removeClass('open');
               } else {
                  $(this).show().addClass('open');
               }
            });
         });

         cssmenu.find('li ul').parent().addClass('has-sub');

         multiTg = function () {
            cssmenu.find(".has-sub").prepend('<span class="submenu-button"></span>');
            cssmenu.find('.submenu-button').on('click', function () {
               $(this).toggleClass('submenu-opened');
               if ($(this).siblings('ul').hasClass('open')) {
                  $(this).siblings('ul').removeClass('open').hide();
               }
               else {
                  $(this).siblings('ul').addClass('open').show();
               }
            });
         };

         if (settings.format === 'multitoggle') multiTg();
         else cssmenu.addClass('dropdown');

         if (settings.sticky === true) cssmenu.css('position', 'fixed');

         resizeFix = function () {
            if ($(window).width() > 768) {
               cssmenu.find('ul').show();
            }

            if ($(window).width() <= 768) {
               cssmenu.find('ul').hide().removeClass('open');
            }
         };
         resizeFix();
         return $(window).on('resize', resizeFix);

      });
   };
   
	$(document).ready(function () {
    $("#cssmenu").menumaker({
      title: "Меню",
      format: "dropdown"
    });
  });
})(jQuery);