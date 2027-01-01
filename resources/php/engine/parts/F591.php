<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F591 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l9 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l1 + 2144) & 0xFFFFFFFF;
F596::run(($l9 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l1 + 1304) & 0xFFFFFFFF, $l10, ($l1 + 2616) & 0xFFFFFFFF);
do {
if (($addr = $l1 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$t2 = (($l7 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
F48::run(1118131758, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l9 + 112) & 0xFFFFFFFF, ($t3 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 136, $t4);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 120, $t5);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 128, ($l6 & 1) ? $t6 : (0.0));
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l9 + 112, ($l5 & 1) ? $t7 : (0.0));
$t8 = F144::run($l10, ($l9 + 112) & 0xFFFFFFFF);
__storeI32($l9 + 96, $t8);
__copy($__bloodpdfEngineM, $l0, ($l9 + 8) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l9 + 208) & 0xFFFFFFFF;
}
}
