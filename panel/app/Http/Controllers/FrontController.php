<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator, Redirect, Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use DB;

class FrontController extends Controller
{
   
    public function frontend_home_page(Request $request)
    {
     $categories=DB::table('categories')->get();
     $FEATURED_PRODUCTS=Db::table('products')->where('product_type', 'FEATURED_PRODUCTS')->where('first_or_repurchase', 'repurchase')->get();
     $repurchase=Db::table('products')->where('first_or_repurchase', 'repurchase')->where('first_or_repurchase', 'repurchase')->get();
     $NEWEST_PRODUCTS=Db::table('products')->where('product_type', 'NEWEST_PRODUCTS')->get();
     return view('front.login',  compact('categories', 'FEATURED_PRODUCTS' , 'NEWEST_PRODUCTS', 'repurchase'));
     
    }
    public function coming_soon(){
          return view('coming_soon');
    }
    
    public function product_details()
    {
       return view('front.product_details');
    }
    
    public function view_alls($category_id)
    {
        $products=DB::table('products')->where('first_or_repurchase','repurchase')->where('category_id',$category_id)->get();
       return view('front.view_all',compact('products'));
    }
    
   public function add_new_addresss(Request $request)
   {
    
        
     return view('front.add-new-address');
    }
    
    public function changeAddress_status(Request $request){
    
 
        
        $data1=array(
              'status'=>1
            );
        $data=array(
              'status'=>0
            ); 
            
        $update_status=DB::table('delivery_addresss')->update($data);
        if($update_status>0){
             $update_status=DB::table('delivery_addresss')->where('id', $request->id)->update($data1);
             return redirect()->route('frontend_checkout_page');
        }else{
            
        }
        
        
    }
    
    

    public function frontend_cart_page(Request $request){
       
     return view('front.cart');
    }
    
    public function frontend_login_page(Request $request){
   
     return view('front.login');
    }
    public function front_forgetpassword(){
   
     return view('front.front_forget_password');
    }
     public function frontend_register_page(){
     
     return view('front.register');
    }
     public function frontend_register_pages($id,$palcement){
    //   dd($userid);

    $usertbl=DB::table('user')->where('id',$id)->first();
    if(!empty($usertbl)){
        $userid=$usertbl->userid;
        $first_name=$usertbl->first_name;
        $last_name=$usertbl->last_name;
        
    //  dd($userid);
        //  return view('registration_form',compact());
         $business_settings = DB::table('business_setup')->get();
         if($usertbl->role != 'user'){
             $userid = null;
         }
         $user_tbl_id_userid = $userid;
        return view('registration_form', compact('business_settings', 'user_tbl_id_userid', 'userid','palcement','first_name','last_name'));
    }else{
        return redirect()->route('user-dashboard');
    }
    
    }
    
    public function frontend_checkout_page(Request $request){
      $cartdta=Session::get('cart');
      if(!empty(Auth::user()->id) and empty($cartdta)){
          return redirect()->route('frontend_home_page');
      }else{
           return view('front.checkout');
      }
      
    }
    
    public function add_to_cart(Request $request)
    {
        if((Auth::user()) && !(Auth::user()=='null'))
        {
           $data = [
                    'user_id' => Auth::user()->id,
                    'product_id' => $request->product_id,
                    'cart_type' => 'repurchase',
                    'quantity' => 1,
                    ];
             $cart_items_check=DB::table('cart_items')->where('user_id',Auth::user()->id)->where('product_id',$request->product_id)->exists();
             if(!($cart_items_check)){
                 DB::table('cart_items')->insert($data);
             }
                    $cart_items=DB::table('cart_items')->where('user_id',Auth::user()->id)->count();
                    
                     $data['tqty']=$cart_items;
            return response()->json($data);
                    
        }else{
            return redirect()->route('frontend_login_page');
        }
      
    }
    
    
      public function delete_cart_item(Request $request)
    {
        $id = $request->id;
        $cart = Session::get('cart');
        $subtotal = 0;
        $total_bv = 0;

        if (!empty(Auth::user()->id)) {
            $res = DB::table('cart_items')
                ->where('product_id', $id)
                ->where('user_id', Auth::user()->id)
                ->delete();
        }
        if (!empty($res)) {
            unset($cart[$id]);
            Session::put('cart', $cart);
            $cartdata = Session::get('cart');

            if (!empty($cartdata)) {
                //   print_r($cartdata);die('test');
                foreach ($cartdata as $row) {
                    $dp = $row['dp'] * $row['quantity'];
                    $subtotal += $dp;
                    $total_bv += $row['business_value'] * $row['quantity'];
                }

                $data['dp'] = $dp;

                $data['subtotal'] = $subtotal;
                $data['total_bv'] = $total_bv;
                $data['status'] = 1;
                return response()->json($data);
            } else {
                $data['status'] = 0;
                return response()->json($data);
            }
        } else {
            unset($cart[$id]);
            Session::put('cart', $cart);
            $cartdata = Session::get('cart');

            if (!empty($cartdata)) {
                //   print_r($cartdata);die('test');
                foreach ($cartdata as $row) {
                    $dp = $row['dp'] * $row['quantity'];
                    $subtotal += $dp;
                    $total_bv += $row['business_value'] * $row['quantity'];
                }

                $data['dp'] = $dp;
                $data['subtotal'] = $subtotal;
                $data['total_bv'] = $total_bv;
                $data['status'] = 1;
                return response()->json($data);
            } else {
                $data['status'] = 0;
                return response()->json($data);
            }
        }
    }
    
    
  public function increase_qty(Request $request)
    {
        $id = $request->id;
        
        $subtotal = 0;
        $total_bv = 0;
       $stqty=0;
        $total_mrp = 0;
        $total_earn_base=0;
        $total_dp = 0;
        $qty = 0;
        $total = 0;
        $shipping_charge=0;  
        $Totalshipping_charge = 0;
        $dp = 0;
        $gst=0;
        $totaltaxableamount=0; 
        $payable_amount=0;
        $total_orders_business=0;
        
        $cart = Session::get('cart');
        $qtyData = DB::table('product_stocks')
            ->where('pid', $id)
            ->get();

        if ($cart[$id]['quantity'] < $qtyData[0]->stock) {
            $cart[$id]['quantity']++;
            if (!empty(Auth::user()->id)) {
                $udata = [
                    'quantity' => $cart[$id]['quantity'],
                ];
                DB::table('cart_items')
                    ->where('product_id', $id)
                    ->where('user_id', Auth::user()->id)
                    ->update($udata);
            }
        }

        
        Session::put('cart', $cart);
        
        $cartdata = Session::get('cart');
       
        foreach ($cartdata as $row) {
            $dp = $row['dp'] * $row['quantity'];
            $subtotal += $dp;
            $total_bv += $row['business_value'] * $row['quantity'];
            $stqty += $row['quantity'];
        }

       
        $data['status']=1;
        // $data['total'] = $cart[$id]['dp'] * $cart[$id]['quantity'];
        $data['tqty'] = $cart[$id]['quantity'];
        // $data['subtotal'] = $subtotal;
        // $data['stqty'] = $stqty;
        // $data['total_bv'] = $total_bv;
        return response()->json($data);
    }

 
   public function generate_order_numbers($start, $count, $digits,$prefix_name){
        $result = array();
        for ($n = $start; $n < $start + $count; $n++) {
            $result[] = str_pad($n, $digits, "0", STR_PAD_LEFT);
        }
        $user=Auth::user();
         $user_id=Auth::user()->id;
         $userid=$user->userid;
         $checks_status = DB::table('user_package')->where('user_id',$user_id)->where('status',"=",'approved')->count();
          if($checks_status==0){
              return $prefix_name.'-'.'repurchase'.'-'.$result['0'];
          }else{
               return $prefix_name.'-'.'repurchase'.'-'.$result['0'];
          }
    }
   public function repurchase_orderss(Request $request)
    {
        
        
        $total_mrp = 0;
        $total_bv = 0;
        $total_earn_base=0;
        $total_dp = 0;
        $qty = 0;
        $total = 0;
        $Totalshipping_charge = 0;
        $dp = 0;
        
        
        
        
        $uid=Auth::user()->id;
        $user=DB::table('user')->where('id', $uid)->get();
        
        $billing_addresss = [
        [
            'user_id' => Auth::user()->id,
            'name' => $user['0']->first_name,
            'contact' =>  $user['0']->contact,
            'address' =>  $user['0']->address,
            'city' => $user['0']->city,
            'state' =>  $user['0']->state,
            'zipcode' => $user['0']->zip,
        ],
        ];
        
        $billing_address = json_encode($billing_addresss);
        
        
        $request->validate([
            'payment_method' => 'required',
        ]);
        
        $payment_method=$request->payment_method;
         
        $business_setup = DB::table('business_setup')->where('id', 1)->get();
        $prefixname = $business_setup['0']->id_prefix;
        
        $cdata = Session::get('cart');
        $jsondata = [];
        
        foreach($cdata as $row) {
            $productdata = DB::table('products')->where('id', $row['id'])->get();
            array_push($jsondata, $row);
        }
        $jencodedata = json_encode($jsondata);
        
       
         
        if($payment_method == 'wallet') {
            
            foreach ($cdata as $row) {
                
                $total_bv += $row['business_value']* $row['quantity'];
                $total_mrp += $row['mrp'];
                $dp = $row['dp'] * $row['quantity'];
                $total_dp += $dp;
                $total+=$dp;
                $qty += $row['quantity'];
                $product = DB::table('products')->where('id', $row['id'])->get();
                $Totalshipping_charge += $product['0']->shipping_charge;
              
            }    
            
            
            if(empty($user['0']->saving_wallet)) {
                $request->session()->flash('error', 'You have no wallet amount.');
                return redirect()->route('frontend_checkout_page');
            }elseif ($total_dp > $user['0']->saving_wallet) {
                $request->session()->flash('error', 'Insuficiant Wallet Amount');
                return redirect()->route('frontend_checkout_page');
            } else {
                
                 $result = DB::table('r_orders')->get();
                // FOR START GENERATE ORDER ID
                if (!empty($result[0])) {
                    $res = DB::table('r_orders')->orderBy('id', 'desc')->limit(1)->get();
                    $order_id = $res[0]->order_id;
                    $order_ids = substr($order_id, strrpos($order_id, '-') + 1);
                    $order_numbers = $this->generate_order_numbers($order_ids + 1, 1, 6, $prefixname);
                    $orderid = $order_numbers;
                } else {
                   $orderid=$prefixname.'-'.'repurchase'.'-000001';
                }
                
                $ship_address=DB::table('delivery_addresss')->where('user_id', Auth::user()->id)->where('status', 1)->get();
                $shipping_address = [
                    [
                        'user_id' => Auth::user()->id,
                        'name' => $ship_address['0']->name,
                        'mobile' => $ship_address['0']->mobile,
                        'address' =>$ship_address['0']->address,
                        'city' => $ship_address['0']->city,
                        'state' => $ship_address['0']->state,
                        'pin_code' => $ship_address['0']->zip,
                        'landmark' => $ship_address['0']->landmark,
                        'alternet_number' => $ship_address['0']->alternet_number,
                    ],
                ];
 
                
              
             $shipping_address = json_encode($shipping_address);


             if (!empty($jsondata)) {
                    //  echo $orderid."<br>";
                    //  echo "<br>";
                    //  print_r($jsondata)    ;die;
                         $data = [
                                   'sell_from' => Auth::user()->id,
                                   'user_id' => Auth::user()->id,
                                   'order_id' => $orderid,
                                   'shipping_address' => $shipping_address,
                                   'billing_address'=>$billing_address,
                                   'products' => $jencodedata,
                                   'total' => $total_dp,
                                   'total_bv' => $total_bv,
                                   'payment_methods' => $payment_method,
                                   'order_status' => '1',
                                   'Totalshipping_charge' => $Totalshipping_charge ,
                                   'payment_status' => 'success',
                                   'created_at' => date('Y-m-d H:i:s'),
                                   'created_date' => date('Y-m-d'),
                                   'total_qty' => $qty,
                                  
                               ];

                            DB::table('r_orders')->insert($data);
                            $lastInsertId = DB::getPdo()->lastInsertId();
                         
                            if (!empty($lastInsertId)) 
                            {
                                $products2 = $jsondata;

                                if (count($products2) > 0) 
                                {
                                    foreach ($products2 as $item_product) 
                                    {
                                          $product_idd = $item_product['id'];
                                          $quantityy = $item_product['quantity'];
                                          $product_stocks = DB::table('product_stocks')
                                            ->where('pid', $product_idd)
                                            ->get();
                                        $updatestockdata = [
                                            'stock' => $product_stocks['0']->stock - $quantityy,
                                        ];

                                        DB::table('product_stocks')->where('pid', $product_idd)->update($updatestockdata);

                                        $deductamount = $user['0']->saving_wallet - $total_dp;
                                        $updatewalletdata = [
                                            'saving_wallet' => $deductamount,
                                        ];

                                        $updateresponse = DB::table('user')->where('id', Auth::user()->id)->update($updatewalletdata);
                                        if ($updateresponse > 0) {
                                            $cartdata = Session::get('cart');
                                            $total_vp=0;
                                            foreach ($cartdata as $row) {
                                                $total_vp+=$row['business_value'];
                                                DB::table('cart_items')
                                                    ->where('product_id', $row['id'])
                                                    ->where('user_id', Auth::user()->id)
                                                    ->delete();
                                                    
                                            }
                                           Session::forget('cart');
                                        }
                                          
                                    }
                                  
                                  return redirect()->route('success');
                                }
                                
                                
                            } else {
                                $request->session()->flash('error', 'Something went wrong please check error.');
                                return redirect()->route('check_out_page');
                            }
                        } else {
                            $request->session()->flash('error', 'Something went wrong related to cart.');
                            return redirect()->route('check_out_page');
                        } 
       
            } 
         }
         if($payment_method == 'online') {
              echo "online"; 
         }
        die; 
    }
    
    
    public function success(){
        return view('front.success');
    }
    public function contact_us(){
        return view('front.contact');
    }
    public function about_us(){
        return view('front.about_us');
    }
    public function shop_category(){
        $categories=DB::table('categories')->get();
        return view('front.shop_category',compact('categories'));
    }
    public function legal(){
        // dd("hello");
        return view('front.legal');
    }
    public function gst(){
        // dd("hello");
        return view('front.gst');
    }
    public function fssai(){
        // dd("hello");
        return view('front.fssai');
    }
    public function company_pancard(){
        // dd("hello");
        return view('front.company_pancard');
    }
    public function company_tancard(){
        // dd("hello");
        return view('front.tan_card');
    }
    
    

}







