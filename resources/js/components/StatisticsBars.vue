<script setup lang="ts">
import { formatScore } from '@/lib/format';
import type { StatisticsGroup } from '@/types';

defineProps<{ groups: StatisticsGroup[] }>();
</script>

<template>
    <div v-if="groups.length === 0" class="text-sm text-muted-foreground">
        Nav pietiekami daudz datu.
    </div>

    <div v-else class="space-y-3">
        <div v-for="group in groups" :key="group.label">
            <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                <span class="truncate">{{ group.label }}</span>
                <span class="shrink-0 font-medium"
                    >{{ formatScore(group.average) }} %</span
                >
            </div>
            <div class="h-2 overflow-hidden rounded-full bg-muted">
                <div
                    class="h-full rounded-full bg-primary"
                    :style="{
                        width: `${Math.min(100, Math.max(0, group.average))}%`,
                    }"
                />
            </div>
        </div>
    </div>
</template>
