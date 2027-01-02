<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2165 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$t0 = namespace\__loadI64($l0 + 2432);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B16; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B16:
$t4 = namespace\__loadI64($l0 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B26; }
$l8 = (namespace\__loadF64($l0 + 4200));
$l9 = (namespace\__loadF64($l0 + 4192));
$l10 = (namespace\__loadF64($l0 + 4184));
$l11 = (namespace\__loadF64($l0 + 4176));
$l12 = (namespace\__loadF64($l0 + 4168));
$l13 = (namespace\__loadF64($l0 + 4160));
$l14 = (namespace\__loadI328U($l0 + 4152));
$l7 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
$l15 = (F915::run($l1, ($l0 + 3024) & 0xFFFFFFFF));
$l16 = (namespace\__loadI64($l0 + 3184));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B25; }
$l5 = $l3 + (($l7) ? ($l5 - $l9) : (0.0));
$l2 = (namespace\__loadI32($l0 + 3176));
$l1 = 0;
if ((((namespace\__loadI64($l0 + 3192)) !== 0))) { goto B57; }
namespace\__store24($l6 + 72, 0, $l16, $l2);
F754::run(($l6 + 72) & 0xFFFFFFFF, $l16, $l16, 1749911695);
$l2 = (namespace\__loadI32($l6 + 72));
$l16 = (namespace\__loadI64($l6 + 80));
$l17 = (namespace\__loadI64($l6 + 88));
namespace\__store24($l0 + 3176, $l17, $l16, $l2);
$l1 = (int)(($l17 === 0));
B57:
$l18 = ($l15 & 0xFFFFFFFF);
$l7 = ($l2 + ((($l18 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l7 + 32, $l8);
namespace\__storeF64($l7 + 24, $l9);
namespace\__storeF64($l7 + 16, $l4);
namespace\__storeF64($l7 + 8, $l5);
namespace\__storeI328($l7, 1);
if (((($l14 & 255) !== 1))) { goto B85; }
namespace\__storeF64($l6 + 64, $l10);
namespace\__storeF64($l6 + 56, $l11);
namespace\__storeF64($l6 + 48, $l4 + $l12);
namespace\__storeF64($l6 + 40, $l3 + $l13);
F2159::run(($l6 + 8) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
namespace\__storeI328($l6, 1);
if ((!(($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B24; }
if ((($l1 === 0))) { goto B96; }
namespace\__store24($l6 + 72, 0, $l16, $l2);
F754::run(($l6 + 72) & 0xFFFFFFFF, $l16, $l16, 1749911695);
$l2 = (namespace\__loadI32($l6 + 72));
$l15 = (namespace\__loadI64($l6 + 80));
namespace\__store24($l0 + 3176, (namespace\__loadI64($l6 + 88)), $l15, $l2);
B96:
namespace\__copy($__bloodpdfEngineM, ((($l2 + ((($l18 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF, $l6, 40);
B85:
$__bloodpdfEngineG0 = ($l6 + 96) & 0xFFFFFFFF;
return;
B26:
namespace\f48(874955847, 6);
namespace\__trap();
B25:
namespace\f48(874955847, 23);
namespace\__trap();
B24:
namespace\f48(874955847, 50);
namespace\__trap();
}
}
