<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1141 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l9 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = __loadI64($l8 + 16);
$l10 = $t0;
__storeI64($l9 + 160, $l10);
$t1 = __loadI64($l8 + 8);
__storeI64($l9 + 152, $t1);
$t2 = __loadI64($l8);
__storeI64($l9 + 144, $t2);
do {
do {
$t3 = ($l10 > 0);
if ($t3) { break 1; }
$t4 = ($l10 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F179::run(($l9 + 144) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ((($l9 + 16) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF, $l1, 56);
__copy($__bloodpdfEngineM, ($l9 + 16) & 0xFFFFFFFF, $l2, 72);
__storeI64($l9 + 224, 4613937818241073152);
__storeI64($l9 + 216, 4621256167635550208);
__storeI64($l9 + 208, 4622945017495814144);
__storeI64($l9 + 200, 0);
__storeI32($l9 + 296, $l3);
__storeI64($l9 + 288, -1);
__storeI328($l9 + 316, 0);
__storeI64($l9 + 232, 4618441417868443648);
__storeF64($l9 + 192, $l7);
__storeF64($l9 + 184, $l6);
__storeF64($l9 + 176, $l5);
__storeF64($l9 + 168, $l4);
__fill($__bloodpdfEngineM, ($l9 + 240) & 0xFFFFFFFF, 0, 48);
__storeI64($l9 + 308, -1);
__storeI64($l9 + 300, -4294967296);
$t5 = __loadI32($l0);
$l8 = $t5;
do {
$t6 = __loadI64($l0 + 8);
$l10 = $t6;
$t7 = __loadI64($l0 + 16);
$l11 = $t7;
$t8 = __ltu64($l10, $l11);
if ($t8) { break 1; }
F68::run($l9, $l8, $l10, $l11, 304, 1201679949);
$t9 = __loadI32($l9);
$l8 = $t9;
$t10 = __loadI64($l9 + 8);
$l11 = $t10;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l8);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l10 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l9 + 16) & 0xFFFFFFFF, 304);
__storeI64($l0 + 8, __add64($l10, 1));
$__bloodpdfEngineG0 = ($l9 + 320) & 0xFFFFFFFF;
}
}
