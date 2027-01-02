<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1173 {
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
$l88 = 0;
$l89 = 0.0;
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
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0.0;
$l114 = 0.0;
$l115 = 0.0;
$l116 = 0;
$l117 = 0;
$l118 = 0;
$l119 = 0.0;
$l120 = 0.0;
$l121 = 0.0;
$l122 = 0.0;
$l123 = 0;
$l124 = 0;
$l125 = 0;
$l126 = 0;
$l127 = 0.0;
$l128 = 0.0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0;
$l39 = ($__bloodpdfEngineG0 - 9488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l39;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B103; }
$l40 = 0;
$l41 = 0;
$l42 = ($l3 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l42 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l43 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l44 = (int)(($l43 === 0));
if (($l44)) { goto B108; }
namespace\f73(($l39 + 360) & 0xFFFFFFFF, 0, 0, 0, 112, $l43, 0, 2186586251);
if (($addr = $l39 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l39 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
B108:
namespace\__store24($l39 + 2192, $l41, 0, $l40);
if (($addr = $l42 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l45 === 4294967295))) { goto B128; }
$l17 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l45 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B128; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B128:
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
if ((($l41 === 0))) { goto B173; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l47 = 1;
$l44 = (namespace\__loadI328U($l40));
$l40 = ($l40 + 1) & 0xFFFFFFFF;
if ((($l44 === 0))) { continue 1; }
goto B101;
}
B173:
if ((($l5 === 0))) { goto B100; }
$l46 = 0;
$l47 = 1;
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1))), $l4))) { goto B98; }
$l49 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l50 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l51 = (namespace\__loadI32($l1 + 2424));
$l52 = (namespace\__loadI64($l1 + 2432));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l49))) { goto B200; }
$l47 = 1;
$l40 = ($l3 + (((($l50 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l40 + 28)))) { goto B101; }
if ((((namespace\__loadI64($l40 + 8)) !== $l9))) { goto B101; }
$l53 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l54 = (namespace\__loadI32($l40));
$l41 = 0;
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l41))) { goto B220; }
$l50 = $l53;
continue 2;
B220:
$l47 = 1;
$l46 = 0;
$l40 = ($l54 + $l44) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l40 + 25) & 0xFFFFFFFF))) & 1)) { goto B98; }
$t36 = namespace\__loadI6432U((($l40 + 4) & 0xFFFFFFFF));
if ((($l41 !== $t36))) { goto B98; }
if (((((namespace\__loadI3216U((($l40 + 20) & 0xFFFFFFFF))) & 65535) !== 1))) { goto B98; }
if (((((namespace\__loadI3216U((($l40 + 22) & 0xFFFFFFFF))) & 65535) !== 1))) { goto B98; }
if ((($l50 === $l5))) { goto B241; }
$l55 = 0;
$l56 = 0;
$l40 = (namespace\__loadI32($l40));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B246; }
$l56 = (namespace\__loadI32((($l51 + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B246:
$l40 = (namespace\__loadI32((((namespace\__loadI32($l42)) + $l44) & 0xFFFFFFFF)));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B254; }
$l55 = (namespace\__loadI32((($l51 + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B254:
if ((($l56 !== $l55))) { goto B101; }
B241:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
B200:
$l46 = 1;
$l41 = (namespace\__loadI64($l38 + 8));
if ((($l41 === 0))) { goto B99; }
$l50 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = (namespace\__loadI32($l38));
$l44 = (namespace\__loadI32($l42));
$l41 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l41 === 0))) === 0))) { goto B286; }
$l46 = 0;
$l47 = 0;
goto B98;
B286:
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
if ((($l50 === 0))) { goto B102; }
$l55 = 0;
$l56 = (namespace\__loadI32($l44));
if ((!(($l56 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B297; }
$l55 = (namespace\__loadI32((($l51 + (($l56 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B297:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
$l56 = (namespace\__loadI32($l40));
$l40 = ($l40 + 12) & 0xFFFFFFFF;
if ((($l56 === $l55))) { continue 1; }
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
$l57 = ($l39 + 448) & 0xFFFFFFFF;
$l58 = ($l39 + 416) & 0xFFFFFFFF;
$l59 = $l21 & 1;
$l60 = ($l59) ? 0 : ((\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1)));
$l61 = ((($l5 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l60 : $l5;
if (($addr = $l33 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = (($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $t63;
$l63 = (\is_int($v64 = 0 - $l43) ? $v64 : namespace\__sub64(0, $l43));
$l64 = ($l1 + 2496) & 0xFFFFFFFF;
$l65 = ($l1 + 4352) & 0xFFFFFFFF;
$l66 = ($l1 + 472) & 0xFFFFFFFF;
$l67 = ($l1 + 2776) & 0xFFFFFFFF;
$l68 = ($l1 + 3024) & 0xFFFFFFFF;
$l69 = ($l42 + 4294967264) & 0xFFFFFFFF;
$l70 = ($l42 + 4294967272) & 0xFFFFFFFF;
$l71 = (\is_int($v64 = $l4 - $l5) ? $v64 : namespace\__sub64($l4, $l5));
$l72 = $l17;
$l73 = ((($l39 + 480) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l74 = ((($l39 + 1616) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l75 = ((($l39 + 1864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l76 = ((($l39 + 608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l77 = ((($l39 + 6280) & 0xFFFFFFFF) + 2736) & 0xFFFFFFFF;
$l78 = ((($l39 + 6280) & 0xFFFFFFFF) + 2768) & 0xFFFFFFFF;
$l79 = ((($l39 + 6280) & 0xFFFFFFFF) + 2752) & 0xFFFFFFFF;
$l80 = ((($l39 + 6280) & 0xFFFFFFFF) + 2720) & 0xFFFFFFFF;
$l81 = ($l39 + 2264) & 0xFFFFFFFF;
$l82 = ((($l39 + 2216) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l83 = ((($l39 + 2216) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l84 = ((($l39 + 2096) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l85 = ((($l39 + 2096) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l86 = $l22 & 1;
$l87 = $l23 & 1;
$l88 = 0;
$l89 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l52 = (\is_int($v64 = $l63 + $l88) ? $v64 : namespace\__add64($l63, $l88));
$l51 = ($l88 & 0xFFFFFFFF);
$l44 = (($l51 * 28) & 0xFFFFFFFF);
if (($addr = $l38) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l51 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = ($l51 << (3 & 31)) & 0xFFFFFFFF;
$l21 = ($l6 + $l23) & 0xFFFFFFFF;
$l23 = ($l8 + $l23) & 0xFFFFFFFF;
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l90 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l49 = namespace\__sub64($l88, (((($l90 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN))) ? $l88 : $l90));
$l41 = 0;
$l91 = $l88;
$l92 = $l89;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l52 + $l41) ? $v64 : namespace\__add64($l52, $l41))) === 0))) { goto B390; }
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l93 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l22 = ($l93 + $l44) & 0xFFFFFFFF;
$l94 = (namespace\__loadI3216U((($l22 + 20) & 0xFFFFFFFF)));
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l56 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l95 = (namespace\__loadI328U((($l22 + 25) & 0xFFFFFFFF)));
$l96 = (namespace\__loadI6416U((($l22 + 22) & 0xFFFFFFFF)));
$l54 = (namespace\__loadI32((($l22 + 16) & 0xFFFFFFFF)));
$l97 = (namespace\__loadI32((($l22 + 12) & 0xFFFFFFFF)));
$l98 = (namespace\__loadI32((($l22 + 4) & 0xFFFFFFFF)));
if ((($l47 === 0))) { goto B414; }
$l91 = $l88;
$l92 = $l89;
goto B387;
B414:
$l50 = (F1809::run($l1, $l56));
if (((($l50 & 255) !== 1))) { goto B387; }
if (((((\is_int($v64 = $l49 + $l41) ? $v64 : namespace\__add64($l49, $l41))) === 0))) { goto B389; }
$t79 = namespace\__loadI64($l1 + 3160);
$l55 = (namespace\__loadI32((($l40 + 8) & 0xFFFFFFFF)));
if ((!(($l55 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B388; }
$l99 = (namespace\__loadI32((($l40 + 4) & 0xFFFFFFFF)));
$l100 = (namespace\__loadI32($l40));
$t84 = namespace\__loadI32($l1 + 3152);
namespace\__copy($__bloodpdfEngineM, ($l39 + 2096) & 0xFFFFFFFF, ($t84 + ((($l55 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
$t85 = namespace\__loadF64($l21);
$t86 = namespace\__loadF64($l23);
F1810::run(($l39 + 1864) & 0xFFFFFFFF, $l1, $l2, (((($l50 >> 32) & 4294967295)) & 0xFFFFFFFF), $l100, $t85, $t86, $l85, $l84, $l55);
if ((((namespace\__loadI328U($l39 + 1864)) === 0))) { goto B441; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 1984) & 0xFFFFFFFF, $l75, 112);
namespace\__storeI32($l39 + 2068, $l99);
$l101 = (namespace\__loadF64($l39 + 2008));
if ((($l92 > $l101))) { goto B447; }
if ((($l101 != $l101))) { goto B447; }
if ((($l92 == $l101))) { goto B454; }
$l92 = $l101;
goto B447;
B454:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B447:
$l91 = (\is_int($v64 = $l91 + 1) ? $v64 : namespace\__add64($l91, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
$l40 = ($l40 + 12) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l51 = ($l51 + 1) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
namespace\f145(($l39 + 2192) & 0xFFFFFFFF, ($l39 + 1984) & 0xFFFFFFFF);
continue 1;
B441:
break;
}
$l91 = (\is_int($v64 = $l88 + $l41) ? $v64 : namespace\__add64($l88, $l41));
$l88 = (\is_int($v64 = $l91 + 1) ? $v64 : namespace\__add64($l91, 1));
goto B386;
B390:
if (($addr = $l39 + 2192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l54 = (($l41 === 0)) ? 1299584 : $t93;
$l50 = ((($l43 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l43 : $l41;
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l56 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l89 = -1.0;
$l102 = 0.0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l101 = $l89;
$l44 = ($l41 & 0xFFFFFFFF);
$l40 = ($l56 + ((($l44 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l41))) { goto B503; }
$l21 = (namespace\__loadI328U((($l40 + 24) & 0xFFFFFFFF)));
if ((($l21 > 4))) { goto B508; }
if ((((((1 << ($l21 & 31)) & 0xFFFFFFFF) & 26) === 0))) { goto B508; }
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
$l44 = ($l44 + 1) & 0xFFFFFFFF;
continue 1;
B508:
break;
}
$l53 = (namespace\__loadI64($l1 + 736));
$l23 = ($l54 + ((($l44 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l23 + 84));
$l52 = $l21;
if ((!(($l52 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B523; }
$l44 = ((namespace\__loadI32($l1 + 728)) + ((($l21 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l44 + 1512) & 0xFFFFFFFF))))) { goto B523; }
if (((namespace\__loadI328U((($l44 + 1584) & 0xFFFFFFFF))))) { goto B523; }
if (((((int)(((namespace\__loadF64($l44 + 2952)) <= (0.001)))) === 0))) { goto B523; }
$l13 = (namespace\__loadI64($l1 + 3160));
$l103 = (namespace\__loadF64($l23 + 24));
$l51 = (namespace\__loadI32($l23 + 88));
$l11 = $l51;
goto B522;
B523:
$l13 = (namespace\__loadI64($l1 + 3160));
$l51 = (namespace\__loadI32($l23 + 88));
$l11 = $l51;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B502; }
$l35 = (namespace\__loadI32($l1 + 3152));
$l44 = ($l35 + ((($l51 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t117 = namespace\__loadF64($l44 + 48);
$t118 = namespace\__loadF64($l44 + 80);
$l103 = $t117 + $t118;
$t119 = namespace\__loadF64($l44 + 32);
$t120 = namespace\__loadF64($l44 + 64);
$l89 = $t119 + $t120;
$l5 = (namespace\__loadI64((($l23 + 40) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B568; }
$l104 = (namespace\__loadF64($l23 + 8));
$l89 = $l89 + $l104;
$l52 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l44 = namespace\__mul32((($l52 & 0xFFFFFFFF)), 112);
$l55 = (namespace\__loadI32($l1 + 728));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l49 = $l52;
if ((($l5 === $l49))) { goto B582; }
$l22 = ((namespace\__loadI32($l23 + 32)) + $l44) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32((($l22 + 84) & 0xFFFFFFFF)));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B588; }
$l52 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
$l44 = ($l44 + 112) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((($l55 + ((($l21 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) & 6) === 2))) { continue 1; }
B588:
break;
}
$l52 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
$l105 = (F1811::run($l21, $l23, $l68, $l66));
$l44 = (namespace\__loadI32($l22 + 88));
if ((!(($l44 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B501; }
$t134 = namespace\__loadF64($l22 + 8);
$t135 = namespace\__loadF64($l22 + 24);
$t136 = namespace\__loadF64((($l35 + ((($l44 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16);
$l105 = (($t134 - $l105) + $t135) + $t136;
if ((($l89 > $l105))) { continue 1; }
if ((($l105 != $l105))) { continue 1; }
$l89 = (($l89 == $l105)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l105))[1]) & (\unpack('q', \pack('e', $l89))[1]))))[1]) : $l105;
continue 1;
B582:
break;
}
$l103 = $l103 + ($l89 - $l104);
goto B522;
B568:
if ((((namespace\__loadI3216U($l23 + 104)) === 0))) { goto B626; }
if ((!(($l52 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B500; }
$l44 = (namespace\__loadI32($l1 + 728));
$t143 = namespace\__loadI6432U($l23 + 100);
F1224::run(($l39 + 6280) & 0xFFFFFFFF, $l67, $t143);
$t144 = namespace\__loadI3216U($l39 + 6310);
F137::run(($l39 + 6280) & 0xFFFFFFFF, $l67, $t144);
$t145 = namespace\__loadI3216U($l39 + 6288);
$t146 = F1240::run($l2, $t145, ($l44 + ((($l21 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l103 = $l103 + ($l89 + $t146);
goto B522;
B626:
$l103 = $l89 + $l103;
B522:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B499; }
$l44 = ((namespace\__loadI32($l1 + 3152)) + ((($l51 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l89 = (namespace\__loadF64($l44 + 80));
$l105 = (namespace\__loadF64($l44 + 48));
F1812::run(($l39 + 40) & 0xFFFFFFFF, $l23, $l67, $l68, $l66, 0);
if ((((namespace\__loadI64($l39 + 40)) !== 1))) { goto B655; }
$t153 = namespace\__loadI64($l39 + 48);
$t154 = namespace\__loadF64($l23 + 8);
$l105 = (\unpack('e', \pack('q', $t153))[1]) - $t154;
goto B654;
B655:
$l105 = ($l103 - $l105) - $l89;
B654:
if ((($l101 > $l105))) { goto B497; }
if ((($l105 != $l105))) { goto B497; }
$l89 = $l105;
if ((($l101 != $l105))) { goto B496; }
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l105))[1]) & (\unpack('q', \pack('e', $l101))[1]))))[1];
goto B496;
B503:
if ((($l101 < (0.0)))) { goto B676; }
$l101 = $l102 + $l101;
if ((($l92 > $l101))) { goto B676; }
if ((($l101 != $l101))) { goto B676; }
if ((($l92 == $l101))) { goto B684; }
$l92 = $l101;
goto B676;
B684:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B676:
if ((($l45 === 4294967295))) { goto B692; }
$l40 = 0;
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l45 ^ \PHP_INT_MIN) < ($t163 ^ \PHP_INT_MIN)))) { goto B696; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B696:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l40 ^ \PHP_INT_MIN) < ($t167 ^ \PHP_INT_MIN)))) { goto B498; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l40 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f562(($l39 + 24) & 0xFFFFFFFF, ($l40 + 1496) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B714; }
$t172 = namespace\__loadI64($l39 + 32);
$l101 = (F686::run(\unpack('e', \pack('q', $t172))[1]));
if ((($l92 > $l101))) { goto B714; }
if ((($l101 != $l101))) { goto B714; }
if ((($l92 == $l101))) { goto B726; }
$l92 = $l101;
goto B714;
B726:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B714:
namespace\f562(($l39 + 8) & 0xFFFFFFFF, ($l40 + 1568) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B692; }
$t179 = namespace\__loadI64($l39 + 16);
$l101 = (F686::run(\unpack('e', \pack('q', $t179))[1]));
if ((($l92 > $l101))) { goto B692; }
if ((($l101 != $l101))) { goto B692; }
if ((($l92 == $l101))) { goto B746; }
$l92 = $l101;
goto B692;
B746:
$l92 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
B692:
if (($addr = $l39 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeF64($l0 + 24, $l92);
$__bloodpdfEngineG0 = ($l39 + 9488) & 0xFFFFFFFF;
return;
B502:
namespace\f48(897218295, 36);
namespace\__trap();
B501:
namespace\f48(897218295, 116);
namespace\__trap();
B500:
namespace\f48(897218295, 154);
namespace\__trap();
B499:
namespace\f48(32703571, 42);
namespace\__trap();
B498:
namespace\f48(1093293125, 1625);
namespace\__trap();
B497:
$l89 = $l101;
B496:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l52 = (namespace\__loadI6416U($l40 + 22));
if ((namespace\__ltu64(1, (((($l71 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? $l71 : $l52)))) { continue 1; }
$l101 = $l103 - $l105;
if ((($l102 > $l101))) { continue 1; }
if ((($l101 != $l101))) { continue 1; }
$l102 = (($l102 == $l101)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l101))[1]) & (\unpack('q', \pack('e', $l102))[1]))))[1]) : $l101;
continue 1;
}
B389:
namespace\f48(1093293125, 137);
namespace\__trap();
B388:
namespace\f48(1093293125, 141);
namespace\__trap();
B387:
$l88 = namespace\__add64(((\is_int($v64 = $l88 + $l41) ? $v64 : namespace\__add64($l88, $l41))), 1);
B386:
$l53 = $l98;
$l106 = namespace\__add64(($l94 & 65535), $l53);
$l107 = (int)((($l106 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
$l49 = ($l107) ? $l106 : $l9;
$l108 = (int)((($l53 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)));
$l50 = ($l108) ? $l49 : $l53;
$l109 = 0;
$l101 = 0.0;
$l41 = $l53;
$l103 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = ($l41 & 0xFFFFFFFF);
$l21 = ($l12 + $l40) & 0xFFFFFFFF;
$l44 = ($l40 << (3 & 31)) & 0xFFFFFFFF;
$l40 = ($l10 + $l44) & 0xFFFFFFFF;
$l55 = ($l8 + $l44) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l44 = $l55;
if ((($l50 === $l41))) { goto B823; }
$l23 = 1;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B830; }
$l23 = (namespace\__loadI328U($l21)) ^ 1;
B830:
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l55 = ($l44 + 8) & 0xFFFFFFFF;
$t194 = namespace\__loadF64((((($l41 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l40 : $l44));
$l101 = $l101 + $t194;
$l40 = ($l40 + 8) & 0xFFFFFFFF;
$l52 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l41 = $l52;
if (((($l23 & 1) === 0))) { continue 1; }
break;
}
$l109 = (\is_int($v64 = $l109 + 1) ? $v64 : namespace\__add64($l109, 1));
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t196 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l103 = $l103 + $t196;
$l41 = $l52;
continue 1;
B823:
break;
}
if ((!namespace\__ltu64(((\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1))), $l49))) { goto B862; }
$l41 = (\is_int($v64 = $l49 - $l53) ? $v64 : namespace\__sub64($l49, $l53));
$l52 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
if (((($l41 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B861; }
$l101 = ($l18 * (namespace\__u64tof($l52))) + $l101;
B862:
$l100 = 0;
$l99 = $l95 & 1;
if (($l99)) { goto B872; }
if (($addr = $l1 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l56 ^ \PHP_INT_MIN) < ($t200 ^ \PHP_INT_MIN)))) { goto B872; }
if (($addr = $l1 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l100 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l56 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B872:
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l110 = $l100;
if ((!(($l110 ^ \PHP_INT_MIN) < ($t204 ^ \PHP_INT_MIN)))) { goto B885; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = (($l100 * 3152) & 0xFFFFFFFF);
$l40 = ($t206 + $l55) & 0xFFFFFFFF;
if (($addr = $l40 + 3105) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l111 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l99 === 0))) { goto B899; }
namespace\__storeI64($l39 + 1143, 0);
namespace\__storeI64($l39 + 1136, 0);
namespace\__storeI64($l39 + 1159, 0);
namespace\__storeI64($l39 + 1152, 0);
namespace\__storeI64($l39 + 1175, 0);
namespace\__storeI64($l39 + 1168, 0);
namespace\__storeI64($l39 + 1120, 0);
namespace\__storeI64($l39 + 1127, 0);
$l44 = (namespace\__loadI328U($l39 + 1148));
$l89 = (namespace\__loadF64($l39 + 1136));
$l21 = (namespace\__loadI328U($l39 + 1164));
$l105 = (namespace\__loadF64($l39 + 1152));
$l23 = (namespace\__loadI328U($l39 + 1180));
$l102 = (namespace\__loadF64($l39 + 1168));
goto B898;
B899:
F576::run(($l39 + 1168) & 0xFFFFFFFF, ($l40 + 2720) & 0xFFFFFFFF);
if (($addr = $l39 + 1180) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l102 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F576::run(($l39 + 1152) & 0xFFFFFFFF, ($l40 + 2752) & 0xFFFFFFFF);
if (($addr = $l39 + 1164) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l105 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F576::run(($l39 + 1136) & 0xFFFFFFFF, ($l40 + 2768) & 0xFFFFFFFF);
if (($addr = $l39 + 1148) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l89 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F576::run(($l39 + 1120) & 0xFFFFFFFF, ($l40 + 2736) & 0xFFFFFFFF);
B898:
$l112 = ((($l71 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN))) ? $l71 : $l96;
$l113 = (F976::run($l102, $l23));
$l114 = (F976::run($l105, $l21));
$l104 = (F976::run($l89, $l44));
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t224 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1132) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t225 = \ord($__bloodpdfEngineM[$addr]);
$l115 = (F976::run($t224, $t225));
if (($addr = $l39 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1856, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1848, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1832, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1840, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1816, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1824, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1800, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l39 + 1808, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l95 = 1;
if (($l19 & 1)) { goto B985; }
$l116 = (int)(($l113 > (0.0)));
$l117 = (int)(($l114 > (0.0)));
$l118 = (int)(($l104 > (0.0)));
$l94 = (int)(($l115 > (0.0)));
$l119 = $l115;
$l120 = $l104;
$l121 = $l114;
$l122 = $l113;
goto B856;
B985:
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B998; }
$l41 = (\is_int($v64 = $l36 + $l112) ? $v64 : namespace\__add64($l36, $l112));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B860; }
namespace\f45(1093293125, 423);
namespace\__trap();
B998:
if ((($l5 === 0))) { goto B1010; }
namespace\__storeI64($l39 + 1775, 0);
namespace\__storeI64($l39 + 1768, 0);
$l52 = $l60;
if (($l59)) { goto B1009; }
$l52 = $l60;
if (((($l94 & 65535) !== 1))) { goto B1009; }
$l52 = $l60;
$t242 = namespace\__loadI64($l70);
if ((!(($l91 ^ \PHP_INT_MIN) < ($t242 ^ \PHP_INT_MIN)))) { goto B1009; }
$l52 = $l60;
$l40 = ((namespace\__loadI32($l69)) + ((($l51 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l40 + 4)) !== $l98))) { goto B1009; }
$l52 = $l60;
if ((((namespace\__loadI3216U($l40 + 20)) !== 1))) { goto B1009; }
$l52 = $l60;
if ((((namespace\__loadI3216U($l40 + 22)) !== 1))) { goto B1009; }
$t251 = namespace\__loadI32($l40);
F1813::run(($l39 + 1768) & 0xFFFFFFFF, $l1, $t251, 1);
goto B859;
B1010:
if (($l86)) { goto B1043; }
F577::run(($l39 + 1848) & 0xFFFFFFFF, ($l39 + 1168) & 0xFFFFFFFF, $l28);
$t253 = namespace\__loadF64($l39 + 1848);
$t254 = namespace\__loadI328U($l39 + 1860);
$l116 = (int)(((F976::run($t253, $t254)) > (0.0)));
goto B857;
B1043:
namespace\__storeI64($l39 + 1791, 0);
namespace\__storeI64($l39 + 1784, 0);
$l41 = ((($l25 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l25 : $l49;
$l50 = (\is_int($v64 = $l41 - $l53) ? $v64 : namespace\__sub64($l41, $l53));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l24 + (($l98 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1059; }
F577::run(($l39 + 592) & 0xFFFFFFFF, ($l39 + 1784) & 0xFFFFFFFF, $l40);
namespace\__storeI64($l39 + 1792, (namespace\__loadI64($l39 + 600)));
namespace\__storeI64($l39 + 1784, (namespace\__loadI64($l39 + 592)));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
B1059:
F1814::run(($l39 + 6280) & 0xFFFFFFFF, ($l39 + 1168) & 0xFFFFFFFF, ($l39 + 1784) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1856, (namespace\__loadI64($l39 + 6288)));
namespace\__storeI64($l39 + 1848, (namespace\__loadI64($l39 + 6280)));
goto B858;
B1009:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l52 === $l61))) { goto B859; }
$l21 = ($l3 + (((($l52 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l21 + 8));
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1089; }
$l40 = ((namespace\__loadI32($l21)) + $l44) & 0xFFFFFFFF;
$t265 = namespace\__loadI6416U((($l40 + 22) & 0xFFFFFFFF));
if (((((\is_int($v64 = $l52 + $t265) ? $v64 : namespace\__add64($l52, $t265))) !== $l5))) { goto B1094; }
$l50 = (namespace\__loadI6432U((($l40 + 4) & 0xFFFFFFFF)));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1094; }
$t269 = namespace\__loadI6416U((($l40 + 20) & 0xFFFFFFFF));
if ((!namespace\__ltu64($l53, ((\is_int($v64 = $t269 + $l50) ? $v64 : namespace\__add64($t269, $l50)))))) { goto B1094; }
$t271 = namespace\__loadI32($l40);
F1813::run(($l39 + 848) & 0xFFFFFFFF, $l1, $t271, 1);
F577::run(($l39 + 576) & 0xFFFFFFFF, ($l39 + 1768) & 0xFFFFFFFF, ($l39 + 848) & 0xFFFFFFFF);
namespace\__storeI64($l39 + 1776, (namespace\__loadI64($l39 + 584)));
namespace\__storeI64($l39 + 1768, (namespace\__loadI64($l39 + 576)));
B1094:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
B1089:
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
continue 1;
}
B885:
namespace\f48(1093293125, 315);
namespace\__trap();
B861:
namespace\f45(1093293125, 290);
namespace\__trap();
B860:
if (($addr = $l35 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l123 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
if ((($l123 === 0))) { goto B1130; }
if (($addr = $l35 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l124 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\f20(($l39 + 320) & 0xFFFFFFFF, $l36, 0, $l52, 0);
$l125 = ((($l41 ^ \PHP_INT_MIN) < ($l124 ^ \PHP_INT_MIN))) ? $l41 : $l124;
namespace\f20(($l39 + 336) & 0xFFFFFFFF, $l125, 0, $l52, 0);
if (($addr = $l39 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
if (($addr = $l39 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
$l102 = 0.0;
if (($addr = $l39 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l126 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l39 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l106 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l96 = $l53;
$l127 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = ((int)(!(($l124 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) & ((int)((($l96 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))));
$l41 = $l96;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 !== $l41))) { goto B1170; }
$l91 = ((($l125 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l125;
$l105 = 0.0;
$l106 = $l36;
$l120 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = $l106;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l91 === $l41))) { goto B1186; }
if (((($l52 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B1191; }
namespace\f20(($l39 + 304) & 0xFFFFFFFF, $l41, 0, $l123, 0);
if (($addr = $l39 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B1182; }
if (($addr = $l39 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l96 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l50 = (\is_int($v64 = $l96 + $l53) ? $v64 : namespace\__add64($l96, $l53));
if (((($l50 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B1181; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l50 ^ \PHP_INT_MIN) < ($t288 ^ \PHP_INT_MIN)))) { goto B1180; }
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l89 = (F981::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l105 > $l89))) { goto B1191; }
if ((($l89 != $l89))) { goto B1191; }
if ((($l105 == $l89))) { goto B1217; }
$l105 = $l89;
goto B1191;
B1217:
$l105 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1];
B1191:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if (((($l52 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l39 + 288) & 0xFFFFFFFF, $l106, 0, $l123, 0);
if (($addr = $l39 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B1179; }
if (($addr = $l39 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l96 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l50 = (\is_int($v64 = $l96 + $l49) ? $v64 : namespace\__add64($l96, $l49));
if (((($l50 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B1178; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l50 ^ \PHP_INT_MIN) < ($t300 ^ \PHP_INT_MIN)))) { goto B1177; }
$l106 = $l41;
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l89 = (F981::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l120 > $l89))) { continue 1; }
$l106 = $l41;
if ((($l89 != $l89))) { continue 1; }
$l120 = (($l120 == $l89)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l120))[1]))))[1]) : $l89;
$l106 = $l41;
continue 1;
B1186:
break;
}
$l121 = $l127 * (0.5);
$l122 = $l102 * (0.5);
$l40 = $l20 & 1;
$l119 = (($l40) ? $l105 : $l120) * (0.5);
$l120 = (($l40) ? $l120 : $l105) * (0.5);
$l94 = 0;
$l95 = 0;
$l118 = 0;
$l117 = 0;
$l116 = 0;
goto B856;
B1182:
namespace\f45(1093293125, 510);
namespace\__trap();
B1181:
namespace\f45(1093293125, 509);
namespace\__trap();
B1180:
namespace\f48(1093293125, 505);
namespace\__trap();
B1179:
namespace\f45(1093293125, 528);
namespace\__trap();
B1178:
namespace\f45(1093293125, 527);
namespace\__trap();
B1177:
namespace\f48(1093293125, 523);
namespace\__trap();
B1170:
if ((($l40 === 0))) { goto B1291; }
if (($l44)) { goto B1167; }
$l91 = (\is_int($v64 = $l106 + $l41) ? $v64 : namespace\__add64($l106, $l41));
if (((($l91 ^ \PHP_INT_MIN) < ($l106 ^ \PHP_INT_MIN)))) { goto B1162; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l91 ^ \PHP_INT_MIN) < ($t309 ^ \PHP_INT_MIN)))) { goto B1161; }
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l89 = (F981::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l91 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l102 > $l89))) { goto B1291; }
if ((($l89 != $l89))) { goto B1291; }
if ((($l102 == $l89))) { goto B1311; }
$l102 = $l89;
goto B1291;
B1311:
$l102 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l102))[1]))))[1];
B1291:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if ((!(($l96 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
if (($l21)) { goto B1160; }
$l91 = namespace\__add64($l126, ((\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1))));
if (((($l91 ^ \PHP_INT_MIN) < ($l126 ^ \PHP_INT_MIN)))) { goto B1159; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l91 ^ \PHP_INT_MIN) < ($t319 ^ \PHP_INT_MIN)))) { goto B1158; }
$l96 = $l41;
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l89 = (F981::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l91 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l127 > $l89))) { continue 1; }
$l96 = $l41;
if ((($l89 != $l89))) { continue 1; }
$l127 = (($l127 == $l89)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l127))[1]))))[1]) : $l89;
$l96 = $l41;
continue 1;
B1167:
break;
}
namespace\f45(1093293125, 460);
namespace\__trap();
B1162:
namespace\f45(1093293125, 459);
namespace\__trap();
B1161:
namespace\f48(1093293125, 455);
namespace\__trap();
B1160:
namespace\f45(1093293125, 483);
namespace\__trap();
B1159:
namespace\f45(1093293125, 482);
namespace\__trap();
B1158:
namespace\f48(1093293125, 478);
namespace\__trap();
B1130:
namespace\f45(1093293125, 430);
namespace\__trap();
B859:
F1814::run(($l39 + 6280) & 0xFFFFFFFF, ($l39 + 1168) & 0xFFFFFFFF, ($l39 + 1768) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1856, (namespace\__loadI64($l39 + 6288)));
namespace\__storeI64($l39 + 1848, (namespace\__loadI64($l39 + 6280)));
B858:
$l116 = (namespace\__loadI328U($l39 + 6296));
B857:
$l41 = (\is_int($v64 = $l112 + $l5) ? $v64 : namespace\__add64($l112, $l5));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1383; }
namespace\__storeI64($l39 + 1759, 0);
namespace\__storeI64($l39 + 1752, 0);
$l21 = ($l3 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l21 + 8));
if (($l59)) { goto B1382; }
if (((($l94 & 65535) !== 1))) { goto B1382; }
if ((!(($l91 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B1382; }
$l40 = ((namespace\__loadI32($l21)) + ((($l51 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l40 + 4)) !== $l98))) { goto B1382; }
if ((((namespace\__loadI3216U($l40 + 20)) !== 1))) { goto B1382; }
$t338 = namespace\__loadI32($l40);
F1813::run(($l39 + 1752) & 0xFFFFFFFF, $l1, $t338, 0);
goto B1381;
B1383:
if (($l87)) { goto B1410; }
F577::run(($l39 + 1832) & 0xFFFFFFFF, ($l39 + 1152) & 0xFFFFFFFF, $l29);
$t340 = namespace\__loadF64($l39 + 1832);
$t341 = namespace\__loadI328U($l39 + 1844);
$l117 = (int)(((F976::run($t340, $t341)) > (0.0)));
goto B1379;
B1410:
namespace\__storeI64($l39 + 1743, 0);
namespace\__storeI64($l39 + 1736, 0);
$l41 = ((($l27 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l27 : $l49;
$l50 = (\is_int($v64 = $l41 - $l53) ? $v64 : namespace\__sub64($l41, $l53));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l26 + (($l98 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1426; }
F577::run(($l39 + 544) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, $l40);
namespace\__storeI64($l39 + 1744, (namespace\__loadI64($l39 + 552)));
namespace\__storeI64($l39 + 1736, (namespace\__loadI64($l39 + 544)));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
B1426:
F1814::run(($l39 + 6280) & 0xFFFFFFFF, ($l39 + 1152) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1840, (namespace\__loadI64($l39 + 6288)));
namespace\__storeI64($l39 + 1832, (namespace\__loadI64($l39 + 6280)));
goto B1380;
B1382:
$l40 = 20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1381; }
$l44 = ((namespace\__loadI32($l21)) + $l40) & 0xFFFFFFFF;
$l50 = (namespace\__loadI6432U((($l44 + 4294967280) & 0xFFFFFFFF)));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1453; }
$t352 = namespace\__loadI6416U($l44);
if ((!namespace\__ltu64($l53, ((\is_int($v64 = $t352 + $l50) ? $v64 : namespace\__add64($t352, $l50)))))) { goto B1453; }
$t354 = namespace\__loadI32((($l44 + 4294967276) & 0xFFFFFFFF));
F1813::run(($l39 + 832) & 0xFFFFFFFF, $l1, $t354, 0);
F577::run(($l39 + 560) & 0xFFFFFFFF, ($l39 + 1752) & 0xFFFFFFFF, ($l39 + 832) & 0xFFFFFFFF);
namespace\__storeI64($l39 + 1760, (namespace\__loadI64($l39 + 568)));
namespace\__storeI64($l39 + 1752, (namespace\__loadI64($l39 + 560)));
B1453:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
B1381:
F1814::run(($l39 + 6280) & 0xFFFFFFFF, ($l39 + 1152) & 0xFFFFFFFF, ($l39 + 1752) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1840, (namespace\__loadI64($l39 + 6288)));
namespace\__storeI64($l39 + 1832, (namespace\__loadI64($l39 + 6280)));
B1380:
$l117 = (namespace\__loadI328U($l39 + 6296));
B1379:
if (($l98)) { goto B1486; }
F577::run(($l39 + 1816) & 0xFFFFFFFF, ($l39 + 1136) & 0xFFFFFFFF, $l30);
$t361 = namespace\__loadF64($l39 + 1816);
$t362 = namespace\__loadI328U($l39 + 1828);
$l118 = (int)(((F976::run($t361, $t362)) > (0.0)));
goto B1485;
B1486:
if ((($l91 === 0))) { goto B1497; }
$t365 = namespace\__loadI6416U((($l22 + 4294967288) & 0xFFFFFFFF));
$t366 = namespace\__loadI6432U((($l22 + 4294967272) & 0xFFFFFFFF));
if (((((\is_int($v64 = $t365 + $t366) ? $v64 : namespace\__add64($t365, $t366))) !== $l53))) { goto B1497; }
$t368 = namespace\__loadI32((($l22 + 4294967268) & 0xFFFFFFFF));
F1813::run(($l39 + 1104) & 0xFFFFFFFF, $l1, $t368, 3);
goto B1496;
B1497:
if ((($l59 === 0))) { goto B1508; }
F1815::run(($l39 + 1104) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l53, 1);
goto B1496;
B1508:
namespace\__storeI64($l39 + 1111, 0);
namespace\__storeI64($l39 + 1104, 0);
B1496:
F1814::run(($l39 + 6280) & 0xFFFFFFFF, ($l39 + 1136) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1824, (namespace\__loadI64($l39 + 6288)));
namespace\__storeI64($l39 + 1816, (namespace\__loadI64($l39 + 6280)));
$l118 = (namespace\__loadI328U($l39 + 6296));
B1485:
if (($l107)) { goto B1526; }
F577::run(($l39 + 1800) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, $l31);
$t374 = namespace\__loadF64($l39 + 1800);
$t375 = namespace\__loadI328U($l39 + 1812);
$l89 = (F976::run($t374, $t375));
$l94 = (int)(($l89 > (0.0)));
goto B1525;
B1526:
if ((!(($l88 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1538; }
$l40 = ($l93 + (namespace\__mul32((($l88 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t378 = namespace\__loadI6432U($l40 + 4);
if ((($l106 !== $t378))) { goto B1538; }
$t380 = namespace\__loadI32($l40);
F1813::run(($l39 + 1088) & 0xFFFFFFFF, $l1, $t380, 2);
goto B1537;
B1538:
if ((($l59 === 0))) { goto B1549; }
F1815::run(($l39 + 1088) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l106, 0);
goto B1537;
B1549:
namespace\__storeI64($l39 + 1095, 0);
namespace\__storeI64($l39 + 1088, 0);
B1537:
F1814::run(($l39 + 6280) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, ($l39 + 1088) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1808, (namespace\__loadI64($l39 + 6288)));
namespace\__storeI64($l39 + 1800, (namespace\__loadI64($l39 + 6280)));
$l94 = (namespace\__loadI328U($l39 + 6296));
$t385 = namespace\__loadF64($l39 + 1800);
$t386 = namespace\__loadI328U($l39 + 1812);
$l89 = (F976::run($t385, $t386));
B1525:
$l119 = $l89 * (0.5);
$t388 = namespace\__loadF64($l39 + 1848);
$t389 = namespace\__loadI328U($l39 + 1860);
$l122 = (F976::run($t388, $t389)) * (0.5);
$t391 = namespace\__loadF64($l39 + 1832);
$t392 = namespace\__loadI328U($l39 + 1844);
$l121 = (F976::run($t391, $t392)) * (0.5);
$t394 = namespace\__loadF64($l39 + 1816);
$t395 = namespace\__loadI328U($l39 + 1828);
$l120 = (F976::run($t394, $t395)) * (0.5);
B856:
$l89 = (((1 ^ \PHP_INT_MIN) < ($l109 ^ \PHP_INT_MIN))) ? ($l103 + ($l18 * (namespace\__u64tof(((\is_int($v64 = $l109 + -1) ? $v64 : namespace\__add64($l109, -1))))))) : $l103;
$l51 = $l108 & ((int)(($l109 === 0)));
$l128 = 0.0;
$l41 = ($l20 & 1) ? (namespace\__sub64($l49, (((int)(($l49 !== 0)))))) : $l53;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1587; }
$l128 = (namespace\__loadF64((($l6 + (((($l41 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1587:
$l127 = ($l51) ? $l101 : $l89;
if ((($l99 === 0))) { goto B1596; }
namespace\__storeI64($l39 + 6224, 0);
namespace\__storeI64($l39 + 6232, 0);
namespace\__storeI64($l39 + 6240, 0);
namespace\__storeI64($l39 + 6248, 0);
namespace\__storeI64($l39 + 5808, 0);
namespace\__storeI64($l39 + 5816, 0);
namespace\__storeI64($l39 + 5824, 0);
namespace\__storeI64($l39 + 5832, 0);
namespace\__storeI64($l39 + 5496, 0);
namespace\__storeI64($l39 + 5504, 0);
namespace\__storeI64($l39 + 5512, 0);
namespace\__storeI64($l39 + 5520, 0);
$l105 = 0.0;
$l101 = 0.0;
$l89 = ($l127 - $l120) - $l119;
if (((((int)(($l89 >= (0.0)))) === 0))) { goto B1613; }
$l101 = $l89;
if ((($l89 != (0.0)))) { goto B1613; }
$l101 = 0.0;
B1613:
namespace\__zero24($l39 + 9464);
namespace\__storeI64($l39 + 9440, 0);
namespace\__storeI64($l39 + 9448, 0);
namespace\__storeI64($l39 + 9456, 0);
$l22 = 0;
namespace\__storeI328($l39 + 9439, 0);
$l50 = (($l54) ? $l97 : 0);
$l41 = (\is_int($v64 = $l50 + $l54) ? $v64 : namespace\__add64($l50, $l54));
$l41 = ($l54) ? (((($l41 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l41 : $l16) : 1;
$l52 = ((($l50 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l50;
$l104 = $l128 + $l120;
$l102 = 0.0;
$l89 = $l122;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l52))) { goto B1649; }
$l40 = $l56;
if ((($l54 === 0))) { goto B1653; }
if ((!(($l50 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1648; }
$l40 = (namespace\__loadI32((($l15 + (((($l50 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1653:
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
if (((($l40 >= 0x80000000 ? $l40 - 0x100000000 : $l40) > namespace\__s32(4294967294)))) { goto B1662; }
$l44 = $l40 & 1073741823;
$l21 = $l40 & 1073741824;
$l23 = (int)(($l21 === 0));
F973::run(($l39 + 128) & 0xFFFFFFFF, $l1, $l44, $l23);
$l41 = (namespace\__loadI64($l39 + 128));
if (((($l41 & 255) !== 1))) { continue 1; }
$l41 = (($l41 >> 32) & 4294967295);
$t409 = namespace\__loadI64($l1 + 736);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t409 ^ \PHP_INT_MIN)))) { goto B1673; }
$t411 = namespace\__loadI32($l1 + 728);
$l55 = ($l41 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l39 + 2216) & 0xFFFFFFFF, ($t411 + ((($l55 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l39 + 2216) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l39 + 6280) & 0xFFFFFFFF, ($l39 + 2216) & 0xFFFFFFFF, 3152);
$l40 = 0;
$t412 = namespace\__loadI64($l1 + 2432);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t412 ^ \PHP_INT_MIN)))) { goto B1684; }
$l40 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l44 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1684:
$t416 = namespace\__loadI64($l1 + 736);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t416 ^ \PHP_INT_MIN)))) { goto B1647; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l1 + 728)) + ((($l40 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3059)) & 30) === 8))) { goto B1695; }
if (($l21)) { goto B1695; }
$l53 = (namespace\__loadI64($l39 + 8720));
$l41 = (namespace\__loadI64($l39 + 8744));
$l91 = (namespace\__loadI64($l39 + 8696));
if ((($l91 !== 0))) { goto B1706; }
if ((($l41 !== 0))) { goto B1706; }
if ((($l53 === 0))) { goto B1695; }
B1706:
$t428 = namespace\__loadI32($l39 + 8688);
$t429 = namespace\__loadI32($l39 + 8736);
$t430 = namespace\__loadI32($l39 + 8712);
$t431 = namespace\__loadI32($l1 + 4924);
F974::run($l1, (($l91 === 0)) ? 1299584 : $t428, $l91, (($l41 === 0)) ? 1299584 : $t429, $l41, (($l53 === 0)) ? 1299584 : $t430, $l53, $t431);
B1695:
if (((((F1269::run((namespace\__loadI328U($l39 + 9339)))) & 1) === 0))) { goto B1722; }
namespace\f888(($l39 + 6280) & 0xFFFFFFFF);
F1353::run($l1, $l2, ($l39 + 9440) & 0xFFFFFFFF, $l44, $l17, $l23, $l101, $l32, -1.0, $l20, $l33, ($l39 + 9439) & 0xFFFFFFFF);
continue 1;
B1722:
if ((($l21 === 0))) { goto B1731; }
F1265::run($l1, $l44);
B1731:
$t436 = namespace\__loadI32($l39 + 9440);
$l41 = (namespace\__loadI64($l39 + 9448));
if (((((F1237::run((($l41 === 0)) ? 1299584 : $t436, $l41)) & 1) === 0))) { goto B1646; }
namespace\__storeI64($l39 + 6272, (namespace\__loadI64($l39 + 9456)));
namespace\__storeI64($l39 + 6264, (namespace\__loadI64($l39 + 9448)));
namespace\__storeI64($l39 + 6256, (namespace\__loadI64($l39 + 9440)));
namespace\__storeI64($l39 + 9440, 0);
namespace\__storeI64($l39 + 9448, 0);
namespace\__storeI64($l39 + 9456, 0);
$l40 = $l22 & 1;
$l89 = ($l40) ? (($l105 + $l102) + $l89) : $l89;
F1253::run(($l39 + 6224) & 0xFFFFFFFF, $l1, $l2, ($l39 + 6256) & 0xFFFFFFFF, $l104, $l89, $l101, $l17);
$l21 = (namespace\__loadI32($l39 + 6224));
namespace\__storeI64($l39 + 6224, 0);
$l53 = (namespace\__loadI64($l39 + 6232));
namespace\__storeI64($l39 + 6232, 0);
$l91 = (namespace\__loadI64($l39 + 6240));
namespace\__storeI64($l39 + 6240, 0);
$l102 = ($l40) ? (0.0) : $l102;
$l105 = ($l40) ? (0.0) : $l105;
$l103 = (namespace\__loadF64($l39 + 6248));
$l41 = $l53;
$l40 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1769; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 6112) & 0xFFFFFFFF, $l40, 112);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 112) & 0xFFFFFFFF;
namespace\f145(($l39 + 9464) & 0xFFFFFFFF, ($l39 + 6112) & 0xFFFFFFFF);
continue 1;
}
B1769:
$l22 = 0;
$l41 = (namespace\__loadI64(0 + 1299352));
$l96 = $l41 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l96 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l96 + 1) ? $v64 : namespace\__add64($l96, 1)))) | ($l41 & -4294967296));
namespace\f150($l21, ($l21) ? ((($l91 === 0)) ? $l53 : 0) : $l53, $l91);
namespace\__storeI6432(0 + 1299352, $l41);
namespace\__storeI328($l39 + 9439, 0);
$l89 = $l89 + $l103;
goto B1639;
B1673:
namespace\f48(1578288557, 86);
namespace\__trap();
B1662:
$t449 = namespace\__loadI64($l1 + 2648);
$l41 = $l40;
if ((!(($l41 ^ \PHP_INT_MIN) < ($t449 ^ \PHP_INT_MIN)))) { goto B1645; }
$t451 = namespace\__loadI32($l1 + 2640);
$l44 = (($l40 * 28) & 0xFFFFFFFF);
$t453 = ((namespace\__loadI328U((($t451 + $l44) & 0xFFFFFFFF) + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t453 === 0) { goto B1799; } elseif ($t453 === 1) { goto B1800; } else { continue 1; }
B1800:
F526::run(($l39 + 216) & 0xFFFFFFFF, $l64, $l40);
$l53 = (namespace\__loadI64($l39 + 232));
namespace\__storeI64($l39 + 5904, $l53);
namespace\__storeI64($l39 + 5896, (namespace\__loadI64($l39 + 224)));
namespace\__storeI64($l39 + 5888, (namespace\__loadI64($l39 + 216)));
if ((((namespace\__loadI64($l39 + 9448)) !== 0))) { goto B1815; }
if (((((F1566::run(($l39 + 5888) & 0xFFFFFFFF)) & 1) === 0))) { goto B1815; }
if ((($l53 < 1))) { continue 1; }
namespace\f64(($l39 + 5888) & 0xFFFFFFFF);
continue 1;
B1815:
$t462 = namespace\__loadI64($l1 + 736);
if ((!(($l72 ^ \PHP_INT_MIN) < ($t462 ^ \PHP_INT_MIN)))) { goto B1644; }
$l40 = ((namespace\__loadI32($l1 + 728)) + ((($l17 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1251::run(($l39 + 2216) & 0xFFFFFFFF, $l2, $l40);
$t465 = namespace\__loadI64($l1 + 2648);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t465 ^ \PHP_INT_MIN)))) { goto B1643; }
$t468 = namespace\__loadI32((((namespace\__loadI32($l1 + 2640)) + $l44) & 0xFFFFFFFF) + 20);
$t469 = namespace\__loadF64($l39 + 2216);
$t470 = namespace\__loadF64($l39 + 2224);
$t471 = namespace\__loadF64($l39 + 2232);
$t472 = namespace\__loadF64($l39 + 2240);
F1252::run(($l39 + 9440) & 0xFFFFFFFF, $l2, ($l39 + 5888) & 0xFFFFFFFF, $l40, $l17, $t468, $l33, 0, 1, $t469, $t470, $t471, $t472, ($l39 + 9439) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l39 + 5904)) < 1))) { continue 1; }
namespace\f64(($l39 + 5888) & 0xFFFFFFFF);
continue 1;
B1799:
F906::run(($l39 + 192) & 0xFFFFFFFF, $l64, $l40);
$l53 = (namespace\__loadI64($l39 + 208));
namespace\__storeI64($l39 + 5880, $l53);
$l91 = (namespace\__loadI64($l39 + 200));
namespace\__storeI64($l39 + 5872, $l91);
namespace\__storeI32($l39 + 5868, (namespace\__loadI32($l39 + 196)));
$l21 = (namespace\__loadI32($l39 + 192));
namespace\__storeI32($l39 + 5864, $l21);
if (((((F1351::run(($l39 + 5864) & 0xFFFFFFFF)) & 1) === 0))) { goto B1861; }
if ((($l53 < 1))) { continue 1; }
namespace\f64(($l39 + 5864) & 0xFFFFFFFF);
continue 1;
B1861:
$l44 = 0;
$t482 = namespace\__loadI64($l1 + 2432);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t482 ^ \PHP_INT_MIN)))) { goto B1871; }
$l44 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1871:
$t486 = namespace\__loadI64($l1 + 736);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t486 ^ \PHP_INT_MIN)))) { goto B1642; }
$l23 = ((namespace\__loadI32($l1 + 728)) + ((($l44 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l44 = (namespace\__loadI328U($l23 + 3059));
if ((($l44 !== 20))) { goto B1882; }
if ((($l53 < 1))) { continue 1; }
namespace\f64(($l39 + 5864) & 0xFFFFFFFF);
continue 1;
B1882:
if (((((F1269::run($l44)) & 1) === 0))) { goto B1899; }
if ((($l53 >= 1))) { goto B1898; }
goto B1895;
B1899:
$l44 = (int)(($l53 < -6917529027641081856));
$l41 = namespace\__add64((($l44) ? (((($l53 >> 56) & 255)) & 31) : $l91), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B1897; }
$t496 = ($l41 & 0xFFFFFFFF);
if ($t496 === 0) { goto B1912; } elseif ($t496 === 1) { goto B1911; } else { goto B1912; }
B1912:
if (((namespace\f21(($l44) ? (($l39 + 5864) & 0xFFFFFFFF) : $l21, 1054290, 2)))) { goto B1897; }
if ((($l53 >= 1))) { goto B1898; }
goto B1896;
B1911:
if (((namespace\f21(($l44) ? (($l39 + 5864) & 0xFFFFFFFF) : $l21, 1054279, 3)))) { goto B1897; }
if ((($l53 < 1))) { goto B1896; }
B1898:
namespace\f64(($l39 + 5864) & 0xFFFFFFFF);
goto B1896;
B1897:
$l44 = (F1295::run(($l39 + 5864) & 0xFFFFFFFF));
if ((($l53 < 1))) { goto B1934; }
namespace\f64(($l39 + 5864) & 0xFFFFFFFF);
B1934:
if (((($l44 & 1) === 0))) { goto B1894; }
B1896:
$l44 = (namespace\__loadI328U($l23 + 3059));
B1895:
if (((($l44 & 255) === 0))) { goto B1894; }
F1350::run($l1, $l2, ($l39 + 9440) & 0xFFFFFFFF, $l40, $l17, $l101, $l32, -1.0, $l20, $l33, ($l39 + 9439) & 0xFFFFFFFF);
continue 1;
B1894:
$t508 = namespace\__loadI32($l39 + 9440);
$l41 = (namespace\__loadI64($l39 + 9448));
if (((((F1237::run((($l41 === 0)) ? 1299584 : $t508, $l41)) & 1) === 0))) { goto B1641; }
namespace\__storeI64($l39 + 5856, (namespace\__loadI64($l39 + 9456)));
namespace\__storeI64($l39 + 5848, (namespace\__loadI64($l39 + 9448)));
namespace\__storeI64($l39 + 5840, (namespace\__loadI64($l39 + 9440)));
namespace\__storeI64($l39 + 9440, 0);
namespace\__storeI64($l39 + 9448, 0);
namespace\__storeI64($l39 + 9456, 0);
$l44 = $l22 & 1;
$l89 = ($l44) ? (($l105 + $l102) + $l89) : $l89;
F1253::run(($l39 + 5808) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5840) & 0xFFFFFFFF, $l104, $l89, $l101, $l17);
$l21 = (namespace\__loadI32($l39 + 5808));
namespace\__storeI64($l39 + 5808, 0);
$l53 = (namespace\__loadI64($l39 + 5816));
namespace\__storeI64($l39 + 5816, 0);
$l91 = (namespace\__loadI64($l39 + 5824));
namespace\__storeI64($l39 + 5824, 0);
$l115 = ($l44) ? (0.0) : $l102;
$l113 = ($l44) ? (0.0) : $l105;
$l105 = (namespace\__loadF64($l39 + 5832));
$l41 = $l53;
$l44 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1983; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 5696) & 0xFFFFFFFF, $l44, 112);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 112) & 0xFFFFFFFF;
namespace\f145(($l39 + 9464) & 0xFFFFFFFF, ($l39 + 5696) & 0xFFFFFFFF);
continue 1;
}
B1983:
$l22 = 0;
$l41 = (namespace\__loadI64(0 + 1299352));
$l96 = $l41 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l96 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l96 + 1) ? $v64 : namespace\__add64($l96, 1)))) | ($l41 & -4294967296));
namespace\f150($l21, ($l21) ? ((($l91 === 0)) ? $l53 : 0) : $l53, $l91);
namespace\__storeI6432(0 + 1299352, $l41);
namespace\__storeI328($l39 + 9439, 0);
$l89 = $l89 + $l105;
goto B1640;
B1649:
$t521 = namespace\__loadI32($l39 + 9440);
$l41 = (namespace\__loadI64($l39 + 9448));
if (((((F1237::run((($l41 === 0)) ? 1299584 : $t521, $l41)) & 1) === 0))) { goto B2008; }
namespace\__storeI64($l39 + 5544, (namespace\__loadI64($l39 + 9456)));
namespace\__storeI64($l39 + 5536, (namespace\__loadI64($l39 + 9448)));
namespace\__storeI64($l39 + 5528, (namespace\__loadI64($l39 + 9440)));
namespace\__storeI64($l39 + 9440, 0);
namespace\__storeI64($l39 + 9448, 0);
namespace\__storeI64($l39 + 9456, 0);
F1244::run(0, 0, 0);
$l89 = ($l22 & 1) ? (($l105 + $l102) + $l89) : $l89;
F1253::run(($l39 + 5496) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5528) & 0xFFFFFFFF, $l104, $l89, $l101, $l17);
$l101 = (namespace\__loadF64($l39 + 5520));
$l50 = (namespace\__loadI64($l39 + 5512));
$l52 = (namespace\__loadI64($l39 + 5504));
$l41 = $l52;
$l44 = (namespace\__loadI32($l39 + 5496));
$l40 = $l44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2007; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 2216) & 0xFFFFFFFF, $l40, 112);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 112) & 0xFFFFFFFF;
namespace\f145(($l39 + 9464) & 0xFFFFFFFF, ($l39 + 2216) & 0xFFFFFFFF);
continue 1;
}
B2008:
$t533 = namespace\__loadI32($l39 + 9440);
$t534 = namespace\__loadI64($l39 + 9448);
$t535 = namespace\__loadI64($l39 + 9456);
F1244::run($t533, $t534, $t535);
if (((($l22 & 1) === 0))) { goto B2006; }
$l89 = ($l105 + $l102) + $l89;
goto B2006;
B2007:
$l41 = (namespace\__loadI64(0 + 1299352));
$l53 = $l41 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l53 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1)))) | ($l41 & -4294967296));
namespace\f150($l44, ($l44) ? ((($l50 === 0)) ? $l52 : 0) : $l52, $l50);
namespace\__storeI6432(0 + 1299352, $l41);
$l89 = $l89 + $l101;
B2006:
namespace\__fill($__bloodpdfEngineM, ($l39 + 5400) & 0xFFFFFFFF, 0, 64);
namespace\__storeF64($l39 + 5488, $l120);
namespace\__storeF64($l39 + 5472, $l119);
namespace\__storeF64($l39 + 5464, $l122);
namespace\__storeF64($l39 + 5480, $l121);
$l40 = (F1255::run($l1, ($l39 + 5400) & 0xFFFFFFFF));
namespace\__storeF64($l39 + 5392, $l121 + $l89);
namespace\__storeF64($l39 + 5384, $l127);
namespace\__storeI64($l39 + 5376, 0);
namespace\__storeF64($l39 + 5368, $l128);
F141::run(($l39 + 864) & 0xFFFFFFFF, 11, ($l39 + 5368) & 0xFFFFFFFF, 0, $l40, 0, 0, ($l39 + 9464) & 0xFFFFFFFF);
goto B1595;
B1648:
namespace\f48(1578288557, 63);
namespace\__trap();
B1647:
namespace\f48(1578288557, 95);
namespace\__trap();
B1646:
F1238::run(($l39 + 9440) & 0xFFFFFFFF);
goto B1639;
B1645:
namespace\f48(1578288557, 325);
namespace\__trap();
B1644:
namespace\f48(1578288557, 358);
namespace\__trap();
B1643:
namespace\f48(1578288557, 376);
namespace\__trap();
B1642:
namespace\f48(1578288557, 413);
namespace\__trap();
B1641:
F1238::run(($l39 + 9440) & 0xFFFFFFFF);
$l113 = $l105;
$l115 = $l102;
B1640:
F508::run(($l39 + 5584) & 0xFFFFFFFF, $l1, $l2, $l40, $l101, $l32, $l33, 0, 0.0);
$t539 = namespace\__loadI32($l39 + 5672);
F537::run(($l39 + 5552) & 0xFFFFFFFF, $t539, $l68);
$t540 = namespace\__loadF64($l39 + 5568);
F1277::run(($l39 + 176) & 0xFFFFFFFF, $t540);
$l103 = (namespace\__loadF64($l39 + 5552));
$l105 = (namespace\__loadF64($l39 + 184));
$l102 = (namespace\__loadF64($l39 + 176));
if (((($l22 & 1) === 0))) { goto B2115; }
F1277::run(($l39 + 160) & 0xFFFFFFFF, $l103);
$t545 = namespace\__loadF64($l39 + 160);
$t546 = namespace\__loadF64($l39 + 168);
F1278::run(($l39 + 144) & 0xFFFFFFFF, $l115, $l113, $t545, $t546);
$t547 = namespace\__loadF64($l39 + 144);
$t548 = namespace\__loadF64($l39 + 152);
$l103 = $t547 + $t548;
B2115:
$t549 = namespace\__loadF64($l39 + 5576);
$t550 = namespace\__loadF64($l39 + 5584);
$l89 = $l89 + $l103;
$t551 = namespace\__loadF64($l39 + 5592);
F580::run($l1, ($l39 + 5584) & 0xFFFFFFFF, ($l104 + $t549) - $t550, $l89 - $t551);
$t552 = namespace\__loadF64($l39 + 5608);
$l89 = $l89 + $t552;
namespace\f145(($l39 + 9464) & 0xFFFFFFFF, ($l39 + 5584) & 0xFFFFFFFF);
$l22 = 1;
continue 1;
B1639:
$t553 = namespace\__loadI32($l39 + 8448);
$l41 = (namespace\__loadI64($l39 + 8456));
F1261::run(($l39 + 104) & 0xFFFFFFFF, $l1, ($l39 + 6280) & 0xFFFFFFFF, (($l41 === 0)) ? 1299584 : $t553, $l41, $l44);
namespace\__storeI64($l39 + 6104, (namespace\__loadI64($l39 + 120)));
namespace\__storeI64($l39 + 6096, (namespace\__loadI64($l39 + 112)));
namespace\__storeI64($l39 + 6088, (namespace\__loadI64($l39 + 104)));
F561::run(($l39 + 6056) & 0xFFFFFFFF, ($l39 + 6280) & 0xFFFFFFFF, $l101);
$l40 = (namespace\__loadI328U($l39 + 7768));
namespace\f888(($l39 + 6280) & 0xFFFFFFFF);
if ((($l40 === 0))) { goto B2152; }
$l103 = 0.0;
$l40 = 0;
goto B2151;
B2152:
$l103 = 0.0;
$l40 = 1;
$t560 = namespace\__loadF64($l39 + 6080);
$t561 = namespace\__loadF64($l39 + 6064);
$l115 = ($l101 - $t560) - $t561;
if (((((int)(($l115 >= (0.0)))) === 0))) { goto B2151; }
if ((($l115 == (0.0)))) { goto B2151; }
$l103 = $l115;
B2151:
F1609::run(($l39 + 2216) & 0xFFFFFFFF, $l1, $l2, $l55, $l44, ($l39 + 6088) & 0xFFFFFFFF, $l101, $l32, $l33, $l40, $l103, 0, 0.0);
if ((((namespace\__loadI64($l39 + 6104)) < 1))) { goto B2171; }
namespace\f64(($l39 + 6088) & 0xFFFFFFFF);
B2171:
namespace\__copy($__bloodpdfEngineM, ($l39 + 5944) & 0xFFFFFFFF, ($l39 + 2216) & 0xFFFFFFFF, 112);
$t566 = namespace\__loadI32($l39 + 6032);
F537::run(($l39 + 5912) & 0xFFFFFFFF, $t566, $l68);
$l103 = (namespace\__loadF64($l39 + 5912));
if (((($l22 & 1) === 0))) { goto B2182; }
F1277::run(($l39 + 88) & 0xFFFFFFFF, $l103);
$t569 = namespace\__loadF64($l39 + 88);
$t570 = namespace\__loadF64($l39 + 96);
F1278::run(($l39 + 72) & 0xFFFFFFFF, $l102, $l105, $t569, $t570);
$t571 = namespace\__loadF64($l39 + 72);
$t572 = namespace\__loadF64($l39 + 80);
$l103 = $t571 + $t572;
B2182:
$t573 = namespace\__loadF64($l39 + 5936);
$t574 = namespace\__loadF64($l39 + 5944);
$l89 = $l89 + $l103;
$t575 = namespace\__loadF64($l39 + 5952);
F580::run($l1, ($l39 + 5944) & 0xFFFFFFFF, ($l104 + $t573) - $t574, $l89 - $t575);
$t576 = namespace\__loadF64($l39 + 5928);
F1277::run(($l39 + 56) & 0xFFFFFFFF, $t576);
$t577 = namespace\__loadF64($l39 + 5968);
$l89 = $l89 + $t577;
$l105 = (namespace\__loadF64($l39 + 64));
$l102 = (namespace\__loadF64($l39 + 56));
namespace\f145(($l39 + 9464) & 0xFFFFFFFF, ($l39 + 5944) & 0xFFFFFFFF);
$l22 = 1;
continue 1;
}
B1596:
$l101 = ($l48) ? (($l115 - $l119) + ($l127 + ($l104 - $l120))) : $l127;
if ((($l47 === 0))) { goto B2213; }
if ((($l62 !== 0))) { goto B2213; }
$l41 = (F1809::run($l1, $l56));
if (((($l41 & 255) !== 1))) { goto B2213; }
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l110 ^ \PHP_INT_MIN) < ($t584 ^ \PHP_INT_MIN)))) { goto B2222; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l55) & 0xFFFFFFFF;
if (($addr = $l40 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 28) === 4))) { goto B2213; }
if (($addr = $l40 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2213; }
if (($addr = $l40 + 3111) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2213; }
if (($addr = $l40 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) > 1))) { goto B2213; }
if (((namespace\__loadI328U((($l40 + 2304) & 0xFFFFFFFF))))) { goto B2213; }
if (($addr = $l40 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) > 1))) { goto B2213; }
if (($addr = $l40 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2213; }
if (($addr = $l40 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2213; }
if (($addr = $l40 + 2856) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2213; }
if (($addr = $l40 + 3125) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2213; }
if (($addr = $l40 + 3121) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2213; }
if (($addr = $l40 + 3128) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2213; }
if (($addr = $l40 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2213; }
$l50 = (namespace\__loadI64((($l40 + 2544) & 0xFFFFFFFF)));
$t614 = namespace\__loadI64((($l40 + 2536) & 0xFFFFFFFF));
if (((((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $t614) !== 0))) { goto B2213; }
if (($addr = $l40 + 3008) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 2294967296))) { goto B2213; }
if (((namespace\__loadI328U((($l40 + 1512) & 0xFFFFFFFF))))) { goto B2213; }
if ((((namespace\f245(($l40 + 1568) & 0xFFFFFFFF, $l32)) > (0.0)))) { goto B2213; }
namespace\f562(($l39 + 272) & 0xFFFFFFFF, ($l40 + 1592) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B2213; }
if (($addr = $l40 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.001)))) { goto B2213; }
F138::run(($l39 + 6280) & 0xFFFFFFFF, $l40, $l101);
namespace\__storeF64($l39 + 2240, $l120);
namespace\__storeF64($l39 + 2232, $l121);
namespace\__storeF64($l39 + 2224, $l119);
namespace\__storeF64($l39 + 2216, $l122);
F1810::run(($l39 + 1616) & 0xFFFFFFFF, $l1, $l2, (((($l41 >> 32) & 4294967295)) & 0xFFFFFFFF), $l100, $l128, $l127, ($l39 + 6280) & 0xFFFFFFFF, ($l39 + 2216) & 0xFFFFFFFF, 4294967295);
if (($addr = $l39 + 1616) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B2212; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, $l74, 112);
goto B1595;
B2222:
namespace\f48(1591976934, 15);
namespace\__trap();
B2213:
namespace\__storeI328($l39 + 1616, 0);
B2212:
if (((($l46 & ((int)(($l90 !== 0)))) !== 1))) { goto B2323; }
namespace\__storeI64($l38 + 8, 0);
B2323:
$t629 = namespace\__loadI64($l1 + 736);
if ((!(($l110 ^ \PHP_INT_MIN) < ($t629 ^ \PHP_INT_MIN)))) { goto B2334; }
$t633 = ((namespace\__loadI328U((((namespace\__loadI32($l1 + 728)) + $l55) & 0xFFFFFFFF) + 3059)) + 4294967292) & 0xFFFFFFFF;
if ($t633 === 0) { goto B2341; } elseif ($t633 === 1) { goto B2341; } elseif ($t633 === 2) { goto B2340; } elseif ($t633 === 3) { goto B2340; } else { goto B2339; }
B2341:
F1299::run(($l39 + 976) & 0xFFFFFFFF, $l1, $l2, $l56, $l101, $l32, $l33, 1, $l101, 0, 0.0);
goto B2338;
B2340:
F1300::run(($l39 + 976) & 0xFFFFFFFF, $l1, $l2, $l56, $l101, $l32, $l33, 1, $l101, 0, 0.0);
goto B2338;
B2339:
F567::run(($l39 + 976) & 0xFFFFFFFF, $l1, $l2, $l56, $l101, $l32, $l33, 1, $l101);
B2338:
namespace\__copy($__bloodpdfEngineM, ($l39 + 1504) & 0xFFFFFFFF, ($l39 + 976) & 0xFFFFFFFF, 112);
$l40 = (namespace\__loadI32($l39 + 1592));
$t635 = namespace\__loadI32($l1 + 3152);
$t636 = namespace\__loadI64($l1 + 3160);
F1816::run(($l39 + 1472) & 0xFFFFFFFF, $l40, $t635, $t636);
if ((($l48 === 0))) { goto B2363; }
namespace\__storeF64($l39 + 1520, $l127);
$l101 = $l122 - $l113;
$l89 = $l120 - $l104;
if ((($l89 != (0.0)))) { goto B2368; }
if ((($l101 == (0.0)))) { goto B2361; }
B2368:
$l41 = (namespace\__loadI6416U($l39 + 1608));
$l50 = (namespace\__loadI6432U($l39 + 1604));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2362; }
F694::run($l67, $l50, $l89, $l101);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
continue 1;
}
B2363:
$t643 = namespace\__loadI64($l1 + 3160);
if (((($l40 ^ \PHP_INT_MIN) < ($t643 ^ \PHP_INT_MIN)))) { goto B2333; }
namespace\f48(1093293125, 1370);
namespace\__trap();
B2362:
$l41 = (namespace\__loadI64($l39 + 1544));
if (((((int)(($l41 === 0))) === 0))) { goto B2396; }
$l40 = 1299584;
goto B2395;
B2396:
$l40 = (namespace\__loadI32($l39 + 1536));
if ((((namespace\__loadI64($l39 + 1552)) !== 0))) { goto B2395; }
namespace\__store24($l39 + 6280, 0, $l41, $l40);
namespace\f528(($l39 + 6280) & 0xFFFFFFFF, $l41, $l41, 2186586251);
namespace\__storeI32($l39 + 1540, 0);
namespace\__storeI64($l39 + 1552, (namespace\__loadI64($l39 + 6296)));
namespace\__storeI64($l39 + 1544, (namespace\__loadI64($l39 + 6288)));
$l40 = (namespace\__loadI32($l39 + 6280));
namespace\__storeI32($l39 + 1536, $l40);
B2395:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2361; }
F580::run($l1, $l40, $l89, $l101);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 112) & 0xFFFFFFFF;
continue 1;
}
B2361:
$t654 = namespace\__loadF64($l39 + 1528);
$l101 = ($l121 + $l122) + ($t654 - ($l113 + $l114));
if (((((int)(($l101 >= (0.0)))) === 0))) { goto B2434; }
if ((($l101 != (0.0)))) { goto B2433; }
B2434:
$l101 = 0.0;
B2433:
namespace\__storeF64($l39 + 1528, $l101);
$t657 = namespace\__loadI64($l1 + 736);
$l40 = (namespace\__loadI32($l39 + 1588));
if ((!(($l40 ^ \PHP_INT_MIN) < ($t657 ^ \PHP_INT_MIN)))) { goto B2332; }
$l40 = ((namespace\__loadI32($l1 + 728)) + ((($l40 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40 + 3061)) === 0))) { goto B2329; }
namespace\f562(($l39 + 256) & 0xFFFFFFFF, ($l40 + 1496) & 0xFFFFFFFF, $l32);
$l105 = 0.0;
if ((((namespace\__loadI64($l39 + 256)) !== 1))) { goto B2457; }
$t665 = namespace\__loadI64($l39 + 264);
$l105 = \unpack('e', \pack('q', $t665))[1];
if (((((int)(($l105 >= (0.0)))) === 0))) { goto B2461; }
if ((($l105 != (0.0)))) { goto B2457; }
B2461:
$l105 = 0.0;
B2457:
namespace\f562(($l39 + 240) & 0xFFFFFFFF, ($l40 + 1568) & 0xFFFFFFFF, $l32);
if ((((namespace\__loadI64($l39 + 240)) !== 1))) { goto B2331; }
$l41 = (namespace\__loadI64($l39 + 248));
$l89 = \unpack('e', \pack('q', $l41))[1];
if ((($l105 > $l89))) { goto B2331; }
if ((($l89 != $l89))) { goto B2331; }
if ((($l105 != $l89))) { goto B2330; }
$l89 = \unpack('e', \pack('q', ($l41 & (\unpack('q', \pack('e', $l105))[1]))))[1];
goto B2330;
B2334:
namespace\f48(1093293125, 1163);
namespace\__trap();
B2333:
$l40 = ((namespace\__loadI32($l1 + 3152)) + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l58, (namespace\__loadI64($l40 + 32)));
namespace\__storeI64($l58 + 8, (namespace\__loadI64($l40 + 40)));
namespace\__storeI64($l58 + 16, (namespace\__loadI64($l40 + 48)));
namespace\__storeI64($l58 + 24, (namespace\__loadI64($l40 + 56)));
namespace\__storeI64($l57, (namespace\__loadI64($l40 + 64)));
namespace\__storeI64($l57 + 8, (namespace\__loadI64($l40 + 72)));
namespace\__storeI64($l57 + 16, (namespace\__loadI64($l40 + 80)));
namespace\__storeI64($l57 + 24, (namespace\__loadI64($l40 + 88)));
namespace\__storeI64($l39 + 384, 0);
namespace\__storeI64($l39 + 392, 0);
namespace\__storeI64($l39 + 400, 0);
namespace\__storeI64($l39 + 408, 0);
namespace\__copy($__bloodpdfEngineM, ($l39 + 640) & 0xFFFFFFFF, ($l39 + 384) & 0xFFFFFFFF, 96);
$l40 = ($l39 + 640) & 0xFFFFFFFF;
goto B2328;
B2332:
namespace\f48(1093293125, 1296);
namespace\__trap();
B2331:
$l89 = $l105;
B2330:
if (((((int)(($l89 > $l101))) === 0))) { goto B2329; }
$t684 = namespace\__loadI328U($l40 + 3082);
F1817::run($l1, $l2, ($l39 + 1504) & 0xFFFFFFFF, $t684, $l89 - $l101);
B2329:
namespace\__storeI64($l73, (namespace\__loadI64($l39 + 1472)));
namespace\__storeI64($l73 + 8, (namespace\__loadI64($l39 + 1480)));
namespace\__storeI64($l73 + 16, (namespace\__loadI64($l39 + 1488)));
namespace\__storeI64($l73 + 24, (namespace\__loadI64($l39 + 1496)));
namespace\__zero24($l39 + 488);
namespace\__storeI64($l39 + 480, 0);
namespace\__copy($__bloodpdfEngineM, ($l39 + 736) & 0xFFFFFFFF, ($l39 + 480) & 0xFFFFFFFF, 64);
namespace\__storeF64($l39 + 824, $l120);
namespace\__storeF64($l39 + 816, $l121);
namespace\__storeF64($l39 + 808, $l119);
namespace\__storeF64($l39 + 800, $l122);
$l40 = ($l39 + 736) & 0xFFFFFFFF;
B2328:
$l40 = (F1255::run($l1, $l40));
namespace\__storeI328($l39 + 1610, 11);
namespace\__storeI32($l39 + 1592, $l40);
namespace\__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, ($l39 + 1504) & 0xFFFFFFFF, 112);
$l46 = 0;
B1595:
namespace\__copy($__bloodpdfEngineM, ($l39 + 1360) & 0xFFFFFFFF, ($l39 + 864) & 0xFFFFFFFF, 112);
if ((($l51 === 0))) { goto B2554; }
if ((($l112 !== 1))) { goto B2559; }
$l89 = (namespace\__loadF64($l39 + 1384));
$t693 = namespace\__loadI32($l39 + 1392);
$t694 = namespace\__loadI64($l39 + 1400);
$t695 = namespace\__loadI64($l39 + 1408);
namespace\f442($t693, $t694, $t695);
if ((($l92 > $l89))) { goto B2558; }
if ((($l89 != $l89))) { goto B2558; }
if ((($l92 != $l89))) { goto B2557; }
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
goto B2557;
B2559:
$t699 = namespace\__loadI32($l39 + 1392);
$t700 = namespace\__loadI64($l39 + 1400);
$t701 = namespace\__loadI64($l39 + 1408);
namespace\f442($t699, $t700, $t701);
B2558:
$l89 = $l92;
B2557:
namespace\__storeI64($l76, 0);
namespace\__storeI64($l76 + 8, 0);
namespace\__storeI64($l76 + 16, 0);
namespace\__zero24($l39 + 6280);
namespace\__storeF64($l39 + 608, $l128);
F141::run(($l39 + 1248) & 0xFFFFFFFF, 11, ($l39 + 608) & 0xFFFFFFFF, $l100, 0, 0, 0, ($l39 + 6280) & 0xFFFFFFFF);
namespace\__storeI328($l39 + 1355, 4);
$l40 = ($l39 + 1248) & 0xFFFFFFFF;
goto B2553;
B2554:
if ((($l48 === 0))) { goto B2599; }
$l40 = 0;
$l101 = 0.0;
$l89 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
if (((($l95 & $l116) !== 1))) { goto B2609; }
$l129 = (namespace\__loadI328U($l39 + 1863));
$l22 = (namespace\__loadI328U($l39 + 1862));
$l23 = (namespace\__loadI328U($l39 + 1861));
$l21 = (namespace\__loadI328U($l39 + 1860));
$l44 = (namespace\__loadI32($l39 + 1856));
$l89 = (namespace\__loadF64($l39 + 1848));
B2609:
namespace\__storeI328($l39 + 1247, $l129);
namespace\__storeI328($l39 + 1246, $l22);
namespace\__storeI328($l39 + 1245, $l23);
namespace\__storeI328($l39 + 1244, $l21);
namespace\__storeI32($l39 + 1240, $l44);
namespace\__storeF64($l39 + 1232, $l89);
$l44 = 0;
$l21 = 0;
$l23 = 0;
if (((($l95 & $l117) !== 1))) { goto B2634; }
$l130 = (namespace\__loadI328U($l39 + 1847));
$l23 = (namespace\__loadI328U($l39 + 1846));
$l21 = (namespace\__loadI328U($l39 + 1845));
$l44 = (namespace\__loadI328U($l39 + 1844));
$l40 = (namespace\__loadI32($l39 + 1840));
$l101 = (namespace\__loadF64($l39 + 1832));
B2634:
namespace\__storeI328($l39 + 1231, $l130);
namespace\__storeI328($l39 + 1230, $l23);
namespace\__storeI328($l39 + 1229, $l21);
namespace\__storeI328($l39 + 1228, $l44);
namespace\__storeI32($l39 + 1224, $l40);
namespace\__storeF64($l39 + 1216, $l101);
$l40 = 0;
$l101 = 0.0;
$l89 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
if (((($l95 & $l118) !== 1))) { goto B2663; }
$l131 = (namespace\__loadI328U($l39 + 1831));
$l22 = (namespace\__loadI328U($l39 + 1830));
$l23 = (namespace\__loadI328U($l39 + 1829));
$l21 = (namespace\__loadI328U($l39 + 1828));
$l44 = (namespace\__loadI32($l39 + 1824));
$l89 = (namespace\__loadF64($l39 + 1816));
B2663:
namespace\__storeI328($l39 + 1215, $l131);
namespace\__storeI328($l39 + 1214, $l22);
namespace\__storeI328($l39 + 1213, $l23);
namespace\__storeI328($l39 + 1212, $l21);
namespace\__storeI32($l39 + 1208, $l44);
namespace\__storeF64($l39 + 1200, $l89);
$l44 = 0;
$l21 = 0;
$l23 = 0;
if (((($l95 & $l94) !== 1))) { goto B2688; }
$l132 = (namespace\__loadI328U($l39 + 1815));
$l23 = (namespace\__loadI328U($l39 + 1814));
$l21 = (namespace\__loadI328U($l39 + 1813));
$l44 = (namespace\__loadI328U($l39 + 1812));
$l40 = (namespace\__loadI32($l39 + 1808));
$l101 = (namespace\__loadF64($l39 + 1800));
B2688:
namespace\__storeI328($l39 + 1199, $l132);
namespace\__storeI328($l39 + 1198, $l23);
namespace\__storeI328($l39 + 1197, $l21);
namespace\__storeI328($l39 + 1196, $l44);
namespace\__storeI32($l39 + 1192, $l40);
namespace\__storeF64($l39 + 1184, $l101);
if (($addr = $l39 + 1444) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l50 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l41 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2721; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 2216) & 0xFFFFFFFF, $l40, 80);
if (($addr = $l39 + 2280) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l44))) { goto B2728; }
if (($addr = $l39 + 2292) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 1) === 0))) { goto B2728; }
if (($addr = $l39 + 2288) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2728; }
if (($addr = $l39 + 2289) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2728; }
if (($addr = $l39 + 2290) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2728; }
if (($addr = $l39 + 2291) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2728; }
if (((((F1818::run(($l39 + 2216) & 0xFFFFFFFF, ($l39 + 1232) & 0xFFFFFFFF)) & 1) === 0))) { goto B2728; }
if (((((F1818::run($l83, ($l39 + 1216) & 0xFFFFFFFF)) & 1) === 0))) { goto B2728; }
if (((((F1818::run($l82, ($l39 + 1200) & 0xFFFFFFFF)) & 1) === 0))) { goto B2728; }
if (((F1818::run($l81, ($l39 + 1184) & 0xFFFFFFFF)) & 1)) { goto B2727; }
B2728:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 80) & 0xFFFFFFFF;
continue 1;
B2727:
break;
}
if (($addr = $l39 + 2284) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
goto B2720;
B2721:
$l41 = (namespace\__loadI64($l1 + 736));
if ((!(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B2598; }
$l23 = (namespace\__loadI32($l1 + 728));
$l40 = ($l23 + ((($l44 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40 + 3103)) === 0))) { goto B2782; }
if (((((F1818::run(($l40 + 2720) & 0xFFFFFFFF, ($l39 + 1232) & 0xFFFFFFFF)) & 1) === 0))) { goto B2782; }
if (((((F1818::run(($l40 + 2752) & 0xFFFFFFFF, ($l39 + 1216) & 0xFFFFFFFF)) & 1) === 0))) { goto B2782; }
if (((((F1818::run(($l40 + 2768) & 0xFFFFFFFF, ($l39 + 1200) & 0xFFFFFFFF)) & 1) === 0))) { goto B2782; }
$l21 = $l44;
if (((F1818::run(($l40 + 2736) & 0xFFFFFFFF, ($l39 + 1184) & 0xFFFFFFFF)) & 1)) { goto B2781; }
B2782:
F554::run(($l39 + 6280) & 0xFFFFFFFF, $l23, $l41, $l44);
namespace\__storeI64($l80 + 8, (namespace\__loadI64($l39 + 1240)));
namespace\__storeI64($l80, (namespace\__loadI64($l39 + 1232)));
namespace\__storeI64($l79, (namespace\__loadI64($l39 + 1216)));
namespace\__storeI64($l79 + 8, (namespace\__loadI64($l39 + 1224)));
namespace\__storeI64($l78, (namespace\__loadI64($l39 + 1200)));
namespace\__storeI64($l78 + 8, (namespace\__loadI64($l39 + 1208)));
namespace\__storeI64($l77, (namespace\__loadI64($l39 + 1184)));
namespace\__storeI64($l77 + 8, (namespace\__loadI64($l39 + 1192)));
namespace\__storeI328($l39 + 9383, 1);
$l21 = (F134::run($l66, ($l39 + 6280) & 0xFFFFFFFF));
B2781:
if ((((63 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2720; }
$l40 = (namespace\f249($l34, 80, 1593827985));
namespace\__storeI328($l40 + 76, 1);
namespace\__storeI32($l40 + 72, 0);
namespace\__storeI32($l40 + 64, $l44);
namespace\__storeI64($l40 + 8, (namespace\__loadI64($l39 + 1240)));
namespace\__storeI64($l40, (namespace\__loadI64($l39 + 1232)));
namespace\__storeI64($l40 + 16, (namespace\__loadI64($l39 + 1216)));
namespace\__storeI64($l40 + 24, (namespace\__loadI64($l39 + 1224)));
namespace\__storeI64($l40 + 32, (namespace\__loadI64($l39 + 1200)));
namespace\__storeI64($l40 + 40, (namespace\__loadI64($l39 + 1208)));
namespace\__storeI64($l40 + 48, (namespace\__loadI64($l39 + 1184)));
namespace\__storeI64($l40 + 56, (namespace\__loadI64($l39 + 1192)));
namespace\__storeI32($l40 + 68, $l21);
$t788 = namespace\__loadI64($l34 + 8);
namespace\__storeI64($l34 + 8, (\is_int($v64 = $t788 + 1) ? $v64 : namespace\__add64($t788, 1)));
B2720:
namespace\__storeI32($l39 + 1444, $l21);
B2599:
if (((($l46 & 1) === 0))) { goto B2853; }
$l41 = (namespace\__loadI64($l39 + 1444));
$l40 = (namespace\f69($l38, 12, 2186586251));
namespace\__storeI64($l40 + 4, $l41);
namespace\__storeI32($l40, $l100);
B2853:
if (($l48)) { goto B2863; }
if (($l99)) { goto B2863; }
if (((($l111 & 255) === 0))) { goto B2863; }
if (((namespace\__loadI3216U($l39 + 1464)) & 65535)) { goto B2863; }
if ((((namespace\__loadI64($l39 + 1400)) !== 0))) { goto B2863; }
$l40 = (namespace\__loadI32($l39 + 1452));
if ((($l40 === 4294967295))) { goto B2876; }
$t801 = namespace\__loadI64($l1 + 4360);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t801 ^ \PHP_INT_MIN)))) { goto B2876; }
$l40 = ((namespace\__loadI32($l65)) + ((($l40 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l40 + 648)))) { goto B2863; }
if ((((namespace\__loadI64((($l40 + 248) & 0xFFFFFFFF))) !== 0))) { goto B2863; }
B2876:
namespace\__storeI328($l39 + 1467, (namespace\__loadI328U($l39 + 1467)) | 4);
B2863:
if (((($l37 & 1) === 0))) { goto B2896; }
$l41 = (F143::run(($l39 + 1360) & 0xFFFFFFFF, $l65));
$l50 = (namespace\__loadI64($l1 + 4360));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2597; }
$l40 = (namespace\__loadI32($l1 + 4352));
if ((((namespace\__loadI64($l1 + 4368)) !== 0))) { goto B2907; }
namespace\__store24($l39 + 6280, 0, $l50, $l40);
namespace\f144(($l39 + 6280) & 0xFFFFFFFF, $l50, $l50, 2186586251);
$l40 = (namespace\__loadI32($l39 + 6280));
$l50 = (namespace\__loadI64($l39 + 6288));
namespace\__store24($l1 + 4352, (namespace\__loadI64($l39 + 6296)), $l50, $l40);
B2907:
$l44 = namespace\__mul32((($l41 & 0xFFFFFFFF)), 696);
namespace\__storeI32((($l40 + $l44) & 0xFFFFFFFF) + 668, $l98);
namespace\__storeI6432((((namespace\__loadI32($l65)) + $l44) & 0xFFFFFFFF) + 672, $l49);
B2896:
namespace\__storeI328($l39 + 1466, 11);
$l40 = ($l39 + 1360) & 0xFFFFFFFF;
if ((($l112 !== 1))) { goto B2596; }
if (($addr = $l39 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l89 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l92 > $l89))) { goto B2596; }
if ((($l89 != $l89))) { goto B2596; }
if ((($l92 != $l89))) { goto B2553; }
$l89 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l89))[1]) & (\unpack('q', \pack('e', $l92))[1]))))[1];
goto B2553;
B2598:
namespace\f48(796913992, 49);
namespace\__trap();
B2597:
namespace\f48(1093293125, 1565);
namespace\__trap();
B2596:
$l89 = $l92;
B2553:
namespace\f145(($l39 + 2192) & 0xFFFFFFFF, $l40);
continue 1;
}
}
}
