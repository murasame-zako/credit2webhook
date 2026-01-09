<?php
// 编辑这里
$webhook_url = "https://hookshot.example.com/webhook/token";


header('Content-Type: application/json; charset=utf-8');

if (!filter_var($webhook_url, FILTER_VALIDATE_URL)) {
    die(json_encode(['error' => 'invalid webhook_url']));
}


if (!isset($_GET["name"]) || !isset($_GET["money"]) || !isset($_GET["trade_no"]) || !isset($_GET["out_trade_no"])) {
    die(json_encode(['error' => 'params too less']));
}

$body = "新的LDC收款,项目:" . htmlspecialchars($_GET["name"]) . ",收入:" . htmlspecialchars($_GET["money"]) . ",编号:" . htmlspecialchars($_GET["trade_no"]) . ",业务单号:" . htmlspecialchars($_GET["out_trade_no"]);

$body_html = "<strong>新的LDC收款</strong><br>项目: " . htmlspecialchars($_GET["name"]) . "<br>收入: " . htmlspecialchars($_GET["money"]) . "<br>编号: " . htmlspecialchars($_GET["trade_no"]) . "<br>业务单号: " . htmlspecialchars($_GET["out_trade_no"]);

$json_body = json_encode(
    array(
        "text" => $body,
        "html" => $body_html
    )
);


$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $webhook_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_body);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_exec($ch);
if (curl_errno($ch)) {
    die(json_encode(['error' => 'failed to send webhook,please try again']));
}
curl_close($ch);

http_response_code(200);
echo "success";