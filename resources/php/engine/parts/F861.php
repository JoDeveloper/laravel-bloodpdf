<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F861 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = ($l0 + 2000) & 0xFFFFFFFF;
$t0 = __loadF64($l8);
$l12 = $t0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l2 + (((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l3 === $l13);
if ($t1) { break 2; }
$l15 = 0;
do {
$t2 = __loadI64($l0 + 1424);
$t3 = __loadI32($l14);
$l16 = $t3;
$t4 = !__ltu64($l16, $t2);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 1416);
$t6 = __loadI32((($t5 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t6;
} while (false);
$t7 = __loadI64($l0 + 264);
$t8 = !__ltu64($l15, $t7);
if ($t8) { break 4; }
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t9 = __loadI32($l0 + 256);
$t10 = __loadI328U((((($t9 + (__mul32($l15, 3128))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
$t11 = ($l4 ^ $t10) & 1;
if ($t11) { continue 1; }
break;
}
F516::run(($l10 + 40) & 0xFFFFFFFF, $l0, $l1, $l16, $l5, $l6, $l7, 0, 0.0);
$t12 = __loadI32($l10 + 128);
F111::run(($l10 + 8) & 0xFFFFFFFF, $t12, $l11);
$t13 = __loadF64($l10 + 32);
$t14 = __loadF64($l10 + 40);
$t15 = __loadF64($l10 + 8);
$l12 = $l12 + $t15;
$t16 = __loadF64($l10 + 48);
F113::run($l0, ($l10 + 40) & 0xFFFFFFFF, $t13 - $t14, $l12 - $t16);
$t17 = __loadF64($l10 + 64);
$t18 = __loadF64($l10 + 24);
$l12 = ($l12 + $t17) + $t18;
__storeF64($l8, $l12);
F114::run($l9, ($l10 + 40) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l10 + 144) & 0xFFFFFFFF;
return;
} while (false);
F48::run(462251211, 15);
throw new \RuntimeException('wasm trap: unreachable');
}
}
