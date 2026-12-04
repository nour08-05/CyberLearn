import { Controller } from '@hotwired/stimulus';

/* Largeur des barres de progression fixée en JS (compatible CSP, sans style inline) */
export default class extends Controller {
    static values = { width: Number };
    connect() { requestAnimationFrame(() => { this.element.style.width = Math.max(0, Math.min(100, this.widthValue)) + '%'; }); }
}
