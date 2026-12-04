import { Controller } from '@hotwired/stimulus';

/* Terminal animé de la page d'accueil */
export default class extends Controller {
    static targets = ['output'];
    static values = { lines: Array, speed: { type: Number, default: 28 } };

    async connect() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            this.outputTarget.textContent = this.linesValue.join('\n');
            return;
        }
        this.stopped = false;
        for (const line of this.linesValue) {
            if (this.stopped) return;
            await this.type(line);
            this.outputTarget.textContent += '\n';
            await this.sleep(line.startsWith('$') ? 380 : 140);
        }
    }

    disconnect() { this.stopped = true; }

    async type(line) {
        const fast = !line.startsWith('$');
        for (const ch of line) {
            if (this.stopped) return;
            this.outputTarget.textContent += ch;
            await this.sleep(fast ? 6 : this.speedValue);
        }
    }

    sleep(ms) { return new Promise((r) => setTimeout(r, ms)); }
}
