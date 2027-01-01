<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1659 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f934(($l3 + 32) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l3 + 48));
$l5 = (namespace\__loadI32($l3 + 32));
$l6 = (namespace\__loadI64($l3 + 40));
if ((((2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B30; }
namespace\f325($l5, $l6, $l4);
F1070::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2, 0.0);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 192)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 184)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 176)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l3 + 200)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l3 + 208)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l3 + 216)));
goto B29;
B30:
namespace\__storeI64($l3 + 128, 0);
namespace\__storeI328($l3 + 144, 2);
namespace\__storeI64($l3 + 136, 0);
namespace\__storeI328($l3 + 168, 2);
namespace\__storeI64($l3 + 152, 0);
namespace\__storeI64($l3 + 160, 0);
$l7 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = ($l3 + 89) & 0xFFFFFFFF;
$l9 = ($l5 + 40) & 0xFFFFFFFF;
$l10 = ($l5 + 32) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B74; }
$l1 = 24;
F887::run(($l3 + 8) & 0xFFFFFFFF, ($l5 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 120, $l12);
$l13 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 112, $l13);
namespace\__storeI32($l3 + 108, (namespace\__loadI32($l3 + 12)));
$l14 = (namespace\__loadI32($l3 + 8));
namespace\__storeI32($l3 + 104, $l14);
$l15 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l16 = 0;
$l17 = (int)(($l12 < -6917529027641081856));
$l13 = ($l17) ? (((($l12 >> 56) & 255)) & 31) : $l13;
$l18 = (\is_int($v64 = $l13 + -4) ? $v64 : namespace\__add64($l13, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B71; }
$t16 = ($l18 & 0xFFFFFFFF);
if ($t16 === 0) { goto B97; } elseif ($t16 === 1) { goto B73; } elseif ($t16 === 2) { goto B72; } else { goto B97; }
B97:
if ((((namespace\__loadI32((($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14))) !== 1952867692))) { goto B71; }
$l1 = 0;
$l16 = 0;
goto B71;
B74:
namespace\f325($l5, $l6, $l4);
namespace\__copy($__bloodpdfEngineM, $l0, ($l3 + 128) & 0xFFFFFFFF, 48);
goto B29;
B73:
if (((namespace\f21(($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14, 1051772, 5)))) { goto B71; }
$l16 = 1;
$l1 = 0;
goto B71;
B72:
$l1 = 24;
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
$l20 = (namespace\f21($l19, 1053811, 6));
if ((($l11 !== 0))) { goto B123; }
if (($l20)) { goto B123; }
$l18 = (namespace\__loadI64($l9));
$t25 = namespace\__loadI64($l10);
$l20 = (int)(($l18 < -6917529027641081856));
$l18 = namespace\__add64((($l20) ? (((($l18 >> 56) & 255)) & 31) : $t25), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B123; }
$t27 = ($l18 & 0xFFFFFFFF);
if ($t27 === 0) { goto B137; } elseif ($t27 === 1) { goto B123; } elseif ($t27 === 2) { goto B123; } elseif ($t27 === 3) { goto B136; } else { goto B137; }
B137:
$t28 = namespace\__loadI32($l7);
if (((namespace\f21(($l20) ? $l7 : $t28, 1054413, 3)))) { goto B123; }
goto B135;
B136:
$t31 = namespace\__loadI32($l7);
if (((namespace\f21(($l20) ? $l7 : $t31, 1055378, 6)))) { goto B123; }
B135:
$l1 = 0;
B123:
$l16 = (int)(((namespace\f21($l19, 1055378, 6)) === 0));
if (((($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B70; }
goto B68;
B71:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B67; }
if ((($l13 !== 6))) { goto B69; }
B70:
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
if ((((namespace\f21($l19, 1053811, 6)) === 0))) { goto B68; }
B69:
F892::run(($l3 + 64) & 0xFFFFFFFF, ($l5 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l3 + 64)) !== 1))) { goto B67; }
namespace\__storeI32($l3 + 96, (namespace\__loadI32($l8)));
namespace\__storeI32($l3 + 99, (namespace\__loadI32($l8 + 3)));
$l15 = (\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2));
$l20 = (namespace\__loadI328U($l3 + 88));
$l21 = (namespace\__loadF64($l3 + 80));
$l22 = (namespace\__loadF64($l3 + 72));
goto B66;
B68:
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
goto B65;
B67:
$l21 = 0.0;
$l20 = 1;
$l22 = 0.0;
B66:
$l19 = 0;
if ((($l13 === 6))) { goto B197; }
$l11 = $l15;
goto B64;
B197:
$l19 = ($l17) ? (($l3 + 104) & 0xFFFFFFFF) : $l14;
B65:
$l11 = $l15;
$l19 = (int)(((namespace\f21($l19, 1053811, 6)) === 0));
B64:
if ((($l12 < 1))) { goto B209; }
namespace\f64(($l3 + 104) & 0xFFFFFFFF);
B209:
if ((($l19 === 0))) { goto B215; }
$l22 = 0.0;
$l21 = 50.0;
$l20 = 2;
goto B214;
B215:
if ((($l16 === 0))) { goto B223; }
$l21 = (100.0) - $l21;
$l22 = -$l22;
$l20 = 3;
goto B214;
B223:
namespace\__storeI32($l3 + 59, (namespace\__loadI32($l3 + 99)));
namespace\__storeI32($l3 + 56, (namespace\__loadI32($l3 + 96)));
B214:
$l1 = ((($l3 + 128) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
namespace\__storeI328($l1 + 16, $l20);
namespace\__storeF64($l1 + 8, $l21);
namespace\__storeF64($l1, $l22);
namespace\__storeI32($l1 + 17, (namespace\__loadI32($l3 + 56)));
namespace\__storeI32($l1 + 20, (namespace\__loadI32($l3 + 59)));
continue 1;
}
B29:
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
