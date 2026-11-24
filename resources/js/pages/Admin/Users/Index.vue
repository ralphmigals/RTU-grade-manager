<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import UserController from '@/actions/App/Http/Controllers/Admin/UserController';
import { dashboard as adminDashboard } from '@/routes/admin';
import { dashboard } from '@/routes';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { Paginated, User } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Administrācija', href: adminDashboard() },
            { title: 'Lietotāji', href: UserController.index.url() },
        ],
    },
});

type AdminUser = User & {
    role?: { name: string; label: string } | null;
    courses_count?: number;
    assessments_count?: number;
    tasks_count?: number;
};

const props = defineProps<{
    users: Paginated<AdminUser>;
    filters: { search?: string };
}>();

const filters = reactive({ search: props.filters.search ?? '' });

function applyFilters(): void {
    router.get(
        UserController.index.url(),
        { ...filters },
        { preserveState: true },
    );
}

function resetFilters(): void {
    filters.search = '';
    router.get(UserController.index.url(), {}, { preserveState: true });
}
</script>

<template>
    <Head title="Lietotāji" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Lietotāji"
            description="Visi reģistrētie RTU studenti un administratori."
        />

        <form
            class="flex flex-col gap-3 rounded-xl border border-border/70 bg-card p-4 shadow-xs sm:flex-row"
            @submit.prevent="applyFilters"
        >
            <Input
                v-model="filters.search"
                placeholder="Meklēt vārdu vai e-pastu"
                aria-label="Meklēt"
            />
            <div class="flex gap-2">
                <Button type="submit">Meklēt</Button>
                <Button type="button" variant="outline" @click="resetFilters"
                    >Notīrīt</Button
                >
            </div>
        </form>

        <div class="rounded-xl border border-border/70 bg-card shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Vārds</th>
                            <th class="px-4 py-3">E-pasts</th>
                            <th class="px-4 py-3">Loma</th>
                            <th class="px-4 py-3">Kursi</th>
                            <th class="px-4 py-3">Vērtējumi</th>
                            <th class="px-4 py-3">Uzdevumi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr
                            v-for="user in props.users.data"
                            :key="user.id"
                            class="hover:bg-muted/40"
                        >
                            <td class="px-4 py-3 font-medium">
                                {{ user.name }}
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ user.email }}
                            </td>
                            <td class="px-4 py-3">
                                {{ user.role?.label ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                {{ user.courses_count ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                {{ user.assessments_count ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                {{ user.tasks_count ?? 0 }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="props.users.last_page > 1" class="flex flex-wrap gap-2">
            <Link
                v-for="link in props.users.links"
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
