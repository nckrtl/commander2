<script setup lang="ts">
import { Head } from "@inertiajs/vue3";
import { Input } from "@livtoff/vue3";

const props = defineProps<{
    pageTitle: string;
}>();

reactive({
    pageTitle: props.pageTitle + " - Homeopp",
});

onMounted(() => {});
</script>

<template>
    <Head title="Welcome" />

    <div class="mx-auto h-96 w-full max-w-2xl content-center">
        <Input />
    </div>
</template>
