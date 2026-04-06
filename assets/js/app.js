import '../css/app.css';
import 'aos/dist/aos.css';
import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/navigation';

import Alpine from 'alpinejs';
import AOS from 'aos';
import Swiper from 'swiper';
import { Autoplay, EffectFade, Navigation, Pagination } from 'swiper/modules';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
  AOS.init({
    once: true,
    duration: 700,
    easing: 'ease-out-cubic',
    offset: 24,
  });

  const heroSwiperElement = document.querySelector('.hero-swiper');

  if (heroSwiperElement) {
    new Swiper(heroSwiperElement, {
      modules: [Autoplay, EffectFade, Navigation, Pagination],
      effect: 'fade',
      fadeEffect: {
        crossFade: true,
      },
      speed: 900,
      autoplay: {
        delay: 6000,
        disableOnInteraction: false,
      },
      loop: heroSwiperElement.querySelectorAll('.swiper-slide').length > 1,
      pagination: {
        el: '.hero-swiper-pagination',
        clickable: true,
      },
      navigation: {
        prevEl: '.hero-swiper-button-prev',
        nextEl: '.hero-swiper-button-next',
      },
    });
  }
});
