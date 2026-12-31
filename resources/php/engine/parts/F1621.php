<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1621 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 120, 0);
__storeI64($l1 + 112, 36);
__storeI32($l1 + 108, 0);
__storeI32($l1 + 104, 282625);
do {
do {
do {
$t0 = F58::run(($l1 + 104) & 0xFFFFFFFF, $l0);
$l2 = $t0;
$t1 = ($l2 < 4);
if ($t1) { break 1; }
F59::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$t2 = __loadI64($l1 + 24);
$l3 = $t2;
__storeI64($l1 + 96, $l3);
$t3 = __loadI64($l1 + 16);
__storeI64($l1 + 88, $t3);
$t4 = __loadI64($l1 + 8);
__storeI64($l1 + 80, $t4);
F64::run(($l1 + 32) & 0xFFFFFFFF, ($l1 + 80) & 0xFFFFFFFF);
do {
$t5 = ($l3 < 1);
if ($t5) { break 1; }
F61::run(($l1 + 80) & 0xFFFFFFFF);
} while (false);
$t6 = __loadI64($l1 + 48);
$l4 = $t6;
$t7 = __loadI32($l1 + 32);
$l0 = $t7;
do {
do {
$t8 = __loadI64($l1 + 40);
$l5 = $t8;
$l3 = __add64($l5, -1);
$t9 = __ltu64(1, $l3);
if ($t9) { break 1; }
$t10 = ($l3 & 0xFFFFFFFF);
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 2; } else { break 4; }
} while (false);
F69::run($l0, $l5, $l4);
$l3 = 0;
break 4;
} while (false);
do {
$t11 = F1410::run($l0);
$l2 = $t11 & 255;
$t12 = ($l2 === 4);
if ($t12) { break 1; }
$t13 = F1410::run(($l0 + 24) & 0xFFFFFFFF);
$l6 = $t13;
F69::run($l0, 2, $l4);
$l3 = 0;
$l0 = $l6 & 255;
$t14 = ($l0 === 4);
if ($t14) { break 4; }
$t15 = F1405::run($l2, $l0);
$l3 = ($t15 << (8 & 63)) | 1;
break 4;
} while (false);
F69::run($l0, 2, $l4);
$l3 = 0;
break 3;
} while (false);
$l3 = ((($l2 << (8 & 31)) & 0xFFFFFFFF) | 1);
break 2;
} while (false);
$l3 = 0;
__storeI64($l1 + 72, 0);
__storeI64($l1 + 64, 48);
__storeI32($l1 + 60, 0);
__storeI32($l1 + 56, 297831);
$t16 = F58::run(($l1 + 56) & 0xFFFFFFFF, $l0);
$l2 = $t16;
F69::run($l0, 1, $l4);
$t17 = ($l2 >= 6);
if ($t17) { break 1; }
$l3 = ((($l2 << (8 & 31)) & 0xFFFFFFFF) | 1);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 128) & 0xFFFFFFFF;
return $l3;
}
}
