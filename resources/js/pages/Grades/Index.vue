<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AssessmentController from '@/actions/App/Http/Controllers/AssessmentController';
import { create } from '@/routes/assessments';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatDateTime, formatScore } from '@/lib/format';
import type { Assessment, AssessmentType, Course, Paginated } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Atzīmes', href: AssessmentController.index.url() },
        ],
    },
});

const props = defineProps<{
    assessments: Paginated<Assessment>;
    courses: Course[];
    types: AssessmentType[];
    filters: {
        course?: string;
        type?: string;
        status?: string;
        search?: string;
    };
}>();

const filters = reactive({
    course: props.filters.course ?? '',
    type: props.filters.type ?? '',
    status: props.filters.status ?? '',
    search: props.filters.search ?? '',
});

function applyFilters(): void {
    router.get(
        AssessmentController.index.url(),
        { ...filters },
        { preserveState: true },
    );
}

function resetFilters(): void {
    Object.assign(filters, { course: '', type: '', status: '', search: '' });
    router.get(AssessmentController.index.url(), {}, { preserveState: true });
}

function removeAssessment(assessment: Assessment): void {
    if (window.confirm(`Vai dzēst atzīmi "${assessment.title}"?`)) {
        router.delete(AssessmentController.destroy.url(assessment.id));
    }
}

function resultLabel(assessment: Assessment): string {
    if (assessment.passed !== null && assessment.passed !== undefined) {
        return assessment.passed ? 'Izpildīts' : 'Neizpildīts';
    }

    if (assessment.score === null || assessment.max_score === null) {
        return 'Vēl nav vērtēts';
    }

    return `${formatScore(assessment.score)} / ${formatScore(assessment.max_score)} (${formatScore(assessment.percentage)} %)`;
}
</script>

<template>
    <Head title="Atzīmes" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Atzīmes un ieskaites"
            description="Pievieno, filtrē un pārskata visus mācību rezultātus."
        >
            <template #actions>
                <Button as-child>
                    <Link :href="create()">Pievienot atzīmi</Link>
                </Button>
            </template>
        </PageHeading>

        <form
            class="grid gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:grid-cols-2 lg:grid-cols-5"
            @submit.prevent="applyFilters"
        >
            <Input
                v-model="filters.search"
                placeholder="Meklēt pēc nosaukuma"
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
                v-model="filters.type"
                class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                aria-label="Veids"
            >
                <option value="">Visi veidi</option>
                <option
                    v-for="type in props.types"
                    :key="type.id"
                    :value="type.id"
                >
                    {{ type.name }}
                </option>
            </select>

            <select
                v-model="filters.status"
                class="h-9 rounded-md border border-input bg-background px-3 text-sm"
                aria-label="Statuss"
            >
                <option value="">Jebkurš statuss</option>
                <option value="pending">Vēl nav vērtēts</option>
                <option value="completed">Vērtēts</option>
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
                v-if="props.assessments.data.length === 0"
                title="Nav atrasts neviens vērtējums"
                description="Maini filtrus vai pievieno jaunu atzīmi."
            />

            <div v-else class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Nosaukums</th>
                            <th class="px-4 py-3">Kurss</th>
                            <th class="px-4 py-3">Veids</th>
                            <th class="px-4 py-3">Termiņš</th>
                            <th class="px-4 py-3">Rezultāts</th>
                            <th class="px-4 py-3 text-right">Darbības</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr
                            v-for="assessment in props.assessments.data"
                            :key="assessment.id"
                            class="hover:bg-muted/40"
                        >
                            <td class="px-4 py-3 font-medium">
                                {{ assessment.title }}
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ assessment.course?.code }}
                            </td>
                            <td class="px-4 py-3">
                                {{ assessment.assessment_type?.name }}
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ formatDateTime(assessment.due_at) }}
                            </td>
                            <td class="px-4 py-3">
                                {{ resultLabel(assessment) }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button as-child variant="ghost" size="sm">
                                        <Link
                                            :href="
                                                AssessmentController.edit.url(
                                                    assessment.id,
                                                )
                                            "
                                            >Labot</Link
                                        >
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        @click="removeAssessment(assessment)"
                                        >Dzēst</Button
                                    >
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div
            v-if="props.assessments.last_page > 1"
            class="flex flex-wrap gap-2"
        >
            <Link
                v-for="link in props.assessments.links"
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
