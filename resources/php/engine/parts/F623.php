<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F623 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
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
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l51 = 0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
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
$l70 = 0.0;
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
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0;
$l89 = 0;
$l90 = 0.0;
$l91 = 0;
$l92 = 0;
$l93 = 0.0;
$l94 = 0.0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0.0;
$l100 = 0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 11152) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__storeI64($l11 + 606, 0);
namespace\__storeI64($l11 + 600, 0);
namespace\__storeI64($l11 + 592, 0);
namespace\__storeI64($l11 + 584, 0);
$l12 = 0;
namespace\__fill($__bloodpdfEngineM, ($l11 + 304) & 0xFFFFFFFF, 0, 144);
if ((((namespace\__loadI328U($l0 + 3495)) === 1))) { goto B103; }
namespace\__storeI64($l11 + 732, 0);
namespace\__storeI32($l11 + 728, 1098293);
namespace\__storeI64($l11 + 740, 0);
$l12 = 0;
namespace\__storeI32($l11 + 748, 0);
if ((((namespace\__loadI328U($l1)) === 0))) { goto B103; }
$t4 = namespace\__loadI64($l0 + 1592);
$l13 = (namespace\__loadI32($l1 + 92));
$l14 = $l13;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B121; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) & 6) !== 2))) { goto B128; }
$l12 = 0;
F624::run($l0, $l1, $l2, 0, 0.0, $l6, $l7, $l8, $l9, $l10);
goto B103;
B128:
$l15 = (namespace\__loadI328U($l1 + 114));
$l16 = 0;
$l17 = ($l1 + 8) & 0xFFFFFFFF;
$l18 = ($l0 + 1328) & 0xFFFFFFFF;
$l19 = (F625::run($l17, $l18, 0));
$l20 = (F626::run($l17, $l18, 0));
$t13 = namespace\__loadI64($l0 + 1592);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B149; }
$l12 = ((namespace\__loadI32($l0 + 1584)) + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI32($l12 + 3024));
$l22 = (namespace\__loadI32($l12 + 3020));
$l23 = (namespace\__loadI328U($l12 + 3109));
$l24 = (namespace\__loadI64($l12 + 2896));
$l25 = (namespace\__loadI328U($l12 + 3094));
$l26 = (namespace\__loadI328U($l12 + 3108));
if (((F164::run($l12)) & 1)) { goto B167; }
if ((((namespace\__loadI64((($l12 + 1960) & 0xFFFFFFFF))) !== 0))) { goto B167; }
if (((F599::run($l12)) & 1)) { goto B167; }
if (((namespace\__loadI328U($l12 + 3062)))) { goto B167; }
if ((((namespace\__loadF64($l12 + 2816)) < (0.999)))) { goto B167; }
$l16 = 1;
B167:
$l19 = $l19 & 255;
$l27 = $l20 & 255;
$l28 = (namespace\__loadF64($l1 + 32));
$l29 = (F627::run($l12));
$t34 = namespace\__loadI32($l1 + 96);
$t35 = namespace\__loadI32($l0 + 2320);
$t36 = namespace\__loadI64($l0 + 2328);
$l30 = (F628::run($t34, $t35, $t36));
$l31 = (namespace\__loadF64($l0 + 3432));
$l12 = (namespace\__loadI32($l1 + 100));
if ((($l12 === 4294967295))) { goto B199; }
$t41 = namespace\__loadI64($l0 + 2848);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN)))) { goto B199; }
$l32 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2840)) + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632));
if ((($l32 > (0.5)))) { goto B198; }
B199:
$l32 = $l31;
B198:
$l33 = (F452::run($l19));
$l34 = (F452::run($l27));
$l35 = (namespace\__loadI64($l0 + 1592));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B148; }
$l36 = 0;
$l20 = (namespace\__loadI32($l0 + 1584));
if ((((namespace\__loadI328U((($l20 + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3111)) === 0))) { goto B225; }
$l37 = 1;
goto B224;
B225:
$l37 = 1;
$t53 = ($l15 + 4294967295) & 0xFFFFFFFF;
if ($t53 === 0) { goto B224; } elseif ($t53 === 1) { goto B235; } elseif ($t53 === 2) { goto B224; } else { goto B235; }
B235:
$l37 = 1;
if (((F629::run($l17, $l18)) & 1)) { goto B224; }
$l36 = ($l35 & 0xFFFFFFFF);
$l13 = (namespace\__loadI32($l1 + 92));
$l38 = 0;
$l12 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l39 = $l13;
if ((($l39 >= $l36))) { goto B147; }
if ((($l38 === 32))) { goto B257; }
$l14 = (namespace\__loadI64((($l12 + 40) & 0xFFFFFFFF)));
if ((($l14 === 0))) { goto B257; }
if (((namespace\__loadI3216U($l12 + 104)))) { goto B257; }
$l12 = (namespace\__loadI32($l12 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B250; }
$l13 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((($l13 >= $l36))) { goto B146; }
$l37 = ($l20 + ((($l13 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l37 + 3060)) & 6) === 2))) { goto B277; }
if (((namespace\__loadI328U($l37 + 3111)))) { goto B277; }
if (((((F629::run($l12, $l18)) & 1) === 0))) { goto B256; }
B277:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l12 = ($l12 + 112) & 0xFFFFFFFF;
continue 1;
}
B257:
$l12 = ($l20 + ((($l39 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l12 + 2376));
namespace\__storeI64($l11 + 5408, $l14);
namespace\__storeI64($l11 + 5400, (namespace\__loadI64($l12 + 2368)));
namespace\__storeI64($l11 + 5392, (namespace\__loadI64($l12 + 2360)));
$l12 = ($l11 + 5392) & 0xFFFFFFFF;
if ((($l14 > 0))) { goto B303; }
if ((($l14 !== -5764607523034234880))) { goto B248; }
B303:
namespace\f115(($l11 + 5392) & 0xFFFFFFFF);
goto B249;
B256:
$l38 = ($l38 + 1) & 0xFFFFFFFF;
$t79 = ((namespace\__loadI328U($l12 + 106)) + 4294967295) & 0xFFFFFFFF;
if ($t79 === 0) { goto B313; } elseif ($t79 === 1) { continue 1; } elseif ($t79 === 2) { goto B313; } else { continue 1; }
B313:
break;
}
$l12 = ($l20 + ((($l39 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l12 + 2376));
namespace\__storeI64($l11 + 5408, $l14);
namespace\__storeI64($l11 + 5400, (namespace\__loadI64($l12 + 2368)));
namespace\__storeI64($l11 + 5392, (namespace\__loadI64($l12 + 2360)));
$l12 = ($l11 + 5392) & 0xFFFFFFFF;
if ((($l14 > 0))) { goto B329; }
if ((($l14 !== -5764607523034234880))) { goto B248; }
B329:
namespace\f115(($l11 + 5392) & 0xFFFFFFFF);
goto B249;
B250:
$l12 = ($l20 + ((($l39 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l12 + 2376));
namespace\__storeI64($l11 + 5408, $l14);
namespace\__storeI64($l11 + 5400, (namespace\__loadI64($l12 + 2368)));
namespace\__storeI64($l11 + 5392, (namespace\__loadI64($l12 + 2360)));
$l12 = ($l11 + 5392) & 0xFFFFFFFF;
if ((($l14 > 0))) { goto B347; }
if ((($l14 !== -5764607523034234880))) { goto B248; }
B347:
namespace\f115(($l11 + 5392) & 0xFFFFFFFF);
B249:
$l14 = (namespace\__loadI64($l11 + 5408));
B248:
namespace\__storeI64($l11 + 736, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l11 + 728, (namespace\__loadI64($l12)));
namespace\__storeI64($l11 + 744, $l14);
F630::run($l0, ($l11 + 728) & 0xFFFFFFFF);
$l37 = (int)(($l14 < 1));
$l36 = 1;
B224:
F631::run($l0, $l19);
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { goto B368; }
$l12 = 0;
if (($l37)) { goto B103; }
namespace\f64(($l11 + 728) & 0xFFFFFFFF);
goto B103;
B368:
$t96 = namespace\__loadI32($l4);
$l40 = (namespace\__loadI64($l4 + 8));
$l41 = (($l40 === 0)) ? 1299584 : $t96;
if (((((F632::run($l0, $l1, $l41, $l40, $l5, $l8, $l9, $l10)) & 1) === 0))) { goto B378; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B378; }
$t102 = namespace\__loadI64($l0 + 2872);
$l12 = (namespace\__loadI32($l0 + 3448));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t102 ^ \PHP_INT_MIN)))) { goto B120; }
$l31 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l12 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824));
$l12 = (namespace\__loadI32($l1 + 100));
if ((($l12 === 4294967295))) { goto B398; }
$t109 = namespace\__loadI64($l0 + 2848);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t109 ^ \PHP_INT_MIN)))) { goto B398; }
$l32 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2840)) + ((($l12 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632));
if ((($l32 > (0.5)))) { goto B397; }
B398:
$l32 = $l31;
B397:
$t114 = namespace\__loadI32($l1 + 96);
$t115 = namespace\__loadI32($l0 + 2320);
$t116 = namespace\__loadI64($l0 + 2328);
$l30 = (F628::run($t114, $t115, $t116));
B378:
$l42 = ($l0 + 2840) & 0xFFFFFFFF;
if ((((($l33 | $l34) & 1) === 0))) { goto B424; }
$l12 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l12 === 0))) { goto B422; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 616) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 112);
if (((($l33 & 1) === 0))) { goto B433; }
F437::run(($l11 + 616) & 0xFFFFFFFF, $l18, 0);
B433:
if (((($l34 & 1) === 0))) { goto B438; }
F633::run(($l11 + 616) & 0xFFFFFFFF, $l18, 0);
B438:
$l12 = ($l1 + 1) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 144) & 0xFFFFFFFF, ($l11 + 616) & 0xFFFFFFFF, 112);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B445; }
F634::run($l1);
B445:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, $l12, ($l11 + 137) & 0xFFFFFFFF, 119);
goto B423;
B424:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B422; }
B423:
$l28 = (namespace\__loadF64($l1 + 32));
$l38 = (namespace\__loadI32($l1 + 92));
$l43 = $l38;
if ((($l15 === 4))) { goto B421; }
goto B116;
B422:
$l12 = 1;
$l33 = 0;
if (($l37)) { goto B117; }
namespace\f64(($l11 + 728) & 0xFFFFFFFF);
goto B117;
B421:
$l14 = (namespace\__loadI64($l0 + 1592));
if ((!(($l43 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B119; }
$l20 = (namespace\__loadI32($l0 + 1584));
if (((namespace\__loadI328U((($l20 + ((($l38 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3062)))) { goto B116; }
if (((($l25 & 255) < 2))) { goto B116; }
$l34 = ((namespace\__loadI32($l1 + 40)) + 84) & 0xFFFFFFFF;
$l33 = ($l14 & 0xFFFFFFFF);
$l44 = (namespace\__loadF64($l1 + 16));
$l35 = (namespace\__loadI64($l1 + 48));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l34 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = $l13;
if ((($l35 === $l14))) { goto B116; }
$l19 = (namespace\__loadI32($l12));
if ((($l19 >= $l33))) { goto B118; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l13 = ($l12 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l20 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) > 1))) { continue 1; }
break;
}
$l12 = ($l12 + 4294967212) & 0xFFFFFFFF;
$t145 = namespace\__loadF64($l12 + 8);
$t146 = namespace\__loadF64($l12 + 24);
$l31 = ($t145 + $t146) - $l44;
if ((($l28 > $l31))) { continue 1; }
if ((($l31 != $l31))) { continue 1; }
$l28 = (($l28 == $l31)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1]) : $l31;
continue 1;
}
B149:
namespace\f48(1903025958, 116);
namespace\__trap();
B148:
namespace\f48(1903025958, 262);
namespace\__trap();
B147:
namespace\f48(1966535251, 5);
namespace\__trap();
B146:
namespace\f48(1966535251, 42);
namespace\__trap();
B121:
namespace\f48(1903025958, 70);
namespace\__trap();
B120:
namespace\f48(1903025958, 326);
namespace\__trap();
B119:
namespace\f48(1903025958, 396);
namespace\__trap();
B118:
namespace\f48(1903025958, 413);
namespace\__trap();
B117:
$l34 = 0;
$l38 = 0;
$l45 = 1;
$l20 = 0;
goto B115;
B116:
$l34 = 0;
$l20 = 0;
$l45 = (int)(((namespace\__loadI64($l1 + 48)) === 0));
if (((($l16 & ($l45 & ((int)(($l15 === 0))))) !== 1))) { goto B561; }
$l20 = 1;
if ((((namespace\__loadI3216U($l1 + 112)) === 0))) { goto B561; }
$l20 = 0;
$t153 = namespace\__loadI328U($l0 + 3497);
if ((((($l29 | $t153) & 1) === 0))) { goto B561; }
$t155 = namespace\__loadI64($l0 + 1592);
if ((!(($l43 ^ \PHP_INT_MIN) < ($t155 ^ \PHP_INT_MIN)))) { goto B560; }
$l12 = ((namespace\__loadI32($l0 + 1584)) + ((($l38 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l12 + 3074)) !== 1))) { goto B578; }
$t160 = namespace\__loadF64($l12 + 2832);
$t161 = namespace\__loadF64($l12 + 2840);
$l31 = $t160 * $t161;
goto B577;
B578:
$l31 = (namespace\__loadF64($l12 + 2840));
B577:
$t163 = namespace\__loadI64($l0 + 2328);
$l12 = (namespace\__loadI32($l1 + 96));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t163 ^ \PHP_INT_MIN)))) { goto B559; }
$l20 = 0;
$l12 = ((namespace\__loadI32($l0 + 2320)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t167 = namespace\__loadF64($l12 + 48);
$t168 = namespace\__loadF64($l12 + 80);
$t169 = namespace\__loadF64($l12 + 32);
$t170 = namespace\__loadF64($l12 + 64);
if (((((int)(($l28 > (($t167 + ($t168 + ($l31 + ($t169 + $t170)))) + (0.02))))) === 0))) { goto B561; }
$l20 = 1;
B561:
$l12 = (namespace\__loadI32($l1 + 100));
if ((($l12 !== 4294967295))) { goto B609; }
$l38 = 0;
goto B608;
B609:
$l38 = 0;
$t174 = namespace\__loadI64($l0 + 2848);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t174 ^ \PHP_INT_MIN)))) { goto B608; }
$l34 = 1;
$t176 = namespace\__loadI32($l42);
$l12 = (($l12 * 696) & 0xFFFFFFFF);
$l13 = ($t176 + $l12) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l13 + 464) & 0xFFFFFFFF))) !== 0))) { goto B622; }
$l34 = (int)(((namespace\__loadI64((($l13 + 488) & 0xFFFFFFFF))) !== 0));
B622:
$l38 = (int)(((namespace\__loadI32((((namespace\__loadI32($l42)) + $l12) & 0xFFFFFFFF) + 660)) > 1));
B608:
$l33 = (F635::run($l17));
if ((($l36 === 0))) { goto B638; }
namespace\__storeI64($l11 + 272, (namespace\__loadI64($l11 + 744)));
namespace\__storeI64($l11 + 264, (namespace\__loadI64($l11 + 736)));
namespace\__storeI64($l11 + 256, (namespace\__loadI64($l11 + 728)));
goto B557;
B638:
if (($l37)) { goto B649; }
namespace\f64(($l11 + 728) & 0xFFFFFFFF);
B649:
$l14 = (namespace\__loadI64($l0 + 2928));
namespace\__storeI64($l11 + 272, $l14);
namespace\__storeI64($l11 + 264, (namespace\__loadI64($l0 + 2920)));
namespace\__storeI64($l11 + 256, (namespace\__loadI64($l0 + 2912)));
if ((($l14 > 0))) { goto B558; }
if ((($l14 === -5764607523034234880))) { goto B558; }
goto B557;
B560:
namespace\f48(1903025958, 477);
namespace\__trap();
B559:
namespace\f48(1903025958, 486);
namespace\__trap();
B558:
namespace\f115(($l11 + 256) & 0xFFFFFFFF);
B557:
$l14 = (namespace\__loadI64($l11 + 272));
$l12 = (F636::run($l17, $l18, ($l11 + 256) & 0xFFFFFFFF));
if ((($l14 < 1))) { goto B679; }
namespace\f64(($l11 + 256) & 0xFFFFFFFF);
B679:
$l12 = $l12 ^ 1;
B115:
if ((((namespace\__loadI328U($l0 + 3494)) !== 1))) { goto B686; }
if (((((namespace\__loadI328U($l0 + 3496)) & 1) === 0))) { goto B686; }
namespace\__storeI328($l0 + 3496, 0);
$t200 = namespace\f440($l0);
if (((((int)(($l30 <= $t200))) === 0))) { goto B686; }
$t202 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l30 + $t202);
B686:
$l31 = (namespace\f440($l0));
$l46 = (F455::run($l0));
$l13 = 0;
if (((((int)(((namespace\__loadI64($l0 + 3256)) === 0))) === 0))) { goto B713; }
$l44 = 0.0;
$l37 = 0;
goto B712;
B713:
$t207 = namespace\__loadI64($l0 + 2872);
$l19 = (namespace\__loadI32($l0 + 3448));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t207 ^ \PHP_INT_MIN)))) { goto B711; }
$l19 = ((namespace\__loadI32($l0 + 2864)) + ((($l19 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t211 = namespace\__loadF64($l19 + 888);
$t212 = namespace\__loadF64($l19 + 896);
$t213 = namespace\__loadI64($l19 + 744);
F637::run(($l11 + 5392) & 0xFFFFFFFF, $l0, $l1, $t211, $t212, $t213);
$l37 = (namespace\__loadI328U($l11 + 5416));
$l44 = 0.0;
$t215 = namespace\__loadF64($l11 + 5392);
$t216 = namespace\__loadF64($l19 + 888);
$l30 = $t215 - $t216;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B712; }
$l44 = $l30;
if ((($l30 != (0.0)))) { goto B712; }
$l44 = 0.0;
B712:
$l30 = $l31 + (0.02);
$l19 = $l12 ^ 1;
if (($l19 & 1)) { goto B746; }
if (((((int)(($l28 <= $l30))) === 0))) { goto B746; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B746; }
$t223 = namespace\__loadF64($l1 + 16);
$l13 = (F638::run($l0, $l17, $l31 + $t223));
B746:
$l44 = $l28 + $l44;
if ((($l13 | $l19) & 1)) { goto B760; }
if (((((int)(($l44 <= $l30))) === 0))) { goto B760; }
F639::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B705; }
namespace\__storeI328($l0 + 3493, 1);
goto B705;
B760:
$l39 = (namespace\__loadI328U($l0 + 3494));
if ((((($l33 & ($l12 & $l37)) & 1) === 0))) { goto B773; }
if (($l39 & 1)) { goto B773; }
if (((((int)(($l44 <= ($l46 + (0.02))))) === 0))) { goto B773; }
F453::run($l0);
F639::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B705; }
namespace\__storeI328($l0 + 3493, 1);
goto B705;
B773:
$l37 = ($l0 + 2192) & 0xFFFFFFFF;
if ((($l19 | $l39) & 1)) { goto B706; }
$t234 = namespace\__loadF64($l0 + 3368);
$t235 = namespace\__loadF64($l0 + 3376);
if (((((int)(($t234 > ($t235 + (0.02))))) === 0))) { goto B706; }
if ((($l28 > $l30))) { goto B794; }
if (((($l13 & 1) === 0))) { goto B707; }
$t239 = namespace\__loadI64($l0 + 2872);
$l19 = (namespace\__loadI32($l0 + 3448));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t239 ^ \PHP_INT_MIN)))) { goto B710; }
if (((((int)(((namespace\__loadI64((((((namespace\__loadI32($l0 + 2864)) + ((($l19 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))) === 0))) === 0))) { goto B794; }
$l13 = 1;
goto B706;
B794:
if (((($l26 & 255) === 2))) { goto B811; }
if ((((namespace\__loadI328U($l1)) === 0))) { goto B706; }
$t248 = namespace\__loadI64($l0 + 2872);
$l19 = (namespace\__loadI32($l0 + 3448));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t248 ^ \PHP_INT_MIN)))) { goto B709; }
if ((((namespace\__loadI64((((((namespace\__loadI32($l0 + 2864)) + ((($l19 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF))) === 0))) { goto B706; }
if (((((F640::run($l17, $l31, $l18, $l37, 0)) & 1) === 0))) { goto B706; }
if (((F640::run($l17, $l46, $l18, $l37, 0)) & 1)) { goto B706; }
B811:
F453::run($l0);
if (((((F632::run($l0, $l1, $l41, $l40, $l5, $l8, $l9, $l10)) & 1) === 0))) { goto B834; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B834; }
$t262 = namespace\__loadI64($l0 + 2872);
$l13 = (namespace\__loadI32($l0 + 3448));
if ((!(($l13 ^ \PHP_INT_MIN) < ($t262 ^ \PHP_INT_MIN)))) { goto B708; }
$l28 = (namespace\__loadF64($l1 + 32));
$l32 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l13 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824));
$l13 = (namespace\__loadI32($l1 + 100));
if ((($l13 === 4294967295))) { goto B834; }
$t270 = namespace\__loadI64($l0 + 2848);
if ((!(($l13 ^ \PHP_INT_MIN) < ($t270 ^ \PHP_INT_MIN)))) { goto B834; }
$l31 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2840)) + ((($l13 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 632));
if (((((int)(($l31 > (0.5)))) === 0))) { goto B834; }
$l32 = $l31;
B834:
$l31 = (namespace\f440($l0));
$l46 = (F455::run($l0));
$l30 = $l31 + (0.02);
if (((((int)(($l28 <= $l30))) === 0))) { goto B869; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B869; }
$l13 = 1;
$t280 = namespace\__loadF64($l1 + 16);
if (((F638::run($l0, $l17, $l31 + $t280)) & 1)) { goto B706; }
B869:
$t283 = F641::run($l0, $l1);
if (((((int)((($l28 + $t283) <= $l30))) === 0))) { goto B707; }
F639::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B705; }
namespace\__storeI328($l0 + 3493, 1);
goto B705;
B711:
namespace\f48(1903025958, 641);
namespace\__trap();
B710:
namespace\f48(1903025958, 790);
namespace\__trap();
B709:
namespace\f48(1903025958, 808);
namespace\__trap();
B708:
namespace\f48(1903025958, 864);
namespace\__trap();
B707:
$l13 = 0;
B706:
if ((($l20 === 0))) { goto B910; }
$l30 = $l31 + (0.02);
if (((((int)(($l28 > $l30))) === 0))) { goto B910; }
$l19 = (namespace\__loadI32($l0 + 3460));
$l20 = ($l19 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l20 < $l19))) { goto B907; }
if ((($l20 > 255))) { goto B910; }
$l44 = $l46 + (0.02);
if (((($l26 & 255) !== 2))) { goto B924; }
if (((((int)(($l28 > $l44))) === 0))) { goto B910; }
B924:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B930; }
if (((((namespace\__loadI3216U($l1 + 112)) & 65535) === 0))) { goto B930; }
$t297 = namespace\__loadI64($l0 + 1592);
$l19 = (namespace\__loadI32($l1 + 92));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t297 ^ \PHP_INT_MIN)))) { goto B908; }
$l19 = ((namespace\__loadI32($l0 + 1584)) + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l19 + 3074)) !== 1))) { goto B943; }
$t303 = namespace\__loadF64($l19 + 2832);
$t304 = namespace\__loadF64($l19 + 2840);
$l47 = $t303 * $t304;
goto B942;
B943:
$l47 = (namespace\__loadF64($l19 + 2840));
B942:
$t306 = namespace\__loadI64($l0 + 2328);
$l19 = (namespace\__loadI32($l1 + 96));
if ((!(($l19 ^ \PHP_INT_MIN) < ($t306 ^ \PHP_INT_MIN)))) { goto B909; }
$l19 = ((namespace\__loadI32($l0 + 2320)) + ((($l19 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t310 = namespace\__loadF64($l19 + 32);
$t311 = namespace\__loadF64($l19 + 64);
if (((((int)((($l47 + ($t310 + $t311)) > $l30))) === 0))) { goto B930; }
if (((((int)(($l28 > $l44))) === 0))) { goto B910; }
if (((namespace\__loadI328U($l0 + 3494)))) { goto B930; }
F453::run($l0);
B930:
F642::run($l0, $l1, $l2, $l6, $l7, $l8, $l9, $l10);
namespace\__storeI328($l0 + 3493, 1);
goto B705;
B910:
$l19 = (namespace\__loadI32($l0 + 3460));
$l20 = ($l19 + (($l40 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((($l20 < $l19))) { goto B979; }
if ((($l20 > 255))) { goto B986; }
$t319 = F643::run($l15);
if ((($l45 | $t319) & 1)) { goto B986; }
if ((($l12 & ($l13 ^ 4294967295)) & 1)) { goto B993; }
$l30 = $l46 + (0.02);
goto B992;
B993:
$l30 = $l46 + (0.02);
if (((($l26 & 255) !== 2))) { goto B992; }
if ((($l28 <= $l30))) { goto B986; }
B992:
if (((($l34 & ((int)(($l28 <= $l30)))) !== 1))) { goto B985; }
B986:
if (((namespace\__loadI328U($l0 + 3494)))) { goto B1008; }
if (((((int)(($l28 > ($l31 + (0.02))))) === 0))) { goto B1008; }
F453::run($l0);
$t328 = F632::run($l0, $l1, $l41, $l40, $l5, $l8, $l9, $l10);
B1008:
F639::run($l0, $l1, $l2);
if ((($l36 === 0))) { goto B705; }
namespace\__storeI328($l0 + 3493, 1);
goto B705;
B985:
if (((($l16 & $l38) !== 1))) { goto B906; }
$l4 = (namespace\__loadI328U($l1));
$l12 = 0;
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { goto B905; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 752) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 112);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1768) & 0xFFFFFFFF, 0, 119);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1648) & 0xFFFFFFFF, 0, 119);
$l14 = (namespace\__loadI64($l0 + 2848));
$l1 = (namespace\__loadI32($l11 + 844));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1034; }
$t336 = namespace\__loadI64($l0 + 1592);
$l5 = (namespace\__loadI32($l11 + 836));
if (((($l5 ^ \PHP_INT_MIN) < ($t336 ^ \PHP_INT_MIN)))) { goto B1041; }
namespace\f48(592564970, 30);
namespace\__trap();
B1041:
$t339 = namespace\__loadI64($l0 + 2328);
$l3 = (namespace\__loadI32($l11 + 840));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t339 ^ \PHP_INT_MIN)))) { goto B1050; }
$l13 = (namespace\__loadI32($l0 + 2840));
$l1 = ($l13 + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l1 + 660));
$l48 = (namespace\__loadF64($l1 + 568));
$l49 = (namespace\__loadF64($l1 + 560));
$l1 = ((namespace\__loadI32($l0 + 1584)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l41 = (namespace\__loadI328U($l1 + 3128));
$l5 = (namespace\__loadI328U($l1 + 3120));
$l50 = (namespace\__loadI328U($l1 + 3109));
$l1 = ((namespace\__loadI32($l0 + 2320)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l1 + 64));
$l31 = (namespace\__loadF64($l1 + 32));
$l30 = (namespace\__loadF64($l1 + 80));
$l32 = (namespace\__loadF64($l1 + 48));
F446::run(($l11 + 9000) & 0xFFFFFFFF, ($l11 + 752) & 0xFFFFFFFF, $l37, $l13, $l14);
namespace\__storeI64($l11 + 8992, (namespace\__loadI64($l11 + 800)));
$l51 = (namespace\__loadI64($l11 + 792));
namespace\__storeI64($l11 + 8984, $l51);
namespace\__storeI64($l11 + 8976, (namespace\__loadI64($l11 + 784)));
namespace\__storeI64($l11 + 784, 0);
namespace\__storeI64($l11 + 792, 0);
namespace\__storeI64($l11 + 800, 0);
F644::run(($l11 + 984) & 0xFFFFFFFF, ($l11 + 8976) & 0xFFFFFFFF);
namespace\__storeI328($l11 + 8856, 0);
$l52 = $l32 + $l30;
$l53 = $l31 + $l28;
$l54 = $l48 * (0.5);
$l55 = $l49 + $l48;
$l19 = (($l4 > 1)) ? $l4 : 1;
$l43 = $l19;
$l56 = (\is_int($v64 = $l43 + -1) ? $v64 : namespace\__add64($l43, -1));
$l57 = ($l0 + 1944) & 0xFFFFFFFF;
$l29 = ((($l11 + 8856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l58 = ((($l11 + 5301) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l25 = ((($l11 + 9032) & 0xFFFFFFFF) + 107) & 0xFFFFFFFF;
$l16 = ((($l11 + 9032) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l4 = ((($l11 + 9032) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l13 = ((($l11 + 9032) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l34 = ((($l11 + 10376) & 0xFFFFFFFF) + 107) & 0xFFFFFFFF;
$l36 = ((($l11 + 10376) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF;
$l1 = ((($l11 + 10376) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l3 = ((($l11 + 10376) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l59 = ((($l11 + 2000) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l60 = ((($l11 + 1184) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l61 = ((($l11 + 10737) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l62 = ((($l11 + 1528) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ((($l11 + 893) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l64 = ((($l11 + 9032) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ((($l11 + 10016) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l66 = ((($l11 + 10128) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l67 = ((($l11 + 1888) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l68 = ((($l11 + 1768) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l69 = ((($l11 + 1648) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l70 = (float)$l19;
$l71 = (($l11 + 8856) & 0xFFFFFFFF) | 1;
$l72 = (namespace\__loadI64($l11 + 1000));
$l73 = (namespace\__loadI64($l11 + 992));
$l22 = (namespace\__loadI32($l11 + 984));
$l74 = $l5 & 1;
$l33 = 0;
$l75 = 0;
$l76 = 1;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l77 = (($l75 > 256)) ? $l75 : 256;
$l78 = (($l76 | $l50) & 1) ? $l53 : (0.0);
$l26 = $l33;
$l17 = $l33;
$l15 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1152; }
if (((($l15 & 255) === 0))) { goto B1151; }
B1152:
if (((namespace\__loadI328U($l0 + 3495)))) { goto B1160; }
if ((($l75 === $l77))) { goto B1159; }
$l45 = (namespace\__loadI32($l0 + 3448));
$l28 = (F611::run($l0));
$l31 = (F443::run($l0));
$l30 = (namespace\__loadF64($l0 + 3368));
$l79 = (namespace\f440($l0));
namespace\__storeI64($l11 + 8832, 0);
namespace\__storeI64($l11 + 8840, 0);
namespace\__storeI64($l11 + 8848, 0);
namespace\__storeI64($l11 + 8808, 0);
namespace\__storeI64($l11 + 8816, 0);
namespace\__storeI64($l11 + 8824, 0);
$l75 = ($l75 + 1) & 0xFFFFFFFF;
$l80 = $l31 + $l30;
$l81 = $l79 + $l80;
$l82 = $l2 + $l28;
$t371 = namespace\__loadF64($l11 + 9000);
$l83 = $l82 + $t371;
$l32 = 0.0;
$l38 = 0;
$l84 = 0;
$l85 = $l78 + $l80;
$l30 = $l85;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l15 & 255;
if ((((((int)((($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) | ((int)(($l5 !== 0)))) !== 1))) { goto B1196; }
if ((($l84 < 512))) { goto B1195; }
B1196:
$l20 = (namespace\__loadI328U($l0 + 3494));
goto B1150;
B1195:
$l28 = $l81 - $l30;
$l84 = ($l84 + 1) & 0xFFFFFFFF;
if ((!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1211; }
if ((($l5 === 0))) { goto B1210; }
B1211:
$l14 = (namespace\__loadI64($l0 + 1592));
goto B1209;
B1210:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1222; }
$l14 = (namespace\__loadI64($l0 + 1592));
$l19 = namespace\__mul32((($l35 & 0xFFFFFFFF)), 120);
$l5 = ($l22 + $l19) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { goto B1209; }
$l20 = (namespace\__loadI32($l5 + 92));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1221; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l20 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3119)) !== 1))) { goto B1209; }
namespace\__zero24($l11 + 8784);
namespace\__storeI64($l11 + 8776, 0);
if (((namespace\__loadI328U($l5)))) { goto B1245; }
$l44 = 0.0;
goto B1244;
B1245:
$l44 = (namespace\__loadF64($l5 + 32));
$t390 = namespace\__loadI32((($l5 + 96) & 0xFFFFFFFF));
F537::run(($l11 + 8776) & 0xFFFFFFFF, $t390, $l37);
B1244:
if (((($l38 & 1) === 0))) { goto B1258; }
$t392 = namespace\__loadF64($l11 + 8776);
$l31 = (F645::run($l32, $t392));
goto B1257;
B1258:
$l31 = 0.0;
if (((($l76 & 1) === 0))) { goto B1257; }
$l31 = (namespace\__loadF64($l11 + 8776));
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1269; }
if ((($l31 != (0.0)))) { goto B1257; }
B1269:
$l31 = 0.0;
B1257:
if (((((int)((($l44 + $l31) > ($l28 + (0.02))))) === 0))) { goto B1279; }
$l20 = (namespace\__loadI328U($l0 + 3494));
if ((((($l38 | ($l20 ^ 4294967295)) & 1) === 0))) { goto B1279; }
$l15 = 0;
goto B1150;
B1279:
if ((($l72 !== 0))) { goto B1289; }
namespace\__store24($l11 + 9032, 0, $l73, $l22);
F646::run(($l11 + 9032) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 9048));
$l73 = (namespace\__loadI64($l11 + 9040));
$l22 = (namespace\__loadI32($l11 + 9032));
B1289:
$l5 = ($l22 + $l19) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 10737) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l5, 0);
if ((($l19 === 0))) { goto B1309; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 8664) & 0xFFFFFFFF, $l61, 112);
$t407 = namespace\__loadF64($l11 + 8800);
$t408 = namespace\__loadF64($l11 + 8664);
$l28 = $l30 + $l31;
$t409 = namespace\__loadF64($l11 + 8672);
F612::run(($l11 + 8664) & 0xFFFFFFFF, ($l83 + $t407) - $t408, $l28 - $t409, $l57, $l42);
F613::run($l0, ($l11 + 8664) & 0xFFFFFFFF, $l45);
$l30 = $l44 + $l28;
$l32 = (namespace\__loadF64($l11 + 8792));
namespace\f439(($l11 + 8832) & 0xFFFFFFFF, ($l11 + 8664) & 0xFFFFFFFF);
$l38 = 1;
B1309:
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
$l26 = (namespace\__loadI328U($l11 + 8856));
$l17 = $l26;
$l15 = $l26;
continue 1;
B1222:
namespace\f48(592564970, 197);
namespace\__trap();
B1221:
namespace\f48(592564970, 200);
namespace\__trap();
B1209:
$l24 = ((($l73 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l73;
$l40 = ((($l51 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l51;
$l23 = namespace\__mul32((($l35 & 0xFFFFFFFF)), 120);
$l5 = ($l22 + $l23) & 0xFFFFFFFF;
$l20 = ($l14 & 0xFFFFFFFF);
$l33 = (namespace\__loadI32($l0 + 1584));
$l14 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l14))) { goto B1359; }
if ((($l24 === $l14))) { goto B1354; }
if ((((namespace\__loadI328U($l5)) === 0))) { goto B1348; }
$l19 = (namespace\__loadI32((($l5 + 92) & 0xFFFFFFFF)));
if ((($l19 >= $l20))) { goto B1358; }
if ((((namespace\__loadI328U((($l33 + ((($l19 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3119)) === 0))) { goto B1348; }
$l40 = $l14;
B1359:
if (((($l38 & ((int)(($l32 >= (0.0))))) !== 1))) { goto B1377; }
if ((($l32 != (0.0)))) { goto B1376; }
B1377:
$l32 = 0.0;
B1376:
$l86 = $l28 - $l32;
if (((((int)(($l86 <= (0.5)))) === 0))) { goto B1385; }
$l20 = (namespace\__loadI328U($l0 + 3494));
if ((($l38 | ($l20 ^ 4294967295)) & 1)) { goto B1150; }
B1385:
$l5 = $l17 & 255;
if ((($l5 === 0))) { goto B1357; }
$l28 = (namespace\__loadF64($l11 + 8888));
$l19 = $l29;
goto B1356;
B1358:
namespace\f48(592564970, 346);
namespace\__trap();
B1357:
$l28 = 0.0;
$l19 = 1;
if ((!(($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1355; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1353; }
$l20 = ($l22 + $l23) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l20)) === 0))) { goto B1355; }
$l19 = ($l20 + 8) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l20 + 32));
B1356:
$l19 = (F647::run($l19, $l18, $l37)) ^ 1;
B1355:
$l20 = (namespace\__loadI328U($l0 + 3494));
if ((((($l38 | ($l20 ^ 4294967295)) & 1) === 0))) { goto B1422; }
if (((($l19 & 1) === 0))) { goto B1422; }
if (((((int)(($l28 > ($l86 + (0.02))))) === 0))) { goto B1422; }
$l15 = $l17;
goto B1150;
B1422:
$l28 = $l86 - (((($l40 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? (0.0) : (($l50 & 1) ? (0.0) : $l52));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B1435; }
if ((($l28 != (0.0)))) { goto B1434; }
B1435:
$l28 = 0.0;
B1434:
$l19 = (($l73 === 0)) ? 1299584 : $l22;
F648::run(($l11 + 72) & 0xFFFFFFFF, ($l11 + 8856) & 0xFFFFFFFF, $l19, $l73, $l35, $l40, $l18, $l37, $l43, $l28);
$l87 = $l86;
$t440 = namespace\__loadI64($l11 + 72);
if (((($l43 ^ \PHP_INT_MIN) < ($t440 ^ \PHP_INT_MIN)))) { goto B1349; }
$l87 = $l86;
if (($l74)) { goto B1349; }
if (($l5)) { goto B1454; }
$l28 = 0.0;
$l44 = 0.0;
$l31 = 0.0;
goto B1453;
B1454:
$t444 = namespace\__loadI32($l11 + 8952);
F537::run(($l11 + 8632) & 0xFFFFFFFF, $t444, $l37);
$l28 = 0.0;
if (((F647::run($l29, $l18, $l37)) & 1)) { goto B1465; }
$l28 = (namespace\__loadF64($l11 + 8888));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B1469; }
if ((($l28 != (0.0)))) { goto B1465; }
B1469:
$l28 = 0.0;
B1465:
$l31 = (namespace\__loadF64($l11 + 8632));
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B1480; }
if ((($l31 != (0.0)))) { goto B1479; }
B1480:
$l31 = 0.0;
B1479:
$t453 = namespace\__loadF64($l11 + 8888);
$l31 = ($l31 + (0.0)) + $t453;
$l44 = (namespace\__loadF64($l11 + 8648));
B1453:
$l33 = (int)(($l5 === 0));
$l88 = ((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? $l40 : $l35;
$l20 = ($l22 + 4294967176) & 0xFFFFFFFF;
$l14 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l20 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l88 === $l14))) { goto B1502; }
if ((($l24 === $l14))) { goto B1352; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 120) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) === 0))) { continue 1; }
break;
}
$t459 = namespace\__loadI32((($l5 + 96) & 0xFFFFFFFF));
F537::run(($l11 + 8600) & 0xFFFFFFFF, $t459, $l37);
if (((F647::run(($l5 + 8) & 0xFFFFFFFF, $l18, $l37)) & 1)) { goto B1518; }
$l46 = (namespace\__loadF64($l5 + 32));
if ((($l28 > $l46))) { goto B1518; }
if ((($l46 != $l46))) { goto B1518; }
if ((($l28 == $l46))) { goto B1528; }
$l28 = $l46;
goto B1518;
B1528:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1518:
$l46 = (namespace\__loadF64($l11 + 8600));
if (((($l33 & 1) === 0))) { goto B1539; }
if (((((int)(($l46 >= (0.0)))) === 0))) { goto B1542; }
if ((($l46 != (0.0)))) { goto B1538; }
B1542:
$l46 = 0.0;
goto B1538;
B1539:
$l46 = (F645::run($l44, $l46));
B1538:
$t471 = namespace\__loadF64($l5 + 32);
$l31 = ($l31 + $l46) + $t471;
$l33 = 0;
$l44 = (namespace\__loadF64($l11 + 8616));
continue 1;
B1502:
break;
}
$l14 = (\is_int($v64 = $l40 - $l35) ? $v64 : namespace\__sub64($l40, $l35));
if ((namespace\__ltu64(((\is_int($v64 = $l14 + 3) ? $v64 : namespace\__add64($l14, 3))), $l14))) { goto B1351; }
$l31 = (namespace\__fdiv(((($l44 > (0.0))) ? ($l44 + $l31) : $l31), $l70)) + (0.01);
if ((($l28 > $l31))) { goto B1566; }
if ((($l31 != $l31))) { goto B1566; }
if ((($l28 == $l31))) { goto B1572; }
$l28 = $l31;
goto B1566;
B1572:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1566:
$l14 = (\is_int($v64 = $l35 + -3) ? $v64 : namespace\__add64($l35, -3));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l14))) { goto B1581; }
F648::run(($l11 + 56) & 0xFFFFFFFF, ($l11 + 8856) & 0xFFFFFFFF, $l19, $l73, $l35, $l40, $l18, $l37, $l43, $l28);
$t478 = namespace\__loadI64($l11 + 56);
if ((!(($l43 ^ \PHP_INT_MIN) < ($t478 ^ \PHP_INT_MIN)))) { goto B1581; }
$l31 = (namespace\__loadF64($l11 + 64));
if ((($l31 <= (0.0)))) { goto B1581; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l28 = $l28 + $l31;
continue 1;
}
B1581:
if ((($l28 < $l86))) { goto B1350; }
if ((($l86 != $l86))) { goto B1350; }
$l87 = $l86;
if ((($l28 != $l86))) { goto B1349; }
$l87 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l86))[1]) | (\unpack('q', \pack('e', $l28))[1]))))[1];
goto B1349;
B1354:
namespace\f48(592564970, 343);
namespace\__trap();
B1353:
namespace\f48(592564970, 422);
namespace\__trap();
B1352:
namespace\f48(592564970, 565);
namespace\__trap();
B1351:
namespace\f45(592564970, 638);
namespace\__trap();
B1350:
$l87 = $l28;
B1349:
$l24 = 0;
namespace\__storeI64($l11 + 8584, 0);
$l31 = $l30 + $l32;
namespace\__storeF64($l11 + 8592, $l31);
namespace\__storeI64($l11 + 8576, 0);
$l89 = $l76 & ($l38 ^ 1);
$l23 = 0;
$l32 = 0.0;
$l20 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l17 & 255;
if ((((((int)(($l5 !== 0))) | ((int)((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))))) !== 1))) { goto B1633; }
if ((($l20 > 1023))) { goto B1633; }
namespace\__zero24($l11 + 8552);
namespace\__storeI64($l11 + 8544, 0);
if ((($l5 === 0))) { goto B1664; }
$l44 = (namespace\__loadF64($l11 + 8888));
$t489 = namespace\__loadI32($l11 + 8952);
F537::run(($l11 + 8544) & 0xFFFFFFFF, $t489, $l37);
$t490 = namespace\__loadI32($l0 + 1584);
$l14 = (namespace\__loadI64($l0 + 1592));
$l17 = (F649::run($l29, (($l14 === 0)) ? 1299584 : $t490, $l14, 0)) & 255;
$t493 = namespace\__loadI32($l0 + 1584);
$l14 = (namespace\__loadI64($l0 + 1592));
$l21 = (F650::run($l29, (($l14 === 0)) ? 1299584 : $t493, $l14, 0)) & 255;
$l30 = 0.0;
$l15 = (F647::run($l29, $l18, $l37));
goto B1663;
B1664:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1662; }
$l17 = ($l22 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l17)) === 0))) { goto B1654; }
$l44 = (namespace\__loadF64($l17 + 32));
$t501 = namespace\__loadI32((($l17 + 96) & 0xFFFFFFFF));
F537::run(($l11 + 8544) & 0xFFFFFFFF, $t501, $l37);
$l33 = ($l17 + 8) & 0xFFFFFFFF;
$t502 = namespace\__loadI32($l0 + 1584);
$l14 = (namespace\__loadI64($l0 + 1592));
$l17 = (F649::run($l33, (($l14 === 0)) ? 1299584 : $t502, $l14, 0)) & 255;
$t505 = namespace\__loadI32($l0 + 1584);
$l14 = (namespace\__loadI64($l0 + 1592));
$l26 = (F650::run($l33, (($l14 === 0)) ? 1299584 : $t505, $l14, 0));
$l15 = (F647::run($l33, $l18, $l37));
$l21 = $l26 & 255;
$t509 = namespace\__loadF64($l11 + 8560);
$l30 = (F651::run($l22, $l73, $l35, $l40, $l21, $t509, $l18, $l37, $l87));
B1663:
$l33 = $l19 & 1;
if ((($l33 === 0))) { goto B1715; }
$t512 = namespace\__loadF64($l11 + 8544);
$l28 = (F645::run($l32, $t512));
goto B1714;
B1715:
$l28 = 0.0;
if (((($l89 & ((int)(($l24 === 0)))) !== 1))) { goto B1714; }
$l28 = (namespace\__loadF64($l11 + 8544));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B1727; }
if ((($l28 != (0.0)))) { goto B1714; }
B1727:
$l28 = 0.0;
B1714:
if (((((F452::run($l17)) & 1) === 0))) { goto B1741; }
if ((($l17 === 7))) { goto B1740; }
if ((($l38 | $l19) & 1)) { goto B1747; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B1741; }
B1747:
namespace\__storeI328($l11 + 8856, 0);
if ((($l5 === 0))) { goto B1755; }
$t525 = namespace\__loadI32($l0 + 1584);
$t526 = namespace\__loadI64($l0 + 1592);
$t527 = namespace\__loadI32($l11 + 8948);
F554::run(($l11 + 5392) & 0xFFFFFFFF, $t525, $t526, $t527);
namespace\__storeI328($l11 + 8498, 0);
$l5 = (F134::run($l18, ($l11 + 5392) & 0xFFFFFFFF));
namespace\__copy($__bloodpdfEngineM, $l64, $l29, 84);
namespace\__storeI328($l11 + 8856, 1);
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 9032) & 0xFFFFFFFF, 91);
namespace\__storeI32($l11 + 8948, $l5);
goto B1633;
B1755:
if ((!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B1633; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1661; }
$l20 = 0;
if ((($l72 !== 0))) { goto B1776; }
namespace\__store24($l11 + 9032, 0, $l73, $l22);
F646::run(($l11 + 9032) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l73 = (namespace\__loadI64($l11 + 9040));
$l22 = (namespace\__loadI32($l11 + 9032));
$l72 = (namespace\__loadI64($l11 + 9048));
$l20 = (int)(($l72 === 0));
B1776:
$l15 = namespace\__mul32((($l35 & 0xFFFFFFFF)), 120);
$l5 = ($l22 + $l15) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 5301) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 91);
$l33 = (namespace\__loadI32($l5 + 92));
namespace\__storeI64($l11 + 5288, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l11 + 5280, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l11 + 5272, (namespace\__loadI64($l5 + 96)));
namespace\__storeI328($l5, 0);
if ((($l17 === 0))) { goto B1633; }
namespace\__storeI64($l11 + 880, (namespace\__loadI64($l11 + 5288)));
namespace\__storeI64($l11 + 872, (namespace\__loadI64($l11 + 5280)));
namespace\__storeI64($l11 + 864, (namespace\__loadI64($l11 + 5272)));
$t544 = namespace\__loadI32($l0 + 1584);
$t545 = namespace\__loadI64($l0 + 1592);
F554::run(($l11 + 2120) & 0xFFFFFFFF, $t544, $t545, $l33);
namespace\__storeI328($l11 + 5226, 0);
$l17 = (F134::run($l18, ($l11 + 2120) & 0xFFFFFFFF));
namespace\__copy($__bloodpdfEngineM, $l63, $l58, 84);
if ((!(($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1821; }
if ((($l20 === 0))) { goto B1824; }
namespace\__store24($l11 + 9032, 0, $l73, $l22);
F646::run(($l11 + 9032) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 9048));
$l73 = (namespace\__loadI64($l11 + 9040));
$l22 = (namespace\__loadI32($l11 + 9032));
B1824:
$l5 = ($l22 + $l15) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5)) !== 1))) { goto B1839; }
F634::run($l5);
B1839:
namespace\__storeI328($l5, 1);
namespace\__copy($__bloodpdfEngineM, ($l5 + 1) & 0xFFFFFFFF, ($l11 + 893) & 0xFFFFFFFF, 91);
namespace\__storeI32($l5 + 92, $l17);
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l11 + 864)));
namespace\__storeI64($l5 + 104, (namespace\__loadI64($l11 + 872)));
namespace\__storeI64($l5 + 112, (namespace\__loadI64($l11 + 880)));
goto B1633;
B1821:
namespace\f48(592564970, 930);
namespace\__trap();
B1741:
if ((($l33 === 0))) { goto B1738; }
if ((($l17 === 7))) { goto B1739; }
if (((($l23 & 255) === 7))) { goto B1739; }
$l19 = 1;
goto B1737;
B1740:
if ((($l33 === 0))) { goto B1738; }
B1739:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1660; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1645; }
$l28 = (namespace\__loadF64($l11 + 8592)) - $l31;
if (((((int)(($l32 >= (0.0)))) === 0))) { goto B1880; }
if ((($l32 != (0.0)))) { goto B1879; }
B1880:
$l32 = 0.0;
B1879:
$l46 = (namespace\__loadF64($l11 + 8584));
$l28 = $l28 + $l32;
if ((($l46 > $l28))) { goto B1888; }
if ((($l28 != $l28))) { goto B1888; }
if ((($l46 == $l28))) { goto B1896; }
$l46 = $l28;
goto B1888;
B1896:
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
B1888:
namespace\__storeF64($l11 + 8592, $l31);
namespace\__storeF64($l11 + 8584, $l46);
$l32 = 0.0;
$l23 = 0;
$l28 = (namespace\__loadF64($l11 + 8544));
if ((($l28 >= (0.0)))) { goto B1908; }
$l28 = 0.0;
goto B1738;
B1908:
$l32 = 0.0;
$l23 = 0;
if ((($l28 != (0.0)))) { goto B1738; }
$l28 = 0.0;
$l32 = 0.0;
B1738:
$l19 = 0;
B1737:
$l46 = $l30 + $l44;
$l47 = (namespace\__loadF64($l11 + 8592)) - $l31;
$l90 = ($l87 - $l47) - $l28;
$l44 = $l90 + (0.02);
if (((($l15 ^ 4294967295) | (((int)(($l30 <= (0.0)))) ^ 4294967295)) & 1)) { goto B1930; }
if (((((int)(($l46 > $l44))) === 0))) { goto B1930; }
if ((($l5 === 0))) { goto B1935; }
namespace\__storeI328($l11 + 8856, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1888) & 0xFFFFFFFF, $l29, 112);
goto B1655;
B1935:
if (((($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1656; }
namespace\f48(592564970, 1036);
namespace\__trap();
B1930:
if ((($l19 ^ 1) | (((int)(($l46 > $l44))) ^ 1))) { goto B1947; }
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1659; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1645; }
$l28 = (namespace\__loadF64($l11 + 8584));
if ((($l28 > $l47))) { goto B1955; }
if ((($l47 != $l47))) { goto B1955; }
if ((($l28 == $l47))) { goto B1962; }
$l28 = $l47;
goto B1955;
B1962:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1955:
namespace\__storeF64($l11 + 8592, $l31);
namespace\__storeF64($l11 + 8584, $l28);
$l23 = 0;
$l28 = 0.0;
$l32 = 0.0;
$l19 = 0;
B1947:
if ((($l5 === 0))) { goto B1977; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1184) & 0xFFFFFFFF, $l71, 119);
namespace\__storeI328($l11 + 8856, 0);
goto B1657;
B1977:
if (((($l35 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1658; }
namespace\f48(592564970, 1236);
namespace\__trap();
B1662:
namespace\f48(592564970, 773);
namespace\__trap();
B1661:
namespace\f48(592564970, 911);
namespace\__trap();
B1660:
namespace\f45(592564970, 956);
namespace\__trap();
B1659:
namespace\f45(592564970, 1192);
namespace\__trap();
B1658:
if ((($l72 !== 0))) { goto B2001; }
namespace\__store24($l11 + 9032, 0, $l73, $l22);
F646::run(($l11 + 9032) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 9048));
$l73 = (namespace\__loadI64($l11 + 9040));
$l22 = (namespace\__loadI32($l11 + 9032));
B2001:
$l5 = ($l22 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 1184) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l5, 0);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
if ((($l17 === 0))) { goto B1646; }
B1657:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1304) & 0xFFFFFFFF, $l60, 112);
$t593 = namespace\__loadF64($l11 + 8568);
F652::run($l0, ($l11 + 1304) & 0xFFFFFFFF, $l28, $t593, (int)((($l41 & 255) !== 0)), $l43, $l24, $l83, $l49, $l48, $l31, $l45, ($l11 + 8592) & 0xFFFFFFFF, ($l11 + 8584) & 0xFFFFFFFF, ($l11 + 8576) & 0xFFFFFFFF, ($l11 + 8832) & 0xFFFFFFFF);
goto B1650;
B1656:
if ((($l72 !== 0))) { goto B2030; }
namespace\__store24($l11 + 9032, 0, $l73, $l22);
F646::run(($l11 + 9032) & 0xFFFFFFFF, $l73, $l73, 1185129941);
$l72 = (namespace\__loadI64($l11 + 9048));
$l73 = (namespace\__loadI64($l11 + 9040));
$l22 = (namespace\__loadI32($l11 + 9032));
B2030:
$l5 = ($l22 + (namespace\__mul32((($l35 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l5));
namespace\__copy($__bloodpdfEngineM, ($l11 + 2000) & 0xFFFFFFFF, ($l5 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l5, 0);
if ((($l17 === 0))) { goto B1654; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1888) & 0xFFFFFFFF, $l59, 112);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
B1655:
$t600 = namespace\__loadI328U($l0 + 3494);
$l39 = ((($l19 | $l38) ^ 4294967295) & $t600) & ((int)(($l24 === 0)));
if (((((int)(($l90 <= (0.5)))) === 0))) { goto B1653; }
if (($l39)) { goto B1653; }
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B1652;
B1654:
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
goto B1646;
B1653:
$l30 = (namespace\__loadF64($l11 + 1912));
if (((((int)(($l30 <= $l44))) === 0))) { goto B2068; }
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B2067;
B2068:
$t605 = namespace\__loadI64($l0 + 1592);
$l91 = (namespace\__loadI32($l11 + 1972));
if ((!(($l91 ^ \PHP_INT_MIN) < ($t605 ^ \PHP_INT_MIN)))) { goto B2082; }
$t608 = namespace\__loadI64($l0 + 2328);
$l92 = (namespace\__loadI32($l11 + 1976));
if ((!(($l92 ^ \PHP_INT_MIN) < ($t608 ^ \PHP_INT_MIN)))) { goto B2081; }
$l5 = (namespace\__loadI32($l0 + 1584));
$t612 = namespace\__loadI32($l0 + 2320);
namespace\__copy($__bloodpdfEngineM, ($l11 + 10640) & 0xFFFFFFFF, ($t612 + ((($l92 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
$l46 = (namespace\__loadF64($l11 + 10672));
$l47 = (namespace\__loadF64($l11 + 10704));
$l93 = (namespace\__loadF64($l11 + 10688));
$l94 = (namespace\__loadF64($l11 + 10720));
$t617 = namespace\__loadI32($l0 + 2840);
$l14 = (namespace\__loadI64($l0 + 2848));
F446::run(($l11 + 10608) & 0xFFFFFFFF, ($l11 + 1888) & 0xFFFFFFFF, $l37, (($l14 === 0)) ? 1299584 : $t617, $l14);
$l93 = $l94 + $l93;
$l46 = $l47 + $l46;
if ((((namespace\__loadI328U($l11 + 1994)) !== 6))) { goto B2111; }
$l95 = (namespace\__loadI32($l11 + 1920));
$l14 = 0;
namespace\__storeI64($l67, 0);
$l88 = (namespace\__loadI64($l11 + 1928));
namespace\__storeI64($l67 + 8, 0);
$l96 = (namespace\__loadI64($l11 + 1936));
namespace\__storeI64($l67 + 16, 0);
namespace\__storeI64($l11 + 10584, 0);
namespace\__storeI64($l11 + 10592, 0);
namespace\__storeI64($l11 + 10600, 0);
namespace\__storeI64($l11 + 10560, 0);
namespace\__storeI64($l11 + 10568, 0);
namespace\__storeI64($l11 + 10576, 0);
namespace\__storeI64($l11 + 10536, 0);
namespace\__storeI64($l11 + 10544, 0);
namespace\__storeI64($l11 + 10552, 0);
namespace\__zero24($l11 + 10512);
namespace\__zero24($l11 + 10488);
$l97 = 4294967295;
$l47 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l95 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l88 === $l14))) { goto B2145; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 10376) & 0xFFFFFFFF, $l5, 112);
if ((($l96 !== 0))) { goto B2151; }
F424::run(($l11 + 10376) & 0xFFFFFFFF);
B2151:
$l98 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l15 = (namespace\__loadI32($l11 + 10468));
$l33 = (namespace\__loadI32($l11 + 10464));
$l17 = (namespace\__loadI32($l11 + 10460));
$l30 = (namespace\__loadF64($l11 + 10400));
$l26 = (namespace\__loadI328U($l11 + 10482));
$t631 = ($l26 + 4294967289) & 0xFFFFFFFF;
if ($t631 === 0) { goto B2170; } elseif ($t631 === 1) { goto B2168; } elseif ($t631 === 2) { goto B2169; } elseif ($t631 === 3) { goto B2167; } else { goto B2166; }
B2170:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 9048, (namespace\__loadI64($l11 + 10392)));
namespace\__storeI64($l11 + 9040, (namespace\__loadI64($l11 + 10384)));
namespace\__storeI64($l11 + 9032, (namespace\__loadI64($l11 + 10376)));
namespace\__storeF64($l11 + 9056, $l30);
namespace\__storeI64($l16, (namespace\__loadI64($l36)));
namespace\__storeI3216($l16 + 8, (namespace\__loadI3216U($l36 + 8)));
namespace\__storeI32($l25, (namespace\__loadI32($l34)));
namespace\__storeI328($l25 + 4, (namespace\__loadI328U($l34 + 4)));
namespace\__storeI32($l11 + 9124, $l15);
namespace\__storeI32($l11 + 9120, $l33);
namespace\__storeI32($l11 + 9116, $l17);
namespace\__storeI328($l11 + 9138, 7);
$l47 = $l47 + $l30;
namespace\f439(($l11 + 10536) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF);
$l14 = $l98;
continue 2;
B2169:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 9048, (namespace\__loadI64($l11 + 10392)));
namespace\__storeI64($l11 + 9040, (namespace\__loadI64($l11 + 10384)));
namespace\__storeI64($l11 + 9032, (namespace\__loadI64($l11 + 10376)));
namespace\__storeF64($l11 + 9056, $l30);
namespace\__storeI64($l16, (namespace\__loadI64($l36)));
namespace\__storeI3216($l16 + 8, (namespace\__loadI3216U($l36 + 8)));
namespace\__storeI32($l25, (namespace\__loadI32($l34)));
namespace\__storeI328($l25 + 4, (namespace\__loadI328U($l34 + 4)));
namespace\__storeI32($l11 + 9124, $l15);
namespace\__storeI32($l11 + 9120, $l33);
namespace\__storeI32($l11 + 9116, $l17);
namespace\__storeI328($l11 + 9138, 9);
namespace\f439(($l11 + 10512) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF);
goto B2165;
B2168:
namespace\f442(0, 0, 0);
F653::run(($l11 + 10488) & 0xFFFFFFFF, $l3);
$l97 = (($l97 === 4294967295)) ? $l15 : $l97;
$l14 = $l98;
$l92 = $l33;
$l91 = $l17;
continue 2;
B2167:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 9048, (namespace\__loadI64($l11 + 10392)));
namespace\__storeI64($l11 + 9040, (namespace\__loadI64($l11 + 10384)));
namespace\__storeI64($l11 + 9032, (namespace\__loadI64($l11 + 10376)));
namespace\__storeF64($l11 + 9056, $l30);
namespace\__storeI64($l16, (namespace\__loadI64($l36)));
namespace\__storeI3216($l16 + 8, (namespace\__loadI3216U($l36 + 8)));
namespace\__storeI32($l25, (namespace\__loadI32($l34)));
namespace\__storeI328($l25 + 4, (namespace\__loadI328U($l34 + 4)));
namespace\__storeI32($l11 + 9124, $l15);
namespace\__storeI32($l11 + 9120, $l33);
namespace\__storeI32($l11 + 9116, $l17);
namespace\__storeI328($l11 + 9138, 10);
namespace\f439(($l11 + 10488) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF);
goto B2165;
B2166:
$t674 = namespace\__loadI64($l0 + 1592);
if ((!(($l17 ^ \PHP_INT_MIN) < ($t674 ^ \PHP_INT_MIN)))) { goto B2080; }
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l17 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3118)) === 0))) { goto B2297; }
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 9048, (namespace\__loadI64($l11 + 10392)));
namespace\__storeI64($l11 + 9040, (namespace\__loadI64($l11 + 10384)));
namespace\__storeI64($l11 + 9032, (namespace\__loadI64($l11 + 10376)));
namespace\__storeF64($l11 + 9056, $l30);
namespace\__storeI64($l16, (namespace\__loadI64($l36)));
namespace\__storeI3216($l16 + 8, (namespace\__loadI3216U($l36 + 8)));
namespace\__storeI32($l25, (namespace\__loadI32($l34)));
namespace\__storeI328($l25 + 4, (namespace\__loadI328U($l34 + 4)));
namespace\__storeI32($l11 + 9124, $l15);
namespace\__storeI32($l11 + 9120, $l33);
namespace\__storeI32($l11 + 9116, $l17);
namespace\__storeI328($l11 + 9138, $l26);
namespace\f439(($l11 + 10560) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF);
goto B2165;
B2297:
namespace\__storeI64($l13, (namespace\__loadI64($l3)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l4, (namespace\__loadI64($l1)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI32($l4 + 24, (namespace\__loadI32($l1 + 24)));
namespace\__storeI64($l11 + 9048, (namespace\__loadI64($l11 + 10392)));
namespace\__storeI64($l11 + 9040, (namespace\__loadI64($l11 + 10384)));
namespace\__storeI64($l11 + 9032, (namespace\__loadI64($l11 + 10376)));
namespace\__storeF64($l11 + 9056, $l30);
namespace\__storeI64($l16, (namespace\__loadI64($l36)));
namespace\__storeI3216($l16 + 8, (namespace\__loadI3216U($l36 + 8)));
namespace\__storeI32($l25, (namespace\__loadI32($l34)));
namespace\__storeI328($l25 + 4, (namespace\__loadI328U($l34 + 4)));
namespace\__storeI32($l11 + 9124, $l15);
namespace\__storeI32($l11 + 9120, $l33);
namespace\__storeI32($l11 + 9116, $l17);
namespace\__storeI328($l11 + 9138, $l26);
namespace\f439(($l11 + 10584) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF);
B2165:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B2145:
break;
}
$l14 = (namespace\__loadI64(0 + 1299352));
$l98 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l98 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l98 + 1) ? $v64 : namespace\__add64($l98, 1)))) | ($l14 & -4294967296));
namespace\f150($l95, ($l95) ? ((($l96 === 0)) ? $l88 : 0) : $l88, $l96);
namespace\__storeI6432(0 + 1299352, $l14);
$l88 = (namespace\__loadI64($l11 + 10496));
if ((((1 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN)))) { goto B2386; }
F653::run($l67, ($l11 + 10584) & 0xFFFFFFFF);
F653::run($l67, ($l11 + 10536) & 0xFFFFFFFF);
F653::run($l67, ($l11 + 10488) & 0xFFFFFFFF);
F653::run($l67, ($l11 + 10512) & 0xFFFFFFFF);
F653::run($l67, ($l11 + 10560) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B2067;
B2386:
$l17 = (namespace\__loadI32($l11 + 10488));
$l5 = ($l17 + 24) & 0xFFFFFFFF;
$l30 = $l46 + $l47;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l88 !== $l14))) { goto B2406; }
$l14 = $l88;
goto B2077;
B2406:
$t712 = namespace\__loadF64($l5);
$l30 = $l30 + $t712;
if (((((int)(($l30 <= $l44))) === 0))) { goto B2077; }
$l5 = ($l5 + 112) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B2111:
$l5 = ($l5 + ((($l91 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l88 = (namespace\__loadI64($l11 + 1928));
if ((($l88 !== 0))) { goto B2422; }
$l17 = (namespace\__loadI3216U($l11 + 1992));
if (($l17)) { goto B2428; }
$l44 = 0.5;
goto B2427;
B2428:
if ((((namespace\__loadI328U($l5 + 3074)) !== 1))) { goto B2436; }
$t720 = namespace\__loadF64($l5 + 2832);
$t721 = namespace\__loadF64($l5 + 2840);
$l44 = $t720 * $t721;
goto B2427;
B2436:
$l44 = (namespace\__loadF64($l5 + 2840));
B2427:
if (((((int)(($l90 < (($l46 + $l44) + (-0.5))))) === 0))) { goto B2448; }
if (($l39)) { goto B2451; }
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B1652;
B2451:
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B2067;
B2448:
$l30 = $l30 - $l90;
if (((((int)(($l30 > (0.0)))) === 0))) { goto B2461; }
if (((((int)(($l30 <= (0.5)))) === 0))) { goto B2460; }
B2461:
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B2067;
B2460:
$l94 = (namespace\__loadF64($l11 + 1904));
namespace\__storeF64($l11 + 9744, $l94);
$l47 = (namespace\__loadF64($l11 + 1896));
namespace\__storeF64($l11 + 9736, $l47);
$l99 = (namespace\__loadF64($l11 + 1888));
namespace\__storeF64($l11 + 9728, $l99);
namespace\__storeF64($l11 + 9752, $l90);
$l44 = $l90 - $l46;
if (((((int)(($l44 >= (0.0)))) === 0))) { goto B2482; }
if ((($l44 != (0.0)))) { goto B2481; }
B2482:
$l44 = 0.0;
B2481:
namespace\__storeF64($l11 + 10008, $l44);
$l44 = (namespace\__loadF64($l11 + 10624));
namespace\__storeF64($l11 + 10000, $l44);
namespace\__storeF64($l11 + 9992, (namespace\__loadF64($l11 + 10616)));
$l46 = (namespace\__loadF64($l11 + 10608));
namespace\__storeF64($l11 + 9984, $l46);
namespace\__zero24($l11 + 10264);
F654::run(($l11 + 9032) & 0xFFFFFFFF, $l0, ($l11 + 1888) & 0xFFFFFFFF, ($l11 + 9728) & 0xFFFFFFFF, ($l11 + 9984) & 0xFFFFFFFF, 1, 0, ($l11 + 10264) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF);
if ((($l17 === 0))) { goto B2504; }
namespace\__storeI3216($l11 + 9136, $l17);
namespace\__storeI32($l11 + 9132, (namespace\__loadI32($l11 + 1988)));
B2504:
namespace\__storeF64($l11 + 9968, $l94);
namespace\__storeF64($l11 + 9960, $l47);
namespace\__storeF64($l11 + 9952, $l99);
namespace\__storeF64($l11 + 9976, $l30);
$l30 = $l30 - $l93;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B2516; }
if ((($l30 != (0.0)))) { goto B2515; }
B2516:
$l30 = 0.0;
B2515:
namespace\__storeF64($l11 + 9944, $l30);
namespace\__storeF64($l11 + 9936, $l44);
namespace\__storeF64($l11 + 9928, $l47);
namespace\__storeF64($l11 + 9920, $l46);
namespace\__zero24($l11 + 9840);
$l17 = 0;
F654::run(($l11 + 10264) & 0xFFFFFFFF, $l0, ($l11 + 1888) & 0xFFFFFFFF, ($l11 + 9952) & 0xFFFFFFFF, ($l11 + 9920) & 0xFFFFFFFF, 0, 1, ($l11 + 9840) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF);
$t739 = namespace\__loadI32($l11 + 1920);
$t740 = namespace\__loadI64($l11 + 1936);
namespace\f442($t739, 0, $t740);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 9032) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 10264) & 0xFFFFFFFF, 112);
goto B2076;
B2422:
$l17 = 1;
$l33 = 1;
if (((((F635::run(($l11 + 1888) & 0xFFFFFFFF)) & 1) === 0))) { goto B2543; }
$l17 = (namespace\__loadI32($l5 + 3024));
$l33 = (($l17 > 1)) ? $l17 : 1;
$l5 = (namespace\__loadI32($l5 + 3020));
$l17 = (($l5 > 1)) ? $l5 : 1;
B2543:
$l15 = (namespace\__loadI32($l11 + 1920));
$l44 = (namespace\__loadF64($l11 + 10616));
$l96 = (F655::run($l15, $l88, $l46, $l93, $l90, 0.02, $l44, 1, $l17, $l33, $l39, 1));
if ((($l96 > -1))) { goto B2554; }
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B1652;
B2554:
if (((($l96 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN)))) { goto B2566; }
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B2067;
B2566:
$l14 = 0;
namespace\__storeI64($l67, 0);
namespace\__storeI64($l67 + 8, 0);
$l98 = (namespace\__loadI64($l11 + 1936));
namespace\__storeI64($l67 + 16, 0);
$l5 = 0;
$l100 = 0;
if ((($l96 === 0))) { goto B2580; }
namespace\f73(($l11 + 32) & 0xFFFFFFFF, 0, 0, 0, 112, $l96, 0, 1706283567);
$l5 = (namespace\__loadI32($l11 + 32));
$l100 = (namespace\__loadI64($l11 + 48));
B2580:
namespace\__store24($l11 + 9896, $l100, 0, $l5);
namespace\f73(($l11 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, (\is_int($v64 = $l88 - $l96) ? $v64 : namespace\__sub64($l88, $l96)), 0, 1706283567);
namespace\__storeI64($l11 + 9880, 0);
namespace\__storeI32($l11 + 9876, 0);
namespace\__storeI64($l11 + 9888, (namespace\__loadI64($l11 + 24)));
namespace\__storeI6432($l11 + 9872, (namespace\__loadI64($l11 + 8)));
$l5 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l88 === $l14))) { goto B2601; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 9032) & 0xFFFFFFFF, $l5, 112);
if ((($l98 !== 0))) { goto B2607; }
F424::run(($l11 + 9032) & 0xFFFFFFFF);
B2607:
namespace\f439(((($l14 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN))) ? (($l11 + 9896) & 0xFFFFFFFF) : (($l11 + 9872) & 0xFFFFFFFF), ($l11 + 9032) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B2601:
$l14 = (namespace\__loadI64(0 + 1299352));
$l96 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l96 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l96 + 1) ? $v64 : namespace\__add64($l96, 1)))) | ($l14 & -4294967296));
namespace\f150($l15, (($l98 === 0)) ? $l88 : 0, $l98);
namespace\__storeI6432(0 + 1299352, $l14);
$l14 = (namespace\__loadI64($l11 + 9904));
$l88 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if (((($l14 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN)))) { goto B2079; }
$l5 = ((namespace\__loadI32($l11 + 9896)) + (namespace\__mul32((($l88 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t762 = namespace\__loadF64($l5 + 8);
$t763 = namespace\__loadF64($l5 + 24);
$l47 = ($t762 + $t763) - $l44;
if (((((int)(($l47 >= (0.0)))) === 0))) { goto B2630; }
if ((($l47 != (0.0)))) { goto B2629; }
B2630:
$l47 = 0.0;
B2629:
$l99 = (namespace\__loadF64($l11 + 1904));
namespace\__storeF64($l11 + 10000, $l99);
$l94 = (namespace\__loadF64($l11 + 1896));
namespace\__storeF64($l11 + 9992, $l94);
$l101 = (namespace\__loadF64($l11 + 1888));
namespace\__storeF64($l11 + 9984, $l101);
$l102 = (namespace\__loadF64($l11 + 10624));
namespace\__storeF64($l11 + 9968, $l102);
namespace\__storeF64($l11 + 9960, $l44);
$l103 = (namespace\__loadF64($l11 + 10608));
namespace\__storeF64($l11 + 9952, $l103);
namespace\__storeF64($l11 + 9976, $l47);
$l44 = $l46 + $l47;
namespace\__storeF64($l11 + 10008, (($l90 > $l44)) ? ((($l90 < $l30)) ? $l90 : $l44) : $l44);
F654::run(($l11 + 10264) & 0xFFFFFFFF, $l0, ($l11 + 1888) & 0xFFFFFFFF, ($l11 + 9984) & 0xFFFFFFFF, ($l11 + 9952) & 0xFFFFFFFF, 1, 0, ($l11 + 9896) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l11 + 9880));
if ((($l14 === 0))) { goto B2078; }
$l5 = (namespace\__loadI32($l11 + 9872));
$l17 = ($l5 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t774 = namespace\__loadF64((($l17 + 4294967192) & 0xFFFFFFFF));
$t775 = namespace\__loadF64((($l17 + 4294967208) & 0xFFFFFFFF));
$l30 = (namespace\__loadF64($l5 + 8));
$l44 = ($t774 + $t775) - $l30;
if (((((int)(($l44 >= (0.0)))) === 0))) { goto B2668; }
if ((($l44 != (0.0)))) { goto B2667; }
B2668:
$l44 = 0.0;
B2667:
$l30 = $l94 - $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2685; }
F612::run($l5, 0.0, $l30, $l57, $l42);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B2685:
namespace\__storeF64($l11 + 9936, $l99);
namespace\__storeF64($l11 + 9928, $l94);
namespace\__storeF64($l11 + 9920, $l101);
namespace\__storeF64($l11 + 9856, $l102);
namespace\__storeF64($l11 + 9848, $l94);
namespace\__storeF64($l11 + 9840, $l103);
namespace\__storeF64($l11 + 9864, $l44);
namespace\__storeF64($l11 + 9944, $l93 + $l44);
$l17 = 0;
F654::run(($l11 + 9728) & 0xFFFFFFFF, $l0, ($l11 + 1888) & 0xFFFFFFFF, ($l11 + 9920) & 0xFFFFFFFF, ($l11 + 9840) & 0xFFFFFFFF, 0, 1, ($l11 + 9872) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF);
namespace\f442(0, 0, 0);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 10264) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 9728) & 0xFFFFFFFF, 112);
goto B2076;
B2082:
namespace\f48(853141783, 29);
namespace\__trap();
B2081:
namespace\f48(853141783, 37);
namespace\__trap();
B2080:
namespace\f48(853141783, 163);
namespace\__trap();
B2079:
namespace\f45(853141783, 755);
namespace\__trap();
B2078:
namespace\f48(853141783, 824);
namespace\__trap();
B2077:
$l5 = (int)(($l14 !== 0));
if (($l39 | $l5)) { goto B2726; }
F653::run($l67, ($l11 + 10584) & 0xFFFFFFFF);
F656::run(($l11 + 1888) & 0xFFFFFFFF, ($l11 + 10536) & 0xFFFFFFFF, ($l11 + 10488) & 0xFFFFFFFF, ($l11 + 10512) & 0xFFFFFFFF, $l91, $l92, $l46, $l47);
F653::run($l67, ($l11 + 10560) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B1652;
B2726:
$l96 = ($l5) ? $l14 : 1;
if (((($l96 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN)))) { goto B2736; }
F653::run($l67, ($l11 + 10584) & 0xFFFFFFFF);
F656::run(($l11 + 1888) & 0xFFFFFFFF, ($l11 + 10536) & 0xFFFFFFFF, ($l11 + 10488) & 0xFFFFFFFF, ($l11 + 10512) & 0xFFFFFFFF, $l91, $l92, $l46, $l47);
F653::run($l67, ($l11 + 10560) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 1888) & 0xFFFFFFFF, 112);
goto B2067;
B2736:
$l14 = 0;
namespace\__zero24($l11 + 9984);
namespace\__storeI64($l11 + 9952, 0);
namespace\__storeI64($l11 + 9960, 0);
namespace\__storeI64($l11 + 9968, 0);
$l98 = (namespace\__loadI64($l11 + 10504));
$l5 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l88 === $l14))) { goto B2756; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 10264) & 0xFFFFFFFF, $l5, 112);
namespace\f439(((($l14 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN))) ? (($l11 + 9984) & 0xFFFFFFFF) : (($l11 + 9952) & 0xFFFFFFFF), ($l11 + 10264) & 0xFFFFFFFF);
$l5 = ($l5 + 112) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B2756:
$l14 = (namespace\__loadI64(0 + 1299352));
$l96 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l96 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l96 + 1) ? $v64 : namespace\__add64($l96, 1)))) | ($l14 & -4294967296));
namespace\f150($l17, ($l17) ? ((($l98 === 0)) ? $l88 : 0) : $l88, $l98);
namespace\__storeI6432(0 + 1299352, $l14);
namespace\__storeI64($l11 + 10240, 0);
namespace\__storeI64($l11 + 10248, 0);
namespace\__storeI64($l11 + 10256, 0);
$l5 = (namespace\__loadI32($l11 + 10536));
$l14 = (namespace\__loadI64($l11 + 10544));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2781; }
F657::run(($l11 + 9032) & 0xFFFFFFFF, $l5, $l57, $l42);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
namespace\f439(($l11 + 10240) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF);
continue 1;
}
B2781:
namespace\__storeI64($l11 + 9744, (namespace\__loadI64($l11 + 10000)));
namespace\__storeI64($l11 + 9736, (namespace\__loadI64($l11 + 9992)));
namespace\__storeI64($l11 + 9728, (namespace\__loadI64($l11 + 9984)));
namespace\__storeI64($l11 + 9048, 0);
namespace\__storeI64($l11 + 9040, 0);
namespace\__storeI64($l11 + 9032, 0);
F658::run(($l11 + 10128) & 0xFFFFFFFF, $l0, ($l11 + 1888) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF, ($l11 + 10536) & 0xFFFFFFFF, ($l11 + 9728) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF, $l91, $l92, $l46, 0.0, 1, 0);
$l17 = (int)(($l97 === 4294967295));
if (($l17)) { goto B2803; }
$l14 = (namespace\__loadI64($l11 + 10168));
if (((((int)(($l14 === 0))) === 0))) { goto B2808; }
$l5 = 1299584;
goto B2807;
B2808:
$l5 = (namespace\__loadI32($l11 + 10160));
if ((((namespace\__loadI64($l11 + 10176)) !== 0))) { goto B2807; }
namespace\__store24($l11 + 9728, 0, $l14, $l5);
namespace\f528(($l11 + 9728) & 0xFFFFFFFF, $l14, $l14, 1706283567);
namespace\__storeI32($l11 + 10164, 0);
namespace\__storeI64($l11 + 10176, (namespace\__loadI64($l11 + 9744)));
namespace\__storeI64($l11 + 10168, (namespace\__loadI64($l11 + 9736)));
$l5 = (namespace\__loadI32($l11 + 9728));
namespace\__storeI32($l11 + 10160, $l5);
B2807:
$l5 = ($l5 + 92) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2803; }
if ((((namespace\__loadI328U((($l5 + 14) & 0xFFFFFFFF))) !== 8))) { goto B2840; }
namespace\__storeI32($l5, $l97);
B2840:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B2803:
if ((((namespace\__loadI64($l11 + 10592)) === 0))) { goto B2852; }
$l14 = (namespace\__loadI64($l66));
namespace\__storeI64($l66, 0);
$l88 = (namespace\__loadI64($l66 + 8));
namespace\__storeI64($l66 + 8, 0);
$l96 = (namespace\__loadI64($l66 + 16));
namespace\__storeI64($l66 + 16, 0);
namespace\__storeI64($l11 + 9936, $l96);
namespace\__storeI64($l11 + 9928, $l88);
namespace\__storeI64($l11 + 9920, $l14);
F653::run($l66, ($l11 + 10584) & 0xFFFFFFFF);
F653::run($l66, ($l11 + 9920) & 0xFFFFFFFF);
goto B2851;
B2852:
$t808 = namespace\__loadI32($l11 + 10584);
$t809 = namespace\__loadI64($l11 + 10600);
namespace\f150($t808, 0, $t809);
B2851:
namespace\__storeI64($l11 + 9048, (namespace\__loadI64($l11 + 9968)));
namespace\__storeI64($l11 + 9040, (namespace\__loadI64($l11 + 9960)));
namespace\__storeI64($l11 + 9032, (namespace\__loadI64($l11 + 9952)));
F658::run(($l11 + 10016) & 0xFFFFFFFF, $l0, ($l11 + 1888) & 0xFFFFFFFF, ($l11 + 10640) & 0xFFFFFFFF, ($l11 + 10240) & 0xFFFFFFFF, ($l11 + 9032) & 0xFFFFFFFF, ($l11 + 10512) & 0xFFFFFFFF, $l91, $l92, 0.0, $l93, 0, 1);
$t813 = namespace\__loadI32($l11 + 1920);
$t814 = namespace\__loadI64($l11 + 1928);
$t815 = namespace\__loadI64($l11 + 1936);
namespace\f442($t813, $t814, $t815);
if (($l17)) { goto B2887; }
$l88 = (namespace\__loadI64($l0 + 2848));
if ((!(($l97 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN)))) { goto B2887; }
$t819 = namespace\__loadI32($l42);
namespace\__copy($__bloodpdfEngineM, ($l11 + 9032) & 0xFFFFFFFF, ($t819 + ((($l97 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF, 696);
F659::run(($l11 + 9032) & 0xFFFFFFFF);
$t820 = namespace\f69($l42, 696, 1706283567);
namespace\__copy($__bloodpdfEngineM, $t820, ($l11 + 9032) & 0xFFFFFFFF, 696);
$l14 = (namespace\__loadI64($l11 + 10056));
if (((((int)(($l14 === 0))) === 0))) { goto B2900; }
$l5 = 1299584;
goto B2899;
B2900:
$l5 = (namespace\__loadI32($l11 + 10048));
if ((((namespace\__loadI64($l11 + 10064)) !== 0))) { goto B2899; }
namespace\__store24($l11 + 9728, 0, $l14, $l5);
namespace\f528(($l11 + 9728) & 0xFFFFFFFF, $l14, $l14, 1706283567);
namespace\__storeI32($l11 + 10052, 0);
namespace\__storeI64($l11 + 10064, (namespace\__loadI64($l11 + 9744)));
namespace\__storeI64($l11 + 10056, (namespace\__loadI64($l11 + 9736)));
$l5 = (namespace\__loadI32($l11 + 9728));
namespace\__storeI32($l11 + 10048, $l5);
B2899:
$l17 = ($l88 & 0xFFFFFFFF);
$l5 = ($l5 + 92) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B2887; }
if ((((namespace\__loadI328U((($l5 + 14) & 0xFFFFFFFF))) !== 8))) { goto B2933; }
namespace\__storeI32($l5, $l17);
B2933:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B2887:
if ((((namespace\__loadI64($l11 + 10568)) === 0))) { goto B2945; }
F653::run($l65, ($l11 + 10560) & 0xFFFFFFFF);
goto B2944;
B2945:
$t834 = namespace\__loadI32($l11 + 10560);
$t835 = namespace\__loadI64($l11 + 10576);
namespace\f150($t834, 0, $t835);
B2944:
namespace\__copy($__bloodpdfEngineM, $l68, ($l11 + 10128) & 0xFFFFFFFF, 112);
namespace\__copy($__bloodpdfEngineM, $l69, ($l11 + 10016) & 0xFFFFFFFF, 112);
$l17 = 0;
B2076:
$l5 = 0;
goto B1651;
B2067:
$l5 = 0;
$l17 = 1;
goto B1651;
B1652:
$l5 = 1;
$l17 = 0;
B1651:
namespace\__copy($__bloodpdfEngineM, ($l11 + 9032) & 0xFFFFFFFF, ($l11 + 1768) & 0xFFFFFFFF, 119);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1768) & 0xFFFFFFFF, 0, 119);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1528) & 0xFFFFFFFF, ($l11 + 1648) & 0xFFFFFFFF, 119);
namespace\__fill($__bloodpdfEngineM, ($l11 + 1648) & 0xFFFFFFFF, 0, 119);
if (($l5)) { goto B2974; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1416) & 0xFFFFFFFF, $l64, 112);
$t837 = namespace\__loadF64($l11 + 8568);
F652::run($l0, ($l11 + 1416) & 0xFFFFFFFF, $l28, $t837, (int)((($l41 & 255) !== 0)), $l43, $l24, $l83, $l49, $l48, $l31, $l45, ($l11 + 8592) & 0xFFFFFFFF, ($l11 + 8584) & 0xFFFFFFFF, ($l11 + 8576) & 0xFFFFFFFF, ($l11 + 8832) & 0xFFFFFFFF);
if (($l17)) { goto B1650; }
namespace\__copy($__bloodpdfEngineM, $l64, $l62, 112);
if ((((namespace\__loadI328U($l11 + 8856)) !== 1))) { goto B2983; }
F634::run(($l11 + 8856) & 0xFFFFFFFF);
B2983:
namespace\__storeI328($l11 + 8856, 1);
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 9032) & 0xFFFFFFFF, 119);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1649; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1633; }
namespace\__storeF64($l11 + 8592, $l31);
goto B1647;
B2974:
if (($l17)) { goto B1646; }
namespace\__copy($__bloodpdfEngineM, $l64, $l62, 112);
if ((((namespace\__loadI328U($l11 + 8856)) !== 1))) { goto B3002; }
F634::run(($l11 + 8856) & 0xFFFFFFFF);
B3002:
namespace\__storeI328($l11 + 8856, 1);
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 9032) & 0xFFFFFFFF, 119);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l24 === 0))) { goto B1648; }
if ((!(($l24 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B1633; }
$l30 = (namespace\__loadF64($l11 + 8584));
$l28 = (namespace\__loadF64($l11 + 8592)) - $l31;
if ((($l30 > $l28))) { goto B3015; }
if ((($l28 != $l28))) { goto B3015; }
if ((($l30 == $l28))) { goto B3024; }
$l30 = $l28;
goto B3015;
B3024:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l30))[1]))))[1];
B3015:
namespace\__storeF64($l11 + 8592, $l31);
namespace\__storeF64($l11 + 8584, $l30);
goto B1647;
B1650:
$l19 = 1;
$l32 = (namespace\__loadF64($l11 + 8560));
$l23 = $l21;
goto B1646;
B1649:
namespace\f45(592564970, 1104);
namespace\__trap();
B1648:
namespace\f45(592564970, 1151);
namespace\__trap();
B1647:
$l23 = 0;
$l32 = 0.0;
$l19 = 0;
B1646:
$l20 = ($l20 + 1) & 0xFFFFFFFF;
$l17 = (namespace\__loadI328U($l11 + 8856));
continue 1;
B1645:
break;
}
$l19 = 1;
B1633:
$l33 = (namespace\__loadI328U($l11 + 8856));
$l20 = $l33 | ((int)((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))));
$l28 = (namespace\__loadF64($l11 + 8584));
if (((($l19 & 1) === 0))) { goto B3066; }
if (((((int)(($l32 > (0.0)))) === 0))) { goto B3066; }
if (($l20)) { goto B3066; }
$l30 = $l86;
$t860 = namespace\__loadF64($l11 + 8592);
$l32 = $l32 + ($t860 - $l31);
if ((($l86 < $l32))) { goto B3074; }
$l30 = $l86;
if ((($l32 != $l32))) { goto B3074; }
if ((($l86 == $l32))) { goto B3082; }
$l30 = $l32;
goto B3074;
B3082:
$l30 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l32))[1]) | (\unpack('q', \pack('e', $l86))[1]))))[1];
B3074:
if ((($l28 > $l30))) { goto B3090; }
if ((($l30 != $l30))) { goto B3090; }
if ((($l28 == $l30))) { goto B3095; }
$l28 = $l30;
goto B3090;
B3095:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B3090:
namespace\__storeF64($l11 + 8584, $l28);
B3066:
$l28 = ($l20) ? ((($l86 > $l28)) ? $l86 : $l28) : $l28;
$l40 = (namespace\__loadI64($l11 + 8576));
if ((($l40 === 0))) { goto B3108; }
if ((($l28 > (0.0)))) { goto B3107; }
B3108:
$l30 = $l31 + $l28;
goto B3106;
B3107:
if (($l41 & 255)) { goto B3121; }
$l14 = 0;
goto B3120;
B3121:
$l14 = (\is_int($v64 = $l56 - $l40) ? $v64 : namespace\__sub64($l56, $l40));
if (((($l56 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3119; }
$l40 = ((($l56 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l56;
B3120:
$l30 = $l31 + $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l14))) { goto B3106; }
$l5 = (namespace\f69(($l11 + 8808) & 0xFFFFFFFF, 24, 1185129941));
namespace\__storeF64($l5 + 16, $l30);
namespace\__storeF64($l5 + 8, $l31);
namespace\__storeF64($l5, $l54 + ($l49 + ($l83 + ($l55 * (namespace\__u64tof($l14))))));
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B3119:
namespace\f45(592564970, 1332);
namespace\__trap();
B3106:
$l32 = 0.0;
$l38 = 1;
$l26 = 0;
$l17 = 0;
$l15 = 0;
$l5 = $l33;
if ((($l20 === 0))) { continue 2; }
goto B1149;
B1348:
$l5 = ($l5 + 120) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
break;
}
B1160:
if (((($l15 & 255) === 1))) { goto B1158; }
goto B1151;
B1159:
if (((($l15 & 255) !== 1))) { goto B1151; }
B1158:
F634::run(($l11 + 8856) & 0xFFFFFFFF);
B1151:
F660::run($l22, $l73, $l72);
$t877 = namespace\__loadI32($l11 + 784);
$t878 = namespace\__loadI64($l11 + 792);
$t879 = namespace\__loadI64($l11 + 800);
namespace\f442($t877, $t878, $t879);
goto B905;
B1150:
if ((((($l38 | $l20) & 1) === 0))) { goto B1148; }
$l33 = $l26;
$l5 = $l17;
B1149:
$l19 = ((int)(!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) & ((int)((($l5 & 255) === 0)));
$l28 = ($l19) ? $l52 : (($l50 & 1) ? $l52 : (0.0));
$l31 = 0.0;
$l30 = $l30 - $l85;
if (((((int)(($l30 >= (0.0)))) === 0))) { goto B3190; }
$l31 = $l30;
if ((($l30 != (0.0)))) { goto B3190; }
$l31 = 0.0;
B3190:
namespace\__storeF64($l11 + 1168, (namespace\__loadF64($l11 + 768)));
namespace\__storeF64($l11 + 1160, $l80);
$t884 = namespace\__loadF64($l11 + 752);
namespace\__storeF64($l11 + 1152, $l82 + $t884);
$l31 = ($l78 + $l31) + $l28;
$l31 = ($l19) ? $l31 : ((($l79 > $l31)) ? $l79 : $l31);
namespace\__storeF64($l11 + 1176, $l31);
$l28 = ($l31 - $l78) - $l28;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B3208; }
if ((($l28 != (0.0)))) { goto B3207; }
B3208:
$l28 = 0.0;
B3207:
namespace\__storeF64($l11 + 1144, $l28);
namespace\__storeF64($l11 + 1136, (namespace\__loadF64($l11 + 9016)));
namespace\__storeF64($l11 + 1128, $l85);
namespace\__storeF64($l11 + 1120, $l83);
if (((($l76 & 1) === 0))) { goto B3222; }
F444::run($l0, ($l11 + 752) & 0xFFFFFFFF, $l45, $l80);
F445::run($l0, ($l11 + 752) & 0xFFFFFFFF, $l45, $l2, $l80);
B3222:
F661::run(($l11 + 1008) & 0xFFFFFFFF, ($l11 + 752) & 0xFFFFFFFF, ($l11 + 1152) & 0xFFFFFFFF, ($l11 + 1120) & 0xFFFFFFFF, $l76, $l19, ($l11 + 8832) & 0xFFFFFFFF, $l18, $l37, $l42);
$l14 = (F143::run(($l11 + 1008) & 0xFFFFFFFF, $l42));
$l40 = (namespace\__loadI64($l0 + 2848));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B1145; }
$l5 = (namespace\__loadI32($l0 + 2840));
if ((((namespace\__loadI64($l0 + 2856)) !== 0))) { goto B3237; }
namespace\__store24($l11 + 9032, 0, $l40, $l5);
namespace\f144(($l11 + 9032) & 0xFFFFFFFF, $l40, $l40, 1185129941);
$l5 = (namespace\__loadI32($l11 + 9032));
$l40 = (namespace\__loadI64($l11 + 9040));
namespace\__store24($l0 + 2840, (namespace\__loadI64($l11 + 9048)), $l40, $l5);
B3237:
$l17 = namespace\__mul32((($l14 & 0xFFFFFFFF)), 696);
$l20 = ($l5 + $l17) & 0xFFFFFFFF;
$l5 = ($l20 + 456) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l20 + 472)) === 0))) { goto B3259; }
namespace\f80((namespace\__loadI6432U($l5)));
B3259:
namespace\__zero24($l5);
$l17 = ((namespace\__loadI32($l42)) + $l17) & 0xFFFFFFFF;
$l5 = ($l17 + 480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l17 + 496)) === 0))) { goto B3272; }
namespace\f80((namespace\__loadI6432U($l5)));
B3272:
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l11 + 8824)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l11 + 8816)));
namespace\__storeI64($l5, (namespace\__loadI64($l11 + 8808)));
F614::run($l0, $l45, ($l11 + 1008) & 0xFFFFFFFF);
$l76 = 0;
namespace\__storeI328($l0 + 3494, 0);
$t908 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l31 + $t908);
if (($l19)) { continue 2; }
F453::run($l0);
$t910 = namespace\__loadI6432U($l0 + 3448);
F456::run($l0, $l6, $l7, $l8, $l9, $l10, $t910);
continue 2;
B1148:
if ((((namespace\__loadI64($l11 + 8824)) === 0))) { goto B3297; }
namespace\f80((namespace\__loadI6432U($l11 + 8808)));
B3297:
$t914 = namespace\__loadI32($l11 + 8832);
$t915 = namespace\__loadI64($l11 + 8840);
$t916 = namespace\__loadI64($l11 + 8848);
namespace\f150($t914, $t915, $t916);
F453::run($l0);
continue 1;
}
B1145:
break;
}
namespace\f48(592564970, 1506);
namespace\__trap();
B1050:
namespace\f48(592564970, 47);
namespace\__trap();
B1034:
namespace\f48(592564970, 8);
namespace\__trap();
B979:
namespace\f45(1903025958, 1052);
namespace\__trap();
B909:
namespace\f48(1903025958, 982);
namespace\__trap();
B908:
namespace\f48(1903025958, 971);
namespace\__trap();
B907:
namespace\f45(1903025958, 943);
namespace\__trap();
B906:
$t917 = ($l15 + 4294967291) & 0xFFFFFFFF;
if ($t917 === 0) { goto B3340; } elseif ($t917 === 1) { goto B3342; } else { goto B3341; }
B3342:
$l4 = (namespace\__loadI328U($l1));
$l12 = 0;
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { goto B3350; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 5392) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 112);
F662::run($l0, ($l11 + 5392) & 0xFFFFFFFF, $l2, $l6, $l7, $l8, $l9, $l10);
B3350:
namespace\__storeI328($l0 + 3493, 1);
F631::run($l0, $l27);
goto B103;
B3341:
if ((($l15 !== 4))) { goto B3339; }
if (((($l25 & 255) > 1))) { goto B3339; }
B3340:
$l4 = (namespace\__loadI328U($l1));
$l12 = 0;
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { goto B3336; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1648) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 112);
$l25 = ($l0 + 2912) & 0xFFFFFFFF;
$l91 = (F636::run(($l11 + 1648) & 0xFFFFFFFF, $l18, $l25));
namespace\__storeI64($l11 + 11008, (namespace\__loadI64($l11 + 1696)));
$l73 = (namespace\__loadI64($l11 + 1688));
namespace\__storeI64($l11 + 11000, $l73);
$l35 = (namespace\__loadI64($l11 + 1680));
namespace\__storeI64($l11 + 10992, $l35);
$l14 = 0;
namespace\__storeI64($l11 + 1680, 0);
namespace\__storeI64($l11 + 1688, 0);
namespace\__storeI64($l11 + 1696, 0);
$l5 = ($l35 & 0xFFFFFFFF);
if ((($l73 === 0))) { goto B3388; }
$l1 = ($l5 + 4294967184) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l73 !== $l14))) { goto B3395; }
$l14 = $l73;
goto B3392;
B3395:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$t930 = namespace\__loadI32($l0 + 2320);
$t931 = namespace\__loadI64($l0 + 2328);
if (((((F663::run($l1, $l18, $t930, $t931)) & 1) === 0))) { continue 1; }
break;
}
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
B3392:
$l36 = 1;
$l33 = (namespace\__loadI32($l11 + 1732));
if (($l13 & 1)) { goto B3418; }
$t936 = namespace\__loadI64($l0 + 1592);
$l100 = $l33;
if ((!(($l100 ^ \PHP_INT_MIN) < ($t936 ^ \PHP_INT_MIN)))) { goto B3415; }
$l36 = (int)(((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l33 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3108)) !== 2));
goto B3417;
B3418:
$t940 = namespace\__loadI64($l0 + 1592);
$l100 = $l33;
if ((!(($l100 ^ \PHP_INT_MIN) < ($t940 ^ \PHP_INT_MIN)))) { goto B3416; }
B3417:
$l26 = (namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l33 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3097));
$l15 = (namespace\__loadI328U($l11 + 1754));
if ((($l13 | ((int)(($l15 === 5)))) & 1)) { goto B3441; }
$l28 = (F455::run($l0));
$l31 = (namespace\__loadF64($l11 + 1672));
if ((($l31 > ($l28 + (0.02))))) { goto B3441; }
if ((((int)(!(($l14 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) | ($l36 ^ 1))) { goto B3452; }
$t950 = namespace\f440($l0);
if ((($l31 > ($t950 + (0.02))))) { goto B3441; }
B3452:
namespace\__zero24($l11 + 10968);
$l38 = 0;
goto B3440;
B3441:
namespace\__zero24($l11 + 10968);
$l1 = ((namespace\__loadI32($l0 + 3472)) + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B3438; }
namespace\__storeI32($l0 + 3472, $l1);
$l35 = (namespace\__loadI64($l11 + 11008));
namespace\__storeI64($l11 + 11008, 0);
namespace\__storeI64($l11 + 10992, 0);
namespace\__storeI64($l11 + 11000, 0);
$l14 = $l73;
$l1 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B3480; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 1768) & 0xFFFFFFFF, $l1, 112);
if ((($l35 !== 0))) { goto B3486; }
F424::run(($l11 + 1768) & 0xFFFFFFFF);
B3486:
$t957 = namespace\__loadI64($l0 + 1592);
$l4 = (namespace\__loadI32($l11 + 1852));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t957 ^ \PHP_INT_MIN)))) { goto B3439; }
namespace\f439((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) === 2)) ? (($l11 + 10968) & 0xFFFFFFFF) : (($l11 + 10992) & 0xFFFFFFFF), ($l11 + 1768) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B3480:
$l14 = (namespace\__loadI64(0 + 1299352));
$l40 = $l14 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l40 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1)))) | ($l14 & -4294967296));
namespace\f150($l5, ($l5) ? ((($l35 === 0)) ? $l73 : 0) : $l73, $l35);
namespace\__storeI6432(0 + 1299352, $l14);
$l38 = 1;
$l73 = (namespace\__loadI64($l11 + 11000));
B3440:
$l14 = 0;
$l1 = 0;
$l35 = 0;
if ((($l73 === 0))) { goto B3517; }
namespace\f73(($l11 + 88) & 0xFFFFFFFF, 0, 0, 0, 8, $l73, 0, 2668262901);
$l1 = (namespace\__loadI32($l11 + 88));
$l35 = (namespace\__loadI64($l11 + 104));
B3517:
namespace\__store24($l11 + 10264, $l35, 0, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l73 === $l14))) { goto B3530; }
namespace\__storeI64((namespace\f69(($l11 + 10264) & 0xFFFFFFFF, 8, 2668262901)), $l14);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B3530:
if ((((1 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3541; }
$l19 = (namespace\__loadI32($l11 + 10992));
$l96 = (namespace\__loadI64($l11 + 10272));
$l3 = (namespace\__loadI32($l11 + 10264));
goto B3337;
B3541:
namespace\__storeI64($l11 + 10144, (namespace\__loadI64($l11 + 10280)));
namespace\__storeI64($l11 + 10136, (namespace\__loadI64($l11 + 10272)));
namespace\__storeI64($l11 + 10128, (namespace\__loadI64($l11 + 10264)));
F664::run(($l11 + 10128) & 0xFFFFFFFF);
$l19 = (namespace\__loadI32($l11 + 10992));
$l20 = (namespace\__loadI32($l11 + 10128));
$l43 = (namespace\__loadI64($l11 + 10136));
$l96 = (namespace\__loadI64($l11 + 10272));
$l3 = (namespace\__loadI32($l11 + 10264));
$l72 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l72 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3338; }
$l56 = $l72 << (1 & 63);
$l40 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l40 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3582; }
$l1 = 0;
$l14 = $l73;
$l35 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B3590; }
$l72 = $l56;
continue 3;
B3590:
if ((($l35 === 0))) { goto B3596; }
$t985 = namespace\__loadI64((($l20 + $l1) & 0xFFFFFFFF));
namespace\__storeI64((($l3 + $l1) & 0xFFFFFFFF), $t985);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
B3596:
break;
}
namespace\f48(1334131450, 315);
namespace\__trap();
B3582:
$l14 = (\is_int($v64 = $l40 + $l56) ? $v64 : namespace\__add64($l40, $l56));
$l98 = ((($l73 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l73 : $l14;
$l4 = ($l20 + (((($l40 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l40 + $l72) ? $v64 : namespace\__add64($l40, $l72));
$l51 = ((($l73 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l73 : $l14;
$l24 = $l51;
$l35 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l35 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B3621; }
if (((($l24 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B3620; }
B3621:
$l14 = 0;
$l88 = (\is_int($v64 = $l51 - $l35) ? $v64 : namespace\__sub64($l51, $l35));
$l88 = ((($l51 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN))) ? 0 : $l88;
$l51 = (\is_int($v64 = $l96 - $l35) ? $v64 : namespace\__sub64($l96, $l35));
$l51 = ((($l96 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? 0 : $l51;
$l17 = ($l3 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = 0;
$l1 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = (\is_int($v64 = $l40 + $l14) ? $v64 : namespace\__add64($l40, $l14));
if ((($l88 !== $l14))) { goto B3639; }
$l14 = (\is_int($v64 = $l98 - $l24) ? $v64 : namespace\__sub64($l98, $l24));
$l14 = ((($l98 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? 0 : $l14;
$l40 = (\is_int($v64 = $l96 - $l24) ? $v64 : namespace\__sub64($l96, $l24));
$l40 = ((($l96 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? 0 : $l40;
$l4 = ($l3 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B3650; }
$l40 = $l98;
continue 4;
B3650:
if ((($l40 === 0))) { goto B3656; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3647; }
namespace\__storeI64($l1, (namespace\__loadI64($l4)));
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : namespace\__add64($l40, -1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
continue 1;
B3656:
break;
}
namespace\f48(1334131450, 286);
namespace\__trap();
B3647:
namespace\f48(1334131450, 282);
namespace\__trap();
B3639:
if ((($l51 === $l14))) { goto B3678; }
if ((!(($l35 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3635; }
$t995 = namespace\__loadI64((($l17 + $l5) & 0xFFFFFFFF));
namespace\__storeI64((($l4 + $l5) & 0xFFFFFFFF), $t995);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
B3678:
break;
}
namespace\f48(1334131450, 260);
namespace\__trap();
B3635:
namespace\f48(1334131450, 256);
namespace\__trap();
B3620:
if ((!(($l24 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B3698; }
$l14 = (namespace\__loadI64((($l3 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3573; }
$l88 = (namespace\__loadI64((($l3 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l88 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B3572; }
$t1001 = namespace\__loadF64((($l19 + (namespace\__mul32((($l88 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 8);
$t1002 = namespace\__loadF64((($l19 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 8);
if ((($t1001 > ($t1002 + (0.5))))) { goto B3710; }
if ((!(($l40 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3571; }
namespace\__storeI64($l4, $l88);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : namespace\__add64($l35, 1));
goto B3709;
B3710:
if ((!(($l40 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B3570; }
namespace\__storeI64($l4, $l14);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
B3709:
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
continue 1;
B3698:
break;
}
break;
}
break;
}
namespace\f48(1334131450, 212);
namespace\__trap();
B3573:
namespace\f48(1334131450, 208);
namespace\__trap();
B3572:
namespace\f48(1334131450, 200);
namespace\__trap();
B3571:
namespace\f48(1334131450, 217);
namespace\__trap();
B3570:
namespace\f48(1334131450, 230);
namespace\__trap();
B3439:
namespace\f48(1334131450, 116);
namespace\__trap();
B3438:
namespace\f45(1334131450, 104);
namespace\__trap();
B3416:
namespace\f48(1334131450, 57);
namespace\__trap();
B3415:
namespace\f48(1334131450, 48);
namespace\__trap();
B3388:
$t1006 = namespace\__loadI64($l11 + 11008);
namespace\f150($l5, 0, $t1006);
namespace\__copy($__bloodpdfEngineM, ($l11 + 5392) & 0xFFFFFFFF, ($l11 + 1648) & 0xFFFFFFFF, 112);
F665::run($l0, ($l11 + 5392) & 0xFFFFFFFF, $l2);
goto B3336;
B3339:
if (((($l33 & 1) === 0))) { goto B3769; }
$l12 = (namespace\__loadI32($l0 + 3448));
$l31 = (namespace\__loadF64($l0 + 3368));
F642::run($l0, $l1, $l2, $l6, $l7, $l8, $l9, $l10);
if (((($l13 & 1) === 0))) { goto B3777; }
F666::run($l0, $l12, $l28 + $l31);
B3777:
namespace\__storeI328($l0 + 3493, 1);
goto B705;
B3769:
$l18 = (namespace\__loadI328U($l1));
$l6 = 0;
namespace\__storeI328($l1, 0);
if ((($l18 === 0))) { goto B3796; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 2120) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 112);
$t1013 = namespace\__loadI64($l0 + 2328);
$l12 = (namespace\__loadI32($l11 + 2208));
if (((($l12 ^ \PHP_INT_MIN) < ($t1013 ^ \PHP_INT_MIN)))) { goto B3795; }
namespace\f48(229756985, 5);
namespace\__trap();
B3796:
namespace\__storeI64($l11 + 606, 0);
namespace\__storeI64($l11 + 600, 0);
namespace\__storeI64($l11 + 592, 0);
namespace\__storeI64($l11 + 584, 0);
$l9 = 4294967295;
$l46 = -1.0;
$l90 = 0.0;
$l30 = 0.0;
$l44 = 0.0;
$l83 = 0.0;
$l87 = 0.0;
$l55 = 0.0;
$l54 = 0.0;
$l20 = 0;
$l33 = 0;
$l25 = 0;
$l31 = 0.0;
goto B3794;
B3795:
$l35 = (namespace\__loadI64($l0 + 1592));
$l5 = (namespace\__loadI32($l11 + 2204));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B3793; }
$l12 = ((namespace\__loadI32($l0 + 2320)) + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l49 = (namespace\__loadF64($l12 + 88));
$l90 = (namespace\__loadF64($l12 + 72));
$l87 = (namespace\__loadF64($l12 + 56));
$l55 = (namespace\__loadF64($l12 + 40));
$l54 = (namespace\__loadF64($l12 + 24));
$l86 = (namespace\__loadF64($l12 + 8));
$l31 = (namespace\__loadF64($l12 + 32));
$l44 = (namespace\__loadF64($l12 + 64));
$l30 = (namespace\__loadF64($l12 + 48));
$l47 = (namespace\__loadF64($l12 + 80));
$l12 = (($l5 * 3152) & 0xFFFFFFFF);
$l6 = 1;
$l5 = (namespace\__loadI32($l0 + 1584));
$t1031 = namespace\__loadI32($l0 + 2840);
$l14 = (namespace\__loadI64($l0 + 2848));
$l19 = (($l14 === 0)) ? 1299584 : $t1031;
if (((F667::run(($l11 + 2120) & 0xFFFFFFFF, $l5, $l35, $l19, $l14)) & 1)) { goto B3857; }
$l6 = 0;
if ((((namespace\__loadI328U($l0 + 3498)) !== 1))) { goto B3857; }
$l6 = ((namespace\__loadI328U($l11 + 2227)) & 64) >> (6 & 31);
B3857:
$l5 = ($l5 + $l12) & 0xFFFFFFFF;
$t1038 = namespace\__loadI32($l0 + 1584);
$t1039 = namespace\__loadI64($l0 + 1592);
$t1040 = namespace\__loadI32($l0 + 2320);
$t1041 = namespace\__loadI64($l0 + 2328);
$l8 = (F438::run(($l11 + 2120) & 0xFFFFFFFF, $t1038, $t1039, $t1040, $t1041, $l19, $l14));
$l19 = (namespace\__loadI32($l0 + 2840));
$l14 = (namespace\__loadI64($l0 + 2848));
$l12 = 0;
$l9 = (namespace\__loadI32($l11 + 2212));
if ((($l9 === 4294967295))) { goto B3886; }
$l12 = 0;
if ((!(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3886; }
$l12 = (int)(((namespace\__loadI64((((($l19 + ((($l9 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) !== 0));
B3886:
$l34 = $l6 | $l8;
$l16 = (namespace\__loadI328U($l5 + 3060));
$l83 = (namespace\__loadF64($l11 + 2128));
$l9 = (namespace\__loadI3216U($l11 + 2224));
F446::run(($l11 + 9032) & 0xFFFFFFFF, ($l11 + 2120) & 0xFFFFFFFF, $l37, (($l14 === 0)) ? 1299584 : $l19, $l14);
$l19 = (int)(($l9 !== 0));
$l46 = -1.0;
if (((namespace\__loadI328U((($l5 + 1488) & 0xFFFFFFFF))))) { goto B3907; }
$l46 = $l86 + ($l54 + ($l55 + ($l87 + ($l90 + $l49))));
B3907:
$l38 = ($l1 + 1) & 0xFFFFFFFF;
$l30 = $l47 + $l30;
$l31 = $l44 + $l31;
$l20 = $l34 & 1;
$l33 = (int)(($l16 !== 0));
$l26 = $l12 | $l19;
$l14 = (namespace\__loadI64($l11 + 2160));
$t1055 = namespace\__loadI32($l11 + 2152);
$l12 = ((((namespace\__mul32((($l14 & 0xFFFFFFFF)), 112)) + $t1055) & 0xFFFFFFFF) + 4294967184) & 0xFFFFFFFF;
$l19 = (namespace\__loadI32($l0 + 1592));
$l9 = (namespace\__loadI32($l0 + 1584));
$l8 = ($l11 + 2152) & 0xFFFFFFFF;
$l25 = (namespace\__loadI328U($l5 + 3128));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l14 === 0))) === 0))) { goto B3933; }
$l90 = 0.0;
goto B3930;
B3933:
$l5 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((($l5 >= $l19))) { goto B3792; }
$l5 = ($l9 + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 3060)) === 2))) { goto B3944; }
if ((((namespace\__loadI328U($l5 + 3111)) === 0))) { goto B3943; }
B3944:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l12 = ($l12 + 4294967184) & 0xFFFFFFFF;
continue 1;
B3943:
break;
}
$t1066 = namespace\__loadI32((($l12 + 88) & 0xFFFFFFFF));
F537::run(($l11 + 5392) & 0xFFFFFFFF, $t1066, $l37);
$l90 = 0.0;
$l44 = (namespace\__loadF64($l11 + 5408));
if (((((int)(($l44 > (0.0)))) === 0))) { goto B3930; }
$t1069 = namespace\__loadF64($l11 + 9040);
$t1070 = namespace\__loadF64($l11 + 9056);
$t1071 = namespace\__loadF64($l12 + 8);
$t1072 = namespace\__loadF64($l12 + 24);
$l90 = (namespace\f290((($t1069 + $t1070) - $t1071) - $t1072, 0.0, $l44));
B3930:
$t1074 = namespace\__loadI32($l0 + 3448);
$t1075 = F443::run($l0);
$t1076 = namespace\__loadF64($l0 + 3368);
F444::run($l0, ($l11 + 2120) & 0xFFFFFFFF, $t1074, $t1075 + $t1076);
$l9 = 4294967295;
$t1077 = namespace\__loadI64($l0 + 2352);
$l12 = (namespace\__loadI32($l11 + 2216));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t1077 ^ \PHP_INT_MIN)))) { goto B3978; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l12 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B3978:
$l14 = (namespace\__loadI64($l8));
namespace\__storeI64($l8, 0);
$l35 = (namespace\__loadI64($l8 + 8));
namespace\__storeI64($l8 + 8, 0);
$l40 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l8 + 16, 0);
namespace\__storeI64($l11 + 8856, $l14);
namespace\__storeI64($l11 + 8864, $l35);
namespace\__storeI64($l11 + 8872, $l40);
$l44 = (namespace\__loadF64($l11 + 2120));
if ((($l34 | $l26) & 1)) { goto B4004; }
if ((($l16 === 0))) { goto B4003; }
B4004:
namespace\__copy($__bloodpdfEngineM, ($l11 + 5399) & 0xFFFFFFFF, ($l11 + 2120) & 0xFFFFFFFF, 112);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B4011; }
F634::run($l1);
B4011:
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, $l38, ($l11 + 5392) & 0xFFFFFFFF, 119);
goto B4002;
B4003:
namespace\f442(0, 0, 0);
B4002:
namespace\__storeI64($l11 + 590, (namespace\__loadI64($l11 + 8856)));
namespace\__storeI64($l11 + 598, (namespace\__loadI64($l11 + 8864)));
namespace\__storeI64($l11 + 606, (namespace\__loadI64($l11 + 8872)));
$l87 = (namespace\__loadF64($l11 + 9040));
$t1094 = namespace\__loadF64($l11 + 9056);
$l54 = $l87 + $t1094;
$l55 = (namespace\__loadF64($l11 + 9032));
B3794:
$l14 = (namespace\__loadI64($l11 + 590));
namespace\__storeI64($l11 + 590, 0);
namespace\__storeI64($l11 + 560, $l14);
$l14 = (namespace\__loadI64($l11 + 598));
namespace\__storeI64($l11 + 598, 0);
namespace\__storeI64($l11 + 568, $l14);
$l14 = (namespace\__loadI64($l11 + 606));
namespace\__storeI64($l11 + 606, 0);
namespace\__storeI64($l11 + 576, $l14);
if (($l18)) { goto B4048; }
$t1100 = namespace\__loadI32($l11 + 560);
$t1101 = namespace\__loadI64($l11 + 568);
$t1102 = namespace\__loadI64($l11 + 576);
namespace\f150($t1100, $t1101, $t1102);
$l12 = 0;
goto B103;
B4048:
if (((((int)(($l31 > (0.0)))) === 0))) { goto B4058; }
$t1104 = namespace\f440($l0);
if (((((int)(($l31 > $t1104))) === 0))) { goto B4058; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B4058; }
F453::run($l0);
B4058:
$t1108 = namespace\__loadI32($l0 + 3448);
$t1109 = F611::run($l0);
$t1110 = F443::run($l0);
$t1111 = namespace\__loadF64($l0 + 3368);
F668::run($l0, $l9, $t1108, $l44 + ($l2 + $t1109), $t1110 + $t1111);
$l19 = 0;
if ((($l20 === 0))) { goto B4075; }
if (($l33)) { goto B4075; }
if (((((namespace\__loadI328U($l0 + 3500)) & 1) === 0))) { goto B4075; }
if (((namespace\__loadI32($l0 + 3472)))) { goto B4075; }
if (((((namespace\__loadI328U($l1)) & 255) === 0))) { goto B4075; }
$t1120 = namespace\__loadI32($l0 + 1584);
$t1121 = namespace\__loadI64($l0 + 1592);
$t1122 = namespace\__loadI32($l0 + 2840);
$l14 = (namespace\__loadI64($l0 + 2848));
$l19 = (F669::run($l17, $t1120, $t1121, (($l14 === 0)) ? 1299584 : $t1122, $l14)) ^ 1;
B4075:
$l26 = ((($l33 | $l20) | $l6) & ($l19 ^ 4294967295)) & 1;
if ((($l26 === 0))) { goto B4097; }
$l12 = ((namespace\__loadI32($l0 + 3472)) + 1) & 0xFFFFFFFF;
if ((($l12 === 0))) { goto B3791; }
namespace\__storeI32($l0 + 3472, $l12);
B4097:
$l14 = (namespace\__loadI64($l0 + 2872));
$l5 = (namespace\__loadI32($l0 + 3448));
$l35 = $l5;
if ((!(($l35 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B3790; }
$l47 = (namespace\__loadF64($l0 + 3368));
$l12 = (namespace\__loadI32($l0 + 2864));
$l40 = (namespace\__loadI64((($l12 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600));
if ((($l20 === 0))) { goto B4121; }
F670::run(($l11 + 536) & 0xFFFFFFFF, $l12, $l14, $l5);
goto B4120;
B4121:
namespace\__zero24($l11 + 536);
B4120:
$l86 = (namespace\__loadF64($l0 + 3408));
$l48 = (namespace\__loadF64($l0 + 3400));
$l38 = (namespace\__loadI32($l0 + 3456));
if ((($l33 === 0))) { goto B4137; }
namespace\__storeI32($l0 + 3456, $l5);
$t1139 = namespace\__loadI64($l0 + 2872);
if ((!(($l35 ^ \PHP_INT_MIN) < ($t1139 ^ \PHP_INT_MIN)))) { goto B3789; }
$l49 = (namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 816));
namespace\__storeF64($l0 + 3408, $l83);
namespace\__storeF64($l0 + 3400, $l47 + $l49);
B4137:
$l12 = 0;
$l83 = (namespace\__loadF64($l0 + 3384));
$l49 = (namespace\__loadF64($l0 + 3376));
$t1145 = namespace\__loadI328U($l1);
if (((($l19 & ((int)((($t1145 & 255) !== 0)))) === 0))) { goto B4155; }
$t1147 = namespace\__loadI32($l0 + 2840);
$l14 = (namespace\__loadI64($l0 + 2848));
F446::run(($l11 + 504) & 0xFFFFFFFF, $l17, $l37, (($l14 === 0)) ? 1299584 : $t1147, $l14);
namespace\__storeI64($l11 + 472, (namespace\__loadI64($l17)));
namespace\__storeI64($l11 + 480, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l11 + 488, (namespace\__loadI64($l17 + 16)));
namespace\__storeI64($l11 + 496, (namespace\__loadI64($l17 + 24)));
$l8 = (namespace\__loadI328U($l1 + 115));
$l18 = (namespace\__loadI32($l1 + 100));
$l37 = (namespace\__loadI32($l1 + 96));
$l34 = (namespace\__loadI32($l1 + 92));
$l16 = (namespace\__loadI328U($l1 + 114));
$l35 = 0;
$l14 = (namespace\__loadI64($l11 + 544));
if ((($l14 === 0))) { goto B4182; }
namespace\f73(($l11 + 112) & 0xFFFFFFFF, 0, 0, 0, 8, $l14, 0, 3806051917);
$l12 = (namespace\__loadI32($l11 + 112));
$l35 = (namespace\__loadI64($l11 + 128));
B4182:
namespace\__store24($l11 + 448, $l35, 0, $l12);
$l12 = (namespace\__loadI32($l11 + 536));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B4199; }
$l35 = (namespace\__loadI64($l12));
namespace\__storeI64((namespace\f69(($l11 + 448) & 0xFFFFFFFF, 8, 3806051917)), $l35);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l12 = ($l12 + 8) & 0xFFFFFFFF;
continue 1;
}
B4199:
$l12 = (namespace\f249(($l0 + 3224) & 0xFFFFFFFF, 248, 3806051917));
namespace\__storeI64($l12 + 32, 0);
namespace\__storeI64($l12 + 40, 0);
namespace\__storeI64($l12 + 48, 0);
namespace\__storeI328($l12 + 107, $l8);
namespace\__storeI328($l12 + 106, $l16);
namespace\__storeI3216($l12 + 104, 0);
namespace\__storeI64($l12 + 96, 4294967295);
namespace\__storeI32($l12 + 92, $l18);
namespace\__storeI32($l12 + 88, $l37);
namespace\__storeI32($l12 + 84, $l34);
namespace\__storeI32($l12 + 80, 0);
namespace\__storeI64($l12 + 72, -4167731427214848790);
namespace\__storeI64($l12 + 64, 0);
namespace\__storeI64($l12 + 56, -4167731427214848790);
namespace\__storeI64($l12 + 24, (namespace\__loadI64($l11 + 496)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l11 + 488)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l11 + 480)));
namespace\__storeI64($l12, (namespace\__loadI64($l11 + 472)));
namespace\__storeF64($l12 + 168, $l2);
namespace\__storeI32($l12 + 232, $l5);
namespace\__storeF64($l12 + 176, $l47);
namespace\__storeI64($l12 + 184, $l40);
namespace\__storeI64($l12 + 136, (namespace\__loadI64($l11 + 528)));
namespace\__storeI64($l12 + 128, (namespace\__loadI64($l11 + 520)));
namespace\__storeI64($l12 + 120, (namespace\__loadI64($l11 + 512)));
namespace\__storeI64($l12 + 112, (namespace\__loadI64($l11 + 504)));
namespace\__storeI64($l12 + 144, (namespace\__loadI64($l11 + 448)));
namespace\__storeI64($l12 + 152, (namespace\__loadI64($l11 + 456)));
namespace\__storeI64($l12 + 160, (namespace\__loadI64($l11 + 464)));
namespace\__storeI328($l12 + 241, $l23);
namespace\__storeI328($l12 + 240, $l6);
namespace\__storeF64($l12 + 200, $l30);
namespace\__storeF64($l12 + 192, $l31);
namespace\__storeI328($l12 + 242, (int)(($l46 >= (0.0))));
namespace\__storeF64($l12 + 208, $l32);
namespace\__storeF64($l12 + 216, $l49);
namespace\__storeF64($l12 + 224, $l83);
namespace\__storeI32($l12 + 236, 0);
$t1178 = namespace\__loadI64($l0 + 3232);
namespace\__storeI64($l0 + 3232, (\is_int($v64 = $t1178 + 1) ? $v64 : namespace\__add64($t1178, 1)));
B4155:
if (((($l23 & 1) === 0))) { goto B4267; }
namespace\__storeF64($l0 + 3384, $l30 + $l83);
namespace\__storeF64($l0 + 3376, $l31 + $l49);
B4267:
$l39 = (int)(($l21 > 1));
$l41 = (int)(($l22 > 1));
$t1180 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l31 + $t1180);
if (((((int)(($l31 > (0.0)))) === 0))) { goto B4277; }
namespace\__storeI328($l0 + 3494, 0);
if ((($l36 === 0))) { goto B4277; }
namespace\__storeI328($l0 + 3493, 1);
B4277:
$l45 = $l3 & 1;
$l12 = ($l11 + 5704) & 0xFFFFFFFF;
$l3 = ($l11 + 5680) & 0xFFFFFFFF;
$l8 = ($l11 + 5656) & 0xFFFFFFFF;
$l18 = ($l11 + 5632) & 0xFFFFFFFF;
$l37 = ($l11 + 5608) & 0xFFFFFFFF;
$l34 = ($l11 + 5584) & 0xFFFFFFFF;
$l89 = ($l11 + 5512) & 0xFFFFFFFF;
$l16 = ($l11 + 5752) & 0xFFFFFFFF;
$l21 = ($l39) ? $l21 : 1;
$l22 = ($l41) ? $l22 : 1;
$l29 = $l29 & 1;
$l19 = $l19 & 1;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B4298; }
$l39 = 0;
$l41 = (namespace\__loadI32($l1 + 100));
if ((($l41 === 4294967295))) { goto B4303; }
$t1187 = namespace\__loadI64($l0 + 2848);
if ((!(($l41 ^ \PHP_INT_MIN) < ($t1187 ^ \PHP_INT_MIN)))) { goto B4303; }
$l39 = (int)(((namespace\__loadI64((((((namespace\__loadI32($l42)) + ((($l41 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF))) !== 0));
B4303:
if (($l39)) { goto B4315; }
if (((((namespace\__loadI3216U($l1 + 112)) & 65535) === 0))) { goto B4298; }
B4315:
F671::run($l0, $l17, $l2, $l47, $l31);
if ((($l36 === 0))) { goto B4298; }
namespace\__storeI328($l0 + 3493, 1);
B4298:
$t1195 = namespace\__loadI32($l11 + 560);
$l14 = (namespace\__loadI64($l11 + 568));
F447::run(($l11 + 304) & 0xFFFFFFFF, (($l14 === 0)) ? 1299584 : $t1195, $l14, $l0);
F644::run(($l11 + 280) & 0xFFFFFFFF, ($l11 + 560) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l11 + 5392) & 0xFFFFFFFF, $l1, 120);
namespace\__storeI328($l1, 0);
namespace\__storeI64($l11 + 5800, 0);
$l1 = (namespace\__loadI32($l0 + 3448));
namespace\__storeI32($l11 + 5792, $l1);
namespace\__fill($__bloodpdfEngineM, $l89, 0, 48);
namespace\__zero24($l16);
namespace\__storeI64($l34, (namespace\__loadI64($l11 + 304)));
namespace\__storeI64($l34 + 8, (namespace\__loadI64($l11 + 312)));
namespace\__storeI64($l34 + 16, (namespace\__loadI64($l11 + 320)));
namespace\__storeI64($l37, (namespace\__loadI64($l11 + 328)));
namespace\__storeI64($l37 + 8, (namespace\__loadI64($l11 + 336)));
namespace\__storeI64($l37 + 16, (namespace\__loadI64($l11 + 344)));
namespace\__storeI64($l18, (namespace\__loadI64($l11 + 352)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l11 + 360)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l11 + 368)));
$l93 = (namespace\__loadF64($l0 + 3392));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l11 + 392)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l11 + 384)));
namespace\__storeI64($l8, (namespace\__loadI64($l11 + 376)));
namespace\__storeI64($l3, (namespace\__loadI64($l11 + 400)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l11 + 408)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l11 + 416)));
namespace\__storeI64($l12, (namespace\__loadI64($l11 + 424)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l11 + 432)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l11 + 440)));
namespace\__storeI328($l11 + 6024, $l27);
$l12 = (int)(($l15 === 4));
namespace\__storeI64($l11 + 5784, ($l12) ? $l24 : 0);
namespace\__storeI64($l11 + 5776, $l12);
$l12 = 1;
namespace\__storeI328($l11 + 6027, $l13 & 1);
namespace\__storeF64($l11 + 5832, $l49);
namespace\__storeF64($l11 + 5840, $l83);
namespace\__storeF64($l11 + 5848, $l31);
namespace\__storeF64($l11 + 5856, $l30);
namespace\__storeF64($l11 + 5864, $l28);
namespace\__storeI328($l11 + 6026, $l45);
namespace\__storeI328($l11 + 6025, $l29);
namespace\__storeI64($l11 + 5872, $l22);
namespace\__storeI64($l11 + 5880, $l21);
namespace\__storeI328($l11 + 6031, $l23);
namespace\__storeI328($l11 + 6030, $l6);
namespace\__storeI328($l11 + 6029, $l33);
namespace\__storeI328($l11 + 6028, $l20);
$l28 = (namespace\__loadF64($l0 + 3368));
namespace\__storeF64($l11 + 5824, $l2);
namespace\__storeI328($l11 + 6032, $l25);
namespace\__storeF64($l11 + 5904, $l46);
namespace\__storeF64($l11 + 5896, $l55);
namespace\__storeF64($l11 + 5888, $l32);
namespace\__storeI328($l11 + 6034, $l19);
namespace\__storeI328($l11 + 6033, $l26);
namespace\__storeF64($l11 + 5912, $l54);
namespace\__storeI32($l11 + 6008, $l5);
namespace\__storeI64($l11 + 5928, $l40);
namespace\__storeF64($l11 + 5920, $l47);
namespace\__storeI64($l11 + 5576, (namespace\__loadI64($l11 + 552)));
namespace\__storeI64($l11 + 5568, (namespace\__loadI64($l11 + 544)));
namespace\__storeI64($l11 + 5560, (namespace\__loadI64($l11 + 536)));
namespace\__storeI32($l11 + 6012, $l9);
namespace\__storeI32($l11 + 6016, $l38);
namespace\__storeF64($l11 + 5936, $l2 + $l44);
namespace\__storeF64($l11 + 5976, $l87);
namespace\__storeF64($l11 + 5968, $l93);
namespace\__storeF64($l11 + 5960, $l90);
namespace\__storeF64($l11 + 5952, $l86);
namespace\__storeF64($l11 + 5944, $l48);
namespace\__storeI64($l11 + 5816, 0);
namespace\__storeI64($l11 + 5808, 0);
namespace\__storeI64($l11 + 5744, (namespace\__loadI64($l11 + 296)));
namespace\__storeI64($l11 + 5736, (namespace\__loadI64($l11 + 288)));
namespace\__storeI64($l11 + 5728, (namespace\__loadI64($l11 + 280)));
namespace\__storeI32($l11 + 6020, $l1);
namespace\__storeF64($l11 + 6000, $l28);
namespace\__storeI64($l11 + 5992, $l14);
namespace\__storeI64($l11 + 5984, 0);
F672::run($l4, ($l11 + 5392) & 0xFFFFFFFF);
goto B103;
B3793:
namespace\f48(229756985, 13);
namespace\__trap();
B3792:
namespace\f48(229756985, 162);
namespace\__trap();
B3791:
namespace\f45(1903025958, 1346);
namespace\__trap();
B3790:
namespace\f48(1903025958, 1358);
namespace\__trap();
B3789:
namespace\f48(1903025958, 1395);
namespace\__trap();
B3338:
if ((((namespace\__loadI64($l11 + 10144)) === 0))) { goto B3337; }
namespace\f80($l20);
B3337:
$l40 = 1;
$l14 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN))) ? $l73 : 1), -1);
$l35 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN))) ? $l96 : 1), -1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B4471; }
if ((($l96 === 0))) { goto B4467; }
$l24 = (namespace\__loadI64($l3));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B4468; }
if ((($l35 === 0))) { goto B4469; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l43 = (namespace\__loadI64($l3));
if ((!(($l43 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B4470; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l96 = (\is_int($v64 = $l96 + -1) ? $v64 : namespace\__add64($l96, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$t1233 = namespace\__loadF64((($l19 + (namespace\__mul32((($l43 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 8);
$t1234 = namespace\__loadF64((($l19 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF) + 8);
$l40 = namespace\__add64($l40, (((int)(($t1233 > ($t1234 + (0.5)))))));
continue 1;
}
B4471:
$l45 = 1;
if ((($l15 !== 5))) { goto B4500; }
$t1236 = namespace\__loadI64($l0 + 1592);
if ((!(($l100 ^ \PHP_INT_MIN) < ($t1236 ^ \PHP_INT_MIN)))) { goto B4499; }
$l14 = 0;
$l1 = ((namespace\__loadI32($l0 + 1584)) + ((($l33 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l35 = (namespace\__loadI64($l1 + 2104));
$l45 = 1;
$l24 = (namespace\__loadI64((($l1 + 2248) & 0xFFFFFFFF)));
if ((($l24 !== 0))) { goto B4512; }
if (((($l35 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B4500; }
B4512:
$l4 = (namespace\__loadI32($l1 + 2240));
namespace\__storeI64($l11 + 5416, $l24);
namespace\__storeI32($l11 + 5408, (($l24 === 0)) ? 1299584 : $l4);
$l1 = (namespace\__loadI32($l1 + 2096));
namespace\__storeI64($l11 + 5400, $l35);
namespace\__storeI32($l11 + 5392, (($l35 === 0)) ? 1299584 : $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== 2))) { goto B4530; }
$l45 = 0;
goto B4500;
B4530:
$l35 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ((($l11 + 5392) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1246 = namespace\__loadI64($l1 + 8);
$l14 = (\is_int($v64 = $t1246 + 1) ? $v64 : namespace\__add64($t1246, 1));
$l1 = ((namespace\__loadI32($l1)) + 54) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l1 + 64) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
if (((((int)(($l14 === 0))) === 0))) { goto B4545; }
$l14 = $l35;
continue 2;
B4545:
$l5 = (namespace\__loadI328U((($l1 + 4294967290) & 0xFFFFFFFF)));
$t1250 = namespace\__loadI328U($l1);
$l3 = ((int)((($l5 & 255) === 5))) & ((int)((((($t1250 + 4294967295) & 0xFFFFFFFF) & 255) < 3)));
$l1 = $l4;
if (((((($l5 + 4294967295) & 0xFFFFFFFF) & 255) < 3))) { continue 1; }
$l1 = $l4;
if (($l3)) { continue 1; }
break;
}
break;
}
B4500:
$t1253 = namespace\__loadI32($l0 + 3448);
$t1254 = F443::run($l0);
$t1255 = namespace\__loadF64($l0 + 3368);
F444::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $t1253, $t1254 + $t1255);
$l14 = (namespace\__loadI64($l0 + 2328));
$l1 = (namespace\__loadI32($l11 + 1736));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B4571; }
$l4 = (namespace\__loadI32($l0 + 2320));
$l1 = ($l4 + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l1 + 80));
$l31 = (namespace\__loadF64($l1 + 48));
$t1262 = namespace\__loadF64($l1 + 32);
$t1263 = namespace\__loadF64($l1 + 64);
$l55 = $t1262 + $t1263;
$l57 = 0;
if (($l38)) { goto B4589; }
$t1265 = namespace\__loadI32($l0 + 1584);
$t1266 = namespace\__loadI64($l0 + 1592);
$t1267 = namespace\__loadI32($l0 + 2840);
$l35 = (namespace\__loadI64($l0 + 2848));
$l57 = (F438::run(($l11 + 1648) & 0xFFFFFFFF, $t1265, $t1266, $l4, $l14, (($l35 === 0)) ? 1299584 : $t1267, $l35));
B4589:
if (((((int)(($l55 > (0.0)))) === 0))) { goto B4600; }
$t1271 = namespace\f440($l0);
if (((((int)(($l55 > $t1271))) === 0))) { goto B4600; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B4600; }
F453::run($l0);
B4600:
$l95 = (namespace\__loadI32($l0 + 3448));
namespace\__storeI32($l11 + 10640, $l95);
$l87 = (namespace\__loadF64($l0 + 3368));
namespace\__storeF64($l11 + 1416, $l87);
$l14 = (namespace\__loadI64($l0 + 2872));
if ((!(($l95 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B4617; }
$l1 = (namespace\__loadI32($l0 + 2864));
namespace\__storeI64($l11 + 1304, (namespace\__loadI64((($l1 + ((($l95 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600)));
if ((($l38 === 0))) { goto B4627; }
F670::run(($l11 + 10016) & 0xFFFFFFFF, $l1, $l14, $l95);
goto B4626;
B4627:
namespace\__zero24($l11 + 10016);
B4626:
namespace\__storeI64($l11 + 752, 0);
namespace\__storeI328($l11 + 5301, 1);
$t1282 = namespace\__loadI64($l0 + 1592);
if ((!(($l100 ^ \PHP_INT_MIN) < ($t1282 ^ \PHP_INT_MIN)))) { goto B4639; }
$l54 = $l31 + $l28;
$l86 = (namespace\__loadF64($l0 + 3384));
if ((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l33 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3109)) !== 1))) { goto B4646; }
namespace\__storeF64($l0 + 3384, $l54 + $l86);
B4646:
$l23 = ($l0 + 3368) & 0xFFFFFFFF;
$t1288 = namespace\__loadF64($l0 + 3368);
namespace\__storeF64($l0 + 3368, $l55 + $t1288);
$t1289 = namespace\__loadI32($l0 + 2840);
$l14 = (namespace\__loadI64($l0 + 2848));
F446::run(($l11 + 5392) & 0xFFFFFFFF, ($l11 + 1648) & 0xFFFFFFFF, $l37, (($l14 === 0)) ? 1299584 : $t1289, $l14);
$l32 = (namespace\__loadF64($l11 + 5400));
F644::run(($l11 + 9728) & 0xFFFFFFFF, ($l11 + 10992) & 0xFFFFFFFF);
$l97 = (namespace\__loadI328U($l0 + 3498));
namespace\__storeI328($l0 + 3498, ($l13 | $l97) & 1);
$l34 = ($l0 + 1640) & 0xFFFFFFFF;
$l16 = ($l0 + 2392) & 0xFFFFFFFF;
$l15 = ($l0 + 1944) & 0xFFFFFFFF;
$l92 = $l36 ^ 1;
$l62 = $l38 & ($l91 ^ 1);
$l41 = ((($l11 + 9032) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l36 = ((($l11 + 10737) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l89 = (($l11 + 2120) & 0xFFFFFFFF) | 1;
$l71 = ((($l11 + 8856) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l88 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l88 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B4466; }
if (((namespace\__loadI328U($l0 + 3495)))) { goto B4684; }
$l24 = (namespace\__loadI64($l11 + 10272));
if ((!(($l88 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B4676; }
$l19 = (namespace\__loadI32($l11 + 10264));
$l64 = ((($l88 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l19 + $l64) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l5));
$l35 = (namespace\__loadI64($l11 + 9736));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4681; }
$l4 = (namespace\__loadI32($l11 + 9728));
$l1 = ($l4 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1)))) { goto B4683; }
$l46 = 0.0;
$l28 = 0.0;
goto B4682;
B4684:
$t1305 = namespace\__loadI32($l11 + 9728);
$t1306 = namespace\__loadI64($l11 + 9736);
$t1307 = namespace\__loadI64($l11 + 9744);
F660::run($t1305, $t1306, $t1307);
if (((((int)(((namespace\__loadI64($l11 + 10280)) === 0))) === 0))) { goto B4465; }
goto B4464;
B4683:
$l28 = (namespace\__loadF64($l1 + 32));
$l46 = (namespace\__loadF64($l1 + 16));
B4682:
$l47 = $l46 - $l32;
$l49 = (($l47 != (0.0))) ? ((($l47 >= (0.0))) ? $l47 : (0.0)) : (0.0);
$l51 = (\is_int($v64 = $l88 + -1) ? $v64 : namespace\__add64($l88, -1));
$l32 = $l46 + $l28;
$l22 = (namespace\__loadI328U($l11 + 1754)) & 255;
$l17 = (int)(($l22 !== 5));
$l43 = $l88;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l32 + (-1.0);
$l44 = ($l32 + $l49) - $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l40 = $l43;
$l43 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l33 = (int)(!(($l43 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)));
if (($l33)) { goto B4741; }
if ((!(($l43 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B4747; }
$l3 = ($l19 + (((($l43 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l3));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4750; }
$l1 = ($l4 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1)))) { goto B4757; }
$l28 = 0.0;
$l31 = 0.0;
goto B4756;
B4757:
$t1319 = namespace\__loadF64($l1 + 32);
$l31 = (namespace\__loadF64($l1 + 16));
$l28 = $t1319 + $l31;
B4756:
if (((((int)(($l31 < $l30))) === 0))) { goto B4741; }
if (($l17)) { goto B4740; }
$t1323 = namespace\f440($l0);
if (((((int)(($l44 > ($t1323 + (0.02))))) === 0))) { goto B4740; }
$l14 = (namespace\__loadI64($l3));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4778; }
$l1 = ($l4 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B4740; }
$l14 = (namespace\__loadI64($l0 + 1592));
$l3 = (namespace\__loadI32($l1 + 92));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B4788; }
$l29 = (namespace\__loadI32($l0 + 1584));
$l3 = ($l29 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1333 = namespace\__loadI328U($l3 + 3098);
$l20 = (F673::run($l26, $t1333));
if (((namespace\__loadI328U($l3 + 3060)))) { goto B4740; }
if ((((namespace\__loadI328U((($l3 + 1632) & 0xFFFFFFFF))) === 0))) { goto B4740; }
$l3 = $l20 & 255;
if ((($l3 > 4))) { goto B4740; }
if ((($l3 === 3))) { goto B4740; }
$l98 = (namespace\__loadI64($l0 + 2328));
$l3 = (namespace\__loadI32($l1 + 96));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B4787; }
$t1344 = namespace\__loadF64($l1 + 16);
$l21 = (namespace\__loadI32($l0 + 2320));
$t1346 = namespace\__loadF64((($l21 + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = $t1344 - $t1346;
$l90 = $l31 + (-1.0);
$l83 = $l31 + (0.5);
$l39 = ($l14 & 0xFFFFFFFF);
$l14 = $l51;
$l3 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l14))) { goto B4741; }
$l96 = (namespace\__loadI64($l3));
if ((!(($l96 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4834; }
$l1 = ($l4 + (namespace\__mul32((($l96 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B4832; }
$l20 = (namespace\__loadI32($l1 + 96));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l98 ^ \PHP_INT_MIN)))) { goto B4843; }
$l31 = (namespace\__loadF64($l1 + 16));
$t1355 = namespace\__loadF64($l1 + 32);
$l20 = ($l21 + ((($l20 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1356 = namespace\__loadF64($l20 + 16);
if ((((($l31 + $t1355) + $t1356) <= $l83))) { goto B4832; }
$t1358 = namespace\__loadF64($l20);
if (((($l31 - $t1358) > $l90))) { goto B4740; }
$l1 = (namespace\__loadI32($l1 + 92));
if ((($l1 >= $l39))) { goto B4833; }
$l1 = ($l29 + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l1 + 3060)))) { goto B4740; }
if ((((namespace\__loadI32($l1 + 588)) > 1))) { goto B4740; }
if (((namespace\__loadI32($l1 + 592)))) { goto B4740; }
$l96 = (namespace\__loadI64((($l1 + 552) & 0xFFFFFFFF)));
$t1369 = namespace\__loadI64((($l1 + 544) & 0xFFFFFFFF));
if (((((($l96 < -6917529027641081856)) ? (((($l96 >> 56) & 255)) & 31) : $t1369) !== 0))) { goto B4740; }
$l96 = (namespace\__loadI64((($l1 + 2232) & 0xFFFFFFFF)));
$t1372 = namespace\__loadI64((($l1 + 2224) & 0xFFFFFFFF));
if (((((($l96 < -6917529027641081856)) ? (((($l96 >> 56) & 255)) & 31) : $t1372) !== 0))) { goto B4740; }
if (((namespace\__loadI328U((($l1 + 1512) & 0xFFFFFFFF))))) { goto B4740; }
if (((((int)(((namespace\__loadF64($l1 + 2952)) <= (0.0)))) === 0))) { goto B4740; }
$t1378 = namespace\__loadI328U($l1 + 3098);
if (((((F673::run($l26, $t1378)) & 255) < 2))) { goto B4832; }
goto B4740;
B4843:
namespace\f48(2003119852, 38);
namespace\__trap();
B4834:
namespace\f48(2003119852, 33);
namespace\__trap();
B4833:
namespace\f48(308796871, 1);
namespace\__trap();
B4832:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B4788:
namespace\f48(2048776097, 1);
namespace\__trap();
B4787:
namespace\f48(2003119852, 21);
namespace\__trap();
B4778:
namespace\f48(2003119852, 1);
namespace\__trap();
B4750:
namespace\f48(1334131450, 576);
namespace\__trap();
B4747:
namespace\f48(1334131450, 578);
namespace\__trap();
B4741:
$l44 = 0.0;
$l30 = 0.0;
$l28 = $l32 - $l46;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B4925; }
$l30 = $l28;
if ((($l28 != (0.0)))) { goto B4925; }
$l30 = 0.0;
B4925:
$l28 = (($l47 != (0.0))) ? ((($l47 >= (0.0))) ? $l47 : (0.0)) : (0.0);
$l31 = (($l22 === 5)) ? $l47 : $l28;
$l98 = (namespace\__loadI64($l11 + 752));
if ((($l43 !== $l73))) { goto B4938; }
if ((($l98 === 0))) { goto B4938; }
$l1 = (F674::run(($l11 + 1648) & 0xFFFFFFFF, $l18));
$t1387 = namespace\__loadF64($l0 + 3384);
$l44 = ($l1 & 1) ? ((($t1387 == $l86)) ? $l54 : (0.0)) : (0.0);
B4938:
$l28 = (($l88 === 0)) ? $l31 : $l28;
$l20 = (namespace\__loadI32($l0 + 1592));
$l29 = (namespace\__loadI32($l0 + 1584));
$l1 = 0;
$l14 = $l88;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l19 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l40 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B4972; }
$l24 = (namespace\__loadI64($l1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4971; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l3 = ($l4 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) === 0))) { continue 1; }
break;
}
$l1 = (namespace\__loadI32($l3 + 92));
if ((($l1 < $l20))) { goto B4970; }
namespace\f48(1334131450, 719);
namespace\__trap();
B4972:
$l29 = (F452::run($l17));
$l20 = 0;
$l1 = 0;
$t1398 = namespace\__loadI328U($l0 + 3494);
if ((($l92 | $t1398) & 1)) { goto B5000; }
$l1 = 0;
$t1400 = namespace\f440($l0);
if (((((int)((($l30 + $l28) > ($t1400 + (0.02))))) === 0))) { goto B5000; }
$l1 = 0;
$t1402 = namespace\f440($l0);
$t1403 = namespace\__loadI328U($l11 + 5301);
$l47 = $t1402 - ((($l98 !== 0)) ? $l28 : (($t1403 & 1) ? $l28 : (0.0)));
if ((($l47 <= (1.0)))) { goto B5000; }
$l51 = (\is_int($v64 = $l88 + -1) ? $v64 : namespace\__add64($l88, -1));
$l83 = $l47 + (-0.5);
$l19 = ($l19 + $l64) & 0xFFFFFFFF;
$l1 = 0;
$l24 = 0;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l21 = $l1;
$l14 = (\is_int($v64 = $l51 + $l24) ? $v64 : namespace\__add64($l51, $l24));
$l1 = ($l19 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l14))) { goto B5020; }
$l96 = (namespace\__loadI64($l1));
if ((!(($l96 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4969; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l3 = ($l4 + (namespace\__mul32((($l96 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) === 0))) { continue 1; }
break;
}
$l31 = (namespace\__loadF64($l3 + 16)) - $l46;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B5044; }
if ((($l31 != (0.0)))) { goto B5043; }
B5044:
$l31 = 0.0;
B5043:
$l1 = 1;
if ((($l31 >= $l83))) { continue 1; }
$t1414 = namespace\__loadF64($l3 + 32);
$l49 = $l47 - $l31;
$l90 = $l49 + (0.02);
if (((((int)(($t1414 <= $l90))) === 0))) { goto B5057; }
$l39 = 1;
$l1 = $l21;
continue 1;
B5057:
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t1416 = namespace\__loadI32($l0 + 2320);
$t1417 = namespace\__loadI64($l0 + 2328);
if (((((F663::run($l3, $l18, $t1416, $t1417)) & 1) === 0))) { goto B5067; }
if ((((F675::run($l3, $l18, $l37, $l49)) > $l90))) { goto B5067; }
$l1 = 1;
if (((F640::run($l3, $l49, $l18, $l37, 0)) & 1)) { goto B5067; }
$l39 = 1;
continue 1;
B5067:
$l1 = 1;
if ((($l31 > (0.5)))) { continue 1; }
break;
}
$l1 = 0;
goto B5000;
B5020:
$l1 = $l21 & $l39;
B5000:
$l3 = 0;
if ((($l38 === 0))) { goto B4965; }
$l20 = $l1;
$l3 = $l1;
$t1426 = F455::run($l0);
if ((($l1 | (((int)(($l30 > ($t1426 + (0.02))))) ^ 4294967295)) & 1)) { goto B4965; }
$l20 = 1;
$t1428 = namespace\__loadI328U($l11 + 1754);
if ((($l91 | ((int)(($t1428 !== 5)))) & 1)) { goto B4966; }
if (((namespace\__loadI328U($l0 + 3494)) & 1)) { goto B4966; }
$t1432 = namespace\__loadF64($l0 + 3368);
$t1433 = namespace\__loadF64($l0 + 3376);
if ((($t1432 <= ($t1433 + (0.02))))) { goto B4966; }
$l51 = (\is_int($v64 = $l43 - $l88) ? $v64 : namespace\__sub64($l43, $l88));
$l96 = namespace\__add64(((\is_int($v64 = $l40 - $l88) ? $v64 : namespace\__sub64($l40, $l88))), 1);
$t1435 = namespace\f440($l0);
$l31 = ($l46 - $l28) + $t1435;
$l14 = 0;
$l1 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l96 !== $l14))) { goto B5121; }
$l14 = $l51;
goto B4967;
B5121:
$l24 = (namespace\__loadI64($l1));
if ((!(($l24 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B4968; }
$l3 = ($l4 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 120))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) === 0))) { goto B5131; }
$t1441 = namespace\__loadF64($l3 + 16);
if (((F640::run(($l3 + 8) & 0xFFFFFFFF, $l31 - $t1441, $l18, $l37, 0)) & 1)) { goto B4967; }
B5131:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B4971:
namespace\f48(1334131450, 709);
namespace\__trap();
B4970:
$l3 = ($l29 + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l3 + 3107));
$l3 = (namespace\__loadI328U($l3 + 3106));
$t1446 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t1446 === 0) { goto B4964; } elseif ($t1446 === 1) { goto B4962; } elseif ($t1446 === 2) { goto B4963; } elseif ($t1446 === 3) { goto B4963; } elseif ($t1446 === 4) { goto B4963; } elseif ($t1446 === 5) { goto B4963; } else { goto B4962; }
B4969:
namespace\f48(1395797795, 18);
namespace\__trap();
B4968:
namespace\f48(1146629169, 5);
namespace\__trap();
B4967:
$l3 = (int)(!(($l14 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)));
goto B4965;
B4966:
$l3 = 1;
B4965:
if (((($l29 & 1) === 0))) { goto B5169; }
$l1 = (int)(($l98 === 0));
$t1448 = namespace\__loadI328U($l0 + 3494);
if (((($l1 & $t1448) !== 1))) { goto B5172; }
if (((((($l17 + 4294967289) & 0xFFFFFFFF) & 255) < 252))) { goto B5168; }
B5172:
$l3 = (namespace\__loadI328U($l11 + 5301));
F676::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $l2, $l57, $l55, $l17, ($l11 + 10640) & 0xFFFFFFFF, ($l11 + 1416) & 0xFFFFFFFF, ($l11 + 1304) & 0xFFFFFFFF, ($l11 + 5301) & 0xFFFFFFFF, ($l11 + 752) & 0xFFFFFFFF);
if (((($l38 & ($l1 & $l3)) !== 1))) { goto B5168; }
$l87 = (namespace\__loadF64($l11 + 1416));
$t1454 = namespace\__loadI32($l0 + 2864);
$t1455 = namespace\__loadI64($l0 + 2872);
$l95 = (namespace\__loadI32($l11 + 10640));
F670::run(($l11 + 1888) & 0xFFFFFFFF, $t1454, $t1455, $l95);
if ((((namespace\__loadI64($l11 + 10032)) === 0))) { goto B5192; }
namespace\f80((namespace\__loadI6432U($l11 + 10016)));
B5192:
namespace\__storeI64($l11 + 10032, (namespace\__loadI64($l11 + 1904)));
namespace\__storeI64($l11 + 10024, (namespace\__loadI64($l11 + 1896)));
namespace\__storeI64($l11 + 10016, (namespace\__loadI64($l11 + 1888)));
goto B5168;
B5169:
$t1463 = namespace\__loadI328U($l0 + 3494);
if ((($l3 | $t1463) & 1)) { goto B5207; }
$t1465 = namespace\f440($l0);
if ((((($l30 + $l28) + $l44) > ($t1465 + (0.02))))) { goto B5211; }
if ((($l62 === 0))) { goto B5207; }
$t1468 = namespace\__loadF64($l0 + 3368);
$t1469 = namespace\__loadF64($l0 + 3376);
if (((((int)(($t1468 > ($t1469 + (0.02))))) === 0))) { goto B5207; }
$t1471 = namespace\f440($l0);
if (((((F677::run($l4, $l35, $l5, (\is_int($v64 = $l43 - $l88) ? $v64 : namespace\__sub64($l43, $l88)), ($l46 - $l28) + $t1471, 1, $l18)) & 1) === 0))) { goto B5207; }
B5211:
$l1 = (namespace\__loadI328U($l11 + 5301));
F676::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $l2, $l57, $l55, 0, ($l11 + 10640) & 0xFFFFFFFF, ($l11 + 1416) & 0xFFFFFFFF, ($l11 + 1304) & 0xFFFFFFFF, ($l11 + 5301) & 0xFFFFFFFF, ($l11 + 752) & 0xFFFFFFFF);
if (((($l38 & ($l1 & ((int)(($l98 === 0))))) !== 1))) { goto B5168; }
$l87 = (namespace\__loadF64($l11 + 1416));
$l95 = (namespace\__loadI32($l11 + 10640));
if ((((namespace\__loadI64($l11 + 10032)) === 0))) { goto B5235; }
namespace\f80((namespace\__loadI6432U($l11 + 10016)));
B5235:
namespace\__zero24($l11 + 10016);
$l14 = (namespace\__loadI64($l0 + 2872));
$l24 = (\is_int($v64 = $l14 - $l95) ? $v64 : namespace\__sub64($l14, $l95));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? 0 : $l24;
$l1 = (((($l95 * 920) & 0xFFFFFFFF)) + 600) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B5168; }
$l24 = (namespace\__loadI64((((namespace\__loadI32($l0 + 2864)) + $l1) & 0xFFFFFFFF)));
namespace\__storeI64((namespace\f69(($l11 + 10016) & 0xFFFFFFFF, 8, 2668262901)), $l24);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
B5207:
$t1486 = namespace\__loadI328U($l11 + 5301);
if (((((((int)(($l98 !== 0))) | $t1486) & 1) === 0))) { goto B5168; }
if ((($l28 == (0.0)))) { goto B5168; }
$t1489 = namespace\__loadF64($l23);
namespace\__storeF64($l23, $l28 + $t1489);
B5168:
if (((($l20 & 1) === 0))) { goto B5277; }
$l96 = (\is_int($v64 = $l43 - $l88) ? $v64 : namespace\__sub64($l43, $l88));
$l14 = (namespace\__loadI64($l11 + 10272));
goto B5276;
B5277:
if ((($l62 === 0))) { goto B5275; }
$l14 = (namespace\__loadI64($l11 + 10272));
$l96 = (\is_int($v64 = $l43 - $l88) ? $v64 : namespace\__sub64($l43, $l88));
$t1494 = namespace\f440($l0);
if (((((F677::run($l4, $l35, (($l14 === 0)) ? 1299584 : $l5, $l96, $l46 + $t1494, 0, $l18)) & 1) === 0))) { goto B5275; }
B5276:
$l84 = (namespace\__loadI328U($l0 + 3497));
namespace\__storeI328($l0 + 3497, 1);
$l1 = ((namespace\__loadI32($l0 + 3460)) + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B5298; }
$l21 = (($l14 === 0)) ? 1299584 : $l5;
$l49 = (namespace\__loadF64($l0 + 3392));
$l64 = (namespace\__loadI328U($l0 + 3493));
$l60 = (namespace\__loadI328U($l0 + 3494));
$l47 = (namespace\__loadF64($l0 + 3368));
$l19 = (namespace\__loadI32($l0 + 3448));
namespace\__storeI32($l0 + 3460, $l1);
$l69 = ($l19 + 128) & 0xFFFFFFFF;
$l39 = (((($l19 * 920) & 0xFFFFFFFF)) + 568) & 0xFFFFFFFF;
$l98 = $l19;
$l24 = 0;
$l67 = (namespace\__loadI32($l11 + 9732));
$l88 = (namespace\__loadI64($l11 + 9744));
$l83 = $l47;
$l29 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l96))) { goto B5338; }
if (((namespace\__loadI328U($l0 + 3495)))) { goto B5338; }
$l14 = (namespace\__loadI64((($l21 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B5336; }
$l1 = ($l14 & 0xFFFFFFFF);
if ((($l88 !== 0))) { goto B5349; }
namespace\__storeI64($l11 + 1544, 0);
namespace\__storeI64($l11 + 1536, $l35);
$l67 = 0;
namespace\__storeI32($l11 + 1532, 0);
namespace\__storeI32($l11 + 1528, $l4);
F646::run(($l11 + 1528) & 0xFFFFFFFF, $l35, $l35, 164928061);
$l88 = (namespace\__loadI64($l11 + 1544));
$l35 = (namespace\__loadI64($l11 + 1536));
$l4 = (namespace\__loadI32($l11 + 1528));
B5349:
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l1 = ($l4 + ((($l1 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 9032) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l1, 0);
if ((($l5 === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 2000) & 0xFFFFFFFF, $l41, 112);
$l44 = (namespace\__loadF64($l11 + 2008));
$l28 = $l47 + ($l44 - $l46);
$l1 = 0;
$l5 = $l39;
$l14 = $l98;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== 128))) { goto B5385; }
$l1 = $l69;
goto B5382;
B5385:
$l40 = (namespace\__loadI64($l0 + 2872));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B5335; }
$l17 = (namespace\__loadI32($l0 + 2864));
$l3 = ($l17 + $l5) & 0xFFFFFFFF;
$t1523 = namespace\__loadF64((($l3 + 288) & 0xFFFFFFFF));
$t1524 = namespace\__loadF64($l0 + 3384);
$l31 = $t1523 - $t1524;
if ((($l28 < ($l31 + (-0.01))))) { goto B5395; }
$l30 = (namespace\__loadF64($l0 + 3376));
if (((((int)(($l31 <= ($l30 + (0.5))))) === 0))) { goto B5404; }
$l1 = ($l14 & 0xFFFFFFFF);
goto B5382;
B5404:
if (((($l1 ^ $l19) === 4294967295))) { goto B5334; }
$l20 = ($l19 + $l1) & 0xFFFFFFFF;
if ((((($l20 + 4294957297) & 0xFFFFFFFF) > 4294957295))) { goto B5414; }
namespace\__storeI328($l0 + 3495, 1);
goto B5381;
B5414:
$l28 = $l28 - $l31;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if (((($l14 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B5422; }
$l40 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l11 + 1200, $l40);
namespace\__storeI64($l11 + 1192, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l11 + 1184, (namespace\__loadI64($l3)));
if ((($l40 > 0))) { goto B5434; }
if ((($l40 !== -5764607523034234880))) { goto B5433; }
B5434:
namespace\f115(($l11 + 1184) & 0xFFFFFFFF);
$l17 = (namespace\__loadI32($l0 + 2864));
$l40 = (namespace\__loadI64($l11 + 1200));
B5433:
$t1538 = namespace\__loadI328U($l0 + 3499);
$t1539 = namespace\__loadF64($l17 + 864);
F604::run(($l11 + 5392) & 0xFFFFFFFF, $l16, $l34, ($l20 + 1) & 0xFFFFFFFF, ($l11 + 1184) & 0xFFFFFFFF, $t1538, $t1539, 0);
if ((($l40 < 1))) { goto B5449; }
namespace\f64(($l11 + 1184) & 0xFFFFFFFF);
B5449:
F605::run($l0, ($l11 + 5392) & 0xFFFFFFFF);
B5422:
$l28 = $l28 + $l30;
$l5 = ($l5 + 920) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
B5395:
break;
}
$l1 = ($l19 + $l1) & 0xFFFFFFFF;
B5382:
if ((((namespace\__loadI328U($l0 + 3495)) !== 1))) { goto B5380; }
B5381:
namespace\__storeI64($l11 + 9744, $l88);
namespace\__storeI64($l11 + 9736, $l35);
namespace\__storeI32($l11 + 9732, $l67);
namespace\__storeI32($l11 + 9728, $l4);
$t1543 = namespace\__loadI32($l11 + 2032);
$t1544 = namespace\__loadI64($l11 + 2040);
$t1545 = namespace\__loadI64($l11 + 2048);
namespace\f442($t1543, $t1544, $t1545);
goto B5337;
B5380:
namespace\__storeI32($l0 + 3448, $l1);
$t1546 = namespace\__loadI64($l0 + 2872);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1546 ^ \PHP_INT_MIN)))) { goto B5333; }
$l5 = ((namespace\__loadI32($l0 + 2864)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 10376, (namespace\__loadI64($l5 + 568)));
namespace\__storeI64($l11 + 10384, (namespace\__loadI64($l5 + 576)));
$l14 = (namespace\__loadI64($l5 + 584));
namespace\__storeI64($l11 + 10392, $l14);
if ((($l14 > 0))) { goto B5493; }
if ((($l14 !== -5764607523034234880))) { goto B5492; }
B5493:
namespace\f115(($l11 + 10376) & 0xFFFFFFFF);
B5492:
if ((((namespace\__loadI64($l0 + 2928)) < 1))) { goto B5501; }
namespace\f64($l25);
B5501:
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l11 + 10392)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l11 + 10384)));
namespace\__storeI64($l25, (namespace\__loadI64($l11 + 10376)));
if ((($l1 !== $l19))) { goto B5514; }
$l31 = $l28;
$l1 = $l64;
$l5 = $l60;
goto B5513;
B5514:
$l31 = 0.0;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B5523; }
$l31 = $l28;
if ((($l28 != (0.0)))) { goto B5523; }
$l31 = 0.0;
B5523:
$t1562 = namespace\__loadF64($l0 + 3376);
$l5 = (int)(($l28 <= ($t1562 + (0.5))));
$l1 = 0;
B5513:
namespace\__storeF64($l0 + 3368, $l31);
namespace\__storeI328($l0 + 3494, $l5 & 1);
namespace\__storeI328($l0 + 3493, $l1 & 1);
$t1563 = namespace\__loadI64($l0 + 1592);
$l1 = (namespace\__loadI32($l11 + 2084));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1563 ^ \PHP_INT_MIN)))) { goto B5332; }
$l3 = 0;
$l1 = ((namespace\__loadI32($l0 + 1584)) + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t1567 = namespace\__loadI328U($l1 + 3098);
if (((((F673::run($l26, $t1567)) & 255) > 1))) { goto B5544; }
if (((namespace\__loadI328U((($l1 + 1512) & 0xFFFFFFFF))))) { goto B5544; }
if ((((namespace\__loadI328U((($l1 + 1632) & 0xFFFFFFFF))) === 0))) { goto B5544; }
$l3 = (int)(((namespace\__loadI328U((($l1 + 1680) & 0xFFFFFFFF))) !== 0));
B5544:
if ((($l45 === 0))) { goto B5562; }
if (($l3)) { goto B5561; }
$l5 = (namespace\__loadI328U((($l1 + 1512) & 0xFFFFFFFF)));
if ((($l5 === 2))) { goto B5561; }
if ((($l5 !== 3))) { goto B5562; }
if ((((namespace\__loadF64((($l1 + 1504) & 0xFFFFFFFF))) != (0.0)))) { goto B5561; }
B5562:
if ((((namespace\__loadI328U($l1 + 3062)) === 0))) { goto B5561; }
$t1584 = namespace\__loadF64($l11 + 2024);
F678::run(($l11 + 2000) & 0xFFFFFFFF, $l44 + $t1584, $l18, 0);
$t1585 = namespace\__loadF64($l23);
$l30 = (namespace\__loadF64($l11 + 2024));
$l28 = $t1585 + $l30;
$l44 = (namespace\__loadF64($l11 + 2008));
goto B5560;
B5561:
$l30 = (namespace\__loadF64($l11 + 2024));
$l28 = $l31 + $l30;
$l1 = 0;
if (((((F679::run(($l11 + 2000) & 0xFFFFFFFF, $l18)) & 1) === 0))) { goto B5327; }
B5560:
$l31 = ($l44 + ((($l30 > (0.0))) ? $l30 : (0.0))) + (0.02);
$l14 = 0;
$l1 = (namespace\__loadI32($l11 + 2032));
$l40 = (namespace\__loadI64($l11 + 2040));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 !== $l14))) { goto B5606; }
$l14 = $l40;
goto B5328;
B5606:
$t1594 = namespace\__loadI64($l0 + 1592);
$l5 = (namespace\__loadI32((($l1 + 84) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t1594 ^ \PHP_INT_MIN)))) { goto B5331; }
if (((((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) & 6) === 2))) { goto B5617; }
if ((((F680::run($l1, $l18, 0)) > $l31))) { goto B5328; }
B5617:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
B5338:
namespace\__storeI64($l11 + 9744, $l88);
namespace\__storeI64($l11 + 9736, $l35);
namespace\__storeI32($l11 + 9732, $l67);
namespace\__storeI32($l11 + 9728, $l4);
B5337:
$l1 = (namespace\__loadI32($l0 + 3460));
$l4 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l4 > $l1))) { goto B5330; }
namespace\__storeI328($l0 + 3497, $l84);
namespace\__storeI32($l0 + 3460, $l4);
namespace\__storeI32($l0 + 3448, $l29);
namespace\__storeF64($l0 + 3392, $l49);
$t1604 = namespace\__loadI64($l0 + 2872);
if ((!(($l29 ^ \PHP_INT_MIN) < ($t1604 ^ \PHP_INT_MIN)))) { goto B5329; }
$l1 = ((namespace\__loadI32($l0 + 2864)) + ((($l29 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 1528, (namespace\__loadI64($l1 + 568)));
namespace\__storeI64($l11 + 1536, (namespace\__loadI64($l1 + 576)));
$l14 = (namespace\__loadI64($l1 + 584));
namespace\__storeI64($l11 + 1544, $l14);
if ((($l14 > 0))) { goto B5658; }
if ((($l14 !== -5764607523034234880))) { goto B5657; }
B5658:
namespace\f115(($l11 + 1528) & 0xFFFFFFFF);
B5657:
if ((((namespace\__loadI64($l0 + 2928)) < 1))) { goto B5666; }
namespace\f64($l25);
B5666:
namespace\__storeI64($l25 + 16, (namespace\__loadI64($l11 + 1544)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l11 + 1536)));
namespace\__storeI64($l25, (namespace\__loadI64($l11 + 1528)));
namespace\__storeI328($l0 + 3493, 1);
namespace\__storeF64($l0 + 3368, $l83);
goto B5274;
B5336:
namespace\f48(82464030, 49);
namespace\__trap();
B5335:
namespace\f48(82464030, 73);
namespace\__trap();
B5334:
namespace\f45(82464030, 100);
namespace\__trap();
B5333:
namespace\f48(82464030, 183);
namespace\__trap();
B5332:
namespace\f48(82464030, 225);
namespace\__trap();
B5331:
namespace\f48(618886511, 5);
namespace\__trap();
B5330:
namespace\f45(82464030, 364);
namespace\__trap();
B5329:
namespace\f48(82464030, 383);
namespace\__trap();
B5328:
$l1 = (int)((($l14 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)));
B5327:
$l5 = (namespace\__loadI32($l0 + 3448));
namespace\__copy($__bloodpdfEngineM, $l71, ($l11 + 2000) & 0xFFFFFFFF, 112);
namespace\__storeI328($l11 + 2120, 1);
namespace\__copy($__bloodpdfEngineM, $l89, ($l11 + 8856) & 0xFFFFFFFF, 119);
F681::run($l0, ($l11 + 2120) & 0xFFFFFFFF, $l2, $l3, $l6, $l7, $l8, $l9, $l10);
if ((((namespace\__loadI328U($l11 + 2120)) !== 1))) { goto B5714; }
F634::run(($l11 + 2120) & 0xFFFFFFFF);
B5714:
$l3 = (namespace\__loadI32($l0 + 3448));
if ((($l1 === 0))) { goto B5723; }
$l14 = (namespace\__loadI64($l0 + 2872));
$l51 = $l5;
$l40 = (\is_int($v64 = $l14 - $l51) ? $v64 : namespace\__sub64($l14, $l51));
$l40 = ((($l14 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN))) ? 0 : $l40;
$l1 = ((((namespace\__loadI32($l0 + 2864)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF;
$l17 = (($l3 > $l5)) ? $l3 : $l5;
$l14 = (\is_int($v64 = $l17 - $l51) ? $v64 : namespace\__sub64($l17, $l51));
$l44 = (namespace\__loadF64($l0 + 3376));
$l30 = (namespace\__loadF64($l0 + 3384));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B5740; }
if ((($l40 === 0))) { goto B5722; }
$l31 = (namespace\__loadF64($l1)) - $l30;
if ((($l28 <= ($l31 + (0.02))))) { goto B5747; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l40 = (\is_int($v64 = $l40 + -1) ? $v64 : namespace\__add64($l40, -1));
$l1 = ($l1 + 920) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l28 = $l44 + ($l28 - $l31);
continue 1;
B5747:
break;
}
$l17 = $l5;
goto B5739;
B5740:
$t1630 = namespace\__loadF64($l23);
if (((((int)(($l28 < $t1630))) === 0))) { goto B5723; }
B5739:
F666::run($l0, $l17, $l28);
$l3 = (namespace\__loadI32($l0 + 3448));
B5723:
$l28 = (namespace\__loadF64($l23));
if ((($l3 <= $l29))) { goto B5774; }
$l83 = $l28;
$l29 = $l3;
continue 1;
B5774:
if ((($l3 !== $l29))) { continue 1; }
if (((((int)(($l28 > $l83))) === 0))) { continue 1; }
$l83 = $l28;
continue 1;
B5722:
break;
}
namespace\f48(1514833190, 13);
namespace\__trap();
B5298:
namespace\f45(82464030, 30);
namespace\__trap();
B5275:
$l19 = (namespace\__loadI32($l0 + 3448));
$t1638 = F611::run($l0);
$l28 = $l2 + $t1638;
$t1639 = F443::run($l0);
$t1640 = namespace\__loadF64($l0 + 3368);
$l31 = ($t1639 + $t1640) - $l46;
$l17 = (namespace\__loadI32($l11 + 9732));
$l24 = (namespace\__loadI64($l11 + 9744));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l40 ^ \PHP_INT_MIN) < ($l88 ^ \PHP_INT_MIN)))) { goto B5807; }
$l14 = (namespace\__loadI64($l5));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B5273; }
$l1 = ($l14 & 0xFFFFFFFF);
if ((($l24 !== 0))) { goto B5817; }
namespace\__storeI64($l11 + 5408, 0);
namespace\__storeI64($l11 + 5400, $l35);
$l17 = 0;
namespace\__storeI32($l11 + 5396, 0);
namespace\__storeI32($l11 + 5392, $l4);
F646::run(($l11 + 5392) & 0xFFFFFFFF, $l35, $l35, 2668262901);
$l24 = (namespace\__loadI64($l11 + 5408));
$l35 = (namespace\__loadI64($l11 + 5400));
$l4 = (namespace\__loadI32($l11 + 5392));
B5817:
$l1 = ($l4 + ((($l1 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI328U($l1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 10737) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l1, 0);
if ((($l3 === 0))) { goto B5838; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 10856) & 0xFFFFFFFF, $l36, 112);
F612::run(($l11 + 10856) & 0xFFFFFFFF, $l28, $l31, $l15, $l42);
F613::run($l0, ($l11 + 10856) & 0xFFFFFFFF, $l19);
F614::run($l0, $l19, ($l11 + 10856) & 0xFFFFFFFF);
B5838:
$l88 = (\is_int($v64 = $l88 + 1) ? $v64 : namespace\__add64($l88, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B5807:
$t1652 = namespace\__loadF64($l23);
$l83 = $l30 + $t1652;
namespace\__storeF64($l23, $l83);
namespace\__storeI64($l11 + 9744, $l24);
namespace\__storeI32($l11 + 9728, $l4);
namespace\__storeI64($l11 + 9736, $l35);
namespace\__storeI32($l11 + 9732, $l17);
B5274:
if (($l38)) { goto B5859; }
$l28 = (namespace\__loadF64($l11 + 1416));
if (((((int)((($l83 - $l28) > (0.01)))) === 0))) { goto B5859; }
$t1656 = namespace\__loadI32($l11 + 10640);
$t1657 = F443::run($l0);
F445::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $t1656, $l2, $l28 + $t1657);
B5859:
namespace\__storeI328($l0 + 3494, 0);
$t1658 = namespace\__loadI64($l11 + 752);
$l14 = (\is_int($v64 = $t1658 + 1) ? $v64 : namespace\__add64($t1658, 1));
if ((($l14 === 0))) { goto B5272; }
namespace\__storeI64($l11 + 752, $l14);
$l1 = (F452::run($l22));
$l88 = $l43;
if (($l33)) { continue 5; }
$l88 = $l43;
if (((($l1 & 1) === 0))) { continue 5; }
F676::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $l2, $l57, $l55, $l22, ($l11 + 10640) & 0xFFFFFFFF, ($l11 + 1416) & 0xFFFFFFFF, ($l11 + 1304) & 0xFFFFFFFF, ($l11 + 5301) & 0xFFFFFFFF, ($l11 + 752) & 0xFFFFFFFF);
$l88 = $l43;
continue 5;
B5273:
namespace\f48(1334131450, 1085);
namespace\__trap();
B5272:
namespace\f45(1334131450, 1143);
namespace\__trap();
B4964:
if (($l17 & 255)) { goto B4962; }
B4963:
$l17 = $l3;
B4962:
$t1664 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t1664 === 0) { goto B5899; } elseif ($t1664 === 1) { continue 1; } elseif ($t1664 === 2) { continue 2; } elseif ($t1664 === 3) { continue 2; } elseif ($t1664 === 4) { continue 2; } elseif ($t1664 === 5) { continue 2; } else { continue 1; }
B5899:
if (($l22 & 255)) { continue 1; }
break;
}
$l1 = 1;
continue 1;
}
B4740:
if ((($l32 > $l28))) { continue 1; }
if ((($l28 != $l28))) { continue 1; }
break;
}
$l32 = (($l32 == $l28)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1]) : $l28;
continue 1;
}
B4681:
break;
}
namespace\f48(1334131450, 536);
namespace\__trap();
B4676:
namespace\f48(1334131450, 538);
namespace\__trap();
B4639:
namespace\f48(1334131450, 477);
namespace\__trap();
B4617:
namespace\f48(1334131450, 450);
namespace\__trap();
B4571:
namespace\f48(1334131450, 390);
namespace\__trap();
B4499:
namespace\f48(1334131450, 366);
namespace\__trap();
B4470:
namespace\f48(1334131450, 335);
namespace\__trap();
B4469:
namespace\f48(1334131450, 339);
namespace\__trap();
B4468:
namespace\f48(1334131450, 343);
namespace\__trap();
B4467:
namespace\f48(1334131450, 347);
namespace\__trap();
B4466:
$t1668 = namespace\__loadI32($l11 + 9728);
$t1669 = namespace\__loadI64($l11 + 9736);
$t1670 = namespace\__loadI64($l11 + 9744);
F660::run($t1668, $t1669, $t1670);
if ((((namespace\__loadI64($l11 + 10280)) === 0))) { goto B4464; }
B4465:
namespace\f80((namespace\__loadI6432U($l11 + 10264)));
B4464:
namespace\__storeF64($l0 + 3384, $l86);
namespace\__storeI328($l0 + 3498, $l97);
$t1674 = namespace\__loadF64($l0 + 3368);
$l31 = $l54 + $t1674;
namespace\__storeF64($l0 + 3368, $l31);
if ((($l38 === 0))) { goto B5975; }
$t1676 = namespace\__loadI64($l0 + 1592);
$l1 = (namespace\__loadI32($l11 + 1732));
if ((!(($l1 ^ \PHP_INT_MIN) < ($t1676 ^ \PHP_INT_MIN)))) { goto B5971; }
if (((($l13 & 1) === 0))) { goto B5974; }
$t1680 = namespace\__loadF64($l11 + 1672);
F666::run($l0, $l95, $l87 + $t1680);
goto B5973;
B5975:
if ((((namespace\__loadI64($l11 + 10032)) === 0))) { goto B5989; }
namespace\f80((namespace\__loadI6432U($l11 + 10016)));
B5989:
$t1684 = namespace\__loadI32($l11 + 10968);
$t1685 = namespace\__loadI64($l11 + 10976);
$t1686 = namespace\__loadI64($l11 + 10984);
namespace\f150($t1684, $t1685, $t1686);
$t1687 = namespace\__loadI64($l0 + 2872);
$l5 = (namespace\__loadI32($l11 + 10640));
$t1689 = namespace\__loadF64($l0 + 3368);
$l28 = (namespace\__loadF64($l11 + 1416));
$l4 = (int)((($t1689 - $l28) > (0.01)));
$l1 = ($l4) ? $l5 : $l95;
if (((($l1 ^ \PHP_INT_MIN) < ($t1687 ^ \PHP_INT_MIN)))) { goto B5970; }
namespace\f48(1334131450, 1311);
namespace\__trap();
B5974:
if (((((F627::run(((namespace\__loadI32($l0 + 1584)) + ((($l1 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 1) === 0))) { goto B5973; }
$l14 = (namespace\__loadI64($l0 + 2872));
$l40 = $l95;
$l35 = (\is_int($v64 = $l14 - $l40) ? $v64 : namespace\__sub64($l14, $l40));
$l35 = ((($l14 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? 0 : $l35;
$t1696 = namespace\__loadF64($l11 + 1672);
$l28 = $l87 + $t1696;
$t1697 = namespace\__loadI32($l0 + 2864);
$l1 = (((((($l95 * 920) & 0xFFFFFFFF)) + $t1697) & 0xFFFFFFFF) + 832) & 0xFFFFFFFF;
$l4 = (namespace\__loadI32($l0 + 3448));
$l14 = namespace\__sub64((((($l95 > $l4)) ? $l95 : $l4)), $l40);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B6029; }
if ((($l35 === 0))) { goto B5972; }
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : namespace\__add64($l35, -1));
$t1701 = namespace\__loadF64($l1);
$l28 = $l28 - $t1701;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
B6029:
$l30 = (F455::run($l0));
if ((($l28 < $l30))) { goto B6044; }
if ((($l30 != $l30))) { goto B6044; }
if ((($l28 == $l30))) { goto B6051; }
$l28 = $l30;
goto B6044;
B6051:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l30))[1]) | (\unpack('q', \pack('e', $l28))[1]))))[1];
B6044:
if ((($l31 > $l28))) { goto B6059; }
if ((($l28 != $l28))) { goto B6059; }
if ((($l31 == $l28))) { goto B6064; }
$l31 = $l28;
goto B6059;
B6064:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B6059:
namespace\__storeF64($l23, $l31);
B5973:
$t1709 = namespace\__loadI64($l0 + 2872);
$l73 = $l95;
if ((!(($l73 ^ \PHP_INT_MIN) < ($t1709 ^ \PHP_INT_MIN)))) { goto B6074; }
$t1712 = namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l95 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 816);
F445::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $l95, $l2, $l87 + $t1712);
$l1 = 4294967295;
$t1713 = namespace\__loadI64($l0 + 2352);
$l4 = (namespace\__loadI32($l11 + 1744));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t1713 ^ \PHP_INT_MIN)))) { goto B6083; }
$l1 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l4 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B6083:
$l49 = (namespace\__loadF64($l11 + 1648));
F682::run($l0, $l1, $l2 + $l49, $l95, $l87);
$l33 = (namespace\__loadI32($l11 + 10016));
$l96 = (namespace\__loadI64($l11 + 10024));
$t1721 = namespace\__loadI32($l0 + 2840);
$l14 = (namespace\__loadI64($l0 + 2848));
F446::run(($l11 + 9032) & 0xFFFFFFFF, ($l11 + 1648) & 0xFFFFFFFF, $l37, (($l14 === 0)) ? 1299584 : $t1721, $l14);
$l83 = (namespace\__loadF64($l11 + 1656));
F644::run(($l11 + 10376) & 0xFFFFFFFF, ($l11 + 10968) & 0xFFFFFFFF);
$l1 = ((namespace\__loadI32($l0 + 3448)) + 1) & 0xFFFFFFFF;
if ((($l1 === 0))) { goto B6107; }
$l20 = (($l96 === 0)) ? 1299584 : $l33;
$t1726 = namespace\__loadF64($l11 + 1672);
$l90 = $l83 + $t1726;
$l98 = ((($l95 > $l1)) ? $l95 : $l1);
$l6 = ($l11 + 5399) & 0xFFFFFFFF;
$l55 = (namespace\__loadF64($l11 + 1664));
$l3 = (namespace\__loadI32($l11 + 10376));
$l40 = (namespace\__loadI64($l11 + 10384));
$l43 = (namespace\__loadI64($l11 + 10392));
$l7 = $l73;
$l46 = $l83;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l98))) { goto B5969; }
$t1732 = namespace\__loadI64($l0 + 2872);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t1732 ^ \PHP_INT_MIN)))) { goto B6131; }
$t1734 = namespace\__loadI32($l0 + 2864);
$l9 = ($l7 & 0xFFFFFFFF);
$l17 = (($l9 * 920) & 0xFFFFFFFF);
$l1 = ($t1734 + $l17) & 0xFFFFFFFF;
$l28 = (namespace\__loadF64($l1 + 816));
$t1736 = namespace\__loadI6432U($l0 + 3448);
$l19 = (int)(($l7 === $t1736));
$t1737 = namespace\__loadF64((($l19) ? $l23 : (($l1 + 832) & 0xFFFFFFFF)));
$t1738 = namespace\__loadF64($l0 + 3376);
$l8 = (int)(($l7 === $l73));
$l30 = ($l8) ? $l87 : $t1738;
$l31 = $t1737 - $l30;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B6142; }
if ((($l31 != (0.0)))) { goto B6141; }
B6142:
$l31 = 0.0;
B6141:
$l44 = (namespace\__loadF64($l1 + 808));
$l32 = $l28 + $l30;
$l14 = 0;
$l35 = 0;
$l10 = (\is_int($v64 = $l7 - $l73) ? $v64 : namespace\__sub64($l7, $l73));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l96 ^ \PHP_INT_MIN)))) { goto B6162; }
$l35 = (namespace\__loadI64((($l20 + (((($l10 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B6162:
$l88 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l30 = $l2 + $l44;
F683::run(($l11 + 11128) & 0xFFFFFFFF, $l0, $l9, $l35);
$l47 = $l32 - $l46;
$l46 = $l46 + $l31;
$l28 = $l46 + (-0.001);
$l24 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = ((($l14 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l14;
$l5 = ($l14 & 0xFFFFFFFF);
$l1 = (($l5 * 120) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l0 + 2848));
$l13 = (namespace\__loadI32($l0 + 2840));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l40 === $l14))) { goto B6190; }
if ((($l35 === $l14))) { goto B6189; }
$l4 = ($l3 + $l1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) === 0))) { goto B6187; }
F684::run(($l11 + 1184) & 0xFFFFFFFF, $l13, $l10, ($l4 + 8) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l11 + 1184)) !== 1))) { goto B6204; }
$t1752 = namespace\__loadI6432U($l11 + 1192);
if (((($l7 ^ \PHP_INT_MIN) < ($t1752 ^ \PHP_INT_MIN)))) { goto B6203; }
$l44 = (namespace\__loadF64($l11 + 1200));
goto B6186;
B6204:
if (($l19)) { goto B6187; }
if (((((int)(((namespace\__loadF64((($l4 + 16) & 0xFFFFFFFF))) >= $l28))) === 0))) { goto B6202; }
B6203:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l1 = ($l1 + 120) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
B6202:
break;
}
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l44 = $l47;
goto B6185;
B6190:
namespace\__storeF64($l11 + 8872, $l55);
namespace\__storeF64($l11 + 8856, $l30 + $l49);
$l28 = (namespace\__loadF64($l11 + 9040));
$l44 = (namespace\__loadF64($l11 + 9056));
namespace\__storeF64($l11 + 8880, $l31);
namespace\__storeF64($l11 + 8864, $l32);
$l47 = ($l8) ? ($l28 - $l83) : (0.0);
$l32 = $l32 + $l47;
$t1760 = namespace\__loadF64($l11 + 9032);
$l30 = $l30 + $t1760;
$l28 = ($l31 - $l47) - (($l19) ? (($l90 - $l28) - $l44) : (0.0));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B6245; }
if ((($l28 != (0.0)))) { goto B6244; }
B6245:
$l28 = 0.0;
B6244:
namespace\__storeF64($l11 + 2024, $l28);
namespace\__storeF64($l11 + 2016, (namespace\__loadF64($l11 + 9048)));
namespace\__storeF64($l11 + 2008, $l32);
namespace\__storeF64($l11 + 2000, $l30);
F661::run(($l11 + 2120) & 0xFFFFFFFF, ($l11 + 1648) & 0xFFFFFFFF, ($l11 + 8856) & 0xFFFFFFFF, ($l11 + 2000) & 0xFFFFFFFF, $l8, $l19, ($l11 + 11128) & 0xFFFFFFFF, $l18, $l37, $l42);
$l14 = (namespace\__loadI64($l0 + 2872));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B6188; }
$l1 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B6266; }
namespace\__store24($l11 + 1528, 0, $l14, $l1);
F619::run(($l11 + 1528) & 0xFFFFFFFF, $l14, $l14, 3013669345);
$l1 = (namespace\__loadI32($l11 + 1528));
$l14 = (namespace\__loadI64($l11 + 1536));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l11 + 1544)), $l14, $l1);
B6266:
namespace\f439(((($l1 + $l17) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l11 + 2120) & 0xFFFFFFFF);
$l7 = $l88;
$l40 = $l24;
continue 2;
B6189:
namespace\f48(1506834672, 101);
namespace\__trap();
B6188:
namespace\f48(1506834672, 235);
namespace\__trap();
B6187:
$l44 = $l47;
B6186:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
B6185:
if ((($l43 !== 0))) { goto B6300; }
namespace\__store24($l11 + 1528, 0, $l24, $l3);
F646::run(($l11 + 1528) & 0xFFFFFFFF, $l24, $l24, 3013669345);
$l43 = (namespace\__loadI64($l11 + 1544));
$l24 = (namespace\__loadI64($l11 + 1536));
$l3 = (namespace\__loadI32($l11 + 1528));
B6300:
$l1 = ($l3 + ((($l5 * 120) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U($l1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 5392) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 119);
namespace\__storeI328($l1, 0);
if ((($l4 === 0))) { continue 1; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 11016) & 0xFFFFFFFF, $l6, 112);
F612::run(($l11 + 11016) & 0xFFFFFFFF, $l30, $l44, $l15, $l42);
F613::run($l0, ($l11 + 11016) & 0xFFFFFFFF, $l9);
namespace\f439(($l11 + 11128) & 0xFFFFFFFF, ($l11 + 11016) & 0xFFFFFFFF);
continue 1;
}
B6131:
break;
}
namespace\f48(1506834672, 35);
namespace\__trap();
B6107:
namespace\f45(1506834672, 17);
namespace\__trap();
B6074:
namespace\f48(1334131450, 1254);
namespace\__trap();
B5972:
namespace\f48(1334131450, 1231);
namespace\__trap();
B5971:
namespace\f48(1334131450, 1193);
namespace\__trap();
B5970:
$t1779 = namespace\__loadF64((((namespace\__loadI32($l0 + 2864)) + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 816);
F445::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $l1, $l2, (($l4) ? $l28 : $l87) + $t1779);
if (((($l57 & 1) === 0))) { goto B6349; }
$t1781 = namespace\__loadF64($l0 + 3368);
$t1782 = namespace\__loadI64($l11 + 1304);
$t1783 = namespace\__loadI328U($l11 + 5301);
F685::run($l0, ($l11 + 1648) & 0xFFFFFFFF, $l2, $l5, $l28, $t1781, $t1782, $t1783, 1);
$t1784 = namespace\__loadI32($l11 + 1680);
$t1785 = namespace\__loadI64($l11 + 1688);
$t1786 = namespace\__loadI64($l11 + 1696);
namespace\f442($t1784, $t1785, $t1786);
goto B3336;
B6349:
$t1787 = namespace\__loadI32($l11 + 1680);
$t1788 = namespace\__loadI64($l11 + 1688);
$t1789 = namespace\__loadI64($l11 + 1696);
namespace\f442($t1787, $t1788, $t1789);
goto B3336;
B5969:
F660::run($l3, $l40, $l43);
if ((((namespace\__loadI64($l11 + 10032)) === 0))) { goto B6369; }
namespace\f80($l33);
B6369:
$t1792 = namespace\__loadI32($l11 + 1680);
$t1793 = namespace\__loadI64($l11 + 1688);
$t1794 = namespace\__loadI64($l11 + 1696);
namespace\f442($t1792, $t1793, $t1794);
$l1 = (namespace\__loadI32($l0 + 3472));
$l4 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ((($l4 > $l1))) { goto B3335; }
namespace\__storeI32($l0 + 3472, $l4);
B3336:
namespace\__storeI328($l0 + 3493, 1);
F631::run($l0, $l27);
goto B103;
B3335:
namespace\f45(1334131450, 1286);
namespace\__trap();
B905:
namespace\__storeI328($l0 + 3493, 1);
F631::run($l0, $l27);
goto B103;
B705:
F631::run($l0, $l27);
$l12 = 0;
B103:
$__bloodpdfEngineG0 = ($l11 + 11152) & 0xFFFFFFFF;
return $l12;
}
}
