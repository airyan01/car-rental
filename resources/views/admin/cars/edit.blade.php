<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-black text-3xl text-gray-900 leading-tight tracking-tighter uppercase italic">
                Edit <span class="text-indigo-600">Vehicle</span>
            </h2>
            <a href="{{ route('admin.cars') }}" class="text-xs font-black uppercase tracking-widest text-gray-400 hover:text-gray-900 transition-colors">&larr; Back to Inventory</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-[40px] shadow-2xl border border-gray-100 overflow-hidden">
                <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        <!-- Left: Current Image Preview -->
                        <div class="lg:col-span-4 bg-gray-50/50 p-10 border-r border-gray-50">
                            <div class="mb-8">
                                <span class="block text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] mb-4 text-center">Current Visual</span>
                                <div class="relative aspect-square rounded-[32px] overflow-hidden shadow-inner border border-gray-100 bg-white">
                                    <img src="{{ $car->image_path ? (Str::startsWith($car->image_path, 'http') ? $car->image_path : asset('storage/' . $car->image_path)) : 'https://via.placeholder.com/400?text=No+Image' }}" 
                                         class="w-full h-full object-cover">
                                </div>
                            </div>
                            
                            <div>
                                <label for="image" class="block text-center cursor-pointer bg-white border border-gray-200 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest text-gray-600 hover:border-indigo-500 hover:text-indigo-600 transition-all">
                                    Replace Image
                                    <input type="file" name="image" id="image" class="hidden">
                                </label>
                                <p class="text-center text-[8px] text-gray-400 mt-2 uppercase font-bold italic tracking-widest">PNG, JPG or WebP (Max 2MB)</p>
                            </div>
                        </div>

                        <!-- Right: Data Fields -->
                        <div class="lg:col-span-8 p-10 md:p-12">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                                <div>
                                    <label class="block text-[10px] font-black uppercase text-indigo-600 tracking-widest mb-2 ml-1">Brand Name</label>
                                    <input type="text" name="make" value="{{ old('make', $car->make) }}" required class="w-full rounded-2xl border-gray-100 bg-gray-50 text-sm font-bold focus:ring-2 focus:ring-indigo-500 py-4 px-6 transition-all">
                                    @error('make') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 uppercase italic">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-indigo-600 tracking-widest mb-2 ml-1">Model / Edition</label>
                                    <input type="text" name="model" value="{{ old('model', $car->model) }}" required class="w-full rounded-2xl border-gray-100 bg-gray-50 text-sm font-bold focus:ring-2 focus:ring-indigo-500 py-4 px-6 transition-all">
                                    @error('model') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 uppercase italic">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-indigo-600 tracking-widest mb-2 ml-1">Production Year</label>
                                    <input type="number" name="year" value="{{ old('year', $car->year) }}" required class="w-full rounded-2xl border-gray-100 bg-gray-50 text-sm font-bold focus:ring-2 focus:ring-indigo-500 py-4 px-6 transition-all">
                                    @error('year') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 uppercase italic">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-indigo-600 tracking-widest mb-2 ml-1">License Plate</label>
                                    <input type="text" name="license_plate" value="{{ old('license_plate', $car->license_plate) }}" required class="w-full rounded-2xl border-gray-100 bg-gray-50 text-sm font-mono font-bold focus:ring-2 focus:ring-indigo-500 py-4 px-6 transition-all uppercase">
                                    @error('license_plate') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 uppercase italic">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-indigo-600 tracking-widest mb-2 ml-1">Daily Rental Rate ($)</label>
                                    <input type="number" step="0.01" name="daily_rate" value="{{ old('daily_rate', $car->daily_rate) }}" required class="w-full rounded-2xl border-gray-100 bg-gray-50 text-sm font-black focus:ring-2 focus:ring-indigo-500 py-4 px-6 transition-all">
                                    @error('daily_rate') <p class="text-rose-500 text-[10px] font-bold mt-2 ml-1 uppercase italic">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase text-indigo-600 tracking-widest mb-2 ml-1">Fleet Status</label>
                                    <select name="is_available" class="w-full rounded-2xl border-gray-100 bg-gray-50 text-sm font-bold focus:ring-2 focus:ring-indigo-500 py-4 px-6 transition-all">
                                        <option value="1" {{ $car->is_available ? 'selected' : '' }}>Available for Rent</option>
                                        <option value="0" {{ !$car->is_available ? 'selected' : '' }}>Under Maintenance / Rented</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-10">
                                <label class="block text-[10px] font-black uppercase text-indigo-600 tracking-widest mb-2 ml-1">Vehicle Narrative / Features</label>
                                <textarea name="description" rows="4" class="w-full rounded-3xl border-gray-100 bg-gray-50 text-sm font-medium focus:ring-2 focus:ring-indigo-500 py-4 px-6 transition-all">{{ old('description', $car->description) }}</textarea>
                            </div>

                            <div class="flex items-center justify-end space-x-6">
                                <a href="{{ route('admin.cars') }}" class="text-xs font-black uppercase tracking-widest text-gray-400 hover:text-gray-600 transition-colors">Discard Changes</a>
                                <button type="submit" class="inline-flex items-center px-10 py-5 bg-indigo-600 border border-transparent rounded-[24px] font-black text-xs text-white uppercase tracking-widest hover:bg-gray-900 transition shadow-2xl shadow-indigo-500/20">
                                    Commit Updates
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
