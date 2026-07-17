// resources/js/services/bluetoothPrinter.js

// This service handles the connection and printing to a Bluetooth thermal printer.
// It uses the Web Bluetooth API and formats data using the ESC/POS command language.

class BluetoothPrinterService {
    constructor() {
        this.device = null;
        this.server = null;
        this.characteristic = null;
        // Standard service and characteristic UUIDs for many thermal printers.
        // These might need to be adjusted for specific printer models.
        this.primaryServiceUuid = '000018f0-0000-1000-8000-00805f9b34fb';
        this.characteristicUuid = '00002af1-0000-1000-8000-00805f9b34fb';
    }

    /**
     * Scans for a Bluetooth device, connects to it, and finds the correct
     * service and characteristic for printing.
     */
    async connect() {
        if (!navigator.bluetooth) {
            throw new Error('Web Bluetooth API is not available on this browser.');
        }
        
        console.log('Requesting Bluetooth device...');
        this.device = await navigator.bluetooth.requestDevice({
            filters: [{ services: [this.primaryServiceUuid] }],
            // acceptAllDevices: true, // Alternative if service filter doesn't work
        });

        console.log('Connecting to GATT Server...');
        this.server = await this.device.gatt.connect();

        console.log('Getting Primary Service...');
        const service = await this.server.getPrimaryService(this.primaryServiceUuid);

        console.log('Getting Characteristic...');
        this.characteristic = await service.getCharacteristic(this.characteristicUuid);

        console.log('Connection successful!');
    }

    /**
     * Disconnects from the currently connected device.
     */
    disconnect() {
        if (this.server && this.server.connected) {
            this.server.disconnect();
            console.log('Device disconnected.');
        }
    }

    /**
     * Formats a transaction object into a byte array using ESC/POS commands.
     * @param {object} transaction - The transaction data.
     * @returns {Uint8Array} - The formatted data ready for printing.
     */
    async formatReceipt(transaction) {
        // This is a placeholder. In a real implementation, this would be a complex
        // function that generates ESC/POS commands for text formatting, QR codes, etc.
        const encoder = new TextEncoder();
        let commands = new Uint8Array(0);

        const append = (newCommands) => {
            const newBuffer = new Uint8Array(commands.length + newCommands.length);
            newBuffer.set(commands);
            newBuffer.set(newCommands, commands.length);
            commands = newBuffer;
        };

        // Example ESC/POS commands
        const INIT = new Uint8Array([0x1B, 0x40]); // Initialize printer
        const ALIGN_CENTER = new Uint8Array([0x1B, 0x61, 0x01]);
        const ALIGN_LEFT = new Uint8Array([0x1B, 0x61, 0x00]);
        const BOLD_ON = new Uint8Array([0x1B, 0x45, 0x01]);
        const BOLD_OFF = new Uint8Array([0x1B, 0x45, 0x00]);
        const LINE_FEED = new Uint8Array([0x0A]);
        const CUT_PAPER = new Uint8Array([0x1D, 0x56, 0x41, 0x10]); // Partial cut

        // Build the receipt
        append(INIT);
        append(ALIGN_CENTER);
        append(BOLD_ON);
        append(encoder.encode('TeaTime\n'));
        append(BOLD_OFF);
        append(encoder.encode('Jl. Teh Manis No. 123\n'));
        append(encoder.encode('--------------------------------\n'));
        append(ALIGN_LEFT);

        // Transaction Details
        append(encoder.encode(`Date: ${new Date(transaction.created_at).toLocaleString('id-ID')}\n`));
        append(encoder.encode(`Payment: ${transaction.payment_method}\n`));
        append(encoder.encode('--------------------------------\n'));
        
        // Items
        transaction.items.forEach(item => {
            const name = item.product ? item.product.name : 'Unknown';
            const price = `Rp${(item.price * item.quantity).toLocaleString('id-ID')}`;
            const line = `${item.quantity}x ${name.padEnd(20)} ${price.padStart(10)}\n`;
            append(encoder.encode(line));
        });

        append(encoder.encode('--------------------------------\n'));

        // Total
        append(BOLD_ON);
        const totalLine = `Total: Rp${transaction.total_amount.toLocaleString('id-ID')}\n`;
        append(encoder.encode(totalLine));
        append(BOLD_OFF);
        
        // Footer
        append(LINE_FEED);
        append(ALIGN_CENTER);
        append(encoder.encode('Thank you!\n'));
        append(LINE_FEED);
        append(LINE_FEED);
        append(CUT_PAPER);

        return commands;
    }

    /**
     * Sends the formatted data to the connected printer.
     * @param {Uint8Array} data - The ESC/POS data to print.
     */
    async print(data) {
        if (!this.characteristic) {
            throw new Error('Not connected to a printer characteristic.');
        }

        // Write data in chunks to avoid exceeding the maximum characteristic write size.
        const chunkSize = 100; // 100 bytes per chunk
        for (let i = 0; i < data.length; i += chunkSize) {
            const chunk = data.slice(i, i + chunkSize);
            await this.characteristic.writeValueWithoutResponse(chunk);
        }
        console.log('Data sent to printer.');
    }
}

export const bluetoothPrinterService = new BluetoothPrinterService();
