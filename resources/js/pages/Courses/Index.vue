<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import CourseController from '@/actions/App/Http/Controllers/CourseController';
import { create } from '@/routes/courses';
import { dashboard } from '@/routes';
import EmptyState from '@/components/EmptyState.vue';
import FlashMessage from '@/components/FlashMessage.vue';
import PageHeading from '@/components/PageHeading.vue';
import { Button } from '@/components/ui/button';
import type { Course } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Pārskats', href: dashboard() },
            { title: 'Kursi', href: CourseController.index.url() },
        ],
    },
});

const props = defineProps<{ courses: Course[] }>();

function removeCourse(course: Course): void {
    if (window.confirm(`Vai tiešām dzēst kursu ${course.code}?`)) {
        router.delete(CourseController.destroy.url(course.id));
    }
}
</script>

<template>
    <Head title="Kursi" />

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-6 p-4 sm:p-6 lg:p-8">
        <FlashMessage />

        <PageHeading
            title="Kursi"
            description="Pārvaldi RTU kursus, kredītpunktus un saistītās atzīmes."
        >
            <template #actions>
                <Button as-child>
                    <Link :href="create()">Pievienot kursu</Link>
                </Button>
            </template>
        </PageHeading>

        <div class="rounded-xl border border-border/70 bg-card shadow-xs">
            <EmptyState
                v-if="props.courses.length === 0"
                title="Vēl nav kursu"
                description="Pievieno pirmo kursu, lai sāktu sekot atzīmēm."
            />

            <div v-else class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-sm">
                    <thead
                        class="border-b border-border/70 text-left text-xs tracking-wide text-muted-foreground uppercase"
                    >
                        <tr>
                            <th class="px-4 py-3">Kods</th>
                            <th class="px-4 py-3">Nosaukums</th>
                            <th class="px-4 py-3">Semestris</th>
                            <th class="px-4 py-3">Kredīti</th>
                            <th class="px-4 py-3">Atzīmes</th>
                            <th class="px-4 py-3 text-right">Darbības</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr
                            v-for="course in props.courses"
                            :key="course.id"
                            class="hover:bg-muted/40"
                        >
                            <td class="px-4 py-3 font-medium">
                                <span class="inline-flex items-center gap-2">
                                    <span
                                        class="size-3 rounded-full"
                                        :style="{
                                            backgroundColor: course.color,
                                        }"
                                    />
                                    {{ course.code }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ course.name }}</td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ course.semester?.name ?? '—' }}
                            </td>
                            <td class="px-4 py-3">{{ course.credits }}</td>
                            <td class="px-4 py-3">
                                {{ course.assessments_count ?? 0 }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button as-child variant="ghost" size="sm">
                                        <Link
                                            :href="
                                                CourseController.show.url(
                                                    course.id,
                                                )
                                            "
                                            >Skatīt</Link
                                        >
                                    </Button>
                                    <Button as-child variant="ghost" size="sm">
                                        <Link
                                            :href="
                                                CourseController.edit.url(
                                                    course.id,
                                                )
                                            "
                                            >Labot</Link
                                        >
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        @click="removeCourse(course)"
                                    >
                                        Dzēst
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
