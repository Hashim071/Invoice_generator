<div class="bg-white rounded-lg shadow-lg font-sans text-gray-800 p-8 md:p-10 relative text-sm">

    <template x-if="invoice.isPaid && sections.other.show">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform -rotate-15 z-10 opacity-10">
            <span class="text-8xl font-black text-green-500 border-8 border-green-500 rounded-lg px-8 py-4 select-none">PAID</span>
        </div>
    </template>

    <header class="mb-10 text-center">
        <div class="flex justify-between items-start">
            <div x-show="sections.other.show" class="text-left">
                <template x-if="invoice.logoUrl">
                    <img :src="invoice.logoUrl" alt="Company Logo" class="w-48 h-auto">
                </template>
            </div>
            <div></div>
        </div>
        <h1 class="text-2xl font-bold text-red-600 mt-[-40px]">Job Invoice</h1>
    </header>

    <div class="grid grid-cols-2 gap-8 mb-8">
        <div x-show="sections.to.show">
            <p class="font-bold" x-text="invoice.to.name"></p>
            <p x-text="invoice.to.address"></p>
        </div>
        <div x-show="sections.from.show" class="text-right">
            <p class="font-bold" x-text="invoice.from.name"></p>
            <p x-text="invoice.from.address"></p>
        </div>
    </div>

    <div class="rounded-md overflow-hidden border border-gray-200 mb-8">
        <div class="grid grid-cols-4 bg-blue-100 font-semibold text-gray-700">
            <div class="p-2 border-r  border-gray-200">Invoice Date</div>
            <div class="p-2 border-r border-gray-200">Due Date</div>
            <div class="p-2 border-r border-gray-200">Invoice Number</div>
            <div class="p-2">Reference</div>
        </div>
        <div class="grid grid-cols-4">
            <div class="p-2 border-r border-gray-200" x-text="formattedDate"></div>
            <div class="p-2 border-r border-gray-200" x-text="formattedDueDate"></div>
            <div class="p-2 border-r border-gray-200" x-text="invoice.number"></div>
            <div class="p-2">N/A</div>
        </div>
    </div>

    <div class="mb-8">
        <table class="w-full text-left">
            <thead class="bg-blue-100 text-gray-700 font-semibold">
                <tr>
                    <th class="p-3">Description</th>
                    <th class="p-3 text-center w-20">Qty</th>
                    <th class="p-3 text-right w-32">Rate</th>
                    <th class="p-3 text-right w-32">Amount</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="item in invoice.items" :key="item.description">
                    <tr>
                        <td class="p-3 font-medium border-b border-gray-100" x-text="item.description"></td>
                        <td class="p-3 text-center border-b border-gray-100" x-text="item.qty"></td>
                        <td class="p-3 text-right border-b border-gray-100" x-text="formatCurrency(item.rate)"></td>
                        <td class="p-3 text-right font-semibold border-b border-gray-100" x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div class="grid grid-cols-2 gap-8 items-start">
        <div class="text-sm" x-show="sections.notes.show">
            <p class="font-bold mt-4">Note: <span class="font-normal" x-text="invoice.terms"></span></p>
        </div>

        <div class="flex justify-end" x-show="sections.summary.show">
            <div class="w-full max-w-sm rounded-lg overflow-hidden bg-gray-100">
                <div class="p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">Subtotal</span>
                        <span class="font-semibold" x-text="formatCurrency(subtotal)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold text-gray-700">VAT (<span x-text="invoice.taxRate"></span>%)</span>
                        <span class="font-semibold" x-text="formatCurrency(taxAmount)"></span>
                    </div>
                </div>
                <div class="bg-blue-100 p-4">
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total due</span>
                        <span x-text="formatCurrency(totalAmount)"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center text-xs text-gray-500 mt-12 border-t pt-4" x-show="sections.from.show">
        <p><strong x-text="invoice.from.name"></strong> - <span x-text="invoice.from.address"></span></p>
        <p>Tel: <span x-text="invoice.from.phone"></span> - Email: <span x-text="invoice.from.email"></span></p>
    </footer>
</div>
