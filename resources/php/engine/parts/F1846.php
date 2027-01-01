<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1846 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = F1845::run($l1, $l2);
$l4 = $t0;
$t1 = __loadI64($l1 + 16);
$l2 = $t1;
$t2 = __loadI64($l1 + 8);
$l5 = (int)(($l2 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l2, 56)) & 31) : $t2;
$t3 = !__ltu64($l4, $l6);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l7 = ($l5) ? $l1 : $t4;
$l1 = ($l4 & 0xFFFFFFFF);
$l8 = ($l7 + $l1) & 0xFFFFFFFF;
$t5 = __loadI328S($l8);
$l9 = $t5;
$l5 = (int)((((($l9 + 4294967253) & 0xFFFFFFFF) & 253) === 0));
$l1 = ($l7 + (($l5 + $l1) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = $l5;
$l10 = __add64($l4, $l2);
$l11 = (__ltu64($l10, $l6)) ? $l6 : $l10;
$l10 = __sub64($l4, $l11);
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ((__add64($l10, $l2)) === 0);
if ($t6) { break 2; }
do {
$t7 = __loadI328U($l1);
$l12 = $t7;
$t8 = (((($l12 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t8) { break 1; }
$l2 = __add64($l2, 1);
$l5 = 1;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t9 = (($l12 & 255) === 46);
if ($t9) { break 1; }
$l11 = __add64($l4, $l2);
break 2;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = __add64((__add64($l4, $l2)), 1);
$l12 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l12;
$l11 = $l2;
$t10 = !__ltu64($l11, $l6);
if ($t10) { break 2; }
$l12 = 1;
$l2 = __add64($l11, 1);
$t11 = __loadI328U($l1);
$l13 = $t11;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t12 = (((($l13 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t12) { continue 1; }
break;
}
} while (false);
$t13 = (($l5 & 1) === 0);
if ($t13) { break 1; }
do {
do {
$t14 = !__ltu64($l11, $l6);
if ($t14) { break 1; }
$t15 = __loadI328U((($l7 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (($t15 | 32) !== 101);
if ($t16) { break 1; }
do {
$l10 = __add64($l11, 1);
$t17 = !__ltu64($l10, $l6);
if ($t17) { break 1; }
$t18 = __loadI328U((($l7 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = ((($t18 + 4294967253) & 0xFFFFFFFF) & 253) ? $l10 : (__add64($l11, 2));
} while (false);
$l2 = __sub64($l6, $l10);
$l2 = (__ltu64($l6, $l2)) ? 0 : $l2;
$l1 = ($l7 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l11;
$t19 = ($l2 === 0);
if ($t19) { break 3; }
$l2 = __add64($l2, -1);
$t20 = __loadI328U($l1);
$l5 = $t20;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l11 = __add64($l10, 1);
$l10 = $l11;
$t21 = (((($l5 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t21) { continue 1; }
break 3;
}
} while (false);
$l14 = $l11;
} while (false);
do {
do {
do {
$t22 = __ltu64($l14, $l4);
if ($t22) { break 1; }
$t23 = __ltu64($l6, $l14);
if ($t23) { break 1; }
$t24 = (__s32($l9) <= __s32(4294967231));
if ($t24) { break 2; }
do {
$t25 = ($l14 === $l6);
if ($t25) { break 1; }
$t26 = __loadI328S((($l7 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t27 = (__s32($t26) <= __s32(4294967231));
if ($t27) { break 4; }
} while (false);
__storeI64($l3 + 40, -5764607523034234880);
$l1 = 0;
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, $l8);
__storeI64($l3 + 32, __sub64($l14, $l4));
F832::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$t28 = __loadI64($l3 + 8);
$t29 = ($t28 !== 1);
if ($t29) { break 5; }
$t30 = __loadI64($l3 + 16);
$l2 = $t30;
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l2);
$l1 = 1;
break 5;
} while (false);
F48::run(2099029273, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2099029273, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2099029273, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
