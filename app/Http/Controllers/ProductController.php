<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

use App\Models\Product;
use App\Models\category;

class productController extends Controller
{
    public function showProduct(){

        $product = Product::join('category', 'product.cat_id', '=', 'category.cat_id')
                                 ->paginate(10);
        

        
        // $product = DB::table('products')
        //             ->join('categorys', 'products.cat_id', '=', 'categorys.cat_id')
        //             ->paginate(10);

        
        return view('Product.Index',['products'=>$product]);
    }

    public function formAddProduct(){
        $category = DB::table('category')->get();
        return view('Product.Addproduct',['categorys'=>$category]);
        
    }
    public function edit($id){
        $productEdits = Product::find($id);
        return view('Product.EditProduct',['productEdits'=>$productEdits]);
    }

    public function saveProduct(Request $rq)
{
    $catid = $rq->input('category');
    $proname = $rq->input('name');
    $proqty = $rq->input('quantity');
    $proprice = $rq->input('price');

    $imageName = ""; // default empty

    if ($rq->hasFile('txtproimage')) {
        $image = $rq->file('txtproimage');
        $imageName = time() . '_' . $image->getClientOriginalName();

        // Move the uploaded file to public/product_image/
        $image->move(public_path('product_image'), $imageName);
    }

    // Insert product data into database, including image name
    DB::table('product')->insert([
        'name' => $proname,
        'qty' => $proqty,
        'price' => $proprice,
        'description' => "",
        'cat_id' => $catid,
        'image' => $imageName // stored image filename
    ]);

    return redirect('product');
}


    public function getProductByID($id){
            $category = DB::table('categorys')->get();
            $products = DB::table('product')->where('proid',$id)->first();

            return view('Product.editProduct',['categorys'=>$category,'product'=> $products]);
    }

    //updateProduct

    public function updateProduct(Request $rq, $id)
{
    $productUpdate = Product::find($id);

    // Update text fields
    $productUpdate->name = $rq->input('txtproname');
    $productUpdate->qty = $rq->input('txtproqty');
    $productUpdate->price = $rq->input('txtproprice');

    // Check if image is uploaded
    if ($rq->hasFile('txtproimage')) {
        $image = $rq->file('txtproimage');
        $imageName = time() . '_' . $image->getClientOriginalName();

        // Move the file to public/product_image/
        $image->move(public_path('product_image'), $imageName);

        // Update image field in the database
        $productUpdate->image = $imageName;
    }

    // Save all changes
    $productUpdate->save();

    return redirect()->route('index.product');
}


    public function ShowPage(){
        $products = Product::join('category', 'product.cat_id', '=', 'category.cat_id')
        ->select('product.*', 'category.cat_title')
        ->latest()
        ->get();
     

    return view('Dashboard.masterpage', compact('products'));
    }

    public function category()
    {
        $categorys = category::all(); 
        return view('Dashboard.category', compact('categorys'));
    }
    public function delete($id)
    {
        $deleteproduct = Product::find($id);
        $deleteproduct->delete(); 
        return redirect()->route('index.product');
    }

   
    public function showMen()
    {
        return view('Home.Men');  
    }
    public function showWomen()
    {
        return view('Home.Women');  
    }
    public function showShop()
    {
        return view('Home.Shop');  
    }
    public function showSale()
    {
        return view('Home.Sale');  
    }

public function search(Request $request)
{
    $query = $request->input('query');

    // Example: search by product name
    $products = Product::where('name', 'LIKE', "%{$query}%")->get();

    return view('products.index', compact('products'));
}


public function show($id)
{
    $product = Product::findOrFail($id);
    return view('products.show', compact('product'));
}

    
}