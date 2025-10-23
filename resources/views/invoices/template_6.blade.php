<div class="bg-white font-sans relative flex min-h-[900px] shadow-lg rounded-xl overflow-hidden">

    <div class="w-1/3 bg-blue-900 text-white p-8 flex flex-col justify-between print:hidden">
        <div>
            <div class="mb-16" x-show="sections.other.show">
                <template x-if="invoice.logoUrl">
                    <img :src="invoice.logoUrl" alt="Company Logo" class="w-32 h-auto opacity-80 mb-4">
                </template>
                <template x-if="!invoice.logoUrl">
                    <span class="text-xl font-bold opacity-80">Your LOGO</span>
                </template>
            </div>

            <div class="mb-10" x-show="sections.from.show">
                <p class="text-sm font-semibold mb-2 opacity-70">FROM</p>
                <h3 class="text-xl font-bold mb-2" x-text="invoice.from.name"></h3>
                <p class="text-sm opacity-90" x-text="invoice.from.address"></p>
                <p class="text-sm opacity-90">Phone: <span x-text="invoice.from.phone"></span></p>
                <p class="text-sm opacity-90" x-text="invoice.from.email"></p>
            </div>

            <div x-show="sections.to.show">
                <p class="text-sm font-semibold mb-2 opacity-70">TO</p>
                <h3 class="text-xl font-bold mb-2" x-text="invoice.to.name"></h3>
                <p class="text-sm opacity-90" x-text="invoice.to.address"></p>
                <p class="text-sm opacity-90">Phone: <span x-text="invoice.to.phone"></span></p>
                <p class="text-sm opacity-90" x-text="invoice.to.email"></p>
            </div>
        </div>

        <div class="text-center text-xs opacity-50" x-show="sections.from.show">
            <p x-text="invoice.from.name"></p>
        </div>
    </div>

    <div class="w-2/3 p-8 md:p-12 relative flex flex-col">
        <template x-if="invoice.isPaid && sections.other.show">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform -rotate-15 z-10 opacity-20">
                <span class="text-8xl font-black text-green-500 border-8 border-green-500 rounded-lg px-8 py-4 select-none">PAID</span>
            </div>
        </template>

        <div class="flex justify-between items-start mb-16">
            <div class="text-gray-600">
                <h2 class="text-4xl font-extrabold text-orange-500 tracking-tight">INVOICE</h2>
                <p class="text-sm mt-3"><strong>INVOICE DATE</strong></p>
                <p class="text-sm" x-text="formattedDate"></p>
                <p class="text-sm mt-3"><strong>DUE DATE</strong></p>
                <p class="text-sm" x-text="formattedDueDate"></p>
            </div>
            <div class="text-right text-sm text-gray-700">
                <p class="font-bold">INVOICE NO.</p>
                <p x-text="invoice.number"></p>
            </div>
        </div>

        <div class="mb-10 flex-grow">
            <table class="w-full text-left text-sm">
                <thead class="bg-orange-500 text-white font-semibold uppercase tracking-wider">
                    <tr>
                        <th class="p-3">Description</th>
                        <th class="p-3 text-center">Quantity</th>
                        <th class="p-3 text-right">Rate</th>
                        <th class="p-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="item in invoice.items" :key="item.description">
                        <tr class="border-b border-gray-200">
                            <td class="p-3 font-medium text-gray-900" x-text="item.description"></td>
                            <td class="p-3 text-center text-gray-700" x-text="item.qty"></td>
                            <td class="p-3 text-right text-gray-700" x-text="formatCurrency(item.rate)"></td>
                            <td class="p-3 text-right font-bold text-gray-900" x-text="formatCurrency(item.qty * item.rate)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>

            <div class="flex justify-end mt-8" x-show="sections.summary.show">
                <div class="w-full sm:w-1/2 text-sm">
                    <div class="flex justify-between py-1">
                        <span class="text-gray-600">Subtotal</span>
                        <span x-text="formatCurrency(subtotal)"></span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-gray-600">Discount (<span x-text="invoice.discount"></span>%)</span>
                        <span class="text-red-500" x-text="'-' + formatCurrency(discountAmount)"></span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-gray-600">Tax Rate (<span x-text="invoice.taxRate"></span>%)</span>
                        <span x-text="formatCurrency(taxAmount)"></span>
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t border-gray-300 pt-3 mt-3">
                        <span class="text-gray-800">GRAND TOTAL</span>
                        <span class="text-orange-500" x-text="formatCurrency(totalAmount)"></span>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="sections.notes.show" class="mt-auto text-center">
            <h4 class="text-lg font-semibold text-gray-800 mb-2" x-text="invoice.thankYouMessage"></h4>
            <p class="text-xs text-gray-500" x-text="invoice.terms"></p>
        </div>
    </div>
</div>
