<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-3xl text-gray-900 leading-tight tracking-tighter uppercase italic">
            {{ __('My Driving Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- User Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-xl transition-all duration-500">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform duration-700 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-indigo-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div class="text-sm font-black uppercase tracking-widest text-gray-400 mb-1">Bookings</div>
                        <div class="text-4xl font-black text-gray-900 tracking-tighter">{{ $stats['total_bookings'] }}</div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-xl transition-all duration-500">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-transform duration-700 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-amber-500 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-amber-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="text-sm font-black uppercase tracking-widest text-gray-400 mb-1">Awaiting Approval</div>
                        <div class="text-4xl font-black text-amber-600 tracking-tighter">{{ $stats['pending_bookings'] }}</div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-xl transition-all duration-500">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform duration-700 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-emerald-500 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-emerald-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="text-sm font-black uppercase tracking-widest text-gray-400 mb-1">Active Rentals</div>
                        <div class="text-4xl font-black text-emerald-600 tracking-tighter">{{ $stats['approved_bookings'] }}</div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-xl transition-all duration-500">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full group-hover:scale-150 transition-transform duration-700 opacity-50"></div>
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-rose-600 rounded-2xl flex items-center justify-center text-white mb-4 shadow-lg shadow-rose-600/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="text-sm font-black uppercase tracking-widest text-gray-400 mb-1">Total Investment</div>
                        <div class="text-4xl font-black text-gray-900 tracking-tighter">${{ number_format($stats['total_spent'], 0) }}</div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-10 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="text-2xl font-black text-gray-900 tracking-tighter uppercase italic">Recent Journeys</h3>
                    <a href="{{ route('bookings.index') }}" class="text-xs font-black uppercase tracking-widest text-indigo-600 border-b-2 border-indigo-600 pb-1">View Full History</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-10 py-6 text-xs font-black uppercase tracking-widest text-gray-400">Vehicle</th>
                                <th class="px-10 py-6 text-xs font-black uppercase tracking-widest text-gray-400">Rental Period</th>
                                <th class="px-10 py-6 text-xs font-black uppercase tracking-widest text-gray-400">Total Price</th>
                                <th class="px-10 py-6 text-xs font-black uppercase tracking-widest text-gray-400 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recent_bookings as $booking)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-10 py-8">
                                        <div class="flex items-center">
                                            <div class="w-16 h-12 rounded-xl overflow-hidden mr-4 shadow-sm">
                                                <img src="{{ $booking->car->image_path ? (Str::startsWith($booking->car->image_path, 'http') ? $booking->car->image_path : asset('storage/' . $booking->car->image_path)) : 'https://via.placeholder.com/200?text=Car' }}" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <div class="font-black text-gray-900 uppercase tracking-tight">{{ $booking->car->make }}</div>
                                                <div class="text-xs text-gray-400 font-medium italic">{{ $booking->car->model }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-10 py-8">
                                        <div class="text-sm font-black text-gray-900">{{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">
                                            to {{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}
                                        </div>
                                    </td>
                                    <td class="px-10 py-8 text-lg font-black text-gray-900 tracking-tighter">
                                        ${{ number_format($booking->total_price, 0) }}
                                    </td>
                                    <td class="px-10 py-8 text-center">
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.1em]
                                            {{ $booking->status === 'approved' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : '' }}
                                            {{ $booking->status === 'pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}
                                            {{ $booking->status === 'rejected' ? 'bg-rose-100 text-rose-800 border border-rose-200' : '' }}
                                            {{ $booking->status === 'cancelled' ? 'bg-gray-100 text-gray-800 border border-gray-200' : '' }}
                                        ">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-10 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-200 mb-4">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            </div>
                                            <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No journeys logged yet.</p>
                                            <a href="{{ route('cars.index') }}" class="mt-4 text-indigo-600 font-black uppercase tracking-widest text-[10px] border-b border-indigo-600 pb-0.5">Start your adventure &rarr;</a>
                                        </div>
                                    </td>
                                @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
