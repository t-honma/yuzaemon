<?php
require_once 'rss_fetch.inc';
require_once 'code_table.ucs2jis';
require_once 'jcode.php';
$url = 'http://blogs.yahoo.co.jp/kahonda35/rss.xml';
$rss = fetch_rss($url);
$title = $rss->channel["title"];
$title = JcodeConvert($title, 4, 2);
$link = $rss->channel["link"];
echo '<h2><a href="'.$link.'">'.$title.'</a></h2>
<dl>';

// 記事を配列に代入
// $entry[][0] … UNIX TIME
// $entry[][1] … 日付＋曜日
// $entry[][2] … 記事タイトル＆リンク
for ($i = 0; $i < count($rss->items); $i++) {
	$title = JcodeConvert($rss->items[$i]["title"], 4, 2);
	$link = '<a href="'.$rss->items[$i]["link"].'">'.$title.'</a>';
	$unix_time = strtotime(substr($rss->items[$i]["dc"]["date"], 0 ,10).' '.substr($rss->items[$i]["dc"]["date"], 11 ,8));
	$itemday = date("n/j", $unix_time);
	$mday = date("w", $unix_time);
	$youbi = array(0 => '(日)', 1 => '(月)', 2 => '(火)', 3 => '(水)', 4 => '(木)', 5 => '(金)', 6 => '(土)');
	$entry[$i] = array($unix_time, $itemday.$youbi[$mday], $link);
}

// 24時間（24*60*60秒）以内の記事を出力
for ($a = 0; $a < count($entry); $a++) {
	$difference = time() - $entry[$a][0];
	if ($difference < 24*60*60) {
		output_list($a);
	} else {
		break;
	}
}

echo '
</dl>';

//---------------------------------------------------------------------
//---------------------------------------------------------------------

// 直前の記事と日付が同じなら記事タイトルだけ出力する関数
function output_list($number) {
	global $entry;
	$before = $number - "1";
	if ($number >= 1 && $entry[$number][1] == $entry[$before][1]) {
		echo '
	<dd>'.$entry{$number}[2].'</dd>';
	} else {
		echo '
	<dt>'.$entry{$number}[1].'</dt>
	<dd>'.$entry{$number}[2].'</dd>';
	}
}
?>