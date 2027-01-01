<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F193 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 4);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l3 + 72) & 0xFFFFFFFF, ($t4 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
do {
if (($addr = $l3 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 < 2);
if ($t6) { break 1; }
F244::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$l1 = ($l3 + 16) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l1, ($l3 + 72) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l0, $l1, 56);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
