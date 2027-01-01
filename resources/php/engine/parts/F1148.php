<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1148 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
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
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0.0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l104 = 0.0;
$l105 = 0.0;
$l106 = 0.0;
$l107 = 0.0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0;
$l114 = 0;
$l115 = 0.0;
$l116 = 0.0;
$l117 = 0.0;
$l118 = 0;
$l119 = 0;
$l120 = 0;
$l121 = 0.0;
$l122 = 0.0;
$l123 = 0.0;
$l124 = 0;
$l125 = 0;
$l126 = 0;
$l127 = 0;
$l128 = 0.0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0;
$l39 = ($__bloodpdfEngineG0 - 9376) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l39;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B103; }
$l40 = 0;
$l41 = 0;
$l42 = ($l3 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l43 = (namespace\__loadI64((($l42 + 8) & 0xFFFFFFFF)));
$l44 = (int)(($l43 === 0));
if (($l44)) { goto B108; }
namespace\f78(($l39 + 360) & 0xFFFFFFFF, 0, 0, 0, 104, $l43, 0, 2186586251);
if (($addr = $l39 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l39 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
B108:
namespace\__store24($l39 + 2128, $l41, 0, $l40);
if (($addr = $l42 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l45 === 4294967295))) { goto B127; }
$l17 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l45 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B127; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B127:
$l46 = 0;
$l47 = 1;
$l48 = $l19 & 1;
if ((($l48 === 0))) { goto B98; }
$l46 = 0;
$l47 = 1;
if (($l20 & 1)) { goto B98; }
$l46 = 0;
$l47 = 1;
if (($l21 & 1)) { goto B98; }
$l46 = 0;
$l47 = 1;
if (($l37 & 1)) { goto B98; }
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B100; }
if ((($l43 !== $l9))) { goto B100; }
if (($l44)) { goto B100; }
if (((($l7 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B100; }
$l41 = $l13;
$l40 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B172; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l47 = 1;
$l44 = (namespace\__loadI328U($l40));
$l40 = ($l40 + 1) & 0xFFFFFFFF;
if ((($l44 === 0))) { continue 1; }
goto B101;
}
B172:
if ((($l5 === 0))) { goto B100; }
$l46 = 0;
$l47 = 1;
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1))), $l4))) { goto B98; }
$l49 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l50 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l49))) { goto B195; }
$l47 = 1;
$l40 = ($l3 + (((($l50 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l40 + 28)))) { goto B101; }
if ((((namespace\__loadI64($l40 + 8)) !== $l9))) { goto B101; }
$l51 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l52 = (namespace\__loadI32($l40));
$l41 = 0;
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l41))) { goto B215; }
$l50 = $l51;
continue 2;
B215:
$l47 = 1;
$l46 = 0;
$l40 = ($l52 + $l44) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l40 + 25) & 0xFFFFFFFF))) & 1)) { goto B98; }
$t34 = namespace\__loadI6432U((($l40 + 4) & 0xFFFFFFFF));
if ((($l41 !== $t34))) { goto B98; }
if (((((namespace\__loadI3216U((($l40 + 20) & 0xFFFFFFFF))) & 65535) !== 1))) { goto B98; }
if (((((namespace\__loadI3216U((($l40 + 22) & 0xFFFFFFFF))) & 65535) !== 1))) { goto B98; }
if ((($l50 === $l5))) { goto B236; }
$l53 = 0;
$l54 = 0;
$l55 = (namespace\__loadI64($l1 + 2432));
$l40 = (namespace\__loadI32($l40));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B241; }
$l54 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B241:
$l40 = (namespace\__loadI32((((namespace\__loadI32($l42)) + $l44) & 0xFFFFFFFF)));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B252; }
$l53 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B252:
if ((($l54 !== $l53))) { goto B101; }
B236:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
B195:
$l46 = 1;
$l41 = (namespace\__loadI64($l38 + 8));
if ((($l41 === 0))) { goto B99; }
$l50 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = (namespace\__loadI32($l38));
$l44 = (namespace\__loadI32($l42));
$l41 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l41 === 0))) === 0))) { goto B285; }
$l46 = 0;
$l47 = 0;
goto B98;
B285:
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
if ((($l50 === 0))) { goto B102; }
$l53 = 0;
$t58 = namespace\__loadI64($l1 + 2432);
$l54 = (namespace\__loadI32($l44));
if ((!(($l54 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B296; }
$l53 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B296:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
$l54 = (namespace\__loadI32($l40));
$l40 = ($l40 + 12) & 0xFFFFFFFF;
if ((($l54 === $l53))) { continue 1; }
break;
}
namespace\__storeI64($l38 + 8, 0);
goto B99;
B103:
namespace\f48(1093293125, 9);
namespace\__trap();
B102:
namespace\f48(1093293125, 87);
namespace\__trap();
B101:
$l46 = 0;
goto B98;
B100:
$l46 = 0;
B99:
$l47 = 1;
B98:
$l56 = ($l39 + 448) & 0xFFFFFFFF;
$l57 = ($l39 + 416) & 0xFFFFFFFF;
$l58 = $l21 & 1;
$l59 = ($l58) ? 0 : ((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1)));
$l60 = ((($l5 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN))) ? $l59 : $l5;
if (($addr = $l33 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = (($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $t66;
$l62 = (\is_int($v64 = 0 - $l43) ? $v64 : namespace\__sub64(0, $l43));
$l63 = ($l1 + 2496) & 0xFFFFFFFF;
$l64 = ($l1 + 4104) & 0xFFFFFFFF;
$l65 = ($l1 + 472) & 0xFFFFFFFF;
$l66 = ($l1 + 2776) & 0xFFFFFFFF;
$l67 = ($l1 + 3024) & 0xFFFFFFFF;
$l68 = ($l42 + 4294967264) & 0xFFFFFFFF;
$l69 = ($l42 + 4294967272) & 0xFFFFFFFF;
$l70 = (\is_int($v64 = $l4 - $l5) ? $v64 : namespace\__sub64($l4, $l5));
$l71 = $l17;
$l72 = ((($l39 + 480) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l73 = ((($l39 + 1544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l74 = ((($l39 + 1816) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l75 = ((($l39 + 608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l76 = ((($l39 + 6192) & 0xFFFFFFFF) + 2712) & 0xFFFFFFFF;
$l77 = ((($l39 + 6192) & 0xFFFFFFFF) + 2744) & 0xFFFFFFFF;
$l78 = ((($l39 + 6192) & 0xFFFFFFFF) + 2728) & 0xFFFFFFFF;
$l79 = ((($l39 + 6192) & 0xFFFFFFFF) + 2696) & 0xFFFFFFFF;
$l80 = ($l39 + 2200) & 0xFFFFFFFF;
$l81 = ((($l39 + 2152) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l82 = ((($l39 + 2152) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l83 = ((($l39 + 2032) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l84 = ((($l39 + 2032) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l85 = $l22 & 1;
$l86 = $l23 & 1;
$l87 = 0;
$l88 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l55 = (\is_int($v64 = $l62 + $l87) ? $v64 : namespace\__add64($l62, $l87));
$l89 = ($l87 & 0xFFFFFFFF);
$l44 = (($l89 * 28) & 0xFFFFFFFF);
if (($addr = $l38) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l89 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = ($l89 << (3 & 31)) & 0xFFFFFFFF;
$l21 = ($l6 + $l23) & 0xFFFFFFFF;
$l23 = ($l8 + $l23) & 0xFFFFFFFF;
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l90 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l49 = namespace\__sub64($l87, (((($l90 ^ \PHP_INT_MIN) < ($l87 ^ \PHP_INT_MIN))) ? $l87 : $l90));
$l41 = 0;
$l91 = $l87;
$l92 = $l88;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l55 + $l41) ? $v64 : namespace\__add64($l55, $l41))) === 0))) { goto B392; }
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l93 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l22 = ($l93 + $l44) & 0xFFFFFFFF;
$l94 = (namespace\__loadI3216U((($l22 + 20) & 0xFFFFFFFF)));
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l95 = (namespace\__loadI328U((($l22 + 25) & 0xFFFFFFFF)));
$l96 = (namespace\__loadI6416U((($l22 + 22) & 0xFFFFFFFF)));
$l52 = (namespace\__loadI32((($l22 + 16) & 0xFFFFFFFF)));
$l97 = (namespace\__loadI32((($l22 + 12) & 0xFFFFFFFF)));
$l98 = (namespace\__loadI32((($l22 + 4) & 0xFFFFFFFF)));
if ((($l47 === 0))) { goto B416; }
$l91 = $l87;
$l92 = $l88;
goto B388;
B416:
$l50 = (F1798::run($l1, $l54));
if (((($l50 & 255) !== 1))) { goto B388; }
if (((((\is_int($v64 = $l49 + $l41) ? $v64 : namespace\__add64($l49, $l41))) === 0))) { goto B391; }
$t82 = namespace\__loadI64($l1 + 3160);
$l53 = (namespace\__loadI32((($l40 + 8) & 0xFFFFFFFF)));
if ((!(($l53 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN)))) { goto B390; }
$l99 = (namespace\__loadI32((($l40 + 4) & 0xFFFFFFFF)));
$l100 = (namespace\__loadI32($l40));
$t87 = namespace\__loadI32($l1 + 3152);
namespace\__copy($__bloodpdfEngineM, ($l39 + 2032) & 0xFFFFFFFF, ($t87 + ((($l53 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
$t88 = namespace\__loadF64($l21);
$t89 = namespace\__loadF64($l23);
F1799::run(($l39 + 1816) & 0xFFFFFFFF, $l1, $l2, (((($l50 >> 32) & 4294967295)) & 0xFFFFFFFF), $l100, $t88, $t89, $l84, $l83, $l53);
if ((((namespace\__loadI328U($l39 + 1816)) === 0))) { goto B443; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 1928) & 0xFFFFFFFF, $l74, 104);
namespace\__storeI32($l39 + 2012, $l99);
$l101 = (namespace\__loadF64($l39 + 1952));
if ((($l92 > $l101))) { goto B449; }
if ((($l101 != $l101))) { goto B449; }
if ((($l92 == $l101))) { goto B456; }
$l92 = $l101;
goto B449;
B456:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B449:
$l91 = (\is_int($v64 = $l91 + 1) ? $v64 : namespace\__add64($l91, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
$l40 = ($l40 + 12) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l89 = ($l89 + 1) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
namespace\f114(($l39 + 2128) & 0xFFFFFFFF, ($l39 + 1928) & 0xFFFFFFFF);
continue 1;
B443:
break;
}
$l91 = (\is_int($v64 = $l87 + $l41) ? $v64 : namespace\__add64($l87, $l41));
$l87 = (\is_int($v64 = $l91 + 1) ? $v64 : namespace\__add64($l91, 1));
goto B387;
B392:
if (($addr = $l1 + 4691) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B389; }
$l35 = (namespace\__loadI32($l42));
$l40 = ($l35 + 24) & 0xFFFFFFFF;
$l50 = (namespace\__loadI64((($l42 + 8) & 0xFFFFFFFF)));
$l41 = 0;
$l55 = (namespace\__loadI64($l39 + 2136));
$l89 = (namespace\__loadI32($l39 + 2128));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l41))) { goto B389; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B499; }
$l44 = (namespace\__loadI328U($l40));
if ((($l44 > 7))) { goto B499; }
if ((((1 << ($l44 & 31)) & 0xFFFFFFFF) & 229)) { goto B498; }
B499:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
B498:
break;
}
$l91 = (F271::run($l55, 16, 65407143));
$l52 = ($l91 & 0xFFFFFFFF);
$l40 = ((($l55 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
if ((($l40 === 0))) { goto B518; }
namespace\__fill($__bloodpdfEngineM, $l52, 0, $l40);
B518:
$l96 = (namespace\f272($l55, 8, 65407143));
$l100 = ($l96 & 0xFFFFFFFF);
$l88 = -1.0;
$l41 = 0;
$l101 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l102 = $l101;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ($l41 & 0xFFFFFFFF);
$l23 = ($l35 + ((($l22 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l41))) { goto B544; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B550; }
$l40 = (namespace\__loadI328U((($l23 + 24) & 0xFFFFFFFF)));
if ((($l40 > 7))) { goto B550; }
if ((((1 << ($l40 & 31)) & 0xFFFFFFFF) & 229)) { goto B549; }
B550:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l23 = ($l23 + 28) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
continue 1;
B549:
break;
}
$l11 = (namespace\__loadI64($l1 + 3160));
$l44 = ($l89 + ((($l22 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l40 = (namespace\__loadI32($l44 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B543; }
$l99 = (namespace\__loadI32($l1 + 3152));
$l40 = ($l99 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t119 = namespace\__loadF64($l40 + 32);
$t120 = namespace\__loadF64($l40 + 64);
$l101 = $t119 + $t120;
$l103 = (namespace\__loadF64($l40 + 80));
$l104 = (namespace\__loadF64($l40 + 48));
$l47 = ($l44 + 40) & 0xFFFFFFFF;
$l51 = (namespace\__loadI64($l47));
if ((($l51 === 0))) { goto B585; }
$l105 = (namespace\__loadF64($l44 + 8));
$l106 = $l101 + $l105;
$l54 = (namespace\__loadI32($l1 + 728));
$l13 = (namespace\__loadI64($l1 + 736));
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l49 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l49;
if ((($l51 === $l5))) { goto B602; }
$l53 = ((namespace\__loadI32($l44 + 32)) + $l40) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32((($l53 + 84) & 0xFFFFFFFF)));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B608; }
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((((($l54 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
B608:
break;
}
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = (namespace\__loadI32($l53 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B542; }
$t136 = namespace\__loadF64($l53 + 8);
$t137 = namespace\__loadF64($l53 + 24);
$l107 = $t136 + $t137;
$l101 = (namespace\__loadF64((((($l99 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if (((((int)(($l101 >= (0.0)))) === 0))) { goto B632; }
if ((($l101 != (0.0)))) { goto B631; }
B632:
$l101 = 0.0;
B631:
$l101 = $l107 + $l101;
if ((($l106 > $l101))) { continue 1; }
if ((($l101 != $l101))) { continue 1; }
$l106 = (($l106 == $l101)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l106))[1]))))[1]) : $l101;
continue 1;
B602:
break;
}
$l101 = $l106 - $l105;
goto B584;
B585:
if ((((namespace\__loadI3216U($l44 + 100)) === 0))) { goto B584; }
$t145 = namespace\__loadI64($l1 + 736);
$l40 = (namespace\__loadI32($l44 + 84));
if ((!(($l40 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN)))) { goto B541; }
$l21 = (namespace\__loadI32($l1 + 728));
$t149 = namespace\__loadI6432U($l44 + 96);
F1161::run(($l39 + 6192) & 0xFFFFFFFF, $l66, $t149);
$t150 = namespace\__loadI3216U($l39 + 6222);
F142::run(($l39 + 6192) & 0xFFFFFFFF, $l66, $t150);
$t151 = namespace\__loadI3216U($l39 + 6200);
$t152 = F1177::run($l2, $t151, ($l21 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l101 = $l101 + $t152;
B584:
$l104 = ($l104 + $l103) + $l101;
namespace\__storeF64((($l100 + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l104);
F1800::run(($l39 + 40) & 0xFFFFFFFF, $l44, $l66, $l65, 0);
if ((((namespace\__loadI64($l39 + 40)) !== 1))) { goto B676; }
$l107 = (namespace\__loadF64($l44 + 8));
$t156 = namespace\__loadI64($l39 + 48);
$l106 = \unpack('e', \pack('q', $t156))[1];
goto B537;
B676:
$l11 = (namespace\__loadI64($l1 + 3160));
$l40 = (namespace\__loadI32($l44 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B540; }
$l99 = (namespace\__loadI32($l1 + 3152));
$l40 = ($l99 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t161 = namespace\__loadF64($l40 + 32);
$t162 = namespace\__loadF64($l40 + 64);
$l107 = (namespace\__loadF64($l44 + 8));
$l106 = $t161 + ($t162 + $l107);
$l51 = (namespace\__loadI64($l47));
$l54 = (namespace\__loadI32($l1 + 728));
$l13 = (namespace\__loadI64($l1 + 736));
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l49 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l49;
if ((($l51 === $l5))) { goto B537; }
$l53 = ((namespace\__loadI32($l44 + 32)) + $l40) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32((($l53 + 84) & 0xFFFFFFFF)));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B715; }
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((((($l54 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
B715:
break;
}
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = (namespace\__loadI32($l53 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B539; }
$t175 = namespace\__loadF64($l53 + 8);
$t176 = namespace\__loadF64($l53 + 24);
$l103 = $t175 + $t176;
$l101 = (namespace\__loadF64((((($l99 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if (((((int)(($l101 >= (0.0)))) === 0))) { goto B739; }
if ((($l101 != (0.0)))) { goto B738; }
B739:
$l101 = 0.0;
B738:
$l101 = $l103 + $l101;
if ((($l106 > $l101))) { continue 1; }
if ((($l101 != $l101))) { continue 1; }
$l106 = (($l106 == $l101)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l106))[1]))))[1]) : $l101;
continue 1;
}
B544:
if ((($l88 < (0.0)))) { goto B538; }
$l101 = $l102 + $l88;
if ((($l92 > $l101))) { goto B760; }
if ((($l101 != $l101))) { goto B760; }
if ((($l92 == $l101))) { goto B766; }
$l92 = $l101;
goto B760;
B766:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B760:
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l55))) { goto B538; }
$l21 = ($l41 & 0xFFFFFFFF);
$l49 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l41 = $l49;
$l40 = ($l52 + (($l21 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40)) !== 1))) { continue 1; }
$l41 = $l49;
$t189 = namespace\__loadF64($l40 + 8);
$l101 = $l88 - $t189;
if (((((int)(($l101 > (0.01)))) === 0))) { continue 1; }
$l23 = ($l89 + ((($l21 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l41 = (namespace\__loadI6416U($l23 + 100));
$l50 = (namespace\__loadI6432U($l23 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B796; }
F670::run($l66, $l50, 0.0, $l101);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
continue 1;
}
B796:
$l41 = (namespace\__loadI64($l23 + 40));
if (((((int)(($l41 === 0))) === 0))) { goto B808; }
$l40 = 1299392;
goto B807;
B808:
$l40 = (namespace\__loadI32($l23 + 32));
if ((((namespace\__loadI64($l23 + 48)) !== 0))) { goto B807; }
namespace\__store24($l39 + 6192, 0, $l41, $l40);
namespace\f519(($l39 + 6192) & 0xFFFFFFFF, $l41, $l41, 227335307);
$l40 = (namespace\__loadI32($l39 + 6192));
$l50 = (namespace\__loadI64($l39 + 6200));
namespace\__store24($l23 + 32, (namespace\__loadI64($l39 + 6208)), $l50, $l40);
B807:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B836; }
$t203 = namespace\__loadI64($l1 + 736);
$l44 = (namespace\__loadI32((($l40 + 84) & 0xFFFFFFFF)));
if ((!(($l44 ^ \PHP_INT_MIN) < ($t203 ^ \PHP_INT_MIN)))) { goto B842; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B841; }
B842:
F113::run($l1, $l40, 0.0, $l101);
B841:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
B836:
$l41 = $l49;
$t209 = namespace\__loadF64((($l100 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l101 = $l101 + $t209;
$l40 = ($l23 + 24) & 0xFFFFFFFF;
$t210 = namespace\__loadF64($l40);
if (((((int)(($l101 > $t210))) === 0))) { continue 1; }
namespace\__storeF64($l40, $l101);
$l41 = $l49;
continue 1;
}
B543:
namespace\f48(897218295, 1);
namespace\__trap();
B542:
namespace\f48(897218295, 75);
namespace\__trap();
B541:
namespace\f48(897218295, 113);
namespace\__trap();
B540:
namespace\f48(1606273483, 12);
namespace\__trap();
B539:
namespace\f48(1606273483, 70);
namespace\__trap();
B538:
namespace\f85($l96 & 4294967295);
namespace\f85($l91 & 4294967295);
goto B389;
B537:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = ($l52 + (($l22 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l101 = $l106 - $l107;
namespace\__storeF64($l40 + 8, $l101);
namespace\__storeI64($l40, 1);
$l88 = (($l101 > $l88)) ? $l101 : $l88;
if ((((namespace\__loadI3216U((($l23 + 22) & 0xFFFFFFFF))) > 1))) { continue 1; }
$l101 = $l104 - $l101;
if (((((int)(($l101 > (0.0)))) === 0))) { continue 1; }
if ((($l101 > $l102))) { continue 2; }
continue 1;
}
break;
}
B391:
namespace\f48(1093293125, 137);
namespace\__trap();
B390:
namespace\f48(1093293125, 141);
namespace\__trap();
B389:
if ((($l45 === 4294967295))) { goto B917; }
$l40 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l45 ^ \PHP_INT_MIN) < ($t217 ^ \PHP_INT_MIN)))) { goto B921; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B921:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l40 ^ \PHP_INT_MIN) < ($t221 ^ \PHP_INT_MIN)))) { goto B916; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f552(($l39 + 24) & 0xFFFFFFFF, ($l40 + 1472) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B939; }
$t226 = namespace\__loadI64($l39 + 32);
$l101 = (F662::run(\unpack('e', \pack('q', $t226))[1]));
if ((($l92 > $l101))) { goto B939; }
if ((($l101 != $l101))) { goto B939; }
if ((($l92 == $l101))) { goto B951; }
$l92 = $l101;
goto B939;
B951:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B939:
namespace\f552(($l39 + 8) & 0xFFFFFFFF, ($l40 + 1544) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B917; }
$t233 = namespace\__loadI64($l39 + 16);
$l101 = (F662::run(\unpack('e', \pack('q', $t233))[1]));
if ((($l92 > $l101))) { goto B917; }
if ((($l101 != $l101))) { goto B917; }
if ((($l92 == $l101))) { goto B971; }
$l92 = $l101;
goto B917;
B971:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B917:
if (($addr = $l39 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeF64($l0 + 24, $l92);
$__bloodpdfEngineG0 = ($l39 + 9376) & 0xFFFFFFFF;
return;
B916:
namespace\f48(1093293125, 1626);
namespace\__trap();
B388:
$l87 = namespace\__add64(((\is_int($v64 = $l87 + $l41) ? $v64 : namespace\__add64($l87, $l41))), 1);
B387:
$l51 = $l98;
$l108 = namespace\__add64(($l94 & 65535), $l51);
$l109 = (int)((($l108 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
$l49 = ($l109) ? $l108 : $l9;
$l110 = (int)((($l51 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)));
$l50 = ($l110) ? $l49 : $l51;
$l111 = 0;
$l101 = 0.0;
$l41 = $l51;
$l103 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = ($l41 & 0xFFFFFFFF);
$l21 = ($l12 + $l40) & 0xFFFFFFFF;
$l44 = ($l40 << (3 & 31)) & 0xFFFFFFFF;
$l40 = ($l10 + $l44) & 0xFFFFFFFF;
$l53 = ($l8 + $l44) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l44 = $l53;
if ((($l50 === $l41))) { goto B1014; }
$l23 = 1;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1021; }
$l23 = (namespace\__loadI328U($l21)) ^ 1;
B1021:
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l53 = ($l44 + 8) & 0xFFFFFFFF;
$t244 = namespace\__loadF64((((($l41 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l40 : $l44));
$l101 = $l101 + $t244;
$l40 = ($l40 + 8) & 0xFFFFFFFF;
$l55 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l41 = $l55;
if (((($l23 & 1) === 0))) { continue 1; }
break;
}
$l111 = (\is_int($v64 = $l111 + 1) ? $v64 : namespace\__add64($l111, 1));
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l103 = $l103 + $t246;
$l41 = $l55;
continue 1;
B1014:
break;
}
if ((!namespace\__ltu64(((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1))), $l49))) { goto B1053; }
$l41 = (\is_int($v64 = $l49 - $l51) ? $v64 : namespace\__sub64($l49, $l51));
$l55 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
if (((($l41 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B1052; }
$l101 = ($l18 * (namespace\__u64tof($l55))) + $l101;
B1053:
$l100 = 0;
$l99 = $l95 & 1;
if (($l99)) { goto B1063; }
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l54 ^ \PHP_INT_MIN) < ($t250 ^ \PHP_INT_MIN)))) { goto B1063; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l100 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1063:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l112 = $l100;
if ((!(($l112 ^ \PHP_INT_MIN) < ($t254 ^ \PHP_INT_MIN)))) { goto B1076; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t256 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = (($l100 * 3128) & 0xFFFFFFFF);
$l40 = ($t256 + $l53) & 0xFFFFFFFF;
if (($addr = $l40 + 3081) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l113 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l99 === 0))) { goto B1090; }
namespace\__storeI64($l39 + 1095, 0);
namespace\__storeI64($l39 + 1088, 0);
namespace\__storeI64($l39 + 1111, 0);
namespace\__storeI64($l39 + 1104, 0);
namespace\__storeI64($l39 + 1127, 0);
namespace\__storeI64($l39 + 1120, 0);
namespace\__storeI64($l39 + 1072, 0);
namespace\__storeI64($l39 + 1079, 0);
$l44 = (namespace\__loadI328U($l39 + 1100));
$l88 = (namespace\__loadF64($l39 + 1088));
$l21 = (namespace\__loadI328U($l39 + 1116));
$l106 = (namespace\__loadF64($l39 + 1104));
$l23 = (namespace\__loadI328U($l39 + 1132));
$l107 = (namespace\__loadF64($l39 + 1120));
goto B1089;
B1090:
F566::run(($l39 + 1120) & 0xFFFFFFFF, ($l40 + 2696) & 0xFFFFFFFF);
if (($addr = $l39 + 1132) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l107 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F566::run(($l39 + 1104) & 0xFFFFFFFF, ($l40 + 2728) & 0xFFFFFFFF);
if (($addr = $l39 + 1116) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l106 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F566::run(($l39 + 1088) & 0xFFFFFFFF, ($l40 + 2744) & 0xFFFFFFFF);
if (($addr = $l39 + 1100) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l88 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F566::run(($l39 + 1072) & 0xFFFFFFFF, ($l40 + 2712) & 0xFFFFFFFF);
B1089:
$l114 = ((($l70 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN))) ? $l70 : $l96;
$l115 = (F942::run($l107, $l23));
$l116 = (F942::run($l106, $l21));
$l104 = (F942::run($l88, $l44));
if (($addr = $l39 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t274 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1084) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t275 = \ord($__bloodpdfEngineM[$addr]);
$l117 = (F942::run($t274, $t275));
if (($addr = $l39 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1808, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1800, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1784, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1792, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1768, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1776, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1752, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1760, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l95 = 1;
if (($l19 & 1)) { goto B1176; }
$l118 = (int)(($l115 > (0.0)));
$l119 = (int)(($l116 > (0.0)));
$l120 = (int)(($l104 > (0.0)));
$l94 = (int)(($l117 > (0.0)));
$l121 = $l117;
$l105 = $l104;
$l122 = $l116;
$l123 = $l115;
goto B1047;
B1176:
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B1189; }
$l41 = (\is_int($v64 = $l36 + $l114) ? $v64 : namespace\__add64($l36, $l114));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1051; }
namespace\f45(1093293125, 423);
namespace\__trap();
B1189:
if ((($l5 === 0))) { goto B1201; }
namespace\__storeI64($l39 + 1727, 0);
namespace\__storeI64($l39 + 1720, 0);
$l55 = $l59;
if (($l58)) { goto B1200; }
$l55 = $l59;
if (((($l94 & 65535) !== 1))) { goto B1200; }
$l55 = $l59;
$t292 = namespace\__loadI64($l69);
if ((!(($l91 ^ \PHP_INT_MIN) < ($t292 ^ \PHP_INT_MIN)))) { goto B1200; }
$l55 = $l59;
$l40 = ((namespace\__loadI32($l68)) + ((($l89 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l40 + 4)) !== $l98))) { goto B1200; }
$l55 = $l59;
if ((((namespace\__loadI3216U($l40 + 20)) !== 1))) { goto B1200; }
$l55 = $l59;
if ((((namespace\__loadI3216U($l40 + 22)) !== 1))) { goto B1200; }
$t301 = namespace\__loadI32($l40);
F1801::run(($l39 + 1720) & 0xFFFFFFFF, $l1, $t301, 1);
goto B1050;
B1201:
if (($l85)) { goto B1234; }
F567::run(($l39 + 1800) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, $l28);
$t303 = namespace\__loadF64($l39 + 1800);
$t304 = namespace\__loadI328U($l39 + 1812);
$l118 = (int)(((F942::run($t303, $t304)) > (0.0)));
goto B1048;
B1234:
namespace\__storeI64($l39 + 1743, 0);
namespace\__storeI64($l39 + 1736, 0);
$l41 = ((($l25 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l25 : $l49;
$l50 = (\is_int($v64 = $l41 - $l51) ? $v64 : namespace\__sub64($l41, $l51));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l24 + (($l98 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1250; }
F567::run(($l39 + 592) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, $l40);
namespace\__storeI64($l39 + 1744, (namespace\__loadI64($l39 + 600)));
namespace\__storeI64($l39 + 1736, (namespace\__loadI64($l39 + 592)));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
B1250:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1808, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1800, (namespace\__loadI64($l39 + 6192)));
goto B1049;
B1200:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l60))) { goto B1050; }
$l21 = ($l3 + (((($l55 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l21 + 8));
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1280; }
$l40 = ((namespace\__loadI32($l21)) + $l44) & 0xFFFFFFFF;
$t315 = namespace\__loadI6416U((($l40 + 22) & 0xFFFFFFFF));
if (((((\is_int($v64 = $l55 + $t315) ? $v64 : namespace\__add64($l55, $t315))) !== $l5))) { goto B1285; }
$l50 = (namespace\__loadI6432U((($l40 + 4) & 0xFFFFFFFF)));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1285; }
$t319 = namespace\__loadI6416U((($l40 + 20) & 0xFFFFFFFF));
if ((!namespace\__ltu64($l51, ((\is_int($v64 = $t319 + $l50) ? $v64 : namespace\__add64($t319, $l50)))))) { goto B1285; }
$t321 = namespace\__loadI32($l40);
F1801::run(($l39 + 848) & 0xFFFFFFFF, $l1, $t321, 1);
F567::run(($l39 + 576) & 0xFFFFFFFF, ($l39 + 1720) & 0xFFFFFFFF, ($l39 + 848) & 0xFFFFFFFF);
namespace\__storeI64($l39 + 1728, (namespace\__loadI64($l39 + 584)));
namespace\__storeI64($l39 + 1720, (namespace\__loadI64($l39 + 576)));
B1285:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
B1280:
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
continue 1;
}
B1076:
namespace\f48(1093293125, 315);
namespace\__trap();
B1052:
namespace\f45(1093293125, 290);
namespace\__trap();
B1051:
if (($addr = $l35 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l55 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l124 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
if ((($l124 === 0))) { goto B1321; }
if (($addr = $l35 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l125 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\f20(($l39 + 320) & 0xFFFFFFFF, $l36, 0, $l55, 0);
$l126 = ((($l41 ^ \PHP_INT_MIN) < ($l125 ^ \PHP_INT_MIN))) ? $l41 : $l125;
namespace\f20(($l39 + 336) & 0xFFFFFFFF, $l126, 0, $l55, 0);
if (($addr = $l39 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
if (($addr = $l39 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
$l107 = 0.0;
if (($addr = $l39 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l127 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l39 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l108 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l96 = $l51;
$l102 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = ((int)(!(($l125 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) & ((int)((($l96 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN))));
$l91 = $l96;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = $l91;
if ((($l50 !== $l41))) { goto B1361; }
$l91 = ((($l126 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l126;
$l106 = 0.0;
$l108 = $l36;
$l105 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = $l108;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l91 === $l41))) { goto B1378; }
if (((($l55 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1383; }
namespace\f20(($l39 + 304) & 0xFFFFFFFF, $l41, 0, $l124, 0);
if (($addr = $l39 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B1374; }
if (($addr = $l39 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l96 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l50 = (\is_int($v64 = $l96 + $l51) ? $v64 : namespace\__add64($l96, $l51));
if (((($l50 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B1373; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l50 ^ \PHP_INT_MIN) < ($t338 ^ \PHP_INT_MIN)))) { goto B1372; }
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l88 = (F946::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l106 > $l88))) { goto B1383; }
if ((($l88 != $l88))) { goto B1383; }
if ((($l106 == $l88))) { goto B1409; }
$l106 = $l88;
goto B1383;
B1409:
$l106 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l106))[1]))))[1];
B1383:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if (((($l55 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l39 + 288) & 0xFFFFFFFF, $l108, 0, $l124, 0);
if (($addr = $l39 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B1371; }
if (($addr = $l39 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l96 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l50 = (\is_int($v64 = $l96 + $l49) ? $v64 : namespace\__add64($l96, $l49));
if (((($l50 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B1370; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l50 ^ \PHP_INT_MIN) < ($t350 ^ \PHP_INT_MIN)))) { goto B1369; }
$l108 = $l41;
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l88 = (F946::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l105 > $l88))) { continue 1; }
$l108 = $l41;
if ((($l88 != $l88))) { continue 1; }
$l105 = (($l105 == $l88)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1]) : $l88;
$l108 = $l41;
continue 1;
B1378:
break;
}
$l122 = $l102 * (0.5);
$l123 = $l107 * (0.5);
$l40 = $l20 & 1;
$l121 = (($l40) ? $l106 : $l105) * (0.5);
$l105 = (($l40) ? $l105 : $l106) * (0.5);
$l94 = 0;
$l95 = 0;
$l120 = 0;
$l119 = 0;
$l118 = 0;
goto B1047;
B1374:
namespace\f45(1093293125, 510);
namespace\__trap();
B1373:
namespace\f45(1093293125, 509);
namespace\__trap();
B1372:
namespace\f48(1093293125, 505);
namespace\__trap();
B1371:
namespace\f45(1093293125, 528);
namespace\__trap();
B1370:
namespace\f45(1093293125, 527);
namespace\__trap();
B1369:
namespace\f48(1093293125, 523);
namespace\__trap();
B1361:
if ((($l40 === 0))) { goto B1483; }
if (($l44)) { goto B1358; }
$l91 = (\is_int($v64 = $l108 + $l41) ? $v64 : namespace\__add64($l108, $l41));
if (((($l91 ^ \PHP_INT_MIN) < ($l108 ^ \PHP_INT_MIN)))) { goto B1353; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l91 ^ \PHP_INT_MIN) < ($t359 ^ \PHP_INT_MIN)))) { goto B1352; }
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l88 = (F946::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l91 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l107 > $l88))) { goto B1483; }
if ((($l88 != $l88))) { goto B1483; }
if ((($l107 == $l88))) { goto B1503; }
$l107 = $l88;
goto B1483;
B1503:
$l107 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l107))[1]))))[1];
B1483:
$l91 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if ((!(($l96 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
if (($l21)) { goto B1351; }
$l41 = (\is_int($v64 = $l127 + $l41) ? $v64 : namespace\__add64($l127, $l41));
if (((($l41 ^ \PHP_INT_MIN) < ($l127 ^ \PHP_INT_MIN)))) { goto B1350; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l41 ^ \PHP_INT_MIN) < ($t369 ^ \PHP_INT_MIN)))) { goto B1349; }
$l96 = $l91;
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l88 = (F946::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l102 > $l88))) { continue 1; }
$l96 = $l91;
if ((($l88 != $l88))) { continue 1; }
$l102 = (($l102 == $l88)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l102))[1]))))[1]) : $l88;
$l96 = $l91;
continue 1;
B1358:
break;
}
namespace\f45(1093293125, 460);
namespace\__trap();
B1353:
namespace\f45(1093293125, 459);
namespace\__trap();
B1352:
namespace\f48(1093293125, 455);
namespace\__trap();
B1351:
namespace\f45(1093293125, 483);
namespace\__trap();
B1350:
namespace\f45(1093293125, 482);
namespace\__trap();
B1349:
namespace\f48(1093293125, 478);
namespace\__trap();
B1321:
namespace\f45(1093293125, 430);
namespace\__trap();
B1050:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, ($l39 + 1720) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1808, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1800, (namespace\__loadI64($l39 + 6192)));
B1049:
$l118 = (namespace\__loadI328U($l39 + 6208));
B1048:
$l41 = (\is_int($v64 = $l114 + $l5) ? $v64 : namespace\__add64($l114, $l5));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1575; }
namespace\__storeI64($l39 + 1711, 0);
namespace\__storeI64($l39 + 1704, 0);
$l21 = ($l3 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l21 + 8));
if (($l58)) { goto B1574; }
if (((($l94 & 65535) !== 1))) { goto B1574; }
if ((!(($l91 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B1574; }
$l40 = ((namespace\__loadI32($l21)) + ((($l89 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l40 + 4)) !== $l98))) { goto B1574; }
if ((((namespace\__loadI3216U($l40 + 20)) !== 1))) { goto B1574; }
$t388 = namespace\__loadI32($l40);
F1801::run(($l39 + 1704) & 0xFFFFFFFF, $l1, $t388, 0);
goto B1573;
B1575:
if (($l86)) { goto B1602; }
F567::run(($l39 + 1784) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, $l29);
$t390 = namespace\__loadF64($l39 + 1784);
$t391 = namespace\__loadI328U($l39 + 1796);
$l119 = (int)(((F942::run($t390, $t391)) > (0.0)));
goto B1571;
B1602:
namespace\__storeI64($l39 + 1695, 0);
namespace\__storeI64($l39 + 1688, 0);
$l41 = ((($l27 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l27 : $l49;
$l50 = (\is_int($v64 = $l41 - $l51) ? $v64 : namespace\__sub64($l41, $l51));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l26 + (($l98 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1618; }
F567::run(($l39 + 544) & 0xFFFFFFFF, ($l39 + 1688) & 0xFFFFFFFF, $l40);
namespace\__storeI64($l39 + 1696, (namespace\__loadI64($l39 + 552)));
namespace\__storeI64($l39 + 1688, (namespace\__loadI64($l39 + 544)));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
B1618:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, ($l39 + 1688) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1792, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1784, (namespace\__loadI64($l39 + 6192)));
goto B1572;
B1574:
$l40 = 20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1573; }
$l44 = ((namespace\__loadI32($l21)) + $l40) & 0xFFFFFFFF;
$l50 = (namespace\__loadI6432U((($l44 + 4294967280) & 0xFFFFFFFF)));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1645; }
$t402 = namespace\__loadI6416U($l44);
if ((!namespace\__ltu64($l51, ((\is_int($v64 = $t402 + $l50) ? $v64 : namespace\__add64($t402, $l50)))))) { goto B1645; }
$t404 = namespace\__loadI32((($l44 + 4294967276) & 0xFFFFFFFF));
F1801::run(($l39 + 832) & 0xFFFFFFFF, $l1, $t404, 0);
F567::run(($l39 + 560) & 0xFFFFFFFF, ($l39 + 1704) & 0xFFFFFFFF, ($l39 + 832) & 0xFFFFFFFF);
namespace\__storeI64($l39 + 1712, (namespace\__loadI64($l39 + 568)));
namespace\__storeI64($l39 + 1704, (namespace\__loadI64($l39 + 560)));
B1645:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
B1573:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, ($l39 + 1704) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1792, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1784, (namespace\__loadI64($l39 + 6192)));
B1572:
$l119 = (namespace\__loadI328U($l39 + 6208));
B1571:
if (($l98)) { goto B1678; }
F567::run(($l39 + 1768) & 0xFFFFFFFF, ($l39 + 1088) & 0xFFFFFFFF, $l30);
$t411 = namespace\__loadF64($l39 + 1768);
$t412 = namespace\__loadI328U($l39 + 1780);
$l120 = (int)(((F942::run($t411, $t412)) > (0.0)));
goto B1677;
B1678:
if ((($l91 === 0))) { goto B1689; }
$t415 = namespace\__loadI6416U((($l22 + 4294967288) & 0xFFFFFFFF));
$t416 = namespace\__loadI6432U((($l22 + 4294967272) & 0xFFFFFFFF));
if (((((\is_int($v64 = $t415 + $t416) ? $v64 : namespace\__add64($t415, $t416))) !== $l51))) { goto B1689; }
$t418 = namespace\__loadI32((($l22 + 4294967268) & 0xFFFFFFFF));
F1801::run(($l39 + 1672) & 0xFFFFFFFF, $l1, $t418, 3);
goto B1688;
B1689:
if ((($l58 === 0))) { goto B1700; }
F1803::run(($l39 + 1672) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l51, 1);
goto B1688;
B1700:
namespace\__storeI64($l39 + 1679, 0);
namespace\__storeI64($l39 + 1672, 0);
B1688:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1088) & 0xFFFFFFFF, ($l39 + 1672) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1776, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1768, (namespace\__loadI64($l39 + 6192)));
$l120 = (namespace\__loadI328U($l39 + 6208));
B1677:
if (($l109)) { goto B1718; }
F567::run(($l39 + 1752) & 0xFFFFFFFF, ($l39 + 1072) & 0xFFFFFFFF, $l31);
$t424 = namespace\__loadF64($l39 + 1752);
$t425 = namespace\__loadI328U($l39 + 1764);
$l88 = (F942::run($t424, $t425));
$l94 = (int)(($l88 > (0.0)));
goto B1717;
B1718:
if ((!(($l87 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1730; }
$l40 = ($l93 + (namespace\__mul32((($l87 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t428 = namespace\__loadI6432U($l40 + 4);
if ((($l108 !== $t428))) { goto B1730; }
$t430 = namespace\__loadI32($l40);
F1801::run(($l39 + 1656) & 0xFFFFFFFF, $l1, $t430, 2);
goto B1729;
B1730:
if ((($l58 === 0))) { goto B1741; }
F1803::run(($l39 + 1656) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l108, 0);
goto B1729;
B1741:
namespace\__storeI64($l39 + 1663, 0);
namespace\__storeI64($l39 + 1656, 0);
B1729:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1072) & 0xFFFFFFFF, ($l39 + 1656) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1760, (namespace\__loadI64($l39 + 6200)));
$l41 = (namespace\__loadI64($l39 + 6192));
namespace\__storeI64($l39 + 1752, $l41);
$l94 = (namespace\__loadI328U($l39 + 6208));
$t435 = namespace\__loadI328U($l39 + 1764);
$l88 = (F942::run(\unpack('e', \pack('q', $l41))[1], $t435));
B1717:
$l121 = $l88 * (0.5);
$t437 = namespace\__loadF64($l39 + 1800);
$t438 = namespace\__loadI328U($l39 + 1812);
$l123 = (F942::run($t437, $t438)) * (0.5);
$t440 = namespace\__loadF64($l39 + 1784);
$t441 = namespace\__loadI328U($l39 + 1796);
$l122 = (F942::run($t440, $t441)) * (0.5);
$t443 = namespace\__loadF64($l39 + 1768);
$t444 = namespace\__loadI328U($l39 + 1780);
$l105 = (F942::run($t443, $t444)) * (0.5);
B1047:
$l88 = (((1 ^ \PHP_INT_MIN) < ($l111 ^ \PHP_INT_MIN))) ? ($l103 + ($l18 * (namespace\__u64tof(((\is_int($v64 = $l111 + -1) ? $v64 : namespace\__add64($l111, -1))))))) : $l103;
$l89 = $l110 & ((int)(($l111 === 0)));
$l128 = 0.0;
$l41 = ($l20 & 1) ? (namespace\__sub64($l49, (((int)(($l49 !== 0)))))) : $l51;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1779; }
$l128 = (namespace\__loadF64((($l6 + (((($l41 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1779:
$l102 = ($l89) ? $l101 : $l88;
if ((($l99 === 0))) { goto B1788; }
namespace\__storeI64($l39 + 6136, 0);
namespace\__storeI64($l39 + 6144, 0);
namespace\__storeI64($l39 + 6152, 0);
namespace\__storeI64($l39 + 6160, 0);
namespace\__storeI64($l39 + 5704, 0);
namespace\__storeI64($l39 + 5712, 0);
namespace\__storeI64($l39 + 5720, 0);
namespace\__storeI64($l39 + 5728, 0);
namespace\__storeI64($l39 + 5408, 0);
namespace\__storeI64($l39 + 5416, 0);
namespace\__storeI64($l39 + 5424, 0);
namespace\__storeI64($l39 + 5432, 0);
$l106 = 0.0;
$l101 = 0.0;
$l88 = ($l102 - $l105) - $l121;
if (((((int)(($l88 >= (0.0)))) === 0))) { goto B1805; }
$l101 = $l88;
if ((($l88 != (0.0)))) { goto B1805; }
$l101 = 0.0;
B1805:
namespace\__zero24($l39 + 9352);
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
$l22 = 0;
namespace\__storeI328($l39 + 9327, 0);
$l50 = (($l52) ? $l97 : 0);
$l41 = (\is_int($v64 = $l50 + $l52) ? $v64 : namespace\__add64($l50, $l52));
$l41 = ($l52) ? (((($l41 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l41 : $l16) : 1;
$l55 = ((($l50 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l50;
$l104 = $l128 + $l105;
$l107 = 0.0;
$l88 = $l123;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l55))) { goto B1841; }
$l40 = $l54;
if ((($l52 === 0))) { goto B1845; }
if ((!(($l50 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1840; }
$l40 = (namespace\__loadI32((($l15 + (((($l50 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1845:
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
if (((($l40 >= 0x80000000 ? $l40 - 0x100000000 : $l40) > namespace\__s32(4294967294)))) { goto B1854; }
$l44 = $l40 & 1073741823;
$l21 = $l40 & 1073741824;
$l23 = (int)(($l21 === 0));
F939::run(($l39 + 128) & 0xFFFFFFFF, $l1, $l44, $l23);
$l41 = (namespace\__loadI64($l39 + 128));
if (((($l41 & 255) !== 1))) { continue 1; }
$l41 = (($l41 >> 32) & 4294967295);
$t458 = namespace\__loadI64($l1 + 736);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t458 ^ \PHP_INT_MIN)))) { goto B1865; }
$t460 = namespace\__loadI32($l1 + 728);
$l53 = ($l41 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, ($t460 + ((($l53 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l39 + 2152) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l39 + 6192) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 3128);
$l40 = 0;
$t461 = namespace\__loadI64($l1 + 2432);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t461 ^ \PHP_INT_MIN)))) { goto B1876; }
$l40 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l44 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1876:
$t465 = namespace\__loadI64($l1 + 736);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t465 ^ \PHP_INT_MIN)))) { goto B1839; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) & 30) === 8))) { goto B1887; }
if (($l21)) { goto B1887; }
$l51 = (namespace\__loadI64($l39 + 8608));
$l41 = (namespace\__loadI64($l39 + 8632));
$l91 = (namespace\__loadI64($l39 + 8584));
if ((($l91 !== 0))) { goto B1898; }
if ((($l41 !== 0))) { goto B1898; }
if ((($l51 === 0))) { goto B1887; }
B1898:
$t477 = namespace\__loadI32($l39 + 8576);
$t478 = namespace\__loadI32($l39 + 8624);
$t479 = namespace\__loadI32($l39 + 8600);
$t480 = namespace\__loadI32($l1 + 4628);
F940::run($l1, (($l91 === 0)) ? 1299392 : $t477, $l91, (($l41 === 0)) ? 1299392 : $t478, $l41, (($l51 === 0)) ? 1299392 : $t479, $l51, $t480);
B1887:
if (((((F1206::run((namespace\__loadI328U($l39 + 9227)))) & 1) === 0))) { goto B1914; }
namespace\f854(($l39 + 6192) & 0xFFFFFFFF);
F1358::run($l1, $l2, ($l39 + 9328) & 0xFFFFFFFF, $l44, $l17, $l23, $l101, $l32, -1.0, $l20, $l33, ($l39 + 9327) & 0xFFFFFFFF);
continue 1;
B1914:
if ((($l21 === 0))) { goto B1923; }
F1202::run($l1, $l44);
B1923:
$t485 = namespace\__loadI32($l39 + 9328);
$l41 = (namespace\__loadI64($l39 + 9336));
if (((((F1174::run((($l41 === 0)) ? 1299392 : $t485, $l41)) & 1) === 0))) { goto B1838; }
namespace\__storeI64($l39 + 6184, (namespace\__loadI64($l39 + 9344)));
namespace\__storeI64($l39 + 6176, (namespace\__loadI64($l39 + 9336)));
namespace\__storeI64($l39 + 6168, (namespace\__loadI64($l39 + 9328)));
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
$l40 = $l22 & 1;
$l88 = ($l40) ? (($l106 + $l107) + $l88) : $l88;
F1190::run(($l39 + 6136) & 0xFFFFFFFF, $l1, $l2, ($l39 + 6168) & 0xFFFFFFFF, $l104, $l88, $l101, $l17);
$l21 = (namespace\__loadI32($l39 + 6136));
namespace\__storeI64($l39 + 6136, 0);
$l51 = (namespace\__loadI64($l39 + 6144));
namespace\__storeI64($l39 + 6144, 0);
$l91 = (namespace\__loadI64($l39 + 6152));
namespace\__storeI64($l39 + 6152, 0);
$l107 = ($l40) ? (0.0) : $l107;
$l106 = ($l40) ? (0.0) : $l106;
$l103 = (namespace\__loadF64($l39 + 6160));
$l41 = $l51;
$l40 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1961; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 6032) & 0xFFFFFFFF, $l40, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 6032) & 0xFFFFFFFF);
continue 1;
}
B1961:
$l22 = 0;
$l41 = (namespace\__loadI64(0 + 1299160));
$l96 = $l41 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l96 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l96 + 1) ? $v64 : namespace\__add64($l96, 1)))) | ($l41 & -4294967296));
namespace\f154($l21, ($l21) ? ((($l91 === 0)) ? $l51 : 0) : $l51, $l91);
namespace\__storeI6432(0 + 1299160, $l41);
namespace\__storeI328($l39 + 9327, 0);
$l88 = $l88 + $l103;
goto B1831;
B1865:
namespace\f48(1578288557, 86);
namespace\__trap();
B1854:
$t498 = namespace\__loadI64($l1 + 2648);
$l41 = $l40;
if ((!(($l41 ^ \PHP_INT_MIN) < ($t498 ^ \PHP_INT_MIN)))) { goto B1837; }
$t500 = namespace\__loadI32($l1 + 2640);
$l44 = (($l40 * 28) & 0xFFFFFFFF);
$t502 = ((namespace\__loadI328U((((($t500 + $l44) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t502 === 0) { goto B1991; } elseif ($t502 === 1) { goto B1992; } else { continue 1; }
B1992:
F517::run(($l39 + 216) & 0xFFFFFFFF, $l63, $l40);
$l51 = (namespace\__loadI64($l39 + 232));
namespace\__storeI64($l39 + 5832, $l51);
namespace\__storeI64($l39 + 5824, (namespace\__loadI64($l39 + 224)));
namespace\__storeI64($l39 + 5816, (namespace\__loadI64($l39 + 216)));
if ((((namespace\__loadI64($l39 + 9336)) !== 0))) { goto B2007; }
if (((((F1495::run(($l39 + 5816) & 0xFFFFFFFF)) & 1) === 0))) { goto B2007; }
if ((($l51 < 1))) { continue 1; }
namespace\f64(($l39 + 5816) & 0xFFFFFFFF);
continue 1;
B2007:
$t511 = namespace\__loadI64($l1 + 736);
if ((!(($l71 ^ \PHP_INT_MIN) < ($t511 ^ \PHP_INT_MIN)))) { goto B1836; }
$l40 = ((namespace\__loadI32($l1 + 728)) + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1188::run(($l39 + 5784) & 0xFFFFFFFF, $l2, $l40);
$t514 = namespace\__loadI64($l1 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t514 ^ \PHP_INT_MIN)))) { goto B1835; }
$t517 = namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + $l44) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1189::run(($l39 + 9328) & 0xFFFFFFFF, $l2, ($l39 + 5816) & 0xFFFFFFFF, $l40, $l17, $t517, $l33, 0, 1, ($l39 + 5784) & 0xFFFFFFFF, ($l39 + 9327) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l39 + 5832)) < 1))) { continue 1; }
namespace\f64(($l39 + 5816) & 0xFFFFFFFF);
continue 1;
B1991:
F872::run(($l39 + 192) & 0xFFFFFFFF, $l63, $l40);
$l51 = (namespace\__loadI64($l39 + 208));
namespace\__storeI64($l39 + 5776, $l51);
$l91 = (namespace\__loadI64($l39 + 200));
namespace\__storeI64($l39 + 5768, $l91);
namespace\__storeI32($l39 + 5764, (namespace\__loadI32($l39 + 196)));
$l21 = (namespace\__loadI32($l39 + 192));
namespace\__storeI32($l39 + 5760, $l21);
if (((((F1356::run(($l39 + 5760) & 0xFFFFFFFF)) & 1) === 0))) { goto B2049; }
if ((($l51 < 1))) { continue 1; }
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
continue 1;
B2049:
$l44 = 0;
$t527 = namespace\__loadI64($l1 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t527 ^ \PHP_INT_MIN)))) { goto B2059; }
$l44 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2059:
$t531 = namespace\__loadI64($l1 + 736);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t531 ^ \PHP_INT_MIN)))) { goto B1834; }
$l23 = ((((namespace\__loadI32($l1 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
$l44 = (namespace\__loadI328U($l23));
if ((($l44 !== 20))) { goto B2070; }
if ((($l51 < 1))) { continue 1; }
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
continue 1;
B2070:
if (((((F1206::run($l44)) & 1) === 0))) { goto B2087; }
if ((($l51 >= 1))) { goto B2086; }
goto B2083;
B2087:
$l44 = (int)(($l51 < -6917529027641081856));
$l41 = namespace\__add64((($l44) ? (((($l51 >> 56) & 255)) & 31) : $l91), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B2085; }
$t541 = ($l41 & 0xFFFFFFFF);
if ($t541 === 0) { goto B2100; } elseif ($t541 === 1) { goto B2099; } else { goto B2100; }
B2100:
if ((((namespace\__loadI3216U((($l44) ? (($l39 + 5760) & 0xFFFFFFFF) : $l21))) !== 29282))) { goto B2085; }
if ((($l51 >= 1))) { goto B2086; }
goto B2084;
B2099:
if (((namespace\f21(($l44) ? (($l39 + 5760) & 0xFFFFFFFF) : $l21, 1054204, 3)))) { goto B2085; }
if ((($l51 < 1))) { goto B2084; }
B2086:
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
goto B2084;
B2085:
$l44 = (F1232::run(($l39 + 5760) & 0xFFFFFFFF));
if ((($l51 < 1))) { goto B2122; }
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
B2122:
if (((($l44 & 1) === 0))) { goto B2082; }
B2084:
$l44 = (namespace\__loadI328U($l23));
B2083:
if (((($l44 & 255) === 0))) { goto B2082; }
F1355::run($l1, $l2, ($l39 + 9328) & 0xFFFFFFFF, $l40, $l17, $l101, $l32, -1.0, $l20, $l33, ($l39 + 9327) & 0xFFFFFFFF);
continue 1;
B2082:
$t553 = namespace\__loadI32($l39 + 9328);
$l41 = (namespace\__loadI64($l39 + 9336));
if (((((F1174::run((($l41 === 0)) ? 1299392 : $t553, $l41)) & 1) === 0))) { goto B1833; }
namespace\__storeI64($l39 + 5752, (namespace\__loadI64($l39 + 9344)));
namespace\__storeI64($l39 + 5744, (namespace\__loadI64($l39 + 9336)));
namespace\__storeI64($l39 + 5736, (namespace\__loadI64($l39 + 9328)));
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
$l44 = $l22 & 1;
$l88 = ($l44) ? (($l106 + $l107) + $l88) : $l88;
F1190::run(($l39 + 5704) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5736) & 0xFFFFFFFF, $l104, $l88, $l101, $l17);
$l21 = (namespace\__loadI32($l39 + 5704));
namespace\__storeI64($l39 + 5704, 0);
$l51 = (namespace\__loadI64($l39 + 5712));
namespace\__storeI64($l39 + 5712, 0);
$l91 = (namespace\__loadI64($l39 + 5720));
namespace\__storeI64($l39 + 5720, 0);
$l117 = ($l44) ? (0.0) : $l107;
$l115 = ($l44) ? (0.0) : $l106;
$l106 = (namespace\__loadF64($l39 + 5728));
$l41 = $l51;
$l44 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2171; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 5600) & 0xFFFFFFFF, $l44, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 104) & 0xFFFFFFFF;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5600) & 0xFFFFFFFF);
continue 1;
}
B2171:
$l22 = 0;
$l41 = (namespace\__loadI64(0 + 1299160));
$l96 = $l41 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l96 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l96 + 1) ? $v64 : namespace\__add64($l96, 1)))) | ($l41 & -4294967296));
namespace\f154($l21, ($l21) ? ((($l91 === 0)) ? $l51 : 0) : $l51, $l91);
namespace\__storeI6432(0 + 1299160, $l41);
namespace\__storeI328($l39 + 9327, 0);
$l88 = $l88 + $l106;
goto B1832;
B1841:
$t566 = namespace\__loadI32($l39 + 9328);
$l41 = (namespace\__loadI64($l39 + 9336));
if (((((F1174::run((($l41 === 0)) ? 1299392 : $t566, $l41)) & 1) === 0))) { goto B2196; }
namespace\__storeI64($l39 + 5456, (namespace\__loadI64($l39 + 9344)));
namespace\__storeI64($l39 + 5448, (namespace\__loadI64($l39 + 9336)));
namespace\__storeI64($l39 + 5440, (namespace\__loadI64($l39 + 9328)));
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
F1181::run(0, 0, 0);
$l88 = ($l22 & 1) ? (($l106 + $l107) + $l88) : $l88;
F1190::run(($l39 + 5408) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5440) & 0xFFFFFFFF, $l104, $l88, $l101, $l17);
$l101 = (namespace\__loadF64($l39 + 5432));
$l50 = (namespace\__loadI64($l39 + 5424));
$l55 = (namespace\__loadI64($l39 + 5416));
$l41 = $l55;
$l44 = (namespace\__loadI32($l39 + 5408));
$l40 = $l44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2195; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, $l40, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF);
continue 1;
}
B2196:
$t578 = namespace\__loadI32($l39 + 9328);
$t579 = namespace\__loadI64($l39 + 9336);
$t580 = namespace\__loadI64($l39 + 9344);
F1181::run($t578, $t579, $t580);
if (((($l22 & 1) === 0))) { goto B2194; }
$l88 = ($l106 + $l107) + $l88;
goto B2194;
B2195:
$l41 = (namespace\__loadI64(0 + 1299160));
$l51 = $l41 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l41 & -4294967296));
namespace\f154($l44, ($l44) ? ((($l50 === 0)) ? $l55 : 0) : $l55, $l50);
namespace\__storeI6432(0 + 1299160, $l41);
$l88 = $l88 + $l101;
B2194:
namespace\__fill($__bloodpdfEngineM, ($l39 + 5312) & 0xFFFFFFFF, 0, 64);
namespace\__storeF64($l39 + 5400, $l105);
namespace\__storeF64($l39 + 5384, $l121);
namespace\__storeF64($l39 + 5376, $l123);
namespace\__storeF64($l39 + 5392, $l122);
$l40 = (F1192::run($l1, ($l39 + 5312) & 0xFFFFFFFF));
namespace\__storeF64($l39 + 5304, $l122 + $l88);
namespace\__storeF64($l39 + 5296, $l102);
namespace\__storeI64($l39 + 5288, 0);
namespace\__storeF64($l39 + 5280, $l128);
F146::run(($l39 + 864) & 0xFFFFFFFF, 11, ($l39 + 5280) & 0xFFFFFFFF, 0, $l40, 0, 0, ($l39 + 9352) & 0xFFFFFFFF);
goto B1787;
B1840:
namespace\f48(1578288557, 63);
namespace\__trap();
B1839:
namespace\f48(1578288557, 95);
namespace\__trap();
B1838:
F1175::run(($l39 + 9328) & 0xFFFFFFFF);
goto B1831;
B1837:
namespace\f48(1578288557, 325);
namespace\__trap();
B1836:
namespace\f48(1578288557, 358);
namespace\__trap();
B1835:
namespace\f48(1578288557, 376);
namespace\__trap();
B1834:
namespace\f48(1578288557, 413);
namespace\__trap();
B1833:
F1175::run(($l39 + 9328) & 0xFFFFFFFF);
$l115 = $l106;
$l117 = $l107;
B1832:
F298::run(($l39 + 5496) & 0xFFFFFFFF, $l1, $l2, $l40, $l101, $l32, $l33, 0, 0.0);
$t584 = namespace\__loadI32($l39 + 5584);
F111::run(($l39 + 5464) & 0xFFFFFFFF, $t584, $l67);
$t585 = namespace\__loadF64($l39 + 5480);
F1214::run(($l39 + 176) & 0xFFFFFFFF, $t585);
$l103 = (namespace\__loadF64($l39 + 5464));
$l106 = (namespace\__loadF64($l39 + 184));
$l107 = (namespace\__loadF64($l39 + 176));
if (((($l22 & 1) === 0))) { goto B2303; }
F1214::run(($l39 + 160) & 0xFFFFFFFF, $l103);
$t590 = namespace\__loadF64($l39 + 160);
$t591 = namespace\__loadF64($l39 + 168);
F1215::run(($l39 + 144) & 0xFFFFFFFF, $l117, $l115, $t590, $t591);
$t592 = namespace\__loadF64($l39 + 144);
$t593 = namespace\__loadF64($l39 + 152);
$l103 = $t592 + $t593;
B2303:
$t594 = namespace\__loadF64($l39 + 5488);
$t595 = namespace\__loadF64($l39 + 5496);
$l88 = $l88 + $l103;
$t596 = namespace\__loadF64($l39 + 5504);
F113::run($l1, ($l39 + 5496) & 0xFFFFFFFF, ($l104 + $t594) - $t595, $l88 - $t596);
$t597 = namespace\__loadF64($l39 + 5520);
$l88 = $l88 + $t597;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5496) & 0xFFFFFFFF);
$l22 = 1;
continue 1;
B1831:
$t598 = namespace\__loadI32($l39 + 8336);
$l41 = (namespace\__loadI64($l39 + 8344));
F1198::run(($l39 + 104) & 0xFFFFFFFF, $l1, ($l39 + 6192) & 0xFFFFFFFF, (($l41 === 0)) ? 1299392 : $t598, $l41, $l44);
namespace\__storeI64($l39 + 6024, (namespace\__loadI64($l39 + 120)));
namespace\__storeI64($l39 + 6016, (namespace\__loadI64($l39 + 112)));
namespace\__storeI64($l39 + 6008, (namespace\__loadI64($l39 + 104)));
F551::run(($l39 + 5976) & 0xFFFFFFFF, ($l39 + 6192) & 0xFFFFFFFF, $l101);
$l40 = (namespace\__loadI328U($l39 + 7656));
namespace\f854(($l39 + 6192) & 0xFFFFFFFF);
if ((($l40 === 0))) { goto B2340; }
$l103 = 0.0;
$l40 = 0;
goto B2339;
B2340:
$l103 = 0.0;
$l40 = 1;
$t605 = namespace\__loadF64($l39 + 6000);
$t606 = namespace\__loadF64($l39 + 5984);
$l117 = ($l101 - $t605) - $t606;
if (((((int)(($l117 >= (0.0)))) === 0))) { goto B2339; }
if ((($l117 == (0.0)))) { goto B2339; }
$l103 = $l117;
B2339:
F1536::run(($l39 + 2152) & 0xFFFFFFFF, $l1, $l2, $l53, $l44, ($l39 + 6008) & 0xFFFFFFFF, $l101, $l32, $l33, $l40, $l103, 0, 0.0);
if ((((namespace\__loadI64($l39 + 6024)) < 1))) { goto B2359; }
namespace\f64(($l39 + 6008) & 0xFFFFFFFF);
B2359:
namespace\__copy($__bloodpdfEngineM, ($l39 + 5872) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 104);
$t611 = namespace\__loadI32($l39 + 5960);
F111::run(($l39 + 5840) & 0xFFFFFFFF, $t611, $l67);
$l103 = (namespace\__loadF64($l39 + 5840));
if (((($l22 & 1) === 0))) { goto B2370; }
F1214::run(($l39 + 88) & 0xFFFFFFFF, $l103);
$t614 = namespace\__loadF64($l39 + 88);
$t615 = namespace\__loadF64($l39 + 96);
F1215::run(($l39 + 72) & 0xFFFFFFFF, $l107, $l106, $t614, $t615);
$t616 = namespace\__loadF64($l39 + 72);
$t617 = namespace\__loadF64($l39 + 80);
$l103 = $t616 + $t617;
B2370:
$t618 = namespace\__loadF64($l39 + 5864);
$t619 = namespace\__loadF64($l39 + 5872);
$l88 = $l88 + $l103;
$t620 = namespace\__loadF64($l39 + 5880);
F113::run($l1, ($l39 + 5872) & 0xFFFFFFFF, ($l104 + $t618) - $t619, $l88 - $t620);
$t621 = namespace\__loadF64($l39 + 5856);
F1214::run(($l39 + 56) & 0xFFFFFFFF, $t621);
$t622 = namespace\__loadF64($l39 + 5896);
$l88 = $l88 + $t622;
$l106 = (namespace\__loadF64($l39 + 64));
$l107 = (namespace\__loadF64($l39 + 56));
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5872) & 0xFFFFFFFF);
$l22 = 1;
continue 1;
}
B1788:
$l101 = ($l48) ? (($l117 - $l121) + ($l102 + ($l104 - $l105))) : $l102;
if ((($l47 === 0))) { goto B2401; }
if ((($l61 !== 0))) { goto B2401; }
$l41 = (F1798::run($l1, $l54));
if (((($l41 & 255) !== 1))) { goto B2401; }
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l112 ^ \PHP_INT_MIN) < ($t629 ^ \PHP_INT_MIN)))) { goto B2410; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l53) & 0xFFFFFFFF;
if (($addr = $l40 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 28) === 4))) { goto B2401; }
if (($addr = $l40 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2401; }
if (($addr = $l40 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2401; }
if (($addr = $l40 + 3004) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) > 1))) { goto B2401; }
if (((namespace\__loadI328U((($l40 + 2280) & 0xFFFFFFFF))))) { goto B2401; }
if (($addr = $l40 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) > 1))) { goto B2401; }
if (($addr = $l40 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2401; }
if (($addr = $l40 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2401; }
if (($addr = $l40 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2401; }
if (($addr = $l40 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2401; }
if (($addr = $l40 + 3097) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2401; }
if (($addr = $l40 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2401; }
if (($addr = $l40 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2401; }
$l50 = (namespace\__loadI64((($l40 + 2520) & 0xFFFFFFFF)));
$t659 = namespace\__loadI64((($l40 + 2512) & 0xFFFFFFFF));
if (((((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $t659) !== 0))) { goto B2401; }
if (($addr = $l40 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 2294967296))) { goto B2401; }
if (((namespace\__loadI328U((($l40 + 1488) & 0xFFFFFFFF))))) { goto B2401; }
if ((((namespace\f253(($l40 + 1544) & 0xFFFFFFFF, $l32)) > (0.0)))) { goto B2401; }
namespace\f552(($l39 + 272) & 0xFFFFFFFF, ($l40 + 1568) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B2401; }
if (($addr = $l40 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.001)))) { goto B2401; }
F143::run(($l39 + 6192) & 0xFFFFFFFF, $l40, $l101);
namespace\__storeF64($l39 + 2176, $l105);
namespace\__storeF64($l39 + 2168, $l122);
namespace\__storeF64($l39 + 2160, $l121);
namespace\__storeF64($l39 + 2152, $l123);
F1799::run(($l39 + 1544) & 0xFFFFFFFF, $l1, $l2, (((($l41 >> 32) & 4294967295)) & 0xFFFFFFFF), $l100, $l128, $l102, ($l39 + 6192) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 4294967295);
if (($addr = $l39 + 1544) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B2400; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, $l73, 104);
goto B1787;
B2410:
namespace\f48(1591976934, 15);
namespace\__trap();
B2401:
namespace\__storeI328($l39 + 1544, 0);
B2400:
if (((($l46 & ((int)(($l90 !== 0)))) !== 1))) { goto B2511; }
namespace\__storeI64($l38 + 8, 0);
B2511:
$t674 = namespace\__loadI64($l1 + 736);
if ((!(($l112 ^ \PHP_INT_MIN) < ($t674 ^ \PHP_INT_MIN)))) { goto B2522; }
$t678 = ((namespace\__loadI328U((((((namespace\__loadI32($l1 + 728)) + $l53) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) + 4294967292) & 0xFFFFFFFF;
if ($t678 === 0) { goto B2529; } elseif ($t678 === 1) { goto B2529; } elseif ($t678 === 2) { goto B2528; } elseif ($t678 === 3) { goto B2528; } else { goto B2527; }
B2529:
F1236::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l101, $l32, $l33, 1, $l101, 0, 0.0);
goto B2526;
B2528:
F1237::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l101, $l32, $l33, 1, $l101, 0, 0.0);
goto B2526;
B2527:
F557::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l101, $l32, $l33, 1, $l101);
B2526:
namespace\__copy($__bloodpdfEngineM, ($l39 + 1440) & 0xFFFFFFFF, ($l39 + 968) & 0xFFFFFFFF, 104);
$l40 = (namespace\__loadI32($l39 + 1528));
F1804::run(($l39 + 1408) & 0xFFFFFFFF, $l40, $l67);
if ((($l48 === 0))) { goto B2549; }
namespace\__storeF64($l39 + 1456, $l102);
$l101 = $l123 - $l115;
$l88 = $l105 - $l104;
if ((($l88 != (0.0)))) { goto B2554; }
if ((($l101 == (0.0)))) { goto B2547; }
B2554:
$l41 = (namespace\__loadI6416U($l39 + 1540));
$l50 = (namespace\__loadI6432U($l39 + 1536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2548; }
F670::run($l66, $l50, $l88, $l101);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
continue 1;
}
B2549:
$t686 = namespace\__loadI64($l1 + 3160);
if (((($l40 ^ \PHP_INT_MIN) < ($t686 ^ \PHP_INT_MIN)))) { goto B2521; }
namespace\f48(1093293125, 1370);
namespace\__trap();
B2548:
$l41 = (namespace\__loadI64($l39 + 1480));
if (((((int)(($l41 === 0))) === 0))) { goto B2582; }
$l40 = 1299392;
goto B2581;
B2582:
$l40 = (namespace\__loadI32($l39 + 1472));
if ((((namespace\__loadI64($l39 + 1488)) !== 0))) { goto B2581; }
namespace\__store24($l39 + 6192, 0, $l41, $l40);
namespace\f519(($l39 + 6192) & 0xFFFFFFFF, $l41, $l41, 2186586251);
namespace\__storeI32($l39 + 1476, 0);
namespace\__storeI64($l39 + 1488, (namespace\__loadI64($l39 + 6208)));
namespace\__storeI64($l39 + 1480, (namespace\__loadI64($l39 + 6200)));
$l40 = (namespace\__loadI32($l39 + 6192));
namespace\__storeI32($l39 + 1472, $l40);
B2581:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2547; }
F113::run($l1, $l40, $l88, $l101);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
B2547:
$t697 = namespace\__loadF64($l39 + 1464);
$l101 = ($l122 + $l123) + ($t697 - ($l115 + $l116));
if (((((int)(($l101 >= (0.0)))) === 0))) { goto B2620; }
if ((($l101 != (0.0)))) { goto B2619; }
B2620:
$l101 = 0.0;
B2619:
namespace\__storeF64($l39 + 1464, $l101);
$t700 = namespace\__loadI64($l1 + 736);
$l40 = (namespace\__loadI32($l39 + 1524));
if ((!(($l40 ^ \PHP_INT_MIN) < ($t700 ^ \PHP_INT_MIN)))) { goto B2520; }
$l40 = ((namespace\__loadI32($l1 + 728)) + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40 + 3037)) === 0))) { goto B2517; }
namespace\f552(($l39 + 256) & 0xFFFFFFFF, ($l40 + 1472) & 0xFFFFFFFF, $l32);
$l106 = 0.0;
if ((((namespace\__loadI64($l39 + 256)) !== 1))) { goto B2643; }
$t708 = namespace\__loadI64($l39 + 264);
$l106 = \unpack('e', \pack('q', $t708))[1];
if (((((int)(($l106 >= (0.0)))) === 0))) { goto B2647; }
if ((($l106 != (0.0)))) { goto B2643; }
B2647:
$l106 = 0.0;
B2643:
namespace\f552(($l39 + 240) & 0xFFFFFFFF, ($l40 + 1544) & 0xFFFFFFFF, $l32);
if ((((namespace\__loadI64($l39 + 240)) !== 1))) { goto B2519; }
$l41 = (namespace\__loadI64($l39 + 248));
$l88 = \unpack('e', \pack('q', $l41))[1];
if ((($l106 > $l88))) { goto B2519; }
if ((($l88 != $l88))) { goto B2519; }
if ((($l106 != $l88))) { goto B2518; }
$l88 = \unpack('e', \pack('q', ($l41 & (\unpack('q', \pack('e', $l106))[1]))))[1];
goto B2518;
B2522:
namespace\f48(1093293125, 1163);
namespace\__trap();
B2521:
$l40 = ((namespace\__loadI32($l1 + 3152)) + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l57, (namespace\__loadI64($l40 + 32)));
namespace\__storeI64($l57 + 8, (namespace\__loadI64($l40 + 40)));
namespace\__storeI64($l57 + 16, (namespace\__loadI64($l40 + 48)));
namespace\__storeI64($l57 + 24, (namespace\__loadI64($l40 + 56)));
namespace\__storeI64($l56, (namespace\__loadI64($l40 + 64)));
namespace\__storeI64($l56 + 8, (namespace\__loadI64($l40 + 72)));
namespace\__storeI64($l56 + 16, (namespace\__loadI64($l40 + 80)));
namespace\__storeI64($l56 + 24, (namespace\__loadI64($l40 + 88)));
namespace\__storeI64($l39 + 384, 0);
namespace\__storeI64($l39 + 392, 0);
namespace\__storeI64($l39 + 400, 0);
namespace\__storeI64($l39 + 408, 0);
namespace\__copy($__bloodpdfEngineM, ($l39 + 640) & 0xFFFFFFFF, ($l39 + 384) & 0xFFFFFFFF, 96);
$l40 = ($l39 + 640) & 0xFFFFFFFF;
goto B2516;
B2520:
namespace\f48(1093293125, 1296);
namespace\__trap();
B2519:
$l88 = $l106;
B2518:
if (((((int)(($l88 > $l101))) === 0))) { goto B2517; }
$t727 = namespace\__loadI328U($l40 + 3058);
F1805::run($l1, $l2, ($l39 + 1440) & 0xFFFFFFFF, $t727, $l88 - $l101);
B2517:
namespace\__storeI64($l72, (namespace\__loadI64($l39 + 1408)));
namespace\__storeI64($l72 + 8, (namespace\__loadI64($l39 + 1416)));
namespace\__storeI64($l72 + 16, (namespace\__loadI64($l39 + 1424)));
namespace\__storeI64($l72 + 24, (namespace\__loadI64($l39 + 1432)));
namespace\__zero24($l39 + 488);
namespace\__storeI64($l39 + 480, 0);
namespace\__copy($__bloodpdfEngineM, ($l39 + 736) & 0xFFFFFFFF, ($l39 + 480) & 0xFFFFFFFF, 64);
namespace\__storeF64($l39 + 824, $l105);
namespace\__storeF64($l39 + 816, $l122);
namespace\__storeF64($l39 + 808, $l121);
namespace\__storeF64($l39 + 800, $l123);
$l40 = ($l39 + 736) & 0xFFFFFFFF;
B2516:
$l40 = (F1192::run($l1, $l40));
namespace\__storeI328($l39 + 1542, 11);
namespace\__storeI32($l39 + 1528, $l40);
namespace\__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, ($l39 + 1440) & 0xFFFFFFFF, 104);
$l46 = 0;
B1787:
namespace\__copy($__bloodpdfEngineM, ($l39 + 1304) & 0xFFFFFFFF, ($l39 + 864) & 0xFFFFFFFF, 104);
if ((($l89 === 0))) { goto B2740; }
if ((($l114 !== 1))) { goto B2745; }
$l88 = (namespace\__loadF64($l39 + 1328));
$t736 = namespace\__loadI32($l39 + 1336);
$t737 = namespace\__loadI64($l39 + 1344);
$t738 = namespace\__loadI64($l39 + 1352);
namespace\f456($t736, $t737, $t738);
if ((($l92 > $l88))) { goto B2744; }
if ((($l88 != $l88))) { goto B2744; }
if ((($l92 != $l88))) { goto B2743; }
$l88 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
goto B2743;
B2745:
$t742 = namespace\__loadI32($l39 + 1336);
$t743 = namespace\__loadI64($l39 + 1344);
$t744 = namespace\__loadI64($l39 + 1352);
namespace\f456($t742, $t743, $t744);
B2744:
$l88 = $l92;
B2743:
namespace\__storeI64($l75, 0);
namespace\__storeI64($l75 + 8, 0);
namespace\__storeI64($l75 + 16, 0);
namespace\__zero24($l39 + 6192);
namespace\__storeF64($l39 + 608, $l128);
F146::run(($l39 + 1200) & 0xFFFFFFFF, 11, ($l39 + 608) & 0xFFFFFFFF, $l100, 0, 0, 0, ($l39 + 6192) & 0xFFFFFFFF);
namespace\__storeI328($l39 + 1303, 4);
$l40 = ($l39 + 1200) & 0xFFFFFFFF;
goto B2739;
B2740:
if ((($l48 === 0))) { goto B2785; }
$l40 = 0;
$l101 = 0.0;
$l88 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
if (((($l95 & $l118) !== 1))) { goto B2795; }
$l129 = (namespace\__loadI328U($l39 + 1815));
$l22 = (namespace\__loadI328U($l39 + 1814));
$l23 = (namespace\__loadI328U($l39 + 1813));
$l21 = (namespace\__loadI328U($l39 + 1812));
$l44 = (namespace\__loadI32($l39 + 1808));
$l88 = (namespace\__loadF64($l39 + 1800));
B2795:
namespace\__storeI328($l39 + 1199, $l129);
namespace\__storeI328($l39 + 1198, $l22);
namespace\__storeI328($l39 + 1197, $l23);
namespace\__storeI328($l39 + 1196, $l21);
namespace\__storeI32($l39 + 1192, $l44);
namespace\__storeF64($l39 + 1184, $l88);
$l44 = 0;
$l21 = 0;
$l23 = 0;
if (((($l95 & $l119) !== 1))) { goto B2820; }
$l130 = (namespace\__loadI328U($l39 + 1799));
$l23 = (namespace\__loadI328U($l39 + 1798));
$l21 = (namespace\__loadI328U($l39 + 1797));
$l44 = (namespace\__loadI328U($l39 + 1796));
$l40 = (namespace\__loadI32($l39 + 1792));
$l101 = (namespace\__loadF64($l39 + 1784));
B2820:
namespace\__storeI328($l39 + 1183, $l130);
namespace\__storeI328($l39 + 1182, $l23);
namespace\__storeI328($l39 + 1181, $l21);
namespace\__storeI328($l39 + 1180, $l44);
namespace\__storeI32($l39 + 1176, $l40);
namespace\__storeF64($l39 + 1168, $l101);
$l40 = 0;
$l101 = 0.0;
$l88 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
if (((($l95 & $l120) !== 1))) { goto B2849; }
$l131 = (namespace\__loadI328U($l39 + 1783));
$l22 = (namespace\__loadI328U($l39 + 1782));
$l23 = (namespace\__loadI328U($l39 + 1781));
$l21 = (namespace\__loadI328U($l39 + 1780));
$l44 = (namespace\__loadI32($l39 + 1776));
$l88 = (namespace\__loadF64($l39 + 1768));
B2849:
namespace\__storeI328($l39 + 1167, $l131);
namespace\__storeI328($l39 + 1166, $l22);
namespace\__storeI328($l39 + 1165, $l23);
namespace\__storeI328($l39 + 1164, $l21);
namespace\__storeI32($l39 + 1160, $l44);
namespace\__storeF64($l39 + 1152, $l88);
$l44 = 0;
$l21 = 0;
$l23 = 0;
if (((($l95 & $l94) !== 1))) { goto B2874; }
$l132 = (namespace\__loadI328U($l39 + 1767));
$l23 = (namespace\__loadI328U($l39 + 1766));
$l21 = (namespace\__loadI328U($l39 + 1765));
$l44 = (namespace\__loadI328U($l39 + 1764));
$l40 = (namespace\__loadI32($l39 + 1760));
$l101 = (namespace\__loadF64($l39 + 1752));
B2874:
namespace\__storeI328($l39 + 1151, $l132);
namespace\__storeI328($l39 + 1150, $l23);
namespace\__storeI328($l39 + 1149, $l21);
namespace\__storeI328($l39 + 1148, $l44);
namespace\__storeI32($l39 + 1144, $l40);
namespace\__storeF64($l39 + 1136, $l101);
if (($addr = $l39 + 1388) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l50 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l41 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2907; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, $l40, 80);
if (($addr = $l39 + 2216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l44))) { goto B2914; }
if (($addr = $l39 + 2228) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 1) === 0))) { goto B2914; }
if (($addr = $l39 + 2224) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2914; }
if (($addr = $l39 + 2225) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2914; }
if (($addr = $l39 + 2226) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2914; }
if (($addr = $l39 + 2227) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2914; }
if (((((F1806::run(($l39 + 2152) & 0xFFFFFFFF, ($l39 + 1184) & 0xFFFFFFFF)) & 1) === 0))) { goto B2914; }
if (((((F1806::run($l82, ($l39 + 1168) & 0xFFFFFFFF)) & 1) === 0))) { goto B2914; }
if (((((F1806::run($l81, ($l39 + 1152) & 0xFFFFFFFF)) & 1) === 0))) { goto B2914; }
if (((F1806::run($l80, ($l39 + 1136) & 0xFFFFFFFF)) & 1)) { goto B2913; }
B2914:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 80) & 0xFFFFFFFF;
continue 1;
B2913:
break;
}
if (($addr = $l39 + 2220) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
goto B2906;
B2907:
$t799 = namespace\__loadI64($l1 + 736);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t799 ^ \PHP_INT_MIN)))) { goto B2784; }
$l40 = ((namespace\__loadI32($l1 + 728)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40 + 3079)) === 0))) { goto B2967; }
if (((((F1806::run(($l40 + 2696) & 0xFFFFFFFF, ($l39 + 1184) & 0xFFFFFFFF)) & 1) === 0))) { goto B2967; }
if (((((F1806::run(($l40 + 2728) & 0xFFFFFFFF, ($l39 + 1168) & 0xFFFFFFFF)) & 1) === 0))) { goto B2967; }
if (((((F1806::run(($l40 + 2744) & 0xFFFFFFFF, ($l39 + 1152) & 0xFFFFFFFF)) & 1) === 0))) { goto B2967; }
$l21 = $l44;
if (((F1806::run(($l40 + 2712) & 0xFFFFFFFF, ($l39 + 1136) & 0xFFFFFFFF)) & 1)) { goto B2966; }
B2967:
F544::run(($l39 + 6192) & 0xFFFFFFFF, $l65, $l44);
namespace\__storeI64($l79 + 8, (namespace\__loadI64($l39 + 1192)));
namespace\__storeI64($l79, (namespace\__loadI64($l39 + 1184)));
namespace\__storeI64($l78, (namespace\__loadI64($l39 + 1168)));
namespace\__storeI64($l78 + 8, (namespace\__loadI64($l39 + 1176)));
namespace\__storeI64($l77, (namespace\__loadI64($l39 + 1152)));
namespace\__storeI64($l77 + 8, (namespace\__loadI64($l39 + 1160)));
namespace\__storeI64($l76, (namespace\__loadI64($l39 + 1136)));
namespace\__storeI64($l76 + 8, (namespace\__loadI64($l39 + 1144)));
namespace\__storeI328($l39 + 9271, 1);
$l21 = (F140::run($l65, ($l39 + 6192) & 0xFFFFFFFF));
B2966:
if ((((63 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2906; }
$l40 = (namespace\f255($l34, 80, 1593827985));
namespace\__storeI328($l40 + 76, 1);
namespace\__storeI32($l40 + 72, 0);
namespace\__storeI32($l40 + 64, $l44);
namespace\__storeI64($l40 + 8, (namespace\__loadI64($l39 + 1192)));
namespace\__storeI64($l40, (namespace\__loadI64($l39 + 1184)));
namespace\__storeI64($l40 + 16, (namespace\__loadI64($l39 + 1168)));
namespace\__storeI64($l40 + 24, (namespace\__loadI64($l39 + 1176)));
namespace\__storeI64($l40 + 32, (namespace\__loadI64($l39 + 1152)));
namespace\__storeI64($l40 + 40, (namespace\__loadI64($l39 + 1160)));
namespace\__storeI64($l40 + 48, (namespace\__loadI64($l39 + 1136)));
namespace\__storeI64($l40 + 56, (namespace\__loadI64($l39 + 1144)));
namespace\__storeI32($l40 + 68, $l21);
$t831 = namespace\__loadI64($l34 + 8);
namespace\__storeI64($l34 + 8, (\is_int($v64 = $t831 + 1) ? $v64 : namespace\__add64($t831, 1)));
B2906:
namespace\__storeI32($l39 + 1388, $l21);
B2785:
if (((($l46 & 1) === 0))) { goto B3037; }
$l41 = (namespace\__loadI64($l39 + 1388));
$l40 = (namespace\f74($l38, 12, 2186586251));
namespace\__storeI64($l40 + 4, $l41);
namespace\__storeI32($l40, $l100);
B3037:
if (($l48)) { goto B3047; }
if (($l99)) { goto B3047; }
if (((($l113 & 255) === 0))) { goto B3047; }
if (((namespace\__loadI3216U($l39 + 1404)) & 65535)) { goto B3047; }
if ((((namespace\__loadI64($l39 + 1344)) !== 0))) { goto B3047; }
$l40 = (namespace\__loadI32($l39 + 1396));
if ((($l40 === 4294967295))) { goto B3060; }
$t844 = namespace\__loadI64($l1 + 4112);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t844 ^ \PHP_INT_MIN)))) { goto B3060; }
$l40 = ((namespace\__loadI32($l64)) + ((($l40 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l40 + 648) & 0xFFFFFFFF))))) { goto B3047; }
if ((((namespace\__loadI64((($l40 + 248) & 0xFFFFFFFF))) !== 0))) { goto B3047; }
B3060:
namespace\__storeI328($l39 + 1407, (namespace\__loadI328U($l39 + 1407)) | 4);
B3047:
if (((($l37 & 1) === 0))) { goto B3080; }
$l41 = (F148::run(($l39 + 1304) & 0xFFFFFFFF, $l64));
$l50 = (namespace\__loadI64($l1 + 4112));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2783; }
$l40 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B3091; }
namespace\__store24($l39 + 6192, 0, $l50, $l40);
namespace\f149(($l39 + 6192) & 0xFFFFFFFF, $l50, $l50, 2186586251);
$l40 = (namespace\__loadI32($l39 + 6192));
$l50 = (namespace\__loadI64($l39 + 6200));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l39 + 6208)), $l50, $l40);
B3091:
$l44 = namespace\__mul32((($l41 & 0xFFFFFFFF)), 696);
namespace\__storeI32((((($l40 + $l44) & 0xFFFFFFFF) + 668) & 0xFFFFFFFF), $l98);
namespace\__storeI6432((((((namespace\__loadI32($l64)) + $l44) & 0xFFFFFFFF) + 672) & 0xFFFFFFFF), $l49);
B3080:
namespace\__storeI328($l39 + 1406, 11);
$l40 = ($l39 + 1304) & 0xFFFFFFFF;
if ((($l114 !== 1))) { goto B2782; }
if (($addr = $l39 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l88 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l92 > $l88))) { goto B2782; }
if ((($l88 != $l88))) { goto B2782; }
if ((($l92 != $l88))) { goto B2739; }
$l88 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l88))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
goto B2739;
B2784:
namespace\f48(796913992, 49);
namespace\__trap();
B2783:
namespace\f48(1093293125, 1565);
namespace\__trap();
B2782:
$l88 = $l92;
B2739:
namespace\f114(($l39 + 2128) & 0xFFFFFFFF, $l40);
continue 1;
}
}
}
