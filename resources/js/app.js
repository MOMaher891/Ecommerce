import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Global toast / notification dispatcher
window.toast = function (message, type = 'success') {
    window.dispatchEvent(new CustomEvent('notify', { detail: { message, type } }));
};

Alpine.start();
