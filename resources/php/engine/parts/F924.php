<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F924 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t1;
$l8 = (__ltu64($l3, $l7)) ? $l7 : $l3;
$l5 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$t2 = __loadI32($l2);
$l6 = ($l6) ? $l2 : $t2;
$l9 = ($l3 & 0xFFFFFFFF);
$l2 = ($l6 + $l9) & 0xFFFFFFFF;
$l10 = -3750763034362895579;
do {
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === $l5);
if ($t3) { break 2; }
$t4 = ($l3 === $l8);
if ($t4) { break 3; }
$l5 = __add64($l5, -1);
$l8 = __add64($l8, -1);
$t5 = __loadI648U($l2);
$l10 = __mul64(($l10 ^ $t5), 1099511628211);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l5 = __shru64($l10, 32);
$l11 = (($l5 === 0)) ? 1 : (($l5 & 0xFFFFFFFF));
$l12 = $l10 & 16383;
$t6 = __loadI64((($l1 + 1272) & 0xFFFFFFFF));
$l13 = $t6;
$t7 = ($l13 === 0);
if ($t7) { break 7; }
$l14 = __sub64($l4, $l3);
$t8 = __ltu64($l4, $l14);
if ($t8) { break 2; }
$l5 = __sub64($l7, $l3);
$l15 = (__ltu64($l7, $l5)) ? 0 : $l5;
$l16 = ($l6 + $l9) & 0xFFFFFFFF;
$t9 = __loadI32($l1 + 1264);
$l17 = $t9;
$l18 = ($l14 & 0xFFFFFFFF);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l4 === 8);
if ($t10) { break 2; }
$l7 = (__add64($l4, $l10)) & 16383;
$l5 = __mul64($l7, 3);
$t11 = !__ltu64($l5, $l13);
if ($t11) { break 5; }
do {
$t12 = __loadI32((($l17 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t12;
$t13 = $l2;
if ($t13) { break 1; }
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
break 11;
} while (false);
$l5 = __add64($l5, 1);
$t14 = !__ltu64($l5, $l13);
if ($t14) { break 6; }
$l4 = __add64($l4, 1);
$t15 = ($l2 !== $l11);
if ($t15) { continue 1; }
$t16 = __loadI32((($l17 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t16;
$t17 = (($l2 & 255) !== $l18);
if ($t17) { continue 1; }
$l2 = $l2 >> (8 & 31);
$l3 = $l2;
$l5 = $l14;
$l6 = $l16;
$l8 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l5 === 0);
if ($t18) { break 2; }
$t19 = ($l8 === 0);
if ($t19) { break 9; }
$t20 = __loadI64($l1 + 1320);
$t21 = !__ltu64($l3, $t20);
if ($t21) { break 10; }
$l5 = __add64($l5, -1);
$l3 = __add64($l3, 1);
$l8 = __add64($l8, -1);
$t22 = __loadI32($l1 + 1312);
$l9 = ($t22 + $l2) & 0xFFFFFFFF;
$t23 = __loadI328U($l6);
$l19 = $t23;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t24 = __loadI328U($l9);
$t25 = ($l19 !== $t24);
if ($t25) { continue 3; }
continue 1;
}
} while (false);
break;
}
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l7);
__storeI64($l0, 1);
break 9;
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l0 + 16, $l12);
break 8;
} while (false);
F41::run(1370914234, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1986617029, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1986617029, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1986617029, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1986617029, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1986617029, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l0 + 16, $l12);
} while (false);
__storeI32($l0 + 24, $l11);
}
}
