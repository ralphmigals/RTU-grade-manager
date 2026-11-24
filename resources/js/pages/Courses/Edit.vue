<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index } from '@/routes/courses';
import { dashboard } from '@/routes';
import CourseForm from '@/components/CourseForm.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import type { Course, Semester } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Kursi', href: index() },
        ],
    },
});

defineProps<{
    course: Course;
    semesters: Semester[];
}>();
</script>

<template>
    <Head title="Labot kursu" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            title="Labot kursu"
            description="Atjaunini kursa informāciju un kredītpunktus."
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
            <CourseForm :course="course" :semesters="semesters" />
        </div>
    </div>
</template>
