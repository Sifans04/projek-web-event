
<script setup lang="ts">
import { computed } from 'vue';

interface User {
    id?: number;
    name?: string | null;
    email?: string | null;
    avatar?: string | null;
}

const props = defineProps<{
    user: User | null;
}>();

const userName = computed(() => {
    return props.user?.name?.trim() || 'Administrator';
});

const userEmail = computed(() => {
    return props.user?.email?.trim() || 'Admin EventHub';
});

const userInitial = computed(() => {
    return userName.value.charAt(0).toUpperCase() || 'A';
});
</script>

<template>
    <div class="flex min-w-0 items-center gap-3">
        <div
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold text-white"
        >
            {{ userInitial }}
        </div>

        <div class="grid min-w-0 flex-1 text-left text-sm leading-tight">
            <span class="truncate font-semibold">
                {{ userName }}
            </span>

            <span class="truncate text-xs text-muted-foreground">
                {{ userEmail }}
            </span>
        </div>
    </div>
</template>
