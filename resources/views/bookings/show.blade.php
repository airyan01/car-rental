<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="font-black text-3xl text-gray-900 leading-tight tracking-tighter uppercase italic">
                    Booking #{{ $booking->id }}
                </h2>
                <nav class="flex mt-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-2">
                        <li>
                            <a href="{{ route('bookings.index') }}" class="text-xs font-black text-indigo-600 hover:text-indigo-800 uppercase tracking-widest transition-colors">
                                &larr; Back to My Bookings
                            </a>
                        </li>
                    </ol>
                </nav>
            </div>
            
            <div class="flex items-center">
                <span class="inline-flex items-center px-6 py-2 rounded-full text-xs font-black uppercase tracking-[0.2em] shadow-sm border
                    {{ $booking->status === 'approved' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : '' }}
                    {{ $booking->status === 'pending' ? 'bg-amber-100 text-amber-800 border-amber-200' : '' }}
                    {{ $booking->status === 'rejected' ? 'bg-rose-100 text-rose-800 border-rose-200' : '' }}
                    {{ $booking->status === 'cancelled' ? 'bg-gray-100 text-gray-800 border-gray-200' : '' }}
                ">
                    {{ $booking->status }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[40px] overflow-hidden shadow-2xl border border-gray-100 grid grid-cols-1 lg:grid-cols-12">
                
                <!-- Left: Car Visual -->
                <div class="lg:col-span-5 bg-gray-50/50 p-8 flex flex-col">
                    <div class="relative flex-grow min-h-[300px] rounded-[32px] overflow-hidden shadow-inner bg-white mb-8">
                        <img src="{{ $booking->car->image_path ? (Str::startsWith($booking->car->image_path, 'http') ? $booking->car->image_path : asset('storage/' . $booking->car->image_path)) : 'https://via.placeholder.com/600x800?text=Car' }}" 
                             alt="{{ $booking->car->make }}" 
                             class="absolute inset-0 w-full h-full object-cover">
                    </div>
                    
                    <div class="bg-white p-6 rounded-[24px] shadow-sm border border-gray-100">
                        <h3 class="text-xl font-black text-gray-900 uppercase italic tracking-tighter mb-1">{{ $booking->car->make }} {{ $booking->car->model }}</h3>
                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">{{ $booking->car->year }} &middot; {{ $booking->car->license_plate }}</p>
                        <a href="{{ route('cars.show', $booking->car) }}" class="inline-flex items-center text-[10px] font-black text-indigo-600 hover:text-indigo-800 uppercase tracking-widest group">
                            View Original Listing 
                            <svg class="w-3 h-3 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- Right: Booking Details -->
                <div class="lg:col-span-7 p-8 md:p-12">
                    <div class="flex items-center justify-between mb-10 border-b border-gray-50 pb-8">
                        <div>
                            <span class="block text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] mb-1">Booked On</span>
                            <span class="text-sm font-black text-gray-900 uppercase tracking-tight">{{ $booking->created_at->format('M d, Y @ H:i') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="block text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] mb-1">Total Due</span>
                            <span class="text-3xl font-black text-indigo-600 tracking-tighter">${{ number_format($booking->total_price, 2) }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8 mb-12">
                        <div class="p-6 bg-indigo-50/50 rounded-[24px] border border-indigo-100">
                            <span class="block text-[10px] font-black uppercase text-indigo-400 tracking-[0.2em] mb-2">Pick Up</span>
                            <span class="block text-2xl font-black text-indigo-900 tracking-tighter leading-none">{{ \Carbon\Carbon::parse($booking->start_date)->format('M d') }}</span>
                            <span class="text-xs font-bold text-indigo-700 uppercase tracking-widest">{{ \Carbon\Carbon::parse($booking->start_date)->format('Y') }}</span>
                        </div>
                        <div class="p-6 bg-rose-50/50 rounded-[24px] border border-rose-100 text-right">
                            <span class="block text-[10px] font-black uppercase text-rose-400 tracking-[0.2em] mb-2">Drop Off</span>
                            <span class="block text-2xl font-black text-rose-900 tracking-tighter leading-none">{{ \Carbon\Carbon::parse($booking->end_date)->format('M d') }}</span>
                            <span class="text-xs font-bold text-rose-700 uppercase tracking-widest">{{ \Carbon\Carbon::parse($booking->end_date)->format('Y') }}</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 rounded-[24px] p-8 mb-12">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-gray-500">Duration</span>
                            <span class="text-sm font-black text-gray-900 uppercase tracking-widest">
                                {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) }} Days
                            </span>
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-gray-500">Rate / Day</span>
                            <span class="text-sm font-black text-gray-900 uppercase tracking-widest">${{ number_format($booking->car->daily_rate, 2) }}</span>
                        </div>
                        <div class="h-px bg-gray-200 my-6"></div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-black text-gray-900 uppercase tracking-widest italic">Net Total</span>
                            <span class="text-2xl font-black text-gray-900 tracking-tighter">${{ number_format($booking->total_price, 2) }}</span>
                        </div>
                    </div>

                    @if($booking->status === 'pending')
                        <div class="flex flex-col sm:flex-row gap-6 mt-4">
                            <button disabled class="flex-1 py-6 bg-gray-100 rounded-[24px] font-black uppercase tracking-[0.2em] text-xs text-gray-400 border border-gray-200">
                                Modification Locked
                            </button>
                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Abort this journey?')" class="w-full py-6 bg-rose-600 text-white rounded-[24px] font-black uppercase tracking-[0.2em] text-xs hover:bg-rose-700 transition-all shadow-2xl shadow-rose-500/40 transform hover:-translate-y-1 active:translate-y-0">
                                    Cancel Booking
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="text-center p-6 border-2 border-dashed border-gray-100 rounded-[24px]">
                            <p class="text-[10px] font-black uppercase text-gray-400 tracking-[0.2em]">This booking is {{ $booking->status }} and cannot be altered.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
