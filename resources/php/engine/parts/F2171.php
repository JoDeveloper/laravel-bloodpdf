<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2171 {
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
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l6 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
namespace\__fill($__bloodpdfEngineM, ($l6 + 208) & 0xFFFFFFFF, 0, 48);
$l8 = (namespace\__loadI32($l0 + 4948));
if ((($l8 >= 256))) { goto B34; }
namespace\__storeI32($l0 + 4948, ($l8 + 1) & 0xFFFFFFFF);
$t2 = namespace\__loadI64($l0 + 2432);
$l9 = $l3;
if ((!(($l9 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B40; }
$l7 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B40:
$t6 = namespace\__loadI64($l0 + 736);
$l10 = $l7;
if ((!(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B49; }
$l8 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (F1352::run($l0, $l8, $l3));
$l12 = ($l0 + 2496) & 0xFFFFFFFF;
F972::run(($l6 + 88) & 0xFFFFFFFF, $l12, $l3, $l5);
namespace\__storeI64($l6 + 328, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l6 + 320, (namespace\__loadI64($l6 + 96)));
namespace\__storeI64($l6 + 312, (namespace\__loadI64($l6 + 88)));
$l13 = (F1268::run($l8));
namespace\__storeI32($l6 + 308, $l7);
namespace\__storeI328($l6 + 306, 0);
namespace\__storeI328($l6 + 307, $l13 & 1);
$l14 = (namespace\__loadI64($l2 + 352));
F916::run(($l6 + 72) & 0xFFFFFFFF, $l0, $l3);
$l15 = ($l2 + 344) & 0xFFFFFFFF;
$l16 = $l4;
if ((((namespace\__loadI648U($l6 + 72)) === 0))) { goto B77; }
$t17 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN)))) { goto B76; }
$t19 = namespace\__loadF64($l2 + 160);
$l17 = (namespace\__loadF64($l2 + 152));
$t21 = namespace\__loadI328U($l2 + 192);
$t23 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128);
F1353::run($l0, $l1, $l15, $l3, $l7, 1, $t19, $l17, ($t21) ? $l17 : (-1.0), $t23, ($l6 + 312) & 0xFFFFFFFF, ($l2 + 756) & 0xFFFFFFFF);
B77:
$l8 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B93; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B93:
$l19 = ($l2 + 320) & 0xFFFFFFFF;
$l20 = ($l2 + 640) & 0xFFFFFFFF;
$l21 = ($l2 + 160) & 0xFFFFFFFF;
$l22 = ($l2 + 756) & 0xFFFFFFFF;
$l23 = ($l6 + 232) & 0xFFFFFFFF;
$l24 = (($l4 * 3152) & 0xFFFFFFFF);
$l25 = $l13;
$l26 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 4294967295))) { goto B142; }
$l9 = $l8;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B141; }
$t30 = namespace\__loadI32($l0 + 2640);
$l5 = (($l8 * 28) & 0xFFFFFFFF);
$l28 = (namespace\__loadI328U((($t30 + $l5) & 0xFFFFFFFF) + 26));
if ((($l28 !== 2))) { goto B148; }
$t33 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t33 ^ \PHP_INT_MIN)))) { goto B140; }
$t35 = namespace\__loadI32($l0 + 728);
F1251::run(($l6 + 112) & 0xFFFFFFFF, $l1, ($t35 + $l24) & 0xFFFFFFFF);
$l17 = (namespace\__loadF64($l6 + 136));
$l29 = (namespace\__loadF64($l6 + 128));
$l30 = (namespace\__loadF64($l6 + 120));
$l31 = (namespace\__loadF64($l6 + 112));
F526::run(($l6 + 24) & 0xFFFFFFFF, $l12, $l8);
$t40 = namespace\__loadI64($l0 + 736);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN)))) { goto B139; }
$t42 = namespace\__loadI64($l0 + 2648);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B138; }
$l18 = (namespace\__loadI64($l6 + 32));
$l8 = (namespace\__loadI32($l6 + 28));
$l28 = (namespace\__loadI32($l6 + 24));
$l32 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 20));
namespace\__storeI64($l6 + 176, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 168, $l18);
namespace\__storeI32($l6 + 164, $l8);
namespace\__storeI32($l6 + 160, $l28);
$t50 = namespace\__loadI32($l0 + 728);
F1252::run($l15, $l1, ($l6 + 160) & 0xFFFFFFFF, ($t50 + ((($l26 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l26, $l32, ($l6 + 312) & 0xFFFFFFFF, $l25, 0, $l31, $l30, $l29, $l17, $l22);
if ((((namespace\__loadI64($l6 + 176)) < 1))) { goto B115; }
$l8 = ($l6 + 160) & 0xFFFFFFFF;
goto B116;
B148:
F906::run(($l6 + 48) & 0xFFFFFFFF, $l12, $l8);
$l18 = (namespace\__loadI64($l6 + 64));
namespace\__storeI64($l6 + 296, $l18);
$l33 = (namespace\__loadI64($l6 + 56));
namespace\__storeI64($l6 + 288, $l33);
namespace\__storeI32($l6 + 284, (namespace\__loadI32($l6 + 52)));
$l32 = (namespace\__loadI32($l6 + 48));
namespace\__storeI32($l6 + 280, $l32);
if ((($l28 !== 1))) { goto B210; }
if (((((F1351::run(($l6 + 280) & 0xFFFFFFFF)) & 1) === 0))) { goto B209; }
B210:
if ((($l18 < 1))) { goto B115; }
$l8 = ($l6 + 280) & 0xFFFFFFFF;
goto B116;
B209:
F2166::run($l0, $l8, 1);
$l28 = 0;
$t61 = namespace\__loadI64($l0 + 2432);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN)))) { goto B224; }
$l28 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B224:
$t65 = namespace\__loadI64($l0 + 736);
if ((!(($l28 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B137; }
$l28 = ((namespace\__loadI32($l0 + 728)) + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l34 = (namespace\__loadI328U($l28 + 3059));
if ((($l34 === 20))) { goto B236; }
$t70 = namespace\__loadI328U($l28 + 3060);
$t71 = namespace\__loadI328U($l28 + 3111);
$t72 = namespace\__loadI328U($l28 + 3112);
if (((((F2167::run($l0, $l1, $l2, $l8, $t70, $t71, $t72, $l4, ($l6 + 312) & 0xFFFFFFFF)) & 1) === 0))) { goto B235; }
B236:
if ((($l18 < 1))) { goto B115; }
$l8 = ($l6 + 280) & 0xFFFFFFFF;
goto B116;
B235:
if (((F1269::run($l34)) & 1)) { goto B255; }
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = namespace\__add64((($l28) ? (((($l18 >> 56) & 255)) & 31) : $l33), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B133; }
$l28 = ($l28) ? (($l6 + 280) & 0xFFFFFFFF) : $l32;
$t79 = ($l27 & 0xFFFFFFFF);
if ($t79 === 0) { goto B264; } elseif ($t79 === 1) { goto B265; } else { goto B264; }
B265:
if ((((namespace\f21($l28, 1054279, 3)) === 0))) { goto B255; }
goto B133;
B264:
if (((namespace\f21($l28, 1054290, 2)))) { goto B133; }
B255:
$t84 = $l34;
if ($t84 === 0) { goto B131; } elseif ($t84 === 1) { goto B130; } elseif ($t84 === 2) { goto B132; } else { goto B130; }
B142:
$t85 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN)))) { goto B136; }
$l29 = (namespace\__loadF64($l2 + 152));
$l17 = ((namespace\__loadI328U($l2 + 192))) ? $l29 : (-1.0);
$l8 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
F917::run(($l6 + 8) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l6 + 8)) === 0))) { goto B294; }
$t93 = namespace\__loadF64($l21);
F1353::run($l0, $l1, $l15, $l3, $l7, 0, $t93, $l29, $l17, (int)((($l8 & 255) !== 0)), ($l6 + 312) & 0xFFFFFFFF, $l22);
if ((((namespace\__loadI64($l6 + 328)) >= 1))) { goto B293; }
goto B292;
B294:
if ((((namespace\__loadI64($l6 + 328)) < 1))) { goto B292; }
B293:
namespace\f64(($l6 + 312) & 0xFFFFFFFF);
B292:
$t98 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t98 ^ \PHP_INT_MIN)))) { goto B135; }
$t100 = namespace\__loadI32($l0 + 728);
$t101 = namespace\__loadF64($l21);
F1362::run($l15, $l14, ($t100 + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t101, $l17, (int)((($l8 & 255) !== 0)));
F1354::run($l0, $l11);
$l8 = (namespace\__loadI32($l0 + 4948));
$l5 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ((($l5 > $l8))) { goto B134; }
namespace\__storeI32($l0 + 4948, $l5);
goto B34;
B141:
namespace\f48(225391964, 112);
namespace\__trap();
B140:
namespace\f48(225391964, 125);
namespace\__trap();
B139:
namespace\f48(225391964, 143);
namespace\__trap();
B138:
namespace\f48(225391964, 151);
namespace\__trap();
B137:
namespace\f48(225391964, 199);
namespace\__trap();
B136:
namespace\f48(225391964, 569);
namespace\__trap();
B135:
namespace\f48(225391964, 608);
namespace\__trap();
B134:
namespace\f45(225391964, 626);
namespace\__trap();
B133:
$l28 = (F1295::run(($l6 + 280) & 0xFFFFFFFF));
if ((($l34 === 0))) { goto B131; }
if (((($l28 & 1) === 0))) { goto B131; }
if ((($l34 !== 2))) { goto B130; }
B132:
$l28 = (int)(($l18 < -6917529027641081856));
$l27 = namespace\__add64((($l28) ? (((($l18 >> 56) & 255)) & 31) : $l33), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B121; }
$l28 = ($l28) ? (($l6 + 280) & 0xFFFFFFFF) : $l32;
$t109 = ($l27 & 0xFFFFFFFF);
if ($t109 === 0) { goto B129; } elseif ($t109 === 1) { goto B128; } else { goto B129; }
B131:
if ((($l18 < 1))) { goto B367; }
namespace\f64(($l6 + 280) & 0xFFFFFFFF);
B367:
$l18 = (namespace\__loadI64($l0 + 736));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B125; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B124; }
$l28 = (namespace\__loadI32($l0 + 728));
$t115 = namespace\__loadF64($l2 + 160);
$t116 = namespace\__loadF64($l2 + 152);
$t117 = namespace\__loadI328U($l2 + 192);
$t118 = namespace\__loadI328U((($l28 + $l24) & 0xFFFFFFFF) + 3128);
F1362::run($l15, $l14, ($l28 + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $t115, ($t117) ? $t116 : (-1.0), $t118);
F2425::run($l0, $l15, $l14, $l26, $l25);
F1236::run($l0, $l1, $l2, $l4);
F2426::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
$l28 = (namespace\__loadI328U($l2 + 736));
$l26 = (namespace\__loadI328U($l2 + 195));
$l32 = $l21;
if (((((int)(((namespace\__loadF64($l2 + 640)) > (0.0)))) === 0))) { goto B393; }
$l32 = 0;
$t123 = namespace\__loadI64($l0 + 2432);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t123 ^ \PHP_INT_MIN)))) { goto B398; }
$l32 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B398:
$t127 = namespace\__loadI64($l0 + 736);
if ((!(($l32 ^ \PHP_INT_MIN) < ($t127 ^ \PHP_INT_MIN)))) { goto B123; }
$l32 = ((namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l32 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3119))) ? $l20 : $l21;
B393:
$l28 = $l28 | $l26;
namespace\__storeI64($l6 + 256, 0);
namespace\__storeI64($l6 + 264, 0);
namespace\__storeI64($l6 + 272, 0);
$l17 = (namespace\__loadF64($l2 + 632));
$l18 = (namespace\__loadI64($l2 + 376));
if (((((int)(($l18 === 0))) === 0))) { goto B127; }
$l29 = (namespace\__loadF64($l32));
$l30 = 0.0;
goto B126;
B130:
if ((($l18 < 1))) { goto B118; }
goto B119;
B129:
if ((((namespace\f21($l28, 1054290, 2)) === 0))) { goto B120; }
goto B121;
B128:
if (((namespace\f21($l28, 1054279, 3)))) { goto B121; }
if ((($l18 >= 1))) { goto B119; }
goto B118;
B127:
$t141 = namespace\__loadI64($l0 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN)))) { goto B122; }
$t143 = namespace\__loadF64($l2 + 128);
$t144 = namespace\__loadF64($l2 + 160);
$t145 = namespace\__loadI328U($l2 + 737);
$t146 = namespace\__loadF64($l2 + 520);
$t147 = namespace\__loadF64($l2 + 528);
$t149 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + $l24) & 0xFFFFFFFF) + 3128);
$t150 = namespace\__loadI32($l2 + 368);
F1288::run(($l6 + 208) & 0xFFFFFFFF, $l0, $l8, $l34, $t143, $t144, $l17, $t145, $t146, $t147, $l28, $t149, $t150, $l18);
$l18 = (namespace\__loadI64($l23));
namespace\__storeI64($l23, 0);
$l27 = (namespace\__loadI64($l23 + 8));
namespace\__storeI64($l23 + 8, 0);
$l33 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l23 + 16, 0);
namespace\__storeI64($l6 + 184, $l18);
namespace\__storeI64($l6 + 192, $l27);
namespace\__storeI64($l6 + 200, $l33);
namespace\__storeI64($l6 + 256, $l18);
namespace\__storeI64($l6 + 264, $l27);
namespace\__storeI64($l6 + 272, $l33);
$l17 = (namespace\__loadF64($l6 + 224));
$l30 = (namespace\__loadF64($l6 + 216));
$l29 = (namespace\__loadF64($l6 + 208));
B126:
namespace\__storeI64($l6 + 144, 0);
namespace\__storeI64($l6 + 152, 0);
$t157 = namespace\__loadF64($l2 + 152);
F2113::run($l0, $l1, $l8, $l29, $t157, ($l6 + 312) & 0xFFFFFFFF, 0, 0.0, ($l6 + 144) & 0xFFFFFFFF, ($l6 + 256) & 0xFFFFFFFF, $l19);
F2161::run($l0, $l1, $l2, $l8, $l34, $l28, $l30, $l17, $l29);
$l14 = (namespace\__loadI64($l2 + 352));
goto B117;
B125:
namespace\f48(225391964, 381);
namespace\__trap();
B124:
namespace\f48(225391964, 394);
namespace\__trap();
B123:
namespace\f48(225391964, 439);
namespace\__trap();
B122:
namespace\f48(225391964, 474);
namespace\__trap();
B121:
$t159 = namespace\__loadI64($l0 + 2648);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t159 ^ \PHP_INT_MIN)))) { goto B499; }
$t162 = namespace\__loadI328U((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 27);
$l28 = (F1232::run(($l6 + 280) & 0xFFFFFFFF, $t162));
if ((($l18 < 1))) { goto B507; }
namespace\f64(($l6 + 280) & 0xFFFFFFFF);
B507:
if (($l28 & 1)) { goto B118; }
if (((((F2170::run($l0, $l8, 0)) & 1) === 0))) { goto B118; }
F2425::run($l0, $l15, $l14, $l26, $l25);
F2171::run($l0, $l1, $l2, $l8, $l4, ($l6 + 312) & 0xFFFFFFFF);
F2426::run($l0, $l7, $l13, ($l6 + 308) & 0xFFFFFFFF, ($l6 + 307) & 0xFFFFFFFF, ($l6 + 306) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l2 + 352));
goto B117;
B499:
namespace\f48(225391964, 285);
namespace\__trap();
B120:
if ((($l18 < 1))) { goto B118; }
B119:
namespace\f64(($l6 + 280) & 0xFFFFFFFF);
B118:
$t170 = namespace\__loadI64($l0 + 736);
if (((($l16 ^ \PHP_INT_MIN) < ($t170 ^ \PHP_INT_MIN)))) { goto B532; }
namespace\f48(225391964, 335);
namespace\__trap();
B532:
$t172 = namespace\__loadF64($l2 + 160);
$l17 = (namespace\__loadF64($l2 + 152));
$t174 = namespace\__loadI328U($l2 + 192);
$t176 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + $l24) & 0xFFFFFFFF) + 3128);
F1350::run($l0, $l1, $l15, $l8, $l26, $t172, $l17, ($t174) ? $l17 : (-1.0), $t176, ($l6 + 312) & 0xFFFFFFFF, $l22);
B117:
$l8 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B548; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 8));
B548:
$l25 = (namespace\__loadI328U($l6 + 307));
$l26 = (namespace\__loadI32($l6 + 308));
continue 2;
B116:
namespace\f64($l8);
B115:
$l8 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { continue 1; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l5) & 0xFFFFFFFF) + 8));
continue 1;
}
break;
}
B76:
namespace\f48(225391964, 72);
namespace\__trap();
B49:
namespace\f48(225391964, 22);
namespace\__trap();
B34:
$__bloodpdfEngineG0 = ($l6 + 336) & 0xFFFFFFFF;
}
}
