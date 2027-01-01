<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1870 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
F1549::run($l4, $l0);
$l1 = 0;
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 11))) { goto B19; }
$l5 = ($l6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B19; }
if (($addr = $l0 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 36)) { goto B19; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B19; }
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.0)))) === 0))) { goto B19; }
if ((((namespace\__loadI64((($l5 + 1792) & 0xFFFFFFFF))) !== 0))) { goto B19; }
if (($addr = $l5 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 3))) { goto B19; }
$l6 = (namespace\__loadI328U((($l5 + 3036) & 0xFFFFFFFF)));
if ((($l6 > 4))) { goto B48; }
if ((((1 << ($l6 & 31)) & 0xFFFFFFFF) & 22)) { goto B19; }
B48:
$l1 = 2294967296;
$l0 = (namespace\__loadI32((($l0 + 92) & 0xFFFFFFFF)));
if ((($l0 === 4294967295))) { goto B57; }
if ((!(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B57; }
$l1 = (namespace\__loadI32((((($l2 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B57:
$l1 = (F1668::run($l5, $l1)) ^ 1;
B19:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
B6:
namespace\f48(1706607253, 1);
namespace\__trap();
}
}
