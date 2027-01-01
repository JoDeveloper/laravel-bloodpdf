<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F780 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 5968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 5744) & 0xFFFFFFFF, 0, 224);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1336) & 0xFFFFFFFF, 0, 224);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$t0 = namespace\__loadF64($l2 + 24);
$l10 = $l3 + (0.05);
if (((((int)((($l4 + $t0) <= $l10))) === 0))) { goto B51; }
if (((F573::run($l2, ($l1 + 1304) & 0xFFFFFFFF, ($l1 + 2688) & 0xFFFFFFFF)) & 1)) { goto B51; }
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 0);
namespace\__storeI328($l0, 1);
goto B50;
B51:
$l11 = (F781::run($l1, $l2));
$t5 = namespace\__loadI64($l1 + 1568);
$l12 = (namespace\__loadI32($l2 + 84));
$l13 = $l12;
if ((!(($l13 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B76; }
$l14 = ($l0 + 120) & 0xFFFFFFFF;
if ((($l7 > 23))) { goto B85; }
if ((($l11 === 0))) { goto B85; }
$l15 = ((namespace\__loadI32($l1 + 1560)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U((($l15 + 3084) & 0xFFFFFFFF)));
if (((F580::run((namespace\__loadI328U($l2 + 102)))) & 1)) { goto B85; }
if (((($l16 & 255) !== 2))) { goto B84; }
if ((($l7 === 0))) { goto B84; }
if (($l5 & 1)) { goto B84; }
goto B67;
B85:
if (((($l5 & 1) === 0))) { goto B67; }
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 0);
namespace\__storeI328($l0, 1);
goto B50;
B84:
$l17 = ($l2 + 32) & 0xFFFFFFFF;
$t19 = namespace\__loadI64($l2 + 40);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B115; }
$l18 = ($l0 + 112) & 0xFFFFFFFF;
F782::run(($l8 + 5496) & 0xFFFFFFFF, $l17, $l11);
$l19 = (namespace\__loadF64($l2 + 24));
$l10 = (namespace\__loadF64($l2 + 8));
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
F780::run(($l8 + 5744) & 0xFFFFFFFF, $l1, ($l8 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
namespace\__copy($__bloodpdfEngineM, ($l8 + 5632) & 0xFFFFFFFF, ($l8 + 5744) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, ($l8 + 5520) & 0xFFFFFFFF, ((($l8 + 5744) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF, 112);
$l20 = ($l1 + 2616) & 0xFFFFFFFF;
$l21 = ($l1 + 1896) & 0xFFFFFFFF;
$l4 = $l3 + $l10;
$l19 = $l10 + $l19;
$l22 = ((($l8 + 5520) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l8 + 5632) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = (($l8 + 5632) & 0xFFFFFFFF) | 1;
$l23 = ((($l8 + 353) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l15 = ((($l8 + 5288) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l24 = (($l8 + 5520) & 0xFFFFFFFF) | 1;
$l25 = ((($l8 + 242) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l26 = ((($l8 + 5184) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = 0;
$l12 = (namespace\__loadI328U($l8 + 5520));
$l17 = (namespace\__loadI32($l8 + 5496));
$l13 = (namespace\__loadI64($l8 + 5504));
$l9 = (namespace\__loadI328U($l8 + 5632));
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l17 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B155; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 5392) & 0xFFFFFFFF, $l2, 104);
$t28 = namespace\__loadI64($l1 + 1568);
$l7 = (namespace\__loadI32($l8 + 5476));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B75; }
$l5 = 0;
$l7 = ((namespace\__loadI32($l1 + 1560)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l7 + 1368) & 0xFFFFFFFF))))) { goto B169; }
$l5 = (int)(((namespace\__loadI328U((($l7 + 1416) & 0xFFFFFFFF))) !== 0));
B169:
$l27 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if (($l9 & 255)) { goto B180; }
if (((($l12 & 255) === 0))) { goto B179; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 5184) & 0xFFFFFFFF, $l22, 104);
goto B156;
B180:
if (((($l12 & 255) === 0))) { goto B188; }
$t38 = namespace\__loadF64($l8 + 5400);
if (($l5 | (((int)(($t38 < $l4))) ^ 1))) { goto B157; }
B188:
namespace\__copy($__bloodpdfEngineM, ($l8 + 5288) & 0xFFFFFFFF, $l14, 104);
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 104);
namespace\f406($l15, ($l8 + 24) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l23, ($l8 + 5288) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 353) & 0xFFFFFFFF, 111);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l6 = 1;
$l9 = 1;
continue 1;
B179:
break;
}
$t40 = namespace\__loadI32($l8 + 5424);
$t41 = namespace\__loadI64($l8 + 5432);
$t42 = namespace\__loadI64($l8 + 5440);
namespace\f473($t40, $t41, $t42);
$l12 = 0;
$l11 = $l27;
continue 1;
B157:
namespace\__copy($__bloodpdfEngineM, ($l8 + 5184) & 0xFFFFFFFF, $l22, 104);
$l28 = (namespace\__loadF64($l8 + 5192));
if ((($l5 === 0))) { goto B220; }
$t45 = namespace\__loadF64($l8 + 5208);
$l28 = ($l28 + $t45) - $l19;
goto B219;
B220:
$l28 = ($l28 - $l10) - $l3;
B219:
F556::run(($l8 + 5392) & 0xFFFFFFFF, 0.0, $l28, $l21, $l20);
B156:
namespace\f406($l26, ($l8 + 5392) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l25, ($l8 + 5184) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, $l24, ($l8 + 242) & 0xFFFFFFFF, 111);
$l12 = 1;
$l11 = $l27;
continue 1;
B155:
break;
}
$l11 = (namespace\__loadI64(0 + 1298456));
$l27 = $l11 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))) | ($l11 & -4294967296));
namespace\__storeI328($l8 + 5520, $l12);
namespace\__storeI328($l8 + 5632, $l6);
$l27 = (namespace\__loadI64($l8 + 5512));
namespace\f153($l17, ($l17) ? ((($l27 === 0)) ? $l13 : 0) : $l13, $l27);
namespace\__storeI6432(0 + 1298456, $l11);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 5632) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l18, ($l8 + 5520) & 0xFFFFFFFF, 112);
goto B50;
B115:
$t48 = namespace\__loadI64($l1 + 2280);
$l16 = (namespace\__loadI32($l2 + 88));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B74; }
$l23 = ($l1 + 1304) & 0xFFFFFFFF;
$l16 = ((namespace\__loadI32($l1 + 2272)) + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l29 = (namespace\__loadF64($l16 + 64));
$l30 = (namespace\__loadF64($l16 + 32));
$l18 = (namespace\__loadI328U((($l15 + 3085) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64($l16 + 80));
$l28 = (namespace\__loadF64($l16 + 48));
$l31 = ($l1 + 2144) & 0xFFFFFFFF;
$t57 = namespace\__loadI32($l1 + 2616);
$l27 = (namespace\__loadI64($l1 + 2624));
F410::run(($l8 + 5152) & 0xFFFFFFFF, $l2, $l31, (($l27 === 0)) ? 1298688 : $t57, $l27);
$l32 = $l28 + $l19;
$l33 = ($l18) ? $l32 : (0.0);
$l4 = $l4 + ($l32 - $l33);
$l24 = ($l1 + 2616) & 0xFFFFFFFF;
$l16 = (F572::run($l2));
if (((($l6 & 1) === 0))) { goto B283; }
if (($l16 & 1)) { goto B283; }
if (($l18)) { goto B283; }
if ((($l4 != (0.0)))) { goto B283; }
$t64 = namespace\__loadI64($l1 + 1568);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B73; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 1560)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) !== 1))) { goto B283; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$t69 = namespace\__loadI64($l2 + 40);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN)))) { goto B72; }
$t71 = namespace\__loadI64($l1 + 2280);
$l15 = ((namespace\__loadI32($l2 + 32)) + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l15 + 88));
if ((!(($l25 ^ \PHP_INT_MIN) < ($t71 ^ \PHP_INT_MIN)))) { goto B71; }
$t75 = namespace\__loadF64($l15 + 8);
$t76 = namespace\__loadF64($l15 + 24);
$l19 = (namespace\__loadF64($l2 + 8));
$l28 = ($t75 + $t76) - $l19;
if (((((int)(($l28 <= $l10))) === 0))) { goto B283; }
$l10 = (namespace\__loadF64((((((namespace\__loadI32($l1 + 2272)) + ((($l25 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B283; }
$t82 = namespace\__loadF64($l2 + 24);
$t83 = $l28 + $l10;
$l10 = $t82;
if (((((int)(((\abs(($t83 - $l10))) < (0.05)))) === 0))) { goto B283; }
namespace\__storeF64($l8 + 504, $l19);
namespace\__storeF64($l8 + 480, (namespace\__loadF64($l8 + 5168)));
namespace\__storeF64($l8 + 472, $l19);
namespace\__storeF64($l8 + 464, (namespace\__loadF64($l8 + 5152)));
$l4 = $l10 - $l3;
namespace\__storeF64($l8 + 520, $l4);
namespace\__storeF64($l8 + 512, (namespace\__loadF64($l2 + 16)));
namespace\__storeF64($l8 + 496, (namespace\__loadF64($l2)));
namespace\__storeF64($l8 + 488, $l4);
namespace\__zero24($l8 + 24);
F596::run(($l8 + 5048) & 0xFFFFFFFF, $l2, ($l8 + 496) & 0xFFFFFFFF, ($l8 + 464) & 0xFFFFFFFF, 0, 1, ($l8 + 24) & 0xFFFFFFFF, $l23, $l31, $l24);
F783::run($l1, $l2, 1, 0, $l3);
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 1);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 5048) & 0xFFFFFFFF, 104);
goto B50;
B283:
$l34 = $l30 + $l29;
$l35 = $l3 - $l33;
$l15 = (namespace\__loadI32($l2 + 36));
$l22 = (namespace\__loadI32($l2 + 32));
namespace\__storeI64($l17, 0);
$l27 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l17 + 8, 0);
$l36 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l17 + 16, 0);
namespace\__storeI64($l8 + 5024, 0);
namespace\__storeI64($l8 + 5032, 0);
namespace\__storeI64($l8 + 5040, 0);
namespace\__storeI64($l8 + 5000, 0);
namespace\__storeI64($l8 + 5008, 0);
namespace\__storeI64($l8 + 5016, 0);
if (($l16 & 1)) { goto B70; }
$l11 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B69; }
namespace\f45(1931096953, 570);
namespace\__trap();
B76:
namespace\f48(1931096953, 34);
namespace\__trap();
B75:
namespace\__storeI328($l8 + 5520, $l12);
namespace\__storeI328($l8 + 5632, $l6);
namespace\f48(1931096953, 113);
namespace\__trap();
B74:
namespace\f48(1931096953, 213);
namespace\__trap();
B73:
namespace\f48(1931096953, 290);
namespace\__trap();
B72:
namespace\f48(1931096953, 297);
namespace\__trap();
B71:
namespace\f48(1931096953, 316);
namespace\__trap();
B70:
$t95 = namespace\__loadI64($l1 + 1568);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B401; }
$l7 = ((namespace\__loadI32($l1 + 1560)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32((($l7 + 2996) & 0xFFFFFFFF)));
$l7 = (namespace\__loadI32((($l7 + 3000) & 0xFFFFFFFF)));
$l13 = (F592::run((($l27 === 0)) ? 1298688 : $l22, $l27, $l34, $l4, $l35, 0.05, 0.0, 0, ((($l12 > 1)) ? $l12 : 1), ((($l7 > 1)) ? $l7 : 1), $l5, 0));
if ((($l13 >= 0))) { goto B405; }
namespace\f153(0, 0, 0);
namespace\f153(0, 0, 0);
$t102 = namespace\__loadI32($l2 + 32);
$t103 = namespace\__loadI64($l2 + 40);
$t104 = namespace\__loadI64($l2 + 48);
namespace\f153($t102, $t103, $t104);
namespace\__storeI64($l2 + 48, $l36);
namespace\__storeI64($l2 + 40, $l27);
namespace\__storeI32($l2 + 36, $l15);
namespace\__storeI32($l2 + 32, $l22);
namespace\__storeI328($l0, 0);
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 1);
goto B50;
B405:
if (((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B432; }
namespace\f153(0, 0, 0);
namespace\f153(0, 0, 0);
$t106 = namespace\__loadI32($l2 + 32);
$t107 = namespace\__loadI64($l2 + 40);
$t108 = namespace\__loadI64($l2 + 48);
namespace\f153($t106, $t107, $t108);
namespace\__storeI64($l2 + 48, $l36);
namespace\__storeI64($l2 + 40, $l27);
namespace\__storeI32($l2 + 36, $l15);
namespace\__storeI32($l2 + 32, $l22);
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 0);
namespace\__storeI328($l0, 1);
goto B50;
B432:
$l7 = $l22;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l11))) { goto B453; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 4896) & 0xFFFFFFFF, $l7, 104);
if ((($l36 !== 0))) { goto B459; }
F329::run(($l8 + 4896) & 0xFFFFFFFF);
B459:
namespace\f406(((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? (($l8 + 5024) & 0xFFFFFFFF) : (($l8 + 5000) & 0xFFFFFFFF), ($l8 + 4896) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
B453:
$l11 = (namespace\__loadI64(0 + 1298456));
$l37 = $l11 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l37 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1)))) | ($l11 & -4294967296));
namespace\f153($l22, ($l22) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
namespace\__storeI6432(0 + 1298456, $l11);
$l11 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if (((($l13 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B400; }
$t113 = namespace\__loadI64($l8 + 5032);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t113 ^ \PHP_INT_MIN)))) { goto B399; }
$l38 = 0.0;
$l4 = 0.0;
$l7 = (namespace\__loadI32($l8 + 5024));
$t116 = namespace\__loadF64((((($l7 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t117 = namespace\__loadF64((((($l7 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
$t118 = namespace\__loadF64($l2 + 8);
$l10 = ($t116 + $t117) - ($l34 + $t118);
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B484; }
$l4 = $l10;
if ((($l10 != (0.0)))) { goto B484; }
$l4 = 0.0;
B484:
$l10 = $l34 + $l4;
$l39 = 0;
$l12 = 1;
$l40 = 0.0;
goto B68;
B401:
namespace\f48(1931096953, 427);
namespace\__trap();
B400:
namespace\f45(1931096953, 527);
namespace\__trap();
B399:
namespace\f48(1931096953, 523);
namespace\__trap();
B69:
$l40 = 0.0;
$l10 = (namespace\__loadF64($l2 + 8));
$t122 = namespace\__loadF64($l2 + 24);
$t123 = namespace\__loadF64((((($l22 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t124 = namespace\__loadF64((((($l22 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967216) & 0xFFFFFFFF));
$l19 = (($l10 + $t122) - $l32) - ($t123 + $t124);
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B514; }
$l40 = $l19;
if ((($l19 != (0.0)))) { goto B514; }
$l40 = 0.0;
B514:
$l41 = $l34 + $l10;
$l37 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l20 = ($l7 + 1) & 0xFFFFFFFF;
$l42 = ($l1 + 1896) & 0xFFFFFFFF;
$l43 = $l35 + (0.05);
$l26 = ($l1 + 2688) & 0xFFFFFFFF;
$l44 = $l4 + $l40;
$l45 = (namespace\__loadF64($l2 + 8));
$l46 = ((($l8 + 1225) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l47 = ((($l8 + 24) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l8 + 1449) & 0xFFFFFFFF;
$l48 = ((($l8 + 1336) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l49 = (($l8 + 1336) & 0xFFFFFFFF) | 1;
$l7 = $l22;
$l13 = 0;
$l12 = 0;
$l25 = 0;
$l39 = 0;
$l38 = 0.0;
$l10 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l13;
if ((($l27 === $l11))) { goto B556; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 4688) & 0xFFFFFFFF, $l7, 104);
if ((($l36 !== 0))) { goto B561; }
F329::run(($l8 + 4688) & 0xFFFFFFFF);
B561:
$l13 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
namespace\__copy($__bloodpdfEngineM, ($l8 + 4792) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF, 104);
if (((($l12 & 1) === 0))) { goto B568; }
namespace\f406(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF);
goto B553;
B568:
$t131 = namespace\__loadI64($l1 + 1568);
$l12 = (namespace\__loadI32($l8 + 4876));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t131 ^ \PHP_INT_MIN)))) { goto B555; }
$l16 = ((namespace\__loadI32($l1 + 1560)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (int)(((namespace\__loadI64($l8 + 5032)) === 0));
if (($l15)) { goto B581; }
if (((((F416::run((namespace\__loadI328U($l16 + 3082)))) & 1) === 0))) { goto B581; }
F497::run(($l8 + 1560) & 0xFFFFFFFF, $l23, $l12);
namespace\__storeI328($l8 + 4642, 0);
namespace\__storeI32($l8 + 4876, (F139::run($l23, ($l8 + 1560) & 0xFFFFFFFF)));
namespace\f406(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4792) & 0xFFFFFFFF);
$l12 = 1;
$l25 = 1;
goto B551;
B581:
$l28 = (($l37 === $l11)) ? $l44 : (0.0);
$l12 = (F416::run((namespace\__loadI328U($l16 + 3083))));
$l29 = (namespace\__loadF64($l8 + 4800));
$l30 = $l29 - $l41;
$l4 = $l10 + $l30;
$l19 = (namespace\__loadF64($l8 + 4816));
if (((F573::run(($l8 + 4688) & 0xFFFFFFFF, $l23, $l26)) & 1)) { goto B554; }
$l50 = $l19 + $l4;
if (((((int)((($l28 + $l50) <= $l43))) === 0))) { goto B554; }
$l4 = ($l30 + ($l10 + $l45)) - $l29;
if (((((int)(((\abs($l4)) > (0.001)))) === 0))) { goto B615; }
F556::run(($l8 + 4792) & 0xFFFFFFFF, 0.0, $l4, $l42, $l24);
B615:
$l41 = $l29 + $l19;
$l12 = $l12 & ((int)((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))));
$l25 = $l12 | $l25;
namespace\f406(($l8 + 5024) & 0xFFFFFFFF, ($l8 + 4792) & 0xFFFFFFFF);
$l10 = $l50;
goto B551;
B556:
$l11 = (namespace\__loadI64(0 + 1298456));
$l13 = $l11 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l11 & -4294967296));
namespace\f153($l22, ($l22) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
namespace\__storeI6432(0 + 1298456, $l11);
$l12 = $l39 | ($l25 ^ 1);
goto B68;
B555:
namespace\f48(1931096953, 603);
namespace\__trap();
B554:
$l12 = $l5 & $l15;
$l50 = $l35 - $l4;
if ((($l50 > (0.5)))) { goto B641; }
if (($l12)) { goto B641; }
namespace\f406(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF);
goto B553;
B641:
namespace\__copy($__bloodpdfEngineM, ($l8 + 136) & 0xFFFFFFFF, ($l8 + 4688) & 0xFFFFFFFF, 104);
F780::run(($l8 + 1336) & 0xFFFFFFFF, $l1, ($l8 + 136) & 0xFFFFFFFF, $l50, $l28, $l12, $l6 | ((int)((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))), $l20);
$l12 = (namespace\__loadI328U($l8 + 1336));
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l49, 111);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1336) & 0xFFFFFFFF, 0, 112);
$l16 = (namespace\__loadI328U($l8 + 1448));
namespace\__copy($__bloodpdfEngineM, ($l8 + 1225) & 0xFFFFFFFF, $l21, 111);
namespace\__fill($__bloodpdfEngineM, $l48, 0, 112);
if ((($l12 === 0))) { goto B662; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1120) & 0xFFFFFFFF, $l47, 104);
$t155 = namespace\__loadF64($l8 + 1128);
$l10 = ($l30 + ($l10 + $l45)) - $t155;
if (((((int)(((\abs($l10)) > (0.001)))) === 0))) { goto B666; }
F556::run(($l8 + 1120) & 0xFFFFFFFF, 0.0, $l10, $l42, $l24);
B666:
$t157 = namespace\__loadF64($l8 + 1144);
$l10 = $l4 + $t157;
namespace\f406(($l8 + 5024) & 0xFFFFFFFF, ($l8 + 1120) & 0xFFFFFFFF);
if (((($l16 & 255) === 0))) { goto B661; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1016) & 0xFFFFFFFF, $l46, 104);
$l38 = $l29 + $l19;
namespace\f406(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 1016) & 0xFFFFFFFF);
$l12 = 1;
$l39 = 1;
goto B551;
B662:
if (($l16 & 255)) { goto B660; }
goto B552;
B661:
$l41 = $l29 + $l19;
goto B552;
B660:
namespace\__copy($__bloodpdfEngineM, ($l8 + 912) & 0xFFFFFFFF, $l46, 104);
namespace\f406(($l8 + 5000) & 0xFFFFFFFF, ($l8 + 912) & 0xFFFFFFFF);
B553:
$l12 = 1;
goto B551;
B552:
$l12 = 0;
B551:
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
B68:
$l13 = (namespace\__loadI64($l8 + 5008));
if ((($l13 !== 0))) { goto B704; }
$t162 = namespace\__loadI32($l8 + 5000);
$t163 = namespace\__loadI64($l8 + 5016);
namespace\f153($t162, 0, $t163);
$t164 = namespace\__loadI32($l2 + 32);
$t165 = namespace\__loadI64($l2 + 40);
$t166 = namespace\__loadI64($l2 + 48);
namespace\f153($t164, $t165, $t166);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l8 + 5040)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l8 + 5032)));
namespace\__storeI64($l17, (namespace\__loadI64($l8 + 5024)));
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 0);
namespace\__storeI328($l0, 1);
goto B50;
B704:
$l27 = (namespace\__loadI64($l8 + 5032));
if ((($l27 !== 0))) { goto B728; }
$t172 = namespace\__loadI32($l8 + 5024);
$t173 = namespace\__loadI64($l8 + 5040);
namespace\f153($t172, 0, $t173);
$t174 = namespace\__loadI32($l2 + 32);
$t175 = namespace\__loadI64($l2 + 40);
$t176 = namespace\__loadI64($l2 + 48);
namespace\f153($t174, $t175, $t176);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l8 + 5016)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l8 + 5008)));
namespace\__storeI64($l17, (namespace\__loadI64($l8 + 5000)));
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 1);
goto B50;
B728:
if ((((namespace\__loadI328U($l2 + 102)) !== 6))) { goto B752; }
if (($l5 & 1)) { goto B752; }
$l11 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l7 = ((namespace\__loadI32($l8 + 5024)) + 102) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((($l11 === 0))) { goto B761; }
$l5 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$t186 = ($l5 + 4294967288) & 0xFFFFFFFF;
if ($t186 === 0) { goto B752; } elseif ($t186 === 1) { continue 1; } elseif ($t186 === 2) { goto B752; } else { continue 1; }
}
B761:
namespace\f78($l8, 0, 0, 0, 104, (\is_int($v64 = $l13 + $l27) ? $v64 : namespace\__add64($l13, $l27)), 0, 3862193907);
namespace\__storeI64($l8 + 896, 0);
namespace\__storeI32($l8 + 892, 0);
namespace\__storeI64($l8 + 904, (namespace\__loadI64($l8 + 16)));
namespace\__storeI6432($l8 + 888, (namespace\__loadI64($l8)));
F590::run(($l8 + 888) & 0xFFFFFFFF, ($l8 + 5024) & 0xFFFFFFFF);
F590::run(($l8 + 888) & 0xFFFFFFFF, ($l8 + 5000) & 0xFFFFFFFF);
$t189 = namespace\__loadI32($l2 + 32);
$t190 = namespace\__loadI64($l2 + 40);
$t191 = namespace\__loadI64($l2 + 48);
namespace\f153($t189, $t190, $t191);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l8 + 904)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l8 + 896)));
namespace\__storeI64($l17, (namespace\__loadI64($l8 + 888)));
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 1);
goto B50;
B752:
if ((($l18 === 0))) { goto B799; }
$l10 = $l32 + $l10;
if ((($l10 > $l3))) { goto B799; }
if ((($l3 != $l3))) { goto B799; }
if ((($l10 == $l3))) { goto B807; }
$l10 = $l3;
goto B799;
B807:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B799:
namespace\__storeF64($l8 + 872, (namespace\__loadF64($l2 + 16)));
$l3 = (namespace\__loadF64($l2 + 8));
namespace\__storeF64($l8 + 864, $l3);
namespace\__storeF64($l8 + 856, (namespace\__loadF64($l2)));
$l4 = $l34 + $l3;
namespace\__storeF64($l8 + 880, $l10);
$l3 = 0.0;
$l10 = ($l10 - $l34) - $l33;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B825; }
$l3 = $l10;
if ((($l10 != (0.0)))) { goto B825; }
$l3 = 0.0;
B825:
namespace\__storeF64($l8 + 848, $l3);
$l28 = (namespace\__loadF64($l8 + 5168));
namespace\__storeF64($l8 + 840, $l28);
namespace\__storeF64($l8 + 832, $l4);
$l29 = (namespace\__loadF64($l8 + 5152));
namespace\__storeF64($l8 + 824, $l29);
F596::run(($l8 + 720) & 0xFFFFFFFF, $l2, ($l8 + 856) & 0xFFFFFFFF, ($l8 + 824) & 0xFFFFFFFF, 1, 0, ($l8 + 5024) & 0xFFFFFFFF, $l23, $l31, $l24);
namespace\__storeI32($l8 + 816, (namespace\__loadI32($l2 + 96)));
namespace\__storeI3216($l8 + 820, (namespace\__loadI3216U($l2 + 100)));
$l7 = (namespace\__loadI32($l2 + 92));
if ((($l7 === 4294967295))) { goto B850; }
$l11 = (namespace\__loadI64($l1 + 2624));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B850; }
$l5 = (namespace\__loadI32($l24));
if ((((namespace\__loadI64((((($l5 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) === 0))) { goto B850; }
if ((((namespace\__loadI64($l1 + 2632)) !== 0))) { goto B864; }
namespace\__store24($l8 + 24, 0, $l11, $l5);
namespace\f148(($l8 + 24) & 0xFFFFFFFF, $l11, $l11, 3862193907);
$l5 = (namespace\__loadI32($l8 + 24));
$l11 = (namespace\__loadI64($l8 + 32));
namespace\__store24($l1 + 2616, (namespace\__loadI64($l8 + 40)), $l11, $l5);
B864:
$l7 = ($l5 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l7 + 240) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l5));
namespace\__storeI64($l5, 0);
$l5 = ($l7 + 248) & 0xFFFFFFFF;
$l27 = (namespace\__loadI64($l5));
namespace\__storeI64($l5, 0);
$l7 = ($l7 + 256) & 0xFFFFFFFF;
$l36 = (namespace\__loadI64($l7));
namespace\__storeI64($l7, 0);
namespace\__storeI64($l8 + 712, $l36);
namespace\__storeI64($l8 + 704, $l27);
namespace\__storeI64($l8 + 696, $l11);
$l11 = (F147::run(($l8 + 720) & 0xFFFFFFFF, $l24));
$l27 = (namespace\__loadI64($l1 + 2624));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B849; }
$l7 = (namespace\__loadI32($l1 + 2616));
if ((((namespace\__loadI64($l1 + 2632)) !== 0))) { goto B907; }
namespace\__store24($l8 + 24, 0, $l27, $l7);
namespace\f148(($l8 + 24) & 0xFFFFFFFF, $l27, $l27, 3862193907);
$l7 = (namespace\__loadI32($l8 + 24));
$l27 = (namespace\__loadI64($l8 + 32));
namespace\__store24($l1 + 2616, (namespace\__loadI64($l8 + 40)), $l27, $l7);
B907:
$l7 = ($l7 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l5 = ($l7 + 240) & 0xFFFFFFFF;
$t232 = namespace\__loadI32($l5);
$l6 = ($l7 + 248) & 0xFFFFFFFF;
$t233 = namespace\__loadI64($l6);
$l7 = ($l7 + 256) & 0xFFFFFFFF;
$t234 = namespace\__loadI64($l7);
F349::run($t232, $t233, $t234);
namespace\__storeI64($l7, (namespace\__loadI64($l8 + 712)));
namespace\__storeI64($l6, (namespace\__loadI64($l8 + 704)));
namespace\__storeI64($l5, (namespace\__loadI64($l8 + 696)));
B850:
$l4 = (namespace\__loadF64($l2 + 8));
$l3 = 0.0;
$l5 = (namespace\__loadI32($l8 + 5000));
if (($l12 & 1)) { goto B946; }
$t241 = namespace\__loadI64($l1 + 2280);
$l7 = (namespace\__loadI32($l5 + 88));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t241 ^ \PHP_INT_MIN)))) { goto B848; }
$l3 = 0.0;
$l10 = (namespace\__loadF64((((namespace\__loadI32($l1 + 2272)) + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B946; }
$l3 = $l10;
if ((($l10 != (0.0)))) { goto B946; }
$l3 = 0.0;
B946:
$l30 = ($l18) ? $l34 : (0.0);
$l19 = $l30 + $l4;
$t248 = namespace\__loadF64($l5 + 8);
$l10 = ($l19 + $l3) - $t248;
$l4 = $l10;
if (((($l39 & 1) === 0))) { goto B970; }
$t250 = namespace\__loadF64($l5 + 24);
$l4 = ($l19 + $t250) - $l38;
B970:
$l7 = ($l1 + 1896) & 0xFFFFFFFF;
$l11 = 0;
$l1 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B979; }
$l3 = (($l11 === 0)) ? $l10 : $l4;
if (((((int)(((\abs($l3)) > (0.001)))) === 0))) { goto B984; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B847; }
F556::run($l1, 0.0, $l3, $l7, $l24);
B984:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B979:
$l3 = 0.0;
$l1 = ($l5 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t254 = namespace\__loadF64((($l1 + 4294967200) & 0xFFFFFFFF));
$t255 = namespace\__loadF64((($l1 + 4294967216) & 0xFFFFFFFF));
$l4 = ($t254 + $t255) - $l19;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B998; }
$l3 = $l4;
if ((($l4 != (0.0)))) { goto B998; }
$l3 = 0.0;
B998:
namespace\__storeF64($l8 + 648, $l28);
namespace\__storeF64($l8 + 640, $l19);
namespace\__storeF64($l8 + 632, $l29);
namespace\__storeF64($l8 + 680, (namespace\__loadF64($l2 + 16)));
namespace\__storeF64($l8 + 672, (namespace\__loadF64($l2 + 8)));
namespace\__storeF64($l8 + 664, (namespace\__loadF64($l2)));
$l3 = $l40 + $l3;
namespace\__storeF64($l8 + 656, $l3);
namespace\__storeF64($l8 + 688, $l32 + ($l30 + $l3));
F596::run(($l8 + 528) & 0xFFFFFFFF, $l2, ($l8 + 664) & 0xFFFFFFFF, ($l8 + 632) & 0xFFFFFFFF, 0, 1, ($l8 + 5000) & 0xFFFFFFFF, $l23, $l31, $l24);
$t261 = namespace\__loadI32($l2 + 32);
$t262 = namespace\__loadI64($l2 + 40);
$t263 = namespace\__loadI64($l2 + 48);
namespace\f153($t261, $t262, $t263);
namespace\__zero24($l17);
namespace\__copy($__bloodpdfEngineM, $l9, ($l8 + 720) & 0xFFFFFFFF, 104);
namespace\__storeI328($l0 + 112, 1);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 528) & 0xFFFFFFFF, 104);
goto B50;
B849:
namespace\f48(1931096953, 1070);
namespace\__trap();
B848:
namespace\f48(1931096953, 1094);
namespace\__trap();
B847:
namespace\f48(1931096953, 1149);
namespace\__trap();
B67:
namespace\__storeI328($l0, 0);
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 104);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 104);
namespace\__storeI328($l0 + 112, 1);
B50:
$__bloodpdfEngineG0 = ($l8 + 5968) & 0xFFFFFFFF;
}
}
