<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use Auth;
use App\User;
class ListingController extends Controller
{

    public function index()
    {
        return view('listing.index');
    }
    public function addProduct(Request $request){
        $file = $request->file('file');

 		$filename = hash('sha1',$file->getClientOriginalName().'-'.time()).'.'.$file->getClientOriginalExtension() ;
     	$filePath = 'public/listing/product_images/';
     	$file->storeAs($filePath , $filename );

        $createProduct = Listing::create([
            'user_id'                  => Auth::user()->id,
            'product_title'            => $request->title,
            'product_description'      => $request->discription,
            'product_price'            => $request->product_price,
            'product_type'             => $request->product_type,
            'product_image'            => $filePath .'/'.$filename
        ]);
        return redirect('user/listings');
    }
    public function viewListings(Request $request){
        $getProducts = Listing::where('user_id', Auth::user()->id)->get();
        return view('listing.viewproducts')->with('products', $getProducts);
    }
    public function viewRental(Request $request){
        $getProducts = Listing::where('product_type', 'rent')->get();
        return view('listing.viewrentals')->with('products', $getProducts);
    }
    public function buyProducts(Request $request){
        $getProducts = Listing::where('product_type', 'sell')->get();
        return view('listing.viewbuy')->with('products', $getProducts);
    }
    public function singleProduct($id){
        $getProducts = Listing::where('id', $id)->first();
        $user = $getProducts->user_id;
        $Users = User::where('id', $user)->first();
        return view('listing.singleproduct')->with('products', $getProducts)->with('user', $Users);
    }
    public function faqFun(Request $request){
        return view('webpages.faq');
    }
    public function contactFun(Request $request){
        return view('webpages.contact');
    }

    public function learnFun(Request $request){
        return view('webpages.learn');
    }
}
