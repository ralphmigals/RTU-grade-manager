<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AssessmentController from '@/actions/App/Http/Controllers/AssessmentController';
import CourseController from '@/actions/App/Http/Controllers/CourseController';
import { create as createTask } from '@/routes/tasks';
import { index as coursesIndex } from '@/routes/courses';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime, formatScore } from '@/lib/format';
import type { Assessment, Course, Task } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Kursi', href: coursesIndex() },
        ],
    },
});

type CourseDetails = Course & {
    assessments: Assessment[];
    tasks: Task[];
};

const props = defineProps<{ course: CourseDetails }>();
</script>

<template>
    <Head :title="props.course.name" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            :title="`${props.course.code} — ${props.course.name}`"
            :description="props.course.description ?? undefined"
        >
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="coursesIndex()">Atpakaļ</Link>
                </Button>
                <Button as-child variant="outline">
                    <Link :href="CourseController.edit.url(props.course.id)"
                        >Labot</Link
                    >
                </Button>
                <Button as-child>
                    <Link :href="AssessmentController.create.url()"
                        >Pievienot atzīmi</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <section class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-lg border border-border/70 bg-card p-4">
                <p class="text-xs text-muted-foreground">Kredītpunkti</p>
                <p class="mt-1 text-xl font-semibold">
                    {{ props.course.credits }}
                </p>
            </div>
            <div class="rounded-lg border border-border/70 bg-card p-4">
                <p class="text-xs text-muted-foreground">Semestris</p>
                <p class="mt-1 text-sm font-medium">
                    {{ props.course.semester?.name ?? '—' }}
                </p>
            </div>
            <div class="rounded-lg border border-border/70 bg-card p-4">
                <p class="text-xs text-muted-foreground">Uzdevumi</p>
                <p class="mt-1 text-xl font-semibold">
                    {{ props.course.tasks.length }}
                </p>
            </div>
        </section>

        <section
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
        >
            <h2 class="mb-4 text-base font-semibold">Atzīmes</h2>
            <EmptyState
                v-if="props.course.assessments.length === 0"
                title="Šim kursam vēl nav atzīmju"
            />
            <div v-else class="divide-y divide-border/70">
                <div
                    v-for="assessment in props.course.assessments"
                    :key="assessment.id"
                    class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div>
                        <p class="text-sm font-medium">
                            {{ assessment.title }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ assessment.assessment_type?.name }} ·
                            {{ formatDateTime(assessment.due_at) }}
                        </p>
                    </div>
                    <p class="text-sm font-semibold">
                        {{
                            assessment.passed !== null &&
                            assessment.passed !== undefined
                                ? assessment.passed
                                    ? 'Izpildīts'
                                    : 'Neizpildīts'
                                : `${formatScore(assessment.score)} / ${formatScore(assessment.max_score)}`
                        }}
                    </p>
                </div>
            </div>
        </section>

        <section
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
        >
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Mājasdarbi</h2>
                <Button as-child variant="ghost" size="sm">
                    <Link :href="createTask()">Pievienot</Link>
                </Button>
            </div>
            <EmptyState
                v-if="props.course.tasks.length === 0"
                title="Šim kursam vēl nav uzdevumu"
            />
            <ul v-else class="space-y-2 text-sm">
                <li
                    v-for="task in props.course.tasks"
                    :key="task.id"
                    class="rounded-md border border-border/70 p-3"
                >
                    <span class="font-medium">{{ task.title }}</span>
                    <span class="ml-2 text-xs text-muted-foreground">{{
                        formatDateTime(task.due_at)
                    }}</span>
                </li>
            </ul>
        </section>
    </div>
</template>
