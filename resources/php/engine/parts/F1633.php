<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1633 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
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
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l9 = ($__bloodpdfEngineG0 - 2736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__zero24($l9 + 1320);
namespace\__storeI64($l9 + 1312, 0);
$l10 = (namespace\__loadI32($l7));
$l11 = (namespace\__loadI64($l7 + 8));
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l13))) { goto B45; }
$l14 = ($l10 + $l12) & 0xFFFFFFFF;
$l15 = ($l14 + 280) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l15);
$l16 = ($l14 + 432) & 0xFFFFFFFF;
$t4 = namespace\__loadF64($l16);
$l17 = (F110::run($l6, $t3, $t4));
$t6 = namespace\__loadI32($l15);
$t7 = namespace\__loadF64($l16);
$t8 = F111::run($l6, $t6, $t7);
namespace\__storeF64($l9 + 1304, $l17 - $t8);
$t9 = namespace\__loadF64((($l14 + 392) & 0xFFFFFFFF));
$l18 = (namespace\__loadF64((($l14 + 384) & 0xFFFFFFFF)));
namespace\__storeF64($l9 + 1296, $t9 - $l18);
namespace\__storeF64($l9 + 1288, (namespace\__loadF64((($l14 + 416) & 0xFFFFFFFF))) - $l17);
$t12 = namespace\__loadF64((($l14 + 408) & 0xFFFFFFFF));
namespace\__storeF64($l9 + 1280, $l18 + $t12);
F1634::run(($l9 + 2064) & 0xFFFFFFFF, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, (int)(($l13 !== 0)));
namespace\__storeI64($l9 + 1336, (namespace\__loadI64($l9 + 2088)));
namespace\__storeI64($l9 + 1328, (namespace\__loadI64($l9 + 2080)));
namespace\__storeI64($l9 + 1320, (namespace\__loadI64($l9 + 2072)));
namespace\__storeI64($l9 + 1312, (namespace\__loadI64($l9 + 2064)));
$l12 = ($l12 + 464) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B45:
$l19 = ($l9 + 696) & 0xFFFFFFFF;
$l20 = ((($l9 + 352) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
$l21 = ((($l9 + 1408) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l22 = ((($l9 + 1408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ($l9 + 1560) & 0xFFFFFFFF;
$l24 = ($l9 + 1536) & 0xFFFFFFFF;
$l25 = ((($l9 + 2016) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l26 = ((($l9 + 2016) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ($l9 + 2584) & 0xFFFFFFFF;
$l28 = ($l9 + 2664) & 0xFFFFFFFF;
$l29 = ((($l9 + 2064) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
$l30 = ($l9 + 1176) & 0xFFFFFFFF;
$l31 = ((($l9 + 816) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
$l32 = (namespace\__loadI64($l7 + 16));
$l13 = $l11;
$l14 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B100; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 352) & 0xFFFFFFFF, $l14, 464);
if ((($l32 !== 0))) { goto B106; }
F1635::run(($l9 + 352) & 0xFFFFFFFF);
B106:
namespace\__copy($__bloodpdfEngineM, ($l9 + 816) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 464);
if ((((namespace\__loadI328U($l9 + 1273)) !== 1))) { goto B113; }
F1636::run(($l9 + 352) & 0xFFFFFFFF);
goto B112;
B113:
$l12 = (namespace\__loadI328U($l9 + 1272));
if (($l12)) { goto B120; }
F1480::run($l8, $l31);
B120:
$l7 = (namespace\__loadI328U($l9 + 1118));
$l16 = (namespace\__loadI328U($l9 + 1104));
$l33 = (namespace\__loadI64($l9 + 1192));
$t27 = namespace\__loadI64($l9 + 1184);
$l15 = (int)((((($l33 < -6917529027641081856)) ? (((($l33 >> 56) & 255)) & 31) : $t27) === 0));
if (($l15)) { goto B133; }
if (((($l16 & $l7) === 0))) { goto B132; }
B133:
namespace\__copy($__bloodpdfEngineM, ($l9 + 2064) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1499::run(($l9 + 2064) & 0xFFFFFFFF);
F1481::run($l8, ($l9 + 2064) & 0xFFFFFFFF);
if (($l15)) { goto B131; }
B132:
namespace\__copy($__bloodpdfEngineM, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1499::run(($l9 + 40) & 0xFFFFFFFF);
namespace\__storeI32($l9 + 333, ($l16) ? 4278190080 : 0);
F1637::run($l8);
namespace\f70($l9, 0, 0, 0, 312, 1834967845);
$l33 = (namespace\__loadI64($l9 + 8));
$l34 = (namespace\__loadI32($l9));
namespace\__copy($__bloodpdfEngineM, $l34, ($l9 + 40) & 0xFFFFFFFF, 312);
namespace\__store24($l9 + 16, $l33, 1, $l34);
F71::run($l8, ($l9 + 16) & 0xFFFFFFFF, 1);
$l34 = (namespace\__loadI32($l9 + 1096));
$l18 = (namespace\__loadF64($l9 + 1248));
$t35 = F110::run($l6, $l34, $l18);
$l17 = $l18 * (0.5);
$l35 = $l17 * (0.5);
$l36 = $t35 + $l35;
$t36 = F111::run($l6, $l34, $l18);
$l35 = $l36 - ($t36 - $l35);
namespace\__storeF64($l9 + 2728, $l35);
$l36 = (namespace\__loadF64($l9 + 1232)) - $l36;
namespace\__storeF64($l9 + 2712, $l36);
$t38 = namespace\__loadF64($l9 + 1208);
$l37 = (namespace\__loadF64($l9 + 1200));
$l38 = ($l17 + $l17) + ($t38 - $l37);
namespace\__storeF64($l9 + 2720, $l38);
$t40 = namespace\__loadF64($l9 + 1224);
$l17 = ($l37 + $t40) - $l17;
namespace\__storeF64($l9 + 2704, $l17);
F1638::run(($l9 + 2680) & 0xFFFFFFFF, $l17, $l36, $l38, $l35, 0.0, 0.0);
namespace\__storeI328($l9 + 2464, 0);
namespace\__storeI328($l9 + 2064, 0);
namespace\__storeI328($l9 + 2384, 0);
namespace\__storeI328($l9 + 2544, 0);
namespace\__storeI328($l9 + 2224, 0);
namespace\__fill($__bloodpdfEngineM, $l27, 0, 48);
namespace\__storeI64($l28 + 5, 0);
namespace\__storeI64($l28, 0);
namespace\__storeI64($l9 + 2656, 4607182418800017408);
namespace\__storeI64($l9 + 2648, 4607182418800017408);
namespace\__storeI64($l9 + 2640, 0);
namespace\__storeI64($l9 + 2632, 4607182418800017408);
namespace\__storeI328($l9 + 2677, 0);
if ((($l12 === 0))) { goto B201; }
namespace\__storeI64($l9 + 1504, (namespace\__loadI64($l20)));
namespace\__storeI64($l9 + 1512, (namespace\__loadI64($l20 + 8)));
namespace\__storeI64($l9 + 1488, (namespace\__loadI64($l19)));
namespace\__storeI64($l9 + 1496, (namespace\__loadI64($l19 + 8)));
$l17 = (namespace\__loadF64($l9 + 1152));
$l35 = (namespace\__loadF64($l9 + 1128));
goto B200;
B201:
namespace\__storeI64($l9 + 1512, 0);
namespace\__storeI64($l9 + 1504, 0);
namespace\__storeI64($l9 + 1488, 0);
namespace\__storeI64($l9 + 1496, 0);
$l17 = 1.0;
$l35 = 1.0;
B200:
namespace\__storeI64($l26, (namespace\__loadI64($l9 + 1504)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l9 + 1512)));
namespace\__storeI64($l25, (namespace\__loadI64($l9 + 1488)));
namespace\__storeI64($l25 + 8, (namespace\__loadI64($l9 + 1496)));
namespace\__storeF64($l9 + 2016, $l35);
namespace\__storeF64($l9 + 2040, $l17);
if (((((F1639::run($l0, $l1, 1, $l30)) & 255) !== 0))) { goto B237; }
$l33 = (F1639::run($l0, $l1, 4, $l30));
if (((($l33 & 255) !== 1))) { goto B241; }
$l39 = (((($l33 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($l12)) { goto B247; }
F944::run(($l9 + 1520) & 0xFFFFFFFF, $l31);
if (((namespace\__loadI328U($l9 + 1520)))) { goto B252; }
namespace\__storeI64($l9 + 1480, 0);
namespace\__storeI64($l9 + 1472, 0);
namespace\__storeI64($l9 + 1456, 0);
namespace\__storeI64($l9 + 1464, 0);
$l17 = 1.0;
$l35 = 1.0;
goto B251;
B252:
namespace\__storeI64($l9 + 1472, (namespace\__loadI64($l24)));
namespace\__storeI64($l9 + 1480, (namespace\__loadI64($l24 + 8)));
namespace\__storeI64($l9 + 1456, (namespace\__loadI64($l23)));
namespace\__storeI64($l9 + 1464, (namespace\__loadI64($l23 + 8)));
$l17 = (namespace\__loadF64($l9 + 1552));
$l35 = (namespace\__loadF64($l9 + 1528));
B251:
namespace\__storeI64($l22, (namespace\__loadI64($l9 + 1472)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l9 + 1480)));
namespace\__storeI64($l21, (namespace\__loadI64($l9 + 1456)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l9 + 1464)));
namespace\__storeF64($l9 + 1408, $l35);
namespace\__storeF64($l9 + 1432, $l17);
F1640::run($l8, ($l9 + 1408) & 0xFFFFFFFF);
B247:
namespace\__copy($__bloodpdfEngineM, ($l9 + 2016) & 0xFFFFFFFF, $l31, 48);
$t69 = namespace\__loadI32($l9 + 1264);
F1641::run(($l9 + 1520) & 0xFFFFFFFF, $l31, $t69);
namespace\__storeF64($l9 + 1960, $l18);
$l34 = (namespace\__loadI32($l9 + 2680));
$l33 = (namespace\__loadI64($l9 + 2688));
F1642::run(($l9 + 1368) & 0xFFFFFFFF, (($l33 === 0)) ? 1299584 : $l34, $l33, $l31);
$t72 = namespace\__loadF64($l9 + 1256);
$l39 = (F1643::run($l0, $l39, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 2704) & 0xFFFFFFFF, ($l9 + 1368) & 0xFFFFFFFF, ($l9 + 1520) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $t72, $l5, $l6, $l8, 16384.0));
F1644::run(($l9 + 1520) & 0xFFFFFFFF);
if (((($l39 & 1) === 0))) { goto B302; }
F1645::run(($l9 + 2064) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 2696)) === 0))) { goto B235; }
namespace\f80($l34);
goto B235;
B302:
namespace\__storeI32($l9 + 2665, (namespace\__loadI32($l9 + 1268)));
namespace\__storeI328($l9 + 2664, 1);
goto B236;
B241:
F1645::run(($l9 + 2064) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 2696)) === 0))) { goto B235; }
namespace\f80((namespace\__loadI6432U($l9 + 2680)));
goto B235;
B237:
$l34 = (namespace\__loadI32($l9 + 1264));
F1646::run(($l9 + 1520) & 0xFFFFFFFF, $l0, $l1, $l2, $l30, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 2016) & 0xFFFFFFFF, $l3, $l4, $l34);
namespace\__copy($__bloodpdfEngineM, $l29, ($l9 + 1520) & 0xFFFFFFFF, 80);
namespace\__storeI328($l9 + 1368, 0);
F1647::run(($l9 + 1520) & 0xFFFFFFFF, $l0, $l1, $l2, $l30, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1368) & 0xFFFFFFFF, ($l9 + 2016) & 0xFFFFFFFF, $l3, $l4, $l34);
namespace\__copy($__bloodpdfEngineM, ($l9 + 2064) & 0xFFFFFFFF, ($l9 + 1520) & 0xFFFFFFFF, 160);
$l34 = (namespace\__loadI32($l9 + 2680));
$l33 = (namespace\__loadI64($l9 + 2688));
B236:
F1642::run(($l9 + 1344) & 0xFFFFFFFF, (($l33 === 0)) ? 1299584 : $l34, $l33, ($l9 + 2016) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 2696)) === 0))) { goto B338; }
namespace\f80($l34);
B338:
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l9 + 1360)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l9 + 1352)));
namespace\__storeI64($l27, (namespace\__loadI64($l9 + 1344)));
namespace\__storeF64($l9 + 2648, (namespace\__loadF64($l9 + 1256)));
F1487::run($l8, ($l9 + 2064) & 0xFFFFFFFF);
B235:
F1482::run($l8);
if (($l15)) { goto B131; }
if ((($l16 === 0))) { goto B131; }
if (($l7 & 1)) { goto B131; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 2064) & 0xFFFFFFFF, ($l9 + 816) & 0xFFFFFFFF, 312);
F1499::run(($l9 + 2064) & 0xFFFFFFFF);
F1481::run($l8, ($l9 + 2064) & 0xFFFFFFFF);
B131:
F1636::run(($l9 + 816) & 0xFFFFFFFF);
if (($l12)) { goto B112; }
F1482::run($l8);
B112:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 464) & 0xFFFFFFFF;
continue 1;
}
B100:
$l13 = (namespace\__loadI64(0 + 1299352));
$l33 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l33 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1)))) | ($l13 & -4294967296));
F1648::run($l10, ($l10) ? ((($l32 === 0)) ? $l11 : 0) : $l11, $l32);
namespace\__storeI6432(0 + 1299352, $l13);
$__bloodpdfEngineG0 = ($l9 + 2736) & 0xFFFFFFFF;
}
}
