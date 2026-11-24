<script setup lang="ts">
defineProps<{
    title: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="rounded-lg border border-dashed border-border/80 px-4 py-10 text-center"
    >
        <p class="text-sm font-medium text-foreground">{{ title }}</p>
        <p v-if="description" class="mt-1 text-sm text-muted-foreground">
            {{ description }}
        </p>
    </div>
</template>
