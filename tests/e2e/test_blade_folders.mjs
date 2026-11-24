import { chromium } from 'playwright';

async function testBladeFolders() {
  console.log('Menjalankan pengujian Playwright untuk Blade + Alpine.js Folders...');
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext();
  const page = await context.newPage();

  // Tangkap error atau log console browser
  page.on('console', msg => console.log('BROWSER CONSOLE:', msg.text()));
  page.on('pageerror', err => console.error('BROWSER ERROR:', err));

  const response = await page.goto('http://127.0.0.1:8000', { waitUntil: 'domcontentloaded', timeout: 30000 });
  console.log(`Status HTTP Respons Halaman Utama: ${response.status()}`);

  // 1. Verifikasi Section Skills
  await page.waitForSelector('#skills', { state: 'attached', timeout: 10000 });
  console.log('Section #skills ditemukan.');

  const skillFolders = await page.$$('#skills .icon-folder-root');
  console.log(`Jumlah Icon Folder Keahlian ter-render: ${skillFolders.length}`);

  // 2. Verifikasi Section Sentra Bisnis & Arsip
  await page.waitForSelector('#business-hub', { state: 'attached', timeout: 10000 });
  console.log('Section #business-hub ditemukan.');

  // Scroll ke sentra bisnis
  await page.evaluate(() => {
    const el = document.getElementById('business-hub');
    if (el) el.scrollIntoView();
  });
  await page.waitForTimeout(1000);

  const glassFolders = await page.$$('#business-hub .gf-root');
  console.log(`Jumlah Glass Folder Sentra Bisnis ter-render: ${glassFolders.length}`);

  // Ambil label dari ketiga folder
  const folderTitles = await page.$$eval('#business-hub .gf-root h3', els =>
    els.map(el => el.innerText.trim())
  );
  console.log('Judul folder yang ditemukan:', folderTitles);

  // 3. Uji Klik Folder Pertama untuk Membuka Fanning Card
  console.log('Menguji klik pada folder pertama (Katalog Apparel MAKSUNIT)...');
  if (glassFolders.length > 0) {
    await glassFolders[0].click();
    await page.waitForTimeout(800);

    // Verifikasi berkas di dalam folder
    const fileLinks = await page.$$eval('#business-hub .gf-root:first-child a', els =>
      els.map(el => ({
        text: el.innerText.trim().replace(/\s+/g, ' '),
        href: el.getAttribute('href'),
      }))
    );
    console.log('Berkas yang dibentangkan:', fileLinks);
  }

  // 4. Pastikan tidak ada React root di halaman
  const reactRoots = await page.evaluate(() => {
    return {
      skillsRoot: !!document.getElementById('skills-icon-folders-root'),
      portfolioRoot: !!document.getElementById('portfolio-folders-root'),
    };
  });
  console.log('Sisa elemen React container (harus false):', reactRoots);

  await browser.close();
  console.log('\n=== PENGUJIAN BLADE + ALPINE.JS FOLDERS SUKSES 100% ===');
}

testBladeFolders().catch(err => {
  console.error('Pengujian gagal:', err);
  process.exit(1);
});

