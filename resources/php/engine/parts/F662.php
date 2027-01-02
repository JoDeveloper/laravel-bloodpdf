<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F662 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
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
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0;
$l48 = 0;
$l49 = 0.0;
$l50 = 0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
$l57 = 0;
$l58 = 0.0;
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
$l8 = ($__bloodpdfEngineG0 - 4704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI32($l1 + 32));
namespace\__storeI64($l1 + 32, 0);
$l10 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 40, 0);
$l11 = (namespace\__loadI64($l1 + 48));
namespace\__storeI64($l1 + 48, 0);
$t3 = namespace\__loadI64($l0 + 1592);
$l12 = (namespace\__loadI32($l1 + 84));
$l13 = $l12;
if ((!(($l13 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B79; }
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
$l15 = ($l1 + 32) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 4656, 0);
namespace\__storeI64($l8 + 4664, 0);
namespace\__storeI64($l8 + 4672, 0);
namespace\__storeI64($l8 + 4632, 0);
namespace\__storeI64($l8 + 4640, 0);
namespace\__storeI64($l8 + 4648, 0);
namespace\__storeI64($l8 + 4608, 0);
namespace\__storeI64($l8 + 4616, 0);
namespace\__storeI64($l8 + 4624, 0);
namespace\__storeI64($l8 + 4584, 0);
namespace\__storeI64($l8 + 4592, 0);
namespace\__storeI64($l8 + 4600, 0);
namespace\__zero24($l8 + 4560);
$l16 = ((namespace\__loadI32($l0 + 1584)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64($l16 + 2936));
$l18 = (namespace\__loadI328U($l16 + 3103));
namespace\__zero24($l8 + 4536);
namespace\__storeI64($l8 + 4512, 0);
namespace\__storeI64($l8 + 4520, 0);
namespace\__storeI64($l8 + 4528, 0);
$l19 = ($l18) ? (0.0) : $l17;
$l20 = ($l0 + 2840) & 0xFFFFFFFF;
$l21 = ((($l8 + 4400) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ($l9 + (namespace\__mul32((($l22 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l22))) { goto B134; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 4288) & 0xFFFFFFFF, $l16, 112);
if ((($l11 !== 0))) { goto B138; }
F424::run(($l8 + 4288) & 0xFFFFFFFF);
B138:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
namespace\__copy($__bloodpdfEngineM, ($l8 + 4400) & 0xFFFFFFFF, ($l8 + 4288) & 0xFFFFFFFF, 112);
$l28 = ($l8 + 4632) & 0xFFFFFFFF;
$t12 = ((namespace\__loadI328U($l8 + 4506)) + 4294967289) & 0xFFFFFFFF;
if ($t12 === 0) { goto B129; } elseif ($t12 === 1) { goto B146; } elseif ($t12 === 2) { goto B147; } elseif ($t12 === 3) { goto B132; } else { goto B133; }
B147:
$l28 = ($l8 + 4584) & 0xFFFFFFFF;
goto B129;
B146:
$t13 = namespace\__loadI64($l0 + 1592);
$l29 = (namespace\__loadI32($l8 + 4484));
if ((!(($l29 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B155; }
$l16 = ((namespace\__loadI32($l0 + 1584)) + ((($l29 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l30 = (namespace\__loadI64($l0 + 2848));
$l31 = (namespace\__loadI32($l8 + 4492));
$l32 = $l31;
$l33 = 0;
$l34 = (int)(($l31 === 4294967295));
if (($l34)) { goto B169; }
if ((!(($l32 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B169; }
$l33 = (int)(((namespace\__loadI64((((((namespace\__loadI32($l20)) + ((($l31 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF))) !== 0));
B169:
$l35 = 1;
if (((namespace\__loadI328U((($l16 + 3051) & 0xFFFFFFFF))))) { goto B180; }
if (((namespace\__loadI328U($l16 + 600)))) { goto B180; }
$t27 = namespace\__loadI328U($l16 + 176);
$l35 = $l33 | $t27;
B180:
$l28 = ($l8 + 4264) & 0xFFFFFFFF;
if (($l34)) { goto B191; }
if ((!(($l32 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B191; }
$l28 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B198; }
namespace\__store24($l8 + 4680, 0, $l30, $l28);
namespace\f144(($l8 + 4680) & 0xFFFFFFFF, $l30, $l30, 3925811641);
$l28 = (namespace\__loadI32($l8 + 4680));
$l30 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l8 + 4696)), $l30, $l28);
B198:
$l28 = ($l28 + ((($l31 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 4280, (namespace\__loadI64($l28 + 520)));
namespace\__storeI64($l8 + 4272, (namespace\__loadI64($l28 + 512)));
namespace\__storeI64($l8 + 4264, (namespace\__loadI64($l28 + 504)));
$l28 = ($l28 + 504) & 0xFFFFFFFF;
B191:
namespace\__zero24($l28);
if ((($l35 === 0))) { goto B229; }
$l28 = (namespace\f249(($l8 + 4264) & 0xFFFFFFFF, 80, 3925811641));
namespace\__storeI32($l28 + 76, ($l33) ? $l31 : 4294967295);
namespace\__storeI64($l28 + 68, -4294967296);
namespace\__storeI32($l28 + 64, $l29);
$l30 = (namespace\__loadI64($l8 + 4312));
namespace\__storeI64($l28 + 24, $l30);
$l32 = (namespace\__loadI64($l8 + 4304));
namespace\__storeI64($l28 + 16, $l32);
$l36 = (namespace\__loadI64($l8 + 4296));
namespace\__storeI64($l28 + 8, $l36);
$l37 = (namespace\__loadI64($l8 + 4288));
namespace\__storeI64($l28, $l37);
namespace\__storeI64($l28 + 32, $l37);
namespace\__storeI64($l28 + 40, $l36);
namespace\__storeI64($l28 + 48, $l32);
namespace\__storeI64($l28 + 56, $l30);
$t45 = namespace\__loadI64($l8 + 4272);
namespace\__storeI64($l8 + 4272, (\is_int($v64 = $t45 + 1) ? $v64 : namespace\__add64($t45, 1)));
B229:
$l33 = (namespace\__loadI328U($l16 + 3108));
$t47 = namespace\__loadI328U($l16 + 3106);
$l31 = (F838::run($l24, $t47));
$l35 = (namespace\__loadI32($l8 + 4436));
$l29 = (namespace\__loadI32($l8 + 4432));
namespace\__storeI64($l21, 0);
$l38 = (namespace\__loadI64($l8 + 4440));
namespace\__storeI64($l21 + 8, 0);
$l39 = (namespace\__loadI64($l8 + 4448));
namespace\__storeI64($l21 + 16, 0);
$l28 = (namespace\__loadI328U($l16 + 3107));
$l32 = (namespace\__loadI64($l8 + 4616));
namespace\f442(0, 0, 0);
$l16 = $l31 & 255;
if ((($l38 !== 0))) { goto B281; }
$l24 = (F838::run($l16, $l28)) & 255;
$l23 = (F838::run($l23, $l28)) & 255;
$l38 = 0;
goto B280;
B281:
if (($l25 & 1)) { goto B291; }
$l27 = ($l16) ? $l16 : $l27;
$l26 = ((int)(($l16 !== 0))) | $l26;
B291:
if ((($l16 === 0))) { goto B297; }
if ((($l39 !== 0))) { goto B300; }
namespace\__storeI64($l8 + 4696, 0);
namespace\__storeI64($l8 + 4688, $l38);
$l35 = 0;
namespace\__storeI32($l8 + 4684, 0);
namespace\__storeI32($l8 + 4680, $l29);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l38, $l38, 3925811641);
$l39 = (namespace\__loadI64($l8 + 4696));
$l38 = (namespace\__loadI64($l8 + 4688));
$l29 = (namespace\__loadI32($l8 + 4680));
B300:
F839::run($l0, $l29, $l16, 0);
B297:
if (((($l28 & 255) === 0))) { goto B318; }
$l30 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
if (((($l38 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B278; }
$l16 = ($l30 & 0xFFFFFFFF);
if ((($l39 !== 0))) { goto B325; }
namespace\__storeI64($l8 + 4696, 0);
namespace\__storeI64($l8 + 4688, $l38);
$l35 = 0;
namespace\__storeI32($l8 + 4684, 0);
namespace\__storeI32($l8 + 4680, $l29);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l38, $l38, 3925811641);
$l39 = (namespace\__loadI64($l8 + 4696));
$l38 = (namespace\__loadI64($l8 + 4688));
$l29 = (namespace\__loadI32($l8 + 4680));
B325:
F839::run($l0, ($l29 + ((($l16 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, 0, $l28);
B318:
$l24 = 0;
$l25 = 1;
if (((($l33 & 255) !== 2))) { goto B345; }
if ((($l38 === 0))) { goto B345; }
$l16 = ($l29 + 84) & 0xFFFFFFFF;
$l33 = (namespace\__loadI32($l0 + 1592));
$l31 = (namespace\__loadI32($l0 + 1584));
$l17 = 0.0;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === $l30))) { goto B357; }
$l28 = (namespace\__loadI32($l16));
if ((($l28 >= $l33))) { goto B279; }
if ((($l30 === 0))) { goto B366; }
if (((F452::run((namespace\__loadI328U((($l31 + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3106)))) & 1)) { goto B357; }
B366:
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$t81 = namespace\__loadF64((($l16 + 4294967236) & 0xFFFFFFFF));
$l17 = $l19 + ($l17 + $t81);
$l16 = ($l16 + 112) & 0xFFFFFFFF;
if (((((F452::run((namespace\__loadI328U((($l31 + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3107)))) & 1) === 0))) { continue 1; }
break;
}
B357:
if (((((int)(($l17 > (0.0)))) === 0))) { goto B345; }
namespace\__storeI64((namespace\f69(($l8 + 4536) & 0xFFFFFFFF, 8, 3925811641)), $l32);
namespace\__storeF64((namespace\f69(($l8 + 4512) & 0xFFFFFFFF, 8, 3925811641)), $l17);
B345:
$l23 = 0;
B280:
$l40 = (namespace\__loadI64($l8 + 4272));
if (((($l40 | $l32) === 0))) { goto B130; }
$l37 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l37 === $l38))) { goto B402; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 4040) & 0xFFFFFFFF, ($l29 + (namespace\__mul32((($l37 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
if ((($l39 !== 0))) { goto B406; }
F424::run(($l8 + 4040) & 0xFFFFFFFF);
B406:
namespace\__copy($__bloodpdfEngineM, ($l8 + 4152) & 0xFFFFFFFF, ($l8 + 4040) & 0xFFFFFFFF, 112);
if ((($l40 === 0))) { goto B401; }
$l16 = 0;
$l32 = (F143::run(($l8 + 4152) & 0xFFFFFFFF, $l20));
$l31 = namespace\__mul32((($l32 & 0xFFFFFFFF)), 696);
$l30 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 0))) { goto B401; }
$l36 = (namespace\__loadI64($l0 + 2848));
if ((!(($l32 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B423; }
$t97 = namespace\__loadI32($l8 + 4264);
namespace\__copy($__bloodpdfEngineM, ($l8 + 72) & 0xFFFFFFFF, ($t97 + $l16) & 0xFFFFFFFF, 80);
$l28 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B432; }
namespace\__store24($l8 + 4680, 0, $l36, $l28);
namespace\f144(($l8 + 4680) & 0xFFFFFFFF, $l36, $l36, 3925811641);
$l28 = (namespace\__loadI32($l8 + 4680));
$l36 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l8 + 4696)), $l36, $l28);
B432:
F840::run(((($l28 + $l31) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF, ($l8 + 72) & 0xFFFFFFFF);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l16 = ($l16 + 80) & 0xFFFFFFFF;
continue 1;
B423:
break;
}
namespace\f48(1962905820, 364);
namespace\__trap();
B402:
if ((((namespace\__loadI64($l8 + 4280)) === 0))) { goto B461; }
namespace\f80((namespace\__loadI6432U($l8 + 4264)));
B461:
$l30 = (namespace\__loadI64(0 + 1299352));
$l32 = $l30 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l32 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1)))) | ($l30 & -4294967296));
namespace\f150($l29, ($l29) ? ((($l39 === 0)) ? $l38 : 0) : $l38, $l39);
namespace\__storeI6432(0 + 1299352, $l30);
continue 3;
B401:
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
namespace\f439(($l8 + 4608) & 0xFFFFFFFF, ($l8 + 4152) & 0xFFFFFFFF);
continue 1;
}
B279:
namespace\f48(1962905820, 279);
namespace\__trap();
B278:
namespace\f45(1962905820, 247);
namespace\__trap();
B155:
namespace\f48(1962905820, 82);
namespace\__trap();
B134:
$l30 = (namespace\__loadI64(0 + 1299352));
$l32 = $l30 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l32 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1)))) | ($l30 & -4294967296));
namespace\f150($l9, ($l9) ? ((($l11 === 0)) ? $l10 : 0) : $l10, $l11);
namespace\__storeI6432(0 + 1299352, $l30);
$l16 = ((namespace\__loadI32($l8 + 4656)) + 88) & 0xFFFFFFFF;
$l31 = (namespace\__loadI32($l0 + 2320));
$l32 = (namespace\__loadI64($l0 + 2328));
$l29 = ($l32 & 0xFFFFFFFF);
$l41 = 0.0;
$l30 = (namespace\__loadI64($l8 + 4664));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 0))) { goto B514; }
$l28 = (namespace\__loadI32($l16));
if ((($l28 >= $l29))) { goto B513; }
$l28 = ($l31 + ((($l28 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t116 = namespace\__loadF64($l28 + 16);
$t117 = namespace\__loadF64($l28);
$t118 = namespace\__loadF64((($l16 + 4294967232) & 0xFFFFFFFF));
$l41 = $t116 + (($l41 + $t117) + $t118);
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l16 = ($l16 + 112) & 0xFFFFFFFF;
continue 1;
}
B514:
$l28 = (namespace\__loadI32($l8 + 4632));
$l16 = ($l28 + 24) & 0xFFFFFFFF;
$l42 = 0.0;
$l40 = (namespace\__loadI64($l8 + 4640));
$l30 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 0))) { goto B540; }
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$t122 = namespace\__loadF64($l16);
$l42 = $l42 + $t122;
$l16 = ($l16 + 112) & 0xFFFFFFFF;
continue 1;
}
B540:
$l29 = (namespace\__loadI32($l8 + 4584));
$l16 = ($l29 + 24) & 0xFFFFFFFF;
$l43 = 0.0;
$l36 = (namespace\__loadI64($l8 + 4592));
$l30 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 === 0))) { goto B559; }
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$t126 = namespace\__loadF64($l16);
$l43 = $l43 + $t126;
$l16 = ($l16 + 112) & 0xFFFFFFFF;
continue 1;
}
B559:
$l16 = (namespace\__loadI32($l1 + 88));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B571; }
$t129 = namespace\__loadI64($l0 + 1592);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t129 ^ \PHP_INT_MIN)))) { goto B576; }
$l16 = ($l31 + ((($l16 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t131 = namespace\__loadF64($l16 + 48);
$l17 = (namespace\__loadF64($l16 + 80));
$l44 = $t131 + $l17;
$l45 = (namespace\__loadF64($l16 + 64));
$l46 = (namespace\__loadF64($l16 + 32));
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109)) !== 1))) { goto B589; }
$t138 = namespace\__loadF64($l0 + 3384);
namespace\__storeF64($l0 + 3384, $l44 + $t138);
B589:
$l47 = 0;
$l32 = (namespace\__loadI64($l8 + 4616));
$l34 = (int)(($l32 === 0));
if ((($l34 === 0))) { goto B600; }
$l22 = 0;
$l48 = 0;
goto B599;
B600:
$l31 = 0;
$l16 = (namespace\__loadI32($l8 + 4608));
if ((((namespace\__loadI64($l8 + 4624)) === 0))) { goto B614; }
$l22 = $l32;
goto B613;
B614:
namespace\__store24($l8 + 4680, 0, $l32, $l16);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l32, $l32, 3925811641);
namespace\__storeI32($l8 + 4612, 0);
$l30 = (namespace\__loadI64($l8 + 4696));
namespace\__storeI64($l8 + 4624, $l30);
$l22 = (namespace\__loadI64($l8 + 4688));
namespace\__storeI64($l8 + 4616, $l22);
$l16 = (namespace\__loadI32($l8 + 4680));
namespace\__storeI32($l8 + 4608, $l16);
$l31 = (int)(($l30 === 0));
B613:
$t147 = F715::run($l0, $l16, 1);
F631::run($l0, $t147 & 255);
$l30 = (\is_int($v64 = $l32 + -1) ? $v64 : namespace\__add64($l32, -1));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B598; }
$l9 = ($l30 & 0xFFFFFFFF);
if ((($l31 === 0))) { goto B644; }
namespace\__store24($l8 + 4680, 0, $l22, $l16);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l22, $l22, 3925811641);
namespace\__storeI32($l8 + 4612, 0);
namespace\__storeI64($l8 + 4624, (namespace\__loadI64($l8 + 4696)));
$l22 = (namespace\__loadI64($l8 + 4688));
namespace\__storeI64($l8 + 4616, $l22);
$l16 = (namespace\__loadI32($l8 + 4680));
namespace\__storeI32($l8 + 4608, $l16);
B644:
$l48 = (F715::run($l0, ($l16 + ((($l9 * 112) & 0xFFFFFFFF))) & 0xFFFFFFFF, 0)) & 255;
B599:
$l49 = 0.0;
$l50 = (($l40 === 0)) ? 1299584 : $l28;
$l51 = ((F837::run($l0, $l50, $l40, $l42)) & 1) ? $l42 : (0.0);
if (((((F837::run($l0, (($l36 === 0)) ? 1299584 : $l29, $l36, $l43)) & 1) === 0))) { goto B669; }
$t157 = F455::run($l0);
if (((((int)((($l43 + $l51) <= (($t157 * (0.5)) + (0.01))))) === 0))) { goto B669; }
$l49 = $l43 + (($l18) ? $l17 : (0.0));
$l47 = 1;
B669:
$l52 = 1.0;
$l17 = ((F455::run($l0)) - $l51) - $l49;
if ((($l17 < (1.0)))) { goto B680; }
if ((($l17 != $l17))) { goto B680; }
$l52 = $l17;
if ((($l17 != (1.0)))) { goto B680; }
$l52 = 1.0;
B680:
$l36 = 0;
$l28 = 0;
$l16 = 0;
$l30 = 0;
if (($l34)) { goto B696; }
namespace\f73(($l8 + 48) & 0xFFFFFFFF, 0, 0, 0, 8, $l32, 0, 3925811641);
$l16 = (namespace\__loadI32($l8 + 48));
$l30 = (namespace\__loadI64($l8 + 64));
B696:
$l53 = ($l0 + 2192) & 0xFFFFFFFF;
$l54 = $l46 + $l45;
namespace\__store24($l8 + 4016, $l30, 0, $l16);
$l24 = (namespace\__loadI32($l8 + 4608));
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l32))) { goto B716; }
if ((($l36 === $l22))) { goto B714; }
$l29 = ($l24 + (namespace\__mul32((($l36 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l29 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeF64((namespace\f69(($l8 + 4016) & 0xFFFFFFFF, 8, 3925811641)), $l17);
if (($addr = $l0 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l29 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN)))) { goto B715; }
$l9 = 1;
if (($addr = $l0 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 3107) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 2))) { goto B737; }
if (($addr = $l16 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = ((int)(((\ord($__bloodpdfEngineM[$addr])) === 2))) | $l28;
B737:
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
$l17 = $l17 + (1.0);
if (($addr = $l29 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = (\is_int($v64 = $t178 + 1) ? $v64 : namespace\__add64($t178, 1));
$l16 = 24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = ($l16 + 112) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
if (((((int)(($l30 === 0))) === 0))) { goto B758; }
$l28 = $l9;
continue 2;
B758:
if (($addr = $l29 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l31 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l16) & 0xFFFFFFFF;
$l16 = $l28;
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('e', $__bloodpdfEngineM, $addr)[1]) > $l17))) === 0))) { continue 1; }
break;
}
$l25 = 1;
$l28 = 1;
continue 1;
}
B716:
$l21 = 1;
if (($l28 & 1)) { goto B781; }
$l28 = (int)(($l49 > (0.0)));
$l55 = ($l28) ? (0.0) : $l19;
$l56 = 0;
goto B512;
B781:
$l30 = 0;
$l16 = 0;
$l36 = 0;
if (($l34)) { goto B792; }
namespace\f73(($l8 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l32, 0, 3925811641);
$l16 = (namespace\__loadI32($l8 + 24));
$l36 = (namespace\__loadI64($l8 + 40));
B792:
namespace\__store24($l8 + 3992, $l36, 0, $l16);
$l46 = $l52 - $l19;
$l16 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 === $l30))) { goto B808; }
if ((($l22 === $l30))) { goto B807; }
$l17 = (F841::run($l16, $l46));
namespace\__storeF64((namespace\f69(($l8 + 3992) & 0xFFFFFFFF, 8, 3925811641)), $l19 + $l17);
$l16 = ($l16 + 112) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B808:
$l30 = 0;
$l16 = 0;
$l36 = 0;
if (($l34)) { goto B827; }
namespace\f73($l8, 0, 0, 0, 8, $l32, 0, 3925811641);
$l16 = (namespace\__loadI32($l8));
$l36 = (namespace\__loadI64($l8 + 16));
B827:
namespace\__store24($l8 + 3968, $l36, 0, $l16);
$l10 = (namespace\__loadI64($l8 + 4000));
$l21 = (namespace\__loadI32($l8 + 3992));
$l16 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l32 !== $l30))) { goto B847; }
$l11 = (\is_int($v64 = $l32 + -1) ? $v64 : namespace\__add64($l32, -1));
$l52 = $l52 + (0.02);
$l16 = ($l32 & 0xFFFFFFFF);
$l28 = ((($l16 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l16 = (((((($l16 * 112) & 0xFFFFFFFF)) + $l24) & 0xFFFFFFFF) + 4294967208) & 0xFFFFFFFF;
$l56 = (namespace\__loadI32($l8 + 3968));
$l57 = (namespace\__loadI64($l8 + 3976));
$l36 = $l32;
$l46 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l36;
if ((($l30 === 0))) { goto B864; }
if (((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B863; }
namespace\f48(1962905820, 752);
namespace\__trap();
B864:
if ((((namespace\__loadI64($l8 + 4008)) === 0))) { goto B873; }
namespace\f80($l21);
B873:
$l46 = 0.0;
$l28 = (int)(($l49 > (0.0)));
$l55 = ($l28) ? (0.0) : $l19;
$l21 = (int)(((namespace\__loadI64($l8 + 3984)) === 0));
if ((($l57 === 0))) { goto B512; }
$l17 = (namespace\__loadF64($l56)) - $l55;
if (((((int)(($l17 >= (0.0)))) === 0))) { goto B511; }
$l46 = 0.0;
if ((($l17 == (0.0)))) { goto B511; }
$l46 = $l17;
goto B511;
B863:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B903; }
$l37 = (namespace\__loadI64($l0 + 1592));
$l31 = (namespace\__loadI32((($l16 + 60) & 0xFFFFFFFF)));
if ((!(($l31 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B902; }
$l36 = (\is_int($v64 = $l30 + -1) ? $v64 : namespace\__add64($l30, -1));
$l9 = ($l21 + $l28) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64($l9));
$l29 = (namespace\__loadI32($l0 + 1584));
$l31 = (namespace\__loadI328U((($l29 + ((($l31 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3107));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B923; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B901; }
$l33 = (namespace\__loadI32((($l16 + 172) & 0xFFFFFFFF)));
if ((!(($l33 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B900; }
$l35 = (F452::run($l31));
$l33 = (namespace\__loadI328U((($l29 + ((($l33 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3106));
$l29 = (F452::run($l33));
if (((($l31 & 255) === 2))) { goto B921; }
if ((((($l35 | $l29) & 1) === 0))) { goto B922; }
$l46 = $l17;
if (((($l33 & 255) === 2))) { goto B920; }
goto B896;
B923:
if (((($l31 & 255) !== 2))) { goto B897; }
if (((((int)(($l43 > (0.0)))) === 0))) { goto B897; }
$l46 = $l43 + $l17;
if (((((int)(($l46 <= $l52))) === 0))) { goto B897; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B899; }
namespace\__storeF64((($l56 + $l28) & 0xFFFFFFFF), $l46);
goto B897;
B922:
if (((($l33 & 255) !== 2))) { goto B897; }
goto B898;
B921:
if ((((($l35 | $l29) & 1) === 0))) { goto B898; }
B920:
$t231 = namespace\__loadF64($l16);
$l46 = $l19 + $t231;
goto B896;
B903:
namespace\f48(1962905820, 762);
namespace\__trap();
B902:
namespace\f48(1962905820, 756);
namespace\__trap();
B901:
namespace\f48(1962905820, 779);
namespace\__trap();
B900:
namespace\f48(1962905820, 773);
namespace\__trap();
B899:
namespace\f48(1962905820, 884);
namespace\__trap();
B898:
$t232 = namespace\__loadF64($l16);
$l46 = $l46 + ($l19 + $t232);
if (((((int)(($l46 <= $l52))) === 0))) { goto B989; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B988; }
if ((($l17 > $l46))) { goto B986; }
if ((($l46 != $l46))) { goto B986; }
$l55 = $l46;
if ((($l17 != $l46))) { goto B985; }
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
goto B985;
B989:
$t238 = namespace\__loadF64((($l9 + 8) & 0xFFFFFFFF));
$l17 = $l17 + $t238;
if (((((int)(($l17 <= $l52))) === 0))) { goto B896; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B987; }
namespace\__storeF64((($l56 + $l28) & 0xFFFFFFFF), $l17);
goto B896;
B988:
namespace\f48(1962905820, 833);
namespace\__trap();
B987:
namespace\f48(1962905820, 846);
namespace\__trap();
B986:
$l55 = $l17;
B985:
namespace\__storeF64((($l56 + $l28) & 0xFFFFFFFF), $l55);
goto B896;
B897:
$l46 = $l17;
B896:
$l28 = ($l28 + 4294967288) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967184) & 0xFFFFFFFF;
continue 1;
}
B847:
if ((($l10 === $l30))) { goto B1033; }
$l17 = (namespace\__loadF64($l16));
namespace\__storeF64((namespace\f69(($l8 + 3968) & 0xFFFFFFFF, 8, 3925811641)), $l17);
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
B1033:
break;
}
namespace\f48(1962905820, 736);
namespace\__trap();
B807:
namespace\f48(1962905820, 722);
namespace\__trap();
B715:
namespace\f48(1962905820, 658);
namespace\__trap();
B714:
namespace\f48(1962905820, 638);
namespace\__trap();
B598:
namespace\f48(1962905820, 566);
namespace\__trap();
B576:
namespace\f48(1962905820, 527);
namespace\__trap();
B571:
namespace\f48(1962905820, 502);
namespace\__trap();
B513:
namespace\f48(1962905820, 444);
namespace\__trap();
B512:
if ((($l34 === 0))) { goto B1070; }
$l57 = 0;
$l46 = 0.0;
goto B510;
B1070:
$l57 = 0;
if ((($l22 === 0))) { goto B507; }
$t246 = namespace\__loadF64($l24 + 24);
$l46 = (($l28) ? $l19 : (0.0)) + $t246;
B511:
if (($l34)) { goto B510; }
if ((($l40 !== 0))) { goto B510; }
if (($l27 & 255)) { goto B510; }
if ((($l22 === 0))) { goto B508; }
$t251 = namespace\__loadI64($l0 + 1592);
$l16 = (namespace\__loadI32($l24 + 84));
if ((!(($l16 ^ \PHP_INT_MIN) < ($t251 ^ \PHP_INT_MIN)))) { goto B509; }
$l16 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3106));
$l27 = ((F452::run($l16)) & 1) ? $l16 : 0;
B510:
if (((((F452::run($l27)) & 1) === 0))) { goto B1102; }
F631::run($l0, $l27);
B1102:
$l17 = 0.0;
if ((((namespace\__loadI64($l8 + 4544)) === 0))) { goto B1110; }
if ((((namespace\__loadI64((namespace\__loadI32($l8 + 4536)))) !== 0))) { goto B1110; }
if ((((namespace\__loadI64($l8 + 4520)) === 0))) { goto B1109; }
$l17 = (namespace\__loadF64((namespace\__loadI32($l8 + 4512))));
B1110:
$l16 = 0;
if (($l34)) { goto B1128; }
if ((($l22 === 0))) { goto B1126; }
$t270 = namespace\__loadI64($l0 + 1592);
$l31 = (namespace\__loadI32($l24 + 84));
if ((!(($l31 ^ \PHP_INT_MIN) < ($t270 ^ \PHP_INT_MIN)))) { goto B1127; }
$l16 = 1;
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l31 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3108)) === 2))) { goto B1128; }
$t276 = namespace\__loadF64($l24 + 24);
if ((($l46 > (($l19 + $t276) + (0.5))))) { goto B1128; }
$l16 = 0;
B1128:
$l52 = $l41 + $l54;
$l58 = (namespace\f440($l0));
$l31 = 1;
if (($l16)) { goto B1153; }
if (($l34)) { goto B1153; }
if (((((int)(($l17 <= (0.0)))) === 0))) { goto B1153; }
if ((($l22 === 0))) { goto B1152; }
$l31 = (F842::run($l0, $l24, $l58 - (($l42 + ($l19 + $l52)) + $l49))) ^ 1;
B1153:
if (((namespace\__loadI328U($l0 + 3494)))) { goto B1165; }
$l52 = $l42 + $l52;
if (((((int)(($l17 > (0.0)))) === 0))) { goto B1171; }
$t287 = namespace\f440($l0);
if (((($l52 + $l17) > ($t287 + (0.02))))) { goto B1170; }
B1171:
$t289 = namespace\f440($l0);
if (((((int)((($l52 + $l46) > ($t289 + (0.02))))) === 0))) { goto B1165; }
if (($l16)) { goto B1170; }
if (((($l31 & 1) === 0))) { goto B1165; }
if ((($l42 > (0.0)))) { goto B1170; }
if ((($l41 > (0.0)))) { goto B1170; }
$t295 = F455::run($l0);
if (((((int)((($l54 + $l46) <= ($t295 + (0.02))))) === 0))) { goto B1165; }
B1170:
F453::run($l0);
B1165:
$l16 = (namespace\__loadI32($l0 + 3448));
$t298 = F443::run($l0);
$t299 = namespace\__loadF64($l0 + 3368);
$l17 = $t298 + $t299;
F444::run($l0, $l1, $l16, $l17);
F445::run($l0, $l1, $l16, $l2, $l17);
F843::run($l0, ($l8 + 4656) & 0xFFFFFFFF, $l2, 0);
$t300 = namespace\__loadI32($l0 + 1584);
$t301 = namespace\__loadI64($l0 + 1592);
$t302 = namespace\__loadI32($l0 + 2320);
$t303 = namespace\__loadI64($l0 + 2328);
$t304 = namespace\__loadI32($l0 + 2840);
$l30 = (namespace\__loadI64($l0 + 2848));
$l33 = (F438::run($l1, $t300, $t301, $t302, $t303, (($l30 === 0)) ? 1299584 : $t304, $l30));
namespace\__storeI328($l8 + 3967, (namespace\__loadI328U($l0 + 3494)));
$l16 = (namespace\__loadI32($l0 + 3448));
namespace\__storeI32($l8 + 3960, $l16);
$l17 = (namespace\__loadF64($l0 + 3368));
namespace\__storeF64($l8 + 3952, $l17);
$t310 = namespace\__loadI64($l0 + 2872);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t310 ^ \PHP_INT_MIN)))) { goto B1220; }
$l30 = (namespace\__loadI64((((namespace\__loadI32($l0 + 2864)) + ((($l16 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600));
namespace\__storeF64($l0 + 3368, $l19 + ($l54 + $l17));
namespace\__storeI328($l8 + 3943, 1);
namespace\__storeI64($l8 + 3944, $l30);
F844::run($l0, $l50, $l40, $l2, $l19, 1, 0);
namespace\__zero24($l8 + 3912);
namespace\__storeI64($l8 + 3904, 0);
$l52 = ($l28) ? $l19 : (0.0);
$l50 = ($l0 + 1944) & 0xFFFFFFFF;
$l59 = ($l0 + 2912) & 0xFFFFFFFF;
F644::run(($l8 + 3880) & 0xFFFFFFFF, ($l8 + 4608) & 0xFFFFFFFF);
$l34 = ($l8 + 3768) & 0xFFFFFFFF;
$l35 = ($l8 + 3680) & 0xFFFFFFFF;
$l60 = ($l8 + 3093) & 0xFFFFFFFF;
$l61 = ($l8 + 3080) & 0xFFFFFFFF;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l37 = 0;
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l27 = (namespace\__loadI32($l8 + 3884));
$l38 = (namespace\__loadI64($l8 + 3896));
$l40 = (namespace\__loadI64($l8 + 3888));
$l24 = (namespace\__loadI32($l8 + 3880));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = ($l10 & 0xFFFFFFFF);
$l28 = ($l31 << (3 & 31)) & 0xFFFFFFFF;
$l16 = (($l31 * 120) & 0xFFFFFFFF);
$l31 = ($l31 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l28;
if ((($l32 === $l10))) { goto B1298; }
if (($addr = $l0 + 3495) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B1296; }
F660::run($l24, $l40, $l38);
$t321 = namespace\__loadI32($l8 + 3912);
$t322 = namespace\__loadI64($l8 + 3920);
$t323 = namespace\__loadI64($l8 + 3928);
F845::run($t321, $t322, $t323);
if (($l21)) { goto B1310; }
namespace\f80($l56);
B1310:
if ((((namespace\__loadI64($l8 + 4032)) === 0))) { goto B1315; }
namespace\f80((namespace\__loadI6432U($l8 + 4016)));
B1315:
if ((((namespace\__loadI64($l8 + 4528)) === 0))) { goto B1322; }
namespace\f80((namespace\__loadI6432U($l8 + 4512)));
B1322:
if (((((int)(((namespace\__loadI64($l8 + 4552)) === 0))) === 0))) { goto B1297; }
goto B506;
B1298:
F660::run($l24, $l40, $l38);
$t333 = namespace\__loadI32($l8 + 3912);
$t334 = namespace\__loadI64($l8 + 3920);
$t335 = namespace\__loadI64($l8 + 3928);
F845::run($t333, $t334, $t335);
if (($l21)) { goto B1339; }
namespace\f80($l56);
B1339:
if ((((namespace\__loadI64($l8 + 4032)) === 0))) { goto B1344; }
namespace\f80((namespace\__loadI6432U($l8 + 4016)));
B1344:
if ((((namespace\__loadI64($l8 + 4528)) === 0))) { goto B1351; }
namespace\f80((namespace\__loadI6432U($l8 + 4512)));
B1351:
if ((((namespace\__loadI64($l8 + 4552)) === 0))) { goto B506; }
B1297:
$l31 = (namespace\__loadI32($l8 + 4536));
goto B1292;
B1296:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1288; }
if ((($l38 !== 0))) { goto B1368; }
namespace\__storeI64($l8 + 4696, 0);
namespace\__storeI64($l8 + 4688, $l40);
$l27 = 0;
namespace\__storeI32($l8 + 4684, 0);
namespace\__storeI32($l8 + 4680, $l24);
F646::run(($l8 + 4680) & 0xFFFFFFFF, $l40, $l40, 3925811641);
$l38 = (namespace\__loadI64($l8 + 4696));
$l40 = (namespace\__loadI64($l8 + 4688));
$l24 = (namespace\__loadI32($l8 + 4680));
B1368:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l28 = ($l24 + $l16) & 0xFFFFFFFF;
if (($addr = $l28) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
namespace\__copy($__bloodpdfEngineM, ($l8 + 3761) & 0xFFFFFFFF, ($l28 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l28, 0);
$l28 = ($l29 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 120) & 0xFFFFFFFF;
$l31 = ($l31 + 1) & 0xFFFFFFFF;
if ((($l9 === 0))) { continue 1; }
break;
}
namespace\__storeI64($l8 + 3896, $l38);
namespace\__storeI64($l8 + 3888, $l40);
namespace\__storeI32($l8 + 3880, $l24);
namespace\__storeI32($l8 + 3884, $l27);
namespace\__copy($__bloodpdfEngineM, ($l8 + 3648) & 0xFFFFFFFF, $l34, 112);
if (($addr = $l0 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 3732) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l16 ^ \PHP_INT_MIN) < ($t353 ^ \PHP_INT_MIN)))) { goto B1289; }
if (($addr = $l0 + 1584) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 3108) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l65 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l16 + 3107) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l66 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l16 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\ord($__bloodpdfEngineM[$addr]));
$l36 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((($l36 !== 0))) { goto B1423; }
$l67 = 0;
if (((((((int)(((namespace\__loadI64($l8 + 4640)) === 0))) | $l26) & 1) === 0))) { goto B1422; }
B1423:
$l67 = (F452::run($l9));
B1422:
if ((($l57 === 0))) { goto B1436; }
if ((!(($l36 ^ \PHP_INT_MIN) < ($l57 ^ \PHP_INT_MIN)))) { goto B1287; }
$l42 = (namespace\__loadF64((($l56 + (($l31 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B1435;
B1436:
if (($addr = $l8 + 3672) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t367 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $l19 + $t367;
B1435:
if (($addr = $l8 + 4544) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l30 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l30 = ((($l30 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l30;
if (($addr = $l8 + 4536) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l31 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l28 = ($l11 & 0xFFFFFFFF);
$l16 = ($l31 + (($l28 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l30 !== $l11))) { goto B1461; }
$l11 = $l30;
goto B1458;
B1461:
$l22 = (namespace\__loadI64($l16));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B1467; }
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B1467:
break;
}
if ((($l22 !== $l36))) { goto B1458; }
$t374 = namespace\__loadI64($l8 + 4520);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t374 ^ \PHP_INT_MIN)))) { goto B1286; }
$l17 = (namespace\__loadF64((((namespace\__loadI32($l8 + 4512)) + (($l28 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l42 > $l17))) { goto B1458; }
if ((($l17 != $l17))) { goto B1458; }
if ((($l42 == $l17))) { goto B1491; }
$l42 = $l17;
goto B1458;
B1491:
$l42 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l42))[1]))))[1];
B1458:
if (($addr = $l8 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l30 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l16 = (int)(($l30 === 0));
if ((($l16 === 0))) { goto B1500; }
$l68 = 0;
goto B1499;
B1500:
$l68 = (F693::run($l0));
B1499:
$l28 = 1;
if (($addr = $l8 + 3672) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((($l65 & 255) === 2))) { goto B1517; }
$l28 = $l68 | ((int)(($l42 > (($l19 + $l17) + (0.5)))));
B1517:
$l41 = $l17;
$l42 = $l42 - $l55;
if ((($l17 > $l42))) { goto B1523; }
$l41 = $l17;
if ((($l42 != $l42))) { goto B1523; }
if ((($l17 == $l42))) { goto B1530; }
$l41 = $l42;
goto B1523;
B1530:
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l42))[1]) & (\unpack('q', \pack('e', $l17))[1]))))[1];
B1523:
$l42 = (namespace\f440($l0));
if (($addr = $l0 + 3494) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t390 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 3967) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t391 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $l16 & ($t390 | $t391);
$l65 = 1;
$l68 = (F846::run(($l8 + 3648) & 0xFFFFFFFF));
if (((($l68 & 1) === 0))) { goto B1546; }
$t394 = namespace\f440($l0);
$l65 = (F842::run($l0, ($l8 + 3648) & 0xFFFFFFFF, $t394 - $l49)) ^ 1;
B1546:
if (($l16)) { goto B1290; }
if ((((($l67 | ((((int)((($l49 + $l41) <= ($l42 + (0.02))))) ^ 4294967295) & ($l28 | $l65))) & 1) === 0))) { goto B1290; }
$l16 = 0;
if ((($l47 === 0))) { goto B1560; }
$l16 = ((int)(($l30 !== 0))) | ((int)(($l51 > (0.0))));
B1560:
if (((($l25 & ((int)(($l37 !== 0)))) !== 1))) { goto B1565; }
$t400 = namespace\__loadI32($l8 + 3912);
$t401 = namespace\__loadI64($l8 + 3920);
F847::run($l0, $t400, $t401, $l36, $l19);
B1565:
F848::run($l0, ($l8 + 3648) & 0xFFFFFFFF, $l18, $l30, $l16);
$t402 = namespace\__loadI32($l8 + 4632);
$l30 = (namespace\__loadI64($l8 + 4640));
$t404 = namespace\__loadI32($l8 + 4584);
$l22 = (namespace\__loadI64($l8 + 4592));
F804::run($l0, $l1, (($l30 === 0)) ? 1299584 : $t402, $l30, (($l22 === 0)) ? 1299584 : $t404, $l22, $l2, $l19, $l51, $l47, $l33, $l18, $l45, ($l8 + 3960) & 0xFFFFFFFF, ($l8 + 3952) & 0xFFFFFFFF, ($l8 + 3944) & 0xFFFFFFFF, ($l8 + 3943) & 0xFFFFFFFF, ($l8 + 3904) & 0xFFFFFFFF, ($l67 & 1) ? $l9 : 0, $l3, $l4, $l5, $l6, $l7);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { goto B1291; }
$t408 = namespace\__loadI32($l8 + 3680);
$t409 = namespace\__loadI64($l8 + 3688);
$t410 = namespace\__loadI64($l8 + 3696);
namespace\f442($t408, $t409, $t410);
F660::run($l24, $l40, $l38);
$t411 = namespace\__loadI32($l8 + 3912);
$t412 = namespace\__loadI64($l8 + 3920);
$t413 = namespace\__loadI64($l8 + 3928);
F845::run($t411, $t412, $t413);
if (($l21)) { goto B1592; }
namespace\f80($l56);
B1592:
if ((((namespace\__loadI64($l8 + 4032)) === 0))) { goto B1597; }
namespace\f80((namespace\__loadI6432U($l8 + 4016)));
B1597:
if ((((namespace\__loadI64($l8 + 4528)) === 0))) { goto B1604; }
namespace\f80((namespace\__loadI6432U($l8 + 4512)));
B1604:
if ((((namespace\__loadI64($l8 + 4552)) === 0))) { goto B506; }
B1292:
namespace\f80($l31);
goto B506;
B1291:
namespace\__storeI328($l8 + 3967, 1);
B1290:
$l42 = (namespace\f440($l0));
if (((($l68 & 1) === 0))) { goto B1622; }
$l16 = (F636::run(($l8 + 3648) & 0xFFFFFFFF, $l14, $l59));
if (((((int)((($l49 + ($l52 + $l17)) <= ($l42 + (0.02))))) === 0))) { goto B1284; }
if (($l16 & 1)) { goto B1284; }
B1622:
if (($addr = $l8 + 3943) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$t428 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l8 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l30 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
F806::run($l0, ($l8 + 3648) & 0xFFFFFFFF, $t428, $l30, $l18, $l51);
if (($addr = $l0 + 3448) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$t431 = F611::run($l0);
$t432 = F443::run($l0);
if (($addr = $l0 + 3368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t433 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 3656) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t434 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F612::run(($l8 + 3648) & 0xFFFFFFFF, $l2 + $t431, ($t432 + $t433) - $t434, $l50, $l20);
F613::run($l0, ($l8 + 3648) & 0xFFFFFFFF, $l9);
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l9 ^ \PHP_INT_MIN) < ($t435 ^ \PHP_INT_MIN)))) { goto B1285; }
if (($addr = $l8 + 3672) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l46 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (((($l25 & 1) === 0))) { goto B1272; }
$l69 = (namespace\__loadI64((((namespace\__loadI32($l0 + 2864)) + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600));
if (((((int)(($l64 === 0))) === 0))) { goto B1661; }
$l64 = 0;
$l37 = 0;
goto B1273;
B1661:
$l17 = (namespace\__loadF64($l8 + 3656));
$l41 = $l46 + $l17;
$l37 = 0;
$l28 = 0;
$l22 = $l64;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l64 !== $l30))) { goto B1677; }
$l64 = $l22;
goto B1273;
B1677:
if ((($l63 === $l30))) { goto B1283; }
$l16 = ((namespace\__loadI32($l8 + 3912)) + $l28) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64((($l16 + 112) & 0xFFFFFFFF)));
if ((!(($l36 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1685; }
$l31 = ($l16 + 148) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l31)) !== 1))) { goto B1692; }
namespace\__storeF64($l8 + 3640, $l46);
namespace\__storeF64($l8 + 3624, $l17);
namespace\__storeF64($l8 + 3632, (namespace\__loadF64((($l16 + 16) & 0xFFFFFFFF))));
namespace\__storeF64($l8 + 3616, (namespace\__loadF64((($l16 + 120) & 0xFFFFFFFF))));
namespace\__zero24($l8 + 72);
F661::run(($l8 + 3504) & 0xFFFFFFFF, $l16, ($l8 + 3616) & 0xFFFFFFFF, ($l8 + 3616) & 0xFFFFFFFF, 0, (int)(($l10 === $l22)), ($l8 + 72) & 0xFFFFFFFF, $l14, $l53, $l20);
$l22 = (namespace\__loadI64($l8 + 3688));
namespace\f439($l35, ($l8 + 3504) & 0xFFFFFFFF);
namespace\__storeI64((($l16 + 136) & 0xFFFFFFFF), $l22);
namespace\__storeI64((($l16 + 128) & 0xFFFFFFFF), $l69);
namespace\__storeI32((($l16 + 144) & 0xFFFFFFFF), $l9);
namespace\__storeI328($l31, 0);
namespace\__storeI328((($l16 + 149) & 0xFFFFFFFF), 0);
$l37 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
goto B1685;
B1692:
if (((namespace\__loadI328U((($l16 + 149) & 0xFFFFFFFF))))) { goto B1685; }
$l70 = (namespace\__loadI64($l0 + 2872));
$l31 = (namespace\__loadI32((($l16 + 144) & 0xFFFFFFFF)));
$l39 = $l31;
if ((!(($l39 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B1685; }
$l71 = (namespace\__loadI64((($l16 + 128) & 0xFFFFFFFF)));
$l68 = (namespace\__loadI32($l0 + 2864));
$l65 = (($l31 * 920) & 0xFFFFFFFF);
$l31 = ($l68 + $l65) & 0xFFFFFFFF;
$l72 = (namespace\__loadI64($l31 + 600));
if ((!(($l71 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { goto B1685; }
$l73 = (namespace\__loadI64((($l16 + 136) & 0xFFFFFFFF)));
$l67 = (namespace\__loadI32($l31 + 592));
$l31 = namespace\__mul32((($l71 & 0xFFFFFFFF)), 112);
$l74 = ($l67 + $l31) & 0xFFFFFFFF;
$t464 = namespace\__loadI64($l74 + 40);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t464 ^ \PHP_INT_MIN)))) { goto B1685; }
$t466 = namespace\__loadI32($l74 + 32);
$l74 = namespace\__mul32((($l73 & 0xFFFFFFFF)), 112);
$t467 = namespace\__loadF64((($t466 + $l74) & 0xFFFFFFFF) + 8);
$l42 = $l41 - $t467;
if (((((int)(($l42 >= (0.0)))) === 0))) { goto B1748; }
if ((($l42 != (0.0)))) { goto B1747; }
B1748:
$l42 = 0.0;
B1747:
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B1760; }
namespace\__store24($l8 + 4680, 0, $l70, $l68);
F619::run(($l8 + 4680) & 0xFFFFFFFF, $l70, $l70, 3925811641);
$l68 = (namespace\__loadI32($l8 + 4680));
$l70 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l8 + 4696)), $l70, $l68);
$l67 = ($l68 + $l65) & 0xFFFFFFFF;
$l72 = (namespace\__loadI64($l67 + 600));
$l67 = (namespace\__loadI32($l67 + 592));
B1760:
if ((!(($l71 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { goto B1282; }
$l68 = ($l68 + $l65) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l68 + 608)) !== 0))) { goto B1786; }
namespace\__store24($l8 + 4680, 0, $l72, $l67);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l72, $l72, 3925811641);
$l67 = (namespace\__loadI32($l8 + 4680));
$l70 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l68 + 592, (namespace\__loadI64($l8 + 4696)), $l70, $l67);
B1786:
$l68 = ($l67 + $l31) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l68 + 40));
if ((!(($l73 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B1281; }
$l67 = (namespace\__loadI32($l68 + 32));
if ((((namespace\__loadI64($l68 + 48)) !== 0))) { goto B1813; }
namespace\__store24($l8 + 4680, 0, $l70, $l67);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l70, $l70, 3925811641);
$l67 = (namespace\__loadI32($l8 + 4680));
$l70 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l68 + 32, (namespace\__loadI64($l8 + 4696)), $l70, $l67);
B1813:
namespace\__storeF64((($l67 + $l74) & 0xFFFFFFFF) + 24, $l42);
if ((($l10 !== $l22))) { goto B1685; }
$l22 = (namespace\__loadI64($l0 + 1592));
$l16 = (namespace\__loadI32((($l16 + 84) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1280; }
$l68 = (namespace\__loadI32($l0 + 1584));
$l16 = ($l68 + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 3488, (namespace\__loadI64($l16 + 2752)));
namespace\__storeI32($l8 + 3496, (namespace\__loadI32($l16 + 2760)));
namespace\__storeI3216($l8 + 3484, (namespace\__loadI3216U($l16 + 2765)));
namespace\__storeI328($l8 + 3486, (namespace\__loadI328U($l16 + 2767)));
$l16 = (namespace\__loadI328U($l16 + 2764));
if ((($l16 < 2))) { goto B1685; }
$t502 = namespace\__loadI64($l0 + 2872);
if ((!(($l39 ^ \PHP_INT_MIN) < ($t502 ^ \PHP_INT_MIN)))) { goto B1279; }
$l67 = ((namespace\__loadI32($l0 + 2864)) + $l65) & 0xFFFFFFFF;
$t505 = namespace\__loadI64($l67 + 600);
if ((!(($l71 ^ \PHP_INT_MIN) < ($t505 ^ \PHP_INT_MIN)))) { goto B1278; }
$l67 = ((namespace\__loadI32($l67 + 592)) + $l31) & 0xFFFFFFFF;
$t508 = namespace\__loadI64($l67 + 40);
if ((!(($l73 ^ \PHP_INT_MIN) < ($t508 ^ \PHP_INT_MIN)))) { goto B1277; }
$t511 = namespace\__loadI32((((namespace\__loadI32($l67 + 32)) + $l74) & 0xFFFFFFFF) + 84);
F554::run(($l8 + 328) & 0xFFFFFFFF, $l68, $l22, $t511);
namespace\__storeI32($l61 + 8, (namespace\__loadI32($l8 + 3496)));
namespace\__storeI64($l61, (namespace\__loadI64($l8 + 3488)));
namespace\__storeI3216($l60, (namespace\__loadI3216U($l8 + 3484)));
namespace\__storeI328($l60 + 2, (namespace\__loadI328U($l8 + 3486)));
namespace\__storeI328($l8 + 3092, $l16);
$l68 = (F134::run($l14, ($l8 + 328) & 0xFFFFFFFF));
$l22 = (namespace\__loadI64($l0 + 2872));
if ((!(($l39 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1276; }
$l16 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B1889; }
namespace\__store24($l8 + 4680, 0, $l22, $l16);
F619::run(($l8 + 4680) & 0xFFFFFFFF, $l22, $l22, 3925811641);
$l16 = (namespace\__loadI32($l8 + 4680));
$l22 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l8 + 4696)), $l22, $l16);
B1889:
$l16 = ($l16 + $l65) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l16 + 600));
if ((!(($l71 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1275; }
$l65 = (namespace\__loadI32($l16 + 592));
if ((((namespace\__loadI64($l16 + 608)) !== 0))) { goto B1915; }
namespace\__store24($l8 + 4680, 0, $l22, $l65);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l22, $l22, 3925811641);
$l65 = (namespace\__loadI32($l8 + 4680));
$l22 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l16 + 592, (namespace\__loadI64($l8 + 4696)), $l22, $l65);
B1915:
$l16 = ($l65 + $l31) & 0xFFFFFFFF;
$l22 = (namespace\__loadI64($l16 + 40));
if ((!(($l73 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1274; }
$l31 = (namespace\__loadI32($l16 + 32));
if ((((namespace\__loadI64($l16 + 48)) !== 0))) { goto B1941; }
namespace\__store24($l8 + 4680, 0, $l22, $l31);
namespace\f528(($l8 + 4680) & 0xFFFFFFFF, $l22, $l22, 3925811641);
$l31 = (namespace\__loadI32($l8 + 4680));
$l22 = (namespace\__loadI64($l8 + 4688));
namespace\__store24($l16 + 32, (namespace\__loadI64($l8 + 4696)), $l22, $l31);
B1941:
namespace\__storeI32((($l31 + $l74) & 0xFFFFFFFF) + 84, $l68);
B1685:
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
$l28 = ($l28 + 152) & 0xFFFFFFFF;
$l22 = $l63;
continue 1;
}
B1289:
namespace\f48(1962905820, 1206);
namespace\__trap();
B1288:
namespace\f48(1962905820, 1199);
namespace\__trap();
B1287:
namespace\f48(1962905820, 1248);
namespace\__trap();
B1286:
namespace\f48(1962905820, 1293);
namespace\__trap();
B1285:
namespace\f48(1962905820, 1554);
namespace\__trap();
B1284:
namespace\__copy($__bloodpdfEngineM, ($l8 + 72) & 0xFFFFFFFF, $l34, 112);
$t541 = namespace\__loadI32($l8 + 4632);
$l30 = (namespace\__loadI64($l8 + 4640));
$t543 = namespace\__loadI32($l8 + 4584);
$l36 = (namespace\__loadI64($l8 + 4592));
F800::run($l0, ($l8 + 72) & 0xFFFFFFFF, 0, $l1, (($l30 === 0)) ? 1299584 : $t541, $l30, (($l36 === 0)) ? 1299584 : $t543, $l36, $l2, $l19, $l51, $l47, $l49, $l33, $l18, $l45, ($l8 + 3960) & 0xFFFFFFFF, ($l8 + 3952) & 0xFFFFFFFF, ($l8 + 3944) & 0xFFFFFFFF, ($l8 + 3943) & 0xFFFFFFFF, ($l8 + 3904) & 0xFFFFFFFF, ($l8 + 3967) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
goto B1271;
B1283:
namespace\f48(1962905820, 1577);
namespace\__trap();
B1282:
namespace\f48(1962905820, 1743);
namespace\__trap();
B1281:
namespace\f48(1962905820, 1743);
namespace\__trap();
B1280:
namespace\f48(1962905820, 1766);
namespace\__trap();
B1279:
namespace\f48(1962905820, 1784);
namespace\__trap();
B1278:
namespace\f48(1962905820, 1784);
namespace\__trap();
B1277:
namespace\f48(1962905820, 1784);
namespace\__trap();
B1276:
namespace\f48(1962905820, 1805);
namespace\__trap();
B1275:
namespace\f48(1962905820, 1805);
namespace\__trap();
B1274:
namespace\f48(1962905820, 1805);
namespace\__trap();
B1273:
$l72 = (namespace\__loadI64($l8 + 3688));
$l70 = (\is_int($v64 = $l72 - $l37) ? $v64 : namespace\__sub64($l72, $l37));
if (((($l72 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B1270; }
$l29 = ((namespace\__loadI32($l8 + 4016)) + $l29) & 0xFFFFFFFF;
$l41 = $l46 + (1.0);
$l39 = 0;
$l31 = (namespace\__loadI32($l8 + 3680));
$l22 = (namespace\__loadI64($l8 + 4024));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l71 = ((($l72 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN))) ? $l39 : $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l37 = $l39;
if ((($l37 === $l70))) { goto B2039; }
if ((($l37 === $l71))) { goto B1263; }
$l39 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
$l28 = ($l31 + (namespace\__mul32((($l37 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64($l28 + 24));
if (((((int)(($l17 > $l41))) === 0))) { continue 1; }
$l42 = $l17 + (-1.0);
$l17 = 0.0;
$l16 = $l29;
$l30 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l30 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B2057; }
if (((((int)(($l17 < $l42))) === 0))) { goto B2057; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B1262; }
$t557 = namespace\__loadF64($l16);
$l17 = (((($l36 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l19 : (0.0)) + ($l17 + $t557);
$l16 = ($l16 + 8) & 0xFFFFFFFF;
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
continue 1;
}
B2057:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$t559 = namespace\__loadI32($l0 + 2840);
$l63 = (namespace\__loadI64($l0 + 2848));
F446::run(($l8 + 296) & 0xFFFFFFFF, $l28, $l53, (($l63 === 0)) ? 1299584 : $t559, $l63);
namespace\__zero24($l8 + 72);
F661::run(($l8 + 184) & 0xFFFFFFFF, $l28, $l28, ($l8 + 296) & 0xFFFFFFFF, 1, 1, ($l8 + 72) & 0xFFFFFFFF, $l14, $l53, $l20);
$l17 = (namespace\__loadF64($l28));
$l16 = (namespace\f249(($l8 + 3912) & 0xFFFFFFFF, 152, 3925811641));
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 184) & 0xFFFFFFFF, 112);
namespace\__storeI32($l16 + 144, $l9);
namespace\__storeF64($l16 + 120, $l17);
namespace\__storeI64($l16 + 112, $l30);
namespace\__storeI3216($l16 + 148, 256);
namespace\__storeI64($l16 + 136, $l37);
namespace\__storeI64($l16 + 128, $l69);
$t563 = namespace\__loadI64($l8 + 3920);
$l62 = (\is_int($v64 = $t563 + 1) ? $v64 : namespace\__add64($t563, 1));
namespace\__storeI64($l8 + 3920, $l62);
$l63 = $l62;
$l64 = $l62;
continue 1;
B2039:
break;
}
$l30 = (namespace\__loadI64($l8 + 3904));
$l37 = $l64;
B1272:
F614::run($l0, $l9, ($l8 + 3648) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3494, 0);
if (($addr = $l0 + 3368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t565 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
namespace\__storeF64($l0 + 3368, $l19 + ($l46 + $t565));
$l30 = (\is_int($v64 = $l30 + 1) ? $v64 : namespace\__add64($l30, 1));
if ((($l30 === 0))) { goto B1261; }
namespace\__storeI64($l8 + 3904, $l30);
B1271:
if (($addr = $l0 + 3495) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { continue 1; }
if (((((F452::run($l66)) & 1) === 0))) { continue 1; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B1260; }
$l30 = (namespace\__loadI64($l8 + 3904));
if (((($l25 & ((int)(($l62 !== 0)))) === 0))) { goto B2130; }
$t574 = namespace\__loadI32($l8 + 3912);
$t575 = namespace\__loadI64($l8 + 3920);
F847::run($l0, $t574, $t575, $l10, $l19);
B2130:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1259; }
$l16 = $l47 & ((int)(($l30 !== 0)));
$l24 = (namespace\__loadI32($l8 + 3880));
$l28 = ($l24 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l28)) === 0))) { goto B2140; }
F848::run($l0, ($l28 + 8) & 0xFFFFFFFF, $l18, $l30, $l16);
B2140:
$t580 = namespace\__loadI32($l8 + 4632);
$l30 = (namespace\__loadI64($l8 + 4640));
$t582 = namespace\__loadI32($l8 + 4584);
$l36 = (namespace\__loadI64($l8 + 4592));
F804::run($l0, $l1, (($l30 === 0)) ? 1299584 : $t580, $l30, (($l36 === 0)) ? 1299584 : $t582, $l36, $l2, $l19, $l51, $l16, $l33, $l18, $l45, ($l8 + 3960) & 0xFFFFFFFF, ($l8 + 3952) & 0xFFFFFFFF, ($l8 + 3944) & 0xFFFFFFFF, ($l8 + 3943) & 0xFFFFFFFF, ($l8 + 3904) & 0xFFFFFFFF, $l66, $l3, $l4, $l5, $l6, $l7);
namespace\__storeI328($l8 + 3967, 1);
$l63 = $l62;
$l64 = $l62;
$l37 = $l62;
continue 1;
B1270:
break;
}
namespace\f45(1962905820, 1829);
namespace\__trap();
B1263:
namespace\f48(1962905820, 1838);
namespace\__trap();
B1262:
namespace\f48(1962905820, 1872);
namespace\__trap();
B1261:
namespace\f45(1962905820, 1959);
namespace\__trap();
B1260:
$l23 = (F838::run($l23, $l66)) & 255;
continue 1;
B1259:
break;
}
namespace\f48(1962905820, 1998);
namespace\__trap();
B1220:
namespace\f48(1962905820, 1150);
namespace\__trap();
B1152:
namespace\f48(1962905820, 1040);
namespace\__trap();
B1127:
namespace\f48(1962905820, 992);
namespace\__trap();
B1126:
namespace\f48(1962905820, 997);
namespace\__trap();
B1109:
namespace\f48(1962905820, 980);
namespace\__trap();
B509:
namespace\f48(1962905820, 944);
namespace\__trap();
B508:
namespace\f48(1962905820, 950);
namespace\__trap();
B507:
namespace\f48(1962905820, 919);
namespace\__trap();
B506:
if (((namespace\__loadI328U($l0 + 3495)))) { goto B2211; }
$l30 = (namespace\__loadI64($l8 + 4592));
if ((($l30 === 0))) { goto B2210; }
$l17 = (namespace\f440($l0));
$l16 = (namespace\__loadI32($l8 + 4584));
$l32 = (namespace\__loadI64($l8 + 4640));
$l28 = (namespace\__loadI32($l8 + 4632));
if (((((int)(($l43 > ($l17 + (0.02))))) === 0))) { goto B2227; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B2227; }
F804::run($l0, $l1, (($l32 === 0)) ? 1299584 : $l28, $l32, $l16, $l30, $l2, $l19, $l51, 0, $l33, $l18, $l45, ($l8 + 3960) & 0xFFFFFFFF, ($l8 + 3952) & 0xFFFFFFFF, ($l8 + 3944) & 0xFFFFFFFF, ($l8 + 3943) & 0xFFFFFFFF, ($l8 + 3904) & 0xFFFFFFFF, 0, $l3, $l4, $l5, $l6, $l7);
B2227:
$t596 = namespace\__loadI64($l8 + 4648);
namespace\f150($l28, $l32, $t596);
F844::run($l0, $l16, $l30, $l2, $l19, 1, 0);
$l16 = ($l8 + 4584) & 0xFFFFFFFF;
goto B2209;
B2211:
$t597 = namespace\__loadI32($l8 + 4584);
$t598 = namespace\__loadI64($l8 + 4592);
$t599 = namespace\__loadI64($l8 + 4600);
namespace\f150($t597, $t598, $t599);
$l16 = ($l8 + 4632) & 0xFFFFFFFF;
goto B2209;
B2210:
$t600 = namespace\__loadI32($l8 + 4584);
$t601 = namespace\__loadI64($l8 + 4600);
namespace\f150($t600, 0, $t601);
$l16 = ($l8 + 4632) & 0xFFFFFFFF;
B2209:
$t602 = namespace\__loadI32($l16);
$t603 = namespace\__loadI64($l16 + 8);
$t604 = namespace\__loadI64($l16 + 16);
namespace\f150($t602, $t603, $t604);
$t605 = namespace\__loadI64($l0 + 1592);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t605 ^ \PHP_INT_MIN)))) { goto B2259; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109)) !== 1))) { goto B2263; }
namespace\__storeF64($l0 + 3384, (namespace\__loadF64($l0 + 3384)) - $l44);
B2263:
$t611 = namespace\__loadF64($l0 + 3368);
$l17 = $l44 + $t611;
namespace\__storeF64($l0 + 3368, $l17);
if (((($l33 & 1) === 0))) { goto B2274; }
$t613 = namespace\__loadI32($l8 + 3960);
$t614 = namespace\__loadF64($l8 + 3952);
$t615 = namespace\__loadI64($l8 + 3944);
$t616 = namespace\__loadI328U($l8 + 3943);
F685::run($l0, $l1, $l2, $t613, $t614, $l17, $t615, $t616, 1);
B2274:
$t617 = namespace\__loadI32($l15);
$t618 = namespace\__loadI64($l15 + 8);
$t619 = namespace\__loadI64($l15 + 16);
namespace\f442($t617, $t618, $t619);
if (((namespace\__loadI328U($l0 + 3495)))) { goto B2258; }
F843::run($l0, ($l8 + 4560) & 0xFFFFFFFF, $l2, 1);
$l16 = (F838::run($l23, $l48)) & 255;
if (((((F452::run($l16)) & 1) === 0))) { goto B2257; }
F631::run($l0, $l16);
goto B2257;
B2259:
namespace\f48(1962905820, 2098);
namespace\__trap();
B2258:
$t625 = namespace\__loadI32($l8 + 4560);
$t626 = namespace\__loadI64($l8 + 4568);
$t627 = namespace\__loadI64($l8 + 4576);
namespace\f150($t625, $t626, $t627);
B2257:
$__bloodpdfEngineG0 = ($l8 + 4704) & 0xFFFFFFFF;
return;
B133:
$t628 = namespace\__loadI64($l0 + 1592);
$l28 = (namespace\__loadI32($l8 + 4484));
if (((($l28 ^ \PHP_INT_MIN) < ($t628 ^ \PHP_INT_MIN)))) { goto B131; }
namespace\f48(1962905820, 422);
namespace\__trap();
B132:
if (($l25 & 1)) { goto B2318; }
$l16 = $l24 & 255;
$l27 = ($l16) ? $l24 : $l27;
$l26 = ((int)(($l16 !== 0))) | $l26;
B2318:
if (((($l24 & 255) === 0))) { goto B2325; }
F839::run($l0, ($l8 + 4400) & 0xFFFFFFFF, $l24, 0);
B2325:
namespace\f439(($l8 + 4608) & 0xFFFFFFFF, ($l8 + 4400) & 0xFFFFFFFF);
$l25 = 1;
$l23 = 0;
$l24 = 0;
continue 2;
B131:
$l28 = ((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l28 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3118))) ? (($l8 + 4560) & 0xFFFFFFFF) : (($l8 + 4656) & 0xFFFFFFFF);
goto B129;
B130:
if ((((namespace\__loadI64($l8 + 4280)) === 0))) { goto B2341; }
namespace\f80((namespace\__loadI6432U($l8 + 4264)));
B2341:
$t638 = namespace\__loadI32($l8 + 4608);
$t639 = namespace\__loadI64($l8 + 4624);
namespace\f150($t638, 0, $t639);
namespace\__storeI64($l8 + 4624, $l39);
namespace\__storeI64($l8 + 4616, $l38);
namespace\__storeI32($l8 + 4612, $l35);
namespace\__storeI32($l8 + 4608, $l29);
continue 2;
B129:
namespace\f439($l28, ($l8 + 4288) & 0xFFFFFFFF);
$l16 = ($l16 + 112) & 0xFFFFFFFF;
continue 1;
}
break;
}
B79:
namespace\f48(1962905820, 9);
namespace\__trap();
}
}
