<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //cette méthode va récupérer tous les clients de la base de données et les afficher dans une vue
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //cette méthode va afficher un formulaire pour créer un nouveau client
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //recuperer les données du formulaire
        $name = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

            $client = new Client();
            $client->name = $request->name;
            $client->phone = $request->phone;
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $photoName = time() . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('photos'), $photoName);
                $client->photo = $photoName;  
            }
            $client->save();  
            
            return redirect()->route('clients.index')->with('success', 'Client created successfully.');
        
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
        //cette méthode va afficher un formulaire pour éditer un client existant
        $client = Client::find($id);
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Recupérer les données du formulaire
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $client = Client::find($id);
        $client->name = $request->name;
        $client->phone = $request->phone;
        if ($request->hasFile('photo')) {
            //Supprimer l'ancienne photo si elle existe
            if ($client->photo) {
                $oldPhotoPath = public_path('photos/' . $client->photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            //Enregistrer la nouvelle photo
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('photos'), $photoName);
            $client->photo = $photoName;
        }
        $client->save();

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');     
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //Delete the specified resource from storage.
        $client = Client::find($id);
        if ($client->photo) {
            $photoPath = public_path('photos/' . $client->photo);
                
    }
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    } 
     
}
