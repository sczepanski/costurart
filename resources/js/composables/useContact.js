import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useContact() {
    const contact = computed(() => usePage().props.contact ?? {});

    const whatsappUrl = (message = null) => {
        const base = contact.value.whatsapp;
        if (!base) return null;
        return message ? `${base}?text=${encodeURIComponent(message)}` : base;
    };

    return { contact, whatsappUrl };
}
