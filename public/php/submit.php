<?php
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers:*');
    header("Access-Control-Request-Headers: *");

    define("_LIB_", '/usr/local/www/apache24/data/PHPlib/');
    include_once(_LIB_.'db/mssql_pdo.php');
    include_once(_LIB_."omnichat/omnichat_direct.php");
        
    $db = new mssql_pdo('LTLSQL2K1');

    $name = empty($_POST['mem_name'])? '' : $_POST['mem_name'];
    $mobile = empty($_POST['mobile'])? '' : $_POST['mobile'];
    $memno = empty($_POST['memno'])? '' : $_POST['memno'];
    $eventid = empty($_POST['event'])? '' : $_POST['event'];
    $people = empty($_POST['people'])? 0 : $_POST['people'];
    $event_text = empty($_POST['event_text'])? '' : $_POST['event_text'];

    $sql = "
        select count(*) from DWE..DMEMBER where MEMNO = ?
    ";
    $is_memno = $db->getSQLValue($sql,[$memno]);
    if ($is_memno == 0) {
        $msg = "謝謝您的登記！根據系統資料，您非迪士尼美語世界之會員，此預約體驗只適用於會員。如對迪士尼美語世界的產品或活動有任何查詢，歡迎您致電會員專線2268-1300。";
        $result_a = array('code'=>400,'msg'=>$msg);
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
        exit();
    }

    $sql = "
        select count(*) from WFC..MEMBER_PRIVATE_CLASS_REG
        where EVENT_ID = ?
        AND PAYPAL_STATUS IN ('','COMPLETED')
    ";
    $is_registered = $db->getSQLValue($sql, [$eventid]);
    if ($is_registered > 0) {
        $msg = "$event_text 已額滿，請選擇其他活動日期";
        $result_a = array('code'=>400,'msg'=>$msg);
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
        exit();
    }    

    $mobile = str_replace(' ', '', $mobile);
    if (substr($mobile, 0, 3) == '852') {
        $mobile = substr($mobile, 3);
    } 
    $sql = "
        select AMOUNT from WFC..MEMBER_PRIVATE_CLASS
        where EVENT_ID = ?
    "; 
    $amount = $db->getSQLValue($sql, [$eventid]);   

    $sql = "
        insert into WFC..MEMBER_PRIVATE_CLASS_REG (MEM_NAME,MOBILE,MEMNO,EVENT_ID
        ,PEOPLE_JOIN,AMOUNT,CDT)
        values (N?, ?, ?, ?, ?, ?,GETDATE())
    ";    
    $db->execute($sql, [$name, $mobile, $memno, $eventid, $people, $amount]);

    $sql = "
        select top 1 RID from WFC..MEMBER_PRIVATE_CLASS_REG
        where MEMNO=? and EVENT_ID=?
        order by RID desc
    ";
    $event_rid = $db->getSQLValue($sql, [$memno, $eventid]);
    if ($event_rid) {
        $paypal_a = array(
            'pay_rid'=>$event_rid,
            'memno'=>$memno,
            'event_id'=>$eventid,
            'amount'=>$amount
        );  
        $result_a = array('code'=>200, 'paypal'=>$paypal_a);  
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
        exit();
    }
    else {
        $result_a = array('code'=>400, 'msg'=>'更新資料有錯誤, 請再試提交');
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
        exit();
    }


?>