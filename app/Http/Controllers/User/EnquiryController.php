<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string',
            'email'   => 'nullable|email',
            'mobile'  => 'required|string',
            'city'   => 'required|string',
            'address'   => 'nullable|string',
            'message' => 'required|string',
        ]);

        Enquiry::create($request->all());

        return response()->json(['success' => true, 'message' => 'Enquiry submitted successfully!']);
    }

    public function index()
    {
        $enquiries = Enquiry::latest()->get();
        return view('back.enquiries.index', compact('enquiries'));
    }

    public function destroy($id)
    {
        Enquiry::destroy($id);
        return back()->with('success', 'Enquiry deleted.');
    }
}
