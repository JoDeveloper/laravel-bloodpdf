<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1540 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l44 = 0.0;
$l45 = 0;
$l6 = ($__bloodpdfEngineG0 - 800) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l11 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1;
if ((($l11 === 0))) { goto B43; }
namespace\f78(($l6 + 240) & 0xFFFFFFFF, 0, 0, 0, 4, $l11, 0, 199243979);
$l9 = (namespace\__loadI32($l6 + 240));
$l10 = (namespace\__loadI64($l6 + 256));
B43:
namespace\__store24($l6 + 776, $l10, 0, $l9);
$l12 = 1;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = $l8;
$l15 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B66; }
F119::run(($l6 + 760) & 0xFFFFFFFF, $l2, $l7);
$l7 = (namespace\__loadI64($l6 + 768));
$l9 = (namespace\__loadI32($l6 + 760));
if ((($l9 === 173))) { continue 1; }
break;
}
namespace\__storeI32((namespace\f74(($l6 + 776) & 0xFFFFFFFF, 4, 199243979)), $l9);
$t10 = F1924::run($l9);
$l13 = ((((int)(((($l9 + 4294965654) & 0xFFFFFFFF) < 4294967286))) & $t10) & ((int)(((($l9 + 4294965510) & 0xFFFFFFFF) < 4294967286)))) | $l13;
$l8 = 1;
$l12 = 0;
$l16 = ($l9 + 4294959090) & 0xFFFFFFFF;
if ((($l16 < 2))) { continue 1; }
$l12 = 0;
if ((($l9 === 1564))) { continue 1; }
$l12 = 0;
if ((((($l9 + 4294959062) & 0xFFFFFFFF) < 5))) { continue 1; }
$l17 = $l15 ^ 1;
$l15 = (int)(((($l9 + 4294959002) & 0xFFFFFFFF) < 4));
$l8 = $l15 | $l14;
$l12 = 0;
if (($l15)) { continue 1; }
$l12 = 0;
if (($l17 & 1)) { continue 1; }
$l12 = 1;
$l8 = $l14;
if ((($l16 > 4294967293))) { continue 1; }
$l9 = (F1019::run($l9)) & 255;
if ((($l9 > 11))) { goto B108; }
$l8 = $l14;
if ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 2572)) { continue 1; }
B108:
$l12 = 0;
$l8 = $l14;
continue 1;
B66:
break;
}
$l9 = 0;
$l11 = 0;
$l7 = (namespace\__loadI64($l6 + 784));
if ((($l7 === 0))) { goto B125; }
namespace\f78(($l6 + 216) & 0xFFFFFFFF, 0, 0, 0, 28, $l7, 0, 199243979);
$l9 = (namespace\__loadI32($l6 + 216));
$l11 = (namespace\__loadI64($l6 + 232));
B125:
namespace\__storeI64($l6 + 752, $l11);
namespace\__storeI32($l6 + 740, 0);
namespace\__storeI32($l6 + 736, $l9);
namespace\__storeI64($l6 + 744, 0);
if ((($l7 !== 0))) { goto B141; }
if ((((namespace\__loadI64($l6 + 792)) === 0))) { goto B140; }
namespace\f85((namespace\__loadI6432U($l6 + 776)));
goto B140;
B141:
if (((($l13 & 1) === 0))) { goto B152; }
if (((($l15 & 1) === 0))) { goto B155; }
namespace\f75(($l6 + 184) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$l11 = (namespace\__loadI64($l6 + 192));
$l9 = (namespace\__loadI32($l6 + 184));
namespace\__storeI328($l9 + 16, 1);
namespace\__storeI64($l9 + 8, $l7);
namespace\__storeI64($l9, 0);
namespace\__storeI64($l6 + 720, 1);
namespace\__storeI32($l6 + 716, 0);
namespace\__storeI64($l6 + 728, $l11);
namespace\__storeI32($l6 + 712, $l9);
goto B151;
B155:
$t32 = namespace\__loadI32($l6 + 776);
F1816::run(($l6 + 712) & 0xFFFFFFFF, $t32, $l7, 1);
goto B151;
B152:
if (($l14 & 1)) { goto B176; }
namespace\f75(($l6 + 200) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$l11 = (namespace\__loadI64($l6 + 208));
$l9 = (namespace\__loadI32($l6 + 200));
namespace\__storeI328($l9 + 16, 0);
namespace\__storeI64($l9 + 8, $l7);
namespace\__storeI64($l9, 0);
namespace\__storeI64($l6 + 720, 1);
namespace\__storeI32($l6 + 716, 0);
namespace\__storeI64($l6 + 728, $l11);
namespace\__storeI32($l6 + 712, $l9);
goto B151;
B176:
$t36 = namespace\__loadI32($l6 + 776);
F1816::run(($l6 + 712) & 0xFFFFFFFF, $t36, $l7, 0);
B151:
$t37 = namespace\__loadI32($l1 + 40);
$l18 = (namespace\__loadI64($l1 + 48));
$l15 = (($l18 === 0)) ? 1298688 : $t37;
$t39 = namespace\__loadI6432U($l1 + 740);
$l19 = (namespace\__loadI32($l1 + 736));
$l20 = $l19;
$l21 = (\is_int($v64 = $t39 + $l20) ? $v64 : namespace\__add64($t39, $l20));
$t41 = namespace\__loadI6432U($l1 + 732);
$l22 = (namespace\__loadI32($l1 + 728));
$l23 = $l22;
$l24 = (\is_int($v64 = $t41 + $l23) ? $v64 : namespace\__add64($t41, $l23));
$l25 = (namespace\__loadI3216U((($l1 + 754) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI3216U((($l1 + 762) & 0xFFFFFFFF)));
$l27 = (namespace\__loadI64($l6 + 720));
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === $l27))) { goto B225; }
$l9 = ((namespace\__loadI32($l6 + 712)) + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9 + 8));
$l29 = (namespace\__loadI64($l9));
$l11 = (\is_int($v64 = $l10 - $l29) ? $v64 : namespace\__sub64($l10, $l29));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B224; }
namespace\f45(99621989, 224);
namespace\__trap();
B225:
if ((((namespace\__loadI64($l6 + 728)) === 0))) { goto B240; }
namespace\f85((namespace\__loadI6432U($l6 + 712)));
B240:
if ((((namespace\__loadI64($l6 + 792)) === 0))) { goto B247; }
namespace\f85((namespace\__loadI6432U($l6 + 776)));
B247:
if (((($l5 & 1) === 0))) { goto B140; }
$l9 = (namespace\__loadI32($l6 + 736));
$l7 = (namespace\__loadI64($l6 + 744));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B140; }
$l2 = (namespace\__loadI32($l9));
if ((($l2 > 127))) { goto B264; }
$t63 = namespace\__loadI64($l1 + 384);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN)))) { goto B223; }
$l12 = ($l9 + 20) & 0xFFFFFFFF;
$l8 = (namespace\__loadI3216U($l12));
$t67 = namespace\__loadI3216U((((namespace\__loadI32($l1 + 376)) + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (((($l8 & 65535) !== $t67))) { goto B264; }
namespace\__storeI3216($l12, (F1016::run($l1, $l2, $l8, 1)));
B264:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B224:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l9 = (namespace\__loadI328U($l9 + 16));
if ((($l11 === 0))) { continue 1; }
namespace\f78(($l6 + 160) & 0xFFFFFFFF, 0, 0, 0, 28, $l11, 0, 199243979);
namespace\__storeI64($l6 + 696, 0);
namespace\__storeI32($l6 + 692, 0);
namespace\__storeI64($l6 + 704, (namespace\__loadI64($l6 + 176)));
namespace\__storeI6432($l6 + 688, (namespace\__loadI64($l6 + 160)));
$l2 = (namespace\__loadI32($l6 + 776));
$l30 = (namespace\__loadI64($l6 + 784));
if (($l9 & 1)) { goto B303; }
$l7 = 0;
$l31 = (\is_int($v64 = $l30 - $l29) ? $v64 : namespace\__sub64($l30, $l29));
$l31 = ((($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? 0 : $l31;
$l12 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l2 + ((((((\is_int($v64 = $l29 + $l7) ? $v64 : namespace\__add64($l29, $l7))) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l12;
if ((($l11 === $l7))) { goto B220; }
if ((($l31 === $l7))) { goto B222; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l8 = (namespace\__loadI32($l9));
$l12 = 1;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = $l8 & 4294967168;
if ((($l8 === 2304))) { continue 1; }
break;
}
$l16 = ((int)(($l8 === 3584))) | $l16;
$l12 = $l13;
continue 1;
}
B303:
if (((($l10 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B221; }
if (((($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B221; }
$l31 = (F292::run($l11, 1, 313406395));
$l32 = ($l31 & 0xFFFFFFFF);
$l9 = 0;
$l12 = ($l11 & 0xFFFFFFFF);
$l8 = (int)(($l12 === 0));
if (($l8)) { goto B344; }
namespace\__fill($__bloodpdfEngineM, $l32, 0, $l12);
B344:
$l33 = (F292::run($l11, 1, 313406395));
$l17 = ($l33 & 0xFFFFFFFF);
if (($l8)) { goto B354; }
namespace\__fill($__bloodpdfEngineM, $l17, 0, $l12);
B354:
$l34 = (((($l30 === 0)) ? 1298688 : $l2) + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l30 = (namespace\f267($l11, 1, 313406395));
$l35 = ($l30 & 0xFFFFFFFF);
$l36 = (namespace\f267($l11, 1, 313406395));
$l37 = ($l36 & 0xFFFFFFFF);
$l38 = (namespace\f267($l11, 1, 313406395));
$l39 = ($l38 & 0xFFFFFFFF);
$l7 = 0;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = $l8 & 1;
$l41 = $l12 & 1;
$l42 = $l9 & 1;
$l14 = ($l7 & 0xFFFFFFFF);
$l9 = ($l17 + $l14) & 0xFFFFFFFF;
$l12 = ($l35 + $l14) & 0xFFFFFFFF;
$l8 = ($l37 + $l14) & 0xFFFFFFFF;
$l13 = ($l39 + $l14) & 0xFFFFFFFF;
$l14 = ($l34 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l7))) { goto B383; }
$l43 = (namespace\__loadI32($l14));
$l16 = (F1771::run($l43)) & 255;
namespace\__storeI328($l9, $l16);
namespace\__storeI328($l12, $l42);
namespace\__storeI328($l8, $l41);
namespace\__storeI328($l13, $l40);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$t93 = ($l16 + 4294967294) & 0xFFFFFFFF;
if ($t93 === 0) { goto B404; } elseif ($t93 === 1) { goto B404; } elseif ($t93 === 2) { continue 1; } else { goto B385; }
B404:
break;
}
$l9 = 1;
goto B384;
B385:
$l9 = 0;
B384:
$l12 = ($l43 + 4294965483) & 0xFFFFFFFF;
$l8 = ((int)(($l12 < 27))) & (69206019 >> (($l12 & 134217727) & 31));
$l12 = (int)(($l16 === 1));
continue 1;
B383:
break;
}
$l40 = ($l34 + 4294967292) & 0xFFFFFFFF;
$l16 = 0;
$l10 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l16 & 1) ? 4 : 3;
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l12 = ($l10 & 0xFFFFFFFF);
$l9 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l40 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === -1))) { goto B440; }
$l8 = (namespace\__loadI328U((($l17 + $l9) & 0xFFFFFFFF)));
if ((((namespace\__loadI32($l12)) !== 1808))) { goto B439; }
$l13 = $l14;
if (((namespace\__loadI328U((($l35 + $l9) & 0xFFFFFFFF))))) { goto B449; }
$l13 = 0;
$t100 = namespace\__loadI328U((($l37 + $l9) & 0xFFFFFFFF));
if ((($l16 | ($t100 ^ 4294967295)) & 1)) { goto B449; }
$l13 = ((namespace\__loadI328U((($l39 + $l9) & 0xFFFFFFFF))) + 5) & 0xFFFFFFFF;
B449:
namespace\__storeI328((($l32 + $l9) & 0xFFFFFFFF), $l13);
$t103 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t103 === 0) { goto B432; } elseif ($t103 === 1) { goto B432; } elseif ($t103 === 2) { goto B434; } elseif ($t103 === 3) { goto B438; } else { goto B434; }
B440:
namespace\f85($l38 & 4294967295);
namespace\f85($l36 & 4294967295);
namespace\f85($l30 & 4294967295);
namespace\f85($l33 & 4294967295);
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l17 = (int)((($l26 & 65535) > ($l25 & 65535)));
if (($l17)) { goto B472; }
namespace\f78(($l6 + 96) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 199243979);
$l9 = (namespace\__loadI32($l6 + 96));
$l10 = (namespace\__loadI64($l6 + 112));
B472:
namespace\__store24($l6 + 664, $l10, 0, $l9);
$l13 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = ($l2 + ((((((\is_int($v64 = $l29 + $l7) ? $v64 : namespace\__add64($l29, $l7))) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l7;
if ((($l11 === $l10))) { goto B498; }
$l7 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = (namespace\__loadI32($l12));
if ((((($l9 + 4294965504) & 0xFFFFFFFF) < 80))) { goto B496; }
if (((($l9 & 4294967280) === 2144))) { goto B496; }
if (((($l9 & 4294967040) === 1536))) { goto B497; }
if ((((($l9 + 4294965424) & 0xFFFFFFFF) < 48))) { goto B497; }
$l8 = ((int)(((($l9 + 4294965088) & 0xFFFFFFFF) < 96))) | $l8;
if ((($l9 !== 8204))) { goto B495; }
$l41 = (namespace\__loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l16 = 0;
$l42 = 1;
$l9 = 8204;
$l14 = 0;
goto B492;
B498:
namespace\f85($l31 & 4294967295);
$l7 = (namespace\__loadI64($l6 + 696));
$l7 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : 1), -1);
$l9 = (namespace\__loadI32($l6 + 688));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B530; }
$l2 = ($l9 + 28) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l2)) !== 1617))) { goto B535; }
if ((((((namespace\__loadI32($l9)) + 4294965685) & 0xFFFFFFFF) > 5))) { goto B535; }
$l11 = (namespace\__loadI64($l2));
$l10 = (namespace\__loadI64($l9));
namespace\__storeI64($l2, $l10);
namespace\__storeI64($l9, $l11);
$l11 = (namespace\__loadI64($l2 + 8));
$l30 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l2 + 8, $l30);
namespace\__storeI64($l9 + 8, $l11);
$l11 = (namespace\__loadI64($l2 + 16));
$l29 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l2 + 16, $l29);
namespace\__storeI64($l9 + 16, $l11);
$l12 = (namespace\__loadI32($l2 + 24));
$l14 = (namespace\__loadI32($l9 + 24));
namespace\__storeI32($l2 + 24, $l14);
namespace\__storeI32($l9 + 24, $l12);
namespace\__storeI32($l6 + 656, $l14);
namespace\__storeI64($l6 + 648, $l29);
namespace\__storeI64($l6 + 640, $l30);
namespace\__storeI64($l6 + 632, $l10);
B535:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = $l2;
continue 1;
}
B530:
if (((($l13 & ((int)(($l22 !== 0)))) !== 1))) { goto B577; }
namespace\__storeI32($l6 + 628, 1667460464);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 628) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 624, 1769172844);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 624) & 0xFFFFFFFF, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 620, 1718185569);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 620) & 0xFFFFFFFF, 1, 4, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 616, 1718185522);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 616) & 0xFFFFFFFF, 1, 6, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 612, 1718185523);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 612) & 0xFFFFFFFF, 1, 7, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 608, 1835361385);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 608) & 0xFFFFFFFF, 1, 3, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 604, 1835361330);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 604) & 0xFFFFFFFF, 1, 5, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 600, 1768843636);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 600) & 0xFFFFFFFF, 1, 2, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI64($l6 + 592, 7161124129887512935);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 592) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
if (((($l3 & 1) === 0))) { goto B577; }
namespace\__storeI32($l6 + 588, 1818847073);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 588) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
B577:
if (((((($l13 ^ 4294967295) | $l8) & 1) === 0))) { goto B605; }
if ((($l17 === 0))) { goto B604; }
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B610; }
namespace\f85((namespace\__loadI6432U($l6 + 664)));
B610:
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 0, 0, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 2, 4, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 3, 3, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 4, 2, ($l6 + 688) & 0xFFFFFFFF);
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 5, 0, ($l6 + 688) & 0xFFFFFFFF);
if (((($l3 & 1) === 0))) { goto B603; }
F2456::run($l1, $l15, $l18, $l24, $l20, $l21, 6, 0, ($l6 + 688) & 0xFFFFFFFF);
goto B603;
B605:
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B603; }
namespace\f85((namespace\__loadI6432U($l6 + 664)));
goto B603;
B604:
if ((($l22 === 0))) { goto B635; }
namespace\__storeI32($l6 + 584, 1667460464);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1751474802, ($l6 + 584) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
B635:
$l7 = 0;
$l9 = (namespace\__loadI32($l6 + 688));
$l2 = (namespace\__loadI32($l6 + 664));
$l11 = (namespace\__loadI64($l6 + 672));
$l10 = (namespace\__loadI64($l6 + 696));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l7))) { goto B654; }
$l30 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B663; }
$l14 = (namespace\__loadI32($l6 + 688));
$l16 = ($l30 & 0xFFFFFFFF);
$l13 = ($l14 + ((($l16 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l13 + 22)))) { goto B661; }
if ((((namespace\__loadI32($l13)) !== 1604))) { goto B661; }
$l29 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l14 + $l8) & 0xFFFFFFFF;
$l7 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l7;
if ((($l29 === $l11))) { goto B661; }
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l2 = ($l9 + 50) & 0xFFFFFFFF;
$l12 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l12;
if (((namespace\__loadI328U($l2)))) { continue 1; }
break;
}
$l9 = 0;
$l31 = (namespace\__loadI64($l6 + 672));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B694; }
$l9 = (int)((((namespace\__loadI328U((((namespace\__loadI32($l6 + 664)) + $l16) & 0xFFFFFFFF))) & 6) === 2));
B694:
$l7 = (F1912::run((namespace\__loadI32($l12)), $l9));
if (((($l7 & 255) !== 1))) { goto B661; }
$l9 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l2 = (F79::run($l1, $l9));
if (((($l2 & 65535) === 0))) { goto B661; }
namespace\__storeI32($l13, $l9);
namespace\__storeI3216((($l13 + 20) & 0xFFFFFFFF), $l2);
$l7 = 0;
$l9 = 0;
$l2 = 0;
$l33 = 0;
if ((($l29 === 0))) { goto B719; }
namespace\f78(($l6 + 72) & 0xFFFFFFFF, 0, 0, 0, 28, $l29, 0, 199243979);
$l2 = (namespace\__loadI32($l6 + 72));
$l33 = (namespace\__loadI64($l6 + 88));
B719:
namespace\__store24($l6 + 560, $l33, 0, $l2);
if ((($l31 === 0))) { goto B732; }
namespace\f78(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 1, $l31, 0, 199243979);
$l9 = (namespace\__loadI32($l6 + 48));
$l7 = (namespace\__loadI64($l6 + 64));
B732:
namespace\__storeI64($l6 + 552, $l7);
$l7 = 0;
namespace\__storeI64($l6 + 544, 0);
namespace\__storeI32($l6 + 540, 0);
namespace\__storeI32($l6 + 536, $l9);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l9 = $l14;
$l13 = (namespace\__loadI32($l6 + 664));
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l7))) { goto B662; }
if ((($l11 === $l7))) { goto B755; }
namespace\__storeI32($l6 + 416, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 408, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 400, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 392, (namespace\__loadI64($l9)));
$l12 = (namespace\f74(($l6 + 560) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l12 + 24, (namespace\__loadI32($l6 + 416)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l6 + 408)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l6 + 400)));
namespace\__storeI64($l12, (namespace\__loadI64($l6 + 392)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B755; }
$l12 = (namespace\__loadI328U($l2));
namespace\__storeI328((namespace\f74(($l6 + 536) & 0xFFFFFFFF, 1, 199243979)), $l12);
B755:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B663:
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B603; }
namespace\f85((namespace\__loadI6432U($l6 + 664)));
goto B603;
B662:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { goto B796; }
namespace\f85($l14);
B796:
namespace\__storeI64($l6 + 704, (namespace\__loadI64($l6 + 576)));
namespace\__storeI64($l6 + 696, (namespace\__loadI64($l6 + 568)));
namespace\__storeI64($l6 + 688, (namespace\__loadI64($l6 + 560)));
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B808; }
namespace\f85($l13);
B808:
namespace\__storeI64($l6 + 680, (namespace\__loadI64($l6 + 552)));
namespace\__storeI64($l6 + 672, (namespace\__loadI64($l6 + 544)));
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l6 + 536)));
$l10 = (namespace\__loadI64($l6 + 696));
B661:
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B654:
$l13 = (int)((($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)));
if ((($l13 === 0))) { goto B828; }
if ((((namespace\__loadI328U((($l9 + 27) & 0xFFFFFFFF))) === 0))) { goto B832; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B651; }
$l8 = 65152;
$l12 = (namespace\__loadI32($l9));
if ((($l12 === 1569))) { goto B839; }
$l16 = 1;
$l8 = (namespace\__loadI328U($l2));
$l14 = $l8;
$t207 = $l8;
if ($t207 === 0) { goto B848; } elseif ($t207 === 1) { goto B851; } elseif ($t207 === 2) { goto B850; } elseif ($t207 === 3) { goto B849; } elseif ($t207 === 4) { goto B850; } elseif ($t207 === 5) { goto B849; } elseif ($t207 === 6) { goto B849; } else { goto B850; }
B851:
$l14 = 0;
$l8 = 2;
goto B848;
B850:
$l16 = 3;
B849:
$l14 = (int)((($l8 & 6) === 2));
$l8 = $l16;
B848:
$l16 = ($l12 + 4294965726) & 0xFFFFFFFF;
if ((($l16 > 40))) { goto B864; }
if ((((($l12 + 4294965701) & 0xFFFFFFFF) < 6))) { goto B832; }
$l8 = (((namespace\__loadI328U((($l16 + 1239408) & 0xFFFFFFFF))) | 65152) + (((((1 << ($l16 & 63)) & 824633843887) === 0)) ? $l8 : $l14)) & 0xFFFFFFFF;
goto B839;
B864:
if ((($l12 === 1746))) { goto B874; }
if ((($l12 === 1670))) { goto B882; }
if ((($l12 === 1688))) { goto B881; }
if ((($l12 === 1705))) { goto B880; }
if ((($l12 === 1711))) { goto B879; }
if ((($l12 === 1729))) { goto B878; }
if ((($l12 === 1740))) { goto B877; }
if ((($l12 !== 1662))) { goto B832; }
$l8 = ($l8 + 64342) & 0xFFFFFFFF;
goto B839;
B882:
$l8 = ($l8 + 64378) & 0xFFFFFFFF;
goto B839;
B881:
$l8 = $l14 | 64394;
goto B839;
B880:
$l8 = ($l8 + 64398) & 0xFFFFFFFF;
goto B839;
B879:
$l8 = ($l8 + 64402) & 0xFFFFFFFF;
goto B839;
B878:
$l8 = ($l8 + 64422) & 0xFFFFFFFF;
goto B839;
B877:
$l8 = $l8 | 64508;
goto B839;
B874:
$l8 = $l14 | 64430;
B839:
$l12 = (F79::run($l1, $l8));
if (((($l12 & 65535) === 0))) { goto B832; }
if ((($l13 === 0))) { goto B650; }
namespace\__storeI3216((($l9 + 20) & 0xFFFFFFFF), $l12);
B832:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
B828:
break;
}
namespace\f48(99621989, 803);
namespace\__trap();
B651:
namespace\f48(99621989, 809);
namespace\__trap();
B650:
namespace\f48(99621989, 832);
namespace\__trap();
B603:
$l30 = (namespace\__loadI64($l6 + 696));
$l8 = (namespace\__loadI32($l6 + 688));
if (((($l42 & 1) === 0))) { goto B948; }
$l12 = ($l8 + 4294967268) & 0xFFFFFFFF;
$l11 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l12 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l7))) { goto B957; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l9)) === 8204))) { continue 1; }
break;
}
$l10 = (namespace\__loadI64($l9));
$l29 = (namespace\__loadI64($l9 + 8));
$l31 = (namespace\__loadI64($l9 + 16));
$l2 = ($l8 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l2 + 16, $l31);
namespace\__storeI64($l2 + 8, $l29);
namespace\__storeI64($l2, $l10);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B957:
break;
}
if ((!(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B948; }
namespace\__storeI64($l6 + 696, $l11);
$l30 = $l11;
B948:
F83::run($l1, $l15, $l18, $l20, $l21, $l8, $l30);
if (((($l4 & 1) === 0))) { goto B992; }
$t234 = namespace\__loadI32($l1 + 352);
$l7 = (namespace\__loadI64($l1 + 360));
$t236 = namespace\__loadI3216U($l1 + 768);
F2457::run($l1, $l15, $l18, $l20, $l21, (($l7 === 0)) ? 1298688 : $t234, $l7, $t236, $l8, $l30);
$l7 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l30 : 1), -1);
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B992; }
if ((((namespace\__loadI328U((($l9 + 50) & 0xFFFFFFFF))) !== 1))) { goto B1006; }
if (((namespace\__loadI328U((($l9 + 52) & 0xFFFFFFFF))))) { goto B1006; }
if ((((namespace\__loadI32($l9)) !== 1617))) { goto B1006; }
$l44 = 210.0;
$l12 = (namespace\__loadI32((($l9 + 28) & 0xFFFFFFFF)));
$l2 = ($l12 + 4294965685) & 0xFFFFFFFF;
if ((($l2 <= 5))) { goto B1018; }
if ((($l12 === 1648))) { goto B1017; }
goto B1006;
B1018:
if ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 27)) { goto B1017; }
$l44 = -90.0;
B1017:
namespace\__storeF32((($l9 + 36) & 0xFFFFFFFF), $l44);
B1006:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B992:
$l9 = 0;
$l11 = 0;
$l7 = 0;
$l2 = 0;
$l10 = 0;
if ((($l30 === 0))) { goto B1044; }
namespace\f78(($l6 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l30, 0, 199243979);
$l2 = (namespace\__loadI32($l6 + 24));
$l10 = (namespace\__loadI64($l6 + 40));
$l7 = $l30;
B1044:
namespace\__store24($l6 + 512, $l10, 0, $l2);
if ((($l7 === 0))) { goto B1058; }
namespace\f78($l6, 0, 0, 0, 8, $l7, 0, 199243979);
$l9 = (namespace\__loadI32($l6));
$l11 = (namespace\__loadI64($l6 + 16));
B1058:
namespace\__storeI64($l6 + 504, $l11);
$l10 = 0;
namespace\__storeI64($l6 + 496, 0);
namespace\__storeI32($l6 + 492, 0);
namespace\__storeI32($l6 + 488, $l9);
$l11 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l12 = ($l8 + 50) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1074; }
$l9 = ($l12 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l7 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l7))) { goto B1084; }
$l7 = $l30;
goto B1081;
B1084:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l2 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
if (($l2)) { continue 1; }
break;
}
B1081:
namespace\__storeI64((namespace\f74(($l6 + 512) & 0xFFFFFFFF, 8, 199243979)), $l10);
namespace\__storeI64((namespace\f74(($l6 + 488) & 0xFFFFFFFF, 8, 199243979)), $l7);
$l10 = $l7;
continue 1;
}
B1074:
$l10 = (namespace\__loadI64($l6 + 520));
$l31 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l13 = (namespace\__loadI32($l6 + 488));
$l14 = (namespace\__loadI32($l6 + 512));
$l33 = (namespace\__loadI64($l6 + 496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1118; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B1117; }
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64((($l13 + $l9) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI64((($l14 + $l9) & 0xFFFFFFFF)));
$l11 = (\is_int($v64 = $l7 - $l29) ? $v64 : namespace\__sub64($l7, $l29));
$l7 = ((($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? 0 : $l11;
$l11 = (\is_int($v64 = $l30 - $l29) ? $v64 : namespace\__sub64($l30, $l29));
$l11 = ((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? 0 : $l11;
$l9 = ($l8 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
if ((($l11 === 0))) { goto B1116; }
namespace\__storeI32($l6 + 479, (namespace\__loadI32($l9 + 23)));
namespace\__storeI64($l6 + 472, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 464, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 456, (namespace\__loadI64($l9)));
$l12 = (namespace\__loadI328U((($l9 + 27) & 0xFFFFFFFF)));
$l2 = (namespace\f74(($l6 + 736) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI328($l2 + 27, $l12 | 128);
namespace\__storeI32($l2 + 23, (namespace\__loadI32($l6 + 479)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 472)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 464)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 456)));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1118:
if ((((namespace\__loadI64($l6 + 504)) === 0))) { goto B1171; }
namespace\f85($l13);
B1171:
if ((((namespace\__loadI64($l6 + 528)) === 0))) { goto B1177; }
namespace\f85($l14);
B1177:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { continue 5; }
goto B219;
B1117:
namespace\f48(99621989, 1199);
namespace\__trap();
B1116:
namespace\f48(99621989, 1203);
namespace\__trap();
B497:
$l8 = 1;
goto B495;
B496:
$l13 = 1;
B495:
$l12 = ($l12 + 4) & 0xFFFFFFFF;
if (((F82::run($l9)) & 1)) { continue 1; }
break;
}
$l12 = $l9;
$l40 = (F80::run($l9));
$l16 = $l40 & 1;
if (($l16)) { goto B1206; }
$l12 = (F1286::run($l9));
B1206:
$l14 = (F79::run($l1, $l12));
if ((($l19 === 0))) { goto B1218; }
if (((($l14 & 65535) === 0))) { goto B1218; }
$l16 = (int)((((F1908::run($l1, $l15, $l18, $l20, $l21, $l14)) & 65535) === 3));
$l41 = (namespace\__loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (($l40 & 1)) { goto B492; }
goto B1217;
B1218:
$l41 = (namespace\__loadI328U((($l32 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (($l16)) { goto B492; }
B1217:
if (((((F1771::run($l9)) & 255) === 0))) { goto B492; }
$l12 = $l41 & 255;
$l40 = 1;
$l41 = 0;
$t301 = $l12;
if ($t301 === 0) { goto B491; } elseif ($t301 === 1) { goto B1247; } elseif ($t301 === 2) { goto B1246; } elseif ($t301 === 3) { goto B1245; } elseif ($t301 === 4) { goto B1244; } elseif ($t301 === 5) { goto B1243; } else { goto B1242; }
B1247:
$l40 = 2;
$l41 = 1;
goto B491;
B1246:
$l40 = 3;
$l41 = 2;
goto B491;
B1245:
$l40 = 4;
$l41 = 3;
goto B491;
B1244:
$l40 = 5;
$l41 = 4;
goto B491;
B1243:
$l40 = 6;
$l41 = 5;
goto B491;
B1242:
$l40 = 7;
$l41 = 6;
goto B491;
B492:
$l40 = 0;
B491:
$l12 = (namespace\f74(($l6 + 688) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l12 + 4, 0);
namespace\__storeI32($l12, $l9);
namespace\__storeI64($l12 + 12, 0);
namespace\__storeI328($l12 + 27, $l40);
namespace\__storeI328($l12 + 26, 0);
namespace\__storeI3216($l12 + 24, 0);
namespace\__storeI328($l12 + 23, (int)(($l9 === 32)));
namespace\__storeI328($l12 + 22, $l16);
namespace\__storeI3216($l12 + 20, $l14);
if (($l17)) { continue 1; }
namespace\__storeI328((namespace\f74(($l6 + 664) & 0xFFFFFFFF, 1, 199243979)), $l41);
continue 1;
}
B439:
$t305 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t305 === 0) { goto B433; } elseif ($t305 === 1) { goto B435; } elseif ($t305 === 2) { goto B434; } elseif ($t305 === 3) { goto B438; } else { goto B434; }
B438:
$l12 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
continue 1;
}
B435:
$l12 = $l16 & 1;
$t306 = namespace\__loadI328U((($l35 + $l9) & 0xFFFFFFFF));
namespace\__storeI328((($l32 + $l9) & 0xFFFFFFFF), ($t306) ? (($l12) ? 2 : 3) : $l12);
goto B432;
B434:
$l16 = (int)(($l8 === 3));
$l10 = $l7;
continue 1;
B433:
$t307 = namespace\__loadI328U((($l35 + $l9) & 0xFFFFFFFF));
namespace\__storeI328((($l32 + $l9) & 0xFFFFFFFF), ($t307) ? 3 : 0);
B432:
$l16 = 1;
$l10 = $l7;
continue 1;
}
B223:
namespace\f48(99621989, 1861);
namespace\__trap();
B222:
namespace\f48(99621989, 1229);
namespace\__trap();
B221:
namespace\f48(99621989, 244);
namespace\__trap();
B220:
if (($l13 & 1)) { goto B1331; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1343; }
$l10 = (\is_int($v64 = $l7 + $l29) ? $v64 : namespace\__add64($l7, $l29));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1342; }
$l12 = (namespace\__loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((F82::run($l12)) & 1) === 0))) { goto B1349; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
B1349:
$l31 = 1;
$l8 = (F80::run($l12));
$l13 = (F79::run($l1, $l12));
if (((($l3 & 1) === 0))) { goto B1338; }
if ((($l16 | $l8) & 1)) { goto B1338; }
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1))), $l11))) { goto B1338; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1341; }
$l9 = (namespace\__loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((F80::run($l9)) & 1)) { goto B1338; }
$l14 = (F79::run($l1, $l9));
$t324 = namespace\__loadI32($l1 + 256);
$l10 = (namespace\__loadI64($l1 + 264));
F1309::run(($l6 + 120) & 0xFFFFFFFF, (($l10 === 0)) ? 1298688 : $t324, $l10, (($l13 << (16 & 31)) & 0xFFFFFFFF) | ($l14 & 65535));
$l31 = 1;
$l14 = $l12;
if (((((namespace\__loadI64($l6 + 120)) & 255) !== 1))) { goto B1337; }
$l13 = ((namespace\__loadI64($l6 + 128)) & 0xFFFFFFFF);
$l31 = 2;
$l14 = (F1323::run($l12, $l9));
goto B1337;
B1343:
if (((($l16 & 1) === 0))) { goto B1330; }
$l11 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (namespace\__loadI64($l6 + 696));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1398; }
$l30 = 1;
$l8 = (namespace\__loadI32($l6 + 688));
$l12 = ($l8 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l12)) !== 3635))) { goto B1406; }
$l9 = ($l12 + 4294967268) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== 1))) { goto B1419; }
$l7 = 0;
goto B1416;
B1419:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l2 = (namespace\__loadI32($l9));
$l9 = ($l9 + 4294967268) & 0xFFFFFFFF;
if ((((($l2 + 4294963641) & 0xFFFFFFFF) < 6))) { continue 1; }
break;
}
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1406; }
B1416:
$l13 = (F79::run($l1, 3661));
$l14 = (F79::run($l1, 3634));
if (((($l13 & 65535) === 0))) { goto B1406; }
if (((($l14 & 65535) === 0))) { goto B1406; }
$l30 = 0;
namespace\f78(($l6 + 136) & 0xFFFFFFFF, 0, 0, 0, 28, (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1)), 0, 199243979);
namespace\__storeI64($l6 + 440, 0);
namespace\__storeI32($l6 + 436, 0);
namespace\__storeI64($l6 + 448, (namespace\__loadI64($l6 + 152)));
namespace\__storeI6432($l6 + 432, (namespace\__loadI64($l6 + 136)));
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l30))) { goto B1453; }
if ((($l10 === $l30))) { goto B1340; }
namespace\__storeI32($l6 + 384, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 376, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 368, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 360, (namespace\__loadI64($l9)));
$l2 = (namespace\f74(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 384)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 376)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 368)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 360)));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B1453:
$l9 = (namespace\f74(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l9 + 4, 0);
namespace\__storeI32($l9, 3635);
namespace\__storeI64($l9 + 12, 0);
namespace\__storeI32($l9 + 23, 0);
namespace\__storeI328($l9 + 22, 1);
namespace\__storeI3216($l9 + 20, $l13);
namespace\__storeI328($l9 + 27, 0);
$l9 = ($l8 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1493; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1339; }
namespace\__storeI32($l6 + 352, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 344, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 336, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 328, (namespace\__loadI64($l9)));
$l2 = (namespace\f74(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 352)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 344)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 336)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 328)));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B1493:
$l9 = (namespace\f74(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l9 + 4, 0);
namespace\__storeI32($l9, 57344);
namespace\__storeI64($l9 + 12, 0);
namespace\__storeI32($l9 + 22, 0);
namespace\__storeI3216($l9 + 20, $l14);
namespace\__storeI3216($l9 + 26, 0);
$l9 = ($l12 + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1532; }
namespace\__storeI32($l6 + 320, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 312, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 304, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 296, (namespace\__loadI64($l9)));
$l2 = (namespace\f74(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 320)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 312)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 304)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 296)));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B1532:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { goto B1560; }
namespace\f85($l8);
B1560:
namespace\__storeI64($l6 + 704, (namespace\__loadI64($l6 + 448)));
namespace\__storeI64($l6 + 696, (namespace\__loadI64($l6 + 440)));
namespace\__storeI64($l6 + 688, (namespace\__loadI64($l6 + 432)));
$l30 = 2;
B1406:
$l11 = (\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30));
continue 1;
}
B1398:
if ((($l22 === 0))) { goto B1330; }
namespace\__storeI64($l6 + 424, 7811888696627785072);
F81::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1952997737, ($l6 + 424) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
$t386 = namespace\__loadI32($l6 + 688);
$t387 = namespace\__loadI64($l6 + 696);
F83::run($l1, $l15, $l18, $l20, $l21, $t386, $t387);
goto B1330;
B1342:
namespace\f48(99621989, 1510);
namespace\__trap();
B1341:
namespace\f48(99621989, 1557);
namespace\__trap();
B1340:
namespace\f48(99621989, 1715);
namespace\__trap();
B1339:
namespace\f48(99621989, 1735);
namespace\__trap();
B1338:
$l14 = $l12;
B1337:
$l9 = (namespace\f74(($l6 + 688) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l9 + 4, 0);
namespace\__storeI32($l9, $l14);
namespace\__storeI64($l9 + 12, 0);
namespace\__storeI32($l9 + 24, 0);
namespace\__storeI328($l9 + 23, (int)(($l12 === 32)));
namespace\__storeI328($l9 + 22, $l8 & 1);
namespace\__storeI3216($l9 + 20, $l13);
$l7 = (\is_int($v64 = $l31 + $l7) ? $v64 : namespace\__add64($l31, $l7));
continue 1;
}
B1331:
$l8 = ($l2 + 4) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = 1 - $l10) ? $v64 : namespace\__sub64(1, $l10));
$l36 = (\is_int($v64 = 1 - $l30) ? $v64 : namespace\__sub64(1, $l30));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1330; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1625; }
$l12 = ((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32((($l2 + $l12) & 0xFFFFFFFF)));
if ((((($l9 + 4294964971) & 0xFFFFFFFF) < 37))) { goto B1629; }
if (((($l9 & 4294967288) !== 2392))) { goto B1628; }
B1629:
$l11 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1622; }
$l45 = $l29;
if (((($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1623; }
namespace\f48(99621989, 1289);
namespace\__trap();
B1628:
if (((($l9 & 4294967168) !== 2304))) { goto B1647; }
$l11 = (\is_int($v64 = $l33 + $l29) ? $v64 : namespace\__add64($l33, $l29));
$l31 = (\is_int($v64 = $l36 + $l29) ? $v64 : namespace\__add64($l36, $l29));
$l9 = ($l8 + $l12) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((((\is_int($v64 = $l11 + $l7) ? $v64 : namespace\__add64($l11, $l7))) === 0))) === 0))) { goto B1657; }
$l7 = $l10;
goto B1654;
B1657:
if (((((\is_int($v64 = $l31 + $l7) ? $v64 : namespace\__add64($l31, $l7))) === 0))) { goto B1624; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l12 = (namespace\__loadI32($l9));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
if (((F2458::run($l12)) & 1)) { continue 1; }
break;
}
$l7 = (\is_int($v64 = $l29 + $l7) ? $v64 : namespace\__add64($l29, $l7));
B1654:
F77::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l7, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l7;
continue 1;
B1647:
if (((F82::run($l9)) & 1)) { goto B1680; }
$l13 = (F79::run($l1, $l9));
$l14 = (F80::run($l9));
$l12 = (namespace\f74(($l6 + 688) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l12 + 4, 0);
namespace\__storeI32($l12, $l9);
namespace\__storeI64($l12 + 12, 0);
namespace\__storeI32($l12 + 24, 0);
namespace\__storeI328($l12 + 23, (int)(($l9 === 32)));
namespace\__storeI328($l12 + 22, $l14 & 1);
namespace\__storeI3216($l12 + 20, $l13);
B1680:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
continue 1;
B1625:
namespace\f48(99621989, 1270);
namespace\__trap();
B1624:
namespace\f48(99621989, 1439);
namespace\__trap();
B1623:
$l9 = 0;
goto B1621;
B1622:
$l9 = 1;
B1621:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t407 = $l9;
if ($t407 === 0) { goto B1723; } elseif ($t407 === 1) { goto B1722; } else { goto B1722; }
B1723:
$l11 = (((namespace\__loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 2364)) ? ((\is_int($v64 = $l45 + 2) ? $v64 : namespace\__add64($l45, 2))) : $l11;
goto B1721;
B1722:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1713; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1719; }
if ((((namespace\__loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== 2381))) { goto B1713; }
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l45 = $l7;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1740; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1718; }
$l9 = (namespace\__loadI32((($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l9 !== 8204))) { goto B1745; }
$l45 = (\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2));
goto B1740;
B1745:
$l45 = (($l9 === 8205)) ? ((\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2))) : $l7;
B1740:
if ((!(($l45 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1712; }
if ((!(($l45 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1717; }
$l9 = (namespace\__loadI32((($l2 + (((($l45 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((($l9 + 4294964971) & 0xFFFFFFFF) < 37))) { goto B1759; }
if (((($l9 & 4294967288) !== 2392))) { goto B1712; }
B1759:
$l11 = (\is_int($v64 = $l45 + 1) ? $v64 : namespace\__add64($l45, 1));
if (((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1720; }
B1721:
$l9 = 1;
continue 1;
B1720:
if (((($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1716; }
namespace\f48(99621989, 1362);
namespace\__trap();
B1719:
namespace\f48(99621989, 1307);
namespace\__trap();
B1718:
namespace\f48(99621989, 1324);
namespace\__trap();
B1717:
namespace\f48(99621989, 1346);
namespace\__trap();
B1716:
$l9 = 0;
continue 1;
}
B1713:
$l7 = $l11;
B1712:
$l31 = ((($l30 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l30;
$l11 = ((($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l10;
$l9 = ($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l7))) { goto B1801; }
if ((($l31 === $l7))) { goto B1800; }
if (((F2458::run((namespace\__loadI32($l9)))) & 1)) { goto B1799; }
$l11 = $l7;
B1801:
F77::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l11, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l11;
continue 2;
B1800:
namespace\f48(99621989, 1391);
namespace\__trap();
B1799:
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
break;
}
B1330:
$l7 = (namespace\__loadI64($l6 + 696));
if (((($l4 & 1) === 0))) { goto B1828; }
$t431 = namespace\__loadI32($l1 + 352);
$l11 = (namespace\__loadI64($l1 + 360));
$t433 = namespace\__loadI3216U($l1 + 768);
$t434 = namespace\__loadI32($l6 + 688);
F2457::run($l1, $l15, $l18, $l20, $l21, (($l11 === 0)) ? 1298688 : $t431, $l11, $t433, $t434, $l7);
B1828:
$l9 = (namespace\__loadI32($l6 + 688));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B1840; }
namespace\__storeI32($l6 + 288, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 280, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 272, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 264, (namespace\__loadI64($l9)));
$l2 = (namespace\f74(($l6 + 736) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 288)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 280)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 272)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 264)));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B1840:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { continue 1; }
$l8 = (namespace\__loadI32($l6 + 688));
B219:
namespace\f85($l8);
continue 1;
}
B140:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 752)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 744)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 736)));
$__bloodpdfEngineG0 = ($l6 + 800) & 0xFFFFFFFF;
}
}
