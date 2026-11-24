<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';
import { Button } from '@/components/ui/button';

const features = [
    {
        title: 'Atzīmes un ieskaites',
        description:
            'Punkti ar maksimumu vai izpildīts/neizpildīts — pēc vajadzības.',
    },
    {
        title: 'Mājasdarbi',
        description: 'Termiņi, prioritātes un statuss ar ātru atzīmēšanu.',
    },
    {
        title: 'Mācību plāns',
        description: 'Semestri, kursi un kredītpunkti strukturētā plānā.',
    },
    {
        title: 'Statistika',
        description:
            'Vidējā atzīme, sadalījums pa kursiem un vērtējumu veidiem.',
    },
    {
        title: 'Kalendāra imports',
        description: 'iPhone un Google .ics exports bez papildu pakalpojumiem.',
    },
    {
        title: 'Lomas un drošība',
        description:
            'Studenti un administratori ar atsevišķām piekļuves tiesībām.',
    },
];
</script>

<template>
    <Head title="RTU Grade Manager">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <div class="min-h-screen bg-background text-foreground">
        <header
            class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8"
        >
            <div class="flex items-center gap-2 font-semibold">
                <span
                    class="flex size-9 items-center justify-center rounded-lg bg-primary text-sm text-primary-foreground"
                >
                    RTU
                </span>
                <span class="hidden sm:inline">Grade Manager</span>
            </div>

            <nav class="flex items-center gap-2">
                <template v-if="$page.props.auth.user">
                    <Button as-child>
                        <Link :href="dashboard()">Atvērt pārskatu</Link>
                    </Button>
                </template>
                <template v-else>
                    <Link
                        :href="login()"
                        class="rounded-md px-3 py-2 text-sm font-medium hover:bg-muted"
                    >
                        Pieslēgties
                    </Link>
                    <Button as-child>
                        <Link :href="register()">Reģistrēties</Link>
                    </Button>
                </template>
            </nav>
        </header>

        <main
            class="mx-auto w-full max-w-6xl px-4 pt-10 pb-16 sm:px-6 lg:px-8 lg:pt-20"
        >
            <section class="grid items-center gap-10 lg:grid-cols-2">
                <div class="space-y-6">
                    <p
                        class="text-sm font-medium tracking-widest text-primary uppercase"
                    >
                        RTU studentiem
                    </p>
                    <h1
                        class="text-4xl font-semibold tracking-tight sm:text-5xl lg:text-6xl"
                    >
                        Atzīmes, ieskaites un mācību plāns vienuviet
                    </h1>
                    <p
                        class="max-w-xl text-base text-muted-foreground sm:text-lg"
                    >
                        Seko līdzi kursiem, kontroldarbiem, mājasdarbiem un
                        eksāmeniem. Importē RTU kalendāru no iPhone vai Google
                        un viss ir vienā vietā — lokāli, droši un viegli
                        paplašināms.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <Button v-if="$page.props.auth.user" as-child size="lg">
                            <Link :href="dashboard()">Atvērt pārskatu</Link>
                        </Button>
                        <Button v-else as-child size="lg">
                            <Link :href="register()">Sākt bez maksas</Link>
                        </Button>
                        <Button
                            v-if="!$page.props.auth.user"
                            as-child
                            variant="outline"
                            size="lg"
                        >
                            <Link :href="login()">Jau ir konts</Link>
                        </Button>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div
                        v-for="feature in features"
                        :key="feature.title"
                        class="rounded-xl border border-border/70 bg-card p-5 shadow-xs"
                    >
                        <h2 class="text-sm font-semibold">
                            {{ feature.title }}
                        </h2>
                        <p class="mt-2 text-sm text-muted-foreground">
                            {{ feature.description }}
                        </p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
