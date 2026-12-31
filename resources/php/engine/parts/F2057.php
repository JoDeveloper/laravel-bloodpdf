<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2057 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = F2095::run($l1, $l2, $l4);
$l7 = $t0;
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$t2 = F2055::run($l1, $l2, $l7);
$t3 = $t2 & 1;
if ($t3) { break 2; }
} while (false);
F2082::run(($l0 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t4 = __ltu64($l7, $l4);
if ($t4) { break 1; }
$t5 = __ltu64($l2, $l7);
if ($t5) { break 1; }
$l8 = ($l0 + 40) & 0xFFFFFFFF;
F2134::run($l6, ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l7, $l4));
do {
do {
$t6 = __loadI64($l6);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
$t8 = __loadI64($l6 + 8);
$l2 = $t8;
__storeI64($l3, $l7);
$t9 = __ltu64(($l2 & 9223372036854775807), 9218868437227405312);
if ($t9) { break 2; }
$t10 = __loadI64($l5 + 16);
__storeI64($l8 + 16, $t10);
__storeI328($l0 + 8, 0);
$t11 = __loadI64($l5);
__storeI64($l8, $t11);
$t12 = __loadI64($l5 + 8);
__storeI64($l8 + 8, $t12);
do {
do {
$t13 = __loadI64($l0 + 56);
$l7 = $t13;
$t14 = ($l7 > 0);
if ($t14) { break 1; }
$t15 = ($l7 !== -5764607523034234880);
if ($t15) { break 2; }
} while (false);
F179::run($l8);
} while (false);
__storeI328($l0 + 72, 7);
__storeI64($l0 + 64, $l4);
__storeI328($l0, 1);
break 4;
} while (false);
$t16 = __loadI64($l5 + 16);
__storeI64($l8 + 16, $t16);
__storeI328($l0 + 8, 0);
$t17 = __loadI64($l5);
__storeI64($l8, $t17);
$t18 = __loadI64($l5 + 8);
__storeI64($l8 + 8, $t18);
do {
do {
$t19 = __loadI64($l0 + 56);
$l7 = $t19;
$t20 = ($l7 > 0);
if ($t20) { break 1; }
$t21 = ($l7 !== -5764607523034234880);
if ($t21) { break 2; }
} while (false);
F179::run($l8);
} while (false);
__storeI328($l0 + 72, 7);
__storeI64($l0 + 64, $l4);
__storeI328($l0, 1);
break 3;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI328($l0, 0);
break 2;
} while (false);
F41::run(222625019, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
