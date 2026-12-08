<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { dashboard } from '@/routes';

type Task = {
    id: number;
    title: string;
    description: string | null;
    status: 'todo' | 'in_progress' | 'on_hold' | 'completed';
    priority: 'low' | 'medium' | 'high';
    start_date: string | null;
    due_date: string | null;
    completed_at: string | null;
    created_at: string;
    updated_at: string;
};

const props = defineProps<{
    tasks: Task[];
    filters: {
        search: string | null;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const search = ref(props.filters.search ?? '');
let searchTimeout: ReturnType<typeof setTimeout> | null = null;

watch(search, (value) => {
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }
    searchTimeout = setTimeout(() => {
        router.get(
            dashboard().url,
            { search: value || undefined },
            {
                preserveState: true,
                replace: true,
            },
        );
    }, 300);
});
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
        </div>
        <div
            class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 p-6 md:min-h-min dark:border-sidebar-border"
        >
            <h2 class="text-xl font-semibold">
                Search Tasks
            </h2>

            <input
                v-model="search"
                type="search"
                placeholder="Search tasks by title..."
                class="mt-4 w-full rounded-lg border px-4 py-2"
            />

            <div class="mt-6">
                <p v-if="tasks.length === 0" class="text-sm text-muted-foreground">
                    No tasks found.
                </p>

                <ul v-else class="flex flex-col gap-3">
                    <li
                        v-for="task in tasks"
                        :key="task.id"
                        class="rounded-lg border border-border p-4"
                    >
                        <p class="font-medium">{{ task.title }}</p>
                        <p
                            v-if="task.description"
                            class="mt-1 text-sm text-muted-foreground"
                        >
                            {{ task.description }}
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
