<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2053 {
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
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 1248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = (namespace\__loadI64($l4 + 16));
$t1 = namespace\__loadI64($l4 + 8);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t1) === 0))) { goto B31; }
$l9 = (F1562::run($l1, $l2, 1, $l4));
if (((($l9 & 255) !== 1))) { goto B31; }
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
F869::run(($l7 + 304) & 0xFFFFFFFF, $l1, $l10);
$l11 = (namespace\__loadI64($l7 + 320));
namespace\__storeI64($l7 + 440, $l11);
namespace\__storeI64($l7 + 432, (namespace\__loadI64($l7 + 312)));
namespace\__storeI64($l7 + 424, (namespace\__loadI64($l7 + 304)));
F1742::run(($l7 + 280) & 0xFFFFFFFF, ($l7 + 424) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 356, 0);
$l9 = (namespace\__loadI64($l7 + 296));
namespace\__storeI64($l7 + 368, $l9);
$l12 = (namespace\__loadI64($l7 + 288));
namespace\__storeI64($l7 + 360, $l12);
$l4 = (namespace\__loadI32($l7 + 280));
namespace\__storeI32($l7 + 352, $l4);
if ((($l11 < 1))) { goto B61; }
namespace\f64(($l7 + 424) & 0xFFFFFFFF);
B61:
$l8 = (int)(($l9 < -6917529027641081856));
$l12 = ($l8) ? (((($l9 >> 56) & 255)) & 31) : $l12;
$l11 = (namespace\__loadI64($l5 + 16));
$t13 = namespace\__loadI64($l5 + 8);
$l13 = (int)(($l11 < -6917529027641081856));
if ((($l12 === (($l13) ? (((($l11 >> 56) & 255)) & 31) : $t13)))) { goto B67; }
$l4 = 1;
goto B66;
B67:
if (((((int)(($l12 === 0))) === 0))) { goto B79; }
$l4 = 0;
goto B66;
B79:
$t16 = namespace\__loadI32($l5);
$l4 = (int)(((namespace\f21(($l8) ? (($l7 + 352) & 0xFFFFFFFF) : $l4, ($l13) ? $l5 : $t16, ($l12 & 0xFFFFFFFF))) !== 0));
B66:
if ((($l9 < 1))) { goto B89; }
namespace\f64(($l7 + 352) & 0xFFFFFFFF);
B89:
$l8 = 0;
if (($l4)) { goto B31; }
$l14 = ($l0 + 8) & 0xFFFFFFFF;
$l15 = ($l7 + 760) & 0xFFFFFFFF;
$l16 = ((($l7 + 744) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__storeI328($l7 + 632, 0);
namespace\__storeI328($l7 + 664, 0);
namespace\__storeI328($l7 + 600, 0);
namespace\__storeI64($l7 + 576, 0);
namespace\__storeI64($l7 + 584, 0);
namespace\__storeI64($l7 + 592, 0);
$l17 = ((($l7 + 544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = 0;
$l18 = 0;
$l5 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 16))) { goto B111; }
$t21 = namespace\__loadI64($l7 + 584);
$l9 = (\is_int($v64 = $t21 + 1) ? $v64 : namespace\__add64($t21, 1));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l7 + 576));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((($l9 === 0))) { goto B121; }
$l8 = (namespace\__loadI32($l4));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
if ((($l8 !== $l10))) { continue 1; }
goto B111;
}
B121:
namespace\__storeI32((namespace\f74(($l7 + 576) & 0xFFFFFFFF, 4, 18509517)), $l10);
if (((namespace\__loadI328U($l7 + 664)))) { goto B137; }
F1897::run(($l7 + 664) & 0xFFFFFFFF, $l1, $l10, 1228704);
B137:
if (((namespace\__loadI328U($l7 + 632)))) { goto B143; }
F1897::run(($l7 + 632) & 0xFFFFFFFF, $l1, $l10, 1228464);
B143:
if (((namespace\__loadI328U($l7 + 600)))) { goto B149; }
F1897::run(($l7 + 600) & 0xFFFFFFFF, $l1, $l10, 1228608);
B149:
$l4 = $l13 & 255;
$l13 = 1;
if (($l4)) { goto B157; }
$l4 = 4294967295;
$l11 = (namespace\__loadI64($l1 + 152));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B161; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B161:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== 4294967295))) { goto B172; }
$l13 = 0;
goto B157;
B172:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B179; }
$l8 = ((namespace\__loadI32($l1 + 144)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l8 + 26) & 0xFFFFFFFF))) !== 1))) { goto B178; }
F869::run(($l7 + 256) & 0xFFFFFFFF, $l1, $l4);
$l12 = (namespace\__loadI64($l7 + 272));
namespace\__storeI64($l7 + 1208, $l12);
namespace\__storeI64($l7 + 1200, (namespace\__loadI64($l7 + 264)));
namespace\__storeI64($l7 + 1192, (namespace\__loadI64($l7 + 256)));
F1742::run(($l7 + 232) & 0xFFFFFFFF, ($l7 + 1192) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 1140, 0);
$l9 = (namespace\__loadI64($l7 + 248));
namespace\__storeI64($l7 + 1152, $l9);
$l20 = (namespace\__loadI64($l7 + 240));
namespace\__storeI64($l7 + 1144, $l20);
$l13 = (namespace\__loadI32($l7 + 232));
namespace\__storeI32($l7 + 1136, $l13);
if ((($l12 < 1))) { goto B206; }
namespace\f64(($l7 + 1192) & 0xFFFFFFFF);
B206:
$l4 = 0;
$l21 = (int)(($l9 < -6917529027641081856));
if ((((($l21) ? (((($l9 >> 56) & 255)) & 31) : $l20) !== 4))) { goto B212; }
$l4 = (int)(((namespace\__loadI32((($l21) ? (($l7 + 1136) & 0xFFFFFFFF) : $l13))) === 1886352499));
B212:
if ((($l9 < 1))) { goto B219; }
namespace\f64(($l7 + 1136) & 0xFFFFFFFF);
B219:
if ((($l4 === 0))) { goto B178; }
$l13 = 1;
$l18 = $l10;
$l19 = 1;
goto B157;
B179:
namespace\f48(1220093356, 14);
namespace\__trap();
B178:
$l4 = (namespace\__loadI32((($l8 + 8) & 0xFFFFFFFF)));
continue 1;
}
B157:
F1921::run(($l7 + 544) & 0xFFFFFFFF, $l1, $l10);
if ((((namespace\__loadI328U($l7 + 544)) === 0))) { goto B111; }
$l11 = (namespace\__loadI64($l7 + 568));
$l9 = (F1562::run($l1, $l2, 1, $l17));
if ((($l11 < 1))) { goto B247; }
namespace\f64($l17);
B247:
$l10 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l9 & 255) === 1))) { continue 1; }
break;
}
B111:
if (((($l19 & 255) !== 1))) { goto B258; }
namespace\__storeI64($l7 + 992, 0);
namespace\__storeI64($l7 + 1000, 0);
namespace\__storeI64($l7 + 1008, 0);
$l5 = 4294967295;
$l22 = (namespace\__loadI64($l1 + 152));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B265; }
$l5 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l18 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B265:
$l23 = ((($l7 + 768) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ((($l7 + 824) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l7 + 856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ((($l7 + 1136) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ((($l7 + 1192) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 4294967295))) { goto B284; }
$l28 = $l5;
if ((!(($l28 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B288; }
$l18 = (namespace\__loadI32($l1 + 144));
$l17 = ($l18 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l17 + 26) & 0xFFFFFFFF))) !== 1))) { goto B281; }
F869::run(($l7 + 208) & 0xFFFFFFFF, $l1, $l5);
$l11 = (namespace\__loadI64($l7 + 224));
namespace\__storeI64($l7 + 736, $l11);
namespace\__storeI64($l7 + 728, (namespace\__loadI64($l7 + 216)));
namespace\__storeI64($l7 + 720, (namespace\__loadI64($l7 + 208)));
F1742::run(($l7 + 184) & 0xFFFFFFFF, ($l7 + 720) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 700, 0);
$l9 = (namespace\__loadI64($l7 + 200));
namespace\__storeI64($l7 + 712, $l9);
$l12 = (namespace\__loadI64($l7 + 192));
namespace\__storeI64($l7 + 704, $l12);
$l8 = (namespace\__loadI32($l7 + 184));
namespace\__storeI32($l7 + 696, $l8);
if ((($l11 < 1))) { goto B317; }
namespace\f64(($l7 + 720) & 0xFFFFFFFF);
B317:
$l4 = 0;
$l10 = (int)(($l9 < -6917529027641081856));
if ((((($l10) ? (((($l9 >> 56) & 255)) & 31) : $l12) !== 4))) { goto B323; }
$l4 = (int)(((namespace\__loadI32((($l10) ? (($l7 + 696) & 0xFFFFFFFF) : $l8))) === 1886352499));
B323:
if ((($l9 < 1))) { goto B330; }
namespace\f64(($l7 + 696) & 0xFFFFFFFF);
B330:
if ((($l4 === 0))) { goto B281; }
$l29 = (F2045::run($l1, $l5, 1234080, 0.0));
$l30 = (namespace\__loadI64($l3 + 1424));
if (((($l28 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B287; }
$l19 = 0;
$l10 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 4294967295))) { goto B283; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B283; }
if ((($l19 > 31))) { goto B283; }
F1897::run(($l7 + 1192) & 0xFFFFFFFF, $l1, $l10, 1247976);
if ((((namespace\__loadI328U($l7 + 1192)) === 0))) { goto B355; }
namespace\__storeI64($l7 + 1240, (namespace\__loadI64($l27 + 16)));
namespace\__storeI64($l7 + 1232, (namespace\__loadI64($l27 + 8)));
namespace\__storeI64($l7 + 1224, (namespace\__loadI64($l27)));
F1898::run(($l7 + 1064) & 0xFFFFFFFF, ($l7 + 1224) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 1240)) < 1))) { goto B366; }
namespace\f64(($l7 + 1224) & 0xFFFFFFFF);
B366:
$l31 = (namespace\__loadI64($l7 + 1080));
$l32 = (namespace\__loadI64($l7 + 1072));
$l9 = $l32;
$l33 = (namespace\__loadI32($l7 + 1064));
$l4 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B380; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t100 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
if ((((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t100) !== 5))) { goto B385; }
$t102 = namespace\__loadI32($l4);
if (((namespace\f21(($l8) ? $l4 : $t102, 1053571, 5)))) { goto B385; }
$l2 = ($l4 + 24) & 0xFFFFFFFF;
namespace\f65(($l7 + 160) & 0xFFFFFFFF, $l2);
$l12 = (namespace\__loadI64($l7 + 176));
namespace\__storeI64($l7 + 1128, $l12);
namespace\__storeI64($l7 + 1120, (namespace\__loadI64($l7 + 168)));
namespace\__storeI64($l7 + 1112, (namespace\__loadI64($l7 + 160)));
F1742::run(($l7 + 136) & 0xFFFFFFFF, ($l7 + 1112) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 1044, 0);
$l11 = (namespace\__loadI64($l7 + 152));
namespace\__storeI64($l7 + 1056, $l11);
$l20 = (namespace\__loadI64($l7 + 144));
namespace\__storeI64($l7 + 1048, $l20);
$l13 = (namespace\__loadI32($l7 + 136));
namespace\__storeI32($l7 + 1040, $l13);
if ((($l12 < 1))) { goto B416; }
namespace\f64(($l7 + 1112) & 0xFFFFFFFF);
B416:
$l8 = 1;
$l21 = (int)(($l11 < -6917529027641081856));
if ((((($l21) ? (((($l11 >> 56) & 255)) & 31) : $l20) !== 12))) { goto B422; }
$l8 = (int)(((namespace\f21(($l21) ? (($l7 + 1040) & 0xFFFFFFFF) : $l13, 1053523, 12)) !== 0));
B422:
if ((($l11 < 1))) { goto B429; }
namespace\f64(($l7 + 1040) & 0xFFFFFFFF);
B429:
if ((($l8 === 0))) { goto B385; }
$l11 = (F2059::run($l2, $l6));
if (((($l11 & 255) === 1))) { goto B354; }
B385:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
B380:
F325::run($l33, $l32, $l31);
B355:
F1897::run(($l7 + 1136) & 0xFFFFFFFF, $l1, $l10, 1245648);
if ((((namespace\__loadI328U($l7 + 1136)) === 0))) { goto B449; }
namespace\__storeI64($l7 + 1184, (namespace\__loadI64($l26 + 16)));
namespace\__storeI64($l7 + 1176, (namespace\__loadI64($l26 + 8)));
namespace\__storeI64($l7 + 1168, (namespace\__loadI64($l26)));
namespace\f65(($l7 + 112) & 0xFFFFFFFF, ($l7 + 1168) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 128));
namespace\__storeI64($l7 + 1104, $l11);
namespace\__storeI64($l7 + 1096, (namespace\__loadI64($l7 + 120)));
namespace\__storeI64($l7 + 1088, (namespace\__loadI64($l7 + 112)));
F1742::run(($l7 + 88) & 0xFFFFFFFF, ($l7 + 1088) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 1020, 0);
$l9 = (namespace\__loadI64($l7 + 104));
namespace\__storeI64($l7 + 1032, $l9);
$l12 = (namespace\__loadI64($l7 + 96));
namespace\__storeI64($l7 + 1024, $l12);
$l8 = (namespace\__loadI32($l7 + 88));
namespace\__storeI32($l7 + 1016, $l8);
if ((($l11 < 1))) { goto B478; }
namespace\f64(($l7 + 1088) & 0xFFFFFFFF);
B478:
$l4 = 1;
$l2 = (int)(($l9 < -6917529027641081856));
if ((((($l2) ? (((($l9 >> 56) & 255)) & 31) : $l12) !== 12))) { goto B484; }
$l4 = (int)(((namespace\f21(($l2) ? (($l7 + 1016) & 0xFFFFFFFF) : $l8, 1053523, 12)) !== 0));
B484:
if ((($l9 < 1))) { goto B491; }
namespace\f64(($l7 + 1016) & 0xFFFFFFFF);
B491:
if ((($l4 === 0))) { goto B496; }
$l9 = (F2059::run(($l7 + 1168) & 0xFFFFFFFF, $l6));
if ((((namespace\__loadI64($l7 + 1184)) < 1))) { goto B501; }
namespace\f64(($l7 + 1168) & 0xFFFFFFFF);
B501:
if (((($l9 & 255) !== 1))) { goto B449; }
$l2 = (((($l9 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
goto B282;
B496:
if ((((namespace\__loadI64($l7 + 1184)) < 1))) { goto B449; }
namespace\f64(($l7 + 1168) & 0xFFFFFFFF);
B449:
$l19 = ($l19 + 1) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32((($l18 + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
continue 1;
B354:
break;
}
F325::run($l33, $l32, $l31);
$l2 = (((($l11 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
goto B282;
B288:
namespace\f48(987732460, 16);
namespace\__trap();
B287:
$t141 = namespace\__loadI64($l3 + 264);
$l4 = (namespace\__loadI32((((namespace\__loadI32($l3 + 1416)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN)))) { goto B531; }
$l2 = (namespace\__loadI32((((((namespace\__loadI32($l3 + 256)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3028) & 0xFFFFFFFF)));
goto B282;
B531:
namespace\f48(435334018, 11);
namespace\__trap();
B284:
$l12 = (namespace\__loadI64($l7 + 1008));
$l5 = (namespace\__loadI32($l7 + 992));
$l9 = (namespace\__loadI64($l7 + 1000));
if ((($l9 === 0))) { goto B550; }
$l8 = (namespace\__loadI32($l7 + 996));
$t152 = namespace\__loadI64($l7 + 680);
$l4 = (namespace\__loadI328U($l7 + 664));
namespace\__storeI64($l7 + 408, ($l4) ? $t152 : 17);
$l2 = 0;
$t154 = namespace\__loadI32($l7 + 676);
namespace\__storeI32($l7 + 404, ($l4) ? $t154 : 0);
$t155 = namespace\__loadI32($l7 + 672);
namespace\__storeI32($l7 + 400, ($l4) ? $t155 : 1050228);
$t156 = namespace\__loadI64($l7 + 688);
$l20 = ($l4) ? $t156 : 0;
namespace\__storeI64($l7 + 416, $l20);
F1742::run(($l7 + 48) & 0xFFFFFFFF, ($l7 + 400) & 0xFFFFFFFF);
namespace\__storeI32($l7 + 332, 0);
$l11 = (namespace\__loadI64($l7 + 64));
namespace\__storeI64($l7 + 344, $l11);
$l22 = (namespace\__loadI64($l7 + 56));
namespace\__storeI64($l7 + 336, $l22);
$l4 = (namespace\__loadI32($l7 + 48));
namespace\__storeI32($l7 + 328, $l4);
if ((($l20 < 1))) { goto B580; }
namespace\f64(($l7 + 400) & 0xFFFFFFFF);
B580:
$l10 = (int)(($l11 < -6917529027641081856));
if ((((($l10) ? (((($l11 >> 56) & 255)) & 31) : $l22) !== 14))) { goto B585; }
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 328) & 0xFFFFFFFF) : $l4, 1057946, 14)) === 0));
B585:
if ((($l11 < 1))) { goto B592; }
namespace\f64(($l7 + 328) & 0xFFFFFFFF);
B592:
$t164 = namespace\__loadI64($l7 + 616);
$l4 = (namespace\__loadI328U($l7 + 600));
namespace\__storeI64($l7 + 384, ($l4) ? $t164 : 3);
$l10 = 0;
$t166 = namespace\__loadI32($l7 + 612);
namespace\__storeI32($l7 + 380, ($l4) ? $t166 : 0);
$t167 = namespace\__loadI32($l7 + 608);
namespace\__storeI32($l7 + 376, ($l4) ? $t167 : 1060259);
$t168 = namespace\__loadI64($l7 + 624);
$l22 = ($l4) ? $t168 : 0;
namespace\__storeI64($l7 + 392, $l22);
F1742::run(($l7 + 24) & 0xFFFFFFFF, ($l7 + 376) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 40));
$l20 = (namespace\__loadI64($l7 + 32));
$l4 = (namespace\__loadI32($l7 + 24));
if ((($l22 < 1))) { goto B616; }
namespace\f64(($l7 + 376) & 0xFFFFFFFF);
B616:
namespace\__storeI32($l7 + 524, 0);
namespace\__storeI64($l7 + 536, $l11);
namespace\__storeI64($l7 + 528, $l20);
namespace\__storeI32($l7 + 520, $l4);
$l1 = (int)(($l11 < -6917529027641081856));
$l20 = namespace\__add64((($l1) ? (((($l11 >> 56) & 255)) & 31) : $l20), -6);
if ((!((1 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B626; }
$l13 = 0;
goto B625;
B626:
$l4 = ($l1) ? (($l7 + 520) & 0xFFFFFFFF) : $l4;
$t174 = ($l20 & 0xFFFFFFFF);
if ($t174 === 0) { goto B635; } elseif ($t174 === 1) { goto B636; } else { goto B635; }
B636:
$l10 = (int)(((namespace\f21($l4, 1052246, 7)) === 0));
$l13 = $l10;
goto B625;
B635:
$l13 = (int)(((namespace\f21($l4, 1052417, 6)) === 0));
$l10 = 0;
B625:
if ((($l11 < 1))) { goto B649; }
namespace\f64(($l7 + 520) & 0xFFFFFFFF);
B649:
if (($l10)) { goto B655; }
$l11 = $l12;
$l4 = $l5;
goto B654;
B655:
namespace\f78($l7, 0, 0, 0, 40, $l9 << (1 & 63), 0, 2339832679);
namespace\__storeI64($l7 + 1200, 0);
namespace\__storeI32($l7 + 1196, 0);
namespace\__storeI64($l7 + 1208, (namespace\__loadI64($l7 + 16)));
namespace\__storeI6432($l7 + 1192, (namespace\__loadI64($l7)));
$l11 = $l9;
$l8 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== 0))) { goto B673; }
$l8 = ((((namespace\__mul32((($l9 & 0xFFFFFFFF)), 40)) + $l5) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B677; }
$l1 = (namespace\__loadI32((($l8 + 32) & 0xFFFFFFFF)));
$l29 = (namespace\__loadF64($l8));
$l4 = (namespace\f74(($l7 + 1192) & 0xFFFFFFFF, 40, 2339832679));
namespace\__storeI64($l4 + 8, 0);
namespace\__storeF64($l4, ($l29 * (-0.5)) + (1.0));
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 24, 0);
namespace\__storeI328($l4 + 38, 0);
namespace\__storeI3216($l4 + 36, 0);
namespace\__storeI32($l4 + 32, $l1);
$l8 = ($l8 + 4294967256) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B677:
$l11 = (namespace\__loadI64($l7 + 1208));
$l9 = (namespace\__loadI64($l7 + 1200));
$l8 = (namespace\__loadI32($l7 + 1196));
$l4 = (namespace\__loadI32($l7 + 1192));
if ((($l12 === 0))) { goto B654; }
namespace\f85($l5);
goto B654;
B673:
$l1 = (namespace\__loadI32((($l8 + 32) & 0xFFFFFFFF)));
$l29 = (namespace\__loadF64($l8));
$l4 = (namespace\f74(($l7 + 1192) & 0xFFFFFFFF, 40, 2339832679));
namespace\__storeI64($l4 + 8, 0);
namespace\__storeF64($l4, $l29 * (0.5));
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 24, 0);
namespace\__storeI328($l4 + 38, 0);
namespace\__storeI3216($l4 + 36, 0);
namespace\__storeI32($l4 + 32, $l1);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
continue 1;
}
B654:
if ((((namespace\__loadI328U($l7 + 632)) === 0))) { goto B732; }
namespace\__storeI64($l7 + 512, (namespace\__loadI64($l7 + 656)));
namespace\__storeI64($l7 + 504, (namespace\__loadI64($l7 + 648)));
namespace\__storeI64($l7 + 496, (namespace\__loadI64($l7 + 640)));
F1891::run(($l7 + 448) & 0xFFFFFFFF, ($l7 + 496) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 512)) < 1))) { goto B731; }
namespace\f64(($l7 + 496) & 0xFFFFFFFF);
goto B731;
B732:
namespace\__fill($__bloodpdfEngineM, ($l7 + 456) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l7 + 472, 4607182418800017408);
namespace\__storeI64($l7 + 448, 4607182418800017408);
B731:
namespace\__storeI328($l0 + 106, $l13);
namespace\__storeI328($l0 + 105, $l10);
namespace\__storeI328($l0 + 104, $l2);
namespace\__storeI64($l0 + 72, $l11);
namespace\__storeI64($l0 + 64, $l9);
namespace\__storeI32($l0 + 60, $l8);
namespace\__storeI32($l0 + 56, $l4);
namespace\__copy($__bloodpdfEngineM, $l14, ($l7 + 448) & 0xFFFFFFFF, 48);
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l7 + 592)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l7 + 584)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l7 + 576)));
$l8 = 1;
goto B31;
B550:
if ((($l12 === 0))) { goto B770; }
namespace\f85($l5);
B770:
if ((((namespace\__loadI64($l7 + 592)) === 0))) { goto B775; }
namespace\f85((namespace\__loadI6432U($l7 + 576)));
B775:
if ((((namespace\__loadI328U($l7 + 600)) !== 1))) { goto B782; }
F1026::run(($l7 + 600) & 0xFFFFFFFF);
B782:
if ((((namespace\__loadI328U($l7 + 632)) !== 1))) { goto B788; }
F1026::run(($l7 + 632) & 0xFFFFFFFF);
B788:
$l8 = 0;
if ((((namespace\__loadI328U($l7 + 664)) !== 1))) { goto B31; }
F1026::run(($l7 + 664) & 0xFFFFFFFF);
goto B31;
B283:
$l2 = $l6;
B282:
namespace\__store24($l7 + 968, 0, 5, 1056220);
namespace\__store24($l7 + 944, 0, 1, 1088756);
if ((!(($l28 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B813; }
F2060::run(($l7 + 888) & 0xFFFFFFFF, $l3, $l5);
if ((((namespace\__loadI328U($l7 + 888)) === 0))) { goto B811; }
$l4 = (namespace\__loadI32($l7 + 896));
namespace\__storeI32($l7 + 936, $l4);
$l9 = (namespace\__loadI64($l7 + 904));
namespace\__storeI64($l7 + 928, $l9);
namespace\__storeI64($l7 + 920, (namespace\__loadI64($l7 + 912)));
$l5 = ($l7 + 936) & 0xFFFFFFFF;
$l13 = ($l7 + 920) & 0xFFFFFFFF;
$l21 = ($l7 + 928) & 0xFFFFFFFF;
goto B812;
B813:
F1897::run(($l7 + 856) & 0xFFFFFFFF, $l1, $l5, 1228560);
if ((((namespace\__loadI328U($l7 + 856)) === 0))) { goto B834; }
if ((((namespace\__loadI64($l7 + 984)) < 1))) { goto B838; }
namespace\f64(($l7 + 968) & 0xFFFFFFFF);
B838:
namespace\__storeI64($l7 + 984, (namespace\__loadI64($l25 + 16)));
namespace\__storeI64($l7 + 976, (namespace\__loadI64($l25 + 8)));
namespace\__storeI64($l7 + 968, (namespace\__loadI64($l25)));
B834:
F1897::run(($l7 + 824) & 0xFFFFFFFF, $l1, $l5, 1228536);
if ((((namespace\__loadI328U($l7 + 824)) === 0))) { goto B852; }
if ((((namespace\__loadI64($l7 + 960)) < 1))) { goto B856; }
namespace\f64(($l7 + 944) & 0xFFFFFFFF);
B856:
namespace\__storeI64($l7 + 960, (namespace\__loadI64($l24 + 16)));
namespace\__storeI64($l7 + 952, (namespace\__loadI64($l24 + 8)));
namespace\__storeI64($l7 + 944, (namespace\__loadI64($l24)));
B852:
F1897::run(($l7 + 768) & 0xFFFFFFFF, $l1, $l5, 1247976);
if ((((namespace\__loadI328U($l7 + 768)) === 0))) { goto B811; }
namespace\__storeI64($l7 + 816, (namespace\__loadI64($l23 + 16)));
namespace\__storeI64($l7 + 808, (namespace\__loadI64($l23 + 8)));
namespace\__storeI64($l7 + 800, (namespace\__loadI64($l23)));
F1898::run(($l7 + 744) & 0xFFFFFFFF, ($l7 + 800) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 816)) < 1))) { goto B880; }
namespace\f64(($l7 + 800) & 0xFFFFFFFF);
B880:
$l5 = ($l7 + 744) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l7 + 744));
$l9 = (namespace\__loadI64($l7 + 752));
$l21 = $l16;
$l13 = $l15;
B812:
$l4 = (($l9 === 0)) ? 1299072 : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B895; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t245 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l8) ? (((($l11 >> 56) & 255)) & 31) : $t245), -10);
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B900; }
$l10 = ($l4 + 24) & 0xFFFFFFFF;
$t247 = ($l11 & 0xFFFFFFFF);
if ($t247 === 0) { goto B910; } elseif ($t247 === 1) { goto B900; } elseif ($t247 === 2) { goto B909; } else { goto B910; }
B910:
$t248 = namespace\__loadI32($l4);
if (((namespace\f21(($l8) ? $l4 : $t248, 1053549, 10)))) { goto B900; }
$l11 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l7 + 1208, $l11);
namespace\__storeI64($l7 + 1200, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l7 + 1192, (namespace\__loadI64($l10)));
if ((($l11 > 0))) { goto B926; }
if ((($l11 !== -5764607523034234880))) { goto B925; }
B926:
namespace\f73(($l7 + 1192) & 0xFFFFFFFF);
B925:
if ((((namespace\__loadI64($l7 + 984)) < 1))) { goto B934; }
namespace\f64(($l7 + 968) & 0xFFFFFFFF);
B934:
namespace\__storeI64($l7 + 984, (namespace\__loadI64($l7 + 1208)));
namespace\__storeI64($l7 + 976, (namespace\__loadI64($l7 + 1200)));
namespace\__storeI64($l7 + 968, (namespace\__loadI64($l7 + 1192)));
goto B900;
B909:
$t261 = namespace\__loadI32($l4);
if (((namespace\f21(($l8) ? $l4 : $t261, 1049855, 12)))) { goto B900; }
$l11 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l7 + 1152, $l11);
namespace\__storeI64($l7 + 1144, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l7 + 1136, (namespace\__loadI64($l10)));
if ((($l11 > 0))) { goto B960; }
if ((($l11 !== -5764607523034234880))) { goto B959; }
B960:
namespace\f73(($l7 + 1136) & 0xFFFFFFFF);
B959:
if ((((namespace\__loadI64($l7 + 960)) < 1))) { goto B968; }
namespace\f64(($l7 + 944) & 0xFFFFFFFF);
B968:
namespace\__storeI64($l7 + 960, (namespace\__loadI64($l7 + 1152)));
namespace\__storeI64($l7 + 952, (namespace\__loadI64($l7 + 1144)));
namespace\__storeI64($l7 + 944, (namespace\__loadI64($l7 + 1136)));
B900:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
B895:
$t274 = namespace\__loadI32($l5);
$t275 = namespace\__loadI64($l21);
$t276 = namespace\__loadI64($l13);
F325::run($t274, $t275, $t276);
B811:
$l9 = (F2059::run(($l7 + 968) & 0xFFFFFFFF, $l2));
if ((((namespace\__loadI64($l7 + 984)) < 1))) { goto B993; }
namespace\f64(($l7 + 968) & 0xFFFFFFFF);
B993:
if (((((int)((($l9 & 255) === 0))) === 0))) { goto B1000; }
$l34 = 255.0;
$l8 = 0;
$l10 = 0;
$l5 = 0;
goto B999;
B1000:
$l5 = (((($l9 >> 24) & 1099511627775)) & 0xFFFFFFFF);
$l10 = (((($l9 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l34 = (float)(((((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF)) & 255);
$l8 = (((($l9 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
B999:
F2061::run(($l7 + 72) & 0xFFFFFFFF, ($l7 + 944) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l7 + 80));
$l11 = (namespace\__loadI64($l7 + 72));
if ((((namespace\__loadI64($l7 + 960)) < 1))) { goto B1019; }
namespace\f64(($l7 + 944) & 0xFFFFFFFF);
B1019:
$l2 = (F2049::run(((($l11 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l9))[1])) * $l34));
$l29 = (namespace\f374($l29, 0.0, 1.0));
$l4 = (namespace\f74(($l7 + 992) & 0xFFFFFFFF, 40, 1975464921));
namespace\__storeI64($l4 + 8, 0);
namespace\__storeF64($l4, $l29);
namespace\__storeI64($l4 + 16, 0);
namespace\__storeI64($l4 + 24, 0);
namespace\__storeI328($l4 + 38, 0);
namespace\__storeI3216($l4 + 36, 0);
namespace\__storeI328($l4 + 35, $l2);
namespace\__storeI328($l4 + 34, $l5);
namespace\__storeI328($l4 + 33, $l10);
namespace\__storeI328($l4 + 32, $l8);
B281:
$l5 = (namespace\__loadI32((($l17 + 8) & 0xFFFFFFFF)));
continue 1;
}
B258:
if ((((namespace\__loadI64($l7 + 592)) === 0))) { goto B1047; }
namespace\f85((namespace\__loadI6432U($l7 + 576)));
B1047:
if ((((namespace\__loadI328U($l7 + 600)) !== 1))) { goto B1054; }
F1026::run(($l7 + 600) & 0xFFFFFFFF);
B1054:
if ((((namespace\__loadI328U($l7 + 632)) !== 1))) { goto B1060; }
F1026::run(($l7 + 632) & 0xFFFFFFFF);
B1060:
$l8 = 0;
if ((((namespace\__loadI328U($l7 + 664)) !== 1))) { goto B31; }
F1026::run(($l7 + 664) & 0xFFFFFFFF);
B31:
namespace\__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l7 + 1248) & 0xFFFFFFFF;
}
}
