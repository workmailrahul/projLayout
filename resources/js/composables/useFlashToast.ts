import type { PageProps as InertiaPageProps } from '@inertiajs/core';
import { usePage } from '@inertiajs/vue3';
import type { ToastServiceMethods } from 'primevue/toastservice';
import { watch } from 'vue';

type FlashMessages = {
    success?: string;
    error?: string;
    [key: string]: string | undefined;
};

type ExtendedPageProps = InertiaPageProps & {
    flash?: FlashMessages;
};

export default function useFlashToast(toast: ToastServiceMethods) {
    const page = usePage<ExtendedPageProps>();
    alert(page.props.flash);

    watch(
        () => page.props.flash,
        (flash) => {
            if (flash?.success) {
                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: flash.success,
                    life: 3000,
                });
            }
            if (flash?.error) {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: flash.error,
                    life: 4000,
                });
            }
        },
        { immediate: true, deep: true },
    );
}
