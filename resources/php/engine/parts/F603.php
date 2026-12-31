<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F603 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l1 + 32);
$l4 = $t0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l6 === $l4);
if ($t1) { break 2; }
$l9 = ($l6 & 0xFFFFFFFF);
$l6 = __add64($l6, 1);
$t2 = __loadI32($l1 + 24);
$l9 = ($t2 + (__mul32($l9, 920))) & 0xFFFFFFFF;
$l10 = ($l9 + 664) & 0xFFFFFFFF;
$t3 = __loadI64((($l9 + 680) & 0xFFFFFFFF));
$l11 = $t3;
$t4 = __loadI64((($l9 + 672) & 0xFFFFFFFF));
$l12 = (int)(($l11 < -6917529027641081856));
$l13 = ($l12) ? ((__shru64($l11, 56)) & 31) : $t4;
$t5 = ($l13 === 0);
if ($t5) { continue 1; }
$l14 = ($l13 & 0xFFFFFFFF);
$l11 = $l7;
$l9 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l11 === 0);
if ($t6) { break 2; }
do {
$t7 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l15 = $t7;
$t8 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l15 < -6917529027641081856));
$t9 = ((($l16) ? ((__shru64($l15, 56)) & 31) : $t8) !== $l13);
if ($t9) { break 1; }
$t10 = __loadI32($l9);
$t11 = __loadI32($l10);
$t12 = F20::run(($l16) ? $l9 : $t10, ($l12) ? $l10 : $t11, $l14);
$t13 = ($t12 === 0);
if ($t13) { continue 4; }
} while (false);
$l11 = __add64($l11, -1);
$l9 = ($l9 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F673::run(($l3 + 24) & 0xFFFFFFFF, $l1, $l2, 1, $l10);
$t14 = __loadI64($l10 + 16);
$l11 = $t14;
__storeI64($l3 + 56, $l11);
$t15 = __loadI64($l10);
__storeI64($l3 + 40, $t15);
$t16 = __loadI64($l10 + 8);
__storeI64($l3 + 48, $t16);
$t17 = __loadF64($l3 + 32);
$l17 = $t17;
$t18 = __loadF64($l3 + 24);
$l18 = $t18;
do {
do {
$t19 = ($l11 > 0);
if ($t19) { break 1; }
$t20 = ($l11 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F179::run(($l3 + 40) & 0xFFFFFFFF);
} while (false);
__storeF64($l3 + 72, $l17);
__storeF64($l3 + 64, $l18);
do {
$t21 = __ltu64($l7, $l8);
if ($t21) { break 1; }
$t22 = ($l7 === -1);
if ($t22) { break 4; }
F68::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l7, $l8, 40, 1589823039);
$t23 = __loadI32($l3 + 8);
$l5 = $t23;
$t24 = __loadI64($l3 + 16);
$l8 = $t24;
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l7 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF, 40);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F44::run(794911519, 44);
throw new \RuntimeException('wasm trap: unreachable');
}
}
