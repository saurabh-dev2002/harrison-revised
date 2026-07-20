
<table role="presentation" style="width:100%;background-color:#f4f4f7;margin:0;padding:0" width="100%" cellspacing="0"
    cellpadding="0" bgcolor="#F4F4F7">
    <tbody>
        <tr>
            <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px"
                align="center">
                <table role="presentation" style="width:100%;margin:0;padding:0" width="100%" cellspacing="0"
                    cellpadding="0">
                    <tbody>
                        <tr>
                            <td style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;text-align:center;padding:25px 0"
                                align="center">
                                <a href="{{ url('/') }}"
                                    style="color:#a8aaaf;font-size:16px;font-weight:bold;text-decoration:none"
                                    target="_blank">
                                    <img src="{{asset('assets/images/'.$setting->logo)}}">
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td cellpadding="0" cellspacing="0"
                                style="word-break:break-word;margin:0;padding:0;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;width:100%;background-color:#ffffff"
                                width="100%" bgcolor="#FFFFFF">
                                <table role="presentation"
                                    style="width:90%;background-color:#ffffff;margin:0 auto;padding:0" width="570"
                                    cellspacing="0" cellpadding="0" bgcolor="#FFFFFF" align="center">
                                    <tbody>
                                        <tr>
                                            <td
                                                style="word-break:break-word;font-family:&quot;Roboto&quot;,Helvetica,Arial,sans-serif;font-size:16px;padding:35px">
                                                <div>
                                                    <h1 style="margin-top:0;color:#333333;font-size:22px;font-weight:bold;text-align:left"
                                                        align="left">Dear Admin,</h1>
                                                    <p tyle="font-size:16px;line-height:1.625;color:#51545e;margin:.4em 0 1.1875em">
                                                        Stock is low for below products on {{ $setting->title }}
                                                        website. Below are the products detail -
                                                    </p>
                                                    <table style=" width: 100%; font-size: 15px; color: #51545e; margin: 0.4em 0 1.1875em; border: solid 1px; border-collapse: collapse;">
                                                        <thead>
                                                            <tr>
                                                                <th style=" border: solid 1px; padding: 8px; width: 50%;">Item Name</th>
                                                                <th style=" border: solid 1px; padding: 8px;">Item Sku</th>
                                                                <th style=" border: solid 1px; padding: 8px;">Quantity</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($stock_out as $item)
                                                            <tr>
                                                                <td style=" border: solid 1px; padding: 8px;">
                                                                  {{ $item['name'] }}
                                                                </td>
                                                                <td style=" border: solid 1px; padding: 8px;">
                                                                  {{ $item['sku'] }}
                                                                </td>
                                                                <th style=" border: solid 1px; padding: 8px;">
                                                                  {{ $item['qty'] }}
                                                                </th>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    <br>
                                                    <br>
                                                    <p style="font-size:16px;line-height:1.625;color:#51545e;margin:.4em 0 1.1875em">
                                                        Thank You,
                                                        <br>Team {{ $setting->title }}
                                                    </p>

                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>