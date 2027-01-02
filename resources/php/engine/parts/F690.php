<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F690 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((\abs($l1)) <= (0.5)))) { goto B17; }
if ((($l4 > 31))) { goto B17; }
$t2 = namespace\__loadI64($l2 + 264);
$l6 = (namespace\__loadI32($l0 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B16; }
$l6 = ((namespace\__loadI32($l2 + 256)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = namespace\__loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t7 = namespace\__loadI328U($l0 + 106);
if (($t6 | ($t7 & 255))) { goto B17; }
if (((((namespace\__loadI328U($l6 + 3060)) & 6) === 2))) { goto B17; }
if (((namespace\__loadI328U($l6 + 3111)))) { goto B17; }
$l7 = 0.0;
$l8 = (namespace\__loadF64($l0 + 16));
$l1 = $l1 + $l8;
if (((((int)(($l1 >= (0.0)))) === 0))) { goto B40; }
$l7 = $l1;
if ((($l1 != (0.0)))) { goto B40; }
$l7 = 0.0;
B40:
namespace\__storeF64($l0 + 16, $l7);
$l1 = $l7 - $l8;
$l6 = (namespace\__loadI32($l0 + 92));
if ((($l6 === 4294967295))) { goto B53; }
$l9 = (namespace\__loadI64($l3 + 8));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B53; }
$l10 = (namespace\__loadI32($l3));
$l11 = ($l10 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 112)) !== 1))) { goto B53; }
$l7 = 0.0;
$t23 = namespace\__loadF64($l11 + 136);
$l8 = $l1 + $t23;
if (((((int)(($l8 >= (0.0)))) === 0))) { goto B69; }
$l7 = $l8;
if ((($l8 != (0.0)))) { goto B69; }
$l7 = 0.0;
B69:
$l8 = (namespace\__loadF64($l11 + 144));
$l12 = (namespace\__loadF64($l11 + 128));
$l13 = (namespace\__loadF64($l11 + 120));
if ((((namespace\__loadI64($l3 + 16)) !== 0))) { goto B85; }
namespace\__store24($l5 + 8, 0, $l9, $l10);
namespace\f144(($l5 + 8) & 0xFFFFFFFF, $l9, $l9, 2492784401);
$l10 = (namespace\__loadI32($l5 + 8));
$l9 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l3, (namespace\__loadI64($l5 + 24)), $l9, $l10);
B85:
$l6 = ($l10 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64($l6 + 144, $l8);
namespace\__storeF64($l6 + 136, $l7);
namespace\__storeF64($l6 + 128, $l12);
namespace\__storeF64($l6 + 120, $l13);
namespace\__storeI328($l6 + 112, 1);
B53:
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32($l0 + 32));
$l4 = 0;
$l14 = (namespace\__loadI64($l0 + 40));
$l15 = $l14;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l9))) { goto B17; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B15; }
if ((((namespace\__loadI64($l0 + 48)) !== 0))) { goto B125; }
namespace\__store24($l5 + 8, 0, $l15, $l6);
namespace\f528(($l5 + 8) & 0xFFFFFFFF, $l15, $l15, 2492784401);
$l6 = (namespace\__loadI32($l5 + 8));
$l15 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l0 + 32, (namespace\__loadI64($l5 + 24)), $l15, $l6);
B125:
F690::run(($l6 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l11);
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B17:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B16:
namespace\f48(1246392200, 14);
namespace\__trap();
B15:
namespace\f48(1246392200, 125);
namespace\__trap();
}
}
