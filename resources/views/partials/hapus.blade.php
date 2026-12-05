<div class="modal fade" id="hapus" tabindex="-1"><div class="modal-dialog"><form method="POST" class="modal-content" id="formHapus">@csrf @method('DELETE')
  <div class="modal-header"><h5 class="modal-title">Konfirmasi Hapus</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">Yakin ingin menghapus data ini?</div>
  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Hapus</button></div>
</form></div></div>
@push('scripts')
<script>document.getElementById('hapus').addEventListener('show.bs.modal', e => document.getElementById('formHapus').action = e.relatedTarget.dataset.action);</script>
@endpush
