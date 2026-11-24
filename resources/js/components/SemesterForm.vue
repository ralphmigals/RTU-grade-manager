<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import SemesterController from '@/actions/App/Http/Controllers/Admin/SemesterController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Semester } from '@/types';

const props = defineProps<{ semester?: Semester | null }>();

const form = useForm({
    name: props.semester?.name ?? '',
    starts_on: props.semester?.starts_on ?? '',
    ends_on: props.semester?.ends_on ?? '',
    is_active: props.semester?.is_active ?? false,
});

function submit(): void {
    if (props.semester) {
        form.put(SemesterController.update.url(props.semester.id));

        return;
    }

    form.post(SemesterController.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="name">Nosaukums</Label>
            <Input
                id="name"
                v-model="form.name"
                placeholder="2026/27 · 1. semestris"
                required
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="starts_on">Sākums</Label>
                <Input
                    id="starts_on"
                    v-model="form.starts_on"
                    type="date"
                    required
                />
                <InputError :message="form.errors.starts_on" />
            </div>
            <div class="grid gap-2">
                <Label for="ends_on">Beigas</Label>
                <Input
                    id="ends_on"
                    v-model="form.ends_on"
                    type="date"
                    required
                />
                <InputError :message="form.errors.ends_on" />
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm">
            <input
                v-model="form.is_active"
                type="checkbox"
                class="rounded border-input"
            />
            Aktīvais semestris
        </label>
        <InputError :message="form.errors.is_active" />

        <Button type="submit" :disabled="form.processing">
            {{ semester ? 'Saglabāt' : 'Pievienot semestri' }}
        </Button>
    </form>
</template>
