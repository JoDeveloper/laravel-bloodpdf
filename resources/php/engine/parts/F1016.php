<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1016 {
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
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l7 = ($l5) ? $l1 : $t2;
$l8 = 0;
$l9 = 0;
$l5 = $l2 & 255;
$l10 = 0;
$l11 = 0;
$l4 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l9 & 0xFFFFFFFF);
$l1 = ($l7 + $l12) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l4;
$t3 = ($l6 === $l13);
if ($t3) { break 2; }
$l4 = __add64($l13, 1);
$t4 = __loadI328U($l1);
$l2 = $t4;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t5 = ($l2 !== $l5);
if ($t5) { continue 1; }
break;
}
$t6 = __ltu64($l13, $l9);
if ($t6) { break 3; }
$l1 = ($l7 + $l12) & 0xFFFFFFFF;
$t7 = __loadI328S($l1);
$t8 = (__s32($t7) <= __s32(4294967231));
if ($t8) { break 4; }
F1391::run(($l3 + 56) & 0xFFFFFFFF, $l1, __sub64($l13, $l9));
$t9 = __loadI64($l3 + 72);
$l13 = $t9;
$t10 = __loadI64($l3 + 64);
$l9 = $t10;
$t11 = __loadI32($l3 + 60);
$l2 = $t11;
$t12 = __loadI32($l3 + 56);
$l12 = $t12;
do {
$t13 = __ltu64($l10, $l11);
if ($t13) { break 1; }
$t14 = ($l10 === -1);
if ($t14) { break 6; }
F68::run(($l3 + 40) & 0xFFFFFFFF, $l8, $l10, $l11, 24, 3756483485);
$t15 = __loadI32($l3 + 40);
$l8 = $t15;
$t16 = __loadI64($l3 + 48);
$l11 = $t16;
} while (false);
$l1 = ($l8 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l1 + 16, $l13);
__storeI64($l1 + 8, $l9);
__storeI32($l1 + 4, $l2);
__storeI32($l1, $l12);
$l10 = __add64($l10, 1);
$l9 = $l4;
continue 2;
} while (false);
break;
}
$t17 = __ltu64($l6, $l9);
if ($t17) { break 4; }
do {
$t18 = ($l6 === $l9);
if ($t18) { break 1; }
$t19 = __loadI328S((($l7 + $l12) & 0xFFFFFFFF));
$t20 = (__s32($t19) <= __s32(4294967231));
if ($t20) { break 6; }
} while (false);
F1391::run(($l3 + 16) & 0xFFFFFFFF, ($l7 + $l12) & 0xFFFFFFFF, __sub64($l6, $l9));
$t21 = __loadI64($l3 + 32);
$l4 = $t21;
$t22 = __loadI64($l3 + 24);
$l13 = $t22;
$t23 = __loadI32($l3 + 20);
$l2 = $t23;
$t24 = __loadI32($l3 + 16);
$l5 = $t24;
do {
$t25 = __ltu64($l10, $l11);
if ($t25) { break 1; }
$t26 = ($l10 === -1);
if ($t26) { break 7; }
F68::run($l3, $l8, $l10, $l11, 24, 3756483485);
$t27 = __loadI32($l3);
$l8 = $t27;
$t28 = __loadI64($l3 + 8);
$l11 = $t28;
} while (false);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
__storeI64($l0 + 8, __add64($l10, 1));
$l1 = ($l8 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l1 + 16, $l4);
__storeI64($l1 + 8, $l13);
__storeI32($l1 + 4, $l2);
__storeI32($l1, $l5);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1878241742, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1878241742, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1878241742, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1878241742, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1878241742, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1878241742, 39);
throw new \RuntimeException('wasm trap: unreachable');
}
}
