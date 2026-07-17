<template>
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-sm">
            <!-- Receipt Content -->
            <div ref="receiptContent" class="p-6 text-gray-800">
                <div class="text-center mb-4">
                    <h2 class="text-xl font-bold">TeaTime</h2>
                    <p class="text-sm">Jl. Teh Manis No. 123</p>
                </div>
                <div class="text-sm">
                    <p><strong>Date:</strong> {{ new Date(transaction.created_at).toLocaleString('id-ID') }}</p>
                    <p><strong>Payment:</strong> {{ transaction.payment_method }}</p>
                </div>
                <hr class="my-3 border-dashed">
                <div>
                    <div v-for="item in transaction.items" :key="item.product_id" class="flex justify-between text-sm mb-1">
                        <span>{{ item.quantity }}x {{ item.product.name }}</span>
                        <span>{{ formatCurrency(item.price * item.quantity) }}</span>
                    </div>
                </div>
                <hr class="my-3 border-dashed">
                <div class="flex justify-between font-bold text-base">
                    <span>Total</span>
                    <span>{{ formatCurrency(transaction.total_amount) }}</span>
                </div>
                <p class="text-center text-xs mt-4">Thank you!</p>
            </div>

            <!-- Action Buttons -->
            <div class="p-4 bg-gray-100 rounded-b-lg grid grid-cols-2 gap-4">
                 <button @click="handlePrintReceipt" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                    Cetak Struk
                </button>
                <button @click="$emit('close')" class="bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-gray-700 transition-colors">
                    Pesanan Baru
                </button>
            </div>
             <!-- Status/Error Messages -->
            <div v-if="printStatus || printError" class="p-4 text-sm text-center" :class="{'bg-blue-50 text-blue-700': printStatus, 'bg-red-50 text-red-700': printError}">
                {{ printStatus || printError }}
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { bluetoothPrinterService } from '@/services/bluetoothPrinter.js';
import { formatCurrency } from '@/utils/format.js';

const props = defineProps({
    transaction: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close']);

const printStatus = ref(null);
const printError = ref(null);

const handlePrintReceipt = async () => {
    printStatus.value = null;
    printError.value = null;

    try {
        printStatus.value = 'Menghubungkan ke printer...';
        await bluetoothPrinterService.connect();
        
        printStatus.value = 'Memformat struk...';
        const receiptData = await bluetoothPrinterService.formatReceipt(props.transaction);
        
        printStatus.value = 'Mencetak...';
        await bluetoothPrinterService.print(receiptData);
        
        printStatus.value = 'Struk berhasil dikirim ke printer!';
    } catch (err) {
        console.error('Printing error:', err);
        printError.value = `Gagal mencetak: ${err.message}`;
        printStatus.value = null;
    }
};
</script>
