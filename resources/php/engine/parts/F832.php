<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F832 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
$l14 = 0.0;
namespace\__storeI328($l12, 0);
$l12 = (namespace\__loadI32($l0 + 3208));
namespace\__storeI32($l9, $l12);
$l14 = (namespace\__loadF64($l0 + 3144));
namespace\__storeF64($l10, $l14);
$t2 = namespace\__loadI64($l0 + 2648);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B11; }
namespace\__storeI64($l13, 0);
namespace\__storeI64($l11, (namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + ((($l12 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))));
$t6 = namespace\__loadI64($l0 + 1568);
$l12 = (namespace\__loadI32($l1 + 84));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B10; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF))) !== 1))) { goto B26; }
$t12 = namespace\__loadI64($l0 + 2280);
$l12 = (namespace\__loadI32($l1 + 88));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B9; }
$l12 = ((namespace\__loadI32($l0 + 2272)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t16 = namespace\__loadF64($l12 + 32);
$t17 = namespace\__loadF64($l12 + 64);
$l8 = $l5 + ($t16 + ($l14 + $t17));
goto B25;
B26:
if (((((int)(($l8 > (0.0)))) === 0))) { goto B24; }
if (((((int)(($l6 > (0.0)))) === 0))) { goto B24; }
if (((($l7 & 255) === 0))) { goto B24; }
$l8 = $l8 + $l14;
B25:
namespace\__storeF64($l0 + 3144, $l8);
B24:
if (((((int)(($l6 > (0.0)))) === 0))) { goto B53; }
F820::run($l0, $l2, $l3, $l4, $l5, 0, 0);
B53:
return;
B11:
namespace\f48(1552042955, 14);
namespace\__trap();
B10:
namespace\f48(1552042955, 25);
namespace\__trap();
B9:
namespace\f48(1552042955, 34);
namespace\__trap();
}
}
