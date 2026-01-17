<script setup lang="ts">
import { Input, Button, JsonViewer } from "@livtoff/vue3";

const props = defineProps<{
    emitterId: string;
}>();

const state = reactive({
    open: false,
    urlPlaceholders: {},
    property: null,
    dataProviderCredential: null,
    dataProviderEndpoint: null,
    json: {},
});

onMounted(() => {
    emitter.on(
        "open-data-key-selector",
        (payload: {
            property: any;
            dataProviderCredential: any;
            dataProviderEndpoint: any;
        }) => {
            state.open = true;
            state.property = payload.property;
            state.dataProviderCredential = payload.dataProviderCredential;
            state.dataProviderEndpoint = payload.dataProviderEndpoint;
        },
    );
});

const updateJson = () => {
    axios
        .post(route("data_provider.endpoint.fetch"), {
            endpoint: state.property?.data_provider_endpoint_id,
            urlPlaceholders: state.urlPlaceholders,
        })
        .then((response: any) => {
            state.json = response.data;
        });
};

const computedApiUrl = computed(() => {
    if (!state.dataProviderCredential) {
        return "Please select a data provider credential";
    }

    if (!state.dataProviderEndpoint) {
        return "Please select an endpoint";
    }

    let endpoint = state.dataProviderEndpoint?.endpoint;

    state.dataProviderEndpoint.config.forEach((configItem: any) => {
        endpoint = endpoint.replace(
            `{${configItem.key}}`,
            state.urlPlaceholders[configItem.key] &&
                state.urlPlaceholders[configItem.key] != ""
                ? state.urlPlaceholders[configItem.key]
                : `{${configItem.key}}`,
        );
    });

    return state.dataProviderCredential?.dataProvider.base_url + endpoint;
});
</script>

<template>
    <div v-if="state.open">
        <div
            class="fixed right-0 top-0 z-50 flex h-full w-full items-center justify-center bg-[#000]/50"
            @click.self="state.open = !state.open"
        >
            <div class="z-50 w-full max-w-2xl bg-[#111]">
                <Panel>
                    <div class="grid grid-cols-5 gap-[1px]">
                        <InnerPanel
                            class="col-span-full px-4 pb-4 pt-2"
                            v-for="configItem in state.dataProviderEndpoint
                                .config"
                            :key="configItem.id"
                        >
                            <Input
                                :label="configItem.label"
                                v-model="state.urlPlaceholders[configItem.key]"
                            />
                        </InnerPanel>
                        <InnerPanel
                            class="col-span-4 flex h-full justify-center px-4"
                        >
                            <span class="inline-block">
                                {{ computedApiUrl }}
                            </span>
                        </InnerPanel>
                        <InnerPanel class="p-2">
                            <Button size="sm" @click="updateJson">Send</Button>
                        </InnerPanel>
                    </div>
                </Panel>
                <Panel class="-mt-[1px]">
                    <InnerPanel>
                        <JsonViewer
                            class="max-h-[400px] rounded-none bg-[#111]"
                            :json="state.json"
                            :emitterId="emitterId"
                        />
                    </InnerPanel>
                </Panel>
                <Panel class="-mt-[1px]">
                    <div class="grid grid-cols-2 gap-[1px]">
                        <InnerPanel class="px-4 pb-4 pt-2">
                            <Input
                                label="Data key"
                                v-model="state.property.config.dataKey"
                            />
                        </InnerPanel>
                        <InnerPanel class="px-4 pb-4 pt-2">
                            <Input
                                label="Preview value"
                                disabled
                                v-model="state.property.config.value"
                            />
                        </InnerPanel>
                    </div>
                </Panel>
                <Panel class="-mt-[1px]">
                    <InnerPanel class="p-4">
                        <Button size="sm" @click="state.open = false"
                            >Close</Button
                        >
                    </InnerPanel>
                </Panel>
            </div>
        </div>
    </div>
</template>
