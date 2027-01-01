<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1703 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
if ((($l5 > 255))) { goto B7; }
$l0 = ($l0 + 92) & 0xFFFFFFFF;
$l6 = ($l5 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B7; }
$l7 = 1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 4294967295))) { goto B17; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
$l7 = (int)(((namespace\__loadI32((((($l3 + ((($l5 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF))) === 2294967296));
B17:
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (namespace\__loadI32((($l0 + 4294967288) & 0xFFFFFFFF)));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B28; }
$l5 = 1;
if ((($l7 === 0))) { goto B6; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U((($l7 + 3036) & 0xFFFFFFFF)));
if ((($l8 > 4))) { goto B38; }
if ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 22)) { goto B6; }
B38:
if (($addr = $l7 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B6; }
$l5 = 1;
if (((F1668::run($l7, 2294967296)) & 1)) { goto B6; }
$l9 = (namespace\__loadI64((($l0 + 4294967244) & 0xFFFFFFFF)));
if ((($l9 === 0))) { goto B57; }
$l5 = 1;
if (((F1703::run((namespace\__loadI32((($l0 + 4294967236) & 0xFFFFFFFF))), $l9, $l2, $l3, $l4, $l6)) & 1)) { goto B6; }
B57:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
B28:
break;
}
namespace\f48(580638055, 21);
namespace\__trap();
B7:
$l5 = 0;
B6:
return $l5;
}
}
