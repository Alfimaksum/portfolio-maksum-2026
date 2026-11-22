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

export interface ProfileItem {
  id?: number | string;
  name?: string;
  headline?: string;
  phone?: string;
  email?: string;
  cv_file_path?: string | null;
  [key: string]: any;
}

interface PortfolioFoldersShowcaseProps {
  projects?: ProjectItem[];
  profile?: ProfileItem | null;
}

export default function PortfolioFoldersShowcase({
  projects = [],
  profile = null,
}: PortfolioFoldersShowcaseProps) {
  const whatsappNumber = '6285852377736';

  // 1. Folder 1: Katalog Apparel MAKSUNIT (Komersial & Pemesanan Baju)
  const apparelFiles: FolderFile[] = [
    {
      name: 'Work Jacket TI (Batch 1)',
      meta: 'American Drill & Bordir Emas • Pre-Order',
      art: 'ember',
      href: `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20tertarik%20dengan%20Work%20Jacket%20TI%20MAKSUNIT`,
    },
    {
      name: 'Workshirt SIB & Tek. Kimia',
      meta: 'Kemeja Bordir Kustom Komunitas Kampus',
      art: 'dusk',
      href: `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20pembuatan%20Workshirt%20Kustom%20MAKSUNIT`,
    },
    {
      name: 'Kaos Ranting Wonosari',
      meta: 'Cotton Combed 30s & Sablon Plastisol',
      art: 'verdant',
      href: `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20tertarik%20dengan%20Kaos%20Ranting%20Wonosari%20MAKSUNIT`,
    },
  ];

  // 2. Folder 2: Jasa & Rate Card Freelance (Konsultasi Layanan Klien)
  const freelanceFiles: FolderFile[] = [
    {
      name: 'Web & Landing Page Laravel',
      meta: 'TALL Stack, Full-Stack, Cepat & Responsif',
      art: 'glacier',
      href: `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20proyek%20Website/Landing%20Page%20Laravel`,
    },
    {
      name: 'UI/UX Design & Audit Figma',
      meta: 'Design System, Wireframe & SUS Usability',
      art: 'aurora',
      href: `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20desain%20UI/UX%20dan%20Audit%20Figma`,
    },
    {
      name: 'Graphic & Apparel Branding',
      meta: 'Desain Poster, Identitas Merek & Merchandise',
      art: 'ember',
      href: `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20ingin%20konsultasi%20jasa%20Desain%20Grafis%20dan%20Apparel%20Branding`,
    },
  ];

  // 3. Folder 3: Berkas HRD & Riset UX (Kredensial Profesional & Rekrutmen)
  const cvHref = profile?.cv_file_path
    ? `/storage/${profile.cv_file_path}`
    : `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20HRD/Rekruter,%20bolehkah%20saya%20meminta%20berkas%20Curriculum%20Vitae%20(CV)%20terbaru?`;

  const hrdFiles: FolderFile[] = [
    {
      name: 'Curriculum Vitae (PDF)',
      meta: 'Profil Karir, Pengalaman & Kontak Terkini',
      art: 'glacier',
      href: cvHref,
    },
    {
      name: 'Dokumen Riset SUS SIAKAD',
      meta: 'Studi Kasus Usability Polinema (N=30)',
      art: 'aurora',
      href: `https://wa.me/${whatsappNumber}?text=Halo%20Alfi,%20saya%20tertarik%20membaca/meninjau%20Dokumen%20Lengkap%20Riset%20SUS%20SIAKAD%20Polinema`,
    },
    {
      name: 'Sertifikat PKL & HMTI',
      meta: 'Arsip Pengalaman & Sertifikasi Industri',
      art: 'dusk',
      href: '#certificates',
    },
  ];

  return (
    <section className="relative w-full py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto overflow-hidden">
      {/* Background Decorative Mesh & Glow */}
      <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[48rem] h-[28rem] bg-linear-to-r from-blue-300/15 via-indigo-200/15 to-sky-300/10 rounded-full blur-3xl pointer-events-none -z-10" />

      {/* Header Section (Clear Commercial & Career Purpose) */}
      <div className="text-center max-w-3xl mx-auto mb-16">
        <div className="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/80 backdrop-blur-md border border-blue-200 text-blue-700 font-mono text-xs uppercase tracking-wider font-semibold mb-4 shadow-sm shadow-blue-500/5">
          <span className="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse" />
          <span>Sentra Bisnis, Katalog Apparel & Berkas Karir</span>
        </div>
        <h2 className="font-display font-extrabold text-3xl sm:text-5xl text-slate-900 tracking-tight leading-tight">
          Sentra Bisnis & <span className="blue-gradient-text">Arsip Profesional</span>
        </h2>
        <p className="text-slate-600 mt-4 text-base sm:text-lg leading-relaxed">
          Sentuh dan bentangkan map kaca untuk mengakses katalog pakaian MAKSUNIT, paket konsultasi freelance (Web, UI/UX, Graphic Design) langsung ke WhatsApp, serta berkas kredensial resmi untuk keperluan rekrutmen.
        </p>
      </div>

      {/* 3 Glass Folder Cards Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-8 justify-items-center items-end max-w-6xl mx-auto">
        {/* Folder 1: Apparel Catalog */}
        <div className="flex flex-col items-center w-full">
          <GlassFolder
            label="Katalog Apparel MAKSUNIT"
            meta="3 Lini Apparel • Order via WA/IG"
            tone="light"
            art="ember"
            seed={101}
            files={apparelFiles}
            action="none"
            labelPlacement="bottom-left"
            width={320}
            appearDelay={0}
          />
        </div>

        {/* Folder 2: Freelance Services */}
        <div className="flex flex-col items-center w-full">
          <GlassFolder
            label="Jasa & Rate Card Freelance"
            meta="3 Layanan • Konsultasi Proyek WA"
            tone="light"
            art="glacier"
            seed={202}
            files={freelanceFiles}
            action="none"
            labelPlacement="bottom-left"
            width={320}
            appearDelay={150}
          />
        </div>

        {/* Folder 3: HRD & Academic Files */}
        <div className="flex flex-col items-center w-full">
          <GlassFolder
            label="Berkas HRD & Riset UX"
            meta="3 Dokumen Kredensial • Download/Preview"
            tone="light"
            art="dusk"
            seed={303}
            files={hrdFiles}
            action="none"
            labelPlacement="bottom-left"
            width={320}
            appearDelay={300}
          />
        </div>
      </div>
    </section>
  );
}
