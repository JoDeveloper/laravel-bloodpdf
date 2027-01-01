<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1007 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$t0 = F63::run(1220976, $l0);
$l2 = $t0;
$t1 = ($l2 < 4);
if ($t1) { break 1; }
F65::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$t2 = __loadI64($l1 + 24);
$l3 = $t2;
__storeI64($l1 + 72, $l3);
$t3 = __loadI64($l1 + 16);
__storeI64($l1 + 64, $t3);
$t4 = __loadI64($l1 + 8);
__storeI64($l1 + 56, $t4);
F879::run(($l1 + 32) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
do {
$t5 = ($l3 < 1);
if ($t5) { break 1; }
F64::run(($l1 + 56) & 0xFFFFFFFF);
} while (false);
$t6 = __loadI64($l1 + 48);
$l3 = $t6;
$t7 = __loadI32($l1 + 32);
$l0 = $t7;
do {
do {
do {
do {
$t8 = __loadI64($l1 + 40);
$l4 = $t8;
$l5 = __add64($l4, -1);
$t9 = __ltu64(1, $l5);
if ($t9) { break 1; }
$t10 = ($l5 & 0xFFFFFFFF);
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 2; } else { break 3; }
} while (false);
F347::run($l0, $l4, $l3);
$l3 = 0;
break 3;
} while (false);
do {
$t11 = F1005::run($l0);
$l2 = $t11 & 255;
$t12 = ($l2 === 4);
if ($t12) { break 1; }
$t13 = F1005::run(($l0 + 24) & 0xFFFFFFFF);
$l6 = $t13;
F347::run($l0, 2, $l3);
$l3 = 0;
$l0 = $l6 & 255;
$t14 = ($l0 === 4);
if ($t14) { break 5; }
$t15 = F1006::run($l2, $l0);
$l3 = ($t15 << (8 & 63)) | 1;
break 3;
} while (false);
F347::run($l0, 2, $l3);
$l3 = 0;
break 4;
} while (false);
$t16 = F63::run(1221096, $l0);
$l2 = $t16;
F347::run($l0, 1, $l3);
$l0 = (int)(($l2 < 6));
$l3 = (($l0) ? ($l2 << (8 & 63)) : 0) | $l0;
} while (false);
$l3 = $l3 & 4294967295;
break 2;
} while (false);
$l3 = ((($l2 << (8 & 31)) & 0xFFFFFFFF) | 1);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
}
}
