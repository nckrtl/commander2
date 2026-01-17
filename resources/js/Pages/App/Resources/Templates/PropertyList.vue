<script setup lang="ts">
import Property from "./Property.vue";
import Sortable from "sortablejs";

const props = defineProps<{
    id: string | number;
    properties: App.Data.ResourcePropertyData[];
}>();

const state = reactive({
    sortable: <Sortable | null>null,
});

onMounted(() => {
    state.sortable = new Sortable(document.getElementById(props.id), {
        sort: true,
        group: "properties",
        fallbackOnBody: true,
        onSort: function (event) {
            moveItem(event, event.oldIndex, event.newIndex);
            console.log(event);
        },
    });

    emitter.on("move-property-" + props.id, (payload: any) => {
        payload.property.parent_id = props.id == "base" ? null : props.id;

        props.properties.splice(payload.toIndex, 0, payload.property);
    });
});

const moveItem = (event: any, fromIndex: any, toIndex: any) => {
    // From some reason the event is also triggered for targeted container,
    // we want to ignore that to prevent items with the same index to be moved as well
    if (event.from.id !== event.to.id && event.to.id == props.id) {
        return;
    }

    if (event.from == event.to) {
        const property = props.properties.splice(fromIndex, 1)[0];
        // Insert the item at the desired position
        props.properties.splice(toIndex, 0, property);
        return;
    }

    const property = props.properties.splice(fromIndex, 1)[0];

    emitter.emit("move-property-" + event.to.id, {
        property: property,
        toIndex: toIndex,
    });
};
</script>

<template>
    <div class="w-[calc(100%+1px)] -translate-x-[1px] bg-[#111] p-[2px]">
        <Panel>
            <div class="space-y-[1px]" :id="props.id">
                <template v-if="properties.length === 0">
                    <div class="p-2 text-center text-sm text-white">
                        Add property
                    </div>
                </template>
                <Property
                    v-else
                    v-for="(property, index) in properties"
                    @delete="properties.splice(index, 1)"
                    :key="property.key"
                    :property="property"
                />
            </div>
        </Panel>
    </div>
</template>
