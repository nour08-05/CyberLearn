import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['source', 'label'];
    async copy() {
        await navigator.clipboard.writeText(this.sourceTarget.textContent.trim());
        const old = this.labelTarget.textContent;
        this.labelTarget.textContent = 'Copié !';
        setTimeout(() => { this.labelTarget.textContent = old; }, 1600);
    }
}
