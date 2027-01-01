<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1492 {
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
if ((($l34 >= $l27))) { goto B33; }
$l34 = ($l1 + ((($l34 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64((($l34 + 2208) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l34 + 2200) & 0xFFFFFFFF));
$l35 = (int)(($l2 < -6917529027641081856));
$l36 = ($l35) ? (((($l2 >> 56) & 255)) & 31) : $t7;
if ((($l36 === 0))) { goto B61; }
$l37 = ($l34 + 2192) & 0xFFFFFFFF;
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
if (($l26)) { goto B34; }
$l31 = (($l24 > $l31)) ? $l24 : $l31;
$l29 = $l33;
continue 1;
B61:
$l39 = ($l34 + 424) & 0xFFFFFFFF;
if (((((F1519::run($l39)) & 1) === 0))) { goto B103; }
F1521::run(($l19 + 152) & 0xFFFFFFFF, $l39, $l22, $l7, $l8);
$l21 = (namespace\__loadI64($l19 + 160));
$l2 = (namespace\__loadI64($l19 + 152));
$t22 = (int)(($l21 < 0));
$l21 = (\is_int($v64 = $l2 + $l21) ? $v64 : namespace\__add64($l2, $l21));
if ((($t22 !== ((int)(($l21 < $l2)))))) { goto B35; }
$l31 = (($l21 > $l31)) ? $l21 : $l31;
$l32 = (($l2 < $l32)) ? $l2 : $l32;
B103:
$l34 = ($l34 + 512) & 0xFFFFFFFF;
if (((((F1519::run($l34)) & 1) === 0))) { continue 1; }
break;
}
F1521::run(($l19 + 136) & 0xFFFFFFFF, $l34, $l23, $l9, $l10);
$l21 = (namespace\__loadI64($l19 + 144));
$l2 = (namespace\__loadI64($l19 + 136));
$t28 = (int)(($l21 < 0));
$l21 = (\is_int($v64 = $l2 + $l21) ? $v64 : namespace\__add64($l2, $l21));
if ((($t28 !== ((int)(($l21 < $l2)))))) { goto B36; }
$l29 = (($l21 > $l29)) ? $l21 : $l29;
$l30 = (($l2 < $l30)) ? $l2 : $l30;
continue 1;
B40:
break;
}
if ((($l32 === (PHP_INT_MIN)))) { goto B141; }
if ((($l30 === (PHP_INT_MIN)))) { goto B144; }
if ((($l32 === 0))) { goto B32; }
namespace\__zero24($l19 + 856);
namespace\__storeI64($l19 + 832, 0);
namespace\__storeI64($l19 + 840, 0);
namespace\__storeI64($l19 + 848, 0);
$l2 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 0))) { goto B159; }
$l2 = (namespace\__loadI64($l17 + 8));
$l37 = (namespace\__loadI32($l16));
$l34 = $l37;
$l35 = (namespace\__loadI32($l17));
$l39 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B170; }
F1872::run(($l19 + 856) & 0xFFFFFFFF, $l34);
if ((($l2 === 0))) { goto B156; }
$t39 = namespace\__loadI328U($l39);
F960::run(($l19 + 832) & 0xFFFFFFFF, $t39);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l34 = ($l34 + 64) & 0xFFFFFFFF;
$l39 = ($l39 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
continue 1;
}
B170:
if ((((namespace\__loadI64($l16 + 16)) === 0))) { goto B187; }
namespace\f85($l37);
B187:
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l19 + 872)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l19 + 864)));
namespace\__storeI64($l16, (namespace\__loadI64($l19 + 856)));
if ((((namespace\__loadI64($l17 + 16)) === 0))) { goto B199; }
namespace\f85($l35);
B199:
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l19 + 848)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l19 + 840)));
namespace\__storeI64($l17, (namespace\__loadI64($l19 + 832)));
goto B32;
B159:
F1871::run(($l19 + 568) & 0xFFFFFFFF, $l2, $l13, $l11, $l12);
F1872::run(($l19 + 856) & 0xFFFFFFFF, ($l19 + 568) & 0xFFFFFFFF);
F960::run(($l19 + 832) & 0xFFFFFFFF, 0);
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B156:
namespace\f48(818161453, 222);
namespace\__trap();
B144:
namespace\f45(818161453, 179);
namespace\__trap();
B141:
namespace\f45(818161453, 175);
namespace\__trap();
B36:
namespace\f45(818161453, 160);
namespace\__trap();
B35:
namespace\f45(818161453, 126);
namespace\__trap();
B34:
namespace\f45(818161453, 90);
namespace\__trap();
B33:
namespace\f48(818161453, 41);
namespace\__trap();
B32:
$l33 = (\is_int($v64 = 0 - $l32) ? $v64 : namespace\__sub64(0, $l32));
$l2 = (\is_int($v64 = $l31 + $l33) ? $v64 : namespace\__add64($l31, $l33));
if (((((int)(($l33 < 0))) !== ((int)(($l2 < $l31)))))) { goto B243; }
$l30 = (\is_int($v64 = 0 - $l30) ? $v64 : namespace\__sub64(0, $l30));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = (namespace\__loadI64($l16 + 8));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B249; }
F1871::run(($l19 + 504) & 0xFFFFFFFF, (\is_int($v64 = $l21 + $l32) ? $v64 : namespace\__add64($l21, $l32)), $l13, $l11, $l12);
F1872::run($l16, ($l19 + 504) & 0xFFFFFFFF);
F960::run($l17, 0);
continue 1;
}
B249:
$l24 = (\is_int($v64 = $l29 + $l30) ? $v64 : namespace\__add64($l29, $l30));
if (((((int)(($l30 < 0))) !== ((int)(($l24 < $l29)))))) { goto B262; }
namespace\__zero24($l19 + 808);
namespace\__storeI64($l19 + 784, 0);
namespace\__storeI64($l19 + 792, 0);
namespace\__storeI64($l19 + 800, 0);
namespace\__storeI64($l19 + 760, 0);
namespace\__storeI64($l19 + 768, 0);
namespace\__storeI64($l19 + 776, 0);
$l35 = 1;
$l34 = $l15 & 255;
if ((($l34 === 1))) { goto B277; }
$l35 = (int)(($l34 === 3));
$l39 = 1;
if ((($l34 === 2))) { goto B276; }
B277:
$l39 = (int)(($l34 === 3));
B276:
$l31 = (\is_int($v64 = $l13 - $l32) ? $v64 : namespace\__sub64($l13, $l32));
$l40 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
$l32 = (\is_int($v64 = $l14 + $l30) ? $v64 : namespace\__add64($l14, $l30));
$l41 = (int)((($l32 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)));
$l14 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
$l42 = (int)(($l14 === 0));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l34 = ($l3 + (((($l2 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l2))) { goto B311; }
$l37 = ($l19 + 784) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l34 + 12) & 0xFFFFFFFF))))) { goto B319; }
$l26 = (namespace\__loadI32((($l34 + 4) & 0xFFFFFFFF)));
if ((($l26 >= $l27))) { goto B295; }
$l37 = ($l1 + ((($l26 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64((($l37 + 2208) & 0xFFFFFFFF)));
$t62 = namespace\__loadI64((($l37 + 2200) & 0xFFFFFFFF));
$l38 = (int)(($l36 < -6917529027641081856));
$l20 = ($l38) ? (((($l36 >> 56) & 255)) & 31) : $t62;
if ((($l20 === 0))) { goto B327; }
$l43 = ($l37 + 2192) & 0xFFFFFFFF;
$l44 = ($l20 & 0xFFFFFFFF);
$l45 = (namespace\__loadI32($l34));
$l36 = $l6;
$l37 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === 0))) { goto B344; }
$l28 = (namespace\__loadI64((($l37 + 16) & 0xFFFFFFFF)));
$t67 = namespace\__loadI64((($l37 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l28 < -6917529027641081856));
if ((((($l15) ? (((($l28 >> 56) & 255)) & 31) : $t67) !== $l20))) { goto B349; }
$t69 = namespace\__loadI32($l37);
$t70 = namespace\__loadI32($l43);
if ((((namespace\f21(($l15) ? $l37 : $t69, ($l38) ? $l43 : $t70, $l44)) === 0))) { goto B343; }
B349:
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1));
$l37 = ($l37 + 56) & 0xFFFFFFFF;
continue 1;
}
B344:
if ((($l41 === 0))) { goto B342; }
namespace\f45(818161453, 460);
namespace\__trap();
B343:
$l29 = (namespace\__loadI64($l37 + 24));
$l20 = (\is_int($v64 = $l29 + $l30) ? $v64 : namespace\__add64($l29, $l30));
if (((($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B241; }
$l28 = (namespace\__loadI64($l37 + 40));
$l36 = (\is_int($v64 = $l28 + $l33) ? $v64 : namespace\__add64($l28, $l33));
if (((($l36 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B296; }
$l25 = (namespace\__loadI64($l37 + 48));
$l28 = (\is_int($v64 = $l25 - $l28) ? $v64 : namespace\__sub64($l25, $l28));
if (((($l25 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B297; }
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
if ((($l28 === 0))) { goto B298; }
$l25 = (namespace\__loadI64($l37 + 32));
$l29 = (\is_int($v64 = $l25 - $l29) ? $v64 : namespace\__sub64($l25, $l29));
if (((($l25 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B299; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((($l29 === 0))) { goto B300; }
$l25 = (\is_int($v64 = $l36 + $l28) ? $v64 : namespace\__add64($l36, $l28));
if (((($l25 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B301; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B401; }
$t86 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299072 : $t86, $l21, $l25, $l24, $l24, $l33, $l13, $l11, $l12));
B401:
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l36, $l29, $l28);
$l25 = (\is_int($v64 = $l20 + $l29) ? $v64 : namespace\__add64($l20, $l29));
if (((($l25 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B302; }
namespace\__storeI328($l19 + 496, 0);
namespace\__storeI32($l19 + 492, $l26);
namespace\__storeI32($l19 + 488, $l45);
namespace\__storeI64($l19 + 480, $l29);
namespace\__storeI64($l19 + 472, $l20);
namespace\__storeI64($l19 + 464, $l28);
namespace\__storeI64($l19 + 456, $l36);
namespace\__storeI64($l19 + 448, $l2);
namespace\__storeI3216($l19 + 497, (namespace\__loadI3216U($l34 + 13)));
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN))) ? $l25 : $l24;
$l34 = ($l19 + 448) & 0xFFFFFFFF;
goto B312;
B342:
if (((($l31 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B428; }
$t92 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299072 : $t92, $l21, $l40, $l24, $l24, $l33, $l13, $l11, $l12));
B428:
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l32, $l31, 1, 1);
if (($l42)) { goto B303; }
namespace\__storeI328($l19 + 440, 0);
namespace\__storeI32($l19 + 436, $l26);
namespace\__storeI32($l19 + 432, $l45);
namespace\__storeI64($l19 + 424, 1);
namespace\__storeI64($l19 + 416, $l32);
namespace\__storeI64($l19 + 408, 1);
namespace\__storeI64($l19 + 400, $l31);
namespace\__storeI64($l19 + 392, $l2);
namespace\__storeI3216($l19 + 441, (namespace\__loadI3216U($l34 + 13)));
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l24;
$l34 = ($l19 + 392) & 0xFFFFFFFF;
goto B312;
B327:
$l15 = ($l37 + 424) & 0xFFFFFFFF;
$l38 = (F1519::run($l15));
$l43 = ($l37 + 512) & 0xFFFFFFFF;
$l37 = (F1519::run($l43));
if (((($l38 & 1) === 0))) { goto B460; }
if (($l37 & 1)) { goto B318; }
B460:
$l37 = ((($l35) ? $l38 : $l37) & 1) ? (($l19 + 760) & 0xFFFFFFFF) : (($l19 + 784) & 0xFFFFFFFF);
B319:
$l37 = (namespace\f74($l37, 24, 1636322907));
namespace\__storeI64($l37 + 16, $l2);
namespace\__storeI64($l37 + 8, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l37, (namespace\__loadI64($l34)));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l34 = ($l34 + 16) & 0xFFFFFFFF;
continue 1;
B318:
break;
}
$l37 = (namespace\__loadI32($l34));
F1521::run(($l19 + 120) & 0xFFFFFFFF, $l15, $l22, $l7, $l8);
$l28 = (namespace\__loadI64($l19 + 128));
$l20 = (namespace\__loadI64($l19 + 120));
F1521::run(($l19 + 104) & 0xFFFFFFFF, $l43, $l23, $l9, $l10);
$l36 = (\is_int($v64 = $l20 + $l33) ? $v64 : namespace\__add64($l20, $l33));
if (((((int)(($l33 < 0))) !== ((int)(($l36 < $l20)))))) { goto B304; }
$l29 = (namespace\__loadI64($l19 + 104));
$l20 = (\is_int($v64 = $l29 + $l30) ? $v64 : namespace\__add64($l29, $l30));
if (((((int)(($l30 < 0))) !== ((int)(($l20 < $l29)))))) { goto B305; }
$l25 = (\is_int($v64 = $l36 + $l28) ? $v64 : namespace\__add64($l36, $l28));
if (((($l25 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B306; }
$l29 = (namespace\__loadI64($l19 + 112));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B502; }
$t113 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299072 : $t113, $l21, $l25, $l24, $l24, $l33, $l13, $l11, $l12));
B502:
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l36, $l29, $l28);
$l25 = (\is_int($v64 = $l20 + $l29) ? $v64 : namespace\__add64($l20, $l29));
if (((($l25 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B307; }
namespace\__storeI328($l19 + 384, 0);
namespace\__storeI32($l19 + 380, $l26);
namespace\__storeI32($l19 + 376, $l37);
namespace\__storeI64($l19 + 352, $l28);
namespace\__storeI64($l19 + 344, $l36);
namespace\__storeI64($l19 + 336, $l2);
namespace\__storeI3216($l19 + 385, (namespace\__loadI3216U($l34 + 13)));
namespace\__storeI64($l19 + 360, $l20);
namespace\__storeI64($l19 + 368, $l29);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN))) ? $l25 : $l24;
$l34 = ($l19 + 336) & 0xFFFFFFFF;
B312:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
F1875::run($l18, $l34);
continue 1;
B311:
break;
}
namespace\__fill($__bloodpdfEngineM, ($l19 + 632) & 0xFFFFFFFF, 0, 128);
$l5 = (namespace\__loadI32($l19 + 760));
$l14 = (namespace\__loadI64($l19 + 768));
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l31 === $l14))) { goto B551; }
$l34 = ($l5 + (namespace\__mul32((($l31 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l37 = (namespace\__loadI32($l34 + 4));
if ((($l37 < $l27))) { goto B550; }
namespace\f48(818161453, 658);
namespace\__trap();
B551:
namespace\f681(($l19 + 632) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 776)) === 0))) { goto B563; }
namespace\f85($l5);
B563:
$t125 = namespace\__loadI32($l18);
$l28 = (namespace\__loadI64($l18 + 8));
$l3 = (($l28 === 0)) ? 1299072 : $t125;
$l32 = (((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : 1;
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
if ((($l29 === $l2))) { goto B589; }
if (((namespace\__loadI328U($l34)) & 1)) { goto B595; }
$l37 = (namespace\__loadI32((($l34 + 4294967288) & 0xFFFFFFFF)));
if ((($l37 >= $l27))) { goto B582; }
$l36 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l37 = ($l1 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l35 === 0))) { goto B605; }
$l34 = (namespace\__loadI32($l37 + 588));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l2 = ((($l34 < 256)) ? $l34 : 256);
$l32 = ((($l2 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN))) ? $l32 : $l2;
$l2 = $l36;
continue 3;
B605:
$l37 = (namespace\__loadI32($l37 + 500));
$l37 = (($l37 > 1)) ? $l37 : 1;
$l20 = ((($l37 < 256)) ? $l37 : 256);
if (((($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B594; }
B595:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l34 = ($l34 + 24) & 0xFFFFFFFF;
continue 1;
B594:
break;
}
$l4 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l3, $l28, $l20, $l24, $l32, $l33, $l13, $l11, $l12));
$l2 = $l36;
continue 1;
B589:
break;
}
break;
}
$l43 = $l35 | $l39;
$l6 = 0;
$l2 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l29))) { goto B667; }
$l34 = ($l15 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l34 + 16));
$l38 = (namespace\__loadI328U($l34 + 14));
$l3 = (namespace\__loadI328U($l34 + 13));
$l37 = (namespace\__loadI32($l34 + 4));
$l26 = (namespace\__loadI32($l34));
$l5 = (namespace\__loadI328U($l34 + 12)) & 1;
if (($l5)) { goto B665; }
if ((($l37 < $l27))) { goto B666; }
namespace\f48(818161453, 1034);
namespace\__trap();
B667:
if ((((namespace\__loadI64($l19 + 800)) === 0))) { goto B690; }
namespace\f85($l15);
B690:
if ((((namespace\__loadI64($l19 + 824)) === 0))) { goto B696; }
namespace\f85((namespace\__loadI6432U($l19 + 808)));
B696:
namespace\__storeI64($l0 + 40, $l23);
namespace\__storeI64($l0 + 32, $l22);
namespace\__storeI64($l0 + 24, $l24);
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI64($l0 + 8, $l30);
namespace\__storeI64($l0, $l33);
$__bloodpdfEngineG0 = ($l19 + 880) & 0xFFFFFFFF;
return;
B666:
$l34 = ($l1 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l42 = ($l34 + 424) & 0xFFFFFFFF;
$l44 = (F1519::run($l42));
$l45 = ($l34 + 512) & 0xFFFFFFFF;
$l41 = (F1519::run($l45));
$l44 = $l44 & 1;
if (($l44)) { goto B720; }
$l42 = (namespace\__loadI32($l34 + 500));
$l42 = (($l42 > 1)) ? $l42 : 1;
$l36 = ((($l42 < 256)) ? $l42 : 256);
$l28 = 0;
goto B719;
B720:
F1521::run(($l19 + 24) & 0xFFFFFFFF, $l42, $l22, $l7, $l8);
$l36 = (namespace\__loadI64($l19 + 24));
$l28 = (\is_int($v64 = $l36 + $l33) ? $v64 : namespace\__add64($l36, $l33));
if ((((int)(($l33 < 0))) ^ ((int)(($l28 < $l36))))) { goto B580; }
$l36 = (namespace\__loadI64($l19 + 32));
B719:
if (((($l41 & 1) === 0))) { goto B658; }
F1521::run(($l19 + 8) & 0xFFFFFFFF, $l45, $l23, $l9, $l10);
$l20 = (namespace\__loadI64($l19 + 8));
$l31 = (\is_int($v64 = $l20 + $l30) ? $v64 : namespace\__add64($l20, $l30));
if (((((int)(($l30 < 0))) !== ((int)(($l31 < $l20)))))) { goto B664; }
$l20 = (namespace\__loadI64($l19 + 16));
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
if ((($l35 === 0))) { goto B657; }
$l28 = (\is_int($v64 = $l31 + $l20) ? $v64 : namespace\__add64($l31, $l20));
if (((($l28 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B663; }
if (($l39 | ((int)(!(($l31 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))))) { goto B757; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B662; }
B757:
$l21 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B661; }
$l32 = ((($l32 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l32;
$l34 = (namespace\__loadI32($l18));
$l25 = (namespace\__loadI64($l18 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B772; }
$l4 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l25 === 0)) ? 1299072 : $l34, $l25, $l21, $l24, $l32, $l33, $l13, $l11, $l12));
B772:
$l44 = (($l25 === 0)) ? 1299072 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t173 = namespace\__loadI32($l19 + 808);
$l28 = (namespace\__loadI64($l19 + 816));
$l34 = (($l28 === 0)) ? 1299072 : $t173;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((F1876::run($l34, $l28, $l4, $l31, $l2, $l20, $l36)) & 1) === 0))) { goto B787; }
$l21 = $l31;
goto B646;
B787:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B660; }
$l21 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B659; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l4 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l44, $l25, $l21, $l24, $l32, $l33, $l13, $l11, $l12));
continue 1;
}
B665:
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
$l36 = 1;
$l20 = 1;
$l28 = 1;
if (($l35)) { goto B656; }
goto B647;
B664:
namespace\f45(818161453, 1078);
namespace\__trap();
B663:
namespace\f45(818161453, 1113);
namespace\__trap();
B662:
namespace\f45(818161453, 1132);
namespace\__trap();
B661:
namespace\f45(818161453, 1141);
namespace\__trap();
B660:
namespace\f45(818161453, 1176);
namespace\__trap();
B659:
namespace\f45(818161453, 1181);
namespace\__trap();
B658:
$l21 = ($l39) ? 0 : $l21;
$l2 = ($l39) ? 0 : $l2;
$l34 = (namespace\__loadI32($l34 + 588));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l20 = ((($l34 < 256)) ? $l34 : 256);
if (($l35)) { goto B656; }
B657:
if (($l44)) { goto B655; }
$l28 = $l20;
goto B647;
B656:
$l28 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B581; }
$l32 = ((($l32 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l32;
$l34 = (namespace\__loadI32($l18));
$l25 = (namespace\__loadI64($l18 + 8));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B858; }
$l4 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l25 === 0)) ? 1299072 : $l34, $l25, $l28, $l24, $l32, $l33, $l13, $l11, $l12));
B858:
$l44 = (($l25 === 0)) ? 1299072 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t190 = namespace\__loadI32($l19 + 808);
$l31 = (namespace\__loadI64($l19 + 816));
$l34 = (($l31 === 0)) ? 1299072 : $t190;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((F1876::run($l34, $l31, $l4, $l21, $l2, $l20, $l36)) & 1)) { goto B646; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B654; }
$l28 = (\is_int($v64 = $l21 + $l20) ? $v64 : namespace\__add64($l21, $l20));
if (((($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B653; }
if ((!(($l32 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { continue 1; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B652; }
$l28 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B651; }
$l21 = 0;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l21 = 0;
$l4 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l44, $l25, $l28, $l24, $l32, $l33, $l13, $l11, $l12));
continue 1;
}
B655:
$l31 = (\is_int($v64 = $l28 + $l36) ? $v64 : namespace\__add64($l28, $l36));
if (((($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B650; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B904; }
$t203 = namespace\__loadI32($l18);
$l4 = (namespace\__loadI64($l18 + 8));
$l4 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l4 === 0)) ? 1299072 : $t203, $l4, $l31, $l24, $l32, $l33, $l13, $l11, $l12));
B904:
if (($l39 | ((int)(!(($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))))) { goto B913; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B649; }
B913:
$t208 = namespace\__loadI32($l19 + 808);
$l2 = (namespace\__loadI64($l19 + 816));
$l34 = (($l2 === 0)) ? 1299072 : $t208;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((F1876::run($l34, $l2, $l4, $l21, $l28, $l20, $l36)) & 1) === 0))) { goto B926; }
$l2 = $l28;
goto B646;
B926:
if ((($l21 === -1))) { goto B648; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
}
B654:
namespace\f45(818161453, 1251);
namespace\__trap();
B653:
namespace\f45(818161453, 1256);
namespace\__trap();
B652:
namespace\f45(818161453, 1266);
namespace\__trap();
B651:
namespace\f45(818161453, 1271);
namespace\__trap();
B650:
namespace\f45(818161453, 1301);
namespace\__trap();
B649:
namespace\f45(818161453, 1331);
namespace\__trap();
B648:
namespace\f45(818161453, 1352);
namespace\__trap();
B647:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B960; }
$t214 = namespace\__loadI32($l18);
$l4 = (namespace\__loadI64($l18 + 8));
$l4 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l4 === 0)) ? 1299072 : $t214, $l4, $l36, $l24, $l32, $l33, $l13, $l11, $l12));
B960:
$t217 = namespace\__loadI32($l19 + 808);
$l31 = (namespace\__loadI64($l19 + 816));
$l34 = (($l31 === 0)) ? 1299072 : $t217;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((F1876::run($l34, $l31, $l4, $l21, $l2, $l28, $l36)) & 1) === 0))) { goto B977; }
$l20 = $l28;
goto B646;
B977:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B984; }
$l20 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l20 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B974; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { continue 1; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B973; }
$l2 = 0;
continue 1;
B984:
break;
}
namespace\f45(818161453, 1392);
namespace\__trap();
B974:
namespace\f45(818161453, 1397);
namespace\__trap();
B973:
namespace\f45(818161453, 1407);
namespace\__trap();
B646:
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l4, $l21, $l2, $l20, $l36);
$l28 = (\is_int($v64 = $l21 + $l20) ? $v64 : namespace\__add64($l21, $l20));
if (((($l28 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B1011; }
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
F1875::run($l18, ($l19 + 168) & 0xFFFFFFFF);
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l24;
if (($l43)) { continue 1; }
$l36 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l36 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B643; }
$l2 = $l36;
if (((($l36 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { continue 1; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l21 === 0))) { goto B642; }
$l2 = 0;
continue 1;
B1011:
break;
}
namespace\f45(818161453, 1423);
namespace\__trap();
B643:
namespace\f45(818161453, 1458);
namespace\__trap();
B642:
namespace\f45(818161453, 1471);
namespace\__trap();
B582:
namespace\f48(818161453, 966);
namespace\__trap();
B581:
namespace\f45(818161453, 1216);
namespace\__trap();
B580:
namespace\f45(818161453, 1057);
namespace\__trap();
B550:
$l6 = (namespace\__loadI64($l34 + 16));
$l38 = (namespace\__loadI328U($l34 + 14));
$l3 = (namespace\__loadI328U($l34 + 13));
$l26 = (namespace\__loadI32($l34));
$l34 = ($l1 + ((($l37 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l35 === 0))) { goto B1073; }
F1521::run(($l19 + 56) & 0xFFFFFFFF, ($l34 + 424) & 0xFFFFFFFF, $l22, $l7, $l8);
$l2 = (namespace\__loadI64($l19 + 56));
$l36 = (\is_int($v64 = $l2 + $l33) ? $v64 : namespace\__add64($l2, $l33));
if ((((int)(($l33 < 0))) ^ ((int)(($l36 < $l2))))) { goto B1071; }
$l20 = (namespace\__loadI64($l19 + 64));
$l2 = (\is_int($v64 = $l36 + $l20) ? $v64 : namespace\__add64($l36, $l20));
if (((($l2 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B547; }
$l34 = (namespace\__loadI32($l34 + 588));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l15 = (int)(($l34 < 256));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B1091; }
$t241 = namespace\__loadI32($l18);
$l21 = (namespace\__loadI64($l18 + 8));
$l21 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l21 === 0)) ? 1299072 : $t241, $l21, $l2, $l24, $l24, $l33, $l13, $l11, $l12));
B1091:
$l34 = ($l15) ? $l34 : 256;
$l2 = 0;
if (($l39)) { goto B1102; }
F604::run(($l19 + 40) & 0xFFFFFFFF, ($l19 + 632) & 0xFFFFFFFF, ($l36 & 0xFFFFFFFF));
$l2 = (namespace\__loadI64($l19 + 40));
$l2 = ((($l2 & 255) === 0)) ? 0 : ((($l2 >> 32) & 4294967295));
B1102:
$l4 = $l34;
$t246 = namespace\__loadI32($l19 + 808);
$l28 = (namespace\__loadI64($l19 + 816));
$l34 = (($l28 === 0)) ? 1299072 : $t246;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((F1876::run($l34, $l28, $l21, $l2, $l36, $l4, $l20)) & 1)) { goto B1115; }
if ((($l2 === -1))) { goto B546; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B1115:
$l28 = (\is_int($v64 = $l2 + $l4) ? $v64 : namespace\__add64($l2, $l4));
$l34 = (int)((($l28 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
if (($l39)) { goto B1130; }
if (($l34)) { goto B545; }
F292::run(($l19 + 632) & 0xFFFFFFFF, ($l36 & 0xFFFFFFFF), ($l28 & 0xFFFFFFFF));
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l2, $l36, $l4, $l20);
goto B1129;
B1130:
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l2, $l36, $l4, $l20);
if (($l34)) { goto B544; }
B1129:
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
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l24;
$l34 = ($l19 + 280) & 0xFFFFFFFF;
goto B1072;
B1073:
F1521::run(($l19 + 88) & 0xFFFFFFFF, ($l34 + 512) & 0xFFFFFFFF, $l23, $l9, $l10);
$l2 = (namespace\__loadI64($l19 + 88));
$l20 = (\is_int($v64 = $l2 + $l30) ? $v64 : namespace\__add64($l2, $l30));
if ((((int)(($l30 < 0))) ^ ((int)(($l20 < $l2))))) { goto B242; }
$l28 = (namespace\__loadI64($l19 + 96));
$l34 = (namespace\__loadI32($l34 + 500));
$l34 = (($l34 > 1)) ? $l34 : 1;
$l36 = ((($l34 < 256)) ? $l34 : 256);
if ((!(($l21 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1165; }
$t259 = namespace\__loadI32($l18);
$l2 = (namespace\__loadI64($l18 + 8));
$l21 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l2 === 0)) ? 1299072 : $t259, $l2, $l36, $l24, $l24, $l33, $l13, $l11, $l12));
B1165:
$l2 = 0;
if (($l39)) { goto B1179; }
F604::run(($l19 + 72) & 0xFFFFFFFF, ($l19 + 632) & 0xFFFFFFFF, ($l20 & 0xFFFFFFFF));
$l2 = (namespace\__loadI64($l19 + 72));
$l2 = ((($l2 & 255) === 0)) ? 0 : ((($l2 >> 32) & 4294967295));
B1179:
$l34 = (namespace\__loadI32($l18));
$l29 = (namespace\__loadI64($l18 + 8));
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1191; }
$l21 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, (($l29 === 0)) ? 1299072 : $l34, $l29, $l4, $l24, $l24, $l33, $l13, $l11, $l12));
B1191:
$l15 = (($l29 === 0)) ? 1299072 : $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t268 = namespace\__loadI32($l19 + 808);
$l32 = (namespace\__loadI64($l19 + 816));
$l34 = (($l32 === 0)) ? 1299072 : $t268;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((F1876::run($l34, $l32, $l21, $l20, $l2, $l28, $l36)) & 1)) { goto B1205; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l2 === 0))) { goto B543; }
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B542; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l21 = (F1873::run($l16, $l17, ($l19 + 808) & 0xFFFFFFFF, $l15, $l29, $l4, $l24, $l24, $l33, $l13, $l11, $l12));
continue 1;
B1205:
break;
}
if (($l39)) { goto B1227; }
$l4 = (\is_int($v64 = $l2 + $l36) ? $v64 : namespace\__add64($l2, $l36));
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B541; }
F292::run(($l19 + 632) & 0xFFFFFFFF, ($l20 & 0xFFFFFFFF), ($l4 & 0xFFFFFFFF));
B1227:
F1874::run(($l19 + 808) & 0xFFFFFFFF, $l21, $l20, $l2, $l28, $l36);
$l4 = (\is_int($v64 = $l20 + $l28) ? $v64 : namespace\__add64($l20, $l28));
if (((($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B540; }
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
$l24 = ((($l24 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l24;
$l34 = ($l19 + 224) & 0xFFFFFFFF;
B1072:
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
F1875::run($l18, $l34);
continue 1;
B1071:
break;
}
namespace\f45(818161453, 672);
namespace\__trap();
B547:
namespace\f45(818161453, 683);
namespace\__trap();
B546:
namespace\f45(818161453, 730);
namespace\__trap();
B545:
namespace\f45(818161453, 744);
namespace\__trap();
B544:
namespace\f45(818161453, 757);
namespace\__trap();
B543:
namespace\f45(818161453, 867);
namespace\__trap();
B542:
namespace\f45(818161453, 872);
namespace\__trap();
B541:
namespace\f45(818161453, 904);
namespace\__trap();
B540:
namespace\f45(818161453, 917);
namespace\__trap();
B307:
namespace\f45(818161453, 596);
namespace\__trap();
B306:
namespace\f45(818161453, 566);
namespace\__trap();
B305:
namespace\f45(818161453, 559);
namespace\__trap();
B304:
namespace\f45(818161453, 553);
namespace\__trap();
B303:
namespace\f45(818161453, 500);
namespace\__trap();
B302:
namespace\f45(818161453, 433);
namespace\__trap();
B301:
namespace\f45(818161453, 403);
namespace\__trap();
B300:
namespace\f45(818161453, 395);
namespace\__trap();
B299:
namespace\f45(818161453, 396);
namespace\__trap();
B298:
namespace\f45(818161453, 389);
namespace\__trap();
B297:
namespace\f45(818161453, 390);
namespace\__trap();
B296:
namespace\f45(818161453, 385);
namespace\__trap();
B295:
namespace\f48(818161453, 326);
namespace\__trap();
B262:
namespace\f45(818161453, 272);
namespace\__trap();
B243:
namespace\f45(818161453, 236);
namespace\__trap();
B242:
namespace\f45(818161453, 790);
namespace\__trap();
B241:
namespace\f45(818161453, 381);
namespace\__trap();
}
}
