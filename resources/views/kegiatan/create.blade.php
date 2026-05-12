<x-app-layout>
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Tambah Data Kegiatan</h5>
            <form action="{{ route('kegiatan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah WUS (Wanita Usia Subur)</label>
                    <input type="number" min="0" name="jumlah_wus" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah PUS (Pasangan Usia Subur)</label>
                    <input type="number" min="0" name="jumlah_pus" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Petugas Hadir</label>
                    <textarea name="kehadiran_petugas" class="form-control" rows="3" required placeholder="Contoh: Bidan Ani, Kader Siti"></textarea>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
