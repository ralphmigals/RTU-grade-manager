<script setup lang="ts">
defineProps<{
    label: string;
    value: string | number | null | undefined;
    hint?: string;
}>();
</script>

<template>
    <div
        class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
    >
        <p
            class="text-xs font-medium tracking-wide text-muted-foreground uppercase"
        >
            {{ label }}
        </p>
        <p class="mt-2 text-2xl font-semibold text-foreground sm:text-3xl">
            {{ value ?? '—' }}
        </p>
        <p v-if="hint" class="mt-1 text-xs text-muted-foreground">
            {{ hint }}
        </p>
    </div>
</template>
