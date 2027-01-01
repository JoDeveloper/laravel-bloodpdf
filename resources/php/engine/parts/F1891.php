<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1891 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__fill($__bloodpdfEngineM, ((($l2 + 456) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l2 + 480, 4607182418800017408);
namespace\__storeI64($l2 + 456, 4607182418800017408);
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ((($l2 + 168) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l2 + 264) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ((($l2 + 360) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = ((($l2 + 312) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l12 = ((($l2 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B47; }
$l4 = ($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l3))) { goto B47; }
$l13 = (namespace\__loadI328U($l4));
$l14 = ($l13 + 4294967287) & 0xFFFFFFFF;
if ((($l14 > 23))) { goto B59; }
if ((((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B58; }
B59:
if ((($l13 === 44))) { goto B58; }
$l15 = namespace\__s8_32($l13 & 255);
$l14 = $l4;
$l16 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B75; }
$l16 = $l5;
goto B57;
B75:
$l13 = ((namespace\__loadI328U($l14)) + 4294967287) & 0xFFFFFFFF;
if ((($l13 > 31))) { goto B81; }
if ((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 2155872283)) { goto B57; }
B81:
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B58:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
B57:
break;
}
if (((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) <= namespace\__s32(4294967231)))) { goto B101; }
if ((($l16 === $l5))) { goto B105; }
$t15 = namespace\__loadI328S((($l6 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= namespace\__s32(4294967231)))) { goto B104; }
B105:
namespace\__storeI64($l2 + 112, -5764607523034234880);
namespace\__storeI32($l2 + 100, 0);
namespace\__storeI32($l2 + 96, $l4);
namespace\__storeI64($l2 + 104, (\is_int($v64 = $l16 - $l3) ? $v64 : namespace\__sub64($l16, $l3)));
F1742::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 436, 0);
$l17 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 448, $l17);
$l18 = (namespace\__loadI64($l2 + 80));
namespace\__storeI64($l2 + 440, $l18);
$l15 = (namespace\__loadI32($l2 + 72));
namespace\__storeI32($l2 + 432, $l15);
$l4 = ($l16 & 0xFFFFFFFF);
$l14 = ($l7 + $l4) & 0xFFFFFFFF;
$l4 = ($l6 + $l4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l16))) { goto B134; }
$l13 = ((namespace\__loadI328U($l4)) + 4294967287) & 0xFFFFFFFF;
if ((($l13 > 31))) { goto B134; }
if ((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 8388635)) { goto B132; }
if ((($l13 === 31))) { goto B133; }
B134:
if ((($l17 < 1))) { goto B47; }
namespace\f64(($l2 + 432) & 0xFFFFFFFF);
goto B47;
B133:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l3 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B157; }
$l19 = $l5;
goto B156;
B157:
if ((((namespace\__loadI328U($l14)) !== 41))) { goto B155; }
$l19 = $l3;
B156:
namespace\f581(($l2 + 48) & 0xFFFFFFFF, $l1, $l16, $l19, 1, 192324439);
$l16 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 424, $l16);
$l20 = (namespace\__loadI64($l2 + 56));
namespace\__storeI64($l2 + 416, $l20);
namespace\__storeI32($l2 + 412, (namespace\__loadI32($l2 + 52)));
$l4 = (namespace\__loadI32($l2 + 48));
namespace\__storeI32($l2 + 408, $l4);
$l3 = ((int)((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))));
$l14 = (int)(($l17 < -6917529027641081856));
$l18 = namespace\__add64((($l14) ? (((($l17 >> 56) & 255)) & 31) : $l18), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B182; }
$t34 = ($l18 & 0xFFFFFFFF);
if ($t34 === 0) { goto B187; } elseif ($t34 === 1) { goto B188; } else { goto B187; }
B188:
if (((namespace\f21(($l14) ? (($l2 + 432) & 0xFFFFFFFF) : $l15, 1057900, 6)))) { goto B182; }
$l21 = 1;
goto B181;
B187:
$l21 = 1;
$l14 = ($l14) ? (($l2 + 432) & 0xFFFFFFFF) : $l15;
if ((((namespace\f21($l14, 1050094, 5)) === 0))) { goto B181; }
if ((((namespace\f21($l14, 1049817, 5)) === 0))) { goto B181; }
B182:
$l21 = 0;
B181:
$l3 = (\is_int($v64 = $l19 + $l3) ? $v64 : namespace\__add64($l19, $l3));
$l18 = 0;
namespace\__storeI64($l2 + 120, 0);
namespace\__storeI64($l2 + 128, 0);
namespace\__storeI64($l2 + 136, 0);
$l14 = (int)(($l16 < -6917529027641081856));
$l20 = ($l14) ? (((($l16 >> 56) & 255)) & 31) : $l20;
$l13 = ($l14) ? (($l2 + 408) & 0xFFFFFFFF) : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l18 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B100; }
F1885::run(($l2 + 552) & 0xFFFFFFFF, ($l2 + 408) & 0xFFFFFFFF, $l18);
if ((((namespace\__loadI328U($l2 + 552)) !== 1))) { goto B100; }
$l22 = (namespace\__loadF64($l2 + 560));
$l19 = (namespace\__loadI64($l2 + 568));
$l18 = ((($l19 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l19;
$l15 = ($l19 & 0xFFFFFFFF);
$l4 = ($l13 + $l15) & 0xFFFFFFFF;
$l16 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l16))) { goto B236; }
$l14 = (namespace\__loadI328U($l4));
if ((($l14 < 65))) { goto B240; }
if ((($l14 < 91))) { goto B235; }
if (((((($l14 + 4294967199) & 0xFFFFFFFF) & 255) >= 26))) { goto B239; }
goto B235;
B240:
if ((($l14 === 37))) { goto B235; }
B239:
$l18 = $l16;
B236:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B259; }
if (((($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B258; }
$l4 = ($l13 + $l15) & 0xFFFFFFFF;
$t54 = namespace\__loadI328S($l4);
if (((($t54 >= 0x80000000 ? $t54 - 0x100000000 : $t54) <= namespace\__s32(4294967231)))) { goto B257; }
if ((($l18 === $l20))) { goto B268; }
$t57 = namespace\__loadI328S((($l13 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t57 >= 0x80000000 ? $t57 - 0x100000000 : $t57) <= namespace\__s32(4294967231)))) { goto B256; }
B268:
namespace\__storeI64($l2 + 520, -5764607523034234880);
namespace\__storeI32($l2 + 508, 0);
namespace\__storeI32($l2 + 504, $l4);
namespace\__storeI64($l2 + 512, (\is_int($v64 = $l18 - $l19) ? $v64 : namespace\__sub64($l18, $l19)));
F1742::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 504) & 0xFFFFFFFF);
namespace\__storeI32($l2 + 532, 0);
$l16 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 544, $l16);
$l19 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 536, $l19);
$l4 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 528, $l4);
$l14 = (int)(($l16 < -6917529027641081856));
$l19 = ($l14) ? (((($l16 >> 56) & 255)) & 31) : $l19;
$t62 = namespace\__loadI64($l2 + 128);
if (($l21 & ((int)(($t62 === 0))))) { goto B295; }
$l15 = 0;
if ((($l19 !== 2))) { goto B300; }
$l4 = ($l14) ? (($l2 + 528) & 0xFFFFFFFF) : $l4;
if ((((namespace\__loadI3216U($l4)) === 29808))) { goto B294; }
if ((((namespace\__loadI3216U($l4)) === 28265))) { goto B293; }
if ((((namespace\__loadI3216U($l4)) === 28003))) { goto B292; }
$l15 = (int)(((namespace\__loadI3216U($l4)) === 28013));
B300:
if ((($l16 < 1))) { goto B316; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B316:
$l22 = ($l15) ? ($l22 * (3.7795275590551185)) : $l22;
goto B259;
B295:
$l15 = 0;
$l19 = (\is_int($v64 = $l19 + -3) ? $v64 : namespace\__add64($l19, -3));
if ((((1 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B326; }
$t74 = ($l19 & 0xFFFFFFFF);
if ($t74 === 0) { goto B331; } elseif ($t74 === 1) { goto B330; } else { goto B331; }
B331:
if (((namespace\f21(($l14) ? (($l2 + 528) & 0xFFFFFFFF) : $l4, 1060255, 3)))) { goto B326; }
if ((($l16 < 1))) { goto B338; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B338:
$l22 = $l22 * (57.29577951308232);
goto B259;
B330:
$l4 = ($l14) ? (($l2 + 528) & 0xFFFFFFFF) : $l4;
if ((((namespace\__loadI32($l4)) === 1852994932))) { goto B325; }
$l15 = (int)(((namespace\__loadI32($l4)) === 1684107879));
B326:
if ((($l16 < 1))) { goto B353; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B353:
$l22 = ($l15) ? ($l22 * (0.9)) : $l22;
goto B259;
B325:
if ((($l16 < 1))) { goto B361; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B361:
$l22 = $l22 * (360.0);
goto B259;
B294:
if ((($l16 < 1))) { goto B369; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B369:
$l22 = $l22 * (1.3333333333333333);
goto B259;
B293:
if ((($l16 < 1))) { goto B377; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B377:
$l22 = $l22 * (96.0);
goto B259;
B292:
if ((($l16 < 1))) { goto B385; }
namespace\f64(($l2 + 528) & 0xFFFFFFFF);
B385:
$l22 = $l22 * (37.79527559055118);
B259:
namespace\__storeF64((namespace\f74(($l2 + 120) & 0xFFFFFFFF, 8, 575607891)), $l22);
continue 2;
B258:
namespace\f48(287803945, 77);
namespace\__trap();
B257:
namespace\f52(287803945, 77);
namespace\__trap();
B256:
namespace\f52(287803945, 77);
namespace\__trap();
B235:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
break;
}
B155:
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B132:
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B104:
namespace\f52(96162219, 77);
namespace\__trap();
B101:
namespace\f52(96162219, 77);
namespace\__trap();
B100:
$l18 = (namespace\__loadI64($l2 + 136));
$l16 = (namespace\__loadI64($l2 + 128));
$l4 = (namespace\__loadI32($l2 + 120));
$l14 = (namespace\f63(1225320, ($l2 + 432) & 0xFFFFFFFF));
if ((($l17 < 1))) { goto B437; }
namespace\f64(($l2 + 432) & 0xFFFFFFFF);
B437:
$t92 = $l14;
if ($t92 === 0) { goto B459; } elseif ($t92 === 1) { goto B458; } elseif ($t92 === 2) { goto B457; } elseif ($t92 === 3) { goto B466; } elseif ($t92 === 4) { goto B465; } elseif ($t92 === 5) { goto B464; } elseif ($t92 === 6) { goto B463; } elseif ($t92 === 7) { goto B462; } elseif ($t92 === 8) { goto B461; } elseif ($t92 === 9) { goto B460; } else { goto B456; }
B466:
if ((($l16 === 0))) { goto B470; }
$l22 = (namespace\__loadF64($l4));
if ((($l18 === 0))) { goto B475; }
namespace\f85($l4);
B475:
$l22 = (F1755::run($l22 * (0.017453292519943295)));
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI64($l2 + 336, 4607182418800017408);
namespace\__storeF64($l2 + 328, $l22);
namespace\__storeI64($l2 + 320, 0);
goto B443;
B470:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B465:
if ((($l16 === 0))) { goto B494; }
$l22 = (namespace\__loadF64($l4));
if ((($l18 === 0))) { goto B499; }
namespace\f85($l4);
B499:
$l22 = (F1755::run($l22 * (0.017453292519943295)));
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI64($l2 + 336, 4607182418800017408);
namespace\__storeI64($l2 + 328, 0);
namespace\__storeF64($l2 + 320, $l22);
goto B443;
B494:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B464:
if ((((5 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B455; }
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B463:
if ((($l16 === 0))) { goto B525; }
$l22 = (namespace\__loadF64($l4));
if ((($l18 === 0))) { goto B530; }
namespace\f85($l4);
B530:
namespace\__storeI64($l12, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI64($l2 + 312, 4607182418800017408);
namespace\__storeI64($l2 + 352, 0);
namespace\__storeF64($l2 + 344, $l22);
namespace\__storeI64($l2 + 336, 4607182418800017408);
goto B442;
B525:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B462:
if ((($l16 === 0))) { goto B548; }
$l22 = (namespace\__loadF64($l4));
if ((($l18 === 0))) { goto B553; }
namespace\f85($l4);
B553:
namespace\__storeI64($l12, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI64($l2 + 312, 4607182418800017408);
namespace\__storeF64($l2 + 352, $l22);
namespace\__storeI64($l2 + 344, 0);
namespace\__storeI64($l2 + 336, 4607182418800017408);
goto B442;
B548:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B461:
if ((($l16 === 0))) { goto B571; }
$l22 = (namespace\__loadF64($l4));
if ((($l18 === 0))) { goto B576; }
namespace\f85($l4);
B576:
namespace\__fill($__bloodpdfEngineM, $l12, 0, 40);
namespace\__storeI64($l2 + 336, 4607182418800017408);
namespace\__storeF64($l2 + 312, $l22);
goto B442;
B571:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B460:
if ((($l16 === 0))) { goto B591; }
$l22 = (namespace\__loadF64($l4));
if ((($l18 === 0))) { goto B596; }
namespace\f85($l4);
B596:
namespace\__fill($__bloodpdfEngineM, $l12, 0, 40);
namespace\__storeF64($l2 + 336, $l22);
goto B443;
B591:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B459:
if ((($l16 === 0))) { goto B445; }
$l22 = (namespace\__loadF64($l4));
if ((($l16 === 1))) { goto B448; }
$l23 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if (((((int)(($l18 === 0))) === 0))) { goto B447; }
goto B446;
B458:
if ((($l16 === 0))) { goto B449; }
$l22 = (namespace\__loadF64($l4));
if ((($l16 === 1))) { goto B452; }
$l23 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if (((((int)(($l18 === 0))) === 0))) { goto B451; }
goto B450;
B457:
if ((($l16 === 0))) { goto B453; }
$t132 = namespace\__loadF64($l4);
F1887::run(($l2 + 32) & 0xFFFFFFFF, $t132 * (0.017453292519943295));
$l22 = (namespace\__loadF64($l2 + 32));
$l23 = (namespace\__loadF64($l2 + 40));
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeF64($l2 + 384, $l23);
namespace\__storeF64($l2 + 368, $l22);
namespace\__storeF64($l2 + 360, $l23);
namespace\__storeF64($l2 + 376, -$l22);
if ((!((2 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B454; }
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l2 + 288, 4607182418800017408);
namespace\__storeI64($l2 + 264, 4607182418800017408);
$l22 = (namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF)));
namespace\__storeF64($l2 + 304, $l22);
$l23 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
namespace\__storeF64($l2 + 296, $l23);
$l23 = -$l23;
F1428::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
if ((($l18 === 0))) { goto B662; }
namespace\f85($l4);
B662:
namespace\__storeI64($l8 + 8, 0);
namespace\__storeI64($l8, 0);
namespace\__copy($__bloodpdfEngineM, ($l2 + 216) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 48);
namespace\__storeF64($l2 + 208, -$l22);
namespace\__storeF64($l2 + 200, $l23);
namespace\__storeI64($l2 + 192, 4607182418800017408);
namespace\__storeI64($l2 + 168, 4607182418800017408);
F1428::run(($l2 + 312) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
goto B442;
B456:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B455:
$l22 = (namespace\__loadF64((($l4 + 40) & 0xFFFFFFFF)));
$l23 = (namespace\__loadF64((($l4 + 32) & 0xFFFFFFFF)));
$l24 = (namespace\__loadF64((($l4 + 24) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64($l4));
if ((($l18 === 0))) { goto B694; }
namespace\f85($l4);
B694:
namespace\__storeF64($l2 + 352, $l22);
namespace\__storeF64($l2 + 344, $l23);
namespace\__storeF64($l2 + 336, $l24);
namespace\__storeF64($l2 + 328, $l25);
namespace\__storeF64($l2 + 320, $l26);
namespace\__storeF64($l2 + 312, $l27);
goto B442;
B454:
if ((($l18 === 0))) { goto B707; }
namespace\f85($l4);
B707:
namespace\__copy($__bloodpdfEngineM, ($l2 + 312) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF, 48);
goto B442;
B453:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B452:
$l23 = $l22;
if ((($l18 === 0))) { goto B450; }
B451:
namespace\f85($l4);
B450:
namespace\__fill($__bloodpdfEngineM, $l12, 0, 40);
namespace\__storeF64($l2 + 336, $l23);
namespace\__storeF64($l2 + 312, $l22);
goto B442;
B449:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
goto B444;
B448:
$l23 = 0.0;
if ((($l18 === 0))) { goto B446; }
B447:
namespace\f85($l4);
B446:
namespace\__storeI64($l12, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI64($l2 + 312, 4607182418800017408);
namespace\__storeF64($l2 + 352, $l23);
namespace\__storeF64($l2 + 344, $l22);
namespace\__storeI64($l2 + 336, 4607182418800017408);
goto B442;
B445:
if ((($l18 === 0))) { goto B444; }
namespace\f85($l4);
B444:
namespace\__fill($__bloodpdfEngineM, $l12, 0, 40);
namespace\__storeI64($l2 + 336, 4607182418800017408);
B443:
namespace\__storeI64($l2 + 312, 4607182418800017408);
B442:
F1428::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l2 + 456) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 48);
continue 1;
}
B47:
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 456) & 0xFFFFFFFF, 48);
$__bloodpdfEngineG0 = ($l2 + 576) & 0xFFFFFFFF;
}
}
