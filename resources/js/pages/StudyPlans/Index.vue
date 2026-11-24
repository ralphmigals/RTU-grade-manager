<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import StudyPlanController from '@/actions/App/Http/Controllers/StudyPlanController';
import { create } from '@/routes/study-plans';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { StudyPlan } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Mācību plāns', href: StudyPlanController.index.url() },
        ],
    },
});

const props = defineProps<{ plans: StudyPlan[] }>();

function removePlan(plan: StudyPlan): void {
    if (window.confirm(`Vai dzēst plānu "${plan.name}"?`)) {
        router.delete(StudyPlanController.destroy.url(plan.id));
    }
}
</script>

<template>
    <Head title="Mācību plāns" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Mācību plāni"
            description="Plāno semestrus, kursus un kredītpunktus vienuviet."
        >
            <template #actions>
                <Button as-child>
                    <Link :href="create()">Jauns plāns</Link>
                </Button>
            </template>
        </PageHeading>

        <EmptyState
            v-if="props.plans.length === 0"
            title="Vēl nav mācību plānu"
            description="Izveido plānu, lai redzētu visus plānotos kursus kopā."
        />

        <div v-else class="grid gap-4 md:grid-cols-2">
            <article
                v-for="plan in props.plans"
                :key="plan.id"
                class="flex flex-col rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-foreground">
                            {{ plan.name }}
                        </h2>
                        <p class="text-xs text-muted-foreground">
                            {{ plan.semester?.name ?? 'Bez semestra' }}
                        </p>
                    </div>
                    <Badge variant="secondary"
                        >{{ plan.courses.length }} kursi</Badge
                    >
                </div>

                <ul class="mt-4 flex-1 space-y-2 text-sm">
                    <li
                        v-for="course in plan.courses"
                        :key="course.id"
                        class="flex items-center justify-between gap-3 rounded-md bg-muted/40 px-3 py-2"
                    >
                        <span class="truncate"
                            >{{ course.code }} — {{ course.name }}</span
                        >
                        <span class="shrink-0 text-xs text-muted-foreground"
                            >{{ course.credits }} KP</span
                        >
                    </li>
                    <li
                        v-if="plan.courses.length === 0"
                        class="text-sm text-muted-foreground"
                    >
                        Plānā vēl nav kursu.
                    </li>
                </ul>

                <div class="mt-4 flex flex-wrap gap-1">
                    <Button as-child variant="ghost" size="sm">
                        <Link :href="StudyPlanController.show.url(plan.id)"
                            >Skatīt</Link
                        >
                    </Button>
                    <Button as-child variant="ghost" size="sm">
                        <Link :href="StudyPlanController.edit.url(plan.id)"
                            >Labot</Link
                        >
                    </Button>
                    <Button variant="ghost" size="sm" @click="removePlan(plan)"
                        >Dzēst</Button
                    >
                </div>
            </article>
        </div>
    </div>
</template>
