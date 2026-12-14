<?php

namespace App\Http\Controllers;

use App\Models\DiscountGroup;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
{
    $groupremises = DiscountGroup::orderBy('name')->get();
    return view('groupremise', compact('groupremises'));
}

public function store(Request $request)
{
    // dd($request);
    $request->validate([
        'name' => 'required|string|max:255|unique:discount_groups,name',
        'rate'    => 'required_if:type,article|nullable|numeric|min:0|max:100',
        'rate_jobber' => 'nullable|numeric|min:0|max:100',
            'rate_professionnel' => 'nullable|numeric|min:0|max:100',
        'type' => 'required|in:article,client',
        'price_tier' => 'nullable|in:general,jobber,professionnel',
        'price_mode' => 'nullable|in:profile,fixed',
    ]);

    DiscountGroup::create([ 
        'name' => $request->name,
        'type' => $request->type,
        'price_tier' => null /* profil tarifaire supprimé : on suit toujours le type du client */,
        'price_mode' => $request->type === 'client' && $request->price_mode === 'fixed' ? 'fixed' : 'profile',
'discount_rate'    => (float) $request->rate,
'discount_rate_jobber'  => (float) $request->rate_jobber,
            'discount_rate_professionnel' => (float) $request->rate_professionnel,
]);

    return back()->with('success', 'Groupe Remise créée avec succès.');
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:discount_groups,name,' . $id,
        'rate' => 'required_if:type,article|nullable|numeric|min:0|max:100',
            'rate_jobber' => 'nullable|numeric|min:0|max:100',
            'rate_professionnel' => 'nullable|numeric|min:0|max:100',
        'type' => 'required|in:article,client',
        'price_tier' => 'nullable|in:general,jobber,professionnel',
        'price_mode' => 'nullable|in:profile,fixed',
    ]);

    $category = DiscountGroup::findOrFail($id);

    // Le type ne change plus dès que le groupe est utilisé (sinon articles/clients se retrouveraient avec un groupe du mauvais type)
    if ($request->type !== $category->type) {
        $nbItems = \Illuminate\Support\Facades\DB::table('items')->where('discount_group_id', $id)->count();
        $nbCust  = \Illuminate\Support\Facades\DB::table('customers')->where('discount_group_id', $id)->count();
        if ($nbItems + $nbCust > 0) {
            return back()->with('error', 'Le type de « ' . $category->name . ' » ne peut pas changer : ' . $nbItems . ' article(s) et ' . $nbCust . ' client(s) l\'utilisent.');
        }
    }

    $category->update([ 'name' => $request->name,
        'type' => $request->type,
        'price_tier' => null /* profil tarifaire supprimé : on suit toujours le type du client */,
        'price_mode' => $request->type === 'client' && $request->price_mode === 'fixed' ? 'fixed' : 'profile',
// groupe client : les 3 champs sont masqués -> on conserve les valeurs existantes (ancien taux fixe éventuel)
            'discount_rate'    => $request->has('rate') ? (float) $request->rate : (float) $category->discount_rate,
            'discount_rate_jobber'  => $request->has('rate_jobber') ? (float) $request->rate_jobber : (float) $category->discount_rate_jobber,
            'discount_rate_professionnel' => $request->has('rate_professionnel') ? (float) $request->rate_professionnel : (float) $category->discount_rate_professionnel,
 ]);

    return back()->with('success', 'Groupe Remise mise à jour.');
}

public function destroy($id)
{
    $category = DiscountGroup::findOrFail($id);
    $category->delete();

    return back()->with('success', 'Groupe Remise supprimée.');
}
}
