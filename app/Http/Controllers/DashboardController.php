<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Tour;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $vehicleCount = Vehicle::count();
        $tourCount = Tour::count();
        $bookingCount = Booking::count();
        $latestBookings = Booking::with('vehicle')->latest()->take(5)->get();
        return view('admin.dashboard', compact('vehicleCount', 'tourCount', 'bookingCount', 'latestBookings'));
    }

    /* --- SITE SETTINGS --- */
    public function settings()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return redirect()->back()->with('success', 'Site settings updated!');
    }

    /* --- VEHICLE MANAGEMENT --- */
    public function vehicles()
    {
        $vehicles = Vehicle::all();
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function createVehicle()
    {
        return view('admin.vehicles.create');
    }

    public function storeVehicle(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'daily_rate' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads/vehicles'), $imageName);
            $data['image_path'] = 'uploads/vehicles/'.$imageName;
        }

        Vehicle::create($data);
        return redirect()->route('admin.vehicles')->with('success', 'Vehicle added successfully!');
    }

    public function editVehicle(Vehicle $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function updateVehicle(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'daily_rate' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($vehicle->image_path && file_exists(public_path($vehicle->image_path))) {
                @unlink(public_path($vehicle->image_path));
            }

            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads/vehicles'), $imageName);
            $data['image_path'] = 'uploads/vehicles/'.$imageName;
        }

        $vehicle->update($data);
        return redirect()->route('admin.vehicles')->with('success', 'Vehicle updated successfully!');
    }

    public function deleteVehicle(Vehicle $vehicle)
    {
        if ($vehicle->image_path && file_exists(public_path($vehicle->image_path))) {
            @unlink(public_path($vehicle->image_path));
        }
        $vehicle->delete();
        return redirect()->route('admin.vehicles')->with('success', 'Vehicle deleted successfully!');
    }

    /* --- TOUR MANAGEMENT --- */
    public function tours()
    {
        $tours = Tour::all();
        return view('admin.tours.index', compact('tours'));
    }

    public function createTour()
    {
        return view('admin.tours.create');
    }

    public function storeTour(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads/tours'), $imageName);
            $data['image_path'] = 'uploads/tours/'.$imageName;
        }

        Tour::create($data);
        return redirect()->route('admin.tours')->with('success', 'Tour added successfully!');
    }

    public function editTour(Tour $tour)
    {
        return view('admin.tours.edit', compact('tour'));
    }

    public function updateTour(Request $request, Tour $tour)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($tour->image_path && file_exists(public_path($tour->image_path))) {
                @unlink(public_path($tour->image_path));
            }

            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads/tours'), $imageName);
            $data['image_path'] = 'uploads/tours/'.$imageName;
        }

        $tour->update($data);
        return redirect()->route('admin.tours')->with('success', 'Tour updated successfully!');
    }

    public function deleteTour(Tour $tour)
    {
        if ($tour->image_path && file_exists(public_path($tour->image_path))) {
            @unlink(public_path($tour->image_path));
        }
        $tour->delete();
        return redirect()->route('admin.tours')->with('success', 'Tour deleted successfully!');
    }

    /* --- BOOKING MANAGEMENT --- */
    public function bookings()
    {
        $bookings = Booking::with('vehicle')->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $booking->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Booking status updated!');
    }

    public function deleteBooking(Booking $booking)
    {
        $booking->delete();
        return redirect()->back()->with('success', 'Booking deleted!');
    }

    /* --- CONTACT MESSAGES --- */
    public function messages()
    {
        $messages = ContactMessage::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }

    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        return redirect()->back()->with('success', 'Message deleted!');
    }
}
