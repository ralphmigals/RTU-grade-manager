<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import StudyPlanController from '@/actions/App/Http/Controllers/StudyPlanController';
import { index } from '@/routes/study-plans';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import type { StudyPlan } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Mācību plāns', href: index() },
        ],
    },
});

const props = defineProps<{ plan: StudyPlan }>();
</script>

<template>
    <Head :title="props.plan.name" />

    <div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading
            :title="props.plan.name"
            :description="props.plan.semester?.name"
        >
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="index()">Atpakaļ</Link>
                </Button>
                <Button as-child>
                    <Link :href="StudyPlanController.edit.url(props.plan.id)"
                        >Labot</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <div
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-6"
        >
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Plānotie kursi</h2>
                <p class="text-sm text-muted-foreground">
                    Kopā
                    {{
                        props.plan.courses.reduce(
                            (total, course) => total + course.credits,
                            0,
                        )
                    }}
                    KP
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[520px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-3 py-2">Kods</th>
                            <th class="px-3 py-2">Nosaukums</th>
                            <th class="px-3 py-2">Kredīti</th>
                            <th class="px-3 py-2">Statuss</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr
                            v-for="course in props.plan.courses"
                            :key="course.id"
                        >
                            <td class="px-3 py-2 font-medium">
                                {{ course.code }}
                            </td>
                            <td class="px-3 py-2">{{ course.name }}</td>
                            <td class="px-3 py-2">{{ course.credits }}</td>
                            <td class="px-3 py-2 text-muted-foreground">
                                {{ course.pivot?.status ?? 'planned' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
