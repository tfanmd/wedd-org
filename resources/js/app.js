import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('homeTestimonials', (count) => ({
    activeReview: 0,
    reviewsPerView: 1,
    announcement: '',
    rotationTimer: null,
    desktop: window.matchMedia('(min-width: 1024px)'),
    updateReviewsPerView: null,

    init() {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.updateReviewsPerView = () => {
            this.reviewsPerView = this.desktop.matches ? 3 : 1;
        };
        this.updateReviewsPerView();
        this.desktop.addEventListener('change', this.updateReviewsPerView);

        this.rotationTimer = window.setInterval(() => {
            if (!document.hidden && !reducedMotion.matches && !this.$root.matches(':hover, :focus-within')) {
                this.moveReview(1);
            }
        }, 8000);
    },

    destroy() {
        window.clearInterval(this.rotationTimer);
        this.desktop.removeEventListener('change', this.updateReviewsPerView);
    },

    reviewPosition(index) {
        return (index - this.activeReview + count) % count;
    },

    moveReview(direction, announce = false) {
        this.activeReview = (this.activeReview + direction + count) % count;

        if (announce) {
            this.announcement = `Mulai dari ulasan ${this.activeReview + 1} dari ${count}`;
        }
    },
}));

Alpine.start();
