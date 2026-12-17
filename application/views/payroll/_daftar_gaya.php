<style>
.daftar{--h:#1f6b45;--hg:#154d31;--hm:#e7f3ec;--t:#1f2a24;--m:#5b6a62;--g:#dfe6e2;color:var(--t)}
.daftar .kepala{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin:-6px 0 16px}
.daftar .kepala p{margin:0;color:var(--m)}
.daftar .btn-utama{background:var(--h);border-color:var(--h);color:#fff;font-weight:600;border-radius:8px;padding:8px 16px}
.daftar .btn-utama:hover,.daftar .btn-utama:focus{background:var(--hg);border-color:var(--hg);color:#fff}
.daftar .kotak{background:#fff;border:1px solid var(--g);border-radius:10px;box-shadow:0 1px 2px rgba(16,40,28,.05)}
.daftar .ringkas{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}
.daftar .angka{padding:14px 16px;display:flex;gap:12px;align-items:center}
.daftar .angka i{width:40px;height:40px;border-radius:10px;background:var(--hm);color:var(--h);display:flex;align-items:center;justify-content:center;font-size:17px;flex:none}
.daftar .angka small{display:block;color:var(--m);font-size:12px}
.daftar .angka b{font-size:20px;font-weight:700;line-height:1.2;white-space:nowrap}
.daftar .angka.oranye i{background:#fdf3dc;color:#b07a00}
.daftar form.saring{padding:14px 16px;display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr 1.5fr auto;gap:12px;align-items:end;margin-bottom:16px}
.daftar label{display:block;font-size:12px;font-weight:600;color:var(--m);margin:0 0 5px}
.daftar .form-control{height:38px;border-radius:7px;border-color:var(--g);box-shadow:none}
.daftar .form-control:focus{border-color:var(--h);box-shadow:0 0 0 3px rgba(31,107,69,.12)}
.daftar .cari{position:relative}
.daftar .cari i{position:absolute;left:11px;top:12px;color:#8a978f}
.daftar .cari .form-control{padding-left:32px}
.daftar .tombol{display:flex;gap:6px}
.daftar .tombol .btn{height:38px;border-radius:7px}
.daftar .cepat{grid-column:1/-1;display:flex;gap:6px;flex-wrap:wrap;align-items:center;font-size:12px;color:var(--m);margin-top:-2px}
.daftar .cepat a{border:1px solid var(--g);border-radius:20px;padding:3px 11px;color:var(--t);text-decoration:none}
.daftar .cepat a:hover{border-color:var(--h);color:var(--h)}
.daftar .cepat a.aktif{background:var(--hm);border-color:#b9dbc7;color:var(--hg);font-weight:600}
.daftar .alat{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:12px 16px;border-bottom:1px solid var(--g)}
.daftar .alat .info{color:var(--m)}
.daftar .alat .info b{color:var(--t)}
.daftar .alat select{height:32px;width:auto;display:inline-block;padding:4px 8px;font-size:13px}
.daftar table{width:100%;border-collapse:collapse;margin:0}
.daftar th{background:#f4f7f5;color:var(--m);font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.03em;padding:10px 14px;border-bottom:1px solid var(--g);white-space:nowrap}
.daftar td{line-height:1.4;padding:11px 14px;border-bottom:1px solid #edf1ee;vertical-align:middle}
.daftar tbody tr{cursor:pointer;transition:background .12s}
.daftar tbody tr:hover{background:#f3f9f5}
.daftar tbody tr:last-child td{border-bottom:0}
.daftar td span{line-height:1.4}
.daftar .kecil{display:block;margin-top:1px;color:var(--m);font-size:12px}
.daftar .kanan{text-align:right}
.daftar .tengah{text-align:center}
.daftar .tgl{font-weight:600;white-space:nowrap}
.daftar .uang{font-weight:600;white-space:nowrap;font-variant-numeric:tabular-nums}
.daftar .lencana{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;white-space:nowrap}
.daftar .lencana:before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
.daftar .lencana.draft{background:#fdf3dc;color:#9a6a00}
.daftar .lencana.simpan{background:var(--hm);color:var(--h)}
.daftar .lencana.kunci{background:#eef0f2;color:#59636e}
.daftar .buka{border:1px solid var(--g);border-radius:7px;padding:5px 12px;color:var(--h);font-weight:600;white-space:nowrap;text-decoration:none;background:#fff}
.daftar .buka:hover{background:var(--h);border-color:var(--h);color:#fff}
.daftar .kosong{padding:48px 16px;text-align:center;color:var(--m)}
.daftar .kosong i{font-size:36px;color:#b9c6bf;display:block;margin-bottom:10px}
.daftar .bawah{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:12px 16px;border-top:1px solid var(--g)}
.daftar .halaman{display:flex;gap:4px;flex-wrap:wrap;margin:0;padding:0;list-style:none}
.daftar .halaman a,.daftar .halaman span{display:inline-flex;min-width:34px;height:34px;align-items:center;justify-content:center;padding:0 8px;border:1px solid var(--g);border-radius:7px;color:var(--t);text-decoration:none;background:#fff}
.daftar .halaman a:hover{border-color:var(--h);color:var(--h)}
.daftar .halaman .aktif{background:var(--h);border-color:var(--h);color:#fff;font-weight:600}
.daftar .halaman .mati{color:#b5bfba;background:#f7f9f8}
.daftar .halaman .titik{border:0;background:none;min-width:16px}
@media (max-width:1199px){.daftar form.saring{grid-template-columns:repeat(3,1fr)}.daftar .tombol{grid-column:span 2}}
@media (max-width:991px){.daftar .ringkas{grid-template-columns:repeat(2,1fr)}}
@media (max-width:767px){
  .daftar form.saring{grid-template-columns:1fr 1fr}.daftar .cari-kol,.daftar .tombol,.daftar .pt-kol{grid-column:1/-1}
  .daftar .angka b{font-size:17px}
  .daftar thead{display:none}
  .daftar table,.daftar tbody,.daftar tr,.daftar td{display:block;width:100%}
  .daftar tbody tr{position:relative;padding:12px 14px;border-bottom:1px solid var(--g)}
  .daftar td{border:0;padding:2px 0}
  .daftar td.k-status{position:absolute;top:12px;right:14px;width:auto}
  .daftar td.k-total,.daftar td.k-anggota{display:inline-block;width:auto;margin-right:14px;text-align:left}
  .daftar td.k-aksi{display:none}
  .daftar td[data-label]:before{content:attr(data-label) ": ";color:var(--m);font-size:12px}
}
</style>
