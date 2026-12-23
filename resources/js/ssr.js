import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';

const appName = 'Costurart';

createServer((page) =>
    createInertiaApp({
        page,
        render: renderToString,
        title: (title) => title || appName,
        resolve: (name) => {
            const pages = import.meta.glob('./Pages/**/*.vue');

            return pages[`./Pages/${name}.vue`]().then((modulo) => modulo.default);
        },
        setup({ el, App, props, plugin }) {
            return createSSRApp({ render: () => h(App, props) }).use(plugin);
        },
    })
);
