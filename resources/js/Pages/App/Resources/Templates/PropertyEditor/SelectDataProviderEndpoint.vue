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

const props = defineProps<{
    dataProviderEndpoints: [];
    modelValue: string | number | null;
}>();

const emit = defineEmits<{
    (event: "update:modelValue", value: string | number | null): void;
}>();

const computedModelValue = computed<string | null>({
    get: () => {
        return JSON.stringify(props.modelValue);
    },
    set: (value) => {
        if (value === null) {
            emit("update:modelValue", null);
            return;
        }

        emit("update:modelValue", JSON.parse(value));
    },
});
</script>

<template>
    <Select
        label="Default endpoint"
        class="w-full"
        v-model="computedModelValue"
    >
        <SelectTrigger class="w-full">
            <SelectValue placeholder="Select an endpoint" />
        </SelectTrigger>

        <SelectContent>
            <SelectItem
                :value="JSON.stringify(endpoint.id)"
                v-for="endpoint in dataProviderEndpoints"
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
</template>
