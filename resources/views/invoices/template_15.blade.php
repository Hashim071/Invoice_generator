<style>
    /* Custom style for the vertical text */
    .vertical-text {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
    }
</style>

<div class="bg-white font-sans max-w-4xl mx-auto shadow-lg">
    <div class="flex">
        <div class="bg-gray-100 p-4 flex items-center justify-center">
            <h1 class="vertical-text text-5xl font-black text-gray-300 tracking-widest">INVOICE</h1>
        </div>

        <div class="p-8 sm:p-10 flex-grow">
            <header class="flex justify-between items-start mb-10">
                <div>
                    <p class="font-bold text-gray-500 text-sm">INVOICE TO:</p>
                    <h2 class="font-bold text-xl" x-text="invoice.to.name"></h2>
                    <div class="text-sm text-gray-600 mt-1">
                        <p>PHONE: <span x-text="invoice.to.phone"></span></p>
                        <p>EMAIL: <span x-text="invoice.to.email"></span></p>
                        <p>ADDRESS: <span x-text="invoice.to.address"></span></p>
                    </div>
                </div>
                <div class="text-right">
                    <h2 class="text-xl font-bold" x-text="invoice.from.name || 'YOUR BRAND'"></h2>
                    <p class="text-xs text-gray-500">Slogan Goes Here</p>
                    <div class="mt-4">
                        <p class="text-sm text-gray-500">Grand Total</p>
                        <p class="text-3xl font-bold" x-text="formatCurrency(totalAmount)"></p>
                    </div>
                </div>
            </header>

            <main>
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-800 text-white text-sm">
                            <th class="p-3 w-1/2">Item Description</th>
                            <th class="p-3 text-right">Price</th>
                            <th class="p-3 text-center">QTY</th>
                            <th class="p-3 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in invoice.items" :key="index">
                            <tr class="border-b border-gray-200">
                                <td class="p-3" x-text="item.description"></td>
                                <td class="p-3 text-right" x-text="formatCurrency(item.rate)"></td>
                                <td class="p-3 text-center" x-text="String(item.qty).padStart(2, '0')"></td>
                                <td class="p-3 text-right" x-text="formatCurrency(item.qty * item.rate)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </main>

            <div class="flex justify-end mt-6">
                <div class="w-full max-w-xs space-y-2">
                    <div class="flex justify-between">
                        <span class="font-bold">Subtotal</span>
                        <span x-text="formatCurrency(subtotal)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Discount (<span x-text="invoice.discount"></span>%)</span>
                        <span x-text="'-' + formatCurrency(discountAmount)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Tax (<span x-text="invoice.taxRate"></span>%)</span>
                        <span x-text="formatCurrency(taxAmount)"></span>
                    </div>
                     <div class="flex justify-between">
                        <span>Deposit Paid</span>
                        <span x-text="'-' + formatCurrency(invoice.depositReceived)"></span>
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t border-gray-300 pt-2">
                        <span>Grand Total</span>
                        <span x-text="formatCurrency(totalAmount)"></span>
                    </div>
                </div>
            </div>
            <section class="mt-10 grid grid-cols-2 gap-8">
                <div>
                    <div class="mb-6">
                        <p class="font-bold">Payment Method</p>
                        <div class="text-sm text-gray-600 mt-1">
                             <p>ACCOUNT NO: <span x-text="invoice.paymentMethod || '000-123-456'"></span></p>
                             <p>BANK NAME: <span>Bank of America</span></p>
                        </div>
                    </div>
                     <div class="mb-6">
                        <p class="font-bold text-2xl">THANK YOU</p>
                    </div>
                    <div>
                         <p class="font-bold">Terms & Conditions:</p>
                         <p class="text-xs text-gray-600 mt-1" x-text="invoice.terms || 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore.'"></p>
                    </div>
                </div>
                <div class="text-right flex flex-col justify-end items-end">
                     <div class="text-center">
                        <p class="font-serif italic text-lg">James Smith</p>
                        <p class="border-t border-gray-400 pt-2 mt-4 text-sm">Managing Director</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
