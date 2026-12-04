import { Controller } from '@hotwired/stimulus';

/* Apparition en fondu des blocs au défilement */
export default class extends Controller {
    connect() {
        const items = this.element.querySelectorAll('.reveal');
        this.observer = new IntersectionObserver((entries) => {
            entries.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('visible'); this.observer.unobserve(e.target); } });
        }, { threshold: 0.12 });
        items.forEach((el) => this.observer.observe(el));
    }
    disconnect() { this.observer?.disconnect(); }
}
