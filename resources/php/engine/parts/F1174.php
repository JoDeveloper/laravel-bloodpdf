<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1174 {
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
$t0 = __loadI32($l0 + 3596);
$l4 = $t0;
do {
do {
$t1 = __loadI64((($l1 + 2392) & 0xFFFFFFFF));
$l5 = $t1;
$t2 = __loadI64((($l1 + 2440) & 0xFFFFFFFF));
$l6 = $t2;
$t3 = (($l5 | $l6) !== 0);
if ($t3) { break 1; }
$l6 = 0;
$t4 = __loadI64((($l1 + 2416) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
$t6 = __loadI32($l1 + 2384);
$t7 = __loadI32($l1 + 2432);
$t8 = __loadI32($l1 + 2408);
$t9 = __loadI64($l1 + 2416);
$l7 = $t9;
F886::run($l0, (($l5 === 0)) ? 1298624 : $t6, $l5, (($l6 === 0)) ? 1298624 : $t7, $l6, (($l7 === 0)) ? 1298624 : $t8, $l7, $l4);
} while (false);
do {
do {
$l1 = ($l4 + 1) & 0xFFFFFFFF;
$t10 = ($l1 === 0);
if ($t10) { break 1; }
__storeI32($l0 + 3596, $l1);
do {
$t11 = __loadI64($l0 + 576);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F824::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l2);
$t13 = __loadI64($l3 + 8);
$l6 = $t13;
$t14 = (($l6 & 255) !== 1);
if ($t14) { break 1; }
$l6 = __shru64($l6, 32);
$t15 = __loadI64($l0 + 264);
$t16 = !__ltu64($l6, $t15);
if ($t16) { break 3; }
$t17 = __loadI32($l0 + 256);
$l2 = ($t17 + (__mul32((($l6 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t18 = __loadI328U($l2 + 3086);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI328U($l2 + 3035);
$t21 = ($t20 === 20);
if ($t21) { break 1; }
do {
$t22 = __loadI64((($l2 + 2392) & 0xFFFFFFFF));
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
$t24 = __loadI64((($l2 + 2440) & 0xFFFFFFFF));
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
$t26 = __loadI64((($l2 + 2416) & 0xFFFFFFFF));
$t27 = ($t26 === 0);
if ($t27) { break 2; }
} while (false);
$l8 = ($l2 + 2384) & 0xFFFFFFFF;
$t28 = __loadI64($l8 + 16);
__storeI64($l3 + 88, $t28);
$t29 = __loadI64($l8 + 8);
__storeI64($l3 + 80, $t29);
$t30 = __loadI64($l8);
__storeI64($l3 + 72, $t30);
F1343::run(($l3 + 72) & 0xFFFFFFFF);
$t31 = __loadI64($l2 + 2448);
__storeI64($l3 + 64, $t31);
$t32 = __loadI64($l2 + 2440);
__storeI64($l3 + 56, $t32);
$t33 = __loadI64($l2 + 2432);
__storeI64($l3 + 48, $t33);
F1343::run(($l3 + 48) & 0xFFFFFFFF);
$t34 = __loadI64($l2 + 2424);
__storeI64($l3 + 40, $t34);
$t35 = __loadI64($l2 + 2416);
__storeI64($l3 + 32, $t35);
$t36 = __loadI64($l2 + 2408);
__storeI64($l3 + 24, $t36);
F1343::run(($l3 + 24) & 0xFFFFFFFF);
$t37 = __loadI32($l3 + 72);
$l2 = $t37;
$t38 = __loadI64($l3 + 80);
$l6 = $t38;
$t39 = __loadI32($l3 + 48);
$l8 = $t39;
$t40 = __loadI64($l3 + 56);
$l5 = $t40;
$t41 = __loadI32($l3 + 24);
$l9 = $t41;
$t42 = __loadI64($l3 + 32);
$l7 = $t42;
F886::run($l0, (($l6 === 0)) ? 1298624 : $l2, $l6, (($l5 === 0)) ? 1298624 : $l8, $l5, (($l7 === 0)) ? 1298624 : $l9, $l7, $l1);
$t43 = __loadI64($l3 + 40);
F1024::run($l9, $l7, $t43);
$t44 = __loadI64($l3 + 64);
F1024::run($l8, $l5, $t44);
$t45 = __loadI64($l3 + 88);
F1024::run($l2, $l6, $t45);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F45::run(1655539833, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1655539833, 51);
throw new \RuntimeException('wasm trap: unreachable');
}
}
