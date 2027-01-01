<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1352 {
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
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l11 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI32($l0 + 3616));
if ((($l12 >= 256))) { goto B37; }
namespace\__storeI32($l0 + 3616, ($l12 + 1) & 0xFFFFFFFF);
$l12 = (namespace\__loadI32($l0 + 3620));
$l13 = ($l12 + 2) & 0xFFFFFFFF;
if ((($l13 < $l12))) { goto B69; }
namespace\__storeI32($l0 + 3620, $l13);
$t4 = namespace\__loadI64($l0 + 1624);
$l14 = $l3;
if ((!(($l14 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B68; }
$l12 = ($l0 + 1472) & 0xFFFFFFFF;
$l13 = ((namespace\__loadI32($l0 + 1616)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI328U($l13 + 26));
$t8 = ($l15 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { goto B82; } elseif ($t8 === 1) { goto B43; } else { goto B81; }
B82:
$l8 = (namespace\__loadI32($l13 + 20));
F536::run(($l11 + 272) & 0xFFFFFFFF, $l12, $l3);
$l16 = (namespace\__loadI64($l11 + 288));
namespace\__storeI64($l11 + 928, $l16);
namespace\__storeI64($l11 + 920, (namespace\__loadI64($l11 + 280)));
namespace\__storeI64($l11 + 912, (namespace\__loadI64($l11 + 272)));
F1196::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l4);
$t13 = namespace\__loadI64($l0 + 264);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B67; }
$t15 = namespace\__loadI32($l0 + 256);
F1185::run($l2, $l1, ($l11 + 912) & 0xFFFFFFFF, ($t15 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4, $l8, $l9, 0, 0, ($l11 + 320) & 0xFFFFFFFF, $l10);
if ((($l16 < 1))) { goto B43; }
namespace\f64(($l11 + 912) & 0xFFFFFFFF);
goto B43;
B81:
$l13 = (namespace\__loadI328U($l13 + 27));
F869::run(($l11 + 248) & 0xFFFFFFFF, $l12, $l3);
$l16 = (namespace\__loadI64($l11 + 264));
namespace\__storeI64($l11 + 872, $l16);
$l17 = (namespace\__loadI64($l11 + 256));
namespace\__storeI64($l11 + 864, $l17);
namespace\__storeI32($l11 + 860, (namespace\__loadI32($l11 + 252)));
$l18 = (namespace\__loadI32($l11 + 248));
namespace\__storeI32($l11 + 856, $l18);
if ((($l15 !== 1))) { goto B126; }
if (((((F1353::run(($l11 + 856) & 0xFFFFFFFF)) & 1) === 0))) { goto B125; }
B126:
if ((($l16 < 1))) { goto B43; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
goto B43;
B125:
$l15 = 0;
$t26 = namespace\__loadI64($l0 + 1424);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B139; }
$l15 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B139:
$l19 = (namespace\__loadI64($l0 + 264));
$l20 = $l15;
if ((!(($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B66; }
$l21 = (namespace\__loadI32($l0 + 256));
$l22 = ($l21 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l22 + 3035));
$t34 = ($l23 + 4294967277) & 0xFFFFFFFF;
if ($t34 === 0) { goto B153; } elseif ($t34 === 1) { goto B154; } else { goto B152; }
B154:
if ((($l16 < 1))) { goto B43; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
goto B43;
B153:
if ((($l16 < 1))) { goto B168; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B168:
F935::run(($l11 + 224) & 0xFFFFFFFF, $l12, $l3, $l9);
namespace\__storeI64($l11 + 928, (namespace\__loadI64($l11 + 240)));
namespace\__storeI64($l11 + 920, (namespace\__loadI64($l11 + 232)));
namespace\__storeI64($l11 + 912, (namespace\__loadI64($l11 + 224)));
$t40 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN)))) { goto B65; }
$t42 = namespace\__loadI32($l0 + 256);
$l22 = (F1354::run($l0, ($t42 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3));
F877::run(($l11 + 208) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 208)) === 0))) { goto B187; }
F1355::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 912) & 0xFFFFFFFF, $l10);
B187:
F1196::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 1624));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B195; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B195:
$l18 = (($l15 * 3128) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B205; }
$l14 = $l4;
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B64; }
$t52 = namespace\__loadI32($l0 + 1616);
$l13 = (($l4 * 28) & 0xFFFFFFFF);
$l9 = ($t52 + $l13) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 26)) !== 2))) { goto B214; }
$l9 = (namespace\__loadI32($l9 + 20));
F536::run(($l11 + 184) & 0xFFFFFFFF, $l12, $l4);
namespace\__storeI64($l11 + 1080, (namespace\__loadI64($l11 + 200)));
namespace\__storeI64($l11 + 1072, (namespace\__loadI64($l11 + 192)));
namespace\__storeI64($l11 + 1064, (namespace\__loadI64($l11 + 184)));
$t59 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t59 ^ \PHP_INT_MIN)))) { goto B63; }
$t61 = namespace\__loadI32($l0 + 256);
F1185::run($l2, $l1, ($l11 + 1064) & 0xFFFFFFFF, ($t61 + $l18) & 0xFFFFFFFF, $l15, $l9, ($l11 + 912) & 0xFFFFFFFF, 0, 0, ($l11 + 320) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 1080)) < 1))) { goto B213; }
namespace\f64(($l11 + 1064) & 0xFFFFFFFF);
goto B213;
B214:
F1352::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 912) & 0xFFFFFFFF, $l10);
B213:
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 1624));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { continue 1; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + $l13) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B205:
F878::run(($l11 + 168) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 168)) === 0))) { goto B257; }
F1355::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 912) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 928)) >= 1))) { goto B256; }
goto B255;
B257:
if ((((namespace\__loadI64($l11 + 928)) < 1))) { goto B255; }
B256:
namespace\f64(($l11 + 912) & 0xFFFFFFFF);
B255:
F1356::run($l0, $l22);
goto B43;
B152:
$l24 = ($l11 + 360) & 0xFFFFFFFF;
$t75 = ((namespace\__loadI328U($l22 + 3036)) + 4294967294) & 0xFFFFFFFF;
if ($t75 === 0) { goto B278; } elseif ($t75 === 1) { goto B279; } else { goto B277; }
B279:
if ((($l16 < 1))) { goto B284; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B284:
$l4 = 0;
$l16 = (namespace\__loadI64($l0 + 3232));
if ((($l16 === 0))) { goto B290; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 3224)) + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
B290:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l24, (namespace\__loadI64($l9)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI328($l11 + 320, 0);
$l16 = (namespace\__loadI64($l11 + 376));
if ((($l16 > 0))) { goto B307; }
if ((($l16 !== -5764607523034234880))) { goto B306; }
B307:
namespace\f73($l24);
B306:
namespace\__storeI32($l11 + 440, $l3);
namespace\__storeI32($l11 + 444, 0);
namespace\__storeI3216($l11 + 452, 0);
namespace\__storeI32($l11 + 384, 1097744);
namespace\__fill($__bloodpdfEngineM, ($l11 + 388) & 0xFFFFFFFF, 0, 52);
namespace\__storeI32($l11 + 448, $l4);
F550::run(($l0 + 3200) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF);
goto B43;
B278:
if ((($l16 < 1))) { goto B326; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B326:
$l4 = 0;
$l16 = (namespace\__loadI64($l0 + 3232));
if ((($l16 === 0))) { goto B332; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 3224)) + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
B332:
namespace\__storeI64($l24 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l24, (namespace\__loadI64($l9)));
namespace\__storeI64($l24 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI328($l11 + 320, 0);
$l16 = (namespace\__loadI64($l11 + 376));
if ((($l16 > 0))) { goto B349; }
if ((($l16 !== -5764607523034234880))) { goto B348; }
B349:
namespace\f73($l24);
B348:
namespace\__storeI32($l11 + 440, $l3);
namespace\__storeI32($l11 + 444, 0);
namespace\__storeI3216($l11 + 452, 0);
namespace\__storeI32($l11 + 384, 1097744);
namespace\__fill($__bloodpdfEngineM, ($l11 + 388) & 0xFFFFFFFF, 0, 52);
namespace\__storeI32($l11 + 448, $l4);
F550::run(($l0 + 3176) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF);
goto B43;
B277:
if ((((namespace\__loadI328U($l22 + 3115)) !== 1))) { goto B368; }
if (((namespace\__loadI328U($l0 + 3676)) & 1)) { goto B368; }
if ((($l16 < 1))) { goto B375; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B375:
F1357::run($l0, $l1, $l2, $l3, $l15, $l4, $l5, $l9, $l10);
goto B43;
B368:
$l25 = (namespace\__loadI64((($l22 + 2592) & 0xFFFFFFFF)));
$t104 = namespace\__loadI64((($l22 + 2584) & 0xFFFFFFFF));
if (((((($l25 < -6917529027641081856)) ? (((($l25 >> 56) & 255)) & 31) : $t104) === 0))) { goto B383; }
if (((namespace\__loadI328U($l0 + 3677)) & 1)) { goto B383; }
if ((($l16 < 1))) { goto B392; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B392:
$l10 = (F1358::run($l0, $l1, $l3, $l15, $l9));
$t110 = namespace\__loadI64($l0 + 264);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t110 ^ \PHP_INT_MIN)))) { goto B62; }
$l3 = ((namespace\__loadI32($l0 + 256)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t113 = namespace\__loadI32($l3 + 1952);
$t114 = namespace\__loadI64((($l3 + 1960) & 0xFFFFFFFF));
$t115 = namespace\__loadI3216U($l3 + 3012);
$t116 = namespace\__loadI328U($l3 + 3049);
$l4 = (F1172::run($l1, $t113, $t114, $t115, $t116, 100.0));
$l16 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l11 + 924, 0);
namespace\__storeI32($l11 + 920, 1097744);
namespace\__storeI328($l11 + 912, 0);
namespace\__storeI64($l11 + 932, 0);
namespace\__storeI32($l11 + 940, 0);
F1205::run(($l11 + 320) & 0xFFFFFFFF, $l3);
F1190::run($l2, ($l11 + 912) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $l4, 0.0, 0.0, 0.0, 0.0, $l9);
$l14 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B61; }
$l3 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B425; }
namespace\__store24($l11 + 880, 0, $l14, $l3);
F1181::run(($l11 + 880) & 0xFFFFFFFF, $l14, $l14, 3654861445);
$l3 = (namespace\__loadI32($l11 + 880));
$l14 = (namespace\__loadI64($l11 + 888));
namespace\__store24($l2, (namespace\__loadI64($l11 + 896)), $l14, $l3);
B425:
namespace\__storeI32((((($l3 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 340) & 0xFFFFFFFF), $l10);
goto B43;
B383:
$l22 = (namespace\__loadI328U((($l22 + 3087) & 0xFFFFFFFF)));
if ((($l22 === 0))) { goto B447; }
if ((($l16 < 1))) { goto B452; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l0 + 264));
$l21 = (namespace\__loadI32($l0 + 256));
B452:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B60; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B59; }
$l10 = (namespace\__loadI328U((((($l21 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3088) & 0xFFFFFFFF)));
$l4 = ($l21 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t135 = namespace\__loadI32($l4 + 1952);
$t136 = namespace\__loadI64((($l4 + 1960) & 0xFFFFFFFF));
$t137 = namespace\__loadI3216U($l4 + 3012);
$t138 = namespace\__loadI328U($l4 + 3049);
$l12 = (F1172::run($l1, $t135, $t136, $t137, $t138, 100.0));
$l1 = ($l11 + 928) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l9)));
$l16 = (namespace\__loadI64($l11 + 944));
if ((($l16 > 0))) { goto B482; }
if ((($l16 !== -5764607523034234880))) { goto B481; }
B482:
namespace\f73($l1);
B481:
namespace\__storeI64($l11 + 964, 0);
namespace\__storeI32($l11 + 960, 1097744);
namespace\__storeI32($l11 + 952, 4294967295);
namespace\__storeI328($l11 + 925, $l10);
namespace\__storeI328($l11 + 924, $l22);
namespace\__storeI32($l11 + 920, $l3);
namespace\__storeI328($l11 + 912, 9);
namespace\__storeI64($l11 + 972, 0);
namespace\__storeI32($l11 + 980, 0);
F1205::run(($l11 + 320) & 0xFFFFFFFF, $l4);
F1190::run($l2, ($l11 + 912) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $l12, 0.0, 0.0, 0.0, 0.0, $l9);
goto B43;
B447:
F935::run(($l11 + 144) & 0xFFFFFFFF, $l12, $l3, $l9);
namespace\__storeI64($l11 + 848, (namespace\__loadI64($l11 + 160)));
namespace\__storeI64($l11 + 840, (namespace\__loadI64($l11 + 152)));
namespace\__storeI64($l11 + 832, (namespace\__loadI64($l11 + 144)));
$l9 = (int)(($l16 < -6917529027641081856));
$l17 = namespace\__add64((($l9) ? (((($l16 >> 56) & 255)) & 31) : $l17), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B512; }
$l9 = ($l9) ? (($l11 + 856) & 0xFFFFFFFF) : $l18;
$t150 = ($l17 & 0xFFFFFFFF);
if ($t150 === 0) { goto B519; } elseif ($t150 === 1) { goto B518; } else { goto B519; }
B519:
if ((((namespace\__loadI3216U($l9)) !== 29282))) { goto B512; }
if ((($l16 < 1))) { goto B526; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B526:
$t154 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t154 ^ \PHP_INT_MIN)))) { goto B58; }
$t156 = namespace\__loadI32($l0 + 256);
F1359::run($l2, $l1, ($t156 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 1);
if ((((namespace\__loadI64($l11 + 848)) < 1))) { goto B536; }
namespace\f64(($l11 + 832) & 0xFFFFFFFF);
B536:
namespace\__storeI328($l10, 0);
goto B43;
B518:
if (((namespace\f21($l9, 1054162, 3)))) { goto B512; }
if ((($l16 < 1))) { goto B548; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B548:
$t162 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN)))) { goto B57; }
$t164 = namespace\__loadI32($l0 + 256);
F1359::run($l2, $l1, ($t164 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l11 + 848)) < 1))) { goto B43; }
namespace\f64(($l11 + 832) & 0xFFFFFFFF);
goto B43;
B512:
$l9 = (F1165::run(($l11 + 856) & 0xFFFFFFFF, $l13));
if ((($l16 < 1))) { goto B566; }
namespace\f64(($l11 + 856) & 0xFFFFFFFF);
B566:
if (($l9 & 1)) { goto B572; }
if ((($l23 > 9))) { goto B571; }
if ((((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 680) === 0))) { goto B571; }
B572:
namespace\__fill($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, 0, 112);
namespace\__zero24($l11 + 888);
namespace\__storeI64($l11 + 880, 0);
if (((((F548::run($l12, $l3, 1244232)) & 1) === 0))) { goto B586; }
F1224::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 832) & 0xFFFFFFFF, 0, 0.0);
$l26 = (namespace\__loadF64($l11 + 424));
goto B585;
B586:
F1360::run(($l11 + 320) & 0xFFFFFFFF, $l0, $l1, $l3, $l5, $l6, ($l11 + 832) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 424, -4616189618054758400);
$l26 = -1.0;
B585:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1096) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, 104);
$l9 = 0;
namespace\__fill($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, 0, 104);
$l23 = (namespace\__loadI32($l11 + 1184));
$l21 = ($l0 + 2000) & 0xFFFFFFFF;
F111::run(($l11 + 1064) & 0xFFFFFFFF, $l23, $l21);
$t176 = namespace\__loadI64($l0 + 1424);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t176 ^ \PHP_INT_MIN)))) { goto B606; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B606:
$t180 = namespace\__loadI64($l0 + 264);
if ((!(($l9 ^ \PHP_INT_MIN) < ($t180 ^ \PHP_INT_MIN)))) { goto B56; }
$l6 = (namespace\__loadF64($l11 + 1064));
$l27 = (namespace\__loadF64($l11 + 1120));
$l28 = (namespace\__loadF64($l11 + 1080));
$l29 = (namespace\__loadF64($l11 + 1072));
$l30 = (namespace\__loadF64($l11 + 1088));
$l31 = (namespace\__loadF64($l11 + 1112));
$l13 = (namespace\__loadI32($l0 + 256));
F1196::run(($l11 + 1032) & 0xFFFFFFFF, $l0, $l1, $l4);
$l4 = ($l13 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t189 = namespace\__loadI32($l4 + 1952);
$t190 = namespace\__loadI64((($l4 + 1960) & 0xFFFFFFFF));
$t191 = namespace\__loadI3216U($l4 + 3012);
$t192 = namespace\__loadI328U($l4 + 3049);
$t193 = namespace\__loadF64($l4 + 2960);
$l15 = (F1172::run($l1, $t189, $t190, $t191, $t192, $t193));
$l32 = (F1173::run($l1, $l15, $l4));
$l18 = 0;
if (((F548::run($l12, $l3, 1244352)) & 1)) { goto B644; }
$l14 = 0;
$l9 = 1097744;
$l13 = 0;
$l16 = 0;
goto B643;
B644:
F726::run(($l11 + 880) & 0xFFFFFFFF, $l12, $l3, 1246512);
if (((namespace\__loadI328U($l11 + 880)))) { goto B656; }
$l20 = 0;
$l16 = 4;
$l9 = 0;
$l13 = 1050532;
goto B655;
B656:
$l20 = (namespace\__loadI64($l11 + 904));
$l16 = (namespace\__loadI64($l11 + 896));
$l9 = (namespace\__loadI32($l11 + 892));
$l13 = (namespace\__loadI32($l11 + 888));
B655:
namespace\__storeI64($l11 + 992, $l16);
namespace\__storeI32($l11 + 988, $l9);
namespace\__storeI32($l11 + 984, $l13);
namespace\__storeI64($l11 + 1000, $l20);
F884::run(($l11 + 32) & 0xFFFFFFFF, ($l11 + 984) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l11 + 48));
$l14 = (namespace\__loadI64($l11 + 40));
$l13 = (namespace\__loadI32($l11 + 36));
$l9 = (namespace\__loadI32($l11 + 32));
if ((($l20 < 1))) { goto B643; }
namespace\f64(($l11 + 984) & 0xFFFFFFFF);
B643:
namespace\__storeI32($l11 + 1012, $l13);
namespace\__storeI32($l11 + 1008, $l9);
namespace\__storeI64($l11 + 1024, $l16);
namespace\__storeI64($l11 + 1016, $l14);
$l20 = (($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l14;
$l14 = (\is_int($v64 = $l20 + -5) ? $v64 : namespace\__add64($l20, -5));
if ((!((3 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B697; }
$l13 = 0;
goto B696;
B697:
$l13 = 0;
$t210 = ($l14 & 0xFFFFFFFF);
if ($t210 === 0) { goto B706; } elseif ($t210 === 1) { goto B696; } elseif ($t210 === 2) { goto B696; } elseif ($t210 === 3) { goto B707; } else { goto B706; }
B707:
$l13 = (int)(((namespace\__loadI64(((($l16 < -6917529027641081856)) ? (($l11 + 1008) & 0xFFFFFFFF) : $l9))) === 8678263220334848099));
goto B696;
B706:
$l18 = (($l16 < -6917529027641081856)) ? (($l11 + 1008) & 0xFFFFFFFF) : $l9;
if ((((namespace\f21($l18, 1054558, 5)) === 0))) { goto B716; }
$l13 = 0;
if (((namespace\f21($l18, 1059011, 5)))) { goto B715; }
B716:
$l13 = 1;
B715:
$l18 = (int)(((namespace\f21($l18, 1053571, 5)) === 0));
B696:
if (((((F548::run($l12, $l3, 1244352)) & 1) === 0))) { goto B55; }
if (($l13)) { goto B54; }
if (($l18)) { goto B736; }
$l22 = 1;
if ((($l20 !== 6))) { goto B740; }
$l22 = (int)(((namespace\f21((($l16 < -6917529027641081856)) ? (($l11 + 1008) & 0xFFFFFFFF) : $l9, 1055090, 6)) !== 0));
B740:
if ((($l16 >= 1))) { goto B45; }
goto B44;
B736:
$l22 = 0;
if ((($l16 < 1))) { goto B44; }
goto B45;
B571:
$t225 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t225 ^ \PHP_INT_MIN)))) { goto B53; }
$t227 = namespace\__loadI32($l0 + 256);
$l9 = (($l15 * 3128) & 0xFFFFFFFF);
$l33 = (F1354::run($l0, ($t227 + $l9) & 0xFFFFFFFF, $l3));
$l16 = (namespace\__loadI64($l0 + 264));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B52; }
$l25 = (namespace\__loadI64($l2 + 8));
$l34 = 0;
$l13 = (namespace\__loadI32($l0 + 256));
if (((((F155::run(($l13 + $l9) & 0xFFFFFFFF)) & 1) === 0))) { goto B769; }
$l34 = (F1361::run($l0, $l3, 0));
$l16 = (namespace\__loadI64($l0 + 264));
$l13 = (namespace\__loadI32($l0 + 256));
B769:
if ((!(($l20 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B51; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B50; }
$l18 = 1;
$l9 = ($l13 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l9 + 2808));
$l13 = ($l13 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l13 + 2808));
if ((($l26 > ($l27 + (0.01))))) { goto B787; }
$l18 = 1;
$l35 = (namespace\__loadF64($l9 + 2816));
$t244 = namespace\__loadI328U($l9 + 3050);
$t245 = namespace\__loadF64($l13 + 2816);
$t246 = ($t244) ? ($l26 * $l35) : $l35;
$l26 = $t245;
$t247 = namespace\__loadI328U($l13 + 3050);
if ((($t246 > ((($t247) ? ($l27 * $l26) : $l26) + (0.01))))) { goto B787; }
$l18 = 0;
B787:
$t249 = F135::run($l9, $l5);
$l36 = $l34 | $t249;
if (((($l36 & 1) === 0))) { goto B809; }
F1195::run(($l11 + 592) & 0xFFFFFFFF, $l0, $l1, $l2, $l15, $l4, $l5, ($l11 + 832) & 0xFFFFFFFF);
$l13 = 1;
$l37 = (namespace\__loadI32($l11 + 816));
goto B808;
B809:
if (($l18)) { goto B821; }
$l13 = 0;
goto B820;
B821:
$t253 = namespace\__loadI32($l9 + 1952);
$t254 = namespace\__loadI64((($l9 + 1960) & 0xFFFFFFFF));
$t255 = namespace\__loadI3216U($l9 + 3012);
$t256 = namespace\__loadI328U($l9 + 3049);
$t257 = namespace\__loadF64($l9 + 2960);
$l18 = (F1172::run($l1, $t253, $t254, $t255, $t256, $t257));
$t259 = namespace\__loadF64($l9 + 2808);
$l26 = (F117::run($l1, $l18, $t259));
$t261 = namespace\__loadF64($l9 + 2808);
$l27 = (F118::run($l1, $l18, $t261));
$l35 = (F1173::run($l1, $l18, $l9));
F1196::run(($l11 + 1064) & 0xFFFFFFFF, $l0, $l1, $l4);
namespace\__storeI64($l11 + 332, 0);
namespace\__storeI32($l11 + 328, 1097744);
$l13 = 0;
namespace\__storeI328($l11 + 320, 0);
namespace\__storeI64($l11 + 340, 0);
namespace\__storeI32($l11 + 348, 0);
F1205::run(($l11 + 912) & 0xFFFFFFFF, $l9);
F1362::run($l2, ($l11 + 320) & 0xFFFFFFFF, ($l11 + 912) & 0xFFFFFFFF, 4294967295, 4294967295, $l18, 0.0, $l26, -$l27, $l35, ($l11 + 1064) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF, 0, 0.0, 0.0);
B820:
B808:
namespace\__storeI328($l11 + 584, $l13);
if (((($l34 & 1) === 0))) { goto B854; }
namespace\f134(($l0 + 3224) & 0xFFFFFFFF, $l37);
B854:
$t265 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t265 ^ \PHP_INT_MIN)))) { goto B49; }
namespace\__storeI64($l11 + 1012, 0);
namespace\__storeI32($l11 + 1008, 1097744);
namespace\__storeI64($l11 + 1020, 0);
namespace\__storeI32($l11 + 1028, 0);
$l9 = ((namespace\__loadI32($l0 + 256)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l38 = (namespace\__loadI328U((($l9 + 3106) & 0xFFFFFFFF)));
if ((($l38 === 0))) { goto B866; }
$l22 = (namespace\__loadI328U($l9 + 3104));
$l21 = (namespace\__loadI328U($l9 + 3105));
$l13 = 1048916;
$l18 = 1048912;
$l16 = 3;
$t272 = ($l38 + 4294967295) & 0xFFFFFFFF;
if ($t272 === 0) { goto B882; } elseif ($t272 === 1) { goto B885; } elseif ($t272 === 2) { goto B884; } elseif ($t272 === 3) { goto B883; } elseif ($t272 === 4) { goto B880; } else { goto B882; }
B885:
$l13 = ($l21 & 1) ? 1048916 : (($l22 & 255) ? 1048920 : 1048947);
goto B880;
B884:
$l13 = ($l22 & 255) ? 1048865 : 1048879;
goto B881;
B883:
$l13 = $l22 & 255;
$l13 = ($l21 & 1) ? (($l13) ? 1048855 : 1048869) : (($l13) ? 1048862 : 1048876);
$l18 = 1048909;
$l16 = 6;
goto B880;
B882:
$l13 = ($l22 & 255) ? 1048894 : 1048905;
B881:
$l18 = 1048886;
B880:
namespace\__store24($l11 + 984, 0, $l16, $l13);
F1363::run($l2, $l1, $l9, ($l11 + 984) & 0xFFFFFFFF);
namespace\__store24($l11 + 1008, 0, $l16, $l18);
B866:
F877::run(($l11 + 128) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 128)) === 0))) { goto B916; }
F1355::run($l0, $l1, $l2, $l3, $l15, 1, $l5, $l6, $l7, $l8, ($l11 + 832) & 0xFFFFFFFF, $l10);
B916:
F1196::run(($l11 + 1032) & 0xFFFFFFFF, $l0, $l1, $l4);
$t275 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t275 ^ \PHP_INT_MIN)))) { goto B48; }
$l13 = 1;
$l4 = ((namespace\__loadI32($l0 + 256)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l4 + 3058));
if ((($l23 !== 1))) { goto B927; }
$l13 = (int)(((namespace\__loadI328U((($l4 + 2568) & 0xFFFFFFFF))) !== 0));
$l22 = 1;
goto B47;
B927:
$l22 = (int)(($l23 === 4));
$t281 = $l23;
if ($t281 === 0) { goto B940; } elseif ($t281 === 1) { goto B47; } elseif ($t281 === 2) { goto B47; } elseif ($t281 === 3) { goto B47; } elseif ($t281 === 4) { goto B940; } else { goto B47; }
B940:
$l39 = 0;
$l9 = (namespace\__loadI328U((($l4 + 2568) & 0xFFFFFFFF)));
$l13 = (int)(($l9 !== 0));
if ((($l23 === 4))) { goto B47; }
if (($l9)) { goto B47; }
$l31 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
goto B46;
B69:
namespace\f45(1822462048, 19);
namespace\__trap();
B68:
namespace\f48(1827430722, 4);
namespace\__trap();
B67:
namespace\f48(1827430722, 34);
namespace\__trap();
B66:
namespace\f48(1827430722, 81);
namespace\__trap();
B65:
namespace\f48(1827430722, 119);
namespace\__trap();
B64:
namespace\f48(1827430722, 165);
namespace\__trap();
B63:
namespace\f48(1827430722, 186);
namespace\__trap();
B62:
namespace\f48(1827430722, 370);
namespace\__trap();
B61:
namespace\f48(1827430722, 402);
namespace\__trap();
B60:
namespace\f48(1827430722, 426);
namespace\__trap();
B59:
namespace\f48(1827430722, 435);
namespace\__trap();
B58:
namespace\f48(1827430722, 488);
namespace\__trap();
B57:
namespace\f48(1827430722, 511);
namespace\__trap();
B56:
namespace\f48(1353416569, 55);
namespace\__trap();
B55:
$l22 = 0;
if ((($l16 >= 1))) { goto B45; }
goto B44;
B54:
$l22 = 0;
if ((($l16 >= 1))) { goto B45; }
goto B44;
B53:
namespace\f48(1827430722, 565);
namespace\__trap();
B52:
namespace\f48(1827430722, 578);
namespace\__trap();
B51:
namespace\f48(1827430722, 591);
namespace\__trap();
B50:
namespace\f48(1827430722, 599);
namespace\__trap();
B49:
namespace\f48(1827430722, 711);
namespace\__trap();
B48:
namespace\f48(1827430722, 782);
namespace\__trap();
B47:
$t287 = namespace\__loadI32($l4 + 1952);
$t288 = namespace\__loadI64((($l4 + 1960) & 0xFFFFFFFF));
$t289 = namespace\__loadI3216U($l4 + 3012);
$t290 = namespace\__loadI328U($l4 + 3049);
$t291 = namespace\__loadF64($l4 + 2960);
$l9 = (F1172::run($l1, $t287, $t288, $t289, $t290, $t291));
$t293 = namespace\__loadF64($l4 + 2808);
$l26 = (F117::run($l1, $l9, $t293));
$t295 = namespace\__loadF64($l4 + 2808);
$l35 = (F118::run($l1, $l9, $t295));
$l28 = -$l35;
$l18 = 0;
$l27 = (F1173::run($l1, $l9, $l4));
if ((($l9 < 14))) { goto B1044; }
$t299 = namespace\__loadI64($l1 + 32);
$l18 = (int)(namespace\__ltu64(((($l9 + 4294967282) & 0xFFFFFFFF)), $t299));
B1044:
F141::run(($l11 + 112) & 0xFFFFFFFF, $l18, $l27, $l26, $l28);
$l29 = (namespace\__loadF64($l11 + 120)) - $l35;
$t301 = namespace\__loadF64($l11 + 112);
$l30 = $l26 + $t301;
if (($l13)) { goto B1056; }
$l31 = 0.0;
goto B1055;
B1056:
$t303 = namespace\__loadF64($l11 + 1032);
$t304 = namespace\__loadF64($l11 + 1040);
$t305 = namespace\__loadF64($l11 + 1048);
$t306 = namespace\__loadF64($l11 + 1056);
$l31 = (F112::run($l23, ($l4 + 2552) & 0xFFFFFFFF, $l30, $l29, $l27, $t303, $t304, $t305, $t306));
B1055:
$l39 = $l22;
B46:
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 1624));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1072; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B1072:
$l40 = ($l11 + 820) & 0xFFFFFFFF;
$l32 = \abs($l31);
$l41 = (($l15 * 3128) & 0xFFFFFFFF);
$l24 = (int)(($l23 === 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 4294967295))) { goto B1096; }
$l19 = $l4;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B1095; }
$t314 = namespace\__loadI32($l0 + 1616);
$l42 = (($l4 * 28) & 0xFFFFFFFF);
$l9 = ($t314 + $l42) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l9 + 26)) !== 2))) { goto B1102; }
$l9 = (namespace\__loadI32($l9 + 20));
F536::run(($l11 + 72) & 0xFFFFFFFF, $l12, $l4);
namespace\__storeI64($l11 + 576, (namespace\__loadI64($l11 + 88)));
namespace\__storeI64($l11 + 568, (namespace\__loadI64($l11 + 80)));
namespace\__storeI64($l11 + 560, (namespace\__loadI64($l11 + 72)));
$t321 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t321 ^ \PHP_INT_MIN)))) { goto B1094; }
$t323 = namespace\__loadI32($l0 + 256);
F1185::run($l2, $l1, ($l11 + 560) & 0xFFFFFFFF, ($t323 + $l41) & 0xFFFFFFFF, $l15, $l9, ($l11 + 832) & 0xFFFFFFFF, 0, 0, ($l11 + 1032) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 576)) < 1))) { goto B1088; }
namespace\f64(($l11 + 560) & 0xFFFFFFFF);
goto B1088;
B1102:
$l16 = (namespace\__loadI64($l2 + 8));
F1352::run($l0, $l1, $l2, $l4, $l15, $l5, $l6, $l7, $l8, ($l11 + 832) & 0xFFFFFFFF, $l10);
if ((($l39 === 0))) { goto B1132; }
$l14 = (namespace\__loadI64($l2 + 8));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l14;
$l4 = namespace\__mul32((($l16 & 0xFFFFFFFF)), 352);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l16))) { goto B1088; }
$l17 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1093; }
$l13 = (namespace\__loadI32($l2));
$l9 = ($l13 + $l4) & 0xFFFFFFFF;
$l18 = (namespace\__loadI328U((($l9 + 132) & 0xFFFFFFFF)));
$t334 = ($l18 + 4294967295) & 0xFFFFFFFF;
if ($t334 === 0) { goto B1147; } elseif ($t334 === 1) { goto B1148; } elseif ($t334 === 2) { goto B1148; } elseif ($t334 === 3) { goto B1147; } else { goto B1148; }
B1148:
$l22 = 0;
$l21 = (namespace\__loadI32((($l9 + 324) & 0xFFFFFFFF)));
if ((($l21 < 14))) { goto B1158; }
$t337 = namespace\__loadI64($l1 + 32);
$l22 = (int)(namespace\__ltu64(((($l21 + 4294967282) & 0xFFFFFFFF)), $t337));
B1158:
$l26 = (namespace\__loadF64((($l9 + 216) & 0xFFFFFFFF)));
$l27 = (namespace\__loadF64((($l9 + 200) & 0xFFFFFFFF)));
$l35 = (namespace\__loadF64((($l9 + 208) & 0xFFFFFFFF)));
F141::run(($l11 + 96) & 0xFFFFFFFF, $l22, $l26, $l27, $l35);
$t341 = namespace\__loadF64($l11 + 96);
$l27 = $l27 + $t341;
$l35 = (namespace\__loadF64($l11 + 104)) + $l35;
$l28 = (namespace\__loadF64((($l9 + 224) & 0xFFFFFFFF)));
$t344 = namespace\__loadF64((($l9 + 232) & 0xFFFFFFFF));
$t345 = namespace\__loadF64((($l9 + 240) & 0xFFFFFFFF));
$t346 = namespace\__loadF64((($l9 + 248) & 0xFFFFFFFF));
$t347 = namespace\__loadF64((($l9 + 256) & 0xFFFFFFFF));
$t348 = F112::run($l18, ($l9 + 72) & 0xFFFFFFFF, $l27, $l35, (($l28 > (0.0))) ? $l28 : $l26, $t344, $t345, $t346, $t347);
$t349 = namespace\__loadF64((($l9 + 304) & 0xFFFFFFFF));
$l26 = $t348 + ((($l24) ? ($l30 - $l27) : ($l35 - $l29)) + $t349);
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B1186; }
namespace\__store24($l11 + 880, 0, $l17, $l13);
F1181::run(($l11 + 880) & 0xFFFFFFFF, $l17, $l17, 3654861445);
$l13 = (namespace\__loadI32($l11 + 880));
$l17 = (namespace\__loadI64($l11 + 888));
namespace\__store24($l2, (namespace\__loadI64($l11 + 896)), $l17, $l13);
B1186:
namespace\__storeF64((((($l13 + $l4) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF), $l26);
namespace\__storeI328((((((namespace\__loadI32($l2)) + $l4) & 0xFFFFFFFF) + 132) & 0xFFFFFFFF), $l23);
namespace\__storeI64($l11 + 296, 0);
namespace\__storeI64($l11 + 304, 0);
namespace\__storeI328($l11 + 312, 0);
$l17 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1092; }
$l9 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B1217; }
namespace\__store24($l11 + 880, 0, $l17, $l9);
F1181::run(($l11 + 880) & 0xFFFFFFFF, $l17, $l17, 3654861445);
$l9 = (namespace\__loadI32($l11 + 880));
$l17 = (namespace\__loadI64($l11 + 888));
namespace\__store24($l2, (namespace\__loadI64($l11 + 896)), $l17, $l9);
B1217:
$l9 = ($l9 + $l4) & 0xFFFFFFFF;
$t364 = namespace\__loadI64($l11 + 312);
namespace\__storeI64((($l9 + 88) & 0xFFFFFFFF), $t364);
$t365 = namespace\__loadI64($l11 + 304);
namespace\__storeI64((($l9 + 80) & 0xFFFFFFFF), $t365);
$t366 = namespace\__loadI64($l11 + 296);
namespace\__storeI64((($l9 + 72) & 0xFFFFFFFF), $t366);
B1147:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l4 = ($l4 + 352) & 0xFFFFFFFF;
continue 1;
}
B1132:
if ((($l32 > (0.001)))) { goto B1089; }
goto B1088;
B1096:
F878::run(($l11 + 56) & 0xFFFFFFFF, $l0, $l3);
if ((((namespace\__loadI648U($l11 + 56)) === 0))) { goto B1256; }
F1355::run($l0, $l1, $l2, $l3, $l15, 0, $l5, $l6, $l7, $l8, ($l11 + 832) & 0xFFFFFFFF, $l10);
if ((((namespace\__loadI64($l11 + 848)) >= 1))) { goto B1255; }
goto B1254;
B1256:
if ((((namespace\__loadI64($l11 + 848)) < 1))) { goto B1254; }
B1255:
namespace\f64(($l11 + 832) & 0xFFFFFFFF);
B1254:
if ((($l38 === 0))) { goto B1272; }
$t375 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t375 ^ \PHP_INT_MIN)))) { goto B1091; }
$t377 = namespace\__loadI32($l0 + 256);
F1363::run($l2, $l1, ($t377 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l11 + 1008) & 0xFFFFFFFF);
B1272:
if (((($l36 & 1) === 0))) { goto B1281; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, ($l11 + 592) & 0xFFFFFFFF, 224);
namespace\__storeI32($l11 + 544, $l37);
namespace\__storeI64($l11 + 548, (namespace\__loadI64($l40)));
namespace\__storeI32($l11 + 556, (namespace\__loadI32($l40 + 8)));
F1197::run($l2, ($l11 + 320) & 0xFFFFFFFF);
namespace\f64(($l11 + 392) & 0xFFFFFFFF);
if (((($l34 & 1) === 0))) { goto B1281; }
$t382 = F1220::run(($l0 + 3224) & 0xFFFFFFFF);
B1281:
$t383 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t383 ^ \PHP_INT_MIN)))) { goto B1090; }
$t385 = namespace\__loadI32($l0 + 256);
F1364::run($l2, $l25, ($t385 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, $l7, $l8);
F1356::run($l0, $l33);
goto B43;
B1095:
namespace\f48(1827430722, 900);
namespace\__trap();
B1094:
namespace\f48(1827430722, 921);
namespace\__trap();
B1093:
namespace\f48(1827430722, 959);
namespace\__trap();
B1092:
namespace\f48(1827430722, 1057);
namespace\__trap();
B1091:
namespace\f48(1827430722, 1137);
namespace\__trap();
B1090:
namespace\f48(1827430722, 1168);
namespace\__trap();
B1089:
$l14 = (namespace\__loadI64($l2 + 8));
$l14 = ((($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l16 : $l14;
$l4 = ((namespace\__mul32((($l16 & 0xFFFFFFFF)), 352)) + 304) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l16))) { goto B1088; }
$l17 = (namespace\__loadI64($l2 + 8));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1085; }
$l9 = (namespace\__loadI32($l2));
$l13 = ($l9 + $l4) & 0xFFFFFFFF;
$t392 = ((namespace\__loadI328U((($l13 + 4294967124) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t392 === 0) { goto B1334; } elseif ($t392 === 1) { goto B1335; } elseif ($t392 === 2) { goto B1335; } elseif ($t392 === 3) { goto B1334; } else { goto B1335; }
B1335:
$t393 = namespace\__loadF64($l13);
$l26 = $l31 + $t393;
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B1345; }
namespace\__store24($l11 + 880, 0, $l17, $l9);
F1181::run(($l11 + 880) & 0xFFFFFFFF, $l17, $l17, 3654861445);
$l9 = (namespace\__loadI32($l11 + 880));
$l17 = (namespace\__loadI64($l11 + 888));
namespace\__store24($l2, (namespace\__loadI64($l11 + 896)), $l17, $l9);
B1345:
namespace\__storeF64((($l9 + $l4) & 0xFFFFFFFF), $l26);
B1334:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l4 = ($l4 + 352) & 0xFFFFFFFF;
continue 1;
}
B1088:
$l4 = 4294967295;
$l16 = (namespace\__loadI64($l0 + 1624));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { continue 1; }
$l4 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + $l42) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B1085:
namespace\f48(1827430722, 1075);
namespace\__trap();
B45:
namespace\f64(($l11 + 1008) & 0xFFFFFFFF);
B44:
$l35 = $l27 + $l6;
$l9 = 0;
if (((((F548::run($l12, $l3, 1244256)) & 1) === 0))) { goto B1389; }
$l9 = 1;
if (((F979::run($l12, $l3, 1244280)) & 1)) { goto B1389; }
$l9 = (int)(((F1365::run($l12, $l3, 1244472, 0)) > 1));
B1389:
$l27 = $l35 + $l28;
$l3 = (F919::run($l4));
if (((((int)(($l26 >= (0.0)))) === 0))) { goto B1404; }
$l26 = $l26 + $l6;
goto B1403;
B1404:
$l12 = (namespace\__loadI328U($l11 + 1198));
if ((($l12 === 6))) { goto B1416; }
$l24 = (namespace\__loadI328U($l4 + 3035));
if ((($l24 === 5))) { goto B1416; }
if (((($l9 | ((int)(($l24 !== 7)))) === 0))) { goto B1415; }
if (((((((int)(($l12 !== 2))) | $l3) & 1) === 0))) { goto B1414; }
if ((($l9 === 0))) { goto B1413; }
goto B1411;
B1416:
if (($l9)) { goto B1411; }
B1415:
$t418 = namespace\__loadI64($l0 + 3088);
$t419 = namespace\__loadI32($l0 + 256);
$l16 = (namespace\__loadI64($l0 + 264));
F1366::run($l11, ($l11 + 1096) & 0xFFFFFFFF, ($l0 + 1752) & 0xFFFFFFFF, $t418, (($l16 === 0)) ? 1299072 : $t419, $l16, 0);
$l26 = $l27;
if ((((namespace\__loadI64($l11)) !== 1))) { goto B1403; }
$t423 = namespace\__loadI64($l11 + 8);
$t424 = namespace\__loadF64($l11 + 1104);
$l26 = $l6 + ((\unpack('e', \pack('q', $t423))[1]) - $t424);
goto B1403;
B1414:
if (($l9)) { goto B1411; }
$t426 = namespace\__loadI64($l0 + 3088);
$t427 = namespace\__loadI32($l0 + 256);
$l16 = (namespace\__loadI64($l0 + 264));
F1367::run(($l11 + 16) & 0xFFFFFFFF, ($l11 + 1096) & 0xFFFFFFFF, $l21, ($l0 + 1752) & 0xFFFFFFFF, $t426, (($l16 === 0)) ? 1299072 : $t427, $l16, 0);
if ((((namespace\__loadI64($l11 + 16)) !== 1))) { goto B1457; }
$t431 = namespace\__loadI64($l11 + 24);
$t432 = namespace\__loadF64($l11 + 1104);
$l26 = $l6 + ((\unpack('e', \pack('q', $t431))[1]) - $t432);
goto B1403;
B1457:
$l26 = $l27;
if ((($l22 === 0))) { goto B1403; }
$t434 = namespace\__loadI64($l0 + 2136);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t434 ^ \PHP_INT_MIN)))) { goto B1412; }
$l3 = ((namespace\__loadI32($l0 + 2128)) + ((($l23 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l26 = (namespace\__loadF64($l3 + 64));
$l35 = (namespace\__loadF64($l3 + 32));
$l28 = (namespace\__loadF64($l4 + 2808));
$l26 = (F117::run($l1, $l15, (($l28 > (0.0))) ? $l28 : (10.0))) + ($l35 + ($l26 + $l6));
goto B1403;
B1413:
if ((((($l13 | ($l18 ^ 4294967295)) & 1) === 0))) { goto B1484; }
$l26 = ($l13) ? $l35 : $l27;
goto B1403;
B1484:
$l26 = 0.0;
$l6 = $l35 + (-4.5);
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1403; }
$l26 = $l6;
if ((($l6 != (0.0)))) { goto B1403; }
goto B1410;
B1412:
namespace\f48(1353416569, 247);
namespace\__trap();
B1411:
$l26 = 0.0;
$l6 = $l35 + (-2.25);
if (((((int)(($l6 >= (0.0)))) === 0))) { goto B1403; }
$l26 = $l6;
if ((($l6 != (0.0)))) { goto B1403; }
B1410:
$l26 = 0.0;
B1403:
$l16 = (namespace\__loadI64($l2 + 8));
F1205::run(($l11 + 912) & 0xFFFFFFFF, $l4);
F1368::run($l2, ($l11 + 1096) & 0xFFFFFFFF, $l26, ($l11 + 912) & 0xFFFFFFFF, $l15, ($l31 + $l30) + $l29, $l27, $l32, ($l11 + 1032) & 0xFFFFFFFF, ($l11 + 832) & 0xFFFFFFFF);
F1364::run($l2, $l16, $l4, $l5, $l7, $l8);
if ((((namespace\__loadI64($l11 + 848)) < 1))) { goto B1517; }
namespace\f64(($l11 + 832) & 0xFFFFFFFF);
B1517:
namespace\__storeI328($l10, 0);
B43:
$l3 = (namespace\__loadI32($l0 + 3620));
$l4 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ((($l4 > $l3))) { goto B36; }
namespace\__storeI32($l0 + 3620, $l4);
$l3 = (namespace\__loadI32($l0 + 3616));
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ((($l4 > $l3))) { goto B35; }
namespace\__storeI32($l0 + 3616, $l4);
B37:
$__bloodpdfEngineG0 = ($l11 + 1200) & 0xFFFFFFFF;
return;
B36:
namespace\f45(1822462048, 38);
namespace\__trap();
B35:
namespace\f45(1822462048, 45);
namespace\__trap();
}
}
