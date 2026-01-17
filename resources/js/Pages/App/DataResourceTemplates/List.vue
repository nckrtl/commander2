<script setup lang="ts">
import { Button } from "@livtoff/vue3";

const props = defineProps<{
    dataResourceTemplates: Array;
}>();
</script>

<template>
    <div
        class="flex w-full items-center justify-between border-[#222222] px-2 py-2 text-center font-medium text-gray-100"
    >
        <div class="w-64"></div>
        <span>Resource templates</span>
        <div class="flex w-64 justify-end">
            <Button
                @click="router.visit(route('resources.templates.create'))"
                size="sm"
            >
                Create
            </Button>
        </div>
    </div>
    <div
        class="relative w-[calc(100%+1px)] -translate-x-[1px] divide-y divide-[#222222] px-[0.5px] py-[0.5px]"
    >
        <div class="relative">
            <div class="relative">
                <div class="relative grid grid-cols-3">
                    <Panel>
                        <Statistic label="Urls under management" :stat="4" />
                    </Panel>

                    <Panel>
                        <Statistic label="Servers under management" :stat="1" />
                    </Panel>
                    <Panel>
                        <Statistic label="Service providers in use" :stat="3" />
                    </Panel>
                </div>
            </div>
        </div>

        <div class="-mt-[1px]">
            <Panel class="-mt-[1px]">
                <table class="w-full text-sm text-gray-300">
                    <thead
                        class="bg-[#1A1A1A] text-xs uppercase tracking-widest text-white/50"
                    >
                        <tr class="border-y border-[#222222]">
                            <th class="py-3 pl-4 text-left font-medium">
                                Name
                            </th>
                            <th class="py-3 text-left font-medium">Plural</th>
                            <th class="py-3 text-left font-medium">
                                Properties
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#222222]">
                        <tr
                            class="group cursor-pointer"
                            @click="
                                router.visit(
                                    route('resources.templates.edit', {
                                        resourceTemplate: template.id,
                                    }),
                                )
                            "
                            v-for="template in dataResourceTemplates"
                            :key="template.id"
                        >
                            <td
                                class="flex items-center space-x-2 bg-[#151515] py-3 pl-4 transition-colors duration-200 group-hover:bg-[#1A1A1A]"
                            >
                                {{ template.name }}
                            </td>
                            <td
                                class="bg-[#151515] transition-colors duration-200 group-hover:bg-[#1A1A1A]"
                            >
                                {{ template.plural_name }}
                            </td>
                            <td
                                class="bg-[#151515] text-left transition-colors duration-200 group-hover:bg-[#1A1A1A]"
                            >
                                {{ template.properties.length }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </Panel>
        </div>
    </div>
</template>
