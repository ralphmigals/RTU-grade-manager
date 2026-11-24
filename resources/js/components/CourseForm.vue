<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import CourseController from '@/actions/App/Http/Controllers/CourseController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Course, Semester } from '@/types';

const props = defineProps<{
    course?: Course | null;
    semesters: Semester[];
}>();

const form = useForm({
    code: props.course?.code ?? '',
    name: props.course?.name ?? '',
    credits: props.course?.credits ?? 6,
    semester_id: props.course?.semester_id ?? '',
    color: props.course?.color ?? '#2563eb',
    description: props.course?.description ?? '',
});

function submit(): void {
    if (props.course) {
        form.put(CourseController.update.url(props.course.id));

        return;
    }

    form.post(CourseController.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="code">Kursa kods</Label>
            <Input id="code" v-model="form.code" placeholder="DD161" required />
            <InputError :message="form.errors.code" />
        </div>

        <div class="grid gap-2">
            <Label for="name">Nosaukums</Label>
            <Input
                id="name"
                v-model="form.name"
                placeholder="Datubāzu sistēmas"
                required
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="grid gap-2">
            <Label for="credits">Kredītpunkti</Label>
            <Input
                id="credits"
                v-model.number="form.credits"
                type="number"
                min="1"
                max="60"
                required
            />
            <InputError :message="form.errors.credits" />
        </div>

        <div class="grid gap-2">
            <Label for="semester_id">Semestris</Label>
            <select
                id="semester_id"
                v-model="form.semester_id"
                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
            >
                <option value="">Bez semestra</option>
                <option
                    v-for="semester in semesters"
                    :key="semester.id"
                    :value="semester.id"
                >
                    {{ semester.name }}
                </option>
            </select>
            <InputError :message="form.errors.semester_id" />
        </div>

        <div class="grid gap-2">
            <Label for="color">Krāsa</Label>
            <Input
                id="color"
                v-model="form.color"
                type="color"
                class="h-10 w-20 p-1"
            />
            <InputError :message="form.errors.color" />
        </div>

        <div class="grid gap-2">
            <Label for="description">Apraksts</Label>
            <textarea
                id="description"
                v-model="form.description"
                rows="3"
                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm"
                placeholder="Īss kursa apraksts"
            ></textarea>
            <InputError :message="form.errors.description" />
        </div>

        <Button type="submit" :disabled="form.processing">
            {{ course ? 'Saglabāt' : 'Pievienot kursu' }}
        </Button>
    </form>
</template>
