/**
 * KickDropShoe MIS - Full Interactive Engine
 * Responsive Mobile Support + 100% Desktop Master-Detail Engine
 */

const ordersData = {
    '#0881': {
        title: 'Detail Pesanan #0881',
        subtitle: 'Budi Santoso • 08123456789',
        dateIn: '17 Okt 2026',
        statusPay: '<span class="font-extrabold text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded text-[10px]">LUNAS – QRIS</span>',
        dropPoint: 'Oro-oro Dowo',
        dateOut: 'Belum selesai',
        status: 'Sedang Diproses',
        items: `
            <div class="p-4 border border-slate-200 rounded-2xl flex justify-between items-center bg-white">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-slate-200"><i class="fas fa-camera text-lg"></i></div>
                    <div><h5 class="font-extrabold text-slate-900 text-sm">Sepatu Nike Air Max <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded ml-1">Putih</span></h5><div class="text-xs text-slate-500 space-y-0.5 mt-1 font-medium"><p><i class="fas fa-check text-yellow-600 mr-1"></i> Basic & White Shoes (30K)</p><p><i class="fas fa-check text-yellow-600 mr-1"></i> Unyellowing (30K)</p><p><i class="fas fa-bolt text-blue-500 mr-1"></i> Express (+10K)</p></div></div>
                </div>
                <span class="font-black text-slate-900 text-sm">Rp 70.000</span>
            </div>
            <div class="p-4 border border-slate-200 rounded-2xl flex justify-between items-center bg-white">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-slate-200"><i class="fas fa-upload text-sm"></i></div>
                    <div><h5 class="font-extrabold text-slate-900 text-sm">Tas Coach <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded ml-1">Hitam</span></h5><div class="text-xs text-slate-500 space-y-0.5 mt-1 font-medium"><p><i class="fas fa-check text-yellow-600 mr-1"></i> Deep Clean Tas M (35K)</p><p><i class="fas fa-clock text-slate-400 mr-1"></i> Reguler (Free)</p></div></div>
                </div>
                <span class="font-black text-slate-900 text-sm">Rp 35.000</span>
            </div>
        `,
        itemsCount: '2 Item',
        total: 'Rp 105.000'
    },
    '#0882': {
        title: 'Detail Pesanan #0882',
        subtitle: 'Sari Ayu • 08129876543',
        dateIn: '16 Okt 2026',
        statusPay: '<span class="font-extrabold text-slate-600 bg-slate-100 px-2 py-0.5 rounded text-[10px]">BELUM LUNAS</span>',
        dropPoint: 'Suhat',
        dateOut: 'Belum selesai',
        status: 'Diterima',
        items: `
            <div class="p-4 border border-slate-200 rounded-2xl flex justify-between items-center bg-white">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-slate-200"><i class="fas fa-camera text-lg"></i></div>
                    <div><h5 class="font-extrabold text-slate-900 text-sm">Flatshoes <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded ml-1">Krem</span></h5><div class="text-xs text-slate-500 space-y-0.5 mt-1 font-medium"><p><i class="fas fa-check text-yellow-600 mr-1"></i> Flatshoes / Heels (25K)</p><p><i class="fas fa-clock text-slate-400 mr-1"></i> Reguler (Free)</p></div></div>
                </div>
                <span class="font-black text-slate-900 text-sm">Rp 35.000</span>
            </div>
        `,
        itemsCount: '1 Item',
        total: 'Rp 35.000'
    },
    '#0880': {
        title: 'Detail Pesanan #0880',
        subtitle: 'Andi • 08561234567',
        dateIn: '15 Okt 2026',
        statusPay: '<span class="font-extrabold text-emerald-600 bg-emerald-100 px-2 py-0.5 rounded text-[10px]">LUNAS – CASH</span>',
        dropPoint: 'Dieng',
        dateOut: '17 Okt 2026',
        status: 'Selesai Diproses',
        items: `
            <div class="p-4 border border-slate-200 rounded-2xl flex justify-between items-center bg-white">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-slate-200"><i class="fas fa-camera text-lg"></i></div>
                    <div><h5 class="font-extrabold text-slate-900 text-sm">Sepatu Converse <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded ml-1">Hitam</span></h5><div class="text-xs text-slate-500 space-y-0.5 mt-1 font-medium"><p><i class="fas fa-check text-yellow-600 mr-1"></i> Premium Deep Clean (50K)</p><p><i class="fas fa-bolt text-blue-500 mr-1"></i> Prioritas (+5K)</p></div></div>
                </div>
                <span class="font-black text-slate-900 text-sm">Rp 55.000</span>
            </div>
        `,
        itemsCount: '1 Item',
        total: 'Rp 55.000'
    }
};

// Mobile Sidebar Toggle
function toggleSidebar() {
    const sidebar = document.getElementById('main-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar) return;

    if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        if (backdrop) backdrop.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        if (backdrop) backdrop.classList.add('hidden');
    }
}

// 1. Pricelist Data
const PRICELIST_DATA = window.PRICELIST_DATA || {};

// 2. Category Switcher Logic
function initCategoryButtons() {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.cat-btn');
        if (!btn) return;

        const container = btn.closest('.item-dark-container');
        if (!container) return;

        const itemId = container.dataset.itemId || 1;
        const category = btn.dataset.category;

        container.querySelectorAll('.cat-btn').forEach(b => {
            b.className = 'cat-btn py-2 text-[10px] font-bold border border-slate-700 text-slate-400 rounded-lg transition-all cursor-pointer hover:border-slate-500';
        });
        btn.className = 'cat-btn py-2 text-[10px] font-bold border border-brand-yellow bg-brand-yellow/10 text-brand-yellow rounded-lg transition-all cursor-pointer';

        const select = container.querySelector('.service-select');
        if (select && PRICELIST_DATA[category]) {
            select.innerHTML = PRICELIST_DATA[category].map(item =>
                `<option name="${item.id}" value="${item.id}" data-type="${item.tipe}" data-price="${item.price}">${item.name} ${item.variasi ? ` (${item.variasi})` : ''} – Rp ${item.price.toLocaleString('id-ID')} (${item.estimasi_min} hari - ${item.estimasi_max} hari)</option>`
            ).join('');

            const catCaption = container.querySelector('.category-caption');
            if (catCaption) catCaption.innerText = category === 'Shoes Care' ? 'Deep Clean Shoes Care' : category;

            updateItemSubtotal(itemId);
        }
    });
}

// 3. Extra Treatment Calculations
function parseManualDigits(value) {
    return String(value ?? '').replace(/[^0-9]/g, '');
}

function formatManualThousands(digits) {
    return digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, ',') : '';
}

function getManualBounds(input) {
    const min = Number(input.dataset.min || 0);
    const hasMax = input.dataset.max !== undefined && input.dataset.max !== '';
    const max = hasMax ? Number(input.dataset.max) : null;
    return { min, max, label: input.dataset.label || 'Treatment' };
}

function sanitizeManualPriceInput(input, clampMin = false, inputType = '') {
    const { min, max } = getManualBounds(input);
    const prevRaw = input.dataset.prevValue ?? '';
    const prevDigits = parseManualDigits(prevRaw);
    const cursor = typeof input.selectionStart === 'number' ? input.selectionStart : input.value.length;
    let digitsBeforeCursor = parseManualDigits(input.value.slice(0, cursor)).length;
    let digits = parseManualDigits(input.value);

    // If Backspace hits an auto-inserted comma, remove the preceding digit so deletion does not stall.
    if (!clampMin && inputType === 'deleteContentBackward' && digits === prevDigits && input.value.length < prevRaw.length && digitsBeforeCursor > 0) {
        digits = digits.slice(0, digitsBeforeCursor - 1) + digits.slice(digitsBeforeCursor);
        digitsBeforeCursor--;
    }

    const stripped = min > 0 ? digits.replace(/^0+/, '') : digits.replace(/^0+(?=\d)/, '');
    if (stripped.length !== digits.length) {
        digitsBeforeCursor = Math.max(0, digitsBeforeCursor - (digits.length - stripped.length));
        digits = stripped;
    }

    if (max !== null && digits !== '' && Number(digits) > max) {
        if (prevDigits !== '' && Number(prevDigits) <= max && digits.length === prevDigits.length + 1) {
            digits = prevDigits;
            digitsBeforeCursor = Math.max(0, digitsBeforeCursor - 1);
        } else {
            digits = String(max);
            digitsBeforeCursor = digits.length;
        }
    }

    if (clampMin && digits !== '' && Number(digits) < min) {
        digits = String(min);
        digitsBeforeCursor = digits.length;
    }

    const formatted = formatManualThousands(digits);
    input.value = formatted;
    input.dataset.prevValue = formatted;

    if (!clampMin && typeof input.setSelectionRange === 'function' && typeof document !== 'undefined' && document.activeElement === input) {
        let pos = 0;
        let seenDigits = 0;
        while (pos < formatted.length && seenDigits < digitsBeforeCursor) {
            if (formatted[pos] >= '0' && formatted[pos] <= '9') seenDigits++;
            pos++;
        }
        input.setSelectionRange(pos, pos);
    }
}

function validateManualPriceInputs(form) {
    for (const input of form.querySelectorAll('.harga-manual-input:not(:disabled)')) {
        const { min, max, label } = getManualBounds(input);
        const raw = input.value.trim();
        const digits = parseManualDigits(raw);
        const rangeText = `Rp${min.toLocaleString('id-ID')}${max !== null ? ' – Rp' + max.toLocaleString('id-ID') : '+'}`;

        if (!/^(?:\d+|\d{1,3}(?:,\d{3})+)$/.test(raw) || Number(digits) < min || (max !== null && Number(digits) > max)) {
            Swal.fire({
                icon: 'warning',
                title: `Harga ${label} Tidak Valid`,
                text: `Nominal ${label} wajib diisi angka antara ${rangeText}.`,
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Mengerti'
            }).then(() => {
                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                input.focus();
            });
            return false;
        }
    }
    return true;
}

function initExtraTreatmentCalculations() {
    document.addEventListener('focusin', (e) => {
        if (!e.target.matches('.harga-manual-input')) return;
        e.target.dataset.prevValue = e.target.value;
    });
    document.addEventListener('input', (e) => {
        if (!e.target.matches('.harga-manual-input')) return;
        sanitizeManualPriceInput(e.target, false, e.inputType || '');
        const container = e.target.closest('.item-dark-container');
        if (container) updateItemSubtotal(container.dataset.itemId || 1);
    });
    document.addEventListener('focusout', (e) => {
        if (!e.target.matches('.harga-manual-input') || e.target.disabled) return;
        sanitizeManualPriceInput(e.target, true);
        const container = e.target.closest('.item-dark-container');
        if (container) updateItemSubtotal(container.dataset.itemId || 1);
    });
    document.addEventListener('change', (e) => {
        if (e.target.matches('input[type="radio"]') || e.target.matches('input[type="checkbox"]') || e.target.matches('.service-select')) {
            const container = e.target.closest('.item-dark-container');
            if (container) {
                const itemId = container.dataset.itemId || 1;
                updateItemSubtotal(itemId);
            }
        }
    });
    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented || e.target.id !== 'form-pesanan') return;
        if (!validateManualPriceInputs(e.target)) {
            e.preventDefault();
        }
    });
}

function manualPriceHtml(itemId, item, checked, value) {
    if (!item.harga_manual) return '';
    const min = Number(item.harga_min);
    const hasMax = item.harga_max !== null && item.harga_max !== undefined && item.harga_max !== '';
    const max = Number(item.harga_max);
    const label = String(item.nama_treatment || 'Treatment').replace(/"/g, '&quot;');
    const cleanValue = formatManualThousands(parseManualDigits(value));
    return `
        <div class="harga-manual-wrap ${checked ? '' : 'hidden'}">
            <input type="text" inputmode="numeric" pattern="[0-9,]*"
                name="harga_manual[${itemId}][${item.id_treatment_tambahan}]"
                data-min="${min}" ${hasMax ? `data-max="${max}"` : ''}
                data-label="${label}"
                data-prev-value="${cleanValue}"
                value="${cleanValue}"
                placeholder="Harga ${item.nama_treatment} (Rp${min.toLocaleString('id-ID')}${hasMax ? '–' + max.toLocaleString('id-ID') : '+'})"
                ${checked ? 'required' : 'disabled'}
                class="harga-manual-input w-full bg-brand-darkInput border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white outline-none font-semibold">
        </div>`;
}

function getManualInput(checkbox) {
    const wrap = checkbox.closest('label')?.nextElementSibling;
    return wrap && wrap.classList.contains('harga-manual-wrap')
        ? wrap.querySelector('.harga-manual-input') : null;
}

function syncManualPriceInputs(container, itemId) {
    container.querySelectorAll(`.extra-check-${itemId}[data-manual="1"]`).forEach(cb => {
        const input = getManualInput(cb);
        if (!input) return;
        input.closest('.harga-manual-wrap').classList.toggle('hidden', !cb.checked);
        input.disabled = !cb.checked;
        input.required = cb.checked;
    });
}

function updateItemSubtotal(itemId) {
    const container = document.querySelector(`.item-dark-container[data-item-id="${itemId}"]`) || document.querySelector(`#item-container-${itemId}`);
    if (!container) return;

    const serviceSelect = container.querySelector('.service-select');
    const selectedOption = serviceSelect?.selectedOptions[0];
    const speedRadio = container.querySelector(`input[name="speed[${itemId}]"]:checked`);
    const extraCheckboxes = container.querySelectorAll(`.extra-check-${itemId}:checked`);

    const tipeInput = container.querySelector('.tipe-layanan');
    if (tipeInput) {
        tipeInput.value = selectedOption.dataset.type || '';
    }

    let total = Number(selectedOption?.dataset.price || 0);

    if (speedRadio) {
        total += Number(speedRadio.dataset.price) || 0;
    }

    syncManualPriceInputs(container, itemId);

    extraCheckboxes.forEach(cb => {
        if (cb.dataset.manual === '1') {
            total += Number(parseManualDigits(getManualInput(cb)?.value)) || 0;
        } else {
            total += Number(cb.dataset.price) || 0;
        }
    });

    container.querySelectorAll(`input[name="speed[${itemId}]"]`).forEach(radio => {
        const label = radio.closest('label');
        const titleSpan = label?.querySelector('.speed-title');

        if (radio.checked) {
            label.className = 'p-3 border-2 border-brand-yellow bg-brand-yellow/10 rounded-xl flex flex-col items-center justify-center cursor-pointer transition';
            if (titleSpan) titleSpan.className = 'speed-title text-[10px] font-bold text-brand-yellow';
        } else {
            label.className = 'p-3 border border-slate-700 rounded-xl flex flex-col items-center justify-center cursor-pointer transition hover:border-slate-500';
            if (titleSpan) titleSpan.className = 'speed-title text-[10px] font-bold text-slate-400';
        }
    });

    const subtotalEl = container.querySelector('.subtotal-val');
    if (subtotalEl) {
        subtotalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    const subtotalInput = container.querySelector('input[name^="subtotal["]');
    if (subtotalInput) {
        subtotalInput.value = total;
    }

    recalculateGrandTotal();
}


function recalculateGrandTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.subtotal-val').forEach(el => {
        const val = parseInt(el.innerText.replace(/[^0-9]/g, '')) || 0;
        grandTotal += val;
    });

    document.querySelectorAll('.grand-total-val').forEach(el => {
        el.innerText = `Rp ${grandTotal.toLocaleString('id-ID')}`;
    });
}

// 4. Dynamic Add & Delete Item Cards
let itemCounter = 0;
function initAddItemButton() {
    const addBtn = document.querySelector('.add-item-btn-trigger');
    if (!addBtn) return;

    addBtn.addEventListener('click', () => {
        itemCounter++;
        const newId = itemCounter;
        const template = `
        <div id="item-container-${newId}" data-item-id="${newId}" class="item-dark-container bg-brand-darkCard text-white rounded-3xl p-6 md:p-8 shadow-xl space-y-6 animate-fade-in">
            <div class="flex justify-between items-center border-b border-slate-800 pb-4">
                <h3 class="text-sm font-extrabold flex items-center gap-3">
                    <span class="bg-brand-yellow text-slate-900 w-6 h-6 rounded-md flex items-center justify-center text-xs font-black">${newId}</span>
                    Detail Barang
                </h3>
                <button type="button" onclick="deleteItemCard(${newId})" class="px-3 py-1 bg-slate-800 hover:bg-red-500/20 hover:text-red-400 text-slate-400 rounded-lg text-xs font-semibold transition">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">NAMA BARANG</label>
                            <input name="nama_barang[${newId}]" type="text" class="w-full bg-brand-darkInput border border-slate-700/80 rounded-xl px-4 py-3 text-xs font-medium text-white outline-none" placeholder="Misal: Tas / Helm / Sepatu" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">WARNA</label>
                            <input name="warna_barang[${newId}]" type="text" class="w-full bg-brand-darkInput border border-slate-700/80 rounded-xl px-4 py-3 text-xs font-medium text-white outline-none" placeholder="Warna barang" required>
                        </div>
                    </div>

                    <div class="bg-slate-900/60 p-5 rounded-2xl border border-slate-800/80 space-y-3">
                        <label class="block text-[10px] font-extrabold text-brand-yellow uppercase tracking-wider">KATEGORI & LAYANAN UTAMA</label>
                        
                        <div class="category-buttons grid grid-cols-2 sm:grid-cols-4 gap-2">
                        </div>

                        <p class="category-caption text-[9px] text-slate-500 font-semibold">Deep Clean Shoes Care</p>
                        <div>
                            <select name="layanan_id[${newId}]" id="service-select-${newId}" onchange="updateItemSubtotal(${newId})" class="service-select w-full bg-brand-darkInput border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white outline-none font-semibold" required>
                                <option value="" selected>Pilih Layanan</option>
                            </select>

                            <input type="hidden" name="tipe_layanan[${newId}]" class="tipe-layanan">
                        </div>
                    </div>
                </div>

                <div class="space-y-4 flex flex-col justify-between">
                    <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 space-y-4">
                        <label class="block text-[10px] font-extrabold text-brand-yellow uppercase tracking-wider">EXTRA TREATMENT</label>
                        
                        <div class="grid grid-cols-3 gap-2">

                            <label class="p-3 border-2 border-brand-yellow bg-brand-yellow/10 rounded-xl flex flex-col items-center justify-center cursor-pointer transition">
                                <input type="radio" name="speed[${newId}]" value="reguler" data-price="0" checked onchange="updateItemSubtotal(${newId})" class="text-brand-yellow mb-1">
                                <span class="speed-title text-[10px] font-bold text-brand-yellow">Reguler</span>
                            </label>


                            ${(window.TREATMENT_KECEPATAN || []).map(item => `
                                <label class="treatment-speed p-3 border border-slate-700 rounded-xl flex flex-col items-center justify-center cursor-pointer transition">
                                    <input type="radio" name="speed[${newId}]" value="${item.id_treatment_tambahan}" data-speed-name="${item.nama_treatment.toLowerCase()}" data-price="${item.harga_min}" data-harga-max="${item.harga_max}" onchange="updateItemSubtotal(${newId})" class="text-brand-yellow mb-1">
                                    <span class="speed-title text-[10px] font-bold text-slate-400">${item.nama_treatment}</span>
                                    <span class="text-[9px] text-slate-400">${item.keterangan || ''} • +Rp${Number(item.harga_min).toLocaleString('id-ID')}</span>
                                </label>
                            `).join('')}
                        </div>

                        <div class="space-y-2 pt-1">
                            ${(window.TREATMENT_TAMBAHAN || []).map(item => `
                                <label class="flex justify-between items-center p-3.5 border border-slate-700/90 bg-slate-800/50 rounded-xl cursor-pointer hover:border-slate-500 transition">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" name="treatment_tambahan[${newId}][]" value="${item.id_treatment_tambahan}" data-price="${Number(item.harga_min)}" data-manual="${item.harga_manual ? 1 : 0}" data-harga-max="${Number(item.harga_max)}" onchange="updateItemSubtotal(${newId})" class="extra-check-${newId} w-4 h-4 rounded text-brand-yellow bg-slate-900 border-slate-600 focus:ring-brand-yellow">
                                        <span class="text-xs font-bold text-white">${item.nama_treatment} (${item.keterangan || ''})</span>
                                    </div>
                                    <span class="text-xs font-bold text-brand-yellow">
                                        ${Number(item.harga_min) === Number(item.harga_max) ? '+Rp' + Number(item.harga_min).toLocaleString('id-ID') : '+Rp' + Number(item.harga_min).toLocaleString('id-ID') + ' – Rp' + Number(item.harga_max).toLocaleString('id-ID')}
                                    </span>
                                </label>
                                ${manualPriceHtml(newId, item, false, '')}
                            `).join('')}
                        </div>
                    </div>

                    <div class="bg-black/60 p-4 rounded-xl border border-slate-800 flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-400">Subtotal Barang Ini:</span>
                        <span id="subtotal-val-${newId}" class="subtotal-val text-lg font-black text-brand-yellow">Rp 0</span>
                        <input type="hidden" name="subtotal[${newId}]" id="subtotal-input-${newId}" value="0">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-6 pt-3 border-t border-slate-800 items-stretch">
                <div class="flex flex-col">
                    <label class="block text-[10px] font-extrabold text-slate-400 uppercase mb-2 h-7 sm:h-auto flex items-end leading-tight">
                        FOTO BEFORE (SEBELUM)
                    </label>

                    <div id="upload-before-trigger" class="upload-box-trigger border-2 border-dashed border-slate-700 rounded-2xl p-3 sm:p-4 h-28 sm:h-32 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-slate-800/40 transition">
                        <i class="fas fa-camera text-slate-400 text-base sm:text-lg mb-1"></i>
                        <span class="text-[11px] sm:text-xs font-bold text-white">Upload Foto</span>
                        <span class="text-[9px] sm:text-[10px] text-slate-500 mt-0.5">Maks. 5 MB</span>
                    </div>

                    <p id="foto-before-name" class="text-xs text-slate-400 mt-2"></p>
                    <img id="foto-before-preview" class="hidden mt-2 w-full max-h-48 object-contain rounded-xl" alt="Preview foto Before">
                </div>
                <div class="flex flex-col">
                    <label class="block text-[10px] font-extrabold text-slate-400 uppercase mb-2 h-7 sm:h-auto flex items-end leading-tight">CATATAN TAMBAHAN</label>
                    <textarea name="catatan[${newId}]" class="w-full bg-brand-darkInput border border-slate-700 rounded-2xl p-3 sm:p-4 text-xs font-medium text-white outline-none h-28 sm:h-32 resize-none placeholder:text-slate-500" placeholder="Ketik noda khusus, robek, atau keluhan di sini..."></textarea>
                </div>
            </div>
        </div>

        <div id="photo-source-sheet" class="fixed inset-0 z-[9999] hidden">
            <div id="photo-source-backdrop" class="absolute inset-0 bg-black/60"></div>
            <div id="photo-source-panel" class="absolute bottom-0 left-0 right-0 bg-slate-900 border-t border-slate-700 rounded-t-3xl p-5 pb-8 transition-transform duration-300 translate-y-full">
                <div class="w-12 h-1.5 rounded-full bg-slate-600 mx-auto mb-5"></div>
                <h3 class="text-white font-extrabold text-base">Upload Foto Before</h3>
                <p class="text-slate-400 text-xs mt-1 mb-5">Pilih sumber foto</p>
                <button type="button" id="photo-source-camera" class="w-full flex items-center gap-4 p-4 rounded-2xl border border-slate-700 bg-slate-800 text-left mb-3">
                    <i class="fas fa-camera text-yellow-400 text-xl w-8 text-center"></i>
                    <div>
                        <p class="text-white text-sm font-bold">Buka Kamera</p>
                        <p class="text-slate-400 text-xs mt-1">Ambil foto langsung</p>
                    </div>
                </button>
                <button type="button" id="photo-source-gallery" class="w-full flex items-center gap-4 p-4 rounded-2xl border border-slate-700 bg-slate-800 text-left">
                    <i class="fas fa-images text-blue-400 text-xl w-8 text-center"></i>
                    <div>
                        <p class="text-white text-sm font-bold">Pilih dari Galeri</p>
                        <p class="text-slate-400 text-xs mt-1">Pilih foto yang tersimpan</p>
                    </div>
                </button>
                <button type="button" id="photo-source-cancel" class="w-full mt-4 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold">
                    Batal
                </button>
            </div>
        </div>
        `;

        addBtn.insertAdjacentHTML('beforebegin', template);
        generateCategoryButtons(newId);
        renumberItems();
        initPhotoUploads();
        recalculateGrandTotal();
    });
}

function generateCategoryButtons(itemId) {
    const categories = window.LAYANAN_DATA || [];
    const container = document.querySelector(
        `#item-container-${itemId} .category-buttons`
    );

    if (!container) return;

    container.innerHTML = '';

    const allCategories = [...new Set([...categories, 'Package'])];

    allCategories.forEach((category, index) => {
        const button = document.createElement('button');

        button.type = 'button';
        button.dataset.category = category;
        button.className = 'cat-btn py-2 text-[10px] font-bold border rounded-lg border-slate-700 text-slate-400';

        button.textContent = category;
        container.appendChild(button);
    });
}

function initEditAddItemButton() {
    const addBtn = document.querySelector('.add-edit-item-btn-trigger');
    if (!addBtn) return;

    addBtn.addEventListener('click', () => {
        const existingIds = Array.from(
            document.querySelectorAll('.item-dark-container')
        ).map(card => Number(card.dataset.itemId) || 0);

        const newId = Math.max(itemCounter, ...existingIds) + 1;
        itemCounter = newId;

        const template = `
        <div id="item-container-${newId}" data-item-id="${newId}" class="item-dark-container bg-brand-darkCard text-white rounded-3xl p-6 md:p-8 shadow-xl space-y-6 animate-fade-in">
            <div class="flex justify-between items-center border-b border-slate-800 pb-4">
                <h3 class="text-sm font-extrabold flex items-center gap-3">
                    <span class="bg-brand-yellow text-slate-900 w-6 h-6 rounded-md flex items-center justify-center text-xs font-black">${newId}</span>
                    Detail Barang
                </h3>
                <button type="button" onclick="deleteEditItemCard(${newId})" class="px-3 py-1 bg-slate-800 hover:bg-red-500/20 hover:text-red-400 text-slate-400 rounded-lg text-xs font-semibold transition">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">NAMA BARANG</label>
                            <input name="nama_barang[${newId}]" type="text" class="w-full bg-brand-darkInput border border-slate-700/80 rounded-xl px-4 py-3 text-xs font-medium text-white outline-none" placeholder="Misal: Tas / Helm / Sepatu" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">WARNA</label>
                            <input name="warna_barang[${newId}]" type="text" class="w-full bg-brand-darkInput border border-slate-700/80 rounded-xl px-4 py-3 text-xs font-medium text-white outline-none" placeholder="Warna barang" required>
                        </div>
                    </div>

                    <div class="bg-slate-900/60 p-5 rounded-2xl border border-slate-800/80 space-y-3">
                        <label class="block text-[10px] font-extrabold text-brand-yellow uppercase tracking-wider">KATEGORI & LAYANAN UTAMA</label>

                        <div class="category-buttons grid grid-cols-2 sm:grid-cols-4 gap-2"></div>

                        <p class="category-caption text-[9px] text-slate-500 font-semibold">Deep Clean Shoes Care</p>

                        <div>
                            <select name="layanan_id[${newId}]" id="service-select-${newId}" onchange="updateItemSubtotal(${newId})" class="service-select w-full bg-brand-darkInput border border-slate-700 rounded-xl px-3 py-2.5 text-xs text-white outline-none font-semibold" required>
                                <option value="" selected>Pilih Layanan</option>
                            </select>

                            <input type="hidden" name="tipe_layanan[${newId}]" class="tipe-layanan">
                        </div>
                    </div>
                </div>

                <div class="space-y-4 flex flex-col justify-between">
                    <div class="bg-slate-900/80 p-5 rounded-2xl border border-slate-800 space-y-4">
                        <label class="block text-[10px] font-extrabold text-brand-yellow uppercase tracking-wider">EXTRA TREATMENT</label>

                        <div class="grid grid-cols-3 gap-2">
                            <label class="p-3 border-2 border-brand-yellow bg-brand-yellow/10 rounded-xl flex flex-col items-center justify-center cursor-pointer transition">
                                <input type="radio" name="speed[${newId}]" value="reguler" data-price="0" checked onchange="updateItemSubtotal(${newId})" class="text-brand-yellow mb-1">
                                <span class="speed-title text-[10px] font-bold text-brand-yellow">Reguler</span>
                            </label>

                            ${(window.TREATMENT_KECEPATAN || []).map(item => `
                                <label class="treatment-speed p-3 border border-slate-700 rounded-xl flex flex-col items-center justify-center cursor-pointer transition">
                                    <input type="radio" name="speed[${newId}]" value="${item.id_treatment_tambahan}" data-speed-name="${item.nama_treatment.toLowerCase()}" data-price="${item.harga_min}" data-harga-max="${item.harga_max}" onchange="updateItemSubtotal(${newId})" class="text-brand-yellow mb-1">
                                    <span class="speed-title text-[10px] font-bold text-slate-400">${item.nama_treatment}</span>
                                    <span class="text-[9px] text-slate-400">${item.keterangan || ''} • +Rp${Number(item.harga_min).toLocaleString('id-ID')}</span>
                                </label>
                            `).join('')}
                        </div>

                        <div class="space-y-2 pt-1">
                            ${(window.TREATMENT_TAMBAHAN || []).map(item => `
                                <label class="flex justify-between items-center p-3.5 border border-slate-700/90 bg-slate-800/50 rounded-xl cursor-pointer hover:border-slate-500 transition">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" name="treatment_tambahan[${newId}][]" value="${item.id_treatment_tambahan}" data-price="${Number(item.harga_min)}" data-manual="${item.harga_manual ? 1 : 0}" data-harga-max="${Number(item.harga_max)}" onchange="updateItemSubtotal(${newId})" class="extra-check-${newId} w-4 h-4 rounded text-brand-yellow bg-slate-900 border-slate-600 focus:ring-brand-yellow">
                                        <span class="text-xs font-bold text-white">${item.nama_treatment} (${item.keterangan || ''})</span>
                                    </div>
                                    <span class="text-xs font-bold text-brand-yellow">
                                        ${Number(item.harga_min) === Number(item.harga_max) ? '+Rp' + Number(item.harga_min).toLocaleString('id-ID') : '+Rp' + Number(item.harga_min).toLocaleString('id-ID') + ' – Rp' + Number(item.harga_max).toLocaleString('id-ID')}
                                    </span>
                                </label>
                                ${manualPriceHtml(newId, item, false, '')}
                            `).join('')}
                        </div>
                    </div>

                    <div class="bg-black/60 p-4 rounded-xl border border-slate-800 flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-400">Subtotal Barang Ini:</span>
                        <span id="subtotal-val-${newId}" class="subtotal-val text-lg font-black text-brand-yellow">Rp 0</span>
                        <input type="hidden" name="subtotal[${newId}]" id="subtotal-input-${newId}" value="0">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-6 pt-3 border-t border-slate-800 items-stretch">
                <div class="flex flex-col">
                    <label class="block text-[10px] font-extrabold text-slate-400 uppercase mb-2 h-7 sm:h-auto flex items-end leading-tight">
                        FOTO BEFORE (SEBELUM)
                    </label>

                    <div id="upload-before-trigger" class="upload-box-trigger border-2 border-dashed border-slate-700 rounded-2xl p-3 sm:p-4 h-28 sm:h-32 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-slate-800/40 transition">
                        <i class="fas fa-camera text-slate-400 text-base sm:text-lg mb-1"></i>
                        <span class="text-[11px] sm:text-xs font-bold text-white">Upload Foto</span>
                        <span class="text-[9px] sm:text-[10px] text-slate-500 mt-0.5">Maks. 5 MB</span>
                    </div>

                    <p id="foto-before-name" class="text-xs text-slate-400 mt-2"></p>
                    <img id="foto-before-preview" class="hidden mt-2 w-full max-h-48 object-contain rounded-xl" alt="Preview foto Before">
                </div>
                <div class="flex flex-col">
                    <label class="block text-[10px] font-extrabold text-slate-400 uppercase mb-2 h-7 sm:h-auto flex items-end leading-tight">CATATAN TAMBAHAN</label>
                    <textarea name="catatan[${newId}]" class="w-full bg-brand-darkInput border border-slate-700 rounded-2xl p-3 sm:p-4 text-xs font-medium text-white outline-none h-28 sm:h-32 resize-none placeholder:text-slate-500" placeholder="Ketik noda khusus, robek, atau keluhan di sini..."></textarea>
                </div>
            </div>
        </div>

        <div id="photo-source-sheet" class="fixed inset-0 z-[9999] hidden">
            <div id="photo-source-backdrop" class="absolute inset-0 bg-black/60"></div>
            <div id="photo-source-panel" class="absolute bottom-0 left-0 right-0 bg-slate-900 border-t border-slate-700 rounded-t-3xl p-5 pb-8 transition-transform duration-300 translate-y-full">
                <div class="w-12 h-1.5 rounded-full bg-slate-600 mx-auto mb-5"></div>
                <h3 class="text-white font-extrabold text-base">Upload Foto Before</h3>
                <p class="text-slate-400 text-xs mt-1 mb-5">Pilih sumber foto</p>
                <button type="button" id="photo-source-camera" class="w-full flex items-center gap-4 p-4 rounded-2xl border border-slate-700 bg-slate-800 text-left mb-3">
                    <i class="fas fa-camera text-yellow-400 text-xl w-8 text-center"></i>
                    <div>
                        <p class="text-white text-sm font-bold">Buka Kamera</p>
                        <p class="text-slate-400 text-xs mt-1">Ambil foto langsung</p>
                    </div>
                </button>
                <button type="button" id="photo-source-gallery" class="w-full flex items-center gap-4 p-4 rounded-2xl border border-slate-700 bg-slate-800 text-left">
                    <i class="fas fa-images text-blue-400 text-xl w-8 text-center"></i>
                    <div>
                        <p class="text-white text-sm font-bold">Pilih dari Galeri</p>
                        <p class="text-slate-400 text-xs mt-1">Pilih foto yang tersimpan</p>
                    </div>
                </button>
                <button type="button" id="photo-source-cancel" class="w-full mt-4 py-3 rounded-xl bg-slate-800 text-slate-300 text-sm font-bold">
                    Batal
                </button>
            </div>
        </div>
        `;

        addBtn.insertAdjacentHTML('beforebegin', template);

        const card = document.querySelector(`#item-container-${newId}`);
        if (!card) return;

        renumberEditItemLabels();

        const itemId = Number(card.dataset.itemId);

        const defaultCategory = window.LAYANAN_DATA?.[0] || 'Package';

        card.dataset.selectedCategory = defaultCategory;
        card.dataset.selectedService = '';
        card.dataset.selectedType = '';
        card.dataset.previousCategory = defaultCategory;

        generateEditCategoryButtons(itemId);
        loadServicesForItem(itemId, defaultCategory);

        generateSpeedTreatments(itemId, 'reguler');
        generateExtraTreatments(itemId, []);

        updateSpeedAvailability(itemId, defaultCategory);

        recalculateGrandTotal();
    });
}

function updateSpeedAvailability(itemId, category, recalculate = false) {
    const container = document.querySelector(`#item-container-${itemId}`);
    if (!container) return;

    const normalizedCategory = String(category).trim().toLowerCase();
    const isRestricted = ['repair', 'package'].includes(normalizedCategory);
    const speedInputs = container.querySelectorAll(`input[name="speed[${itemId}]"]`);
    let speedChanged = false;

    speedInputs.forEach(input => {
        const speedName = input.dataset.speedName || '';
        const isRestrictedSpeed = speedName.includes('express') || speedName.includes('prioritas');

        if (!isRestrictedSpeed) return;

        input.disabled = isRestricted;

        const label = input.closest('label');
        if (label) {
            label.classList.toggle('opacity-100', isRestricted);
            label.classList.toggle('hover:border-slate-500', isRestricted);
        }

        if (isRestricted && input.checked) {
            const reguler = container.querySelector(`input[name="speed[${itemId}]"][value="reguler"]`);
            if (reguler) {
                reguler.checked = true;
                speedChanged = true;
            }
        }
    });

    if (recalculate && speedChanged) {
        updateItemSubtotal(itemId);
    }
}

function generateEditCategoryButtons(itemId) {
    const categories = window.LAYANAN_DATA || [];
    const container = document.querySelector(
        `#item-container-${itemId} .category-buttons`
    );

    const card = document.querySelector(`#item-container-${itemId}`);

    if (!container || !card) return;

    const selectedCategory = card.dataset.selectedCategory;
    const allCategories = [...new Set([...categories, 'Package'])];

    container.innerHTML = '';

    allCategories.forEach(category => {
        const button = document.createElement('button');
        const active = category === selectedCategory;

        button.type = 'button';
        button.dataset.category = category;
        button.className = `cat-btn py-2 text-[10px] font-bold border rounded-lg ${active
            ? 'border-brand-yellow bg-brand-yellow/10 text-brand-yellow'
            : 'border-slate-700 text-slate-400'
            }`;

        button.textContent = category;

        button.addEventListener('click', () => {
            const currentCard = button.closest('.item-dark-container');

            if (!currentCard) return;

            const currentId = Number(currentCard.dataset.itemId);

            selectEditCategory(currentId, category);
        });

        container.appendChild(button);
    });
}

function loadServicesForItem(itemId, category) {
    const card = document.querySelector(`#item-container-${itemId}`);
    const select = document.querySelector(`#service-select-${itemId}`);

    if (!card || !select) return;

    const selectedService = String(card.dataset.selectedService || '');
    const selectedType = String(card.dataset.selectedType || '');
    const services = window.PRICELIST_DATA[category] || [];

    select.innerHTML = '<option value="">Pilih Layanan</option>';

    services.forEach(service => {
        const option = document.createElement('option');

        option.value = service.id;
        option.dataset.type = service.tipe;
        option.dataset.price = service.price;

        const variasi = service.variasi ? ` (${service.variasi})` : '';
        const estimasi = `${service.estimasi_min}–${service.estimasi_max} hari`;

        option.textContent =
            `${service.name}${variasi} – Rp ${Number(service.price).toLocaleString('id-ID')} (${estimasi})`;

        if (
            String(service.id) === selectedService &&
            service.tipe === selectedType
        ) {
            option.selected = true;
        }

        select.appendChild(option);
    });

    const caption = card.querySelector('.category-caption');

    if (caption) {
        caption.textContent = category;
    }

    select.dispatchEvent(new Event('change', { bubbles: true }));
}

function selectEditCategory(itemId, category) {
    const card = document.querySelector(`#item-container-${itemId}`);

    if (!card) return;

    card.dataset.selectedCategory = category;

    card.querySelectorAll('.cat-btn').forEach(button => {
        const active = button.dataset.category === category;

        button.classList.toggle('border-brand-yellow', active);
        button.classList.toggle('bg-brand-yellow/10', active);
        button.classList.toggle('text-brand-yellow', active);
        button.classList.toggle('border-slate-700', !active);
        button.classList.toggle('text-slate-400', !active);
    });

    const caption = card.querySelector('.category-caption');

    if (caption) {
        caption.textContent = category;
    }

    const select = card.querySelector('.service-select');
    const previousService = card.dataset.selectedService || '';

    if (category !== card.dataset.previousCategory) {
        card.dataset.selectedService = '';
    }

    card.dataset.previousCategory = category;

    loadServicesForItem(itemId, category);

    if (select) {
        select.value = card.dataset.selectedService || '';
    }

    updateItemSubtotal(itemId);
}

function deleteEditItemCard(id) {
    const card = document.getElementById(`item-container-${id}`);

    if (!card) return;

    const hiddenIdInput = card.previousElementSibling;

    if (
        hiddenIdInput &&
        hiddenIdInput.matches('input[name^="id_detail_pesanan["]')
    ) {
        hiddenIdInput.remove();
    }

    card.remove();

    renumberEditItemLabels();
    recalculateGrandTotal();
}

function renumberEditItemLabels() {
    document.querySelectorAll('.item-dark-container').forEach((card, index) => {
        const numberElement = card.querySelector('h3 span');
        if (numberElement) numberElement.textContent = String(index + 1);
    });
}

function deleteItemCard(id) {
    const card = document.getElementById(`item-container-${id}`);

    if (card) {
        card.remove();
        renumberItems();
        recalculateGrandTotal();
    }
}


function renumberItems() {
    const itemCards = Array.from(
        document.querySelectorAll('.item-dark-container')
    );

    itemCards.forEach((card, index) => {
        const newId = String(index + 1);

        const hiddenIdInput = card.previousElementSibling;

        if (
            hiddenIdInput &&
            hiddenIdInput.matches('input[name^="id_detail_pesanan["]')
        ) {
            hiddenIdInput.name = `id_detail_pesanan[${newId}]`;
        }

        card.querySelectorAll('[name]').forEach(element => {
            if (element.name) {
                element.name = element.name.replace(
                    /\[\d+\]/,
                    `[${newId}]`
                );
            }
        });

        card.id = `item-container-${newId}`;
        card.dataset.itemId = newId;

        const numberElement = card.querySelector('h3 span');

        if (numberElement) {
            numberElement.textContent = newId;
        }

        card.querySelectorAll('[id]').forEach(element => {
            if (element.id) {
                element.id = element.id.replace(
                    /-\d+$/,
                    `-${newId}`
                );
            }
        });

        card.querySelectorAll('[data-item-id]').forEach(element => {
            element.dataset.itemId = newId;
        });

        const tipeInput = card.querySelector('.tipe-layanan');

        if (tipeInput) {
            tipeInput.name = `tipe_layanan[${newId}]`;
        }

        card.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.name = `speed[${newId}]`;
        });

        card.querySelectorAll('input[type="checkbox"][data-price]').forEach(input => {
            input.classList.remove(
                ...Array.from(input.classList).filter(className =>
                    className.startsWith('extra-check-')
                )
            );

            input.classList.add(`extra-check-${newId}`);
        });

        const deleteButton = card.querySelector('button[onclick*="ItemCard"]');

        if (deleteButton) {
            const isEdit = deleteButton.getAttribute('onclick')
                .includes('deleteEditItemCard');

            deleteButton.setAttribute(
                'onclick',
                `${isEdit ? 'deleteEditItemCard' : 'deleteItemCard'}(${newId})`
            );
        }

        card.querySelectorAll('[onchange]').forEach(element => {
            const onchange = element.getAttribute('onchange');

            if (onchange && onchange.includes('updateItemSubtotal')) {
                element.setAttribute(
                    'onchange',
                    onchange.replace(
                        /updateItemSubtotal\(\d+\)/g,
                        `updateItemSubtotal(${newId})`
                    )
                );
            }
        });
    });

    itemCounter = itemCards.length;
}
// 5. Photo Upload Preview Simulation

async function compressPhotoForUpload(file) {
    if (typeof createImageBitmap !== 'function') return file;

    let bitmap;
    try {
        bitmap = await createImageBitmap(file);
        const maxSide = 1600;
        const scale = Math.min(1, maxSide / Math.max(bitmap.width, bitmap.height));
        const width = Math.max(1, Math.round(bitmap.width * scale));
        const height = Math.max(1, Math.round(bitmap.height * scale));
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        canvas.getContext('2d').drawImage(bitmap, 0, 0, width, height);

        const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/webp', 0.82));
        if (!blob || blob.size >= file.size) return file;

        const baseName = file.name.replace(/\.[^.]+$/, '') || 'foto';
        return new File([blob], `${baseName}.webp`, {
            type: blob.type || 'image/webp',
            lastModified: Date.now()
        });
    } catch (error) {
        console.warn('Foto dikirim tanpa kompresi:', error);
        return file;
    } finally {
        bitmap?.close();
    }
}

function tampilkanPratinjauFoto(box, file, alt) {
    if (box.dataset.previewUrl) URL.revokeObjectURL(box.dataset.previewUrl);
    const previewUrl = URL.createObjectURL(file);
    const img = document.createElement('img');
    img.src = previewUrl;
    img.alt = alt;
    img.className = 'w-full h-full object-cover rounded-2xl';
    img.decoding = 'async';
    box.replaceChildren(img);
    box.dataset.previewUrl = previewUrl;
}

async function ambilFotoDariKamera(input, form, box) {
    const userAgent = navigator.userAgent || '';
    const isAppleTablet = /Macintosh/i.test(userAgent) && navigator.maxTouchPoints > 1;
    const isMobileDevice = navigator.userAgentData?.mobile === true
        || /Android|iPhone|iPad|iPod|Mobile/i.test(userAgent)
        || isAppleTablet;

    if (isMobileDevice) {
        input.setAttribute('accept', 'image/*');
        input.setAttribute('capture', 'environment');
        form.appendChild(input);
        input.click();
        return;
    }

    if (!navigator.mediaDevices?.getUserMedia) {
        input.setAttribute('capture', 'environment');
        form.appendChild(input);
        input.click();
        return;
    }

    const modal = document.createElement('div');
    modal.style.cssText = 'position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,.9);display:flex;align-items:center;justify-content:center;padding:16px;';
    modal.innerHTML = `
        <div style="width:min(100%,672px);background:#0f172a;border:1px solid #334155;border-radius:16px;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,.5);">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:16px;border-bottom:1px solid #334155;">
                <h2 style="margin:0;color:#fff;font-size:16px;font-weight:700;">Ambil Foto</h2>
                <button type="button" data-camera-close style="color:#cbd5e1;background:transparent;border:0;padding:6px 10px;font-size:22px;line-height:1;cursor:pointer;" aria-label="Tutup kamera">&times;</button>
            </div>
            <div style="position:relative;width:100%;aspect-ratio:16/9;max-height:65vh;background:#000;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                <video data-camera-video autoplay playsinline muted style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;"></video>
                <p data-camera-loading style="position:absolute;margin:0;color:#fff;font-size:14px;">Menghubungkan kamera...</p>
            </div>
            <div style="padding:12px 16px 0;background:#0f172a;">
                <label style="display:block;color:#cbd5e1;font-size:12px;font-weight:600;">Pilih kamera
                    <select data-camera-select style="display:block;width:100%;margin-top:6px;padding:10px 12px;border:1px solid #475569;border-radius:10px;background:#1e293b;color:#fff;font-size:14px;"></select>
                </label>
                <p data-camera-error hidden style="margin:10px 0 0;color:#fca5a5;font-size:12px;line-height:1.5;"></p>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:12px;padding:16px;">
                <button type="button" data-camera-cancel style="padding:10px 16px;border:0;border-radius:12px;background:#334155;color:#fff;font-weight:600;cursor:pointer;">Batal</button>
                <button type="button" data-camera-capture disabled style="padding:10px 20px;border:0;border-radius:12px;background:#facc15;color:#0f172a;font-weight:700;cursor:not-allowed;opacity:.5;">Ambil Foto</button>
            </div>
        </div>
    `;

    const video = modal.querySelector('[data-camera-video]');
    const loading = modal.querySelector('[data-camera-loading]');
    const captureButton = modal.querySelector('[data-camera-capture]');
    const cameraSelect = modal.querySelector('[data-camera-select]');
    const cameraError = modal.querySelector('[data-camera-error]');
    let stream = null;
    let closed = false;
    let cameraRequestId = 0;
    loading.style.cssText = 'position:absolute;margin:0;color:#fff;font-size:14px;';
    const onEscape = event => {
        if (event.key === 'Escape' && !closed) tutupModal();
    };

    const tutupModal = (hapusInput = true) => {
        closed = true;
        cameraRequestId++;
        stream?.getTracks().forEach(track => track.stop());
        document.removeEventListener('keydown', onEscape);
        modal.remove();
        if (hapusInput) input.remove();
    };

    modal.querySelectorAll('[data-camera-close], [data-camera-cancel]').forEach(button => {
        button.addEventListener('click', () => tutupModal());
    });
    modal.addEventListener('click', event => {
        if (event.target === modal) tutupModal();
    });
    document.addEventListener('keydown', onEscape);
    document.body.appendChild(modal);

    function hentikanStream() {
        stream?.getTracks().forEach(track => track.stop());
        stream = null;
        video.srcObject = null;
    }

    async function muatDaftarKamera(deviceIdAktif = '') {
        try {
            const devices = await navigator.mediaDevices.enumerateDevices();
            const cameras = devices.filter(device => device.kind === 'videoinput');
            const selectedDeviceId = deviceIdAktif || cameraSelect.value;

            cameraSelect.replaceChildren(new Option('Kamera otomatis', ''));
            cameras.forEach((camera, index) => {
                cameraSelect.add(new Option(camera.label || `Kamera ${index + 1}`, camera.deviceId));
            });
            cameraSelect.style.display = cameras.length < 2 ? 'none' : 'block';

            if (selectedDeviceId && cameras.some(camera => camera.deviceId === selectedDeviceId)) {
                cameraSelect.value = selectedDeviceId;
            } else {
                cameraSelect.value = '';
            }

            return cameras.length;
        } catch (error) {
            console.warn('Daftar kamera tidak dapat dimuat:', error);
            cameraSelect.style.display = 'none';
            return 0;
        }
    }

    async function bukaKamera(deviceId = '') {
        if (closed) return;

        const requestId = ++cameraRequestId;
        hentikanStream();
        cameraError.hidden = true;
        captureButton.disabled = true;
        captureButton.style.opacity = '.5';
        captureButton.style.cursor = 'not-allowed';
        loading.textContent = 'Menghubungkan kamera...';
        loading.hidden = false;

        const constraints = deviceId
            ? { video: { deviceId: { exact: deviceId } }, audio: false }
            : {
                video: {
                    facingMode: { ideal: 'environment' },
                    width: { ideal: 1280 },
                    height: { ideal: 960 }
                },
                audio: false
            };

        try {
            const newStream = await navigator.mediaDevices.getUserMedia(constraints);

            if (closed || requestId !== cameraRequestId) {
                newStream.getTracks().forEach(track => track.stop());
                return;
            }

            stream = newStream;
            video.srcObject = stream;
            const activeTrack = stream.getVideoTracks()[0];
            activeTrack?.addEventListener('ended', () => {
                if (closed || stream?.getVideoTracks()[0] !== activeTrack) return;

                captureButton.disabled = true;
                captureButton.style.opacity = '.5';
                captureButton.style.cursor = 'not-allowed';
                cameraError.textContent = 'Kamera terputus. Pilih kamera lain dari daftar untuk melanjutkan.';
                cameraError.hidden = false;
                muatDaftarKamera();
            }, { once: true });

            await video.play();
            loading.hidden = true;
            captureButton.disabled = false;
            captureButton.style.opacity = '1';
            captureButton.style.cursor = 'pointer';

            const activeDeviceId = deviceId || video.srcObject.getVideoTracks()[0]?.getSettings().deviceId || '';
            await muatDaftarKamera(activeDeviceId);
        } catch (error) {
            if (closed || requestId !== cameraRequestId) return;

            hentikanStream();
            loading.hidden = true;
            cameraError.textContent = error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError'
                ? 'Akses kamera ditolak. Izinkan akses kamera pada browser, lalu pilih kamera lain atau coba lagi.'
                : 'Kamera ini tidak dapat dibuka atau sudah terputus. Pilih kamera lain dari daftar, lalu coba lagi.';
            cameraError.hidden = false;
            await muatDaftarKamera(deviceId);
        }
    }

    cameraSelect.addEventListener('change', () => bukaKamera(cameraSelect.value));
    await muatDaftarKamera();
    await bukaKamera();

    captureButton.addEventListener('click', () => {
        if (!video.videoWidth || !video.videoHeight) return;

        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        canvas.toBlob(blob => {
            if (!blob) {
                Swal.fire({ icon: 'error', title: 'Foto gagal diambil', text: 'Coba ambil foto sekali lagi.' });
                return;
            }

            try {
                const file = new File([blob], `foto-${Date.now()}.jpg`, { type: 'image/jpeg' });
                const transfer = new DataTransfer();
                transfer.items.add(file);
                input.files = transfer.files;
                form.appendChild(input);
                tutupModal(false);
                input.dispatchEvent(new Event('change', { bubbles: true }));
            } catch (error) {
                tutupModal();
                Swal.fire({ icon: 'error', title: 'Foto gagal diproses', text: 'Browser tidak mendukung pemrosesan foto kamera.' });
            }
        }, 'image/jpeg', 0.92);
    });
}

function initPhotoUploads() {
    const sheet = document.getElementById('photo-source-sheet');
    const panel = document.getElementById('photo-source-panel');
    const cameraBtn = document.getElementById('photo-source-camera');
    const galleryBtn = document.getElementById('photo-source-gallery');
    const cancelBtn = document.getElementById('photo-source-cancel');
    const backdrop = document.getElementById('photo-source-backdrop');

    if (!sheet || !panel || !cameraBtn || !galleryBtn || !cancelBtn || !backdrop) {
        console.error('HTML bottom sheet foto tidak ditemukan.');
        return;
    }

    if (sheet.dataset.initialized === 'true') return;
    sheet.dataset.initialized = 'true';

    let activeBox = null;
    let activeForm = null;
    let activeItemId = null;

    function bukaSheet() {
        sheet.classList.remove('hidden');

        requestAnimationFrame(() => {
            panel.classList.remove('translate-y-full');
        });
    }

    function tutupSheet() {
        panel.classList.add('translate-y-full');

        setTimeout(() => {
            sheet.classList.add('hidden');
        }, 300);
    }

    function buatInput(form, itemId, box, capture = false) {
        if (!form || !itemId || !box) return;

        const container = box.closest('.item-dark-container');

        if (!container) {
            console.error('Card barang tidak ditemukan.');
            return;
        }

        const input = document.createElement('input');

        input.type = 'file';
        input.name = `foto_before[${itemId}]`;
        input.accept = 'image/jpeg,image/png,image/webp';
        input.hidden = true;
        input.dataset.beforeUpload = 'true';
        input.dataset.itemId = String(itemId);

        input.addEventListener('change', async function () {
            const file = input.files?.[0];

            if (!file) {
                input.remove();
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Foto terlalu besar',
                    text: 'Ukuran setiap foto maksimal 5 MB.'
                });
                input.remove();
                return;
            }

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Format foto tidak didukung',
                    text: 'Pilih foto berformat JPG, PNG, atau WEBP.'
                });
                input.remove();
                return;
            }

            let uploadFile = await compressPhotoForUpload(file);
            if (uploadFile !== file && typeof DataTransfer === 'function') {
                const transfer = new DataTransfer();
                transfer.items.add(uploadFile);
                input.files = transfer.files;
            } else if (uploadFile !== file) {
                uploadFile = file;
            }

            form.querySelectorAll('input[data-before-upload="true"]').forEach(oldInput => {
                if (oldInput !== input && oldInput.dataset.itemId === String(itemId)) {
                    oldInput.remove();
                }
            });

            tampilkanPratinjauFoto(box, uploadFile, 'Foto sebelum');
            box.classList.remove('border-dashed');
            box.dataset.photoSelected = 'true';
        });

        if (capture) {
            ambilFotoDariKamera(input, form, box);
        } else {
            form.appendChild(input);
            input.click();
        }
    }

    document.addEventListener('click', function (event) {
        const box = event.target.closest('.upload-box-trigger');

        if (!box) return;

        const container = box.closest('.item-dark-container');
        const form = box.closest('form');

        if (!container || !form) {
            console.error('Container barang atau form tidak ditemukan.');
            return;
        }

        const itemId = container.dataset.itemId;

        if (!itemId) {
            console.error('data-item-id tidak ditemukan.');
            return;
        }

        activeBox = box;
        activeForm = form;
        activeItemId = String(itemId);

        bukaSheet();
    });

    cameraBtn.addEventListener('click', function () {
        const box = activeBox;
        const form = activeForm;
        const itemId = activeItemId;

        tutupSheet();
        buatInput(form, itemId, box, true);
    });

    galleryBtn.addEventListener('click', function () {
        const box = activeBox;
        const form = activeForm;
        const itemId = activeItemId;

        tutupSheet();
        buatInput(form, itemId, box, false);
    });

    cancelBtn.addEventListener('click', tutupSheet);
    backdrop.addEventListener('click', tutupSheet);

    document.addEventListener('submit', function (event) {
        if (event.defaultPrevented) return;
        const form = event.target;

        if (!form.matches('form')) return;

        const containers = form.querySelectorAll('.item-dark-container');

        for (const container of containers) {
            const itemId = String(container.dataset.itemId);

            const existingPhoto = container.querySelector(
                '.upload-box-trigger img'
            );

            if (existingPhoto) {
                continue;
            }

            const input = form.querySelector(
                `input[data-before-upload="true"][data-item-id="${itemId}"]`
            );

            if (!input || !input.files || input.files.length === 0) {
                event.preventDefault();

                Swal.fire({
                    title: 'Foto Belum Diunggah!',
                    text: 'Silakan unggah foto Before untuk setiap barang sebelum menyimpan pesanan.',
                    icon: 'warning',
                    confirmButtonColor: '#2563eb',
                    confirmButtonText: 'Mengerti'
                });

                const box = container.querySelector('.upload-box-trigger');

                if (box) {
                    box.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

                return;
            }
        }
    });
}


function initPhotoAfterUploads() {
    const sheet = document.getElementById('photo-source-sheet-edit');
    const panel = document.getElementById('photo-source-panel-edit');
    const cameraBtn = document.getElementById('photo-source-camera-edit');
    const galleryBtn = document.getElementById('photo-source-gallery-edit');
    const cancelBtn = document.getElementById('photo-source-cancel-edit');
    const backdrop = document.getElementById('photo-source-backdrop-edit');

    if (!sheet || !panel || !cameraBtn || !galleryBtn || !cancelBtn || !backdrop) {
        console.error('HTML bottom sheet foto tidak ditemukan.');
        return;
    }

    if (sheet.dataset.afterInitialized === 'true') return;
    sheet.dataset.afterInitialized = 'true';

    let activeBox = null;
    let activeForm = null;
    let activeItemId = null;

    function bukaSheet() {
        sheet.classList.remove('hidden');

        requestAnimationFrame(() => {
            panel.classList.remove('translate-y-full');
        });
    }

    function tutupSheet() {
        panel.classList.add('translate-y-full');

        setTimeout(() => {
            sheet.classList.add('hidden');
        }, 300);
    }

    function buatInput(form, itemId, box, capture = false) {
        if (!form || !itemId || !box) return;

        const container = box.closest('.item-foto-after-container');

        if (!container) {
            console.error('Card barang tidak ditemukan.');
            return;
        }

        const input = document.createElement('input');

        input.type = 'file';
        input.name = `foto_after[${itemId}]`;
        input.accept = 'image/jpeg,image/png,image/webp';
        input.hidden = true;
        input.dataset.afterUpload = 'true';
        input.dataset.itemId = String(itemId);

        input.addEventListener('change', async function () {
            const file = input.files?.[0];

            if (!file) {
                input.remove();
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Foto terlalu besar',
                    text: 'Ukuran setiap foto maksimal 5 MB.'
                });
                input.remove();
                return;
            }

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Format foto tidak didukung',
                    text: 'Pilih foto berformat JPG, PNG, atau WEBP.'
                });
                input.remove();
                return;
            }

            let uploadFile = await compressPhotoForUpload(file);
            if (uploadFile !== file && typeof DataTransfer === 'function') {
                const transfer = new DataTransfer();
                transfer.items.add(uploadFile);
                input.files = transfer.files;
            } else if (uploadFile !== file) {
                uploadFile = file;
            }

            form.querySelectorAll('input[data-after-upload="true"]').forEach(oldInput => {
                if (oldInput !== input && oldInput.dataset.itemId === String(itemId)) {
                    oldInput.remove();
                }
            });

            tampilkanPratinjauFoto(box, uploadFile, 'Foto sesudah dicuci');
            box.classList.remove('border-dashed');
            box.dataset.afterPhotoSelected = 'true';
        });

        if (capture) {
            ambilFotoDariKamera(input, form, box);
        } else {
            form.appendChild(input);
            input.click();
        }
    }

    document.addEventListener('click', function (event) {
        const box = event.target.closest('.upload-box-trigger-after');

        if (!box || !box.closest('[data-photo-type="after"]')) return;

        const container = box.closest('.item-foto-after-container');
        const form = box.closest('form');

        if (!container || !form) {
            console.error('Container barang atau form tidak ditemukan.');
            return;
        }

        const itemId = container.dataset.itemId;

        if (!itemId) {
            console.error('data-item-id tidak ditemukan.');
            return;
        }

        activeBox = box;
        activeForm = form;
        activeItemId = String(itemId);

        const foto = box.querySelector('img');

        if (!foto) {
            bukaSheet();
            return;
        }

        Swal.fire({
            title: 'Foto After',
            text: 'Pilih tindakan untuk foto ini.',
            icon: 'question',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Lihat Foto',
            denyButtonText: 'Ubah Foto',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb',
            denyButtonColor: '#eab308',
            cancelButtonColor: '#64748b',
            reverseButtons: true
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire({
                    imageUrl: foto.dataset.photoZoom || foto.src,
                    imageAlt: foto.alt || 'Foto After',
                    showCloseButton: true,
                    showConfirmButton: false,
                    width: 'min(92vw, 900px)',
                    background: '#0f172a',
                    customClass: { image: 'max-h-[80vh] object-contain' }
                });
            } else if (result.isDenied) {
                bukaSheet();
            }
        });
    });

    document.addEventListener('submit', function (event) {
        if (event.defaultPrevented) return;
        const form = event.target;

        if (form.id !== 'form-pesanan') return;

        const status = form.querySelector('[name="status"]')?.value;

        if (!['Selesai', 'Diambil'].includes(status)) return;

        const itemCards = form.querySelectorAll('.item-dark-container');
        const afterContainers = Array.from(
            form.querySelectorAll('.item-foto-after-container')
        );

        for (const itemCard of itemCards) {
            const itemId = itemCard.dataset.itemId;

            const afterContainer = afterContainers.find(
                container => container.dataset.itemId === itemId
            );

            const afterBox = afterContainer?.querySelector(
                '.upload-box-trigger-after'
            );

            const fotoAfter = afterBox?.querySelector('img');

            if (!fotoAfter) {
                event.preventDefault();

                Swal.fire({
                    icon: 'warning',
                    title: 'Foto After Belum Lengkap',
                    text: `Upload semua foto After sebelum status menjadi ${status}.`,
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#2563eb'
                }).then(() => {
                    afterBox?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                });

                return;
            }
        }
    });

    cameraBtn.addEventListener('click', function () {
        const box = activeBox;
        const form = activeForm;
        const itemId = activeItemId;

        tutupSheet();
        buatInput(form, itemId, box, true);
    });

    galleryBtn.addEventListener('click', function () {
        const box = activeBox;
        const form = activeForm;
        const itemId = activeItemId;

        tutupSheet();
        buatInput(form, itemId, box, false);
    });

    cancelBtn.addEventListener('click', tutupSheet);
    backdrop.addEventListener('click', tutupSheet);
}

// 6. Master-Detail Order Selection:
// - On Desktop: Seamless in-place switch on right panel (Persis 100% Desain Asli)
// - On Mobile: Navigate to detail_pesanan.php without scrolling
const PESANAN_RETURN_STATE_KEY = 'kickdropshoe.pesanan.return-state';

function bacaStateKembaliPesanan() {
    try {
        const raw = sessionStorage.getItem(PESANAN_RETURN_STATE_KEY);
        if (!raw) return null;

        const state = JSON.parse(raw);
        if (!state || Date.now() - state.createdAt > 8 * 60 * 60 * 1000) {
            sessionStorage.removeItem(PESANAN_RETURN_STATE_KEY);
            return null;
        }

        return state;
    } catch (error) {
        return null;
    }
}

function simpanStateKembaliPesanan(orderId) {
    if (!orderId) return;

    try {
        sessionStorage.setItem(PESANAN_RETURN_STATE_KEY, JSON.stringify({
            orderId: String(orderId),
            listUrl: window.location.pathname + window.location.search,
            createdAt: Date.now()
        }));
    } catch (error) {
        // Penyimpanan sesi bisa tidak tersedia pada mode privat tertentu.
    }
}

function initNavigasiKembaliPesanan() {
    document.addEventListener('click', event => {
        if (event.defaultPrevented) return;

        const link = event.target.closest('a[href]');
        const state = bacaStateKembaliPesanan();
        if (!link || !state) return;

        let tujuan;
        try {
            tujuan = new URL(link.href, window.location.origin);
        } catch (error) {
            return;
        }

        if (tujuan.origin !== window.location.origin || tujuan.pathname !== '/pesanan') return;

        event.preventDefault();
        window.location.assign(state.listUrl || '/pesanan');
    });

    document.addEventListener('submit', event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;

        let actionPath;
        try {
            actionPath = new URL(form.action, window.location.origin).pathname;
        } catch (error) {
            return;
        }

        if (actionPath !== '/pesanan/simpanEdit') return;

        const state = bacaStateKembaliPesanan();
        if (!state?.listUrl) return;

        let input = form.querySelector('input[name="return_url"]');
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'return_url';
            form.appendChild(input);
        }
        input.value = state.listUrl;
    });

    window.addEventListener('pageshow', event => {
        if (!event.persisted || window.location.pathname !== '/pesanan') return;
        try {
            sessionStorage.removeItem(PESANAN_RETURN_STATE_KEY);
        } catch (error) {
            // Abaikan jika sessionStorage dinonaktifkan browser.
        }
    });
}

function initMasterDetailOrders() {
    const cards = document.querySelectorAll('.order-card-item');

    if (!cards.length) return;

    const returnState = bacaStateKembaliPesanan();

    const detailCache = new Map();
    let activeRequestController = null;
    let selectedOrderId = null;
    let currentStatus = '';

    const el = {
        title: document.getElementById('detail-title'),
        subtitle: document.getElementById('detail-subtitle'),
        dateIn: document.getElementById('detail-date-in'),
        dateOut: document.getElementById('detail-date-out'),
        dateEstimasi: document.getElementById('detail-estimasi'),
        statusPay: document.getElementById('detail-status-pay'),
        dropPoint: document.getElementById('detail-drop-point'),
        status: document.getElementById('detail-status-select'),
        itemsCount: document.getElementById('detail-items-count'),
        items: document.getElementById('detail-items-container'),
        total: document.getElementById('detail-total'),
        whatsappCustomer: document.getElementById('detail-whatsapp-customer'),
        edit: document.getElementById('detail-edit-link'),
        aktivitas: document.getElementById('aktivitas-link'),
        invoice: document.getElementById('detail-invoice-link'),
        sendDocumentation: document.getElementById('btn-kirim-dokumentasi')
    };

    function rupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function aturPilihanStatus(status) {
        if (!el.status) return;
        const statuses = ['Menunggu', 'Diproses', 'Selesai', 'Diambil'];
        const index = statuses.indexOf(status);
        Array.from(el.status.options).forEach(option => {
            const optionIndex = statuses.indexOf(option.value);
            option.disabled = index < 0 || Math.abs(optionIndex - index) > 1;
        });
    }

    function tanggal(value) {
        if (!value) return 'Belum selesai';

        const date = new Date(value);

        return Number.isNaN(date.getTime())
            ? value
            : date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                timeZone: 'UTC'
            });
    }

    function formatNomorWhatsApp(nomor) {
        let hasil = String(nomor || '').replace(/\D/g, '');

        if (hasil.startsWith('0')) {
            hasil = '62' + hasil.substring(1);
        } else if (hasil.startsWith('8')) {
            hasil = '62' + hasil;
        }

        return hasil;
    }

    function tandaiKembaliKeDaftar(orderId) {
        simpanStateKembaliPesanan(orderId || selectedOrderId);
    }

    function buatUrlFoto(foto) {
        if (!foto) return '';

        const namaFile = String(foto).split('/').pop();

        return window.location.origin +
            '/dokumentasi/' +
            encodeURIComponent(namaFile);
    }

    function aturTombolDokumentasi(pesanan, barang) {
        if (!el.sendDocumentation) return;

        const nomor = formatNomorWhatsApp(pesanan.no_hp);

        const semuaFotoTersedia = barang.length > 0 &&
            barang.every(item => item.foto_sesudah);

        const bisaKirim = nomor.length >= 10 && semuaFotoTersedia;

        el.sendDocumentation.disabled = !bisaKirim;

        el.sendDocumentation.classList.toggle('bg-slate-200', !bisaKirim);
        el.sendDocumentation.classList.toggle('text-slate-400', !bisaKirim);
        el.sendDocumentation.classList.toggle('cursor-not-allowed', !bisaKirim);

        el.sendDocumentation.classList.toggle('bg-brand-yellow', bisaKirim);
        el.sendDocumentation.classList.toggle('text-slate-900', bisaKirim);
        el.sendDocumentation.classList.toggle('cursor-pointer', bisaKirim);

        el.sendDocumentation.onclick = null;

        if (!bisaKirim) return;


        el.sendDocumentation.onclick = function () {
            const daftarFoto = barang.map((item, index) => {
                return `${index + 1}. ${item.nama_barang || 'Barang'}\n${buatUrlFoto(item.foto_sesudah)}`;
            }).join('\n\n');

            const kodePesanan = String(pesanan.kode_pesanan || '-').replace(/^#+/, '');

            const pesan = [
                `Halo Kak ${pesanan.nama_customer || 'Customer'},`,
                '',
                'Terima kasih telah mempercayakan perawatan barang Anda kepada *KickDropShoe*.',
                '',
                'Kami informasikan bahwa pesanan Anda telah selesai dikerjakan.',
                '',
                '*DETAIL PESANAN*',
                `Kode Pesanan: #${kodePesanan}`,
                `Jumlah Barang: ${barang.length} item`,
                '',
                '*DOKUMENTASI FOTO AFTER*',
                '',
                daftarFoto,
                '',
                'Semoga hasil pengerjaan kami memuaskan dan membuat barang Anda kembali bersih serta nyaman digunakan.',
                '',
                'Terima kasih telah menggunakan layanan *KickDropShoe*!',
                '',
                'Salam bersih,',
                '*Tim KickDropShoe*'
            ].join('\n');

            const url = `https://wa.me/${nomor}?text=${encodeURIComponent(pesan)}`;

            window.open(url, '_blank', 'noopener,noreferrer');
        };
    }

    function buatElemen(tag, className, text) {
        const node = document.createElement(tag);

        node.className = className;
        node.textContent = text ?? '';

        return node;
    }

    function tampilkanBarang(barang) {
        if (!el.items) return;

        el.items.replaceChildren();

        if (!barang.length) {
            el.items.appendChild(
                buatElemen(
                    'p',
                    'text-xs text-slate-500',
                    'Belum ada detail barang.'
                )
            );

            return;
        }

        barang.forEach(function (item) {
            const card = buatElemen(
                'div',
                'p-4 border border-slate-200 rounded-2xl flex justify-between items-center bg-white',
                ''
            );

            const left = buatElemen(
                'div',
                'flex items-center gap-4',
                ''
            );

            const photoBox = buatElemen(
                'div',
                'w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-slate-200 overflow-hidden',
                ''
            );

            if (item.foto_before) {
                const img = document.createElement('img');

                img.src = '/' + String(item.foto_before).replace(/^\/+/, '');
                img.alt = 'Foto ' + (item.nama_barang || 'barang');
                img.className = 'w-full h-full object-cover';
                img.loading = 'lazy';
                img.decoding = 'async';

                photoBox.appendChild(img);
            } else {
                photoBox.appendChild(
                    buatElemen('i', 'fas fa-camera text-lg', '')
                );
            }

            const info = buatElemen('div', '', '');

            const heading = buatElemen(
                'h5',
                'font-extrabold text-slate-900 text-sm',
                ''
            );

            heading.appendChild(
                document.createTextNode(
                    [item.nama_barang, item.merk]
                        .filter(Boolean)
                        .join(' ')
                )
            );

            if (item.warna) {
                heading.appendChild(document.createTextNode(' '));

                heading.appendChild(
                    buatElemen(
                        'span',
                        'text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded ml-1',
                        item.warna
                    )
                );
            }

            const serviceList = buatElemen(
                'div',
                'text-xs text-slate-500 space-y-0.5 mt-1 font-medium',
                ''
            );

            if (item.nama_layanan) {
                serviceList.appendChild(
                    buatElemen(
                        'p',
                        '',
                        item.nama_layanan + ' (' + rupiah(item.harga_satuan) + ')'
                    )
                );
            }

            (item.treatments || []).forEach(function (treatment) {
                const treatmentName = String(treatment.nama_treatment || '');
                const isPriorityService = ['express', 'prioritas'].includes(
                    treatmentName.trim().toLowerCase()
                );

                serviceList.appendChild(
                    buatElemen(
                        'p',
                        isPriorityService ? 'font-extrabold text-slate-800' : '',
                        treatmentName + ' (' + rupiah(treatment.harga) + ')'
                    )
                );
            });

            if (item.catatan) {
                serviceList.appendChild(
                    buatElemen(
                        'p',
                        '',
                        'Catatan: ' + item.catatan
                    )
                );
            }

            info.append(heading, serviceList);
            left.append(photoBox, info);

            const price = buatElemen(
                'span',
                'font-black text-slate-900 text-sm',
                rupiah(item.subtotal)
            );

            card.append(left, price);
            el.items.appendChild(card);
        });
    }

    async function pilihPesanan(card) {
        const id = card.dataset.id;

        if (!id || selectedOrderId === id) return;
        selectedOrderId = id;
        if (el.status) el.status.disabled = true;
        if (activeRequestController) {
            activeRequestController.abort();
            activeRequestController = null;
        }

        if (el.sendDocumentation) {
            el.sendDocumentation.disabled = true;
            el.sendDocumentation.onclick = null;
        }

        if (window.innerWidth >= 1024) {
            cards.forEach(function (item) {
                item.classList.remove(
                    'border-brand-yellow',
                    'border-2',
                    'bg-yellow-50/30',
                    'shadow-sm',
                    'relative'
                );

                item.classList.add(
                    'border',
                    'border-slate-200',
                    'bg-white'
                );
            });

            card.classList.remove(
                'border',
                'border-slate-200',
                'bg-white'
            );

            card.classList.add(
                'border-2',
                'border-brand-yellow',
                'bg-yellow-50/30',
                'shadow-sm',
                'relative'
            );
        }

        if (el.title) {
            el.title.textContent = 'Memuat detail pesanan...';
        }

        if (el.items) {
            el.items.replaceChildren(
                buatElemen(
                    'p',
                    'text-xs text-slate-500',
                    'Mengambil data dari database...'
                )
            );
        }

        try {
            let result = detailCache.get(id);

            if (!result) {
                activeRequestController = new AbortController();
                const response = await fetch(
                    '/pesanan/detail-data?id=' + encodeURIComponent(id),
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin',
                        signal: activeRequestController.signal
                    }
                );

                result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal memuat detail pesanan.');
                }

                if (selectedOrderId !== id) return;
                detailCache.set(id, result);
            }

            if (selectedOrderId !== id) return;

            const p = result.pesanan;
            const barang = result.barang || [];

            if (el.title) {
                el.title.textContent =
                    'Detail Pesanan ' + (p.kode_pesanan || '');
            }

            if (el.subtitle) {
                el.subtitle.textContent =
                    (p.nama_customer || '-') + ' • ' + (p.no_hp || '-');
            }

            if (el.dateIn) {
                el.dateIn.textContent = tanggal(p.tanggal_masuk);
            }

            if (el.dateOut) {
                el.dateOut.textContent = tanggal(p.tanggal_selesai);
            }

            if (el.dateEstimasi) {
                el.dateEstimasi.textContent = p.estimasi_selesai
                    ? tanggal(p.estimasi_selesai)
                    : '-';
            }

            if (el.dropPoint) {
                el.dropPoint.textContent = p.alamat_lokasi || '-';
            }

            if (el.total) {
                el.total.textContent = rupiah(p.total_bayar);
            }

            if (el.statusPay) {
                el.statusPay.replaceChildren();

                const payment = buatElemen(
                    'span',
                    'font-extrabold px-2 py-0.5 rounded text-[10px]',
                    (p.status_bayar || '-') + (p.metode_bayar ? ' – ' + p.metode_bayar : '')
                );

                if (p.status_bayar === 'Lunas') {
                    payment.classList.add(
                        'text-emerald-600',
                        'bg-emerald-100'
                    );
                } else {
                    payment.classList.add(
                        'text-slate-600',
                        'bg-slate-100'
                    );
                }

                el.statusPay.appendChild(payment);
            }

            if (el.status) {
                el.status.value = p.status || '';
                currentStatus = p.status || '';
                aturPilihanStatus(currentStatus);
                el.status.disabled = false;
            }

            if (el.itemsCount) {
                el.itemsCount.textContent =
                    'Daftar Barang (' + barang.length + ' Item)';
            }

            tampilkanBarang(barang);

            if (typeof tampilkanDokumentasiFoto === 'function') {
                tampilkanDokumentasiFoto(barang, p.id_pesanan, () => {
                    if (selectedOrderId === String(p.id_pesanan)) aturTombolDokumentasi(p, barang);
                });
            }

            if (el.whatsappCustomer) {
                el.whatsappCustomer.textContent =
                    (p.nama_customer || '-') + ' • ' + (p.no_hp || '-');
            }

            if (el.edit) {
                el.edit.href =
                    '/pesanan/edit?id=' + encodeURIComponent(p.id_pesanan);
            }
            
            if (el.aktivitas) {
                el.aktivitas.href =
                    '/pesanan/aktivitas?id=' + encodeURIComponent(p.id_pesanan);
            }

            aturTombolDokumentasi(p, barang);

            if (el.invoice) {
                el.invoice.href =
                    '/invoice?id=' + encodeURIComponent(p.id_pesanan);
            }

        } catch (error) {
            if (error.name === 'AbortError') return;
            if (selectedOrderId === id) selectedOrderId = null;
            activeRequestController = null;
            console.error('Gagal memuat detail pesanan:', error);

            if (el.title) {
                el.title.textContent = 'Gagal memuat detail';
            }

            if (el.items) {
                el.items.replaceChildren(
                    buatElemen(
                        'p',
                        'text-xs text-red-600',
                        error.message || 'Terjadi kesalahan saat memuat data.'
                    )
                );
            }
            if (el.status) el.status.disabled = true;
        }
    }

    if (el.status) {
        el.status.addEventListener('change', async function () {
            const idPesanan = selectedOrderId;
            const statusBaru = el.status.value;
            if (!idPesanan || !statusBaru || statusBaru === currentStatus) return;

            const statusLama = currentStatus;
            el.status.disabled = true;

            try {
                const response = await fetch('/pesanan/updateStatus', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        id_pesanan: idPesanan,
                        status: statusBaru,
                        csrf_token: document.getElementById('pesanan-csrf-data')?.dataset.token
                    })
                });
                const result = await response.json();
                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Status gagal diperbarui.');
                }

                const cache = detailCache.get(idPesanan);
                if (cache?.pesanan) {
                    cache.pesanan.status = statusBaru;
                    cache.pesanan.tanggal_selesai = result.tanggal_selesai;
                }

                const masihTerpilih = selectedOrderId === idPesanan;
                if (masihTerpilih) {
                    currentStatus = statusBaru;
                    el.status.value = statusBaru;
                    aturPilihanStatus(currentStatus);
                    if (el.dateOut) el.dateOut.textContent = tanggal(result.tanggal_selesai);
                    el.status.disabled = false;
                }

                const card = Array.from(cards).find(item => item.dataset.id === String(idPesanan));
                const badge = card?.querySelector('.order-status-badge');
                if (badge) {
                    badge.textContent = statusBaru;
                    badge.classList.remove('bg-slate-100', 'text-slate-600', 'bg-yellow-100', 'text-yellow-800', 'bg-emerald-100', 'text-emerald-700');
                    const style = {
                        Menunggu: ['bg-slate-100', 'text-slate-600'],
                        Diproses: ['bg-yellow-100', 'text-yellow-800'],
                        Selesai: ['bg-emerald-100', 'text-emerald-700'],
                        Diambil: ['bg-emerald-100', 'text-emerald-700']
                    }[statusBaru];
                    badge.classList.add(...style);
                }

                Swal.fire({ icon: 'success', title: 'Status diperbarui', text: result.message || 'Status pesanan berhasil diperbarui.' });
            } catch (error) {
                if (selectedOrderId === idPesanan) {
                    currentStatus = statusLama;
                    el.status.value = statusLama;
                    aturPilihanStatus(statusLama);
                    el.status.disabled = false;
                }
                const message = error.name === 'TypeError'
                    ? 'Koneksi bermasalah. Periksa jaringan lalu coba lagi.'
                    : error.message;
                Swal.fire({ icon: 'error', title: 'Status belum berubah', text: message || 'Status gagal diperbarui.' });
            }
        });
    }

    cards.forEach(function (card) {
        card.addEventListener('click', function (clickEvent) {
            if (window.innerWidth < 1024) {
                if (clickEvent.target.closest('a')) {
                    const linkDetail = clickEvent.target.closest('a[href*="/pesanan/detail"]');
                    if (linkDetail) tandaiKembaliKeDaftar(card.dataset.id);
                    return;
                }

                tandaiKembaliKeDaftar(card.dataset.id);
                window.location.href = '/pesanan/detail?id=' + encodeURIComponent(card.dataset.id);
                return;
            }

            pilihPesanan(card);
        });
    });

    [el.edit, el.aktivitas, el.invoice].forEach(link => {
        link?.addEventListener('click', () => tandaiKembaliKeDaftar(selectedOrderId));
    });

    if (returnState && window.location.pathname === '/pesanan') {
        const selectedCard = Array.from(cards).find(card => card.dataset.id === String(returnState.orderId));
        try {
            sessionStorage.removeItem(PESANAN_RETURN_STATE_KEY);
        } catch (error) {
            // Abaikan jika sessionStorage dinonaktifkan browser.
        }
        if (selectedCard) requestAnimationFrame(() => pilihPesanan(selectedCard));
    }

}

// 7. Order Filter
function initOrderFilter() {
    const searchInput = document.querySelector('#order-search-input');
    const statusSelect = document.querySelector('#order-status-select');
    const filterForm = document.querySelector('#order-filter-form');

    if (!filterForm) return;

    let searchTimer;
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => filterForm.requestSubmit(), 350);
        });
    }
    if (statusSelect) statusSelect.addEventListener('change', () => filterForm.requestSubmit());
}


function tampilkanDokumentasiFoto(barang, idPesanan, setelahFotoDiubah = null) {
    const beforeContainer = document.getElementById('detail-photos-before');
    const afterContainer = document.getElementById('detail-photos-after');

    if (!beforeContainer || !afterContainer) return;

    function aturGrid(container, jumlah) {
        const kolom = Math.min(2, Math.max(1, jumlah));

        container.style.gridTemplateColumns =
            `repeat(${kolom}, minmax(0, 1fr))`;
    }

    aturGrid(beforeContainer, barang.length);
    aturGrid(afterContainer, barang.length);

    beforeContainer.replaceChildren();
    afterContainer.replaceChildren();

    function buatKartuFoto(item, jenis) {
        const path = jenis === 'before'
            ? item.foto_before
            : item.foto_sesudah;

        const card = document.createElement('div');
        card.className = 'min-w-0';

        const title = document.createElement('p');
        title.className = 'text-xs font-bold text-slate-700 mb-2';
        title.textContent = [item.nama_barang, item.merk]
            .filter(Boolean)
            .join(' ') || 'Barang';

        const box = document.createElement('div');
        box.className = 'w-full h-40 bg-slate-200 rounded-2xl overflow-hidden border border-slate-200 flex flex-col items-center justify-center gap-2 text-slate-400';

        if (path) {
            const img = document.createElement('img');
            img.src = '/' + String(path).replace(/^\/+/, '');
            img.alt = jenis === 'before'
                ? 'Foto sebelum dicuci'
                : 'Foto sesudah dicuci';
            img.className = 'w-full h-full object-cover';
            img.loading = 'lazy';
            img.decoding = 'async';
            img.dataset.photoZoom = img.src;
            img.classList.add('cursor-zoom-in');

            img.onerror = function () {
                box.replaceChildren();

                const icon = document.createElement('i');
                icon.className = 'fas fa-camera text-3xl';

                const text = document.createElement('span');
                text.className = 'text-xs font-medium';
                text.textContent = 'Foto gagal dimuat';

                box.append(icon, text);
            };

            box.appendChild(img);
        } else {
            const icon = document.createElement('i');
            icon.className = 'fas fa-camera text-3xl';

            const text = document.createElement('span');
            text.className = 'text-xs font-medium';
            text.textContent = 'Foto belum tersedia';

            box.append(icon, text);
        }

        const actions = document.createElement('div');
        actions.className = 'flex gap-2 mt-2';
        const buttonClass = 'flex-1 px-2 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold transition';

        const buatInputFoto = (gunakanKamera) => {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/jpeg,image/png,image/webp';
            input.hidden = true;
            document.body.appendChild(input);

            input.addEventListener('cancel', () => input.remove(), { once: true });
            input.addEventListener('change', async () => {
                const file = input.files?.[0];
                if (!file) {
                    input.remove();
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    input.remove();
                    Swal.fire({ icon: 'warning', title: 'Foto terlalu besar', text: 'Ukuran foto maksimal 5 MB.' });
                    return;
                }
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                    input.remove();
                    Swal.fire({ icon: 'warning', title: 'Format foto tidak didukung', text: 'Pilih foto berformat JPG, PNG, atau WEBP.' });
                    return;
                }

                const fotoUpload = await compressPhotoForUpload(file);
                const formData = new FormData();
                formData.append('csrf_token', document.getElementById('pesanan-csrf-data')?.dataset.token || '');
                formData.append('id_pesanan', String(idPesanan));
                formData.append('id_detail_pesanan', String(item.id_detail_pesanan));
                formData.append('jenis', jenis);
                formData.append('foto', fotoUpload, fotoUpload.name);

                Swal.fire({ title: 'Mengunggah foto…', allowOutsideClick: false, allowEscapeKey: false, didOpen: () => Swal.showLoading() });
                try {
                    const response = await fetch('/pesanan/updateFoto', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' }
                    });
                    const result = await response.json();
                    if (!response.ok || !result.success) throw new Error(result.message || 'Foto gagal diperbarui.');

                    const property = jenis === 'before' ? 'foto_before' : 'foto_sesudah';
                    item[property] = result.path;
                    const img = document.createElement('img');
                    img.src = '/' + String(result.path).replace(/^\/+/, '') + '?v=' + Date.now();
                    img.alt = jenis === 'before' ? 'Foto sebelum dicuci' : 'Foto sesudah dicuci';
                    img.className = 'w-full h-full object-cover cursor-zoom-in';
                    img.loading = 'lazy';
                    img.decoding = 'async';
                    img.dataset.photoZoom = img.src;
                    box.replaceChildren(img);
                    box.classList.remove('text-slate-400');
                    if (typeof setelahFotoDiubah === 'function') setelahFotoDiubah();
                    Swal.fire({ icon: 'success', title: 'Foto diperbarui', text: result.message });
                } catch (error) {
                    const pesan = error.name === 'TypeError'
                        ? 'Koneksi bermasalah. Periksa jaringan lalu coba lagi.'
                        : error.message;
                    Swal.fire({ icon: 'error', title: 'Foto belum diperbarui', text: pesan || 'Silakan coba lagi.' });
                } finally {
                    input.remove();
                }
            }, { once: true });

            if (gunakanKamera) {
                ambilFotoDariKamera(input, document.body, box);
            } else {
                input.click();
            }
        };

        const galleryButton = document.createElement('button');
        galleryButton.type = 'button';
        galleryButton.className = buttonClass;
        galleryButton.textContent = 'Pilih Foto';
        galleryButton.addEventListener('click', () => buatInputFoto(false));

        const cameraButton = document.createElement('button');
        cameraButton.type = 'button';
        cameraButton.className = buttonClass;
        cameraButton.textContent = 'Kamera';
        cameraButton.addEventListener('click', () => buatInputFoto(true));
        actions.append(galleryButton, cameraButton);

        card.append(title, box, actions);
        return card;
    }

    if (!barang.length) {
        const empty = document.createElement('p');
        empty.className = 'text-xs text-slate-400';
        empty.textContent = 'Belum ada barang.';
        beforeContainer.appendChild(empty.cloneNode(true));
        afterContainer.appendChild(empty);
        return;
    }

    barang.forEach(function (item) {
        beforeContainer.appendChild(buatKartuFoto(item, 'before'));
        afterContainer.appendChild(buatKartuFoto(item, 'after'));
    });
}

function generateSpeedTreatments(itemId, selectedTreatmentId = 'reguler') {
    const container = document.querySelector(`#item-container-${itemId} .speed-container`);
    if (!container) return;

    const treatments = window.TREATMENT_KECEPATAN || [];

    const options = [
        {
            id_treatment_tambahan: 'reguler',
            nama_treatment: 'Reguler',
            harga_min: 0,
            estimasi_min_hari: 4,
            estimasi_max_hari: 5
        },
        ...treatments
    ];

    container.innerHTML = options.map(item => {
        const id = String(item.id_treatment_tambahan);
        const name = String(item.nama_treatment).toLowerCase();
        const checked = id === String(selectedTreatmentId);
        const price = Number(item.harga_min || 0);
        const min = Number(item.estimasi_min_hari || 0);
        const max = Number(item.estimasi_max_hari || min);

        return `
            <label class="p-3 border ${checked
                ? 'border-2 border-brand-yellow bg-brand-yellow/10'
                : 'border-slate-700'
            } rounded-xl flex flex-col items-center justify-center cursor-pointer transition">
                <input
                    type="radio"
                    name="speed[${itemId}]"
                    value="${id}"
                    data-speed-name="${name}"
                    data-price="${price}"
                    ${checked ? 'checked' : ''}
                    onchange="updateItemSubtotal(${itemId})"
                    class="text-brand-yellow mb-1"
                >
                <span class="speed-title text-[10px] font-bold ${checked ? 'text-brand-yellow' : 'text-slate-400'}">${item.nama_treatment}</span>
                ${id !== 'reguler' ? `
                    <span class="text-[9px] text-slate-400">
                        ${min}–${max} Hari • +${price.toLocaleString('id-ID')}
                    </span>
                ` : ''}
            </label>
        `;
    }).join('');

    const card = document.querySelector(`#item-container-${itemId}`);
    if (card) {
        updateSpeedAvailability(itemId, card.dataset.selectedCategory || '');
    }
}

function generateExtraTreatments(itemId, selectedTreatmentIds = [], savedPrices = {}) {
    const container = document.querySelector(
        `#item-container-${itemId} .extra-treatment-container`
    );

    if (!container) return;

    const treatments = window.TREATMENT_TAMBAHAN || [];
    const selectedIds = selectedTreatmentIds.map(String);

    container.innerHTML = treatments.map(item => {
        const id = String(item.id_treatment_tambahan);
        const checked = selectedIds.includes(id);
        const price = Number(item.harga_min || 0);
        const min = Number(item.estimasi_min_hari || 0);
        const max = Number(item.estimasi_max_hari || min);

        return `
            <label class="flex justify-between items-center p-3.5 border border-slate-700/90 bg-slate-800/50 rounded-xl cursor-pointer hover:border-slate-500 transition">
                <div class="flex items-center gap-3">
                    <input
                        type="checkbox"
                        name="treatment_tambahan[${itemId}][]"
                        value="${id}"
                        data-price="${price}"
                        data-manual="${item.harga_manual ? 1 : 0}"
                        ${checked ? 'checked' : ''}
                        onchange="updateItemSubtotal(${itemId})"
                        class="extra-check-${itemId} w-4 h-4 rounded text-brand-yellow bg-slate-900 border-slate-600 focus:ring-brand-yellow"
                    >
                    <span class="text-xs font-bold text-white">
                        ${item.nama_treatment} (${item.nama_treatment.toLowerCase() === 'pipis hewan' ? max : `${min}–${max}`} Hari)
                    </span>
                </div>
                <span class="text-xs font-bold text-brand-yellow">
                    ${item.harga_manual
                ? '+' + price.toLocaleString('id-ID') + ' – ' + Number(item.harga_max).toLocaleString('id-ID')
                : (price > 0 ? '+' + price.toLocaleString('id-ID') : 'Free')}
                </span>
            </label>
            ${manualPriceHtml(itemId, item, checked, savedPrices[id])}
        `;
    }).join('');
}

function initCustomerDropdown() {
    const container = document.getElementById('customer-field');
    const inputNama = document.getElementById('nama_pelanggan');
    const inputWa = document.getElementById('no_wa');
    const dropdown = document.getElementById('customer-dropdown');
    const toggleButton = document.getElementById('toggle-customer-dropdown');
    const options = document.querySelectorAll('.customer-option');
    const emptyMessage = document.getElementById('customer-empty');

    if (!container || !inputNama || !inputWa || !dropdown || !toggleButton) return;

    function filterCustomers() {
        const keyword = inputNama.value.toLowerCase().trim();
        let found = 0;

        options.forEach(option => {
            const nama = option.dataset.nama.toLowerCase();
            const noWa = option.dataset.noWa.toLowerCase();

            const cocok = nama.includes(keyword) || noWa.includes(keyword);

            option.classList.toggle('hidden', !cocok);

            if (cocok) found++;
        });

        emptyMessage.classList.toggle('hidden', found > 0);
    }

    function openDropdown() {
        dropdown.classList.remove('hidden');
        filterCustomers();
    }

    function closeDropdown() {
        dropdown.classList.add('hidden');
    }

    inputNama.addEventListener('focus', openDropdown);

    inputNama.addEventListener('input', function () {
        openDropdown();

        const namaSaatIni = this.value.trim();

        const pelanggan = Array.from(options).find(option => {
            return option.dataset.nama === namaSaatIni;
        });

        if (!pelanggan) {
            inputWa.value = '';
        }
    });

    toggleButton.addEventListener('click', function () {
        if (dropdown.classList.contains('hidden')) {
            openDropdown();
            inputNama.focus();
        } else {
            closeDropdown();
        }
    });

    options.forEach(option => {
        option.addEventListener('click', function () {
            inputNama.value = this.dataset.nama;
            inputWa.value = this.dataset.noWa;

            closeDropdown();
        });
    });

    document.addEventListener('click', function (event) {
        if (!container.contains(event.target)) {
            closeDropdown();
        }
    });
}

function initCustomerEditDropdown() {
    const container = document.getElementById('customer-edit-field');
    const inputNama = document.getElementById('nama_customer');
    const inputWa = document.getElementById('no_wa');
    const dropdown = document.getElementById('customer-edit-dropdown');
    const toggleButton = document.getElementById('toggle-customer-edit-dropdown');
    const options = document.querySelectorAll('.customer-edit-option');
    const emptyMessage = document.getElementById('customer-edit-empty');

    if (!container || !inputNama || !inputWa || !dropdown || !toggleButton) return;

    function filterCustomers() {
        const keyword = inputNama.value.toLowerCase().trim();
        let found = 0;

        options.forEach(option => {
            const nama = option.dataset.nama.toLowerCase();
            const noWa = option.dataset.noWa.toLowerCase();
            const cocok = nama.includes(keyword) || noWa.includes(keyword);
            option.classList.toggle('hidden', !cocok);
            if (cocok) found++;
        });

        emptyMessage.classList.toggle('hidden', found > 0);
    }

    function openDropdown() {
        dropdown.classList.remove('hidden');
        filterCustomers();
    }

    function closeDropdown() {
        dropdown.classList.add('hidden');
    }

    inputNama.addEventListener('focus', openDropdown);

    inputNama.addEventListener('input', function () {
        openDropdown();
        const namaSaatIni = this.value.trim();
        const pelanggan = Array.from(options).find(option => option.dataset.nama === namaSaatIni);
        if (!pelanggan) inputWa.value = '';
    });

    toggleButton.addEventListener('click', function () {
        if (dropdown.classList.contains('hidden')) {
            openDropdown();
            inputNama.focus();
        } else {
            closeDropdown();
        }
    });

    options.forEach(option => {
        option.addEventListener('click', function () {
            inputNama.value = this.dataset.nama;
            inputWa.value = this.dataset.noWa;
            closeDropdown();
        });
    });

    document.addEventListener('click', function (event) {
        if (!container.contains(event.target)) closeDropdown();
    });
}

document.addEventListener('click', function (event) {
    const button = event.target.closest('.cat-btn');
    if (!button) return;

    const container = button.closest('.item-dark-container');
    if (!container) return;

    updateSpeedAvailability(container.dataset.itemId, button.dataset.category, true);
});

document.addEventListener('DOMContentLoaded', () => {
    console.log('KickDropShoe Engine Loaded.');
    initNavigasiKembaliPesanan();

    document.addEventListener('click', event => {
        const photo = event.target.closest('[data-photo-zoom]');
        if (!photo) return;

        // Foto After pada halaman edit memakai pilihan Lihat/Ubah khusus.
        if (photo.closest('.item-foto-after-container')) return;

        Swal.fire({
            imageUrl: photo.dataset.photoZoom,
            imageAlt: photo.alt || 'Foto dokumentasi pesanan',
            showCloseButton: true,
            showConfirmButton: false,
            width: 'min(92vw, 900px)',
            background: '#0f172a',
            customClass: { image: 'max-h-[80vh] object-contain' }
        });
    });

    const selectedData = window.TREATMENT_SELECTED || {};

    document.querySelectorAll('.item-dark-container').forEach(card => {
        const itemId = card.dataset.itemId;
        const saved = selectedData[itemId] || {
            speed_id: null,
            extra_ids: []
        };

        generateSpeedTreatments(
            itemId,
            saved.speed_id ?? 'reguler'
        );

        generateExtraTreatments(
            itemId,
            saved.extra_ids,
            saved.extra_prices
        );

        generateEditCategoryButtons(itemId);
        loadServicesForItem(itemId, card.dataset.selectedCategory);
    });

    initCategoryButtons();
    initExtraTreatmentCalculations();
    initPhotoUploads();
    initPhotoAfterUploads();
    initOrderFilter();
    initMasterDetailOrders();
    initAddItemButton();
    initEditAddItemButton();
    recalculateGrandTotal();
    initCustomerDropdown();
    initCustomerEditDropdown();
});
