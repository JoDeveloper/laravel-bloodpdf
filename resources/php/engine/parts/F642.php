<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F642 {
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
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0;
$l55 = 0;
$l8 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l9 === 0))) { goto B54; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 56) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 112);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { goto B59; }
$l10 = (namespace\__loadI64($l8 + 104));
$l11 = (namespace\__loadI64($l8 + 96));
$l1 = (namespace\__loadI32($l8 + 88));
goto B58;
B59:
$l9 = ($l8 + 88) & 0xFFFFFFFF;
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI64($l9 + 16, 0);
$t7 = namespace\__loadI64($l0 + 1592);
$l9 = (namespace\__loadI32($l8 + 140));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B76; }
$t10 = namespace\__loadI64($l0 + 2328);
$l12 = (namespace\__loadI32($l8 + 144));
if (((($l12 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B82; }
namespace\f48(1174255896, 46);
namespace\__trap();
B82:
$l13 = (namespace\__loadI64($l1 + 48));
$l14 = (namespace\__loadI32($l1 + 40));
$l9 = ((namespace\__loadI32($l0 + 1584)) + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI32($l9 + 3024));
$l16 = (($l15 > 1)) ? $l15 : 1;
$l15 = (namespace\__loadI32($l9 + 3020));
$l17 = (($l15 > 1)) ? $l15 : 1;
$l15 = (namespace\__loadI328U($l9 + 3109));
$l9 = ((namespace\__loadI32($l0 + 2320)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = (namespace\__loadF64($l9 + 64));
$l19 = (namespace\__loadF64($l9 + 32));
$l20 = (namespace\__loadF64($l9 + 80));
$l21 = (namespace\__loadF64($l9 + 48));
$l22 = ($l0 + 2192) & 0xFFFFFFFF;
$t24 = namespace\__loadI32($l0 + 2840);
$l10 = (namespace\__loadI64($l0 + 2848));
F446::run(($l8 + 704) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, $l22, (($l10 === 0)) ? 1299584 : $t24, $l10);
$l21 = $l21 + $l20;
$l23 = $l19 + $l18;
$l24 = 0;
$l9 = 0;
$l25 = 0;
$l10 = 0;
$l26 = (int)(($l13 === 0));
if (($l26)) { goto B126; }
namespace\f73(($l8 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 2348511793);
$l25 = (namespace\__loadI32($l8 + 32));
$l10 = (namespace\__loadI64($l8 + 48));
B126:
$l27 = ($l0 + 1328) & 0xFFFFFFFF;
$l28 = ($l1 + 40) & 0xFFFFFFFF;
$l29 = $l16;
$l30 = $l17;
$l31 = ($l0 + 2840) & 0xFFFFFFFF;
namespace\__store24($l8 + 680, $l10, 0, $l25);
$l1 = ($l14 + 24) & 0xFFFFFFFF;
$l19 = $l23 + $l21;
$l18 = (namespace\__loadF64($l8 + 712));
$l10 = 0;
goto B75;
B76:
namespace\f48(1174255896, 19);
namespace\__trap();
B75:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l10))) { goto B159; }
$l12 = ($l1 + 4294967280) & 0xFFFFFFFF;
$l18 = (namespace\__loadF64($l12)) - $l18;
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B165; }
if ((($l18 != (0.0)))) { goto B164; }
B165:
$l18 = 0.0;
B164:
namespace\__storeF64((namespace\f69(($l8 + 680) & 0xFFFFFFFF, 8, 2348511793)), $l18);
$l24 = (namespace\__loadI64($l8 + 688));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B158; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l20 = (namespace\__loadF64($l1));
$t38 = namespace\__loadF64($l12);
$l18 = $l20 + $t38;
$l25 = (namespace\__loadI32($l8 + 680));
$t40 = namespace\__loadF64((($l25 + $l9) & 0xFFFFFFFF));
$l19 = ($l19 + $t40) + $l20;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B159:
F644::run(($l8 + 168) & 0xFFFFFFFF, $l28);
$l18 = (namespace\__loadF64($l8 + 80));
$l32 = $l18;
if ((($l18 > $l19))) { goto B200; }
$l32 = $l18;
if ((($l19 != $l19))) { goto B200; }
$l32 = $l19;
if ((($l18 != $l19))) { goto B200; }
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l19))[1]) & (\unpack('q', \pack('e', $l18))[1]))))[1];
B200:
$l33 = (namespace\__loadI32($l0 + 3448));
$l34 = (namespace\__loadI64($l8 + 184));
$l35 = (namespace\__loadI64($l8 + 176));
$l36 = (namespace\__loadI32($l8 + 168));
$l37 = (($l18 > ($l19 + (0.5)))) ? $l18 : (($l26) ? ((($l18 > (0.5))) ? $l18 : (0.0)) : (0.0));
$l38 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l39 = ($l0 + 1944) & 0xFFFFFFFF;
$l40 = ($l8 + 400) & 0xFFFFFFFF;
$l41 = 0.0;
$l42 = 0;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l42 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B241; }
if (((((int)(($l37 > (0.02)))) === 0))) { goto B156; }
B241:
$l1 = ($l42 & 0xFFFFFFFF);
$l14 = ($l25 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l24 - $l42) ? $v64 : namespace\__sub64($l24, $l42));
$l43 = ((($l24 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l10 = (\is_int($v64 = $l35 - $l42) ? $v64 : namespace\__sub64($l35, $l42));
$l44 = ((($l35 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l10 = (\is_int($v64 = $l13 - $l42) ? $v64 : namespace\__sub64($l13, $l42));
$l45 = ((($l13 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 0 : $l10;
$l46 = (\is_int($v64 = $l38 - $l42) ? $v64 : namespace\__sub64($l38, $l42));
$l17 = ($l36 + ((($l1 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l0 + 3495));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l1 & 1)) { goto B157; }
$l47 = (($l28 | $l15) & 1) ? $l23 : (0.0);
$l16 = $l26 & $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l48 = (namespace\f440($l0));
if ((($l16 === 0))) { goto B270; }
if (((((int)(($l47 > ($l48 + (0.02))))) === 0))) { goto B270; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B270; }
F453::run($l0);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { continue 1; }
F660::run($l36, $l35, $l34);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 696)) === 0))) { goto B155; }
namespace\f80($l25);
goto B155;
B270:
$t62 = namespace\__loadI64($l0 + 2872);
$l1 = (namespace\__loadI32($l0 + 3448));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t62 ^ \PHP_INT_MIN)))) { goto B226; }
$l49 = $l48 + (0.02);
$l12 = ((namespace\__loadI32($l0 + 2864)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l12 + 744));
$l18 = (namespace\__loadF64($l12 + 896));
$l10 = 0;
$l1 = $l17;
$l9 = $l14;
$l50 = (namespace\__loadF64($l12 + 888));
$l20 = $l50;
$l19 = $l47;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l45 !== $l10))) { goto B312; }
$l1 = 1;
$l10 = $l45;
goto B309;
B312:
if ((($l44 === $l10))) { goto B227; }
if (((namespace\__loadI328U($l1)))) { goto B322; }
$l51 = 0.0;
goto B321;
B322:
$l51 = (namespace\__loadF64((($l1 + 32) & 0xFFFFFFFF)));
B321:
if ((($l43 === $l10))) { goto B228; }
$l52 = (namespace\__loadF64($l9));
F637::run(($l8 + 648) & 0xFFFFFFFF, $l0, $l1, $l20, $l18, $l11);
$l18 = ($l15 & 1) ? $l21 : (0.0);
$l12 = (int)(($l46 !== $l10));
$l53 = ($l12) ? $l18 : ((($l37 <= $l49)) ? $l21 : $l18);
$l51 = $l51 + $l52;
$l20 = (namespace\__loadF64($l8 + 648));
$l18 = $l48 - ($l20 - $l50);
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B342; }
if ((($l18 != (0.0)))) { goto B341; }
B342:
$l18 = 0.0;
B341:
$l19 = $l19 + $l51;
$l18 = $l18 + (0.02);
if (((((int)((($l53 + $l19) <= $l18))) === 0))) { goto B353; }
$l11 = (namespace\__loadI64($l8 + 664));
$l18 = (namespace\__loadF64($l8 + 656));
$l1 = ($l1 + 120) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
B353:
break;
}
$l1 = (($l12 | $l15) | (((int)(($l21 > (0.0)))) ^ 1)) | (((int)(($l19 <= $l18))) ^ 1);
B309:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B371; }
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l42) ? $v64 : namespace\__add64($l10, $l42))), $l13))) { goto B371; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B371; }
if ((((($l1 | ((int)(($l10 === 0)))) & 1) === 0))) { goto B371; }
if ((!(($l42 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B229; }
namespace\__storeI64($l14, 0);
F453::run($l0);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { continue 1; }
F660::run($l36, $l35, $l34);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 696)) === 0))) { goto B155; }
namespace\f80($l25);
goto B155;
B371:
if ((!(($l42 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B398; }
if ((($l10 !== 0))) { goto B398; }
if ((((namespace\__loadI328U($l0 + 3494)) !== 1))) { goto B397; }
if ((!(($l42 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B230; }
if ((((namespace\__loadF64($l14)) > (0.0)))) { goto B396; }
$l10 = 1;
B398:
$l11 = (\is_int($v64 = $l42 + $l10) ? $v64 : namespace\__add64($l42, $l10));
if (((($l11 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B232; }
$l11 = (\is_int($v64 = $l13 - $l11) ? $v64 : namespace\__sub64($l13, $l11));
if (((($l13 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B233; }
if ((($l11 === 0))) { goto B419; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B419; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B419; }
$l11 = (\is_int($v64 = $l29 - $l11) ? $v64 : namespace\__sub64($l29, $l11));
$l54 = (\is_int($v64 = $l10 - $l11) ? $v64 : namespace\__sub64($l10, $l11));
$l54 = ((($l30 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))) ? $l54 : $l30;
$l10 = ((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? (((($l54 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l54 : $l10) : $l30;
B419:
$l16 = $l28 & 1;
if ((($l16 === 0))) { goto B259; }
if (((((F693::run($l0)) & 1) === 0))) { goto B259; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B259; }
$l11 = (\is_int($v64 = $l10 + $l42) ? $v64 : namespace\__add64($l10, $l42));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B259; }
if ((!namespace\__ltu64(((\is_int($v64 = $l13 - $l11) ? $v64 : namespace\__sub64($l13, $l11))), $l29))) { goto B259; }
if ((!(($l42 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B234; }
namespace\__storeI64($l14, 0);
F453::run($l0);
$l28 = 1;
$l1 = 0;
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { continue 2; }
F660::run($l36, $l35, $l34);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 696)) === 0))) { goto B155; }
namespace\f80($l25);
goto B155;
B397:
if ((!(($l42 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B231; }
B396:
namespace\__storeI64($l14, 0);
F453::run($l0);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { continue 1; }
break;
}
break;
}
F660::run($l36, $l35, $l34);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 696)) === 0))) { goto B155; }
namespace\f80($l25);
goto B155;
B259:
$l1 = 0;
$l25 = 0;
$l45 = (\is_int($v64 = $l10 + $l42) ? $v64 : namespace\__add64($l10, $l42));
$l55 = (int)((($l45 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)));
if (($l55)) { goto B484; }
$l25 = 1;
if ((($l37 <= $l49))) { goto B484; }
if ((((F455::run($l0)) < (1.0)))) { goto B484; }
$l9 = (namespace\__loadI32($l0 + 3448));
$l12 = ($l9 - $l33) & 0xFFFFFFFF;
if ((($l12 > $l9))) { goto B235; }
$l25 = (int)(($l12 > 9999));
B484:
$l9 = ($l25 | $l15) & 1;
$l17 = (namespace\__loadI32($l0 + 3448));
$l18 = (F611::run($l0));
$t129 = F443::run($l0);
$t130 = namespace\__loadF64($l0 + 3368);
$l51 = $t129 + $t130;
$l11 = 0;
$l44 = 0;
if ((($l10 === 0))) { goto B512; }
namespace\f73(($l8 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, $l10, 0, 2348511793);
$l1 = (namespace\__loadI32($l8 + 8));
$l44 = (namespace\__loadI64($l8 + 24));
B512:
$l52 = ($l9) ? $l21 : (0.0);
$l18 = $l2 + $l18;
namespace\__store24($l8 + 624, $l44, 0, $l1);
$l19 = 0.0;
$l53 = $l47 + $l51;
$l20 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (((\is_int($v64 = $l42 + $l11) ? $v64 : namespace\__add64($l42, $l11))) & 0xFFFFFFFF);
$l1 = (($l9 * 120) & 0xFFFFFFFF);
$l12 = ($l9 + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l11))) { goto B538; }
if ((!namespace\__ltu64(((\is_int($v64 = $l42 + $l11) ? $v64 : namespace\__add64($l42, $l11))), $l35))) { goto B537; }
if ((($l34 !== 0))) { goto B545; }
namespace\__store24($l8 + 648, 0, $l35, $l36);
F646::run(($l8 + 648) & 0xFFFFFFFF, $l35, $l35, 2348511793);
$l34 = (namespace\__loadI64($l8 + 664));
$l35 = (namespace\__loadI64($l8 + 656));
$l36 = (namespace\__loadI32($l8 + 648));
B545:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l9 = ($l36 + $l1) & 0xFFFFFFFF;
$l14 = (namespace\__loadI328U($l9));
namespace\__copy($__bloodpdfEngineM, ($l8 + 393) & 0xFFFFFFFF, ($l9 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l9, 0);
$l1 = ($l1 + 120) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
if ((($l14 === 0))) { continue 1; }
break;
}
namespace\__copy($__bloodpdfEngineM, ($l8 + 512) & 0xFFFFFFFF, $l40, 112);
if ((namespace\__ltu64((namespace\__add64(((\is_int($v64 = $l42 + $l11) ? $v64 : namespace\__add64($l42, $l11))), -1)), $l24))) { goto B536; }
namespace\f48(1174255896, 609);
namespace\__trap();
B538:
$l20 = $l52 + ($l47 + $l19);
if (($l25)) { goto B579; }
$l52 = (namespace\f440($l0));
$t145 = namespace\__loadI64($l0 + 2872);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN)))) { goto B535; }
$t148 = namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 904);
$l52 = $l52 + $t148;
if ((($l20 > $l52))) { goto B579; }
if ((($l52 != $l52))) { goto B579; }
if ((($l20 == $l52))) { goto B594; }
$l20 = $l52;
goto B579;
B594:
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l52))[1]) & (\unpack('q', \pack('e', $l20))[1]))))[1];
B579:
if (((((int)(($l37 > (0.02)))) === 0))) { goto B602; }
$l52 = $l37;
$l48 = (namespace\f440($l0));
if ((($l37 < $l48))) { goto B606; }
$l52 = $l37;
if ((($l48 != $l48))) { goto B606; }
if ((($l37 == $l48))) { goto B614; }
$l52 = $l48;
goto B606;
B614:
$l52 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) | (\unpack('q', \pack('e', $l37))[1]))))[1];
B606:
if ((($l20 > $l52))) { goto B622; }
if ((($l52 != $l52))) { goto B622; }
if ((($l20 == $l52))) { goto B627; }
$l20 = $l52;
goto B622;
B627:
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l52))[1]) & (\unpack('q', \pack('e', $l20))[1]))))[1];
B622:
$l37 = ($l25) ? (0.0) : ($l37 - $l20);
B602:
namespace\__storeF64($l8 + 384, $l20);
namespace\__storeF64($l8 + 376, (namespace\__loadF64($l8 + 72)));
namespace\__storeF64($l8 + 368, $l51);
namespace\__storeF64($l8 + 352, $l19);
namespace\__storeF64($l8 + 344, (namespace\__loadF64($l8 + 720)));
namespace\__storeF64($l8 + 336, $l53);
$t162 = namespace\__loadF64($l8 + 56);
namespace\__storeF64($l8 + 360, $l18 + $t162);
$t163 = namespace\__loadF64($l8 + 704);
namespace\__storeF64($l8 + 328, $l18 + $t163);
if ((($l16 === 0))) { goto B649; }
F444::run($l0, ($l8 + 56) & 0xFFFFFFFF, $l17, $l51);
F445::run($l0, ($l8 + 56) & 0xFFFFFFFF, $l17, $l2, $l51);
B649:
F661::run(($l8 + 216) & 0xFFFFFFFF, ($l8 + 56) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF, ($l8 + 328) & 0xFFFFFFFF, $l28, $l25, ($l8 + 624) & 0xFFFFFFFF, $l27, $l22, $l31);
if (($l15 & 1)) { goto B656; }
if (($l28 & $l25)) { goto B656; }
$l10 = (F143::run(($l8 + 216) & 0xFFFFFFFF, $l31));
$l11 = (namespace\__loadI64($l0 + 2848));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B238; }
$l12 = (($l25) ? 0 : 2) | (($l28 ^ 4294967295) & 1);
$l9 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B670; }
namespace\__store24($l8 + 648, 0, $l11, $l9);
namespace\f144(($l8 + 648) & 0xFFFFFFFF, $l11, $l11, 2348511793);
$l9 = (namespace\__loadI32($l8 + 648));
$l11 = (namespace\__loadI64($l8 + 656));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l8 + 664)), $l11, $l9);
B670:
$l1 = namespace\__mul32((($l10 & 0xFFFFFFFF)), 696);
namespace\__storeF64((($l9 + $l1) & 0xFFFFFFFF) + 576, $l41);
namespace\__storeF64((((namespace\__loadI32($l31)) + $l1) & 0xFFFFFFFF) + 584, $l32);
namespace\__storeI328((((namespace\__loadI32($l31)) + $l1) & 0xFFFFFFFF) + 691, $l12);
B656:
if ((($l16 === 0))) { goto B696; }
$l1 = (namespace\__loadI3216U($l8 + 160));
if ((($l1 === 0))) { goto B699; }
$l10 = $l1;
$t181 = namespace\__loadF64($l8 + 64);
$l19 = $l51 - $t181;
$l9 = (namespace\__loadI32($l8 + 156));
$l11 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B710; }
F694::run($l39, $l11, $l18, $l19);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B710:
namespace\__storeI3216($l8 + 320, $l1);
namespace\__storeI32($l8 + 316, $l9);
B699:
$l1 = (namespace\__loadI32($l8 + 148));
if ((($l1 === 4294967295))) { goto B696; }
$l10 = (namespace\__loadI64($l0 + 2848));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B696; }
$l9 = (namespace\__loadI32($l31));
$l1 = (($l1 * 696) & 0xFFFFFFFF);
if ((((namespace\__loadI64((((($l9 + $l1) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) === 0))) { goto B696; }
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B738; }
namespace\__store24($l8 + 648, 0, $l10, $l9);
namespace\f144(($l8 + 648) & 0xFFFFFFFF, $l10, $l10, 2348511793);
$l9 = (namespace\__loadI32($l8 + 648));
$l10 = (namespace\__loadI64($l8 + 656));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l8 + 664)), $l10, $l9);
B738:
$l1 = ($l9 + $l1) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l1 + 240));
namespace\__storeI64($l1 + 240, 0);
$l11 = (namespace\__loadI64($l1 + 248));
namespace\__storeI64($l1 + 248, 0);
$l44 = (namespace\__loadI64($l1 + 256));
namespace\__storeI64($l1 + 256, 0);
namespace\__storeI64($l8 + 208, $l44);
namespace\__storeI64($l8 + 200, $l11);
namespace\__storeI64($l8 + 192, $l10);
$l10 = (F143::run(($l8 + 216) & 0xFFFFFFFF, $l31));
$l11 = (namespace\__loadI64($l0 + 2848));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B237; }
$l1 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B778; }
namespace\__store24($l8 + 648, 0, $l11, $l1);
namespace\f144(($l8 + 648) & 0xFFFFFFFF, $l11, $l11, 2348511793);
$l1 = (namespace\__loadI32($l8 + 648));
$l11 = (namespace\__loadI64($l8 + 656));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l8 + 664)), $l11, $l1);
B778:
$l1 = ($l1 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t208 = namespace\__loadI32($l1 + 240);
$t209 = namespace\__loadI64($l1 + 248);
$t210 = namespace\__loadI64($l1 + 256);
F300::run($t208, $t209, $t210);
namespace\__storeI64($l1 + 256, (namespace\__loadI64($l8 + 208)));
namespace\__storeI64($l1 + 248, (namespace\__loadI64($l8 + 200)));
namespace\__storeI64($l1 + 240, (namespace\__loadI64($l8 + 192)));
B696:
F614::run($l0, $l17, ($l8 + 216) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 3494, 0);
$t214 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l20 + $t214);
if (($l55)) { goto B814; }
if (((((int)(($l37 > (0.02)))) === 0))) { goto B813; }
B814:
if ((!(($l45 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B820; }
if ((!(($l45 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B236; }
namespace\__storeI64((((namespace\__loadI32($l8 + 680)) + (((($l45 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
B820:
F453::run($l0);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { goto B829; }
F660::run($l36, $l35, $l34);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 696)) === 0))) { goto B155; }
namespace\f80((namespace\__loadI6432U($l8 + 680)));
$l10 = 0;
$l11 = 0;
goto B58;
B829:
$t225 = namespace\__loadI6432U($l0 + 3448);
F456::run($l0, $l3, $l4, $l5, $l6, $l7, $t225);
B813:
$l41 = $l41 + $l20;
$l28 = 0;
$l25 = (namespace\__loadI32($l8 + 680));
$l42 = $l45;
continue 2;
B537:
namespace\f48(1174255896, 599);
namespace\__trap();
B536:
$l48 = (namespace\__loadF64((((namespace\__loadI32($l8 + 680)) + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l20 = $l20 + $l48;
$t229 = namespace\__loadF64($l8 + 520);
F612::run(($l8 + 512) & 0xFFFFFFFF, $l18, $l20 - $t229, $l39, $l31);
F613::run($l0, ($l8 + 512) & 0xFFFFFFFF, $l17);
$t230 = namespace\__loadF64($l8 + 536);
$t231 = $l19 + $l48;
$l48 = $t230;
$l19 = $t231 + $l48;
$l20 = $l20 + $l48;
namespace\f439(($l8 + 624) & 0xFFFFFFFF, ($l8 + 512) & 0xFFFFFFFF);
continue 1;
B535:
break;
}
break;
}
namespace\f48(1174255896, 677);
namespace\__trap();
B238:
namespace\f48(1174255896, 788);
namespace\__trap();
B237:
namespace\f48(1174255896, 893);
namespace\__trap();
B236:
namespace\f48(1174255896, 940);
namespace\__trap();
B235:
namespace\f45(1174255896, 557);
namespace\__trap();
B234:
namespace\f48(1174255896, 523);
namespace\__trap();
B233:
namespace\f45(1174255896, 457);
namespace\__trap();
B232:
namespace\f45(1174255896, 459);
namespace\__trap();
B231:
namespace\f48(1174255896, 437);
namespace\__trap();
B230:
namespace\f48(1174255896, 432);
namespace\__trap();
B229:
namespace\f48(1174255896, 402);
namespace\__trap();
B228:
namespace\f48(1174255896, 264);
namespace\__trap();
B227:
namespace\f48(1174255896, 271);
namespace\__trap();
B226:
namespace\f48(1174255896, 228);
namespace\__trap();
B158:
namespace\f48(1174255896, 108);
namespace\__trap();
B157:
F660::run($l36, $l35, $l34);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 696)) === 0))) { goto B155; }
namespace\f80($l25);
goto B155;
B156:
F660::run($l36, $l35, $l34);
$l1 = 0;
if ((((namespace\__loadI64($l8 + 696)) === 0))) { goto B155; }
namespace\f80($l25);
B155:
$l11 = 0;
$l10 = 0;
B58:
namespace\f442($l1, $l11, $l10);
B54:
$__bloodpdfEngineG0 = ($l8 + 736) & 0xFFFFFFFF;
}
}
