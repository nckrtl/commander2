<script setup lang="ts">
const props = defineProps<{
    classInner?: string;
}>();
</script>

<template>
    <div class="relative p-[2.5px] py-[3px]">
        <div
            class="absolute -left-[0.5px] -right-[0.5px] top-0 h-full w-[calc(100%+1px)] border border-[#222222]"
        ></div>

        <div
            class="absolute -bottom-0 -right-[0.5px] h-2 w-2 border-b border-r border-[#393939]"
        ></div>
        <div
            class="absolute -bottom-0 -left-[0.5px] h-2 w-2 border-b border-l border-[#393939]"
        ></div>
        <div
            class="absolute -right-[0.5px] -top-0 h-2 w-2 border-r border-t border-[#393939]"
        ></div>
        <div
            class="absolute -left-[0.5px] -top-0 h-2 w-2 border-l border-t border-[#393939]"
        ></div>

        <div class="relative" :class="props.classInner">
            <slot></slot>
        </div>
    </div>
</template>
