document.addEventListener('DOMContentLoaded', async function () {
  var form = document.getElementById('formProfilSaya');
  if (!form) return;

  var nameInput = document.getElementById('profileName');
  var emailInput = document.getElementById('profileEmail');
  var phoneInput = document.getElementById('profilePhone');
  var addressInput = document.getElementById('profileAddress');
  var submitBtn = document.getElementById('btnSimpanProfil');

  // Load profile data into form fields
  async function loadFormProfile() {
    try {
        const res = await window.apiFetch('/profile');
        const user = res.data.user || res.data;
        if (nameInput) nameInput.value = user.name || '';
        if (emailInput) emailInput.value = user.email || '';
        if (phoneInput) phoneInput.value = user.phone || '';
        if (addressInput) addressInput.value = user.address || '';
        
        // Update user names on sidebar if any
        document.querySelectorAll('.profile-card h3').forEach(el => el.textContent = user.name);
    } catch(e) {
        if(e.status === 401) {
            window.location.href = '/login';
        }
    }
  }

  loadFormProfile();

  // Handle form submission
  form.addEventListener('submit', async function (e) {
    e.preventDefault();

    var nameVal = nameInput ? nameInput.value.trim() : '';
    var emailVal = emailInput ? emailInput.value.trim() : '';
    var phoneVal = phoneInput ? phoneInput.value.trim() : '';
    var addressVal = addressInput ? addressInput.value.trim() : '';

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Menyimpan...';
    }

    try {
        const res = await window.apiFetch('/profile', {
            method: 'PUT',
            body: JSON.stringify({
                name: nameVal,
                email: emailVal,
                phone: phoneVal,
                address: addressVal
            })
        });

        // Simpan versi string minimalis di localStorage untuk UI nav
        localStorage.setItem('sembakoku_user', JSON.stringify(res.data));

        if (submitBtn) {
            var originalHTML = 'Simpan Perubahan';
            submitBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="vertical-align: middle; margin-right: 4px;"><polyline points="20 6 9 17 4 12"></polyline></svg>Tersimpan!';
            submitBtn.style.backgroundColor = '#16A34A';

            setTimeout(function () {
                submitBtn.innerHTML = originalHTML;
                submitBtn.disabled = false;
                submitBtn.style.backgroundColor = '';
            }, 1800);
        }

        if (typeof window.showToast === 'function') {
            window.showToast('Profil berhasil diperbarui!');
        }
        
        document.querySelectorAll('.profile-card h3').forEach(el => el.textContent = res.data.name);

    } catch (err) {
        let errorMsg = err.message || 'Gagal menyimpan profil';
        if(err.errors) {
            const firstKey = Object.keys(err.errors)[0];
            errorMsg = err.errors[firstKey][0];
        }
        showToast(errorMsg, 'error');
        if (submitBtn) {
            submitBtn.textContent = 'Simpan Perubahan';
            submitBtn.disabled = false;
        }
    }
  });
});
