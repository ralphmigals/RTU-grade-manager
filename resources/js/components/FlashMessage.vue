<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const message = computed(() => {
    const flash = page.props.flash as { success?: string } | undefined;

    return flash?.success ?? null;
});
</script>

<template>
    <div
        v-if="message"
        class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200"
        role="status"
    >
        {{ message }}
    </div>
</template>
