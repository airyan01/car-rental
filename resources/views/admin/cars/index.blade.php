<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-3xl text-gray-900 leading-tight tracking-tighter uppercase italic">
                {{ __('Fleet Inventory') }}
            </h2>
            <a href="{{ route('admin.cars.create') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-black text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30">
                Add New Vehicle
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Summary -->
            <div class="bg-white p-6 rounded-[32px] shadow-sm border border-gray-100 mb-8 flex items-center justify-between">
                <div class="flex items-center space-x-8">
                    <div>
                        <span class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Total Fleet</span>
                        <span class="text-2xl font-black text-gray-900">{{ \App\Models\Car::count() }}</span>
                    </div>
                    <div class="h-10 w-px bg-gray-100"></div>
                    <div>
                        <span class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Available</span>
                        <span class="text-2xl font-black text-emerald-600">{{ \App\Models\Car::where('is_available', true)->count() }}</span>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-xs font-bold text-gray-500 italic">Showing all registered vehicles in the system.</span>
                </div>
            </div>

            <div class="bg-white rounded-[40px] shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-widest text-gray-400">Vehicle</th>
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-widest text-gray-400">License Plate</th>
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-widest text-gray-400">Daily Rate</th>
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-widest text-gray-400 text-center">Status</th>
                                <th class="px-8 py-6 text-xs font-black uppercase tracking-widest text-gray-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($cars as $car)
                                <tr class="hover:bg-gray-50/50 transition-colors group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center">
                                            <div class="w-16 h-12 rounded-xl overflow-hidden mr-4 shadow-sm border border-gray-100 group-hover:scale-110 transition-transform duration-500">
                                                <img src="{{ $car->image_path ? (Str::startsWith($car->image_path, 'http') ? $car->image_path : asset('storage/' . $car->image_path)) : 'https://via.placeholder.com/200?text=Car' }}" class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <div class="font-black text-gray-900 uppercase tracking-tight">{{ $car->make }} {{ $car->model }}</div>
                                                <div class="text-xs text-gray-400 font-bold tracking-widest">{{ $car->year }} Model</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="font-mono text-sm font-bold bg-gray-100 px-3 py-1 rounded-lg text-gray-700 border border-gray-200 uppercase">{{ $car->license_plate }}</span>
                                    </td>
                                    <td class="px-8 py-6 font-black text-gray-900">
                                        ${{ number_format($car->daily_rate, 2) }}
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.1em]
                                            {{ $car->is_available ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}
                                        ">
                                            {{ $car->is_available ? 'Available' : 'Currently Rented' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right space-x-4">
                                        <a href="{{ route('admin.cars.edit', $car) }}" class="text-xs font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800 transition-colors">Edit</a>
                                        <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Permanently remove this vehicle from the fleet?')" class="text-xs font-black uppercase tracking-widest text-rose-600 hover:text-rose-800 transition-colors">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-8 border-t border-gray-50">
                    {{ $cars->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
