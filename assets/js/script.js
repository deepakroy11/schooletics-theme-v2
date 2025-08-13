// Essential JavaScript functionality
(function($) {
    'use strict';

    $(document).ready(function() {
        initCarousel();
        initMobileMenu();
        initBackToTop();
    });

    // Hero Carousel
    function initCarousel() {
        const slides = $('.carousel-slide');
        const indicators = $('.carousel-indicator');
        let currentSlide = 0;
        const totalSlides = slides.length;

        if (totalSlides === 0) return;

        function showSlide(index) {
            slides.removeClass('active').eq(index).addClass('active');
            indicators.removeClass('active').eq(index).addClass('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        // Auto-play
        setInterval(nextSlide, 5000);

        // Navigation
        $('.carousel-next').on('click', nextSlide);
        $('.carousel-prev').on('click', function() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
        });

        // Indicators
        indicators.on('click', function() {
            currentSlide = $(this).data('slide');
            showSlide(currentSlide);
        });
    }

    // Mobile Menu
    function initMobileMenu() {
        $('#mobile-menu-toggle').on('click', function() {
            $('#mobile-menu').toggleClass('hidden');
        });
    }

    // Back to Top
    function initBackToTop() {
        const btn = $('#back-to-top');
        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 300) {
                btn.removeClass('opacity-0 invisible').addClass('opacity-100 visible');
            } else {
                btn.removeClass('opacity-100 visible').addClass('opacity-0 invisible');
            }
        });

        btn.on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({scrollTop: 0}, 600);
        });
    }

})(jQuery);