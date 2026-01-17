<script setup lang="ts">
import { Input } from "@livtoff/vue3";
import SelectRelationship from "@/Pages/App/Resources/SelectRelationship.vue";

const props = defineProps<{
    formPartial: any;
    property: any;
    relationships: App.Data.RelationshipData[];
    dataProviderCredentials: App.Data.DataProviderCredentialData[];
}>();
</script>

<template>
    <InnerPanel
        class="space-y-1.5 px-4 py-4 pt-3"
        @click.self="emitter.emit('open-property-editor', property)"
    >
        <div class="flex justify-between text-sm font-medium">
            <span>
                {{ property.label }}
            </span>
            <PropertySourceIndicator
                :property="property"
                :dataProviderCredentials="dataProviderCredentials"
            />
        </div>
        <template v-if="property.type === 'text' || property.type === 'number'">
            <Input
                :disabled="property.data_provider_endpoint_id !== null"
                v-model="formPartial['value']"
                v-if="property.type === 'text' || property.type === 'number'"
            />
        </template>
        <template v-if="property.type === 'relationship'">
            <SelectRelationship
                v-model="formPartial['value']"
                :relationships="relationships"
            />
        </template>
    </InnerPanel>
</template>
