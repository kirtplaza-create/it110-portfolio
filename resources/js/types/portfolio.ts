export interface ProjectItem {
    id: number;
    title: string;
    category: string;
    description: string;
    tech_stack: string | null;
    project_url: string | null;
    repo_url: string | null;
    featured: boolean;
    created_at?: string;
}

export interface PortfolioProfile {
    name: string;
    role: string;
    location: string;
    bio: string;
}

export interface ContactMessageItem {
    id: number;
    name: string;
    email: string;
    message: string;
    read_at: string | null;
    created_at: string;
}
