<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2072 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l11 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
if ((((namespace\__loadI32($l0 + 3608)) < 256))) { goto B13; }
if ((((namespace\__loadI64($l9 + 16)) === 0))) { goto B17; }
namespace\f85((namespace\__loadI6432U($l9)));
B17:
F1222::run($l10);
goto B12;
B13:
namespace\__storeI64($l11 + 80, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l11 + 72, (namespace\__loadI64($l8)));
F1167::run(($l11 + 48) & 0xFFFFFFFF, $l0, $l2);
if ((((namespace\__loadI328U($l11 + 48)) !== 1))) { goto B32; }
namespace\__storeI64($l11 + 72, 0);
namespace\__storeI64($l11 + 80, 0);
$l7 = 0.0;
$l6 = 0;
$l3 = (namespace\__loadF64($l11 + 56));
$l4 = (namespace\__loadF64($l11 + 64));
B32:
$l12 = (namespace\__loadI64($l0 + 3328));
F2120::run($l0, $l2, 0);
F873::run($l11, ($l0 + 1472) & 0xFFFFFFFF, $l2);
$l13 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 40, $l13);
namespace\__storeI64($l11 + 32, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l11 + 24, (namespace\__loadI64($l11)));
$t15 = namespace\__loadI64($l0 + 1624);
$l14 = $l2;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B61; }
$t18 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 1616)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l15 = (F1166::run(($l11 + 24) & 0xFFFFFFFF, $t18));
if ((($l13 < 1))) { goto B70; }
namespace\f64(($l11 + 24) & 0xFFFFFFFF);
B70:
$l8 = 0;
$t21 = namespace\__loadI64($l0 + 1424);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN)))) { goto B76; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B76:
$l16 = (F1230::run($l0, $l8, $l3, $l4));
$l17 = (int)(($l16 === $l8));
if (($l17)) { goto B84; }
$l13 = (namespace\__loadI64($l0 + 1424));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B60; }
$l18 = (namespace\__loadI32($l0 + 1416));
if ((((namespace\__loadI64($l0 + 1432)) !== 0))) { goto B96; }
namespace\__store24($l11 + 88, 0, $l13, $l18);
F527::run(($l11 + 88) & 0xFFFFFFFF, $l13, $l13, 1652309399);
$l18 = (namespace\__loadI32($l11 + 88));
$l13 = (namespace\__loadI64($l11 + 96));
namespace\__store24($l0 + 1416, (namespace\__loadI64($l11 + 104)), $l13, $l18);
B96:
namespace\__storeI32((($l18 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
B84:
$t35 = namespace\__loadI64($l0 + 264);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B59; }
if (($l15 & 1)) { goto B127; }
$t40 = ((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) + 4294967292) & 0xFFFFFFFF;
if ($t40 === 0) { goto B126; } elseif ($t40 === 1) { goto B125; } elseif ($t40 === 2) { goto B124; } elseif ($t40 === 3) { goto B123; } elseif ($t40 === 4) { goto B122; } elseif ($t40 === 5) { goto B121; } else { goto B120; }
B127:
if ((((namespace\__loadI64($l9 + 16)) === 0))) { goto B57; }
goto B58;
B126:
if (((((int)(((namespace\__loadI64($l9 + 16)) === 0))) === 0))) { goto B58; }
goto B57;
B125:
if (((((int)(((namespace\__loadI64($l9 + 16)) === 0))) === 0))) { goto B58; }
goto B57;
B124:
if (((((int)(((namespace\__loadI64($l9 + 16)) === 0))) === 0))) { goto B58; }
goto B57;
B123:
if (((((int)(((namespace\__loadI64($l9 + 16)) === 0))) === 0))) { goto B58; }
goto B57;
B122:
if (((((int)(((namespace\__loadI64($l9 + 16)) === 0))) === 0))) { goto B58; }
goto B57;
B121:
if (((((int)(((namespace\__loadI64($l9 + 16)) === 0))) === 0))) { goto B58; }
goto B57;
B120:
F1234::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 72) & 0xFFFFFFFF, $l9, $l10);
goto B56;
B61:
namespace\f48(826154699, 61);
namespace\__trap();
B60:
namespace\f48(826154699, 83);
namespace\__trap();
B59:
namespace\f48(826154699, 92);
namespace\__trap();
B58:
namespace\f85((namespace\__loadI6432U($l9)));
B57:
F1223::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, ($l11 + 72) & 0xFFFFFFFF, $l10);
B56:
if (($l17)) { goto B187; }
$l13 = (namespace\__loadI64($l0 + 1424));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B11; }
$l9 = (namespace\__loadI32($l0 + 1416));
if ((((namespace\__loadI64($l0 + 1432)) !== 0))) { goto B196; }
namespace\__store24($l11 + 88, 0, $l13, $l9);
F527::run(($l11 + 88) & 0xFFFFFFFF, $l13, $l13, 1652309399);
$l9 = (namespace\__loadI32($l11 + 88));
$l14 = (namespace\__loadI64($l11 + 96));
namespace\__store24($l0 + 1416, (namespace\__loadI64($l11 + 104)), $l14, $l9);
B196:
namespace\__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
B187:
F2118::run($l0, $l12);
B12:
$__bloodpdfEngineG0 = ($l11 + 112) & 0xFFFFFFFF;
return;
B11:
namespace\f48(826154699, 153);
namespace\__trap();
}
}
