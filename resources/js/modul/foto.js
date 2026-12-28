/**
 * Foto produk beresolusi rendah (mis. 230 px dari admin) jangan ditarik sampai buram.
 * Bila lebar asli foto jauh lebih kecil dari kotaknya, foto ditampilkan utuh (tanpa terpotong),
 * maksimal ~1,3× ukuran aslinya, di tengah bingkai krem. Foto yang cukup besar tidak diubah,
 * jadi begitu admin mengunggah foto besar, tampilan otomatis kembali penuh.
 */
const BATAS = 0.75; // foto dianggap kecil bila lebar aslinya < 75% lebar kotak

function periksa(img) {
  const asli = img.naturalWidth;
  if (!asli) return;
  const kotak = img.parentElement?.getBoundingClientRect().width || img.getBoundingClientRect().width;
  const kecil = asli < kotak * BATAS;
  const induk = img.parentElement;
  if (!induk) return;
  if (kecil) {
    induk.style.aspectRatio = img.style.aspectRatio || '';
    img.style.setProperty('--lebar-asli', String(asli));
  }
  induk.classList.toggle('bingkai-foto', kecil);
  img.classList.toggle('foto--kecil', kecil);
}

export function initFoto() {
  const semua = [...document.querySelectorAll('img.foto')];
  for (const img of semua) {
    if (img.complete) periksa(img);
    else img.addEventListener('load', () => periksa(img), { once: true });
  }
  // Ukuran kotak berubah saat layar diputar/diubah ukurannya.
  let t;
  addEventListener('resize', () => {
    clearTimeout(t);
    t = setTimeout(() => semua.forEach((img) => img.complete && periksa(img)), 200);
  });
}
