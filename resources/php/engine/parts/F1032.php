<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1032 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = 0;
if ((((128 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 === 0))) { goto B6; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B6; }
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l2;
if ((!(($l8 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B6; }
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = namespace\__loadI64((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (((($t7 & ($t9 ^ -1)) !== 0))) { goto B6; }
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l8 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B5; }
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t15 = namespace\__loadI64((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (((($t13 & ($t15 ^ -1)) !== 0))) { goto B6; }
$l6 = (F1675::run($l0, $l1, $l2, $l3, (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1)), $l4, $l5));
B6:
$s0 = $l6;
return $s0;
B5:
namespace\f48(1654532309, 43);
namespace\__trap();
}
}
