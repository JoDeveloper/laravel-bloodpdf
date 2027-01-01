<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F666 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((\abs($l1)) <= (0.5)))) { goto B20; }
if ((($l4 > 31))) { goto B20; }
$t2 = namespace\__loadI64($l2 + 264);
$l6 = (namespace\__loadI32($l0 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B19; }
$l6 = ((namespace\__loadI32($l2 + 256)) + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = namespace\__loadI328U((($l6 + 1464) & 0xFFFFFFFF));
$t7 = namespace\__loadI328U($l0 + 102);
if (($t6 | $t7)) { goto B20; }
if (((((namespace\__loadI328U($l6 + 3036)) & 6) === 2))) { goto B20; }
if (((namespace\__loadI328U($l6 + 3087)))) { goto B20; }
$l7 = 0.0;
$l8 = (namespace\__loadF64($l0 + 16));
$l1 = $l1 + $l8;
if (((((int)(($l1 >= (0.0)))) === 0))) { goto B43; }
$l7 = $l1;
if ((($l1 != (0.0)))) { goto B43; }
$l7 = 0.0;
B43:
namespace\__storeF64($l0 + 16, $l7);
$l1 = $l7 - $l8;
$l6 = (namespace\__loadI32($l0 + 92));
if ((($l6 === 4294967295))) { goto B56; }
$l9 = (namespace\__loadI64($l3 + 8));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B56; }
$l10 = (namespace\__loadI32($l3));
$l11 = ($l10 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l11 + 112) & 0xFFFFFFFF))) !== 1))) { goto B56; }
$l12 = ($l11 + 144) & 0xFFFFFFFF;
$l13 = ($l11 + 128) & 0xFFFFFFFF;
$l14 = ($l11 + 120) & 0xFFFFFFFF;
$l7 = 0.0;
$t23 = namespace\__loadF64((($l11 + 136) & 0xFFFFFFFF));
$l8 = $l1 + $t23;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B75; }
$l7 = $l8;
if ((($l8 != (0.0)))) { goto B75; }
$l7 = 0.0;
B75:
$l8 = (namespace\__loadF64($l12));
$l15 = (namespace\__loadF64($l13));
$l16 = (namespace\__loadF64($l14));
if ((((namespace\__loadI64($l3 + 16)) !== 0))) { goto B91; }
namespace\__store24($l5 + 8, 0, $l9, $l10);
namespace\f149(($l5 + 8) & 0xFFFFFFFF, $l9, $l9, 2492784401);
$l10 = (namespace\__loadI32($l5 + 8));
$l9 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l3, (namespace\__loadI64($l5 + 24)), $l9, $l10);
B91:
$l6 = ($l10 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l6 + 144) & 0xFFFFFFFF), $l8);
namespace\__storeF64((($l6 + 136) & 0xFFFFFFFF), $l7);
namespace\__storeF64((($l6 + 128) & 0xFFFFFFFF), $l15);
namespace\__storeF64((($l6 + 120) & 0xFFFFFFFF), $l16);
namespace\__storeI328((($l6 + 112) & 0xFFFFFFFF), 1);
B56:
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l0 + 32));
$l4 = 0;
$l17 = (namespace\__loadI64($l0 + 40));
$l18 = $l17;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l9))) { goto B20; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B18; }
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B131; }
namespace\__store24($l5 + 8, 0, $l18, $l6);
namespace\f519(($l5 + 8) & 0xFFFFFFFF, $l18, $l18, 2492784401);
$l6 = (namespace\__loadI32($l5 + 8));
$l18 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 32, (namespace\__loadI64($l5 + 24)), $l18, $l6);
B131:
F666::run(($l6 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l11);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
B20:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B19:
namespace\f48(1246392200, 14);
namespace\__trap();
B18:
namespace\f48(1246392200, 125);
namespace\__trap();
}
}
