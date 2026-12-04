import { Controller } from '@hotwired/stimulus';

/* Compteur animé quand il devient visible */
export default class extends Controller {
    static values = { to: Number, duration: { type: Number, default: 1400 }, suffix: String };

    connect() {
        this.element.textContent = '0' + (this.suffixValue || '');
        this.observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) { this.animate(); this.observer.disconnect(); }
        });
        this.observer.observe(this.element);
    }

    disconnect() { this.observer?.disconnect(); }

    animate() {
        const start = performance.now();
        const step = (now) => {
            const p = Math.min(1, (now - start) / this.durationValue);
            const eased = 1 - Math.pow(1 - p, 3);
            this.element.textContent = Math.round(this.toValue * eased).toLocaleString('fr-FR') + (this.suffixValue || '');
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    }
}
