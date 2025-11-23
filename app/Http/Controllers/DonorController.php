<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    // Show list of all donors with optional search
    public function index(Request $request)
    {
        $query = Donor::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('city', 'like', "%$search%")
                  ->orWhere('blood_group', 'like', "%$search%");
        }

        $donors = $query->orderBy('name')->paginate(5);

        return view('donors.index', compact('donors'));
    }

    // Show form to create a new donor
    public function create()
    {
        return view('donors.create');
    }

    // Store new donor in DB
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:donors,email',
            'phone' => 'required|string|max:20',
            'blood_group' => 'required|string|max:10',
            'city' => 'required|string|max:100',
        ]);

        Donor::create($validated);

        return redirect()->route('donors.index')->with('success', 'Donor added successfully.');
    }
}
