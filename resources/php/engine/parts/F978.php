<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F978 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = 0;
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = ($l4 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 1) === 0))) { goto B13; }
if ((((namespace\__loadI32($l5 + 16)) === 0))) { goto B13; }
$l5 = (namespace\__loadI32($l5));
if ((($l5 === 4294967295))) { goto B25; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
if (((namespace\__loadI328U((((($l4 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF))))) { goto B13; }
B25:
$l3 = 1;
if (((F979::run($l0, $l1, 1247376)) & 1)) { goto B13; }
$l3 = (F979::run($l0, $l1, 1240696));
B13:
$s0 = $l3;
return $s0;
B6:
namespace\f48(1776564397, 1);
namespace\__trap();
B5:
namespace\f48(1776564397, 21);
namespace\__trap();
}
}
