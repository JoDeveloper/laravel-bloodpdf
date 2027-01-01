<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1195 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l6 = ($__bloodpdfEngineG0 - 3936) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__storeI64($l6 + 548, 0);
namespace\__storeI32($l6 + 544, 1097352);
namespace\__storeI64($l6 + 556, 0);
namespace\__storeI32($l6 + 564, 0);
$l7 = ($l1 + 2304) & 0xFFFFFFFF;
$l8 = ($l1 + 2432) & 0xFFFFFFFF;
$l9 = ($l1 + 2560) & 0xFFFFFFFF;
$l10 = ($l1 + 1472) & 0xFFFFFFFF;
$l11 = (($l6 + 3888) & 0xFFFFFFFF) | 4;
$l12 = ($l6 + 480) & 0xFFFFFFFF;
$l13 = (($l6 + 3792) & 0xFFFFFFFF) | 4;
$l14 = (($l6 + 592) & 0xFFFFFFFF) | 4;
$l15 = (($l6 + 640) & 0xFFFFFFFF) | 4;
$l16 = (($l6 + 616) & 0xFFFFFFFF) | 4;
$l17 = ($l6 + 3864) & 0xFFFFFFFF;
$l18 = ($l6 + 456) & 0xFFFFFFFF;
$l19 = ($l6 + 432) & 0xFFFFFFFF;
$l20 = ($l6 + 408) & 0xFFFFFFFF;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l4))) { goto B67; }
$l22 = ($l21 & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l1 + 3669)) !== 1))) { goto B71; }
F2024::run(($l6 + 352) & 0xFFFFFFFF, ($l3 + ((($l22 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l6 + 368));
namespace\__storeI64($l6 + 528, $l23);
$l24 = (namespace\__loadI64($l6 + 360));
namespace\__storeI64($l6 + 520, $l24);
namespace\__storeI64($l6 + 512, (namespace\__loadI64($l6 + 352)));
$l24 = (($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $l24;
if ((($l23 < 1))) { goto B85; }
namespace\f64(($l6 + 512) & 0xFFFFFFFF);
B85:
if ((($l24 === 0))) { goto B71; }
namespace\__storeI328($l1 + 3670, 1);
B71:
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
$l22 = ($l3 + ((($l22 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((((namespace\__loadI328U($l22)) + 4294967284) & 0xFFFFFFFF) & 255) > 2))) { goto B95; }
namespace\__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, $l22, 112);
F878::run(($l6 + 664) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l6 + 400) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 112);
namespace\__storeI328($l1 + 3664, 1);
$t11 = ((namespace\__loadI328U($l6 + 400)) + 4294967284) & 0xFFFFFFFF;
if ($t11 === 0) { goto B106; } elseif ($t11 === 1) { goto B105; } elseif ($t11 === 2) { goto B104; } else { goto B62; }
B106:
$l22 = (namespace\__loadI328U($l6 + 480));
F2025::run(($l6 + 56) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
$l24 = (namespace\__loadI64($l6 + 72));
namespace\__storeI64($l6 + 680, $l24);
$l23 = (namespace\__loadI64($l6 + 64));
namespace\__storeI64($l6 + 672, $l23);
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l6 + 56)));
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l23) === 0))) { goto B54; }
if (((((F299::run($l18, 1228440)) & 1) === 0))) { goto B124; }
$l23 = (F378::run($l7, ($l6 + 664) & 0xFFFFFFFF));
$l25 = (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((($l24 < 1))) { goto B131; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
B131:
F807::run(($l6 + 8) & 0xFFFFFFFF, $l22, ((($l23 & 255) === 0)) ? 0 : $l25);
$l24 = (namespace\__loadI64($l6 + 24));
$l23 = (namespace\__loadI64($l6 + 16));
$l22 = (namespace\__loadI32($l6 + 12));
$l25 = (namespace\__loadI32($l6 + 8));
goto B51;
B124:
F2026::run($l1);
$l23 = (F378::run($l9, ($l6 + 664) & 0xFFFFFFFF));
if ((($l24 < 1))) { goto B150; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
B150:
if (((($l23 & 255) !== 1))) { goto B62; }
F2027::run(($l6 + 3912) & 0xFFFFFFFF, $l10, $l1, (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF), $l18);
$l23 = (namespace\__loadI64($l6 + 3920));
if ((($l23 === 0))) { goto B160; }
$l26 = (namespace\__loadI32($l6 + 3912));
$l25 = (namespace\__loadI32((((($l26 + (((($l23 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
if (((((int)(((namespace\__loadI64($l6 + 3928)) === 0))) === 0))) { goto B159; }
goto B158;
B160:
$l25 = 0;
if ((((namespace\__loadI64($l6 + 3928)) === 0))) { goto B158; }
$l26 = (namespace\__loadI32($l6 + 3912));
B159:
namespace\f85($l26);
B158:
F807::run(($l6 + 32) & 0xFFFFFFFF, $l22, $l25);
$l24 = (namespace\__loadI64($l6 + 48));
$l23 = (namespace\__loadI64($l6 + 40));
$l22 = (namespace\__loadI32($l6 + 36));
$l25 = (namespace\__loadI32($l6 + 32));
goto B51;
B105:
$l22 = (namespace\__loadI328U($l6 + 504));
F2025::run(($l6 + 128) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
$l24 = (namespace\__loadI64($l6 + 144));
namespace\__storeI64($l6 + 680, $l24);
$l23 = (namespace\__loadI64($l6 + 136));
namespace\__storeI64($l6 + 672, $l23);
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l6 + 128)));
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l23) === 0))) { goto B55; }
if (((((F299::run($l18, 1228440)) & 1) === 0))) { goto B207; }
$l23 = (F378::run($l7, ($l6 + 664) & 0xFFFFFFFF));
$l25 = (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((($l24 < 1))) { goto B214; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
B214:
F807::run(($l6 + 80) & 0xFFFFFFFF, $l22, ((($l23 & 255) === 0)) ? 0 : $l25);
$l24 = (namespace\__loadI64($l6 + 96));
$l23 = (namespace\__loadI64($l6 + 88));
$l22 = (namespace\__loadI32($l6 + 84));
$l25 = (namespace\__loadI32($l6 + 80));
goto B51;
B207:
F2026::run($l1);
$l23 = (F378::run($l9, ($l6 + 664) & 0xFFFFFFFF));
if ((($l24 < 1))) { goto B233; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
B233:
if (((($l23 & 255) !== 1))) { goto B62; }
F2027::run(($l6 + 3912) & 0xFFFFFFFF, $l10, $l1, (((($l23 >> 32) & 4294967295)) & 0xFFFFFFFF), $l18);
$l23 = 0;
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI32($l11 + 16, 0);
namespace\__storeI32($l6 + 3888, 1097352);
$l27 = (namespace\__loadI64($l6 + 3920));
$l28 = (namespace\__loadI32($l6 + 3912));
$l25 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === $l23))) { goto B255; }
if ((($l23 === 0))) { goto B258; }
$t61 = namespace\__loadI32($l6 + 480);
$l24 = (namespace\__loadI64($l6 + 496));
$l26 = (int)(($l24 < -6917529027641081856));
$t63 = namespace\__loadI64($l6 + 488);
F92::run(($l6 + 3888) & 0xFFFFFFFF, ($l26) ? $l12 : $t61, ($l26) ? (((($l24 >> 56) & 255)) & 31) : $t63, 2494144429);
B258:
$t64 = namespace\__loadI32($l25);
F807::run(($l6 + 104) & 0xFFFFFFFF, $l22, $t64);
$l24 = (namespace\__loadI64($l6 + 120));
namespace\__storeI64($l6 + 3832, $l24);
$l29 = (namespace\__loadI64($l6 + 112));
namespace\__storeI64($l6 + 3824, $l29);
$l30 = (namespace\__loadI32($l6 + 108));
namespace\__storeI32($l6 + 3820, $l30);
$l26 = (namespace\__loadI32($l6 + 104));
namespace\__storeI32($l6 + 3816, $l26);
$l31 = (namespace\__loadI64($l6 + 3904));
$t70 = namespace\__loadI64($l6 + 3896);
if ((((int)(($l31 !== (PHP_INT_MIN)))) & ((int)((($l31 | $t70) !== 0))))) { goto B254; }
if ((namespace\__ltu64(-6917529027641081857, $l24))) { goto B254; }
namespace\__storeI64($l6 + 3904, $l24);
namespace\__storeI64($l6 + 3896, $l29);
namespace\__storeI32($l6 + 3892, $l30);
namespace\__storeI32($l6 + 3888, $l26);
goto B253;
B255:
if ((((namespace\__loadI64($l6 + 3928)) === 0))) { goto B295; }
namespace\f85($l28);
B295:
$l24 = (namespace\__loadI64($l6 + 3904));
$l23 = (namespace\__loadI64($l6 + 3896));
$l22 = (namespace\__loadI32($l6 + 3892));
$l25 = (namespace\__loadI32($l6 + 3888));
goto B51;
B254:
$l30 = (int)(($l24 < -6917529027641081856));
F92::run(($l6 + 3888) & 0xFFFFFFFF, ($l30) ? (($l6 + 3816) & 0xFFFFFFFF) : $l26, ($l30) ? (((($l24 >> 56) & 255)) & 31) : $l29, 2494144429);
if ((($l24 < 1))) { goto B253; }
if ((((namespace\__loadI64($l6 + 3832)) < 1))) { goto B253; }
namespace\f64(($l6 + 3816) & 0xFFFFFFFF);
B253:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l25 = ($l25 + 4) & 0xFFFFFFFF;
continue 1;
}
B104:
$l22 = (namespace\__loadI328U($l6 + 456));
F2025::run(($l6 + 328) & 0xFFFFFFFF, $l10, $l5, $l20, $l19);
$l24 = (namespace\__loadI64($l6 + 344));
namespace\__storeI64($l6 + 3928, $l24);
$l23 = (namespace\__loadI64($l6 + 336));
namespace\__storeI64($l6 + 3920, $l23);
namespace\__storeI64($l6 + 3912, (namespace\__loadI64($l6 + 328)));
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l23) === 0))) { goto B56; }
F2026::run($l1);
$l23 = (F378::run($l9, ($l6 + 3912) & 0xFFFFFFFF));
if (((($l23 & 255) !== 1))) { goto B66; }
$l23 = (($l23 >> 32) & 4294967295);
if ((($l24 < 1))) { goto B344; }
namespace\f64(($l6 + 3912) & 0xFFFFFFFF);
B344:
$l25 = ($l23 & 0xFFFFFFFF);
$t90 = $l22;
if ($t90 === 0) { goto B65; } elseif ($t90 === 1) { goto B350; } elseif ($t90 === 2) { goto B63; } elseif ($t90 === 3) { goto B64; } else { goto B65; }
B350:
F880::run(($l6 + 200) & 0xFFFFFFFF, $l1, $l25);
$l23 = (namespace\__loadI64($l6 + 200));
if (((($l23 & 255) === 1))) { goto B60; }
goto B62;
B95:
namespace\__storeI32($l6 + 540, (namespace\__loadI32($l1 + 3600)));
F882::run($l1, $l2, $l22, $l5, 0, 1, ($l6 + 540) & 0xFFFFFFFF, ($l6 + 544) & 0xFFFFFFFF);
namespace\__storeI32($l1 + 3600, (namespace\__loadI32($l6 + 540)));
continue 1;
B67:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 560)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 552)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 544)));
$__bloodpdfEngineG0 = ($l6 + 3936) & 0xFFFFFFFF;
return;
B66:
$t98 = namespace\__loadI32($l1 + 2512);
$t99 = namespace\__loadI64($l1 + 2520);
$l23 = (F530::run($l8, $t98, $t99, ($l6 + 3912) & 0xFFFFFFFF));
$t101 = namespace\__loadI64($l1 + 2544);
$l25 = (int)(!(($l23 ^ \PHP_INT_MIN) < ($t101 ^ \PHP_INT_MIN)));
if (($l25)) { goto B377; }
$l26 = ((namespace\__loadI32($l1 + 2536)) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l26)));
namespace\__storeI64($l6 + 672, (namespace\__loadI64($l26 + 8)));
$l23 = (namespace\__loadI64($l26 + 16));
namespace\__storeI64($l6 + 680, $l23);
if ((($l23 > 0))) { goto B396; }
if ((($l23 !== -5764607523034234880))) { goto B395; }
B396:
namespace\f73(($l6 + 664) & 0xFFFFFFFF);
B395:
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l6 + 680)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l6 + 672)));
namespace\__storeI64($l17, (namespace\__loadI64($l6 + 664)));
B377:
if ((($l24 >= 1))) { goto B58; }
goto B57;
B65:
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI32($l13 + 16, 0);
namespace\__storeI32($l6 + 3792, 1097352);
F470::run($l10, $l25, ($l6 + 3792) & 0xFFFFFFFF, 0);
namespace\f65(($l6 + 152) & 0xFFFFFFFF, ($l6 + 3792) & 0xFFFFFFFF);
namespace\__storeI64($l6 + 608, (namespace\__loadI64($l6 + 168)));
namespace\__storeI64($l6 + 600, (namespace\__loadI64($l6 + 160)));
namespace\__storeI64($l6 + 592, (namespace\__loadI64($l6 + 152)));
if ((((namespace\__loadI64($l6 + 3808)) < 1))) { goto B59; }
namespace\f64(($l6 + 3792) & 0xFFFFFFFF);
goto B59;
B64:
namespace\__storeI64($l15, 0);
namespace\__storeI64($l15 + 8, 0);
namespace\__storeI32($l15 + 16, 0);
namespace\__storeI32($l6 + 640, 1097352);
F470::run($l10, $l25, ($l6 + 640) & 0xFFFFFFFF, 0);
namespace\f65(($l6 + 280) & 0xFFFFFFFF, ($l6 + 640) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l6 + 296));
$l24 = (namespace\__loadI64($l6 + 288));
$l25 = (namespace\__loadI32($l6 + 284));
$l22 = (namespace\__loadI32($l6 + 280));
if ((((namespace\__loadI64($l6 + 656)) < 1))) { goto B447; }
namespace\f64(($l6 + 640) & 0xFFFFFFFF);
B447:
namespace\__storeI32($l6 + 668, $l25);
namespace\__storeI32($l6 + 664, $l22);
namespace\__storeI64($l6 + 680, $l23);
namespace\__storeI64($l6 + 672, $l24);
$l25 = (int)(($l23 < -6917529027641081856));
$l24 = ($l25) ? (((($l23 >> 56) & 255)) & 31) : $l24;
if ((($l24 === 0))) { goto B458; }
F158::run(($l6 + 3840) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 0);
namespace\__storeI32($l6 + 572, 0);
namespace\__storeI64($l6 + 584, (($l23 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l6 + 568, ($l25) ? (($l6 + 664) & 0xFFFFFFFF) : $l22);
namespace\__storeI64($l6 + 576, $l24);
$l23 = (namespace\__loadI64($l6 + 3848));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B457; }
namespace\f48(1247072214, 277);
namespace\__trap();
B458:
if ((($l23 < 1))) { goto B62; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
goto B62;
B457:
namespace\f521(($l6 + 256) & 0xFFFFFFFF, ($l6 + 568) & 0xFFFFFFFF, 0, $l23, 0, 2494144429);
$l24 = (namespace\__loadI64($l6 + 256));
namespace\__storeI64($l6 + 3816, $l24);
$l23 = (namespace\__loadI64($l6 + 272));
namespace\__storeI64($l6 + 3832, $l23);
$l29 = (namespace\__loadI64($l6 + 264));
namespace\__storeI64($l6 + 3824, $l29);
namespace\__storeI64($l6 + 608, $l23);
namespace\__storeI64($l6 + 592, $l24);
namespace\__storeI64($l6 + 600, $l29);
if ((($l23 > 0))) { goto B494; }
if ((($l23 !== -5764607523034234880))) { goto B493; }
B494:
namespace\f73(($l6 + 592) & 0xFFFFFFFF);
B493:
if ((($l23 < 1))) { goto B502; }
namespace\f64(($l6 + 3816) & 0xFFFFFFFF);
B502:
if ((((namespace\__loadI64($l6 + 680)) < 1))) { goto B59; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
goto B59;
B63:
F881::run(($l6 + 240) & 0xFFFFFFFF, $l1, $l25);
$l23 = (namespace\__loadI64($l6 + 240));
if (((($l23 & 255) !== 1))) { goto B62; }
$l23 = (($l23 >> 32) & 4294967295);
$t138 = namespace\__loadI64($l1 + 264);
if (((($l23 ^ \PHP_INT_MIN) < ($t138 ^ \PHP_INT_MIN)))) { goto B61; }
namespace\f48(1247072214, 240);
namespace\__trap();
B62:
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI32($l14 + 16, 0);
namespace\__storeI32($l6 + 592, 1097352);
goto B59;
B61:
$t140 = namespace\__loadI32($l1 + 256);
namespace\__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, ($t140 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 664) & 0xFFFFFFFF);
$t141 = namespace\__loadI32($l6 + 2808);
$l23 = (namespace\__loadI64($l6 + 2816));
F2028::run(($l6 + 216) & 0xFFFFFFFF, $l1, ($l6 + 664) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $t141, $l23, $l25);
namespace\__storeI64($l6 + 608, (namespace\__loadI64($l6 + 232)));
namespace\__storeI64($l6 + 600, (namespace\__loadI64($l6 + 224)));
namespace\__storeI64($l6 + 592, (namespace\__loadI64($l6 + 216)));
namespace\f865(($l6 + 664) & 0xFFFFFFFF);
goto B59;
B60:
$l23 = (($l23 >> 32) & 4294967295);
$t146 = namespace\__loadI64($l1 + 264);
if (((($l23 ^ \PHP_INT_MIN) < ($t146 ^ \PHP_INT_MIN)))) { goto B547; }
namespace\f48(1247072214, 217);
namespace\__trap();
B547:
$t148 = namespace\__loadI32($l1 + 256);
namespace\__copy($__bloodpdfEngineM, ($l6 + 664) & 0xFFFFFFFF, ($t148 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 664) & 0xFFFFFFFF);
$t149 = namespace\__loadI32($l6 + 2808);
$l23 = (namespace\__loadI64($l6 + 2816));
F2028::run(($l6 + 176) & 0xFFFFFFFF, $l1, ($l6 + 664) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $t149, $l23, $l25);
namespace\__storeI64($l6 + 608, (namespace\__loadI64($l6 + 192)));
namespace\__storeI64($l6 + 600, (namespace\__loadI64($l6 + 184)));
namespace\__storeI64($l6 + 592, (namespace\__loadI64($l6 + 176)));
namespace\f865(($l6 + 664) & 0xFFFFFFFF);
B59:
$l24 = (namespace\__loadI64($l6 + 608));
$l23 = (namespace\__loadI64($l6 + 600));
$l22 = (namespace\__loadI32($l6 + 596));
$l25 = (namespace\__loadI32($l6 + 592));
goto B51;
B58:
namespace\f64(($l6 + 3912) & 0xFFFFFFFF);
B57:
if ((($l25 === 0))) { goto B582; }
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
goto B52;
B582:
namespace\__storeI64($l6 + 680, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l6 + 672, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l6 + 664, (namespace\__loadI64($l17)));
$t162 = $l22;
if ($t162 === 0) { goto B603; } elseif ($t162 === 1) { goto B602; } elseif ($t162 === 2) { goto B602; } elseif ($t162 === 3) { goto B604; } else { goto B602; }
B604:
$l23 = (namespace\__loadI64($l6 + 680));
$t164 = namespace\__loadI64($l6 + 672);
if (((((($l23 < -6917529027641081856)) ? (((($l23 >> 56) & 255)) & 31) : $t164) === 0))) { goto B598; }
F158::run(($l6 + 3840) & 0xFFFFFFFF, ($l6 + 664) & 0xFFFFFFFF, 0);
namespace\__storeI32($l6 + 572, 0);
$l23 = (namespace\__loadI64($l6 + 680));
namespace\__storeI64($l6 + 584, (($l23 === 0)) ? 0 : -5764607523034234880);
$t167 = namespace\__loadI32($l6 + 664);
$l22 = (int)(($l23 < -6917529027641081856));
namespace\__storeI32($l6 + 568, ($l22) ? (($l6 + 664) & 0xFFFFFFFF) : $t167);
$t168 = namespace\__loadI64($l6 + 672);
$l23 = ($l22) ? (((($l23 >> 56) & 255)) & 31) : $t168;
namespace\__storeI64($l6 + 576, $l23);
$l24 = (namespace\__loadI64($l6 + 3848));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B599; }
namespace\f48(1247072214, 186);
namespace\__trap();
B603:
$l23 = (namespace\__loadI64($l17 + 16));
namespace\__storeI64($l6 + 632, $l23);
namespace\__storeI64($l6 + 624, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l6 + 616, (namespace\__loadI64($l17)));
if ((($l23 > 0))) { goto B601; }
if ((($l23 === -5764607523034234880))) { goto B601; }
goto B600;
B602:
if ((((namespace\__loadI64($l6 + 680)) < 1))) { goto B597; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
goto B597;
B601:
namespace\f73(($l6 + 616) & 0xFFFFFFFF);
B600:
if ((((namespace\__loadI64($l6 + 680)) < 1))) { goto B596; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
goto B596;
B599:
namespace\f521(($l6 + 304) & 0xFFFFFFFF, ($l6 + 568) & 0xFFFFFFFF, 0, $l24, 0, 2494144429);
$l24 = (namespace\__loadI64($l6 + 304));
namespace\__storeI64($l6 + 3816, $l24);
$l23 = (namespace\__loadI64($l6 + 320));
namespace\__storeI64($l6 + 3832, $l23);
$l29 = (namespace\__loadI64($l6 + 312));
namespace\__storeI64($l6 + 3824, $l29);
namespace\__storeI64($l6 + 632, $l23);
namespace\__storeI64($l6 + 616, $l24);
namespace\__storeI64($l6 + 624, $l29);
if ((($l23 > 0))) { goto B672; }
if ((($l23 !== -5764607523034234880))) { goto B671; }
B672:
namespace\f73(($l6 + 616) & 0xFFFFFFFF);
B671:
if ((($l23 < 1))) { goto B680; }
namespace\f64(($l6 + 3816) & 0xFFFFFFFF);
B680:
if ((((namespace\__loadI64($l6 + 680)) < 1))) { goto B596; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
goto B596;
B598:
if ((($l23 < 1))) { goto B597; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
B597:
namespace\__storeI64($l16, 0);
namespace\__storeI64($l16 + 8, 0);
namespace\__storeI32($l16 + 16, 0);
namespace\__storeI32($l6 + 616, 1097352);
B596:
$l24 = (namespace\__loadI64($l6 + 632));
$l23 = (namespace\__loadI64($l6 + 624));
$l22 = (namespace\__loadI32($l6 + 620));
$l25 = (namespace\__loadI32($l6 + 616));
goto B51;
B56:
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
if ((($l24 < 1))) { goto B52; }
namespace\f64(($l6 + 3912) & 0xFFFFFFFF);
goto B53;
B55:
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
if ((($l24 < 1))) { goto B52; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
goto B53;
B54:
$l23 = 0;
$l22 = 0;
$l25 = 1097352;
if ((($l24 < 1))) { goto B52; }
namespace\f64(($l6 + 664) & 0xFFFFFFFF);
B53:
$l23 = 0;
B52:
$l24 = 0;
B51:
namespace\__storeI64($l6 + 392, $l24);
namespace\__storeI64($l6 + 384, $l23);
namespace\__storeI32($l6 + 380, $l22);
namespace\__storeI32($l6 + 376, $l25);
F2029::run(($l6 + 400) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l6 + 392));
$l24 = (namespace\__loadI64($l6 + 560));
$t198 = namespace\__loadI64($l6 + 552);
if ((((int)(($l24 !== (PHP_INT_MIN)))) & ((int)((($l24 | $t198) !== 0))))) { goto B744; }
if ((namespace\__ltu64(-6917529027641081857, $l23))) { goto B744; }
namespace\__storeI64($l6 + 560, $l23);
namespace\__storeI64($l6 + 552, (namespace\__loadI64($l6 + 384)));
namespace\__storeI64($l6 + 544, (namespace\__loadI64($l6 + 376)));
continue 1;
B744:
$t203 = namespace\__loadI32($l6 + 376);
$l22 = (int)(($l23 < -6917529027641081856));
$t204 = namespace\__loadI64($l6 + 384);
F92::run(($l6 + 544) & 0xFFFFFFFF, ($l22) ? (($l6 + 376) & 0xFFFFFFFF) : $t203, ($l22) ? (((($l23 >> 56) & 255)) & 31) : $t204, 814413237);
if ((($l23 < 1))) { continue 1; }
if ((((namespace\__loadI64($l6 + 392)) < 1))) { continue 1; }
namespace\f64(($l6 + 376) & 0xFFFFFFFF);
continue 1;
}
}
}
