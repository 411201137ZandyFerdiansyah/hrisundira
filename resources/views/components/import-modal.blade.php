@props([
    'title' => 'Import Data',
    'routeImport' => '#',
    'routeTemplate' => '#',
    'templateName' => 'Template',
    'maxSize' => 10,
    'acceptedFormats' => '.xlsx,.xls',
    'module' => 'data'
])

<!-- Standardized Import Modal -->
<div class="modal fade" id="importModal{{ $module }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
            <!-- Header -->
            <div class="modal-header py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                <h6 class="modal-title fw-bold text-white mb-0">
                    <i class="fa-solid fa-file-import me-2"></i>{{ $title }}
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-4">
                <!-- Instructions -->
                <div class="alert alert-info py-2 mb-3" style="font-size: 0.85rem; border-radius: 8px;">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    <strong>Cara Import:</strong>
                    <ol class="mb-0 mt-1 ps-3">
                        <li>Download template {{ $templateName }}</li>
                        <li>Isi data di Excel/Google Sheets</li>
                        <li>Upload file yang sudah diisi</li>
                        <li>Data yang sudah ada akan di-update, data baru akan di-insert</li>
                    </ol>
                </div>

                <!-- Download Template Section -->
                <div class="mb-3 p-3 rounded" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px;">
                    <div class="fw-semibold small mb-2 text-success">
                        <i class="fa-solid fa-download me-1"></i>Langkah 1: Download Template {{ $templateName }}
                    </div>
                    <a href="{{ $routeTemplate }}" target="_blank" class="btn btn-success btn-sm w-100">
                        <i class="fa-solid fa-file-excel me-1"></i>Download Template {{ $templateName }}
                    </a>
                    <div class="mt-2 text-muted" style="font-size: 0.78rem;">
                        Format: {{ $acceptedFormats }} | Maksimal: {{ $maxSize }} MB
                    </div>
                </div>

                <!-- Upload Section -->
                <div class="p-3 rounded" style="background: #faf5ff; border: 1px solid #ddd6fe; border-radius: 8px;">
                    <div class="fw-semibold small mb-2" style="color: #7c3aed;">
                        <i class="fa-solid fa-upload me-1"></i>Langkah 2: Upload File
                    </div>
                    
                    <!-- Drag & Drop Area -->
                    <div id="dropzone{{ $module }}" class="dropzone-area p-4 text-center rounded mb-3" 
                         style="border: 2px dashed #ddd6fe; background: white; cursor: pointer; transition: all 0.3s ease;">
                        <i class="fa-solid fa-cloud-arrow-up fa-2x mb-2" style="color: #7c3aed;"></i>
                        <p class="mb-0 small text-muted">
                            Drag & drop file di sini atau <span class="text-primary fw-semibold">klik untuk memilih</span>
                        </p>
                        <input type="file" name="file" id="fileInput{{ $module }}" class="d-none" 
                               accept="{{ $acceptedFormats }}" required>
                    </div>

                    <!-- Selected File Info -->
                    <div id="fileInfo{{ $module }}" class="d-none mb-2 p-2 rounded" style="background: #e0e7ff;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-file-excel text-success me-2"></i>
                                <span id="fileName{{ $module }}" class="small fw-semibold"></span>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile{{ $module }}()">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div id="fileSize{{ $module }}" class="small text-muted mt-1"></div>
                    </div>

                    <!-- Validation Info -->
                    <div class="p-2 rounded mb-3" style="background: #fef9c3; border: 1px solid #fde047; font-size: 0.78rem;">
                        <strong>Format yang diterima:</strong> {{ $acceptedFormats }}<br>
                        <strong>Ukuran maksimal:</strong> {{ $maxSize }} MB
                    </div>

                    <!-- Progress Bar -->
                    <div id="progressContainer{{ $module }}" class="d-none mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small text-muted" id="progressText{{ $module }}">Uploading...</span>
                            <span class="small fw-semibold" id="progressPercent{{ $module }}">0%</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 4px;">
                            <div id="progressBar{{ $module }}" class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" style="width: 0%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div id="previewContainer{{ $module }}" class="d-none mb-3">
                        <div class="fw-semibold small mb-2">
                            <i class="fa-solid fa-eye me-1"></i>Preview Data (Max 20 Baris)
                        </div>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-bordered" id="previewTable{{ $module }}">
                                <thead id="previewHeader{{ $module }}"></thead>
                                <tbody id="previewBody{{ $module }}"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Import Form -->
                    <form id="importForm{{ $module }}" action="{{ $routeImport }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file" id="fileInputHidden{{ $module }}" class="d-none" required>
                    </form>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer py-3" style="border-top: 1px solid #e5e7eb;">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark me-1"></i>Batal
                </button>
                <button type="button" id="importBtn{{ $module }}" class="btn btn-primary btn-sm" 
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;" disabled>
                    <i class="fa-solid fa-file-import me-1"></i>Import
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Import Modal Script for {{ $module }}
(function() {
    const dropzone = document.getElementById('dropzone{{ $module }}');
    const fileInput = document.getElementById('fileInput{{ $module }}');
    const fileInputHidden = document.getElementById('fileInputHidden{{ $module }}');
    const fileInfo = document.getElementById('fileInfo{{ $module }}');
    const fileName = document.getElementById('fileName{{ $module }}');
    const fileSize = document.getElementById('fileSize{{ $module }}');
    const importBtn = document.getElementById('importBtn{{ $module }}');
    const importForm = document.getElementById('importForm{{ $module }}');
    const progressContainer = document.getElementById('progressContainer{{ $module }}');
    const progressBar = document.getElementById('progressBar{{ $module }}');
    const progressText = document.getElementById('progressText{{ $module }}');
    const progressPercent = document.getElementById('progressPercent{{ $module }}');
    const previewContainer = document.getElementById('previewContainer{{ $module }}');
    const previewHeader = document.getElementById('previewHeader{{ $module }}');
    const previewBody = document.getElementById('previewBody{{ $module }}');

    let selectedFile = null;

    // Drag & Drop handlers
    dropzone.addEventListener('click', () => fileInput.click());
    
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '#667eea';
        dropzone.style.background = '#f8f9ff';
    });

    dropzone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '#ddd6fe';
        dropzone.style.background = 'white';
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '#ddd6fe';
        dropzone.style.background = 'white';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFile(e.target.files[0]);
        }
    });

    function handleFile(file) {
        // Validate file type
        const validFormats = ['{{ $acceptedFormats }}'];
        const fileExt = '.' + file.name.split('.').pop().toLowerCase();
        
        if (!validFormats.includes(fileExt)) {
            Swal.fire({
                icon: 'error',
                title: 'Format File Tidak Valid',
                text: 'Format yang diterima: {{ $acceptedFormats }}',
                confirmButtonColor: '#667eea'
            });
            return;
        }

        // Validate file size ({{ $maxSize }} MB = {{ $maxSize * 1024 * 1024 }} bytes)
        const maxSize = {{ $maxSize * 1024 * 1024 }};
        if (file.size > maxSize) {
            Swal.fire({
                icon: 'error',
                title: 'Ukuran File Terlalu Besar',
                text: 'Ukuran maksimal: {{ $maxSize }} MB',
                confirmButtonColor: '#667eea'
            });
            return;
        }

        selectedFile = file;
        
        // Show file info
        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        fileInfo.classList.remove('d-none');
        dropzone.classList.add('d-none');
        
        // Copy to hidden input
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInputHidden.files = dataTransfer.files;
        
        // Enable import button
        importBtn.disabled = false;
        
        // Preview file
        previewFile(file);
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function clearFile{{ $module }}() {
        selectedFile = null;
        fileInput.value = '';
        fileInputHidden.value = '';
        fileInfo.classList.add('d-none');
        dropzone.classList.remove('d-none');
        importBtn.disabled = true;
        previewContainer.classList.add('d-none');
    }

    function previewFile(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const data = new Uint8Array(e.target.result);
            const workbook = XLSX.read(data, { type: 'array' });
            const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
            const jsonData = XLSX.utils.sheet_to_json(firstSheet, { header: 1 });
            
            if (jsonData.length > 0) {
                // Show header
                const header = jsonData[0];
                let headerHtml = '<tr>';
                header.forEach(h => {
                    headerHtml += `<th class="small bg-light">${h || ''}</th>`;
                });
                headerHtml += '</tr>';
                previewHeader.innerHTML = headerHtml;
                
                // Show data (max 20 rows)
                const rows = jsonData.slice(1, 21);
                let bodyHtml = '';
                rows.forEach((row, index) => {
                    bodyHtml += '<tr>';
                    row.forEach((cell, cellIndex) => {
                        bodyHtml += `<td class="small">${cell || ''}</td>`;
                    });
                    bodyHtml += '</tr>';
                });
                previewBody.innerHTML = bodyHtml;
                
                previewContainer.classList.remove('d-none');
            }
        };
        reader.readAsArrayBuffer(file);
    }

    // Import button click
    importBtn.addEventListener('click', function() {
        if (!selectedFile) return;
        
        // Show progress
        progressContainer.classList.remove('d-none');
        importBtn.disabled = true;
        
        // Simulate progress
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress > 90) progress = 90;
            
            progressBar.style.width = progress + '%';
            progressPercent.textContent = Math.round(progress) + '%';
            
            if (progress >= 90) {
                clearInterval(interval);
                progressText.textContent = 'Import sedang diproses...';
            }
        }, 200);
        
        // Submit form
        const formData = new FormData(importForm);
        
        fetch(importForm.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            clearInterval(interval);
            progressBar.style.width = '100%';
            progressPercent.textContent = '100%';
            progressText.textContent = 'Selesai!';
            
            setTimeout(() => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Import Berhasil',
                        text: data.message || 'Data berhasil diimport.',
                        confirmButtonColor: '#667eea'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Import Gagal',
                        text: data.message || 'Terjadi kesalahan saat import.',
                        confirmButtonColor: '#667eea'
                    });
                    
                    // Show error download button if available
                    if (data.error_log) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Sebagian Data Gagal',
                            html: data.message + '<br><br><a href="' + data.error_log + '" class="btn btn-warning btn-sm mt-2"><i class="fa-solid fa-download me-1"></i>Download Error Log</a>',
                            confirmButtonColor: '#667eea'
                        });
                    }
                }
                
                // Reset
                progressContainer.classList.add('d-none');
                importBtn.disabled = false;
                clearFile{{ $module }}();
                bootstrap.Modal.getInstance(document.getElementById('importModal{{ $module }}')).hide();
            }, 500);
        })
        .catch(error => {
            clearInterval(interval);
            progressContainer.classList.add('d-none');
            importBtn.disabled = false;
            
            Swal.fire({
                icon: 'error',
                title: 'Import Gagal',
                text: 'Terjadi kesalahan jaringan. Silakan coba lagi.',
                confirmButtonColor: '#667eea'
            });
        });
    });

    // Reset modal on close
    document.getElementById('importModal{{ $module }}').addEventListener('hidden.bs.modal', function() {
        clearFile{{ $module }}();
    });
})();
</script>
@endpush
