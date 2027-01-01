<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1856 {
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
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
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
$t9 = F74::run($l0, 12, 1428114609);
$l11 = $t9;
__storeI3216($l11 + 8, $l3);
__storeI32($l11 + 4, $l2);
__storeI32($l11, $l1);
$l11 = __mul32((($l7 & 0xFFFFFFFF)), 12);
$t10 = __loadI32($l0);
$l5 = $t10;
$t11 = __loadI64($l0 + 8);
$l9 = $t11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = !__ltu64($l6, $l7);
if ($t12) { break 2; }
$l8 = __add64($l7, -1);
$t13 = !__ltu64($l8, $l9);
if ($t13) { break 4; }
$l10 = ((($l5 + $l11) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$t14 = __loadI32($l10 + 8);
__storeI32($l4 + 16, $t14);
$t15 = __loadI64($l10);
__storeI64($l4 + 8, $t15);
$t16 = !__ltu64($l7, $l9);
if ($t16) { break 5; }
do {
$t17 = __loadI64($l0 + 16);
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l9);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l5);
F1857::run(($l4 + 24) & 0xFFFFFFFF, $l9, $l9, 1428114609);
$t19 = __loadI32($l4 + 24);
$l5 = $t19;
$t20 = __loadI64($l4 + 32);
$l9 = $t20;
$t21 = __loadI64($l4 + 40);
__storeI64($l0 + 16, $t21);
__storeI64($l0 + 8, $l9);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l10 = ($l5 + $l11) & 0xFFFFFFFF;
$t22 = __loadI32($l4 + 16);
__storeI32($l10 + 8, $t22);
$t23 = __loadI64($l4 + 8);
__storeI64($l10, $t23);
$l11 = ($l11 + 4294967284) & 0xFFFFFFFF;
$l7 = $l8;
continue 1;
}
} while (false);
$t24 = __loadI64($l0 + 8);
$l7 = $t24;
$t25 = !__ltu64($l6, $l7);
if ($t25) { break 4; }
$t26 = __loadI32($l0);
$l11 = $t26;
do {
$t27 = __loadI64($l0 + 16);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l7);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l11);
F1857::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l7, 1428114609);
$t29 = __loadI32($l4 + 24);
$l11 = $t29;
$t30 = __loadI64($l4 + 32);
$l7 = $t30;
$t31 = __loadI64($l4 + 40);
__storeI64($l0 + 16, $t31);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
$l11 = ($l11 + (__mul32((($l6 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
break 9;
} while (false);
F48::run(714057304, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(714057304, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(714057304, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(714057304, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l9, 1);
continue 1;
}
} while (false);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l7);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l5);
F1857::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l7, 1428114609);
$t32 = __loadI32($l4 + 24);
$l5 = $t32;
$t33 = __loadI64($l4 + 32);
$l6 = $t33;
$t34 = __loadI64($l4 + 40);
__storeI64($l0 + 16, $t34);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l11 = ($l5 + (__mul32($l10, 12))) & 0xFFFFFFFF;
} while (false);
__storeI32($l11, $l1);
__storeI3216($l11 + 8, $l3);
__storeI32($l11 + 4, $l2);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
