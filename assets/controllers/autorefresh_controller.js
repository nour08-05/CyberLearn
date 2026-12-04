import { Controller } from '@hotwired/stimulus';

/* Recharge une turbo-frame à intervalle régulier (classement en direct, sans recharger la page) */
export default class extends Controller {
    static values = { interval: { type: Number, default: 30000 } };

    connect() {
        this.timer = setInterval(() => {
            if (document.hidden) return;
            if (!this.element.src) this.element.src = window.location.href;
            else this.element.reload();
        }, this.intervalValue);
    }

    disconnect() { clearInterval(this.timer); }
}
