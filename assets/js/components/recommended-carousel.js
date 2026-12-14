import Swiper from 'swiper';
import { Navigation, Pagination, Keyboard } from 'swiper/modules';

function initRecommendedCarousels() {
    const sections = document.querySelectorAll('.vm-recommended-section');
    if (!sections.length) return;

    sections.forEach((section) => {
        const swiperEl = section.querySelector('.vm-recommended-swiper');
        if (!swiperEl || swiperEl.swiper) return;

        const desktopCols = parseInt(section.dataset.columns || '2', 10);
        const prevBtn = section.querySelector('.vm-recommended-prev');
        const nextBtn = section.querySelector('.vm-recommended-next');
        const paginationEl = section.querySelector('.vm-recommended-pagination');

        new Swiper(swiperEl, {
            modules: [Navigation, Pagination, Keyboard],
            slidesPerView: 1.15,
            spaceBetween: 16,
            watchOverflow: true,
            keyboard: {
                enabled: true,
            },
            navigation: {
                prevEl: prevBtn,
                nextEl: nextBtn,
            },
            pagination: {
                el: paginationEl,
                clickable: true,
            },
            breakpoints: {
                576: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                992: {
                    slidesPerView: desktopCols,
                    spaceBetween: 24,
                },
            },
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRecommendedCarousels);
} else {
    initRecommendedCarousels();
}
