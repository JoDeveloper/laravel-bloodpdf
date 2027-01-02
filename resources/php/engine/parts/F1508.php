<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1508 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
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
$l12 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (namespace\__loadI328U($l9 + 3));
if ((($l13 === 0))) { goto B54; }
$l14 = (namespace\__loadF64($l5 + 16));
if ((($l14 <= (0.0)))) { goto B54; }
$l15 = (namespace\__loadF64($l5 + 24));
if ((($l15 <= (0.0)))) { goto B54; }
$l16 = $l4 & 1;
if (($l16)) { goto B67; }
if (((((int)(($l10 <= (0.25)))) === 0))) { goto B67; }
F1507::run($l0, $l1, $l2, $l3, $l5, $l7, $l9, $l11);
goto B54;
B67:
$l17 = (namespace\__loadF64($l5));
if ((($l16 === 0))) { goto B79; }
$l18 = $l17;
$l19 = (namespace\__loadF64($l8));
if ((($l17 < $l19))) { goto B83; }
$l18 = $l17;
if ((($l19 != $l19))) { goto B83; }
$l18 = $l19;
if ((($l17 != $l19))) { goto B83; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1];
B83:
$l20 = (namespace\__loadF64($l5 + 8));
$l21 = $l20;
$l22 = (namespace\__loadF64($l8 + 8));
if ((($l20 < $l22))) { goto B99; }
$l21 = $l20;
if ((($l22 != $l22))) { goto B99; }
$l21 = $l22;
if ((($l20 != $l22))) { goto B99; }
$l21 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) | (\unpack('q', \pack('e', $l20))[1]))))[1];
B99:
$l14 = $l14 + $l17;
$t19 = namespace\__loadF64($l8 + 16);
$l17 = $l19 + $t19;
if ((($l14 > $l17))) { goto B112; }
if ((($l17 != $l17))) { goto B112; }
if ((($l14 == $l17))) { goto B120; }
$l14 = $l17;
goto B112;
B120:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
B112:
$l15 = $l15 + $l20;
$t23 = namespace\__loadF64($l8 + 24);
$l17 = $l22 + $t23;
if ((($l15 > $l17))) { goto B78; }
if ((($l17 != $l17))) { goto B78; }
if ((($l15 == $l17))) { goto B135; }
$l15 = $l17;
goto B78;
B135:
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
goto B78;
B79:
$l14 = $l14 + $l17;
$l21 = (namespace\__loadF64($l5 + 8));
$l15 = $l15 + $l21;
$l18 = $l17;
B78:
$l23 = 0.0;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B153; }
if (((((int)(($l10 < (1.0E+30)))) === 0))) { goto B153; }
$l19 = (\ceil(($l10 * (3.0)))) + (1.0);
$l22 = $l14 + $l19;
$l20 = $l21 - $l19;
$l24 = $l18 - $l19;
$l25 = 0.0;
$l14 = 0.0;
$l17 = 0.0;
if (((((int)(((\abs(((namespace\__loadF64($l1)) + (-1.0)))) < (1.0E-5)))) === 0))) { goto B165; }
$l14 = 0.0;
$l17 = 0.0;
if (((((int)(((\abs(((namespace\__loadF64($l1 + 24)) + (-1.0)))) < (1.0E-5)))) === 0))) { goto B165; }
$l14 = 0.0;
$l17 = 0.0;
if (((((int)(((\abs((namespace\__loadF64($l1 + 8)))) < (1.0E-5)))) === 0))) { goto B165; }
$l14 = 0.0;
$l17 = 0.0;
if (((((int)(((\abs((namespace\__loadF64($l1 + 16)))) < (1.0E-5)))) === 0))) { goto B165; }
$l14 = (namespace\__loadF64($l1 + 32));
$t39 = namespace\__loadF64($l1 + 40);
$l17 = -$t39;
B165:
$l21 = ((\floor((namespace\__fdiv(($l20 + $l17), (0.48))))) * (0.48)) - $l17;
$l26 = 0;
$l18 = ((\floor((namespace\__fdiv(($l24 + $l14), (0.48))))) * (0.48)) - $l14;
$l23 = (((\ceil((namespace\__fdiv(($l22 + $l14), (0.48))))) * (0.48)) - $l14) - $l18;
if (((((int)(($l23 < (1.0E+30)))) === 0))) { goto B192; }
if (((((int)(($l23 > (0.0)))) === 0))) { goto B192; }
$l27 = (((\ceil((namespace\__fdiv((($l15 + $l19) + $l17), (0.48))))) * (0.48)) - $l17) - $l21;
if (((((int)(($l27 > (0.0)))) === 0))) { goto B192; }
if (((((int)(($l27 < (1.0E+30)))) === 0))) { goto B192; }
$l14 = $l23;
if ((($l23 > $l27))) { goto B205; }
if ((($l23 == $l27))) { goto B208; }
$l14 = $l27;
goto B205;
B208:
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
B205:
$l15 = ((($l23 * $l27) <= (60000.0))) ? (1200.0) : (512.0);
$l17 = 1.0;
if ((($l14 < (1.0)))) { goto B218; }
if ((($l14 != $l14))) { goto B218; }
$l17 = $l14;
if ((($l14 != (1.0)))) { goto B218; }
$l17 = 1.0;
B218:
$l14 = 4.166666666666667;
$l17 = namespace\__fdiv($l15, $l17);
if ((($l17 > (4.166666666666667)))) { goto B191; }
$l25 = 0.0;
$l14 = $l17;
if ((($l17 > (0.0)))) { goto B191; }
B192:
$l23 = 0.0;
$l27 = 0.0;
goto B152;
B191:
$l28 = namespace\__sat_u64((\floor((($l27 * $l14) + (0.5)))));
$l29 = (((2 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : 2;
$l28 = namespace\__sat_u64($l15);
$l26 = ((($l29 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l29 : $l28;
$l25 = namespace\__fdiv((namespace\__u64tof($l26)), $l27);
$l29 = namespace\__sat_u64((\floor((($l23 * $l14) + (0.5)))));
$l29 = (((2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l29 : 2;
$l29 = ((($l29 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l29 : $l28;
$l30 = namespace\__fdiv((namespace\__u64tof($l29)), $l23);
goto B151;
B153:
$l26 = 0;
$l27 = 0.0;
$l25 = 0.0;
B152:
$l30 = 0.0;
$l29 = 0;
B151:
if ((($l29 === 0))) { goto B54; }
$l19 = 0.0;
$l14 = (namespace\__loadF64($l6 + 8));
$l17 = (namespace\__loadF64($l6));
$l15 = (namespace\__loadF64($l8 + 8));
$l31 = (namespace\__loadF64($l8));
$l32 = (namespace\__loadF64($l8 + 24));
$l33 = (namespace\__loadF64($l8 + 16));
$l22 = 0.0;
$l20 = 0.0;
$l24 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = (namespace\__loadF64($l6 + 16));
$l39 = (namespace\__loadF64($l6 + 24));
$l6 = ((int)(($l38 > (0.0)))) & ((int)(($l39 > (0.0))));
if ((($l6 !== 1))) { goto B281; }
F1539::run(($l12 + 24) & 0xFFFFFFFF, $l7, $l38, $l39, $l30, $l25);
$l19 = (namespace\__loadF64($l12 + 80));
$l22 = (namespace\__loadF64($l12 + 72));
$l20 = (namespace\__loadF64($l12 + 64));
$l24 = (namespace\__loadF64($l12 + 56));
$l34 = (namespace\__loadF64($l12 + 48));
$l35 = (namespace\__loadF64($l12 + 40));
$l36 = (namespace\__loadF64($l12 + 32));
$l37 = (namespace\__loadF64($l12 + 24));
B281:
namespace\f20($l12, $l29, 0, $l26, 0);
if (((((int)(((namespace\__loadI64($l12 + 8)) === 0))) === 0))) { goto B308; }
$l40 = $l14 - $l21;
$l41 = $l17 - $l18;
$l42 = $l15 - $l21;
$l43 = $l31 - $l18;
$l17 = ($l38 + $l17) - $l18;
$l15 = ($l15 + $l32) - $l21;
$l32 = ($l31 + $l33) - $l18;
$l14 = ($l39 + $l14) - $l21;
$l44 = (namespace\__loadI64($l12));
$l45 = (int)(($l44 === 0));
if ((($l45 === 0))) { goto B321; }
$l46 = 0;
$l7 = 1299584;
goto B320;
B321:
$l46 = ((namespace\f266($l44, 8, 988435191)) & 0xFFFFFFFF);
$l7 = $l46;
B320:
$l31 = $l25 * $l40;
$l38 = $l30 * $l41;
$l40 = $l25 * $l42;
$l41 = $l30 * $l43;
$l39 = $l30 * $l17;
$l42 = $l25 * $l15;
$l43 = $l30 * $l32;
$l32 = $l25 * $l14;
$l16 = ($l29 & 0xFFFFFFFF);
$l47 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l48 = 0;
$l8 = $l4 & 1;
$l4 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 === $l26))) { goto B351; }
$l17 = (namespace\__u64tof($l48)) + (0.5);
$l28 = 0;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l28))) { goto B350; }
$l14 = (namespace\__u64tof($l28)) + (0.5);
if ((($l8 === 0))) { goto B364; }
$l15 = (F1546::run($l14, $l17, $l41, $l40, $l43, $l42, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0));
if (((((int)(($l15 > (0.0)))) === 0))) { goto B362; }
$l33 = 0.0;
if ((($l6 === 0))) { goto B372; }
$l33 = (F1546::run($l14, $l17, $l38, $l31, $l39, $l32, $l37, $l36, $l35, $l34, $l24, $l20, $l22, $l19));
B372:
$l14 = $l15 * ((1.0) - $l33);
goto B363;
B364:
$l14 = (F1546::run($l14, $l17, $l38, $l31, $l39, $l32, $l37, $l36, $l35, $l34, $l24, $l20, $l22, $l19));
B363:
namespace\__storeF64($l5, $l14);
B362:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B351:
$l48 = 0;
namespace\__storeI64($l12 + 120, 0);
namespace\__storeI64($l12 + 128, 0);
namespace\__storeI64($l12 + 136, 0);
namespace\__storeI64($l12 + 144, 0);
namespace\__storeI64($l12 + 88, 0);
namespace\__storeI64($l12 + 96, 0);
namespace\__storeI64($l12 + 104, 0);
namespace\__storeI64($l12 + 112, 0);
$l14 = $l10 * $l30;
if ((($l45 === 0))) { goto B402; }
$l49 = 0;
goto B401;
B402:
$l49 = ((namespace\f266($l44, 8, 629624715)) & 0xFFFFFFFF);
B401:
$l17 = $l10 * $l25;
$l50 = ((($l29 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN))) ? $l26 : $l29;
$l51 = (namespace\f266($l50, 8, 629624715));
$l52 = (namespace\f266($l50, 8, 629624715));
$l53 = (namespace\f266($l50, 8, 629624715));
F1547::run(($l12 + 120) & 0xFFFFFFFF, $l14);
$l54 = (namespace\__loadI32($l12 + 120));
$l55 = (namespace\__loadI64($l12 + 128));
$l56 = (($l55 === 0)) ? 1299584 : $l54;
$l57 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l6 = ($l51 & 0xFFFFFFFF);
$l4 = ($l52 & 0xFFFFFFFF);
$l58 = ($l53 & 0xFFFFFFFF);
$l59 = (namespace\__loadI64($l12 + 144));
$l60 = (namespace\__loadI64($l12 + 136));
$l47 = $l49;
$l61 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l26))) { goto B441; }
$l61 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
$l28 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l28))) { goto B440; }
if ((!namespace\__ltu64(((\is_int($v64 = $l48 + $l28) ? $v64 : namespace\__add64($l48, $l28))), $l44))) { goto B438; }
$t94 = namespace\__loadF64((($l7 + $l5) & 0xFFFFFFFF));
namespace\__storeF64((($l6 + $l5) & 0xFFFFFFFF), $t94);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
continue 1;
}
B441:
if ((($l60 === 0))) { goto B460; }
namespace\f80($l54);
B460:
F1547::run(($l12 + 88) & 0xFFFFFFFF, $l17);
$l55 = (namespace\__loadI64($l12 + 112));
$l59 = (namespace\__loadI64($l12 + 104));
$l61 = (namespace\__loadI64($l12 + 96));
$l62 = (namespace\__loadI32($l12 + 88));
$l54 = 0;
if (($l45)) { goto B475; }
$l54 = ((namespace\f266($l44, 1, 629624715)) & 0xFFFFFFFF);
B475:
$l56 = (($l61 === 0)) ? 1299584 : $l62;
$l7 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$l48 = 0;
$l47 = $l54;
$l57 = $l49;
goto B439;
B440:
F1548::run($l6, $l50, $l4, $l50, $l58, $l50, $l29, $l14, $l56, $l55, $l59);
$l28 = $l29;
$l5 = $l47;
$l8 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B437; }
namespace\__storeF64($l5, (namespace\__loadF64($l8)));
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
B439:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l48 === $l29))) { goto B510; }
$l28 = $l26;
$l5 = $l57;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B509; }
namespace\__storeF64($l8, (namespace\__loadF64($l5)));
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
B510:
if ((($l59 === 0))) { goto B528; }
namespace\f80($l62);
B528:
namespace\f80($l53 & 4294967295);
namespace\f80($l52 & 4294967295);
namespace\f80($l51 & 4294967295);
if (($l45)) { goto B508; }
namespace\f80($l49);
namespace\f80($l46);
$l7 = $l54;
goto B507;
B509:
F1548::run($l6, $l50, $l4, $l50, $l58, $l50, $l26, $l17, $l56, $l61, $l55);
$l28 = $l26;
$l5 = $l4;
$l8 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B506; }
$l14 = \floor((namespace\f290(((namespace\__loadF64($l5)) * (255.0)) + (0.5), 0.0, 255.0)));
namespace\__storeI328($l8, (($l14 > (255.0))) ? 255 : ((($l14 >= (0.0))) ? (namespace\__sat_u32($l14)) : 0));
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + $l16) & 0xFFFFFFFF;
continue 1;
}
B508:
$l7 = 1299584;
B507:
F407::run($l3, $l2);
$l48 = -3750763034362895579;
$l50 = -8925532866252464924;
$l28 = $l44;
$l5 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B568; }
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l61 = (namespace\__loadI648U($l5));
$l48 = namespace\__mul64(($l48 ^ $l61), 1099511628211);
$l50 = namespace\__mul64((($l50 ^ $l61) ^ 165), 1099511628211);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B568:
$l16 = (namespace\__loadI328U($l9 + 1));
$l4 = (namespace\__loadI328U($l9));
$l47 = (namespace\__loadI328U($l9 + 2));
$l57 = ((($l16 << (8 & 31)) & 0xFFFFFFFF) | (($l4 << (16 & 31)) & 0xFFFFFFFF)) | $l47;
$l58 = ($l0 + 152) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l0 + 152));
$l61 = (namespace\__loadI64($l0 + 160));
$l6 = 0;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l8 + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l28))) { goto B597; }
if ((((namespace\__loadI64($l5)) !== $l29))) { goto B606; }
if ((((namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF))) !== $l26))) { goto B606; }
if ((((namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF))) !== $l48))) { goto B606; }
if ((((namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF))) === $l50))) { goto B605; }
B606:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 1;
B605:
break;
}
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l6 = (namespace\__loadI32($l5 + 36));
if ((((namespace\__loadI32($l5 + 32)) !== $l57))) { continue 1; }
break;
}
$l8 = (namespace\__loadI32($l5 + 40));
if (($l8)) { goto B596; }
B597:
if (($l6)) { goto B639; }
namespace\f93(($l12 + 120) & 0xFFFFFFFF, 180);
F1401::run(($l12 + 120) & 0xFFFFFFFF, $l29, $l26);
$l5 = (namespace\__loadI328U($l0 + 204));
namespace\f94(($l12 + 120) & 0xFFFFFFFF, ($l5) ? 1088737 : 1057839, ($l5) ? 44 : 62);
$l5 = (namespace\__loadI32($l12 + 120));
$l28 = (namespace\__loadI64($l12 + 128));
$l6 = (F409::run($l0, (($l28 === 0)) ? 1299584 : $l5, $l28, $l7, $l44, 1));
if ((((namespace\__loadI64($l12 + 136)) === 0))) { goto B639; }
namespace\f80($l5);
B639:
namespace\__storeI328($l12 + 159, $l47);
namespace\__storeI328($l12 + 158, $l16);
namespace\__storeI328($l12 + 157, $l4);
namespace\f93(($l12 + 88) & 0xFFFFFFFF, 160);
F1401::run(($l12 + 88) & 0xFFFFFFFF, 1, 1);
F410::run(($l12 + 88) & 0xFFFFFFFF, 1225944, $l6);
$l5 = (namespace\__loadI32($l12 + 88));
$l28 = (namespace\__loadI64($l12 + 96));
$l8 = (F409::run($l0, (($l28 === 0)) ? 1299584 : $l5, $l28, ($l12 + 157) & 0xFFFFFFFF, 3, 0));
if ((((namespace\__loadI64($l12 + 104)) === 0))) { goto B670; }
namespace\f80($l5);
B670:
$t145 = namespace\__loadI64($l0 + 160);
if ((((511 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN)))) { goto B596; }
$l5 = (namespace\f69($l58, 48, 1876720647));
namespace\__storeI32($l5 + 40, $l8);
namespace\__storeI32($l5 + 36, $l6);
namespace\__storeI32($l5 + 32, $l57);
namespace\__storeI64($l5 + 24, $l50);
namespace\__storeI64($l5 + 16, $l48);
namespace\__storeI64($l5 + 8, $l26);
namespace\__storeI64($l5, $l29);
B596:
$l6 = ($l1 + 168) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l1 + 168));
$l29 = (namespace\__loadI64($l1 + 176));
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === $l28))) { goto B696; }
if ((((namespace\__loadI32($l5)) !== $l8))) { goto B701; }
$l29 = $l28;
goto B695;
B701:
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
continue 1;
}
B696:
namespace\__storeI32((namespace\f69($l6, 4, 1876720647)), $l8);
B695:
namespace\f94($l2, 1094942, 2);
if ((($l13 === 255))) { goto B717; }
$l14 = namespace\__fdiv(((float)$l13), (255.0));
$t155 = F932::run($l0, $l1, $l14, $l14);
F1501::run($l2, $t155);
B717:
F741::run($l2, $l23);
namespace\f94($l2, 1094828, 5);
F741::run($l2, $l27);
namespace\f95($l2, 32);
F741::run($l2, $l18);
namespace\f95($l2, 32);
F741::run($l2, ($l11 - $l21) - $l27);
namespace\f94($l2, 1055730, 7);
F738::run($l2, $l29);
namespace\f94($l2, 1095775, 6);
F408::run($l3);
namespace\__fill($__bloodpdfEngineM, $l3, 0, 59);
if (($l45)) { goto B54; }
namespace\f80($l54);
goto B54;
B506:
$l47 = ($l47 + 1) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
continue 1;
}
B438:
namespace\f48(314812357, 43);
namespace\__trap();
B437:
$l47 = ($l47 + $l57) & 0xFFFFFFFF;
$l48 = (\is_int($v64 = $l48 + $l29) ? $v64 : namespace\__add64($l48, $l29));
$l7 = ($l7 + $l57) & 0xFFFFFFFF;
continue 1;
}
B350:
$l4 = ($l4 + $l47) & 0xFFFFFFFF;
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : namespace\__add64($l48, 1));
continue 1;
}
B308:
namespace\f45(494217595, 212);
namespace\__trap();
B54:
$__bloodpdfEngineG0 = ($l12 + 160) & 0xFFFFFFFF;
}
}
