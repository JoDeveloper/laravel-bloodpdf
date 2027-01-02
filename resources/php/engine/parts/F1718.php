<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1718 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l5 = ($__bloodpdfEngineG0 - 12736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 256) & 0xFFFFFFFF;
$l7 = ($l0 + 3040) & 0xFFFFFFFF;
$l8 = ($l0 + 2504) & 0xFFFFFFFF;
$l9 = ($l0 + 3016) & 0xFFFFFFFF;
$l10 = ($l0 + 2992) & 0xFFFFFFFF;
$l11 = ($l0 + 2968) & 0xFFFFFFFF;
$l12 = ($l0 + 2944) & 0xFFFFFFFF;
$l13 = ($l0 + 2920) & 0xFFFFFFFF;
$l14 = ($l0 + 2896) & 0xFFFFFFFF;
$l15 = ($l0 + 2872) & 0xFFFFFFFF;
$l16 = ($l0 + 2848) & 0xFFFFFFFF;
$l17 = ($l0 + 2824) & 0xFFFFFFFF;
$l18 = ($l0 + 2800) & 0xFFFFFFFF;
$l19 = ($l0 + 2776) & 0xFFFFFFFF;
$l20 = ($l0 + 2752) & 0xFFFFFFFF;
$l21 = ($l0 + 2728) & 0xFFFFFFFF;
$l22 = ($l0 + 2704) & 0xFFFFFFFF;
$l23 = ($l0 + 2680) & 0xFFFFFFFF;
$l24 = ($l0 + 2656) & 0xFFFFFFFF;
$l25 = ($l0 + 2584) & 0xFFFFFFFF;
$l26 = ($l0 + 2376) & 0xFFFFFFFF;
$l27 = ($l0 + 776) & 0xFFFFFFFF;
$l28 = ($l0 + 2248) & 0xFFFFFFFF;
$l29 = ($l0 + 2120) & 0xFFFFFFFF;
$l30 = ($l0 + 1992) & 0xFFFFFFFF;
$l31 = ($l0 + 1864) & 0xFFFFFFFF;
$l32 = ($l0 + 1736) & 0xFFFFFFFF;
$l33 = ($l0 + 1608) & 0xFFFFFFFF;
$l34 = ($l0 + 1480) & 0xFFFFFFFF;
$l35 = ($l0 + 3072) & 0xFFFFFFFF;
$l36 = ($l0 + 3064) & 0xFFFFFFFF;
$l37 = ($l0 + 2632) & 0xFFFFFFFF;
$l38 = ($l0 + 2608) & 0xFFFFFFFF;
$l39 = ($l0 + 2560) & 0xFFFFFFFF;
$l40 = (namespace\__loadI64($l1 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l41 === 0))) { goto B70; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
namespace\__storeI64($l4 + 8, $l41);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l42 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (((($l41 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l43 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l44 = $l43;
if ((!(($l44 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { continue 1; }
if (($addr = $l42 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l42 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l46 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l42 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l42 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l47 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l48 = ($l47 + ((($l43 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l48 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = (\ord($__bloodpdfEngineM[$addr]));
if ($t11 === 0) { goto B96; } elseif ($t11 === 1) { goto B69; } else { goto B68; }
B96:
$l49 = ($l47 + 24) & 0xFFFFFFFF;
$l50 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l42 = ($l49 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 !== $l41))) { goto B116; }
$l41 = $l40;
goto B113;
B116:
if ((((namespace\__loadI328U((($l42 + 2) & 0xFFFFFFFF))) !== 1))) { goto B123; }
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l51 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B122; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l51 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = (int)(($l52 < -6917529027641081856));
if ((((($l53) ? (((($l52 >> 56) & 255)) & 31) : $t20) !== 4))) { goto B123; }
$t22 = namespace\__loadI32($l51);
$l51 = ($l53) ? $l51 : $t22;
if ((((namespace\f21($l51, 1055995, 4)) === 0))) { goto B112; }
if ((((namespace\f21($l51, 1062033, 4)) === 0))) { goto B112; }
if ((((namespace\f21($l51, 1050021, 4)) === 0))) { goto B113; }
if ((((namespace\f21($l51, 1061911, 4)) === 0))) { goto B113; }
B123:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l42 = ($l42 + 28) & 0xFFFFFFFF;
continue 1;
B122:
break;
}
namespace\f48(203952207, 63);
namespace\__trap();
B113:
F864::run($l5);
namespace\__copy($__bloodpdfEngineM, ($l5 + 9584) & 0xFFFFFFFF, $l5, 3152);
namespace\__storeI328($l5 + 12643, 0);
if (($l50 & 1)) { goto B183; }
namespace\__zero24($l5 + 9560);
$l52 = (F334::run($l6, 1248968));
if (((($l52 & 255) !== 1))) { goto B189; }
$l52 = (($l52 >> 32) & 4294967295);
$t34 = namespace\__loadI64($l0 + 416);
if (((($l52 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B194; }
namespace\f48(203952207, 119);
namespace\__trap();
B194:
$l51 = ((namespace\__loadI32($l0 + 408)) + (namespace\__mul32((($l52 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l42 = (namespace\__loadI32($l51));
$l52 = (namespace\__loadI64($l51 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 === 0))) { goto B189; }
$t40 = namespace\__loadI64($l0 + 392);
$l51 = (namespace\__loadI32($l42));
if ((!(($l51 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN)))) { goto B180; }
$l51 = ((namespace\__loadI32($l0 + 384)) + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l51 + 136)))) { goto B217; }
if ((((namespace\__loadI64($l51 + 8)) !== 1))) { goto B217; }
if (((((F1719::run((namespace\__loadI32($l51)))) & 1) === 0))) { goto B217; }
F1024::run(($l5 + 9560) & 0xFFFFFFFF, $l51);
B217:
$l52 = (\is_int($v64 = $l52 + -1) ? $v64 : namespace\__add64($l52, -1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
B189:
$l42 = (namespace\__loadI32($l0 + 432));
$l52 = (namespace\__loadI64($l0 + 440));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 === 0))) { goto B241; }
$t54 = namespace\__loadI64($l0 + 392);
$l51 = (namespace\__loadI32($l42));
if ((!(($l51 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN)))) { goto B179; }
$l51 = ((namespace\__loadI32($l0 + 384)) + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l51 + 136)))) { goto B251; }
if ((((namespace\__loadI64($l51 + 8)) !== 1))) { goto B251; }
$l53 = (namespace\__loadI32($l51));
if ((((namespace\__loadI64($l53 + 104)) !== 1))) { goto B251; }
if ((((namespace\__loadI328U((namespace\__loadI32($l53 + 96)))) !== 10))) { goto B251; }
if ((((namespace\__loadI64((($l53 + 32) & 0xFFFFFFFF))) !== 0))) { goto B251; }
if ((((namespace\__loadI64((($l53 + 56) & 0xFFFFFFFF))) !== 0))) { goto B251; }
F1024::run(($l5 + 9560) & 0xFFFFFFFF, $l51);
B251:
$l52 = (\is_int($v64 = $l52 + -1) ? $v64 : namespace\__add64($l52, -1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
B241:
if ((((namespace\__loadI64($l5 + 9568)) !== 0))) { goto B182; }
$t74 = namespace\__loadI32($l5 + 9560);
$t75 = namespace\__loadI64($l5 + 9576);
F1720::run($t74, 0, $t75);
B183:
$l54 = 1;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B181; }
goto B173;
B182:
namespace\__zero24($l5 + 9536);
F864::run($l5);
$l55 = (namespace\__loadF64($l0 + 3088));
$l56 = (namespace\__loadF64($l0 + 3080));
$l57 = (namespace\__loadF64($l0 + 3072));
$l58 = (namespace\__loadF64($l0 + 3064));
namespace\__copy($__bloodpdfEngineM, ($l5 + 3152) & 0xFFFFFFFF, $l5, 3152);
$l54 = 0;
$l42 = (F1027::run(($l5 + 9584) & 0xFFFFFFFF, ($l5 + 3152) & 0xFFFFFFFF, ($l5 + 9560) & 0xFFFFFFFF, $l1, $l43, $l27, $l58, $l57, $l56, $l55, $l56, $l55, ($l5 + 9536) & 0xFFFFFFFF, 0, $l8));
namespace\f888(($l5 + 3152) & 0xFFFFFFFF);
$t82 = namespace\__loadI32($l5 + 9536);
$t83 = namespace\__loadI64($l5 + 9544);
$t84 = namespace\__loadI64($l5 + 9552);
F482::run($t82, $t83, $t84);
$t85 = namespace\__loadI32($l5 + 9560);
$t86 = namespace\__loadI64($l5 + 9568);
$t87 = namespace\__loadI64($l5 + 9576);
F1720::run($t85, $t86, $t87);
$l55 = (namespace\__loadF64($l5 + 12416));
namespace\__storeF64($l0 + 3064, $l55);
$l56 = (namespace\__loadF64($l5 + 12424));
namespace\__storeF64($l0 + 3072, ((namespace\__loadI328U($l5 + 12658))) ? ($l55 * $l56) : $l56);
$l45 = ($l42 & 1) ? $l43 : $l45;
if (((($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B174; }
B181:
$l41 = 0;
namespace\__zero24($l5 + 9512);
$l42 = 0;
$l52 = 0;
$l59 = (F334::run($l6, 1249208));
if (((($l59 & 255) !== 1))) { goto B336; }
$l41 = (($l59 >> 32) & 4294967295);
$t94 = namespace\__loadI64($l0 + 416);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t94 ^ \PHP_INT_MIN)))) { goto B178; }
$l42 = ((namespace\__loadI32($l0 + 408)) + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l60 = (namespace\__loadI32($l42));
$l61 = (namespace\__loadI64($l42 + 8));
$l62 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l42 = ($l60 + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l63 = (namespace\__loadI32($l0 + 392));
$l64 = (namespace\__loadI32($l0 + 384));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l41))) { goto B360; }
$l51 = (namespace\__loadI32($l42));
if ((($l51 >= $l63))) { goto B177; }
$l51 = ($l64 + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l59 = (namespace\__loadI64($l51 + 8));
$l52 = (\is_int($v64 = $l59 + -1) ? $v64 : namespace\__add64($l59, -1));
if (((($l59 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B176; }
$l53 = (namespace\__loadI32($l51));
$l49 = ($l52 & 0xFFFFFFFF);
if (((((F1719::run(($l53 + (($l49 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 1) === 0))) { goto B376; }
if ((((1 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B376; }
$t110 = $l49;
if ($t110 === 0) { goto B375; } elseif ($t110 === 1) { goto B385; } else { goto B375; }
B385:
$l52 = (namespace\__loadI64($l53 + 16));
$t112 = namespace\__loadI64($l53 + 8);
$l49 = (int)(($l52 < -6917529027641081856));
if ((((($l49) ? (((($l52 >> 56) & 255)) & 31) : $t112) !== 4))) { goto B376; }
$t114 = namespace\__loadI32($l53);
if (((namespace\f21(($l49) ? $l53 : $t114, 1055995, 4)))) { goto B376; }
if (((F1719::run($l53)) & 1)) { goto B375; }
B376:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
B375:
break;
}
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l42 = (namespace\__loadI328U($l51 + 136));
F1024::run(($l5 + 9512) & 0xFFFFFFFF, $l51);
$l62 = ($l42 ^ 1) | $l62;
continue 1;
B360:
break;
}
if (($l62 & 1)) { goto B175; }
$l41 = (namespace\__loadI64($l5 + 9528));
$l52 = (namespace\__loadI64($l5 + 9520));
$l42 = (namespace\__loadI32($l5 + 9512));
B336:
F1720::run($l42, $l52, $l41);
if (($l50 & $l54)) { goto B173; }
goto B174;
B180:
namespace\f48(203952207, 126);
namespace\__trap();
B179:
namespace\f48(203952207, 160);
namespace\__trap();
B178:
namespace\f48(203952207, 286);
namespace\__trap();
B177:
namespace\f48(203952207, 293);
namespace\__trap();
B176:
namespace\f45(203952207, 311);
namespace\__trap();
B175:
namespace\__copy($__bloodpdfEngineM, $l5, ($l5 + 9584) & 0xFFFFFFFF, 3152);
F130::run($l5);
namespace\__copy($__bloodpdfEngineM, ($l5 + 6360) & 0xFFFFFFFF, $l5, 3152);
namespace\__storeI64($l5 + 6336, 0);
namespace\__storeI64($l5 + 6344, 0);
namespace\__storeI64($l5 + 6352, 0);
$t125 = namespace\__loadF64($l0 + 3064);
$t126 = namespace\__loadF64($l0 + 3072);
$l55 = (namespace\__loadF64($l0 + 3080));
$l56 = (namespace\__loadF64($l0 + 3088));
$l42 = (F1027::run(($l5 + 9584) & 0xFFFFFFFF, ($l5 + 6360) & 0xFFFFFFFF, ($l5 + 9512) & 0xFFFFFFFF, $l1, $l43, $l27, $t125, $t126, $l55, $l56, $l55, $l56, ($l5 + 6336) & 0xFFFFFFFF, 0, $l8));
$t130 = namespace\__loadI32($l5 + 6336);
$t131 = namespace\__loadI64($l5 + 6344);
$t132 = namespace\__loadI64($l5 + 6352);
F482::run($t130, $t131, $t132);
namespace\f888(($l5 + 6360) & 0xFFFFFFFF);
$t133 = namespace\__loadI32($l5 + 9512);
$t134 = namespace\__loadI64($l5 + 9520);
$t135 = namespace\__loadI64($l5 + 9528);
F1720::run($t133, $t134, $t135);
$l45 = ($l42 & 1) ? $l43 : $l45;
B174:
namespace\__copy($__bloodpdfEngineM, $l5, ($l5 + 9584) & 0xFFFFFFFF, 3152);
$l51 = (F134::run($l3, $l5));
$l41 = (namespace\__loadI64($l0 + 2568));
if ((!(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B475; }
$l42 = (namespace\__loadI32($l0 + 2560));
if ((((namespace\__loadI64($l0 + 2576)) !== 0))) { goto B482; }
namespace\__store24($l5, 0, $l41, $l42);
namespace\f579($l5, $l41, $l41, 407904415);
$l42 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2560, (namespace\__loadI64($l5 + 16)), $l41, $l42);
B482:
namespace\__storeI32((($l42 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l51);
goto B172;
B475:
namespace\f48(203952207, 402);
namespace\__trap();
B173:
namespace\f888(($l5 + 9584) & 0xFFFFFFFF);
B172:
if ((($l46 > 127))) { continue 2; }
if ((((namespace\__loadI64($l0 + 3048)) === 0))) { goto B511; }
namespace\__storeI64($l0 + 3048, 0);
B511:
$l42 = ($l48 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l42 = (namespace\__loadI32($l42));
if ((($l42 === 4294967295))) { goto B519; }
namespace\__storeI32((namespace\f69($l7, 4, 407904415)), $l42);
if ((!(($l42 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B518; }
$l42 = ((($l47 + ((($l42 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
B519:
$l53 = ($l46 + 1) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l0 + 3048));
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { continue 3; }
$l47 = (namespace\__loadI32((((namespace\__loadI32($l7)) + $l51) & 0xFFFFFFFF)));
$l42 = (namespace\f69($l4, 16, 407904415));
namespace\__storeI32($l42 + 12, $l45);
namespace\__storeI32($l42 + 8, $l53);
namespace\__storeI32($l42 + 4, $l43);
namespace\__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
continue 1;
}
B518:
namespace\f48(203952207, 440);
namespace\__trap();
B112:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l50 = 1;
continue 1;
}
B70:
$__bloodpdfEngineG0 = ($l5 + 12736) & 0xFFFFFFFF;
return;
B69:
namespace\__zero24($l5 + 6304);
namespace\__storeI64($l5 + 6328, 4294967295);
if (($addr = $l0 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l42 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN)))) { goto B571; }
if (($addr = $l0 + 2560) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t160 = namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (($addr = $l0 + 2608) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2632) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l51 = (F1014::run($l1, $l2, $l0, $l43, $l42, $l45, $t160, 1, (($l41 === 0)) ? 1299584 : $t161, $l41, (($l52 === 0)) ? 1299584 : $t163, $l52, ($l5 + 6304) & 0xFFFFFFFF));
if ((($l51 === 4294967295))) { goto B578; }
if (($addr = $l0 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B576; }
if (($addr = $l0 + 2560) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l42 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2576) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B604; }
namespace\__store24($l5, 0, $l41, $l42);
namespace\f579($l5, $l41, $l41, 407904415);
$l42 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2560, (namespace\__loadI64($l5 + 16)), $l41, $l42);
B604:
namespace\__storeI32((($l42 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l51);
goto B577;
B578:
if (($addr = $l0 + 3080) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t176 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = (F1013::run($l1, $l2, $l0, $l43, $l42, $l45, 1299584, 0, ($l5 + 6304) & 0xFFFFFFFF, 1, $l36, $l35, $t175, $t176, $l3, $l39, $l34, $l33, $l32, $l31, $l30, $l29, $l28, $l27, $l26, $l25, $l38, $l37, $l24, $l23, $l22, $l21, $l20, $l19, $l18, $l17, $l16, $l15, $l14, $l13, $l12, $l11, $l10, $l9, $l8));
F514::run(0, 0, 0);
$l45 = ($l42 & 1) ? $l43 : $l45;
B577:
if ((($l46 > 127))) { continue 1; }
if (($addr = $l48 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l42 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l42 === 4294967295))) { continue 1; }
if (($addr = $l0 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l44 ^ \PHP_INT_MIN) < ($t181 ^ \PHP_INT_MIN)))) { goto B643; }
if (($addr = $l0 + 2560) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($addr = $l0 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B652; }
namespace\__storeI64($l0 + 3048, 0);
B652:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l42 === 4294967295))) { goto B664; }
$l41 = $l42;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B663; }
$l51 = ($l47 + ((($l42 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B670; }
namespace\__storeI32((namespace\f69($l7, 4, 407904415)), $l42);
goto B661;
B670:
if (($addr = $l0 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l41 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B662; }
namespace\f48(203952207, 686);
namespace\__trap();
B664:
$l53 = ($l46 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { continue 3; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l47 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l51) & 0xFFFFFFFF)));
$l42 = (namespace\f69($l4, 16, 407904415));
namespace\__storeI32($l42 + 12, $l45);
namespace\__storeI32($l42 + 8, $l53);
namespace\__storeI32($l42 + 4, $l43);
namespace\__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
continue 1;
}
B663:
namespace\f48(203952207, 680);
namespace\__trap();
B662:
if (($addr = $l0 + 2560) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l53 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2576) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B718; }
namespace\__store24($l5, 0, $l52, $l53);
namespace\f579($l5, $l52, $l52, 407904415);
$l53 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2560, (namespace\__loadI64($l5 + 16)), $l41, $l53);
B718:
namespace\__storeI32((($l53 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l49);
B661:
if (($addr = $l51 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l42 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
continue 1;
}
B643:
namespace\f48(203952207, 653);
namespace\__trap();
B576:
namespace\f48(203952207, 536);
namespace\__trap();
B571:
namespace\f48(203952207, 516);
namespace\__trap();
B68:
$l41 = (namespace\__loadI64($l0 + 2568));
if ((!(($l42 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B755; }
if ((!(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B65; }
$l51 = (namespace\__loadI32($l0 + 2560));
$l42 = (namespace\__loadI32((($l51 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l0 + 2576)) !== 0))) { goto B766; }
namespace\__store24($l5, 0, $l41, $l51);
namespace\f579($l5, $l41, $l41, 407904415);
$l51 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2560, (namespace\__loadI64($l5 + 16)), $l41, $l51);
B766:
namespace\__storeI32((($l51 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
continue 1;
B755:
break;
}
namespace\f48(203952207, 494);
namespace\__trap();
B65:
namespace\f48(203952207, 489);
namespace\__trap();
}
}
