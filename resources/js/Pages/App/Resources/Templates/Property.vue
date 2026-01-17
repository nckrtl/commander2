<script setup lang="ts">
import PropertyList from "@/Pages/App/Resources/Templates/PropertyList.vue";
import Sortable from "sortablejs";

const props = defineProps<{
    property: object;
}>();

const emit = defineEmits<{
    delete: () => void;
}>();

const state = reactive({
    sortable: null,
});

watch(
    () => props.property.type,
    (value) => {
        if (value == App.Enums.ResourcePropertyType.GROUP) {
            if (!props.property.properties) {
                props.property.properties = [];
            }
        }
    },
);

// if (props.property.type == App.Enums.ResourcePropertyType.GROUP) {

//     state.sortable = new Sortable(document.getElementById(props.property.id), {
//         sort: true,
//         onSort: function (event) {
//             console.log(event);
//             props.properties.sort(function (a, b) {
//                 return event.newIndex - event.oldIndex;
//             });
//         },
//     });
// }
</script>

<template>
    <InnerPanel
        class="py-0 hover:bg-[#292929]"
        :class="property.open ? 'bg-[#292929]' : ''"
    >
        <div
            class="group relative flex cursor-pointer items-center justify-between px-4 py-3"
            @click="emitter.emit('open-property-editor', property)"
        >
            <div class="flex items-center space-x-2 text-sm">
                <PropertyTypeIndicator :type="property.type" />
                <span class="font-medium"> {{ property.label }}</span>
            </div>

            <div
                class="absolute right-0 hidden cursor-pointer rounded p-3 text-[#474747] hover:bg-[#292929] hover:text-[#D9D9D9] group-hover:inline-block"
                @click.stop="emit('delete')"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 16 16"
                    fill="currentColor"
                    class="size-4"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5 3.25V4H2.75a.75.75 0 0 0 0 1.5h.3l.815 8.15A1.5 1.5 0 0 0 5.357 15h5.285a1.5 1.5 0 0 0 1.493-1.35l.815-8.15h.3a.75.75 0 0 0 0-1.5H11v-.75A2.25 2.25 0 0 0 8.75 1h-1.5A2.25 2.25 0 0 0 5 3.25Zm2.25-.75a.75.75 0 0 0-.75.75V4h3v-.75a.75.75 0 0 0-.75-.75h-1.5ZM6.05 6a.75.75 0 0 1 .787.713l.275 5.5a.75.75 0 0 1-1.498.075l-.275-5.5A.75.75 0 0 1 6.05 6Zm3.9 0a.75.75 0 0 1 .712.787l-.275 5.5a.75.75 0 0 1-1.498-.075l.275-5.5a.75.75 0 0 1 .786-.711Z"
                        clip-rule="evenodd"
                    />
                </svg>
            </div>
        </div>

        <div class="px-4 pb-6" v-if="property.type == 'group'">
            <PropertyList :id="property.id" :properties="property.properties" />
        </div>
    </InnerPanel>
</template>
