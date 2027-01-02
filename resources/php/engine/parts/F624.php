<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F624 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 4416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l11 === 0))) { goto B28; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 4280) & 0xFFFFFFFF, $l1, 112);
$t2 = namespace\__loadI64($l0 + 1592);
$l12 = (namespace\__loadI32($l10 + 4364));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B47; }
$l13 = (namespace\__loadF64($l0 + 3408));
$l14 = (namespace\__loadF64($l0 + 3400));
$l15 = (namespace\__loadI32($l0 + 3456));
$l11 = (namespace\__loadI32($l0 + 1584));
$t9 = namespace\__loadI32($l0 + 2840);
$t10 = namespace\__loadI64($l0 + 2848);
F684::run(($l10 + 4256) & 0xFFFFFFFF, $t9, $t10, $l1);
$l16 = ($l11 + ((($l12 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l10 + 4256)) === 1))) { goto B66; }
if (((($l3 & 255) === 0))) { goto B46; }
if (((namespace\__loadI328U((($l16 + 1392) & 0xFFFFFFFF))))) { goto B46; }
if ((((namespace\__loadI328U((($l16 + 1440) & 0xFFFFFFFF))) === 0))) { goto B46; }
$l11 = (namespace\__loadI32($l0 + 3448));
$l15 = (namespace\__loadI32($l0 + 3456));
$l17 = (($l11 < $l15)) ? $l11 : $l15;
$t20 = namespace\__loadI32($l0 + 2864);
$l1 = (((((($l11 * 920) & 0xFFFFFFFF)) + $t20) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32($l0 + 2872));
$l14 = (namespace\__loadF64($l10 + 4288));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 <= $l15))) { goto B45; }
if ((($l11 >= $l3))) { goto B65; }
$l13 = (namespace\__loadF64((($l1 + 920) & 0xFFFFFFFF)));
if (((($l4 + $l14) < ($l13 + (-0.01))))) { goto B95; }
$l17 = $l11;
goto B45;
B95:
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t27 = namespace\__loadF64($l1);
$t28 = namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF));
$l4 = $l4 + (($t27 + $t28) - $l13);
$l1 = ($l1 + 4294966376) & 0xFFFFFFFF;
continue 1;
}
B66:
$l17 = (namespace\__loadI32($l10 + 4264));
$l4 = (namespace\__loadF64($l10 + 4272));
goto B45;
B65:
namespace\f48(1007760662, 68);
namespace\__trap();
B47:
namespace\f48(1007760662, 14);
namespace\__trap();
B46:
$l4 = $l14 - $l13;
$l18 = (($l15 * 920) & 0xFFFFFFFF);
$l19 = ($l15 + 128) & 0xFFFFFFFF;
$l20 = ($l0 + 1640) & 0xFFFFFFFF;
$l21 = ($l0 + 2392) & 0xFFFFFFFF;
$l22 = (($l15 + 1) & 0xFFFFFFFF);
$l23 = $l15;
$l1 = 4294849536;
$l14 = (namespace\__loadF64($l10 + 4288));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l1)) { goto B136; }
$l17 = $l19;
goto B45;
B136:
$l24 = (namespace\__loadI64($l0 + 2872));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B44; }
$l17 = ($l15 + $l11) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l0 + 2864));
$l3 = ((($l25 + $l18) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t36 = namespace\__loadF64((($l3 + 118576) & 0xFFFFFFFF));
$t37 = namespace\__loadF64((($l3 + 118616) & 0xFFFFFFFF));
$l13 = $t36 + $t37;
if (((($l4 + $l14) < ($l13 + (-0.01))))) { goto B45; }
if (((($l15 ^ $l11) === 4294967295))) { goto B43; }
$l26 = ((($l15 + $l11) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
if ((($l26 < 10000))) { goto B157; }
namespace\__storeI328($l0 + 3495, 1);
goto B45;
B157:
if (((($l22 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B164; }
$l24 = (namespace\__loadI64((($l3 + 118344) & 0xFFFFFFFF)));
namespace\__storeI64($l10 + 152, $l24);
namespace\__storeI64($l10 + 144, (namespace\__loadI64((($l3 + 118336) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 136, (namespace\__loadI64((($l3 + 118328) & 0xFFFFFFFF))));
if ((($l24 > 0))) { goto B175; }
if ((($l24 !== -5764607523034234880))) { goto B174; }
B175:
namespace\f115(($l10 + 136) & 0xFFFFFFFF);
$l25 = (namespace\__loadI32($l0 + 2864));
$l24 = (namespace\__loadI64($l10 + 152));
B174:
$t49 = namespace\__loadI328U($l0 + 3499);
$t50 = namespace\__loadF64($l25 + 864);
F604::run(($l10 + 3336) & 0xFFFFFFFF, $l21, $l20, $l26, ($l10 + 136) & 0xFFFFFFFF, $t49, $t50, 0);
if ((($l24 < 1))) { goto B190; }
namespace\f64(($l10 + 136) & 0xFFFFFFFF);
B190:
F605::run($l0, ($l10 + 3336) & 0xFFFFFFFF);
$t52 = namespace\__loadI64($l0 + 2872);
if ((!(($l22 ^ \PHP_INT_MIN) < ($t52 ^ \PHP_INT_MIN)))) { goto B42; }
$l25 = (namespace\__loadI32($l0 + 2864));
B164:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t55 = namespace\__loadF64((((((($l25 + $l18) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 119496) & 0xFFFFFFFF));
$l4 = ($l4 + $t55) - $l13;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
B45:
$t56 = namespace\__loadI64($l0 + 2872);
$l22 = $l17;
if ((!(($l22 ^ \PHP_INT_MIN) < ($t56 ^ \PHP_INT_MIN)))) { goto B41; }
$l13 = (namespace\__loadF64($l10 + 4288));
$l1 = ((namespace\__loadI32($l0 + 2864)) + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l1 + 816));
$l27 = (namespace\__loadF64($l1 + 856));
$l11 = 1;
if (((F164::run($l16)) & 1)) { goto B224; }
if (((namespace\__loadI328U($l16 + 3062)))) { goto B224; }
if ((((namespace\__loadF64($l16 + 2816)) < (0.999)))) { goto B224; }
if ((((namespace\__loadI64((($l16 + 1960) & 0xFFFFFFFF))) !== 0))) { goto B224; }
$l11 = 1;
if (((F599::run($l16)) & 1)) { goto B224; }
$l11 = (int)(((namespace\__loadI328U($l16 + 3068)) !== 0));
B224:
$l3 = (namespace\__loadI328U($l10 + 4386));
$l15 = (F643::run($l3));
if (($l11)) { goto B248; }
if (($l15 & 1)) { goto B248; }
if ((((namespace\__loadI328U($l16 + 3108)) === 2))) { goto B248; }
if ((((namespace\__loadI32($l0 + 3460)) > 255))) { goto B248; }
if ((((namespace\__loadI64($l10 + 4320)) !== 0))) { goto B259; }
if (($l3 & 255)) { goto B248; }
B259:
$l13 = ($l4 + $l13) - $l14;
if (((((int)(($l13 >= (-0.5)))) === 0))) { goto B248; }
$t85 = namespace\__loadF64($l10 + 4304);
if (((((int)((($l13 + $t85) > ($l27 + (0.02))))) === 0))) { goto B248; }
namespace\__storeI64($l10 + 3312, (namespace\__loadI64($l0 + 2912)));
namespace\__storeI64($l10 + 3320, (namespace\__loadI64($l0 + 2920)));
$l23 = (namespace\__loadI64($l0 + 2928));
namespace\__storeI64($l10 + 3328, $l23);
$l3 = (namespace\__loadI32($l0 + 3448));
if ((($l23 > 0))) { goto B282; }
if ((($l23 !== -5764607523034234880))) { goto B281; }
B282:
namespace\f115(($l10 + 3312) & 0xFFFFFFFF);
B281:
$l11 = ($l0 + 1328) & 0xFFFFFFFF;
$l15 = 2294967296;
$l1 = (namespace\__loadI32($l10 + 4372));
if ((($l1 === 4294967295))) { goto B292; }
$t95 = namespace\__loadI64($l0 + 2848);
if ((!(($l1 ^ \PHP_INT_MIN) < ($t95 ^ \PHP_INT_MIN)))) { goto B292; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2840)) + ((($l1 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656));
B292:
$l14 = (namespace\__loadF64($l0 + 3408));
$l27 = (namespace\__loadF64($l0 + 3400));
$l28 = (namespace\__loadF64($l0 + 3392));
$l29 = (namespace\__loadF64($l0 + 3384));
$l30 = (namespace\__loadF64($l0 + 3376));
$l31 = (namespace\__loadF64($l0 + 3368));
$l25 = (namespace\__loadI328U($l0 + 3496));
$l18 = (namespace\__loadI32($l0 + 3456));
$l26 = (namespace\__loadI328U($l0 + 3493));
$l16 = (namespace\__loadI328U($l0 + 3494));
$t109 = namespace\__loadI32($l0 + 1584);
$t110 = namespace\__loadI64($l0 + 1592);
F554::run(($l10 + 160) & 0xFFFFFFFF, $t109, $t110, $l12);
namespace\__storeI328($l10 + 3220, 1);
$l1 = (F134::run($l11, ($l10 + 160) & 0xFFFFFFFF));
namespace\__storeI32($l0 + 3448, $l17);
namespace\__storeI32($l10 + 4364, $l1);
$t112 = namespace\__loadI64($l0 + 2872);
if ((!(($l22 ^ \PHP_INT_MIN) < ($t112 ^ \PHP_INT_MIN)))) { goto B40; }
$l1 = ((namespace\__loadI32($l0 + 2864)) + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 112, (namespace\__loadI64($l1 + 568)));
namespace\__storeI64($l10 + 120, (namespace\__loadI64($l1 + 576)));
$l23 = (namespace\__loadI64($l1 + 584));
namespace\__storeI64($l10 + 128, $l23);
if ((($l23 > 0))) { goto B345; }
if ((($l23 !== -5764607523034234880))) { goto B344; }
B345:
namespace\f115(($l10 + 112) & 0xFFFFFFFF);
B344:
$l1 = ($l0 + 2912) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2928)) < 1))) { goto B354; }
namespace\f64($l1);
B354:
$l11 = ($l0 + 3376) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 128)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 120)));
namespace\__storeI64($l1, (namespace\__loadI64($l10 + 112)));
$l4 = 0.0;
if ((($l13 < (0.0)))) { goto B368; }
$l4 = $l13;
if ((($l13 != (0.0)))) { goto B368; }
$l4 = 0.0;
B368:
namespace\__storeF64($l0 + 3368, $l4);
namespace\__storeI328($l0 + 3496, 0);
namespace\__storeI328($l0 + 3493, 1);
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI328($l0 + 3494, (int)(($l13 <= (0.5))));
$l11 = ((namespace\__loadI32($l0 + 3472)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B39; }
namespace\__storeI32($l0 + 3472, $l11);
$l11 = ((namespace\__loadI32($l0 + 3476)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B38; }
namespace\__storeI32($l0 + 3476, $l11);
$l11 = ((namespace\__loadI32($l0 + 3460)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B37; }
namespace\__storeI32($l0 + 3460, $l11);
F441::run($l0, ($l10 + 4280) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
$l11 = (namespace\__loadI32($l0 + 3460));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B36; }
namespace\__storeI32($l0 + 3460, $l17);
$l11 = (namespace\__loadI32($l0 + 3476));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B35; }
namespace\__storeI32($l0 + 3476, $l17);
$l11 = (namespace\__loadI32($l0 + 3472));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B34; }
namespace\__storeI32($l0 + 3472, $l17);
F811::run($l0, $l22, $l15, $l7, $l8, $l9);
namespace\__storeI32($l0 + 3448, $l3);
if ((((namespace\__loadI64($l0 + 2928)) < 1))) { goto B418; }
namespace\f64($l1);
B418:
namespace\__storeF64($l0 + 3368, $l31);
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 3328)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 3320)));
namespace\__storeI64($l1, (namespace\__loadI64($l10 + 3312)));
namespace\__storeI328($l0 + 3494, $l16);
namespace\__storeI328($l0 + 3493, $l26);
namespace\__storeI328($l0 + 3496, $l25);
namespace\__storeI32($l0 + 3456, $l18);
namespace\__storeF64($l0 + 3376, $l30);
namespace\__storeF64($l0 + 3384, $l29);
namespace\__storeF64($l0 + 3392, $l28);
namespace\__storeF64($l0 + 3400, $l27);
namespace\__storeF64($l0 + 3408, $l14);
goto B28;
B248:
$t144 = namespace\__loadF64($l1 + 808);
F612::run(($l10 + 4280) & 0xFFFFFFFF, $l2 + $t144, $l4, ($l0 + 1944) & 0xFFFFFFFF, ($l0 + 2840) & 0xFFFFFFFF);
F613::run($l0, ($l10 + 4280) & 0xFFFFFFFF, $l17);
$l1 = 2294967296;
$l11 = (namespace\__loadI32($l10 + 4372));
if ((($l11 === 4294967295))) { goto B446; }
$t147 = namespace\__loadI64($l0 + 2848);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t147 ^ \PHP_INT_MIN)))) { goto B446; }
$l1 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2840)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656));
B446:
$l23 = (namespace\__loadI64($l0 + 2872));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B33; }
namespace\__copy($__bloodpdfEngineM, $l10, ($l10 + 4280) & 0xFFFFFFFF, 112);
$l11 = (namespace\__loadI32($l0 + 2864));
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B465; }
namespace\__store24($l10 + 4392, 0, $l23, $l11);
F619::run(($l10 + 4392) & 0xFFFFFFFF, $l23, $l23, 2015521325);
$l11 = (namespace\__loadI32($l10 + 4392));
$l23 = (namespace\__loadI64($l10 + 4400));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l10 + 4408)), $l23, $l11);
B465:
namespace\f439(((($l11 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l10);
F811::run($l0, $l22, $l1, $l7, $l8, $l9);
goto B28;
B44:
namespace\f48(1007760662, 123);
namespace\__trap();
B43:
namespace\f45(1007760662, 149);
namespace\__trap();
B42:
namespace\f48(1007760662, 208);
namespace\__trap();
B41:
namespace\f48(1007760662, 233);
namespace\__trap();
B40:
namespace\f48(1007760662, 383);
namespace\__trap();
B39:
namespace\f45(1007760662, 420);
namespace\__trap();
B38:
namespace\f45(1007760662, 427);
namespace\__trap();
B37:
namespace\f45(1007760662, 434);
namespace\__trap();
B36:
namespace\f45(1007760662, 448);
namespace\__trap();
B35:
namespace\f45(1007760662, 455);
namespace\__trap();
B34:
namespace\f45(1007760662, 462);
namespace\__trap();
B33:
namespace\f48(1007760662, 556);
namespace\__trap();
B28:
$__bloodpdfEngineG0 = ($l10 + 4416) & 0xFFFFFFFF;
}
}
