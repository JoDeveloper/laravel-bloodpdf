<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F682 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI64($l0 + 2696));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B20; }
$l7 = ($l3 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B17; }
$l8 = (namespace\__loadI32($l0 + 2688));
if ((((namespace\__loadI32((($l8 + ((($l1 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 88)) !== $l7))) { goto B20; }
$l7 = (namespace\__loadI32($l0 + 3448));
$l9 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l9 === 0))) { goto B19; }
$l10 = $l3;
$l11 = (\is_int($v64 = $l10 - $l7) ? $v64 : namespace\__sub64($l10, $l7));
$t8 = namespace\__loadI32($l0 + 2864);
$l7 = (((((($l3 * 920) & 0xFFFFFFFF)) + $t8) & 0xFFFFFFFF) + 808) & 0xFFFFFFFF;
$l12 = namespace\__sub64($l10, (((($l3 > $l9)) ? $l3 : $l9)));
$l13 = (namespace\__loadI64($l0 + 2872));
$l13 = namespace\__sub64($l10, (((($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l10));
$l14 = (namespace\__loadF64($l0 + 3368));
$l15 = (namespace\__loadF64($l0 + 3384));
$l16 = (namespace\__loadF64($l0 + 3376));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l10))) { goto B20; }
if ((($l13 === $l10))) { goto B18; }
if (((namespace\__loadI328U((($l7 + 108) & 0xFFFFFFFF))))) { goto B60; }
$l9 = (int)(($l10 === 0));
$l17 = ($l9) ? $l4 : $l16;
$l18 = $l14;
if ((($l11 === $l10))) { goto B67; }
$l18 = (namespace\__loadF64((($l7 + 48) & 0xFFFFFFFF))) - $l15;
B67:
if (((((int)((($l18 - $l17) < (0.01)))) === 0))) { goto B59; }
B60:
$l7 = ($l7 + 920) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
continue 1;
B59:
break;
}
if (($l9)) { goto B20; }
if ((((namespace\__loadI64($l0 + 2704)) !== 0))) { goto B85; }
namespace\__store24($l5 + 8, 0, $l6, $l8);
F757::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2212130927);
$l8 = (namespace\__loadI32($l5 + 8));
$l10 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 2688, (namespace\__loadI64($l5 + 24)), $l10, $l8);
B85:
namespace\__storeI32((($l8 + ((($l1 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 88, 0);
$t26 = namespace\__loadF64($l7);
$t27 = namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF));
F668::run($l0, $l1, $l3, $l2 + $t26, $l16 + $t27);
B20:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B19:
namespace\f45(1106065463, 27);
namespace\__trap();
B18:
namespace\f48(1106065463, 36);
namespace\__trap();
B17:
namespace\f45(1106065463, 19);
namespace\__trap();
}
}
