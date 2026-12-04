import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() { this.timer = setTimeout(() => this.dismiss(), 6000); }
    disconnect() { clearTimeout(this.timer); }
    dismiss() { this.element.classList.add('out'); setTimeout(() => this.element.remove(), 400); }
}
