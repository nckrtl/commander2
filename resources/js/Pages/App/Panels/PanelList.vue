<script setup lang="ts">
import DataProvider from "@/Pages/App/Models/DataProvider.vue";
import ResourceProperty from "@/Pages/App/Resources/ResourceProperty.vue";

const props = defineProps<{
    resource: App.Data.ResourceData;
    panel?: object;
}>();
</script>

<template>
    <div class="space-y-[1px]">
        <InnerPanel class="px-4 py-3">
            <span class="font-medium">{{ props.panel?.title }}</span>
        </InnerPanel>
        <InnerPanel
            class="grid grid-cols-5 px-4 py-2"
            v-for="(item, index) in props.panel?.items"
            :key="index"
        >
            <span class="col-span-2 text-muted">{{ item.label }}</span>

            <ResourceProperty
                class="col-span-3"
                :resource="props.resource"
                :property="item.value"
            />
        </InnerPanel>
    </div>
</template>
