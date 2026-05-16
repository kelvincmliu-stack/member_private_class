<?php
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers:*');
    header("Access-Control-Request-Headers: *");
    define("_LIB_", '/usr/local/www/apache24/data/PHPlib');
    include_once(_LIB_.'/db/mssql_pdo.php');

    $pay_rid = empty($_POST['pay_rid'])? 0 : $_POST['pay_rid'];

    $weekdays = ['日', '一', '二', '三', '四', '五', '六'];
    $db = new mssql_pdo('LTLSQL2K1');

    // delete the record when it press refresh after submit.php
    if ($pay_rid > 0) {
        $sql = "
            delete from WFC..MEMBER_PRIVATE_CLASS_REG where RID = ?
        ";
        $db->execute($sql, [$pay_rid]);
    }

    $nextWeekForDB = date('Y/m/d', strtotime('+1 week'));
    $msg = '';
    $sql = "
        SELECT A.EVENT_ID,EVENT_DATE,EVENT_TIME,DESCRIPTION
        FROM WFC..MEMBER_PRIVATE_CLASS A
        WHERE EVENT_DATE >= ?
        AND EVENT_ID NOT IN (
            SELECT EVENT_ID from WFC..MEMBER_PRIVATE_CLASS_REG
            WHERE PAYPAL_STATUS IN ('','COMPLETED')
        )
        ORDER BY EVENT_DATE,EVENT_TIME
    ";  
    $rows = $db->fetch_all($sql, [$nextWeekForDB]);

    if($rows) {
        foreach($rows as $row) {
            $event_rows[] = array(
                'value'=>$row['EVENT_ID'],
                'text'=> sprintf("%s %s %s",dt_format($row['EVENT_DATE']),$row['EVENT_TIME'],$row['DESCRIPTION'] ), 
            );
        }
        $result_a = array('code'=>200,'msg'=>$msg,'event_options'=>$event_rows);
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
    }
    else {
        $msg = '目前沒有可報名的活動';
        $result_a = array('code'=>400,'msg'=>$msg);
        echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
    }

    function dt_format($date_str) {
        if (empty($date_str)) {
            return '';
        }
        global $weekdays;
        $date = DateTime::createFromFormat('Y/m/d', $date_str);
        // Get day of week (0=Sunday, 6=Saturday) and format it

        $weekdayIndex = (int)$date->format('w');
        $weekdayChinese = $weekdays[$weekdayIndex];

        // Format the output
        $formattedDate = $date->format('m月d') . "({$weekdayChinese})";

        return $formattedDate;
    }
?>

    
