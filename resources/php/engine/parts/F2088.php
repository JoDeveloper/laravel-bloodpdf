<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2088 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 1280) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = (namespace\__loadI64($l4 + 16));
$t1 = namespace\__loadI64($l4 + 8);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t1) === 0))) { goto B32; }
$l9 = (F1639::run($l1, $l2, 1, $l4));
if (((($l9 & 255) !== 1))) { goto B32; }
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
F906::run(($l7 + 312) & 0xFFFFFFFF, $l1, $l10);
$l11 = (namespace\__loadI64($l7 + 328));
namespace\__storeI64($l7 + 448, $l11);
namespace\__storeI64($l7 + 440, (namespace\__loadI64($l7 + 320)));
namespace\__storeI64($l7 + 432, (namespace\__loadI64($l7 + 312)));
F1910::run(($l7 + 288) & 0xFFFFFFFF, ($l7 + 432) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 364, 0);
$l9 = (namespace\__loadI64($l7 + 304));
namespace\__storeI64($l7 + 376, $l9);
$l12 = (namespace\__loadI64($l7 + 296));
namespace\__storeI64($l7 + 368, $l12);
$l4 = (namespace\__loadI32($l7 + 288));
namespace\__storeI32($l7 + 360, $l4);
if ((($l11 < 1))) { goto B62; }
namespace\f64(($l7 + 432) & 0xFFFFFFFF);
B62:
$l8 = (int)(($l9 < -6917529027641081856));
$l12 = ($l8) ? (((($l9 >> 56) & 255)) & 31) : $l12;
$l11 = (namespace\__loadI64($l5 + 16));
$t13 = namespace\__loadI64($l5 + 8);
$l13 = (int)(($l11 < -6917529027641081856));
if ((($l12 === (($l13) ? (((($l11 >> 56) & 255)) & 31) : $t13)))) { goto B68; }
$l4 = 1;
goto B67;
B68:
if (((((int)(($l12 === 0))) === 0))) { goto B80; }
$l4 = 0;
goto B67;
B80:
$t16 = namespace\__loadI32($l5);
$l4 = (int)(((namespace\f21(($l8) ? (($l7 + 360) & 0xFFFFFFFF) : $l4, ($l13) ? $l5 : $t16, ($l12 & 0xFFFFFFFF))) !== 0));
B67:
if ((($l9 < 1))) { goto B90; }
namespace\f64(($l7 + 360) & 0xFFFFFFFF);
B90:
$l8 = 0;
if (($l4)) { goto B32; }
$l14 = ($l0 + 8) & 0xFFFFFFFF;
$l15 = ($l7 + 792) & 0xFFFFFFFF;
$l16 = ((($l7 + 776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__storeI328($l7 + 640, 0);
namespace\__storeI328($l7 + 672, 0);
namespace\__storeI328($l7 + 608, 0);
namespace\__storeI64($l7 + 584, 0);
namespace\__storeI64($l7 + 592, 0);
namespace\__storeI64($l7 + 600, 0);
$l17 = ($l7 + 560) & 0xFFFFFFFF;
$l13 = 0;
$l18 = 0;
$l5 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 16))) { goto B112; }
$t21 = namespace\__loadI64($l7 + 592);
$l9 = (\is_int($v64 = $t21 + 1) ? $v64 : namespace\__add64($t21, 1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l7 + 584));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((($l9 === 0))) { goto B122; }
$l8 = (namespace\__loadI32($l4));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
if ((($l8 !== $l10))) { continue 1; }
goto B112;
}
B122:
namespace\__storeI32((namespace\f69(($l7 + 584) & 0xFFFFFFFF, 4, 18509517)), $l10);
if (((namespace\__loadI328U($l7 + 672)))) { goto B138; }
F1917::run(($l7 + 672) & 0xFFFFFFFF, $l1, $l10, 1226576);
B138:
if (((namespace\__loadI328U($l7 + 640)))) { goto B144; }
F1917::run(($l7 + 640) & 0xFFFFFFFF, $l1, $l10, 1226336);
B144:
if (((namespace\__loadI328U($l7 + 608)))) { goto B150; }
F1917::run(($l7 + 608) & 0xFFFFFFFF, $l1, $l10, 1226480);
B150:
$l4 = $l13 & 255;
$l13 = 1;
if (($l4)) { goto B158; }
$l4 = 4294967295;
$l11 = (namespace\__loadI64($l1 + 152));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B162; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l1 + 144)) + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B162:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== 4294967295))) { goto B173; }
$l13 = 0;
goto B158;
B173:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B180; }
$l8 = ((namespace\__loadI32($l1 + 144)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 26)) !== 1))) { goto B179; }
F906::run(($l7 + 264) & 0xFFFFFFFF, $l1, $l4);
$l12 = (namespace\__loadI64($l7 + 280));
namespace\__storeI64($l7 + 1240, $l12);
namespace\__storeI64($l7 + 1232, (namespace\__loadI64($l7 + 272)));
namespace\__storeI64($l7 + 1224, (namespace\__loadI64($l7 + 264)));
F1910::run(($l7 + 240) & 0xFFFFFFFF, ($l7 + 1224) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 1172, 0);
$l9 = (namespace\__loadI64($l7 + 256));
namespace\__storeI64($l7 + 1184, $l9);
$l20 = (namespace\__loadI64($l7 + 248));
namespace\__storeI64($l7 + 1176, $l20);
$l13 = (namespace\__loadI32($l7 + 240));
namespace\__storeI32($l7 + 1168, $l13);
if ((($l12 < 1))) { goto B207; }
namespace\f64(($l7 + 1224) & 0xFFFFFFFF);
B207:
$l4 = 0;
$l21 = (int)(($l9 < -6917529027641081856));
if ((((($l21) ? (((($l9 >> 56) & 255)) & 31) : $l20) !== 4))) { goto B213; }
$l4 = (int)(((namespace\f21(($l21) ? (($l7 + 1168) & 0xFFFFFFFF) : $l13, 1054465, 4)) === 0));
B213:
if ((($l9 < 1))) { goto B220; }
namespace\f64(($l7 + 1168) & 0xFFFFFFFF);
B220:
if ((($l4 === 0))) { goto B179; }
$l13 = 1;
$l18 = $l10;
$l19 = 1;
goto B158;
B180:
namespace\f48(1220093356, 14);
namespace\__trap();
B179:
$l4 = (namespace\__loadI32($l8 + 8));
continue 1;
}
B158:
F1941::run(($l7 + 552) & 0xFFFFFFFF, $l1, $l10);
if ((((namespace\__loadI328U($l7 + 552)) === 0))) { goto B112; }
$l11 = (namespace\__loadI64($l7 + 576));
$l9 = (F1639::run($l1, $l2, 1, $l17));
if ((($l11 < 1))) { goto B248; }
namespace\f64($l17);
B248:
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l9 & 255) === 1))) { continue 1; }
break;
}
B112:
if (((($l19 & 255) !== 1))) { goto B259; }
namespace\__storeI64($l7 + 1024, 0);
namespace\__storeI64($l7 + 1032, 0);
namespace\__storeI64($l7 + 1040, 0);
$l5 = 4294967295;
$l22 = (namespace\__loadI64($l1 + 152));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B266; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l1 + 144)) + ((($l18 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B266:
$l23 = ($l3 + 472) & 0xFFFFFFFF;
$l24 = ((($l7 + 800) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l7 + 856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ((($l7 + 888) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ((($l7 + 1168) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l28 = ((($l7 + 1224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 4294967295))) { goto B286; }
$l29 = $l5;
if ((!(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B290; }
$l18 = (namespace\__loadI32($l1 + 144));
$l17 = ($l18 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l17 + 26)) !== 1))) { goto B283; }
F906::run(($l7 + 216) & 0xFFFFFFFF, $l1, $l5);
$l11 = (namespace\__loadI64($l7 + 232));
namespace\__storeI64($l7 + 768, $l11);
namespace\__storeI64($l7 + 760, (namespace\__loadI64($l7 + 224)));
namespace\__storeI64($l7 + 752, (namespace\__loadI64($l7 + 216)));
F1910::run(($l7 + 192) & 0xFFFFFFFF, ($l7 + 752) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 732, 0);
$l9 = (namespace\__loadI64($l7 + 208));
namespace\__storeI64($l7 + 744, $l9);
$l12 = (namespace\__loadI64($l7 + 200));
namespace\__storeI64($l7 + 736, $l12);
$l8 = (namespace\__loadI32($l7 + 192));
namespace\__storeI32($l7 + 728, $l8);
if ((($l11 < 1))) { goto B319; }
namespace\f64(($l7 + 752) & 0xFFFFFFFF);
B319:
$l4 = 0;
$l10 = (int)(($l9 < -6917529027641081856));
if ((((($l10) ? (((($l9 >> 56) & 255)) & 31) : $l12) !== 4))) { goto B325; }
$l4 = (int)(((namespace\f21(($l10) ? (($l7 + 728) & 0xFFFFFFFF) : $l8, 1054465, 4)) === 0));
B325:
if ((($l9 < 1))) { goto B332; }
namespace\f64(($l7 + 728) & 0xFFFFFFFF);
B332:
if ((($l4 === 0))) { goto B283; }
$l30 = (F2080::run($l1, $l5, 1233936, 0.0));
$l31 = (namespace\__loadI64($l3 + 2432));
if (((($l29 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B289; }
$l19 = 0;
$l10 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 4294967295))) { goto B285; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B285; }
if ((($l19 > 31))) { goto B285; }
F1917::run(($l7 + 1224) & 0xFFFFFFFF, $l1, $l10, 1248536);
if ((((namespace\__loadI328U($l7 + 1224)) === 0))) { goto B357; }
namespace\__storeI64($l7 + 1272, (namespace\__loadI64($l28 + 16)));
namespace\__storeI64($l7 + 1264, (namespace\__loadI64($l28 + 8)));
namespace\__storeI64($l7 + 1256, (namespace\__loadI64($l28)));
F1918::run(($l7 + 1096) & 0xFFFFFFFF, ($l7 + 1256) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 1272)) < 1))) { goto B368; }
namespace\f64(($l7 + 1256) & 0xFFFFFFFF);
B368:
$l32 = (namespace\__loadI64($l7 + 1112));
$l33 = (namespace\__loadI64($l7 + 1104));
$l9 = $l33;
$l34 = (namespace\__loadI32($l7 + 1096));
$l4 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B382; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t100 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
if ((((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t100) !== 5))) { goto B387; }
$t102 = namespace\__loadI32($l4);
if (((namespace\f21(($l8) ? $l4 : $t102, 1053688, 5)))) { goto B387; }
$l2 = ($l4 + 24) & 0xFFFFFFFF;
namespace\f65(($l7 + 168) & 0xFFFFFFFF, $l2);
$l12 = (namespace\__loadI64($l7 + 184));
namespace\__storeI64($l7 + 1160, $l12);
namespace\__storeI64($l7 + 1152, (namespace\__loadI64($l7 + 176)));
namespace\__storeI64($l7 + 1144, (namespace\__loadI64($l7 + 168)));
F1910::run(($l7 + 144) & 0xFFFFFFFF, ($l7 + 1144) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 1076, 0);
$l11 = (namespace\__loadI64($l7 + 160));
namespace\__storeI64($l7 + 1088, $l11);
$l20 = (namespace\__loadI64($l7 + 152));
namespace\__storeI64($l7 + 1080, $l20);
$l13 = (namespace\__loadI32($l7 + 144));
namespace\__storeI32($l7 + 1072, $l13);
if ((($l12 < 1))) { goto B418; }
namespace\f64(($l7 + 1144) & 0xFFFFFFFF);
B418:
$l8 = 1;
$l21 = (int)(($l11 < -6917529027641081856));
if ((((($l21) ? (((($l11 >> 56) & 255)) & 31) : $l20) !== 12))) { goto B424; }
$l8 = (int)(((namespace\f21(($l21) ? (($l7 + 1072) & 0xFFFFFFFF) : $l13, 1053640, 12)) !== 0));
B424:
if ((($l11 < 1))) { goto B431; }
namespace\f64(($l7 + 1072) & 0xFFFFFFFF);
B431:
if ((($l8 === 0))) { goto B387; }
$l11 = (F2094::run($l2, $l6));
if (((($l11 & 255) === 1))) { goto B356; }
B387:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
B382:
F482::run($l34, $l33, $l32);
B357:
F1917::run(($l7 + 1168) & 0xFFFFFFFF, $l1, $l10, 1246208);
if ((((namespace\__loadI328U($l7 + 1168)) === 0))) { goto B451; }
namespace\__storeI64($l7 + 1216, (namespace\__loadI64($l27 + 16)));
namespace\__storeI64($l7 + 1208, (namespace\__loadI64($l27 + 8)));
namespace\__storeI64($l7 + 1200, (namespace\__loadI64($l27)));
namespace\f65(($l7 + 120) & 0xFFFFFFFF, ($l7 + 1200) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 136));
namespace\__storeI64($l7 + 1136, $l11);
namespace\__storeI64($l7 + 1128, (namespace\__loadI64($l7 + 128)));
namespace\__storeI64($l7 + 1120, (namespace\__loadI64($l7 + 120)));
F1910::run(($l7 + 96) & 0xFFFFFFFF, ($l7 + 1120) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 1052, 0);
$l9 = (namespace\__loadI64($l7 + 112));
namespace\__storeI64($l7 + 1064, $l9);
$l12 = (namespace\__loadI64($l7 + 104));
namespace\__storeI64($l7 + 1056, $l12);
$l8 = (namespace\__loadI32($l7 + 96));
namespace\__storeI32($l7 + 1048, $l8);
if ((($l11 < 1))) { goto B480; }
namespace\f64(($l7 + 1120) & 0xFFFFFFFF);
B480:
$l4 = 1;
$l2 = (int)(($l9 < -6917529027641081856));
if ((((($l2) ? (((($l9 >> 56) & 255)) & 31) : $l12) !== 12))) { goto B486; }
$l4 = (int)(((namespace\f21(($l2) ? (($l7 + 1048) & 0xFFFFFFFF) : $l8, 1053640, 12)) !== 0));
B486:
if ((($l9 < 1))) { goto B493; }
namespace\f64(($l7 + 1048) & 0xFFFFFFFF);
B493:
if ((($l4 === 0))) { goto B498; }
$l9 = (F2094::run(($l7 + 1200) & 0xFFFFFFFF, $l6));
if ((((namespace\__loadI64($l7 + 1216)) < 1))) { goto B503; }
namespace\f64(($l7 + 1200) & 0xFFFFFFFF);
B503:
if (((($l9 & 255) !== 1))) { goto B451; }
$l2 = (((($l9 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
goto B284;
B498:
if ((((namespace\__loadI64($l7 + 1216)) < 1))) { goto B451; }
namespace\f64(($l7 + 1200) & 0xFFFFFFFF);
B451:
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32((($l18 + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
B356:
break;
}
F482::run($l34, $l33, $l32);
$l2 = (((($l11 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
goto B284;
B290:
namespace\f48(987732460, 16);
namespace\__trap();
B289:
$t141 = namespace\__loadI64($l3 + 736);
$l4 = (namespace\__loadI32((((namespace\__loadI32($l3 + 2424)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN)))) { goto B533; }
$l2 = (namespace\__loadI32((((namespace\__loadI32($l3 + 728)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3052));
goto B284;
B533:
namespace\f48(435334018, 11);
namespace\__trap();
B286:
$l12 = (namespace\__loadI64($l7 + 1040));
$l5 = (namespace\__loadI32($l7 + 1024));
$l9 = (namespace\__loadI64($l7 + 1032));
if ((($l9 === 0))) { goto B552; }
$l8 = (namespace\__loadI32($l7 + 1028));
$t152 = namespace\__loadI64($l7 + 688);
$l4 = (namespace\__loadI328U($l7 + 672));
namespace\__storeI64($l7 + 416, ($l4) ? $t152 : 17);
$l2 = 0;
$t154 = namespace\__loadI32($l7 + 684);
namespace\__storeI32($l7 + 412, ($l4) ? $t154 : 0);
$t155 = namespace\__loadI32($l7 + 680);
namespace\__storeI32($l7 + 408, ($l4) ? $t155 : 1050237);
$t156 = namespace\__loadI64($l7 + 696);
$l20 = ($l4) ? $t156 : 0;
namespace\__storeI64($l7 + 424, $l20);
F1910::run(($l7 + 56) & 0xFFFFFFFF, ($l7 + 408) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 340, 0);
$l11 = (namespace\__loadI64($l7 + 72));
namespace\__storeI64($l7 + 352, $l11);
$l22 = (namespace\__loadI64($l7 + 64));
namespace\__storeI64($l7 + 344, $l22);
$l4 = (namespace\__loadI32($l7 + 56));
namespace\__storeI32($l7 + 336, $l4);
if ((($l20 < 1))) { goto B582; }
namespace\f64(($l7 + 408) & 0xFFFFFFFF);
B582:
$l10 = (int)(($l11 < -6917529027641081856));
if ((((($l10) ? (((($l11 >> 56) & 255)) & 31) : $l22) !== 14))) { goto B587; }
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 336) & 0xFFFFFFFF) : $l4, 1058232, 14)) === 0));
B587:
if ((($l11 < 1))) { goto B594; }
namespace\f64(($l7 + 336) & 0xFFFFFFFF);
B594:
$t164 = namespace\__loadI64($l7 + 624);
$l4 = (namespace\__loadI328U($l7 + 608));
namespace\__storeI64($l7 + 392, ($l4) ? $t164 : 3);
$l10 = 0;
$t166 = namespace\__loadI32($l7 + 620);
namespace\__storeI32($l7 + 388, ($l4) ? $t166 : 0);
$t167 = namespace\__loadI32($l7 + 616);
namespace\__storeI32($l7 + 384, ($l4) ? $t167 : 1060610);
$t168 = namespace\__loadI64($l7 + 632);
$l22 = ($l4) ? $t168 : 0;
namespace\__storeI64($l7 + 400, $l22);
F1910::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 384) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 48));
$l20 = (namespace\__loadI64($l7 + 40));
$l4 = (namespace\__loadI32($l7 + 32));
if ((($l22 < 1))) { goto B618; }
namespace\f64(($l7 + 384) & 0xFFFFFFFF);
B618:
namespace\__storeI32($l7 + 532, 0);
namespace\__storeI64($l7 + 544, $l11);
namespace\__storeI64($l7 + 536, $l20);
namespace\__storeI32($l7 + 528, $l4);
$l1 = (int)(($l11 < -6917529027641081856));
$l20 = namespace\__add64((($l1) ? (((($l11 >> 56) & 255)) & 31) : $l20), -6);
if ((!((1 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B628; }
$l13 = 0;
goto B627;
B628:
$l4 = ($l1) ? (($l7 + 528) & 0xFFFFFFFF) : $l4;
$t174 = ($l20 & 0xFFFFFFFF);
if ($t174 === 0) { goto B637; } elseif ($t174 === 1) { goto B638; } else { goto B637; }
B638:
$l10 = (int)(((namespace\f21($l4, 1052345, 7)) === 0));
$l13 = $l10;
goto B627;
B637:
$l13 = (int)(((namespace\f21($l4, 1052516, 6)) === 0));
$l10 = 0;
B627:
if ((($l11 < 1))) { goto B651; }
namespace\f64(($l7 + 528) & 0xFFFFFFFF);
B651:
if ((($l10 === 0))) { goto B656; }
namespace\f73(($l7 + 8) & 0xFFFFFFFF, 0, 0, 0, 40, $l9 << (1 & 63), 0, 2339832679);
namespace\__storeI64($l7 + 712, 0);
namespace\__storeI32($l7 + 708, 0);
namespace\__storeI64($l7 + 720, (namespace\__loadI64($l7 + 24)));
namespace\__storeI6432($l7 + 704, (namespace\__loadI64($l7 + 8)));
$l11 = $l9;
$l8 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== 0))) { goto B670; }
$l8 = ((((namespace\__mul32((($l9 & 0xFFFFFFFF)), 40)) + $l5) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B674; }
$l1 = (namespace\__loadI32((($l8 + 32) & 0xFFFFFFFF)));
$l30 = (namespace\__loadF64($l8));
$l4 = (namespace\f69(($l7 + 704) & 0xFFFFFFFF, 40, 2339832679));
namespace\__storeI64($l4 + 8, 0);
namespace\__storeF64($l4, ($l30 * (-0.5)) + (1.0));
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 24, 0);
namespace\__storeI328($l4 + 38, 0);
namespace\__storeI3216($l4 + 36, 0);
namespace\__storeI32($l4 + 32, $l1);
$l8 = ($l8 + 4294967256) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B674:
if ((($l12 === 0))) { goto B697; }
namespace\f80($l5);
B697:
$l12 = (namespace\__loadI64($l7 + 720));
$l9 = (namespace\__loadI64($l7 + 712));
$l8 = (namespace\__loadI32($l7 + 708));
$l5 = (namespace\__loadI32($l7 + 704));
goto B656;
B670:
$l1 = (namespace\__loadI32((($l8 + 32) & 0xFFFFFFFF)));
$l30 = (namespace\__loadF64($l8));
$l4 = (namespace\f69(($l7 + 704) & 0xFFFFFFFF, 40, 2339832679));
namespace\__storeI64($l4 + 8, 0);
namespace\__storeF64($l4, $l30 * (0.5));
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 24, 0);
namespace\__storeI328($l4 + 38, 0);
namespace\__storeI3216($l4 + 36, 0);
namespace\__storeI32($l4 + 32, $l1);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
continue 1;
}
B656:
if ((((namespace\__loadI328U($l7 + 640)) === 0))) { goto B731; }
namespace\__storeI64($l7 + 520, (namespace\__loadI64($l7 + 664)));
namespace\__storeI64($l7 + 512, (namespace\__loadI64($l7 + 656)));
namespace\__storeI64($l7 + 504, (namespace\__loadI64($l7 + 648)));
F1909::run(($l7 + 456) & 0xFFFFFFFF, ($l7 + 504) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 520)) < 1))) { goto B730; }
namespace\f64(($l7 + 504) & 0xFFFFFFFF);
goto B730;
B731:
namespace\__fill($__bloodpdfEngineM, ($l7 + 464) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l7 + 480, 4607182418800017408);
namespace\__storeI64($l7 + 456, 4607182418800017408);
B730:
namespace\__storeI328($l0 + 106, $l13);
namespace\__storeI328($l0 + 105, $l10);
namespace\__storeI328($l0 + 104, $l2);
namespace\__storeI64($l0 + 72, $l12);
namespace\__storeI64($l0 + 64, $l9);
namespace\__storeI32($l0 + 60, $l8);
namespace\__storeI32($l0 + 56, $l5);
namespace\__copy($__bloodpdfEngineM, $l14, ($l7 + 456) & 0xFFFFFFFF, 48);
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l7 + 600)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l7 + 592)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l7 + 584)));
$l8 = 1;
goto B32;
B552:
if ((($l12 === 0))) { goto B769; }
namespace\f80($l5);
B769:
if ((((namespace\__loadI64($l7 + 600)) === 0))) { goto B774; }
namespace\f80((namespace\__loadI6432U($l7 + 584)));
B774:
if ((((namespace\__loadI328U($l7 + 608)) !== 1))) { goto B781; }
F914::run(($l7 + 608) & 0xFFFFFFFF);
B781:
if ((((namespace\__loadI328U($l7 + 640)) !== 1))) { goto B787; }
F914::run(($l7 + 640) & 0xFFFFFFFF);
B787:
$l8 = 0;
if ((((namespace\__loadI328U($l7 + 672)) !== 1))) { goto B32; }
F914::run(($l7 + 672) & 0xFFFFFFFF);
goto B32;
B285:
$l2 = $l6;
B284:
namespace\__store24($l7 + 1000, 0, 5, 1056404);
namespace\__store24($l7 + 976, 0, 1, 1089211);
if ((!(($l29 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B812; }
F2095::run(($l7 + 920) & 0xFFFFFFFF, $l23, $l5);
if ((((namespace\__loadI328U($l7 + 920)) === 0))) { goto B810; }
$l4 = (namespace\__loadI32($l7 + 928));
namespace\__storeI32($l7 + 968, $l4);
$l9 = (namespace\__loadI64($l7 + 936));
namespace\__storeI64($l7 + 960, $l9);
namespace\__storeI64($l7 + 952, (namespace\__loadI64($l7 + 944)));
$l5 = ($l7 + 968) & 0xFFFFFFFF;
$l13 = ($l7 + 952) & 0xFFFFFFFF;
$l21 = ($l7 + 960) & 0xFFFFFFFF;
goto B811;
B812:
F1917::run(($l7 + 888) & 0xFFFFFFFF, $l1, $l5, 1226432);
if ((((namespace\__loadI328U($l7 + 888)) === 0))) { goto B833; }
if ((((namespace\__loadI64($l7 + 1016)) < 1))) { goto B837; }
namespace\f64(($l7 + 1000) & 0xFFFFFFFF);
B837:
namespace\__storeI64($l7 + 1016, (namespace\__loadI64($l26 + 16)));
namespace\__storeI64($l7 + 1008, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l7 + 1000, (namespace\__loadI64($l26)));
B833:
F1917::run(($l7 + 856) & 0xFFFFFFFF, $l1, $l5, 1226408);
if ((((namespace\__loadI328U($l7 + 856)) === 0))) { goto B851; }
if ((((namespace\__loadI64($l7 + 992)) < 1))) { goto B855; }
namespace\f64(($l7 + 976) & 0xFFFFFFFF);
B855:
namespace\__storeI64($l7 + 992, (namespace\__loadI64($l25 + 16)));
namespace\__storeI64($l7 + 984, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l7 + 976, (namespace\__loadI64($l25)));
B851:
F1917::run(($l7 + 800) & 0xFFFFFFFF, $l1, $l5, 1248536);
if ((((namespace\__loadI328U($l7 + 800)) === 0))) { goto B810; }
namespace\__storeI64($l7 + 848, (namespace\__loadI64($l24 + 16)));
namespace\__storeI64($l7 + 840, (namespace\__loadI64($l24 + 8)));
namespace\__storeI64($l7 + 832, (namespace\__loadI64($l24)));
F1918::run(($l7 + 776) & 0xFFFFFFFF, ($l7 + 832) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 848)) < 1))) { goto B879; }
namespace\f64(($l7 + 832) & 0xFFFFFFFF);
B879:
$l5 = ($l7 + 776) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l7 + 776));
$l9 = (namespace\__loadI64($l7 + 784));
$l21 = $l16;
$l13 = $l15;
B811:
$l4 = (($l9 === 0)) ? 1299584 : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B894; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t245 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t245), -10);
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B899; }
$l10 = ($l4 + 24) & 0xFFFFFFFF;
$t247 = ($l11 & 0xFFFFFFFF);
if ($t247 === 0) { goto B909; } elseif ($t247 === 1) { goto B899; } elseif ($t247 === 2) { goto B908; } else { goto B909; }
B909:
$t248 = namespace\__loadI32($l4);
if (((namespace\f21(($l8) ? $l4 : $t248, 1053666, 10)))) { goto B899; }
$l11 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l7 + 1240, $l11);
namespace\__storeI64($l7 + 1232, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l7 + 1224, (namespace\__loadI64($l10)));
if ((($l11 > 0))) { goto B925; }
if ((($l11 !== -5764607523034234880))) { goto B924; }
B925:
namespace\f115(($l7 + 1224) & 0xFFFFFFFF);
B924:
if ((((namespace\__loadI64($l7 + 1016)) < 1))) { goto B933; }
namespace\f64(($l7 + 1000) & 0xFFFFFFFF);
B933:
namespace\__storeI64($l7 + 1016, (namespace\__loadI64($l7 + 1240)));
namespace\__storeI64($l7 + 1008, (namespace\__loadI64($l7 + 1232)));
namespace\__storeI64($l7 + 1000, (namespace\__loadI64($l7 + 1224)));
goto B899;
B908:
$t261 = namespace\__loadI32($l4);
if (((namespace\f21(($l8) ? $l4 : $t261, 1049855, 12)))) { goto B899; }
$l11 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l7 + 1184, $l11);
namespace\__storeI64($l7 + 1176, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l7 + 1168, (namespace\__loadI64($l10)));
if ((($l11 > 0))) { goto B959; }
if ((($l11 !== -5764607523034234880))) { goto B958; }
B959:
namespace\f115(($l7 + 1168) & 0xFFFFFFFF);
B958:
if ((((namespace\__loadI64($l7 + 992)) < 1))) { goto B967; }
namespace\f64(($l7 + 976) & 0xFFFFFFFF);
B967:
namespace\__storeI64($l7 + 992, (namespace\__loadI64($l7 + 1184)));
namespace\__storeI64($l7 + 984, (namespace\__loadI64($l7 + 1176)));
namespace\__storeI64($l7 + 976, (namespace\__loadI64($l7 + 1168)));
B899:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
B894:
$t274 = namespace\__loadI32($l5);
$t275 = namespace\__loadI64($l21);
$t276 = namespace\__loadI64($l13);
F482::run($t274, $t275, $t276);
B810:
$l9 = (F2094::run(($l7 + 1000) & 0xFFFFFFFF, $l2));
if ((((namespace\__loadI64($l7 + 1016)) < 1))) { goto B992; }
namespace\f64(($l7 + 1000) & 0xFFFFFFFF);
B992:
if (((((int)((($l9 & 255) === 0))) === 0))) { goto B999; }
$l35 = 255.0;
$l8 = 0;
$l10 = 0;
$l5 = 0;
goto B998;
B999:
$l5 = (((($l9 >> 24) & 1099511627775)) & 0xFFFFFFFF);
$l10 = (((($l9 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l35 = (float)(((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 255);
$l8 = (((($l9 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
B998:
F2096::run(($l7 + 80) & 0xFFFFFFFF, ($l7 + 976) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l7 + 88));
$l11 = (namespace\__loadI64($l7 + 80));
if ((((namespace\__loadI64($l7 + 992)) < 1))) { goto B1018; }
namespace\f64(($l7 + 976) & 0xFFFFFFFF);
B1018:
$l2 = (F2084::run(((($l11 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l9))[1])) * $l35));
$l30 = (namespace\f290($l30, 0.0, 1.0));
$l4 = (namespace\f69(($l7 + 1024) & 0xFFFFFFFF, 40, 1975464921));
namespace\__storeI64($l4 + 8, 0);
namespace\__storeF64($l4, $l30);
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 24, 0);
namespace\__storeI328($l4 + 38, 0);
namespace\__storeI3216($l4 + 36, 0);
namespace\__storeI328($l4 + 35, $l2);
namespace\__storeI328($l4 + 34, $l5);
namespace\__storeI328($l4 + 33, $l10);
namespace\__storeI328($l4 + 32, $l8);
B283:
$l5 = (namespace\__loadI32($l17 + 8));
continue 1;
}
B259:
if ((((namespace\__loadI64($l7 + 600)) === 0))) { goto B1046; }
namespace\f80((namespace\__loadI6432U($l7 + 584)));
B1046:
if ((((namespace\__loadI328U($l7 + 608)) !== 1))) { goto B1053; }
F914::run(($l7 + 608) & 0xFFFFFFFF);
B1053:
if ((((namespace\__loadI328U($l7 + 640)) !== 1))) { goto B1059; }
F914::run(($l7 + 640) & 0xFFFFFFFF);
B1059:
$l8 = 0;
if ((((namespace\__loadI328U($l7 + 672)) !== 1))) { goto B32; }
F914::run(($l7 + 672) & 0xFFFFFFFF);
B32:
namespace\__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 1280) & 0xFFFFFFFF;
}
}
