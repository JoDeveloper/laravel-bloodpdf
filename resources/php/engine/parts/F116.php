<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F116 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l15 = ($__bloodpdfEngineG0 - 3472) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
$l16 = (namespace\__loadF64($l5 + 24));
$l17 = (F117::run($l1, $l2, $l16));
$t2 = F118::run($l1, $l2, $l16);
$l18 = -$t2;
$l19 = 0.0;
$l20 = (namespace\__loadI328U($l8 + 120));
if ((($l20 !== 1))) { goto B22; }
$l19 = (namespace\__loadF64($l8));
B22:
$l21 = (namespace\__loadF64($l8 + 88));
$t7 = namespace\__loadI64($l1 + 32);
$t8 = namespace\__loadF64($l8 + 32);
$t9 = namespace\__loadF64($l8 + 40);
$t10 = namespace\__loadF64($l8 + 48);
$t11 = namespace\__loadF64($l8 + 56);
$t12 = namespace\__loadF64($l8 + 64);
$t13 = namespace\__loadF64($l8 + 72);
$l22 = (F119::run(((int)(($l2 > 13))) & ((int)(namespace\__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t7))), $l5, $l17, $l18, $t8, $t9, $t10, $t11, $t12, $t13, $l10));
$t15 = namespace\__loadF64($l10 + 16);
$l23 = $l22 + $t15;
$l24 = $l9 + $l19;
$l25 = (namespace\__loadI328U($l5 + 60));
$l26 = (namespace\__loadF64($l8 + 96));
$l19 = \abs($l26);
if ((((\abs($l22)) > (0.001)))) { goto B53; }
if ((($l19 > (0.001)))) { goto B53; }
if (((($l25 & 255) === 0))) { goto B52; }
B53:
$l27 = 1;
if (((($l25 & 255) < 6))) { goto B49; }
if ((($l19 > (0.001)))) { goto B49; }
if (((($l25 & 255) === 7))) { goto B51; }
$l27 = 0;
goto B49;
B52:
if ((((namespace\__loadI328U((($l5 + 16) & 0xFFFFFFFF))) === 0))) { goto B50; }
$l27 = 1;
goto B49;
B51:
$l27 = (namespace\__loadI328U($l10 + 72));
goto B49;
B50:
$l27 = (namespace\__loadI328U($l10 + 72)) ^ 1;
B49:
$l19 = $l23 + $l26;
$l22 = $l24 + $l21;
$l25 = (namespace\__loadI3216U($l5 + 48));
if ((($l25 === 0))) { goto B90; }
$l28 = $l2;
$l29 = (\is_int($v64 = $l28 + -14) ? $v64 : namespace\__add64($l28, -14));
if (((($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B88; }
$t31 = namespace\__loadI64($l1 + 32);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B87; }
$l4 = (namespace\__loadI32($l1 + 24));
F120::run(($l15 + 328) & 0xFFFFFFFF, $l3, 0);
$l4 = ($l4 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l30 = (namespace\__loadI32($l15 + 328));
$t35 = namespace\__loadI64($l15 + 336);
$l29 = (namespace\__loadI64($l3 + 16));
$t37 = namespace\__loadI64($l3 + 8);
if ((namespace\__ltu64($t35, ((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t37)))) { goto B109; }
$l30 = (F121::run($l4, $l25, $l30));
goto B108;
B109:
$l29 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l15 + 360, $l29);
namespace\__storeI64($l15 + 352, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l15 + 344, (namespace\__loadI64($l3)));
if ((($l29 > 0))) { goto B128; }
if ((($l29 !== -5764607523034234880))) { goto B127; }
B128:
namespace\f73(($l15 + 344) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l15 + 360));
B127:
$t46 = namespace\__loadI32($l15 + 344);
$t47 = namespace\__loadI32($l15 + 348);
$t48 = namespace\__loadI64($l15 + 352);
$l31 = (F122::run($l4, $t46, $t47, $t48, $l29));
if ((((($l30 + 4294840320) & 0xFFFFFFFF) > 2815))) { goto B143; }
namespace\__storeI328($l4 + 1608, 1);
B143:
$l30 = (F123::run($l4, $l25, $l31 | 1073741824, 65535));
B108:
$l4 = ($l15 + 136) & 0xFFFFFFFF;
$l31 = ($l15 + 184) & 0xFFFFFFFF;
$l23 = $l16;
if ((($l16 <= (0.0)))) { goto B154; }
$l23 = (namespace\__fdiv((\floor((($l16 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B154:
$l27 = $l27 & 1;
$l24 = (namespace\__loadF64($l5 + 32));
$l16 = (F124::run($l1, $l2, $l25, $l16, $l24));
namespace\f75($l15, 0, 0, 0, 2, 1076341059);
$l29 = (namespace\__loadI64($l15 + 8));
$l1 = (namespace\__loadI32($l15));
namespace\__storeI3216($l1, $l30);
namespace\__storeI64($l15 + 168, 1);
namespace\__storeI32($l15 + 164, 0);
namespace\__storeI64($l15 + 176, $l29);
namespace\__storeI32($l15 + 160, $l1);
namespace\__fill($__bloodpdfEngineM, ($l15 + 16) & 0xFFFFFFFF, 0, 120);
namespace\__fill($__bloodpdfEngineM, $l31, 0, 48);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l3)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI32($l15 + 309, (namespace\__loadI32($l5 + 52)));
$l29 = (namespace\__loadI64($l15 + 152));
if ((($l29 > 0))) { goto B185; }
if ((($l29 !== -5764607523034234880))) { goto B184; }
B185:
namespace\f73($l4);
B184:
namespace\__storeI32($l15 + 300, 0);
namespace\__storeI32($l15 + 296, $l2);
namespace\__storeF64($l15 + 240, $l19);
namespace\__storeF64($l15 + 232, $l22);
namespace\__storeI328($l15 + 314, 1);
namespace\__storeF64($l15 + 272, $l16);
namespace\__storeI64($l15 + 264, 0);
namespace\__storeF64($l15 + 256, $l24);
namespace\__storeF64($l15 + 248, $l23);
namespace\__storeI32($l15 + 305, 0);
namespace\__storeI328($l15 + 304, 0);
namespace\__storeI64($l15 + 280, 0);
namespace\__storeI64($l15 + 288, 0);
namespace\__storeI32($l15 + 315, 0);
namespace\__storeI328($l15 + 319, 0);
namespace\__storeI328($l15 + 313, $l27);
namespace\__storeI328($l15 + 320, (namespace\__loadI328U($l5 + 63)));
$l25 = (F125::run(($l0 + 2776) & 0xFFFFFFFF, ($l15 + 16) & 0xFFFFFFFF));
F126::run(($l15 + 16) & 0xFFFFFFFF);
goto B89;
B90:
$l30 = ($l0 + 2776) & 0xFFFFFFFF;
$t66 = namespace\__loadF64($l5 + 32);
$t67 = namespace\__loadF64($l5 + 40);
$t68 = namespace\__loadI328U($l5 + 57);
$t69 = namespace\__loadI328U($l5 + 58);
$t70 = namespace\__loadI328U($l5 + 63);
$l25 = (F127::run($l1, $l30, $l2, $l3, $l16, ($l5 + 52) & 0xFFFFFFFF, $l22, $l19, $t66, $t67, $l27, $t68, $t69, $t70));
$l27 = (namespace\__loadI328U($l10 + 73));
if ((($l27 !== 1))) { goto B226; }
F128::run($l30, $l25, $l3);
B226:
$l3 = (namespace\__loadI3216U($l5 + 50));
$l31 = (namespace\__loadI328U($l5 + 62));
if (($l31)) { goto B236; }
if (((($l3 & 65535) === 0))) { goto B235; }
B236:
F129::run($l30, $l25, $l31, namespace\__fdiv(((float)namespace\__s32((namespace\__s16_32($l3 & 65535)))), (2000.0)));
B235:
$l29 = (namespace\__loadI64($l4 + 16));
$t79 = namespace\__loadI64($l4 + 8);
if (((((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t79) === 0))) { goto B89; }
if ((($l2 < 14))) { goto B89; }
if (($l27)) { goto B89; }
$t83 = namespace\__loadI64($l1 + 32);
if ((!namespace\__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t83))) { goto B89; }
F130::run($l30, $l25, $l4);
B89:
$l1 = ($l0 + 2776) & 0xFFFFFFFF;
$t85 = namespace\__loadI32($l8 + 108);
F106::run($l1, $l25, $t85);
$l2 = (namespace\__loadI32($l8 + 112));
if ((($l2 === 4294967295))) { goto B263; }
$l29 = (namespace\__loadI64($l0 + 4472));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B263; }
$l4 = (namespace\__loadI32($l0 + 4464));
if ((((namespace\__loadI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 208) & 0xFFFFFFFF))) !== 4294967295))) { goto B263; }
if ((((namespace\__loadI64($l0 + 4480)) !== 0))) { goto B277; }
namespace\__store24($l15 + 344, 0, $l29, $l4);
F131::run(($l15 + 344) & 0xFFFFFFFF, $l29, $l29, 451675573);
$l4 = (namespace\__loadI32($l15 + 344));
$l29 = (namespace\__loadI64($l15 + 352));
namespace\__store24($l0 + 4464, (namespace\__loadI64($l15 + 360)), $l29, $l4);
B277:
namespace\__storeI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 208) & 0xFFFFFFFF), $l25);
B263:
$l2 = (namespace\__loadI32($l8 + 116));
if ((($l2 === 4294967295))) { goto B298; }
$l29 = (namespace\__loadI64($l0 + 4472));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B298; }
$l4 = (namespace\__loadI32($l0 + 4464));
if ((((namespace\__loadI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 212) & 0xFFFFFFFF))) !== 4294967295))) { goto B298; }
if ((((namespace\__loadI64($l0 + 4480)) !== 0))) { goto B312; }
namespace\__store24($l15 + 344, 0, $l29, $l4);
F131::run(($l15 + 344) & 0xFFFFFFFF, $l29, $l29, 451675573);
$l4 = (namespace\__loadI32($l15 + 344));
$l29 = (namespace\__loadI64($l15 + 352));
namespace\__store24($l0 + 4464, (namespace\__loadI64($l15 + 360)), $l29, $l4);
B312:
namespace\__storeI32((((($l4 + ((($l2 * 224) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 212) & 0xFFFFFFFF), $l25);
B298:
$l16 = (F132::run($l1, $l25));
if ((($l16 > (0.0)))) { goto B333; }
$l16 = (namespace\__loadF64($l8 + 80));
B333:
if ((((namespace\__loadI328U($l5 + 56)) === 0))) { goto B342; }
$t115 = namespace\__loadF64($l8);
$t116 = namespace\__loadF64($l8 + 8);
$l16 = (($l9 + $l16) + $t115) + $t116;
goto B341;
B342:
$l2 = (($l12 === 0)) ? $l13 : (((($l11 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF);
$l21 = $l9 + $l21;
if ((($l20 === 0))) { goto B354; }
$t118 = namespace\__loadF64($l8 + 16);
$t119 = namespace\__loadF64($l8 + 24);
$t120 = namespace\__loadF64($l8);
$t121 = namespace\__loadF64($l8 + 8);
$l23 = ($l16 + $t120) + $t121;
$t122 = namespace\__loadF64($l10 + 40);
F133::run($l0, $l6, $l7, $l21, $l22, $l19, $l17, $l18, $t118, $t119, $l23, $l16, $l25, 1, $t122, $l2);
$l16 = $l23;
goto B353;
B354:
$l5 = (namespace\__loadI32($l8 + 104));
if ((($l5 !== 4294967295))) { goto B369; }
$l29 = (namespace\__loadI64($l7 + 16));
$t126 = namespace\__loadI64($l7 + 8);
if (((((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t126) !== 0))) { goto B368; }
if (((namespace\__loadI328U($l8 + 121)))) { goto B368; }
namespace\f134($l14, $l25);
goto B353;
B369:
$t130 = namespace\__loadI64($l0 + 736);
$l29 = $l5;
if ((!(($l29 ^ \PHP_INT_MIN) < ($t130 ^ \PHP_INT_MIN)))) { goto B86; }
$l8 = ((namespace\__loadI32($l0 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F135::run($l8, 1000.0)) & 1)) { goto B389; }
if ((((namespace\__loadI328U($l8 + 3035)) === 2))) { goto B367; }
B389:
$l12 = (namespace\__loadI64($l0 + 4576));
if (((($l12 & 255) !== 1))) { goto B399; }
if ((($l5 !== ((((($l12 >> 32) & 4294967295)) & 0xFFFFFFFF))))) { goto B399; }
$l5 = (namespace\__loadI32($l0 + 4584));
goto B367;
B399:
namespace\__copy($__bloodpdfEngineM, ($l15 + 344) & 0xFFFFFFFF, $l8, 3128);
F136::run(($l15 + 344) & 0xFFFFFFFF);
namespace\__storeI32($l15 + 3368, 0);
namespace\__storeI328($l15 + 3379, 2);
if ((((namespace\__loadI328U($l15 + 944)) !== 1))) { goto B414; }
F137::run(($l15 + 944) & 0xFFFFFFFF);
B414:
namespace\__storeI328($l15 + 944, 0);
if ((((namespace\__loadI328U($l15 + 520)) !== 1))) { goto B421; }
F138::run(($l15 + 520) & 0xFFFFFFFF);
B421:
namespace\__storeI328($l15 + 520, 0);
if ((((namespace\__loadI64($l15 + 2864)) < 1))) { goto B428; }
namespace\f64(($l15 + 2848) & 0xFFFFFFFF);
B428:
namespace\__storeI64($l15 + 2852, 0);
namespace\__storeI32($l15 + 2848, 1098060);
namespace\__storeI64($l15 + 2860, 0);
namespace\__storeI32($l15 + 2868, 0);
$t147 = namespace\__loadI32($l15 + 2872);
$t148 = namespace\__loadI64($l15 + 2880);
$t149 = namespace\__loadI64($l15 + 2888);
F139::run($t147, $t148, $t149);
namespace\__zero24($l15 + 2872);
$l1 = ($l15 + 2128) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15 + 2144)) === 0))) { goto B446; }
namespace\f85((namespace\__loadI6432U($l15 + 2128)));
B446:
$l4 = ($l0 + 472) & 0xFFFFFFFF;
namespace\__zero24($l1);
namespace\__storeI64($l15 + 3040, 0);
namespace\__storeI64($l15 + 3047, 0);
namespace\__storeI64($l15 + 3056, 0);
namespace\__storeI64($l15 + 3063, 0);
namespace\__storeI64($l15 + 3072, 0);
namespace\__storeI64($l15 + 3079, 0);
namespace\__storeI64($l15 + 3088, 0);
namespace\__storeI64($l15 + 3095, 0);
namespace\__fill($__bloodpdfEngineM, ($l15 + 1104) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l15 + 2032, 0);
namespace\__storeI64($l15 + 1144, -4647714812233515008);
namespace\__storeI64($l15 + 1136, -4647714812233515008);
namespace\__storeI64($l15 + 2040, 0);
namespace\__storeI64($l15 + 2056, 0);
namespace\__storeI328($l15 + 2048, 1);
namespace\__storeI64($l15 + 2064, 0);
namespace\__storeI64($l15 + 2080, 0);
namespace\__storeI328($l15 + 2072, 1);
namespace\__storeI64($l15 + 2088, 0);
namespace\__storeI64($l15 + 2104, 0);
namespace\__storeI328($l15 + 2096, 1);
namespace\__storeI64($l15 + 2112, 0);
namespace\__storeI328($l15 + 2120, 1);
namespace\__storeI64($l15 + 1944, 0);
namespace\__storeI64($l15 + 1936, 0);
namespace\__storeI328($l15 + 1952, 1);
namespace\__storeI64($l15 + 1968, 0);
namespace\__storeI64($l15 + 1960, 0);
namespace\__storeI328($l15 + 1976, 1);
namespace\__storeI64($l15 + 1984, 0);
namespace\__storeI64($l15 + 1992, 0);
namespace\__storeI328($l15 + 2000, 1);
namespace\__storeI64($l15 + 2008, 0);
namespace\__storeI64($l15 + 2016, 0);
namespace\__storeI328($l15 + 2024, 1);
namespace\__storeI64($l15 + 3104, 0);
namespace\__storeI64($l15 + 3111, 0);
namespace\__storeI3216($l15 + 3382, 0);
namespace\__storeI328($l15 + 3384, 0);
if (((namespace\__loadI328U($l8 + 3059)))) { goto B497; }
if (((namespace\__loadI328U($l8 + 3060)))) { goto B497; }
if ((((namespace\__loadI328U($l8 + 3061)) !== 1))) { goto B496; }
B497:
namespace\__storeI328($l15 + 3405, 0);
namespace\__storeI3216($l15 + 3403, 0);
namespace\__storeI32($l15 + 3332, $l5);
B496:
$l5 = (F140::run($l4, ($l15 + 344) & 0xFFFFFFFF));
namespace\__storeI32($l0 + 4584, $l5);
namespace\__storeI64($l0 + 4576, ($l29 << (32 & 63)) | 1);
goto B367;
B368:
$l5 = (namespace\__loadI32($l0 + 776));
B367:
$t161 = namespace\__loadF64($l10 + 40);
F133::run($l0, $l5, $l7, $l21, $l22, $l19, $l17, $l18, 0.0, 0.0, $l16, $l16, $l25, 1, $t161, $l2);
B353:
$l16 = $l9 + $l16;
B341:
$__bloodpdfEngineG0 = ($l15 + 3472) & 0xFFFFFFFF;
$s0 = $l16;
return $s0;
B88:
namespace\f45(538170529, 5);
namespace\__trap();
B87:
namespace\f48(538170529, 2);
namespace\__trap();
B86:
namespace\f48(1022440117, 12);
namespace\__trap();
}
}
