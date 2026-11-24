<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { create as createAssessment } from '@/routes/assessments';
import { create as createCourse } from '@/routes/courses';
import { create as createTask } from '@/routes/tasks';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import StatCard from '@/components/StatCard.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime, formatScore } from '@/lib/format';
import type {
    Assessment,
    CalendarEvent,
    StatisticsSummary,
    Task,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Pārskats', href: dashboard() }],
    },
});

const props = defineProps<{
    summary: StatisticsSummary;
    courseCount: number;
    recentAssessments: Assessment[];
    upcomingTasks: Task[];
    upcomingEvents: CalendarEvent[];
}>();

function gradeLabel(assessment: Assessment): string {
    if (assessment.passed !== null && assessment.passed !== undefined) {
        return assessment.passed ? 'Izpildīts' : 'Neizpildīts';
    }

    if (assessment.score === null || assessment.max_score === null) {
        return 'Vēl nav vērtēts';
    }

    return `${formatScore(assessment.score)} / ${formatScore(assessment.max_score)}`;
}
</script>

<template>
    <Head title="Pārskats" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Sveiki, RTU student!"
            description="Ātrs pārskats par atzīmēm, uzdevumiem un tuvojošajiem notikumiem."
        >
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="createCourse()">Jauns kurss</Link>
                </Button>
                <Button as-child variant="outline">
                    <Link :href="createTask()">Jauns mājasdarbs</Link>
                </Button>
                <Button as-child>
                    <Link :href="createAssessment()">Pievienot atzīmi</Link>
                </Button>
            </template>
        </PageHeading>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard
                label="Vidējā atzīme"
                :value="
                    props.summary.average === null
                        ? null
                        : `${formatScore(props.summary.average)} %`
                "
                hint="Tikai punktu vērtējumi, kas iekļauti aprēķinā"
            />
            <StatCard
                label="Kursi"
                :value="props.courseCount"
                hint="Aktīvie mācību kursi"
            />
            <StatCard
                label="Jāpabeidz"
                :value="props.summary.pending"
                hint="Vēl nebijuši vērtējumi"
            />
            <StatCard
                label="Ieskaites"
                :value="`${props.summary.passed} / ${props.summary.passed + props.summary.failed}`"
                hint="Izpildītas no visām ieskaitēm"
            />
        </section>

        <section class="grid gap-4 lg:grid-cols-3">
            <div
                class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5 lg:col-span-2"
            >
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-foreground">
                        Pēdējās atzīmes
                    </h2>
                    <Link
                        :href="createAssessment()"
                        class="text-sm text-primary hover:underline"
                    >
                        Pievienot
                    </Link>
                </div>

                <EmptyState
                    v-if="props.recentAssessments.length === 0"
                    title="Vēl nav atzīmju"
                    description="Pievieno pirmo kontroldarbu, mājasdarbu vai ieskaiti."
                />

                <div v-else class="divide-y divide-border/70">
                    <div
                        v-for="assessment in props.recentAssessments"
                        :key="assessment.id"
                        class="flex flex-col gap-2 py-3 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="min-w-0">
                            <p
                                class="truncate text-sm font-medium text-foreground"
                            >
                                {{ assessment.title }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ assessment.course?.code }} ·
                                {{ assessment.assessment_type?.name }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="font-semibold text-foreground">{{
                                gradeLabel(assessment)
                            }}</span>
                            <span class="text-xs text-muted-foreground">
                                {{ formatDateTime(assessment.due_at) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
            >
                <h2 class="mb-4 text-base font-semibold text-foreground">
                    Tuvojošies mājasdarbi
                </h2>

                <EmptyState
                    v-if="props.upcomingTasks.length === 0"
                    title="Nav aktīvu mājasdarbu"
                    description="Visi uzdevumi ir pabeigti vai termiņš vēl nav noteikts."
                />

                <ul v-else class="space-y-3">
                    <li
                        v-for="task in props.upcomingTasks"
                        :key="task.id"
                        class="text-sm"
                    >
                        <p class="font-medium text-foreground">
                            {{ task.title }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ task.course?.code }} ·
                            {{ formatDateTime(task.due_at) }}
                        </p>
                    </li>
                </ul>
            </div>
        </section>

        <section
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
        >
            <h2 class="mb-4 text-base font-semibold text-foreground">
                Kalendāra notikumi
            </h2>

            <EmptyState
                v-if="props.upcomingEvents.length === 0"
                title="Nav importētu notikumu"
                description="Importē RTU kalendāru no iPhone vai Google, lai redzētu lekcijas un eksāmenus."
            />

            <div v-else class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                <div
                    v-for="event in props.upcomingEvents"
                    :key="event.id"
                    class="rounded-lg border border-border/70 p-3"
                >
                    <p class="text-sm font-medium text-foreground">
                        {{ event.title }}
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground">
                        {{ formatDateTime(event.starts_at) }}
                    </p>
                    <p
                        v-if="event.location"
                        class="text-xs text-muted-foreground"
                    >
                        {{ event.location }}
                    </p>
                </div>
            </div>
        </section>
    </div>
</template>
