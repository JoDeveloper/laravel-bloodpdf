<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1569 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = ($__bloodpdfEngineG0 - 880) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = (namespace\__loadI64($l16 + 8));
$l21 = (($l13 === 0)) ? $l20 : $l13;
$l22 = (((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l21 : 1;
$l23 = (((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : 1;
$l24 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l25 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l26 = (int)(($l25 < $l14));
$l27 = ($l2 & 0xFFFFFFFF);
$l28 = 0;
$l29 = $l14;
$l30 = 0;
$l31 = $l20;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l33 = (($l29 > $l25)) ? $l29 : $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l4))) { goto B40; }
$l34 = ($l2 & 0xFFFFFFFF);
$l28 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l2 = $l28;
$l34 = ($l3 + (($l34 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l34 + 12)))) { continue 1; }
break;
}
$l34 = (namespace\__loadI32($l34 + 4));
if ((($l34 >= $l27))) { goto B35; }
$l34 = ($l1 + ((($l34 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64((($l34 + 2232) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l34 + 2224) & 0xFFFFFFFF));
$l35 = (int)(($l2 < -6917529027641081856));
$l36 = ($l35) ? (((($l2 >> 56) & 255)) & 31) : $t7;
if ((($l36 === 0))) { goto B61; }
$l37 = ($l34 + 2216) & 0xFFFFFFFF;
$l38 = ($l36 & 0xFFFFFFFF);
$l2 = $l6;
$l34 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B74; }
$l21 = (namespace\__loadI64((($l34 + 16) & 0xFFFFFFFF)));
$t11 = namespace\__loadI64((($l34 + 8) & 0xFFFFFFFF));
$l39 = (int)(($l21 < -6917529027641081856));
if ((((($l39) ? (((($l21 >> 56) & 255)) & 31) : $t11) !== $l36))) { goto B79; }
$t13 = namespace\__loadI32($l34);
$t14 = namespace\__loadI32($l37);
if ((((namespace\f21(($l39) ? $l34 : $t13, ($l35) ? $l37 : $t14, $l38)) === 0))) { continue 2; }
B79:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l34 = ($l34 + 56) & 0xFFFFFFFF;
continue 1;
}
B74:
if (($l26)) { goto B36; }
$l31 = (($l24 > $l31)) ? $l24 : $l31;
$l29 = $l33;
continue 1;
B61:
$l39 = ($l34 + 424) & 0xFFFFFFFF;
if (((((F1597::run($l39)) & 1) === 0))) { goto B103; }
F1599::run(($l19 + 152) & 0xFFFFFFFF, $l39, $l22, $l7, $l8);
$l2 = (namespace\__loadI64($l19 + 152));
$t21 = namespace\__loadI64($l19 + 160);
$l21 = (\is_int($v64 = $l2 + $t21) ? $v64 : namespace\__add64($l2, $t21));
$l31 = (($l21 > $l31)) ? $l21 : $l31;
$l32 = (($l2 < $l32)) ? $l2 : $l32;
B103:
$l34 = ($l34 + 512) & 0xFFFFFFFF;
if (((((F1597::run($l34)) & 1) === 0))) { continue 1; }
break;
}
F1599::run(($l19 + 136) & 0xFFFFFFFF, $l34, $l23, $l9, $l10);
$l2 = (namespace\__loadI64($l19 + 136));
$t25 = namespace\__loadI64($l19 + 144);
$l21 = (\is_int($v64 = $l2 + $t25) ? $v64 : namespace\__add64($l2, $t25));
$l29 = (($l21 > $l29)) ? $l21 : $l29;
$l30 = (($l2 < $l30)) ? $l2 : $l30;
continue 1;
B40:
break;
}
if ((($l32 === 0))) { goto B34; }
namespace\__zero24($l19 + 856);
namespace\__storeI64($l19 + 832, 0);
namespace\__storeI64($l19 + 840, 0);
namespace\__storeI64($l19 + 848, 0);
$l2 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 0))) { goto B145; }
$l2 = (namespace\__loadI64($l17 + 8));
$l37 = (namespace\__loadI32($l16));
$l34 = $l37;
$l35 = (namespace\__loadI32($l17));
$l39 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B156; }
F1889::run(($l19 + 856) & 0xFFFFFFFF, $l34);
if ((($l2 === 0))) { goto B142; }
$t33 = namespace\__loadI328U($l39);
F1000::run(($l19 + 832) & 0xFFFFFFFF, $t33);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l34 = ($l34 + 64) & 0xFFFFFFFF;
$l39 = ($l39 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
continue 1;
}
B156:
if ((((namespace\__loadI64($l16 + 16)) === 0))) { goto B173; }
namespace\f80($l37);
B173:
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l19 + 872)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l19 + 864)));
namespace\__storeI64($l16, (namespace\__loadI64($l19 + 856)));
if ((((namespace\__loadI64($l17 + 16)) === 0))) { goto B185; }
namespace\f80($l35);
B185:
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l19 + 848)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l19 + 840)));
namespace\__storeI64($l17, (namespace\__loadI64($l19 + 832)));
goto B34;
B145:
F1888::run(($l19 + 568) & 0xFFFFFFFF, $l2, $l13, $l11, $l12);
F1889::run(($l19 + 856) & 0xFFFFFFFF, ($l19 + 568) & 0xFFFFFFFF);
F1000::run(($l19 + 832) & 0xFFFFFFFF, 0);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B142:
namespace\f48(818161453, 222);
namespace\__trap();
B36:
namespace\f45(818161453, 90);
namespace\__trap();
B35:
namespace\f48(818161453, 41);
namespace\__trap();
B34:
$l25 = (\is_int($v64 = 0 - $l32) ? $v64 : namespace\__sub64(0, $l32));
$l2 = (\is_int($v64 = $l31 + $l25) ? $v64 : namespace\__add64($l31, $l25));
if (((((int)(($l25 < 0))) !== ((int)(($l2 < $l31)))))) { goto B216; }
$l40 = (\is_int($v64 = 0 - $l30) ? $v64 : namespace\__sub64(0, $l30));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (namespace\__loadI64($l16 + 8));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B222; }
F1888::run(($l19 + 504) & 0xFFFFFFFF, (\is_int($v64 = $l21 + $l32) ? $v64 : namespace\__add64($l21, $l32)), $l13, $l11, $l12);
F1889::run($l16, ($l19 + 504) & 0xFFFFFFFF);
F1000::run($l17, 0);
continue 1;
}
B222:
$l33 = (\is_int($v64 = $l29 + $l40) ? $v64 : namespace\__add64($l29, $l40));
if (((((int)(($l40 < 0))) !== ((int)(($l33 < $l29)))))) { goto B235; }
namespace\__zero24($l19 + 808);
namespace\__storeI64($l19 + 784, 0);
namespace\__storeI64($l19 + 792, 0);
namespace\__storeI64($l19 + 800, 0);
namespace\__storeI64($l19 + 760, 0);
namespace\__storeI64($l19 + 768, 0);
namespace\__storeI64($l19 + 776, 0);
$l35 = 1;
$l34 = $l15 & 255;
if ((($l34 === 1))) { goto B250; }
$l35 = (int)(($l34 === 3));
$l39 = 1;
if ((($l34 === 2))) { goto B249; }
B250:
$l39 = (int)(($l34 === 3));
B249:
$l24 = (\is_int($v64 = $l13 - $l32) ? $v64 : namespace\__sub64($l13, $l32));
$l41 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l31 = (\is_int($v64 = $l14 + $l40) ? $v64 : namespace\__add64($l14, $l40));
$l42 = (int)((($l31 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)));
$l14 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
$l43 = (int)(($l14 === 0));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ($l3 + (((($l2 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l2))) { goto B282; }
$l37 = ($l19 + 784) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l34 + 12) & 0xFFFFFFFF))))) { goto B290; }
$l26 = (namespace\__loadI32((($l34 + 4) & 0xFFFFFFFF)));
if ((($l26 >= $l27))) { goto B268; }
$l37 = ($l1 + ((($l26 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64((($l37 + 2232) & 0xFFFFFFFF)));
$t56 = namespace\__loadI64((($l37 + 2224) & 0xFFFFFFFF));
$l38 = (int)(($l36 < -6917529027641081856));
$l20 = ($l38) ? (((($l36 >> 56) & 255)) & 31) : $t56;
if ((($l20 === 0))) { goto B298; }
$l44 = ($l37 + 2216) & 0xFFFFFFFF;
$l45 = ($l20 & 0xFFFFFFFF);
$l46 = (namespace\__loadI32($l34));
$l36 = $l6;
$l37 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === 0))) { goto B315; }
$l28 = (namespace\__loadI64((($l37 + 16) & 0xFFFFFFFF)));
$t61 = namespace\__loadI64((($l37 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l28 < -6917529027641081856));
if ((((($l15) ? (((($l28 >> 56) & 255)) & 31) : $t61) !== $l20))) { goto B320; }
$t63 = namespace\__loadI32($l37);
$t64 = namespace\__loadI32($l44);
if ((((namespace\f21(($l15) ? $l37 : $t63, ($l38) ? $l44 : $t64, $l45)) === 0))) { goto B314; }
B320:
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l37 = ($l37 + 56) & 0xFFFFFFFF;
continue 1;
}
B315:
if ((($l42 === 0))) { goto B313; }
namespace\f45(818161453, 460);
namespace\__trap();
B314:
$l29 = (namespace\__loadI64($l37 + 24));
$l20 = (\is_int($v64 = $l29 + $l40) ? $v64 : namespace\__add64($l29, $l40));
if (((($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B215; }
$l28 = (namespace\__loadI64($l37 + 40));
$l36 = (\is_int($v64 = $l28 + $l25) ? $v64 : namespace\__add64($l28, $l25));
if (((($l36 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B269; }
$l47 = (namespace\__loadI64($l37 + 48));
$l28 = (\is_int($v64 = $l47 - $l28) ? $v64 : namespace\__sub64($l47, $l28));
if (((($l47 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B270; }
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
if ((($l28 === 0))) { goto B271; }
$l47 = (namespace\__loadI64($l37 + 32));
$l29 = (\is_int($v64 = $l47 - $l29) ? $v64 : namespace\__sub64($l47, $l29));
if (((($l47 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B272; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((($l29 === 0))) { goto B273; }
$l47 = (\is_int($v64 = $l36 + $l28) ? $v64 : namespace\__add64($l36, $l28));
if (((($l47 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B274; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B372; }
$t80 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299584 : $t80, $l21, $l47, $l33, $l33, $l25, $l13, $l11, $l12));
B372:
F1891::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l36, $l29, $l28);
$l47 = (\is_int($v64 = $l20 + $l29) ? $v64 : namespace\__add64($l20, $l29));
if (((($l47 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B275; }
namespace\__storeI328($l19 + 496, 0);
namespace\__storeI32($l19 + 492, $l26);
namespace\__storeI32($l19 + 488, $l46);
namespace\__storeI64($l19 + 480, $l29);
namespace\__storeI64($l19 + 472, $l20);
namespace\__storeI64($l19 + 464, $l28);
namespace\__storeI64($l19 + 456, $l36);
namespace\__storeI64($l19 + 448, $l2);
namespace\__storeI3216($l19 + 497, (namespace\__loadI3216U($l34 + 13)));
$l33 = ((($l33 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l47 : $l33;
$l34 = ($l19 + 448) & 0xFFFFFFFF;
goto B283;
B313:
if (((($l24 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B399; }
$t86 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299584 : $t86, $l21, $l41, $l33, $l33, $l25, $l13, $l11, $l12));
B399:
F1891::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l31, $l24, 1, 1);
if (($l43)) { goto B276; }
namespace\__storeI328($l19 + 440, 0);
namespace\__storeI32($l19 + 436, $l26);
namespace\__storeI32($l19 + 432, $l46);
namespace\__storeI64($l19 + 424, 1);
namespace\__storeI64($l19 + 416, $l31);
namespace\__storeI64($l19 + 408, 1);
namespace\__storeI64($l19 + 400, $l24);
namespace\__storeI64($l19 + 392, $l2);
namespace\__storeI3216($l19 + 441, (namespace\__loadI3216U($l34 + 13)));
$l33 = ((($l33 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l33;
$l34 = ($l19 + 392) & 0xFFFFFFFF;
goto B283;
B298:
$l15 = ($l37 + 424) & 0xFFFFFFFF;
$l38 = (F1597::run($l15));
$l44 = ($l37 + 512) & 0xFFFFFFFF;
$l37 = (F1597::run($l44));
if (((($l38 & 1) === 0))) { goto B431; }
if (($l37 & 1)) { goto B289; }
B431:
$l37 = ((($l35) ? $l38 : $l37) & 1) ? (($l19 + 760) & 0xFFFFFFFF) : (($l19 + 784) & 0xFFFFFFFF);
B290:
$l37 = (namespace\f69($l37, 24, 1636322907));
namespace\__storeI64($l37 + 16, $l2);
namespace\__storeI64($l37 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l37, (namespace\__loadI64($l34)));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l34 = ($l34 + 16) & 0xFFFFFFFF;
continue 1;
B289:
break;
}
$l37 = (namespace\__loadI32($l34));
F1599::run(($l19 + 120) & 0xFFFFFFFF, $l15, $l22, $l7, $l8);
$l20 = (namespace\__loadI64($l19 + 128));
$l36 = (namespace\__loadI64($l19 + 120));
F1599::run(($l19 + 104) & 0xFFFFFFFF, $l44, $l23, $l9, $l10);
$l28 = (\is_int($v64 = $l36 - $l32) ? $v64 : namespace\__sub64($l36, $l32));
$l47 = (\is_int($v64 = $l20 + $l28) ? $v64 : namespace\__add64($l20, $l28));
if (((($l47 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B277; }
$t102 = namespace\__loadI64($l19 + 104);
$l36 = (\is_int($v64 = $t102 - $l30) ? $v64 : namespace\__sub64($t102, $l30));
$l29 = (namespace\__loadI64($l19 + 112));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B468; }
$t105 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299584 : $t105, $l21, $l47, $l33, $l33, $l25, $l13, $l11, $l12));
B468:
F1891::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l36, $l28, $l29, $l20);
$l47 = (\is_int($v64 = $l36 + $l29) ? $v64 : namespace\__add64($l36, $l29));
if (((($l47 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B278; }
namespace\__storeI328($l19 + 384, 0);
namespace\__storeI32($l19 + 380, $l26);
namespace\__storeI32($l19 + 376, $l37);
namespace\__storeI64($l19 + 352, $l20);
namespace\__storeI64($l19 + 344, $l28);
namespace\__storeI64($l19 + 336, $l2);
namespace\__storeI3216($l19 + 385, (namespace\__loadI3216U($l34 + 13)));
namespace\__storeI64($l19 + 360, $l36);
namespace\__storeI64($l19 + 368, $l29);
$l33 = ((($l33 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN))) ? $l47 : $l33;
$l34 = ($l19 + 336) & 0xFFFFFFFF;
B283:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
F1892::run($l18, $l34);
continue 1;
B282:
break;
}
namespace\__fill($__bloodpdfEngineM, ($l19 + 632) & 0xFFFFFFFF, 0, 128);
$l5 = (namespace\__loadI32($l19 + 760));
$l14 = (namespace\__loadI64($l19 + 768));
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l14))) { goto B516; }
$l34 = ($l5 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l37 = (namespace\__loadI32($l34 + 4));
if ((($l37 < $l27))) { goto B515; }
namespace\f48(818161453, 658);
namespace\__trap();
B516:
namespace\f689(($l19 + 632) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 776)) === 0))) { goto B528; }
namespace\f80($l5);
B528:
$t117 = namespace\__loadI32($l18);
$l28 = (namespace\__loadI64($l18 + 8));
$l3 = (($l28 === 0)) ? 1299584 : $t117;
$l31 = (((1 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN))) ? $l33 : 1;
$l15 = (namespace\__loadI32($l19 + 784));
$l38 = ($l15 + 12) & 0xFFFFFFFF;
$l2 = 0;
$l29 = (namespace\__loadI64($l19 + 792));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ($l38 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 !== $l2))) { goto B554; }
$l44 = $l35 | $l39;
$l6 = 0;
$l2 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l29))) { goto B581; }
$l34 = ($l15 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l34 + 16));
$l38 = (namespace\__loadI328U($l34 + 14));
$l3 = (namespace\__loadI328U($l34 + 13));
$l37 = (namespace\__loadI32($l34 + 4));
$l26 = (namespace\__loadI32($l34));
$l5 = (namespace\__loadI328U($l34 + 12)) & 1;
if (($l5)) { goto B579; }
if ((($l37 < $l27))) { goto B580; }
namespace\f48(818161453, 1034);
namespace\__trap();
B581:
if ((((namespace\__loadI64($l19 + 800)) === 0))) { goto B604; }
namespace\f80($l15);
B604:
if ((((namespace\__loadI64($l19 + 824)) === 0))) { goto B610; }
namespace\f80((namespace\__loadI6432U($l19 + 808)));
B610:
namespace\__storeI64($l0 + 40, $l23);
namespace\__storeI64($l0 + 32, $l22);
namespace\__storeI64($l0 + 24, $l33);
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l40);
namespace\__storeI64($l0, $l25);
$__bloodpdfEngineG0 = ($l19 + 880) & 0xFFFFFFFF;
return;
B580:
$l34 = ($l1 + ((($l37 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l43 = ($l34 + 424) & 0xFFFFFFFF;
$l42 = (F1597::run($l43));
$l46 = ($l34 + 512) & 0xFFFFFFFF;
$l45 = (F1597::run($l46));
$l42 = $l42 & 1;
if (($l42)) { goto B578; }
$l43 = (namespace\__loadI32($l34 + 500));
$l43 = (($l43 > 1)) ? $l43 : 1;
$l36 = ((($l43 < 256)) ? $l43 : 256);
$l28 = 0;
goto B577;
B579:
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
$l36 = 1;
$l20 = 1;
$l28 = 1;
if (($l35)) { goto B576; }
goto B567;
B578:
F1599::run(($l19 + 24) & 0xFFFFFFFF, $l43, $l22, $l7, $l8);
$t141 = namespace\__loadI64($l19 + 24);
$l28 = (\is_int($v64 = $t141 - $l32) ? $v64 : namespace\__sub64($t141, $l32));
$l36 = (namespace\__loadI64($l19 + 32));
B577:
if (((($l45 & 1) === 0))) { goto B659; }
F1599::run(($l19 + 8) & 0xFFFFFFFF, $l46, $l23, $l9, $l10);
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
$l20 = (namespace\__loadI64($l19 + 16));
if ((($l35 === 0))) { goto B658; }
$t146 = namespace\__loadI64($l19 + 8);
$l28 = (\is_int($v64 = $t146 - $l30) ? $v64 : namespace\__sub64($t146, $l30));
$l24 = (\is_int($v64 = $l28 + $l20) ? $v64 : namespace\__add64($l28, $l20));
if (((($l24 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B673; }
if (($l39 | ((int)(!(($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))))) { goto B679; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B672; }
B679:
$l21 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B671; }
$l31 = ((($l31 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l31;
$l34 = (namespace\__loadI32($l18));
$l47 = (namespace\__loadI64($l18 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B694; }
$l4 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l47 === 0)) ? 1299584 : $l34, $l47, $l21, $l33, $l31, $l25, $l13, $l11, $l12));
B694:
$l45 = (($l47 === 0)) ? 1299584 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t155 = namespace\__loadI32($l19 + 808);
$l24 = (namespace\__loadI64($l19 + 816));
$l34 = (($l24 === 0)) ? 1299584 : $t155;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((F1893::run($l34, $l24, $l4, $l28, $l2, $l20, $l36)) & 1) === 0))) { goto B709; }
$l21 = $l28;
goto B566;
B709:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B670; }
$l21 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B669; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l4 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l45, $l47, $l21, $l33, $l31, $l25, $l13, $l11, $l12));
continue 1;
}
B673:
namespace\f45(818161453, 1113);
namespace\__trap();
B672:
namespace\f45(818161453, 1132);
namespace\__trap();
B671:
namespace\f45(818161453, 1141);
namespace\__trap();
B670:
namespace\f45(818161453, 1176);
namespace\__trap();
B669:
namespace\f45(818161453, 1181);
namespace\__trap();
B659:
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
$l34 = (namespace\__loadI32($l34 + 588));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l20 = ((($l34 < 256)) ? $l34 : 256);
if (($l35)) { goto B576; }
B658:
if (($l42)) { goto B575; }
$l28 = $l20;
goto B567;
B576:
$l28 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B561; }
$l31 = ((($l31 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l31;
$l34 = (namespace\__loadI32($l18));
$l47 = (namespace\__loadI64($l18 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B768; }
$l4 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l47 === 0)) ? 1299584 : $l34, $l47, $l28, $l33, $l31, $l25, $l13, $l11, $l12));
B768:
$l45 = (($l47 === 0)) ? 1299584 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t171 = namespace\__loadI32($l19 + 808);
$l24 = (namespace\__loadI64($l19 + 816));
$l34 = (($l24 === 0)) ? 1299584 : $t171;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((F1893::run($l34, $l24, $l4, $l21, $l2, $l20, $l36)) & 1)) { goto B566; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B574; }
$l28 = (\is_int($v64 = $l21 + $l20) ? $v64 : namespace\__add64($l21, $l20));
if (((($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B573; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { continue 1; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B572; }
$l28 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B571; }
$l21 = 0;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l21 = 0;
$l4 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l45, $l47, $l28, $l33, $l31, $l25, $l13, $l11, $l12));
continue 1;
}
B575:
$l24 = (\is_int($v64 = $l28 + $l36) ? $v64 : namespace\__add64($l28, $l36));
if (((($l24 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B570; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B814; }
$t184 = namespace\__loadI32($l18);
$l4 = (namespace\__loadI64($l18 + 8));
$l4 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l4 === 0)) ? 1299584 : $t184, $l4, $l24, $l33, $l31, $l25, $l13, $l11, $l12));
B814:
if (($l39 | ((int)(!(($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))))) { goto B823; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B569; }
B823:
$t189 = namespace\__loadI32($l19 + 808);
$l2 = (namespace\__loadI64($l19 + 816));
$l34 = (($l2 === 0)) ? 1299584 : $t189;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((F1893::run($l34, $l2, $l4, $l21, $l28, $l20, $l36)) & 1) === 0))) { goto B836; }
$l2 = $l28;
goto B566;
B836:
if ((($l21 === -1))) { goto B568; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
}
B574:
namespace\f45(818161453, 1251);
namespace\__trap();
B573:
namespace\f45(818161453, 1256);
namespace\__trap();
B572:
namespace\f45(818161453, 1266);
namespace\__trap();
B571:
namespace\f45(818161453, 1271);
namespace\__trap();
B570:
namespace\f45(818161453, 1301);
namespace\__trap();
B569:
namespace\f45(818161453, 1331);
namespace\__trap();
B568:
namespace\f45(818161453, 1352);
namespace\__trap();
B567:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B870; }
$t195 = namespace\__loadI32($l18);
$l4 = (namespace\__loadI64($l18 + 8));
$l4 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l4 === 0)) ? 1299584 : $t195, $l4, $l36, $l33, $l31, $l25, $l13, $l11, $l12));
B870:
$t198 = namespace\__loadI32($l19 + 808);
$l24 = (namespace\__loadI64($l19 + 816));
$l34 = (($l24 === 0)) ? 1299584 : $t198;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((F1893::run($l34, $l24, $l4, $l21, $l2, $l28, $l36)) & 1) === 0))) { goto B887; }
$l20 = $l28;
goto B566;
B887:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B894; }
$l20 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l20 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B884; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { continue 1; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B883; }
$l2 = 0;
continue 1;
B894:
break;
}
namespace\f45(818161453, 1392);
namespace\__trap();
B884:
namespace\f45(818161453, 1397);
namespace\__trap();
B883:
namespace\f45(818161453, 1407);
namespace\__trap();
B566:
F1891::run(($l19 + 808) & 0xFFFFFFFF, $l4, $l21, $l2, $l20, $l36);
$l28 = (\is_int($v64 = $l21 + $l20) ? $v64 : namespace\__add64($l21, $l20));
if (((($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B921; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__storeI32($l19 + 212, $l37);
namespace\__storeI32($l19 + 208, $l26);
namespace\__storeI64($l19 + 184, $l36);
namespace\__storeI64($l19 + 176, $l2);
namespace\__storeI64($l19 + 168, $l14);
namespace\__storeI328($l19 + 218, $l38 & 1);
namespace\__storeI328($l19 + 217, $l3 & 1);
namespace\__storeI328($l19 + 216, $l5);
namespace\__storeI64($l19 + 200, $l20);
namespace\__storeI64($l19 + 192, $l21);
F1892::run($l18, ($l19 + 168) & 0xFFFFFFFF);
$l33 = ((($l33 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l33;
if (($l44)) { continue 1; }
$l36 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l36 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B563; }
$l2 = $l36;
if (((($l36 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { continue 1; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B562; }
$l2 = 0;
continue 1;
B921:
break;
}
namespace\f45(818161453, 1423);
namespace\__trap();
B563:
namespace\f45(818161453, 1458);
namespace\__trap();
B562:
namespace\f45(818161453, 1471);
namespace\__trap();
B561:
namespace\f45(818161453, 1216);
namespace\__trap();
B554:
if (((namespace\__loadI328U($l34)) & 1)) { goto B967; }
$l37 = (namespace\__loadI32((($l34 + 4294967288) & 0xFFFFFFFF)));
if ((($l37 >= $l27))) { goto B551; }
$l36 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l37 = ($l1 + ((($l37 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l35 === 0))) { goto B977; }
$l34 = (namespace\__loadI32($l37 + 588));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l2 = ((($l34 < 256)) ? $l34 : 256);
$l31 = ((($l2 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l31 : $l2;
$l2 = $l36;
continue 3;
B977:
$l37 = (namespace\__loadI32($l37 + 500));
$l37 = (($l37 > 1)) ? $l37 : 1;
$l20 = ((($l37 < 256)) ? $l37 : 256);
if (((($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B966; }
B967:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l34 = ($l34 + 24) & 0xFFFFFFFF;
continue 1;
B966:
break;
}
$l4 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l3, $l28, $l20, $l33, $l31, $l25, $l13, $l11, $l12));
$l2 = $l36;
continue 1;
B551:
break;
}
break;
}
namespace\f48(818161453, 966);
namespace\__trap();
B515:
$l6 = (namespace\__loadI64($l34 + 16));
$l38 = (namespace\__loadI328U($l34 + 14));
$l3 = (namespace\__loadI328U($l34 + 13));
$l26 = (namespace\__loadI32($l34));
$l34 = ($l1 + ((($l37 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l35 === 0))) { goto B1024; }
F1599::run(($l19 + 56) & 0xFFFFFFFF, ($l34 + 424) & 0xFFFFFFFF, $l22, $l7, $l8);
$t225 = namespace\__loadI64($l19 + 56);
$l36 = (\is_int($v64 = $t225 - $l32) ? $v64 : namespace\__sub64($t225, $l32));
$l20 = (namespace\__loadI64($l19 + 64));
$l2 = (\is_int($v64 = $l36 + $l20) ? $v64 : namespace\__add64($l36, $l20));
if (((($l2 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1022; }
$l34 = (namespace\__loadI32($l34 + 588));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l15 = (int)(($l34 < 256));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B1039; }
$t230 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299584 : $t230, $l21, $l2, $l33, $l33, $l25, $l13, $l11, $l12));
B1039:
$l34 = ($l15) ? $l34 : 256;
$l2 = 0;
if (($l39)) { goto B1050; }
F597::run(($l19 + 40) & 0xFFFFFFFF, ($l19 + 632) & 0xFFFFFFFF, ($l36 & 0xFFFFFFFF));
$l2 = (namespace\__loadI64($l19 + 40));
$l2 = ((($l2 & 255) === 0)) ? 0 : ((($l2 >> 32) & 4294967295));
B1050:
$l4 = $l34;
$t235 = namespace\__loadI32($l19 + 808);
$l28 = (namespace\__loadI64($l19 + 816));
$l34 = (($l28 === 0)) ? 1299584 : $t235;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((F1893::run($l34, $l28, $l21, $l2, $l36, $l4, $l20)) & 1)) { goto B1063; }
if ((($l2 === -1))) { goto B512; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B1063:
$l28 = (\is_int($v64 = $l2 + $l4) ? $v64 : namespace\__add64($l2, $l4));
$l34 = (int)((($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
if (($l39)) { goto B1078; }
if (($l34)) { goto B511; }
F264::run(($l19 + 632) & 0xFFFFFFFF, ($l36 & 0xFFFFFFFF), ($l28 & 0xFFFFFFFF));
F1891::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l2, $l36, $l4, $l20);
goto B1077;
B1078:
F1891::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l2, $l36, $l4, $l20);
if (($l34)) { goto B510; }
B1077:
namespace\__storeI328($l19 + 328, 0);
namespace\__storeI32($l19 + 324, $l37);
namespace\__storeI32($l19 + 320, $l26);
namespace\__storeI64($l19 + 296, $l20);
namespace\__storeI64($l19 + 288, $l36);
namespace\__storeI64($l19 + 280, $l6);
namespace\__storeI328($l19 + 330, $l38 & 1);
namespace\__storeI328($l19 + 329, $l3 & 1);
namespace\__storeI64($l19 + 304, $l2);
namespace\__storeI64($l19 + 312, $l4);
$l33 = ((($l33 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l33;
$l34 = ($l19 + 280) & 0xFFFFFFFF;
goto B1023;
B1024:
F1599::run(($l19 + 88) & 0xFFFFFFFF, ($l34 + 512) & 0xFFFFFFFF, $l23, $l9, $l10);
$l2 = (namespace\__loadI64($l19 + 88));
$l28 = (namespace\__loadI64($l19 + 96));
$l34 = (namespace\__loadI32($l34 + 500));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l36 = ((($l34 < 256)) ? $l34 : 256);
if ((!(($l21 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1110; }
$t247 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299584 : $t247, $l21, $l36, $l33, $l33, $l25, $l13, $l11, $l12));
B1110:
$l20 = (\is_int($v64 = $l2 - $l30) ? $v64 : namespace\__sub64($l2, $l30));
$l2 = 0;
if (($l39)) { goto B1125; }
F597::run(($l19 + 72) & 0xFFFFFFFF, ($l19 + 632) & 0xFFFFFFFF, ($l20 & 0xFFFFFFFF));
$l2 = (namespace\__loadI64($l19 + 72));
$l2 = ((($l2 & 255) === 0)) ? 0 : ((($l2 >> 32) & 4294967295));
B1125:
$l34 = (namespace\__loadI32($l18));
$l29 = (namespace\__loadI64($l18 + 8));
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1137; }
$l21 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l29 === 0)) ? 1299584 : $l34, $l29, $l4, $l33, $l33, $l25, $l13, $l11, $l12));
B1137:
$l15 = (($l29 === 0)) ? 1299584 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t256 = namespace\__loadI32($l19 + 808);
$l31 = (namespace\__loadI64($l19 + 816));
$l34 = (($l31 === 0)) ? 1299584 : $t256;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((F1893::run($l34, $l31, $l21, $l20, $l2, $l28, $l36)) & 1)) { goto B1151; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B509; }
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B508; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l21 = (F1890::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l15, $l29, $l4, $l33, $l33, $l25, $l13, $l11, $l12));
continue 1;
B1151:
break;
}
if (($l39)) { goto B1173; }
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B507; }
F264::run(($l19 + 632) & 0xFFFFFFFF, ($l20 & 0xFFFFFFFF), ($l4 & 0xFFFFFFFF));
B1173:
F1891::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l2, $l28, $l36);
$l4 = (\is_int($v64 = $l20 + $l28) ? $v64 : namespace\__add64($l20, $l28));
if (((($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B506; }
namespace\__storeI328($l19 + 272, 0);
namespace\__storeI32($l19 + 268, $l37);
namespace\__storeI32($l19 + 264, $l26);
namespace\__storeI64($l19 + 240, $l36);
namespace\__storeI64($l19 + 232, $l2);
namespace\__storeI64($l19 + 224, $l6);
namespace\__storeI328($l19 + 274, $l38 & 1);
namespace\__storeI328($l19 + 273, $l3 & 1);
namespace\__storeI64($l19 + 248, $l20);
namespace\__storeI64($l19 + 256, $l28);
$l33 = ((($l33 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l33;
$l34 = ($l19 + 224) & 0xFFFFFFFF;
B1023:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
F1892::run($l18, $l34);
continue 1;
B1022:
break;
}
namespace\f45(818161453, 683);
namespace\__trap();
B512:
namespace\f45(818161453, 730);
namespace\__trap();
B511:
namespace\f45(818161453, 744);
namespace\__trap();
B510:
namespace\f45(818161453, 757);
namespace\__trap();
B509:
namespace\f45(818161453, 867);
namespace\__trap();
B508:
namespace\f45(818161453, 872);
namespace\__trap();
B507:
namespace\f45(818161453, 904);
namespace\__trap();
B506:
namespace\f45(818161453, 917);
namespace\__trap();
B278:
namespace\f45(818161453, 596);
namespace\__trap();
B277:
namespace\f45(818161453, 566);
namespace\__trap();
B276:
namespace\f45(818161453, 500);
namespace\__trap();
B275:
namespace\f45(818161453, 433);
namespace\__trap();
B274:
namespace\f45(818161453, 403);
namespace\__trap();
B273:
namespace\f45(818161453, 395);
namespace\__trap();
B272:
namespace\f45(818161453, 396);
namespace\__trap();
B271:
namespace\f45(818161453, 389);
namespace\__trap();
B270:
namespace\f45(818161453, 390);
namespace\__trap();
B269:
namespace\f45(818161453, 385);
namespace\__trap();
B268:
namespace\f48(818161453, 326);
namespace\__trap();
B235:
namespace\f45(818161453, 272);
namespace\__trap();
B216:
namespace\f45(818161453, 236);
namespace\__trap();
B215:
namespace\f45(818161453, 381);
namespace\__trap();
}
}
