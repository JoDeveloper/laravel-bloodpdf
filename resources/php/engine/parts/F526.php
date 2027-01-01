<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F526 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 6384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l1 + 264);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B17; }
$t2 = namespace\__loadI32($l1 + 256);
namespace\__copy($__bloodpdfEngineM, ($l6 + 3256) & 0xFFFFFFFF, ($t2 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 3256) & 0xFFFFFFFF);
$l7 = (namespace\__loadI328U($l6 + 6291));
$l8 = (namespace\__loadI328U($l6 + 4720));
if ((((namespace\__loadI64($l6 + 5848)) < 1))) { goto B28; }
namespace\f64(($l6 + 5832) & 0xFFFFFFFF);
B28:
namespace\__storeI64($l6 + 5836, 0);
namespace\__storeI32($l6 + 5832, 1097352);
namespace\__storeI64($l6 + 5844, 0);
$l9 = (namespace\__loadI328U($l6 + 6291));
namespace\__storeI32($l6 + 5852, 0);
namespace\__storeI328($l6 + 6291, (($l9 === 2)) ? 0 : $l9);
namespace\__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 3256) & 0xFFFFFFFF, 3128);
$l10 = (F139::run($l1, ($l6 + 24) & 0xFFFFFFFF));
$l11 = (namespace\__loadI64($l1 + 1424));
$l12 = $l3;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B16; }
$l9 = (namespace\__loadI32($l1 + 1416));
if ((((namespace\__loadI64($l1 + 1432)) !== 0))) { goto B51; }
namespace\__store24($l6 + 24, 0, $l11, $l9);
F527::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$l9 = (namespace\__loadI32($l6 + 24));
$l11 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l1 + 1416, (namespace\__loadI64($l6 + 40)), $l11, $l9);
B51:
namespace\__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l10 = (namespace\__loadI328U($l1 + 3669));
namespace\__storeI328($l1 + 3669, 1);
$l13 = 1.0;
$l14 = 1.0;
$l15 = (namespace\__loadF64($l1 + 3040));
if ((($l15 < (1.0)))) { goto B76; }
$l14 = 1.0;
if ((($l15 != $l15))) { goto B76; }
$l14 = $l15;
if ((($l15 != (1.0)))) { goto B76; }
$l14 = 1.0;
B76:
$l9 = 2096143 >> ($l7 & 31);
$l7 = (int)(($l8 === 0));
$l15 = (namespace\__loadF64($l1 + 3048));
if ((($l15 < (1.0)))) { goto B91; }
if ((($l15 != $l15))) { goto B91; }
$l13 = $l15;
if ((($l15 != (1.0)))) { goto B91; }
$l13 = 1.0;
B91:
$l9 = $l7 & $l9;
F317::run(($l6 + 3152) & 0xFFFFFFFF, $l1, $l2, $l3, $l14, $l13, $l5, 0, 0.0);
$l15 = (namespace\__loadF64($l6 + 3160));
$l14 = (namespace\__loadF64($l6 + 3152));
if ((((\abs($l14)) > (0.001)))) { goto B108; }
if (((((int)(((\abs($l15)) > (0.001)))) === 0))) { goto B107; }
B108:
F112::run($l1, ($l6 + 3152) & 0xFFFFFFFF, -$l14, -$l15);
B107:
if ((($l9 === 0))) { goto B118; }
F528::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 3152) & 0xFFFFFFFF, $l1, 0);
$l14 = (namespace\__loadF64($l6 + 16));
$l15 = (namespace\__loadF64($l6 + 8));
if (((((int)(($l14 > $l15))) === 0))) { goto B118; }
$t34 = namespace\__loadI64($l1 + 2136);
$l9 = (namespace\__loadI32($l6 + 3240));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B15; }
$l9 = ((namespace\__loadI32($l1 + 2128)) + ((($l9 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t38 = namespace\__loadF64($l9 + 72);
$t39 = namespace\__loadF64($l9 + 40);
$t40 = namespace\__loadF64($l9 + 56);
$t41 = $l14 - $l15;
$l14 = $t40;
$l13 = (namespace\__loadF64($l9 + 88));
$l16 = $t38 + (($t39 + ($t41 + $l14)) + $l13);
$t43 = namespace\__loadF64($l6 + 3168);
if (((((int)(($l16 < $t43))) === 0))) { goto B118; }
$t45 = namespace\__loadF64($l6 + 3152);
$l14 = $l14 + ($l13 + $t45);
if (((((int)(($l15 > ($l14 + (0.01))))) === 0))) { goto B146; }
F529::run($l1, ($l6 + 3152) & 0xFFFFFFFF, $l14 - $l15);
B146:
namespace\__storeF64($l6 + 3168, $l16);
B118:
$l11 = (namespace\__loadI64($l1 + 1424));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B14; }
$l9 = (namespace\__loadI32($l1 + 1416));
if ((((namespace\__loadI64($l1 + 1432)) !== 0))) { goto B161; }
namespace\__store24($l6 + 24, 0, $l11, $l9);
F527::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$l9 = (namespace\__loadI32($l6 + 24));
$l12 = (namespace\__loadI64($l6 + 32));
namespace\__store24($l1 + 1416, (namespace\__loadI64($l6 + 40)), $l12, $l9);
B161:
namespace\__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
namespace\__storeI328($l1 + 3669, $l10);
namespace\__copy($__bloodpdfEngineM, $l0, ($l6 + 3152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 6384) & 0xFFFFFFFF;
return;
B17:
namespace\f48(581547517, 1);
namespace\__trap();
B16:
namespace\f48(581547517, 70);
namespace\__trap();
B15:
namespace\f48(581547517, 145);
namespace\__trap();
B14:
namespace\f48(581547517, 212);
namespace\__trap();
}
}
