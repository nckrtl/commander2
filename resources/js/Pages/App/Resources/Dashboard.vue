<script setup lang="ts">
const props = defineProps<{
    dataResource: App.Data.ResourceData;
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
                    value: "{img:provider.dataProvider.icon} {text:provider.dataProvider.name}",
                },
                // {
                //     label: "IPv4",
                //     value: "{text:resource.network.ipv4}",
                // },
                // {
                //     label: "IPv6",
                //     value: "{text:resource.network.ipv6}",
                // },
                // {
                //     label: "Specs",
                //     value: "{text:resource.cpus}vcpu, {text:resource.ram}GB, {text:resource.disk}GB",
                // },
                // {
                //     label: "OS",
                //     value: "{text:resource.os.name} {text:resource.os.version}",
                // },
                // {
                //     label: "Location",
                //     value: "{text:resource.location.dataCenterName} {countryFlag:resource.location.country}",
                // },
                // {
                //     label: "Managed through",
                //     value: "{img:resource.manager.icon} {text:resource.manager.name}",
                // },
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
        class="w-full border-[#222222] py-2 text-center font-medium text-gray-100"
    >
        Dashbboard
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
                        :resource="dataResource"
                    />
                    <PanelContainer
                        v-if="panel.type === 'container'"
                        :panel="panel"
                    />
                </Panel>

                <!-- </Panel>
                <Panel class="col-span-2" class-inner="space-y-[1px]">
                    <InnerPanel class="px-4 py-3">
                        <span class="font-medium">Server information</span>
                    </InnerPanel>
                    <InnerPanel class="grid grid-cols-5 px-4 py-2">
                        <span class="col-span-2 text-muted">VPS Provider</span>
                        <span class="col-span-3">Digital ocean</span>
                    </InnerPanel>
                    <InnerPanel class="grid grid-cols-5 px-4 py-2">
                        <span class="col-span-2 text-muted">VPS Provider</span>
                        <span class="col-span-3">Digital ocean</span>
                    </InnerPanel>
                </Panel>

                <Panel class="col-span-3">
                    <InnerPanel> test </InnerPanel>
                </Panel> -->
            </div>
        </div>
    </div>
</template>
