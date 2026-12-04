import { Controller } from '@hotwired/stimulus';

/* Génère le slug à partir du titre tant que l'admin ne l'a pas modifié à la main */
export default class extends Controller {
    static targets = ['source', 'slug'];

    connect() {
        if (!this.hasSlugTarget || !this.hasSourceTarget) return;
        this.locked = this.slugTarget.value !== '';
        this.sourceTarget.addEventListener('input', () => this.update());
        this.slugTarget.addEventListener('input', () => this.lock());
    }

    update() {
        if (this.locked || !this.hasSlugTarget) return;
        this.slugTarget.value = this.sourceTarget.value
            .normalize('NFD').replace(/[̀-ͯ]/g, '')
            .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
    }

    lock() { this.locked = true; }
}
