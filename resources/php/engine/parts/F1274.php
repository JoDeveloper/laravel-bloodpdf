<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1274 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l7 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = namespace\__loadI32($l3 + 88);
$l8 = ($l0 + 3024) & 0xFFFFFFFF;
F537::run(($l7 + 128) & 0xFFFFFFFF, $t0, $l8);
$l9 = (namespace\__loadI64($l0 + 736));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B16; }
$l10 = (namespace\__loadF64($l3 + 16));
$l11 = (namespace\__loadF64($l7 + 136));
$l12 = (namespace\__loadF64($l7 + 152));
$t6 = namespace\__loadF64($l3 + 24);
$l13 = (namespace\__loadF64($l7 + 128));
$t8 = namespace\__loadF64($l7 + 144);
$l14 = ($t6 + $l13) + $t8;
$l15 = $l14;
$l16 = (namespace\__loadI32($l0 + 728));
$l4 = ($l16 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 3062)))) { goto B33; }
$l15 = $l14;
if (((namespace\__loadI328U($l4 + 3063)))) { goto B33; }
$l15 = $l14;
if (((namespace\__loadI328U($l4 + 3064)))) { goto B33; }
$t16 = namespace\__loadI64($l0 + 4360);
F1365::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l8, ($l0 + 2776) & 0xFFFFFFFF, $t16, $l16, $l9, 0);
$l15 = $l14;
if ((((namespace\__loadI64($l7 + 8)) !== 1))) { goto B33; }
$t19 = namespace\__loadI64($l7 + 16);
$t20 = namespace\__loadF64($l3 + 8);
$l15 = (namespace\f290($l13 + ((\unpack('e', \pack('q', $t19))[1]) - $t20), 0.0, $l14));
B33:
$t22 = namespace\__loadI32($l4 + 1976);
$t23 = namespace\__loadI64((($l4 + 1984) & 0xFFFFFFFF));
$t24 = namespace\__loadI3216U($l4 + 3036);
$t25 = namespace\__loadI328U($l4 + 3073);
$l0 = (F1239::run($l1, $t22, $t23, $t24, $t25, 100.0));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B15; }
F1251::run(($l7 + 96) & 0xFFFFFFFF, $l1, ($l16 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF);
F1272::run(($l7 + 24) & 0xFFFFFFFF, $l4);
$t28 = F1240::run($l1, $l0, $l4);
$t29 = namespace\__loadF64($l7 + 96);
$t30 = namespace\__loadF64($l7 + 104);
$t31 = namespace\__loadF64($l7 + 112);
$t32 = namespace\__loadF64($l7 + 120);
F1366::run($l2, $l3, $l15, ($l7 + 24) & 0xFFFFFFFF, $l0, ($l10 + $l12) + $l11, $l14, $t28, $t29, $t30, $t31, $t32, $l6);
$__bloodpdfEngineG0 = ($l7 + 160) & 0xFFFFFFFF;
return;
B16:
namespace\f48(497889575, 26);
namespace\__trap();
B15:
namespace\f48(497889575, 92);
namespace\__trap();
}
}
