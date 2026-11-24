<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import { create } from '@/routes/tasks';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDateTime } from '@/lib/format';
import type { Course, Paginated, Task } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Mājasdarbi', href: TaskController.index.url() },
        ],
    },
});

const props = defineProps<{
    tasks: Paginated<Task>;
    courses: Course[];
    filters: { course?: string; status?: string; search?: string };
}>();

const filters = reactive({
    course: props.filters.course ?? '',
    status: props.filters.status ?? '',
    search: props.filters.search ?? '',
});

function applyFilters(): void {
    router.get(
        TaskController.index.url(),
        { ...filters },
        { preserveState: true },
    );
}

function resetFilters(): void {
    Object.assign(filters, { course: '', status: '', search: '' });
    router.get(TaskController.index.url(), {}, { preserveState: true });
}

function removeTask(task: Task): void {
    if (window.confirm(`Vai dzēst uzdevumu "${task.title}"?`)) {
        router.delete(TaskController.destroy.url(task.id));
    }
}

function toggleDone(task: Task): void {
    router.patch(
        TaskController.update.url(task.id),
        {
            course_id: task.course?.id,
            title: task.title,
            description: task.description ?? '',
            due_at: task.due_at,
            status: task.status === 'done' ? 'todo' : 'done',
            priority: task.priority,
        },
        { preserveScroll: true },
    );
}

const statusLabels: Record<string, string> = {
    todo: 'Jādara',
    in_progress: 'Processā',
    done: 'Pabeigts',
};
</script>

<template>
    <Head title="Mājasdarbi" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Mājasdarbi"
            description="Seko līdzi uzdevumiem, termiņiem un prioritātēm."
        >
            <template #actions>
                <Button as-child>
                    <Link :href="create()">Pievienot uzdevumu</Link>
                </Button>
            </template>
        </PageHeading>

        <form
            class="grid gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:grid-cols-2 lg:grid-cols-4"
            @submit.prevent="applyFilters"
        >
            <Input
                v-model="filters.search"
                placeholder="Meklēt uzdevumu"
                aria-label="Meklēt"
            />
            <select
                v-model="filters.course"
                class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                aria-label="Kurss"
            >
                <option value="">Visi kursi</option>
                <option
                    v-for="course in props.courses"
                    :key="course.id"
                    :value="course.id"
                >
                    {{ course.code }} — {{ course.name }}
                </option>
            </select>
            <select
                v-model="filters.status"
                class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                aria-label="Statuss"
            >
                <option value="">Jebkurš statuss</option>
                <option value="todo">Jādara</option>
                <option value="in_progress">Processā</option>
                <option value="done">Pabeigts</option>
            </select>
            <div class="flex gap-2">
                <Button type="submit" class="flex-1">Lietot filtrus</Button>
                <Button type="button" variant="outline" @click="resetFilters"
                    >Notīrīt</Button
                >
            </div>
        </form>

        <div class="rounded-xl border border-border/70 bg-card shadow-xs">
            <EmptyState
                v-if="props.tasks.data.length === 0"
                title="Nav atrasts neviens uzdevums"
                description="Pievieno jaunu mājasdarbu vai maini filtrus."
            />

            <div v-else class="divide-y divide-border/70">
                <div
                    v-for="task in props.tasks.data"
                    :key="task.id"
                    class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="flex min-w-0 items-start gap-3">
                        <input
                            type="checkbox"
                            class="mt-1 size-4 rounded border-input"
                            :checked="task.status === 'done'"
                            :aria-label="
                                task.status === 'done'
                                    ? 'Atzīmēt kā jādara'
                                    : 'Atzīmēt kā pabeigtu'
                            "
                            @change="toggleDone(task)"
                        />
                        <div class="min-w-0">
                            <p
                                class="truncate text-sm font-medium"
                                :class="
                                    task.status === 'done'
                                        ? 'text-muted-foreground line-through'
                                        : ''
                                "
                            >
                                {{ task.title }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ task.course?.code }} ·
                                {{ formatDateTime(task.due_at) }} ·
                                {{ statusLabels[task.status] }}
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-1">
                        <Button as-child variant="ghost" size="sm">
                            <Link :href="TaskController.show.url(task.id)"
                                >Skatīt</Link
                            >
                        </Button>
                        <Button as-child variant="ghost" size="sm">
                            <Link :href="TaskController.edit.url(task.id)"
                                >Labot</Link
                            >
                        </Button>
                        <Button
                            variant="ghost"
                            size="sm"
                            @click="removeTask(task)"
                            >Dzēst</Button
                        >
                    </div>
                </div>
            </div>
        </div>

        <div v-if="props.tasks.last_page > 1" class="flex flex-wrap gap-2">
            <Link
                v-for="link in props.tasks.links"
                :key="link.label"
                :href="link.url ?? ''"
                :class="[
                    'rounded-md border px-3 py-1.5 text-sm',
                    link.active
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border bg-card',
                    !link.url ? 'pointer-events-none opacity-50' : '',
                ]"
                v-html="link.label"
            />
        </div>
    </div>
</template>
