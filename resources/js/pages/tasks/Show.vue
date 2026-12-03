
<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

interface Task {
    id: number;
    title: string;
    description: string | null;
}

const props = defineProps<{
    task: Task;
}>();

// Callback layout props:
// Inertia passes the current page's props to this callback.
defineOptions({
    layout: (pageProps: { task: Task }) => ({
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Tasks', href: '/tasks' },
            { title: pageProps.task.title, href: '#' },
        ],
    }),
});
</script>

<template>
    <Head :title="props.task.title" />

    <main class="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 sm:py-12">
        <div class="mx-auto w-full max-w-5xl">
            <h1 class="text-3xl font-bold tracking-tight">
                {{ props.task.title }}
            </h1>

            <p class="mt-4 text-muted-foreground">
                {{ props.task.description || 'No description provided.' }}
            </p>
        </div>
    </main>
</template>
