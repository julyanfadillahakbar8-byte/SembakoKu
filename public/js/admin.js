// Admin Route & Auth Guard
(function guardAdminPage() {
  const token = localStorage.getItem('sembakoku_token');
  let role = localStorage.getItem('sembakoku_role');
  if (!role) {
    try {
      const user = JSON.parse(localStorage.getItem('sembakoku_user'));
      if (user && user.role) role = user.role;
    } catch(e) {}
  }
  if (!token) {
    window.location.replace('/login?error=' + encodeURIComponent('Silakan login terlebih dahulu untuk mengakses halaman Admin.'));
    return;
  }
  if (role && role !== 'admin') {
    window.location.replace('/?error=' + encodeURIComponent('Akses ditolak. Halaman khusus Administrator.'));
    return;
  }
})();

function initAdmin() {
  /* ---------- 8. MODAL (admin: tambah produk, update stok, dsb) ---------- */
  document.querySelectorAll('[data-open-modal]').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      var target = document.getElementById(trigger.getAttribute('data-open-modal'));
      if (target) target.classList.add('is-open');
    });
  });
  document.querySelectorAll('[data-close-modal]').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      var overlay = trigger.closest('.modal-overlay');
      if (overlay) overlay.classList.remove('is-open');
    });
  });
  document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) overlay.classList.remove('is-open');
    });
  });

  /* ---------- DYNAMIC TABLE ENGINE ---------- */
  const tableWraps = document.querySelectorAll('.data-table-wrap');
  tableWraps.forEach(wrap => {
    const table = wrap.querySelector('.data-table');
    if (!table || table.hasAttribute('data-custom-engine')) return;
    const tbody = table.querySelector('tbody');
    if (!tbody || tbody.id === 'adminProductTable' || tbody.id === 'adminStockTable' || tbody.id === 'adminOrderTable' || tbody.id === 'tableBody' || tbody.id === 'adminReviewsTable') return;
    
    // Fill empty action buttons with default icons
    tbody.querySelectorAll('.table-actions button').forEach(btn => {
       if (!btn.innerHTML.trim() && !btn.querySelector('svg') && !btn.querySelector('img')) {
           if (btn.classList.contains('danger')) btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>';
           else btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>';
       }
    });

    const allRows = Array.from(tbody.querySelectorAll('tr'));
    if (allRows.length === 0) return;

    let filteredRows = [...allRows];
    let currentPage = 1;

    const mainArea = wrap.closest('.admin-main');
    if (!mainArea) return;
    
    const searchInput = mainArea.querySelector('.search-box input');
    const filterSelect = mainArea.querySelector('.filter-bar select');
    const filterPills = mainArea.querySelectorAll('.pill-tab');
    
    let paginationContainer = mainArea.querySelector('.pagination');
    let itemsPerPage = allRows.length; // Default to all if no pagination container
    if (paginationContainer) {
       itemsPerPage = Math.max(2, Math.floor(allRows.length / 2));
    }

    let activePillText = '';
    if (filterPills.length > 0) {
      filterPills.forEach(pill => {
        pill.addEventListener('click', (e) => {
          filterPills.forEach(p => p.classList.remove('active'));
          pill.classList.add('active');
          activePillText = pill.innerText;
          currentPage = 1;
          renderTable();
        });
      });
    }

    if (searchInput) {
      searchInput.addEventListener('input', () => { currentPage = 1; renderTable(); });
    }
    if (filterSelect) {
      filterSelect.addEventListener('change', () => { currentPage = 1; renderTable(); });
    }

    function renderTable() {
      const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
      const selectVal = filterSelect ? filterSelect.value.toLowerCase() : '';
      const pillVal = activePillText.toLowerCase();
      
      filteredRows = allRows.filter(row => {
        if (!row.parentElement) return false;
        const text = row.innerText.toLowerCase();
        let matchesSearch = text.includes(searchTerm);
        
        let matchesSelect = true;
        if (selectVal && selectVal !== 'semua' && !selectVal.includes('semua rating') && !selectVal.includes('semua kategori')) {
            const rating = row.getAttribute('data-rating');
            if (rating) {
               if (selectVal.includes('5')) matchesSelect = (rating === '5');
               else if (selectVal.includes('4')) matchesSelect = (rating === '4');
               else if (selectVal.includes('3')) matchesSelect = (rating <= '3');
            } else {
               matchesSelect = text.includes(selectVal.split(' ')[0]);
            }
        }
        
        return matchesSearch && matchesSelect;
      });

      const totalPages = Math.ceil(filteredRows.length / itemsPerPage) || 1;
      if (currentPage > totalPages) currentPage = totalPages;
      if (currentPage < 1) currentPage = 1;

      allRows.forEach(r => { if(r.parentElement) r.style.display = 'none'; });

      const startIdx = (currentPage - 1) * itemsPerPage;
      const pageRows = filteredRows.slice(startIdx, startIdx + itemsPerPage);
      pageRows.forEach(r => r.style.display = '');

      if (paginationContainer) {
        paginationContainer.innerHTML = '';
        const prevBtn = document.createElement('button');
        prevBtn.innerHTML = '‹';
        prevBtn.onclick = () => { if(currentPage > 1) { currentPage--; renderTable(); } };
        paginationContainer.appendChild(prevBtn);

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.innerText = i;
          if (i === currentPage) btn.classList.add('active');
          btn.onclick = () => { currentPage = i; renderTable(); };
          paginationContainer.appendChild(btn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.innerHTML = '›';
        nextBtn.onclick = () => { if(currentPage < totalPages) { currentPage++; renderTable(); } };
        paginationContainer.appendChild(nextBtn);
      }
    }

    tbody.addEventListener('click', (e) => {
      const btn = e.target.closest('.table-actions button');
      if (btn) {
        const row = btn.closest('tr');
        if (btn.classList.contains('danger') || (btn.innerHTML.includes('<svg') && btn.innerHTML.includes('polyline points="3 6'))) {
          if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            row.remove();
            renderTable();
          }
        } else if (btn.title === "Balas Ulasan" || (btn.innerHTML.includes('<svg') && btn.innerHTML.includes('path d="M21 15a2 2'))) {
           const reply = prompt('Ketik balasan Anda:');
           if (reply !== null && reply.trim() !== '') {
             const badge = row.querySelector('.stock-badge');
             if (badge) {
               badge.className = 'stock-badge stock-aman';
               badge.innerText = 'Ditampilkan';
             }
             alert('Balasan berhasil dikirim!');
           }
        } else {
          const editModalId = btn.getAttribute('data-open-modal');
          if (editModalId === 'modalDetailPesanan') {
            const cells = row.querySelectorAll('td');
            if (cells.length >= 6) {
              const orderId = cells[0].textContent.trim();
              const customer = cells[1].textContent.trim();
              const date = cells[2].textContent.trim();
              const total = cells[3].textContent.trim();
              const payment = cells[4].textContent.trim();
              const status = cells[5].textContent.trim();

              const orderIdEl = document.getElementById('adminModalOrderId');
              const customerEl = document.getElementById('adminModalCustomer');
              const resiEl = document.getElementById('adminModalResi');
              const dateEl = document.getElementById('adminModalDate');
              const paymentEl = document.getElementById('adminModalPayment');
              const totalEl = document.getElementById('adminModalTotal');
              const statusSelect = document.getElementById('adminOrderStatusSelect');
              const btnLacak = document.getElementById('adminBtnLacakPreview');

              const cleanResi = 'SBKX' + orderId.replace(/[^a-zA-Z0-9]/g, '') + 'ID';

              if (orderIdEl) orderIdEl.textContent = orderId;
              if (customerEl) customerEl.textContent = customer;
              if (resiEl) resiEl.textContent = cleanResi;
              if (dateEl) dateEl.textContent = date;
              if (paymentEl) paymentEl.textContent = payment;
              if (totalEl) totalEl.textContent = total;

              if (statusSelect) {
                for (let i = 0; i < statusSelect.options.length; i++) {
                  if (statusSelect.options[i].value.toLowerCase().includes(status.toLowerCase())) {
                    statusSelect.selectedIndex = i;
                    break;
                  }
                }
              }

              if (btnLacak) {
                btnLacak.href = '/lacak-pesanan?order_id=' + encodeURIComponent(orderId);
              }

              // Store currently active row for saving
              window.__activeAdminOrderRow = row;
              window.__activeAdminOrderId = orderId;
            }
          } else if (!editModalId) {
             alert('Simulasi: Form Edit/Detail Data Dibuka');
          }
        }
      }
    });

    renderTable();
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initAdmin);
} else {
  initAdmin();
}

  // Admin Save Status Handler (moved to api fetch logic)

