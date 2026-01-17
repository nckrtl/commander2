<script setup lang="ts">
import { Input, Label, Table, Th } from "@livtoff/vue3";
import Statistic from "@/Pages/App/Statistic.vue";
import PropertyList from "@/Pages/App/Resources/Templates/PropertyList.vue";

const props = defineProps<{
    resource: App.Data.ResourceData;
}>();

const form = useForm(props.resource);

form.properties.push({
    open: false,
    label: "Health",
    key: "health",
    type: "group",
    source: "manual",
    config: {
        properties: [
            {
                label: "Database",
                key: "database",
                type: "boolean",
                source: "12349",
            },
            {
                label: "Disk",
                key: "disk",
                type: "number",
                source: "12349",
            },
            {
                label: "CPU",
                key: "cpu",
                type: "number",
                source: "12349",
            },
        ],
    },
});

defineExpose({ form });
</script>

<template>
    <div class="-mt-[2px] w-[calc(100%+1px)] -translate-x-[1px] px-[0.5px]">
        <div class="relative divide-y divide-[#222222]">
            <div class="relative">
                <Panel>
                    <div class="space-y-[1px]">
                        <InnerPanel>
                            <div class="flex items-center space-x-4 px-6 py-2">
                                <Label class="min-w-48">Name</Label>
                                <Input
                                    class="w-full max-w-96"
                                    v-model="form.name"
                                />
                            </div>
                        </InnerPanel>

                        <InnerPanel>
                            <div class="flex items-center space-x-4 px-6 py-2">
                                <Label class="min-w-48">Plural name</Label>
                                <Input
                                    class="w-full max-w-96"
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
                        <PropertyList :properties="form.properties" />
                    </div>
                </Panel>
            </div>
        </div>
    </div>

    <pre
        >{{ form }}
    </pre>
</template>
