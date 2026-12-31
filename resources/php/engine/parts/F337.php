<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F337 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 10640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI328U($l1);
$l7 = $t0;
__storeI328($l1, 0);
do {
do {
do {
do {
$t1 = ($l7 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 2000) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 1880);
$l8 = ($l1 + 3464) & 0xFFFFFFFF;
$l9 = ($l1 + 4304) & 0xFFFFFFFF;
$l10 = ($l1 + 4056) & 0xFFFFFFFF;
$l11 = ($l1 + 4728) & 0xFFFFFFFF;
F338::run(($l6 + 7288) & 0xFFFFFFFF, ($l6 + 2000) & 0xFFFFFFFF, $l8, $l9, $l10, $l11, $l5, 1);
F339::run(($l6 + 7184) & 0xFFFFFFFF, ($l6 + 7288) & 0xFFFFFFFF, ($l6 + 2000) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
$t2 = __ltu64($l3, 2);
if ($t2) { break 1; }
$t3 = __loadI64($l6 + 3784);
$l12 = $t3;
$t4 = !__ltu64($l2, $l12);
if ($t4) { break 4; }
$l3 = __add64($l3, -2);
$t5 = __loadI32($l6 + 3776);
$l7 = $t5;
do {
$t6 = __loadI64($l6 + 3792);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l6 + 10616, 0);
__storeI64($l6 + 10632, 0);
__storeI64($l6 + 10624, $l12);
__storeI32($l6 + 10616, $l7);
F340::run(($l6 + 10616) & 0xFFFFFFFF, $l12, $l12, 1187237217);
$t8 = __loadI64($l6 + 10632);
__storeI64($l6 + 3792, $t8);
$t9 = __loadI64($l6 + 10624);
__storeI64($l6 + 3784, $t9);
$t10 = __loadI32($l6 + 10616);
$l7 = $t10;
__storeI32($l6 + 3776, $l7);
} while (false);
$l7 = ($l7 + (__mul32((($l2 & 0xFFFFFFFF)), 288))) & 0xFFFFFFFF;
$t11 = __loadI64($l7 + 8);
$l2 = $t11;
$t12 = !__ltu64($l3, $l2);
if ($t12) { break 5; }
$t13 = __loadI32($l7);
$l4 = $t13;
do {
$t14 = __loadI64($l7 + 16);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l6 + 10592, 0);
__storeI64($l6 + 10608, 0);
__storeI64($l6 + 10600, $l2);
__storeI32($l6 + 10592, $l4);
F341::run(($l6 + 10592) & 0xFFFFFFFF, $l2, $l2, 1187237217);
$t16 = __loadI32($l6 + 10592);
$l4 = $t16;
__storeI32($l7, $l4);
$t17 = __loadI64($l6 + 10600);
__storeI64($l7 + 8, $t17);
$t18 = __loadI64($l6 + 10608);
__storeI64($l7 + 16, $t18);
} while (false);
do {
$l7 = ($l4 + (((($l3 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t19 = __loadI64($l7 + 16);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = __loadI6432U($l7);
F70::run($t21);
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
} while (false);
$l7 = ($l1 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 3880) & 0xFFFFFFFF, ($l6 + 7288) & 0xFFFFFFFF, 3304);
F342::run(($l6 + 3880) & 0xFFFFFFFF, ($l6 + 2000) & 0xFFFFFFFF, $l8, $l9, $l10, $l11, $l5);
__copy($__bloodpdfEngineM, ($l6 + 1896) & 0xFFFFFFFF, ($l6 + 7184) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l6 + 16) & 0xFFFFFFFF, ($l6 + 2000) & 0xFFFFFFFF, 1880);
do {
$t22 = __loadI328U($l1);
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
F343::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l7, ($l6 + 9) & 0xFFFFFFFF, 1887);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l6 + 1896) & 0xFFFFFFFF, 104);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 10640) & 0xFFFFFFFF;
return;
} while (false);
F41::run(593618608, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(593618608, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
