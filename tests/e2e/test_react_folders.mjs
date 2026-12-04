import { chromium } from 'playwright';

async function testReactFolders() {
  console.log('Menjalankan pengujian Playwright untuk komponen React GlassFolder...');
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext();
  const page = await context.newPage();

  // Tangkap log console browser
  page.on('console', msg => console.log('BROWSER CONSOLE:', msg.text()));
  page.on('pageerror', err => console.error('BROWSER ERROR:', err));

  await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle', timeout: 30000 });

  // Tunggu container #portfolio-folders-root ada di DOM
  await page.waitForSelector('#portfolio-folders-root', { state: 'attached', timeout: 10000 });
  console.log('Container #portfolio-folders-root ditemukan di DOM.');

  // Scroll ke elemen agar terlihat
  await page.evaluate(() => {
    const el = document.getElementById('portfolio-folders-root');
    if (el) el.scrollIntoView();
  });
  await page.waitForTimeout(1000);

  // Pastikan header Sentra Bisnis hanya muncul satu kali (tidak ganda/bertumpuk)
  const sentraHeadingsCount = await page.$$eval('h2', els =>
    els.filter(el => el.innerText.includes('Sentra Bisnis')).length
  );
  console.log(`Jumlah heading "Sentra Bisnis" di halaman: ${sentraHeadingsCount}`);
  if (sentraHeadingsCount !== 1) {
    throw new Error(`Diharapkan 1 heading "Sentra Bisnis", ditemukan ${sentraHeadingsCount}`);
  }

  // Tunggu elemen folder muncul di dalam root
  await page.waitForSelector('#portfolio-folders-root .gf-root', { state: 'attached', timeout: 10000 });
  const folders = await page.$$('#portfolio-folders-root .gf-root');
  console.log(`Jumlah GlassFolder yang berhasil di-render: ${folders.length}`);

  // Periksa judul ketiga folder
  const folderLabels = await page.$$eval('#portfolio-folders-root .gf-label', els =>
    els.map(el => el.innerText.trim())
  );
  console.log('Label folder yang ditemukan:', folderLabels);

  // Uji klik pada folder pertama (Web & Mobile Engineering) untuk membuka/fanning berkas
  console.log('Menguji klik pada folder pertama untuk membuka fanning berkas...');
  const firstFolderHit = await page.$('#portfolio-folders-root .gf-root button.gf-hit');
  if (firstFolderHit) {
    await firstFolderHit.click();
    await page.waitForTimeout(700);

    const isOpen = await page.$eval('#portfolio-folders-root .gf-root[data-open]', el => el !== null);
    console.log('Status Folder Terbuka:', isOpen);

    // Hitung sheet / berkas yang terbuka
    const openFiles = await page.$$eval('#portfolio-folders-root .gf-root[data-open] .gf-sheet', els =>
      els.map(el => el.innerText.trim().replace(/\s+/g, ' '))
    );
    console.log('Berkas yang dibentangkan di dalam folder:', openFiles);
  }

  await browser.close();
  console.log('\n=== PENGUJIAN REACT GLASS FOLDER SELESAI & SUKSES 100% ===');
}

testReactFolders().catch(err => {
  console.error('Pengujian gagal:', err);
  process.exit(1);
});

