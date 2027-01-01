<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1869 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
do {
do {
if (($addr = $l4 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t1;
$t2 = ($l7 !== 2);
if ($t2) { break 1; }
__storeF64($l5 + 16, $l6);
__storeF64($l5, $l1);
__storeF64($l5 + 8, $l2);
__storeF64($l5 + 24, $l3 - $l2);
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1853::run($l0, $l5, $t3);
break 2;
} while (false);
$l1 = $l1 + ($l6 * (0.5));
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1970::run($l0, $l1, $l2, $l1, $l3, $t4, $l6, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
