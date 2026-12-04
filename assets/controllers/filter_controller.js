import { Controller } from '@hotwired/stimulus';

/* Filtrage instantané des cartes (texte, catégorie, niveau) côté navigateur. */
export default class extends Controller {
    static targets = ['item', 'search', 'chip', 'empty', 'count'];
    static values = { key: { type: String, default: 'category' } };

    connect() { this.active = {}; this.apply(); }

    search() { this.apply(); }

    pick(event) {
        event.preventDefault();
        const { group, value } = event.currentTarget.dataset;
        this.active[group] = this.active[group] === value ? null : value;
        this.chipTargets.filter((c) => c.dataset.group === group)
            .forEach((c) => c.classList.toggle('active', c.dataset.value === this.active[group]));
        this.apply();
    }

    apply() {
        const q = (this.hasSearchTarget ? this.searchTarget.value : '').toLowerCase().trim();
        let visible = 0;
        this.itemTargets.forEach((item) => {
            const okText = !q || item.dataset.text.includes(q);
            const okGroups = Object.entries(this.active).every(([g, v]) => !v || item.dataset[g] === v);
            const show = okText && okGroups;
            item.hidden = !show;
            if (show) visible++;
        });
        if (this.hasEmptyTarget) this.emptyTarget.hidden = visible > 0;
        if (this.hasCountTarget) this.countTarget.textContent = visible;
    }
}
