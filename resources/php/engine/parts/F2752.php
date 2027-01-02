<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2752 {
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
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if ((($l6 !== 0))) { goto B84; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 96, $l7);
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B100; }
if ((($l7 !== -5764607523034234880))) { goto B99; }
B100:
namespace\f115(($l3 + 80) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 96));
B99:
$l4 = (namespace\__loadI64($l3 + 88));
$l1 = (namespace\__loadI32($l3 + 84));
$l8 = (namespace\__loadI32($l3 + 80));
goto B83;
B84:
$t12 = namespace\__loadI32($l1);
$l9 = ($l5) ? $l1 : $t12;
$l4 = (F2705::run($l9, $l6, 0, $l6, $l2));
if ((($l4 !== $l6))) { goto B118; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 72, $l7);
namespace\__storeI64($l3 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B133; }
if ((($l7 !== -5764607523034234880))) { goto B132; }
B133:
namespace\f115(($l3 + 56) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 72));
B132:
$l4 = (namespace\__loadI64($l3 + 64));
$l1 = (namespace\__loadI32($l3 + 60));
$l8 = (namespace\__loadI32($l3 + 56));
goto B83;
B118:
if ((((23 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B156; }
namespace\__zero24($l3 + 104);
F2758::run(($l3 + 104) & 0xFFFFFFFF, 0, $l9, $l6, 0, $l4);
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
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B170; }
$l5 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l5 === $l8))) { continue 1; }
break;
}
if ((($l11 === $l10))) { goto B155; }
namespace\__storeI328((((($l3 + 104) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B170:
break;
}
if ((!(($l11 ^ \PHP_INT_MIN) < (25 ^ \PHP_INT_MIN)))) { goto B154; }
F710::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, $l11, 1802267597);
$l7 = (namespace\__loadI64($l3 + 24));
$l4 = (namespace\__loadI64($l3 + 16));
$l1 = (namespace\__loadI32($l3 + 12));
$l8 = (namespace\__loadI32($l3 + 8));
goto B83;
B156:
namespace\f73(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 1802267597);
$l7 = (namespace\__loadI64($l3 + 48));
$l12 = (namespace\__loadI64($l3 + 32));
$l8 = ($l12 & 0xFFFFFFFF);
F2714::run($l8, $l6, 0, $l9, $l6, 0, $l4);
$l13 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((!((63 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B151; }
$l14 = (\is_int($v64 = $l6 + -64) ? $v64 : namespace\__add64($l6, -64));
$l1 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B151; }
if (((($l14 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B151; }
$l5 = ($l9 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U($l5 + 16));
$l16 = (namespace\__loadI328U($l5 + 17));
$l17 = (namespace\__loadI328U($l5 + 18));
$l18 = (namespace\__loadI328U($l5 + 19));
$l19 = (namespace\__loadI328U($l5 + 20));
$l20 = (namespace\__loadI328U($l5 + 21));
$l21 = (namespace\__loadI328U($l5 + 22));
$l22 = (namespace\__loadI328U($l5 + 23));
$l23 = (namespace\__loadI328U($l5 + 24));
$l24 = (namespace\__loadI328U($l5 + 25));
$l25 = (namespace\__loadI328U($l5 + 26));
$l26 = (namespace\__loadI328U($l5 + 27));
$l27 = (namespace\__loadI328U($l5 + 28));
$l28 = (namespace\__loadI328U($l5 + 29));
$l29 = (namespace\__loadI328U($l5 + 30));
$l30 = (namespace\__loadI328U($l5 + 31));
$l31 = (namespace\__loadI328U((($l5 + 47) & 0xFFFFFFFF)));
$l32 = (namespace\__loadI328U((($l5 + 46) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI328U((($l5 + 45) & 0xFFFFFFFF)));
$l34 = (namespace\__loadI328U((($l5 + 44) & 0xFFFFFFFF)));
$l35 = (namespace\__loadI328U((($l5 + 43) & 0xFFFFFFFF)));
$l36 = (namespace\__loadI328U((($l5 + 42) & 0xFFFFFFFF)));
$l37 = (namespace\__loadI328U((($l5 + 41) & 0xFFFFFFFF)));
$l38 = (namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF)));
$l39 = (namespace\__loadI328U((($l5 + 39) & 0xFFFFFFFF)));
$l40 = (namespace\__loadI328U((($l5 + 38) & 0xFFFFFFFF)));
$l41 = (namespace\__loadI328U((($l5 + 37) & 0xFFFFFFFF)));
$l42 = (namespace\__loadI328U((($l5 + 36) & 0xFFFFFFFF)));
$l43 = (namespace\__loadI328U((($l5 + 32) & 0xFFFFFFFF)));
$l44 = (namespace\__loadI328U((($l5 + 33) & 0xFFFFFFFF)));
$l45 = (namespace\__loadI328U((($l5 + 34) & 0xFFFFFFFF)));
$l46 = (namespace\__loadI328U((($l5 + 35) & 0xFFFFFFFF)));
$l47 = (namespace\__loadI328U((($l5 + 63) & 0xFFFFFFFF)));
$l48 = (namespace\__loadI328U((($l5 + 62) & 0xFFFFFFFF)));
$l49 = (namespace\__loadI328U((($l5 + 61) & 0xFFFFFFFF)));
$l50 = (namespace\__loadI328U((($l5 + 60) & 0xFFFFFFFF)));
$l51 = (namespace\__loadI328U((($l5 + 59) & 0xFFFFFFFF)));
$l52 = (namespace\__loadI328U((($l5 + 58) & 0xFFFFFFFF)));
$l53 = (namespace\__loadI328U((($l5 + 57) & 0xFFFFFFFF)));
$l54 = (namespace\__loadI328U((($l5 + 56) & 0xFFFFFFFF)));
$l55 = (namespace\__loadI328U((($l5 + 55) & 0xFFFFFFFF)));
$l56 = (namespace\__loadI328U((($l5 + 54) & 0xFFFFFFFF)));
$l57 = (namespace\__loadI328U((($l5 + 53) & 0xFFFFFFFF)));
$l58 = (namespace\__loadI328U((($l5 + 52) & 0xFFFFFFFF)));
$l59 = (namespace\__loadI328U((($l5 + 51) & 0xFFFFFFFF)));
$l60 = (namespace\__loadI328U((($l5 + 50) & 0xFFFFFFFF)));
$l61 = (namespace\__loadI328U((($l5 + 49) & 0xFFFFFFFF)));
$l62 = (namespace\__loadI328U((($l5 + 48) & 0xFFFFFFFF)));
$l63 = (namespace\__loadI328U($l5));
$l64 = (namespace\__loadI328U($l5 + 1));
$l65 = (namespace\__loadI328U($l5 + 2));
$l66 = (namespace\__loadI328U($l5 + 3));
$l67 = (namespace\__loadI328U($l5 + 4));
$l68 = (namespace\__loadI328U($l5 + 5));
$l69 = (namespace\__loadI328U($l5 + 6));
$l70 = (namespace\__loadI328U($l5 + 7));
$l71 = (namespace\__loadI328U($l5 + 8));
$l72 = (namespace\__loadI328U($l5 + 9));
$l73 = (namespace\__loadI328U($l5 + 10));
$l74 = (namespace\__loadI328U($l5 + 11));
$l75 = (namespace\__loadI328U($l5 + 12));
$l76 = (namespace\__loadI328U($l5 + 13));
$l77 = (namespace\__loadI328U($l5 + 14));
$l78 = (namespace\__loadI328U($l5 + 15));
$l79 = (namespace\f584((0 - ((int)(($l63 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l64 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l65 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l66 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l67 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l68 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l69 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l70 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l71 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l72 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l73 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l74 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l75 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l76 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l77 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l78 === $l1)))) & 0xFFFFFFFF));
$l80 = (namespace\f584((0 - ((int)(($l15 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l29 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l30 === $l1)))) & 0xFFFFFFFF));
$t105 = namespace\f584((0 - ((int)(($l43 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l44 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l45 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l46 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l42 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l41 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l40 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l39 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l38 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l37 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l36 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l35 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l34 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l33 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l32 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l31 === $l1)))) & 0xFFFFFFFF);
$t106 = namespace\f584((0 - ((int)(($l62 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l61 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l60 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l59 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l58 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l57 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l56 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l55 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l54 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l53 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l52 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l51 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l50 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l49 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l48 === $l1)))) & 0xFFFFFFFF, (0 - ((int)(($l47 === $l1)))) & 0xFFFFFFFF);
$l81 = $t105 | (($t106 << (16 & 31)) & 0xFFFFFFFF);
$l79 = $l79 | (($l80 << (16 & 31)) & 0xFFFFFFFF);
if (($l81 | $l79)) { goto B356; }
if ((!namespace\__ltu64(31, ((\is_int($v64 = $l6 - $l4) ? $v64 : namespace\__sub64($l6, $l4)))))) { goto B153; }
$l5 = ($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l5 + 2, $l65);
namespace\__storeI328($l5 + 1, $l64);
namespace\__storeI328($l5, $l63);
namespace\__storeI328($l5 + 3, $l66);
namespace\__storeI328($l5 + 4, $l67);
namespace\__storeI328($l5 + 5, $l68);
namespace\__storeI328($l5 + 6, $l69);
namespace\__storeI328($l5 + 7, $l70);
namespace\__storeI328($l5 + 8, $l71);
namespace\__storeI328($l5 + 9, $l72);
namespace\__storeI328($l5 + 10, $l73);
namespace\__storeI328($l5 + 11, $l74);
namespace\__storeI328($l5 + 12, $l75);
namespace\__storeI328($l5 + 13, $l76);
namespace\__storeI328($l5 + 14, $l77);
namespace\__storeI328($l5 + 15, $l78);
namespace\__storeI328($l5 + 16, $l15);
namespace\__storeI328($l5 + 17, $l16);
namespace\__storeI328($l5 + 18, $l17);
namespace\__storeI328($l5 + 19, $l18);
namespace\__storeI328($l5 + 20, $l19);
namespace\__storeI328($l5 + 21, $l20);
namespace\__storeI328($l5 + 22, $l21);
namespace\__storeI328($l5 + 23, $l22);
namespace\__storeI328($l5 + 24, $l23);
namespace\__storeI328($l5 + 25, $l24);
namespace\__storeI328($l5 + 26, $l25);
namespace\__storeI328($l5 + 27, $l26);
namespace\__storeI328($l5 + 28, $l27);
namespace\__storeI328($l5 + 29, $l28);
namespace\__storeI328($l5 + 30, $l29);
namespace\__storeI328($l5 + 31, $l30);
$l11 = (\is_int($v64 = $l4 + 32) ? $v64 : namespace\__add64($l4, 32));
if ((!namespace\__ltu64(31, ((\is_int($v64 = $l6 - $l11) ? $v64 : namespace\__sub64($l6, $l11)))))) { goto B152; }
$l5 = ($l8 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI328($l5 + 2, $l45);
namespace\__storeI328($l5 + 1, $l44);
namespace\__storeI328($l5, $l43);
namespace\__storeI328($l5 + 3, $l46);
namespace\__storeI328($l5 + 4, $l42);
namespace\__storeI328($l5 + 5, $l41);
namespace\__storeI328($l5 + 6, $l40);
namespace\__storeI328($l5 + 7, $l39);
namespace\__storeI328($l5 + 8, $l38);
namespace\__storeI328($l5 + 9, $l37);
namespace\__storeI328($l5 + 10, $l36);
namespace\__storeI328($l5 + 11, $l35);
namespace\__storeI328($l5 + 12, $l34);
namespace\__storeI328($l5 + 13, $l33);
namespace\__storeI328($l5 + 14, $l32);
namespace\__storeI328($l5 + 15, $l31);
namespace\__storeI328($l5 + 16, $l62);
namespace\__storeI328($l5 + 17, $l61);
namespace\__storeI328($l5 + 18, $l60);
namespace\__storeI328($l5 + 19, $l59);
namespace\__storeI328($l5 + 20, $l58);
namespace\__storeI328($l5 + 21, $l57);
namespace\__storeI328($l5 + 22, $l56);
namespace\__storeI328($l5 + 23, $l55);
namespace\__storeI328($l5 + 24, $l54);
namespace\__storeI328($l5 + 25, $l53);
namespace\__storeI328($l5 + 26, $l52);
namespace\__storeI328($l5 + 27, $l51);
namespace\__storeI328($l5 + 28, $l50);
namespace\__storeI328($l5 + 29, $l49);
namespace\__storeI328($l5 + 30, $l48);
namespace\__storeI328($l5 + 31, $l47);
$l4 = (\is_int($v64 = $l4 + 64) ? $v64 : namespace\__add64($l4, 64));
goto B355;
B356:
$l11 = ($l81 << (32 & 63)) | $l79;
if ((($l11 === -1))) { goto B355; }
if ((namespace\__ltu64((namespace\__popcnt64($l11)), 9))) { goto B440; }
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 64))) { goto B355; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { continue 1; }
$l15 = (namespace\__loadI328U((($l5 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
namespace\__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l15);
$l4 = namespace\__add64($l4, (((int)(($l15 !== $l1)))));
$l10 = $l11;
continue 1;
}
B440:
$l10 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B461; }
$l82 = namespace\__add64((namespace\__ctz64($l11)), $l13);
if ((($l82 === $l10))) { goto B466; }
$l83 = (\is_int($v64 = $l82 - $l10) ? $v64 : namespace\__sub64($l82, $l10));
F2714::run($l8, $l6, $l4, $l9, $l6, $l10, $l83);
$l4 = (\is_int($v64 = $l83 + $l4) ? $v64 : namespace\__add64($l83, $l4));
B466:
$l10 = (\is_int($v64 = $l82 + 1) ? $v64 : namespace\__add64($l82, 1));
$l11 = ((\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1))) & $l11;
continue 1;
}
B461:
$l11 = (\is_int($v64 = $l13 + 64) ? $v64 : namespace\__add64($l13, 64));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B355; }
$l11 = (\is_int($v64 = $l11 - $l10) ? $v64 : namespace\__sub64($l11, $l10));
F2714::run($l8, $l6, $l4, $l9, $l6, $l10, $l11);
$l4 = (\is_int($v64 = $l4 + $l11) ? $v64 : namespace\__add64($l4, $l11));
B355:
$l13 = (\is_int($v64 = $l13 + 64) ? $v64 : namespace\__add64($l13, 64));
continue 1;
}
B155:
namespace\f48(901133798, 60);
namespace\__trap();
B154:
namespace\f48(901133798, 73);
namespace\__trap();
B153:
namespace\f48(901133798, 163);
namespace\__trap();
B152:
namespace\f48(901133798, 167);
namespace\__trap();
B151:
$l1 = ($l9 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B504; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B504; }
$l5 = (namespace\__loadI328U($l1));
namespace\__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l4 = namespace\__add64($l4, (((int)(($l5 !== $l9)))));
continue 1;
}
B504:
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B82; }
if ((($l4 !== 0))) { goto B522; }
namespace\f80($l12 & 4294967295);
$l8 = 0;
$l7 = 0;
B522:
$l1 = 0;
B83:
namespace\__storeI32($l0, $l8);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return;
B82:
namespace\f48(901133798, 355);
namespace\__trap();
}
}
