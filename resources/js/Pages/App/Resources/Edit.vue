<script setup lang="ts">
import { Button } from "@livtoff/vue3";

import PropertySourceIndicator from "@/Pages/App/Resources/Templates/Properties/PropertySourceIndicator.vue";
import PropertyEditor from "@/Pages/App/Resources/Templates/PropertyEditor/PropertyEditor.vue";
import DataKeySelector from "@/Pages/App/Resources/Templates/DataKeySelector.vue";

const props = defineProps<{
    resource: App.Data.ResourceData;
    relationships: App.Data.RelationshipData[];
    propertyTypes: App.Data.ResourcePropertyTypeData[];
    dataProviderCredentials: App.Data.DataProviderCredentialData[];
}>();

const state = reactive({
    propertyEditor: {
        open: false,
        property: null,
    },
});

const form = useForm(props.resource);

console.log(form);

const submit = () => {
    form.put(route("resources.update", { resource: props.resource.id }));
};

onMounted(() => {
    emitter.on("open-property-editor", (property: any) => {
        // for (const [key, property] of Object.entries(props.form.properties)) {
        //     closeProperty(property);
        // }

        console.log(property);

        property.keyEdited = false;
        property.open = true;
        state.propertyEditor.open = true;
        state.propertyEditor.property = property;
    });
});

const selectedDataProviderCredential = computed(() => {
    return props.dataProviderCredentials.find(function (credential) {
        return credential.dataProvider.endpoints?.find(
            (endpoint) =>
                endpoint.id ===
                state.propertyEditor.property?.data_provider_endpoint_id,
        );
    });
});

const emitterId = "xuzpsx";

onMounted(() => {
    emitter.on(emitterId, (data) => {
        state.propertyEditor.property.data_provider.dataKey = dotNotation(
            data.parentTree,
        );

        state.propertyEditor.property.config.value = getValueFromArrayPath(
            state.json,
            data.parentTree,
        );
    });
});

const getValueFromArrayPath = (obj, path) => {
    return path.reduce((acc, key) => {
        const prop = isNaN(Number(key)) ? key : Number(key);
        return acc && acc[prop];
    }, obj);
};
</script>

<template>
    <div>
        <div
            class="sticky top-0 z-50 -mx-[1px] flex w-full items-center justify-between border-x border-b border-[#222222] bg-[#111111]/50 px-3 py-3 backdrop-blur-3xl"
        >
            <div class="flex-grow"></div>
            <div class="flex-grow space-x-1.5 text-center font-medium">
                <span>Edit</span>
                <span class="lowercase" v-if="form.name">{{ form.name }}</span>
            </div>
            <div class="flex-grow text-right" @click="submit()">
                <Button>Update</Button>
            </div>

            <div
                class="absolute -bottom-[1px] -right-[1px] h-2 w-2 border-b border-r border-[#393939]"
            ></div>
            <div
                class="absolute -bottom-[1px] -left-[1px] h-2 w-2 border-b border-l border-[#393939]"
            ></div>
        </div>
    </div>

    <PropertyEditor
        :propertyTypes="props.propertyTypes"
        :dataProviderCredentials="props.dataProviderCredentials"
    />

    <div
        class="mx-auto -mt-[2px] w-full max-w-3xl -translate-x-[1px] px-[0.5px]"
    >
        <div class="relative divide-y divide-[#222222]">
            <div class="relative">
                <Panel
                    classInner="divide-y divide-[#222222] "
                    v-for="(property, index) in resource.properties"
                    :key="property.key"
                    :class="'-mt-[1px]'"
                >
                    <div class="space-y-[1px]">
                        <PropertyFormField
                            v-if="
                                property.type == 'text' ||
                                property.type === 'number' ||
                                property.type === 'relationship'
                            "
                            :relationships="relationships"
                            :form-partial="form.properties[index]"
                            :property="property"
                            :dataProviderCredentials="dataProviderCredentials"
                        />

                        <template v-if="property.type === 'group'">
                            <InnerPanel class="p-4">
                                <div class="flex items-center justify-between">
                                    <span>{{ property.label }}</span>
                                </div>

                                <div
                                    class="mt-4 w-[calc(100%+1px)] -translate-x-[1px] bg-[#111] p-[2px]"
                                >
                                    <Panel>
                                        <div class="space-y-[1px]">
                                            <PropertyFormField
                                                v-for="(
                                                    subProperty, subIndex
                                                ) in property.properties"
                                                :key="subProperty.key"
                                                :property="subProperty"
                                                :relationships="relationships"
                                                :dataProviderCredentials="
                                                    dataProviderCredentials
                                                "
                                                :form-partial="
                                                    form.properties[index][
                                                        'properties'
                                                    ][subIndex]
                                                "
                                            />
                                        </div>
                                    </Panel>
                                </div>
                            </InnerPanel>
                        </template>
                    </div>
                </Panel>
            </div>
        </div>
    </div>
    <pre
        >{{ form }}
    </pre>
</template>
