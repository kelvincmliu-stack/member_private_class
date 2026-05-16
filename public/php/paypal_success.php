<?php
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: *");

    define("_LIB_", '/usr/local/www/apache24/data/PHPlib');
    include_once(_LIB_.'/Paypal/paypal.php');
    include_once(_LIB_.'/db/mssql_pdo.php');

    $db_wfc = new mssql_pdo("LTLSQL2K1");
    $pay_rid = isset($_POST['pay_rid'])?$_POST['pay_rid']:0;
    $orderID = isset($_POST['orderID'])?$_POST['orderID']:"";

    // LEO SETTING sandbox
    // $URL = "https://api-m.sandbox.paypal.com/";
    // $NAME = "AQOUq0XvN6xDRrQ3IkiH87EOu3KHPC6-20WjP-GaMp9RKbE9WrWkISaUBzuOwYrzlKWuR08RU48VzCeB";
    // $PASS = "EL1px7E4PPT7ObDpB3yJuvyW3nqw0-Q4aKTuJ_9gU4esiObjDKC7C6TrWb-0yfIcTFGnUYyQtyyFqRJf";

    // //KELVIN SETTING production
    $URL = "https://api-m.paypal.com/";
    $NAME = "AX9rXoj8IRNg4gvUBm2hlFrThIe20CR8okIzyjY5JkAnno-eud-b4S73IENKtfEIid-R05wITqXwygbn";
    $PASS = "EGgJC5YT5r9A3IGMab1I1HDkE8MdCTuwkGQbG3a4VBf1CuYoV5un9PEtzdwB4ciYCT7GmtQ7bWM8coPL";

    $paypal = new paypal($URL,$NAME,$PASS);
    $token = $paypal->access_token();  
    $json = $paypal->capture($orderID);
    $paypal_a = json_decode($json,true);
    $status = isset($paypal_a['status'])?($paypal_a['status']):'';

    if($status=='COMPLETED') {
        $payer_id = $paypal_a['payer']['payer_id'];
        $payer_email = $paypal_a['payer']['email_address'];
        $amount = $paypal_a['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
        $paypal_fee = $paypal_a['purchase_units'][0]['payments']['captures'][0]['seller_receivable_breakdown']['paypal_fee']['value'];
        $net_amount = $paypal_a['purchase_units'][0]['payments']['captures'][0]['seller_receivable_breakdown']['net_amount']['value'];
        $paypal_date_utc = $paypal_a['purchase_units'][0]['payments']['captures'][0]['create_time'];
        // Convert UTC time to HK time (UTC+8) and format
        $date_obj = new DateTime($paypal_date_utc);
        $date_obj->setTimezone(new DateTimeZone('Asia/Hong_Kong'));
        $paypal_date = $date_obj->format('Y/m/d H:i');
        $payment_id = $paypal_a['purchase_units'][0]['payments']['captures'][0]['id'];

        $sql = "
            update WFC..MEMBER_PRIVATE_CLASS_REG set ORDER_ID=:order_id, PAYMENT_ID=:payment_id, PAYER_ID=:payer_id
                , PAYER_EMAIL=:payer_email, AMOUNT=:amount, NET_AMOUNT=:net_amount, PAYPAL_CHARGE=:paypal_charge
                , PAYPAL_DATE=:paypal_date, PAYPAL_STATUS='COMPLETED'
            where RID=:pay_rid
        ";
        $param_a = array(   
            ':order_id'=>$orderID
            ,':payment_id'=>$payment_id
            ,':payer_id'=>$payer_id
            ,':payer_email'=>$payer_email
            ,':amount'=>$amount
            ,':net_amount'=>$net_amount
            ,':paypal_charge'=>$paypal_fee
            ,':paypal_date'=>$paypal_date 
            ,':pay_rid'=>$pay_rid
        );      
        $db_wfc->execute($sql, $param_a);

        $result_a = array(
            'result'=>1,
            'amount'=>$amount,
            'order_id'=>$orderID
        );

        _sendmail($pay_rid, $orderID,$paypal_date,$amount);
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
    }
    else {
        $post_data = json_encode($_POST);
        $sql = "
            update WFC..MEMBER_PRIVATE_CLASS_REG set PAYPAL_STATUS='FAILED' where RID=:pay_rid
        ";
        $param_a = array(':pay_rid'=>$pay_rid);
        $db_wfc->execute($sql, $param_a);

        $sql = "insert into WFC..PAYPAL_LOG (PROGRAM_ID,POST_DATA,RESULT_DATA, CDT)
            VALUES
            ('member_private_class/php/paypal_success.php',:json,:post_data,GETDATE())
        ";
        $param_a = array(":json"=>@$json, ":post_data"=>@$post_data);
        $db_wfc->execute($sql, $param_a);

        $result_a = array(
            'result'=>0,
            'msg'=>"付款仗失敗"
        );
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
    }

    function _sendmail($pay_rid, $orderID, $paypal_date,$amount) {
        include_once(_LIB_."/phpmailer/class.phpmailer.php");
        global $db_wfc;
        $sql = "
            SELECT MEMNO,MEM_NAME, MOBILE,PEOPLE_JOIN 
            ,B.EVENT_DATE, B.EVENT_TIME,B.DESCRIPTION
            FROM WFC..MEMBER_PRIVATE_CLASS_REG A
            LEFT JOIN WFC..MEMBER_PRIVATE_CLASS B ON A.EVENT_ID=B.EVENT_ID
            where A.RID = ?
        ";
        $event_row = $db_wfc->fetch($sql, [$pay_rid]);
        if ($event_row) {
            $mem_name = $event_row['MEM_NAME'];
            $mobile = $event_row['MOBILE'];
            $memno = $event_row['MEMNO'];
            $people_join = $event_row['PEOPLE_JOIN'];
            $event_des=sprintf("%s %s %s",$event_row['EVENT_DATE'],$event_row['EVENT_TIME'],$event_row['DESCRIPTION']);
            $subject="友伴同樂班 order –$event_des ";
            $body = "
                <p>Member Name: ($memno) $mem_name </p>
                <p>Mobile: $mobile</p>
                <p>Event: $event_des</p>
                <p>Non-member families: $people_join</p>
                <p>Amount: $amount</p>
                <p>Pay Date: $paypal_date</p>
            ";
        }
        else {
            $memno = '';
            $subject = '友伴同樂班 Registration Failed';
            $body = "
                <p>Member Private Class Registration Failed</p>
            ";
        }

        $mail = new PHPMailer();
        $mail->IsSMTP();
        $mail->Host = "sm.ixt146.com";         
        $mail->SMTPAuth = false; 
        $mail->setFrom('dwe_mailer@dwe.hk', 'World Family');
        $mail->Encoding = "base64"; 
        $mail->CharSet  ="UTF-8";
        $mail->AddAddress("kelvinliu@worldfamilyenglish.com","KelvinLiu");
        $mail->AddAddress("louisLung@worldfamilyenglish.com","LouisLung");
        $mail->AddAddress("phoebewu@worldfamilyenglish.com","PhoebeWu");
        $mail->AddAddress("DeniseTo@worldfamilyenglish.com","Denise To");
        $mail->AddAddress("ReginaLam@worldfamilyenglish.com","Regina Lam");
        $mail->AddAddress("KarinaPang@worldfamilyenglish.com","Karina Pang");
        $mail->AddAddress("AngieChan@worldfamilyenglish.com","Angie Chan");
        $mail->Subject = $subject;
        $mail->MsgHTML($body);
        $mail->IsHTML(true); 
        $mail->Send();
        
    }
?>