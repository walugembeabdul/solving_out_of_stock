<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PharmacyController extends Controller
{
    public function store(Request $request){
        $form =Validator::make($request ->all(),[
            'name'=>'required|string',
            'location'=>'required|string',
            'logo'=>'required|file'

        ]);
        if($form->fails()){
            return  response()->json([
                'message'=>'failed to register new pharmacy due to validation errors from backend',
                'errors'=>$form->errors()
            ],422);

        }
        $path=null;
        if($request->hasFile('logo')){
$path=$request->file('logo')->store('my_company_logos','public');
        }
        if (!in_array(Auth::user()->role, ['pharmacist', 'admin'])) {
        return response()->json([
            'message' => 'Unauthorized — only pharmacists or admins can create a pharmacy.'
        ], 403);
    }
    $id=Auth::id();

        $validated=$form->validated();
        $validated['status']=Pharmacy::IS_NOT_VERIFIED_PHARMACY;
        $validated['logo']=$path;
        $validated['user_id']=$id;

        $pharmacy=Pharmacy::create($validated);
        return response()->json(['pharmacy'=>$pharmacy],200);

    } public function index(Request $request){
        $query=$request->get('query');
        $pharmacies=Pharmacy::with('user')->when($query ,function($q1) use($query){
                $q1->where(function($q2) use($query){
                    $q2->where('name','like','%'. $query .'%' )
                    ->orwhere('location','like','%'. $query .'%');
                });
        })->latest()
        ->get();

$pharmacies->transform(function($pharmacy){
    $pharmacy->logo_url=$pharmacy->logo?asset('storage/'.$pharmacy->logo) :null;
    return $pharmacy;
});
return response()->json(['pharmacies'=>$pharmacies],200);
    }
    public function show($id){
        $user=Auth::user();
        if($user->role === 'admin'){
            $pharmacy=Pharmacy::with('user')->findOrFail($id);
        }
        elseif($user->role==='pharmacist'){
            $pharmacy=Pharmacy::with('user')->where('user_id',$user->id)->first();
            if(!$pharmacy){
 return response()->json(['message'=>'unauthorised action'],403);
        }
        }

        // $pharmacy->transform(function($image){
        //   $image->logo_url=  $image->logo?asset('storage/' .$image->logo) : '';
        //     return $image;
        // });
        return response()->json(['pharmacy'=>$pharmacy],200);
    }
    //displaying pharmacies belonging to logged in user
    public function getPharmacy(){
        $pharmacy=Pharmacy::with('user')->where('user_id',Auth::id())->get();
        if(!$pharmacy){
            return response()->json(['message'=>'no pharmacies created by this user'],404);
        }
         $pharmacy->transform(function($image){
          $image->logo_url=  $image->logo?asset('storage/' .$image->logo) : '';
            return $image;
        });
        return response()->json(['pharmacy'=>$pharmacy]);
    }
    public function update(Request $request, $id)
{
    $form = Validator::make($request->all(), [
        'name' => 'sometimes|string',
        'location' => 'sometimes|string',
        'logo' => 'sometimes|file',
        'status' => 'sometimes|in:verified,not_verified'
    ]);

    if ($form->fails()) {
        return response()->json([
            'message' => 'failed to update pharmacy due to validation errors',
            'errors' => $form->errors()
        ], 422);
    }

    $validated = $form->validated();

    if ($request->hasFile('logo')) {
        $validated['logo'] = $request->file('logo')->store('my_company_logos', 'public');
    }

    $user = Auth::user();

    // ✅ Admin can update any pharmacy
    if ($user->role === 'admin') {
        $pharmacy = Pharmacy::findOrFail($id);
    }
    // ✅ Pharmacist can only update their own pharmacy
    elseif ($user->role === 'pharmacist') {
        $pharmacy = Pharmacy::where('user_id', $user->id)->where('id', $id)->firstOrFail();
    } else {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    $pharmacy->update($validated);
$pharmacy->refresh();
    // ✅ Include full logo URL for the frontend
    $pharmacy->logo_url = $pharmacy->logo ? asset('storage/'.$pharmacy->logo) : '';

    return response()->json([
        'message' => 'Pharmacy updated successfully',
        'pharmacy' => $pharmacy->load('user')
    ], 200);
}


    public function destroy($id){
        $user=Auth::user();
        $pharmacy=null;
        if($user->role==='admin'){
            $pharmacy=Pharmacy::with('user')->findOrFail($id);
        }
        elseif($user->role === 'pharmacist'){
            $pharmacy=Pharmacy::with('user')->where('user_id',$user->id)->first();

        }
        if(!$pharmacy){
            return response()->json(['message'=>'not aunthenticated'],403);
        }

        $pharmacy->delete();
        return response()->json(['message'=>'pharmacy removed from list in backend'],200);
    }
}
