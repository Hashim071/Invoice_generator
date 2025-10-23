<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }

        .toggle-checkbox:checked {
            right: 0;
            border-color: #4ade80;
        }

        .toggle-checkbox:checked+.toggle-label {
            background-color: #4ade80;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <style>
        /* Add this @page rule */
        @page {
            size: A4;
            margin: 0;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                margin: 0;
                /* Ensures body margin is removed */
            }

            .no-print {
                display: none;
            }

            /* This ensures the invoice uses the full page width when printing */
            .print\:col-span-2 {
                grid-column: span 2 / span 2;
            }
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }

        .toggle-checkbox:checked {
            right: 0;
            border-color: #4ade80;
        }

        .toggle-checkbox:checked+.toggle-label {
            background-color: #4ade80;
        }
    </style>
</head>

<body>
    <div x-data="invoiceGenerator()" x-cloak class="container mx-auto p-4 sm:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="no-print bg-white p-6 rounded-xl shadow-lg space-y-6">

                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-700">Basic Details</h3>
                    </div>
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Invoice No:</label>
                            <input type="text" x-model="invoice.number"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date Issued:</label>
                            <input type="date" x-model="invoice.date"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Due Date:</label>
                            <input type="date" x-model="invoice.dueDate"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-700">From</h3>
                        <button @click="sections.from.show = !sections.from.show"
                            class="text-gray-400 hover:text-gray-600">
                            <svg x-show="sections.from.show" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="!sections.from.show" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <div x-show="sections.from.show" class="mt-4 space-y-2">
                        <input type="text" x-model="invoice.from.name" placeholder="Your Company Name"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <input type="text" x-model="invoice.from.address" placeholder="Address"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <input type="email" x-model="invoice.from.email" placeholder="Email Address"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <input type="tel" x-model="invoice.from.phone" placeholder="Phone Number"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                    </div>
                </div>

                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-700">Bill To</h3>
                        <button @click="sections.to.show = !sections.to.show"
                            class="text-gray-400 hover:text-gray-600"></button>
                    </div>
                    <div x-show="sections.to.show" class="mt-4 space-y-2">
                        <input type="text" x-model="invoice.to.name" placeholder="Client Name"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <input type="text" x-model="invoice.to.address" placeholder="Client Address"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <input type="email" x-model="invoice.to.email" placeholder="Client Email"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <input type="tel" x-model="invoice.to.phone" placeholder="Client Phone"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        <input type="tel" x-model="invoice.to.fax" placeholder="Client Fax"
                            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                    </div>
                </div>

                <div class="p-4 border rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-700">Items</h3>
                    <div class="mt-4">
                        <template x-for="(item, index) in invoice.items" :key="index">
                            <div class="grid grid-cols-12 gap-2 mb-3 p-2 border rounded-md">
                                <div class="col-span-12"><input type="text" x-model="item.description"
                                        placeholder="Description"
                                        class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"></div>
                                <div class="col-span-3"><input type="number" x-model.number="item.qty"
                                        placeholder="Qty/Hours"
                                        class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"></div>
                                <div class="col-span-4"><input type="number" x-model.number="item.rate"
                                        placeholder="Rate"
                                        class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"></div>
                                <div class="col-span-4 flex items-center"><span class="text-gray-800 font-semibold"
                                        x-text="formatCurrency(item.qty * item.rate)"></span></div>
                                <div class="col-span-1 flex items-center"><button @click="removeItem(index)"
                                        class="text-red-500 hover:text-red-700">&times;</button></div>
                            </div>
                        </template>
                        <button @click="addItem()"
                            class="mt-2 text-sm font-semibold text-indigo-600 hover:text-indigo-800">+ Add
                            Item</button>
                    </div>
                </div>

                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-700">Summary Fields</h3>
                        <button @click="sections.summary.show = !sections.summary.show"
                            class="text-gray-400 hover:text-gray-600"></button>
                    </div>
                    <div x-show="sections.summary.show" class="mt-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Discount (%):</label>
                            <input type="number" x-model.number="invoice.discount"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tax Rate (%):</label>
                            <input type="number" x-model.number="invoice.taxRate"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Deposit Received:</label>
                            <input type="number" x-model.number="invoice.depositReceived"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-700">Extra Notes</h3>
                        <button @click="sections.notes.show = !sections.notes.show"
                            class="text-gray-400 hover:text-gray-600"></button>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Payment Method:</label>
                        <input type="text" x-model="invoice.paymentMethod"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                    </div>
                    <div x-show="sections.notes.show" class="mt-4 space-y-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Terms:</label>
                            <textarea x-model="invoice.terms" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"
                                rows="3"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Footer Notes:</label>
                            <textarea x-model="invoice.footerNotes" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm"
                                rows="2"></textarea>
                        </div>
                    </div>
                </div>

                <div class="p-4 border rounded-lg">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-700">Other</h3>
                        <button @click="sections.other.show = !sections.other.show"
                            class="text-gray-400 hover:text-gray-600"></button>
                    </div>
                    <div x-show="sections.other.show" class="mt-4 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Company Logo:</label>
                            <input type="file" @change="handleLogoUpload($event)"
                                class="mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Invoice Status:</label>
                            <div class="relative inline-block w-40 flex items-center cursor-pointer mt-1">
                                <span class="mr-3 text-gray-900 font-medium"
                                    x-text="invoice.isPaid ? 'Paid' : 'Unpaid'"></span>
                                <div class="relative">
                                    <input type="checkbox" x-model="invoice.isPaid"
                                        class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer" />
                                    <label
                                        class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer w-14"></label>
                                </div>
                            </div>
                        </div>
                    </div>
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
            </div>

            <div class="print:col-span-2">
                @include('invoices.' . $templateName)
            </div>
        </div>
    </div>

    <script>
        function invoiceGenerator() {
            return {
                // Section visibility state
                sections: {
                    from: {
                        show: true
                    },
                    to: {
                        show: true
                    },
                    summary: {
                        show: true
                    },
                    notes: {
                        show: true
                    },
                    other: {
                        show: true
                    },
                },

                // Invoice data
                invoice: {
                    number: 'INV-001',
                    date: new Date().toISOString().slice(0, 10),
                    dueDate: new Date(new Date().setDate(new Date().getDate() + 7)).toISOString().slice(0, 10),
                    logoUrl: null,
                    isPaid: false,
                    from: {
                        name: 'WeGraphers',
                        address: 'Gulberg Green Islamabad',
                        email: 'contact@wegraphers.com',
                        phone: '+92 123 4567890'
                    },
                    to: {
                        name: 'Client Name',
                        address: 'Client Address',
                        email: 'client@example.com',
                        phone: '+1 987 6543210',
                        fax: 'NA'
                    },
                    items: [{
                        description: 'Service Description',
                        qty: 10,
                        rate: 50
                    }],
                    discount: 5,
                    taxRate: 10,
                    depositReceived: 50,
                    paymentMethod: 'Cash',
                    terms: 'Payment is due within 15 days of invoice date.',
                    footerNotes: 'Thank you for your business!'
                },
                addItem() {
                    this.invoice.items.push({
                        description: '',
                        qty: 1,
                        rate: 0
                    });
                },
                removeItem(index) {
                    this.invoice.items.splice(index, 1);
                },
                handleLogoUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.invoice.logoUrl = URL.createObjectURL(file);
                    }
                },
                get subtotal() {
                    return this.invoice.items.reduce((total, item) => total + (item.qty * item.rate), 0);
                },
                get discountAmount() {
                    return (this.subtotal * (this.invoice.discount / 100));
                },
                get taxableAmount() {
                    return this.subtotal - this.discountAmount;
                },
                get taxAmount() {
                    return (this.taxableAmount * (this.invoice.taxRate / 100));
                },
                get totalAmount() {
                    const totalBeforeDeposit = this.taxableAmount + this.taxAmount;
                    return totalBeforeDeposit - this.invoice.depositReceived;
                },
                get formattedDate() {
                    if (!this.invoice.date) return '';
                    const options = {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        timeZone: 'UTC'
                    };
                    return new Date(this.invoice.date).toLocaleDateString('en-US', options);
                },
                get formattedDueDate() {
                    if (!this.invoice.dueDate) return '';
                    const options = {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric',
                        timeZone: 'UTC'
                    };
                    return new Date(this.invoice.dueDate).toLocaleDateString('en-US', options);
                },
                formatCurrency(amount) {
                    return new Intl.NumberFormat('en-PK', {
                        style: 'currency',
                        currency: 'PKR',
                        minimumFractionDigits: 0
                    }).format(amount).replace('PKR', '').trim();
                }
            }
        }
    </script>
</body>

</html>
