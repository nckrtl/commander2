<script setup lang="ts">
import {
    Select,
    SelectTrigger,
    SelectValue,
    SelectContent,
    SelectItem,
} from "@livtoff/vue3";

const props = defineProps<{
    modelValue: any;
    relationships: App.Data.RelationshipData[];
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
    <Select v-model="computedModelValue">
        <SelectTrigger class="w-full">
            <SelectValue placeholder="Select a resource" />
        </SelectTrigger>

        <SelectContent>
            <SelectItem
                :value="JSON.stringify(relationship.id)"
                v-for="relationship in relationships"
                :key="relationship.id"
            >
                <div class="flex flex-col items-start space-y-0.5">
                    <span>{{ relationship.label }}</span>
                    <span class="text-xs opacity-50">{{
                        relationship.type
                    }}</span>
                </div>
            </SelectItem>
        </SelectContent>
    </Select>
</template>
