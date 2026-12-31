<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1361 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F844::run(($l2 + 64) & 0xFFFFFFFF, $l0, $l1);
$l3 = ($l1 & 0xFFFFFFFF);
$t0 = F1298::run($l0, ($l2 + 64) & 0xFFFFFFFF);
$l4 = $t0;
do {
$t1 = __loadI64($l0 + 104);
$l1 = $t1;
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 96);
$l5 = $t3;
F881::run(($l2 + 48) & 0xFFFFFFFF, $l5, $l1, $l3);
$t4 = __loadI64($l2 + 48);
$l6 = $t4;
$t5 = (($l6 & 255) !== 1);
if ($t5) { break 1; }
$l7 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t6 = __loadI64($l2 + 56);
$l8 = ($t6 & 0xFFFFFFFF);
do {
$t7 = __loadI64($l0 + 112);
$l6 = $t7;
$t8 = __ltu64($l1, $l6);
if ($t8) { break 1; }
F68::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l1, $l6, 12, 931853697);
$t9 = __loadI32($l2 + 32);
$l5 = $t9;
$t10 = __loadI64($l2 + 40);
$l6 = $t10;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l6);
__storeI32($l0 + 96, $l5);
} while (false);
__storeI64($l0 + 104, __add64($l1, 1));
$l5 = ($l5 + (__mul32((($l1 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
__storeI3216($l5 + 8, $l8);
__storeI32($l5 + 4, $l7);
__storeI32($l5, $l4);
} while (false);
do {
$t11 = __loadI64($l0 + 152);
$l1 = $t11;
$t12 = ($l1 === 0);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 144);
$l5 = $t13;
F881::run(($l2 + 16) & 0xFFFFFFFF, $l5, $l1, $l3);
$t14 = __loadI64($l2 + 16);
$l6 = $t14;
$t15 = (($l6 & 255) !== 1);
if ($t15) { break 1; }
$l3 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t16 = __loadI64($l2 + 24);
$l7 = ($t16 & 0xFFFFFFFF);
do {
$t17 = __loadI64($l0 + 160);
$l6 = $t17;
$t18 = __ltu64($l1, $l6);
if ($t18) { break 1; }
F68::run($l2, $l5, $l1, $l6, 12, 931853697);
$t19 = __loadI32($l2);
$l5 = $t19;
$t20 = __loadI64($l2 + 8);
$l6 = $t20;
__storeI64($l0 + 144, 0);
__storeI64($l0 + 160, $l6);
__storeI32($l0 + 144, $l5);
} while (false);
__storeI64($l0 + 152, __add64($l1, 1));
$l0 = ($l5 + (__mul32((($l1 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
__storeI3216($l0 + 8, $l7);
__storeI32($l0 + 4, $l3);
__storeI32($l0, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return $l4;
}
}
