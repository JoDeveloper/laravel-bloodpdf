<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2699 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l7 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l7 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B17; }
namespace\__storeI328($l6 + 24, 3);
goto B11;
B17:
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 34))) { goto B23; }
$l2 = (F2611::run($l0, $l1, $l2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B27; }
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 34))) { goto B23; }
B27:
namespace\__storeI328($l6 + 24, 3);
goto B11;
B23:
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l10 = (F2629::run($l0, $l1, $l9));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B43; }
if ((((namespace\__loadI328U((($l0 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B43; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B52; }
F701::run($l7, ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l10 - $l9) ? $v64 : namespace\__sub64($l10, $l9)), 1148951839);
$l2 = (namespace\__loadI64($l7));
$l9 = (namespace\__loadI64($l7 + 8));
$l11 = (namespace\__loadI64($l7 + 16));
$l12 = (namespace\f74($l4, 24, 1148951839));
namespace\__storeI64($l12 + 16, $l11);
namespace\__storeI64($l12 + 8, $l9);
namespace\__storeI64($l12, $l2);
$l2 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
goto B42;
B52:
namespace\f48(574475919, 82);
namespace\__trap();
B43:
$l10 = (F2629::run($l0, $l1, $l9));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B73; }
if ((((namespace\__loadI328U((($l0 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B73; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B41; }
F701::run(($l7 + 24) & 0xFFFFFFFF, ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l10 - $l9) ? $v64 : namespace\__sub64($l10, $l9)), 1316522041);
$l2 = (namespace\__loadI64($l7 + 24));
$l9 = (namespace\__loadI64($l7 + 32));
$l11 = (namespace\__loadI64($l7 + 40));
$l12 = (namespace\f74($l4, 24, 1316522041));
namespace\__storeI64($l12 + 16, $l11);
namespace\__storeI64($l12 + 8, $l9);
namespace\__storeI64($l12, $l2);
$l2 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
goto B42;
B73:
namespace\__storeI64($l7 + 232, $l2);
F2712::run(($l7 + 56) & 0xFFFFFFFF, $l0, $l1, ($l7 + 232) & 0xFFFFFFFF, $l2, $l10, 1277000);
if ((((namespace\__loadI328U($l7 + 56)) === 0))) { goto B100; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 160) & 0xFFFFFFFF, $l8, 72);
F182::run(($l7 + 160) & 0xFFFFFFFF);
namespace\__storeI328($l6 + 24, 7);
namespace\__storeI64($l6 + 8, $l10);
namespace\__storeI64($l6, $l2);
goto B12;
B100:
namespace\__storeI64($l7 + 152, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l8)));
$l12 = (namespace\f74($l4, 24, 1316522041));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l7 + 152)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l7 + 144)));
namespace\__storeI64($l12, (namespace\__loadI64($l7 + 136)));
$l2 = (namespace\__loadI64($l7 + 232));
if ((($l2 === 0))) { goto B12; }
B42:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B40; }
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 58))) { goto B40; }
goto B39;
B41:
namespace\f48(658261020, 22);
namespace\__trap();
B40:
$l2 = (F2611::run($l0, $l1, $l2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B13; }
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 58))) { goto B13; }
B39:
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B148; }
if ((((namespace\__loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) > 32))) { goto B148; }
$l9 = (F2611::run($l0, $l1, $l9));
B148:
namespace\__storeI328($l7 + 55, 0);
$l2 = (F2688::run($l0, $l1, $l9, 125, $l5, ($l7 + 55) & 0xFFFFFFFF));
$l12 = (namespace\__loadI328U($l7 + 55));
if ((($l12 === 44))) { goto B162; }
if ((($l12 !== 125))) { goto B167; }
$l1 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
goto B10;
B167:
if ((($l2 !== 0))) { goto B173; }
$l2 = (F2682::run($l0, $l1, $l9, $l3, $l5, $l6));
if ((($l2 === 0))) { goto B12; }
B173:
$l2 = (F2611::run($l0, $l1, $l2));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B14; }
$l12 = (namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l12 !== 44))) { goto B161; }
B162:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
B161:
break;
}
if ((($l12 !== 125))) { goto B14; }
$l1 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
goto B10;
B14:
namespace\__storeI328($l6 + 24, 5);
$l1 = 0;
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l6, $l2);
goto B10;
B13:
namespace\__storeI328($l6 + 24, 4);
$l1 = 0;
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l6, $l2);
goto B10;
B12:
$l1 = 0;
goto B10;
B11:
$l1 = 0;
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l6, $l2);
B10:
$__bloodpdfEngineG0 = ($l7 + 240) & 0xFFFFFFFF;
return $l1;
}
}
