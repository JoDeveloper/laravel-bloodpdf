<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1175 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l10 = (namespace\__loadI6416U($l3 + 20));
$l11 = (namespace\__loadI6432U($l3 + 4));
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F907::run($l0, $l2, $t2);
$l10 = (\is_int($v64 = $l10 + $l11) ? $v64 : namespace\__add64($l10, $l11));
$l12 = (int)((($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)));
if (($addr = $l3 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B16; }
if (($addr = $l0 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B16; }
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B16; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l13 + 1512) & 0xFFFFFFFF))))) { goto B32; }
if ((((namespace\__loadI328U((($l13 + 1584) & 0xFFFFFFFF))) === 0))) { goto B16; }
B32:
F2592::run($l0, $l1, $l2, $l8, 0);
B16:
$l4 = ($l12) ? $l10 : $l4;
$l14 = 0.0;
$l15 = 0.0;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l8 - $t15;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B47; }
$l15 = $l8;
if ((($l8 != (0.0)))) { goto B47; }
$l15 = 0.0;
B47:
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
F1817::run($l0, $l1, $l2, $t18, $l15);
$l4 = ($l7 & 1) ? (namespace\__sub64($l4, (((int)(($l4 !== 0)))))) : $l11;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B61; }
$l14 = (namespace\__loadF64((($l5 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B61:
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l8 = $l9 - $l16;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l15 = $l14 - $l9;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B78; }
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === 4294967295))) { goto B77; }
B78:
F580::run($l0, $l2, $l15, $l8);
goto B76;
B77:
if ((($l15 != (0.0)))) { goto B91; }
if ((($l8 == (0.0)))) { goto B76; }
B91:
namespace\__storeF64($l2 + 8, $l8 + $l16);
namespace\__storeF64($l2, $l15 + $l9);
$l3 = ($l0 + 2776) & 0xFFFFFFFF;
$l4 = (namespace\__loadI6416U($l2 + 104));
$l11 = (namespace\__loadI6432U($l2 + 100));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B76; }
F694::run($l3, $l11, $l15, $l8);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B76:
}
}
