<script setup>
const props = defineProps({
    status: [String],
});

const colors = computed(() => {
    switch (props.status) {
        case "online":
        case "running":
        case "up":
            return "bg-gradient-to-t from-emerald-500 to-emerald-400 border-emerald-900";
        case "offline":
            return "bg-red-500";
        case "warning":
            return "bg-yellow-500";
        default:
            return "bg-gray-500";
    }
});
</script>

<template>
    <div class="h-3 w-3 rounded-full border-2" :class="colors"></div>
</template>
