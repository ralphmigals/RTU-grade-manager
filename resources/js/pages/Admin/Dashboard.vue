<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard as adminDashboard } from '@/routes/admin';
import { index as usersIndex } from '@/routes/admin/users';
import { index as assessmentTypesIndex } from '@/routes/admin/assessment-types';
import { index as semestersIndex } from '@/routes/admin/semesters';
import { dashboard } from '@/routes';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import StatCard from '@/components/StatCard.vue';
import { Button } from '@/components/ui/button';
import type { User } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Administrācija', href: adminDashboard() },
        ],
    },
});

type AdminUser = User & {
    role?: { name: string; label: string } | null;
    courses_count?: number;
    assessments_count?: number;
};

defineProps<{
    counts: {
        users: number;
        courses: number;
        assessments: number;
        events: number;
    };
    users: AdminUser[];
}>();
</script>

<template>
    <Head title="Administrācija" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Administrācija"
            description="Sistēmas pārskats un pamatdatu pārvaldība."
        >
            <template #actions>
                <Button as-child variant="outline">
                    <Link :href="assessmentTypesIndex()">Vērtējuma veidi</Link>
                </Button>
                <Button as-child variant="outline">
                    <Link :href="semestersIndex()">Semestri</Link>
                </Button>
                <Button as-child>
                    <Link :href="usersIndex()">Lietotāji</Link>
                </Button>
            </template>
        </PageHeading>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Lietotāji" :value="counts.users" />
            <StatCard label="Kursi" :value="counts.courses" />
            <StatCard label="Vērtējumi" :value="counts.assessments" />
            <StatCard label="Kalendāra notikumi" :value="counts.events" />
        </section>

        <section
            class="rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:p-5"
        >
            <h2 class="mb-4 text-base font-semibold">Pēdējie lietotāji</h2>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-3 py-2">Vārds</th>
                            <th class="px-3 py-2">E-pasts</th>
                            <th class="px-3 py-2">Loma</th>
                            <th class="px-3 py-2">Kursi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr v-for="user in users" :key="user.id">
                            <td class="px-3 py-2 font-medium">
                                {{ user.name }}
                            </td>
                            <td class="px-3 py-2 text-muted-foreground">
                                {{ user.email }}
                            </td>
                            <td class="px-3 py-2">
                                {{ user.role?.label ?? '—' }}
                            </td>
                            <td class="px-3 py-2">
                                {{ user.courses_count ?? 0 }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
