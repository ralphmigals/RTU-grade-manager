<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import TaskController from '@/actions/App/Http/Controllers/TaskController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { toDateTimeLocal } from '@/lib/format';
import type { Assessment, Course } from '@/types';

const props = defineProps<{
    courses: Course[];
    assessments: Assessment[];
    task?: {
        id: number;
        course_id: number;
        assessment_id: number | null;
        title: string;
        description: string | null;
        due_at: string | null;
        status: string;
        priority: string;
    } | null;
}>();

const form = useForm({
    course_id: props.task?.course_id ?? '',
    assessment_id: props.task?.assessment_id ?? '',
    title: props.task?.title ?? '',
    description: props.task?.description ?? '',
    due_at: toDateTimeLocal(props.task?.due_at ?? null),
    status: props.task?.status ?? 'todo',
    priority: props.task?.priority ?? 'medium',
});

function submit(): void {
    if (props.task) {
        form.put(TaskController.update.url(props.task.id));

        return;
    }

    form.post(TaskController.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="title">Uzdevuma nosaukums</Label>
            <Input
                id="title"
                v-model="form.title"
                placeholder="Mājasdarbs #4"
                required
            />
            <InputError :message="form.errors.title" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="course_id">Kurss</Label>
                <select
                    id="course_id"
                    v-model="form.course_id"
                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
                    required
                >
                    <option value="" disabled>Izvēlies kursu</option>
                    <option
                        v-for="course in courses"
                        :key="course.id"
                        :value="course.id"
                    >
                        {{ course.code }} — {{ course.name }}
                    </option>
                </select>
                <InputError :message="form.errors.course_id" />
            </div>

            <div class="grid gap-2">
                <Label for="assessment_id">Saistītā atzīme</Label>
                <select
                    id="assessment_id"
                    v-model="form.assessment_id"
                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
                >
                    <option value="">Nav saistīts</option>
                    <option
                        v-for="assessment in assessments"
                        :key="assessment.id"
                        :value="assessment.id"
                    >
                        {{ assessment.title }}
                    </option>
                </select>
                <InputError :message="form.errors.assessment_id" />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="grid gap-2">
                <Label for="status">Statuss</Label>
                <select
                    id="status"
                    v-model="form.status"
                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
                >
                    <option value="todo">Jādara</option>
                    <option value="in_progress">Processā</option>
                    <option value="done">Pabeigts</option>
                </select>
                <InputError :message="form.errors.status" />
            </div>

            <div class="grid gap-2">
                <Label for="priority">Prioritāte</Label>
                <select
                    id="priority"
                    v-model="form.priority"
                    class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
                >
                    <option value="low">Zema</option>
                    <option value="medium">Vidēja</option>
                    <option value="high">Augsta</option>
                </select>
                <InputError :message="form.errors.priority" />
            </div>

            <div class="grid gap-2">
                <Label for="due_at">Termiņš</Label>
                <Input
                    id="due_at"
                    v-model="form.due_at"
                    type="datetime-local"
                />
                <InputError :message="form.errors.due_at" />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="description">Apraksts</Label>
            <textarea
                id="description"
                v-model="form.description"
                rows="4"
                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm"
            ></textarea>
            <InputError :message="form.errors.description" />
        </div>

        <Button type="submit" :disabled="form.processing">
            {{ task ? 'Saglabāt' : 'Pievienot uzdevumu' }}
        </Button>
    </form>
</template>
