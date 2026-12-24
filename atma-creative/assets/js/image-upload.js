/* ==========================================================================
   ATMA CREATIVE CMS - REUSABLE IMAGE UPLOAD DROPZONE COMPONENT
   Supports native PHP <form enctype="multipart/form-data"> ($_FILES) + Drag & Drop
   ========================================================================== */

(function (global) {
  function resolveAdminAssetSrc(src) {
    if (!src) return '';
    if (
      src.startsWith('data:') ||
      src.startsWith('blob:') ||
      src.startsWith('http://') ||
      src.startsWith('https://')
    ) {
      return src;
    }
    const clean = String(src).replace(/\\/g, '/').replace(/^(\.\/|\.\.\/)+/, '').replace(/^\/+/, '');
    const isInAdmin = /\/admin(\/|$)/i.test(window.location.pathname.replace(/\\/g, '/'));
    return isInAdmin ? '../' + clean : clean;
  }

  function formatBytes(bytes) {
    if (!bytes && bytes !== 0) return '';
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }

  class ImageUploadDropzone {
    constructor(target, options = {}) {
      this.root = typeof target === 'string' ? document.querySelector(target) : target;
      if (!this.root) return;

      this.options = {
        shape: options.shape === 'round' ? 'round' : 'rect',
        inputName: options.inputName || 'image_file',
        existingName: options.existingName || '',
        aspectLabel: options.aspectLabel || (options.shape === 'round' ? 'Rasio 1:1 (Foto Profil).' : 'Rekomendasi rasio 16:9 atau 4:3.'),
        maxSizeMB: options.maxSizeMB || 5,
        compact: Boolean(options.compact),
        onChange: typeof options.onChange === 'function' ? options.onChange : null
      };

      this.state = {
        dataUrl: '',
        name: '',
        sizeLabel: ''
      };

      this._render();
      this._bindEvents();
    }

    _render() {
      const thumbClass = this.options.shape === 'round' ? 'iud-thumb-wrap iud-thumb-wrap--round' : 'iud-thumb-wrap iud-thumb-wrap--rect';
      const gridClass = this.options.compact ? 'iud-grid iud-grid--compact' : 'iud-grid';
      const existingInputHtml = this.options.existingName
        ? `<input type="hidden" class="iud-existing-input" name="${this.options.existingName}" value="">`
        : '';

      this.root.innerHTML = `
        <input type="file" class="iud-file-input" name="${this.options.inputName}" accept="image/png,image/jpeg,image/webp" hidden>
        ${existingInputHtml}
        <div class="${gridClass}">
          <div class="iud-dropzone" role="button" tabindex="0" aria-label="Unggah file gambar">
            <div class="iud-dropzone-icon" aria-hidden="true">
              <svg width="${this.options.compact ? 26 : 32}" height="${this.options.compact ? 26 : 32}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"></path>
                <path d="M12 12v9"></path>
                <path d="m16 16-4-4-4 4"></path>
              </svg>
            </div>
            <p class="iud-dropzone-title">Tarik &amp; lepas file foto di sini, atau klik untuk memilih file</p>
            <p class="iud-dropzone-hint">PNG, JPG, JPEG, WEBP - Maks. ${this.options.maxSizeMB} MB${this.options.aspectLabel ? ' • ' + this.options.aspectLabel : ''}</p>
          </div>

          <div class="iud-preview-card">
            <div class="iud-preview-top">
              <div class="${thumbClass}">
                <img class="iud-preview-img" src="" alt="Preview gambar">
                <span class="iud-check-badge" title="Foto siap disimpan" aria-hidden="true">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </span>
              </div>
              <div class="iud-preview-meta">
                <span class="iud-file-name"></span>
                <span class="iud-file-size"></span>
              </div>
            </div>
            <button type="button" class="iud-remove-btn">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
              <span>Hapus / Ganti</span>
            </button>
          </div>
        </div>
        <div class="iud-error"></div>
      `;

      this.fileInput = this.root.querySelector('.iud-file-input');
      this.existingInput = this.root.querySelector('.iud-existing-input');
      this.grid = this.root.querySelector('.iud-grid');
      this.dropzone = this.root.querySelector('.iud-dropzone');
      this.previewImg = this.root.querySelector('.iud-preview-img');
      this.fileNameEl = this.root.querySelector('.iud-file-name');
      this.fileSizeEl = this.root.querySelector('.iud-file-size');
      this.removeBtn = this.root.querySelector('.iud-remove-btn');
      this.errorEl = this.root.querySelector('.iud-error');
    }

    _bindEvents() {
      this.dropzone.addEventListener('click', () => this.fileInput.click());
      this.dropzone.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          this.fileInput.click();
        }
      });

      this.fileInput.addEventListener('change', () => {
        if (this.fileInput.files && this.fileInput.files[0]) {
          this._handleFile(this.fileInput.files[0], false);
        }
      });

      ['dragenter', 'dragover'].forEach((evt) => {
        this.dropzone.addEventListener(evt, (e) => {
          e.preventDefault();
          e.stopPropagation();
          this.dropzone.classList.add('is-dragover');
        });
      });

      ['dragleave', 'drop'].forEach((evt) => {
        this.dropzone.addEventListener(evt, (e) => {
          e.preventDefault();
          e.stopPropagation();
          this.dropzone.classList.remove('is-dragover');
        });
      });

      this.dropzone.addEventListener('drop', (e) => {
        const files = e.dataTransfer && e.dataTransfer.files;
        if (files && files[0]) {
          this._handleFile(files[0], true);
        }
      });

      this.removeBtn.addEventListener('click', () => {
        this.clear();
        if (this.options.onChange) this.options.onChange(null);
      });
    }

    _handleFile(file, fromDrop) {
      const allowed = ['image/png', 'image/jpeg', 'image/webp'];
      if (!allowed.includes(file.type)) {
        this.setError('Format file harus PNG, JPG, JPEG, atau WEBP.');
        if (global.showAdminToast) global.showAdminToast('Format file tidak didukung.');
        this.fileInput.value = '';
        return;
      }

      const maxBytes = this.options.maxSizeMB * 1024 * 1024;
      if (file.size > maxBytes) {
        this.setError(`Ukuran file melebihi batas maksimal ${this.options.maxSizeMB} MB.`);
        if (global.showAdminToast) global.showAdminToast(`Ukuran file terlalu besar (maks. ${this.options.maxSizeMB} MB).`);
        this.fileInput.value = '';
        return;
      }

      if (fromDrop && typeof DataTransfer !== 'undefined') {
        const dt = new DataTransfer();
        dt.items.add(file);
        this.fileInput.files = dt.files;
      }

      const reader = new FileReader();
      reader.onload = (ev) => {
        this.setValue({
          src: ev.target.result,
          name: file.name,
          sizeLabel: formatBytes(file.size),
          preserveExisting: false
        });
        if (this.options.onChange) {
          this.options.onChange(this.getValue());
        }
      };
      reader.readAsDataURL(file);
    }

    setValue({ src, name, sizeLabel, preserveExisting = true } = {}) {
      if (!src) {
        this.clear();
        return;
      }
      this.state = {
        dataUrl: src,
        name: name || (!src.startsWith('data:') ? src.split('/').pop() : 'gambar_terunggah.png'),
        sizeLabel: sizeLabel || 'Aset tersimpan di server'
      };
      if (this.existingInput && preserveExisting && !src.startsWith('data:')) {
        this.existingInput.value = src;
      }
      this.previewImg.src = resolveAdminAssetSrc(src);
      this.fileNameEl.textContent = this.state.name;
      this.fileSizeEl.textContent = this.state.sizeLabel;
      this.grid.classList.add('has-file');
      this.clearError();
    }

    clear() {
      this.state = { dataUrl: '', name: '', sizeLabel: '' };
      if (this.fileInput) this.fileInput.value = '';
      if (this.existingInput) this.existingInput.value = '';
      if (this.previewImg) this.previewImg.src = '';
      if (this.grid) this.grid.classList.remove('has-file');
    }

    getValue() {
      if (!this.state.dataUrl && !(this.fileInput && this.fileInput.files && this.fileInput.files.length)) {
        return null;
      }
      return { ...this.state };
    }

    setError(msg) {
      this.errorEl.textContent = msg || '';
      this.errorEl.classList.toggle('show', Boolean(msg));
      this.dropzone.classList.toggle('is-invalid', Boolean(msg));
    }

    clearError() {
      this.setError('');
    }
  }

  ImageUploadDropzone.resolveSrc = resolveAdminAssetSrc;
  global.ImageUploadDropzone = ImageUploadDropzone;
})(window);
