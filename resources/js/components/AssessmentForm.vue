<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import AssessmentController from '@/actions/App/Http/Controllers/AssessmentController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { toDateTimeLocal } from '@/lib/format';
import type { Assessment, AssessmentType, Course } from '@/types';

const props = defineProps<{
    courses: Course[];
    types: AssessmentType[];
    assessment?: Assessment | null;
}>();

const form = useForm({
    course_id: props.assessment?.course?.id ?? '',
    assessment_type_id: props.assessment?.assessment_type?.id ?? '',
    title: props.assessment?.title ?? '',
    due_at: toDateTimeLocal(props.assessment?.due_at ?? null),
    score: props.assessment?.score ?? '',
    max_score: props.assessment?.max_score ?? '',
    passed:
        props.assessment?.passed === null ||
        props.assessment?.passed === undefined
            ? ''
            : props.assessment.passed
              ? '1'
              : '0',
    include_in_average: props.assessment?.include_in_average ?? true,
    notes: props.assessment?.notes ?? '',
    completed_at: toDateTimeLocal(props.assessment?.completed_at ?? null),
});

const selectedType = computed<AssessmentType | undefined>(() =>
    props.types.find((type) => type.id === Number(form.assessment_type_id)),
);

watch(
    () => form.assessment_type_id,
    () => {
        if (selectedType.value?.grading_mode === 'pass_fail') {
            form.score = '';
            form.max_score = '';
        } else {
            form.passed = '';
        }
    },
);

function submit(): void {
    if (props.assessment) {
        form.put(AssessmentController.update.url(props.assessment.id));

        return;
    }

    form.post(AssessmentController.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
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
            <Label for="assessment_type_id">Veids</Label>
            <select
                id="assessment_type_id"
                v-model="form.assessment_type_id"
                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
                required
            >
                <option value="" disabled>Izvēlies veidu</option>
                <option v-for="type in types" :key="type.id" :value="type.id">
                    {{ type.name }}
                </option>
            </select>
            <InputError :message="form.errors.assessment_type_id" />
        </div>

        <div class="grid gap-2">
            <Label for="title">Nosaukums</Label>
            <Input
                id="title"
                v-model="form.title"
                placeholder="1. kontroldarbs"
                required
            />
            <InputError :message="form.errors.title" />
        </div>

        <div class="grid gap-2">
            <Label for="due_at">Termiņš</Label>
            <Input id="due_at" v-model="form.due_at" type="datetime-local" />
            <InputError :message="form.errors.due_at" />
        </div>

        <div
            v-if="selectedType?.grading_mode === 'pass_fail'"
            class="grid gap-2"
        >
            <Label>Ieskaites rezultāts</Label>
            <div class="flex gap-4">
                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.passed" type="radio" value="1" />
                    Izpildīts
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.passed" type="radio" value="0" />
                    Neizpildīts
                </label>
                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.passed" type="radio" value="" /> Vēl
                    nav
                </label>
            </div>
            <InputError :message="form.errors.passed" />
        </div>

        <div v-else class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="score">Iegūtā atzīme</Label>
                <Input
                    id="score"
                    v-model="form.score"
                    type="number"
                    min="0"
                    step="0.01"
                    placeholder="8.5"
                />
                <InputError :message="form.errors.score" />
            </div>
            <div class="grid gap-2">
                <Label for="max_score">Maksimums</Label>
                <Input
                    id="max_score"
                    v-model="form.max_score"
                    type="number"
                    min="0.01"
                    step="0.01"
                    placeholder="10"
                />
                <InputError :message="form.errors.max_score" />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="completed_at">Pabeigts</Label>
            <Input
                id="completed_at"
                v-model="form.completed_at"
                type="datetime-local"
            />
            <InputError :message="form.errors.completed_at" />
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input
                v-model="form.include_in_average"
                type="checkbox"
                class="rounded border-input"
            />
            Iekļaut vidējā vērtējuma aprēķinā
        </label>
        <InputError :message="form.errors.include_in_average" />

        <div class="grid gap-2">
            <Label for="notes">Piezīmes</Label>
            <textarea
                id="notes"
                v-model="form.notes"
                rows="3"
                class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm"
            ></textarea>
            <InputError :message="form.errors.notes" />
        </div>

        <Button type="submit" :disabled="form.processing">
            {{ assessment ? 'Saglabāt' : 'Pievienot atzīmi' }}
        </Button>
    </form>
</template>
