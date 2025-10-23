<div class="bg-white rounded-lg shadow-lg font-sans text-gray-800 p-8 md:p-12 relative min-h-[900px]">

    <template x-if="invoice.isPaid && sections.other.show">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform -rotate-15 z-10 opacity-10">
            <span class="text-8xl font-black text-green-500 border-8 border-green-500 rounded-lg px-8 py-4 select-none">PAID</span>
        </div>
    </template>

    <header class="flex justify-between items-center mb-12">
        <div class="flex items-center" x-show="sections.from.show">
            <div class="bg-teal-800 p-3 rounded-lg mr-4">
                <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 14s.89-1.89 3.39-2.89C9 10.1 12 11 12 11s2.1-1 4.61-1.89C19.11 8.11 21 6 21 6m-9 5s-2.1 1-4.61 1.89C4.89 13.89 3 16 3 16m9-5v7m0 0s.89 1.89 3.39 2.89c2.5.9 4.61.11 4.61.11"/>
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold" x-text="invoice.from.name"></h1>
                <p class="text-sm text-gray-500" x-text="invoice.footerNotes"></p>
            </div>
        </div>
        <h2 class="text-5xl font-thin tracking-wider text-gray-700">Invoice</h2>
    </header>

    <div class="grid grid-cols-2 gap-8 mb-8 text-sm">
        <div x-show="sections.to.show">
            <p class="font-semibold text-gray-500 mb-2">To:</p>
            <p class="font-bold text-lg" x-text="invoice.to.name"></p>
            <p x-text="invoice.to.address"></p>
            <p x-text="invoice.to.phone"></p>
        </div>
        <div class="text-right">
            <p><strong class="text-gray-500">Date:</strong> <span x-text="formattedDate"></span></p>
            <p><strong class="text-gray-500">Invoice #:</strong> <span x-text="invoice.number"></span></p>
            <p><strong class="text-gray-500">Customer ID:</strong> <span x-text="invoice.customerID"></span></p>
        </div>
    </div>

    <div class="text-sm border-t border-b border-gray-300 mb-8">
        <div class="grid grid-cols-4">
            <div class="p-3 bg-gray-100 font-semibold">Salesperson</div>
            <div class="p-3 border-l border-gray-300"><span x-text="invoice.salesperson"></span></div>
            <div class="p-3 bg-gray-100 font-semibold border-l border-gray-300">Job</div>
            <div class="p-3 border-l border-gray-300"><span x-text="invoice.job"></span></div>
        </div>
        <div class="grid grid-cols-4 border-t border-gray-300">
            <div class="p-3 bg-gray-100 font-semibold">Payment Terms</div>
            <div class="p-3 border-l border-gray-300"><span x-text="invoice.terms"></span></div>
            <div class="p-3 bg-gray-100 font-semibold border-l border-gray-300">Due Date</div>
            <div class="p-3 border-l border-gray-300"><span x-text="formattedDueDate"></span></div>
        </div>
    </div>

    <div class="mb-8">
        <table class="w-full text-left text-sm">
            <thead class="bg-teal-800 text-white font-semibold">
                <tr>
                    <th class="p-3 w-16">Qty</th>
                    <th class="p-3">Description</th>
                    <th class="p-3 text-right w-32">Unit Price</th>
                    <th class="p-3 text-right w-32">Line Total</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="item in invoice.items" :key="item.description">
                    <tr class="border-b border-gray-200">
                        <td class="p-3 text-center" x-text="item.qty"></td>
                        <td class="p-3 font-medium" x-text="item.description"></td>
                        <td class="p-3 text-right" x-text="formatCurrency(item.rate)"></td>
                        <td class="p-3 text-right font-semibold" x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div class="flex justify-end" x-show="sections.summary.show">
        <div class="w-full max-w-xs text-sm">
            <div class="flex justify-between py-2">
                <span class="font-semibold text-gray-600">Subtotal</span>
                <span x-text="formatCurrency(subtotal)"></span>
            </div>
            <div class="flex justify-between py-2">
                <span class="font-semibold text-gray-600">Sales Tax (<span x-text="invoice.taxRate"></span>%)</span>
                <span x-text="formatCurrency(taxAmount)"></span>
            </div>
            <div class="flex justify-between font-bold text-lg border-t-2 border-gray-400 pt-2 mt-2">
                <span>Total</span>
                <span x-text="formatCurrency(totalAmount)"></span>
            </div>
        </div>
    </div>

    <footer class="text-center text-xs text-gray-500 mt-16 border-t pt-4" x-show="sections.from.show">
        <p class="font-semibold" x-text="invoice.thankYouMessage"></p>
        <p><span x-text="invoice.from.address"></span> | <span x-text="invoice.from.phone"></span> | <span x-text="invoice.from.email"></span></p>
    </footer>
</div>
