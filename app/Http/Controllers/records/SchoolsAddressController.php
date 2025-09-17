<?php

namespace App\Http\Controllers\records;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolsAddress;

class SchoolsAddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //

        $fields = $request->validate([
            'address' => ['nullable', 'max:255'],
            'barangay_code' => ['required', 'digits_between:1,12'],
            'municipality_code' => ['required', 'digits_between:1,12'],
            'province_code' => ['required', 'digits_between:1,12'],
            'region_code' => ['required', 'digits_between:1,12'],
        ]);

            $schooladdress = SchoolsAddress::where('campus_id', $id)->firstOrFail();

        $schooladdress->address = $fields['address'];
        $schooladdress->barangay_code = $fields['barangay_code'];
        $schooladdress->municipality_code = $fields['municipality_code'];
        $schooladdress->province_code = $fields['province_code'];
        $schooladdress->region_code = $fields['region_code'];
        $schooladdress->save();


          return redirect()->back()->with('flash', [
            'status' => 'success',
            'message' => 'School Campus Address Updated Successfully'
        ]);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
