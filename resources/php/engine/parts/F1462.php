<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1462 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l24 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l24;
namespace\__fill($__bloodpdfEngineM, ($l24 + 192) & 0xFFFFFFFF, 0, 232);
namespace\__storeI64($l24 + 208, 4607182418800017408);
namespace\__storeI64($l24 + 184, 4607182418800017408);
namespace\__fill($__bloodpdfEngineM, ($l24 + 424) & 0xFFFFFFFF, 0, 36);
$l25 = (namespace\__loadI32($l1 + 264));
namespace\__storeI32($l24 + 448, $l25);
namespace\__storeI32($l24 + 452, (namespace\__loadI32($l1 + 268)));
namespace\__storeI328($l24 + 459, 1);
$t2 = namespace\__loadI328U($l1 + 272);
$t3 = namespace\__loadI328U($l1 + 273);
namespace\__storeI328($l24 + 456, $t2 & ($t3 ^ 1));
$l26 = (\is_int($v64 = $l6 - $l5) ? $v64 : namespace\__sub64($l6, $l5));
if (((($l6 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B25; }
$l26 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
if ((($l26 === 0))) { goto B24; }
namespace\f20($l24, $l26, 0, 48, 0);
if (((((int)(((namespace\__loadI64($l24 + 8)) === 0))) === 0))) { goto B23; }
$l26 = (namespace\__loadI64($l24));
$l27 = (\is_int($v64 = $l26 + 64) ? $v64 : namespace\__add64($l26, 64));
if (((($l27 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B22; }
namespace\f97(($l24 + 160) & 0xFFFFFFFF, $l27);
namespace\__fill($__bloodpdfEngineM, ($l24 + 96) & 0xFFFFFFFF, 0, 59);
F1117::run($l0, ($l24 + 184) & 0xFFFFFFFF, ($l24 + 160) & 0xFFFFFFFF, ($l24 + 96) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, ($l22 + 1) & 0xFFFFFFFF, $l23);
F1119::run(($l24 + 96) & 0xFFFFFFFF, ($l24 + 160) & 0xFFFFFFFF);
F721::run(($l24 + 96) & 0xFFFFFFFF);
F1120::run(($l24 + 64) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l9, $l10);
$l10 = (namespace\__loadF64($l24 + 88));
$l9 = (namespace\__loadF64($l24 + 80));
$l28 = (namespace\__loadF64($l24 + 72));
$l29 = (namespace\__loadF64($l24 + 64));
namespace\f97(($l24 + 40) & 0xFFFFFFFF, 256);
F1121::run(($l24 + 40) & 0xFFFFFFFF, $l29, $l28, $l9, $l10);
namespace\f98(($l24 + 40) & 0xFFFFFFFF, 1091840, 63);
F1122::run($l0, ($l24 + 40) & 0xFFFFFFFF, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, ($l24 + 184) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l24 + 456)) !== 1))) { goto B60; }
$t16 = namespace\__loadI64($l0 + 88);
F1422::run(($l24 + 40) & 0xFFFFFFFF, 1221008, $t16);
$l19 = ($l24 + 232) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l19));
namespace\__storeI64($l19, 0);
$l5 = (namespace\__loadI64($l19 + 8));
namespace\__storeI64($l19 + 8, 0);
$l20 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l19 + 16, 0);
namespace\__storeI64($l24 + 32, $l20);
namespace\__storeI64($l24 + 24, $l5);
namespace\__storeI64($l24 + 16, $l6);
F1123::run(($l24 + 184) & 0xFFFFFFFF);
$l17 = (namespace\__loadI32($l0 + 200));
$l19 = (namespace\f74(($l0 + 80) & 0xFFFFFFFF, 40, 4019415059));
namespace\__storeI328($l19 + 32, 0);
namespace\__storeI32($l19 + 28, $l17);
namespace\__storeI32($l19 + 24, $l25);
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l24 + 32)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l24 + 24)));
namespace\__storeI64($l19, (namespace\__loadI64($l24 + 16)));
goto B59;
B60:
F1123::run(($l24 + 184) & 0xFFFFFFFF);
B59:
$l6 = (namespace\__loadI64($l24 + 176));
$l19 = (namespace\__loadI32($l24 + 40));
$l5 = (namespace\__loadI64($l24 + 48));
$l17 = (namespace\__loadI32($l24 + 160));
$l20 = (namespace\__loadI64($l24 + 168));
$l21 = (F1124::run($l0, (($l5 === 0)) ? 1298688 : $l19, $l5, (($l20 === 0)) ? 1298688 : $l17, $l20, $l21));
if ((($l6 === 0))) { goto B109; }
namespace\f85($l17);
B109:
if ((((namespace\__loadI64($l24 + 56)) === 0))) { goto B114; }
namespace\f85($l19);
B114:
$l6 = (namespace\__loadI64($l1 + 176));
namespace\__storeI32((namespace\f74(($l1 + 168) & 0xFFFFFFFF, 4, 4019415059)), $l21);
$l1 = (F1428::run($l0, $l1, $l7, $l7, $l8));
namespace\f98($l2, 1094001, 2);
F1426::run($l2, $l1);
F1422::run($l2, 1221376, $l6);
namespace\f98($l2, 1094834, 6);
$__bloodpdfEngineG0 = ($l24 + 464) & 0xFFFFFFFF;
return;
B25:
namespace\f45(2009707529, 31);
namespace\__trap();
B24:
namespace\f45(2009707529, 30);
namespace\__trap();
B23:
namespace\f45(2009707529, 29);
namespace\__trap();
B22:
namespace\f45(2009707529, 28);
namespace\__trap();
}
}
