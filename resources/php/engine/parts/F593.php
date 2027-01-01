<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F593 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 32) & 0xFFFFFFFF;
F590::run($l9, $l1);
$l10 = 0.0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t1 - $l6) - $l7;
$t2 = (((int)(($l12 >= (0.0)))) === 0);
if ($t2) { break 1; }
$l10 = $l12;
$t3 = ($l12 != (0.0));
if ($t3) { break 1; }
$l10 = 0.0;
} while (false);
__storeF64($l8 + 32, $l10);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 24, $t4);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 8, $t5);
__storeF64($l8 + 16, $l7 + ($l6 + $l11));
F145::run(($l8 + 40) & 0xFFFFFFFF, 8, ($l8 + 8) & 0xFFFFFFFF, $l4, $l5, 0, 0, $l2);
F406::run($l9, ($l8 + 40) & 0xFFFFFFFF);
F590::run($l9, $l3);
$__bloodpdfEngineG0 = ($l8 + 144) & 0xFFFFFFFF;
}
}
