<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1405 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F1406::run(($l9 + 32) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t0;
F1406::run(($l9 + 16) & 0xFFFFFFFF, $l2 + (1.0), $l3, $l4, $l5, $l6, $l7, $l8);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1;
F1406::run($l9, $l2, $l3 + (1.0), $l4, $l5, $l6, $l7, $l8);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3;
$l7 = $t2 - $l8;
__storeF64($l9 + 56, $l7);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4 - $l8;
__storeF64($l9 + 72, $l6);
__storeF64($l9 + 88, $l8 - (($l2 * $l7) + ($l3 * $l6)));
$l8 = $l11 - $l10;
__storeF64($l9 + 48, $l8);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5 - $l10;
__storeF64($l9 + 64, $l7);
__storeF64($l9 + 80, $l10 - (($l2 * $l8) + ($l3 * $l7)));
F1407::run($l0, ($l9 + 48) & 0xFFFFFFFF);
F1408::run($l0, $l1);
F1409::run($l0);
$__bloodpdfEngineG0 = ($l9 + 96) & 0xFFFFFFFF;
}
}
