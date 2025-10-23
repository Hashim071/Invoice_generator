<div class="bg-white p-8 sm:p-12 font-sans max-w-4xl mx-auto print:p-6" style="color: #333;">
    <header class="flex justify-between items-start pb-6 border-b-4 border-yellow-400">
        <div>
            <div x-show="invoice.logoUrl" class="mb-4">
                <img :src="invoice.logoUrl" alt="Company Logo" class="max-h-16">
            </div>
            <div class="flex items-center">
                <svg class="h-8 w-8 mr-2 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h6m-6 4h6m-6 4h6" />
                </svg>
                <h1 class="text-2xl font-bold" x-text="invoice.from.name"></h1>
            </div>
            <div class="mt-8">
                <p class="font-bold text-gray-500">Billing To</p>
                <div class="border-l-2 border-yellow-400 pl-4 mt-2">
                    <p class="font-bold" x-text="invoice.to.name"></p>
                    <p class="text-sm" x-text="invoice.to.address"></p>
                    <p class="text-sm" x-text="invoice.to.email"></p>
                    <p class="text-sm" x-text="invoice.to.phone"></p>
                    <p class="text-sm" x-text="invoice.to.fax"></p>
                </div>
            </div>
        </div>
        <div class="text-right">
            <div class="bg-gray-800 text-white py-2 px-6 rounded-md inline-block">
                <h2 class="text-3xl font-bold tracking-widest">INVOICE</h2>
            </div>
            <div class="mt-4 text-sm space-y-1">
                <p><span class="font-bold">INVOICE #:</span> <span x-text="invoice.number"></span></p>
                <p><span class="font-bold">DATE:</span> <span x-text="formattedDate"></span></p>
                <p><span class="font-bold">DUE DATE:</span> <span x-text="formattedDueDate"></span></p>
            </div>
        </div>
    </header>

    <main class="mt-8">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-100 text-sm font-bold">
                    <th class="p-3">SL</th>
                    <th class="p-3 w-1/2">ITEM DESCRIPTION</th>
                    <th class="p-3 text-right">QTY</th>
                    <th class="p-3 text-right">RATE</th>
                    <th class="p-3 text-right">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in invoice.items" :key="index">
                    <tr class="border-b border-gray-200">
                        <td class="p-3" x-text="index + 1"></td>
                        <td class="p-3" x-text="item.description"></td>
                        <td class="p-3 text-right" x-text="item.qty"></td>
                        <td class="p-3 text-right" x-text="formatCurrency(item.rate)"></td>
                        <td class="p-3 text-right" x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </main>

    <section class="mt-8 grid grid-cols-2 gap-8">
        <div>
            <p class="font-bold">Payment Info:</p>
            <div class="text-sm mt-2">
                <p><span class="font-semibold">Account #:</span> <span
                        x-text="invoice.paymentMethod || '123-456-789'"></span></p>
                <p><span class="font-semibold">A/C Name:</span> <span>Your Company Name</span></p>
            </div>
            <div class="mt-8">
                <p class="font-bold">Terms & Conditions:</p>
                <p class="text-xs text-gray-600 mt-2" x-text="invoice.terms"></p>
            </div>
        </div>
        <div class="text-right">
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="font-bold text-gray-600">Subtotal</span>
                    <span x-text="formatCurrency(subtotal)"></span>
                </div>
                <div class="flex justify-between">
                    <span class="font-bold text-gray-600">Tax vat (<span x-text="invoice.taxRate"></span>%)</span>
                    <span x-text="formatCurrency(taxAmount)"></span>
                </div>
                <div class="flex justify-between">
                    <span class="font-bold text-gray-600">Discount (<span x-text="invoice.discount"></span>%)</span>
                    <span x-text="'-' + formatCurrency(discountAmount)"></span>
                </div>
                <div class="bg-yellow-400 text-black font-bold p-3 rounded-md mt-4">
                    <div class="flex justify-between">
                        <span>Total</span>
                        <span x-text="formatCurrency(totalAmount)"></span>
                    </div>
                </div>
            </div>
            <div class="mt-20 text-center">
                <p class="border-t border-gray-400 pt-2">Company Signature</p>
            </div>
        </div>
    </section>

    <footer class="relative mt-16 -mx-12 -mb-12 print:-mx-6 print:-mb-6">
        <div class="text-yellow-400">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="currentColor"
                    d="M0,224L60,202.7C120,181,240,139,360,144C480,149,600,203,720,208C840,213,960,171,1080,154.7C1200,139,1320,149,1380,154.7L1440,160L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z">
                </path>
            </svg>
        </div>
        <div class="absolute bottom-0 w-full p-8 text-black text-sm">
            <div class="grid grid-cols-3 gap-4">
                <div class="flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span x-text="invoice.from.phone"></span>
                </div>
                <div class="flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span x-text="invoice.from.email"></span>
                </div>
                <div class="flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span x-text="invoice.from.address"></span>
                </div>
            </div>
        </div>
    </footer>
</div>
