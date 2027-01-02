<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1827 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l21 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
namespace\__zero24($l4 + 72);
if (((((int)(($l2 === 0))) === 0))) { goto B26; }
namespace\__zero24($l0);
goto B25;
B26:
F1057::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
namespace\__zero24($l4 + 24);
$l6 = ($l1 + 4) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l4 + 48));
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l4 + 56));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B51; }
$l10 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l11 = ($l5 & 0xFFFFFFFF);
$l12 = ($l8 + $l11) & 0xFFFFFFFF;
$l3 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l13 = ($l6 + $l3) & 0xFFFFFFFF;
$l3 = ($l1 + $l3) & 0xFFFFFFFF;
$l14 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l14))) { goto B62; }
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l16 = (F1058::run((namespace\__loadI32($l3)))) & 255;
if ((($l16 > 16))) { goto B61; }
if ((((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 128000) === 0))) { goto B61; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l14 = $l15;
continue 1;
}
B62:
if (((((int)(((namespace\__loadI64($l4 + 64)) === 0))) === 0))) { goto B50; }
goto B49;
B61:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B47; }
$l14 = ((($l15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l15;
$l3 = (namespace\__loadI328U((($l7 + $l11) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B96; }
$l10 = $l14;
goto B46;
B96:
if ((($l9 === $l10))) { goto B48; }
if ((((namespace\__loadI328U($l12)) === ($l3 & 255)))) { goto B104; }
$l11 = (F1058::run((namespace\__loadI32($l13)))) & 255;
if ((($l11 > 16))) { goto B46; }
if ((((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 128000) === 0))) { goto B46; }
B104:
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B51:
if ((((namespace\__loadI64($l4 + 64)) === 0))) { goto B49; }
B50:
namespace\f80($l7);
B49:
$l17 = 0;
$l18 = (namespace\__loadI64($l4 + 32));
$l14 = $l18;
$l6 = (namespace\__loadI32($l4 + 24));
$l3 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== 0))) { goto B137; }
$l8 = (namespace\__loadI32($l4 + 72));
$l7 = ($l8 + 4294967272) & 0xFFFFFFFF;
$l19 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l4 + 80));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l17 & 255;
if ((($l1 === 0))) { goto B149; }
$l14 = 0;
goto B148;
B149:
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B156; }
namespace\f80($l6);
B156:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 72)));
goto B25;
B148:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B175; }
if ((!(($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B174; }
$l12 = ($l14 & 0xFFFFFFFF);
$l13 = ($l6 + $l12) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l13)) >= $l1))) { goto B180; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B180:
$l3 = $l13;
$l9 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 !== $l9))) { goto B193; }
$l9 = $l20;
goto B172;
B193:
if ((($l18 === $l9))) { goto B173; }
if ((((namespace\__loadI328U($l3)) < $l1))) { goto B172; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B175:
$l17 = ($l17 + 4294967295) & 0xFFFFFFFF;
continue 2;
B174:
namespace\f48(1775914420, 147);
namespace\__trap();
B173:
namespace\f48(1775914420, 170);
namespace\__trap();
B172:
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B218; }
$l3 = ($l8 + ((($l12 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l9 & 0xFFFFFFFF);
$l11 = ($l19 + $l12) & 0xFFFFFFFF;
$l12 = ($l7 + ((($l12 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B228; }
$l14 = $l9;
continue 2;
B228:
$l15 = (namespace\__loadI64($l3));
$l21 = (namespace\__loadI64($l12 + 16));
$l5 = (namespace\__loadI64($l12 + 8));
namespace\__storeI64($l3, (namespace\__loadI64($l12)));
$l2 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 8, $l5);
$l5 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 16, $l21);
namespace\__storeI64($l12, $l15);
namespace\__storeI64($l12 + 8, $l2);
namespace\__storeI64($l12 + 16, $l5);
$l16 = (namespace\__loadI328U($l13));
namespace\__storeI328($l13, (namespace\__loadI328U($l11)));
namespace\__storeI328($l11, $l16);
namespace\__storeI64($l4 + 16, $l5);
namespace\__storeI64($l4 + 8, $l2);
namespace\__storeI64($l4, $l15);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 4294967272) & 0xFFFFFFFF;
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B218:
break;
}
break;
}
namespace\f45(1775914420, 186);
namespace\__trap();
B137:
$l12 = (namespace\__loadI328U($l3));
$l13 = $l17 & 255;
$l17 = (($l12 > $l13)) ? $l12 : $l13;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
B48:
namespace\f48(1775914420, 74);
namespace\__trap();
B47:
namespace\f48(1775914420, 58);
namespace\__trap();
B46:
$l12 = (namespace\f69(($l4 + 72) & 0xFFFFFFFF, 24, 3551828841));
namespace\__storeI328($l12 + 16, $l3 & 1);
namespace\__storeI64($l12 + 8, $l10);
namespace\__storeI64($l12, $l5);
namespace\__storeI328((namespace\f69(($l4 + 24) & 0xFFFFFFFF, 1, 3551828841)), $l3);
$l5 = $l10;
continue 1;
}
B25:
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
