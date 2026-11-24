<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import { index } from '@/routes/tasks';
import { dashboard } from '@/routes';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { formatDateTime } from '@/lib/format';
import type { Task } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Mājasdarbi', href: index() },
        ],
    },
});

const props = defineProps<{ task: Task }>();
</script>

<template>
    <Head :title="props.task.title" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <PageHeading :title="props.task.title">
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="index()">Atpakaļ</Link>
                </Button>
                <Button as-child>
                    <Link :href="TaskController.edit.url(props.task.id)"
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
                    {{ props.task.course?.name }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Termiņš</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ formatDateTime(props.task.due_at) }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Statuss</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ props.task.status }}
                </dd>
            </div>
            <div>
                <dt class="text-xs text-muted-foreground">Prioritāte</dt>
                <dd class="mt-1 text-sm font-medium">
                    {{ props.task.priority }}
                </dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs text-muted-foreground">Apraksts</dt>
                <dd class="mt-1 text-sm whitespace-pre-line">
                    {{ props.task.description || '—' }}
                </dd>
            </div>
        </dl>
    </div>
</template>
