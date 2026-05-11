<?php define("_VALID_PHP", true);
define('_FRONTEND', true);

require_once('../includes/init.inc.php');


$privateKey = "5633w8PrjJ4adc6QHFGyvMtON4rEuZykvcm1bwdchJg";
$publicKey = "BGSqWgRNEUl4Fbvrk5WEcmQ44PapNAPfWVQqGBfvkPVcPepg6I7rovWK7DhuGZaZTBL5m6OFhh2dmnrEHwGulmA";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/fcm/send/emchVkexP70:APA91bH68f51iqDE8Kdm82t7f9YZhP9IsU_D8PA34YWS24Ib3IE2PRK87pICuNf_PxaASIIKeb1SXuQTgS657F5ivouXHaW0E1dPFFZIrfEZE3yZo7ExSNoQq4Dt64EBHaMGRSg_LLCl");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);            
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_POST, 1);
$postData = [
    'username' => 'user1',
    'password' => 'passuser1',
    'gender'   => 1,
    'body' => "test"
];
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
$headers = [
    //"Content-Length: 0",
    "Content-Type: application/json;charset=UTF-8",
    "Authorization: key={$publicKey}"
];
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);


$output = curl_exec($ch);
var_dump($output);

curl_close($ch);
