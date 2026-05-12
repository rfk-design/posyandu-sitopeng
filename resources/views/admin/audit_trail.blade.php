<x-app-layout>
    <div class="header-glass shadow-sm">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="bg-danger bg-opacity-10 text-danger rounded-4 d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px;">
                    <i class="fa-solid fa-shield-halved fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-800 text-dark mb-0">Audit Trail (Log Aktivitas)</h4>
                    <p class="text-gray-500 mb-0 small">Pantau aktivitas setiap kader dan administrator untuk menjaga keamanan data.</p>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <form id="form-clear-logs" action="{{ route('admin.audit-trail.clear') }}" method="POST">
                    @csrf
                    <button type="button" class="btn btn-outline-danger btn-pill fw-bold" onclick="confirmClearLogs()">
                        <i class="fa-solid fa-broom me-2"></i> Bersihkan Log Lama (> 6 Bulan)
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmClearLogs() {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Semua data log aktivitas yang berusia lebih dari 6 bulan akan dihapus permanen. Tindakan ini tidak dapat dibatalkan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Bersihkan!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-clear-logs').submit();
                }
            })
        }
    </script>
    @endpush

    <div class="mb-5 mt-4">
        @forelse($logs as $log)
            <div class="card card-data border-0 shadow-sm rounded-4 mb-3 overflow-hidden border-start {{ $log->user->role === 'admin' ? 'border-danger' : 'border-success' }} border-4">
                <div class="card-body p-0">
                    <div class="d-flex align-items-stretch">
                        <!-- Sisi Kiri (Waktu) -->
                        <div class="bg-light d-flex flex-column align-items-center justify-content-center px-3 text-dark border-end" style="min-width: 90px;">
                            <div class="fw-bold small">{{ $log->created_at->format('d/m/Y') }}</div>
                            <div class="smaller text-muted mt-1">{{ $log->created_at->format('H:i:s') }}</div>
                        </div>
                        
                        <!-- Sisi Tengah (Aktivitas) -->
                        <div class="p-3 flex-grow-1">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; font-size: 0.7rem;">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <span class="fw-bold text-dark small">{{ $log->user->nama_lengkap }}</span>
                                        <span class="badge {{ $log->user->role === 'admin' ? 'bg-soft-danger text-danger' : 'bg-soft-success text-success' }} ms-2" style="font-size: 0.6rem;">
                                            {{ $log->user->role === 'admin' ? 'Admin' : 'Kader' }}
                                        </span>
                                    </div>
                                    <p class="mb-0 text-dark small fw-500 audit-activity-text">{{ $log->activity }}</p>
                                </div>
                                
                                <div class="col-md-4 mt-3 mt-md-0 border-start-md ps-md-4 text-muted">
                                    <small class="d-block smaller text-uppercase fw-bold opacity-50 mb-1">Metadata Keamanan</small>
                                    <code class="smaller text-muted bg-light px-2 py-1 rounded">IP: {{ $log->ip_address }}</code>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted bg-white rounded-4 shadow-sm border">
                <i class="fa-solid fa-shield-slash fs-1 d-block mb-3 opacity-25"></i>
                Belum ada aktivitas yang tercatat.
            </div>
        @endforelse

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>
