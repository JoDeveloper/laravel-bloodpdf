<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F8 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = ($l0 < 32);
if ($t0) { break 1; }
$t1 = $l0 & 15;
if ($t1) { break 1; }
$t2 = __loadI32(0 + 432836);
$l1 = $t2;
$t3 = ($l1 <= $l0);
if ($t3) { break 1; }
$l2 = ($l0 + 4294967280) & 0xFFFFFFFF;
$t4 = __loadI32(0 + 432832);
$l3 = $t4;
$t5 = ($l2 < $l3);
if ($t5) { break 1; }
$t6 = __loadI32($l2 + 12);
$t7 = ($t6 !== 1110589772);
if ($t7) { break 1; }
$l4 = 32;
do {
$t8 = __loadI32($l2);
$l5 = $t8;
$t9 = ($l5 !== 4);
if ($t9) { break 1; }
$t10 = ($l2 <= $l3);
if ($t10) { break 2; }
$l2 = ($l0 + 4294967264) & 0xFFFFFFFF;
$t11 = __loadI32($l2);
$l5 = $t11;
$l4 = 48;
} while (false);
$l0 = $l5 & 4294967280;
$t12 = ($l0 > (($l1 - $l2) & 0xFFFFFFFF));
if ($t12) { break 1; }
$t13 = (($l5 & 13) !== 1);
if ($t13) { break 1; }
$t14 = ($l0 >= $l4);
if ($t14) { break 2; }
} while (false);
$l2 = 0;
} while (false);
return $l2;
}
}
