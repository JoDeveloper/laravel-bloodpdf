<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F598 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l4 = -1;
if ((($l2 === 0))) { goto B23; }
$l5 = (namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF)));
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B23; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l6 === 0))) { goto B23; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = namespace\__rotl64((namespace\__mul64($l3, -3372029247567499371)), 32);
$t6 = (\is_int($v64 = $l5 + 4294967294) ? $v64 : namespace\__add64($l5, 4294967294));
$l5 = $l7 & ((\is_int($v64 = $l5 + -2) ? $v64 : namespace\__add64($l5, -2)));
$l8 = ($t5 + ((((($t6 & $l5) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
$l10 = (($l7 & 0xFFFFFFFF)) >> (25 & 31);
if (($addr = $l8 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 4) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 5) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 7) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 9) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 10) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 13) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 14) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l8 + 15) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (\ord($__bloodpdfEngineM[$addr]));
$l8 = (namespace\f584((0 - ((int)(($l9 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l10)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l10)))) & 0xFFFFFFFF));
if ((($l8 === 0))) { goto B36; }
$l5 = namespace\__add64(($l5 << (3 & 63)), ((namespace\__ctz32($l8))));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B23; }
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l4 = $l8;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B35; }
if ((((namespace\__loadI32((($l1 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === $l3))) { goto B23; }
goto B35;
B36:
if (((namespace\f584((0 - ((int)(($l9 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l11 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l12 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF)))) { goto B23; }
B35:
$l4 = (F2295::run($l0, $l1, $l2, $l3, $l7));
B23:
return $l4;
}
}
