<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1380 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l1 + 2312);
$l4 = $t0;
$t1 = __loadI32($l0 + 3244);
$l5 = $t1;
do {
do {
$t2 = __loadI64($l1 + 2288);
$l6 = $t2;
$t3 = __loadI64($l1 + 2336);
$l7 = $t3;
$t4 = (($l6 | $l7) !== 0);
if ($t4) { break 1; }
$l7 = 0;
$t5 = ($l4 === 0);
if ($t5) { break 2; }
} while (false);
$t6 = __loadI32($l1 + 2280);
$t7 = __loadI32($l1 + 2328);
$t8 = __loadI32($l1 + 2304);
F1513::run($l0, (($l6 === 0)) ? 437376 : $t6, $l6, (($l7 === 0)) ? 437376 : $t7, $l7, (($l4 === 0)) ? 437376 : $t8, $l4, $l5);
} while (false);
do {
do {
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$t9 = ($l1 === 0);
if ($t9) { break 1; }
__storeI32($l0 + 3244, $l1);
do {
$t10 = __loadI64($l0 + 320);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
F145::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l2);
$t12 = __loadI64($l3 + 8);
$l4 = $t12;
$t13 = (($l4 & 255) !== 1);
if ($t13) { break 1; }
$l4 = __shru64($l4, 32);
$t14 = __loadI64($l0 + 264);
$t15 = !__ltu64($l4, $t14);
if ($t15) { break 3; }
$t16 = __loadI32($l0 + 256);
$l2 = ($t16 + (__mul32((($l4 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t17 = __loadI328U($l2 + 2900);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI328U($l2 + 2851);
$t20 = ($t19 === 20);
if ($t20) { break 1; }
do {
$t21 = __loadI64($l2 + 2288);
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
$t23 = __loadI64($l2 + 2336);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
$t25 = __loadI64($l2 + 2312);
$t26 = ($t25 === 0);
if ($t26) { break 2; }
} while (false);
$l8 = ($l2 + 2280) & 0xFFFFFFFF;
$t27 = __loadI64($l8 + 16);
__storeI64($l3 + 88, $t27);
$t28 = __loadI64($l8 + 8);
__storeI64($l3 + 80, $t28);
$t29 = __loadI64($l8);
__storeI64($l3 + 72, $t29);
F1512::run(($l3 + 72) & 0xFFFFFFFF);
$t30 = __loadI64($l2 + 2344);
__storeI64($l3 + 64, $t30);
$t31 = __loadI64($l2 + 2336);
__storeI64($l3 + 56, $t31);
$t32 = __loadI64($l2 + 2328);
__storeI64($l3 + 48, $t32);
F1512::run(($l3 + 48) & 0xFFFFFFFF);
$t33 = __loadI64($l2 + 2320);
__storeI64($l3 + 40, $t33);
$t34 = __loadI64($l2 + 2312);
__storeI64($l3 + 32, $t34);
$t35 = __loadI64($l2 + 2304);
__storeI64($l3 + 24, $t35);
F1512::run(($l3 + 24) & 0xFFFFFFFF);
$t36 = __loadI32($l3 + 72);
$l2 = $t36;
$t37 = __loadI64($l3 + 80);
$l4 = $t37;
$t38 = __loadI32($l3 + 48);
$l8 = $t38;
$t39 = __loadI64($l3 + 56);
$l7 = $t39;
$t40 = __loadI32($l3 + 24);
$l9 = $t40;
$t41 = __loadI64($l3 + 32);
$l6 = $t41;
F1513::run($l0, (($l4 === 0)) ? 437376 : $l2, $l4, (($l7 === 0)) ? 437376 : $l8, $l7, (($l6 === 0)) ? 437376 : $l9, $l6, $l1);
$t42 = __loadI64($l3 + 40);
F1514::run($l9, $l6, $t42);
$t43 = __loadI64($l3 + 64);
F1514::run($l8, $l7, $t43);
$t44 = __loadI64($l3 + 88);
F1514::run($l2, $l4, $t44);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F38::run(1655539833, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1655539833, 51);
throw new \RuntimeException('wasm trap: unreachable');
}
}
