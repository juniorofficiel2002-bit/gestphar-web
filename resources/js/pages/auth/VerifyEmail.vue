<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { logout } from '@/routes';
// import { send } from '@/routes/verification';

// Stub temporaire (Wayfinder ne génère pas cette route)
const send = {
    form: () => ({ action: '/email/verification-notification', method: 'post' }),
};

defineProps<{
    status?: string;
}>();
</script>

<template>
    <AuthLayout
        title="Vérifiez votre adresse e-mail"
        description="Veuillez cliquer sur le lien que nous venons de vous envoyer par e-mail pour activer votre compte GESTPHAR."
    >
        <Head title="Vérification d'e-mail" />

        <div
            v-if="status === 'verification-link-sent'"
            class="mb-4 text-center text-sm font-medium text-emerald-600"
        >
            Un nouveau lien de vérification a été envoyé à l'adresse e-mail fournie lors de votre inscription.
        </div>

        <Form
            v-bind="send.form()"
            class="space-y-6 text-center"
            v-slot="{ processing }"
        >
            <Button :disabled="processing" variant="secondary">
                <Spinner v-if="processing" />
                Renvoyer l'e-mail de vérification
            </Button>

            <TextLink
                :href="logout()"
                as="button"
                class="mx-auto block text-sm"
            >
                Se déconnecter
            </TextLink>
        </Form>
    </AuthLayout>
</template>