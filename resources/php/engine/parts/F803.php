<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F803 {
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
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 6176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
namespace\__fill($__bloodpdfEngineM, ($l8 + 5936) & 0xFFFFFFFF, 0, 240);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1416) & 0xFFFFFFFF, 0, 240);
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$t0 = namespace\__loadF64($l2 + 24);
$l10 = $l3 + (0.05);
if (((((int)((($l4 + $t0) <= $l10))) === 0))) { goto B53; }
if (((F636::run($l2, ($l1 + 1328) & 0xFFFFFFFF, ($l1 + 2912) & 0xFFFFFFFF)) & 1)) { goto B53; }
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 0);
namespace\__storeI328($l0, 1);
goto B52;
B53:
$l11 = (F807::run($l1, $l2));
$t5 = namespace\__loadI64($l1 + 1592);
$l12 = (namespace\__loadI32($l2 + 84));
$l13 = $l12;
if ((!(($l13 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B78; }
$l14 = ($l0 + 128) & 0xFFFFFFFF;
if ((($l7 > 23))) { goto B87; }
if ((($l11 === 0))) { goto B87; }
$l15 = ((namespace\__loadI32($l1 + 1584)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U($l15 + 3108));
if (((F643::run((namespace\__loadI328U($l2 + 106)))) & 1)) { goto B87; }
if (((($l16 & 255) !== 2))) { goto B86; }
if ((($l7 === 0))) { goto B86; }
if (($l5 & 1)) { goto B86; }
goto B69;
B87:
if (((($l5 & 1) === 0))) { goto B69; }
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 0);
namespace\__storeI328($l0, 1);
goto B52;
B86:
$l17 = ($l2 + 32) & 0xFFFFFFFF;
$t19 = namespace\__loadI64($l2 + 40);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN)))) { goto B117; }
$l18 = ($l0 + 120) & 0xFFFFFFFF;
F794::run(($l8 + 5672) & 0xFFFFFFFF, $l17, $l11);
$l19 = (namespace\__loadF64($l2 + 24));
$l10 = (namespace\__loadF64($l2 + 8));
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
F803::run(($l8 + 5936) & 0xFFFFFFFF, $l1, ($l8 + 24) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
namespace\__copy($__bloodpdfEngineM, ($l8 + 5816) & 0xFFFFFFFF, ($l8 + 5936) & 0xFFFFFFFF, 120);
namespace\__copy($__bloodpdfEngineM, ($l8 + 5696) & 0xFFFFFFFF, ((($l8 + 5936) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF, 120);
$l20 = ($l1 + 2840) & 0xFFFFFFFF;
$l21 = ($l1 + 1944) & 0xFFFFFFFF;
$l4 = $l3 + $l10;
$l19 = $l10 + $l19;
$l22 = ((($l8 + 5696) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l8 + 5816) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = (($l8 + 5816) & 0xFFFFFFFF) | 1;
$l15 = ((($l8 + 377) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l23 = ((($l8 + 5448) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l17 = (($l8 + 5696) & 0xFFFFFFFF) | 1;
$l24 = ((($l8 + 258) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l25 = ((($l8 + 5336) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = 0;
$l12 = (namespace\__loadI328U($l8 + 5696));
$l26 = (namespace\__loadI32($l8 + 5672));
$l13 = (namespace\__loadI64($l8 + 5680));
$l9 = (namespace\__loadI328U($l8 + 5816));
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l26 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B157; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 5560) & 0xFFFFFFFF, $l2, 112);
$t28 = namespace\__loadI64($l1 + 1592);
$l7 = (namespace\__loadI32($l8 + 5644));
if ((!(($l7 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B77; }
$l5 = 0;
$l7 = ((namespace\__loadI32($l1 + 1584)) + ((($l7 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l7 + 1392) & 0xFFFFFFFF))))) { goto B171; }
$l5 = (int)(((namespace\__loadI328U((($l7 + 1440) & 0xFFFFFFFF))) !== 0));
B171:
$l27 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if (($l9 & 255)) { goto B182; }
if (((($l12 & 255) === 0))) { goto B181; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 5336) & 0xFFFFFFFF, $l22, 112);
goto B158;
B182:
if (((($l12 & 255) === 0))) { goto B190; }
$t38 = namespace\__loadF64($l8 + 5568);
if (($l5 | (((int)(($t38 < $l4))) ^ 1))) { goto B159; }
B190:
namespace\__copy($__bloodpdfEngineM, ($l8 + 5448) & 0xFFFFFFFF, $l14, 112);
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l2, 112);
namespace\f439($l23, ($l8 + 24) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l15, ($l8 + 5448) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 377) & 0xFFFFFFFF, 119);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
$l6 = 1;
$l9 = 1;
continue 1;
B181:
break;
}
$t40 = namespace\__loadI32($l8 + 5592);
$t41 = namespace\__loadI64($l8 + 5600);
$t42 = namespace\__loadI64($l8 + 5608);
namespace\f442($t40, $t41, $t42);
$l12 = 0;
$l11 = $l27;
continue 1;
B159:
namespace\__copy($__bloodpdfEngineM, ($l8 + 5336) & 0xFFFFFFFF, $l22, 112);
$l28 = (namespace\__loadF64($l8 + 5344));
if ((($l5 === 0))) { goto B222; }
$t45 = namespace\__loadF64($l8 + 5360);
$l28 = ($l28 + $t45) - $l19;
goto B221;
B222:
$l28 = ($l28 - $l10) - $l3;
B221:
F612::run(($l8 + 5560) & 0xFFFFFFFF, 0.0, $l28, $l21, $l20);
B158:
namespace\f439($l25, ($l8 + 5560) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l24, ($l8 + 5336) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l17, ($l8 + 258) & 0xFFFFFFFF, 119);
$l12 = 1;
$l11 = $l27;
continue 1;
B157:
break;
}
$l11 = (namespace\__loadI64(0 + 1299352));
$l27 = $l11 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l27 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))) | ($l11 & -4294967296));
namespace\__storeI328($l8 + 5696, $l12);
namespace\__storeI328($l8 + 5816, $l6);
$l27 = (namespace\__loadI64($l8 + 5688));
namespace\f150($l26, ($l26) ? ((($l27 === 0)) ? $l13 : 0) : $l13, $l27);
namespace\__storeI6432(0 + 1299352, $l11);
namespace\__copy($__bloodpdfEngineM, $l0, ($l8 + 5816) & 0xFFFFFFFF, 120);
namespace\__copy($__bloodpdfEngineM, $l18, ($l8 + 5696) & 0xFFFFFFFF, 120);
goto B52;
B117:
$t48 = namespace\__loadI64($l1 + 2328);
$l16 = (namespace\__loadI32($l2 + 88));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B76; }
$l26 = ($l1 + 1328) & 0xFFFFFFFF;
$l16 = ((namespace\__loadI32($l1 + 2320)) + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l29 = (namespace\__loadF64($l16 + 64));
$l30 = (namespace\__loadF64($l16 + 32));
$l19 = (namespace\__loadF64($l16 + 80));
$l28 = (namespace\__loadF64($l16 + 48));
$l20 = (namespace\__loadI328U($l15 + 3109));
$l31 = ($l1 + 2192) & 0xFFFFFFFF;
$t57 = namespace\__loadI32($l1 + 2840);
$l27 = (namespace\__loadI64($l1 + 2848));
F446::run(($l8 + 5304) & 0xFFFFFFFF, $l2, $l31, (($l27 === 0)) ? 1299584 : $t57, $l27);
$l32 = $l28 + $l19;
$l33 = ($l20) ? $l32 : (0.0);
$l4 = $l4 + ($l32 - $l33);
$l24 = ($l1 + 2840) & 0xFFFFFFFF;
$l16 = (F635::run($l2));
if (((($l6 & 1) === 0))) { goto B285; }
if (($l16 & 1)) { goto B285; }
if (($l20)) { goto B285; }
if ((($l4 != (0.0)))) { goto B285; }
$t64 = namespace\__loadI64($l1 + 1592);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B75; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l1 + 1584)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059)) !== 1))) { goto B285; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$t69 = namespace\__loadI64($l2 + 40);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN)))) { goto B74; }
$t71 = namespace\__loadI64($l1 + 2328);
$l15 = ((namespace\__loadI32($l2 + 32)) + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI32($l15 + 88));
if ((!(($l23 ^ \PHP_INT_MIN) < ($t71 ^ \PHP_INT_MIN)))) { goto B73; }
$t75 = namespace\__loadF64($l15 + 8);
$t76 = namespace\__loadF64($l15 + 24);
$l19 = (namespace\__loadF64($l2 + 8));
$l28 = ($t75 + $t76) - $l19;
if (((((int)(($l28 <= $l10))) === 0))) { goto B285; }
$l10 = (namespace\__loadF64((((namespace\__loadI32($l1 + 2320)) + ((($l23 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16));
if (((((int)(($l10 > (0.0)))) === 0))) { goto B285; }
$t82 = namespace\__loadF64($l2 + 24);
$t83 = $l28 + $l10;
$l10 = $t82;
if (((((int)(((\abs(($t83 - $l10))) < (0.05)))) === 0))) { goto B285; }
namespace\__storeF64($l8 + 536, $l19);
namespace\__storeF64($l8 + 512, (namespace\__loadF64($l8 + 5320)));
namespace\__storeF64($l8 + 504, $l19);
namespace\__storeF64($l8 + 496, (namespace\__loadF64($l8 + 5304)));
$l4 = $l10 - $l3;
namespace\__storeF64($l8 + 552, $l4);
namespace\__storeF64($l8 + 544, (namespace\__loadF64($l2 + 16)));
namespace\__storeF64($l8 + 528, (namespace\__loadF64($l2)));
namespace\__storeF64($l8 + 520, $l4);
namespace\__zero24($l8 + 24);
F661::run(($l8 + 5192) & 0xFFFFFFFF, $l2, ($l8 + 528) & 0xFFFFFFFF, ($l8 + 496) & 0xFFFFFFFF, 0, 1, ($l8 + 24) & 0xFFFFFFFF, $l26, $l31, $l24);
F805::run($l1, $l2, 1, 0, $l3);
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 1);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 5192) & 0xFFFFFFFF, 112);
goto B52;
B285:
$l34 = $l30 + $l29;
$l35 = $l3 - $l33;
$l15 = (namespace\__loadI32($l2 + 36));
$l18 = (namespace\__loadI32($l2 + 32));
namespace\__storeI64($l17, 0);
$l27 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l17 + 8, 0);
$l36 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l17 + 16, 0);
namespace\__storeI64($l8 + 5168, 0);
namespace\__storeI64($l8 + 5176, 0);
namespace\__storeI64($l8 + 5184, 0);
namespace\__storeI64($l8 + 5144, 0);
namespace\__storeI64($l8 + 5152, 0);
namespace\__storeI64($l8 + 5160, 0);
if (($l16 & 1)) { goto B72; }
$l11 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B71; }
namespace\f45(1931096953, 570);
namespace\__trap();
B78:
namespace\f48(1931096953, 34);
namespace\__trap();
B77:
namespace\__storeI328($l8 + 5696, $l12);
namespace\__storeI328($l8 + 5816, $l6);
namespace\f48(1931096953, 113);
namespace\__trap();
B76:
namespace\f48(1931096953, 213);
namespace\__trap();
B75:
namespace\f48(1931096953, 290);
namespace\__trap();
B74:
namespace\f48(1931096953, 297);
namespace\__trap();
B73:
namespace\f48(1931096953, 316);
namespace\__trap();
B72:
$t95 = namespace\__loadI64($l1 + 1592);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B403; }
$l7 = ((namespace\__loadI32($l1 + 1584)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l7 + 3020));
$l7 = (namespace\__loadI32($l7 + 3024));
$l13 = (F655::run((($l27 === 0)) ? 1299584 : $l18, $l27, $l34, $l4, $l35, 0.05, 0.0, 0, ((($l12 > 1)) ? $l12 : 1), ((($l7 > 1)) ? $l7 : 1), $l5, 0));
if ((($l13 >= 0))) { goto B407; }
namespace\f150(0, 0, 0);
namespace\f150(0, 0, 0);
$t102 = namespace\__loadI32($l2 + 32);
$t103 = namespace\__loadI64($l2 + 40);
$t104 = namespace\__loadI64($l2 + 48);
namespace\f150($t102, $t103, $t104);
namespace\__storeI64($l2 + 48, $l36);
namespace\__storeI64($l2 + 40, $l27);
namespace\__storeI32($l2 + 36, $l15);
namespace\__storeI32($l2 + 32, $l18);
namespace\__storeI328($l0, 0);
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 1);
goto B52;
B407:
if (((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B434; }
namespace\f150(0, 0, 0);
namespace\f150(0, 0, 0);
$t106 = namespace\__loadI32($l2 + 32);
$t107 = namespace\__loadI64($l2 + 40);
$t108 = namespace\__loadI64($l2 + 48);
namespace\f150($t106, $t107, $t108);
namespace\__storeI64($l2 + 48, $l36);
namespace\__storeI64($l2 + 40, $l27);
namespace\__storeI32($l2 + 36, $l15);
namespace\__storeI32($l2 + 32, $l18);
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 0);
namespace\__storeI328($l0, 1);
goto B52;
B434:
$l7 = $l18;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l11))) { goto B455; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 5032) & 0xFFFFFFFF, $l7, 112);
if ((($l36 !== 0))) { goto B461; }
F424::run(($l8 + 5032) & 0xFFFFFFFF);
B461:
namespace\f439(((($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? (($l8 + 5168) & 0xFFFFFFFF) : (($l8 + 5144) & 0xFFFFFFFF), ($l8 + 5032) & 0xFFFFFFFF);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
}
B455:
$l11 = (namespace\__loadI64(0 + 1299352));
$l37 = $l11 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l37 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1)))) | ($l11 & -4294967296));
namespace\f150($l18, ($l18) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
namespace\__storeI6432(0 + 1299352, $l11);
$l11 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if (((($l13 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B402; }
$t113 = namespace\__loadI64($l8 + 5176);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t113 ^ \PHP_INT_MIN)))) { goto B401; }
$l38 = 0.0;
$l4 = 0.0;
$l7 = (namespace\__loadI32($l8 + 5168));
$t116 = namespace\__loadF64((($l7 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 8);
$t117 = namespace\__loadF64((((($l7 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 4294967208) & 0xFFFFFFFF));
$t118 = namespace\__loadF64($l2 + 8);
$l10 = ($t116 + $t117) - ($l34 + $t118);
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B486; }
$l4 = $l10;
if ((($l10 != (0.0)))) { goto B486; }
$l4 = 0.0;
B486:
$l10 = $l34 + $l4;
$l39 = 0;
$l12 = 1;
$l40 = 0.0;
goto B70;
B403:
namespace\f48(1931096953, 427);
namespace\__trap();
B402:
namespace\f45(1931096953, 527);
namespace\__trap();
B401:
namespace\f48(1931096953, 523);
namespace\__trap();
B71:
$l40 = 0.0;
$l10 = (namespace\__loadF64($l2 + 8));
$t122 = namespace\__loadF64($l2 + 24);
$t123 = namespace\__loadF64((($l18 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 8);
$t124 = namespace\__loadF64((((($l18 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 4294967208) & 0xFFFFFFFF));
$l19 = (($l10 + $t122) - $l32) - ($t123 + $t124);
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B516; }
$l40 = $l19;
if ((($l19 != (0.0)))) { goto B516; }
$l40 = 0.0;
B516:
$l41 = $l34 + $l10;
$l42 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
$l21 = ($l7 + 1) & 0xFFFFFFFF;
$l43 = ($l1 + 1944) & 0xFFFFFFFF;
$l44 = $l35 + (0.05);
$l22 = ($l1 + 2912) & 0xFFFFFFFF;
$l45 = $l4 + $l40;
$l46 = (namespace\__loadF64($l2 + 8));
$l47 = ((($l8 + 1297) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l48 = ((($l8 + 24) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l49 = ($l8 + 1537) & 0xFFFFFFFF;
$l50 = ((($l8 + 1416) & 0xFFFFFFFF) + 120) & 0xFFFFFFFF;
$l51 = (($l8 + 1416) & 0xFFFFFFFF) | 1;
$l7 = $l18;
$l13 = 0;
$l12 = 0;
$l25 = 0;
$l39 = 0;
$l38 = 0.0;
$l10 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l13;
if ((($l27 === $l11))) { goto B558; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 4808) & 0xFFFFFFFF, $l7, 112);
if ((($l36 !== 0))) { goto B563; }
F424::run(($l8 + 4808) & 0xFFFFFFFF);
B563:
$l13 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
namespace\__copy($__bloodpdfEngineM, ($l8 + 4920) & 0xFFFFFFFF, ($l8 + 4808) & 0xFFFFFFFF, 112);
if (((($l12 & 1) === 0))) { goto B570; }
namespace\f439(($l8 + 5144) & 0xFFFFFFFF, ($l8 + 4808) & 0xFFFFFFFF);
goto B555;
B570:
$l37 = (namespace\__loadI64($l1 + 1592));
$l12 = (namespace\__loadI32($l8 + 5004));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B557; }
$l23 = (namespace\__loadI32($l1 + 1584));
$l16 = ($l23 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (int)(((namespace\__loadI64($l8 + 5176)) === 0));
if (($l15)) { goto B585; }
if (((((F452::run((namespace\__loadI328U($l16 + 3106)))) & 1) === 0))) { goto B585; }
F554::run(($l8 + 1656) & 0xFFFFFFFF, $l23, $l37, $l12);
namespace\__storeI328($l8 + 4762, 0);
namespace\__storeI32($l8 + 5004, (F134::run($l26, ($l8 + 1656) & 0xFFFFFFFF)));
namespace\f439(($l8 + 5144) & 0xFFFFFFFF, ($l8 + 4920) & 0xFFFFFFFF);
$l12 = 1;
$l25 = 1;
goto B553;
B585:
$l28 = (($l42 === $l11)) ? $l45 : (0.0);
$l12 = (F452::run((namespace\__loadI328U($l16 + 3107))));
$l29 = (namespace\__loadF64($l8 + 4928));
$l30 = $l29 - $l41;
$l4 = $l10 + $l30;
$l19 = (namespace\__loadF64($l8 + 4944));
if (((F636::run(($l8 + 4808) & 0xFFFFFFFF, $l26, $l22)) & 1)) { goto B556; }
$l52 = $l19 + $l4;
if (((((int)((($l28 + $l52) <= $l44))) === 0))) { goto B556; }
$l4 = ($l30 + ($l10 + $l46)) - $l29;
if (((((int)(((\abs($l4)) > (0.001)))) === 0))) { goto B619; }
F612::run(($l8 + 4920) & 0xFFFFFFFF, 0.0, $l4, $l43, $l24);
B619:
$l41 = $l29 + $l19;
$l12 = $l12 & ((int)((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))));
$l25 = $l12 | $l25;
namespace\f439(($l8 + 5168) & 0xFFFFFFFF, ($l8 + 4920) & 0xFFFFFFFF);
$l10 = $l52;
goto B553;
B558:
$l11 = (namespace\__loadI64(0 + 1299352));
$l13 = $l11 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l13 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1)))) | ($l11 & -4294967296));
namespace\f150($l18, ($l18) ? ((($l36 === 0)) ? $l27 : 0) : $l27, $l36);
namespace\__storeI6432(0 + 1299352, $l11);
$l12 = $l39 | ($l25 ^ 1);
goto B70;
B557:
namespace\f48(1931096953, 603);
namespace\__trap();
B556:
$l12 = $l5 & $l15;
$l52 = $l35 - $l4;
if ((($l52 > (0.5)))) { goto B645; }
if (($l12)) { goto B645; }
namespace\f439(($l8 + 5144) & 0xFFFFFFFF, ($l8 + 4808) & 0xFFFFFFFF);
goto B555;
B645:
namespace\__copy($__bloodpdfEngineM, ($l8 + 144) & 0xFFFFFFFF, ($l8 + 4808) & 0xFFFFFFFF, 112);
F803::run(($l8 + 1416) & 0xFFFFFFFF, $l1, ($l8 + 144) & 0xFFFFFFFF, $l52, $l28, $l12, $l6 | ((int)((($l13 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))), $l21);
$l12 = (namespace\__loadI328U($l8 + 1416));
namespace\__copy($__bloodpdfEngineM, ($l8 + 24) & 0xFFFFFFFF, $l51, 119);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1416) & 0xFFFFFFFF, 0, 120);
$l16 = (namespace\__loadI328U($l8 + 1536));
namespace\__copy($__bloodpdfEngineM, ($l8 + 1297) & 0xFFFFFFFF, $l49, 119);
namespace\__fill($__bloodpdfEngineM, $l50, 0, 120);
if ((($l12 === 0))) { goto B666; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1184) & 0xFFFFFFFF, $l48, 112);
$t155 = namespace\__loadF64($l8 + 1192);
$l10 = ($l30 + ($l10 + $l46)) - $t155;
if (((((int)(((\abs($l10)) > (0.001)))) === 0))) { goto B670; }
F612::run(($l8 + 1184) & 0xFFFFFFFF, 0.0, $l10, $l43, $l24);
B670:
$t157 = namespace\__loadF64($l8 + 1208);
$l10 = $l4 + $t157;
namespace\f439(($l8 + 5168) & 0xFFFFFFFF, ($l8 + 1184) & 0xFFFFFFFF);
if (((($l16 & 255) === 0))) { goto B665; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1072) & 0xFFFFFFFF, $l47, 112);
$l38 = $l29 + $l19;
namespace\f439(($l8 + 5144) & 0xFFFFFFFF, ($l8 + 1072) & 0xFFFFFFFF);
$l12 = 1;
$l39 = 1;
goto B553;
B666:
if (($l16 & 255)) { goto B664; }
goto B554;
B665:
$l41 = $l29 + $l19;
goto B554;
B664:
namespace\__copy($__bloodpdfEngineM, ($l8 + 960) & 0xFFFFFFFF, $l47, 112);
namespace\f439(($l8 + 5144) & 0xFFFFFFFF, ($l8 + 960) & 0xFFFFFFFF);
B555:
$l12 = 1;
goto B553;
B554:
$l12 = 0;
B553:
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
}
B70:
$l13 = (namespace\__loadI64($l8 + 5152));
if ((($l13 !== 0))) { goto B708; }
$t162 = namespace\__loadI32($l8 + 5144);
$t163 = namespace\__loadI64($l8 + 5160);
namespace\f150($t162, 0, $t163);
$t164 = namespace\__loadI32($l2 + 32);
$t165 = namespace\__loadI64($l2 + 40);
$t166 = namespace\__loadI64($l2 + 48);
namespace\f150($t164, $t165, $t166);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l8 + 5184)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l8 + 5176)));
namespace\__storeI64($l17, (namespace\__loadI64($l8 + 5168)));
namespace\__copy($__bloodpdfEngineM, $l9, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 0);
namespace\__storeI328($l0, 1);
goto B52;
B708:
$l27 = (namespace\__loadI64($l8 + 5176));
if ((($l27 !== 0))) { goto B732; }
$t172 = namespace\__loadI32($l8 + 5168);
$t173 = namespace\__loadI64($l8 + 5184);
namespace\f150($t172, 0, $t173);
$t174 = namespace\__loadI32($l2 + 32);
$t175 = namespace\__loadI64($l2 + 40);
$t176 = namespace\__loadI64($l2 + 48);
namespace\f150($t174, $t175, $t176);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l8 + 5160)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l8 + 5152)));
namespace\__storeI64($l17, (namespace\__loadI64($l8 + 5144)));
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 1);
goto B52;
B732:
if ((((namespace\__loadI328U($l2 + 106)) !== 6))) { goto B756; }
if (($l5 & 1)) { goto B756; }
$l11 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l7 = ((namespace\__loadI32($l8 + 5168)) + 106) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((($l11 === 0))) { goto B765; }
$l5 = (namespace\__loadI328U($l7));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
$t186 = ($l5 + 4294967288) & 0xFFFFFFFF;
if ($t186 === 0) { goto B756; } elseif ($t186 === 1) { continue 1; } elseif ($t186 === 2) { goto B756; } else { continue 1; }
}
B765:
namespace\f73($l8, 0, 0, 0, 112, (\is_int($v64 = $l13 + $l27) ? $v64 : namespace\__add64($l13, $l27)), 0, 3862193907);
namespace\__storeI64($l8 + 944, 0);
namespace\__storeI32($l8 + 940, 0);
namespace\__storeI64($l8 + 952, (namespace\__loadI64($l8 + 16)));
namespace\__storeI6432($l8 + 936, (namespace\__loadI64($l8)));
F653::run(($l8 + 936) & 0xFFFFFFFF, ($l8 + 5168) & 0xFFFFFFFF);
F653::run(($l8 + 936) & 0xFFFFFFFF, ($l8 + 5144) & 0xFFFFFFFF);
$t189 = namespace\__loadI32($l2 + 32);
$t190 = namespace\__loadI64($l2 + 40);
$t191 = namespace\__loadI64($l2 + 48);
namespace\f150($t189, $t190, $t191);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l8 + 952)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l8 + 944)));
namespace\__storeI64($l17, (namespace\__loadI64($l8 + 936)));
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 1);
goto B52;
B756:
if ((($l20 === 0))) { goto B803; }
$l10 = $l32 + $l10;
if ((($l10 > $l3))) { goto B803; }
if ((($l3 != $l3))) { goto B803; }
if ((($l10 == $l3))) { goto B811; }
$l10 = $l3;
goto B803;
B811:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
B803:
namespace\__storeF64($l8 + 920, (namespace\__loadF64($l2 + 16)));
$l3 = (namespace\__loadF64($l2 + 8));
namespace\__storeF64($l8 + 912, $l3);
namespace\__storeF64($l8 + 904, (namespace\__loadF64($l2)));
$l4 = $l34 + $l3;
namespace\__storeF64($l8 + 928, $l10);
$l3 = 0.0;
$l10 = ($l10 - $l34) - $l33;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B829; }
$l3 = $l10;
if ((($l10 != (0.0)))) { goto B829; }
$l3 = 0.0;
B829:
namespace\__storeF64($l8 + 896, $l3);
$l28 = (namespace\__loadF64($l8 + 5320));
namespace\__storeF64($l8 + 888, $l28);
namespace\__storeF64($l8 + 880, $l4);
namespace\__storeF64($l8 + 872, (namespace\__loadF64($l8 + 5304)));
F661::run(($l8 + 760) & 0xFFFFFFFF, $l2, ($l8 + 904) & 0xFFFFFFFF, ($l8 + 872) & 0xFFFFFFFF, 1, 0, ($l8 + 5168) & 0xFFFFFFFF, $l26, $l31, $l24);
namespace\__storeI32($l8 + 860, (namespace\__loadI32($l2 + 100)));
namespace\__storeI3216($l8 + 864, (namespace\__loadI3216U($l2 + 104)));
$l7 = (namespace\__loadI32($l2 + 92));
if ((($l7 === 4294967295))) { goto B853; }
$l11 = (namespace\__loadI64($l1 + 2848));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B853; }
$l5 = (namespace\__loadI32($l24));
if ((((namespace\__loadI64((((($l5 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) === 0))) { goto B853; }
if ((((namespace\__loadI64($l1 + 2856)) !== 0))) { goto B867; }
namespace\__store24($l8 + 24, 0, $l11, $l5);
namespace\f144(($l8 + 24) & 0xFFFFFFFF, $l11, $l11, 3862193907);
$l5 = (namespace\__loadI32($l8 + 24));
$l11 = (namespace\__loadI64($l8 + 32));
namespace\__store24($l1 + 2840, (namespace\__loadI64($l8 + 40)), $l11, $l5);
B867:
$l7 = ($l5 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l7 + 240));
namespace\__storeI64($l7 + 240, 0);
$l27 = (namespace\__loadI64($l7 + 248));
namespace\__storeI64($l7 + 248, 0);
$l36 = (namespace\__loadI64($l7 + 256));
namespace\__storeI64($l7 + 256, 0);
namespace\__storeI64($l8 + 752, $l36);
namespace\__storeI64($l8 + 744, $l27);
namespace\__storeI64($l8 + 736, $l11);
$l11 = (F143::run(($l8 + 760) & 0xFFFFFFFF, $l24));
$l27 = (namespace\__loadI64($l1 + 2848));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B852; }
$l7 = (namespace\__loadI32($l1 + 2840));
if ((((namespace\__loadI64($l1 + 2856)) !== 0))) { goto B907; }
namespace\__store24($l8 + 24, 0, $l27, $l7);
namespace\f144(($l8 + 24) & 0xFFFFFFFF, $l27, $l27, 3862193907);
$l7 = (namespace\__loadI32($l8 + 24));
$l27 = (namespace\__loadI64($l8 + 32));
namespace\__store24($l1 + 2840, (namespace\__loadI64($l8 + 40)), $l27, $l7);
B907:
$l7 = ($l7 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t232 = namespace\__loadI32($l7 + 240);
$t233 = namespace\__loadI64($l7 + 248);
$t234 = namespace\__loadI64($l7 + 256);
F300::run($t232, $t233, $t234);
namespace\__storeI64($l7 + 256, (namespace\__loadI64($l8 + 752)));
namespace\__storeI64($l7 + 248, (namespace\__loadI64($l8 + 744)));
namespace\__storeI64($l7 + 240, (namespace\__loadI64($l8 + 736)));
B853:
$l4 = (namespace\__loadF64($l2 + 8));
$l3 = 0.0;
$l7 = (namespace\__loadI32($l8 + 5144));
if (($l12 & 1)) { goto B943; }
$t241 = namespace\__loadI64($l1 + 2328);
$l5 = (namespace\__loadI32($l7 + 88));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t241 ^ \PHP_INT_MIN)))) { goto B851; }
$l3 = 0.0;
$l10 = (namespace\__loadF64((((namespace\__loadI32($l1 + 2320)) + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B943; }
$l3 = $l10;
if ((($l10 != (0.0)))) { goto B943; }
$l3 = 0.0;
B943:
$l29 = ($l20) ? $l34 : (0.0);
$l19 = $l29 + $l4;
$t248 = namespace\__loadF64($l7 + 8);
$l10 = ($l19 + $l3) - $t248;
$l4 = $l10;
if (((($l39 & 1) === 0))) { goto B967; }
$t250 = namespace\__loadF64($l7 + 24);
$l4 = ($l19 + $t250) - $l38;
B967:
$l1 = ($l1 + 1944) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l11))) { goto B975; }
$l3 = (($l11 === 0)) ? $l10 : $l4;
if (((((int)(((\abs($l3)) > (0.001)))) === 0))) { goto B980; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B850; }
F612::run($l7, 0.0, $l3, $l1, $l24);
B980:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
}
B975:
$l3 = 0.0;
$l1 = ((namespace\__loadI32($l8 + 5144)) + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t255 = namespace\__loadF64((($l1 + 4294967192) & 0xFFFFFFFF));
$t256 = namespace\__loadF64((($l1 + 4294967208) & 0xFFFFFFFF));
$l4 = ($t255 + $t256) - $l19;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B994; }
$l3 = $l4;
if ((($l4 != (0.0)))) { goto B994; }
$l3 = 0.0;
B994:
namespace\__storeF64($l8 + 688, $l28);
namespace\__storeF64($l8 + 680, $l19);
namespace\__storeF64($l8 + 672, (namespace\__loadF64($l8 + 5304)));
namespace\__storeF64($l8 + 720, (namespace\__loadF64($l2 + 16)));
namespace\__storeF64($l8 + 712, (namespace\__loadF64($l2 + 8)));
namespace\__storeF64($l8 + 704, (namespace\__loadF64($l2)));
$l3 = $l40 + $l3;
namespace\__storeF64($l8 + 696, $l3);
namespace\__storeF64($l8 + 728, $l32 + ($l29 + $l3));
F661::run(($l8 + 560) & 0xFFFFFFFF, $l2, ($l8 + 704) & 0xFFFFFFFF, ($l8 + 672) & 0xFFFFFFFF, 0, 1, ($l8 + 5144) & 0xFFFFFFFF, $l26, $l31, $l24);
$t263 = namespace\__loadI32($l2 + 32);
$t264 = namespace\__loadI64($l2 + 40);
$t265 = namespace\__loadI64($l2 + 48);
namespace\f150($t263, $t264, $t265);
namespace\__zero24($l17);
namespace\__copy($__bloodpdfEngineM, $l9, ($l8 + 760) & 0xFFFFFFFF, 112);
namespace\__storeI328($l0 + 120, 1);
namespace\__storeI328($l0, 1);
namespace\__copy($__bloodpdfEngineM, $l14, ($l8 + 560) & 0xFFFFFFFF, 112);
goto B52;
B852:
namespace\f48(1931096953, 1070);
namespace\__trap();
B851:
namespace\f48(1931096953, 1094);
namespace\__trap();
B850:
namespace\f48(1931096953, 1149);
namespace\__trap();
B69:
namespace\__storeI328($l0, 0);
namespace\__copy($__bloodpdfEngineM, $l14, $l2, 112);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 112);
namespace\__storeI328($l0 + 120, 1);
B52:
$__bloodpdfEngineG0 = ($l8 + 6176) & 0xFFFFFFFF;
}
}
