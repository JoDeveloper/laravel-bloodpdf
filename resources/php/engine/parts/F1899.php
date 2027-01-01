<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1899 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
do {
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
$t1 = ($l4 <= (0.0));
if ($t1) { break 1; }
F1300::run(($l5 + 8) & 0xFFFFFFFF, $l1 + $l3, $l2);
F1902::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0.0, 1.5707963267948966);
F1902::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 1.5707963267948966, 3.141592653589793);
F1902::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 3.141592653589793, 4.71238898038469);
F1902::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 4.71238898038469, 6.283185307179586);
F1302::run(($l5 + 8) & 0xFFFFFFFF);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t2);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t3);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t4);
break 2;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
