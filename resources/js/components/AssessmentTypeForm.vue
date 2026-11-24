<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AssessmentTypeController from '@/actions/App/Http/Controllers/Admin/AssessmentTypeController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { AssessmentType } from '@/types';

const props = defineProps<{ type?: AssessmentType | null }>();

const form = useForm({
    name: props.type?.name ?? '',
    slug: props.type?.slug ?? '',
    grading_mode: props.type?.grading_mode ?? 'points',
    sort_order: props.type?.sort_order ?? 0,
});

function submit(): void {
    if (props.type) {
        form.put(AssessmentTypeController.update.url(props.type.id));

        return;
    }

    form.post(AssessmentTypeController.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="name">Nosaukums</Label>
            <Input
                id="name"
                v-model="form.name"
                placeholder="Laboratorijas darbs"
                required
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="grid gap-2">
            <Label for="slug">Slug</Label>
            <Input
                id="slug"
                v-model="form.slug"
                placeholder="lab-work"
                required
            />
            <InputError :message="form.errors.slug" />
        </div>

        <div class="grid gap-2">
            <Label for="grading_mode">Vērtēšanas režīms</Label>
            <select
                id="grading_mode"
                v-model="form.grading_mode"
                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
            >
                <option value="points">Punkti</option>
                <option value="pass_fail">
                    Ieskaite (izpildīts / neizpildīts)
                </option>
            </select>
            <InputError :message="form.errors.grading_mode" />
        </div>

        <div class="grid gap-2">
            <Label for="sort_order">Kārtošanas kārtība</Label>
            <Input
                id="sort_order"
                v-model.number="form.sort_order"
                type="number"
                min="0"
                max="999"
            />
            <InputError :message="form.errors.sort_order" />
        </div>

        <Button type="submit" :disabled="form.processing">
            {{ type ? 'Saglabāt' : 'Pievienot veidu' }}
        </Button>
    </form>
</template>
