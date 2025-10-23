<div class="bg-white p-8 sm:p-10 font-sans max-w-4xl mx-auto shadow-lg" style="color: #333;">

    <header class="bg-purple-800 p-6 -mx-10 -mt-10 rounded-t-lg">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <div class="w-10 h-10 border-2 border-white rounded-full flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white uppercase tracking-wider"
                        x-text="invoice.from.name || 'COMPANY'"></h1>
                    <p class="text-sm text-purple-200">SLOGAN</p>
                </div>
            </div>
            <div class="bg-white text-purple-800 py-2 px-8 rounded-md">
                <h2 class="text-3xl font-bold">INVOICE</h2>
            </div>
        </div>
        <div class="mt-4 bg-purple-900 bg-opacity-50 p-3 rounded-md text-right">
            <p><span class="font-bold text-white">INVOICE NO.: </span>
                <span class="text-purple-200" x-text="invoice.number"></span>
            </p>
            <p><span class="font-bold text-white">DATE : </span>
                <span class="text-purple-200" x-text="formattedDate"></span>
            </p>
            <span class="font-bold text-white">DUE DATE : </span>
            <span class="text-purple-200" x-text="formattedDueDate"></span>
        </div>
    </header>

    <section class="mt-8">
        <div class="w-1/2">
            <p class="font-bold text-gray-500">INVOICE TO</p>
            <div class="mt-2">
                <p class="font-semibold text-lg" x-text="invoice.to.name"></p>
                <p class="text-sm"><span class="font-semibold">Phone No:</span> <span x-text="invoice.to.phone"></span>
                </p>
                <p class="text-sm"><span class="font-semibold">Address:</span> <span x-text="invoice.to.address"></span>
                </p>
                <p class="text-sm"><span class="font-semibold">Address:</span> <span x-text="invoice.to.email"></span>
                </p>
                <p class="text-sm"><span class="font-semibold">Fax:</span> <span x-text="invoice.to.fax"></span></p>
            </div>
        </div>
    </section>

    <main class="mt-8">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-purple-800 text-white text-sm uppercase">
                    <th class="p-3">No.</th>
                    <th class="p-3 w-1/2">Product About</th>
                    <th class="p-3 text-right">PRICE</th>
                    <th class="p-3 text-right">QTY</th>
                    <th class="p-3 text-right">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(item, index) in invoice.items" :key="index">
                    <tr class="border-b border-dashed border-gray-300">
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
            <p class="font-bold text-lg" x-text="invoice.terms ? 'Terms & Conditions:' : 'Lorem Ipsum'"></p>
            <p class="text-xs text-gray-600 mt-2"
                x-text="invoice.terms || 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.'">
            </p>
            <div class="mt-16">
                <p class="font-bold">Name of Manager</p>
                <p class="border-t border-gray-400 pt-2 mt-4">Signature</p>
            </div>
        </div>
        <div class="text-right">
            <div class="space-y-3 text-gray-700">
                <div class="flex justify-between">
                    <span>Total</span>
                    <span x-text="formatCurrency(taxableAmount)"></span>
                </div>
                <div class="flex justify-between">
                    <span>VAT (<span x-text="invoice.taxRate"></span>%)</span>
                    <span x-text="formatCurrency(taxAmount)"></span>
                </div>
                <div class="flex justify-between">
                    <span>Discount (<span x-text="invoice.discount"></span>%)</span>
                    <span x-text="'-' + formatCurrency(discountAmount)"></span>
                </div>
                <div class="bg-purple-800 text-white font-bold p-3 rounded-md mt-4">
                    <div class="flex justify-between">
                        <span>Pay Total</span>
                        <span x-text="formatCurrency(totalAmount)"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="relative mt-16 -mx-10 -mb-10 print:-mx-6 print:-mb-6">
        <div class="text-purple-800">
            <svg viewBox="0 0 100 25" preserveAspectRatio="none" class="w-full h-auto">
                <polygon fill="currentColor" points="0,25 100,0 100,25" />
            </svg>
        </div>
        <div class="absolute bottom-0 w-full p-6 text-white text-xs">
            <div class="grid grid-cols-3 gap-4">
                <div class="flex items-center">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span x-text="invoice.from.phone"></span>
                </div>
                <div class="flex items-center">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span x-text="invoice.from.email"></span>
                </div>
                <div class="flex items-center">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
