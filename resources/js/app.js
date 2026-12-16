import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

if (document.querySelector('canvas[data-admin-chart]')) {
    import('./admin-charts').then(({ initAdminCharts }) => {
        initAdminCharts();
    });
}
