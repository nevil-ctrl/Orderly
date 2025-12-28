import "./bootstrap";
import Alpine from "alpinejs";
import Swiper from "swiper";
import { Autoplay, EffectFade, Navigation } from "swiper/modules";
import "swiper/css";
import "swiper/css/effect-fade";
import "swiper/css/navigation";

window.Alpine = Alpine;
Alpine.start();

// Init slider when DOM ready
document.addEventListener("DOMContentLoaded", () => {
    if (document.querySelector(".swiper-container")) {
        const swiper = new Swiper(".swiper-container", {
            modules: [Autoplay, EffectFade],
            effect: "fade",
            fadeEffect: { crossFade: true },
            loop: true,
            speed: 1000,
            autoplay: { delay: 6000, disableOnInteraction: false, pauseOnMouseEnter: false },
        });
    }

    if (document.querySelector(".products-swiper")) {
        const productsSwiper = new Swiper(".products-swiper", {
            modules: [Navigation],
            slidesPerView: 1,
            spaceBetween: 20,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            loop: true,
            breakpoints: {
                640: {
                    slidesPerView: 2,
                },
                768: {
                    slidesPerView: 3,
                },
                1024: {
                    slidesPerView: 4,
                },
            },
        });
    }
});
