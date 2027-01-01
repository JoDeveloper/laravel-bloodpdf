<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F670 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B17; }
$l5 = (($l1 >> 9) & 36028797018963967);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B16; }
$l1 = $l1 & 511;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l8 = ($l5 & 0xFFFFFFFF);
$l9 = ($l7 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B15; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l9 = ($l1 & 0xFFFFFFFF);
$l11 = ($l10 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l13 = (namespace\__loadF32($l11 + 8));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B49; }
namespace\__store24($l4 + 8, 0, $l6, $l7);
F107::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 4218972693);
$l7 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0, (namespace\__loadI64($l4 + 24)), $l5, $l7);
$l10 = ($l7 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l10 + 8));
$l10 = (namespace\__loadI32($l10));
B49:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B14; }
$l13 = namespace\__f32(($l2 + $l13));
$l7 = ($l7 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B77; }
namespace\__store24($l4 + 8, 0, $l5, $l10);
F108::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 4218972693);
$l10 = (namespace\__loadI32($l4 + 8));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l7, (namespace\__loadI64($l4 + 24)), $l5, $l10);
B77:
namespace\__storeF32((((($l10 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l13);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l0 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B13; }
$l2 = $l3 + $l12;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B111; }
namespace\__store24($l4 + 8, 0, $l5, $l8);
F108::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 4218972693);
$l8 = (namespace\__loadI32($l4 + 8));
$l1 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0, (namespace\__loadI64($l4 + 24)), $l1, $l8);
B111:
namespace\__storeF64((($l8 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
B17:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
B16:
namespace\f48(2109486346, 18);
namespace\__trap();
B15:
namespace\f48(2109486346, 14);
namespace\__trap();
B14:
namespace\f48(2109486346, 21);
namespace\__trap();
B13:
namespace\f48(2109486346, 35);
namespace\__trap();
}
}
