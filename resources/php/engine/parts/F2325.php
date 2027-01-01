<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2325 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
$l11 = __sub64($l3, $l2);
$t0 = __ltu64($l3, $l11);
if ($t0) { break 1; }
$l12 = 0;
$l13 = 0;
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
F78::run($l10, 0, 0, 0, 104, $l11, 0, 1065221737);
$t2 = __loadI32($l10);
$l12 = $t2;
$t3 = __loadI64($l10 + 16);
$l13 = $t3;
} while (false);
__storeI64($l10 + 248, $l13);
__storeI64($l10 + 240, 0);
__storeI32($l10 + 236, 0);
__storeI32($l10 + 232, $l12);
$l3 = (__ltu64($l2, $l3)) ? $l3 : $l2;
$l12 = __mul32((($l2 & 0xFFFFFFFF)), 104);
$t4 = __loadI32($l1);
$l14 = $t4;
$t5 = __loadI64($l1 + 16);
$l13 = $t5;
$t6 = __loadI64($l1 + 8);
$l11 = $t6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l3 === $l2);
if ($t7) { break 2; }
$t8 = !__ltu64($l2, $l11);
if ($t8) { break 4; }
F634::run(($l10 + 128) & 0xFFFFFFFF, 0, 0);
do {
$t9 = ($l13 !== 0);
if ($t9) { break 1; }
__storeI64($l10 + 40, 0);
__storeI64($l10 + 32, $l11);
__storeI32($l10 + 28, 0);
__storeI32($l10 + 24, $l14);
F477::run(($l10 + 24) & 0xFFFFFFFF, $l11, $l11, 1065221737);
$t10 = __loadI32($l10 + 24);
$l14 = $t10;
$t11 = __loadI64($l10 + 32);
$l11 = $t11;
$t12 = __loadI64($l10 + 40);
$l13 = $t12;
__storeI64($l1 + 16, $l13);
__storeI64($l1 + 8, $l11);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l14);
} while (false);
$l15 = ($l14 + $l12) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 24) & 0xFFFFFFFF, $l15, 104);
__copy($__bloodpdfEngineM, $l15, ($l10 + 128) & 0xFFFFFFFF, 104);
$l2 = __add64($l2, 1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
F409::run(($l10 + 232) & 0xFFFFFFFF, ($l10 + 24) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F333::run(($l0 + 6496) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, ($l0 + 4992) & 0xFFFFFFFF, ($l0 + 5832) & 0xFFFFFFFF, ($l0 + 5584) & 0xFFFFFFFF, ($l0 + 6304) & 0xFFFFFFFF, $l6, $l7, $l8, $l9);
do {
$t13 = __loadI64($l0 + 6504);
$t14 = __ltu64($t13, 64);
if ($t14) { break 1; }
F2316::run($l0, $l4, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 256) & 0xFFFFFFFF;
return;
} while (false);
F45::run(532610868, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(532610868, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
