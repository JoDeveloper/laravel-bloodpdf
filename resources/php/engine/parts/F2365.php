<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2365 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = __add64(((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t1), -4);
$t2 = ((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
do {
$t3 = ($l2 & 0xFFFFFFFF);
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32(((($l1 < -6917529027641081856)) ? $l0 : $t4));
$t6 = ($t5 !== 1952867692);
if ($t6) { break 2; }
break 3;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = F21::run((($l1 < -6917529027641081856)) ? $l0 : $t7, 1051657, 5);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
return 1;
}
}
