<div class="bg-white rounded-xl shadow-lg font-sans text-gray-800 relative overflow-hidden min-h-[900px]">

    <template x-if="invoice.isPaid && sections.other.show">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform -rotate-15 z-10">
            <span class="text-8xl font-black text-green-500/20 border-8 border-green-500/30 rounded-lg px-8 py-4 select-none">PAID</span>
        </div>
    </template>

    <div class="p-8 md:p-12">
        <div class="flex justify-between items-start mb-12">
            <div x-show="sections.other.show">
                <template x-if="invoice.logoUrl">
                    <img :src="invoice.logoUrl" alt="Company Logo" class="w-32 h-auto">
                </template>
                <template x-if="!invoice.logoUrl">
                    <span class="text-gray-400 font-bold">YOUR LOGO</span>
                </template>
            </div>

            <div class="text-right">
                <h1 class="text-5xl font-black tracking-tighter text-gray-800">INVOICE</h1>
                <p class="text-gray-500 text-sm mt-2">NO. <span x-text="invoice.number"></span></p>
                <p class="text-gray-500 text-sm">Date: <span x-text="formattedDate"></span></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-16 text-sm">
            <div x-show="sections.to.show">
                <p class="font-bold text-gray-500">Billed to:</p>
                <p class="font-semibold text-gray-800" x-text="invoice.to.name"></p>
                <p class="text-gray-600" x-text="invoice.to.address"></p>
                <p class="text-gray-600" x-text="invoice.to.email"></p>
                <p class="text-gray-600" x-text="invoice.to.phone"></p>
            </div>
            <div x-show="sections.from.show">
                <p class="font-bold text-gray-500">From:</p>
                <p class="font-semibold text-gray-800" x-text="invoice.from.name"></p>
                <p class="text-gray-600" x-text="invoice.from.address"></p>
                <p class="text-gray-600" x-text="invoice.from.email"></p>
                <p class="text-gray-600" x-text="invoice.from.phone"></p>
            </div>
        </div>

        <div class="mb-10">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 text-gray-600 font-semibold">
                    <tr>
                        <th class="p-3">Item</th>
                        <th class="p-3 text-center">Quantity</th>
                        <th class="p-3 text-right">Price</th>
                        <th class="p-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="item in invoice.items" :key="item.description">
                        <tr class="border-b border-gray-100">
                            <td class="p-3 font-medium" x-text="item.description"></td>
                            <td class="p-3 text-center" x-text="item.qty"></td>
                            <td class="p-3 text-right" x-text="formatCurrency(item.rate)"></td>
                            <td class="p-3 text-right font-bold" x-text="formatCurrency(item.qty * item.rate)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end" x-show="sections.summary.show">
            <div class="w-full md:w-1/2 lg:w-2/5 text-sm space-y-2">
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-600">Subtotal:</span>
                    <span x-text="formatCurrency(subtotal)"></span>
                </div>
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-600">Discount (<span x-text="invoice.discount"></span>%):</span>
                    <span class="text-red-500" x-text="'-' + formatCurrency(discountAmount)"></span>
                </div>
                <div class="flex justify-between">
                    <span class="font-semibold text-gray-600">Tax (<span x-text="invoice.taxRate"></span>%):</span>
                    <span x-text="formatCurrency(taxAmount)"></span>
                </div>
                <div class="flex justify-between text-lg font-bold border-t border-gray-300 pt-2 mt-2">
                    <span class="text-gray-800">Total:</span>
                    <span class="text-gray-800" x-text="formatCurrency(totalAmount)"></span>
                </div>
            </div>
        </div>

        <div class="text-sm mt-12" x-show="sections.notes.show">
            <p class="mb-1"><span class="font-semibold">Payment method:</span> <span x-text="invoice.paymentMethod"></span></p>
            <p><span class="font-semibold">Note:</span> <span x-text="invoice.footerNotes"></span></p>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 w-full h-48 print:hidden">
        <svg class="w-full h-full" viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg">
            <path fill="#2c3e50" fill-opacity="1" d="M0,224L80,213.3C160,203,320,181,480,186.7C640,192,800,224,960,240C1120,256,1280,256,1360,256L1440,256L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z"></path>
        </svg>
    </div>
</div>
