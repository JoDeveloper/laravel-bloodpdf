<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1144 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0.0;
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
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 9776) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((((namespace\__loadI64($l0 + 2864)) === 0))) { goto B46; }
$l5 = 0;
$l6 = (namespace\__loadI64($l0 + 4696));
$l7 = (namespace\__loadI32($l0 + 2856));
$t4 = namespace\__loadI64($l7 + 2560);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B46; }
$l5 = (namespace\__loadI64((((((namespace\__loadI32($l7 + 2552)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF)));
B46:
$l8 = ($l0 + 2616) & 0xFFFFFFFF;
$l9 = ($l0 + 1896) & 0xFFFFFFFF;
$l10 = ($l0 + 2144) & 0xFFFFFFFF;
$l11 = ($l0 + 1304) & 0xFFFFFFFF;
$l12 = ($l0 + 4748) & 0xFFFFFFFF;
$l13 = ($l0 + 4744) & 0xFFFFFFFF;
$l14 = ($l0 + 4740) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B75; }
if (((namespace\__loadI328U($l0 + 3271)))) { goto B78; }
if ((((namespace\__loadI64($l1 + 8)) === 0))) { goto B83; }
$l6 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
$l16 = (namespace\__loadI64($l1 + 8));
namespace\__storeI64($l1 + 8, 0);
$l17 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l4 + 24, $l17);
namespace\__storeI64($l4 + 16, $l16);
namespace\__storeI64($l4 + 8, $l6);
goto B82;
B83:
$l6 = (namespace\__loadI64($l0 + 4688));
$l7 = (namespace\__loadI328U($l0 + 4756));
$l18 = (namespace\__loadI328U($l0 + 3270));
$l19 = (namespace\f464($l0));
$t20 = namespace\__loadI64($l0 + 4696);
$t21 = namespace\__loadF64($l0 + 4616);
$t22 = namespace\__loadF64($l0 + 4640);
F1138::run(($l4 + 8) & 0xFFFFFFFF, $l0, $t20, $l15, $l19, $t21, $t22, ((int)(($l6 !== 0))) | (($l18 | $l7) ^ 1), $l2, $l3);
B82:
$l20 = (namespace\__loadI64($l4 + 24));
$l21 = (namespace\__loadI32($l4 + 8));
$l22 = (namespace\__loadI64($l4 + 16));
if ((($l22 !== 0))) { goto B118; }
namespace\f154($l21, 0, $l20);
$t27 = namespace\__loadI32($l1);
$t28 = namespace\__loadI64($l1 + 8);
$t29 = namespace\__loadI64($l1 + 16);
namespace\f154($t27, $t28, $t29);
$t30 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$t32 = F1143::run($l0, $l2, (($l6 === 0)) ? 1299392 : $t30, $l6);
goto B74;
B118:
$t33 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$l23 = (F1143::run($l0, $l2, (($l6 === 0)) ? 1299392 : $t33, $l6));
$l24 = ($l23 ^ 4294967295) & 1;
$l25 = (\is_int($v64 = $l22 + $l15) ? $v64 : namespace\__add64($l22, $l15));
$l26 = 0;
$l27 = 0;
$l28 = $l22;
$l29 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l27 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B73; }
if (((namespace\__loadI328U($l0 + 3271)) & 1)) { goto B73; }
$l30 = (\is_int($v64 = $l27 + $l15) ? $v64 : namespace\__add64($l27, $l15));
if (((((int)(((namespace\__loadI64($l0 + 2864)) === 0))) === 0))) { goto B154; }
$l31 = 1;
goto B153;
B154:
$t41 = namespace\__loadI32($l0 + 2856);
$t42 = namespace\__loadI64($l0 + 4696);
$l31 = (F1137::run($t41, $t42, $l30));
B153:
$l6 = (\is_int($v64 = $l22 - $l27) ? $v64 : namespace\__sub64($l22, $l27));
$l32 = ((($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l6 : $l31;
$l33 = ((($l31 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l31 : $l29;
$l18 = ($l21 + 40) & 0xFFFFFFFF;
$l19 = 0.0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ($l18 + (namespace\__mul32((($l26 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l16;
if ((($l33 === $l6))) { goto B185; }
if ((!namespace\__ltu64(((\is_int($v64 = $l27 + $l6) ? $v64 : namespace\__add64($l27, $l6))), $l28))) { goto B181; }
$l34 = (namespace\__loadF64((($l7 + 4294967280) & 0xFFFFFFFF)));
if ((($l34 > (0.0)))) { goto B193; }
$l16 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l17 = (namespace\__loadI64($l7));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
if ((($l17 === 0))) { continue 1; }
B193:
break;
}
$l16 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t50 = namespace\__loadF64($l0 + 4616);
$l19 = ($l19 + $l34) + $t50;
continue 1;
B185:
break;
}
$l6 = (\is_int($v64 = $l32 + $l27) ? $v64 : namespace\__add64($l32, $l27));
$l7 = ((($l21 + (namespace\__mul32((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B216; }
$t52 = F451::run($l0);
if (((((int)(($l19 <= ($t52 + (0.02))))) === 0))) { goto B216; }
$l16 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B180; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B179; }
$l17 = (namespace\__loadI64($l0 + 1568));
$l18 = (namespace\__loadI32((((($l21 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF)));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B178; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B177; }
$l35 = (namespace\__loadI32($l7));
if ((!(($l35 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B176; }
$l36 = (namespace\__loadI32($l0 + 1560));
if (((((namespace\__loadI328U((((($l36 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF))) & 255) === 2))) { goto B241; }
if ((((namespace\__loadI328U((((($l36 + ((($l35 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF))) !== 2))) { goto B216; }
B241:
$l34 = (namespace\__loadF64((($l7 + 4294967236) & 0xFFFFFFFF)));
if ((($l34 > (0.0)))) { goto B252; }
if ((((namespace\__loadI64((($l7 + 4294967252) & 0xFFFFFFFF))) === 0))) { goto B251; }
B252:
$t71 = namespace\__loadF64($l0 + 4616);
$l19 = ($l19 + $l34) + $t71;
B251:
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B216:
if ((!(($l27 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B175; }
F679::run(($l4 + 5072) & 0xFFFFFFFF, 10, 0);
if ((($l20 !== 0))) { goto B272; }
namespace\__store24($l4 + 240, 0, $l28, $l21);
namespace\f519(($l4 + 240) & 0xFFFFFFFF, $l28, $l28, 2528185329);
$l20 = (namespace\__loadI64($l4 + 256));
$l28 = (namespace\__loadI64($l4 + 248));
$l21 = (namespace\__loadI32($l4 + 240));
B272:
$l7 = ($l21 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, $l7, 104);
namespace\__copy($__bloodpdfEngineM, $l7, ($l4 + 5072) & 0xFFFFFFFF, 104);
namespace\__copy($__bloodpdfEngineM, ($l4 + 136) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF, 104);
F1142::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l12, $l14, $l13);
$t77 = namespace\__loadI64($l0 + 1568);
$l7 = (namespace\__loadI32($l4 + 220));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t77 ^ \PHP_INT_MIN)))) { goto B174; }
$l7 = ((namespace\__loadI32($l0 + 1560)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l37 = (namespace\__loadI328U($l7 + 3083));
$l36 = (namespace\__loadI328U($l7 + 3082));
$l7 = (F466::run($l36));
$l34 = (namespace\__loadF64($l4 + 160));
$l18 = (int)(($l34 <= (0.0)));
$l35 = (int)(((namespace\__loadI64($l4 + 176)) === 0));
if (((((int)(($l19 > (0.0)))) === 0))) { goto B173; }
$t87 = F451::run($l0);
if (((((int)(($l19 <= ($t87 + (0.02))))) === 0))) { goto B173; }
goto B172;
B181:
namespace\f48(1264092664, 140);
namespace\__trap();
B180:
namespace\f45(1264092664, 198);
namespace\__trap();
B179:
namespace\f48(1264092664, 195);
namespace\__trap();
B178:
namespace\f48(1264092664, 188);
namespace\__trap();
B177:
namespace\f48(1264092664, 209);
namespace\__trap();
B176:
namespace\f48(1264092664, 202);
namespace\__trap();
B175:
namespace\f48(1264092664, 263);
namespace\__trap();
B174:
namespace\f48(1264092664, 283);
namespace\__trap();
B173:
$t89 = namespace\__loadF64($l0 + 4616);
$l19 = $l34 + $t89;
B172:
$l18 = $l18 & $l35;
$l34 = 0.0;
if ((((namespace\__loadI328U($l0 + 3268)) !== 1))) { goto B346; }
if ((((namespace\__loadF64($l0 + 4640)) != (0.0)))) { goto B346; }
$l34 = 0.0;
if (((((int)(((namespace\f464($l0)) > (0.0)))) === 0))) { goto B346; }
$l34 = (namespace\__loadF64($l0 + 4616));
B346:
$l35 = $l7;
if (($l18)) { goto B361; }
$l35 = $l7;
$t98 = namespace\__loadF64($l0 + 4640);
$t99 = namespace\f464($l0);
if ((((($l19 - $l34) + $t98) <= ($t99 + (0.02))))) { goto B361; }
$l35 = 1;
B361:
if (((($l35 & 1) === 0))) { goto B384; }
$l6 = (namespace\__loadI64($l0 + 4688));
$l38 = (int)(($l6 !== 0));
$t103 = namespace\__loadI328U($l0 + 3270);
$t104 = namespace\__loadI328U($l0 + 4756);
if ((((($l38 | (($t103 | $t104) ^ 1)) & 1) === 0))) { goto B384; }
$l35 = 0;
if ((((namespace\__loadI328U($l0 + 4752)) !== 1))) { goto B395; }
$t108 = namespace\__loadF64($l0 + 4624);
$l35 = $l38 | ((int)(($t108 > (0.0))));
B395:
$t109 = namespace\__loadI328U($l0 + 4754);
F813::run($l0, ($l4 + 136) & 0xFFFFFFFF, $t109, $l6, $l35);
$t110 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$l7 = (F1155::run($l0, ($l7 & 1) ? $l36 : 0, $l35, $l24, ($l23 & 1) ? 0 : $l30, $l2, (($l6 === 0)) ? 1299392 : $t110, $l6));
namespace\__storeI328($l0 + 4756, 1);
if (((($l7 & 1) === 0))) { goto B384; }
if ((((1 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B377; }
if ((namespace\__ltu64(((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1))), $l22))) { goto B377; }
$l16 = (namespace\__loadI64($l0 + 2864));
if ((($l16 === 0))) { goto B383; }
$l6 = (namespace\__loadI64($l0 + 4696));
$l7 = (namespace\__loadI32($l0 + 2856));
if ((((namespace\__loadI64($l0 + 2872)) !== 0))) { goto B424; }
namespace\__store24($l4 + 5072, 0, $l16, $l7);
F738::run(($l4 + 5072) & 0xFFFFFFFF, $l16, $l16, 3258723903);
$l7 = (namespace\__loadI32($l4 + 5072));
$l16 = (namespace\__loadI64($l4 + 5080));
namespace\__store24($l0 + 2856, (namespace\__loadI64($l4 + 5088)), $l16, $l7);
B424:
F739::run(($l4 + 5072) & 0xFFFFFFFF, $l7, $l11, $l10, $l9, $l8, $l3, 1);
namespace\__zero24($l4 + 4944);
F1146::run(($l4 + 4968) & 0xFFFFFFFF, ($l4 + 5072) & 0xFFFFFFFF, $l7, $l6, $l30, $l2, ($l4 + 4944) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 4960)) === 0))) { goto B448; }
namespace\f85((namespace\__loadI6432U($l4 + 4944)));
B448:
if (((($l30 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B455; }
$l16 = (namespace\__loadI64($l7 + 2560));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B379; }
$l35 = (namespace\__loadI32($l7 + 2552));
$l36 = namespace\__mul32((($l6 & 0xFFFFFFFF)), 584);
if (((namespace\__loadI328U((((($l35 + $l36) & 0xFFFFFFFF) + 573) & 0xFFFFFFFF))))) { goto B455; }
$l6 = (\is_int($v64 = $l30 + -2) ? $v64 : namespace\__add64($l30, -2));
if ((((namespace\__loadI64($l7 + 2568)) !== 0))) { goto B469; }
namespace\__store24($l4 + 240, 0, $l16, $l35);
F960::run(($l4 + 240) & 0xFFFFFFFF, $l16, $l16, 1187237217);
$l35 = (namespace\__loadI32($l4 + 240));
$l16 = (namespace\__loadI64($l4 + 248));
namespace\__store24($l7 + 2552, (namespace\__loadI64($l4 + 256)), $l16, $l35);
B469:
$l35 = ($l35 + $l36) & 0xFFFFFFFF;
$l39 = ($l35 + 88) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l39));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B378; }
$l40 = ($l35 + 80) & 0xFFFFFFFF;
$l38 = (namespace\__loadI32($l40));
$l41 = ($l35 + 96) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l41)) !== 0))) { goto B497; }
namespace\__store24($l4 + 240, 0, $l16, $l38);
F1153::run(($l4 + 240) & 0xFFFFFFFF, $l16, $l16, 1187237217);
$l38 = (namespace\__loadI32($l4 + 240));
$l16 = (namespace\__loadI64($l4 + 248));
namespace\__storeI64($l41, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l39, $l16);
namespace\__storeI32((($l35 + 84) & 0xFFFFFFFF), 0);
namespace\__storeI32($l40, $l38);
B497:
$l35 = ($l38 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l35 + 16)) === 0))) { goto B517; }
namespace\f85((namespace\__loadI6432U($l35)));
B517:
namespace\__zero24($l35);
namespace\__storeI64((((((namespace\__loadI32($l7 + 2552)) + $l36) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF), (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1)));
B455:
namespace\__copy($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, ($l4 + 5072) & 0xFFFFFFFF, 4704);
F743::run(($l4 + 240) & 0xFFFFFFFF, $l7, $l11, $l10, $l9, $l8, $l3, $l2);
namespace\__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 4968) & 0xFFFFFFFF, 104);
$t151 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
$t153 = F1143::run($l0, $l2, (($l6 === 0)) ? 1299392 : $t151, $l6);
$t154 = namespace\__loadI32($l4 + 168);
$t155 = namespace\__loadI64($l4 + 176);
$t156 = namespace\__loadI64($l4 + 184);
namespace\f456($t154, $t155, $t156);
namespace\__copy($__bloodpdfEngineM, ($l4 + 136) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 104);
F1142::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l12, $l14, $l13);
B384:
if (($l18)) { goto B376; }
$t158 = namespace\__loadI328U($l0 + 4755);
$t159 = namespace\__loadI64($l0 + 4688);
$t160 = namespace\__loadI328U($l0 + 4754);
$t161 = namespace\__loadF64($l0 + 4624);
F817::run($l0, ($l4 + 136) & 0xFFFFFFFF, $t158, $t159, $t160, $t161);
$l19 = (namespace\f464($l0));
if ((((namespace\__loadI328U($l0 + 3268)) === 0))) { goto B380; }
$t165 = namespace\__loadF64($l0 + 4640);
$l19 = $l19 - $t165;
$l6 = (namespace\__loadI64($l4 + 176));
if (((((int)(($l6 === 0))) === 0))) { goto B382; }
$l7 = 1299392;
goto B381;
B383:
$t168 = namespace\__loadI32($l4 + 168);
$t169 = namespace\__loadI64($l4 + 176);
$t170 = namespace\__loadI64($l4 + 184);
namespace\f456($t168, $t169, $t170);
goto B371;
B382:
$l7 = (namespace\__loadI32($l4 + 168));
if ((((namespace\__loadI64($l4 + 184)) !== 0))) { goto B381; }
namespace\__store24($l4 + 240, 0, $l6, $l7);
namespace\f519(($l4 + 240) & 0xFFFFFFFF, $l6, $l6, 2528185329);
namespace\__storeI32($l4 + 172, 0);
namespace\__storeI64($l4 + 184, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l4 + 176, (namespace\__loadI64($l4 + 248)));
$l7 = (namespace\__loadI32($l4 + 240));
namespace\__storeI32($l4 + 168, $l7);
B381:
$l19 = $l19 + (0.02);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B380; }
if (((((int)(((namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF))) > $l19))) === 0))) { goto B596; }
$l34 = (namespace\__loadF64($l7));
$l42 = (namespace\__loadF64($l7 + 8));
$l43 = (namespace\__loadF64($l7 + 16));
$l44 = (namespace\__loadF64($l7 + 24));
F816::run($l0, $l7, $l2);
namespace\__storeF64($l7 + 24, $l44);
namespace\__storeF64($l7 + 16, $l43);
namespace\__storeF64($l7 + 8, $l42);
namespace\__storeF64($l7, $l34);
B596:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
B380:
$l36 = (namespace\__loadI32($l0 + 3224));
$t185 = F597::run($l0);
$t186 = namespace\__loadF64($l0 + 4584);
$t187 = namespace\__loadF64($l0 + 4592);
$l19 = ($t185 + $t186) + $t187;
$t188 = F457::run($l0);
$t189 = namespace\__loadF64($l0 + 3144);
$l42 = (namespace\__loadF64($l4 + 144));
$l34 = ($t188 + $t189) - $l42;
if ((((namespace\__loadI32($l4 + 228)) !== 4294967295))) { goto B632; }
if (((namespace\__loadI3216U($l4 + 236)) & 65535)) { goto B632; }
$l18 = (namespace\__loadI32($l4 + 168));
$l7 = ($l18 + 92) & 0xFFFFFFFF;
$l6 = -1;
$l33 = (namespace\__loadI64($l4 + 176));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l33 === $l6))) { goto B631; }
if ((((namespace\__loadI32($l7)) !== 4294967295))) { goto B632; }
$l35 = ($l7 + 4294967244) & 0xFFFFFFFF;
$l7 = ($l7 + 104) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l35)) === 0))) { continue 1; }
break;
}
B632:
F598::run(($l4 + 136) & 0xFFFFFFFF, $l19, $l34, $l9, $l8);
F599::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l36);
goto B630;
B631:
namespace\__storeF64($l4 + 144, $l34 + $l42);
$t202 = namespace\__loadF64($l4 + 136);
namespace\__storeF64($l4 + 136, $l19 + $t202);
$l17 = 0;
$l38 = (namespace\__loadI32($l4 + 172));
$l32 = (namespace\__loadI64($l4 + 184));
$l31 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l33))) { goto B674; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B375; }
$l35 = namespace\__mul32((($l17 & 0xFFFFFFFF)), 104);
$l7 = ($l18 + $l35) & 0xFFFFFFFF;
$t207 = namespace\__loadF64($l7 + 8);
$l42 = $l34 + $t207;
$t208 = namespace\__loadF64($l7);
$l43 = $l19 + $t208;
$l44 = (namespace\__loadF64($l7 + 24));
$l45 = (namespace\__loadF64($l7 + 16));
if ((($l32 !== 0))) { goto B691; }
namespace\__storeI64($l4 + 256, 0);
namespace\__storeI64($l4 + 248, $l31);
$l38 = 0;
namespace\__storeI32($l4 + 244, 0);
namespace\__storeI32($l4 + 240, $l18);
namespace\f519(($l4 + 240) & 0xFFFFFFFF, $l31, $l31, 2528185329);
$l32 = (namespace\__loadI64($l4 + 256));
$l31 = (namespace\__loadI64($l4 + 248));
$l18 = (namespace\__loadI32($l4 + 240));
B691:
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l7 = ($l18 + $l35) & 0xFFFFFFFF;
namespace\__storeF64($l7 + 24, $l44);
namespace\__storeF64($l7 + 16, $l45);
namespace\__storeF64($l7 + 8, $l42);
namespace\__storeF64($l7, $l43);
$l6 = (namespace\__loadI6416U($l7 + 100));
$l16 = (namespace\__loadI6432U($l7 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { continue 2; }
F670::run($l9, $l16, $l19, $l34);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
break;
}
B674:
namespace\__storeI64($l4 + 184, $l32);
namespace\__storeI64($l4 + 176, $l31);
namespace\__storeI32($l4 + 168, $l18);
namespace\__storeI32($l4 + 172, $l38);
B630:
$l6 = (namespace\__loadI64($l0 + 2648));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B374; }
$l19 = (namespace\__loadF64($l4 + 160));
$l7 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B742; }
namespace\__store24($l4 + 240, 0, $l6, $l7);
F601::run(($l4 + 240) & 0xFFFFFFFF, $l6, $l6, 2528185329);
$l7 = (namespace\__loadI32($l4 + 240));
$l6 = (namespace\__loadI64($l4 + 248));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l4 + 256)), $l6, $l7);
B742:
namespace\f454(((($l7 + ((($l36 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3270, 0);
$t227 = namespace\__loadF64($l0 + 3144);
$l34 = (namespace\__loadF64($l0 + 4616));
namespace\__storeF64($l0 + 3144, ($l19 + $t227) + $l34);
$t229 = namespace\__loadF64($l0 + 4720);
namespace\__storeF64($l0 + 4720, $l34 + ($l19 + $t229));
$t230 = namespace\__loadI64($l0 + 4688);
$l6 = (\is_int($v64 = $t230 + 1) ? $v64 : namespace\__add64($t230, 1));
if ((($l6 === 0))) { goto B373; }
namespace\__storeI64($l0 + 4688, $l6);
goto B372;
B379:
namespace\f48(593618608, 24);
namespace\__trap();
B378:
namespace\f48(593618608, 30);
namespace\__trap();
B377:
$t232 = namespace\__loadI32($l4 + 168);
$t233 = namespace\__loadI64($l4 + 176);
$t234 = namespace\__loadI64($l4 + 184);
namespace\f456($t232, $t233, $t234);
$l15 = $l30;
goto B72;
B376:
$t235 = namespace\__loadI32($l4 + 168);
$t236 = namespace\__loadI64($l4 + 176);
$t237 = namespace\__loadI64($l4 + 184);
namespace\f456($t235, $t236, $t237);
goto B372;
B375:
namespace\f48(1264092664, 643);
namespace\__trap();
B374:
namespace\f48(1264092664, 714);
namespace\__trap();
B373:
namespace\f45(1264092664, 752);
namespace\__trap();
B372:
if (((namespace\__loadI328U($l0 + 3271)))) { goto B371; }
if (((((F466::run($l37)) & 1) === 0))) { goto B371; }
$t242 = namespace\__loadI328U($l0 + 4752);
$t243 = namespace\__loadI64($l0 + 4688);
$l16 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$t244 = namespace\__loadI32($l3);
$l6 = (namespace\__loadI64($l3 + 8));
if (((((F1155::run($l0, $l37, $t242 & ((int)(($t243 !== 0))), 1, $l16, $l2, (($l6 === 0)) ? 1299392 : $t244, $l6)) & 1) === 0))) { goto B371; }
if ((!namespace\__ltu64(((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1))), $l22))) { goto B371; }
$l15 = $l16;
goto B72;
B371:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l26 = ($l26 + 1) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1));
continue 1;
}
B78:
$t249 = namespace\__loadI32($l1);
$t250 = namespace\__loadI64($l1 + 8);
$t251 = namespace\__loadI64($l1 + 16);
namespace\f154($t249, $t250, $t251);
goto B74;
B75:
$t252 = namespace\__loadI32($l1);
$t253 = namespace\__loadI64($l1 + 8);
$t254 = namespace\__loadI64($l1 + 16);
namespace\f154($t252, $t253, $t254);
B74:
$__bloodpdfEngineG0 = ($l4 + 9776) & 0xFFFFFFFF;
return;
B73:
$l15 = $l25;
B72:
namespace\f154($l21, $l28, $l20);
continue 1;
}
}
}
