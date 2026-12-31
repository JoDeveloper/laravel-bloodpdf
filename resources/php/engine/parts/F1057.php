<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1057 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F582::run($l4, $l1, $l2);
$l5 = 0;
do {
do {
$t0 = __loadI64($l4);
$l6 = $t0;
$t1 = (($l6 & 255) !== 1);
if ($t1) { break 1; }
do {
do {
do {
do {
$l6 = __shru64($l6, 32);
$t2 = __loadI64($l1 + 264);
$t3 = !__ltu64($l6, $t2);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l1 + 288);
$t5 = !__ltu64($l6, $t4);
if ($t5) { break 1; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$t6 = __loadI32($l1 + 280);
$l2 = ((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t7 = __loadI6432U((($t6 + $l2) & 0xFFFFFFFF));
$t8 = __loadI32($l1 + 256);
$t9 = __loadI32((($t8 + $l2) & 0xFFFFFFFF));
$l2 = $t9;
$l6 = $l2;
$l8 = __add64($t7, $l6);
$t10 = __loadI64($l3 + 16);
$l9 = $t10;
$t11 = __loadI64($l3 + 8);
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? ((__shru64($l9, 56)) & 31) : $t11;
$l12 = ($l11 & 0xFFFFFFFF);
$t12 = __loadI32($l3);
$l13 = ($l10) ? $l3 : $t12;
$l3 = __mul32($l2, 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !__ltu64((__add64($l6, 1)), $l8);
if ($t13) { break 7; }
$t14 = __loadI64($l1 + 312);
$l14 = $t14;
$t15 = !__ltu64($l6, $l14);
if ($t15) { break 4; }
do {
$t16 = __loadI32($l1 + 304);
$l15 = $t16;
$l2 = ($l15 + $l3) & 0xFFFFFFFF;
$t17 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l9 = $t17;
$t18 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$t19 = ((($l10) ? ((__shru64($l9, 56)) & 31) : $t18) !== $l11);
if ($t19) { break 1; }
$t20 = ($l11 === 0);
if ($t20) { break 6; }
$t21 = __loadI32($l2);
$t22 = F20::run(($l10) ? $l2 : $t21, $l13, $l12);
$t23 = $t22;
if ($t23) { break 1; }
$l6 = __add64($l6, 1);
break 7;
} while (false);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$l6 = __add64($l6, 2);
continue 1;
}
} while (false);
F41::run(205258279, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(205258279, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(205258279, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
} while (false);
$t24 = !__ltu64($l6, $l14);
if ($t24) { break 2; }
$l3 = ($l15 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t25 = __loadI64($l3 + 16);
__storeI64($l7 + 16, $t25);
$t26 = __loadI64($l3 + 8);
__storeI64($l7 + 8, $t26);
$t27 = __loadI64($l3);
__storeI64($l7, $t27);
$l5 = 1;
do {
$t28 = __loadI64($l0 + 24);
$l6 = $t28;
$t29 = ($l6 > 0);
if ($t29) { break 1; }
$t30 = ($l6 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F179::run($l7);
} while (false);
__storeI328($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
F41::run(205258279, 41);
throw new \RuntimeException('wasm trap: unreachable');
}
}
