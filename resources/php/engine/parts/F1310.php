<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1310 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 2);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI32($l1 + 8);
$l5 = $t3;
$t4 = __loadI64($l1 + 24);
$l4 = $t4;
__storeI64($l2 + 224, 0);
__storeI64($l2 + 232, 0);
do {
do {
do {
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l1 = ($l6) ? (($l1 + 8) & 0xFFFFFFFF) : $l5;
$l3 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l3;
$t5 = F2058::run($l1, $l3, 0, ($l2 + 232) & 0xFFFFFFFF);
$l7 = $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$t7 = __loadI64($l2 + 232);
$l4 = $t7;
break 2;
} while (false);
F2059::run(($l2 + 144) & 0xFFFFFFFF, $l1, $l3, ($l2 + 224) & 0xFFFFFFFF);
$t8 = __loadI64($l2 + 152);
$l4 = $t8;
$t9 = __loadI328U($l2 + 144);
$t10 = $t9;
if ($t10) { break 2; }
$t11 = __loadI64($l2 + 224);
$l7 = $t11;
} while (false);
F290::run(($l2 + 144) & 0xFFFFFFFF, $l1, $l3, $l7);
$t12 = __loadI328U($l2 + 144);
$t13 = $t12;
if ($t13) { break 2; }
$l3 = 1;
break 4;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 64);
break 2;
} while (false);
$t14 = __loadI64($l2 + 152);
$l4 = $t14;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 64);
} while (false);
__storeI64($l2 + 72, $l4);
__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 64);
F295::run(($l2 + 72) & 0xFFFFFFFF);
$l3 = 0;
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
