<script setup lang="ts">
const props = defineProps<{
    property: object;
    dataProviderCredentials: App.Data.DataProviderCredentialData[];
}>();

const dataProviderCredential = computed(() => {
    return props.dataProviderCredentials.find(
        (credential) =>
            credential.id === props.property.data_provider_endpoint_id,
    );
});
</script>

<template>
    <div
        class="flex h-4 w-4 items-center justify-center rounded-full text-[0.6rem] font-semibold"
        :class="{
            'border border-gray-400/30 bg-gray-500/20 text-gray-300':
                !props.property.data_provider_endpoint_id,
        }"
    >
        <span v-if="!props.property.data_provider_endpoint_id">M</span>

        <img
            :title="dataProviderCredential.name"
            v-else
            :src="dataProviderCredential.dataProvider.icon"
            class="h-4 w-4"
        />
    </div>
</template>
