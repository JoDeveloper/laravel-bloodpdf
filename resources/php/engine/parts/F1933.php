<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1933 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 0;
do {
$t0 = (($l0 & 255) !== 1);
if ($t0) { break 1; }
$l3 = 0;
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = __add64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2), -4);
$t3 = ((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
do {
$t4 = ($l5 & 0xFFFFFFFF);
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI32(((($l4 < -6917529027641081856)) ? $l2 : $t5));
$t7 = ($t6 !== 1701273968);
if ($t7) { break 2; }
$l4 = 1;
$l3 = $l0;
break 3;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = F21::run((($l4 < -6917529027641081856)) ? $l2 : $t8, 1053074, 5);
$t10 = $t9;
if ($t10) { break 1; }
$l3 = ($l1 << (32 & 63)) | 1;
} while (false);
$l4 = $l3 & 4294967295;
} while (false);
$l3 = $l4 | ($l3 & -4294967296);
} while (false);
return $l3;
}
}
