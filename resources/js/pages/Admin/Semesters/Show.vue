<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import SemesterController from '@/actions/App/Http/Controllers/Admin/SemesterController';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/format';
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

const props = defineProps<{ semester: Semester }>();
</script>

<template>
    <Head :title="props.semester.name" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading :title="props.semester.name">
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="SemesterController.index.url()">Atpakaļ</Link>
                </Button>
                <Button as-child>
                    <Link :href="SemesterController.edit.url(props.semester.id)"
                        >Labot</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <dl
            class="grid gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:grid-cols-2 sm:p-6"
        >
            <div>
                <dt class="text-xs text-muted-foreground">Sākums</dt>
                <dd class="mt-1 text-sm">
                    {{ formatDate(props.semester.starts_on) }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Beigas</dt>
                <dd class="mt-1 text-sm">
                    {{ formatDate(props.semester.ends_on) }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Statuss</dt>
                <dd class="mt-1 text-sm">
                    {{ props.semester.is_active ? 'Aktīvs' : 'Neaktīvs' }}
                </dd>
            </div>
        </dl>
    </div>
</template>
