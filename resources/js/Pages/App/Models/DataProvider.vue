<script setup lang="ts">
const props = defineProps<{
    dataProvider?: App.Data.DataProviderData;
}>();
</script>

<template>
    <div class="flex items-center space-x-1.5">
        <img
            v-if="props.dataProvider?.icon"
            :src="props.dataProvider.icon"
            class="h-3.5 w-3.5"
        />
        <span>{{ props.dataProvider?.name }}</span>
    </div>
</template>
