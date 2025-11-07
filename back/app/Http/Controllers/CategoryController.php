<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index(Request $request){
        $query=$request->get('query');
        $categories=Category::with(['user','products.pharmacy'])->when($query,function($q1) use($query){
           $q1 ->where(function($q2) use($query){
            $q2->where('name','like', '%'.$query. '%')
            ->orwhere('description','like', '%'.$query. '%');
           });
        })->orderBy('id','desc')
        ->get();

        return response()->json(['categories'=>$categories],200);
    }
    public function store(Request $request){
        $form=Validator::make($request->all(),[
            'name'=>'required|string|unique:categories,name',
            'description'=>'required|string|min:4'
        ]);
        if($form->fails()){
            return response()->json(['errors'=>$form->errors(),

            'message'=>'failed to create a product category due to validation errors from the backend'],404);
        }
        $validated=$form->Validated();
        $user=Auth::user();
       if(!in_array($user->role,['pharmacist','admin'])){
        return response()->json(['message'=>'unauthorised access ,only for pharmacist and admins'],403);
       }
       $validated['user_id']=$user->id;
       $categories=Category::create($validated);
       return response()->json(['categories'=>$categories->load(['user','products.pharmacy'])],200);

    }
    public function show($id){
        $user=Auth::user();
        $category=null;
        if($user->role==='admin'){
            $category=Category::with(['user','products.pharmacy'])->findOrFail($id);
        }
           elseif($user->role==='pharmacist'){
            $category=Category::with(['user','products.pharmacy'])->where('user_id', $user->id)
                                ->where('id',$id)->first();
                                if(!$category){
                                    return response()->json(['message'=>'no details about the pharmacy'],403);
                                }
        }
        return response()->json(['category'=>$category->load(['user','products.pharmacy'])],200);

    }
    public function update(Request $request,$id){
        $form=Validator::make($request->all(),[
            'name'=>'sometimes|string|unique:categories,name,'.$id,
            'description'=>'sometimes|string|min:4'

        ]);
        if($form->fails()){
            return response()->json(['errors'=>$form->errors(),
            'message'=>'failed to update the category due to validation erros
            '],404);
        }
        $user=Auth::user();
        $category=null;
        if($user->role==='admin'){
            $category=Category::findorfail($id);
        }
        if($user->role==='pharmacist'){
            $category=Category::where('user_id',$user->id)->where('id',$id)->first();
            if(!$category){
                return response()->json(['message'=>'no category details'],403);
            }
        }
        $validated=$form->validated();
        $category->update($validated);
        return response()->json(['category'=>$category->load(['user','products.pharmacy'])],200);

    }
     public function destroy($id){
             $user=Auth::user();
        $category=null;
        if($user->role==='admin'){
            $category=Category::findorfail($id);
        }
        if($user->role==='pharmacist'){
            $category=Category::where('user_id',$user->id)->where('id',$id)->first();
            if(!$category){
                return response()->json(['message'=>'no category details'],403);
            }
        }
        $category->delete();
        return response()->json(['message'=>'category deleted'],200);
        }
}
