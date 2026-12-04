import { Controller } from '@hotwired/stimulus';

/* Ajout / suppression d'indices dans le formulaire d'un défi (CollectionType) */
export default class extends Controller {
    static targets = ['list', 'template', 'addButton'];
    static values = { max: { type: Number, default: 3 }, index: Number };

    connect() { this.refresh(); }

    add(event) {
        event.preventDefault();
        if (this.listTarget.children.length >= this.maxValue) return;
        const html = this.templateTarget.innerHTML.replace(/__name__/g, this.indexValue++);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const item = wrapper.firstElementChild;
        const pos = item.querySelector('input[id$="_position"]');
        if (pos) pos.value = this.listTarget.children.length + 1;
        this.listTarget.append(item);
        this.refresh();
    }

    remove(event) {
        event.preventDefault();
        event.currentTarget.closest('[data-collection-item]').remove();
        this.refresh();
    }

    refresh() {
        if (this.hasAddButtonTarget) this.addButtonTarget.disabled = this.listTarget.children.length >= this.maxValue;
    }
}
