<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F993 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l13 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
namespace\__zero24($l13 + 184);
$t0 = namespace\__loadI64($l2 + 8);
$l14 = (\is_int($v64 = $t0 + 1) ? $v64 : namespace\__add64($t0, 1));
$l15 = ((namespace\__loadI32($l2)) + 4294967216) & 0xFFFFFFFF;
$l16 = ($l13 + 40) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if ((($l14 === 0))) { goto B29; }
$l15 = ($l15 + 80) & 0xFFFFFFFF;
if (((((namespace\f66($l15, 1241352)) & 1) === 0))) { continue 1; }
break;
}
namespace\__storeI64($l13 + 232, 0);
namespace\__storeI64($l13 + 240, 0);
namespace\__storeI64($l13 + 248, 0);
F587::run($l13, $l5, $l4);
$l14 = 1;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = (namespace\__loadI64($l13));
if (((($l21 & 255) !== 1))) { goto B27; }
$l21 = (($l21 >> 32) & 4294967295);
$t7 = namespace\__loadI64($l5 + 168);
if (((($l21 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B28; }
namespace\f48(359610531, 14);
namespace\__trap();
B29:
namespace\__storeI328($l5 + 276, 1);
$t9 = F990::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 184) & 0xFFFFFFFF, 0, $l12);
$t10 = namespace\__loadI32($l13 + 184);
$t11 = namespace\__loadI64($l13 + 192);
$t12 = namespace\__loadI64($l13 + 200);
F304::run($t10, $t11, $t12);
namespace\__storeI328($l5 + 276, 0);
goto B24;
B28:
$t13 = namespace\__loadI64($l5 + 192);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B26; }
$t15 = namespace\__loadI32($l5 + 160);
$l22 = ((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32((($t15 + $l22) & 0xFFFFFFFF)));
$l18 = $l15;
$l15 = (($l15 * 24) & 0xFFFFFFFF);
$l21 = (namespace\__loadI6432U((((namespace\__loadI32($l5 + 184)) + $l22) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B82; }
$t20 = namespace\__loadI64($l5 + 216);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B25; }
$l22 = ((namespace\__loadI32($l5 + 208)) + $l15) & 0xFFFFFFFF;
namespace\__storeI64($l13 + 208, (namespace\__loadI64($l22)));
namespace\__storeI64($l13 + 216, (namespace\__loadI64($l22 + 8)));
$l17 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l13 + 224, $l17);
if ((($l17 > 0))) { goto B100; }
if ((($l17 !== -5764607523034234880))) { goto B99; }
B100:
namespace\f73(($l13 + 208) & 0xFFFFFFFF);
B99:
$l22 = (namespace\f74(($l13 + 232) & 0xFFFFFFFF, 24, 719221063));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l13 + 224)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l13 + 216)));
namespace\__storeI64($l22, (namespace\__loadI64($l13 + 208)));
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
B82:
$l17 = (namespace\__loadI64($l13 + 248));
$l18 = (namespace\__loadI64($l13 + 240));
$l19 = (namespace\__loadI32($l13 + 236));
$l20 = (namespace\__loadI32($l13 + 232));
B27:
$l23 = ($l13 + 104) & 0xFFFFFFFF;
$l22 = ((($l13 + 16) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l15 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B134; }
F1001::run(($l13 + 96) & 0xFFFFFFFF, $l5, $l15);
if ((((namespace\__loadI328U($l13 + 96)) === 0))) { goto B141; }
$l24 = (namespace\__loadI328U($l13 + 176));
F973::run($l23);
if (((($l24 & 1) === 0))) { goto B140; }
B141:
$l21 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l13 + 32, $l21);
namespace\__storeI64($l13 + 24, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l15)));
if ((($l21 > 0))) { goto B159; }
if ((($l21 !== -5764607523034234880))) { goto B158; }
B159:
namespace\f73(($l13 + 16) & 0xFFFFFFFF);
B158:
namespace\__storeI64($l16 + 16, (namespace\__loadI64((($l15 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l16 + 8, (namespace\__loadI64((($l15 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l16, (namespace\__loadI64((($l15 + 24) & 0xFFFFFFFF))));
$l21 = (namespace\__loadI64($l13 + 56));
if ((($l21 > 0))) { goto B174; }
if ((($l21 !== -5764607523034234880))) { goto B173; }
B174:
namespace\f73($l16);
B173:
namespace\__storeI328($l22 + 24, 0);
namespace\__zero24($l22);
$t52 = namespace\f74($l2, 80, 3618188365);
namespace\__copy($__bloodpdfEngineM, $t52, ($l13 + 16) & 0xFFFFFFFF, 80);
B140:
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
$l15 = ($l15 + 48) & 0xFFFFFFFF;
continue 1;
}
B134:
if ((((namespace\__loadI328U($l5 + 128)) !== 1))) { goto B196; }
F1002::run(($l5 + 128) & 0xFFFFFFFF);
B196:
namespace\__storeI64($l5 + 152, $l17);
namespace\__storeI64($l5 + 144, $l18);
namespace\__storeI32($l5 + 140, $l19);
namespace\__storeI32($l5 + 136, $l20);
namespace\__storeI328($l5 + 128, 1);
$t55 = F990::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l13 + 184) & 0xFFFFFFFF, 0, $l12);
$t56 = namespace\__loadI32($l13 + 184);
$t57 = namespace\__loadI64($l13 + 192);
$t58 = namespace\__loadI64($l13 + 200);
F304::run($t56, $t57, $t58);
$l15 = (namespace\__loadI328U($l5 + 128));
namespace\__storeI328($l5 + 128, 0);
if ((($l15 === 0))) { goto B24; }
$l21 = (namespace\__loadI64($l5 + 152));
$l15 = (namespace\__loadI32($l5 + 136));
$l14 = (namespace\__loadI64($l5 + 144));
F1003::run($l5, $l4, (($l14 === 0)) ? 1299392 : $l15, $l14);
namespace\f325($l15, $l14, $l21);
goto B24;
B26:
namespace\f48(359610531, 21);
namespace\__trap();
B25:
namespace\f48(359610531, 27);
namespace\__trap();
B24:
$__bloodpdfEngineG0 = ($l13 + 256) & 0xFFFFFFFF;
}
}
