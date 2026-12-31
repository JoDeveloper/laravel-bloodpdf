<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1138 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 448);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
F146::run(($l2 + 8) & 0xFFFFFFFF, $l0, $l1);
$t2 = __loadI64($l2 + 8);
$l3 = $t2;
$t3 = (($l3 & 255) !== 1);
if ($t3) { break 1; }
$l3 = __shru64($l3, 32);
$t4 = __loadI64($l0 + 264);
$t5 = !__ltu64($l3, $t4);
if ($t5) { break 2; }
$t6 = __loadI32($l0 + 256);
$l1 = ($t6 + (__mul32((($l3 & 0xFFFFFFFF)), 2936))) & 0xFFFFFFFF;
$t7 = __loadI328U($l1 + 2900);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI328U($l1 + 2851);
$t10 = ($t9 === 20);
if ($t10) { break 1; }
do {
$t11 = __loadI64((($l1 + 2288) & 0xFFFFFFFF));
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
$t13 = __loadI64((($l1 + 2336) & 0xFFFFFFFF));
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
$t15 = __loadI64((($l1 + 2312) & 0xFFFFFFFF));
$t16 = ($t15 === 0);
if ($t16) { break 2; }
} while (false);
$l4 = ($l1 + 2280) & 0xFFFFFFFF;
$t17 = __loadI64($l4 + 16);
__storeI64($l2 + 88, $t17);
$t18 = __loadI64($l4 + 8);
__storeI64($l2 + 80, $t18);
$t19 = __loadI64($l4);
__storeI64($l2 + 72, $t19);
F1512::run(($l2 + 72) & 0xFFFFFFFF);
$t20 = __loadI64($l1 + 2344);
__storeI64($l2 + 64, $t20);
$t21 = __loadI64($l1 + 2336);
__storeI64($l2 + 56, $t21);
$t22 = __loadI64($l1 + 2328);
__storeI64($l2 + 48, $t22);
F1512::run(($l2 + 48) & 0xFFFFFFFF);
$t23 = __loadI64($l1 + 2320);
__storeI64($l2 + 40, $t23);
$t24 = __loadI64($l1 + 2312);
__storeI64($l2 + 32, $t24);
$t25 = __loadI64($l1 + 2304);
__storeI64($l2 + 24, $t25);
F1512::run(($l2 + 24) & 0xFFFFFFFF);
$t26 = __loadI32($l2 + 72);
$l1 = $t26;
$t27 = __loadI64($l2 + 80);
$l3 = $t27;
$t28 = __loadI32($l2 + 48);
$l4 = $t28;
$t29 = __loadI64($l2 + 56);
$l5 = $t29;
$t30 = __loadI32($l2 + 24);
$l6 = $t30;
$t31 = __loadI64($l2 + 32);
$l7 = $t31;
$t32 = __loadI32($l0 + 3244);
F1513::run($l0, (($l3 === 0)) ? 437376 : $l1, $l3, (($l5 === 0)) ? 437376 : $l4, $l5, (($l7 === 0)) ? 437376 : $l6, $l7, $t32);
$t33 = __loadI64($l2 + 40);
F1514::run($l6, $l7, $t33);
$t34 = __loadI64($l2 + 64);
F1514::run($l4, $l5, $t34);
$t35 = __loadI64($l2 + 88);
F1514::run($l1, $l3, $t35);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
F41::run(977780012, 13);
throw new \RuntimeException('wasm trap: unreachable');
}
}
