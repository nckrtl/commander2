<script setup lang="ts">
import { Input, Label, Button } from "@livtoff/vue3";
import PropertyList from "@/Pages/App/Resources/Templates/PropertyList.vue";
import PropertyEditor from "@/Pages/App/Resources/Templates/PropertyEditor/PropertyEditor.vue";

const props = defineProps<{
    form: App.Data.ResourceTemplateData;
    propertyTypes: App.Data.ResourcePropertyTypeData[];
    dataProviderCredentials: App.Data.DataProviderCredentialData[];
}>();

onMounted(() => {
    emitter.on(
        "open-property-editor",
        (
            property: App.Data.ResourceTemplatePropertyData & { open: boolean },
        ) => {
            props.form.properties.forEach(
                (property: App.Data.ResourceTemplatePropertyData) => {
                    closeProperty(property);
                },
            );

            property.open = true;
        },
    );
});

const closeProperty = (property: App.Data.ResourceTemplatePropertyData) => {
    property.open = false;

    if (property.properties) {
        property.properties.forEach(
            (subProperty: App.Data.ResourceTemplatePropertyData) => {
                closeProperty(subProperty);
            },
        );
    }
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

const addTopLevelProperty = () => {
    let randomKey = strRandom(5);

    const property: App.Data.ResourceTemplatePropertyData = {
        open: false,
        id: randomKey,
        label: "",
        key: "",
        type: App.Enums.ResourcePropertyType.TEXT,
        data_provider_credential_id: null,
        data_provider_endpoint_id: null,
        resource_template_id: props.form.id!,
        parent_id: null,
        properties: [],
        config: null,
    };

    props.form.properties.push(property);

    emitter.emit(
        "open-property-editor",
        props.form.properties[props.form.properties.length - 1],
    );
};
</script>

<template>
    <PropertyEditor
        :propertyTypes="props.propertyTypes"
        :dataProviderCredentials="props.dataProviderCredentials"
        :resourceTemplateId="props.form.id!"
    />

    <div
        class="mx-auto -mt-[2px] w-full max-w-3xl -translate-x-[1px] px-[0.5px]"
    >
        <div class="relative divide-y divide-[#222222]">
            <div class="relative">
                <Panel>
                    <div class="space-y-[1px]">
                        <InnerPanel>
                            <div class="flex items-center space-x-4 px-6 py-2">
                                <Label class="min-w-48">Name</Label>
                                <Input class="w-full" v-model="form.name" />
                            </div>
                        </InnerPanel>

                        <InnerPanel>
                            <div class="flex items-center space-x-4 px-6 py-2">
                                <Label class="min-w-48">Plural name</Label>
                                <Input
                                    class="w-full"
                                    v-model="form.plural_name"
                                />
                            </div>
                        </InnerPanel>
                    </div>
                </Panel>
            </div>
            <div class="relative -mt-[1px]">
                <Panel class="-mt-[1px]">
                    <div class="space-y-0.5">
                        <InnerPanel>
                            <div
                                class="flex items-center justify-between px-6 py-4"
                            >
                                <span class="text-base font-medium">
                                    Properties
                                </span>
                                <Button
                                    @click="addTopLevelProperty()"
                                    size="sm"
                                >
                                    Add
                                </Button>
                            </div>

                            <div
                                class="px-6 pb-6"
                                v-if="Object.values(form.properties).length"
                            >
                                <PropertyList
                                    id="base"
                                    :properties="form.properties"
                                />
                            </div>
                        </InnerPanel>
                    </div>
                </Panel>
            </div>
        </div>
    </div>

    <pre
        >{{ form }}
    </pre>
</template>
