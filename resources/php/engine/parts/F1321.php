<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1321 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l15 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
$t0 = __loadF64($l10 + 24);
$l16 = $t0;
$t1 = __loadF64($l10 + 16);
$l17 = $t1;
$t2 = __loadF64($l10 + 8);
$l18 = $t2;
$t3 = __loadF64($l10);
$l19 = $t3;
$t4 = __loadI64($l11 + 16);
$l20 = $t4;
__storeI64($l15 + 160, $l20);
$t5 = __loadI64($l11 + 8);
__storeI64($l15 + 152, $t5);
$t6 = __loadI64($l11);
__storeI64($l15 + 144, $t6);
do {
do {
$t7 = ($l20 > 0);
if ($t7) { break 1; }
$t8 = ($l20 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F73::run(($l15 + 144) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l15, $l1, 72);
__copy($__bloodpdfEngineM, ($l15 + 72) & 0xFFFFFFFF, $l2, 72);
__storeI32($l15 + 324, $l5);
__storeI32($l15 + 320, $l4);
__storeI32($l15 + 316, 4294967295);
__storeI32($l15 + 312, $l3);
__storeI328($l15 + 344, $l12 & 1);
__storeF64($l15 + 256, $l16);
__storeF64($l15 + 248, $l17);
__storeF64($l15 + 240, $l18);
__storeF64($l15 + 232, $l19);
__storeF64($l15 + 224, $l9);
__storeF64($l15 + 216, $l9);
__storeF64($l15 + 208, $l8);
__storeF64($l15 + 200, $l7);
__storeF64($l15 + 192, $l6);
__storeI32($l15 + 328, 0);
__storeI64($l15 + 264, 0);
__storeI64($l15 + 272, 0);
__storeF64($l15 + 288, $l14);
__storeF64($l15 + 280, $l13);
__storeI64($l15 + 304, 0);
__storeI64($l15 + 296, 0);
__storeI32($l15 + 340, 4294967295);
__storeI64($l15 + 332, -1);
__storeI32($l15 + 168, 1097374);
__storeI328($l15 + 345, 0);
__storeI64($l15 + 172, 0);
__storeI64($l15 + 180, 0);
__storeI32($l15 + 188, 0);
F1129::run($l0, $l15);
$__bloodpdfEngineG0 = ($l15 + 352) & 0xFFFFFFFF;
}
}
