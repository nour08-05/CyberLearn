import { Controller } from '@hotwired/stimulus';

/* Demande une confirmation avant d'envoyer un formulaire sensible (suppression, annulation...) */
export default class extends Controller {
    static values = { message: { type: String, default: 'Confirmer cette action ?' } };

    connect() {
        this.handler = (e) => { if (!window.confirm(this.messageValue)) e.preventDefault(); };
        this.element.addEventListener('submit', this.handler);
    }

    disconnect() { this.element.removeEventListener('submit', this.handler); }
}
