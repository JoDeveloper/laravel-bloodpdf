<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F415 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l31 = 0.0;
$l32 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = (int)(($l3 === 0));
if (($l12)) { goto B29; }
namespace\f78(($l7 + 160) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
$l10 = (namespace\__loadI32($l7 + 160));
$l11 = (namespace\__loadI64($l7 + 176));
B29:
namespace\__store24($l7 + 328, $l11, 0, $l10);
if (($l12)) { goto B43; }
namespace\f78(($l7 + 136) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
$l9 = (namespace\__loadI32($l7 + 136));
$l8 = (namespace\__loadI64($l7 + 152));
B43:
namespace\__store24($l7 + 304, $l8, 0, $l9);
$l13 = ($l1 + 280) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l3))) { goto B61; }
$l15 = ($l2 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 192))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l15 + 188)) !== 1))) { goto B65; }
$l8 = (namespace\__loadI64((($l15 + 96) & 0xFFFFFFFF)));
if ((($l8 !== 0))) { goto B64; }
B65:
$l8 = (namespace\__loadI64((($l15 + 80) & 0xFFFFFFFF)));
$t12 = namespace\__loadI64((($l15 + 72) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l11 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t12;
if ((($l11 === 0))) { goto B76; }
namespace\__storeI64($l7 + 648, $l11);
namespace\__storeI32($l7 + 644, 0);
$l10 = (int)(($l8 === 0));
namespace\__storeI64($l7 + 656, ($l10) ? 0 : -5764607523034234880);
$t14 = namespace\__loadI32($l15 + 64);
namespace\__storeI32($l7 + 640, ($l9) ? (($l15 + 64) & 0xFFFFFFFF) : $t14);
if (($l10)) { goto B75; }
namespace\f73(($l7 + 640) & 0xFFFFFFFF);
goto B75;
B76:
$l8 = (namespace\__loadI64((($l15 + 56) & 0xFFFFFFFF)));
$t17 = namespace\__loadI64((($l15 + 48) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l11 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t17;
if ((($l11 === 0))) { goto B95; }
namespace\__storeI64($l7 + 648, $l11);
namespace\__storeI32($l7 + 644, 0);
$l10 = (int)(($l8 === 0));
namespace\__storeI64($l7 + 656, ($l10) ? 0 : -5764607523034234880);
$t19 = namespace\__loadI32($l15 + 40);
namespace\__storeI32($l7 + 640, ($l9) ? (($l15 + 40) & 0xFFFFFFFF) : $t19);
if (($l10)) { goto B75; }
namespace\f73(($l7 + 640) & 0xFFFFFFFF);
goto B75;
B95:
namespace\__store24($l7 + 640, 0, 9, 1060800);
B75:
namespace\__storeI64($l7 + 464, (namespace\__loadI64($l7 + 656)));
namespace\__storeI64($l7 + 456, (namespace\__loadI64($l7 + 648)));
namespace\__storeI64($l7 + 448, (namespace\__loadI64($l7 + 640)));
namespace\__storeI64($l7 + 424, 0);
namespace\__storeI64($l7 + 432, 0);
namespace\__storeI64($l7 + 440, 0);
namespace\f98(($l7 + 424) & 0xFFFFFFFF, 1092149, 41);
F1791::run(($l7 + 424) & 0xFFFFFFFF, ($l7 + 640) & 0xFFFFFFFF);
$t24 = namespace\__loadI32($l7 + 448);
$l8 = (namespace\__loadI64($l7 + 464));
$l9 = (int)(($l8 < -6917529027641081856));
$l12 = ($l9) ? (($l7 + 448) & 0xFFFFFFFF) : $t24;
$t26 = namespace\__loadI64($l7 + 456);
$l11 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t26;
if ((($l11 === 12))) { goto B136; }
$l10 = 1;
if ((($l11 !== 6))) { goto B135; }
if (((namespace\f21($l12, 1055812, 6)))) { goto B135; }
$l9 = ($l7 + 424) & 0xFFFFFFFF;
if ((($l8 < 1))) { goto B60; }
namespace\f64(($l7 + 640) & 0xFFFFFFFF);
goto B60;
B136:
$l10 = (int)(((namespace\f21($l12, 1052738, 12)) !== 0));
B135:
if ((($l8 < 1))) { goto B156; }
namespace\f64(($l7 + 640) & 0xFFFFFFFF);
B156:
$l9 = ($l7 + 424) & 0xFFFFFFFF;
if ((($l10 === 0))) { goto B60; }
namespace\f98(($l7 + 424) & 0xFFFFFFFF, 1057124, 27);
goto B60;
B64:
$l16 = (namespace\__loadI328U($l1 + 866));
$l11 = (namespace\__loadI64((($l15 + 56) & 0xFFFFFFFF)));
$t37 = namespace\__loadI64((($l15 + 48) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l17 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $t37;
if ((($l17 === 0))) { goto B170; }
namespace\__storeI64($l7 + 920, $l17);
namespace\__storeI32($l7 + 916, 0);
$l10 = (int)(($l11 === 0));
namespace\__storeI64($l7 + 928, ($l10) ? 0 : -5764607523034234880);
$t39 = namespace\__loadI32($l15 + 40);
namespace\__storeI32($l7 + 912, ($l9) ? (($l15 + 40) & 0xFFFFFFFF) : $t39);
if (($l10)) { goto B169; }
namespace\f73(($l7 + 912) & 0xFFFFFFFF);
goto B169;
B170:
namespace\__store24($l7 + 912, 0, 15, 1052112);
B169:
namespace\__storeI64($l7 + 656, (namespace\__loadI64($l7 + 928)));
namespace\__storeI64($l7 + 648, (namespace\__loadI64($l7 + 920)));
namespace\__storeI64($l7 + 640, (namespace\__loadI64($l7 + 912)));
namespace\__storeI64($l7 + 592, 0);
namespace\__storeI64($l7 + 600, 0);
namespace\__storeI64($l7 + 608, 0);
namespace\f98(($l7 + 592) & 0xFFFFFFFF, 1094321, 9);
F713::run(($l7 + 592) & 0xFFFFFFFF, $l8);
$l9 = (namespace\__loadI32($l7 + 592));
$l11 = (namespace\__loadI64($l7 + 600));
$t46 = namespace\__loadI32($l15 + 88);
$l12 = (F428::run($l13, (($l11 === 0)) ? 1299392 : $l9, $l11, $t46, $l8, $l16));
if ((((namespace\__loadI64($l7 + 608)) === 0))) { goto B212; }
namespace\f85($l9);
B212:
$l10 = (namespace\__loadI3216S($l15 + 14));
$l9 = (namespace\__loadI3216U($l15 + 12));
if ((($l9 === 1000))) { goto B222; }
if (($l9)) { goto B221; }
B222:
$l17 = ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10);
$l8 = (namespace\__loadI6416S($l15 + 20));
$l8 = (($l8 === 0)) ? $l17 : $l8;
$l18 = (namespace\__loadI6416S($l15 + 30));
$l19 = (namespace\__loadI6416S($l15 + 28));
$l20 = (namespace\__loadI6416S($l15 + 26));
$l21 = (namespace\__loadI6416S($l15 + 24));
$l22 = (namespace\__loadI6416S($l15 + 16));
goto B220;
B221:
$l23 = namespace\__divs32(((((namespace\__loadI3216S($l15 + 16)) * 1000) & 0xFFFFFFFF)), $l9);
$l17 = namespace\__s32((namespace\__divs32(((($l10 * 1000) & 0xFFFFFFFF)), $l9)));
$l8 = $l17;
$l10 = (namespace\__loadI3216S($l15 + 20));
if ((($l10 === 0))) { goto B250; }
$l8 = namespace\__s32((namespace\__divs32(((($l10 * 1000) & 0xFFFFFFFF)), $l9)));
B250:
$l22 = ($l23 >= 0x80000000 ? $l23 - 0x100000000 : $l23);
$l18 = namespace\__s32((namespace\__divs32(((((namespace\__loadI3216S($l15 + 30)) * 1000) & 0xFFFFFFFF)), $l9)));
$l19 = namespace\__s32((namespace\__divs32(((((namespace\__loadI3216S($l15 + 28)) * 1000) & 0xFFFFFFFF)), $l9)));
$l20 = namespace\__s32((namespace\__divs32(((((namespace\__loadI3216S($l15 + 26)) * 1000) & 0xFFFFFFFF)), $l9)));
$l21 = namespace\__s32((namespace\__divs32(((((namespace\__loadI3216S($l15 + 24)) * 1000) & 0xFFFFFFFF)), $l9)));
B220:
$l11 = 0;
namespace\__storeI64($l7 + 400, 0);
namespace\__storeI64($l7 + 408, 0);
namespace\__storeI64($l7 + 416, 0);
$l9 = (namespace\__loadI3216U($l15 + 32));
$l10 = (namespace\__loadI32($l15 + 8));
namespace\f98(($l7 + 400) & 0xFFFFFFFF, 1093301, 35);
F1791::run(($l7 + 400) & 0xFFFFFFFF, ($l7 + 912) & 0xFFFFFFFF);
F433::run(($l7 + 400) & 0xFFFFFFFF, 1246352, (($l10) ? $l10 : 32));
namespace\f98(($l7 + 400) & 0xFFFFFFFF, 1061098, 12);
F2022::run(($l7 + 400) & 0xFFFFFFFF, $l21, $l20, $l19, $l18);
namespace\f98(($l7 + 400) & 0xFFFFFFFF, 1093532, 15);
$t69 = namespace\__loadF64($l15);
F716::run(($l7 + 400) & 0xFFFFFFFF, $t69);
F2529::run(($l7 + 400) & 0xFFFFFFFF, 1245584, $l17);
F2529::run(($l7 + 400) & 0xFFFFFFFF, 1245224, $l22);
F2529::run(($l7 + 400) & 0xFFFFFFFF, 1245464, $l8);
F2529::run(($l7 + 400) & 0xFFFFFFFF, 1246472, namespace\__s16(((($l9) ? $l9 : 80)) & 65535));
F429::run(($l7 + 400) & 0xFFFFFFFF, 1245656, $l12);
namespace\f98(($l7 + 400) & 0xFFFFFFFF, 1068703, 3);
$l24 = (F903::run($l13, ($l7 + 400) & 0xFFFFFFFF));
$l9 = (namespace\__loadI32($l15 + 112));
$l10 = 0;
$l8 = (namespace\__loadI64($l15 + 120));
$l12 = (int)(($l8 === 0));
if (($l12)) { goto B294; }
namespace\f78(($l7 + 112) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 2365085623);
$l10 = (namespace\__loadI32($l7 + 112));
$l11 = (namespace\__loadI64($l7 + 128));
B294:
$l9 = ($l12) ? 1299392 : $l9;
namespace\__store24($l7 + 448, $l11, 0, $l10);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B311; }
$l10 = (namespace\__loadI32($l9));
namespace\__storeI32((namespace\f74(($l7 + 448) & 0xFFFFFFFF, 4, 2365085623)), $l10);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B311:
$l17 = 1;
$l11 = (namespace\__loadI64($l7 + 456));
$l18 = (((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 1;
$l23 = (namespace\__loadI32($l7 + 448));
$l12 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l18))) { goto B335; }
$l9 = ($l23 + (((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l25 = (namespace\__loadI3216U($l9 + 2));
$l10 = (namespace\__loadI3216U($l9));
$l9 = $l12;
$l8 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l8 === 0))) === 0))) { goto B347; }
$l8 = 0;
goto B334;
B347:
if ((((namespace\__loadI3216U($l9)) <= ($l10 & 65535)))) { goto B334; }
$t87 = namespace\__loadI32($l9);
namespace\__storeI32((($l9 + 4) & 0xFFFFFFFF), $t87);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B335:
$l17 = (namespace\__loadI64($l7 + 464));
namespace\f97(($l7 + 376) & 0xFFFFFFFF, namespace\__add64(($l11 << (3 & 63)), 256));
namespace\f98(($l7 + 376) & 0xFFFFFFFF, 1092100, 48);
F1791::run(($l7 + 376) & 0xFFFFFFFF, ($l7 + 912) & 0xFFFFFFFF);
namespace\f98(($l7 + 376) & 0xFFFFFFFF, 1068632, 74);
F429::run(($l7 + 376) & 0xFFFFFFFF, 1245752, $l24);
namespace\f98(($l7 + 376) & 0xFFFFFFFF, 1089032, 9);
if ((($l11 === 0))) { goto B372; }
namespace\f98(($l7 + 376) & 0xFFFFFFFF, 1061571, 5);
$l25 = ($l23 + 4) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B381; }
$l9 = ((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l12 = ($l23 + $l9) & 0xFFFFFFFF;
$l10 = (namespace\__loadI3216U($l12));
F713::run(($l7 + 376) & 0xFFFFFFFF, $l10 & 65535);
namespace\f98(($l7 + 376) & 0xFFFFFFFF, 1061664, 2);
$t92 = namespace\__loadI6416U((($l12 + 2) & 0xFFFFFFFF));
F713::run(($l7 + 376) & 0xFFFFFFFF, $t92);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = ($l25 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B396; }
$l8 = $l11;
goto B380;
B396:
$l10 = (($l10 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l10 & 65535;
if ((($l12 !== $l10))) { goto B402; }
if ((((namespace\__loadI3216U($l9)) !== $l12))) { goto B380; }
namespace\f99(($l7 + 376) & 0xFFFFFFFF, 32);
$t97 = namespace\__loadI6416U((($l9 + 2) & 0xFFFFFFFF));
F713::run(($l7 + 376) & 0xFFFFFFFF, $t97);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = (namespace\__loadI3216U($l9));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
B402:
break;
}
namespace\f45(1367470009, 302);
namespace\__trap();
B381:
if ((($l17 === 0))) { goto B424; }
namespace\f85($l23);
B424:
namespace\f99(($l7 + 376) & 0xFFFFFFFF, 93);
goto B371;
B380:
namespace\f98(($l7 + 376) & 0xFFFFFFFF, 1093801, 2);
continue 1;
}
B372:
if ((($l17 === 0))) { goto B371; }
namespace\f85($l23);
B371:
namespace\f98(($l7 + 376) & 0xFFFFFFFF, 1068428, 26);
$l9 = (F903::run($l13, ($l7 + 376) & 0xFFFFFFFF));
$l8 = (namespace\__loadI64((($l15 + 176) & 0xFFFFFFFF)));
$t103 = namespace\__loadI64((($l15 + 168) & 0xFFFFFFFF));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t103) === 0))) { goto B444; }
F1035::run(($l7 + 448) & 0xFFFFFFFF, ($l15 + 160) & 0xFFFFFFFF);
goto B443;
B444:
$t105 = namespace\__loadI32($l15 + 136);
$l8 = (namespace\__loadI64($l15 + 144));
F710::run(($l7 + 88) & 0xFFFFFFFF, (($l8 === 0)) ? 1299392 : $t105, $l8, 1299392, 0);
namespace\__storeI32($l7 + 892, 0);
$l8 = (namespace\__loadI64($l7 + 104));
namespace\__storeI64($l7 + 904, $l8);
namespace\__storeI64($l7 + 896, (namespace\__loadI64($l7 + 96)));
namespace\__storeI32($l7 + 888, (namespace\__loadI32($l7 + 88)));
F1035::run(($l7 + 448) & 0xFFFFFFFF, ($l7 + 888) & 0xFFFFFFFF);
if ((($l8 <= 0))) { goto B443; }
namespace\f64(($l7 + 888) & 0xFFFFFFFF);
B443:
$l12 = (namespace\__loadI32($l7 + 448));
$l8 = (namespace\__loadI64($l7 + 456));
$l10 = (F428::run($l13, 1299392, 0, (($l8 === 0)) ? 1299392 : $l12, $l8, $l16));
if ((((namespace\__loadI64($l7 + 464)) === 0))) { goto B476; }
namespace\f85($l12);
B476:
namespace\__zero24($l7 + 352);
namespace\f98(($l7 + 352) & 0xFFFFFFFF, 1092191, 41);
F1791::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 640) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 656)) < 1))) { goto B487; }
namespace\f64(($l7 + 640) & 0xFFFFFFFF);
B487:
F429::run(($l7 + 352) & 0xFFFFFFFF, 1246856, $l9);
F429::run(($l7 + 352) & 0xFFFFFFFF, 1247888, $l10);
$l9 = ($l7 + 352) & 0xFFFFFFFF;
goto B60;
B334:
$l9 = ($l23 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI3216($l9 + 2, $l25);
namespace\__storeI3216($l9, $l10);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
continue 1;
}
B61:
$l23 = (namespace\__loadI328U($l1 + 866));
$l25 = (namespace\__loadI32($l1 + 408));
namespace\__storeI64($l1 + 408, 0);
$l18 = (namespace\__loadI64($l1 + 416));
namespace\__storeI64($l1 + 416, 0);
$l17 = (namespace\__loadI64($l1 + 424));
namespace\__storeI64($l1 + 424, 0);
$l8 = $l18;
$l9 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B519; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 448) & 0xFFFFFFFF, $l9, 40);
if ((($l17 !== 0))) { goto B525; }
F2530::run(($l7 + 448) & 0xFFFFFFFF);
B525:
$l10 = (namespace\__loadI32($l7 + 448));
$l11 = (namespace\__loadI64($l7 + 456));
F2499::run(($l7 + 640) & 0xFFFFFFFF, $l13, (($l11 === 0)) ? 1299392 : $l10, $l11, $l23);
$l12 = (namespace\__loadI32($l7 + 484));
$t127 = namespace\__loadI64($l7 + 464);
F2531::run($l10, $l11, $t127);
F434::run($l13, $l12, ($l7 + 640) & 0xFFFFFFFF);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l9 = ($l9 + 40) & 0xFFFFFFFF;
continue 1;
}
B519:
$l9 = 0;
$l8 = (namespace\__loadI64(0 + 1299160));
$l11 = $l8 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l8 & -4294967296));
F2532::run($l25, ($l25) ? ((($l17 === 0)) ? $l18 : 0) : $l18, $l17);
namespace\__storeI6432(0 + 1299160, $l8);
F422::run($l1);
$l8 = (namespace\__loadI64($l7 + 336));
$l17 = (namespace\__loadI64($l1 + 200));
namespace\f97(($l7 + 280) & 0xFFFFFFFF, namespace\__add64((((\is_int($v64 = $l8 + $l17) ? $v64 : namespace\__add64($l8, $l17))) << (4 & 63)), 16));
namespace\f98(($l7 + 280) & 0xFFFFFFFF, 1069053, 2);
$l10 = (namespace\__loadI32($l7 + 304));
$l12 = (namespace\__loadI32($l7 + 328));
$l11 = (namespace\__loadI64($l7 + 312));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 !== 0))) { goto B570; }
$l9 = (namespace\__loadI32($l1 + 192));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l8))) { goto B567; }
$t137 = namespace\__loadI32($l9);
F1811::run(($l7 + 280) & 0xFFFFFFFF, 1247240, $l8, $t137);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B570:
if ((($l11 === 0))) { goto B566; }
$t139 = namespace\__loadI6432U((($l12 + $l9) & 0xFFFFFFFF));
$t140 = namespace\__loadI32((($l10 + $l9) & 0xFFFFFFFF));
F1811::run(($l7 + 280) & 0xFFFFFFFF, 1245800, $t139, $t140);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
B567:
namespace\f98(($l7 + 280) & 0xFFFFFFFF, 1068703, 3);
$t141 = namespace\__loadI32($l1 + 852);
F434::run($l13, $t141, ($l7 + 280) & 0xFFFFFFFF);
$l26 = (namespace\__loadI64($l4 + 8));
$l25 = 0;
$l23 = 0;
if (((((((namespace\__loadI328U($l1 + 560)) + 4294967295) & 0xFFFFFFFF) & 255) > 5))) { goto B565; }
$l8 = (\is_int($v64 = $l26 + 1) ? $v64 : namespace\__add64($l26, 1));
$l9 = ((namespace\__loadI32($l4)) + 89) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((((int)(($l8 === 0))) === 0))) { goto B613; }
$l23 = 0;
goto B565;
B613:
$l10 = (namespace\__loadI328U($l9));
$l9 = ($l9 + 96) & 0xFFFFFFFF;
if ((($l10 !== 2))) { continue 1; }
break;
}
$l15 = (namespace\__loadI328U($l1 + 866));
F2166::run(($l7 + 912) & 0xFFFFFFFF, 1248200);
F1790::run(($l7 + 888) & 0xFFFFFFFF, 1246160);
F883::run(($l7 + 864) & 0xFFFFFFFF, 63190, 65536, 54061);
namespace\f97(($l7 + 840) & 0xFFFFFFFF, 48);
$l27 = 0;
$l19 = -1;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l27 === 2))) { goto B639; }
$l29 = 0;
$l22 = 1;
$l3 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l29 === 2))) { goto B638; }
$l20 = 0;
$l21 = 1;
$l14 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 2))) { goto B652; }
$l8 = 2;
$l11 = $l28;
$l17 = $l22;
$l18 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B661; }
$l30 = namespace\__u64tof($l18);
$l31 = namespace\__u64tof($l11);
$l32 = namespace\__u64tof($l17);
$l9 = (F1877::run(($l30 * (0.1430804)) + (($l31 * (0.4360747)) + ($l32 * (0.3850649)))));
namespace\__storeI328((namespace\f74(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445)), $l9);
$l9 = (F1877::run(($l30 * (0.0606169)) + (($l31 * (0.2225045)) + ($l32 * (0.7168786)))));
namespace\__storeI328((namespace\f74(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445)), $l9);
$l9 = (F1877::run(($l30 * (0.7141733)) + (($l31 * (0.0139322)) + ($l32 * (0.0971045)))));
namespace\__storeI328((namespace\f74(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445)), $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l11 = (\is_int($v64 = $l11 + $l19) ? $v64 : namespace\__add64($l11, $l19));
$l17 = (\is_int($v64 = $l17 + $l3) ? $v64 : namespace\__add64($l17, $l3));
$l18 = (\is_int($v64 = $l18 + $l14) ? $v64 : namespace\__add64($l18, $l14));
continue 1;
}
B661:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : namespace\__add64($l21, -1));
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
continue 1;
}
B652:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : namespace\__add64($l22, -1));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
continue 1;
}
B639:
$l9 = (namespace\__loadI32($l7 + 840));
$l8 = (namespace\__loadI64($l7 + 848));
F2492::run(($l7 + 816) & 0xFFFFFFFF, 4, 3, (($l8 === 0)) ? 1299392 : $l9, $l8);
if ((((namespace\__loadI64($l7 + 856)) === 0))) { goto B705; }
namespace\f85($l9);
B705:
namespace\f97(($l7 + 792) & 0xFFFFFFFF, 32);
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 2))) { goto B716; }
$l23 = ((($l18 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === 2))) { goto B715; }
$l11 = $l17 | $l18;
$l12 = ((($l17 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 2))) { goto B728; }
$l9 = (namespace\f74(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445));
if (((($l11 | $l8) === 0))) { goto B736; }
namespace\__storeI328($l9, $l23);
namespace\__storeI328((namespace\f74(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445)), $l12);
$l10 = ((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l9 = 0;
goto B735;
B736:
$l10 = 0;
namespace\__storeI328($l9, 0);
namespace\__storeI328((namespace\f74(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445)), 0);
$l9 = 255;
B735:
namespace\__storeI328((namespace\f74(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445)), $l10);
namespace\__storeI328((namespace\f74(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445)), $l9);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B728:
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
continue 1;
}
B716:
$l9 = (namespace\__loadI32($l7 + 792));
$l8 = (namespace\__loadI64($l7 + 800));
F2492::run(($l7 + 768) & 0xFFFFFFFF, 3, 4, (($l8 === 0)) ? 1299392 : $l9, $l8);
if ((((namespace\__loadI64($l7 + 808)) === 0))) { goto B769; }
namespace\f85($l9);
B769:
namespace\__storeI64($l7 + 760, 0);
F2492::run(($l7 + 736) & 0xFFFFFFFF, 3, 1, ($l7 + 760) & 0xFFFFFFFF, 8);
$l11 = (namespace\__loadI64($l7 + 920));
$l17 = namespace\__add64((((\is_int($v64 = $l11 + 3) ? $v64 : namespace\__add64($l11, 3))) & 562949953421308), 204);
$l18 = (namespace\__loadI64($l7 + 896));
$l14 = namespace\__add64($l17, (((\is_int($v64 = $l18 + 3) ? $v64 : namespace\__add64($l18, 3))) & 562949953421308));
$l3 = (namespace\__loadI64($l7 + 872));
$l19 = namespace\__add64($l14, (((\is_int($v64 = $l3 + 3) ? $v64 : namespace\__add64($l3, 3))) & 562949953421308));
$l20 = (namespace\__loadI64($l7 + 824));
$l21 = namespace\__add64($l19, (((\is_int($v64 = $l20 + 3) ? $v64 : namespace\__add64($l20, 3))) & 562949953421308));
$l22 = (namespace\__loadI64($l7 + 776));
$l28 = namespace\__add64($l21, (((\is_int($v64 = $l22 + 3) ? $v64 : namespace\__add64($l22, 3))) & 562949953421308));
$l29 = (namespace\__loadI64($l7 + 744));
$l8 = namespace\__add64($l28, (((\is_int($v64 = $l29 + 3) ? $v64 : namespace\__add64($l29, 3))) & 562949953421308));
namespace\f97(($l7 + 712) & 0xFFFFFFFF, $l8);
F692::run(($l7 + 712) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF));
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 4098);
namespace\f98(($l7 + 712) & 0xFFFFFFFF, 1053478, 4);
namespace\f98(($l7 + 712) & 0xFFFFFFFF, 1061836, 4);
namespace\f98(($l7 + 712) & 0xFFFFFFFF, 1093804, 4);
F702::run(($l7 + 712) & 0xFFFFFFFF, 58375);
F702::run(($l7 + 712) & 0xFFFFFFFF, 256);
F702::run(($l7 + 712) & 0xFFFFFFFF, 256);
F702::run(($l7 + 712) & 0xFFFFFFFF, 0);
F702::run(($l7 + 712) & 0xFFFFFFFF, 0);
F702::run(($l7 + 712) & 0xFFFFFFFF, 0);
namespace\f98(($l7 + 712) & 0xFFFFFFFF, 1054377, 4);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
F697::run(($l7 + 712) & 0xFFFFFFFF, 3606446080);
F697::run(($l7 + 712) & 0xFFFFFFFF, 256);
F697::run(($l7 + 712) & 0xFFFFFFFF, 768802816);
F697::run(($l7 + 712) & 0xFFFFFFFF, 0);
$l8 = 44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B821; }
namespace\f99(($l7 + 712) & 0xFFFFFFFF, 0);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
continue 1;
}
B821:
F697::run(($l7 + 712) & 0xFFFFFFFF, 100663296);
namespace\__storeI64($l7 + 704, 7449355604741734704);
namespace\__storeI64($l7 + 696, 4697890137230831732);
namespace\__storeI64($l7 + 688, 7165352851372602211);
namespace\__storeI64($l7 + 680, $l28);
namespace\__storeI64($l7 + 672, $l21);
namespace\__storeI64($l7 + 664, $l19);
namespace\__storeI64($l7 + 656, $l14);
namespace\__storeI64($l7 + 648, $l17);
namespace\__storeI64($l7 + 640, 204);
namespace\__storeI64($l7 + 632, $l29);
namespace\__storeI64($l7 + 624, $l22);
namespace\__storeI64($l7 + 616, $l20);
namespace\__storeI64($l7 + 608, $l3);
namespace\__storeI64($l7 + 600, $l18);
namespace\__storeI64($l7 + 592, $l11);
$l9 = ($l7 + 592) & 0xFFFFFFFF;
$l10 = ($l7 + 640) & 0xFFFFFFFF;
$l12 = ($l7 + 688) & 0xFFFFFFFF;
$l8 = 6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B851; }
$t185 = namespace\__loadI32($l12);
F692::run(($l7 + 712) & 0xFFFFFFFF, $t185);
$t186 = namespace\__loadI32($l10);
F692::run(($l7 + 712) & 0xFFFFFFFF, $t186);
$t187 = namespace\__loadI32($l9);
F692::run(($l7 + 712) & 0xFFFFFFFF, $t187);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B851:
namespace\__storeI64($l7 + 464, (namespace\__loadI64($l7 + 928)));
namespace\__storeI64($l7 + 456, (namespace\__loadI64($l7 + 920)));
namespace\__storeI64($l7 + 448, (namespace\__loadI64($l7 + 912)));
namespace\__storeI64($l7 + 472, (namespace\__loadI64($l7 + 888)));
namespace\__storeI64($l7 + 480, (namespace\__loadI64($l7 + 896)));
namespace\__storeI64($l7 + 488, (namespace\__loadI64($l7 + 904)));
namespace\__storeI64($l7 + 496, (namespace\__loadI64($l7 + 864)));
namespace\__storeI64($l7 + 504, (namespace\__loadI64($l7 + 872)));
namespace\__storeI64($l7 + 512, (namespace\__loadI64($l7 + 880)));
namespace\__storeI64($l7 + 536, (namespace\__loadI64($l7 + 832)));
namespace\__storeI64($l7 + 528, (namespace\__loadI64($l7 + 824)));
namespace\__storeI64($l7 + 520, (namespace\__loadI64($l7 + 816)));
namespace\__storeI64($l7 + 560, (namespace\__loadI64($l7 + 784)));
namespace\__storeI64($l7 + 552, (namespace\__loadI64($l7 + 776)));
namespace\__storeI64($l7 + 544, (namespace\__loadI64($l7 + 768)));
namespace\__storeI64($l7 + 584, (namespace\__loadI64($l7 + 752)));
namespace\__storeI64($l7 + 576, (namespace\__loadI64($l7 + 744)));
namespace\__storeI64($l7 + 568, (namespace\__loadI64($l7 + 736)));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 6))) { goto B909; }
$l9 = ((($l7 + 448) & 0xFFFFFFFF) + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t207 = namespace\__loadI32($l9);
$l11 = (namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF)));
namespace\f213(($l7 + 712) & 0xFFFFFFFF, (($l11 === 0)) ? 1299392 : $t207, $l11);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((namespace\__loadI328U($l7 + 720)) & 3) === 0))) { goto B908; }
namespace\f99(($l7 + 712) & 0xFFFFFFFF, 0);
continue 1;
}
B909:
F2533::run(($l7 + 448) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 728));
$l9 = (namespace\__loadI32($l7 + 712));
$l8 = (namespace\__loadI64($l7 + 720));
F1035::run(($l7 + 448) & 0xFFFFFFFF, 1245152);
$l10 = (namespace\__loadI32($l7 + 448));
$l17 = (namespace\__loadI64($l7 + 456));
$l23 = (F428::run($l13, (($l17 === 0)) ? 1299392 : $l10, $l17, (($l8 === 0)) ? 1299392 : $l9, $l8, $l15));
if ((((namespace\__loadI64($l7 + 464)) === 0))) { goto B940; }
namespace\f85($l10);
B940:
if ((($l11 === 0))) { goto B946; }
namespace\f85($l9);
B946:
F422::run($l1);
goto B565;
B908:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B715:
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
continue 1;
}
B638:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
continue 1;
}
B566:
namespace\f48(527754392, 71);
namespace\__trap();
B565:
$l8 = 0;
$l11 = 0;
$l9 = (int)(($l26 === 0));
if (($l9)) { goto B973; }
namespace\f78(($l7 + 64) & 0xFFFFFFFF, 0, 0, 0, 4, $l26, 0, 1055508785);
$l25 = (namespace\__loadI32($l7 + 64));
$l11 = (namespace\__loadI64($l7 + 80));
B973:
namespace\__store24($l7 + 256, $l11, 0, $l25);
$l10 = 0;
if (($l9)) { goto B988; }
namespace\f78(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l26, 0, 1055508785);
$l10 = (namespace\__loadI32($l7 + 40));
$l8 = (namespace\__loadI64($l7 + 56));
B988:
namespace\__storeI64($l7 + 248, $l8);
$l8 = 0;
namespace\__storeI64($l7 + 240, 0);
namespace\__storeI32($l7 + 236, 0);
namespace\__storeI32($l7 + 232, $l10);
if ((($l9 === 0))) { goto B1009; }
$l9 = 1299392;
goto B1008;
B1009:
F422::run($l1);
$t227 = namespace\__loadI6432U($l1 + 480);
$l18 = namespace\__add64(((\is_int($v64 = $t227 * 48) ? $v64 : namespace\__mul64($t227, 48))), 65536);
$l11 = $l26;
$l9 = (namespace\__loadI32($l4));
$l12 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B1022; }
F1951::run(($l7 + 24) & 0xFFFFFFFF, $l5, $l6, $l12);
$l10 = $l12;
if ((((namespace\__loadI64($l7 + 24)) !== 1))) { goto B1029; }
$l17 = (namespace\__loadI64($l7 + 32));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1002; }
$l10 = ($l5 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
B1029:
$t234 = namespace\__loadI64($l10 + 32);
$t235 = namespace\__loadI64($l10 + 8);
$t236 = namespace\__loadI64($l10 + 56);
$l17 = namespace\__add64(((\is_int($v64 = $t234 + $t235) ? $v64 : namespace\__add64($t234, $t235))), ($t236 << (1 & 63)));
$l17 = namespace\__add64((namespace\__add64((namespace\__add64($l17, ((($l17 >> 13) & 2251799813685247)))), $l8)), 1024);
if (((($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1003; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l12 = ($l12 + 96) & 0xFFFFFFFF;
$l8 = $l17;
continue 1;
}
B1022:
$l11 = (\is_int($v64 = $l8 + $l18) ? $v64 : namespace\__add64($l8, $l18));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1004; }
if (((($l11 ^ \PHP_INT_MIN) < (262144 ^ \PHP_INT_MIN)))) { goto B1055; }
$l18 = (namespace\__loadI64($l1 + 832));
$l17 = (namespace\__loadI64($l1 + 696));
$l8 = (\is_int($v64 = $l18 + $l17) ? $v64 : namespace\__add64($l18, $l17));
if (((($l8 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1005; }
$l18 = (\is_int($v64 = $l8 + $l11) ? $v64 : namespace\__add64($l8, $l11));
if (((($l18 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1006; }
if ((((16777216 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1055; }
$l8 = (\is_int($v64 = $l17 + $l11) ? $v64 : namespace\__add64($l17, $l11));
if (((($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1007; }
$l10 = ($l1 + 688) & 0xFFFFFFFF;
namespace\f97(($l7 + 936) & 0xFFFFFFFF, $l8);
$l12 = (namespace\__loadI32($l1 + 688));
namespace\f213(($l7 + 936) & 0xFFFFFFFF, (($l17 === 0)) ? 1299392 : $l12, $l17);
if ((((namespace\__loadI64($l1 + 704)) === 0))) { goto B1078; }
namespace\f85($l12);
B1078:
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l7 + 952)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l7 + 944)));
namespace\__storeI64($l10, (namespace\__loadI64($l7 + 936)));
B1055:
if ((((namespace\__loadI64($l4 + 16)) !== 0))) { goto B1008; }
namespace\__store24($l7 + 448, 0, $l26, $l9);
F548::run(($l7 + 448) & 0xFFFFFFFF, $l26, $l26, 1055508785);
$l9 = (namespace\__loadI32($l7 + 448));
$l8 = (namespace\__loadI64($l7 + 456));
namespace\__store24($l4, (namespace\__loadI64($l7 + 464)), $l8, $l9);
B1008:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l26 === 0))) { goto B1114; }
F1951::run(($l7 + 8) & 0xFFFFFFFF, $l5, $l6, $l9);
if ((((namespace\__loadI64($l7 + 8)) !== 1))) { goto B1118; }
$l8 = (namespace\__loadI64($l7 + 16));
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B1113; }
namespace\f48(527754392, 178);
namespace\__trap();
B1118:
$t262 = namespace\__loadI32((($l9 + 72) & 0xFFFFFFFF));
$l10 = (F2534::run($l1, $t262, $l9, $l23));
goto B1111;
B1114:
$l11 = (namespace\__loadI64($l7 + 264));
$l17 = (namespace\__loadI64($l1 + 176));
namespace\f97(($l7 + 208) & 0xFFFFFFFF, namespace\__add64((((\is_int($v64 = $l11 + $l17) ? $v64 : namespace\__add64($l11, $l17))) << (4 & 63)), 16));
namespace\f98(($l7 + 208) & 0xFFFFFFFF, 1069053, 2);
$l8 = 0;
$l9 = 0;
$l10 = (namespace\__loadI32($l7 + 232));
$l12 = (namespace\__loadI32($l7 + 256));
$l18 = (namespace\__loadI64($l7 + 240));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B1151; }
$l9 = (namespace\__loadI32($l1 + 168));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l8))) { goto B1148; }
$t272 = namespace\__loadI32($l9);
F1811::run(($l7 + 208) & 0xFFFFFFFF, 1246736, $l8, $t272);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1151:
if ((($l18 === $l8))) { goto B1112; }
$t274 = namespace\__loadI6432U((($l12 + $l9) & 0xFFFFFFFF));
$t275 = namespace\__loadI32((($l10 + $l9) & 0xFFFFFFFF));
F1811::run(($l7 + 208) & 0xFFFFFFFF, 1247600, $t274, $t275);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B1148:
namespace\f98(($l7 + 208) & 0xFFFFFFFF, 1068703, 3);
$t276 = namespace\__loadI32($l1 + 856);
F434::run($l13, $t276, ($l7 + 208) & 0xFFFFFFFF);
namespace\f97(($l7 + 184) & 0xFFFFFFFF, 128);
$t277 = namespace\__loadI32($l1 + 852);
F429::run(($l7 + 184) & 0xFFFFFFFF, 1247216, $t277);
if (((($l17 | $l11) === 0))) { goto B1184; }
$t279 = namespace\__loadI32($l1 + 856);
F429::run(($l7 + 184) & 0xFFFFFFFF, 1245632, $t279);
B1184:
$t280 = namespace\__loadI32($l1 + 96);
$l8 = (namespace\__loadI64($l1 + 104));
F2042::run(($l7 + 184) & 0xFFFFFFFF, 1247336, 1246016, (($l8 === 0)) ? 1299392 : $t280, $l8);
$t282 = namespace\__loadI32($l1 + 120);
$l8 = (namespace\__loadI64($l1 + 128));
F2042::run(($l7 + 184) & 0xFFFFFFFF, 1246208, 1246592, (($l8 === 0)) ? 1299392 : $t282, $l8);
$t284 = namespace\__loadI32($l1 + 144);
$l8 = (namespace\__loadI64($l1 + 152));
F2042::run(($l7 + 184) & 0xFFFFFFFF, 1246112, 1246376, (($l8 === 0)) ? 1299392 : $t284, $l8);
namespace\f98(($l7 + 184) & 0xFFFFFFFF, 1068703, 3);
$t286 = namespace\__loadI32($l1 + 860);
F434::run($l13, $t286, ($l7 + 184) & 0xFFFFFFFF);
F422::run($l1);
F416::run($l13);
namespace\__fill($__bloodpdfEngineM, $l13, 0, 72);
namespace\__storeI328($l1 + 867, 1);
namespace\__storeI64($l1 + 352, 1);
namespace\__storeI64($l0, (namespace\__loadI64($l7 + 328)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l7 + 336)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 344)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l7 + 304)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l7 + 312)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l7 + 320)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l7 + 256)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l7 + 264)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l7 + 272)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l7 + 248)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l7 + 240)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l7 + 232)));
$__bloodpdfEngineG0 = ($l7 + 960) & 0xFFFFFFFF;
return;
B1113:
$t299 = namespace\__loadI32((($l9 + 72) & 0xFFFFFFFF));
$l10 = (F2534::run($l1, $t299, ($l5 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, $l23));
goto B1111;
B1112:
namespace\f48(527754392, 232);
namespace\__trap();
B1111:
$l12 = (namespace\__loadI32((($l9 + 72) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f74(($l7 + 256) & 0xFFFFFFFF, 4, 1055508785)), $l12);
namespace\__storeI32((namespace\f74(($l7 + 232) & 0xFFFFFFFF, 4, 1055508785)), $l10);
if ((((namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF))) === 0))) { goto B1251; }
namespace\f85((namespace\__loadI6432U($l9)));
B1251:
namespace\__zero24($l9);
$l10 = ($l9 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF))) === 0))) { goto B1262; }
namespace\f85((namespace\__loadI6432U($l10)));
B1262:
namespace\__zero24($l10);
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : namespace\__add64($l26, -1));
$l9 = ($l9 + 96) & 0xFFFFFFFF;
continue 1;
}
B1007:
namespace\f45(1380567668, 20);
namespace\__trap();
B1006:
namespace\f45(1380567668, 7);
namespace\__trap();
B1005:
namespace\f45(1380567668, 8);
namespace\__trap();
B1004:
namespace\f45(527754392, 156);
namespace\__trap();
B1003:
namespace\f45(846810778, 44);
namespace\__trap();
B1002:
namespace\f48(846810778, 12);
namespace\__trap();
B60:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
namespace\f98($l9, 1068703, 3);
$l9 = (F903::run($l13, $l9));
$l10 = (namespace\__loadI32($l15 + 184));
namespace\__storeI32((namespace\f74(($l7 + 328) & 0xFFFFFFFF, 4, 1055508785)), $l10);
namespace\__storeI32((namespace\f74(($l7 + 304) & 0xFFFFFFFF, 4, 1055508785)), $l9);
F422::run($l1);
continue 1;
}
}
}
