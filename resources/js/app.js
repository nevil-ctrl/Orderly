import "./bootstrap";
import Alpine from "alpinejs";
import Swiper from "swiper";
import { Autoplay, EffectFade } from "swiper/modules";
import "swiper/css";
import "swiper/css/effect-fade";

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
});
