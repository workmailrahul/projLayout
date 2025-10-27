import { AppPageProps } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

interface User {
    id: number;
    name: string;
    email: string;
    roles: string[];
    permissions: string[];
}

interface AuthProps extends AppPageProps {
    name: string;
    sidebarOpen: boolean;
    quote: {
        message: string;
        author: string;
    };
    auth: {
        user: User;
    };
}

export function useAuth() {
    const page = usePage<AuthProps>();
    const user = computed(() => page.props.auth?.user);
    console.log(user.value);

    const permissions = computed(() => user.value?.permissions || []);

    const hasPermission = (permission: string): boolean => {
        return permissions.value.includes(permission);
    };

    const hasAnyPermission = (permissionList: string[]): boolean => {
        return permissionList.some((permission) => hasPermission(permission));
    };

    const hasAllPermissions = (permissionList: string[]): boolean => {
        return permissionList.every((permission) => hasPermission(permission));
    };

    const hasRole = (role: string): boolean => {
        return user.value?.roles?.includes(role) ?? false;
    };

    const hasAnyRole = (roleList: string[]): boolean => {
        return roleList.some((role) => hasRole(role));
    };

    const hasAllRoles = (roleList: string[]): boolean => {
        return roleList.every((role) => hasRole(role));
    };

    const isAuthenticated = computed(() => !!user.value);

    return {
        user,
        permissions,
        hasPermission,
        hasAnyPermission,
        hasAllPermissions,
        hasRole,
        hasAnyRole,
        hasAllRoles,
        isAuthenticated,
    };
}
