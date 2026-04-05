<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book') }} {{ $car->make }} {{ $car->model }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="md:grid md:grid-cols-3 md:gap-6">
                    <div class="md:col-span-1">
                        <div class="px-4 sm:px-0">
                            <h3 class="text-lg font-medium leading-6 text-gray-900">Rental Details</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                Select your rental dates. The price will be calculated automatically based on the duration.
                            </p>
                            <div class="mt-4">
                                <img src="{{ $car->image_path ? asset('storage/' . $car->image_path) : 'https://via.placeholder.com/400x250?text=No+Image' }}" alt="{{ $car->make }} {{ $car->model }}" class="w-full rounded-md shadow-sm">
                                <p class="mt-2 text-sm font-bold text-gray-700">{{ $car->year }} {{ $car->make }} {{ $car->model }}</p>
                                <p class="text-sm text-gray-500">${{ $car->daily_rate }} per day</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-5 md:mt-0 md:col-span-2">
                        <form action="{{ route('bookings.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="car_id" value="{{ $car->id }}">
                            
                            <div class="grid grid-cols-6 gap-6">
                                <div class="col-span-6 sm:col-span-3">
                                    <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="col-span-6 sm:col-span-3">
                                    <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="mt-8 bg-indigo-50 p-4 rounded-md">
                                <div class="flex justify-between items-center font-bold text-indigo-900">
                                    <span>Total Price Estimate:</span>
                                    <span id="total_price_display">$0.00</span>
                                </div>
                                <p class="text-xs text-indigo-700 mt-1">Based on <span id="days_display">0</span> day(s)</p>
                            </div>

                            <div class="mt-8 flex justify-end">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Confirm Booking
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const totalPriceDisplay = document.getElementById('total_price_display');
            const daysDisplay = document.getElementById('days_display');
            const dailyRate = {{ $car->daily_rate }};

            function calculatePrice() {
                const start = new Date(startDateInput.value);
                const end = new Date(endDateInput.value);
                
                if (start && end && end > start) {
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    const totalPrice = diffDays * dailyRate;
                    totalPriceDisplay.textContent = '$' + totalPrice.toFixed(2);
                    daysDisplay.textContent = diffDays;
                } else {
                    totalPriceDisplay.textContent = '$0.00';
                    daysDisplay.textContent = '0';
                }
            }

            startDateInput.addEventListener('change', calculatePrice);
            endDateInput.addEventListener('change', calculatePrice);
            
            calculatePrice();
        });
    </script>
</x-app-layout>
