<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Appearance settings',
                href: '/settings/appearance',
            },
        ],
    },
});
</script>

<template>
    <Head title="Appearance settings" />

    <h1 class="sr-only">Appearance settings</h1>

    <div class="space-y-6">
        <Heading
            variant="small"
            title="Appearance"
            description="Update your account's appearance settings"
        />

        <p class="text-sm text-muted-foreground">
            Les paramètres d'apparence seront bientôt disponibles.
        </p>
    </div>
</template>