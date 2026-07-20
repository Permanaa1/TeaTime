<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import { userStore } from '@/services/userStore';
import { formatCurrency } from '@/utils/format.js';
import Receipt from '@/components/Receipt.vue'; // Import the new component

const products = ref([]);
const cart = ref([]);
const loading = ref(true);
const error = ref(null);
const paymentMethod = ref('cash');
const lastTransaction = ref(null);
const showReceipt = ref(false); // To control receipt modal visibility

const groupedProducts = computed(() => {
    const groups = {};
    products.value.forEach(product => {
        const catName = product.category ? product.category.name : 'Uncategorized';
        if (!groups[catName]) {
            groups[catName] = [];
        }
        groups[catName].push(product);
    });
    return groups;
});

onMounted(async () => {
    try {
        const response = await axios.get('/api/cashier/products');
        products.value = response.data.data;
    } catch (e) {
        error.value = 'Failed to load products.';
        console.error(e);
    } finally {
        loading.value = false;
    }
});

const addToCart = (product) => {
    // Hide error messages when starting a new order
    error.value = null;
    const existingItem = cart.value.find(item => item.id === product.id);
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.value.push({ ...product, quantity: 1 });
    }
};

const removeFromCart = (product) => {
    const existingItem = cart.value.find(item => item.id === product.id);
    if (existingItem) {
        existingItem.quantity--;
        if (existingItem.quantity === 0) {
            cart.value = cart.value.filter(item => item.id !== product.id);
        }
    }
};

const submitTransaction = async () => {
    error.value = null;
    if (cart.value.length === 0) {
        error.value = "Cart is empty.";
        return;
    }

    try {
        const transactionData = {
            total_amount: totalPrice.value,
            branch_id: userStore.user.branch_id,
            payment_method: paymentMethod.value,
            items: cart.value.map(item => ({
                product_id: item.id,
                quantity: item.quantity,
                price: item.price,
                product: { name: item.name } 
            }))
        };
        
        const response = await axios.post('/api/cashier/transactions', transactionData);
        
        // Prepare for receipt
        lastTransaction.value = { ...transactionData, ...response.data.transaction };
        showReceipt.value = true;
        
        // Reset cart for next order
        cart.value = [];
        paymentMethod.value = 'cash';
    } catch (e) {
        error.value = 'Failed to submit transaction.';
        console.error(e);
    }
};

const handleCloseReceipt = () => {
    showReceipt.value = false;
    lastTransaction.value = null;
    error.value = null; // Clear any previous errors
};

const totalPrice = computed(() => {
    return cart.value.reduce((total, item) => total + (item.price * item.quantity), 0);
});
</script>
<template>
    <div>
        <!-- Receipt Modal -->
        <Receipt 
            v-if="showReceipt" 
            :transaction="lastTransaction"
            @close="handleCloseReceipt"
        />

        <div v-if="error" style="background-color: var(--color-brand-red); border: 1px solid var(--color-danger); color: var(--color-danger); padding: 16px; border-radius: var(--rounded-md); margin-bottom: 24px; position: relative;" role="alert">
            <span style="display: block;">{{ error }}</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; transition: opacity 0.3s;" :style="{ opacity: showReceipt ? 0.25 : 1 }">
            <!-- Products Section -->
            <div style="grid-column: span 2 / span 2; overflow-y: auto;">
                <div v-if="loading" style="text-align: center; color: var(--color-steel);">Loading products...</div>
                
                <div v-if="!loading && !error">
                    <div v-for="(catProducts, categoryName) in groupedProducts" :key="categoryName" style="margin-bottom: 32px;">
                        <h2 class="ui-h2" style="margin-bottom: 16px;">{{ categoryName }}</h2>
                        <div class="ui-grid-3" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px;">
                            <div v-for="product in catProducts" :key="product.id" @click="addToCart(product)" class="ui-card" style="cursor: pointer; padding: 16px; display: flex; flex-direction: column; gap: 8px; align-items: center; text-align: center;">
                                <div style="width: 100%; height: 120px; border-radius: var(--rounded-md); overflow: hidden; margin-bottom: 8px; background-color: var(--color-surface-soft);">
                                    <img :src="product.image ? product.image : 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?auto=format&fit=crop&q=80&w=400'" alt="Product Image" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <h3 class="ui-h3" style="font-size: 16px; margin: 0;">{{ product.name }}</h3>
                                <p style="color: var(--color-steel); font-weight: 600; margin: 0;">{{ formatCurrency(product.price) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="ui-card" style="grid-column: span 1 / span 1; display: flex; flex-direction: column; position: sticky; top: 84px; max-height: calc(100vh - 120px);">
                <h2 class="ui-h2" style="margin-bottom: 24px; flex-shrink: 0;">Order</h2>
                <div v-if="cart.length === 0" style="color: var(--color-steel); text-align: center; padding: 24px 0;">
                    Cart is empty.
                </div>
                <div v-else style="display: flex; flex-direction: column; flex-grow: 1; overflow: hidden;">
                    <ul style="list-style: none; padding: 0; margin: 0; flex-grow: 1; overflow-y: auto; padding-right: 8px;">
                        <li v-for="item in cart" :key="item.id" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--color-hairline);">
                            <div>
                                <span style="font-weight: 600; display: block; margin-bottom: 4px;">{{ item.name }}</span>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <button @click="removeFromCart(item)" style="background: var(--color-surface); border: 1px solid var(--color-hairline-strong); width: 24px; height: 24px; border-radius: 4px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--color-danger); font-weight: bold;">-</button>
                                    <span style="font-size: 14px; color: var(--color-steel); min-width: 24px; text-align: center;">{{ item.quantity }}</span>
                                    <button @click="addToCart(item)" style="background: var(--color-surface); border: 1px solid var(--color-hairline-strong); width: 24px; height: 24px; border-radius: 4px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--color-success); font-weight: bold;">+</button>
                                </div>
                            </div>
                            <span style="font-weight: 500;">{{ formatCurrency(item.price * item.quantity) }}</span>
                        </li>
                    </ul>
                    
                    <div style="margin-top: 24px; flex-shrink: 0; padding-top: 16px; border-top: 1px solid var(--color-hairline);">
                        <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 20px; margin-bottom: 24px; color: var(--color-ink);">
                            <span>Total:</span>
                            <span>{{ formatCurrency(totalPrice) }}</span>
                        </div>

                        <div style="margin-bottom: 24px;">
                            <label class="ui-label" style="margin-bottom: 8px;">Payment Method:</label>
                            <div style="display: flex; align-items: center; gap: 16px;">
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="paymentMethod" value="cash" v-model="paymentMethod" style="margin-right: 8px;">
                                    <span>Cash</span>
                                </label>
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="radio" name="paymentMethod" value="qris" v-model="paymentMethod" style="margin-right: 8px;">
                                    <span>QRIS</span>
                                </label>
                            </div>
                        </div>

                        <button @click="submitTransaction" class="ui-btn ui-btn-primary" style="width: 100%;">
                            Pay Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@media (max-width: 1024px) {
    div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
    }
    div[style*="grid-column: span 2"] {
        grid-column: span 1 / span 1 !important;
    }
}
</style>