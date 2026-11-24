<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index } from '@/routes/study-plans';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import StudyPlanForm from '@/components/StudyPlanForm.vue';
import { Button } from '@/components/ui/button';
import type { Course, Semester } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Mācību plāns', href: index() },
            { title: 'Jauns plāns', href: index() },
        ],
    },
});

defineProps<{
    courses: Course[];
    semesters: Semester[];
}>();
</script>

<template>
    <Head title="Jauns mācību plāns" />

    <div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            title="Jauns mācību plāns"
            description="Izvēlies semestri un kursus, kurus plāno apgūt."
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
            <StudyPlanForm
                :available-courses="courses"
                :semesters="semesters"
            />
        </div>
    </div>
</template>
