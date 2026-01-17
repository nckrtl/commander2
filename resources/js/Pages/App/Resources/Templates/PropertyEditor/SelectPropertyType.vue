<script setup lang="ts">
import {
    Select,
    SelectTrigger,
    SelectValue,
    SelectContent,
    SelectItem,
} from "@livtoff/vue3";

const props = defineProps<{
    propertyTypes: App.Data.ResourcePropertyTypeData[];
    modelValue: string | number | undefined;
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
    <Select label="Property type" class="w-full" v-model="computedModelValue">
        <SelectTrigger class="w-full">
            <SelectValue placeholder="Select a type" />
        </SelectTrigger>
        <SelectContent>
            <SelectItem
                :value="JSON.stringify(propertyType.type)"
                v-for="propertyType in props.propertyTypes"
                :key="propertyType.type"
            >
                <div class="flex items-center space-x-2">
                    <PropertyTypeIndicator :type="propertyType.type" />
                    <span>{{ propertyType.label }}</span>
                </div>
            </SelectItem>
        </SelectContent>
    </Select>
</template>
