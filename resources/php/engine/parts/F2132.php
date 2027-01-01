<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2132 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F2184::run($l1, $l2, $l3, $l4);
do {
do {
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = ($l2 !== 0);
if ($t1) { break 1; }
__storeI64($l5 + 40, 0);
__storeI64($l5 + 32, 0);
__storeI64($l5 + 24, 0);
break 2;
} while (false);
$t2 = F267::run($l2, 1, 1743424031);
$l6 = $t2;
__storeI64($l5 + 40, $l2);
__storeI64($l5 + 32, $l2);
__storeI32($l5 + 28, 0);
__storeI6432($l5 + 24, $l6);
F2034::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1637::run($t3, $t4, $t5, $l2);
} while (false);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t6);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t7);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t8);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
