<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1166 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 1;
do {
$t0 = F1225::run($l0, $l1);
$t1 = $t0 & 1;
if ($t1) { break 1; }
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = __add64(((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3), -3);
$t4 = ((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
do {
$t5 = ($l4 & 0xFFFFFFFF);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = F21::run((($l3 < -6917529027641081856)) ? $l0 : $t6, 1056982, 3);
$t8 = $t7;
if ($t8) { break 2; }
break 3;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI32(((($l3 < -6917529027641081856)) ? $l0 : $t9));
$t11 = ($t10 === 1752457581);
if ($t11) { break 2; }
} while (false);
$t12 = F1228::run($l0);
$l2 = $t12;
} while (false);
return $l2;
}
}
