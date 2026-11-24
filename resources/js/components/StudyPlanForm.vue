<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import StudyPlanController from '@/actions/App/Http/Controllers/StudyPlanController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Course, Semester, StudyPlan } from '@/types';

type SelectedCourse = {
    course_id: number;
    planned_credits: number;
    status: string;
};

const props = defineProps<{
    availableCourses: Course[];
    semesters: Semester[];
    plan?: StudyPlan | null;
}>();

const form = useForm({
    name: props.plan?.name ?? '',
    semester_id: props.plan?.semester_id ?? '',
    courses: (props.plan?.courses ?? []).map((course): SelectedCourse => ({
        course_id: course.id,
        planned_credits: course.credits,
        status: 'planned',
    })),
});

function selectedCourse(courseId: number): SelectedCourse | undefined {
    return form.courses.find((item) => item.course_id === courseId);
}

function toggleCourse(courseId: number, checked: boolean): void {
    if (checked) {
        form.courses.push({
            course_id: courseId,
            planned_credits:
                props.availableCourses.find((course) => course.id === courseId)
                    ?.credits ?? 6,
            status: 'planned',
        });

        return;
    }

    form.courses = form.courses.filter((item) => item.course_id !== courseId);
}

function updateCourse(
    courseId: number,
    field: 'planned_credits' | 'status',
    event: Event,
): void {
    const item = form.courses.find(
        (candidate) => candidate.course_id === courseId,
    );

    if (!item) {
        return;
    }

    const value = (event.target as HTMLInputElement | HTMLSelectElement).value;

    if (field === 'planned_credits') {
        item.planned_credits = Number(value);

        return;
    }

    item.status = value;
}

function submit(): void {
    if (props.plan) {
        form.put(StudyPlanController.update.url(props.plan.id));

        return;
    }

    form.post(StudyPlanController.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="name">Plāna nosaukums</Label>
                <Input
                    id="name"
                    v-model="form.name"
                    placeholder="1. semestra mācību plāns"
                    required
                />
                <InputError :message="form.errors.name" />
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
        </div>

        <div class="space-y-2">
            <Label>Kursi plānā</Label>
            <div class="grid gap-2 md:grid-cols-2">
                <div
                    v-for="course in availableCourses"
                    :key="course.id"
                    class="rounded-lg border border-border/70 p-3 text-sm"
                >
                    <label class="flex items-center gap-2 font-medium">
                        <input
                            type="checkbox"
                            class="rounded border-input"
                            :checked="selectedCourse(course.id) !== undefined"
                            @change="
                                toggleCourse(
                                    course.id,
                                    ($event.target as HTMLInputElement).checked,
                                )
                            "
                        />
                        {{ course.code }} — {{ course.name }}
                    </label>

                    <div
                        v-if="selectedCourse(course.id)"
                        class="mt-3 grid grid-cols-2 gap-2"
                    >
                        <div>
                            <span class="text-xs text-muted-foreground"
                                >Kredīti</span
                            >
                            <Input
                                :value="
                                    selectedCourse(course.id)?.planned_credits
                                "
                                type="number"
                                min="1"
                                max="60"
                                class="mt-1 h-8"
                                @input="
                                    updateCourse(
                                        course.id,
                                        'planned_credits',
                                        $event,
                                    )
                                "
                            />
                        </div>
                        <div>
                            <span class="text-xs text-muted-foreground"
                                >Statuss</span
                            >
                            <select
                                :value="selectedCourse(course.id)?.status"
                                class="mt-1 flex h-8 w-full rounded-md border border-input bg-background px-2 text-sm"
                                @change="
                                    updateCourse(course.id, 'status', $event)
                                "
                            >
                                <option value="planned">Plānots</option>
                                <option value="in_progress">Processā</option>
                                <option value="completed">Pabeigts</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <InputError :message="form.errors.courses" />
        </div>

        <Button type="submit" :disabled="form.processing">
            {{ plan ? 'Saglabāt plānu' : 'Izveidot plānu' }}
        </Button>
    </form>
</template>
