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
    dataProviderCredentials: App.Data.DataProviderCredentialData[];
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
    <Select label="Default source" class="w-full" v-model="computedModelValue">
        <SelectTrigger class="w-full">
            <SelectValue placeholder="Select a type" />
        </SelectTrigger>
        <SelectContent>
            <SelectItem :value="JSON.stringify(null)">
                <div class="flex space-x-2">
                    <div
                        class="flex h-5 w-5 items-center justify-center rounded-full bg-gray-500"
                    >
                        M
                    </div>
                    <span>Manual</span>
                </div>
            </SelectItem>
            <SelectItem
                :value="JSON.stringify(dataProviderCredential.id)"
                v-for="dataProviderCredential in props.dataProviderCredentials"
                :key="dataProviderCredential.id"
            >
                <div class="flex items-center space-x-2">
                    <img
                        :src="dataProviderCredential.dataProvider.icon"
                        class="h-4 w-4"
                    />
                    <span>
                        {{ dataProviderCredential.name }}
                    </span>
                </div>
            </SelectItem>
        </SelectContent>
    </Select>
</template>
