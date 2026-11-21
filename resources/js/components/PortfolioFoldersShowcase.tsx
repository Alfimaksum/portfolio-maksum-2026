import React from 'react';
import GlassFolder, { FolderFile } from '@/components/ui/glass-folder-cards';

export interface ProjectItem {
  id?: number | string;
  title: string;
  category: string;
  description?: string;
  tech_stack?: string[];
  thumbnail_url?: string;
  demo_url?: string;
  github_url?: string;
  [key: string]: any;
}

interface PortfolioFoldersShowcaseProps {
  projects?: ProjectItem[];
}

export default function PortfolioFoldersShowcase({ projects = [] }: PortfolioFoldersShowcaseProps) {
  // Helper to find projects from Laravel data by keyword or use high-fidelity default
  const findProject = (keyword: string, fallback: FolderFile): FolderFile => {
    const found = projects.find((p) =>
      p.title.toLowerCase().includes(keyword.toLowerCase())
    );
    if (!found) return fallback;

    const tech = Array.isArray(found.tech_stack)
      ? found.tech_stack.slice(0, 3).join(', ')
      : found.tech_stack || fallback.meta;

    return {
      name: found.title.split(':')[0].trim(),
      meta: tech || fallback.meta,
      image: found.thumbnail_url || fallback.image,
      href: found.demo_url || found.github_url || '#',
    };
  };

  // Folder 1: Web & Mobile Engineering
  const webFiles: FolderFile[] = [
    findProject('FitCore', {
      name: 'FitCore Gym System',
      meta: 'Laravel 13, Tailwind, MySQL',
      art: 'glacier',
      href: '#projects',
    }),
    findProject('LapangKu', {
      name: 'LapangKu Mobile App',
      meta: 'Flutter, Dart, Firebase',
      art: 'aurora',
      href: '#projects',
    }),
    findProject('Simple POS', {
      name: 'Simple POS & Inventory',
      meta: 'TALL Stack, Barcode POS',
      art: 'verdant',
      href: '#projects',
    }),
  ];

  // Folder 2: UI/UX & Research
  const uiuxFiles: FolderFile[] = [
    findProject('SIAKAD', {
      name: 'SIAKAD & SPADA Polinema',
      meta: 'SUS Benchmark, Figma UI/UX',
      art: 'aurora',
      href: '#projects',
    }),
    findProject('Academic', {
      name: 'Task-Based Usability Study',
      meta: 'N=30 Responden, UX Matrix',
      art: 'dusk',
      href: '#projects',
    }),
  ];

  // Folder 3: MAKSUNIT & Branding
  const brandFiles: FolderFile[] = [
    findProject('Work Jacket', {
      name: 'MAKSUNIT Work Jacket TI',
      meta: 'Desain Apparel & Manufaktur',
      art: 'ember',
      href: '#projects',
    }),
    findProject('Branding', {
      name: 'Digital Branding Studio',
      meta: 'Identitas Visual & Tipografi',
      art: 'dusk',
      href: '#projects',
    }),
  ];

  return (
    <section className="relative w-full py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto overflow-hidden">
      {/* Background Decorative Mesh & Glow */}
      <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[48rem] h-[28rem] bg-linear-to-r from-blue-300/15 via-indigo-200/15 to-sky-300/10 rounded-full blur-3xl pointer-events-none -z-10" />

      {/* Header Section (Matching White & Blue Editorial Tone) */}
      <div className="text-center max-w-3xl mx-auto mb-16">
        <div className="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/80 backdrop-blur-md border border-blue-200 text-blue-700 font-mono text-xs uppercase tracking-wider font-semibold mb-4 shadow-sm shadow-blue-500/5">
          <span className="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse" />
          <span>Arsip Digital & Etalase Interaktif</span>
        </div>
        <h2 className="font-display font-extrabold text-3xl sm:text-5xl text-slate-900 tracking-tight leading-tight">
          Etalase Kaca <span className="blue-gradient-text">Arsip Portofolio</span>
        </h2>
        <p className="text-slate-600 mt-4 text-base sm:text-lg leading-relaxed">
          Sentuh dan jelajahi berkas proyek melalui tumpukan map kaca 3D interaktif. Klik folder untuk membentangkan dokumen dan memeriksa detail rekayasa maupun visual.
        </p>
      </div>

      {/* 3 Glass Folder Cards Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-8 justify-items-center items-end max-w-6xl mx-auto">
        {/* Folder 1 */}
        <div className="flex flex-col items-center">
          <GlassFolder
            label="Web & Mobile Engineering"
            meta="3 Dokumen Proyek"
            tone="light"
            art="glacier"
            seed={101}
            files={webFiles}
            action="more"
            labelPlacement="bottom-left"
            appearDelay={0}
          />
        </div>

        {/* Folder 2 */}
        <div className="flex flex-col items-center">
          <GlassFolder
            label="UI/UX & Research"
            meta="2 Berkas Riset & Desain"
            tone="light"
            art="aurora"
            seed={202}
            files={uiuxFiles}
            action="more"
            labelPlacement="bottom-left"
            appearDelay={150}
          />
        </div>

        {/* Folder 3 */}
        <div className="flex flex-col items-center">
          <GlassFolder
            label="MAKSUNIT & Branding"
            meta="2 Seri Apparel & Kreatif"
            tone="light"
            art="ember"
            seed={303}
            files={brandFiles}
            action="more"
            labelPlacement="bottom-left"
            appearDelay={300}
          />
        </div>
      </div>
    </section>
  );
}

