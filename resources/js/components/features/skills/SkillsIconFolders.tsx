import React, { useState, useMemo } from 'react';
import IconFolder, { FolderIconItem } from '@/components/ui/icon-folder';
import {
  siCoreldraw,
  siLaravel,
  siLivewire,
  siTailwindcss,
  siAlpinedotjs,
  siFlutter,
  siDart,
  siKotlin,
  siPhp,
  siJavascript,
  siHtml5,
  siCss,
  siPostgresql,
  siMysql,
  siDbeaver,
  siMikrotik,
} from 'simple-icons';

export interface SkillItem {
  id?: number | string;
  name: string;
  category: string;
  icon_path?: string | null;
  order_column?: number;
}

interface SkillsIconFoldersProps {
  skills?: SkillItem[];
}

// Authentic High-Fidelity Vector SVGs for Tech Brands & Tools
const BrandIcons: Record<string, { bg: string; svg: React.ReactNode }> = {
  // Web & Mobile Frameworks & Languages
  Laravel: {
    bg: 'linear-gradient(135deg, #FF2D20, #D61E12)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siLaravel.path} />
      </svg>
    ),
  },
  Livewire: {
    bg: 'linear-gradient(135deg, #FB70A9, #E11D48)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siLivewire.path} />
      </svg>
    ),
  },
  TailwindCSS: {
    bg: 'linear-gradient(135deg, #06B6D4, #0284C7)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siTailwindcss.path} />
      </svg>
    ),
  },
  'Alpine.js': {
    bg: 'linear-gradient(135deg, #8BC0D0, #2E3440)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siAlpinedotjs.path} />
      </svg>
    ),
  },
  Filament: {
    bg: 'linear-gradient(135deg, #F59E0B, #D97706)',
    svg: (
      <svg viewBox="0 0 24 24" fill="none" className="w-10 h-10">
        <path
          d="M12.001 2.002c-.378 0-.741.16-1.002.443L4.29 9.387a1.47 1.47 0 00-.376 1.438l2.67 9.878a1.47 1.47 0 001.272 1.055l4.145.242 4.145-.242a1.47 1.47 0 001.272-1.055l2.67-9.878a1.47 1.47 0 00-.376-1.438l-6.709-6.942a1.464 1.464 0 00-1.002-.443z"
          fill="white"
          fillOpacity="0.25"
        />
        <path d="M12 2.5l-6 6.5 2.5 9.5 3.5.5V2.5z" fill="white" fillOpacity="0.95" />
        <path d="M12 2.5l6 6.5-2.5 9.5-3.5.5V2.5z" fill="white" fillOpacity="0.8" />
        <path d="M6 9l-2 3 2.5 6.5L8.5 19 6 9z" fill="white" fillOpacity="0.5" />
        <path d="M18 9l2 3-2.5 6.5L15.5 19 18 9z" fill="white" fillOpacity="0.6" />
      </svg>
    ),
  },
  Flutter: {
    bg: 'linear-gradient(135deg, #02569B, #0175C2)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siFlutter.path} />
      </svg>
    ),
  },
  PHP: {
    bg: 'linear-gradient(135deg, #777BB4, #4F5B93)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siPhp.path} />
      </svg>
    ),
  },
  JavaScript: {
    bg: 'linear-gradient(135deg, #F7DF1E, #E5C30E)',
    svg: (
      <svg viewBox="0 0 24 24" fill="#000000" className="w-10 h-10">
        <path d={siJavascript.path} />
      </svg>
    ),
  },
  'HTML/CSS': {
    bg: 'linear-gradient(135deg, #E34F26, #C73912)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siHtml5.path} />
      </svg>
    ),
  },
  Dart: {
    bg: 'linear-gradient(135deg, #0175C2, #00B4AB)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siDart.path} />
      </svg>
    ),
  },
  Kotlin: {
    bg: 'linear-gradient(135deg, #7F52FF, #C711E1)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siKotlin.path} />
      </svg>
    ),
  },

  // UI/UX & Design Tools
  Figma: {
    bg: 'linear-gradient(135deg, #1E1E1E, #121212)',
    svg: (
      <svg viewBox="0 0 38 57" fill="none" className="w-8 h-10">
        <path d="M19 28.5a9.5 9.5 0 1 1 19 0 9.5 9.5 0 0 1-19 0z" fill="#1ABCFE" />
        <path d="M0 47.5A9.5 9.5 0 0 1 9.5 38H19v9.5a9.5 9.5 0 1 1-19 0z" fill="#0ACF83" />
        <path d="M19 0v19h9.5a9.5 9.5 0 1 0 0-19H19z" fill="#FF7262" />
        <path d="M0 9.5A9.5 9.5 0 0 0 9.5 19H19V0H9.5A9.5 9.5 0 0 0 0 9.5z" fill="#F24E1E" />
        <path d="M0 28.5A9.5 9.5 0 0 0 9.5 38H19V19H9.5A9.5 9.5 0 0 0 0 28.5z" fill="#A259FF" />
      </svg>
    ),
  },
  Photoshop: {
    bg: 'linear-gradient(135deg, #001E36, #000F1E)',
    svg: (
      <svg viewBox="0 0 36 36" fill="none" className="w-10 h-10">
        <rect width="36" height="36" rx="8" fill="#001E36" stroke="#31A8FF" strokeWidth="2.5" />
        <text
          x="18"
          y="24.5"
          fill="#31A8FF"
          fontSize="17"
          fontFamily="system-ui, -apple-system, BlinkMacSystemFont, sans-serif"
          fontWeight="bold"
          textAnchor="middle"
          letterSpacing="-0.5"
        >
          Ps
        </text>
      </svg>
    ),
  },
  CorelDRAW: {
    bg: 'linear-gradient(135deg, #00843D, #005A2B)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siCoreldraw.path} />
      </svg>
    ),
  },
  Canva: {
    bg: 'linear-gradient(135deg, #00C4CC, #7D2AE8)',
    svg: (
      <svg viewBox="0 0 48 48" fill="none" className="w-10 h-10">
        <text
          x="24"
          y="29"
          fill="white"
          fontSize="14"
          fontFamily="system-ui, -apple-system, sans-serif"
          fontWeight="900"
          fontStyle="italic"
          textAnchor="middle"
          letterSpacing="-0.5"
        >
          Canva
        </text>
      </svg>
    ),
  },

  // Database & Data
  PostgreSQL: {
    bg: 'linear-gradient(135deg, #336791, #20405C)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siPostgresql.path} />
      </svg>
    ),
  },
  MySQL: {
    bg: 'linear-gradient(135deg, #00758F, #005A6F)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siMysql.path} />
      </svg>
    ),
  },
  Pentaho: {
    bg: 'linear-gradient(135deg, #D62427, #991B1B)',
    svg: (
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        className="w-10 h-10"
      >
        <path
          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
          strokeWidth="2.2"
        />
        <circle cx="12" cy="12" r="3" fill="white" stroke="none" />
      </svg>
    ),
  },
  DBeaver: {
    bg: 'linear-gradient(135deg, #6B3E26, #4A2B14)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siDbeaver.path} />
      </svg>
    ),
  },

  // Jaringan / Networking (Distinct Individual SVGs)
  MikroTik: {
    bg: 'linear-gradient(135deg, #2E3192, #00529B)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d={siMikrotik.path} />
      </svg>
    ),
  },
  'TCP/IP': {
    bg: 'linear-gradient(135deg, #0284C7, #0369A1)',
    svg: (
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        className="w-10 h-10"
      >
        <rect x="2" y="3" width="20" height="6" rx="2" strokeWidth="2" fill="white" fillOpacity="0.2" />
        <circle cx="6" cy="6" r="1" fill="white" />
        <circle cx="10" cy="6" r="1" fill="white" />
        <rect x="2" y="15" width="20" height="6" rx="2" strokeWidth="2" fill="white" fillOpacity="0.2" />
        <circle cx="6" cy="18" r="1" fill="white" />
        <circle cx="10" cy="18" r="1" fill="white" />
        <path d="M17 9v6M17 12h-5m-2-3l-3 3 3 3" />
      </svg>
    ),
  },
  VLAN: {
    bg: 'linear-gradient(135deg, #6366F1, #4338CA)',
    svg: (
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        className="w-10 h-10"
      >
        <rect x="2" y="5" width="20" height="14" rx="3" strokeWidth="2" />
        <circle cx="6" cy="12" r="1.5" fill="#38BDF8" stroke="none" />
        <circle cx="10" cy="12" r="1.5" fill="#38BDF8" stroke="none" />
        <circle cx="14" cy="12" r="1.5" fill="#F472B6" stroke="none" />
        <circle cx="18" cy="12" r="1.5" fill="#F472B6" stroke="none" />
        <path d="M12 5v14" strokeDasharray="2 2" stroke="#CBD5E1" />
      </svg>
    ),
  },
  Subnetting: {
    bg: 'linear-gradient(135deg, #0D9488, #0F766E)',
    svg: (
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        className="w-10 h-10"
      >
        <rect x="3" y="4" width="18" height="16" rx="3" strokeWidth="2" />
        <path d="M7 8h10M7 12h5M7 16h3" />
        <text x="14" y="17" fill="white" fontSize="7" fontWeight="bold" stroke="none" fontFamily="monospace">
          /24
        </text>
      </svg>
    ),
  },
  'Fiber Optic': {
    bg: 'linear-gradient(135deg, #0EA5E9, #0284C7)',
    svg: (
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        className="w-10 h-10"
      >
        <circle cx="12" cy="12" r="9" strokeWidth="2" />
        <circle cx="12" cy="12" r="4" strokeWidth="1.5" fill="white" fillOpacity="0.25" />
        <circle cx="12" cy="12" r="1.5" fill="white" stroke="none" />
        <path
          d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M5 19l1.5-1.5M17.5 6.5L19 5"
          strokeWidth="1.5"
          strokeLinecap="round"
        />
      </svg>
    ),
  },

  // Soft Skills (Distinct Individual SVGs)
  Leadership: {
    bg: 'linear-gradient(135deg, #F59E0B, #D97706)',
    svg: (
      <svg viewBox="0 0 24 24" fill="white" className="w-10 h-10">
        <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1z" />
      </svg>
    ),
  },
  'Koordinasi Tim': {
    bg: 'linear-gradient(135deg, #3B82F6, #1D4ED8)',
    svg: (
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        className="w-10 h-10"
      >
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
        <circle cx="9" cy="7" r="4" fill="white" fillOpacity="0.25" />
        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
      </svg>
    ),
  },
  'Problem Solving': {
    bg: 'linear-gradient(135deg, #8B5CF6, #6D28D9)',
    svg: (
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="white"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        className="w-10 h-10"
      >
        <path d="M9 18h6m-4 3h2" />
        <path
          d="M12 2a7 7 0 0 0-7 7c0 2.5 1.5 4.5 3 6h8c1.5-1.5 3-3.5 3-6a7 7 0 0 0-7-7z"
          fill="white"
          fillOpacity="0.25"
        />
        <circle cx="12" cy="9" r="2" fill="white" stroke="none" />
      </svg>
    ),
  },
};

function resolveSkillIcon(name: string): FolderIconItem {
  const lower = name.toLowerCase();

  // 1. Direct or partial matches from BrandIcons
  if (lower.includes('corel')) {
    return { label: name, background: BrandIcons.CorelDRAW.bg, node: BrandIcons.CorelDRAW.svg };
  }
  if (lower.includes('laravel')) {
    return { label: name, background: BrandIcons.Laravel.bg, node: BrandIcons.Laravel.svg };
  }
  if (lower.includes('livewire')) {
    return { label: name, background: BrandIcons.Livewire.bg, node: BrandIcons.Livewire.svg };
  }
  if (lower.includes('tailwind')) {
    return { label: name, background: BrandIcons.TailwindCSS.bg, node: BrandIcons.TailwindCSS.svg };
  }
  if (lower.includes('alpine')) {
    return { label: name, background: BrandIcons['Alpine.js'].bg, node: BrandIcons['Alpine.js'].svg };
  }
  if (lower.includes('filament')) {
    return { label: name, background: BrandIcons.Filament.bg, node: BrandIcons.Filament.svg };
  }
  if (lower.includes('flutter')) {
    return { label: name, background: BrandIcons.Flutter.bg, node: BrandIcons.Flutter.svg };
  }
  if (lower.includes('dart')) {
    return { label: name, background: BrandIcons.Dart.bg, node: BrandIcons.Dart.svg };
  }
  if (lower.includes('kotlin')) {
    return { label: name, background: BrandIcons.Kotlin.bg, node: BrandIcons.Kotlin.svg };
  }
  if (lower.includes('php')) {
    return { label: name, background: BrandIcons.PHP.bg, node: BrandIcons.PHP.svg };
  }
  if (lower.includes('javascript') || lower === 'js') {
    return { label: name, background: BrandIcons.JavaScript.bg, node: BrandIcons.JavaScript.svg };
  }
  if (lower.includes('html') || lower === 'css' || lower.includes('html/css')) {
    return { label: name, background: BrandIcons['HTML/CSS'].bg, node: BrandIcons['HTML/CSS'].svg };
  }
  if (lower.includes('figma')) {
    return { label: name, background: BrandIcons.Figma.bg, node: BrandIcons.Figma.svg };
  }
  if (lower.includes('photo')) {
    return { label: name, background: BrandIcons.Photoshop.bg, node: BrandIcons.Photoshop.svg };
  }
  if (lower.includes('canva')) {
    return { label: name, background: BrandIcons.Canva.bg, node: BrandIcons.Canva.svg };
  }
  if (lower.includes('postgres')) {
    return { label: name, background: BrandIcons.PostgreSQL.bg, node: BrandIcons.PostgreSQL.svg };
  }
  if (lower.includes('mysql')) {
    return { label: name, background: BrandIcons.MySQL.bg, node: BrandIcons.MySQL.svg };
  }
  if (lower.includes('pentaho') || lower.includes('etl')) {
    return { label: name, background: BrandIcons.Pentaho.bg, node: BrandIcons.Pentaho.svg };
  }
  if (lower.includes('dbeaver')) {
    return { label: name, background: BrandIcons.DBeaver.bg, node: BrandIcons.DBeaver.svg };
  }
  if (lower.includes('mikrotik')) {
    return { label: name, background: BrandIcons.MikroTik.bg, node: BrandIcons.MikroTik.svg };
  }
  if (lower.includes('tcp') || lower.includes('tcp/ip') || lower.split(/[\s/_-]+/).includes('ip')) {
    return { label: name, background: BrandIcons['TCP/IP'].bg, node: BrandIcons['TCP/IP'].svg };
  }
  if (lower.includes('vlan')) {
    return { label: name, background: BrandIcons.VLAN.bg, node: BrandIcons.VLAN.svg };
  }
  if (lower.includes('subnet')) {
    return { label: name, background: BrandIcons.Subnetting.bg, node: BrandIcons.Subnetting.svg };
  }
  if (lower.includes('fiber') || lower.includes('splicer')) {
    return { label: name, background: BrandIcons['Fiber Optic'].bg, node: BrandIcons['Fiber Optic'].svg };
  }
  if (lower.includes('lead')) {
    return { label: name, background: BrandIcons.Leadership.bg, node: BrandIcons.Leadership.svg };
  }
  if (lower.includes('tim') || lower.includes('koordinasi') || lower.includes('team')) {
    return { label: name, background: BrandIcons['Koordinasi Tim'].bg, node: BrandIcons['Koordinasi Tim'].svg };
  }
  if (lower.includes('problem') || lower.includes('solving')) {
    return { label: name, background: BrandIcons['Problem Solving'].bg, node: BrandIcons['Problem Solving'].svg };
  }

  // Fallback icon
  return {
    label: name,
    background: 'linear-gradient(135deg, #2563EB, #1D4ED8)',
    node: (
      <svg viewBox="0 0 24 24" fill="none" stroke="white" strokeWidth="2" className="w-8 h-8">
        <polyline points="16 18 22 12 16 6" />
        <polyline points="8 6 2 12 8 18" />
      </svg>
    ),
  };
}

// Priority mapping for folder fan display (ensures the top most visual skills fan out cleanly)
const FAN_PRIORITY: Record<string, string[]> = {
  'Web Development': ['Laravel 13', 'Livewire 3', 'TailwindCSS', 'Alpine.js', 'Filament v3'],
  'Website': ['Laravel 13', 'Livewire 3', 'TailwindCSS', 'Alpine.js', 'Filament v3'],
  'Mobile Development': ['Flutter', 'Dart', 'Kotlin'],
  'Mobile': ['Flutter', 'Dart', 'Kotlin'],
  'Mobile App': ['Flutter', 'Dart', 'Kotlin'],
  'UI/UX & Desain': ['Figma', 'Photoshop', 'CorelDRAW', 'Canva'],
  'Database & Data': ['PostgreSQL 15', 'MySQL', 'Pentaho (ETL)', 'DBeaver'],
  'Jaringan': ['MikroTik', 'TCP/IP', 'VLAN', 'Subnetting', 'Fiber Optic (Fusion Splicer)'],
  'Soft Skills': ['Leadership', 'Koordinasi Tim', 'Problem Solving'],
};

export default function SkillsIconFolders({ skills = [] }: SkillsIconFoldersProps) {
  const [activeTab, setActiveTab] = useState<string>('all');

  // Fallback data if skills prop is empty
  const defaultSkills: Record<string, string[]> = useMemo(
    () => ({
      'Web Development': [
        'Laravel 13',
        'Livewire 3',
        'TailwindCSS',
        'Alpine.js',
        'Filament v3',
        'PHP 8.3',
        'JavaScript',
        'HTML/CSS',
      ],
      'Mobile Development': ['Flutter', 'Dart', 'Kotlin'],
      'UI/UX & Desain': ['Figma', 'Photoshop', 'CorelDRAW', 'Canva'],
      'Database & Data': ['PostgreSQL 15', 'MySQL', 'Pentaho (ETL)', 'DBeaver'],
      'Jaringan': ['MikroTik', 'TCP/IP', 'VLAN', 'Subnetting', 'Fiber Optic (Fusion Splicer)'],
      'Soft Skills': ['Leadership', 'Koordinasi Tim', 'Problem Solving'],
    }),
    []
  );

  // Group skills by category
  const groupedSkills = useMemo(() => {
    if (!skills || skills.length === 0) {
      return defaultSkills;
    }
    const map: Record<string, string[]> = {};
    skills.forEach((s) => {
      const cat = s.category || 'Lainnya';
      if (!map[cat]) map[cat] = [];
      map[cat].push(s.name);
    });
    return map;
  }, [skills, defaultSkills]);

  const categories = Object.keys(groupedSkills);

  // Filter categories by activeTab
  const visibleCategories = useMemo(() => {
    if (activeTab === 'all') return categories;
    return categories.filter((c) => c === activeTab);
  }, [activeTab, categories]);

  return (
    <div className="w-full">
      {/* Category Filter Tabs */}
      <div className="flex flex-wrap items-center justify-center gap-2 mb-12">
        <button
          onClick={() => setActiveTab('all')}
          type="button"
          className={`px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 ${
            activeTab === 'all'
              ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5'
              : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300 shadow-sm'
          }`}
        >
          <span>Semua Toolkit</span>
          <span
            className={`text-xs px-2 py-0.5 rounded-full font-mono ${
              activeTab === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'
            }`}
          >
            {categories.length}
          </span>
        </button>

        {categories.map((cat) => {
          const isActive = activeTab === cat;
          const count = groupedSkills[cat]?.length || 0;
          return (
            <button
              key={cat}
              onClick={() => setActiveTab(cat)}
              type="button"
              className={`px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 flex items-center gap-2 ${
                isActive
                  ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25 -translate-y-0.5'
                  : 'bg-white/80 backdrop-blur-md text-slate-700 hover:text-blue-600 border border-slate-200 hover:border-blue-300 shadow-sm'
              }`}
            >
              <span>{cat}</span>
              <span
                className={`text-xs px-2 py-0.5 rounded-full font-mono ${
                  isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'
                }`}
              >
                {count}
              </span>
            </button>
          );
        })}
      </div>

      {/* Grid of Icon Folders */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center items-end max-w-7xl mx-auto">
        {visibleCategories.map((cat) => {
          const allSkills = groupedSkills[cat] || [];

          // Determine the fan icons based on FAN_PRIORITY or the first items
          const priority = FAN_PRIORITY[cat] || [];
          const fanSkillNames: string[] = [];

          // Add prioritized skills that exist in this category
          priority.forEach((pName) => {
            const found = allSkills.find((s) => s.toLowerCase().includes(pName.toLowerCase()));
            if (found && !fanSkillNames.includes(found)) {
              fanSkillNames.push(found);
            }
          });

          // Fill remaining slots up to 5 with other skills
          allSkills.forEach((s) => {
            if (fanSkillNames.length < 5 && !fanSkillNames.includes(s)) {
              fanSkillNames.push(s);
            }
          });

          const folderIcons = fanSkillNames.map(resolveSkillIcon);

          return (
            <div key={cat} className="flex flex-col items-center w-full max-w-[420px]">
              <IconFolder
                title={cat}
                tags={allSkills}
                icons={folderIcons}
                theme="light"
                spread={60}
                showPill={true}
                defaultOpen={false}
              />
            </div>
          );
        })}
      </div>
    </div>
  );
}
