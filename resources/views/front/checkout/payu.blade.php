<?php

extract($info);

    $MERCHANT_KEY = $client; // add your id
    $SALT = $secret; // add your id

    $PAYU_BASE_URL = $base_url;
    $action = '';
    $posted = array();
    $posted = array(
        'key' => $MERCHANT_KEY,
        'SALT' => $SALT,
        'txnid' => $txnid,
        'amount' => $amount,
        'firstname' => $firstname,
        'email' => $email,
        'productinfo' => $productinfo,
        'surl' => $surl,
        'furl' => $furl,
        'service_provider' => $service_provider,
    );


    // dd($SALT);
// echo "<pre>";

    $hash = '';
    $hashSequence = "key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5|udf6|udf7|udf8|udf9|udf10";
    // $hashSequence = "key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5||||||";
    
    if(empty($posted['hash']) && sizeof($posted) > 0) {
        $hashVarsSeq = explode('|', $hashSequence);
        // print_r($hashVarsSeq);
        $hash_string = '';
        foreach($hashVarsSeq as $hash_var) {
            $hash_string .= isset($posted[$hash_var]) ? $posted[$hash_var] : '';
            $hash_string .= '|';
        }
        $hash_string .= $SALT;

        $hash = strtolower(hash('sha512', $hash_string));
        $action = $PAYU_BASE_URL . '/_payment';

        // echo $hash_string;
        // echo "<br>";
        // echo $hash;
        // die;
    } 
    elseif(!empty($posted['hash'])) 
    {
        $hash = $posted['hash'];
        $action = $PAYU_BASE_URL . '/_payment';
    }

?>
<html>
  <head>
  <script>
    var hash = '<?= $hash ?>';
    function submitPayuForm() {
      if(hash == '') {
        return;
      }
      var payuForm = document.forms.payuForm;
           payuForm.submit();
    }
  </script>
  </head>
  <body onload="submitPayuForm()">
    Processing.....
        <form action="<?= $action; ?>" method="post" name="payuForm"><br />
            <input type="hidden" name="key" value="<?= $MERCHANT_KEY ?>" /><br />
            <input type="hidden" name="hash" value="<?= $hash ?>"/><br />
            <input type="hidden" name="txnid" value="<?= $txnid ?>" /><br />
            <input type="hidden" name="amount" value="<?= $amount ?>" /><br />
            <input type="hidden" name="firstname" id="firstname" value="<?= $firstname ?>" /><br />
            <input type="hidden" name="email" id="email" value="<?= $email?>" /><br />
            <input type="hidden" name="productinfo" value="<?= $productinfo ?>"><br />
            <input type="hidden" name="surl" value="<?= $surl ?>" /><br />
            <input type="hidden" name="furl" value="<?= $furl ?>" /><br />
            <input type="hidden" name="service_provider" value="<?= $service_provider ?>"  /><br />
            <?php
            if(!$hash) { ?>
                <input type="submit" value="Submit" />
            <?php } ?>
        </form>
  </body>
</html>