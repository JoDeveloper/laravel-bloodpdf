<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1934 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l3 = 0;
$l5 = 1;
break 2;
} while (false);
F2633::run($l4, $l1, $l3, $l5, $l2);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($t4 === 0));
$l3 = ($l1) ? 0 : $t3;
$l5 = $l1;
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
