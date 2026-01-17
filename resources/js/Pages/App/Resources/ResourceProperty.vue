<script setup lang="ts">
import getUnicodeFlagIcon from "country-flag-icons/unicode";

const props = defineProps<{
    resource: App.Data.ResourceData;
    property: string;
}>();

const computedProperty = computed(() => {
    // Regular expression to match all parts of the input string
    const regex = /\{(\w+):([^}]+)\}([^\s,]*)(\s*,?)/g;
    const result = [];
    let match;
    let lastIndex = 0;

    // Iterate over all matches
    while ((match = regex.exec(props.property)) !== null) {
        const type = match[1]; // Extracted type (e.g., "img", "text")
        const keyPath = match[2].split("."); // Extract key path
        const suffix = match[3] || ""; // Extract any text after the closing brace
        const hasComma = match[4]; // Check if there's a trailing comma

        // Add intermediate text between matches as separate text object if it exists
        if (match.index > lastIndex) {
            const intermediateText = props.property
                .substring(lastIndex, match.index)
                .trim();
            if (intermediateText) {
                result.push({
                    type: "text",
                    value: intermediateText,
                });
            }
        }

        // Retrieve the value from the resource object using the key path
        let value = props.resource.properties;

        for (let i = 1; i < keyPath.length; i++) {
            if (value && value[keyPath[i]]) {
                value = value[keyPath[i]];
            } else if (!value[keyPath[i]]) {
                value = "-";
            } else {
                value = "-";
                console.error(
                    `Error: Key path not found: ${keyPath.slice(0, i + 1).join(".")}`,
                );
            }
        }

        // Combine value with suffix and trim to remove any unwanted spaces
        let fullValue = `${value}${suffix}`.trim();

        // Append comma if it exists in the original string
        if (hasComma && hasComma.includes(",")) {
            fullValue += ",";
        }

        // Push the transformed object into the result array
        result.push({
            type,
            value: fullValue,
        });

        // Update lastIndex to end of the current match
        lastIndex = regex.lastIndex;
    }

    // Add remaining text after the last match as a separate text object
    if (lastIndex < props.property.length) {
        const remainingText = props.property.substring(lastIndex).trim();
        if (remainingText) {
            result.push({
                type: "text",
                value: remainingText,
            });
        }
    }

    return result;
});

const currentTime = (timezone) => {
    return dayjs(
        new Date().toLocaleString("en-US", {
            timeZone: timezone,
        }),
    ).format("HH:mm");
};
</script>

<template>
    <div class="flex w-full items-center space-x-1.5">
        <template v-for="(node, index) in computedProperty" :key="index">
            <img v-if="node.type == 'img'" :src="node.value" class="h-3 w-3" />
            <div class="inline-block" v-else-if="node.type == 'text'">
                {{ node.value }}
            </div>
            <span v-else-if="node.type == 'currentTimeTimezone'">
                {{ currentTime(node.value) }}
            </span>
            <span v-else-if="node.type == 'countryFlag'">
                <template v-if="node.value && node.value !== '-'">
                    {{ getUnicodeFlagIcon(node.value) }}
                </template>
            </span>
            <span v-else>-</span>
        </template>
    </div>
</template>
