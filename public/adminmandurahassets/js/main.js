$(document).ready(function () {

    // SERVICE IMAGE GALLERY

    $('.service-gallery').each(function () {

        const gallery = $(this);

        const main = gallery.find('.service-slider-main');
        const thumbs = gallery.find('.service-slider-thumbs');

        if (main.length && main.children().length > 0) {

            main.slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: true,
                fade: true,
                asNavFor: thumbs.length ? thumbs : null,
                adaptiveHeight: true
            });

        }

        if (thumbs.length && thumbs.children().length > 0) {

            thumbs.slick({
                slidesToShow: 5,
                slidesToScroll: 1,
                asNavFor: main,
                focusOnSelect: true,
                arrows: true,
                responsive: [
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 3
                        }
                    }
                ]
            });

        }

    });


    // BEFORE AFTER SLIDER

    function updateBeforeAfter(slider) {

        const range = slider.querySelector('.ba-range');

        if (!range) return;

        range.addEventListener('input', function () {

            slider.style.setProperty(
                '--position',
                this.value + '%'
            );

        });

        range.dispatchEvent(new Event('input'));

    }

    document.querySelectorAll('.ba-compare').forEach(updateBeforeAfter);


    // RELATED PROJECT SLIDER

    $('.ba-slider').each(function () {

        const slider = $(this);

        if (
            slider.children().length > 1 &&
            !slider.hasClass('slick-initialized')
        ) {

            slider.slick({
                slidesToShow: 2,
                slidesToScroll: 1,
                arrows: true,
                dots: true,
                responsive: [
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });

        }

    });

});