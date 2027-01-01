<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1857 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
$t0 = __loadI64($l1 + 152);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 144);
$l2 = ($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI32($l2 + 16);
$l6 = $t5;
$t6 = ($l6 === 0);
if ($t6) { break 1; }
$t7 = __loadI32($l2 + 12);
$l7 = $t7;
$l2 = __mul32($l7, 12);
$l8 = $l6;
$l9 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l8 === 0);
if ($t8) { break 2; }
$t9 = __loadI64($l1 + 176);
$t10 = !__ltu64($l9, $t9);
if ($t10) { break 2; }
do {
$t11 = __loadI64($l1 + 224);
$t12 = __loadI32($l1 + 168);
$t13 = __loadI32((($t12 + $l2) & 0xFFFFFFFF));
$l6 = $t13;
$t14 = !__ltu64($l6, $t11);
if ($t14) { break 1; }
$t15 = __loadI32($l1 + 216);
$t16 = F302::run(($t15 + (__mul32($l6, 24))) & 0xFFFFFFFF, $l3);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
F2006::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l9);
$t18 = __loadI32($l4 + 8);
$l1 = $t18;
$t19 = __loadI32($l4 + 12);
$l2 = $t19;
$t20 = __loadI64($l4 + 16);
$l8 = $t20;
$t21 = __loadI64($l4 + 24);
__storeI64($l0 + 24, $t21);
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 12, $l2);
__storeI32($l0 + 8, $l1);
$l5 = 1;
break 3;
} while (false);
$l8 = __add64($l8, -1);
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
