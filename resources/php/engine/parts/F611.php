<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F611 {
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
$l8 = ($__bloodpdfEngineG0 - 9424) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = namespace\__loadI64($l0 + 2648);
$l9 = (namespace\__loadI32($l0 + 3224));
if ((!(($l9 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B27; }
$l10 = 0;
if ((((namespace\__loadI328U($l1)) === 0))) { goto B25; }
$t5 = namespace\__loadI64($l0 + 1568);
$l11 = (namespace\__loadI32($l1 + 92));
if (((($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B26; }
namespace\f48(1980276892, 25);
namespace\__trap();
B27:
namespace\f48(1980276892, 1);
namespace\__trap();
B26:
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1560)) + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B25; }
$t12 = ((namespace\__loadI328U($l1 + 110)) + 4294967295) & 0xFFFFFFFF;
if ($t12 === 0) { goto B25; } elseif ($t12 === 1) { goto B52; } elseif ($t12 === 2) { goto B25; } else { goto B52; }
B52:
$l9 = ((namespace\__loadI32($l0 + 2640)) + ((($l9 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l9 + 824));
$l13 = (namespace\__loadF64($l0 + 3208));
$l10 = 0;
$l11 = (namespace\__loadI32($l1 + 100));
if ((($l11 === 4294967295))) { goto B65; }
$t18 = namespace\__loadI64($l0 + 2624);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B65; }
$l11 = ((namespace\__loadI32($l0 + 2616)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64((($l11 + 632) & 0xFFFFFFFF)));
$l13 = (($l14 > (0.5))) ? $l14 : $l13;
$l15 = (namespace\__loadI64((($l11 + 640) & 0xFFFFFFFF)));
$l16 = (int)((($l15 & 255) === 1));
$l17 = (((($l15 >> 32) & 4294967295)) & 0xFFFFFFFF);
goto B64;
B65:
$l16 = 0;
$l17 = 0;
B64:
$l18 = $l12 - $l13;
if ((((\abs($l18)) <= (0.5)))) { goto B25; }
$l19 = (namespace\__loadF64($l9 + 832));
$l20 = ($l0 + 1304) & 0xFFFFFFFF;
$l21 = ($l0 + 2616) & 0xFFFFFFFF;
$l11 = ($l2 + 620) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U($l0 + 3275));
$l14 = 0.0;
$l13 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B99; }
$l14 = (namespace\__loadF64((($l11 + 4294967180) & 0xFFFFFFFF)));
if ((($l14 < (0.0)))) { goto B25; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l13 = $l13 + $l14;
$l14 = (namespace\__loadF64((($l11 + 4294967172) & 0xFFFFFFFF)));
$l9 = (namespace\__loadI328U($l11));
$l11 = ($l11 + 624) & 0xFFFFFFFF;
continue 1;
}
B99:
if ((((namespace\__loadI328U($l4)) === 0))) { goto B118; }
$l14 = (namespace\__loadF64($l4 + 8));
if ((($l14 < (0.0)))) { goto B25; }
$l13 = $l13 + $l14;
$l9 = (namespace\__loadI328U($l4 + 24));
$l14 = (namespace\__loadF64($l4 + 16));
B118:
$l22 = 1.0;
$l13 = $l12 - $l13;
if ((($l13 < (1.0)))) { goto B133; }
if ((($l13 != $l13))) { goto B133; }
$l22 = $l13;
if ((($l13 != (1.0)))) { goto B133; }
$l22 = 1.0;
B133:
if ((($l16 === 0))) { goto B149; }
$l11 = (namespace\__loadI328U($l0 + 664));
namespace\__storeI328($l0 + 664, 0);
if ((($l11 === 0))) { goto B149; }
$l23 = ($l0 + 665) & 0xFFFFFFFF;
$l24 = ($l0 + 664) & 0xFFFFFFFF;
$l11 = ($l0 + 672) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 960) & 0xFFFFFFFF, $l11, 632);
namespace\__fill($__bloodpdfEngineM, ($l8 + 2224) & 0xFFFFFFFF, 0, 4704);
namespace\__copy($__bloodpdfEngineM, ($l8 + 7400) & 0xFFFFFFFF, $l20, 312);
namespace\__fill($__bloodpdfEngineM, $l20, 0, 308);
namespace\__storeI64($l8 + 1528, 0);
namespace\__storeI64($l8 + 1536, 0);
namespace\__storeI64($l8 + 1544, 0);
namespace\__storeI64($l8 + 9368, (namespace\__loadI64($l0 + 1256)));
namespace\__storeI64($l8 + 9360, (namespace\__loadI64($l0 + 1248)));
namespace\__storeI64($l8 + 9352, (namespace\__loadI64($l0 + 1240)));
$l25 = ((($l8 + 960) & 0xFFFFFFFF) + 280) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l25, 0, 128);
namespace\__copy($__bloodpdfEngineM, ($l8 + 8424) & 0xFFFFFFFF, ($l0 + 952) & 0xFFFFFFFF, 128);
$l26 = ($l8 + 1368) & 0xFFFFFFFF;
namespace\__fill($__bloodpdfEngineM, $l26, 0, 128);
namespace\__copy($__bloodpdfEngineM, ($l8 + 8552) & 0xFFFFFFFF, ($l0 + 1080) & 0xFFFFFFFF, 128);
namespace\__storeI328($l8 + 8248, 0);
namespace\__storeI328($l8 + 8000, 0);
namespace\__storeI328($l8 + 6928, 0);
namespace\__storeI64($l8 + 9376, 0);
namespace\__storeI328($l8 + 7712, 0);
namespace\__storeI64($l8 + 9384, 0);
namespace\__storeI64($l8 + 9392, 0);
$l13 = (namespace\__loadF64($l8 + 1224));
namespace\__fill($__bloodpdfEngineM, ($l8 + 8680) & 0xFFFFFFFF, 0, 665);
namespace\__storeI32($l8 + 9416, 0);
namespace\__storeI64($l8 + 9408, 4624971637328130867);
namespace\__storeF64($l8 + 9400, $l13 * (0.75));
F290::run(($l8 + 960) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l11, 280);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1976) & 0xFFFFFFFF, 0, 80);
namespace\__storeI64($l8 + 2064, 4194304);
namespace\__storeI64($l8 + 2056, 32);
$t47 = namespace\__loadF64($l8 + 1576);
$t48 = namespace\__loadF64($l8 + 1584);
F294::run(($l8 + 2224) & 0xFFFFFFFF, ($l8 + 1592) & 0xFFFFFFFF, ($l8 + 6928) & 0xFFFFFFFF, ($l8 + 1976) & 0xFFFFFFFF, $t47, $t48);
$l10 = ($l0 + 2144) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l10, 176);
namespace\__fill($__bloodpdfEngineM, $l10, 0, 176);
$l4 = ($l8 + 5248) & 0xFFFFFFFF;
F489::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l8 + 1592) & 0xFFFFFFFF, 176);
F490::run(($l8 + 1592) & 0xFFFFFFFF);
$l2 = ($l0 + 1896) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1976) & 0xFFFFFFFF, $l2, 248);
namespace\__copy($__bloodpdfEngineM, $l2, ($l8 + 1592) & 0xFFFFFFFF, 248);
$l16 = ($l8 + 5000) & 0xFFFFFFFF;
F491::run($l16);
namespace\__copy($__bloodpdfEngineM, $l16, ($l8 + 1976) & 0xFFFFFFFF, 248);
$l3 = (namespace\__loadI64($l21));
namespace\__storeI64($l21, 0);
$l15 = (namespace\__loadI64($l21 + 8));
namespace\__storeI64($l21 + 8, 0);
$l27 = (namespace\__loadI64($l21 + 16));
namespace\__storeI64($l21 + 16, 0);
namespace\__storeI64($l8 + 1952, $l3);
namespace\__storeI64($l8 + 1960, $l15);
namespace\__storeI64($l8 + 1968, $l27);
$t52 = namespace\__loadI32($l8 + 6328);
$t53 = namespace\__loadI64($l8 + 6336);
$t54 = namespace\__loadI64($l8 + 6344);
F312::run($t52, $t53, $t54);
namespace\__storeI64($l8 + 6344, (namespace\__loadI64($l8 + 1968)));
namespace\__storeI64($l8 + 6336, (namespace\__loadI64($l8 + 1960)));
namespace\__storeI64($l8 + 6328, (namespace\__loadI64($l8 + 1952)));
namespace\__storeI64($l8 + 6272, (namespace\__loadI64($l8 + 1496)));
namespace\__storeI64($l8 + 6280, (namespace\__loadI64($l8 + 1504)));
namespace\__storeI64($l8 + 6288, (namespace\__loadI64($l8 + 1512)));
namespace\__storeI64($l8 + 6296, (namespace\__loadI64($l8 + 1520)));
namespace\__storeI64($l8 + 1928, (namespace\__loadI64($l8 + 1552)));
namespace\__storeI64($l8 + 1936, (namespace\__loadI64($l8 + 1560)));
namespace\__storeI64($l8 + 1944, (namespace\__loadI64($l8 + 1568)));
namespace\__storeI64($l8 + 1552, 0);
namespace\__storeI64($l8 + 1568, 0);
namespace\__storeI64($l8 + 1560, 0);
$t65 = namespace\__loadI32($l8 + 6352);
$t66 = namespace\__loadI64($l8 + 6360);
$t67 = namespace\__loadI64($l8 + 6368);
F300::run($t65, $t66, $t67);
namespace\__storeI328($l8 + 6916, 1);
namespace\__storeI64($l8 + 6368, (namespace\__loadI64($l8 + 1944)));
namespace\__storeI64($l8 + 6360, (namespace\__loadI64($l8 + 1936)));
namespace\__storeI64($l8 + 6352, (namespace\__loadI64($l8 + 1928)));
$l3 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l11 = ($l8 + 6352) & 0xFFFFFFFF;
$l28 = ($l8 + 1552) & 0xFFFFFFFF;
$l0 = ($l8 + 6328) & 0xFFFFFFFF;
$l29 = ($l8 + 1528) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if ((($l3 === 0))) { goto B268; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l6, 96);
F404::run(($l8 + 1592) & 0xFFFFFFFF);
$l6 = ($l6 + 96) & 0xFFFFFFFF;
if (((F664::run(($l8 + 2224) & 0xFFFFFFFF, ($l8 + 1592) & 0xFFFFFFFF)) & 1)) { continue 1; }
break;
}
B268:
F298::run(($l8 + 1976) & 0xFFFFFFFF, ($l8 + 2224) & 0xFFFFFFFF, $l5, $l17, $l22, $l19, 1245680, 0, 0.0);
$t74 = namespace\__loadI64($l8 + 5384);
$l6 = (namespace\__loadI32($l8 + 2064));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t74 ^ \PHP_INT_MIN)))) { goto B148; }
$l6 = ((namespace\__loadI32($l8 + 5376)) + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((($l9 & 1) === 0))) { goto B292; }
$t79 = namespace\__loadF64($l6 + 8);
$t80 = namespace\__loadF64($l8 + 1992);
$l13 = (($l14 + $l22) - $t79) - $t80;
goto B291;
B292:
$t81 = namespace\__loadF64($l6 + 24);
$l13 = $l14 + $t81;
B291:
$t82 = namespace\__loadF64($l8 + 1976);
$l13 = $l13 - $t82;
if (((((int)(((\abs($l13)) > (0.001)))) === 0))) { goto B303; }
F113::run(($l8 + 2224) & 0xFFFFFFFF, ($l8 + 1976) & 0xFFFFFFFF, $l13, 0.0);
B303:
$l3 = (F148::run(($l8 + 1976) & 0xFFFFFFFF, $l0));
$l7 = (namespace\__loadI64($l8 + 6336));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B147; }
$l6 = (namespace\__loadI32($l8 + 6328));
if ((((namespace\__loadI64($l8 + 6344)) !== 0))) { goto B318; }
namespace\__store24($l8 + 1592, 0, $l7, $l6);
namespace\f149(($l8 + 1592) & 0xFFFFFFFF, $l7, $l7, 1754555121);
namespace\__storeI32($l8 + 6332, 0);
namespace\__storeI64($l8 + 6344, (namespace\__loadI64($l8 + 1608)));
namespace\__storeI64($l8 + 6336, (namespace\__loadI64($l8 + 1600)));
$l6 = (namespace\__loadI32($l8 + 1592));
namespace\__storeI32($l8 + 6328, $l6);
B318:
$l9 = namespace\__mul32((($l3 & 0xFFFFFFFF)), 696);
$l6 = ($l6 + $l9) & 0xFFFFFFFF;
namespace\__storeI32((($l6 + 644) & 0xFFFFFFFF), $l17);
namespace\__storeI328((($l6 + 643) & 0xFFFFFFFF), 0);
namespace\__storeI3216((($l6 + 641) & 0xFFFFFFFF), 0);
namespace\__storeI328((($l6 + 640) & 0xFFFFFFFF), 1);
namespace\__storeF64((((((namespace\__loadI32($l8 + 6328)) + $l9) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF), $l12);
$l6 = ($l8 + 6304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6320)) === 0))) { goto B345; }
namespace\f85((namespace\__loadI6432U($l8 + 6304)));
B345:
namespace\__zero24($l6);
$l6 = ($l8 + 3544) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 3544)) !== 1))) { goto B356; }
F395::run($l6);
B356:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 176);
$t99 = namespace\__loadI32($l8 + 4672);
$t100 = namespace\__loadI64($l8 + 4680);
$t101 = namespace\__loadI64($l8 + 4688);
F550::run($t99, $t100, $t101);
namespace\__zero24($l8 + 4672);
if ((((namespace\__loadI328U($l8 + 2224)) !== 1))) { goto B370; }
F541::run(($l8 + 2224) & 0xFFFFFFFF);
B370:
namespace\__fill($__bloodpdfEngineM, ($l8 + 2224) & 0xFFFFFFFF, 0, 472);
$l6 = ($l8 + 3296) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 3296)) !== 1))) { goto B378; }
F542::run($l6);
B378:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 248);
$l6 = ($l8 + 3008) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l8 + 3008)) !== 1))) { goto B386; }
F543::run($l6);
B386:
namespace\__fill($__bloodpdfEngineM, $l6, 0, 288);
$t108 = namespace\__loadI32($l8 + 6376);
$t109 = namespace\__loadI64($l8 + 6384);
$t110 = namespace\__loadI64($l8 + 6392);
F295::run($t108, $t109, $t110);
namespace\__zero24($l8 + 6376);
$t111 = namespace\__loadI32($l8 + 6400);
$t112 = namespace\__loadI64($l8 + 6408);
$t113 = namespace\__loadI64($l8 + 6416);
namespace\f154($t111, $t112, $t113);
namespace\__zero24($l8 + 6400);
$t114 = namespace\__loadI32($l8 + 6424);
$t115 = namespace\__loadI64($l8 + 6432);
$t116 = namespace\__loadI64($l8 + 6440);
F301::run($t114, $t115, $t116);
namespace\__zero24($l8 + 6424);
$t117 = namespace\__loadI32($l8 + 6448);
$t118 = namespace\__loadI64($l8 + 6456);
$t119 = namespace\__loadI64($l8 + 6464);
F301::run($t117, $t118, $t119);
namespace\__zero24($l8 + 6448);
$l6 = ($l8 + 6472) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6488)) === 0))) { goto B422; }
namespace\f85((namespace\__loadI6432U($l8 + 6472)));
B422:
namespace\__zero24($l6);
$l6 = ($l8 + 6496) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6512)) === 0))) { goto B433; }
namespace\f85((namespace\__loadI6432U($l8 + 6496)));
B433:
namespace\__zero24($l6);
$t126 = namespace\__loadI32($l8 + 6520);
$t127 = namespace\__loadI64($l8 + 6528);
$t128 = namespace\__loadI64($l8 + 6536);
F302::run($t126, $t127, $t128);
namespace\__zero24($l8 + 6520);
$t129 = namespace\__loadI32($l8 + 6544);
$t130 = namespace\__loadI64($l8 + 6552);
$t131 = namespace\__loadI64($l8 + 6560);
F303::run($t129, $t130, $t131);
namespace\__zero24($l8 + 6544);
$l6 = ($l8 + 6568) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6584)) === 0))) { goto B458; }
namespace\f85((namespace\__loadI6432U($l8 + 6568)));
B458:
namespace\__zero24($l6);
$t135 = namespace\__loadI32($l8 + 6592);
$t136 = namespace\__loadI64($l8 + 6600);
$t137 = namespace\__loadI64($l8 + 6608);
namespace\f325($t135, $t136, $t137);
namespace\__zero24($l8 + 6592);
$t138 = namespace\__loadI32($l8 + 6616);
$t139 = namespace\__loadI64($l8 + 6624);
$t140 = namespace\__loadI64($l8 + 6632);
F304::run($t138, $t139, $t140);
namespace\__zero24($l8 + 6616);
$t141 = namespace\__loadI32($l8 + 6640);
$t142 = namespace\__loadI64($l8 + 6648);
$t143 = namespace\__loadI64($l8 + 6656);
F305::run($t141, $t142, $t143);
namespace\__zero24($l8 + 6640);
$l6 = ($l8 + 6664) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l8 + 6680)) === 0))) { goto B490; }
namespace\f85((namespace\__loadI6432U($l8 + 6664)));
B490:
namespace\__zero24($l6);
$t147 = namespace\__loadI32($l8 + 6688);
$t148 = namespace\__loadI64($l8 + 6696);
$t149 = namespace\__loadI64($l8 + 6704);
F306::run($t147, $t148, $t149);
namespace\__zero24($l8 + 6688);
$t150 = namespace\__loadI32($l8 + 6712);
$t151 = namespace\__loadI64($l8 + 6720);
$t152 = namespace\__loadI64($l8 + 6728);
F307::run($t150, $t151, $t152);
namespace\__zero24($l8 + 6712);
$t153 = namespace\__loadI32($l8 + 6736);
$t154 = namespace\__loadI64($l8 + 6744);
$t155 = namespace\__loadI64($l8 + 6752);
F308::run($t153, $t154, $t155);
namespace\__zero24($l8 + 6736);
$l6 = ($l8 + 4720) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l6, 280);
namespace\__fill($__bloodpdfEngineM, $l6, 0, 280);
F318::run(($l8 + 960) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l8 + 960) & 0xFFFFFFFF, ($l8 + 1592) & 0xFFFFFFFF, 280);
$l3 = (namespace\__loadI64($l8 + 4648));
namespace\__storeI64($l8 + 4648, 0);
namespace\__storeI64($l8 + 1904, $l3);
$l3 = (namespace\__loadI64($l8 + 4656));
namespace\__storeI64($l8 + 4656, 0);
namespace\__storeI64($l8 + 1912, $l3);
$l3 = (namespace\__loadI64($l8 + 4664));
namespace\__storeI64($l8 + 4664, 0);
namespace\__storeI64($l8 + 1920, $l3);
if ((((namespace\__loadI64($l8 + 1544)) === 0))) { goto B538; }
namespace\f85((namespace\__loadI6432U($l8 + 1528)));
B538:
namespace\__storeI64($l29 + 16, (namespace\__loadI64($l8 + 1920)));
namespace\__storeI64($l29 + 8, (namespace\__loadI64($l8 + 1912)));
namespace\__storeI64($l29, (namespace\__loadI64($l8 + 1904)));
$l6 = ($l8 + 3720) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l6, 128);
namespace\__fill($__bloodpdfEngineM, $l6, 0, 128);
namespace\f665($l25);
namespace\__copy($__bloodpdfEngineM, $l25, ($l8 + 1592) & 0xFFFFFFFF, 128);
$l6 = ($l8 + 3848) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l6, 128);
namespace\__fill($__bloodpdfEngineM, $l6, 0, 128);
namespace\f665($l26);
namespace\__copy($__bloodpdfEngineM, $l26, ($l8 + 1592) & 0xFFFFFFFF, 128);
namespace\__storeI64($l28 + 16, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l28 + 8, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l28, (namespace\__loadI64($l11)));
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI64($l11 + 16, 0);
F300::run(0, 0, 0);
$l11 = ($l8 + 2696) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l11, 312);
namespace\__fill($__bloodpdfEngineM, $l11, 0, 312);
F487::run($l20);
namespace\__copy($__bloodpdfEngineM, $l20, ($l8 + 1592) & 0xFFFFFFFF, 312);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l4, 176);
namespace\__fill($__bloodpdfEngineM, $l4, 0, 176);
F489::run($l10);
namespace\__copy($__bloodpdfEngineM, $l10, ($l8 + 1592) & 0xFFFFFFFF, 176);
namespace\__copy($__bloodpdfEngineM, ($l8 + 1592) & 0xFFFFFFFF, $l16, 248);
namespace\__fill($__bloodpdfEngineM, $l16, 0, 248);
F491::run($l2);
namespace\__copy($__bloodpdfEngineM, $l2, ($l8 + 1592) & 0xFFFFFFFF, 248);
$l3 = (namespace\__loadI64($l0));
namespace\__storeI64($l0, 0);
$l7 = (namespace\__loadI64($l0 + 8));
namespace\__storeI64($l0 + 8, 0);
$l15 = (namespace\__loadI64($l0 + 16));
namespace\__storeI64($l0 + 16, 0);
namespace\__storeI64($l8 + 1592, $l3);
namespace\__storeI64($l8 + 1600, $l7);
namespace\__storeI64($l8 + 1608, $l15);
$t171 = namespace\__loadI32($l21);
$t172 = namespace\__loadI64($l21 + 8);
$t173 = namespace\__loadI64($l21 + 16);
F312::run($t171, $t172, $t173);
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l8 + 1608)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l8 + 1600)));
namespace\__storeI64($l21, (namespace\__loadI64($l8 + 1592)));
namespace\__copy($__bloodpdfEngineM, ($l8 + 856) & 0xFFFFFFFF, ($l8 + 1976) & 0xFFFFFFFF, 104);
F320::run(($l8 + 2224) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ((($l8 + 113) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 960) & 0xFFFFFFFF, 632);
if ((((namespace\__loadI328U($l24)) === 1))) { goto B145; }
goto B144;
B149:
namespace\__storeI328($l1, 0);
namespace\__copy($__bloodpdfEngineM, ($l8 + 752) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F666::run(($l8 + 752) & 0xFFFFFFFF, $l18, $l20, $l21, 0);
$l3 = (F148::run(($l8 + 752) & 0xFFFFFFFF, $l21));
$l7 = (namespace\__loadI64($l0 + 2624));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B146; }
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$l11 = (namespace\__loadI32($l0 + 2616));
if ((((namespace\__loadI64($l0 + 2632)) !== 0))) { goto B626; }
namespace\__store24($l8 + 2224, 0, $l7, $l11);
namespace\f149(($l8 + 2224) & 0xFFFFFFFF, $l7, $l7, 3960553785);
$l11 = (namespace\__loadI32($l8 + 2224));
$l7 = (namespace\__loadI64($l8 + 2232));
namespace\__store24($l0 + 2616, (namespace\__loadI64($l8 + 2240)), $l7, $l11);
B626:
namespace\__storeF64((((($l11 + (namespace\__mul32((($l3 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 632) & 0xFFFFFFFF), $l12);
namespace\__copy($__bloodpdfEngineM, ($l8 + 9) & 0xFFFFFFFF, ($l8 + 752) & 0xFFFFFFFF, 104);
$l10 = 1;
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, $l6, ($l8 + 2) & 0xFFFFFFFF, 111);
goto B25;
B148:
namespace\f48(877277560, 91);
namespace\__trap();
B147:
namespace\f48(877277560, 141);
namespace\__trap();
B146:
namespace\f48(1980276892, 241);
namespace\__trap();
B145:
F447::run($l24);
B144:
namespace\__storeI328($l24, 1);
namespace\__copy($__bloodpdfEngineM, $l23, ($l8 + 113) & 0xFFFFFFFF, 639);
namespace\__copy($__bloodpdfEngineM, ((($l8 + 2224) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l8 + 856) & 0xFFFFFFFF, 104);
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B666; }
F613::run($l1);
B666:
$l10 = 1;
namespace\__storeI328($l1, 1);
namespace\__copy($__bloodpdfEngineM, ($l1 + 1) & 0xFFFFFFFF, ($l8 + 2224) & 0xFFFFFFFF, 111);
B25:
$__bloodpdfEngineG0 = ($l8 + 9424) & 0xFFFFFFFF;
return $l10;
}
}
