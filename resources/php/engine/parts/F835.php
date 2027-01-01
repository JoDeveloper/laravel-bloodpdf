<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F835 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = 0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($l4 !== ((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3));
if ($t4) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
do {
$t7 = (($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
do {
$t8 = !((16 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
$t9 = F21::run($l0, (($l5 < -6917529027641081856)) ? $l1 : $l6, ($l4 & 0xFFFFFFFF));
$s0 = (int)(($t9 === 0));
return $s0;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t12 = __loadI64((($l0 + $l2) & 0xFFFFFFFF));
$t13 = __loadI64((($l1 + $l2) & 0xFFFFFFFF));
$s0 = ((int)(($t10 === $t11))) & ((int)(($t12 === $t13)));
return $s0;
} while (false);
$t14 = ((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
do {
$t15 = (((int)(($l4 === 0))) === 0);
if ($t15) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t16 !== $t17);
if ($t18) { break 1; }
$l6 = (((($l4 >> 1) & 9223372036854775807)) & 0xFFFFFFFF);
$t19 = __loadI328U((($l0 + $l6) & 0xFFFFFFFF));
$t20 = __loadI328U((($l1 + $l6) & 0xFFFFFFFF));
$t21 = ($t19 !== $t20);
if ($t21) { break 1; }
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t22 = __loadI328U((($l0 + $l2) & 0xFFFFFFFF));
$t23 = __loadI328U((($l1 + $l2) & 0xFFFFFFFF));
$l2 = (int)(($t22 === $t23));
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t26 = __loadI32((($l0 + $l2) & 0xFFFFFFFF));
$t27 = __loadI32((($l1 + $l2) & 0xFFFFFFFF));
return ((int)(($t24 === $t25))) & ((int)(($t26 === $t27)));
}
}
