<script setup lang="ts">
import PropertyList from "@/Pages/App/Resources/Templates/PropertyList.vue";
import DataSourceForm from "@/Pages/App/Resources/Templates/DataSourceForm.vue";

const props = defineProps<{
    property: App.Data.ResourcePropertyData;
}>();
</script>

<template>
    <div class="relative bg-[#111111] px-[3px] py-[2px]">
        <Panel>
            <div class="flex space-x-[1px]">
                <InnerPanel class="px-4 pb-4 pt-2">
                    <Input v-model="props.property.type" label="Type" />
                </InnerPanel>
                <InnerPanel class="px-4 pb-4 pt-2">
                    <Input v-model="props.property.label" label="Label" />
                </InnerPanel>
                <InnerPanel class="px-4 pb-4 pt-2">
                    <Input v-model="props.property.id" label="Key" />
                </InnerPanel>
                <InnerPanel class="px-4 pb-4 pt-2">
                    <Input v-model="props.property.source" label="Source" />
                </InnerPanel>
            </div>
        </Panel>
        <Panel class="-mt-[1px]">
            <PropertyList
                v-if="props.property.type === 'group'"
                :level="1"
                :properties="props.property.config.properties"
                :parent="props.property"
            />
            <DataSourceForm :property="props.property" v-else />
        </Panel>
    </div>
</template>
