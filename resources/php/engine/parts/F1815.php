<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1815 {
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
F1023::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l2, $l3);
namespace\__zero24($l4 + 24);
$l6 = ($l1 + 4) & 0xFFFFFFFF;
$l7 = (namespace\__loadI32($l4 + 48));
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l4 + 56));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B52; }
$l10 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l11 = ($l5 & 0xFFFFFFFF);
$l12 = ($l8 + $l11) & 0xFFFFFFFF;
$l3 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l13 = ($l6 + $l3) & 0xFFFFFFFF;
$l3 = ($l1 + $l3) & 0xFFFFFFFF;
$l14 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l14))) { goto B63; }
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l16 = (F1024::run((namespace\__loadI32($l3)))) & 255;
if ((($l16 > 16))) { goto B62; }
if ((((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 128000) === 0))) { goto B62; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l14 = $l15;
continue 1;
}
B63:
if (((((int)(((namespace\__loadI64($l4 + 64)) === 0))) === 0))) { goto B51; }
goto B50;
B62:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B48; }
$l14 = ((($l15 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l15;
$l3 = (namespace\__loadI328U((($l7 + $l11) & 0xFFFFFFFF)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l10 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B97; }
$l10 = $l14;
goto B46;
B97:
if ((($l9 === $l10))) { goto B49; }
if ((((namespace\__loadI328U($l12)) === ($l3 & 255)))) { goto B105; }
$l11 = (F1024::run((namespace\__loadI32($l13)))) & 255;
if ((($l11 > 16))) { goto B46; }
if ((((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 128000) === 0))) { goto B46; }
B105:
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B52:
if ((((namespace\__loadI64($l4 + 64)) === 0))) { goto B50; }
B51:
namespace\f85($l7);
B50:
$l6 = 0;
$l17 = (namespace\__loadI64($l4 + 32));
$l14 = $l17;
$l8 = (namespace\__loadI32($l4 + 24));
$l3 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== 0))) { goto B138; }
$l7 = (namespace\__loadI32($l4 + 72));
$l18 = ($l7 + 4294967272) & 0xFFFFFFFF;
$l19 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l4 + 80));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l6 & 255;
if ((($l1 === 0))) { goto B47; }
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ((($l17 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l17;
$l10 = ((($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l20;
$l3 = ($l14 & 0xFFFFFFFF);
$l13 = ($l8 + $l3) & 0xFFFFFFFF;
$l3 = ($l7 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l14))) { goto B163; }
if ((($l15 === $l14))) { goto B162; }
if ((((namespace\__loadI328U($l13)) >= $l1))) { goto B170; }
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
B170:
break;
}
$l12 = $l13;
$l9 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 !== $l9))) { goto B185; }
$l9 = $l20;
goto B160;
B185:
if ((($l17 === $l9))) { goto B161; }
if ((((namespace\__loadI328U($l12)) < $l1))) { goto B160; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B163:
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 2;
B162:
namespace\f48(1775914420, 147);
namespace\__trap();
B161:
namespace\f48(1775914420, 170);
namespace\__trap();
B160:
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B210; }
$l12 = ($l9 & 0xFFFFFFFF);
$l11 = ($l19 + $l12) & 0xFFFFFFFF;
$l12 = ($l18 + ((($l12 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B219; }
$l14 = $l9;
continue 2;
B219:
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
B210:
break;
}
break;
}
namespace\f45(1775914420, 186);
namespace\__trap();
B138:
$l12 = (namespace\__loadI328U($l3));
$l13 = $l6 & 255;
$l6 = (($l12 > $l13)) ? $l12 : $l13;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
B49:
namespace\f48(1775914420, 74);
namespace\__trap();
B48:
namespace\f48(1775914420, 58);
namespace\__trap();
B47:
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B281; }
namespace\f85($l8);
B281:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 72)));
goto B25;
B46:
$l12 = (namespace\f74(($l4 + 72) & 0xFFFFFFFF, 24, 3551828841));
namespace\__storeI328($l12 + 16, $l3 & 1);
namespace\__storeI64($l12 + 8, $l10);
namespace\__storeI64($l12, $l5);
namespace\__storeI328((namespace\f74(($l4 + 24) & 0xFFFFFFFF, 1, 3551828841)), $l3);
$l5 = $l10;
continue 1;
}
B25:
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
