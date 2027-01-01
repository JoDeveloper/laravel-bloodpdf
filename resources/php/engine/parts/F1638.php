<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1638 {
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
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l5 = ($__bloodpdfEngineG0 - 12640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 256) & 0xFFFFFFFF;
$l7 = ($l0 + 2776) & 0xFFFFFFFF;
$l8 = ($l0 + 2240) & 0xFFFFFFFF;
$l9 = ($l0 + 2752) & 0xFFFFFFFF;
$l10 = ($l0 + 2728) & 0xFFFFFFFF;
$l11 = ($l0 + 2704) & 0xFFFFFFFF;
$l12 = ($l0 + 2680) & 0xFFFFFFFF;
$l13 = ($l0 + 2656) & 0xFFFFFFFF;
$l14 = ($l0 + 2632) & 0xFFFFFFFF;
$l15 = ($l0 + 2608) & 0xFFFFFFFF;
$l16 = ($l0 + 2584) & 0xFFFFFFFF;
$l17 = ($l0 + 2560) & 0xFFFFFFFF;
$l18 = ($l0 + 2536) & 0xFFFFFFFF;
$l19 = ($l0 + 2512) & 0xFFFFFFFF;
$l20 = ($l0 + 2488) & 0xFFFFFFFF;
$l21 = ($l0 + 2464) & 0xFFFFFFFF;
$l22 = ($l0 + 2440) & 0xFFFFFFFF;
$l23 = ($l0 + 2416) & 0xFFFFFFFF;
$l24 = ($l0 + 2392) & 0xFFFFFFFF;
$l25 = ($l0 + 2320) & 0xFFFFFFFF;
$l26 = ($l0 + 2112) & 0xFFFFFFFF;
$l27 = ($l0 + 776) & 0xFFFFFFFF;
$l28 = ($l0 + 1984) & 0xFFFFFFFF;
$l29 = ($l0 + 1856) & 0xFFFFFFFF;
$l30 = ($l0 + 1728) & 0xFFFFFFFF;
$l31 = ($l0 + 1600) & 0xFFFFFFFF;
$l32 = ($l0 + 1472) & 0xFFFFFFFF;
$l33 = ($l0 + 1344) & 0xFFFFFFFF;
$l34 = ($l0 + 1216) & 0xFFFFFFFF;
$l35 = ($l0 + 2808) & 0xFFFFFFFF;
$l36 = ($l0 + 2800) & 0xFFFFFFFF;
$l37 = ($l0 + 2368) & 0xFFFFFFFF;
$l38 = ($l0 + 2344) & 0xFFFFFFFF;
$l39 = ($l0 + 2296) & 0xFFFFFFFF;
$l40 = (namespace\__loadI64($l1 + 152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l41 === 0))) { goto B67; }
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
$t11 = (namespace\__loadI328U((($l48 + 26) & 0xFFFFFFFF)));
if ($t11 === 0) { goto B93; } elseif ($t11 === 1) { goto B66; } else { goto B65; }
B93:
$l49 = ($l47 + 24) & 0xFFFFFFFF;
$l50 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l42 = ($l49 + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 !== $l41))) { goto B112; }
$l41 = $l40;
goto B109;
B112:
if ((((namespace\__loadI328U((($l42 + 2) & 0xFFFFFFFF))) !== 1))) { goto B119; }
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l51 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B118; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l51 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = (int)(($l52 < -6917529027641081856));
if ((((($l53) ? (((($l52 >> 56) & 255)) & 31) : $t20) !== 4))) { goto B119; }
$t22 = namespace\__loadI32($l51);
$l51 = ($l53) ? $l51 : $t22;
if ((((namespace\__loadI32($l51)) === 1819112552))) { goto B108; }
if ((((namespace\__loadI32($l51)) === 1280136264))) { goto B108; }
if ((((namespace\__loadI32($l51)) === 2036625250))) { goto B109; }
if ((((namespace\__loadI32($l51)) === 1497648962))) { goto B109; }
B119:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l42 = ($l42 + 28) & 0xFFFFFFFF;
continue 1;
B118:
break;
}
namespace\f48(203952207, 63);
namespace\__trap();
B109:
F837::run($l5);
namespace\__copy($__bloodpdfEngineM, ($l5 + 9512) & 0xFFFFFFFF, $l5, 3128);
namespace\__storeI328($l5 + 12547, 0);
if (($l50 & 1)) { goto B179; }
namespace\__zero24($l5 + 9488);
$l52 = (F380::run($l6, 1248408));
if (((($l52 & 255) !== 1))) { goto B185; }
$l52 = (($l52 >> 32) & 4294967295);
$t34 = namespace\__loadI64($l0 + 416);
if (((($l52 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN)))) { goto B190; }
namespace\f48(203952207, 119);
namespace\__trap();
B190:
$l51 = ((namespace\__loadI32($l0 + 408)) + (namespace\__mul32((($l52 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l42 = (namespace\__loadI32($l51));
$l52 = (namespace\__loadI64($l51 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 === 0))) { goto B185; }
$t40 = namespace\__loadI64($l0 + 392);
$l51 = (namespace\__loadI32($l42));
if ((!(($l51 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN)))) { goto B176; }
$l51 = ((namespace\__loadI32($l0 + 384)) + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l51 + 136)))) { goto B213; }
if ((((namespace\__loadI64($l51 + 8)) !== 1))) { goto B213; }
if (((((F1697::run((namespace\__loadI32($l51)))) & 1) === 0))) { goto B213; }
F984::run(($l5 + 9488) & 0xFFFFFFFF, $l51);
B213:
$l52 = (\is_int($v64 = $l52 + -1) ? $v64 : namespace\__add64($l52, -1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
B185:
$l42 = (namespace\__loadI32($l0 + 432));
$l52 = (namespace\__loadI64($l0 + 440));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 === 0))) { goto B237; }
$t54 = namespace\__loadI64($l0 + 392);
$l51 = (namespace\__loadI32($l42));
if ((!(($l51 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN)))) { goto B175; }
$l51 = ((namespace\__loadI32($l0 + 384)) + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l51 + 136)))) { goto B247; }
if ((((namespace\__loadI64($l51 + 8)) !== 1))) { goto B247; }
$l53 = (namespace\__loadI32($l51));
if ((((namespace\__loadI64($l53 + 104)) !== 1))) { goto B247; }
if ((((namespace\__loadI328U((namespace\__loadI32($l53 + 96)))) !== 10))) { goto B247; }
if ((((namespace\__loadI64((($l53 + 32) & 0xFFFFFFFF))) !== 0))) { goto B247; }
if ((((namespace\__loadI64((($l53 + 56) & 0xFFFFFFFF))) !== 0))) { goto B247; }
F984::run(($l5 + 9488) & 0xFFFFFFFF, $l51);
B247:
$l52 = (\is_int($v64 = $l52 + -1) ? $v64 : namespace\__add64($l52, -1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
B237:
if ((((namespace\__loadI64($l5 + 9496)) !== 0))) { goto B178; }
$t74 = namespace\__loadI32($l5 + 9488);
$t75 = namespace\__loadI64($l5 + 9504);
F1698::run($t74, 0, $t75);
B179:
if ((!(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B177; }
goto B169;
B178:
namespace\__zero24($l5 + 9464);
F837::run($l5);
$l54 = (namespace\__loadF64($l0 + 2824));
$l55 = (namespace\__loadF64($l0 + 2816));
$l56 = (namespace\__loadF64($l0 + 2808));
$l57 = (namespace\__loadF64($l0 + 2800));
namespace\__copy($__bloodpdfEngineM, ($l5 + 3128) & 0xFFFFFFFF, $l5, 3128);
$l50 = 0;
$l42 = (F987::run(($l5 + 9512) & 0xFFFFFFFF, ($l5 + 3128) & 0xFFFFFFFF, ($l5 + 9488) & 0xFFFFFFFF, $l1, $l43, $l27, $l57, $l56, $l55, $l54, $l55, $l54, ($l5 + 9464) & 0xFFFFFFFF, 0, $l8));
namespace\f860(($l5 + 3128) & 0xFFFFFFFF);
$t82 = namespace\__loadI32($l5 + 9464);
$t83 = namespace\__loadI64($l5 + 9472);
$t84 = namespace\__loadI64($l5 + 9480);
F325::run($t82, $t83, $t84);
$t85 = namespace\__loadI32($l5 + 9488);
$t86 = namespace\__loadI64($l5 + 9496);
$t87 = namespace\__loadI64($l5 + 9504);
F1698::run($t85, $t86, $t87);
$l54 = (namespace\__loadF64($l5 + 12320));
namespace\__storeF64($l0 + 2800, $l54);
$l55 = (namespace\__loadF64($l5 + 12328));
namespace\__storeF64($l0 + 2808, ((namespace\__loadI328U($l5 + 12562))) ? ($l54 * $l55) : $l55);
$l45 = ($l42 & 1) ? $l43 : $l45;
if (((($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B170; }
B177:
$l41 = 0;
namespace\__zero24($l5 + 9440);
$l42 = 0;
$l52 = 0;
$l58 = (F380::run($l6, 1248672));
if (((($l58 & 255) !== 1))) { goto B331; }
$l41 = (($l58 >> 32) & 4294967295);
$t94 = namespace\__loadI64($l0 + 416);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t94 ^ \PHP_INT_MIN)))) { goto B174; }
$l42 = ((namespace\__loadI32($l0 + 408)) + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l59 = (namespace\__loadI32($l42));
$l60 = (namespace\__loadI64($l42 + 8));
$l61 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l42 = ($l59 + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l41))) { goto B351; }
$t100 = namespace\__loadI64($l0 + 392);
$l51 = (namespace\__loadI32($l42));
if ((!(($l51 ^ \PHP_INT_MIN) < ($t100 ^ \PHP_INT_MIN)))) { goto B173; }
$l51 = ((namespace\__loadI32($l0 + 384)) + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l58 = (namespace\__loadI64($l51 + 8));
$l52 = (\is_int($v64 = $l58 + -1) ? $v64 : namespace\__add64($l58, -1));
if (((($l58 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B172; }
$l53 = (namespace\__loadI32($l51));
$l49 = ($l52 & 0xFFFFFFFF);
if (((((F1697::run(($l53 + (($l49 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) & 1) === 0))) { goto B369; }
if ((((1 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B369; }
$t110 = $l49;
if ($t110 === 0) { goto B368; } elseif ($t110 === 1) { goto B378; } else { goto B368; }
B378:
$l52 = (namespace\__loadI64($l53 + 16));
$t112 = namespace\__loadI64($l53 + 8);
$l49 = (int)(($l52 < -6917529027641081856));
if ((((($l49) ? (((($l52 >> 56) & 255)) & 31) : $t112) !== 4))) { goto B369; }
$t114 = namespace\__loadI32($l53);
if ((((namespace\__loadI32((($l49) ? $l53 : $t114))) !== 1819112552))) { goto B369; }
if (((F1697::run($l53)) & 1)) { goto B368; }
B369:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
B368:
break;
}
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l42 = (namespace\__loadI328U($l51 + 136));
F984::run(($l5 + 9440) & 0xFFFFFFFF, $l51);
$l61 = ($l42 ^ 1) | $l61;
continue 1;
B351:
break;
}
if (($l61 & 1)) { goto B171; }
$l41 = (namespace\__loadI64($l5 + 9456));
$l52 = (namespace\__loadI64($l5 + 9448));
$l42 = (namespace\__loadI32($l5 + 9440));
B331:
F1698::run($l42, $l52, $l41);
if (($l50 & 1)) { goto B169; }
goto B170;
B176:
namespace\f48(203952207, 126);
namespace\__trap();
B175:
namespace\f48(203952207, 160);
namespace\__trap();
B174:
namespace\f48(203952207, 286);
namespace\__trap();
B173:
namespace\f48(203952207, 293);
namespace\__trap();
B172:
namespace\f45(203952207, 311);
namespace\__trap();
B171:
namespace\__copy($__bloodpdfEngineM, $l5, ($l5 + 9512) & 0xFFFFFFFF, 3128);
F136::run($l5);
namespace\__copy($__bloodpdfEngineM, ($l5 + 6312) & 0xFFFFFFFF, $l5, 3128);
namespace\__storeI64($l5 + 6288, 0);
namespace\__storeI64($l5 + 6296, 0);
namespace\__storeI64($l5 + 6304, 0);
$t125 = namespace\__loadF64($l0 + 2800);
$t126 = namespace\__loadF64($l0 + 2808);
$l54 = (namespace\__loadF64($l0 + 2816));
$l55 = (namespace\__loadF64($l0 + 2824));
$l42 = (F987::run(($l5 + 9512) & 0xFFFFFFFF, ($l5 + 6312) & 0xFFFFFFFF, ($l5 + 9440) & 0xFFFFFFFF, $l1, $l43, $l27, $t125, $t126, $l54, $l55, $l54, $l55, ($l5 + 6288) & 0xFFFFFFFF, 0, $l8));
$t130 = namespace\__loadI32($l5 + 6288);
$t131 = namespace\__loadI64($l5 + 6296);
$t132 = namespace\__loadI64($l5 + 6304);
F325::run($t130, $t131, $t132);
namespace\f860(($l5 + 6312) & 0xFFFFFFFF);
$t133 = namespace\__loadI32($l5 + 9440);
$t134 = namespace\__loadI64($l5 + 9448);
$t135 = namespace\__loadI64($l5 + 9456);
F1698::run($t133, $t134, $t135);
$l45 = ($l42 & 1) ? $l43 : $l45;
B170:
namespace\__copy($__bloodpdfEngineM, $l5, ($l5 + 9512) & 0xFFFFFFFF, 3128);
$l51 = (F140::run($l3, $l5));
$l41 = (namespace\__loadI64($l0 + 2304));
if ((!(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B468; }
$l42 = (namespace\__loadI32($l0 + 2296));
if ((((namespace\__loadI64($l0 + 2312)) !== 0))) { goto B475; }
namespace\__store24($l5, 0, $l41, $l42);
F586::run($l5, $l41, $l41, 407904415);
$l42 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2296, (namespace\__loadI64($l5 + 16)), $l41, $l42);
B475:
namespace\__storeI32((($l42 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l51);
goto B168;
B468:
namespace\f48(203952207, 402);
namespace\__trap();
B169:
namespace\f860(($l5 + 9512) & 0xFFFFFFFF);
B168:
if ((($l46 > 127))) { continue 2; }
if ((((namespace\__loadI64($l0 + 2784)) === 0))) { goto B504; }
namespace\__storeI64($l0 + 2784, 0);
B504:
$l42 = ($l48 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l42 = (namespace\__loadI32($l42));
if ((($l42 === 4294967295))) { goto B512; }
namespace\__storeI32((namespace\f74($l7, 4, 407904415)), $l42);
if ((!(($l42 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B511; }
$l42 = ((($l47 + ((($l42 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
B512:
$l53 = ($l46 + 1) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l0 + 2784));
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { continue 3; }
$l47 = (namespace\__loadI32((((namespace\__loadI32($l7)) + $l51) & 0xFFFFFFFF)));
$l42 = (namespace\f74($l4, 16, 407904415));
namespace\__storeI32($l42 + 12, $l45);
namespace\__storeI32($l42 + 8, $l53);
namespace\__storeI32($l42 + 4, $l43);
namespace\__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
continue 1;
}
B511:
namespace\f48(203952207, 440);
namespace\__trap();
B108:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l50 = 1;
continue 1;
}
B67:
$__bloodpdfEngineG0 = ($l5 + 12640) & 0xFFFFFFFF;
return;
B66:
namespace\__zero24($l5 + 6256);
namespace\__storeI64($l5 + 6280, 4294967295);
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l42 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN)))) { goto B564; }
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t160 = namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (($addr = $l0 + 2344) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2368) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l51 = (F974::run($l1, $l2, $l0, $l43, $l42, $l45, $t160, 1, (($l41 === 0)) ? 1299072 : $t161, $l41, (($l52 === 0)) ? 1299072 : $t163, $l52, ($l5 + 6256) & 0xFFFFFFFF));
if ((($l51 === 4294967295))) { goto B571; }
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B569; }
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l42 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B597; }
namespace\__store24($l5, 0, $l41, $l42);
F586::run($l5, $l41, $l41, 407904415);
$l42 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2296, (namespace\__loadI64($l5 + 16)), $l41, $l42);
B597:
namespace\__storeI32((($l42 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l51);
goto B570;
B571:
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t176 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = (F973::run($l1, $l2, $l0, $l43, $l42, $l45, 1299072, 0, ($l5 + 6256) & 0xFFFFFFFF, 1, $l36, $l35, $t175, $t176, $l3, $l39, $l34, $l33, $l32, $l31, $l30, $l29, $l28, $l27, $l26, $l25, $l38, $l37, $l24, $l23, $l22, $l21, $l20, $l19, $l18, $l17, $l16, $l15, $l14, $l13, $l12, $l11, $l10, $l9, $l8));
F324::run(0, 0, 0);
$l45 = ($l42 & 1) ? $l43 : $l45;
B570:
if ((($l46 > 127))) { continue 1; }
$l42 = (namespace\__loadI32((($l48 + 4) & 0xFFFFFFFF)));
if ((($l42 === 4294967295))) { continue 1; }
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l44 ^ \PHP_INT_MIN) < ($t181 ^ \PHP_INT_MIN)))) { goto B635; }
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l49 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($addr = $l0 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B644; }
namespace\__storeI64($l0 + 2784, 0);
B644:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l42 === 4294967295))) { goto B656; }
$l41 = $l42;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B655; }
$l51 = ($l47 + ((($l42 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l51 + 26) & 0xFFFFFFFF))) !== 1))) { goto B662; }
namespace\__storeI32((namespace\f74($l7, 4, 407904415)), $l42);
goto B653;
B662:
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l41 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B654; }
namespace\f48(203952207, 686);
namespace\__trap();
B656:
$l53 = ($l46 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { continue 3; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l47 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l51) & 0xFFFFFFFF)));
$l42 = (namespace\f74($l4, 16, 407904415));
namespace\__storeI32($l42 + 12, $l45);
namespace\__storeI32($l42 + 8, $l53);
namespace\__storeI32($l42 + 4, $l43);
namespace\__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
continue 1;
}
B655:
namespace\f48(203952207, 680);
namespace\__trap();
B654:
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l53 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B709; }
namespace\__store24($l5, 0, $l52, $l53);
F586::run($l5, $l52, $l52, 407904415);
$l53 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2296, (namespace\__loadI64($l5 + 16)), $l41, $l53);
B709:
namespace\__storeI32((($l53 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l49);
B653:
$l42 = (namespace\__loadI32((($l51 + 8) & 0xFFFFFFFF)));
continue 1;
}
B635:
namespace\f48(203952207, 653);
namespace\__trap();
B569:
namespace\f48(203952207, 536);
namespace\__trap();
B564:
namespace\f48(203952207, 516);
namespace\__trap();
B65:
$l41 = (namespace\__loadI64($l0 + 2304));
if ((!(($l42 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B745; }
if ((!(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B62; }
$l51 = (namespace\__loadI32($l0 + 2296));
$l42 = (namespace\__loadI32((($l51 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l0 + 2312)) !== 0))) { goto B756; }
namespace\__store24($l5, 0, $l41, $l51);
F586::run($l5, $l41, $l41, 407904415);
$l51 = (namespace\__loadI32($l5));
$l41 = (namespace\__loadI64($l5 + 8));
namespace\__store24($l0 + 2296, (namespace\__loadI64($l5 + 16)), $l41, $l51);
B756:
namespace\__storeI32((($l51 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
continue 1;
B745:
break;
}
namespace\f48(203952207, 494);
namespace\__trap();
B62:
namespace\f48(203952207, 489);
namespace\__trap();
}
}
