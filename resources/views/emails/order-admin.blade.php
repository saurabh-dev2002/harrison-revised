<table role="presentation" style="width:100%;background-color:#f4f4f7;margin:0;padding:0" width="100%" cellspacing="0" cellpadding="0" bgcolor="#F4F4F7">
      <tbody><tr>
        <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px" align="center">
          <table style="width: 100%;">
              <tbody>
                  <tr>
                  <td style="text-align: left;">GSTIN : 09AAAFR5562L1ZT</td>
                  <td style="text-align: center;">Purchase Order</td>
                  <td style="text-align: right;">PAN No: AAAFR5562L</td>
                  </tr>
              </tbody>
          </table>
          <table role="presentation" style="width:100%;margin:0;padding:0" width="100%" cellspacing="0" cellpadding="0">
            <tbody><tr>
              <td style="word-break: break-word; font-family: &quot;Roboto&quot;,Helvetica,Arial,sans-serif; font-size: 16px; text-align: left; padding: 25px 0 25px 10%; display: flex;" align="center">
                <a href="{{ url('/') }}" style="color:#a8aaaf;font-size:16px;font-weight:bold;text-decoration:none" target="_blank">
                  <img src="{{asset('assets/images/'.$setting->logo)}}">
                </a>
                &nbsp;&nbsp;
                <p>
                  REGISTERED OFFICE : XIII/5612, GANDHI MARKET,SADAR BAZAR, DELHI-110006(INDIA)<br>
                  CORRPORATE OFFICE : 13&amp;14, CENTRAL MARKET, PUNJABI BAGH (WEST) NEW DELHI –(INDIA)<br>
                  ALIGARH BRANCH : MADAR GATE,AGRA ROAD ALIGARH-202001(UP) INDIA
                </p>
              </td>
            </tr>
            
            <tr>
              <td cellpadding="0" cellspacing="0" style="word-break:break-word;margin:0;padding:0;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;width:100%;background-color:#ffffff" width="100%" bgcolor="#FFFFFF">
                <table role="presentation" style="width:570px;background-color:#ffffff;margin:0 auto;padding:0" width="570" cellspacing="0" cellpadding="0" bgcolor="#FFFFFF" align="center"><tbody><tr>
                    <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding:35px">
                      <div>
                        <h1 style="margin-top:0;color:#333333;font-size:22px;font-weight:bold;text-align:left" align="left">Dear Admin,</h1>
                        <p style="font-size:16px;line-height:1.625;color:#51545e;margin:.4em 0 1.1875em">
                          We are pleased to inform you that a new order has been successfully placed on the {{ $setting->title }} website. Here are the details of the order:
                        </p>

                        <p style="font-size:16px;line-height:1.625;color:#51545e;margin:.4em 0 1.1875em">
                          Customer Name: {{ (Auth::check()) ? Auth::user()->displayName() : Session::get('billing_address')['bill_first_name'] }}<br>
                          Email: {{ (Auth::check()) ? Auth::user()->email : Session::get('billing_address')['bill_email'] }}<br>
                          Phone Number: {{ (Auth::check()) ? Auth::user()->phone : Session::get('billing_address')['bill_phone'] }}<br><br>
                          
                          Order Date: {{ date('d M Y', strtotime($order->created_at)) }}<br>

                          @if($order->payment_method != 'Cash On Delivery')
                            {{__('Transaction Id : ')}} {{$order->txnid}}<br>
                          @endif
                          {{__('Order Number : ')}} {{$order->transaction_number}}<br>

                          {{__('Delivery Address : ')}} {{ Session::get('shipping_address')['ship_address1'].', '.Session::get('shipping_address')['ship_city'].', '.Session::get('shipping_address')['ship_zip'] }}<br>

                          {{__('Payment Status : ')}}
                          @if($order->payment_status == 'Paid')
                              {{__('Paid')}}
                          @else
                              {{__('Unpaid')}}
                          @endif
                          <br>
                          {{__('Payment Method : ')}} {{$order->payment_method }}<br>
                        </p>
                        <hr>
                        <h1 style="margin-top:0;color:#333333;font-size:22px;font-weight:bold;text-align:left" align="left">Order Details</h1>
                        <table role="presentation" style="width:100%;margin:0;padding:0px 0 35px" width="100%" cellspacing="0" cellpadding="0">
                          <tbody><tr>
                            <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px">
                              <h3 style="margin-top:0;color:#333333;font-size:14px;font-weight:bold;text-align:left" align="left"></h3>
                            </td>
                            <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px">
                              <h3 style="margin-top:0;color:#333333;font-size:14px;font-weight:bold;text-align:right" align="right">{{ date('d-m-Y', strtotime($order->created_at)) }}</h3>
                            </td>
                          </tr>
                          <tr>
                            <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px">
                              
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2" style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px">
                              <table style="width:100%;margin:0;padding:10px 0 25px" width="100%" cellspacing="0" cellpadding="0">
                                <tbody><tr>
                                  <th style="font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding-bottom:8px;border-bottom-width:1px;border-bottom-color:#eaeaec;border-bottom-style:solid" align="center">
                                    <p style="font-size:12px;line-height:1.625;color:#85878e;margin:0">S.No</p>
                                  </th>
                                  <th style="font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding-bottom:8px;border-bottom-width:1px;border-bottom-color:#eaeaec;border-bottom-style:solid" align="center">
                                    <p style="font-size:12px;line-height:1.625;color:#85878e;margin:0">Product</p>
                                  </th>
                                  <th style="font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding-bottom:8px;border-bottom-width:1px;border-bottom-color:#eaeaec;border-bottom-style:solid" align="center">
                                    <p style="font-size:12px;line-height:1.625;color:#85878e;margin:0">Price</p>
                                  </th>
                                  <th style="font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding-bottom:8px;border-bottom-width:1px;border-bottom-color:#eaeaec;border-bottom-style:solid" align="center">
                                    <p style="font-size:12px;line-height:1.625;color:#85878e;margin:0">Quantity</p>
                                  </th>
                                  <th style="font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding-bottom:8px;border-bottom-width:1px;border-bottom-color:#eaeaec;border-bottom-style:solid" align="center">
                                    <p style="font-size:12px;line-height:1.625;color:#85878e;margin:0">Total</p>
                                  </th>
                                </tr>
                                <?php $i = 1; ?>
                                @foreach(json_decode($order->cart,true) as $item)
                                    <tr>
                                        <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:15px;color:#51545e;line-height:18px;padding:10px 0" width="15%" align="center">
                                            <span>{{ $i }}</span>
                                        </td>
                                        <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:15px;color:#51545e;line-height:18px;padding:10px 0" width="40%" align="center">
                                            <span>{{$item['name']}}</span>
                                        </td>
                                        <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:15px;color:#51545e;line-height:18px;padding:10px 0" width="15%" align="center">
                                            <span>{{ (isset($item['main_price']) && !empty($item['main_price']))?$order->currency_sign.$item['main_price']:'--' }}</span>
                                        </td>
                                        <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:15px;color:#51545e;line-height:18px;padding:10px 0" width="15%" align="center">
                                            <span>{{$item['qty']}}</span>
                                        </td>
                                        <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:15px;color:#51545e;line-height:18px;padding:10px 0" width="15%" align="center">
                                            <span>
                                              {{$order->currency_sign}}{{round(($item['main_price']*$order->currency_value)*$item['qty'],2)}}
                                            </span>
                                        </td>
                                    </tr>
                                    <?php $i++; ?>
                                @endforeach
                            </tbody>
                        </table>
                        <hr>
                              <table style="width:100%;margin:0;padding:0" width="100%" cellspacing="0" cellpadding="0">

                                <tbody>
                                @if($order->tax!=0)
                                <tr>
                                  <td colspan="4" style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="70%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0;padding:0 15px 0 0" align="right">{{__('Tax')}}</p>
                                  </td>
                                  <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="30%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0" align="right">{{$order->currency_sign}}{{round($order->tax*$order->currency_value, 2)}}</p>
                                  </td>
                                </tr>
                                @endif
                                <tr>
                                  <td colspan="4" style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="70%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0;padding:0 15px 0 0" align="right">Grand Total</p>
                                  </td>
                                  <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="30%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0" align="right">{{$order->currency_sign}}{{PriceHelper::OrderGrandTotal($order)}}</p>
                                  </td>
                                </tr>
                                @if(json_decode($order->discount,true))
                                @php
                                    $discount = json_decode($order->discount,true);
                                @endphp
                                <tr>
                                  <td colspan="4" style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="70%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0;padding:0 15px 0 0" align="right">{{__('Coupon discount')}} ({{$discount['code']['code_name']}})</p>
                                  </td>
                                  <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="30%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0" align="right">-{{$order->currency_sign}}{{round($discount['discount'] * $order->currency_value,2)}}</p>
                                  </td>
                                </tr>
                                @endif
                                
                                @if(json_decode($order->shipping,true))
                                    @php
                                        $shipping = json_decode($order->shipping,true);
                                    @endphp
                                <tr>
                                  <td colspan="4" style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="70%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0;padding:0 15px 0 0" align="right">Shipping Charges</p>
                                  </td>
                                  <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="30%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0" align="right">{{$order->currency_sign}}{{round($shipping['price']*$order->currency_value,2)}}</p>
                                  </td>
                                </tr>
                                @endif

                                @if ($order->payment_method == 'Cash On Delivery')
                                <?php $text = 'Total amount'; ?>
                                @else
                                <?php $text = 'Total amount due'; ?>
                                @endif

                                <tr>
                                  <td colspan="4" style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:14px;padding-top:15px" width="70%" valign="middle">
                                    <p style="font-size:14px;line-height:1.625;text-align:right;color:#333333;margin:0;padding:0 15px 0 0" align="right">{{ $text }}</p>
                                  </td>
                                  <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding-top:15px" width="30%" valign="middle">
                                    <p style="font-size:16px;line-height:1.625;text-align:right;color:#333333;margin:0" align="right">{{$order->currency_sign}}{{PriceHelper::OrderTotal($order)}}</p>
                                  </td>
                                </tr>

                              </tbody></table>
                            </td>
                          </tr>
                        </tbody></table>

                        <p style="font-size:16px;line-height:1.625;color:#51545e;margin:.4em 0 1.1875em">
                          Please make sure that the order is processed and shipped to the customer in a timely manner. If there are any issues or concerns, please contact the customer and address them promptly.
                        </p>
                        <p style="font-size:16px;line-height:1.625;color:#51545e;margin:.4em 0 1.1875em">
                          Thank you for your attention to this matter. We appreciate your efforts in keeping our customers satisfied and happy with their purchases.
                        </p>

                        <p style="font-size:16px;line-height:1.625;color:#51545e;margin:.4em 0 1.1875em">Cheers,
                          <br>Team {{ $setting->title }}</p>

                      </div>
                    </td>
                  </tr>
                </tbody></table>
              </td>
            </tr>

          </tbody></table>
        </td>
      </tr>
    </tbody></table>