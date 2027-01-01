<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1945 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = 0;
do {
do {
if (($addr = $l3 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l6 = $l5;
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l5 = ($l1 + ((($l5 * 136) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
$l2 = 0;
if (($addr = $l5 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t6 !== $t7);
if ($t8) { break 2; }
if (($addr = $l5 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l3 = (int)(($t9 === $t10));
$l2 = ($l3) ? $l6 : 0;
$l4 = $l3;
break 2;
} while (false);
$l2 = 0;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l4);
}
}
