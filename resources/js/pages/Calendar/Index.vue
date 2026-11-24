<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import CalendarController from '@/actions/App/Http/Controllers/CalendarController';
import { destroy as destroyEvent } from '@/routes/calendar/events';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDateTime } from '@/lib/format';
import type {
    CalendarEvent,
    CalendarSource,
    CalendarSourceType,
    Paginated,
} from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Kalendārs', href: CalendarController.index.url() },
        ],
    },
});

const props = defineProps<{
    events: Paginated<CalendarEvent>;
    sources: CalendarSource[];
    filters: { source?: string; search?: string };
}>();

const fileInput = ref<HTMLInputElement | null>(null);

const filters = reactive({
    source: props.filters.source ?? '',
    search: props.filters.search ?? '',
});

const importForm = useForm({
    calendar_file: null as File | null,
    source_type: 'ics' as CalendarSourceType,
    name: '',
});

function applyFilters(): void {
    router.get(
        CalendarController.index.url(),
        { ...filters },
        { preserveState: true },
    );
}

function resetFilters(): void {
    Object.assign(filters, { source: '', search: '' });
    router.get(CalendarController.index.url(), {}, { preserveState: true });
}

function importCalendar(): void {
    importForm.post(CalendarController.importMethod.url(), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            importForm.reset();
            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },
    });
}

function removeEvent(event: CalendarEvent): void {
    if (window.confirm(`Vai dzēst notikumu "${event.title}"?`)) {
        router.delete(destroyEvent.url(event.id));
    }
}
</script>

<template>
    <Head title="Kalendārs" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="RTU kalendārs"
            description="Importē .ics failu no iPhone vai Google kalendāra un apkopo lekcijas, eksāmenus un citus notikumus."
        />

        <section class="grid gap-4 lg:grid-cols-3">
            <form
                class="space-y-4 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5 lg:col-span-1"
                @submit.prevent="importCalendar"
            >
                <h2 class="text-base font-semibold">Importēt kalendāru</h2>

                <div class="grid gap-2">
                    <label for="calendar_file" class="text-sm font-medium"
                        >ICS fails</label
                    >
                    <Input
                        id="calendar_file"
                        ref="fileInput"
                        type="file"
                        accept=".ics,text/calendar"
                        required
                        @change="
                            importForm.calendar_file =
                                ($event.target as HTMLInputElement)
                                    .files?.[0] ?? null
                        "
                    />
                    <p
                        v-if="importForm.errors.calendar_file"
                        class="text-xs text-destructive"
                    >
                        {{ importForm.errors.calendar_file }}
                    </p>
                </div>

                <div class="grid gap-2">
                    <label for="source_type" class="text-sm font-medium"
                        >Avots</label
                    >
                    <select
                        id="source_type"
                        v-model="importForm.source_type"
                        class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                    >
                        <option value="ics">ICS fails</option>
                        <option value="apple">iPhone kalendārs</option>
                        <option value="google">Google kalendārs</option>
                    </select>
                </div>

                <div class="grid gap-2">
                    <label for="source_name" class="text-sm font-medium"
                        >Nosaukums</label
                    >
                    <Input
                        id="source_name"
                        v-model="importForm.name"
                        placeholder="RTU 2026/27"
                    />
                </div>

                <Button type="submit" :disabled="importForm.processing"
                    >Importēt</Button
                >
            </form>

            <form
                class="flex flex-col gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5 lg:col-span-2"
                @submit.prevent="applyFilters"
            >
                <div class="grid gap-3 sm:grid-cols-2">
                    <Input
                        v-model="filters.search"
                        placeholder="Meklēt notikumu"
                        aria-label="Meklēt"
                    />
                    <select
                        v-model="filters.source"
                        class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                        aria-label="Kalendāra avots"
                    >
                        <option value="">Visi avoti</option>
                        <option
                            v-for="source in props.sources"
                            :key="source.id"
                            :value="source.id"
                        >
                            {{ source.name }}
                        </option>
                    </select>
                </div>
                <div class="flex gap-2 sm:justify-end">
                    <Button type="submit">Lietot filtrus</Button>
                    <Button
                        type="button"
                        variant="outline"
                        @click="resetFilters"
                        >Notīrīt</Button
                    >
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-border/70 bg-card shadow-xs">
            <EmptyState
                v-if="props.events.data.length === 0"
                title="Nav kalendāra notikumu"
                description="Importē RTU kalendāra .ics failu, lai šeit redzētu nodarbības."
            />

            <div v-else class="divide-y divide-border/70">
                <div
                    v-for="event in props.events.data"
                    :key="event.id"
                    class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium">
                            {{ event.title }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ formatDateTime(event.starts_at) }} —
                            {{ formatDateTime(event.ends_at) }}
                        </p>
                        <p
                            v-if="event.location"
                            class="text-xs text-muted-foreground"
                        >
                            {{ event.location }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{ event.calendar_source?.name ?? 'Bez avota' }}
                        </p>
                    </div>
                    <div class="flex justify-end gap-1">
                        <Button
                            variant="ghost"
                            size="sm"
                            @click="removeEvent(event)"
                            >Dzēst</Button
                        >
                    </div>
                </div>
            </div>
        </section>

        <div v-if="props.events.last_page > 1" class="flex flex-wrap gap-2">
            <Link
                v-for="link in props.events.links"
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
