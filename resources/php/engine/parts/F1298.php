<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1298 {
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
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 216);
$l3 = $t0;
$l4 = __shru64($l3, 9);
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$t2 = !__ltu64($l4, $l5);
if ($t2) { break 1; }
$l6 = $l5;
break 2;
} while (false);
F414::run(($l2 + 40) & 0xFFFFFFFF, 32, (($l5 === 0)) ? 64 : 512, 1528487195);
$t3 = __loadI32($l0);
$l7 = $t3;
$t4 = __loadI32($l2 + 40);
$l8 = $t4;
$t5 = __loadI64($l2 + 48);
$l9 = $t5;
do {
$t6 = __loadI64($l0 + 16);
$l6 = $t6;
$t7 = __ltu64($l5, $l6);
if ($t7) { break 1; }
F68::run(($l2 + 24) & 0xFFFFFFFF, $l7, $l5, $l6, 24, 1528487195);
$t8 = __loadI32($l2 + 24);
$l7 = $t8;
$t9 = __loadI64($l2 + 32);
$l6 = $t9;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l7);
} while (false);
$l6 = __add64($l5, 1);
__storeI64($l0 + 8, $l6);
$l7 = ($l7 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, 0);
__storeI32($l7 + 4, 0);
__storeI32($l7, $l8);
} while (false);
do {
do {
$t10 = !__ltu64($l4, $l6);
if ($t10) { break 1; }
$t11 = __loadI32($l0);
$l7 = $t11;
$l8 = ($l4 & 0xFFFFFFFF);
do {
$t12 = __loadI64($l0 + 16);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, $l6);
__storeI32($l2 + 56, $l7);
F226::run(($l2 + 56) & 0xFFFFFFFF, $l6, $l6, 1528487195);
$t14 = __loadI32($l2 + 56);
$l7 = $t14;
__storeI32($l0, $l7);
$t15 = __loadI64($l2 + 64);
__storeI64($l0 + 8, $t15);
$t16 = __loadI64($l2 + 72);
__storeI64($l0 + 16, $t16);
} while (false);
$l7 = ($l7 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t17 = __loadI32($l7);
$l8 = $t17;
do {
$t18 = __loadI64($l7 + 8);
$l4 = $t18;
$t19 = __loadI64($l7 + 16);
$l5 = $t19;
$t20 = __ltu64($l4, $l5);
if ($t20) { break 1; }
F180::run(($l2 + 8) & 0xFFFFFFFF, $l8, $l4, $l5, 32, 4209861275);
$t21 = __loadI32($l2 + 8);
$l8 = $t21;
$t22 = __loadI64($l2 + 16);
$l5 = $t22;
__storeI64($l7, 0);
__storeI64($l7 + 16, $l5);
__storeI32($l7, $l8);
} while (false);
__storeI64($l7 + 8, __add64($l4, 1));
$l7 = ($l8 + (((($l4 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t23 = __loadI64($l1 + 24);
__storeI64($l7 + 24, $t23);
$t24 = __loadI64($l1 + 16);
__storeI64($l7 + 16, $t24);
$t25 = __loadI64($l1 + 8);
__storeI64($l7 + 8, $t25);
$t26 = __loadI64($l1);
__storeI64($l7, $t26);
$l4 = __add64($l3, 1);
$t27 = ($l4 === 0);
if ($t27) { break 2; }
__storeI64($l0 + 216, $l4);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
$s0 = ($l3 & 0xFFFFFFFF);
return $s0;
} while (false);
F41::run(764243597, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(764243597, 38);
throw new \RuntimeException('wasm trap: unreachable');
}
}
