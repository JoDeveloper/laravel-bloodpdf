<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F483 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI3216U((((($t3 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l1 = $t4;
$t5 = !(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($t6 + ((($l1 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l4 < -6917529027641081856));
$l5 = ($l1) ? (((($l4 >> 56) & 255)) & 31) : $t8;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t9;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l4 < -6917529027641081856));
$t11 = ($l5 !== (($l6) ? (((($l4 >> 56) & 255)) & 31) : $t10));
if ($t11) { break 1; }
do {
$t12 = ($l5 === 0);
if ($t12) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = F21::run(($l1) ? $l0 : $t13, ($l6) ? $l2 : $t14, ($l5 & 0xFFFFFFFF));
$t16 = $t15;
if ($t16) { break 2; }
} while (false);
$l3 = 1;
} while (false);
return $l3;
}
}
