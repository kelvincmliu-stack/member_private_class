<?php

header("Access-Control-Allow-Origin: *");

define("_LIB_", '/usr/local/www/apache24/data/PHPlib');
include(_LIB_.'/db/mysql_pdo.php');

$db_my = new mysql_pdo('WF_MYSQL');
$district = isset($_POST['district'] ) ? $_POST['district'] :'';

switch ($district) { 
  case 3:
    $district = '3,4';
    break;
  case 4:
    $district = '5';
    break;
  case 5:
    $district = '6';
    break;
} 
// $sql="select b.country_id value,b.name text
//       from db_mickeyform.tb_mickeyform_country a
//       , db_mickeyform.tb_mickeyform_country_desc b 
//       where a.id=b.country_id 
//       and b.language_id='2'
//       and a.disabled='0'
//       and a.country_group_id=?
// ";
// $rows = $db_my->fetch_all($sql, array($district_code));
$sql="select b.country_id value,b.name text
      from db_mickeyform.tb_mickeyform_country a
      , db_mickeyform.tb_mickeyform_country_desc b 
      where a.id=b.country_id 
      and b.language_id='2'
      and a.disabled='0'
      and a.country_group_id='$district'
";

$rows = $db_my->fetch_all($sql);

if ($rows) {
  $result_a = array('result'=>1, "data"=>$rows);
}
else {
  $result_a = array('result'=>0, 'msg'=>"No Data");
}

echo json_encode($result_a, JSON_UNESCAPED_UNICODE);
?>