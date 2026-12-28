document.addEventListener("DOMContentLoaded", function () {
    if (!document.querySelector(".swiper-media")) return;

    new Swiper(".swiper-media", {
        slidesPerView: 2,
        slidesPerGroup: 2,
        spaceBetween: 12,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        breakpoints: {
            768: { slidesPerView: 3, slidesPerGroup: 3, spaceBetween: 20 },
            1024: { slidesPerView: 4, slidesPerGroup: 4, spaceBetween: 20 },
        },
    });
});
