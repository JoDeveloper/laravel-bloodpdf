<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F638 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0;
$l56 = 0;
$l8 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l9 === 0))) { goto B55; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 56) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
namespace\__storeI64($l8 + 88, 0);
namespace\__storeI64($l8 + 96, 0);
namespace\__storeI64($l8 + 104, 0);
$t2 = namespace\__loadI64($l0 + 1568);
$l9 = (namespace\__loadI32($l8 + 140));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B63; }
$t5 = namespace\__loadI64($l0 + 2280);
$l10 = (namespace\__loadI32($l8 + 144));
if (((($l10 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B69; }
namespace\f48(1174255896, 39);
namespace\__trap();
B69:
$l11 = (namespace\__loadI64($l1 + 48));
$l12 = (namespace\__loadI32($l1 + 40));
$l9 = ((namespace\__loadI32($l0 + 1560)) + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l9 + 2996));
$l13 = (($l13 > 1)) ? $l13 : 1;
$l14 = (namespace\__loadI32((($l9 + 3000) & 0xFFFFFFFF)));
$l14 = (($l14 > 1)) ? $l14 : 1;
$l15 = (namespace\__loadI328U($l9 + 3085));
$l9 = ((namespace\__loadI32($l0 + 2272)) + ((($l10 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64($l9 + 64));
$l17 = (namespace\__loadF64($l9 + 32));
$l18 = (namespace\__loadF64($l9 + 80));
$l19 = (namespace\__loadF64($l9 + 48));
$l20 = ($l0 + 2144) & 0xFFFFFFFF;
$t19 = namespace\__loadI32($l0 + 2616);
$l21 = (namespace\__loadI64($l0 + 2624));
F478::run(($l8 + 672) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, $l20, (($l21 === 0)) ? 1299072 : $t19, $l21);
$l19 = $l19 + $l18;
$l22 = $l17 + $l16;
$l21 = 0;
$l9 = 0;
$l10 = 0;
$l23 = 0;
$l24 = (int)(($l11 === 0));
if (($l24)) { goto B113; }
namespace\f78(($l8 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l11, 0, 2348511793);
$l10 = (namespace\__loadI32($l8 + 32));
$l23 = (namespace\__loadI64($l8 + 48));
B113:
$l25 = ($l0 + 1304) & 0xFFFFFFFF;
$l26 = ($l1 + 40) & 0xFFFFFFFF;
$l27 = $l13;
$l28 = $l14;
$l29 = ($l0 + 2616) & 0xFFFFFFFF;
namespace\__store24($l8 + 648, $l23, 0, $l10);
$l1 = ($l12 + 24) & 0xFFFFFFFF;
$l17 = $l22 + $l19;
$l16 = (namespace\__loadF64($l8 + 680));
goto B62;
B63:
namespace\f48(1174255896, 12);
namespace\__trap();
B62:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l21))) { goto B143; }
$l10 = ($l1 + 4294967280) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64($l10)) - $l16;
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B149; }
if ((($l16 != (0.0)))) { goto B148; }
B149:
$l16 = 0.0;
B148:
namespace\__storeF64((namespace\f74(($l8 + 648) & 0xFFFFFFFF, 8, 2348511793)), $l16);
$t30 = namespace\__loadI64($l8 + 656);
if ((!(($l21 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B142; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l18 = (namespace\__loadF64($l1));
$t33 = namespace\__loadF64($l10);
$l16 = $l18 + $t33;
$t35 = namespace\__loadF64((((namespace\__loadI32($l8 + 648)) + $l9) & 0xFFFFFFFF));
$l17 = ($l17 + $t35) + $l18;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B143:
F640::run(($l8 + 160) & 0xFFFFFFFF, $l26);
$l16 = (namespace\__loadF64($l8 + 80));
$l30 = $l16;
if ((($l16 > $l17))) { goto B182; }
$l30 = $l16;
if ((($l17 != $l17))) { goto B182; }
$l30 = $l17;
if ((($l16 != $l17))) { goto B182; }
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
B182:
$l31 = (namespace\__loadI32($l0 + 3224));
$l32 = (namespace\__loadI64($l8 + 176));
$l33 = (namespace\__loadI64($l8 + 168));
$l34 = (namespace\__loadI32($l8 + 160));
$l35 = (($l16 > ($l17 + (0.5)))) ? $l16 : (($l24) ? ((($l16 > (0.5))) ? $l16 : (0.0)) : (0.0));
$l36 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l37 = ($l0 + 1896) & 0xFFFFFFFF;
$l38 = ($l8 + 384) & 0xFFFFFFFF;
$l39 = 0.0;
$l40 = 0;
$l41 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B210; }
if (((((int)(($l35 > (0.02)))) === 0))) { goto B141; }
B210:
$l42 = (namespace\__loadI64($l8 + 656));
$l21 = (\is_int($v64 = $l42 - $l40) ? $v64 : namespace\__sub64($l42, $l40));
$l43 = ((($l42 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l21 = (\is_int($v64 = $l33 - $l40) ? $v64 : namespace\__sub64($l33, $l40));
$l44 = ((($l33 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l21 = (\is_int($v64 = $l11 - $l40) ? $v64 : namespace\__sub64($l11, $l40));
$l45 = ((($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
$l46 = (\is_int($v64 = $l36 - $l40) ? $v64 : namespace\__sub64($l36, $l40));
$l1 = ($l40 & 0xFFFFFFFF);
$l26 = ($l34 + ((($l1 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = ((namespace\__loadI32($l8 + 648)) + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l15 & 1;
$l47 = $l41 & 1;
$l48 = ($l47) ? $l22 : (($l12) ? $l22 : (0.0));
$l14 = $l24 & $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l49 = (namespace\f482($l0));
if ((($l14 === 0))) { goto B240; }
if (((((int)(($l48 > ($l49 + (0.02))))) === 0))) { goto B240; }
if (((((namespace\__loadI328U($l0 + 3270)) & 1) === 0))) { goto B239; }
B240:
$t53 = namespace\__loadI64($l0 + 2648);
$l1 = (namespace\__loadI32($l0 + 3224));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN)))) { goto B250; }
$l50 = $l49 + (0.02);
$l10 = ((namespace\__loadI32($l0 + 2640)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l10 + 744));
$l16 = (namespace\__loadF64($l10 + 896));
$l21 = 0;
$l1 = $l26;
$l9 = $l13;
$l51 = (namespace\__loadF64($l10 + 888));
$l18 = $l51;
$l17 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l45 !== $l21))) { goto B275; }
$l1 = 1;
$l21 = $l45;
goto B272;
B275:
if ((($l44 === $l21))) { goto B270; }
if (((namespace\__loadI328U($l1)))) { goto B285; }
$l52 = 0.0;
goto B284;
B285:
$l52 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
B284:
if ((($l43 === $l21))) { goto B271; }
$l53 = (namespace\__loadF64($l9));
F633::run(($l8 + 616) & 0xFFFFFFFF, $l0, $l1, $l18, $l16, $l23);
$l16 = ($l12) ? $l19 : (0.0);
$l10 = (int)(($l46 !== $l21));
$l54 = ($l10) ? $l16 : ((($l35 <= $l50)) ? $l19 : $l16);
$l52 = $l52 + $l53;
$l18 = (namespace\__loadF64($l8 + 616));
$l16 = $l49 - ($l18 - $l51);
if (((((int)(($l16 >= (0.0)))) === 0))) { goto B305; }
if ((($l16 != (0.0)))) { goto B304; }
B305:
$l16 = 0.0;
B304:
$l17 = $l17 + $l52;
$l16 = $l16 + (0.02);
if (((((int)((($l54 + $l17) <= $l16))) === 0))) { goto B316; }
$l23 = (namespace\__loadI64($l8 + 632));
$l16 = (namespace\__loadF64($l8 + 624));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
B316:
break;
}
$l1 = (($l10 | $l15) | (((int)(($l19 > (0.0)))) ^ 1)) | (((int)(($l17 <= $l16))) ^ 1);
B272:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B334; }
if ((!namespace\__ltu64(((\is_int($v64 = $l21 + $l40) ? $v64 : namespace\__add64($l21, $l40))), $l11))) { goto B334; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B334; }
if ((((($l1 | ((int)(($l21 === 0)))) & 1) === 0))) { goto B334; }
if (((($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B249; }
namespace\f48(1174255896, 385);
namespace\__trap();
B334:
if ((!(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B355; }
if ((($l21 !== 0))) { goto B355; }
if ((((namespace\__loadI328U($l0 + 3270)) !== 1))) { goto B354; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B349; }
if ((((namespace\__loadF64($l13)) > (0.0)))) { goto B249; }
$l21 = 1;
B355:
$l23 = (\is_int($v64 = $l40 + $l21) ? $v64 : namespace\__add64($l40, $l21));
if (((($l23 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B350; }
$l23 = (\is_int($v64 = $l11 - $l23) ? $v64 : namespace\__sub64($l11, $l23));
if (((($l11 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B351; }
if ((($l23 === 0))) { goto B376; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B376; }
if ((!(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B376; }
$l23 = (\is_int($v64 = $l28 - $l23) ? $v64 : namespace\__sub64($l28, $l23));
$l55 = (\is_int($v64 = $l21 - $l23) ? $v64 : namespace\__sub64($l21, $l23));
$l55 = ((($l27 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN))) ? $l55 : $l27;
$l21 = ((($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? (((($l55 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l55 : $l21) : $l27;
B376:
if ((($l47 === 0))) { goto B353; }
if (((((F685::run($l0)) & 1) === 0))) { goto B353; }
if (((namespace\__loadI328U($l0 + 3270)) & 1)) { goto B353; }
$l23 = (\is_int($v64 = $l21 + $l40) ? $v64 : namespace\__add64($l21, $l40));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B353; }
if ((!namespace\__ltu64(((\is_int($v64 = $l11 - $l23) ? $v64 : namespace\__sub64($l11, $l23))), $l28))) { goto B353; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B352; }
namespace\__storeI64($l13, 0);
F485::run($l0);
$l41 = 1;
continue 2;
B354:
if (((($l40 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B249; }
namespace\f48(1174255896, 414);
namespace\__trap();
B353:
$l1 = 0;
$l14 = 0;
$l45 = (\is_int($v64 = $l21 + $l40) ? $v64 : namespace\__add64($l21, $l40));
$l56 = (int)((($l45 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)));
if (($l56)) { goto B416; }
$l14 = 1;
if ((($l35 <= $l50))) { goto B416; }
if ((((F471::run($l0)) < (1.0)))) { goto B416; }
$l9 = (namespace\__loadI32($l0 + 3224));
$l10 = ($l9 - $l31) & 0xFFFFFFFF;
if ((($l10 > $l9))) { goto B415; }
$l14 = (int)(($l10 > 9999));
B416:
$l26 = (namespace\__loadI32($l0 + 3224));
$l16 = (F614::run($l0));
$t108 = F476::run($l0);
$t109 = namespace\__loadF64($l0 + 3144);
$l52 = $t108 + $t109;
$l23 = 0;
$l44 = 0;
if ((($l21 === 0))) { goto B443; }
namespace\f78(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l21, 0, 2348511793);
$l1 = (namespace\__loadI32($l8 + 8));
$l44 = (namespace\__loadI64($l8 + 24));
B443:
$l53 = ($l14) ? $l19 : (($l12) ? $l19 : (0.0));
$l16 = $l2 + $l16;
namespace\__store24($l8 + 592, $l44, 0, $l1);
$l17 = 0.0;
$l54 = $l48 + $l52;
$l18 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (((\is_int($v64 = $l40 + $l23) ? $v64 : namespace\__add64($l40, $l23))) & 0xFFFFFFFF);
$l1 = (($l9 * 112) & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l23))) { goto B472; }
if ((!namespace\__ltu64(((\is_int($v64 = $l40 + $l23) ? $v64 : namespace\__add64($l40, $l23))), $l33))) { goto B471; }
if ((($l32 !== 0))) { goto B479; }
namespace\__store24($l8 + 616, 0, $l33, $l34);
F642::run(($l8 + 616) & 0xFFFFFFFF, $l33, $l33, 2348511793);
$l32 = (namespace\__loadI64($l8 + 632));
$l33 = (namespace\__loadI64($l8 + 624));
$l34 = (namespace\__loadI32($l8 + 616));
B479:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l9 = ($l34 + $l1) & 0xFFFFFFFF;
$l13 = (namespace\__loadI328U($l9));
namespace\__copy($__bloodpdfEngineM, ($l8 + 377) & 0xFFFFFFFF, ($l9 + 1) & 0xFFFFFFFF, 111);
namespace\__storeI328($l9, 0);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
if ((($l13 === 0))) { continue 1; }
break;
}
namespace\__copy($__bloodpdfEngineM, ($l8 + 488) & 0xFFFFFFFF, $l38, 104);
$t121 = namespace\__loadI64($l8 + 656);
if ((namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l40 + $l23) ? $v64 : namespace\__add64($l40, $l23))), -1)), $t121))) { goto B470; }
namespace\f48(1174255896, 574);
namespace\__trap();
B472:
$l18 = $l53 + ($l48 + $l17);
if (($l14)) { goto B514; }
$l53 = (namespace\f482($l0));
$t125 = namespace\__loadI64($l0 + 2648);
if ((!(($l26 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN)))) { goto B469; }
$t128 = namespace\__loadF64((((((namespace\__loadI32($l0 + 2640)) + ((($l26 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 904) & 0xFFFFFFFF));
$l53 = $l53 + $t128;
if ((($l18 > $l53))) { goto B514; }
if ((($l53 != $l53))) { goto B514; }
if ((($l18 == $l53))) { goto B529; }
$l18 = $l53;
goto B514;
B529:
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l53))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
B514:
if (((((int)(($l35 > (0.02)))) === 0))) { goto B537; }
$l53 = $l35;
$l49 = (namespace\f482($l0));
if ((($l35 < $l49))) { goto B541; }
$l53 = $l35;
if ((($l49 != $l49))) { goto B541; }
if ((($l35 == $l49))) { goto B549; }
$l53 = $l49;
goto B541;
B549:
$l53 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) | (\unpack('q', \pack('e', $l35))[1]))))[1];
B541:
if ((($l18 > $l53))) { goto B557; }
if ((($l53 != $l53))) { goto B557; }
if ((($l18 == $l53))) { goto B562; }
$l18 = $l53;
goto B557;
B562:
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l53))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
B557:
$l35 = ($l14) ? (0.0) : ($l35 - $l18);
B537:
namespace\__storeF64($l8 + 368, $l18);
namespace\__storeF64($l8 + 360, (namespace\__loadF64($l8 + 72)));
namespace\__storeF64($l8 + 352, $l52);
namespace\__storeF64($l8 + 336, $l17);
namespace\__storeF64($l8 + 328, (namespace\__loadF64($l8 + 688)));
namespace\__storeF64($l8 + 320, $l54);
$t142 = namespace\__loadF64($l8 + 56);
namespace\__storeF64($l8 + 344, $l16 + $t142);
$t143 = namespace\__loadF64($l8 + 672);
namespace\__storeF64($l8 + 312, $l16 + $t143);
if ((($l47 === 0))) { goto B584; }
F477::run($l0, ($l8 + 56) & 0xFFFFFFFF, $l26, $l52);
B584:
F655::run(($l8 + 208) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, ($l8 + 344) & 0xFFFFFFFF, ($l8 + 312) & 0xFFFFFFFF, $l41, $l14, ($l8 + 592) & 0xFFFFFFFF, $l25, $l20, $l29);
if (($l12)) { goto B590; }
if (($l41 & $l14)) { goto B590; }
$l21 = (F148::run(($l8 + 208) & 0xFFFFFFFF, $l29));
$l23 = (namespace\__loadI64($l0 + 2624));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B463; }
$l10 = (($l14) ? 0 : 2) | (($l41 ^ 4294967295) & 1);
$l9 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B604; }
namespace\__store24($l8 + 616, 0, $l23, $l9);
namespace\f149(($l8 + 616) & 0xFFFFFFFF, $l23, $l23, 2348511793);
$l9 = (namespace\__loadI32($l8 + 616));
$l23 = (namespace\__loadI64($l8 + 624));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 632)), $l23, $l9);
B604:
$l1 = namespace\__mul32((($l21 & 0xFFFFFFFF)), 696);
namespace\__storeF64((((($l9 + $l1) & 0xFFFFFFFF) + 576) & 0xFFFFFFFF), $l39);
namespace\__storeF64((((((namespace\__loadI32($l29)) + $l1) & 0xFFFFFFFF) + 584) & 0xFFFFFFFF), $l30);
namespace\__storeI328((((((namespace\__loadI32($l29)) + $l1) & 0xFFFFFFFF) + 691) & 0xFFFFFFFF), $l10);
B590:
if ((($l47 === 0))) { goto B630; }
$l1 = (namespace\__loadI3216U($l8 + 156));
if ((($l1 === 0))) { goto B633; }
$l21 = $l1;
$t161 = namespace\__loadF64($l8 + 64);
$l17 = $l52 - $t161;
$l9 = (namespace\__loadI32($l8 + 152));
$l23 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === 0))) { goto B644; }
F686::run($l37, $l23, $l16, $l17);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
continue 1;
}
B644:
namespace\__storeI3216($l8 + 308, $l1);
namespace\__storeI32($l8 + 304, $l9);
B633:
$l1 = (namespace\__loadI32($l8 + 148));
if ((($l1 === 4294967295))) { goto B630; }
$l21 = (namespace\__loadI64($l0 + 2624));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B630; }
$l9 = (namespace\__loadI32($l29));
$l1 = (($l1 * 696) & 0xFFFFFFFF);
if ((((namespace\__loadI64((((($l9 + $l1) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) === 0))) { goto B630; }
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B672; }
namespace\__store24($l8 + 616, 0, $l21, $l9);
namespace\f149(($l8 + 616) & 0xFFFFFFFF, $l21, $l21, 2348511793);
$l9 = (namespace\__loadI32($l8 + 616));
$l21 = (namespace\__loadI64($l8 + 624));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 632)), $l21, $l9);
B672:
$l1 = ($l9 + $l1) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l9 = ($l1 + 248) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l9));
namespace\__storeI64($l9, 0);
$l1 = ($l1 + 256) & 0xFFFFFFFF;
$l44 = (namespace\__loadI64($l1));
namespace\__storeI64($l1, 0);
namespace\__storeI64($l8 + 200, $l44);
namespace\__storeI64($l8 + 192, $l23);
namespace\__storeI64($l8 + 184, $l21);
$l21 = (F148::run(($l8 + 208) & 0xFFFFFFFF, $l29));
$l23 = (namespace\__loadI64($l0 + 2624));
if ((!(($l21 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B462; }
$l1 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B715; }
namespace\__store24($l8 + 616, 0, $l23, $l1);
namespace\f149(($l8 + 616) & 0xFFFFFFFF, $l23, $l23, 2348511793);
$l1 = (namespace\__loadI32($l8 + 616));
$l23 = (namespace\__loadI64($l8 + 624));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 632)), $l23, $l1);
B715:
$l1 = ($l1 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l9 = ($l1 + 240) & 0xFFFFFFFF;
$t188 = namespace\__loadI32($l9);
$l10 = ($l1 + 248) & 0xFFFFFFFF;
$t189 = namespace\__loadI64($l10);
$l1 = ($l1 + 256) & 0xFFFFFFFF;
$t190 = namespace\__loadI64($l1);
F351::run($t188, $t189, $t190);
namespace\__storeI64($l1, (namespace\__loadI64($l8 + 200)));
namespace\__storeI64($l10, (namespace\__loadI64($l8 + 192)));
namespace\__storeI64($l9, (namespace\__loadI64($l8 + 184)));
B630:
$l39 = $l39 + $l18;
F617::run($l0, $l26, ($l8 + 208) & 0xFFFFFFFF);
$l41 = 0;
namespace\__storeI328($l0 + 3270, 0);
$t194 = namespace\__loadF64($l0 + 3144);
namespace\__storeF64($l0 + 3144, $l18 + $t194);
if (($l56)) { goto B755; }
$l40 = $l45;
if (((((int)(($l35 > (0.02)))) === 0))) { continue 4; }
B755:
if ((!(($l45 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B762; }
$t198 = namespace\__loadI64($l8 + 656);
if ((!(($l45 ^ \PHP_INT_MIN) < ($t198 ^ \PHP_INT_MIN)))) { goto B461; }
namespace\__storeI64((((namespace\__loadI32($l8 + 648)) + (((($l45 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
B762:
F485::run($l0);
$t201 = namespace\__loadI6432U($l0 + 3224);
F488::run($l0, $l3, $l4, $l5, $l6, $l7, $t201);
$l40 = $l45;
continue 4;
B471:
namespace\f48(1174255896, 564);
namespace\__trap();
B470:
$l49 = (namespace\__loadF64((((namespace\__loadI32($l8 + 648)) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l18 = $l18 + $l49;
$t204 = namespace\__loadF64($l8 + 496);
F615::run(($l8 + 488) & 0xFFFFFFFF, $l16, $l18 - $t204, $l37, $l29);
F616::run($l0, ($l8 + 488) & 0xFFFFFFFF, $l26);
$t205 = namespace\__loadF64($l8 + 512);
$t206 = $l17 + $l49;
$l49 = $t205;
$l17 = $t206 + $l49;
$l18 = $l18 + $l49;
namespace\f474(($l8 + 592) & 0xFFFFFFFF, ($l8 + 488) & 0xFFFFFFFF);
continue 1;
B469:
break;
}
namespace\f48(1174255896, 642);
namespace\__trap();
B463:
namespace\f48(1174255896, 746);
namespace\__trap();
B462:
namespace\f48(1174255896, 851);
namespace\__trap();
B461:
namespace\f48(1174255896, 898);
namespace\__trap();
B415:
namespace\f45(1174255896, 522);
namespace\__trap();
B352:
namespace\f48(1174255896, 494);
namespace\__trap();
B351:
namespace\f45(1174255896, 428);
namespace\__trap();
B350:
namespace\f45(1174255896, 430);
namespace\__trap();
B349:
namespace\f48(1174255896, 409);
namespace\__trap();
B271:
namespace\f48(1174255896, 247);
namespace\__trap();
B270:
namespace\f48(1174255896, 254);
namespace\__trap();
B250:
namespace\f48(1174255896, 211);
namespace\__trap();
B249:
namespace\__storeI64($l13, 0);
B239:
F485::run($l0);
continue 1;
}
break;
}
break;
}
B142:
namespace\f48(1174255896, 101);
namespace\__trap();
B141:
F659::run($l34, $l33, $l32);
if ((((namespace\__loadI64($l8 + 664)) === 0))) { goto B847; }
namespace\f85((namespace\__loadI6432U($l8 + 648)));
B847:
namespace\f538(0, 0, 0);
B55:
$__bloodpdfEngineG0 = ($l8 + 704) & 0xFFFFFFFF;
}
}
