<script setup>
import { Button, JsonViewer, useEmitter } from "@livtoff/vue3";

const props = defineProps({
    property: Object,
});

const json = {
    dsd: {
        provider: "provider",
        endpoint: "endpoint",
        dataKey: "dataKey",
        value: "value",
        urlParams: [
            {
                key: "key",
                value: "value",
            },
            {
                key: "key2",
                value: "value2",
            },
        ],
    },
};

const emitter = useEmitter();

const emitterId = "xuzpsx";

onMounted(() => {
    emitter.on(emitterId, (data) => {
        console.log(data);

        props.property.data_key = dotNotation(data.parentTree);

        props.property.value = getValueFromArrayPath(json, data.parentTree);
    });
});

const dotNotation = (array) => {
    let string = "";

    array.forEach((item, index) => {
        if (index === 0) {
            string += item;
            return;
        }

        if (!/^\d+$/.test(item)) {
            string += "." + item;
        } else {
            string += "[" + item + "]";
        }
    });

    return string;
};

const getValueFromArrayPath = (obj, path) => {
    return path.reduce((acc, key) => {
        const prop = isNaN(Number(key)) ? key : Number(key);
        return acc && acc[prop];
    }, obj);
};
</script>

<template>
    <div class="space-y-[1px]">
        <div>
            <InnerPanel class="p-4">
                <span class="font-medium">Data source </span>
            </InnerPanel>
        </div>
        <div class="flex space-x-[1px]">
            <div class="w-5/12 bg-[#1A1A1A]">
                <div class="grid w-full grid-cols-2 gap-[1px] bg-[#111]">
                    <InnerPanel class="col-span-2 px-4 pb-4 pt-2">
                        <Input v-model="property.provider" label="Provider" />
                    </InnerPanel>
                    <InnerPanel class="col-span-2 px-4 pb-4 pt-2">
                        <Input v-model="property.endpoint" label="Endpoint" />
                    </InnerPanel>
                    <InnerPanel class="px-4 pb-4 pt-2">
                        <Input v-model="property.data_key" label="Data key" />
                    </InnerPanel>
                    <InnerPanel class="px-4 pb-4 pt-2">
                        <Input
                            disabled
                            label="Value"
                            v-model="property.value"
                        />
                    </InnerPanel>
                </div>
            </div>

            <div class="w-7/12">
                <InnerPanel class="p-0">
                    <JsonViewer
                        :emitter-id="emitterId"
                        class="h-full rounded-none bg-[#111]"
                        :json="json"
                    />
                </InnerPanel>
            </div>
        </div>
    </div>
</template>
