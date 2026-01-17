<script setup lang="ts">
import { Input, Button } from "@livtoff/vue3";

import Property from "@/Pages/App/Resources/Templates/Property.vue";
import DataKeySelector from "@/Pages/App/Resources/Templates/DataKeySelector.vue";

const props = defineProps<{
    propertyTypes: App.Data.ResourcePropertyTypeData[];
    dataProviderCredentials: App.Data.DataProviderCredentialData[];
    resourceTemplateId: number;
}>();

const state = reactive({
    open: false,
    property: <App.Data.ResourceTemplatePropertyData>{
        label: "Property",
        key: "property",
        type: App.Enums.ResourcePropertyType.TEXT,
        config: <App.Data.ResourcePropertyDataProviderConfigData>{
            value: <string | null>null,
            dataKey: <string | null>null,
            urlParameters: [],
        },
        data_provider_credential_id: null,
        data_provider_endpoint_id: null,
        resource_template_id: 1,
        properties: null,
        keyEdited: false,
        resourceTemplate: null,
        parent_id: null,
    },
    propertyKeyEdited: false,
    dataProviderCredentialId: <string | number | undefined>"manual",
});

onMounted(() => {
    emitter.on("open-property-editor", (property: any) => {
        state.open = true;
        property.keyEdited = false;
        property.open = true;
        state.property = property;

        if (!state.property.config) {
            state.property.config = {
                dataKey: null,
                value: null,
                urlParameters: [],
            };
        }
    });

    emitter.on(emitterId, (data: any) => {
        state.property.config!.dataKey = dotNotation(data.parentTree);
        state.property.config!.value = data.value;
    });
});

const emitterId = "xuzpsx";

const dotNotation = (array: []) => {
    let string = "";

    array.forEach((item, index) => {
        if (index === 0) {
            string += item;
            return;
        }

        string += "." + item;
    });

    return string;
};

const addProperty = () => {
    let randomKey = strRandom(5);

    const property: App.Data.ResourceTemplatePropertyData = {
        open: false,
        id: randomKey,
        label: "New property",
        key: "new_property",
        type: App.Enums.ResourcePropertyType.TEXT,
        data_provider_credential_id: null,
        data_provider_endpoint_id: null,
        resource_template_id: props.resourceTemplateId,
        parent_id: null,
        properties: [],
        config: null,
    };

    property.properties?.push(property);
};

const strRandom = (length: number) => {
    let result = "";
    const characters = "abcdefghijklmnopqrstuvwxyz";
    const charactersLength = characters.length;
    for (let i = 0; i < length; i++) {
        result += characters.charAt(
            Math.floor(Math.random() * charactersLength),
        );
    }
    return result;
};

const selectedDataProviderCredential = computed(() => {
    if (!state.property.data_provider_credential_id) {
        return null;
    }

    return props.dataProviderCredentials.find(
        (credential) =>
            credential.id == state.property.data_provider_credential_id,
    );
});

const selectedDataProviderEndpoint = computed(() => {
    if (!state.property.data_provider_endpoint_id) {
        return null;
    }

    return selectedDataProviderCredential.value?.dataProvider?.endpoints?.find(
        (endpoint: App.Data.DataProviderEndpointData) =>
            endpoint.id == state.property.data_provider_endpoint_id,
    );
});

watch(
    () => state.open,
    (newVal) => {
        if (newVal) {
            if (!selectedDataProviderEndpoint.value) {
                return;
            }

            selectedDataProviderEndpoint.value.config.urlParameters.forEach(
                (urlParameter: App.Data.DataProviderEndpointParameterData) => {
                    if (!urlParameter.key) {
                        urlParameter.key = "";
                    }
                },
            );
        }
    },
);

watch(
    () => state.property.label,
    (newVal) => {
        if (!state.propertyKeyEdited && newVal) {
            state.property.key = newVal.toLowerCase().replace(/ /g, "_");
        }
    },
);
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
                            <SelectPropertyType
                                v-model="state.property.type"
                                :property-types="props.propertyTypes"
                            />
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
                                @change="state.propertyKeyEdited = true"
                            />
                        </InnerPanel>
                    </div>
                </Panel>
                <template v-if="state.property.type !== 'group'">
                    <Panel class="-mt-[1px]">
                        <div class="grid grid-cols-2 gap-[1px]">
                            <InnerPanel class="col-span-2 px-4 pb-4 pt-3">
                                <SelectDataProviderCredential
                                    v-model="
                                        state.property
                                            .data_provider_credential_id
                                    "
                                    :data-provider-credentials="
                                        props.dataProviderCredentials
                                    "
                                />
                            </InnerPanel>

                            <template
                                v-if="
                                    state.property.data_provider_credential_id
                                "
                            >
                                <InnerPanel class="col-span-2 px-4 pb-4 pt-2">
                                    <SelectDataProviderEndpoint
                                        v-model="
                                            state.property
                                                .data_provider_endpoint_id
                                        "
                                        :data-provider-endpoints="
                                            selectedDataProviderCredential
                                                ?.dataProvider?.endpoints
                                        "
                                    />
                                </InnerPanel>
                                <InnerPanel
                                    class="col-span-2 px-4 pb-4 pt-3"
                                    v-for="field in selectedDataProviderEndpoint?.config"
                                    :key="field.key"
                                >
                                    <Input
                                        :label="field.label"
                                        class="w-full"
                                        v-model="
                                            state.property.config!
                                                .urlParameters![field.key]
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
                                v-if="state.property.config?.dataKey"
                            >
                                <span class="text-sm">
                                    Data key:
                                    {{ state.property.config.dataKey }}
                                </span>
                            </InnerPanel>
                            <InnerPanel class="p-4">
                                <Button
                                    size="sm"
                                    @click="
                                        emitter.emit('open-data-key-selector', {
                                            property: state.property,
                                            dataProviderCredential:
                                                selectedDataProviderCredential,
                                            dataProviderEndpoint:
                                                selectedDataProviderEndpoint,
                                        })
                                    "
                                >
                                    Configure data key
                                </Button>
                            </InnerPanel>
                        </div>
                    </Panel>
                </template>
                <Panel v-else class="-mt-[1px]">
                    <InnerPanel class="p-4">
                        <div class="flex items-center justify-between">
                            <span>Sub properties</span>
                            <Button size="sm" @click="addProperty()">
                                Add
                            </Button>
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

    <DataKeySelector :emitterId="emitterId" />
</template>
