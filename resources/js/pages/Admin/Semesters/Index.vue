<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import SemesterController from '@/actions/App/Http/Controllers/Admin/SemesterController';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard } from '@/routes';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { formatDate } from '@/lib/format';
import type { Semester } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Administrācija', href: adminDashboard() },
            { title: 'Semestri', href: SemesterController.index.url() },
        ],
    },
});

const props = defineProps<{
    semesters: Array<Semester & { courses_count?: number }>;
}>();

function removeSemester(semester: Semester): void {
    if (window.confirm(`Vai dzēst semestri "${semester.name}"?`)) {
        router.delete(SemesterController.destroy.url(semester.id));
    }
}
</script>

<template>
    <Head title="Semestri" />

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Semestri"
            description="Pārvaldi mācību semestrus un to datumus."
        >
            <template #actions>
                <Button as-child>
                    <Link :href="SemesterController.create.url()"
                        >Jauns semestris</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <div class="rounded-xl border border-border/70 bg-card shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Nosaukums</th>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Līdz</th>
                            <th class="px-4 py-3">Statuss</th>
                            <th class="px-4 py-3 text-right">Darbības</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr
                            v-for="semester in props.semesters"
                            :key="semester.id"
                            class="hover:bg-muted/40"
                        >
                            <td class="px-4 py-3 font-medium">
                                {{ semester.name }}
                            </td>
                            <td class="px-4 py-3">
                                {{ formatDate(semester.starts_on) }}
                            </td>
                            <td class="px-4 py-3">
                                {{ formatDate(semester.ends_on) }}
                            </td>
                            <td class="px-4 py-3">
                                <Badge
                                    :variant="
                                        semester.is_active
                                            ? 'default'
                                            : 'secondary'
                                    "
                                >
                                    {{
                                        semester.is_active
                                            ? 'Aktīvs'
                                            : 'Neaktīvs'
                                    }}
                                </Badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button as-child variant="ghost" size="sm">
                                        <Link
                                            :href="
                                                SemesterController.edit.url(
                                                    semester.id,
                                                )
                                            "
                                            >Labot</Link
                                        >
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        @click="removeSemester(semester)"
                                        >Dzēst</Button
                                    >
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
