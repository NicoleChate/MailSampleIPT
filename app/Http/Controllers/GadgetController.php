<?php

namespace App\Http\Controllers;

use App\Models\Gadget;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewGadgetMail;

class GadgetController extends Controller
{
    // LIST ALL GADGETS
    public function index()
    {
        $gadgets = Gadget::all();
        return view('gadgets.index', compact('gadgets'));
    }

    // SHOW CREATE FORM
    public function create()
    {
        $customers = Customer::all();
        return view('gadgets.create', compact('customers'));
    }

    // STORE NEW GADGET
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'brand' => 'required',
            'price' => 'required|numeric',
            'available' => 'required|boolean',
            'customers' => 'nullable|array',
            'new_customer_name' => 'nullable|string',
            'new_customer_email' => 'nullable|email',
        ]);

        // Save gadget
        $gadget = Gadget::create($request->only('name','type','brand','price','available'));

        // Emails array
        $emails = $request->customers ?? [];

        // Add new customer if provided
        if ($request->new_customer_name && $request->new_customer_email) {
            $newCustomer = Customer::create([
                'name' => $request->new_customer_name,
                'email' => $request->new_customer_email,
            ]);
            $emails[] = $newCustomer->email;
        }

        // Send email
        if (!empty($emails)) {
            Mail::to($emails)->send(new NewGadgetMail($gadget));
        }

        return redirect()->route('gadgets.index')->with('success','Gadget Added and Users Notified');
    }

    // SHOW EDIT FORM
    public function edit(Gadget $gadget)
    {
        $customers = Customer::all();
        return view('gadgets.edit', compact('gadget', 'customers'));
    }

    // UPDATE GADGET
    public function update(Request $request, Gadget $gadget)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'brand' => 'required',
            'price' => 'required|numeric',
            'available' => 'required|boolean',
        ]);

        $gadget->update($request->only('name','type','brand','price','available'));

        return redirect()->route('gadgets.index')->with('success','Gadget Updated!');
    }

    // DELETE GADGET
    public function destroy(Gadget $gadget)
    {
        $gadget->delete();
        return redirect()->route('gadgets.index')->with('success','Gadget Deleted!');
    }
}
