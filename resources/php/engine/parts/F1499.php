<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1499 {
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
$l5 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$t0 = __loadI32($l2);
$t1 = __loadI64($l2 + 16);
$l6 = $t1;
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? $l2 : $t0;
$l9 = ($l3 & 0xFFFFFFFF);
$l10 = ($l8 + $l9) & 0xFFFFFFFF;
$l11 = -3750763034362895579;
$t2 = __loadI64($l2 + 8);
$l6 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t2;
$l12 = (__ltu64($l3, $l6)) ? $l6 : $l3;
$l6 = $l12;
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
$t4 = ($l3 === $l6);
if ($t4) { break 3; }
$l5 = __add64($l5, -1);
$l6 = __add64($l6, -1);
$t5 = __loadI648U($l10);
$l11 = __mul64(($l11 ^ $t5), 1099511628211);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = (__ltu64($l11, 4294967296)) ? 1 : (((__shru64($l11, 32)) & 0xFFFFFFFF));
$l14 = $l11 & 16383;
$t6 = __loadI64((($l1 + 1480) & 0xFFFFFFFF));
$l15 = $t6;
$t7 = ($l15 === 0);
if ($t7) { break 7; }
$l16 = __sub64($l4, $l3);
$t8 = __ltu64($l4, $l16);
if ($t8) { break 2; }
$l17 = __sub64($l12, $l3);
$l18 = ($l8 + $l9) & 0xFFFFFFFF;
$t9 = __loadI32($l1 + 1472);
$l9 = $t9;
$l19 = ($l16 & 0xFFFFFFFF);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l4 === 8);
if ($t10) { break 2; }
$l12 = (__add64($l4, $l11)) & 16383;
$l5 = __mul64($l12, 3);
$t11 = !__ltu64($l5, $l15);
if ($t11) { break 5; }
do {
$t12 = __loadI32((($l9 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t12;
$t13 = $l10;
if ($t13) { break 1; }
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l0 + 16, $l12);
break 11;
} while (false);
$l5 = __add64($l5, 1);
$t14 = !__ltu64($l5, $l15);
if ($t14) { break 6; }
$l4 = __add64($l4, 1);
$t15 = ($l10 !== $l13);
if ($t15) { continue 1; }
$t16 = __loadI32((($l9 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t16;
$t17 = (($l10 & 255) !== $l19);
if ($t17) { continue 1; }
$l10 = $l10 >> (8 & 31);
$l3 = $l10;
$l5 = $l16;
$l2 = $l18;
$l6 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l5 === 0);
if ($t18) { break 2; }
$t19 = ($l6 === 0);
if ($t19) { break 9; }
$t20 = __loadI64($l1 + 1552);
$t21 = !__ltu64($l3, $t20);
if ($t21) { break 10; }
$l5 = __add64($l5, -1);
$l3 = __add64($l3, 1);
$l6 = __add64($l6, -1);
$t22 = __loadI32($l1 + 1544);
$l7 = ($t22 + $l10) & 0xFFFFFFFF;
$t23 = __loadI328U($l2);
$l8 = $t23;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t24 = __loadI328U($l7);
$t25 = ($l8 !== $t24);
if ($t25) { continue 3; }
continue 1;
}
} while (false);
break;
}
__storeI64($l0 + 16, $l12);
__storeI64($l0 + 8, $l12);
__storeI64($l0, 1);
break 9;
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
break 8;
} while (false);
F48::run(1370914234, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1986617029, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1986617029, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1986617029, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1986617029, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1986617029, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
} while (false);
__storeI32($l0 + 24, $l13);
}
}
