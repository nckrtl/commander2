<script setup>
const props = defineProps({
    color: [String],
});

const colors = computed(() => {
    switch (props.color) {
        case "red":
            return "bg-red-500";
        case "green":
            return "bg-emerald-900/50 text-emerald-500 ";
        case "yellow":
            return "bg-yellow-500";
        default:
            return "bg-gray-500";
    }
});
</script>

<template>
    <div
        class="inline-block rounded-full p-0.5 px-2 text-xs font-medium lowercase"
        :class="colors"
    >
        <slot></slot>
    </div>
</template>
