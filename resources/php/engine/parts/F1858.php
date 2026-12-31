<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1858 {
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
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l0);
$l5 = $t0;
$l6 = 0;
$t1 = __loadI64($l0 + 8);
$l7 = $t1;
$l8 = $l7;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t2 = !__ltu64($l6, $l8);
if ($t2) { break 1; }
$l9 = __add64((__shru64((__sub64($l8, $l6)), 1)), $l6);
$t3 = !__ltu64($l9, $l7);
if ($t3) { break 2; }
do {
$l10 = ($l9 & 0xFFFFFFFF);
$t4 = __loadI32((($l5 + (__mul32($l10, 12))) & 0xFFFFFFFF));
$l11 = $t4;
$t5 = ($l1 >= $l11);
if ($t5) { break 1; }
$l8 = $l9;
continue 8;
} while (false);
$t6 = ($l1 > $l11);
if ($t6) { break 6; }
$t7 = __loadI64($l0 + 16);
$t8 = ($t7 === 0);
if ($t8) { break 8; }
break 9;
} while (false);
do {
$t9 = __loadI64($l0 + 16);
$l9 = $t9;
$t10 = __ltu64($l7, $l9);
if ($t10) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l7, $l9, 12, 1428114609);
$t11 = __loadI32($l4 + 8);
$l5 = $t11;
$t12 = __loadI64($l4 + 16);
$l9 = $t12;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l5);
} while (false);
$l9 = __add64($l7, 1);
__storeI64($l0 + 8, $l9);
$l11 = __mul32((($l7 & 0xFFFFFFFF)), 12);
$l5 = ($l5 + $l11) & 0xFFFFFFFF;
__storeI3216($l5 + 8, $l3);
__storeI32($l5 + 4, $l2);
__storeI32($l5, $l1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !__ltu64($l6, $l7);
if ($t13) { break 2; }
$l8 = __add64($l7, -1);
$t14 = !__ltu64($l8, $l9);
if ($t14) { break 4; }
$t15 = __loadI32($l0);
$l5 = $t15;
$l10 = ((($l5 + $l11) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t16 = __loadI64($l10);
__storeI64($l4 + 24, $t16);
$t17 = __loadI32($l10 + 8);
__storeI32($l4 + 32, $t17);
$t18 = !__ltu64($l7, $l9);
if ($t18) { break 5; }
do {
$t19 = __loadI64($l0 + 16);
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l4 + 64, 0);
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, $l9);
__storeI32($l4 + 64, $l5);
F1939::run(($l4 + 64) & 0xFFFFFFFF, $l9, $l9, 1428114609);
$t21 = __loadI64($l4 + 72);
$l9 = $t21;
__storeI64($l0 + 8, $l9);
$t22 = __loadI32($l4 + 64);
$l5 = $t22;
__storeI32($l0, $l5);
$t23 = __loadI64($l4 + 80);
__storeI64($l0 + 16, $t23);
} while (false);
$l5 = ($l5 + $l11) & 0xFFFFFFFF;
$t24 = __loadI32($l4 + 32);
__storeI32($l5 + 8, $t24);
$t25 = __loadI64($l4 + 24);
__storeI64($l5, $t25);
$l11 = ($l11 + 4294967284) & 0xFFFFFFFF;
$l7 = $l8;
continue 1;
}
} while (false);
$t26 = !__ltu64($l6, $l9);
if ($t26) { break 4; }
$t27 = __loadI32($l0);
$l11 = $t27;
do {
$t28 = __loadI64($l0 + 16);
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, $l9);
__storeI32($l4 + 40, $l11);
F1939::run(($l4 + 40) & 0xFFFFFFFF, $l9, $l9, 1428114609);
$t30 = __loadI32($l4 + 40);
$l11 = $t30;
__storeI32($l0, $l11);
$t31 = __loadI64($l4 + 48);
__storeI64($l0 + 8, $t31);
$t32 = __loadI64($l4 + 56);
__storeI64($l0 + 16, $t32);
} while (false);
$l11 = ($l11 + (__mul32((($l6 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
break 9;
} while (false);
F41::run(714057304, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(714057304, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(714057304, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(714057304, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l9, 1);
continue 1;
}
} while (false);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l7);
__storeI32($l4 + 88, $l5);
F1939::run(($l4 + 88) & 0xFFFFFFFF, $l7, $l7, 1428114609);
$t33 = __loadI32($l4 + 88);
$l5 = $t33;
__storeI32($l0, $l5);
$t34 = __loadI64($l4 + 96);
__storeI64($l0 + 8, $t34);
$t35 = __loadI64($l4 + 104);
__storeI64($l0 + 16, $t35);
} while (false);
$l11 = ($l5 + (__mul32($l10, 12))) & 0xFFFFFFFF;
} while (false);
__storeI32($l11, $l1);
__storeI3216($l11 + 8, $l3);
__storeI32($l11 + 4, $l2);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
