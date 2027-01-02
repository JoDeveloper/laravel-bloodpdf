<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1301 {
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
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0;
$l67 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 5888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__fill($__bloodpdfEngineM, ($l11 + 1376) & 0xFFFFFFFF, 0, 760);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1304) & 0xFFFFFFFF, 0, 72);
$l12 = (namespace\__loadI32($l0 + 4952));
$l13 = ($l12 + 10) & 0xFFFFFFFF;
if ((($l13 < $l12))) { goto B63; }
namespace\__storeI32($l0 + 4952, $l13);
namespace\__storeI64($l11 + 2136, 0);
namespace\__storeI64($l11 + 2144, 0);
namespace\__storeI64($l11 + 2152, 0);
$l14 = (namespace\__loadI64($l0 + 4648));
F2160::run($l0, $l1, ($l11 + 2136) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
$l15 = ($l0 + 472) & 0xFFFFFFFF;
$l16 = ($l0 + 4328) & 0xFFFFFFFF;
$l17 = ($l0 + 2496) & 0xFFFFFFFF;
$l18 = ($l0 + 4152) & 0xFFFFFFFF;
$l19 = ($l0 + 4352) & 0xFFFFFFFF;
$l20 = ((($l11 + 1224) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l21 = ((($l11 + 2456) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l22 = ($l11 + 4712) & 0xFFFFFFFF;
$l23 = ((($l11 + 2296) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l24 = ($l11 + 2132) & 0xFFFFFFFF;
$l25 = ((($l11 + 1224) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l26 = ((($l11 + 1224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ($l11 + 1584) & 0xFFFFFFFF;
$l28 = ($l11 + 1768) & 0xFFFFFFFF;
$l29 = ($l11 + 1840) & 0xFFFFFFFF;
$l30 = ($l11 + 1816) & 0xFFFFFFFF;
$l31 = ($l11 + 1640) & 0xFFFFFFFF;
$l32 = ($l11 + 1880) & 0xFFFFFFFF;
$l33 = ((($l11 + 1376) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l34 = ($l11 + 1864) & 0xFFFFFFFF;
$l2 = ($l11 + 1720) & 0xFFFFFFFF;
$l5 = ($l11 + 1672) & 0xFFFFFFFF;
$l35 = ($l11 + 2112) & 0xFFFFFFFF;
$l36 = ($l11 + 2008) & 0xFFFFFFFF;
$l37 = ($l11 + 1896) & 0xFFFFFFFF;
$l38 = ($l11 + 2113) & 0xFFFFFFFF;
$l39 = ((($l11 + 1304) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l40 = ((($l11 + 1304) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l6 = ($l11 + 1744) & 0xFFFFFFFF;
$l9 = ((($l11 + 1376) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
$l41 = ($l11 + 1792) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l42 = (namespace\__loadI64($l11 + 2144));
if ((($l42 === 0))) { goto B113; }
$l43 = (\is_int($v64 = $l42 + -1) ? $v64 : namespace\__add64($l42, -1));
namespace\__storeI64($l11 + 2144, $l43);
$l44 = (namespace\__loadI32($l11 + 2136));
$l45 = ($l43 & 0xFFFFFFFF);
$l46 = (($l45 * 760) & 0xFFFFFFFF);
$l47 = ($l44 + $l46) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 1376) & 0xFFFFFFFF, $l47, 760);
if ((((namespace\__loadI328U($l11 + 2123)) === 0))) { goto B109; }
namespace\__storeI328($l11 + 2123, 0);
$t8 = namespace\__loadI32($l11 + 2092);
$t9 = namespace\__loadI328U($l11 + 2124);
$t10 = namespace\__loadI328U($l11 + 2125);
$t11 = namespace\__loadF64($l11 + 2048);
$t12 = namespace\__loadF64($l11 + 2056);
$t13 = namespace\__loadF64($l11 + 2064);
F2161::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $t8, $t9, $t10, $t11, $t12, $t13);
$l48 = (namespace\__loadI64($l11 + 1800));
if ((($l48 === 0))) { goto B109; }
$l8 = (namespace\__loadI32($l11 + 1792));
namespace\__storeI64($l41, 0);
namespace\__storeI64($l41 + 8, 0);
$l49 = (namespace\__loadI64($l11 + 1808));
namespace\__storeI64($l41 + 16, 0);
$l50 = (namespace\__loadI64($l11 + 1704));
if ((($l50 === 0))) { goto B112; }
$l12 = ((((namespace\__loadI32($l11 + 1696)) + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 4294967184) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l12 + 8));
$l4 = (namespace\__loadF64($l12));
$l12 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 === 0))) { goto B159; }
$t24 = namespace\__loadF64($l12 + 8);
namespace\__storeF64($l11 + 1080, $l7 + $t24);
$t25 = namespace\__loadF64($l12);
namespace\__storeF64($l11 + 1072, $l4 + $t25);
namespace\__storeI328($l11 + 1104, (namespace\__loadI328U((($l12 + 32) & 0xFFFFFFFF))));
namespace\__storeF64($l11 + 1096, (namespace\__loadF64((($l12 + 24) & 0xFFFFFFFF))));
namespace\__storeF64($l11 + 1088, (namespace\__loadF64((($l12 + 16) & 0xFFFFFFFF))));
F1004::run($l6, ($l11 + 1072) & 0xFFFFFFFF);
$l48 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
B159:
if ((($l49 === 0))) { goto B109; }
goto B110;
B113:
$t30 = namespace\__loadI32($l11 + 2136);
$t31 = namespace\__loadI64($l11 + 2152);
F2162::run($t30, 0, $t31);
F2163::run($l0, $l14);
$l12 = (namespace\__loadI32($l0 + 4952));
$l9 = ($l12 + 4294967286) & 0xFFFFFFFF;
if ((($l9 > $l12))) { goto B111; }
namespace\__storeI32($l0 + 4952, $l9);
$__bloodpdfEngineG0 = ($l11 + 5888) & 0xFFFFFFFF;
return;
B112:
if (((((int)(($l49 === 0))) === 0))) { goto B110; }
goto B109;
B111:
namespace\f45(812440962, 758);
namespace\__trap();
B110:
namespace\f80($l8);
B109:
$l51 = 0;
$t35 = namespace\__loadI64($l0 + 2432);
$l12 = (namespace\__loadI32($l11 + 2072));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B207; }
$l51 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B207:
$l52 = ($l42 & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l11 + 2296) & 0xFFFFFFFF, 0, 48);
$l42 = $l51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (namespace\__loadI32($l11 + 2088));
$l8 = (int)(($l12 !== 4294967295));
if (($l8)) { goto B235; }
if ((((namespace\__loadI64($l11 + 1824)) === 0))) { goto B234; }
B235:
if (((namespace\__loadI32($l0 + 4944)))) { goto B233; }
if ((($l12 === 4294967295))) { goto B248; }
$l48 = (namespace\__loadI64($l11 + 1704));
if ((($l48 === 0))) { goto B248; }
$l8 = ($l48 & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l11 + 1696));
if ((((namespace\__loadI64($l11 + 1712)) !== 0))) { goto B258; }
namespace\__store24($l11 + 2736, 0, $l48, $l12);
namespace\f528(($l11 + 2736) & 0xFFFFFFFF, $l48, $l48, 140877403);
namespace\__storeI32($l11 + 1700, 0);
namespace\__storeI64($l11 + 1712, (namespace\__loadI64($l11 + 2752)));
namespace\__storeI64($l11 + 1704, (namespace\__loadI64($l11 + 2744)));
$l12 = (namespace\__loadI32($l11 + 2736));
namespace\__storeI32($l11 + 1696, $l12);
B258:
$t55 = F1284::run($l0, $l1, ((($l12 + ((($l8 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967184) & 0xFFFFFFFF, 0);
B248:
namespace\__storeI32($l11 + 2088, 4294967295);
if ((((namespace\__loadI64($l11 + 1824)) === 0))) { goto B279; }
namespace\__storeI64($l11 + 1824, 0);
B279:
if ((((namespace\__loadI64($l11 + 1848)) === 0))) { goto B234; }
namespace\__storeI64($l11 + 1848, 0);
B234:
namespace\__storeI328($l11 + 1224, 0);
if ((((namespace\__loadI328U($l11 + 1577)) !== 1))) { goto B230; }
$t62 = namespace\__loadI32($l11 + 2072);
F917::run(($l11 + 24) & 0xFFFFFFFF, $l0, $t62);
$l48 = (namespace\__loadI64($l11 + 24));
if (((($l48 & 255) !== 1))) { goto B231; }
$l48 = (($l48 >> 32) & 4294967295);
$t65 = namespace\__loadI64($l0 + 736);
if (((($l48 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B232; }
namespace\f48(1892763002, 9);
namespace\__trap();
B233:
if (($l8)) { goto B307; }
$l48 = (namespace\__loadI64($l11 + 1848));
if (((((int)(($l48 === 0))) === 0))) { goto B311; }
$l48 = 1;
goto B310;
B311:
$l48 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
namespace\__storeI64($l11 + 1848, $l48);
$l48 = (namespace\__loadI6432U((((namespace\__loadI32($l11 + 1840)) + (((($l48 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << (32 & 63);
B310:
$l48 = ((($l48 & 1) === 0)) ? ($l48 | 1) : 0;
if (((($l48 & 1) === 0))) { goto B325; }
$l12 = (((($l48 >> 32) & 4294967295)) & 0xFFFFFFFF);
F917::run(($l11 + 40) & 0xFFFFFFFF, $l0, $l12);
if ((((namespace\__loadI648U($l11 + 40)) === 0))) { goto B325; }
$t75 = namespace\__loadF64($l11 + 1504);
$t76 = namespace\__loadF64($l11 + 1536);
$t77 = namespace\__loadF64($l11 + 1528);
$t78 = namespace\__loadI328U($l11 + 1571);
$t79 = namespace\__loadI328U($l11 + 2118);
F1260::run($l0, $l1, $l12, 0, $l5, $t75, $t76, $t77, $l36, $l2, $l9, $l6, $l34, $l37, $l38, $l35, $t78 | $t79);
B325:
$l48 = (namespace\__loadI64($l11 + 1824));
if (((((int)(($l48 === 0))) === 0))) { goto B342; }
$l48 = 1;
goto B341;
B342:
$l48 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
namespace\__storeI64($l11 + 1824, $l48);
$l48 = (namespace\__loadI6432U((((namespace\__loadI32($l11 + 1816)) + (((($l48 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) << (32 & 63);
B341:
$l48 = ((($l48 & 1) === 0)) ? ($l48 | 1) : 0;
namespace\__storeI32($l11 + 2088, ((($l48 & 1) === 0)) ? 4294967295 : ((((($l48 >> 32) & 4294967295)) & 0xFFFFFFFF)));
continue 1;
B307:
$t84 = namespace\__loadI64($l0 + 2648);
$l48 = $l12;
if ((!(($l48 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN)))) { goto B361; }
$t86 = namespace\__loadI32($l0 + 2640);
$l8 = (($l12 * 28) & 0xFFFFFFFF);
namespace\__storeI32($l11 + 2088, (namespace\__loadI32((($t86 + $l8) & 0xFFFFFFFF) + 8)));
$t88 = namespace\__loadI32($l11 + 2108);
if ((($l12 === $t88))) { continue 1; }
$l13 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 26));
if ((($l13 === 3))) { continue 1; }
if ((((namespace\__loadI328U($l11 + 2120)) !== 1))) { goto B360; }
if ((($l13 !== 1))) { continue 1; }
$l53 = (namespace\__loadI328U($l11 + 2122));
if (((((F536::run($l17, $l12, 1226920)) & 1) === 0))) { continue 1; }
if (($l53 & 1)) { continue 1; }
namespace\__storeI328($l11 + 2122, 1);
goto B222;
B361:
namespace\__storeI32($l11 + 2088, 4294967295);
$t100 = namespace\__loadI32($l11 + 2108);
if ((($l12 === $t100))) { continue 1; }
namespace\f48(70438701, 160);
namespace\__trap();
B360:
if ((($l13 !== 2))) { goto B222; }
F526::run(($l11 + 224) & 0xFFFFFFFF, $l17, $l12);
$l49 = (namespace\__loadI64($l11 + 240));
namespace\__storeI64($l11 + 2616, $l49);
namespace\__storeI64($l11 + 2608, (namespace\__loadI64($l11 + 232)));
namespace\__storeI64($l11 + 2600, (namespace\__loadI64($l11 + 224)));
if ((((namespace\__loadI64($l11 + 1728)) !== 0))) { goto B410; }
if (((((F1566::run(($l11 + 2600) & 0xFFFFFFFF)) & 1) === 0))) { goto B410; }
if (((((namespace\__loadI328U($l11 + 1573)) & 1) === 0))) { goto B410; }
if ((($l49 < 1))) { continue 1; }
namespace\f64(($l11 + 2600) & 0xFFFFFFFF);
continue 1;
B410:
$l49 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 2224, $l49);
namespace\__storeI64($l11 + 2216, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l11 + 2208, (namespace\__loadI64($l5)));
if ((($l49 > 0))) { goto B433; }
if ((($l49 !== -5764607523034234880))) { goto B432; }
B433:
namespace\f115(($l11 + 2208) & 0xFFFFFFFF);
$l49 = (namespace\__loadI64($l11 + 2224));
B432:
$l13 = 0;
$t119 = namespace\__loadI64($l0 + 2432);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t119 ^ \PHP_INT_MIN)))) { goto B444; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B444:
$l50 = (namespace\__loadI64($l0 + 736));
$l12 = ((($l13 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? $l13 : $l51;
$l13 = (int)(($l13 === 4294967295));
if ((!namespace\__ltu64((($l13) ? $l42 : $l12), $l50))) { goto B229; }
$t125 = namespace\__loadI32($l0 + 728);
$l12 = ($l13) ? $l51 : $l12;
$l13 = ($t125 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1251::run(($l11 + 2736) & 0xFFFFFFFF, $l1, $l13);
$t126 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t126 ^ \PHP_INT_MIN)))) { goto B228; }
$t129 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 20);
$t130 = namespace\__loadF64($l11 + 2736);
$t131 = namespace\__loadF64($l11 + 2744);
$t132 = namespace\__loadF64($l11 + 2752);
$t133 = namespace\__loadF64($l11 + 2760);
F1252::run($l2, $l1, ($l11 + 2600) & 0xFFFFFFFF, $l13, $l12, $t129, ($l11 + 2208) & 0xFFFFFFFF, 0, 1, $t130, $t131, $t132, $t133, $l24);
if ((($l49 < 1))) { goto B472; }
namespace\f64(($l11 + 2208) & 0xFFFFFFFF);
B472:
if ((((namespace\__loadI64($l11 + 2616)) < 1))) { continue 1; }
namespace\f64(($l11 + 2600) & 0xFFFFFFFF);
continue 1;
B232:
$l12 = ((namespace\__loadI32($l0 + 728)) + (namespace\__mul32((($l48 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF;
$t138 = namespace\__loadF64($l11 + 1488);
$l7 = (namespace\f245(($l12 + 1616) & 0xFFFFFFFF, $t138));
$l8 = (namespace\__loadI328U($l12 + 3059));
if ((($l8 > 8))) { goto B491; }
if ((((1 << ($l8 & 31)) & 0xFFFFFFFF) & 336)) { goto B490; }
B491:
$l13 = 0;
if (((((int)(((\abs($l7)) < (0.001)))) === 0))) { goto B488; }
if ((($l8 === 1))) { goto B489; }
goto B488;
B490:
$l13 = 0;
if (((((int)(((\abs($l7)) < (0.001)))) === 0))) { goto B488; }
B489:
$l13 = 1;
B488:
if ((((namespace\__loadI328U($l12 + 3110)) !== 1))) { goto B231; }
if ((($l8 === 20))) { goto B231; }
$l53 = (namespace\__loadI328U($l12 + 3112));
if ((((((int)(($l53 !== 0))) | $l13) === 0))) { goto B231; }
if (((F1269::run($l8)) & 1)) { goto B231; }
if (((namespace\__loadI328U($l12 + 3111)))) { goto B231; }
if (((((namespace\__loadI328U($l12 + 3060)) & 6) === 2))) { goto B231; }
F1236::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $l51);
$t157 = namespace\__loadI32($l11 + 1744);
$l48 = (namespace\__loadI64($l11 + 1752));
$l7 = (F1002::run((($l48 === 0)) ? 1299584 : $t157, $l48, $l53, -1.0E+18));
$t160 = namespace\__loadF64($l11 + 1896);
$t161 = namespace\__loadF64($l11 + 1904);
$l12 = (namespace\__loadI328U($l11 + 2113));
$l3 = ($l12) ? ($t160 + $t161) : (0.0);
$t163 = namespace\__loadF64($l11 + 2008);
$l4 = $l3 + $t163;
$l8 = 0;
if (((((int)(($l7 > (-1.0E+18)))) === 0))) { goto B544; }
if ((($l12 === 0))) { goto B544; }
$t166 = namespace\__loadF64($l11 + 1512);
if (((((int)(($l7 >= (($l3 + $t166) + (-0.01))))) === 0))) { goto B544; }
$l8 = 1;
B544:
if ((($l7 > ($l4 + (0.0001))))) { goto B554; }
if ((((($l13 | $l8) & $l12) === 0))) { goto B231; }
B554:
if ((($l7 > $l4))) { goto B560; }
if ((($l4 != $l4))) { goto B560; }
if ((($l7 == $l4))) { goto B565; }
$l7 = $l4;
goto B560;
B565:
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
B560:
namespace\__storeI64($l37, 0);
namespace\__storeI64($l37 + 8, 0);
namespace\__storeI328($l11 + 2113, 0);
namespace\__storeF64($l11 + 2008, $l7);
B231:
$t173 = namespace\__loadI32($l11 + 2072);
$t174 = namespace\__loadF64($l11 + 1504);
$t175 = namespace\__loadF64($l11 + 1536);
$t176 = namespace\__loadF64($l11 + 1528);
$t177 = namespace\__loadI328U($l11 + 1571);
$t178 = namespace\__loadI328U($l11 + 2118);
F1260::run($l0, $l1, $t173, 0, $l5, $t174, $t175, $t176, $l36, $l2, $l9, $l6, $l34, $l37, $l38, $l35, $t177 | $t178);
B230:
$t179 = namespace\__loadI32($l11 + 1720);
$l48 = (namespace\__loadI64($l11 + 1728));
if (((((F1237::run((($l48 === 0)) ? 1299584 : $t179, $l48)) & 1) === 0))) { goto B587; }
F1236::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $l51);
goto B586;
B587:
F1238::run($l2);
if ((((namespace\__loadI328U($l11 + 2113)) !== 1))) { goto B586; }
if (((namespace\__loadI328U($l11 + 1572)))) { goto B602; }
if (((((namespace\__loadI328U($l11 + 2118)) & 1) === 0))) { goto B601; }
B602:
$t189 = namespace\__loadF64($l11 + 1896);
$t190 = namespace\__loadF64($l11 + 1904);
$t191 = namespace\__loadF64($l11 + 2008);
namespace\__storeF64($l11 + 2008, ($t189 + $t190) + $t191);
goto B586;
B601:
if (((namespace\__loadI328U($l11 + 1568)))) { goto B586; }
$t194 = namespace\__loadF64($l11 + 2008);
$t195 = namespace\__loadF64($l11 + 1512);
$l7 = $t194 - $t195;
if (((((int)(($l7 >= (0.0)))) === 0))) { goto B620; }
if ((($l7 != (0.0)))) { goto B619; }
B620:
$l7 = 0.0;
B619:
$t198 = namespace\__loadI64($l0 + 736);
if ((!(($l42 ^ \PHP_INT_MIN) < ($t198 ^ \PHP_INT_MIN)))) { goto B227; }
if ((((namespace\__loadI328U($l11 + 1472)) !== 1))) { goto B635; }
$t202 = namespace\__loadF64($l11 + 1480);
$t203 = namespace\__loadF64($l11 + 1520);
$l4 = $t202 - $t203;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B639; }
if ((($l4 != (0.0)))) { goto B634; }
B639:
$l4 = 0.0;
goto B634;
B635:
$l12 = ((namespace\__loadI32($l0 + 728)) + ((($l51 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t207 = namespace\__loadI328U((($l12 + 3059) & 0xFFFFFFFF));
$t208 = namespace\__loadF64($l11 + 1488);
$t209 = namespace\__loadF64($l11 + 1952);
$l4 = (F991::run((int)(($t207 === 14)), $l12, $l7, $t208, $t209, ($l11 + 1376) & 0xFFFFFFFF, $l33));
B634:
if (((((int)(((\abs(($l4 - $l7))) <= (0.001)))) === 0))) { goto B586; }
$t212 = namespace\__loadF64($l11 + 1880);
$t213 = namespace\__loadF64($l11 + 1888);
$t214 = namespace\__loadF64($l11 + 1896);
$t215 = namespace\__loadF64($l11 + 1904);
F1278::run(($l11 + 8) & 0xFFFFFFFF, $t212, $t213, $t214, $t215);
namespace\__storeF64($l11 + 1888, (namespace\__loadF64($l11 + 16)));
namespace\__storeF64($l11 + 1880, (namespace\__loadF64($l11 + 8)));
B586:
$t218 = namespace\__loadF64($l11 + 1864);
$t219 = namespace\__loadF64($l11 + 1872);
namespace\__storeF64($l11 + 1640, $t218 + $t219);
$t220 = namespace\__loadF64($l11 + 1880);
$t221 = namespace\__loadF64($l11 + 1888);
namespace\__storeF64($l11 + 1656, $t220 + $t221);
if ((((namespace\__loadI328U($l11 + 1570)) !== 1))) { goto B225; }
$l48 = (namespace\__loadI64($l11 + 1752));
$l42 = (namespace\__loadI64($l11 + 1960));
if ((!(($l42 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN)))) { goto B226; }
$l48 = (\is_int($v64 = $l48 - $l42) ? $v64 : namespace\__sub64($l48, $l42));
$l12 = ((((namespace\__loadI32($l11 + 1744)) + (namespace\__mul32((($l42 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l4 = (namespace\__loadF64($l11 + 2008));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 !== 0))) { goto B693; }
$t230 = namespace\__loadI32($l11 + 1720);
$t231 = namespace\__loadI64($l11 + 1728);
$t232 = namespace\__loadI64($l11 + 1736);
F1244::run($t230, $t231, $t232);
namespace\__zero24($l2);
if ((((namespace\__loadI64($l11 + 1808)) === 0))) { goto B703; }
namespace\f80((namespace\__loadI6432U($l11 + 1792)));
B703:
namespace\__zero24($l41);
if ((((namespace\__loadI64($l11 + 1832)) === 0))) { goto B713; }
namespace\f80((namespace\__loadI6432U($l11 + 1816)));
B713:
namespace\__zero24($l30);
if (((((int)(((namespace\__loadI64($l11 + 1856)) === 0))) === 0))) { goto B224; }
goto B223;
B693:
$t241 = namespace\__loadF64((($l12 + 4294967280) & 0xFFFFFFFF));
$t242 = namespace\__loadF64($l12);
$l7 = $t241 + $t242;
if ((($l4 > $l7))) { goto B728; }
if ((($l7 != $l7))) { goto B728; }
if ((($l4 == $l7))) { goto B736; }
$l4 = $l7;
goto B728;
B736:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B728:
namespace\__storeF64($l11 + 2008, $l4);
$l48 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
B229:
namespace\f48(70438701, 246);
namespace\__trap();
B228:
namespace\f48(70438701, 265);
namespace\__trap();
B227:
namespace\f48(812440962, 292);
namespace\__trap();
B226:
$t246 = namespace\__loadI32($l11 + 1720);
$t247 = namespace\__loadI64($l11 + 1728);
$t248 = namespace\__loadI64($l11 + 1736);
F1244::run($t246, $t247, $t248);
namespace\__zero24($l2);
if ((((namespace\__loadI64($l11 + 1808)) === 0))) { goto B766; }
namespace\f80((namespace\__loadI6432U($l11 + 1792)));
B766:
namespace\__zero24($l41);
if ((((namespace\__loadI64($l11 + 1832)) === 0))) { goto B776; }
namespace\f80((namespace\__loadI6432U($l11 + 1816)));
B776:
namespace\__zero24($l30);
if (((((int)(((namespace\__loadI64($l11 + 1856)) === 0))) === 0))) { goto B224; }
goto B223;
B225:
$t257 = namespace\__loadI32($l11 + 1720);
$t258 = namespace\__loadI64($l11 + 1728);
$t259 = namespace\__loadI64($l11 + 1736);
F1244::run($t257, $t258, $t259);
namespace\__zero24($l2);
if ((((namespace\__loadI64($l11 + 1808)) === 0))) { goto B798; }
namespace\f80((namespace\__loadI6432U($l11 + 1792)));
B798:
namespace\__zero24($l41);
if ((((namespace\__loadI64($l11 + 1832)) === 0))) { goto B808; }
namespace\f80((namespace\__loadI6432U($l11 + 1816)));
B808:
namespace\__zero24($l30);
if ((((namespace\__loadI64($l11 + 1856)) === 0))) { goto B223; }
B224:
namespace\f80((namespace\__loadI6432U($l11 + 1840)));
B223:
namespace\__zero24($l29);
if (((namespace\__loadI328U($l11 + 1570)))) { goto B833; }
if ((($l43 === 0))) { goto B832; }
$l48 = (namespace\__loadI64($l11 + 1960));
$l42 = (namespace\__loadI64($l11 + 1752));
$l42 = ((($l42 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l48 : $l42;
$l8 = ($l47 + 4294966952) & 0xFFFFFFFF;
$l12 = namespace\__mul32((($l48 & 0xFFFFFFFF)), 40);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l42 === $l48))) { goto B831; }
$t275 = namespace\__loadI64($l11 + 1752);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t275 ^ \PHP_INT_MIN)))) { goto B830; }
$t277 = namespace\__loadI32($l11 + 1744);
F1004::run($l8, ($t277 + $l12) & 0xFFFFFFFF);
$l12 = ($l12 + 40) & 0xFFFFFFFF;
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
continue 1;
}
B833:
if ((((namespace\__loadI64($l11 + 1760)) === 0))) { goto B828; }
goto B829;
B832:
if (((((int)(((namespace\__loadI64($l11 + 1760)) === 0))) === 0))) { goto B829; }
goto B828;
B831:
if (((((int)(((namespace\__loadI64($l11 + 1760)) === 0))) === 0))) { goto B829; }
goto B828;
B830:
namespace\f48(812440962, 424);
namespace\__trap();
B829:
namespace\f80((namespace\__loadI6432U($l11 + 1744)));
B828:
namespace\__zero24($l6);
$l49 = (namespace\__loadI64($l11 + 1776));
$l8 = (namespace\__loadI32($l11 + 1768));
namespace\__storeI64($l28 + 8, 0);
$l42 = (namespace\__loadI64($l11 + 1784));
namespace\__storeI64($l28 + 16, 0);
namespace\__storeI64($l28, 0);
$l48 = $l49;
$l12 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 === 0))) { goto B895; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1112) & 0xFFFFFFFF, $l12, 112);
if ((($l42 !== 0))) { goto B901; }
F424::run(($l11 + 1112) & 0xFFFFFFFF);
B901:
namespace\f145($l9, ($l11 + 1112) & 0xFFFFFFFF);
$l48 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
B895:
$l48 = (namespace\__loadI64(0 + 1299352));
$l50 = $l48 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l50 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1)))) | ($l48 & -4294967296));
namespace\f150($l8, ($l8) ? ((($l42 === 0)) ? $l49 : 0) : $l49, $l42);
namespace\__storeI6432(0 + 1299352, $l48);
$l8 = (namespace\__loadI32($l0 + 4948));
$l12 = ($l8 + $l45) & 0xFFFFFFFF;
if ((($l12 < $l8))) { goto B921; }
namespace\__storeI32($l0 + 4948, $l12);
$l13 = (int)(($l43 === 0));
if (($l13)) { goto B931; }
$l12 = ($l52 + 4294967294) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 2131)) !== 1))) { goto B936; }
if ((((namespace\__loadI32($l11 + 2100)) === 4294967295))) { goto B936; }
namespace\__storeI328((($l44 + ((($l12 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 755, 1);
B936:
if ((((namespace\__loadI328U($l11 + 2130)) !== 1))) { goto B945; }
if ((((namespace\__loadI32($l11 + 2104)) === 4294967295))) { goto B945; }
namespace\__storeI328((($l44 + ((($l12 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 754, 1);
B945:
$l48 = (namespace\__loadI64($l34));
$l12 = ($l44 + ((($l12 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l12 + 544, (namespace\__loadI64($l34 + 8)));
namespace\__storeI64($l12 + 536, $l48);
$l48 = (namespace\__loadI64($l32));
namespace\__storeI64($l12 + 560, (namespace\__loadI64($l32 + 8)));
namespace\__storeI64($l12 + 552, $l48);
namespace\__storeI328($l12 + 738, 1);
$l51 = (namespace\__loadI328U($l11 + 2115));
namespace\__storeI328($l12 + 740, 1);
namespace\__storeI328($l12 + 741, $l51 ^ 1);
$l48 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l42 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l49 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
$l43 = (namespace\__loadI64($l11 + 1976));
$l50 = (namespace\__loadI64($l11 + 1968));
$l7 = (namespace\__loadF64($l11 + 2008));
$l4 = (namespace\__loadF64($l11 + 1952));
$l51 = (namespace\__loadI32($l11 + 2072));
namespace\__storeI64($l11 + 288, $l49);
namespace\__storeI64($l11 + 280, $l42);
namespace\__storeI64($l11 + 272, $l48);
F2164::run($l0, $l1, $l51, ($l11 + 1376) & 0xFFFFFFFF, $l31, $l4, $l7, $l50, $l43, $l5, ($l11 + 272) & 0xFFFFFFFF, ($l12 + 320) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l11 + 1688)) < 1))) { goto B993; }
namespace\f64($l5);
B993:
namespace\__zero24($l5);
$t317 = namespace\__loadF64($l11 + 2040);
$t318 = namespace\__loadF64($l11 + 2032);
if (((((int)(($t317 > $t318))) === 0))) { goto B928; }
$l45 = ($l12 + 328) & 0xFFFFFFFF;
$l48 = (namespace\__loadI64($l45));
if ((($l48 === 0))) { goto B928; }
$l44 = ($l48 & 0xFFFFFFFF);
$l51 = (namespace\__loadI32($l12 + 320));
if ((((namespace\__loadI64($l12 + 336)) !== 0))) { goto B1014; }
namespace\__store24($l11 + 2736, 0, $l48, $l51);
namespace\f528(($l11 + 2736) & 0xFFFFFFFF, $l48, $l48, 1624881925);
$l51 = (namespace\__loadI32($l11 + 2736));
$l48 = (namespace\__loadI64($l11 + 2744));
namespace\__storeI64($l12 + 336, (namespace\__loadI64($l11 + 2752)));
namespace\__storeI64($l45, $l48);
namespace\__storeI32($l12 + 324, 0);
namespace\__storeI32($l12 + 320, $l51);
B1014:
$l48 = (F143::run(((($l51 + ((($l44 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967184) & 0xFFFFFFFF, $l19));
$l42 = (namespace\__loadI64($l0 + 4360));
if ((!(($l48 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B920; }
$l51 = (namespace\__loadI32($l0 + 4352));
$l7 = (namespace\__loadF64($l11 + 2024));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B929; }
namespace\__store24($l11 + 2736, 0, $l42, $l51);
namespace\f144(($l11 + 2736) & 0xFFFFFFFF, $l42, $l42, 1624881925);
goto B930;
B931:
$l48 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l42 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 8, 0);
$l49 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 16, 0);
namespace\__storeI64($l11 + 248, $l48);
namespace\__storeI64($l11 + 256, $l42);
namespace\__storeI64($l11 + 264, $l49);
$t338 = namespace\__loadI32($l11 + 2072);
$t339 = namespace\__loadF64($l11 + 1952);
$t340 = namespace\__loadF64($l11 + 2008);
$t341 = namespace\__loadI64($l11 + 1968);
$t342 = namespace\__loadI64($l11 + 1976);
F2164::run($l0, $l1, $t338, ($l11 + 1376) & 0xFFFFFFFF, $l31, $t339, $t340, $t341, $t342, $l5, ($l11 + 248) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 1688)) < 1))) { goto B1071; }
namespace\f64($l5);
B1071:
namespace\__zero24($l5);
$t345 = namespace\__loadF64($l11 + 2040);
$t346 = namespace\__loadF64($l11 + 2032);
if (((((int)(($t345 > $t346))) === 0))) { goto B928; }
$l48 = (namespace\__loadI64($l10 + 8));
if ((($l48 === 0))) { goto B928; }
$l51 = ($l48 & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l10));
if ((((namespace\__loadI64($l10 + 16)) !== 0))) { goto B1091; }
namespace\__store24($l11 + 2736, 0, $l48, $l12);
namespace\f528(($l11 + 2736) & 0xFFFFFFFF, $l48, $l48, 1624881925);
$l12 = (namespace\__loadI32($l11 + 2736));
$l48 = (namespace\__loadI64($l11 + 2744));
namespace\__store24($l10, (namespace\__loadI64($l11 + 2752)), $l48, $l12);
B1091:
$l48 = (F143::run(((($l12 + ((($l51 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967184) & 0xFFFFFFFF, $l19));
$l42 = (namespace\__loadI64($l0 + 4360));
if ((!(($l48 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B919; }
$l51 = (namespace\__loadI32($l0 + 4352));
$l7 = (namespace\__loadF64($l11 + 2024));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B929; }
namespace\__store24($l11 + 2736, 0, $l42, $l51);
namespace\f144(($l11 + 2736) & 0xFFFFFFFF, $l42, $l42, 1624881925);
B930:
$l51 = (namespace\__loadI32($l11 + 2736));
$l42 = (namespace\__loadI64($l11 + 2744));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l11 + 2752)), $l42, $l51);
B929:
$l12 = namespace\__mul32((($l48 & 0xFFFFFFFF)), 696);
namespace\__storeF64((($l51 + $l12) & 0xFFFFFFFF) + 608, $l7);
$t366 = namespace\__loadI32($l19);
$t367 = namespace\__loadF64($l11 + 2032);
namespace\__storeF64((($t366 + $l12) & 0xFFFFFFFF) + 616, $t367);
$t368 = namespace\__loadI32($l19);
$t369 = namespace\__loadF64($l11 + 2040);
namespace\__storeF64((($t368 + $l12) & 0xFFFFFFFF) + 624, $t369);
B928:
if (((((int)(((namespace\__loadF64($l0 + 4200)) > (0.0)))) === 0))) { goto B1148; }
$t372 = namespace\__loadI32($l11 + 2136);
$l12 = ($l13) ? $l10 : (((($t372 + $l46) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
$l48 = (namespace\__loadI64($l12 + 8));
if (((((int)(($l48 === 0))) === 0))) { goto B1153; }
$l13 = 1299584;
goto B1152;
B1153:
$l13 = (namespace\__loadI32($l12));
if ((((namespace\__loadI64($l12 + 16)) !== 0))) { goto B1152; }
namespace\__store24($l11 + 2736, 0, $l48, $l13);
namespace\f528(($l11 + 2736) & 0xFFFFFFFF, $l48, $l48, 943634705);
$l13 = (namespace\__loadI32($l11 + 2736));
$l42 = (namespace\__loadI64($l11 + 2744));
namespace\__store24($l12, (namespace\__loadI64($l11 + 2752)), $l42, $l13);
B1152:
$l42 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
if (((($l48 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B918; }
$t382 = namespace\__loadI32($l11 + 2072);
$t383 = namespace\__loadF64($l11 + 1504);
$t384 = namespace\__loadF64($l11 + 2008);
$t385 = namespace\__loadF64($l11 + 1536);
F2165::run($l0, ($l13 + (namespace\__mul32((($l42 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, $t382, $t383, $t384, $t385);
B1148:
namespace\__storeI32($l0 + 4948, $l8);
if ((((namespace\__loadI328U($l11 + 2129)) !== 1))) { goto B1193; }
namespace\__storeI32($l0 + 4944, (namespace\__loadI32($l11 + 2096)));
B1193:
namespace\__copy($__bloodpdfEngineM, $l18, $l27, 56);
$t389 = namespace\__loadI32($l11 + 2076);
F1354::run($l0, $t389);
$t390 = namespace\__loadI328U($l11 + 2126);
F1602::run($l0, $t390);
continue 2;
B921:
namespace\f45(812440962, 448);
namespace\__trap();
B920:
namespace\f48(812440962, 586);
namespace\__trap();
B919:
namespace\f48(812440962, 659);
namespace\__trap();
B918:
namespace\f45(812440962, 708);
namespace\__trap();
B222:
F906::run(($l11 + 200) & 0xFFFFFFFF, $l17, $l12);
$l49 = (namespace\__loadI64($l11 + 216));
namespace\__storeI64($l11 + 2592, $l49);
$l50 = (namespace\__loadI64($l11 + 208));
namespace\__storeI64($l11 + 2584, $l50);
namespace\__storeI32($l11 + 2580, (namespace\__loadI32($l11 + 204)));
$l53 = (namespace\__loadI32($l11 + 200));
namespace\__storeI32($l11 + 2576, $l53);
if ((($l13 !== 1))) { goto B1232; }
if (((((F1351::run(($l11 + 2576) & 0xFFFFFFFF)) & 1) === 0))) { goto B1231; }
B1232:
if ((($l49 < 1))) { continue 1; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
continue 1;
B1231:
if (((namespace\__loadI328U($l11 + 1568)))) { goto B1254; }
$l13 = 0;
$l54 = (namespace\__loadI64($l0 + 2432));
$l55 = (namespace\__loadI32($l11 + 2072));
$l56 = $l55;
if ((!(($l56 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1259; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l55 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1259:
$l57 = (namespace\__loadI64($l0 + 736));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1248; }
$l58 = (namespace\__loadI32($l0 + 728));
$l13 = ($l58 + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadF64($l13 + 2952)) > (0.001)))) { goto B1254; }
if ((((namespace\__loadI328U($l13 + 3059)) === 14))) { goto B1254; }
$l59 = (namespace\__loadI64($l0 + 2648));
if ((!(($l56 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN)))) { goto B1249; }
$l60 = (namespace\__loadI32($l0 + 2640));
$l61 = (namespace\__loadI32((($l60 + ((($l55 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l61 === 4294967295))) { goto B1288; }
$l55 = 0;
if ((!(($l61 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1296; }
$l55 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l61 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1296:
if ((!(($l55 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1250; }
$t423 = ((namespace\__loadI328U((($l58 + ((($l55 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059)) + 4294967292) & 0xFFFFFFFF;
if ($t423 === 0) { goto B1254; } elseif ($t423 === 1) { goto B1254; } elseif ($t423 === 2) { goto B1254; } elseif ($t423 === 3) { goto B1254; } elseif ($t423 === 4) { goto B1288; } elseif ($t423 === 5) { goto B1288; } elseif ($t423 === 6) { goto B1288; } elseif ($t423 === 7) { goto B1288; } elseif ($t423 === 8) { goto B1288; } elseif ($t423 === 9) { goto B1288; } elseif ($t423 === 10) { goto B1305; } else { goto B1288; }
B1305:
$l55 = (namespace\__loadI328U((($l13 + 1512) & 0xFFFFFFFF)));
if ((($l55 === 2))) { goto B1254; }
if ((($l55 !== 3))) { goto B1288; }
if ((((namespace\__loadF64((($l13 + 1504) & 0xFFFFFFFF))) != (0.0)))) { goto B1254; }
B1288:
$l13 = 0;
if ((!(($l48 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1321; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1321:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1251; }
$l55 = ($l58 + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l55 + 3060)) & 6) === 2))) { goto B1254; }
$l58 = (namespace\__loadI328U((($l55 + 1512) & 0xFFFFFFFF)));
if ((($l58 === 2))) { goto B1334; }
if ((($l58 !== 3))) { goto B1339; }
if ((((namespace\__loadF64((($l55 + 1504) & 0xFFFFFFFF))) != (0.0)))) { goto B1334; }
B1339:
$l58 = (namespace\__loadI328U((($l55 + 1584) & 0xFFFFFFFF)));
if ((($l58 === 2))) { goto B1334; }
if ((($l58 !== 3))) { goto B1350; }
if ((((namespace\__loadF64((($l55 + 1576) & 0xFFFFFFFF))) != (0.0)))) { goto B1334; }
B1350:
$l58 = (namespace\__loadI328U((($l55 + 1608) & 0xFFFFFFFF)));
if ((($l58 === 2))) { goto B1334; }
if ((($l58 !== 3))) { goto B1254; }
if ((((namespace\__loadF64((($l55 + 1600) & 0xFFFFFFFF))) == (0.0)))) { goto B1254; }
B1334:
if ((!(($l48 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN)))) { goto B1252; }
$l55 = (namespace\__loadI328U((($l60 + $l8) & 0xFFFFFFFF) + 27));
F906::run(($l11 + 176) & 0xFFFFFFFF, $l17, $l12);
$l54 = (namespace\__loadI64($l11 + 192));
namespace\__storeI64($l11 + 2640, $l54);
namespace\__storeI64($l11 + 2632, (namespace\__loadI64($l11 + 184)));
namespace\__storeI64($l11 + 2624, (namespace\__loadI64($l11 + 176)));
$l55 = (F1232::run(($l11 + 2624) & 0xFFFFFFFF, $l55));
if ((($l54 < 1))) { goto B1381; }
namespace\f64(($l11 + 2624) & 0xFFFFFFFF);
B1381:
if (($l55 & 1)) { goto B1254; }
if ((((namespace\__loadI32($l0 + 4900)) === 0))) { goto B1388; }
$l55 = (namespace\f69($l16, 8, 339561363));
namespace\__storeI32($l55 + 4, $l13);
namespace\__storeI32($l55, $l12);
B1388:
$l55 = (F1611::run($l0, $l13, 0));
$l54 = (namespace\__loadI64($l0 + 2432));
if ((!(($l48 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1253; }
$l13 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B1405; }
namespace\__store24($l11 + 2736, 0, $l54, $l13);
namespace\f579(($l11 + 2736) & 0xFFFFFFFF, $l54, $l54, 339561363);
$l13 = (namespace\__loadI32($l11 + 2736));
$l54 = (namespace\__loadI64($l11 + 2744));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l11 + 2752)), $l54, $l13);
B1405:
namespace\__storeI32((($l13 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l55);
B1254:
F2166::run($l0, $l12, 1);
$l13 = 0;
$t470 = namespace\__loadI64($l0 + 2432);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t470 ^ \PHP_INT_MIN)))) { goto B1428; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1428:
$t474 = namespace\__loadI64($l0 + 736);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t474 ^ \PHP_INT_MIN)))) { goto B1436; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l55 = (namespace\__loadI328U($l13 + 3059));
$t478 = ($l55 + 4294967277) & 0xFFFFFFFF;
if ($t478 === 0) { goto B1441; } elseif ($t478 === 1) { goto B1442; } else { goto B1440; }
B1442:
if ((($l49 < 1))) { continue 1; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
continue 1;
B1441:
if ((($l49 < 1))) { goto B1455; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
B1455:
F916::run(($l11 + 160) & 0xFFFFFFFF, $l0, $l12);
if ((((namespace\__loadI648U($l11 + 160)) === 0))) { goto B1461; }
$t483 = namespace\__loadF64($l11 + 1504);
$t484 = namespace\__loadF64($l11 + 1536);
$t485 = namespace\__loadF64($l11 + 1528);
$t486 = namespace\__loadI328U($l11 + 1571);
$t487 = namespace\__loadI328U($l11 + 2118);
F1260::run($l0, $l1, $l12, 1, $l5, $t483, $t484, $t485, $l36, $l2, $l9, $l6, $l34, $l37, $l38, $l35, $t486 | $t487);
B1461:
$t488 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t488 ^ \PHP_INT_MIN)))) { goto B1472; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 4));
if ((($l8 === 4294967295))) { goto B1472; }
$t493 = namespace\__loadI32($l11 + 2088);
namespace\f128($l30, $t493);
namespace\f128($l29, $l12);
namespace\__storeI32($l11 + 2088, $l8);
continue 1;
B1472:
F917::run(($l11 + 144) & 0xFFFFFFFF, $l0, $l12);
if ((((namespace\__loadI648U($l11 + 144)) === 0))) { continue 1; }
$t496 = namespace\__loadF64($l11 + 1504);
$t497 = namespace\__loadF64($l11 + 1536);
$t498 = namespace\__loadF64($l11 + 1528);
$t499 = namespace\__loadI328U($l11 + 1571);
$t500 = namespace\__loadI328U($l11 + 2118);
F1260::run($l0, $l1, $l12, 0, $l5, $t496, $t497, $t498, $l36, $l2, $l9, $l6, $l34, $l37, $l38, $l35, $t499 | $t500);
continue 1;
B1440:
$l61 = (namespace\__loadI328U($l13 + 3112));
$l60 = (namespace\__loadI328U($l13 + 3111));
$l58 = (namespace\__loadI328U($l13 + 3060));
if ((((namespace\__loadI32($l0 + 4952)) > 559))) { goto B1508; }
if (((((namespace\__loadI328U($l11 + 2121)) & 1) === 0))) { goto B1508; }
$l13 = (int)(($l49 < -6917529027641081856));
if ((((($l13) ? (((($l49 >> 56) & 255)) & 31) : $l50) !== 6))) { goto B1508; }
$t509 = namespace\f21(($l13) ? (($l11 + 2576) & 0xFFFFFFFF) : $l53, 1059853, 6);
$t510 = namespace\__loadI64($l11 + 1776);
if ((((int)(($t509 !== 0))) | ((int)(($t510 !== 0))))) { goto B1508; }
if (((($l58 & 6) === 2))) { goto B1508; }
if ((($l49 < 1))) { goto B1524; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
B1524:
$l13 = (namespace\__loadI32($l0 + 4948));
$l8 = ($l13 + $l52) & 0xFFFFFFFF;
if ((($l8 < $l13))) { goto B1505; }
namespace\__storeI32($l0 + 4948, $l8);
$t516 = namespace\__loadI64($l0 + 736);
if ((!(($l42 ^ \PHP_INT_MIN) < ($t516 ^ \PHP_INT_MIN)))) { goto B1506; }
$l55 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l51 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
$l62 = (namespace\__loadF64($l11 + 1376));
$l4 = (namespace\__loadF64($l11 + 1408));
$l63 = (namespace\__loadF64($l11 + 1504));
$l3 = (namespace\__loadF64($l11 + 1536));
$t524 = namespace\__loadF64($l11 + 1528);
F1358::run(($l11 + 2736) & 0xFFFFFFFF, $l0, $l1, $l12, $l3, $t524, $l5);
$l8 = 0;
$t525 = namespace\__loadI64($l0 + 2432);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t525 ^ \PHP_INT_MIN)))) { goto B1552; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1552:
$t529 = namespace\__loadI64($l0 + 736);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t529 ^ \PHP_INT_MIN)))) { goto B1507; }
$l12 = ((namespace\__loadI32($l0 + 728)) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U((($l12 + 1656) & 0xFFFFFFFF)));
$l53 = (namespace\__loadI328U((($l12 + 1704) & 0xFFFFFFFF)));
if (($l53)) { goto B1568; }
$l64 = 0.0;
if (((($l8 & 255) === 0))) { goto B1567; }
goto B1245;
B1568:
$l64 = (namespace\f245(($l12 + 1688) & 0xFFFFFFFF, $l3));
if (($l8 & 255)) { goto B1245; }
$l7 = (namespace\__loadF64($l11 + 2760));
$l65 = (namespace\__loadF64($l11 + 2752));
goto B1244;
B1567:
$l64 = 0.0;
$l7 = (namespace\__loadF64($l11 + 2760));
$l65 = (namespace\__loadF64($l11 + 2752));
$l3 = ($l3 - $l65) * (0.5);
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B1244; }
if ((($l3 == (0.0)))) { goto B1244; }
$l64 = $l3;
goto B1244;
B1508:
$l13 = (namespace\__loadI32($l0 + 4948));
$l66 = ($l13 + $l52) & 0xFFFFFFFF;
if ((($l66 < $l13))) { goto B1601; }
namespace\__storeI32($l0 + 4948, $l66);
namespace\__storeI64($l11 + 2184, (namespace\__loadI64($l5)));
namespace\__storeI64($l11 + 2192, (namespace\__loadI64($l5 + 8)));
$l54 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 2200, $l54);
if ((($l54 > 0))) { goto B1616; }
if ((($l54 !== -5764607523034234880))) { goto B1615; }
B1616:
namespace\f115(($l11 + 2184) & 0xFFFFFFFF);
B1615:
namespace\__storeI64($l11 + 2568, (namespace\__loadI64($l11 + 2200)));
namespace\__storeI64($l11 + 2560, (namespace\__loadI64($l11 + 2192)));
namespace\__storeI64($l11 + 2552, (namespace\__loadI64($l11 + 2184)));
$l58 = (F2167::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $l12, $l58, $l60, $l61, $l51, ($l11 + 2552) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l11 + 2568)) < 1))) { goto B1632; }
namespace\f64(($l11 + 2552) & 0xFFFFFFFF);
B1632:
if (((($l58 & 1) === 0))) { goto B1638; }
if ((($l49 < 1))) { goto B1246; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
goto B1246;
B1638:
if ((((($l55 + 4294967286) & 0xFFFFFFFF) > 7))) { goto B1247; }
if ((($l49 < 1))) { goto B1648; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
B1648:
namespace\__storeI32($l0 + 4948, $l13);
F1236::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $l51);
namespace\f70(($l11 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, 140877403);
$l48 = (namespace\__loadI64($l11 + 112));
$l8 = (namespace\__loadI32($l11 + 104));
namespace\__storeI32($l8, $l12);
namespace\__storeI64($l11 + 2536, 1);
namespace\__storeI32($l11 + 2532, 0);
namespace\__storeI64($l11 + 2544, $l48);
namespace\__storeI32($l11 + 2528, $l8);
$l8 = (namespace\__loadI32($l11 + 2088));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== 4294967295))) { goto B1682; }
$l48 = (namespace\__loadI64($l11 + 1824));
if ((($l48 === 0))) { goto B1681; }
$l48 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
namespace\__storeI64($l11 + 1824, $l48);
$l8 = (namespace\__loadI32((((namespace\__loadI32($l11 + 1816)) + (((($l48 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B1669;
B1682:
$t569 = namespace\__loadI64($l0 + 2648);
$l48 = $l8;
if ((!(($l48 ^ \PHP_INT_MIN) < ($t569 ^ \PHP_INT_MIN)))) { goto B1680; }
$t571 = namespace\__loadI32($l0 + 2640);
$l53 = (($l8 * 28) & 0xFFFFFFFF);
$l13 = ($t571 + $l53) & 0xFFFFFFFF;
$t573 = (namespace\__loadI328U($l13 + 26));
if ($t573 === 0) { goto B1681; } elseif ($t573 === 1) { goto B1700; } elseif ($t573 === 2) { goto B1701; } elseif ($t573 === 3) { goto B1702; } else { goto B1681; }
B1702:
$l8 = (namespace\__loadI32($l13 + 8));
goto B1669;
B1701:
F526::run(($l11 + 56) & 0xFFFFFFFF, $l17, $l8);
$l49 = (namespace\__loadI64($l11 + 72));
namespace\__storeI64($l11 + 2264, $l49);
namespace\__storeI64($l11 + 2256, (namespace\__loadI64($l11 + 64)));
namespace\__storeI64($l11 + 2248, (namespace\__loadI64($l11 + 56)));
$l8 = (F1566::run(($l11 + 2248) & 0xFFFFFFFF));
if ((($l49 < 1))) { goto B1724; }
namespace\f64(($l11 + 2248) & 0xFFFFFFFF);
B1724:
if (((($l8 & 1) === 0))) { goto B1681; }
$t581 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t581 ^ \PHP_INT_MIN)))) { goto B1670; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l53) & 0xFFFFFFFF) + 8));
goto B1669;
B1700:
F906::run(($l11 + 80) & 0xFFFFFFFF, $l17, $l8);
$l49 = (namespace\__loadI64($l11 + 96));
namespace\__storeI64($l11 + 2520, $l49);
namespace\__storeI64($l11 + 2512, (namespace\__loadI64($l11 + 88)));
namespace\__storeI64($l11 + 2504, (namespace\__loadI64($l11 + 80)));
$l13 = (F1351::run(($l11 + 2504) & 0xFFFFFFFF));
if ((($l49 < 1))) { goto B1749; }
namespace\f64(($l11 + 2504) & 0xFFFFFFFF);
B1749:
if (((($l13 & 1) === 0))) { goto B1754; }
$t591 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t591 ^ \PHP_INT_MIN)))) { goto B1670; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l53) & 0xFFFFFFFF) + 8));
goto B1669;
B1754:
$l13 = 0;
$t595 = namespace\__loadI64($l0 + 2432);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t595 ^ \PHP_INT_MIN)))) { goto B1766; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1766:
$t599 = namespace\__loadI64($l0 + 736);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t599 ^ \PHP_INT_MIN)))) { goto B1679; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l55 = (namespace\__loadI328U($l13 + 3059));
$t603 = ($l55 + 4294967277) & 0xFFFFFFFF;
if ($t603 === 0) { goto B1778; } elseif ($t603 === 1) { goto B1779; } else { goto B1777; }
B1779:
$t604 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t604 ^ \PHP_INT_MIN)))) { goto B1670; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l53) & 0xFFFFFFFF) + 8));
goto B1669;
B1778:
$t608 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t608 ^ \PHP_INT_MIN)))) { goto B1670; }
$l8 = ((namespace\__loadI32($l0 + 2640)) + $l53) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l8 + 8));
$l8 = (namespace\__loadI32($l8 + 4));
if ((($l8 !== 4294967295))) { goto B1802; }
$l8 = $l13;
goto B1669;
B1802:
namespace\f128($l30, $l13);
goto B1669;
B1777:
if (((((namespace\__loadI328U($l13 + 3060)) & 6) === 2))) { goto B1681; }
if (((namespace\__loadI328U($l13 + 3111)))) { goto B1681; }
if ((((($l55 + 4294967286) & 0xFFFFFFFF) > 7))) { goto B1681; }
namespace\f128(($l11 + 2528) & 0xFFFFFFFF, $l8);
$t619 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t619 ^ \PHP_INT_MIN)))) { goto B1670; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l53) & 0xFFFFFFFF) + 8));
goto B1669;
B1681:
$t623 = namespace\__loadI328U($l11 + 2112);
$t624 = namespace\__loadI328U($l11 + 1571);
$l13 = $t623 | $t624;
$l7 = (namespace\__loadF64($l11 + 2008));
$l4 = (namespace\__loadF64($l11 + 1536));
$l48 = (namespace\__loadI64($l11 + 1752));
if (((((int)(($l48 === 0))) === 0))) { goto B1838; }
$l64 = 0.0;
goto B1837;
B1838:
$t629 = namespace\__loadI64($l0 + 736);
if ((!(($l42 ^ \PHP_INT_MIN) < ($t629 ^ \PHP_INT_MIN)))) { goto B1678; }
$t631 = namespace\__loadF64($l11 + 1504);
$t632 = namespace\__loadI328U($l11 + 2113);
$t633 = namespace\__loadF64($l11 + 1896);
$t634 = namespace\__loadF64($l11 + 1904);
$t636 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l51 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128);
$t637 = namespace\__loadI32($l11 + 1744);
F1288::run(($l11 + 2456) & 0xFFFFFFFF, $l0, $l12, 8, $t631, $l4, $l7, $t632, $t633, $t634, $l13, $t636, $t637, $l48);
$l7 = (namespace\__loadF64($l11 + 2472));
$l64 = (namespace\__loadF64($l11 + 2464));
$l4 = (namespace\__loadF64($l11 + 2456));
F2168::run($l21);
B1837:
namespace\__storeI64($l11 + 1984, (namespace\__loadI64($l0 + 4456)));
namespace\__storeI64($l11 + 1992, (namespace\__loadI64($l0 + 4480)));
$l8 = (namespace\__loadI32($l0 + 4948));
$l12 = ($l8 + $l52) & 0xFFFFFFFF;
if ((($l12 < $l8))) { goto B1677; }
namespace\__storeI32($l0 + 4948, $l12);
if ((($l12 <= 255))) { goto B1875; }
if ((((namespace\__loadI64($l11 + 2544)) === 0))) { goto B1878; }
namespace\f80((namespace\__loadI6432U($l11 + 2528)));
B1878:
F1289::run($l9);
goto B1674;
B1875:
$t649 = namespace\__loadI64($l0 + 736);
if ((!(($l42 ^ \PHP_INT_MIN) < ($t649 ^ \PHP_INT_MIN)))) { goto B1676; }
$l12 = (namespace\__loadI32($l0 + 728));
F864::run(($l11 + 2736) & 0xFFFFFFFF);
namespace\__storeI328($l11 + 5795, 8);
$l12 = ($l12 + ((($l51 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l11 + 5788, (namespace\__loadI32($l12 + 3052)));
namespace\__storeI64($l11 + 2624, (namespace\__loadI64($l12 + 1976)));
namespace\__storeI64($l11 + 2632, (namespace\__loadI64($l12 + 1984)));
namespace\__storeI64($l11 + 2640, (namespace\__loadI64($l12 + 1992)));
F1034::run(($l11 + 2624) & 0xFFFFFFFF);
$t656 = namespace\__loadI32($l11 + 4712);
$t657 = namespace\__loadI64($l11 + 4720);
$t658 = namespace\__loadI64($l11 + 4728);
namespace\f315($t656, $t657, $t658);
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l11 + 2640)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l11 + 2632)));
namespace\__storeI64($l22, (namespace\__loadI64($l11 + 2624)));
namespace\__storeF64($l11 + 5568, (namespace\__loadF64($l12 + 2832)));
namespace\__storeI3216($l11 + 5772, (namespace\__loadI3216U($l12 + 3036)));
namespace\__storeI328($l11 + 5809, (namespace\__loadI328U($l12 + 3073)));
namespace\__storeF64($l11 + 5576, (namespace\__loadF64($l12 + 2840)));
namespace\__storeI328($l11 + 5812, (namespace\__loadI328U($l12 + 3076)));
namespace\__storeI328($l11 + 5864, (namespace\__loadI328U($l12 + 3128)));
namespace\__storeI328($l11 + 5815, (namespace\__loadI328U($l12 + 3079)));
namespace\__storeI328($l11 + 5801, (namespace\__loadI328U($l12 + 3065)));
namespace\__storeI328($l11 + 5839, (namespace\__loadI328U($l12 + 3103)));
namespace\__storeF64($l11 + 5664, (namespace\__loadF64($l12 + 2928)));
namespace\__storeF64($l11 + 5672, (namespace\__loadF64($l12 + 2936)));
namespace\__storeI328($l11 + 5841, (namespace\__loadI328U($l12 + 3105)));
namespace\__storeI328($l11 + 5854, (namespace\__loadI328U($l12 + 3118)));
$l53 = (F134::run($l15, ($l11 + 2736) & 0xFFFFFFFF));
$l12 = (namespace\__loadI32($l0 + 4952));
$l55 = ($l12 + 17) & 0xFFFFFFFF;
if ((($l55 >= $l12))) { goto B1675; }
namespace\f45(70438701, 914);
namespace\__trap();
B1680:
namespace\f48(70438701, 638);
namespace\__trap();
B1679:
namespace\f48(70438701, 711);
namespace\__trap();
B1678:
namespace\f48(70438701, 835);
namespace\__trap();
B1677:
namespace\f45(70438701, 895);
namespace\__trap();
B1676:
namespace\f48(43617594, 1);
namespace\__trap();
B1675:
namespace\__storeI32($l0 + 4952, $l55);
$l12 = (namespace\__loadI32($l11 + 2528));
$l48 = (namespace\__loadI64($l11 + 2536));
$t680 = namespace\__loadF64($l11 + 1528);
F971::run(($l11 + 2344) & 0xFFFFFFFF, $l0, $l1, 4294967295, $l53, (($l48 === 0)) ? 1299584 : $l12, $l48, $l4, $t680, $l5, 0, 0.0, 0, 0.0);
if ((((namespace\__loadI64($l11 + 2544)) === 0))) { goto B1973; }
namespace\f80($l12);
B1973:
$l12 = (namespace\__loadI32($l0 + 4952));
$l53 = ($l12 + 4294967279) & 0xFFFFFFFF;
if ((($l53 > $l12))) { goto B1673; }
namespace\__storeI32($l0 + 4952, $l53);
namespace\f145($l9, ($l11 + 2344) & 0xFFFFFFFF);
B1674:
namespace\__storeI32($l0 + 4948, $l8);
$l3 = (namespace\__loadF64($l11 + 2008));
$l67 = $l3;
$l12 = (int)(($l7 > ($l3 + (0.0001))));
if ((($l12 === 0))) { goto B1991; }
namespace\__storeF64($l11 + 2008, $l7);
$l67 = $l7;
B1991:
$l49 = (namespace\__loadI64($l11 + 1704));
if ((($l49 === 0))) { continue 2; }
namespace\__storeI328($l11 + 2116, 0);
namespace\__storeI328($l11 + 2114, 0);
if ((((namespace\__loadI328U($l11 + 2113)) !== 1))) { goto B2005; }
$l7 = (namespace\__loadF64($l11 + 1896));
$l65 = (($l7 > (0.0))) ? $l7 : (0.0);
$l7 = (namespace\__loadF64($l11 + 1904));
if ((($l7 < (0.0)))) { goto B2013; }
$l3 = 0.0;
if ((($l7 != (0.0)))) { goto B2012; }
B2013:
$l3 = $l7;
B2012:
$l7 = $l65 + $l3;
goto B2004;
B2005:
$l7 = 0.0;
if ((($l13 | ($l12 ^ 4294967295)) & 1)) { goto B2004; }
if ((($l67 > $l3))) { goto B2004; }
if ((($l3 != $l3))) { goto B2004; }
if ((($l67 == $l3))) { goto B2034; }
$l67 = $l3;
goto B2004;
B2034:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B2004:
$l7 = $l67 + $l7;
namespace\__storeF64($l11 + 2008, $l7);
$l12 = 0;
$t699 = namespace\__loadI64($l0 + 2432);
$l8 = (namespace\__loadI32($l11 + 2072));
if ((!(($l8 ^ \PHP_INT_MIN) < ($t699 ^ \PHP_INT_MIN)))) { goto B2045; }
$l12 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2045:
$t704 = namespace\__loadI64($l0 + 736);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t704 ^ \PHP_INT_MIN)))) { goto B1672; }
$l48 = (\is_int($v64 = $l49 + -1) ? $v64 : namespace\__add64($l49, -1));
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128)) === 0))) { goto B2060; }
$t709 = namespace\__loadF64($l11 + 1536);
$t710 = namespace\__loadF64($l11 + 1504);
$l12 = (namespace\__loadI32($l11 + 1696));
$t712 = namespace\__loadF64((($l12 + (namespace\__mul32((($l48 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 16);
$l4 = (((($l4 > (0.0))) ? $l4 : $t709) + ($l64 + $t710)) - $t712;
goto B2059;
B2060:
$t713 = namespace\__loadF64($l11 + 1504);
$l4 = $l64 + $t713;
$l12 = (namespace\__loadI32($l11 + 1696));
B2059:
$l8 = namespace\__mul32((($l48 & 0xFFFFFFFF)), 112);
$l13 = ($l12 + $l8) & 0xFFFFFFFF;
$t715 = namespace\__loadF64($l13 + 8);
$l7 = $l7 - $t715;
$t716 = namespace\__loadF64($l13);
$l4 = $l4 - $t716;
if ((((namespace\__loadI64($l11 + 1712)) !== 0))) { goto B2084; }
namespace\__store24($l11 + 2736, 0, $l49, $l12);
namespace\f528(($l11 + 2736) & 0xFFFFFFFF, $l49, $l49, 2005120881);
namespace\__storeI32($l11 + 1700, 0);
namespace\__storeI64($l11 + 1712, (namespace\__loadI64($l11 + 2752)));
namespace\__storeI64($l11 + 1704, (namespace\__loadI64($l11 + 2744)));
$l12 = (namespace\__loadI32($l11 + 2736));
namespace\__storeI32($l11 + 1696, $l12);
B2084:
F580::run($l0, ($l12 + $l8) & 0xFFFFFFFF, $l4, $l7);
$t722 = namespace\__loadI64($l11 + 1984);
$t723 = namespace\__loadI64($l11 + 1992);
F2169::run($l0, $t722, $t723, $l4, $l7);
$t724 = namespace\__loadI64($l11 + 1704);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t724 ^ \PHP_INT_MIN)))) { goto B1671; }
$l7 = (namespace\__loadF64((((namespace\__loadI32($l11 + 1696)) + $l8) & 0xFFFFFFFF) + 24));
namespace\__storeI64($l37, 0);
namespace\__storeI64($l37 + 8, 0);
namespace\__storeI328($l11 + 2115, 1);
namespace\__storeI328($l11 + 2118, 0);
namespace\__storeI3216($l11 + 2112, 257);
$t728 = namespace\__loadF64($l11 + 2008);
namespace\__storeF64($l11 + 2008, $l7 + $t728);
continue 2;
B1673:
namespace\f45(70438701, 937);
namespace\__trap();
B1672:
namespace\f48(1002560440, 76);
namespace\__trap();
B1671:
namespace\f48(1002560440, 165);
namespace\__trap();
B1670:
$l8 = 4294967295;
B1669:
namespace\__storeI32($l11 + 2088, $l8);
continue 1;
}
B1601:
namespace\f45(70438701, 556);
namespace\__trap();
B1507:
namespace\f48(883426625, 14);
namespace\__trap();
B1506:
namespace\f48(70438701, 500);
namespace\__trap();
B1505:
namespace\f45(70438701, 494);
namespace\__trap();
B1436:
namespace\f48(70438701, 316);
namespace\__trap();
B1253:
namespace\f48(169780681, 76);
namespace\__trap();
B1252:
namespace\f48(169780681, 46);
namespace\__trap();
B1251:
namespace\f48(169780681, 6);
namespace\__trap();
B1250:
namespace\f48(1918732979, 49);
namespace\__trap();
B1249:
namespace\f48(1918732979, 33);
namespace\__trap();
B1248:
namespace\f48(1918732979, 8);
namespace\__trap();
B1247:
if (((F1269::run($l55)) & 1)) { goto B2186; }
$l58 = (int)(($l49 < -6917529027641081856));
$l54 = namespace\__add64((($l58) ? (((($l49 >> 56) & 255)) & 31) : $l50), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B2185; }
$l58 = ($l58) ? (($l11 + 2576) & 0xFFFFFFFF) : $l53;
$t732 = ($l54 & 0xFFFFFFFF);
if ($t732 === 0) { goto B2195; } elseif ($t732 === 1) { goto B2196; } else { goto B2195; }
B2196:
if ((((namespace\f21($l58, 1054279, 3)) === 0))) { goto B2186; }
goto B2185;
B2195:
if (((namespace\f21($l58, 1054290, 2)))) { goto B2185; }
B2186:
$t737 = $l55;
if ($t737 === 0) { goto B2183; } elseif ($t737 === 1) { goto B2182; } elseif ($t737 === 2) { goto B2184; } else { goto B2182; }
B2185:
$l58 = (F1295::run(($l11 + 2576) & 0xFFFFFFFF));
if ((($l55 === 0))) { goto B2183; }
if (((($l58 & 1) === 0))) { goto B2183; }
if ((($l55 !== 2))) { goto B2182; }
B2184:
$l55 = (int)(($l49 < -6917529027641081856));
$l50 = namespace\__add64((($l55) ? (((($l49 >> 56) & 255)) & 31) : $l50), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2172; }
$l53 = ($l55) ? (($l11 + 2576) & 0xFFFFFFFF) : $l53;
$t743 = ($l50 & 0xFFFFFFFF);
if ($t743 === 0) { goto B2181; } elseif ($t743 === 1) { goto B2180; } else { goto B2181; }
B2183:
if ((($l49 < 1))) { goto B2229; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
B2229:
namespace\__storeI32($l0 + 4948, $l13);
F1236::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $l51);
$l13 = (namespace\__loadI328U($l11 + 1571));
$l53 = (namespace\__loadI328U($l11 + 2112));
$l7 = (namespace\__loadF64($l11 + 2016));
if (((((int)(($l7 > (0.0)))) === 0))) { goto B2241; }
$l58 = 0;
$t749 = namespace\__loadI64($l0 + 2432);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t749 ^ \PHP_INT_MIN)))) { goto B2247; }
$l58 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2247:
$t753 = namespace\__loadI64($l0 + 736);
if ((!(($l58 ^ \PHP_INT_MIN) < ($t753 ^ \PHP_INT_MIN)))) { goto B2177; }
if (((namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l58 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3119)))) { goto B2240; }
B2241:
$l7 = (namespace\__loadF64($l11 + 1536));
B2240:
$l53 = $l53 | $l13;
$l4 = (namespace\__loadF64($l11 + 2008));
$l49 = (namespace\__loadI64($l11 + 1752));
if (((((int)(($l49 === 0))) === 0))) { goto B2179; }
$l65 = 0.0;
$l54 = 0;
$l58 = 0;
$l61 = 0;
$l50 = 0;
goto B2178;
B2182:
if ((($l49 < 1))) { goto B2169; }
goto B2170;
B2181:
if ((((namespace\f21($l53, 1054290, 2)) === 0))) { goto B2171; }
goto B2172;
B2180:
if (((namespace\f21($l53, 1054279, 3)))) { goto B2172; }
if ((($l49 >= 1))) { goto B2170; }
goto B2169;
B2179:
$t768 = namespace\__loadI64($l0 + 736);
if ((!(($l42 ^ \PHP_INT_MIN) < ($t768 ^ \PHP_INT_MIN)))) { goto B2176; }
$t770 = namespace\__loadF64($l11 + 1504);
$t771 = namespace\__loadF64($l11 + 1536);
$t772 = namespace\__loadI328U($l11 + 2113);
$t773 = namespace\__loadF64($l11 + 1896);
$t774 = namespace\__loadF64($l11 + 1904);
$t776 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l51 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128);
$t777 = namespace\__loadI32($l11 + 1744);
F1288::run(($l11 + 2296) & 0xFFFFFFFF, $l0, $l12, $l55, $t770, $t771, $l4, $t772, $t773, $t774, $l53, $t776, $t777, $l49);
$l61 = (namespace\__loadI32($l11 + 2324));
$l58 = (namespace\__loadI32($l11 + 2320));
namespace\__storeI64($l23, 0);
$l54 = (namespace\__loadI64($l11 + 2328));
namespace\__storeI64($l23 + 8, 0);
$l50 = (namespace\__loadI64($l11 + 2336));
namespace\__storeI64($l23 + 16, 0);
$l4 = (namespace\__loadF64($l11 + 2312));
$l65 = (namespace\__loadF64($l11 + 2304));
$l7 = (namespace\__loadF64($l11 + 2296));
B2178:
$l3 = (namespace\__loadF64($l11 + 1528));
F1233::run(($l11 + 2272) & 0xFFFFFFFF, $l0, $l12);
$l67 = (namespace\__loadF64($l11 + 2288));
$l64 = (namespace\__loadF64($l11 + 2280));
$l13 = (namespace\__loadI328U($l11 + 2272));
F906::run(($l11 + 120) & 0xFFFFFFFF, $l17, $l12);
$l49 = (namespace\__loadI64($l11 + 136));
namespace\__storeI64($l11 + 2752, $l49);
namespace\__storeI64($l11 + 2744, (namespace\__loadI64($l11 + 128)));
namespace\__storeI64($l11 + 2736, (namespace\__loadI64($l11 + 120)));
$t792 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t792 ^ \PHP_INT_MIN)))) { goto B2175; }
$l13 = (int)(($l13 === 1));
$t795 = namespace\__loadI328U((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 27);
$l8 = (F1232::run(($l11 + 2736) & 0xFFFFFFFF, $t795));
if ((($l49 < 1))) { goto B2351; }
namespace\f64(($l11 + 2736) & 0xFFFFFFFF);
B2351:
$l7 = ($l13) ? $l64 : $l7;
$l3 = ($l13) ? $l67 : $l3;
if (($l8 & 1)) { goto B2358; }
$l8 = 0;
$t799 = namespace\__loadI64($l0 + 2432);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t799 ^ \PHP_INT_MIN)))) { goto B2362; }
$l8 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2362:
$t803 = namespace\__loadI64($l0 + 736);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t803 ^ \PHP_INT_MIN)))) { goto B2174; }
$l8 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l8 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059));
if (((((($l8 + 4294967292) & 0xFFFFFFFF) & 255) <= 4))) { goto B2358; }
if (((($l8 & 255) === 9))) { goto B2358; }
$l8 = (namespace\__loadI328U($l0 + 5004));
namespace\__storeI328($l0 + 5004, 0);
namespace\__storeI64($l25, (namespace\__loadI64($l5)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI328($l11 + 2124, $l55);
namespace\__storeI32($l11 + 2092, $l12);
namespace\__storeF64($l11 + 2064, $l7);
namespace\__storeF64($l11 + 2056, $l4);
namespace\__storeF64($l11 + 2048, $l65);
namespace\__storeI64($l11 + 1984, (namespace\__loadI64($l0 + 4456)));
namespace\__storeI64($l11 + 1992, (namespace\__loadI64($l0 + 4480)));
namespace\__storeI328($l11 + 2128, $l8);
namespace\__storeI328($l11 + 2123, 1);
namespace\__storeI328($l11 + 2125, $l53 & 1);
$l48 = (namespace\__loadI64($l11 + 1272));
if ((($l48 > 0))) { goto B2402; }
if ((($l48 !== -5764607523034234880))) { goto B2401; }
B2402:
namespace\f115($l25);
B2401:
namespace\__storeI64($l11 + 1296, $l50);
namespace\__storeI64($l11 + 1288, $l54);
namespace\__storeI32($l11 + 1284, $l61);
namespace\__storeI32($l11 + 1280, $l58);
namespace\__storeF64($l11 + 1248, $l3);
namespace\__storeF64($l11 + 1240, $l7);
namespace\__storeI32($l11 + 1232, $l12);
namespace\__storeI328($l11 + 1224, 1);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1304) & 0xFFFFFFFF, $l26, 72);
namespace\__copy($__bloodpdfEngineM, ($l11 + 296) & 0xFFFFFFFF, ($l11 + 1376) & 0xFFFFFFFF, 760);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1376) & 0xFFFFFFFF, 0, 760);
$t818 = namespace\f69(($l11 + 2136) & 0xFFFFFFFF, 760, 1624881925);
namespace\__copy($__bloodpdfEngineM, $t818, ($l11 + 296) & 0xFFFFFFFF, 760);
namespace\__storeI64($l40, 0);
namespace\__storeI64($l40 + 8, 0);
namespace\__storeI64($l40 + 16, 0);
namespace\__storeI64($l11 + 1056, 0);
namespace\__storeI64($l11 + 1064, 0);
$t819 = namespace\__loadI32($l11 + 1304);
$t820 = namespace\__loadF64($l11 + 1312);
$t821 = namespace\__loadF64($l11 + 1320);
F2160::run($l0, $l1, ($l11 + 2136) & 0xFFFFFFFF, $t819, $t820, $t821, $l39, 0, 0.0, ($l11 + 1056) & 0xFFFFFFFF, $l20, $l10);
if ((((namespace\__loadI64($l11 + 1344)) < 1))) { goto B2434; }
namespace\f64($l39);
B2434:
namespace\__zero24($l39);
continue 2;
B2358:
if ((($l50 === 0))) { goto B2445; }
namespace\f80($l58);
B2445:
$l8 = (namespace\__loadI328U($l0 + 5004));
namespace\__storeI328($l0 + 5004, 0);
namespace\__storeI64($l11 + 1984, (namespace\__loadI64($l0 + 4456)));
namespace\__storeI64($l11 + 1992, (namespace\__loadI64($l0 + 4480)));
namespace\__storeI328($l11 + 2128, $l8);
$l8 = (namespace\__loadI32($l0 + 4948));
$l13 = ($l8 + $l52) & 0xFFFFFFFF;
if ((($l13 < $l8))) { goto B2173; }
namespace\__storeI32($l0 + 4948, $l13);
if ((($l13 < 256))) { goto B2465; }
F1289::run($l9);
goto B2464;
B2465:
$l13 = (namespace\__loadI328U($l0 + 5008));
$t832 = namespace\__loadI328U($l11 + 2127);
$t833 = namespace\__loadI64($l11 + 1752);
namespace\__storeI328($l0 + 5008, $t832 & ((int)(($t833 === 0))));
namespace\__storeI64($l11 + 2232, 0);
namespace\__storeI64($l11 + 2240, 0);
F1290::run($l0, $l1, $l12, $l7, $l3, $l5, 0, 0.0, ($l11 + 2232) & 0xFFFFFFFF, $l9);
namespace\__storeI328($l0 + 5008, $l13);
B2464:
namespace\__storeI32($l0 + 4948, $l8);
F2161::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $l12, $l55, $l53, $l65, $l4, $l7);
continue 1;
B2177:
namespace\f48(70438701, 1087);
namespace\__trap();
B2176:
namespace\f48(70438701, 1122);
namespace\__trap();
B2175:
namespace\f48(1200480702, 12);
namespace\__trap();
B2174:
namespace\f48(1200480702, 27);
namespace\__trap();
B2173:
namespace\f45(70438701, 1283);
namespace\__trap();
B2172:
$t834 = namespace\__loadI64($l0 + 2648);
if ((!(($l48 ^ \PHP_INT_MIN) < ($t834 ^ \PHP_INT_MIN)))) { goto B2500; }
$t837 = namespace\__loadI328U((((namespace\__loadI32($l0 + 2640)) + $l8) & 0xFFFFFFFF) + 27);
$l8 = (F1232::run(($l11 + 2576) & 0xFFFFFFFF, $t837));
if ((($l49 < 1))) { goto B2508; }
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
B2508:
if (($l8 & 1)) { goto B2169; }
if (((((F2170::run($l0, $l12, 0)) & 1) === 0))) { goto B2169; }
$l48 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 2176, $l48);
namespace\__storeI64($l11 + 2168, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l11 + 2160, (namespace\__loadI64($l5)));
if ((($l48 > 0))) { goto B2526; }
if ((($l48 !== -5764607523034234880))) { goto B2525; }
B2526:
namespace\f115(($l11 + 2160) & 0xFFFFFFFF);
$l48 = (namespace\__loadI64($l11 + 2176));
B2525:
F2171::run($l0, $l1, ($l11 + 1376) & 0xFFFFFFFF, $l12, $l51, ($l11 + 2160) & 0xFFFFFFFF);
if ((($l48 < 1))) { goto B1246; }
namespace\f64(($l11 + 2160) & 0xFFFFFFFF);
goto B1246;
B2500:
namespace\f48(70438701, 997);
namespace\__trap();
B2171:
if ((($l49 < 1))) { goto B2169; }
B2170:
namespace\f64(($l11 + 2576) & 0xFFFFFFFF);
B2169:
$t851 = namespace\__loadI64($l0 + 736);
if (((($l42 ^ \PHP_INT_MIN) < ($t851 ^ \PHP_INT_MIN)))) { goto B2550; }
namespace\f48(70438701, 1031);
namespace\__trap();
B2550:
$t853 = namespace\__loadF64($l11 + 1536);
$l7 = (namespace\__loadF64($l11 + 1528));
$t855 = namespace\__loadI328U($l11 + 1568);
$t857 = namespace\__loadI328U((((namespace\__loadI32($l0 + 728)) + ((($l51 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128);
F1350::run($l0, $l1, $l2, $l12, $l51, $t853, $l7, ($t855) ? $l7 : (-1.0), $t857, $l5, $l24);
B1246:
namespace\__storeI32($l0 + 4948, $l13);
continue 1;
B1245:
$l67 = (namespace\f245(($l12 + 1640) & 0xFFFFFFFF, $l3));
$l7 = (namespace\__loadF64($l11 + 2760));
$l65 = (namespace\__loadF64($l11 + 2752));
if ((($l53 === 0))) { goto B2574; }
if (((($l55 & 255) === 0))) { goto B1244; }
if (((($l8 & 255) === 0))) { goto B1244; }
$l64 = 0.0;
$l3 = ($l3 - $l65) - $l67;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B1244; }
if ((($l3 == (0.0)))) { goto B1244; }
$l64 = $l3;
goto B1244;
B2574:
$l64 = 0.0;
$l3 = ($l3 - $l65) - $l67;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B1244; }
if ((($l3 == (0.0)))) { goto B1244; }
$l64 = $l3;
B1244:
$l67 = 0.0;
$l3 = ($l7 - $l4) * (0.5);
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B2599; }
$l67 = $l3;
if ((($l3 != (0.0)))) { goto B2599; }
$l67 = 0.0;
B2599:
$l3 = $l63 + $l64;
$l64 = (\floor((($l67 * (1.3333333333333333)) + (0.5)))) * (0.75);
$l67 = ($l4 - $l7) * (0.5);
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B2611; }
if ((($l67 != (0.0)))) { goto B2610; }
B2611:
$l67 = 0.0;
B2610:
$t872 = namespace\__loadF64($l11 + 2736);
$t873 = namespace\__loadF64($l11 + 2744);
F580::run($l0, ($l11 + 2736) & 0xFFFFFFFF, $l3 - $t872, $l67 - $t873);
namespace\__storeF64($l11 + 2040, $l65 + $l3);
namespace\__storeF64($l11 + 2032, $l3);
namespace\__storeF64($l11 + 2024, $l64);
if ((($l4 > $l7))) { goto B2626; }
if ((($l7 != $l7))) { goto B2626; }
if ((($l4 == $l7))) { goto B2631; }
$l4 = $l7;
goto B2626;
B2631:
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) & (\unpack('q', \pack('e', $l4))[1]))))[1];
B2626:
$l7 = $l62 + $l4;
$t877 = namespace\__loadF64($l11 + 2008);
if (((((int)(($l7 > $t877))) === 0))) { goto B2639; }
namespace\__storeF64($l11 + 2008, $l7);
B2639:
namespace\__copy($__bloodpdfEngineM, ($l11 + 2624) & 0xFFFFFFFF, ($l11 + 2736) & 0xFFFFFFFF, 112);
namespace\f145($l28, ($l11 + 2624) & 0xFFFFFFFF);
namespace\__storeI32($l0 + 4948, $l13);
continue 1;
}
break;
}
B63:
namespace\f45(812440962, 4);
namespace\__trap();
}
}
