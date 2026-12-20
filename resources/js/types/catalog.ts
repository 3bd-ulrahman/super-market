export interface Category {
    id: number;
    name: string;
    slug: string;
    image: string | null;
}

export interface ProductCategory {
    id: number;
    name: string;
    slug: string;
}

export interface Product {
    id: number;
    name: string;
    slug: string;
    price: string;
    unit: string | null;
    image: string | null;
    category: ProductCategory;
}

export interface Paginated<T> {
    data: T[];
    meta: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    links: {
        next: string | null;
        prev: string | null;
    };
}

export interface ProductFilters {
    category: string;
    q: string;
    sort: string;
}
