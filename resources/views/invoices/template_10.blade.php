<div class="bg-white rounded-lg shadow-lg font-sans max-w-4xl mx-auto">
    <div class="bg-gray-800 p-8 rounded-t-lg">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <template x-if="sections.other.show && invoice.logoUrl">
                    <img :src="invoice.logoUrl" alt="Company Logo"
                        class="w-16 h-16 rounded-full object-cover mr-4 border-2 border-green-500">
                </template>
                <div>
                    <h1 class="text-white text-2xl font-bold" x-text="invoice.from.name"></h1>
                    <p class="text-gray-400 text-sm"></p>
                </div>
            </div>
            <h2 class="text-white text-5xl font-extrabold tracking-wider">INVOICE</h2>
        </div>
    </div>
    <div class="bg-green-500 h-2"></div>

    <div class="p-8">
        <div class="flex justify-between mb-8">
            <div x-show="sections.to.show" class="w-1/2">
                <h3 class="text-gray-500 font-semibold mb-2">INVOICE TO:</h3>
                <p class="font-bold text-gray-800 text-lg" x-text="invoice.to.name"></p>
                <p class="text-gray-600" x-text="invoice.to.address"></p>
                <p class="text-gray-600" x-text="invoice.to.email"></p>
                <p class="text-gray-600" x-text="invoice.to.phone"></p>
                <p class="text-gray-600" x-text="invoice.to.fax"></p>
            </div>

            <div class="w-1/2 text-right">
                <div class="mb-2">
                    <span class="font-semibold text-gray-600">Invoice#:</span>
                    <span class="text-gray-800" x-text="invoice.number"></span>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Date:</span>
                    <span class="text-gray-800" x-text="formattedDate"></span>
                </div>
                <div class="mt-2">
                    <span class="font-bold text-gray-700">Due Date:</span>
                    <span x-text="invoice.dueDate"></span>
                </div>
                <template x-if="invoice.isPaid && sections.other.show">
                    <div class="mt-4">
                        <span
                            class="bg-green-100 text-green-800 text-lg font-semibold px-4 py-2 rounded-full">Paid</span>
                    </div>
                </template>
            </div>
        </div>

        <table class="w-full text-left mb-8">
            <thead class="border-b-2 border-gray-200">
                <tr>
                    <th class="px-4 py-2 text-gray-500 font-semibold">SL</th>
                    <th class="px-4 py-2 text-gray-500 font-semibold w-1/2">Item Description</th>
                    <th class="px-4 py-2 text-gray-500 font-semibold text-right">Price</th>
                    <th class="px-4 py-2 text-gray-500 font-semibold text-right">Qty</th>
                    <th class="px-4 py-2 text-gray-500 font-semibold text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in invoice.items" :key="index">
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3" x-text="index + 1"></td>
                        <td class="px-4 py-3" x-text="item.description"></td>
                        <td class="px-4 py-3 text-right" x-text="formatCurrency(item.rate)"></td>
                        <td class="px-4 py-3 text-right" x-text="item.qty"></td>
                        <td class="px-4 py-3 text-right font-semibold" x-text="formatCurrency(item.qty * item.rate)">
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>

        <div class="flex justify-between items-start">
            <div class="w-2/3 pr-10">
                <h4 class="font-bold text-gray-800 mb-2">Thank you for your business</h4>
                <p class="text-gray-600 text-sm" x-text="invoice.terms"></p>
                <div class="mt-6">
                    <h5 class="font-semibold text-gray-700 mb-1">Payment is to:</h5>
                    <p class="text-gray-600 text-sm">
                        Acct. Name: <span x-text="invoice.from.name"></span><br>
                        Acct. Number: 123-456-7890 (Placeholder)<br>
                        Bank Name: ABC Bank (Placeholder)
                    </p>
                </div>
            </div>
            <div x-show="sections.summary.show" class="w-1/3">
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Sub Total:</span>
                        <span class="font-semibold" x-text="formatCurrency(subtotal)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Discount (<span x-text="invoice.discount"></span>%):</span>
                        <span class="font-semibold" x-text="formatCurrency(discountAmount)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax (<span x-text="invoice.taxRate"></span>%):</span>
                        <span class="font-semibold" x-text="formatCurrency(taxAmount)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Deposit:</span>
                        <span class="font-semibold" x-text="formatCurrency(invoice.depositReceived)"></span>
                    </div>
                    <div class="flex justify-between border-t-2 pt-2 mt-2 border-gray-800">
                        <span class="font-bold text-lg">Total (PKR):</span>
                        <span class="font-bold text-lg" x-text="formatCurrency(totalAmount)"></span>
                    </div>
                </div>
                <div class="mt-12 text-center">
                    <p class="text-gray-600">_________________________</p>
                    <p class="text-sm font-semibold text-gray-700">Authorized Sign</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-green-500 h-1"></div>
    <div class="bg-gray-800 text-white p-6 rounded-b-lg text-xs">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                    </path>
                </svg>
                <span x-text="invoice.from.phone"></span>
            </div>
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                </svg>
                <span x-text="invoice.from.email"></span>
            </div>
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span x-text="invoice.from.address"></span>
            </div>
        </div>
    </div>
</div>
