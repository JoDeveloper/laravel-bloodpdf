<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1874 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B11; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l2 = ($l15 + ((($l14 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($l12 & 1)) { goto B8; }
if ((((namespace\__loadI328U((($l2 + 3051) & 0xFFFFFFFF))) === 0))) { goto B8; }
if ((((namespace\__loadI328U($l2 + 3062)) === 0))) { goto B29; }
$l12 = (F1495::run($l8));
if (($l11 & 1)) { goto B29; }
if (($l12 & 1)) { goto B29; }
$l12 = ($l2 + 2720) & 0xFFFFFFFF;
if (((((F1868::run($l12, ($l2 + 2736) & 0xFFFFFFFF, ($l2 + 2752) & 0xFFFFFFFF, ($l2 + 2768) & 0xFFFFFFFF)) & 1) === 0))) { goto B29; }
if (((((int)(((F1627::run($l12)) > (0.0)))) === 0))) { goto B29; }
if ((((namespace\__loadI64($l1 + 40)) !== 1))) { goto B29; }
$l12 = (namespace\__loadI32($l1 + 32));
$l16 = (namespace\__loadF64($l12));
$l17 = (namespace\__loadF64($l7));
if ((($l16 > ($l17 + (0.001))))) { goto B29; }
$l18 = (namespace\__loadF64($l12 + 8));
$l19 = (namespace\__loadF64($l7 + 8));
if ((($l18 > ($l19 + (0.001))))) { goto B29; }
$t25 = namespace\__loadF64($l12 + 16);
$t26 = namespace\__loadF64($l7 + 16);
if (((($l16 + $t25) < (($l17 + $t26) + (-0.001))))) { goto B29; }
$t28 = namespace\__loadF64($l12 + 24);
$t29 = namespace\__loadF64($l7 + 24);
if (((($l18 + $t28) < (($l19 + $t29) + (-0.001))))) { goto B29; }
$l12 = (namespace\__loadI32($l12 + 84));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B10; }
$l12 = ($l15 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l12 + 3065)))) { goto B29; }
if ((((namespace\__loadF64($l12 + 2816)) != (1.0)))) { goto B29; }
if ((((namespace\__loadI328U($l12 + 3051)) !== 255))) { goto B29; }
if (((namespace\__loadI328U($l12 + 3133)))) { goto B29; }
if (((((F1495::run(($l12 + 760) & 0xFFFFFFFF)) & 1) === 0))) { goto B29; }
if (((F164::run($l12)) & 1)) { goto B29; }
if (((namespace\__loadI328U($l12)))) { goto B29; }
if ((((namespace\__loadI64((($l12 + 1960) & 0xFFFFFFFF))) !== 0))) { goto B29; }
if (((F599::run($l12)) & 1)) { goto B29; }
if ((((namespace\__loadI328U($l12 + 3068)) === 0))) { goto B8; }
B29:
if ((((namespace\__loadI328U($l1 + 106)) !== 12))) { goto B9; }
if (((F1495::run($l10)) & 1)) { goto B9; }
F1012::run($l0, $l9, $l10);
$t57 = namespace\__loadI32($l2 + 3048);
F1869::run($l0, $l9, $t57);
F1482::run($l0);
goto B8;
B11:
namespace\f48(67117142, 2);
namespace\__trap();
B10:
namespace\f48(2074831987, 67);
namespace\__trap();
B9:
$t58 = namespace\__loadI32($l2 + 3048);
F1629::run($l0, $l9, $l10, $t58);
B8:
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
F1951::run($l0, $l2, (($l1 !== 4294967295)) ? (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l1 : 4294967295) : 4294967295, $l3, $l4, $l5, $l6, $l8, $l9, $l10, 0);
}
}
