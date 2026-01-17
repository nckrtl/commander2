<script setup lang="ts">
import ResourceTemplateForm from "../ResourceTemplateForm.vue";
import { Button } from "@livtoff/vue3";

const props = defineProps<{
    resource: App.Data.ResourceData;
}>();

const form = ref<null | InstanceType>(null);
</script>

<template>
    <div clas="">
        <div
            class="sticky top-0 z-50 -mx-[1px] flex w-full items-center justify-between border-x border-b border-[#222222] bg-[#111111]/50 px-3 py-3 backdrop-blur-3xl"
        >
            <div class="flex-grow"></div>
            <div class="flex-grow space-x-1.5 text-center font-medium">
                <span>Create</span>
                <span class="lowercase" v-if="form?.form.name">{{
                    form?.form.name
                }}</span>
                <span>template</span>
            </div>
            <div class="flex-grow text-right">
                <Button>Create</Button>
            </div>

            <div
                class="absolute -bottom-[1px] -right-[1px] h-2 w-2 border-b border-r border-[#393939]"
            ></div>
            <div
                class="absolute -bottom-[1px] -left-[1px] h-2 w-2 border-b border-l border-[#393939]"
            ></div>
        </div>

        <ResourceTemplateForm ref="form" :resource="props.resource" />
    </div>
</template>
