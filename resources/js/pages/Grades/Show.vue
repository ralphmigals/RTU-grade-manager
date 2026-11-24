<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AssessmentController from '@/actions/App/Http/Controllers/AssessmentController';
import { index } from '@/routes/assessments';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime, formatScore } from '@/lib/format';
import type { Assessment } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Atzīmes', href: index() },
        ],
    },
});

const props = defineProps<{ assessment: Assessment }>();
</script>

<template>
    <Head :title="props.assessment.title" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading :title="props.assessment.title">
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="index()">Atpakaļ</Link>
                </Button>
                <Button as-child>
                    <Link
                        :href="
                            AssessmentController.edit.url(props.assessment.id)
                        "
                        >Labot</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <dl
            class="grid gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:grid-cols-2 sm:p-6"
        >
            <div>
                <dt class="text-xs text-muted-foreground">Kurss</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ props.assessment.course?.name }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Veids</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ props.assessment.assessment_type?.name }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Rezultāts</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{
                        props.assessment.passed !== null &&
                        props.assessment.passed !== undefined
                            ? props.assessment.passed
                                ? 'Izpildīts'
                                : 'Neizpildīts'
                            : `${formatScore(props.assessment.score)} / ${formatScore(props.assessment.max_score)}`
                    }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Termiņš</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ formatDateTime(props.assessment.due_at) }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Iekļauts vidējā</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ props.assessment.include_in_average ? 'Jā' : 'Nē' }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Pabeigts</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ formatDateTime(props.assessment.completed_at) }}
                </dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs text-muted-foreground">Piezīmes</dt>
                <dd class="mt-1 text-sm whitespace-pre-line">
                    {{ props.assessment.notes || '—' }}
                </dd>
            </div>
        </dl>
    </div>
</template>
