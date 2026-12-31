<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1203 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 1888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 1752, 0);
__storeI64($l6 + 1744, 0);
__storeI64($l6 + 1736, 0);
__storeI64($l6 + 1728, 0);
$t0 = __loadI64($l1 + 248);
$l7 = $t0;
$l8 = 0;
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
$t1 = ($l7 === 0);
if ($t1) { break 2; }
$t2 = __loadI32($l1 + 240);
F59::run(($l6 + 24) & 0xFFFFFFFF, ($t2 + $l8) & 0xFFFFFFFF);
$t3 = __loadI64($l6 + 40);
$l9 = $t3;
__storeI64($l6 + 1720, $l9);
$t4 = __loadI64($l6 + 32);
$l10 = $t4;
__storeI64($l6 + 1712, $l10);
$t5 = __loadI32($l6 + 28);
__storeI32($l6 + 1708, $t5);
$t6 = __loadI32($l6 + 24);
$l11 = $t6;
__storeI32($l6 + 1704, $l11);
$l12 = (int)(($l9 < -6917529027641081856));
$l11 = ($l12) ? (($l6 + 1704) & 0xFFFFFFFF) : $l11;
do {
$l9 = ($l12) ? ((__shru64($l9, 56)) & 31) : $l10;
$t7 = ($l9 === 0);
if ($t7) { break 1; }
$t8 = __loadI328S($l11);
$t9 = (__s32($t8) <= __s32(4294967231));
if ($t9) { break 4; }
} while (false);
__storeI32($l6 + 324, 0);
__storeI32($l6 + 320, 272779);
__storeI64($l6 + 112, -5764607523034234880);
__storeI64($l6 + 104, $l9);
__storeI32($l6 + 100, 0);
__storeI32($l6 + 96, $l11);
__storeI64($l6 + 336, 0);
__storeI64($l6 + 328, 9);
$l10 = $l9;
do {
$t10 = F165::run(($l6 + 96) & 0xFFFFFFFF, ($l6 + 320) & 0xFFFFFFFF);
$l12 = $t10 & 1;
$t11 = ($l12 === 0);
if ($t11) { break 1; }
__storeI64($l6 + 312, 0);
__storeI64($l6 + 304, 3);
__storeI32($l6 + 300, 0);
__storeI32($l6 + 296, 278210);
__storeI64($l6 + 88, -5764607523034234880);
__storeI64($l6 + 80, $l9);
__storeI32($l6 + 76, 0);
__storeI32($l6 + 72, $l11);
$l10 = $l9;
$t12 = F76::run(($l6 + 72) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$l10 = __add64($l9, -3);
$t14 = __ltu64($l9, $l10);
if ($t14) { break 5; }
} while (false);
$l13 = ($l12) ? 9 : 0;
$t15 = __ltu64($l10, $l13);
if ($t15) { break 5; }
$t16 = __ltu64($l9, $l10);
if ($t16) { break 5; }
do {
$t17 = ($l13 === $l9);
if ($t17) { break 1; }
$t18 = __loadI328S((($l11 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t19 = (__s32($t18) <= __s32(4294967231));
if ($t19) { break 7; }
} while (false);
do {
$t20 = ($l10 === $l9);
if ($t20) { break 1; }
$t21 = __loadI328S((($l11 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = (__s32($t21) <= __s32(4294967231));
if ($t22) { break 8; }
} while (false);
__storeI64($l6 + 64, -5764607523034234880);
__storeI32($l6 + 52, 0);
__storeI64($l6 + 56, __sub64($l10, $l13));
__storeI32($l6 + 48, ($l11 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF);
F89::run(($l6 + 1728) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
do {
$t23 = __loadI64($l6 + 1720);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F61::run(($l6 + 1704) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 288, 0);
__storeI64($l6 + 280, 1);
__storeI32($l6 + 276, 0);
__storeI32($l6 + 272, 309766);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
F89::run(($l6 + 1728) & 0xFFFFFFFF, ($l6 + 272) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
$t25 = __loadI64($l6 + 1752);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
F567::run($l6, ($l6 + 1728) & 0xFFFFFFFF);
__storeI32($l6 + 252, 0);
__storeI64($l6 + 1880, 0);
$t27 = __loadI64($l6 + 16);
$l9 = $t27;
__storeI64($l6 + 264, $l9);
$t28 = __loadI64($l6 + 8);
__storeI64($l6 + 256, $t28);
$t29 = __loadI32($l6);
__storeI32($l6 + 248, $t29);
F573::run(($l6 + 1760) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, 0, 595.28, 841.89);
$t30 = ($l9 >= 1);
if ($t30) { break 7; }
break 8;
} while (false);
F118::run(($l6 + 1728) & 0xFFFFFFFF);
F586::run(($l6 + 344) & 0xFFFFFFFF);
break 8;
} while (false);
F46::run(1559210184, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1559210184, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1559210184, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1559210184, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1559210184, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l6 + 248) & 0xFFFFFFFF);
} while (false);
$t31 = __loadF64($l3 + 16);
$t32 = __loadF64($l3 + 24);
F577::run(($l6 + 344) & 0xFFFFFFFF, $l1, ($l6 + 1760) & 0xFFFFFFFF, $t31, $t32);
F394::run(($l6 + 1760) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, 0, 128);
F1324::run($l0, $l1, $l2, $l3, $l4, $l5, ($l6 + 344) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
F498::run(($l6 + 344) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 1888) & 0xFFFFFFFF;
}
}
