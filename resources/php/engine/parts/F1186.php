<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1186 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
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
$l77 = 0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 1552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = namespace\__loadI328U($l3 + 3053);
$l12 = ($l3 + 2312) & 0xFFFFFFFF;
F925::run(($l11 + 352) & 0xFFFFFFFF, $l2, $t0, $l12, $l10);
namespace\__storeI64($l11 + 832, (namespace\__loadI64($l11 + 368)));
namespace\__storeI64($l11 + 824, (namespace\__loadI64($l11 + 360)));
namespace\__storeI64($l11 + 816, (namespace\__loadI64($l11 + 352)));
$l13 = (namespace\__loadI64($l3 + 2680));
if ((($l13 === 0))) { goto B82; }
$l10 = (namespace\__loadI32($l3 + 2672));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B82; }
$l14 = (namespace\__loadI64((($l10 + 16) & 0xFFFFFFFF)));
$t9 = namespace\__loadI64((($l10 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l14 < -6917529027641081856));
if ((((($l2) ? (((($l14 >> 56) & 255)) & 31) : $t9) !== 4))) { goto B94; }
$t11 = namespace\__loadI32($l10);
if ((((namespace\__loadI32((($l2) ? $l10 : $t11))) !== 1667330662))) { goto B94; }
if (((namespace\__loadI32((($l10 + 24) & 0xFFFFFFFF))))) { goto B93; }
B94:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 32) & 0xFFFFFFFF;
continue 1;
B93:
break;
}
if (((((namespace\f341(($l11 + 816) & 0xFFFFFFFF, 1233480)) & 1) === 0))) { goto B82; }
$l13 = (namespace\__loadI64($l11 + 832));
$t19 = namespace\__loadI64($l11 + 824);
$l10 = (int)(($l13 < -6917529027641081856));
$l14 = ($l10) ? (((($l13 >> 56) & 255)) & 31) : $t19;
namespace\f97(($l11 + 984) & 0xFFFFFFFF, $l14);
$t20 = namespace\__loadI32($l11 + 816);
$l2 = ($l10) ? (($l11 + 816) & 0xFFFFFFFF) : $t20;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B133; }
$l10 = ($l13 & 0xFFFFFFFF);
$l15 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B130; }
$l16 = ($l2 + $l10) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l16 + 1) & 0xFFFFFFFF))) !== 47))) { goto B130; }
$l17 = (namespace\__loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI328U($l16));
$t27 = ($l16 + 4294967247) & 0xFFFFFFFF;
if ($t27 === 0) { goto B146; } elseif ($t27 === 1) { goto B147; } elseif ($t27 === 2) { goto B148; } else { goto B147; }
B148:
if (((($l17 & 255) !== 52))) { goto B130; }
$l10 = 1048576;
$l15 = 2;
goto B131;
B147:
if ((($l16 !== 50))) { goto B130; }
if (((($l17 & 255) !== 51))) { goto B130; }
$l10 = 1049024;
$l15 = 3;
goto B131;
B146:
$l16 = (($l17 + 4294967246) & 0xFFFFFFFF) & 255;
if ((($l16 < 3))) { goto B132; }
goto B130;
B133:
F264::run(($l11 + 328) & 0xFFFFFFFF, ($l11 + 984) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l11 + 344));
$l14 = (namespace\__loadI64($l11 + 336));
$l10 = (namespace\__loadI32($l11 + 328));
if ((((namespace\__loadI64($l11 + 832)) < 1))) { goto B180; }
namespace\f64(($l11 + 816) & 0xFFFFFFFF);
B180:
namespace\__store24($l11 + 816, $l13, $l14, $l10);
goto B82;
B132:
$l15 = (namespace\__loadI64((($l16 << (3 & 31)) & 0xFFFFFFFF) + 1230984));
if ((($l15 === 0))) { goto B130; }
$l10 = (namespace\__loadI32((($l16 << (2 & 31)) & 0xFFFFFFFF) + 1230968));
B131:
namespace\f98(($l11 + 984) & 0xFFFFFFFF, $l10, $l15);
$l15 = 3;
goto B129;
B130:
$t40 = namespace\__loadI328U((($l2 + $l10) & 0xFFFFFFFF));
namespace\f99(($l11 + 984) & 0xFFFFFFFF, $t40);
$l15 = 1;
B129:
$l13 = (\is_int($v64 = $l13 + $l15) ? $v64 : namespace\__add64($l13, $l15));
continue 1;
}
B82:
$l10 = (namespace\__loadI328U($l3 + 3055));
if ((($l10 > 5))) { goto B213; }
$l18 = 1;
if ((((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 44) === 0))) { goto B213; }
F1350::run(($l11 + 304) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l10);
$l13 = (namespace\__loadI64($l11 + 320));
$l14 = (namespace\__loadI64($l11 + 312));
$l2 = (namespace\__loadI32($l11 + 308));
$l16 = (namespace\__loadI32($l11 + 304));
if ((((namespace\__loadI64($l11 + 832)) >= 1))) { goto B212; }
goto B211;
B213:
$t50 = namespace\__loadF64($l3 + 2848);
F1351::run(($l11 + 280) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l10, $t50);
$l18 = 0;
$l13 = (namespace\__loadI64($l11 + 296));
$l14 = (namespace\__loadI64($l11 + 288));
$l2 = (namespace\__loadI32($l11 + 284));
$l16 = (namespace\__loadI32($l11 + 280));
if ((((namespace\__loadI64($l11 + 832)) < 1))) { goto B211; }
B212:
namespace\f64(($l11 + 816) & 0xFFFFFFFF);
B211:
namespace\__storeI32($l11 + 792, $l16);
namespace\__storeI32($l11 + 796, $l2);
namespace\__storeI64($l11 + 800, $l14);
namespace\__storeI64($l11 + 808, $l13);
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) !== 0))) { goto B257; }
if ((($l13 < 1))) { goto B256; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B256;
B257:
$l17 = (F1369::run($l1, $l3));
$l19 = (namespace\__loadF64($l3 + 2808));
$l20 = (F116::run($l1, $l17, $l19));
$l21 = (F117::run($l1, $l17, $l19));
$l22 = (F1174::run($l1, $l17, $l3));
$t64 = namespace\__loadI32($l3 + 1952);
$t65 = namespace\__loadI64((($l3 + 1960) & 0xFFFFFFFF));
$l23 = (namespace\__loadI3216U($l3 + 3012));
$l24 = (namespace\__loadI328U($l3 + 3049));
$l25 = (F1219::run($l1, $l17, $t64, $t65, $l23, $l24, 32));
$l26 = $l19;
$l27 = (namespace\__loadI328U($l3 + 3101));
if ((($l27 !== 2))) { goto B284; }
$l26 = 0.0;
if ((($l19 <= (0.0)))) { goto B284; }
$l26 = (\floor(((($l19 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
B284:
$l28 = (namespace\__loadF64($l3 + 2824));
$l29 = (namespace\__loadI328U($l3 + 3102));
$l30 = (namespace\__loadI328U($l3 + 3103));
$l31 = (F1184::run($l1, $l25, 1244232, $l26, $l28, $l29, $l30));
$l32 = (namespace\__loadF64($l3 + 2832));
F1175::run(($l11 + 720) & 0xFFFFFFFF, $l1, $l17, $l3);
if (((($l8 & 1) === 0))) { goto B305; }
namespace\__storeI64($l11 + 720, 0);
namespace\__storeI328($l11 + 780, 0);
namespace\__storeI64($l11 + 728, 0);
namespace\__storeI328($l11 + 736, 0);
B305:
$l2 = (int)(($l10 === 4));
namespace\__copy($__bloodpdfEngineM, ($l11 + 648) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, 72);
namespace\__storeF64($l11 + 672, $l26);
$l8 = (F152::run($l3)) & 1;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = $l7 & 1;
if ((($l37 === 0))) { goto B322; }
$t80 = namespace\f252(($l3 + 1760) & 0xFFFFFFFF, 0.0);
$t81 = namespace\__loadF64($l3 + 2744);
$t82 = namespace\__loadI328U((($l3 + 2756) & 0xFFFFFFFF));
$t83 = F941::run($t81, $t82);
$l34 = $t80 + $t83;
$t84 = namespace\f252(($l3 + 1712) & 0xFFFFFFFF, 0.0);
$t85 = namespace\__loadF64($l3 + 2712);
$t86 = namespace\__loadI328U((($l3 + 2724) & 0xFFFFFFFF));
$t87 = F941::run($t85, $t86);
$l35 = $t84 + $t87;
$t88 = namespace\f252(($l3 + 1688) & 0xFFFFFFFF, 0.0);
$t89 = namespace\__loadF64($l3 + 2696);
$t90 = namespace\__loadI328U((($l3 + 2708) & 0xFFFFFFFF));
$t91 = F941::run($t89, $t90);
$l33 = $t88 + $t91;
$t92 = namespace\f252(($l3 + 1736) & 0xFFFFFFFF, 0.0);
$t93 = namespace\__loadF64($l3 + 2728);
$t94 = namespace\__loadI328U((($l3 + 2740) & 0xFFFFFFFF));
$t95 = F941::run($t93, $t94);
$l36 = $t92 + $t95;
B322:
$l38 = ((($l11 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = $l18 | $l2;
$l26 = -$l21;
$l39 = $l31 + $l32;
$l40 = ($l37) ? $l4 : 4294967295;
$l41 = ($l8) ? $l4 : 4294967295;
$l13 = (namespace\__loadI64($l11 + 808));
$t97 = namespace\__loadI64($l11 + 800);
$l14 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t97;
$l42 = $l7 & 1;
$l43 = ($l11 + 1176) & 0xFFFFFFFF;
$l44 = ($l11 + 1304) & 0xFFFFFFFF;
$l45 = ($l11 + 1272) & 0xFFFFFFFF;
$l46 = ((($l11 + 1008) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l47 = (namespace\__loadF64($l9 + 24));
$l48 = (namespace\__loadF64($l9 + 16));
$l49 = (namespace\__loadF64($l9 + 8));
$l50 = (namespace\__loadF64($l9));
$l51 = (($l11 + 1456) & 0xFFFFFFFF) | 4;
$l52 = ($l11 + 1152) & 0xFFFFFFFF;
$l53 = ((($l11 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l54 = ((($l11 + 1360) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l55 = (namespace\__loadI64($l0 + 8));
$l56 = (int)(($l10 === 5));
$l57 = ($l3 + 1960) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B396; }
$t104 = namespace\__loadI32($l11 + 792);
$l58 = (namespace\__loadI64($l11 + 808));
$l37 = (int)(($l58 < -6917529027641081856));
$l8 = ($l37) ? (($l11 + 792) & 0xFFFFFFFF) : $t104;
$l59 = ($l13 & 0xFFFFFFFF);
$l10 = ($l8 + $l59) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l10));
if (((($l16 & ((int)(($l2 === 10)))) === 0))) { goto B395; }
namespace\__storeI328($l11 + 1008, 4);
F1191::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l17, 0.0, $l20, $l26, $l22, $l6);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
B396:
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B415; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
B415:
$l13 = (namespace\__loadI64($l0 + 8));
$l15 = (namespace\__loadI64($l0 + 16));
if ((($l15 === 0))) { goto B394; }
$l10 = (namespace\__loadI32($l0));
$l14 = $l13;
goto B393;
B395:
if ((($l18 ^ 1) | ((int)(($l2 !== 9))))) { goto B432; }
$l21 = (namespace\__loadF64($l3 + 2848));
namespace\__storeI328($l11 + 1024, (namespace\__loadI328U($l3 + 3057)));
namespace\__storeF64($l11 + 1016, $l21);
namespace\__storeI328($l11 + 1008, 2);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l25, 0.0, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
B432:
if ((($l2 === 9))) { goto B383; }
if ((($l2 === 32))) { goto B383; }
$l60 = 1;
$l15 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l61 = 0;
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B382; }
$t120 = namespace\__loadI32($l11 + 792);
$t121 = namespace\__loadI64($l11 + 808);
$l2 = ($l15 & 0xFFFFFFFF);
$l10 = (namespace\__loadI328U(((((($t121 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t120) + $l2) & 0xFFFFFFFF)));
if ((($l10 === 9))) { goto B382; }
if ((($l10 === 32))) { goto B382; }
$l10 = namespace\__s8_32($l10 & 255);
if (($l16 & ((int)(($l10 === 10))))) { goto B382; }
if (((((F1370::run(($l11 + 792) & 0xFFFFFFFF, $l13, $l15)) & 1) === 0))) { goto B468; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
goto B382;
B468:
if ((($l10 !== 63))) { goto B475; }
$l60 = 1;
$l62 = 0;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if (((((F1348::run(($l11 + 792) & 0xFFFFFFFF, $l15)) & 1) === 0))) { continue 1; }
goto B381;
B475:
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < namespace\__s32(0)))) { goto B486; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l60 = 1;
continue 1;
B486:
F158::run(($l11 + 608) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l15);
$l58 = (namespace\__loadI64($l11 + 616));
$l10 = (namespace\__loadI32($l11 + 608));
if ((($l10 === 173))) { goto B506; }
if ((($l10 === 8212))) { goto B505; }
if ((($l10 === 8288))) { goto B513; }
if ((($l10 !== 8203))) { goto B504; }
$l62 = 1;
$l60 = 1;
goto B381;
B513:
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : namespace\__add64($l15, $l58));
if (((($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B501; }
$l60 = 0;
$l15 = $l58;
continue 1;
B506:
$l61 = 1;
if ((((namespace\__loadI328U($l3 + 3064)) !== 1))) { goto B384; }
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : namespace\__add64($l15, $l58));
if (((($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B500; }
$l60 = 1;
$l15 = $l58;
continue 1;
B505:
$l60 = 1;
if (((((F1349::run(($l11 + 792) & 0xFFFFFFFF, $l15, $l13)) & 1) === 0))) { goto B503; }
goto B385;
B504:
if ((((($l10 + 4294959085) & 0xFFFFFFFF) > 1))) { goto B502; }
B503:
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : namespace\__add64($l15, $l58));
if (((($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B499; }
$l60 = 1;
$l15 = $l58;
$l62 = 0;
if (((((F1348::run(($l11 + 792) & 0xFFFFFFFF, $l58)) & 1) === 0))) { continue 1; }
goto B381;
B502:
$l8 = (namespace\__loadI328U($l3 + 3063));
if ((((($l10 + 4294963643) & 0xFFFFFFFF) < 4294967291))) { goto B562; }
if (($l8 & 1)) { goto B562; }
$l10 = 1;
if (((($l15 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B568; }
$l10 = 1;
$t152 = namespace\__loadI32($l11 + 792);
$l2 = (((((namespace\__loadI64($l11 + 808)) < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t152) + $l2) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 4294967293) & 0xFFFFFFFF))) !== 224))) { goto B568; }
$l10 = 1;
if ((((namespace\__loadI328U((($l2 + 4294967294) & 0xFFFFFFFF))) !== 185))) { goto B568; }
$l10 = (int)(((namespace\__loadI328U((($l2 + 4294967295) & 0xFFFFFFFF))) !== 140));
B568:
if (($l60 & (((int)((($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) & $l10))) { goto B384; }
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : namespace\__add64($l15, $l58));
if (((($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B498; }
$l60 = 1;
$l15 = $l58;
continue 1;
B562:
if (($l8 & 1)) { goto B595; }
if (((F159::run($l10)) & 1)) { goto B594; }
goto B496;
B595:
if ((((($l10 + 4294955007) & 0xFFFFFFFF) < 2))) { goto B594; }
if ((($l10 !== 65292))) { goto B496; }
B594:
if (((($l60 ^ 4294967295) | ((int)(!(($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))))) & 1)) { goto B608; }
$l60 = 1;
if (((((F162::run($l10)) & 1) === 0))) { goto B385; }
B608:
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : namespace\__add64($l15, $l58));
if (((($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B497; }
$l60 = 1;
$l15 = $l58;
if (((F160::run($l10)) & 1)) { continue 1; }
if ((!(($l58 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { continue 1; }
$t173 = namespace\__loadI32($l11 + 792);
$l10 = ((namespace\__loadI328U(((((((namespace\__loadI64($l11 + 808)) < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t173) + (($l58 & 0xFFFFFFFF))) & 0xFFFFFFFF))) + 4294967287) & 0xFFFFFFFF;
if ((($l10 > 23))) { goto B626; }
if ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388611)) { continue 1; }
B626:
F158::run(($l11 + 592) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l15);
$l10 = (namespace\__loadI32($l11 + 592));
if ((($l10 === 8288))) { continue 1; }
$l60 = 1;
$l62 = 0;
if (((F162::run($l10)) & 1)) { continue 1; }
goto B381;
B501:
namespace\f45(950921479, 562);
namespace\__trap();
B500:
namespace\f45(950921479, 588);
namespace\__trap();
B499:
namespace\f45(950921479, 620);
namespace\__trap();
B498:
namespace\f45(950921479, 702);
namespace\__trap();
B497:
namespace\f45(950921479, 750);
namespace\__trap();
B496:
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : namespace\__add64($l15, $l58));
if (((($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B663; }
$l60 = 1;
$l15 = $l58;
continue 1;
B663:
break;
}
namespace\f45(950921479, 808);
namespace\__trap();
B394:
if ((!(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B392; }
$l10 = (namespace\__loadI32($l0));
namespace\__store24($l11 + 1008, 0, $l13, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$l10 = (namespace\__loadI32($l11 + 1008));
$l14 = (namespace\__loadI64($l11 + 1016));
$l15 = (namespace\__loadI64($l11 + 1024));
namespace\__store24($l0, $l15, $l14, $l10);
B393:
$l58 = (\is_int($v64 = $l13 - $l55) ? $v64 : namespace\__sub64($l13, $l55));
$l13 = ((($l13 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? 0 : $l58;
$l10 = ((((namespace\__mul32((($l55 & 0xFFFFFFFF)), 352)) + $l10) & 0xFFFFFFFF) + 316) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B699; }
namespace\__storeI32($l10, $l4);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 352) & 0xFFFFFFFF;
continue 1;
}
B699:
if (($l5)) { goto B391; }
$l13 = $l14;
goto B386;
B392:
if (($l5)) { goto B390; }
goto B387;
B391:
if (((((int)(($l15 === 0))) === 0))) { goto B389; }
$l13 = $l14;
B390:
if ((!(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B387; }
$l10 = (namespace\__loadI32($l0));
namespace\__store24($l11 + 1008, 0, $l13, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$l10 = (namespace\__loadI32($l11 + 1008));
$l58 = (namespace\__loadI64($l11 + 1016));
$l15 = (namespace\__loadI64($l11 + 1024));
namespace\__store24($l0, $l15, $l58, $l10);
$l14 = $l13;
goto B388;
B389:
$l10 = (namespace\__loadI32($l0));
$l58 = $l14;
B388:
$l13 = (\is_int($v64 = $l14 - $l55) ? $v64 : namespace\__sub64($l14, $l55));
$l13 = ((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
$l10 = ((((namespace\__mul32((($l55 & 0xFFFFFFFF)), 352)) + $l10) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l13 === 0))) === 0))) { goto B754; }
$l13 = $l58;
goto B386;
B754:
namespace\__storeI32($l10, $l5);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 352) & 0xFFFFFFFF;
continue 1;
}
B387:
$l15 = 0;
B386:
if (((($l7 & 1) === 0))) { goto B256; }
if ((!(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B256; }
$l10 = (namespace\__loadI32($l0));
$l2 = 0;
if ((($l15 !== 0))) { goto B775; }
namespace\__store24($l11 + 1008, 0, $l13, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$l10 = (namespace\__loadI32($l11 + 1008));
$l13 = (namespace\__loadI64($l11 + 1016));
$l14 = (namespace\__loadI64($l11 + 1024));
namespace\__store24($l0, $l14, $l13, $l10);
$l2 = (int)(($l14 === 0));
B775:
namespace\__storeF64((((($l10 + (namespace\__mul32((($l55 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 264) & 0xFFFFFFFF), $l34);
$l14 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((!(($l55 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B796; }
$l14 = (((namespace\__loadI328U((($l10 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF))) === 5)) ? ((\is_int($v64 = $l13 + -2) ? $v64 : namespace\__add64($l13, -2))) : $l14;
B796:
if ((($l2 === 0))) { goto B803; }
namespace\__store24($l11 + 1008, 0, $l13, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
$l10 = (namespace\__loadI32($l11 + 1008));
$l13 = (namespace\__loadI64($l11 + 1016));
namespace\__store24($l0, (namespace\__loadI64($l11 + 1024)), $l13, $l10);
B803:
namespace\__storeF64((((($l10 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF), $l35);
goto B256;
B385:
$l62 = 0;
goto B381;
B384:
$l62 = 0;
$l60 = 1;
goto B381;
B383:
if ((($l18 === 0))) { goto B834; }
if (($l56)) { goto B833; }
$l63 = (\is_int($v64 = $l14 - $l13) ? $v64 : namespace\__sub64($l14, $l13));
$l10 = ($l8 + $l59) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 !== $l15))) { goto B844; }
$l15 = $l63;
$l63 = $l14;
goto B831;
B844:
if ((((namespace\__loadI328U($l10)) !== 32))) { goto B851; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
B851:
break;
}
$l63 = (\is_int($v64 = $l13 + $l15) ? $v64 : namespace\__add64($l13, $l15));
goto B831;
B834:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== $l13))) { goto B866; }
$l13 = $l14;
goto B832;
B866:
$l2 = (namespace\__loadI328U($l10));
if ((($l2 === 32))) { goto B872; }
if ((($l2 !== 9))) { goto B832; }
B872:
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B833:
$l63 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l15 = ((int)(($l2 === 32)));
goto B831;
B832:
namespace\__storeI328($l11 + 1040, 1);
namespace\__store24($l11 + 1016, 0, 1, 1093912);
namespace\__storeI328($l11 + 1008, 1);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 648) & 0xFFFFFFFF, $l40, $l41, $l25, $l39, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
continue 1;
B831:
namespace\__storeI32($l11 + 500, 0);
namespace\__storeI32($l11 + 496, $l8);
namespace\__storeI64($l11 + 512, (($l58 === 0)) ? 0 : -5764607523034234880);
$t221 = namespace\__loadI64($l11 + 800);
$l58 = ($l37) ? (((($l58 >> 56) & 255)) & 31) : $t221;
namespace\__storeI64($l11 + 504, $l58);
if (((($l63 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B904; }
if (((($l58 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B904; }
namespace\f521(($l11 + 256) & 0xFFFFFFFF, ($l11 + 496) & 0xFFFFFFFF, $l13, $l63, 0, 1901842959);
$l58 = (namespace\__loadI64($l11 + 256));
namespace\__storeI64($l11 + 624, $l58);
$l13 = (namespace\__loadI64($l11 + 272));
namespace\__storeI64($l11 + 640, $l13);
$l64 = (namespace\__loadI64($l11 + 264));
namespace\__storeI64($l11 + 632, $l64);
namespace\__storeI64($l11 + 488, $l13);
namespace\__storeI64($l11 + 472, $l58);
namespace\__storeI64($l11 + 480, $l64);
if ((($l13 > 0))) { goto B923; }
if ((($l13 !== -5764607523034234880))) { goto B922; }
B923:
namespace\f73(($l11 + 472) & 0xFFFFFFFF);
B922:
if ((($l13 < 1))) { goto B931; }
namespace\f64(($l11 + 624) & 0xFFFFFFFF);
B931:
namespace\__storeI64($l38 + 16, (namespace\__loadI64($l11 + 488)));
namespace\__storeI64($l38 + 8, (namespace\__loadI64($l11 + 480)));
namespace\__storeI64($l38, (namespace\__loadI64($l11 + 472)));
$l21 = (F1184::run($l1, $l25, ($l11 + 472) & 0xFFFFFFFF, $l19, $l28, $l29, $l30));
namespace\__storeI328($l11 + 1040, 0);
namespace\__storeI328($l11 + 1008, 1);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l25, $l21 + ($l32 * (namespace\__u64tof($l15))), $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l13 = $l63;
continue 1;
B904:
namespace\f48(950921479, 370);
namespace\__trap();
B382:
$l62 = 0;
$l60 = 0;
B381:
if ((!(($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B956; }
namespace\__storeI32($l11 + 452, 0);
$l58 = (namespace\__loadI64($l11 + 808));
namespace\__storeI64($l11 + 464, (($l58 === 0)) ? 0 : -5764607523034234880);
$t236 = namespace\__loadI32($l11 + 792);
$l10 = (int)(($l58 < -6917529027641081856));
namespace\__storeI32($l11 + 448, ($l10) ? (($l11 + 792) & 0xFFFFFFFF) : $t236);
$t237 = namespace\__loadI64($l11 + 800);
$l58 = ($l10) ? (((($l58 >> 56) & 255)) & 31) : $t237;
namespace\__storeI64($l11 + 456, $l58);
if (((($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B974; }
namespace\f521(($l11 + 232) & 0xFFFFFFFF, ($l11 + 448) & 0xFFFFFFFF, $l13, $l15, 0, 1901842959);
$l58 = (namespace\__loadI64($l11 + 232));
namespace\__storeI64($l11 + 568, $l58);
$l13 = (namespace\__loadI64($l11 + 248));
namespace\__storeI64($l11 + 584, $l13);
$l63 = (namespace\__loadI64($l11 + 240));
namespace\__storeI64($l11 + 576, $l63);
namespace\__storeI64($l11 + 560, $l13);
namespace\__storeI64($l11 + 544, $l58);
namespace\__storeI64($l11 + 552, $l63);
if ((($l13 > 0))) { goto B991; }
if ((($l13 !== -5764607523034234880))) { goto B990; }
B991:
namespace\f73(($l11 + 544) & 0xFFFFFFFF);
B990:
if ((($l13 < 1))) { goto B999; }
namespace\f64(($l11 + 568) & 0xFFFFFFFF);
B999:
$l13 = (namespace\__loadI64($l11 + 544));
$l58 = (namespace\__loadI64($l11 + 552));
namespace\__storeI64($l11 + 976, (namespace\__loadI64($l11 + 560)));
namespace\__storeI64($l11 + 968, $l58);
namespace\__storeI64($l11 + 960, $l13);
if ((((namespace\__loadI328U($l3 + 3065)) !== 1))) { goto B970; }
if (((namespace\__loadI328U($l3 + 3064)))) { goto B970; }
namespace\f65(($l11 + 208) & 0xFFFFFFFF, $l12);
$l63 = (namespace\__loadI64($l11 + 224));
namespace\__storeI64($l11 + 1376, $l63);
namespace\__storeI64($l11 + 1368, (namespace\__loadI64($l11 + 216)));
namespace\__storeI64($l11 + 1360, (namespace\__loadI64($l11 + 208)));
F670::run(($l11 + 184) & 0xFFFFFFFF, ($l11 + 1360) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l11 + 200));
$l58 = (namespace\__loadI64($l11 + 192));
$l2 = (namespace\__loadI32($l11 + 188));
$l10 = (namespace\__loadI32($l11 + 184));
if ((($l63 < 1))) { goto B1035; }
namespace\f64(($l11 + 1360) & 0xFFFFFFFF);
B1035:
namespace\__storeI32($l11 + 1012, $l2);
namespace\__storeI32($l11 + 1008, $l10);
namespace\__storeI64($l11 + 1024, $l13);
namespace\__storeI64($l11 + 1016, $l58);
$l63 = (($l13 >> 56) & 255);
$l2 = (int)(($l13 < -6917529027641081856));
if ((namespace\__ltu64(1, (($l2) ? ($l63 & 30) : $l58)))) { goto B1044; }
if ((($l13 >= 1))) { goto B972; }
goto B970;
B1044:
if (((((namespace\f66(($l11 + 1008) & 0xFFFFFFFF, 1220824)) & 1) === 0))) { goto B973; }
if ((((($l2) ? ($l63 & 31) : $l58) !== 2))) { goto B1059; }
if ((($l13 >= 1))) { goto B1058; }
goto B1056;
B1059:
$l10 = (namespace\__loadI328U((((($l2) ? (($l11 + 1008) & 0xFFFFFFFF) : $l10) + 2) & 0xFFFFFFFF)));
if ((($l10 !== 45))) { goto B1057; }
if ((($l13 < 1))) { goto B1056; }
B1058:
namespace\f64(($l11 + 1008) & 0xFFFFFFFF);
goto B1056;
B1057:
if ((($l13 < 1))) { goto B1076; }
namespace\f64(($l11 + 1008) & 0xFFFFFFFF);
B1076:
if ((($l10 !== 95))) { goto B970; }
B1056:
$l13 = (namespace\__loadI64($l11 + 976));
$t272 = namespace\__loadI64($l11 + 968);
if ((namespace\__ltu64(((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t272), 5))) { goto B970; }
if (((((F1371::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF)) & 1) === 0))) { goto B970; }
$l64 = (namespace\__loadI64($l11 + 976));
$t277 = namespace\__loadI64($l11 + 968);
$l10 = (int)(($l64 < -6917529027641081856));
$l63 = ($l10) ? (((($l64 >> 56) & 255)) & 31) : $t277;
$l65 = 0;
$t278 = namespace\__loadI32($l11 + 960);
$l8 = ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t278;
$l10 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 !== $l65))) { goto B1103; }
$l65 = $l63;
goto B971;
B1103:
if ((((((((namespace\__loadI328U($l10)) & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B971; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : namespace\__add64($l65, 1));
continue 1;
}
B974:
namespace\f48(950921479, 830);
namespace\__trap();
B973:
if ((($l13 < 1))) { goto B970; }
B972:
namespace\f64(($l11 + 1008) & 0xFFFFFFFF);
goto B970;
B971:
$l10 = ((($l8 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l13 = $l63;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l58 = $l13;
if ((!(($l65 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B970; }
$l13 = (\is_int($v64 = $l58 + -1) ? $v64 : namespace\__add64($l58, -1));
$l2 = (namespace\__loadI328U($l10));
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
if ((((((($l2 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25))) { continue 1; }
break;
}
if ((namespace\__ltu64(((\is_int($v64 = $l58 - $l65) ? $v64 : namespace\__sub64($l58, $l65))), 5))) { goto B970; }
namespace\__storeI64($l11 + 872, $l63);
namespace\__storeI32($l11 + 868, 0);
namespace\__storeI32($l11 + 864, $l8);
namespace\__storeI64($l11 + 880, (($l64 === 0)) ? 0 : -5764607523034234880);
namespace\f521(($l11 + 160) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, $l65, $l58, 0, 73452479);
$l58 = (namespace\__loadI64($l11 + 160));
namespace\__storeI64($l11 + 936, $l58);
$l13 = (namespace\__loadI64($l11 + 176));
namespace\__storeI64($l11 + 952, $l13);
$l63 = (namespace\__loadI64($l11 + 168));
namespace\__storeI64($l11 + 944, $l63);
namespace\__storeI64($l11 + 928, $l13);
namespace\__storeI64($l11 + 912, $l58);
namespace\__storeI64($l11 + 920, $l63);
if ((($l13 > 0))) { goto B1161; }
if ((($l13 !== -5764607523034234880))) { goto B1160; }
B1161:
namespace\f73(($l11 + 912) & 0xFFFFFFFF);
B1160:
if ((($l13 < 1))) { goto B1169; }
namespace\f64(($l11 + 936) & 0xFFFFFFFF);
B1169:
$l63 = 0;
namespace\__storeI64($l11 + 1008, 0);
namespace\__storeI64($l11 + 1016, 0);
namespace\__storeI64($l11 + 1024, 0);
$l59 = 1;
$l37 = 0;
$l66 = (namespace\__loadI64($l11 + 928));
$t294 = namespace\__loadI64($l11 + 920);
$l10 = (int)(($l66 < -6917529027641081856));
$l67 = ($l10) ? (((($l66 >> 56) & 255)) & 31) : $t294;
if (((($l67 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN)))) { goto B1180; }
namespace\f97(($l11 + 1360) & 0xFFFFFFFF, (\is_int($v64 = $l67 + 2) ? $v64 : namespace\__add64($l67, 2)));
F1372::run(($l11 + 1360) & 0xFFFFFFFF, 46);
$t296 = namespace\__loadI32($l11 + 912);
$l2 = ($l10) ? (($l11 + 912) & 0xFFFFFFFF) : $t296;
$l13 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B1196; }
$l10 = (namespace\__loadI328U($l2));
if (((((($l10 + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B1202; }
$l8 = $l10 & 255;
if ((($l8 <= 96))) { goto B1195; }
if ((($l8 < 123))) { goto B1201; }
if (((((int)(((namespace\__loadI64($l11 + 1376)) === 0))) === 0))) { goto B1194; }
goto B1180;
B1202:
$l10 = $l10 | 32;
B1201:
F1372::run(($l11 + 1360) & 0xFFFFFFFF, $l10);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B1196:
F1372::run(($l11 + 1360) & 0xFFFFFFFF, 46);
$l58 = 1;
$l64 = (namespace\__loadI64($l11 + 1368));
$l68 = (namespace\f267((\is_int($v64 = $l64 + 1) ? $v64 : namespace\__add64($l64, 1)), 1, 949930561));
namespace\f97(($l11 + 1528) & 0xFFFFFFFF, 16);
namespace\f97(($l11 + 1504) & 0xFFFFFFFF, 17);
$l69 = ($l68 & 0xFFFFFFFF);
$l70 = (namespace\__loadI32($l11 + 1360));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((((1288 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B1193; }
$l10 = ((($l58 & 0xFFFFFFFF)) + 1085531) & 0xFFFFFFFF;
$l2 = $l10;
$l13 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l71 = 1289;
if ((($l13 === 1289))) { goto B1247; }
if ((((namespace\__loadI328U($l2)) !== 59))) { goto B1246; }
$l71 = $l13;
B1247:
namespace\__storeI64($l11 + 1512, 0);
namespace\__storeI64($l11 + 1536, 0);
F1372::run(($l11 + 1504) & 0xFFFFFFFF, 0);
$l13 = (\is_int($v64 = $l71 - $l58) ? $v64 : namespace\__sub64($l71, $l58));
$l13 = ((($l71 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B1262; }
$l2 = (namespace\__loadI328U($l10));
$l8 = ($l2 + 4294967248) & 0xFFFFFFFF;
if (((($l8 & 255) < 10))) { goto B1268; }
F1372::run(($l11 + 1528) & 0xFFFFFFFF, $l2);
F1372::run(($l11 + 1504) & 0xFFFFFFFF, 0);
goto B1267;
B1268:
$l58 = (namespace\__loadI64($l11 + 1512));
$l63 = (\is_int($v64 = $l58 + -1) ? $v64 : namespace\__add64($l58, -1));
if (((($l58 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1261; }
namespace\__storeI328((((namespace\__loadI32($l11 + 1504)) + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
B1267:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B1262:
$l63 = (namespace\__loadI64($l11 + 1536));
if ((!namespace\__ltu64(((\is_int($v64 = $l63 + -1) ? $v64 : namespace\__add64($l63, -1))), $l64))) { goto B1260; }
$l72 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
$l73 = (\is_int($v64 = $l64 - $l63) ? $v64 : namespace\__sub64($l64, $l63));
$l58 = 0;
$l74 = (namespace\__loadI32($l11 + 1504));
$l75 = (namespace\__loadI64($l11 + 1512));
$l76 = (namespace\__loadI32($l11 + 1528));
$l59 = $l69;
$l37 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l73 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B1260; }
$l77 = (\is_int($v64 = $l58 + 1) ? $v64 : namespace\__add64($l58, 1));
$l13 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 !== $l13))) { goto B1317; }
$l10 = 0;
$l13 = $l72;
$l58 = $l75;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B1313; }
if ((($l58 === 0))) { goto B1314; }
$l2 = (namespace\__loadI328U((($l74 + $l10) & 0xFFFFFFFF)));
$l8 = ($l59 + $l10) & 0xFFFFFFFF;
$t327 = namespace\__loadI328U($l8);
if ((($l2 <= $t327))) { goto B1329; }
namespace\__storeI328($l8, $l2);
B1329:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l58 = (\is_int($v64 = $l58 + -1) ? $v64 : namespace\__add64($l58, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B1317:
if ((!namespace\__ltu64(((\is_int($v64 = $l58 + $l13) ? $v64 : namespace\__add64($l58, $l13))), $l64))) { goto B1344; }
$l2 = ($l76 + $l10) & 0xFFFFFFFF;
$l8 = ($l37 + $l10) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$t330 = namespace\__loadI328U($l8);
$t331 = namespace\__loadI328U($l2);
if ((($t330 !== $t331))) { goto B1313; }
continue 1;
B1344:
break;
}
namespace\f48(474965280, 178);
namespace\__trap();
B1314:
namespace\f48(474965280, 197);
namespace\__trap();
B1313:
$l59 = ($l59 + 1) & 0xFFFFFFFF;
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l58 = $l77;
continue 1;
}
B1261:
namespace\f45(474965280, 132);
namespace\__trap();
B1260:
$l58 = (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1));
continue 2;
B1246:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
break;
}
B1195:
if ((((namespace\__loadI64($l11 + 1376)) === 0))) { goto B1180; }
B1194:
namespace\f85((namespace\__loadI6432U($l11 + 1360)));
goto B1180;
B1193:
if ((((namespace\__loadI64($l11 + 1520)) === 0))) { goto B1392; }
namespace\f85((namespace\__loadI6432U($l11 + 1504)));
B1392:
if ((((namespace\__loadI64($l11 + 1544)) === 0))) { goto B1399; }
namespace\f85((namespace\__loadI6432U($l11 + 1528)));
B1399:
if ((((namespace\__loadI64($l11 + 1376)) === 0))) { goto B1406; }
namespace\f85($l70);
B1406:
$l58 = (\is_int($v64 = $l67 + -4) ? $v64 : namespace\__add64($l67, -4));
$l10 = ($l69 + 3) & 0xFFFFFFFF;
$l63 = namespace\__add64(((((2 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN))) ? $l64 : 2), -2);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l58 === $l13))) { goto B1417; }
if ((($l63 === $l13))) { goto B1416; }
if (((((namespace\__loadI328U($l10)) & 1) === 0))) { goto B1424; }
F813::run(($l11 + 1008) & 0xFFFFFFFF, (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2)));
B1424:
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B1417:
namespace\f85($l68 & 4294967295);
$l59 = (int)(((namespace\__loadI64($l11 + 1024)) === 0));
$l63 = (namespace\__loadI64($l11 + 1016));
$l37 = (namespace\__loadI32($l11 + 1008));
goto B1180;
B1416:
namespace\f48(474965280, 242);
namespace\__trap();
B1180:
if ((($l66 < 1))) { goto B1447; }
namespace\f64(($l11 + 912) & 0xFFFFFFFF);
B1447:
if ((($l63 !== 0))) { goto B969; }
if (($l59)) { goto B970; }
namespace\f85($l37);
B970:
if ((($l27 === 0))) { goto B1461; }
F1264::run(($l11 + 88) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF, 1, $l12);
$l13 = (namespace\__loadI64($l11 + 104));
namespace\__storeI64($l11 + 904, $l13);
namespace\__storeI64($l11 + 896, (namespace\__loadI64($l11 + 96)));
namespace\__storeI64($l11 + 888, (namespace\__loadI64($l11 + 88)));
$l10 = (F1371::run($l1, $l17, ($l11 + 888) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B1474; }
namespace\f64(($l11 + 888) & 0xFFFFFFFF);
B1474:
if (($l10 & 1)) { goto B1460; }
B1461:
if (((((F1371::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF)) & 1) === 0))) { goto B1458; }
if ((($l27 === 0))) { goto B1459; }
B1460:
F1028::run(($l11 + 1528) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF);
$l74 = (namespace\__loadI32($l11 + 1528));
$l69 = ($l74 + 4) & 0xFFFFFFFF;
$l70 = (namespace\__loadI328U($l3 + 3101));
$l13 = 0;
$l58 = (namespace\__loadI64($l11 + 1536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l13 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B1500; }
$l10 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32((($l74 + $l10) & 0xFFFFFFFF)));
$l37 = (F1031::run($l2));
namespace\f75(($l11 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 2338211961);
$l63 = (namespace\__loadI64($l11 + 56));
$l8 = (namespace\__loadI32($l11 + 48));
namespace\__storeI32($l8, $l2);
namespace\__storeI32($l11 + 1508, 0);
namespace\__storeI64($l11 + 1520, $l63);
namespace\__storeI32($l11 + 1504, $l8);
$l76 = (int)((($l70 & 255) === 2));
$l59 = $l37 | $l76;
$l10 = ($l69 + $l10) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 1512, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l58 !== $l13))) { goto B1523; }
$l13 = $l58;
goto B1499;
B1523:
$l8 = (namespace\__loadI32($l10));
$l2 = (F1031::run($l8));
if ((($l37 ^ $l2) & 1)) { goto B1499; }
if ((($l59 ^ ($l76 | $l2)) & 1)) { goto B1499; }
namespace\f133(($l11 + 1504) & 0xFFFFFFFF, $l8);
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
B1500:
if ((((namespace\__loadI64($l11 + 1544)) === 0))) { goto B1543; }
namespace\f85($l74);
B1543:
if ((((namespace\__loadI64($l11 + 976)) < 1))) { goto B956; }
namespace\f64(($l11 + 960) & 0xFFFFFFFF);
goto B956;
B1499:
$l2 = (namespace\__loadI32($l11 + 1504));
$t382 = namespace\__loadI64($l11 + 1512);
F1029::run(($l11 + 24) & 0xFFFFFFFF, $l2, $t382);
$l63 = (namespace\__loadI64($l11 + 40));
$l64 = (namespace\__loadI64($l11 + 32));
$l10 = (namespace\__loadI32($l11 + 24));
if ((((namespace\__loadI64($l11 + 1520)) === 0))) { goto B1565; }
namespace\f85($l2);
B1565:
namespace\__store24($l11 + 1480, $l63, $l64, $l10);
if (((($l37 & 1) === 0))) { goto B1576; }
$l63 = (namespace\__loadI64($l11 + 1496));
namespace\__storeI64($l11 + 1472, $l63);
namespace\__storeI64($l11 + 1464, (namespace\__loadI64($l11 + 1488)));
namespace\__storeI64($l11 + 1456, (namespace\__loadI64($l11 + 1480)));
if ((($l63 > 0))) { goto B1587; }
if ((($l63 !== -5764607523034234880))) { goto B1586; }
B1587:
namespace\f73(($l11 + 1456) & 0xFFFFFFFF);
B1586:
F1264::run($l11, ($l11 + 1480) & 0xFFFFFFFF, 1, $l12);
$l63 = (namespace\__loadI64($l11 + 16));
$l64 = (namespace\__loadI64($l11 + 8));
$l2 = (namespace\__loadI32($l11 + 4));
$l10 = (namespace\__loadI32($l11));
if ((((namespace\__loadI64($l11 + 1496)) < 1))) { goto B1575; }
namespace\f64(($l11 + 1480) & 0xFFFFFFFF);
goto B1575;
B1576:
namespace\__storeI64($l51, 0);
namespace\__storeI64($l51 + 8, 0);
$l2 = 0;
namespace\__storeI32($l51 + 16, 0);
namespace\__storeI32($l11 + 1456, 1097352);
B1575:
namespace\__storeI64($l11 + 1448, $l63);
namespace\__storeI64($l11 + 1440, $l64);
namespace\__storeI32($l11 + 1436, $l2);
namespace\__storeI32($l11 + 1432, $l10);
$l21 = (namespace\__loadF64($l3 + 2808));
$l31 = $l21;
if (((($l59 & 1) === 0))) { goto B1623; }
$l31 = 0.0;
if ((($l21 <= (0.0)))) { goto B1623; }
$l31 = (\floor(((($l21 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
B1623:
F1175::run(($l11 + 1360) & 0xFFFFFFFF, $l1, $l17, $l3);
namespace\__storeF64($l11 + 1384, $l31);
$l78 = (F116::run($l1, $l17, $l21));
$l79 = (F117::run($l1, $l17, $l21));
$l21 = (F1174::run($l1, $l17, $l3));
$t406 = namespace\__loadF64($l3 + 2824);
$t407 = namespace\__loadI328U($l3 + 3102);
$t408 = namespace\__loadI328U($l3 + 3103);
$l31 = (F1337::run($l1, $l17, ($l11 + 1432) & 0xFFFFFFFF, $l31, $t406, $t407, $t408));
namespace\__storeI64($l52 + 16, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l53 + 16, (namespace\__loadI64($l11 + 1448)));
namespace\__storeI64($l53 + 8, (namespace\__loadI64($l11 + 1440)));
namespace\__storeI64($l53, (namespace\__loadI64($l11 + 1432)));
namespace\__storeI64($l52, (namespace\__loadI64($l6)));
namespace\__storeI64($l52 + 8, (namespace\__loadI64($l6 + 8)));
namespace\__storeI328($l11 + 1008, 0);
$l79 = -$l79;
$l63 = (namespace\__loadI64($l11 + 1168));
if ((($l63 > 0))) { goto B1659; }
if ((($l63 !== -5764607523034234880))) { goto B1658; }
B1659:
namespace\f73($l52);
B1658:
namespace\__copy($__bloodpdfEngineM, $l46, ($l11 + 1360) & 0xFFFFFFFF, 72);
namespace\__storeI64($l45, 0);
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI32($l11 + 1332, $l17);
namespace\__storeI32($l11 + 1328, $l41);
namespace\__storeI32($l11 + 1324, 4294967295);
namespace\__storeI32($l11 + 1320, $l40);
namespace\__storeI328($l11 + 1352, $l42);
namespace\__storeF64($l11 + 1264, $l47);
namespace\__storeF64($l11 + 1256, $l48);
namespace\__storeF64($l11 + 1248, $l49);
namespace\__storeF64($l11 + 1240, $l50);
namespace\__storeF64($l11 + 1232, $l21);
namespace\__storeF64($l11 + 1224, $l21);
namespace\__storeF64($l11 + 1216, $l79);
namespace\__storeF64($l11 + 1208, $l78);
namespace\__storeF64($l11 + 1200, $l31);
namespace\__storeI32($l11 + 1336, 0);
namespace\__storeF64($l11 + 1296, $l36);
namespace\__storeF64($l11 + 1288, $l33);
namespace\__storeI64($l44 + 8, 0);
namespace\__storeI64($l44, 0);
namespace\__storeI64($l43, (namespace\__loadI64($l11 + 1456)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l11 + 1464)));
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l11 + 1472)));
namespace\__storeI32($l11 + 1348, 4294967295);
namespace\__storeI64($l11 + 1340, -1);
namespace\__storeI328($l11 + 1353, 0);
F1176::run($l0, ($l11 + 1008) & 0xFFFFFFFF);
continue 1;
}
B1459:
$l21 = (F1337::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF, $l19, $l28, $l29, $l30));
namespace\__storeI64($l53 + 16, (namespace\__loadI64($l11 + 976)));
namespace\__storeI64($l53 + 8, (namespace\__loadI64($l11 + 968)));
namespace\__storeI64($l53, (namespace\__loadI64($l11 + 960)));
namespace\__storeI328($l11 + 1008, 0);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
goto B956;
B1458:
$l13 = (namespace\__loadI64($l11 + 976));
$t427 = namespace\__loadI64($l11 + 968);
$l63 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t427;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l58 = $l13;
if ((!(($l58 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN)))) { goto B1724; }
F119::run(($l11 + 840) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF, $l58);
$l13 = (namespace\__loadI64($l11 + 848));
$l10 = (namespace\__loadI32($l11 + 840));
if ((((($l10 + 4294839301) & 0xFFFFFFFF) < 5))) { continue 1; }
if ((($l10 === 8419))) { continue 1; }
F1373::run(($l11 + 1528) & 0xFFFFFFFF, $l1, $l17, $l3, ($l11 + 960) & 0xFFFFFFFF, $l58);
namespace\__storeI32($l11 + 1460, 0);
$l13 = (namespace\__loadI64($l11 + 976));
namespace\__storeI64($l11 + 1472, (($l13 === 0)) ? 0 : -5764607523034234880);
$t434 = namespace\__loadI32($l11 + 960);
$l10 = (int)(($l13 < -6917529027641081856));
namespace\__storeI32($l11 + 1456, ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t434);
$t435 = namespace\__loadI64($l11 + 968);
$l64 = ($l10) ? (((($l13 >> 56) & 255)) & 31) : $t435;
namespace\__storeI64($l11 + 1464, $l64);
$l13 = (namespace\__loadI64($l11 + 1536));
if (((($l13 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { goto B1748; }
if ((!(($l64 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1723; }
B1748:
namespace\f48(36726239, 406);
namespace\__trap();
B1724:
if ((((namespace\__loadI64($l11 + 976)) < 1))) { goto B956; }
namespace\f64(($l11 + 960) & 0xFFFFFFFF);
goto B956;
B1723:
$l2 = (namespace\__loadI3216U($l11 + 1544));
$l10 = (namespace\__loadI32($l11 + 1528));
namespace\f521(($l11 + 64) & 0xFFFFFFFF, ($l11 + 1456) & 0xFFFFFFFF, $l58, $l13, 0, 73452479);
$l64 = (namespace\__loadI64($l11 + 64));
namespace\__storeI64($l11 + 1504, $l64);
$l58 = (namespace\__loadI64($l11 + 80));
namespace\__storeI64($l11 + 1520, $l58);
$l65 = (namespace\__loadI64($l11 + 72));
namespace\__storeI64($l11 + 1512, $l65);
namespace\__storeI64($l11 + 1448, $l58);
namespace\__storeI64($l11 + 1432, $l64);
namespace\__storeI64($l11 + 1440, $l65);
if ((($l58 > 0))) { goto B1783; }
if ((($l58 !== -5764607523034234880))) { goto B1782; }
B1783:
namespace\f73(($l11 + 1432) & 0xFFFFFFFF);
B1782:
if ((($l58 < 1))) { goto B1791; }
namespace\f64(($l11 + 1504) & 0xFFFFFFFF);
B1791:
namespace\__storeI64($l11 + 1496, (namespace\__loadI64($l11 + 1448)));
namespace\__storeI64($l11 + 1488, (namespace\__loadI64($l11 + 1440)));
namespace\__storeI64($l11 + 1480, (namespace\__loadI64($l11 + 1432)));
$l21 = $l26;
$l31 = $l20;
$l78 = $l22;
if ((((namespace\__loadI328U($l3 + 3051)) !== 1))) { goto B1805; }
$l21 = $l26;
$l31 = $l20;
$l78 = $l22;
if ((($l10 === $l17))) { goto B1805; }
$l31 = (F116::run($l1, $l10, $l19));
$t456 = F117::run($l1, $l10, $l19);
$l21 = -$t456;
$l78 = (F1342::run($l1, $l10, $l19));
B1805:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, 72);
namespace\__storeI3216($l11 + 1056, $l2);
if ((($l10 === $l17))) { goto B1823; }
namespace\__storeI328($l11 + 1070, (F1265::run($l1, $l10, $l23)) & 1);
$l79 = 32767.0;
$t460 = namespace\__loadF64($l3 + 2952);
$l80 = (F1251::run((F1347::run($l1, $l10, $l24, $t460)) * (2000.0)));
if ((($l80 > (32767.0)))) { goto B1829; }
if ((($l80 != $l80))) { goto B1829; }
if ((($l80 == (32767.0)))) { goto B1829; }
$l79 = -32767.0;
if ((($l80 < (-32767.0)))) { goto B1829; }
$l79 = $l80;
if ((($l80 != (-32767.0)))) { goto B1829; }
$l79 = -32767.0;
B1829:
namespace\__storeI3216($l11 + 1058, (($l79 != $l79)) ? 0 : (namespace\__sat_s32((namespace\__fmin((namespace\__fmax($l79, (-32768.0))), (32767.0))))));
B1823:
if (((($l2 & 65535) === 0))) { goto B1851; }
$l79 = (F123::run($l1, $l10, $l2, $l19, $l28));
goto B1850;
B1851:
$l79 = (F1337::run($l1, $l10, ($l11 + 1480) & 0xFFFFFFFF, $l19, $l28, $l29, $l30));
B1850:
namespace\__storeI64($l54 + 16, (namespace\__loadI64($l11 + 1496)));
namespace\__storeI64($l54 + 8, (namespace\__loadI64($l11 + 1488)));
namespace\__storeI64($l54, (namespace\__loadI64($l11 + 1480)));
namespace\__storeI328($l11 + 1360, 0);
F1362::run($l0, ($l11 + 1360) & 0xFFFFFFFF, ($l11 + 1008) & 0xFFFFFFFF, $l40, $l41, $l10, $l79, $l31, $l21, $l78, $l9, $l6, $l7, $l33, $l36);
continue 1;
}
B969:
$l64 = 0;
$t474 = namespace\__loadI32($l3 + 1952);
$t475 = namespace\__loadI64($l57);
$l2 = (F1219::run($l1, $l17, $t474, $t475, $l23, $l24, 45));
$l10 = (F1297::run($l1, $l2, 8208));
namespace\__storeI64($l11 + 1376, 0);
namespace\__storeI32($l11 + 1364, 0);
$l10 = $l10 & 1;
namespace\__storeI64($l11 + 1368, ($l10) ? 3 : 1);
namespace\__storeI32($l11 + 1360, ($l10) ? 1049185 : 1088715);
$l21 = (F1184::run($l1, $l2, ($l11 + 1360) & 0xFFFFFFFF, $l19, $l28, $l29, $l30));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l71 = (namespace\__loadI64($l11 + 976));
$l73 = ((($l71 >> 56) & 255)) & 31;
$l72 = (namespace\__loadI64($l11 + 968));
$l8 = (int)(($l71 < -6917529027641081856));
$l77 = ($l8) ? $l73 : $l72;
$l10 = ($l37 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l13))) { goto B1901; }
$t482 = namespace\__loadI64($l10);
$l58 = (\is_int($v64 = $l65 + $t482) ? $v64 : namespace\__add64($l65, $t482));
if ((!(($l58 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN)))) { goto B1900; }
namespace\f45(36726239, 169);
namespace\__trap();
B1901:
if (($l59)) { goto B1911; }
namespace\f85($l37);
$l71 = (namespace\__loadI64($l11 + 976));
$l73 = ((($l71 >> 56) & 255)) & 31;
$l72 = (namespace\__loadI64($l11 + 968));
B1911:
$l10 = (int)(($l71 < -6917529027641081856));
$l13 = ($l10) ? $l73 : $l72;
if ((!(($l64 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B1897; }
namespace\__storeI64($l11 + 848, $l13);
namespace\__storeI32($l11 + 844, 0);
namespace\__storeI64($l11 + 856, (($l71 === 0)) ? 0 : -5764607523034234880);
$t488 = namespace\__loadI32($l11 + 960);
namespace\__storeI32($l11 + 840, ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t488);
namespace\f521(($l11 + 112) & 0xFFFFFFFF, ($l11 + 840) & 0xFFFFFFFF, $l64, $l13, 0, 73452479);
$l58 = (namespace\__loadI64($l11 + 112));
namespace\__storeI64($l11 + 1480, $l58);
$l13 = (namespace\__loadI64($l11 + 128));
namespace\__storeI64($l11 + 1496, $l13);
$l63 = (namespace\__loadI64($l11 + 120));
namespace\__storeI64($l11 + 1488, $l63);
namespace\__storeI64($l11 + 1472, $l13);
namespace\__storeI64($l11 + 1456, $l58);
namespace\__storeI64($l11 + 1464, $l63);
if ((($l13 > 0))) { goto B1944; }
if ((($l13 !== -5764607523034234880))) { goto B1943; }
B1944:
namespace\f73(($l11 + 1456) & 0xFFFFFFFF);
B1943:
if ((($l13 < 1))) { goto B1952; }
namespace\f64(($l11 + 1480) & 0xFFFFFFFF);
B1952:
if ((((namespace\__loadI64($l11 + 976)) < 1))) { goto B1957; }
namespace\f64(($l11 + 960) & 0xFFFFFFFF);
B1957:
$l21 = (F1337::run($l1, $l17, ($l11 + 1456) & 0xFFFFFFFF, $l19, $l28, $l29, $l30));
namespace\__storeI64($l53 + 16, (namespace\__loadI64($l11 + 1472)));
namespace\__storeI64($l53 + 8, (namespace\__loadI64($l11 + 1464)));
namespace\__storeI64($l53, (namespace\__loadI64($l11 + 1456)));
namespace\__storeI328($l11 + 1008, 0);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
goto B956;
B1900:
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((!(($l64 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN)))) { continue 1; }
if ((!(($l58 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\__storeI64($l11 + 1440, $l77);
namespace\__storeI32($l11 + 1436, 0);
namespace\__storeI64($l11 + 1448, (($l71 === 0)) ? 0 : -5764607523034234880);
$t503 = namespace\__loadI32($l11 + 960);
namespace\__storeI32($l11 + 1432, ($l8) ? (($l11 + 960) & 0xFFFFFFFF) : $t503);
namespace\f521(($l11 + 136) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, $l64, $l58, 0, 73452479);
$l77 = (namespace\__loadI64($l11 + 136));
namespace\__storeI64($l11 + 1528, $l77);
$l64 = (namespace\__loadI64($l11 + 152));
namespace\__storeI64($l11 + 1544, $l64);
$l71 = (namespace\__loadI64($l11 + 144));
namespace\__storeI64($l11 + 1536, $l71);
namespace\__storeI64($l11 + 904, $l64);
namespace\__storeI64($l11 + 888, $l77);
namespace\__storeI64($l11 + 896, $l71);
if ((($l64 > 0))) { goto B2002; }
if ((($l64 !== -5764607523034234880))) { goto B2001; }
B2002:
namespace\f73(($l11 + 888) & 0xFFFFFFFF);
B2001:
if ((($l64 < 1))) { goto B2010; }
namespace\f64(($l11 + 1528) & 0xFFFFFFFF);
B2010:
namespace\__storeI64($l11 + 1520, (namespace\__loadI64($l11 + 904)));
namespace\__storeI64($l11 + 1512, (namespace\__loadI64($l11 + 896)));
namespace\__storeI64($l11 + 1504, (namespace\__loadI64($l11 + 888)));
$l31 = (F1337::run($l1, $l17, ($l11 + 1504) & 0xFFFFFFFF, $l19, $l28, $l29, $l30));
namespace\__storeI64($l53 + 16, (namespace\__loadI64($l11 + 1520)));
namespace\__storeI64($l53 + 8, (namespace\__loadI64($l11 + 1512)));
namespace\__storeI64($l53, (namespace\__loadI64($l11 + 1504)));
namespace\__storeI328($l11 + 1008, 0);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l31, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
namespace\__storeI328($l11 + 1008, 5);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l2, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l64 = $l58;
continue 1;
B1897:
break;
}
if ((($l71 < 1))) { goto B956; }
namespace\f64(($l11 + 960) & 0xFFFFFFFF);
B956:
$l13 = $l15;
if ((($l60 === 0))) { continue 1; }
if ((($l61 === 0))) { goto B2050; }
$t520 = namespace\__loadI32($l11 + 792);
$l10 = (((((namespace\__loadI64($l11 + 808)) < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t520) + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l15 === 0))) { goto B2048; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2049; }
if ((((namespace\__loadI328U($l10)) !== 194))) { goto B2049; }
if ((((namespace\__loadI328U((($l10 + 1) & 0xFFFFFFFF))) !== 173))) { goto B2049; }
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
continue 1;
}
B2050:
$l21 = 0.0;
$l2 = 4294967295;
if ((($l62 === 0))) { goto B2046; }
$t529 = namespace\__loadI32($l11 + 792);
$l10 = (((((namespace\__loadI64($l11 + 808)) < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t529) + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
if (((($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B2047; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2046; }
if ((((namespace\__loadI328U($l10)) !== 226))) { goto B2046; }
if ((((namespace\__loadI328U((($l10 + 1) & 0xFFFFFFFF))) !== 128))) { goto B2046; }
if ((((namespace\__loadI328U((($l10 + 2) & 0xFFFFFFFF))) !== 139))) { goto B2046; }
$l10 = ($l10 + 3) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 3) ? $v64 : namespace\__add64($l15, 3));
continue 1;
}
B2049:
$t539 = namespace\__loadI32($l3 + 1952);
$t540 = namespace\__loadI64($l57);
$l10 = (F1219::run($l1, $l17, $t539, $t540, $l23, $l24, 45));
$l2 = (F1297::run($l1, $l10, 8208));
namespace\__storeI64($l11 + 536, 0);
namespace\__storeI32($l11 + 524, 0);
$l2 = $l2 & 1;
namespace\__storeI64($l11 + 528, ($l2) ? 3 : 1);
namespace\__storeI32($l11 + 520, ($l2) ? 1049185 : 1088715);
$l21 = (F1184::run($l1, $l10, ($l11 + 520) & 0xFFFFFFFF, $l19, $l28, $l29, $l30));
$l2 = $l41;
$l8 = $l40;
goto B2045;
B2048:
namespace\f45(950921479, 872);
namespace\__trap();
B2047:
namespace\f45(950921479, 939);
namespace\__trap();
B2046:
$l8 = 4294967295;
$l10 = $l17;
$l13 = $l15;
B2045:
namespace\__storeI328($l11 + 376, 5);
F1362::run($l0, ($l11 + 376) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l8, $l2, $l10, $l21, $l20, $l26, $l22, $l9, $l6, $l7 & $l61, $l33, $l36);
continue 1;
}
B256:
$__bloodpdfEngineG0 = ($l11 + 1552) & 0xFFFFFFFF;
}
}
