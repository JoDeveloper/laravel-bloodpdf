<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F717 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 104) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 120);
$l3 = $t0;
__storeI64($l2 + 216, $l3);
$t1 = __loadI64($l2 + 112);
$l4 = $t1;
__storeI64($l2 + 208, $l4);
$t2 = __loadI32($l2 + 108);
__storeI32($l2 + 204, $t2);
$t3 = __loadI32($l2 + 104);
$l5 = $t3;
__storeI32($l2 + 200, $l5);
do {
do {
do {
$l6 = __shru64($l3, 56);
$l1 = (int)(($l3 < -6917529027641081856));
$t4 = __ltu64((($l1) ? ($l6 & 30) : $l4), 2);
if ($t4) { break 1; }
$l5 = ($l1) ? (($l2 + 200) & 0xFFFFFFFF) : $l5;
$l4 = ($l1) ? ($l6 & 31) : $l4;
$t5 = __loadI328U((((($l5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l1 = $t5;
do {
do {
$t6 = __loadI328U($l5);
$l7 = $t6;
$t7 = ($l7 !== 34);
if ($t7) { break 1; }
$t8 = (($l1 & 255) === 34);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = ($l7 !== 39);
if ($t9) { break 2; }
$t10 = (($l1 & 255) !== 39);
if ($t10) { break 2; }
} while (false);
__storeI32($l2 + 132, 0);
__storeI32($l2 + 128, $l5);
__storeI64($l2 + 144, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI64($l2 + 136, $l4);
F308::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, 1, __add64($l4, -1), 1, 1305917149);
$t11 = __loadI64($l2 + 72);
__storeI64($l2 + 192, $t11);
$t12 = __loadI64($l2 + 64);
__storeI64($l2 + 184, $t12);
$t13 = __loadI64($l2 + 56);
__storeI64($l2 + 176, $t13);
F59::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$t14 = __loadI64($l2 + 48);
$l3 = $t14;
__storeI64($l2 + 168, $l3);
$t15 = __loadI64($l2 + 40);
__storeI64($l2 + 160, $t15);
$t16 = __loadI64($l2 + 32);
__storeI64($l2 + 152, $t16);
do {
$t17 = __loadI64($l2 + 216);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F61::run(($l2 + 200) & 0xFFFFFFFF);
} while (false);
F1915::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
$t19 = __loadI64($l2 + 24);
$l4 = $t19;
$t20 = __loadI64($l2 + 16);
$l6 = $t20;
$t21 = __loadI32($l2 + 8);
$l1 = $t21;
$t22 = ($l3 < 1);
if ($t22) { break 3; }
$l5 = ($l2 + 152) & 0xFFFFFFFF;
break 2;
} while (false);
F1915::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 200) & 0xFFFFFFFF);
$t23 = __loadI64($l2 + 96);
$l4 = $t23;
$t24 = __loadI64($l2 + 88);
$l6 = $t24;
$t25 = __loadI32($l2 + 80);
$l1 = $t25;
$t26 = ($l3 < 1);
if ($t26) { break 2; }
$l5 = ($l2 + 200) & 0xFFFFFFFF;
} while (false);
F61::run($l5);
} while (false);
__storeI32($l0, $l1);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
