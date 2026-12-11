import Chart from 'chart.js/auto';
import SweetAlert from 'sweetalert2';

// SweetAlert2 dengan warna tombol senada Tailwind; juga dipakai skrip inline di Blade lewat window.Swal.
const Swal = SweetAlert.mixin({ confirmButtonColor: '#4f46e5', confirmButtonText: 'Mengerti' });
window.Swal = Swal;

const sidebar = document.querySelector('[data-sidebar]');
const overlay = document.querySelector('[data-sidebar-overlay]');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const desktop = window.matchMedia('(min-width: 64rem)');

// Desktop: sidebar di-collapse ke kiri dan pilihannya diingat (atribut awal dipasang skrip di <head> layout).
// Mobile: sidebar berupa drawer dengan overlay.
function isSidebarOpen() {
    return desktop.matches
        ? !document.documentElement.hasAttribute('data-sidebar-collapsed')
        : !sidebar?.classList.contains('-translate-x-full');
}

function syncSidebarToggle() {
    sidebarToggle?.setAttribute('aria-expanded', isSidebarOpen() ? 'true' : 'false');
}

function setSidebar(open) {
    if (!sidebar || !overlay) {
        return;
    }

    if (desktop.matches) {
        document.documentElement.toggleAttribute('data-sidebar-collapsed', !open);
        localStorage.setItem('rentalgo.sidebarCollapsed', open ? '0' : '1');
    } else {
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
    }

    syncSidebarToggle();
}

sidebarToggle?.addEventListener('click', () => setSidebar(!isSidebarOpen()));

overlay?.addEventListener('click', () => setSidebar(false));

desktop.addEventListener('change', syncSidebarToggle);
syncSidebarToggle();

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && !desktop.matches) {
        setSidebar(false);
    }
});

document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
        const dialog = document.getElementById(trigger.dataset.modalOpen);
        dialog?.showModal();
    });
});

document.querySelectorAll('[data-modal-close]').forEach((button) => {
    button.addEventListener('click', () => {
        button.closest('dialog')?.close();
    });
});

document.querySelectorAll('dialog[data-modal]').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
});

const publicMenuToggle = document.querySelector('[data-public-menu-toggle]');
const publicMenu = document.querySelector('[data-public-menu]');

publicMenuToggle?.addEventListener('click', () => {
    if (!publicMenu) {
        return;
    }

    const isHidden = publicMenu.classList.toggle('hidden');
    publicMenuToggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
});

// Menu akun pelanggan di header publik: ikon pengguna membuka dropdown berisi Profil dan Keluar.
const accountMenu = document.querySelector('[data-account-menu]');

if (accountMenu) {
    const toggle = accountMenu.querySelector('[data-account-toggle]');
    const panel = accountMenu.querySelector('[data-account-panel]');

    const setOpen = (open) => {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
    };

    toggle.addEventListener('click', () => setOpen(panel.hidden));
    document.addEventListener('click', (event) => {
        if (!accountMenu.contains(event.target)) {
            setOpen(false);
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });
}

const bookingEstimator = document.querySelector('[data-booking-estimator]');

if (bookingEstimator) {
    const startInput = bookingEstimator.querySelector('[data-booking-start]');
    const endInput = bookingEstimator.querySelector('[data-booking-end]');
    const daysEl = bookingEstimator.querySelector('[data-estimate-days]');
    const totalEl = bookingEstimator.querySelector('[data-estimate-total]');
    const payNowEl = bookingEstimator.querySelector('[data-estimate-pay-now]');
    const planInputs = bookingEstimator.querySelectorAll('[data-payment-plan]');
    const dpRate = Number(bookingEstimator.dataset.dpRate || 0.3);

    const vehicleType = bookingEstimator.dataset.vehicleType;
    const dailyRate = Number(bookingEstimator.dataset.dailyRate || 0);
    const carInsuranceRate = Number(bookingEstimator.dataset.carInsuranceRate || 0.1);
    const motorcycleDiscountRate = Number(bookingEstimator.dataset.motorcycleDiscountRate || 0.1);
    const motorcycleMinDays = Number(bookingEstimator.dataset.motorcycleMinDays || 7);

    const rupiahFormatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0,
    });

    const updateEstimate = () => {
        if (!startInput?.value || !endInput?.value || !daysEl || !totalEl) {
            return;
        }

        const start = new Date(`${startInput.value}T00:00:00`);
        const end = new Date(`${endInput.value}T00:00:00`);

        if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) {
            daysEl.textContent = 'Tanggal tidak valid';
            totalEl.textContent = '—';
            if (payNowEl) {
                payNowEl.textContent = '—';
            }
            return;
        }

        const diffDays = Math.round((end - start) / 86400000) + 1;
        let total = dailyRate * diffDays;

        if (vehicleType === 'car') {
            total += total * carInsuranceRate;
        } else if (vehicleType === 'motorcycle' && diffDays >= motorcycleMinDays) {
            total -= total * motorcycleDiscountRate;
        }

        daysEl.textContent = `${diffDays} hari`;
        totalEl.textContent = `Rp ${rupiahFormatter.format(Math.round(total))}`;

        if (payNowEl) {
            const plan = [...planInputs].find((input) => input.checked)?.value;
            payNowEl.textContent = `Rp ${rupiahFormatter.format(Math.round(plan === 'dp' ? total * dpRate : total))}`;
        }
    };

    planInputs.forEach((input) => input.addEventListener('change', updateEstimate));

    startInput?.addEventListener('change', () => {
        if (endInput && startInput.value && (!endInput.value || endInput.value < startInput.value)) {
            endInput.value = startInput.value;
        }
        if (endInput && startInput.value) {
            endInput.min = startInput.value;
        }
        updateEstimate();
    });

    endInput?.addEventListener('change', updateEstimate);
    updateEstimate();
}

const rentalEstimator = document.querySelector('[data-rental-estimator]');

if (rentalEstimator) {
    const vehicleSelect = rentalEstimator.querySelector('[data-rental-vehicle]');
    const startInput = rentalEstimator.querySelector('[data-rental-start]');
    const endInput = rentalEstimator.querySelector('[data-rental-end]');
    const daysEl = rentalEstimator.querySelector('[data-rental-days]');
    const rateEl = rentalEstimator.querySelector('[data-rental-rate]');
    const ruleEl = rentalEstimator.querySelector('[data-rental-rule]');
    const totalEl = rentalEstimator.querySelector('[data-rental-total]');

    const carInsuranceRate = Number(rentalEstimator.dataset.carInsuranceRate || 0.1);
    const motorcycleDiscountRate = Number(rentalEstimator.dataset.motorcycleDiscountRate || 0.1);
    const motorcycleMinDays = Number(rentalEstimator.dataset.motorcycleMinDays || 7);

    const rupiahFormatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0,
    });

    const getVehicleConfig = () => {
        if (vehicleSelect) {
            const option = vehicleSelect.options[vehicleSelect.selectedIndex];
            return {
                type: option?.dataset.vehicleType || '',
                rate: Number(option?.dataset.dailyRate || 0),
            };
        }

        return {
            type: rentalEstimator.dataset.vehicleType || '',
            rate: Number(rentalEstimator.dataset.dailyRate || 0),
        };
    };

    const updateRentalEstimate = () => {
        if (!daysEl || !totalEl) {
            return;
        }

        const { type, rate } = getVehicleConfig();

        if (rateEl) {
            rateEl.textContent = rate > 0 ? `Rp ${rupiahFormatter.format(Math.round(rate))}` : '—';
        }

        if (!startInput?.value || !endInput?.value || !type || rate <= 0) {
            daysEl.textContent = '—';
            totalEl.textContent = '—';
            if (ruleEl) {
                ruleEl.textContent = 'Pilih kendaraan dan rentang tanggal untuk melihat estimasi biaya.';
            }
            return;
        }

        const start = new Date(`${startInput.value}T00:00:00`);
        const end = new Date(`${endInput.value}T00:00:00`);

        if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime()) || end < start) {
            daysEl.textContent = 'Tanggal tidak valid';
            totalEl.textContent = '—';
            return;
        }

        const diffDays = Math.round((end - start) / 86400000) + 1;
        let total = rate * diffDays;

        if (type === 'car') {
            total += total * carInsuranceRate;
            if (ruleEl) {
                ruleEl.textContent = `Termasuk asuransi mobil ${Math.round(carInsuranceRate * 100)}%.`;
            }
        } else if (type === 'motorcycle' && diffDays >= motorcycleMinDays) {
            total -= total * motorcycleDiscountRate;
            if (ruleEl) {
                ruleEl.textContent = `Diskon motor mingguan ${Math.round(motorcycleDiscountRate * 100)}% diterapkan (≥ ${motorcycleMinDays} hari).`;
            }
        } else if (ruleEl) {
            ruleEl.textContent = type === 'motorcycle'
                ? `Tarif standar motor (diskon ${Math.round(motorcycleDiscountRate * 100)}% mulai ${motorcycleMinDays} hari).`
                : 'Tarif standar.';
        }

        daysEl.textContent = `${diffDays} hari`;
        totalEl.textContent = `Rp ${rupiahFormatter.format(Math.round(total))}`;
    };

    vehicleSelect?.addEventListener('change', updateRentalEstimate);
    startInput?.addEventListener('change', () => {
        if (endInput && startInput.value && (!endInput.value || endInput.value < startInput.value)) {
            endInput.value = startInput.value;
        }
        if (endInput && startInput.value) {
            endInput.min = startInput.value;
        }
        updateRentalEstimate();
    });
    endInput?.addEventListener('change', updateRentalEstimate);
    updateRentalEstimate();
}

const paymentForm = document.querySelector('[data-payment-form]');

if (paymentForm) {
    const rentalSelect = paymentForm.querySelector('[data-payment-rental-select]');
    const amountInput = paymentForm.querySelector('[data-payment-amount]');
    const remainingEl = paymentForm.querySelector('[data-payment-remaining]');
    const statusSelect = paymentForm.querySelector('[data-payment-status]');
    const paidAtWrapper = paymentForm.querySelector('[data-paid-at-wrapper]');

    const rupiahFormatter = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0,
    });

    const syncPaymentRental = (fillAmount = false) => {
        if (!rentalSelect) {
            return;
        }

        const option = rentalSelect.options[rentalSelect.selectedIndex];
        const remaining = Number(option?.dataset.remaining || 0);

        if (remainingEl) {
            remainingEl.textContent = option?.value
                ? `Sisa tagihan: Rp ${rupiahFormatter.format(Math.round(remaining))}`
                : 'Pilih transaksi rental untuk melihat sisa tagihan.';
        }

        if (fillAmount && amountInput && remaining > 0) {
            amountInput.value = String(Math.round(remaining));
        }
    };

    const syncPaidAtVisibility = () => {
        if (!statusSelect || !paidAtWrapper) {
            return;
        }

        paidAtWrapper.classList.toggle('hidden', statusSelect.value !== 'paid');
    };

    rentalSelect?.addEventListener('change', () => syncPaymentRental(true));
    statusSelect?.addEventListener('change', syncPaidAtVisibility);
    syncPaymentRental(false);
    syncPaidAtVisibility();
}

// Toast SweetAlert2: hilang sendiri (progress bar), berhenti saat di-hover, bisa ditutup manual.
const toast = (options, onClick) => Swal.fire({
    toast: true,
    position: 'bottom-end',
    showConfirmButton: false,
    showCloseButton: true,
    timer: 6000,
    timerProgressBar: true,
    didOpen: (element) => {
        element.addEventListener('mouseenter', Swal.stopTimer);
        element.addEventListener('mouseleave', Swal.resumeTimer);
        element.addEventListener('click', (event) => {
            if (onClick && !event.target.closest('.swal2-close')) {
                // Tanpa stopPropagation, handler "klik di luar dropdown" langsung menutup dropdown yang baru dibuka.
                event.stopPropagation();
                onClick();
            }
        });
    },
    ...options,
});

// Pesan dari server (sukses, gagal, error validasi, lihat components/flash.blade.php):
// sukses berupa toast, gagal/validasi berupa dialog yang menunggu tombol "Mengerti".
const flash = document.querySelector('[data-flash]');

if (flash) {
    const messages = (type) => [...flash.querySelectorAll(`[data-flash-type="${type}"]`)].map((item) => item.textContent.trim());
    const validation = messages('validation');
    const problems = [...messages('error'), ...validation];
    const [success] = messages('success');

    if (problems.length > 0) {
        const list = document.createElement('ul');
        list.className = 'list-disc space-y-1 pl-5 text-left text-sm';
        problems.forEach((problem) => {
            const item = document.createElement('li');
            item.textContent = problem;
            list.appendChild(item);
        });

        Swal.fire({
            icon: 'error',
            title: validation.length > 0 ? 'Periksa kembali data Anda' : 'Gagal',
            ...(problems.length === 1 ? { text: problems[0] } : { html: list }),
        });
    } else if (success) {
        toast({ icon: 'success', title: 'Berhasil', text: success, timer: 4000 });
    }
}

// Notifikasi booking mandiri pelanggan: lonceng Admin/Staff dengan dropdown riwayat (seperti notifikasi YouTube).
// Polling tiap 5 detik (near real-time, tanpa WebSocket). Toast muncul sekali per booking lalu hilang sendiri.
const bookingBell = document.querySelector('[data-booking-notify]');

if (bookingBell) {
    const seenKey = 'rentalgo.lastSeenBookingId';
    const alertedKey = 'rentalgo.lastAlertedBookingId';
    const toggle = bookingBell.querySelector('[data-booking-toggle]');
    const panel = bookingBell.querySelector('[data-booking-panel]');
    const list = bookingBell.querySelector('[data-booking-list]');
    const empty = bookingBell.querySelector('[data-booking-empty]');
    const badge = bookingBell.querySelector('[data-booking-badge]');
    const relativeTime = new Intl.RelativeTimeFormat('id', { numeric: 'auto' });
    let latestId = 0;
    let unreadFrom = 0;
    let items = [];

    const setBadge = (count) => {
        badge.textContent = count > 9 ? '9+' : String(count);
        badge.classList.toggle('hidden', count === 0);
    };

    // Membuka dropdown berarti semua booking sudah dibaca dan tidak perlu diberi toast lagi.
    const markRead = () => {
        localStorage.setItem(seenKey, String(latestId));
        localStorage.setItem(alertedKey, String(latestId));
        setBadge(0);
    };

    const timeAgo = (iso) => {
        const seconds = Math.round((new Date(iso) - Date.now()) / 1000);
        const step = [['day', 86400], ['hour', 3600], ['minute', 60]].find(([, size]) => Math.abs(seconds) >= size);

        return step ? relativeTime.format(Math.round(seconds / step[1]), step[0]) : 'baru saja';
    };

    const render = () => {
        list.replaceChildren(...items.map((item) => {
            const row = document.createElement('li');
            const link = document.createElement('a');
            link.href = item.url;
            link.className = `block px-4 py-3 text-sm transition hover:bg-slate-50 ${item.id > unreadFrom ? 'bg-indigo-50' : ''}`;

            const title = document.createElement('p');
            title.className = 'font-semibold text-slate-900';
            title.textContent = `Booking baru ${item.code}`;

            const detail = document.createElement('p');
            detail.className = 'text-slate-600';
            detail.textContent = `${item.customer ?? 'Pelanggan'} · ${item.vehicle}`;

            const time = document.createElement('p');
            time.className = 'mt-0.5 text-xs text-slate-400';
            time.textContent = timeAgo(item.created_at);

            link.append(title, detail, time);
            row.appendChild(link);

            return row;
        }));
        empty.hidden = items.length > 0;
    };

    const setOpen = (open) => {
        if (panel.hidden !== open) {
            return;
        }

        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));

        if (open) {
            render();
            markRead();
        } else {
            unreadFrom = latestId;
        }
    };

    const announce = (fresh) => {
        const [newest] = fresh;

        if (fresh.length === 1) {
            toast(
                { icon: 'info', title: 'Booking baru', text: `${newest.code} · ${newest.customer ?? 'Pelanggan'} · ${newest.vehicle}` },
                () => { window.location.href = newest.url; },
            );

            return;
        }

        toast({ icon: 'info', title: `${fresh.length} booking baru`, text: 'Klik untuk melihat daftar notifikasi.' }, () => {
            Swal.close();
            setOpen(true);
        });
    };

    const pollBookings = async () => {
        if (document.hidden) {
            return;
        }

        const seen = localStorage.getItem(seenKey);
        const query = seen === null ? '' : `?after=${encodeURIComponent(seen)}`;

        try {
            const response = await fetch(`${bookingBell.dataset.bookingUrl}${query}`, {
                // X-Requested-With: polling bukan halaman yang dikunjungi, jangan dicatat sebagai "halaman sebelumnya".
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            latestId = data.latest_id;
            items = data.items;

            // Pertama kali, atau database di-reset: kondisi sekarang dianggap sudah dibaca.
            if (seen === null || latestId < Number(seen)) {
                markRead();
                unreadFrom = latestId;

                return;
            }

            // Dropdown sedang terbuka: booking baru langsung tampil di daftar, tidak perlu lencana/toast.
            if (!panel.hidden) {
                markRead();
                render();

                return;
            }

            unreadFrom = Number(seen);
            setBadge(data.count);

            const fresh = items.filter((item) => item.id > Number(localStorage.getItem(alertedKey) ?? seen));

            // Jangan menimpa pesan lain yang sedang tampil; booking ini diumumkan pada polling berikutnya.
            if (fresh.length > 0 && !Swal.isVisible()) {
                localStorage.setItem(alertedKey, String(latestId));
                announce(fresh);
            }
        } catch {
            // Jaringan terputus: coba lagi pada polling berikutnya.
        }
    };

    toggle.addEventListener('click', () => setOpen(panel.hidden));
    document.addEventListener('click', (event) => {
        if (!bookingBell.contains(event.target)) {
            setOpen(false);
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
    document.addEventListener('visibilitychange', pollBookings);
    setInterval(pollBookings, 5000);
    pollBookings();
}

const chartDataElement = document.getElementById('dashboard-chart-data');

if (chartDataElement) {
    const data = JSON.parse(chartDataElement.textContent);
    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });
    const compactRupiah = new Intl.NumberFormat('id-ID', {
        notation: 'compact',
        maximumFractionDigits: 1,
    });

    const revenueCanvas = document.getElementById('revenueChart');

    if (revenueCanvas) {
        new Chart(revenueCanvas, {
            type: 'line',
            data: {
                labels: data.revenue.labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: data.revenue.totals,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#4f46e5',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: (context) => ` ${rupiah.format(context.parsed.y ?? 0)}`,
                        },
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => `Rp ${compactRupiah.format(value)}`,
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.15)',
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
            },
        });
    }

    const vehicleCanvas = document.getElementById('vehicleStatusChart');

    if (vehicleCanvas) {
        new Chart(vehicleCanvas, {
            type: 'doughnut',
            data: {
                labels: data.vehicles.labels,
                datasets: [{
                    data: data.vehicles.totals,
                    backgroundColor: data.vehicles.colors,
                    borderWidth: 0,
                    hoverOffset: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            padding: 16,
                        },
                    },
                },
            },
        });
    }
}
