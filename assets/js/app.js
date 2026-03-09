'use strict';


function formatRp(angka) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(angka));
}

function konfirmasiHapus(pesan = 'Apakah Anda yakin ingin menghapus data ini?') {
    return confirm(pesan);
}

document.addEventListener('DOMContentLoaded', function () {

    const alerts = document.querySelectorAll('.alert.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

    document.querySelectorAll('input[data-format="currency"]').forEach(function (input) {
        input.addEventListener('blur', function () {
            const val = parseFloat(this.value.replace(/\./g, '').replace(',', '.'));
            if (!isNaN(val)) {
                this.value = Math.round(val);
            }
        });
    });

    const currentPage = new URLSearchParams(window.location.search).get('page');
    if (currentPage) {
        document.querySelectorAll('.nav-link').forEach(link => {
            const href = new URL(link.href, window.location.origin);
            if (href.searchParams.get('page') === currentPage) {
                link.classList.add('active');
            }
        });
    }
});


function showToast(pesan, type = 'success') {
    const iconMap = {
        success : 'bi-check-circle-fill',
        danger  : 'bi-x-circle-fill',
        warning : 'bi-exclamation-triangle-fill',
        info    : 'bi-info-circle-fill',
    };
    const icon  = iconMap[type] || 'bi-bell-fill';
    const toast = document.createElement('div');

    toast.className = `toast align-items-center text-bg-${type} border-0 position-fixed bottom-0 end-0 m-3`;
    toast.style.zIndex = '9999';
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi ${icon} me-2"></i>${pesan}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;

    document.body.appendChild(toast);
    const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
    bsToast.show();
    toast.addEventListener('hidden.bs.toast', () => toast.remove());
}
