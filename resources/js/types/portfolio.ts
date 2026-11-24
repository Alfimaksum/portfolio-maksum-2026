/**
 * TypeScript Data Models & Contract Types for Portfolio Maksum
 */

export interface Project {
  id: number;
  title: string;
  slug?: string;
  summary?: string;
  description?: string;
  category: string;
  tech_stack?: string[] | string;
  repository_url?: string | null;
  live_preview_url?: string | null;
  image_path?: string | null;
  order_column?: number;
  is_featured?: boolean;
  role?: string;
  client?: string;
  created_at?: string;
  updated_at?: string;
}

export interface Skill {
  id: number;
  name: string;
  category: string;
  proficiency_level?: string | number;
  icon?: string;
  order_column?: number;
  created_at?: string;
  updated_at?: string;
}

export interface Profile {
  id?: number;
  name: string;
  headline?: string;
  about_me?: string;
  email?: string;
  phone?: string;
  location?: string;
  avatar_url?: string;
  github_url?: string;
  linkedin_url?: string;
  instagram_url?: string;
  resume_url?: string;
}

export interface Experience {
  id: number;
  role: string;
  organization: string;
  type?: string;
  start_date: string;
  end_date?: string | null;
  description?: string;
  skills?: string[] | string;
}

export interface Certificate {
  id: number;
  title: string;
  issuer: string;
  issue_date: string;
  credential_url?: string | null;
  credential_id?: string | null;
  skills?: string[] | string;
}

