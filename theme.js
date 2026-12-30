// Dipanggil di <head> supaya warna tidak berkedip saat halaman dimuat
const applyTheme = (mode) => document.documentElement.setAttribute('data-bs-theme', mode);
applyTheme(localStorage.getItem('theme') || 'light');

const switchTheme = () => {
  const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
  localStorage.setItem('theme', next);
  applyTheme(next);
};
