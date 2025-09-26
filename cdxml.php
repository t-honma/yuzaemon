<?php
// cdxml.php
declare(strict_types=1);

// 入力 URL を検証
$url = filter_input(INPUT_GET, 'url', FILTER_VALIDATE_URL);
if (!$url) {
  http_response_code(400);
  header('Content-Type: text/plain; charset=UTF-8');
  echo "bad request: url is invalid";
  exit;
}

// HTTPS を推奨（http が来たら https に変換してみる）
if (stripos($url, 'http://') === 0) {
  $url = 'https://' . substr($url, 7);
}

// 取得（file_get_contents版）
$context = stream_context_create([
  'http' => ['timeout' => 8, 'user_agent' => 'RSSProxy/1.0'],
  'ssl'  => ['verify_peer' => true, 'verify_peer_name' => true],
]);
$xml = @file_get_contents($url, false, $context);

if ($xml === false) {
  http_response_code(502);
  header('Content-Type: text/plain; charset=UTF-8');
  echo "bad gateway: failed to fetch upstream feed";
  exit;
}

// XML をそのまま返却
header('Content-Type: application/xml; charset=UTF-8');
echo $xml;
