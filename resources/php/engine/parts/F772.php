<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F772 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((($l2 & 1) === 0))) { goto B18; }
if (($l3 & 1)) { goto B17; }
B18:
$t2 = namespace\__loadI32($l1 + 84);
$t3 = namespace\__loadI32($l1 + 88);
namespace\__storeI64($l1 + 84, (F761::run($t2, $t3, $l2, $l3, ($l0 + 1304) & 0xFFFFFFFF, ($l0 + 2144) & 0xFFFFFFFF)));
B17:
namespace\__storeF64($l1 + 24, $l4);
$l2 = (namespace\__loadI32($l1 + 92));
if ((($l2 === 4294967295))) { goto B31; }
$l6 = (namespace\__loadI64($l0 + 2624));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B31; }
$l7 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI328U((((($l7 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF))) === 0))) { goto B31; }
$t12 = namespace\__loadI64($l0 + 2280);
$l3 = (namespace\__loadI32($l1 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN)))) { goto B30; }
$l3 = ((namespace\__loadI32($l0 + 2272)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64($l3 + 64));
$l9 = (namespace\__loadF64($l1 + 8));
$l10 = (namespace\__loadF64($l3 + 32));
$l11 = (namespace\__loadF64($l1));
$l12 = 0.0;
$l13 = (namespace\__loadF64($l3 + 80));
$l14 = (namespace\__loadF64($l3 + 48));
$l15 = 0.0;
$t22 = namespace\__loadF64($l1 + 16);
$l16 = (namespace\__loadF64($l3 + 88));
$t24 = namespace\__loadF64($l3 + 72);
$l17 = (namespace\__loadF64($l3 + 56));
$t26 = namespace\__loadF64($l3 + 40);
$l18 = ((($t22 - $l16) - $t24) - $l17) - $t26;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B66; }
$l15 = $l18;
if ((($l18 != (0.0)))) { goto B66; }
$l15 = 0.0;
B66:
$l9 = $l8 + $l9;
$l11 = $l16 + $l11;
$l4 = ((($l4 - $l8) - $l13) - $l10) - $l14;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B84; }
$l12 = $l4;
if ((($l4 != (0.0)))) { goto B84; }
$l12 = 0.0;
B84:
$l4 = $l10 + $l9;
$l8 = $l17 + $l11;
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B95; }
namespace\__store24($l5 + 8, 0, $l6, $l7);
namespace\f149(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2085421369);
$l7 = (namespace\__loadI32($l5 + 8));
$l6 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l5 + 24)), $l6, $l7);
B95:
$l1 = ($l7 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l1 + 144) & 0xFFFFFFFF), $l12);
namespace\__storeF64((($l1 + 136) & 0xFFFFFFFF), $l15);
namespace\__storeF64((($l1 + 128) & 0xFFFFFFFF), $l4);
namespace\__storeF64((($l1 + 120) & 0xFFFFFFFF), $l8);
namespace\__storeI328((($l1 + 112) & 0xFFFFFFFF), 1);
B31:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B30:
namespace\f48(1042710684, 57);
namespace\__trap();
}
}
