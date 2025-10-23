<style>
    /* Custom style for zebra-striped table rows */
    .invoice-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }
</style>

<div class="bg-white p-8 sm:p-12 font-sans max-w-4xl mx-auto shadow-lg" style="color: #333;">

    <header class="flex justify-between items-center mb-6">
        <div>
            <div class="flex items-center">
                <div class="w-10 h-10 border-2 border-stone-700 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-stone-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-stone-800" x-text="invoice.from.name || 'BRAND NAME'"></h1>
                    <p class="text-sm text-gray-500">TAGLINE HERE</p>
                </div>
            </div>
        </div>
        <div class="text-right">
            <h2 class="text-4xl font-bold text-stone-700">INVOICE</h2>
        </div>
    </header>

    <section class="bg-gray-100 p-6 grid grid-cols-2 gap-8 rounded-lg">
        <div>
            <p class="font-bold text-gray-600">INVOICE TO:</p>
            <p class="font-semibold" x-text="invoice.to.name"></p>
            <p class="text-sm" x-text="invoice.to.address"></p>
            <p class="text-sm" x-text="invoice.to.phone"></p>
        </div>
        <div class="text-right">
            <p><span class="font-bold text-gray-600">INVOICE NO.:</span> <span x-text="invoice.number"></span></p>
            <p><span class="font-bold text-gray-600">Date:</span> <span x-text="formattedDate"></span></p>
            <p><span class="font-bold">DUE DATE:</span> <span x-text="formattedDueDate"></span></p>

        </div>
    </section>

    <main class="mt-8">
        <table class="w-full text-left invoice-table">
            <thead>
                <tr class="bg-stone-700 text-white text-sm">
                    <th class="p-3">SL</th>
                    <th class="p-3 w-1/2">Product About</th>
                    <th class="p-3 text-right">PRICE</th>
                    <th class="p-3 text-right">QTY</th>
                    <th class="p-3 text-right">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in invoice.items" :key="index">
                    <tr class="border-b border-gray-200">
                        <td class="p-3" x-text="String(index + 1).padStart(2, '0')"></td>
                        <td class="p-3" x-text="item.description"></td>
                        <td class="p-3 text-right" x-text="formatCurrency(item.rate)"></td>
                        <td class="p-3 text-right" x-text="item.qty"></td>
                        <td class="p-3 text-right" x-text="formatCurrency(item.qty * item.rate)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </main>

    <section class="mt-8 grid grid-cols-2 gap-12">
        <div>
            <p class="font-bold">Thanks for your Business</p>
            <p class="text-xs text-gray-600 mt-2"
                x-text="invoice.footerNotes || 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore.'">
            </p>
            <div class="mt-6">
                <p class="font-bold">Payment info:</p>
                <div class="text-sm mt-2">
                    <p><span class="font-semibold">A/C NAME:</span> <span
                            x-text="invoice.paymentMethod || 'Full Name'"></span></p>
                    <p><span class="font-semibold">A/C NO:</span> <span>1234567890</span></p>
                    <p><span class="font-semibold">Bank Name:</span> <span>Bank of America</span></p>
                </div>
            </div>
        </div>
        <div class="text-right">
            <div class="space-y-2 text-gray-700">
                <div class="flex justify-between">
                    <span>Total</span>
                    <span x-text="formatCurrency(taxableAmount)"></span>
                </div>
                <div class="flex justify-between">
                    <span>VAT (<span x-text="invoice.taxRate"></span>%)</span>
                    <span x-text="formatCurrency(taxAmount)"></span>
                </div>
                <div class="bg-stone-700 text-white font-bold p-3 rounded-md mt-4">
                    <div class="flex justify-between">
                        <span>Grand Total</span>
                        <span x-text="formatCurrency(totalAmount)"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-stone-700 text-white p-6 mt-8 -mx-12 -mb-12 rounded-b-lg print:-mx-6 print:-mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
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
                        d="M13.828 21.09c-.429.429-1.121.429-1.55 0l-7.778-7.778a8 8 0 1111.314 0l-2.066 2.066a2 2 0 01-2.828 0l-2.829-2.828a2 2 0 010-2.828l2.066-2.066a8 8 0 010 11.314l-7.778 7.778z" />
                </svg>
                <span>www.stream.com</span>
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
    </footer>
</div>
<div class="pt-6">
                    <button @click.prevent="window.print()"
                        class="w-full bg-gray-800 text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:bg-gray-900 transition-colors duration-300 flex items-center justify-center">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Download / Print Invoice
                    </button>
                </div>
