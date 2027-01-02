<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2513 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l2 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI32($l1 + 264)) <= 64))) { goto B28; }
namespace\__storeI328($l0, 0);
goto B27;
B28:
F2212::run($l1);
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t4 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t4;
if (((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B36; }
namespace\__storeI328($l0, 0);
goto B27;
B36:
$l7 = ($l1 + 112) & 0xFFFFFFFF;
$t6 = namespace\__loadI32($l7);
$l8 = ($l5) ? $l7 : $t6;
$l5 = ($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l5));
if ((($l9 !== 40))) { goto B57; }
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B56; }
namespace\__storeI32($l1 + 264, $l5);
F1832::run(($l2 + 888) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI32($l1 + 264));
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l8 > $l5))) { goto B55; }
namespace\__storeI32($l1 + 264, $l8);
if ((((namespace\__loadI328U($l2 + 888)) !== 1))) { goto B79; }
$l5 = ($l0 + 8) & 0xFFFFFFFF;
F2212::run($l1);
$l8 = ($l2 + 896) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t17 = namespace\__loadI64($l1 + 120);
$l9 = (int)(($l4 < -6917529027641081856));
if ((!namespace\__ltu64($l3, (($l9) ? (((($l4 >> 56) & 255)) & 31) : $t17)))) { goto B86; }
$t19 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l9) ? $l7 : $t19) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 41))) { goto B86; }
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
B86:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l5, (namespace\__loadI64($l8)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l8 + 16)));
goto B27;
B79:
namespace\__storeI328($l0, 0);
goto B27;
B57:
$t25 = ($l9 + 4294967253) & 0xFFFFFFFF;
if ($t25 === 0) { goto B49; } elseif ($t25 === 1) { goto B113; } elseif ($t25 === 2) { goto B49; } else { goto B113; }
B113:
if ((((((($l9 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B50; }
$l9 = 0;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B121; }
$l5 = (namespace\__loadI328U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((((($l5 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B127; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 !== 0))) { goto B126; }
namespace\f45(1971883119, 1274);
namespace\__trap();
B127:
if (((((int)((($l5 & 255) !== 46))) | $l9) & 1)) { goto B121; }
$l9 = 1;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 === 0))) { goto B54; }
B126:
namespace\__storeI64($l1 + 168, $l4);
continue 1;
}
B121:
if ((($l4 !== $l3))) { goto B149; }
namespace\__storeI328($l0, 0);
goto B27;
B149:
namespace\f67(($l2 + 312) & 0xFFFFFFFF, $l7, $l3, $l4);
$l4 = (namespace\__loadI64($l2 + 328));
namespace\__storeI64($l2 + 472, $l4);
namespace\__storeI64($l2 + 464, (namespace\__loadI64($l2 + 320)));
namespace\__storeI64($l2 + 456, (namespace\__loadI64($l2 + 312)));
F925::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 304));
$l3 = (namespace\__loadI64($l2 + 296));
if ((($l4 < 1))) { goto B168; }
namespace\f64(($l2 + 456) & 0xFFFFFFFF);
B168:
if ((($l3 !== 1))) { goto B173; }
$l10 = \unpack('e', \pack('q', $l6))[1];
$l5 = (namespace\__loadI32($l1 + 112));
$l6 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t44 = namespace\__loadI64($l1 + 120);
$l8 = (int)(($l4 < -6917529027641081856));
$l3 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t44;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B179; }
if ((((namespace\__loadI328U((((($l8) ? $l7 : $l5) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 37))) { goto B52; }
B179:
$l5 = ((($l8) ? $l7 : $l5) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B51; }
if ((((((((namespace\__loadI328U($l5)) & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { goto B51; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 === 0))) { goto B53; }
namespace\__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B173:
namespace\__storeI328($l0, 0);
goto B27;
B56:
namespace\f45(1971883119, 43);
namespace\__trap();
B55:
namespace\f45(1971883119, 54);
namespace\__trap();
B54:
namespace\f45(1971883119, 1292);
namespace\__trap();
B53:
namespace\f45(1971883119, 1382);
namespace\__trap();
B52:
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__storeI64($l1 + 168, $l4);
if ((((namespace\__loadI328U($l1 + 136)) !== 1))) { goto B51; }
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, namespace\__fdiv(((namespace\__loadF64($l1 + 144)) * $l10), (100.0)));
goto B27;
B51:
namespace\f67(($l2 + 272) & 0xFFFFFFFF, $l7, $l6, $l4);
$l6 = (namespace\__loadI64($l2 + 288));
namespace\__storeI64($l2 + 352, $l6);
namespace\__storeI64($l2 + 344, (namespace\__loadI64($l2 + 280)));
namespace\__storeI64($l2 + 336, (namespace\__loadI64($l2 + 272)));
F284::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 264));
$l3 = (namespace\__loadI64($l2 + 256));
$l7 = (namespace\__loadI32($l2 + 252));
$l5 = (namespace\__loadI32($l2 + 248));
if ((($l6 < 1))) { goto B254; }
namespace\f64(($l2 + 336) & 0xFFFFFFFF);
B254:
namespace\__storeI32($l2 + 436, $l7);
namespace\__storeI32($l2 + 432, $l5);
namespace\__storeI64($l2 + 448, $l4);
namespace\__storeI64($l2 + 440, $l3);
$l7 = (int)(($l4 < -6917529027641081856));
if ((((($l7) ? (((($l4 >> 56) & 255)) & 31) : $l3) !== 1))) { goto B263; }
if ((((namespace\__loadI328U((($l7) ? (($l2 + 432) & 0xFFFFFFFF) : $l5))) !== 37))) { goto B263; }
if ((((namespace\__loadI328U($l1 + 136)) !== 1))) { goto B263; }
$l11 = (namespace\__loadF64($l1 + 144));
if ((($l4 < 1))) { goto B275; }
namespace\f64(($l2 + 432) & 0xFFFFFFFF);
B275:
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, namespace\__fdiv(($l11 * $l10), (100.0)));
goto B27;
B263:
$t70 = namespace\__loadF64($l1 + 176);
$t71 = namespace\__loadF64($l1 + 184);
$t72 = namespace\__loadF64($l1 + 192);
$t73 = namespace\__loadF64($l1 + 200);
$t74 = namespace\__loadF64($l1 + 208);
$t75 = namespace\__loadF64($l1 + 232);
$t76 = namespace\__loadF64($l1 + 240);
$t77 = namespace\__loadF64($l1 + 248);
$t78 = namespace\__loadF64($l1 + 256);
$t79 = namespace\__loadF64($l1 + 216);
$t80 = namespace\__loadF64($l1 + 224);
F2044::run($l0, $l10, ($l2 + 432) & 0xFFFFFFFF, $t70, $t71, $t72, $t73, $t74, $t75, $t76, $t77, $t78, $t79, $t80);
if ((($l4 < 1))) { goto B27; }
namespace\f64(($l2 + 432) & 0xFFFFFFFF);
goto B27;
B50:
$l9 = ((($l2 + 536) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l6 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l3;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l4))) { goto B325; }
if ((((((((namespace\__loadI328U($l5)) & 223) + 4294967231) & 0xFFFFFFFF) & 255) <= 25))) { goto B324; }
$l6 = $l4;
B325:
namespace\f67(($l2 + 224) & 0xFFFFFFFF, $l7, $l3, $l6);
$l3 = (namespace\__loadI64($l2 + 240));
namespace\__storeI64($l2 + 424, $l3);
namespace\__storeI64($l2 + 416, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l2 + 408, (namespace\__loadI64($l2 + 224)));
F284::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 408) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 216));
namespace\__storeI64($l2 + 848, $l4);
namespace\__storeI64($l2 + 840, (namespace\__loadI64($l2 + 208)));
namespace\__storeI64($l2 + 832, (namespace\__loadI64($l2 + 200)));
if ((($l3 < 1))) { goto B349; }
namespace\f64(($l2 + 408) & 0xFFFFFFFF);
B349:
$l3 = (namespace\__loadI64($l1 + 128));
$t93 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l6, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t93)))) { goto B321; }
$t95 = namespace\__loadI32($l7);
$t96 = ($l5) ? $l7 : $t95;
$l5 = ($l6 & 0xFFFFFFFF);
if ((((namespace\__loadI328U((($t96 + $l5) & 0xFFFFFFFF))) !== 40))) { goto B321; }
$l12 = (namespace\f63(1238768, ($l2 + 832) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B368; }
namespace\f64(($l2 + 832) & 0xFFFFFFFF);
B368:
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > namespace\__s32(4294967295)))) { goto B373; }
namespace\__storeI328($l0, 0);
goto B27;
B373:
if (($l12)) { goto B380; }
$l4 = (namespace\__loadI64($l1 + 168));
$l6 = (\is_int($v64 = $l4 + 7) ? $v64 : namespace\__add64($l4, 7));
if (((($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B379; }
$l3 = (namespace\__loadI64($l1 + 128));
$t106 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
$l3 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $t106;
$t107 = namespace\__loadI32($l1 + 112);
$l5 = ((((($l4 & 0xFFFFFFFF)) + (($l5) ? $l7 : $t107)) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI64($l1 + 168, $l4);
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B396; }
$t110 = ((namespace\__loadI328U($l5)) + 4294967255) & 0xFFFFFFFF;
if ($t110 === 0) { goto B396; } elseif ($t110 === 1) { goto B402; } elseif ($t110 === 2) { goto B402; } elseif ($t110 === 3) { goto B396; } else { goto B402; }
B402:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B396:
namespace\f67(($l2 + 40) & 0xFFFFFFFF, $l7, $l6, $l4);
namespace\__storeI64($l2 + 960, (namespace\__loadI64($l2 + 56)));
namespace\__storeI64($l2 + 952, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l2 + 944, (namespace\__loadI64($l2 + 40)));
namespace\f968(($l2 + 920) & 0xFFFFFFFF, ($l2 + 944) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 960)) < 1))) { goto B420; }
namespace\f64(($l2 + 944) & 0xFFFFFFFF);
B420:
$l13 = (namespace\__loadI64($l2 + 936));
$l9 = (namespace\__loadI32($l2 + 920));
$l4 = (namespace\__loadI64($l2 + 928));
if ((($l4 === 2))) { goto B430; }
namespace\f315($l9, $l4, $l13);
namespace\__storeI328($l0, 0);
goto B27;
B430:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B307; }
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l14 = 0;
$l4 = (namespace\__loadI64($l1 + 56));
$t123 = namespace\__loadI64($l1 + 48);
$l3 = namespace\__add64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t123), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B445; }
$l8 = ($l1 + 40) & 0xFFFFFFFF;
$t125 = ($l3 & 0xFFFFFFFF);
if ($t125 === 0) { goto B455; } elseif ($t125 === 1) { goto B454; } elseif ($t125 === 2) { goto B453; } else { goto B455; }
B455:
$t126 = namespace\__loadI32($l8);
if (((namespace\f21((($l4 < -6917529027641081856)) ? $l8 : $t126, 1051993, 4)))) { goto B445; }
$l15 = 1;
goto B444;
B454:
$t129 = namespace\__loadI32($l8);
if (((namespace\f21((($l4 < -6917529027641081856)) ? $l8 : $t129, 1051824, 5)))) { goto B445; }
$l15 = 1;
$l14 = 1;
goto B444;
B453:
$t132 = namespace\__loadI32($l8);
$l14 = (int)(((namespace\f21((($l4 < -6917529027641081856)) ? $l8 : $t132, 1055486, 6)) === 0));
B445:
$l15 = 0;
B444:
$t134 = namespace\__loadI32($l5);
$l4 = (namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF)));
$l12 = (int)(($l4 < -6917529027641081856));
$l8 = ($l12) ? $l5 : $t134;
$t136 = namespace\__loadI64((($l9 + 32) & 0xFFFFFFFF));
$l4 = ($l12) ? (((($l4 >> 56) & 255)) & 31) : $t136;
$l3 = (\is_int($v64 = $l4 + -5) ? $v64 : namespace\__add64($l4, -5));
if ((((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B485; }
$t138 = ($l3 & 0xFFFFFFFF);
if ($t138 === 0) { goto B491; } elseif ($t138 === 1) { goto B492; } else { goto B491; }
B492:
if (((namespace\f21($l8, 1053886, 6)))) { goto B485; }
$l10 = 0.5;
goto B308;
B491:
if ((((namespace\f21($l8, 1050826, 5)) === 0))) { goto B309; }
B485:
if ((($l4 !== (($l15) ? 4 : 3)))) { goto B506; }
if ((((namespace\f21($l8, ($l15) ? 1051993 : 1054498, ($l4 & 0xFFFFFFFF))) === 0))) { goto B309; }
B506:
if ((($l4 === 3))) { goto B312; }
goto B311;
B380:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
namespace\__storeI64($l1 + 168, $l6);
if ((($l12 > 3))) { goto B521; }
$l4 = (namespace\__loadI64($l1 + 128));
$t149 = namespace\__loadI64($l1 + 120);
$l8 = (int)(($l4 < -6917529027641081856));
$l3 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t149;
$t150 = namespace\__loadI32($l1 + 112);
$l5 = ((($l5 + (($l8) ? $l7 : $t150)) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l4 = $l6;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B534; }
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < namespace\__s32(1)))) { goto B534; }
$t154 = ((namespace\__loadI328U($l5)) + 4294967256) & 0xFFFFFFFF;
if ($t154 === 0) { goto B543; } elseif ($t154 === 1) { goto B542; } else { goto B541; }
B543:
$l16 = ($l8 + 1) & 0xFFFFFFFF;
if (((($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8)))) { goto B519; }
$l8 = $l16;
goto B541;
B542:
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
if ((($l8 === 0))) { goto B533; }
B541:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B534:
if ((($l8 === 0))) { goto B533; }
namespace\__storeI328($l0, 0);
goto B27;
B533:
namespace\f67(($l2 + 104) & 0xFFFFFFFF, $l7, $l6, $l4);
$l4 = (namespace\__loadI64($l2 + 120));
namespace\__storeI64($l2 + 400, $l4);
namespace\__storeI64($l2 + 392, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l2 + 384, (namespace\__loadI64($l2 + 104)));
namespace\f65(($l2 + 80) & 0xFFFFFFFF, ($l2 + 384) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l2 + 824, $l3);
namespace\__storeI64($l2 + 816, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 808, (namespace\__loadI64($l2 + 80)));
if ((($l4 < 1))) { goto B585; }
namespace\f64(($l2 + 384) & 0xFFFFFFFF);
B585:
$t165 = namespace\__loadI64($l1 + 168);
$l4 = (\is_int($v64 = $t165 + 1) ? $v64 : namespace\__add64($t165, 1));
if ((($l4 === 0))) { goto B520; }
namespace\__storeI64($l1 + 168, $l4);
F922::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 808) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 64)) !== 1))) { goto B596; }
$l10 = (namespace\__loadF64($l2 + 72));
if ((($l3 < 1))) { goto B602; }
namespace\f64(($l2 + 808) & 0xFFFFFFFF);
B602:
$l10 = namespace\__fdiv(($l10 * (3.141592653589793)), (180.0));
goto B313;
B596:
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if (($l5)) { goto B610; }
namespace\f45(1971883119, 338);
namespace\__trap();
B610:
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 808)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 816)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 824)));
namespace\__storeI328($l2 + 624, 0);
namespace\__storeI328($l2 + 536, 0);
namespace\__storeI64($l2 + 672, (namespace\__loadI64($l1 + 136)));
namespace\__storeI64($l2 + 680, (namespace\__loadI64($l1 + 144)));
namespace\__storeI64($l2 + 688, (namespace\__loadI64($l1 + 152)));
namespace\__storeI64($l2 + 696, (namespace\__loadI64($l1 + 160)));
$l10 = (namespace\__loadF64($l1 + 240));
$l11 = (namespace\__loadF64($l1 + 256));
$l17 = (namespace\__loadF64($l1 + 248));
namespace\__storeI64($l2 + 704, 0);
namespace\__storeF64($l2 + 784, $l17);
namespace\__storeF64($l2 + 792, $l11);
namespace\__storeF64($l2 + 776, $l10);
namespace\__storeI32($l2 + 800, $l5);
namespace\__storeF64($l2 + 736, (namespace\__loadF64($l1 + 200)));
namespace\__storeF64($l2 + 728, (namespace\__loadF64($l1 + 192)));
namespace\__storeF64($l2 + 720, (namespace\__loadF64($l1 + 184)));
namespace\__storeF64($l2 + 712, (namespace\__loadF64($l1 + 176)));
namespace\__storeF64($l2 + 768, (namespace\__loadF64($l1 + 232)));
namespace\__storeF64($l2 + 760, (namespace\__loadF64($l1 + 224)));
namespace\__storeF64($l2 + 752, (namespace\__loadF64($l1 + 216)));
namespace\__storeF64($l2 + 744, (namespace\__loadF64($l1 + 208)));
namespace\__storeI328($l2 + 804, (namespace\__loadI328U($l1 + 268)));
F1832::run(($l2 + 968) & 0xFFFFFFFF, ($l2 + 536) & 0xFFFFFFFF);
F1833::run(($l2 + 536) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l2 + 968)) === 1))) { goto B314; }
namespace\__storeI328($l0, 0);
goto B27;
B521:
if ((($l12 !== 7))) { goto B682; }
F2212::run($l1);
$l4 = (namespace\__loadI64($l1 + 128));
$t196 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
$l3 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t196;
$t197 = namespace\__loadI32($l1 + 112);
$l6 = (namespace\__loadI64($l1 + 168));
$l5 = ((($l5) ? $l7 : $t197) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B696; }
$l8 = (namespace\__loadI328U($l5));
if ((((((($l8 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B701; }
if ((($l8 !== 45))) { goto B696; }
B701:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l4 === 0))) { goto B671; }
namespace\__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B696:
namespace\f67(($l2 + 176) & 0xFFFFFFFF, $l7, $l6, $l4);
$l4 = (namespace\__loadI64($l2 + 192));
namespace\__storeI64($l2 + 376, $l4);
namespace\__storeI64($l2 + 368, (namespace\__loadI64($l2 + 184)));
namespace\__storeI64($l2 + 360, (namespace\__loadI64($l2 + 176)));
F284::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 168));
namespace\__storeI64($l2 + 528, $l3);
namespace\__storeI64($l2 + 520, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 512, (namespace\__loadI64($l2 + 152)));
if ((($l4 < 1))) { goto B733; }
namespace\f64(($l2 + 360) & 0xFFFFFFFF);
B733:
F2212::run($l1);
$l5 = (namespace\f63(1238792, ($l2 + 512) & 0xFFFFFFFF));
if ((($l3 < 1))) { goto B741; }
namespace\f64(($l2 + 512) & 0xFFFFFFFF);
B741:
$l8 = 0;
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < namespace\__s32(0)))) { goto B747; }
$l4 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t216 = namespace\__loadI64($l1 + 120);
$l9 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l4, (($l9) ? (((($l3 >> 56) & 255)) & 31) : $t216)))) { goto B747; }
$t218 = namespace\__loadI32($l7);
$l8 = (int)(((namespace\__loadI328U((((($l9) ? $l7 : $t218) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 44));
$l6 = ($l8) ? ((\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1))) : $l6;
$l8 = ($l8) ? $l5 : 0;
B747:
namespace\__storeI64($l1 + 168, $l6);
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B672; }
namespace\__storeI32($l1 + 264, $l5);
F1832::run(($l2 + 968) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l2 + 968)) !== 1))) { goto B771; }
$l16 = (namespace\__loadI328U($l2 + 992));
$l18 = (namespace\__loadF64($l2 + 984));
$l17 = (namespace\__loadF64($l2 + 976));
namespace\__storeI32($l2 + 507, (namespace\__loadI32($l2 + 996)));
namespace\__storeI32($l2 + 504, (namespace\__loadI32($l2 + 993)));
F2212::run($l1);
$l15 = 1;
$l10 = 0.0;
$l11 = 1.0;
$l12 = 0;
$l4 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t231 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l4, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t231)))) { goto B792; }
$t233 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l5) ? $l7 : $t233) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 44))) { goto B792; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l1 + 168, $l4);
F1832::run(($l2 + 968) & 0xFFFFFFFF, $l1);
$l12 = 1;
if ((((namespace\__loadI328U($l2 + 968)) !== 1))) { goto B791; }
$l11 = (namespace\__loadF64($l2 + 976));
$l10 = (namespace\__loadF64($l2 + 984));
$l15 = (namespace\__loadI328U($l2 + 992));
B792:
$l5 = (namespace\__loadI32($l1 + 264));
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l5))) { goto B674; }
namespace\__storeI32($l1 + 264, $l9);
F2212::run($l1);
$l6 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t245 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l6, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t245)))) { goto B826; }
$t247 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l5) ? $l7 : $t247) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 41))) { goto B790; }
B826:
namespace\__storeI328($l0, 0);
goto B27;
B791:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 <= $l5))) { goto B673; }
namespace\f45(1971883119, 565);
namespace\__trap();
B790:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)));
if ((((($l12 | $l16) & 1) === 0))) { goto B675; }
if ((($l15 ^ $l16) & 1)) { goto B675; }
if ((((namespace\__loadI328U($l1 + 268)) === 0))) { goto B856; }
namespace\f67(($l2 + 128) & 0xFFFFFFFF, $l7, $l4, $l6);
$l4 = (namespace\__loadI64($l2 + 144));
namespace\__storeI64($l2 + 496, $l4);
namespace\__storeI64($l2 + 488, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l2 + 480, (namespace\__loadI64($l2 + 128)));
if (((((namespace\f325(($l2 + 480) & 0xFFFFFFFF, 1245032)) & 1) === 0))) { goto B869; }
if ((($l4 < 1))) { goto B868; }
namespace\f64(($l2 + 480) & 0xFFFFFFFF);
goto B868;
B869:
$l1 = (namespace\f325(($l2 + 480) & 0xFFFFFFFF, 1247528));
if ((($l4 < 1))) { goto B880; }
namespace\f64(($l2 + 480) & 0xFFFFFFFF);
B880:
if (((($l1 & 1) === 0))) { goto B856; }
B868:
namespace\__storeI328($l0 + 24, $l16);
namespace\__storeF64($l0 + 16, $l18);
namespace\__storeF64($l0 + 8, $l17);
namespace\__storeI328($l0, 1);
namespace\__storeI32($l0 + 25, (namespace\__loadI32($l2 + 504)));
namespace\__storeI32($l0 + 28, (namespace\__loadI32($l2 + 507)));
goto B27;
B856:
if ((($l10 == (0.0)))) { goto B898; }
if ((($l11 != (0.0)))) { goto B898; }
if ((($l17 != (0.0)))) { goto B898; }
namespace\__storeI328($l0 + 24, 0);
namespace\__storeF64($l0 + 16, (F2514::run($l8, $l18, $l10)));
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 1);
goto B27;
B898:
if ((($l11 == (0.0)))) { goto B912; }
if ((($l18 != (0.0)))) { goto B912; }
if ((($l10 != (0.0)))) { goto B912; }
namespace\__storeI328($l0 + 24, $l16 & 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, (F2514::run($l8, $l17, $l11)));
namespace\__storeI328($l0, 1);
goto B27;
B912:
namespace\__storeI328($l0, 0);
goto B27;
B771:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 <= $l5))) { goto B681; }
namespace\f45(1971883119, 511);
namespace\__trap();
B682:
namespace\__storeI64($l2 + 1000, 0);
namespace\__storeI64($l2 + 1008, 0);
namespace\__storeI64($l2 + 1016, 0);
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B676; }
namespace\__storeI32($l1 + 264, $l5);
$l5 = ($l2 + 976) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
F1832::run(($l2 + 968) & 0xFFFFFFFF, $l1);
if ((((namespace\__loadI328U($l2 + 968)) !== 1))) { goto B948; }
namespace\__storeI64($l2 + 960, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l2 + 952, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l2 + 944, (namespace\__loadI64($l5)));
$l8 = (namespace\f69(($l2 + 1000) & 0xFFFFFFFF, 24, 4097357247));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 960)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 952)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 944)));
F2212::run($l1);
$l4 = (namespace\__loadI64($l1 + 168));
$l3 = (namespace\__loadI64($l1 + 128));
$t290 = namespace\__loadI64($l1 + 120);
$l8 = (int)(($l3 < -6917529027641081856));
if ((!namespace\__ltu64($l4, (($l8) ? (((($l3 >> 56) & 255)) & 31) : $t290)))) { goto B970; }
$t292 = namespace\__loadI32($l7);
$t294 = ((namespace\__loadI328U((((($l8) ? $l7 : $t292) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967255) & 0xFFFFFFFF;
if ($t294 === 0) { goto B947; } elseif ($t294 === 1) { goto B970; } elseif ($t294 === 2) { goto B970; } elseif ($t294 === 3) { goto B979; } else { goto B970; }
B979:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)));
continue 1;
B970:
break;
}
if ((($l12 > 13))) { goto B946; }
if ((((namespace\__loadI64($l2 + 1016)) === 0))) { goto B992; }
namespace\f80((namespace\__loadI6432U($l2 + 1000)));
B992:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l5))) { goto B677; }
namespace\__storeI32($l1 + 264, $l7);
goto B319;
B948:
if ((((namespace\__loadI64($l2 + 1016)) === 0))) { goto B1007; }
namespace\f80((namespace\__loadI6432U($l2 + 1000)));
B1007:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 <= $l5))) { goto B320; }
namespace\f45(2048678623, 18);
namespace\__trap();
B947:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1)));
B946:
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l5))) { goto B678; }
namespace\__storeI32($l1 + 264, $l7);
$l4 = (namespace\__loadI64($l2 + 1008));
if ((($l4 !== 0))) { goto B1030; }
if ((((namespace\__loadI64($l2 + 1016)) === 0))) { goto B319; }
namespace\f80((namespace\__loadI6432U($l2 + 1000)));
goto B319;
B1030:
$l6 = (namespace\__loadI64($l2 + 1016));
$l5 = (namespace\__loadI32($l2 + 1000));
$l13 = (namespace\__loadI64($l5 + 16));
$l11 = (namespace\__loadF64($l5 + 8));
$l10 = (namespace\__loadF64($l5));
$t318 = ($l12 + 4294967292) & 0xFFFFFFFF;
if ($t318 === 0) { goto B1062; } elseif ($t318 === 1) { goto B1061; } elseif ($t318 === 2) { goto B1060; } elseif ($t318 === 3) { goto B1052; } elseif ($t318 === 4) { goto B1059; } elseif ($t318 === 5) { goto B1059; } elseif ($t318 === 6) { goto B1054; } elseif ($t318 === 7) { goto B1058; } elseif ($t318 === 8) { goto B1057; } elseif ($t318 === 9) { goto B1056; } elseif ($t318 === 10) { goto B1053; } elseif ($t318 === 11) { goto B1052; } elseif ($t318 === 12) { goto B1052; } elseif ($t318 === 13) { goto B1055; } else { goto B1052; }
B1062:
if ((($l6 === 0))) { goto B1066; }
namespace\f80($l5);
B1066:
if ((($l4 !== 1))) { goto B1072; }
if (((($l13 & 0xFFFFFFFF)) & 1)) { goto B1071; }
B1072:
namespace\__storeI328($l0, 0);
goto B27;
B1071:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, (F2515::run($l10)));
namespace\__storeI328($l0, 1);
goto B27;
B1061:
if (((((($l13 & 0xFFFFFFFF)) & 1) === 0))) { goto B1089; }
if ((((2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B1089; }
if (((((int)(($l10 <= (0.0)))) === 0))) { goto B1088; }
B1089:
if ((($l6 === 0))) { goto B1097; }
namespace\f80($l5);
B1097:
namespace\__storeI328($l0, 0);
goto B27;
B1088:
if ((($l4 !== 2))) { goto B1106; }
$l1 = (namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF)));
$l11 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1113; }
namespace\f80($l5);
B1113:
if (((($l1 & 1) === 0))) { goto B679; }
if ((($l11 <= (0.0)))) { goto B679; }
$t333 = F2516::run($l10);
$t334 = F2516::run($l11);
$l10 = namespace\__fdiv($t333, $t334);
goto B1105;
B1106:
if ((($l6 === 0))) { goto B1127; }
namespace\f80($l5);
B1127:
$l10 = (F2516::run($l10));
B1105:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B27;
B1060:
if ((($l6 === 0))) { goto B1141; }
namespace\f80($l5);
B1141:
if ((($l4 !== 1))) { goto B1147; }
if ((($l11 == (0.0)))) { goto B1146; }
B1147:
namespace\__storeI328($l0, 0);
goto B27;
B1146:
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, \abs($l10));
namespace\__storeI328($l0 + 24, (($l13 & 0xFFFFFFFF)) & 1);
goto B27;
B1059:
if ((($l4 === 2))) { goto B1162; }
if ((($l6 === 0))) { goto B1165; }
namespace\f80($l5);
B1165:
namespace\__storeI328($l0, 0);
goto B27;
B1162:
$l1 = (namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF)));
$l17 = (namespace\__loadF64((($l5 + 32) & 0xFFFFFFFF)));
$l18 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1179; }
namespace\f80($l5);
B1179:
$l5 = ($l13 & 0xFFFFFFFF);
if (((($l5 & 1) === ($l1 & 1)))) { goto B1184; }
namespace\__storeI328($l0, 0);
goto B27;
B1184:
if ((($l17 == (0.0)))) { goto B1191; }
if ((($l18 != (0.0)))) { goto B1191; }
if ((($l10 == (0.0)))) { goto B680; }
B1191:
if ((($l18 == (0.0)))) { goto B1199; }
if ((($l11 != (0.0)))) { goto B1199; }
if ((($l17 != (0.0)))) { goto B1199; }
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeI328($l0 + 24, $l5 & 1);
$l11 = namespace\__fdiv($l10, $l18);
namespace\__storeF64($l0 + 8, $l10 - ($l18 * ((($l12 === 8)) ? (\floor($l11)) : (namespace\__ftrunc($l11)))));
goto B27;
B1199:
namespace\__storeI328($l0, 0);
goto B27;
B1058:
if ((($l6 === 0))) { goto B1216; }
namespace\f80($l5);
B1216:
if ((($l4 !== 1))) { goto B1222; }
if (((((($l13 & 0xFFFFFFFF)) & 1) === 0))) { goto B1222; }
if ((($l10 >= (0.0)))) { goto B1221; }
B1222:
namespace\__storeI328($l0, 0);
goto B27;
B1221:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, sqrt($l10));
goto B27;
B1057:
if ((($l6 === 0))) { goto B1239; }
namespace\f80($l5);
B1239:
if ((($l4 !== 1))) { goto B1244; }
if ((($l11 != (0.0)))) { goto B1244; }
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, (($l10 > (0.0))) ? (1.0) : ((($l10 < (0.0))) ? (-1.0) : (0.0)));
goto B27;
B1244:
namespace\__storeI328($l0, 0);
goto B27;
B1056:
$l7 = (($l13 & 0xFFFFFFFF)) & 1;
$l1 = $l5;
$l10 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B1262; }
$t361 = namespace\__loadI328U((($l1 + 16) & 0xFFFFFFFF));
if ((($l7 !== $t361))) { goto B1261; }
if ((((namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF))) != (0.0)))) { goto B1261; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l11 = (namespace\__loadF64($l1));
$l10 = $l10 + ($l11 * $l11);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B1262:
if ((($l6 === 0))) { goto B1281; }
namespace\f80($l5);
B1281:
namespace\__storeI328($l0 + 24, $l7);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI328($l0, 1);
namespace\__storeF64($l0 + 8, sqrt($l10));
goto B27;
B1261:
if ((($l6 === 0))) { goto B1292; }
namespace\f80($l5);
B1292:
namespace\__storeI328($l0, 0);
goto B27;
B1055:
if (((($l4 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B318; }
$l4 = (namespace\__loadI64((($l5 + 64) & 0xFFFFFFFF)));
$l18 = (namespace\__loadF64((($l5 + 56) & 0xFFFFFFFF)));
$l19 = (namespace\__loadF64((($l5 + 48) & 0xFFFFFFFF)));
$l3 = (namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF)));
$l20 = (namespace\__loadF64((($l5 + 32) & 0xFFFFFFFF)));
$l21 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1314; }
namespace\f80($l5);
B1314:
$l17 = (namespace\__loadF64($l1 + 192));
$l22 = $l10 + ((namespace\__fdiv($l11, (100.0))) * $l17);
$l23 = $l21 + ((namespace\__fdiv($l20, (100.0))) * $l17);
$l17 = $l19 + ((namespace\__fdiv($l18, (100.0))) * $l17);
if (((((int)(($l23 > $l17))) === 0))) { goto B1322; }
namespace\__storeI328($l0, 1);
$l1 = (int)(($l22 > $l17));
namespace\__storeI64($l0 + 24, ($l1) ? $l13 : $l4);
namespace\__storeF64($l0 + 16, ($l1) ? $l11 : $l18);
namespace\__storeF64($l0 + 8, ($l1) ? $l10 : $l19);
goto B27;
B1322:
namespace\__storeI328($l0, 1);
if (((((int)(($l23 < $l22))) === 0))) { goto B1335; }
namespace\__storeI64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l11);
namespace\__storeF64($l0 + 8, $l10);
goto B27;
B1335:
namespace\__storeI64($l0 + 24, $l3);
namespace\__storeF64($l0 + 16, $l20);
namespace\__storeF64($l0 + 8, $l21);
goto B27;
B1054:
if ((($l4 !== 2))) { goto B316; }
if (((($l13 & 0xFFFFFFFF)) & 1)) { goto B317; }
goto B316;
B1053:
if ((($l6 === 0))) { goto B1354; }
namespace\f80($l5);
B1354:
namespace\__storeI64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l11);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B27;
B1052:
$l18 = (namespace\__loadF64($l1 + 192));
$l17 = $l10 + ((namespace\__fdiv($l11, (100.0))) * $l18);
$l7 = (int)(($l12 === 15));
$l8 = (int)(($l12 !== 16));
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l11;
$l20 = $l10;
$l19 = $l17;
$l1 = ($l5 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l3))) { goto B1382; }
$l10 = (namespace\__loadF64($l1));
$l11 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
$l17 = $l10 + ($l18 * (namespace\__fdiv($l11, (100.0))));
if ((($l7 === 0))) { goto B1381; }
if (((((int)(($l17 < $l19))) === 0))) { goto B1380; }
goto B1377;
B1382:
if ((($l6 === 0))) { goto B1396; }
namespace\f80($l5);
B1396:
namespace\__storeI64($l0 + 24, $l13);
namespace\__storeF64($l0 + 16, $l21);
namespace\__storeF64($l0 + 8, $l20);
namespace\__storeI328($l0, 1);
goto B27;
B1381:
if (($l8)) { goto B1380; }
if ((($l17 > $l19))) { goto B1377; }
B1380:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B1377:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l13 = (namespace\__loadI64($l1 + 16));
continue 1;
}
B681:
namespace\__storeI328($l0, 0);
namespace\__storeI32($l1 + 264, $l7);
goto B27;
B680:
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0, 1);
$l10 = namespace\__fdiv($l11, $l17);
namespace\__storeF64($l0 + 16, $l11 - ($l17 * ((($l12 === 8)) ? (\floor($l10)) : (namespace\__ftrunc($l10)))));
goto B27;
B679:
namespace\__storeI328($l0, 0);
goto B27;
B678:
namespace\f45(2048678623, 99);
namespace\__trap();
B677:
namespace\f45(2048678623, 87);
namespace\__trap();
B676:
namespace\f45(2048678623, 6);
namespace\__trap();
B675:
namespace\__storeI328($l0, 0);
goto B27;
B674:
namespace\f45(1971883119, 582);
namespace\__trap();
B673:
namespace\__storeI328($l0, 0);
namespace\__storeI32($l1 + 264, $l7);
goto B27;
B672:
namespace\f45(1971883119, 500);
namespace\__trap();
B671:
namespace\f45(1971883119, 440);
namespace\__trap();
B520:
namespace\f45(1971883119, 312);
namespace\__trap();
B519:
namespace\f45(1971883119, 262);
namespace\__trap();
B379:
namespace\f45(1109764972, 4);
namespace\__trap();
B324:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B321:
namespace\__storeI64($l1 + 168, $l6);
$l8 = (namespace\f63(1238720, ($l2 + 832) & 0xFFFFFFFF));
if ((($l4 < 1))) { goto B1479; }
namespace\f64(($l2 + 832) & 0xFFFFFFFF);
B1479:
$l10 = 33554428.0;
$l7 = 1;
$l5 = 1;
$t394 = $l8;
if ($t394 === 0) { goto B1493; } elseif ($t394 === 1) { goto B1487; } elseif ($t394 === 2) { goto B1491; } elseif ($t394 === 3) { goto B1490; } else { goto B1492; }
B1493:
$l5 = (namespace\__loadI328U($l1 + 152));
$l8 = (namespace\__loadI328U($l1 + 268));
if (($l8)) { goto B1488; }
if (($l5 & 255)) { goto B1488; }
B1492:
$l7 = 0;
goto B1487;
B1491:
$l10 = 3.141592653589793;
goto B1489;
B1490:
$l10 = 2.718281828459045;
B1489:
$l5 = 1;
goto B1487;
B1488:
$l10 = (namespace\__loadF64($l1 + 160));
$l10 = ($l8) ? (($l5 & 255) ? $l10 : (0.0)) : $l10;
$l5 = 0;
B1487:
namespace\__storeI328($l0 + 24, $l5);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, $l7);
goto B27;
B320:
namespace\__storeI32($l1 + 264, $l7);
B319:
namespace\__storeI328($l0, 0);
goto B27;
B318:
if ((($l6 === 0))) { goto B1533; }
namespace\f80($l5);
B1533:
namespace\__storeI328($l0, 0);
goto B27;
B317:
if (((namespace\__loadI328U((($l5 + 40) & 0xFFFFFFFF))))) { goto B315; }
B316:
if ((($l6 === 0))) { goto B1545; }
namespace\f80($l5);
B1545:
namespace\__storeI328($l0, 0);
goto B27;
B315:
$l11 = (namespace\__loadF64((($l5 + 24) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B1555; }
namespace\f80($l5);
B1555:
$l11 = (F2226::run($l10, $l11));
$l10 = \abs($l11);
if ((namespace\__ltu64(9218868437227405312, (\unpack('q', \pack('e', $l10))[1])))) { goto B1561; }
if ((($l10 != (INF)))) { goto B1560; }
B1561:
namespace\__storeI328($l0, 0);
goto B27;
B1560:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l11);
namespace\__storeI328($l0, 1);
goto B27;
B314:
if (((((namespace\__loadI328U($l2 + 992)) & 1) === 0))) { goto B1579; }
$l10 = (namespace\__loadF64($l2 + 976));
goto B313;
B1579:
namespace\__storeI328($l0, 0);
goto B27;
B313:
$t412 = ($l12 + 4294967295) & 0xFFFFFFFF;
if ($t412 === 0) { goto B1593; } elseif ($t412 === 1) { goto B1592; } else { goto B1591; }
B1593:
$l10 = (F212::run($l10));
goto B1590;
B1592:
$l10 = (F211::run($l10));
goto B1590;
B1591:
$l10 = (F1906::run($l10));
B1590:
namespace\__storeI328($l0 + 24, 1);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B27;
B312:
if ((((namespace\f21($l8, 1059877, 3)) === 0))) { goto B310; }
B311:
if ((($l4 !== (($l15) ? 5 : 6)))) { goto B1618; }
if ((((namespace\f21($l8, ($l15) ? 1051824 : 1055486, ($l4 & 0xFFFFFFFF))) === 0))) { goto B310; }
B1618:
$l8 = 0;
if (((((namespace\f923($l5, 1247528)) & 1) === 0))) { goto B1626; }
$l3 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B1630; }
namespace\f67(($l2 + 16) & 0xFFFFFFFF, $l5, 0, $l3);
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 1016, $l4);
namespace\__storeI64($l2 + 1008, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l2 + 1000, (namespace\__loadI64($l2 + 16)));
F925::run($l2, ($l2 + 1000) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 8));
$l3 = (namespace\__loadI64($l2));
if ((($l4 < 1))) { goto B1647; }
namespace\f64(($l2 + 1000) & 0xFFFFFFFF);
B1647:
if ((($l3 !== 1))) { goto B1626; }
$l10 = namespace\__fdiv((\unpack('e', \pack('q', $l6))[1]), (100.0));
goto B308;
B1630:
namespace\f45(1092094820, 59);
namespace\__trap();
B1626:
goto B306;
B310:
$l10 = 1.0;
goto B308;
B309:
$l10 = 0.0;
B308:
$l24 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l9 + 16));
$t432 = namespace\__loadI64($l9 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t432;
$l12 = ($l6 & 0xFFFFFFFF);
$t433 = namespace\__loadI32($l9);
$l16 = ($l5) ? $l9 : $t433;
$l4 = (namespace\__loadI64($l1 + 72));
$t435 = namespace\__loadI32($l1 + 64);
$l5 = ((((((($l4 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF) + $t435) & 0xFFFFFFFF) + 4294967232) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B307; }
$l3 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t438 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
if ((((($l8) ? (((($l3 >> 56) & 255)) & 31) : $t438) !== $l6))) { goto B1685; }
if ((($l6 === 0))) { goto B1684; }
$t441 = namespace\__loadI32($l5);
if ((((namespace\f21(($l8) ? $l5 : $t441, $l16, $l12)) === 0))) { goto B1684; }
B1685:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l5 + 4294967232) & 0xFFFFFFFF;
continue 1;
B1684:
break;
}
if ((($l15 === 0))) { goto B1706; }
$t445 = namespace\__loadF64($l5 + 24);
$t446 = namespace\__loadF64($l5 + 40);
$t447 = namespace\__loadF64($l24);
$l10 = ($t445 + ($l10 * $t446)) - $t447;
goto B1705;
B1706:
$t448 = namespace\__loadF64($l5 + 32);
$t449 = namespace\__loadF64($l5 + 48);
$t450 = namespace\__loadF64($l1 + 16);
$l10 = ($t448 + ($l10 * $t449)) - $t450;
B1705:
if ((($l14 === 0))) { goto B1720; }
$l10 = (namespace\__loadF64((($l24 + (($l15) ? 16 : 24)) & 0xFFFFFFFF))) - $l10;
B1720:
$l11 = (namespace\__loadF64($l5 + 32));
$l12 = (namespace\__loadI32($l5 + 56));
$l8 = 1;
goto B306;
B307:
$l8 = 0;
B306:
namespace\f315($l9, 2, $l13);
namespace\__storeI328($l2 + 968, 0);
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t457 = namespace\__loadI64($l1 + 120);
$l5 = (int)(($l4 < -6917529027641081856));
if ((!namespace\__ltu64($l3, (($l5) ? (((($l4 >> 56) & 255)) & 31) : $t457)))) { goto B1739; }
$t459 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U((((($l5) ? $l7 : $t459) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 44))) { goto B1739; }
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B1738; }
namespace\__storeI32($l1 + 264, $l5);
F1832::run(($l2 + 968) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI32($l1 + 264));
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l5))) { goto B1737; }
namespace\__storeI32($l1 + 264, $l9);
B1739:
F2212::run($l1);
$l3 = (namespace\__loadI64($l1 + 168));
$l4 = (namespace\__loadI64($l1 + 128));
$t468 = namespace\__loadI64($l1 + 120);
if ((!namespace\__ltu64($l3, ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t468)))) { goto B1768; }
$t470 = namespace\__loadI32($l7);
if ((((namespace\__loadI328U(((((($l4 < -6917529027641081856)) ? $l7 : $t470) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 41))) { goto B1767; }
B1768:
namespace\__storeI328($l0, 0);
goto B27;
B1767:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
if ((($l8 === 0))) { goto B1785; }
namespace\__storeF64($l1 + 104, $l11);
namespace\__storeI32($l1 + 96, $l12);
namespace\__storeI328($l1 + 88, 1);
namespace\__storeI328($l0 + 24, 0);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l10);
namespace\__storeI328($l0, 1);
goto B27;
B1785:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 992)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 984)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 976)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 968)));
goto B27;
B1738:
namespace\f45(1109764972, 107);
namespace\__trap();
B1737:
namespace\f45(1109764972, 118);
namespace\__trap();
B49:
namespace\__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1)));
$l5 = ((namespace\__loadI32($l1 + 264)) + 1) & 0xFFFFFFFF;
if ((($l5 === 0))) { goto B1815; }
namespace\__storeI32($l1 + 264, $l5);
F2513::run(($l2 + 856) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI32($l1 + 264));
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
if ((($l7 > $l5))) { goto B1814; }
namespace\__storeI32($l1 + 264, $l7);
if ((($l9 !== 43))) { goto B1828; }
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 880)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 872)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 864)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 856)));
goto B27;
B1828:
if ((((namespace\__loadI328U($l2 + 856)) !== 1))) { goto B1841; }
namespace\__storeI328($l0, 1);
$t489 = namespace\__loadF64($l2 + 872);
namespace\__storeF64($l0 + 16, -$t489);
$t490 = namespace\__loadF64($l2 + 864);
namespace\__storeF64($l0 + 8, -$t490);
namespace\__storeI328($l0 + 24, (namespace\__loadI328U($l2 + 880)) & 1);
goto B27;
B1841:
namespace\__storeI328($l0, 0);
goto B27;
B1815:
namespace\f45(1971883119, 111);
namespace\__trap();
B1814:
namespace\f45(1971883119, 122);
namespace\__trap();
B27:
$__bloodpdfEngineG0 = ($l2 + 1024) & 0xFFFFFFFF;
}
}
