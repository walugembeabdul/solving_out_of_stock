<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Events\VerifyEmailEvent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function store(Request $request){
        $form =Validator::make($request ->all(),[
            'name'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|confirmed|min:4'

        ]);
        if($form->fails()){
            return  response()->json([
                'message'=>'failed to register new use due to validation errors from backend',
                'errors'=>$form->errors()
            ],404);
        }
        $validated=$form->validated();
        $validated['role']=User::IS_CUSTOMER;
        $validated['verified_at']=User::EMAIL_NOT_VERIFIED;
        $validated['verify_token']=User::getCode();
        $user=User::create($validated);
VerifyEmailEvent::dispatch($user);
        return response()->json(['user'=>$user],200);

    }
    public function verifyEmail($token){
        $user=User::where('verify_token',$token)->first();
        if(!$user){
            return response()->json(['message'=>'invalid verification code'],422);
        }
        $user->update([
            'verified_at'=>User::EMAIL_VERIFIED,
            'verify_token'=>''
        ]);
    }
    public function login(Request $request)
{
    $form = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|min:4'
    ]);

    if ($form->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $form->errors()
        ], 422);
    }

    $validated = $form->validated();

    $user = User::where('email', $validated['email'])->first();

    if (!$user || !Hash::check($validated['password'], $user->password)) {
        return response()->json(['message' => 'Invalid email or password'], 422);
    }

    if (intval($user->verified_at) !== User::EMAIL_VERIFIED) {
        VerifyEmailEvent::dispatch($user);
        return response()->json(['message' => 'Please verify your email first'], 403);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user
    ], 200);
}

   public function logOut(Request $request)
{
    $request->user()->tokens()->delete();

    return response()->json(['message' => 'Logged out successfully'], 200);
}
public function index(Request $request){
    $query=$request->get('query');
    $user=User::where('id','!=',Auth::id())
        ->when($query,function($q1) use($query){
            $q1->where( function($q2) use($query){
                $q2->where('name', 'like','%'.$query.'%')
              ->  orwhere('email','like', '%'.$query. '%')
              ->orwhere('role','like','%'.$query . '%');
            });
        })->orderBy('name','desc')
        ->get();
        return response()->json(['user'=>$user],200);
}
public function show($id){
    $user=User::find($id);
    if(!$user){
        return response()->json(['message'=>'no user info'],404);
    }
    return response()->json(['user'=>$user],200);

}
public function update(Request $request,$id){
    $form =Validator::make($request ->all(),[
            'name'=>'sometimes|string',
            'email'=>'sometimes|email|unique:users,email,' . $id,
            'role'=>'sometimes|in:pharmacist,admin,cashier,delivery,customer,inventory'

        ]);
        if($form->fails()){
            return  response()->json([
                'message'=>'failed to update user due to validation errors from backend',
                'errors'=>$form->errors()
            ],422);
        }
        $validated=$form->validated();
        if( Auth::user()->role !=='admin')
        {   return response()->json(['message'=>'unauthenticated,you are not an admin'],404);
             }//only admin can update user details
$user=User::findorfail($id);
            $user->update($validated);
            return response()->json(['user'=>$user],200);

}
public function destroy($id){
    //checking if authenticated user is an admin
    if(Auth::user()->role !== 'admin'){
        return response()->json(['message'=>'unauthenticated,you are not an admin'],404);
    }
    $user=User::findorfail($id);
    $user->delete();
    return response()->json(['message'=>'user removed from the listings'],200);
}
}
