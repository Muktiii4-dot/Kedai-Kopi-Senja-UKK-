import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('kasirOrder', (menus = [], categories = []) => ({
    menus,
    categories,

    search: '',
    selectedCategory: 'Semua',

    cart: [],
    tableNumber: '',
    loading: false,

    paymentMethod: 'Cash',

    get filteredMenus() {
        return this.menus.filter(item => {
            const matchesSearch = item.name
                .toLowerCase()
                .includes(this.search.toLowerCase());

            const matchesCategory =
                this.selectedCategory === 'Semua' ||
                item.category === this.selectedCategory;

            return matchesSearch && matchesCategory;
        });
    },

    get subtotal() {
        return this.cart.reduce(
            (total, item) => total + (item.price * item.qty),
            0
        );
    },

    get serviceCharge() {
        return this.subtotal * 0.05;
    },

    get tax() {
        return (this.subtotal + this.serviceCharge) * 0.10;
    },

    get total() {
        return this.subtotal + this.serviceCharge + this.tax;
    },

    addToCart(menu) {
        const existing = this.cart.find(item => item.id === menu.id);

        if (existing) {
            existing.qty++;
        } else {
            this.cart.push({
                ...menu,
                qty: 1
            });
        }
    },

    updateQty(id, amount) {
        const item = this.cart.find(item => item.id === id);

        if (!item) return;

        item.qty += amount;

        if (item.qty <= 0) {
            this.cart = this.cart.filter(item => item.id !== id);
        }
    },

    resetOrder() {
        this.cart = [];
        this.tableNumber = '';
        this.paymentMethod = 'Cash';
    },

    formatRupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value);
    },

    submitOrder() {
        if (this.cart.length === 0) {
            alert('Pilih minimal satu menu terlebih dahulu.');
            return;
        }

        if (!this.tableNumber) {
            alert('Silakan pilih nomor meja.');
            return;
        }

        if (!this.paymentMethod) {
            alert('Silakan pilih metode pembayaran.');
            return;
        }

        this.$refs.orderForm.submit();
    }
}));

Alpine.start();
