<div class="bg-white rounded-xl shadow-2xl overflow-hidden p-6 sm:p-10 border-t-8 border-indigo-600 relative">

    <template x-if="invoice.isPaid && sections.other.show">
        <div class="absolute top-8 right-8 transform rotate-12">
            <span class="text-6xl font-extrabold text-green-500/30 border-4 border-green-500/50 rounded-lg px-6 py-2">PAID</span>
        </div>
    </template>

    <div class="flex flex-col sm:flex-row justify-between items-start mb-10 border-b pb-6">
        <div>
            <template x-if="sections.other.show && invoice.logoUrl">
                <img :src="invoice.logoUrl" alt="Company Logo" class="w-48 h-auto mb-4">
            </template>
            <h1 class="text-4xl font-extrabold text-indigo-600 mb-2">INVOICE</h1>
            <p class="text-sm text-gray-500">Invoice No: <span x-text="invoice.number"></span></p>
            <p class="text-sm text-gray-500">Date Issued: <span x-text="formattedDate"></span></p>
        </div>
        <div x-show="sections.from.show" class="text-right mt-6 sm:mt-0">
            <h2 class="text-2xl font-bold text-gray-800" x-text="invoice.from.name"></h2>
            <p class="text-sm text-gray-600" x-text="invoice.from.address"></p>
            <p class="text-sm text-gray-600" x-text="invoice.from.email"></p>
            <p class="text-sm text-gray-600" x-text="invoice.from.phone"></p>
        </div>
    </div>

    <div x-show="sections.to.show" class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-12 text-sm">
        <div>
            <h3 class="font-semibold text-gray-700 mb-2 border-b-2 border-indigo-100 inline-block pb-1">BILL TO:</h3>
            <p class="font-bold text-gray-800" x-text="invoice.to.name"></p>
            <p class="text-gray-600" x-text="invoice.to.address"></p>
            <p class="text-gray-600" x-text="invoice.to.email"></p>
            <p class="text-gray-600" x-text="invoice.to.phone"></p>
        </div>
    </div>

    <div class="mb-10 shadow-lg rounded-lg overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-600 text-white uppercase tracking-wider">
                <tr>
                    <th scope="col" class="px-4 py-3 sm:px-6">Description</th>
                    <th scope="col" class="px-4 py-3 sm:px-6 text-center">Qty</th>
                    <th scope="col" class="px-4 py-3 sm:px-6 text-right">Rate</th>
                    <th scope="col" class="px-4 py-3 sm:px-6 text-right">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <template x-for="item in invoice.items" :key="item.description">
                    <tr class="bg-white">
                        <td class="px-4 py-4 sm:px-6 font-medium text-gray-900" x-text="item.description"></td>
                        <td class="px-4 py-4 sm:px-6 text-center text-gray-600" x-text="item.qty"></td>
                        <td class="px-4 py-4 sm:px-6 text-right text-gray-600" x-text="formatCurrency(item.rate)"></td>
                        <td class="px-4 py-4 sm:px-6 text-right font-bold text-gray-900" x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div x-show="sections.summary.show" class="flex justify-end">
        <div class="w-full sm:w-1/2 lg:w-2/3 bg-gray-100 p-4 rounded-lg shadow-inner">
            <div class="flex justify-between py-2 text-lg font-semibold text-gray-800">
                <span>Total Amount Due (PKR):</span>
                <span class="text-indigo-600 font-extrabold text-2xl" x-text="formatCurrency(totalAmount)"></span>
            </div>
        </div>
    </div>

    <div x-show="sections.notes.show" class="mt-10 text-xs text-gray-500 border-t pt-4 text-center">
        <p x-text="invoice.footerNotes"></p>
    </div>
</div>
