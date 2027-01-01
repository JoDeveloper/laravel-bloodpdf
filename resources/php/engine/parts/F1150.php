<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1150 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$t0 = namespace\__loadI6416U($l3 + 20);
$l10 = (namespace\__loadI6432U($l3 + 4));
$l11 = (\is_int($v64 = $t0 + $l10) ? $v64 : namespace\__add64($t0, $l10));
$l12 = (int)((($l11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)));
if (($addr = $l3 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B11; }
if (($addr = $l0 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B11; }
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B11; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l13 + 1488) & 0xFFFFFFFF))))) { goto B27; }
if ((((namespace\__loadI328U((($l13 + 1560) & 0xFFFFFFFF))) === 0))) { goto B11; }
B27:
F2489::run($l0, $l1, $l2, $l8, 0);
B11:
$l4 = ($l12) ? $l11 : $l4;
$l14 = 0.0;
$l15 = 0.0;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l8 - $t14;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B42; }
$l15 = $l8;
if ((($l8 != (0.0)))) { goto B42; }
$l15 = 0.0;
B42:
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
F1805::run($l0, $l1, $l2, $t17, $l15);
$l4 = ($l7 & 1) ? (namespace\__sub64($l4, (((int)(($l4 !== 0)))))) : $l10;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B56; }
$l14 = (namespace\__loadF64((($l5 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B56:
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l8 = $l9 - $l16;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l15 = $l14 - $l9;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B73; }
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B72; }
B73:
F113::run($l0, $l2, $l15, $l8);
goto B71;
B72:
if ((($l15 != (0.0)))) { goto B86; }
if ((($l8 == (0.0)))) { goto B71; }
B86:
namespace\__storeF64($l2 + 8, $l8 + $l16);
namespace\__storeF64($l2, $l15 + $l9);
$l3 = ($l0 + 2776) & 0xFFFFFFFF;
$l4 = (namespace\__loadI6416U($l2 + 100));
$l6 = (namespace\__loadI6432U($l2 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B71; }
F670::run($l3, $l6, $l15, $l8);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B71:
}
}
