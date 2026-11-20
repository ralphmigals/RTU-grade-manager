<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    BookOpen,
    CalendarDays,
    ClipboardList,
    FolderGit2,
    GraduationCap,
    LayoutGrid,
    ListTodo,
    Map,
    ShieldCheck,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard as adminDashboard } from '@/routes/admin';
import { index as adminUsers } from '@/routes/admin/users';
import { index as assessments } from '@/routes/assessments';
import { index as calendar } from '@/routes/calendar';
import { index as courses } from '@/routes/courses';
import { dashboard } from '@/routes';
import { index as statistics } from '@/routes/statistics';
import { index as studyPlans } from '@/routes/study-plans';
import { index as tasks } from '@/routes/tasks';
import type { NavItem } from '@/types';

const page = usePage();

const mainNavItems = computed<NavItem[]>(() => [
    {
        title: 'Pārskats',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Atzīmes',
        href: assessments(),
        icon: GraduationCap,
    },
    {
        title: 'Kursi',
        href: courses(),
        icon: BookOpen,
    },
    {
        title: 'Mājasdarbi',
        href: tasks(),
        icon: ListTodo,
    },
    {
        title: 'Mācību plāns',
        href: studyPlans(),
        icon: Map,
    },
    {
        title: 'Kalendārs',
        href: calendar(),
        icon: CalendarDays,
    },
    {
        title: 'Statistika',
        href: statistics(),
        icon: BarChart3,
    },
    ...(page.props.auth.role === 'admin'
        ? [
              {
                  title: 'Administrācija',
                  href: adminDashboard(),
                  icon: ShieldCheck,
              },
              {
                  title: 'Lietotāji',
                  href: adminUsers(),
                  icon: ClipboardList,
              },
          ]
        : []),
]);

const footerNavItems: NavItem[] = [
    {
        title: 'RTU',
        href: 'https://www.rtu.lv',
        icon: FolderGit2,
    },
    {
        title: 'Dokumentācija',
        href: 'https://laravel.com/docs',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
