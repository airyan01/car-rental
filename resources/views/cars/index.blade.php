<x-app-layout>
    <!-- Hero Section - ONLY SHOW ON HOME -->
    @if(request()->routeIs('home'))
    <div class="relative bg-gray-900 h-[500px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover opacity-40" alt="Hero Background">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/60 to-transparent"></div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl">
                <h1 class="text-5xl md:text-7xl font-black text-white tracking-tighter leading-none mb-6">
                    DRIVE THE <span class="text-indigo-500">FUTURE</span> TODAY.
                </h1>
                <p class="text-xl text-gray-300 mb-10 leading-relaxed font-medium">
                    Premium car rentals for those who demand excellence. From electric pioneers to classic luxury performance.
                </p>
                <div class="flex space-x-4">
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-xl shadow-indigo-500/40">Admin Dashboard</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-xl shadow-indigo-500/40">Go to Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-xl shadow-indigo-500/40">Join Now</a>
                    @endauth
                    <a href="#fleet" class="px-8 py-4 bg-white/10 backdrop-blur-md text-white border border-white/20 rounded-xl font-bold text-lg hover:bg-white/20 transition">Browse Fleet</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Search/Filter Bar -->
    <div class="relative z-20 {{ request()->routeIs('home') ? '-mt-12' : 'mt-12' }} max-w-5xl mx-auto px-4">
        <div class="bg-white p-4 rounded-2xl shadow-2xl border border-gray-100">
            <form action="{{ route('cars.search') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                <div class="relative">
                    <label class="absolute -top-2 left-3 px-1 bg-white text-[10px] font-black uppercase text-indigo-600 tracking-widest">Brand</label>
                    <input type="text" name="make" value="{{ request('make') }}" placeholder="e.g. Tesla" class="w-full rounded-xl border-gray-100 bg-gray-50 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-4">
                </div>
                <div class="relative">
                    <label class="absolute -top-2 left-3 px-1 bg-white text-[10px] font-black uppercase text-indigo-600 tracking-widest">Model</label>
                    <input type="text" name="model" value="{{ request('model') }}" placeholder="e.g. Model S" class="w-full rounded-xl border-gray-100 bg-gray-50 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-4">
                </div>
                <div class="relative">
                    <label class="absolute -top-2 left-3 px-1 bg-white text-[10px] font-black uppercase text-indigo-600 tracking-widest">Min Price</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="$ Min" class="w-full rounded-xl border-gray-100 bg-gray-50 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-4">
                </div>
                <div class="relative">
                    <label class="absolute -top-2 left-3 px-1 bg-white text-[10px] font-black uppercase text-indigo-600 tracking-widest">Max Price</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="$ Max" class="w-full rounded-xl border-gray-100 bg-gray-50 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent py-4">
                </div>
                <button type="submit" class="bg-gray-900 text-white rounded-xl font-bold uppercase tracking-widest text-xs hover:bg-indigo-600 transition shadow-lg py-4">
                    Apply Filters
                </button>
            </form>
        </div>
    </div>

    <div id="fleet" class="py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 space-y-4 md:space-y-0">
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tighter">OUR ELITE FLEET</h2>
                    <p class="text-gray-500 font-medium mt-2">Meticulously maintained vehicles for your journey.</p>
                </div>
                <div class="flex items-center text-sm font-bold text-indigo-600">
                    <span class="mr-2">{{ $cars->total() }} Vehicles Available</span>
                    <div class="h-1 w-12 bg-indigo-600 rounded-full"></div>
                </div>
            </div>

            <!-- Car Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($cars as $car)
                    <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-transparent hover:border-gray-100 flex flex-col h-full">
                        <div class="relative h-64 overflow-hidden">
                            <img src="{{ $car->image_path ? (Str::startsWith($car->image_path, 'http') ? $car->image_path : asset('storage/' . $car->image_path)) : 'https://via.placeholder.com/800x600?text=Premium+Vehicle' }}" 
                                 alt="{{ $car->make }} {{ $car->model }}" 
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="absolute top-4 right-4">
                                <span class="bg-white/90 backdrop-blur-md text-gray-900 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest shadow-xl">
                                    {{ $car->year }}
                                </span>
                            </div>
                            @if($car->daily_rate > 200)
                                <div class="absolute top-4 left-4">
                                    <span class="bg-indigo-600 text-white px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest shadow-xl border border-indigo-400">
                                        Luxury
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="p-8 flex-grow flex flex-col">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-2xl font-black text-gray-900 tracking-tight group-hover:text-indigo-600 transition-colors">{{ $car->make }}</h3>
                                    <p class="text-lg text-gray-500 font-bold -mt-1">{{ $car->model }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="block text-3xl font-black text-indigo-600 tracking-tighter">${{ number_format($car->daily_rate, 0) }}</span>
                                    <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest">per day</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4 py-6 border-y border-gray-50 mb-6">
                                <div class="flex flex-col items-center">
                                    <svg class="w-5 h-5 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <span class="text-[10px] font-black text-gray-500 uppercase">5 Seats</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <svg class="w-5 h-5 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    <span class="text-[10px] font-black text-gray-500 uppercase">Auto</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <svg class="w-5 h-5 text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <span class="text-[10px] font-black text-gray-500 uppercase">Electric</span>
                                </div>
                            </div>

                            <div class="mt-auto">
                                <a href="{{ route('cars.show', $car) }}" class="flex items-center justify-center w-full py-4 bg-gray-50 text-gray-900 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-indigo-600 hover:text-white transition-all duration-300">
                                    View Details
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-20 rounded-3xl shadow-sm text-center border-2 border-dashed border-gray-100">
                        <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 tracking-tight">No Matching Vehicles</h3>
                        <p class="text-gray-500 mt-2">Try adjusting your filters to find your perfect ride.</p>
                        <a href="{{ route('cars.index') }}" class="inline-block mt-8 text-indigo-600 font-black uppercase tracking-widest text-xs border-b-2 border-indigo-600 pb-1">Reset All Filters</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-16">
                {{ $cars->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
