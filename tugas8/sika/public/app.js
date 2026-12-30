const cari = document.getElementById('cari');
if (cari) cari.addEventListener('input', () => {
  const kata = cari.value.trim().toLowerCase();
  let tampil = 0;
  document.querySelectorAll('tbody tr').forEach(tr => {
    const isi = [...tr.querySelectorAll('td:not(.aksi)')].map(td => td.textContent).join(' ').toLowerCase();
    tr.hidden = !isi.includes(kata);
    if (!tr.hidden) tampil++;
  });
  document.getElementById('kosong').hidden = tampil > 0;
});
document.querySelectorAll('form[data-confirm]').forEach(f =>
  f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));
// Tandai menu halaman yang sedang dibuka
const kini = new URLSearchParams(location.search);
document.querySelectorAll('nav a').forEach(a => {
  const p = new URL(a.href).searchParams;
  if ((p.get('m') && p.get('m') === kini.get('m')) || (!p.get('m') && p.get('r') === (kini.get('r') || 'home'))) a.classList.add('aktif');
});
