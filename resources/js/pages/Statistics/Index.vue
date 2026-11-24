<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import StatisticsController from '@/actions/App/Http/Controllers/StatisticsController';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import PageHeading from '@/components/PageHeading.vue';
import StatCard from '@/components/StatCard.vue';
import StatisticsBars from '@/components/StatisticsBars.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime, formatScore } from '@/lib/format';
import type { Assessment, Semester, StatisticsSummary } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Statistika', href: StatisticsController.index.url() },
        ],
    },
});

const props = defineProps<{
    statistics: StatisticsSummary;
    assessments: Assessment[];
    filters: { semester?: string };
    semesters: Semester[];
}>();

const filters = reactive({ semester: props.filters.semester ?? '' });

function applyFilters(): void {
    router.get(
        StatisticsController.index.url(),
        { ...filters },
        { preserveState: true },
    );
}

function resetFilters(): void {
    filters.semester = '';
    router.get(StatisticsController.index.url(), {}, { preserveState: true });
}

function resultLabel(assessment: Assessment): string {
    if (assessment.passed !== null && assessment.passed !== undefined) {
        return assessment.passed ? 'Izpildīts' : 'Neizpildīts';
    }

    if (assessment.percentage === null) {
        return 'Vēl nav vērtēts';
    }

    return `${formatScore(assessment.percentage)} %`;
}
</script>

<template>
    <Head title="Statistika" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            title="Statistika"
            description="Vidējais vērtējums tiek rēķināts tikai no punktu atzīmēm, kuras ir iekļautas aprēķinā."
        />

        <form
            class="flex flex-col gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:flex-row sm:items-end"
            @submit.prevent="applyFilters"
        >
            <div class="grid flex-1 gap-2">
                <label for="semester" class="text-sm font-medium"
                    >Semestris</label
                >
                <select
                    id="semester"
                    v-model="filters.semester"
                    class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                >
                    <option value="">Visi semestri</option>
                    <option
                        v-for="semester in props.semesters"
                        :key="semester.id"
                        :value="semester.id"
                    >
                        {{ semester.name }}
                    </option>
                </select>
            </div>
            <div class="flex gap-2">
                <Button type="submit">Lietot</Button>
                <Button type="button" variant="outline" @click="resetFilters"
                    >Notīrīt</Button
                >
            </div>
        </form>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard
                label="Vidējā atzīme"
                :value="
                    props.statistics.average === null
                        ? null
                        : `${formatScore(props.statistics.average)} %`
                "
            />
            <StatCard
                label="Vidējā pēc kredītiem"
                :value="
                    props.statistics.weighted_average === null
                        ? null
                        : `${formatScore(props.statistics.weighted_average)} %`
                "
            />
            <StatCard
                label="Vērtējumi"
                :value="`${props.statistics.graded} / ${props.statistics.total}`"
            />
            <StatCard
                label="Neiekļautie"
                :value="props.statistics.excluded"
                hint="Piemēram, ieskaites bez punktiem"
            />
        </section>

        <section class="grid gap-4 lg:grid-cols-2">
            <div
                class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
            >
                <h2 class="mb-4 text-base font-semibold">
                    Pa vērtējuma veidiem
                </h2>
                <StatisticsBars :groups="props.statistics.by_type" />
            </div>
            <div
                class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
            >
                <h2 class="mb-4 text-base font-semibold">Pa kursiem</h2>
                <StatisticsBars :groups="props.statistics.by_course" />
            </div>
        </section>

        <section
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
        >
            <h2 class="mb-4 text-base font-semibold">Pēdējie vērtējumi</h2>
            <EmptyState
                v-if="props.assessments.length === 0"
                title="Nav datu izvēlētajam filtram"
            />
            <div v-else class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-3 py-2">Nosaukums</th>
                            <th class="px-3 py-2">Kurss</th>
                            <th class="px-3 py-2">Termiņš</th>
                            <th class="px-3 py-2">Rezultāts</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr
                            v-for="assessment in props.assessments"
                            :key="assessment.id"
                        >
                            <td class="px-3 py-2 font-medium">
                                {{ assessment.title }}
                            </td>
                            <td class="px-3 py-2">
                                {{ assessment.course?.code }}
                            </td>
                            <td class="px-3 py-2 text-muted-foreground">
                                {{ formatDateTime(assessment.due_at) }}
                            </td>
                            <td class="px-3 py-2">
                                {{ resultLabel(assessment) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
