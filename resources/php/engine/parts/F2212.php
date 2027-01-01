<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2212 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 2064) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
$l14 = (F1568::run($l0, $l7, 5, ($l4 + 232) & 0xFFFFFFFF));
if (((($l14 & 255) !== 1))) { goto B21; }
$l15 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
F2211::run(($l12 + 144) & 0xFFFFFFFF, $l0, $l15, 1240872, 1240512);
namespace\__storeI32($l12 + 1028, 0);
$l14 = (namespace\__loadI64($l12 + 160));
namespace\__storeI64($l12 + 1040, $l14);
$l16 = (namespace\__loadI64($l12 + 152));
namespace\__storeI64($l12 + 1032, $l16);
$l13 = (namespace\__loadI32($l12 + 144));
namespace\__storeI32($l12 + 1024, $l13);
F2211::run(($l12 + 120) & 0xFFFFFFFF, $l0, $l15, 1240656, 1240416);
namespace\__storeI32($l12 + 1004, 0);
$l17 = (namespace\__loadI64($l12 + 136));
namespace\__storeI64($l12 + 1016, $l17);
$l18 = (namespace\__loadI64($l12 + 128));
namespace\__storeI64($l12 + 1008, $l18);
$l19 = (namespace\__loadI32($l12 + 120));
namespace\__storeI32($l12 + 1000, $l19);
F2477::run(($l12 + 96) & 0xFFFFFFFF, $l0, $l1, 1240800, $l8);
$l20 = (namespace\__loadI64($l12 + 112));
namespace\__storeI64($l12 + 992, $l20);
$l21 = (namespace\__loadI64($l12 + 104));
namespace\__storeI64($l12 + 984, $l21);
namespace\__storeI64($l12 + 976, (namespace\__loadI64($l12 + 96)));
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0))) { goto B59; }
$l20 = (namespace\__loadI64($l12 + 992));
namespace\__storeI64($l12 + 304, $l20);
$l21 = (namespace\__loadI64($l12 + 984));
namespace\__storeI64($l12 + 296, $l21);
namespace\__storeI64($l12 + 288, (namespace\__loadI64($l12 + 976)));
goto B58;
B59:
if ((($l20 < 1))) { goto B72; }
namespace\f64(($l12 + 976) & 0xFFFFFFFF);
B72:
F2477::run(($l12 + 72) & 0xFFFFFFFF, $l0, $l15, 1240992, $l8);
$l20 = (namespace\__loadI64($l12 + 88));
namespace\__storeI64($l12 + 304, $l20);
$l21 = (namespace\__loadI64($l12 + 80));
namespace\__storeI64($l12 + 296, $l21);
namespace\__storeI64($l12 + 288, (namespace\__loadI64($l12 + 72)));
B58:
$l22 = 0;
$l23 = (int)(($l20 < -6917529027641081856));
if ((((($l23) ? (((($l20 >> 56) & 255)) & 31) : $l21) !== 5))) { goto B88; }
$t20 = namespace\__loadI32($l12 + 288);
$l22 = (int)(((namespace\f21(($l23) ? (($l12 + 288) & 0xFFFFFFFF) : $t20, 1060765, 5)) === 0));
B88:
if ((($l20 < 1))) { goto B96; }
namespace\f64(($l12 + 288) & 0xFFFFFFFF);
B96:
$l23 = (int)(($l14 < -6917529027641081856));
$l20 = ($l23) ? (((($l14 >> 56) & 255)) & 31) : $l16;
if ((($l20 !== 14))) { goto B102; }
if (((namespace\f21(($l23) ? (($l12 + 1024) & 0xFFFFFFFF) : $l13, 1058070, 14)))) { goto B102; }
$l23 = (int)(($l17 < -6917529027641081856));
if ((((($l23) ? (((($l17 >> 56) & 255)) & 31) : $l18) !== 17))) { goto B110; }
if ((((namespace\f21(($l23) ? (($l12 + 1000) & 0xFFFFFFFF) : $l19, 1050228, 17)) === 0))) { goto B102; }
B110:
namespace\__zero24($l12 + 952);
namespace\__storeI64($l12 + 944, 0);
goto B101;
B102:
F2478::run(($l12 + 944) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
B101:
namespace\__copy($__bloodpdfEngineM, ($l12 + 896) & 0xFFFFFFFF, $l4, 48);
$l16 = (namespace\__loadI64($l2 + 16));
$t30 = namespace\__loadI64($l2 + 8);
$l3 = (int)(($l16 < -6917529027641081856));
if ((((($l3) ? (((($l16 >> 56) & 255)) & 31) : $t30) !== 3))) { goto B127; }
$t32 = namespace\__loadI32($l2);
if (((namespace\f21(($l3) ? $l2 : $t32, 1058081, 3)))) { goto B127; }
$l24 = (namespace\__loadF64($l4 + 440));
$l25 = (F1894::run($l0, $l1, 1244624, $l5, $l24));
$l24 = (F1894::run($l0, $l1, 1244696, $l6, $l24));
namespace\__storeI64($l12 + 248, 0);
namespace\__storeI64($l12 + 240, 4607182418800017408);
namespace\__storeI64($l12 + 256, 0);
namespace\__storeF64($l12 + 280, $l24);
namespace\__storeF64($l12 + 272, $l25);
namespace\__storeI64($l12 + 264, 4607182418800017408);
F1433::run(($l12 + 896) & 0xFFFFFFFF, $l4, ($l12 + 240) & 0xFFFFFFFF);
namespace\__storeF64($l12 + 944, (namespace\__loadF64($l12 + 944)) - $l25);
namespace\__storeF64($l12 + 952, (namespace\__loadF64($l12 + 952)) - $l24);
B127:
$l2 = 0;
if ((($l20 !== 14))) { goto B157; }
$l2 = (int)(((namespace\f21((($l14 < -6917529027641081856)) ? (($l12 + 1024) & 0xFFFFFFFF) : $l13, 1058070, 14)) === 0));
B157:
if ((($l14 < 1))) { goto B163; }
namespace\f64(($l12 + 1024) & 0xFFFFFFFF);
B163:
if ((($l2 === 0))) { goto B169; }
$l25 = (namespace\__loadF64($l4 + 440));
F1895::run(($l12 + 56) & 0xFFFFFFFF, $l0, $l15, 1244624, $l5, $l25);
$l24 = (namespace\__loadF64($l12 + 64));
$l14 = (namespace\__loadI64($l12 + 56));
F1895::run(($l12 + 40) & 0xFFFFFFFF, $l0, $l15, 1244696, $l6, $l25);
$l26 = (namespace\__loadF64($l12 + 48));
$l20 = (namespace\__loadI64($l12 + 40));
F1895::run(($l12 + 24) & 0xFFFFFFFF, $l0, $l15, 1247696, $l5, $l25);
$l27 = (namespace\__loadF64($l12 + 32));
$l16 = (namespace\__loadI64($l12 + 24));
F1895::run(($l12 + 8) & 0xFFFFFFFF, $l0, $l15, 1241016, $l6, $l25);
$l28 = (($l14 === 0)) ? ($l5 * (-0.1)) : $l24;
$l26 = (($l20 === 0)) ? ($l6 * (-0.1)) : $l26;
$l25 = (($l16 === 0)) ? ($l5 * (1.2)) : $l27;
$t51 = namespace\__loadF64($l12 + 16);
$l24 = (((namespace\__loadI64($l12 + 8)) === 0)) ? ($l6 * (1.2)) : $t51;
goto B168;
B169:
$l25 = (F2051::run($l0, $l15, 1244624, -0.1));
$t54 = namespace\__loadF64($l12 + 944);
$l26 = (namespace\__loadF64($l12 + 960));
$l28 = $t54 + ($l25 * $l26);
$l27 = (F2051::run($l0, $l15, 1244696, -0.1));
$l29 = (namespace\__loadF64($l12 + 952));
$l24 = (namespace\__loadF64($l12 + 968));
$t59 = F2051::run($l0, $l15, 1247696, 1.2);
$l25 = $l26 * $t59;
$l26 = $l29 + ($l27 * $l24);
$t60 = F2051::run($l0, $l15, 1241016, 1.2);
$l24 = $l24 * $t60;
B168:
if ((($l25 <= (1.0E-9)))) { goto B218; }
if ((($l24 <= (1.0E-9)))) { goto B218; }
$l4 = 0;
$l2 = (int)(($l17 < -6917529027641081856));
if ((((($l2) ? (((($l17 >> 56) & 255)) & 31) : $l18) !== 17))) { goto B224; }
$l4 = (int)(((namespace\f21(($l2) ? (($l12 + 1000) & 0xFFFFFFFF) : $l19, 1050228, 17)) === 0));
B224:
if ((($l17 < 1))) { goto B231; }
namespace\f64(($l12 + 1000) & 0xFFFFFFFF);
B231:
if ((($l4 === 0))) { goto B217; }
namespace\__storeI64($l12 + 200, 0);
namespace\__storeF64($l12 + 192, (namespace\__loadF64($l12 + 960)));
namespace\__storeI64($l12 + 208, 0);
namespace\__storeF64($l12 + 232, (namespace\__loadF64($l12 + 952)));
namespace\__storeF64($l12 + 224, (namespace\__loadF64($l12 + 944)));
namespace\__storeF64($l12 + 216, (namespace\__loadF64($l12 + 968)));
F1433::run(($l12 + 832) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF, ($l12 + 192) & 0xFFFFFFFF);
$l27 = 1.0;
$l29 = 1.0;
goto B216;
B218:
$l13 = 2;
if ((($l17 < 1))) { goto B21; }
namespace\f64(($l12 + 1000) & 0xFFFFFFFF);
goto B21;
B217:
namespace\__copy($__bloodpdfEngineM, ($l12 + 832) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF, 48);
$l27 = $l5;
$l29 = $l6;
B216:
namespace\__storeF64($l12 + 888, $l29);
namespace\__storeF64($l12 + 880, $l27);
namespace\__storeI64($l12 + 808, 0);
namespace\__storeI64($l12 + 816, 0);
namespace\__storeI64($l12 + 824, 0);
F2213::run(($l12 + 168) & 0xFFFFFFFF, $l28, $l26, $l25, $l24, ($l12 + 896) & 0xFFFFFFFF);
F1842::run(($l12 + 808) & 0xFFFFFFFF, ($l12 + 168) & 0xFFFFFFFF, 0);
namespace\__storeI64($l12 + 2040, 0);
namespace\__storeI64($l12 + 2048, 0);
namespace\__storeI64($l12 + 2056, 0);
$l4 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = 4294967295;
if ((($l4 === 4294967295))) { goto B274; }
$t73 = namespace\__loadI64($l0 + 152);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t73 ^ \PHP_INT_MIN)))) { goto B281; }
$l2 = ((namespace\__loadI32($l0 + 144)) + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 27) & 0xFFFFFFFF))) !== 1))) { goto B275; }
$t78 = namespace\__loadI64($l12 + 2048);
if ((((127 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN)))) { goto B275; }
namespace\__storeI32((namespace\f74(($l12 + 2040) & 0xFFFFFFFF, 4, 1898507093)), $l4);
$l4 = (namespace\__loadI32($l2));
continue 1;
B281:
break;
}
namespace\f48(949253546, 12);
namespace\__trap();
B275:
$l2 = $l4;
B274:
$t82 = namespace\__loadI32($l7 + 392);
F1570::run(($l12 + 1544) & 0xFFFFFFFF, ($l12 + 832) & 0xFFFFFFFF, $t82);
$t83 = namespace\__loadI64($l8 + 2432);
$l14 = $l2;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t83 ^ \PHP_INT_MIN)))) { goto B311; }
$t85 = namespace\__loadI64($l0 + 152);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN)))) { goto B310; }
if ((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B311; }
$t90 = namespace\__loadI64($l8 + 736);
$l4 = (namespace\__loadI32((((namespace\__loadI32($l8 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN)))) { goto B309; }
$l4 = ((namespace\__loadI32($l8 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l12 + 2018, (namespace\__loadI32($l4 + 3028)));
namespace\__storeI328($l12 + 2029, (int)(((namespace\__loadI328U($l4 + 3041)) === 0)));
B311:
namespace\__storeI328($l12 + 2034, 1);
$l14 = (namespace\__loadI64($l12 + 2048));
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B337; }
$l1 = (namespace\__loadI32($l12 + 2040));
goto B308;
B337:
$l1 = (namespace\__loadI32($l12 + 2040));
$l20 = (($l14 >> 1) & 9223372036854775807);
if ((namespace\__ltu64(((\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1))), $l20))) { goto B308; }
$l4 = ((((((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l2 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B308; }
$l13 = (namespace\__loadI32($l2));
namespace\__storeI32($l2, (namespace\__loadI32($l4)));
namespace\__storeI32($l4, $l13);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
B310:
namespace\f48(949253546, 52);
namespace\__trap();
B309:
namespace\f48(949253546, 60);
namespace\__trap();
B308:
$l25 = 1.0;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B376; }
$t106 = namespace\__loadI32($l4);
F1986::run(($l12 + 1544) & 0xFFFFFFFF, $l0, $t106, $l5, $l6, $l8, 0);
$l25 = (namespace\__loadF64($l12 + 1960));
F2210::run(($l12 + 1048) & 0xFFFFFFFF, ($l12 + 1544) & 0xFFFFFFFF);
F1573::run(($l12 + 1544) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l12 + 1544) & 0xFFFFFFFF, ($l12 + 1048) & 0xFFFFFFFF, 496);
namespace\__copy($__bloodpdfEngineM, ($l12 + 1544) & 0xFFFFFFFF, ($l12 + 832) & 0xFFFFFFFF, 48);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
B376:
if ((((namespace\__loadI64($l12 + 2056)) === 0))) { goto B394; }
namespace\f85($l1);
B394:
namespace\__storeF64($l12 + 2008, $l25);
namespace\__copy($__bloodpdfEngineM, ($l12 + 312) & 0xFFFFFFFF, ($l12 + 1544) & 0xFFFFFFFF, 496);
$l13 = 1;
F2205::run($l0, $l15, ($l12 + 312) & 0xFFFFFFFF, $l27, $l29, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, ($l12 + 808) & 0xFFFFFFFF);
F1573::run(($l12 + 312) & 0xFFFFFFFF);
F1414::run(($l12 + 808) & 0xFFFFFFFF);
F1745::run($l11, $l22, ($l12 + 808) & 0xFFFFFFFF);
B21:
$__bloodpdfEngineG0 = ($l12 + 2064) & 0xFFFFFFFF;
return $l13;
}
}
