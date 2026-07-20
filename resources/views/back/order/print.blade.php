@php

    // print_r($data);
    // die("die");
    // use NumberToWords\NumberToWords;

    // $numberToWords = new NumberToWords();
    // $numberTransformer = $numberToWords->getNumberTransformer('en'); // 'en' for English

    $option_price = 0;
    $total = 0;
    $no = 1;
    $grandSubtotal = 0;
    // $digit = new NumberFormatter("en", NumberFormatter::SPELLOUT);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RP LOCKS COMPANY - Invoice</title>
    <style>
        .container {
            max-width: 80%;
            margin-right: auto;
            margin-left: auto;
        }
        .invoice {
            position: absolute; 
            top: 70%; 
            left: 50%;
            transform: translate(-50%,20%);
            opacity: 0.4;
        }
        @media print {
            .container {
                max-width: 100%;
                margin-right: auto;
                margin-left: auto;
            }
            .invoice {
                top: 40%;
            }
        }
        .action {
            text-align: right;
            max-width: 80%;
            margin-right: auto;
            margin-left: auto;
        }
        .save_print_btn {
            background-color: #0078d0;
            border: 0;
            color: #fff;
            cursor: pointer;
            display: inline-block;
            font-family: system-ui,-apple-system,system-ui,"Segoe UI",Roboto,Ubuntu,"Helvetica Neue",sans-serif;
            font-size: 18px;
            font-weight: 600;
            outline: 0;
            padding: 10px 50px;
            position: relative;
            text-align: center;
            text-decoration: none;
            transition: all .3s;
            user-select: none;
            -webkit-user-select: none;
            touch-action: manipulation;
        }
        .save_print_btn:hover {
            box-shadow: rgba(255, 255, 255, .2) 0 3px 15px inset, rgba(0, 0, 0, .1) 0 3px 5px, rgba(0, 0, 0, .1) 0 10px 13px;
            transform: scale(1.05);
        }
        .alert {
            text-align: center;
            max-width: 80%;
            margin-right: auto;
            margin-left: auto;
        }
        .alert .success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
            padding: 5px 0;
            display: none;
        }
        .alert .danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: 5px 0;
            display: none;
        }
    </style>
</head>
<!-- <body style="font-family: Arial, Helvetica, sans-serif;padding: 20px;background-image: url('https://www.harrisonlocks.com/assets/harrison/images/logo.png');background-repeat: no-repeat;background-attachment: fixed;background-size: cover;background-size: 200px 200px;background-position: center;"> -->
<body style="font-family: Arial, Helvetica, sans-serif;margin: 20px;font-size: 12px;">
    <div class="alert">
        <p class="success invoice_success"></p>
        <p class="danger invoice_error"></p>
    </div>
    <div class="action">
    @if(isset($invoice))
        <button class="save_print_btn" onclick="saveData()">Print</button>
    @else
        <button class="save_print_btn" onclick="saveData()">Save & Print</button>
    @endif
    </div>
    <div class="container">
        <div class="invoice">
            <img src="{{ asset('assets/harrison/images/logo.png') }}" alt="" height="200">
        </div>
        <table style="width: 100%;">
            <tbody>
                <tr>
                <td style="text-align: left;">GSTIN : 09AAAFR5562L1ZT</td>
                <td style="text-align: center;">
                    <span style="font-weight: 600;font-size: 24px;">TAX INVOICE</span>
                    @if(isset($invoice))
                    <br>
                    <span>( Duplicate )</span>
                    @endif
                </td>
                <td style="text-align: right;">PAN No: AAAFR5562L</td>
                </tr>
            </tbody>
        </table>
        <table style="margin-bottom: 10px;">
            <tbody>
                <tr>
                    <th>
                        <img src="{{ asset('assets/harrison/images/logo.png') }}" alt="logo" srcset="" height="70" style="margin-top:10px">
                    </th>
                    <th style="font-weight: 500;font-size: 12px;line-height: 20px; text-align: left; padding-left: 10px;">
                        {{-- REGISTERED OFFICE : XIII/5612, GANDHI MARKET,SADAR BAZAR, DELHI-110006(INDIA) <br>
                        CORRPORATE OFFICE : 13&14, CENTRAL MARKET, PUNJABI BAGH (WEST) NEW DELHI –(INDIA) <br>
                        ALIGARH BRANCH : MADAR GATE,AGRA ROAD ALIGARH-202001(UP) INDIA --}}
                        ALIGARH BRANCH : MADAR GATE,AGRA ROAD ALIGARH-202001(UP) INDIA <br>
                        REGISTERED OFFICE : XIII/5612, GANDHI MARKET,SADAR BAZAR, DELHI-110006(INDIA) <br>
                        CORRPORATE OFFICE : 13&14, CENTRAL MARKET, PUNJABI BAGH (WEST) NEW DELHI –(INDIA) <br>
                        
                    </th>
                </tr>
            </tbody>
        </table>
        <table border="1px" bordercolor="#222" style="width:100%;border-collapse: collapse;">
            <tr style="font-weight: 600;font-size: 14px;">
                <td style="padding: 10px;width: 50%;">
                    <div style="display: flex;flex-direction: column;">
                        <span>Invoice No. : {{ $data['invoice_info']['invoice_no'] }}</span>
                        <span>Invoice Date : {{ $data['invoice_info']['invoice_date'] }}</span>
                        {{-- <span>State : {{ $data['invoice_info']['state'] }}</span> --}}
                        <span>Billing Address: Madar Gate, Agra Road, Aligarh, (UP) - 202001</span>
                    </div>
                </td>
                <td style="padding: 10px;width: 50%;">
                    <div style="display: flex;flex-direction: column;">
                        <span>Transportation Mode : {{ $data['invoice_info']['transaction_mode'] }}</span>
                        <span>Vehical No. : {{ $data['invoice_info']['vehical_no'] }}</span>
                        <span>Date Of Supply : {{ $data['invoice_info']['supply_date'] }}</span>
                        <span>Place Of Supply : {{ $data['invoice_info']['supply_place'] }}</span>
                        <span>Order No.: {{ $data['order_info']['order_no'] }}</span>
                        <span>Order Date: {{ $data['order_info']['order_date'] }}</span>
                        <span>Mode of Payment : {{ $data['order_info']['payment_method'] }}</span>
                    </div>
                </td>
            </tr>
            <tr style="font-size: 12px;text-align: center;">
                <td style="padding: 5px;width: 50%;">
                    <b>Details Of Receiver | Billed To</b>
                </td>
                <td style="padding: 5px;width: 50%;">
                    <b>Shipping Address</b>
                </td>
            </tr>
            <tr style="font-size: 12px;">
                <td style="padding: 10px;width: 50%;">
                    <div style="display: flex;flex-direction: column;">
                        <span style="font-weight: 600;">Name : {{ $data['billing']['name'] }}</span>
                        <span>Address: {{ $data['billing']['address'] }}</span>
                        <span>State: {{ $data['billing']['state'] }} - {{ $data['billing']['city'] }} - {{ $data['billing']['zipcode'] }}</span>
                        <span>PH No.: {{ $data['billing']['phone'] }}</span>
                    </div>
                </td>
                <td style="padding: 10px;width: 50%;">
                    <div style="display: flex;flex-direction: column;">
                        <span style="font-weight: 600;">Name : {{ $data['shipping']['name'] }}</span>
                        <span>Address: {{ $data['shipping']['address'] }}</span>
                        <span>State: {{ $data['shipping']['state'] }} - {{ $data['shipping']['city'] }} - {{ $data['shipping']['zipcode'] }}</span>
                        <span>PH No.: {{ $data['shipping']['phone'] }}</span>
                        <!-- <span>GST: 06AAOPP5475G1Z9</span> -->
                        <!-- <span>PAN No: AAOPP5475G</span> -->
                    </div>
                </td>
            </tr>
        </table>
        <!-- <div style="min-height: 200px;border: 1px solid #222;border-top: none;"> -->
            <table border="1px" bordercolor="#222" style="width:100%;border-collapse: collapse;text-align: center;position:relative;margin: 5px 0; min-height: 200px;">
                <thead style="font-weight: 900;font-size: 13px;background-color: #ecddc2;height: 30px;">
                    <th>S.</th>
                    <th>Code</th>
                    <th>Item Description</th>
                    <th>HSN</th>
                    <th>Size</th>
                    <th>Qty.</th>
                    <th>
                        GST
                        @if($data['interstate'])
                            <table border="1" style="width:100%;border-color: black;border-collapse: collapse;">
                                <tr>
                                    <th style="width:20%">%</th>
                                    <th style="width:30%">Amt</th>
                                    <th style="width:20%">%</th>
                                    <th style="width:30%">Amt</th>
                                </tr>
                            </table>
                        @else
                            <table border="1" style="width:100%;border-color: black;border-collapse: collapse;">
                                <tr>
                                    <th style="width:50%">%</th>
                                    <th style="width:50%">Amt</th>
                                </tr>
                            </table>
                        @endif
                    </th>
                    <th>Rate</th>
                    <th>Dis.</th>
                    <th>Total</th>
                </thead>
                <tbody style="font-size: 11px;">
                <!-- @foreach ($data['items'] as $item)
                    @php
                        $total += $item['main_price'] * $item['qty'];
                        $option_price += $item['attribute_price'];
                        $grandSubtotal = $total + $option_price;
                        
                    @endphp
                    <tr style="height: 20px;">
                        <td>{{ $no }}</td>
                        <td>{{ $item['code']??"" }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['hsn'] }}</td>
                        <td>{{ $item['size'] }}</td>
                        <td>{{ $item['qty'] }}</td>
                        @php
                            $total = round(($item['main_price']+$item['attribute_price'])*$order->currency_value,2);

                            $rate = round( ($total* 100 / 118), 2);
                        @endphp
                        <td>
                            @if($data['interstate'])
                                <table border="1" style="width:100%;border-color: black;border-collapse: collapse;">
                                    <tr>
                                        <th style="width:20%">{{ $item['cgst']['tax'] }}%</th>
                                        <th style="width:30%">{{ $item['cgst']['amount'] }}</th>
                                        <th style="width:20%">{{ $item['sgst']['tax'] }}%</th>
                                        <th style="width:30%">{{ $item['sgst']['amount'] }}</th>
                                    </tr>
                                </table>
                            @else
                                <table style="width:100%;border-color: black;border-collapse: collapse;">
                                    <tr>
                                        <th style="width:50%">{{ $item['igst']['tax'] }}%</th>
                                        <th style="width:50%">{{ $item['igst']['amount'] }}</th>
                                    </tr>
                                </table>
                            @endif
                        </td>
                        {{-- <td>{{ ($item['rate']+$item['attribute_price']) }}</td> --}}

                        {{-- @php
                            $total = round(($item['main_price']+$item['attribute_price'])*$order->currency_value,2);

                            $rate = round( ($total* 100 / 118), 2);
                        @endphp --}}
                        <td>{{ ($rate) }}</td> {{-- rate calculation --}}
                        <td>{{ (isset($item['previous_price']) && !empty($item['previous_price']))?($item['previous_price']-($item['main_price']+$item['attribute_price'])):"" }}</td>
                        <td style="padding: 0px;font-weight: 800;">
                            {{round(($item['main_price']+$item['attribute_price'])*$order->currency_value,2)}}
                        </td>
                    </tr>
                    @php $no++; @endphp
                @endforeach -->

                {{-- @php
                    print_r($data['items']);
                    die;
                @endphp --}}
                @foreach ($data['items'] as $item)
                    @php
                        // Calculate item total and add to grand subtotal
                        $itemTotal = round(($item['main_price'] + $item['attribute_price']) * $order->currency_value, 2);
                        // $total += $item['main_price'] * $item['qty'];
                        $itemSubtotal = $itemTotal * $item['qty'];

                        // Accumulate item subtotal into grandSubtotal
                        $grandSubtotal += $itemSubtotal;
                        // Calculate the rate without tax
                        $rate = round(($itemTotal * 100 / 118), 2);

                        // Calculate 9% GST for CGST and SGST (for interstate) or 18% IGST (for non-interstate)
                        $cgstAmount = $data['interstate'] ? round($rate * $item['cgst']['tax'] / 100, 2) : 0; // calculate gst based on $item['tax'] , currently it is static
                        $sgstAmount = $data['interstate'] ? round($rate * $item['sgst']['tax'] / 100, 2) : 0;
                        $igstAmount = !$data['interstate'] ? round($rate * $item['tax'] / 100, 2) : 0;
                    @endphp
                    <tr style="height: 20px;">
                        <td>{{ $no }}</td>
                        <td>{{ $item['code'] ?? "" }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['hsn'] }}</td>
                        <td>{{ $item['size'] }}</td>
                        <td>{{ $item['qty'] }}</td>

                        <td>
                            @if($data['interstate'])
                                <table border="1" style="width:100%;border-color: black;border-collapse: collapse;">
                                    <tr>
                                        {{-- <th style="width:20%">CGST (9%)</th> --}}
                                        <th style="width:30%">{{ $cgstAmount }}</th>
                                        {{-- <th style="width:20%">SGST (9%)</th> --}}
                                        <th style="width:30%">{{ $sgstAmount }}</th>
                                    </tr>
                                </table>
                            @else
                                <table border="1" style="width:100%;border-color: black;border-collapse: collapse;">
                                    <tr>
                                        <th style="width:50%">IGST (18%)</th>
                                        <th style="width:50%">{{ $igstAmount }}</th>
                                    </tr>
                                </table>
                            @endif
                        </td>

                        <td>{{ $rate }}</td> {{-- Rate without tax --}}
                        <td>{{ isset($item['previous_price']) ? ((int)$item['previous_price'] - ((int)$item['main_price'] + (int)$item['attribute_price'])) : "" }}</td>
                        <td style="padding: 0px;font-weight: 800;">
                            {{ $itemSubtotal }}
                        </td>
                    </tr>
                    @php $no++; @endphp
                @endforeach

                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
            <table border="1" style="width: 100%;border-collapse: collapse;">
                <tbody>
                    <tr>
                        <td style="padding: 5px;width: 65%;">
                            <table  style="width:60%;border-collapse: collapse;text-align: left;">
                                <thead style="font-size: 11px; font-weight: 900; ">
                                    <th>HSN CODE</th>
                                    <th>TAX%</th>
                                    <th>AMOUNT</th>
                                    <th>TAX</th>
                                    {{-- <th>QTY.</th>  --}}
                                </thead>
                                <tbody>
                                @php $no = 1; @endphp
                                <!-- @foreach ($data['items'] as $item)
                                    @php
                                        $total += $item['main_price'] * $item['qty'];
                                        $option_price += $item['attribute_price'];
                                        $grandSubtotal = $total + $option_price;
                                        
                                    @endphp
                                    <tr>
                                        <td>{{ $item['hsn']??"" }}</td>
                                        <td>{{ $item['tax'] }}</td>
                                        <td>{{ (($item['main_price']+$item['attribute_price'])*$item['qty']) }}</td>
                                        <td>{{ $item['tax_amount'] }}</td>
                                        {{-- <td>{{ $item['qty'] }}</td> --> --}}
                                    </tr>
                                    @php $no++; @endphp
                                @endforeach
                                -->
                                @php
                                    $grandSubtotal = 0;
                                    $totalTax = 0;
                                    $no = 1; // Initialize $no if needed for numbering
                                @endphp

                                @foreach ($data['items'] as $item)
                                    @php
                                        // Calculate grand total for the item
                                        $itemTotal = round(($item['main_price'] + $item['attribute_price']) * $item['qty'] * $order->currency_value, 2);
                                        // Calculate the rate without tax
                                        $rate = round(($itemTotal * 100 / 118), 2);
                                        // $itemTotal = round(($item['main_price'] + $item['attribute_price']) * $order->currency_value, 2);
                                        // Calculate tax amount dynamically based on item's tax percentage
                                        $taxAmount = round($rate * ($item['tax'] / 100), 2);

                                        // Accumulate totals
                                        $grandSubtotal += $itemTotal;
                                        $totalTax += $taxAmount;
                                    @endphp
                                    <tr>
                                        <td>{{ $item['hsn'] ?? "" }}</td>
                                        <td>{{ $item['tax'] }}%</td>
                                        <td>{{ $rate }}</td>
                                        <td>{{ $taxAmount }}</td>
                                    </tr>
                                    @php $no++; @endphp
                                @endforeach

                                <!-- Display accumulated totals -->

                                </tbody>
                            </table>
                        </td>
                        <td style="padding: 5px;width: 35%;">
                            <table style="width: 100%;">
                                <tr style="font-weight: 900;">
                                    <td>SUB TOTAL</td>
                                    <td style="float: right;">{{ $grandSubtotal }}</td>
                                    {{-- <td style="float: right;">{{ $data['order_info']['subtotal'] }}</td> --}}
                                </tr>
                                <!-- <tr>
                                    <td>T.D. 45 %</td>
                                    <td style="float: right;">211414.95</td>
                                </tr>
                                <tr>
                                    <td>S.D. 7 %</td>
                                    <td style="float: right;">18087.73</td>
                                </tr> -->
                                <!-- <tr>
                                    <td>IGST 18 %</td>
                                    <td style="float: right;">43255.51</td>
                                </tr> -->
                                {{-- @if($data['interstate'])
                                    <tr>
                                        <td>CGST {{ $data['order_info']['cgst']['tax'] }}%</td>
                                        <td style="float: right;">{{ $data['order_info']['cgst']['amount'] }}</td>
                                    </tr>
                                    <tr>
                                        <td>SGST {{ $data['order_info']['sgst']['tax'] }}%</td>
                                        <td style="float: right;">{{ $data['order_info']['sgst']['amount'] }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td>IGST {{ $data['order_info']['igst']['tax'] }}%</td>
                                        <td style="float: right;">{{ $data['order_info']['igst']['amount'] }}</td>
                                    </tr>
                                @endif --}}

                                @if($data['order_info']['shipping'])
                                <tr>
                                    <td>Shipping(18%)</td>
                                    <td style="float: right;">{{ round($data['order_info']['shipping']['price'] * 1.18, 2) }}</td>
                                </tr>
                                @endif
                                @if($data['order_info']['coupon'])
                                <tr>
                                    <td>Discount</td>
                                    <td style="float: right;">-{{ round($data['order_info']['coupon']['discount'], 2) }}</td>
                                </tr>
                                @endif

                                <!-- <tr>
                                    <td>Roundoff</td>
                                    <td style="float: right;"> 0.16</td>
                                </tr> -->
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;font-weight: 600;">Rs. 
                            {{-- @php
                                $numberInWords = $numberTransformer->toWords($grandSubtotal);
                            @endphp --}}
                            {{-- {{ ucwords($numberInWords)  }} only. --}}
                            {{ ucwords($grandSubtotal) }} only.
                        </td>
                        <td>
                            <table style="width: 100%;">
                                <tr style="font-weight: 900;">
                                    <td>Grand Total</td>
                                    {{-- <td style="float: right;">{{ round($data['order_info']['grandtotal'], 2) }}</td> --}}
                                    <td style="float: right;">
                                        {{ round($grandSubtotal + $data['order_info']['shipping']['price'] * 1.18 , 2) }}

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;font-weight: 600;">
                            <div style="display: flex;flex-direction: column; text-align: left; padding: 15px;">
                                <span style="font-weight: 900;">Bank Details</span>
                                <span>UNION BANK OF INDIA A/C NO.406301010036158 -- IFSC:UBIN0540633</span>
                            </div>
                        </td>
                        <td>
                            <table style="width: 100%;">
                                <tr style="font-weight: 900;text-align: center;">
                                    <td>For R.P. LOCKS COMPANY</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;font-weight: 600;">
                            <div style="display: flex;flex-direction: column; text-align: left; padding: 15px;">
                                <span style="font-weight: 900;">Terms & Conditions</span>
                                <span style="font-size: 9px;">
                                    <ol style="padding-inline-start: 10px;">
                                        <li> Goods once sold will not be taken back or exchanged.</li>
                                        <li>Bills not paid due date will attract 24% interest.</li>
                                        <li>All disputes subject to Jurisdication only.</li>
                                        <li>Prescribed Sales Tax declaration will be given</li>
                                        <li>Certified that the particulars given above are true and correct </li>
                                    </ol>
                                </span>
                            </div>
                        </td>
                        <td>
                            <table style="width: 100%;">
                                <tr style="font-weight: 900;text-align: center;">
                                    <td style="display: flex;flex-direction: column;">
                                        <span>Authorised Signatory</span>
                                        <span style="font-weight: 400;">[E&OE]</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table style="width: 100%;font-size: 12px;padding: 0 10px;">
                <tr>
                    <td>BUY LOCAL ! BE VOCAL !</td>
                    <td style="text-align: right;">TOLL FREE NO. 1800-572-5795</td>
                </tr>
            </table>
        <!-- </div> -->
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    
    @if(isset($invoice))
    <script>
  
        function saveData(){
            printInvoice();
        }
    </script>
    @else
    <script>
  
        function saveData(){
            var data = <?php echo json_encode($data); ?>;

            var url = "{{ route('back.order.invoice.save') }}";
            var method = "POST";

            var jsonData = JSON.stringify(data);

            $.ajax({
                url: url,
                type: method,
                data: JSON.stringify(data),
                contentType: "application/json; charset=utf-8",
                dataType: "json",
                headers: {
                    "X-CSRF-Token": '{{ csrf_token() }}'
                },
                success: function(response) {

                    if(response.status == true) {
                        $('.invoice_success').text(response.message);
                        $('.invoice_success').show();
                        $('.invoice_error').hide();
                        printInvoice();
                    } else if(response.status == false) {
                        $('.invoice_error').text(response.message);
                        $('.invoice_error').show();
                        $('.invoice_success').hide();
                    } else {
                        $('.invoice_error').text("Something went wrong!");
                        $('.invoice_error').show();
                        $('.invoice_success').hide();  
                    }
                    
                },
                error: function(xhr, status, error) {
                    $('.invoice_error').text(error);
                    $('.invoice_error').show();
                    $('.invoice_success').hide();
                }
            });
        }

    </script>
    @endif

    <script>
        function printInvoice() {
            var printContents = document.querySelector('.container').innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }

    </script>

</body>
</html>