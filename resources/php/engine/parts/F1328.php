<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1328 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 7);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, 263193);
F1005::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2, ($l3 + 8) & 0xFFFFFFFF);
do {
do {
do {
do {
$t0 = __loadI328U($l3 + 80);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 104);
__storeI64($l3 + 72, $t2);
$t3 = __loadI64($l3 + 96);
__storeI64($l3 + 64, $t3);
$t4 = __loadI64($l3 + 88);
__storeI64($l3 + 56, $t4);
F1336::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
do {
$t5 = __loadI64($l3 + 72);
$t6 = ($t5 < 1);
if ($t6) { break 1; }
F61::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
do {
do {
$t7 = __loadI64($l3 + 40);
$t8 = !__ltu64(3, $t7);
if ($t8) { break 1; }
do {
$t9 = __loadI32($l3 + 32);
$l2 = $t9;
$t10 = __loadF64((($l2 + 16) & 0xFFFFFFFF));
$l4 = $t10;
$t11 = (((int)(($l4 > (0.0)))) === 0);
if ($t11) { break 1; }
$t12 = __loadF64((($l2 + 24) & 0xFFFFFFFF));
$l5 = $t12;
$t13 = (((int)(($l5 > (0.0)))) === 0);
if ($t13) { break 3; }
$t14 = __loadF64((($l2 + 8) & 0xFFFFFFFF));
$l6 = $t14;
$t15 = __loadF64($l2);
$l7 = $t15;
do {
$t16 = __loadI64($l3 + 48);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
F70::run($l2);
} while (false);
__storeF64($l0 + 32, $l5);
__storeF64($l0 + 24, $l4);
__storeF64($l0 + 16, $l6);
__storeF64($l0 + 8, $l7);
__storeI328($l0, 1);
break 7;
} while (false);
$t18 = __loadI64($l3 + 48);
$t19 = ($t18 === 0);
if ($t19) { break 5; }
break 4;
} while (false);
$t20 = __loadI64($l3 + 48);
$t21 = ($t20 === 0);
if ($t21) { break 4; }
$t22 = __loadI32($l3 + 32);
$l2 = $t22;
break 3;
} while (false);
$t23 = __loadI64($l3 + 48);
$t24 = (((int)(($t23 === 0))) === 0);
if ($t24) { break 2; }
break 3;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F70::run($l2);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
