<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2458 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 1488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI32(0 + 1299400));
$l7 = (namespace\__loadI64(0 + 1297808));
F57::run(($l5 + 208) & 0xFFFFFFFF, (int)(($l6 === 0)), $l7);
$l8 = (namespace\__loadI64(0 + 1299168));
namespace\__storeI64($l5 + 200, $l8);
if ((($l8 === 0))) { goto B24; }
namespace\__storeI64(0 + 1299168, 0);
B24:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B36; }
$l8 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l8) ? $v64 : namespace\__add64($l1, $l8))), 4294967296))) { goto B36; }
if (($l1)) { goto B42; }
if (($l2)) { goto B35; }
B42:
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B34; }
$l9 = $l4;
if ((!namespace\__ltu64(((\is_int($v64 = $l3 + $l9) ? $v64 : namespace\__add64($l3, $l9))), 4294967296))) { goto B34; }
if (($l3)) { goto B53; }
if (($l4)) { goto B33; }
B53:
F175::run(($l5 + 784) & 0xFFFFFFFF, $l0);
if (((namespace\__loadI328U($l5 + 784)))) { goto B60; }
$l2 = 4294967295;
goto B29;
B60:
namespace\__copy($__bloodpdfEngineM, ($l5 + 472) & 0xFFFFFFFF, ($l5 + 792) & 0xFFFFFFFF, 312);
F682::run(($l5 + 176) & 0xFFFFFFFF, $l1, $l8);
namespace\__storeI32($l5 + 372, (namespace\__loadI32($l5 + 180)));
$l1 = (namespace\__loadI32($l5 + 176));
namespace\__storeI32($l5 + 368, $l1);
$l8 = (namespace\__loadI64($l5 + 192));
namespace\__storeI64($l5 + 384, $l8);
$l10 = (namespace\__loadI64($l5 + 184));
namespace\__storeI64($l5 + 376, $l10);
namespace\__storeI64($l5 + 1200, (namespace\__loadI64($l5 + 368)));
namespace\__storeI64($l5 + 1208, $l10);
namespace\__storeI64($l5 + 1216, $l8);
if ((($l8 > 0))) { goto B85; }
if ((($l8 !== -5764607523034234880))) { goto B84; }
B85:
namespace\f73(($l5 + 1200) & 0xFFFFFFFF);
$l1 = (namespace\__loadI32($l5 + 368));
$l8 = (namespace\__loadI64($l5 + 384));
$l10 = (namespace\__loadI64($l5 + 376));
B84:
$l11 = ($l5 + 328) & 0xFFFFFFFF;
namespace\__storeI64($l5 + 1480, (namespace\__loadI64($l5 + 1216)));
namespace\__storeI64($l5 + 1472, (namespace\__loadI64($l5 + 1208)));
namespace\__storeI64($l5 + 1464, (namespace\__loadI64($l5 + 1200)));
$l2 = (int)(($l8 < -6917529027641081856));
$l10 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l10;
$l1 = ($l2) ? (($l5 + 368) & 0xFFFFFFFF) : $l1;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = 1098060;
$l13 = 0;
if ((($l10 !== $l8))) { goto B116; }
$l14 = 0;
goto B111;
B116:
if ((((namespace\__loadI328U($l1)) === 61))) { goto B122; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B122:
break;
}
$l14 = 0;
if ((($l8 < 1))) { goto B111; }
namespace\f564(($l5 + 152) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF, 0, $l8, 1, 1589221211);
namespace\__storeI64($l5 + 1264, (namespace\__loadI64($l5 + 168)));
namespace\__storeI64($l5 + 1256, (namespace\__loadI64($l5 + 160)));
namespace\__storeI64($l5 + 1248, (namespace\__loadI64($l5 + 152)));
namespace\f65(($l5 + 128) & 0xFFFFFFFF, ($l5 + 1248) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l5 + 128));
namespace\__storeI64($l5 + 1440, $l15);
$l16 = (namespace\__loadI64($l5 + 144));
namespace\__storeI64($l5 + 1456, $l16);
$l14 = (namespace\__loadI64($l5 + 136));
namespace\__storeI64($l5 + 1448, $l14);
namespace\__storeI64($l5 + 1192, $l16);
namespace\__storeI64($l5 + 1176, $l15);
namespace\__storeI64($l5 + 1184, $l14);
if ((($l16 > 0))) { goto B156; }
if ((($l16 !== -5764607523034234880))) { goto B155; }
B156:
namespace\f73(($l5 + 1176) & 0xFFFFFFFF);
B155:
if ((($l16 < 1))) { goto B164; }
namespace\f64(($l5 + 1440) & 0xFFFFFFFF);
B164:
$l14 = (namespace\__loadI64($l5 + 1192));
$l12 = (namespace\__loadI64($l5 + 1184));
$l13 = (namespace\__loadI32($l5 + 1180));
$l4 = (namespace\__loadI32($l5 + 1176));
namespace\f564(($l5 + 104) & 0xFFFFFFFF, ($l5 + 368) & 0xFFFFFFFF, (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1)), $l10, 1, 1589221211);
namespace\__storeI64($l5 + 1240, (namespace\__loadI64($l5 + 120)));
namespace\__storeI64($l5 + 1232, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l5 + 1224, (namespace\__loadI64($l5 + 104)));
namespace\f65(($l5 + 80) & 0xFFFFFFFF, ($l5 + 1224) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l5 + 80));
namespace\__storeI64($l5 + 1416, $l10);
$l8 = (namespace\__loadI64($l5 + 96));
namespace\__storeI64($l5 + 1432, $l8);
$l16 = (namespace\__loadI64($l5 + 88));
namespace\__storeI64($l5 + 1424, $l16);
namespace\__storeI64($l5 + 1168, $l8);
namespace\__storeI64($l5 + 1152, $l10);
namespace\__storeI64($l5 + 1160, $l16);
if ((($l8 > 0))) { goto B198; }
if ((($l8 !== -5764607523034234880))) { goto B197; }
B198:
namespace\f73(($l5 + 1152) & 0xFFFFFFFF);
B197:
if ((($l8 < 1))) { goto B206; }
namespace\f64(($l5 + 1416) & 0xFFFFFFFF);
B206:
if ((((namespace\__loadI64($l5 + 1480)) < 1))) { goto B211; }
namespace\f64(($l5 + 1464) & 0xFFFFFFFF);
B211:
namespace\__storeI64($l5 + 1480, (namespace\__loadI64($l5 + 1168)));
namespace\__storeI64($l5 + 1472, (namespace\__loadI64($l5 + 1160)));
namespace\__storeI64($l5 + 1464, (namespace\__loadI64($l5 + 1152)));
B111:
$l15 = (namespace\__loadI64($l5 + 1480));
$t59 = namespace\__loadI64($l5 + 1472);
$l1 = (int)(($l15 < -6917529027641081856));
$l16 = ($l1) ? (((($l15 >> 56) & 255)) & 31) : $t59;
$l10 = -1;
$l8 = 0;
$t60 = namespace\__loadI32($l5 + 1464);
$l17 = ($l1) ? (($l5 + 1464) & 0xFFFFFFFF) : $t60;
$l1 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l8))) { goto B234; }
$l2 = (namespace\__loadI328U($l1));
$l10 = (($l2 === 92)) ? $l8 : ((($l2 === 47)) ? $l8 : $l10);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B234:
if ((($l10 > -1))) { goto B32; }
$l8 = (namespace\__loadI64($l5 + 1480));
namespace\__storeI64($l5 + 1288, $l8);
namespace\__storeI64($l5 + 1280, (namespace\__loadI64($l5 + 1472)));
namespace\__storeI64($l5 + 1272, (namespace\__loadI64($l5 + 1464)));
if ((($l8 > 0))) { goto B31; }
if ((($l8 === -5764607523034234880))) { goto B31; }
goto B30;
B36:
F51::run(1529967233, 4294967295);
namespace\__trap();
B35:
F51::run(1529967233, 4294967295);
namespace\__trap();
B34:
F51::run(1529967233, 4294967295);
namespace\__trap();
B33:
F51::run(1529967233, 4294967295);
namespace\__trap();
B32:
namespace\__storeI32($l5 + 1132, 0);
namespace\__storeI32($l5 + 1128, $l17);
namespace\__storeI64($l5 + 1144, (($l15 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI64($l5 + 1136, $l16);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B278; }
namespace\f564(($l5 + 56) & 0xFFFFFFFF, ($l5 + 1128) & 0xFFFFFFFF, (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1)), $l16, 0, 1589221211);
$l10 = (namespace\__loadI64($l5 + 56));
namespace\__storeI64($l5 + 1392, $l10);
$l8 = (namespace\__loadI64($l5 + 72));
namespace\__storeI64($l5 + 1408, $l8);
$l16 = (namespace\__loadI64($l5 + 64));
namespace\__storeI64($l5 + 1400, $l16);
namespace\__storeI64($l5 + 1288, $l8);
namespace\__storeI64($l5 + 1272, $l10);
namespace\__storeI64($l5 + 1280, $l16);
if ((($l8 > 0))) { goto B295; }
if ((($l8 !== -5764607523034234880))) { goto B294; }
B295:
namespace\f73(($l5 + 1272) & 0xFFFFFFFF);
B294:
if ((($l8 < 1))) { goto B30; }
namespace\f64(($l5 + 1392) & 0xFFFFFFFF);
goto B30;
B278:
namespace\f48(794610605, 110);
namespace\__trap();
B31:
namespace\f73(($l5 + 1272) & 0xFFFFFFFF);
B30:
$l15 = (namespace\__loadI64($l5 + 1288));
namespace\__storeI64($l5 + 1384, $l15);
$l8 = (namespace\__loadI64($l5 + 1280));
namespace\__storeI64($l5 + 1376, $l8);
$l18 = (namespace\__loadI64($l5 + 1272));
namespace\__storeI64($l5 + 1368, $l18);
$l1 = (int)(($l15 < -6917529027641081856));
$l16 = ($l1) ? (((($l15 >> 56) & 255)) & 31) : $l8;
$l10 = -1;
$l8 = 0;
$l2 = ($l1) ? (($l5 + 1368) & 0xFFFFFFFF) : (($l18 & 0xFFFFFFFF));
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l8))) { goto B328; }
$l10 = (((namespace\__loadI328U($l1)) === 46)) ? $l8 : $l10;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B328:
if ((($l10 > 0))) { goto B344; }
$l8 = (namespace\__loadI64($l5 + 1288));
namespace\__storeI64($l5 + 1336, $l8);
namespace\__storeI64($l5 + 1328, (namespace\__loadI64($l5 + 1280)));
namespace\__storeI64($l5 + 1320, (namespace\__loadI64($l5 + 1272)));
if ((($l8 > 0))) { goto B343; }
if ((($l8 === -5764607523034234880))) { goto B343; }
goto B342;
B344:
namespace\__storeI32($l5 + 1108, 0);
namespace\__storeI32($l5 + 1104, $l2);
namespace\__storeI64($l5 + 1120, (($l15 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI64($l5 + 1112, $l16);
if (((($l16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B364; }
namespace\f564(($l5 + 32) & 0xFFFFFFFF, ($l5 + 1104) & 0xFFFFFFFF, 0, $l10, 0, 1589221211);
$l10 = (namespace\__loadI64($l5 + 32));
namespace\__storeI64($l5 + 1344, $l10);
$l8 = (namespace\__loadI64($l5 + 48));
namespace\__storeI64($l5 + 1360, $l8);
$l16 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 1352, $l16);
namespace\__storeI64($l5 + 1336, $l8);
namespace\__storeI64($l5 + 1320, $l10);
namespace\__storeI64($l5 + 1328, $l16);
if ((($l8 > 0))) { goto B381; }
if ((($l8 !== -5764607523034234880))) { goto B380; }
B381:
namespace\f73(($l5 + 1320) & 0xFFFFFFFF);
B380:
if ((($l8 < 1))) { goto B389; }
namespace\f64(($l5 + 1344) & 0xFFFFFFFF);
B389:
if ((((namespace\__loadI64($l5 + 1384)) >= 1))) { goto B341; }
goto B340;
B364:
namespace\f48(794610605, 157);
namespace\__trap();
B343:
namespace\f73(($l5 + 1320) & 0xFFFFFFFF);
B342:
if ((($l15 < 1))) { goto B340; }
B341:
namespace\f64(($l5 + 1368) & 0xFFFFFFFF);
B340:
F683::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 1320) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 1312, $l8);
namespace\__storeI64($l5 + 1304, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 1296, (namespace\__loadI64($l5 + 8)));
if ((((namespace\__loadI64($l5 + 1336)) < 1))) { goto B417; }
namespace\f64(($l5 + 1320) & 0xFFFFFFFF);
B417:
$l1 = 800;
if (((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1239848)) & 1)) { goto B424; }
if (((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1239920)) & 1)) { goto B424; }
$l1 = 600;
if (((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1240088)) & 1)) { goto B424; }
if (((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1240064)) & 1)) { goto B424; }
if (((((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1239992)) & 1) === 0))) { goto B438; }
$l1 = 700;
goto B424;
B438:
if (((((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1239872)) & 1) === 0))) { goto B445; }
$l1 = 500;
goto B424;
B445:
$l1 = ((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1239824)) & 1) ? 300 : (((((($l14 < -6917529027641081856)) ? (((($l14 >> 56) & 255)) & 31) : $l12) === 0)) ? 0 : 400);
B424:
if (((((F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1239968)) & 1) === 0))) { goto B456; }
$l2 = 1;
if ((($l8 < 1))) { goto B455; }
namespace\f64(($l5 + 1296) & 0xFFFFFFFF);
goto B455;
B456:
$l2 = (F2459::run(($l5 + 1296) & 0xFFFFFFFF, 1239944));
if ((($l8 < 1))) { goto B468; }
namespace\f64(($l5 + 1296) & 0xFFFFFFFF);
B468:
$l2 = ($l2 & 1) ? 2 : 0;
B455:
namespace\__storeI328($l5 + 466, $l2);
namespace\__storeI3216($l5 + 464, $l1);
namespace\__storeI64($l5 + 432, $l14);
namespace\__storeI64($l5 + 424, $l12);
namespace\__storeI32($l5 + 420, $l13);
namespace\__storeI32($l5 + 416, $l4);
namespace\__storeI64($l5 + 440, (namespace\__loadI64($l5 + 1464)));
namespace\__storeI64($l5 + 448, (namespace\__loadI64($l5 + 1472)));
namespace\__storeI64($l5 + 456, (namespace\__loadI64($l5 + 1480)));
if ((((namespace\__loadI64($l5 + 384)) < 1))) { goto B487; }
namespace\f64(($l5 + 368) & 0xFFFFFFFF);
B487:
namespace\f97(($l5 + 392) & 0xFFFFFFFF, $l9);
namespace\f213(($l5 + 392) & 0xFFFFFFFF, $l3, $l9);
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l5 + 408)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l5 + 400)));
namespace\__storeI64($l11, (namespace\__loadI64($l5 + 392)));
$l8 = (namespace\__loadI64($l5 + 432));
namespace\__storeI64($l5 + 320, $l8);
namespace\__storeI64($l5 + 304, (namespace\__loadI64($l5 + 416)));
namespace\__storeI64($l5 + 312, (namespace\__loadI64($l5 + 424)));
if ((($l8 > 0))) { goto B509; }
if ((($l8 !== -5764607523034234880))) { goto B508; }
B509:
namespace\f73(($l5 + 304) & 0xFFFFFFFF);
B508:
F2460::run(($l5 + 416) & 0xFFFFFFFF);
namespace\__storeI328($l5 + 364, $l2);
$l2 = 0;
namespace\__storeI3216($l5 + 362, 0);
namespace\__storeI3216($l5 + 360, $l1);
namespace\__storeI64($l5 + 352, 4636737291354636288);
$t133 = F68::run(($l5 + 568) & 0xFFFFFFFF, 64, 3059934467);
namespace\__copy($__bloodpdfEngineM, $t133, ($l5 + 304) & 0xFFFFFFFF, 64);
F180::run($l0, ($l5 + 472) & 0xFFFFFFFF);
B29:
if ((((namespace\__loadI32(0 + 1299400)) === 0))) { goto B527; }
if (((namespace\__loadI32(0 + 1297800)))) { goto B532; }
namespace\__storeI64(0 + 1297808, $l7);
goto B531;
B532:
F55::run($l7);
B531:
if (($l6)) { goto B527; }
F56::run();
B527:
F58::run(($l5 + 208) & 0xFFFFFFFF);
$t139 = namespace\__loadI64(0 + 1299168);
$l8 = (namespace\__loadI64($l5 + 200));
if ((($t139 === $l8))) { goto B546; }
namespace\__storeI64(0 + 1299168, $l8);
B546:
$__bloodpdfEngineG0 = ($l5 + 1488) & 0xFFFFFFFF;
return $l2;
}
}
