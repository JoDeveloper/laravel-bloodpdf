<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F748 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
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
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l3 = ($__bloodpdfEngineG0 - 8976) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F421::run($l0);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l0 + 3056)) === 0))) { goto B33; }
if ((($l4 > 999))) { goto B33; }
F417::run($l0);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B33:
$l5 = (namespace\__loadI64($l0 + 2648));
$l6 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B47; }
$l7 = ($l0 + 2640) & 0xFFFFFFFF;
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B55; }
$t6 = namespace\__loadI64($l0 + 3192);
if (((($l6 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B55; }
$l4 = ((namespace\__loadI32($l7)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l4 + 600) & 0xFFFFFFFF))) !== 0))) { goto B55; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B54; }
if ((((namespace\__loadI64((($l4 + 744) & 0xFFFFFFFF))) !== 0))) { goto B55; }
if (((namespace\__loadI328U((($l4 + 916) & 0xFFFFFFFF))))) { goto B55; }
F422::run(($l3 + 5304) & 0xFFFFFFFF, $l7);
if (((namespace\__loadI328U($l3 + 5304)))) { goto B76; }
namespace\__copy($__bloodpdfEngineM, $l3, ($l3 + 5312) & 0xFFFFFFFF, 920);
goto B75;
B76:
F423::run($l3, ($l0 + 2320) & 0xFFFFFFFF, ($l0 + 1616) & 0xFFFFFFFF);
B75:
F424::run($l3);
$l5 = (namespace\__loadI64($l0 + 2648));
B55:
namespace\__storeI32($l0 + 3232, 0);
$t19 = namespace\__loadI32($l0 + 4344);
$l6 = (namespace\__loadI64($l0 + 4352));
$t21 = namespace\__loadI32($l2);
$l8 = (namespace\__loadI64($l2 + 8));
F420::run($l0, (($l6 === 0)) ? 1298688 : $t19, $l6, $l1, (($l8 === 0)) ? 1298688 : $t21, $l8, $l5);
if ((((namespace\__loadI64($l0 + 4544)) === 0))) { goto B46; }
$l9 = ($l0 + 4536) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, ($l3 + 1368) & 0xFFFFFFFF, 0, 128);
F434::run(($l3 + 1344) & 0xFFFFFFFF, ($l0 + 2488) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l3 + 1352));
$l5 = $l8;
$l10 = (namespace\__loadI32($l3 + 1344));
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B110; }
$t28 = namespace\__loadI64($l0 + 2744);
$l11 = (namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B115; }
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l3 + 1088, $l6);
namespace\__storeI64($l3 + 1080, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l3 + 1072, (namespace\__loadI64($l4)));
if ((($l6 > 0))) { goto B129; }
if ((($l6 !== -5764607523034234880))) { goto B128; }
B129:
namespace\f73(($l3 + 1072) & 0xFFFFFFFF);
B128:
$l11 = ((namespace\__loadI32((((((namespace\__loadI32($l0 + 2736)) + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF))) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B109; }
$t39 = namespace\__loadI32($l3 + 1072);
$t40 = namespace\__loadI32($l3 + 1076);
$t41 = namespace\__loadI64($l3 + 1080);
$t42 = namespace\__loadI64($l3 + 1088);
F381::run(($l3 + 1368) & 0xFFFFFFFF, $t39, $t40, $t41, $t42, $l11);
B115:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B110:
$t43 = namespace\__loadI64($l3 + 1360);
F435::run($l10, $l8, $t43);
$l10 = (namespace\__loadI32($l0 + 4536));
namespace\__storeI64($l9, 0);
$l8 = (namespace\__loadI64($l0 + 4544));
namespace\__storeI64($l9 + 8, 0);
$l12 = (namespace\__loadI64($l0 + 4552));
namespace\__storeI64($l9 + 16, 0);
$l13 = ($l0 + 2808) & 0xFFFFFFFF;
$l14 = ($l0 + 2616) & 0xFFFFFFFF;
$l15 = ($l0 + 1896) & 0xFFFFFFFF;
$l16 = ($l0 + 2144) & 0xFFFFFFFF;
$l17 = ($l0 + 1304) & 0xFFFFFFFF;
$l18 = ((($l3 + 1129) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = ($l3 + 928) & 0xFFFFFFFF;
$l20 = ((($l3 + 1497) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l3 + 7736) & 0xFFFFFFFF;
$l22 = ($l3 + 7608) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l8))) { goto B179; }
$l4 = ($l10 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l4 + 36));
$l11 = (namespace\__loadI32($l4 + 32));
$l23 = (namespace\__loadF64($l4 + 24));
$l24 = (namespace\__loadF64($l4 + 16));
$l25 = (namespace\__loadF64($l4 + 8));
$l26 = (namespace\__loadF64($l4));
$l6 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l5 = $l6;
if ((((namespace\__loadI64($l0 + 2864)) === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l3 + 944) & 0xFFFFFFFF, ($l3 + 1368) & 0xFFFFFFFF, 128);
F502::run(($l3 + 944) & 0xFFFFFFFF);
$l4 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B204; }
$l5 = (namespace\__loadI64($l0 + 2864));
namespace\__store24($l3 + 5304, 0, $l5, $l4);
F749::run(($l3 + 5304) & 0xFFFFFFFF, $l5, $l5, 2904265227);
$l4 = (namespace\__loadI32($l3 + 5304));
$l5 = (namespace\__loadI64($l3 + 5312));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l3 + 5320)), $l5, $l4);
B204:
if ((($l11 === 4294967295))) { goto B226; }
$t64 = namespace\__loadI64($l4 + 1128);
if (((($l11 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B225; }
B226:
F316::run(($l3 + 944) & 0xFFFFFFFF);
$l5 = $l6;
continue 1;
B225:
F750::run(($l3 + 5304) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, 0);
F316::run($l22);
namespace\__copy($__bloodpdfEngineM, $l22, ($l3 + 944) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1608) & 0xFFFFFFFF, ($l4 + 1512) & 0xFFFFFFFF, 128);
F751::run(($l3 + 1608) & 0xFFFFFFFF);
F752::run($l21);
namespace\__copy($__bloodpdfEngineM, $l21, ($l3 + 1608) & 0xFFFFFFFF, 128);
namespace\__storeI64($l3 + 5280, 0);
namespace\__storeI64($l3 + 5288, 0);
namespace\__storeI64($l3 + 5296, 0);
F753::run(($l3 + 5304) & 0xFFFFFFFF, $l1, $l11, $l24, $l23, 1244976, 0, 0.0, ($l3 + 5280) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1608) & 0xFFFFFFFF, ($l3 + 5304) & 0xFFFFFFFF, 3672);
F754::run(($l3 + 1608) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, $l1);
$l27 = (namespace\__loadI64($l3 + 5296));
$l11 = (namespace\__loadI32($l3 + 5280));
$l5 = (namespace\__loadI64($l3 + 5288));
if ((($l5 === 0))) { goto B254; }
namespace\__copy($__bloodpdfEngineM, $l20, $l11, 104);
$l28 = (namespace\__loadI64(0 + 1298456));
$l29 = $l28 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l28 & -4294967296));
if ((($l27 === 0))) { goto B178; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l11 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B270; }
$l5 = 0;
goto B178;
B270:
$t73 = namespace\__loadI32($l4);
$t74 = namespace\__loadI64($l4 + 8);
$t75 = namespace\__loadI64($l4 + 16);
namespace\f473($t73, $t74, $t75);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
B254:
$l5 = (namespace\__loadI64(0 + 1298456));
$l29 = $l5 & 4294967295;
namespace\__storeI64(0 + 1298456, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l5 & -4294967296));
namespace\f153($l11, 0, $l27);
namespace\__storeI6432(0 + 1298456, $l5);
$l5 = $l6;
continue 1;
B179:
F316::run(($l3 + 1368) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64(0 + 1298456));
$l5 = $l6 & 4294967295;
$l6 = ((($l5 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)))) | ($l6 & -4294967296);
namespace\__storeI64(0 + 1298456, $l6);
if ((($l12 === 0))) { goto B300; }
namespace\f85($l10);
$l6 = (namespace\__loadI64(0 + 1298456));
B300:
namespace\__storeI64(0 + 1298456, ($l6 & -4294967296) | $l5);
goto B46;
B178:
namespace\f153($l11, $l5, $l27);
namespace\__storeI6432(0 + 1298456, $l29);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1129) & 0xFFFFFFFF, ($l3 + 1497) & 0xFFFFFFFF, 111);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1240) & 0xFFFFFFFF, $l18, 104);
$t80 = namespace\__loadI64($l0 + 2960);
$l5 = $l9;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t80 ^ \PHP_INT_MIN)))) { goto B315; }
$t82 = namespace\__loadI32($l0 + 2952);
$l4 = (($l9 * 248) & 0xFFFFFFFF);
$t83 = namespace\__loadF64((((($t82 + $l4) & 0xFFFFFFFF) + 184) & 0xFFFFFFFF));
$t84 = namespace\__loadF64($l3 + 1240);
$t85 = namespace\__loadF64($l3 + 1248);
F556::run(($l3 + 1240) & 0xFFFFFFFF, ($l26 + $t83) - $t84, $l25 - $t85, $l15, $l14);
F452::run($l13, 0);
$l29 = (namespace\__loadI64($l0 + 2624));
$l28 = (namespace\__loadI64($l0 + 2112));
$t88 = namespace\__loadI64($l0 + 2648);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t88 ^ \PHP_INT_MIN)))) { goto B332; }
$t90 = namespace\__loadI32($l7);
F755::run(($l3 + 1096) & 0xFFFFFFFF, ($t90 + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF);
goto B331;
B332:
namespace\__storeI64($l3 + 1104, 0);
namespace\__storeI64($l3 + 1096, 0);
namespace\__storeI64($l3 + 1120, -4616189618054758400);
namespace\__storeI64($l3 + 1112, -4616189618054758400);
B331:
$t91 = namespace\__loadI32($l2);
$l27 = (namespace\__loadI64($l2 + 8));
F756::run($l13, ($l3 + 1240) & 0xFFFFFFFF, $l17, $l16, $l15, $l14, $l1, (($l27 === 0)) ? 1298688 : $t91, $l27, ($l3 + 1096) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l0 + 2888));
if ((($l27 === 0))) { goto B349; }
$t95 = namespace\__loadI64($l0 + 2960);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B314; }
$l11 = (namespace\__loadI32($l0 + 2880));
$l9 = ((namespace\__loadI32($l0 + 2952)) + $l4) & 0xFFFFFFFF;
$l23 = (namespace\__loadF64($l9 + 176));
$l24 = (namespace\__loadF64($l9 + 168));
$l9 = (namespace\__loadI328U($l0 + 3260));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B367; }
namespace\__store24($l3 + 5304, 0, $l27, $l11);
F757::run(($l3 + 5304) & 0xFFFFFFFF, $l27, $l27, 2904265227);
$l11 = (namespace\__loadI32($l3 + 5304));
$l27 = (namespace\__loadI64($l3 + 5312));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l3 + 5320)), $l27, $l11);
B367:
$l11 = (F758::run($l0, $l11, $l24, $l23, $l13, $l1, $l9));
$l27 = (namespace\__loadI64($l0 + 2960));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B175; }
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI32($l3 + 920, $l11);
$l11 = (namespace\__loadI32($l0 + 2952));
if ((((namespace\__loadI64($l0 + 2968)) !== 0))) { goto B397; }
namespace\__store24($l3 + 5304, 0, $l27, $l11);
F759::run(($l3 + 5304) & 0xFFFFFFFF, $l27, $l27, 2904265227);
$l11 = (namespace\__loadI32($l3 + 5304));
$l5 = (namespace\__loadI64($l3 + 5312));
namespace\__store24($l0 + 2952, (namespace\__loadI64($l3 + 5320)), $l5, $l11);
B397:
F760::run(((($l11 + $l4) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF, ($l3 + 920) & 0xFFFFFFFF);
B349:
F761::run($l15, $l28);
F458::run($l14, $l29);
$l5 = $l6;
continue 1;
B315:
$t116 = namespace\__loadI32($l3 + 1272);
$t117 = namespace\__loadI64($l3 + 1280);
$t118 = namespace\__loadI64($l3 + 1288);
namespace\f473($t116, $t117, $t118);
$l5 = $l6;
continue 1;
B314:
break;
}
namespace\f48(1452132613, 199);
namespace\__trap();
B175:
namespace\f48(1452132613, 224);
namespace\__trap();
B109:
namespace\f45(1452132613, 30);
namespace\__trap();
B54:
namespace\f48(1229170683, 64);
namespace\__trap();
B47:
namespace\f45(1229170683, 31);
namespace\__trap();
B46:
$l4 = ($l0 + 4344) & 0xFFFFFFFF;
$t119 = namespace\__loadI32($l0 + 2856);
$t120 = namespace\__loadI64($l0 + 2864);
$t121 = namespace\__loadI64($l0 + 2872);
F427::run($t119, $t120, $t121);
namespace\__zero24($l0 + 2856);
if ((((namespace\__loadI64($l0 + 3080)) !== 0))) { goto B455; }
if (((namespace\__loadI328U($l0 + 3264)) & 255)) { goto B455; }
F437::run(($l3 + 5304) & 0xFFFFFFFF);
$l11 = ($l0 + 1304) & 0xFFFFFFFF;
F438::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 5304) & 0xFFFFFFFF, 312);
F439::run(($l3 + 5304) & 0xFFFFFFFF);
$l11 = ($l0 + 2144) & 0xFFFFFFFF;
F440::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 5304) & 0xFFFFFFFF, 176);
F441::run(($l3 + 5304) & 0xFFFFFFFF);
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
F442::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 5304) & 0xFFFFFFFF, 248);
$t126 = namespace\__loadI32($l0 + 2616);
$t127 = namespace\__loadI64($l0 + 2624);
$t128 = namespace\__loadI64($l0 + 2632);
F331::run($t126, $t127, $t128);
namespace\__zero24($l0 + 2616);
B455:
$t129 = namespace\__loadI32($l0 + 2640);
$t130 = namespace\__loadI64($l0 + 2648);
$t131 = namespace\__loadI64($l0 + 2656);
F447::run($t129, $t130, $t131);
namespace\__zero24($l7);
$t132 = namespace\__loadI32($l0 + 4368);
$t133 = namespace\__loadI64($l0 + 4376);
$t134 = namespace\__loadI64($l0 + 4384);
namespace\f153($t132, $t133, $t134);
namespace\__zero24($l0 + 4368);
$t135 = namespace\__loadI32($l0 + 4392);
$t136 = namespace\__loadI64($l0 + 4400);
$t137 = namespace\__loadI64($l0 + 4408);
namespace\f153($t135, $t136, $t137);
namespace\__zero24($l0 + 4392);
$t138 = namespace\__loadI32($l0 + 4344);
$t139 = namespace\__loadI64($l0 + 4352);
$t140 = namespace\__loadI64($l0 + 4360);
namespace\f153($t138, $t139, $t140);
namespace\__zero24($l4);
$__bloodpdfEngineG0 = ($l3 + 8976) & 0xFFFFFFFF;
}
}
