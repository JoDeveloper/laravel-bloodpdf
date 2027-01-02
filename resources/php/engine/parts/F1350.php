<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1350 {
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0;
$l11 = ($__bloodpdfEngineG0 - 1216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI32($l0 + 4948));
if ((($l12 >= 256))) { goto B41; }
namespace\__storeI32($l0 + 4948, ($l12 + 1) & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l0 + 4952));
$l13 = ($l12 + 2) & 0xFFFFFFFF;
if ((($l13 < $l12))) { goto B73; }
namespace\__storeI32($l0 + 4952, $l13);
$t4 = namespace\__loadI64($l0 + 2648);
$l14 = $l3;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B72; }
$l12 = ($l0 + 2496) & 0xFFFFFFFF;
$l13 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U($l13 + 26));
$t8 = ($l15 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { goto B86; } elseif ($t8 === 1) { goto B47; } else { goto B85; }
B86:
$l8 = (namespace\__loadI32($l13 + 20));
F526::run(($l11 + 280) & 0xFFFFFFFF, $l12, $l3);
$l16 = (namespace\__loadI64($l11 + 296));
namespace\__storeI64($l11 + 936, $l16);
namespace\__storeI64($l11 + 928, (namespace\__loadI64($l11 + 288)));
namespace\__storeI64($l11 + 920, (namespace\__loadI64($l11 + 280)));
F1263::run(($l11 + 576) & 0xFFFFFFFF, $l0, $l1, $l4);
$t13 = namespace\__loadI64($l0 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B71; }
$t15 = namespace\__loadI32($l0 + 728);
$t16 = namespace\__loadF64($l11 + 576);
$t17 = namespace\__loadF64($l11 + 584);
$t18 = namespace\__loadF64($l11 + 592);
$t19 = namespace\__loadF64($l11 + 600);
F1252::run($l2, $l1, ($l11 + 920) & 0xFFFFFFFF, ($t15 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4, $l8, $l9, 0, 0, $t16, $t17, $t18, $t19, $l10);
if ((($l16 < 1))) { goto B47; }
namespace\f64(($l11 + 920) & 0xFFFFFFFF);
goto B47;
B85:
$l13 = (namespace\__loadI328U($l13 + 27));
F906::run(($l11 + 256) & 0xFFFFFFFF, $l12, $l3);
$l16 = (namespace\__loadI64($l11 + 272));
namespace\__storeI64($l11 + 880, $l16);
$l17 = (namespace\__loadI64($l11 + 264));
namespace\__storeI64($l11 + 872, $l17);
namespace\__storeI32($l11 + 868, (namespace\__loadI32($l11 + 260)));
$l18 = (namespace\__loadI32($l11 + 256));
namespace\__storeI32($l11 + 864, $l18);
if ((($l15 !== 1))) { goto B134; }
if (((((F1351::run(($l11 + 864) & 0xFFFFFFFF)) & 1) === 0))) { goto B133; }
B134:
if ((($l16 < 1))) { goto B47; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
goto B47;
B133:
$l15 = 0;
$t30 = namespace\__loadI64($l0 + 2432);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t30 ^ \PHP_INT_MIN)))) { goto B147; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B147:
$l19 = (namespace\__loadI64($l0 + 736));
$l20 = $l15;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B70; }
$l21 = (namespace\__loadI32($l0 + 728));
$l22 = ($l21 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l22 + 3059));
$t38 = ($l23 + 4294967277) & 0xFFFFFFFF;
if ($t38 === 0) { goto B161; } elseif ($t38 === 1) { goto B162; } else { goto B160; }
B162:
if ((($l16 < 1))) { goto B47; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
goto B47;
B161:
if ((($l16 < 1))) { goto B176; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B176:
F972::run(($l11 + 232) & 0xFFFFFFFF, $l12, $l3, $l9);
namespace\__storeI64($l11 + 936, (namespace\__loadI64($l11 + 248)));
namespace\__storeI64($l11 + 928, (namespace\__loadI64($l11 + 240)));
namespace\__storeI64($l11 + 920, (namespace\__loadI64($l11 + 232)));
$t44 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t44 ^ \PHP_INT_MIN)))) { goto B69; }
$t46 = namespace\__loadI32($l0 + 728);
$l22 = (F1352::run($l0, ($t46 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3));
F916::run(($l11 + 216) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 216)) === 0))) { goto B195; }
F1353::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 920) & 0xFFFFFFFF, $l10);
B195:
F1263::run(($l11 + 576) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 2648));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B203; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B203:
$l24 = (namespace\__loadF64($l11 + 600));
$l25 = (namespace\__loadF64($l11 + 592));
$l26 = (namespace\__loadF64($l11 + 584));
$l27 = (namespace\__loadF64($l11 + 576));
$l18 = (($l15 * 3152) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B221; }
$l14 = $l4;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B68; }
$t60 = namespace\__loadI32($l0 + 2640);
$l13 = (($l4 * 28) & 0xFFFFFFFF);
$l9 = ($t60 + $l13) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 26)) !== 2))) { goto B230; }
$l9 = (namespace\__loadI32($l9 + 20));
F526::run(($l11 + 192) & 0xFFFFFFFF, $l12, $l4);
namespace\__storeI64($l11 + 1088, (namespace\__loadI64($l11 + 208)));
namespace\__storeI64($l11 + 1080, (namespace\__loadI64($l11 + 200)));
namespace\__storeI64($l11 + 1072, (namespace\__loadI64($l11 + 192)));
$t67 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t67 ^ \PHP_INT_MIN)))) { goto B67; }
$t69 = namespace\__loadI32($l0 + 728);
F1252::run($l2, $l1, ($l11 + 1072) & 0xFFFFFFFF, ($t69 + $l18) & 0xFFFFFFFF, $l15, $l9, ($l11 + 920) & 0xFFFFFFFF, 0, 0, $l27, $l26, $l25, $l24, $l10);
if ((((namespace\__loadI64($l11 + 1088)) < 1))) { goto B229; }
namespace\f64(($l11 + 1072) & 0xFFFFFFFF);
goto B229;
B230:
F1350::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 920) & 0xFFFFFFFF, $l10);
B229:
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 2648));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { continue 1; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l13) & 0xFFFFFFFF) + 8));
continue 1;
}
B221:
F917::run(($l11 + 176) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 176)) === 0))) { goto B273; }
F1353::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 920) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 936)) >= 1))) { goto B272; }
goto B271;
B273:
if ((((namespace\__loadI64($l11 + 936)) < 1))) { goto B271; }
B272:
namespace\f64(($l11 + 920) & 0xFFFFFFFF);
B271:
F1354::run($l0, $l22);
goto B47;
B160:
$l28 = ($l11 + 616) & 0xFFFFFFFF;
$t83 = ((namespace\__loadI328U($l22 + 3060)) + 4294967294) & 0xFFFFFFFF;
if ($t83 === 0) { goto B294; } elseif ($t83 === 1) { goto B295; } else { goto B293; }
B295:
if ((($l16 < 1))) { goto B300; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B300:
$l4 = 0;
$l16 = (namespace\__loadI64($l0 + 4504));
if ((($l16 === 0))) { goto B306; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 4496)) + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
B306:
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l28, (namespace\__loadI64($l9)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI328($l11 + 576, 0);
$l16 = (namespace\__loadI64($l11 + 632));
if ((($l16 > 0))) { goto B323; }
if ((($l16 !== -5764607523034234880))) { goto B322; }
B323:
namespace\f115($l28);
B322:
namespace\__storeI32($l11 + 696, $l3);
namespace\__storeI32($l11 + 700, 0);
namespace\__storeI3216($l11 + 708, 0);
namespace\__storeI32($l11 + 640, 1098293);
namespace\__fill($__bloodpdfEngineM, ($l11 + 644) & 0xFFFFFFFF, 0, 52);
namespace\__storeI32($l11 + 704, $l4);
F539::run(($l0 + 4472) & 0xFFFFFFFF, ($l11 + 576) & 0xFFFFFFFF);
goto B47;
B294:
if ((($l16 < 1))) { goto B342; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B342:
$l4 = 0;
$l16 = (namespace\__loadI64($l0 + 4504));
if ((($l16 === 0))) { goto B348; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 4496)) + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
B348:
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l28, (namespace\__loadI64($l9)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI328($l11 + 576, 0);
$l16 = (namespace\__loadI64($l11 + 632));
if ((($l16 > 0))) { goto B365; }
if ((($l16 !== -5764607523034234880))) { goto B364; }
B365:
namespace\f115($l28);
B364:
namespace\__storeI32($l11 + 696, $l3);
namespace\__storeI32($l11 + 700, 0);
namespace\__storeI3216($l11 + 708, 0);
namespace\__storeI32($l11 + 640, 1098293);
namespace\__fill($__bloodpdfEngineM, ($l11 + 644) & 0xFFFFFFFF, 0, 52);
namespace\__storeI32($l11 + 704, $l4);
F539::run(($l0 + 4448) & 0xFFFFFFFF, ($l11 + 576) & 0xFFFFFFFF);
goto B47;
B293:
if ((((namespace\__loadI328U($l22 + 3139)) !== 1))) { goto B384; }
if (((namespace\__loadI328U($l0 + 5009)) & 1)) { goto B384; }
if ((($l16 < 1))) { goto B391; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B391:
F1355::run($l0, $l1, $l2, $l3, $l15, $l4, $l5, $l9, $l10);
goto B47;
B384:
$l29 = (namespace\__loadI64((($l22 + 2616) & 0xFFFFFFFF)));
$t112 = namespace\__loadI64((($l22 + 2608) & 0xFFFFFFFF));
if (((((($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t112) === 0))) { goto B399; }
if (((namespace\__loadI328U($l0 + 5010)) & 1)) { goto B399; }
if ((($l16 < 1))) { goto B408; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B408:
$l10 = (F1356::run($l0, $l1, $l3, $l15, $l9));
$t118 = namespace\__loadI64($l0 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t118 ^ \PHP_INT_MIN)))) { goto B66; }
$l3 = ((namespace\__loadI32($l0 + 728)) + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t121 = namespace\__loadI32($l3 + 1976);
$t122 = namespace\__loadI64((($l3 + 1984) & 0xFFFFFFFF));
$t123 = namespace\__loadI3216U($l3 + 3036);
$t124 = namespace\__loadI328U($l3 + 3073);
$l4 = (F1239::run($l1, $t121, $t122, $t123, $t124, 100.0));
$l16 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l11 + 932, 0);
namespace\__storeI32($l11 + 928, 1098293);
namespace\__storeI328($l11 + 920, 0);
namespace\__storeI64($l11 + 940, 0);
namespace\__storeI32($l11 + 948, 0);
F1272::run(($l11 + 576) & 0xFFFFFFFF, $l3);
F1257::run($l2, ($l11 + 920) & 0xFFFFFFFF, ($l11 + 576) & 0xFFFFFFFF, $l4, 0.0, 0.0, 0.0, 0.0, $l9);
$l14 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B65; }
$l3 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B441; }
namespace\__store24($l11 + 888, 0, $l14, $l3);
F1248::run(($l11 + 888) & 0xFFFFFFFF, $l14, $l14, 3654861445);
$l3 = (namespace\__loadI32($l11 + 888));
$l14 = (namespace\__loadI64($l11 + 896));
namespace\__store24($l2, (namespace\__loadI64($l11 + 904)), $l14, $l3);
B441:
namespace\__storeI32((($l3 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 340, $l10);
goto B47;
B399:
$l22 = (namespace\__loadI328U($l22 + 3111));
if ((($l22 === 0))) { goto B463; }
if ((($l16 < 1))) { goto B468; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l0 + 736));
$l21 = (namespace\__loadI32($l0 + 728));
B468:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B64; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B63; }
$l10 = (namespace\__loadI328U((($l21 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3112));
$l4 = ($l21 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t143 = namespace\__loadI32($l4 + 1976);
$t144 = namespace\__loadI64((($l4 + 1984) & 0xFFFFFFFF));
$t145 = namespace\__loadI3216U($l4 + 3036);
$t146 = namespace\__loadI328U($l4 + 3073);
$l12 = (F1239::run($l1, $t143, $t144, $t145, $t146, 100.0));
$l1 = ($l11 + 936) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l9)));
$l16 = (namespace\__loadI64($l11 + 952));
if ((($l16 > 0))) { goto B498; }
if ((($l16 !== -5764607523034234880))) { goto B497; }
B498:
namespace\f115($l1);
B497:
namespace\__storeI64($l11 + 972, 0);
namespace\__storeI32($l11 + 968, 1098293);
namespace\__storeI32($l11 + 960, 4294967295);
namespace\__storeI328($l11 + 933, $l10);
namespace\__storeI328($l11 + 932, $l22);
namespace\__storeI32($l11 + 928, $l3);
namespace\__storeI328($l11 + 920, 9);
namespace\__storeI64($l11 + 980, 0);
namespace\__storeI32($l11 + 988, 0);
F1272::run(($l11 + 576) & 0xFFFFFFFF, $l4);
F1257::run($l2, ($l11 + 920) & 0xFFFFFFFF, ($l11 + 576) & 0xFFFFFFFF, $l12, 0.0, 0.0, 0.0, 0.0, $l9);
goto B47;
B463:
F972::run(($l11 + 152) & 0xFFFFFFFF, $l12, $l3, $l9);
namespace\__storeI64($l11 + 856, (namespace\__loadI64($l11 + 168)));
namespace\__storeI64($l11 + 848, (namespace\__loadI64($l11 + 160)));
namespace\__storeI64($l11 + 840, (namespace\__loadI64($l11 + 152)));
$l9 = (int)(($l16 < -6917529027641081856));
$l17 = namespace\__add64((($l9) ? (((($l16 >> 56) & 255)) & 31) : $l17), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B528; }
$l9 = ($l9) ? (($l11 + 864) & 0xFFFFFFFF) : $l18;
$t158 = ($l17 & 0xFFFFFFFF);
if ($t158 === 0) { goto B535; } elseif ($t158 === 1) { goto B534; } else { goto B535; }
B535:
if (((namespace\f21($l9, 1054290, 2)))) { goto B528; }
if ((($l16 < 1))) { goto B542; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B542:
$t162 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN)))) { goto B62; }
$t164 = namespace\__loadI32($l0 + 728);
F1357::run($l2, $l1, ($t164 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 840) & 0xFFFFFFFF, 1);
if ((((namespace\__loadI64($l11 + 856)) < 1))) { goto B552; }
namespace\f64(($l11 + 840) & 0xFFFFFFFF);
B552:
namespace\__storeI328($l10, 0);
goto B47;
B534:
if (((namespace\f21($l9, 1054279, 3)))) { goto B528; }
if ((($l16 < 1))) { goto B564; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B564:
$t170 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t170 ^ \PHP_INT_MIN)))) { goto B61; }
$t172 = namespace\__loadI32($l0 + 728);
F1357::run($l2, $l1, ($t172 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 840) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l11 + 856)) < 1))) { goto B47; }
namespace\f64(($l11 + 840) & 0xFFFFFFFF);
goto B47;
B528:
$l9 = (F1232::run(($l11 + 864) & 0xFFFFFFFF, $l13));
if ((($l16 < 1))) { goto B582; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B582:
if (($l9 & 1)) { goto B588; }
if ((($l23 > 9))) { goto B587; }
if ((((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 680) === 0))) { goto B587; }
B588:
namespace\__fill($__bloodpdfEngineM, ($l11 + 576) & 0xFFFFFFFF, 0, 120);
namespace\__zero24($l11 + 896);
namespace\__storeI64($l11 + 888, 0);
if (((((F536::run($l12, $l3, 1244792)) & 1) === 0))) { goto B602; }
F1291::run(($l11 + 576) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 840) & 0xFFFFFFFF, 0, 0.0);
$l24 = (namespace\__loadF64($l11 + 688));
goto B601;
B602:
F1358::run(($l11 + 576) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 840) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 688, -4616189618054758400);
$l24 = -1.0;
B601:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1104) & 0xFFFFFFFF, ($l11 + 576) & 0xFFFFFFFF, 112);
$l9 = 0;
namespace\__fill($__bloodpdfEngineM, ($l11 + 576) & 0xFFFFFFFF, 0, 112);
$l23 = (namespace\__loadI32($l11 + 1192));
$l21 = ($l0 + 3024) & 0xFFFFFFFF;
F537::run(($l11 + 1072) & 0xFFFFFFFF, $l23, $l21);
$t184 = namespace\__loadI64($l0 + 2432);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t184 ^ \PHP_INT_MIN)))) { goto B622; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B622:
$t188 = namespace\__loadI64($l0 + 736);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t188 ^ \PHP_INT_MIN)))) { goto B60; }
$l6 = (namespace\__loadF64($l11 + 1072));
$l25 = (namespace\__loadF64($l11 + 1128));
$l27 = (namespace\__loadF64($l11 + 1088));
$l30 = (namespace\__loadF64($l11 + 1080));
$l31 = (namespace\__loadF64($l11 + 1096));
$l32 = (namespace\__loadF64($l11 + 1120));
$l13 = (namespace\__loadI32($l0 + 728));
F1263::run(($l11 + 1040) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = ($l13 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t197 = namespace\__loadI32($l4 + 1976);
$t198 = namespace\__loadI64((($l4 + 1984) & 0xFFFFFFFF));
$t199 = namespace\__loadI3216U($l4 + 3036);
$t200 = namespace\__loadI328U($l4 + 3073);
$t201 = namespace\__loadF64($l4 + 2984);
$l15 = (F1239::run($l1, $t197, $t198, $t199, $t200, $t201));
$l33 = (F1240::run($l1, $l15, $l4));
$l18 = 0;
if (((F536::run($l12, $l3, 1244912)) & 1)) { goto B660; }
$l14 = 0;
$l9 = 1098293;
$l13 = 0;
$l16 = 0;
goto B659;
B660:
F285::run(($l11 + 888) & 0xFFFFFFFF, $l12, $l3, 1247072);
if (((namespace\__loadI328U($l11 + 888)))) { goto B672; }
$l20 = 0;
$l16 = 4;
$l9 = 0;
$l13 = 1050546;
goto B671;
B672:
$l20 = (namespace\__loadI64($l11 + 912));
$l16 = (namespace\__loadI64($l11 + 904));
$l9 = (namespace\__loadI32($l11 + 900));
$l13 = (namespace\__loadI32($l11 + 896));
B671:
namespace\__storeI64($l11 + 1000, $l16);
namespace\__storeI32($l11 + 996, $l9);
namespace\__storeI32($l11 + 992, $l13);
namespace\__storeI64($l11 + 1008, $l20);
F284::run(($l11 + 40) & 0xFFFFFFFF, ($l11 + 992) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l11 + 56));
$l14 = (namespace\__loadI64($l11 + 48));
$l13 = (namespace\__loadI32($l11 + 44));
$l9 = (namespace\__loadI32($l11 + 40));
if ((($l20 < 1))) { goto B659; }
namespace\f64(($l11 + 992) & 0xFFFFFFFF);
B659:
namespace\__storeI32($l11 + 1020, $l13);
namespace\__storeI32($l11 + 1016, $l9);
namespace\__storeI64($l11 + 1032, $l16);
namespace\__storeI64($l11 + 1024, $l14);
$l20 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l14;
$l14 = (\is_int($v64 = $l20 + -5) ? $v64 : namespace\__add64($l20, -5));
if ((!((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B713; }
$l13 = 0;
goto B712;
B713:
$l13 = 0;
$t218 = ($l14 & 0xFFFFFFFF);
if ($t218 === 0) { goto B722; } elseif ($t218 === 1) { goto B712; } elseif ($t218 === 2) { goto B712; } elseif ($t218 === 3) { goto B723; } else { goto B722; }
B723:
$l13 = (int)(((namespace\f21((($l16 < -6917529027641081856)) ? (($l11 + 1016) & 0xFFFFFFFF) : $l9, 1050228, 8)) === 0));
goto B712;
B722:
$l18 = (($l16 < -6917529027641081856)) ? (($l11 + 1016) & 0xFFFFFFFF) : $l9;
if ((((namespace\f21($l18, 1054693, 5)) === 0))) { goto B732; }
$l13 = 0;
if (((namespace\f21($l18, 1059314, 5)))) { goto B731; }
B732:
$l13 = 1;
B731:
$l18 = (int)(((namespace\f21($l18, 1053688, 5)) === 0));
B712:
if (((((F536::run($l12, $l3, 1244912)) & 1) === 0))) { goto B59; }
if (($l13)) { goto B58; }
if (($l18)) { goto B752; }
$l22 = 1;
if ((($l20 !== 6))) { goto B756; }
$l22 = (int)(((namespace\f21((($l16 < -6917529027641081856)) ? (($l11 + 1016) & 0xFFFFFFFF) : $l9, 1055235, 6)) !== 0));
B756:
if ((($l16 >= 1))) { goto B49; }
goto B48;
B752:
$l22 = 0;
if ((($l16 < 1))) { goto B48; }
goto B49;
B587:
$t233 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t233 ^ \PHP_INT_MIN)))) { goto B57; }
$t235 = namespace\__loadI32($l0 + 728);
$l9 = (($l15 * 3152) & 0xFFFFFFFF);
$l34 = (F1352::run($l0, ($t235 + $l9) & 0xFFFFFFFF, $l3));
$l16 = (namespace\__loadI64($l0 + 736));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B56; }
$l35 = (namespace\__loadI64($l2 + 8));
$l36 = 0;
$l13 = (namespace\__loadI32($l0 + 728));
if (((((F151::run(($l13 + $l9) & 0xFFFFFFFF)) & 1) === 0))) { goto B785; }
$l36 = (F1359::run($l0, $l3, 0));
$l16 = (namespace\__loadI64($l0 + 736));
$l13 = (namespace\__loadI32($l0 + 728));
B785:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B55; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B54; }
$l18 = 1;
$l9 = ($l13 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64($l9 + 2832));
$l13 = ($l13 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l25 = (namespace\__loadF64($l13 + 2832));
if ((($l24 > ($l25 + (0.01))))) { goto B803; }
$l18 = 1;
$l26 = (namespace\__loadF64($l9 + 2840));
$t252 = namespace\__loadI328U($l9 + 3074);
$t253 = namespace\__loadF64($l13 + 2840);
$t254 = ($t252) ? ($l24 * $l26) : $l26;
$l24 = $t253;
$t255 = namespace\__loadI328U($l13 + 3074);
if ((($t254 > ((($t255) ? ($l25 * $l24) : $l24) + (0.01))))) { goto B803; }
$l18 = 0;
B803:
$t257 = F129::run($l9, $l5);
$l37 = $l36 | $t257;
if (((($l37 & 1) === 0))) { goto B825; }
F1262::run(($l11 + 336) & 0xFFFFFFFF, $l0, $l1, $l2, $l15, $l4, $l5, ($l11 + 840) & 0xFFFFFFFF);
$l13 = 1;
$l38 = (namespace\__loadI32($l11 + 560));
goto B824;
B825:
if (($l18)) { goto B837; }
$l13 = 0;
goto B836;
B837:
$t261 = namespace\__loadI32($l9 + 1976);
$t262 = namespace\__loadI64((($l9 + 1984) & 0xFFFFFFFF));
$t263 = namespace\__loadI3216U($l9 + 3036);
$t264 = namespace\__loadI328U($l9 + 3073);
$t265 = namespace\__loadF64($l9 + 2984);
$l18 = (F1239::run($l1, $t261, $t262, $t263, $t264, $t265));
$t267 = namespace\__loadF64($l9 + 2832);
$l24 = (F110::run($l1, $l18, $t267));
$t269 = namespace\__loadF64($l9 + 2832);
$l25 = (F111::run($l1, $l18, $t269));
$l26 = (F1240::run($l1, $l18, $l9));
F1263::run(($l11 + 1072) & 0xFFFFFFFF, $l0, $l1, $l4);
namespace\__storeI64($l11 + 588, 0);
namespace\__storeI32($l11 + 584, 1098293);
$l13 = 0;
namespace\__storeI328($l11 + 576, 0);
namespace\__storeI64($l11 + 596, 0);
namespace\__storeI32($l11 + 604, 0);
F1272::run(($l11 + 920) & 0xFFFFFFFF, $l9);
$t272 = namespace\__loadF64($l11 + 1072);
$t273 = namespace\__loadF64($l11 + 1080);
$t274 = namespace\__loadF64($l11 + 1088);
$t275 = namespace\__loadF64($l11 + 1096);
F1360::run($l2, ($l11 + 576) & 0xFFFFFFFF, ($l11 + 920) & 0xFFFFFFFF, 4294967295, 4294967295, $l18, 0.0, $l24, -$l25, $l26, $t272, $t273, $t274, $t275, ($l11 + 840) & 0xFFFFFFFF, 0, 0.0, 0.0);
B836:
B824:
namespace\__storeI328($l11 + 328, $l13);
if (((($l36 & 1) === 0))) { goto B874; }
namespace\f128(($l0 + 4496) & 0xFFFFFFFF, $l38);
B874:
$t277 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t277 ^ \PHP_INT_MIN)))) { goto B53; }
namespace\__storeI64($l11 + 1020, 0);
namespace\__storeI32($l11 + 1016, 1098293);
namespace\__storeI64($l11 + 1028, 0);
namespace\__storeI32($l11 + 1036, 0);
$l9 = ((namespace\__loadI32($l0 + 728)) + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI328U($l9 + 3130));
if ((($l39 === 0))) { goto B886; }
$l22 = (namespace\__loadI328U($l9 + 3128));
$l21 = (namespace\__loadI328U($l9 + 3129));
$l13 = 1048916;
$l18 = 1048912;
$l16 = 3;
$t284 = ($l39 + 4294967295) & 0xFFFFFFFF;
if ($t284 === 0) { goto B902; } elseif ($t284 === 1) { goto B905; } elseif ($t284 === 2) { goto B904; } elseif ($t284 === 3) { goto B903; } elseif ($t284 === 4) { goto B900; } else { goto B902; }
B905:
$l13 = ($l21 & 1) ? 1048916 : (($l22 & 255) ? 1048920 : 1048947);
goto B900;
B904:
$l13 = ($l22 & 255) ? 1048865 : 1048879;
goto B901;
B903:
$l13 = $l22 & 255;
$l13 = ($l21 & 1) ? (($l13) ? 1048855 : 1048869) : (($l13) ? 1048862 : 1048876);
$l18 = 1048909;
$l16 = 6;
goto B900;
B902:
$l13 = ($l22 & 255) ? 1048894 : 1048905;
B901:
$l18 = 1048886;
B900:
namespace\__store24($l11 + 992, 0, $l16, $l13);
F1361::run($l2, $l1, $l9, ($l11 + 992) & 0xFFFFFFFF);
namespace\__store24($l11 + 1016, 0, $l16, $l18);
B886:
F916::run(($l11 + 136) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 136)) === 0))) { goto B936; }
F1353::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 840) & 0xFFFFFFFF, $l10);
B936:
F1263::run(($l11 + 1040) & 0xFFFFFFFF, $l0, $l1, $l4);
$t287 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t287 ^ \PHP_INT_MIN)))) { goto B52; }
$l13 = 1;
$l4 = ((namespace\__loadI32($l0 + 728)) + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI328U($l4 + 3082));
if ((($l21 !== 1))) { goto B947; }
$l13 = (int)(((namespace\__loadI328U((($l4 + 2592) & 0xFFFFFFFF))) !== 0));
$l18 = 1;
goto B51;
B947:
$l18 = (int)(($l21 === 4));
$t293 = $l21;
if ($t293 === 0) { goto B960; } elseif ($t293 === 1) { goto B51; } elseif ($t293 === 2) { goto B51; } elseif ($t293 === 3) { goto B51; } elseif ($t293 === 4) { goto B960; } else { goto B51; }
B960:
$l40 = 0;
$l9 = (namespace\__loadI328U((($l4 + 2592) & 0xFFFFFFFF)));
$l13 = (int)(($l9 !== 0));
if ((($l21 === 4))) { goto B51; }
if (($l9)) { goto B51; }
$l32 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
goto B50;
B73:
namespace\f45(1822462048, 19);
namespace\__trap();
B72:
namespace\f48(1827430722, 4);
namespace\__trap();
B71:
namespace\f48(1827430722, 34);
namespace\__trap();
B70:
namespace\f48(1827430722, 81);
namespace\__trap();
B69:
namespace\f48(1827430722, 119);
namespace\__trap();
B68:
namespace\f48(1827430722, 165);
namespace\__trap();
B67:
namespace\f48(1827430722, 186);
namespace\__trap();
B66:
namespace\f48(1827430722, 370);
namespace\__trap();
B65:
namespace\f48(1827430722, 402);
namespace\__trap();
B64:
namespace\f48(1827430722, 426);
namespace\__trap();
B63:
namespace\f48(1827430722, 435);
namespace\__trap();
B62:
namespace\f48(1827430722, 488);
namespace\__trap();
B61:
namespace\f48(1827430722, 511);
namespace\__trap();
B60:
namespace\f48(1353416569, 55);
namespace\__trap();
B59:
$l22 = 0;
if ((($l16 >= 1))) { goto B49; }
goto B48;
B58:
$l22 = 0;
if ((($l16 >= 1))) { goto B49; }
goto B48;
B57:
namespace\f48(1827430722, 565);
namespace\__trap();
B56:
namespace\f48(1827430722, 578);
namespace\__trap();
B55:
namespace\f48(1827430722, 591);
namespace\__trap();
B54:
namespace\f48(1827430722, 599);
namespace\__trap();
B53:
namespace\f48(1827430722, 711);
namespace\__trap();
B52:
namespace\f48(1827430722, 782);
namespace\__trap();
B51:
$t299 = namespace\__loadI32($l4 + 1976);
$t300 = namespace\__loadI64((($l4 + 1984) & 0xFFFFFFFF));
$t301 = namespace\__loadI3216U($l4 + 3036);
$t302 = namespace\__loadI328U($l4 + 3073);
$t303 = namespace\__loadF64($l4 + 2984);
$l9 = (F1239::run($l1, $t299, $t300, $t301, $t302, $t303));
$t305 = namespace\__loadF64($l4 + 2832);
$l24 = (F110::run($l1, $l9, $t305));
$t307 = namespace\__loadF64($l4 + 2832);
$l25 = (F111::run($l1, $l9, $t307));
$l26 = (F1240::run($l1, $l9, $l4));
$t310 = namespace\__loadI64($l1 + 32);
F135::run(($l11 + 120) & 0xFFFFFFFF, ((int)(($l9 > 13))) & ((int)(namespace\__ltu64(((($l9 + 4294967282) & 0xFFFFFFFF)), $t310))), $l26, $l24, -$l25);
$l30 = (namespace\__loadF64($l11 + 128)) - $l25;
$t312 = namespace\__loadF64($l11 + 120);
$l31 = $l24 + $t312;
if (($l13)) { goto B1069; }
$l32 = 0.0;
goto B1068;
B1069:
$t314 = namespace\__loadF64($l11 + 1040);
$t315 = namespace\__loadF64($l11 + 1048);
$t316 = namespace\__loadF64($l11 + 1056);
$t317 = namespace\__loadF64($l11 + 1064);
$l32 = (F136::run($l21, ($l4 + 2576) & 0xFFFFFFFF, $l31, $l30, $l26, $t314, $t315, $t316, $t317));
B1068:
$l40 = $l18;
B50:
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 2648));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1085; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4));
B1085:
$l41 = ($l11 + 564) & 0xFFFFFFFF;
$l42 = \abs($l32);
$l33 = (namespace\__loadF64($l11 + 1064));
$l43 = (namespace\__loadF64($l11 + 1056));
$l44 = (namespace\__loadF64($l11 + 1048));
$l45 = (namespace\__loadF64($l11 + 1040));
$l46 = (($l15 * 3152) & 0xFFFFFFFF);
$l23 = (int)(($l21 === 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B1117; }
$l19 = $l4;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1116; }
$t329 = namespace\__loadI32($l0 + 2640);
$l28 = (($l4 * 28) & 0xFFFFFFFF);
$l9 = ($t329 + $l28) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 26)) !== 2))) { goto B1123; }
$l9 = (namespace\__loadI32($l9 + 20));
F526::run(($l11 + 80) & 0xFFFFFFFF, $l12, $l4);
namespace\__storeI64($l11 + 832, (namespace\__loadI64($l11 + 96)));
namespace\__storeI64($l11 + 824, (namespace\__loadI64($l11 + 88)));
namespace\__storeI64($l11 + 816, (namespace\__loadI64($l11 + 80)));
$t336 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t336 ^ \PHP_INT_MIN)))) { goto B1115; }
$t338 = namespace\__loadI32($l0 + 728);
F1252::run($l2, $l1, ($l11 + 816) & 0xFFFFFFFF, ($t338 + $l46) & 0xFFFFFFFF, $l15, $l9, ($l11 + 840) & 0xFFFFFFFF, 0, 0, $l45, $l44, $l43, $l33, $l10);
if ((((namespace\__loadI64($l11 + 832)) < 1))) { goto B1109; }
namespace\f64(($l11 + 816) & 0xFFFFFFFF);
goto B1109;
B1123:
$l16 = (namespace\__loadI64($l2 + 8));
F1350::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 840) & 0xFFFFFFFF, $l10);
if ((($l40 === 0))) { goto B1153; }
$l14 = (namespace\__loadI64($l2 + 8));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l14;
$l4 = namespace\__mul32((($l16 & 0xFFFFFFFF)), 352);
$l29 = (namespace\__loadI64($l1 + 32));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l16))) { goto B1109; }
$l17 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1114; }
$l13 = (namespace\__loadI32($l2));
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$l18 = (namespace\__loadI328U((($l9 + 132) & 0xFFFFFFFF)));
$t350 = ($l18 + 4294967295) & 0xFFFFFFFF;
if ($t350 === 0) { goto B1170; } elseif ($t350 === 1) { goto B1171; } elseif ($t350 === 2) { goto B1171; } elseif ($t350 === 3) { goto B1170; } else { goto B1171; }
B1171:
$l22 = (namespace\__loadI32((($l9 + 324) & 0xFFFFFFFF)));
$l24 = (namespace\__loadF64((($l9 + 216) & 0xFFFFFFFF)));
$l25 = (namespace\__loadF64((($l9 + 200) & 0xFFFFFFFF)));
$l26 = (namespace\__loadF64((($l9 + 208) & 0xFFFFFFFF)));
F135::run(($l11 + 104) & 0xFFFFFFFF, ((int)(($l22 > 13))) & ((int)(namespace\__ltu64(((($l22 + 4294967282) & 0xFFFFFFFF)), $l29))), $l24, $l25, $l26);
$t355 = namespace\__loadF64($l11 + 104);
$l25 = $l25 + $t355;
$l26 = (namespace\__loadF64($l11 + 112)) + $l26;
$l27 = (namespace\__loadF64((($l9 + 224) & 0xFFFFFFFF)));
$t358 = namespace\__loadF64((($l9 + 232) & 0xFFFFFFFF));
$t359 = namespace\__loadF64((($l9 + 240) & 0xFFFFFFFF));
$t360 = namespace\__loadF64((($l9 + 248) & 0xFFFFFFFF));
$t361 = namespace\__loadF64((($l9 + 256) & 0xFFFFFFFF));
$t362 = F136::run($l18, ($l9 + 72) & 0xFFFFFFFF, $l25, $l26, (($l27 > (0.0))) ? $l27 : $l24, $t358, $t359, $t360, $t361);
$t363 = namespace\__loadF64((($l9 + 304) & 0xFFFFFFFF));
$l24 = $t362 + ((($l23) ? ($l31 - $l25) : ($l26 - $l30)) + $t363);
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B1202; }
namespace\__store24($l11 + 888, 0, $l17, $l13);
F1248::run(($l11 + 888) & 0xFFFFFFFF, $l17, $l17, 3654861445);
$l13 = (namespace\__loadI32($l11 + 888));
$l17 = (namespace\__loadI64($l11 + 896));
namespace\__store24($l2, (namespace\__loadI64($l11 + 904)), $l17, $l13);
B1202:
namespace\__storeF64((((($l13 + $l4) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF), $l24);
namespace\__storeI328((((((namespace\__loadI32($l2)) + $l4) & 0xFFFFFFFF) + 132) & 0xFFFFFFFF), $l21);
namespace\__storeI64($l11 + 304, 0);
namespace\__storeI64($l11 + 312, 0);
namespace\__storeI328($l11 + 320, 0);
$l17 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1113; }
$l9 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B1233; }
namespace\__store24($l11 + 888, 0, $l17, $l9);
F1248::run(($l11 + 888) & 0xFFFFFFFF, $l17, $l17, 3654861445);
$l9 = (namespace\__loadI32($l11 + 888));
$l17 = (namespace\__loadI64($l11 + 896));
namespace\__store24($l2, (namespace\__loadI64($l11 + 904)), $l17, $l9);
B1233:
$l9 = ($l9 + $l4) & 0xFFFFFFFF;
$t378 = namespace\__loadI64($l11 + 320);
namespace\__storeI64((($l9 + 88) & 0xFFFFFFFF), $t378);
$t379 = namespace\__loadI64($l11 + 312);
namespace\__storeI64((($l9 + 80) & 0xFFFFFFFF), $t379);
$t380 = namespace\__loadI64($l11 + 304);
namespace\__storeI64((($l9 + 72) & 0xFFFFFFFF), $t380);
B1170:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l4 = ($l4 + 352) & 0xFFFFFFFF;
continue 1;
}
B1153:
if ((($l42 > (0.001)))) { goto B1110; }
goto B1109;
B1117:
F917::run(($l11 + 64) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 64)) === 0))) { goto B1272; }
F1353::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 840) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 856)) >= 1))) { goto B1271; }
goto B1270;
B1272:
if ((((namespace\__loadI64($l11 + 856)) < 1))) { goto B1270; }
B1271:
namespace\f64(($l11 + 840) & 0xFFFFFFFF);
B1270:
if ((($l39 === 0))) { goto B1288; }
$t389 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t389 ^ \PHP_INT_MIN)))) { goto B1112; }
$t391 = namespace\__loadI32($l0 + 728);
F1361::run($l2, $l1, ($t391 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 1016) & 0xFFFFFFFF);
B1288:
if (((($l37 & 1) === 0))) { goto B1297; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 576) & 0xFFFFFFFF, ($l11 + 336) & 0xFFFFFFFF, 224);
namespace\__storeI32($l11 + 800, $l38);
namespace\__storeI64($l11 + 804, (namespace\__loadI64($l41)));
namespace\__storeI32($l11 + 812, (namespace\__loadI32($l41 + 8)));
F1264::run($l2, ($l11 + 576) & 0xFFFFFFFF);
namespace\f64(($l11 + 648) & 0xFFFFFFFF);
if (((($l36 & 1) === 0))) { goto B1297; }
$t396 = F1287::run(($l0 + 4496) & 0xFFFFFFFF);
B1297:
$t397 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t397 ^ \PHP_INT_MIN)))) { goto B1111; }
$t399 = namespace\__loadI32($l0 + 728);
F1362::run($l2, $l35, ($t399 + ((($l15 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, $l7, $l8);
F1354::run($l0, $l34);
goto B47;
B1116:
namespace\f48(1827430722, 900);
namespace\__trap();
B1115:
namespace\f48(1827430722, 921);
namespace\__trap();
B1114:
namespace\f48(1827430722, 959);
namespace\__trap();
B1113:
namespace\f48(1827430722, 1057);
namespace\__trap();
B1112:
namespace\f48(1827430722, 1137);
namespace\__trap();
B1111:
namespace\f48(1827430722, 1168);
namespace\__trap();
B1110:
$l14 = (namespace\__loadI64($l2 + 8));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l14;
$l4 = ((namespace\__mul32((($l16 & 0xFFFFFFFF)), 352)) + 304) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l16))) { goto B1109; }
$l17 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1106; }
$l9 = (namespace\__loadI32($l2));
$l13 = ($l9 + $l4) & 0xFFFFFFFF;
$t406 = ((namespace\__loadI328U((($l13 + 4294967124) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t406 === 0) { goto B1350; } elseif ($t406 === 1) { goto B1351; } elseif ($t406 === 2) { goto B1351; } elseif ($t406 === 3) { goto B1350; } else { goto B1351; }
B1351:
$t407 = namespace\__loadF64($l13);
$l24 = $l32 + $t407;
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B1361; }
namespace\__store24($l11 + 888, 0, $l17, $l9);
F1248::run(($l11 + 888) & 0xFFFFFFFF, $l17, $l17, 3654861445);
$l9 = (namespace\__loadI32($l11 + 888));
$l17 = (namespace\__loadI64($l11 + 896));
namespace\__store24($l2, (namespace\__loadI64($l11 + 904)), $l17, $l9);
B1361:
namespace\__storeF64((($l9 + $l4) & 0xFFFFFFFF), $l24);
B1350:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l4 = ($l4 + 352) & 0xFFFFFFFF;
continue 1;
}
B1109:
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 2648));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { continue 1; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l28) & 0xFFFFFFFF) + 8));
continue 1;
}
B1106:
namespace\f48(1827430722, 1075);
namespace\__trap();
B49:
namespace\f64(($l11 + 1016) & 0xFFFFFFFF);
B48:
$l26 = $l25 + $l6;
$l9 = 0;
if (((((F536::run($l12, $l3, 1244816)) & 1) === 0))) { goto B1405; }
$l9 = 1;
if (((F1019::run($l12, $l3, 1244840)) & 1)) { goto B1405; }
$l9 = (int)(((F1363::run($l12, $l3, 1245032, 0)) > 1));
B1405:
$l25 = $l26 + $l27;
$l3 = (F956::run($l4));
if (((((int)(($l24 >= (0.0)))) === 0))) { goto B1420; }
$l24 = $l24 + $l6;
goto B1419;
B1420:
$l12 = (namespace\__loadI328U($l11 + 1210));
if ((($l12 === 6))) { goto B1432; }
$l28 = (namespace\__loadI328U($l4 + 3059));
if ((($l28 === 5))) { goto B1432; }
if (((($l9 | ((int)(($l28 !== 7)))) === 0))) { goto B1431; }
if (((((((int)(($l12 !== 2))) | $l3) & 1) === 0))) { goto B1430; }
if ((($l9 === 0))) { goto B1429; }
goto B1427;
B1432:
if (($l9)) { goto B1427; }
B1431:
$t432 = namespace\__loadI64($l0 + 4360);
$t433 = namespace\__loadI32($l0 + 728);
$l16 = (namespace\__loadI64($l0 + 736));
F1364::run(($l11 + 8) & 0xFFFFFFFF, ($l11 + 1104) & 0xFFFFFFFF, ($l0 + 2776) & 0xFFFFFFFF, $t432, (($l16 === 0)) ? 1299584 : $t433, $l16, 0);
$l24 = $l25;
if ((((namespace\__loadI64($l11 + 8)) !== 1))) { goto B1419; }
$t437 = namespace\__loadI64($l11 + 16);
$t438 = namespace\__loadF64($l11 + 1112);
$l24 = $l6 + ((\unpack('e', \pack('q', $t437))[1]) - $t438);
goto B1419;
B1430:
if (($l9)) { goto B1427; }
$t440 = namespace\__loadI64($l0 + 4360);
$t441 = namespace\__loadI32($l0 + 728);
$l16 = (namespace\__loadI64($l0 + 736));
F1365::run(($l11 + 24) & 0xFFFFFFFF, ($l11 + 1104) & 0xFFFFFFFF, $l21, ($l0 + 2776) & 0xFFFFFFFF, $t440, (($l16 === 0)) ? 1299584 : $t441, $l16, 0);
if ((((namespace\__loadI64($l11 + 24)) !== 1))) { goto B1473; }
$t445 = namespace\__loadI64($l11 + 32);
$t446 = namespace\__loadF64($l11 + 1112);
$l24 = $l6 + ((\unpack('e', \pack('q', $t445))[1]) - $t446);
goto B1419;
B1473:
$l24 = $l25;
if ((($l22 === 0))) { goto B1419; }
$t448 = namespace\__loadI64($l0 + 3160);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t448 ^ \PHP_INT_MIN)))) { goto B1428; }
$l3 = ((namespace\__loadI32($l0 + 3152)) + ((($l23 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64($l3 + 64));
$l26 = (namespace\__loadF64($l3 + 32));
$l27 = (namespace\__loadF64($l4 + 2832));
$l24 = (F110::run($l1, $l15, (($l27 > (0.0))) ? $l27 : (10.0))) + ($l26 + ($l24 + $l6));
goto B1419;
B1429:
if ((((($l13 | ($l18 ^ 4294967295)) & 1) === 0))) { goto B1500; }
$l24 = ($l13) ? $l26 : $l25;
goto B1419;
B1500:
$l24 = 0.0;
$l6 = $l26 + (-4.5);
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1419; }
$l24 = $l6;
if ((($l6 != (0.0)))) { goto B1419; }
goto B1426;
B1428:
namespace\f48(1353416569, 247);
namespace\__trap();
B1427:
$l24 = 0.0;
$l6 = $l26 + (-2.25);
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1419; }
$l24 = $l6;
if ((($l6 != (0.0)))) { goto B1419; }
B1426:
$l24 = 0.0;
B1419:
$l16 = (namespace\__loadI64($l2 + 8));
F1272::run(($l11 + 920) & 0xFFFFFFFF, $l4);
$t461 = namespace\__loadF64($l11 + 1040);
$t462 = namespace\__loadF64($l11 + 1048);
$t463 = namespace\__loadF64($l11 + 1056);
$t464 = namespace\__loadF64($l11 + 1064);
F1366::run($l2, ($l11 + 1104) & 0xFFFFFFFF, $l24, ($l11 + 920) & 0xFFFFFFFF, $l15, ($l32 + $l31) + $l30, $l25, $l33, $t461, $t462, $t463, $t464, ($l11 + 840) & 0xFFFFFFFF);
F1362::run($l2, $l16, $l4, $l5, $l7, $l8);
if ((((namespace\__loadI64($l11 + 856)) < 1))) { goto B1537; }
namespace\f64(($l11 + 840) & 0xFFFFFFFF);
B1537:
namespace\__storeI328($l10, 0);
B47:
$l3 = (namespace\__loadI32($l0 + 4952));
$l4 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ((($l4 > $l3))) { goto B40; }
namespace\__storeI32($l0 + 4952, $l4);
$l3 = (namespace\__loadI32($l0 + 4948));
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ((($l4 > $l3))) { goto B39; }
namespace\__storeI32($l0 + 4948, $l4);
B41:
$__bloodpdfEngineG0 = ($l11 + 1216) & 0xFFFFFFFF;
return;
B40:
namespace\f45(1822462048, 38);
namespace\__trap();
B39:
namespace\f45(1822462048, 45);
namespace\__trap();
}
}
