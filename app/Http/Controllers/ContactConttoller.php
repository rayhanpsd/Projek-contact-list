<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Resources\ContactResource;
use App\Exports\ContactExport;
use MaatWebsite\Excel\Facades\Excel;
use App\Imports\ContactImport;

class ContactConttoller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $contacts = $request->user()->contacts()->paginate(10);

        return ContactResource::collection($contacts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
         "name" => "required|string|min:3|max:255",
         "email" => "required|email|unique:contacts,email",
         "phone" => "required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|unique:contacts,phone",
         "image" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
        ]);

        if($request->hasFile("image")) {
            $path = $request->file("image")->store("contacts","public");
            $validated["image"] = $path;
        }

        $contact = $request->user()->contacts()->create($validated);

        return new ContactResource($contact)
        ->additional(["message" => "Contact created successfully"])->response()
        ->setStatusCode(201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,string $id)
    {
        $contact = $request->user()->contacts()->findOrFail($id);

        return new ContactResource($contact);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $contact = $request->user()->contacts->findOrFail($id);

        $validated = $request->validate([
         "nama" => "required|string|min:3|max:255",
         "email" => "required|email|unique:contacts,email,".$id,
         "phone" => "required|regex:/^([0-9\s\-\+\(\)]*)$/|unique:contacts,phone".$id,
        ]);

        $contact->update($validated);

        return new ContactResource($contact)->additional(["messages" => "Contact create update succesfull"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,string $id)
    {

        $contact = $request->user()->contacts->findOrFail($id);
        return response()->noContent();
    }

    /*fitur export */
    public function exportExcel() {
        return Export::download(new ContactsExport,"daftat-kontak.xlsx");
    }


    /*fitur import */
    public function importExcel(Request $request) {
         $request->validate([
            "file" => "required|mimes:xls,csv,xlxs"
         ]);

         Excel:import(new ContactExport,$request->file("file"));

         return redirect()->back()->with([
           "success" => "Kontak berhasil di import"
         ]);
    }

    /*fitur soft delete*/

    public function restore($id) {
        $contact = Contact::witTrashed()->where("user_id",auth()->id())->findOrFail($id);

        $contact->restore();

        return redirect()->back()->with([
           "success" => "kontak berhasil dikembalikan"
        ]);
    }
}
