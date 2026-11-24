<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AssessmentTypeController from '@/actions/App/Http/Controllers/Admin/AssessmentTypeController';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import type { AssessmentType } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Administrācija', href: adminDashboard() },
            {
                title: 'Vērtējuma veidi',
                href: AssessmentTypeController.index.url(),
            },
        ],
    },
});

const props = defineProps<{ type: AssessmentType }>();
</script>

<template>
    <Head :title="props.type.name" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading :title="props.type.name">
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="AssessmentTypeController.index.url()"
                        >Atpakaļ</Link
                    >
                </Button>
                <Button as-child>
                    <Link
                        :href="AssessmentTypeController.edit.url(props.type.id)"
                        >Labot</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <dl
            class="grid gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:grid-cols-2 sm:p-6"
        >
            <div>
                <dt class="text-xs text-muted-foreground">Slug</dt>
                <dd class="mt-1 font-mono text-sm">{{ props.type.slug }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Režīms</dt>
                <dd class="mt-1 text-sm">{{ props.type.grading_mode }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Kārtība</dt>
                <dd class="mt-1 text-sm">{{ props.type.sort_order ?? 0 }}</dd>
            </div>
        </dl>
    </div>
</template>
