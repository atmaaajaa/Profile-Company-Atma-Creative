/* ==========================================================================
   ATMA CREATIVE - CONTACT FORM REAL-TIME VALIDATION (PHP POST COMPATIBLE)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  const contactForm = document.getElementById('consultation-form');
  const alertContainer = document.getElementById('form-alert-container');

  if (!contactForm) return;

  const fields = {
    name: {
      el: document.getElementById('input-name'),
      feedback: document.getElementById('name-feedback'),
      validate: (val) => {
        if (!val.trim()) return 'Nama lengkap wajib diisi.';
        if (val.trim().length < 3) return 'Nama minimal terdiri dari 3 karakter.';
        return '';
      }
    },
    email: {
      el: document.getElementById('input-email'),
      feedback: document.getElementById('email-feedback'),
      validate: (val) => {
        if (!val.trim()) return 'Email wajib diisi.';
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(val.trim())) return 'Format email tidak valid (contoh: nama@perusahaan.com).';
        return '';
      }
    },
    phone: {
      el: document.getElementById('input-phone'),
      feedback: document.getElementById('phone-feedback'),
      validate: (val) => {
        if (!val.trim()) return 'Nomor HP/WhatsApp wajib diisi.';
        const phoneRegex = /^(08|628|\+628)[0-9]{8,12}$/;
        const cleanVal = val.trim().replace(/[\s-]/g, '');
        if (!phoneRegex.test(cleanVal)) return 'Nomor HP tidak valid. Gunakan format 08xxxxxxxxxx (10-13 digit).';
        return '';
      }
    },
    service: {
      el: document.getElementById('input-service'),
      feedback: document.getElementById('service-feedback'),
      validate: (val) => {
        if (!val || val === '') return 'Silakan pilih layanan yang Anda minati.';
        return '';
      }
    },
    message: {
      el: document.getElementById('input-message'),
      feedback: document.getElementById('message-feedback'),
      validate: (val) => {
        if (!val.trim()) return 'Pesan konsultasi wajib diisi.';
        if (val.trim().length < 10) return 'Pesan minimal terdiri dari 10 karakter.';
        return '';
      }
    }
  };

  Object.keys(fields).forEach((key) => {
    const field = fields[key];
    if (!field.el) return;

    const validateField = () => {
      const errorMsg = field.validate(field.el.value);
      if (errorMsg) {
        field.el.classList.add('is-invalid');
        if (field.feedback) field.feedback.textContent = errorMsg;
        return false;
      }
      field.el.classList.remove('is-invalid');
      if (field.feedback) field.feedback.textContent = '';
      return true;
    };

    field.el.addEventListener('input', validateField);
    field.el.addEventListener('blur', validateField);
  });

  contactForm.addEventListener('submit', (e) => {
    let isValid = true;
    Object.keys(fields).forEach((key) => {
      const field = fields[key];
      if (!field.el) return;
      const errorMsg = field.validate(field.el.value);
      if (errorMsg) {
        field.el.classList.add('is-invalid');
        if (field.feedback) field.feedback.textContent = errorMsg;
        isValid = false;
      } else {
        field.el.classList.remove('is-invalid');
      }
    });

    if (!isValid) {
      e.preventDefault();
      if (alertContainer) {
        alertContainer.innerHTML = `
          <div class="alert alert-danger" role="alert" style="margin-bottom: 1.5rem;">
            <span>Mohon periksa kembali formulir Anda. Masih terdapat kolom yang belum diisi dengan benar.</span>
          </div>
        `;
        alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    }
    // If valid, form submits natively via POST to kontak.php (PDO MySQL)
  });
});
