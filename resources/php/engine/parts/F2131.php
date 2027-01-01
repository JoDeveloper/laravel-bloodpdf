<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2131 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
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
$l32 = 0.0;
$l33 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
namespace\__fill($__bloodpdfEngineM, ($l6 + 176) & 0xFFFFFFFF, 0, 48);
$l8 = (namespace\__loadI32($l0 + 4640));
if ((($l8 >= 256))) { goto B33; }
namespace\__storeI32($l0 + 4640, ($l8 + 1) & 0xFFFFFFFF);
$t2 = namespace\__loadI64($l0 + 2432);
$l9 = $l3;
if ((!(($l9 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B39; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B39:
$t6 = namespace\__loadI64($l0 + 736);
$l10 = $l7;
if ((!(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B48; }
$l8 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (F1357::run($l0, $l8, $l3));
$l12 = ($l0 + 2496) & 0xFFFFFFFF;
F938::run(($l6 + 88) & 0xFFFFFFFF, $l12, $l3, $l5);
namespace\__storeI64($l6 + 328, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l6 + 320, (namespace\__loadI64($l6 + 96)));
namespace\__storeI64($l6 + 312, (namespace\__loadI64($l6 + 88)));
$l13 = (F1205::run($l8));
namespace\__storeI32($l6 + 308, $l7);
namespace\__storeI328($l6 + 306, 0);
namespace\__storeI328($l6 + 307, $l13 & 1);
$l14 = (namespace\__loadI64($l2 + 296));
F880::run(($l6 + 72) & 0xFFFFFFFF, $l0, $l3);
$l15 = ($l2 + 288) & 0xFFFFFFFF;
$l16 = $l4;
if ((((namespace\__loadI648U($l6 + 72)) === 0))) { goto B76; }
$t17 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B75; }
$t19 = namespace\__loadF64($l2 + 160);
$l17 = (namespace\__loadF64($l2 + 152));
$t21 = namespace\__loadI328U($l2 + 192);
$t23 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1358::run($l0, $l1, $l15, $l3, $l7, 1, $t19, $l17, ($t21) ? $l17 : (-1.0), $t23, ($l6 + 312) & 0xFFFFFFFF, ($l2 + 700) & 0xFFFFFFFF);
B76:
$l8 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B92; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B92:
$l19 = ($l2 + 264) & 0xFFFFFFFF;
$l20 = ($l2 + 584) & 0xFFFFFFFF;
$l21 = ($l2 + 160) & 0xFFFFFFFF;
$l22 = ($l2 + 700) & 0xFFFFFFFF;
$l23 = ($l6 + 200) & 0xFFFFFFFF;
$l24 = (($l4 * 3128) & 0xFFFFFFFF);
$l25 = $l13;
$l26 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 4294967295))) { goto B141; }
$l9 = $l8;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B140; }
$t30 = namespace\__loadI32($l0 + 2640);
$l5 = (($l8 * 28) & 0xFFFFFFFF);
$l28 = (namespace\__loadI328U((((($t30 + $l5) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF)));
if ((($l28 !== 2))) { goto B147; }
$t33 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B139; }
$t35 = namespace\__loadI32($l0 + 728);
F1188::run(($l6 + 272) & 0xFFFFFFFF, $l1, ($t35 + $l24) & 0xFFFFFFFF);
F517::run(($l6 + 24) & 0xFFFFFFFF, $l12, $l8);
$t36 = namespace\__loadI64($l0 + 736);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t36 ^ \PHP_INT_MIN)))) { goto B138; }
$t38 = namespace\__loadI64($l0 + 2648);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t38 ^ \PHP_INT_MIN)))) { goto B137; }
$l18 = (namespace\__loadI64($l6 + 32));
$l8 = (namespace\__loadI32($l6 + 28));
$l28 = (namespace\__loadI32($l6 + 24));
$l29 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF)));
namespace\__storeI64($l6 + 144, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 136, $l18);
namespace\__storeI32($l6 + 132, $l8);
namespace\__storeI32($l6 + 128, $l28);
$t46 = namespace\__loadI32($l0 + 728);
F1189::run($l15, $l1, ($l6 + 128) & 0xFFFFFFFF, ($t46 + ((($l26 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l26, $l29, ($l6 + 312) & 0xFFFFFFFF, $l25, 0, ($l6 + 272) & 0xFFFFFFFF, $l22);
if ((((namespace\__loadI64($l6 + 144)) < 1))) { goto B114; }
$l8 = ($l6 + 128) & 0xFFFFFFFF;
goto B115;
B147:
F872::run(($l6 + 48) & 0xFFFFFFFF, $l12, $l8);
$l18 = (namespace\__loadI64($l6 + 64));
namespace\__storeI64($l6 + 264, $l18);
$l30 = (namespace\__loadI64($l6 + 56));
namespace\__storeI64($l6 + 256, $l30);
namespace\__storeI32($l6 + 252, (namespace\__loadI32($l6 + 52)));
$l29 = (namespace\__loadI32($l6 + 48));
namespace\__storeI32($l6 + 248, $l29);
if ((($l28 !== 1))) { goto B201; }
if (((((F1356::run(($l6 + 248) & 0xFFFFFFFF)) & 1) === 0))) { goto B200; }
B201:
if ((($l18 < 1))) { goto B114; }
$l8 = ($l6 + 248) & 0xFFFFFFFF;
goto B115;
B200:
F2126::run($l0, $l8, 1);
$l28 = 0;
$t57 = namespace\__loadI64($l0 + 2432);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t57 ^ \PHP_INT_MIN)))) { goto B215; }
$l28 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B215:
$t61 = namespace\__loadI64($l0 + 736);
if ((!(($l28 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN)))) { goto B136; }
$l28 = ((namespace\__loadI32($l0 + 728)) + ((($l28 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = (namespace\__loadI328U($l28 + 3035));
if ((($l31 === 20))) { goto B227; }
$t66 = namespace\__loadI328U($l28 + 3036);
$t67 = namespace\__loadI328U($l28 + 3087);
$t68 = namespace\__loadI328U($l28 + 3088);
if (((((F2127::run($l0, $l1, $l2, $l8, $t66, $t67, $t68, $l4, ($l6 + 312) & 0xFFFFFFFF)) & 1) === 0))) { goto B226; }
B227:
if ((($l18 < 1))) { goto B114; }
$l8 = ($l6 + 248) & 0xFFFFFFFF;
goto B115;
B226:
if (((F1206::run($l31)) & 1)) { goto B246; }
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = namespace\__add64((($l28) ? (((($l18 >> 56) & 255)) & 31) : $l30), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B132; }
$l28 = ($l28) ? (($l6 + 248) & 0xFFFFFFFF) : $l29;
$t75 = ($l27 & 0xFFFFFFFF);
if ($t75 === 0) { goto B255; } elseif ($t75 === 1) { goto B256; } else { goto B255; }
B256:
if ((((namespace\f21($l28, 1054204, 3)) === 0))) { goto B246; }
goto B132;
B255:
if ((((namespace\__loadI3216U($l28)) !== 29282))) { goto B132; }
B246:
$t80 = $l31;
if ($t80 === 0) { goto B130; } elseif ($t80 === 1) { goto B129; } elseif ($t80 === 2) { goto B131; } else { goto B129; }
B141:
$t81 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t81 ^ \PHP_INT_MIN)))) { goto B135; }
$l32 = (namespace\__loadF64($l2 + 152));
$l17 = ((namespace\__loadI328U($l2 + 192))) ? $l32 : (-1.0);
$l8 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
F881::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l6 + 8)) === 0))) { goto B285; }
$t89 = namespace\__loadF64($l21);
F1358::run($l0, $l1, $l15, $l3, $l7, 0, $t89, $l32, $l17, (int)((($l8 & 255) !== 0)), ($l6 + 312) & 0xFFFFFFFF, $l22);
if ((((namespace\__loadI64($l6 + 328)) >= 1))) { goto B284; }
goto B283;
B285:
if ((((namespace\__loadI64($l6 + 328)) < 1))) { goto B283; }
B284:
namespace\f64(($l6 + 312) & 0xFFFFFFFF);
B283:
$t94 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t94 ^ \PHP_INT_MIN)))) { goto B134; }
$t96 = namespace\__loadI32($l0 + 728);
$t97 = namespace\__loadF64($l21);
F1367::run($l15, $l14, ($t96 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t97, $l17, (int)((($l8 & 255) !== 0)));
F1359::run($l0, $l11);
$l8 = (namespace\__loadI32($l0 + 4640));
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ((($l5 > $l8))) { goto B133; }
namespace\__storeI32($l0 + 4640, $l5);
goto B33;
B140:
namespace\f48(225391964, 112);
namespace\__trap();
B139:
namespace\f48(225391964, 125);
namespace\__trap();
B138:
namespace\f48(225391964, 143);
namespace\__trap();
B137:
namespace\f48(225391964, 151);
namespace\__trap();
B136:
namespace\f48(225391964, 199);
namespace\__trap();
B135:
namespace\f48(225391964, 569);
namespace\__trap();
B134:
namespace\f48(225391964, 608);
namespace\__trap();
B133:
namespace\f45(225391964, 626);
namespace\__trap();
B132:
$l28 = (F1232::run(($l6 + 248) & 0xFFFFFFFF));
if ((($l31 === 0))) { goto B130; }
if (((($l28 & 1) === 0))) { goto B130; }
if ((($l31 !== 2))) { goto B129; }
B131:
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = namespace\__add64((($l28) ? (((($l18 >> 56) & 255)) & 31) : $l30), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B120; }
$l28 = ($l28) ? (($l6 + 248) & 0xFFFFFFFF) : $l29;
$t105 = ($l27 & 0xFFFFFFFF);
if ($t105 === 0) { goto B128; } elseif ($t105 === 1) { goto B127; } else { goto B128; }
B130:
if ((($l18 < 1))) { goto B358; }
namespace\f64(($l6 + 248) & 0xFFFFFFFF);
B358:
$l18 = (namespace\__loadI64($l0 + 736));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B124; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B123; }
$l28 = (namespace\__loadI32($l0 + 728));
$t111 = namespace\__loadF64($l2 + 160);
$t112 = namespace\__loadF64($l2 + 152);
$t113 = namespace\__loadI328U($l2 + 192);
$t114 = namespace\__loadI328U((((($l28 + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1367::run($l15, $l14, ($l28 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t111, ($t113) ? $t112 : (-1.0), $t114);
F2353::run($l0, $l15, $l14, $l26, $l25);
F1173::run($l0, $l1, $l2, $l4);
F2354::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
$l28 = (namespace\__loadI328U($l2 + 680));
$l26 = (namespace\__loadI328U($l2 + 195));
$l29 = $l21;
if (((((int)(((namespace\__loadF64($l2 + 584)) > (0.0)))) === 0))) { goto B384; }
$l29 = 0;
$t119 = namespace\__loadI64($l0 + 2432);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t119 ^ \PHP_INT_MIN)))) { goto B389; }
$l29 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B389:
$t123 = namespace\__loadI64($l0 + 736);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t123 ^ \PHP_INT_MIN)))) { goto B122; }
$l29 = ((namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l29 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF)))) ? $l20 : $l21;
B384:
$l28 = $l28 | $l26;
namespace\__storeI64($l6 + 224, 0);
namespace\__storeI64($l6 + 232, 0);
namespace\__storeI64($l6 + 240, 0);
$l17 = (namespace\__loadF64($l2 + 576));
$l18 = (namespace\__loadI64($l2 + 320));
if (((((int)(($l18 === 0))) === 0))) { goto B126; }
$l32 = (namespace\__loadF64($l29));
$l33 = 0.0;
goto B125;
B129:
if ((($l18 < 1))) { goto B117; }
goto B118;
B128:
if ((((namespace\__loadI3216U($l28)) === 29282))) { goto B119; }
goto B120;
B127:
if (((namespace\f21($l28, 1054204, 3)))) { goto B120; }
if ((($l18 >= 1))) { goto B118; }
goto B117;
B126:
$t137 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t137 ^ \PHP_INT_MIN)))) { goto B121; }
$t139 = namespace\__loadF64($l2 + 128);
$t140 = namespace\__loadF64($l2 + 160);
$t141 = namespace\__loadI328U($l2 + 681);
$t142 = namespace\__loadF64($l2 + 464);
$t143 = namespace\__loadF64($l2 + 472);
$t145 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t146 = namespace\__loadI32($l2 + 312);
F1225::run(($l6 + 176) & 0xFFFFFFFF, $l0, $l8, $l31, $t139, $t140, $l17, $t141, $t142, $t143, $l28, $t145, $t146, $l18);
$l18 = (namespace\__loadI64($l23));
namespace\__storeI64($l23, 0);
$l27 = (namespace\__loadI64($l23 + 8));
namespace\__storeI64($l23 + 8, 0);
$l30 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l23 + 16, 0);
namespace\__storeI64($l6 + 152, $l18);
namespace\__storeI64($l6 + 160, $l27);
namespace\__storeI64($l6 + 168, $l30);
namespace\__storeI64($l6 + 224, $l18);
namespace\__storeI64($l6 + 232, $l27);
namespace\__storeI64($l6 + 240, $l30);
$l17 = (namespace\__loadF64($l6 + 192));
$l33 = (namespace\__loadF64($l6 + 184));
$l32 = (namespace\__loadF64($l6 + 176));
B125:
namespace\__storeI64($l6 + 112, 0);
namespace\__storeI64($l6 + 120, 0);
$t153 = namespace\__loadF64($l2 + 152);
F2083::run($l0, $l1, $l8, $l32, $t153, ($l6 + 312) & 0xFFFFFFFF, 0, 0.0, ($l6 + 112) & 0xFFFFFFFF, ($l6 + 224) & 0xFFFFFFFF, $l19);
F2122::run($l0, $l1, $l2, $l8, $l31, $l28, $l33, $l17, $l32);
$l14 = (namespace\__loadI64($l2 + 296));
goto B116;
B124:
namespace\f48(225391964, 381);
namespace\__trap();
B123:
namespace\f48(225391964, 394);
namespace\__trap();
B122:
namespace\f48(225391964, 439);
namespace\__trap();
B121:
namespace\f48(225391964, 474);
namespace\__trap();
B120:
$t155 = namespace\__loadI64($l0 + 2648);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t155 ^ \PHP_INT_MIN)))) { goto B490; }
$t158 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l28 = (F1169::run(($l6 + 248) & 0xFFFFFFFF, $t158));
if ((($l18 < 1))) { goto B498; }
namespace\f64(($l6 + 248) & 0xFFFFFFFF);
B498:
if (($l28 & 1)) { goto B117; }
if (((((F2130::run($l0, $l8, 0)) & 1) === 0))) { goto B117; }
F2353::run($l0, $l15, $l14, $l26, $l25);
F2131::run($l0, $l1, $l2, $l8, $l4, ($l6 + 312) & 0xFFFFFFFF);
F2354::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l2 + 296));
goto B116;
B490:
namespace\f48(225391964, 285);
namespace\__trap();
B119:
if ((($l18 < 1))) { goto B117; }
B118:
namespace\f64(($l6 + 248) & 0xFFFFFFFF);
B117:
$t166 = namespace\__loadI64($l0 + 736);
if (((($l16 ^ \PHP_INT_MIN) < ($t166 ^ \PHP_INT_MIN)))) { goto B523; }
namespace\f48(225391964, 335);
namespace\__trap();
B523:
$t168 = namespace\__loadF64($l2 + 160);
$l17 = (namespace\__loadF64($l2 + 152));
$t170 = namespace\__loadI328U($l2 + 192);
$t172 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + $l24) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1355::run($l0, $l1, $l15, $l8, $l26, $t168, $l17, ($t170) ? $l17 : (-1.0), $t172, ($l6 + 312) & 0xFFFFFFFF, $l22);
B116:
$l8 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B539; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
B539:
$l25 = (namespace\__loadI328U($l6 + 307));
$l26 = (namespace\__loadI32($l6 + 308));
continue 2;
B115:
namespace\f64($l8);
B114:
$l8 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { continue 1; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
break;
}
B75:
namespace\f48(225391964, 72);
namespace\__trap();
B48:
namespace\f48(225391964, 22);
namespace\__trap();
B33:
$__bloodpdfEngineG0 = ($l6 + 336) & 0xFFFFFFFF;
}
}
