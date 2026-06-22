console.log('Admin panel loaded');

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('instrumentSearch');
    const table = document.getElementById('instrumentTable');

    if (searchInput && table) {
        searchInput.addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }

    const imageInput = document.getElementById('images');
    const preview = document.getElementById('imagePreview');

    if (imageInput && preview) {
        imageInput.addEventListener('change', function () {
            preview.innerHTML = '';

            Array.from(this.files).forEach(file => {
                if (!file.type.startsWith('image/')) return;

                const reader = new FileReader();

                reader.onload = function (e) {
                    const div = document.createElement('div');
                    div.classList.add('preview-card');
                    div.innerHTML = `<img src="${e.target.result}" alt="preview">`;
                    preview.appendChild(div);
                };

                reader.readAsDataURL(file);
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const orderSearch = document.getElementById('orderSearch');
    const ordersTable = document.getElementById('ordersTable');

    if (orderSearch && ordersTable) {
        orderSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = ordersTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const rentalSearch = document.getElementById('rentalSearch');
    const rentalsTable = document.getElementById('rentalsTable');

    if (rentalSearch && rentalsTable) {
        rentalSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = rentalsTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const paymentSearch = document.getElementById('paymentSearch');
    const paymentsTable = document.getElementById('paymentsTable');

    if (paymentSearch && paymentsTable) {
        paymentSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = paymentsTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const refundSearch = document.getElementById('refundSearch');
    const refundsTable = document.getElementById('refundsTable');

    if (refundSearch && refundsTable) {
        refundSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = refundsTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const returnSearch = document.getElementById('returnSearch');
    const returnsTable = document.getElementById('returnsTable');

    if (returnSearch && returnsTable) {
        returnSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = returnsTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});


document.addEventListener('DOMContentLoaded', function () {
    const couponSearch = document.getElementById('couponSearch');
    const couponsTable = document.getElementById('couponsTable');

    if (couponSearch && couponsTable) {
        couponSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = couponsTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});


document.addEventListener('DOMContentLoaded', function () {
    const rangeSearch = document.getElementById('rangeSearch');
    const rangesTable = document.getElementById('rangesTable');

    if (rangeSearch && rangesTable) {
        rangeSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = rangesTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const contactSearch = document.getElementById('contactSearch');
    const contactTable = document.getElementById('contactTable');

    if (contactSearch && contactTable) {
        contactSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            const rows = contactTable.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    }
});

setTimeout(() => {
    document.querySelectorAll('.app-alert').forEach(el => {
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    });
}, 3000);