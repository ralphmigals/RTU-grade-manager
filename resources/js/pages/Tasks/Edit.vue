<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index } from '@/routes/tasks';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import TaskForm from '@/components/TaskForm.vue';
import { Button } from '@/components/ui/button';
import type { Assessment, Course } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Mājasdarbi', href: index() },
        ],
    },
});

type TaskFormData = {
    id: number;
    course_id: number;
    assessment_id: number | null;
    title: string;
    description: string | null;
    due_at: string | null;
    status: string;
    priority: string;
};

defineProps<{
    task: TaskFormData;
    courses: Course[];
    assessments: Assessment[];
}>();
</script>

<template>
    <Head title="Labot uzdevumu" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            title="Labot uzdevumu"
            description="Atjaunini uzdevuma saturu un statusu."
        >
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="index()">Atpakaļ</Link>
                </Button>
            </template>
        </PageHeading>

        <div
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-6"
        >
            <TaskForm
                :task="task"
                :courses="courses"
                :assessments="assessments"
            />
        </div>
    </div>
</template>
