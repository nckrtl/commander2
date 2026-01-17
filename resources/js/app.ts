import "./bootstrap";

import "clockwork-browser/toolbar";
import { createApp, h, DefineComponent } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";

import { trail } from "momentum-trail";
import routes from "./routes/routes.json";

import AppLayout from "./Layouts/AppLayout.vue";
import PublicLayout from "./Layouts/PublicLayout.vue";

const appName = document.title || "Raptor";

createInertiaApp({
    title: (title: string) => (title ? `${appName} - ${title}` : `${appName}`),
    resolve: (name: string) => {
        const pages = import.meta.glob<DefineComponent>("./Pages/**/*.vue", {
            eager: true,
        });
        const page = pages[`./Pages/${name}.vue`];

        if (name.startsWith("App")) {
            page.default.layout = AppLayout;
        } else {
            page.default.layout = PublicLayout;
        }

        return page;
    },

    setup({ el, App, props, plugin }) {
        createApp({
            setup() {
                return () => h(App, props);
            },
        })
            .use(plugin)
            .use(trail, { routes, absolute: false })
            .mount(el);
    },
    progress: {
        color: "#4B5563",
    },
});
