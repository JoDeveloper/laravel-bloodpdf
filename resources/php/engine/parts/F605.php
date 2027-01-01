<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F605 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
if ((((namespace\__loadI64($l10)) === 0))) { goto B2; }
if (((($l3 & 1) === 0))) { goto B6; }
$t3 = namespace\__loadI32($l6);
$t4 = namespace\__loadF64($l7);
$t5 = namespace\__loadF64($l0 + 3144);
$t6 = namespace\__loadI64($l8);
$t7 = namespace\__loadI328U($l9);
F613::run($l0, $l1, $l2, $t3, $t4, $t5, $t6, $t7, 0);
B6:
namespace\__storeI64($l10, 0);
namespace\__storeI328($l9, 0);
goto B1;
B2:
namespace\__storeF64($l0 + 3144, (namespace\__loadF64($l7)));
B1:
if (($l5 & 255)) { goto B24; }
F417::run($l0);
goto B23;
B24:
F568::run($l0, $l5);
B23:
$l10 = (namespace\__loadI32($l0 + 3208));
namespace\__storeI32($l6, $l10);
$l2 = (namespace\__loadF64($l0 + 3144));
namespace\__storeF64($l7, $l2);
$t12 = namespace\__loadI64($l0 + 2648);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B39; }
namespace\__storeI64($l8, (namespace\__loadI64((((((namespace\__loadI32($l0 + 2640)) + ((($l10 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))));
if (((namespace\__loadI328U($l9)))) { goto B47; }
$t18 = namespace\__loadI64($l0 + 1568);
$l10 = (namespace\__loadI32($l1 + 84));
if ((!(($l10 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B38; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF))) !== 1))) { goto B46; }
B47:
namespace\__storeF64($l0 + 3144, $l4 + $l2);
B46:
return;
B39:
namespace\f48(286071767, 49);
namespace\__trap();
B38:
namespace\f48(286071767, 59);
namespace\__trap();
}
}
