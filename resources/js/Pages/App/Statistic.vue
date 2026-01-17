<script setup lang="ts">
const props = defineProps<{
    label: string | number;
    stat: string | number;
}>();
</script>

<template>
    <div class="flex h-full w-full flex-col space-y-2 bg-[#1A1A1A] p-4">
        <span class="text-xs font-medium text-white/50">
            {{ props.label ?? "Set a label" }}
        </span>
        <span class="text-3xl font-medium text-[#D9D9D9]">
            {{ props.stat }}
        </span>
    </div>
</template>
