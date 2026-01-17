import { defineConfig, loadEnv } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";
import autoimport from "unplugin-auto-import/vite";
import components from "unplugin-vue-components/vite";
import eslintPlugin from "vite-plugin-eslint";
import { watch } from "vite-plugin-watch";
import path from "path";

export default (mode) => {
    process.env = { ...process.env, ...loadEnv(mode, process.cwd()) };

    const aliases = () => {
        if (process.env.NODE_ENV === "production") {
            return {
                "@/": path.resolve(__dirname, "./resources/js"),
            };
        }

        return [
            {
                find: /^@\//,
                replacement: "@/",
                async customResolver(source, importer) {
                    let resolvedPath = "";
                    // check if the import happens inside the package directory
                    if (importer?.includes("vue3.livtoff")) {
                        resolvedPath = path.resolve(
                            __dirname,
                            "../vue3.livtoff/src",
                            source.replace("@/", ""),
                        );
                    } else {
                        resolvedPath = path.resolve(
                            __dirname,
                            "./resources/js",
                            source.replace("@/", ""),
                        );
                    }

                    // use Vite's (in fact, rollup's) resolution function
                    return (await this.resolve(resolvedPath))?.id;
                },
            },
            {
                find: /^@livtoff\/vue3/,
                replacement: path.resolve(
                    __dirname,
                    "../vue3.livtoff/index.ts",
                ),
            },
        ];
    };

    return defineConfig({
        resolve: {
            alias: aliases(),
        },
        plugins: [
            laravel({
                input: "resources/js/app.ts",
                ssr: "resources/js/ssr.ts",
                valetTls: process.env.VITE_VALET_HOST,
            }),
            vue({
                template: {
                    transformAssetUrls: {
                        base: null,
                        includeAbsolute: false,
                    },
                },
                script: {
                    globalTypeFiles: ["./resources/js/types/generated.d.ts"],
                },
            }),
            eslintPlugin(),

            autoimport({
                vueTemplate: true,
                include: [
                    /\.vue$/,
                    /\.vue\?vue/, // .vue
                ],
                dts: "./resources/js/types/auto-imports.d.ts",
                imports: [
                    "vue",
                    "@vueuse/core",
                    {
                        "@inertiajs/vue3": [
                            "router",
                            "useForm",
                            "usePage",
                            "Link",
                        ],
                        "@livtoff/vue3": ["emitter", "JsonViewer", "Input"],
                        "momentum-trail": ["route", "current"],
                    },
                ],
                dirs: ["./resources/js"],
            }),
            components({
                dirs: ["resources/js"],
                dts: "resources/js/types/components.d.ts",
                resolvers: [
                    (name: string) => {
                        const components = ["Link"];

                        if (components.includes(name)) {
                            return {
                                name: name,
                                from: "@inertiajs/vue3",
                            };
                        }
                    },
                    (name: string) => {
                        const components = ["Label", "Input"];

                        if (components.includes(name)) {
                            return {
                                name: name,
                                from: "@livtoff/vue3",
                            };
                        }
                    },
                ],
            }),
            watch({
                pattern: "app/{Data,Enums}/**/*.php",
                command: "php artisan typescript:transform",
            }),
            watch({
                pattern: "routes/*.php",
                command: "php artisan trail:generate",
            }),
            watch({
                pattern: "app/{Data,Enums}/**/*.php",
                command: "npm run generate-enums",
            }),
        ],
    });
};
