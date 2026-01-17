const fs = require("fs");
const path = require("path");

const componentsDir = path.resolve(
    __dirname,
    "./resources/js/types/components.d.ts",
);
let components = [];

if (fs.existsSync(componentsDir)) {
    const content = fs.readFileSync(componentsDir, "utf-8");
    const regex = /export\s+interface\s+GlobalComponents\s+{([^}]*)}/s;
    const match = content.match(regex);

    if (match && match[1]) {
        components = match[1]
            .split("\n")
            .map((line) => line.trim().split(":")[0])
            .filter(Boolean);
    }
}

components.push("Input");

module.exports = {
    env: {
        browser: true,
        es2022: true,
    },
    extends: [
        "eslint:recommended",
        "plugin:@typescript-eslint/recommended",
        "plugin:vue/vue3-essential",
        "plugin:prettier/recommended",
    ],
    overrides: [
        {
            env: {
                node: true,
            },
            files: [".eslintrc.{js,cjs}"],
            parserOptions: {
                sourceType: "script",
            },
        },
    ],
    parserOptions: {
        ecmaVersion: "latest",
        parser: "@typescript-eslint/parser",
        sourceType: "module",
    },
    plugins: ["@typescript-eslint", "vue"],
    rules: {
        "@typescript-eslint/no-explicit-any": "off",
        "@typescript-eslint/no-unused-vars": "off",
        "@typescript-eslint/no-inferrable-types": "off",
        "vue/multi-word-component-names": "off",
        "vue/component-api-style": ["error", ["script-setup", "composition"]],
        "vue/component-name-in-template-casing": "error",
        // "vue/block-lang": ["error", { script: { lang: "ts" } }],
        "vue/define-macros-order": [
            "error",
            {
                order: ["defineProps", "defineEmits"],
            },
        ],
        "vue/define-emits-declaration": ["error", "type-based"],
        "vue/define-props-declaration": ["error", "type-based"],
        "vue/no-undef-components": [
            "error",
            {
                ignorePatterns: components,
            },
        ],
        "vue/no-unused-refs": "error",
        "vue/valid-template-root": "off",
        "vue/no-v-html": "off",
        "no-undef": "off",
        "vue/no-mutating-props": "off",
    },
    ignorePatterns: ["*.d.ts"],
    parser: "vue-eslint-parser",
};
