(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    const resiSearchForm = document.getElementById('resiSearchForm');
    const resiSearchInput = document.getElementById('resiSearchInput');
    const trackingTimelineList = document.getElementById('trackingTimelineList');
    
    const courierProfileName = document.getElementById('courierProfileName');
    const courierProfileVehicle = document.getElementById('courierProfileVehicle');
    const podBox = document.getElementById('trackingPodBox');

    // Steps
    const steps = [
        document.getElementById('stepItem1'),
        document.getElementById('stepItem2'),
        document.getElementById('stepItem3'),
        document.getElementById('stepItem4'),
        document.getElementById('stepItem5')
    ];

    async function loadTracking(queryCode) {
        if (!queryCode) return;
        
        // Show loading state
        if (trackingTimelineList) trackingTimelineList.innerHTML = '<p style="text-align:center;">Memuat data tracking...</p>';

        try {
            const res = await window.apiFetch(`/orders/tracking/${queryCode}`);
            const data = res.data;
            if(!data) throw new Error('Data tidak ditemukan');
            renderTracking(data);
        } catch(e) {
            if (trackingTimelineList) trackingTimelineList.innerHTML = `<p style="text-align:center;color:red;">${e.message || 'Resi atau pesanan tidak ditemukan.'}</p>`;
            // Reset stepper
            steps.forEach(s => {
                if(s) {
                    s.classList.remove('step-passed', 'step-active');
                    const timeEl = s.querySelector('.shopee-step-date');
                    if (timeEl) timeEl.textContent = 'Menunggu';
                }
            });
            if(podBox) podBox.style.display = 'none';
        }
    }

    function renderTracking(order) {
        // Render timeline
        let history = [];
        
        // Buat dummy timeline berdasarkan status pesanan jika backend tidak memberi array timeline
        if (order.timeline && order.timeline.length > 0) {
            history = order.timeline;
        } else {
            // Generate pseudo timeline from status
            history.push({
                title: 'Pesanan Dibuat',
                desc: 'Pesanan diterima oleh sistem.',
                time: new Date(order.created_at).toLocaleString('id-ID'),
                active: order.status === 'pending'
            });

            if (order.status === 'paid' || order.status === 'processing' || order.status === 'shipped' || order.status === 'completed') {
                history.push({
                    title: 'Pembayaran Dikonfirmasi',
                    desc: 'Pembayaran telah berhasil diverifikasi.',
                    time: new Date(order.updated_at).toLocaleString('id-ID'),
                    active: order.status === 'paid' || order.status === 'processing'
                });
            }

            if (order.status === 'shipped' || order.status === 'completed') {
                history.push({
                    title: 'Dalam Pengiriman',
                    desc: 'Kurir sedang mengantar pesanan Anda.',
                    time: new Date(order.updated_at).toLocaleString('id-ID'),
                    active: order.status === 'shipped'
                });
            }

            if (order.status === 'completed') {
                history.push({
                    title: 'Pesanan Selesai',
                    desc: 'Pesanan telah diterima oleh pelanggan.',
                    time: new Date(order.updated_at).toLocaleString('id-ID'),
                    active: true
                });
            }
            history.reverse();
        }

        if (trackingTimelineList) {
            trackingTimelineList.innerHTML = history.map((h, i) => {
                const isLatest = i === 0;
                return `
                  <div class="timeline-item">
                    <div class="timeline-icon ${isLatest ? 'timeline-icon-latest' : ''}"></div>
                    <div class="timeline-content ${isLatest ? 'timeline-content-latest' : ''}">
                      <div class="timeline-title">${h.title}</div>
                      <div class="timeline-desc">${h.desc}</div>
                      <div class="timeline-time">${h.time}</div>
                    </div>
                  </div>
                `;
            }).join('');
        }

        // Handle Stepper
        const statusMap = {
            'pending': 1,
            'paid': 2,
            'processing': 3,
            'shipped': 4,
            'completed': 5
        };
        let currentStep = statusMap[order.status] || 1;
        if(order.status === 'cancelled') currentStep = 1;

        steps.forEach((step, idx) => {
            if(!step) return;
            step.classList.remove('step-passed', 'step-active');
            const timeEl = step.querySelector('.shopee-step-date');
            
            if (idx + 1 < currentStep) {
                step.classList.add('step-passed');
                if (timeEl) timeEl.textContent = 'Selesai';
            } else if (idx + 1 === currentStep) {
                step.classList.add('step-active');
                if (timeEl) timeEl.textContent = 'Sedang Berlangsung';
            } else {
                if (timeEl) timeEl.textContent = 'Menunggu';
            }
        });

        // Courier
        if (courierProfileName) courierProfileName.textContent = (order.courier || 'Kurir Internal') + ' - ' + (order.courier_name || 'Budi Santoso');
        if (courierProfileVehicle) {
            courierProfileVehicle.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18.5" cy="17.5" r="3.5"></circle><circle cx="5.5" cy="17.5" r="3.5"></circle><circle cx="15" cy="5" r="1"></circle><path d="M12 17.5V14l-3-3 4-3 2 3h2"></path></svg> 
            ${order.courier_phone || '08xxxxxxx'}`;
        }
        
        // POD
        if (order.status === 'completed') {
            if (podBox) podBox.style.display = 'flex';
        } else {
            if (podBox) podBox.style.display = 'none';
        }
    }

    if (resiSearchForm) {
        resiSearchForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const val = resiSearchInput.value.trim();
            if (val) {
                // Update URL params without refreshing
                const url = new URL(window.location);
                url.searchParams.set('order', val);
                window.history.pushState({}, '', url);
                loadTracking(val);
            }
        });
    }

    document.querySelectorAll('.quick-resi-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const r = this.getAttribute('data-resi');
            if (resiSearchInput) resiSearchInput.value = r;
            loadTracking(r);
        });
    });

    // Check URL params
    const params = new URLSearchParams(window.location.search);
    const orderQuery = params.get('order');
    if (orderQuery) {
        if(resiSearchInput) resiSearchInput.value = orderQuery;
        loadTracking(orderQuery);
    }
  });

})();
