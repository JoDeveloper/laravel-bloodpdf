<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1368 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = F1215::run($l1);
$l1 = $t0;
__storeF64($l10 + 16, $l2);
__storeI328($l10, 8);
__storeI32($l10 + 8, $l1);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 144, $t1);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 152, $t2);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3;
__storeI64($l10 + 160, $l11);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t4;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t5;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t6;
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
do {
do {
$t8 = ($l11 > 0);
if ($t8) { break 1; }
$t9 = ($l11 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l10 + 144) & 0xFFFFFFFF);
} while (false);
$l16 = 0.0;
do {
$l17 = $l6 - $l2;
$t10 = (((int)(($l17 >= (0.0)))) === 0);
if ($t10) { break 1; }
$l16 = $l17;
$t11 = ($l17 != (0.0));
if ($t11) { break 1; }
$l16 = 0.0;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 72) & 0xFFFFFFFF, $l3, 72);
__storeI32($l10 + 324, $l4);
__storeI32($l10 + 320, 4294967295);
__storeI64($l10 + 312, -1);
__storeI328($l10 + 344, 0);
__storeF64($l10 + 256, $l12);
__storeF64($l10 + 248, $l13);
__storeF64($l10 + 240, $l14);
__storeF64($l10 + 232, $l15);
__storeF64($l10 + 224, $l7);
__storeF64($l10 + 216, $l6);
__storeF64($l10 + 208, $l16);
__storeF64($l10 + 200, $l2);
__storeF64($l10 + 192, $l5);
__storeI32($l10 + 328, 0);
__fill($__bloodpdfEngineM, ($l10 + 264) & 0xFFFFFFFF, 0, 48);
__storeI32($l10 + 340, 4294967295);
__storeI64($l10 + 332, -1);
__storeI328($l10 + 345, 0);
__storeI32($l10 + 168, 1097352);
__storeI64($l10 + 172, 0);
__storeI64($l10 + 180, 0);
__storeI32($l10 + 188, 0);
F1176::run($l0, $l10);
$__bloodpdfEngineG0 = ($l10 + 352) & 0xFFFFFFFF;
}
}
