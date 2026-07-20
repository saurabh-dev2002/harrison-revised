<?php

namespace App\Http\Controllers\Back;

use App\{
    Models\Order,
    Models\PromoCode,
    Models\TrackOrder,
    Models\Warehouse,
    Models\Invoice,
    Models\Item,
    Helpers\PriceHelper,
    Http\Controllers\Controller
};
use App\Helpers\SmsHelper;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    /**
     * Constructor Method.
     *
     * Setting Authentication
     *
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }



    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
      
        if($request->type){
            if($request->start_date && $request->end_date){
                $datas = $start_date = Carbon::parse($request->start_date);
                $end_date = Carbon::parse($request->end_date);
                $datas = Order::latest('id')->whereOrderStatus($request->type)->whereDate('created_at','>=',$start_date)->whereDate('created_at','<=',$end_date)->get();
            }else{
                $datas = Order::latest('id')->whereOrderStatus($request->type)->get();
            }
            
        }else{
            if($request->start_date && $request->end_date){
                $datas = $start_date = Carbon::parse($request->start_date);
                $end_date = Carbon::parse($request->end_date);
                $datas = Order::latest('id')->whereDate('created_at','>=',$start_date)->whereDate('created_at','<=',$end_date)->get();
            }else{
                $datas = Order::latest('id')->get();
            }
        }
        return view('back.order.index',compact('datas'));
    }

    public function invoiceCreate($id) {
        $order = Order::findOrfail($id);
        $warehouses = Warehouse::whereStatus('1')->get();
        
        $invoice_no = $this->newinvoicenumber();

        // dd($invoice_no);

        return view('back.order.selectInfo', compact('order','warehouses', 'invoice_no'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function invoice($id)
    {
      
        $order = Order::findOrfail($id);
        $cart = json_decode($order->cart, true);
        return view('back.order.invoice',compact('order','cart'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function printOrder($id, Request $request)
    {
        $request->validate([
            'warehouse' => 'required',
            'transaction_mode' => 'required',
        ]);

        $warehouse = Warehouse::findOrFail($request->warehouse);
        $invoice_no = $this->newinvoicenumber();

        $order = Order::findOrfail($id);
        $cart = json_decode($order->cart, true);
        $shipping_info = json_decode($order->shipping_info, true);
        $billing_info = json_decode($order->billing_info, true);
        
        $shipping_deatils = [];
        if(json_decode($order->shipping, true)) {
            $shipping_deatils = json_decode($order->shipping, true);
        }
        $coupon = [];
        if(json_decode($order->discount, true)) {
            $coupon = json_decode($order->discount,true);
        }

        $interstate = true;

        if (strtolower($shipping_info['ship_state']) == strtolower($warehouse->state)) {
            $interstate = true;
        }

        $order_no = $order->transaction_number;
        $payment_method = $order->payment_method;
        $tax = 18;
        
        $shipping = [
            'name' => $shipping_info['ship_first_name'].' '.$shipping_info['ship_last_name'],
            'address' => $shipping_info['ship_address1'],
            'country' => $shipping_info['ship_country'],
            'state' => $shipping_info['ship_state'],
            'city' => $shipping_info['ship_city'],
            'zipcode' => $shipping_info['ship_zip'],
            'phone' => $shipping_info['ship_phone'],
            'email' => $shipping_info['ship_email'],
        ];
        $billing = [
            'name' => $billing_info['bill_first_name'].' '.$billing_info['bill_last_name'],
            'address' => $billing_info['bill_address1'],
            'country' => $billing_info['bill_country'],
            'state' => $billing_info['bill_state'],
            'city' => $billing_info['bill_city'],
            'zipcode' => $billing_info['bill_zip'],
            'phone' => $billing_info['bill_phone'],
            'email' => $billing_info['bill_email'],
        ];

        $invoice_info = [
            'invoice_no' => $this->newinvoicenumber(),
            'invoice_date' => date('d-m-Y'),
            'state' => $warehouse->state,
            'transaction_mode' => $request->transaction_mode,
            'vehical_no' => $request->vehical??"",
            'supply_date' => date('d-m-Y'),
            'supply_place' => $shipping_info['ship_state'],
            'order_no' => $order_no,
            "payment_method" => $payment_method,
        ];

        $warehouse_info = [
            'id'  => $warehouse->id,
            'name' => $warehouse->title,
            'address' => $warehouse->address,
            'country' => $warehouse->country,
            'state' => $warehouse->state,
            'city' => $warehouse->city,
            'zip' => $warehouse->zip,
            'gst_no' => $warehouse->gst_no,
            'mr_name' => $warehouse->mr_name,
        ];

        $items = [];

        foreach ($cart as $key => $item) {
            $item_tax = 18;
            $item_hsn = "";
            $tax_amount = 0;
            $dbItem = Item::find($item['item_id']);
            
            if(isset($item['tax'])) {
                $item_hsn = $item['tax']['name'];
                $item_tax = $item['tax']['value'];
            } else {
                if(isset($item['item_id']) && $dbItem) {

                    if($dbItem->tax) {
                        $item_hsn = $dbItem->tax->name;
                        $item_tax = $dbItem->tax->value;
                    }
                }
            }

            if($interstate) {
                $t_val = $item_tax/2;
                $t_amt = ($item['main_price']/100)*$t_val;
                $cgst = [
                    'tax'   =>  $t_val,
                    'amount' => $t_amt,
                ];
                $sgst = [
                    'tax'   =>  $t_val,
                    'amount' => $t_amt,
                ];
                $igst = [];

                $rate = $item['main_price'] - ($t_amt*2);
                $tax_amount = ($t_amt*2);

            } else {
                $t_val = $item_tax;
                $t_amt = ($item['main_price']/100)*$t_val;

                $cgst = "";
                $sgst = "";
                $igst = [
                    'tax'   =>  $t_val,
                    'amount' => $t_amt,
                ];

                $rate = $item['main_price'] - $t_amt;
                $tax_amount = $t_amt;
            }

            $item_attr_names = "";
            $item_attr_sum = 0;
            if($item['attribute']['option_name']) {
                $item_attr_names = " - ".implode(' - ', $item['attribute']['option_name']);
            }
            if($item['attribute']['option_price']) {
                $item_attr_sum = array_sum($item['attribute']['option_price']);
            }
            
            $items[] = [
                'name'   =>  $item['name']??$dbItem->name??"",
                'sku'   =>  $item['sku']??$dbItem->sku??"",
                'code'  =>  $item['product_code']??$dbItem->product_code??"",
                'name'  =>  $item['name']??"",
                'hsn'  =>  $item_hsn??"",
                'size'  =>  $item['size']??"",
                'qty'  =>  $item['qty']??"",
                'main_price' => $item['main_price'],
                'attribute_price' => $item['attribute_price'],
                'previous_price' => $item['previous_price']??"",
                'free'  =>  "",
                'rate'  =>  $rate,
                'discount'  =>  "",
                'cgst'  =>  $cgst,
                'sgst'  =>  $sgst,
                'igst'  =>  $igst,
                'tax'   =>  $item_tax,
                'tax_amount'    =>  $tax_amount,
            ];
        }

        $total = str_replace(',', '', PriceHelper::OrderGrandTotal($order));
        $grandtotal = str_replace(',', '', PriceHelper::OrderTotal($order));

        

        if($interstate) {
            $t_val = $tax/2;
            
            $t_amt = ($total/100)*$t_val;
            $cgst = [
                'tax'   =>  $t_val,
                'amount' => $t_amt,
            ];
            $sgst = [
                'tax'   =>  $t_val,
                'amount' => $t_amt,
            ];
            $igst = [];

        } else {
            $t_val = $tax;
            $t_amt = ($total/100)*$t_val;

            $cgst = "";
            $sgst = "";
            $igst = [
                'tax'   =>  $t_val,
                'amount' => $t_amt,
            ];
        }

        $order_info = [
            'order_no' => $order->transaction_number,
            'payment_method' => $order->payment_method,
            'subtotal' => round(($total - ($total/100)*$tax), 2),
            'discount'  => ($coupon)?round($coupon['discount'],2):null,
            'tax'   =>  $tax,
            'cgst'  =>  $cgst,
            'sgst'  =>  $sgst,
            'igst'  =>  $igst,
            'shipping'   =>  $shipping_deatils,
            'coupon'     =>  $coupon,
            'grandtotal' => $grandtotal,
            'order_date' => $order->created_at->format('d-m-Y'),
        ];

        $data = [
            'order_id'          => $id,
            'invoice_info'      => $invoice_info,
            'shipping'          => $shipping,
            'billing'           => $billing,
            'warehouse_info'    => $warehouse_info,
            'items'             => $items,
            'order_info'        => $order_info,
            'interstate'        => $interstate
        ];

        return view('back.order.print',compact('order', 'data'));
    }

    public function saveInvoice(Request $request) {

        if($request->order_id && $order = Order::find($request->order_id)) {
            $invoice_no = $request->invoice_info['invoice_no'];

            if(Invoice::where('invoice_no', $invoice_no)->first()) {

                return response()->json(['status' => false, 'message' => 'Sorry! Invoice no. '.$invoice_no.' is already exist. Please refresh the page.']);  
            }

            $data = [
                'order_id'          => $request->order_id,
                'invoice_no'        => $invoice_no,
                'warehouse_id'      => $request->warehouse_info['id'],
                'warehouse_info'    => json_encode($request->warehouse_info),
                'order_info'        => json_encode($request->order_info),
                'invoice_info'      => json_encode($request->invoice_info),
                'items'             => json_encode($request->items),
                'shipping'          => json_encode($request->shipping),
                'billing'           => json_encode($request->billing),
                'interstate'        => $request->interstate,
                'subtotal'          => $request->order_info['subtotal'],
                'discount'          => $request->order_info['discount'],
                'tax'               => $request->order_info['tax'],
                'igst'              => $request->order_info['igst']['amount']??0,
                'cgst'              => $request->order_info['cgst']['amount']??0,
                'sgst'              => $request->order_info['sgst']['amount']??0,
                'grandtotal'        => $request->order_info['grandtotal'],
            ];


            $invoice = Invoice::create($data);

            $order->invoice_id = $invoice->id;
            $order->save();

            return response()->json(['status' => true, 'message' => 'Invoice saved successfully!', 'id' => $invoice->id]);
        }

        return response()->json(['status' => false, 'message' => 'Sorry! Order not found.']);
    }

    public function invoiceShow($id) {
        $order = Order::findOrFail($id);
      
        $invoice = Invoice::findOrFail($order->invoice_id);
        
        $data = [
            'order_id'          => $id,
            'invoice_info'      => json_decode($invoice->invoice_info, true),
            'shipping'          => json_decode($invoice->shipping, true),
            'billing'           => json_decode($invoice->billing, true),
            'warehouse_info'    => json_decode($invoice->warehouse_info, true),
            'items'             => json_decode($invoice->items, true),
            'order_info'        => json_decode($invoice->order_info, true),
            'interstate'        => $invoice->interstate
        ];
        return view('back.order.print',compact('order', 'data', 'invoice'));
    }


    /**
     * Change the status for editing the specified resource.
     *
     * @param  int  $id
     * @param  string  $field
     * @param  string  $value
     * @return \Illuminate\Http\Response
     */
    public function status($id,$field,$value)
    {

        $order = Order::find($id);
        if($field == 'payment_status'){
            if($order['payment_status'] == 'Paid'){
                return redirect()->route('back.order.index')->withErrors(__('Order is already paid.'));
            }
        }
        if($field == 'order_status'){
            if($order['order_status'] == 'Delivered'){
                return redirect()->route('back.order.index')->withErrors(__('Order is already Delivered.'));
            }
        }
        $order->update([$field => $value]);
        if($order->payment_status == 'Paid'){
            $this->setPromoCode($order);
        }
        $this->setTrackOrder($order);
        $sms = new SmsHelper();
        $user_number = $order->user->phone;
        if($user_number){
            $sms->SendSms($user_number,"'order_status'",$order->transaction_number);
        }
       
        return redirect()->route('back.order.index')->withSuccess(__('Status Updated Successfully.'));
    }

    /**
     * Custom Function
     */
    public function setTrackOrder($order)
    {

        if($order->order_status == 'In Progress'){
            if(!TrackOrder::whereOrderId($order->id)->whereTitle('In Progress')->exists()){
                TrackOrder::create([
                    'title' => 'In Progress',
                    'order_id' => $order->id
                ]);
            }
        }
        if($order->order_status == 'Canceled'){
            if(!TrackOrder::whereOrderId($order->id)->whereTitle('Canceled')->exists()){

                if(!TrackOrder::whereOrderId($order->id)->whereTitle('In Progress')->exists()){
                    TrackOrder::create([
                        'title' => 'In Progress',
                        'order_id' => $order->id
                    ]);
                }
                if(!TrackOrder::whereOrderId($order->id)->whereTitle('Delivered')->exists()){
                    TrackOrder::create([
                        'title' => 'Delivered',
                        'order_id' => $order->id
                    ]);
                }

                if(!TrackOrder::whereOrderId($order->id)->whereTitle('Canceled')->exists()){
                    TrackOrder::create([
                        'title' => 'Canceled',
                        'order_id' => $order->id
                    ]);
                }


            }
        }

        if($order->order_status == 'Delivered'){

            if(!TrackOrder::whereOrderId($order->id)->whereTitle('In Progress')->exists()){
                TrackOrder::create([
                    'title' => 'In Progress',
                    'order_id' => $order->id
                ]);
            }

            if(!TrackOrder::whereOrderId($order->id)->whereTitle('Delivered')->exists()){
                TrackOrder::create([
                    'title' => 'Delivered',
                    'order_id' => $order->id
                ]);
            }
        }
    }


    public function setPromoCode($order)
    {

        $discount = json_decode($order->discount, true);
        if($discount != null){
            $code = PromoCode::find($discount['code']['id']);
            $code->no_of_times--;
            $code->update();
        }
    }


    public function delete($id)
    {
        $order = Order::findOrFail($id);
        $order->tranaction->delete();
        if(Notification::where('order_id',$id)->exists()){
            Notification::where('order_id',$id)->delete();
        }
        if(count($order->tracks_data)>0){
            foreach($order->tracks_data as $track){
                $track->delete();
            }
        }
        $order->delete();
        return redirect()->back()->withSuccess(__('Order Deleted Successfully.'));
    }

    public function newinvoicenumber() {
        // $last_order_invoice = Order::latest()->whereNotNull('invoice_id')->first();
        $last_order_invoice = Invoice::latest()->first();
        
        $yrchnagedate = date('Y')."-04-01";
        $date = date('Y-m-d');
        $year = substr(date("Y"), -2);
        
        if(($date == $yrchnagedate) || empty($last_order_invoice)) {
            $invoice_no = $year.date("m").sprintf("%05d", 1);
        } else {
            // $last_in_no = $last_order_invoice->invoice;
            $last_in_no = $last_order_invoice;

            if($last_in_no) {
                $no = substr($last_in_no->invoice_no, -4);
                $no = $no + 1;
                $invoice_no = $year."04".sprintf("%05d", $no);
            } else {
                $invoice_no = $year."04".sprintf("%05d", 1);
            }
        }
        return $invoice_no;
    }

    public function invoiceList() {

        $invoices = Invoice::latest()->get();

        return view('back.invoice.index', compact('invoices'));
    }

    public function invoiceDestroy($id) {

        $invoice = Invoice::findOrFail($id);
        if($invoice->order) {
            $order = $invoice->order;
            $order->invoice_id = null;
            $order->save();
        }
        $invoice->delete();

        return redirect()->back()->withSuccess(__('Invoice Deleted Successfully.'));
        
    }

}
