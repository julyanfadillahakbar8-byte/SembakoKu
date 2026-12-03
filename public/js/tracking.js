(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    const resiSearchForm = document.getElementById('resiSearchForm');
    const resiSearchInput = document.getElementById('resiSearchInput');
    const trackingTimelineList = document.getElementById('trackingTimelineList');
    
    const courierProfileName = document.getElementById('courierProfileName');
    const courierProfileVehicle = document.getElementById('courierProfileVehicle');
    const podBox = document.getElementById('trackingPodBox');

    // 5-Step Stepper Items
    const steps = [
        document.getElementById('stepItem1'),
        document.getElementById('stepItem2'),
        document.getElementById('stepItem3'),
        document.getElementById('stepItem4'),
        document.getElementById('stepItem5')
    ];

    /* ==========================================================================
       1. LIVE MAP & TRACKING SIMULATOR (LEAFLET.JS)
       ========================================================================== */
    let map = null;
    let courierMarker = null;
    let warehouseMarker = null;
    let homeMarker = null;
    let routeLine = null;
    let simInterval = null;
    let simIndex = 0;
    let isSimulating = false;
    let simSpeedMultiplier = 1;
    let currentTrackedOrder = null;

    const shippingCfg = window.SEMBAKOKU_SHIPPING_CONFIG || {
      storeName: 'Toko SembakoKu (Malang)',
      storeLat: -7.979700,
      storeLng: 112.630400
    };

    // Kota Malang route coordinates (Gudang SembakoKu Kota Malang -> Area Lowokwaru / Soekarno-Hatta)
    const warehouseCoord = [Number(shippingCfg.storeLat), Number(shippingCfg.storeLng)];
    let destinationCoord = [-7.9535, 112.6160];

    let keyJunctions = [
      warehouseCoord,         // Toko & Gudang SembakoKu Kota Malang
      [-7.9758, 112.6295],    // Jl. Basuki Rahmat
      [-7.9710, 112.6288],    // Jl. Jaksa Agung Suprapto
      [-7.9660, 112.6265],    // Jl. Letjen Sutoyo
      [-7.9615, 112.6235],    // Jl. Ciliwung / Blimbing
      [-7.9575, 112.6195],    // Jl. Borobudur
      [-7.9535, 112.6160]     // Tujuan Pengantaran (Lowokwaru, Kota Malang)
    ];

    function generateSmoothWaypoints(points, stepsPerSegment = 8) {
      const waypoints = [];
      for (let i = 0; i < points.length - 1; i++) {
        const start = points[i];
        const end = points[i + 1];
        for (let s = 0; s < stepsPerSegment; s++) {
          const t = s / stepsPerSegment;
          waypoints.push([
            start[0] + (end[0] - start[0]) * t,
            start[1] + (end[1] - start[1]) * t
          ]);
        }
      }
      waypoints.push(points[points.length - 1]);
      return waypoints;
    }

    let simWaypoints = generateSmoothWaypoints(keyJunctions, 8);
    let totalSimSteps = simWaypoints.length;
    let totalDistanceKm = 3.8;
    let totalEtaMinutes = 12;

    function haversineKm(c1, c2) {
      const toRad = (d) => (d * Math.PI) / 180;
      const R = 6371.0;
      const dLat = toRad(c2[0] - c1[0]);
      const dLng = toRad(c2[1] - c1[1]);
      const a = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(c1[0])) * Math.cos(toRad(c2[0])) * (Math.sin(dLng / 2) ** 2);
      return Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 100) / 100;
    }

    function updateMapRouteForOrder(order) {
      if (!order) return;
      const destLat = parseFloat(order.shipping_lat);
      const destLng = parseFloat(order.shipping_lng);

      if (!isNaN(destLat) && !isNaN(destLng)) {
        destinationCoord = [destLat, destLng];
        const midLat = (warehouseCoord[0] + destinationCoord[0]) / 2;
        const midLng = (warehouseCoord[1] + destinationCoord[1]) / 2;
        keyJunctions = [warehouseCoord, [midLat, midLng], destinationCoord];
        simWaypoints = generateSmoothWaypoints(keyJunctions, 20);
        totalSimSteps = simWaypoints.length;

        const apiDist = parseFloat(order.shipping_distance_km);
        totalDistanceKm = !isNaN(apiDist) && apiDist > 0 ? apiDist : Math.max(0.5, haversineKm(warehouseCoord, destinationCoord));
        totalEtaMinutes = Math.max(5, Math.round(totalDistanceKm * 3.2));

        if (routeLine) routeLine.setLatLngs(keyJunctions);
        if (homeMarker) homeMarker.setLatLng(destinationCoord);
        if (courierMarker) courierMarker.setLatLng(warehouseCoord);
        if (map && routeLine) {
          map.fitBounds(routeLine.getBounds(), { padding: [40, 40], maxZoom: 15 });
        }

        const distEl = document.getElementById('simDistanceText');
        const etaEl = document.getElementById('simEtaText');
        if (distEl) distEl.textContent = `~${totalDistanceKm.toFixed(1)} km`;
        if (etaEl) etaEl.textContent = `~${totalEtaMinutes} menit`;
      }
    }

    function initSimulatorMap() {
      const mapContainer = document.getElementById('trackingMap');
      if (!mapContainer || typeof L === 'undefined') return;

      if (map) {
        try { map.remove(); } catch(e) {}
        map = null;
      }

      // Initialize Leaflet map centered on Malang
      const centerLat = (warehouseCoord[0] + destinationCoord[0]) / 2;
      const centerLng = (warehouseCoord[1] + destinationCoord[1]) / 2;
      map = L.map('trackingMap', {
        zoomControl: true,
        scrollWheelZoom: false
      }).setView([centerLat, centerLng], 14);

      // OpenStreetMap Tiles (Free, Reliable & Fast)
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
      }).addTo(map);

      // Draw Route Polyline
      routeLine = L.polyline(keyJunctions, {
        color: '#16a34a',
        weight: 5,
        opacity: 0.85,
        dashArray: '6, 8',
        lineCap: 'round',
        lineJoin: 'round'
      }).addTo(map);

      // Warehouse Marker
      const warehouseIcon = L.divIcon({
        className: 'custom-warehouse-pin',
        html: '🏢',
        iconSize: [34, 34],
        iconAnchor: [17, 17]
      });
      warehouseMarker = L.marker(warehouseCoord, { icon: warehouseIcon }).addTo(map)
        .bindPopup(`<strong>🏢 ${shippingCfg.storeName || 'Toko &amp; Gudang SembakoKu'}</strong><br>Pusat Distribusi Kota Malang`);

      // Home Marker
      const homeIcon = L.divIcon({
        className: 'custom-home-pin',
        html: '🏠',
        iconSize: [34, 34],
        iconAnchor: [17, 17]
      });
      homeMarker = L.marker(destinationCoord, { icon: homeIcon }).addTo(map)
        .bindPopup('<strong>🏠 Alamat Pengantaran</strong><br>Rumah Pembeli');

      // Courier Marker (Motorcycle)
      const courierIcon = L.divIcon({
        className: 'custom-courier-pin',
        html: '🛵',
        iconSize: [38, 38],
        iconAnchor: [19, 19]
      });
      courierMarker = L.marker(warehouseCoord, { icon: courierIcon, zIndexOffset: 1000 }).addTo(map)
        .bindPopup('<strong>🛵 Kurir SembakoExpress</strong><br>Budi Santoso — Honda Vario 125');

      map.fitBounds(routeLine.getBounds(), { padding: [40, 40] });
    }

    function startSimulation() {
      if (simIndex >= totalSimSteps - 1) {
        simIndex = 0;
      }

      isSimulating = true;
      const btnText = document.getElementById('btnStartSimText');
      if (btnText) btnText.textContent = 'Jeda';

      // Update stepper to Step 4 (Dalam Pengiriman)
      updateStepperForSimulation(4);

      if (simInterval) clearInterval(simInterval);

      const baseInterval = 175; // ms per step
      simInterval = setInterval(() => {
        if (simIndex < totalSimSteps - 1) {
          simIndex++;
          updateSimulationFrame();
        } else {
          finishSimulation();
        }
      }, baseInterval / simSpeedMultiplier);
    }

    function pauseSimulation() {
      isSimulating = false;
      if (simInterval) clearInterval(simInterval);
      const btnText = document.getElementById('btnStartSimText');
      if (btnText) btnText.textContent = 'Lanjutkan';

      const statusEl = document.getElementById('simStatusText');
      if (statusEl) statusEl.textContent = 'Simulasi pengantaran dijeda.';
    }

    function resetSimulation() {
      isSimulating = false;
      if (simInterval) clearInterval(simInterval);
      simIndex = 0;

      const btnText = document.getElementById('btnStartSimText');
      if (btnText) btnText.textContent = 'Mulai Simulasi';

      if (courierMarker) {
        courierMarker.setLatLng(warehouseCoord);
        if (map) map.panTo(warehouseCoord);
      }

      const statusEl = document.getElementById('simStatusText');
      const distEl = document.getElementById('simDistanceText');
      const speedEl = document.getElementById('simSpeedText');
      const etaEl = document.getElementById('simEtaText');

      if (statusEl) statusEl.textContent = 'Siap memulai perjalanan kurir.';
      if (distEl) distEl.textContent = `~${totalDistanceKm.toFixed(1)} km`;
      if (speedEl) speedEl.textContent = '0 km/jam';
      if (etaEl) etaEl.textContent = `~${totalEtaMinutes} menit`;

      updateStepperForSimulation(3);
      if (currentTrackedOrder) {
        updatePodBoxForOrder(currentTrackedOrder, false);
        if (podBox) podBox.style.display = 'flex';
      } else if (podBox) {
        podBox.style.display = 'none';
      }
    }

    function updateSimulationFrame() {
      const coord = simWaypoints[simIndex];
      if (courierMarker) {
        courierMarker.setLatLng(coord);
        // Pan smoothly every 6 steps to follow courier
        if (simIndex % 6 === 0 && map) {
          map.panTo(coord, { animate: true, duration: 0.5 });
        }
      }

      const progress = simIndex / (totalSimSteps - 1);
      const remainingDistance = Math.max(0, totalDistanceKm * (1 - progress));
      const remainingMinutes = Math.max(1, Math.round(totalEtaMinutes * (1 - progress)));
      const speedKmH = 34 + Math.floor(Math.sin(simIndex) * 6) + Math.floor(Math.random() * 4);

      const statusEl = document.getElementById('simStatusText');
      const distEl = document.getElementById('simDistanceText');
      const speedEl = document.getElementById('simSpeedText');
      const etaEl = document.getElementById('simEtaText');

      if (statusEl) {
        if (progress < 0.25) {
          statusEl.textContent = 'Kurir melaju meninggalkan Gudang Kota Malang...';
        } else if (progress < 0.75) {
          statusEl.textContent = 'Kurir dalam perjalanan melintasi jalur utama...';
        } else {
          statusEl.textContent = 'Kurir telah mendekati gang & alamat rumah penerima...';
        }
      }

      if (distEl) {
        if (remainingDistance < 1) {
          distEl.textContent = `${Math.round(remainingDistance * 1000)} meter`;
        } else {
          distEl.textContent = `${remainingDistance.toFixed(1)} km`;
        }
      }

      if (speedEl) speedEl.textContent = `${speedKmH} km/jam`;
      if (etaEl) etaEl.textContent = `~${remainingMinutes} menit`;
    }

    function finishSimulation() {
      isSimulating = false;
      if (simInterval) clearInterval(simInterval);

      const btnText = document.getElementById('btnStartSimText');
      if (btnText) btnText.textContent = 'Ulangi Simulasi';

      const statusEl = document.getElementById('simStatusText');
      const distEl = document.getElementById('simDistanceText');
      const speedEl = document.getElementById('simSpeedText');
      const etaEl = document.getElementById('simEtaText');

      if (statusEl) statusEl.textContent = '✅ Paket telah tiba & diterima di alamat tujuan!';
      if (distEl) distEl.textContent = '0 m (Tiba)';
      if (speedEl) speedEl.textContent = '0 km/jam';
      if (etaEl) etaEl.textContent = 'Tiba!';

      // Update stepper to Step 5 (Pesanan Diterima)
      updateStepperForSimulation(5);

      // Show POD matching actual order items & recipient
      updatePodBoxForOrder(currentTrackedOrder, true);
      if (podBox) podBox.style.display = 'flex';

      if (typeof window.showToast === 'function') {
        window.showToast('Simulasi selesai! Kurir telah tiba dan menyerahkan sembako.', 'success');
      }
    }

    function updatePodBoxForOrder(order, isSimulation = false) {
      const podImg = document.getElementById('trackingPodImage');
      const podWatermark = document.getElementById('trackingPodWatermark');
      const podTitle = document.getElementById('trackingPodTitle');
      const podDesc = document.getElementById('trackingPodDesc');

      const items = order && Array.isArray(order.items) ? order.items : [];
      const firstItem = items[0] || null;
      const productImg = (order && order.proof_of_delivery)
        || (firstItem && (firstItem.image_url || firstItem.image || firstItem.gambar || (firstItem.product && firstItem.product.image_url)))
        || '/images/logo.png';

      if (podImg) {
        podImg.src = productImg;
        podImg.alt = firstItem ? (firstItem.product_name || firstItem.name || 'Produk Pesanan') : 'Bukti Pengiriman Paket';
      }

      const rawDate = !isSimulation && order && (order.updated_at || order.created_at)
        ? new Date(order.updated_at || order.created_at)
        : new Date();
      if (podWatermark && !isNaN(rawDate.getTime())) {
        const dd = String(rawDate.getDate()).padStart(2, '0');
        const mm = String(rawDate.getMonth() + 1).padStart(2, '0');
        const yyyy = rawDate.getFullYear();
        const hh = String(rawDate.getHours()).padStart(2, '0');
        const min = String(rawDate.getMinutes()).padStart(2, '0');
        podWatermark.textContent = `${dd}/${mm}/${yyyy} ${hh}:${min}`;
      }

      const isCompleted = isSimulation || (order && String(order.order_status || '').toLowerCase().includes('selesai'));

      if (podTitle) {
        const titleSpan = podTitle.querySelector('span');
        const titleText = isSimulation
          ? 'Simulasi Serah Terima Paket (POD)'
          : (isCompleted ? 'Bukti Foto Pengiriman (POD Diterima)' : 'Bukti Rincian Paket Pengiriman');
        if (titleSpan) titleSpan.textContent = titleText;
      }

      if (podDesc) {
        const courierName = (order && order.courier_name) || 'Budi Santoso';
        const customerName = (order && order.customer_name) || 'Penerima';
        const orderStatus = (order && order.order_status) || 'Dalam Proses';
        const itemsSummary = items.length > 0
          ? items.map(it => `${it.product_name || it.name || (it.product ? it.product.name : 'Produk')} (${it.qty}x)`).join(', ')
          : 'Paket sembako pesanan Anda';
        const orderCode = order && (order.order_code || order.orderId) ? ` (${order.order_code || order.orderId})` : '';

        if (isCompleted) {
          podDesc.innerHTML = `Serah terima paket${orderCode}: <strong>${itemsSummary}</strong> oleh Kurir <strong>${courierName}</strong>. Penerima: <strong>${customerName}</strong>.`;
        } else {
          podDesc.innerHTML = `Barang pesanan${orderCode}: <strong>${itemsSummary}</strong>. Kurir: <strong>${courierName}</strong> • Penerima: <strong>${customerName}</strong> (Status: <strong>${orderStatus}</strong>).`;
        }
      }
    }

    function updateStepperForSimulation(stepNumber) {
      steps.forEach((step, idx) => {
        if (!step) return;
        step.classList.remove('step-passed', 'step-active');
        const timeEl = step.querySelector('.shopee-step-date');

        if (idx + 1 < stepNumber) {
          step.classList.add('step-passed');
          if (timeEl) timeEl.textContent = 'Selesai';
        } else if (idx + 1 === stepNumber) {
          step.classList.add('step-active');
          if (timeEl) timeEl.textContent = 'Sedang Berlangsung';
        } else {
          if (timeEl) timeEl.textContent = 'Menunggu';
        }
      });
    }

    // Attach simulator controls
    const btnStartSim = document.getElementById('btnStartSim');
    const btnResetSim = document.getElementById('btnResetSim');

    if (btnStartSim) {
      btnStartSim.addEventListener('click', function () {
        if (isSimulating) {
          pauseSimulation();
        } else {
          startSimulation();
        }
      });
    }

    if (btnResetSim) {
      btnResetSim.addEventListener('click', function () {
        resetSimulation();
      });
    }

    document.querySelectorAll('.speed-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.speed-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        simSpeedMultiplier = parseFloat(this.getAttribute('data-speed')) || 1;

        if (isSimulating) {
          clearInterval(simInterval);
          const baseInterval = 175;
          simInterval = setInterval(() => {
            if (simIndex < totalSimSteps - 1) {
              simIndex++;
              updateSimulationFrame();
            } else {
              finishSimulation();
            }
          }, baseInterval / simSpeedMultiplier);
        }
      });
    });

    /* ==========================================================================
       2. ORDER TRACKING DATA LOADER & RENDERER
       ========================================================================== */
    async function loadTracking(queryCode) {
      if (!queryCode) return;
      
      if (trackingTimelineList) {
        trackingTimelineList.innerHTML = '<p style="text-align:center;padding:16px;color:#64748b;">Memuat data tracking...</p>';
      }

      try {
        const res = await window.apiFetch(`/orders/tracking/${encodeURIComponent(queryCode)}`);
        const data = res.data;
        if (!data) throw new Error('Data tidak ditemukan');
        renderTracking(data);
      } catch (e) {
        if (trackingTimelineList) {
          trackingTimelineList.innerHTML = `<p style="text-align:center;color:#ef4444;padding:16px;">${e.message || 'Nomor resi atau pesanan tidak ditemukan di sistem.'}</p>`;
        }
        // Reset stepper
        steps.forEach(s => {
          if (s) {
            s.classList.remove('step-passed', 'step-active');
            const timeEl = s.querySelector('.shopee-step-date');
            if (timeEl) timeEl.textContent = 'Menunggu';
          }
        });
        if (podBox) podBox.style.display = 'none';
      }
    }

    function renderTracking(data) {
      const order = data.order || data;
      currentTrackedOrder = order;
      const checkpoints = data.checkpoints || [];

      // Render vertical timeline
      let history = [];
      if (checkpoints && checkpoints.length > 0) {
        history = checkpoints.map(cp => ({
          title: cp.title,
          desc: cp.desc,
          time: cp.time,
          active: cp.done
        }));
      } else if (order.timeline && order.timeline.length > 0) {
        history = order.timeline;
      } else {
        const orderDate = order.created_at ? new Date(order.created_at).toLocaleString('id-ID') : 'Baru saja';
        const updateDate = order.updated_at ? new Date(order.updated_at).toLocaleString('id-ID') : orderDate;
        const st = (order.order_status || order.status || '').toLowerCase();

        history.push({
          title: 'Pesanan Dibuat',
          desc: 'Pesanan telah berhasil dibuat dan tercatat di sistem SembakoKu.',
          time: orderDate,
          active: true
        });

        if (['dibayar', 'diproses', 'dikirim', 'selesai'].some(s => st.includes(s))) {
          history.push({
            title: 'Pembayaran Dikonfirmasi',
            desc: 'Pembayaran telah berhasil diverifikasi oleh sistem.',
            time: updateDate,
            active: true
          });
        }

        if (['diproses', 'dikirim', 'selesai'].some(s => st.includes(s))) {
          history.push({
            title: 'Sedang Dikemas di Gudang',
            desc: 'Tim toko sedang menyiapkan dan mengemas sembako pesanan Anda.',
            time: updateDate,
            active: true
          });
        }

        if (['dikirim', 'selesai'].some(s => st.includes(s))) {
          history.push({
            title: 'Dalam Perjalanan Menuju Alamat',
            desc: `Kurir ${order.courier_name || 'Budi Santoso'} sedang mengantarkan sembako ke lokasi Anda.`,
            time: updateDate,
            active: true
          });
        }

        if (st.includes('selesai')) {
          history.push({
            title: 'Pesanan Selesai / Telah Diterima',
            desc: 'Pesanan telah diterima oleh pelanggan dengan baik. Terima kasih!',
            time: updateDate,
            active: true
          });
        }
      }

      if (trackingTimelineList) {
        trackingTimelineList.innerHTML = history.map((h, i) => {
          const isLatest = i === history.length - 1;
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

      // Handle 5-Step Stepper
      const rawStatus = (order.order_status || order.status || 'Menunggu Pembayaran').toLowerCase();
      let currentStep = 1;
      if (rawStatus.includes('batal')) currentStep = 1;
      else if (rawStatus.includes('selesai')) currentStep = 5;
      else if (rawStatus.includes('kirim')) currentStep = 4;
      else if (rawStatus.includes('proses')) currentStep = 3;
      else if (rawStatus.includes('bayar')) currentStep = 2;

      updateStepperForSimulation(currentStep);

      // Populate Courier details
      if (courierProfileName) {
        courierProfileName.textContent = `${order.courier_name || 'Budi Santoso'} (${order.courier_service || 'Kurir SembakoExpress'})`;
      }
      if (courierProfileVehicle) {
        courierProfileVehicle.innerHTML = `
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18.5" cy="17.5" r="3.5"></circle><circle cx="5.5" cy="17.5" r="3.5"></circle><circle cx="15" cy="5" r="1"></circle><path d="M12 17.5V14l-3-3 4-3 2 3h2"></path></svg> 
          ${order.courier_vehicle || 'Honda Vario 125 — B 4821 SKA'} • ${order.courier_phone || '081298452211'}
        `;
      }

      // Proof of Delivery / Order Package Box (always show with real order items & status)
      if (podBox) {
        updatePodBoxForOrder(order, false);
        podBox.style.display = 'flex';
      }

      // Populate Address & Order Codes
      updateMapRouteForOrder(order);

      const addrEl = document.getElementById('trackingAddress');
      if (addrEl) {
        addrEl.textContent = order.shipping_address || 'Jl. Soekarno Hatta No. 21, Lowokwaru, Kota Malang';
      }

      const resiEl = document.getElementById('trackingResiCode');
      if (resiEl) {
        resiEl.textContent = order.tracking_number || order.resi || 'SBKX20260824001ID';
      }

      const orderIdEl = document.getElementById('trackingOrderIdCode');
      if (orderIdEl) {
        orderIdEl.textContent = '#' + (order.order_code || order.orderId || order.id || '');
      }

      // Populate Prices
      const subtotalEl = document.getElementById('trackingSubtotal');
      if (subtotalEl) {
        subtotalEl.textContent = 'Rp' + Number(order.subtotal || 0).toLocaleString('id-ID');
      }

      const shippingEl = document.getElementById('trackingShipping');
      if (shippingEl) {
        shippingEl.textContent = 'Rp' + Number(order.shipping_fee || 14000).toLocaleString('id-ID');
      }

      const totalEl = document.getElementById('trackingTotal');
      if (totalEl) {
        totalEl.textContent = 'Rp' + Number(order.grand_total || 0).toLocaleString('id-ID');
      }

      // Populate Items List
      const itemsListEl = document.getElementById('trackingItemsList');
      if (itemsListEl && order.items && Array.isArray(order.items) && order.items.length > 0) {
        itemsListEl.innerHTML = order.items.map(item => `
          <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:0.86rem;">
            <div>
              <span style="font-weight:600;color:#1e293b;">${item.product_name || (item.product ? item.product.name : 'Produk Sembako')}</span>
              <span style="color:#64748b;margin-left:6px;">x${item.qty}</span>
            </div>
            <strong style="color:#334155;">Rp${Number(item.subtotal || (item.price * item.qty)).toLocaleString('id-ID')}</strong>
          </div>
        `).join('');
      }

      // Copy Resi Button
      const btnCopyResi = document.getElementById('btnCopyResi');
      if (btnCopyResi && resiEl) {
        btnCopyResi.onclick = function () {
          navigator.clipboard.writeText(resiEl.textContent);
          if (typeof window.showToast === 'function') {
            window.showToast('Nomor resi berhasil disalin!');
          }
        };
      }

      // Contact Courier Button (WhatsApp)
      const btnContact = document.getElementById('btnContactCourier');
      if (btnContact) {
        btnContact.onclick = function () {
          const phone = (order.courier_phone || '081298452211').replace(/[^0-9]/g, '');
          const cleanPhone = phone.startsWith('0') ? '62' + phone.substring(1) : phone;
          const msg = encodeURIComponent(`Halo Kurir SembakoExpress (${order.courier_name || 'Budi'}), saya ingin menanyakan pesanan saya #${order.order_code || ''}`);
          window.open(`https://wa.me/${cleanPhone}?text=${msg}`, '_blank');
        };
      }

      // Confirm Received Button
      const btnTerima = document.getElementById('btnTerimaPesanan');
      if (btnTerima) {
        if (currentStep === 4 || rawStatus.includes('kirim')) {
          btnTerima.style.display = 'inline-flex';
          btnTerima.onclick = async function () {
            if (!confirm('Apakah Anda yakin pesanan sembako sudah diterima dengan baik?')) return;
            try {
              await window.apiFetch(`/admin/orders/${order.id}/status`, {
                method: 'PUT',
                body: JSON.stringify({ order_status: 'Selesai' })
              });
              if (typeof window.showToast === 'function') {
                window.showToast('Terima kasih! Pesanan telah selesai.', 'success');
              }
              loadTracking(order.order_code || order.tracking_number);
            } catch (e) {
              if (typeof window.showToast === 'function') {
                window.showToast(e.message || 'Gagal mengonfirmasi pesanan', 'error');
              }
            }
          };
        } else {
          btnTerima.style.display = 'none';
        }
      }

      // Re-initialize map if needed
      setTimeout(initSimulatorMap, 100);
    }

    // Attach search form event
    if (resiSearchForm) {
      resiSearchForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const val = resiSearchInput.value.trim();
        if (val) {
          const url = new URL(window.location);
          url.searchParams.set('order', val);
          window.history.pushState({}, '', url);
          loadTracking(val);
        }
      });
    }

    // Attach quick demo buttons
    document.querySelectorAll('.quick-resi-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const r = this.getAttribute('data-resi');
        if (resiSearchInput) resiSearchInput.value = r;
        loadTracking(r);
      });
    });

    // Check URL params on page load
    const params = new URLSearchParams(window.location.search);
    const orderQuery = params.get('order');
    if (orderQuery) {
      if (resiSearchInput) resiSearchInput.value = orderQuery;
      loadTracking(orderQuery);
    } else {
      // Default initial load with simulator map ready
      setTimeout(initSimulatorMap, 150);
    }
  });
})();
