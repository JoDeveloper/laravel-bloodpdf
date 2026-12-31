<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1473 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l18 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l18;
$t0 = __loadI64($l14 + 16);
$l19 = $t0;
__storeI64($l18 + 160, $l19);
$t1 = __loadI64($l14 + 8);
__storeI64($l18 + 152, $t1);
$t2 = __loadI64($l14);
__storeI64($l18 + 144, $t2);
$l14 = $l15 & 1;
do {
do {
$t3 = ($l19 > 0);
if ($t3) { break 1; }
$t4 = ($l19 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F179::run(($l18 + 144) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ((($l18 + 16) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF, $l1, 56);
__copy($__bloodpdfEngineM, ($l18 + 16) & 0xFFFFFFFF, $l2, 72);
__storeF64($l18 + 232, $l13);
__storeF64($l18 + 224, $l12);
__storeF64($l18 + 216, $l11);
__storeF64($l18 + 208, $l10);
__storeI64($l18 + 308, -1);
__storeI64($l18 + 300, -4294967296);
__storeI32($l18 + 296, $l5);
__storeI32($l18 + 292, $l4);
__storeI32($l18 + 288, $l3);
__storeI328($l18 + 316, $l14);
__storeF64($l18 + 200, $l9);
__storeF64($l18 + 192, $l9);
__storeF64($l18 + 184, $l8);
__storeF64($l18 + 176, $l7);
__storeF64($l18 + 168, $l6);
__storeI64($l18 + 240, 0);
__storeI64($l18 + 248, 0);
__storeI64($l18 + 272, 0);
__storeF64($l18 + 264, $l17);
__storeF64($l18 + 256, $l16);
__storeI64($l18 + 280, 0);
$t5 = __loadI32($l0);
$l14 = $t5;
do {
$t6 = __loadI64($l0 + 8);
$l19 = $t6;
$t7 = __loadI64($l0 + 16);
$l20 = $t7;
$t8 = __ltu64($l19, $l20);
if ($t8) { break 1; }
F68::run($l18, $l14, $l19, $l20, 304, 2219217855);
$t9 = __loadI32($l18);
$l14 = $t9;
$t10 = __loadI64($l18 + 8);
$l20 = $t10;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l14);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + (__mul32((($l19 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l18 + 16) & 0xFFFFFFFF, 304);
__storeI64($l0 + 8, __add64($l19, 1));
$__bloodpdfEngineG0 = ($l18 + 320) & 0xFFFFFFFF;
}
}
