<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Users, UserCheck, Shield, TrendingUp } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const props = withDefaults(defineProps<{
    usersCount: number;
    activeUsers: number;
    rolesCount: number;
}>(), {
    usersCount: 0,
    activeUsers: 0,
    rolesCount: 0,
});

// Calculate percentage of active users
const activeUsersPercentage = props.usersCount > 0
    ? Math.round((props.activeUsers / props.usersCount) * 100)
    : 0;

const stats = [
    {
        title: 'Total Users',
        value: props.usersCount,
        icon: Users,
        description: 'Registered users',
        color: 'from-blue-500 to-cyan-500',
        bgColor: 'bg-blue-500/10',
        iconColor: 'text-blue-600 dark:text-blue-400',
    },
    {
        title: 'Active Users',
        value: props.activeUsers,
        icon: UserCheck,
        description: `${activeUsersPercentage}% verified`,
        color: 'from-green-500 to-emerald-500',
        bgColor: 'bg-green-500/10',
        iconColor: 'text-green-600 dark:text-green-400',
    },
    {
        title: 'Total Roles',
        value: props.rolesCount,
        icon: Shield,
        description: 'Permission groups',
        color: 'from-purple-500 to-pink-500',
        bgColor: 'bg-purple-500/10',
        iconColor: 'text-purple-600 dark:text-purple-400',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
            <!-- Welcome Section -->
            <div class="space-y-1">
                <h2 class="text-2xl font-bold tracking-tight">
                    Welcome back! 👋
                </h2>
                <p class="text-muted-foreground">
                    Here's what's happening with your application today.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="stat in stats"
                    :key="stat.title"
                    class="group relative overflow-hidden rounded-xl border border-sidebar-border/70 bg-card p-6 transition-all duration-300 hover:shadow-lg hover:shadow-primary/5 dark:border-sidebar-border dark:hover:border-primary/30"
                >
                    <!-- Background gradient -->
                    <div
                        class="absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-5"
                        :class="`bg-gradient-to-br ${stat.color}`"
                    />

                    <!-- Content -->
                    <div class="relative space-y-3">
                        <!-- Icon and Title Row -->
                        <div class="flex items-start justify-between">
                            <div
                                :class="stat.bgColor"
                                class="rounded-lg p-2.5"
                            >
                                <component
                                    :is="stat.icon"
                                    :class="stat.iconColor"
                                    class="h-5 w-5"
                                />
                            </div>
                            <TrendingUp class="h-4 w-4 text-muted-foreground opacity-0 transition-opacity group-hover:opacity-100" />
                        </div>

                        <!-- Stats -->
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-muted-foreground">
                                {{ stat.title }}
                            </p>
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-3xl font-bold tracking-tight">
                                    {{ stat.value.toLocaleString() }}
                                </h3>
                            </div>
                            <p class="text-xs text-muted-foreground">
                                {{ stat.description }}
                            </p>
                        </div>
                    </div>

                    <!-- Hover indicator -->
                    <div
                        class="absolute bottom-0 left-0 h-1 w-full scale-x-0 transition-transform duration-300 group-hover:scale-x-100"
                        :class="`bg-gradient-to-r ${stat.color}`"
                    />
                </div>
            </div>

            <!-- Additional Content Area -->
            <div class="grid gap-4 md:grid-cols-2">
                <!-- Quick Stats Card -->
                <div class="rounded-xl border border-sidebar-border/70 bg-card p-6 dark:border-sidebar-border">
                    <h3 class="mb-4 font-semibold">User Engagement</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-muted-foreground">Verification Rate</span>
                            <span class="font-medium">{{ activeUsersPercentage }}%</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-muted">
                            <div
                                class="h-full bg-gradient-to-r from-green-500 to-emerald-500 transition-all duration-500"
                                :style="{ width: `${activeUsersPercentage}%` }"
                            />
                        </div>
                        <p class="text-xs text-muted-foreground">
                            {{ activeUsers }} of {{ usersCount }} users have verified their email
                        </p>
                    </div>
                </div>

                <!-- System Overview Card -->
                <div class="rounded-xl border border-sidebar-border/70 bg-card p-6 dark:border-sidebar-border">
                    <h3 class="mb-4 font-semibold">System Overview</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between rounded-lg bg-muted/50 p-3">
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-2 rounded-full bg-green-500" />
                                <span class="text-sm">All Systems</span>
                            </div>
                            <span class="text-xs font-medium text-green-600 dark:text-green-400">Operational</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div class="text-muted-foreground">Total Roles</div>
                            <div class="text-right font-medium">{{ rolesCount }}</div>
                            <div class="text-muted-foreground">Active Users</div>
                            <div class="text-right font-medium">{{ activeUsers }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
