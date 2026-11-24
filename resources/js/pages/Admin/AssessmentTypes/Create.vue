<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AssessmentTypeController from '@/actions/App/Http/Controllers/Admin/AssessmentTypeController';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard } from '@/routes';
import AssessmentTypeForm from '@/components/AssessmentTypeForm.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';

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
</script>

<template>
    <Head title="Jauns vērtējuma veids" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading title="Jauns vērtējuma veids">
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="AssessmentTypeController.index.url()"
                        >Atpakaļ</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <div
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-6"
        >
            <AssessmentTypeForm />
        </div>
    </div>
</template>
