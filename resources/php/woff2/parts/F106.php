<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F106 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
$l3 = 0;
$l2 = 1192548;
do {
$t0 = __loadI32($l0 + 4);
$t1 = ($l1 >= $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 12);
$l3 = $t2;
$t3 = __loadI32($l0);
$t4 = __loadI32((($t3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t4;
$t5 = ($l3 < $l1);
if ($t5) { break 1; }
$t6 = ((($l3 - $l1) & 0xFFFFFFFF) < 1080);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 8);
$l2 = ($t7 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
return $l2;
}
}
