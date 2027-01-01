<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F937 {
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
$l61 = 0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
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
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0.0;
$l93 = 0;
$l94 = 0.0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0;
$l114 = 0;
$l115 = 0;
$l14 = ($__bloodpdfEngineG0 - 5632) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
namespace\__fill($__bloodpdfEngineM, ($l14 + 2008) & 0xFFFFFFFF, 0, 232);
$t0 = namespace\__loadI64($l1 + 736);
$l16 = $l4;
if ((!(($l16 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B109; }
$l17 = ((namespace\__loadI32($l1 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l3 === 4294967295))) { goto B116; }
if (((((namespace\__loadI328U($l1 + 4699)) & 1) === 0))) { goto B116; }
$l15 = (int)(((namespace\__loadI328U($l17 + 3036)) < 2));
B116:
$l18 = (namespace\__loadI328U((($l17 + 1464) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U($l17 + 3084));
namespace\__storeI328($l1 + 4699, 0);
F143::run(($l14 + 5520) & 0xFFFFFFFF, $l17, $l7);
F144::run(($l14 + 5488) & 0xFFFFFFFF, $l17);
F551::run(($l14 + 5456) & 0xFFFFFFFF, $l17, $l7);
if ((($l3 === 4294967295))) { goto B133; }
F938::run(($l14 + 408) & 0xFFFFFFFF, ($l1 + 2496) & 0xFFFFFFFF, $l3, $l9);
namespace\__storeI64($l14 + 1032, (namespace\__loadI64($l14 + 424)));
namespace\__storeI64($l14 + 1024, (namespace\__loadI64($l14 + 416)));
namespace\__storeI64($l14 + 1016, (namespace\__loadI64($l14 + 408)));
goto B107;
B133:
$l20 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l14 + 1032, $l20);
namespace\__storeI64($l14 + 1024, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l14 + 1016, (namespace\__loadI64($l9)));
if ((($l20 > 0))) { goto B108; }
if ((($l20 === -5764607523034234880))) { goto B108; }
goto B107;
B109:
namespace\f48(199775997, 2);
namespace\__trap();
B108:
namespace\f73(($l14 + 1016) & 0xFFFFFFFF);
B107:
namespace\__storeI64($l14 + 5448, (namespace\__loadI64($l14 + 1032)));
namespace\__storeI64($l14 + 5440, (namespace\__loadI64($l14 + 1024)));
namespace\__storeI64($l14 + 5432, (namespace\__loadI64($l14 + 1016)));
$l21 = 0;
if (($l10 & 255)) { goto B170; }
$l21 = (int)(((namespace\__loadI328U((($l17 + 1464) & 0xFFFFFFFF))) === 0));
B170:
$l22 = 0.0;
$l23 = 0.0;
$l24 = (namespace\__loadI328U($l17 + 3079));
if (($l24)) { goto B178; }
$l23 = (namespace\__loadF64($l17 + 2912));
$l22 = (namespace\__loadF64($l17 + 2904));
B178:
$l9 = ($l17 + 1632) & 0xFFFFFFFF;
$l25 = ($l17 + 1680) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l17 + 3080)))) { goto B191; }
$l26 = 0;
goto B190;
B191:
$l26 = (int)(((namespace\__loadI328U((($l17 + 1464) & 0xFFFFFFFF))) !== 0));
B190:
$l27 = (namespace\__loadI328U($l9));
$l28 = (namespace\__loadI328U($l25));
F566::run(($l14 + 5416) & 0xFFFFFFFF, ($l17 + 2696) & 0xFFFFFFFF);
F566::run(($l14 + 5400) & 0xFFFFFFFF, ($l17 + 2728) & 0xFFFFFFFF);
F566::run(($l14 + 5384) & 0xFFFFFFFF, ($l17 + 2744) & 0xFFFFFFFF);
F566::run(($l14 + 5368) & 0xFFFFFFFF, ($l17 + 2712) & 0xFFFFFFFF);
F939::run(($l14 + 392) & 0xFFFFFFFF, $l1, $l3, 1);
$l20 = (namespace\__loadI64($l14 + 392));
if (((($l20 & 255) !== 1))) { goto B216; }
$l20 = (($l20 >> 32) & 4294967295);
$t34 = namespace\__loadI64($l1 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B215; }
$t36 = namespace\__loadI32($l1 + 728);
namespace\__copy($__bloodpdfEngineM, ($l14 + 2240) & 0xFFFFFFFF, ($t36 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F136::run(($l14 + 2240) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l14 + 4632));
$l20 = (namespace\__loadI64($l14 + 4680));
if (((((int)((($l29 | $l20) === 0))) === 0))) { goto B229; }
$l20 = 0;
if ((((namespace\__loadI64($l14 + 4656)) === 0))) { goto B228; }
B229:
$t42 = namespace\__loadI32($l14 + 4624);
$t43 = namespace\__loadI32($l14 + 4672);
$t44 = namespace\__loadI32($l14 + 4648);
$l30 = (namespace\__loadI64($l14 + 4656));
$t46 = namespace\__loadI32($l1 + 4628);
F940::run($l1, (($l29 === 0)) ? 1299392 : $t42, $l29, (($l20 === 0)) ? 1299392 : $t43, $l20, (($l30 === 0)) ? 1299392 : $t44, $l30, $t46);
B228:
namespace\f854(($l14 + 2240) & 0xFFFFFFFF);
B216:
$l31 = ($l17 + 1448) & 0xFFFFFFFF;
F941::run(($l14 + 2008) & 0xFFFFFFFF, $l1, $l3, $l5, $l6);
$l32 = (namespace\__loadI32($l14 + 2008));
$l33 = 0;
namespace\__storeI64($l14 + 2008, 0);
$l34 = (namespace\__loadI64($l14 + 2016));
namespace\__storeI64($l14 + 2016, 0);
$l35 = (namespace\__loadI64($l14 + 2024));
namespace\__storeI64($l14 + 2024, 0);
$l36 = (namespace\__loadI32($l14 + 2032));
namespace\__storeI64($l14 + 2032, 0);
$l37 = (namespace\__loadI64($l14 + 2040));
namespace\__storeI64($l14 + 2040, 0);
$l38 = (namespace\__loadI64($l14 + 2048));
namespace\__storeI64($l14 + 2048, 0);
$l39 = (namespace\__loadI64($l14 + 2072));
namespace\__storeI64($l14 + 2072, 0);
$l40 = (namespace\__loadI64($l14 + 2064));
namespace\__storeI64($l14 + 2064, 0);
$l41 = (namespace\__loadI32($l14 + 2056));
namespace\__storeI64($l14 + 2056, 0);
$l42 = (namespace\__loadI32($l14 + 2080));
namespace\__storeI64($l14 + 2080, 0);
$l43 = (namespace\__loadI64($l14 + 2088));
$l44 = (namespace\__loadI64($l14 + 2096));
namespace\__storeI64($l14 + 2096, 0);
namespace\__storeI64($l14 + 2088, 0);
$l45 = (namespace\__loadI64($l14 + 2120));
$l46 = (namespace\__loadI64($l14 + 2112));
$l47 = (namespace\__loadI32($l14 + 2104));
namespace\__zero24($l14 + 2104);
$l48 = (namespace\__loadI64($l14 + 2144));
$l49 = (namespace\__loadI64($l14 + 2136));
$l50 = (namespace\__loadI32($l14 + 2128));
namespace\__zero24($l14 + 2128);
$l51 = (namespace\__loadI64($l14 + 2168));
$l52 = (namespace\__loadI64($l14 + 2160));
$l53 = (namespace\__loadI32($l14 + 2152));
namespace\__zero24($l14 + 2152);
$l54 = (namespace\__loadI64($l14 + 2192));
$l55 = (namespace\__loadI64($l14 + 2184));
$l56 = (namespace\__loadI32($l14 + 2176));
$l57 = (namespace\__loadI328U($l14 + 2232));
namespace\__zero24($l14 + 2176);
$l58 = (namespace\__loadI64($l14 + 2216));
$l59 = (namespace\__loadI64($l14 + 2208));
$l60 = (namespace\__loadI32($l14 + 2200));
namespace\__zero24($l14 + 2200);
$l61 = (namespace\__loadI64($l14 + 2224));
if ((($l61 !== 0))) { goto B214; }
if ((($l58 === 0))) { goto B341; }
namespace\f85($l60);
B341:
if ((($l51 === 0))) { goto B346; }
namespace\f85($l53);
B346:
if ((($l48 === 0))) { goto B351; }
namespace\f85($l50);
B351:
if ((($l45 === 0))) { goto B356; }
namespace\f85($l47);
B356:
if ((($l44 === 0))) { goto B361; }
namespace\f85($l42);
B361:
if ((($l39 === 0))) { goto B366; }
namespace\f85($l41);
B366:
if ((($l38 === 0))) { goto B371; }
namespace\f85($l36);
B371:
if ((($l24 === 0))) { goto B377; }
namespace\__zero24($l14 + 1984);
namespace\__storeI64($l14 + 1976, 0);
$t85 = namespace\__loadF64($l14 + 5416);
$t86 = namespace\__loadI328U($l14 + 5428);
$l62 = (F942::run($t85, $t86)) * (0.5);
$t88 = namespace\__loadF64($l14 + 5368);
$t89 = namespace\__loadI328U($l14 + 5380);
$l63 = (F942::run($t88, $t89)) * (0.5);
$t91 = namespace\__loadF64($l14 + 5400);
$t92 = namespace\__loadI328U($l14 + 5412);
$l64 = (F942::run($t91, $t92)) * (0.5);
$t94 = namespace\__loadF64($l14 + 5384);
$t95 = namespace\__loadI328U($l14 + 5396);
$l65 = (F942::run($t94, $t95)) * (0.5);
goto B376;
B377:
namespace\__storeI64($l14 + 2000, (namespace\__loadI64($l14 + 5544)));
namespace\__storeI64($l14 + 1992, (namespace\__loadI64($l14 + 5536)));
namespace\__storeI64($l14 + 1984, (namespace\__loadI64($l14 + 5528)));
namespace\__storeI64($l14 + 1976, (namespace\__loadI64($l14 + 5520)));
$l65 = (namespace\__loadF64($l14 + 5512));
$l64 = (namespace\__loadF64($l14 + 5504));
$l63 = (namespace\__loadF64($l14 + 5496));
$l62 = (namespace\__loadF64($l14 + 5488));
B376:
$l66 = ($l14 + 904) & 0xFFFFFFFF;
$l36 = ((($l14 + 840) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
namespace\__storeF64($l14 + 1968, $l65);
namespace\__storeF64($l14 + 1960, $l64);
namespace\__storeF64($l14 + 1952, $l63);
namespace\__storeF64($l14 + 1944, $l62);
$l67 = 0.0;
$l6 = 0;
$l68 = (namespace\__loadF64($l14 + 1992));
$l69 = (namespace\__loadF64($l14 + 1976));
$l70 = (namespace\__loadF64($l14 + 1984));
$l71 = (namespace\__loadF64($l14 + 2000));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l32 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === $l6))) { goto B438; }
$t110 = namespace\__loadI32($l9);
F943::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, $t110, 0);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l72 = (namespace\__loadF64($l14 + 480));
if ((($l67 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
break;
}
$l67 = (($l67 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1]) : $l72;
continue 1;
B438:
break;
}
$l73 = $l63 + ($l65 + ($l71 + $l70));
if (((($l10 & 255) !== 1))) { goto B462; }
$l72 = 0.0;
$l63 = $l11 - $l73;
if (((((int)(($l63 >= (0.0)))) === 0))) { goto B461; }
$l72 = $l63;
if ((($l63 != (0.0)))) { goto B461; }
$l72 = 0.0;
goto B461;
B462:
namespace\f552(($l14 + 32) & 0xFFFFFFFF, $l31, $l7);
if ((((namespace\__loadI64($l14 + 32)) !== 1))) { goto B476; }
$t119 = namespace\__loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t120 = namespace\__loadI64($l14 + 40);
$t121 = F553::run($t119, \unpack('e', \pack('q', $t120))[1], $l70, $l71, $l63, $l65);
$l72 = (F554::run($l17, $t121, $l7, $l70, $l71, $l63, $l65));
goto B461;
B476:
$l72 = (F554::run($l17, 0.0, $l7, $l70, $l71, $l63, $l65));
B461:
$l63 = $l69 + $l68;
$l72 = $l73 + $l72;
if ((($l72 > $l67))) { goto B491; }
if ((($l67 != $l67))) { goto B491; }
if ((($l72 == $l67))) { goto B497; }
$l72 = $l67;
goto B491;
B497:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B491:
$l67 = $l62 + $l63;
if (($l10 & 255)) { goto B506; }
F555::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l72, ($l14 + 5456) & 0xFFFFFFFF);
B506:
$l65 = $l64 + $l67;
$l41 = ($l56 + 37) & 0xFFFFFFFF;
$l20 = 0;
$l61 = 0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l41 + (namespace\__mul32((($l20 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l5;
if ((($l55 === $l20))) { goto B213; }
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
if ((($l30 === $l6))) { goto B542; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l18 = (namespace\__loadI32($l25));
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 32) & 0xFFFFFFFF;
$l9 = $l19;
if (((namespace\__loadI328U($l5)))) { continue 1; }
break;
}
$l5 = (namespace\__loadI32((((($l18 + $l19) & 0xFFFFFFFF) + 4294967236) & 0xFFFFFFFF) + 24));
if ((($l5 !== 4294967295))) { goto B560; }
$l63 = 0.0;
goto B539;
B560:
$l9 = 0;
$t139 = namespace\__loadI64($l1 + 2432);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t139 ^ \PHP_INT_MIN)))) { goto B569; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B569:
$t143 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t143 ^ \PHP_INT_MIN)))) { goto B541; }
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f552(($l14 + 16) & 0xFFFFFFFF, ($l9 + 1472) & 0xFFFFFFFF, $l8);
$l11 = 0.0;
if ((((namespace\__loadI64($l14 + 16)) !== 1))) { goto B584; }
$t148 = namespace\__loadI64($l14 + 24);
$l11 = \unpack('e', \pack('q', $t148))[1];
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B588; }
if ((($l11 != (0.0)))) { goto B584; }
B588:
$l11 = 0.0;
B584:
namespace\f552($l14, ($l9 + 1544) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l14)) !== 1))) { goto B540; }
$l30 = (namespace\__loadI64($l14 + 8));
$l63 = \unpack('e', \pack('q', $l30))[1];
if ((($l11 > $l63))) { goto B540; }
if ((($l63 != $l63))) { goto B540; }
if ((($l11 != $l63))) { goto B539; }
$l63 = \unpack('e', \pack('q', ($l30 & (\unpack('q', \pack('e', $l11))[1]))))[1];
goto B539;
B542:
namespace\f48(199775997, 368);
namespace\__trap();
B541:
namespace\f48(199775997, 389);
namespace\__trap();
B540:
$l63 = $l11;
B539:
$l61 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if ((($l61 === 0))) { goto B622; }
$l67 = $l67 + $l63;
continue 1;
B622:
break;
}
break;
}
namespace\f45(199775997, 433);
namespace\__trap();
B215:
namespace\f48(199775997, 134);
namespace\__trap();
B214:
$l74 = ((($l14 + 648) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l75 = ($l14 + 944) & 0xFFFFFFFF;
$l76 = (int)(($l19 === 2));
$l77 = (int)(($l18 === 2));
$l18 = 0;
$l30 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l78 = $l33;
$l66 = $l18;
if ((($l30 === $l55))) { goto B675; }
$l25 = ($l56 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l25 + 8));
$l33 = (\is_int($v64 = $l78 + $l20) ? $v64 : namespace\__add64($l78, $l20));
if (((($l33 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN)))) { goto B674; }
$l9 = (namespace\__loadI328U($l25 + 36));
if ((((namespace\__loadI328U((($l25 + 24) & 0xFFFFFFFF))) === 0))) { goto B691; }
$t164 = namespace\__loadI64($l1 + 736);
$l5 = (namespace\__loadI32((($l25 + 32) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t164 ^ \PHP_INT_MIN)))) { goto B673; }
$l18 = 1;
$l5 = ((namespace\__loadI32($l1 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F944::run($l5)) & 1)) { goto B690; }
if (((namespace\__loadI328U((($l5 + 1488) & 0xFFFFFFFF))))) { goto B690; }
if ((((namespace\f253(($l5 + 1544) & 0xFFFFFFFF, -1.0)) > (0.0)))) { goto B690; }
B691:
$l18 = $l66;
B690:
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l19 = (((int)(($l9 === 8))) & ((int)(((127 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))))) | $l19;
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
if ((($l29 === $l6))) { goto B672; }
$l5 = ($l9 + 32) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l24 === 0))) { continue 1; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l25)) + $l9) & 0xFFFFFFFF)));
if ((($l9 === 4294967295))) { continue 1; }
break;
}
$l5 = 0;
$t181 = namespace\__loadI64($l1 + 2432);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t181 ^ \PHP_INT_MIN)))) { goto B743; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B743:
$t185 = namespace\__loadI64($l1 + 736);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN)))) { goto B671; }
$l18 = (F944::run(((namespace\__loadI32($l1 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) | $l18;
continue 1;
}
break;
}
B675:
$t189 = namespace\__loadI64($l1 + 736);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t189 ^ \PHP_INT_MIN)))) { goto B670; }
$l79 = (namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
if ((($l24 === 0))) { goto B771; }
if ((($l78 === 0))) { goto B771; }
if (($l15 & $l19)) { goto B771; }
F945::run($l75, $l1, (($l55 === 0)) ? 1299392 : $l56, $l55, (($l49 === 0)) ? 1299392 : $l50, $l49, (($l52 === 0)) ? 1299392 : $l53, $l52, $l17, $l61, $l78, (int)((($l79 & 255) !== 0)));
namespace\__storeI328($l14 + 936, 1);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 936) & 0xFFFFFFFF, 80);
goto B770;
B771:
namespace\__storeI328($l14 + 936, 0);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1728) & 0xFFFFFFFF, ($l14 + 936) & 0xFFFFFFFF, 80);
if ((($l24 === 0))) { goto B769; }
B770:
if ((((namespace\__loadI328U($l14 + 1728)) === 0))) { goto B789; }
$l6 = 0;
namespace\f20(($l14 + 368) & 0xFFFFFFFF, $l78, 0, $l61, 0);
$l18 = (int)(((namespace\__loadI64($l14 + 376)) !== 0));
$l73 = 0.0;
$l19 = (namespace\__loadI32($l14 + 1736));
$l20 = (namespace\__loadI64($l14 + 1744));
$l29 = (namespace\__loadI64($l14 + 368));
$l65 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l19 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l9 = ($l19 + (namespace\__mul32(((((\is_int($v64 = $l29 + $l6) ? $v64 : namespace\__add64($l29, $l6))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B809; }
if ((($l20 === $l6))) { goto B669; }
$l72 = (F946::run($l5));
if ((($l65 > $l72))) { goto B816; }
if ((($l72 != $l72))) { goto B816; }
if ((($l65 == $l72))) { goto B823; }
$l65 = $l72;
goto B816;
B823:
$l65 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1];
B816:
if (($l18)) { goto B668; }
if ((!namespace\__ltu64(((\is_int($v64 = $l29 + $l6) ? $v64 : namespace\__add64($l29, $l6))), $l20))) { goto B667; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l72 = (F946::run($l9));
$l25 = ($l9 + 24) & 0xFFFFFFFF;
$l9 = $l25;
if ((($l73 > $l72))) { continue 1; }
$l9 = $l25;
if ((($l72 != $l72))) { continue 1; }
break;
}
$l73 = (($l73 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l72;
continue 1;
B809:
break;
}
$l30 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if ((($l30 === 0))) { goto B666; }
$l9 = $l79 & 255;
$l80 = ($l9) ? 0 : $l61;
$l81 = ($l9) ? $l61 : 0;
$l63 = 0.0;
$l9 = (namespace\__loadI32($l14 + 1760));
$l33 = (namespace\__loadI64($l14 + 1768));
$l6 = 0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (\is_int($v64 = $l30 * $l6) ? $v64 : namespace\__mul64($l30, $l6));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l78 === $l6))) { goto B788; }
namespace\f20(($l14 + 352) & 0xFFFFFFFF, $l6, 0, $l30, 0);
if (($addr = $l14 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B665; }
if (($addr = $l14 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l82 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l29 = (\is_int($v64 = $l82 + $l81) ? $v64 : namespace\__add64($l82, $l81));
if (((($l29 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B664; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B663; }
$l72 = (F946::run(($l9 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l67 > $l72))) { goto B886; }
if ((($l72 != $l72))) { goto B886; }
if ((($l67 == $l72))) { goto B893; }
$l67 = $l72;
goto B886;
B893:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B886:
$l29 = (\is_int($v64 = $l20 + $l80) ? $v64 : namespace\__add64($l20, $l80));
if (((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B662; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B661; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l20 = (\is_int($v64 = $l20 + $l30) ? $v64 : namespace\__add64($l20, $l30));
$l72 = (F946::run(($l9 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l63 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
break;
}
$l63 = (($l63 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l63))[1]))))[1]) : $l72;
continue 1;
}
B789:
$l83 = ($l56 + 8) & 0xFFFFFFFF;
$l18 = 0;
$l30 = 0;
$t232 = namespace\__loadF64($l14 + 5416);
$t233 = namespace\__loadI328U($l14 + 5428);
$l65 = (F942::run($t232, $t233));
$t235 = namespace\__loadF64($l14 + 5400);
$t236 = namespace\__loadI328U($l14 + 5412);
$l73 = (F942::run($t235, $t236));
$t238 = namespace\__loadF64($l14 + 5384);
$t239 = namespace\__loadI328U($l14 + 5396);
$l67 = (F942::run($t238, $t239));
$t241 = namespace\__loadF64($l14 + 5368);
$t242 = namespace\__loadI328U($l14 + 5380);
$l63 = (F942::run($t241, $t242));
$l25 = 1;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l83 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l5;
$l33 = $l30;
if ((($l55 === $l33))) { goto B944; }
$l5 = ($l9 + 40) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$l20 = (namespace\__loadI64($l9));
if ((($l20 === 0))) { continue 1; }
break;
}
$l75 = ($l9 + 4294967288) & 0xFFFFFFFF;
if (($l18 & 1)) { goto B960; }
$l25 = (namespace\__loadI32($l75));
$l29 = (namespace\__loadI64($l25 + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l82 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l9 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l6))) { goto B960; }
if ((($l82 === $l6))) { goto B660; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l18 = (namespace\__loadI32($l25));
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l19;
if (((namespace\__loadI328U($l5)))) { continue 1; }
break;
}
$l9 = 0;
$t255 = namespace\__loadI64($l1 + 2432);
$l5 = (namespace\__loadI32((((($l18 + $l19) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t255 ^ \PHP_INT_MIN)))) { goto B990; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B990:
$t260 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t260 ^ \PHP_INT_MIN)))) { goto B659; }
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t263 = namespace\__loadF64((($l9 + 2696) & 0xFFFFFFFF));
$t264 = namespace\__loadI328U((($l9 + 2708) & 0xFFFFFFFF));
$l72 = (F942::run($t263, $t264));
if ((($l65 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l65 = (($l65 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1]) : $l72;
continue 1;
}
B960:
$l78 = ((($l20 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN))) ? $l20 : 128;
$l75 = (namespace\__loadI32($l75));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l78))) { goto B1023; }
$l18 = 1;
$l25 = 0;
$l6 = $l33;
continue 2;
B1023:
$l82 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l25 = ($l75 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64((($l25 + 8) & 0xFFFFFFFF)));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l9 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 !== $l6))) { goto B1042; }
$l6 = $l82;
continue 3;
B1042:
if ((($l29 === $l6))) { goto B658; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l18 = (namespace\__loadI32($l25));
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
$l19 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l19;
if (((namespace\__loadI328U($l5)) & 1)) { continue 1; }
break;
}
$l9 = 0;
$t276 = namespace\__loadI64($l1 + 2432);
$l5 = ((($l18 + $l19) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l5));
if ((!(($l18 ^ \PHP_INT_MIN) < ($t276 ^ \PHP_INT_MIN)))) { goto B1062; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1062:
$t281 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t281 ^ \PHP_INT_MIN)))) { goto B657; }
$l29 = (namespace\__loadI6416U($l5 + 20));
$l18 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l5 + 4));
if (($l9)) { goto B1080; }
$t287 = namespace\__loadF64($l18 + 2744);
$t288 = namespace\__loadI328U((($l18 + 2756) & 0xFFFFFFFF));
$l72 = (F942::run($t287, $t288));
if ((($l67 > $l72))) { goto B1080; }
if ((($l72 != $l72))) { goto B1080; }
if ((($l67 == $l72))) { goto B1093; }
$l67 = $l72;
goto B1080;
B1093:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B1080:
if ((namespace\__ltu64(((\is_int($v64 = $l29 + $l9) ? $v64 : namespace\__add64($l29, $l9))), $l61))) { continue 1; }
$t294 = namespace\__loadF64($l18 + 2712);
$t295 = namespace\__loadI328U((($l18 + 2724) & 0xFFFFFFFF));
$l72 = (F942::run($t294, $t295));
if ((($l63 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l63 = (($l63 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l63))[1]))))[1]) : $l72;
continue 1;
}
break;
}
B944:
break;
}
if (($l25 & 1)) { goto B788; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B655; }
$l9 = ($l56 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l9 + 8));
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B656; }
$l19 = ((namespace\__loadI32($l9)) + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64((($l19 + 8) & 0xFFFFFFFF)));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l20;
$l9 = ((namespace\__mul32((($l6 & 0xFFFFFFFF)), 28)) + 25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l6))) { goto B788; }
if ((($l29 === $l6))) { goto B654; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l25 = (namespace\__loadI32($l19));
$l5 = ($l25 + $l9) & 0xFFFFFFFF;
$l18 = ($l9 + 28) & 0xFFFFFFFF;
$l9 = $l18;
if (((namespace\__loadI328U($l5)))) { continue 1; }
break;
}
$l9 = 0;
$t310 = namespace\__loadI64($l1 + 2432);
$l5 = (namespace\__loadI32((((($l25 + $l18) & 0xFFFFFFFF) + 4294967243) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t310 ^ \PHP_INT_MIN)))) { goto B1156; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1156:
$t315 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t315 ^ \PHP_INT_MIN)))) { goto B653; }
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t318 = namespace\__loadF64((($l9 + 2728) & 0xFFFFFFFF));
$t319 = namespace\__loadI328U((($l9 + 2740) & 0xFFFFFFFF));
$l72 = (F942::run($t318, $t319));
if ((($l73 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l73 = (($l73 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l72;
continue 1;
}
B788:
$l64 = $l65 * (0.5);
$l70 = $l73 * (0.5);
$l73 = $l67 * (0.5);
$l62 = $l63 * (0.5);
$l63 = 0.0;
$l72 = 0.0;
$l65 = 0.0;
$l67 = 0.0;
goto B768;
B769:
$l67 = (namespace\__loadF64($l14 + 5544));
$l65 = (namespace\__loadF64($l14 + 5536));
$l72 = (namespace\__loadF64($l14 + 5528));
$l63 = (namespace\__loadF64($l14 + 5520));
$l64 = 0.0;
$l70 = 0.0;
$l73 = 0.0;
$l62 = 0.0;
B768:
namespace\__storeF64($l14 + 1696, $l63);
namespace\__storeF64($l14 + 1704, $l72);
namespace\__storeF64($l14 + 1712, $l65);
namespace\__storeF64($l14 + 1720, $l67);
$l71 = (namespace\__loadF64($l14 + 5504));
$l68 = (namespace\__loadF64($l14 + 5488));
$t329 = namespace\__loadF64($l14 + 5496);
$l84 = ($l24) ? $l62 : $t329;
$t330 = namespace\__loadF64($l14 + 5512);
$l85 = ($l24) ? $l73 : $t330;
$l86 = $l84 + ($l85 + ($l67 + $l72));
if (((($l10 & 255) === 1))) { goto B1219; }
namespace\f552(($l14 + 336) & 0xFFFFFFFF, $l31, $l7);
if ((((namespace\__loadI64($l14 + 336)) !== 1))) { goto B1223; }
$t334 = namespace\__loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t335 = namespace\__loadI64($l14 + 344);
$t336 = F553::run($t334, \unpack('e', \pack('q', $t335))[1], $l72, $l67, $l84, $l85);
$t337 = F554::run($l17, $t336, $l7, $l72, $l67, $l84, $l85);
$l11 = $l86 + $t337;
goto B1219;
B1223:
$l11 = 0.0;
$t338 = namespace\__loadF64($l14 + 5480);
$t339 = namespace\__loadF64($l14 + 5464);
$l73 = ($l7 - (($l28 & 255) ? $t338 : (0.0))) - (($l27 & 255) ? $t339 : (0.0));
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B1219; }
$l11 = $l73;
if ((($l73 != (0.0)))) { goto B1219; }
$l11 = 0.0;
B1219:
$l87 = 0.0;
$l83 = 0;
if (($l21)) { goto B1247; }
$l88 = 0.0;
$l89 = 0.0;
goto B650;
B1247:
namespace\f552(($l14 + 320) & 0xFFFFFFFF, ($l17 + 1496) & 0xFFFFFFFF, $l7);
$l88 = 0.0;
$l89 = 0.0;
if ((((namespace\__loadI64($l14 + 320)) === 1))) { goto B652; }
goto B651;
B674:
namespace\f45(199775997, 613);
namespace\__trap();
B673:
namespace\f48(199775997, 638);
namespace\__trap();
B672:
namespace\f48(199775997, 676);
namespace\__trap();
B671:
namespace\f48(199775997, 695);
namespace\__trap();
B670:
namespace\f48(199775997, 718);
namespace\__trap();
B669:
namespace\f48(199775997, 785);
namespace\__trap();
B668:
namespace\f45(199775997, 799);
namespace\__trap();
B667:
namespace\f48(199775997, 794);
namespace\__trap();
B666:
namespace\f45(199775997, 804);
namespace\__trap();
B665:
namespace\f45(199775997, 831);
namespace\__trap();
B664:
namespace\f45(199775997, 830);
namespace\__trap();
B663:
namespace\f48(199775997, 826);
namespace\__trap();
B662:
namespace\f45(199775997, 843);
namespace\__trap();
B661:
namespace\f48(199775997, 839);
namespace\__trap();
B660:
namespace\f48(199775997, 920);
namespace\__trap();
B659:
namespace\f48(199775997, 944);
namespace\__trap();
B658:
namespace\f48(199775997, 975);
namespace\__trap();
B657:
namespace\f48(199775997, 994);
namespace\__trap();
B656:
namespace\f45(199775997, 1042);
namespace\__trap();
B655:
namespace\f48(199775997, 1037);
namespace\__trap();
B654:
namespace\f48(199775997, 1055);
namespace\__trap();
B653:
namespace\f48(199775997, 1079);
namespace\__trap();
B652:
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if (((((int)(($l6 === 0))) === 0))) { goto B1328; }
namespace\f45(199775997, 1237);
namespace\__trap();
B1328:
$l89 = 0.0;
$t346 = namespace\__loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t347 = namespace\__loadI64($l14 + 328);
$l73 = (F553::run($t346, \unpack('e', \pack('q', $t347))[1], $l72, $l67, $l84, $l85)) - ($l22 * (namespace\__u64tof($l6)));
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B651; }
$l89 = $l73;
if ((($l73 != (0.0)))) { goto B651; }
$l89 = 0.0;
B651:
namespace\f552(($l14 + 304) & 0xFFFFFFFF, ($l17 + 1520) & 0xFFFFFFFF, $l7);
if ((((namespace\__loadI64($l14 + 304)) !== 1))) { goto B650; }
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if ((($l6 === 0))) { goto B649; }
$l88 = 0.0;
$t354 = namespace\__loadI328U((($l17 + 3037) & 0xFFFFFFFF));
$t355 = namespace\__loadI64($l14 + 312);
$l72 = (F553::run($t354, \unpack('e', \pack('q', $t355))[1], $l72, $l67, $l84, $l85)) - ($l22 * (namespace\__u64tof($l6)));
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B1355; }
$l88 = $l72;
if ((($l72 != (0.0)))) { goto B1355; }
$l88 = 0.0;
B1355:
$l83 = 1;
if (((((int)(($l89 > $l88))) === 0))) { goto B1368; }
$l88 = $l89;
goto B650;
B1368:
if ((($l89 != $l88))) { goto B650; }
$l88 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1];
B650:
$l72 = $l11 - $l86;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B1378; }
$l87 = $l72;
if ((($l72 != (0.0)))) { goto B1378; }
$l87 = 0.0;
B1378:
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if ((($l6 === 0))) { goto B648; }
$l90 = ($l24) ? $l64 : $l68;
$l63 = $l63 + $l65;
$l67 = 10.0;
$l72 = $l87 - ($l22 * (namespace\__u64tof($l6)));
if ((($l72 < (10.0)))) { goto B1393; }
if ((($l72 != $l72))) { goto B1393; }
$l67 = $l72;
if ((($l72 != (10.0)))) { goto B1393; }
$l67 = 10.0;
B1393:
$l9 = $l57 | $l66;
$l91 = ($l24) ? $l70 : $l71;
$l72 = $l90 + $l63;
if ((($l83 === 0))) { goto B647; }
if ((($l67 < $l88))) { goto B647; }
if ((($l88 != $l88))) { goto B647; }
$l92 = $l88;
if ((($l67 != $l88))) { goto B646; }
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) | (\unpack('q', \pack('e', $l67))[1]))))[1];
goto B646;
B649:
namespace\f45(199775997, 1263);
namespace\__trap();
B648:
namespace\f45(199775997, 1286);
namespace\__trap();
B647:
$l92 = $l67;
B646:
$l93 = $l24 & $l9;
$l94 = $l91 + $l72;
$l65 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l32 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l34 === $l6))) { goto B1434; }
$t372 = namespace\__loadI32($l9);
F943::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, $t372, 0);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l72 = (namespace\__loadF64($l14 + 480));
if ((($l65 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
break;
}
$l65 = (($l65 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1]) : $l72;
continue 1;
B1434:
break;
}
$l72 = 0.0;
$l67 = ($l65 - $l86) - ($l22 * (namespace\__u64tof(((\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1))))));
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B1457; }
$l72 = $l67;
if ((($l67 != (0.0)))) { goto B1457; }
$l72 = 0.0;
B1457:
if ((($l89 > $l72))) { goto B1466; }
if ((($l89 == $l72))) { goto B1469; }
$l89 = $l72;
goto B1466;
B1469:
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1];
B1466:
$l19 = ((F271::run($l61, 16, 399551995)) & 0xFFFFFFFF);
$l25 = 0;
$l9 = ((($l61 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l5 = (int)(($l9 === 0));
if (($l5)) { goto B1480; }
namespace\__fill($__bloodpdfEngineM, $l19, 0, $l9);
B1480:
namespace\__store24($l14 + 1672, $l61, $l61, $l19);
$l31 = ((F271::run($l61, 16, 399551995)) & 0xFFFFFFFF);
if (($l5)) { goto B1493; }
namespace\__fill($__bloodpdfEngineM, $l31, 0, $l9);
B1493:
$l6 = (namespace\f272($l61, 8, 399551995));
namespace\__storeI64($l14 + 1640, $l61);
namespace\__storeI64($l14 + 1632, $l61);
namespace\__storeI32($l14 + 1628, 0);
$l66 = ($l6 & 0xFFFFFFFF);
namespace\__storeI32($l14 + 1624, $l66);
$l6 = (namespace\f272($l61, 8, 399551995));
namespace\__storeI64($l14 + 1616, $l61);
namespace\__storeI64($l14 + 1608, $l61);
namespace\__storeI32($l14 + 1604, 0);
$l17 = ($l6 & 0xFFFFFFFF);
namespace\__storeI32($l14 + 1600, $l17);
$l95 = (namespace\f272($l61, 8, 399551995));
namespace\__storeI64($l14 + 1592, $l61);
namespace\__storeI64($l14 + 1584, $l61);
namespace\__storeI32($l14 + 1580, 0);
$l75 = ($l95 & 0xFFFFFFFF);
namespace\__storeI32($l14 + 1576, $l75);
$l20 = ((($l37 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l37 : $l61;
$l6 = 0;
$l9 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l6))) { goto B1551; }
$l18 = ($l36 + $l9) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l18 + 16) & 0xFFFFFFFF))) === 2))) { goto B1550; }
goto B1528;
B1551:
namespace\__storeI64($l14 + 1664, $l61);
namespace\__storeI64($l14 + 1656, $l61);
namespace\__storeI32($l14 + 1648, $l31);
namespace\__storeI32($l14 + 1652, 0);
namespace\__storeI64($l14 + 1688, $l61);
namespace\__storeI64($l14 + 1680, $l61);
namespace\__storeI32($l14 + 1672, $l19);
namespace\__storeI32($l14 + 1676, 0);
if ((($l39 === 0))) { goto B1568; }
namespace\f85($l41);
B1568:
if ((($l38 === 0))) { goto B1573; }
namespace\f85($l36);
B1573:
$l96 = (int)(($l55 === 0));
$l97 = (($l59 === 0)) ? 1299392 : $l60;
$t392 = namespace\__loadF64($l14 + 5384);
$t393 = namespace\__loadI328U($l14 + 5396);
$t394 = F942::run($t392, $t393);
$t395 = namespace\__loadF64($l14 + 5368);
$t396 = namespace\__loadI328U($l14 + 5380);
$t397 = F942::run($t395, $t396);
F947::run($l1, $l2, ($l96) ? 1299392 : $l56, $l55, $l97, $l59, $l92, $l22, $l24, $l26, $t394, $t397, ($l14 + 1728) & 0xFFFFFFFF, 0, ($l14 + 1672) & 0xFFFFFFFF, ($l14 + 1648) & 0xFFFFFFFF, ($l14 + 1624) & 0xFFFFFFFF, ($l14 + 1600) & 0xFFFFFFFF, ($l14 + 1576) & 0xFFFFFFFF);
$l25 = (namespace\__loadI32($l14 + 1672));
$l29 = (namespace\__loadI64($l14 + 1680));
if ((($l26 === 0))) { goto B1547; }
$l5 = ($l25 + 4294967280) & 0xFFFFFFFF;
$l72 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B1549; }
if ((($l29 === $l6))) { goto B1546; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9)) !== 1))) { continue 1; }
break;
}
$t405 = namespace\__loadF64($l9 + 8);
$l72 = $l72 + $t405;
continue 1;
}
B1550:
$l72 = (namespace\__loadF64((($l18 + 8) & 0xFFFFFFFF)));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B1528; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B1548; }
$l18 = ($l19 + $l25) & 0xFFFFFFFF;
namespace\__storeI64($l18, 1);
namespace\__storeF64((($l18 + 8) & 0xFFFFFFFF), $l72);
goto B1527;
B1549:
if (((((int)(($l72 > (100.0)))) === 0))) { goto B1543; }
$l30 = (namespace\__loadI64($l14 + 1688));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ((($l25 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B1543; }
if ((($l20 === $l6))) { goto B1545; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { continue 1; }
break;
}
$l67 = namespace\__fdiv(((namespace\__loadF64($l5 + 8)) * (100.0)), $l72);
if (((((int)(($l30 === 0))) === 0))) { goto B1655; }
namespace\__store24($l14 + 5608, 0, $l29, $l25);
F948::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
namespace\__storeI32($l14 + 1676, 0);
$l30 = (namespace\__loadI64($l14 + 5624));
namespace\__storeI64($l14 + 1688, $l30);
$l29 = (namespace\__loadI64($l14 + 5616));
namespace\__storeI64($l14 + 1680, $l29);
$l25 = (namespace\__loadI32($l14 + 5608));
namespace\__storeI32($l14 + 1672, $l25);
B1655:
$l9 = ($l25 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 8, $l67);
namespace\__storeI64($l9, 1);
continue 1;
}
B1548:
namespace\f48(199775997, 1377);
namespace\__trap();
B1547:
$l18 = (namespace\__loadI32($l14 + 1676));
$l30 = (namespace\__loadI64($l14 + 1688));
$l6 = 0;
$l72 = 0.0;
goto B1544;
B1546:
namespace\f48(199775997, 1481);
namespace\__trap();
B1545:
namespace\f48(199775997, 1499);
namespace\__trap();
B1544:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : $l6;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = ((($l25 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B1703; }
if ((($l20 === $l6))) { goto B1542; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9)) !== 1))) { continue 1; }
break;
}
$l67 = (100.0) - $l72;
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B1719; }
if ((($l67 != (0.0)))) { goto B1718; }
B1719:
$l67 = 0.0;
B1718:
$l67 = (namespace\f353((namespace\__loadF64($l9 + 8)), 0.0, $l67));
if (((((int)(($l30 === 0))) === 0))) { goto B1731; }
namespace\__storeI64($l14 + 5624, 0);
namespace\__storeI64($l14 + 5616, $l29);
$l18 = 0;
namespace\__storeI32($l14 + 5612, 0);
namespace\__storeI32($l14 + 5608, $l25);
F948::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l30 = (namespace\__loadI64($l14 + 5624));
$l29 = (namespace\__loadI64($l14 + 5616));
$l25 = (namespace\__loadI32($l14 + 5608));
B1731:
$l9 = ($l25 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l9 + 8, $l67);
namespace\__storeI64($l9, 1);
$l72 = $l72 + $l67;
continue 1;
B1703:
break;
}
namespace\__storeI64($l14 + 1688, $l30);
namespace\__storeI32($l14 + 1672, $l25);
namespace\__storeI64($l14 + 1680, $l29);
namespace\__storeI32($l14 + 1676, $l18);
B1543:
$l98 = (namespace\f272($l61, 8, 399551995));
$l41 = ($l98 & 0xFFFFFFFF);
if ((($l26 === 0))) { goto B1763; }
if ((((namespace\__loadI64($l14 + 1616)) === 0))) { goto B1766; }
namespace\f85((namespace\__loadI6432U($l14 + 1600)));
B1766:
$l30 = 0;
if ((((namespace\__loadI64($l14 + 1640)) === 0))) { goto B1531; }
namespace\f85((namespace\__loadI6432U($l14 + 1624)));
goto B1531;
B1763:
if ((($l21 === 0))) { goto B1782; }
$l80 = 0;
$l36 = (namespace\__loadI32($l14 + 1648));
$l30 = (namespace\__loadI64($l14 + 1656));
$l17 = (namespace\__loadI32($l14 + 1600));
$l33 = (namespace\__loadI64($l14 + 1608));
$l18 = (namespace\__loadI32($l14 + 1624));
$l20 = (namespace\__loadI64($l14 + 1632));
$l70 = 0.0;
$l64 = 0.0;
$l62 = 0.0;
$l73 = 0.0;
$l11 = 0.0;
goto B1781;
B1782:
namespace\f85($l95 & 4294967295);
$l36 = (namespace\__loadI32($l14 + 1648));
$l30 = (namespace\__loadI64($l14 + 1656));
$l17 = (namespace\__loadI32($l14 + 1600));
$l33 = (namespace\__loadI64($l14 + 1608));
$l18 = (namespace\__loadI32($l14 + 1624));
$l20 = (namespace\__loadI64($l14 + 1632));
$l69 = $l92;
goto B1532;
B1781:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l81 = ((($l29 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : $l29;
$l78 = ((($l33 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : $l33;
$l82 = ((($l20 ^ \PHP_INT_MIN) < ($l80 ^ \PHP_INT_MIN))) ? $l80 : $l20;
$l19 = ($l80 & 0xFFFFFFFF);
$l9 = ($l19 << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l19 << (4 & 31)) & 0xFFFFFFFF;
$l6 = $l80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B1830; }
if ((($l82 === $l6))) { goto B1541; }
if ((($l78 === $l6))) { goto B1540; }
$l67 = (namespace\__loadF64((($l18 + $l9) & 0xFFFFFFFF)));
$l72 = $l67;
$l66 = ($l17 + $l9) & 0xFFFFFFFF;
$l63 = (namespace\__loadF64($l66));
if ((($l67 > $l63))) { goto B1842; }
$l72 = $l67;
if ((($l63 != $l63))) { goto B1842; }
if ((($l67 == $l63))) { goto B1851; }
$l72 = $l63;
goto B1842;
B1851:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B1842:
namespace\__storeF64($l66, $l72);
if ((($l81 === $l6))) { goto B1539; }
$l66 = ($l25 + $l5) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l66)))) { goto B1865; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1538; }
$l66 = ($l36 + $l5) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l66)) !== 1))) { goto B1863; }
$l72 = $l67;
$l63 = (namespace\__loadF64((($l66 + 8) & 0xFFFFFFFF)));
if ((($l67 > $l63))) { goto B1863; }
$l72 = $l67;
if ((($l63 != $l63))) { goto B1863; }
if ((($l67 == $l63))) { goto B1864; }
$l72 = $l63;
goto B1863;
B1865:
$l80 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l73 = $l73 + $l72;
$l11 = $l11 + $l67;
$l67 = (namespace\__loadF64((($l66 + 8) & 0xFFFFFFFF)));
$l64 = $l64 + $l67;
if (((((int)(($l72 > (0.0)))) === 0))) { continue 2; }
if ((($l67 > (0.001)))) { goto B1862; }
continue 2;
B1864:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B1863:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l62 = $l62 + $l72;
$l73 = $l73 + $l72;
$l11 = $l11 + $l67;
continue 1;
B1862:
break;
}
if ((!(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B1537; }
$t477 = namespace\__loadF64((($l75 + (($l19 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 - $t477;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B1917; }
if ((($l72 != (0.0)))) { goto B1916; }
B1917:
$l72 = 0.0;
B1916:
$l72 = (namespace\__fdiv((100.0), $l67)) * $l72;
if ((($l70 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l70 = (($l70 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1]) : $l72;
continue 1;
B1830:
break;
}
namespace\f85($l95 & 4294967295);
if (((((int)(($l64 > (0.001)))) === 0))) { goto B1533; }
if ((($l64 < (100.0)))) { goto B1942; }
if ((($l64 != (100.0)))) { goto B1941; }
if (((((int)(($l62 > (0.001)))) === 0))) { goto B1536; }
goto B1535;
B1942:
if ((($l62 > (0.001)))) { goto B1940; }
goto B1536;
B1941:
if ((($l62 > (0.001)))) { goto B1535; }
goto B1536;
B1940:
$l72 = $l92;
if ((($l64 >= (99.999)))) { goto B1534; }
$l72 = $l62 * (namespace\__fdiv((100.0), ((100.0) - $l64)));
goto B1534;
B1542:
namespace\f48(199775997, 1521);
namespace\__trap();
B1541:
namespace\f48(199775997, 1816);
namespace\__trap();
B1540:
namespace\f48(199775997, 1822);
namespace\__trap();
B1539:
namespace\f48(199775997, 1833);
namespace\__trap();
B1538:
namespace\f48(199775997, 1839);
namespace\__trap();
B1537:
namespace\f48(199775997, 1886);
namespace\__trap();
B1536:
$l72 = 0.0;
goto B1534;
B1535:
$l72 = $l92;
B1534:
if ((($l72 > $l70))) { goto B1988; }
if ((($l70 != $l70))) { goto B1988; }
if ((($l72 == $l70))) { goto B1993; }
$l72 = $l70;
goto B1988;
B1993:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B1988:
if ((($l73 > $l72))) { goto B1533; }
if ((($l72 != $l72))) { goto B1533; }
if ((($l73 == $l72))) { goto B2005; }
$l73 = $l72;
goto B1533;
B2005:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B1533:
$l72 = $l11;
if ((($l11 > $l73))) { goto B2014; }
$l72 = $l11;
if ((($l73 != $l73))) { goto B2014; }
if ((($l11 == $l73))) { goto B2020; }
$l72 = $l73;
goto B2014;
B2020:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
B2014:
$l69 = (namespace\f353($l92, $l11, $l72));
if ((($l89 > $l69))) { goto B2028; }
if ((($l69 != $l69))) { goto B2028; }
if ((($l89 != $l69))) { goto B1532; }
$l69 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l69))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1];
goto B1532;
B2028:
$l69 = $l89;
B1532:
$l80 = (namespace\f272($l61, 8, 399551995));
$l66 = ($l80 & 0xFFFFFFFF);
$l40 = (namespace\f272($l61, 8, 399551995));
$l99 = ($l40 & 0xFFFFFFFF);
$l68 = 0.0;
$l81 = 0;
$l5 = 0;
$l9 = 0;
$l6 = 0;
$l78 = 0;
$l82 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l71 = 0.0;
$l11 = 0.0;
$l64 = 0.0;
$l62 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B2073; }
if ((($l20 === $l6))) { goto B2070; }
if ((($l33 === $l6))) { goto B2071; }
$l67 = (namespace\__loadF64((($l18 + $l9) & 0xFFFFFFFF)));
$l72 = $l67;
$l19 = ($l17 + $l9) & 0xFFFFFFFF;
$l63 = (namespace\__loadF64($l19));
if ((($l67 > $l63))) { goto B2083; }
$l72 = $l67;
if ((($l63 != $l63))) { goto B2083; }
if ((($l67 == $l63))) { goto B2092; }
$l72 = $l63;
goto B2083;
B2092:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B2083:
namespace\__storeF64($l19, $l72);
if ((($l29 === $l6))) { goto B2072; }
$l19 = ($l25 + $l5) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19)) !== 1))) { goto B2103; }
$l72 = $l67;
$t515 = namespace\__loadF64((($l19 + 8) & 0xFFFFFFFF));
$l63 = $l69 * (namespace\__fdiv($t515, (100.0)));
if ((($l67 > $l63))) { goto B2109; }
$l72 = $l67;
if ((($l63 != $l63))) { goto B2109; }
if ((($l67 == $l63))) { goto B2117; }
$l72 = $l63;
goto B2109;
B2117:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B2109:
namespace\__storeF64((($l66 + $l9) & 0xFFFFFFFF), $l72);
$l68 = $l68 + $l72;
$l82 = (\is_int($v64 = $l82 + 1) ? $v64 : namespace\__add64($l82, 1));
$l71 = $l71 + ($l72 - $l67);
$l63 = $l72;
$l70 = $l72;
goto B2066;
B2103:
if (((($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2133; }
namespace\f48(199775997, 2060);
namespace\__trap();
B2133:
$l19 = ($l36 + $l5) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19)) === 1))) { goto B2068; }
$l101 = $l101 + $l72;
$l81 = (\is_int($v64 = $l81 + 1) ? $v64 : namespace\__add64($l81, 1));
$l102 = $l102 + ($l72 - $l67);
$l63 = $l67;
goto B2067;
B2073:
if (($l21)) { goto B2150; }
$l72 = $l73;
if ((($l73 > $l89))) { goto B2154; }
$l72 = $l73;
if ((($l89 != $l89))) { goto B2154; }
if ((($l73 == $l89))) { goto B2160; }
$l72 = $l89;
goto B2154;
B2160:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2154:
if ((($l92 > $l72))) { goto B2149; }
if ((($l72 != $l72))) { goto B2149; }
if ((($l92 == $l72))) { goto B2172; }
$l92 = $l72;
goto B2149;
B2172:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
goto B2149;
B2150:
$l72 = $l73;
if ((($l73 > $l11))) { goto B2182; }
$l72 = $l73;
if ((($l11 != $l11))) { goto B2182; }
$l72 = $l11;
if ((($l73 != $l11))) { goto B2182; }
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2182:
$l72 = (namespace\f353($l69, $l73, $l72));
if ((($l83 === 0))) { goto B2195; }
$l67 = $l73;
if ((($l73 > $l88))) { goto B2199; }
$l67 = $l73;
if ((($l88 != $l88))) { goto B2199; }
if ((($l73 == $l88))) { goto B2205; }
$l67 = $l88;
goto B2199;
B2205:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2199:
if ((($l72 < $l67))) { goto B2195; }
if ((($l67 != $l67))) { goto B2195; }
if ((($l72 == $l67))) { goto B2217; }
$l72 = $l67;
goto B2195;
B2217:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) | (\unpack('q', \pack('e', $l72))[1]))))[1];
B2195:
$l92 = $l73;
if ((($l73 > $l89))) { goto B2226; }
$l92 = $l73;
if ((($l89 != $l89))) { goto B2226; }
if ((($l73 == $l89))) { goto B2232; }
$l92 = $l89;
goto B2226;
B2232:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2226:
if ((($l92 > $l72))) { goto B2149; }
if ((($l72 != $l72))) { goto B2149; }
if ((($l92 == $l72))) { goto B2244; }
$l92 = $l72;
goto B2149;
B2244:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B2149:
if (((((int)(($l92 <= ($l73 + (0.001))))) === 0))) { goto B2252; }
namespace\f85($l40 & 4294967295);
namespace\f85($l80 & 4294967295);
if ((((namespace\__loadI64($l14 + 1616)) === 0))) { goto B2257; }
namespace\f85($l17);
B2257:
if ((((namespace\__loadI64($l14 + 1664)) === 0))) { goto B2263; }
namespace\f85($l36);
B2263:
if ((((namespace\__loadI64($l14 + 1688)) === 0))) { goto B2069; }
namespace\f85($l25);
goto B2069;
B2252:
$l5 = 0;
$l75 = (int)(($l92 <= ($l62 + (0.001))));
if ((($l75 === 0))) { goto B2277; }
$l104 = 1;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l9 = 0;
goto B2276;
B2277:
if (((((int)(($l92 <= ($l64 + (0.001))))) === 0))) { goto B2289; }
$l106 = 1;
$l105 = 0;
$l71 = $l103;
$l107 = 0;
$l108 = 0;
$l104 = 1;
$l9 = 1;
$l73 = $l62;
$l82 = $l78;
goto B2276;
B2289:
$l108 = 1;
if (((((int)(($l92 <= ($l11 + (0.001))))) === 0))) { goto B2304; }
$l9 = 2;
$l105 = 0;
$l71 = $l102;
$l106 = 0;
$l107 = 0;
$l104 = 1;
$l73 = $l64;
$l82 = $l81;
goto B2276;
B2304:
$l106 = 0;
if ((($l81 === 0))) { goto B2318; }
$l9 = 3;
$l105 = 0;
$l71 = $l101;
$l107 = 0;
$l104 = 0;
$l73 = $l11;
$l82 = $l81;
goto B2276;
B2318:
if ((($l78 === 0))) { goto B2330; }
$l9 = 4;
$l107 = 1;
$l105 = 0;
$l71 = $l100;
$l108 = 1;
$l104 = 0;
$l73 = $l11;
$l82 = $l78;
goto B2276;
B2330:
$l9 = 5;
$l105 = 1;
$l71 = $l68;
$l107 = 0;
$l108 = 1;
$l104 = 0;
$l73 = $l11;
B2276:
$l11 = $l92 - $l73;
$l73 = (($l82 === 0)) ? (0.0) : (namespace\__fdiv($l11, (namespace\__u64tof($l82))));
$l6 = 0;
$l109 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l110 = (int)((($l9 & 6) !== 2));
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B2361; }
if ((($l29 !== $l6))) { goto B2360; }
namespace\f48(199775997, 2305);
namespace\__trap();
B2361:
namespace\f85($l40 & 4294967295);
namespace\f85($l80 & 4294967295);
if ((((namespace\__loadI64($l14 + 1616)) === 0))) { goto B2371; }
namespace\f85((namespace\__loadI6432U($l14 + 1600)));
B2371:
if ((((namespace\__loadI64($l14 + 1640)) === 0))) { goto B2378; }
namespace\f85((namespace\__loadI6432U($l14 + 1624)));
B2378:
if ((((namespace\__loadI64($l14 + 1664)) === 0))) { goto B2385; }
namespace\f85($l36);
B2385:
if (((((int)(((namespace\__loadI64($l14 + 1688)) === 0))) === 0))) { goto B1530; }
goto B1529;
B2360:
$l19 = (namespace\__loadI328U((($l25 + $l5) & 0xFFFFFFFF)));
if (($l19)) { goto B2414; }
if (((($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2413; }
namespace\f48(199775997, 2313);
namespace\__trap();
B2414:
if (($l75)) { goto B2411; }
$l83 = 0;
$l31 = 1;
goto B2412;
B2413:
$l31 = (namespace\__loadI328U((($l36 + $l5) & 0xFFFFFFFF)));
if (($l106 & $l31)) { goto B2404; }
if ((($l110 === 0))) { goto B2434; }
$l83 = $l31;
goto B2412;
B2434:
$l83 = $l31;
if ((($l31 === 0))) { goto B2410; }
B2412:
if (($l105 & $l19)) { goto B2409; }
if (($l107 & $l83)) { goto B2409; }
if (($l75)) { goto B2448; }
if (($l19)) { goto B2407; }
B2448:
if (((($l108 & $l83) === 0))) { goto B2406; }
$l72 = (namespace\__loadF64((($l99 + $l9) & 0xFFFFFFFF)));
goto B2397;
B2411:
if (($l104)) { goto B2404; }
$l67 = (namespace\__loadF64((($l66 + $l9) & 0xFFFFFFFF)));
goto B2401;
B2410:
if ((($l104 === 0))) { goto B2408; }
goto B2404;
B2409:
if (($l104)) { goto B2404; }
if ((($l31 === 0))) { goto B2408; }
$l19 = ($l19) ? $l66 : $l99;
goto B2402;
B2408:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2405; }
$l19 = ($l14 + 1600) & 0xFFFFFFFF;
goto B2403;
B2407:
$l72 = (namespace\__loadF64((($l66 + $l9) & 0xFFFFFFFF)));
goto B2397;
B2406:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2486; }
$l72 = (namespace\__loadF64((($l18 + $l9) & 0xFFFFFFFF)));
goto B2397;
B2486:
namespace\f48(199775997, 2471);
namespace\__trap();
B2405:
namespace\f48(199775997, 2377);
namespace\__trap();
B2404:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2499; }
$l19 = ($l14 + 1624) & 0xFFFFFFFF;
goto B2403;
B2499:
namespace\f48(199775997, 2364);
namespace\__trap();
B2403:
$l19 = (namespace\__loadI32($l19));
B2402:
$l67 = (namespace\__loadF64((($l19 + $l9) & 0xFFFFFFFF)));
if ((($l75 === 0))) { goto B2400; }
B2401:
$l19 = $l66;
if (((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2399; }
namespace\f48(199775997, 2389);
namespace\__trap();
B2400:
$l63 = $l67;
$t598 = $l109;
if ($t598 === 0) { goto B2524; } elseif ($t598 === 1) { goto B2523; } else { goto B2398; }
B2524:
$l19 = $l99;
if (((($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2399; }
namespace\f48(199775997, 2400);
namespace\__trap();
B2523:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2396; }
$l19 = $l17;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B2357; }
B2399:
$t602 = namespace\__loadF64((($l19 + $l9) & 0xFFFFFFFF));
$t603 = namespace\__loadF64((($l18 + $l9) & 0xFFFFFFFF));
$l63 = $t602 - $t603;
B2398:
$l72 = $l73;
if (((((int)(($l71 > (0.001)))) === 0))) { goto B2545; }
$l72 = $l11 * (namespace\__fdiv($l63, $l71));
B2545:
$l72 = $l67 + $l72;
B2397:
namespace\__storeF64((($l41 + $l9) & 0xFFFFFFFF), $l72);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
B2396:
break;
}
namespace\f48(199775997, 2408);
namespace\__trap();
B2357:
namespace\f48(199775997, 2411);
namespace\__trap();
B2072:
namespace\f48(199775997, 2004);
namespace\__trap();
B2071:
namespace\f48(199775997, 1993);
namespace\__trap();
B2070:
namespace\f48(199775997, 1987);
namespace\__trap();
B2069:
$l9 = 0;
$l6 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B2578; }
if ((($l20 === 0))) { goto B2577; }
$t607 = namespace\__loadF64((($l18 + $l9) & 0xFFFFFFFF));
namespace\__storeF64((($l41 + $l9) & 0xFFFFFFFF), $t607);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B2578:
$l25 = $l18;
if ((((namespace\__loadI64($l14 + 1640)) === 0))) { goto B1529; }
goto B1530;
B2577:
namespace\f48(199775997, 2193);
namespace\__trap();
B2068:
$l72 = $l67;
$l63 = (namespace\__loadF64((($l19 + 8) & 0xFFFFFFFF)));
if ((($l67 > $l63))) { goto B2603; }
$l72 = $l67;
if ((($l63 != $l63))) { goto B2603; }
if ((($l67 == $l63))) { goto B2611; }
$l72 = $l63;
goto B2603;
B2611:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B2603:
namespace\__storeF64((($l99 + $l9) & 0xFFFFFFFF), $l72);
$l100 = $l100 + $l72;
$l78 = (\is_int($v64 = $l78 + 1) ? $v64 : namespace\__add64($l78, 1));
$l103 = $l103 + ($l72 - $l67);
$l63 = $l72;
B2067:
$l70 = $l67;
B2066:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = $l11 + $l72;
$l64 = $l64 + $l63;
$l62 = $l62 + $l70;
$l73 = $l73 + $l67;
continue 1;
}
B1531:
$l39 = (\is_int($v64 = 0 - $l61) ? $v64 : namespace\__sub64(0, $l61));
$l72 = 0.0;
$l18 = (namespace\__loadI32($l14 + 1648));
$l33 = (namespace\__loadI64($l14 + 1656));
$l37 = 0;
$l38 = 0;
$l82 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = 0;
$l20 = (\is_int($v64 = $l29 - $l30) ? $v64 : namespace\__sub64($l29, $l30));
$l78 = ((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l33 - $l30) ? $v64 : namespace\__sub64($l33, $l30));
$l81 = ((($l33 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? 0 : $l20;
$l20 = (\is_int($v64 = $l39 + $l30) ? $v64 : namespace\__add64($l39, $l30));
$l9 = ((($l30 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l20 + $l6) ? $v64 : namespace\__add64($l20, $l6))) === 0))) { goto B2659; }
if ((($l78 === $l6))) { goto B2647; }
$l80 = (\is_int($v64 = $l82 + $l6) ? $v64 : namespace\__add64($l82, $l6));
$l40 = namespace\__add64(((\is_int($v64 = $l30 + $l6) ? $v64 : namespace\__add64($l30, $l6))), 1);
if ((((namespace\__loadI328U((($l25 + $l9) & 0xFFFFFFFF))) === 0))) { goto B2669; }
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
goto B2660;
B2669:
if ((($l81 === $l6))) { goto B2649; }
$l5 = ($l18 + $l9) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B2678; }
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t623 = namespace\__loadF64((($l5 + 8) & 0xFFFFFFFF));
$l72 = $l72 + $t623;
continue 1;
B2678:
break;
}
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
B2660:
$l30 = $l40;
$l82 = $l80;
continue 1;
B2659:
break;
}
$l67 = $l72;
if ((($l72 > $l89))) { goto B2700; }
$l67 = $l72;
if ((($l89 != $l89))) { goto B2700; }
if ((($l72 == $l89))) { goto B2706; }
$l67 = $l89;
goto B2700;
B2706:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B2700:
if ((($l92 > $l67))) { goto B2714; }
if ((($l67 != $l67))) { goto B2714; }
if ((($l92 == $l67))) { goto B2719; }
$l92 = $l67;
goto B2714;
B2719:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B2714:
$l81 = (\is_int($v64 = $l61 + $l82) ? $v64 : namespace\__add64($l61, $l82));
$l6 = 0;
$l82 = (\is_int($v64 = 0 - $l61) ? $v64 : namespace\__sub64(0, $l61));
$l78 = (\is_int($v64 = 0 - $l29) ? $v64 : namespace\__sub64(0, $l29));
$l19 = ($l25 + 4294967280) & 0xFFFFFFFF;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l6 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l19 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l20;
if (((((\is_int($v64 = $l82 + $l6) ? $v64 : namespace\__add64($l82, $l6))) === -1))) { goto B2740; }
if (((((\is_int($v64 = $l78 + $l6) ? $v64 : namespace\__add64($l78, $l6))) === -1))) { goto B2648; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { continue 1; }
break;
}
if (((($l20 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B2739; }
namespace\f48(199775997, 1623);
namespace\__trap();
B2740:
$l67 = 0.0;
if ((($l81 === $l30))) { goto B2764; }
$l67 = 0.0;
$l63 = $l92 - $l73;
if (((((int)(($l63 >= (0.0)))) === 0))) { goto B2768; }
$l67 = $l63;
if ((($l63 != (0.0)))) { goto B2768; }
$l67 = 0.0;
B2768:
if ((($l72 > $l92))) { goto B2778; }
$l63 = 1.0;
if ((((((int)(($l72 < $l67))) & ((int)(($l37 === 0)))) === 0))) { goto B2777; }
B2778:
$l63 = (($l72 > (0.001))) ? (namespace\__fdiv($l67, $l72)) : (1.0);
B2777:
$l67 = 0.0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l29;
$l19 = ($l6 & 0xFFFFFFFF);
$l5 = ($l19 << (4 & 31)) & 0xFFFFFFFF;
$l9 = ($l25 + $l5) & 0xFFFFFFFF;
$l5 = ($l18 + $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B2764; }
if ((($l30 === $l6))) { goto B2762; }
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (((namespace\__loadI328U($l9)))) { goto B2804; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2763; }
if ((((namespace\__loadI328U($l5)) === 1))) { goto B2803; }
B2804:
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l6 = $l20;
continue 1;
B2803:
break;
}
$t647 = namespace\__loadF64($l5 + 8);
$l72 = $l63 * $t647;
namespace\__storeF64((($l41 + (($l19 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l72);
$l67 = $l67 + $l72;
$l6 = $l20;
continue 1;
}
B2764:
if ((($l38 === 0))) { goto B2646; }
if (((((int)(($l67 < $l92))) === 0))) { goto B2646; }
$l72 = 0.0;
$l63 = $l92 - $l67;
if (((((int)(($l63 >= (0.0)))) === 0))) { goto B2835; }
$l72 = $l63;
if ((($l63 != (0.0)))) { goto B2835; }
$l72 = 0.0;
B2835:
if ((($l73 > $l72))) { goto B2845; }
$l63 = 1.0;
if ((((((int)(($l73 < $l72))) & ((int)(($l37 === 0)))) === 0))) { goto B2844; }
B2845:
$l63 = (($l73 > (0.001))) ? (namespace\__fdiv($l72, $l73)) : (1.0);
B2844:
$l19 = ($l25 + 4294967280) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = ((($l29 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l29;
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = ($l19 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l20;
if ((($l61 === $l6))) { goto B2646; }
if ((($l30 === $l6))) { goto B2863; }
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { continue 1; }
break;
}
if (((($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B2862; }
namespace\f48(199775997, 1745);
namespace\__trap();
B2863:
namespace\f48(199775997, 1734);
namespace\__trap();
B2862:
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t659 = namespace\__loadF64($l5 + 8);
$t660 = namespace\__loadF64((($l75 + $l9) & 0xFFFFFFFF));
$l72 = $l63 * (($l92 * (namespace\__fdiv($t659, (100.0)))) + $t660);
namespace\__storeF64((($l41 + $l9) & 0xFFFFFFFF), $l72);
$l67 = $l67 + $l72;
continue 1;
}
B2763:
namespace\f48(199775997, 1672);
namespace\__trap();
B2762:
namespace\f48(199775997, 1666);
namespace\__trap();
B2739:
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
$t661 = namespace\__loadF64((($l75 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t662 = namespace\__loadF64($l5 + 8);
$l73 = $t661 + ($l73 + ($l92 * (namespace\__fdiv($t662, (100.0)))));
continue 1;
}
B2649:
namespace\f48(199775997, 1577);
namespace\__trap();
B2648:
namespace\f48(199775997, 1610);
namespace\__trap();
B2647:
namespace\f48(199775997, 1566);
namespace\__trap();
B2646:
namespace\f85($l95 & 4294967295);
if ((($l37 === 0))) { goto B2919; }
$l72 = 0.0;
$l67 = namespace\__fdiv(($l92 - $l67), (namespace\__u64tof($l37)));
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B2923; }
$l72 = $l67;
if ((($l67 != (0.0)))) { goto B2923; }
$l72 = 0.0;
B2923:
$l6 = 0;
$l9 = 0;
$l5 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B2938; }
if ((($l29 !== $l6))) { goto B2937; }
namespace\f48(199775997, 1780);
namespace\__trap();
B2938:
if ((((namespace\__loadI64($l14 + 1664)) === 0))) { goto B2946; }
namespace\f85($l18);
B2946:
if (((((int)(((namespace\__loadI64($l14 + 1688)) === 0))) === 0))) { goto B1530; }
goto B1529;
B2937:
if (((namespace\__loadI328U((($l25 + $l9) & 0xFFFFFFFF))))) { goto B2958; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B2957; }
if (((namespace\__loadI328U((($l18 + $l9) & 0xFFFFFFFF))))) { goto B2958; }
namespace\__storeF64($l5, $l72);
B2958:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
B2957:
break;
}
namespace\f48(199775997, 1784);
namespace\__trap();
B2919:
if ((((namespace\__loadI64($l14 + 1664)) === 0))) { goto B2979; }
namespace\f85($l18);
B2979:
if ((((namespace\__loadI64($l14 + 1688)) === 0))) { goto B1529; }
B1530:
namespace\f85($l25);
B1529:
$l25 = 0;
namespace\f78(($l14 + 248) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
namespace\__storeI64($l14 + 1560, 0);
namespace\__storeI32($l14 + 1556, 0);
namespace\__storeI64($l14 + 1568, (namespace\__loadI64($l14 + 264)));
namespace\__storeI6432($l14 + 1552, (namespace\__loadI64($l14 + 248)));
$l6 = 0;
$l29 = 0;
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l9 = ($l6 & 0xFFFFFFFF);
$l5 = ($l42 + $l9) & 0xFFFFFFFF;
$l9 = ($l41 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B3009; }
$t684 = namespace\__loadF64($l9);
F949::run(($l14 + 1552) & 0xFFFFFFFF, $t684);
if ((($l20 === $l6))) { goto B3008; }
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B3008; }
namespace\__storeI64($l9, 0);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l25 = 1;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B3009:
if (((($l29 ^ \PHP_INT_MIN) < (65 ^ \PHP_INT_MIN)))) { goto B3035; }
$l5 = ($l41 + 4294967288) & 0xFFFFFFFF;
$l6 = 0;
$l67 = 0.0;
$l63 = 0.0;
goto B3034;
B3035:
$l6 = 0;
namespace\f78(($l14 + 224) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
namespace\__storeI64($l14 + 1536, 0);
namespace\__storeI32($l14 + 1532, 0);
namespace\__storeI64($l14 + 1544, (namespace\__loadI64($l14 + 240)));
namespace\__storeI6432($l14 + 1528, (namespace\__loadI64($l14 + 224)));
$l5 = ($l41 + 4294967288) & 0xFFFFFFFF;
$l29 = $l61;
$l67 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l6;
if ((($l61 === $l20))) { goto B3059; }
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t692 = namespace\__loadF64($l9);
F949::run(($l14 + 1528) & 0xFFFFFFFF, $t692);
$l6 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l72 = (namespace\__loadF64($l9));
if (((((int)(($l72 > (0.0)))) === 0))) { continue 1; }
break;
}
$l63 = (\floor((($l72 * (85.33333333333333)) + (1.0E-6)))) * (0.01171875);
namespace\__storeF64($l9, $l63);
$l73 = $l73 + $l72;
$l67 = $l67 + $l63;
$l29 = $l20;
continue 1;
B3059:
break;
}
if ((!(($l29 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B3087; }
if (((((int)(($l73 > ($l67 + (1.0E-6))))) === 0))) { goto B3086; }
$l11 = \floor(((($l73 - $l67) * (85.33333333333333)) + (0.5)));
if ((($l26 === 0))) { goto B3084; }
if ((($l11 > (0.0)))) { goto B3085; }
if (((((int)(((namespace\__loadI64($l14 + 1544)) === 0))) === 0))) { goto B3031; }
goto B3030;
B3087:
if ((((namespace\__loadI64($l14 + 1544)) === 0))) { goto B3029; }
namespace\f85((namespace\__loadI6432U($l14 + 1528)));
goto B3029;
B3086:
if ((((namespace\__loadI64($l14 + 1544)) === 0))) { goto B3029; }
namespace\f85((namespace\__loadI6432U($l14 + 1528)));
goto B3029;
B3085:
if (((((int)(($l73 > (0.001)))) === 0))) { goto B3117; }
$l20 = 0;
$l18 = (namespace\__loadI32($l14 + 1528));
$l30 = (namespace\__loadI64($l14 + 1536));
$l72 = $l11;
goto B3116;
B3117:
if (((((int)(((namespace\__loadI64($l14 + 1544)) === 0))) === 0))) { goto B3031; }
goto B3030;
B3116:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l20 & 0xFFFFFFFF);
$l9 = ($l18 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l82 = \unpack('q', \pack('e', $l72))[1];
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l20;
if ((($l61 === $l6))) { goto B3033; }
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l29 === $l6))) { goto B3145; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B3032; }
$l67 = (namespace\__loadF64($l9));
if (((((int)(($l67 > (0.0)))) === 0))) { goto B3145; }
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3145; }
$l63 = \floor((($l11 * (namespace\__fdiv($l67, $l73))) + (1.0E-9)));
if (((((int)(($l63 < $l72))) === 0))) { goto B3157; }
$l67 = $l63;
goto B3156;
B3157:
$l67 = $l72;
if ((($l63 != $l72))) { goto B3156; }
$l67 = \unpack('e', \pack('q', ($l82 | (\unpack('q', \pack('e', $l63))[1]))))[1];
B3156:
if ((($l67 > (0.0)))) { goto B3144; }
B3145:
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
B3144:
break;
}
$l9 = ($l41 + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t721 = namespace\__loadF64($l9);
namespace\__storeF64($l9, ($l67 * (0.01171875)) + $t721);
$l72 = $l72 - $l67;
continue 1;
}
B3084:
if ((((namespace\__loadI64($l14 + 1544)) === 0))) { goto B3030; }
goto B3031;
B3034:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B3029; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l72 = (namespace\__loadF64($l9));
if (((((int)(($l72 > (0.0)))) === 0))) { continue 1; }
break;
}
$l63 = $l63 + $l72;
$l72 = ((\floor((($l63 * (85.33333333333333)) + (0.5)))) * (0.01171875)) - $l67;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B3206; }
if ((($l72 != (0.0)))) { goto B3205; }
B3206:
$l72 = 0.0;
B3205:
namespace\__storeF64($l9, $l72);
$l67 = $l67 + $l72;
continue 1;
}
B3033:
$l11 = $l72;
if (((((int)(((namespace\__loadI64($l14 + 1544)) === 0))) === 0))) { goto B3031; }
goto B3030;
B3032:
namespace\f48(199775997, 2640);
namespace\__trap();
B3031:
namespace\f85((namespace\__loadI6432U($l14 + 1528)));
B3030:
if (((((int)(($l11 > (0.0)))) === 0))) { goto B3029; }
$l9 = ($l41 + (((($l29 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t733 = namespace\__loadF64($l9);
namespace\__storeF64($l9, ($l11 * (0.01171875)) + $t733);
B3029:
$l18 = (int)(($l33 === 0));
$l72 = ($l18) ? (0.0) : ($l22 * (namespace\__u64tof(((\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1))))));
$l6 = $l61;
$l9 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B3243; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$t735 = namespace\__loadF64($l9);
$l72 = $l72 + $t735;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B3243:
if ((($l21 | $l25) & 1)) { goto B3255; }
if ((($l87 > $l72))) { goto B3258; }
if ((($l72 != $l72))) { goto B3258; }
if ((($l87 != $l72))) { goto B3255; }
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l87))[1]))))[1];
goto B3255;
B3258:
$l72 = $l87;
B3255:
$l67 = $l86 + $l72;
$l62 = $l67;
if ((($l67 > $l65))) { goto B3272; }
$l62 = $l67;
if ((($l65 != $l65))) { goto B3272; }
if ((($l67 == $l65))) { goto B3278; }
$l62 = $l65;
goto B3272;
B3278:
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l65))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B3272:
$l9 = (int)(($l62 > $l67));
$l67 = $l62 - $l86;
if (($l10 & 255)) { goto B3288; }
F555::run((int)((($l28 & 255) === 0)), (int)((($l27 & 255) === 0)), $l7, $l62, ($l14 + 5456) & 0xFFFFFFFF);
B3288:
$l11 = ($l9) ? $l67 : $l72;
$l6 = 0;
namespace\f78(($l14 + 200) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 399551995);
namespace\__storeI64($l14 + 1512, 0);
namespace\__storeI32($l14 + 1508, 0);
namespace\__storeI64($l14 + 1520, (namespace\__loadI64($l14 + 216)));
namespace\__storeI6432($l14 + 1504, (namespace\__loadI64($l14 + 200)));
$t746 = namespace\__loadF64($l14 + 1720);
$l72 = $l85 + $t746;
if (($l79 & 255)) { goto B3305; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l72 = $l22 + $l72;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l9 = ($l6 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B3304; }
if ((($l20 === $l6))) { goto B3315; }
$l5 = (namespace\__loadI328U((($l42 + $l9) & 0xFFFFFFFF)));
F949::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (($l5)) { continue 1; }
break;
}
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
goto B3314;
B3315:
F949::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
$l9 = ($l20 & 0xFFFFFFFF);
$l6 = $l29;
B3314:
$t752 = namespace\__loadF64((($l41 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 + $t752;
continue 1;
}
B3305:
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
if ((($l61 === $l6))) { goto B3304; }
if ((($l20 !== $l6))) { goto B3357; }
$l6 = $l29;
$l9 = $l5;
goto B3352;
B3357:
if ((((namespace\__loadI328U((($l42 + $l9) & 0xFFFFFFFF))) !== 1))) { goto B3364; }
F949::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
B3364:
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
B3352:
$t757 = namespace\__loadF64((($l41 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l72 = $l72 - $t757;
F949::run(($l14 + 1504) & 0xFFFFFFFF, $l72);
continue 1;
}
B3304:
if ((($l18 === 0))) { goto B3384; }
$l73 = 0.0;
goto B3383;
B3384:
$l63 = 1.0E+18;
$l65 = -1.0E+18;
$l6 = 0;
$l25 = (namespace\__loadI32($l14 + 1504));
$l30 = (namespace\__loadI64($l14 + 1512));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l72 = $l63;
$l9 = ($l42 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ((($l43 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l43;
$l29 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l6))) { goto B3406; }
if ((($l20 !== $l6))) { goto B3412; }
$l6 = $l29;
goto B3407;
B3412:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
if (($l5)) { continue 1; }
break;
}
$l20 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
B3407:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B3405; }
$l9 = ((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l67 = (namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF)));
if ((($l72 < $l67))) { goto B3404; }
if ((($l67 != $l67))) { goto B3404; }
$l63 = $l67;
if ((($l72 != $l67))) { goto B3403; }
$l63 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) | (\unpack('q', \pack('e', $l72))[1]))))[1];
goto B3403;
B3406:
$l73 = (($l65 > $l72)) ? ($l65 - $l72) : (0.0);
goto B3383;
B3405:
namespace\f48(199775997, 2934);
namespace\__trap();
B3404:
$l63 = $l72;
B3403:
$t770 = namespace\__loadF64((($l41 + $l9) & 0xFFFFFFFF));
$l72 = $l67 + $t770;
if ((($l65 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
$l65 = (($l65 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l65))[1]))))[1]) : $l72;
continue 1;
}
B3383:
$l6 = 0;
$l9 = 0;
$l5 = 0;
$l20 = 0;
if (($l96)) { goto B3465; }
namespace\f78(($l14 + 176) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$l5 = (namespace\__loadI32($l14 + 176));
$l20 = (namespace\__loadI64($l14 + 192));
B3465:
namespace\__store24($l14 + 1480, $l20, 0, $l5);
if (($l96)) { goto B3478; }
namespace\f78(($l14 + 152) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$l9 = (namespace\__loadI32($l14 + 152));
$l6 = (namespace\__loadI64($l14 + 168));
B3478:
namespace\__store24($l14 + 1456, $l6, 0, $l9);
$l9 = 0;
$l6 = 0;
if (($l96)) { goto B3493; }
namespace\f78(($l14 + 128) & 0xFFFFFFFF, 0, 0, 0, 1, $l55, 0, 399551995);
$l9 = (namespace\__loadI32($l14 + 128));
$l6 = (namespace\__loadI64($l14 + 144));
B3493:
namespace\__store24($l14 + 1432, $l6, 0, $l9);
$l108 = (namespace\__loadI328U($l14 + 1728));
$l75 = $l108 & 255;
$l81 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l81 !== $l55))) { goto B3517; }
$l9 = ($l53 + 16) & 0xFFFFFFFF;
$l6 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l52 !== $l6))) { goto B3527; }
$l6 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
$l9 = ($l50 + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B3535; }
$l31 = 0;
goto B3524;
B3535:
$t786 = namespace\__loadI64($l1 + 736);
$l5 = (namespace\__loadI32($l9));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t786 ^ \PHP_INT_MIN)))) { goto B3542; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l31 = 1;
if (((((F950::run(((namespace\__loadI32($l1 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { continue 1; }
goto B3524;
B3542:
break;
}
namespace\f48(199775997, 3176);
namespace\__trap();
B3527:
$t792 = namespace\__loadI64($l1 + 736);
$l5 = (namespace\__loadI32($l9));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t792 ^ \PHP_INT_MIN)))) { goto B3523; }
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l31 = 1;
if (((((F950::run(((namespace\__loadI32($l1 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { continue 1; }
break;
}
B3524:
namespace\__zero24($l14 + 1376);
namespace\__storeI64($l14 + 1368, 0);
$l10 = (int)(($l34 === 0));
$l21 = ($l10) ? 1299392 : $l32;
F916::run($l1, $l2, $l21, $l34, 0, $l62, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1368) & 0xFFFFFFFF, ($l14 + 1376) & 0xFFFFFFFF);
$l68 = (namespace\__loadF64($l14 + 1368));
$t799 = namespace\__loadF64($l14 + 1696);
$l70 = ($l90 + $l68) + $t799;
$l64 = $l23 + $l70;
namespace\__storeF64($l14 + 1368, $l64);
$l9 = 0;
$l6 = 0;
if (($l96)) { goto B3590; }
namespace\f78(($l14 + 104) & 0xFFFFFFFF, 0, 0, 0, 24, $l55, 0, 399551995);
$l9 = (namespace\__loadI32($l14 + 104));
$l6 = (namespace\__loadI64($l14 + 120));
B3590:
namespace\__store24($l14 + 1344, $l6, 0, $l9);
$l81 = 0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l80 = $l30;
if ((($l81 === $l55))) { goto B3522; }
$l75 = ($l56 + (namespace\__mul32((($l81 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l36 = (namespace\__loadI32($l75));
$l20 = 0;
$l9 = 0;
$l6 = 0;
$l82 = (namespace\__loadI64((($l75 + 8) & 0xFFFFFFFF)));
if ((($l82 === 0))) { goto B3616; }
namespace\f78(($l14 + 80) & 0xFFFFFFFF, 0, 0, 0, 24, $l82, 0, 4032622499);
$l9 = (namespace\__loadI32($l14 + 80));
$l6 = (namespace\__loadI64($l14 + 96));
B3616:
$l81 = (\is_int($v64 = $l81 + 1) ? $v64 : namespace\__add64($l81, 1));
namespace\__store24($l14 + 480, $l6, 0, $l9);
$l65 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l82 === $l20))) { goto B3640; }
$l6 = 0;
$l18 = ($l36 + (((($l20 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l18 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 !== 4294967295))) { goto B3644; }
$l19 = 0;
$l33 = 0;
$l66 = 0;
goto B3635;
B3644:
$l9 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t812 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l5 ^ \PHP_INT_MIN) < ($t812 ^ \PHP_INT_MIN)))) { goto B3657; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3657:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l9 ^ \PHP_INT_MIN) < ($t816 ^ \PHP_INT_MIN)))) { goto B3639; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U((($l5 + 1488) & 0xFFFFFFFF)));
if ((($l9 !== 2))) { goto B3636; }
$l72 = (namespace\__loadF64((($l5 + 1480) & 0xFFFFFFFF)));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3636; }
$l33 = \unpack('q', \pack('e', $l72))[1];
$l66 = 1;
$l19 = 0;
goto B3635;
B3640:
$l19 = (namespace\__loadI32($l14 + 480));
$l18 = ($l19 + 17) & 0xFFFFFFFF;
$l33 = (namespace\__loadI64($l14 + 496));
$l20 = (namespace\__loadI64($l14 + 488));
$l66 = (namespace\__loadI32($l14 + 484));
$l25 = 0;
$l6 = 0;
$l29 = 0;
$l30 = $l80;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l18 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l5;
if ((($l20 === $l6))) { goto B3703; }
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 1)) { continue 1; }
break;
}
if (((($l80 ^ $l29) === -1))) { goto B3638; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l25 = ((int)(((namespace\__loadI328U((($l9 + 4294967279) & 0xFFFFFFFF))) !== 0))) | $l25;
continue 1;
B3703:
break;
}
if ((($l25 | ((int)(($l29 === 0)))) & 1)) { goto B3727; }
if ((((namespace\__loadI328U((($l75 + 24) & 0xFFFFFFFF))) === 0))) { goto B3727; }
$t835 = namespace\__loadI64($l1 + 736);
$l9 = (namespace\__loadI32((($l75 + 32) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t835 ^ \PHP_INT_MIN)))) { goto B3637; }
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l9 + 1488) & 0xFFFFFFFF))) !== 2))) { goto B3727; }
$l72 = (namespace\__loadF64((($l9 + 1480) & 0xFFFFFFFF)));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3727; }
$l72 = namespace\__fdiv($l72, (namespace\__u64tof($l29)));
$l6 = $l20;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B3727; }
if (((namespace\__loadI328U((($l9 + 17) & 0xFFFFFFFF))))) { goto B3754; }
namespace\__storeI64($l9, 1);
namespace\__storeF64((($l9 + 8) & 0xFFFFFFFF), $l72);
B3754:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
B3727:
$l9 = (namespace\f74(($l14 + 1344) & 0xFFFFFFFF, 24, 399551995));
namespace\__storeI64($l9 + 16, $l33);
namespace\__storeI64($l9 + 8, $l20);
namespace\__storeI32($l9 + 4, $l66);
namespace\__storeI32($l9, $l19);
continue 2;
B3639:
namespace\f48(2016311249, 29);
namespace\__trap();
B3638:
namespace\f45(199775997, 3249);
namespace\__trap();
B3637:
namespace\f48(199775997, 3280);
namespace\__trap();
B3636:
$l19 = (int)(($l9 === 1));
$l66 = 0;
$l33 = 0;
B3635:
$l78 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l20 = (\is_int($v64 = $l82 - $l20) ? $v64 : namespace\__sub64($l82, $l20));
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l30 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l63 = \unpack('e', \pack('q', $l33))[1];
$l17 = $l66 & 255;
$l67 = ($l17) ? $l63 : (0.0);
$l9 = namespace\__mul32((($l6 & 0xFFFFFFFF)), 28);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l6))) { goto B3800; }
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l9) & 0xFFFFFFFF;
$l29 = (namespace\__loadI6416U((($l5 + 22) & 0xFFFFFFFF)));
if ((((((($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l20 : $l29) !== 1))) { goto B3806; }
if (((namespace\__loadI328U((($l5 + 25) & 0xFFFFFFFF))) & 1)) { goto B3806; }
$l25 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t854 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t854 ^ \PHP_INT_MIN)))) { goto B3818; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3818:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t859 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l25 ^ \PHP_INT_MIN) < ($t859 ^ \PHP_INT_MIN)))) { goto B3799; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l25 = (namespace\__loadI328U((($l5 + 1488) & 0xFFFFFFFF)));
if ((($l25 !== 2))) { goto B3798; }
$l72 = (namespace\__loadF64((($l5 + 1480) & 0xFFFFFFFF)));
if (((((int)(($l72 > (0.0)))) === 0))) { goto B3798; }
if ((($l72 > $l67))) { goto B3805; }
B3806:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 28) & 0xFFFFFFFF;
continue 1;
B3805:
break;
}
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l33 = \unpack('q', \pack('e', $l72))[1];
$l66 = 1;
continue 1;
B3800:
$l6 = 0;
if ((($l17 !== 1))) { goto B3861; }
$l72 = (100.0) - $l65;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B3865; }
if ((($l72 != (0.0)))) { goto B3864; }
B3865:
$l72 = 0.0;
B3864:
$l72 = (namespace\f353($l63, 0.0, $l72));
$l9 = (int)(($l72 > (0.0)));
$l33 = ($l9) ? (\unpack('q', \pack('e', $l72))[1]) : 0;
$l65 = $l65 + $l72;
$l6 = $l9;
B3861:
if (($addr = $l18 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\ord($__bloodpdfEngineM[$addr]));
$l9 = (namespace\f74(($l14 + 480) & 0xFFFFFFFF, 24, 4032622499));
namespace\__storeI328($l9 + 17, $l5);
namespace\__storeI328($l9 + 16, $l19 & 1);
namespace\__storeI64($l9 + 8, $l33);
namespace\__storeI64($l9, $l6);
$l20 = $l78;
continue 2;
B3799:
namespace\f48(2016311249, 96);
namespace\__trap();
B3798:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l19 = ((int)(($l25 === 1))) | $l19;
continue 1;
}
break;
}
break;
}
B3523:
namespace\f48(199775997, 3150);
namespace\__trap();
B3522:
$l104 = (($l43 === 0)) ? 1299392 : $l42;
$l105 = (($l46 === 0)) ? 1299392 : $l47;
$l20 = (namespace\__loadI64($l1 + 4424));
$l111 = (namespace\__loadI64($l14 + 1384));
$l112 = (namespace\f272($l61, 16, 399551995));
$l26 = (namespace\__loadI32($l14 + 1504));
$l95 = (namespace\__loadI64($l14 + 1512));
$l106 = (($l95 === 0)) ? 1299392 : $l26;
$l96 = (namespace\__loadI32($l14 + 1552));
$l113 = (namespace\__loadI64($l14 + 1560));
$l109 = (($l113 === 0)) ? 1299392 : $l96;
$l75 = ($l112 & 0xFFFFFFFF);
$l99 = (namespace\__loadI32($l14 + 1432));
$l25 = ($l99 + 1) & 0xFFFFFFFF;
$l67 = (namespace\__loadF64($l14 + 1368));
$l83 = (namespace\__loadI32($l14 + 1344));
$l33 = (namespace\__loadI64($l14 + 1352));
$l110 = (namespace\__loadI32($l14 + 1480));
$l114 = (namespace\__loadI64($l14 + 1488));
$l107 = (namespace\__loadI32($l14 + 1456));
$l115 = (namespace\__loadI64($l14 + 1464));
$l29 = (namespace\__loadI64($l14 + 1440));
$l72 = $l64;
$l19 = 0;
$l18 = 0;
$l30 = 0;
$l82 = 0;
$l78 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === $l55))) { goto B3952; }
$l66 = ($l30 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1304) & 0xFFFFFFFF, ($l56 + ((($l66 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF, 40);
if ((($l54 !== 0))) { goto B3964; }
F951::run(($l14 + 1304) & 0xFFFFFFFF);
B3964:
$l37 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l40 = (namespace\__loadI64($l14 + 1312));
$l9 = $l25;
$l6 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if (((($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B3978; }
$l38 = 0;
goto B3975;
B3978:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B3974; }
$l5 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
if ((($l5 !== 1))) { continue 1; }
break;
}
$l38 = $l6;
B3975:
if (($l18 & 255)) { goto B3997; }
$l39 = $l61;
$l5 = $l75;
goto B3996;
B3997:
if ((!(($l78 ^ \PHP_INT_MIN) < ($l115 ^ \PHP_INT_MIN)))) { goto B3957; }
$l9 = ($l107 + (namespace\__mul32((($l78 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t898 = namespace\__loadI32($l9);
$l39 = (namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF)));
$l5 = (($l39 === 0)) ? 1299392 : $t898;
B3996:
$l81 = $l61;
$l9 = $l75;
$l17 = (int)((($l6 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)));
if ((($l17 === 0))) { goto B4014; }
if ((!(($l38 ^ \PHP_INT_MIN) < ($l114 ^ \PHP_INT_MIN)))) { goto B3956; }
$l9 = ($l110 + (namespace\__mul32((($l38 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t902 = namespace\__loadI32($l9);
$l81 = (namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF)));
$l9 = (($l81 === 0)) ? 1299392 : $t902;
B4014:
if ((($l30 === $l33))) { goto B3955; }
$l36 = ($l83 + ((($l66 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t905 = namespace\__loadI32($l36);
$l6 = (namespace\__loadI64((($l36 + 8) & 0xFFFFFFFF)));
F952::run(($l14 + 480) & 0xFFFFFFFF, $l1, $l2, ($l14 + 1304) & 0xFFFFFFFF, $l106, $l95, $l41, $l61, $l109, $l113, $l104, $l43, $l105, $l46, $l97, $l59, (($l6 === 0)) ? 1299392 : $t905, $l6, $l4, $l22, $l23, $l24, (int)((($l79 & 255) !== 0)), $l15, (int)((($l19 & 255) !== 0)), $l17, $l5, $l39, $l9, $l81, ($l14 + 5416) & 0xFFFFFFFF, ($l14 + 5400) & 0xFFFFFFFF, ($l14 + 5384) & 0xFFFFFFFF, ($l14 + 5368) & 0xFFFFFFFF, $l73, -1.0, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1728) & 0xFFFFFFFF, $l82, $l57);
namespace\__copy($__bloodpdfEngineM, ($l14 + 1200) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF, 104);
if ((($l30 === $l29))) { goto B3954; }
$l9 = (namespace\__loadI328U((($l99 + $l66) & 0xFFFFFFFF)));
$t909 = namespace\__loadF64($l14 + 1208);
F113::run($l1, ($l14 + 1200) & 0xFFFFFFFF, 0.0, $l72 - $t909);
$l67 = (namespace\__loadF64($l14 + 1224));
$l67 = ($l72 + $l67) + ((($l67 > (0.0))) ? $l23 : (0.0));
namespace\f114(($l14 + 1376) & 0xFFFFFFFF, ($l14 + 1200) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l82 + $l40) ? $v64 : namespace\__add64($l82, $l40));
if (((($l6 ^ \PHP_INT_MIN) < ($l82 ^ \PHP_INT_MIN)))) { goto B3953; }
$l9 = $l9 & 1;
$l19 = ($l9) ? 1 : $l19;
$l18 = ($l9) ? 1 : $l18;
$l78 = ($l9) ? $l30 : $l78;
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l72 = $l67;
$l30 = $l37;
$l82 = $l6;
continue 1;
B3974:
break;
}
namespace\__storeF64($l14 + 1368, $l67);
namespace\f48(199775997, 3365);
namespace\__trap();
B3957:
namespace\__storeF64($l14 + 1368, $l67);
namespace\f48(199775997, 3386);
namespace\__trap();
B3956:
namespace\__storeF64($l14 + 1368, $l67);
namespace\f48(199775997, 3396);
namespace\__trap();
B3955:
namespace\__storeF64($l14 + 1368, $l67);
namespace\f48(199775997, 3419);
namespace\__trap();
B3954:
namespace\__storeF64($l14 + 1368, $l67);
namespace\f48(199775997, 3445);
namespace\__trap();
B3953:
namespace\__storeF64($l14 + 1368, $l67);
namespace\f45(199775997, 3483);
namespace\__trap();
B3952:
namespace\__storeF64($l14 + 1368, $l67);
namespace\f85($l112 & 4294967295);
if ((((namespace\__loadI64($l14 + 1448)) === 0))) { goto B4085; }
namespace\f85($l99);
B4085:
$t914 = namespace\__loadI64($l14 + 1472);
F953::run($l107, $l115, $t914);
$t915 = namespace\__loadI64($l14 + 1496);
F953::run($l110, $l114, $t915);
if ((((namespace\__loadI64($l14 + 1568)) === 0))) { goto B4095; }
namespace\f85($l96);
B4095:
if (((($l108 & 255) !== 1))) { goto B4101; }
F954::run(($l14 + 1728) & 0xFFFFFFFF);
B4101:
if ((($l58 === 0))) { goto B4106; }
namespace\f85($l60);
B4106:
if ((($l45 === 0))) { goto B4111; }
namespace\f85($l47);
B4111:
if ((($l44 === 0))) { goto B4116; }
namespace\f85($l42);
B4116:
$l6 = (namespace\__loadI64(0 + 1299160));
$l29 = $l6 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l29 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)))) | ($l6 & -4294967296));
F955::run($l56, ($l56) ? ((($l54 === 0)) ? $l55 : 0) : $l55, $l54);
namespace\__storeI6432(0 + 1299160, $l6);
$l65 = 0.0;
$l67 = $l72 - $l70;
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B4128; }
$l65 = $l67;
if ((($l67 != (0.0)))) { goto B4128; }
$l65 = 0.0;
B4128:
$l81 = (namespace\__loadI64($l14 + 1384));
namespace\__storeF64($l14 + 1192, $l85);
namespace\__storeF64($l14 + 1184, $l91);
namespace\__storeF64($l14 + 1176, $l84);
namespace\__storeF64($l14 + 1168, $l90);
$t926 = namespace\__loadI64($l1 + 736);
if (((($l16 ^ \PHP_INT_MIN) < ($t926 ^ \PHP_INT_MIN)))) { goto B4143; }
namespace\f48(199775997, 3512);
namespace\__trap();
B4143:
$l36 = ((namespace\__loadI32($l1 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l63 = (F956::run(1, $l36, $l65, $l11, $l8, ($l14 + 1696) & 0xFFFFFFFF, ($l14 + 1168) & 0xFFFFFFFF));
if (((($l12 & 255) !== 1))) { goto B4154; }
$l73 = 0.0;
$l71 = $l13 - $l94;
if (((((int)(($l71 >= (0.0)))) === 0))) { goto B4158; }
$l73 = $l71;
if ((($l71 != (0.0)))) { goto B4158; }
$l73 = 0.0;
B4158:
if ((($l63 > $l73))) { goto B4154; }
if ((($l63 == $l73))) { goto B4169; }
$l63 = $l73;
goto B4154;
B4169:
$l63 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l63))[1]))))[1];
B4154:
$l73 = $l63 - $l65;
if (((((int)(($l73 > (0.01)))) === 0))) { goto B4177; }
if ((!(($l111 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN)))) { goto B4177; }
if (((((int)(($l80 === 0))) === 0))) { goto B4192; }
$l71 = 0.0;
goto B4191;
B4192:
$l6 = (\is_int($v64 = $l80 + 1) ? $v64 : namespace\__add64($l80, 1));
if ((($l6 === 0))) { goto B4190; }
$l71 = $l23 * (namespace\__u64tof($l6));
B4191:
if (($l12 & 255)) { goto B4204; }
namespace\f552(($l14 + 64) & 0xFFFFFFFF, ($l36 + 1472) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l14 + 64)) !== 0))) { goto B4204; }
namespace\f552(($l14 + 48) & 0xFFFFFFFF, ($l36 + 1544) & 0xFFFFFFFF, $l8);
if (((((int)(((namespace\__loadI64($l14 + 48)) === 0))) === 0))) { goto B4204; }
$l56 = 0;
$l67 = 0.0;
goto B4203;
B4204:
$l67 = 0.0;
$l56 = 1;
$l71 = $l63 - $l71;
if (((((int)(($l71 >= (0.0)))) === 0))) { goto B4203; }
$l67 = 0.0;
if ((($l71 == (0.0)))) { goto B4203; }
$l67 = $l71;
B4203:
$l75 = (($l33 === 0)) ? 1299392 : $l83;
$l29 = (\is_int($v64 = $l111 - $l81) ? $v64 : namespace\__sub64($l111, $l81));
$l55 = ((($l111 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN))) ? $l81 : $l111;
$l30 = (\is_int($v64 = $l111 - $l55) ? $v64 : namespace\__sub64($l111, $l55));
$l24 = (namespace\__loadI32($l14 + 1376));
$l9 = ((((namespace\__mul32((($l111 & 0xFFFFFFFF)), 104)) + $l24) & 0xFFFFFFFF) + 102) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)((((\is_int($v64 = $l29 + $l6) ? $v64 : namespace\__add64($l29, $l6))) === 0))) === 0))) { goto B4240; }
$l40 = $l81;
goto B4237;
B4240:
if (((((\is_int($v64 = $l30 + $l6) ? $v64 : namespace\__add64($l30, $l6))) === 0))) { goto B4189; }
if ((((namespace\__loadI328U($l9)) !== 8))) { goto B4249; }
if ((((namespace\__loadI328U((($l9 + 1) & 0xFFFFFFFF))) === 1))) { goto B4249; }
if ((((namespace\__loadI64((($l9 + 4294967234) & 0xFFFFFFFF))) !== 0))) { goto B4248; }
B4249:
$l9 = ($l9 + 104) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B4248:
break;
}
$l40 = (\is_int($v64 = $l111 + $l6) ? $v64 : namespace\__add64($l111, $l6));
B4237:
namespace\__zero24($l14 + 480);
namespace\__storeI64($l14 + 5608, 0);
namespace\__storeI64($l14 + 5616, 0);
namespace\__storeI64($l14 + 5624, 0);
namespace\__storeI64($l14 + 5584, 0);
namespace\__storeI64($l14 + 5592, 0);
namespace\__storeI64($l14 + 5600, 0);
$l80 = $l111;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = $l80;
if ((($l6 === $l81))) { goto B4278; }
if ((($l6 === $l55))) { goto B4188; }
$l80 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l66 = ($l24 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l66 + 103)) === 1))) { goto B4287; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN)))) { goto B4293; }
$l9 = (namespace\__loadI328U($l66 + 102));
$t961 = namespace\__loadI64($l14 + 488);
F802::run(($l14 + 5584) & 0xFFFFFFFF, $t961);
if ((($l9 !== 8))) { continue 1; }
goto B4292;
B4293:
$t963 = namespace\__loadI64($l14 + 488);
F802::run(($l14 + 5584) & 0xFFFFFFFF, $t963);
B4292:
$l5 = 24;
$l78 = (\is_int($v64 = $l6 - $l111) ? $v64 : namespace\__sub64($l6, $l111));
$l17 = ($l75 + (namespace\__mul32((($l78 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l82 = (namespace\__loadI64($l66 + 40));
$l6 = 0;
$l25 = 18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l82 === $l6))) { continue 2; }
$t967 = namespace\__loadF64((((namespace\__loadI32($l66 + 32)) + $l5) & 0xFFFFFFFF));
F949::run(($l14 + 480) & 0xFFFFFFFF, $t967);
$l19 = 0;
$l30 = 0;
if (((($l78 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B4324; }
$l29 = 0;
$l18 = 0;
goto B4323;
B4324:
$l29 = 0;
$l18 = 0;
$t969 = namespace\__loadI64($l17 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t969 ^ \PHP_INT_MIN)))) { goto B4323; }
$l9 = ((namespace\__loadI32($l17)) + $l25) & 0xFFFFFFFF;
namespace\__storeI32($l14 + 5576, (namespace\__loadI32($l9)));
namespace\__storeI3216($l14 + 5580, (namespace\__loadI3216U($l9 + 4)));
$l18 = (namespace\__loadI328U((($l9 + 4294967295) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U((($l9 + 4294967294) & 0xFFFFFFFF)));
$l29 = (namespace\__loadI64((($l9 + 4294967286) & 0xFFFFFFFF)));
$l30 = (namespace\__loadI64((($l9 + 4294967278) & 0xFFFFFFFF)));
B4323:
$l9 = (namespace\f74(($l14 + 5608) & 0xFFFFFFFF, 24, 2737511259));
namespace\__storeI328($l9 + 17, $l18);
namespace\__storeI328($l9 + 16, $l19);
namespace\__storeI64($l9 + 8, $l29);
namespace\__storeI64($l9, $l30);
namespace\__storeI32($l9 + 18, (namespace\__loadI32($l14 + 5576)));
namespace\__storeI3216($l9 + 22, (namespace\__loadI3216U($l14 + 5580)));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l25 = ($l25 + 24) & 0xFFFFFFFF;
continue 1;
}
B4287:
$t981 = namespace\__loadI64($l14 + 488);
F802::run(($l14 + 5584) & 0xFFFFFFFF, $t981);
continue 1;
}
B4278:
$l6 = (namespace\__loadI64($l14 + 488));
if ((($l6 !== 0))) { goto B4372; }
if ((((namespace\__loadI64($l14 + 5600)) === 0))) { goto B4377; }
namespace\f85((namespace\__loadI6432U($l14 + 5584)));
B4377:
if ((((namespace\__loadI64($l14 + 5624)) === 0))) { goto B4384; }
namespace\f85((namespace\__loadI6432U($l14 + 5608)));
B4384:
$l67 = 0.0;
if ((((namespace\__loadI64($l14 + 496)) === 0))) { goto B4183; }
$l5 = (namespace\__loadI32($l14 + 480));
goto B4184;
B4372:
$l9 = (namespace\__loadI32($l14 + 480));
$l5 = (namespace\__loadI32($l14 + 5608));
$l29 = (namespace\__loadI64($l14 + 5616));
F957::run(($l14 + 5552) & 0xFFFFFFFF, $l9, $l6, (($l29 === 0)) ? 1299392 : $l5, $l29, $l73, $l56, $l67);
if ((((namespace\__loadI64($l14 + 5624)) === 0))) { goto B4406; }
namespace\f85($l5);
B4406:
if ((((namespace\__loadI64($l14 + 496)) === 0))) { goto B4412; }
namespace\f85($l9);
B4412:
$l18 = (namespace\__loadI32($l14 + 5552));
$l30 = (namespace\__loadI64($l14 + 5560));
$l25 = (($l30 === 0)) ? 1299392 : $l18;
$l5 = (namespace\__loadI32($l14 + 5584));
$l29 = (namespace\__loadI64($l14 + 5592));
$l6 = $l111;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l24 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l81 === $l6))) { goto B4433; }
if (((((int)(($l67 > (0.0)))) === 0))) { goto B4438; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN)))) { goto B4187; }
F113::run($l1, $l9, 0.0, $l67);
B4438:
if ((($l55 === $l6))) { goto B4186; }
if ((((namespace\__loadI328U((($l9 + 103) & 0xFFFFFFFF))) === 1))) { goto B4447; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN)))) { goto B4432; }
if ((((namespace\__loadI328U((($l9 + 102) & 0xFFFFFFFF))) === 8))) { goto B4432; }
B4447:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l9 + 104) & 0xFFFFFFFF;
continue 1;
}
B4433:
if ((((namespace\__loadI64($l14 + 5568)) === 0))) { goto B4462; }
namespace\f85($l18);
B4462:
if (((((int)(((namespace\__loadI64($l14 + 5600)) === 0))) === 0))) { goto B4184; }
goto B4183;
B4432:
$l82 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = (\is_int($v64 = $l6 - $l111) ? $v64 : namespace\__sub64($l6, $l111));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4185; }
$t1018 = namespace\__loadI64((($l5 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1019 = F958::run($l1, $l2, $l9, $l25, $l30, $t1018);
$l67 = $l67 + $t1019;
$l6 = $l82;
continue 1;
}
B4190:
namespace\f45(199775997, 3564);
namespace\__trap();
B4189:
namespace\f48(1368755629, 6);
namespace\__trap();
B4188:
namespace\f48(1368755629, 38);
namespace\__trap();
B4187:
namespace\f48(1368755629, 134);
namespace\__trap();
B4186:
namespace\f48(1368755629, 141);
namespace\__trap();
B4185:
namespace\f48(1368755629, 162);
namespace\__trap();
B4184:
namespace\f85($l5);
B4183:
$l72 = $l67 + $l72;
namespace\__storeF64($l14 + 1368, $l72);
$l67 = $l72 - $l70;
B4177:
$l73 = 0.0;
if (((((int)(($l67 >= (0.0)))) === 0))) { goto B4509; }
$l73 = $l67;
if ((($l67 != (0.0)))) { goto B4509; }
$l73 = 0.0;
B4509:
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l33))) { goto B4520; }
$l29 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = ($l83 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t1023 = namespace\__loadI64($l9 + 8);
$l6 = (\is_int($v64 = $t1023 + 1) ? $v64 : namespace\__add64($t1023, 1));
$l9 = ((namespace\__loadI32($l9)) + 17) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B4534; }
$l6 = $l29;
continue 2;
B4534:
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (\ord($__bloodpdfEngineM[$addr]));
$l9 = $l5;
if (((($l25 & 1) === 0))) { continue 1; }
break;
}
break;
}
$t1028 = namespace\__loadI64($l14 + 1360);
F959::run($l83, $l33, $t1028);
goto B4519;
B4520:
$t1029 = namespace\__loadI64($l14 + 1360);
F959::run($l83, $l33, $t1029);
if ((($l73 > $l63))) { goto B4519; }
if ((($l63 != $l63))) { goto B4519; }
$l69 = $l63;
if ((($l73 != $l63))) { goto B4518; }
$l69 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B4518;
B4519:
$l69 = $l73;
B4518:
if ((($l31 === 0))) { goto B4571; }
if ((!(($l111 ^ \PHP_INT_MIN) < ($l81 ^ \PHP_INT_MIN)))) { goto B4574; }
$l70 = 0.0;
$l72 = ($l72 - $l64) - ((($l72 > $l64)) ? $l23 : (0.0));
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B4578; }
$l70 = $l72;
if ((($l72 != (0.0)))) { goto B4578; }
$l70 = 0.0;
B4578:
$l82 = 0;
namespace\__zero24($l14 + 1144);
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l53 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 !== $l29))) { goto B4598; }
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l50 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l49 === $l6))) { goto B4614; }
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l29 = (namespace\__loadI64($l9));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B4612; }
$t1041 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l30 = (\is_int($v64 = $l29 + $t1041) ? $v64 : namespace\__add64($l29, $t1041));
if (((($l30 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B4609; }
$t1043 = namespace\__loadI64($l1 + 736);
$l25 = (namespace\__loadI32((($l9 + 16) & 0xFFFFFFFF)));
if (((($l25 ^ \PHP_INT_MIN) < ($t1043 ^ \PHP_INT_MIN)))) { goto B4613; }
namespace\f48(199775997, 3797);
namespace\__trap();
B4614:
if ((((namespace\__loadI64($l14 + 1520)) === 0))) { goto B4634; }
namespace\f85($l26);
B4634:
namespace\f85($l98 & 4294967295);
if ((($l82 === 0))) { goto B4606; }
$l61 = ((($l81 ^ \PHP_INT_MIN) < ($l111 ^ \PHP_INT_MIN))) ? $l111 : $l81;
$l17 = ($l1 + 4104) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l14 + 1144));
$l66 = (namespace\__loadI32($l14 + 1376));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l111 === $l81))) { goto B4652; }
if ((($l111 !== $l61))) { goto B4651; }
namespace\f48(199775997, 3841);
namespace\__trap();
B4652:
if ((((namespace\__loadI64($l14 + 1160)) === 0))) { goto B4569; }
$l6 = $l19;
goto B4570;
B4651:
$l18 = ($l66 + (namespace\__mul32((($l111 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l18 + 103)) !== 1))) { goto B4666; }
$t1057 = namespace\__loadI64($l1 + 4424);
$l9 = (namespace\__loadI32($l18 + 96));
$l29 = $l9;
if ((!(($l29 ^ \PHP_INT_MIN) < ($t1057 ^ \PHP_INT_MIN)))) { goto B4666; }
$l25 = (($l9 * 584) & 0xFFFFFFFF);
$l6 = $l82;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B4666; }
$l30 = (namespace\__loadI64($l1 + 4424));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B4608; }
namespace\__copy($__bloodpdfEngineM, ($l14 + 480) & 0xFFFFFFFF, $l9, 80);
$l5 = (namespace\__loadI32($l1 + 4416));
if ((((namespace\__loadI64($l1 + 4432)) !== 0))) { goto B4691; }
namespace\__store24($l14 + 5608, 0, $l30, $l5);
F960::run(($l14 + 5608) & 0xFFFFFFFF, $l30, $l30, 399551995);
$l5 = (namespace\__loadI32($l14 + 5608));
$l30 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4416, (namespace\__loadI64($l14 + 5624)), $l30, $l5);
B4691:
F805::run(((($l5 + $l25) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
B4666:
$l111 = (\is_int($v64 = $l111 + 1) ? $v64 : namespace\__add64($l111, 1));
$l29 = (F148::run($l18, $l17));
$l25 = namespace\__mul32((($l29 & 0xFFFFFFFF)), 696);
$l6 = $l82;
$l9 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { continue 2; }
$l30 = (namespace\__loadI64($l1 + 4112));
if ((!(($l29 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B4607; }
namespace\__copy($__bloodpdfEngineM, ($l14 + 480) & 0xFFFFFFFF, $l9, 80);
$l5 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B4733; }
namespace\__store24($l14 + 5608, 0, $l30, $l5);
namespace\f149(($l14 + 5608) & 0xFFFFFFFF, $l30, $l30, 399551995);
$l5 = (namespace\__loadI32($l14 + 5608));
$l30 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l14 + 5624)), $l30, $l5);
B4733:
F805::run(((($l5 + $l25) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l14 + 480) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
B4613:
if (((F950::run(((namespace\__loadI32($l1 + 728)) + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1)) { goto B4605; }
B4612:
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
}
B4609:
namespace\f45(199775997, 3793);
namespace\__trap();
B4608:
namespace\f48(199775997, 3867);
namespace\__trap();
B4607:
namespace\f48(199775997, 3890);
namespace\__trap();
B4606:
if ((((namespace\__loadI64($l14 + 1160)) === 0))) { goto B4569; }
$l6 = (namespace\__loadI6432U($l14 + 1144));
goto B4570;
B4605:
$l33 = (\is_int($v64 = $l95 - $l29) ? $v64 : namespace\__sub64($l95, $l29));
$l33 = ((($l95 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN))) ? 0 : $l33;
$l30 = ((($l30 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l30 : $l61;
$l78 = (\is_int($v64 = $l30 - $l29) ? $v64 : namespace\__sub64($l30, $l29));
$l30 = ((($l30 ^ \PHP_INT_MIN) < ($l78 ^ \PHP_INT_MIN))) ? 0 : $l78;
$l18 = ($l29 & 0xFFFFFFFF);
$l5 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 0))) { continue 2; }
if ((($l33 === 0))) { goto B4796; }
$l72 = (namespace\__loadF64((($l26 + $l5) & 0xFFFFFFFF)));
$l67 = (namespace\__loadF64((($l41 + $l5) & 0xFFFFFFFF)));
$l9 = (namespace\f255(($l14 + 1144) & 0xFFFFFFFF, 80, 399551995));
namespace\__storeI32($l9 + 64, $l25);
namespace\__storeF64($l9 + 24, $l70);
namespace\__storeF64($l9 + 16, $l67);
namespace\__storeF64($l9 + 8, $l64);
namespace\__storeF64($l9, $l72);
namespace\__storeI32($l9 + 76, 4294967295);
$l19 = ($l18 + 1) & 0xFFFFFFFF;
namespace\__storeI32($l9 + 72, $l19);
namespace\__storeI32($l9 + 68, $l18);
namespace\__storeF64($l9 + 56, $l70);
namespace\__storeF64($l9 + 48, $l67);
namespace\__storeF64($l9 + 40, $l64);
namespace\__storeF64($l9 + 32, $l72);
$t1090 = namespace\__loadI64($l14 + 1152);
$l82 = (\is_int($v64 = $t1090 + 1) ? $v64 : namespace\__add64($t1090, 1));
namespace\__storeI64($l14 + 1152, $l82);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : namespace\__add64($l33, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l18 = $l19;
continue 1;
B4796:
break;
}
break;
}
namespace\f48(199775997, 3814);
namespace\__trap();
B4598:
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
$l6 = (namespace\__loadI64($l9));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B4836; }
$t1093 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l30 = (\is_int($v64 = $l6 + $t1093) ? $v64 : namespace\__add64($l6, $t1093));
if (((($l30 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4835; }
$t1095 = namespace\__loadI64($l1 + 736);
$l5 = (namespace\__loadI32((($l9 + 16) & 0xFFFFFFFF)));
if (((($l5 ^ \PHP_INT_MIN) < ($t1095 ^ \PHP_INT_MIN)))) { goto B4845; }
namespace\f48(199775997, 3709);
namespace\__trap();
B4845:
if (((F950::run(((namespace\__loadI32($l1 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1)) { goto B4595; }
B4836:
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
B4835:
break;
}
namespace\f45(199775997, 3705);
namespace\__trap();
B4595:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B4867; }
$l33 = ((($l30 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l30 : $l61;
$l18 = ($l6 & 0xFFFFFFFF);
$l9 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
$l73 = (namespace\__loadF64((($l26 + $l9) & 0xFFFFFFFF)));
$t1103 = namespace\__loadF64((($l41 + $l9) & 0xFFFFFFFF));
$l71 = $l73 + $t1103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l25 = ((((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l67 = $l73;
$l9 = $l25;
$l6 = $l30;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B4888; }
if ((($l95 === $l6))) { goto B4887; }
$l72 = (namespace\__loadF64((($l26 + $l9) & 0xFFFFFFFF)));
if ((($l67 < $l72))) { goto B4886; }
if ((($l72 != $l72))) { goto B4886; }
$l73 = $l72;
if ((($l67 != $l72))) { goto B4885; }
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) | (\unpack('q', \pack('e', $l67))[1]))))[1];
goto B4885;
B4888:
$l72 = $l71 - $l67;
if (((((int)(($l72 >= (0.0)))) === 0))) { goto B4907; }
if ((($l72 != (0.0)))) { goto B4906; }
B4907:
$l72 = 0.0;
B4906:
$l9 = (namespace\f255(($l14 + 1144) & 0xFFFFFFFF, 80, 399551995));
namespace\__storeI32($l9 + 64, $l5);
namespace\__storeF64($l9 + 24, $l70);
namespace\__storeF64($l9 + 16, $l72);
namespace\__storeF64($l9 + 8, $l64);
namespace\__storeF64($l9, $l67);
namespace\__storeI32($l9 + 76, 4294967295);
namespace\__storeI6432($l9 + 72, $l33);
namespace\__storeI32($l9 + 68, $l18);
namespace\__storeF64($l9 + 56, $l70);
namespace\__storeF64($l9 + 48, $l72);
namespace\__storeF64($l9 + 40, $l64);
namespace\__storeF64($l9 + 32, $l67);
$t1113 = namespace\__loadI64($l14 + 1152);
$l82 = (\is_int($v64 = $t1113 + 1) ? $v64 : namespace\__add64($t1113, 1));
namespace\__storeI64($l14 + 1152, $l82);
continue 3;
B4887:
namespace\f48(199775997, 3740);
namespace\__trap();
B4886:
$l73 = $l67;
B4885:
$l25 = ($l9 + 8) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$t1114 = namespace\__loadF64((($l41 + $l9) & 0xFFFFFFFF));
$l72 = $l72 + $t1114;
if ((($l71 > $l72))) { continue 1; }
if ((($l72 != $l72))) { continue 1; }
break;
}
$l71 = (($l71 == $l72)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1]) : $l72;
continue 1;
}
B4867:
break;
}
namespace\f48(199775997, 3718);
namespace\__trap();
B4574:
if ((((namespace\__loadI64($l14 + 1520)) === 0))) { goto B4959; }
namespace\f85($l26);
B4959:
$l6 = $l98 & 4294967295;
goto B4570;
B4571:
if ((((namespace\__loadI64($l14 + 1520)) === 0))) { goto B4968; }
namespace\f85($l26);
B4968:
$l6 = $l98 & 4294967295;
B4570:
namespace\f85($l6);
B4569:
$l61 = (namespace\__loadI64($l1 + 4424));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B4980; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l61))) { goto B4991; }
$l6 = (namespace\__loadI64($l1 + 4424));
if (((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4990; }
namespace\f48(199775997, 3909);
namespace\__trap();
B4991:
if ((($l51 === 0))) { goto B5001; }
namespace\f85($l53);
B5001:
if (((((int)(($l48 === 0))) === 0))) { goto B4979; }
goto B4978;
B4990:
$l9 = (namespace\__loadI32($l1 + 4416));
if ((((namespace\__loadI64($l1 + 4432)) !== 0))) { goto B5012; }
namespace\__store24($l14 + 5608, 0, $l6, $l9);
F960::run(($l14 + 5608) & 0xFFFFFFFF, $l6, $l6, 399551995);
$l9 = (namespace\__loadI32($l14 + 5608));
$l6 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4416, (namespace\__loadI64($l14 + 5624)), $l6, $l9);
B5012:
$l5 = namespace\__mul32((($l20 & 0xFFFFFFFF)), 584);
namespace\__storeI328((((($l9 + $l5) & 0xFFFFFFFF) + 572) & 0xFFFFFFFF), $l57);
namespace\__storeI328((((((namespace\__loadI32($l1 + 4416)) + $l5) & 0xFFFFFFFF) + 573) & 0xFFFFFFFF), $l93);
namespace\__storeF64((((((namespace\__loadI32($l1 + 4416)) + $l5) & 0xFFFFFFFF) + 496) & 0xFFFFFFFF), $l7);
namespace\__storeI328((((((namespace\__loadI32($l1 + 4416)) + $l5) & 0xFFFFFFFF) + 574) & 0xFFFFFFFF), $l77);
namespace\__storeF64((((((namespace\__loadI32($l1 + 4416)) + $l5) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF), $l63);
$l72 = (F956::run(1, $l36, 0.0, $l11, $l8, ($l14 + 1696) & 0xFFFFFFFF, ($l14 + 1168) & 0xFFFFFFFF));
$t1139 = namespace\__loadI64($l1 + 4424);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t1139 ^ \PHP_INT_MIN)))) { goto B4985; }
$t1141 = namespace\__loadI64($l1 + 736);
$l9 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 4416)) + $l5) & 0xFFFFFFFF) + 564) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t1141 ^ \PHP_INT_MIN)))) { goto B4986; }
namespace\__storeI64($l14 + 776, 0);
namespace\__storeI64($l14 + 784, 0);
namespace\__storeI64($l14 + 792, 0);
namespace\__storeI64($l14 + 800, 0);
namespace\__storeI64($l14 + 744, 0);
namespace\__storeI64($l14 + 752, 0);
namespace\__storeI64($l14 + 760, 0);
namespace\__storeI64($l14 + 768, 0);
$t1145 = namespace\__loadI32($l1 + 728);
$l67 = (F956::run(1, ($t1145 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 0.0, $l11, -1.0, ($l14 + 776) & 0xFFFFFFFF, ($l14 + 744) & 0xFFFFFFFF));
$l6 = (namespace\__loadI64($l1 + 4424));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B4987; }
$l9 = (namespace\__loadI32($l1 + 4416));
if (((((int)(($l67 > (0.0)))) === 0))) { goto B5069; }
$t1151 = namespace\__loadI64((((($l9 + $l5) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l67 = $l67 + ($l65 - (namespace\__u64tof(((\is_int($v64 = $t1151 * 20) ? $v64 : namespace\__mul64($t1151, 20))))));
if ((($l72 > $l67))) { goto B5069; }
if ((($l67 != $l67))) { goto B5069; }
if ((($l72 == $l67))) { goto B5078; }
$l72 = $l67;
goto B5069;
B5078:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B5069:
if ((((namespace\__loadI64($l1 + 4432)) !== 0))) { goto B5086; }
namespace\__store24($l14 + 5608, 0, $l6, $l9);
F960::run(($l14 + 5608) & 0xFFFFFFFF, $l6, $l6, 399551995);
$l9 = (namespace\__loadI32($l14 + 5608));
$l6 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4416, (namespace\__loadI64($l14 + 5624)), $l6, $l9);
B5086:
$l30 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
namespace\__storeF64((((($l9 + $l5) & 0xFFFFFFFF) + 512) & 0xFFFFFFFF), $l72);
namespace\__storeI328((((((namespace\__loadI32($l1 + 4416)) + $l5) & 0xFFFFFFFF) + 575) & 0xFFFFFFFF), $l76);
$l6 = $l49;
$l9 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== 0))) { goto B5113; }
$l6 = $l52;
$l9 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B5120; }
$l20 = $l30;
continue 3;
B5120:
$l29 = (namespace\__loadI64($l1 + 4424));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B5126; }
namespace\__storeI64($l14 + 448, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l14 + 440, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l14 + 432, (namespace\__loadI64($l9)));
$l25 = (namespace\__loadI32($l1 + 4416));
if ((((namespace\__loadI64($l1 + 4432)) !== 0))) { goto B5139; }
namespace\__store24($l14 + 5608, 0, $l29, $l25);
F960::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l25 = (namespace\__loadI32($l14 + 5608));
$l29 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4416, (namespace\__loadI64($l14 + 5624)), $l29, $l25);
B5139:
F961::run(((($l25 + $l5) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF, ($l14 + 432) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
B5126:
break;
}
namespace\f48(199775997, 4032);
namespace\__trap();
B5113:
$l29 = (namespace\__loadI64($l1 + 4424));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B5168; }
namespace\__storeI64($l14 + 472, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l14 + 464, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l14 + 456, (namespace\__loadI64($l9)));
$l25 = (namespace\__loadI32($l1 + 4416));
if ((((namespace\__loadI64($l1 + 4432)) !== 0))) { goto B5181; }
namespace\__store24($l14 + 5608, 0, $l29, $l25);
F960::run(($l14 + 5608) & 0xFFFFFFFF, $l29, $l29, 399551995);
$l25 = (namespace\__loadI32($l14 + 5608));
$l29 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4416, (namespace\__loadI64($l14 + 5624)), $l29, $l25);
B5181:
F961::run(((($l25 + $l5) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF, ($l14 + 456) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 24) & 0xFFFFFFFF;
continue 1;
B5168:
break;
}
break;
}
namespace\f48(199775997, 4019);
namespace\__trap();
B4987:
namespace\f48(199775997, 3980);
namespace\__trap();
B4986:
namespace\f48(199775997, 3955);
namespace\__trap();
B4985:
namespace\f48(199775997, 3961);
namespace\__trap();
B4980:
if ((($l51 === 0))) { goto B5221; }
namespace\f85($l53);
B5221:
if ((($l48 === 0))) { goto B4978; }
B4979:
namespace\f85($l50);
B4978:
$l67 = $l94 + $l69;
namespace\__storeF64($l14 + 1368, $l68 + $l67);
F916::run($l1, $l2, $l21, $l34, 1, $l62, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1368) & 0xFFFFFFFF, ($l14 + 1376) & 0xFFFFFFFF);
namespace\__storeI64($l74, (namespace\__loadI64($l14 + 1696)));
namespace\__storeI64($l74 + 8, (namespace\__loadI64($l14 + 1704)));
namespace\__storeI64($l74 + 16, (namespace\__loadI64($l14 + 1712)));
namespace\__storeI64($l74 + 24, (namespace\__loadI64($l14 + 1720)));
namespace\__storeF64($l14 + 736, $l85);
namespace\__storeF64($l14 + 728, $l91);
namespace\__storeF64($l14 + 720, $l84);
namespace\__storeF64($l14 + 712, $l90);
namespace\__storeI64($l14 + 648, (namespace\__loadI64($l14 + 5456)));
namespace\__storeI64($l14 + 656, (namespace\__loadI64($l14 + 5464)));
namespace\__storeI64($l14 + 664, (namespace\__loadI64($l14 + 5472)));
namespace\__storeI64($l14 + 672, (namespace\__loadI64($l14 + 5480)));
$l72 = (namespace\__loadF64($l14 + 1368));
$l9 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l14 + 648) & 0xFFFFFFFF));
namespace\__storeI64($l14 + 624, 0);
namespace\__storeI64($l14 + 616, 0);
namespace\__storeF64($l14 + 640, $l72);
namespace\__storeF64($l14 + 632, $l62);
F146::run(($l14 + 1040) & 0xFFFFFFFF, 6, ($l14 + 616) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1376) & 0xFFFFFFFF);
if ((($l35 === 0))) { goto B5263; }
namespace\f85($l32);
B5263:
if (($l10)) { goto B5269; }
$l6 = (F148::run(($l14 + 1040) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
$l20 = (namespace\__loadI64($l1 + 4112));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B5268; }
$l9 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B5280; }
namespace\__store24($l14 + 5608, 0, $l20, $l9);
namespace\f149(($l14 + 5608) & 0xFFFFFFFF, $l20, $l20, 399551995);
$l9 = (namespace\__loadI32($l14 + 5608));
$l20 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l14 + 5624)), $l20, $l9);
B5280:
$l9 = ($l9 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64((($l9 + 184) & 0xFFFFFFFF), $l67);
namespace\__storeF64((($l9 + 176) & 0xFFFFFFFF), $l62);
namespace\__storeF64((($l9 + 168) & 0xFFFFFFFF), $l68);
namespace\__storeI64((($l9 + 160) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l9 + 152) & 0xFFFFFFFF), 1);
B5269:
if ((($l3 === 4294967295))) { goto B5306; }
F871::run($l1, ($l14 + 1040) & 0xFFFFFFFF, $l3, ($l14 + 5432) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l14 + 5448)) < 1))) { goto B5310; }
namespace\f64(($l14 + 5432) & 0xFFFFFFFF);
B5310:
F962::run($l1, $l2, ($l14 + 1040) & 0xFFFFFFFF);
$l9 = ($l14 + 1040) & 0xFFFFFFFF;
goto B212;
B5306:
$l9 = ($l14 + 1040) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14 + 5448)) < 1))) { goto B212; }
namespace\f64(($l14 + 5432) & 0xFFFFFFFF);
goto B212;
B5268:
namespace\f48(199775997, 4088);
namespace\__trap();
B3517:
$l36 = ((namespace\f272($l61, 16, 399551995)) & 0xFFFFFFFF);
$l17 = ((namespace\f272($l61, 16, 399551995)) & 0xFFFFFFFF);
$l18 = ($l56 + (namespace\__mul32((($l81 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l66 = ($l18 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l66)) === 0))) { goto B5336; }
F963::run(($l14 + 1432) & 0xFFFFFFFF, 1);
if (($l75)) { goto B5335; }
if ((((namespace\__loadI64($l66)) === 0))) { goto B5334; }
$l30 = (namespace\__loadI64((namespace\__loadI32($l18)) + 8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l30))) { goto B5352; }
if ((((namespace\__loadI64($l66)) === 0))) { goto B3514; }
$l9 = (namespace\__loadI32($l18));
$t1226 = namespace\__loadI64($l9 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t1226 ^ \PHP_INT_MIN)))) { goto B3513; }
$l9 = ((namespace\__loadI32($l9)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l20 = (namespace\__loadI6416U($l9 + 20));
$l5 = (namespace\__loadI32($l9 + 4));
$l29 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = $l29;
if (((namespace\__loadI328U($l9 + 25)) & 1)) { continue 1; }
$l25 = 0;
$t1233 = namespace\__loadI64($l1 + 2432);
$l9 = (namespace\__loadI32($l9));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t1233 ^ \PHP_INT_MIN)))) { goto B5377; }
$l25 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B5377:
$t1238 = namespace\__loadI64($l1 + 736);
if ((!(($l25 ^ \PHP_INT_MIN) < ($t1238 ^ \PHP_INT_MIN)))) { goto B3512; }
$t1240 = namespace\__loadI32($l1 + 728);
F566::run(($l14 + 1416) & 0xFFFFFFFF, ((($t1240 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2696) & 0xFFFFFFFF);
$l6 = $l5;
$l20 = (\is_int($v64 = $l20 + $l6) ? $v64 : namespace\__add64($l20, $l6));
$l20 = ((($l20 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l20 : $l61;
$l6 = (\is_int($v64 = $l20 - $l6) ? $v64 : namespace\__sub64($l20, $l6));
$l6 = ((($l20 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l9 = ($l36 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B5400; }
$l6 = $l29;
continue 2;
B5400:
F567::run(($l14 + 600) & 0xFFFFFFFF, $l9, ($l14 + 1416) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l14 + 608)));
namespace\__storeI64($l9, (namespace\__loadI64($l14 + 600)));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
B5352:
$l78 = (namespace\__loadI64($l66));
$l33 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l33 === $l78))) { goto B5335; }
$l82 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
$t1246 = namespace\__loadI32($l18);
$l19 = ((($l33 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$l30 = (namespace\__loadI64((((($t1246 + $l19) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l30))) { goto B5433; }
$l33 = $l82;
continue 2;
B5433:
$l9 = ((namespace\__loadI32($l18)) + $l19) & 0xFFFFFFFF;
$t1250 = namespace\__loadI64($l9 + 8);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t1250 ^ \PHP_INT_MIN)))) { goto B3511; }
$l9 = ((namespace\__loadI32($l9)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l29 = (namespace\__loadI6416U($l9 + 20));
$l5 = (namespace\__loadI32($l9 + 4));
$l25 = (namespace\__loadI32($l9));
$l20 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = $l20;
if (((namespace\__loadI328U($l9 + 25)) & 1)) { continue 1; }
$l6 = $l20;
$t1258 = namespace\__loadI6416U($l9 + 22);
$t1259 = namespace\__loadI64($l66);
if ((namespace\__ltu64(((\is_int($v64 = $l33 + $t1258) ? $v64 : namespace\__add64($l33, $t1258))), $t1259))) { continue 1; }
$l9 = 0;
$t1261 = namespace\__loadI64($l1 + 2432);
if ((!(($l25 ^ \PHP_INT_MIN) < ($t1261 ^ \PHP_INT_MIN)))) { goto B5463; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B5463:
$t1265 = namespace\__loadI64($l1 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t1265 ^ \PHP_INT_MIN)))) { goto B3510; }
$t1267 = namespace\__loadI32($l1 + 728);
F566::run(($l14 + 1400) & 0xFFFFFFFF, ((($t1267 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 2728) & 0xFFFFFFFF);
$l6 = $l5;
$l29 = (\is_int($v64 = $l29 + $l6) ? $v64 : namespace\__add64($l29, $l6));
$l29 = ((($l29 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l29 : $l61;
$l6 = (\is_int($v64 = $l29 - $l6) ? $v64 : namespace\__sub64($l29, $l6));
$l6 = ((($l29 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l9 = ($l17 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B5484; }
$l6 = $l20;
continue 2;
B5484:
F567::run(($l14 + 584) & 0xFFFFFFFF, $l9, ($l14 + 1400) & 0xFFFFFFFF);
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l14 + 592)));
namespace\__storeI64($l9, (namespace\__loadI64($l14 + 584)));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l9 = ($l9 + 16) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
B5336:
F963::run(($l14 + 1432) & 0xFFFFFFFF, 0);
B5335:
$l81 = (\is_int($v64 = $l81 + 1) ? $v64 : namespace\__add64($l81, 1));
$l9 = (namespace\f74(($l14 + 1480) & 0xFFFFFFFF, 24, 399551995));
namespace\__store24($l9, $l61, $l61, $l36);
$l9 = (namespace\f74(($l14 + 1456) & 0xFFFFFFFF, 24, 399551995));
namespace\__store24($l9, $l61, $l61, $l17);
continue 1;
B5334:
break;
}
namespace\f48(199775997, 3001);
namespace\__trap();
B3514:
namespace\f48(199775997, 3007);
namespace\__trap();
B3513:
namespace\f48(199775997, 3007);
namespace\__trap();
B3512:
namespace\f48(199775997, 3026);
namespace\__trap();
B3511:
namespace\f48(199775997, 3071);
namespace\__trap();
B3510:
namespace\f48(199775997, 3099);
namespace\__trap();
B3008:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
if (((((int)(((namespace\__loadF64($l9)) > (0.0)))) === 0))) { continue 1; }
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
continue 1;
}
B1528:
namespace\f552(($l14 + 288) & 0xFFFFFFFF, $l18, $l92);
if ((((namespace\__loadI64($l14 + 288)) !== 1))) { goto B1527; }
$l29 = (namespace\__loadI64($l14 + 296));
$l72 = \unpack('e', \pack('q', $l29))[1];
if ((($l72 > (0.0)))) { goto B5554; }
if (((($l26 & ((int)(($l72 >= (0.0))))) === 0))) { goto B1527; }
B5554:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B1524; }
$l18 = ($l31 + $l25) & 0xFFFFFFFF;
namespace\__storeI64($l18, 1);
namespace\__storeI64((($l18 + 8) & 0xFFFFFFFF), $l29);
B1527:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B5569; }
namespace\f552(($l14 + 272) & 0xFFFFFFFF, ($l41 + $l9) & 0xFFFFFFFF, $l92);
if ((((namespace\__loadI64($l14 + 272)) !== 1))) { goto B5569; }
$l29 = (namespace\__loadI64($l14 + 280));
$l72 = \unpack('e', \pack('q', $l29))[1];
if (((((int)(($l72 > (0.0)))) === 0))) { goto B5569; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B1523; }
$l18 = ($l66 + $l5) & 0xFFFFFFFF;
$l67 = (namespace\__loadF64($l18));
if (((((int)(($l67 > $l72))) === 0))) { goto B5584; }
$l63 = $l67;
goto B5583;
B5584:
$l63 = $l72;
if ((($l67 != $l72))) { goto B5583; }
$l63 = \unpack('e', \pack('q', ($l29 & (\unpack('q', \pack('e', $l67))[1]))))[1];
B5583:
namespace\__storeF64($l18, $l63);
$l18 = ($l17 + $l5) & 0xFFFFFFFF;
$l67 = (namespace\__loadF64($l18));
if (((((int)(($l67 > $l72))) === 0))) { goto B5600; }
$l72 = $l67;
goto B5599;
B5600:
if ((($l67 != $l72))) { goto B5599; }
$l72 = \unpack('e', \pack('q', ($l29 & (\unpack('q', \pack('e', $l67))[1]))))[1];
B5599:
namespace\__storeF64($l18, $l72);
B5569:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l25 = ($l25 + 16) & 0xFFFFFFFF;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B1524:
namespace\f48(199775997, 1403);
namespace\__trap();
B1523:
namespace\f48(199775997, 1433);
namespace\__trap();
B213:
F955::run($l56, $l55, $l54);
if (($l24)) { goto B5629; }
if ((($l61 === 0))) { goto B5629; }
$l6 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if ((($l6 === 0))) { goto B211; }
$l67 = $l67 + ($l23 * (namespace\__u64tof($l6)));
B5629:
$l63 = 0.0;
$l73 = $l72 - $l73;
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B5640; }
$l63 = $l73;
if ((($l73 != (0.0)))) { goto B5640; }
$l63 = 0.0;
B5640:
$l67 = (F956::run(1, $l17, $l67, $l63, $l8, ($l14 + 1976) & 0xFFFFFFFF, ($l14 + 1944) & 0xFFFFFFFF));
if (((($l12 & 255) !== 1))) { goto B5651; }
$l63 = 0.0;
$l73 = $l13 - $l65;
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B5655; }
$l63 = $l73;
if ((($l73 != (0.0)))) { goto B5655; }
$l63 = 0.0;
B5655:
if ((($l67 > $l63))) { goto B5651; }
if ((($l67 == $l63))) { goto B5666; }
$l67 = $l63;
goto B5651;
B5666:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l63))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B5651:
namespace\__zero24($l14 + 1920);
namespace\__storeI64($l14 + 1912, 0);
if ((($l34 !== 0))) { goto B5679; }
$l63 = 0.0;
$l65 = $l65 + $l67;
$l67 = $l65 + (0.0);
namespace\__storeF64($l14 + 1912, $l67);
goto B5678;
B5679:
F916::run($l1, $l2, $l32, $l34, 0, $l72, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1912) & 0xFFFFFFFF, ($l14 + 1920) & 0xFFFFFFFF);
$l65 = $l65 + $l67;
$l63 = (namespace\__loadF64($l14 + 1912));
namespace\__storeF64($l14 + 1912, $l65 + $l63);
F916::run($l1, $l2, $l32, $l34, 1, $l72, $l8, ($l14 + 5432) & 0xFFFFFFFF, ($l14 + 1912) & 0xFFFFFFFF, ($l14 + 1920) & 0xFFFFFFFF);
$l67 = (namespace\__loadF64($l14 + 1912));
B5678:
namespace\__storeI64($l36 + 24, (namespace\__loadI64($l14 + 2000)));
namespace\__storeI64($l36 + 16, (namespace\__loadI64($l14 + 1992)));
namespace\__storeI64($l36 + 8, (namespace\__loadI64($l14 + 1984)));
namespace\__storeI64($l36, (namespace\__loadI64($l14 + 1976)));
namespace\__storeI64($l66, (namespace\__loadI64($l14 + 1944)));
namespace\__storeI64($l66 + 8, (namespace\__loadI64($l14 + 1952)));
namespace\__storeI64($l66 + 16, (namespace\__loadI64($l14 + 1960)));
namespace\__storeI64($l66 + 24, (namespace\__loadI64($l14 + 1968)));
namespace\__storeI64($l14 + 840, (namespace\__loadI64($l14 + 5456)));
namespace\__storeI64($l14 + 848, (namespace\__loadI64($l14 + 5464)));
namespace\__storeI64($l14 + 856, (namespace\__loadI64($l14 + 5472)));
namespace\__storeI64($l14 + 864, (namespace\__loadI64($l14 + 5480)));
$l9 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l14 + 840) & 0xFFFFFFFF));
namespace\__storeI64($l14 + 816, 0);
namespace\__storeI64($l14 + 808, 0);
namespace\__storeF64($l14 + 832, $l67);
namespace\__storeF64($l14 + 824, $l72);
F146::run(($l14 + 1808) & 0xFFFFFFFF, 6, ($l14 + 808) & 0xFFFFFFFF, $l4, $l9, 0, 0, ($l14 + 1920) & 0xFFFFFFFF);
if ((($l35 === 0))) { goto B5728; }
namespace\f85($l32);
B5728:
if ((($l34 === 0))) { goto B5733; }
$l6 = (F148::run(($l14 + 1808) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
$l20 = (namespace\__loadI64($l1 + 4112));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B210; }
$l9 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B5744; }
namespace\__store24($l14 + 5608, 0, $l20, $l9);
namespace\f149(($l14 + 5608) & 0xFFFFFFFF, $l20, $l20, 399551995);
$l9 = (namespace\__loadI32($l14 + 5608));
$l20 = (namespace\__loadI64($l14 + 5616));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l14 + 5624)), $l20, $l9);
B5744:
$l9 = ($l9 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
namespace\__storeF64((($l9 + 184) & 0xFFFFFFFF), $l65);
namespace\__storeF64((($l9 + 176) & 0xFFFFFFFF), $l72);
namespace\__storeF64((($l9 + 168) & 0xFFFFFFFF), $l63);
namespace\__storeI64((($l9 + 160) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l9 + 152) & 0xFFFFFFFF), 1);
B5733:
if ((($l3 === 4294967295))) { goto B5770; }
F871::run($l1, ($l14 + 1808) & 0xFFFFFFFF, $l3, ($l14 + 5432) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l14 + 5448)) < 1))) { goto B5774; }
namespace\f64(($l14 + 5432) & 0xFFFFFFFF);
B5774:
F962::run($l1, $l2, ($l14 + 1808) & 0xFFFFFFFF);
$l9 = ($l14 + 1808) & 0xFFFFFFFF;
goto B212;
B5770:
$l9 = ($l14 + 1808) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l14 + 5448)) < 1))) { goto B212; }
namespace\f64(($l14 + 5432) & 0xFFFFFFFF);
B212:
namespace\__copy($__bloodpdfEngineM, $l0, $l9, 104);
$__bloodpdfEngineG0 = ($l14 + 5632) & 0xFFFFFFFF;
return;
B211:
namespace\f45(199775997, 450);
namespace\__trap();
B210:
namespace\f48(199775997, 562);
namespace\__trap();
}
}
