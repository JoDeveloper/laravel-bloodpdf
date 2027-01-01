<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2286 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$t2 = (($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t4;
$t5 = __ltu64(((\is_int($v64 = $l5 - $l1) ? $v64 : __sub64($l5, $l1))), $l7);
if ($t5) { break 1; }
$t6 = ($l7 !== 0);
if ($t6) { break 2; }
$l3 = 1;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (($l6 < -6917529027641081856)) ? $l2 : $t7;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = (((($l4 < -6917529027641081856)) ? $l0 : $t8) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t9 = ((3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l3 = (((($l7 >> 1) & 9223372036854775807)) & 0xFFFFFFFF);
$t12 = __loadI328U((($l0 + $l3) & 0xFFFFFFFF));
$t13 = __loadI328U((($l2 + $l3) & 0xFFFFFFFF));
$l3 = ((($l7 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t14 = __loadI328U((($l0 + $l3) & 0xFFFFFFFF));
$t15 = __loadI328U((($l2 + $l3) & 0xFFFFFFFF));
$s0 = (((int)(($t10 === $t11))) & ((int)(($t12 === $t13)))) & ((int)(($t14 === $t15)));
return $s0;
} while (false);
do {
$t16 = ((7 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ((($l7 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t19 = __loadI32((($l0 + $l3) & 0xFFFFFFFF));
$t20 = __loadI32((($l2 + $l3) & 0xFFFFFFFF));
$s0 = ((int)(($t17 === $t18))) & ((int)(($t19 === $t20)));
return $s0;
} while (false);
do {
$t21 = ((16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = ((($l7 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t24 = __loadI64((($l0 + $l3) & 0xFFFFFFFF));
$t25 = __loadI64((($l2 + $l3) & 0xFFFFFFFF));
$s0 = ((int)(($t22 === $t23))) & ((int)(($t24 === $t25)));
return $s0;
} while (false);
$t26 = F2571::run($l0, $l7, $l2, $l7);
return $t26;
}
}
