<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1603 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l7 = 0;
if ((((128 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B5; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l8 === 0))) { goto B5; }
namespace\__storeI32($l6, ($l8 + 4294967295) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l4 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B4; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (((((F1604::run($l0, $l1, $l2, ($t5 + (((($l4 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5, $l6)) & 1) === 0))) { goto B5; }
$l7 = (F2005::run($l0, $l1, $l2, $l3, $l4, $l5, $l6));
B5:
$s0 = $l7;
return $s0;
B4:
namespace\f48(287087348, 26);
namespace\__trap();
}
}
