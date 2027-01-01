<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1009 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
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
$l11 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI32($l1 + 216));
$l13 = (namespace\__loadI64($l1 + 152));
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = (namespace\__loadI64($l1 + 224));
if ((($l20 === 0))) { goto B52; }
namespace\f78(($l11 + 120) & 0xFFFFFFFF, 0, 0, 0, 1, $l20, 0, 208398733);
$l16 = (namespace\__loadI64($l11 + 136));
$l17 = (namespace\__loadI32($l11 + 120));
namespace\f78(($l11 + 96) & 0xFFFFFFFF, 0, 0, 0, 4, $l20, 0, 208398733);
$l15 = (namespace\__loadI64($l11 + 112));
$l14 = (namespace\__loadI32($l11 + 96));
namespace\f78(($l11 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l20, 0, 208398733);
$l18 = (namespace\__loadI32($l11 + 72));
$l19 = (namespace\__loadI64($l11 + 88));
B52:
namespace\__store24($l11 + 360, $l15, 0, $l14);
namespace\__store24($l11 + 336, $l19, 0, $l18);
$l21 = 65535;
$l14 = 0;
$l15 = 0;
$l22 = 0;
$l23 = 65535;
$l24 = 65535;
$l25 = 65535;
$l26 = 65535;
$l27 = 4294967295;
$l28 = 4294967295;
$l29 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === $l15))) { goto B92; }
$t11 = namespace\__loadI32($l12);
$l18 = ($l12 + 16) & 0xFFFFFFFF;
$l19 = (namespace\__loadI64($l18));
$l30 = (int)(($l19 < -6917529027641081856));
$l31 = ($l12 + 8) & 0xFFFFFFFF;
$t13 = namespace\__loadI64($l31);
$l19 = (F1747::run(($l30) ? $l12 : $t11, ($l30) ? (((($l19 >> 56) & 255)) & 31) : $t13, 0));
namespace\__storeI64((namespace\f74(($l11 + 336) & 0xFFFFFFFF, 8, 208398733)), $l19);
$l19 = (namespace\__loadI64($l18));
$t17 = namespace\__loadI64($l31);
$l18 = (int)(($l19 < -6917529027641081856));
$l19 = namespace\__add64((($l18) ? (((($l19 >> 56) & 255)) & 31) : $t17), -2);
if ((((9 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B108; }
$t19 = namespace\__loadI32($l12);
$l18 = ($l18) ? $l12 : $t19;
$t20 = ($l19 & 0xFFFFFFFF);
if ($t20 === 0) { goto B126; } elseif ($t20 === 1) { goto B123; } elseif ($t20 === 2) { goto B124; } elseif ($t20 === 3) { goto B125; } elseif ($t20 === 4) { goto B120; } elseif ($t20 === 5) { goto B108; } elseif ($t20 === 6) { goto B108; } elseif ($t20 === 7) { goto B108; } elseif ($t20 === 8) { goto B108; } elseif ($t20 === 9) { goto B119; } else { goto B126; }
B126:
$l18 = (namespace\__loadI3216U($l18));
if ((($l18 !== 25705))) { goto B130; }
$l29 = $l14;
goto B108;
B130:
if ((($l18 === 25716))) { goto B122; }
if ((($l18 === 26740))) { goto B121; }
if ((($l18 !== 29300))) { goto B108; }
$l21 = ($l15 & 0xFFFFFFFF);
goto B108;
B125:
$t26 = namespace\__loadI6432U((($l18 + 1) & 0xFFFFFFFF));
$t27 = namespace\__loadI6432U($l18);
$l19 = ($t26 << (32 & 63)) | $t27;
if ((($l19 !== 7308349836258538611))) { goto B147; }
$l27 = $l14;
goto B108;
B147:
if ((($l19 === 8315171538478069106))) { goto B118; }
if ((($l19 !== 8319100055103564899))) { goto B108; }
$l28 = $l14;
goto B108;
B124:
$l26 = (((namespace\__loadI32($l18)) === 1819112552)) ? (($l15 & 0xFFFFFFFF)) : $l26;
goto B108;
B123:
$t32 = namespace\__loadI6416U($l18);
$t33 = namespace\__loadI648U((($l18 + 2) & 0xFFFFFFFF));
$l25 = ((($t32 | ($t33 << (16 & 63))) === 6906978)) ? (($l15 & 0xFFFFFFFF)) : $l25;
goto B108;
B122:
$l24 = ($l15 & 0xFFFFFFFF);
goto B108;
B121:
$l23 = ($l15 & 0xFFFFFFFF);
goto B108;
B120:
$t34 = namespace\__loadI6432U((($l18 + 2) & 0xFFFFFFFF));
$t35 = namespace\__loadI6432U($l18);
$l19 = ($t34 << (32 & 63)) | $t35;
$l22 = (((int)(($l19 === 7955443181119365494))) | ((int)(($l19 === 8243105135445831522)))) | $l22;
goto B108;
B119:
if (((namespace\f21($l18, 1057152, 11)))) { goto B108; }
B118:
$l22 = 1;
B108:
namespace\__store24($l11 + 144, 0, 165, 1085084);
$t38 = namespace\f365(($l11 + 144) & 0xFFFFFFFF, $l12);
namespace\__storeI328((($l17 + $l14) & 0xFFFFFFFF), $t38 & 1);
$l19 = (F359::run($l2, $l12));
namespace\__storeI32((namespace\f74(($l11 + 360) & 0xFFFFFFFF, 4, 208398733)), ((($l19 & 255) === 1)) ? ((((($l19 >> 32) & 4294967295)) & 0xFFFFFFFF)) : 4294967295);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l12 = ($l12 + 24) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
B92:
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l2 = (int)(($l13 === 0));
if (($l2)) { goto B210; }
$l34 = 0;
$l35 = 0;
if (((($l7 & 1) === 0))) { goto B210; }
$l35 = ((namespace\f272($l13, 4, 208398733)) & 0xFFFFFFFF);
$l34 = $l13;
B210:
if (($l2)) { goto B222; }
if (((($l8 & 1) === 0))) { goto B222; }
$l32 = ((namespace\f272($l13, 4, 208398733)) & 0xFFFFFFFF);
$l33 = $l13;
B222:
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
if (($l2)) { goto B235; }
$l38 = 0;
$l39 = 0;
if (((($l9 & 1) === 0))) { goto B235; }
$l39 = ((F271::run($l13, 4, 208398733)) & 0xFFFFFFFF);
$l12 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
if ((($l12 === 0))) { goto B244; }
namespace\__fill($__bloodpdfEngineM, $l39, 255, $l12);
B244:
$l38 = $l13;
B235:
if ((($l2 === 0))) { goto B253; }
$l40 = 0;
goto B252;
B253:
$l40 = 0;
if (((($l10 & 1) === 0))) { goto B252; }
$l36 = ((namespace\f272($l13, 4, 208398733)) & 0xFFFFFFFF);
$l40 = ((namespace\f272($l13, 4, 208398733)) & 0xFFFFFFFF);
$l37 = $l13;
B252:
$l41 = (($l7 | $l8) | $l9) & 1;
if (($l41)) { goto B269; }
if (((($l10 & 1) === 0))) { goto B268; }
B269:
namespace\__zero24($l11 + 312);
namespace\__storeI64($l11 + 288, 0);
namespace\__storeI64($l11 + 296, 0);
namespace\__storeI64($l11 + 304, 0);
namespace\__storeI64($l11 + 264, 0);
namespace\__storeI64($l11 + 272, 0);
namespace\__storeI64($l11 + 280, 0);
$l42 = $l21 & 65535;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = ($l15 & 0xFFFFFFFF);
$l18 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l14 = (((($l12 * 28) & 0xFFFFFFFF)) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 !== $l15))) { goto B303; }
if ((((namespace\__loadI64($l11 + 280)) === 0))) { goto B306; }
namespace\f85($l44);
B306:
if ((((namespace\__loadI64($l11 + 304)) === 0))) { goto B312; }
namespace\f85($l43);
B312:
if ((((namespace\__loadI64($l11 + 328)) === 0))) { goto B268; }
namespace\f85((namespace\__loadI6432U($l11 + 312)));
goto B268;
B303:
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l30 = (namespace\__loadI32($l1 + 144));
$l12 = ($l30 + $l14) & 0xFFFFFFFF;
$l14 = ($l14 + 28) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l12));
if ((($l12 === 4294967295))) { continue 1; }
break;
}
if ((($l47 === 0))) { goto B337; }
namespace\__storeI64($l11 + 320, 0);
B337:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 4294967295))) { goto B345; }
if ((!(($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B344; }
$l14 = ($l30 + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l14 + 26) & 0xFFFFFFFF))) !== 1))) { goto B352; }
namespace\__storeI32((namespace\f74(($l11 + 312) & 0xFFFFFFFF, 4, 208398733)), $l12);
B352:
$l12 = (namespace\__loadI32((($l14 + 8) & 0xFFFFFFFF)));
continue 1;
}
B345:
$l47 = (namespace\__loadI64($l11 + 320));
$l48 = ($l47 & 0xFFFFFFFF);
if ((($l48 === 0))) { continue 1; }
$l49 = (($l5 === $l18)) ? $l6 : 0;
$l21 = (($l3 === $l18)) ? $l4 : 0;
if ((($l41 === 0))) { goto B379; }
$l12 = ($l21 + $l48) & 0xFFFFFFFF;
$l50 = ($l12 + $l49) & 0xFFFFFFFF;
$l51 = (int)(($l50 < $l12));
$l52 = (int)(($l12 < $l21));
$l31 = 4294967295;
$l18 = 0;
$l14 = (namespace\__loadI32($l11 + 312));
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B379; }
$l12 = (namespace\__loadI32($l14));
$l53 = $l12;
if (((($l7 & 1) === 0))) { goto B398; }
$l54 = ($l21 + $l18) & 0xFFFFFFFF;
if ((($l54 < $l21))) { goto B372; }
$l54 = ($l54 + 1) & 0xFFFFFFFF;
if ((($l54 === 0))) { goto B373; }
if ((!(($l53 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B374; }
namespace\__storeI32((($l35 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l54);
B398:
if (((($l8 & 1) === 0))) { goto B411; }
if (($l52)) { goto B375; }
if (($l51)) { goto B376; }
if ((!(($l53 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN)))) { goto B377; }
namespace\__storeI32((($l32 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l50);
B411:
if (((($l9 & 1) === 0))) { goto B422; }
if ((!(($l53 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B378; }
namespace\__storeI32((($l39 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l31);
B422:
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l31 = $l12;
continue 1;
}
B379:
if (((($l10 & 1) === 0))) { continue 1; }
if ((($l48 !== 1))) { goto B440; }
if ((($l47 === 0))) { goto B438; }
$l31 = (namespace\__loadI32($l11 + 312));
$l12 = (namespace\__loadI32($l31));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B439; }
$l12 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
namespace\__storeI32((($l36 + $l12) & 0xFFFFFFFF), 1);
namespace\__storeI32((($l40 + $l12) & 0xFFFFFFFF), 1);
goto B342;
B440:
if ((($l46 === 0))) { goto B456; }
namespace\__storeI64($l11 + 296, 0);
B456:
if ((($l45 === 0))) { goto B461; }
namespace\__storeI64($l11 + 272, 0);
B461:
$l46 = 0;
$l31 = (namespace\__loadI32($l11 + 312));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l46 === $l47))) { goto B478; }
$l54 = (namespace\__loadI32((($l31 + (((($l46 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l45 = $l54;
if ((!(($l45 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B477; }
$l46 = (\is_int($v64 = $l46 + 1) ? $v64 : namespace\__add64($l46, 1));
$l18 = (namespace\__loadI3216U((((($l30 + ((($l54 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
$l19 = 0;
$l14 = 0;
$l12 = (namespace\__loadI32($l11 + 288));
$l53 = (namespace\__loadI64($l11 + 296));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l19))) { goto B495; }
if ((((namespace\__loadI3216U($l12)) === ($l18 & 65535)))) { goto B500; }
$l12 = ($l12 + 2) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 1;
B500:
break;
}
$t109 = namespace\__loadI64($l11 + 272);
if (((($l19 ^ \PHP_INT_MIN) < ($t109 ^ \PHP_INT_MIN)))) { goto B473; }
namespace\f48(104199366, 412);
namespace\__trap();
B495:
namespace\__storeI3216((namespace\f74(($l11 + 288) & 0xFFFFFFFF, 2, 208398733)), $l18);
$l12 = 1;
namespace\__storeI32((namespace\f74(($l11 + 264) & 0xFFFFFFFF, 4, 208398733)), 1);
if ((!(($l45 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B343; }
goto B472;
B478:
$l53 = 0;
$l44 = (namespace\__loadI32($l11 + 264));
$l45 = (namespace\__loadI64($l11 + 272));
$l43 = (namespace\__loadI32($l11 + 288));
$l46 = (namespace\__loadI64($l11 + 296));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l53 === $l47))) { goto B342; }
$l54 = (namespace\__loadI32((($l31 + (((($l53 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l55 = $l54;
if ((!(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B476; }
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1));
$l19 = 0;
$l14 = 0;
$l18 = (namespace\__loadI3216U((((($l30 + ((($l54 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF))) & 65535;
$l12 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l46 === $l19))) { continue 2; }
if ((((namespace\__loadI3216U($l12)) !== $l18))) { goto B554; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B475; }
if ((!(($l55 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B474; }
$t127 = namespace\__loadI32((($l44 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
namespace\__storeI32((($l40 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t127);
continue 2;
B554:
$l12 = ($l12 + 2) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 1;
}
break;
}
B477:
namespace\f48(104199366, 381);
namespace\__trap();
B476:
namespace\f48(104199366, 449);
namespace\__trap();
B475:
namespace\f48(104199366, 469);
namespace\__trap();
B474:
namespace\f48(104199366, 465);
namespace\__trap();
B473:
$l14 = ((namespace\__loadI32($l11 + 264)) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = ((namespace\__loadI32($l14)) + 1) & 0xFFFFFFFF;
if ((($l12 === 0))) { goto B469; }
namespace\__storeI32($l14, $l12);
if (((($l45 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B472; }
namespace\f48(104199366, 422);
namespace\__trap();
B472:
namespace\__storeI32((($l36 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
continue 1;
}
B469:
namespace\f45(104199366, 411);
namespace\__trap();
B439:
namespace\f48(104199366, 354);
namespace\__trap();
B438:
namespace\f48(104199366, 350);
namespace\__trap();
B378:
namespace\f48(104199366, 331);
namespace\__trap();
B377:
namespace\f48(104199366, 319);
namespace\__trap();
B376:
namespace\f45(104199366, 323);
namespace\__trap();
B375:
namespace\f45(104199366, 324);
namespace\__trap();
B374:
namespace\f48(104199366, 306);
namespace\__trap();
B373:
namespace\f45(104199366, 310);
namespace\__trap();
B372:
namespace\f45(104199366, 311);
namespace\__trap();
B344:
namespace\f48(104199366, 240);
namespace\__trap();
B343:
namespace\f48(104199366, 434);
namespace\__trap();
B342:
if (((($l21 | $l49) === 0))) { continue 1; }
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { continue 2; }
$l12 = (namespace\__loadI32($l31));
$l53 = $l12;
if ((!(($l53 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B645; }
if ((((namespace\__loadI3216U((((($l30 + ((($l12 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF))) !== $l42))) { goto B651; }
if ((!(($l53 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B295; }
$l14 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l18 = ($l36 + $l14) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l18));
$l54 = ($l12 + $l21) & 0xFFFFFFFF;
if ((($l54 < $l12))) { goto B294; }
namespace\__storeI32($l18, $l54);
$l18 = ($l40 + $l14) & 0xFFFFFFFF;
$l14 = (namespace\__loadI32($l18));
$l12 = ($l14 + $l21) & 0xFFFFFFFF;
if ((($l12 < $l14))) { goto B293; }
$l14 = ($l12 + $l49) & 0xFFFFFFFF;
if ((($l14 < $l12))) { goto B292; }
namespace\__storeI32($l18, $l14);
B651:
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l31 = ($l31 + 4) & 0xFFFFFFFF;
continue 1;
B645:
break;
}
break;
}
namespace\f48(104199366, 494);
namespace\__trap();
B295:
namespace\f48(104199366, 506);
namespace\__trap();
B294:
namespace\f45(104199366, 505);
namespace\__trap();
B293:
namespace\f45(104199366, 515);
namespace\__trap();
B292:
namespace\f45(104199366, 514);
namespace\__trap();
B268:
$l15 = 0;
$l12 = 0;
$l14 = 0;
$l19 = 0;
if (($l2)) { goto B703; }
namespace\f78(($l11 + 48) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 208398733);
$l14 = (namespace\__loadI32($l11 + 48));
$l19 = (namespace\__loadI64($l11 + 64));
B703:
namespace\__store24($l11 + 240, $l19, 0, $l14);
if (($l2)) { goto B716; }
namespace\f78(($l11 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 208398733);
$l12 = (namespace\__loadI32($l11 + 24));
$l15 = (namespace\__loadI64($l11 + 40));
B716:
namespace\__storeI64($l11 + 232, $l15);
$l45 = 0;
namespace\__storeI64($l11 + 224, 0);
namespace\__storeI32($l11 + 220, 0);
namespace\__storeI32($l11 + 216, $l12);
$l2 = ($l1 + 192) & 0xFFFFFFFF;
$l31 = (namespace\__loadI32($l11 + 336));
$l56 = (namespace\__loadI64($l11 + 344));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l45 !== $l13))) { goto B737; }
if ((((namespace\__loadI64($l11 + 352)) === 0))) { goto B740; }
namespace\f85($l31);
B740:
namespace\__storeI3216($l0 + 234, $l23);
namespace\__storeI3216($l0 + 232, $l24);
namespace\__storeI3216($l0 + 230, $l25);
namespace\__storeI3216($l0 + 228, $l26);
namespace\__storeI32($l0 + 224, $l27);
namespace\__storeI32($l0 + 220, $l28);
namespace\__storeI32($l0 + 216, $l29);
namespace\__store24($l0 + 96, $l37, $l37, $l40);
namespace\__store24($l0 + 72, $l37, $l37, $l36);
namespace\__store24($l0 + 48, $l38, $l38, $l39);
namespace\__store24($l0 + 24, $l33, $l33, $l32);
namespace\__store24($l0, $l34, $l34, $l35);
namespace\__storeI328($l0 + 236, $l22 & 1);
namespace\__store24($l0 + 120, $l16, $l20, $l17);
namespace\__storeI64($l0 + 144, (namespace\__loadI64($l11 + 360)));
namespace\__storeI64($l0 + 152, (namespace\__loadI64($l11 + 368)));
namespace\__storeI64($l0 + 160, (namespace\__loadI64($l11 + 376)));
namespace\__storeI64($l0 + 168, (namespace\__loadI64($l11 + 240)));
namespace\__storeI64($l0 + 176, (namespace\__loadI64($l11 + 248)));
namespace\__storeI64($l0 + 184, (namespace\__loadI64($l11 + 256)));
namespace\__storeI64($l0 + 192, (namespace\__loadI64($l11 + 216)));
namespace\__storeI64($l0 + 200, (namespace\__loadI64($l11 + 224)));
namespace\__storeI64($l0 + 208, (namespace\__loadI64($l11 + 232)));
$__bloodpdfEngineG0 = ($l11 + 384) & 0xFFFFFFFF;
return;
B737:
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = ($l45 & 0xFFFFFFFF);
$l12 = ($t164 + ((($l30 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l12 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l12 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l55 = 0;
$l15 = 0;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l12 === 4294967295))) { goto B814; }
$l15 = -1;
$l19 = $l12;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) { goto B814; }
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l19 ^ \PHP_INT_MIN) < ($t170 ^ \PHP_INT_MIN)))) { goto B812; }
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l19 ^ \PHP_INT_MIN) < ($t172 ^ \PHP_INT_MIN)))) { goto B813; }
if (($addr = $l11 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t174 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l12 << (3 & 31)) & 0xFFFFFFFF;
$t175 = namespace\__loadI64((($t174 + $l12) & 0xFFFFFFFF));
if (($addr = $l11 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t177 = namespace\__loadI64((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l12) & 0xFFFFFFFF));
$l15 = $t175 | $t177;
B814:
namespace\__storeI64((namespace\f74(($l11 + 216) & 0xFFFFFFFF, 8, 208398733)), $l15);
if (((($l14 & 255) !== 1))) { goto B811; }
$l55 = 0;
$l15 = $l18;
if ((!(($l15 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B847; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN)))) { goto B846; }
$l55 = (namespace\__loadI64((($l31 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B847:
F978::run(($l11 + 192) & 0xFFFFFFFF, $l1, $l30, $l28);
if (($addr = $l11 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B811; }
if (($addr = $l11 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l15 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B861; }
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l53 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((namespace\__ltu64(((($l53 < -6917529027641081856)) ? (((($l53 >> 56) & 255)) & 31) : $t189), $l15))) { goto B861; }
namespace\f564($l11, $l2, $l19, $l15, 0, 208398733);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l57 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l11 + 184, $l57);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l11 + 176, $l15);
if (($addr = $l11 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l11 + 172, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l12 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l11 + 168, $l12);
$l14 = (int)(($l57 < -6917529027641081856));
$l46 = ($l14) ? (((($l57 >> 56) & 255)) & 31) : $l15;
$l14 = ($l14) ? (($l11 + 168) & 0xFFFFFFFF) : $l12;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l15 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN)))) { goto B900; }
$l12 = ($l14 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l46 !== $l15))) { goto B906; }
$l47 = $l46;
goto B899;
B906:
$l19 = (namespace\__loadI648U($l12));
if ((((32 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B912; }
if (((((((namespace\__shru64(4294981120, $l19)) & 0xFFFFFFFF)) & 1) === 0))) { goto B912; }
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
B912:
break;
}
$l47 = $l15;
goto B899;
B900:
if ((($l57 < 1))) { goto B811; }
namespace\f64(($l11 + 168) & 0xFFFFFFFF);
goto B811;
B899:
$l15 = ((($l47 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN))) ? $l46 : $l47;
$l18 = ($l47 & 0xFFFFFFFF);
$l12 = ($l14 + $l18) & 0xFFFFFFFF;
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l19))) { goto B940; }
$l53 = (namespace\__loadI648U($l12));
if ((((32 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B939; }
if (((((((namespace\__shru64(4294981120, $l53)) & 0xFFFFFFFF)) & 1) === 0))) { goto B939; }
$l15 = $l19;
B940:
if ((!(($l47 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { continue 2; }
$l55 = (F1747::run(($l14 + $l18) & 0xFFFFFFFF, (\is_int($v64 = $l15 - $l47) ? $v64 : namespace\__sub64($l15, $l47)), 1)) | $l55;
continue 2;
B939:
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
continue 1;
}
break;
}
B861:
namespace\f48(104199366, 601);
namespace\__trap();
B846:
namespace\f48(104199366, 588);
namespace\__trap();
B813:
namespace\f48(104199366, 563);
namespace\__trap();
B812:
namespace\f48(104199366, 559);
namespace\__trap();
B811:
$l45 = (\is_int($v64 = $l45 + 1) ? $v64 : namespace\__add64($l45, 1));
namespace\__storeI64((namespace\f74(($l11 + 240) & 0xFFFFFFFF, 8, 208398733)), $l55);
continue 1;
}
}
}
