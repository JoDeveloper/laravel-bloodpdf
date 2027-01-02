<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F853 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
$l14 = 0.0;
if ((((namespace\__loadI328U($l0 + 3495)) === 1))) { goto B5; }
namespace\__storeI328($l12, 0);
$l12 = (namespace\__loadI32($l0 + 3448));
namespace\__storeI32($l9, $l12);
$l14 = (namespace\__loadF64($l0 + 3368));
namespace\__storeF64($l10, $l14);
$t4 = namespace\__loadI64($l0 + 2872);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B4; }
namespace\__storeI64($l13, 0);
namespace\__storeI64($l11, (namespace\__loadI64((((namespace\__loadI32($l0 + 2864)) + ((($l12 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600)));
$t8 = namespace\__loadI64($l0 + 1592);
$l12 = (namespace\__loadI32($l1 + 84));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B3; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109)) !== 1))) { goto B30; }
$t14 = namespace\__loadI64($l0 + 2328);
$l1 = (namespace\__loadI32($l1 + 88));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B2; }
$l1 = ((namespace\__loadI32($l0 + 2320)) + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t18 = namespace\__loadF64($l1 + 32);
$t19 = namespace\__loadF64($l1 + 64);
$l8 = $l5 + ($t18 + ($l14 + $t19));
goto B29;
B30:
if (((((int)(($l8 > (0.0)))) === 0))) { goto B28; }
if (((((int)(($l6 > (0.0)))) === 0))) { goto B28; }
if (((($l7 & 255) === 0))) { goto B28; }
$l8 = $l8 + $l14;
B29:
namespace\__storeF64($l0 + 3368, $l8);
B28:
if (((((int)(($l6 > (0.0)))) === 0))) { goto B5; }
F844::run($l0, $l2, $l3, $l4, $l5, 0, 0);
B5:
return;
B4:
namespace\f48(1552042955, 20);
namespace\__trap();
B3:
namespace\f48(1552042955, 31);
namespace\__trap();
B2:
namespace\f48(1552042955, 40);
namespace\__trap();
}
}
