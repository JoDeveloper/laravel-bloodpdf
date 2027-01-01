<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F737 {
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
$l3 = ($__bloodpdfEngineG0 - 11040) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F470::run($l0);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((namespace\__loadI64($l0 + 3056)) === 0))) { goto B33; }
if (((namespace\__loadI328U($l0 + 3271)) & 1)) { goto B33; }
if ((($l4 > 999))) { goto B33; }
F467::run($l0);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B33:
$l5 = (namespace\__loadI64($l0 + 2648));
$l6 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B50; }
$l7 = ($l0 + 2640) & 0xFFFFFFFF;
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B58; }
$t8 = namespace\__loadI64($l0 + 3192);
if (((($l6 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B58; }
$l4 = ((namespace\__loadI32($l7)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l4 + 600) & 0xFFFFFFFF))) !== 0))) { goto B58; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B57; }
if ((((namespace\__loadI64((($l4 + 744) & 0xFFFFFFFF))) !== 0))) { goto B58; }
if (((namespace\__loadI328U((($l4 + 916) & 0xFFFFFFFF))))) { goto B58; }
F471::run(($l3 + 6336) & 0xFFFFFFFF, $l7);
if (((namespace\__loadI328U($l3 + 6336)))) { goto B79; }
namespace\__copy($__bloodpdfEngineM, $l3, ($l3 + 6344) & 0xFFFFFFFF, 920);
goto B78;
B79:
F472::run($l3, ($l0 + 2320) & 0xFFFFFFFF, ($l0 + 1616) & 0xFFFFFFFF);
B78:
F473::run($l3);
$l5 = (namespace\__loadI64($l0 + 2648));
B58:
namespace\__storeI32($l0 + 3248, 0);
$t21 = namespace\__loadI32($l0 + 4360);
$l6 = (namespace\__loadI64($l0 + 4368));
$t23 = namespace\__loadI32($l2);
$l8 = (namespace\__loadI64($l2 + 8));
F469::run($l0, (($l6 === 0)) ? 1299392 : $t21, $l6, $l1, (($l8 === 0)) ? 1299392 : $t23, $l8, $l5);
if ((((namespace\__loadI64($l0 + 4560)) === 0))) { goto B49; }
$l9 = ($l0 + 4552) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, ($l3 + 1368) & 0xFFFFFFFF, 0, 128);
F397::run(($l3 + 1344) & 0xFFFFFFFF, ($l0 + 2488) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l3 + 1352));
$l5 = $l8;
$l10 = (namespace\__loadI32($l3 + 1344));
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B113; }
$t30 = namespace\__loadI64($l0 + 2744);
$l11 = (namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B118; }
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l3 + 1088, $l6);
namespace\__storeI64($l3 + 1080, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l3 + 1072, (namespace\__loadI64($l4)));
if ((($l6 > 0))) { goto B132; }
if ((($l6 !== -5764607523034234880))) { goto B131; }
B132:
namespace\f73(($l3 + 1072) & 0xFFFFFFFF);
B131:
$l11 = ((namespace\__loadI32((((((namespace\__loadI32($l0 + 2736)) + (($l11 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF))) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B112; }
$t41 = namespace\__loadI32($l3 + 1072);
$t42 = namespace\__loadI32($l3 + 1076);
$t43 = namespace\__loadI64($l3 + 1080);
$t44 = namespace\__loadI64($l3 + 1088);
F363::run(($l3 + 1368) & 0xFFFFFFFF, $t41, $t42, $t43, $t44, $l11);
B118:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B113:
$t45 = namespace\__loadI64($l3 + 1360);
F398::run($l10, $l8, $t45);
$l10 = (namespace\__loadI32($l0 + 4552));
namespace\__storeI64($l9, 0);
$l8 = (namespace\__loadI64($l0 + 4560));
namespace\__storeI64($l9 + 8, 0);
$l12 = (namespace\__loadI64($l0 + 4568));
namespace\__storeI64($l9 + 16, 0);
$l13 = ($l0 + 2808) & 0xFFFFFFFF;
$l14 = ($l0 + 2616) & 0xFFFFFFFF;
$l15 = ($l0 + 1896) & 0xFFFFFFFF;
$l16 = ($l0 + 2144) & 0xFFFFFFFF;
$l17 = ($l0 + 1304) & 0xFFFFFFFF;
$l18 = ((($l3 + 1129) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l19 = ($l3 + 928) & 0xFFFFFFFF;
$l20 = ((($l3 + 1497) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l21 = ($l3 + 9792) & 0xFFFFFFFF;
$l22 = ($l3 + 9664) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l8))) { goto B182; }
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
F396::run(($l3 + 944) & 0xFFFFFFFF);
$l4 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B207; }
$l5 = (namespace\__loadI64($l0 + 2864));
namespace\__store24($l3 + 6336, 0, $l5, $l4);
F738::run(($l3 + 6336) & 0xFFFFFFFF, $l5, $l5, 2904265227);
$l4 = (namespace\__loadI32($l3 + 6336));
$l5 = (namespace\__loadI64($l3 + 6344));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l3 + 6352)), $l5, $l4);
B207:
if ((($l11 === 4294967295))) { goto B229; }
$t66 = namespace\__loadI64($l4 + 1128);
if (((($l11 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN)))) { goto B228; }
B229:
F297::run(($l3 + 944) & 0xFFFFFFFF);
$l5 = $l6;
continue 1;
B228:
F739::run(($l3 + 6336) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, 0);
F297::run($l22);
namespace\__copy($__bloodpdfEngineM, $l22, ($l3 + 944) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1608) & 0xFFFFFFFF, ($l4 + 1512) & 0xFFFFFFFF, 128);
F740::run(($l3 + 1608) & 0xFFFFFFFF);
F741::run($l21);
namespace\__copy($__bloodpdfEngineM, $l21, ($l3 + 1608) & 0xFFFFFFFF, 128);
namespace\__storeI64($l3 + 6312, 0);
namespace\__storeI64($l3 + 6320, 0);
namespace\__storeI64($l3 + 6328, 0);
F742::run(($l3 + 6336) & 0xFFFFFFFF, $l1, $l11, $l24, $l23, 1245680, 0, 0.0, ($l3 + 6312) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1608) & 0xFFFFFFFF, ($l3 + 6336) & 0xFFFFFFFF, 4704);
F743::run(($l3 + 1608) & 0xFFFFFFFF, $l4, $l17, $l16, $l15, $l14, $l2, $l1);
$l27 = (namespace\__loadI64($l3 + 6328));
$l11 = (namespace\__loadI32($l3 + 6312));
$l5 = (namespace\__loadI64($l3 + 6320));
if ((($l5 === 0))) { goto B257; }
namespace\__copy($__bloodpdfEngineM, $l20, $l11, 104);
$l28 = (namespace\__loadI64(0 + 1299160));
$l29 = $l28 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l28 & -4294967296));
if ((($l27 === 0))) { goto B181; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l11 + 136) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l5 === 0))) === 0))) { goto B273; }
$l5 = 0;
goto B181;
B273:
$t75 = namespace\__loadI32($l4);
$t76 = namespace\__loadI64($l4 + 8);
$t77 = namespace\__loadI64($l4 + 16);
namespace\f456($t75, $t76, $t77);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
B257:
$l5 = (namespace\__loadI64(0 + 1299160));
$l29 = $l5 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l5 & -4294967296));
namespace\f154($l11, 0, $l27);
namespace\__storeI6432(0 + 1299160, $l5);
$l5 = $l6;
continue 1;
B182:
F297::run(($l3 + 1368) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64(0 + 1299160));
$l5 = $l6 & 4294967295;
$l6 = ((($l5 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)))) | ($l6 & -4294967296);
namespace\__storeI64(0 + 1299160, $l6);
if ((($l12 === 0))) { goto B303; }
namespace\f85($l10);
$l6 = (namespace\__loadI64(0 + 1299160));
B303:
namespace\__storeI64(0 + 1299160, ($l6 & -4294967296) | $l5);
goto B49;
B181:
namespace\f154($l11, $l5, $l27);
namespace\__storeI6432(0 + 1299160, $l29);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1129) & 0xFFFFFFFF, ($l3 + 1497) & 0xFFFFFFFF, 111);
namespace\__copy($__bloodpdfEngineM, ($l3 + 1240) & 0xFFFFFFFF, $l18, 104);
$t82 = namespace\__loadI64($l0 + 2960);
$l5 = $l9;
if ((!(($l5 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN)))) { goto B318; }
$t84 = namespace\__loadI32($l0 + 2952);
$l4 = (($l9 * 248) & 0xFFFFFFFF);
$t85 = namespace\__loadF64((((($t84 + $l4) & 0xFFFFFFFF) + 184) & 0xFFFFFFFF));
$t86 = namespace\__loadF64($l3 + 1240);
$t87 = namespace\__loadF64($l3 + 1248);
F598::run(($l3 + 1240) & 0xFFFFFFFF, ($l26 + $t85) - $t86, $l25 - $t87, $l15, $l14);
F498::run($l13, 0);
$l29 = (namespace\__loadI64($l0 + 2624));
$l28 = (namespace\__loadI64($l0 + 2112));
$t90 = namespace\__loadI64($l0 + 2648);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN)))) { goto B335; }
$t92 = namespace\__loadI32($l7);
F744::run(($l3 + 1096) & 0xFFFFFFFF, ($t92 + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF);
goto B334;
B335:
namespace\__storeI64($l3 + 1104, 0);
namespace\__storeI64($l3 + 1096, 0);
namespace\__storeI64($l3 + 1120, -4616189618054758400);
namespace\__storeI64($l3 + 1112, -4616189618054758400);
B334:
$t93 = namespace\__loadI32($l2);
$l27 = (namespace\__loadI64($l2 + 8));
F745::run($l13, ($l3 + 1240) & 0xFFFFFFFF, $l17, $l16, $l15, $l14, $l1, (($l27 === 0)) ? 1299392 : $t93, $l27, ($l3 + 1096) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l0 + 2888));
if ((($l27 === 0))) { goto B352; }
$t97 = namespace\__loadI64($l0 + 2960);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t97 ^ \PHP_INT_MIN)))) { goto B317; }
$l11 = (namespace\__loadI32($l0 + 2880));
$l9 = ((namespace\__loadI32($l0 + 2952)) + $l4) & 0xFFFFFFFF;
$l23 = (namespace\__loadF64($l9 + 176));
$l24 = (namespace\__loadF64($l9 + 168));
$l9 = (namespace\__loadI328U($l0 + 3277));
if ((((namespace\__loadI64($l0 + 2896)) !== 0))) { goto B370; }
namespace\__store24($l3 + 6336, 0, $l27, $l11);
F746::run(($l3 + 6336) & 0xFFFFFFFF, $l27, $l27, 2904265227);
$l11 = (namespace\__loadI32($l3 + 6336));
$l27 = (namespace\__loadI64($l3 + 6344));
namespace\__store24($l0 + 2880, (namespace\__loadI64($l3 + 6352)), $l27, $l11);
B370:
$l11 = (F747::run($l0, $l11, $l24, $l23, $l13, $l1, $l9));
$l27 = (namespace\__loadI64($l0 + 2960));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B178; }
namespace\__storeI64($l19, 0);
namespace\__storeI64($l19 + 8, 0);
namespace\__storeI32($l3 + 920, $l11);
$l11 = (namespace\__loadI32($l0 + 2952));
if ((((namespace\__loadI64($l0 + 2968)) !== 0))) { goto B400; }
namespace\__store24($l3 + 6336, 0, $l27, $l11);
F748::run(($l3 + 6336) & 0xFFFFFFFF, $l27, $l27, 2904265227);
$l11 = (namespace\__loadI32($l3 + 6336));
$l5 = (namespace\__loadI64($l3 + 6344));
namespace\__store24($l0 + 2952, (namespace\__loadI64($l3 + 6352)), $l5, $l11);
B400:
F749::run(((($l11 + $l4) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF, ($l3 + 920) & 0xFFFFFFFF);
B352:
F750::run($l15, $l28);
F504::run($l14, $l29);
$l5 = $l6;
continue 1;
B318:
$t118 = namespace\__loadI32($l3 + 1272);
$t119 = namespace\__loadI64($l3 + 1280);
$t120 = namespace\__loadI64($l3 + 1288);
namespace\f456($t118, $t119, $t120);
$l5 = $l6;
continue 1;
B317:
break;
}
namespace\f48(1452132613, 199);
namespace\__trap();
B178:
namespace\f48(1452132613, 224);
namespace\__trap();
B112:
namespace\f45(1452132613, 30);
namespace\__trap();
B57:
namespace\f48(1229170683, 69);
namespace\__trap();
B50:
namespace\f45(1229170683, 36);
namespace\__trap();
B49:
$l4 = ($l0 + 4360) & 0xFFFFFFFF;
$t121 = namespace\__loadI32($l0 + 2856);
$t122 = namespace\__loadI64($l0 + 2864);
$t123 = namespace\__loadI64($l0 + 2872);
F476::run($t121, $t122, $t123);
namespace\__zero24($l0 + 2856);
if ((((namespace\__loadI64($l0 + 3080)) !== 0))) { goto B458; }
if (((namespace\__loadI328U($l0 + 3280)) & 255)) { goto B458; }
F486::run(($l3 + 6336) & 0xFFFFFFFF);
$l11 = ($l0 + 1304) & 0xFFFFFFFF;
F487::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 6336) & 0xFFFFFFFF, 312);
F488::run(($l3 + 6336) & 0xFFFFFFFF);
$l11 = ($l0 + 2144) & 0xFFFFFFFF;
F489::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 6336) & 0xFFFFFFFF, 176);
F490::run(($l3 + 6336) & 0xFFFFFFFF);
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
F491::run($l11);
namespace\__copy($__bloodpdfEngineM, $l11, ($l3 + 6336) & 0xFFFFFFFF, 248);
$t128 = namespace\__loadI32($l0 + 2616);
$t129 = namespace\__loadI64($l0 + 2624);
$t130 = namespace\__loadI64($l0 + 2632);
F312::run($t128, $t129, $t130);
namespace\__zero24($l0 + 2616);
B458:
$t131 = namespace\__loadI32($l0 + 2640);
$t132 = namespace\__loadI64($l0 + 2648);
$t133 = namespace\__loadI64($l0 + 2656);
F495::run($t131, $t132, $t133);
namespace\__zero24($l7);
$t134 = namespace\__loadI32($l0 + 4384);
$t135 = namespace\__loadI64($l0 + 4392);
$t136 = namespace\__loadI64($l0 + 4400);
namespace\f154($t134, $t135, $t136);
namespace\__zero24($l0 + 4384);
$t137 = namespace\__loadI32($l0 + 4408);
$t138 = namespace\__loadI64($l0 + 4416);
$t139 = namespace\__loadI64($l0 + 4424);
namespace\f154($t137, $t138, $t139);
namespace\__zero24($l0 + 4408);
$t140 = namespace\__loadI32($l0 + 4360);
$t141 = namespace\__loadI64($l0 + 4368);
$t142 = namespace\__loadI64($l0 + 4376);
namespace\f154($t140, $t141, $t142);
namespace\__zero24($l4);
$__bloodpdfEngineG0 = ($l3 + 11040) & 0xFFFFFFFF;
}
}
