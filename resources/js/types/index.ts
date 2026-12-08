import type { LucideIcon } from 'lucide-vue-next';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    isActive?: boolean;
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: {
        location: string;
        url: string;
        port: null | number;
        defaults: Record<string, unknown>;
        routes: Record<string, string>;
    };
}

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    role: 'admin' | 'petugas' | 'ketua_rt';
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export interface Category {
    id: number;
    name: string;
    created_at: string;
    updated_at: string;
}

export interface Item {
    id: number;
    name: string;
    code: string | null;
    year: number | null;
    category_id: number;
    quantity: number;
    unit: string | null;
    condition: string | null;
    location: string | null;
    description: string | null;
    photo_path: string | null;
    user_id: number;
    deleted_at: string | null;
    created_at: string;
    updated_at: string;
    category?: Category;
    user?: User;
    histories?: ItemHistory[];
}

export interface ItemHistory {
    id: number;
    item_id: number;
    field: string;
    old_value: string | null;
    new_value: string | null;
    user_id: number;
    created_at: string;
    updated_at: string;
    user?: User;
}

export interface PaginatedItems {
    data: Item[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

export interface DashboardStats {
    total_items: number;
    total_quantity: number;
    by_category: {
        category_id: number;
        count: number;
        total_quantity: number;
        category?: Category;
    }[];
    last_updated: string | null;
    recent_items: Item[];
}

export interface Backup {
    filename: string;
    path: string;
    size: number;
    created_at: number;
}

export type BreadcrumbItemType = BreadcrumbItem;
