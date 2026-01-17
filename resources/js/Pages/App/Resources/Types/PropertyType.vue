<script setup lang="ts">
import Group from "@/Pages/App/Resources/Types/Group.vue";
import Boolean from "@/Pages/App/Resources/Types/Boolean.vue";

const props = defineProps<{
    type: App.Enums.ResourceType;
}>();
</script>

<template>
    <Group v-if="props.type == 'group'" />
    <Boolean v-else-if="props.type == 'boolean'" />
    <div v-else>Unsupported type: {{ props.type }}</div>
</template>
