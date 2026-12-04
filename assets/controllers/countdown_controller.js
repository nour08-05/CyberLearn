import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = { date: String };

    connect() { this.update(); this.timer = setInterval(() => this.update(), 1000); }
    disconnect() { clearInterval(this.timer); }

    update() {
        let s = Math.max(0, Math.floor((new Date(this.dateValue) - new Date()) / 1000));
        const d = Math.floor(s / 86400); s %= 86400;
        const h = Math.floor(s / 3600); s %= 3600;
        const m = Math.floor(s / 60); s %= 60;
        const pad = (n) => String(n).padStart(2, '0');
        this.element.textContent = d > 0 ? `J-${d} · ${pad(h)}:${pad(m)}:${pad(s)}` : `${pad(h)}:${pad(m)}:${pad(s)}`;
    }
}
