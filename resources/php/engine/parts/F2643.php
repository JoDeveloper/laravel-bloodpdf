<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2643 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if ((($l6 !== 0))) { goto B85; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 96, $l7);
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B101; }
if ((($l7 !== -5764607523034234880))) { goto B100; }
B101:
namespace\f73(($l3 + 80) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 96));
B100:
$l4 = (namespace\__loadI64($l3 + 88));
$l1 = (namespace\__loadI32($l3 + 84));
$l8 = (namespace\__loadI32($l3 + 80));
goto B84;
B85:
$t12 = namespace\__loadI32($l1);
$l9 = ($l5) ? $l1 : $t12;
$l4 = (F2596::run($l9, $l6, 0, $l6, $l2));
if ((($l4 !== $l6))) { goto B119; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 72, $l7);
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B134; }
if ((($l7 !== -5764607523034234880))) { goto B133; }
B134:
namespace\f73(($l3 + 56) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 72));
B133:
$l4 = (namespace\__loadI64($l3 + 64));
$l1 = (namespace\__loadI32($l3 + 60));
$l8 = (namespace\__loadI32($l3 + 56));
goto B84;
B119:
if ((((23 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B157; }
namespace\__zero24($l3 + 104);
F2649::run(($l3 + 104) & 0xFFFFFFFF, 0, $l9, $l6, 0, $l4);
$l10 = (((24 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 24;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = $l2 & 255;
$l11 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l9 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B171; }
$l5 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l5 === $l8))) { continue 1; }
break;
}
if ((($l11 === $l10))) { goto B156; }
namespace\__storeI328((((($l3 + 104) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B171:
break;
}
if ((!(($l11 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B155; }
F701::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, $l11, 1802267597);
$l7 = (namespace\__loadI64($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 16));
$l1 = (namespace\__loadI32($l3 + 12));
$l8 = (namespace\__loadI32($l3 + 8));
goto B84;
B157:
namespace\f78(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 1802267597);
$l7 = (namespace\__loadI64($l3 + 48));
$l12 = (namespace\__loadI64($l3 + 32));
$l8 = ($l12 & 0xFFFFFFFF);
F2605::run($l8, $l6, 0, $l9, $l6, 0, $l4);
$l13 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((!((63 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B152; }
$l14 = (\is_int($v64 = $l6 + -64) ? $v64 : namespace\__add64($l6, -64));
$l1 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B152; }
if (((($l14 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B152; }
$l5 = ($l9 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U((($l5 + 32) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI328U((($l5 + 33) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI328U((($l5 + 35) & 0xFFFFFFFF)));
$l18 = (namespace\__loadI328U((($l5 + 34) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U((($l5 + 36) & 0xFFFFFFFF)));
$l20 = (namespace\__loadI328U((($l5 + 37) & 0xFFFFFFFF)));
$l21 = (namespace\__loadI328U((($l5 + 38) & 0xFFFFFFFF)));
$l22 = (namespace\__loadI328U((($l5 + 39) & 0xFFFFFFFF)));
$l23 = (namespace\__loadI328U((($l5 + 44) & 0xFFFFFFFF)));
$l24 = (namespace\__loadI328U((($l5 + 45) & 0xFFFFFFFF)));
$l25 = (namespace\__loadI328U((($l5 + 46) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI328U((($l5 + 47) & 0xFFFFFFFF)));
$l27 = (namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF)));
$l28 = (namespace\__loadI328U((($l5 + 41) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI328U((($l5 + 43) & 0xFFFFFFFF)));
$l30 = (namespace\__loadI328U((($l5 + 42) & 0xFFFFFFFF)));
$l31 = (((((((int)(($l15 === $l1))) | ((((int)(($l16 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l17 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l18 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l19 === $l1))) | ((((int)(($l20 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l21 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l22 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($l23 === $l1))) | ((((int)(($l24 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l25 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l26 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l27 === $l1))) | ((((int)(($l28 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l29 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l30 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$l32 = (namespace\__loadI328U($l5));
$l33 = (namespace\__loadI328U($l5 + 1));
$l34 = (namespace\__loadI328U($l5 + 3));
$l35 = (namespace\__loadI328U($l5 + 2));
$l36 = (namespace\__loadI328U($l5 + 4));
$l37 = (namespace\__loadI328U($l5 + 5));
$l38 = (namespace\__loadI328U($l5 + 6));
$l39 = (namespace\__loadI328U($l5 + 7));
$l40 = (namespace\__loadI328U($l5 + 12));
$l41 = (namespace\__loadI328U($l5 + 13));
$l42 = (namespace\__loadI328U($l5 + 14));
$l43 = (namespace\__loadI328U($l5 + 15));
$l44 = (namespace\__loadI328U($l5 + 8));
$l45 = (namespace\__loadI328U($l5 + 9));
$l46 = (namespace\__loadI328U($l5 + 11));
$l47 = (namespace\__loadI328U($l5 + 10));
$l48 = (((((((int)(($l32 === $l1))) | ((((int)(($l33 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l34 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l35 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l36 === $l1))) | ((((int)(($l37 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l38 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l39 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($l40 === $l1))) | ((((int)(($l41 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($l42 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($l43 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l44 === $l1))) | ((((int)(($l45 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l46 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l47 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
$l49 = (namespace\__loadI328U((($l5 + 48) & 0xFFFFFFFF)));
$l50 = (namespace\__loadI328U((($l5 + 49) & 0xFFFFFFFF)));
$l51 = (namespace\__loadI328U((($l5 + 51) & 0xFFFFFFFF)));
$l52 = (namespace\__loadI328U((($l5 + 50) & 0xFFFFFFFF)));
$l53 = (namespace\__loadI328U((($l5 + 52) & 0xFFFFFFFF)));
$l54 = (namespace\__loadI328U((($l5 + 53) & 0xFFFFFFFF)));
$l55 = (namespace\__loadI328U((($l5 + 55) & 0xFFFFFFFF)));
$l56 = (namespace\__loadI328U((($l5 + 54) & 0xFFFFFFFF)));
$l57 = (namespace\__loadI328U((($l5 + 60) & 0xFFFFFFFF)));
$l58 = (namespace\__loadI328U((($l5 + 61) & 0xFFFFFFFF)));
$l59 = (namespace\__loadI328U((($l5 + 63) & 0xFFFFFFFF)));
$l60 = (namespace\__loadI328U((($l5 + 62) & 0xFFFFFFFF)));
$l61 = (namespace\__loadI328U((($l5 + 56) & 0xFFFFFFFF)));
$l62 = (namespace\__loadI328U((($l5 + 57) & 0xFFFFFFFF)));
$l63 = (namespace\__loadI328U((($l5 + 59) & 0xFFFFFFFF)));
$l64 = (namespace\__loadI328U((($l5 + 58) & 0xFFFFFFFF)));
$l65 = (((((int)(($l49 === $l1))) | ((((int)(($l50 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l51 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l52 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l53 === $l1))) | ((((int)(($l54 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l55 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l56 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l57 === $l1))) | ((((int)(($l58 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l59 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l60 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l61 === $l1))) | ((((int)(($l62 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l63 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l64 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
$l66 = (namespace\__loadI328U($l5 + 16));
$l67 = (namespace\__loadI328U($l5 + 17));
$l68 = (namespace\__loadI328U($l5 + 19));
$l69 = (namespace\__loadI328U($l5 + 18));
$l70 = (namespace\__loadI328U($l5 + 20));
$l71 = (namespace\__loadI328U($l5 + 21));
$l72 = (namespace\__loadI328U($l5 + 23));
$l73 = (namespace\__loadI328U($l5 + 22));
$l74 = (namespace\__loadI328U($l5 + 28));
$l75 = (namespace\__loadI328U($l5 + 29));
$l76 = (namespace\__loadI328U($l5 + 31));
$l77 = (namespace\__loadI328U($l5 + 30));
$l78 = (namespace\__loadI328U($l5 + 24));
$l79 = (namespace\__loadI328U($l5 + 25));
$l80 = (namespace\__loadI328U($l5 + 27));
$l81 = (namespace\__loadI328U($l5 + 26));
$l82 = (((((int)(($l66 === $l1))) | ((((int)(($l67 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l68 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l69 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l70 === $l1))) | ((((int)(($l71 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l72 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l73 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l74 === $l1))) | ((((int)(($l75 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l76 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l77 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l78 === $l1))) | ((((int)(($l79 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l80 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l81 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if ((($l31 | $l48) | (($l65 | $l82) & 65535))) { goto B224; }
if ((!namespace\__ltu64(31, ((\is_int($v64 = $l6 - $l4) ? $v64 : namespace\__sub64($l6, $l4)))))) { goto B154; }
$l5 = ($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l5 + 2, $l35);
namespace\__storeI328($l5 + 1, $l33);
namespace\__storeI328($l5, $l32);
namespace\__storeI328($l5 + 3, $l34);
namespace\__storeI328($l5 + 4, $l36);
namespace\__storeI328($l5 + 5, $l37);
namespace\__storeI328($l5 + 6, $l38);
namespace\__storeI328($l5 + 7, $l39);
namespace\__storeI328($l5 + 8, $l44);
namespace\__storeI328($l5 + 9, $l45);
namespace\__storeI328($l5 + 10, $l47);
namespace\__storeI328($l5 + 11, $l46);
namespace\__storeI328($l5 + 12, $l40);
namespace\__storeI328($l5 + 13, $l41);
namespace\__storeI328($l5 + 14, $l42);
namespace\__storeI328($l5 + 15, $l43);
namespace\__storeI328($l5 + 16, $l66);
namespace\__storeI328($l5 + 17, $l67);
namespace\__storeI328($l5 + 18, $l69);
namespace\__storeI328($l5 + 19, $l68);
namespace\__storeI328($l5 + 20, $l70);
namespace\__storeI328($l5 + 21, $l71);
namespace\__storeI328($l5 + 22, $l73);
namespace\__storeI328($l5 + 23, $l72);
namespace\__storeI328($l5 + 24, $l78);
namespace\__storeI328($l5 + 25, $l79);
namespace\__storeI328($l5 + 26, $l81);
namespace\__storeI328($l5 + 27, $l80);
namespace\__storeI328($l5 + 28, $l74);
namespace\__storeI328($l5 + 29, $l75);
namespace\__storeI328($l5 + 30, $l77);
namespace\__storeI328($l5 + 31, $l76);
$l11 = (\is_int($v64 = $l4 + 32) ? $v64 : namespace\__add64($l4, 32));
if ((!namespace\__ltu64(31, ((\is_int($v64 = $l6 - $l11) ? $v64 : namespace\__sub64($l6, $l11)))))) { goto B153; }
$l5 = ($l8 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l5 + 2, $l18);
namespace\__storeI328($l5 + 1, $l16);
namespace\__storeI328($l5, $l15);
namespace\__storeI328($l5 + 3, $l17);
namespace\__storeI328($l5 + 4, $l19);
namespace\__storeI328($l5 + 5, $l20);
namespace\__storeI328($l5 + 6, $l21);
namespace\__storeI328($l5 + 7, $l22);
namespace\__storeI328($l5 + 8, $l27);
namespace\__storeI328($l5 + 9, $l28);
namespace\__storeI328($l5 + 10, $l30);
namespace\__storeI328($l5 + 11, $l29);
namespace\__storeI328($l5 + 12, $l23);
namespace\__storeI328($l5 + 13, $l24);
namespace\__storeI328($l5 + 14, $l25);
namespace\__storeI328($l5 + 15, $l26);
namespace\__storeI328($l5 + 16, $l49);
namespace\__storeI328($l5 + 17, $l50);
namespace\__storeI328($l5 + 18, $l52);
namespace\__storeI328($l5 + 19, $l51);
namespace\__storeI328($l5 + 20, $l53);
namespace\__storeI328($l5 + 21, $l54);
namespace\__storeI328($l5 + 22, $l56);
namespace\__storeI328($l5 + 23, $l55);
namespace\__storeI328($l5 + 24, $l61);
namespace\__storeI328($l5 + 25, $l62);
namespace\__storeI328($l5 + 26, $l64);
namespace\__storeI328($l5 + 27, $l63);
namespace\__storeI328($l5 + 28, $l57);
namespace\__storeI328($l5 + 29, $l58);
namespace\__storeI328($l5 + 30, $l60);
namespace\__storeI328($l5 + 31, $l59);
$l4 = (\is_int($v64 = $l4 + 64) ? $v64 : namespace\__add64($l4, 64));
goto B223;
B224:
$l11 = ((((($l65 << (16 & 31)) & 0xFFFFFFFF) | $l31)) << (32 & 63)) | (((($l82 << (16 & 31)) & 0xFFFFFFFF) | $l48));
if ((($l11 === -1))) { goto B223; }
if ((namespace\__ltu64((namespace\__popcnt64($l11)), 9))) { goto B437; }
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 64))) { goto B223; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { continue 1; }
$l31 = (namespace\__loadI328U((($l5 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
namespace\__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l31);
$l4 = namespace\__add64($l4, (((int)(($l31 !== $l1)))));
$l10 = $l11;
continue 1;
}
B437:
$l10 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B458; }
$l83 = namespace\__add64((namespace\__ctz64($l11)), $l13);
if ((($l83 === $l10))) { goto B463; }
$l84 = (\is_int($v64 = $l83 - $l10) ? $v64 : namespace\__sub64($l83, $l10));
F2605::run($l8, $l6, $l4, $l9, $l6, $l10, $l84);
$l4 = (\is_int($v64 = $l84 + $l4) ? $v64 : namespace\__add64($l84, $l4));
B463:
$l10 = (\is_int($v64 = $l83 + 1) ? $v64 : namespace\__add64($l83, 1));
$l11 = ((\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1))) & $l11;
continue 1;
}
B458:
$l11 = (\is_int($v64 = $l13 + 64) ? $v64 : namespace\__add64($l13, 64));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B223; }
$l11 = (\is_int($v64 = $l11 - $l10) ? $v64 : namespace\__sub64($l11, $l10));
F2605::run($l8, $l6, $l4, $l9, $l6, $l10, $l11);
$l4 = (\is_int($v64 = $l4 + $l11) ? $v64 : namespace\__add64($l4, $l11));
B223:
$l13 = (\is_int($v64 = $l13 + 64) ? $v64 : namespace\__add64($l13, 64));
continue 1;
}
B156:
namespace\f48(901133798, 60);
namespace\__trap();
B155:
namespace\f48(901133798, 73);
namespace\__trap();
B154:
namespace\f48(901133798, 163);
namespace\__trap();
B153:
namespace\f48(901133798, 167);
namespace\__trap();
B152:
$l1 = ($l9 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B501; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B501; }
$l5 = (namespace\__loadI328U($l1));
namespace\__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l4 = namespace\__add64($l4, (((int)(($l5 !== $l9)))));
continue 1;
}
B501:
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B83; }
if ((($l4 !== 0))) { goto B519; }
namespace\f85($l12 & 4294967295);
$l8 = 0;
$l7 = 0;
B519:
$l1 = 0;
B84:
namespace\__storeI32($l0, $l8);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return;
B83:
namespace\f48(901133798, 355);
namespace\__trap();
}
}
