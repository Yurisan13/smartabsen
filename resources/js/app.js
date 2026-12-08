import './bootstrap';

// Livewire v4 bundles Alpine.js internally.
// We must use livewire:init (not livewire:initialized) to register stores
// BEFORE Livewire starts Alpine. Do NOT import Alpine or call Alpine.start().

document.addEventListener('livewire:init', () => {
    const Alpine = window.Alpine;

    Alpine.store('ui', {
        sidebarOpen: localStorage.getItem('siabsen-sidebar') !== 'false',
        darkMode: localStorage.getItem('siabsen-dark') === 'true',
        toasts: [],
        setSidebar(value) {
            this.sidebarOpen = value;
            localStorage.setItem('siabsen-sidebar', value ? 'true' : 'false');
        },
        toggleSidebar() {
            this.setSidebar(!this.sidebarOpen);
        },
        setDarkMode(value) {
            this.darkMode = value;
            localStorage.setItem('siabsen-dark', value ? 'true' : 'false');
        },
        toggleDarkMode() {
            this.setDarkMode(!this.darkMode);
        },
        toast(type, message, duration = 4000) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, type, message });
            setTimeout(() => this.dismiss(id), duration);
        },
        dismiss(id) {
            this.toasts = this.toasts.filter((toast) => toast.id !== id);
        },
    });
});

document.addEventListener('livewire:initialized', () => {
    const Alpine = window.Alpine;

    window.Livewire?.on('notify', (data) => {
        const detail = Array.isArray(data) ? data[0] : data;
        Alpine.store('ui').toast(detail.type ?? 'info', detail.message ?? '', detail.duration ?? 4000);
    });

    window.Livewire?.on('swal', (data) => {
        const detail = Array.isArray(data) ? data[0] : data;
        const confirmed = window.confirm(`${detail.title ?? 'Konfirmasi'}\n\n${detail.text ?? ''}`);

        if (confirmed && detail.onConfirm) {
            window.Livewire.dispatch(detail.onConfirm, detail.params ?? {});
        }
    });

    window.Livewire?.on('play-sound', (data) => {
        const detail = Array.isArray(data) ? data[0] : data;
        const map = {
            beep: '/sounds/beep.mp3',
            success: '/sounds/success.mp3',
            error: '/sounds/error.mp3',
        };
        const src = map[detail.sound];

        if (src) {
            const audio = new Audio(src);
            audio.volume = 0.5;
            audio.play().catch(() => {});
        }
    });

    window.Livewire?.on('confetti', () => {
        Alpine.store('ui').toast('success', 'Berhasil diproses.');
    });

    window.Livewire?.on('scroll-top', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    window.Livewire?.on('reload', () => window.location.reload());
    window.Livewire?.on('redirect', (data) => {
        const detail = Array.isArray(data) ? data[0] : data;
        window.location.href = detail.url;
    });
    window.Livewire?.on('print', () => window.print());
    window.Livewire?.on('copy', (data) => {
        const detail = Array.isArray(data) ? data[0] : data;
        navigator.clipboard.writeText(detail.text).then(() => {
            Alpine.store('ui').toast('success', 'Disalin ke clipboard!');
        });
    });
    window.Livewire?.on('shake-form', () => {
        document.querySelector('[data-shakeable]')?.classList.add('animate-shake');
        setTimeout(() => {
            document.querySelector('[data-shakeable]')?.classList.remove('animate-shake');
        }, 500);
    });
});
