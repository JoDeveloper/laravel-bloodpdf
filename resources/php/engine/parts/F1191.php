<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1191 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l9 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
__storeI64($l9 + 160, $l10);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 152, $t1);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 144, $t2);
do {
do {
$t3 = ($l10 > 0);
if ($t3) { break 1; }
$t4 = ($l10 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F73::run(($l9 + 144) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l9, $l1, 72);
__copy($__bloodpdfEngineM, ($l9 + 72) & 0xFFFFFFFF, $l2, 72);
__storeI32($l9 + 324, $l3);
__storeI32($l9 + 320, 4294967295);
__storeI64($l9 + 312, -1);
__storeI328($l9 + 344, 0);
__storeI64($l9 + 256, 4618441417868443648);
__storeI64($l9 + 248, 4613937818241073152);
__storeI64($l9 + 240, 4621256167635550208);
__storeI64($l9 + 232, 4622945017495814144);
__storeI64($l9 + 224, 0);
__storeF64($l9 + 216, $l7);
__storeF64($l9 + 208, $l6);
__storeF64($l9 + 200, $l5);
__storeF64($l9 + 192, $l4);
__storeI32($l9 + 328, 0);
__fill($__bloodpdfEngineM, ($l9 + 264) & 0xFFFFFFFF, 0, 48);
__storeI32($l9 + 340, 4294967295);
__storeI64($l9 + 332, -1);
__storeI328($l9 + 345, 0);
__storeI32($l9 + 168, 1097352);
__storeI64($l9 + 172, 0);
__storeI64($l9 + 180, 0);
__storeI32($l9 + 188, 0);
F1176::run($l0, $l9);
$__bloodpdfEngineG0 = ($l9 + 352) & 0xFFFFFFFF;
}
}
