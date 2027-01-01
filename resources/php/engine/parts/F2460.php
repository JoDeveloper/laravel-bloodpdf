<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2460 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F2463::run(($l5 + 128) & 0xFFFFFFFF, $l1, $l2, $l4);
$l6 = (namespace\__loadF64($l1 + 264));
$l7 = (namespace\__loadI32($l5 + 128));
$l8 = (namespace\__loadI64($l5 + 136));
namespace\__storeI64($l5 + 912, 0);
namespace\__storeI64($l5 + 920, 0);
namespace\__storeI64($l5 + 928, 0);
namespace\__store24($l5 + 888, 0, 1, 1087131);
$l1 = ((((namespace\__mul32((($l8 & 0xFFFFFFFF)), 48)) + ((($l8 === 0)) ? 1298688 : $l7)) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l9 = (($l5 + 344) & 0xFFFFFFFF) | 4;
$l10 = ((($l5 + 152) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l11))) { goto B48; }
$l12 = ($l1 + 24) & 0xFFFFFFFF;
namespace\f65(($l5 + 104) & 0xFFFFFFFF, $l12);
$l13 = (namespace\__loadI64($l5 + 120));
namespace\__storeI64($l5 + 312, $l13);
namespace\__storeI64($l5 + 304, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l5 + 296, (namespace\__loadI64($l5 + 104)));
F1744::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 296) & 0xFFFFFFFF);
namespace\__storeI32($l5 + 252, 0);
$l14 = (namespace\__loadI64($l5 + 96));
namespace\__storeI64($l5 + 264, $l14);
$l15 = (namespace\__loadI64($l5 + 88));
namespace\__storeI64($l5 + 256, $l15);
$l4 = (namespace\__loadI32($l5 + 80));
namespace\__storeI32($l5 + 248, $l4);
if ((($l13 < 1))) { goto B71; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B71:
$l16 = 0;
$l2 = (int)(($l14 < -6917529027641081856));
if ((((($l2) ? (((($l14 >> 56) & 255)) & 31) : $l15) !== 7))) { goto B77; }
$l16 = (int)(((namespace\f21(($l2) ? (($l5 + 248) & 0xFFFFFFFF) : $l4, 1055786, 7)) === 0));
B77:
if ((($l14 < 1))) { goto B84; }
namespace\f64(($l5 + 248) & 0xFFFFFFFF);
B84:
$t14 = namespace\__loadI32($l1);
$l14 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l14 < -6917529027641081856));
$l4 = ($l2) ? $l1 : $t14;
$t16 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l13 = ($l2) ? (((($l14 >> 56) & 255)) & 31) : $t16;
$l15 = (\is_int($v64 = $l13 + -3) ? $v64 : namespace\__add64($l13, -3));
if ((((2 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B40; }
$t18 = ($l15 & 0xFFFFFFFF);
if ($t18 === 0) { goto B47; } elseif ($t18 === 1) { goto B40; } elseif ($t18 === 2) { goto B46; } else { goto B47; }
B48:
if ((((namespace\__loadI64($l5 + 904)) < 1))) { goto B44; }
namespace\f64(($l5 + 888) & 0xFFFFFFFF);
goto B44;
B47:
if (((namespace\f21($l4, 1055687, 3)))) { goto B40; }
if (((F2464::run($l12)) & 1)) { goto B45; }
goto B40;
B46:
if (((namespace\f21($l4, 1089577, 5)))) { goto B40; }
$t27 = namespace\__loadI32($l12);
$l14 = (namespace\__loadI64((($l1 + 40) & 0xFFFFFFFF)));
$l17 = (int)(($l14 < -6917529027641081856));
$l2 = ($l17) ? $l12 : $t27;
$t29 = namespace\__loadI64((($l1 + 32) & 0xFFFFFFFF));
$l15 = ($l17) ? (((($l14 >> 56) & 255)) & 31) : $t29;
if ((($l15 !== 3))) { goto B43; }
if (((namespace\f21($l2, 1055687, 3)))) { goto B43; }
B45:
if ((((namespace\__loadI64($l5 + 904)) < 1))) { goto B132; }
namespace\f64(($l5 + 888) & 0xFFFFFFFF);
B132:
if ((($l16 === 0))) { goto B44; }
F1566::run(($l5 + 392) & 0xFFFFFFFF, $l0, 4278190080);
namespace\__storeI64($l5 + 832, 4625196817309499392);
namespace\__storeI3216($l5 + 882, (namespace\__loadI3216U($l0 + 490)));
namespace\__storeI328($l5 + 870, (namespace\__loadI328U($l0 + 478)));
namespace\__storeF64($l5 + 856, (namespace\__loadF64($l0 + 464)));
F1569::run($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l5 + 392) & 0xFFFFFFFF, 496);
B44:
$l13 = (namespace\__loadI64($l5 + 920));
if ((((1 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B42; }
$l2 = (namespace\__loadI32($l5 + 912));
goto B41;
B43:
namespace\__storeI64($l5 + 328, $l15);
namespace\__storeI32($l5 + 324, 0);
namespace\__storeI32($l5 + 320, $l2);
$l2 = (int)(($l14 === 0));
namespace\__storeI64($l5 + 336, ($l2) ? 0 : -5764607523034234880);
$l17 = 1;
if (($l2)) { goto B38; }
goto B39;
B42:
$l2 = (namespace\__loadI32($l5 + 912));
$l14 = (($l13 >> 1) & 9223372036854775807);
if ((namespace\__ltu64(((\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1))), $l14))) { goto B41; }
$l1 = ((((namespace\__mul32((($l13 & 0xFFFFFFFF)), 48)) + $l2) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l4 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B41; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 960) & 0xFFFFFFFF, $l4, 48);
namespace\__copy($__bloodpdfEngineM, $l4, $l1, 48);
namespace\__copy($__bloodpdfEngineM, $l1, ($l5 + 960) & 0xFFFFFFFF, 48);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l1 = ($l1 + 4294967248) & 0xFFFFFFFF;
$l4 = ($l4 + 48) & 0xFFFFFFFF;
continue 1;
}
B41:
$l15 = (namespace\__loadI64($l5 + 928));
$l14 = $l13;
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== 0))) { goto B196; }
$l14 = $l13;
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B193; }
$l11 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$t50 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l4 = (int)(($l11 < -6917529027641081856));
if ((((($l4) ? (((($l11 >> 56) & 255)) & 31) : $t50) !== 5))) { goto B206; }
$t52 = namespace\__loadI32($l1);
if ((((namespace\f21(($l4) ? $l1 : $t52, 1053372, 5)) === 0))) { goto B205; }
B206:
F2461::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l3, $l6);
B205:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
B196:
$l11 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$t56 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
$l4 = (int)(($l11 < -6917529027641081856));
if ((((($l4) ? (((($l11 >> 56) & 255)) & 31) : $t56) !== 5))) { goto B225; }
$t58 = namespace\__loadI32($l1);
if (((namespace\f21(($l4) ? $l1 : $t58, 1053372, 5)))) { goto B225; }
F2461::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l3, $l6);
B225:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
B193:
F323::run($l2, $l13, $l15);
$l6 = (namespace\__loadF64($l0 + 416));
if ((($l6 < (1.0)))) { goto B245; }
$l14 = (namespace\__loadI64($l0 + 248));
$t64 = namespace\__loadI64($l0 + 240);
if (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $t64) === 0))) { goto B244; }
B245:
$l3 = (namespace\__loadF64($l0 + 464));
namespace\__storeI64($l0 + 464, 4607182418800017408);
namespace\__storeF64($l0 + 416, $l6 * $l3);
B244:
$t67 = namespace\__loadI64($l5 + 144);
F323::run($l7, $l8, $t67);
$__bloodpdfEngineG0 = ($l5 + 1008) & 0xFFFFFFFF;
return;
B40:
namespace\__storeI64($l5 + 328, $l13);
$l17 = 0;
namespace\__storeI32($l5 + 324, 0);
namespace\__storeI32($l5 + 320, $l4);
$l2 = (int)(($l14 === 0));
namespace\__storeI64($l5 + 336, ($l2) ? 0 : -5764607523034234880);
if (($l2)) { goto B38; }
B39:
namespace\f73(($l5 + 320) & 0xFFFFFFFF);
B38:
namespace\__storeI64($l5 + 384, (namespace\__loadI64($l5 + 336)));
namespace\__storeI64($l5 + 376, (namespace\__loadI64($l5 + 328)));
namespace\__storeI64($l5 + 368, (namespace\__loadI64($l5 + 320)));
if (((namespace\f383(($l5 + 888) & 0xFFFFFFFF, ($l5 + 320) & 0xFFFFFFFF)) & 1)) { goto B285; }
namespace\__store24($l5 + 272, 0, 411, 1073950);
if (((namespace\f383(($l5 + 272) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF)) & 1)) { goto B284; }
B285:
if ((((namespace\__loadI64($l5 + 384)) < 1))) { goto B283; }
namespace\f64(($l5 + 368) & 0xFFFFFFFF);
goto B283;
B284:
if (($l17)) { goto B305; }
if (((((F2464::run($l12)) & 1) === 0))) { goto B304; }
B305:
namespace\__storeI64($l9, 0);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI32($l9 + 16, 0);
namespace\__storeI32($l5 + 344, 1097352);
namespace\f191(($l5 + 888) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF);
namespace\f191(($l5 + 368) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 384)) < 1))) { goto B318; }
namespace\f64(($l5 + 368) & 0xFFFFFFFF);
B318:
namespace\f186(($l5 + 344) & 0xFFFFFFFF, 1087131, 1, 354272847);
if ((((namespace\__loadI64($l5 + 904)) < 1))) { goto B325; }
namespace\f64(($l5 + 888) & 0xFFFFFFFF);
B325:
namespace\__storeI64($l5 + 904, (namespace\__loadI64($l5 + 360)));
namespace\__storeI64($l5 + 896, (namespace\__loadI64($l5 + 352)));
namespace\__storeI64($l5 + 888, (namespace\__loadI64($l5 + 344)));
goto B303;
B304:
if ((((namespace\__loadI64($l5 + 384)) < 1))) { goto B303; }
namespace\f64(($l5 + 368) & 0xFFFFFFFF);
B303:
if (($l16)) { goto B363; }
if (($l17)) { goto B283; }
if (((F2464::run($l12)) & 1)) { goto B283; }
namespace\f65(($l5 + 56) & 0xFFFFFFFF, $l12);
$l18 = (namespace\__loadI64($l5 + 72));
namespace\__storeI64($l5 + 952, $l18);
namespace\__storeI64($l5 + 944, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l5 + 936, (namespace\__loadI64($l5 + 56)));
F1744::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 936) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l5 + 48));
$l15 = (namespace\__loadI64($l5 + 40));
$l2 = (namespace\__loadI32($l5 + 32));
if ((($l18 < 1))) { goto B386; }
namespace\f64(($l5 + 936) & 0xFFFFFFFF);
B386:
namespace\__store24($l5 + 960, $l14, $l15, $l2);
$l13 = (\is_int($v64 = $l13 + -9) ? $v64 : namespace\__add64($l13, -9));
if ((((8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B355; }
$t102 = ($l13 & 0xFFFFFFFF);
if ($t102 === 0) { goto B360; } elseif ($t102 === 1) { goto B356; } elseif ($t102 === 2) { goto B355; } elseif ($t102 === 3) { goto B359; } elseif ($t102 === 4) { goto B355; } elseif ($t102 === 5) { goto B362; } elseif ($t102 === 6) { goto B361; } elseif ($t102 === 7) { goto B358; } elseif ($t102 === 8) { goto B357; } else { goto B360; }
B363:
if ((($l13 !== 9))) { goto B354; }
if (((namespace\f21($l4, 1057087, 9)))) { goto B354; }
$l14 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 216, $l14);
namespace\__storeI64($l5 + 208, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 200, (namespace\__loadI64($l1)));
if ((($l14 > 0))) { goto B414; }
if ((($l14 !== -5764607523034234880))) { goto B413; }
B414:
namespace\f73(($l5 + 200) & 0xFFFFFFFF);
B413:
namespace\__store24($l5 + 224, 0, 4, 1050120);
$t111 = namespace\f74(($l5 + 912) & 0xFFFFFFFF, 48, 354272847);
namespace\__copy($__bloodpdfEngineM, $t111, ($l5 + 200) & 0xFFFFFFFF, 48);
goto B283;
B362:
if (((namespace\f21($l4, 1054250, 14)))) { goto B355; }
$l4 = (namespace\f383(1239880, ($l5 + 960) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 976)) < 1))) { goto B352; }
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
if (($l4 & 1)) { goto B344; }
goto B283;
B361:
if (((namespace\f21($l4, 1054676, 15)))) { goto B355; }
$l4 = (namespace\f383(1240024, ($l5 + 960) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 976)) < 1))) { goto B352; }
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
if (($l4 & 1)) { goto B344; }
goto B283;
B360:
if (((namespace\f21($l4, 1058422, 9)))) { goto B355; }
$l4 = (namespace\f383(1240456, ($l5 + 960) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 976)) < 1))) { goto B352; }
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
if (($l4 & 1)) { goto B344; }
goto B283;
B359:
if (((namespace\f21($l4, 1056475, 12)))) { goto B355; }
F1982::run($l5, ($l5 + 960) & 0xFFFFFFFF, 1.0, 1.0, $l6);
$l13 = (namespace\__loadI64($l5 + 8));
$l14 = (namespace\__loadI64($l5));
if ((((namespace\__loadI64($l5 + 976)) >= 1))) { goto B347; }
goto B346;
B358:
if (((namespace\f21($l4, 1050048, 16)))) { goto B355; }
$l4 = (int)(($l14 < -6917529027641081856));
if ((((($l4) ? (((($l14 >> 56) & 255)) & 31) : $l15) === 4))) { goto B349; }
goto B348;
B357:
if (((namespace\f21($l4, 1051861, 17)))) { goto B355; }
F1982::run(($l5 + 16) & 0xFFFFFFFF, ($l5 + 960) & 0xFFFFFFFF, 1.0, 1.0, $l6);
$l14 = (namespace\__loadI64($l5 + 16));
if ((((namespace\__loadI64($l5 + 976)) >= 1))) { goto B351; }
goto B350;
B356:
if ((((namespace\f21($l4, 1049844, 10)) === 0))) { goto B353; }
B355:
if ((($l14 < 1))) { goto B344; }
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
goto B344;
B354:
if ((($l17 === 0))) { goto B344; }
goto B283;
B353:
$l4 = (namespace\f383(1240336, ($l5 + 960) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 976)) >= 1))) { goto B345; }
B352:
if (($l4 & 1)) { goto B344; }
goto B283;
B351:
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
B350:
if (((((int)(($l14 === 0))) === 0))) { goto B344; }
goto B283;
B349:
if ((((namespace\__loadI32((($l4) ? (($l5 + 960) & 0xFFFFFFFF) : $l2))) !== 1701736302))) { goto B348; }
if ((($l14 < 1))) { goto B344; }
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
goto B344;
B348:
F2465::run(($l5 + 392) & 0xFFFFFFFF, ($l5 + 960) & 0xFFFFFFFF, 1.0, 1.0, $l6);
if ((((namespace\__loadI64($l5 + 976)) < 1))) { goto B539; }
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
B539:
if ((((namespace\__loadI328U($l5 + 392)) === 0))) { goto B283; }
F2466::run(($l5 + 392) & 0xFFFFFFFF);
goto B344;
B347:
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
B346:
if ((($l14 === 0))) { goto B283; }
if ((((\unpack('e', \pack('q', $l13))[1]) >= (0.0)))) { goto B344; }
goto B283;
B345:
namespace\f64(($l5 + 960) & 0xFFFFFFFF);
if (((($l4 & 1) === 0))) { goto B283; }
B344:
$l14 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 168, $l14);
namespace\__storeI64($l5 + 160, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 152, (namespace\__loadI64($l1)));
if ((($l14 > 0))) { goto B571; }
if ((($l14 !== -5764607523034234880))) { goto B570; }
B571:
namespace\f73(($l5 + 152) & 0xFFFFFFFF);
B570:
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l10, (namespace\__loadI64($l12)));
$l14 = (namespace\__loadI64($l5 + 192));
if ((($l14 > 0))) { goto B586; }
if ((($l14 !== -5764607523034234880))) { goto B585; }
B586:
namespace\f73($l10);
B585:
$t174 = namespace\f74(($l5 + 912) & 0xFFFFFFFF, 48, 354272847);
namespace\__copy($__bloodpdfEngineM, $t174, ($l5 + 152) & 0xFFFFFFFF, 48);
B283:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l1 = ($l1 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
}
}
