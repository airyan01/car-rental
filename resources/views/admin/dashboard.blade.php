<x-app-layout>
    <div class="min-h-screen bg-[#F1F3F6] pb-20 font-sans">
        
        <!-- High-Visibility Header -->
        <div class="max-w-[1600px] mx-auto px-8 py-12">
            <div class="flex items-end justify-between border-b-2 border-gray-200/50 pb-10">
                <div>
                    <h1 class="text-5xl font-black text-gray-950 tracking-tighter uppercase italic">Admin <span class="text-indigo-600">Insights</span></h1>
                    <p class="text-base text-gray-600 mt-3 font-bold uppercase tracking-widest flex items-center">
                        <span class="w-2 h-2 rounded-full bg-indigo-600 mr-3 animate-pulse"></span>
                        Platform Command & Operational Data
                    </p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.cars') }}" class="px-8 py-4 bg-white border-2 border-gray-200 rounded-2xl text-sm font-black text-gray-800 hover:border-indigo-600 hover:text-indigo-600 transition-all shadow-sm uppercase tracking-widest">
                        Manage Fleet
                    </a>
                    <a href="{{ route('admin.cars.create') }}" class="px-8 py-4 bg-indigo-600 rounded-2xl text-sm font-black text-white hover:bg-gray-900 transition-all shadow-xl shadow-indigo-500/40 uppercase tracking-widest">
                        New Asset +
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-[1600px] mx-auto px-8">
            
            <!-- Metric Strip -->
            <div class="grid grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-[24px] border-2 border-gray-100 shadow-sm flex items-center justify-between group hover:border-indigo-500 transition-all">
                    <div>
                        <span class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Net Revenue</span>
                        <span class="text-3xl font-black text-gray-900 tracking-tighter">${{ number_format($stats['revenue'], 0) }}</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[24px] border-2 border-gray-100 shadow-sm flex items-center justify-between group hover:border-amber-500 transition-all">
                    <div>
                        <span class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Task Queue</span>
                        <span class="text-3xl font-black text-amber-600 tracking-tighter italic">{{ $stats['pending_bookings'] }}</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[24px] border-2 border-gray-100 shadow-sm flex items-center justify-between group hover:border-indigo-500 transition-all">
                    <div>
                        <span class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Asset Volume</span>
                        <span class="text-3xl font-black text-gray-900 tracking-tighter italic">{{ $stats['total_cars'] }}</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[24px] border-2 border-gray-100 shadow-sm flex items-center justify-between group hover:border-emerald-500 transition-all">
                    <div>
                        <span class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Utilization</span>
                        <span class="text-3xl font-black text-emerald-600 tracking-tighter italic">{{ $stats['utilization'] }}%</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- FORCED SIDE-BY-SIDE WORKSPACE -->
            <div class="flex flex-row gap-8 mb-8 items-stretch w-full min-h-[500px]">
                <!-- LEFT COLUMN: GROWTH DYNAMICS -->
                <div class="w-[66%] bg-white p-8 rounded-[32px] border-2 border-gray-100 shadow-sm flex flex-col">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-2xl font-black text-gray-950 uppercase tracking-tighter italic leading-none">Growth Dynamics</h3>
                            <p class="text-[10px] font-black text-gray-400 mt-2 uppercase tracking-[0.2em]">6-Month financial performance stream</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-black text-indigo-600 uppercase tracking-widest bg-indigo-50 px-3 py-1.5 rounded-lg border border-indigo-100 italic">Live Forecast</span>
                        </div>
                    </div>
                    <div class="flex-grow w-full">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- RIGHT COLUMN: FLEET COMPOSITION -->
                <div class="w-[34%] bg-[#141519] p-8 rounded-[32px] shadow-2xl relative overflow-hidden flex flex-col">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/20 to-transparent"></div>
                    <div class="relative z-10 flex flex-col h-full">
                        <h3 class="text-xl font-black text-white uppercase tracking-tighter italic mb-1">Fleet Composition</h3>
                        <p class="text-[9px] font-black text-indigo-400 uppercase tracking-[0.3em] mb-10">Current distribution units</p>
                        
                        <div class="flex-grow flex items-center justify-center relative min-h-[200px]">
                            <div class="absolute flex flex-col items-center">
                                <span class="text-4xl font-black text-white italic tracking-tighter leading-none">{{ $stats['available_cars'] }}</span>
                                <span class="text-[8px] font-black text-indigo-400 uppercase tracking-[0.3em] mt-2">Free Units</span>
                            </div>
                            <canvas id="statusChart"></canvas>
                        </div>

                        <div class="mt-8 grid grid-cols-2 gap-3">
                            @foreach($booking_status_counts as $status)
                                <div class="bg-white/5 border border-white/5 p-4 rounded-2xl">
                                    <span class="block text-[8px] font-black text-gray-500 uppercase tracking-widest mb-1">{{ $status->status }}</span>
                                    <span class="text-xl font-black text-white italic">{{ $status->total }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lower Tier -->
            <div class="flex flex-row gap-8 items-stretch w-full">
                <!-- Vehicle Performance (Left) -->
                <div class="w-[33%] bg-white p-10 rounded-[32px] border-2 border-gray-100 shadow-sm flex flex-col">
                    <h3 class="text-xl font-black text-gray-950 uppercase tracking-tighter italic mb-10">Asset Performance</h3>
                    <div class="space-y-8 flex-grow text-sm">
                        @foreach($popular_cars as $index => $car)
                            <div class="flex flex-col">
                                <div class="flex justify-between items-end mb-2">
                                    <div class="text-xs font-black text-gray-900 uppercase italic">#{{ $index + 1 }} {{ $car->make }}</div>
                                    <div class="text-[9px] font-black text-indigo-600 uppercase">{{ $car->bookings_count }} Rentals</div>
                                </div>
                                <div class="h-1.5 w-full bg-gray-50 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo-600 rounded-full" style="width: {{ ($car->bookings_count / max($popular_cars->max('bookings_count'), 1)) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Ops Feed (Right) -->
                <div class="w-[67%] bg-white rounded-[32px] border-2 border-gray-100 overflow-hidden flex flex-col shadow-sm">
                    <div class="px-10 py-8 border-b-2 border-gray-100 flex items-center justify-between bg-gray-50/30">
                        <h3 class="text-xl font-black text-gray-950 uppercase tracking-tighter italic">Ops Intelligence</h3>
                        <a href="{{ route('admin.bookings') }}" class="text-[10px] font-black text-indigo-600 uppercase border-b-2 border-indigo-600 transition-all">Full Stream Log</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <tbody class="divide-y-2 divide-gray-50">
                                @foreach($recent_bookings as $booking)
                                    <tr class="hover:bg-indigo-50/20 transition-colors group/row">
                                        <td class="px-10 py-5">
                                            <div class="flex flex-col">
                                                <span class="font-black text-gray-950 uppercase tracking-tight text-xs italic">{{ $booking->user->name }}</span>
                                                <span class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">{{ $booking->car->make }} {{ $booking->car->model }}</span>
                                            </div>
                                        </td>
                                        <td class="px-10 py-5">
                                            <span class="text-xs font-black text-gray-950 italic tracking-tighter">${{ number_format($booking->total_price, 0) }}</span>
                                        </td>
                                        <td class="px-10 py-5 text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest border-2
                                                {{ $booking->status === 'approved' ? 'border-emerald-200 text-emerald-700 bg-emerald-50' : '' }}
                                                {{ $booking->status === 'pending' ? 'border-amber-200 text-amber-700 bg-amber-50' : '' }}
                                                {{ $booking->status === 'rejected' ? 'border-rose-200 text-rose-700 bg-rose-50' : '' }}
                                            ">
                                                {{ $booking->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        Chart.defaults.font.family = 'figtree';
        Chart.defaults.font.weight = '900';
        Chart.defaults.color = '#1e293b';

        const revCtx = document.getElementById('revenueChart').getContext('2d');
        const revGradient = revCtx.createLinearGradient(0, 0, 0, 400);
        revGradient.addColorStop(0, 'rgba(79, 70, 229, 0.1)');
        revGradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthly_revenue->pluck('month')) !!},
                datasets: [{
                    data: {!! json_encode($monthly_revenue->pluck('total')) !!},
                    borderColor: '#4f46e5',
                    borderWidth: 6,
                    tension: 0.45,
                    fill: true,
                    backgroundColor: revGradient,
                    pointRadius: 6,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: '#e5e7eb', strokeWidth: 1, drawBorder: false },
                        ticks: { font: { size: 11, weight: '900' }, padding: 15, color: '#94a3b8' }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: '900' }, padding: 15, color: '#94a3b8' }
                    }
                }
            }
        });

        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($booking_status_counts->pluck('status')) !!},
                datasets: [{
                    data: {!! json_encode($booking_status_counts->pluck('total')) !!},
                    backgroundColor: ['#f59e0b', '#10b981', '#ef4444', '#6366f1'],
                    borderWidth: 6,
                    borderColor: '#141519',
                    cutout: '85%',
                    borderRadius: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                animation: { animateScale: true, animateRotate: true }
            }
        });
    </script>
    @endpush
</x-app-layout>
