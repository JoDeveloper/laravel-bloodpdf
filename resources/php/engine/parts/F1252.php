<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1252 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0;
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
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 1552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$t0 = namespace\__loadI328U($l3 + 3077);
$l15 = ($l3 + 2336) & 0xFFFFFFFF;
F958::run(($l14 + 352) & 0xFFFFFFFF, $l2, $t0, $l15, $l13);
namespace\__storeI64($l14 + 832, (namespace\__loadI64($l14 + 368)));
namespace\__storeI64($l14 + 824, (namespace\__loadI64($l14 + 360)));
namespace\__storeI64($l14 + 816, (namespace\__loadI64($l14 + 352)));
$l16 = (namespace\__loadI64($l3 + 2704));
if ((($l16 === 0))) { goto B78; }
$l13 = (namespace\__loadI32($l3 + 2696));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B78; }
$l17 = (namespace\__loadI64((($l13 + 16) & 0xFFFFFFFF)));
$t9 = namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l17 < -6917529027641081856));
if ((((($l2) ? (((($l17 >> 56) & 255)) & 31) : $t9) !== 4))) { goto B90; }
$t11 = namespace\__loadI32($l13);
if (((namespace\f21(($l2) ? $l13 : $t11, 1060746, 4)))) { goto B90; }
if (((namespace\__loadI32((($l13 + 24) & 0xFFFFFFFF))))) { goto B89; }
B90:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l13 = ($l13 + 32) & 0xFFFFFFFF;
continue 1;
B89:
break;
}
if (((((namespace\f325(($l14 + 816) & 0xFFFFFFFF, 1233720)) & 1) === 0))) { goto B78; }
$l16 = (namespace\__loadI64($l14 + 832));
$t19 = namespace\__loadI64($l14 + 824);
$l13 = (int)(($l16 < -6917529027641081856));
$l17 = ($l13) ? (((($l16 >> 56) & 255)) & 31) : $t19;
namespace\f93(($l14 + 984) & 0xFFFFFFFF, $l17);
$t20 = namespace\__loadI32($l14 + 816);
$l2 = ($l13) ? (($l14 + 816) & 0xFFFFFFFF) : $t20;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B129; }
$l13 = ($l16 & 0xFFFFFFFF);
$l18 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
if ((!(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B126; }
$l19 = ($l2 + $l13) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l19 + 1) & 0xFFFFFFFF))) !== 47))) { goto B126; }
$l20 = (namespace\__loadI328U((($l2 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l19 = (namespace\__loadI328U($l19));
$t27 = ($l19 + 4294967247) & 0xFFFFFFFF;
if ($t27 === 0) { goto B142; } elseif ($t27 === 1) { goto B143; } elseif ($t27 === 2) { goto B144; } else { goto B143; }
B144:
if (((($l20 & 255) !== 52))) { goto B126; }
$l13 = 1048576;
$l18 = 2;
goto B127;
B143:
if ((($l19 !== 50))) { goto B126; }
if (((($l20 & 255) !== 51))) { goto B126; }
$l13 = 1049024;
$l18 = 3;
goto B127;
B142:
$l19 = (($l20 + 4294967246) & 0xFFFFFFFF) & 255;
if ((($l19 < 3))) { goto B128; }
goto B126;
B129:
F734::run(($l14 + 328) & 0xFFFFFFFF, ($l14 + 984) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l14 + 344));
$l17 = (namespace\__loadI64($l14 + 336));
$l13 = (namespace\__loadI32($l14 + 328));
if ((((namespace\__loadI64($l14 + 832)) < 1))) { goto B176; }
namespace\f64(($l14 + 816) & 0xFFFFFFFF);
B176:
namespace\__store24($l14 + 816, $l16, $l17, $l13);
goto B78;
B128:
$l18 = (namespace\__loadI64((($l19 << (3 & 31)) & 0xFFFFFFFF) + 1228688));
if ((($l18 === 0))) { goto B126; }
$l13 = (namespace\__loadI32((($l19 << (2 & 31)) & 0xFFFFFFFF) + 1228672));
B127:
namespace\f94(($l14 + 984) & 0xFFFFFFFF, $l13, $l18);
$l18 = 3;
goto B125;
B126:
$t40 = namespace\__loadI328U((($l2 + $l13) & 0xFFFFFFFF));
namespace\f95(($l14 + 984) & 0xFFFFFFFF, $t40);
$l18 = 1;
B125:
$l16 = (\is_int($v64 = $l16 + $l18) ? $v64 : namespace\__add64($l16, $l18));
continue 1;
}
B78:
$l13 = (namespace\__loadI328U($l3 + 3079));
if ((($l13 > 5))) { goto B209; }
$l21 = 1;
if ((((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 44) === 0))) { goto B209; }
F1367::run(($l14 + 304) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l13);
$l16 = (namespace\__loadI64($l14 + 320));
$l17 = (namespace\__loadI64($l14 + 312));
$l2 = (namespace\__loadI32($l14 + 308));
$l19 = (namespace\__loadI32($l14 + 304));
if ((((namespace\__loadI64($l14 + 832)) >= 1))) { goto B208; }
goto B207;
B209:
$t50 = namespace\__loadF64($l3 + 2872);
F1368::run(($l14 + 280) & 0xFFFFFFFF, ($l14 + 816) & 0xFFFFFFFF, $l13, $t50);
$l21 = 0;
$l16 = (namespace\__loadI64($l14 + 296));
$l17 = (namespace\__loadI64($l14 + 288));
$l2 = (namespace\__loadI32($l14 + 284));
$l19 = (namespace\__loadI32($l14 + 280));
if ((((namespace\__loadI64($l14 + 832)) < 1))) { goto B207; }
B208:
namespace\f64(($l14 + 816) & 0xFFFFFFFF);
B207:
namespace\__storeI32($l14 + 792, $l19);
namespace\__storeI32($l14 + 796, $l2);
namespace\__storeI64($l14 + 800, $l17);
namespace\__storeI64($l14 + 808, $l16);
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l17) !== 0))) { goto B253; }
if ((($l16 < 1))) { goto B252; }
namespace\f64(($l14 + 792) & 0xFFFFFFFF);
goto B252;
B253:
$l20 = (F1369::run($l1, $l3));
$l22 = (namespace\__loadF64($l3 + 2832));
$l23 = (F110::run($l1, $l20, $l22));
$l24 = (F111::run($l1, $l20, $l22));
$l25 = (F1240::run($l1, $l20, $l3));
$t64 = namespace\__loadI32($l3 + 1976);
$t65 = namespace\__loadI64((($l3 + 1984) & 0xFFFFFFFF));
$l26 = (namespace\__loadI3216U($l3 + 3036));
$l27 = (namespace\__loadI328U($l3 + 3073));
$l28 = (F1286::run($l1, $l20, $t64, $t65, $l26, $l27, 32));
$l29 = $l22;
$l30 = (namespace\__loadI328U($l3 + 3125));
if ((($l30 !== 2))) { goto B280; }
$l29 = 0.0;
if ((($l22 <= (0.0)))) { goto B280; }
$l29 = (\floor(((($l22 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
B280:
$l31 = (namespace\__loadF64($l3 + 2848));
$l32 = (namespace\__loadI328U($l3 + 3126));
$l33 = (namespace\__loadI328U($l3 + 3127));
$l34 = (F1250::run($l1, $l28, 1245176, $l29, $l31, $l32, $l33));
$l35 = (namespace\__loadF64($l3 + 2856));
F1241::run(($l14 + 720) & 0xFFFFFFFF, $l1, $l20, $l3);
if (((($l8 & 1) === 0))) { goto B301; }
namespace\__storeI64($l14 + 720, 0);
namespace\__storeI328($l14 + 780, 0);
namespace\__storeI64($l14 + 728, 0);
namespace\__storeI328($l14 + 736, 0);
B301:
$l2 = (int)(($l13 === 4));
namespace\__copy($__bloodpdfEngineM, ($l14 + 648) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, 72);
namespace\__storeF64($l14 + 672, $l29);
$l8 = (F149::run($l3)) & 1;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = $l7 & 1;
if ((($l40 === 0))) { goto B318; }
$t80 = namespace\f245(($l3 + 1784) & 0xFFFFFFFF, 0.0);
$t81 = namespace\__loadF64($l3 + 2768);
$t82 = namespace\__loadI328U((($l3 + 2780) & 0xFFFFFFFF));
$t83 = F976::run($t81, $t82);
$l37 = $t80 + $t83;
$t84 = namespace\f245(($l3 + 1736) & 0xFFFFFFFF, 0.0);
$t85 = namespace\__loadF64($l3 + 2736);
$t86 = namespace\__loadI328U((($l3 + 2748) & 0xFFFFFFFF));
$t87 = F976::run($t85, $t86);
$l38 = $t84 + $t87;
$t88 = namespace\f245(($l3 + 1712) & 0xFFFFFFFF, 0.0);
$t89 = namespace\__loadF64($l3 + 2720);
$t90 = namespace\__loadI328U((($l3 + 2732) & 0xFFFFFFFF));
$t91 = F976::run($t89, $t90);
$l36 = $t88 + $t91;
$t92 = namespace\f245(($l3 + 1760) & 0xFFFFFFFF, 0.0);
$t93 = namespace\__loadF64($l3 + 2752);
$t94 = namespace\__loadI328U((($l3 + 2764) & 0xFFFFFFFF));
$t95 = F976::run($t93, $t94);
$l39 = $t92 + $t95;
B318:
$l41 = ((($l14 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l19 = $l21 | $l2;
$l29 = -$l24;
$l42 = $l34 + $l35;
$l43 = ($l40) ? $l4 : 4294967295;
$l44 = ($l8) ? $l4 : 4294967295;
$l16 = (namespace\__loadI64($l14 + 808));
$t97 = namespace\__loadI64($l14 + 800);
$l17 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t97;
$l45 = $l7 & 1;
$l46 = ($l14 + 1176) & 0xFFFFFFFF;
$l47 = ($l14 + 1304) & 0xFFFFFFFF;
$l48 = ($l14 + 1272) & 0xFFFFFFFF;
$l49 = ((($l14 + 1008) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l50 = (($l14 + 1456) & 0xFFFFFFFF) | 4;
$l51 = ($l14 + 1152) & 0xFFFFFFFF;
$l52 = ((($l14 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l53 = ((($l14 + 1360) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l54 = (namespace\__loadI64($l0 + 8));
$l55 = (int)(($l13 === 5));
$l56 = ($l3 + 1984) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B384; }
$t100 = namespace\__loadI32($l14 + 792);
$l57 = (namespace\__loadI64($l14 + 808));
$l40 = (int)(($l57 < -6917529027641081856));
$l8 = ($l40) ? (($l14 + 792) & 0xFFFFFFFF) : $t100;
$l58 = ($l16 & 0xFFFFFFFF);
$l13 = ($l8 + $l58) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l13));
if (((($l19 & ((int)(($l2 === 10)))) === 0))) { goto B383; }
namespace\__storeI328($l14 + 1008, 4);
F1257::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l20, 0.0, $l23, $l29, $l25, $l6);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
B384:
if ((((namespace\__loadI64($l14 + 808)) < 1))) { goto B403; }
namespace\f64(($l14 + 792) & 0xFFFFFFFF);
B403:
$l16 = (namespace\__loadI64($l0 + 8));
$l18 = (namespace\__loadI64($l0 + 16));
if ((($l18 === 0))) { goto B382; }
$l13 = (namespace\__loadI32($l0));
$l17 = $l16;
goto B381;
B383:
if ((($l21 ^ 1) | ((int)(($l2 !== 9))))) { goto B420; }
$l24 = (namespace\__loadF64($l3 + 2872));
namespace\__storeI328($l14 + 1024, (namespace\__loadI328U($l3 + 3081)));
namespace\__storeF64($l14 + 1016, $l24);
namespace\__storeI328($l14 + 1008, 2);
F1360::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l43, $l44, $l28, 0.0, $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
B420:
if ((($l2 === 9))) { goto B372; }
if ((($l2 === 32))) { goto B372; }
$l59 = 1;
$l18 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = 0;
if ((!(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B371; }
$t116 = namespace\__loadI32($l14 + 792);
$t117 = namespace\__loadI64($l14 + 808);
$l2 = ($l18 & 0xFFFFFFFF);
$l13 = (namespace\__loadI328U(((((($t117 < -6917529027641081856)) ? (($l14 + 792) & 0xFFFFFFFF) : $t116) + $l2) & 0xFFFFFFFF)));
if ((($l13 === 9))) { goto B371; }
if ((($l13 === 32))) { goto B371; }
$l13 = namespace\__s8_32($l13 & 255);
if (($l19 & ((int)(($l13 === 10))))) { goto B371; }
if (((((F1370::run(($l14 + 792) & 0xFFFFFFFF, $l16, $l18)) & 1) === 0))) { goto B456; }
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l40 = 0;
goto B371;
B456:
if ((($l13 !== 63))) { goto B464; }
$l59 = 1;
$l40 = 0;
$l60 = 0;
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
if (((((F1348::run(($l14 + 792) & 0xFFFFFFFF, $l18)) & 1) === 0))) { continue 1; }
goto B369;
B464:
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < namespace\__s32(0)))) { goto B476; }
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
$l59 = 1;
continue 1;
B476:
F155::run(($l14 + 608) & 0xFFFFFFFF, ($l14 + 792) & 0xFFFFFFFF, $l18);
$l57 = (namespace\__loadI64($l14 + 616));
$l13 = (namespace\__loadI32($l14 + 608));
if ((($l13 === 173))) { goto B496; }
if ((($l13 === 8212))) { goto B495; }
if ((($l13 === 8288))) { goto B503; }
if ((($l13 !== 8203))) { goto B494; }
$l40 = 1;
goto B371;
B503:
$l57 = (\is_int($v64 = $l18 + $l57) ? $v64 : namespace\__add64($l18, $l57));
if (((($l57 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B491; }
$l59 = 0;
$l18 = $l57;
continue 1;
B496:
$l60 = 1;
if ((((namespace\__loadI328U($l3 + 3088)) !== 1))) { goto B370; }
$l57 = (\is_int($v64 = $l18 + $l57) ? $v64 : namespace\__add64($l18, $l57));
if (((($l57 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B490; }
$l59 = 1;
$l18 = $l57;
continue 1;
B495:
$l59 = 1;
if (((((F1349::run(($l14 + 792) & 0xFFFFFFFF, $l18, $l16)) & 1) === 0))) { goto B493; }
goto B373;
B494:
if ((((($l13 + 4294959085) & 0xFFFFFFFF) > 1))) { goto B492; }
B493:
$l57 = (\is_int($v64 = $l18 + $l57) ? $v64 : namespace\__add64($l18, $l57));
if (((($l57 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B489; }
$l59 = 1;
$l18 = $l57;
$l40 = 0;
$l60 = 0;
if (((((F1348::run(($l14 + 792) & 0xFFFFFFFF, $l57)) & 1) === 0))) { continue 1; }
goto B369;
B492:
$l8 = (namespace\__loadI328U($l3 + 3087));
if ((((($l13 + 4294963643) & 0xFFFFFFFF) < 4294967291))) { goto B552; }
if (($l8 & 1)) { goto B552; }
$l13 = 1;
if (((($l18 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B558; }
$l13 = 1;
$t148 = namespace\__loadI32($l14 + 792);
$l2 = (((((namespace\__loadI64($l14 + 808)) < -6917529027641081856)) ? (($l14 + 792) & 0xFFFFFFFF) : $t148) + $l2) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 4294967293) & 0xFFFFFFFF))) !== 224))) { goto B558; }
$l13 = 1;
if ((((namespace\__loadI328U((($l2 + 4294967294) & 0xFFFFFFFF))) !== 185))) { goto B558; }
$l13 = (int)(((namespace\__loadI328U((($l2 + 4294967295) & 0xFFFFFFFF))) !== 140));
B558:
if (((($l59 & (((int)((($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) & $l13)) === 0))) { goto B575; }
$l60 = 0;
$l59 = 1;
goto B369;
B575:
$l57 = (\is_int($v64 = $l18 + $l57) ? $v64 : namespace\__add64($l18, $l57));
if (((($l57 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B488; }
$l59 = 1;
$l18 = $l57;
continue 1;
B552:
if (($l8 & 1)) { goto B590; }
if (((F156::run($l13)) & 1)) { goto B589; }
goto B486;
B590:
if ((((($l13 + 4294955007) & 0xFFFFFFFF) < 2))) { goto B589; }
if ((($l13 !== 65292))) { goto B486; }
B589:
if (((($l59 ^ 4294967295) | ((int)(!(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))))) & 1)) { goto B603; }
$l59 = 1;
if (((((F159::run($l13)) & 1) === 0))) { goto B373; }
B603:
$l57 = (\is_int($v64 = $l18 + $l57) ? $v64 : namespace\__add64($l18, $l57));
if (((($l57 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B487; }
$l59 = 1;
$l18 = $l57;
if (((F157::run($l13)) & 1)) { continue 1; }
if ((!(($l57 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { continue 1; }
$t169 = namespace\__loadI32($l14 + 792);
$l13 = ((namespace\__loadI328U(((((((namespace\__loadI64($l14 + 808)) < -6917529027641081856)) ? (($l14 + 792) & 0xFFFFFFFF) : $t169) + (($l57 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967287) & 0xFFFFFFFF;
if ((($l13 > 23))) { goto B621; }
if ((((1 << ($l13 & 31)) & 0xFFFFFFFF) & 8388611)) { continue 1; }
B621:
F155::run(($l14 + 592) & 0xFFFFFFFF, ($l14 + 792) & 0xFFFFFFFF, $l18);
$l13 = (namespace\__loadI32($l14 + 592));
if ((($l13 === 8288))) { continue 1; }
$l59 = 1;
$l40 = 0;
$l60 = 0;
if (((F159::run($l13)) & 1)) { continue 1; }
goto B369;
B491:
namespace\f45(950921479, 562);
namespace\__trap();
B490:
namespace\f45(950921479, 588);
namespace\__trap();
B489:
namespace\f45(950921479, 620);
namespace\__trap();
B488:
namespace\f45(950921479, 702);
namespace\__trap();
B487:
namespace\f45(950921479, 750);
namespace\__trap();
B486:
$l57 = (\is_int($v64 = $l18 + $l57) ? $v64 : namespace\__add64($l18, $l57));
if (((($l57 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B659; }
$l59 = 1;
$l18 = $l57;
continue 1;
B659:
break;
}
namespace\f45(950921479, 808);
namespace\__trap();
B382:
if ((!(($l54 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B380; }
$l13 = (namespace\__loadI32($l0));
namespace\__store24($l14 + 1008, 0, $l16, $l13);
F1248::run(($l14 + 1008) & 0xFFFFFFFF, $l16, $l16, 1901842959);
$l13 = (namespace\__loadI32($l14 + 1008));
$l17 = (namespace\__loadI64($l14 + 1016));
$l18 = (namespace\__loadI64($l14 + 1024));
namespace\__store24($l0, $l18, $l17, $l13);
B381:
$l57 = (\is_int($v64 = $l16 - $l54) ? $v64 : namespace\__sub64($l16, $l54));
$l16 = ((($l16 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN))) ? 0 : $l57;
$l13 = ((((namespace\__mul32((($l54 & 0xFFFFFFFF)), 352)) + $l13) & 0xFFFFFFFF) + 316) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B695; }
namespace\__storeI32($l13, $l4);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l13 = ($l13 + 352) & 0xFFFFFFFF;
continue 1;
}
B695:
if (($l5)) { goto B379; }
$l16 = $l17;
goto B374;
B380:
if (($l5)) { goto B378; }
goto B375;
B379:
if (((((int)(($l18 === 0))) === 0))) { goto B377; }
$l16 = $l17;
B378:
if ((!(($l54 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B375; }
$l13 = (namespace\__loadI32($l0));
namespace\__store24($l14 + 1008, 0, $l16, $l13);
F1248::run(($l14 + 1008) & 0xFFFFFFFF, $l16, $l16, 1901842959);
$l13 = (namespace\__loadI32($l14 + 1008));
$l57 = (namespace\__loadI64($l14 + 1016));
$l18 = (namespace\__loadI64($l14 + 1024));
namespace\__store24($l0, $l18, $l57, $l13);
$l17 = $l16;
goto B376;
B377:
$l13 = (namespace\__loadI32($l0));
$l57 = $l17;
B376:
$l16 = (\is_int($v64 = $l17 - $l54) ? $v64 : namespace\__sub64($l17, $l54));
$l16 = ((($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
$l13 = ((((namespace\__mul32((($l54 & 0xFFFFFFFF)), 352)) + $l13) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l16 === 0))) === 0))) { goto B750; }
$l16 = $l57;
goto B374;
B750:
namespace\__storeI32($l13, $l5);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l13 = ($l13 + 352) & 0xFFFFFFFF;
continue 1;
}
B375:
$l18 = 0;
B374:
if (((($l7 & 1) === 0))) { goto B252; }
if ((!(($l54 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B252; }
$l13 = (namespace\__loadI32($l0));
$l2 = 0;
if ((($l18 !== 0))) { goto B771; }
namespace\__store24($l14 + 1008, 0, $l16, $l13);
F1248::run(($l14 + 1008) & 0xFFFFFFFF, $l16, $l16, 1901842959);
$l13 = (namespace\__loadI32($l14 + 1008));
$l16 = (namespace\__loadI64($l14 + 1016));
$l17 = (namespace\__loadI64($l14 + 1024));
namespace\__store24($l0, $l17, $l16, $l13);
$l2 = (int)(($l17 === 0));
B771:
namespace\__storeF64((($l13 + (namespace\__mul32((($l54 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 264, $l37);
$l17 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
if ((!(($l54 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B792; }
$l17 = (((namespace\__loadI328U((($l13 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF))) === 5)) ? ((\is_int($v64 = $l16 + -2) ? $v64 : namespace\__add64($l16, -2))) : $l17;
B792:
if ((($l2 === 0))) { goto B799; }
namespace\__store24($l14 + 1008, 0, $l16, $l13);
F1248::run(($l14 + 1008) & 0xFFFFFFFF, $l16, $l16, 1901842959);
$l13 = (namespace\__loadI32($l14 + 1008));
$l16 = (namespace\__loadI64($l14 + 1016));
namespace\__store24($l0, (namespace\__loadI64($l14 + 1024)), $l16, $l13);
B799:
namespace\__storeF64((($l13 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 272, $l38);
goto B252;
B373:
$l60 = 0;
goto B369;
B372:
if ((($l21 === 0))) { goto B826; }
if (($l55)) { goto B825; }
$l61 = (\is_int($v64 = $l17 - $l16) ? $v64 : namespace\__sub64($l17, $l16));
$l13 = ($l8 + $l58) & 0xFFFFFFFF;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 !== $l18))) { goto B836; }
$l18 = $l61;
$l61 = $l17;
goto B823;
B836:
if ((((namespace\__loadI328U($l13)) !== 32))) { goto B843; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
continue 1;
B843:
break;
}
$l61 = (\is_int($v64 = $l16 + $l18) ? $v64 : namespace\__add64($l16, $l18));
goto B823;
B826:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 !== $l16))) { goto B858; }
$l16 = $l17;
goto B824;
B858:
$l2 = (namespace\__loadI328U($l13));
if ((($l2 === 32))) { goto B864; }
if ((($l2 !== 9))) { goto B824; }
B864:
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B825:
$l61 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l18 = ((int)(($l2 === 32)));
goto B823;
B824:
namespace\__storeI328($l14 + 1040, 1);
namespace\__store24($l14 + 1016, 0, 1, 1094853);
namespace\__storeI328($l14 + 1008, 1);
F1360::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 648) & 0xFFFFFFFF, $l43, $l44, $l28, $l42, $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
continue 1;
B823:
namespace\__storeI32($l14 + 500, 0);
namespace\__storeI32($l14 + 496, $l8);
namespace\__storeI64($l14 + 512, (($l57 === 0)) ? 0 : -5764607523034234880);
$t217 = namespace\__loadI64($l14 + 800);
$l57 = ($l40) ? (((($l57 >> 56) & 255)) & 31) : $t217;
namespace\__storeI64($l14 + 504, $l57);
if (((($l61 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B896; }
if (((($l57 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B896; }
namespace\f574(($l14 + 256) & 0xFFFFFFFF, ($l14 + 496) & 0xFFFFFFFF, $l16, $l61, 0, 1901842959);
$l57 = (namespace\__loadI64($l14 + 256));
namespace\__storeI64($l14 + 624, $l57);
$l16 = (namespace\__loadI64($l14 + 272));
namespace\__storeI64($l14 + 640, $l16);
$l62 = (namespace\__loadI64($l14 + 264));
namespace\__storeI64($l14 + 632, $l62);
namespace\__storeI64($l14 + 488, $l16);
namespace\__storeI64($l14 + 472, $l57);
namespace\__storeI64($l14 + 480, $l62);
if ((($l16 > 0))) { goto B915; }
if ((($l16 !== -5764607523034234880))) { goto B914; }
B915:
namespace\f115(($l14 + 472) & 0xFFFFFFFF);
B914:
if ((($l16 < 1))) { goto B923; }
namespace\f64(($l14 + 624) & 0xFFFFFFFF);
B923:
namespace\__storeI64($l41 + 16, (namespace\__loadI64($l14 + 488)));
namespace\__storeI64($l41 + 8, (namespace\__loadI64($l14 + 480)));
namespace\__storeI64($l41, (namespace\__loadI64($l14 + 472)));
$l24 = (F1250::run($l1, $l28, ($l14 + 472) & 0xFFFFFFFF, $l22, $l31, $l32, $l33));
namespace\__storeI328($l14 + 1040, 0);
namespace\__storeI328($l14 + 1008, 1);
F1360::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l43, $l44, $l28, $l24 + ($l35 * (namespace\__u64tof($l18))), $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
$l16 = $l61;
continue 1;
B896:
namespace\f48(950921479, 370);
namespace\__trap();
B371:
$l60 = 0;
B370:
$l59 = 0;
B369:
if ((!(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B949; }
namespace\__storeI32($l14 + 452, 0);
$l57 = (namespace\__loadI64($l14 + 808));
namespace\__storeI64($l14 + 464, (($l57 === 0)) ? 0 : -5764607523034234880);
$t232 = namespace\__loadI32($l14 + 792);
$l13 = (int)(($l57 < -6917529027641081856));
namespace\__storeI32($l14 + 448, ($l13) ? (($l14 + 792) & 0xFFFFFFFF) : $t232);
$t233 = namespace\__loadI64($l14 + 800);
$l57 = ($l13) ? (((($l57 >> 56) & 255)) & 31) : $t233;
namespace\__storeI64($l14 + 456, $l57);
if (((($l57 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B967; }
namespace\f574(($l14 + 232) & 0xFFFFFFFF, ($l14 + 448) & 0xFFFFFFFF, $l16, $l18, 0, 1901842959);
$l57 = (namespace\__loadI64($l14 + 232));
namespace\__storeI64($l14 + 568, $l57);
$l16 = (namespace\__loadI64($l14 + 248));
namespace\__storeI64($l14 + 584, $l16);
$l61 = (namespace\__loadI64($l14 + 240));
namespace\__storeI64($l14 + 576, $l61);
namespace\__storeI64($l14 + 560, $l16);
namespace\__storeI64($l14 + 544, $l57);
namespace\__storeI64($l14 + 552, $l61);
if ((($l16 > 0))) { goto B984; }
if ((($l16 !== -5764607523034234880))) { goto B983; }
B984:
namespace\f115(($l14 + 544) & 0xFFFFFFFF);
B983:
if ((($l16 < 1))) { goto B992; }
namespace\f64(($l14 + 568) & 0xFFFFFFFF);
B992:
$l16 = (namespace\__loadI64($l14 + 544));
$l57 = (namespace\__loadI64($l14 + 552));
namespace\__storeI64($l14 + 976, (namespace\__loadI64($l14 + 560)));
namespace\__storeI64($l14 + 968, $l57);
namespace\__storeI64($l14 + 960, $l16);
if ((((namespace\__loadI328U($l3 + 3089)) !== 1))) { goto B963; }
if (((namespace\__loadI328U($l3 + 3088)))) { goto B963; }
namespace\f65(($l14 + 208) & 0xFFFFFFFF, $l15);
$l61 = (namespace\__loadI64($l14 + 224));
namespace\__storeI64($l14 + 1376, $l61);
namespace\__storeI64($l14 + 1368, (namespace\__loadI64($l14 + 216)));
namespace\__storeI64($l14 + 1360, (namespace\__loadI64($l14 + 208)));
F284::run(($l14 + 184) & 0xFFFFFFFF, ($l14 + 1360) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l14 + 200));
$l57 = (namespace\__loadI64($l14 + 192));
$l2 = (namespace\__loadI32($l14 + 188));
$l13 = (namespace\__loadI32($l14 + 184));
if ((($l61 < 1))) { goto B1028; }
namespace\f64(($l14 + 1360) & 0xFFFFFFFF);
B1028:
namespace\__storeI32($l14 + 1012, $l2);
namespace\__storeI32($l14 + 1008, $l13);
namespace\__storeI64($l14 + 1024, $l16);
namespace\__storeI64($l14 + 1016, $l57);
$l61 = (($l16 >> 56) & 255);
$l2 = (int)(($l16 < -6917529027641081856));
if ((namespace\__ltu64(1, (($l2) ? ($l61 & 30) : $l57)))) { goto B1037; }
if ((($l16 >= 1))) { goto B965; }
goto B963;
B1037:
if (((((namespace\f66(($l14 + 1008) & 0xFFFFFFFF, 1220992)) & 1) === 0))) { goto B966; }
if ((((($l2) ? ($l61 & 31) : $l57) !== 2))) { goto B1052; }
if ((($l16 >= 1))) { goto B1051; }
goto B1049;
B1052:
$l13 = (namespace\__loadI328U((((($l2) ? (($l14 + 1008) & 0xFFFFFFFF) : $l13) + 2) & 0xFFFFFFFF)));
if ((($l13 !== 45))) { goto B1050; }
if ((($l16 < 1))) { goto B1049; }
B1051:
namespace\f64(($l14 + 1008) & 0xFFFFFFFF);
goto B1049;
B1050:
if ((($l16 < 1))) { goto B1069; }
namespace\f64(($l14 + 1008) & 0xFFFFFFFF);
B1069:
if ((($l13 !== 95))) { goto B963; }
B1049:
$l16 = (namespace\__loadI64($l14 + 976));
$t268 = namespace\__loadI64($l14 + 968);
if ((namespace\__ltu64(((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t268), 5))) { goto B963; }
if (((((F1371::run($l1, $l20, ($l14 + 960) & 0xFFFFFFFF)) & 1) === 0))) { goto B963; }
$l62 = (namespace\__loadI64($l14 + 976));
$t273 = namespace\__loadI64($l14 + 968);
$l13 = (int)(($l62 < -6917529027641081856));
$l61 = ($l13) ? (((($l62 >> 56) & 255)) & 31) : $t273;
$l63 = 0;
$t274 = namespace\__loadI32($l14 + 960);
$l8 = ($l13) ? (($l14 + 960) & 0xFFFFFFFF) : $t274;
$l13 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 !== $l63))) { goto B1096; }
$l63 = $l61;
goto B964;
B1096:
if ((((((((namespace\__loadI328U($l13)) & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B964; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l63 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
continue 1;
}
B967:
namespace\f48(950921479, 830);
namespace\__trap();
B966:
if ((($l16 < 1))) { goto B963; }
B965:
namespace\f64(($l14 + 1008) & 0xFFFFFFFF);
goto B963;
B964:
$l13 = ((($l8 + (($l61 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l16 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l57 = $l16;
if ((!(($l63 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B963; }
$l16 = (\is_int($v64 = $l57 + -1) ? $v64 : namespace\__add64($l57, -1));
$l2 = (namespace\__loadI328U($l13));
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
if ((((((($l2 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { continue 1; }
break;
}
if ((namespace\__ltu64(((\is_int($v64 = $l57 - $l63) ? $v64 : namespace\__sub64($l57, $l63))), 5))) { goto B963; }
namespace\__storeI64($l14 + 872, $l61);
namespace\__storeI32($l14 + 868, 0);
namespace\__storeI32($l14 + 864, $l8);
namespace\__storeI64($l14 + 880, (($l62 === 0)) ? 0 : -5764607523034234880);
namespace\f574(($l14 + 160) & 0xFFFFFFFF, ($l14 + 864) & 0xFFFFFFFF, $l63, $l57, 0, 73452479);
$l57 = (namespace\__loadI64($l14 + 160));
namespace\__storeI64($l14 + 936, $l57);
$l16 = (namespace\__loadI64($l14 + 176));
namespace\__storeI64($l14 + 952, $l16);
$l61 = (namespace\__loadI64($l14 + 168));
namespace\__storeI64($l14 + 944, $l61);
namespace\__storeI64($l14 + 928, $l16);
namespace\__storeI64($l14 + 912, $l57);
namespace\__storeI64($l14 + 920, $l61);
if ((($l16 > 0))) { goto B1154; }
if ((($l16 !== -5764607523034234880))) { goto B1153; }
B1154:
namespace\f115(($l14 + 912) & 0xFFFFFFFF);
B1153:
if ((($l16 < 1))) { goto B1162; }
namespace\f64(($l14 + 936) & 0xFFFFFFFF);
B1162:
$l61 = 0;
namespace\__storeI64($l14 + 1008, 0);
namespace\__storeI64($l14 + 1016, 0);
namespace\__storeI64($l14 + 1024, 0);
$l64 = 1;
$l58 = 0;
$l65 = (namespace\__loadI64($l14 + 928));
$t290 = namespace\__loadI64($l14 + 920);
$l13 = (int)(($l65 < -6917529027641081856));
$l66 = ($l13) ? (((($l65 >> 56) & 255)) & 31) : $t290;
if (((($l66 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B1173; }
namespace\f93(($l14 + 1360) & 0xFFFFFFFF, (\is_int($v64 = $l66 + 2) ? $v64 : namespace\__add64($l66, 2)));
F1372::run(($l14 + 1360) & 0xFFFFFFFF, 46);
$t292 = namespace\__loadI32($l14 + 912);
$l2 = ($l13) ? (($l14 + 912) & 0xFFFFFFFF) : $t292;
$l16 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1189; }
$l13 = (namespace\__loadI328U($l2));
if (((((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B1195; }
$l8 = $l13 & 255;
if ((($l8 <= 96))) { goto B1188; }
if ((($l8 < 123))) { goto B1194; }
if (((((int)(((namespace\__loadI64($l14 + 1376)) === 0))) === 0))) { goto B1187; }
goto B1173;
B1195:
$l13 = $l13 | 32;
B1194:
F1372::run(($l14 + 1360) & 0xFFFFFFFF, $l13);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B1189:
F1372::run(($l14 + 1360) & 0xFFFFFFFF, 46);
$l57 = 1;
$l62 = (namespace\__loadI64($l14 + 1368));
$l67 = (namespace\f266((\is_int($v64 = $l62 + 1) ? $v64 : namespace\__add64($l62, 1)), 1, 949930561));
namespace\f93(($l14 + 1528) & 0xFFFFFFFF, 16);
namespace\f93(($l14 + 1504) & 0xFFFFFFFF, 17);
$l68 = ($l67 & 0xFFFFFFFF);
$l69 = (namespace\__loadI32($l14 + 1360));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((1288 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1186; }
$l13 = ((($l57 & 0xFFFFFFFF)) + 1086363) & 0xFFFFFFFF;
$l2 = $l13;
$l16 = $l57;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = 1289;
if ((($l16 === 1289))) { goto B1240; }
if ((((namespace\__loadI328U($l2)) !== 59))) { goto B1239; }
$l70 = $l16;
B1240:
namespace\__storeI64($l14 + 1512, 0);
namespace\__storeI64($l14 + 1536, 0);
F1372::run(($l14 + 1504) & 0xFFFFFFFF, 0);
$l16 = (\is_int($v64 = $l70 - $l57) ? $v64 : namespace\__sub64($l70, $l57));
$l16 = ((($l70 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1255; }
$l2 = (namespace\__loadI328U($l13));
$l8 = ($l2 + 4294967248) & 0xFFFFFFFF;
if (((($l8 & 255) < 10))) { goto B1261; }
F1372::run(($l14 + 1528) & 0xFFFFFFFF, $l2);
F1372::run(($l14 + 1504) & 0xFFFFFFFF, 0);
goto B1260;
B1261:
$l57 = (namespace\__loadI64($l14 + 1512));
$l61 = (\is_int($v64 = $l57 + -1) ? $v64 : namespace\__add64($l57, -1));
if (((($l57 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B1254; }
namespace\__storeI328((((namespace\__loadI32($l14 + 1504)) + (($l61 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
B1260:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
B1255:
$l61 = (namespace\__loadI64($l14 + 1536));
if ((!namespace\__ltu64(((\is_int($v64 = $l61 + -1) ? $v64 : namespace\__add64($l61, -1))), $l62))) { goto B1253; }
$l71 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
$l72 = (\is_int($v64 = $l62 - $l61) ? $v64 : namespace\__sub64($l62, $l61));
$l57 = 0;
$l73 = (namespace\__loadI32($l14 + 1504));
$l74 = (namespace\__loadI64($l14 + 1512));
$l75 = (namespace\__loadI32($l14 + 1528));
$l64 = $l68;
$l58 = $l69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l72 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1253; }
$l76 = (\is_int($v64 = $l57 + 1) ? $v64 : namespace\__add64($l57, 1));
$l16 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 !== $l16))) { goto B1310; }
$l13 = 0;
$l16 = $l71;
$l57 = $l74;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === 0))) { goto B1306; }
if ((($l57 === 0))) { goto B1307; }
$l2 = (namespace\__loadI328U((($l73 + $l13) & 0xFFFFFFFF)));
$l8 = ($l64 + $l13) & 0xFFFFFFFF;
$t323 = namespace\__loadI328U($l8);
if ((($l2 <= $t323))) { goto B1322; }
namespace\__storeI328($l8, $l2);
B1322:
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : namespace\__add64($l16, -1));
$l57 = (\is_int($v64 = $l57 + -1) ? $v64 : namespace\__add64($l57, -1));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
B1310:
if ((!namespace\__ltu64(((\is_int($v64 = $l57 + $l16) ? $v64 : namespace\__add64($l57, $l16))), $l62))) { goto B1337; }
$l2 = ($l75 + $l13) & 0xFFFFFFFF;
$l8 = ($l58 + $l13) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$t326 = namespace\__loadI328U($l8);
$t327 = namespace\__loadI328U($l2);
if ((($t326 !== $t327))) { goto B1306; }
continue 1;
B1337:
break;
}
namespace\f48(474965280, 178);
namespace\__trap();
B1307:
namespace\f48(474965280, 197);
namespace\__trap();
B1306:
$l64 = ($l64 + 1) & 0xFFFFFFFF;
$l58 = ($l58 + 1) & 0xFFFFFFFF;
$l57 = $l76;
continue 1;
}
B1254:
namespace\f45(474965280, 132);
namespace\__trap();
B1253:
$l57 = (\is_int($v64 = $l70 + 1) ? $v64 : namespace\__add64($l70, 1));
continue 2;
B1239:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
break;
}
B1188:
if ((((namespace\__loadI64($l14 + 1376)) === 0))) { goto B1173; }
B1187:
namespace\f80((namespace\__loadI6432U($l14 + 1360)));
goto B1173;
B1186:
if ((((namespace\__loadI64($l14 + 1520)) === 0))) { goto B1385; }
namespace\f80((namespace\__loadI6432U($l14 + 1504)));
B1385:
if ((((namespace\__loadI64($l14 + 1544)) === 0))) { goto B1392; }
namespace\f80((namespace\__loadI6432U($l14 + 1528)));
B1392:
if ((((namespace\__loadI64($l14 + 1376)) === 0))) { goto B1399; }
namespace\f80($l69);
B1399:
$l57 = (\is_int($v64 = $l66 + -4) ? $v64 : namespace\__add64($l66, -4));
$l13 = ($l68 + 3) & 0xFFFFFFFF;
$l61 = namespace\__add64(((((2 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? $l62 : 2), -2);
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l57 === $l16))) { goto B1410; }
if ((($l61 === $l16))) { goto B1409; }
if (((((namespace\__loadI328U($l13)) & 1) === 0))) { goto B1417; }
F836::run(($l14 + 1008) & 0xFFFFFFFF, (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2)));
B1417:
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
continue 1;
}
B1410:
namespace\f80($l67 & 4294967295);
$l64 = (int)(((namespace\__loadI64($l14 + 1024)) === 0));
$l61 = (namespace\__loadI64($l14 + 1016));
$l58 = (namespace\__loadI32($l14 + 1008));
goto B1173;
B1409:
namespace\f48(474965280, 242);
namespace\__trap();
B1173:
if ((($l65 < 1))) { goto B1440; }
namespace\f64(($l14 + 912) & 0xFFFFFFFF);
B1440:
if ((($l61 !== 0))) { goto B962; }
if (($l64)) { goto B963; }
namespace\f80($l58);
B963:
if ((($l30 === 0))) { goto B1454; }
F1373::run(($l14 + 88) & 0xFFFFFFFF, ($l14 + 960) & 0xFFFFFFFF, 1, $l15);
$l16 = (namespace\__loadI64($l14 + 104));
namespace\__storeI64($l14 + 904, $l16);
namespace\__storeI64($l14 + 896, (namespace\__loadI64($l14 + 96)));
namespace\__storeI64($l14 + 888, (namespace\__loadI64($l14 + 88)));
$l13 = (F1371::run($l1, $l20, ($l14 + 888) & 0xFFFFFFFF));
if ((($l16 < 1))) { goto B1467; }
namespace\f64(($l14 + 888) & 0xFFFFFFFF);
B1467:
if (($l13 & 1)) { goto B1453; }
B1454:
if (((((F1371::run($l1, $l20, ($l14 + 960) & 0xFFFFFFFF)) & 1) === 0))) { goto B1451; }
if ((($l30 === 0))) { goto B1452; }
B1453:
F1067::run(($l14 + 1528) & 0xFFFFFFFF, ($l14 + 960) & 0xFFFFFFFF);
$l73 = (namespace\__loadI32($l14 + 1528));
$l68 = ($l73 + 4) & 0xFFFFFFFF;
$l69 = (namespace\__loadI328U($l3 + 3125));
$l16 = 0;
$l57 = (namespace\__loadI64($l14 + 1536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l16 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1493; }
$l13 = ((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32((($l73 + $l13) & 0xFFFFFFFF)));
$l58 = (F1071::run($l2));
namespace\f70(($l14 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 2338211961);
$l61 = (namespace\__loadI64($l14 + 56));
$l8 = (namespace\__loadI32($l14 + 48));
namespace\__storeI32($l8, $l2);
namespace\__storeI32($l14 + 1508, 0);
namespace\__storeI64($l14 + 1520, $l61);
namespace\__storeI32($l14 + 1504, $l8);
$l75 = (int)((($l69 & 255) === 2));
$l64 = $l58 | $l75;
$l13 = ($l68 + $l13) & 0xFFFFFFFF;
namespace\__storeI64($l14 + 1512, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l57 !== $l16))) { goto B1516; }
$l16 = $l57;
goto B1492;
B1516:
$l8 = (namespace\__loadI32($l13));
$l2 = (F1071::run($l8));
if ((($l58 ^ $l2) & 1)) { goto B1492; }
if ((($l64 ^ ($l75 | $l2)) & 1)) { goto B1492; }
namespace\f128(($l14 + 1504) & 0xFFFFFFFF, $l8);
$l13 = ($l13 + 4) & 0xFFFFFFFF;
continue 1;
}
B1493:
if ((((namespace\__loadI64($l14 + 1544)) === 0))) { goto B1536; }
namespace\f80($l73);
B1536:
if ((((namespace\__loadI64($l14 + 976)) < 1))) { goto B949; }
namespace\f64(($l14 + 960) & 0xFFFFFFFF);
goto B949;
B1492:
$l2 = (namespace\__loadI32($l14 + 1504));
$t378 = namespace\__loadI64($l14 + 1512);
F1069::run(($l14 + 24) & 0xFFFFFFFF, $l2, $t378);
$l61 = (namespace\__loadI64($l14 + 40));
$l62 = (namespace\__loadI64($l14 + 32));
$l13 = (namespace\__loadI32($l14 + 24));
if ((((namespace\__loadI64($l14 + 1520)) === 0))) { goto B1558; }
namespace\f80($l2);
B1558:
namespace\__store24($l14 + 1480, $l61, $l62, $l13);
if (((($l58 & 1) === 0))) { goto B1569; }
$l61 = (namespace\__loadI64($l14 + 1496));
namespace\__storeI64($l14 + 1472, $l61);
namespace\__storeI64($l14 + 1464, (namespace\__loadI64($l14 + 1488)));
namespace\__storeI64($l14 + 1456, (namespace\__loadI64($l14 + 1480)));
if ((($l61 > 0))) { goto B1580; }
if ((($l61 !== -5764607523034234880))) { goto B1579; }
B1580:
namespace\f115(($l14 + 1456) & 0xFFFFFFFF);
B1579:
F1373::run($l14, ($l14 + 1480) & 0xFFFFFFFF, 1, $l15);
$l61 = (namespace\__loadI64($l14 + 16));
$l62 = (namespace\__loadI64($l14 + 8));
$l2 = (namespace\__loadI32($l14 + 4));
$l13 = (namespace\__loadI32($l14));
if ((((namespace\__loadI64($l14 + 1496)) < 1))) { goto B1568; }
namespace\f64(($l14 + 1480) & 0xFFFFFFFF);
goto B1568;
B1569:
namespace\__storeI64($l50, 0);
namespace\__storeI64($l50 + 8, 0);
$l2 = 0;
namespace\__storeI32($l50 + 16, 0);
namespace\__storeI32($l14 + 1456, 1098293);
B1568:
namespace\__storeI64($l14 + 1448, $l61);
namespace\__storeI64($l14 + 1440, $l62);
namespace\__storeI32($l14 + 1436, $l2);
namespace\__storeI32($l14 + 1432, $l13);
$l24 = (namespace\__loadF64($l3 + 2832));
$l34 = $l24;
if (((($l64 & 1) === 0))) { goto B1616; }
$l34 = 0.0;
if ((($l24 <= (0.0)))) { goto B1616; }
$l34 = (\floor(((($l24 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
B1616:
F1241::run(($l14 + 1360) & 0xFFFFFFFF, $l1, $l20, $l3);
namespace\__storeF64($l14 + 1384, $l34);
$l77 = (F110::run($l1, $l20, $l24));
$l78 = (F111::run($l1, $l20, $l24));
$l24 = (F1240::run($l1, $l20, $l3));
$t402 = namespace\__loadF64($l3 + 2848);
$t403 = namespace\__loadI328U($l3 + 3126);
$t404 = namespace\__loadI328U($l3 + 3127);
$l34 = (F1334::run($l1, $l20, ($l14 + 1432) & 0xFFFFFFFF, $l34, $t402, $t403, $t404));
namespace\__storeI64($l51 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l52 + 16, (namespace\__loadI64($l14 + 1448)));
namespace\__storeI64($l52 + 8, (namespace\__loadI64($l14 + 1440)));
namespace\__storeI64($l52, (namespace\__loadI64($l14 + 1432)));
namespace\__storeI64($l51, (namespace\__loadI64($l6)));
namespace\__storeI64($l51 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI328($l14 + 1008, 0);
$l78 = -$l78;
$l61 = (namespace\__loadI64($l14 + 1168));
if ((($l61 > 0))) { goto B1652; }
if ((($l61 !== -5764607523034234880))) { goto B1651; }
B1652:
namespace\f115($l51);
B1651:
namespace\__copy($__bloodpdfEngineM, $l49, ($l14 + 1360) & 0xFFFFFFFF, 72);
namespace\__storeI64($l48, 0);
namespace\__storeI64($l48 + 8, 0);
namespace\__storeI64($l47, 0);
namespace\__storeI64($l47 + 8, 0);
namespace\__storeI64($l46, (namespace\__loadI64($l14 + 1456)));
namespace\__storeI64($l46 + 8, (namespace\__loadI64($l14 + 1464)));
namespace\__storeI64($l46 + 16, (namespace\__loadI64($l14 + 1472)));
namespace\__storeF64($l14 + 1248, $l10);
namespace\__storeF64($l14 + 1240, $l9);
namespace\__storeI64($l14 + 1344, -1);
namespace\__storeI64($l14 + 1336, -4294967296);
namespace\__storeI32($l14 + 1332, $l20);
namespace\__storeI32($l14 + 1328, $l44);
namespace\__storeI32($l14 + 1324, 4294967295);
namespace\__storeI32($l14 + 1320, $l43);
namespace\__storeI328($l14 + 1352, $l45);
namespace\__storeF64($l14 + 1232, $l24);
namespace\__storeF64($l14 + 1224, $l24);
namespace\__storeF64($l14 + 1216, $l78);
namespace\__storeF64($l14 + 1208, $l77);
namespace\__storeF64($l14 + 1200, $l34);
namespace\__storeF64($l14 + 1296, $l39);
namespace\__storeF64($l14 + 1288, $l36);
namespace\__storeF64($l14 + 1256, $l11);
namespace\__storeF64($l14 + 1264, $l12);
namespace\__storeI328($l14 + 1353, 0);
F1242::run($l0, ($l14 + 1008) & 0xFFFFFFFF);
continue 1;
}
B1452:
$l24 = (F1334::run($l1, $l20, ($l14 + 960) & 0xFFFFFFFF, $l22, $l31, $l32, $l33));
namespace\__storeI64($l52 + 16, (namespace\__loadI64($l14 + 976)));
namespace\__storeI64($l52 + 8, (namespace\__loadI64($l14 + 968)));
namespace\__storeI64($l52, (namespace\__loadI64($l14 + 960)));
namespace\__storeI328($l14 + 1008, 0);
F1360::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l43, $l44, $l20, $l24, $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
goto B949;
B1451:
$l16 = (namespace\__loadI64($l14 + 976));
$t423 = namespace\__loadI64($l14 + 968);
$l61 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t423;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l57 = $l16;
if ((!(($l57 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B1716; }
F113::run(($l14 + 840) & 0xFFFFFFFF, ($l14 + 960) & 0xFFFFFFFF, $l57);
$l16 = (namespace\__loadI64($l14 + 848));
$l13 = (namespace\__loadI32($l14 + 840));
if ((((($l13 + 4294839301) & 0xFFFFFFFF) < 5))) { continue 1; }
if ((($l13 === 8419))) { continue 1; }
F1374::run(($l14 + 1528) & 0xFFFFFFFF, $l1, $l20, $l3, ($l14 + 960) & 0xFFFFFFFF, $l57);
namespace\__storeI32($l14 + 1460, 0);
$l16 = (namespace\__loadI64($l14 + 976));
namespace\__storeI64($l14 + 1472, (($l16 === 0)) ? 0 : -5764607523034234880);
$t430 = namespace\__loadI32($l14 + 960);
$l13 = (int)(($l16 < -6917529027641081856));
namespace\__storeI32($l14 + 1456, ($l13) ? (($l14 + 960) & 0xFFFFFFFF) : $t430);
$t431 = namespace\__loadI64($l14 + 968);
$l62 = ($l13) ? (((($l16 >> 56) & 255)) & 31) : $t431;
namespace\__storeI64($l14 + 1464, $l62);
$l16 = (namespace\__loadI64($l14 + 1536));
if (((($l16 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1740; }
if ((!(($l62 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1715; }
B1740:
namespace\f48(36726239, 406);
namespace\__trap();
B1716:
if ((((namespace\__loadI64($l14 + 976)) < 1))) { goto B949; }
namespace\f64(($l14 + 960) & 0xFFFFFFFF);
goto B949;
B1715:
$l2 = (namespace\__loadI3216U($l14 + 1544));
$l13 = (namespace\__loadI32($l14 + 1528));
namespace\f574(($l14 + 64) & 0xFFFFFFFF, ($l14 + 1456) & 0xFFFFFFFF, $l57, $l16, 0, 73452479);
$l62 = (namespace\__loadI64($l14 + 64));
namespace\__storeI64($l14 + 1504, $l62);
$l57 = (namespace\__loadI64($l14 + 80));
namespace\__storeI64($l14 + 1520, $l57);
$l63 = (namespace\__loadI64($l14 + 72));
namespace\__storeI64($l14 + 1512, $l63);
namespace\__storeI64($l14 + 1448, $l57);
namespace\__storeI64($l14 + 1432, $l62);
namespace\__storeI64($l14 + 1440, $l63);
if ((($l57 > 0))) { goto B1775; }
if ((($l57 !== -5764607523034234880))) { goto B1774; }
B1775:
namespace\f115(($l14 + 1432) & 0xFFFFFFFF);
B1774:
if ((($l57 < 1))) { goto B1783; }
namespace\f64(($l14 + 1504) & 0xFFFFFFFF);
B1783:
namespace\__storeI64($l14 + 1496, (namespace\__loadI64($l14 + 1448)));
namespace\__storeI64($l14 + 1488, (namespace\__loadI64($l14 + 1440)));
namespace\__storeI64($l14 + 1480, (namespace\__loadI64($l14 + 1432)));
$l34 = $l29;
$l77 = $l23;
$l78 = $l25;
if ((((namespace\__loadI328U($l3 + 3075)) !== 1))) { goto B1797; }
$l34 = $l29;
$l77 = $l23;
$l78 = $l25;
if ((($l13 === $l20))) { goto B1797; }
$l77 = (F110::run($l1, $l13, $l22));
$t452 = F111::run($l1, $l13, $l22);
$l34 = -$t452;
$l78 = (F1339::run($l1, $l13, $l22));
B1797:
namespace\__copy($__bloodpdfEngineM, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, 72);
namespace\__storeI3216($l14 + 1056, $l2);
if ((($l13 === $l20))) { goto B1815; }
namespace\__storeI328($l14 + 1070, (F1375::run($l1, $l13, $l26)) & 1);
$l24 = 32767.0;
$t456 = namespace\__loadF64($l3 + 2976);
$l79 = (F291::run((F1347::run($l1, $l13, $l27, $t456)) * (2000.0)));
if ((($l79 > (32767.0)))) { goto B1821; }
if ((($l79 != $l79))) { goto B1821; }
if ((($l79 == (32767.0)))) { goto B1821; }
$l24 = -32767.0;
if ((($l79 < (-32767.0)))) { goto B1821; }
$l24 = $l79;
if ((($l79 != (-32767.0)))) { goto B1821; }
$l24 = -32767.0;
B1821:
namespace\__storeI3216($l14 + 1058, (($l24 != $l24)) ? 0 : ((($l24 > (32767.0))) ? 32767 : ((($l24 >= (-32768.0))) ? (namespace\__sat_s32($l24)) : 4294934528)));
B1815:
if (((($l2 & 65535) === 0))) { goto B1843; }
$l24 = (F118::run($l1, $l13, $l2, $l22, $l31));
goto B1842;
B1843:
$l24 = (F1334::run($l1, $l13, ($l14 + 1480) & 0xFFFFFFFF, $l22, $l31, $l32, $l33));
B1842:
namespace\__storeI64($l53 + 16, (namespace\__loadI64($l14 + 1496)));
namespace\__storeI64($l53 + 8, (namespace\__loadI64($l14 + 1488)));
namespace\__storeI64($l53, (namespace\__loadI64($l14 + 1480)));
namespace\__storeI328($l14 + 1360, 0);
F1360::run($l0, ($l14 + 1360) & 0xFFFFFFFF, ($l14 + 1008) & 0xFFFFFFFF, $l43, $l44, $l13, $l24, $l77, $l34, $l78, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
continue 1;
}
B962:
$l62 = 0;
$t470 = namespace\__loadI32($l3 + 1976);
$t471 = namespace\__loadI64($l56);
$l2 = (F1286::run($l1, $l20, $t470, $t471, $l26, $l27, 45));
$l13 = (F1342::run($l1, $l2, 8208));
namespace\__storeI64($l14 + 1376, 0);
namespace\__storeI32($l14 + 1364, 0);
$l13 = $l13 & 1;
namespace\__storeI64($l14 + 1368, ($l13) ? 3 : 1);
namespace\__storeI32($l14 + 1360, ($l13) ? 1049185 : 1089550);
$l24 = (F1250::run($l1, $l2, ($l14 + 1360) & 0xFFFFFFFF, $l22, $l31, $l32, $l33));
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l70 = (namespace\__loadI64($l14 + 976));
$l72 = ((($l70 >> 56) & 255)) & 31;
$l71 = (namespace\__loadI64($l14 + 968));
$l8 = (int)(($l70 < -6917529027641081856));
$l76 = ($l8) ? $l72 : $l71;
$l13 = ($l58 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l16))) { goto B1893; }
$t478 = namespace\__loadI64($l13);
$l57 = (\is_int($v64 = $l63 + $t478) ? $v64 : namespace\__add64($l63, $t478));
if ((!(($l57 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1892; }
namespace\f45(36726239, 169);
namespace\__trap();
B1893:
if (($l64)) { goto B1903; }
namespace\f80($l58);
$l70 = (namespace\__loadI64($l14 + 976));
$l72 = ((($l70 >> 56) & 255)) & 31;
$l71 = (namespace\__loadI64($l14 + 968));
B1903:
$l13 = (int)(($l70 < -6917529027641081856));
$l16 = ($l13) ? $l72 : $l71;
if ((!(($l62 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1889; }
namespace\__storeI64($l14 + 848, $l16);
namespace\__storeI32($l14 + 844, 0);
namespace\__storeI64($l14 + 856, (($l70 === 0)) ? 0 : -5764607523034234880);
$t484 = namespace\__loadI32($l14 + 960);
namespace\__storeI32($l14 + 840, ($l13) ? (($l14 + 960) & 0xFFFFFFFF) : $t484);
namespace\f574(($l14 + 112) & 0xFFFFFFFF, ($l14 + 840) & 0xFFFFFFFF, $l62, $l16, 0, 73452479);
$l57 = (namespace\__loadI64($l14 + 112));
namespace\__storeI64($l14 + 1480, $l57);
$l16 = (namespace\__loadI64($l14 + 128));
namespace\__storeI64($l14 + 1496, $l16);
$l61 = (namespace\__loadI64($l14 + 120));
namespace\__storeI64($l14 + 1488, $l61);
namespace\__storeI64($l14 + 1472, $l16);
namespace\__storeI64($l14 + 1456, $l57);
namespace\__storeI64($l14 + 1464, $l61);
if ((($l16 > 0))) { goto B1936; }
if ((($l16 !== -5764607523034234880))) { goto B1935; }
B1936:
namespace\f115(($l14 + 1456) & 0xFFFFFFFF);
B1935:
if ((($l16 < 1))) { goto B1944; }
namespace\f64(($l14 + 1480) & 0xFFFFFFFF);
B1944:
if ((((namespace\__loadI64($l14 + 976)) < 1))) { goto B1949; }
namespace\f64(($l14 + 960) & 0xFFFFFFFF);
B1949:
$l24 = (F1334::run($l1, $l20, ($l14 + 1456) & 0xFFFFFFFF, $l22, $l31, $l32, $l33));
namespace\__storeI64($l52 + 16, (namespace\__loadI64($l14 + 1472)));
namespace\__storeI64($l52 + 8, (namespace\__loadI64($l14 + 1464)));
namespace\__storeI64($l52, (namespace\__loadI64($l14 + 1456)));
namespace\__storeI328($l14 + 1008, 0);
F1360::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l43, $l44, $l20, $l24, $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
goto B949;
B1892:
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((!(($l62 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { continue 1; }
if ((!(($l57 ^ \PHP_INT_MIN) < ($l76 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\__storeI64($l14 + 1440, $l76);
namespace\__storeI32($l14 + 1436, 0);
namespace\__storeI64($l14 + 1448, (($l70 === 0)) ? 0 : -5764607523034234880);
$t499 = namespace\__loadI32($l14 + 960);
namespace\__storeI32($l14 + 1432, ($l8) ? (($l14 + 960) & 0xFFFFFFFF) : $t499);
namespace\f574(($l14 + 136) & 0xFFFFFFFF, ($l14 + 1432) & 0xFFFFFFFF, $l62, $l57, 0, 73452479);
$l76 = (namespace\__loadI64($l14 + 136));
namespace\__storeI64($l14 + 1528, $l76);
$l62 = (namespace\__loadI64($l14 + 152));
namespace\__storeI64($l14 + 1544, $l62);
$l70 = (namespace\__loadI64($l14 + 144));
namespace\__storeI64($l14 + 1536, $l70);
namespace\__storeI64($l14 + 904, $l62);
namespace\__storeI64($l14 + 888, $l76);
namespace\__storeI64($l14 + 896, $l70);
if ((($l62 > 0))) { goto B1994; }
if ((($l62 !== -5764607523034234880))) { goto B1993; }
B1994:
namespace\f115(($l14 + 888) & 0xFFFFFFFF);
B1993:
if ((($l62 < 1))) { goto B2002; }
namespace\f64(($l14 + 1528) & 0xFFFFFFFF);
B2002:
namespace\__storeI64($l14 + 1520, (namespace\__loadI64($l14 + 904)));
namespace\__storeI64($l14 + 1512, (namespace\__loadI64($l14 + 896)));
namespace\__storeI64($l14 + 1504, (namespace\__loadI64($l14 + 888)));
$l34 = (F1334::run($l1, $l20, ($l14 + 1504) & 0xFFFFFFFF, $l22, $l31, $l32, $l33));
namespace\__storeI64($l52 + 16, (namespace\__loadI64($l14 + 1520)));
namespace\__storeI64($l52 + 8, (namespace\__loadI64($l14 + 1512)));
namespace\__storeI64($l52, (namespace\__loadI64($l14 + 1504)));
namespace\__storeI328($l14 + 1008, 0);
F1360::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l43, $l44, $l20, $l34, $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
namespace\__storeI328($l14 + 1008, 5);
F1360::run($l0, ($l14 + 1008) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l43, $l44, $l2, $l24, $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7, $l36, $l39);
$l62 = $l57;
continue 1;
B1889:
break;
}
if ((($l70 < 1))) { goto B949; }
namespace\f64(($l14 + 960) & 0xFFFFFFFF);
B949:
$l16 = $l18;
if (((($l40 | ($l60 | $l59)) !== 1))) { continue 1; }
if ((($l60 === 0))) { goto B2042; }
$t516 = namespace\__loadI32($l14 + 792);
$l13 = (((((namespace\__loadI64($l14 + 808)) < -6917529027641081856)) ? (($l14 + 792) & 0xFFFFFFFF) : $t516) + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if ((($l18 === 0))) { goto B2040; }
if ((!(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B2041; }
if ((((namespace\__loadI328U($l13)) !== 194))) { goto B2041; }
if ((((namespace\__loadI328U((($l13 + 1) & 0xFFFFFFFF))) !== 173))) { goto B2041; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
continue 1;
}
B2042:
$l24 = 0.0;
$l2 = 4294967295;
if ((($l40 === 0))) { goto B2038; }
$t525 = namespace\__loadI32($l14 + 792);
$l13 = (((((namespace\__loadI64($l14 + 808)) < -6917529027641081856)) ? (($l14 + 792) & 0xFFFFFFFF) : $t525) + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = (\is_int($v64 = $l18 + 2) ? $v64 : namespace\__add64($l18, 2));
if (((($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B2039; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B2038; }
if ((((namespace\__loadI328U($l13)) !== 226))) { goto B2038; }
if ((((namespace\__loadI328U((($l13 + 1) & 0xFFFFFFFF))) !== 128))) { goto B2038; }
if ((((namespace\__loadI328U((($l13 + 2) & 0xFFFFFFFF))) !== 139))) { goto B2038; }
$l13 = ($l13 + 3) & 0xFFFFFFFF;
$l18 = (\is_int($v64 = $l18 + 3) ? $v64 : namespace\__add64($l18, 3));
continue 1;
}
B2041:
$t535 = namespace\__loadI32($l3 + 1976);
$t536 = namespace\__loadI64($l56);
$l13 = (F1286::run($l1, $l20, $t535, $t536, $l26, $l27, 45));
$l2 = (F1342::run($l1, $l13, 8208));
namespace\__storeI64($l14 + 536, 0);
namespace\__storeI32($l14 + 524, 0);
$l2 = $l2 & 1;
namespace\__storeI64($l14 + 528, ($l2) ? 3 : 1);
namespace\__storeI32($l14 + 520, ($l2) ? 1049185 : 1089550);
$l24 = (F1250::run($l1, $l13, ($l14 + 520) & 0xFFFFFFFF, $l22, $l31, $l32, $l33));
$l2 = $l44;
$l8 = $l43;
goto B2037;
B2040:
namespace\f45(950921479, 872);
namespace\__trap();
B2039:
namespace\f45(950921479, 939);
namespace\__trap();
B2038:
$l8 = 4294967295;
$l13 = $l20;
$l16 = $l18;
B2037:
namespace\__storeI328($l14 + 376, 5);
F1360::run($l0, ($l14 + 376) & 0xFFFFFFFF, ($l14 + 720) & 0xFFFFFFFF, $l8, $l2, $l13, $l24, $l23, $l29, $l25, $l9, $l10, $l11, $l12, $l6, $l7 & $l60, $l36, $l39);
continue 1;
}
B252:
$__bloodpdfEngineG0 = ($l14 + 1552) & 0xFFFFFFFF;
}
}
