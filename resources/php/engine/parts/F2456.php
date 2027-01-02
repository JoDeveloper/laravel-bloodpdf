<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2456 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 352) & 0xFFFFFFFF, 0, 160);
namespace\__fill($__bloodpdfEngineM, $l4, 48, 352);
$l5 = 0;
if ((($l3 < 0))) { goto B22; }
$l6 = (($l3 >> 5) & 576460752303423487);
$l7 = ((($l4 + 352) & 0xFFFFFFFF) + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = $l3 & 31;
$l5 = ($l2 & 4294967295) << ($l3 & 63);
namespace\__storeI6432($l7, $l5);
$l8 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l2 = namespace\__add64(((($l5 >> 32) & 4294967295)), (((($l2 >> 32) & 4294967295)) << ($l3 & 63)));
$l9 = ($l2 & 0xFFFFFFFF);
namespace\__storeI32((((($l4 + 352) & 0xFFFFFFFF) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l2 = (($l2 >> 32) & 4294967295);
if ((($l2 === 0))) { goto B35; }
namespace\__storeI6432((($l7 + 8) & 0xFFFFFFFF), $l2);
$l2 = (\is_int($v64 = $l6 + 3) ? $v64 : namespace\__add64($l6, 3));
goto B34;
B35:
$l2 = ($l9) ? ((\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2))) : $l8;
B34:
$l2 = (F2782::run(($l4 + 352) & 0xFFFFFFFF, $l2, $l4));
if (((($l1 & 1) === 0))) { goto B47; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((!(($l2 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN)))) { goto B21; }
namespace\__storeI328((($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
B47:
F2783::run($l0, $l4, $l2, 320);
goto B19;
B22:
if ((($l2 === 0))) { goto B60; }
namespace\__storeI6432($l4 + 352, $l2);
$l2 = (($l2 >> 32) & 4294967295);
if (((((int)(($l2 === 0))) === 0))) { goto B65; }
$l2 = 1;
goto B64;
B65:
namespace\__storeI6432($l4 + 356, $l2);
$l2 = 2;
B64:
$l6 = (F2784::run(($l4 + 352) & 0xFFFFFFFF, $l2, 625, 0));
if ((($l6 === 0))) { goto B60; }
if ((((40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B58; }
$l7 = ((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l9 = ((($l4 + 352) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32((($l9 + 4294967292) & 0xFFFFFFFF))) >> (28 & 31);
if ((($l10 === 0))) { goto B81; }
if ((($l6 === 40))) { goto B59; }
namespace\__storeI32($l9, $l10);
B81:
$l7 = ((($l7 + (($l4 + 352) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l2 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B98; }
$l9 = 0;
$t14 = ($l2 & 0xFFFFFFFF);
if ($t14 === 0) { goto B94; } elseif ($t14 === 1) { goto B97; } else { goto B94; }
B98:
$l9 = (namespace\__loadI32($l7)) >> (28 & 31);
B97:
$l11 = ($l7 + 4) & 0xFFFFFFFF;
namespace\__storeI32($l11, (((namespace\__loadI32($l11)) << (4 & 31)) & 0xFFFFFFFF) | $l9);
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
continue 1;
}
B94:
$l5 = namespace\__add64($l6, (((int)(($l10 !== 0)))));
B60:
$l2 = 0;
$l6 = (\is_int($v64 = 0 - $l3) ? $v64 : namespace\__sub64(0, $l3));
$l12 = 1;
$l3 = $l3 ^ -1;
$l8 = (($l3 >> 5) & 576460752303423487);
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B121; }
$l12 = (int)((((namespace\__loadI32((((($l4 + 352) & 0xFFFFFFFF) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) & ((1 << ((($l3 & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF)) === 0));
B121:
$l8 = (($l6 >> 5) & 576460752303423487);
if ((!(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B20; }
$l2 = (\is_int($v64 = 40 - $l8) ? $v64 : namespace\__sub64(40, $l8));
$l13 = (((40 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? 0 : $l2;
$l3 = (\is_int($v64 = $l8 - $l5) ? $v64 : namespace\__sub64($l8, $l5));
$l14 = ($l8 & 0xFFFFFFFF);
$l10 = ($l14 << (2 & 31)) & 0xFFFFFFFF;
$l11 = (($l6 & 0xFFFFFFFF)) & 31;
$l15 = (32 - $l11) & 0xFFFFFFFF;
$l7 = ($l4 + 352) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l3 + $l2) ? $v64 : namespace\__add64($l3, $l2))) !== 0))) { goto B144; }
$l7 = ((((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) - (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (($l4 + 352) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l2 = namespace\__add64(((\is_int($v64 = $l5 - $l8) ? $v64 : namespace\__sub64($l5, $l8))), 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 1))) { goto B151; }
$l2 = 0;
goto B20;
B151:
if ((!((-41 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B157; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
if ((($l9 === 0))) { continue 1; }
goto B20;
B157:
break;
}
namespace\f48(1925663791, 68);
namespace\__trap();
B144:
$l9 = 0;
$l6 = (\is_int($v64 = $l8 + $l2) ? $v64 : namespace\__add64($l8, $l2));
if ((!namespace\__ltu64(((\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1))), $l5))) { goto B175; }
if ((($l11 === 0))) { goto B175; }
if ((!(($l6 ^ \PHP_INT_MIN) < (39 ^ \PHP_INT_MIN)))) { goto B174; }
$l9 = ((namespace\__loadI32((((($l7 + $l10) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF))) << ($l15 & 31)) & 0xFFFFFFFF;
B175:
if ((($l13 === $l2))) { goto B141; }
namespace\__storeI32($l7, ((namespace\__loadI32((($l7 + $l10) & 0xFFFFFFFF))) >> ($l11 & 31)) | $l9);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
B174:
break;
}
namespace\f48(1925663791, 34);
namespace\__trap();
B141:
namespace\f48(1925663791, 51);
namespace\__trap();
B59:
namespace\f48(1255856699, 38);
namespace\__trap();
B58:
namespace\f48(1255856699, 25);
namespace\__trap();
B21:
namespace\f48(1931710791, 104);
namespace\__trap();
B20:
if (($l12)) { goto B211; }
$l2 = (F2784::run(($l4 + 352) & 0xFFFFFFFF, $l2, 1, 1));
B211:
$l2 = (F2782::run(($l4 + 352) & 0xFFFFFFFF, $l2, $l4));
$l6 = ((($l2 ^ \PHP_INT_MIN) < (315 ^ \PHP_INT_MIN))) ? $l2 : 315;
$l2 = (\is_int($v64 = $l6 + -316) ? $v64 : namespace\__add64($l6, -316));
$l7 = ((((($l6 & 0xFFFFFFFF)) + $l4) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l3 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B225; }
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1))), 352))) { goto B224; }
$l9 = ($l7 + 1) & 0xFFFFFFFF;
namespace\__storeI328($l7, (namespace\__loadI328U($l9)));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l7 = $l9;
continue 1;
}
B225:
namespace\__storeI328($l4 + 315, 46);
$l3 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = ($l4 + 319) & 0xFFFFFFFF;
$l2 = 321;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
if ((!(($l2 ^ \PHP_INT_MIN) < (317 ^ \PHP_INT_MIN)))) { goto B248; }
$l2 = 315;
goto B245;
B248:
$l9 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
if ((($l9 === 48))) { continue 1; }
break;
}
B245:
if (((($l1 & 1) === 0))) { goto B263; }
$l3 = (\is_int($v64 = $l6 + -2) ? $v64 : namespace\__add64($l6, -2));
if ((!(($l3 ^ \PHP_INT_MIN) < (352 ^ \PHP_INT_MIN)))) { goto B223; }
namespace\__storeI328((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 45);
B263:
F2783::run($l0, $l4, $l3, $l2);
goto B19;
B224:
namespace\f48(1931710791, 262);
namespace\__trap();
B223:
namespace\f48(1931710791, 336);
namespace\__trap();
B19:
$__bloodpdfEngineG0 = ($l4 + 512) & 0xFFFFFFFF;
}
}
