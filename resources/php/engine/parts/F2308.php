<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2308 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__copy($__bloodpdfEngineM, ($l3 + 392) & 0xFFFFFFFF, $l1, 312);
F1424::run(($l3 + 392) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t1 | $t2;
if ($t3) { break 1; }
__storeI32($l3 + 685, 4278190080);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 392) & 0xFFFFFFFF, 312);
F75::run($l3, 0, 2, 0, 624, 620923019);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t4;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
__storeI328($l6, 2);
__storeI328((($l6 + 624) & 0xFFFFFFFF), 25);
__copy($__bloodpdfEngineM, ($l6 + 625) & 0xFFFFFFFF, ($l3 + 41) & 0xFFFFFFFF, 319);
__storeI328((($l6 + 1248) & 0xFFFFFFFF), 3);
__storeI64($l3 + 32, $l5);
__storeI64($l3 + 24, 3);
__storeI32($l3 + 20, 0);
__storeI32($l3 + 16, $l6);
F1748::run($l0, 1, ($l3 + 16) & 0xFFFFFFFF);
__storeF64($l3 + 384, $l4 * (3.0));
$l7 = $l4 + $l4;
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l3 + 376, $l7 + $t6);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l3 + 368, $t7 - $l7);
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l3 + 360, $t8 - $l4);
F1853::run($l0, ($l3 + 360) & 0xFFFFFFFF, $l2);
F1860::run($l0);
$__bloodpdfEngineG0 = ($l3 + 704) & 0xFFFFFFFF;
}
}
