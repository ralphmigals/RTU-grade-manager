<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index } from '@/routes/assessments';
import { dashboard } from '@/routes';
import AssessmentForm from '@/components/AssessmentForm.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import type { Assessment, AssessmentType, Course } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Atzīmes', href: index() },
        ],
    },
});

defineProps<{
    assessment: Assessment;
    courses: Course[];
    types: AssessmentType[];
}>();
</script>

<template>
    <Head title="Labot atzīmi" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            title="Labot atzīmi"
            description="Atjaunini rezultātu, termiņu vai piezīmes."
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
            <AssessmentForm
                :assessment="assessment"
                :courses="courses"
                :types="types"
            />
        </div>
    </div>
</template>
