<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeGraphers - Invoice Templates</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }
    </style>
</head>

<body>

    <div class="container mx-auto p-8 ">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-800 mb-2">Choose Your Invoice Template</h1>
            <p class="text-gray-600">Select a template to start creating your invoice.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 ">

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice1.png') }}" alt="Modern Indigo Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Indigo</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_1']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice2.png') }}" alt="Professional Teal Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Professional Teal</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_2']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice3.png') }}" alt="Classic Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Classic Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_3']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice4.png') }}" alt="Elegant Embrace Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Elegant Embrace</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_4']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice5.png') }}" alt="Minimalist Black Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Minimalist Black</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_5']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice6.png') }}" alt="Professional Blue & Orange Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Professional Blue & Orange</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_6']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice7.png') }}" alt="Job Invoice Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Job Invoice</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_7']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice8.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_8']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice9.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_9']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice10.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_10']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice11.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_11']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice12.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_12']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice13.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_13']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

            <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice14.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_14']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>

             <div class="bg-gray-300 rounded-lg shadow-lg overflow-hidden flex flex-col">
                <div class="p-4 border-b h-64 flex items-center justify-center">
                    <img src="{{ asset('assets/images/invoice15.png') }}" alt="Modern Blue Template"
                        class="max-w-full max-h-full object-contain">
                </div>
                <div class="p-4 text-center mt-auto">
                    <h3 class="font-bold text-lg mb-4">Modern Blue</h3>
                    <a href="{{ route('invoice.create', ['template' => 'template_15']) }}"
                        class="inline-block w-full bg-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-teal-700 transition-colors">
                        Use This Template
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
