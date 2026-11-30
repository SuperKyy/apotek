export interface Category {
    uuid: string;
    name: string;
    description: string | null;
    created_at: string;
    updated_at: string;
    medicines_count?: number;
    medicines?: Medicine[];
}

export interface Medicine {
    uuid: string;
    category_uuid: string;
    name: string;
    description: string | null;
    created_at: string;
    updated_at: string;
    category?: Category;
}
