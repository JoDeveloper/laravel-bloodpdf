<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1485 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l11 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__storeI64($l11 + 104, 0);
__storeI64($l11 + 96, 0);
__storeI64($l11 + 88, 0);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l6 === $l12);
if ($t0) { break 2; }
$l13 = __add64($l5, $l12);
$t1 = __ltu64($l13, $l5);
if ($t1) { break 4; }
do {
$t2 = !__ltu64($l13, $l2);
if ($t2) { break 1; }
$t3 = !__ltu64($l13, $l4);
if ($t3) { break 4; }
$t4 = __loadI328U((($l3 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = $t4;
if ($t5) { break 1; }
F755::run(($l11 + 88) & 0xFFFFFFFF, $l13);
} while (false);
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
__storeI64($l11 + 80, 0);
__storeI64($l11 + 72, 0);
__storeI64($l11 + 64, 0);
$t6 = __loadI64($l11 + 96);
$l13 = $t6;
$l6 = __add64($l13, -1);
$l9 = ($l9 - $l10) * (0.5);
$l14 = ($l11 + 49) & 0xFFFFFFFF;
$l15 = ($l11 + 24) & 0xFFFFFFFF;
$t7 = __loadI32($l11 + 88);
$l16 = $t7;
$l3 = $l16;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t8 = ($l13 === $l12);
if ($t8) { break 1; }
$t9 = __loadI64($l3);
$l5 = $t9;
$t10 = __ltu64($l5, $l2);
if ($t10) { break 2; }
F48::run(1823055849, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = __loadI64($l11 + 104);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F85::run($l16);
} while (false);
$t13 = __loadI64($l11 + 80);
__storeI64($l0 + 16, $t13);
$t14 = __loadI64($l11 + 72);
__storeI64($l0 + 8, $t14);
$t15 = __loadI64($l11 + 64);
__storeI64($l0, $t15);
$__bloodpdfEngineG0 = ($l11 + 112) & 0xFFFFFFFF;
return;
} while (false);
$t16 = __loadF64((($l1 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t16;
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15 + 16, 0);
__storeI32($l14, 0);
__storeI328($l14 + 4, 0);
$l17 = (int)(($l12 === 0));
$l10 = ($l17) ? ($l10 - $l7) : $l10;
$l10 = (($l6 === $l12)) ? ($l10 - $l8) : $l10;
$l10 = ($l17) ? $l10 : ($l9 + $l10);
$l12 = __add64($l12, 1);
$t17 = F152::run(0.0, (__ltu64($l12, $l13)) ? ($l9 + $l10) : $l10);
$l10 = $t17;
__storeF64($l11 + 16, $l10);
__storeF64($l11 + 8, $l10);
__storeF64($l11, $l10);
__storeI328($l11 + 48, 1);
__storeI328($l11 + 56, 0);
__storeI3216($l11 + 54, 257);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
F1836::run(($l11 + 64) & 0xFFFFFFFF, $l11);
continue 1;
}
} while (false);
F48::run(1823055849, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1823055849, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
