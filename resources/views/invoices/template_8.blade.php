<div class="bg-gray-500 p-6 md:p-8 font-sans relative min-h-[900px]">
    <div class="bg-white rounded-xl shadow-lg p-8 md:p-12">

        <template x-if="invoice.isPaid && sections.other.show">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform -rotate-15 z-10 opacity-10">
                <span class="text-8xl font-black text-green-500 border-8 border-green-500 rounded-lg px-8 py-4 select-none">PAID</span>
            </div>
        </template>

        <div class="flex justify-between items-start mb-16">
            <div x-show="sections.other.show">
                <template x-if="invoice.logoUrl">
                    <img :src="invoice.logoUrl" alt="Company Logo" class="w-32 h-auto">
                </template>
                <template x-if="!invoice.logoUrl">
                    <svg class="w-24 h-24 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5a2 2 0 012 2v1h-4V7a2 2 0 012-2zM9 12a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2zM4 17h16a2 2 0 012 2v1a2 2 0 01-2 2H4a2 2 0 01-2-2v-1a2 2 0 012-2z"/>
                    </svg>
                </template>
            </div>
            <div class="text-right text-gray-700">
                <h1 class="text-4xl font-extrabold mb-2">INVOICE</h1>
                <p class="text-sm">INVOICE NUMBER: <span x-text="invoice.number"></span></p>
                <p class="text-sm">DATE ISSUED: <span x-text="formattedDate"></span></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-12 mb-16 text-sm">
            <div x-show="sections.from.show">
                <h3 class="font-bold uppercase tracking-wider text-blue-700 mb-2">FROM</h3>
                <p class="text-base font-semibold" x-text="invoice.from.name"></p>
                <p x-text="invoice.from.phone"></p>
                <p x-text="invoice.from.address"></p>
                <p x-text="invoice.from.email"></p>
            </div>
            <div x-show="sections.to.show">
                <h3 class="font-bold uppercase tracking-wider text-blue-700 mb-2">BILL TO</h3>
                <p class="text-base font-semibold" x-text="invoice.to.name"></p>
                <p x-text="invoice.to.address"></p>
                <p x-text="invoice.to.phone"></p>
                <p x-text="invoice.to.email"></p>
            </div>
        </div>

        <div class="mb-10 border-t border-b border-gray-300 py-4">
            <div class="grid grid-cols-5 text-gray-700 font-bold uppercase mb-2">
                <div class="col-span-1">Qty</div>
                <div class="col-span-1">Price</div>
                <div class="col-span-2">Description</div>
                <div class="col-span-1 text-right">Total</div>
            </div>
            <template x-for="item in invoice.items" :key="item.description">
                <div class="grid grid-cols-5 gap-4 py-2 border-t border-gray-200">
                    <div class="col-span-1" x-text="item.qty"></div>
                    <div class="col-span-1" x-text="formatCurrency(item.rate)"></div>
                    <div class="col-span-2" x-text="item.description"></div>
                    <div class="col-span-1 text-right font-bold" x-text="formatCurrency(item.qty * item.rate)"></div>
                </div>
            </template>
        </div>

        <div class="flex justify-end mb-16" x-show="sections.summary.show">
            <div class="w-full sm:w-1/2 lg:w-1/3 text-right text-sm">
                <div class="flex justify-between mb-1">
                    <span class="font-bold text-gray-700">SUBTOTAL</span>
                    <span x-text="formatCurrency(subtotal)"></span>
                </div>
                <div class="flex justify-between mb-1">
                    <span class="font-bold text-gray-700">DISCOUNT (<span x-text="invoice.discount"></span>%)</span>
                    <span x-text="'-' + formatCurrency(discountAmount)"></span>
                </div>
                <div class="flex justify-between mb-1">
                    <span class="font-bold text-gray-700">TAX (<span x-text="invoice.taxRate"></span>%)</span>
                    <span x-text="formatCurrency(taxAmount)"></span>
                </div>
                <div class="flex justify-between font-extrabold text-lg border-t-2 border-gray-300 pt-2 mt-2">
                    <span class="text-blue-700">GRAND TOTAL</span>
                    <span class="text-blue-700" x-text="formatCurrency(totalAmount)"></span>
                </div>
            </div>
        </div>

        <div x-show="sections.notes.show" class="mb-16">
            <h3 class="font-bold uppercase tracking-wider text-blue-700 mb-2">PLEASE MAKE PAYMENT TO</h3>
            <p class="font-semibold" x-text="invoice.from.name"></p>
            <p><span x-text="invoice.bankName"></span> - <span x-text="invoice.accountNumber"></span></p>
            <p>Deadline: <span x-text="formattedDueDate"></span></p>
            <p class="text-sm text-gray-500 mt-4" x-text="invoice.terms"></p>
            <p class="text-sm text-gray-500 mt-2" x-text="invoice.thankYouMessage"></p>
        </div>

        <div class="text-center text-xs text-gray-500 mt-auto border-t border-gray-200 pt-4">
            <p x-text="invoice.from.email"></p>
        </div>
    </div>
</div>
