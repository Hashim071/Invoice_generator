<div class="bg-white rounded-xl shadow-2xl overflow-hidden p-6 sm:p-10 border-t-8 border-teal-700 relative">

    <template x-if="invoice.isPaid && sections.other.show">
        <div class="absolute top-8 right-8 transform rotate-12">
            <span class="text-6xl font-extrabold text-teal-500/30 border-4 border-teal-500/50 rounded-lg px-6 py-2 select-none">PAID</span>
        </div>
    </template>

    <div class="flex flex-col sm:flex-row justify-between items-start mb-10 border-b pb-6">
        <div>
            <template x-if="sections.other.show && invoice.logoUrl">
                <img :src="invoice.logoUrl" alt="Company Logo" class="w-40 h-auto mb-4">
            </template>
            <h1 class="text-4xl font-extrabold text-teal-700 mb-2">INVOICE</h1>
            <p class="text-sm text-gray-500">Invoice No: <span x-text="invoice.number"></span></p>
            <p class="text-sm text-gray-500">Date Issued: <span x-text="formattedDate"></span></p>
        </div>
        <div x-show="sections.from.show" class="text-right mt-6 sm:mt-0">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-1" x-text="invoice.from.name"></h2>
            <p class="text-sm text-gray-600" x-text="invoice.from.address"></p>
            <p class="text-sm text-gray-600" x-text="invoice.from.email"></p>
            <p class="text-sm text-gray-600" x-text="invoice.from.phone"></p>
        </div>
    </div>

    <div x-show="sections.to.show" class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-12 text-sm">
        <div class="p-4 bg-teal-50 rounded-lg">
            <h3 class="font-semibold text-teal-800 mb-2 border-b-2 border-teal-200 inline-block pb-1">BILL TO:</h3>
            <p class="font-bold text-gray-800" x-text="invoice.to.name"></p>
            <p class="text-gray-600" x-text="invoice.to.address"></p>
            <p class="text-gray-600" x-text="invoice.to.email"></p>
            <p class="text-gray-600" x-text="invoice.to.phone"></p>
        </div>
        <div class="p-4 bg-gray-50 rounded-lg sm:text-right">
            <h3 class="font-semibold text-gray-700 mb-2 border-b-2 border-gray-200 inline-block pb-1">PAYMENT DUE:</h3>
            <p class="text-lg font-bold text-teal-700" x-text="formattedDueDate"></p>
        </div>
    </div>

    <div class="mb-10 shadow-lg rounded-lg overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-teal-600 text-white uppercase tracking-wider">
                <tr>
                    <th scope="col" class="px-4 py-3 sm:px-6">Description</th>
                    <th scope="col" class="px-4 py-3 sm:px-6 text-center">Qty</th>
                    <th scope="col" class="px-4 py-3 sm:px-6 text-right">Rate</th>
                    <th scope="col" class="px-4 py-3 sm:px-6 text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <template x-for="item in invoice.items" :key="item.description">
                    <tr class="bg-white hover:bg-teal-50 transition-colors duration-150">
                        <td class="px-4 py-4 sm:px-6 font-medium text-gray-900" x-text="item.description"></td>
                        <td class="px-4 py-4 sm:px-6 text-center text-gray-700" x-text="item.qty"></td>
                        <td class="px-4 py-4 sm:px-6 text-right text-gray-700" x-text="formatCurrency(item.rate)"></td>
                        <td class="px-4 py-4 sm:px-6 text-right font-bold text-gray-900" x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div x-show="sections.summary.show" class="flex justify-end">
        <div class="w-full sm:w-1/2 lg:w-2/3 bg-teal-600 text-white p-6 rounded-lg shadow-xl">
            <div class="flex justify-between py-2 text-xl font-semibold">
                <span>Subtotal:</span>
                <span x-text="formatCurrency(subtotal)"></span>
            </div>
             <div class="flex justify-between py-2 text-lg font-medium">
                <span>Discount (<span x-text="invoice.discount"></span>%):</span>
                <span x-text="'-' + formatCurrency(discountAmount)"></span>
            </div>
            <div class="flex justify-between py-2 text-lg font-medium">
                <span>Tax (<span x-text="invoice.taxRate"></span>%):</span>
                <span x-text="'+' + formatCurrency(taxAmount)"></span>
            </div>
            <div class="flex justify-between py-2 text-xl font-semibold border-t border-teal-500 mt-2 pt-4">
                <span>Total Amount Due (PKR):</span>
                <span class="font-extrabold text-3xl" x-text="formatCurrency(totalAmount)"></span>
            </div>
        </div>
    </div>

    <div x-show="sections.notes.show" class="mt-10 text-sm text-gray-500 border-t pt-4 text-center">
        <p class="font-semibold text-gray-700 mb-1" x-text="invoice.footerNotes"></p>
        <p x-text="invoice.terms"></p>
    </div>
</div>
