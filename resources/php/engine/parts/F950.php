<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F950 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l10 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = ($l0 + 1880) & 0xFFFFFFFF;
$t0 = __loadI64($l9 + 16);
$l12 = $t0;
$t1 = __loadI64($l9 + 8);
$l13 = $t1;
$t2 = __loadF64($l8);
$l14 = $t2;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l2 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === $l15);
if ($t3) { break 2; }
$l17 = 0;
do {
$t4 = __loadI64($l0 + 1344);
$t5 = __loadI32($l16);
$l18 = $t5;
$t6 = !__ltu64($l18, $t4);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 1336);
$t8 = __loadI32((($t7 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t8;
} while (false);
$t9 = __loadI64($l0 + 264);
$t10 = !__ltu64($l17, $t9);
if ($t10) { break 4; }
$l16 = ($l16 + 4) & 0xFFFFFFFF;
$l15 = __add64($l15, 1);
$t11 = __loadI32($l0 + 256);
$t12 = __loadI328U((($t11 + (__mul32($l17, 2936))) & 0xFFFFFFFF) + 2908);
$t13 = ($l4 ^ $t12) & 1;
if ($t13) { continue 1; }
break;
}
F202::run(($l10 + 56) & 0xFFFFFFFF, $l0, $l1, $l18, $l5, $l6, $l7, 1, $l5);
$t14 = __loadI32($l10 + 144);
F233::run(($l10 + 24) & 0xFFFFFFFF, $t14, $l11);
$t15 = __loadF64($l10 + 48);
$t16 = __loadF64($l10 + 56);
$t17 = __loadF64($l10 + 24);
$l14 = $l14 + $t17;
$t18 = __loadF64($l10 + 64);
F171::run($l0, ($l10 + 56) & 0xFFFFFFFF, $t15 - $t16, $l14 - $t18);
$t19 = __loadF64($l10 + 80);
$t20 = __loadF64($l10 + 40);
$l14 = ($l14 + $t19) + $t20;
__storeF64($l8, $l14);
$t21 = __loadI32($l9);
$l17 = $t21;
do {
$t22 = __ltu64($l13, $l12);
if ($t22) { break 1; }
F68::run(($l10 + 8) & 0xFFFFFFFF, $l17, $l13, $l12, 104, 924502423);
$t23 = __loadI32($l10 + 8);
$l17 = $t23;
$t24 = __loadI64($l10 + 16);
$l12 = $t24;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l12);
__storeI32($l9, $l17);
} while (false);
__copy($__bloodpdfEngineM, ($l17 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF, 104);
$l13 = __add64($l13, 1);
__storeI64($l9 + 8, $l13);
continue 2;
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l10 + 160) & 0xFFFFFFFF;
return;
} while (false);
F41::run(462251211, 15);
throw new \RuntimeException('wasm trap: unreachable');
}
}
