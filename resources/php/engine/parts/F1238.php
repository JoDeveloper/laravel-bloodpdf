<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1238 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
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
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0;
$l60 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 5760) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__fill($__bloodpdfEngineM, ($l11 + 1312) & 0xFFFFFFFF, 0, 704);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1240) & 0xFFFFFFFF, 0, 72);
$l12 = (namespace\__loadI32($l0 + 4644));
$l13 = ($l12 + 10) & 0xFFFFFFFF;
if ((($l13 < $l12))) { goto B56; }
namespace\__storeI32($l0 + 4644, $l13);
namespace\__storeI64($l11 + 2016, 0);
namespace\__storeI64($l11 + 2024, 0);
namespace\__storeI64($l11 + 2032, 0);
$l14 = (namespace\__loadI64($l0 + 4352));
F2121::run($l0, $l1, ($l11 + 2016) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
$l15 = ($l0 + 472) & 0xFFFFFFFF;
$l16 = ($l0 + 4080) & 0xFFFFFFFF;
$l17 = ($l0 + 2496) & 0xFFFFFFFF;
$l18 = ($l0 + 4104) & 0xFFFFFFFF;
$l19 = ($l11 + 1216) & 0xFFFFFFFF;
$l20 = ((($l11 + 2328) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = ($l11 + 4584) & 0xFFFFFFFF;
$l22 = ((($l11 + 2176) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l23 = ($l11 + 2012) & 0xFFFFFFFF;
$l24 = ((($l11 + 1160) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l25 = ((($l11 + 1160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ((($l11 + 1312) & 0xFFFFFFFF) + 336) & 0xFFFFFFFF;
$l27 = ($l11 + 1720) & 0xFFFFFFFF;
$l28 = ($l11 + 1696) & 0xFFFFFFFF;
$l29 = ($l11 + 1520) & 0xFFFFFFFF;
$l30 = ($l11 + 1760) & 0xFFFFFFFF;
$l31 = ((($l11 + 1312) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l32 = ($l11 + 1744) & 0xFFFFFFFF;
$l2 = ($l11 + 1600) & 0xFFFFFFFF;
$l5 = ($l11 + 1552) & 0xFFFFFFFF;
$l33 = ($l11 + 1992) & 0xFFFFFFFF;
$l34 = ($l11 + 1888) & 0xFFFFFFFF;
$l35 = ($l11 + 1776) & 0xFFFFFFFF;
$l36 = ($l11 + 1993) & 0xFFFFFFFF;
$l37 = ((($l11 + 1240) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l38 = ((($l11 + 1240) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l6 = ($l11 + 1624) & 0xFFFFFFFF;
$l9 = ((($l11 + 1312) & 0xFFFFFFFF) + 264) & 0xFFFFFFFF;
$l39 = ($l11 + 1672) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = (namespace\__loadI64($l11 + 2024));
if ((($l40 === 0))) { goto B104; }
$l41 = (\is_int($v64 = $l40 + -1) ? $v64 : namespace\__add64($l40, -1));
namespace\__storeI64($l11 + 2024, $l41);
$t5 = namespace\__loadI32($l11 + 2016);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1312) & 0xFFFFFFFF, ($t5 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF, 704);
if ((((namespace\__loadI328U($l11 + 2003)) === 0))) { goto B100; }
namespace\__storeI328($l11 + 2003, 0);
$t8 = namespace\__loadI32($l11 + 1972);
$t9 = namespace\__loadI328U($l11 + 2004);
$t10 = namespace\__loadI328U($l11 + 2005);
$t11 = namespace\__loadF64($l11 + 1928);
$t12 = namespace\__loadF64($l11 + 1936);
$t13 = namespace\__loadF64($l11 + 1944);
F2122::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $t8, $t9, $t10, $t11, $t12, $t13);
$l41 = (namespace\__loadI64($l11 + 1680));
if ((($l41 === 0))) { goto B100; }
$l8 = (namespace\__loadI32($l11 + 1672));
namespace\__storeI64($l39, 0);
namespace\__storeI64($l39 + 8, 0);
$l42 = (namespace\__loadI64($l11 + 1688));
namespace\__storeI64($l39 + 16, 0);
$l43 = (namespace\__loadI64($l11 + 1584));
if ((($l43 === 0))) { goto B103; }
$l12 = ((namespace\__loadI32($l11 + 1576)) + (namespace\__mul32((($l43 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64((($l12 + 4294967200) & 0xFFFFFFFF)));
$l4 = (namespace\__loadF64((($l12 + 4294967192) & 0xFFFFFFFF)));
$l12 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B146; }
namespace\__storeI328($l11 + 1048, (namespace\__loadI328U((($l12 + 32) & 0xFFFFFFFF))));
namespace\__storeF64($l11 + 1040, (namespace\__loadF64((($l12 + 24) & 0xFFFFFFFF))));
namespace\__storeF64($l11 + 1032, (namespace\__loadF64((($l12 + 16) & 0xFFFFFFFF))));
$t27 = namespace\__loadF64($l12);
namespace\__storeF64($l11 + 1016, $l4 + $t27);
$t28 = namespace\__loadF64((($l12 + 8) & 0xFFFFFFFF));
namespace\__storeF64($l11 + 1024, $l7 + $t28);
F967::run($l6, ($l11 + 1016) & 0xFFFFFFFF);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
B146:
if ((($l42 === 0))) { goto B100; }
goto B101;
B104:
$t30 = namespace\__loadI32($l11 + 2016);
$t31 = namespace\__loadI64($l11 + 2032);
F2123::run($t30, 0, $t31);
F2124::run($l0, $l14);
$l12 = (namespace\__loadI32($l0 + 4644));
$l9 = ($l12 + 4294967286) & 0xFFFFFFFF;
if ((($l9 > $l12))) { goto B102; }
namespace\__storeI32($l0 + 4644, $l9);
$__bloodpdfEngineG0 = ($l11 + 5760) & 0xFFFFFFFF;
return;
B103:
if (((((int)(($l42 === 0))) === 0))) { goto B101; }
goto B100;
B102:
namespace\f45(812440962, 719);
namespace\__trap();
B101:
namespace\f85($l8);
B100:
$l44 = 0;
$t35 = namespace\__loadI64($l0 + 2432);
$l12 = (namespace\__loadI32($l11 + 1952));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B194; }
$l44 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B194:
$l45 = ($l40 & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l11 + 2176) & 0xFFFFFFFF, 0, 48);
$l40 = $l44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (namespace\__loadI32($l11 + 1968));
$l8 = (int)(($l12 !== 4294967295));
if (($l8)) { goto B222; }
if ((((namespace\__loadI64($l11 + 1704)) === 0))) { goto B221; }
B222:
if (((namespace\__loadI32($l0 + 4636)))) { goto B220; }
if ((($l12 === 4294967295))) { goto B235; }
$l41 = (namespace\__loadI64($l11 + 1584));
if ((($l41 === 0))) { goto B235; }
$l8 = ($l41 & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l11 + 1576));
if ((((namespace\__loadI64($l11 + 1592)) !== 0))) { goto B245; }
namespace\__store24($l11 + 2632, 0, $l41, $l12);
namespace\f519(($l11 + 2632) & 0xFFFFFFFF, $l41, $l41, 140877403);
namespace\__storeI32($l11 + 1580, 0);
namespace\__storeI64($l11 + 1592, (namespace\__loadI64($l11 + 2648)));
namespace\__storeI64($l11 + 1584, (namespace\__loadI64($l11 + 2640)));
$l12 = (namespace\__loadI32($l11 + 2632));
namespace\__storeI32($l11 + 1576, $l12);
B245:
$t55 = F1221::run($l0, $l1, ((($l12 + ((($l8 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, 0);
B235:
namespace\__storeI32($l11 + 1968, 4294967295);
if ((((namespace\__loadI64($l11 + 1704)) === 0))) { goto B266; }
namespace\__storeI64($l11 + 1704, 0);
B266:
if ((((namespace\__loadI64($l11 + 1728)) === 0))) { goto B221; }
namespace\__storeI64($l11 + 1728, 0);
B221:
namespace\__storeI328($l11 + 1160, 0);
if ((((namespace\__loadI328U($l11 + 1514)) !== 1))) { goto B217; }
$t62 = namespace\__loadI32($l11 + 1952);
F881::run(($l11 + 24) & 0xFFFFFFFF, $l0, $t62);
$l41 = (namespace\__loadI64($l11 + 24));
if (((($l41 & 255) !== 1))) { goto B218; }
$l41 = (($l41 >> 32) & 4294967295);
$t65 = namespace\__loadI64($l0 + 736);
if (((($l41 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B219; }
namespace\f48(1892763002, 9);
namespace\__trap();
B220:
if (($l8)) { goto B294; }
$l41 = (namespace\__loadI64($l11 + 1728));
if (((((int)(($l41 === 0))) === 0))) { goto B298; }
$l41 = 1;
goto B297;
B298:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
namespace\__storeI64($l11 + 1728, $l41);
$l41 = (namespace\__loadI6432U((((namespace\__loadI32($l11 + 1720)) + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << (32 & 63);
B297:
$l41 = ((($l41 & 1) === 0)) ? ($l41 | 1) : 0;
if (((($l41 & 1) === 0))) { goto B312; }
$l12 = (((($l41 >> 32) & 4294967295)) & 0xFFFFFFFF);
F881::run(($l11 + 40) & 0xFFFFFFFF, $l0, $l12);
if ((((namespace\__loadI648U($l11 + 40)) === 0))) { goto B312; }
$t75 = namespace\__loadF64($l11 + 1440);
$t76 = namespace\__loadF64($l11 + 1472);
$t77 = namespace\__loadF64($l11 + 1464);
$t78 = namespace\__loadI328U($l11 + 1507);
$t79 = namespace\__loadI328U($l11 + 1998);
F1197::run($l0, $l1, $l12, 0, $l5, $t75, $t76, $t77, $l34, $l2, $l9, $l6, $l32, $l35, $l36, $l33, $t78 | $t79);
B312:
$l41 = (namespace\__loadI64($l11 + 1704));
if (((((int)(($l41 === 0))) === 0))) { goto B329; }
$l41 = 1;
goto B328;
B329:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
namespace\__storeI64($l11 + 1704, $l41);
$l41 = (namespace\__loadI6432U((((namespace\__loadI32($l11 + 1696)) + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << (32 & 63);
B328:
$l41 = ((($l41 & 1) === 0)) ? ($l41 | 1) : 0;
namespace\__storeI32($l11 + 1968, ((($l41 & 1) === 0)) ? 4294967295 : ((((($l41 >> 32) & 4294967295)) & 0xFFFFFFFF)));
continue 1;
B294:
$t84 = namespace\__loadI64($l0 + 2648);
$l41 = $l12;
if ((!(($l41 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B348; }
$t86 = namespace\__loadI32($l0 + 2640);
$l8 = (($l12 * 28) & 0xFFFFFFFF);
namespace\__storeI32($l11 + 1968, (namespace\__loadI32((((($t86 + $l8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF))));
$t88 = namespace\__loadI32($l11 + 1988);
if ((($l12 === $t88))) { continue 1; }
$l13 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF)));
if ((($l13 === 3))) { continue 1; }
if ((((namespace\__loadI328U($l11 + 2000)) !== 1))) { goto B347; }
if ((($l13 !== 1))) { continue 1; }
$l46 = (namespace\__loadI328U($l11 + 2002));
if (((((F528::run($l17, $l12, 1229368)) & 1) === 0))) { continue 1; }
if (($l46 & 1)) { continue 1; }
namespace\__storeI328($l11 + 2002, 1);
goto B209;
B348:
namespace\__storeI32($l11 + 1968, 4294967295);
$t100 = namespace\__loadI32($l11 + 1988);
if ((($l12 === $t100))) { continue 1; }
namespace\f48(70438701, 160);
namespace\__trap();
B347:
if ((($l13 !== 2))) { goto B209; }
F517::run(($l11 + 224) & 0xFFFFFFFF, $l17, $l12);
$l42 = (namespace\__loadI64($l11 + 240));
namespace\__storeI64($l11 + 2520, $l42);
namespace\__storeI64($l11 + 2512, (namespace\__loadI64($l11 + 232)));
namespace\__storeI64($l11 + 2504, (namespace\__loadI64($l11 + 224)));
if ((((namespace\__loadI64($l11 + 1608)) !== 0))) { goto B397; }
if (((((F1495::run(($l11 + 2504) & 0xFFFFFFFF)) & 1) === 0))) { goto B397; }
if (((((namespace\__loadI328U($l11 + 1509)) & 1) === 0))) { goto B397; }
if ((($l42 < 1))) { continue 1; }
namespace\f64(($l11 + 2504) & 0xFFFFFFFF);
continue 1;
B397:
$l42 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 2104, $l42);
namespace\__storeI64($l11 + 2096, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l11 + 2088, (namespace\__loadI64($l5)));
if ((($l42 > 0))) { goto B420; }
if ((($l42 !== -5764607523034234880))) { goto B419; }
B420:
namespace\f73(($l11 + 2088) & 0xFFFFFFFF);
$l42 = (namespace\__loadI64($l11 + 2104));
B419:
$l13 = 0;
$t119 = namespace\__loadI64($l0 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t119 ^ \PHP_INT_MIN)))) { goto B431; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B431:
$l43 = (namespace\__loadI64($l0 + 736));
$l12 = (($l13 === 4294967295)) ? $l44 : ((!(($l13 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN))) ? $l44 : $l13);
if ((!(($l12 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B216; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1188::run(($l11 + 2472) & 0xFFFFFFFF, $l1, $l13);
$t126 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t126 ^ \PHP_INT_MIN)))) { goto B215; }
$t129 = namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1189::run($l2, $l1, ($l11 + 2504) & 0xFFFFFFFF, $l13, $l12, $t129, ($l11 + 2088) & 0xFFFFFFFF, 0, 1, ($l11 + 2472) & 0xFFFFFFFF, $l23);
if ((($l42 < 1))) { goto B453; }
namespace\f64(($l11 + 2088) & 0xFFFFFFFF);
B453:
if ((((namespace\__loadI64($l11 + 2520)) < 1))) { continue 1; }
namespace\f64(($l11 + 2504) & 0xFFFFFFFF);
continue 1;
B219:
$l12 = ((namespace\__loadI32($l0 + 728)) + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t134 = namespace\__loadF64($l11 + 1424);
$l7 = (namespace\f253(($l12 + 1592) & 0xFFFFFFFF, $t134));
$l8 = (namespace\__loadI328U($l12 + 3035));
if ((($l8 > 8))) { goto B472; }
if ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 336)) { goto B471; }
B472:
$l13 = 0;
if (((((int)(((\abs($l7)) < (0.001)))) === 0))) { goto B469; }
if ((($l8 === 1))) { goto B470; }
goto B469;
B471:
$l13 = 0;
if (((((int)(((\abs($l7)) < (0.001)))) === 0))) { goto B469; }
B470:
$l13 = 1;
B469:
if ((((namespace\__loadI328U($l12 + 3086)) !== 1))) { goto B218; }
if ((($l8 === 20))) { goto B218; }
$l45 = (namespace\__loadI328U($l12 + 3088));
if ((((((int)(($l45 !== 0))) | $l13) === 0))) { goto B218; }
if (((F1206::run($l8)) & 1)) { goto B218; }
if (((namespace\__loadI328U($l12 + 3087)))) { goto B218; }
if (((((namespace\__loadI328U($l12 + 3036)) & 6) === 2))) { goto B218; }
F1173::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l44);
$t153 = namespace\__loadI32($l11 + 1624);
$l41 = (namespace\__loadI64($l11 + 1632));
$l7 = (F965::run((($l41 === 0)) ? 1299392 : $t153, $l41, $l45, -1.0E+18));
$t156 = namespace\__loadF64($l11 + 1776);
$t157 = namespace\__loadF64($l11 + 1784);
$l12 = (namespace\__loadI328U($l11 + 1993));
$l3 = ($l12) ? ($t156 + $t157) : (0.0);
$t159 = namespace\__loadF64($l11 + 1888);
$l4 = $l3 + $t159;
if (((((int)(($l7 > (-1.0E+18)))) === 0))) { goto B524; }
if ((($l12 === 0))) { goto B524; }
$t162 = namespace\__loadF64($l11 + 1448);
if (((((int)(($l7 >= (($l3 + $t162) + (-0.01))))) === 0))) { goto B524; }
$l13 = 1;
B524:
if ((($l7 > ($l4 + (0.0001))))) { goto B534; }
if (((($l13 & $l12) === 0))) { goto B218; }
B534:
if ((($l7 > $l4))) { goto B540; }
if ((($l4 != $l4))) { goto B540; }
if ((($l7 == $l4))) { goto B545; }
$l7 = $l4;
goto B540;
B545:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
B540:
namespace\__storeI64($l35, 0);
namespace\__storeI64($l35 + 8, 0);
namespace\__storeI328($l11 + 1993, 0);
namespace\__storeF64($l11 + 1888, $l7);
B218:
$t169 = namespace\__loadI32($l11 + 1952);
$t170 = namespace\__loadF64($l11 + 1440);
$t171 = namespace\__loadF64($l11 + 1472);
$t172 = namespace\__loadF64($l11 + 1464);
$t173 = namespace\__loadI328U($l11 + 1507);
$t174 = namespace\__loadI328U($l11 + 1998);
F1197::run($l0, $l1, $t169, 0, $l5, $t170, $t171, $t172, $l34, $l2, $l9, $l6, $l32, $l35, $l36, $l33, $t173 | $t174);
B217:
$t175 = namespace\__loadI32($l11 + 1600);
$l41 = (namespace\__loadI64($l11 + 1608));
if (((((F1174::run((($l41 === 0)) ? 1299392 : $t175, $l41)) & 1) === 0))) { goto B567; }
F1173::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l44);
goto B566;
B567:
F1175::run($l2);
if ((((namespace\__loadI328U($l11 + 1993)) !== 1))) { goto B566; }
if (((namespace\__loadI328U($l11 + 1508)))) { goto B582; }
if (((((namespace\__loadI328U($l11 + 1998)) & 1) === 0))) { goto B581; }
B582:
$t185 = namespace\__loadF64($l11 + 1776);
$t186 = namespace\__loadF64($l11 + 1784);
$t187 = namespace\__loadF64($l11 + 1888);
namespace\__storeF64($l11 + 1888, ($t185 + $t186) + $t187);
goto B566;
B581:
if (((namespace\__loadI328U($l11 + 1510)))) { goto B566; }
if (((namespace\__loadI328U($l11 + 1504)) & 1)) { goto B566; }
$t192 = namespace\__loadF64($l11 + 1888);
$t193 = namespace\__loadF64($l11 + 1448);
$l7 = $t192 - $t193;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B603; }
if ((($l7 != (0.0)))) { goto B602; }
B603:
$l7 = 0.0;
B602:
$t196 = namespace\__loadI64($l0 + 736);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t196 ^ \PHP_INT_MIN)))) { goto B214; }
if ((((namespace\__loadI328U($l11 + 1408)) !== 1))) { goto B618; }
$t200 = namespace\__loadF64($l11 + 1416);
$t201 = namespace\__loadF64($l11 + 1456);
$l4 = $t200 - $t201;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B622; }
if ((($l4 != (0.0)))) { goto B617; }
B622:
$l4 = 0.0;
goto B617;
B618:
$l12 = ((namespace\__loadI32($l0 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t205 = namespace\__loadI328U((($l12 + 3035) & 0xFFFFFFFF));
$t206 = namespace\__loadF64($l11 + 1424);
$t207 = namespace\__loadF64($l11 + 1832);
$l4 = (F956::run((int)(($t205 === 14)), $l12, $l7, $t206, $t207, ($l11 + 1312) & 0xFFFFFFFF, $l31));
B617:
if (((((int)(((\abs(($l4 - $l7))) <= (0.001)))) === 0))) { goto B566; }
$t210 = namespace\__loadF64($l11 + 1760);
$t211 = namespace\__loadF64($l11 + 1768);
$t212 = namespace\__loadF64($l11 + 1776);
$t213 = namespace\__loadF64($l11 + 1784);
F1215::run(($l11 + 8) & 0xFFFFFFFF, $t210, $t211, $t212, $t213);
namespace\__storeF64($l11 + 1768, (namespace\__loadF64($l11 + 16)));
namespace\__storeF64($l11 + 1760, (namespace\__loadF64($l11 + 8)));
B566:
$t216 = namespace\__loadF64($l11 + 1744);
$t217 = namespace\__loadF64($l11 + 1752);
namespace\__storeF64($l11 + 1520, $t216 + $t217);
$t218 = namespace\__loadF64($l11 + 1760);
$t219 = namespace\__loadF64($l11 + 1768);
namespace\__storeF64($l11 + 1536, $t218 + $t219);
if ((((namespace\__loadI328U($l11 + 1506)) !== 1))) { goto B212; }
$l41 = (namespace\__loadI64($l11 + 1632));
$l40 = (namespace\__loadI64($l11 + 1840));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B213; }
$l41 = (\is_int($v64 = $l41 - $l40) ? $v64 : namespace\__sub64($l41, $l40));
$l12 = ((((namespace\__loadI32($l11 + 1624)) + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l11 + 1888));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 !== 0))) { goto B676; }
$t228 = namespace\__loadI32($l11 + 1600);
$t229 = namespace\__loadI64($l11 + 1608);
$t230 = namespace\__loadI64($l11 + 1616);
F1181::run($t228, $t229, $t230);
namespace\__zero24($l2);
if ((((namespace\__loadI64($l11 + 1688)) === 0))) { goto B686; }
namespace\f85((namespace\__loadI6432U($l11 + 1672)));
B686:
namespace\__zero24($l39);
if ((((namespace\__loadI64($l11 + 1712)) === 0))) { goto B696; }
namespace\f85((namespace\__loadI6432U($l11 + 1696)));
B696:
namespace\__zero24($l28);
if (((((int)(((namespace\__loadI64($l11 + 1736)) === 0))) === 0))) { goto B211; }
goto B210;
B676:
$t239 = namespace\__loadF64((($l12 + 4294967280) & 0xFFFFFFFF));
$t240 = namespace\__loadF64($l12);
$l7 = $t239 + $t240;
if ((($l4 > $l7))) { goto B711; }
if ((($l7 != $l7))) { goto B711; }
if ((($l4 == $l7))) { goto B719; }
$l4 = $l7;
goto B711;
B719:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B711:
namespace\__storeF64($l11 + 1888, $l4);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
B216:
namespace\f48(70438701, 246);
namespace\__trap();
B215:
namespace\f48(70438701, 265);
namespace\__trap();
B214:
namespace\f48(812440962, 297);
namespace\__trap();
B213:
$t244 = namespace\__loadI32($l11 + 1600);
$t245 = namespace\__loadI64($l11 + 1608);
$t246 = namespace\__loadI64($l11 + 1616);
F1181::run($t244, $t245, $t246);
namespace\__zero24($l2);
if ((((namespace\__loadI64($l11 + 1688)) === 0))) { goto B749; }
namespace\f85((namespace\__loadI6432U($l11 + 1672)));
B749:
namespace\__zero24($l39);
if ((((namespace\__loadI64($l11 + 1712)) === 0))) { goto B759; }
namespace\f85((namespace\__loadI6432U($l11 + 1696)));
B759:
namespace\__zero24($l28);
if (((((int)(((namespace\__loadI64($l11 + 1736)) === 0))) === 0))) { goto B211; }
goto B210;
B212:
$t255 = namespace\__loadI32($l11 + 1600);
$t256 = namespace\__loadI64($l11 + 1608);
$t257 = namespace\__loadI64($l11 + 1616);
F1181::run($t255, $t256, $t257);
namespace\__zero24($l2);
if ((((namespace\__loadI64($l11 + 1688)) === 0))) { goto B781; }
namespace\f85((namespace\__loadI6432U($l11 + 1672)));
B781:
namespace\__zero24($l39);
if ((((namespace\__loadI64($l11 + 1712)) === 0))) { goto B791; }
namespace\f85((namespace\__loadI6432U($l11 + 1696)));
B791:
namespace\__zero24($l28);
if ((((namespace\__loadI64($l11 + 1736)) === 0))) { goto B210; }
B211:
namespace\f85((namespace\__loadI6432U($l11 + 1720)));
B210:
namespace\__zero24($l27);
if (((namespace\__loadI328U($l11 + 1506)))) { goto B816; }
$l42 = (namespace\__loadI64($l11 + 2024));
if ((($l42 === 0))) { goto B815; }
$l41 = (namespace\__loadI64($l11 + 1840));
$l40 = (namespace\__loadI64($l11 + 1632));
$l40 = ((($l40 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l40;
$l12 = namespace\__mul32((($l41 & 0xFFFFFFFF)), 40);
$l8 = ((((namespace\__loadI32($l11 + 2016)) + (namespace\__mul32((($l42 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF) + 4294966952) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l41))) { goto B814; }
$t275 = namespace\__loadI64($l11 + 1632);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t275 ^ \PHP_INT_MIN)))) { goto B813; }
$t277 = namespace\__loadI32($l11 + 1624);
F967::run($l8, ($t277 + $l12) & 0xFFFFFFFF);
$l12 = ($l12 + 40) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
continue 1;
}
B816:
if ((((namespace\__loadI64($l11 + 1640)) === 0))) { goto B811; }
goto B812;
B815:
if (((((int)(((namespace\__loadI64($l11 + 1640)) === 0))) === 0))) { goto B812; }
goto B811;
B814:
if (((((int)(((namespace\__loadI64($l11 + 1640)) === 0))) === 0))) { goto B812; }
goto B811;
B813:
namespace\f48(812440962, 429);
namespace\__trap();
B812:
namespace\f85((namespace\__loadI6432U($l11 + 1624)));
B811:
namespace\__zero24($l6);
$l42 = (namespace\__loadI64($l11 + 1656));
$l8 = (namespace\__loadI32($l11 + 1648));
namespace\__storeI64($l26 + 8, 0);
$l40 = (namespace\__loadI64($l11 + 1664));
namespace\__storeI64($l26 + 16, 0);
namespace\__storeI64($l26, 0);
$l41 = $l42;
$l12 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B881; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1056) & 0xFFFFFFFF, $l12, 104);
if ((($l40 !== 0))) { goto B887; }
F310::run(($l11 + 1056) & 0xFFFFFFFF);
B887:
namespace\f114($l9, ($l11 + 1056) & 0xFFFFFFFF);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
B881:
$l41 = (namespace\__loadI64(0 + 1299160));
$l43 = $l41 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l43 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l43 + 1) ? $v64 : namespace\__add64($l43, 1)))) | ($l41 & -4294967296));
namespace\f154($l8, ($l8) ? ((($l40 === 0)) ? $l42 : 0) : $l42, $l40);
namespace\__storeI6432(0 + 1299160, $l41);
$l8 = (namespace\__loadI32($l0 + 4640));
$l41 = (namespace\__loadI64($l11 + 2024));
$l12 = ($l8 + (($l41 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l12 < $l8))) { goto B906; }
namespace\__storeI32($l0 + 4640, $l12);
if ((($l41 === 0))) { goto B920; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
if ((((namespace\__loadI328U($l11 + 2011)) !== 1))) { goto B924; }
if ((((namespace\__loadI32($l11 + 1980)) === 4294967295))) { goto B924; }
namespace\__storeI328((((((namespace\__loadI32($l11 + 2016)) + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 704))) & 0xFFFFFFFF) + 699) & 0xFFFFFFFF), 1);
B924:
if ((((namespace\__loadI328U($l11 + 2010)) !== 1))) { goto B934; }
if ((((namespace\__loadI32($l11 + 1984)) !== 4294967295))) { goto B919; }
B934:
$l12 = ($l41 & 0xFFFFFFFF);
$l13 = (namespace\__loadI32($l11 + 2016));
goto B918;
B920:
$l41 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l40 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l42 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l11 + 248, $l41);
namespace\__storeI64($l11 + 256, $l40);
namespace\__storeI64($l11 + 264, $l42);
$t308 = namespace\__loadI32($l11 + 1952);
$t309 = namespace\__loadF64($l11 + 1832);
$t310 = namespace\__loadF64($l11 + 1888);
$t311 = namespace\__loadI64($l11 + 1848);
$t312 = namespace\__loadI64($l11 + 1856);
F2125::run($l0, $l1, $t308, ($l11 + 1312) & 0xFFFFFFFF, $l29, $t309, $t310, $t311, $t312, $l5, ($l11 + 248) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 1568)) < 1))) { goto B965; }
namespace\f64($l5);
B965:
namespace\__zero24($l5);
$t315 = namespace\__loadF64($l11 + 1920);
$t316 = namespace\__loadF64($l11 + 1912);
if (((((int)(($t315 > $t316))) === 0))) { goto B915; }
$l41 = (namespace\__loadI64($l10 + 8));
if ((($l41 === 0))) { goto B915; }
$l13 = ($l41 & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l10));
if ((((namespace\__loadI64($l10 + 16)) !== 0))) { goto B985; }
namespace\__store24($l11 + 2632, 0, $l41, $l12);
namespace\f519(($l11 + 2632) & 0xFFFFFFFF, $l41, $l41, 1624881925);
$l12 = (namespace\__loadI32($l11 + 2632));
$l41 = (namespace\__loadI64($l11 + 2640));
namespace\__store24($l10, (namespace\__loadI64($l11 + 2648)), $l41, $l12);
B985:
$l41 = (F148::run(((($l12 + ((($l13 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, $l18));
$l40 = (namespace\__loadI64($l0 + 4112));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B904; }
$l13 = (namespace\__loadI32($l0 + 4104));
$l7 = (namespace\__loadF64($l11 + 1904));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B916; }
namespace\__store24($l11 + 2632, 0, $l40, $l13);
namespace\f149(($l11 + 2632) & 0xFFFFFFFF, $l40, $l40, 1624881925);
goto B917;
B919:
$l13 = (namespace\__loadI32($l11 + 2016));
$l12 = ($l41 & 0xFFFFFFFF);
namespace\__storeI328((((($l13 + ((($l12 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 698) & 0xFFFFFFFF), 1);
B918:
$l41 = (namespace\__loadI64($l32));
$l12 = ($l13 + ((($l12 * 704) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t335 = namespace\__loadI64($l32 + 8);
namespace\__storeI64((($l12 + 488) & 0xFFFFFFFF), $t335);
namespace\__storeI64((($l12 + 480) & 0xFFFFFFFF), $l41);
$l41 = (namespace\__loadI64($l30));
$t337 = namespace\__loadI64($l30 + 8);
namespace\__storeI64((($l12 + 504) & 0xFFFFFFFF), $t337);
namespace\__storeI64((($l12 + 496) & 0xFFFFFFFF), $l41);
namespace\__storeI328((($l12 + 682) & 0xFFFFFFFF), 1);
$l13 = (namespace\__loadI328U($l11 + 1995));
namespace\__storeI328((($l12 + 684) & 0xFFFFFFFF), 1);
namespace\__storeI328((($l12 + 685) & 0xFFFFFFFF), $l13 ^ 1);
$l41 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l40 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l42 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
$l43 = (namespace\__loadI64($l11 + 1856));
$l47 = (namespace\__loadI64($l11 + 1848));
$l7 = (namespace\__loadF64($l11 + 1888));
$l4 = (namespace\__loadF64($l11 + 1832));
$l13 = (namespace\__loadI32($l11 + 1952));
namespace\__storeI64($l11 + 288, $l42);
namespace\__storeI64($l11 + 280, $l40);
namespace\__storeI64($l11 + 272, $l41);
$l44 = ($l12 + 264) & 0xFFFFFFFF;
F2125::run($l0, $l1, $l13, ($l11 + 1312) & 0xFFFFFFFF, $l29, $l4, $l7, $l47, $l43, $l5, ($l11 + 272) & 0xFFFFFFFF, $l44);
if ((((namespace\__loadI64($l11 + 1568)) < 1))) { goto B1069; }
namespace\f64($l5);
B1069:
namespace\__zero24($l5);
$t349 = namespace\__loadF64($l11 + 1920);
$t350 = namespace\__loadF64($l11 + 1912);
if (((((int)(($t349 > $t350))) === 0))) { goto B915; }
$l46 = ($l12 + 272) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l46));
if ((($l41 === 0))) { goto B915; }
$l13 = (namespace\__loadI32($l44));
$l45 = ($l41 & 0xFFFFFFFF);
$l48 = ($l12 + 280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l48)) !== 0))) { goto B1090; }
namespace\__store24($l11 + 2632, 0, $l41, $l13);
namespace\f519(($l11 + 2632) & 0xFFFFFFFF, $l41, $l41, 1624881925);
$l13 = (namespace\__loadI32($l11 + 2632));
$l41 = (namespace\__loadI64($l11 + 2640));
namespace\__storeI64($l48, (namespace\__loadI64($l11 + 2648)));
namespace\__storeI64($l46, $l41);
namespace\__storeI32((($l12 + 268) & 0xFFFFFFFF), 0);
namespace\__storeI32($l44, $l13);
B1090:
$l41 = (F148::run(((($l13 + ((($l45 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, $l18));
$l40 = (namespace\__loadI64($l0 + 4112));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B905; }
$l13 = (namespace\__loadI32($l0 + 4104));
$l7 = (namespace\__loadF64($l11 + 1904));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B916; }
namespace\__store24($l11 + 2632, 0, $l40, $l13);
namespace\f149(($l11 + 2632) & 0xFFFFFFFF, $l40, $l40, 1624881925);
B917:
$l13 = (namespace\__loadI32($l11 + 2632));
$l40 = (namespace\__loadI64($l11 + 2640));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l11 + 2648)), $l40, $l13);
B916:
$l12 = namespace\__mul32((($l41 & 0xFFFFFFFF)), 696);
namespace\__storeF64((((($l13 + $l12) & 0xFFFFFFFF) + 608) & 0xFFFFFFFF), $l7);
$t370 = namespace\__loadI32($l18);
$t371 = namespace\__loadF64($l11 + 1912);
namespace\__storeF64((((($t370 + $l12) & 0xFFFFFFFF) + 616) & 0xFFFFFFFF), $t371);
$t372 = namespace\__loadI32($l18);
$t373 = namespace\__loadF64($l11 + 1920);
namespace\__storeF64((((($t372 + $l12) & 0xFFFFFFFF) + 624) & 0xFFFFFFFF), $t373);
B915:
namespace\__storeI32($l0 + 4640, $l8);
if ((((namespace\__loadI328U($l11 + 2009)) !== 1))) { goto B1149; }
namespace\__storeI32($l0 + 4636, (namespace\__loadI32($l11 + 1976)));
B1149:
$t377 = namespace\__loadI32($l11 + 1956);
F1359::run($l0, $t377);
$t378 = namespace\__loadI328U($l11 + 2006);
F1529::run($l0, $t378);
continue 2;
B906:
namespace\f45(812440962, 453);
namespace\__trap();
B905:
namespace\f48(812440962, 591);
namespace\__trap();
B904:
namespace\f48(812440962, 664);
namespace\__trap();
B209:
F872::run(($l11 + 200) & 0xFFFFFFFF, $l17, $l12);
$l42 = (namespace\__loadI64($l11 + 216));
namespace\__storeI64($l11 + 2464, $l42);
$l43 = (namespace\__loadI64($l11 + 208));
namespace\__storeI64($l11 + 2456, $l43);
namespace\__storeI32($l11 + 2452, (namespace\__loadI32($l11 + 204)));
$l46 = (namespace\__loadI32($l11 + 200));
namespace\__storeI32($l11 + 2448, $l46);
if ((($l13 !== 1))) { goto B1184; }
if (((((F1356::run(($l11 + 2448) & 0xFFFFFFFF)) & 1) === 0))) { goto B1183; }
B1184:
if ((($l42 < 1))) { continue 1; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
continue 1;
B1183:
if (((namespace\__loadI328U($l11 + 1504)))) { goto B1206; }
$l13 = 0;
$l47 = (namespace\__loadI64($l0 + 2432));
$l48 = (namespace\__loadI32($l11 + 1952));
$l49 = $l48;
if ((!(($l49 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B1211; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l48 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1211:
$l50 = (namespace\__loadI64($l0 + 736));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1200; }
$l51 = (namespace\__loadI32($l0 + 728));
$l13 = ($l51 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadF64($l13 + 2928)) > (0.001)))) { goto B1206; }
if ((((namespace\__loadI328U($l13 + 3035)) === 14))) { goto B1206; }
$l52 = (namespace\__loadI64($l0 + 2648));
if ((!(($l49 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B1201; }
$l53 = (namespace\__loadI32($l0 + 2640));
$l54 = (namespace\__loadI32((($l53 + ((($l48 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l54 === 4294967295))) { goto B1240; }
$l48 = 0;
if ((!(($l54 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B1248; }
$l48 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1248:
if ((!(($l48 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1202; }
$t411 = ((namespace\__loadI328U((((($l51 + ((($l48 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) + 4294967292) & 0xFFFFFFFF;
if ($t411 === 0) { goto B1206; } elseif ($t411 === 1) { goto B1206; } elseif ($t411 === 2) { goto B1206; } elseif ($t411 === 3) { goto B1206; } elseif ($t411 === 4) { goto B1240; } elseif ($t411 === 5) { goto B1240; } elseif ($t411 === 6) { goto B1240; } elseif ($t411 === 7) { goto B1240; } elseif ($t411 === 8) { goto B1240; } elseif ($t411 === 9) { goto B1240; } elseif ($t411 === 10) { goto B1257; } else { goto B1240; }
B1257:
$l48 = (namespace\__loadI328U((($l13 + 1488) & 0xFFFFFFFF)));
if ((($l48 === 2))) { goto B1206; }
if ((($l48 !== 3))) { goto B1240; }
if ((((namespace\__loadF64((($l13 + 1480) & 0xFFFFFFFF))) != (0.0)))) { goto B1206; }
B1240:
$l13 = 0;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B1273; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1273:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1203; }
$l48 = ($l51 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l48 + 3036)) & 6) === 2))) { goto B1206; }
$l51 = (namespace\__loadI328U((($l48 + 1488) & 0xFFFFFFFF)));
if ((($l51 === 2))) { goto B1286; }
if ((($l51 !== 3))) { goto B1291; }
if ((((namespace\__loadF64((($l48 + 1480) & 0xFFFFFFFF))) != (0.0)))) { goto B1286; }
B1291:
$l51 = (namespace\__loadI328U((($l48 + 1560) & 0xFFFFFFFF)));
if ((($l51 === 2))) { goto B1286; }
if ((($l51 !== 3))) { goto B1302; }
if ((((namespace\__loadF64((($l48 + 1552) & 0xFFFFFFFF))) != (0.0)))) { goto B1286; }
B1302:
$l51 = (namespace\__loadI328U((($l48 + 1584) & 0xFFFFFFFF)));
if ((($l51 === 2))) { goto B1286; }
if ((($l51 !== 3))) { goto B1206; }
if ((((namespace\__loadF64((($l48 + 1576) & 0xFFFFFFFF))) == (0.0)))) { goto B1206; }
B1286:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B1204; }
$l48 = (namespace\__loadI328U((((($l53 + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF)));
F872::run(($l11 + 176) & 0xFFFFFFFF, $l17, $l12);
$l47 = (namespace\__loadI64($l11 + 192));
namespace\__storeI64($l11 + 2544, $l47);
namespace\__storeI64($l11 + 2536, (namespace\__loadI64($l11 + 184)));
namespace\__storeI64($l11 + 2528, (namespace\__loadI64($l11 + 176)));
$l48 = (F1169::run(($l11 + 2528) & 0xFFFFFFFF, $l48));
if ((($l47 < 1))) { goto B1333; }
namespace\f64(($l11 + 2528) & 0xFFFFFFFF);
B1333:
if (($l48 & 1)) { goto B1206; }
if ((((namespace\__loadI32($l0 + 4604)) === 0))) { goto B1340; }
$l48 = (namespace\f74($l16, 8, 339561363));
namespace\__storeI32($l48 + 4, $l13);
namespace\__storeI32($l48, $l12);
B1340:
$l48 = (F1539::run($l0, $l13, 0));
$l47 = (namespace\__loadI64($l0 + 2432));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B1205; }
$l13 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B1357; }
namespace\__store24($l11 + 2632, 0, $l47, $l13);
F569::run(($l11 + 2632) & 0xFFFFFFFF, $l47, $l47, 339561363);
$l13 = (namespace\__loadI32($l11 + 2632));
$l47 = (namespace\__loadI64($l11 + 2640));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l11 + 2648)), $l47, $l13);
B1357:
namespace\__storeI32((($l13 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l48);
B1206:
F2126::run($l0, $l12, 1);
$l13 = 0;
$t458 = namespace\__loadI64($l0 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t458 ^ \PHP_INT_MIN)))) { goto B1380; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1380:
$t462 = namespace\__loadI64($l0 + 736);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t462 ^ \PHP_INT_MIN)))) { goto B1388; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l48 = (namespace\__loadI328U($l13 + 3035));
$t466 = ($l48 + 4294967277) & 0xFFFFFFFF;
if ($t466 === 0) { goto B1393; } elseif ($t466 === 1) { goto B1394; } else { goto B1392; }
B1394:
if ((($l42 < 1))) { continue 1; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
continue 1;
B1393:
if ((($l42 < 1))) { goto B1407; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
B1407:
F880::run(($l11 + 160) & 0xFFFFFFFF, $l0, $l12);
if ((((namespace\__loadI648U($l11 + 160)) === 0))) { goto B1413; }
$t471 = namespace\__loadF64($l11 + 1440);
$t472 = namespace\__loadF64($l11 + 1472);
$t473 = namespace\__loadF64($l11 + 1464);
$t474 = namespace\__loadI328U($l11 + 1507);
$t475 = namespace\__loadI328U($l11 + 1998);
F1197::run($l0, $l1, $l12, 1, $l5, $t471, $t472, $t473, $l34, $l2, $l9, $l6, $l32, $l35, $l36, $l33, $t474 | $t475);
B1413:
$t476 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t476 ^ \PHP_INT_MIN)))) { goto B1424; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
if ((($l8 === 4294967295))) { goto B1424; }
$t481 = namespace\__loadI32($l11 + 1968);
namespace\f134($l28, $t481);
namespace\f134($l27, $l12);
namespace\__storeI32($l11 + 1968, $l8);
continue 1;
B1424:
F881::run(($l11 + 144) & 0xFFFFFFFF, $l0, $l12);
if ((((namespace\__loadI648U($l11 + 144)) === 0))) { continue 1; }
$t484 = namespace\__loadF64($l11 + 1440);
$t485 = namespace\__loadF64($l11 + 1472);
$t486 = namespace\__loadF64($l11 + 1464);
$t487 = namespace\__loadI328U($l11 + 1507);
$t488 = namespace\__loadI328U($l11 + 1998);
F1197::run($l0, $l1, $l12, 0, $l5, $t484, $t485, $t486, $l34, $l2, $l9, $l6, $l32, $l35, $l36, $l33, $t487 | $t488);
continue 1;
B1392:
$l54 = (namespace\__loadI328U($l13 + 3088));
$l53 = (namespace\__loadI328U($l13 + 3087));
$l51 = (namespace\__loadI328U($l13 + 3036));
if ((((namespace\__loadI32($l0 + 4644)) > 559))) { goto B1460; }
if (((((namespace\__loadI328U($l11 + 2001)) & 1) === 0))) { goto B1460; }
$l13 = (int)(($l42 < -6917529027641081856));
if ((((($l13) ? (((($l42 >> 56) & 255)) & 31) : $l43) !== 6))) { goto B1460; }
$t497 = namespace\f21(($l13) ? (($l11 + 2448) & 0xFFFFFFFF) : $l46, 1059674, 6);
$t498 = namespace\__loadI64($l11 + 1656);
if ((((int)(($t497 !== 0))) | ((int)(($t498 !== 0))))) { goto B1460; }
if (((($l51 & 6) === 2))) { goto B1460; }
if ((($l42 < 1))) { goto B1476; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
B1476:
$l13 = (namespace\__loadI32($l0 + 4640));
$l8 = ($l13 + $l45) & 0xFFFFFFFF;
if ((($l8 < $l13))) { goto B1457; }
namespace\__storeI32($l0 + 4640, $l8);
$t504 = namespace\__loadI64($l0 + 736);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t504 ^ \PHP_INT_MIN)))) { goto B1458; }
$l48 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
$l55 = (namespace\__loadF64($l11 + 1312));
$l4 = (namespace\__loadF64($l11 + 1344));
$l56 = (namespace\__loadF64($l11 + 1440));
$l3 = (namespace\__loadF64($l11 + 1472));
$t512 = namespace\__loadF64($l11 + 1464);
F1363::run(($l11 + 2632) & 0xFFFFFFFF, $l0, $l1, $l12, $l3, $t512, $l5);
$l8 = 0;
$t513 = namespace\__loadI64($l0 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t513 ^ \PHP_INT_MIN)))) { goto B1504; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1504:
$t517 = namespace\__loadI64($l0 + 736);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t517 ^ \PHP_INT_MIN)))) { goto B1459; }
$l12 = ((namespace\__loadI32($l0 + 728)) + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U((($l12 + 1632) & 0xFFFFFFFF)));
$l46 = (namespace\__loadI328U((($l12 + 1680) & 0xFFFFFFFF)));
if (($l46)) { goto B1520; }
$l57 = 0.0;
if (((($l8 & 255) === 0))) { goto B1519; }
goto B1197;
B1520:
$l57 = (namespace\f253(($l12 + 1664) & 0xFFFFFFFF, $l3));
if (($l8 & 255)) { goto B1197; }
$l7 = (namespace\__loadF64($l11 + 2656));
$l58 = (namespace\__loadF64($l11 + 2648));
goto B1196;
B1519:
$l57 = 0.0;
$l7 = (namespace\__loadF64($l11 + 2656));
$l58 = (namespace\__loadF64($l11 + 2648));
$l3 = ($l3 - $l58) * (0.5);
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B1196; }
if ((($l3 == (0.0)))) { goto B1196; }
$l57 = $l3;
goto B1196;
B1460:
$l13 = (namespace\__loadI32($l0 + 4640));
$l59 = ($l13 + $l45) & 0xFFFFFFFF;
if ((($l59 < $l13))) { goto B1553; }
namespace\__storeI32($l0 + 4640, $l59);
namespace\__storeI64($l11 + 2064, (namespace\__loadI64($l5)));
namespace\__storeI64($l11 + 2072, (namespace\__loadI64($l5 + 8)));
$l47 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 2080, $l47);
if ((($l47 > 0))) { goto B1568; }
if ((($l47 !== -5764607523034234880))) { goto B1567; }
B1568:
namespace\f73(($l11 + 2064) & 0xFFFFFFFF);
B1567:
namespace\__storeI64($l11 + 2440, (namespace\__loadI64($l11 + 2080)));
namespace\__storeI64($l11 + 2432, (namespace\__loadI64($l11 + 2072)));
namespace\__storeI64($l11 + 2424, (namespace\__loadI64($l11 + 2064)));
$l51 = (F2127::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l12, $l51, $l53, $l54, $l44, ($l11 + 2424) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l11 + 2440)) < 1))) { goto B1584; }
namespace\f64(($l11 + 2424) & 0xFFFFFFFF);
B1584:
if (((($l51 & 1) === 0))) { goto B1590; }
if ((($l42 < 1))) { goto B1198; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
goto B1198;
B1590:
if ((((($l48 + 4294967286) & 0xFFFFFFFF) > 7))) { goto B1199; }
if ((($l42 < 1))) { goto B1600; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
B1600:
namespace\__storeI32($l0 + 4640, $l13);
F1173::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l44);
namespace\f75(($l11 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, 140877403);
$l41 = (namespace\__loadI64($l11 + 112));
$l8 = (namespace\__loadI32($l11 + 104));
namespace\__storeI32($l8, $l12);
namespace\__storeI64($l11 + 2408, 1);
namespace\__storeI32($l11 + 2404, 0);
namespace\__storeI64($l11 + 2416, $l41);
namespace\__storeI32($l11 + 2400, $l8);
$l8 = (namespace\__loadI32($l11 + 1968));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== 4294967295))) { goto B1634; }
$l41 = (namespace\__loadI64($l11 + 1704));
if ((($l41 === 0))) { goto B1633; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
namespace\__storeI64($l11 + 1704, $l41);
$l8 = (namespace\__loadI32((((namespace\__loadI32($l11 + 1696)) + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B1621;
B1634:
$t557 = namespace\__loadI64($l0 + 2648);
$l41 = $l8;
if ((!(($l41 ^ \PHP_INT_MIN) < ($t557 ^ \PHP_INT_MIN)))) { goto B1632; }
$t559 = namespace\__loadI32($l0 + 2640);
$l46 = (($l8 * 28) & 0xFFFFFFFF);
$l13 = ($t559 + $l46) & 0xFFFFFFFF;
$t561 = (namespace\__loadI328U((($l13 + 26) & 0xFFFFFFFF)));
if ($t561 === 0) { goto B1633; } elseif ($t561 === 1) { goto B1652; } elseif ($t561 === 2) { goto B1653; } elseif ($t561 === 3) { goto B1654; } else { goto B1633; }
B1654:
$l8 = (namespace\__loadI32((($l13 + 8) & 0xFFFFFFFF)));
goto B1621;
B1653:
F517::run(($l11 + 56) & 0xFFFFFFFF, $l17, $l8);
$l42 = (namespace\__loadI64($l11 + 72));
namespace\__storeI64($l11 + 2144, $l42);
namespace\__storeI64($l11 + 2136, (namespace\__loadI64($l11 + 64)));
namespace\__storeI64($l11 + 2128, (namespace\__loadI64($l11 + 56)));
$l8 = (F1495::run(($l11 + 2128) & 0xFFFFFFFF));
if ((($l42 < 1))) { goto B1676; }
namespace\f64(($l11 + 2128) & 0xFFFFFFFF);
B1676:
if (((($l8 & 1) === 0))) { goto B1633; }
$t569 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t569 ^ \PHP_INT_MIN)))) { goto B1622; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l46) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
goto B1621;
B1652:
F872::run(($l11 + 80) & 0xFFFFFFFF, $l17, $l8);
$l42 = (namespace\__loadI64($l11 + 96));
namespace\__storeI64($l11 + 2392, $l42);
namespace\__storeI64($l11 + 2384, (namespace\__loadI64($l11 + 88)));
namespace\__storeI64($l11 + 2376, (namespace\__loadI64($l11 + 80)));
$l13 = (F1356::run(($l11 + 2376) & 0xFFFFFFFF));
if ((($l42 < 1))) { goto B1701; }
namespace\f64(($l11 + 2376) & 0xFFFFFFFF);
B1701:
if (((($l13 & 1) === 0))) { goto B1706; }
$t579 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t579 ^ \PHP_INT_MIN)))) { goto B1622; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l46) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
goto B1621;
B1706:
$l13 = 0;
$t583 = namespace\__loadI64($l0 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t583 ^ \PHP_INT_MIN)))) { goto B1718; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1718:
$t587 = namespace\__loadI64($l0 + 736);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t587 ^ \PHP_INT_MIN)))) { goto B1631; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l48 = (namespace\__loadI328U($l13 + 3035));
$t591 = ($l48 + 4294967277) & 0xFFFFFFFF;
if ($t591 === 0) { goto B1730; } elseif ($t591 === 1) { goto B1731; } else { goto B1729; }
B1731:
$t592 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t592 ^ \PHP_INT_MIN)))) { goto B1622; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l46) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
goto B1621;
B1730:
$t596 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t596 ^ \PHP_INT_MIN)))) { goto B1622; }
$l8 = ((namespace\__loadI32($l0 + 2640)) + $l46) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32((($l8 + 8) & 0xFFFFFFFF)));
$l8 = (namespace\__loadI32((($l8 + 4) & 0xFFFFFFFF)));
if ((($l8 !== 4294967295))) { goto B1754; }
$l8 = $l13;
goto B1621;
B1754:
namespace\f134($l28, $l13);
goto B1621;
B1729:
if (((((namespace\__loadI328U($l13 + 3036)) & 6) === 2))) { goto B1633; }
if (((namespace\__loadI328U($l13 + 3087)))) { goto B1633; }
if ((((($l48 + 4294967286) & 0xFFFFFFFF) > 7))) { goto B1633; }
namespace\f134(($l11 + 2400) & 0xFFFFFFFF, $l8);
$t607 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t607 ^ \PHP_INT_MIN)))) { goto B1622; }
$l8 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + $l46) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
goto B1621;
B1633:
$t611 = namespace\__loadI328U($l11 + 1992);
$t612 = namespace\__loadI328U($l11 + 1507);
$l13 = $t611 | $t612;
$l7 = (namespace\__loadF64($l11 + 1888));
$l4 = (namespace\__loadF64($l11 + 1472));
$l41 = (namespace\__loadI64($l11 + 1632));
if (((((int)(($l41 === 0))) === 0))) { goto B1790; }
$l57 = 0.0;
goto B1789;
B1790:
$t617 = namespace\__loadI64($l0 + 736);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t617 ^ \PHP_INT_MIN)))) { goto B1630; }
$t619 = namespace\__loadF64($l11 + 1440);
$t620 = namespace\__loadI328U($l11 + 1993);
$t621 = namespace\__loadF64($l11 + 1776);
$t622 = namespace\__loadF64($l11 + 1784);
$t624 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t625 = namespace\__loadI32($l11 + 1624);
F1225::run(($l11 + 2328) & 0xFFFFFFFF, $l0, $l12, 8, $t619, $l4, $l7, $t620, $t621, $t622, $l13, $t624, $t625, $l41);
$l7 = (namespace\__loadF64($l11 + 2344));
$l57 = (namespace\__loadF64($l11 + 2336));
$l4 = (namespace\__loadF64($l11 + 2328));
F2128::run($l20);
B1789:
namespace\__storeI64($l11 + 1864, (namespace\__loadI64($l0 + 4208)));
namespace\__storeI64($l11 + 1872, (namespace\__loadI64($l0 + 4232)));
$l8 = (namespace\__loadI32($l0 + 4640));
$l12 = ($l8 + $l45) & 0xFFFFFFFF;
if ((($l12 < $l8))) { goto B1629; }
namespace\__storeI32($l0 + 4640, $l12);
if ((($l12 <= 255))) { goto B1827; }
if ((((namespace\__loadI64($l11 + 2416)) === 0))) { goto B1830; }
namespace\f85((namespace\__loadI6432U($l11 + 2400)));
B1830:
F1226::run($l9);
goto B1626;
B1827:
$t637 = namespace\__loadI64($l0 + 736);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t637 ^ \PHP_INT_MIN)))) { goto B1628; }
$l12 = (namespace\__loadI32($l0 + 728));
F831::run(($l11 + 2632) & 0xFFFFFFFF);
namespace\__storeI328($l11 + 5667, 8);
$l12 = ($l12 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l11 + 5660, (namespace\__loadI32($l12 + 3028)));
namespace\__storeI64($l11 + 2528, (namespace\__loadI64($l12 + 1952)));
namespace\__storeI64($l11 + 2536, (namespace\__loadI64($l12 + 1960)));
namespace\__storeI64($l11 + 2544, (namespace\__loadI64($l12 + 1968)));
F997::run(($l11 + 2528) & 0xFFFFFFFF);
$t644 = namespace\__loadI32($l11 + 4584);
$t645 = namespace\__loadI64($l11 + 4592);
$t646 = namespace\__loadI64($l11 + 4600);
namespace\f325($t644, $t645, $t646);
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l11 + 2544)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l11 + 2536)));
namespace\__storeI64($l21, (namespace\__loadI64($l11 + 2528)));
namespace\__storeF64($l11 + 5440, (namespace\__loadF64($l12 + 2808)));
namespace\__storeI3216($l11 + 5644, (namespace\__loadI3216U($l12 + 3012)));
namespace\__storeI328($l11 + 5681, (namespace\__loadI328U($l12 + 3049)));
namespace\__storeF64($l11 + 5448, (namespace\__loadF64($l12 + 2816)));
namespace\__storeI328($l11 + 5684, (namespace\__loadI328U($l12 + 3052)));
namespace\__storeI328($l11 + 5736, (namespace\__loadI328U($l12 + 3104)));
namespace\__storeI328($l11 + 5687, (namespace\__loadI328U($l12 + 3055)));
namespace\__storeI328($l11 + 5673, (namespace\__loadI328U($l12 + 3041)));
namespace\__storeI328($l11 + 5711, (namespace\__loadI328U($l12 + 3079)));
namespace\__storeF64($l11 + 5536, (namespace\__loadF64($l12 + 2904)));
namespace\__storeF64($l11 + 5544, (namespace\__loadF64($l12 + 2912)));
namespace\__storeI328($l11 + 5713, (namespace\__loadI328U($l12 + 3081)));
namespace\__storeI328($l11 + 5726, (namespace\__loadI328U($l12 + 3094)));
$l46 = (F140::run($l15, ($l11 + 2632) & 0xFFFFFFFF));
$l12 = (namespace\__loadI32($l0 + 4644));
$l48 = ($l12 + 17) & 0xFFFFFFFF;
if ((($l48 >= $l12))) { goto B1627; }
namespace\f45(70438701, 914);
namespace\__trap();
B1632:
namespace\f48(70438701, 638);
namespace\__trap();
B1631:
namespace\f48(70438701, 711);
namespace\__trap();
B1630:
namespace\f48(70438701, 835);
namespace\__trap();
B1629:
namespace\f45(70438701, 895);
namespace\__trap();
B1628:
namespace\f48(43617594, 1);
namespace\__trap();
B1627:
namespace\__storeI32($l0 + 4644, $l48);
$l12 = (namespace\__loadI32($l11 + 2400));
$l41 = (namespace\__loadI64($l11 + 2408));
$t668 = namespace\__loadF64($l11 + 1464);
F937::run(($l11 + 2224) & 0xFFFFFFFF, $l0, $l1, 4294967295, $l46, (($l41 === 0)) ? 1299392 : $l12, $l41, $l4, $t668, $l5, 0, 0.0, 0, 0.0);
if ((((namespace\__loadI64($l11 + 2416)) === 0))) { goto B1925; }
namespace\f85($l12);
B1925:
$l12 = (namespace\__loadI32($l0 + 4644));
$l46 = ($l12 + 4294967279) & 0xFFFFFFFF;
if ((($l46 > $l12))) { goto B1625; }
namespace\__storeI32($l0 + 4644, $l46);
namespace\f114($l9, ($l11 + 2224) & 0xFFFFFFFF);
B1626:
namespace\__storeI32($l0 + 4640, $l8);
$l3 = (namespace\__loadF64($l11 + 1888));
$l60 = $l3;
$l12 = (int)(($l7 > ($l3 + (0.0001))));
if ((($l12 === 0))) { goto B1943; }
namespace\__storeF64($l11 + 1888, $l7);
$l60 = $l7;
B1943:
$l42 = (namespace\__loadI64($l11 + 1584));
if ((($l42 === 0))) { continue 2; }
namespace\__storeI328($l11 + 1996, 0);
namespace\__storeI328($l11 + 1994, 0);
if ((((namespace\__loadI328U($l11 + 1993)) !== 1))) { goto B1957; }
$l7 = (namespace\__loadF64($l11 + 1776));
$l58 = (($l7 > (0.0))) ? $l7 : (0.0);
$l7 = (namespace\__loadF64($l11 + 1784));
if ((($l7 < (0.0)))) { goto B1965; }
$l3 = 0.0;
if ((($l7 != (0.0)))) { goto B1964; }
B1965:
$l3 = $l7;
B1964:
$l7 = $l58 + $l3;
goto B1956;
B1957:
$l7 = 0.0;
if ((($l13 | ($l12 ^ 4294967295)) & 1)) { goto B1956; }
if ((($l60 > $l3))) { goto B1956; }
if ((($l3 != $l3))) { goto B1956; }
if ((($l60 == $l3))) { goto B1986; }
$l60 = $l3;
goto B1956;
B1986:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1];
B1956:
$l7 = $l60 + $l7;
namespace\__storeF64($l11 + 1888, $l7);
$l12 = 0;
$t687 = namespace\__loadI64($l0 + 2432);
$l8 = (namespace\__loadI32($l11 + 1952));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t687 ^ \PHP_INT_MIN)))) { goto B1997; }
$l12 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1997:
$t692 = namespace\__loadI64($l0 + 736);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t692 ^ \PHP_INT_MIN)))) { goto B1624; }
$l41 = (\is_int($v64 = $l42 + -1) ? $v64 : namespace\__add64($l42, -1));
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF))) === 0))) { goto B2012; }
$t697 = namespace\__loadF64($l11 + 1472);
$t698 = namespace\__loadF64($l11 + 1440);
$l12 = (namespace\__loadI32($l11 + 1576));
$t700 = namespace\__loadF64((((($l12 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l4 = (((($l4 > (0.0))) ? $l4 : $t697) + ($l57 + $t698)) - $t700;
goto B2011;
B2012:
$t701 = namespace\__loadF64($l11 + 1440);
$l4 = $l57 + $t701;
$l12 = (namespace\__loadI32($l11 + 1576));
B2011:
$l8 = namespace\__mul32((($l41 & 0xFFFFFFFF)), 104);
$l13 = ($l12 + $l8) & 0xFFFFFFFF;
$t703 = namespace\__loadF64($l13 + 8);
$l7 = $l7 - $t703;
$t704 = namespace\__loadF64($l13);
$l4 = $l4 - $t704;
if ((((namespace\__loadI64($l11 + 1592)) !== 0))) { goto B2036; }
namespace\__store24($l11 + 2632, 0, $l42, $l12);
namespace\f519(($l11 + 2632) & 0xFFFFFFFF, $l42, $l42, 2005120881);
namespace\__storeI32($l11 + 1580, 0);
namespace\__storeI64($l11 + 1592, (namespace\__loadI64($l11 + 2648)));
namespace\__storeI64($l11 + 1584, (namespace\__loadI64($l11 + 2640)));
$l12 = (namespace\__loadI32($l11 + 2632));
namespace\__storeI32($l11 + 1576, $l12);
B2036:
F113::run($l0, ($l12 + $l8) & 0xFFFFFFFF, $l4, $l7);
$t710 = namespace\__loadI64($l11 + 1864);
$t711 = namespace\__loadI64($l11 + 1872);
F2129::run($l0, $t710, $t711, $l4, $l7);
$t712 = namespace\__loadI64($l11 + 1584);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t712 ^ \PHP_INT_MIN)))) { goto B1623; }
$l7 = (namespace\__loadF64((((((namespace\__loadI32($l11 + 1576)) + $l8) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
namespace\__storeI64($l35, 0);
namespace\__storeI64($l35 + 8, 0);
namespace\__storeI328($l11 + 1995, 1);
namespace\__storeI328($l11 + 1998, 0);
namespace\__storeI3216($l11 + 1992, 257);
$t716 = namespace\__loadF64($l11 + 1888);
namespace\__storeF64($l11 + 1888, $l7 + $t716);
continue 2;
B1625:
namespace\f45(70438701, 937);
namespace\__trap();
B1624:
namespace\f48(1002560440, 76);
namespace\__trap();
B1623:
namespace\f48(1002560440, 165);
namespace\__trap();
B1622:
$l8 = 4294967295;
B1621:
namespace\__storeI32($l11 + 1968, $l8);
continue 1;
}
B1553:
namespace\f45(70438701, 556);
namespace\__trap();
B1459:
namespace\f48(883426625, 14);
namespace\__trap();
B1458:
namespace\f48(70438701, 500);
namespace\__trap();
B1457:
namespace\f45(70438701, 494);
namespace\__trap();
B1388:
namespace\f48(70438701, 316);
namespace\__trap();
B1205:
namespace\f48(169780681, 76);
namespace\__trap();
B1204:
namespace\f48(169780681, 46);
namespace\__trap();
B1203:
namespace\f48(169780681, 6);
namespace\__trap();
B1202:
namespace\f48(1918732979, 49);
namespace\__trap();
B1201:
namespace\f48(1918732979, 33);
namespace\__trap();
B1200:
namespace\f48(1918732979, 8);
namespace\__trap();
B1199:
if (((F1206::run($l48)) & 1)) { goto B2138; }
$l51 = (int)(($l42 < -6917529027641081856));
$l47 = namespace\__add64((($l51) ? (((($l42 >> 56) & 255)) & 31) : $l43), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN)))) { goto B2137; }
$l51 = ($l51) ? (($l11 + 2448) & 0xFFFFFFFF) : $l46;
$t720 = ($l47 & 0xFFFFFFFF);
if ($t720 === 0) { goto B2147; } elseif ($t720 === 1) { goto B2148; } else { goto B2147; }
B2148:
if ((((namespace\f21($l51, 1054204, 3)) === 0))) { goto B2138; }
goto B2137;
B2147:
if ((((namespace\__loadI3216U($l51)) !== 29282))) { goto B2137; }
B2138:
$t725 = $l48;
if ($t725 === 0) { goto B2135; } elseif ($t725 === 1) { goto B2134; } elseif ($t725 === 2) { goto B2136; } else { goto B2134; }
B2137:
$l51 = (F1232::run(($l11 + 2448) & 0xFFFFFFFF));
if ((($l48 === 0))) { goto B2135; }
if (((($l51 & 1) === 0))) { goto B2135; }
if ((($l48 !== 2))) { goto B2134; }
B2136:
$l48 = (int)(($l42 < -6917529027641081856));
$l43 = namespace\__add64((($l48) ? (((($l42 >> 56) & 255)) & 31) : $l43), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B2124; }
$l46 = ($l48) ? (($l11 + 2448) & 0xFFFFFFFF) : $l46;
$t731 = ($l43 & 0xFFFFFFFF);
if ($t731 === 0) { goto B2133; } elseif ($t731 === 1) { goto B2132; } else { goto B2133; }
B2135:
if ((($l42 < 1))) { goto B2181; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
B2181:
namespace\__storeI32($l0 + 4640, $l13);
F1173::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l44);
$l13 = (namespace\__loadI328U($l11 + 1507));
$l46 = (namespace\__loadI328U($l11 + 1992));
$l7 = (namespace\__loadF64($l11 + 1896));
if (((((int)(($l7 > (0.0)))) === 0))) { goto B2193; }
$l51 = 0;
$t737 = namespace\__loadI64($l0 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t737 ^ \PHP_INT_MIN)))) { goto B2199; }
$l51 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2199:
$t741 = namespace\__loadI64($l0 + 736);
if ((!(($l51 ^ \PHP_INT_MIN) < ($t741 ^ \PHP_INT_MIN)))) { goto B2129; }
if (((namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l51 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF))))) { goto B2192; }
B2193:
$l7 = (namespace\__loadF64($l11 + 1472));
B2192:
$l46 = $l46 | $l13;
$l4 = (namespace\__loadF64($l11 + 1888));
$l42 = (namespace\__loadI64($l11 + 1632));
if (((((int)(($l42 === 0))) === 0))) { goto B2131; }
$l58 = 0.0;
$l47 = 0;
$l51 = 0;
$l54 = 0;
$l43 = 0;
goto B2130;
B2134:
if ((($l42 < 1))) { goto B2121; }
goto B2122;
B2133:
if ((((namespace\__loadI3216U($l46)) === 29282))) { goto B2123; }
goto B2124;
B2132:
if (((namespace\f21($l46, 1054204, 3)))) { goto B2124; }
if ((($l42 >= 1))) { goto B2122; }
goto B2121;
B2131:
$t756 = namespace\__loadI64($l0 + 736);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t756 ^ \PHP_INT_MIN)))) { goto B2128; }
$t758 = namespace\__loadF64($l11 + 1440);
$t759 = namespace\__loadF64($l11 + 1472);
$t760 = namespace\__loadI328U($l11 + 1993);
$t761 = namespace\__loadF64($l11 + 1776);
$t762 = namespace\__loadF64($l11 + 1784);
$t764 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$t765 = namespace\__loadI32($l11 + 1624);
F1225::run(($l11 + 2176) & 0xFFFFFFFF, $l0, $l12, $l48, $t758, $t759, $l4, $t760, $t761, $t762, $l46, $t764, $t765, $l42);
$l54 = (namespace\__loadI32($l11 + 2204));
$l51 = (namespace\__loadI32($l11 + 2200));
namespace\__storeI64($l22, 0);
$l47 = (namespace\__loadI64($l11 + 2208));
namespace\__storeI64($l22 + 8, 0);
$l43 = (namespace\__loadI64($l11 + 2216));
namespace\__storeI64($l22 + 16, 0);
$l4 = (namespace\__loadF64($l11 + 2192));
$l58 = (namespace\__loadF64($l11 + 2184));
$l7 = (namespace\__loadF64($l11 + 2176));
B2130:
$l3 = (namespace\__loadF64($l11 + 1464));
F1170::run(($l11 + 2152) & 0xFFFFFFFF, $l0, $l12);
$l60 = (namespace\__loadF64($l11 + 2168));
$l57 = (namespace\__loadF64($l11 + 2160));
$l13 = (namespace\__loadI328U($l11 + 2152));
F872::run(($l11 + 120) & 0xFFFFFFFF, $l17, $l12);
$l42 = (namespace\__loadI64($l11 + 136));
namespace\__storeI64($l11 + 2648, $l42);
namespace\__storeI64($l11 + 2640, (namespace\__loadI64($l11 + 128)));
namespace\__storeI64($l11 + 2632, (namespace\__loadI64($l11 + 120)));
$t780 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t780 ^ \PHP_INT_MIN)))) { goto B2127; }
$l13 = (int)(($l13 === 1));
$t783 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l8 = (F1169::run(($l11 + 2632) & 0xFFFFFFFF, $t783));
if ((($l42 < 1))) { goto B2303; }
namespace\f64(($l11 + 2632) & 0xFFFFFFFF);
B2303:
$l7 = ($l13) ? $l57 : $l7;
$l3 = ($l13) ? $l60 : $l3;
if (($l8 & 1)) { goto B2310; }
$l8 = 0;
$t787 = namespace\__loadI64($l0 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t787 ^ \PHP_INT_MIN)))) { goto B2314; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2314:
$t791 = namespace\__loadI64($l0 + 736);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t791 ^ \PHP_INT_MIN)))) { goto B2126; }
$l8 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF)));
if (((((($l8 + 4294967292) & 0xFFFFFFFF) & 255) <= 4))) { goto B2310; }
if (((($l8 & 255) === 9))) { goto B2310; }
$l8 = (namespace\__loadI328U($l0 + 4696));
namespace\__storeI328($l0 + 4696, 0);
namespace\__storeI64($l24, (namespace\__loadI64($l5)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI328($l11 + 2004, $l48);
namespace\__storeI32($l11 + 1972, $l12);
namespace\__storeF64($l11 + 1944, $l7);
namespace\__storeF64($l11 + 1936, $l4);
namespace\__storeF64($l11 + 1928, $l58);
namespace\__storeI64($l11 + 1864, (namespace\__loadI64($l0 + 4208)));
namespace\__storeI64($l11 + 1872, (namespace\__loadI64($l0 + 4232)));
namespace\__storeI328($l11 + 2008, $l8);
namespace\__storeI328($l11 + 2003, 1);
namespace\__storeI328($l11 + 2005, $l46 & 1);
$l41 = (namespace\__loadI64($l11 + 1208));
if ((($l41 > 0))) { goto B2354; }
if ((($l41 !== -5764607523034234880))) { goto B2353; }
B2354:
namespace\f73($l24);
B2353:
namespace\__storeI64($l11 + 1232, $l43);
namespace\__storeI64($l11 + 1224, $l47);
namespace\__storeI32($l11 + 1220, $l54);
namespace\__storeI32($l11 + 1216, $l51);
namespace\__storeF64($l11 + 1184, $l3);
namespace\__storeF64($l11 + 1176, $l7);
namespace\__storeI32($l11 + 1168, $l12);
namespace\__storeI328($l11 + 1160, 1);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1240) & 0xFFFFFFFF, $l25, 72);
namespace\__copy($__bloodpdfEngineM, ($l11 + 296) & 0xFFFFFFFF, ($l11 + 1312) & 0xFFFFFFFF, 704);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1312) & 0xFFFFFFFF, 0, 704);
$t806 = F68::run(($l11 + 2016) & 0xFFFFFFFF, 704, 1624881925);
namespace\__copy($__bloodpdfEngineM, $t806, ($l11 + 296) & 0xFFFFFFFF, 704);
namespace\__storeI64($l38, 0);
namespace\__storeI64($l38 + 8, 0);
namespace\__storeI64($l38 + 16, 0);
namespace\__storeI64($l11 + 1000, 0);
namespace\__storeI64($l11 + 1008, 0);
$t807 = namespace\__loadI32($l11 + 1240);
$t808 = namespace\__loadF64($l11 + 1248);
$t809 = namespace\__loadF64($l11 + 1256);
F2121::run($l0, $l1, ($l11 + 2016) & 0xFFFFFFFF, $t807, $t808, $t809, $l37, 0, 0.0, ($l11 + 1000) & 0xFFFFFFFF, $l19, $l10);
if ((((namespace\__loadI64($l11 + 1280)) < 1))) { goto B2386; }
namespace\f64($l37);
B2386:
namespace\__zero24($l37);
continue 2;
B2310:
if ((($l43 === 0))) { goto B2397; }
namespace\f85($l51);
B2397:
$l8 = (namespace\__loadI328U($l0 + 4696));
namespace\__storeI328($l0 + 4696, 0);
namespace\__storeI64($l11 + 1864, (namespace\__loadI64($l0 + 4208)));
namespace\__storeI64($l11 + 1872, (namespace\__loadI64($l0 + 4232)));
namespace\__storeI328($l11 + 2008, $l8);
$l8 = (namespace\__loadI32($l0 + 4640));
$l13 = ($l8 + $l45) & 0xFFFFFFFF;
if ((($l13 < $l8))) { goto B2125; }
namespace\__storeI32($l0 + 4640, $l13);
if ((($l13 < 256))) { goto B2417; }
F1226::run($l9);
goto B2416;
B2417:
$l13 = (namespace\__loadI328U($l0 + 4699));
$t820 = namespace\__loadI328U($l11 + 2007);
$t821 = namespace\__loadI64($l11 + 1632);
namespace\__storeI328($l0 + 4699, $t820 & ((int)(($t821 === 0))));
namespace\__storeI64($l11 + 2112, 0);
namespace\__storeI64($l11 + 2120, 0);
F1227::run($l0, $l1, $l12, $l7, $l3, $l5, 0, 0.0, ($l11 + 2112) & 0xFFFFFFFF, $l9);
namespace\__storeI328($l0 + 4699, $l13);
B2416:
namespace\__storeI32($l0 + 4640, $l8);
F2122::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l12, $l48, $l46, $l58, $l4, $l7);
continue 1;
B2129:
namespace\f48(70438701, 1087);
namespace\__trap();
B2128:
namespace\f48(70438701, 1122);
namespace\__trap();
B2127:
namespace\f48(1200480702, 12);
namespace\__trap();
B2126:
namespace\f48(1200480702, 27);
namespace\__trap();
B2125:
namespace\f45(70438701, 1283);
namespace\__trap();
B2124:
$t822 = namespace\__loadI64($l0 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t822 ^ \PHP_INT_MIN)))) { goto B2452; }
$t825 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l8 = (F1169::run(($l11 + 2448) & 0xFFFFFFFF, $t825));
if ((($l42 < 1))) { goto B2460; }
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
B2460:
if (($l8 & 1)) { goto B2121; }
if (((((F2130::run($l0, $l12, 0)) & 1) === 0))) { goto B2121; }
$l41 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 2056, $l41);
namespace\__storeI64($l11 + 2048, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l11 + 2040, (namespace\__loadI64($l5)));
if ((($l41 > 0))) { goto B2478; }
if ((($l41 !== -5764607523034234880))) { goto B2477; }
B2478:
namespace\f73(($l11 + 2040) & 0xFFFFFFFF);
$l41 = (namespace\__loadI64($l11 + 2056));
B2477:
F2131::run($l0, $l1, ($l11 + 1312) & 0xFFFFFFFF, $l12, $l44, ($l11 + 2040) & 0xFFFFFFFF);
if ((($l41 < 1))) { goto B1198; }
namespace\f64(($l11 + 2040) & 0xFFFFFFFF);
goto B1198;
B2452:
namespace\f48(70438701, 997);
namespace\__trap();
B2123:
if ((($l42 < 1))) { goto B2121; }
B2122:
namespace\f64(($l11 + 2448) & 0xFFFFFFFF);
B2121:
$t839 = namespace\__loadI64($l0 + 736);
if (((($l40 ^ \PHP_INT_MIN) < ($t839 ^ \PHP_INT_MIN)))) { goto B2502; }
namespace\f48(70438701, 1031);
namespace\__trap();
B2502:
$t841 = namespace\__loadF64($l11 + 1472);
$l7 = (namespace\__loadF64($l11 + 1464));
$t843 = namespace\__loadI328U($l11 + 1504);
$t845 = namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
F1355::run($l0, $l1, $l2, $l12, $l44, $t841, $l7, ($t843) ? $l7 : (-1.0), $t845, $l5, $l23);
B1198:
namespace\__storeI32($l0 + 4640, $l13);
continue 1;
B1197:
$l60 = (namespace\f253(($l12 + 1616) & 0xFFFFFFFF, $l3));
$l7 = (namespace\__loadF64($l11 + 2656));
$l58 = (namespace\__loadF64($l11 + 2648));
if ((($l46 === 0))) { goto B2527; }
if (((($l48 & 255) === 0))) { goto B1196; }
if (((($l8 & 255) === 0))) { goto B1196; }
$l57 = 0.0;
$l3 = ($l3 - $l58) - $l60;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B1196; }
if ((($l3 == (0.0)))) { goto B2526; }
$l57 = $l3;
goto B1196;
B2527:
$l57 = 0.0;
$l3 = ($l3 - $l58) - $l60;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B1196; }
if ((($l3 == (0.0)))) { goto B2526; }
$l57 = $l3;
goto B1196;
B2526:
$l57 = 0.0;
B1196:
$l60 = 0.0;
$l3 = ($l7 - $l4) * (0.5);
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B2555; }
$l60 = $l3;
if ((($l3 != (0.0)))) { goto B2555; }
$l60 = 0.0;
B2555:
$l3 = $l56 + $l57;
$l57 = (\floor((($l60 * (1.3333333333333333)) + (0.5)))) * (0.75);
$l60 = ($l4 - $l7) * (0.5);
if (((((int)(($l60 >= (0.0)))) === 0))) { goto B2567; }
if ((($l60 != (0.0)))) { goto B2566; }
B2567:
$l60 = 0.0;
B2566:
$t860 = namespace\__loadF64($l11 + 2632);
$t861 = namespace\__loadF64($l11 + 2640);
F113::run($l0, ($l11 + 2632) & 0xFFFFFFFF, $l3 - $t860, $l60 - $t861);
namespace\__storeF64($l11 + 1920, $l58 + $l3);
namespace\__storeF64($l11 + 1912, $l3);
namespace\__storeF64($l11 + 1904, $l57);
if ((($l4 > $l7))) { goto B2582; }
if ((($l7 != $l7))) { goto B2582; }
if ((($l4 == $l7))) { goto B2587; }
$l4 = $l7;
goto B2582;
B2587:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B2582:
$l7 = $l55 + $l4;
$t865 = namespace\__loadF64($l11 + 1888);
if (((((int)(($l7 > $t865))) === 0))) { goto B2595; }
namespace\__storeF64($l11 + 1888, $l7);
B2595:
namespace\__copy($__bloodpdfEngineM, ($l11 + 2528) & 0xFFFFFFFF, ($l11 + 2632) & 0xFFFFFFFF, 104);
namespace\f114($l26, ($l11 + 2528) & 0xFFFFFFFF);
namespace\__storeI32($l0 + 4640, $l13);
continue 1;
}
break;
}
B56:
namespace\f45(812440962, 4);
namespace\__trap();
}
}
