document.addEventListener('DOMContentLoaded', function () {

    var images = document.querySelectorAll('.parallax-img');

    if (images.length > 0) {
        new simpleParallax(images, {
            scale: 1.2,
            delay: 0.6
        });
    }

});
