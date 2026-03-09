import './bootstrap';

import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
Alpine.start();

// Make lucide available globally with all icons pre-configured
window.lucide = {
    createIcons: (options = {}) => {
        createIcons({
            icons,
            ...options
        });
    }
};

// Initial call
document.addEventListener('DOMContentLoaded', () => {
    window.lucide.createIcons();
});
