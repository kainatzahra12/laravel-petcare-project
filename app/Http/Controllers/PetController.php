<?php

namespace App\Http\Controllers;

use App\Models\Pets;
use Illuminate\Foundation\Console\StorageLinkCommand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function show(){
        $pets=Pets::where('owner_id',auth()->id())->get();
        return view('ownerdashboard.mypets',compact('pets'));
    }
    public function index(){
        return view('ownerdashboard.petprofile');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'pet_name' => 'required|string',
        'species' => 'required|string',
        'breed' => 'required|string',
        'age' => 'nullable|integer',
        'gender' => 'nullable|string',
        'medical_info' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('pets', 'public');
    }

    $data['owner_id'] = auth()->id();
    Pets::create($data);

    return redirect()->route('pets.index')->with('success', 'Pet profile added successfully!');
}
 // --- EDIT ---
    public function edit($id)
    {
        $pet = Pets::findOrFail($id);
        return view('ownerdashboard.mypets', compact('pet'));
    }

    // --- UPDATE ---
    public function update(Request $request, $id)
    {
        $pet = Pets::findOrFail($id);

        $data = $request->validate([
            'pet_name' => 'required|string',
            'species' => 'required|string',
            'breed' => 'required|string',
            'age' => 'nullable|integer',
            'gender' => 'nullable|string',
            'medical_info' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // if new photo uploaded
        if ($request->hasFile('photo')) {
            // delete old image
            if ($pet->photo && Storage::disk('public')->exists($pet->photo)) {
                Storage::disk('public')->delete($pet->photo);
            }
            // store new image
            $data['photo'] = $request->file('photo')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('pets.show')->with('success', 'Pet profile updated successfully!');
    }

    public function destroy($id)
{
    $pet = Pets::findOrFail($id);

    // Delete pet image if exists
    if ($pet->photo && \Storage::disk('public')->exists($pet->photo)) {
        \Storage::disk('public')->delete($pet->photo);
    }

    // Delete pet record
    $pet->delete();

    return redirect()->route('pets.index')->with('success', 'Pet deleted successfully!');
}

}
