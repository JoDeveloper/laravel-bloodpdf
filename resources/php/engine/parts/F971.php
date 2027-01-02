<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F971 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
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
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0.0;
$l72 = 0.0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0.0;
$l93 = 0.0;
$l94 = 0.0;
$l95 = 0.0;
$l96 = 0.0;
$l97 = 0;
$l98 = 0.0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0.0;
$l104 = 0.0;
$l105 = 0.0;
$l106 = 0.0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0;
$l114 = 0;
$l115 = 0;
$l116 = 0;
$l14 = ($__bloodpdfEngineG0 - 5696) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
namespace\__fill($__bloodpdfEngineM, ($l14 + 2048) & 0xFFFFFFFF, 0, 232);
$t0 = namespace\__loadI64($l1 + 736);
$l16 = $l4;
if ((!(($l16 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B110; }
$l17 = ((namespace\__loadI32($l1 + 728)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l3 === 4294967295))) { goto B117; }
if (((((namespace\__loadI328U($l1 + 5008)) & 1) === 0))) { goto B117; }
$l15 = (int)(((namespace\__loadI328U($l17 + 3060)) < 2));
B117:
$l18 = (namespace\__loadI328U((($l17 + 1488) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U($l17 + 3108));
namespace\__storeI328($l1 + 5008, 0);
F138::run(($l14 + 5584) & 0xFFFFFFFF, $l17, $l7);
F139::run(($l14 + 5552) & 0xFFFFFFFF, $l17);
F561::run(($l14 + 5520) & 0xFFFFFFFF, $l17, $l7);
if ((($l3 === 4294967295))) { goto B134; }
F972::run(($l14 + 416) & 0xFFFFFFFF, ($l1 + 2496) & 0xFFFFFFFF, $l3, $l9);
namespace\__storeI64($l14 + 1048, (namespace\__loadI64($l14 + 432)));
namespace\__storeI64($l14 + 1040, (namespace\__loadI64($l14 + 424)));
namespace\__storeI64($l14 + 1032, (namespace\__loadI64($l14 + 416)));
goto B108;
B134:
$l20 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l14 + 1048, $l20);
namespace\__storeI64($l14 + 1040, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l14 + 1032, (namespace\__loadI64($l9)));
if ((($l20 > 0))) { goto B109; }
if ((($l20 === -5764607523034234880))) { goto B109; }
goto B108;
B110:
namespace\f48(199775997, 2);
namespace\__trap();
B109:
namespace\f115(($l14 + 1032) & 0xFFFFFFFF);
B108:
namespace\__storeI64($l14 + 5512, (namespace\__loadI64($l14 + 1048)));
namespace\__storeI64($l14 + 5504, (namespace\__loadI64($l14 + 1040)));
namespace\__storeI64($l14 + 5496, (namespace\__loadI64($l14 + 1032)));
$l21 = 0;
if (($l10 & 255)) { goto B171; }
$l21 = (int)(((namespace\__loadI328U((($l17 + 1488) & 0xFFFFFFFF))) === 0));
B171:
$l22 = 0.0;
$l23 = 0.0;
$l24 = (namespace\__loadI328U($l17 + 3103));
if (($l24)) { goto B179; }
$l23 = (namespace\__loadF64($l17 + 2936));
$l22 = (namespace\__loadF64($l17 + 2928));
B179:
$l9 = ($l17 + 1656) & 0xFFFFFFFF;
$l25 = ($l17 + 1704) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l17 + 3104)))) { goto B192; }
$l26 = 0;
goto B191;
B192:
$l26 = (int)(((namespace\__loadI328U((($l17 + 1488) & 0xFFFFFFFF))) !== 0));
B191:
$l27 = (namespace\__loadI328U($l9));
$l28 = (namespace\__loadI328U($l25));
F576::run(($l14 + 5480) & 0xFFFFFFFF, ($l17 + 2720) & 0xFFFFFFFF);
F576::run(($l14 + 5464) & 0xFFFFFFFF, ($l17 + 2752) & 0xFFFFFFFF);
F576::run(($l14 + 5448) & 0xFFFFFFFF, ($l17 + 2768) & 0xFFFFFFFF);
F576::run(($l14 + 5432) & 0xFFFFFFFF, ($l17 + 2736) & 0xFFFFFFFF);
F973::run(($l14 + 400) & 0xFFFFFFFF, $l1, $l3, 1);
$l20 = (namespace\__loadI64($l14 + 400));
if (((($l20 & 255) !== 1))) { goto B217; }
$l20 = (($l20 >> 32) & 4294967295);
$t34 = namespace\__loadI64($l1 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B216; }
$t36 = namespace\__loadI32($l1 + 728);
namespace\__copy($__bloodpdfEngineM, ($l14 + 2280) & 0xFFFFFFFF, ($t36 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF, 3152);
F130::run(($l14 + 2280) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l14 + 4696));
$l20 = (namespace\__loadI64($l14 + 4744));
if (((((int)((($l29 | $l20) === 0))) === 0))) { goto B230; }
$l20 = 0;
if ((((namespace\__loadI64($l14 + 4720)) === 0))) { goto B229; }
B230:
$t42 = namespace\__loadI32($l14 + 4688);
$t43 = namespace\__loadI32($l14 + 4736);
$t44 = namespace\__loadI32($l14 + 4712);
$l30 = (namespace\__loadI64($l14 + 4720));
$t46 = namespace\__loadI32($l1 + 4924);
F974::run($l1, (($l29 === 0)) ? 1299584 : $t42, $l29, (($l20 === 0)) ? 1299584 : $t43, $l20, (($l30 === 0)) ? 1299584 : $t44, $l30, $t46);
B229:
namespace\f888(($l14 + 2280) & 0xFFFFFFFF);
B217:
$l31 = ($l17 + 1472) & 0xFFFFFFFF;
F975::run(($l14 + 2048) & 0xFFFFFFFF, $l1, $l3, $l5, $l6);
$l32 = (namespace\__loadI32($l14 + 2048));
$l33 = 0;
namespace\__storeI64($l14 + 2048, 0);
$l34 = (namespace\__loadI64($l14 + 2056));
namespace\__storeI64($l14 + 2056, 0);
$l35 = (namespace\__loadI64($l14 + 2064));
namespace\__storeI64($l14 + 2064, 0);
$l36 = (namespace\__loadI32($l14 + 2072));
namespace\__storeI64($l14 + 2072, 0);
$l37 = (namespace\__loadI64($l14 + 2080));
namespace\__storeI64($l14 + 2080, 0);
$l38 = (namespace\__loadI64($l14 + 2088));
namespace\__storeI64($l14 + 2088, 0);
$l39 = (namespace\__loadI64($l14 + 2112));
namespace\__storeI64($l14 + 2112, 0);
$l40 = (namespace\__loadI64($l14 + 2104));
namespace\__storeI64($l14 + 2104, 0);
$l41 = (namespace\__loadI32($l14 + 2096));
namespace\__storeI64($l14 + 2096, 0);
$l42 = (namespace\__loadI32($l14 + 2120));
namespace\__storeI64($l14 + 2120, 0);
$l43 = (namespace\__loadI64($l14 + 2128));
$l44 = (namespace\__loadI64($l14 + 2136));
namespace\__storeI64($l14 + 2136, 0);
namespace\__storeI64($l14 + 2128, 0);
$l45 = (namespace\__loadI64($l14 + 2160));
$l46 = (namespace\__loadI64($l14 + 2152));
$l47 = (namespace\__loadI32($l14 + 2144));
namespace\__zero24($l14 + 2144);
$l48 = (namespace\__loadI64($l14 + 2184));
$l49 = (namespace\__loadI64($l14 + 2176));
$l50 = (namespace\__loadI32($l14 + 2168));
namespace\__zero24($l14 + 2168);
$l51 = (namespace\__loadI64($l14 + 2208));
$l52 = (namespace\__loadI64($l14 + 2200));
$l53 = (namespace\__loadI32($l14 + 2192));
namespace\__zero24($l14 + 2192);
$l54 = (namespace\__loadI64($l14 + 2232));
$l55 = (namespace\__loadI64($l14 + 2224));
$l56 = (namespace\__loadI32($l14 + 2216));
$l57 = (namespace\__loadI328U($l14 + 2272));
namespace\__zero24($l14 + 2216);
$l58 = (namespace\__loadI64($l14 + 2256));
$l59 = (namespace\__loadI64($l14 + 2248));
$l60 = (namespace\__loadI32($l14 + 2240));
namespace\__zero24($l14 + 2240);
$l30 = (namespace\__loadI64($l14 + 2264));
if ((($l30 !== 0))) { goto B215; }
if ((($l58 === 0))) { goto B342; }
namespace\f80($l60);
B342:
if ((($l51 === 0))) { goto B347; }
namespace\f80($l53);
B347:
if ((($l48 === 0))) { goto B352; }
namespace\f80($l50);
B352:
if ((($l45 === 0))) { goto B357; }
namespace\f80($l47);
B357:
if ((($l44 === 0))) { goto B362; }
namespace\f80($l42);
B362:
if ((($l39 === 0))) { goto B367; }
namespace\f80($l41);
B367:
if ((($l38 === 0))) { goto B372; }
namespace\f80($l36);
B372:
if ((($l24 === 0))) { goto B378; }
namespace\__zero24($l14 + 2024);
namespace\__storeI64($l14 + 2016, 0);
$t85 = namespace\__loadF64($l14 + 5480);
$t86 = namespace\__loadI328U($l14 + 5492);
$l61 = (F976::run($t85, $t86)) * (0.5);
$t88 = namespace\__loadF64($l14 + 5432);
$t89 = namespace\__loadI328U($l14 + 5444);
$l62 = (F976::run($t88, $t89)) * (0.5);
$t91 = namespace\__loadF64($l14 + 5464);
$t92 = namespace\__loadI328U($l14 + 5476);
$l63 = (F976::run($t91, $t92)) * (0.5);
$t94 = namespace\__loadF64($l14 + 5448);
$t95 = namespace\__loadI328U($l14 + 5460);
$l64 = (F976::run($t94, $t95)) * (0.5);
goto B377;
B378:
namespace\__storeI64($l14 + 2040, (namespace\__loadI64($l14 + 5608)));
namespace\__storeI64($l14 + 2032, (namespace\__loadI64($l14 + 5600)));
namespace\__storeI64($l14 + 2024, (namespace\__loadI64($l14 + 5592)));
namespace\__storeI64($l14 + 2016, (namespace\__loadI64($l14 + 5584)));
$l64 = (namespace\__loadF64($l14 + 5576));
$l63 = (namespace\__loadF64($l14 + 5568));
$l62 = (namespace\__loadF64($l14 + 5560));
$l61 = (namespace\__loadF64($l14 + 5552));
B377:
$l65 = ($l14 + 888) & 0xFFFFFFFF;
$l66 = ((($l14 + 824) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
namespace\__storeF64($l14 + 2008, $l64);
namespace\__storeF64($l14 + 2000, $l63);
namespace\__storeF64($l14 + 1992, $l62);
namespace\__storeF64($l14 + 1984, $l61);
$l67 = 0.0;
$l6 = 0;
$l68 = (namespace\__loadF64($l14 + 2032));
$l69 = (namespace\__loadF64($l14 + 2016));
$l70 = (namespace\__loadF64($l14 + 2024));
$l71 = (namespace\__loadF64($l14 + 2040));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l32 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === $l6))) { goto B439; }
$t110 = namespace\__loadI32($l9);
F977::run(($l14 + 488) & 0xFFFFFFFF, $l1, $l2, $t110, 0);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l72 = (namespace\__loadF64($l14 + 488));
if ((($l67 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
break;
}
$l67 = (($l67 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1]) : $l72;
continue 1;
B439:
break;
}
$l73 = $l62 + ($l64 + ($l71 + $l70));
if (((($l10 & 255) !== 1))) { goto B463; }
$l72 = 0.0;
$l62 = $l11 - $l73;
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B462; }
$l72 = $l62;
if ((($l62 != (0.0)))) { goto B462; }
$l72 = 0.0;
goto B462;
B463:
namespace\f562(($l14 + 32) & 0xFFFFFFFF, $l31, $l7);
if ((((namespace\__loadI64($l14 + 32)) !== 1))) { goto B477; }
$t119 = namespace\__loadI328U((($l17 + 3061) & 0xFFFFFFFF));
$t120 = namespace\__loadI64($l14 + 40);
$t121 = F563::run($t119, \unpack('e', \pack('q', $t120))[1], $l70, $l71, $l62, $l64);
$l72 = (F564::run($l17, $t121, $l7, $l70, $l71, $l62, $l64));
goto B462;
B477:
$l72 = (F564::run($l17, 0.0, $l7, $l70, $l71, $l62, $l64));
B462:
$l62 = $l69 + $l68;
$l72 = $l73 + $l72;
if ((($l72 > $l67))) { goto B492; }
if ((($l67 != $l67))) { goto B492; }
if ((($l72 == $l67))) { goto B498; }
$l72 = $l67;
goto B492;
B498:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B492:
$l67 = $l61 + $l62;
if (($l10 & 255)) { goto B507; }
F565::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l72, ($l14 + 5520) & 0xFFFFFFFF);
B507:
$l64 = $l63 + $l67;
$l74 = ($l56 + 37) & 0xFFFFFFFF;
$l36 = (namespace\__loadI32($l1 + 736));
$l41 = (namespace\__loadI32($l1 + 728));
$l75 = (namespace\__loadI32($l1 + 2424));
$l33 = (namespace\__loadI64($l1 + 2432));
$l20 = 0;
$l76 = 0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l74 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l5;
if ((($l55 === $l20))) { goto B214; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if (((namespace\__loadI328U($l9)))) { continue 1; }
break;
}
$l25 = ($l9 + 4294967259) & 0xFFFFFFFF;
$l29 = (namespace\__loadI64($l25 + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l9 = (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l6))) { continue 3; }
if ((($l30 === $l6))) { goto B551; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l19 = (namespace\__loadI32($l25));
$l5 = ($l19 + $l9) & 0xFFFFFFFF;
$l77 = ($l9 + 32) & 0xFFFFFFFF;
$l9 = $l77;
if (((namespace\__loadI328U($l5)))) { continue 1; }
break;
}
$l5 = (namespace\__loadI32((((($l19 + $l77) & 0xFFFFFFFF) + 4294967236) & 0xFFFFFFFF) + 24));
if ((($l5 !== 4294967295))) { goto B569; }
$l62 = 0.0;
goto B548;
B569:
$l9 = 0;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B578; }
$l9 = (namespace\__loadI32((($l75 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B578:
if ((($l9 >= $l36))) { goto B550; }
$l9 = ($l41 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f562(($l14 + 16) & 0xFFFFFFFF, ($l9 + 1496) & 0xFFFFFFFF, $l8);
$l11 = 0.0;
if ((((namespace\__loadI64($l14 + 16)) !== 1))) { goto B589; }
$t148 = namespace\__loadI64($l14 + 24);
$l11 = \unpack('e', \pack('q', $t148))[1];
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B593; }
if ((($l11 != (0.0)))) { goto B589; }
B593:
$l11 = 0.0;
B589:
namespace\f562($l14, ($l9 + 1568) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l14)) !== 1))) { goto B549; }
$l30 = (namespace\__loadI64($l14 + 8));
$l62 = \unpack('e', \pack('q', $l30))[1];
if ((($l11 > $l62))) { goto B549; }
if ((($l62 != $l62))) { goto B549; }
if ((($l11 != $l62))) { goto B548; }
$l62 = \unpack('e', \pack('q', ($l30 & (\unpack('q', \pack('e', $l11))[1]))))[1];
goto B548;
B551:
namespace\f48(199775997, 368);
namespace\__trap();
B550:
namespace\f48(199775997, 389);
namespace\__trap();
B549:
$l62 = $l11;
B548:
$l76 = (\is_int($v64 = $l76 + 1) ? $v64 : namespace\__add64($l76, 1));
if ((($l76 === 0))) { goto B627; }
$l67 = $l67 + $l62;
continue 1;
B627:
break;
}
break;
}
namespace\f45(199775997, 433);
namespace\__trap();
B216:
namespace\f48(199775997, 134);
namespace\__trap();
B215:
$l78 = ((($l14 + 632) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l79 = ($l14 + 960) & 0xFFFFFFFF;
$l80 = (int)(($l19 === 2));
$l81 = (int)(($l18 === 2));
$l75 = (namespace\__loadI32($l1 + 2424));
$l82 = (namespace\__loadI64($l1 + 2432));
$l66 = (namespace\__loadI32($l1 + 728));
$l83 = (namespace\__loadI64($l1 + 736));
$l74 = ($l83 & 0xFFFFFFFF);
$l19 = 0;
$l76 = 0;
$l77 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l84 = $l33;
$l65 = $l19;
if ((($l76 === $l55))) { goto B689; }
$l25 = ($l56 + (namespace\__mul32((($l76 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l25 + 8));
$l33 = (\is_int($v64 = $l84 + $l20) ? $v64 : namespace\__add64($l84, $l20));
if (((($l33 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN)))) { goto B688; }
$l9 = (namespace\__loadI328U($l25 + 36));
if ((((namespace\__loadI328U($l25 + 24)) === 0))) { goto B705; }
$l5 = (namespace\__loadI32($l25 + 32));
if ((($l5 >= $l74))) { goto B687; }
$l19 = 1;
$l5 = ($l66 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F978::run($l5)) & 1)) { goto B704; }
if (((namespace\__loadI328U((($l5 + 1512) & 0xFFFFFFFF))))) { goto B704; }
if ((((namespace\f245(($l5 + 1568) & 0xFFFFFFFF, -1.0)) > (0.0)))) { goto B704; }
B705:
$l19 = $l65;
B704:
$l76 = (\is_int($v64 = $l76 + 1) ? $v64 : namespace\__add64($l76, 1));
$l77 = (((int)(($l9 === 8))) & ((int)(((127 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))))) | $l77;
if ((((255 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { continue 1; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l5 = (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) | 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l5;
if ((($l20 === $l6))) { continue 3; }
if ((($l29 === $l6))) { goto B686; }
$l5 = ($l9 + 32) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l24 === 0))) { continue 1; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l25)) + $l9) & 0xFFFFFFFF)));
if ((($l9 === 4294967295))) { continue 1; }
break;
}
$l5 = 0;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B755; }
$l5 = (namespace\__loadI32((($l75 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B755:
if ((($l5 >= $l74))) { goto B685; }
$l19 = (F978::run(($l66 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF)) | $l19;
continue 1;
}
break;
}
B689:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B684; }
$l85 = (namespace\__loadI328U((($l66 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3128));
if ((($l24 === 0))) { goto B776; }
$l9 = 0;
if (($l15 & $l77)) { goto B780; }
if (((((F979::run($l84, $l30)) & 1) === 0))) { goto B780; }
F980::run($l79, $l1, (($l55 === 0)) ? 1299584 : $l56, $l55, (($l49 === 0)) ? 1299584 : $l50, $l49, (($l52 === 0)) ? 1299584 : $l53, $l52, $l17, $l30, $l84, (int)((($l85 & 255) !== 0)));
$l9 = 1;
B780:
namespace\__storeI328($l14 + 952, $l9);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1760) & 0xFFFFFFFF, ($l14 + 952) & 0xFFFFFFFF, 80);
if ((((namespace\__loadI328U($l14 + 1760)) === 0))) { goto B791; }
$l6 = 0;
namespace\f20(($l14 + 384) & 0xFFFFFFFF, $l84, 0, $l30, 0);
$l19 = (int)(((namespace\__loadI64($l14 + 392)) !== 0));
$l73 = 0.0;
$l77 = (namespace\__loadI32($l14 + 1768));
$l20 = (namespace\__loadI64($l14 + 1776));
$l29 = (namespace\__loadI64($l14 + 384));
$l64 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l77 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l9 = ($l77 + (namespace\__mul32(((((\is_int($v64 = $l29 + $l6) ? $v64 : namespace\__add64($l29, $l6))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B811; }
if ((($l20 === $l6))) { goto B683; }
$l72 = (F981::run($l5));
if ((($l64 > $l72))) { goto B818; }
if ((($l72 != $l72))) { goto B818; }
if ((($l64 == $l72))) { goto B825; }
$l64 = $l72;
goto B818;
B825:
$l64 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l64))[1]))))[1];
B818:
if (($l19)) { goto B682; }
if ((!namespace\__ltu64(((\is_int($v64 = $l29 + $l6) ? $v64 : namespace\__add64($l29, $l6))), $l20))) { goto B681; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l72 = (F981::run($l9));
$l25 = ($l9 + 24) & 0xFFFFFFFF;
$l9 = $l25;
if ((($l73 > $l72))) { continue 1; }
$l9 = $l25;
if ((($l72 != $l72))) { continue 1; }
break;
}
$l73 = (($l73 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l72;
continue 1;
B811:
break;
}
$l76 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if ((($l76 === 0))) { goto B680; }
$l9 = $l85 & 255;
$l86 = ($l9) ? 0 : $l30;
$l83 = ($l9) ? $l30 : 0;
$l62 = 0.0;
$l9 = (namespace\__loadI32($l14 + 1792));
$l33 = (namespace\__loadI64($l14 + 1800));
$l6 = 0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (\is_int($v64 = $l76 * $l6) ? $v64 : namespace\__mul64($l76, $l6));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l84 === $l6))) { goto B775; }
namespace\f20(($l14 + 368) & 0xFFFFFFFF, $l6, 0, $l76, 0);
if (($addr = $l14 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B679; }
if (($addr = $l14 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l82 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l29 = (\is_int($v64 = $l82 + $l83) ? $v64 : namespace\__add64($l82, $l83));
if (((($l29 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B678; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B677; }
$l72 = (F981::run(($l9 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l67 > $l72))) { goto B888; }
if ((($l72 != $l72))) { goto B888; }
if ((($l67 == $l72))) { goto B895; }
$l67 = $l72;
goto B888;
B895:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B888:
$l29 = (\is_int($v64 = $l20 + $l86) ? $v64 : namespace\__add64($l20, $l86));
if (((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B676; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B675; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l20 = (\is_int($v64 = $l20 + $l76) ? $v64 : namespace\__add64($l20, $l76));
$l72 = (F981::run(($l9 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l62 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
break;
}
$l62 = (($l62 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1]) : $l72;
continue 1;
}
B791:
$l87 = ($l56 + 8) & 0xFFFFFFFF;
$t228 = namespace\__loadF64($l14 + 5480);
$t229 = namespace\__loadI328U($l14 + 5492);
$l64 = (F976::run($t228, $t229));
$t231 = namespace\__loadF64($l14 + 5464);
$t232 = namespace\__loadI328U($l14 + 5476);
$l73 = (F976::run($t231, $t232));
$t234 = namespace\__loadF64($l14 + 5448);
$t235 = namespace\__loadI328U($l14 + 5460);
$l67 = (F976::run($t234, $t235));
$t237 = namespace\__loadF64($l14 + 5432);
$t238 = namespace\__loadI328U($l14 + 5444);
$l62 = (F976::run($t237, $t238));
$l74 = (namespace\__loadI32($l1 + 728));
$l79 = (namespace\__loadI32($l1 + 2424));
$l84 = (namespace\__loadI64($l1 + 2432));
$l66 = ((namespace\__loadI64($l1 + 736)) & 0xFFFFFFFF);
$l19 = 0;
$l76 = 0;
$l25 = 1;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l87 + (namespace\__mul32((($l76 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l5;
$l33 = $l76;
if ((($l55 === $l33))) { goto B954; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l76 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l20 = (namespace\__loadI64($l9));
if ((($l20 === 0))) { continue 1; }
break;
}
$l75 = ($l9 + 4294967288) & 0xFFFFFFFF;
if (($l19 & 1)) { goto B970; }
$l25 = (namespace\__loadI32($l75));
$l29 = (namespace\__loadI64($l25 + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l82 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l9 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l6))) { goto B970; }
if ((($l82 === $l6))) { goto B674; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l19 = (namespace\__loadI32($l25));
$l5 = ($l19 + $l9) & 0xFFFFFFFF;
$l77 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l77;
if (((namespace\__loadI328U($l5)))) { continue 1; }
break;
}
$l9 = 0;
$l5 = (namespace\__loadI32((((($l19 + $l77) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN)))) { goto B1000; }
$l9 = (namespace\__loadI32((($l79 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1000:
if ((($l9 >= $l66))) { goto B673; }
$l9 = ($l74 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t259 = namespace\__loadF64($l9 + 2720);
$t260 = namespace\__loadI328U((($l9 + 2732) & 0xFFFFFFFF));
$l72 = (F976::run($t259, $t260));
if ((($l64 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l64 = (($l64 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l64))[1]))))[1]) : $l72;
continue 1;
}
B970:
$l83 = ((($l20 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN))) ? $l20 : 128;
$l75 = (namespace\__loadI32($l75));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l83))) { goto B1029; }
$l19 = 1;
$l25 = 0;
$l6 = $l33;
continue 2;
B1029:
$l82 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l25 = ($l75 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l25 + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l9 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 !== $l6))) { goto B1048; }
$l6 = $l82;
continue 3;
B1048:
if ((($l29 === $l6))) { goto B672; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l19 = (namespace\__loadI32($l25));
$l5 = ($l19 + $l9) & 0xFFFFFFFF;
$l77 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l77;
if (((namespace\__loadI328U($l5)) & 1)) { continue 1; }
break;
}
$l9 = 0;
$l5 = ((($l19 + $l77) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l5));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN)))) { goto B1068; }
$l9 = (namespace\__loadI32((($l79 + (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1068:
if ((($l9 >= $l66))) { goto B671; }
$l29 = (namespace\__loadI6416U($l5 + 20));
$l19 = ($l74 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l5 + 4));
if (($l9)) { goto B1082; }
$t279 = namespace\__loadF64($l19 + 2768);
$t280 = namespace\__loadI328U((($l19 + 2780) & 0xFFFFFFFF));
$l72 = (F976::run($t279, $t280));
if ((($l67 > $l72))) { goto B1082; }
if ((($l72 != $l72))) { goto B1082; }
if ((($l67 == $l72))) { goto B1095; }
$l67 = $l72;
goto B1082;
B1095:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B1082:
if ((namespace\__ltu64(((\is_int($v64 = $l29 + $l9) ? $v64 : namespace\__add64($l29, $l9))), $l30))) { continue 1; }
$t286 = namespace\__loadF64($l19 + 2736);
$t287 = namespace\__loadI328U((($l19 + 2748) & 0xFFFFFFFF));
$l72 = (F976::run($t286, $t287));
if ((($l62 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l62 = (($l62 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1]) : $l72;
continue 1;
}
break;
}
B954:
break;
}
if (($l25 & 1)) { goto B775; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B669; }
$l9 = ($l56 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l9 + 8));
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B670; }
$l77 = ((namespace\__loadI32($l9)) + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l77 + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l9 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l6))) { goto B775; }
if ((($l29 === $l6))) { goto B668; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l25 = (namespace\__loadI32($l77));
$l5 = ($l25 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l19;
if (((namespace\__loadI328U($l5)))) { continue 1; }
break;
}
$l9 = 0;
$l5 = (namespace\__loadI32((((($l25 + $l19) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN)))) { goto B1158; }
$l9 = (namespace\__loadI32((($l79 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1158:
if ((($l9 >= $l66))) { goto B667; }
$l9 = ($l74 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t306 = namespace\__loadF64($l9 + 2752);
$t307 = namespace\__loadI328U((($l9 + 2764) & 0xFFFFFFFF));
$l72 = (F976::run($t306, $t307));
if ((($l73 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l73 = (($l73 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l72;
continue 1;
}
B776:
namespace\__storeI328($l14 + 952, 0);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1760) & 0xFFFFFFFF, ($l14 + 952) & 0xFFFFFFFF, 80);
namespace\__storeI64($l14 + 944, (namespace\__loadI64($l14 + 5608)));
namespace\__storeI64($l14 + 936, (namespace\__loadI64($l14 + 5600)));
namespace\__storeI64($l14 + 928, (namespace\__loadI64($l14 + 5592)));
namespace\__storeI64($l14 + 920, (namespace\__loadI64($l14 + 5584)));
$l64 = 0.0;
$l73 = 0.0;
$l72 = 0.0;
$l67 = 0.0;
goto B774;
B775:
namespace\__zero24($l14 + 928);
namespace\__storeI64($l14 + 920, 0);
$l64 = $l64 * (0.5);
$l73 = $l73 * (0.5);
$l72 = $l67 * (0.5);
$l67 = $l62 * (0.5);
B774:
namespace\__storeI64($l14 + 1744, (namespace\__loadI64($l14 + 936)));
namespace\__storeI64($l14 + 1728, (namespace\__loadI64($l14 + 920)));
namespace\__storeI64($l14 + 1736, (namespace\__loadI64($l14 + 928)));
namespace\__storeI64($l14 + 1752, (namespace\__loadI64($l14 + 944)));
$l62 = (namespace\__loadF64($l14 + 5568));
$l61 = (namespace\__loadF64($l14 + 5552));
$l63 = (namespace\__loadF64($l14 + 1744));
$l70 = (namespace\__loadF64($l14 + 1728));
$t323 = namespace\__loadF64($l14 + 5560);
$l88 = ($l24) ? $l67 : $t323;
$t324 = namespace\__loadF64($l14 + 5576);
$l89 = ($l24) ? $l72 : $t324;
$l72 = (namespace\__loadF64($l14 + 1752));
$l67 = (namespace\__loadF64($l14 + 1736));
$l90 = $l88 + ($l89 + ($l72 + $l67));
if (((($l10 & 255) === 1))) { goto B1231; }
namespace\f562(($l14 + 352) & 0xFFFFFFFF, $l31, $l7);
if ((((namespace\__loadI64($l14 + 352)) !== 1))) { goto B1235; }
$t330 = namespace\__loadI328U((($l17 + 3061) & 0xFFFFFFFF));
$t331 = namespace\__loadI64($l14 + 360);
$t332 = F563::run($t330, \unpack('e', \pack('q', $t331))[1], $l67, $l72, $l88, $l89);
$t333 = F564::run($l17, $t332, $l7, $l67, $l72, $l88, $l89);
$l11 = $l90 + $t333;
goto B1231;
B1235:
$l11 = 0.0;
$t334 = namespace\__loadF64($l14 + 5544);
$t335 = namespace\__loadF64($l14 + 5528);
$l71 = ($l7 - (($l28 & 255) ? $t334 : (0.0))) - (($l27 & 255) ? $t335 : (0.0));
if (((((int)(($l71 >= (0.0)))) === 0))) { goto B1231; }
$l11 = $l71;
if ((($l71 != (0.0)))) { goto B1231; }
$l11 = 0.0;
B1231:
$l91 = 0.0;
$l75 = 0;
if (($l21)) { goto B1259; }
$l92 = 0.0;
$l93 = 0.0;
goto B664;
B1259:
namespace\f562(($l14 + 336) & 0xFFFFFFFF, ($l17 + 1520) & 0xFFFFFFFF, $l7);
$l92 = 0.0;
$l93 = 0.0;
if ((((namespace\__loadI64($l14 + 336)) === 1))) { goto B666; }
goto B665;
B688:
namespace\f45(199775997, 613);
namespace\__trap();
B687:
namespace\f48(199775997, 638);
namespace\__trap();
B686:
namespace\f48(199775997, 676);
namespace\__trap();
B685:
namespace\f48(199775997, 695);
namespace\__trap();
B684:
namespace\f48(199775997, 718);
namespace\__trap();
B683:
namespace\f48(199775997, 785);
namespace\__trap();
B682:
namespace\f45(199775997, 799);
namespace\__trap();
B681:
namespace\f48(199775997, 794);
namespace\__trap();
B680:
namespace\f45(199775997, 804);
namespace\__trap();
B679:
namespace\f45(199775997, 831);
namespace\__trap();
B678:
namespace\f45(199775997, 830);
namespace\__trap();
B677:
namespace\f48(199775997, 826);
namespace\__trap();
B676:
namespace\f45(199775997, 843);
namespace\__trap();
B675:
namespace\f48(199775997, 839);
namespace\__trap();
B674:
namespace\f48(199775997, 920);
namespace\__trap();
B673:
namespace\f48(199775997, 944);
namespace\__trap();
B672:
namespace\f48(199775997, 975);
namespace\__trap();
B671:
namespace\f48(199775997, 994);
namespace\__trap();
B670:
namespace\f45(199775997, 1042);
namespace\__trap();
B669:
namespace\f48(199775997, 1037);
namespace\__trap();
B668:
namespace\f48(199775997, 1055);
namespace\__trap();
B667:
namespace\f48(199775997, 1079);
namespace\__trap();
B666:
$l6 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if (((((int)(($l6 === 0))) === 0))) { goto B1340; }
namespace\f45(199775997, 1237);
namespace\__trap();
B1340:
$l93 = 0.0;
$t342 = namespace\__loadI328U((($l17 + 3061) & 0xFFFFFFFF));
$t343 = namespace\__loadI64($l14 + 344);
$l71 = (F563::run($t342, \unpack('e', \pack('q', $t343))[1], $l67, $l72, $l88, $l89)) - ($l22 * (namespace\__u64tof($l6)));
if (((((int)(($l71 >= (0.0)))) === 0))) { goto B665; }
$l93 = $l71;
if ((($l71 != (0.0)))) { goto B665; }
$l93 = 0.0;
B665:
namespace\f562(($l14 + 320) & 0xFFFFFFFF, ($l17 + 1544) & 0xFFFFFFFF, $l7);
if ((((namespace\__loadI64($l14 + 320)) !== 1))) { goto B664; }
$l6 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if ((($l6 === 0))) { goto B663; }
$l92 = 0.0;
$t350 = namespace\__loadI328U((($l17 + 3061) & 0xFFFFFFFF));
$t351 = namespace\__loadI64($l14 + 328);
$l72 = (F563::run($t350, \unpack('e', \pack('q', $t351))[1], $l67, $l72, $l88, $l89)) - ($l22 * (namespace\__u64tof($l6)));
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B1367; }
$l92 = $l72;
if ((($l72 != (0.0)))) { goto B1367; }
$l92 = 0.0;
B1367:
$l75 = 1;
if (((((int)(($l93 > $l92))) === 0))) { goto B1380; }
$l92 = $l93;
goto B664;
B1380:
if ((($l93 != $l92))) { goto B664; }
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l92))[1]) & (\unpack('q', \pack('e', $l93))[1]))))[1];
B664:
$l72 = $l11 - $l90;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B1390; }
$l91 = $l72;
if ((($l72 != (0.0)))) { goto B1390; }
$l91 = 0.0;
B1390:
$l6 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if ((($l6 === 0))) { goto B662; }
$l94 = ($l24) ? $l64 : $l61;
$l64 = $l70 + $l63;
$l67 = 10.0;
$l72 = $l91 - ($l22 * (namespace\__u64tof($l6)));
if ((($l72 < (10.0)))) { goto B1405; }
if ((($l72 != $l72))) { goto B1405; }
$l67 = $l72;
if ((($l72 != (10.0)))) { goto B1405; }
$l67 = 10.0;
B1405:
$l9 = $l57 | $l65;
$l95 = ($l24) ? $l73 : $l62;
$l72 = $l94 + $l64;
if ((($l75 === 0))) { goto B661; }
if ((($l67 < $l92))) { goto B661; }
if ((($l92 != $l92))) { goto B661; }
$l96 = $l92;
if ((($l67 != $l92))) { goto B660; }
$l96 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l92))[1]) | (\unpack('q', \pack('e', $l67))[1]))))[1];
goto B660;
B663:
namespace\f45(199775997, 1263);
namespace\__trap();
B662:
namespace\f45(199775997, 1286);
namespace\__trap();
B661:
$l96 = $l67;
B660:
$l97 = $l24 & $l9;
$l98 = $l95 + $l72;
$l64 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l32 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === $l6))) { goto B1446; }
$t368 = namespace\__loadI32($l9);
F977::run(($l14 + 488) & 0xFFFFFFFF, $l1, $l2, $t368, 0);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l72 = (namespace\__loadF64($l14 + 488));
if ((($l64 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
break;
}
$l64 = (($l64 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l64))[1]))))[1]) : $l72;
continue 1;
B1446:
break;
}
$l72 = 0.0;
$l67 = ($l64 - $l90) - ($l22 * (namespace\__u64tof(((\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1))))));
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B1469; }
$l72 = $l67;
if ((($l67 != (0.0)))) { goto B1469; }
$l72 = 0.0;
B1469:
if ((($l93 > $l72))) { goto B1478; }
if ((($l93 == $l72))) { goto B1481; }
$l93 = $l72;
goto B1478;
B1481:
$l93 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l93))[1]))))[1];
B1478:
$l77 = ((F265::run($l30, 16, 399551995)) & 0xFFFFFFFF);
$l25 = 0;
$l9 = ((($l30 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l5 = (int)(($l9 === 0));
if (($l5)) { goto B1492; }
namespace\__fill($__bloodpdfEngineM, $l77, 0, $l9);
B1492:
namespace\__store24($l14 + 1704, $l30, $l30, $l77);
$l74 = ((F265::run($l30, 16, 399551995)) & 0xFFFFFFFF);
if (($l5)) { goto B1505; }
namespace\__fill($__bloodpdfEngineM, $l74, 0, $l9);
B1505:
$l6 = (namespace\f266($l30, 8, 399551995));
namespace\__storeI64($l14 + 1672, $l30);
namespace\__storeI64($l14 + 1664, $l30);
namespace\__storeI32($l14 + 1660, 0);
$l65 = ($l6 & 0xFFFFFFFF);
namespace\__storeI32($l14 + 1656, $l65);
$l6 = (namespace\f266($l30, 8, 399551995));
namespace\__storeI64($l14 + 1648, $l30);
namespace\__storeI64($l14 + 1640, $l30);
namespace\__storeI32($l14 + 1636, 0);
$l66 = ($l6 & 0xFFFFFFFF);
namespace\__storeI32($l14 + 1632, $l66);
$l99 = (namespace\f266($l30, 8, 399551995));
namespace\__storeI64($l14 + 1624, $l30);
namespace\__storeI64($l14 + 1616, $l30);
namespace\__storeI32($l14 + 1612, 0);
$l17 = ($l99 & 0xFFFFFFFF);
namespace\__storeI32($l14 + 1608, $l17);
$l20 = ((($l37 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l37 : $l30;
$l6 = 0;
$l9 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l6))) { goto B1563; }
$l19 = ($l36 + $l9) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l19 + 16) & 0xFFFFFFFF))) === 2))) { goto B1562; }
goto B1540;
B1563:
namespace\__storeI64($l14 + 1696, $l30);
namespace\__storeI64($l14 + 1688, $l30);
namespace\__storeI32($l14 + 1680, $l74);
namespace\__storeI32($l14 + 1684, 0);
namespace\__storeI64($l14 + 1720, $l30);
namespace\__storeI64($l14 + 1712, $l30);
namespace\__storeI32($l14 + 1704, $l77);
namespace\__storeI32($l14 + 1708, 0);
if ((($l39 === 0))) { goto B1580; }
namespace\f80($l41);
B1580:
if ((($l38 === 0))) { goto B1585; }
namespace\f80($l36);
B1585:
$l100 = (int)(($l55 === 0));
$l101 = (($l59 === 0)) ? 1299584 : $l60;
$t388 = namespace\__loadF64($l14 + 5448);
$t389 = namespace\__loadI328U($l14 + 5460);
$t390 = F976::run($t388, $t389);
$t391 = namespace\__loadF64($l14 + 5432);
$t392 = namespace\__loadI328U($l14 + 5444);
$t393 = F976::run($t391, $t392);
F982::run($l1, $l2, ($l100) ? 1299584 : $l56, $l55, $l101, $l59, $l96, $l22, $l24, $l26, $t390, $t393, ($l14 + 1760) & 0xFFFFFFFF, 0, ($l14 + 1704) & 0xFFFFFFFF, ($l14 + 1680) & 0xFFFFFFFF, ($l14 + 1656) & 0xFFFFFFFF, ($l14 + 1632) & 0xFFFFFFFF, ($l14 + 1608) & 0xFFFFFFFF);
$l66 = (namespace\__loadI32($l14 + 1704));
$l29 = (namespace\__loadI64($l14 + 1712));
if ((($l26 === 0))) { goto B1559; }
$l5 = ($l66 + 4294967280) & 0xFFFFFFFF;
$l72 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B1561; }
if ((($l29 === $l6))) { goto B1558; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9)) !== 1))) { continue 1; }
break;
}
$t401 = namespace\__loadF64($l9 + 8);
$l72 = $l72 + $t401;
continue 1;
}
B1562:
$l72 = (namespace\__loadF64((($l19 + 8) & 0xFFFFFFFF)));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B1540; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1560; }
$l19 = ($l77 + $l25) & 0xFFFFFFFF;
namespace\__storeI64($l19, 1);
namespace\__storeF64((($l19 + 8) & 0xFFFFFFFF), $l72);
goto B1539;
B1561:
if (((((int)(($l72 > (100.0)))) === 0))) { goto B1555; }
$l76 = (namespace\__loadI64($l14 + 1720));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ((($l66 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B1555; }
if ((($l20 === $l6))) { goto B1557; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { continue 1; }
break;
}
$l67 = namespace\__fdiv(((namespace\__loadF64($l5 + 8)) * (100.0)), $l72);
if (((((int)(($l76 === 0))) === 0))) { goto B1667; }
namespace\__store24($l14 + 5672, 0, $l29, $l66);
F983::run(($l14 + 5672) & 0xFFFFFFFF, $l29, $l29, 399551995);
namespace\__storeI32($l14 + 1708, 0);
$l76 = (namespace\__loadI64($l14 + 5688));
namespace\__storeI64($l14 + 1720, $l76);
$l29 = (namespace\__loadI64($l14 + 5680));
namespace\__storeI64($l14 + 1712, $l29);
$l66 = (namespace\__loadI32($l14 + 5672));
namespace\__storeI32($l14 + 1704, $l66);
B1667:
$l9 = ($l66 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 8, $l67);
namespace\__storeI64($l9, 1);
continue 1;
}
B1560:
namespace\f48(199775997, 1377);
namespace\__trap();
B1559:
$l25 = (namespace\__loadI32($l14 + 1708));
$l76 = (namespace\__loadI64($l14 + 1720));
$l6 = 0;
$l72 = 0.0;
goto B1556;
B1558:
namespace\f48(199775997, 1481);
namespace\__trap();
B1557:
namespace\f48(199775997, 1499);
namespace\__trap();
B1556:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l66 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B1715; }
if ((($l20 === $l6))) { goto B1554; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9)) !== 1))) { continue 1; }
break;
}
$l67 = (100.0) - $l72;
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B1731; }
if ((($l67 != (0.0)))) { goto B1730; }
B1731:
$l67 = 0.0;
B1730:
$l67 = (namespace\f290((namespace\__loadF64($l9 + 8)), 0.0, $l67));
if (((((int)(($l76 === 0))) === 0))) { goto B1743; }
namespace\__storeI64($l14 + 5688, 0);
namespace\__storeI64($l14 + 5680, $l29);
$l25 = 0;
namespace\__storeI32($l14 + 5676, 0);
namespace\__storeI32($l14 + 5672, $l66);
F983::run(($l14 + 5672) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l76 = (namespace\__loadI64($l14 + 5688));
$l29 = (namespace\__loadI64($l14 + 5680));
$l66 = (namespace\__loadI32($l14 + 5672));
B1743:
$l9 = ($l66 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 8, $l67);
namespace\__storeI64($l9, 1);
$l72 = $l72 + $l67;
continue 1;
B1715:
break;
}
namespace\__storeI64($l14 + 1720, $l76);
namespace\__storeI32($l14 + 1704, $l66);
namespace\__storeI64($l14 + 1712, $l29);
namespace\__storeI32($l14 + 1708, $l25);
B1555:
$l102 = (namespace\f266($l30, 8, 399551995));
$l36 = ($l102 & 0xFFFFFFFF);
if ((($l26 === 0))) { goto B1775; }
$l76 = 0;
if ((((namespace\__loadI64($l14 + 1648)) === 0))) { goto B1543; }
namespace\f80((namespace\__loadI6432U($l14 + 1632)));
goto B1543;
B1775:
if ((($l21 === 0))) { goto B1787; }
$l86 = 0;
$l74 = (namespace\__loadI32($l14 + 1680));
$l76 = (namespace\__loadI64($l14 + 1688));
$l65 = (namespace\__loadI32($l14 + 1632));
$l33 = (namespace\__loadI64($l14 + 1640));
$l25 = (namespace\__loadI32($l14 + 1656));
$l20 = (namespace\__loadI64($l14 + 1664));
$l70 = 0.0;
$l63 = 0.0;
$l61 = 0.0;
$l73 = 0.0;
$l11 = 0.0;
goto B1786;
B1787:
namespace\f80($l99 & 4294967295);
$l74 = (namespace\__loadI32($l14 + 1680));
$l76 = (namespace\__loadI64($l14 + 1688));
$l65 = (namespace\__loadI32($l14 + 1632));
$l33 = (namespace\__loadI64($l14 + 1640));
$l25 = (namespace\__loadI32($l14 + 1656));
$l20 = (namespace\__loadI64($l14 + 1664));
$l69 = $l96;
goto B1544;
B1786:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l83 = ((($l29 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN))) ? $l86 : $l29;
$l84 = ((($l33 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN))) ? $l86 : $l33;
$l82 = ((($l20 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN))) ? $l86 : $l20;
$l19 = ($l86 & 0xFFFFFFFF);
$l9 = ($l19 << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l19 << (4 & 31)) & 0xFFFFFFFF;
$l6 = $l86;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B1835; }
if ((($l82 === $l6))) { goto B1553; }
if ((($l84 === $l6))) { goto B1552; }
$l67 = (namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF)));
$l72 = $l67;
$l77 = ($l65 + $l9) & 0xFFFFFFFF;
$l62 = (namespace\__loadF64($l77));
if ((($l67 > $l62))) { goto B1847; }
$l72 = $l67;
if ((($l62 != $l62))) { goto B1847; }
if ((($l67 == $l62))) { goto B1856; }
$l72 = $l62;
goto B1847;
B1856:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B1847:
namespace\__storeF64($l77, $l72);
if ((($l83 === $l6))) { goto B1551; }
$l77 = ($l66 + $l5) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l77)))) { goto B1870; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B1550; }
$l77 = ($l74 + $l5) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l77)) !== 1))) { goto B1868; }
$l72 = $l67;
$l62 = (namespace\__loadF64((($l77 + 8) & 0xFFFFFFFF)));
if ((($l67 > $l62))) { goto B1868; }
$l72 = $l67;
if ((($l62 != $l62))) { goto B1868; }
if ((($l67 == $l62))) { goto B1869; }
$l72 = $l62;
goto B1868;
B1870:
$l86 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l73 = $l73 + $l72;
$l11 = $l11 + $l67;
$l67 = (namespace\__loadF64((($l77 + 8) & 0xFFFFFFFF)));
$l63 = $l63 + $l67;
if (((((int)(($l72 > (0.0)))) === 0))) { continue 2; }
if ((($l67 > (0.001)))) { goto B1867; }
continue 2;
B1869:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B1868:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l61 = $l61 + $l72;
$l73 = $l73 + $l72;
$l11 = $l11 + $l67;
continue 1;
B1867:
break;
}
if ((!(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1549; }
$t470 = namespace\__loadF64((($l17 + (($l19 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 - $t470;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B1922; }
if ((($l72 != (0.0)))) { goto B1921; }
B1922:
$l72 = 0.0;
B1921:
$l72 = (namespace\__fdiv((100.0), $l67)) * $l72;
if ((($l70 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l70 = (($l70 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1]) : $l72;
continue 1;
B1835:
break;
}
namespace\f80($l99 & 4294967295);
if (((((int)(($l63 > (0.001)))) === 0))) { goto B1545; }
if ((($l63 < (100.0)))) { goto B1947; }
if ((($l63 != (100.0)))) { goto B1946; }
if (((((int)(($l61 > (0.001)))) === 0))) { goto B1548; }
goto B1547;
B1947:
if ((($l61 > (0.001)))) { goto B1945; }
goto B1548;
B1946:
if ((($l61 > (0.001)))) { goto B1547; }
goto B1548;
B1945:
$l72 = $l96;
if ((($l63 >= (99.999)))) { goto B1546; }
$l72 = $l61 * (namespace\__fdiv((100.0), ((100.0) - $l63)));
goto B1546;
B1554:
namespace\f48(199775997, 1521);
namespace\__trap();
B1553:
namespace\f48(199775997, 1816);
namespace\__trap();
B1552:
namespace\f48(199775997, 1822);
namespace\__trap();
B1551:
namespace\f48(199775997, 1833);
namespace\__trap();
B1550:
namespace\f48(199775997, 1839);
namespace\__trap();
B1549:
namespace\f48(199775997, 1886);
namespace\__trap();
B1548:
$l72 = 0.0;
goto B1546;
B1547:
$l72 = $l96;
B1546:
if ((($l72 > $l70))) { goto B1993; }
if ((($l70 != $l70))) { goto B1993; }
if ((($l72 == $l70))) { goto B1998; }
$l72 = $l70;
goto B1993;
B1998:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B1993:
if ((($l73 > $l72))) { goto B1545; }
if ((($l72 != $l72))) { goto B1545; }
if ((($l73 == $l72))) { goto B2010; }
$l73 = $l72;
goto B1545;
B2010:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B1545:
$l72 = $l11;
if ((($l11 > $l73))) { goto B2019; }
$l72 = $l11;
if ((($l73 != $l73))) { goto B2019; }
if ((($l11 == $l73))) { goto B2025; }
$l72 = $l73;
goto B2019;
B2025:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
B2019:
$l69 = (namespace\f290($l96, $l11, $l72));
if ((($l93 > $l69))) { goto B2033; }
if ((($l69 != $l69))) { goto B2033; }
if ((($l93 != $l69))) { goto B1544; }
$l69 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l69))[1]) & (\unpack('q', \pack('e', $l93))[1]))))[1];
goto B1544;
B2033:
$l69 = $l93;
B1544:
$l86 = (namespace\f266($l30, 8, 399551995));
$l17 = ($l86 & 0xFFFFFFFF);
$l40 = (namespace\f266($l30, 8, 399551995));
$l31 = ($l40 & 0xFFFFFFFF);
$l68 = 0.0;
$l83 = 0;
$l9 = 0;
$l5 = $l66;
$l19 = $l74;
$l6 = 0;
$l84 = 0;
$l82 = 0;
$l103 = 0.0;
$l104 = 0.0;
$l105 = 0.0;
$l106 = 0.0;
$l71 = 0.0;
$l11 = 0.0;
$l63 = 0.0;
$l61 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B2079; }
if ((($l20 === $l6))) { goto B2076; }
if ((($l33 === $l6))) { goto B2077; }
$l67 = (namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF)));
$l72 = $l67;
$l77 = ($l65 + $l9) & 0xFFFFFFFF;
$l62 = (namespace\__loadF64($l77));
if ((($l67 > $l62))) { goto B2089; }
$l72 = $l67;
if ((($l62 != $l62))) { goto B2089; }
if ((($l67 == $l62))) { goto B2098; }
$l72 = $l62;
goto B2089;
B2098:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B2089:
namespace\__storeF64($l77, $l72);
if ((($l29 === $l6))) { goto B2078; }
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B2109; }
$l72 = $l67;
$t508 = namespace\__loadF64((($l5 + 8) & 0xFFFFFFFF));
$l62 = $l69 * (namespace\__fdiv($t508, (100.0)));
if ((($l67 > $l62))) { goto B2114; }
$l72 = $l67;
if ((($l62 != $l62))) { goto B2114; }
if ((($l67 == $l62))) { goto B2122; }
$l72 = $l62;
goto B2114;
B2122:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B2114:
namespace\__storeF64((($l17 + $l9) & 0xFFFFFFFF), $l72);
$l68 = $l68 + $l72;
$l82 = (\is_int($v64 = $l82 + 1) ? $v64 : namespace\__add64($l82, 1));
$l71 = $l71 + ($l72 - $l67);
$l62 = $l72;
$l70 = $l72;
goto B2072;
B2109:
if (((($l6 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B2138; }
namespace\f48(199775997, 2060);
namespace\__trap();
B2138:
if ((((namespace\__loadI328U($l19)) === 1))) { goto B2074; }
$l104 = $l104 + $l72;
$l83 = (\is_int($v64 = $l83 + 1) ? $v64 : namespace\__add64($l83, 1));
$l105 = $l105 + ($l72 - $l67);
$l62 = $l67;
goto B2073;
B2079:
if (($l21)) { goto B2154; }
$l72 = $l73;
if ((($l73 > $l93))) { goto B2158; }
$l72 = $l73;
if ((($l93 != $l93))) { goto B2158; }
if ((($l73 == $l93))) { goto B2164; }
$l72 = $l93;
goto B2158;
B2164:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l93))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2158:
if ((($l96 > $l72))) { goto B2153; }
if ((($l72 != $l72))) { goto B2153; }
if ((($l96 == $l72))) { goto B2176; }
$l96 = $l72;
goto B2153;
B2176:
$l96 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l96))[1]))))[1];
goto B2153;
B2154:
$l72 = $l73;
if ((($l73 > $l11))) { goto B2186; }
$l72 = $l73;
if ((($l11 != $l11))) { goto B2186; }
$l72 = $l11;
if ((($l73 != $l11))) { goto B2186; }
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2186:
$l72 = (namespace\f290($l69, $l73, $l72));
if ((($l75 === 0))) { goto B2199; }
$l67 = $l73;
if ((($l73 > $l92))) { goto B2203; }
$l67 = $l73;
if ((($l92 != $l92))) { goto B2203; }
if ((($l73 == $l92))) { goto B2209; }
$l67 = $l92;
goto B2203;
B2209:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l92))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2203:
if ((($l72 < $l67))) { goto B2199; }
if ((($l67 != $l67))) { goto B2199; }
if ((($l72 == $l67))) { goto B2221; }
$l72 = $l67;
goto B2199;
B2221:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) | (\unpack('q', \pack('e', $l72))[1]))))[1];
B2199:
$l96 = $l73;
if ((($l73 > $l93))) { goto B2230; }
$l96 = $l73;
if ((($l93 != $l93))) { goto B2230; }
if ((($l73 == $l93))) { goto B2236; }
$l96 = $l93;
goto B2230;
B2236:
$l96 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l93))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2230:
if ((($l96 > $l72))) { goto B2153; }
if ((($l72 != $l72))) { goto B2153; }
if ((($l96 == $l72))) { goto B2248; }
$l96 = $l72;
goto B2153;
B2248:
$l96 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l96))[1]))))[1];
B2153:
if (((((int)(($l96 <= ($l73 + (0.001))))) === 0))) { goto B2256; }
namespace\f80($l40 & 4294967295);
namespace\f80($l86 & 4294967295);
if ((((namespace\__loadI64($l14 + 1648)) === 0))) { goto B2261; }
namespace\f80($l65);
B2261:
if ((((namespace\__loadI64($l14 + 1696)) === 0))) { goto B2267; }
namespace\f80($l74);
B2267:
if ((((namespace\__loadI64($l14 + 1720)) === 0))) { goto B2075; }
namespace\f80($l66);
goto B2075;
B2256:
$l9 = 0;
$l41 = (int)(($l96 <= ($l61 + (0.001))));
if ((($l41 === 0))) { goto B2281; }
$l87 = 1;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l5 = 0;
goto B2280;
B2281:
if (((((int)(($l96 <= ($l63 + (0.001))))) === 0))) { goto B2293; }
$l108 = 1;
$l107 = 0;
$l71 = $l106;
$l109 = 0;
$l110 = 0;
$l87 = 1;
$l5 = 1;
$l73 = $l61;
$l82 = $l84;
goto B2280;
B2293:
$l110 = 1;
if (((((int)(($l96 <= ($l11 + (0.001))))) === 0))) { goto B2308; }
$l5 = 2;
$l107 = 0;
$l71 = $l105;
$l108 = 0;
$l109 = 0;
$l87 = 1;
$l73 = $l63;
$l82 = $l83;
goto B2280;
B2308:
$l108 = 0;
if ((($l83 === 0))) { goto B2322; }
$l5 = 3;
$l107 = 0;
$l71 = $l104;
$l109 = 0;
$l87 = 0;
$l73 = $l11;
$l82 = $l83;
goto B2280;
B2322:
if ((($l84 === 0))) { goto B2334; }
$l5 = 4;
$l109 = 1;
$l107 = 0;
$l71 = $l103;
$l110 = 1;
$l87 = 0;
$l73 = $l11;
$l82 = $l84;
goto B2280;
B2334:
$l5 = 5;
$l107 = 1;
$l71 = $l68;
$l109 = 0;
$l110 = 1;
$l87 = 0;
$l73 = $l11;
B2280:
$l11 = $l96 - $l73;
$l73 = (($l82 === 0)) ? (0.0) : (namespace\__fdiv($l11, (namespace\__u64tof($l82))));
$l6 = 0;
$l111 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l112 = (int)((($l5 & 6) !== 2));
$l5 = $l66;
$l19 = $l74;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B2366; }
if ((($l29 !== $l6))) { goto B2365; }
namespace\f48(199775997, 2305);
namespace\__trap();
B2366:
namespace\f80($l40 & 4294967295);
namespace\f80($l86 & 4294967295);
if ((((namespace\__loadI64($l14 + 1648)) === 0))) { goto B2376; }
namespace\f80((namespace\__loadI6432U($l14 + 1632)));
B2376:
if ((((namespace\__loadI64($l14 + 1696)) === 0))) { goto B2383; }
namespace\f80($l74);
B2383:
if ((((namespace\__loadI64($l14 + 1720)) === 0))) { goto B1541; }
goto B1542;
B2365:
$l77 = (namespace\__loadI328U($l5));
if (($l77)) { goto B2412; }
if (((($l6 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B2411; }
namespace\f48(199775997, 2313);
namespace\__trap();
B2412:
if (($l41)) { goto B2409; }
$l79 = 0;
$l75 = 1;
goto B2410;
B2411:
$l75 = (namespace\__loadI328U($l19));
if (($l108 & $l75)) { goto B2402; }
if ((($l112 === 0))) { goto B2432; }
$l79 = $l75;
goto B2410;
B2432:
$l79 = $l75;
if ((($l75 === 0))) { goto B2408; }
B2410:
if (($l107 & $l77)) { goto B2407; }
if (($l109 & $l79)) { goto B2407; }
if (($l41)) { goto B2446; }
if (($l77)) { goto B2405; }
B2446:
if (((($l110 & $l79) === 0))) { goto B2404; }
$l72 = (namespace\__loadF64((($l31 + $l9) & 0xFFFFFFFF)));
goto B2395;
B2409:
if (($l87)) { goto B2402; }
$l67 = (namespace\__loadF64((($l17 + $l9) & 0xFFFFFFFF)));
goto B2399;
B2408:
if ((($l87 === 0))) { goto B2406; }
goto B2402;
B2407:
if (($l87)) { goto B2402; }
if ((($l75 === 0))) { goto B2406; }
$l77 = ($l77) ? $l17 : $l31;
goto B2400;
B2406:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2403; }
$l77 = ($l14 + 1632) & 0xFFFFFFFF;
goto B2401;
B2405:
$l72 = (namespace\__loadF64((($l17 + $l9) & 0xFFFFFFFF)));
goto B2395;
B2404:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2484; }
$l72 = (namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF)));
goto B2395;
B2484:
namespace\f48(199775997, 2471);
namespace\__trap();
B2403:
namespace\f48(199775997, 2377);
namespace\__trap();
B2402:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2497; }
$l77 = ($l14 + 1656) & 0xFFFFFFFF;
goto B2401;
B2497:
namespace\f48(199775997, 2364);
namespace\__trap();
B2401:
$l77 = (namespace\__loadI32($l77));
B2400:
$l67 = (namespace\__loadF64((($l77 + $l9) & 0xFFFFFFFF)));
if ((($l41 === 0))) { goto B2398; }
B2399:
$l77 = $l17;
if (((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2397; }
namespace\f48(199775997, 2389);
namespace\__trap();
B2398:
$l62 = $l67;
$t588 = $l111;
if ($t588 === 0) { goto B2522; } elseif ($t588 === 1) { goto B2521; } else { goto B2396; }
B2522:
$l77 = $l31;
if (((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2397; }
namespace\f48(199775997, 2400);
namespace\__trap();
B2521:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2394; }
$l77 = $l65;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2362; }
B2397:
$t592 = namespace\__loadF64((($l77 + $l9) & 0xFFFFFFFF));
$t593 = namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF));
$l62 = $t592 - $t593;
B2396:
$l72 = $l73;
if (((((int)(($l71 > (0.001)))) === 0))) { goto B2543; }
$l72 = $l11 * (namespace\__fdiv($l62, $l71));
B2543:
$l72 = $l67 + $l72;
B2395:
namespace\__storeF64((($l36 + $l9) & 0xFFFFFFFF), $l72);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
B2394:
break;
}
namespace\f48(199775997, 2408);
namespace\__trap();
B2362:
namespace\f48(199775997, 2411);
namespace\__trap();
B2078:
namespace\f48(199775997, 2004);
namespace\__trap();
B2077:
namespace\f48(199775997, 1993);
namespace\__trap();
B2076:
namespace\f48(199775997, 1987);
namespace\__trap();
B2075:
$l9 = 0;
$l6 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B1541; }
if ((($l20 === 0))) { goto B2580; }
$t597 = namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF));
namespace\__storeF64((($l36 + $l9) & 0xFFFFFFFF), $t597);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
B2580:
break;
}
namespace\f48(199775997, 2193);
namespace\__trap();
B2074:
$l72 = $l67;
$l62 = (namespace\__loadF64((($l19 + 8) & 0xFFFFFFFF)));
if ((($l67 > $l62))) { goto B2596; }
$l72 = $l67;
if ((($l62 != $l62))) { goto B2596; }
if ((($l67 == $l62))) { goto B2604; }
$l72 = $l62;
goto B2596;
B2604:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B2596:
namespace\__storeF64((($l31 + $l9) & 0xFFFFFFFF), $l72);
$l103 = $l103 + $l72;
$l84 = (\is_int($v64 = $l84 + 1) ? $v64 : namespace\__add64($l84, 1));
$l106 = $l106 + ($l72 - $l67);
$l62 = $l72;
B2073:
$l70 = $l67;
B2072:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = $l11 + $l72;
$l63 = $l63 + $l62;
$l61 = $l61 + $l70;
$l73 = $l73 + $l67;
continue 1;
}
B1543:
$l39 = (\is_int($v64 = 0 - $l30) ? $v64 : namespace\__sub64(0, $l30));
$l72 = 0.0;
$l19 = (namespace\__loadI32($l14 + 1680));
$l33 = (namespace\__loadI64($l14 + 1688));
$l37 = 0;
$l38 = 0;
$l82 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = 0;
$l20 = (\is_int($v64 = $l29 - $l76) ? $v64 : namespace\__sub64($l29, $l76));
$l84 = ((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l33 - $l76) ? $v64 : namespace\__sub64($l33, $l76));
$l83 = ((($l33 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l39 + $l76) ? $v64 : namespace\__add64($l39, $l76));
$l9 = ((($l76 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l5 = ($l66 + $l9) & 0xFFFFFFFF;
$l9 = ($l19 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l20 + $l6) ? $v64 : namespace\__add64($l20, $l6))) === 0))) { goto B2655; }
if ((($l84 === $l6))) { goto B2641; }
$l86 = (\is_int($v64 = $l82 + $l6) ? $v64 : namespace\__add64($l82, $l6));
$l40 = namespace\__add64(((\is_int($v64 = $l76 + $l6) ? $v64 : namespace\__add64($l76, $l6))), 1);
if ((((namespace\__loadI328U($l5)) === 0))) { goto B2665; }
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
goto B2656;
B2665:
if ((($l83 === $l6))) { goto B2643; }
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B2674; }
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t611 = namespace\__loadF64((($l9 + 8) & 0xFFFFFFFF));
$l72 = $l72 + $t611;
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
B2674:
break;
}
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
B2656:
$l76 = $l40;
$l82 = $l86;
continue 1;
B2655:
break;
}
$l67 = $l72;
if ((($l72 > $l93))) { goto B2696; }
$l67 = $l72;
if ((($l93 != $l93))) { goto B2696; }
if ((($l72 == $l93))) { goto B2702; }
$l67 = $l93;
goto B2696;
B2702:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l93))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B2696:
if ((($l96 > $l67))) { goto B2710; }
if ((($l67 != $l67))) { goto B2710; }
if ((($l96 == $l67))) { goto B2715; }
$l96 = $l67;
goto B2710;
B2715:
$l96 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l96))[1]))))[1];
B2710:
$l83 = (\is_int($v64 = $l30 + $l82) ? $v64 : namespace\__add64($l30, $l82));
$l6 = 0;
$l82 = (\is_int($v64 = 0 - $l30) ? $v64 : namespace\__sub64(0, $l30));
$l84 = (\is_int($v64 = 0 - $l29) ? $v64 : namespace\__sub64(0, $l29));
$l25 = ($l66 + 4294967280) & 0xFFFFFFFF;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l25 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l20;
if (((((\is_int($v64 = $l82 + $l6) ? $v64 : namespace\__add64($l82, $l6))) === -1))) { goto B2736; }
if (((((\is_int($v64 = $l84 + $l6) ? $v64 : namespace\__add64($l84, $l6))) === -1))) { goto B2642; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { continue 1; }
break;
}
if (((($l20 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2735; }
namespace\f48(199775997, 1623);
namespace\__trap();
B2736:
$l67 = 0.0;
if ((($l83 === $l76))) { goto B2760; }
$l67 = 0.0;
$l62 = $l96 - $l73;
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B2764; }
$l67 = $l62;
if ((($l62 != (0.0)))) { goto B2764; }
$l67 = 0.0;
B2764:
if ((($l72 > $l96))) { goto B2774; }
$l62 = 1.0;
if ((((((int)(($l72 < $l67))) & ((int)(($l37 === 0)))) === 0))) { goto B2773; }
B2774:
$l62 = (($l72 > (0.001))) ? (namespace\__fdiv($l67, $l72)) : (1.0);
B2773:
$l67 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l76 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l25 = ($l6 & 0xFFFFFFFF);
$l5 = ($l25 << (4 & 31)) & 0xFFFFFFFF;
$l9 = ($l66 + $l5) & 0xFFFFFFFF;
$l5 = ($l19 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B2760; }
if ((($l76 === $l6))) { goto B2758; }
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (((namespace\__loadI328U($l9)))) { goto B2800; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2759; }
if ((((namespace\__loadI328U($l5)) === 1))) { goto B2799; }
B2800:
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l6 = $l20;
continue 1;
B2799:
break;
}
$t635 = namespace\__loadF64($l5 + 8);
$l72 = $l62 * $t635;
namespace\__storeF64((($l36 + (($l25 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l72);
$l67 = $l67 + $l72;
$l6 = $l20;
continue 1;
}
B2760:
if ((($l38 === 0))) { goto B2640; }
if (((((int)(($l67 < $l96))) === 0))) { goto B2640; }
$l72 = 0.0;
$l62 = $l96 - $l67;
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B2831; }
$l72 = $l62;
if ((($l62 != (0.0)))) { goto B2831; }
$l72 = 0.0;
B2831:
if ((($l73 > $l72))) { goto B2841; }
$l62 = 1.0;
if ((((((int)(($l73 < $l72))) & ((int)(($l37 === 0)))) === 0))) { goto B2840; }
B2841:
$l62 = (($l73 > (0.001))) ? (namespace\__fdiv($l72, $l73)) : (1.0);
B2840:
$l25 = ($l66 + 4294967280) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l76 = ((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l29;
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l25 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l20;
if ((($l30 === $l6))) { goto B2640; }
if ((($l76 === $l6))) { goto B2859; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { continue 1; }
break;
}
if (((($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2858; }
namespace\f48(199775997, 1745);
namespace\__trap();
B2859:
namespace\f48(199775997, 1734);
namespace\__trap();
B2858:
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t647 = namespace\__loadF64($l5 + 8);
$t648 = namespace\__loadF64((($l17 + $l9) & 0xFFFFFFFF));
$l72 = $l62 * (($l96 * (namespace\__fdiv($t647, (100.0)))) + $t648);
namespace\__storeF64((($l36 + $l9) & 0xFFFFFFFF), $l72);
$l67 = $l67 + $l72;
continue 1;
}
B2759:
namespace\f48(199775997, 1672);
namespace\__trap();
B2758:
namespace\f48(199775997, 1666);
namespace\__trap();
B2735:
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
$t649 = namespace\__loadF64((($l17 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t650 = namespace\__loadF64($l5 + 8);
$l73 = $t649 + ($l73 + ($l96 * (namespace\__fdiv($t650, (100.0)))));
continue 1;
}
B2643:
namespace\f48(199775997, 1577);
namespace\__trap();
B2642:
namespace\f48(199775997, 1610);
namespace\__trap();
B2641:
namespace\f48(199775997, 1566);
namespace\__trap();
B2640:
namespace\f80($l99 & 4294967295);
if ((($l37 === 0))) { goto B2915; }
$l72 = 0.0;
$l67 = namespace\__fdiv(($l96 - $l67), (namespace\__u64tof($l37)));
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B2919; }
$l72 = $l67;
if ((($l67 != (0.0)))) { goto B2919; }
$l72 = 0.0;
B2919:
$l6 = 0;
$l9 = $l66;
$l5 = $l19;
$l25 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B2935; }
if ((($l29 !== $l6))) { goto B2934; }
namespace\f48(199775997, 1780);
namespace\__trap();
B2935:
if ((((namespace\__loadI64($l14 + 1696)) === 0))) { goto B2943; }
namespace\f80($l19);
B2943:
if ((((namespace\__loadI64($l14 + 1720)) === 0))) { goto B1541; }
goto B1542;
B2934:
if (((namespace\__loadI328U($l9)))) { goto B2955; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2954; }
if (((namespace\__loadI328U($l5)))) { goto B2955; }
namespace\__storeF64($l25, $l72);
B2955:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l25 = ($l25 + 8) & 0xFFFFFFFF;
continue 1;
B2954:
break;
}
namespace\f48(199775997, 1784);
namespace\__trap();
B2915:
if ((((namespace\__loadI64($l14 + 1696)) === 0))) { goto B2977; }
namespace\f80($l19);
B2977:
if ((((namespace\__loadI64($l14 + 1720)) === 0))) { goto B1541; }
B1542:
namespace\f80($l66);
B1541:
$l25 = 0;
namespace\f73(($l14 + 264) & 0xFFFFFFFF, 0, 0, 0, 8, $l30, 0, 399551995);
namespace\__storeI64($l14 + 1592, 0);
namespace\__storeI32($l14 + 1588, 0);
namespace\__storeI64($l14 + 1600, (namespace\__loadI64($l14 + 280)));
namespace\__storeI6432($l14 + 1584, (namespace\__loadI64($l14 + 264)));
$l6 = 0;
$l29 = 0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l42 + $l9) & 0xFFFFFFFF;
$l9 = ($l36 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B3007; }
$t672 = namespace\__loadF64($l9);
F984::run(($l14 + 1584) & 0xFFFFFFFF, $t672);
if ((($l20 === $l6))) { goto B3006; }
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B3006; }
namespace\__storeI64($l9, 0);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l25 = 1;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B3007:
if (((($l29 ^ \PHP_INT_MIN) < (65 ^ \PHP_INT_MIN)))) { goto B3035; }
$l5 = ($l36 + 4294967288) & 0xFFFFFFFF;
$l6 = 0;
$l67 = 0.0;
$l62 = 0.0;
goto B3034;
B3035:
$l6 = 0;
namespace\f73(($l14 + 240) & 0xFFFFFFFF, 0, 0, 0, 8, $l30, 0, 399551995);
namespace\__storeI64($l14 + 1568, 0);
namespace\__storeI32($l14 + 1564, 0);
namespace\__storeI64($l14 + 1576, (namespace\__loadI64($l14 + 256)));
namespace\__storeI6432($l14 + 1560, (namespace\__loadI64($l14 + 240)));
$l5 = ($l36 + 4294967288) & 0xFFFFFFFF;
$l29 = $l30;
$l67 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l6;
if ((($l30 === $l20))) { goto B3059; }
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t680 = namespace\__loadF64($l9);
F984::run(($l14 + 1560) & 0xFFFFFFFF, $t680);
$l6 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l72 = (namespace\__loadF64($l9));
if (((((int)(($l72 > (0.0)))) === 0))) { continue 1; }
break;
}
$l62 = (\floor((($l72 * (85.33333333333333)) + (1.0E-6)))) * (0.01171875);
namespace\__storeF64($l9, $l62);
$l73 = $l73 + $l72;
$l67 = $l67 + $l62;
$l29 = $l20;
continue 1;
B3059:
break;
}
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B3087; }
if (((((int)(($l73 > ($l67 + (1.0E-6))))) === 0))) { goto B3086; }
$l11 = \floor(((($l73 - $l67) * (85.33333333333333)) + (0.5)));
if ((($l26 === 0))) { goto B3085; }
if ((($l11 > (0.0)))) { goto B3084; }
if ((((namespace\__loadI64($l14 + 1576)) === 0))) { goto B3029; }
goto B3031;
B3087:
if ((((namespace\__loadI64($l14 + 1576)) === 0))) { goto B3027; }
namespace\f80((namespace\__loadI6432U($l14 + 1560)));
goto B3027;
B3086:
if ((((namespace\__loadI64($l14 + 1576)) === 0))) { goto B3027; }
namespace\f80((namespace\__loadI6432U($l14 + 1560)));
goto B3027;
B3085:
if (((((int)(((namespace\__loadI64($l14 + 1576)) === 0))) === 0))) { goto B3031; }
goto B3029;
B3084:
if (((((int)(($l73 > (0.001)))) === 0))) { goto B3032; }
$l20 = 0;
$l19 = (namespace\__loadI32($l14 + 1560));
$l76 = (namespace\__loadI64($l14 + 1568));
$l72 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l19 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l82 = \unpack('q', \pack('e', $l72))[1];
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l20;
if ((($l30 === $l6))) { goto B3134; }
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l29 === $l6))) { goto B3142; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B3033; }
$l67 = (namespace\__loadF64($l9));
if (((((int)(($l67 > (0.0)))) === 0))) { goto B3142; }
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3142; }
$l62 = \floor((($l11 * (namespace\__fdiv($l67, $l73))) + (1.0E-9)));
if (((((int)(($l62 < $l72))) === 0))) { goto B3154; }
$l67 = $l62;
goto B3153;
B3154:
$l67 = $l72;
if ((($l62 != $l72))) { goto B3153; }
$l67 = \unpack('e', \pack('q', ($l82 | (\unpack('q', \pack('e', $l62))[1]))))[1];
B3153:
if ((($l67 > (0.0)))) { goto B3141; }
B3142:
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
B3141:
break;
}
$l9 = ($l36 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t709 = namespace\__loadF64($l9);
namespace\__storeF64($l9, ($l67 * (0.01171875)) + $t709);
$l72 = $l72 - $l67;
continue 1;
B3134:
break;
}
if ((((namespace\__loadI64($l14 + 1576)) === 0))) { goto B3028; }
goto B3030;
B3034:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B3027; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l72 = (namespace\__loadF64($l9));
if (((((int)(($l72 > (0.0)))) === 0))) { continue 1; }
break;
}
$l62 = $l62 + $l72;
$l72 = ((\floor((($l62 * (85.33333333333333)) + (0.5)))) * (0.01171875)) - $l67;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B3204; }
if ((($l72 != (0.0)))) { goto B3203; }
B3204:
$l72 = 0.0;
B3203:
namespace\__storeF64($l9, $l72);
$l67 = $l67 + $l72;
continue 1;
}
B3033:
namespace\f48(199775997, 2640);
namespace\__trap();
B3032:
if ((((namespace\__loadI64($l14 + 1576)) === 0))) { goto B3029; }
B3031:
$l19 = (namespace\__loadI32($l14 + 1560));
$l72 = $l11;
B3030:
namespace\f80($l19);
goto B3028;
B3029:
$l72 = $l11;
B3028:
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3027; }
$l9 = ($l36 + (((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t721 = namespace\__loadF64($l9);
namespace\__storeF64($l9, ($l72 * (0.01171875)) + $t721);
B3027:
$l6 = $l30;
$l9 = $l36;
$l19 = (int)(($l33 === 0));
$l63 = ($l19) ? (0.0) : ($l22 * (namespace\__u64tof(((\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1))))));
$l72 = $l63;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B3246; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$t723 = namespace\__loadF64($l9);
$l72 = $l72 + $t723;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B3246:
if ((($l21 | $l25) & 1)) { goto B3258; }
if ((($l91 > $l72))) { goto B3261; }
if ((($l72 != $l72))) { goto B3261; }
if ((($l91 != $l72))) { goto B3258; }
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
goto B3258;
B3261:
$l72 = $l91;
B3258:
$l67 = $l90 + $l72;
$l73 = $l67;
if ((($l67 > $l64))) { goto B3275; }
$l73 = $l67;
if ((($l64 != $l64))) { goto B3275; }
if ((($l67 == $l64))) { goto B3281; }
$l73 = $l64;
goto B3275;
B3281:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l64))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B3275:
$l9 = (int)(($l73 > $l67));
$l67 = $l73 - $l90;
if (($l10 & 255)) { goto B3291; }
F565::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l73, ($l14 + 5520) & 0xFFFFFFFF);
B3291:
$l11 = ($l9) ? $l67 : $l72;
$l6 = 0;
namespace\f73(($l14 + 216) & 0xFFFFFFFF, 0, 0, 0, 8, $l30, 0, 399551995);
namespace\__storeI64($l14 + 1544, 0);
namespace\__storeI32($l14 + 1540, 0);
namespace\__storeI64($l14 + 1552, (namespace\__loadI64($l14 + 232)));
namespace\__storeI6432($l14 + 1536, (namespace\__loadI64($l14 + 216)));
$t734 = namespace\__loadF64($l14 + 1752);
$l72 = $l89 + $t734;
if (($l85 & 255)) { goto B3308; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l72 = $l22 + $l72;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l9 = ($l6 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B3307; }
if ((($l20 === $l6))) { goto B3318; }
$l5 = (namespace\__loadI328U((($l42 + $l9) & 0xFFFFFFFF)));
F984::run(($l14 + 1536) & 0xFFFFFFFF, $l72);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (($l5)) { continue 1; }
break;
}
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
goto B3317;
B3318:
F984::run(($l14 + 1536) & 0xFFFFFFFF, $l72);
$l9 = ($l20 & 0xFFFFFFFF);
$l6 = $l29;
B3317:
$t740 = namespace\__loadF64((($l36 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 + $t740;
continue 1;
}
B3308:
$l72 = $l11 + $l72;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l72 = $l72 - $l22;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l6 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B3307; }
if ((($l20 !== $l6))) { goto B3360; }
$l6 = $l29;
$l9 = $l5;
goto B3355;
B3360:
if ((((namespace\__loadI328U((($l42 + $l9) & 0xFFFFFFFF))) !== 1))) { goto B3367; }
F984::run(($l14 + 1536) & 0xFFFFFFFF, $l72);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
B3367:
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
B3355:
$t745 = namespace\__loadF64((($l36 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 - $t745;
F984::run(($l14 + 1536) & 0xFFFFFFFF, $l72);
continue 1;
}
B3307:
if ((($l19 === 0))) { goto B3387; }
$l61 = 0.0;
goto B3386;
B3387:
$l62 = 1.0E+18;
$l64 = -1.0E+18;
$l6 = 0;
$l25 = (namespace\__loadI32($l14 + 1536));
$l76 = (namespace\__loadI64($l14 + 1544));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l72 = $l62;
$l9 = ($l42 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B3409; }
if ((($l20 !== $l6))) { goto B3415; }
$l6 = $l29;
goto B3410;
B3415:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
if (($l5)) { continue 1; }
break;
}
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
B3410:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B3408; }
$l9 = ((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l67 = (namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF)));
if ((($l72 < $l67))) { goto B3407; }
if ((($l67 != $l67))) { goto B3407; }
$l62 = $l67;
if ((($l72 != $l67))) { goto B3406; }
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) | (\unpack('q', \pack('e', $l72))[1]))))[1];
goto B3406;
B3409:
$l61 = (($l64 > $l72)) ? ($l64 - $l72) : (0.0);
goto B3386;
B3408:
namespace\f48(199775997, 2936);
namespace\__trap();
B3407:
$l62 = $l72;
B3406:
$t758 = namespace\__loadF64((($l36 + $l9) & 0xFFFFFFFF));
$l72 = $l67 + $t758;
if ((($l64 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l64 = (($l64 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l64))[1]))))[1]) : $l72;
continue 1;
}
B3386:
$l5 = 0;
$l9 = 0;
if ((($l24 === 0))) { goto B3466; }
$l9 = 0;
if (((namespace\__loadI328U($l14 + 1760)) & 255)) { goto B3466; }
$l9 = (F979::run($l55, $l30));
B3466:
$l6 = 0;
$l20 = 0;
if (($l100)) { goto B3478; }
namespace\f73(($l14 + 192) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$l5 = (namespace\__loadI32($l14 + 192));
$l20 = (namespace\__loadI64($l14 + 208));
B3478:
namespace\__storeI64($l14 + 1528, $l20);
namespace\__storeI64($l14 + 1520, 0);
$l25 = 0;
namespace\__storeI32($l14 + 1516, 0);
namespace\__storeI32($l14 + 1512, $l5);
$l5 = 0;
if (($l100)) { goto B3493; }
namespace\f73(($l14 + 168) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$l5 = (namespace\__loadI32($l14 + 168));
$l6 = (namespace\__loadI64($l14 + 184));
B3493:
namespace\__store24($l14 + 1488, $l6, 0, $l5);
$l6 = 0;
if (($l100)) { goto B3507; }
namespace\f73(($l14 + 144) & 0xFFFFFFFF, 0, 0, 0, 1, $l55, 0, 399551995);
$l25 = (namespace\__loadI32($l14 + 144));
$l6 = (namespace\__loadI64($l14 + 160));
B3507:
namespace\__store24($l14 + 1464, $l6, 0, $l25);
$l17 = $l9 & 1;
$l37 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 !== $l55))) { goto B3531; }
$l9 = ($l53 + 16) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l1 + 728));
$l25 = ((namespace\__loadI64($l1 + 736)) & 0xFFFFFFFF);
$l6 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l52 !== $l6))) { goto B3545; }
$l6 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
$l9 = ($l50 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B3553; }
$l108 = 0;
goto B3542;
B3553:
$l5 = (namespace\__loadI32($l9));
if ((($l5 >= $l25))) { goto B3560; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l108 = 1;
if (((((F985::run(($l19 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { continue 1; }
goto B3542;
B3560:
break;
}
namespace\f48(199775997, 3200);
namespace\__trap();
B3545:
$l5 = (namespace\__loadI32($l9));
if ((($l5 >= $l25))) { goto B3541; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l108 = 1;
if (((((F985::run(($l19 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { continue 1; }
break;
}
B3542:
namespace\__zero24($l14 + 1408);
namespace\__storeI64($l14 + 1400, 0);
$l112 = (int)(($l34 === 0));
$l110 = ($l112) ? 1299584 : $l32;
F951::run($l1, $l2, $l110, $l34, 0, $l73, $l8, ($l14 + 5496) & 0xFFFFFFFF, ($l14 + 1400) & 0xFFFFFFFF, ($l14 + 1408) & 0xFFFFFFFF);
$l68 = (namespace\__loadF64($l14 + 1400));
$t788 = namespace\__loadF64($l14 + 1728);
$l71 = ($l94 + $l68) + $t788;
$l9 = 0;
$l6 = 0;
if (($l100)) { goto B3602; }
namespace\f73(($l14 + 120) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$l9 = (namespace\__loadI32($l14 + 120));
$l6 = (namespace\__loadI64($l14 + 136));
B3602:
$l70 = $l23 + $l71;
namespace\__store24($l14 + 1376, $l6, 0, $l9);
$l40 = 0;
$l76 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l37 = $l76;
if ((($l40 === $l55))) { goto B3540; }
$l107 = ($l56 + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l75 = (namespace\__loadI32($l107));
$l20 = 0;
$l9 = 0;
$l6 = 0;
$l84 = (namespace\__loadI64((($l107 + 8) & 0xFFFFFFFF)));
if ((($l84 === 0))) { goto B3629; }
namespace\f73(($l14 + 96) & 0xFFFFFFFF, 0, 0, 0, 24, $l84, 0, 4032622499);
$l9 = (namespace\__loadI32($l14 + 96));
$l6 = (namespace\__loadI64($l14 + 112));
B3629:
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
namespace\__store24($l14 + 488, $l6, 0, $l9);
$l79 = (namespace\__loadI32($l1 + 736));
$l31 = (namespace\__loadI32($l1 + 728));
$l87 = (namespace\__loadI32($l1 + 2424));
$l86 = (namespace\__loadI64($l1 + 2432));
$l64 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l84 === $l20))) { goto B3661; }
$l6 = 0;
$l19 = ($l75 + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l19 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 !== 4294967295))) { goto B3665; }
$l74 = 0;
$l82 = 0;
$l17 = 0;
goto B3656;
B3665:
$l9 = 0;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN)))) { goto B3678; }
$l9 = (namespace\__loadI32((($l87 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3678:
if ((($l9 >= $l79))) { goto B3660; }
$l5 = ($l31 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l9 !== 2))) { goto B3657; }
$l72 = (namespace\__loadF64($l5 + 1504));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3657; }
$l82 = \unpack('q', \pack('e', $l72))[1];
$l17 = 1;
$l74 = 0;
goto B3656;
B3661:
$l77 = (namespace\__loadI32($l14 + 488));
$l19 = ($l77 + 17) & 0xFFFFFFFF;
$l33 = (namespace\__loadI64($l14 + 504));
$l20 = (namespace\__loadI64($l14 + 496));
$l65 = (namespace\__loadI32($l14 + 492));
$l25 = 0;
$l6 = 0;
$l29 = 0;
$l76 = $l37;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l19 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l5;
if ((($l20 === $l6))) { goto B3717; }
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { continue 1; }
break;
}
if (((($l37 ^ $l29) === -1))) { goto B3659; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l76 = (\is_int($v64 = $l76 + 1) ? $v64 : namespace\__add64($l76, 1));
$l25 = ((int)(((namespace\__loadI328U((($l9 + 4294967279) & 0xFFFFFFFF))) !== 0))) | $l25;
continue 1;
B3717:
break;
}
if ((($l25 | ((int)(($l29 === 0)))) & 1)) { goto B3741; }
if ((((namespace\__loadI328U($l107 + 24)) === 0))) { goto B3741; }
$t824 = namespace\__loadI64($l1 + 736);
$l9 = (namespace\__loadI32($l107 + 32));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t824 ^ \PHP_INT_MIN)))) { goto B3658; }
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 1512)) !== 2))) { goto B3741; }
$l72 = (namespace\__loadF64($l9 + 1504));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3741; }
$l72 = namespace\__fdiv($l72, (namespace\__u64tof($l29)));
$l6 = $l20;
$l9 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B3741; }
if (((namespace\__loadI328U((($l9 + 17) & 0xFFFFFFFF))))) { goto B3768; }
namespace\__storeI64($l9, 1);
namespace\__storeF64((($l9 + 8) & 0xFFFFFFFF), $l72);
B3768:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
B3741:
$l9 = (namespace\f69(($l14 + 1376) & 0xFFFFFFFF, 24, 399551995));
namespace\__storeI64($l9 + 16, $l33);
namespace\__storeI64($l9 + 8, $l20);
namespace\__storeI32($l9 + 4, $l65);
namespace\__storeI32($l9, $l77);
continue 2;
B3660:
namespace\f48(2016311249, 29);
namespace\__trap();
B3659:
namespace\f45(199775997, 3273);
namespace\__trap();
B3658:
namespace\f48(199775997, 3304);
namespace\__trap();
B3657:
$l74 = (int)(($l9 === 1));
$l17 = 0;
$l82 = 0;
B3656:
$l83 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l20 = (\is_int($v64 = $l84 - $l20) ? $v64 : namespace\__sub64($l84, $l20));
if (($addr = $l1 + 736) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l77 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l65 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l66 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l33 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l62 = \unpack('e', \pack('q', $l82))[1];
$l41 = $l17 & 255;
$l67 = ($l41) ? $l62 : (0.0);
$l9 = namespace\__mul32((($l6 & 0xFFFFFFFF)), 28);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l76 === $l6))) { goto B3826; }
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l9) & 0xFFFFFFFF;
$l29 = (namespace\__loadI6416U((($l5 + 22) & 0xFFFFFFFF)));
if ((((((($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l20 : $l29) !== 1))) { goto B3832; }
if (((namespace\__loadI328U((($l5 + 25) & 0xFFFFFFFF))) & 1)) { goto B3832; }
$l25 = 0;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B3844; }
$l25 = (namespace\__loadI32((($l66 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3844:
if ((($l25 >= $l77))) { goto B3825; }
$l5 = ($l65 + ((($l25 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l25 !== 2))) { goto B3824; }
$l72 = (namespace\__loadF64($l5 + 1504));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3824; }
if ((($l72 > $l67))) { goto B3831; }
B3832:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
B3831:
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l82 = \unpack('q', \pack('e', $l72))[1];
$l17 = 1;
continue 1;
B3826:
$l6 = 0;
if ((($l41 !== 1))) { goto B3880; }
$l72 = (100.0) - $l64;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B3884; }
if ((($l72 != (0.0)))) { goto B3883; }
B3884:
$l72 = 0.0;
B3883:
$l72 = (namespace\f290($l62, 0.0, $l72));
$l9 = (int)(($l72 > (0.0)));
$l82 = ($l9) ? (\unpack('q', \pack('e', $l72))[1]) : 0;
$l64 = $l64 + $l72;
$l6 = $l9;
B3880:
if (($addr = $l19 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
$l9 = (namespace\f69(($l14 + 488) & 0xFFFFFFFF, 24, 4032622499));
namespace\__storeI328($l9 + 17, $l5);
namespace\__storeI328($l9 + 16, $l74 & 1);
namespace\__storeI64($l9 + 8, $l82);
namespace\__storeI64($l9, $l6);
$l20 = $l83;
continue 2;
B3825:
namespace\f48(2016311249, 96);
namespace\__trap();
B3824:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l74 = ((int)(($l25 === 1))) | $l74;
continue 1;
}
break;
}
break;
}
B3541:
namespace\f48(199775997, 3174);
namespace\__trap();
B3540:
$l109 = (namespace\__loadI32($l14 + 1536));
$l113 = (namespace\__loadI64($l14 + 1544));
$l75 = (($l113 === 0)) ? 1299584 : $l109;
$l10 = (namespace\__loadI32($l14 + 1584));
$l114 = (namespace\__loadI64($l14 + 1592));
$l79 = (($l114 === 0)) ? 1299584 : $l10;
$l31 = (($l43 === 0)) ? 1299584 : $l42;
$l87 = (($l46 === 0)) ? 1299584 : $l47;
$l41 = (namespace\__loadI32($l14 + 1464));
$l25 = ($l41 + 1) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l1 + 4720));
$l17 = (namespace\__loadI32($l14 + 1376));
$l82 = (namespace\__loadI64($l14 + 1384));
$l111 = (namespace\__loadI32($l14 + 1512));
$l115 = (namespace\__loadI64($l14 + 1520));
$l107 = (namespace\__loadI32($l14 + 1488));
$l116 = (namespace\__loadI64($l14 + 1496));
$l76 = (namespace\__loadI64($l14 + 1472));
$l99 = (namespace\__loadI64($l14 + 1416));
$l72 = $l70;
$l77 = 0;
$l19 = 0;
$l33 = 0;
$l84 = 0;
$l83 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l55))) { goto B3966; }
$l65 = ($l33 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1336) & 0xFFFFFFFF, ($l56 + ((($l65 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF, 40);
if ((($l54 !== 0))) { goto B3978; }
F986::run(($l14 + 1336) & 0xFFFFFFFF);
B3978:
$l38 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l40 = (namespace\__loadI64($l14 + 1344));
$l9 = $l25;
$l6 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = 0;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (((($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B3993; }
$l39 = 0;
goto B3989;
B3993:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B3988; }
$l5 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
if ((($l5 !== 1))) { continue 1; }
break;
}
$l39 = $l6;
B3989:
$l5 = 1299584;
$l9 = 1299584;
if (((($l19 & 255) === 0))) { goto B4013; }
if ((!(($l83 ^ \PHP_INT_MIN) < ($l116 ^ \PHP_INT_MIN)))) { goto B3971; }
$l9 = ($l107 + (namespace\__mul32((($l83 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t885 = namespace\__loadI32($l9);
$l29 = (namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF)));
$l9 = (($l29 === 0)) ? 1299584 : $t885;
B4013:
$l86 = 0;
$l66 = (int)((($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)));
if ((($l66 === 0))) { goto B4025; }
if ((!(($l39 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B3970; }
$l5 = ($l111 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t889 = namespace\__loadI32($l5);
$l86 = (namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF)));
$l5 = (($l86 === 0)) ? 1299584 : $t889;
B4025:
if ((($l33 === $l82))) { goto B3969; }
$l74 = ($l17 + ((($l65 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t892 = namespace\__loadI32($l74);
$l6 = (namespace\__loadI64((($l74 + 8) & 0xFFFFFFFF)));
F987::run(($l14 + 1224) & 0xFFFFFFFF, $l1, $l2, ($l14 + 1336) & 0xFFFFFFFF, $l75, $l113, $l36, $l30, $l79, $l114, $l31, $l43, $l87, $l46, $l101, $l59, (($l6 === 0)) ? 1299584 : $t892, $l6, $l4, $l22, $l23, $l24, (int)((($l85 & 255) !== 0)), $l15, (int)((($l77 & 255) !== 0)), $l66, $l9, $l29, $l5, $l86, ($l14 + 5480) & 0xFFFFFFFF, ($l14 + 5464) & 0xFFFFFFFF, ($l14 + 5448) & 0xFFFFFFFF, ($l14 + 5432) & 0xFFFFFFFF, $l61, -1.0, ($l14 + 5496) & 0xFFFFFFFF, ($l14 + 1760) & 0xFFFFFFFF, $l84, $l57);
if ((($l33 === $l76))) { goto B3968; }
$l9 = (namespace\__loadI328U((($l41 + $l65) & 0xFFFFFFFF)));
$t896 = namespace\__loadF64($l14 + 1232);
F580::run($l1, ($l14 + 1224) & 0xFFFFFFFF, 0.0, $l72 - $t896);
$l67 = (namespace\__loadF64($l14 + 1248));
namespace\f145(($l14 + 1408) & 0xFFFFFFFF, ($l14 + 1224) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l84 + $l40) ? $v64 : namespace\__add64($l84, $l40));
if (((($l6 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN)))) { goto B3967; }
$l72 = ($l72 + $l67) + ((($l67 > (0.0))) ? $l23 : (0.0));
$l9 = $l9 & 1;
$l77 = ($l9) ? 1 : $l77;
$l19 = ($l9) ? 1 : $l19;
$l83 = ($l9) ? $l33 : $l83;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l33 = $l38;
$l84 = $l6;
continue 1;
B3988:
break;
}
namespace\f48(199775997, 3387);
namespace\__trap();
B3971:
namespace\f48(199775997, 3408);
namespace\__trap();
B3970:
namespace\f48(199775997, 3418);
namespace\__trap();
B3969:
namespace\f48(199775997, 3441);
namespace\__trap();
B3968:
namespace\f48(199775997, 3467);
namespace\__trap();
B3967:
namespace\f45(199775997, 3505);
namespace\__trap();
B3966:
namespace\__storeF64($l14 + 1400, $l72);
if ((((namespace\__loadI64($l14 + 1480)) === 0))) { goto B4087; }
namespace\f80($l41);
B4087:
$t901 = namespace\__loadI64($l14 + 1504);
F988::run($l107, $l116, $t901);
$t902 = namespace\__loadI64($l14 + 1528);
F988::run($l111, $l115, $t902);
if ((((namespace\__loadI64($l14 + 1600)) === 0))) { goto B4097; }
namespace\f80($l10);
B4097:
if ((((namespace\__loadI328U($l14 + 1760)) !== 1))) { goto B4103; }
F989::run(($l14 + 1760) & 0xFFFFFFFF);
B4103:
if ((($l58 === 0))) { goto B4109; }
namespace\f80($l60);
B4109:
if ((($l45 === 0))) { goto B4114; }
namespace\f80($l47);
B4114:
if ((($l44 === 0))) { goto B4119; }
namespace\f80($l42);
B4119:
$l6 = (namespace\__loadI64(0 + 1299352));
$l29 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l6 & -4294967296));
F990::run($l56, ($l56) ? ((($l54 === 0)) ? $l55 : 0) : $l55, $l54);
namespace\__storeI6432(0 + 1299352, $l6);
$l64 = 0.0;
$l67 = $l72 - $l71;
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B4131; }
$l64 = $l67;
if ((($l67 != (0.0)))) { goto B4131; }
$l64 = 0.0;
B4131:
$l83 = (namespace\__loadI64($l14 + 1416));
namespace\__storeF64($l14 + 1216, $l89);
namespace\__storeF64($l14 + 1208, $l95);
namespace\__storeF64($l14 + 1200, $l88);
namespace\__storeF64($l14 + 1192, $l94);
$t914 = namespace\__loadI64($l1 + 736);
if (((($l16 ^ \PHP_INT_MIN) < ($t914 ^ \PHP_INT_MIN)))) { goto B4146; }
namespace\f48(199775997, 3534);
namespace\__trap();
B4146:
$l74 = ((namespace\__loadI32($l1 + 728)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l62 = (F991::run(1, $l74, $l64, $l11, $l8, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 1192) & 0xFFFFFFFF));
if (((($l12 & 255) !== 1))) { goto B4157; }
$l61 = 0.0;
$l69 = $l13 - $l98;
if (((((int)(($l69 >= (0.0)))) === 0))) { goto B4161; }
$l61 = $l69;
if ((($l69 != (0.0)))) { goto B4161; }
$l61 = 0.0;
B4161:
if ((($l62 > $l61))) { goto B4157; }
if ((($l62 == $l61))) { goto B4172; }
$l62 = $l61;
goto B4157;
B4172:
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1];
B4157:
$l61 = $l62 - $l64;
if (((((int)(($l61 > (0.01)))) === 0))) { goto B4180; }
if ((!(($l99 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B4180; }
if (((((int)(($l37 === 0))) === 0))) { goto B4195; }
$l69 = 0.0;
goto B4194;
B4195:
$l6 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
if ((($l6 === 0))) { goto B4193; }
$l69 = $l23 * (namespace\__u64tof($l6));
B4194:
if (($l12 & 255)) { goto B4207; }
namespace\f562(($l14 + 80) & 0xFFFFFFFF, ($l74 + 1496) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l14 + 80)) !== 0))) { goto B4207; }
namespace\f562(($l14 + 64) & 0xFFFFFFFF, ($l74 + 1568) & 0xFFFFFFFF, $l8);
if (((((int)(((namespace\__loadI64($l14 + 64)) === 0))) === 0))) { goto B4207; }
$l79 = 0;
$l67 = 0.0;
goto B4206;
B4207:
$l67 = 0.0;
$l79 = 1;
$l69 = $l62 - $l69;
if (((((int)(($l69 >= (0.0)))) === 0))) { goto B4206; }
$l67 = 0.0;
if ((($l69 == (0.0)))) { goto B4206; }
$l67 = $l69;
B4206:
$l41 = (($l82 === 0)) ? 1299584 : $l17;
$l29 = (\is_int($v64 = $l99 - $l83) ? $v64 : namespace\__sub64($l99, $l83));
$l55 = ((($l99 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN))) ? $l83 : $l99;
$l76 = (\is_int($v64 = $l99 - $l55) ? $v64 : namespace\__sub64($l99, $l55));
$l66 = (namespace\__loadI32($l14 + 1408));
$l9 = ((((namespace\__mul32((($l99 & 0xFFFFFFFF)), 112)) + $l66) & 0xFFFFFFFF) + 106) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((((\is_int($v64 = $l29 + $l6) ? $v64 : namespace\__add64($l29, $l6))) === 0))) === 0))) { goto B4243; }
$l40 = $l83;
goto B4240;
B4243:
if (((((\is_int($v64 = $l76 + $l6) ? $v64 : namespace\__add64($l76, $l6))) === 0))) { goto B4192; }
if ((((namespace\__loadI328U($l9)) !== 8))) { goto B4252; }
if ((((namespace\__loadI328U((($l9 + 1) & 0xFFFFFFFF))) === 1))) { goto B4252; }
if ((((namespace\__loadI64((($l9 + 4294967230) & 0xFFFFFFFF))) !== 0))) { goto B4251; }
B4252:
$l9 = ($l9 + 112) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B4251:
break;
}
$l40 = (\is_int($v64 = $l99 + $l6) ? $v64 : namespace\__add64($l99, $l6));
B4240:
namespace\__zero24($l14 + 488);
namespace\__storeI64($l14 + 5672, 0);
namespace\__storeI64($l14 + 5680, 0);
namespace\__storeI64($l14 + 5688, 0);
namespace\__storeI64($l14 + 5648, 0);
namespace\__storeI64($l14 + 5656, 0);
namespace\__storeI64($l14 + 5664, 0);
$l86 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l86;
if ((($l6 === $l83))) { goto B4281; }
if ((($l6 === $l55))) { goto B4191; }
$l86 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l65 = ($l66 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l65 + 107)) === 1))) { goto B4290; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B4296; }
$l9 = (namespace\__loadI328U($l65 + 106));
$t949 = namespace\__loadI64($l14 + 496);
F836::run(($l14 + 5648) & 0xFFFFFFFF, $t949);
if ((($l9 !== 8))) { continue 1; }
goto B4295;
B4296:
$t951 = namespace\__loadI64($l14 + 496);
F836::run(($l14 + 5648) & 0xFFFFFFFF, $t951);
B4295:
$l5 = 24;
$l84 = (\is_int($v64 = $l6 - $l99) ? $v64 : namespace\__sub64($l6, $l99));
$l24 = ($l41 + (namespace\__mul32((($l84 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l33 = (namespace\__loadI64($l65 + 40));
$l6 = 0;
$l25 = 18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l6))) { continue 2; }
$t955 = namespace\__loadF64((((namespace\__loadI32($l65 + 32)) + $l5) & 0xFFFFFFFF));
F984::run(($l14 + 488) & 0xFFFFFFFF, $t955);
$l19 = 0;
$l29 = 0;
if (((($l84 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B4327; }
$l76 = 0;
$l77 = 0;
goto B4326;
B4327:
$l76 = 0;
$l77 = 0;
$t957 = namespace\__loadI64($l24 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t957 ^ \PHP_INT_MIN)))) { goto B4326; }
$l9 = ((namespace\__loadI32($l24)) + $l25) & 0xFFFFFFFF;
namespace\__storeI32($l14 + 5640, (namespace\__loadI32($l9)));
namespace\__storeI3216($l14 + 5644, (namespace\__loadI3216U($l9 + 4)));
$l77 = (namespace\__loadI328U((($l9 + 4294967295) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U((($l9 + 4294967294) & 0xFFFFFFFF)));
$l76 = (namespace\__loadI64((($l9 + 4294967286) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI64((($l9 + 4294967278) & 0xFFFFFFFF)));
B4326:
$l9 = (namespace\f69(($l14 + 5672) & 0xFFFFFFFF, 24, 2737511259));
namespace\__storeI328($l9 + 17, $l77);
namespace\__storeI328($l9 + 16, $l19);
namespace\__storeI64($l9 + 8, $l76);
namespace\__storeI64($l9, $l29);
namespace\__storeI32($l9 + 18, (namespace\__loadI32($l14 + 5640)));
namespace\__storeI3216($l9 + 22, (namespace\__loadI3216U($l14 + 5644)));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
$l25 = ($l25 + 24) & 0xFFFFFFFF;
continue 1;
}
B4290:
$t969 = namespace\__loadI64($l14 + 496);
F836::run(($l14 + 5648) & 0xFFFFFFFF, $t969);
continue 1;
}
B4281:
$l6 = (namespace\__loadI64($l14 + 496));
if ((($l6 !== 0))) { goto B4375; }
if ((((namespace\__loadI64($l14 + 5664)) === 0))) { goto B4380; }
namespace\f80((namespace\__loadI6432U($l14 + 5648)));
B4380:
if ((((namespace\__loadI64($l14 + 5688)) === 0))) { goto B4387; }
namespace\f80((namespace\__loadI6432U($l14 + 5672)));
B4387:
$l67 = 0.0;
if ((((namespace\__loadI64($l14 + 504)) === 0))) { goto B4186; }
$l5 = (namespace\__loadI32($l14 + 488));
goto B4187;
B4375:
$l9 = (namespace\__loadI32($l14 + 488));
$l5 = (namespace\__loadI32($l14 + 5672));
$l29 = (namespace\__loadI64($l14 + 5680));
F992::run(($l14 + 5616) & 0xFFFFFFFF, $l9, $l6, (($l29 === 0)) ? 1299584 : $l5, $l29, $l61, $l79, $l67);
if ((((namespace\__loadI64($l14 + 5688)) === 0))) { goto B4409; }
namespace\f80($l5);
B4409:
if ((((namespace\__loadI64($l14 + 504)) === 0))) { goto B4415; }
namespace\f80($l9);
B4415:
$l19 = (namespace\__loadI32($l14 + 5616));
$l76 = (namespace\__loadI64($l14 + 5624));
$l25 = (($l76 === 0)) ? 1299584 : $l19;
$l5 = (namespace\__loadI32($l14 + 5648));
$l29 = (namespace\__loadI64($l14 + 5656));
$l6 = $l99;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l66 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l83 === $l6))) { goto B4436; }
if (((((int)(($l67 > (0.0)))) === 0))) { goto B4441; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B4190; }
F580::run($l1, $l9, 0.0, $l67);
B4441:
if ((($l55 === $l6))) { goto B4189; }
if ((((namespace\__loadI328U((($l9 + 107) & 0xFFFFFFFF))) === 1))) { goto B4450; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B4435; }
if ((((namespace\__loadI328U((($l9 + 106) & 0xFFFFFFFF))) === 8))) { goto B4435; }
B4450:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 112) & 0xFFFFFFFF;
continue 1;
}
B4436:
if ((((namespace\__loadI64($l14 + 5632)) === 0))) { goto B4465; }
namespace\f80($l19);
B4465:
if ((((namespace\__loadI64($l14 + 5664)) === 0))) { goto B4186; }
goto B4187;
B4435:
$l33 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = (\is_int($v64 = $l6 - $l99) ? $v64 : namespace\__sub64($l6, $l99));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4188; }
$t1006 = namespace\__loadI64((($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1007 = F993::run($l1, $l2, $l9, $l25, $l76, $t1006);
$l67 = $l67 + $t1007;
$l6 = $l33;
continue 1;
}
B4193:
namespace\f45(199775997, 3586);
namespace\__trap();
B4192:
namespace\f48(1368755629, 6);
namespace\__trap();
B4191:
namespace\f48(1368755629, 38);
namespace\__trap();
B4190:
namespace\f48(1368755629, 134);
namespace\__trap();
B4189:
namespace\f48(1368755629, 141);
namespace\__trap();
B4188:
namespace\f48(1368755629, 162);
namespace\__trap();
B4187:
namespace\f80($l5);
B4186:
$l72 = $l67 + $l72;
namespace\__storeF64($l14 + 1400, $l72);
$l67 = $l72 - $l71;
B4180:
$l61 = 0.0;
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B4512; }
$l61 = $l67;
if ((($l67 != (0.0)))) { goto B4512; }
$l61 = 0.0;
B4512:
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l82))) { goto B4523; }
$l29 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l17 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t1011 = namespace\__loadI64($l9 + 8);
$l6 = (\is_int($v64 = $t1011 + 1) ? $v64 : namespace\__add64($t1011, 1));
$l9 = ((namespace\__loadI32($l9)) + 17) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B4537; }
$l6 = $l29;
continue 2;
B4537:
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (\ord($__bloodpdfEngineM[$addr]));
$l9 = $l5;
if (((($l25 & 1) === 0))) { continue 1; }
break;
}
break;
}
$t1016 = namespace\__loadI64($l14 + 1392);
F994::run($l17, $l82, $t1016);
goto B4522;
B4523:
$t1017 = namespace\__loadI64($l14 + 1392);
F994::run($l17, $l82, $t1017);
if ((($l61 > $l62))) { goto B4522; }
if ((($l62 != $l62))) { goto B4522; }
$l71 = $l62;
if ((($l61 != $l62))) { goto B4521; }
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l61))[1]))))[1];
goto B4521;
B4522:
$l71 = $l61;
B4521:
if ((($l108 === 0))) { goto B4574; }
if ((!(($l99 ^ \PHP_INT_MIN) < ($l83 ^ \PHP_INT_MIN)))) { goto B4577; }
$l61 = 0.0;
$l72 = ($l72 - $l70) - ((($l72 > $l70)) ? $l23 : (0.0));
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B4581; }
$l61 = $l72;
if ((($l72 != (0.0)))) { goto B4581; }
$l61 = 0.0;
B4581:
$l82 = 0;
namespace\__zero24($l14 + 1168);
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l53 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l1 + 728));
$l33 = (namespace\__loadI64($l1 + 736));
$l19 = ($l33 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 !== $l6))) { goto B4610; }
$l6 = 0;
goto B4609;
B4610:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l29 = (namespace\__loadI64($l9));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B4606; }
$t1030 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l76 = (\is_int($v64 = $l29 + $t1030) ? $v64 : namespace\__add64($l29, $t1030));
if (((($l76 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4608; }
$l25 = (namespace\__loadI32((($l9 + 16) & 0xFFFFFFFF)));
if ((($l25 < $l19))) { goto B4607; }
namespace\f48(199775997, 3731);
namespace\__trap();
B4609:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l50 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l19 = ($l33 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l49 === $l6))) { goto B4646; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l29 = (namespace\__loadI64($l9));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B4644; }
$t1037 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l76 = (\is_int($v64 = $l29 + $t1037) ? $v64 : namespace\__add64($l29, $t1037));
if (((($l76 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4641; }
$l25 = (namespace\__loadI32((($l9 + 16) & 0xFFFFFFFF)));
if ((($l25 < $l19))) { goto B4645; }
namespace\f48(199775997, 3790);
namespace\__trap();
B4646:
if ((((namespace\__loadI64($l14 + 1552)) === 0))) { goto B4665; }
namespace\f80($l109);
B4665:
if ((($l82 === 0))) { goto B4638; }
$l33 = ((($l83 ^ \PHP_INT_MIN) < ($l99 ^ \PHP_INT_MIN))) ? $l99 : $l83;
$l77 = ($l1 + 4352) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l99 === $l83))) { goto B4678; }
if ((($l99 !== $l33))) { goto B4677; }
namespace\f48(199775997, 3834);
namespace\__trap();
B4678:
if (((((int)(((namespace\__loadI64($l14 + 1184)) === 0))) === 0))) { goto B4637; }
goto B4572;
B4677:
$t1048 = namespace\__loadI32($l14 + 1408);
$l19 = namespace\__mul32((($l99 & 0xFFFFFFFF)), 112);
$l9 = ($t1048 + $l19) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 107)) !== 1))) { goto B4691; }
$t1051 = namespace\__loadI64($l1 + 4720);
$l5 = (namespace\__loadI32($l9 + 100));
$l29 = $l5;
if ((!(($l29 ^ \PHP_INT_MIN) < ($t1051 ^ \PHP_INT_MIN)))) { goto B4691; }
$l9 = 0;
$l25 = (($l5 * 648) & 0xFFFFFFFF);
$l6 = $l82;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B4691; }
$l76 = (namespace\__loadI64($l1 + 4720));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B4640; }
$t1057 = namespace\__loadI32($l14 + 1168);
namespace\__copy($__bloodpdfEngineM, ($l14 + 488) & 0xFFFFFFFF, ($t1057 + $l9) & 0xFFFFFFFF, 80);
$l5 = (namespace\__loadI32($l1 + 4712));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B4719; }
namespace\__store24($l14 + 5672, 0, $l76, $l5);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l76, $l76, 399551995);
$l5 = (namespace\__loadI32($l14 + 5672));
$l76 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l76, $l5);
B4719:
F840::run(((($l5 + $l25) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF, ($l14 + 488) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
B4691:
$l99 = (\is_int($v64 = $l99 + 1) ? $v64 : namespace\__add64($l99, 1));
$l9 = 0;
$l29 = (F143::run(((namespace\__loadI32($l14 + 1408)) + $l19) & 0xFFFFFFFF, $l77));
$l25 = namespace\__mul32((($l29 & 0xFFFFFFFF)), 696);
$l6 = $l82;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { continue 2; }
$l76 = (namespace\__loadI64($l1 + 4360));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B4639; }
$t1069 = namespace\__loadI32($l14 + 1168);
namespace\__copy($__bloodpdfEngineM, ($l14 + 488) & 0xFFFFFFFF, ($t1069 + $l9) & 0xFFFFFFFF, 80);
$l5 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B4763; }
namespace\__store24($l14 + 5672, 0, $l76, $l5);
namespace\f144(($l14 + 5672) & 0xFFFFFFFF, $l76, $l76, 399551995);
$l5 = (namespace\__loadI32($l14 + 5672));
$l76 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l14 + 5688)), $l76, $l5);
B4763:
F840::run(((($l5 + $l25) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l14 + 488) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
B4645:
if (((F985::run(($l5 + ((($l25 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1)) { goto B4636; }
B4644:
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
B4641:
namespace\f45(199775997, 3786);
namespace\__trap();
B4640:
namespace\f48(199775997, 3860);
namespace\__trap();
B4639:
namespace\f48(199775997, 3883);
namespace\__trap();
B4638:
if ((((namespace\__loadI64($l14 + 1184)) === 0))) { goto B4572; }
B4637:
$l109 = (namespace\__loadI32($l14 + 1168));
goto B4573;
B4636:
$l33 = (\is_int($v64 = $l113 - $l29) ? $v64 : namespace\__sub64($l113, $l29));
$l33 = ((($l113 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN))) ? 0 : $l33;
$l76 = ((($l76 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l76 : $l30;
$l84 = (\is_int($v64 = $l76 - $l29) ? $v64 : namespace\__sub64($l76, $l29));
$l76 = ((($l76 ^ \PHP_INT_MIN) < ($l84 ^ \PHP_INT_MIN))) ? 0 : $l84;
$l19 = ($l29 & 0xFFFFFFFF);
$l5 = ($l19 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l76 === 0))) { goto B4822; }
if ((($l33 === 0))) { goto B4827; }
$l72 = (namespace\__loadF64((($l109 + $l5) & 0xFFFFFFFF)));
$l67 = (namespace\__loadF64((($l36 + $l5) & 0xFFFFFFFF)));
$l9 = (namespace\f249(($l14 + 1168) & 0xFFFFFFFF, 80, 399551995));
namespace\__storeI32($l9 + 64, $l25);
namespace\__storeF64($l9 + 24, $l61);
namespace\__storeF64($l9 + 16, $l67);
namespace\__storeF64($l9 + 8, $l70);
namespace\__storeF64($l9, $l72);
namespace\__storeI32($l9 + 76, 4294967295);
$l77 = ($l19 + 1) & 0xFFFFFFFF;
namespace\__storeI32($l9 + 72, $l77);
namespace\__storeI32($l9 + 68, $l19);
namespace\__storeF64($l9 + 56, $l61);
namespace\__storeF64($l9 + 48, $l67);
namespace\__storeF64($l9 + 40, $l70);
namespace\__storeF64($l9 + 32, $l72);
$t1086 = namespace\__loadI64($l14 + 1176);
$l82 = (\is_int($v64 = $t1086 + 1) ? $v64 : namespace\__add64($t1086, 1));
namespace\__storeI64($l14 + 1176, $l82);
$l76 = (\is_int($v64 = $l76 + -1) ? $v64 : namespace\__add64($l76, -1));
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l19 = $l77;
continue 1;
B4827:
break;
}
namespace\f48(199775997, 3807);
namespace\__trap();
B4822:
$l5 = (namespace\__loadI32($l1 + 728));
$l33 = (namespace\__loadI64($l1 + 736));
continue 1;
}
B4608:
namespace\f45(199775997, 3727);
namespace\__trap();
B4607:
if (((F985::run(($l5 + ((($l25 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1)) { goto B4603; }
B4606:
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
B4603:
$l76 = ((($l76 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l76 : $l30;
F996::run(($l14 + 48) & 0xFFFFFFFF, $l75, $l113, $l36, $l30, $l29, $l76);
$t1091 = namespace\__loadF64($l14 + 56);
$l67 = (namespace\__loadF64($l14 + 48));
$l72 = $t1091 - $l67;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B4884; }
if ((($l72 != (0.0)))) { goto B4883; }
B4884:
$l72 = 0.0;
B4883:
$l9 = (namespace\f249(($l14 + 1168) & 0xFFFFFFFF, 80, 399551995));
namespace\__storeI32($l9 + 64, $l25);
namespace\__storeF64($l9 + 24, $l61);
namespace\__storeF64($l9 + 16, $l72);
namespace\__storeF64($l9 + 8, $l70);
namespace\__storeF64($l9, $l67);
namespace\__storeI32($l9 + 76, 4294967295);
namespace\__storeI6432($l9 + 72, $l76);
namespace\__storeI6432($l9 + 68, $l29);
namespace\__storeF64($l9 + 56, $l61);
namespace\__storeF64($l9 + 48, $l72);
namespace\__storeF64($l9 + 40, $l70);
namespace\__storeF64($l9 + 32, $l67);
$t1096 = namespace\__loadI64($l14 + 1176);
$l82 = (\is_int($v64 = $t1096 + 1) ? $v64 : namespace\__add64($t1096, 1));
namespace\__storeI64($l14 + 1176, $l82);
continue 1;
}
B4577:
if (((((int)(((namespace\__loadI64($l14 + 1552)) === 0))) === 0))) { goto B4573; }
goto B4572;
B4574:
if ((((namespace\__loadI64($l14 + 1552)) === 0))) { goto B4572; }
B4573:
namespace\f80($l109);
B4572:
$l33 = (namespace\__loadI64($l1 + 4720));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B4929; }
$l61 = $l90 + $l63;
$l77 = (int)(($l18 !== 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l33))) { goto B4945; }
$l6 = (namespace\__loadI64($l1 + 4720));
if (((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4944; }
namespace\f48(199775997, 3902);
namespace\__trap();
B4945:
namespace\f80($l102 & 4294967295);
if ((((namespace\__loadI64($l14 + 1672)) === 0))) { goto B4956; }
namespace\f80((namespace\__loadI6432U($l14 + 1656)));
B4956:
if ((($l51 === 0))) { goto B4963; }
namespace\f80($l53);
B4963:
if (((((int)(($l48 === 0))) === 0))) { goto B4928; }
goto B4927;
B4944:
$l9 = (namespace\__loadI32($l1 + 4712));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B4974; }
namespace\__store24($l14 + 5672, 0, $l6, $l9);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l6, $l6, 399551995);
$l9 = (namespace\__loadI32($l14 + 5672));
$l6 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l6, $l9);
B4974:
$l5 = namespace\__mul32((($l20 & 0xFFFFFFFF)), 648);
namespace\__storeI328((($l9 + $l5) & 0xFFFFFFFF) + 637, $l57);
namespace\__storeI328((((namespace\__loadI32($l1 + 4712)) + $l5) & 0xFFFFFFFF) + 638, $l97);
namespace\__storeF64((((namespace\__loadI32($l1 + 4712)) + $l5) & 0xFFFFFFFF) + 552, $l7);
namespace\__storeI328((((namespace\__loadI32($l1 + 4712)) + $l5) & 0xFFFFFFFF) + 639, $l81);
if (($l77)) { goto B5001; }
$l9 = (namespace\__loadI32($l1 + 4712));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B5006; }
$l6 = (namespace\__loadI64($l1 + 4720));
namespace\__store24($l14 + 5672, 0, $l6, $l9);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l6, $l6, 399551995);
$l9 = (namespace\__loadI32($l14 + 5672));
$l6 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l6, $l9);
B5006:
namespace\__storeF64((($l9 + $l5) & 0xFFFFFFFF) + 560, $l61);
$l6 = 0;
$l9 = 0;
$l76 = (namespace\__loadI64($l14 + 1664));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B5001; }
$l29 = (namespace\__loadI64($l1 + 4720));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4936; }
$l25 = (namespace\__loadI32($l1 + 4712));
$l19 = ($l36 + $l9) & 0xFFFFFFFF;
$l72 = (namespace\__loadF64($l19));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B5045; }
namespace\__store24($l14 + 5672, 0, $l29, $l25);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l25 = (namespace\__loadI32($l14 + 5672));
$l29 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l29, $l25);
B5045:
F997::run(((($l25 + $l5) & 0xFFFFFFFF) + 344) & 0xFFFFFFFF, $l72);
$l29 = (namespace\__loadI64($l1 + 4720));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4937; }
$l72 = 0.0;
if (($l26)) { goto B5070; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { goto B5074; }
$l72 = (namespace\__loadF64((((namespace\__loadI32($l14 + 1656)) + $l9) & 0xFFFFFFFF)));
$l67 = (namespace\__loadF64($l19));
if ((($l72 < $l67))) { goto B5070; }
if ((($l67 != $l67))) { goto B5070; }
if ((($l72 == $l67))) { goto B5073; }
$l72 = $l67;
goto B5070;
B5074:
namespace\f48(199775997, 3965);
namespace\__trap();
B5073:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) | (\unpack('q', \pack('e', $l72))[1]))))[1];
B5070:
$l25 = (namespace\__loadI32($l1 + 4712));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B5098; }
namespace\__store24($l14 + 5672, 0, $l29, $l25);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l25 = (namespace\__loadI32($l14 + 5672));
$l29 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l29, $l25);
B5098:
F997::run(((($l25 + $l5) & 0xFFFFFFFF) + 368) & 0xFFFFFFFF, $l72);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B5001:
$l6 = (namespace\__loadI64($l1 + 4720));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4938; }
$l9 = (namespace\__loadI32($l1 + 4712));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B5129; }
namespace\__store24($l14 + 5672, 0, $l6, $l9);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l6, $l6, 399551995);
$l9 = (namespace\__loadI32($l14 + 5672));
$l6 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l6, $l9);
B5129:
namespace\__storeF64((($l9 + $l5) & 0xFFFFFFFF) + 568, $l62);
$l72 = (F991::run(1, $l74, 0.0, $l11, $l8, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 1192) & 0xFFFFFFFF));
$t1164 = namespace\__loadI64($l1 + 4720);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t1164 ^ \PHP_INT_MIN)))) { goto B4939; }
$t1166 = namespace\__loadI64($l1 + 736);
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 4712)) + $l5) & 0xFFFFFFFF) + 628));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t1166 ^ \PHP_INT_MIN)))) { goto B4940; }
namespace\__storeI64($l14 + 760, 0);
namespace\__storeI64($l14 + 768, 0);
namespace\__storeI64($l14 + 776, 0);
namespace\__storeI64($l14 + 784, 0);
namespace\__storeI64($l14 + 728, 0);
namespace\__storeI64($l14 + 736, 0);
namespace\__storeI64($l14 + 744, 0);
namespace\__storeI64($l14 + 752, 0);
$t1170 = namespace\__loadI32($l1 + 728);
$l67 = (F991::run(1, ($t1170 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 0.0, $l11, -1.0, ($l14 + 760) & 0xFFFFFFFF, ($l14 + 728) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64($l1 + 4720));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4941; }
$l9 = (namespace\__loadI32($l1 + 4712));
if (((((int)(($l67 > (0.0)))) === 0))) { goto B5177; }
$t1176 = namespace\__loadI64((($l9 + $l5) & 0xFFFFFFFF) + 88);
$l67 = $l67 + ($l64 - (namespace\__u64tof(((\is_int($v64 = $t1176 * 20) ? $v64 : namespace\__mul64($t1176, 20))))));
if ((($l72 > $l67))) { goto B5177; }
if ((($l67 != $l67))) { goto B5177; }
if ((($l72 == $l67))) { goto B5186; }
$l72 = $l67;
goto B5177;
B5186:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B5177:
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B5194; }
namespace\__store24($l14 + 5672, 0, $l6, $l9);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l6, $l6, 399551995);
$l9 = (namespace\__loadI32($l14 + 5672));
$l6 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l6, $l9);
B5194:
$l76 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
namespace\__storeF64((($l9 + $l5) & 0xFFFFFFFF) + 576, $l72);
namespace\__storeI328((((namespace\__loadI32($l1 + 4712)) + $l5) & 0xFFFFFFFF) + 640, $l80);
$l6 = $l49;
$l9 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== 0))) { goto B5221; }
$l6 = $l52;
$l9 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B5228; }
$l20 = $l76;
continue 3;
B5228:
$l29 = (namespace\__loadI64($l1 + 4720));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B5234; }
namespace\__storeI64($l14 + 456, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l14 + 448, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l14 + 440, (namespace\__loadI64($l9)));
$l25 = (namespace\__loadI32($l1 + 4712));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B5247; }
namespace\__store24($l14 + 5672, 0, $l29, $l25);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l25 = (namespace\__loadI32($l14 + 5672));
$l29 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l29, $l25);
B5247:
F998::run(((($l25 + $l5) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF, ($l14 + 440) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
B5234:
break;
}
namespace\f48(199775997, 4067);
namespace\__trap();
B5221:
$l29 = (namespace\__loadI64($l1 + 4720));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B5276; }
namespace\__storeI64($l14 + 480, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l14 + 472, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l14 + 464, (namespace\__loadI64($l9)));
$l25 = (namespace\__loadI32($l1 + 4712));
if ((((namespace\__loadI64($l1 + 4728)) !== 0))) { goto B5289; }
namespace\__store24($l14 + 5672, 0, $l29, $l25);
F995::run(($l14 + 5672) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l25 = (namespace\__loadI32($l14 + 5672));
$l29 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4712, (namespace\__loadI64($l14 + 5688)), $l29, $l25);
B5289:
F998::run(((($l25 + $l5) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF, ($l14 + 464) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
B5276:
break;
}
break;
}
namespace\f48(199775997, 4054);
namespace\__trap();
B4941:
namespace\f48(199775997, 4015);
namespace\__trap();
B4940:
namespace\f48(199775997, 3990);
namespace\__trap();
B4939:
namespace\f48(199775997, 3996);
namespace\__trap();
B4938:
namespace\f48(199775997, 3972);
namespace\__trap();
B4937:
namespace\f48(199775997, 3960);
namespace\__trap();
B4936:
namespace\f48(199775997, 3951);
namespace\__trap();
B4929:
namespace\f80($l102 & 4294967295);
if ((((namespace\__loadI64($l14 + 1672)) === 0))) { goto B5339; }
namespace\f80((namespace\__loadI6432U($l14 + 1656)));
B5339:
if ((($l51 === 0))) { goto B5346; }
namespace\f80($l53);
B5346:
if ((($l48 === 0))) { goto B4927; }
B4928:
namespace\f80($l50);
B4927:
$l67 = $l98 + $l71;
namespace\__storeF64($l14 + 1400, $l68 + $l67);
F951::run($l1, $l2, $l110, $l34, 1, $l73, $l8, ($l14 + 5496) & 0xFFFFFFFF, ($l14 + 1400) & 0xFFFFFFFF, ($l14 + 1408) & 0xFFFFFFFF);
namespace\__storeI64($l78, (namespace\__loadI64($l14 + 1728)));
namespace\__storeI64($l78 + 8, (namespace\__loadI64($l14 + 1736)));
namespace\__storeI64($l78 + 16, (namespace\__loadI64($l14 + 1744)));
namespace\__storeI64($l78 + 24, (namespace\__loadI64($l14 + 1752)));
namespace\__storeF64($l14 + 720, $l89);
namespace\__storeF64($l14 + 712, $l95);
namespace\__storeF64($l14 + 704, $l88);
namespace\__storeF64($l14 + 696, $l94);
namespace\__storeI64($l14 + 632, (namespace\__loadI64($l14 + 5520)));
namespace\__storeI64($l14 + 640, (namespace\__loadI64($l14 + 5528)));
namespace\__storeI64($l14 + 648, (namespace\__loadI64($l14 + 5536)));
namespace\__storeI64($l14 + 656, (namespace\__loadI64($l14 + 5544)));
$l72 = (namespace\__loadF64($l14 + 1400));
$l9 = (F140::run(($l1 + 3024) & 0xFFFFFFFF, ($l14 + 632) & 0xFFFFFFFF));
namespace\__storeI64($l14 + 608, 0);
namespace\__storeI64($l14 + 600, 0);
namespace\__storeF64($l14 + 624, $l72);
namespace\__storeF64($l14 + 616, $l73);
F141::run(($l14 + 1056) & 0xFFFFFFFF, 6, ($l14 + 600) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1408) & 0xFFFFFFFF);
if ((($l35 === 0))) { goto B5388; }
namespace\f80($l32);
B5388:
if (($l112)) { goto B5394; }
$l6 = (F143::run(($l14 + 1056) & 0xFFFFFFFF, ($l1 + 4352) & 0xFFFFFFFF));
$l20 = (namespace\__loadI64($l1 + 4360));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B5393; }
$l9 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B5405; }
namespace\__store24($l14 + 5672, 0, $l20, $l9);
namespace\f144(($l14 + 5672) & 0xFFFFFFFF, $l20, $l20, 399551995);
$l9 = (namespace\__loadI32($l14 + 5672));
$l20 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l14 + 5688)), $l20, $l9);
B5405:
$l9 = ($l9 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 184, $l67);
namespace\__storeF64($l9 + 176, $l73);
namespace\__storeF64($l9 + 168, $l68);
namespace\__storeI64($l9 + 160, 0);
namespace\__storeI328($l9 + 152, 1);
B5394:
if ((($l3 === 4294967295))) { goto B5431; }
F905::run($l1, ($l14 + 1056) & 0xFFFFFFFF, $l3, ($l14 + 5496) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l14 + 5512)) < 1))) { goto B5435; }
namespace\f64(($l14 + 5496) & 0xFFFFFFFF);
B5435:
F999::run($l1, $l2, ($l14 + 1056) & 0xFFFFFFFF);
$l9 = ($l14 + 1056) & 0xFFFFFFFF;
goto B213;
B5431:
$l9 = ($l14 + 1056) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14 + 5512)) < 1))) { goto B213; }
namespace\f64(($l14 + 5496) & 0xFFFFFFFF);
goto B213;
B5393:
namespace\f48(199775997, 4123);
namespace\__trap();
B3531:
$l19 = ($l56 + (namespace\__mul32((($l37 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l66 = 0;
$l84 = 0;
if ((($l17 === 0))) { goto B5459; }
$l9 = ($l19 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l9)) === 0))) { goto B5459; }
$l74 = ((namespace\f266($l30, 16, 399551995)) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l9)) === 0))) === 0))) { goto B5468; }
$l83 = $l30;
goto B5458;
B5468:
$l66 = ((namespace\f266($l30, 16, 399551995)) & 0xFFFFFFFF);
$l83 = $l30;
$l84 = $l30;
goto B5458;
B5459:
$l83 = 0;
$l74 = 0;
B5458:
$l65 = ($l19 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l65)) === 0))) { goto B5486; }
F1000::run(($l14 + 1464) & 0xFFFFFFFF, 1);
if ((($l17 === 0))) { goto B5485; }
if ((((namespace\__loadI64($l65)) === 0))) { goto B5484; }
$l33 = (namespace\__loadI64((namespace\__loadI32($l19)) + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l33))) { goto B5501; }
if ((((namespace\__loadI64($l65)) === 0))) { goto B3528; }
$l9 = (namespace\__loadI32($l19));
$t1259 = namespace\__loadI64($l9 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t1259 ^ \PHP_INT_MIN)))) { goto B3527; }
$l9 = ((namespace\__loadI32($l9)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI6416U($l9 + 20));
$l5 = (namespace\__loadI32($l9 + 4));
$l76 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = $l76;
if (((namespace\__loadI328U($l9 + 25)) & 1)) { continue 1; }
$l25 = 0;
$t1266 = namespace\__loadI64($l1 + 2432);
$l9 = (namespace\__loadI32($l9));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t1266 ^ \PHP_INT_MIN)))) { goto B5526; }
$l25 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B5526:
$t1271 = namespace\__loadI64($l1 + 736);
if ((!(($l25 ^ \PHP_INT_MIN) < ($t1271 ^ \PHP_INT_MIN)))) { goto B3526; }
$t1273 = namespace\__loadI32($l1 + 728);
F576::run(($l14 + 1448) & 0xFFFFFFFF, ((($t1273 + ((($l25 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2720) & 0xFFFFFFFF);
$l29 = $l5;
$l6 = (\is_int($v64 = $l20 + $l29) ? $v64 : namespace\__add64($l20, $l29));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l6 : $l30;
$l20 = (\is_int($v64 = $l6 - $l29) ? $v64 : namespace\__sub64($l6, $l29));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l83 - $l29) ? $v64 : namespace\__sub64($l83, $l29));
$l20 = ((($l83 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l9 = ($l74 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B5551; }
$l6 = $l76;
continue 2;
B5551:
if ((($l20 === 0))) { goto B3525; }
F577::run(($l14 + 584) & 0xFFFFFFFF, $l9, ($l14 + 1448) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l14 + 592)));
namespace\__storeI64($l9, (namespace\__loadI64($l14 + 584)));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
B5501:
$l40 = (namespace\__loadI64($l65));
$l82 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l82 === $l40))) { goto B5485; }
$l86 = (\is_int($v64 = $l82 + 1) ? $v64 : namespace\__add64($l82, 1));
$t1280 = namespace\__loadI32($l19);
$l77 = ((($l82 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$l76 = (namespace\__loadI64((($t1280 + $l77) & 0xFFFFFFFF) + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l76))) { goto B5587; }
$l82 = $l86;
continue 2;
B5587:
$l9 = ((namespace\__loadI32($l19)) + $l77) & 0xFFFFFFFF;
$t1284 = namespace\__loadI64($l9 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t1284 ^ \PHP_INT_MIN)))) { goto B3524; }
$l9 = ((namespace\__loadI32($l9)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI6416U($l9 + 20));
$l5 = (namespace\__loadI32($l9 + 4));
$l25 = (namespace\__loadI32($l9));
$l29 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = $l29;
if (((namespace\__loadI328U($l9 + 25)) & 1)) { continue 1; }
$l6 = $l29;
$t1292 = namespace\__loadI6416U($l9 + 22);
$t1293 = namespace\__loadI64($l65);
if ((namespace\__ltu64(((\is_int($v64 = $l82 + $t1292) ? $v64 : namespace\__add64($l82, $t1292))), $t1293))) { continue 1; }
$l9 = 0;
$t1295 = namespace\__loadI64($l1 + 2432);
if ((!(($l25 ^ \PHP_INT_MIN) < ($t1295 ^ \PHP_INT_MIN)))) { goto B5617; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B5617:
$t1299 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t1299 ^ \PHP_INT_MIN)))) { goto B3523; }
$t1301 = namespace\__loadI32($l1 + 728);
F576::run(($l14 + 1432) & 0xFFFFFFFF, ((($t1301 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2752) & 0xFFFFFFFF);
$l33 = $l5;
$l6 = (\is_int($v64 = $l20 + $l33) ? $v64 : namespace\__add64($l20, $l33));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l6 : $l30;
$l20 = (\is_int($v64 = $l6 - $l33) ? $v64 : namespace\__sub64($l6, $l33));
$l6 = ((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l84 - $l33) ? $v64 : namespace\__sub64($l84, $l33));
$l20 = ((($l84 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l9 = ($l66 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B5640; }
$l6 = $l29;
continue 2;
B5640:
if ((($l20 === 0))) { goto B3522; }
F577::run(($l14 + 568) & 0xFFFFFFFF, $l9, ($l14 + 1432) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l14 + 576)));
namespace\__storeI64($l9, (namespace\__loadI64($l14 + 568)));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
B5486:
F1000::run(($l14 + 1464) & 0xFFFFFFFF, 0);
B5485:
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
$l9 = (namespace\f69(($l14 + 1512) & 0xFFFFFFFF, 24, 399551995));
namespace\__store24($l9, $l83, $l83, $l74);
$l9 = (namespace\f69(($l14 + 1488) & 0xFFFFFFFF, 24, 399551995));
namespace\__store24($l9, $l84, $l84, $l66);
continue 1;
B5484:
break;
}
namespace\f48(199775997, 3025);
namespace\__trap();
B3528:
namespace\f48(199775997, 3031);
namespace\__trap();
B3527:
namespace\f48(199775997, 3031);
namespace\__trap();
B3526:
namespace\f48(199775997, 3050);
namespace\__trap();
B3525:
namespace\f48(199775997, 3081);
namespace\__trap();
B3524:
namespace\f48(199775997, 3095);
namespace\__trap();
B3523:
namespace\f48(199775997, 3123);
namespace\__trap();
B3522:
namespace\f48(199775997, 3154);
namespace\__trap();
B3006:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if (((((int)(((namespace\__loadF64($l9)) > (0.0)))) === 0))) { continue 1; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
continue 1;
}
B1540:
namespace\f562(($l14 + 304) & 0xFFFFFFFF, $l19, $l96);
if ((((namespace\__loadI64($l14 + 304)) !== 1))) { goto B1539; }
$l29 = (namespace\__loadI64($l14 + 312));
$l72 = \unpack('e', \pack('q', $l29))[1];
if ((($l72 > (0.0)))) { goto B5719; }
if (((($l26 & ((int)(($l72 >= (0.0))))) === 0))) { goto B1539; }
B5719:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1536; }
$l19 = ($l74 + $l25) & 0xFFFFFFFF;
namespace\__storeI64($l19, 1);
namespace\__storeI64((($l19 + 8) & 0xFFFFFFFF), $l29);
B1539:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B5734; }
namespace\f562(($l14 + 288) & 0xFFFFFFFF, ($l41 + $l9) & 0xFFFFFFFF, $l96);
if ((((namespace\__loadI64($l14 + 288)) !== 1))) { goto B5734; }
$l29 = (namespace\__loadI64($l14 + 296));
$l72 = \unpack('e', \pack('q', $l29))[1];
if (((((int)(($l72 > (0.0)))) === 0))) { goto B5734; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1535; }
$l19 = ($l65 + $l5) & 0xFFFFFFFF;
$l67 = (namespace\__loadF64($l19));
if (((((int)(($l67 > $l72))) === 0))) { goto B5749; }
$l62 = $l67;
goto B5748;
B5749:
$l62 = $l72;
if ((($l67 != $l72))) { goto B5748; }
$l62 = \unpack('e', \pack('q', ($l29 & (\unpack('q', \pack('e', $l67))[1]))))[1];
B5748:
namespace\__storeF64($l19, $l62);
$l19 = ($l66 + $l5) & 0xFFFFFFFF;
$l67 = (namespace\__loadF64($l19));
if (((((int)(($l67 > $l72))) === 0))) { goto B5765; }
$l72 = $l67;
goto B5764;
B5765:
if ((($l67 != $l72))) { goto B5764; }
$l72 = \unpack('e', \pack('q', ($l29 & (\unpack('q', \pack('e', $l67))[1]))))[1];
B5764:
namespace\__storeF64($l19, $l72);
B5734:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l25 = ($l25 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B1536:
namespace\f48(199775997, 1403);
namespace\__trap();
B1535:
namespace\f48(199775997, 1433);
namespace\__trap();
B214:
F990::run($l56, $l55, $l54);
if (($l24)) { goto B5794; }
if ((($l76 === 0))) { goto B5794; }
$l6 = (\is_int($v64 = $l76 + 1) ? $v64 : namespace\__add64($l76, 1));
if ((($l6 === 0))) { goto B212; }
$l67 = $l67 + ($l23 * (namespace\__u64tof($l6)));
B5794:
$l62 = 0.0;
$l73 = $l72 - $l73;
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B5805; }
$l62 = $l73;
if ((($l73 != (0.0)))) { goto B5805; }
$l62 = 0.0;
B5805:
$l67 = (F991::run(1, $l17, $l67, $l62, $l8, ($l14 + 2016) & 0xFFFFFFFF, ($l14 + 1984) & 0xFFFFFFFF));
if (((($l12 & 255) !== 1))) { goto B5816; }
$l62 = 0.0;
$l73 = $l13 - $l64;
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B5820; }
$l62 = $l73;
if ((($l73 != (0.0)))) { goto B5820; }
$l62 = 0.0;
B5820:
if ((($l67 > $l62))) { goto B5816; }
if ((($l67 == $l62))) { goto B5831; }
$l67 = $l62;
goto B5816;
B5831:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B5816:
namespace\__zero24($l14 + 1960);
namespace\__storeI64($l14 + 1952, 0);
if ((($l34 !== 0))) { goto B5844; }
$l62 = 0.0;
$l64 = $l64 + $l67;
$l67 = $l64 + (0.0);
namespace\__storeF64($l14 + 1952, $l67);
goto B5843;
B5844:
F951::run($l1, $l2, $l32, $l34, 0, $l72, $l8, ($l14 + 5496) & 0xFFFFFFFF, ($l14 + 1952) & 0xFFFFFFFF, ($l14 + 1960) & 0xFFFFFFFF);
$l64 = $l64 + $l67;
$l62 = (namespace\__loadF64($l14 + 1952));
namespace\__storeF64($l14 + 1952, $l64 + $l62);
F951::run($l1, $l2, $l32, $l34, 1, $l72, $l8, ($l14 + 5496) & 0xFFFFFFFF, ($l14 + 1952) & 0xFFFFFFFF, ($l14 + 1960) & 0xFFFFFFFF);
$l67 = (namespace\__loadF64($l14 + 1952));
B5843:
namespace\__storeI64($l66 + 24, (namespace\__loadI64($l14 + 2040)));
namespace\__storeI64($l66 + 16, (namespace\__loadI64($l14 + 2032)));
namespace\__storeI64($l66 + 8, (namespace\__loadI64($l14 + 2024)));
namespace\__storeI64($l66, (namespace\__loadI64($l14 + 2016)));
namespace\__storeI64($l65, (namespace\__loadI64($l14 + 1984)));
namespace\__storeI64($l65 + 8, (namespace\__loadI64($l14 + 1992)));
namespace\__storeI64($l65 + 16, (namespace\__loadI64($l14 + 2000)));
namespace\__storeI64($l65 + 24, (namespace\__loadI64($l14 + 2008)));
namespace\__storeI64($l14 + 824, (namespace\__loadI64($l14 + 5520)));
namespace\__storeI64($l14 + 832, (namespace\__loadI64($l14 + 5528)));
namespace\__storeI64($l14 + 840, (namespace\__loadI64($l14 + 5536)));
namespace\__storeI64($l14 + 848, (namespace\__loadI64($l14 + 5544)));
$l9 = (F140::run(($l1 + 3024) & 0xFFFFFFFF, ($l14 + 824) & 0xFFFFFFFF));
namespace\__storeI64($l14 + 800, 0);
namespace\__storeI64($l14 + 792, 0);
namespace\__storeF64($l14 + 816, $l67);
namespace\__storeF64($l14 + 808, $l72);
F141::run(($l14 + 1840) & 0xFFFFFFFF, 6, ($l14 + 792) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1960) & 0xFFFFFFFF);
if ((($l35 === 0))) { goto B5893; }
namespace\f80($l32);
B5893:
if ((($l34 === 0))) { goto B5898; }
$l6 = (F143::run(($l14 + 1840) & 0xFFFFFFFF, ($l1 + 4352) & 0xFFFFFFFF));
$l20 = (namespace\__loadI64($l1 + 4360));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B211; }
$l9 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B5909; }
namespace\__store24($l14 + 5672, 0, $l20, $l9);
namespace\f144(($l14 + 5672) & 0xFFFFFFFF, $l20, $l20, 399551995);
$l9 = (namespace\__loadI32($l14 + 5672));
$l20 = (namespace\__loadI64($l14 + 5680));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l14 + 5688)), $l20, $l9);
B5909:
$l9 = ($l9 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 184, $l64);
namespace\__storeF64($l9 + 176, $l72);
namespace\__storeF64($l9 + 168, $l62);
namespace\__storeI64($l9 + 160, 0);
namespace\__storeI328($l9 + 152, 1);
B5898:
if ((($l3 === 4294967295))) { goto B5935; }
F905::run($l1, ($l14 + 1840) & 0xFFFFFFFF, $l3, ($l14 + 5496) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l14 + 5512)) < 1))) { goto B5939; }
namespace\f64(($l14 + 5496) & 0xFFFFFFFF);
B5939:
F999::run($l1, $l2, ($l14 + 1840) & 0xFFFFFFFF);
$l9 = ($l14 + 1840) & 0xFFFFFFFF;
goto B213;
B5935:
$l9 = ($l14 + 1840) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14 + 5512)) < 1))) { goto B213; }
namespace\f64(($l14 + 5496) & 0xFFFFFFFF);
B213:
namespace\__copy($__bloodpdfEngineM, $l0, $l9, 112);
$__bloodpdfEngineG0 = ($l14 + 5696) & 0xFFFFFFFF;
return;
B212:
namespace\f45(199775997, 450);
namespace\__trap();
B211:
namespace\f48(199775997, 562);
namespace\__trap();
}
}
