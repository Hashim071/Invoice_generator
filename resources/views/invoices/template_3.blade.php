<div class="bg-white shadow-lg rounded-xl overflow-hidden min-h-[900px] flex flex-col relative">

    <template x-if="invoice.isPaid">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform -rotate-15 z-10">
            <span
                class="text-8xl font-black text-green-500/20 border-8 border-green-500/30 rounded-lg px-8 py-4 select-none">PAID</span>
        </div>
    </template>

    <div class="bg-blue-800 text-white p-8 flex justify-between items-center print:bg-blue-800 print:text-white">
        <div>
            <template x-if="invoice.logoUrl">
                <img :src="invoice.logoUrl" alt="Company Logo" class="w-40 h-auto mb-4 bg-white p-2 rounded-md">
            </template>
            <h1 class="text-5xl font-extrabold tracking-tight">INVOICE</h1>
        </div>
        <div class="text-right text-sm">
            <h2 class="text-lg font-bold" x-text="invoice.from.name"></h2>
            <p x-text="invoice.from.address"></p>
            <p x-text="invoice.from.email"></p>
            <p x-text="invoice.from.phone"></p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 p-8 border-b pb-6">
        <div>
            <p class="text-sm text-gray-700"><strong>Invoice No.</strong> <span x-text="invoice.number"></span></p>
            <p class="text-sm text-gray-700"><strong>Date of Issue</strong> <span x-text="formattedDate"></span></p>
            <p class="text-sm text-gray-700"><strong>Due Date</strong> <span x-text="formattedDueDate"></span></p>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-sm text-gray-700"><strong>Bill To</strong></p>
            <p class="text-sm font-bold text-gray-800" x-text="invoice.to.name"></p>
            <p class="text-sm text-gray-600" x-text="invoice.to.address"></p>
            <p class="text-sm text-gray-600" x-text="invoice.to.email"></p>
            <p class="text-sm text-gray-600" x-text="invoice.to.phone"></p>
        </div>
    </div>

    <div class="flex-grow p-8">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="bg-gray-100 uppercase text-gray-600 text-xs font-semibold tracking-wider">
                    <th class="px-4 py-3 border-b-2 border-gray-300">Item</th>
                    <th class="px-4 py-3 border-b-2 border-gray-300">Description</th>
                    <th class="px-4 py-3 border-b-2 border-gray-300 text-center">Qty/Hours</th>
                    <th class="px-4 py-3 border-b-2 border-gray-300 text-right">Rate</th>
                    <th class="px-4 py-3 border-b-2 border-gray-300 text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <template x-for="(item, index) in invoice.items" :key="index">
                    <tr class="bg-white">
                        <td class="px-4 py-3 text-gray-800" x-text="index + 1"></td>
                        <td class="px-4 py-3 font-medium text-gray-900" x-text="item.description"></td>
                        <td class="px-4 py-3 text-center text-gray-700" x-text="item.qty"></td>
                        <td class="px-4 py-3 text-right text-gray-700" x-text="formatCurrency(item.rate)"></td>
                        <td class="px-4 py-3 text-right font-bold text-gray-900"
                            x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>

                <template x-for="i in Math.max(0, 5 - invoice.items.length)">
                    <tr class="h-10 bg-white">
                        <td class="px-4 py-3 border-b border-gray-100"></td>
                        <td class="px-4 py-3 border-b border-gray-100"></td>
                        <td class="px-4 py-3 border-b border-gray-100"></td>
                        <td class="px-4 py-3 border-b border-gray-100"></td>
                        <td class="px-4 py-3 border-b border-gray-100"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div class="p-8 border-t bg-gray-50 grid grid-cols-1 sm:grid-cols-2 gap-8">
        <div>
            <h3 class="font-semibold text-gray-700 mb-2">Terms</h3>
            <p class="text-sm text-gray-600" x-text="invoice.terms"></p>
        </div>
        <div class="sm:text-right">
            <div class="mb-2">
                <span class="text-gray-700 font-semibold">Subtotal:</span>
                <span class="ml-2 font-medium" x-text="formatCurrency(subtotal)"></span>
            </div>
            <div class="mb-2">
                <span class="text-gray-700 font-semibold">Discount (<span x-text="invoice.discount"></span>%):</span>
                <span class="ml-2 font-medium text-red-600" x-text="formatCurrency(discountAmount)"></span>
            </div>
            <div class="mb-2">
                <span class="text-gray-700 font-semibold">Tax Rate (<span x-text="invoice.taxRate"></span>%):</span>
                <span class="ml-2 font-medium" x-text="formatCurrency(taxAmount)"></span>
            </div>
            <div class="border-t border-gray-300 pt-2 mt-2">
                <span class="text-gray-800 font-bold text-xl">Total:</span>
                <span class="ml-2 text-blue-700 font-extrabold text-2xl" x-text="formatCurrency(totalAmount)"></span>
            </div>
        </div>
    </div>

    <div class="bg-blue-800 text-white text-center p-4 text-sm print:bg-blue-800 print:text-white">
        <p x-text="invoice.footerNotes"></p>
    </div>
</div>
