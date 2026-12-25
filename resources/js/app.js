import './bootstrap';
import Alpine from 'alpinejs';

Alpine.data('heroSlider', (slides = []) => ({
    slides,
    active: 0,
    timer: null,

    get count() {
        return this.slides.length;
    },

    init() {
        if (this.count > 1) {
            this.start();
        }
    },

    start() {
        this.stop();

        if (this.count < 2) {
            return;
        }

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        this.timer = window.setInterval(() => this.next(), 6000);
    },

    stop() {
        if (this.timer) {
            window.clearInterval(this.timer);
            this.timer = null;
        }
    },

    pause() {
        this.stop();
    },

    resume() {
        this.start();
    },

    go(index) {
        if (this.count === 0) {
            return;
        }

        this.active = (index + this.count) % this.count;

        if (this.timer) {
            this.stop();
            this.start();
        }
    },

    next() {
        this.go(this.active + 1);
    },

    prev() {
        this.go(this.active - 1);
    },

    destroy() {
        this.stop();
    },
}));

window.Alpine = Alpine;
Alpine.start();
