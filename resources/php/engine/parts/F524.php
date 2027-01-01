<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F524 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
do {
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t0;
$t1 = ($l3 === 1);
if ($t1) { break 1; }
do {
if (($addr = $l2 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2;
$t3 = ($l4 === 1);
if ($t3) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
$t5 = ($l5 <= (0.0));
if ($t5) { break 1; }
$t6 = ($l3 === 0);
if ($t6) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t7;
$t8 = ($l6 <= (0.0));
if ($t8) { break 2; }
$t9 = ($l4 === 0);
if ($t9) { break 2; }
$t10 = F1807::run($l1, $l2);
$t11 = $t10 & 1;
if ($t11) { break 2; }
$t12 = F1810::run($l6, $l4);
$t13 = F1810::run($l5, $l3);
$l1 = ((($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) > ($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13))) ? $l2 : $l1;
break 2;
} while (false);
$l1 = $l2;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t14);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t15);
}
}
