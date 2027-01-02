<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1614 {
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
namespace\f73(($l6 + 240) & 0xFFFFFFFF, 0, 0, 0, 4, $l11, 0, 199243979);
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
F113::run(($l6 + 760) & 0xFFFFFFFF, $l2, $l7);
$l7 = (namespace\__loadI64($l6 + 768));
$l9 = (namespace\__loadI32($l6 + 760));
if ((($l9 === 173))) { continue 1; }
break;
}
namespace\__storeI32((namespace\f69(($l6 + 776) & 0xFFFFFFFF, 4, 199243979)), $l9);
$l12 = (F1949::run($l9));
if ((((($l9 + 4294965654) & 0xFFFFFFFF) > 4294967285))) { goto B84; }
if (((($l12 & 1) === 0))) { goto B84; }
$l13 = ((int)(((($l9 + 4294965510) & 0xFFFFFFFF) < 4294967286))) | $l13;
B84:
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
$l9 = (F1058::run($l9)) & 255;
if ((($l9 > 11))) { goto B115; }
$l8 = $l14;
if ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 2572)) { continue 1; }
B115:
$l12 = 0;
$l8 = $l14;
continue 1;
B66:
break;
}
$l9 = 0;
$l11 = 0;
$l7 = (namespace\__loadI64($l6 + 784));
if ((($l7 === 0))) { goto B132; }
namespace\f73(($l6 + 216) & 0xFFFFFFFF, 0, 0, 0, 28, $l7, 0, 199243979);
$l9 = (namespace\__loadI32($l6 + 216));
$l11 = (namespace\__loadI64($l6 + 232));
B132:
namespace\__storeI64($l6 + 752, $l11);
namespace\__storeI32($l6 + 740, 0);
namespace\__storeI32($l6 + 736, $l9);
namespace\__storeI64($l6 + 744, 0);
if ((($l7 !== 0))) { goto B148; }
if ((((namespace\__loadI64($l6 + 792)) === 0))) { goto B147; }
namespace\f80((namespace\__loadI6432U($l6 + 776)));
goto B147;
B148:
if (((($l13 & 1) === 0))) { goto B159; }
if (((($l15 & 1) === 0))) { goto B162; }
namespace\f70(($l6 + 184) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$l11 = (namespace\__loadI64($l6 + 192));
$l9 = (namespace\__loadI32($l6 + 184));
namespace\__storeI328($l9 + 16, 1);
namespace\__storeI64($l9 + 8, $l7);
namespace\__storeI64($l9, 0);
namespace\__storeI64($l6 + 720, 1);
namespace\__storeI32($l6 + 716, 0);
namespace\__storeI64($l6 + 728, $l11);
namespace\__storeI32($l6 + 712, $l9);
goto B158;
B162:
$t34 = namespace\__loadI32($l6 + 776);
F1827::run(($l6 + 712) & 0xFFFFFFFF, $t34, $l7, 1);
goto B158;
B159:
if (($l14 & 1)) { goto B183; }
namespace\f70(($l6 + 200) & 0xFFFFFFFF, 0, 0, 0, 24, 199243979);
$l11 = (namespace\__loadI64($l6 + 208));
$l9 = (namespace\__loadI32($l6 + 200));
namespace\__storeI328($l9 + 16, 0);
namespace\__storeI64($l9 + 8, $l7);
namespace\__storeI64($l9, 0);
namespace\__storeI64($l6 + 720, 1);
namespace\__storeI32($l6 + 716, 0);
namespace\__storeI64($l6 + 728, $l11);
namespace\__storeI32($l6 + 712, $l9);
goto B158;
B183:
$t38 = namespace\__loadI32($l6 + 776);
F1827::run(($l6 + 712) & 0xFFFFFFFF, $t38, $l7, 0);
B158:
$t39 = namespace\__loadI32($l1 + 40);
$l18 = (namespace\__loadI64($l1 + 48));
$l15 = (($l18 === 0)) ? 1299584 : $t39;
$t41 = namespace\__loadI6432U($l1 + 740);
$l19 = (namespace\__loadI32($l1 + 736));
$l20 = $l19;
$l21 = (\is_int($v64 = $t41 + $l20) ? $v64 : namespace\__add64($t41, $l20));
$t43 = namespace\__loadI6432U($l1 + 732);
$l22 = (namespace\__loadI32($l1 + 728));
$l23 = $l22;
$l24 = (\is_int($v64 = $t43 + $l23) ? $v64 : namespace\__add64($t43, $l23));
$l25 = (namespace\__loadI3216U((($l1 + 754) & 0xFFFFFFFF)));
$l26 = (namespace\__loadI3216U((($l1 + 762) & 0xFFFFFFFF)));
$l27 = (namespace\__loadI64($l6 + 720));
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === $l27))) { goto B232; }
$l9 = ((namespace\__loadI32($l6 + 712)) + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9 + 8));
$l29 = (namespace\__loadI64($l9));
$l11 = (\is_int($v64 = $l10 - $l29) ? $v64 : namespace\__sub64($l10, $l29));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B231; }
namespace\f45(99621989, 224);
namespace\__trap();
B232:
if ((((namespace\__loadI64($l6 + 728)) === 0))) { goto B247; }
namespace\f80((namespace\__loadI6432U($l6 + 712)));
B247:
if ((((namespace\__loadI64($l6 + 792)) === 0))) { goto B254; }
namespace\f80((namespace\__loadI6432U($l6 + 776)));
B254:
if (((($l5 & 1) === 0))) { goto B147; }
$l9 = (namespace\__loadI32($l6 + 736));
$l7 = (namespace\__loadI64($l6 + 744));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B147; }
$l2 = (namespace\__loadI32($l9));
if ((($l2 > 127))) { goto B271; }
$t65 = namespace\__loadI64($l1 + 384);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B230; }
$l12 = ($l9 + 20) & 0xFFFFFFFF;
$l8 = (namespace\__loadI3216U($l12));
$t69 = namespace\__loadI3216U((((namespace\__loadI32($l1 + 376)) + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (((($l8 & 65535) !== $t69))) { goto B271; }
namespace\__storeI3216($l12, (F1055::run($l1, $l2, $l8, 1)));
B271:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B231:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l9 = (namespace\__loadI328U($l9 + 16));
if ((($l11 === 0))) { continue 1; }
namespace\f73(($l6 + 160) & 0xFFFFFFFF, 0, 0, 0, 28, $l11, 0, 199243979);
namespace\__storeI64($l6 + 696, 0);
namespace\__storeI32($l6 + 692, 0);
namespace\__storeI64($l6 + 704, (namespace\__loadI64($l6 + 176)));
namespace\__storeI6432($l6 + 688, (namespace\__loadI64($l6 + 160)));
$l2 = (namespace\__loadI32($l6 + 776));
$l30 = (namespace\__loadI64($l6 + 784));
if (($l9 & 1)) { goto B310; }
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
if ((($l11 === $l7))) { goto B227; }
if ((($l31 === $l7))) { goto B229; }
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
B310:
if (((($l10 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B228; }
if (((($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B228; }
$l32 = (F265::run($l11, 1, 313406395));
$l33 = ($l32 & 0xFFFFFFFF);
$l9 = 0;
$l12 = ($l11 & 0xFFFFFFFF);
$l8 = (int)(($l12 === 0));
if (($l8)) { goto B351; }
namespace\__fill($__bloodpdfEngineM, $l33, 0, $l12);
B351:
$l31 = (F265::run($l11, 1, 313406395));
$l17 = ($l31 & 0xFFFFFFFF);
if (($l8)) { goto B361; }
namespace\__fill($__bloodpdfEngineM, $l17, 0, $l12);
B361:
$l34 = (((($l30 === 0)) ? 1299584 : $l2) + (((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l30 = (namespace\f266($l11, 1, 313406395));
$l35 = ($l30 & 0xFFFFFFFF);
$l36 = (namespace\f266($l11, 1, 313406395));
$l37 = ($l36 & 0xFFFFFFFF);
$l38 = (namespace\f266($l11, 1, 313406395));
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
if ((($l11 === $l7))) { goto B390; }
$l43 = (namespace\__loadI32($l14));
$l16 = (F1776::run($l43)) & 255;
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
$t95 = ($l16 + 4294967294) & 0xFFFFFFFF;
if ($t95 === 0) { goto B411; } elseif ($t95 === 1) { goto B411; } elseif ($t95 === 2) { continue 1; } else { goto B392; }
B411:
break;
}
$l9 = 1;
goto B391;
B392:
$l9 = 0;
B391:
$l12 = ($l43 + 4294965483) & 0xFFFFFFFF;
$l8 = ((int)(($l12 < 27))) & (69206019 >> (($l12 & 134217727) & 31));
$l12 = (int)(($l16 === 1));
continue 1;
B390:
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
if ((($l7 === -1))) { goto B447; }
$l8 = (namespace\__loadI328U((($l17 + $l9) & 0xFFFFFFFF)));
if ((((namespace\__loadI32($l12)) !== 1808))) { goto B446; }
$l13 = $l14;
if (((namespace\__loadI328U((($l35 + $l9) & 0xFFFFFFFF))))) { goto B456; }
$l13 = 0;
$t102 = namespace\__loadI328U((($l37 + $l9) & 0xFFFFFFFF));
if ((($l16 | ($t102 ^ 4294967295)) & 1)) { goto B456; }
$l13 = ((namespace\__loadI328U((($l39 + $l9) & 0xFFFFFFFF))) + 5) & 0xFFFFFFFF;
B456:
namespace\__storeI328((($l33 + $l9) & 0xFFFFFFFF), $l13);
$t105 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t105 === 0) { goto B439; } elseif ($t105 === 1) { goto B439; } elseif ($t105 === 2) { goto B441; } elseif ($t105 === 3) { goto B445; } else { goto B441; }
B447:
namespace\f80($l38 & 4294967295);
namespace\f80($l36 & 4294967295);
namespace\f80($l30 & 4294967295);
namespace\f80($l31 & 4294967295);
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l17 = (int)((($l26 & 65535) > ($l25 & 65535)));
if (($l17)) { goto B479; }
namespace\f73(($l6 + 96) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 199243979);
$l9 = (namespace\__loadI32($l6 + 96));
$l10 = (namespace\__loadI64($l6 + 112));
B479:
namespace\__store24($l6 + 664, $l10, 0, $l9);
$l13 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = ($l2 + ((((((\is_int($v64 = $l29 + $l7) ? $v64 : namespace\__add64($l29, $l7))) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l7;
if ((($l11 === $l10))) { goto B504; }
$l7 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l9 = (namespace\__loadI32($l12));
if ((((($l9 + 4294965504) & 0xFFFFFFFF) < 80))) { goto B502; }
if (((($l9 & 4294967280) === 2144))) { goto B502; }
if (((($l9 & 4294967040) === 1536))) { goto B503; }
if ((((($l9 + 4294965424) & 0xFFFFFFFF) < 48))) { goto B503; }
$l8 = ((int)(((($l9 + 4294965088) & 0xFFFFFFFF) < 96))) | $l8;
if ((($l9 !== 8204))) { goto B501; }
$l16 = 0;
$l12 = 1;
$l9 = 8204;
$l14 = 0;
$l42 = 1;
goto B498;
B504:
namespace\f80($l32 & 4294967295);
$l7 = (namespace\__loadI64($l6 + 696));
$l7 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : 1), -1);
$l9 = (namespace\__loadI32($l6 + 688));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B535; }
$l2 = ($l9 + 28) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l2)) !== 1617))) { goto B540; }
if ((((((namespace\__loadI32($l9)) + 4294965685) & 0xFFFFFFFF) > 5))) { goto B540; }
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
B540:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = $l2;
continue 1;
}
B535:
if (((($l13 & ((int)(($l22 !== 0)))) !== 1))) { goto B582; }
namespace\__storeI32($l6 + 628, 1667460464);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 628) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 624, 1769172844);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 624) & 0xFFFFFFFF, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 620, 1718185569);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 620) & 0xFFFFFFFF, 1, 4, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 616, 1718185522);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 616) & 0xFFFFFFFF, 1, 6, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 612, 1718185523);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 612) & 0xFFFFFFFF, 1, 7, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 608, 1835361385);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 608) & 0xFFFFFFFF, 1, 3, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 604, 1835361330);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 604) & 0xFFFFFFFF, 1, 5, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI32($l6 + 600, 1768843636);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 600) & 0xFFFFFFFF, 1, 2, ($l6 + 688) & 0xFFFFFFFF);
namespace\__storeI64($l6 + 592, 7161124129887512935);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 592) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
if (((($l3 & 1) === 0))) { goto B582; }
namespace\__storeI32($l6 + 588, 1818847073);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1937338979, ($l6 + 588) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
B582:
if (((((($l13 ^ 4294967295) | $l8) & 1) === 0))) { goto B610; }
if ((($l17 === 0))) { goto B609; }
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B615; }
namespace\f80((namespace\__loadI6432U($l6 + 664)));
B615:
F2568::run($l1, $l15, $l18, $l24, $l20, $l21, 0, 0, ($l6 + 688) & 0xFFFFFFFF);
F2568::run($l1, $l15, $l18, $l24, $l20, $l21, 1, 1, ($l6 + 688) & 0xFFFFFFFF);
F2568::run($l1, $l15, $l18, $l24, $l20, $l21, 2, 4, ($l6 + 688) & 0xFFFFFFFF);
F2568::run($l1, $l15, $l18, $l24, $l20, $l21, 3, 3, ($l6 + 688) & 0xFFFFFFFF);
F2568::run($l1, $l15, $l18, $l24, $l20, $l21, 4, 2, ($l6 + 688) & 0xFFFFFFFF);
F2568::run($l1, $l15, $l18, $l24, $l20, $l21, 5, 0, ($l6 + 688) & 0xFFFFFFFF);
if (((($l3 & 1) === 0))) { goto B608; }
F2568::run($l1, $l15, $l18, $l24, $l20, $l21, 6, 0, ($l6 + 688) & 0xFFFFFFFF);
goto B608;
B610:
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B608; }
namespace\f80((namespace\__loadI6432U($l6 + 664)));
goto B608;
B609:
if ((($l22 === 0))) { goto B640; }
namespace\__storeI32($l6 + 584, 1667460464);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1751474802, ($l6 + 584) & 0xFFFFFFFF, 1, 0, ($l6 + 688) & 0xFFFFFFFF);
B640:
$l7 = 0;
$l9 = (namespace\__loadI32($l6 + 688));
$l2 = (namespace\__loadI32($l6 + 664));
$l11 = (namespace\__loadI64($l6 + 672));
$l10 = (namespace\__loadI64($l6 + 696));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 !== $l7))) { goto B659; }
$l30 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B668; }
$l14 = (namespace\__loadI32($l6 + 688));
$l16 = ($l30 & 0xFFFFFFFF);
$l13 = ($l14 + ((($l16 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l13 + 22)))) { goto B666; }
if ((((namespace\__loadI32($l13)) !== 1604))) { goto B666; }
$l29 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l9 = ($l14 + $l8) & 0xFFFFFFFF;
$l7 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l7;
if ((($l29 === $l11))) { goto B666; }
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l2 = ($l9 + 50) & 0xFFFFFFFF;
$l12 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l12;
if (((namespace\__loadI328U($l2)))) { continue 1; }
break;
}
$l9 = 0;
$l31 = (namespace\__loadI64($l6 + 672));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B699; }
$l9 = (int)((((namespace\__loadI328U((((namespace\__loadI32($l6 + 664)) + $l16) & 0xFFFFFFFF))) & 6) === 2));
B699:
$l7 = (F1935::run((namespace\__loadI32($l12)), $l9));
if (((($l7 & 255) !== 1))) { goto B666; }
$l9 = (((($l7 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l2 = (F74::run($l1, $l9));
if (((($l2 & 65535) === 0))) { goto B666; }
namespace\__storeI32($l13, $l9);
namespace\__storeI3216($l13 + 20, $l2);
$l7 = 0;
$l9 = 0;
$l2 = 0;
$l36 = 0;
if ((($l29 === 0))) { goto B724; }
namespace\f73(($l6 + 72) & 0xFFFFFFFF, 0, 0, 0, 28, $l29, 0, 199243979);
$l2 = (namespace\__loadI32($l6 + 72));
$l36 = (namespace\__loadI64($l6 + 88));
B724:
namespace\__store24($l6 + 560, $l36, 0, $l2);
if ((($l31 === 0))) { goto B737; }
namespace\f73(($l6 + 48) & 0xFFFFFFFF, 0, 0, 0, 1, $l31, 0, 199243979);
$l9 = (namespace\__loadI32($l6 + 48));
$l7 = (namespace\__loadI64($l6 + 64));
B737:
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
if ((($l10 === $l7))) { goto B667; }
if ((($l11 === $l7))) { goto B760; }
namespace\__storeI32($l6 + 416, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 408, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 400, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 392, (namespace\__loadI64($l9)));
$l12 = (namespace\f69(($l6 + 560) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l12 + 24, (namespace\__loadI32($l6 + 416)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l6 + 408)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l6 + 400)));
namespace\__storeI64($l12, (namespace\__loadI64($l6 + 392)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B760; }
$l12 = (namespace\__loadI328U($l2));
namespace\__storeI328((namespace\f69(($l6 + 536) & 0xFFFFFFFF, 1, 199243979)), $l12);
B760:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B668:
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B608; }
namespace\f80((namespace\__loadI6432U($l6 + 664)));
goto B608;
B667:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { goto B801; }
namespace\f80($l14);
B801:
namespace\__storeI64($l6 + 704, (namespace\__loadI64($l6 + 576)));
namespace\__storeI64($l6 + 696, (namespace\__loadI64($l6 + 568)));
namespace\__storeI64($l6 + 688, (namespace\__loadI64($l6 + 560)));
if ((((namespace\__loadI64($l6 + 680)) === 0))) { goto B813; }
namespace\f80($l13);
B813:
namespace\__storeI64($l6 + 680, (namespace\__loadI64($l6 + 552)));
namespace\__storeI64($l6 + 672, (namespace\__loadI64($l6 + 544)));
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l6 + 536)));
$l10 = (namespace\__loadI64($l6 + 696));
B666:
$l8 = ($l8 + 28) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B659:
$l13 = (int)((($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)));
if ((($l13 === 0))) { goto B833; }
if ((((namespace\__loadI328U((($l9 + 27) & 0xFFFFFFFF))) === 0))) { goto B837; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B656; }
$l8 = 65152;
$l12 = (namespace\__loadI32($l9));
if ((($l12 === 1569))) { goto B844; }
$l16 = 1;
$l8 = (namespace\__loadI328U($l2));
$l14 = $l8;
$t208 = $l8;
if ($t208 === 0) { goto B853; } elseif ($t208 === 1) { goto B856; } elseif ($t208 === 2) { goto B855; } elseif ($t208 === 3) { goto B854; } elseif ($t208 === 4) { goto B855; } elseif ($t208 === 5) { goto B854; } elseif ($t208 === 6) { goto B854; } else { goto B855; }
B856:
$l14 = 0;
$l8 = 2;
goto B853;
B855:
$l16 = 3;
B854:
$l14 = (int)((($l8 & 6) === 2));
$l8 = $l16;
B853:
if ((((($l12 + 4294965726) & 0xFFFFFFFF) > 40))) { goto B869; }
$l12 = (namespace\__loadI328U((($l12 + 1238758) & 0xFFFFFFFF)));
if ((($l12 === 255))) { goto B837; }
$l8 = (($l12 | 65152) + (((namespace\__s32((namespace\__s8_32($l12 & 255))) < namespace\__s32(4294967295))) ? $l8 : $l14)) & 0xFFFFFFFF;
goto B844;
B869:
if ((($l12 === 1746))) { goto B879; }
if ((($l12 === 1670))) { goto B887; }
if ((($l12 === 1688))) { goto B886; }
if ((($l12 === 1705))) { goto B885; }
if ((($l12 === 1711))) { goto B884; }
if ((($l12 === 1729))) { goto B883; }
if ((($l12 === 1740))) { goto B882; }
if ((($l12 !== 1662))) { goto B837; }
$l8 = ($l8 + 64342) & 0xFFFFFFFF;
goto B844;
B887:
$l8 = ($l8 + 64378) & 0xFFFFFFFF;
goto B844;
B886:
$l8 = $l14 | 64394;
goto B844;
B885:
$l8 = ($l8 + 64398) & 0xFFFFFFFF;
goto B844;
B884:
$l8 = ($l8 + 64402) & 0xFFFFFFFF;
goto B844;
B883:
$l8 = ($l8 + 64422) & 0xFFFFFFFF;
goto B844;
B882:
$l8 = $l8 | 64508;
goto B844;
B879:
$l8 = $l14 | 64430;
B844:
$l12 = (F74::run($l1, $l8));
if (((($l12 & 65535) === 0))) { goto B837; }
if ((($l13 === 0))) { goto B655; }
namespace\__storeI3216((($l9 + 20) & 0xFFFFFFFF), $l12);
B837:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
B833:
break;
}
namespace\f48(99621989, 803);
namespace\__trap();
B656:
namespace\f48(99621989, 809);
namespace\__trap();
B655:
namespace\f48(99621989, 832);
namespace\__trap();
B608:
$l30 = (namespace\__loadI64($l6 + 696));
$l8 = (namespace\__loadI32($l6 + 688));
if (((($l42 & 1) === 0))) { goto B953; }
$l12 = ($l8 + 4294967268) & 0xFFFFFFFF;
$l11 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l12 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l7))) { goto B962; }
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
B962:
break;
}
if ((!(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B953; }
namespace\__storeI64($l6 + 696, $l11);
$l30 = $l11;
B953:
F78::run($l1, $l15, $l18, $l20, $l21, $l8, $l30);
if (((($l4 & 1) === 0))) { goto B997; }
$t235 = namespace\__loadI32($l1 + 352);
$l7 = (namespace\__loadI64($l1 + 360));
$t237 = namespace\__loadI3216U($l1 + 768);
F2569::run($l1, $l15, $l18, $l20, $l21, (($l7 === 0)) ? 1299584 : $t235, $l7, $t237, $l8, $l30);
$l7 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l30 : 1), -1);
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B997; }
if ((((namespace\__loadI328U((($l9 + 50) & 0xFFFFFFFF))) !== 1))) { goto B1011; }
if (((namespace\__loadI328U((($l9 + 52) & 0xFFFFFFFF))))) { goto B1011; }
if ((((namespace\__loadI32($l9)) !== 1617))) { goto B1011; }
$l44 = 210.0;
$l12 = (namespace\__loadI32((($l9 + 28) & 0xFFFFFFFF)));
$l2 = ($l12 + 4294965685) & 0xFFFFFFFF;
if ((($l2 <= 5))) { goto B1023; }
if ((($l12 === 1648))) { goto B1022; }
goto B1011;
B1023:
if ((((1 << ($l2 & 31)) & 0xFFFFFFFF) & 27)) { goto B1022; }
$l44 = -90.0;
B1022:
namespace\__storeF32((($l9 + 36) & 0xFFFFFFFF), $l44);
B1011:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B997:
$l9 = 0;
$l11 = 0;
$l7 = 0;
$l2 = 0;
$l10 = 0;
if ((($l30 === 0))) { goto B1049; }
namespace\f73(($l6 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l30, 0, 199243979);
$l2 = (namespace\__loadI32($l6 + 24));
$l10 = (namespace\__loadI64($l6 + 40));
$l7 = $l30;
B1049:
namespace\__store24($l6 + 512, $l10, 0, $l2);
if ((($l7 === 0))) { goto B1063; }
namespace\f73($l6, 0, 0, 0, 8, $l7, 0, 199243979);
$l9 = (namespace\__loadI32($l6));
$l11 = (namespace\__loadI64($l6 + 16));
B1063:
namespace\__storeI64($l6 + 504, $l11);
$l10 = 0;
namespace\__storeI64($l6 + 496, 0);
namespace\__storeI32($l6 + 492, 0);
namespace\__storeI32($l6 + 488, $l9);
$l11 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l12 = ($l8 + 50) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1079; }
$l9 = ($l12 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l7 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l7))) { goto B1089; }
$l7 = $l30;
goto B1086;
B1089:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l2 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
if (($l2)) { continue 1; }
break;
}
B1086:
namespace\__storeI64((namespace\f69(($l6 + 512) & 0xFFFFFFFF, 8, 199243979)), $l10);
namespace\__storeI64((namespace\f69(($l6 + 488) & 0xFFFFFFFF, 8, 199243979)), $l7);
$l10 = $l7;
continue 1;
}
B1079:
$l10 = (namespace\__loadI64($l6 + 520));
$l31 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l13 = (namespace\__loadI32($l6 + 488));
$l36 = (namespace\__loadI64($l6 + 496));
$l14 = (namespace\__loadI32($l6 + 512));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B1123; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1122; }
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
if ((($l11 === 0))) { goto B1121; }
namespace\__storeI32($l6 + 479, (namespace\__loadI32($l9 + 23)));
namespace\__storeI64($l6 + 472, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 464, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 456, (namespace\__loadI64($l9)));
$l12 = (namespace\__loadI328U((($l9 + 27) & 0xFFFFFFFF)));
$l2 = (namespace\f69(($l6 + 736) & 0xFFFFFFFF, 28, 199243979));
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
B1123:
if ((((namespace\__loadI64($l6 + 504)) === 0))) { goto B1176; }
namespace\f80($l13);
B1176:
if ((((namespace\__loadI64($l6 + 528)) === 0))) { goto B1182; }
namespace\f80($l14);
B1182:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { continue 5; }
goto B226;
B1122:
namespace\f48(99621989, 1199);
namespace\__trap();
B1121:
namespace\f48(99621989, 1203);
namespace\__trap();
B503:
$l8 = 1;
goto B501;
B502:
$l13 = 1;
B501:
$l12 = ($l12 + 4) & 0xFFFFFFFF;
if (((F77::run($l9)) & 1)) { continue 1; }
break;
}
$l14 = $l9;
$l12 = (F75::run($l9));
if (($l12 & 1)) { goto B1211; }
$l14 = (F1454::run($l9));
B1211:
$l10 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l14 = (F74::run($l1, $l14));
if ((($l19 === 0))) { goto B1222; }
if (((($l14 & 65535) === 0))) { goto B1222; }
$l16 = (int)((((F1931::run($l1, $l15, $l18, $l20, $l21, $l14)) & 65535) === 3));
goto B498;
B1222:
$l16 = $l12;
B498:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1233; }
$l40 = $l16 & 1;
$l41 = (namespace\__loadI328U((($l33 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l16 = 0;
if (($l12 & 1)) { goto B1240; }
$l16 = ((F1776::run($l9)) & 255) ? (($l41 + 1) & 0xFFFFFFFF) : 0;
B1240:
$l12 = (namespace\f69(($l6 + 688) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l12 + 4, 0);
namespace\__storeI32($l12, $l9);
namespace\__storeI64($l12 + 12, 0);
namespace\__storeI328($l12 + 27, $l16);
namespace\__storeI328($l12 + 26, 0);
namespace\__storeI3216($l12 + 24, 0);
namespace\__storeI328($l12 + 23, (int)(($l9 === 32)));
namespace\__storeI328($l12 + 22, $l40);
namespace\__storeI3216($l12 + 20, $l14);
if (($l17)) { continue 1; }
namespace\__storeI328((namespace\f69(($l6 + 664) & 0xFFFFFFFF, 1, 199243979)), $l41);
continue 1;
B1233:
break;
}
namespace\f48(99621989, 381);
namespace\__trap();
B446:
$t303 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ($t303 === 0) { goto B440; } elseif ($t303 === 1) { goto B442; } elseif ($t303 === 2) { goto B441; } elseif ($t303 === 3) { goto B445; } else { goto B441; }
B445:
$l12 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
continue 1;
}
B442:
$l12 = $l16 & 1;
$t304 = namespace\__loadI328U((($l35 + $l9) & 0xFFFFFFFF));
namespace\__storeI328((($l33 + $l9) & 0xFFFFFFFF), ($t304) ? (($l12) ? 2 : 3) : $l12);
goto B439;
B441:
$l16 = (int)(($l8 === 3));
$l10 = $l7;
continue 1;
B440:
$t305 = namespace\__loadI328U((($l35 + $l9) & 0xFFFFFFFF));
namespace\__storeI328((($l33 + $l9) & 0xFFFFFFFF), ($t305) ? 3 : 0);
B439:
$l16 = 1;
$l10 = $l7;
continue 1;
}
B230:
namespace\f48(99621989, 1861);
namespace\__trap();
B229:
namespace\f48(99621989, 1229);
namespace\__trap();
B228:
namespace\f48(99621989, 244);
namespace\__trap();
B227:
if (($l13 & 1)) { goto B1304; }
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1316; }
$l10 = (\is_int($v64 = $l7 + $l29) ? $v64 : namespace\__add64($l7, $l29));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1315; }
$l12 = (namespace\__loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((F77::run($l12)) & 1) === 0))) { goto B1322; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
B1322:
$l31 = 1;
$l8 = (F75::run($l12));
$l13 = (F74::run($l1, $l12));
if (((($l3 & 1) === 0))) { goto B1311; }
if ((($l16 | $l8) & 1)) { goto B1311; }
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1))), $l11))) { goto B1311; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1314; }
$l9 = (namespace\__loadI32((($l2 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((F75::run($l9)) & 1)) { goto B1311; }
$l14 = (F74::run($l1, $l9));
$t322 = namespace\__loadI32($l1 + 256);
$l10 = (namespace\__loadI64($l1 + 264));
F1319::run(($l6 + 120) & 0xFFFFFFFF, (($l10 === 0)) ? 1299584 : $t322, $l10, (($l13 << (16 & 31)) & 0xFFFFFFFF) | ($l14 & 65535));
$l31 = 1;
$l14 = $l12;
if (((((namespace\__loadI64($l6 + 120)) & 255) !== 1))) { goto B1310; }
$l13 = ((namespace\__loadI64($l6 + 128)) & 0xFFFFFFFF);
$l31 = 2;
$l14 = (F1320::run($l12, $l9));
goto B1310;
B1316:
if (((($l16 & 1) === 0))) { goto B1303; }
$l11 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (namespace\__loadI64($l6 + 696));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1371; }
$l30 = 1;
$l8 = (namespace\__loadI32($l6 + 688));
$l12 = ($l8 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l12)) !== 3635))) { goto B1379; }
$l9 = ($l12 + 4294967268) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== 1))) { goto B1392; }
$l7 = 0;
goto B1389;
B1392:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l2 = (namespace\__loadI32($l9));
$l9 = ($l9 + 4294967268) & 0xFFFFFFFF;
if ((((($l2 + 4294963641) & 0xFFFFFFFF) < 6))) { continue 1; }
break;
}
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1379; }
B1389:
$l13 = (F74::run($l1, 3661));
$l14 = (F74::run($l1, 3634));
if (((($l13 & 65535) === 0))) { goto B1379; }
if (((($l14 & 65535) === 0))) { goto B1379; }
$l30 = 0;
namespace\f73(($l6 + 136) & 0xFFFFFFFF, 0, 0, 0, 28, (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1)), 0, 199243979);
namespace\__storeI64($l6 + 440, 0);
namespace\__storeI32($l6 + 436, 0);
namespace\__storeI64($l6 + 448, (namespace\__loadI64($l6 + 152)));
namespace\__storeI6432($l6 + 432, (namespace\__loadI64($l6 + 136)));
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l30))) { goto B1426; }
if ((($l10 === $l30))) { goto B1313; }
namespace\__storeI32($l6 + 384, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 376, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 368, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 360, (namespace\__loadI64($l9)));
$l2 = (namespace\f69(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 384)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 376)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 368)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 360)));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B1426:
$l9 = (namespace\f69(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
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
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1466; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1312; }
namespace\__storeI32($l6 + 352, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 344, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 336, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 328, (namespace\__loadI64($l9)));
$l2 = (namespace\f69(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 352)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 344)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 336)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 328)));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B1466:
$l9 = (namespace\f69(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l9 + 4, 0);
namespace\__storeI32($l9, 57344);
namespace\__storeI64($l9 + 12, 0);
namespace\__storeI32($l9 + 22, 0);
namespace\__storeI3216($l9 + 20, $l14);
namespace\__storeI3216($l9 + 26, 0);
$l9 = ($l12 + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1505; }
namespace\__storeI32($l6 + 320, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 312, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 304, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 296, (namespace\__loadI64($l9)));
$l2 = (namespace\f69(($l6 + 432) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 320)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 312)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 304)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 296)));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B1505:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { goto B1533; }
namespace\f80($l8);
B1533:
namespace\__storeI64($l6 + 704, (namespace\__loadI64($l6 + 448)));
namespace\__storeI64($l6 + 696, (namespace\__loadI64($l6 + 440)));
namespace\__storeI64($l6 + 688, (namespace\__loadI64($l6 + 432)));
$l30 = 2;
B1379:
$l11 = (\is_int($v64 = $l11 + $l30) ? $v64 : namespace\__add64($l11, $l30));
continue 1;
}
B1371:
if ((($l22 === 0))) { goto B1303; }
namespace\__storeI64($l6 + 424, 7811888696627785072);
F76::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, 1952997737, ($l6 + 424) & 0xFFFFFFFF, 2, 0, ($l6 + 688) & 0xFFFFFFFF);
$t384 = namespace\__loadI32($l6 + 688);
$t385 = namespace\__loadI64($l6 + 696);
F78::run($l1, $l15, $l18, $l20, $l21, $t384, $t385);
goto B1303;
B1315:
namespace\f48(99621989, 1510);
namespace\__trap();
B1314:
namespace\f48(99621989, 1557);
namespace\__trap();
B1313:
namespace\f48(99621989, 1715);
namespace\__trap();
B1312:
namespace\f48(99621989, 1735);
namespace\__trap();
B1311:
$l14 = $l12;
B1310:
$l9 = (namespace\f69(($l6 + 688) & 0xFFFFFFFF, 28, 199243979));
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
B1304:
$l8 = ($l2 + 4) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = 1 - $l10) ? $v64 : namespace\__sub64(1, $l10));
$l38 = (\is_int($v64 = 1 - $l30) ? $v64 : namespace\__sub64(1, $l30));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l29 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1303; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1598; }
$l12 = ((($l29 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32((($l2 + $l12) & 0xFFFFFFFF)));
if ((((($l9 + 4294964971) & 0xFFFFFFFF) < 37))) { goto B1602; }
if (((($l9 & 4294967288) !== 2392))) { goto B1601; }
B1602:
$l11 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1595; }
$l45 = $l29;
if (((($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1596; }
namespace\f48(99621989, 1289);
namespace\__trap();
B1601:
if (((($l9 & 4294967168) !== 2304))) { goto B1620; }
$l11 = (\is_int($v64 = $l36 + $l29) ? $v64 : namespace\__add64($l36, $l29));
$l31 = (\is_int($v64 = $l38 + $l29) ? $v64 : namespace\__add64($l38, $l29));
$l9 = ($l8 + $l12) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((((\is_int($v64 = $l11 + $l7) ? $v64 : namespace\__add64($l11, $l7))) === 0))) === 0))) { goto B1630; }
$l7 = $l10;
goto B1627;
B1630:
if (((((\is_int($v64 = $l31 + $l7) ? $v64 : namespace\__add64($l31, $l7))) === 0))) { goto B1597; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l12 = (namespace\__loadI32($l9));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
if (((F2570::run($l12)) & 1)) { continue 1; }
break;
}
$l7 = (\is_int($v64 = $l29 + $l7) ? $v64 : namespace\__add64($l29, $l7));
B1627:
F72::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l7, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l7;
continue 1;
B1620:
if (((F77::run($l9)) & 1)) { goto B1653; }
$l13 = (F74::run($l1, $l9));
$l14 = (F75::run($l9));
$l12 = (namespace\f69(($l6 + 688) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI64($l12 + 4, 0);
namespace\__storeI32($l12, $l9);
namespace\__storeI64($l12 + 12, 0);
namespace\__storeI32($l12 + 24, 0);
namespace\__storeI328($l12 + 23, (int)(($l9 === 32)));
namespace\__storeI328($l12 + 22, $l14 & 1);
namespace\__storeI3216($l12 + 20, $l13);
B1653:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
continue 1;
B1598:
namespace\f48(99621989, 1270);
namespace\__trap();
B1597:
namespace\f48(99621989, 1439);
namespace\__trap();
B1596:
$l9 = 0;
goto B1594;
B1595:
$l9 = 1;
B1594:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t405 = $l9;
if ($t405 === 0) { goto B1696; } elseif ($t405 === 1) { goto B1695; } else { goto B1695; }
B1696:
$l11 = (((namespace\__loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 2364)) ? ((\is_int($v64 = $l45 + 2) ? $v64 : namespace\__add64($l45, 2))) : $l11;
goto B1694;
B1695:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1686; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1692; }
if ((((namespace\__loadI32((($l2 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) !== 2381))) { goto B1686; }
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l45 = $l7;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1713; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1691; }
$l9 = (namespace\__loadI32((($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l9 !== 8204))) { goto B1718; }
$l45 = (\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2));
goto B1713;
B1718:
$l45 = (($l9 === 8205)) ? ((\is_int($v64 = $l11 + 2) ? $v64 : namespace\__add64($l11, 2))) : $l7;
B1713:
if ((!(($l45 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1685; }
if ((!(($l45 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1690; }
$l9 = (namespace\__loadI32((($l2 + (((($l45 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((($l9 + 4294964971) & 0xFFFFFFFF) < 37))) { goto B1732; }
if (((($l9 & 4294967288) !== 2392))) { goto B1685; }
B1732:
$l11 = (\is_int($v64 = $l45 + 1) ? $v64 : namespace\__add64($l45, 1));
if (((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B1693; }
B1694:
$l9 = 1;
continue 1;
B1693:
if (((($l11 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1689; }
namespace\f48(99621989, 1362);
namespace\__trap();
B1692:
namespace\f48(99621989, 1307);
namespace\__trap();
B1691:
namespace\f48(99621989, 1324);
namespace\__trap();
B1690:
namespace\f48(99621989, 1346);
namespace\__trap();
B1689:
$l9 = 0;
continue 1;
}
B1686:
$l7 = $l11;
B1685:
$l31 = ((($l30 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l30;
$l11 = ((($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l10;
$l9 = ($l2 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l7))) { goto B1774; }
if ((($l31 === $l7))) { goto B1773; }
if (((F2570::run((namespace\__loadI32($l9)))) & 1)) { goto B1772; }
$l11 = $l7;
B1774:
F72::run($l1, $l15, $l18, $l23, $l24, $l20, $l21, $l2, $l30, $l29, $l11, ($l6 + 688) & 0xFFFFFFFF);
$l29 = $l11;
continue 2;
B1773:
namespace\f48(99621989, 1391);
namespace\__trap();
B1772:
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
break;
}
B1303:
$l7 = (namespace\__loadI64($l6 + 696));
if (((($l4 & 1) === 0))) { goto B1801; }
$t429 = namespace\__loadI32($l1 + 352);
$l11 = (namespace\__loadI64($l1 + 360));
$t431 = namespace\__loadI3216U($l1 + 768);
$t432 = namespace\__loadI32($l6 + 688);
F2569::run($l1, $l15, $l18, $l20, $l21, (($l11 === 0)) ? 1299584 : $t429, $l11, $t431, $t432, $l7);
B1801:
$l9 = (namespace\__loadI32($l6 + 688));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B1813; }
namespace\__storeI32($l6 + 288, (namespace\__loadI32($l9 + 24)));
namespace\__storeI64($l6 + 280, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l6 + 272, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l6 + 264, (namespace\__loadI64($l9)));
$l2 = (namespace\f69(($l6 + 736) & 0xFFFFFFFF, 28, 199243979));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l6 + 288)));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l6 + 280)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l6 + 272)));
namespace\__storeI64($l2, (namespace\__loadI64($l6 + 264)));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
}
B1813:
if ((((namespace\__loadI64($l6 + 704)) === 0))) { continue 1; }
$l8 = (namespace\__loadI32($l6 + 688));
B226:
namespace\f80($l8);
continue 1;
}
B147:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 752)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 744)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 736)));
$__bloodpdfEngineG0 = ($l6 + 800) & 0xFFFFFFFF;
}
}
