<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <nav class="flex mb-8" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="text-sm font-bold text-gray-400 hover:text-indigo-600 uppercase tracking-widest transition-colors">Fleet</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                            <span class="ml-1 text-sm font-bold text-gray-900 uppercase tracking-widest md:ml-2">{{ $car->make }} {{ $car->model }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <div class="bg-white rounded-[32px] overflow-hidden shadow-2xl border border-gray-100">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    <!-- Image Gallery Side -->
                    <div class="p-4 md:p-8 bg-gray-50/50">
                        <div class="relative group h-[400px] md:h-[600px] rounded-[24px] overflow-hidden shadow-inner">
                            <img src="{{ $car->image_path ? (Str::startsWith($car->image_path, 'http') ? $car->image_path : asset('storage/' . $car->image_path)) : 'https://via.placeholder.com/800x1000?text=Premium+Vehicle' }}" 
                                 alt="{{ $car->make }} {{ $car->model }}" 
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        
                        <div class="grid grid-cols-4 gap-4 mt-4">
                            @for($i=1; $i<=4; $i++)
                                <div class="h-24 rounded-2xl bg-white border border-gray-100 flex items-center justify-center cursor-pointer hover:border-indigo-500 transition shadow-sm overflow-hidden opacity-50 hover:opacity-100">
                                    <img src="{{ $car->image_path ? (Str::startsWith($car->image_path, 'http') ? $car->image_path : asset('storage/' . $car->image_path)) : 'https://via.placeholder.com/200x200?text=View+' . $i }}" class="w-full h-full object-cover">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Info Side -->
                    <div class="p-8 md:p-12 lg:p-16 flex flex-col">
                        <div class="mb-8">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest {{ $car->is_available ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                <span class="w-2 h-2 rounded-full mr-2 {{ $car->is_available ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                {{ $car->is_available ? 'Available Instantly' : 'Currently Rented' }}
                            </span>
                        </div>

                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h1 class="text-5xl font-black text-gray-900 tracking-tighter leading-none mb-2 italic uppercase">{{ $car->make }}</h1>
                                <p class="text-3xl font-bold text-indigo-600 tracking-tight">{{ $car->model }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-5xl font-black text-gray-900 tracking-tighter leading-none block">${{ number_format($car->daily_rate, 0) }}</span>
                                <span class="text-xs font-black uppercase text-gray-400 tracking-widest">per day</span>
                            </div>
                        </div>

                        <p class="text-gray-500 text-lg leading-relaxed mb-10 font-medium">
                            {{ $car->description ?: 'This meticulously maintained ' . $car->make . ' ' . $car->model . ' represents the pinnacle of its class, offering both prestige and performance for your next journey.' }}
                        </p>

                        <!-- Features Grid -->
                        <div class="grid grid-cols-2 gap-y-6 gap-x-12 mb-12 py-8 border-y border-gray-50">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 mr-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-black uppercase text-gray-400 tracking-widest mb-0.5">Year</span>
                                    <span class="font-black text-gray-900">{{ $car->year }}</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 mr-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-black uppercase text-gray-400 tracking-widest mb-0.5">Protection</span>
                                    <span class="font-black text-gray-900">Full Insurance</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 mr-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-black uppercase text-gray-400 tracking-widest mb-0.5">Engine</span>
                                    <span class="font-black text-gray-900">Automatic</span>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 mr-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-black uppercase text-gray-400 tracking-widest mb-0.5">Mileage</span>
                                    <span class="font-black text-gray-900">Unlimited</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto pt-8">
                            @if($car->is_available)
                                <a href="{{ route('bookings.create', $car) }}" class="flex items-center justify-center w-full py-6 bg-indigo-600 text-white rounded-[20px] font-black uppercase tracking-[0.2em] text-sm hover:bg-gray-900 transition-all duration-500 shadow-2xl shadow-indigo-500/40 hover:shadow-none translate-y-0 hover:-translate-y-1">
                                    Book This Vehicle
                                    <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                            @else
                                <button disabled class="flex items-center justify-center w-full py-6 bg-gray-100 text-gray-400 rounded-[20px] font-black uppercase tracking-[0.2em] text-sm cursor-not-allowed border border-gray-200">
                                    Currently Unavailable
                                </button>
                            @endif
                            <p class="text-center text-[10px] font-black uppercase text-gray-400 mt-6 tracking-widest">Instant confirmation &middot; No hidden fees &middot; 24/7 Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
