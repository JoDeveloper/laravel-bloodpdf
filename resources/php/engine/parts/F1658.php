<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1658 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l9 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__fill($__bloodpdfEngineM, ($l9 + 40) & 0xFFFFFFFF, 0, 64);
$t0 = __loadI64($l4 + 24);
__storeI64($l9 + 32, $t0);
$t1 = __loadI64($l4 + 16);
__storeI64($l9 + 24, $t1);
$t2 = __loadI64($l4 + 8);
__storeI64($l9 + 16, $t2);
$t3 = __loadI64($l4);
__storeI64($l9 + 8, $t3);
$t4 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF);
__storeI32($l0 + 88, $t4);
__storeI32($l0 + 84, $l3);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 56, -4167731427214848790);
__storeI64($l0, 0);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 100, 851968);
__storeI64($l0 + 92, 4294967295);
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 16, $l5);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
do {
$l3 = ($l1 + 2808) & 0xFFFFFFFF;
$t5 = F254::run($l0, $l3);
$l10 = $t5;
$t6 = __loadI64($l1 + 2816);
$l11 = $t6;
$t7 = !__ltu64($l10, $l11);
if ($t7) { break 1; }
$t8 = __loadI32($l1 + 2808);
$l4 = $t8;
do {
$t9 = __loadI64($l1 + 2824);
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l9 + 104, 0);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 112, $l11);
__storeI32($l9 + 104, $l4);
F255::run(($l9 + 104) & 0xFFFFFFFF, $l11, $l11, 2248191925);
$t11 = __loadI32($l9 + 104);
$l4 = $t11;
__storeI32($l3, $l4);
$t12 = __loadI64($l9 + 112);
__storeI64($l3 + 8, $t12);
$t13 = __loadI64($l9 + 120);
__storeI64($l3 + 16, $t13);
} while (false);
$l4 = ($l4 + (__mul32((($l10 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t14 = __loadI32($l4 + 240);
$t15 = __loadI64($l4 + 248);
$t16 = __loadI64($l4 + 256);
F420::run($t14, $t15, $t16);
$t17 = __loadI64($l7 + 16);
__storeI64($l4 + 256, $t17);
$t18 = __loadI64($l7 + 8);
__storeI64($l4 + 248, $t18);
$t19 = __loadI64($l7);
__storeI64($l4 + 240, $t19);
F959::run($l1, $l0, $l2, $l8);
$__bloodpdfEngineG0 = ($l9 + 128) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1124095962, 27);
throw new \RuntimeException('wasm trap: unreachable');
}
}
