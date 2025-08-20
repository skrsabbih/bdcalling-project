<?php
namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegistrationController extends Controller
{
    public function showForm()
    {
        return view('registration');
    }

  public function submitForm(Request $request)
    {
        // validation
        $validator = Validator::make($request->all(), [
            'full_name'         => 'required|string|max:255',
            'phone'             => 'required|string|max:20',
            'email'             => 'required|email|max:255',
            'permanent_address' => 'required|string',
            'present_address'   => 'required|string',
            'nid'               => 'required|string|max:20',
            'registration_type' => 'required|string',
            'photo'             => 'required|image|max:2048', 
            'nid_front'         => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
            'nid_back'          => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // file upload
        $photo    = $request->file('photo')->store('uploads/photo', 'public');
        $nidFront = $request->file('nid_front')->store('uploads/nid', 'public');
        $nidBack  = $request->file('nid_back')->store('uploads/nid', 'public');

        // store data to database
        $registration = Registration::create([
            'full_name'         => $request->full_name,
            'phone'             => $request->phone,
            'email'             => $request->email,
            'permanent_address' => $request->permanent_address,
            'present_address'   => $request->present_address,
            'nid'               => $request->nid,
            'registration_type' => $request->registration_type,
            'photo'             => $photo,
            'nid_front'         => $nidFront,
            'nid_back'          => $nidBack,
        ]);

        return redirect()->back()->with('success', 'Registration successful');
    }
}
