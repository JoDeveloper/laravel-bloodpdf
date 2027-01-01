<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1144 {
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
$l87 = 0.0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0.0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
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
$l114 = 0.0;
$l115 = 0.0;
$l116 = 0.0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0.0;
$l121 = 0.0;
$l122 = 0.0;
$l123 = 0;
$l124 = 0;
$l125 = 0;
$l126 = 0;
$l127 = 0.0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l39 = ($__bloodpdfEngineG0 - 9376) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l39;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B102; }
$l40 = 0;
$l41 = 0;
$l42 = ($l3 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l43 = (namespace\__loadI64((($l42 + 8) & 0xFFFFFFFF)));
$l44 = (int)(($l43 === 0));
if (($l44)) { goto B107; }
namespace\f78(($l39 + 360) & 0xFFFFFFFF, 0, 0, 0, 104, $l43, 0, 2186586251);
if (($addr = $l39 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l39 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
B107:
namespace\__store24($l39 + 2128, $l41, 0, $l40);
if (($addr = $l42 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l45 === 4294967295))) { goto B126; }
$l17 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l45 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B126; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B126:
$l46 = 0;
$l47 = 1;
$l48 = $l19 & 1;
if ((($l48 === 0))) { goto B97; }
$l46 = 0;
$l47 = 1;
if (($l20 & 1)) { goto B97; }
$l46 = 0;
$l47 = 1;
if (($l21 & 1)) { goto B97; }
$l46 = 0;
$l47 = 1;
if (($l37 & 1)) { goto B97; }
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B99; }
if ((($l43 !== $l9))) { goto B99; }
if (($l44)) { goto B99; }
if (((($l7 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B99; }
$l41 = $l13;
$l40 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B171; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l47 = 1;
$l44 = (namespace\__loadI328U($l40));
$l40 = ($l40 + 1) & 0xFFFFFFFF;
if ((($l44 === 0))) { continue 1; }
goto B100;
}
B171:
if ((($l5 === 0))) { goto B99; }
$l46 = 0;
$l47 = 1;
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1))), $l4))) { goto B97; }
$l49 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
$l50 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l49))) { goto B194; }
$l47 = 1;
$l40 = ($l3 + (((($l50 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l40 + 28)))) { goto B100; }
if ((((namespace\__loadI64($l40 + 8)) !== $l9))) { goto B100; }
$l51 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l52 = (namespace\__loadI32($l40));
$l41 = 0;
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l41))) { goto B214; }
$l50 = $l51;
continue 2;
B214:
$l47 = 1;
$l46 = 0;
$l40 = ($l52 + $l44) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l40 + 25) & 0xFFFFFFFF))) & 1)) { goto B97; }
$t34 = namespace\__loadI6432U((($l40 + 4) & 0xFFFFFFFF));
if ((($l41 !== $t34))) { goto B97; }
if (((((namespace\__loadI3216U((($l40 + 20) & 0xFFFFFFFF))) & 65535) !== 1))) { goto B97; }
if (((((namespace\__loadI3216U((($l40 + 22) & 0xFFFFFFFF))) & 65535) !== 1))) { goto B97; }
if ((($l50 === $l5))) { goto B235; }
$l53 = 0;
$l54 = 0;
$l55 = (namespace\__loadI64($l1 + 1424));
$l40 = (namespace\__loadI32($l40));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B240; }
$l54 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B240:
$l40 = (namespace\__loadI32((((namespace\__loadI32($l42)) + $l44) & 0xFFFFFFFF)));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B251; }
$l53 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B251:
if ((($l54 !== $l53))) { goto B100; }
B235:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
B194:
$l46 = 1;
$l41 = (namespace\__loadI64($l38 + 8));
if ((($l41 === 0))) { goto B98; }
$l50 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = (namespace\__loadI32($l38));
$l44 = (namespace\__loadI32($l42));
$l41 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l41 === 0))) === 0))) { goto B284; }
$l46 = 0;
$l47 = 0;
goto B97;
B284:
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : namespace\__add64($l50, -1));
if ((($l50 === 0))) { goto B101; }
$l53 = 0;
$t58 = namespace\__loadI64($l1 + 1424);
$l54 = (namespace\__loadI32($l44));
if ((!(($l54 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B295; }
$l53 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B295:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
$l54 = (namespace\__loadI32($l40));
$l40 = ($l40 + 12) & 0xFFFFFFFF;
if ((($l54 === $l53))) { continue 1; }
break;
}
namespace\__storeI64($l38 + 8, 0);
goto B98;
B102:
namespace\f48(1093293125, 9);
namespace\__trap();
B101:
namespace\f48(1093293125, 87);
namespace\__trap();
B100:
$l46 = 0;
goto B97;
B99:
$l46 = 0;
B98:
$l47 = 1;
B97:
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
$l63 = ($l1 + 1472) & 0xFFFFFFFF;
$l64 = ($l1 + 3080) & 0xFFFFFFFF;
$l65 = ($l1 + 1752) & 0xFFFFFFFF;
$l66 = ($l1 + 2000) & 0xFFFFFFFF;
$l67 = ($l42 + 4294967264) & 0xFFFFFFFF;
$l68 = ($l42 + 4294967272) & 0xFFFFFFFF;
$l69 = (\is_int($v64 = $l4 - $l5) ? $v64 : namespace\__sub64($l4, $l5));
$l70 = $l17;
$l71 = ((($l39 + 480) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l72 = ((($l39 + 1544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l73 = ((($l39 + 1816) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l74 = ((($l39 + 608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l75 = ((($l39 + 6192) & 0xFFFFFFFF) + 2712) & 0xFFFFFFFF;
$l76 = ((($l39 + 6192) & 0xFFFFFFFF) + 2744) & 0xFFFFFFFF;
$l77 = ((($l39 + 6192) & 0xFFFFFFFF) + 2728) & 0xFFFFFFFF;
$l78 = ((($l39 + 6192) & 0xFFFFFFFF) + 2696) & 0xFFFFFFFF;
$l79 = ($l39 + 2200) & 0xFFFFFFFF;
$l80 = ((($l39 + 2152) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l81 = ((($l39 + 2152) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l82 = ((($l39 + 2032) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l83 = ((($l39 + 2032) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l84 = $l22 & 1;
$l85 = $l23 & 1;
$l86 = 0;
$l87 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l55 = (\is_int($v64 = $l62 + $l86) ? $v64 : namespace\__add64($l62, $l86));
$l88 = ($l86 & 0xFFFFFFFF);
$l44 = (($l88 * 28) & 0xFFFFFFFF);
if (($addr = $l38) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l88 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = ($l88 << (3 & 31)) & 0xFFFFFFFF;
$l21 = ($l6 + $l23) & 0xFFFFFFFF;
$l23 = ($l8 + $l23) & 0xFFFFFFFF;
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l89 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l49 = namespace\__sub64($l86, (((($l89 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN))) ? $l86 : $l89));
$l41 = 0;
$l90 = $l86;
$l91 = $l87;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((\is_int($v64 = $l55 + $l41) ? $v64 : namespace\__add64($l55, $l41))) === 0))) { goto B390; }
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l92 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l22 = ($l92 + $l44) & 0xFFFFFFFF;
$l93 = (namespace\__loadI3216U((($l22 + 20) & 0xFFFFFFFF)));
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l94 = (namespace\__loadI328U((($l22 + 25) & 0xFFFFFFFF)));
$l95 = (namespace\__loadI6416U((($l22 + 22) & 0xFFFFFFFF)));
$l52 = (namespace\__loadI32((($l22 + 16) & 0xFFFFFFFF)));
$l96 = (namespace\__loadI32((($l22 + 12) & 0xFFFFFFFF)));
$l97 = (namespace\__loadI32((($l22 + 4) & 0xFFFFFFFF)));
if ((($l47 === 0))) { goto B414; }
$l90 = $l86;
$l91 = $l87;
goto B386;
B414:
$l50 = (F1798::run($l1, $l54));
if (((($l50 & 255) !== 1))) { goto B386; }
if (((((\is_int($v64 = $l49 + $l41) ? $v64 : namespace\__add64($l49, $l41))) === 0))) { goto B389; }
$t82 = namespace\__loadI64($l1 + 2136);
$l53 = (namespace\__loadI32((($l40 + 8) & 0xFFFFFFFF)));
if ((!(($l53 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN)))) { goto B388; }
$l98 = (namespace\__loadI32((($l40 + 4) & 0xFFFFFFFF)));
$l99 = (namespace\__loadI32($l40));
$t87 = namespace\__loadI32($l1 + 2128);
namespace\__copy($__bloodpdfEngineM, ($l39 + 2032) & 0xFFFFFFFF, ($t87 + ((($l53 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
$t88 = namespace\__loadF64($l21);
$t89 = namespace\__loadF64($l23);
F1799::run(($l39 + 1816) & 0xFFFFFFFF, $l1, $l2, (((($l50 >> 32) & 4294967295)) & 0xFFFFFFFF), $l99, $t88, $t89, $l83, $l82, $l53);
if ((((namespace\__loadI328U($l39 + 1816)) === 0))) { goto B441; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 1928) & 0xFFFFFFFF, $l73, 104);
namespace\__storeI32($l39 + 2012, $l98);
$l100 = (namespace\__loadF64($l39 + 1952));
if ((($l91 > $l100))) { goto B447; }
if ((($l100 != $l100))) { goto B447; }
if ((($l91 == $l100))) { goto B454; }
$l91 = $l100;
goto B447;
B454:
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
B447:
$l90 = (\is_int($v64 = $l90 + 1) ? $v64 : namespace\__add64($l90, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
$l40 = ($l40 + 12) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l88 = ($l88 + 1) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
namespace\f114(($l39 + 2128) & 0xFFFFFFFF, ($l39 + 1928) & 0xFFFFFFFF);
continue 1;
B441:
break;
}
$l90 = (\is_int($v64 = $l86 + $l41) ? $v64 : namespace\__add64($l86, $l41));
$l86 = (\is_int($v64 = $l90 + 1) ? $v64 : namespace\__add64($l90, 1));
goto B385;
B390:
if (($addr = $l1 + 3667) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B387; }
$l35 = (namespace\__loadI32($l42));
$l40 = ($l35 + 24) & 0xFFFFFFFF;
$l50 = (namespace\__loadI64((($l42 + 8) & 0xFFFFFFFF)));
$l41 = 0;
$l55 = (namespace\__loadI64($l39 + 2136));
$l88 = (namespace\__loadI32($l39 + 2128));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l41))) { goto B387; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B497; }
$l44 = (namespace\__loadI328U($l40));
if ((($l44 > 7))) { goto B497; }
if ((((1 << ($l44 & 31)) & 0xFFFFFFFF) & 229)) { goto B496; }
B497:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
B496:
break;
}
$l90 = (F293::run($l55, 16, 65407143));
$l52 = ($l90 & 0xFFFFFFFF);
$l40 = ((($l55 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
if ((($l40 === 0))) { goto B516; }
namespace\__fill($__bloodpdfEngineM, $l52, 0, $l40);
B516:
$l95 = (namespace\f268($l55, 8, 65407143));
$l99 = ($l95 & 0xFFFFFFFF);
$l87 = -1.0;
$l41 = 0;
$l100 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l101 = $l100;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ($l41 & 0xFFFFFFFF);
$l23 = ($l35 + ((($l22 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l41))) { goto B542; }
if ((!(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B548; }
$l40 = (namespace\__loadI328U((($l23 + 24) & 0xFFFFFFFF)));
if ((($l40 > 7))) { goto B548; }
if ((((1 << ($l40 & 31)) & 0xFFFFFFFF) & 229)) { goto B547; }
B548:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l23 = ($l23 + 28) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
continue 1;
B547:
break;
}
$l11 = (namespace\__loadI64($l1 + 2136));
$l44 = ($l88 + ((($l22 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l40 = (namespace\__loadI32($l44 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B541; }
$l98 = (namespace\__loadI32($l1 + 2128));
$l40 = ($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t119 = namespace\__loadF64($l40 + 32);
$t120 = namespace\__loadF64($l40 + 64);
$l100 = $t119 + $t120;
$l102 = (namespace\__loadF64($l40 + 80));
$l103 = (namespace\__loadF64($l40 + 48));
$l47 = ($l44 + 40) & 0xFFFFFFFF;
$l51 = (namespace\__loadI64($l47));
if ((($l51 === 0))) { goto B583; }
$l104 = (namespace\__loadF64($l44 + 8));
$l105 = $l100 + $l104;
$l54 = (namespace\__loadI32($l1 + 256));
$l13 = (namespace\__loadI64($l1 + 264));
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l49 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l49;
if ((($l51 === $l5))) { goto B600; }
$l53 = ((namespace\__loadI32($l44 + 32)) + $l40) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32((($l53 + 84) & 0xFFFFFFFF)));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B606; }
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((((($l54 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
B606:
break;
}
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = (namespace\__loadI32($l53 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B540; }
$t136 = namespace\__loadF64($l53 + 8);
$t137 = namespace\__loadF64($l53 + 24);
$l106 = $t136 + $t137;
$l100 = (namespace\__loadF64((((($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if (((((int)(($l100 >= (0.0)))) === 0))) { goto B630; }
if ((($l100 != (0.0)))) { goto B629; }
B630:
$l100 = 0.0;
B629:
$l100 = $l106 + $l100;
if ((($l105 > $l100))) { continue 1; }
if ((($l100 != $l100))) { continue 1; }
$l105 = (($l105 == $l100)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1]) : $l100;
continue 1;
B600:
break;
}
$l100 = $l105 - $l104;
goto B582;
B583:
if ((((namespace\__loadI3216U($l44 + 100)) === 0))) { goto B582; }
$t145 = namespace\__loadI64($l1 + 264);
$l40 = (namespace\__loadI32($l44 + 84));
if ((!(($l40 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN)))) { goto B539; }
$l21 = (namespace\__loadI32($l1 + 256));
$t149 = namespace\__loadI6432U($l44 + 96);
F1157::run(($l39 + 6192) & 0xFFFFFFFF, $l65, $t149);
$t150 = namespace\__loadI3216U($l39 + 6222);
F142::run(($l39 + 6192) & 0xFFFFFFFF, $l65, $t150);
$t151 = namespace\__loadI3216U($l39 + 6200);
$t152 = F1173::run($l2, $t151, ($l21 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l100 = $l100 + $t152;
B582:
$l103 = ($l103 + $l102) + $l100;
namespace\__storeF64((($l99 + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l103);
F1800::run(($l39 + 40) & 0xFFFFFFFF, $l44, $l65, $l1, 0);
if ((((namespace\__loadI64($l39 + 40)) !== 1))) { goto B674; }
$l106 = (namespace\__loadF64($l44 + 8));
$t156 = namespace\__loadI64($l39 + 48);
$l105 = \unpack('e', \pack('q', $t156))[1];
goto B535;
B674:
$l11 = (namespace\__loadI64($l1 + 2136));
$l40 = (namespace\__loadI32($l44 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B538; }
$l98 = (namespace\__loadI32($l1 + 2128));
$l40 = ($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t161 = namespace\__loadF64($l40 + 32);
$t162 = namespace\__loadF64($l40 + 64);
$l106 = (namespace\__loadF64($l44 + 8));
$l105 = $t161 + ($t162 + $l106);
$l51 = (namespace\__loadI64($l47));
$l54 = (namespace\__loadI32($l1 + 256));
$l13 = (namespace\__loadI64($l1 + 264));
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = namespace\__mul32((($l49 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l49;
if ((($l51 === $l5))) { goto B535; }
$l53 = ((namespace\__loadI32($l44 + 32)) + $l40) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32((($l53 + 84) & 0xFFFFFFFF)));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B713; }
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((((($l54 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
B713:
break;
}
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l40 = (namespace\__loadI32($l53 + 88));
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B537; }
$t175 = namespace\__loadF64($l53 + 8);
$t176 = namespace\__loadF64($l53 + 24);
$l102 = $t175 + $t176;
$l100 = (namespace\__loadF64((((($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF)));
if (((((int)(($l100 >= (0.0)))) === 0))) { goto B737; }
if ((($l100 != (0.0)))) { goto B736; }
B737:
$l100 = 0.0;
B736:
$l100 = $l102 + $l100;
if ((($l105 > $l100))) { continue 1; }
if ((($l100 != $l100))) { continue 1; }
$l105 = (($l105 == $l100)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1]) : $l100;
continue 1;
}
B542:
if ((($l87 < (0.0)))) { goto B536; }
$l100 = $l101 + $l87;
if ((($l91 > $l100))) { goto B758; }
if ((($l100 != $l100))) { goto B758; }
if ((($l91 == $l100))) { goto B764; }
$l91 = $l100;
goto B758;
B764:
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
B758:
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === $l55))) { goto B536; }
$l21 = ($l41 & 0xFFFFFFFF);
$l49 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l41 = $l49;
$l40 = ($l52 + (($l21 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40)) !== 1))) { continue 1; }
$l41 = $l49;
$t189 = namespace\__loadF64($l40 + 8);
$l100 = $l87 - $t189;
if (((((int)(($l100 > (0.01)))) === 0))) { continue 1; }
$l23 = ($l88 + ((($l21 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l41 = (namespace\__loadI6416U($l23 + 100));
$l50 = (namespace\__loadI6432U($l23 + 96));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B794; }
F686::run($l65, $l50, 0.0, $l100);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
continue 1;
}
B794:
$l41 = (namespace\__loadI64($l23 + 40));
if (((((int)(($l41 === 0))) === 0))) { goto B806; }
$l40 = 1299072;
goto B805;
B806:
$l40 = (namespace\__loadI32($l23 + 32));
if ((((namespace\__loadI64($l23 + 48)) !== 0))) { goto B805; }
namespace\__store24($l39 + 6192, 0, $l41, $l40);
namespace\f539(($l39 + 6192) & 0xFFFFFFFF, $l41, $l41, 227335307);
$l40 = (namespace\__loadI32($l39 + 6192));
$l50 = (namespace\__loadI64($l39 + 6200));
namespace\__store24($l23 + 32, (namespace\__loadI64($l39 + 6208)), $l50, $l40);
B805:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B834; }
$t203 = namespace\__loadI64($l1 + 264);
$l44 = (namespace\__loadI32((($l40 + 84) & 0xFFFFFFFF)));
if ((!(($l44 ^ \PHP_INT_MIN) < ($t203 ^ \PHP_INT_MIN)))) { goto B840; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B839; }
B840:
F113::run($l1, $l40, 0.0, $l100);
B839:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
B834:
$l41 = $l49;
$t209 = namespace\__loadF64((($l99 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l100 = $l100 + $t209;
$l40 = ($l23 + 24) & 0xFFFFFFFF;
$t210 = namespace\__loadF64($l40);
if (((((int)(($l100 > $t210))) === 0))) { continue 1; }
namespace\__storeF64($l40, $l100);
$l41 = $l49;
continue 1;
}
B541:
namespace\f48(897218295, 1);
namespace\__trap();
B540:
namespace\f48(897218295, 75);
namespace\__trap();
B539:
namespace\f48(897218295, 113);
namespace\__trap();
B538:
namespace\f48(1606273483, 12);
namespace\__trap();
B537:
namespace\f48(1606273483, 70);
namespace\__trap();
B536:
namespace\f85($l95 & 4294967295);
namespace\f85($l90 & 4294967295);
goto B387;
B535:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l40 = ($l52 + (($l22 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l100 = $l105 - $l106;
namespace\__storeF64($l40 + 8, $l100);
namespace\__storeI64($l40, 1);
$l87 = (($l100 > $l87)) ? $l100 : $l87;
if ((((namespace\__loadI3216U((($l23 + 22) & 0xFFFFFFFF))) > 1))) { continue 1; }
$l100 = $l103 - $l100;
if (((((int)(($l100 > (0.0)))) === 0))) { continue 1; }
if ((($l100 > $l101))) { continue 2; }
continue 1;
}
break;
}
B389:
namespace\f48(1093293125, 137);
namespace\__trap();
B388:
namespace\f48(1093293125, 141);
namespace\__trap();
B387:
if ((($l45 === 4294967295))) { goto B915; }
$l40 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l45 ^ \PHP_INT_MIN) < ($t217 ^ \PHP_INT_MIN)))) { goto B919; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B919:
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l40 ^ \PHP_INT_MIN) < ($t221 ^ \PHP_INT_MIN)))) { goto B914; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\f569(($l39 + 24) & 0xFFFFFFFF, ($l40 + 1472) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B937; }
$t226 = namespace\__loadI64($l39 + 32);
$l100 = (F678::run(\unpack('e', \pack('q', $t226))[1]));
if ((($l91 > $l100))) { goto B937; }
if ((($l100 != $l100))) { goto B937; }
if ((($l91 == $l100))) { goto B949; }
$l91 = $l100;
goto B937;
B949:
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
B937:
namespace\f569(($l39 + 8) & 0xFFFFFFFF, ($l40 + 1544) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B915; }
$t233 = namespace\__loadI64($l39 + 16);
$l100 = (F678::run(\unpack('e', \pack('q', $t233))[1]));
if ((($l91 > $l100))) { goto B915; }
if ((($l100 != $l100))) { goto B915; }
if ((($l91 == $l100))) { goto B969; }
$l91 = $l100;
goto B915;
B969:
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
B915:
if (($addr = $l39 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l39 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeF64($l0 + 24, $l91);
$__bloodpdfEngineG0 = ($l39 + 9376) & 0xFFFFFFFF;
return;
B914:
namespace\f48(1093293125, 1626);
namespace\__trap();
B386:
$l86 = namespace\__add64(((\is_int($v64 = $l86 + $l41) ? $v64 : namespace\__add64($l86, $l41))), 1);
B385:
$l51 = $l97;
$l107 = namespace\__add64(($l93 & 65535), $l51);
$l108 = (int)((($l107 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
$l49 = ($l108) ? $l107 : $l9;
$l109 = (int)((($l51 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)));
$l50 = ($l109) ? $l49 : $l51;
$l110 = 0;
$l100 = 0.0;
$l41 = $l51;
$l102 = 0.0;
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
if ((($l50 === $l41))) { goto B1012; }
$l23 = 1;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1019; }
$l23 = (namespace\__loadI328U($l21)) ^ 1;
B1019:
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l53 = ($l44 + 8) & 0xFFFFFFFF;
$t244 = namespace\__loadF64((((($l41 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l40 : $l44));
$l100 = $l100 + $t244;
$l40 = ($l40 + 8) & 0xFFFFFFFF;
$l55 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
$l41 = $l55;
if (((($l23 & 1) === 0))) { continue 1; }
break;
}
$l110 = (\is_int($v64 = $l110 + 1) ? $v64 : namespace\__add64($l110, 1));
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $l102 + $t246;
$l41 = $l55;
continue 1;
B1012:
break;
}
if ((!namespace\__ltu64(((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1))), $l49))) { goto B1051; }
$l41 = (\is_int($v64 = $l49 - $l51) ? $v64 : namespace\__sub64($l49, $l51));
$l55 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
if (((($l41 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B1050; }
$l100 = ($l18 * (namespace\__u64tof($l55))) + $l100;
B1051:
$l99 = 0;
$l98 = $l94 & 1;
if (($l98)) { goto B1061; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l54 ^ \PHP_INT_MIN) < ($t250 ^ \PHP_INT_MIN)))) { goto B1061; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l99 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1061:
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l111 = $l99;
if ((!(($l111 ^ \PHP_INT_MIN) < ($t254 ^ \PHP_INT_MIN)))) { goto B1074; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t256 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = (($l99 * 3128) & 0xFFFFFFFF);
$l40 = ($t256 + $l53) & 0xFFFFFFFF;
if (($addr = $l40 + 3081) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l112 = (\ord($__bloodpdfEngineM[$addr]));
if ((($l98 === 0))) { goto B1088; }
namespace\__storeI64($l39 + 1095, 0);
namespace\__storeI64($l39 + 1088, 0);
namespace\__storeI64($l39 + 1111, 0);
namespace\__storeI64($l39 + 1104, 0);
namespace\__storeI64($l39 + 1127, 0);
namespace\__storeI64($l39 + 1120, 0);
namespace\__storeI64($l39 + 1072, 0);
namespace\__storeI64($l39 + 1079, 0);
$l44 = (namespace\__loadI328U($l39 + 1100));
$l87 = (namespace\__loadF64($l39 + 1088));
$l21 = (namespace\__loadI328U($l39 + 1116));
$l105 = (namespace\__loadF64($l39 + 1104));
$l23 = (namespace\__loadI328U($l39 + 1132));
$l106 = (namespace\__loadF64($l39 + 1120));
goto B1087;
B1088:
F583::run(($l39 + 1120) & 0xFFFFFFFF, ($l40 + 2696) & 0xFFFFFFFF);
if (($addr = $l39 + 1132) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l106 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F583::run(($l39 + 1104) & 0xFFFFFFFF, ($l40 + 2728) & 0xFFFFFFFF);
if (($addr = $l39 + 1116) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l105 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F583::run(($l39 + 1088) & 0xFFFFFFFF, ($l40 + 2744) & 0xFFFFFFFF);
if (($addr = $l39 + 1100) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l39 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l87 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
F583::run(($l39 + 1072) & 0xFFFFFFFF, ($l40 + 2712) & 0xFFFFFFFF);
B1087:
$l113 = ((($l69 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN))) ? $l69 : $l95;
$l114 = (F939::run($l106, $l23));
$l115 = (F939::run($l105, $l21));
$l103 = (F939::run($l87, $l44));
if (($addr = $l39 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t274 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1084) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t275 = \ord($__bloodpdfEngineM[$addr]);
$l116 = (F939::run($t274, $t275));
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
$l94 = 1;
if (($l19 & 1)) { goto B1174; }
$l117 = (int)(($l114 > (0.0)));
$l118 = (int)(($l115 > (0.0)));
$l119 = (int)(($l103 > (0.0)));
$l93 = (int)(($l116 > (0.0)));
$l120 = $l116;
$l104 = $l103;
$l121 = $l115;
$l122 = $l114;
goto B1045;
B1174:
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B1187; }
$l41 = (\is_int($v64 = $l36 + $l113) ? $v64 : namespace\__add64($l36, $l113));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1049; }
namespace\f45(1093293125, 423);
namespace\__trap();
B1187:
if ((($l5 === 0))) { goto B1199; }
namespace\__storeI64($l39 + 1727, 0);
namespace\__storeI64($l39 + 1720, 0);
$l55 = $l59;
if (($l58)) { goto B1198; }
$l55 = $l59;
if (((($l93 & 65535) !== 1))) { goto B1198; }
$l55 = $l59;
$t292 = namespace\__loadI64($l68);
if ((!(($l90 ^ \PHP_INT_MIN) < ($t292 ^ \PHP_INT_MIN)))) { goto B1198; }
$l55 = $l59;
$l40 = ((namespace\__loadI32($l67)) + ((($l88 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l40 + 4)) !== $l97))) { goto B1198; }
$l55 = $l59;
if ((((namespace\__loadI3216U($l40 + 20)) !== 1))) { goto B1198; }
$l55 = $l59;
if ((((namespace\__loadI3216U($l40 + 22)) !== 1))) { goto B1198; }
$t301 = namespace\__loadI32($l40);
F1801::run(($l39 + 1720) & 0xFFFFFFFF, $l1, $t301, 1);
goto B1048;
B1199:
if (($l84)) { goto B1232; }
F584::run(($l39 + 1800) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, $l28);
$t303 = namespace\__loadF64($l39 + 1800);
$t304 = namespace\__loadI328U($l39 + 1812);
$l117 = (int)(((F939::run($t303, $t304)) > (0.0)));
goto B1046;
B1232:
namespace\__storeI64($l39 + 1743, 0);
namespace\__storeI64($l39 + 1736, 0);
$l41 = ((($l25 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l25 : $l49;
$l50 = (\is_int($v64 = $l41 - $l51) ? $v64 : namespace\__sub64($l41, $l51));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l24 + (($l97 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1248; }
F584::run(($l39 + 592) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, $l40);
namespace\__storeI64($l39 + 1744, (namespace\__loadI64($l39 + 600)));
namespace\__storeI64($l39 + 1736, (namespace\__loadI64($l39 + 592)));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
B1248:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1808, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1800, (namespace\__loadI64($l39 + 6192)));
goto B1047;
B1198:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l60))) { goto B1048; }
$l21 = ($l3 + (((($l55 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l21 + 8));
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1278; }
$l40 = ((namespace\__loadI32($l21)) + $l44) & 0xFFFFFFFF;
$t315 = namespace\__loadI6416U((($l40 + 22) & 0xFFFFFFFF));
if (((((\is_int($v64 = $l55 + $t315) ? $v64 : namespace\__add64($l55, $t315))) !== $l5))) { goto B1283; }
$l50 = (namespace\__loadI6432U((($l40 + 4) & 0xFFFFFFFF)));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1283; }
$t319 = namespace\__loadI6416U((($l40 + 20) & 0xFFFFFFFF));
if ((!namespace\__ltu64($l51, ((\is_int($v64 = $t319 + $l50) ? $v64 : namespace\__add64($t319, $l50)))))) { goto B1283; }
$t321 = namespace\__loadI32($l40);
F1801::run(($l39 + 848) & 0xFFFFFFFF, $l1, $t321, 1);
F584::run(($l39 + 576) & 0xFFFFFFFF, ($l39 + 1720) & 0xFFFFFFFF, ($l39 + 848) & 0xFFFFFFFF);
namespace\__storeI64($l39 + 1728, (namespace\__loadI64($l39 + 584)));
namespace\__storeI64($l39 + 1720, (namespace\__loadI64($l39 + 576)));
B1283:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
B1278:
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
continue 1;
}
B1074:
namespace\f48(1093293125, 315);
namespace\__trap();
B1050:
namespace\f45(1093293125, 290);
namespace\__trap();
B1049:
if (($addr = $l35 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l55 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l123 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
if ((($l123 === 0))) { goto B1319; }
if (($addr = $l35 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l124 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\f20(($l39 + 320) & 0xFFFFFFFF, $l36, 0, $l55, 0);
$l125 = ((($l41 ^ \PHP_INT_MIN) < ($l124 ^ \PHP_INT_MIN))) ? $l41 : $l124;
namespace\f20(($l39 + 336) & 0xFFFFFFFF, $l125, 0, $l55, 0);
if (($addr = $l39 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
if (($addr = $l39 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
$l106 = 0.0;
if (($addr = $l39 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l126 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l39 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l107 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l95 = $l51;
$l101 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = ((int)(!(($l124 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) & ((int)((($l95 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN))));
$l90 = $l95;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = $l90;
if ((($l50 !== $l41))) { goto B1359; }
$l90 = ((($l125 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l125;
$l105 = 0.0;
$l107 = $l36;
$l104 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l41 = $l107;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l90 === $l41))) { goto B1376; }
if (((($l55 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1381; }
namespace\f20(($l39 + 304) & 0xFFFFFFFF, $l41, 0, $l123, 0);
if (($addr = $l39 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B1372; }
if (($addr = $l39 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l95 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l50 = (\is_int($v64 = $l95 + $l51) ? $v64 : namespace\__add64($l95, $l51));
if (((($l50 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B1371; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l50 ^ \PHP_INT_MIN) < ($t338 ^ \PHP_INT_MIN)))) { goto B1370; }
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l87 = (F943::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l105 > $l87))) { goto B1381; }
if ((($l87 != $l87))) { goto B1381; }
if ((($l105 == $l87))) { goto B1407; }
$l105 = $l87;
goto B1381;
B1407:
$l105 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1];
B1381:
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if (((($l55 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l39 + 288) & 0xFFFFFFFF, $l107, 0, $l123, 0);
if (($addr = $l39 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B1369; }
if (($addr = $l39 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l95 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l50 = (\is_int($v64 = $l95 + $l49) ? $v64 : namespace\__add64($l95, $l49));
if (((($l50 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN)))) { goto B1368; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l50 ^ \PHP_INT_MIN) < ($t350 ^ \PHP_INT_MIN)))) { goto B1367; }
$l107 = $l41;
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l87 = (F943::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l104 > $l87))) { continue 1; }
$l107 = $l41;
if ((($l87 != $l87))) { continue 1; }
$l104 = (($l104 == $l87)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l104))[1]))))[1]) : $l87;
$l107 = $l41;
continue 1;
B1376:
break;
}
$l121 = $l101 * (0.5);
$l122 = $l106 * (0.5);
$l40 = $l20 & 1;
$l120 = (($l40) ? $l105 : $l104) * (0.5);
$l104 = (($l40) ? $l104 : $l105) * (0.5);
$l93 = 0;
$l94 = 0;
$l119 = 0;
$l118 = 0;
$l117 = 0;
goto B1045;
B1372:
namespace\f45(1093293125, 510);
namespace\__trap();
B1371:
namespace\f45(1093293125, 509);
namespace\__trap();
B1370:
namespace\f48(1093293125, 505);
namespace\__trap();
B1369:
namespace\f45(1093293125, 528);
namespace\__trap();
B1368:
namespace\f45(1093293125, 527);
namespace\__trap();
B1367:
namespace\f48(1093293125, 523);
namespace\__trap();
B1359:
if ((($l40 === 0))) { goto B1481; }
if (($l44)) { goto B1356; }
$l90 = (\is_int($v64 = $l107 + $l41) ? $v64 : namespace\__add64($l107, $l41));
if (((($l90 ^ \PHP_INT_MIN) < ($l107 ^ \PHP_INT_MIN)))) { goto B1351; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l90 ^ \PHP_INT_MIN) < ($t359 ^ \PHP_INT_MIN)))) { goto B1350; }
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l87 = (F943::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l90 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l106 > $l87))) { goto B1481; }
if ((($l87 != $l87))) { goto B1481; }
if ((($l106 == $l87))) { goto B1501; }
$l106 = $l87;
goto B1481;
B1501:
$l106 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l106))[1]))))[1];
B1481:
$l90 = (\is_int($v64 = $l41 + 1) ? $v64 : namespace\__add64($l41, 1));
if ((!(($l95 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
if (($l21)) { goto B1349; }
$l41 = (\is_int($v64 = $l126 + $l41) ? $v64 : namespace\__add64($l126, $l41));
if (((($l41 ^ \PHP_INT_MIN) < ($l126 ^ \PHP_INT_MIN)))) { goto B1348; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l41 ^ \PHP_INT_MIN) < ($t369 ^ \PHP_INT_MIN)))) { goto B1347; }
$l95 = $l90;
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l87 = (F943::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l41 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l101 > $l87))) { continue 1; }
$l95 = $l90;
if ((($l87 != $l87))) { continue 1; }
$l101 = (($l101 == $l87)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l101))[1]))))[1]) : $l87;
$l95 = $l90;
continue 1;
B1356:
break;
}
namespace\f45(1093293125, 460);
namespace\__trap();
B1351:
namespace\f45(1093293125, 459);
namespace\__trap();
B1350:
namespace\f48(1093293125, 455);
namespace\__trap();
B1349:
namespace\f45(1093293125, 483);
namespace\__trap();
B1348:
namespace\f45(1093293125, 482);
namespace\__trap();
B1347:
namespace\f48(1093293125, 478);
namespace\__trap();
B1319:
namespace\f45(1093293125, 430);
namespace\__trap();
B1048:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, ($l39 + 1720) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1808, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1800, (namespace\__loadI64($l39 + 6192)));
B1047:
$l117 = (namespace\__loadI328U($l39 + 6208));
B1046:
$l41 = (\is_int($v64 = $l113 + $l5) ? $v64 : namespace\__add64($l113, $l5));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1573; }
namespace\__storeI64($l39 + 1711, 0);
namespace\__storeI64($l39 + 1704, 0);
$l21 = ($l3 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l41 = (namespace\__loadI64($l21 + 8));
if (($l58)) { goto B1572; }
if (((($l93 & 65535) !== 1))) { goto B1572; }
if ((!(($l90 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B1572; }
$l40 = ((namespace\__loadI32($l21)) + ((($l88 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l40 + 4)) !== $l97))) { goto B1572; }
if ((((namespace\__loadI3216U($l40 + 20)) !== 1))) { goto B1572; }
$t388 = namespace\__loadI32($l40);
F1801::run(($l39 + 1704) & 0xFFFFFFFF, $l1, $t388, 0);
goto B1571;
B1573:
if (($l85)) { goto B1600; }
F584::run(($l39 + 1784) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, $l29);
$t390 = namespace\__loadF64($l39 + 1784);
$t391 = namespace\__loadI328U($l39 + 1796);
$l118 = (int)(((F939::run($t390, $t391)) > (0.0)));
goto B1569;
B1600:
namespace\__storeI64($l39 + 1695, 0);
namespace\__storeI64($l39 + 1688, 0);
$l41 = ((($l27 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l27 : $l49;
$l50 = (\is_int($v64 = $l41 - $l51) ? $v64 : namespace\__sub64($l41, $l51));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l26 + (($l97 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1616; }
F584::run(($l39 + 544) & 0xFFFFFFFF, ($l39 + 1688) & 0xFFFFFFFF, $l40);
namespace\__storeI64($l39 + 1696, (namespace\__loadI64($l39 + 552)));
namespace\__storeI64($l39 + 1688, (namespace\__loadI64($l39 + 544)));
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
B1616:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, ($l39 + 1688) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1792, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1784, (namespace\__loadI64($l39 + 6192)));
goto B1570;
B1572:
$l40 = 20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1571; }
$l44 = ((namespace\__loadI32($l21)) + $l40) & 0xFFFFFFFF;
$l50 = (namespace\__loadI6432U((($l44 + 4294967280) & 0xFFFFFFFF)));
if ((!(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B1643; }
$t402 = namespace\__loadI6416U($l44);
if ((!namespace\__ltu64($l51, ((\is_int($v64 = $t402 + $l50) ? $v64 : namespace\__add64($t402, $l50)))))) { goto B1643; }
$t404 = namespace\__loadI32((($l44 + 4294967276) & 0xFFFFFFFF));
F1801::run(($l39 + 832) & 0xFFFFFFFF, $l1, $t404, 0);
F584::run(($l39 + 560) & 0xFFFFFFFF, ($l39 + 1704) & 0xFFFFFFFF, ($l39 + 832) & 0xFFFFFFFF);
namespace\__storeI64($l39 + 1712, (namespace\__loadI64($l39 + 568)));
namespace\__storeI64($l39 + 1704, (namespace\__loadI64($l39 + 560)));
B1643:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
B1571:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, ($l39 + 1704) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1792, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1784, (namespace\__loadI64($l39 + 6192)));
B1570:
$l118 = (namespace\__loadI328U($l39 + 6208));
B1569:
if (($l97)) { goto B1676; }
F584::run(($l39 + 1768) & 0xFFFFFFFF, ($l39 + 1088) & 0xFFFFFFFF, $l30);
$t411 = namespace\__loadF64($l39 + 1768);
$t412 = namespace\__loadI328U($l39 + 1780);
$l119 = (int)(((F939::run($t411, $t412)) > (0.0)));
goto B1675;
B1676:
if ((($l90 === 0))) { goto B1687; }
$t415 = namespace\__loadI6416U((($l22 + 4294967288) & 0xFFFFFFFF));
$t416 = namespace\__loadI6432U((($l22 + 4294967272) & 0xFFFFFFFF));
if (((((\is_int($v64 = $t415 + $t416) ? $v64 : namespace\__add64($t415, $t416))) !== $l51))) { goto B1687; }
$t418 = namespace\__loadI32((($l22 + 4294967268) & 0xFFFFFFFF));
F1801::run(($l39 + 1672) & 0xFFFFFFFF, $l1, $t418, 3);
goto B1686;
B1687:
if ((($l58 === 0))) { goto B1698; }
F1803::run(($l39 + 1672) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l51, 1);
goto B1686;
B1698:
namespace\__storeI64($l39 + 1679, 0);
namespace\__storeI64($l39 + 1672, 0);
B1686:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1088) & 0xFFFFFFFF, ($l39 + 1672) & 0xFFFFFFFF, 1);
namespace\__storeI64($l39 + 1776, (namespace\__loadI64($l39 + 6200)));
namespace\__storeI64($l39 + 1768, (namespace\__loadI64($l39 + 6192)));
$l119 = (namespace\__loadI328U($l39 + 6208));
B1675:
if (($l108)) { goto B1716; }
F584::run(($l39 + 1752) & 0xFFFFFFFF, ($l39 + 1072) & 0xFFFFFFFF, $l31);
$t424 = namespace\__loadF64($l39 + 1752);
$t425 = namespace\__loadI328U($l39 + 1764);
$l87 = (F939::run($t424, $t425));
$l93 = (int)(($l87 > (0.0)));
goto B1715;
B1716:
if ((!(($l86 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1728; }
$l40 = ($l92 + (namespace\__mul32((($l86 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t428 = namespace\__loadI6432U($l40 + 4);
if ((($l107 !== $t428))) { goto B1728; }
$t430 = namespace\__loadI32($l40);
F1801::run(($l39 + 1656) & 0xFFFFFFFF, $l1, $t430, 2);
goto B1727;
B1728:
if ((($l58 === 0))) { goto B1739; }
F1803::run(($l39 + 1656) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l107, 0);
goto B1727;
B1739:
namespace\__storeI64($l39 + 1663, 0);
namespace\__storeI64($l39 + 1656, 0);
B1727:
F1802::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1072) & 0xFFFFFFFF, ($l39 + 1656) & 0xFFFFFFFF, 0);
namespace\__storeI64($l39 + 1760, (namespace\__loadI64($l39 + 6200)));
$l41 = (namespace\__loadI64($l39 + 6192));
namespace\__storeI64($l39 + 1752, $l41);
$l93 = (namespace\__loadI328U($l39 + 6208));
$t435 = namespace\__loadI328U($l39 + 1764);
$l87 = (F939::run(\unpack('e', \pack('q', $l41))[1], $t435));
B1715:
$l120 = $l87 * (0.5);
$t437 = namespace\__loadF64($l39 + 1800);
$t438 = namespace\__loadI328U($l39 + 1812);
$l122 = (F939::run($t437, $t438)) * (0.5);
$t440 = namespace\__loadF64($l39 + 1784);
$t441 = namespace\__loadI328U($l39 + 1796);
$l121 = (F939::run($t440, $t441)) * (0.5);
$t443 = namespace\__loadF64($l39 + 1768);
$t444 = namespace\__loadI328U($l39 + 1780);
$l104 = (F939::run($t443, $t444)) * (0.5);
B1045:
$l87 = (((1 ^ \PHP_INT_MIN) < ($l110 ^ \PHP_INT_MIN))) ? ($l102 + ($l18 * (namespace\__u64tof(((\is_int($v64 = $l110 + -1) ? $v64 : namespace\__add64($l110, -1))))))) : $l102;
$l88 = $l109 & ((int)(($l110 === 0)));
$l127 = 0.0;
$l41 = ($l20 & 1) ? (namespace\__sub64($l49, (((int)(($l49 !== 0)))))) : $l51;
if ((!(($l41 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1777; }
$l127 = (namespace\__loadF64((($l6 + (((($l41 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1777:
$l101 = ($l88) ? $l100 : $l87;
if ((($l98 === 0))) { goto B1786; }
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
$l105 = 0.0;
$l100 = 0.0;
$l87 = ($l101 - $l104) - $l120;
if (((((int)(($l87 >= (0.0)))) === 0))) { goto B1803; }
$l100 = $l87;
if ((($l87 != (0.0)))) { goto B1803; }
$l100 = 0.0;
B1803:
namespace\__zero24($l39 + 9352);
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
$l22 = 0;
namespace\__storeI328($l39 + 9327, 0);
$l50 = (($l52) ? $l96 : 0);
$l41 = (\is_int($v64 = $l50 + $l52) ? $v64 : namespace\__add64($l50, $l52));
$l41 = ($l52) ? (((($l41 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l41 : $l16) : 1;
$l55 = ((($l50 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l50;
$l103 = $l127 + $l104;
$l106 = 0.0;
$l87 = $l122;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l50 === $l55))) { goto B1839; }
$l40 = $l54;
if ((($l52 === 0))) { goto B1843; }
if ((!(($l50 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1838; }
$l40 = (namespace\__loadI32((($l15 + (((($l50 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1843:
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
if (((($l40 >= 0x80000000 ? $l40 - 0x100000000 : $l40) > namespace\__s32(4294967294)))) { goto B1852; }
$l44 = $l40 & 1073741823;
$l21 = $l40 & 1073741824;
$l23 = (int)(($l21 === 0));
F936::run(($l39 + 128) & 0xFFFFFFFF, $l1, $l44, $l23);
$l41 = (namespace\__loadI64($l39 + 128));
if (((($l41 & 255) !== 1))) { continue 1; }
$l41 = (($l41 >> 32) & 4294967295);
$t458 = namespace\__loadI64($l1 + 264);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t458 ^ \PHP_INT_MIN)))) { goto B1863; }
$t460 = namespace\__loadI32($l1 + 256);
$l53 = ($l41 & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, ($t460 + ((($l53 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l39 + 2152) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l39 + 6192) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 3128);
$l40 = 0;
$t461 = namespace\__loadI64($l1 + 1424);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t461 ^ \PHP_INT_MIN)))) { goto B1874; }
$l40 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l44 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1874:
$t465 = namespace\__loadI64($l1 + 264);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t465 ^ \PHP_INT_MIN)))) { goto B1837; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) & 30) === 8))) { goto B1885; }
if (($l21)) { goto B1885; }
$l51 = (namespace\__loadI64($l39 + 8608));
$l41 = (namespace\__loadI64($l39 + 8632));
$l90 = (namespace\__loadI64($l39 + 8584));
if ((($l90 !== 0))) { goto B1896; }
if ((($l41 !== 0))) { goto B1896; }
if ((($l51 === 0))) { goto B1885; }
B1896:
$t477 = namespace\__loadI32($l39 + 8576);
$t478 = namespace\__loadI32($l39 + 8624);
$t479 = namespace\__loadI32($l39 + 8600);
$t480 = namespace\__loadI32($l1 + 3604);
F937::run($l1, (($l90 === 0)) ? 1299072 : $t477, $l90, (($l41 === 0)) ? 1299072 : $t478, $l41, (($l51 === 0)) ? 1299072 : $t479, $l51, $t480);
B1885:
if (((((F1202::run((namespace\__loadI328U($l39 + 9227)))) & 1) === 0))) { goto B1912; }
namespace\f860(($l39 + 6192) & 0xFFFFFFFF);
F1355::run($l1, $l2, ($l39 + 9328) & 0xFFFFFFFF, $l44, $l17, $l23, $l100, $l32, -1.0, $l20, $l33, ($l39 + 9327) & 0xFFFFFFFF);
continue 1;
B1912:
if ((($l21 === 0))) { goto B1921; }
F1198::run($l1, $l44);
B1921:
$t485 = namespace\__loadI32($l39 + 9328);
$l41 = (namespace\__loadI64($l39 + 9336));
if (((((F1170::run((($l41 === 0)) ? 1299072 : $t485, $l41)) & 1) === 0))) { goto B1836; }
namespace\__storeI64($l39 + 6184, (namespace\__loadI64($l39 + 9344)));
namespace\__storeI64($l39 + 6176, (namespace\__loadI64($l39 + 9336)));
namespace\__storeI64($l39 + 6168, (namespace\__loadI64($l39 + 9328)));
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
$l40 = $l22 & 1;
$l87 = ($l40) ? (($l105 + $l106) + $l87) : $l87;
F1186::run(($l39 + 6136) & 0xFFFFFFFF, $l1, $l2, ($l39 + 6168) & 0xFFFFFFFF, $l103, $l87, $l100, $l17);
$l21 = (namespace\__loadI32($l39 + 6136));
namespace\__storeI64($l39 + 6136, 0);
$l51 = (namespace\__loadI64($l39 + 6144));
namespace\__storeI64($l39 + 6144, 0);
$l90 = (namespace\__loadI64($l39 + 6152));
namespace\__storeI64($l39 + 6152, 0);
$l106 = ($l40) ? (0.0) : $l106;
$l105 = ($l40) ? (0.0) : $l105;
$l102 = (namespace\__loadF64($l39 + 6160));
$l41 = $l51;
$l40 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B1959; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 6032) & 0xFFFFFFFF, $l40, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 6032) & 0xFFFFFFFF);
continue 1;
}
B1959:
$l22 = 0;
$l41 = (namespace\__loadI64(0 + 1298840));
$l95 = $l41 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l95 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l95 + 1) ? $v64 : namespace\__add64($l95, 1)))) | ($l41 & -4294967296));
namespace\f154($l21, ($l21) ? ((($l90 === 0)) ? $l51 : 0) : $l51, $l90);
namespace\__storeI6432(0 + 1298840, $l41);
namespace\__storeI328($l39 + 9327, 0);
$l87 = $l87 + $l102;
goto B1829;
B1863:
namespace\f48(1578288557, 86);
namespace\__trap();
B1852:
$t498 = namespace\__loadI64($l1 + 1624);
$l41 = $l40;
if ((!(($l41 ^ \PHP_INT_MIN) < ($t498 ^ \PHP_INT_MIN)))) { goto B1835; }
$t500 = namespace\__loadI32($l1 + 1616);
$l44 = (($l40 * 28) & 0xFFFFFFFF);
$t502 = ((namespace\__loadI328U((((($t500 + $l44) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t502 === 0) { goto B1989; } elseif ($t502 === 1) { goto B1990; } else { continue 1; }
B1990:
F536::run(($l39 + 216) & 0xFFFFFFFF, $l63, $l40);
$l51 = (namespace\__loadI64($l39 + 232));
namespace\__storeI64($l39 + 5832, $l51);
namespace\__storeI64($l39 + 5824, (namespace\__loadI64($l39 + 224)));
namespace\__storeI64($l39 + 5816, (namespace\__loadI64($l39 + 216)));
if ((((namespace\__loadI64($l39 + 9336)) !== 0))) { goto B2005; }
if (((((F1489::run(($l39 + 5816) & 0xFFFFFFFF)) & 1) === 0))) { goto B2005; }
if ((($l51 < 1))) { continue 1; }
namespace\f64(($l39 + 5816) & 0xFFFFFFFF);
continue 1;
B2005:
$t511 = namespace\__loadI64($l1 + 264);
if ((!(($l70 ^ \PHP_INT_MIN) < ($t511 ^ \PHP_INT_MIN)))) { goto B1834; }
$l40 = ((namespace\__loadI32($l1 + 256)) + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1184::run(($l39 + 5784) & 0xFFFFFFFF, $l2, $l40);
$t514 = namespace\__loadI64($l1 + 1624);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t514 ^ \PHP_INT_MIN)))) { goto B1833; }
$t517 = namespace\__loadI32((((((namespace\__loadI32($l1 + 1616)) + $l44) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1185::run(($l39 + 9328) & 0xFFFFFFFF, $l2, ($l39 + 5816) & 0xFFFFFFFF, $l40, $l17, $t517, $l33, 0, 1, ($l39 + 5784) & 0xFFFFFFFF, ($l39 + 9327) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l39 + 5832)) < 1))) { continue 1; }
namespace\f64(($l39 + 5816) & 0xFFFFFFFF);
continue 1;
B1989:
F869::run(($l39 + 192) & 0xFFFFFFFF, $l63, $l40);
$l51 = (namespace\__loadI64($l39 + 208));
namespace\__storeI64($l39 + 5776, $l51);
$l90 = (namespace\__loadI64($l39 + 200));
namespace\__storeI64($l39 + 5768, $l90);
namespace\__storeI32($l39 + 5764, (namespace\__loadI32($l39 + 196)));
$l21 = (namespace\__loadI32($l39 + 192));
namespace\__storeI32($l39 + 5760, $l21);
if (((((F1353::run(($l39 + 5760) & 0xFFFFFFFF)) & 1) === 0))) { goto B2047; }
if ((($l51 < 1))) { continue 1; }
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
continue 1;
B2047:
$l44 = 0;
$t527 = namespace\__loadI64($l1 + 1424);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t527 ^ \PHP_INT_MIN)))) { goto B2057; }
$l44 = (namespace\__loadI32((((namespace\__loadI32($l1 + 1416)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2057:
$t531 = namespace\__loadI64($l1 + 264);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t531 ^ \PHP_INT_MIN)))) { goto B1832; }
$l23 = ((((namespace\__loadI32($l1 + 256)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
$l44 = (namespace\__loadI328U($l23));
if ((($l44 !== 20))) { goto B2068; }
if ((($l51 < 1))) { continue 1; }
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
continue 1;
B2068:
if (((((F1202::run($l44)) & 1) === 0))) { goto B2085; }
if ((($l51 >= 1))) { goto B2084; }
goto B2081;
B2085:
$l44 = (int)(($l51 < -6917529027641081856));
$l41 = namespace\__add64((($l44) ? (((($l51 >> 56) & 255)) & 31) : $l90), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B2083; }
$t541 = ($l41 & 0xFFFFFFFF);
if ($t541 === 0) { goto B2098; } elseif ($t541 === 1) { goto B2097; } else { goto B2098; }
B2098:
if ((((namespace\__loadI3216U((($l44) ? (($l39 + 5760) & 0xFFFFFFFF) : $l21))) !== 29282))) { goto B2083; }
if ((($l51 >= 1))) { goto B2084; }
goto B2082;
B2097:
if (((namespace\f21(($l44) ? (($l39 + 5760) & 0xFFFFFFFF) : $l21, 1054162, 3)))) { goto B2083; }
if ((($l51 < 1))) { goto B2082; }
B2084:
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
goto B2082;
B2083:
$l44 = (F1228::run(($l39 + 5760) & 0xFFFFFFFF));
if ((($l51 < 1))) { goto B2120; }
namespace\f64(($l39 + 5760) & 0xFFFFFFFF);
B2120:
if (((($l44 & 1) === 0))) { goto B2080; }
B2082:
$l44 = (namespace\__loadI328U($l23));
B2081:
if (((($l44 & 255) === 0))) { goto B2080; }
F1352::run($l1, $l2, ($l39 + 9328) & 0xFFFFFFFF, $l40, $l17, $l100, $l32, -1.0, $l20, $l33, ($l39 + 9327) & 0xFFFFFFFF);
continue 1;
B2080:
$t553 = namespace\__loadI32($l39 + 9328);
$l41 = (namespace\__loadI64($l39 + 9336));
if (((((F1170::run((($l41 === 0)) ? 1299072 : $t553, $l41)) & 1) === 0))) { goto B1831; }
namespace\__storeI64($l39 + 5752, (namespace\__loadI64($l39 + 9344)));
namespace\__storeI64($l39 + 5744, (namespace\__loadI64($l39 + 9336)));
namespace\__storeI64($l39 + 5736, (namespace\__loadI64($l39 + 9328)));
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
$l44 = $l22 & 1;
$l87 = ($l44) ? (($l105 + $l106) + $l87) : $l87;
F1186::run(($l39 + 5704) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5736) & 0xFFFFFFFF, $l103, $l87, $l100, $l17);
$l21 = (namespace\__loadI32($l39 + 5704));
namespace\__storeI64($l39 + 5704, 0);
$l51 = (namespace\__loadI64($l39 + 5712));
namespace\__storeI64($l39 + 5712, 0);
$l90 = (namespace\__loadI64($l39 + 5720));
namespace\__storeI64($l39 + 5720, 0);
$l116 = ($l44) ? (0.0) : $l106;
$l114 = ($l44) ? (0.0) : $l105;
$l105 = (namespace\__loadF64($l39 + 5728));
$l41 = $l51;
$l44 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2169; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 5600) & 0xFFFFFFFF, $l44, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l44 = ($l44 + 104) & 0xFFFFFFFF;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5600) & 0xFFFFFFFF);
continue 1;
}
B2169:
$l22 = 0;
$l41 = (namespace\__loadI64(0 + 1298840));
$l95 = $l41 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l95 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l95 + 1) ? $v64 : namespace\__add64($l95, 1)))) | ($l41 & -4294967296));
namespace\f154($l21, ($l21) ? ((($l90 === 0)) ? $l51 : 0) : $l51, $l90);
namespace\__storeI6432(0 + 1298840, $l41);
namespace\__storeI328($l39 + 9327, 0);
$l87 = $l87 + $l105;
goto B1830;
B1839:
$t566 = namespace\__loadI32($l39 + 9328);
$l41 = (namespace\__loadI64($l39 + 9336));
if (((((F1170::run((($l41 === 0)) ? 1299072 : $t566, $l41)) & 1) === 0))) { goto B2194; }
namespace\__storeI64($l39 + 5456, (namespace\__loadI64($l39 + 9344)));
namespace\__storeI64($l39 + 5448, (namespace\__loadI64($l39 + 9336)));
namespace\__storeI64($l39 + 5440, (namespace\__loadI64($l39 + 9328)));
namespace\__storeI64($l39 + 9328, 0);
namespace\__storeI64($l39 + 9336, 0);
namespace\__storeI64($l39 + 9344, 0);
F1177::run(0, 0, 0);
$l87 = ($l22 & 1) ? (($l105 + $l106) + $l87) : $l87;
F1186::run(($l39 + 5408) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5440) & 0xFFFFFFFF, $l103, $l87, $l100, $l17);
$l100 = (namespace\__loadF64($l39 + 5432));
$l50 = (namespace\__loadI64($l39 + 5424));
$l55 = (namespace\__loadI64($l39 + 5416));
$l41 = $l55;
$l44 = (namespace\__loadI32($l39 + 5408));
$l40 = $l44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2193; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, $l40, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF);
continue 1;
}
B2194:
$t578 = namespace\__loadI32($l39 + 9328);
$t579 = namespace\__loadI64($l39 + 9336);
$t580 = namespace\__loadI64($l39 + 9344);
F1177::run($t578, $t579, $t580);
if (((($l22 & 1) === 0))) { goto B2192; }
$l87 = ($l105 + $l106) + $l87;
goto B2192;
B2193:
$l41 = (namespace\__loadI64(0 + 1298840));
$l51 = $l41 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : namespace\__add64($l51, 1)))) | ($l41 & -4294967296));
namespace\f154($l44, ($l44) ? ((($l50 === 0)) ? $l55 : 0) : $l55, $l50);
namespace\__storeI6432(0 + 1298840, $l41);
$l87 = $l87 + $l100;
B2192:
namespace\__fill($__bloodpdfEngineM, ($l39 + 5312) & 0xFFFFFFFF, 0, 64);
namespace\__storeF64($l39 + 5400, $l104);
namespace\__storeF64($l39 + 5384, $l120);
namespace\__storeF64($l39 + 5376, $l122);
namespace\__storeF64($l39 + 5392, $l121);
$l40 = (F1188::run($l1, ($l39 + 5312) & 0xFFFFFFFF));
namespace\__storeF64($l39 + 5304, $l121 + $l87);
namespace\__storeF64($l39 + 5296, $l101);
namespace\__storeI64($l39 + 5288, 0);
namespace\__storeF64($l39 + 5280, $l127);
F146::run(($l39 + 864) & 0xFFFFFFFF, 11, ($l39 + 5280) & 0xFFFFFFFF, 0, $l40, 0, 0, ($l39 + 9352) & 0xFFFFFFFF);
goto B1785;
B1838:
namespace\f48(1578288557, 63);
namespace\__trap();
B1837:
namespace\f48(1578288557, 95);
namespace\__trap();
B1836:
F1171::run(($l39 + 9328) & 0xFFFFFFFF);
goto B1829;
B1835:
namespace\f48(1578288557, 325);
namespace\__trap();
B1834:
namespace\f48(1578288557, 358);
namespace\__trap();
B1833:
namespace\f48(1578288557, 376);
namespace\__trap();
B1832:
namespace\f48(1578288557, 413);
namespace\__trap();
B1831:
F1171::run(($l39 + 9328) & 0xFFFFFFFF);
$l114 = $l105;
$l116 = $l106;
B1830:
F319::run(($l39 + 5496) & 0xFFFFFFFF, $l1, $l2, $l40, $l100, $l32, $l33, 0, 0.0);
$t584 = namespace\__loadI32($l39 + 5584);
F111::run(($l39 + 5464) & 0xFFFFFFFF, $t584, $l66);
$t585 = namespace\__loadF64($l39 + 5480);
F1210::run(($l39 + 176) & 0xFFFFFFFF, $t585);
$l102 = (namespace\__loadF64($l39 + 5464));
$l105 = (namespace\__loadF64($l39 + 184));
$l106 = (namespace\__loadF64($l39 + 176));
if (((($l22 & 1) === 0))) { goto B2301; }
F1210::run(($l39 + 160) & 0xFFFFFFFF, $l102);
$t590 = namespace\__loadF64($l39 + 160);
$t591 = namespace\__loadF64($l39 + 168);
F1211::run(($l39 + 144) & 0xFFFFFFFF, $l116, $l114, $t590, $t591);
$t592 = namespace\__loadF64($l39 + 144);
$t593 = namespace\__loadF64($l39 + 152);
$l102 = $t592 + $t593;
B2301:
$t594 = namespace\__loadF64($l39 + 5488);
$t595 = namespace\__loadF64($l39 + 5496);
$l87 = $l87 + $l102;
$t596 = namespace\__loadF64($l39 + 5504);
F113::run($l1, ($l39 + 5496) & 0xFFFFFFFF, ($l103 + $t594) - $t595, $l87 - $t596);
$t597 = namespace\__loadF64($l39 + 5520);
$l87 = $l87 + $t597;
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5496) & 0xFFFFFFFF);
$l22 = 1;
continue 1;
B1829:
$t598 = namespace\__loadI32($l39 + 8336);
$l41 = (namespace\__loadI64($l39 + 8344));
F1194::run(($l39 + 104) & 0xFFFFFFFF, $l1, ($l39 + 6192) & 0xFFFFFFFF, (($l41 === 0)) ? 1299072 : $t598, $l41, $l44);
namespace\__storeI64($l39 + 6024, (namespace\__loadI64($l39 + 120)));
namespace\__storeI64($l39 + 6016, (namespace\__loadI64($l39 + 112)));
namespace\__storeI64($l39 + 6008, (namespace\__loadI64($l39 + 104)));
F568::run(($l39 + 5976) & 0xFFFFFFFF, ($l39 + 6192) & 0xFFFFFFFF, $l100);
$l40 = (namespace\__loadI328U($l39 + 7656));
namespace\f860(($l39 + 6192) & 0xFFFFFFFF);
if ((($l40 === 0))) { goto B2338; }
$l102 = 0.0;
$l40 = 0;
goto B2337;
B2338:
$l102 = 0.0;
$l40 = 1;
$t605 = namespace\__loadF64($l39 + 6000);
$t606 = namespace\__loadF64($l39 + 5984);
$l116 = ($l100 - $t605) - $t606;
if (((((int)(($l116 >= (0.0)))) === 0))) { goto B2337; }
if ((($l116 == (0.0)))) { goto B2337; }
$l102 = $l116;
B2337:
F1530::run(($l39 + 2152) & 0xFFFFFFFF, $l1, $l2, $l53, $l44, ($l39 + 6008) & 0xFFFFFFFF, $l100, $l32, $l33, $l40, $l102, 0, 0.0);
if ((((namespace\__loadI64($l39 + 6024)) < 1))) { goto B2357; }
namespace\f64(($l39 + 6008) & 0xFFFFFFFF);
B2357:
namespace\__copy($__bloodpdfEngineM, ($l39 + 5872) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 104);
$t611 = namespace\__loadI32($l39 + 5960);
F111::run(($l39 + 5840) & 0xFFFFFFFF, $t611, $l66);
$l102 = (namespace\__loadF64($l39 + 5840));
if (((($l22 & 1) === 0))) { goto B2368; }
F1210::run(($l39 + 88) & 0xFFFFFFFF, $l102);
$t614 = namespace\__loadF64($l39 + 88);
$t615 = namespace\__loadF64($l39 + 96);
F1211::run(($l39 + 72) & 0xFFFFFFFF, $l106, $l105, $t614, $t615);
$t616 = namespace\__loadF64($l39 + 72);
$t617 = namespace\__loadF64($l39 + 80);
$l102 = $t616 + $t617;
B2368:
$t618 = namespace\__loadF64($l39 + 5864);
$t619 = namespace\__loadF64($l39 + 5872);
$l87 = $l87 + $l102;
$t620 = namespace\__loadF64($l39 + 5880);
F113::run($l1, ($l39 + 5872) & 0xFFFFFFFF, ($l103 + $t618) - $t619, $l87 - $t620);
$t621 = namespace\__loadF64($l39 + 5856);
F1210::run(($l39 + 56) & 0xFFFFFFFF, $t621);
$t622 = namespace\__loadF64($l39 + 5896);
$l87 = $l87 + $t622;
$l105 = (namespace\__loadF64($l39 + 64));
$l106 = (namespace\__loadF64($l39 + 56));
namespace\f114(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5872) & 0xFFFFFFFF);
$l22 = 1;
continue 1;
}
B1786:
$l100 = ($l48) ? (($l116 - $l120) + ($l101 + ($l103 - $l104))) : $l101;
if ((($l47 === 0))) { goto B2399; }
if ((($l61 !== 0))) { goto B2399; }
$l41 = (F1798::run($l1, $l54));
if (((($l41 & 255) !== 1))) { goto B2399; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l111 ^ \PHP_INT_MIN) < ($t629 ^ \PHP_INT_MIN)))) { goto B2408; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l53) & 0xFFFFFFFF;
if (($addr = $l40 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 28) === 4))) { goto B2399; }
if (($addr = $l40 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2399; }
if (($addr = $l40 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2399; }
if (($addr = $l40 + 3004) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) > 1))) { goto B2399; }
if (((namespace\__loadI328U((($l40 + 2280) & 0xFFFFFFFF))))) { goto B2399; }
if (($addr = $l40 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) > 1))) { goto B2399; }
if (($addr = $l40 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2399; }
if (($addr = $l40 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2399; }
if (($addr = $l40 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) != (0.0)))) { goto B2399; }
if (($addr = $l40 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2399; }
if (($addr = $l40 + 3097) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2399; }
if (($addr = $l40 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2399; }
if (($addr = $l40 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B2399; }
$l50 = (namespace\__loadI64((($l40 + 2520) & 0xFFFFFFFF)));
$t659 = namespace\__loadI64((($l40 + 2512) & 0xFFFFFFFF));
if (((((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $t659) !== 0))) { goto B2399; }
if (($addr = $l40 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 2294967296))) { goto B2399; }
if (((namespace\__loadI328U((($l40 + 1488) & 0xFFFFFFFF))))) { goto B2399; }
if ((((namespace\f253(($l40 + 1544) & 0xFFFFFFFF, $l32)) > (0.0)))) { goto B2399; }
namespace\f569(($l39 + 272) & 0xFFFFFFFF, ($l40 + 1568) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B2399; }
if (($addr = $l40 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > (0.001)))) { goto B2399; }
F143::run(($l39 + 6192) & 0xFFFFFFFF, $l40, $l100);
namespace\__storeF64($l39 + 2176, $l104);
namespace\__storeF64($l39 + 2168, $l121);
namespace\__storeF64($l39 + 2160, $l120);
namespace\__storeF64($l39 + 2152, $l122);
F1799::run(($l39 + 1544) & 0xFFFFFFFF, $l1, $l2, (((($l41 >> 32) & 4294967295)) & 0xFFFFFFFF), $l99, $l127, $l101, ($l39 + 6192) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 4294967295);
if (($addr = $l39 + 1544) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B2398; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, $l72, 104);
goto B1785;
B2408:
namespace\f48(1591976934, 15);
namespace\__trap();
B2399:
namespace\__storeI328($l39 + 1544, 0);
B2398:
if (((($l46 & ((int)(($l89 !== 0)))) !== 1))) { goto B2509; }
namespace\__storeI64($l38 + 8, 0);
B2509:
$t674 = namespace\__loadI64($l1 + 264);
if ((!(($l111 ^ \PHP_INT_MIN) < ($t674 ^ \PHP_INT_MIN)))) { goto B2520; }
$t678 = ((namespace\__loadI328U((((((namespace\__loadI32($l1 + 256)) + $l53) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))) + 4294967292) & 0xFFFFFFFF;
if ($t678 === 0) { goto B2527; } elseif ($t678 === 1) { goto B2527; } elseif ($t678 === 2) { goto B2526; } elseif ($t678 === 3) { goto B2526; } else { goto B2525; }
B2527:
F1232::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l100, $l32, $l33, 1, $l100, 0, 0.0);
goto B2524;
B2526:
F1233::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l100, $l32, $l33, 1, $l100, 0, 0.0);
goto B2524;
B2525:
F574::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l100, $l32, $l33, 1, $l100);
B2524:
namespace\__copy($__bloodpdfEngineM, ($l39 + 1440) & 0xFFFFFFFF, ($l39 + 968) & 0xFFFFFFFF, 104);
$l40 = (namespace\__loadI32($l39 + 1528));
F1804::run(($l39 + 1408) & 0xFFFFFFFF, $l40, $l66);
if ((($l48 === 0))) { goto B2547; }
namespace\__storeF64($l39 + 1456, $l101);
$l100 = $l122 - $l114;
$l87 = $l104 - $l103;
if ((($l87 != (0.0)))) { goto B2552; }
if ((($l100 == (0.0)))) { goto B2545; }
B2552:
$l41 = (namespace\__loadI6416U($l39 + 1540));
$l50 = (namespace\__loadI6432U($l39 + 1536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2546; }
F686::run($l65, $l50, $l87, $l100);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
continue 1;
}
B2547:
$t686 = namespace\__loadI64($l1 + 2136);
if (((($l40 ^ \PHP_INT_MIN) < ($t686 ^ \PHP_INT_MIN)))) { goto B2519; }
namespace\f48(1093293125, 1370);
namespace\__trap();
B2546:
$l41 = (namespace\__loadI64($l39 + 1480));
if (((((int)(($l41 === 0))) === 0))) { goto B2580; }
$l40 = 1299072;
goto B2579;
B2580:
$l40 = (namespace\__loadI32($l39 + 1472));
if ((((namespace\__loadI64($l39 + 1488)) !== 0))) { goto B2579; }
namespace\__store24($l39 + 6192, 0, $l41, $l40);
namespace\f539(($l39 + 6192) & 0xFFFFFFFF, $l41, $l41, 2186586251);
namespace\__storeI32($l39 + 1476, 0);
namespace\__storeI64($l39 + 1488, (namespace\__loadI64($l39 + 6208)));
namespace\__storeI64($l39 + 1480, (namespace\__loadI64($l39 + 6200)));
$l40 = (namespace\__loadI32($l39 + 6192));
namespace\__storeI32($l39 + 1472, $l40);
B2579:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2545; }
F113::run($l1, $l40, $l87, $l100);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
B2545:
$t697 = namespace\__loadF64($l39 + 1464);
$l100 = ($l121 + $l122) + ($t697 - ($l114 + $l115));
if (((((int)(($l100 >= (0.0)))) === 0))) { goto B2618; }
if ((($l100 != (0.0)))) { goto B2617; }
B2618:
$l100 = 0.0;
B2617:
namespace\__storeF64($l39 + 1464, $l100);
$t700 = namespace\__loadI64($l1 + 264);
$l40 = (namespace\__loadI32($l39 + 1524));
if ((!(($l40 ^ \PHP_INT_MIN) < ($t700 ^ \PHP_INT_MIN)))) { goto B2518; }
$l40 = ((namespace\__loadI32($l1 + 256)) + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40 + 3037)) === 0))) { goto B2515; }
namespace\f569(($l39 + 256) & 0xFFFFFFFF, ($l40 + 1472) & 0xFFFFFFFF, $l32);
$l105 = 0.0;
if ((((namespace\__loadI64($l39 + 256)) !== 1))) { goto B2641; }
$t708 = namespace\__loadI64($l39 + 264);
$l105 = \unpack('e', \pack('q', $t708))[1];
if (((((int)(($l105 >= (0.0)))) === 0))) { goto B2645; }
if ((($l105 != (0.0)))) { goto B2641; }
B2645:
$l105 = 0.0;
B2641:
namespace\f569(($l39 + 240) & 0xFFFFFFFF, ($l40 + 1544) & 0xFFFFFFFF, $l32);
if ((((namespace\__loadI64($l39 + 240)) !== 1))) { goto B2517; }
$l41 = (namespace\__loadI64($l39 + 248));
$l87 = \unpack('e', \pack('q', $l41))[1];
if ((($l105 > $l87))) { goto B2517; }
if ((($l87 != $l87))) { goto B2517; }
if ((($l105 != $l87))) { goto B2516; }
$l87 = \unpack('e', \pack('q', ($l41 & (\unpack('q', \pack('e', $l105))[1]))))[1];
goto B2516;
B2520:
namespace\f48(1093293125, 1163);
namespace\__trap();
B2519:
$l40 = ((namespace\__loadI32($l1 + 2128)) + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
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
goto B2514;
B2518:
namespace\f48(1093293125, 1296);
namespace\__trap();
B2517:
$l87 = $l105;
B2516:
if (((((int)(($l87 > $l100))) === 0))) { goto B2515; }
$t727 = namespace\__loadI328U($l40 + 3058);
F1805::run($l1, $l2, ($l39 + 1440) & 0xFFFFFFFF, $t727, $l87 - $l100);
B2515:
namespace\__storeI64($l71, (namespace\__loadI64($l39 + 1408)));
namespace\__storeI64($l71 + 8, (namespace\__loadI64($l39 + 1416)));
namespace\__storeI64($l71 + 16, (namespace\__loadI64($l39 + 1424)));
namespace\__storeI64($l71 + 24, (namespace\__loadI64($l39 + 1432)));
namespace\__zero24($l39 + 488);
namespace\__storeI64($l39 + 480, 0);
namespace\__copy($__bloodpdfEngineM, ($l39 + 736) & 0xFFFFFFFF, ($l39 + 480) & 0xFFFFFFFF, 64);
namespace\__storeF64($l39 + 824, $l104);
namespace\__storeF64($l39 + 816, $l121);
namespace\__storeF64($l39 + 808, $l120);
namespace\__storeF64($l39 + 800, $l122);
$l40 = ($l39 + 736) & 0xFFFFFFFF;
B2514:
$l40 = (F1188::run($l1, $l40));
namespace\__storeI328($l39 + 1542, 11);
namespace\__storeI32($l39 + 1528, $l40);
namespace\__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, ($l39 + 1440) & 0xFFFFFFFF, 104);
$l46 = 0;
B1785:
namespace\__copy($__bloodpdfEngineM, ($l39 + 1304) & 0xFFFFFFFF, ($l39 + 864) & 0xFFFFFFFF, 104);
if ((($l88 === 0))) { goto B2738; }
if ((($l113 !== 1))) { goto B2743; }
$l87 = (namespace\__loadF64($l39 + 1328));
$t736 = namespace\__loadI32($l39 + 1336);
$t737 = namespace\__loadI64($l39 + 1344);
$t738 = namespace\__loadI64($l39 + 1352);
namespace\f538($t736, $t737, $t738);
if ((($l91 > $l87))) { goto B2742; }
if ((($l87 != $l87))) { goto B2742; }
if ((($l91 != $l87))) { goto B2741; }
$l87 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
goto B2741;
B2743:
$t742 = namespace\__loadI32($l39 + 1336);
$t743 = namespace\__loadI64($l39 + 1344);
$t744 = namespace\__loadI64($l39 + 1352);
namespace\f538($t742, $t743, $t744);
B2742:
$l87 = $l91;
B2741:
namespace\__storeI64($l74, 0);
namespace\__storeI64($l74 + 8, 0);
namespace\__storeI64($l74 + 16, 0);
namespace\__zero24($l39 + 6192);
namespace\__storeF64($l39 + 608, $l127);
F146::run(($l39 + 1200) & 0xFFFFFFFF, 11, ($l39 + 608) & 0xFFFFFFFF, $l99, 0, 0, 0, ($l39 + 6192) & 0xFFFFFFFF);
namespace\__storeI328($l39 + 1303, 4);
$l40 = ($l39 + 1200) & 0xFFFFFFFF;
goto B2737;
B2738:
if ((($l48 === 0))) { goto B2783; }
$l40 = 0;
$l100 = 0.0;
$l87 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
if (((($l94 & $l117) !== 1))) { goto B2793; }
$l128 = (namespace\__loadI328U($l39 + 1815));
$l22 = (namespace\__loadI328U($l39 + 1814));
$l23 = (namespace\__loadI328U($l39 + 1813));
$l21 = (namespace\__loadI328U($l39 + 1812));
$l44 = (namespace\__loadI32($l39 + 1808));
$l87 = (namespace\__loadF64($l39 + 1800));
B2793:
namespace\__storeI328($l39 + 1199, $l128);
namespace\__storeI328($l39 + 1198, $l22);
namespace\__storeI328($l39 + 1197, $l23);
namespace\__storeI328($l39 + 1196, $l21);
namespace\__storeI32($l39 + 1192, $l44);
namespace\__storeF64($l39 + 1184, $l87);
$l44 = 0;
$l21 = 0;
$l23 = 0;
if (((($l94 & $l118) !== 1))) { goto B2818; }
$l129 = (namespace\__loadI328U($l39 + 1799));
$l23 = (namespace\__loadI328U($l39 + 1798));
$l21 = (namespace\__loadI328U($l39 + 1797));
$l44 = (namespace\__loadI328U($l39 + 1796));
$l40 = (namespace\__loadI32($l39 + 1792));
$l100 = (namespace\__loadF64($l39 + 1784));
B2818:
namespace\__storeI328($l39 + 1183, $l129);
namespace\__storeI328($l39 + 1182, $l23);
namespace\__storeI328($l39 + 1181, $l21);
namespace\__storeI328($l39 + 1180, $l44);
namespace\__storeI32($l39 + 1176, $l40);
namespace\__storeF64($l39 + 1168, $l100);
$l40 = 0;
$l100 = 0.0;
$l87 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
if (((($l94 & $l119) !== 1))) { goto B2847; }
$l130 = (namespace\__loadI328U($l39 + 1783));
$l22 = (namespace\__loadI328U($l39 + 1782));
$l23 = (namespace\__loadI328U($l39 + 1781));
$l21 = (namespace\__loadI328U($l39 + 1780));
$l44 = (namespace\__loadI32($l39 + 1776));
$l87 = (namespace\__loadF64($l39 + 1768));
B2847:
namespace\__storeI328($l39 + 1167, $l130);
namespace\__storeI328($l39 + 1166, $l22);
namespace\__storeI328($l39 + 1165, $l23);
namespace\__storeI328($l39 + 1164, $l21);
namespace\__storeI32($l39 + 1160, $l44);
namespace\__storeF64($l39 + 1152, $l87);
$l44 = 0;
$l21 = 0;
$l23 = 0;
if (((($l94 & $l93) !== 1))) { goto B2872; }
$l131 = (namespace\__loadI328U($l39 + 1767));
$l23 = (namespace\__loadI328U($l39 + 1766));
$l21 = (namespace\__loadI328U($l39 + 1765));
$l44 = (namespace\__loadI328U($l39 + 1764));
$l40 = (namespace\__loadI32($l39 + 1760));
$l100 = (namespace\__loadF64($l39 + 1752));
B2872:
namespace\__storeI328($l39 + 1151, $l131);
namespace\__storeI328($l39 + 1150, $l23);
namespace\__storeI328($l39 + 1149, $l21);
namespace\__storeI328($l39 + 1148, $l44);
namespace\__storeI32($l39 + 1144, $l40);
namespace\__storeF64($l39 + 1136, $l100);
if (($addr = $l39 + 1388) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l44 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l50 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l41 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l41 === 0))) { goto B2905; }
namespace\__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, $l40, 80);
if (($addr = $l39 + 2216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l44))) { goto B2912; }
if (($addr = $l39 + 2228) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 1) === 0))) { goto B2912; }
if (($addr = $l39 + 2224) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2912; }
if (($addr = $l39 + 2225) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2912; }
if (($addr = $l39 + 2226) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2912; }
if (($addr = $l39 + 2227) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B2912; }
if (((((F1806::run(($l39 + 2152) & 0xFFFFFFFF, ($l39 + 1184) & 0xFFFFFFFF)) & 1) === 0))) { goto B2912; }
if (((((F1806::run($l81, ($l39 + 1168) & 0xFFFFFFFF)) & 1) === 0))) { goto B2912; }
if (((((F1806::run($l80, ($l39 + 1152) & 0xFFFFFFFF)) & 1) === 0))) { goto B2912; }
if (((F1806::run($l79, ($l39 + 1136) & 0xFFFFFFFF)) & 1)) { goto B2911; }
B2912:
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : namespace\__add64($l41, -1));
$l40 = ($l40 + 80) & 0xFFFFFFFF;
continue 1;
B2911:
break;
}
if (($addr = $l39 + 2220) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
goto B2904;
B2905:
$t799 = namespace\__loadI64($l1 + 264);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t799 ^ \PHP_INT_MIN)))) { goto B2782; }
$l40 = ((namespace\__loadI32($l1 + 256)) + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l40 + 3079)) === 0))) { goto B2965; }
if (((((F1806::run(($l40 + 2696) & 0xFFFFFFFF, ($l39 + 1184) & 0xFFFFFFFF)) & 1) === 0))) { goto B2965; }
if (((((F1806::run(($l40 + 2728) & 0xFFFFFFFF, ($l39 + 1168) & 0xFFFFFFFF)) & 1) === 0))) { goto B2965; }
if (((((F1806::run(($l40 + 2744) & 0xFFFFFFFF, ($l39 + 1152) & 0xFFFFFFFF)) & 1) === 0))) { goto B2965; }
$l21 = $l44;
if (((F1806::run(($l40 + 2712) & 0xFFFFFFFF, ($l39 + 1136) & 0xFFFFFFFF)) & 1)) { goto B2964; }
B2965:
F561::run(($l39 + 6192) & 0xFFFFFFFF, $l1, $l44);
namespace\__storeI64($l78 + 8, (namespace\__loadI64($l39 + 1192)));
namespace\__storeI64($l78, (namespace\__loadI64($l39 + 1184)));
namespace\__storeI64($l77, (namespace\__loadI64($l39 + 1168)));
namespace\__storeI64($l77 + 8, (namespace\__loadI64($l39 + 1176)));
namespace\__storeI64($l76, (namespace\__loadI64($l39 + 1152)));
namespace\__storeI64($l76 + 8, (namespace\__loadI64($l39 + 1160)));
namespace\__storeI64($l75, (namespace\__loadI64($l39 + 1136)));
namespace\__storeI64($l75 + 8, (namespace\__loadI64($l39 + 1144)));
namespace\__storeI328($l39 + 9271, 1);
$l21 = (F140::run($l1, ($l39 + 6192) & 0xFFFFFFFF));
B2964:
if ((((63 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2904; }
$l40 = (namespace\f281($l34, 80, 1593827985));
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
B2904:
namespace\__storeI32($l39 + 1388, $l21);
B2783:
if (((($l46 & 1) === 0))) { goto B3035; }
$l41 = (namespace\__loadI64($l39 + 1388));
$l40 = (namespace\f74($l38, 12, 2186586251));
namespace\__storeI64($l40 + 4, $l41);
namespace\__storeI32($l40, $l99);
B3035:
if (($l48)) { goto B3045; }
if (($l98)) { goto B3045; }
if (((($l112 & 255) === 0))) { goto B3045; }
if (((namespace\__loadI3216U($l39 + 1404)) & 65535)) { goto B3045; }
if ((((namespace\__loadI64($l39 + 1344)) !== 0))) { goto B3045; }
$l40 = (namespace\__loadI32($l39 + 1396));
if ((($l40 === 4294967295))) { goto B3058; }
$t844 = namespace\__loadI64($l1 + 3088);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t844 ^ \PHP_INT_MIN)))) { goto B3058; }
$l40 = ((namespace\__loadI32($l64)) + ((($l40 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l40 + 648) & 0xFFFFFFFF))))) { goto B3045; }
if ((((namespace\__loadI64((($l40 + 248) & 0xFFFFFFFF))) !== 0))) { goto B3045; }
B3058:
namespace\__storeI328($l39 + 1407, (namespace\__loadI328U($l39 + 1407)) | 4);
B3045:
if (((($l37 & 1) === 0))) { goto B3078; }
$l41 = (F148::run(($l39 + 1304) & 0xFFFFFFFF, $l64));
$l50 = (namespace\__loadI64($l1 + 3088));
if ((!(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2781; }
$l40 = (namespace\__loadI32($l1 + 3080));
if ((((namespace\__loadI64($l1 + 3096)) !== 0))) { goto B3089; }
namespace\__store24($l39 + 6192, 0, $l50, $l40);
namespace\f149(($l39 + 6192) & 0xFFFFFFFF, $l50, $l50, 2186586251);
$l40 = (namespace\__loadI32($l39 + 6192));
$l50 = (namespace\__loadI64($l39 + 6200));
namespace\__store24($l1 + 3080, (namespace\__loadI64($l39 + 6208)), $l50, $l40);
B3089:
$l44 = namespace\__mul32((($l41 & 0xFFFFFFFF)), 696);
namespace\__storeI32((((($l40 + $l44) & 0xFFFFFFFF) + 668) & 0xFFFFFFFF), $l97);
namespace\__storeI6432((((((namespace\__loadI32($l64)) + $l44) & 0xFFFFFFFF) + 672) & 0xFFFFFFFF), $l49);
B3078:
namespace\__storeI328($l39 + 1406, 11);
$l40 = ($l39 + 1304) & 0xFFFFFFFF;
if ((($l113 !== 1))) { goto B2780; }
if (($addr = $l39 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l87 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l91 > $l87))) { goto B2780; }
if ((($l87 != $l87))) { goto B2780; }
if ((($l91 != $l87))) { goto B2737; }
$l87 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
goto B2737;
B2782:
namespace\f48(796913992, 49);
namespace\__trap();
B2781:
namespace\f48(1093293125, 1565);
namespace\__trap();
B2780:
$l87 = $l91;
B2737:
namespace\f114(($l39 + 2128) & 0xFFFFFFFF, $l40);
continue 1;
}
}
}
