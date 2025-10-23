<div class="bg-white shadow-lg rounded-xl overflow-hidden font-sans text-gray-800 p-8 md:p-12 relative">

    <template x-if="invoice.isPaid && sections.other.show">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 transform -rotate-15 z-10">
            <span class="text-8xl font-black text-green-500/20 border-8 border-green-500/30 rounded-lg px-8 py-4 select-none">PAID</span>
        </div>
    </template>

    <div class="flex justify-between items-start mb-12 border-b-2 border-teal-500 pb-6">
        <div class="flex items-center" x-show="sections.from.show">
            <template x-if="sections.other.show && invoice.logoUrl">
                <img :src="invoice.logoUrl" alt="Company Logo" class="w-24 h-auto mr-4">
            </template>
            <div>
                <h1 class="text-3xl font-bold text-teal-600" x-text="invoice.from.name"></h1>
                <p class="text-sm" x-text="invoice.from.address"></p>
                <p class="text-sm">P: <span x-text="invoice.from.phone"></span></p>
                <p class="text-sm">E: <span x-text="invoice.from.email"></span></p>
            </div>
        </div>
        <div class="text-right">
            <h2 class="text-4xl font-extrabold text-gray-800">INVOICE</h2>
            <div class="text-sm mt-2">
                <p><strong>Invoice #:</strong> <span x-text="invoice.number"></span></p>
                <p><strong>Invoice Date:</strong> <span x-text="formattedDate"></span></p>
                <p><strong>Due Date:</strong> <span x-text="formattedDueDate"></span></p>
            </div>
        </div>
    </div>

    <div class="mb-12" x-show="sections.to.show">
        <h3 class="text-sm font-semibold mb-2 text-gray-500">Bill To:</h3>
        <p class="font-bold text-lg" x-text="invoice.to.name"></p>
        <p x-text="invoice.to.address"></p>
        <p>Phone: <span x-text="invoice.to.phone"></span></p>
        <p>Email: <span x-text="invoice.to.email"></span></p>
    </div>

    <div class="mb-10">
        <table class="w-full text-left text-sm">
            <thead class="bg-teal-600/10 text-teal-800 font-semibold tracking-wider">
                <tr>
                    <th class="p-3">Item #</th>
                    <th class="p-3">Description</th>
                    <th class="p-3 text-center">Qty</th>
                    <th class="p-3 text-right">Unit Price</th>
                    <th class="p-3 text-right">Price</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in invoice.items" :key="index">
                    <tr class="border-b border-gray-200">
                        <td class="p-3 font-medium" x-text="index + 1"></td>
                        <td class="p-3" x-text="item.description"></td>
                        <td class="p-3 text-center" x-text="item.qty"></td>
                        <td class="p-3 text-right" x-text="formatCurrency(item.rate)"></td>
                        <td class="p-3 text-right font-bold" x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <div class="flex justify-end" x-show="sections.summary.show">
        <div class="w-full md:w-1/2 lg:w-2/5 text-sm">
            <div class="flex justify-between border-b py-2">
                <span class="font-semibold text-gray-600">Subtotal:</span>
                <span x-text="formatCurrency(subtotal)"></span>
            </div>
             <div class="flex justify-between border-b py-2">
                <span class="font-semibold text-gray-600">Discount (<span x-text="invoice.discount"></span>%):</span>
                <span class="text-red-500" x-text="'-' + formatCurrency(discountAmount)"></span>
            </div>
            <div class="flex justify-between border-b py-2">
                <span class="font-semibold text-gray-600">Tax (<span x-text="invoice.taxRate"></span>%):</span>
                <span x-text="formatCurrency(taxAmount)"></span>
            </div>
            <div class="flex justify-between bg-teal-600/10 text-base font-bold py-3 px-2 rounded-md mt-2">
                <span class="text-teal-800">TOTAL:</span>
                <span class="text-teal-800" x-text="formatCurrency(totalAmount)"></span>
            </div>
        </div>
    </div>

    <div class="text-center text-xs text-gray-500 mt-16" x-show="sections.notes.show">
        <p class="font-semibold" x-text="invoice.terms"></p>
        <p class="mt-1" x-text="invoice.footerNotes"></p>
    </div>
</div>
