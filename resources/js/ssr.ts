import "../css/app.css";

import { createSSRApp, h, DefineComponent } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import createServer from "@inertiajs/vue3/server";
import { renderToString } from "@vue/server-renderer";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { Page } from "@inertiajs/core";
import { trail } from "momentum-trail";
import routes from "./routes/routes.json";

createServer((page: Page) =>
    createInertiaApp({
        page,
        render: renderToString,
        title: (title) => `${title} - Raptor`,
        resolve: (name) => {
            return resolvePageComponent(
                `./Pages/${name}.vue`,
                import.meta.glob<DefineComponent>("./Pages/**/*.vue"),
            );
        },
        setup({ App, props, plugin }) {
            createSSRApp({ render: () => h(App, props) })
                .use(plugin)
                .use(trail, {
                    routes,
                    absolute: false,
                    url: props.initialPage.url,
                });
        },
        progress: {
            color: "#4B5563",
        },
    }),
);
