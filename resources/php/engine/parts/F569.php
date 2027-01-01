<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F569 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l8 = ($__bloodpdfEngineG0 - 7376) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadI64($l0 + 2648);
$l9 = (namespace\__loadI32($l0 + 3208));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B28; }
$l10 = 0;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B26; }
$t5 = namespace\__loadI64($l0 + 1568);
$l11 = (namespace\__loadI32($l1 + 92));
if (((($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B27; }
namespace\f48(1980276892, 25);
namespace\__trap();
B28:
namespace\f48(1980276892, 1);
namespace\__trap();
B27:
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B26; }
$t12 = ((namespace\__loadI328U($l1 + 110)) + 4294967295) & 0xFFFFFFFF;
if ($t12 === 0) { goto B26; } elseif ($t12 === 1) { goto B53; } elseif ($t12 === 2) { goto B26; } else { goto B53; }
B53:
$l9 = ((namespace\__loadI32($l0 + 2640)) + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l9 + 824));
$l13 = (namespace\__loadF64($l0 + 3200));
$l10 = 0;
$l11 = (namespace\__loadI32($l1 + 100));
if ((($l11 === 4294967295))) { goto B66; }
$t18 = namespace\__loadI64($l0 + 2624);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B66; }
$l11 = ((namespace\__loadI32($l0 + 2616)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64((($l11 + 632) & 0xFFFFFFFF)));
$l13 = (($l14 > (0.5))) ? $l14 : $l13;
$l15 = (namespace\__loadI64((($l11 + 640) & 0xFFFFFFFF)));
$l16 = (int)((($l15 & 255) === 1));
$l17 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B65;
B66:
$l16 = 0;
$l17 = 0;
B65:
$l18 = $l12 - $l13;
if ((((\abs($l18)) <= (0.5)))) { goto B26; }
$l19 = (namespace\__loadF64($l9 + 832));
$l20 = ($l0 + 1304) & 0xFFFFFFFF;
$l21 = ($l0 + 2616) & 0xFFFFFFFF;
$l11 = ($l2 + 620) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l0 + 3258));
$l14 = 0.0;
$l13 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B100; }
$l14 = (namespace\__loadF64((($l11 + 4294967180) & 0xFFFFFFFF)));
if ((($l14 < (0.0)))) { goto B26; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l13 = $l13 + $l14;
$l14 = (namespace\__loadF64((($l11 + 4294967172) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI328U($l11));
$l11 = ($l11 + 624) & 0xFFFFFFFF;
continue 1;
}
B100:
if ((((namespace\__loadI328U($l4)) === 0))) { goto B119; }
$l14 = (namespace\__loadF64($l4 + 8));
if ((($l14 < (0.0)))) { goto B26; }
$l13 = $l13 + $l14;
$l9 = (namespace\__loadI328U($l4 + 24));
$l14 = (namespace\__loadF64($l4 + 16));
B119:
$l22 = 1.0;
$l13 = $l12 - $l13;
if ((($l13 < (1.0)))) { goto B134; }
if ((($l13 != $l13))) { goto B134; }
$l22 = $l13;
if ((($l13 != (1.0)))) { goto B134; }
$l22 = 1.0;
B134:
if ((($l16 === 0))) { goto B150; }
$l11 = (namespace\__loadI328U($l0 + 664));
namespace\__storeI328($l0 + 664, 0);
if ((($l11 === 0))) { goto B150; }
$l23 = ($l0 + 665) & 0xFFFFFFFF;
$l24 = ($l0 + 664) & 0xFFFFFFFF;
$l11 = ($l0 + 672) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 968) & 0xFFFFFFFF, $l11, 632);
namespace\__fill($__bloodpdfEngineM, ($l8 + 2232) & 0xFFFFFFFF, 0, 3672);
namespace\__copy($__bloodpdfEngineM, ($l8 + 5904) & 0xFFFFFFFF, $l20, 312);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 308);
namespace\__storeI64($l8 + 1536, 0);
namespace\__storeI64($l8 + 1544, 0);
namespace\__storeI64($l8 + 1552, 0);
namespace\__storeI64($l8 + 7336, (namespace\__loadI64($l0 + 1256)));
namespace\__storeI64($l8 + 7328, (namespace\__loadI64($l0 + 1248)));
namespace\__storeI64($l8 + 7320, (namespace\__loadI64($l0 + 1240)));
$l25 = ((($l8 + 968) & 0xFFFFFFFF) + 280) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
namespace\__copy($__bloodpdfEngineM, ($l8 + 6392) & 0xFFFFFFFF, ($l0 + 952) & 0xFFFFFFFF, 128);
$l26 = ($l8 + 1376) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l26, 0, 128);
namespace\__copy($__bloodpdfEngineM, ($l8 + 6520) & 0xFFFFFFFF, ($l0 + 1080) & 0xFFFFFFFF, 128);
namespace\__storeI64($l8 + 7344, 0);
namespace\__storeI328($l8 + 6216, 0);
namespace\__storeI64($l8 + 7352, 0);
namespace\__storeI64($l8 + 7360, 0);
$l13 = (namespace\__loadF64($l8 + 1232));
namespace\__fill($__bloodpdfEngineM, ($l8 + 6648) & 0xFFFFFFFF, 0, 665);
namespace\__storeF64($l8 + 7368, $l13 * (0.75));
F310::run(($l8 + 968) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l11, 280);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1984) & 0xFFFFFFFF, 0, 80);
namespace\__storeI64($l8 + 2072, 4194304);
namespace\__storeI64($l8 + 2064, 32);
$t47 = namespace\__loadF64($l8 + 1584);
$t48 = namespace\__loadF64($l8 + 1592);
F314::run(($l8 + 2232) & 0xFFFFFFFF, ($l8 + 1600) & 0xFFFFFFFF, ($l8 + 5904) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, $t47, $t48);
$l4 = ($l0 + 2144) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l4, 176);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 176);
$l2 = ($l8 + 4232) & 0xFFFFFFFF;
F440::run($l2);
namespace\__copy($__bloodpdfEngineM, $l2, ($l8 + 1600) & 0xFFFFFFFF, 176);
F441::run(($l8 + 1600) & 0xFFFFFFFF);
$l16 = ($l0 + 1896) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1984) & 0xFFFFFFFF, $l16, 248);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 1600) & 0xFFFFFFFF, 248);
$l27 = ($l8 + 3984) & 0xFFFFFFFF;
F442::run($l27);
namespace\__copy($__bloodpdfEngineM, $l27, ($l8 + 1984) & 0xFFFFFFFF, 248);
$l3 = (namespace\__loadI64($l21));
namespace\__storeI64($l21, 0);
$l15 = (namespace\__loadI64($l21 + 8));
namespace\__storeI64($l21 + 8, 0);
$l28 = (namespace\__loadI64($l21 + 16));
namespace\__storeI64($l21 + 16, 0);
namespace\__storeI64($l8 + 1960, $l3);
namespace\__storeI64($l8 + 1968, $l15);
namespace\__storeI64($l8 + 1976, $l28);
$t52 = namespace\__loadI32($l8 + 5312);
$t53 = namespace\__loadI64($l8 + 5320);
$t54 = namespace\__loadI64($l8 + 5328);
F331::run($t52, $t53, $t54);
namespace\__storeI64($l8 + 5328, (namespace\__loadI64($l8 + 1976)));
namespace\__storeI64($l8 + 5320, (namespace\__loadI64($l8 + 1968)));
namespace\__storeI64($l8 + 5312, (namespace\__loadI64($l8 + 1960)));
namespace\__storeI64($l8 + 5256, (namespace\__loadI64($l8 + 1504)));
namespace\__storeI64($l8 + 5264, (namespace\__loadI64($l8 + 1512)));
namespace\__storeI64($l8 + 5272, (namespace\__loadI64($l8 + 1520)));
namespace\__storeI64($l8 + 5280, (namespace\__loadI64($l8 + 1528)));
namespace\__storeI64($l8 + 1936, (namespace\__loadI64($l8 + 1560)));
namespace\__storeI64($l8 + 1944, (namespace\__loadI64($l8 + 1568)));
namespace\__storeI64($l8 + 1952, (namespace\__loadI64($l8 + 1576)));
namespace\__storeI64($l8 + 1560, 0);
namespace\__storeI64($l8 + 1576, 0);
namespace\__storeI64($l8 + 1568, 0);
$t65 = namespace\__loadI32($l8 + 5336);
$t66 = namespace\__loadI64($l8 + 5344);
$t67 = namespace\__loadI64($l8 + 5352);
F319::run($t65, $t66, $t67);
namespace\__storeI328($l8 + 5892, 1);
namespace\__storeI64($l8 + 5352, (namespace\__loadI64($l8 + 1952)));
namespace\__storeI64($l8 + 5344, (namespace\__loadI64($l8 + 1944)));
namespace\__storeI64($l8 + 5336, (namespace\__loadI64($l8 + 1936)));
$l0 = ($l8 + 5360) & 0xFFFFFFFF;
$l10 = ($l8 + 5336) & 0xFFFFFFFF;
$l29 = ($l8 + 1560) & 0xFFFFFFFF;
$l11 = ($l8 + 5312) & 0xFFFFFFFF;
$l30 = ($l8 + 1536) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B264; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l6, 96);
F504::run(($l8 + 1600) & 0xFFFFFFFF);
F621::run($l0, ($l8 + 1600) & 0xFFFFFFFF);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 96) & 0xFFFFFFFF;
continue 1;
}
B264:
F317::run(($l8 + 1984) & 0xFFFFFFFF, ($l8 + 2232) & 0xFFFFFFFF, $l5, $l17, $l22, $l19, 1244976, 0, 0.0);
$t72 = namespace\__loadI64($l8 + 4368);
$l6 = (namespace\__loadI32($l8 + 2072));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t72 ^ \PHP_INT_MIN)))) { goto B149; }
$l6 = ((namespace\__loadI32($l8 + 4360)) + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((($l9 & 1) === 0))) { goto B286; }
$t77 = namespace\__loadF64($l6 + 8);
$t78 = namespace\__loadF64($l8 + 2000);
$l13 = (($l14 + $l22) - $t77) - $t78;
goto B285;
B286:
$t79 = namespace\__loadF64($l6 + 24);
$l13 = $l14 + $t79;
B285:
$t80 = namespace\__loadF64($l8 + 1984);
$l13 = $l13 - $t80;
if (((((int)(((\abs($l13)) > (0.001)))) === 0))) { goto B297; }
F112::run(($l8 + 2232) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, $l13, 0.0);
B297:
$l3 = (F147::run(($l8 + 1984) & 0xFFFFFFFF, $l11));
$l7 = (namespace\__loadI64($l8 + 5320));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B148; }
$l6 = (namespace\__loadI32($l8 + 5312));
if ((((namespace\__loadI64($l8 + 5328)) !== 0))) { goto B312; }
namespace\__store24($l8 + 1600, 0, $l7, $l6);
namespace\f148(($l8 + 1600) & 0xFFFFFFFF, $l7, $l7, 1754555121);
namespace\__storeI32($l8 + 5316, 0);
namespace\__storeI64($l8 + 5328, (namespace\__loadI64($l8 + 1616)));
namespace\__storeI64($l8 + 5320, (namespace\__loadI64($l8 + 1608)));
$l6 = (namespace\__loadI32($l8 + 1600));
namespace\__storeI32($l8 + 5312, $l6);
B312:
$l9 = namespace\__mul32((($l3 & 0xFFFFFFFF)), 696);
$l6 = ($l6 + $l9) & 0xFFFFFFFF;
namespace\__storeI32((($l6 + 644) & 0xFFFFFFFF), $l17);
namespace\__storeI328((($l6 + 643) & 0xFFFFFFFF), 0);
namespace\__storeI3216((($l6 + 641) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l6 + 640) & 0xFFFFFFFF), 1);
namespace\__storeF64((((((namespace\__loadI32($l8 + 5312)) + $l9) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF), $l12);
$l6 = ($l8 + 5288) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 5304)) === 0))) { goto B339; }
namespace\f85((namespace\__loadI6432U($l8 + 5288)));
B339:
namespace\__zero24($l6);
$l6 = ($l8 + 2544) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 2544)) !== 1))) { goto B350; }
F496::run($l6);
B350:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 176);
$t97 = namespace\__loadI32($l8 + 3672);
$t98 = namespace\__loadI64($l8 + 3680);
$t99 = namespace\__loadI64($l8 + 3688);
F506::run($t97, $t98, $t99);
namespace\__zero24($l8 + 3672);
$t100 = namespace\__loadI32($l8 + 5360);
$t101 = namespace\__loadI64($l8 + 5368);
$t102 = namespace\__loadI64($l8 + 5376);
F315::run($t100, $t101, $t102);
namespace\__zero24($l0);
$t103 = namespace\__loadI32($l8 + 5384);
$t104 = namespace\__loadI64($l8 + 5392);
$t105 = namespace\__loadI64($l8 + 5400);
namespace\f153($t103, $t104, $t105);
namespace\__zero24($l8 + 5384);
$t106 = namespace\__loadI32($l8 + 5408);
$t107 = namespace\__loadI64($l8 + 5416);
$t108 = namespace\__loadI64($l8 + 5424);
F320::run($t106, $t107, $t108);
namespace\__zero24($l8 + 5408);
$t109 = namespace\__loadI32($l8 + 5432);
$t110 = namespace\__loadI64($l8 + 5440);
$t111 = namespace\__loadI64($l8 + 5448);
F320::run($t109, $t110, $t111);
namespace\__zero24($l8 + 5432);
$l0 = ($l8 + 5456) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 5472)) === 0))) { goto B393; }
namespace\f85((namespace\__loadI6432U($l8 + 5456)));
B393:
namespace\__zero24($l0);
$l0 = ($l8 + 5480) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 5496)) === 0))) { goto B404; }
namespace\f85((namespace\__loadI6432U($l8 + 5480)));
B404:
namespace\__zero24($l0);
$t118 = namespace\__loadI32($l8 + 5504);
$t119 = namespace\__loadI64($l8 + 5512);
$t120 = namespace\__loadI64($l8 + 5520);
F321::run($t118, $t119, $t120);
namespace\__zero24($l8 + 5504);
$t121 = namespace\__loadI32($l8 + 5528);
$t122 = namespace\__loadI64($l8 + 5536);
$t123 = namespace\__loadI64($l8 + 5544);
F322::run($t121, $t122, $t123);
namespace\__zero24($l8 + 5528);
$l0 = ($l8 + 5552) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 5568)) === 0))) { goto B429; }
namespace\f85((namespace\__loadI6432U($l8 + 5552)));
B429:
namespace\__zero24($l0);
$t127 = namespace\__loadI32($l8 + 5576);
$t128 = namespace\__loadI64($l8 + 5584);
$t129 = namespace\__loadI64($l8 + 5592);
namespace\f344($t127, $t128, $t129);
namespace\__zero24($l8 + 5576);
$t130 = namespace\__loadI32($l8 + 5600);
$t131 = namespace\__loadI64($l8 + 5608);
$t132 = namespace\__loadI64($l8 + 5616);
F323::run($t130, $t131, $t132);
namespace\__zero24($l8 + 5600);
$t133 = namespace\__loadI32($l8 + 5624);
$t134 = namespace\__loadI64($l8 + 5632);
$t135 = namespace\__loadI64($l8 + 5640);
F324::run($t133, $t134, $t135);
namespace\__zero24($l8 + 5624);
$l0 = ($l8 + 5648) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 5664)) === 0))) { goto B461; }
namespace\f85((namespace\__loadI6432U($l8 + 5648)));
B461:
namespace\__zero24($l0);
$t139 = namespace\__loadI32($l8 + 5672);
$t140 = namespace\__loadI64($l8 + 5680);
$t141 = namespace\__loadI64($l8 + 5688);
F325::run($t139, $t140, $t141);
namespace\__zero24($l8 + 5672);
$t142 = namespace\__loadI32($l8 + 5696);
$t143 = namespace\__loadI64($l8 + 5704);
$t144 = namespace\__loadI64($l8 + 5712);
F326::run($t142, $t143, $t144);
namespace\__zero24($l8 + 5696);
$t145 = namespace\__loadI32($l8 + 5720);
$t146 = namespace\__loadI64($l8 + 5728);
$t147 = namespace\__loadI64($l8 + 5736);
F327::run($t145, $t146, $t147);
namespace\__zero24($l8 + 5720);
$l0 = ($l8 + 3704) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l0, 280);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 280);
F337::run(($l8 + 968) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 968) & 0xFFFFFFFF, ($l8 + 1600) & 0xFFFFFFFF, 280);
$l3 = (namespace\__loadI64($l8 + 3648));
namespace\__storeI64($l8 + 3648, 0);
namespace\__storeI64($l8 + 1912, $l3);
$l3 = (namespace\__loadI64($l8 + 3656));
namespace\__storeI64($l8 + 3656, 0);
namespace\__storeI64($l8 + 1920, $l3);
$l3 = (namespace\__loadI64($l8 + 3664));
namespace\__storeI64($l8 + 3664, 0);
namespace\__storeI64($l8 + 1928, $l3);
if ((((namespace\__loadI64($l8 + 1552)) === 0))) { goto B509; }
namespace\f85((namespace\__loadI6432U($l8 + 1536)));
B509:
namespace\__storeI64($l30 + 16, (namespace\__loadI64($l8 + 1928)));
namespace\__storeI64($l30 + 8, (namespace\__loadI64($l8 + 1920)));
namespace\__storeI64($l30, (namespace\__loadI64($l8 + 1912)));
$l0 = ($l8 + 2720) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l0, 128);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 128);
namespace\f622($l25);
namespace\__copy($__bloodpdfEngineM, $l25, ($l8 + 1600) & 0xFFFFFFFF, 128);
$l0 = ($l8 + 2848) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l0, 128);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 128);
namespace\f622($l26);
namespace\__copy($__bloodpdfEngineM, $l26, ($l8 + 1600) & 0xFFFFFFFF, 128);
namespace\__storeI64($l29 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l29 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l29, (namespace\__loadI64($l10)));
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI64($l10 + 16, 0);
F319::run(0, 0, 0);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, ($l8 + 2232) & 0xFFFFFFFF, 312);
namespace\__fill($__bloodpdfEngineM, ($l8 + 2232) & 0xFFFFFFFF, 0, 312);
F438::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l8 + 1600) & 0xFFFFFFFF, 312);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l2, 176);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 176);
F440::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l8 + 1600) & 0xFFFFFFFF, 176);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1600) & 0xFFFFFFFF, $l27, 248);
namespace\__fill($__bloodpdfEngineM, $l27, 0, 248);
F442::run($l16);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 1600) & 0xFFFFFFFF, 248);
$l3 = (namespace\__loadI64($l11));
namespace\__storeI64($l11, 0);
$l7 = (namespace\__loadI64($l11 + 8));
namespace\__storeI64($l11 + 8, 0);
$l15 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 16, 0);
namespace\__storeI64($l8 + 1600, $l3);
namespace\__storeI64($l8 + 1608, $l7);
namespace\__storeI64($l8 + 1616, $l15);
$t163 = namespace\__loadI32($l21);
$t164 = namespace\__loadI64($l21 + 8);
$t165 = namespace\__loadI64($l21 + 16);
F331::run($t163, $t164, $t165);
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l8 + 1616)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l8 + 1608)));
namespace\__storeI64($l21, (namespace\__loadI64($l8 + 1600)));
namespace\__copy($__bloodpdfEngineM, ($l8 + 864) & 0xFFFFFFFF, ($l8 + 1984) & 0xFFFFFFFF, 104);
F339::run(($l8 + 2232) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ((($l8 + 121) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 968) & 0xFFFFFFFF, 632);
if ((((namespace\__loadI328U($l24)) === 1))) { goto B146; }
goto B145;
B150:
namespace\__storeI328($l1, 0);
namespace\__copy($__bloodpdfEngineM, ($l8 + 760) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F623::run(($l8 + 760) & 0xFFFFFFFF, $l18, $l20, $l21, 0);
$l3 = (F147::run(($l8 + 760) & 0xFFFFFFFF, $l21));
$l7 = (namespace\__loadI64($l0 + 2624));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B147; }
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B596; }
namespace\__store24($l8 + 2232, 0, $l7, $l11);
namespace\f148(($l8 + 2232) & 0xFFFFFFFF, $l7, $l7, 3960553785);
$l11 = (namespace\__loadI32($l8 + 2232));
$l7 = (namespace\__loadI64($l8 + 2240));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 2248)), $l7, $l11);
B596:
namespace\__storeF64((((($l11 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF), $l12);
namespace\__copy($__bloodpdfEngineM, ($l8 + 17) & 0xFFFFFFFF, ($l8 + 760) & 0xFFFFFFFF, 104);
$l10 = 1;
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, $l6, ($l8 + 10) & 0xFFFFFFFF, 111);
goto B26;
B149:
namespace\f48(877277560, 87);
namespace\__trap();
B148:
namespace\f48(877277560, 137);
namespace\__trap();
B147:
namespace\f48(1980276892, 241);
namespace\__trap();
B146:
F399::run($l24);
B145:
namespace\__storeI328($l24, 1);
namespace\__copy($__bloodpdfEngineM, $l23, ($l8 + 121) & 0xFFFFFFFF, 639);
namespace\__copy($__bloodpdfEngineM, ((($l8 + 2232) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 864) & 0xFFFFFFFF, 104);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B636; }
F571::run($l1);
B636:
$l10 = 1;
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l8 + 2232) & 0xFFFFFFFF, 111);
B26:
$__bloodpdfEngineG0 = ($l8 + 7376) & 0xFFFFFFFF;
return $l10;
}
}
