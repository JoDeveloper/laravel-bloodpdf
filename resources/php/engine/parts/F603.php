<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F603 {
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
$l10 = ($__bloodpdfEngineG0 - 4272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l11 === 0))) { goto B28; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 4144) & 0xFFFFFFFF, $l1, 104);
$t2 = namespace\__loadI64($l0 + 1568);
$l12 = (namespace\__loadI32($l10 + 4228));
if ((!(($l12 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B47; }
$l13 = (namespace\__loadF64($l0 + 3184));
$l14 = (namespace\__loadF64($l0 + 3176));
$l15 = (namespace\__loadI32($l0 + 3232));
$l11 = (namespace\__loadI32($l0 + 1560));
F661::run(($l10 + 4120) & 0xFFFFFFFF, $l0, $l1);
$l16 = ($l11 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l10 + 4120)) === 1))) { goto B64; }
if (((($l3 & 255) === 0))) { goto B46; }
if (((namespace\__loadI328U((($l16 + 1368) & 0xFFFFFFFF))))) { goto B46; }
if ((((namespace\__loadI328U((($l16 + 1416) & 0xFFFFFFFF))) === 0))) { goto B46; }
$l11 = (namespace\__loadI32($l0 + 3224));
$l15 = (namespace\__loadI32($l0 + 3232));
$l17 = (($l11 < $l15)) ? $l11 : $l15;
$t18 = namespace\__loadI32($l0 + 2640);
$l1 = (((((($l11 * 920) & 0xFFFFFFFF)) + $t18) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32($l0 + 2648));
$l14 = (namespace\__loadF64($l10 + 4152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 <= $l15))) { goto B45; }
if ((($l11 >= $l3))) { goto B63; }
$l13 = (namespace\__loadF64((($l1 + 920) & 0xFFFFFFFF)));
if (((($l4 + $l14) < ($l13 + (-0.01))))) { goto B93; }
$l17 = $l11;
goto B45;
B93:
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t25 = namespace\__loadF64($l1);
$t26 = namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF));
$l4 = $l4 + (($t25 + $t26) - $l13);
$l1 = ($l1 + 4294966376) & 0xFFFFFFFF;
continue 1;
}
B64:
$l17 = (namespace\__loadI32($l10 + 4128));
$l4 = (namespace\__loadF64($l10 + 4136));
goto B45;
B63:
namespace\f48(1007760662, 68);
namespace\__trap();
B47:
namespace\f48(1007760662, 14);
namespace\__trap();
B46:
$l4 = $l14 - $l13;
$l18 = (($l15 * 920) & 0xFFFFFFFF);
$l19 = ($l15 + 128) & 0xFFFFFFFF;
$l20 = ($l0 + 1616) & 0xFFFFFFFF;
$l21 = ($l0 + 2320) & 0xFFFFFFFF;
$l22 = (($l15 + 1) & 0xFFFFFFFF);
$l23 = $l15;
$l1 = 4294849536;
$l14 = (namespace\__loadF64($l10 + 4152));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($l1)) { goto B134; }
$l17 = $l19;
goto B45;
B134:
$l24 = (namespace\__loadI64($l0 + 2648));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B44; }
$l17 = ($l15 + $l11) & 0xFFFFFFFF;
$l25 = (namespace\__loadI32($l0 + 2640));
$l3 = ((($l25 + $l18) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t34 = namespace\__loadF64((($l3 + 118576) & 0xFFFFFFFF));
$t35 = namespace\__loadF64((($l3 + 118616) & 0xFFFFFFFF));
$l13 = $t34 + $t35;
if (((($l4 + $l14) < ($l13 + (-0.01))))) { goto B45; }
if (((($l15 ^ $l11) === 4294967295))) { goto B43; }
$l26 = ((($l15 + $l11) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
if ((($l26 < 10000))) { goto B155; }
namespace\__storeI328($l0 + 3271, 1);
goto B45;
B155:
if (((($l22 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B162; }
$l24 = (namespace\__loadI64((($l3 + 118344) & 0xFFFFFFFF)));
namespace\__storeI64($l10 + 40, $l24);
namespace\__storeI64($l10 + 32, (namespace\__loadI64((($l3 + 118336) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 24, (namespace\__loadI64((($l3 + 118328) & 0xFFFFFFFF))));
if ((($l24 > 0))) { goto B173; }
if ((($l24 !== -5764607523034234880))) { goto B172; }
B173:
namespace\f73(($l10 + 24) & 0xFFFFFFFF);
$l25 = (namespace\__loadI32($l0 + 2640));
$l24 = (namespace\__loadI64($l10 + 40));
B172:
$t47 = namespace\__loadI328U($l0 + 3275);
$t48 = namespace\__loadF64($l25 + 864);
F590::run(($l10 + 3200) & 0xFFFFFFFF, $l21, $l20, $l26, ($l10 + 24) & 0xFFFFFFFF, $t47, $t48, 0);
if ((($l24 < 1))) { goto B188; }
namespace\f64(($l10 + 24) & 0xFFFFFFFF);
B188:
F591::run($l0, ($l10 + 3200) & 0xFFFFFFFF);
$t50 = namespace\__loadI64($l0 + 2648);
if ((!(($l22 ^ \PHP_INT_MIN) < ($t50 ^ \PHP_INT_MIN)))) { goto B42; }
$l25 = (namespace\__loadI32($l0 + 2640));
B162:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t53 = namespace\__loadF64((((((($l25 + $l18) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 119496) & 0xFFFFFFFF));
$l4 = ($l4 + $t53) - $l13;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
}
B45:
$t54 = namespace\__loadI64($l0 + 2648);
$l22 = $l17;
if ((!(($l22 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN)))) { goto B41; }
$l13 = (namespace\__loadF64($l10 + 4152));
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l1 + 816));
$l27 = (namespace\__loadF64($l1 + 856));
$l11 = 1;
if (((F169::run($l16)) & 1)) { goto B222; }
if (((namespace\__loadI328U($l16 + 3038)))) { goto B222; }
if ((((namespace\__loadF64($l16 + 2792)) < (0.999)))) { goto B222; }
if ((((namespace\__loadI64((($l16 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B222; }
$l11 = 1;
if (((F588::run($l16)) & 1)) { goto B222; }
$l11 = (int)(((namespace\__loadI328U($l16 + 3044)) !== 0));
B222:
$l3 = (namespace\__loadI328U($l10 + 4246));
$l15 = (F622::run($l3));
if (($l11)) { goto B246; }
if (($l15 & 1)) { goto B246; }
if ((((namespace\__loadI328U($l16 + 3084)) === 2))) { goto B246; }
if ((((namespace\__loadI32($l0 + 3236)) > 255))) { goto B246; }
if ((((namespace\__loadI64($l10 + 4184)) !== 0))) { goto B257; }
if (($l3 & 255)) { goto B246; }
B257:
$l13 = ($l4 + $l13) - $l14;
if (((((int)(($l13 >= (-0.5)))) === 0))) { goto B246; }
$t83 = namespace\__loadF64($l10 + 4168);
if (((((int)((($l13 + $t83) > ($l27 + (0.02))))) === 0))) { goto B246; }
namespace\__storeI64($l10 + 3176, (namespace\__loadI64($l0 + 2688)));
namespace\__storeI64($l10 + 3184, (namespace\__loadI64($l0 + 2696)));
$l23 = (namespace\__loadI64($l0 + 2704));
namespace\__storeI64($l10 + 3192, $l23);
$l3 = (namespace\__loadI32($l0 + 3224));
if ((($l23 > 0))) { goto B280; }
if ((($l23 !== -5764607523034234880))) { goto B279; }
B280:
namespace\f73(($l10 + 3176) & 0xFFFFFFFF);
B279:
$l1 = ($l0 + 1304) & 0xFFFFFFFF;
$l15 = 2294967296;
$l11 = (namespace\__loadI32($l10 + 4236));
if ((($l11 === 4294967295))) { goto B290; }
$t93 = namespace\__loadI64($l0 + 2624);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN)))) { goto B290; }
$l15 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2616)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B290:
$l14 = (namespace\__loadF64($l0 + 3168));
$l25 = (namespace\__loadI328U($l0 + 3272));
$l27 = (namespace\__loadF64($l0 + 3184));
$l28 = (namespace\__loadF64($l0 + 3176));
$l18 = (namespace\__loadI32($l0 + 3232));
$l29 = (namespace\__loadF64($l0 + 3160));
$l30 = (namespace\__loadF64($l0 + 3152));
$l26 = (namespace\__loadI328U($l0 + 3269));
$l16 = (namespace\__loadI328U($l0 + 3270));
$l31 = (namespace\__loadF64($l0 + 3144));
F544::run(($l10 + 48) & 0xFFFFFFFF, $l1, $l12);
namespace\__storeI328($l10 + 3084, 1);
$l1 = (F140::run($l1, ($l10 + 48) & 0xFFFFFFFF));
namespace\__storeI32($l0 + 3224, $l17);
namespace\__storeI32($l10 + 4228, $l1);
$t108 = namespace\__loadI64($l0 + 2648);
if ((!(($l22 ^ \PHP_INT_MIN) < ($t108 ^ \PHP_INT_MIN)))) { goto B40; }
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10, (namespace\__loadI64((($l1 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 8, (namespace\__loadI64((($l1 + 576) & 0xFFFFFFFF))));
$l23 = (namespace\__loadI64((($l1 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l10 + 16, $l23);
if ((($l23 > 0))) { goto B341; }
if ((($l23 !== -5764607523034234880))) { goto B340; }
B341:
namespace\f73($l10);
B340:
$l1 = ($l0 + 2688) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B350; }
namespace\f64($l1);
B350:
$l11 = ($l0 + 3152) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l10)));
$l4 = 0.0;
if ((($l13 < (0.0)))) { goto B364; }
$l4 = $l13;
if ((($l13 != (0.0)))) { goto B364; }
$l4 = 0.0;
B364:
namespace\__storeF64($l0 + 3144, $l4);
namespace\__storeI328($l0 + 3272, 0);
namespace\__storeI328($l0 + 3269, 1);
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI328($l0 + 3270, (int)(($l13 <= (0.5))));
$l11 = ((namespace\__loadI32($l0 + 3248)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B39; }
namespace\__storeI32($l0 + 3248, $l11);
$l11 = ((namespace\__loadI32($l0 + 3252)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B38; }
namespace\__storeI32($l0 + 3252, $l11);
$l11 = ((namespace\__loadI32($l0 + 3236)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B37; }
namespace\__storeI32($l0 + 3236, $l11);
F455::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
$l11 = (namespace\__loadI32($l0 + 3236));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B36; }
namespace\__storeI32($l0 + 3236, $l17);
$l11 = (namespace\__loadI32($l0 + 3252));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B35; }
namespace\__storeI32($l0 + 3252, $l17);
$l11 = (namespace\__loadI32($l0 + 3248));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B34; }
namespace\__storeI32($l0 + 3248, $l17);
F776::run($l0, $l22, $l15, $l7, $l8, $l9);
namespace\__storeI32($l0 + 3224, $l3);
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B414; }
namespace\f64($l1);
B414:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 3192)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 3184)));
namespace\__storeI64($l1, (namespace\__loadI64($l10 + 3176)));
namespace\__storeI328($l0 + 3270, $l16);
namespace\__storeF64($l0 + 3144, $l31);
namespace\__storeI328($l0 + 3269, $l26);
namespace\__storeI32($l0 + 3232, $l18);
namespace\__storeF64($l0 + 3160, $l29);
namespace\__storeF64($l0 + 3152, $l30);
namespace\__storeI328($l0 + 3272, $l25);
namespace\__storeF64($l0 + 3184, $l27);
namespace\__storeF64($l0 + 3176, $l28);
namespace\__storeF64($l0 + 3168, $l14);
goto B28;
B246:
$t140 = namespace\__loadF64((($l1 + 808) & 0xFFFFFFFF));
$l15 = ($l0 + 2616) & 0xFFFFFFFF;
F598::run(($l10 + 4144) & 0xFFFFFFFF, $l2 + $t140, $l4, ($l0 + 1896) & 0xFFFFFFFF, $l15);
F599::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l17);
$l1 = 2294967296;
$l11 = (namespace\__loadI32($l10 + 4236));
if ((($l11 === 4294967295))) { goto B443; }
$t143 = namespace\__loadI64($l0 + 2624);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t143 ^ \PHP_INT_MIN)))) { goto B443; }
$l1 = (namespace\__loadI32((((((namespace\__loadI32($l15)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B443:
$l23 = (namespace\__loadI64($l0 + 2648));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B33; }
$l11 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B461; }
namespace\__store24($l10 + 4248, 0, $l23, $l11);
F601::run(($l10 + 4248) & 0xFFFFFFFF, $l23, $l23, 2015521325);
$l11 = (namespace\__loadI32($l10 + 4248));
$l23 = (namespace\__loadI64($l10 + 4256));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l10 + 4264)), $l23, $l11);
B461:
namespace\f454(((($l11 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 4144) & 0xFFFFFFFF);
F776::run($l0, $l22, $l1, $l7, $l8, $l9);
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
$__bloodpdfEngineG0 = ($l10 + 4272) & 0xFFFFFFFF;
}
}
