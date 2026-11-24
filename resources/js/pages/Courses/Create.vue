<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import CourseController from '@/actions/App/Http/Controllers/CourseController';
import { index } from '@/routes/courses';
import { dashboard } from '@/routes';
import CourseForm from '@/components/CourseForm.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import type { Semester } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Kursi', href: index() },
            { title: 'Jauns kurss', href: CourseController.create.url() },
        ],
    },
});

defineProps<{ semesters: Semester[] }>();
</script>

<template>
    <Head title="Jauns kurss" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            title="Jauns kurss"
            description="Pievieno kursu, kuram sekosi visa semestra garumā."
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
            <CourseForm :semesters="semesters" />
        </div>
    </div>
</template>
