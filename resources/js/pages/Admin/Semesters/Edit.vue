<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import SemesterController from '@/actions/App/Http/Controllers/Admin/SemesterController';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import SemesterForm from '@/components/SemesterForm.vue';
import { Button } from '@/components/ui/button';
import type { Semester } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Administrācija', href: adminDashboard() },
            { title: 'Semestri', href: SemesterController.index.url() },
        ],
    },
});

defineProps<{ semester: Semester }>();
</script>

<template>
    <Head title="Labot semestri" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading title="Labot semestri">
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="SemesterController.index.url()">Atpakaļ</Link>
                </Button>
            </template>
        </PageHeading>

        <div
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-6"
        >
            <SemesterForm :semester="semester" />
        </div>
    </div>
</template>
