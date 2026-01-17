<script setup lang="ts">
import {
    Input,
    Button,
    Select,
    SelectTrigger,
    SelectValue,
    SelectContent,
    SelectItem,
} from "@livtoff/vue3";

const setValue = ref(2);

const endpoints = [
    {
        id: 1,
        name: "Endpoint 1",
        endpoint: "https://example.com/endpoint1",
    },
    {
        id: 2,
        name: "Endpoint 2",
        endpoint: "https://example.com/endpoint2",
    },
    {
        id: 3,
        name: "Endpoint 3",
        endpoint: "https://example.com/endpoint3",
    },
];

const computedValue = computed<string | undefined>({
    get: () => {
        return JSON.stringify(setValue.value);
    },
    set: (value) => {
        if (value === undefined) {
            setValue.value = 0;
            return;
        }

        setValue.value = JSON.parse(value);
    },
});
</script>

<template>
    <div>
        {{ setValue }}
        {{ typeof setValue }}
        <Select label="Default endpoint" class="w-full" v-model="computedValue">
            <SelectTrigger class="w-full">
                <SelectValue placeholder="Select an endpoint" />
            </SelectTrigger>

            <SelectContent>
                <SelectItem :value="JSON.stringify('manual')">
                    <div class="flex flex-col items-start space-y-0.5">
                        <span>Manual</span>
                    </div>
                </SelectItem>
                <SelectItem
                    :value="JSON.stringify(endpoint.id)"
                    v-for="endpoint in endpoints"
                    :key="endpoint.id"
                >
                    <div class="flex flex-col items-start space-y-0.5">
                        <span>{{ endpoint.name }}</span>
                        <span class="text-xs opacity-50">{{
                            endpoint.endpoint
                        }}</span>
                    </div>
                </SelectItem>
            </SelectContent>
        </Select>
    </div>
</template>
