<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1961 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 104, 0);
__storeI64($l4 + 112, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 128, 0);
__storeI64($l4 + 96, 0);
__storeI64($l4 + 88, 38);
__storeI32($l4 + 84, 0);
__storeI32($l4 + 80, 273299);
$t0 = __loadI32($l1);
$l5 = $t0;
$t1 = __loadI32($l2);
$l6 = $t1;
$t2 = __loadI328U($l2 + 3);
$l2 = $t2;
$t3 = __loadI328U($l1 + 3);
$l1 = $t3;
$l7 = $l3 & 1;
$l8 = ($l7) ? $l5 : (($l1) ? $l5 : (($l2) ? $l6 : $l5));
__storeI32($l4 + 140, $l8);
$l5 = ($l7) ? $l6 : (($l2) ? $l6 : (($l1) ? $l5 : $l6));
__storeI32($l4 + 136, $l5);
F89::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
do {
do {
$t4 = ($l3 ^ 4294967295) & 1;
if ($t4) { break 1; }
F1934::run(($l4 + 104) & 0xFFFFFFFF, $l8 >> (24 & 31));
break 2;
} while (false);
F103::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 140) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 7);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, 273291);
F89::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF);
do {
do {
$t5 = (($l3 & 1) === 0);
if ($t5) { break 1; }
F1934::run(($l4 + 104) & 0xFFFFFFFF, $l5 >> (24 & 31));
break 2;
} while (false);
F103::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 9);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, 278440);
F89::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t6 = __loadI64($l4 + 128);
$l9 = $t6;
$t7 = __loadI64($l4 + 112);
$l10 = $t7;
$t8 = __loadI32($l4 + 104);
$l3 = $t8;
$t9 = __loadI64($l4 + 120);
__storeI64($l4 + 24, $t9);
__storeI32($l4 + 8, $l3);
__storeI64($l4 + 16, ($l3) ? ((__ltu64($l9, $l10)) ? $l9 : $l10) : $l10);
$t10 = F95::run($l0, ($l4 + 8) & 0xFFFFFFFF);
$l3 = $t10;
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return $l3;
}
}
