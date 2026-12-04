import { Controller } from '@hotwired/stimulus';

/* Jauge de robustesse du mot de passe (indicative, la règle réelle est côté serveur) */
export default class extends Controller {
    connect() {
        this.meter = document.createElement('div');
        this.meter.className = 'pw-meter';
        this.bar = document.createElement('span');
        this.label = document.createElement('small');
        this.meter.append(this.bar);
        this.element.after(this.meter, this.label);
        this.check();
    }

    check() {
        const v = this.element.value;
        let score = 0;
        if (v.length >= 12) score++;
        if (v.length >= 16) score++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;
        const levels = ['Très faible', 'Faible', 'Moyen', 'Bon', 'Fort', 'Excellent'];
        this.meter.dataset.level = score;
        this.bar.style.width = (score / 5) * 100 + '%';
        this.label.textContent = v ? 'Robustesse : ' + levels[score] : '12 caractères minimum, lettres et chiffres.';
        this.label.className = 'form-text pw-label';
    }
}
