
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import '../css/app.css';

createInertiaApp({
    progress: {
        color: '#2563eb',
        delay: 200,
        includeCSS: true,
        showSpinner: false,
    },

    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue');

        return pages[`./Pages/${name}.vue`]();
    },

    setup({ el, App, props, plugin }) {
        createApp({
            render: () => h(App, props),
        })
            .use(plugin)
            .mount(el);

        const loader = document.getElementById('loader-inicial');
        if (loader) {
            loader.classList.add('loader-sumir');
            setTimeout(() => loader.remove(), 450);
        }
    },
});
