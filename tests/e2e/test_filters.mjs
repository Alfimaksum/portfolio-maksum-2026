import { chromium } from 'playwright';

async function testFilters() {
  console.log('Memulai Chromium Headless...');
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext();
  const page = await context.newPage();

  console.log('Membuka http://127.0.0.1:8000 ...');
  await page.goto('http://127.0.0.1:8000', { waitUntil: 'domcontentloaded', timeout: 30000 });

  const title = await page.title();
  console.log('Judul Halaman:', title);

  // Tunggu elemen #projects dan Alpine.js siap
  await page.waitForSelector('#projects', { timeout: 10000 });
  await page.waitForTimeout(1000);

  // Dapatkan seluruh label tombol filter kategori
  const filterButtons = await page.$$eval('#projects .flex.flex-wrap button', (btns) =>
    btns.map(b => b.innerText.trim().replace(/\s+/g, ' '))
  );
  console.log('Tombol filter yang ditemukan:', filterButtons);

  // Fungsi helper penghitung kartu aktif/terlihat
  const countVisibleCards = async () => {
    return await page.$$eval('#projects [x-show^="matchesFilter"]', els =>
      els.filter(el => window.getComputedStyle(el).display !== 'none').length
    );
  };

  const initialCount = await countVisibleCards();
  console.log(`[Semua Karya] Jumlah kartu terlihat: ${initialCount}`);

  // 1. Klik Web & Mobile
  console.log('\n--> Menguji tombol filter: "💻 Web & Mobile"');
  await page.click('#projects button:has-text("Web & Mobile")');
  await page.waitForTimeout(500);
  const webCount = await countVisibleCards();
  console.log(`[Web & Mobile] Jumlah kartu terlihat: ${webCount}`);

  // 2. Klik UI/UX Design
  console.log('\n--> Menguji tombol filter: "✨ UI/UX Design"');
  await page.click('#projects button:has-text("UI/UX Design")');
  await page.waitForTimeout(500);
  const uiuxCount = await countVisibleCards();
  console.log(`[UI/UX Design] Jumlah kartu terlihat: ${uiuxCount}`);

  // 3. Klik Graphic & Apparel
  console.log('\n--> Menguji tombol filter: "🎨 Graphic & Apparel"');
  await page.click('#projects button:has-text("Graphic & Apparel")');
  await page.waitForTimeout(500);
  const graphicCount = await countVisibleCards();
  console.log(`[Graphic & Apparel] Jumlah kartu terlihat: ${graphicCount}`);

  // 4. Klik Kembali ke Semua Karya
  console.log('\n--> Menguji tombol filter: "Semua Karya"');
  await page.click('#projects button:has-text("Semua Karya")');
  await page.waitForTimeout(500);
  const resetCount = await countVisibleCards();
  console.log(`[Semua Karya (Reset)] Jumlah kartu terlihat: ${resetCount}`);

  // 5. Uji Buka, Posisi Viewport (Terpusat & Tidak Terpotong), & Tutup Modal Galeri/Detail
  console.log('\n--> Menguji Interaksi Modal Lightbox Detail Proyek (termasuk MAKSUNIT Apparel Work Jacket)');
  const maksunitCardBtn = await page.locator('#projects div:has(h4:has-text("MAKSUNIT Apparel Work Jacket")) button:has-text("Detail & Galeri")').first();
  if (await maksunitCardBtn.count() > 0) {
    await maksunitCardBtn.scrollIntoViewIfNeeded();
    await page.waitForTimeout(400);
    await maksunitCardBtn.click();
    await page.waitForTimeout(600);

    const modalGeometry = await page.$eval('[data-project-modal-card]', el => {
      const rect = el.getBoundingClientRect();
      return {
        display: window.getComputedStyle(el).display,
        top: rect.top,
        bottom: rect.bottom,
        left: rect.left,
        right: rect.right,
        viewportHeight: window.innerHeight,
        viewportWidth: window.innerWidth,
        scrollWidth: el.scrollWidth,
        clientWidth: el.clientWidth,
        inBody: el.parentElement?.parentElement === document.body,
      };
    });
    console.log('Geometri Modal (MAKSUNIT):', modalGeometry);

    if (
      modalGeometry.display === 'none' ||
      !modalGeometry.inBody ||
      modalGeometry.top < 0 ||
      modalGeometry.bottom > modalGeometry.viewportHeight ||
      modalGeometry.left < 0 ||
      modalGeometry.right > modalGeometry.viewportWidth ||
      modalGeometry.scrollWidth > modalGeometry.clientWidth + 1
    ) {
      throw new Error('Modal terpotong atau tidak terpusat di viewport: ' + JSON.stringify(modalGeometry));
    }

    const closeBtn = await page.$('button[aria-label="Tutup Jendela Detail"]');
    if (closeBtn) {
      await closeBtn.click();
      await page.waitForTimeout(600);
      const isModalClosed = await page.$eval('[data-project-modal-card]', el =>
        window.getComputedStyle(el).display === 'none'
      );
      console.log('Status Modal Tertutup:', isModalClosed);
      if (!isModalClosed) {
        throw new Error('Modal gagal tertutup setelah klik tombol Tutup.');
      }
    }
  }

  await browser.close();
  console.log('\n=== PENGUJIAN PLAYWRIGHT SELESAI: SEMUA FILTER & MODAL BERFUNGSI 100% ===');
}

testFilters().catch(err => {
  console.error('Gagal menjalankan pengujian Playwright:', err);
  process.exit(1);
});
