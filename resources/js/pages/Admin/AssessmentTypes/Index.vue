<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AssessmentTypeController from '@/actions/App/Http/Controllers/Admin/AssessmentTypeController';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard } from '@/routes';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { AssessmentType } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Administrācija', href: adminDashboard() },
            {
                title: 'Vērtējuma veidi',
                href: AssessmentTypeController.index.url(),
            },
        ],
    },
});

const props = defineProps<{ types: AssessmentType[] }>();

function removeType(type: AssessmentType): void {
    if (window.confirm(`Vai dzēst veidu "${type.name}"?`)) {
        router.delete(AssessmentTypeController.destroy.url(type.id));
    }
}
</script>

<template>
    <Head title="Vērtējuma veidi" />

    <div class="mx-auto flex w-full max-w-5xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Vērtējuma veidi"
            description="Pievieno jaunus vērtēšanas veidus un nosaka, vai tie dod punktus vai ieskaiti."
        >
            <template #actions>
                <Button as-child>
                    <Link :href="AssessmentTypeController.create.url()"
                        >Jauns veids</Link
                    >
                </Button>
            </template>
        </PageHeading>

        <div class="rounded-xl border border-border/70 bg-card shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Nosaukums</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3">Režīms</th>
                            <th class="px-4 py-3">Lietojumi</th>
                            <th class="px-4 py-3 text-right">Darbības</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr
                            v-for="type in props.types"
                            :key="type.id"
                            class="hover:bg-muted/40"
                        >
                            <td class="px-4 py-3 font-medium">
                                {{ type.name }}
                            </td>
                            <td
                                class="px-4 py-3 font-mono text-xs text-muted-foreground"
                            >
                                {{ type.slug }}
                            </td>
                            <td class="px-4 py-3">
                                <Badge
                                    :variant="
                                        type.grading_mode === 'pass_fail'
                                            ? 'secondary'
                                            : 'default'
                                    "
                                >
                                    {{
                                        type.grading_mode === 'pass_fail'
                                            ? 'Ieskaite'
                                            : 'Punkti'
                                    }}
                                </Badge>
                            </td>
                            <td class="px-4 py-3">
                                {{ type.assessments_count ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button as-child variant="ghost" size="sm">
                                        <Link
                                            :href="
                                                AssessmentTypeController.edit.url(
                                                    type.id,
                                                )
                                            "
                                            >Labot</Link
                                        >
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        @click="removeType(type)"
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
