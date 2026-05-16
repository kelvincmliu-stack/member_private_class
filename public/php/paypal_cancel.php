<?php
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: *");

    define("_LIB_", '/usr/local/www/apache24/data/PHPlib');
    include_once(_LIB_.'/db/mssql_pdo.php');

    $db_wfc = new mssql_pdo("LTLSQL2K1");
    $pay_rid = isset($_POST['pay_rid'])?$_POST['pay_rid']:0;

    $sql = "
        update WFC..MEMBER_PRIVATE_CLASS_REG set PAYPAL_STATUS='CANCELLED' 
        where RID=:pay_rid
        and PAYPAL_STATUS=''
    ";
    $db_wfc->execute($sql, [':pay_rid'=>$pay_rid]);

    $result_a = array('code'=>200, 'msg'=>'支付取消成功');
    echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
    exit();

?>