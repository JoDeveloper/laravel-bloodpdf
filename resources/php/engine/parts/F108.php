<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F108 {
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
$l15 = ($__bloodpdfEngineG0 - 3504) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l15;
$l16 = (namespace\__loadF64($l5 + 24));
$l17 = (F110::run($l1, $l2, $l16));
$t2 = F111::run($l1, $l2, $l16);
$l18 = -$t2;
$l19 = 0.0;
$l20 = (namespace\__loadI328U($l8 + 124));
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
$l22 = (F112::run(((int)(($l2 > 13))) & ((int)(namespace\__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t7))), $l5, $l17, $l18, $t8, $t9, $t10, $t11, $t12, $t13, $l10));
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
$l27 = (namespace\__loadI328U($l10 + 81));
goto B49;
B50:
$l27 = (namespace\__loadI328U($l10 + 81)) ^ 1;
B49:
$l19 = $l23 + $l26;
$l22 = $l24 + $l21;
$l25 = (namespace\__loadI3216U($l5 + 48));
if ((($l25 === 0))) { goto B92; }
$l28 = $l2;
$l29 = (\is_int($v64 = $l28 + -14) ? $v64 : namespace\__add64($l28, -14));
if (((($l28 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B90; }
$t31 = namespace\__loadI64($l1 + 32);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B89; }
$l4 = (namespace\__loadI32($l1 + 24));
F113::run(($l15 + 336) & 0xFFFFFFFF, $l3, 0);
$l4 = ($l4 + (namespace\__mul32((($l29 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF;
$l30 = (namespace\__loadI32($l15 + 336));
$t35 = namespace\__loadI64($l15 + 344);
$l29 = (namespace\__loadI64($l3 + 16));
$t37 = namespace\__loadI64($l3 + 8);
if ((namespace\__ltu64($t35, ((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t37)))) { goto B111; }
$l30 = (F114::run($l4, $l25, $l30));
goto B110;
B111:
$l29 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l15 + 368, $l29);
namespace\__storeI64($l15 + 360, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l15 + 352, (namespace\__loadI64($l3)));
if ((($l29 > 0))) { goto B130; }
if ((($l29 !== -5764607523034234880))) { goto B129; }
B130:
namespace\f115(($l15 + 352) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l15 + 368));
B129:
$t46 = namespace\__loadI32($l15 + 352);
$t47 = namespace\__loadI32($l15 + 356);
$t48 = namespace\__loadI64($l15 + 360);
$l31 = (F116::run($l4, $t46, $t47, $t48, $l29));
if ((((($l30 + 4294840320) & 0xFFFFFFFF) > 2815))) { goto B145; }
namespace\__storeI328($l4 + 1608, 1);
B145:
$l30 = (F117::run($l4, $l25, $l31 | 1073741824, 65535));
B110:
$l4 = ($l15 + 144) & 0xFFFFFFFF;
$l31 = ($l15 + 192) & 0xFFFFFFFF;
$l23 = $l16;
if ((($l16 <= (0.0)))) { goto B156; }
$l23 = (namespace\__fdiv((\floor((($l16 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B156:
$l27 = $l27 & 1;
$l24 = (namespace\__loadF64($l5 + 32));
$l16 = (F118::run($l1, $l2, $l25, $l16, $l24));
namespace\f70(($l15 + 8) & 0xFFFFFFFF, 0, 0, 0, 2, 1076341059);
$l29 = (namespace\__loadI64($l15 + 16));
$l1 = (namespace\__loadI32($l15 + 8));
namespace\__storeI3216($l1, $l30);
namespace\__storeI64($l15 + 176, 1);
namespace\__storeI32($l15 + 172, 0);
namespace\__storeI64($l15 + 184, $l29);
namespace\__storeI32($l15 + 168, $l1);
namespace\__fill($__bloodpdfEngineM, ($l15 + 24) & 0xFFFFFFFF, 0, 120);
namespace\__fill($__bloodpdfEngineM, $l31, 0, 48);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l3)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI32($l15 + 317, (namespace\__loadI32($l5 + 52)));
$l29 = (namespace\__loadI64($l15 + 160));
if ((($l29 > 0))) { goto B187; }
if ((($l29 !== -5764607523034234880))) { goto B186; }
B187:
namespace\f115($l4);
B186:
namespace\__storeI32($l15 + 308, 0);
namespace\__storeI32($l15 + 304, $l2);
namespace\__storeF64($l15 + 248, $l19);
namespace\__storeF64($l15 + 240, $l22);
namespace\__storeI328($l15 + 322, 1);
namespace\__storeF64($l15 + 280, $l16);
namespace\__storeI64($l15 + 272, 0);
namespace\__storeF64($l15 + 264, $l24);
namespace\__storeF64($l15 + 256, $l23);
namespace\__storeI32($l15 + 313, 0);
namespace\__storeI328($l15 + 312, 0);
namespace\__storeI64($l15 + 288, 0);
namespace\__storeI64($l15 + 296, 0);
namespace\__storeI32($l15 + 323, 0);
namespace\__storeI328($l15 + 327, 0);
namespace\__storeI328($l15 + 321, $l27);
namespace\__storeI328($l15 + 328, (namespace\__loadI328U($l5 + 63)));
$l25 = (F119::run(($l0 + 2776) & 0xFFFFFFFF, ($l15 + 24) & 0xFFFFFFFF));
F120::run(($l15 + 24) & 0xFFFFFFFF);
goto B91;
B92:
$l30 = ($l0 + 2776) & 0xFFFFFFFF;
$t66 = namespace\__loadF64($l5 + 32);
$t67 = namespace\__loadF64($l5 + 40);
$t68 = namespace\__loadI328U($l5 + 57);
$t69 = namespace\__loadI328U($l5 + 58);
$t70 = namespace\__loadI328U($l5 + 63);
$l25 = (F121::run($l1, $l30, $l2, $l3, $l16, ($l5 + 52) & 0xFFFFFFFF, $l22, $l19, $t66, $t67, $l27, $t68, $t69, $t70));
$l27 = (namespace\__loadI328U($l10 + 82));
if ((($l27 !== 1))) { goto B228; }
F122::run($l30, $l25, $l3);
B228:
$l3 = (namespace\__loadI3216U($l5 + 50));
$l31 = (namespace\__loadI328U($l5 + 62));
if (($l31)) { goto B238; }
if (((($l3 & 65535) === 0))) { goto B237; }
B238:
F123::run($l30, $l25, $l31, namespace\__fdiv(((float)namespace\__s32((namespace\__s16_32($l3 & 65535)))), (2000.0)));
B237:
$l29 = (namespace\__loadI64($l4 + 16));
$t79 = namespace\__loadI64($l4 + 8);
if (((((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t79) === 0))) { goto B91; }
if ((($l2 < 14))) { goto B91; }
if (($l27)) { goto B91; }
$t83 = namespace\__loadI64($l1 + 32);
if ((!namespace\__ltu64(((($l2 + 4294967282) & 0xFFFFFFFF)), $t83))) { goto B91; }
F124::run($l30, $l25, $l4);
B91:
$l1 = ($l0 + 2776) & 0xFFFFFFFF;
$t85 = namespace\__loadI32($l8 + 112);
F102::run($l1, $l25, $t85);
$l2 = (namespace\__loadI32($l8 + 116));
if ((($l2 === 4294967295))) { goto B265; }
$l29 = (namespace\__loadI64($l0 + 4768));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B265; }
$l4 = (namespace\__loadI32($l0 + 4760));
if ((((namespace\__loadI32((($l4 + ((($l2 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 216)) !== 4294967295))) { goto B265; }
if ((((namespace\__loadI64($l0 + 4776)) !== 0))) { goto B279; }
namespace\__store24($l15 + 352, 0, $l29, $l4);
F125::run(($l15 + 352) & 0xFFFFFFFF, $l29, $l29, 451675573);
$l4 = (namespace\__loadI32($l15 + 352));
$l29 = (namespace\__loadI64($l15 + 360));
namespace\__store24($l0 + 4760, (namespace\__loadI64($l15 + 368)), $l29, $l4);
B279:
namespace\__storeI32((($l4 + ((($l2 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 216, $l25);
B265:
$l2 = (namespace\__loadI32($l8 + 120));
if ((($l2 === 4294967295))) { goto B300; }
$l29 = (namespace\__loadI64($l0 + 4768));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B300; }
$l4 = (namespace\__loadI32($l0 + 4760));
if ((((namespace\__loadI32((($l4 + ((($l2 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 220)) !== 4294967295))) { goto B300; }
if ((((namespace\__loadI64($l0 + 4776)) !== 0))) { goto B314; }
namespace\__store24($l15 + 352, 0, $l29, $l4);
F125::run(($l15 + 352) & 0xFFFFFFFF, $l29, $l29, 451675573);
$l4 = (namespace\__loadI32($l15 + 352));
$l29 = (namespace\__loadI64($l15 + 360));
namespace\__store24($l0 + 4760, (namespace\__loadI64($l15 + 368)), $l29, $l4);
B314:
namespace\__storeI32((($l4 + ((($l2 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 220, $l25);
B300:
$l16 = (F126::run($l1, $l25));
if ((($l16 > (0.0)))) { goto B335; }
$l16 = (namespace\__loadF64($l8 + 80));
B335:
$l2 = 0;
$l4 = (namespace\__loadI328U($l10 + 82));
if ((($l4 !== 1))) { goto B344; }
$l2 = 1;
$t115 = namespace\__loadF64($l5 + 40);
$t116 = namespace\__loadF64($l10 + 56);
if ((($t115 != $t116))) { goto B344; }
$t118 = namespace\__loadI328U($l5 + 58);
$t119 = namespace\__loadI328U($l10 + 80);
$l2 = (int)(($t118 !== $t119));
B344:
if ((((namespace\__loadI328U($l5 + 56)) === 0))) { goto B359; }
$t122 = namespace\__loadF64($l8);
$t123 = namespace\__loadF64($l8 + 8);
$l16 = (($l9 + $l16) + $t122) + $t123;
goto B358;
B359:
$l3 = (($l12 === 0)) ? $l13 : (((($l11 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF);
$l21 = $l9 + $l21;
if ((($l20 === 0))) { goto B371; }
$t125 = namespace\__loadF64($l8 + 16);
$t126 = namespace\__loadF64($l8 + 24);
$t127 = namespace\__loadF64($l8);
$t128 = namespace\__loadF64($l8 + 8);
$l23 = ($l16 + $t127) + $t128;
$t129 = namespace\__loadF64($l10 + 40);
F127::run($l0, $l6, $l7, $l21, $l22, $l19, $l17, $l18, $t125, $t126, $l23, $l16, $l25, 1, $t129, $l3);
$l16 = $l23;
goto B370;
B371:
$l1 = (namespace\__loadI32($l8 + 104));
if ((($l1 !== 4294967295))) { goto B386; }
$l29 = (namespace\__loadI64($l7 + 16));
$t133 = namespace\__loadI64($l7 + 8);
if (((((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t133) !== 0))) { goto B385; }
$t135 = namespace\__loadI328U($l8 + 125);
if ((($l2 | $t135) & 1)) { goto B385; }
namespace\f128($l14, $l25);
goto B370;
B386:
$l29 = (namespace\__loadI64($l0 + 736));
$l12 = $l1;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B88; }
$l2 = ($l0 + 472) & 0xFFFFFFFF;
$l8 = ((namespace\__loadI32($l0 + 728)) + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F129::run($l8, 1000.0)) & 1)) { goto B409; }
if ((((namespace\__loadI328U($l8 + 3059)) === 2))) { goto B408; }
B409:
$l28 = (namespace\__loadI64($l0 + 4872));
if (((($l28 & 255) !== 1))) { goto B419; }
if ((($l1 !== ((((($l28 >> 32) & 4294967295)) & 0xFFFFFFFF))))) { goto B419; }
$l1 = (namespace\__loadI32($l0 + 4880));
goto B408;
B419:
namespace\__copy($__bloodpdfEngineM, ($l15 + 352) & 0xFFFFFFFF, $l8, 3152);
F130::run(($l15 + 352) & 0xFFFFFFFF);
namespace\__storeI32($l15 + 3400, 0);
namespace\__storeI328($l15 + 3411, 2);
if ((((namespace\__loadI328U($l15 + 952)) !== 1))) { goto B434; }
F131::run(($l15 + 952) & 0xFFFFFFFF);
B434:
namespace\__storeI328($l15 + 952, 0);
if ((((namespace\__loadI328U($l15 + 528)) !== 1))) { goto B441; }
F132::run(($l15 + 528) & 0xFFFFFFFF);
B441:
namespace\__storeI328($l15 + 528, 0);
if ((((namespace\__loadI64($l15 + 2896)) < 1))) { goto B448; }
namespace\f64(($l15 + 2880) & 0xFFFFFFFF);
B448:
namespace\__storeI64($l15 + 2884, 0);
namespace\__storeI32($l15 + 2880, 1098293);
namespace\__storeI64($l15 + 2892, 0);
namespace\__storeI32($l15 + 2900, 0);
$t154 = namespace\__loadI32($l15 + 2904);
$t155 = namespace\__loadI64($l15 + 2912);
$t156 = namespace\__loadI64($l15 + 2920);
F133::run($t154, $t155, $t156);
namespace\__zero24($l15 + 2904);
$l27 = ($l15 + 2160) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l15 + 2176)) === 0))) { goto B466; }
namespace\f80((namespace\__loadI6432U($l15 + 2160)));
B466:
namespace\__zero24($l27);
namespace\__fill($__bloodpdfEngineM, ($l15 + 3072) & 0xFFFFFFFF, 0, 63);
namespace\__fill($__bloodpdfEngineM, ($l15 + 1112) & 0xFFFFFFFF, 0, 64);
namespace\__storeI64($l15 + 1152, -4647714812233515008);
namespace\__storeI64($l15 + 1144, -4647714812233515008);
namespace\__storeI64($l15 + 2064, 0);
namespace\__storeI64($l15 + 2072, 0);
namespace\__storeI64($l15 + 2088, 0);
namespace\__storeI328($l15 + 2080, 1);
namespace\__storeI64($l15 + 2096, 0);
namespace\__storeI64($l15 + 2112, 0);
namespace\__storeI328($l15 + 2104, 1);
namespace\__storeI64($l15 + 2120, 0);
namespace\__storeI64($l15 + 2136, 0);
namespace\__storeI328($l15 + 2128, 1);
namespace\__storeI64($l15 + 2144, 0);
namespace\__storeI328($l15 + 2152, 1);
namespace\__storeI64($l15 + 1968, 0);
namespace\__storeI64($l15 + 1976, 0);
namespace\__storeI328($l15 + 1984, 1);
namespace\__storeI64($l15 + 2000, 0);
namespace\__storeI64($l15 + 1992, 0);
namespace\__storeI64($l15 + 2016, 0);
namespace\__storeI328($l15 + 2008, 1);
namespace\__storeI64($l15 + 2024, 0);
namespace\__storeI328($l15 + 2032, 1);
namespace\__storeI64($l15 + 2040, 0);
namespace\__storeI64($l15 + 2048, 0);
namespace\__storeI328($l15 + 2056, 1);
namespace\__storeI64($l15 + 3136, 0);
namespace\__storeI64($l15 + 3143, 0);
namespace\__storeI3216($l15 + 3414, 0);
namespace\__storeI328($l15 + 3416, 0);
if (((namespace\__loadI328U($l8 + 3083)))) { goto B509; }
if (((namespace\__loadI328U($l8 + 3084)))) { goto B509; }
if ((((namespace\__loadI328U($l8 + 3085)) !== 1))) { goto B508; }
B509:
namespace\__storeI328($l15 + 3437, 0);
namespace\__storeI3216($l15 + 3435, 0);
namespace\__storeI32($l15 + 3364, $l1);
B508:
$l1 = (F134::run($l2, ($l15 + 352) & 0xFFFFFFFF));
namespace\__storeI32($l0 + 4880, $l1);
namespace\__storeI64($l0 + 4872, ($l12 << (32 & 63)) | 1);
$l29 = (namespace\__loadI64($l0 + 736));
B408:
if ((!(($l1 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B87; }
if ((($l4 === 0))) { goto B384; }
$l8 = ((namespace\__loadI32($l0 + 728)) + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t171 = namespace\__loadF64($l8 + 2856);
$l23 = (namespace\__loadF64($l5 + 40));
if ((($t171 != $l23))) { goto B535; }
$t174 = namespace\__loadI328U($l8 + 3127);
$t175 = namespace\__loadI328U($l5 + 58);
if ((($t174 === $t175))) { goto B384; }
B535:
namespace\__copy($__bloodpdfEngineM, ($l15 + 352) & 0xFFFFFFFF, $l8, 3152);
F130::run(($l15 + 352) & 0xFFFFFFFF);
namespace\__storeF64($l15 + 3208, $l23);
namespace\__storeI328($l15 + 3479, (namespace\__loadI328U($l5 + 58)));
$l1 = (F134::run($l2, ($l15 + 352) & 0xFFFFFFFF));
goto B384;
B385:
$l1 = (namespace\__loadI32($l0 + 776));
if ((($l2 === 0))) { goto B384; }
$t181 = namespace\__loadI64($l0 + 736);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t181 ^ \PHP_INT_MIN)))) { goto B86; }
$t183 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l15 + 352) & 0xFFFFFFFF, ($t183 + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l15 + 352) & 0xFFFFFFFF);
namespace\__storeI328($l15 + 3411, 2);
namespace\__storeF64($l15 + 3208, (namespace\__loadF64($l5 + 40)));
namespace\__storeI328($l15 + 3479, (namespace\__loadI328U($l5 + 58)));
$l1 = (F134::run(($l0 + 472) & 0xFFFFFFFF, ($l15 + 352) & 0xFFFFFFFF));
B384:
$t187 = namespace\__loadF64($l10 + 40);
F127::run($l0, $l1, $l7, $l21, $l22, $l19, $l17, $l18, 0.0, 0.0, $l16, $l16, $l25, 1, $t187, $l3);
B370:
$l16 = $l9 + $l16;
B358:
$__bloodpdfEngineG0 = ($l15 + 3504) & 0xFFFFFFFF;
$s0 = $l16;
return $s0;
B90:
namespace\f45(538170529, 5);
namespace\__trap();
B89:
namespace\f48(538170529, 2);
namespace\__trap();
B88:
namespace\f48(1022440117, 12);
namespace\__trap();
B87:
namespace\f48(225837786, 393);
namespace\__trap();
B86:
namespace\f48(225837786, 438);
namespace\__trap();
}
}
