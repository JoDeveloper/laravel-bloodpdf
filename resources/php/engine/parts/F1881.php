<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1881 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 48);
__storeI328($l3 + 56, 1);
do {
$l4 = $l2 * (1.18);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l2 * (0.38)) + ($l5 + $t1);
$l7 = ($l2 * (0.54)) + ($l6 * (0.22));
$t2 = ($l4 < $l7);
if ($t2) { break 1; }
$t3 = ($l7 != $l7);
if ($t3) { break 1; }
do {
$t4 = ($l4 == $l7);
if ($t4) { break 1; }
$l4 = $l7;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
F1880::run(($l3 + 8) & 0xFFFFFFFF, $l1, ($l2 * (0.08)) + $l4, 0.0);
$l8 = $l2 * (0.04);
$l7 = ($l2 * (-0.24)) - $l5;
__storeF64($l3 + 40, $l8 - $l7);
__storeF64($l3 + 48, $l8 + ($l7 + $l6));
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l3 + 32, ($l2 * (0.11)) + $t5);
$t6 = F74::run(($l3 + 8) & 0xFFFFFFFF, 72, 3826916285);
$l1 = $t6;
__storeI64($l1 + 4, 0);
__storeI32($l1, 1097352);
__storeI64($l1 + 12, 0);
__storeI64($l1 + 20, 0);
__storeI32($l1 + 28, 0);
__storeI328($l1 + 64, 1);
__storeF64($l1 + 56, $l6);
__storeF64($l1 + 48, $l4);
__storeF64($l1 + 40, $l2);
__storeF64($l1 + 32, $l7);
$l4 = $l4 * (0.92);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1882::run(($l3 + 8) & 0xFFFFFFFF, $l4, ($l2 * (0.0325)) + $l7, $t7 - $l4, $l2 * (0.065));
__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 56);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
