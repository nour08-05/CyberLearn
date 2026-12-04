import { Controller } from '@hotwired/stimulus';

/* Pluie de caractères façon « Matrix » en arrière-plan du héros */
export default class extends Controller {
    connect() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        this.canvas = document.createElement('canvas');
        this.canvas.className = 'matrix-canvas';
        this.element.prepend(this.canvas);
        this.ctx = this.canvas.getContext('2d');
        this.chars = '01アイウエオカキクケコ{}<>$#@CYBER'.split('');
        this.resize = this.resize.bind(this);
        window.addEventListener('resize', this.resize);
        this.resize();
        this.timer = setInterval(() => this.draw(), 55);
    }

    disconnect() {
        clearInterval(this.timer);
        window.removeEventListener('resize', this.resize);
        this.canvas?.remove();
    }

    resize() {
        this.canvas.width = this.element.offsetWidth;
        this.canvas.height = this.element.offsetHeight;
        this.fontSize = 14;
        this.drops = Array(Math.ceil(this.canvas.width / this.fontSize)).fill(0).map(() => Math.random() * -50);
    }

    draw() {
        const { ctx, canvas } = this;
        ctx.fillStyle = 'rgba(7, 10, 20, 0.12)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.font = `${this.fontSize}px monospace`;
        this.drops.forEach((y, i) => {
            ctx.fillStyle = Math.random() > 0.975 ? '#e0fbff' : 'rgba(0, 229, 255, 0.55)';
            ctx.fillText(this.chars[Math.floor(Math.random() * this.chars.length)], i * this.fontSize, y * this.fontSize);
            this.drops[i] = y * this.fontSize > canvas.height && Math.random() > 0.975 ? 0 : y + 1;
        });
    }
}
