<script setup lang="ts">
const props = defineProps<{
    type: string;
}>();
</script>

<template>
    <div
        class="flex h-4 w-4 items-center justify-center rounded-full text-[0.6rem] font-semibold"
        :class="{
            'border border-yellow-400/30 bg-yellow-500/20 text-yellow-400':
                props.type === 'text',
            'border border-emerald-400/30 bg-emerald-500/20 text-emerald-400':
                props.type === 'boolean',
            'border border-sky-400/30 bg-sky-500/20 text-sky-400':
                props.type === 'number',
            'border border-indigo-400/30 bg-indigo-500/20 text-indigo-400':
                props.type === 'group',
            'border border-red-400/30 bg-red-500/20 text-red-400':
                props.type === 'relationship',
        }"
    >
        <span v-if="props.type === 'text'">T</span>
        <span v-if="props.type === 'boolean'">B</span>
        <span v-if="props.type === 'number'">N</span>
        <span v-if="props.type === 'group'">G</span>
        <span v-if="props.type === 'relationship'">R</span>
    </div>
</template>
