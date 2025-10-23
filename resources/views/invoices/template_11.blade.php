<div class="bg-gray-100 p-0 sm:p-8 flex justify-center print:p-0">
    <div class="w-full max-w-4xl bg-black text-white rounded-xl shadow-2xl p-8 sm:p-12 font-sans relative print:shadow-none print:rounded-none">

        <div x-show="invoice.isPaid" class="absolute inset-0 flex items-center justify-center z-10">
            <div class="text-9xl font-black text-green-500 opacity-20 border-8 border-green-500 rounded-md py-4 px-8 transform -rotate-12">
                PAID
            </div>
        </div>

        <header class="flex justify-between items-start mb-12">
            <div>
                <div x-show="invoice.logoUrl" class="mb-4">
                    <img :src="invoice.logoUrl" alt="Company Logo" class="max-w-[150px] max-h-20 object-contain">
                </div>
                <h1 class="text-5xl font-bold tracking-widest uppercase">Invoice</h1>
            </div>
            <div class="flex items-center space-x-4">
                 <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0 0H8V8H0V0ZM0 16H8V24H0V16ZM16 0H24V8H16V0ZM16 16H24V24H16V16ZM10 4H14V0H10V4ZM10 24H14V20H10V24ZM4 10H0V14H4V10ZM24 10H20V14H24V10Z" fill="white"/></svg>
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z" fill="white" fill-opacity="0.5"/><path d="M12 6C8.69 6 6 8.69 6 12C6 15.31 8.69 18 12 18C15.31 18 18 15.31 18 12C18 8.69 15.31 6 12 6ZM12 16C9.79 16 8 14.21 8 12C8 9.79 9.79 8 12 8C14.21 8 16 9.79 16 12C16 14.21 14.21 16 12 16Z" fill="white"/></svg>
            </div>
        </header>

        <div class="grid grid-cols-2 gap-8 mb-12">
            <div>
                <p class="font-bold text-gray-300 text-sm mb-2">FROM:</p>
                <p class="font-bold text-lg" x-text="invoice.from.name"></p>
                <p x-text="invoice.from.address"></p>
                <p x-text="invoice.from.email"></p>
                <p x-text="invoice.from.phone"></p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-300 text-sm mb-2">TO:</p>
                <p class="font-bold text-lg" x-text="invoice.to.name"></p>
                <p x-text="invoice.to.address"></p>
                <p x-text="invoice.to.email"></p>
                <p x-text="invoice.to.phone"></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-12">
            <div></div>
             <div class="text-right bg-gray-900 p-4 rounded-lg">
                <p><span class="font-bold text-gray-400">Invoice #</span> <span x-text="invoice.number"></span></p>
                <p><span class="font-bold text-gray-400">Date Issued:</span> <span x-text="formattedDate"></span></p>
                <p><span class="font-bold text-gray-400">Due Date:</span> <span x-text="formattedDueDate"></span></p>
            </div>
        </div>


        <div class="mb-12">
            <div class="grid grid-cols-10 gap-4 text-left font-bold border-b-2 border-white pb-2 mb-2">
                <div class="col-span-5">DESCRIPTION</div>
                <div class="col-span-2 text-right">RATE</div>
                <div class="col-span-1 text-right">QTY</div>
                <div class="col-span-2 text-right">AMOUNT</div>
            </div>

            <template x-for="(item, index) in invoice.items" :key="index">
                <div class="grid grid-cols-10 gap-4 text-left border-b border-gray-700 py-3 items-center">
                    <div class="col-span-5" x-text="item.description"></div>
                    <div class="col-span-2 text-right" x-text="formatCurrency(item.rate)"></div>
                    <div class="col-span-1 text-right" x-text="item.qty"></div>
                    <div class="col-span-2 text-right" x-text="formatCurrency(item.qty * item.rate)"></div>
                </div>
            </template>
        </div>

        <div class="flex justify-end mb-12">
            <div class="w-full md:w-2/5">
                <div class="flex justify-between text-lg text-gray-300">
                    <span>Subtotal</span>
                    <span x-text="formatCurrency(subtotal)"></span>
                </div>
                 <div class="flex justify-between text-lg text-gray-300">
                    <span>Discount (<span x-text="invoice.discount"></span>%)</span>
                    <span x-text="'-' + formatCurrency(discountAmount)"></span>
                </div>
                 <div class="flex justify-between text-lg text-gray-300">
                    <span>Tax (<span x-text="invoice.taxRate"></span>%)</span>
                    <span x-text="formatCurrency(taxAmount)"></span>
                </div>
                <div class="flex justify-between text-lg text-gray-300">
                    <span>Deposit Paid</span>
                    <span x-text="'-' + formatCurrency(invoice.depositReceived)"></span>
                </div>
                <div class="flex justify-between text-2xl font-bold border-t-2 border-white mt-2 pt-2">
                    <span>Amount Due</span>
                    <span x-text="formatCurrency(totalAmount)"></span>
                </div>
            </div>
        </div>

        <div class="border-t-2 border-gray-700 pt-6">
             <div x-show="invoice.terms" class="mb-4">
                <h3 class="font-bold mb-2">TERMS & CONDITIONS:</h3>
                <p class="text-sm text-gray-400 max-w-md" x-text="invoice.terms"></p>
            </div>
            <div x-show="invoice.footerNotes">
                <h3 class="font-bold mb-2">NOTES:</h3>
                <p class="text-sm text-gray-400 max-w-md" x-text="invoice.footerNotes"></p>
            </div>
        </div>
    </div>
</div>
