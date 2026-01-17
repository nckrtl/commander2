<script setup lang="ts">
import { Button } from "@livtoff/vue3";

const props = defineProps<{
    resource: App.Data.ResourceData;
}>();

const state = reactive({
    panels: [
        {
            colSpan: 2,
            type: "list",
            title: "Server information",
            items: [
                {
                    label: "VPS Provider",
                    value: "{img:properties.provider.dataProvider.icon} {text:properties.provider.dataProvider.name}",
                },
                {
                    label: "IPv4",
                    value: "{text:properties.network.ipv4_address}",
                },
                {
                    label: "IPv6",
                    value: "{text:properties.network.ipv6_address}",
                },
                {
                    label: "Specs",
                    value: "{text:properties.specs.cpus}vcpu, {text:properties.specs.ram}GB, {text:properties.specs.disk}GB nvme",
                },
                {
                    label: "OS",
                    value: "{text:properties.os.name} {text:properties.os.version}",
                },
                {
                    label: "Location",
                    value: "{text:properties.location.datacenter} {countryFlag:properties.location.country}",
                },
                {
                    label: "Managed through",
                    value: "{img:properties.manager.dataProvider.icon} {text:properties.manager.dataProvider.name}",
                },
                // {
                //     label: "Server timezone",
                //     value: "{text:resource.timezone} - {currentTimeTimezone:resource.timezone}",
                // },
            ],
        },
        {
            colSpan: 3,
            type: "container",
            items: [
                {
                    type: "statistic",
                    label: "CPU load",
                    value: "24%",
                },
                {
                    type: "statistic",
                    label: "Free memory",
                    value: "12%",
                },
                {
                    type: "statistic",
                    label: "Free disk space",
                    value: "14%",
                },
            ],
        },
    ],
});
</script>

<template>
    <div
        class="flex w-full items-center justify-between border-[#222222] py-2 text-center font-medium text-gray-100"
    >
        <div class="w-64"></div>
        <span>{{ resource.name }}</span>
        <div class="flex w-64 justify-end px-2">
            <Button
                @click="
                    router.visit(
                        route('resources.edit', { resource: resource.id }),
                    )
                "
            >
                Edit
            </Button>
        </div>
    </div>
    <div
        class="relative w-[calc(100%+1px)] -translate-x-[1px] divide-y divide-[#222222] px-[0.5px] py-[0.5px]"
    >
        <div class="relative">
            <div class="relative grid grid-cols-1 lg:grid-cols-5">
                <Panel
                    v-for="(panel, index) in state.panels"
                    :key="index"
                    :class="{
                        'col-span-2': panel.colSpan === 2,
                        'col-span-3': panel.colSpan === 3,
                        'col-span-4': panel.colSpan === 4,
                    }"
                >
                    <PanelList
                        v-if="panel.type === 'list'"
                        :panel="panel"
                        :resource="resource"
                    />
                    <PanelContainer v-if="panel.type === 'container'" />
                </Panel>
            </div>
        </div>
    </div>
</template>
