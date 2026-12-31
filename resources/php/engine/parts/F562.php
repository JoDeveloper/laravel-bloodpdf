<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F562 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 176, 0);
__storeI64($l3 + 168, 4);
__storeI32($l3 + 164, 0);
__storeI32($l3 + 160, 268297);
F297::run(($l3 + 104) & 0xFFFFFFFF, $l1, ($l3 + 160) & 0xFFFFFFFF);
F298::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l3 + 72);
$l4 = $t0;
__storeI64($l3 + 224, $l4);
$t1 = __loadI64($l3 + 64);
__storeI64($l3 + 216, $t1);
$t2 = __loadI64($l3 + 56);
__storeI64($l3 + 208, $t2);
do {
$t3 = __loadI328U($l3 + 104);
$t4 = ($t3 < 2);
if ($t4) { break 1; }
F292::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 200, 0);
__storeI64($l3 + 192, 7);
__storeI32($l3 + 188, 0);
__storeI32($l3 + 184, 303353);
F299::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$t5 = __loadI64($l3 + 48);
$l5 = $t5;
__storeI64($l3 + 96, $l5);
$t6 = __loadI64($l3 + 40);
__storeI64($l3 + 88, $t6);
$t7 = __loadI64($l3 + 32);
__storeI64($l3 + 80, $t7);
do {
$t8 = ($l4 < 1);
if ($t8) { break 1; }
F61::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
F300::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F61::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
$t10 = __loadI64($l3 + 192);
$l4 = $t10;
do {
do {
do {
$t11 = __loadI64($l3 + 200);
$l5 = $t11;
$t12 = ($l5 < 1);
if ($t12) { break 1; }
$t13 = !__ltu64($l4, $l5);
if ($t13) { break 1; }
$t14 = __loadI32($l3 + 184);
__storeI328((($t14 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 34);
__storeI64($l3 + 192, __add64($l4, 1));
F89::run($l0, ($l3 + 184) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 248, $l5);
__storeI64($l3 + 240, $l4);
$t15 = __loadI64($l3 + 184);
__storeI64($l3 + 232, $t15);
F301::run(($l3 + 8) & 0xFFFFFFFF, (($l3 + 232) & 0xFFFFFFFF), 303938, 1, 554770247);
$t16 = __loadI64($l3 + 24);
$l4 = $t16;
__storeI64($l3 + 200, $l4);
$t17 = __loadI64($l3 + 8);
__storeI64($l3 + 184, $t17);
$t18 = __loadI64($l3 + 16);
__storeI64($l3 + 192, $t18);
F89::run($l0, ($l3 + 184) & 0xFFFFFFFF);
$t19 = ($l4 < 1);
if ($t19) { break 2; }
} while (false);
F61::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 256) & 0xFFFFFFFF;
}
}
