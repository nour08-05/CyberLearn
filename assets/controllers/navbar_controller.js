import { Controller } from '@hotwired/stimulus';

/* Menu mobile + menus déroulants (remplace le JS de Bootstrap) */
export default class extends Controller {
    static targets = ['menu'];

    toggle() {
        this.menuTarget.classList.toggle('show');
        this.element.classList.toggle('menu-open');
    }

    dropdown(event) {
        event.preventDefault();
        event.stopPropagation();
        const menu = event.currentTarget.nextElementSibling;
        const open = menu.classList.contains('show');
        this.element.querySelectorAll('.dropdown-menu.show').forEach((m) => m.classList.remove('show'));
        if (!open) menu.classList.add('show');
    }

    close(event) {
        if (!this.element.contains(event.target)) {
            this.element.querySelectorAll('.dropdown-menu.show').forEach((m) => m.classList.remove('show'));
        }
    }

    connect() {
        this.boundClose = this.close.bind(this);
        document.addEventListener('click', this.boundClose);
        this.onScroll = () => this.element.classList.toggle('scrolled', window.scrollY > 10);
        window.addEventListener('scroll', this.onScroll, { passive: true });
        this.onScroll();
    }

    disconnect() {
        document.removeEventListener('click', this.boundClose);
        window.removeEventListener('scroll', this.onScroll);
    }
}
