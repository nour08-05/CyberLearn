import { Controller } from '@hotwired/stimulus';
import confettiLib from 'canvas-confetti';

// sans Web Worker (blob:) pour rester compatible avec la CSP stricte
const confetti = confettiLib.create(null, { resize: true, useWorker: false });

/*
 * Soumission de flag sans rechargement : POST (jeton CSRF inclus) avec réponse JSON.
 * La vérification reste 100 % côté serveur ; le navigateur ne connaît jamais le flag.
 */
export default class extends Controller {
    static targets = ['input', 'button', 'result'];

    async submit(event) {
        event.preventDefault();
        if (!this.inputTarget.value.trim()) return;
        this.setLoading(true);
        try {
            const response = await fetch(this.element.action, {
                method: 'POST',
                body: new FormData(this.element),
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const data = await response.json();
            this.show(data);
        } catch (e) {
            this.show({ status: 'error', message: 'Erreur réseau, réessayez.' });
        } finally {
            this.setLoading(false);
        }
    }

    show(data) {
        const r = this.resultTarget;
        r.className = 'flag-result show ' + data.status;
        const icons = { correct: 'check-circle-fill', already: 'info-circle-fill', wrong: 'x-octagon-fill', limited: 'hourglass-split', error: 'exclamation-triangle-fill' };
        r.replaceChildren();
        const icon = document.createElement('i');
        icon.className = 'bi bi-' + (icons[data.status] || 'info-circle');
        const text = document.createElement('span');
        text.textContent = data.message; // textContent : jamais d'injection HTML
        r.append(icon, text);

        if (data.status === 'wrong') {
            this.element.classList.remove('shake');
            void this.element.offsetWidth;
            this.element.classList.add('shake');
            this.inputTarget.select();
        }
        if (data.status === 'correct') {
            this.celebrate(data);
        }
        if (data.status === 'limited' && data.retryAfter) {
            this.cooldown(data.retryAfter);
        }
    }

    celebrate(data) {
        const colors = ['#00e5ff', '#a855f7', '#22c55e', '#facc15'];
        confetti({ particleCount: 140, spread: 80, origin: { y: 0.6 }, colors, disableForReducedMotion: true });
        if (data.firstBlood) setTimeout(() => confetti({ particleCount: 90, angle: 120, spread: 60, origin: { x: 1 }, colors: ['#ef4444', '#f97316'] }), 300);
        this.inputTarget.disabled = true;
        this.buttonTarget.disabled = true;
        document.querySelectorAll('[data-score]').forEach((el) => { el.textContent = data.score; el.classList.add('bump'); });
        document.getElementById('challenge-card')?.classList.add('solved');
        (data.badges || []).forEach((b, i) => setTimeout(() => this.toast(b), 900 + i * 700));
    }

    toast(badge) {
        const t = document.createElement('div');
        t.className = 'badge-toast';
        const i = document.createElement('i');
        i.className = 'bi bi-' + badge.icon;
        const s = document.createElement('div');
        const small = document.createElement('small');
        small.textContent = 'Nouveau badge débloqué !';
        const strong = document.createElement('strong');
        strong.textContent = badge.name;
        s.append(small, strong);
        t.append(i, s);
        document.body.append(t);
        setTimeout(() => t.classList.add('out'), 4200);
        setTimeout(() => t.remove(), 4800);
    }

    cooldown(seconds) {
        this.buttonTarget.disabled = true;
        const label = this.buttonTarget.innerHTML;
        const tick = () => {
            if (seconds <= 0) { this.buttonTarget.disabled = false; this.buttonTarget.innerHTML = label; return; }
            this.buttonTarget.textContent = `Patientez ${seconds--} s`;
            setTimeout(tick, 1000);
        };
        tick();
    }

    setLoading(on) {
        this.buttonTarget.disabled = on;
        this.buttonTarget.classList.toggle('loading', on);
    }
}
