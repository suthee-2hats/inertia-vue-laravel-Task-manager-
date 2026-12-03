
<script setup lang="ts">
import { ref } from 'vue'
import { router,Link } from '@inertiajs/vue3'
import TaskForm from '@/components/tasks/TaskForm.vue'

import {
    AlertDialog,
    AlertDialogTrigger,
    AlertDialogContent,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogCancel,
    AlertDialogAction,
} from '@/components/ui/alert-dialog'

interface Task {
    id: number
    title: string
    description: string | null
    status: 'todo' | 'in_progress' | 'on_hold' | 'completed'
    priority: 'low' | 'medium' | 'high'
    start_date: string | null
    due_date: string | null
    completed_at: string | null
    created_at: string
    updated_at: string
}

const props = defineProps<{
    task: Task
}>()

const isEditing = ref(false)
const isDeleteDialogOpen = ref(false)

const statusLabels: Record<Task['status'], string> = {
    todo: 'To Do',
    in_progress: 'In Progress',
    on_hold: 'On Hold',
    completed: 'Completed',
}

const priorityLabels: Record<Task['priority'], string> = {
    low: 'Low',
    medium: 'Medium',
    high: 'High',
}

const statusClasses: Record<Task['status'], string> = {
    todo: 'bg-secondary text-secondary-foreground',
    in_progress: 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
    on_hold: 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
    completed: 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
}

const priorityClasses: Record<Task['priority'], string> = {
    low: 'text-muted-foreground',
    medium: 'text-amber-700 dark:text-amber-300',
    high: 'text-destructive',
}

function toggleTask() {
    router.optimistic((page) => {
        // Tell TypeScript the structure of the page props.
        const pageProps = page as { tasks: Task[] }

        return {
            tasks: pageProps.tasks.map((task: Task) => {
                if (task.id !== props.task.id) {
                    return task
                }

                const isCompleting = task.status !== 'completed'

                const nextStatus: Task['status'] = isCompleting
                    ? 'completed'
                    : 'todo'

                return {
                    ...task,
                    status: nextStatus,
                    completed_at: isCompleting
                        ? new Date().toISOString()
                        : null,
                }
            }),
        }
    }).patch(`/tasks/${props.task.id}/toggle`)
}

function deleteTask() {
    router.delete(`/tasks/${props.task.id}`)
}
</script>

<template>
    <li class="rounded-lg border border-border p-4">

        <!-- Editing Mode -->
        <TaskForm
            v-if="isEditing"
            :task="task"
            @cancel="isEditing = false"
        />

        <!-- Normal Display Mode -->
        <div v-else class="flex flex-col gap-4">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">

                <div class="min-w-0">
                    <h3 class="break-words text-sm font-semibold">
                        <Link
                            :href="`/tasks/${task.id}`"
                            class="hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            :class="{ 'text-muted-foreground line-through': task.status === 'completed' }"
                        >
                            {{ task.title }}
                        </Link>
                    </h3>

                    <p
                        v-if="task.description"
                        class="mt-2 break-words text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ task.description }}
                    </p>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    <span
                        class="rounded-full px-3 py-1.5 text-xs font-semibold"
                        :class="statusClasses[task.status]"
                    >
                        {{ statusLabels[task.status] }}
                    </span>

                    <span
                        class="rounded-full border border-border px-3 py-1.5 text-xs font-medium"
                        :class="priorityClasses[task.priority]"
                    >
                        {{ priorityLabels[task.priority] }} priority
                    </span>
                </div>
            </div>

            <!-- Task dates -->
            <div class="flex flex-wrap gap-x-5 gap-y-2 text-xs text-muted-foreground">
                <span v-if="task.start_date">
                    Start:
                    <time :datetime="task.start_date">
                        {{ task.start_date }}
                    </time>
                </span>

                <span v-if="task.due_date">
                    Due:
                    <time :datetime="task.due_date">
                        {{ task.due_date }}
                    </time>
                </span>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap items-center gap-2 border-t border-border pt-3">

                <button
                    type="button"
                    class="rounded-lg border border-border px-4 py-2 text-sm font-medium hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    @click="toggleTask"
                >
                    {{ task.status === 'completed' ? 'Mark To Do' : 'Complete' }}
                </button>

                <button
                    type="button"
                    :aria-label="`Edit task: ${task.title}`"
                    class="rounded-lg border border-border px-4 py-2 text-sm font-medium hover:bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    @click="isEditing = true"
                >
                    Edit
                </button>

                <AlertDialog v-model:open="isDeleteDialogOpen">
                    <AlertDialogTrigger as-child>
                        <button
                            type="button"
                            :aria-label="`Delete task: ${task.title}`"
                            class="rounded-lg border border-destructive px-4 py-2 text-sm font-medium text-destructive hover:bg-destructive/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Delete
                        </button>
                    </AlertDialogTrigger>

                    <AlertDialogContent>
                        <AlertDialogHeader>
                            <AlertDialogTitle>
                                Delete this task?
                            </AlertDialogTitle>

                            <AlertDialogDescription>
                                Are you sure you want to delete "{{ task.title }}"?
                                This action cannot be undone.
                            </AlertDialogDescription>
                        </AlertDialogHeader>

                        <AlertDialogFooter>
                            <AlertDialogCancel>
                                Cancel
                            </AlertDialogCancel>

                            <AlertDialogAction
                                class="bg-destructive text-destructive-foreground hover:bg-destructive/90 text-white"
                                @click="deleteTask"
                            >
                                Delete
                            </AlertDialogAction>
                        </AlertDialogFooter>
                    </AlertDialogContent>
                </AlertDialog>

            </div>
        </div>
    </li>
</template>
