<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index } from '@/routes/assessments';
import { dashboard } from '@/routes';
import AssessmentForm from '@/components/AssessmentForm.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import type { AssessmentType, Course } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Atzīmes', href: index() },
            { title: 'Jauna atzīme', href: index() },
        ],
    },
});

defineProps<{
    courses: Course[];
    types: AssessmentType[];
}>();
</script>

<template>
    <Head title="Jauna atzīme" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            title="Jauna atzīme"
            description="Pievieno kontroldarba, mājasdarba vai ieskaites rezultātu."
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
            <AssessmentForm :courses="courses" :types="types" />
        </div>
    </div>
</template>
