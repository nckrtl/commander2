<script setup>
import Panel from "@/Components/App/Panel.vue";
import Statistic from "./Statistic.vue";
import StatusIndicator from "./StatusIndicator.vue";
import Pill from "./Pill.vue";

const props = defineProps({
    dataProviders: Array,
    servers: Array,
    websites: Array,
});

const state = reactive({
    stats: {
        visitors: 0,
        pageViews: 0,
        bounceRate: 0,
        sessionDuration: 0,
        signUps: 0,
    },
});

onMounted(() => {
    Echo.channel("stats").listen("StatsUpdated", (e) => {
        console.log(e);
        state.stats = e.stats;
    });
});

const websiteStatusColor = (status) => {
    switch (status) {
        case "online":
            return "green";
        case "offline":
            return "red";
        case "provisioning":
            return "blue";
        default:
            return "green";
    }
};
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
            <div class="relative">
                <div class="relative grid grid-cols-3">
                    <Panel>
                        <Statistic
                            label="Urls under management"
                            :stat="props.websites.length"
                        />
                    </Panel>

                    <Panel>
                        <Statistic
                            label="Servers under management"
                            :stat="props.servers.length"
                        />
                    </Panel>
                    <Panel>
                        <Statistic
                            label="Service providers in use"
                            :stat="props.dataProviders.length"
                        />
                    </Panel>
                </div>
            </div>
        </div>
        <div class="-mt-[1px]">
            <Panel class="-mt-[1px]">
                <div class="p-4 pt-8">
                    <span class="font-medium text-gray-200">
                        Urls under management
                    </span>
                </div>
                <table class="w-full text-sm text-gray-300">
                    <thead
                        class="bg-[#1A1A1A] text-xs uppercase tracking-widest text-white/50"
                    >
                        <tr class="border-y border-[#222222]">
                            <th class="py-3 pl-4 text-left font-medium">Url</th>
                            <th class="py-3 text-left font-medium">Status</th>
                            <th class="py-3 text-right font-medium">
                                Repsonse time
                            </th>
                            <th class="py-3 text-right font-medium">
                                Visitors
                            </th>
                            <th class="py-3 text-right font-medium">
                                Emails sent this month
                            </th>
                            <th class="pr-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#222222]">
                        <tr v-for="site in websites" :key="site.id">
                            <td
                                class="flex items-center space-x-2 bg-[#151515] py-3 pl-4"
                            >
                                <StatusIndicator :status="site.data.status" />
                                <span class="-mt-0.5 lowercase">
                                    {{ site.data.url }}
                                </span>
                            </td>
                            <td class="bg-[#151515]">
                                <Pill
                                    :color="
                                        websiteStatusColor(site.data.status)
                                    "
                                >
                                    {{ site.data.status }}
                                </Pill>
                            </td>
                            <td class="bg-[#151515] text-right">
                                {{ site.data.response_time }} ms
                            </td>
                            <td class="bg-[#151515] text-right">
                                {{ site.data.visitors }}
                            </td>
                            <td class="bg-[#151515] text-right">
                                {{ site.data.emails_sent }}
                            </td>
                            <td class="bg-[#151515] pr-4"></td>
                        </tr>
                    </tbody>
                </table>
            </Panel>
        </div>
        <div class="-mt-[1px]">
            <Panel class="-mt-[1px]">
                <div class="p-4 pt-8">
                    <span class="font-medium text-gray-200">
                        Servers in use
                    </span>
                </div>
                <table class="w-full text-sm text-gray-300">
                    <thead
                        class="bg-[#1A1A1A] text-xs uppercase tracking-widest text-white/50"
                    >
                        <tr class="border-y border-[#222222]">
                            <th class="py-3 pl-4 text-left font-medium">
                                Name
                            </th>
                            <th class="py-3 text-left font-medium">OS</th>
                            <th class="py-3 text-left font-medium">
                                IP Address
                            </th>
                            <th class="py-3 text-right font-medium">CPU</th>
                            <th class="py-3 text-right font-medium">RAM</th>
                            <th class="py-3 text-right font-medium">DISK</th>
                            <th class="pr-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#222222]">
                        <tr v-for="server in servers" :key="server.id">
                            <td
                                class="flex items-center space-x-2 bg-[#151515] py-3 pl-4"
                            >
                                <StatusIndicator :status="server.data.status" />
                                <span>
                                    {{ server.name ?? "-" }}
                                </span>
                            </td>
                            <td class="bg-[#151515]">
                                {{ server.data.os.name }}
                                {{ server.data.os.version }}
                            </td>
                            <td class="bg-[#151515]">
                                {{ server.data.network?.ipv4 }}
                            </td>
                            <td class="bg-[#151515] text-right">
                                {{ server.data.cpus }} cores,
                                {{ server.data.cpu_usage }}%
                            </td>
                            <td class="text-right">
                                {{ server.data.ram }}MB,
                                {{ server.data.ram_usage }}%
                            </td>
                            <td class="text-right">
                                {{ server.data.disk }}GB,
                                {{ server.data.disk_usage }}%
                            </td>
                            <td class="pr-4"></td>
                        </tr>
                    </tbody>
                </table>
            </Panel>
        </div>
        <div class="-mt-[1px]">
            <Panel class="-mt-[1px]">
                <div class="p-4 pt-8">
                    <span class="font-medium text-gray-200">
                        Service providers in use
                    </span>
                </div>
                <table class="w-full text-sm text-gray-300">
                    <thead
                        class="bg-[#1A1A1A] text-xs uppercase tracking-widest text-white/50"
                    >
                        <tr class="border-y border-[#222222]">
                            <th class="py-3 pl-4 text-left font-medium">
                                Name
                            </th>
                            <th class="py-3 text-left font-medium">Type</th>
                            <th class="py-3 text-left font-medium">
                                Key metrics
                            </th>
                            <th class="py-3 text-right font-medium">DISK</th>
                            <th class="pr-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#222222]">
                        <tr
                            v-for="provider in dataProviders"
                            :key="provider.id"
                        >
                            <td class="flex items-center space-x-2 py-3 pl-4">
                                <img class="w-4" :src="provider.icon" />
                                <span>
                                    {{ provider.name ?? "-" }}
                                </span>
                            </td>
                            <td>{{ provider.category }}</td>
                            <td>
                                {{ provider.keyMetrics }}
                            </td>
                            <td class="text-right"></td>

                            <td class="pr-4"></td>
                        </tr>
                    </tbody>
                </table>
            </Panel>
        </div>
    </div>
</template>
