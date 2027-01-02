<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F982 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0.0;
$l19 = ($__bloodpdfEngineG0 - 4096) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
$l21 = 0;
$l22 = $l9 & 1;
if (($l22)) { goto B72; }
$l20 = 0;
$l21 = 0;
$l23 = (namespace\__loadI64($l0 + 736));
if ((($l23 === 0))) { goto B72; }
$l20 = ((($l23 ^ \PHP_INT_MIN) < (2048 ^ \PHP_INT_MIN))) ? $l23 : 2048;
$l21 = ((F265::run($l20, 24, 1856675299)) & 0xFFFFFFFF);
$l24 = $l21;
$l23 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI32($l24, 4294967295);
namespace\__storeI64((($l24 + 8) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l24 + 16) & 0xFFFFFFFF), 0);
$l24 = ($l24 + 24) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
if (((((int)(($l23 === 0))) === 0))) { continue 1; }
break;
}
B72:
namespace\__zero24($l19 + 680);
$l25 = ($l2 + 8) & 0xFFFFFFFF;
$l26 = ($l13 + 1) & 0xFFFFFFFF;
$l27 = ($l0 + 2496) & 0xFFFFFFFF;
$l28 = ((($l19 + 632) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l29 = (namespace\__loadI32($l17));
$l30 = (namespace\__loadI64($l17 + 8));
$l31 = (namespace\__loadI32($l16));
$l32 = ((($l19 + 552) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l33 = (namespace\__loadI32($l18));
$l34 = (namespace\__loadI64($l18 + 8));
$l35 = (namespace\__loadI64($l16 + 8));
$l36 = ($l0 + 4696) & 0xFFFFFFFF;
$l37 = ($l0 + 1584) & 0xFFFFFFFF;
$l38 = ($l0 + 1712) & 0xFFFFFFFF;
$l39 = 0;
$l40 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l25 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l18;
if ((($l3 === $l39))) { goto B132; }
$l18 = ($l24 + 40) & 0xFFFFFFFF;
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l42 = (namespace\__loadI64($l24));
if ((($l42 === 0))) { continue 1; }
break;
}
if ((((($l9 & $l41) & 1) === 0))) { goto B146; }
if (((((int)(($l20 === 0))) === 0))) { goto B131; }
goto B130;
B146:
$l43 = 0;
$l23 = 0;
if (($l22)) { goto B129; }
$l44 = 0;
$l45 = 0;
$l46 = 0;
if (((($l42 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { goto B128; }
if (((((int)(((namespace\__loadI64($l36)) === 0))) === 0))) { goto B162; }
$l43 = 0;
goto B129;
B162:
$l45 = 1;
if (((((int)(($l35 === 0))) === 0))) { goto B170; }
$l43 = 0;
$l44 = 0;
$l46 = 0;
goto B128;
B170:
$l43 = ((namespace\f266($l35, 4, 1856675299)) & 0xFFFFFFFF);
$l46 = ((namespace\f266($l35, 8, 1856675299)) & 0xFFFFFFFF);
$l44 = $l35;
goto B128;
B132:
if ((($l20 === 0))) { goto B130; }
B131:
namespace\f80($l21);
B130:
$l47 = (namespace\__loadI64($l19 + 688));
if ((($l47 === 0))) { goto B192; }
$l48 = (namespace\__loadI32($l19 + 680));
$l2 = $l48;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 !== $l47))) { goto B205; }
$l49 = (namespace\__loadI64($l0 + 2432));
$l4 = (namespace\__loadI32($l17));
$l50 = (namespace\__loadI64($l17 + 8));
$l35 = (namespace\__loadI64($l16 + 8));
$l51 = ((namespace\__loadI64($l0 + 736)) & 0xFFFFFFFF);
$l52 = $l9 & 1;
$l53 = 0;
goto B204;
B205:
$l24 = ($l48 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI32($l19 + 544, (namespace\__loadI32($l24 + 16)));
namespace\__storeI64($l19 + 536, (namespace\__loadI64($l24 + 8)));
namespace\__storeI64($l19 + 528, (namespace\__loadI64($l24)));
namespace\__storeI64($l19 + 496, (namespace\__loadI64($l24 + 22)));
namespace\__storeI64($l19 + 504, (namespace\__loadI64($l24 + 30)));
namespace\__storeI64($l19 + 512, (namespace\__loadI64($l24 + 38)));
namespace\__storeI3216($l19 + 520, (namespace\__loadI3216U($l24 + 46)));
$l54 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l52 = (namespace\__loadI3216U($l24 + 20));
$l18 = $l52 & 65535;
$l24 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l23 === 0))) === 0))) { goto B244; }
$l23 = 0;
goto B203;
B244:
if ((((namespace\__loadI3216U((($l24 + 20) & 0xFFFFFFFF))) <= $l18))) { goto B203; }
namespace\__copy($__bloodpdfEngineM, ($l24 + 48) & 0xFFFFFFFF, $l24, 48);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l24 = ($l24 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
B204:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 !== $l47))) { goto B268; }
$l31 = (namespace\__loadI32($l16));
$l22 = $l8 & 1;
$l55 = 0;
goto B267;
B268:
$l24 = 0;
$l18 = ((namespace\__loadI32($l19 + 680)) + (namespace\__mul32((($l53 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l18));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B278; }
$l24 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B278:
if ((($l24 < $l51))) { goto B266; }
namespace\f48(928337649, 1123);
namespace\__trap();
B267:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l55 === $l47))) { goto B306; }
$l18 = 0;
$l24 = ((namespace\__loadI32($l19 + 680)) + (namespace\__mul32((($l55 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l56 = (namespace\__loadI32($l24));
if ((!(($l56 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)))) { goto B310; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l56 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B310:
if ((($l18 < $l51))) { goto B305; }
namespace\f48(928337649, 1316);
namespace\__trap();
B306:
if (((((int)(((namespace\__loadI64($l19 + 696)) === 0))) === 0))) { goto B191; }
goto B190;
B305:
$t61 = namespace\__loadI6416U($l24 + 20);
$l48 = (namespace\__loadI32($l24 + 4));
$l54 = $l48;
$l23 = (\is_int($v64 = $t61 + $l54) ? $v64 : namespace\__add64($t61, $l54));
$l57 = ((($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l23 : $l35;
$l23 = (namespace\__loadI64($l24 + 40));
$l58 = (namespace\__loadI64($l24 + 32));
$l59 = ((namespace\__loadI32($l0 + 728)) + ((($l18 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l19 + 464) & 0xFFFFFFFF, $l59, $l6);
$t66 = namespace\__loadF64($l59 + 2768);
$t67 = namespace\__loadI328U((($l59 + 2780) & 0xFFFFFFFF));
$t68 = F976::run($t66, $t67);
$t69 = namespace\__loadF64($l59 + 2736);
$t70 = namespace\__loadI328U((($l59 + 2748) & 0xFFFFFFFF));
$t71 = F976::run($t69, $t70);
$l60 = $t68 + $t71;
$l24 = 0;
$l11 = 0.0;
if (($l22)) { goto B354; }
$l61 = 0.0;
$l62 = $l60;
goto B353;
B354:
$l61 = $l60 * (0.5);
if (((namespace\__loadI328U($l12)))) { goto B362; }
$l62 = $l61;
goto B353;
B362:
$l23 = (\is_int($v64 = $l58 + $l23) ? $v64 : namespace\__add64($l58, $l23));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B369; }
namespace\f45(928337649, 1358);
namespace\__trap();
B369:
$l63 = (namespace\__loadI64($l12 + 64));
$l64 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
if ((($l64 === 0))) { goto B294; }
$l65 = (namespace\__loadI64($l12 + 56));
$l23 = ((($l23 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN))) ? $l23 : $l65;
$l53 = ((($l23 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? $l58 : $l23;
$l66 = 0.0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l23))) { goto B390; }
if (((($l63 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B395; }
namespace\f20(($l19 + 112) & 0xFFFFFFFF, $l23, 0, $l64, 0);
if (((((int)(((namespace\__loadI64($l19 + 120)) === 0))) === 0))) { goto B295; }
$l68 = (namespace\__loadI64($l19 + 112));
$l65 = (\is_int($v64 = $l68 + $l54) ? $v64 : namespace\__add64($l68, $l54));
if (((($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B296; }
$t85 = namespace\__loadI64($l12 + 40);
if ((!(($l65 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN)))) { goto B297; }
$l62 = (F981::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l66 > $l62))) { goto B395; }
if ((($l62 != $l62))) { goto B395; }
if ((($l66 == $l62))) { goto B417; }
$l66 = $l62;
goto B395;
B417:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B395:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((($l63 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 96) & 0xFFFFFFFF, $l58, 0, $l64, 0);
if (((((int)(((namespace\__loadI64($l19 + 104)) === 0))) === 0))) { goto B298; }
$l68 = (namespace\__loadI64($l19 + 96));
$l65 = (\is_int($v64 = $l68 + $l57) ? $v64 : namespace\__add64($l68, $l57));
if (((($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B299; }
$t97 = namespace\__loadI64($l12 + 40);
if ((!(($l65 ^ \PHP_INT_MIN) < ($t97 ^ \PHP_INT_MIN)))) { goto B300; }
$l58 = $l23;
$l62 = (F981::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l65 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l67 > $l62))) { continue 1; }
$l58 = $l23;
if ((($l62 != $l62))) { continue 1; }
$l67 = (($l67 == $l62)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1]) : $l62;
$l58 = $l23;
continue 1;
B390:
break;
}
$l62 = ($l67 + $l66) * (0.5);
$l24 = 1;
B353:
$l66 = (namespace\__loadF64($l19 + 472));
$l67 = (namespace\__loadF64($l19 + 488));
if ((!namespace\__ltu64(((\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1))), $l57))) { goto B464; }
$l23 = (\is_int($v64 = $l57 - $l54) ? $v64 : namespace\__sub64($l57, $l54));
$l63 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
if (((($l23 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B301; }
$l11 = $l7 * (namespace\__u64tof($l63));
B464:
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
$l69 = $l62 + ($l67 + $l66);
if (((($l9 & 1) === 0))) { goto B476; }
if ((((namespace\__loadI328U($l59 + 1488)) === 2))) { continue 1; }
namespace\f562(($l19 + 32) & 0xFFFFFFFF, ($l59 + 1472) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l19 + 32)) !== 1))) { goto B484; }
$l23 = (namespace\__loadI64($l19 + 40));
goto B483;
B484:
F1691::run(($l19 + 16) & 0xFFFFFFFF, $l27, $l56);
if ((((namespace\__loadI64($l19 + 16)) !== 0))) { continue 1; }
F1692::run($l19, $l27, $l56, 1247936);
if ((((namespace\__loadI64($l19)) !== 1))) { continue 1; }
$l23 = (namespace\__loadI64($l19 + 8));
B483:
$l62 = \unpack('e', \pack('q', $l23))[1];
$l62 = (((namespace\__loadI328U($l59 + 3061))) ? $l62 : ($l69 + $l62)) - $l11;
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B504; }
if ((($l62 != (0.0)))) { goto B503; }
B504:
$l62 = 0.0;
B503:
$l23 = (\is_int($v64 = $l57 - $l54) ? $v64 : namespace\__sub64($l57, $l54));
if (((($l57 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B516; }
if (((((int)(($l23 === 0))) === 0))) { goto B515; }
continue 1;
B516:
namespace\f45(928337649, 1531);
namespace\__trap();
B515:
$l63 = ((($l54 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN))) ? $l57 : $l54;
$l62 = namespace\__fdiv($l62, (namespace\__u64tof($l23)));
$l2 = (namespace\__loadI32($l14));
$l48 = (namespace\__loadI32($l15));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = (namespace\__loadI64($l14 + 8));
$l65 = ((($l23 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))) ? $l54 : $l23;
$l18 = ($l54 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l53 = (namespace\__loadI64($l15 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l54))) { continue 3; }
if ((($l65 === $l54))) { goto B302; }
$l23 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
if (((namespace\__loadI328U((($l2 + $l24) & 0xFFFFFFFF))))) { goto B550; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B475; }
if ((((namespace\__loadI328U((($l48 + $l24) & 0xFFFFFFFF))) === 0))) { goto B549; }
B550:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l54 = $l23;
continue 1;
B549:
break;
}
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B567; }
namespace\__store24($l19 + 728, 0, $l53, $l48);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l53, $l53, 1856675299);
$l48 = (namespace\__loadI32($l19 + 728));
$l54 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l15, (namespace\__loadI64($l19 + 744)), $l54, $l48);
B567:
$l24 = ($l48 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l62);
namespace\__storeI64($l24, 1);
$l54 = $l23;
continue 1;
}
B476:
F1693::run(($l19 + 728) & 0xFFFFFFFF, $l0, $l1, $l56, $l13, 1);
$t139 = namespace\__loadF64($l19 + 728);
$l62 = ($l24) ? ($l60 - $l62) : $l61;
$l70 = ($t139 - $l62) - $l11;
if (((((int)(($l70 >= (0.0)))) === 0))) { goto B595; }
if ((($l70 != (0.0)))) { goto B594; }
B595:
$l70 = 0.0;
B594:
$l10 = $l70;
$l62 = ((namespace\__loadF64($l19 + 736)) - $l62) - $l11;
if ((($l70 > $l62))) { goto B607; }
$l10 = $l70;
if ((($l62 != $l62))) { goto B607; }
if ((($l70 == $l62))) { goto B615; }
$l10 = $l62;
goto B607;
B615:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B607:
$l53 = ((($l54 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? $l50 : $l54;
$l8 = (int)((($l54 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)));
$l63 = ($l8) ? $l57 : $l54;
$l71 = (namespace\__loadI64($l14 + 8));
$l65 = ((($l54 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN))) ? $l71 : $l54;
$l72 = (namespace\__loadI32($l15));
$l68 = (namespace\__loadI64($l15 + 8));
$l52 = (namespace\__loadI32($l14));
$l58 = 0;
$l73 = 0.0;
$l24 = ($l48 << (3 & 31)) & 0xFFFFFFFF;
$l74 = ($l31 + $l24) & 0xFFFFFFFF;
$l18 = $l74;
$l75 = ($l4 + $l24) & 0xFFFFFFFF;
$l2 = $l75;
$l76 = ($l48 << (4 & 31)) & 0xFFFFFFFF;
$l24 = $l76;
$l23 = $l54;
$l77 = 0.0;
$l64 = 0;
$l78 = 0.0;
$l61 = 0.0;
$l67 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l23))) { goto B671; }
if ((($l53 === $l23))) { goto B670; }
if ((($l65 === $l23))) { goto B669; }
$l66 = (namespace\__loadF64($l18));
$l60 = (namespace\__loadF64($l2));
$l48 = ($l52 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l48)) !== 1))) { goto B682; }
$t157 = namespace\__loadF64((($l48 + 8) & 0xFFFFFFFF));
$l62 = $l6 * (namespace\__fdiv($t157, (100.0)));
if ((($l66 > $l62))) { goto B653; }
if ((($l62 != $l62))) { goto B653; }
if ((($l66 != $l62))) { goto B652; }
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
goto B652;
B682:
if (((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B698; }
namespace\f48(928337649, 1646);
namespace\__trap();
B698:
$l48 = ($l72 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l48)) === 1))) { goto B654; }
$l77 = $l77 + $l60;
$l64 = (\is_int($v64 = $l64 + 1) ? $v64 : namespace\__add64($l64, 1));
$l62 = $l60;
goto B652;
B671:
if (((((int)(($l70 > $l67))) === 0))) { goto B663; }
$l66 = $l70 - $l67;
if ((($l64 === 0))) { goto B664; }
$l24 = ($l52 + $l76) & 0xFFFFFFFF;
$l18 = ($l72 + $l76) & 0xFFFFFFFF;
$l60 = namespace\__fdiv($l66, (namespace\__u64tof($l64)));
$l48 = $l75;
$l2 = $l74;
$l23 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l23))) { goto B663; }
if ((($l65 === $l23))) { goto B668; }
if (((namespace\__loadI328U($l24)))) { goto B730; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B667; }
if (((namespace\__loadI328U($l18)))) { goto B730; }
$l62 = $l60;
if (((((int)(($l77 > (0.001)))) === 0))) { goto B740; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B666; }
$t175 = namespace\__loadF64($l48);
$l62 = $l66 * (namespace\__fdiv($t175, $l77));
B740:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B665; }
$t177 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l62 + $t177);
B730:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l48 = ($l48 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B670:
namespace\f48(928337649, 1623);
namespace\__trap();
B669:
namespace\f48(928337649, 1628);
namespace\__trap();
B668:
namespace\f48(928337649, 1710);
namespace\__trap();
B667:
namespace\f48(928337649, 1714);
namespace\__trap();
B666:
namespace\f48(928337649, 1725);
namespace\__trap();
B665:
namespace\f48(928337649, 1738);
namespace\__trap();
B664:
if ((($l58 === 0))) { goto B782; }
$l24 = ($l52 + $l76) & 0xFFFFFFFF;
$l18 = ($l72 + $l76) & 0xFFFFFFFF;
$l79 = namespace\__fdiv($l66, (namespace\__u64tof($l58)));
$l2 = $l74;
$l23 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l23))) { goto B663; }
if ((($l65 === $l23))) { goto B781; }
if (((namespace\__loadI328U($l24)))) { goto B796; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B780; }
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B796; }
$l62 = (namespace\__loadF64($l2));
$l60 = $l79;
if (((((int)(($l73 > (0.001)))) === 0))) { goto B808; }
$l67 = $l62;
$l60 = (namespace\__loadF64((($l18 + 8) & 0xFFFFFFFF)));
if ((($l62 > $l60))) { goto B812; }
$l67 = $l62;
if ((($l60 != $l60))) { goto B812; }
if ((($l62 == $l60))) { goto B820; }
$l67 = $l60;
goto B812;
B820:
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1];
B812:
$l60 = $l66 * (namespace\__fdiv($l67, $l73));
B808:
namespace\__storeF64($l2, $l60 + $l62);
B796:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B782:
if (($l8)) { goto B779; }
goto B662;
B781:
namespace\f48(928337649, 1752);
namespace\__trap();
B780:
namespace\f48(928337649, 1757);
namespace\__trap();
B779:
$l23 = (\is_int($v64 = $l57 - $l54) ? $v64 : namespace\__sub64($l57, $l54));
$l62 = namespace\__fdiv($l66, (namespace\__u64tof($l23)));
$l24 = $l74;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B663; }
$t194 = namespace\__loadF64($l24);
namespace\__storeF64($l24, $l62 + $t194);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
B663:
if (((((int)(($l10 > $l61))) === 0))) { goto B662; }
$l66 = $l10 - $l61;
if ((($l64 === 0))) { goto B866; }
$l24 = ($l52 + $l76) & 0xFFFFFFFF;
$l18 = ($l72 + $l76) & 0xFFFFFFFF;
$l60 = namespace\__fdiv($l66, (namespace\__u64tof($l64)));
$l2 = $l75;
$l23 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l23))) { goto B662; }
if ((($l65 === $l23))) { goto B655; }
if (((namespace\__loadI328U($l24)))) { goto B880; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B656; }
if (((namespace\__loadI328U($l18)))) { goto B880; }
$l62 = $l60;
if (((((int)(($l77 > (0.001)))) === 0))) { goto B890; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B657; }
$t206 = namespace\__loadF64($l2);
$l62 = $l66 * (namespace\__fdiv($t206, $l77));
B890:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B658; }
$t208 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l62 + $t208);
B880:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B866:
if ((($l58 === 0))) { goto B662; }
$l24 = ($l52 + $l76) & 0xFFFFFFFF;
$l18 = ($l72 + $l76) & 0xFFFFFFFF;
$l67 = namespace\__fdiv($l66, (namespace\__u64tof($l58)));
$l2 = $l75;
$l23 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l23))) { goto B662; }
if ((($l65 === $l23))) { goto B659; }
if (((namespace\__loadI328U($l24)))) { goto B923; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B660; }
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B923; }
$l62 = $l67;
if (((((int)(($l73 > (0.001)))) === 0))) { goto B933; }
$l60 = (namespace\__loadF64($l74));
$l62 = (namespace\__loadF64((($l18 + 8) & 0xFFFFFFFF)));
if ((($l60 > $l62))) { goto B936; }
if ((($l62 != $l62))) { goto B936; }
if ((($l60 == $l62))) { goto B945; }
$l60 = $l62;
goto B936;
B945:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1];
B936:
$l62 = $l66 * (namespace\__fdiv($l60, $l73));
B933:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B661; }
$t224 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l62 + $t224);
B923:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l74 = ($l74 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B662:
if ((((namespace\__loadI328U($l59 + 1488)) === 2))) { continue 2; }
namespace\f562(($l19 + 80) & 0xFFFFFFFF, ($l59 + 1472) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l19 + 80)) !== 1))) { goto B973; }
$l23 = (namespace\__loadI64($l19 + 88));
goto B972;
B973:
F1691::run(($l19 + 64) & 0xFFFFFFFF, $l27, $l56);
if ((((namespace\__loadI64($l19 + 64)) !== 0))) { continue 2; }
F1692::run(($l19 + 48) & 0xFFFFFFFF, $l27, $l56, 1247936);
if ((((namespace\__loadI64($l19 + 48)) !== 1))) { continue 2; }
$l23 = (namespace\__loadI64($l19 + 56));
B972:
$l62 = \unpack('e', \pack('q', $l23))[1];
$l62 = (((namespace\__loadI328U($l59 + 3061))) ? $l62 : ($l69 + $l62)) - $l11;
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B993; }
if ((($l62 != (0.0)))) { goto B992; }
B993:
$l62 = 0.0;
B992:
if (((((int)(($l62 > ($l78 + (0.001))))) === 0))) { continue 2; }
$l60 = $l62 - $l78;
if ((($l64 === 0))) { goto B1011; }
$l24 = ($l52 + $l76) & 0xFFFFFFFF;
$l18 = ($l72 + $l76) & 0xFFFFFFFF;
$l66 = namespace\__fdiv($l60, (namespace\__u64tof($l64)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l54))) { continue 3; }
if ((($l65 === $l54))) { goto B1007; }
if (((namespace\__loadI328U($l24)))) { goto B1023; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1008; }
if (((namespace\__loadI328U($l18)))) { goto B1023; }
$l62 = $l66;
if (((((int)(($l77 > (0.001)))) === 0))) { goto B1033; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1009; }
$t249 = namespace\__loadF64($l75);
$l62 = $l60 * (namespace\__fdiv($t249, $l77));
B1033:
if ((!(($l54 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1010; }
$t251 = namespace\__loadF64($l75);
namespace\__storeF64($l75, $l62 + $t251);
B1023:
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l75 = ($l75 + 8) & 0xFFFFFFFF;
continue 1;
}
B1011:
if ((($l58 === 0))) { continue 2; }
$l66 = namespace\__fdiv($l60, (namespace\__u64tof($l58)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l65 = ((($l71 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))) ? $l54 : $l71;
$l18 = ($l54 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l54))) { continue 4; }
if ((($l65 === $l54))) { goto B1064; }
$l23 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
if (((namespace\__loadI328U((($l52 + $l24) & 0xFFFFFFFF))))) { goto B1074; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1073; }
$l2 = ($l72 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2)) === 1))) { goto B1065; }
B1074:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l54 = $l23;
continue 1;
B1073:
break;
}
namespace\f48(928337649, 2045);
namespace\__trap();
B1065:
$l62 = (namespace\__loadF64($l2 + 8));
$l67 = $l66;
if (((((int)(($l73 > (0.001)))) === 0))) { goto B1061; }
$l67 = (namespace\__loadF64((($l31 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l67 > $l62))) { goto B1063; }
if ((($l62 != $l62))) { goto B1063; }
$l61 = $l62;
if ((($l67 != $l62))) { goto B1062; }
$l61 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
goto B1062;
B1064:
namespace\f48(928337649, 2040);
namespace\__trap();
B1063:
$l61 = $l67;
B1062:
$l67 = $l60 * (namespace\__fdiv($l61, $l73));
B1061:
$l62 = $l62 + $l67;
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B1120; }
namespace\__store24($l19 + 728, 0, $l68, $l72);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$l72 = (namespace\__loadI32($l19 + 728));
$l54 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l15, (namespace\__loadI64($l19 + 744)), $l54, $l72);
B1120:
$l24 = ($l72 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l62);
namespace\__storeI64($l24, 1);
$l68 = (namespace\__loadI64($l15 + 8));
$l71 = (namespace\__loadI64($l14 + 8));
$l54 = $l23;
continue 1;
}
B1010:
namespace\f48(928337649, 2026);
namespace\__trap();
B1009:
namespace\f48(928337649, 2013);
namespace\__trap();
B1008:
namespace\f48(928337649, 2002);
namespace\__trap();
B1007:
namespace\f48(928337649, 1998);
namespace\__trap();
B661:
namespace\f48(928337649, 1909);
namespace\__trap();
B660:
namespace\f48(928337649, 1881);
namespace\__trap();
B659:
namespace\f48(928337649, 1876);
namespace\__trap();
B658:
namespace\f48(928337649, 1862);
namespace\__trap();
B657:
namespace\f48(928337649, 1849);
namespace\__trap();
B656:
namespace\f48(928337649, 1838);
namespace\__trap();
B655:
namespace\f48(928337649, 1834);
namespace\__trap();
B654:
$l62 = $l66;
$l79 = (namespace\__loadF64((($l48 + 8) & 0xFFFFFFFF)));
if ((($l66 > $l79))) { goto B1184; }
$l62 = $l66;
if ((($l79 != $l79))) { goto B1184; }
if ((($l66 == $l79))) { goto B1192; }
$l62 = $l79;
goto B1184;
B1192:
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l79))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B1184:
$l58 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
$l73 = $l73 + $l62;
goto B652;
B653:
$l62 = $l66;
B652:
$l67 = $l67 + $l66;
$l61 = $l61 + $l60;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l78 = $l78 + $l62;
continue 1;
}
B475:
break;
}
namespace\f48(928337649, 1552);
namespace\__trap();
B302:
namespace\f48(928337649, 1548);
namespace\__trap();
B301:
namespace\f45(928337649, 1459);
namespace\__trap();
B300:
namespace\f48(928337649, 1403);
namespace\__trap();
B299:
namespace\f45(928337649, 1407);
namespace\__trap();
B298:
namespace\f45(928337649, 1408);
namespace\__trap();
B297:
namespace\f48(928337649, 1385);
namespace\__trap();
B296:
namespace\f45(928337649, 1389);
namespace\__trap();
B295:
namespace\f45(928337649, 1390);
namespace\__trap();
B294:
namespace\f45(928337649, 1365);
namespace\__trap();
B266:
$t277 = namespace\__loadI6416U($l18 + 20);
$l23 = (namespace\__loadI6432U($l18 + 4));
$l54 = (\is_int($v64 = $t277 + $l23) ? $v64 : namespace\__add64($t277, $l23));
$l54 = ((($l54 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l54 : $l35;
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1));
$l24 = ((namespace\__loadI32($l0 + 728)) + ((($l24 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t281 = (namespace\__loadI328U((($l24 + 1488) & 0xFFFFFFFF)));
if ($t281 === 0) { goto B1255; } elseif ($t281 === 1) { continue 1; } elseif ($t281 === 2) { goto B1256; } else { continue 1; }
B1256:
$l66 = (namespace\__loadF64($l24 + 1480));
if ((($l66 > (0.0)))) { goto B1254; }
continue 1;
B1255:
F1691::run(($l19 + 128) & 0xFFFFFFFF, $l27, $l2);
if ((((namespace\__loadI64($l19 + 128)) !== 1))) { continue 1; }
$l66 = (namespace\__loadF64($l19 + 136));
B1254:
if (($l52)) { goto B1278; }
$l63 = ((($l23 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))) ? $l54 : $l23;
$l57 = (namespace\__loadI64($l14 + 8));
$l65 = ((($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN))) ? $l57 : $l23;
$l48 = (namespace\__loadI32($l14));
$l68 = 0;
$l60 = 0.0;
$l54 = $l23;
$l62 = 0.0;
goto B1277;
B1278:
$l65 = (\is_int($v64 = $l54 - $l23) ? $v64 : namespace\__sub64($l54, $l23));
if (((($l54 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B1276; }
if ((($l65 === 0))) { continue 1; }
$l63 = ((($l23 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))) ? $l54 : $l23;
$l62 = namespace\__fdiv($l66, (namespace\__u64tof($l65)));
$l48 = (namespace\__loadI32($l15));
$l2 = (namespace\__loadI32($l14));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l68 = (namespace\__loadI64($l14 + 8));
$l65 = ((($l68 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l68;
$l18 = ($l23 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l57 = (namespace\__loadI64($l15 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l23))) { continue 3; }
if ((($l65 === $l23))) { goto B263; }
$l54 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((namespace\__loadI328U((($l2 + $l24) & 0xFFFFFFFF))))) { goto B1321; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B262; }
if ((((namespace\__loadI328U((($l48 + $l24) & 0xFFFFFFFF))) === 0))) { goto B1320; }
B1321:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = $l54;
continue 1;
B1320:
break;
}
if ((((namespace\__loadI64($l14 + 16)) !== 0))) { goto B1338; }
namespace\__store24($l19 + 728, 0, $l68, $l2);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$l2 = (namespace\__loadI32($l19 + 728));
$l23 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l14, (namespace\__loadI64($l19 + 744)), $l23, $l2);
B1338:
$l24 = ($l2 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l62);
namespace\__storeI64($l24, 1);
$l23 = $l54;
continue 1;
}
B1277:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l54 & 0xFFFFFFFF);
$l24 = ($l48 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l54))) { goto B1364; }
if ((($l65 === $l54))) { goto B261; }
if ((((namespace\__loadI328U($l24)) !== 1))) { goto B1375; }
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t312 = namespace\__loadF64((($l24 + 8) & 0xFFFFFFFF));
$l62 = $l62 + $t312;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
continue 1;
B1375:
break;
}
if ((!(($l54 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B1388; }
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$t314 = namespace\__loadF64((($l4 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l60 = $l60 + $t314;
continue 1;
B1388:
break;
}
namespace\f48(928337649, 1227);
namespace\__trap();
B1364:
if (((((int)(($l66 > ($l62 + (0.001))))) === 0))) { continue 1; }
if ((($l68 === 0))) { continue 1; }
$l67 = $l66 - $l62;
$l66 = namespace\__fdiv($l67, (namespace\__u64tof($l68)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l65 = ((($l57 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l57;
$l24 = ($l23 & 0xFFFFFFFF);
$l18 = ($l24 + 4294967295) & 0xFFFFFFFF;
$l24 = ($l48 + (($l24 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l54 = $l23;
if ((($l63 === $l54))) { continue 3; }
if ((($l65 === $l54))) { goto B260; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l2 = (namespace\__loadI328U($l24));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
if (($l2)) { continue 1; }
break;
}
$l62 = $l66;
if (((((int)(($l60 > (0.001)))) === 0))) { goto B1431; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B259; }
$t323 = namespace\__loadF64((($l4 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l62 = $l67 * (namespace\__fdiv($t323, $l60));
B1431:
if ((((namespace\__loadI64($l14 + 16)) !== 0))) { goto B1439; }
namespace\__store24($l19 + 728, 0, $l57, $l48);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l57, $l57, 1856675299);
$l48 = (namespace\__loadI32($l19 + 728));
$l54 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l14, (namespace\__loadI64($l19 + 744)), $l54, $l48);
B1439:
$l24 = ($l48 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l62);
namespace\__storeI64($l24, 1);
$l57 = (namespace\__loadI64($l14 + 8));
continue 1;
}
B1276:
break;
}
namespace\f45(928337649, 1164);
namespace\__trap();
B263:
namespace\f48(928337649, 1181);
namespace\__trap();
B262:
namespace\f48(928337649, 1185);
namespace\__trap();
B261:
namespace\f48(928337649, 1209);
namespace\__trap();
B260:
namespace\f48(928337649, 1249);
namespace\__trap();
B259:
namespace\f48(928337649, 1260);
namespace\__trap();
B203:
$l24 = ($l48 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI32($l24 + 16, (namespace\__loadI32($l19 + 544)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l19 + 536)));
namespace\__storeI64($l24, (namespace\__loadI64($l19 + 528)));
namespace\__storeI3216($l24 + 20, $l52);
namespace\__storeI64($l24 + 22, (namespace\__loadI64($l19 + 496)));
namespace\__storeI64($l24 + 30, (namespace\__loadI64($l19 + 504)));
namespace\__storeI64($l24 + 38, (namespace\__loadI64($l19 + 512)));
namespace\__storeI3216($l24 + 46, (namespace\__loadI3216U($l19 + 520)));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l23 = $l54;
continue 1;
}
B192:
if ((((namespace\__loadI64($l19 + 696)) === 0))) { goto B190; }
B191:
namespace\f80((namespace\__loadI6432U($l19 + 680)));
B190:
$__bloodpdfEngineG0 = ($l19 + 4096) & 0xFFFFFFFF;
return;
B129:
$l44 = 0;
$l45 = 0;
$l46 = 0;
B128:
$l80 = ($l22) ? 1 : $l42;
$l41 = $l9 | $l41;
$l81 = (namespace\__loadI32((($l24 + 4294967288) & 0xFFFFFFFF)));
$l71 = $l42;
$l82 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l80))) { goto B1530; }
if ((($l42 === $l23))) { goto B1534; }
$l47 = (\is_int($v64 = $l40 + $l23) ? $v64 : namespace\__add64($l40, $l23));
if (((($l47 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1537; }
$l83 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l58 = (\is_int($v64 = $l42 - $l23) ? $v64 : namespace\__sub64($l42, $l23));
$l48 = ($l81 + (((($l23 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l48 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l64 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l65 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l65;
if ((($l23 === $l64))) { goto B1529; }
$l65 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (($addr = $l48) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l24 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l23 = $l2;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { continue 1; }
if (($addr = $l24 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l59 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l24 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l72 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24 + 22) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l74 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l53 = $l74 & 65535;
$l57 = ((($l58 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l58 : $l53;
if (($addr = $l24 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l75 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (((($l75 & 65535) === 1))) { goto B1587; }
$l56 = (namespace\__loadI32($l24 + 8));
$l51 = (namespace\__loadI3216U($l24 + 26));
$l76 = (namespace\__loadI328U($l24 + 24));
$l24 = (namespace\f69(($l19 + 680) & 0xFFFFFFFF, 48, 1856675299));
namespace\__storeI32($l24 + 4, $l2);
namespace\__storeI32($l24, $l18);
namespace\__storeI64($l24 + 40, $l57);
namespace\__storeI64($l24 + 32, $l47);
namespace\__storeI3216($l24 + 26, $l51);
namespace\__storeI328($l24 + 25, $l52);
namespace\__storeI328($l24 + 24, $l76);
namespace\__storeI3216($l24 + 22, $l74);
namespace\__storeI3216($l24 + 20, $l75);
namespace\__storeI32($l24 + 16, $l72);
namespace\__storeI32($l24 + 8, $l56);
namespace\__storeI32($l24 + 12, $l59);
continue 1;
B1587:
if (((($l52 & 1) === 0))) { goto B1617; }
if (($l22)) { continue 1; }
if ((($l72 === 0))) { goto B1616; }
$l50 = $l59;
if ((!(($l50 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B1625; }
$l54 = (\is_int($v64 = $l72 + $l50) ? $v64 : namespace\__add64($l72, $l50));
$l49 = ((($l54 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l54 : $l5;
$l68 = ((($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l49 : $l50;
$l60 = 0.0;
$l63 = $l50;
$l67 = 0.0;
$l66 = 0.0;
goto B1624;
B1625:
namespace\__fill($__bloodpdfEngineM, ($l19 + 632) & 0xFFFFFFFF, 0, 48);
goto B1615;
B1624:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l4 + (((($l63 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l54 = $l63;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l68 === $l54))) { goto B1651; }
$l63 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l24 = (namespace\__loadI32($l18));
if (((($l24 >= 0x80000000 ? $l24 - 0x100000000 : $l24) >= namespace\__s32(4294967295)))) { goto B1660; }
$l52 = $l24 & 1073741823;
F973::run(($l19 + 200) & 0xFFFFFFFF, $l0, $l52, (int)((($l24 & 1073741824) === 0)));
$l55 = (namespace\__loadI64($l19 + 200));
if (((($l55 & 255) !== 1))) { goto B1659; }
$l54 = (($l55 >> 32) & 4294967295);
$t369 = namespace\__loadI64($l0 + 736);
if (((($l54 ^ \PHP_INT_MIN) < ($t369 ^ \PHP_INT_MIN)))) { goto B1671; }
namespace\f48(49552460, 55);
namespace\__trap();
B1671:
$l24 = ((namespace\__loadI32($l0 + 728)) + (namespace\__mul32((($l54 & 0xFFFFFFFF)), 3152))) & 0xFFFFFFFF;
$t372 = namespace\__loadI32($l24 + 2168);
$l54 = (namespace\__loadI64($l24 + 2176));
F913::run(($l19 + 176) & 0xFFFFFFFF, $l0, $l24, (($l54 === 0)) ? 1299584 : $t372, $l54, $l52);
namespace\__storeI64($l19 + 4040, (namespace\__loadI64($l19 + 192)));
namespace\__storeI64($l19 + 4032, (namespace\__loadI64($l19 + 184)));
namespace\__storeI64($l19 + 4024, (namespace\__loadI64($l19 + 176)));
F1690::run(($l19 + 3976) & 0xFFFFFFFF, $l1, $l24, ($l19 + 4024) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 4040)) < 1))) { goto B1692; }
namespace\f64(($l19 + 4024) & 0xFFFFFFFF);
B1692:
$l62 = (namespace\__loadF64($l19 + 3976));
if ((($l66 > $l62))) { goto B1698; }
if ((($l62 != $l62))) { goto B1698; }
if ((($l66 == $l62))) { goto B1705; }
$l66 = $l62;
goto B1698;
B1705:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B1698:
$l62 = (namespace\__loadF64($l19 + 3984));
$l61 = $l60 + $l62;
$l24 = (F1269::run((namespace\__loadI328U($l24 + 3059)))) & 1;
$l60 = ($l24) ? $l61 : (0.0);
$l62 = ($l24) ? $l61 : $l62;
goto B1645;
B1660:
$t386 = namespace\__loadI64($l0 + 2648);
$l55 = $l24;
if ((!(($l55 ^ \PHP_INT_MIN) < ($t386 ^ \PHP_INT_MIN)))) { goto B1650; }
$t390 = ((namespace\__loadI328U((((namespace\__loadI32($l0 + 2640)) + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t390 === 0) { goto B1652; } elseif ($t390 === 1) { goto B1658; } else { goto B1659; }
B1659:
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 1;
B1658:
break;
}
F286::run(($l19 + 264) & 0xFFFFFFFF, $l27, $l24);
$l55 = (namespace\__loadI64($l19 + 264));
if (((($l55 & 255) === 1))) { goto B1647; }
if ((((namespace\__loadI64($l0 + 736)) === 0))) { goto B1649; }
$l18 = (namespace\__loadI32($l0 + 728));
goto B1646;
B1652:
$l18 = 0;
$t396 = namespace\__loadI64($l0 + 2432);
if ((!(($l55 ^ \PHP_INT_MIN) < ($t396 ^ \PHP_INT_MIN)))) { goto B1751; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1751:
$t400 = namespace\__loadI64($l0 + 736);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t400 ^ \PHP_INT_MIN)))) { goto B1648; }
$l52 = (namespace\__loadI32($l0 + 728));
F906::run(($l19 + 280) & 0xFFFFFFFF, $l27, $l24);
$l54 = (namespace\__loadI64($l19 + 296));
namespace\__storeI64($l19 + 4064, $l54);
$l55 = (namespace\__loadI64($l19 + 288));
namespace\__storeI64($l19 + 4056, $l55);
namespace\__storeI32($l19 + 4052, (namespace\__loadI32($l19 + 284)));
$l72 = (namespace\__loadI32($l19 + 280));
namespace\__storeI32($l19 + 4048, $l72);
$l52 = ($l52 + ((($l18 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((F1269::run((namespace\__loadI328U($l52 + 3059)))) & 1) === 0))) { goto B1780; }
if ((($l54 >= 1))) { goto B1779; }
goto B1777;
B1780:
$l18 = (int)(($l54 < -6917529027641081856));
$l55 = namespace\__add64((($l18) ? (((($l54 >> 56) & 255)) & 31) : $l55), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B1778; }
$t412 = ($l55 & 0xFFFFFFFF);
if ($t412 === 0) { goto B1795; } elseif ($t412 === 1) { goto B1794; } else { goto B1795; }
B1795:
if (((namespace\f21(($l18) ? (($l19 + 4048) & 0xFFFFFFFF) : $l72, 1054290, 2)))) { goto B1778; }
if ((($l54 >= 1))) { goto B1779; }
goto B1777;
B1794:
if (((namespace\f21(($l18) ? (($l19 + 4048) & 0xFFFFFFFF) : $l72, 1054279, 3)))) { goto B1778; }
if ((($l54 < 1))) { goto B1777; }
B1779:
namespace\f64(($l19 + 4048) & 0xFFFFFFFF);
goto B1777;
B1778:
$l72 = (F1295::run(($l19 + 4048) & 0xFFFFFFFF));
if ((($l54 < 1))) { goto B1817; }
namespace\f64(($l19 + 4048) & 0xFFFFFFFF);
B1817:
$l18 = 0;
if (((($l72 & 1) === 0))) { goto B1776; }
B1777:
$l18 = (int)(((namespace\__loadI328U($l52 + 3059)) !== 0));
B1776:
F977::run(($l19 + 3880) & 0xFFFFFFFF, $l0, $l1, $l24, $l26);
$l62 = (namespace\__loadF64($l19 + 3880));
if ((($l66 > $l62))) { goto B1830; }
if ((($l62 != $l62))) { goto B1830; }
if ((($l66 == $l62))) { goto B1837; }
$l66 = $l62;
goto B1830;
B1837:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B1830:
$l62 = (namespace\__loadF64($l19 + 3888));
$l61 = $l60 + $l62;
$l60 = ($l18) ? $l61 : (0.0);
$l62 = ($l18) ? $l61 : $l62;
goto B1645;
B1651:
$l62 = $l66;
if ((($l66 > $l67))) { goto B1853; }
$l62 = $l66;
if ((($l67 != $l67))) { goto B1853; }
if ((($l66 == $l67))) { goto B1859; }
$l62 = $l67;
goto B1853;
B1859:
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B1853:
namespace\__zero24($l28 + 8);
namespace\__storeI64($l28, 0);
namespace\__storeF64($l19 + 640, $l62);
namespace\__storeF64($l19 + 632, $l66);
goto B1615;
B1650:
namespace\f48(49552460, 109);
namespace\__trap();
B1649:
namespace\f48(49552460, 137);
namespace\__trap();
B1648:
namespace\f48(49552460, 187);
namespace\__trap();
B1647:
$l18 = 0;
$t431 = namespace\__loadI64($l0 + 2432);
$l55 = (($l55 >> 32) & 4294967295);
if ((!(($l55 ^ \PHP_INT_MIN) < ($t431 ^ \PHP_INT_MIN)))) { goto B1885; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (((($l55 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1885:
$t435 = namespace\__loadI64($l0 + 736);
if (((($l18 ^ \PHP_INT_MIN) < ($t435 ^ \PHP_INT_MIN)))) { goto B1894; }
namespace\f48(49552460, 127);
namespace\__trap();
B1894:
$l18 = ((namespace\__loadI32($l0 + 728)) + ((($l18 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
B1646:
namespace\__copy($__bloodpdfEngineM, ($l19 + 728) & 0xFFFFFFFF, $l18, 3152);
F130::run(($l19 + 728) & 0xFFFFFFFF);
$l18 = (namespace\__loadI328U($l19 + 3807));
F526::run(($l19 + 240) & 0xFFFFFFFF, $l27, $l24);
namespace\__storeI64($l19 + 720, (namespace\__loadI64($l19 + 256)));
namespace\__storeI64($l19 + 712, (namespace\__loadI64($l19 + 248)));
namespace\__storeI64($l19 + 704, (namespace\__loadI64($l19 + 240)));
F1694::run(($l19 + 216) & 0xFFFFFFFF, ($l19 + 704) & 0xFFFFFFFF, $l18, (int)(($l54 === $l50)), (int)(($l63 === $l49)));
$l54 = (namespace\__loadI64($l19 + 232));
$l55 = (namespace\__loadI64($l19 + 224));
$l24 = (namespace\__loadI32($l19 + 220));
$l18 = (namespace\__loadI32($l19 + 216));
if ((((namespace\__loadI64($l19 + 720)) < 1))) { goto B1924; }
namespace\f64(($l19 + 704) & 0xFFFFFFFF);
B1924:
namespace\__storeI64($l19 + 4088, $l54);
namespace\__storeI64($l19 + 4080, $l55);
namespace\__storeI32($l19 + 4076, $l24);
namespace\__storeI32($l19 + 4072, $l18);
F1617::run(($l19 + 3928) & 0xFFFFFFFF, $l1, ($l19 + 4072) & 0xFFFFFFFF, ($l19 + 728) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 4088)) < 1))) { goto B1935; }
namespace\f64(($l19 + 4072) & 0xFFFFFFFF);
B1935:
namespace\f888(($l19 + 728) & 0xFFFFFFFF);
$l62 = (namespace\__loadF64($l19 + 3928));
if ((($l66 > $l62))) { goto B1942; }
if ((($l62 != $l62))) { goto B1942; }
if ((($l66 == $l62))) { goto B1949; }
$l66 = $l62;
goto B1942;
B1949:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B1942:
$t454 = namespace\__loadF64($l19 + 3936);
$l62 = $l60 + $t454;
$l60 = $l62;
B1645:
if ((($l67 > $l62))) { continue 1; }
if ((($l62 != $l62))) { continue 1; }
$l67 = (($l67 == $l62)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1]) : $l62;
continue 1;
}
B1617:
$l52 = 0;
if (($addr = $l0 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l84 = $l18;
if ((!(($l84 ^ \PHP_INT_MIN) < ($t457 ^ \PHP_INT_MIN)))) { goto B1970; }
if (($addr = $l0 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1970:
if (($addr = $l0 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l85 = $l52;
if ((!(($l85 ^ \PHP_INT_MIN) < ($t461 ^ \PHP_INT_MIN)))) { goto B2008; }
if (($addr = $l0 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l52 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l19 + 600) & 0xFFFFFFFF, $l24, $l6);
if (($addr = $l24 + 2768) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t464 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t465 = namespace\__loadI328U((($l24 + 2780) & 0xFFFFFFFF));
$l79 = (F976::run($t464, $t465));
if (($addr = $l24 + 2736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t467 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t468 = namespace\__loadI328U((($l24 + 2748) & 0xFFFFFFFF));
$l77 = (F976::run($t467, $t468));
$l61 = $l79 + $l77;
$l78 = $l61 * (0.5);
$l74 = 0;
$l66 = $l61;
$l72 = 0;
$l59 = $l8 & 1;
if ((($l59 === 0))) { goto B2033; }
$l66 = $l78;
$l72 = 0;
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B2033; }
if ((!namespace\__ltu64(((\is_int($v64 = $l47 + $l57) ? $v64 : namespace\__add64($l47, $l57))), $l47))) { goto B2043; }
namespace\f45(928337649, 334);
namespace\__trap();
B2043:
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l55 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
if ((($l55 === 0))) { goto B1996; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l53 = namespace\__add64($l82, (((($l71 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l71 : $l53));
$l49 = ((($l54 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l54 : $l53;
$l66 = 0.0;
$l50 = $l47;
$l60 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l57 = ((($l49 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? $l50 : $l49;
$l54 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l57 === $l54))) { goto B2067; }
if (((($l63 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B2072; }
namespace\f20(($l19 + 448) & 0xFFFFFFFF, $l54, 0, $l55, 0);
if (($addr = $l19 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B2007; }
if (($addr = $l19 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l53 = (\is_int($v64 = $l68 + $l23) ? $v64 : namespace\__add64($l68, $l23));
if (((($l53 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2006; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l53 ^ \PHP_INT_MIN) < ($t483 ^ \PHP_INT_MIN)))) { goto B2005; }
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (F981::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l53 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l66 > $l62))) { goto B2072; }
if ((($l62 != $l62))) { goto B2072; }
if ((($l66 == $l62))) { goto B2098; }
$l66 = $l62;
goto B2072;
B2098:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B2072:
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 432) & 0xFFFFFFFF, $l50, 0, $l55, 0);
if (($addr = $l19 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B2004; }
if (($addr = $l19 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l53 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l57 = (\is_int($v64 = $l53 + $l23) ? $v64 : namespace\__add64($l53, $l23));
if (((($l57 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B2003; }
$l53 = (\is_int($v64 = $l57 + 1) ? $v64 : namespace\__add64($l57, 1));
if ((($l53 === 0))) { goto B2002; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t496 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l53 ^ \PHP_INT_MIN) < ($t496 ^ \PHP_INT_MIN)))) { goto B2001; }
$l50 = $l54;
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (F981::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l53 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l60 > $l62))) { continue 1; }
$l50 = $l54;
if ((($l62 != $l62))) { continue 1; }
$l60 = (($l60 == $l62)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1]) : $l62;
$l50 = $l54;
continue 1;
B2067:
break;
}
$l66 = ($l60 + $l66) * (0.5);
$l72 = 1;
B2033:
if (($addr = $l19 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t502 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t503 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $l66 + ($t502 + $t503);
$l60 = 0.0;
if (($addr = $l24 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 2))) { goto B2155; }
$l67 = 0.0;
goto B2154;
B2155:
namespace\f562(($l19 + 416) & 0xFFFFFFFF, ($l24 + 1520) & 0xFFFFFFFF, $l6);
$l67 = 0.0;
if (($addr = $l19 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B2154; }
$t508 = namespace\__loadI64($l19 + 424);
$l67 = \unpack('e', \pack('q', $t508))[1];
$l67 = ((namespace\__loadI328U($l24 + 3061))) ? $l67 : ($l62 + $l67);
$l74 = 1;
B2154:
$l75 = 0;
if (($addr = $l24 + 1560) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 2))) { goto B2176; }
namespace\f562(($l19 + 400) & 0xFFFFFFFF, ($l24 + 1544) & 0xFFFFFFFF, $l6);
if (($addr = $l19 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B2176; }
$t514 = namespace\__loadI64($l19 + 408);
$l60 = \unpack('e', \pack('q', $t514))[1];
$l60 = ((namespace\__loadI328U($l24 + 3061))) ? $l60 : ($l62 + $l60);
$l75 = 1;
B2176:
if ((($l22 === 0))) { goto B2192; }
$t517 = namespace\__loadI64($l14 + 8);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t517 ^ \PHP_INT_MIN)))) { goto B2000; }
$t519 = namespace\__loadI32($l14);
$l56 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($t519 + $l56) & 0xFFFFFFFF))))) { continue 1; }
$t522 = namespace\__loadI64($l15 + 8);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t522 ^ \PHP_INT_MIN)))) { goto B1999; }
if (((namespace\__loadI328U((((namespace\__loadI32($l15)) + $l56) & 0xFFFFFFFF))))) { continue 1; }
B2192:
if (($addr = $l24 + 1488) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 2))) { goto B1993; }
$l73 = (namespace\__loadF64($l24 + 1480));
if (((((int)(($l73 > (0.0)))) === 0))) { goto B1993; }
$l54 = (namespace\__loadI64($l14 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1998; }
$l56 = (namespace\__loadI32($l14));
$l51 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l56 + $l51) & 0xFFFFFFFF))))) { goto B1992; }
if (((((int)(((namespace\__loadI64($l14 + 16)) === 0))) === 0))) { goto B2229; }
namespace\__store24($l19 + 728, 0, $l54, $l56);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l54, $l54, 1856675299);
$l56 = (namespace\__loadI32($l19 + 728));
$l54 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l14, (namespace\__loadI64($l19 + 744)), $l54, $l56);
B2229:
$l56 = ($l56 + $l51) & 0xFFFFFFFF;
namespace\__storeF64($l56 + 8, $l73);
namespace\__storeI64($l56, 1);
if (((namespace\__loadI328U($l24 + 3061)))) { goto B1992; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B1997; }
$l56 = ($l33 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l73 = (namespace\__loadF64($l56));
if ((($l73 > $l62))) { goto B1995; }
if ((($l62 != $l62))) { goto B1995; }
$l70 = $l62;
if ((($l73 != $l62))) { goto B1994; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B1994;
B2008:
namespace\f48(928337649, 292);
namespace\__trap();
B2007:
namespace\f45(928337649, 366);
namespace\__trap();
B2006:
namespace\f45(928337649, 365);
namespace\__trap();
B2005:
namespace\f48(928337649, 361);
namespace\__trap();
B2004:
namespace\f45(928337649, 387);
namespace\__trap();
B2003:
namespace\f45(928337649, 386);
namespace\__trap();
B2002:
namespace\f45(928337649, 385);
namespace\__trap();
B2001:
namespace\f48(928337649, 381);
namespace\__trap();
B2000:
namespace\f48(928337649, 468);
namespace\__trap();
B1999:
namespace\f48(928337649, 472);
namespace\__trap();
B1998:
namespace\f48(928337649, 493);
namespace\__trap();
B1997:
namespace\f48(928337649, 515);
namespace\__trap();
B1996:
namespace\f45(928337649, 341);
namespace\__trap();
B1995:
$l70 = $l73;
B1994:
namespace\__storeF64($l56, $l70);
goto B1992;
B1993:
namespace\f562(($l19 + 384) & 0xFFFFFFFF, ($l24 + 1472) & 0xFFFFFFFF, $l6);
if (($addr = $l19 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B2316; }
$t550 = namespace\__loadI64($l19 + 392);
$l73 = \unpack('e', \pack('q', $t550))[1];
$l73 = ((namespace\__loadI328U($l24 + 3061))) ? $l73 : ($l62 + $l73);
if ((($l75 === 0))) { goto B2315; }
if ((($l73 < $l60))) { goto B2315; }
if ((($l60 != $l60))) { goto B2315; }
$l70 = $l60;
if ((($l73 != $l60))) { goto B2314; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) | (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B2314;
B2316:
F1691::run(($l19 + 368) & 0xFFFFFFFF, $l27, $l18);
if (($addr = $l19 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 1))) { goto B2338; }
F1692::run(($l19 + 352) & 0xFFFFFFFF, $l27, $l18, 1247936);
if (($addr = $l19 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B1992; }
$t560 = namespace\__loadI64($l19 + 360);
$l73 = \unpack('e', \pack('q', $t560))[1];
$l73 = ((namespace\__loadI328U($l24 + 3061))) ? $l73 : ($l62 + $l73);
if ((($l75 === 0))) { goto B2353; }
if ((($l73 < $l60))) { goto B2353; }
if ((($l60 != $l60))) { goto B2353; }
$l70 = $l60;
if ((($l73 != $l60))) { goto B2352; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) | (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B2352;
B2353:
$l70 = $l73;
B2352:
if ((($l74 === 0))) { goto B2369; }
if ((($l70 > $l67))) { goto B2369; }
if ((($l67 != $l67))) { goto B2369; }
$l73 = $l67;
if ((($l70 != $l67))) { goto B2368; }
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
goto B2368;
B2369:
$l73 = $l70;
B2368:
if ((($l22 === 0))) { goto B2384; }
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B1992; }
B2384:
$l54 = (namespace\__loadI64($l15 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B2390; }
$l56 = (namespace\__loadI32($l15));
$l51 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l76 = ($l56 + $l51) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l76)))) { goto B2396; }
$l70 = 0.0;
goto B2395;
B2396:
$l70 = (namespace\__loadF64($l76 + 8));
B2395:
if ((($l70 > $l73))) { goto B2410; }
if ((($l73 != $l73))) { goto B2410; }
if ((($l70 == $l73))) { goto B2415; }
$l70 = $l73;
goto B2410;
B2415:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B2410:
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B2423; }
namespace\__store24($l19 + 728, 0, $l54, $l56);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l54, $l54, 1856675299);
$l56 = (namespace\__loadI32($l19 + 728));
$l54 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l15, (namespace\__loadI64($l19 + 744)), $l54, $l56);
B2423:
$l56 = ($l56 + $l51) & 0xFFFFFFFF;
namespace\__storeF64($l56 + 8, $l70);
namespace\__storeI64($l56, 1);
goto B1992;
B2390:
namespace\f48(928337649, 660);
namespace\__trap();
B2338:
$l54 = (namespace\__loadI64($l14 + 8));
if (((($l23 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B2450; }
namespace\f48(928337649, 588);
namespace\__trap();
B2450:
$l56 = (namespace\__loadI32($l14));
$l51 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l56 + $l51) & 0xFFFFFFFF))))) { goto B1992; }
$l63 = (namespace\__loadI64($l19 + 376));
if (((((int)(((namespace\__loadI64($l14 + 16)) === 0))) === 0))) { goto B2466; }
namespace\__store24($l19 + 728, 0, $l54, $l56);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l54, $l54, 1856675299);
$l56 = (namespace\__loadI32($l19 + 728));
$l54 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l14, (namespace\__loadI64($l19 + 744)), $l54, $l56);
B2466:
$l56 = ($l56 + $l51) & 0xFFFFFFFF;
namespace\__storeI64($l56 + 8, $l63);
namespace\__storeI64($l56, 1);
if (((namespace\__loadI328U($l24 + 3061)))) { goto B1992; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B2493; }
$l56 = ($l33 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l73 = (namespace\__loadF64($l56));
if ((($l73 > $l62))) { goto B2492; }
if ((($l62 != $l62))) { goto B2492; }
$l70 = $l62;
if ((($l73 != $l62))) { goto B2491; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B2491;
B2493:
namespace\f48(928337649, 608);
namespace\__trap();
B2492:
$l70 = $l73;
B2491:
namespace\__storeF64($l56, $l70);
goto B1992;
B2315:
$l70 = $l73;
B2314:
if ((($l74 === 0))) { goto B2520; }
if ((($l70 > $l67))) { goto B2520; }
if ((($l67 != $l67))) { goto B2520; }
$l73 = $l67;
if ((($l70 != $l67))) { goto B2519; }
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
goto B2519;
B2520:
$l73 = $l70;
B2519:
if ((($l22 === 0))) { goto B2535; }
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B1992; }
B2535:
$l54 = (namespace\__loadI64($l15 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1991; }
$l56 = (namespace\__loadI32($l15));
$l51 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l76 = ($l56 + $l51) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l76)))) { goto B2546; }
$l70 = 0.0;
goto B2545;
B2546:
$l70 = (namespace\__loadF64($l76 + 8));
B2545:
if ((($l70 > $l73))) { goto B2560; }
if ((($l73 != $l73))) { goto B2560; }
if ((($l70 == $l73))) { goto B2565; }
$l70 = $l73;
goto B2560;
B2565:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B2560:
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B2573; }
namespace\__store24($l19 + 728, 0, $l54, $l56);
F983::run(($l19 + 728) & 0xFFFFFFFF, $l54, $l54, 1856675299);
$l56 = (namespace\__loadI32($l19 + 728));
$l54 = (namespace\__loadI64($l19 + 736));
namespace\__store24($l15, (namespace\__loadI64($l19 + 744)), $l54, $l56);
B2573:
$l56 = ($l56 + $l51) & 0xFFFFFFFF;
namespace\__storeF64($l56 + 8, $l70);
namespace\__storeI64($l56, 1);
B1992:
if (($l22)) { continue 1; }
if ((($l45 === 0))) { goto B2598; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN)))) { goto B1990; }
$l56 = ($l43 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (((namespace\__loadI32($l56)))) { goto B2598; }
namespace\__storeI32($l56, $l52);
namespace\__storeF64((($l46 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l62);
B2598:
if ((($l13 > 48))) { goto B1982; }
if ((!(($l85 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1982; }
if (($addr = $l24 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 14))) { goto B1982; }
if (($addr = $l24 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1982; }
if (($addr = $l24 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1982; }
if (($addr = $l24 + 3077) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1982; }
if (($addr = $l24 + 3091) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1982; }
if (($addr = $l24 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1982; }
if (($addr = $l37) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B1982; }
if (($addr = $l38) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B1982; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l84 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1982; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l51 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l56 = (namespace\__loadI32((($l51 + ((($l18 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
if ((($l56 === 4294967295))) { goto B1982; }
if ((!(($l56 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B1989; }
$l51 = ($l51 + ((($l56 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 4294967295))) { goto B1982; }
if (($addr = $l51 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 2))) { goto B1982; }
F906::run(($l19 + 328) & 0xFFFFFFFF, $l27, $l18);
if (($addr = $l19 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 3896, $l54);
if (($addr = $l19 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 3888, $l63);
if (($addr = $l19 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l19 + 3884, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l19 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l19 + 3880, $l76);
$l51 = 1;
$l86 = (int)(($l54 < -6917529027641081856));
if ((((($l86) ? (((($l54 >> 56) & 255)) & 31) : $l63) !== 2))) { goto B2688; }
$l51 = ($l86) ? (($l19 + 3880) & 0xFFFFFFFF) : $l76;
if ((((namespace\f21($l51, 1059766, 2)) === 0))) { goto B2687; }
$l51 = (int)(((namespace\f21($l51, 1056970, 2)) !== 0));
B2688:
if ((($l54 < 1))) { goto B2699; }
namespace\f64(($l19 + 3880) & 0xFFFFFFFF);
B2699:
if ((($l51 === 0))) { goto B2686; }
goto B1982;
B2687:
if ((($l54 < 1))) { goto B2686; }
namespace\f64(($l19 + 3880) & 0xFFFFFFFF);
B2686:
F526::run(($l19 + 304) & 0xFFFFFFFF, $l27, $l56);
if (($addr = $l19 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 4088, $l54);
if (($addr = $l19 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 4080, $l63);
if (($addr = $l19 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l19 + 4076, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l19 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l56 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l19 + 4072, $l56);
if (((((F1695::run(($l19 + 4072) & 0xFFFFFFFF)) & 1) === 0))) { goto B2729; }
$l51 = (int)(($l54 < -6917529027641081856));
$l53 = ($l51) ? (((($l54 >> 56) & 255)) & 31) : $l63;
if (((F1696::run(($l51) ? (($l19 + 4072) & 0xFFFFFFFF) : $l56, $l53)) & 1)) { goto B2728; }
B2729:
if ((($l54 < 1))) { goto B1982; }
namespace\f64(($l19 + 4072) & 0xFFFFFFFF);
goto B1982;
B2728:
$l18 = ($l21 + ((($l52 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l76 === 4294967295))) { goto B2745; }
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l69 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l70 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
goto B2744;
B2745:
$t681 = namespace\__loadI32($l24 + 1976);
$t682 = namespace\__loadI64((($l24 + 1984) & 0xFFFFFFFF));
$t683 = namespace\__loadI3216U($l24 + 3036);
$t684 = namespace\__loadI328U($l24 + 3073);
$t685 = namespace\__loadF64($l24 + 2984);
$l76 = (F1239::run($l1, $t681, $t682, $t683, $t684, $t685));
F138::run(($l19 + 728) & 0xFFFFFFFF, $l24, 0.0);
F139::run(($l19 + 3976) & 0xFFFFFFFF, $l24);
F561::run(($l19 + 3928) & 0xFFFFFFFF, $l24, 0.0);
$t687 = namespace\__loadF64($l19 + 752);
$t688 = namespace\__loadF64($l19 + 736);
$t689 = namespace\__loadF64($l19 + 4000);
$l62 = ($t687 + $t688) + $t689;
$l73 = 0.0;
$l70 = (namespace\__loadF64($l19 + 3952));
if (((((int)(($l70 >= (0.0)))) === 0))) { goto B2775; }
$l73 = $l70;
if ((($l70 != (0.0)))) { goto B2775; }
$l73 = 0.0;
B2775:
$t693 = namespace\__loadF64($l19 + 3984);
$l70 = $l62 + $t693;
$l62 = (namespace\__loadF64($l19 + 3936));
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B2788; }
if ((($l62 != (0.0)))) { goto B2787; }
B2788:
$l62 = 0.0;
B2787:
namespace\__storeF64($l18 + 8, $l70);
namespace\__storeI32($l18, $l76);
$l69 = $l73 + $l62;
namespace\__storeF64($l18 + 16, $l69);
B2744:
$l62 = 0.0;
$l57 = 0;
$l73 = (F1697::run($l1, $l76, $l24, ($l19 + 4072) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l19 + 4072) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t698 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4088) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l86 = (int)(($l68 < -6917529027641081856));
$l56 = ($l86) ? (($l19 + 4072) & 0xFFFFFFFF) : $t698;
$l51 = ($l57 & 0xFFFFFFFF);
$l18 = ($l56 + $l51) & 0xFFFFFFFF;
$l54 = $l57;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l63 = $l54;
if ((($l53 === $l63))) { goto B2819; }
$l54 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l52 = (\ord($__bloodpdfEngineM[$addr]));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
if ((($l52 !== 32))) { continue 1; }
break;
}
if (((($l63 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1988; }
if (($addr = $l19 + 4080) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = ($l86) ? (((($l68 >> 56) & 255)) & 31) : $t704;
if (((($l68 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1988; }
if ((($l57 === $l68))) { goto B2841; }
$t707 = namespace\__loadI328S((($l56 + $l51) & 0xFFFFFFFF));
if (((($t707 >= 0x80000000 ? $t707 - 0x100000000 : $t707) <= namespace\__s32(4294967231)))) { goto B1987; }
B2841:
namespace\__storeI64($l19 + 4064, -5764607523034234880);
namespace\__storeI32($l19 + 4052, 0);
namespace\__storeI64($l19 + 4056, (\is_int($v64 = $l63 - $l57) ? $v64 : namespace\__sub64($l63, $l57)));
namespace\__storeI32($l19 + 4048, ($l56 + $l51) & 0xFFFFFFFF);
$l57 = $l54;
$l87 = (F1697::run($l1, $l76, $l24, ($l19 + 4048) & 0xFFFFFFFF));
if ((($l62 > $l87))) { continue 1; }
$l57 = $l54;
if ((($l87 != $l87))) { continue 1; }
$l62 = (($l62 == $l87)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1]) : $l87;
$l57 = $l54;
continue 1;
B2819:
break;
}
if ((($l57 === 0))) { goto B1986; }
if (($addr = $l19 + 4080) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t713 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = ($l86) ? (((($l68 >> 56) & 255)) & 31) : $t713;
if ((!(($l54 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1985; }
namespace\f48(1278931429, 250);
namespace\__trap();
B1991:
namespace\f48(928337649, 565);
namespace\__trap();
B1990:
namespace\f48(928337649, 683);
namespace\__trap();
B1989:
namespace\f48(1278931429, 84);
namespace\__trap();
B1988:
namespace\f48(1278931429, 223);
namespace\__trap();
B1987:
namespace\f52(1278931429, 223);
namespace\__trap();
B1986:
if ((($l68 < 1))) { goto B2891; }
namespace\f64(($l19 + 4072) & 0xFFFFFFFF);
B2891:
$l62 = 0.0;
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B1984; }
$l62 = $l73;
if ((($l73 != (0.0)))) { goto B1984; }
$l62 = 0.0;
goto B1984;
B1985:
if ((($l54 === $l57))) { goto B2905; }
$t719 = namespace\__loadI328S((($l56 + $l51) & 0xFFFFFFFF));
if (((($t719 >= 0x80000000 ? $t719 - 0x100000000 : $t719) <= namespace\__s32(4294967231)))) { goto B1983; }
B2905:
namespace\__storeI64($l19 + 4040, -5764607523034234880);
namespace\__storeI32($l19 + 4028, 0);
namespace\__storeI64($l19 + 4032, (\is_int($v64 = $l54 - $l57) ? $v64 : namespace\__sub64($l54, $l57)));
namespace\__storeI32($l19 + 4024, ($l56 + $l51) & 0xFFFFFFFF);
$l87 = (F1697::run($l1, $l76, $l24, ($l19 + 4024) & 0xFFFFFFFF));
if (($addr = $l19 + 4088) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) < 1))) { goto B2918; }
namespace\f64(($l19 + 4072) & 0xFFFFFFFF);
B2918:
if ((($l62 > $l87))) { goto B1984; }
if ((($l87 != $l87))) { goto B1984; }
if ((($l62 == $l87))) { goto B2929; }
$l62 = $l87;
goto B1984;
B2929:
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1];
B1984:
$l62 = $l69 + ($l70 + $l62);
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B2939; }
if ((($l73 != (0.0)))) { goto B2938; }
B2939:
$l73 = 0.0;
B2938:
namespace\__zero24($l32 + 8);
namespace\__storeI64($l32, 0);
namespace\__storeF64($l19 + 552, $l62);
namespace\__storeF64($l19 + 560, $l69 + ($l70 + $l73));
goto B1981;
B1983:
namespace\f52(1278931429, 250);
namespace\__trap();
B1982:
F1693::run(($l19 + 552) & 0xFFFFFFFF, $l0, $l1, $l18, $l13, 1);
B1981:
if ((($l72 === 0))) { goto B2961; }
if (($addr = $l19 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t730 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $l66 + ($t730 - $l61);
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B2964; }
if ((($l62 != (0.0)))) { goto B2960; }
B2964:
$l62 = 0.0;
goto B2960;
B2961:
$l70 = 0.0;
$l62 = 0.0;
if ((($l59 === 0))) { goto B2978; }
$l62 = 0.0;
if (($l2)) { goto B2978; }
$l62 = ($l10 - $l79) * (0.5);
if (((((int)(($l62 >= (0.0)))) === 0))) { goto B2984; }
if ((($l62 != (0.0)))) { goto B2978; }
B2984:
$l62 = 0.0;
B2978:
$l73 = ($l59) ? $l78 : (0.0);
if ((($l59 === 0))) { goto B2994; }
if ((namespace\__ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1))), $l35))) { goto B2994; }
$l70 = ($l11 - $l77) * (0.5);
if (((((int)(($l70 >= (0.0)))) === 0))) { goto B2999; }
if ((($l70 != (0.0)))) { goto B2994; }
B2999:
$l70 = 0.0;
B2994:
$l73 = (namespace\__loadF64($l19 + 552)) - $l73;
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B3009; }
if ((($l73 != (0.0)))) { goto B3008; }
B3009:
$l73 = 0.0;
B3008:
$l62 = $l70 + ($l62 + $l73);
B2960:
$l62 = (($l62 <= (0.0))) ? $l62 : ((\ceil((($l62 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l72 === 0))) { goto B3023; }
if (($addr = $l19 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t745 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $l66 + ($t745 - $l61);
goto B3022;
B3023:
$l61 = 0.0;
$l66 = 0.0;
if ((($l59 === 0))) { goto B3033; }
$l66 = 0.0;
if (($l2)) { goto B3033; }
$l66 = ($l10 - $l79) * (0.5);
if (((((int)(($l66 >= (0.0)))) === 0))) { goto B3039; }
if ((($l66 != (0.0)))) { goto B3033; }
B3039:
$l66 = 0.0;
B3033:
$l78 = ($l59) ? $l78 : (0.0);
if ((($l59 === 0))) { goto B3049; }
if ((namespace\__ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1))), $l35))) { goto B3049; }
$l61 = ($l11 - $l77) * (0.5);
if (((((int)(($l61 >= (0.0)))) === 0))) { goto B3054; }
if ((($l61 != (0.0)))) { goto B3049; }
B3054:
$l61 = 0.0;
B3049:
$t754 = namespace\__loadF64($l19 + 560);
$l61 = $l61 + ($l66 + ($t754 - $l78));
B3022:
$l66 = $l62;
if ((($l62 > $l61))) { goto B3067; }
$l66 = $l62;
if ((($l61 != $l61))) { goto B3067; }
if ((($l62 == $l61))) { goto B3073; }
$l66 = $l61;
goto B3067;
B3073:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1];
B3067:
$l66 = (($l66 <= (0.0))) ? $l66 : ((\ceil((($l66 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l74 === 0))) { goto B3086; }
if ((($l62 > $l67))) { goto B3085; }
if ((($l67 != $l67))) { goto B3085; }
$l61 = $l67;
if ((($l62 != $l67))) { goto B3084; }
$l61 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1];
goto B3084;
B3086:
if (($l75)) { goto B3083; }
goto B3082;
B3085:
$l61 = $l62;
B3084:
if ((($l66 > $l67))) { goto B3106; }
if ((($l67 != $l67))) { goto B3106; }
$l62 = $l67;
if ((($l66 != $l67))) { goto B3105; }
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l67))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
goto B3105;
B3106:
$l62 = $l66;
B3105:
if (($l75)) { goto B3119; }
$l66 = $l62;
$l62 = $l61;
goto B3082;
B3119:
if ((($l67 > $l60))) { goto B3126; }
if ((($l60 != $l60))) { goto B3126; }
if ((($l67 != $l60))) { goto B3131; }
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) & (\unpack('q', \pack('e', $l67))[1]))))[1];
B3131:
$l66 = $l62;
$l62 = $l61;
goto B3083;
B3126:
$l66 = $l62;
$l62 = $l61;
$l60 = $l67;
B3083:
if ((($l62 < $l60))) { goto B3145; }
if ((($l60 != $l60))) { goto B3145; }
$l67 = $l60;
if ((($l62 != $l60))) { goto B3144; }
$l67 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) | (\unpack('q', \pack('e', $l62))[1]))))[1];
goto B3144;
B3145:
$l67 = $l62;
B3144:
if ((($l66 < $l60))) { goto B3158; }
if ((($l60 != $l60))) { goto B3158; }
if ((($l66 == $l60))) { goto B3163; }
$l66 = $l60;
goto B3158;
B3163:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) | (\unpack('q', \pack('e', $l66))[1]))))[1];
B3158:
$l62 = $l67;
B3082:
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l31 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l60 > $l62))) { goto B3173; }
if ((($l62 != $l62))) { goto B3173; }
if ((($l60 == $l62))) { goto B3183; }
$l60 = $l62;
goto B3173;
B3183:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1];
B3173:
namespace\__storeF64($l24, $l60);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B3192; }
$l24 = ($l29 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l62 > $l66))) { goto B3195; }
if ((($l66 != $l66))) { goto B3195; }
if ((($l62 == $l66))) { goto B3204; }
$l62 = $l66;
goto B3195;
B3204:
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l66))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1];
B3195:
namespace\__storeF64($l24, $l62);
continue 1;
B3192:
namespace\f48(928337649, 901);
namespace\__trap();
B1616:
F977::run(($l19 + 632) & 0xFFFFFFFF, $l0, $l1, $l18, $l13);
B1615:
$l67 = 0.0;
if (((($l8 & 1) === 0))) { goto B3222; }
if ((((namespace\__loadI328U($l12)) === 0))) { goto B3222; }
if ((!namespace\__ltu64(((\is_int($v64 = $l47 + $l57) ? $v64 : namespace\__add64($l47, $l57))), $l47))) { goto B3228; }
namespace\f45(928337649, 185);
namespace\__trap();
B3228:
$l63 = (namespace\__loadI64($l12 + 64));
$l55 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
if ((($l55 === 0))) { goto B1533; }
$l54 = (namespace\__loadI64($l12 + 56));
$l53 = namespace\__add64($l82, (((($l71 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l71 : $l53));
$l49 = ((($l54 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l54 : $l53;
$l66 = 0.0;
$l50 = $l47;
$l60 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l57 = ((($l49 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? $l50 : $l49;
$l54 = $l50;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l57 === $l54))) { goto B3250; }
if (((($l63 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B3255; }
namespace\f20(($l19 + 160) & 0xFFFFFFFF, $l54, 0, $l55, 0);
if (((((int)(((namespace\__loadI64($l19 + 168)) === 0))) === 0))) { goto B3221; }
$l68 = (namespace\__loadI64($l19 + 160));
$l53 = (\is_int($v64 = $l68 + $l23) ? $v64 : namespace\__add64($l68, $l23));
if (((($l53 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1554; }
$t798 = namespace\__loadI64($l12 + 40);
if ((!(($l53 ^ \PHP_INT_MIN) < ($t798 ^ \PHP_INT_MIN)))) { goto B1553; }
$l62 = (F981::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l53 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l66 > $l62))) { goto B3255; }
if ((($l62 != $l62))) { goto B3255; }
if ((($l66 == $l62))) { goto B3277; }
$l66 = $l62;
goto B3255;
B3277:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B3255:
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 144) & 0xFFFFFFFF, $l50, 0, $l55, 0);
if (((((int)(((namespace\__loadI64($l19 + 152)) === 0))) === 0))) { goto B1552; }
$l53 = (namespace\__loadI64($l19 + 144));
$l57 = (\is_int($v64 = $l53 + $l23) ? $v64 : namespace\__add64($l53, $l23));
if (((($l57 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B1551; }
$l53 = (\is_int($v64 = $l57 + 1) ? $v64 : namespace\__add64($l57, 1));
if ((($l53 === 0))) { goto B1550; }
$t811 = namespace\__loadI64($l12 + 40);
if ((!(($l53 ^ \PHP_INT_MIN) < ($t811 ^ \PHP_INT_MIN)))) { goto B1549; }
$l50 = $l54;
$l62 = (F981::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l53 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l60 > $l62))) { continue 1; }
$l50 = $l54;
if ((($l62 != $l62))) { continue 1; }
$l60 = (($l60 == $l62)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1]) : $l62;
$l50 = $l54;
continue 1;
B3250:
break;
}
$l67 = ($l60 + $l66) * (0.5);
B3222:
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l31 + $l18) & 0xFFFFFFFF;
$l60 = (namespace\__loadF64($l24));
$l62 = (namespace\__loadF64($l19 + 632));
$l66 = $l67 + $l62;
$l66 = (($l66 <= (0.0))) ? $l66 : ((\ceil((($l66 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l60 > $l66))) { goto B3322; }
if ((($l66 != $l66))) { goto B3322; }
if ((($l60 == $l66))) { goto B3335; }
$l60 = $l66;
goto B3322;
B3335:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l66))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1];
B3322:
namespace\__storeF64($l24, $l60);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1548; }
$l24 = ($l29 + $l18) & 0xFFFFFFFF;
$l66 = (namespace\__loadF64($l24));
$l60 = (namespace\__loadF64($l19 + 640));
if ((($l62 > $l60))) { goto B3349; }
if ((($l60 != $l60))) { goto B3349; }
if ((($l62 == $l60))) { goto B3356; }
$l62 = $l60;
goto B3349;
B3356:
$l62 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) & (\unpack('q', \pack('e', $l62))[1]))))[1];
B3349:
$l62 = $l67 + $l62;
$l62 = (($l62 <= (0.0))) ? $l62 : ((\ceil((($l62 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l66 > $l62))) { goto B3364; }
if ((($l62 != $l62))) { goto B3364; }
if ((($l66 == $l62))) { goto B3371; }
$l66 = $l62;
goto B3364;
B3371:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B3364:
namespace\__storeF64($l24, $l66);
continue 1;
B3221:
break;
}
namespace\f45(928337649, 217);
namespace\__trap();
B1554:
namespace\f45(928337649, 216);
namespace\__trap();
B1553:
namespace\f48(928337649, 212);
namespace\__trap();
B1552:
namespace\f45(928337649, 238);
namespace\__trap();
B1551:
namespace\f45(928337649, 237);
namespace\__trap();
B1550:
namespace\f45(928337649, 236);
namespace\__trap();
B1549:
namespace\f48(928337649, 232);
namespace\__trap();
B1548:
namespace\f48(928337649, 271);
namespace\__trap();
B1537:
namespace\f45(928337649, 99);
namespace\__trap();
B1534:
namespace\f48(928337649, 94);
namespace\__trap();
B1533:
namespace\f45(928337649, 192);
namespace\__trap();
B1530:
if (($l22)) { goto B3426; }
if (((($l42 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { goto B3425; }
$l23 = (namespace\__loadI64($l36));
if ((($l23 === 0))) { goto B3424; }
$l63 = ((($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l23 : $l35;
$l23 = 0;
$l48 = 40;
$l52 = $l43;
$l72 = $l46;
$l18 = $l31;
$l2 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l23))) { goto B3423; }
$l24 = ((namespace\__loadI32($l0 + 4688)) + $l48) & 0xFFFFFFFF;
$l54 = (namespace\__loadI64((($l24 + 4294967272) & 0xFFFFFFFF)));
$t838 = namespace\__loadI64((($l24 + 4294967264) & 0xFFFFFFFF));
$l74 = (int)((((($l54 < -6917529027641081856)) ? (((($l54 >> 56) & 255)) & 31) : $t838) === 0));
if ((($l74 === 0))) { goto B3447; }
$l54 = (namespace\__loadI64($l24));
$t841 = namespace\__loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
if (((((($l54 < -6917529027641081856)) ? (((($l54 >> 56) & 255)) & 31) : $t841) === 0))) { goto B3446; }
B3447:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN)))) { goto B3422; }
$t844 = namespace\__loadI64($l0 + 736);
$l59 = (namespace\__loadI32($l52));
if ((!(($l59 ^ \PHP_INT_MIN) < ($t844 ^ \PHP_INT_MIN)))) { goto B3421; }
$l59 = ((namespace\__loadI32($l0 + 728)) + ((($l59 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l62 = (namespace\__loadF64($l72));
if (($l74)) { goto B3473; }
F1617::run(($l19 + 728) & 0xFFFFFFFF, $l1, ($l24 + 4294967256) & 0xFFFFFFFF, $l59);
$l60 = (namespace\__loadF64($l18));
$t851 = namespace\__loadF64($l19 + 728);
$l66 = $l62 + $t851;
$l66 = (($l66 <= (0.0))) ? $l66 : ((\ceil((($l66 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l60 > $l66))) { goto B3477; }
if ((($l66 != $l66))) { goto B3477; }
if ((($l60 == $l66))) { goto B3487; }
$l60 = $l66;
goto B3477;
B3487:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l66))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1];
B3477:
namespace\__storeF64($l18, $l60);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B3420; }
$l60 = (namespace\__loadF64($l2));
$t857 = namespace\__loadF64($l19 + 736);
$l66 = $l62 + $t857;
$l66 = (($l66 <= (0.0))) ? $l66 : ((\ceil((($l66 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l60 > $l66))) { goto B3498; }
if ((($l66 != $l66))) { goto B3498; }
if ((($l60 == $l66))) { goto B3508; }
$l60 = $l66;
goto B3498;
B3508:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l66))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1];
B3498:
namespace\__storeF64($l2, $l60);
B3473:
$l54 = (namespace\__loadI64($l24));
$t862 = namespace\__loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
if (((((($l54 < -6917529027641081856)) ? (((($l54 >> 56) & 255)) & 31) : $t862) === 0))) { goto B3446; }
F1617::run(($l19 + 728) & 0xFFFFFFFF, $l1, ($l24 + 4294967280) & 0xFFFFFFFF, $l59);
$l60 = (namespace\__loadF64($l18));
$t865 = namespace\__loadF64($l19 + 728);
$l66 = $l62 + $t865;
$l66 = (($l66 <= (0.0))) ? $l66 : ((\ceil((($l66 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l60 > $l66))) { goto B3524; }
if ((($l66 != $l66))) { goto B3524; }
if ((($l60 == $l66))) { goto B3534; }
$l60 = $l66;
goto B3524;
B3534:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l66))[1]) & (\unpack('q', \pack('e', $l60))[1]))))[1];
B3524:
namespace\__storeF64($l18, $l60);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B3419; }
$l66 = (namespace\__loadF64($l2));
$t871 = namespace\__loadF64($l19 + 736);
$l62 = $l62 + $t871;
$l62 = (($l62 <= (0.0))) ? $l62 : ((\ceil((($l62 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l66 > $l62))) { goto B3545; }
if ((($l62 != $l62))) { goto B3545; }
if ((($l66 == $l62))) { goto B3555; }
$l66 = $l62;
goto B3545;
B3555:
$l66 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l62))[1]) & (\unpack('q', \pack('e', $l66))[1]))))[1];
B3545:
namespace\__storeF64($l2, $l66);
B3446:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l48 = ($l48 + 48) & 0xFFFFFFFF;
$l52 = ($l52 + 4) & 0xFFFFFFFF;
$l72 = ($l72 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B3426:
if ((($l44 === 0))) { goto B3417; }
goto B3418;
B3425:
if (((((int)(($l44 === 0))) === 0))) { goto B3418; }
goto B3417;
B3424:
if (((((int)(($l44 === 0))) === 0))) { goto B3418; }
goto B3417;
B3423:
if (((((int)(($l44 === 0))) === 0))) { goto B3418; }
goto B3417;
B3422:
namespace\f48(928337649, 949);
namespace\__trap();
B3421:
namespace\f48(928337649, 943);
namespace\__trap();
B3420:
namespace\f48(928337649, 985);
namespace\__trap();
B3419:
namespace\f48(928337649, 1022);
namespace\__trap();
B3418:
namespace\f80($l46);
namespace\f80($l43);
B3417:
$l23 = (\is_int($v64 = $l40 + $l42) ? $v64 : namespace\__add64($l40, $l42));
if (((($l23 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B3605; }
$l40 = $l23;
continue 2;
B3605:
namespace\f45(928337649, 1034);
namespace\__trap();
B1529:
$l71 = (\is_int($v64 = $l71 + -1) ? $v64 : namespace\__add64($l71, -1));
$l82 = (\is_int($v64 = $l82 + 1) ? $v64 : namespace\__add64($l82, 1));
$l23 = $l83;
continue 1;
}
break;
}
}
}
