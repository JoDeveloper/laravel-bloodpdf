<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F857 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((($l4 !== ((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3)))) { goto B9; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B29; }
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
if ((!((16 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B33; }
$s0 = (int)(((namespace\f21($l0, (($l5 < -6917529027641081856)) ? $l1 : $l6, ($l4 & 0xFFFFFFFF))) === 0));
return $s0;
B33:
$t10 = namespace\__loadI64($l0);
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
$t11 = namespace\__loadI64($l1);
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$t12 = namespace\__loadI64((($l0 + $l2) & 0xFFFFFFFF));
$t13 = namespace\__loadI64((($l1 + $l2) & 0xFFFFFFFF));
$s0 = ((int)(($t10 === $t11))) & ((int)(($t12 === $t13)));
return $s0;
B29:
if ((((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B8; }
if (((((int)(($l4 === 0))) === 0))) { goto B51; }
$s0 = 1;
return $s0;
B51:
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
if ((($t16 !== $t17))) { goto B9; }
$l6 = (((($l4 >> 1) & 9223372036854775807)) & 0xFFFFFFFF);
$t19 = namespace\__loadI328U((($l0 + $l6) & 0xFFFFFFFF));
$t20 = namespace\__loadI328U((($l1 + $l6) & 0xFFFFFFFF));
if ((($t19 !== $t20))) { goto B9; }
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$t22 = namespace\__loadI328U((($l0 + $l2) & 0xFFFFFFFF));
$t23 = namespace\__loadI328U((($l1 + $l2) & 0xFFFFFFFF));
$l2 = (int)(($t22 === $t23));
B9:
$s0 = $l2;
return $s0;
B8:
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l7;
$t24 = namespace\__loadI32($l0);
$l1 = (($l5 < -6917529027641081856)) ? $l1 : $l6;
$t25 = namespace\__loadI32($l1);
$l2 = ((($l4 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF;
$t26 = namespace\__loadI32((($l0 + $l2) & 0xFFFFFFFF));
$t27 = namespace\__loadI32((($l1 + $l2) & 0xFFFFFFFF));
return ((int)(($t24 === $t25))) & ((int)(($t26 === $t27)));
}
}
