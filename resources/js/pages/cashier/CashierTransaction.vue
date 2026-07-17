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

        <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ error }}</span>
        </div>

        <div class="grid grid-cols-3 gap-8" :class="{'opacity-25': showReceipt}">
            <!-- Products Section -->
            <div class="col-span-2">
                <h2 class="text-2xl font-bold mb-4">Products</h2>
                <div v-if="loading" class="text-center">Loading products...</div>
                
                <div v-if="!loading && !error" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div v-for="product in products" :key="product.id" @click="addToCart(product)" class="bg-white p-4 rounded-lg shadow-md hover:shadow-lg cursor-pointer transition-shadow">
                        <h3 class="font-semibold">{{ product.name }}</h3>
                        <p class="text-gray-600">{{ formatCurrency(product.price) }}</p>
                    </div>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="col-span-1 bg-white p-4 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold mb-4">Order</h2>
                <div v-if="cart.length === 0" class="text-gray-500">
                    Cart is empty.
                </div>
                <div v-else>
                    <ul>
                        <li v-for="item in cart" :key="item.id" class="flex justify-between items-center mb-2">
                            <div>
                                <span class="font-semibold">{{ item.name }}</span>
                                <div class="flex items-center">
                                    <button @click="removeFromCart(item)" class="text-red-500 font-bold">-</button>
                                    <span class="text-sm text-gray-500 mx-2">x {{ item.quantity }}</span>
                                    <button @click="addToCart(item)" class="text-green-500 font-bold">+</button>
                                </div>
                            </div>
                            <span>{{ formatCurrency(item.price * item.quantity) }}</span>
                        </li>
                    </ul>
                    <hr class="my-4">
                    <div class="flex justify-between font-bold text-xl">
                        <span>Total:</span>
                        <span>{{ formatCurrency(totalPrice) }}</span>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method:</label>
                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio" name="paymentMethod" value="cash" v-model="paymentMethod">
                                <span class="ml-2">Cash</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio" name="paymentMethod" value="qris" v-model="paymentMethod">
                                <span class="ml-2">QRIS</span>
                            </label>
                        </div>
                    </div>

                    <button @click="submitTransaction" class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
                        Pay Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>