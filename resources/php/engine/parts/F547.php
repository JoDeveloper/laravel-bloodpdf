<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F547 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l5 = 1.0;
if ((($l4 >= 256))) { goto B12; }
$l5 = 1.0;
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l6 === 4294967295))) { goto B16; }
if (($addr = $l1 + 4360) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B16; }
if (($addr = $l1 + 4352) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 660) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l7 < 2))) { goto B16; }
$t8 = namespace\__loadF64($l0);
$t9 = namespace\__loadF64($l0 + 16);
$l8 = $t8 + $t9;
if (((((int)(($l8 >= ($l3 + (-0.5))))) === 0))) { goto B16; }
$l9 = 0.0;
$l10 = ((\floor(((($l2 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l11 = (float)$l7;
$t11 = namespace\__loadF64($l6 + 568);
$l12 = ((\floor(((((($l11 + (-1.0)) * $t11) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l13 = $l10 - $l12;
if (((((int)(($l13 >= (0.0)))) === 0))) { goto B40; }
$l9 = $l13;
if ((($l13 != (0.0)))) { goto B40; }
$l9 = 0.0;
B40:
$l11 = $l12 + ((((\floor(((((namespace\__fdiv($l9, $l11)) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) * $l11);
if (((((int)(($l11 > ($l10 + (1.0E-6))))) === 0))) { goto B16; }
if (((((F569::run($l0, $l1, $l8 + (-0.5), 0)) & 1) === 0))) { goto B16; }
$l5 = 1.0;
$l11 = namespace\__fdiv($l10, $l11);
if ((($l11 > (1.0)))) { goto B16; }
if ((($l11 != $l11))) { goto B16; }
$l5 = $l11;
if ((($l11 != (1.0)))) { goto B16; }
$l5 = 1.0;
B16:
$l6 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B12; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (F547::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l6));
$l5 = (($l11 < $l5)) ? $l11 : $l5;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B12:
return $l5;
}
}
