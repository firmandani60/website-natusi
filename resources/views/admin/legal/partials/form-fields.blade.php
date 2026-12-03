<div class="grid gap-4 sm:grid-cols-2">
  <label class="block text-xs font-bold text-slate-700">Nama dokumen
    <input name="title" required maxlength="180" placeholder="Contoh: Nomor Induk Berusaha" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
  </label>
  <label class="block text-xs font-bold text-slate-700">Instansi penerbit
    <input name="authority" required maxlength="120" placeholder="Nama instansi atau penerbit" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
  </label>
  <label class="block text-xs font-bold text-slate-700">Nomor dokumen
    <input name="number" required maxlength="150" placeholder="Nomor yang tertera di dokumen" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
  </label>
  <label class="block text-xs font-bold text-slate-700">Tanggal terbit
    <input name="issued_date" required maxlength="80" placeholder="Contoh: 12 Maret 2025" class="mt-1.5 min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-normal text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50">
  </label>
</div>
<label class="block text-xs font-bold text-slate-700">Keterangan
  <textarea name="detail" required maxlength="3000" rows="3" placeholder="Informasi ringkas yang membantu pengunjung mengenali dokumen." class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-sm font-normal text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-50"></textarea>
</label>
<label class="block rounded-xl border border-dashed border-blue-200 bg-blue-50/60 p-4 text-xs font-bold text-slate-700">File dokumen
  <span class="mt-1 block font-normal leading-relaxed text-slate-500">Format PDF, JPG, JPEG, PNG. Ukuran maksimum 10 MB.</span>
  <input name="document_file" required type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-3 block w-full text-xs font-normal text-slate-600 file:mr-3 file:min-h-10 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:font-bold file:text-blue-700 hover:file:bg-blue-100">
</label>
<div class="grid sm:grid-cols-2 gap-3">
  <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200 p-3.5 text-xs text-slate-700 transition hover:border-emerald-200 hover:bg-emerald-50/40">
    <input name="is_verified" value="1" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-200">
    <span><strong>Sudah ditinjau admin</strong><span class="mt-1 block leading-relaxed text-slate-500">Status review internal, bukan verifikasi pemerintah.</span></span>
  </label>
  <label class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-slate-200 p-3.5 text-xs text-slate-700 transition hover:border-blue-200 hover:bg-blue-50/40">
    <input name="is_public" value="1" type="checkbox" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-200">
    <span><strong>Publikasikan setelah disimpan</strong><span class="mt-1 block leading-relaxed text-slate-500">File dapat langsung dibuka oleh pengunjung.</span></span>
  </label>
</div>
