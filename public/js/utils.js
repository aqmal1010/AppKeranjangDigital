/**
 * API Service - Menangani semua request ke API
 */
class API {
    // Compute BASE_URL dynamically so the frontend works when the project
    // is served from a subfolder (e.g. /AplikasiKeranjangku/).
    static get BASE_URL() {
        try {
            const path = window.location.pathname;
            // Match project root like '/AplikasiKeranjangku/public/...'
            const m = path.match(/^\/([^\/]+)\/(public|admin)\//);
            if (m && m[1]) {
                return `/${m[1]}/api`;
            }
        } catch (e) {
            // fallback
        }
        return '/api';
    }

    // Root path of the project (e.g. '/AplikasiKeranjangku')
    static get SITE_ROOT() {
        try {
            const path = window.location.pathname;
            const m = path.match(/^\/([^\/]+)\/(public|admin)\//);
            if (m && m[1]) return `/${m[1]}`;
        } catch (e) {}
        return '';
    }

    static async request(method, endpoint, data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'same-origin'
        };

        if (data && (method === 'POST' || method === 'PUT')) {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(`${this.BASE_URL}/${endpoint}`, options);
            const result = await response.json();

            if (!response.ok && result.status === false) {
                throw new Error(result.message || 'Terjadi kesalahan');
            }

            return result;
        } catch (error) {
            return {
                status: false,
                message: error.message || 'Terjadi kesalahan jaringan'
            };
        }
    }

    // AUTH METHODS
    static register(data) {
        return this.request('POST', 'auth/register', data);
    }

    static login(email, password) {
        return this.request('POST', 'auth/login', { email, password });
    }

    static logout() {
        return this.request('GET', 'auth/logout');
    }

    static getCurrentUser() {
        return this.request('GET', 'auth/me');
    }

    static updateProfile(data) {
        return this.request('POST', 'auth/update-profile', data);
    }

    static changePassword(data) {
        return this.request('POST', 'auth/change-password', data);
    }

    // KATEGORI METHODS
    static getKategoris() {
        return this.request('GET', 'kategori');
    }

    static getKategori(id) {
        return this.request('GET', `kategori/${id}`);
    }

    // PRODUK METHODS
    static getProduk() {
        return this.request('GET', 'produk');
    }

    static getProdukDetail(id) {
        return this.request('GET', `produk/${id}`);
    }

    static getProdukByKategori(id_kategori) {
        return this.request('GET', `produk/kategori/${id_kategori}`);
    }

    static searchProduk(keyword) {
        return this.request('GET', `produk/search/${keyword}`);
    }

    static createProduk(data) {
        return this.request('POST', 'produk', data);
    }

    static updateProduk(id, data) {
        return this.request('PUT', `produk/${id}`, data);
    }

    static deleteProduk(id) {
        return this.request('DELETE', `produk/${id}`);
    }

    // KERANJANG METHODS
    static getKeranjang() {
        return this.request('GET', 'keranjang');
    }

    static addToCart(id_produk, qty = 1) {
        return this.request('POST', 'keranjang/add', { id_produk, qty });
    }

    static updateCartItem(id_item, qty) {
        return this.request('PUT', `keranjang/item/${id_item}`, { qty });
    }

    static removeFromCart(id_item) {
        return this.request('DELETE', `keranjang/item/${id_item}`);
    }

    static clearCart() {
        return this.request('DELETE', 'keranjang/clear');
    }

    // PESANAN METHODS
    static getPesanans(filters = null) {
        let endpoint = 'pesanan';
        if (filters?.status) {
            endpoint = `pesanan/status/${filters.status}`;
        }
        return this.request('GET', endpoint);
    }

    static getMyOrders() {
        return this.request('GET', 'pesanan/my-orders');
    }

    static getPesananDetail(id) {
        return this.request('GET', `pesanan/${id}`);
    }

    static checkout(data) {
        return this.request('POST', 'pesanan/checkout', data);
    }

    static confirmPayment(id) {
        return this.request('POST', `pesanan/${id}/confirm-payment`);
    }

    static completePesanan(id) {
        return this.request('POST', `pesanan/${id}/complete`);
    }

    static cancelPesanan(id) {
        return this.request('POST', `pesanan/${id}/cancel`);
    }

    // PAYMENT METHODS
    static getPaymentPending() {
        return this.request('GET', 'payment/pending');
    }

    static processPayment(id_pesanan) {
        return this.request('POST', `payment/${id_pesanan}/process`);
    }

    static completePayment(id_pesanan) {
        return this.request('POST', `payment/${id_pesanan}/complete`);
    }

    // PENGGUNA METHODS (Admin only)
    static getPenggunas() {
        return this.request('GET', 'pengguna');
    }

    static getPenggunaByRole(role) {
        return this.request('GET', `pengguna/role/${role}`);
    }

    static getPenggunaDetail(id) {
        return this.request('GET', `pengguna/${id}`);
    }

    static createPengguna(data) {
        return this.request('POST', 'pengguna', data);
    }

    static updatePengguna(id, data) {
        return this.request('PUT', `pengguna/${id}`, data);
    }

    static deletePengguna(id) {
        return this.request('DELETE', `pengguna/${id}`);
    }
}

/**
 * LOCAL STORAGE SERVICE
 */
class Storage {
    static setUser(user) {
        localStorage.setItem('user', JSON.stringify(user));
    }

    static getUser() {
        const user = localStorage.getItem('user');
        return user ? JSON.parse(user) : null;
    }

    static removeUser() {
        localStorage.removeItem('user');
    }

    static isLoggedIn() {
        return !!this.getUser();
    }

    static setToken(token) {
        localStorage.setItem('token', token);
    }

    static getToken() {
        return localStorage.getItem('token');
    }

    static removeToken() {
        localStorage.removeItem('token');
    }

    static setCart(cart) {
        localStorage.setItem('cart', JSON.stringify(cart));
    }

    static getCart() {
        const cart = localStorage.getItem('cart');
        return cart ? JSON.parse(cart) : null;
    }

    static removeCart() {
        localStorage.removeItem('cart');
    }
}

/**
 * NOTIFICATION SERVICE
 */
class Notification {
    static success(message, duration = 3000) {
        this.show(message, 'success', duration);
    }

    static error(message, duration = 3000) {
        this.show(message, 'danger', duration);
    }

    static info(message, duration = 3000) {
        this.show(message, 'info', duration);
    }

    static warning(message, duration = 3000) {
        this.show(message, 'warning', duration);
    }

    static show(message, type = 'info', duration = 3000) {
        const container = document.getElementById('notification-container') || this.createContainer();

        const alert = document.createElement('div');
        alert.className = `alert alert-${type} fade-in`;
        alert.textContent = message;
        alert.style.margin = '1rem';
        alert.style.animation = 'slideIn 0.3s ease';

        container.appendChild(alert);

        if (duration > 0) {
            setTimeout(() => {
                alert.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => alert.remove(), 300);
            }, duration);
        }

        return alert;
    }

    static createContainer() {
        const container = document.createElement('div');
        container.id = 'notification-container';
        container.style.position = 'fixed';
        container.style.top = '0';
        container.style.right = '0';
        container.style.zIndex = '9999';
        container.style.maxWidth = '400px';
        document.body.appendChild(container);
        return container;
    }
}

/**
 * FORMATTER UTILITIES
 */
class Formatter {
    static currency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(value);
    }

    static number(value) {
        return new Intl.NumberFormat('id-ID').format(value);
    }

    static date(dateString) {
        const date = new Date(dateString);
        return new Intl.DateTimeFormat('id-ID', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }).format(date);
    }

    static datetime(dateString) {
        const date = new Date(dateString);
        return new Intl.DateTimeFormat('id-ID', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }).format(date);
    }

    static statusBadge(status) {
        const statusMap = {
            'Menunggu': { color: 'warning', text: 'Menunggu Pembayaran' },
            'Diproses': { color: 'info', text: 'Sedang Diproses' },
            'Selesai': { color: 'success', text: 'Selesai' },
            'Batal': { color: 'danger', text: 'Dibatalkan' }
        };

        const statusInfo = statusMap[status] || { color: 'gray', text: status };
        return `<span class="badge badge-${statusInfo.color}">${statusInfo.text}</span>`;
    }
}

/**
 * VALIDATION UTILITIES
 */
class Validator {
    static email(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    static required(value) {
        return value && value.trim() !== '';
    }

    static minLength(value, length) {
        return value && value.length >= length;
    }

    static maxLength(value, length) {
        return value && value.length <= length;
    }

    static number(value) {
        return !isNaN(value) && value !== '';
    }

    static phone(phone) {
        const regex = /^(\+62|0)[0-9]{9,12}$/;
        return regex.test(phone);
    }

    static password(password) {
        // Min 6 chars, contains upper, lower, number
        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{6,}$/;
        return regex.test(password);
    }
}

/**
 * DOM UTILITIES
 */
class DOM {
    static query(selector) {
        return document.querySelector(selector);
    }

    static queryAll(selector) {
        return document.querySelectorAll(selector);
    }

    static create(tag, className = '', innerHTML = '') {
        const el = document.createElement(tag);
        if (className) el.className = className;
        if (innerHTML) el.innerHTML = innerHTML;
        return el;
    }

    static hide(element) {
        element.style.display = 'none';
    }

    static show(element, display = 'block') {
        element.style.display = display;
    }

    static addClass(element, className) {
        element.classList.add(className);
    }

    static removeClass(element, className) {
        element.classList.remove(className);
    }

    static toggleClass(element, className) {
        element.classList.toggle(className);
    }

    static getFormData(formElement) {
        const formData = new FormData(formElement);
        const data = {};
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }
        return data;
    }

    static setFormData(formElement, data) {
        for (let [key, value] of Object.entries(data)) {
            const input = formElement.querySelector(`[name="${key}"]`);
            if (input) {
                if (input.type === 'checkbox') {
                    input.checked = value;
                } else if (input.type === 'radio') {
                    formElement.querySelector(`[name="${key}"][value="${value}"]`).checked = true;
                } else {
                    input.value = value;
                }
            }
        }
    }

    static isVisible(element) {
        return element.offsetParent !== null;
    }

    static on(element, event, callback) {
        element.addEventListener(event, callback);
    }

    static off(element, event, callback) {
        element.removeEventListener(event, callback);
    }
}

/**
 * AUTH UTILITIES
 */
class Auth {
    static async checkLogin() {
        if (!Storage.isLoggedIn()) {
            window.location.href = `${API.SITE_ROOT}/public/login.html`;
            return false;
        }
        return true;
    }

    static async logout() {
        await API.logout();
        Storage.removeUser();
        Storage.removeToken();
        Storage.removeCart();
        window.location.href = `${API.SITE_ROOT}/public/login.html`;
    }

    static isRole(roles) {
        const user = Storage.getUser();
        if (!user) return false;
        return Array.isArray(roles) ? roles.includes(user.role) : user.role === roles;
    }

    static requireRole(roles) {
        if (!this.isRole(roles)) {
            window.location.href = `${API.SITE_ROOT}/public/login.html`;
            return false;
        }
        return true;
    }

    static getUser() {
        return Storage.getUser();
    }
}

// Export untuk module systems (jika diperlukan)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { API, Storage, Notification, Formatter, Validator, DOM, Auth };
}
