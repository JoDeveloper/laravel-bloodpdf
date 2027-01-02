<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2160 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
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
$l54 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 11520) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = (namespace\__loadI32($l0 + 4948));
$l14 = (namespace\__loadI64($l2 + 8));
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = ($l13 + $l15) & 0xFFFFFFFF;
if ((($l16 < $l13))) { goto B50; }
if ((($l16 < 256))) { goto B59; }
if ((((namespace\__loadI64($l10 + 16)) === 0))) { goto B62; }
namespace\f80((namespace\__loadI6432U($l10)));
B62:
if ((($l14 === 0))) { goto B69; }
F1289::run(((((namespace\__loadI32($l2)) + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
goto B43;
B69:
F1289::run($l11);
goto B43;
B59:
$l13 = 0;
$t9 = namespace\__loadI64($l0 + 2432);
$l17 = $l3;
if ((!(($l17 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN)))) { goto B80; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B80:
$l16 = (F1297::run($l0, $l13, $l4, $l5));
if ((($l16 === $l13))) { goto B89; }
$l18 = (namespace\__loadI64($l0 + 2432));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B49; }
$l13 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B100; }
namespace\__store24($l12 + 8368, 0, $l18, $l13);
namespace\f579(($l12 + 8368) & 0xFFFFFFFF, $l18, $l18, 225951231);
$l13 = (namespace\__loadI32($l12 + 8368));
$l18 = (namespace\__loadI64($l12 + 8376));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l12 + 8384)), $l18, $l13);
B100:
namespace\__storeI32((($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
B89:
$l19 = (namespace\__loadI64($l10 + 8));
$l16 = ($l0 + 2496) & 0xFFFFFFFF;
F906::run(($l12 + 400) & 0xFFFFFFFF, $l16, $l3);
$l18 = (namespace\__loadI64($l12 + 416));
namespace\__storeI64($l12 + 1568, $l18);
$l20 = (namespace\__loadI64($l12 + 408));
namespace\__storeI64($l12 + 1560, $l20);
namespace\__storeI32($l12 + 1556, (namespace\__loadI32($l12 + 404)));
$l21 = (namespace\__loadI32($l12 + 400));
namespace\__storeI32($l12 + 1552, $l21);
$l13 = 0;
$t28 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B137; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B137:
$t32 = namespace\__loadI64($l0 + 736);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t32 ^ \PHP_INT_MIN)))) { goto B48; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l12 + 8368) & 0xFFFFFFFF, $l13, $l4);
F139::run(($l12 + 5216) & 0xFFFFFFFF, $l13);
F561::run(($l12 + 1984) & 0xFFFFFFFF, $l13, $l4);
$l22 = (namespace\__loadF64($l12 + 5232));
$l23 = (namespace\__loadF64($l12 + 5216));
$l24 = (namespace\__loadF64($l12 + 8384));
$l25 = (namespace\__loadF64($l12 + 8368));
F1555::run(($l12 + 384) & 0xFFFFFFFF, $l0, $l1, $l3, $l13, ($l12 + 8368) & 0xFFFFFFFF, ($l12 + 5216) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l12 + 1984) & 0xFFFFFFFF);
$l26 = $l22 + ($l23 + ($l25 + $l24));
$l27 = (namespace\__loadI328U((($l13 + 3059) & 0xFFFFFFFF)));
$l28 = (namespace\__loadF64($l12 + 392));
$l8 = (namespace\__loadF64($l12 + 384));
$l29 = (namespace\__loadI328U($l9));
if ((($l29 !== 1))) { goto B170; }
$l30 = 0.0;
$l31 = (namespace\__loadF64($l9 + 8)) - $l26;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B169; }
$l30 = $l31;
if ((($l31 != (0.0)))) { goto B169; }
$l30 = 0.0;
goto B169;
B170:
$l30 = -1.0;
if (((($l27 & 255) === 14))) { goto B169; }
namespace\f562(($l12 + 368) & 0xFFFFFFFF, ($l13 + 1496) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l12 + 368)) !== 1))) { goto B190; }
$t50 = namespace\__loadI328U((($l13 + 3061) & 0xFFFFFFFF));
$t51 = namespace\__loadI64($l12 + 376);
$t52 = F1254::run($t50, \unpack('e', \pack('q', $t51))[1], $l25, $l24, $l23, $l22);
$l30 = (F1161::run($l13, $t52, $l5, $l25, $l24, $l23, $l22));
goto B169;
B190:
$t54 = namespace\__loadF64($l12 + 8376);
$t55 = namespace\__loadF64($l12 + 8392);
$t56 = namespace\__loadF64($l12 + 5224);
$t57 = namespace\__loadF64($l12 + 5240);
F1556::run(($l12 + 352) & 0xFFFFFFFF, $l13, $l8, $t54, $t55, $t56, $t57);
if ((((namespace\__loadI64($l12 + 352)) === 0))) { goto B169; }
$t60 = F1618::run($l13, $l8, ($l12 + 8368) & 0xFFFFFFFF, ($l12 + 5216) & 0xFFFFFFFF);
$l30 = (F1161::run($l13, $t60, $l5, $l25, $l24, $l23, $l22));
B169:
if ((((namespace\__loadI328U($l13 + 3100)) !== 1))) { goto B214; }
$t64 = namespace\__loadF64($l13 + 2904);
$t65 = namespace\__loadF64($l13 + 2920);
$l32 = $t64 + ($l8 * (namespace\__fdiv($t65, (100.0))));
goto B213;
B214:
$l32 = (namespace\__loadF64($l13 + 2832));
B213:
$l33 = (namespace\__loadI32($l13 + 3028));
if ((($l33 > 1))) { goto B226; }
namespace\f562(($l12 + 336) & 0xFFFFFFFF, ($l13 + 2288) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l12 + 336)) === 0))) { goto B45; }
B226:
namespace\f562(($l12 + 320) & 0xFFFFFFFF, ($l13 + 2288) & 0xFFFFFFFF, $l8);
$l34 = 1;
if ((((namespace\__loadI64($l12 + 320)) !== 1))) { goto B240; }
$l35 = 1;
$l31 = (namespace\__loadF64($l12 + 328));
if (((((int)(($l31 > (1.0)))) === 0))) { goto B245; }
$l34 = namespace\__sat_u64((namespace\__fdiv(($l8 + $l32), ($l32 + $l31))));
$l35 = (((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN))) ? $l34 : 1;
B245:
if ((($l35 === 0))) { goto B253; }
if ((($l33 > 1))) { goto B238; }
B253:
if ((($l33 > 1))) { goto B239; }
$l34 = 1;
$l36 = $l35;
$l31 = $l8;
if ((((1 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B46; }
goto B44;
B240:
$l31 = $l8;
if ((($l33 <= 1))) { goto B44; }
B239:
$l36 = $l33;
goto B46;
B238:
$l36 = $l33;
if (((($l35 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B47; }
goto B46;
B50:
namespace\f45(112975615, 1);
namespace\__trap();
B49:
namespace\f48(112975615, 48);
namespace\__trap();
B48:
namespace\f48(1231175189, 11);
namespace\__trap();
B47:
$l36 = $l35;
if (((($l35 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B45; }
B46:
$l31 = 20.0;
$l37 = namespace\__fdiv(($l8 - ($l32 * (namespace\__u64tof(((\is_int($v64 = $l36 + -1) ? $v64 : namespace\__add64($l36, -1))))))), (namespace\__u64tof($l36)));
if ((($l37 < (20.0)))) { goto B294; }
if ((($l37 != $l37))) { goto B294; }
$l31 = 20.0;
if ((($l37 == (20.0)))) { goto B294; }
$l31 = $l37;
B294:
$l34 = $l36;
goto B44;
B45:
$l34 = 1;
$l31 = $l8;
B44:
F916::run(($l12 + 304) & 0xFFFFFFFF, $l0, $l3);
$l33 = (namespace\__loadI32($l0 + 4972));
$l35 = (namespace\__loadI648U($l12 + 304));
F917::run(($l12 + 288) & 0xFFFFFFFF, $l0, $l3);
$l38 = 1;
$l36 = (namespace\__loadI648U($l12 + 288));
$l39 = 1;
if (((($l27 & 255) === 1))) { goto B321; }
$l39 = 1;
if (((F956::run($l13)) & 1)) { goto B321; }
if (((namespace\__loadI328U($l13 + 3072)))) { goto B321; }
if (((namespace\__loadI328U($l13 + 3071)))) { goto B321; }
if (((($l27 & 255) === 17))) { goto B321; }
if (((namespace\__loadI328U($l13 + 3119)) & 1)) { goto B321; }
$l40 = (int)(($l18 < -6917529027641081856));
if ((((($l40) ? (((($l18 >> 56) & 255)) & 31) : $l20) !== 8))) { goto B339; }
if (((namespace\f21(($l40) ? (($l12 + 1552) & 0xFFFFFFFF) : $l21, 1052155, 8)))) { goto B339; }
$l39 = 1;
goto B321;
B339:
$l39 = 1;
if (((namespace\__loadI328U($l13 + 3111)))) { goto B321; }
if (((((namespace\__loadI328U($l13 + 3060)) & 6) === 2))) { goto B321; }
if (($l7 & 255)) { goto B321; }
$t106 = namespace\__loadI32($l0 + 4976);
$l39 = ((int)(((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) | (((int)((($l27 & 255) === 14))) | ((int)(($t106 === $l3))));
B321:
$l7 = 0;
$l41 = (namespace\__loadI64($l0 + 2648));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B362; }
$l42 = (namespace\__loadI32($l0 + 2640));
$l40 = (namespace\__loadI32((($l42 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
if ((($l40 === 4294967295))) { goto B362; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B374; }
$l38 = 0;
$l7 = ($l42 + ((($l40 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l7 + 8)) === 4294967295))) { goto B373; }
$l7 = 0;
goto B362;
B374:
namespace\f48(1231175189, 316);
namespace\__trap();
B373:
$l7 = (int)(((namespace\__loadI328U($l7 + 26)) === 2));
B362:
$l40 = ((int)(($l35 !== 0))) | ((int)(($l33 === $l3)));
if ((($l19 !== 0))) { goto B394; }
if ((($l34 !== 1))) { goto B394; }
if (((($l7 & ((int)(($l29 === 0)))) === 0))) { goto B394; }
if (($l40 | ((int)(($l36 !== 0))))) { goto B394; }
$l42 = 0;
if ((((namespace\__loadI328U($l13 + 3079)) > 1))) { goto B393; }
if ((((namespace\__loadF64($l13 + 2864)) != (0.0)))) { goto B393; }
if ((((namespace\__loadF64($l13 + 2992)) != (0.0)))) { goto B393; }
if ((((namespace\__loadF64($l13 + 2856)) != (0.0)))) { goto B393; }
if (((namespace\__loadI328U($l13 + 3125)))) { goto B393; }
if ((((namespace\__loadI64((($l13 + 2704) & 0xFFFFFFFF))) !== 0))) { goto B393; }
if (((namespace\__loadI328U($l13 + 3121)))) { goto B393; }
if (((namespace\__loadI328U($l13 + 3128)))) { goto B393; }
if (((namespace\__loadI328U($l13 + 3129)))) { goto B393; }
if (((namespace\__loadI328U($l13 + 3130)))) { goto B393; }
if ((((namespace\__loadI328U($l13 + 3122)) === 6))) { goto B393; }
if (((($l27 & 255) !== 18))) { goto B437; }
if (((namespace\__loadI328U($l13 + 3093)))) { goto B393; }
B437:
if (((namespace\__loadI328U($l13 + 3086)))) { goto B393; }
if (((namespace\__loadI328U($l13 + 3089)))) { goto B393; }
if (((namespace\__loadI32($l13 + 3032)))) { goto B393; }
$t151 = namespace\__loadI32($l0 + 4944);
if (((($t151 >= 0x80000000 ? $t151 - 0x100000000 : $t151) > namespace\__s32(4294967295)))) { goto B393; }
F597::run(($l12 + 272) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI648U($l12 + 272)) !== 0))) { goto B393; }
F597::run(($l12 + 256) & 0xFFFFFFFF, ($l0 + 2008) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI648U($l12 + 256)) !== 0))) { goto B393; }
F597::run(($l12 + 240) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI648U($l12 + 240)) !== 0))) { goto B393; }
$l7 = (int)(($l18 < -6917529027641081856));
$l35 = namespace\__add64((($l7) ? (((($l18 >> 56) & 255)) & 31) : $l20), -6);
if ((((2 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B468; }
$l7 = ($l7) ? (($l12 + 1552) & 0xFFFFFFFF) : $l21;
$t160 = ($l35 & 0xFFFFFFFF);
if ($t160 === 0) { goto B474; } elseif ($t160 === 1) { goto B476; } elseif ($t160 === 2) { goto B475; } else { goto B474; }
B476:
$t161 = namespace\__loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 1552) & 0xFFFFFFFF) : $l21) + 3) & 0xFFFFFFFF));
$t162 = namespace\__loadI6432U($l7);
$l35 = ($t161 << (32 & 63)) | $t162;
$l42 = ((int)(($l35 !== 8317138478814225764))) & ((int)(($l35 !== 8751164148549514611)));
goto B393;
B475:
if ((((namespace\__loadI64($l7)) !== 8387236756199926118))) { goto B468; }
goto B393;
B474:
$t165 = namespace\__loadI6432U(((((($l18 < -6917529027641081856)) ? (($l12 + 1552) & 0xFFFFFFFF) : $l21) + 2) & 0xFFFFFFFF));
$t166 = namespace\__loadI6432U($l7);
if ((((($t165 << (32 & 63)) | $t166) === 7957707110105773410))) { goto B393; }
B468:
$l42 = 1;
goto B393;
B394:
$l7 = 1;
$l42 = 0;
if (($l29)) { goto B392; }
B393:
namespace\f562(($l12 + 224) & 0xFFFFFFFF, ($l13 + 1496) & 0xFFFFFFFF, $l5);
$l7 = (int)(((namespace\__loadI64($l12 + 224)) !== 0));
B392:
$l33 = 1;
$l27 = 1;
if (($l39)) { goto B510; }
$l39 = (int)(($l18 < -6917529027641081856));
if ((((($l39) ? (((($l18 >> 56) & 255)) & 31) : $l20) !== 4))) { goto B513; }
$l27 = 1;
if ((((namespace\f21(($l39) ? (($l12 + 1552) & 0xFFFFFFFF) : $l21, 1055995, 4)) === 0))) { goto B510; }
B513:
$l27 = 0;
B510:
$l37 = (namespace\__loadF64($l12 + 8392));
$l43 = (namespace\__loadF64($l12 + 5240));
$l29 = (F151::run($l13));
if ((($l25 > (0.0)))) { goto B530; }
$l33 = $l27 | ((int)(($l23 > (0.0))));
B530:
$l39 = 1;
if ((($l24 > (0.0)))) { goto B536; }
$l39 = $l27 | ((int)(($l22 > (0.0))));
B536:
$l44 = (namespace\__loadI328U($l13 + 3079));
$l13 = 0;
$l45 = (int)(($l18 < -6917529027641081856));
if ((((($l45) ? (((($l18 >> 56) & 255)) & 31) : $l20) !== 2))) { goto B544; }
$t181 = namespace\f21(($l45) ? (($l12 + 1552) & 0xFFFFFFFF) : $l21, 1053771, 2);
$l13 = $l38 & ((int)(($t181 === 0)));
B544:
if ((($l18 < 1))) { goto B551; }
namespace\f64(($l12 + 1552) & 0xFFFFFFFF);
B551:
namespace\__storeI64($l12 + 1144, (namespace\__loadI64($l12 + 8392)));
namespace\__storeI64($l12 + 1136, (namespace\__loadI64($l12 + 8384)));
namespace\__storeI64($l12 + 1128, (namespace\__loadI64($l12 + 8376)));
namespace\__storeI64($l12 + 1120, (namespace\__loadI64($l12 + 8368)));
namespace\__storeI64($l12 + 1152, (namespace\__loadI64($l12 + 5216)));
namespace\__storeI64($l12 + 1160, (namespace\__loadI64($l12 + 5224)));
namespace\__storeI64($l12 + 1168, (namespace\__loadI64($l12 + 5232)));
namespace\__storeI64($l12 + 1176, (namespace\__loadI64($l12 + 5240)));
namespace\__storeI64($l12 + 1184, (namespace\__loadI64($l12 + 1984)));
namespace\__storeI64($l12 + 1192, (namespace\__loadI64($l12 + 1992)));
namespace\__storeI64($l12 + 1200, (namespace\__loadI64($l12 + 2000)));
namespace\__storeI64($l12 + 1208, (namespace\__loadI64($l12 + 2008)));
namespace\__storeF64($l12 + 1272, $l30);
namespace\__storeF64($l12 + 1264, $l26);
$l25 = $l23 + $l25;
namespace\__storeF64($l12 + 1256, $l25);
$l23 = $l43 + $l37;
namespace\__storeF64($l12 + 1248, $l23);
namespace\__storeF64($l12 + 1240, $l28);
namespace\__storeI328($l12 + 1312, $l7);
namespace\__storeI328($l12 + 1321, (int)(($l36 !== 0)));
namespace\__storeI328($l12 + 1319, $l42);
namespace\__storeI328($l12 + 1318, $l13);
namespace\__storeI328($l12 + 1316, $l39);
namespace\__storeI328($l12 + 1315, $l33);
namespace\__storeI328($l12 + 1314, $l27);
namespace\__storeI328($l12 + 1313, $l29 & 1);
namespace\__storeF64($l12 + 1304, $l32);
namespace\__storeI328($l12 + 1320, $l40);
namespace\__storeI64($l12 + 1224, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l12 + 1216, (namespace\__loadI64($l9)));
namespace\__storeI328($l12 + 1317, (int)((($l44 & 255) === 0)));
namespace\__storeI64($l12 + 1288, $l34);
namespace\__storeF64($l12 + 1296, $l31);
namespace\__storeF64($l12 + 1232, $l8);
$l31 = (((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN))) ? $l31 : $l8;
namespace\__storeF64($l12 + 1280, $l31);
F972::run(($l12 + 200) & 0xFFFFFFFF, $l16, $l3, $l6);
$l18 = (namespace\__loadI64($l12 + 216));
namespace\__storeI64($l12 + 1112, $l18);
namespace\__storeI64($l12 + 1104, (namespace\__loadI64($l12 + 208)));
namespace\__storeI64($l12 + 1096, (namespace\__loadI64($l12 + 200)));
if ((($l13 === 0))) { goto B615; }
if ((((namespace\__loadI64($l10 + 16)) === 0))) { goto B618; }
namespace\f80((namespace\__loadI6432U($l10)));
B618:
if ((($l14 === 0))) { goto B625; }
$t205 = namespace\__loadI32($l2);
F2172::run($l0, $l3, ($l12 + 1120) & 0xFFFFFFFF, $l5, ($l12 + 1096) & 0xFFFFFFFF, ((($t205 + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF);
if ((($l18 < 1))) { goto B43; }
namespace\f64(($l12 + 1096) & 0xFFFFFFFF);
goto B43;
B625:
F2172::run($l0, $l3, ($l12 + 1120) & 0xFFFFFFFF, $l5, ($l12 + 1096) & 0xFFFFFFFF, $l11);
if ((($l18 < 1))) { goto B43; }
namespace\f64(($l12 + 1096) & 0xFFFFFFFF);
goto B43;
B615:
$l6 = 0;
$t208 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t208 ^ \PHP_INT_MIN)))) { goto B642; }
$l6 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B642:
$l20 = $l6;
$l29 = 4294967295;
$l44 = (int)(($l14 === 0));
if ((($l44 === 0))) { goto B656; }
$l38 = 4294967295;
goto B655;
B656:
$t213 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t213 ^ \PHP_INT_MIN)))) { goto B654; }
$l38 = 4294967295;
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l13 + 3111)))) { goto B655; }
$l38 = 4294967295;
$l29 = 4294967295;
if (((((namespace\__loadI328U($l13 + 3060)) & 6) === 2))) { goto B674; }
$l29 = 4294967295;
$l9 = ((namespace\__loadI32($l2)) + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l9 + 4294967291) & 0xFFFFFFFF))))) { goto B674; }
$t223 = namespace\__loadI32((($l9 + 4294967232) & 0xFFFFFFFF));
F597::run(($l12 + 184) & 0xFFFFFFFF, ($l0 + 1880) & 0xFFFFFFFF, $t223);
$l14 = (namespace\__loadI64($l12 + 184));
if (((($l14 & 255) !== 1))) { goto B686; }
$l29 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B674;
B686:
$l29 = (namespace\__loadI32((($l9 + 4294967260) & 0xFFFFFFFF)));
B674:
if (((((namespace\__loadI328U($l13 + 3060)) & 6) === 2))) { goto B655; }
$l13 = ((namespace\__loadI32($l2)) + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l13 + 4294967290) & 0xFFFFFFFF))))) { goto B655; }
$t232 = namespace\__loadI32((($l13 + 4294967232) & 0xFFFFFFFF));
F597::run(($l12 + 168) & 0xFFFFFFFF, ($l0 + 2008) & 0xFFFFFFFF, $t232);
$l14 = (namespace\__loadI64($l12 + 168));
if (((($l14 & 255) !== 1))) { goto B707; }
$l38 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B655;
B707:
$l38 = (namespace\__loadI32((($l13 + 4294967264) & 0xFFFFFFFF)));
B655:
F1562::run(($l12 + 1088) & 0xFFFFFFFF, $l0, $l3, $l6, $l8, $l7, ($l7) ? $l30 : (0.0));
$t236 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t236 ^ \PHP_INT_MIN)))) { goto B653; }
$l46 = (namespace\__loadI32($l0 + 4944));
$l21 = (namespace\__loadI328U($l12 + 1088));
$l45 = 0;
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l13 + 3032));
if ((($l9 === 0))) { goto B727; }
if (((namespace\__loadI328U($l13 + 3136)))) { goto B734; }
if ((((namespace\__loadI328U($l13 + 3137)) !== 1))) { goto B727; }
if ((((namespace\__loadI328U($l13 + 3138)) !== 1))) { goto B727; }
B734:
namespace\__storeI32($l0 + 4944, $l9);
$l45 = 1;
B727:
$l47 = (namespace\__loadI32($l12 + 1092));
$l39 = 1;
if (((($l42 & ($l21 ^ 1)) !== 1))) { goto B652; }
if ((($l29 !== 4294967295))) { goto B652; }
if ((($l38 !== 4294967295))) { goto B652; }
if (($l44)) { goto B758; }
$t254 = namespace\__loadI32($l2);
if (((F2173::run($l0, $l1, $l3, ($l12 + 1120) & 0xFFFFFFFF, $l5, ($l12 + 1096) & 0xFFFFFFFF, ((($t254 + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294966856) & 0xFFFFFFFF)) & 1)) { goto B757; }
goto B652;
B758:
if (((((F2173::run($l0, $l1, $l3, ($l12 + 1120) & 0xFFFFFFFF, $l5, ($l12 + 1096) & 0xFFFFFFFF, $l11)) & 1) === 0))) { goto B652; }
B757:
if ((($l18 < 1))) { goto B771; }
namespace\f64(($l12 + 1096) & 0xFFFFFFFF);
B771:
if ((((namespace\__loadI64($l10 + 16)) === 0))) { goto B776; }
namespace\f80((namespace\__loadI6432U($l10)));
B776:
F1354::run($l0, $l47);
goto B43;
B654:
namespace\f48(112975615, 124);
namespace\__trap();
B653:
namespace\f48(112975615, 264);
namespace\__trap();
B652:
namespace\__zero24($l12 + 1064);
namespace\__storeI64($l12 + 1040, 0);
namespace\__storeI64($l12 + 1048, 0);
namespace\__storeI64($l12 + 1056, 0);
namespace\__storeF64($l12 + 1008, $l25);
namespace\__storeI64($l12 + 1016, (namespace\__loadI64($l10)));
namespace\__storeI64($l12 + 1024, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l12 + 1032, (namespace\__loadI64($l10 + 16)));
$l14 = (namespace\__loadI64($l0 + 4456));
$l36 = (namespace\__loadI64($l0 + 4480));
$l42 = 21;
if (((F536::run($l16, $l3, 1227064)) & 1)) { goto B811; }
$l48 = 1;
goto B810;
B811:
$l7 = (F1019::run($l16, $l3, 1226944)) & 1;
$l18 = (F2057::run($l16, $l3, 1227016));
if (((($l18 & 255) !== 1))) { goto B821; }
$l39 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B820;
B821:
$l39 = 1;
if ((($l7 === 0))) { goto B820; }
$l9 = (namespace\__loadI32($l0 + 2640));
$l13 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B835; }
$l13 = (namespace\__loadI32((($l9 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B835:
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 4294967295))) { goto B820; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B849; }
$l10 = ($l9 + ((($l13 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l10 + 26)) !== 1))) { goto B852; }
if (((((F536::run($l16, $l13, 1248728)) & 1) === 0))) { goto B852; }
$l13 = ($l39 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l39 >= 0x80000000 ? $l39 - 0x100000000 : $l39)))) { goto B844; }
$l39 = $l13;
B852:
$l13 = (namespace\__loadI32($l10 + 8));
continue 1;
B849:
break;
}
namespace\f48(112975615, 427);
namespace\__trap();
B844:
namespace\f45(112975615, 441);
namespace\__trap();
B820:
$l48 = ($l7) ? 4294967295 : 1;
F285::run(($l12 + 952) & 0xFFFFFFFF, $l16, $l3, 1247072);
if ((((namespace\__loadI328U($l12 + 952)) === 0))) { goto B810; }
namespace\__storeI64($l12 + 1000, (namespace\__loadI64($l12 + 976)));
namespace\__storeI64($l12 + 992, (namespace\__loadI64($l12 + 968)));
namespace\__storeI64($l12 + 984, (namespace\__loadI64($l12 + 960)));
namespace\f65(($l12 + 144) & 0xFFFFFFFF, ($l12 + 984) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l12 + 160));
$l35 = (namespace\__loadI64($l12 + 152));
$l10 = (namespace\__loadI32($l12 + 148));
$l13 = (namespace\__loadI32($l12 + 144));
if ((((namespace\__loadI64($l12 + 1000)) < 1))) { goto B897; }
namespace\f64(($l12 + 984) & 0xFFFFFFFF);
B897:
namespace\__storeI32($l12 + 932, $l10);
namespace\__storeI32($l12 + 928, $l13);
namespace\__storeI64($l12 + 944, $l18);
namespace\__storeI64($l12 + 936, $l35);
$l10 = (int)(($l18 < -6917529027641081856));
if ((((($l10) ? (((($l18 >> 56) & 255)) & 31) : $l35) !== 1))) { goto B912; }
$l13 = (namespace\__loadI328U((($l10) ? (($l12 + 928) & 0xFFFFFFFF) : $l13)));
if ((($l18 < 1))) { goto B918; }
namespace\f64(($l12 + 928) & 0xFFFFFFFF);
B918:
$l42 = 6;
$l13 = ($l13 + 4294967247) & 0xFFFFFFFF;
$t300 = ((($l13 << (5 & 31)) & 0xFFFFFFFF) | (($l13 & 248) >> (3 & 31))) & 255;
if ($t300 === 0) { goto B907; } elseif ($t300 === 1) { goto B911; } elseif ($t300 === 2) { goto B910; } elseif ($t300 === 3) { goto B908; } elseif ($t300 === 4) { goto B911; } elseif ($t300 === 5) { goto B911; } elseif ($t300 === 6) { goto B810; } elseif ($t300 === 7) { goto B909; } else { goto B911; }
B912:
if ((($l18 < 1))) { goto B810; }
namespace\f64(($l12 + 928) & 0xFFFFFFFF);
B911:
$l42 = 21;
goto B810;
B910:
$l42 = 7;
goto B810;
B909:
$l42 = 8;
goto B810;
B908:
$l42 = 9;
goto B810;
B907:
$l42 = 4;
B810:
$l11 = 0;
$l13 = (F536::run($l16, $l3, 1226896)) & 1;
if ((($l13 === 0))) { goto B947; }
$l11 = (F1019::run($l16, $l3, 1227040)) ^ 1;
B947:
$l49 = (F536::run($l16, $l3, 1239536));
if ((($l13 === 0))) { goto B958; }
$l7 = (namespace\__loadI32($l0 + 2640));
$l10 = 4294967295;
$l18 = (namespace\__loadI64($l0 + 2648));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B964; }
$l10 = (namespace\__loadI32((($l7 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B964:
$l9 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 4294967295))) { goto B976; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B974; }
$l13 = ($l7 + ((($l10 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l13 + 26)) !== 1))) { goto B983; }
$l9 = (($l9 === 4294967295)) ? $l10 : $l9;
if (((F536::run($l16, $l10, 1226920)) & 1)) { goto B975; }
B983:
$l10 = (namespace\__loadI32($l13 + 8));
continue 1;
}
B976:
F2174::run($l0, ($l12 + 1040) & 0xFFFFFFFF, $l1, $l6, $l11 ^ 1, ($l12 + 1096) & 0xFFFFFFFF);
$t318 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t318 ^ \PHP_INT_MIN)))) { goto B973; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1251::run(($l12 + 896) & 0xFFFFFFFF, $l1, $l13);
namespace\__storeI328($l12 + 895, 0);
$t321 = namespace\__loadF64($l12 + 896);
$t322 = namespace\__loadF64($l12 + 904);
$t323 = namespace\__loadF64($l12 + 912);
$t324 = namespace\__loadF64($l12 + 920);
F1252::run(($l12 + 1040) & 0xFFFFFFFF, $l1, 1226968, $l13, $l6, 0, ($l12 + 1096) & 0xFFFFFFFF, 0, 1, $t321, $t322, $t323, $t324, ($l12 + 895) & 0xFFFFFFFF);
goto B958;
B975:
if ((($l11 | ((int)(($l10 === $l9)))) & 1)) { goto B958; }
namespace\__zero24($l12 + 864);
F771::run($l0, $l1, $l10, $l31, $l30, ($l12 + 1096) & 0xFFFFFFFF, 0, 0.0, ($l12 + 864) & 0xFFFFFFFF);
$l35 = (namespace\__loadI64($l12 + 880));
$l41 = (namespace\__loadI64($l12 + 872));
$l18 = $l41;
$l9 = (namespace\__loadI32($l12 + 864));
$l13 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === 0))) { goto B1027; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 752) & 0xFFFFFFFF, $l13, 112);
$t330 = namespace\__loadF64($l12 + 752);
$t331 = namespace\__loadF64($l12 + 760);
F580::run($l0, ($l12 + 752) & 0xFFFFFFFF, $l23 - $t330, $l25 - $t331);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
$l13 = ($l13 + 112) & 0xFFFFFFFF;
$t332 = namespace\__loadF64($l12 + 776);
$l25 = $l25 + $t332;
namespace\f145(($l12 + 1064) & 0xFFFFFFFF, ($l12 + 752) & 0xFFFFFFFF);
continue 1;
}
B1027:
$l18 = (namespace\__loadI64(0 + 1299352));
$l50 = $l18 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l50 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1)))) | ($l18 & -4294967296));
namespace\__storeF64($l12 + 1008, $l25);
namespace\f150($l9, ($l9) ? ((($l35 === 0)) ? $l41 : 0) : $l41, $l35);
namespace\__storeI6432(0 + 1299352, $l18);
goto B957;
B974:
namespace\f48(112975615, 538);
namespace\__trap();
B973:
namespace\f48(112975615, 591);
namespace\__trap();
B958:
$l10 = 4294967295;
B957:
if (((((F536::run($l16, $l3, 1226920)) & 1) === 0))) { goto B1061; }
F286::run(($l12 + 128) & 0xFFFFFFFF, $l16, $l3);
$l18 = (namespace\__loadI64($l12 + 128));
if (((($l18 & 255) !== 1))) { goto B1061; }
$l9 = 0;
$l13 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((((F536::run($l16, $l13, 1226896)) & 1) === 0))) { goto B1071; }
$l9 = (F1019::run($l16, $l13, 1227040));
B1071:
if (((((F536::run($l16, $l13, 1226896)) & 1) === 0))) { goto B1061; }
F2174::run($l0, ($l12 + 1040) & 0xFFFFFFFF, $l1, $l6, $l9, ($l12 + 1096) & 0xFFFFFFFF);
B1061:
$t343 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t343 ^ \PHP_INT_MIN)))) { goto B1087; }
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l13 + 3059)) !== 18))) { goto B1084; }
if ((((namespace\__loadI328U($l13 + 3093)) !== 1))) { goto B1084; }
if (($l44)) { goto B1086; }
$l13 = ((namespace\__loadI32($l2)) + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (F2057::run($l16, $l3, 1239848));
if (((($l18 & 255) !== 1))) { goto B1104; }
$l6 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B1103;
B1104:
$l6 = (namespace\__loadI32((($l13 + 4294967244) & 0xFFFFFFFF)));
B1103:
$l9 = (namespace\__loadI328U((($l13 + 4294967279) & 0xFFFFFFFF)));
goto B1085;
B1087:
namespace\f48(112975615, 723);
namespace\__trap();
B1086:
$l18 = (F2057::run($l16, $l3, 1239848));
$l6 = ((($l18 & 255) === 0)) ? 1 : ((((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l9 = 21;
B1085:
$l13 = 0;
$t357 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t357 ^ \PHP_INT_MIN)))) { goto B1128; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1128:
$l18 = (namespace\__loadI64($l0 + 736));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1144; }
$l7 = (namespace\__loadI32($l0 + 728));
namespace\__copy($__bloodpdfEngineM, ($l12 + 5216) & 0xFFFFFFFF, ($l7 + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l12 + 5216) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l12 + 8368) & 0xFFFFFFFF, ($l12 + 5216) & 0xFFFFFFFF, 3152);
$l16 = (namespace\__loadI328U($l12 + 11460));
F597::run(($l12 + 112) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $l3);
$l20 = (namespace\__loadI64($l12 + 112));
$l13 = ((($l20 & 255) === 0)) ? $l13 : ((((($l20 >> 32) & 4294967295)) & 0xFFFFFFFF));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B1143; }
$l16 = ((($l9 & 255) !== 21)) ? (((($l16 & 255) === 4)) ? $l9 : $l16) : $l16;
namespace\__copy($__bloodpdfEngineM, ($l12 + 5216) & 0xFFFFFFFF, ($l7 + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l12 + 5216) & 0xFFFFFFFF);
$l9 = (namespace\__loadI328U($l12 + 8326));
if (($l9)) { goto B1165; }
if (($l16 & 255)) { goto B1165; }
namespace\f888(($l12 + 5216) & 0xFFFFFFFF);
namespace\f888(($l12 + 8368) & 0xFFFFFFFF);
goto B1084;
B1165:
$l51 = (namespace\__loadI328U($l12 + 11496));
$t371 = namespace\__loadI32($l12 + 7192);
$t372 = namespace\__loadI64($l12 + 7200);
$t373 = namespace\__loadI3216U($l12 + 8252);
$t374 = namespace\__loadI328U($l12 + 8289);
$l13 = (F1239::run($l1, $t371, $t372, $t373, $t374, 100.0));
$l7 = (namespace\__loadI32($l12 + 8268));
$l25 = (namespace\__loadF64($l12 + 8048));
$l32 = (F110::run($l1, $l13, $l25));
$l22 = (F111::run($l1, $l13, $l25));
$l24 = (F1240::run($l1, $l13, ($l12 + 5216) & 0xFFFFFFFF));
F1251::run(($l12 + 5184) & 0xFFFFFFFF, $l1, ($l12 + 8368) & 0xFFFFFFFF);
if (($l9)) { goto B1197; }
$l9 = ($l0 + 472) & 0xFFFFFFFF;
$l18 = (namespace\__loadI64($l12 + 10408));
$t383 = namespace\__loadI64($l12 + 10400);
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t383) === 0))) { goto B1201; }
$l52 = $l51 & 255;
F1383::run(($l12 + 5136) & 0xFFFFFFFF, $l0, $l1, ($l12 + 10392) & 0xFFFFFFFF, $l25, $l7, (int)(($l52 !== 0)), 0.0, 0.0, 1);
if ((((namespace\__loadI328U($l12 + 5136)) === 0))) { goto B1201; }
$l25 = (namespace\__loadF64($l12 + 5176));
$l32 = (namespace\__loadF64($l12 + 5168));
namespace\f888(($l12 + 8368) & 0xFFFFFFFF);
F864::run(($l12 + 1984) & 0xFFFFFFFF);
namespace\__storeI328($l12 + 5043, 3);
$l16 = (F134::run($l9, ($l12 + 1984) & 0xFFFFFFFF));
namespace\__storeF64($l12 + 1576, ($l52) ? (5.25) : (0.0));
namespace\__storeI64($l12 + 1568, 0);
namespace\__storeF64($l12 + 1560, ($l52) ? (0.0) : (5.25));
namespace\__storeI64($l12 + 1552, 0);
namespace\__fill($__bloodpdfEngineM, ((($l12 + 1552) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF, 0, 64);
$l9 = (F140::run(($l0 + 3024) & 0xFFFFFFFF, ($l12 + 1552) & 0xFFFFFFFF));
namespace\__storeI64($l12 + 1528, 0);
namespace\__storeI64($l12 + 1520, 0);
namespace\__storeF64($l12 + 1544, $l25);
namespace\__storeF64($l12 + 1536, $l32);
namespace\__storeI64($l12 + 1736, 0);
namespace\__storeI64($l12 + 1744, 0);
namespace\__storeI64($l12 + 1752, 0);
F141::run(($l12 + 1872) & 0xFFFFFFFF, 13, ($l12 + 1520) & 0xFFFFFFFF, $l16, $l9, 0, 0, ($l12 + 1736) & 0xFFFFFFFF);
$l18 = (F143::run(($l12 + 1872) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF));
$l20 = (namespace\__loadI64($l0 + 4360));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1142; }
$l9 = ($l12 + 5144) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l0 + 4352));
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B1245; }
namespace\__store24($l12 + 1448, 0, $l20, $l16);
namespace\f144(($l12 + 1448) & 0xFFFFFFFF, $l20, $l20, 2988330775);
$l16 = (namespace\__loadI32($l12 + 1448));
$l20 = (namespace\__loadI64($l12 + 1456));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l12 + 1464)), $l20, $l16);
B1245:
$l16 = ($l16 + (namespace\__mul32((($l18 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t400 = namespace\__loadI32($l16 + 240);
$t401 = namespace\__loadI64($l16 + 248);
$t402 = namespace\__loadI64($l16 + 256);
F300::run($t400, $t401, $t402);
namespace\__storeI64($l16 + 256, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l16 + 248, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l16 + 240, (namespace\__loadI64($l9)));
namespace\__storeI32($l12 + 1500, (namespace\__loadI32($l12 + 8268)));
namespace\__storeI64($l12 + 1448, (namespace\__loadI64($l12 + 7792)));
namespace\__storeI64($l12 + 1456, (namespace\__loadI64($l12 + 7800)));
namespace\__storeI64($l12 + 1464, (namespace\__loadI64($l12 + 7808)));
$l16 = (namespace\__loadI328U($l12 + 8302));
$l9 = (namespace\__loadI328U($l12 + 8306));
$l22 = (namespace\__loadF64($l12 + 8048));
$l26 = (namespace\__loadF64($l12 + 8064));
$l28 = (namespace\__loadF64($l12 + 8072));
$l7 = (namespace\__loadI3216U($l12 + 8342));
$l6 = (namespace\__loadI328U($l12 + 8281));
$l51 = (namespace\__loadI328U($l12 + 8295));
namespace\__storeI328($l12 + 1508, (namespace\__loadI328U($l12 + 8298)));
namespace\__storeI328($l12 + 1507, $l51);
namespace\__storeI328($l12 + 1504, $l6);
namespace\__storeI32($l12 + 1496, 0);
namespace\__storeI3216($l12 + 1505, $l7);
namespace\__storeF64($l12 + 1488, $l28);
namespace\__storeF64($l12 + 1480, $l26);
namespace\__storeF64($l12 + 1472, $l22);
namespace\__storeI328($l12 + 1510, 0);
namespace\__storeI328($l12 + 1512, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
namespace\__storeI328($l12 + 1511, (namespace\__loadI328U($l12 + 8294)));
namespace\__storeI328($l12 + 1509, (namespace\__loadI328U($l12 + 8305)));
namespace\f888(($l12 + 5216) & 0xFFFFFFFF);
$t421 = namespace\__loadF64($l12 + 5184);
$t422 = namespace\__loadF64($l12 + 5192);
$t423 = namespace\__loadF64($l12 + 5200);
$t424 = namespace\__loadF64($l12 + 5208);
F1366::run(($l12 + 1040) & 0xFFFFFFFF, ($l12 + 1872) & 0xFFFFFFFF, $l25, ($l12 + 1448) & 0xFFFFFFFF, $l13, $l32 + (5.25), $l25, $l24, $t421, $t422, $t423, $t424, ($l12 + 1096) & 0xFFFFFFFF);
goto B1084;
B1201:
$l52 = $l16 & 255;
if ((((($l52 + 4294967295) & 0xFFFFFFFF) < 3))) { goto B1322; }
if ((($l52 !== 20))) { goto B1196; }
$l18 = (namespace\__loadI64($l12 + 10384));
namespace\__storeI64($l12 + 1688, $l18);
namespace\__storeI64($l12 + 1680, (namespace\__loadI64($l12 + 10376)));
namespace\__storeI64($l12 + 1672, (namespace\__loadI64($l12 + 10368)));
if ((($l18 > 0))) { goto B1336; }
if ((($l18 !== -5764607523034234880))) { goto B1335; }
B1336:
namespace\f115(($l12 + 1672) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l12 + 1688));
B1335:
namespace\f888(($l12 + 8368) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l12 + 1680));
goto B1195;
B1322:
$l6 = ((($l12 + 1352) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l26 = 1.0;
namespace\f888(($l12 + 8368) & 0xFFFFFFFF);
$l28 = \floor((($l32 * (1.3333333333333333)) + (0.5)));
$l32 = \floor(((namespace\__fdiv($l28, (3.0))) + (0.5)));
if ((($l32 < (1.0)))) { goto B1354; }
if ((($l32 != $l32))) { goto B1354; }
$l26 = $l32;
if ((($l32 != (1.0)))) { goto B1354; }
$l26 = 1.0;
B1354:
F864::run(($l12 + 1984) & 0xFFFFFFFF);
namespace\__storeI32($l12 + 5036, $l7);
namespace\__storeI328($l12 + 5043, 3);
namespace\__storeF64($l12 + 4816, $l25);
$l9 = (F134::run($l9, ($l12 + 1984) & 0xFFFFFFFF));
namespace\__storeI64($l12 + 1368, 0);
namespace\__storeI64($l12 + 1352, 0);
$l22 = $l25 + (0.75);
$l51 = $l51 & 255;
namespace\__storeF64($l12 + 1376, ($l51) ? $l22 : (0.0));
namespace\__storeF64($l12 + 1360, ($l51) ? (0.0) : $l22);
namespace\__fill($__bloodpdfEngineM, $l6, 0, 64);
$l6 = (F140::run(($l0 + 3024) & 0xFFFFFFFF, ($l12 + 1352) & 0xFFFFFFFF));
namespace\__storeI64($l12 + 1528, 0);
namespace\__storeI64($l12 + 1520, 0);
$l25 = $l26 * (0.75);
namespace\__storeF64($l12 + 1544, $l25);
namespace\__storeF64($l12 + 1536, $l25);
namespace\__storeI64($l12 + 1736, 0);
namespace\__storeI64($l12 + 1744, 0);
namespace\__storeI64($l12 + 1752, 0);
F141::run(($l12 + 1760) & 0xFFFFFFFF, 13, ($l12 + 1520) & 0xFFFFFFFF, $l9, $l6, 0, 0, ($l12 + 1736) & 0xFFFFFFFF);
$l18 = (F143::run(($l12 + 1760) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF));
$l20 = (namespace\__loadI64($l0 + 4360));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B1141; }
$l32 = $l25 * (0.5);
$l9 = (namespace\__loadI32($l0 + 4352));
$l6 = ($l18 & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 4368)) !== 0))) { goto B1400; }
namespace\__store24($l12 + 1448, 0, $l20, $l9);
namespace\f144(($l12 + 1448) & 0xFFFFFFFF, $l20, $l20, 2988330775);
$l9 = (namespace\__loadI32($l12 + 1448));
$l18 = (namespace\__loadI64($l12 + 1456));
namespace\__store24($l0 + 4352, (namespace\__loadI64($l12 + 1464)), $l18, $l9);
B1400:
F1397::run(((($l9 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 240) & 0xFFFFFFFF, $l16, $l32, $l32, $l32, $l25, $l7);
namespace\__storeI32($l12 + 1500, (namespace\__loadI32($l12 + 8268)));
namespace\__storeI64($l12 + 1448, (namespace\__loadI64($l12 + 7792)));
namespace\__storeI64($l12 + 1456, (namespace\__loadI64($l12 + 7800)));
namespace\__storeI64($l12 + 1464, (namespace\__loadI64($l12 + 7808)));
$l16 = (namespace\__loadI328U($l12 + 8302));
$l9 = (namespace\__loadI328U($l12 + 8306));
$l7 = (namespace\__loadI328U($l12 + 8305));
$l6 = (namespace\__loadI328U($l12 + 8294));
$l32 = (namespace\__loadF64($l12 + 8048));
$l26 = (namespace\__loadF64($l12 + 8064));
$l37 = (namespace\__loadF64($l12 + 8072));
$l51 = (namespace\__loadI328U($l12 + 8281));
$l52 = (namespace\__loadI3216U($l12 + 8342));
$l53 = (namespace\__loadI328U($l12 + 8295));
namespace\__storeI328($l12 + 1508, (namespace\__loadI328U($l12 + 8298)));
namespace\__storeI328($l12 + 1507, $l53);
namespace\__storeI3216($l12 + 1505, $l52);
namespace\__storeI328($l12 + 1504, $l51);
namespace\__storeI32($l12 + 1496, 0);
namespace\__storeF64($l12 + 1488, $l37);
namespace\__storeF64($l12 + 1480, $l26);
namespace\__storeF64($l12 + 1472, $l32);
namespace\__storeI328($l12 + 1511, $l6);
namespace\__storeI328($l12 + 1510, 0);
namespace\__storeI328($l12 + 1509, $l7);
namespace\__storeI328($l12 + 1512, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
namespace\f888(($l12 + 5216) & 0xFFFFFFFF);
$t463 = namespace\__loadF64($l12 + 5184);
$t464 = namespace\__loadF64($l12 + 5192);
$t465 = namespace\__loadF64($l12 + 5200);
$t466 = namespace\__loadF64($l12 + 5208);
F1366::run(($l12 + 1040) & 0xFFFFFFFF, ($l12 + 1760) & 0xFFFFFFFF, (\floor((($l28 * (0.45)) + (0.5)))) * (0.75), ($l12 + 1448) & 0xFFFFFFFF, $l13, $l22 + $l25, $l25, $l24, $t463, $t464, $t465, $t466, ($l12 + 1096) & 0xFFFFFFFF);
goto B1084;
B1197:
namespace\f888(($l12 + 8368) & 0xFFFFFFFF);
$l16 = ((namespace\__loadI32($l0 + 4924)) + 1) & 0xFFFFFFFF;
if ((($l16 === 0))) { goto B1140; }
$l35 = (namespace\__loadI64($l0 + 4552));
namespace\__storeI32($l12 + 2012, $l16);
namespace\__storeI32($l12 + 2008, $l6);
namespace\__store24($l12 + 1984, 0, 9, 1055535);
$l16 = ($l0 + 4544) & 0xFFFFFFFF;
F1747::run($l16, ($l12 + 1984) & 0xFFFFFFFF);
$t470 = namespace\__loadI32($l12 + 7384);
$l18 = (namespace\__loadI64($l12 + 7392));
F1261::run(($l12 + 64) & 0xFFFFFFFF, $l0, ($l12 + 5216) & 0xFFFFFFFF, (($l18 === 0)) ? 1299584 : $t470, $l18, $l3);
$l18 = (namespace\__loadI64($l12 + 80));
namespace\__storeI64($l12 + 1688, $l18);
$l20 = (namespace\__loadI64($l12 + 72));
namespace\__storeI64($l12 + 1680, $l20);
namespace\__storeI64($l12 + 1672, (namespace\__loadI64($l12 + 64)));
F1402::run($l16, $l35);
goto B1195;
B1196:
namespace\f888(($l12 + 8368) & 0xFFFFFFFF);
F1707::run(($l12 + 88) & 0xFFFFFFFF, $l16, $l6);
$l18 = (namespace\__loadI64($l12 + 104));
namespace\__storeI64($l12 + 1688, $l18);
$l20 = (namespace\__loadI64($l12 + 96));
namespace\__storeI64($l12 + 1680, $l20);
namespace\__storeI64($l12 + 1672, (namespace\__loadI64($l12 + 88)));
B1195:
namespace\__storeI64($l12 + 1536, (namespace\__loadI64($l12 + 1688)));
namespace\__storeI64($l12 + 1528, (namespace\__loadI64($l12 + 1680)));
namespace\__storeI64($l12 + 1520, (namespace\__loadI64($l12 + 1672)));
if (((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l20) !== 0))) { goto B1516; }
if ((((namespace\__loadI64($l12 + 1536)) < 1))) { goto B1519; }
namespace\f64(($l12 + 1520) & 0xFFFFFFFF);
B1519:
namespace\f888(($l12 + 5216) & 0xFFFFFFFF);
goto B1084;
B1516:
namespace\__storeI32($l12 + 2036, (namespace\__loadI32($l12 + 8268)));
namespace\__storeI64($l12 + 1984, (namespace\__loadI64($l12 + 7792)));
namespace\__storeI64($l12 + 1992, (namespace\__loadI64($l12 + 7800)));
namespace\__storeI64($l12 + 2000, (namespace\__loadI64($l12 + 7808)));
$l16 = (namespace\__loadI328U($l12 + 8302));
$l9 = (namespace\__loadI328U($l12 + 8306));
$l7 = (namespace\__loadI328U($l12 + 8305));
$l6 = (namespace\__loadI328U($l12 + 8294));
$l26 = (namespace\__loadF64($l12 + 8048));
$l28 = (namespace\__loadF64($l12 + 8064));
$l37 = (namespace\__loadF64($l12 + 8072));
$l51 = (namespace\__loadI328U($l12 + 8281));
$l52 = (namespace\__loadI3216U($l12 + 8342));
namespace\__storeI328($l12 + 2043, (namespace\__loadI328U($l12 + 8295)));
namespace\__storeI3216($l12 + 2041, $l52);
namespace\__storeI328($l12 + 2040, $l51);
namespace\__storeI32($l12 + 2032, 0);
namespace\__storeF64($l12 + 2024, $l37);
namespace\__storeF64($l12 + 2016, $l28);
namespace\__storeF64($l12 + 2008, $l26);
namespace\__storeI328($l12 + 2047, $l6);
namespace\__storeI328($l12 + 2046, 0);
namespace\__storeI328($l12 + 2045, $l7);
namespace\__storeI328($l12 + 2044, 0);
namespace\__storeI64($l12 + 1984, 0);
namespace\__storeI64($l12 + 1992, 0);
namespace\__storeI328($l12 + 2000, 0);
namespace\__storeI328($l12 + 2048, $l16 | (($l9 << (1 & 31)) & 0xFFFFFFFF));
if (((((namespace\f923(($l12 + 1672) & 0xFFFFFFFF, 1245176)) & 1) === 0))) { goto B1570; }
$l18 = (namespace\__loadI64($l12 + 1536));
$l20 = (($l18 >> 56) & 255);
$l35 = (namespace\__loadI64($l12 + 1528));
$l16 = (int)(($l18 < -6917529027641081856));
if ((!namespace\__ltu64(1, (($l16) ? ($l20 & 30) : $l35)))) { goto B1570; }
namespace\__storeI32($l12 + 1332, 0);
namespace\__storeI64($l12 + 1344, (($l18 === 0)) ? 0 : -5764607523034234880);
$t503 = namespace\__loadI32($l12 + 1520);
namespace\__storeI32($l12 + 1328, ($l16) ? (($l12 + 1520) & 0xFFFFFFFF) : $t503);
$l18 = ($l16) ? ($l20 & 31) : $l35;
namespace\__storeI64($l12 + 1336, $l18);
namespace\f574(($l12 + 40) & 0xFFFFFFFF, ($l12 + 1328) & 0xFFFFFFFF, 0, (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1)), 0, 2988330775);
$l20 = (namespace\__loadI64($l12 + 40));
namespace\__storeI64($l12 + 1736, $l20);
$l18 = (namespace\__loadI64($l12 + 56));
namespace\__storeI64($l12 + 1752, $l18);
$l35 = (namespace\__loadI64($l12 + 48));
namespace\__storeI64($l12 + 1744, $l35);
namespace\__storeI64($l12 + 1664, $l18);
namespace\__storeI64($l12 + 1648, $l20);
namespace\__storeI64($l12 + 1656, $l35);
if ((($l18 > 0))) { goto B1602; }
if ((($l18 !== -5764607523034234880))) { goto B1601; }
B1602:
namespace\f115(($l12 + 1648) & 0xFFFFFFFF);
B1601:
if ((($l18 < 1))) { goto B1610; }
namespace\f64(($l12 + 1736) & 0xFFFFFFFF);
B1610:
$l7 = 1;
if ((((namespace\__loadI64($l12 + 1536)) >= 1))) { goto B1137; }
goto B1136;
B1570:
$l18 = (namespace\__loadI64($l12 + 1688));
namespace\__storeI64($l12 + 1664, $l18);
namespace\__storeI64($l12 + 1656, (namespace\__loadI64($l12 + 1680)));
namespace\__storeI64($l12 + 1648, (namespace\__loadI64($l12 + 1672)));
if ((($l18 > 0))) { goto B1139; }
if ((($l18 === -5764607523034234880))) { goto B1139; }
goto B1138;
B1144:
namespace\f48(1494165387, 6);
namespace\__trap();
B1143:
namespace\f48(1494165387, 34);
namespace\__trap();
B1142:
namespace\f48(1494165387, 173);
namespace\__trap();
B1141:
namespace\f48(1494165387, 307);
namespace\__trap();
B1140:
namespace\f45(1494165387, 356);
namespace\__trap();
B1139:
namespace\f115(($l12 + 1648) & 0xFFFFFFFF);
B1138:
$l7 = 0;
if ((((namespace\__loadI64($l12 + 1536)) < 1))) { goto B1136; }
B1137:
namespace\f64(($l12 + 1520) & 0xFFFFFFFF);
B1136:
$l16 = ($l12 + 1456) & 0xFFFFFFFF;
$l22 = -$l22;
namespace\__storeI64($l12 + 1728, (namespace\__loadI64($l12 + 1664)));
namespace\__storeI64($l12 + 1720, (namespace\__loadI64($l12 + 1656)));
namespace\__storeI64($l12 + 1712, (namespace\__loadI64($l12 + 1648)));
$t522 = namespace\__loadF64($l12 + 8064);
$t523 = namespace\__loadI328U($l12 + 8342);
$t524 = namespace\__loadI328U($l12 + 8343);
$l26 = (F1334::run($l1, $l13, ($l12 + 1712) & 0xFFFFFFFF, $l25, $t522, $t523, $t524));
if (((((F1371::run($l1, $l13, ($l12 + 1712) & 0xFFFFFFFF)) & 1) === 0))) { goto B1672; }
$l9 = $l13;
goto B1671;
B1672:
F113::run(($l12 + 1696) & 0xFFFFFFFF, ($l12 + 1712) & 0xFFFFFFFF, 0);
$l9 = $l13;
$t528 = namespace\__loadI32($l12 + 7192);
$t529 = namespace\__loadI64($l12 + 7200);
$t530 = namespace\__loadI3216U($l12 + 8252);
$t531 = namespace\__loadI328U($l12 + 8289);
$t532 = namespace\__loadI32($l12 + 1696);
$l6 = (F1286::run($l1, $l13, $t528, $t529, $t530, $t531, $t532));
if ((($l6 === $l13))) { goto B1671; }
$t535 = namespace\__loadF64($l12 + 8064);
$t536 = namespace\__loadI328U($l12 + 8342);
$t537 = namespace\__loadI328U($l12 + 8343);
$l26 = (F1334::run($l1, $l6, ($l12 + 1712) & 0xFFFFFFFF, $l25, $t535, $t536, $t537));
$l9 = $l6;
B1671:
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l12 + 1728)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l12 + 1720)));
namespace\__storeI64($l16, (namespace\__loadI64($l12 + 1712)));
namespace\__storeI328($l12 + 1448, 0);
$l28 = (namespace\__loadF64($l12 + 5184));
$l37 = (namespace\__loadF64($l12 + 5192));
$l43 = (namespace\__loadF64($l12 + 5200));
$l54 = (namespace\__loadF64($l12 + 5208));
F1360::run(($l12 + 1040) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, ($l12 + 1984) & 0xFFFFFFFF, 4294967295, 4294967295, $l9, $l26, $l32, $l22, $l24, $l28, $l37, $l43, $l54, ($l12 + 1096) & 0xFFFFFFFF, 0, 0.0, 0.0);
if ((($l7 === 0))) { goto B1713; }
$t547 = namespace\__loadI32($l12 + 7192);
$t548 = namespace\__loadI64($l12 + 7200);
$t549 = namespace\__loadI3216U($l12 + 8252);
$t550 = namespace\__loadI328U($l12 + 8289);
$l13 = (F1286::run($l1, $l13, $t547, $t548, $t549, $t550, 32));
$t552 = namespace\__loadF64($l12 + 8064);
$t553 = namespace\__loadI328U($l12 + 8342);
$t554 = namespace\__loadI328U($l12 + 8343);
$l25 = (F1250::run($l1, $l13, 1245176, $l25, $t552, $t553, $t554));
$l26 = (namespace\__loadF64($l12 + 8072));
namespace\f888(($l12 + 5216) & 0xFFFFFFFF);
namespace\__storeI328($l12 + 1480, 1);
namespace\__store24($l12 + 1456, 0, 1, 1094853);
namespace\__storeI328($l12 + 1448, 1);
F1360::run(($l12 + 1040) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, ($l12 + 1984) & 0xFFFFFFFF, 4294967295, 4294967295, $l13, $l25 + $l26, $l32, $l22, $l24, $l28, $l37, $l43, $l54, ($l12 + 1096) & 0xFFFFFFFF, 0, 0.0, 0.0);
goto B1084;
B1713:
namespace\f888(($l12 + 5216) & 0xFFFFFFFF);
B1084:
$l24 = (namespace\__loadF64($l12 + 1208));
$l25 = (namespace\__loadF64($l12 + 1200));
$l32 = (namespace\__loadF64($l12 + 1192));
$l22 = (namespace\__loadF64($l12 + 1184));
F1277::run(($l12 + 24) & 0xFFFFFFFF, $l22);
namespace\__storeI64($l12 + 720, 0);
namespace\__storeI64($l12 + 728, 0);
namespace\__storeI328($l12 + 719, 0);
namespace\__storeF64($l12 + 744, (namespace\__loadF64($l12 + 32)));
namespace\__storeF64($l12 + 736, (namespace\__loadF64($l12 + 24)));
namespace\__storeI328($l12 + 718, (int)(((namespace\__loadI64($l12 + 1072)) !== 0)));
if ((($l40 === 0))) { goto B1759; }
F1260::run($l0, $l1, $l3, 1, ($l12 + 1096) & 0xFFFFFFFF, $l23, $l31, $l30, ($l12 + 1008) & 0xFFFFFFFF, ($l12 + 1040) & 0xFFFFFFFF, ($l12 + 1064) & 0xFFFFFFFF, ($l12 + 1016) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, ($l12 + 720) & 0xFFFFFFFF, ($l12 + 719) & 0xFFFFFFFF, ($l12 + 718) & 0xFFFFFFFF, $l33);
B1759:
$l16 = 4294967295;
$t565 = namespace\__loadI64($l0 + 2648);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t565 ^ \PHP_INT_MIN)))) { goto B1765; }
$l16 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B1765:
if ((($l44 === 0))) { goto B1776; }
$t570 = namespace\__loadI328U($l0 + 5007);
$t571 = namespace\__loadI32($l0 + 4948);
$l9 = ($t570 & ((int)(($t571 === 0)))) & ((int)(($l34 === 1)));
goto B1775;
B1776:
$l13 = 0;
$t572 = namespace\__loadI64($l0 + 2432);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t572 ^ \PHP_INT_MIN)))) { goto B1785; }
$l13 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1785:
$t576 = namespace\__loadI64($l0 + 736);
if (((($l13 ^ \PHP_INT_MIN) < ($t576 ^ \PHP_INT_MIN)))) { goto B1793; }
namespace\f48(112975615, 857);
namespace\__trap();
B1793:
$l9 = 0;
$l1 = ((namespace\__loadI32($l2)) + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 4294967287) & 0xFFFFFFFF))) === 0))) { goto B1775; }
if ((((namespace\__loadI64((($l1 + 4294966912) & 0xFFFFFFFF))) !== 0))) { goto B1775; }
if ((($l34 !== 1))) { goto B1775; }
$l9 = 0;
$l13 = ((namespace\__loadI32($l0 + 728)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l13 + 3060)))) { goto B1774; }
if (((namespace\__loadI328U((($l13 + 1512) & 0xFFFFFFFF))))) { goto B1774; }
if (((((int)(((namespace\f245(($l13 + 1568) & 0xFFFFFFFF, -1.0)) <= (0.0)))) === 0))) { goto B1774; }
if ((((namespace\__loadI328U($l13 + 3108)) === 2))) { goto B1774; }
if (((namespace\__loadI328U($l13 + 3062)))) { goto B1774; }
if (((F164::run($l13)) & 1)) { goto B1774; }
if (((((int)(((namespace\__loadF64($l13 + 2816)) >= (0.999)))) === 0))) { goto B1774; }
if ((((namespace\__loadI64((($l13 + 1960) & 0xFFFFFFFF))) !== 0))) { goto B1774; }
$l9 = (int)(((namespace\__loadI328U($l13 + 3068)) === 0));
goto B1774;
B1775:
if ((((1 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B1773; }
B1774:
$l8 = 0.0;
if (($l44 | $l27)) { goto B1773; }
$l8 = (namespace\__loadF64((((((namespace\__loadI32($l2)) + ((($l15 * 760) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967176) & 0xFFFFFFFF)));
B1773:
F1277::run(($l12 + 8) & 0xFFFFFFFF, $l25);
namespace\__storeI64($l12 + 424, (namespace\__loadI64($l12 + 1096)));
namespace\__storeI64($l12 + 432, (namespace\__loadI64($l12 + 1104)));
namespace\__storeI64($l12 + 440, (namespace\__loadI64($l12 + 1112)));
$l23 = (namespace\__loadF64($l12 + 8));
$l31 = (namespace\__loadF64($l12 + 16));
namespace\__copy($__bloodpdfEngineM, ($l12 + 448) & 0xFFFFFFFF, ($l12 + 1120) & 0xFFFFFFFF, 208);
$l1 = (namespace\__loadI328U($l12 + 718));
$l7 = (namespace\__loadI328U($l12 + 719));
$l30 = (namespace\__loadF64($l12 + 1008));
namespace\__copy($__bloodpdfEngineM, ((($l12 + 448) & 0xFFFFFFFF) + 208) & 0xFFFFFFFF, ($l0 + 4152) & 0xFFFFFFFF, 56);
$l13 = (namespace\f69($l2, 760, 225951231));
namespace\__copy($__bloodpdfEngineM, $l13, ($l12 + 448) & 0xFFFFFFFF, 264);
namespace\__storeF64($l13 + 288, $l24);
namespace\__storeF64($l13 + 280, $l25);
namespace\__storeF64($l13 + 272, $l32);
namespace\__storeF64($l13 + 264, $l22);
namespace\__storeI64($l13 + 296, (namespace\__loadI64($l12 + 424)));
namespace\__storeI64($l13 + 304, (namespace\__loadI64($l12 + 432)));
namespace\__storeI64($l13 + 312, (namespace\__loadI64($l12 + 440)));
namespace\__storeI64($l13 + 320, (namespace\__loadI64($l12 + 1064)));
namespace\__storeI64($l13 + 328, (namespace\__loadI64($l12 + 1072)));
namespace\__storeI64($l13 + 336, (namespace\__loadI64($l12 + 1080)));
namespace\__storeI64($l13 + 344, (namespace\__loadI64($l12 + 1040)));
namespace\__storeI64($l13 + 352, (namespace\__loadI64($l12 + 1048)));
namespace\__storeI64($l13 + 360, (namespace\__loadI64($l12 + 1056)));
namespace\__storeI64($l13 + 384, (namespace\__loadI64($l12 + 1032)));
namespace\__storeI64($l13 + 376, (namespace\__loadI64($l12 + 1024)));
namespace\__storeI64($l13 + 368, (namespace\__loadI64($l12 + 1016)));
namespace\__fill($__bloodpdfEngineM, ($l13 + 392) & 0xFFFFFFFF, 0, 96);
namespace\__storeF64($l13 + 512, $l31);
namespace\__storeF64($l13 + 504, $l23);
namespace\__storeI64($l13 + 536, 0);
namespace\__storeI64($l13 + 544, 0);
namespace\__storeI64($l13 + 552, 0);
namespace\__storeI64($l13 + 560, 0);
namespace\__storeI64($l13 + 600, $l36);
namespace\__storeI64($l13 + 592, $l14);
namespace\__storeI64($l13 + 584, $l19);
namespace\__storeF64($l13 + 576, $l5);
namespace\__storeF64($l13 + 568, $l4);
namespace\__storeI64($l13 + 496, (namespace\__loadI64($l12 + 744)));
namespace\__storeI64($l13 + 488, (namespace\__loadI64($l12 + 736)));
namespace\__storeI64($l13 + 520, (namespace\__loadI64($l12 + 720)));
namespace\__storeI64($l13 + 528, (namespace\__loadI64($l12 + 728)));
namespace\__storeI64($l13 + 624, 0);
namespace\__storeI64($l13 + 616, 0);
namespace\__storeI64($l13 + 608, 0);
namespace\__storeF64($l13 + 632, $l30);
namespace\__storeF64($l13 + 640, $l8);
namespace\__fill($__bloodpdfEngineM, ($l13 + 648) & 0xFFFFFFFF, 0, 48);
namespace\__storeI32($l13 + 738, 0);
namespace\__storeI328($l13 + 737, $l7);
namespace\__storeI328($l13 + 736, $l1);
namespace\__storeI32($l13 + 732, $l10);
namespace\__storeI32($l13 + 728, $l38);
namespace\__storeI32($l13 + 724, $l29);
namespace\__storeI32($l13 + 720, $l46);
namespace\__storeI32($l13 + 716, 0);
namespace\__storeI32($l13 + 712, $l16);
namespace\__storeI32($l13 + 708, $l39);
namespace\__storeI32($l13 + 704, $l48);
namespace\__storeI32($l13 + 700, $l47);
namespace\__storeI32($l13 + 696, $l3);
namespace\__storeI328($l13 + 742, 0);
namespace\__storeI328($l13 + 756, 0);
namespace\__storeI3216($l13 + 754, 0);
namespace\__storeI328($l13 + 753, $l45);
namespace\__storeI328($l13 + 752, 0);
namespace\__storeI328($l13 + 751, $l9);
namespace\__storeI328($l13 + 750, $l21);
namespace\__storeI32($l13 + 746, 0);
namespace\__storeI328($l13 + 745, $l49 & 1);
namespace\__storeI328($l13 + 744, $l11 & 1);
namespace\__storeI328($l13 + 743, $l42);
namespace\__storeI64($l0 + 4192, 0);
namespace\__storeI328($l0 + 4152, 0);
namespace\__storeI64($l0 + 4200, 0);
B43:
$__bloodpdfEngineG0 = ($l12 + 11520) & 0xFFFFFFFF;
}
}
