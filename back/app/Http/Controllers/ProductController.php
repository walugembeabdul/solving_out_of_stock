<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Pharmacy;
use App\Models\Product;
use App\Models\ProductHistory;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function store(Request $request){

            $form =Validator::make($request->all(),[
                'name'=>'required|string',
                'price'=>'required|numeric',
                'quantity'=>'required|numeric',
                'image'=>'required|file',
                'category_id'=>'required',
                'pharmacy_id'=>'sometimes',
                'expiry_date'=>'required',
            ]);
            if ($form->fails()){
                return response()->json(['message'=>'failed to create product due to validation errors from backend',
                'errors'=>$form->errors()],422);
            }
            $path=null;
            if($request->hasFile('image')){
                $path=$request->file('image')->store('my_products','public');
            }
            $user=Auth::user();
                 $validated=$form->validated();
                 //ensuring the pharmacist only creates a product in his pharmacy oly
            if($user->role ==='pharmacist'){
               // $ownpharmacy=$user->pharmacies()->first();
               $ownpharmacy=Pharmacy::where('user_id',$user->id)->first();
               if( !$ownpharmacy){
                return response()->json(['message'=>'unauthorised acces '],403);
               }
               //automatically prefill the pharmacy id of the pharmacy that belongs to a logged in user
               $validated['pharmacy_id']=$ownpharmacy->id;
               ///logged in user
               $validated['user_id']=$user->id;

            }elseif($user->role ==='admin'){

               $validated['user_id']=$user->id;
            }else{
                 return response()->json(['message'=>'your not authorised'],403);
            }

              $validated['image']=$path;
            $validated['status']=Product::NOT_AVAILABLE;
            $validated['slug']=Product::getSlug($validated['name']);
            $products=Product::Create($validated);

            return response()->json(['products'=>$products],200);

    }
    public function index(Request $request){
        $query=$request->get('query');
        $user=Auth::user();
        if(!$user){
            return response()->json(['message'=>'please register to have acces'],403);
        }
        $product=null;
        if($user->role==='pharmacist'){
            $ownpharmacy=Pharmacy::where('user_id',$user->id)->first();
            $product=Product::with(['user','category','pharmacy'])
          //  ->where('user_id',$user->id)
            ->where('pharmacy_id',$ownpharmacy->id)
            ->when($query, function($q1) use($query){
                $q1->where(function($q2) use($query){
                    $q2->where('name','like','%'. $query .'%')
                    ->orwhere('slug' ,'like','%'. $query .'%')
                    ->orwhere('status','like','%'. $query .'%')
                    ->orwhere('expiry_date','like','%'. $query .'%')
                    ->orwhere('price','like','%'. $query .'%');
                });
            })->orderBy('id','desc')
            ->get();
        }elseif($user->role==='admin'){


        $product=Product::with(['user','category','pharmacy'])
            ->when($query, function($q1) use($query){
                $q1->where(function($q2) use($query){
                    $q2->where('name','like','%'. $query .'%')
                    ->orWhere('slug' ,'like','%'. $query .'%')
                    ->orWhere('status','like','%'. $query .'%')
                    ->orWhere('price','like','%'. $query .'%');
                });
            })->orderBy('id','desc')
            ->get();
        }else{
            $product=Product::with(['user','category','pharmacy'])->where('status','available')
            ->when($query, function($q1) use($query){
                $q1->where(function($q2) use($query){
                    $q2->where('name','like','%'. $query .'%')
                    ->orWhere('slug' ,'like','%'. $query .'%')
                    ->orWhere('status','like','%'. $query .'%')
                    ->orWhere('price','like','%'. $query .'%');
                });
            })->orderBy('id','desc')
            ->get();
        }
        $product->transform(function($pdt){
            $pdt->image_url=$pdt->image?asset('storage/'.$pdt->image) :'';
            return $pdt;
        });
        return response()->json(['product'=>$product]);

    }
    public function show($id){
        $user=Auth::user();
        $product=null;
           $relatedproduct=null;
        if(!$user){
            return response()->json(['message'=>'access denied please register or login your account'],403);
        }
        if($user->role==='pharmacist'){
            $ownpharmacy=Pharmacy::where('user_id',$user->id)->first();
            if(!$ownpharmacy){
                return response()->json(['message'=>'no pharmacy info'],403);
            }
            $product=Product::with(['user','category','pharmacy'])->where('pharmacy_id',$ownpharmacy->id)
                ->where('id',$id)->first();
                if(!$product){
                    return response()->json(['message'=>'no product info'],403);
                }
$relatedproduct=collect();
if($product->category_id){
 $relatedproduct=Product::with(['user','category','pharmacy'])->where('pharmacy_id',$ownpharmacy->id)
        ->where('category_id',$product->category_id)
        ->where('id','!=',$product->id)
        ->take(6)
        ->get();
}

        }
        else{
            $product=Product::with(['user','category','pharmacy'])->findOrFail($id);
            $relatedproduct=collect();
if($product->category_id){
 $relatedproduct=Product::with(['user','category','pharmacy'])
        ->where('category_id',$product->category_id)
        ->where('id','!=',$product->id)
        ->take(6)
        ->get();
}
        }

        return response()->json(['product'=>$product,'related_product'=>$relatedproduct],200);
    }
    public function update(Request $request,$id){
         $form =Validator::make($request->all(),[
                'name'=>'sometimes|string|unique:products,name,'.$id,
                'price'=>'sometimes|numeric',
                'quantity'=>'sometimes|numeric',
               // 'image'=>'sometimes|file',
                'category_id'=>'sometimes',
                'pharmacy_id'=>'sometimes',
                'status'=>'sometimes|in:available,out_of_stock'

            ]);
            if ($form->fails()){
                return response()->json(['message'=>'failed to update product due to validation errors from backend',
                'errors'=>$form->errors()],422);
            }
             $validated=$form->validated();
            $product=null;
            if($request->hasFile('image')){
                $validated['image']=$request->file('image')->store('my_products','public');
            }
            $user=Auth::user();
            if($user->role==='pharmacist'){
                $ownpharmacy=Pharmacy::where('user_id',$user->id)->first();

                $product=Product::where('pharmacy_id',$ownpharmacy->id)
                ->where('user_id',$user->id)
                ->where('id',$id)->first();
                if(!$product){
                    return response()->json(['message'=>'no product info'],403);
                }
                $validated['pharmacy_id']=$ownpharmacy->id;
            }elseif($user->role ==='admin'){
                $product=Product::findorfail($id);

            }

            else{
                   return response()->json(['message'=>'not authorised'],403);
            }
            $product->update($validated);
// ✅ Log the history
ProductHistory::create([
    'user_id' => $user->id,
    'product_id' => $product->id,
    'old_data' => json_encode($product->getOriginal()),
    'new_data' => json_encode($validated),
    'action' => 'update'
]);

            return response()->json(['product'=>$product],200);
    }
    public function destroy($id){
        $user =Auth::user();
        if($user->role==='pharmacist'){
            //fetch their pharmacy
            $ownpharmacy=Pharmacy::where('user_id',$user->id)->first();
            if(!$ownpharmacy){
                return response()->json(['message'=>'no pharmacy info'],403);
            }
            $product=Product::where('pharmacy_id',$ownpharmacy->id)->where('id',$id)->first();
            if(!$product){
                  return response()->json(['message'=>'no product info'],403);
            }
        }elseif($user->role==='admin'){
            $product=Product::findorfail($id);
        }
        else{
             return response()->json(['message'=>'no acces granted'],403);

        }
        $product->delete();
         return response()->json(['message'=>'product deleted'],200);
    }
    public function getProductHistoryOnUpdate($id){
$user=Auth::user();
if($user->role!== 'admin'){
    return response()->json(['message'=>'only for admins'],403);
}
$history=ProductHistory::with(['user','product.pharmacy'])->where('product_id',$id)->first();
if(!$history){
    return response()->json(['message'=>'no product history for updates'],403);
}
return response()->json(['producthistory'=>$history],200);
    }
}
