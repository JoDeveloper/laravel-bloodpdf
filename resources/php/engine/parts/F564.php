<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F564 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 152, 0);
__storeI64($l2 + 144, 7);
__storeI32($l2 + 140, 0);
__storeI32($l2 + 136, 262917);
F297::run(($l2 + 80) & 0xFFFFFFFF, $l1, ($l2 + 136) & 0xFFFFFFFF);
$t0 = F302::run(($l2 + 80) & 0xFFFFFFFF, 1.0);
$l3 = $t0;
do {
$t1 = __loadI328U($l2 + 80);
$t2 = ($t1 < 2);
if ($t2) { break 1; }
F292::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (((int)(($l3 < (1.0)))) === 0);
if ($t3) { break 1; }
__storeI64($l2 + 176, 0);
__storeI64($l2 + 168, 10);
__storeI32($l2 + 164, 0);
__storeI32($l2 + 160, 302959);
F303::run(($l2 + 32) & 0xFFFFFFFF, (($l3 < (0.0))) ? (0.0) : $l3);
$t4 = __loadI64($l2 + 48);
$l4 = $t4;
__storeI64($l2 + 72, $l4);
$t5 = __loadI64($l2 + 40);
__storeI64($l2 + 64, $t5);
$t6 = __loadI64($l2 + 32);
__storeI64($l2 + 56, $t6);
F300::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF);
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F61::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$t8 = __loadI64($l2 + 168);
$l4 = $t8;
do {
do {
$t9 = __loadI64($l2 + 176);
$l5 = $t9;
$t10 = ($l5 < 1);
if ($t10) { break 1; }
$t11 = !__ltu64($l4, $l5);
if ($t11) { break 1; }
$t12 = __loadI32($l2 + 160);
__storeI328((($t12 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l2 + 168, __add64($l4, 1));
F89::run($l0, ($l2 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 200, $l5);
__storeI64($l2 + 192, $l4);
$t13 = __loadI64($l2 + 160);
__storeI64($l2 + 184, $t13);
F301::run(($l2 + 8) & 0xFFFFFFFF, (($l2 + 184) & 0xFFFFFFFF), 303938, 1, 4122274715);
$t14 = __loadI64($l2 + 24);
$l4 = $t14;
__storeI64($l2 + 176, $l4);
$t15 = __loadI64($l2 + 8);
__storeI64($l2 + 160, $t15);
$t16 = __loadI64($l2 + 16);
__storeI64($l2 + 168, $t16);
F89::run($l0, ($l2 + 160) & 0xFFFFFFFF);
$t17 = ($l4 < 1);
if ($t17) { break 2; }
} while (false);
F61::run(($l2 + 160) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 208) & 0xFFFFFFFF;
}
}
