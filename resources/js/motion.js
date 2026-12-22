/**
 * InterPort Motion: comportamientos Alpine de los componentes <x-motion::*>.
 * Registro: document.addEventListener('alpine:init', () => window.Alpine.plugin(motion));
 */
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)');

const tabs = (value) => ({
    value,
    observer: null,

    init() {
        this.value ??= this.tabs()[0]?.dataset.tab ?? null;
        this.observer = new ResizeObserver(() => this.place());
        this.observer.observe(this.$el);
        this.$watch('value', () => this.$nextTick(() => this.place()));
        this.$nextTick(() => {
            this.place();
            // La primera posición no se anima.
            requestAnimationFrame(() => requestAnimationFrame(() => (this.$refs.indicator.dataset.ready = '')));
        });
    },

    destroy() {
        this.observer?.disconnect();
    },

    tabs() {
        return [...this.$root.querySelectorAll('[role=tab]')];
    },

    place() {
        const tab = this.tabs().find((el) => el.dataset.tab === String(this.value));
        this.$refs.indicator.style.transform = tab
            ? `translateX(${tab.offsetLeft}px) scaleX(${tab.offsetWidth})`
            : 'scaleX(0)';
    },

    move(event) {
        const list = this.tabs();
        const current = list.indexOf(event.target.closest('[role=tab]'));
        const next = {
            ArrowRight: (current + 1) % list.length,
            ArrowLeft: (current - 1 + list.length) % list.length,
            Home: 0,
            End: list.length - 1,
        }[event.key];

        if (next === undefined) return;

        event.preventDefault();
        this.value = list[next].dataset.tab;
        list[next].focus();
    },
});

const number = () => ({
    observer: null,

    init() {
        this.render();
        requestAnimationFrame(() => requestAnimationFrame(() => (this.$refs.visual.dataset.ready = '')));
        this.observer = new MutationObserver(() => this.render());
        this.observer.observe(this.$el, { attributes: true, attributeFilter: ['data-text'] });
    },

    destroy() {
        this.observer?.disconnect();
    },

    // Se compara de derecha a izquierda para que las unidades sigan siendo unidades al crecer la cifra.
    render() {
        const visual = this.$refs.visual;
        const text = [...this.$root.dataset.text];

        if (!visual.dataset.built) {
            visual.replaceChildren();
            visual.dataset.built = '';
        }

        while (visual.children.length > text.length) visual.firstElementChild.remove();
        while (visual.children.length < text.length) visual.prepend(document.createElement('span'));

        text.forEach((char, index) => {
            const slot = visual.children[index];

            if (!/\d/.test(char)) {
                slot.className = '';
                slot.textContent = char === ' ' ? '\u00a0' : char;
                return;
            }

            if (!slot.classList.contains('motion-digit')) {
                const strip = document.createElement('span');
                strip.append(...[...'0123456789'].map((d) => Object.assign(document.createElement('span'), { textContent: d })));
                slot.className = 'motion-digit';
                slot.replaceChildren(strip);
            }

            slot.firstElementChild.style.setProperty('--digit', char);
        });
    },
});

const hold = (duration) => ({
    timer: null,
    armed: false,
    pressed: false,

    init() {
        this.$el.style.setProperty('--motion-hold', `${duration}ms`);
    },

    destroy() {
        this.cancel();
        clearTimeout(this.armedTimer);
    },

    start(event) {
        if (this.$root.disabled || this.timer || event.button > 0) return;

        this.pressed = true;
        this.$root.dataset.holding = '';
        this.timer = setTimeout(() => this.confirm(), duration);
    },

    cancel() {
        clearTimeout(this.timer);
        this.timer = null;
        delete this.$root.dataset.holding;
    },

    // Lectores de pantalla y control por voz solo emiten un clic: confirman con un segundo clic.
    click() {
        if (this.pressed) {
            this.pressed = false;
            return;
        }

        if (this.armed) {
            this.confirm();
            return;
        }

        this.armed = true;
        this.armedTimer = setTimeout(() => (this.armed = false), 4000);
    },

    confirm() {
        this.cancel();
        clearTimeout(this.armedTimer);
        this.armed = false;
        this.$root.dispatchEvent(new CustomEvent('motion-held', { bubbles: true }));
    },
});

// Matriz de Bayer 4×4: convierte un degradado en trama de puntos.
const BAYER = [0, 8, 2, 10, 12, 4, 14, 6, 3, 11, 1, 9, 15, 7, 13, 5].map((n) => (n + 0.5) / 16);

const dither = ({ cell, opacity }) => ({
    frame: null,
    visible: false,
    last: 0,

    init() {
        this.query = reducedMotion();
        this.onChange = () => this.play();
        this.query.addEventListener('change', this.onChange);
        this.resizer = new ResizeObserver(() => this.draw(this.last));
        this.resizer.observe(this.$el);
        this.watcher = new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            this.play();
        });
        this.watcher.observe(this.$el);
    },

    destroy() {
        cancelAnimationFrame(this.frame);
        this.query.removeEventListener('change', this.onChange);
        this.resizer.disconnect();
        this.watcher.disconnect();
    },

    play() {
        cancelAnimationFrame(this.frame);
        if (!this.visible || this.query.matches) return;

        const step = (time) => {
            // 12 cuadros por segundo bastan para una textura y casi no usan CPU.
            if (time - this.last > 83) this.draw(time);
            this.frame = requestAnimationFrame(step);
        };
        this.frame = requestAnimationFrame(step);
    },

    draw(time) {
        this.last = time;
        const canvas = this.$root;
        const width = Math.ceil(canvas.clientWidth / cell);
        const height = Math.ceil(canvas.clientHeight / cell);
        if (!width || !height) return;

        if (canvas.width !== width || canvas.height !== height) Object.assign(canvas, { width, height });

        const context = canvas.getContext('2d');
        const t = time / 4000;
        context.clearRect(0, 0, width, height);
        context.fillStyle = getComputedStyle(canvas).color;
        context.globalAlpha = opacity;

        for (let y = 0; y < height; y++) {
            for (let x = 0; x < width; x++) {
                const wave = Math.sin(x / 17 + t) + Math.sin(y / 11 - t * 0.7) + Math.sin((x + y) / 23 + t * 0.5);
                if ((wave / 6 + 0.5) * (y / height) > BAYER[(y % 4) * 4 + (x % 4)]) context.fillRect(x, y, 1, 1);
            }
        }
    },
});

export default function motion(Alpine) {
    Alpine.data('motionTabs', tabs);
    Alpine.data('motionNumber', number);
    Alpine.data('motionHold', hold);
    Alpine.data('motionDither', dither);
}
