<script setup lang="ts">
import {
    Input,
    Button,
    Select,
    SelectTrigger,
    SelectValue,
    SelectContent,
    SelectItem,
} from "@livtoff/vue3";

import Property from "@/Pages/App/Resources/Templates/Property.vue";

const props = defineProps<{
    state: object;
    propertyTypes: App.Data.ResourcePropertyTypeData[];
    dataProviderCredentials: App.Data.DataProviderCredentialData[];
}>();

const selectedDataProviderCredential = computed(() => {
    return props.dataProviderCredentials.find((credential) => {
        if (selectedDataProviderCredentialId.value !== "manual") {
            return credential.id == selectedDataProviderCredentialId.value;
        }

        return credential.enpoints.find(
            (endpoint) =>
                endpoint.id == props.state.property.data_provider_endpoint_id,
        );
    });
});

const selectedEndpoint = computed(() => {
    if (selectedDataProviderCredentialId.value === "manual") {
        return null;
    }

    return selectedDataProviderCredential.value?.dataProvider.endpoints.find(
        (endpoint) =>
            endpoint.id == props.state.property.data_provider_endpoint_id,
    );
});

const selectedDataProviderCredentialId = ref("manual");

onMounted(() => {
    if (!selectedEndpoint.value) {
        return;
    }

    if (!props.state.property.config.urlParameters) {
        props.state.property.config.urlParameters = {};
    }

    for (const [key, field] of Object.entries(selectedEndpoint.value.config)) {
        if (!props.state.property.config.urlParameters[field.key]) {
            props.state.property.config.urlParameters[field.key] = null;
        }
    }

    selectedDataProviderCredentialId.value =
        selectedDataProviderCredential.value?.id ?? "manual";
});
</script>

<template>
    <div v-if="state.open">
        <div
            class="fixed right-0 top-0 z-50 h-full w-full bg-[#000]/50"
            @click.self="state.open = !state.open"
        ></div>
        <div
            class="fixed right-0 top-0 z-50 h-full w-full max-w-xl bg-[#1a1a1a]"
        >
            <div
                class="w-[calc(100%+1px)] -translate-x-[1px] bg-[#111] p-[2px]"
            >
                <Panel>
                    <div class="space-y-0.5">
                        <InnerPanel class="p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-base font-medium">
                                    {{ state.property.label ?? "Property" }}
                                </span>
                                <Button size="sm" @click="state.open = false">
                                    Close
                                </Button>
                            </div>
                        </InnerPanel>
                    </div>
                </Panel>
                <Panel class="-mt-[1px]">
                    <div class="space-y-0.5">
                        <InnerPanel class="px-4 pb-4 pt-3">
                            <Select
                                label="Property type"
                                class="w-full"
                                v-model="state.property.type"
                            >
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select a type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem
                                        :value="
                                            JSON.stringify(propertyType.type)
                                        "
                                        v-for="propertyType in props.propertyTypes"
                                        :key="propertyType.type"
                                    >
                                        <div
                                            class="flex items-center space-x-2"
                                        >
                                            <PropertyTypeIndicator
                                                :type="propertyType.type"
                                            />
                                            <span>{{
                                                propertyType.label
                                            }}</span>
                                        </div>
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </InnerPanel>
                    </div>
                </Panel>
                <Panel class="-mt-[1px]">
                    <div class="grid grid-cols-2 gap-[1px]">
                        <InnerPanel class="px-4 pb-4 pt-3">
                            <Input
                                label="Label"
                                class="w-full"
                                v-model="state.property.label"
                            />
                        </InnerPanel>
                        <InnerPanel class="px-4 pb-4 pt-3">
                            <Input
                                label="Key"
                                class="w-full"
                                v-model="state.property.key"
                                @change="state.property.keyEdited = true"
                            />
                        </InnerPanel>
                    </div>
                </Panel>
                <template v-if="state.property.type !== 'group'">
                    <Panel class="-mt-[1px]">
                        <div class="grid grid-cols-2 gap-[1px]">
                            <InnerPanel class="col-span-2 px-4 pb-4 pt-3">
                                <Select
                                    label="Source"
                                    class="w-full"
                                    v-model="selectedDataProviderCredentialId"
                                >
                                    <SelectTrigger class="w-full">
                                        <SelectValue
                                            placeholder="Select a type"
                                        />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            :value="JSON.stringify('manual')"
                                        >
                                            <div class="flex space-x-2">
                                                <div
                                                    class="flex h-5 w-5 items-center justify-center rounded-full bg-gray-500"
                                                >
                                                    M
                                                </div>
                                                <span>Manual</span>
                                            </div>
                                        </SelectItem>
                                        <SelectItem
                                            :value="
                                                JSON.stringify(
                                                    dataProviderCredential.id,
                                                )
                                            "
                                            v-for="dataProviderCredential in props.dataProviderCredentials"
                                            :key="dataProviderCredential.id"
                                        >
                                            <div
                                                class="flex items-center space-x-2"
                                            >
                                                <img
                                                    :src="
                                                        dataProviderCredential
                                                            .dataProvider.icon
                                                    "
                                                    class="h-4 w-4"
                                                />
                                                <span>{{
                                                    dataProviderCredential.name
                                                }}</span>
                                            </div>
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </InnerPanel>

                            <template
                                v-if="
                                    selectedDataProviderCredentialId !==
                                    'manual'
                                "
                            >
                                <InnerPanel class="col-span-2 px-4 pb-4 pt-2">
                                    <Select
                                        label="Endpoint"
                                        class="w-full"
                                        v-model="
                                            state.property
                                                .data_provider_endpoint_id
                                        "
                                    >
                                        <SelectTrigger class="w-full">
                                            <SelectValue
                                                placeholder="Select an endpoint"
                                            />
                                        </SelectTrigger>

                                        <SelectContent>
                                            <SelectItem
                                                :value="
                                                    JSON.stringify(endpoint.id)
                                                "
                                                v-for="endpoint in selectedDataProviderCredential
                                                    ?.dataProvider.endpoints"
                                                :key="endpoint.id"
                                            >
                                                <div
                                                    class="flex flex-col items-start space-y-0.5"
                                                >
                                                    <span>{{
                                                        endpoint.name
                                                    }}</span>
                                                    <span
                                                        class="text-xs opacity-50"
                                                        >{{
                                                            endpoint.endpoint
                                                        }}</span
                                                    >
                                                </div>
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                </InnerPanel>
                                <InnerPanel
                                    class="col-span-2 px-4 pb-4 pt-3"
                                    v-for="field in selectedEndpoint.config"
                                    :key="field.key"
                                >
                                    <Input
                                        v-if="
                                            state.property.config
                                                .urlParameters &&
                                            state.property.config.urlParameters[
                                                field.key
                                            ] !== undefined
                                        "
                                        :label="field.label"
                                        class="w-full"
                                        v-model="
                                            state.property.config.urlParameters[
                                                field.key
                                            ]
                                        "
                                    />
                                </InnerPanel>
                            </template>
                        </div>
                    </Panel>
                    <Panel
                        class="-mt-[1px]"
                        v-if="state.property.data_provider_endpoint_id"
                    >
                        <div class="grid grid-cols-1 gap-[1px]">
                            <InnerPanel
                                class="p-4"
                                v-if="state.property.config.dataKey"
                            >
                                Data key:
                                {{ state.property.config.dataKey }}
                            </InnerPanel>
                            <InnerPanel class="p-4">
                                <Button
                                    size="sm"
                                    @click="
                                        emitter.emit(
                                            'open-data-key-selector',
                                            state.property,
                                        )
                                    "
                                    >Configure data key</Button
                                >
                            </InnerPanel>
                        </div>
                    </Panel>
                </template>
                <Panel v-else class="-mt-[1px]">
                    <InnerPanel class="p-4">
                        <div class="flex items-center justify-between">
                            <span>Sub properties</span>
                            <Button
                                size="sm"
                                @click="addProperty(state.property)"
                                >Add</Button
                            >
                        </div>

                        <div
                            v-if="
                                state.property.properties &&
                                Object.values(state.property.properties).length
                            "
                            class="mt-4 w-[calc(100%+1px)] -translate-x-[1px] bg-[#111] p-[2px]"
                        >
                            <Panel>
                                <div class="space-y-0.5">
                                    <Property
                                        v-for="property in state.property
                                            .properties"
                                        :key="property.key"
                                        :property="property"
                                    />
                                </div>
                            </Panel>
                        </div>
                    </InnerPanel>
                </Panel>
            </div>
        </div>
    </div>
</template>
