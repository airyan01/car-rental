<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_cars' => Car::count(),
            'available_cars' => Car::where('is_available', true)->count(),
            'revenue' => Booking::whereIn('status', ['approved', 'completed'])->sum('total_price'),
            'utilization' => round((Car::where('is_available', false)->count() / max(Car::count(), 1)) * 100, 0),
            'system_health' => '99.9%'
        ];

        // Get recent bookings with better detail
        $recent_bookings = Booking::with(['user', 'car'])->latest()->take(8)->get();

        // Revenue Analytics (Last 6 Months)
        $monthly_revenue = Booking::whereIn('status', ['approved', 'completed'])
            ->select(
                DB::raw('SUM(total_price) as total'),
                DB::raw("DATE_FORMAT(created_at, '%b') as month")
            )
            ->groupBy('month')
            ->orderBy('created_at')
            ->get();

        $booking_status_counts = Booking::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $popular_cars = Car::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_bookings', 'monthly_revenue', 'booking_status_counts', 'popular_cars'));
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'car'])->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function approveBooking(Booking $booking)
    {
        $booking->update(['status' => 'approved']);
        $booking->car->update(['is_available' => false]);

        Payment::create([
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'amount' => $booking->total_price,
            'payment_method' => 'unspecified',
            'payment_status' => 'pending',
        ]);

        return back()->with('success', 'Booking approved.');
    }

    public function rejectBooking(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
        return back()->with('success', 'Booking rejected.');
    }

    public function cars()
    {
        $cars = Car::latest()->paginate(15);
        return view('admin.cars.index', compact('cars'));
    }

    public function createCar()
    {
        return view('admin.cars.create');
    }

    public function storeCar(StoreCarRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('cars', 'public');
            $data['image_path'] = $path;
        }

        Car::create($data);

        return redirect()->route('admin.cars')->with('success', 'Car added successfully.');
    }

    public function editCar(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    public function updateCar(Request $request, Car $car)
    {
        $data = $request->validate([
            'make' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1900'],
            'license_plate' => ['required', 'string', 'max:255', 'unique:cars,license_plate,' . $car->id],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'is_available' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($car->image_path && !str_starts_with($car->image_path, 'http')) {
                Storage::disk('public')->delete($car->image_path);
            }
            $data['image_path'] = $request->file('image')->store('cars', 'public');
        }

        $car->update($data);

        return redirect()->route('admin.cars')->with('success', 'Car updated successfully.');
    }

    public function destroyCar(Car $car)
    {
        if ($car->image_path && !str_starts_with($car->image_path, 'http')) {
            Storage::disk('public')->delete($car->image_path);
        }
        
        $car->delete();

        return back()->with('success', 'Car removed from fleet.');
    }
}
