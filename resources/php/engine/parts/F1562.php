<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1562 {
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
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0;
$l9 = ($__bloodpdfEngineG0 - 2656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
namespace\__zero24($l9 + 1320);
namespace\__storeI64($l9 + 1312, 0);
$l10 = (namespace\__loadI32($l7));
$l11 = (namespace\__loadI64($l7 + 8));
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l13))) { goto B38; }
$l14 = ($l10 + $l12) & 0xFFFFFFFF;
$l15 = ($l14 + 280) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l15);
$l16 = ($l14 + 432) & 0xFFFFFFFF;
$t4 = namespace\__loadF64($l16);
$l17 = (F117::run($l6, $t3, $t4));
$t6 = namespace\__loadI32($l15);
$t7 = namespace\__loadF64($l16);
$t8 = F118::run($l6, $t6, $t7);
namespace\__storeF64($l9 + 1304, $l17 - $t8);
$t9 = namespace\__loadF64((($l14 + 392) & 0xFFFFFFFF));
$l18 = (namespace\__loadF64((($l14 + 384) & 0xFFFFFFFF)));
namespace\__storeF64($l9 + 1296, $t9 - $l18);
namespace\__storeF64($l9 + 1288, (namespace\__loadF64((($l14 + 416) & 0xFFFFFFFF))) - $l17);
$t12 = namespace\__loadF64((($l14 + 408) & 0xFFFFFFFF));
namespace\__storeF64($l9 + 1280, $l18 + $t12);
F1563::run(($l9 + 1984) & 0xFFFFFFFF, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1280) & 0xFFFFFFFF, (int)(($l13 !== 0)));
namespace\__storeI64($l9 + 1336, (namespace\__loadI64($l9 + 2008)));
namespace\__storeI64($l9 + 1328, (namespace\__loadI64($l9 + 2000)));
namespace\__storeI64($l9 + 1320, (namespace\__loadI64($l9 + 1992)));
namespace\__storeI64($l9 + 1312, (namespace\__loadI64($l9 + 1984)));
$l12 = ($l12 + 464) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B38:
$l19 = ($l9 + 2504) & 0xFFFFFFFF;
$l20 = ($l9 + 2584) & 0xFFFFFFFF;
$l21 = ($l9 + 2304) & 0xFFFFFFFF;
$l22 = ($l9 + 1176) & 0xFFFFFFFF;
$l23 = ((($l9 + 816) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l7 + 16));
$l13 = $l11;
$l14 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B85; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 352) & 0xFFFFFFFF, $l14, 464);
if ((($l24 !== 0))) { goto B91; }
F1564::run(($l9 + 352) & 0xFFFFFFFF);
B91:
namespace\__copy($__bloodpdfEngineM, ($l9 + 816) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 464);
if ((((namespace\__loadI328U($l9 + 1273)) !== 1))) { goto B98; }
F1565::run(($l9 + 352) & 0xFFFFFFFF);
goto B97;
B98:
$l12 = (namespace\__loadI328U($l9 + 1272));
if (($l12)) { goto B105; }
F1412::run($l8, $l23);
B105:
$l7 = (namespace\__loadI328U($l9 + 1118));
$l16 = (namespace\__loadI328U($l9 + 1104));
$l25 = (namespace\__loadI64($l9 + 1192));
$t27 = namespace\__loadI64($l9 + 1184);
$l15 = (int)((((($l25 < -6917529027641081856)) ? (((($l25 >> 56) & 255)) & 31) : $t27) === 0));
if (($l15)) { goto B118; }
if (((($l16 & $l7) === 0))) { goto B117; }
B118:
namespace\__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1428::run(($l9 + 1984) & 0xFFFFFFFF);
F1413::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
if (($l15)) { goto B116; }
B117:
namespace\__copy($__bloodpdfEngineM, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF, 312);
F1428::run(($l9 + 40) & 0xFFFFFFFF);
namespace\__storeI32($l9 + 333, ($l16) ? 4278190080 : 0);
F1566::run($l8);
namespace\f75($l9, 0, 0, 0, 312, 1834967845);
$l25 = (namespace\__loadI64($l9 + 8));
$l26 = (namespace\__loadI32($l9));
namespace\__copy($__bloodpdfEngineM, $l26, ($l9 + 40) & 0xFFFFFFFF, 312);
namespace\__store24($l9 + 16, $l25, 1, $l26);
F76::run($l8, ($l9 + 16) & 0xFFFFFFFF, 1);
$l26 = (namespace\__loadI32($l9 + 1096));
$l18 = (namespace\__loadF64($l9 + 1248));
$t35 = F117::run($l6, $l26, $l18);
$l17 = $l18 * (0.5);
$l27 = $l17 * (0.5);
$l28 = $t35 + $l27;
$t36 = F118::run($l6, $l26, $l18);
$l27 = $l28 - ($t36 - $l27);
namespace\__storeF64($l9 + 2648, $l27);
$l28 = (namespace\__loadF64($l9 + 1232)) - $l28;
namespace\__storeF64($l9 + 2632, $l28);
$t38 = namespace\__loadF64($l9 + 1208);
$l29 = (namespace\__loadF64($l9 + 1200));
$l30 = ($l17 + $l17) + ($t38 - $l29);
namespace\__storeF64($l9 + 2640, $l30);
$t40 = namespace\__loadF64($l9 + 1224);
$l29 = ($l29 + $t40) - $l17;
namespace\__storeF64($l9 + 2624, $l29);
$l17 = 0.0;
F1567::run(($l9 + 2600) & 0xFFFFFFFF, $l29, $l28, $l30, $l27, 0.0, 0.0);
namespace\__storeI328($l9 + 2384, 0);
namespace\__storeI328($l9 + 1984, 0);
namespace\__storeI328($l9 + 2304, 0);
namespace\__storeI328($l9 + 2464, 0);
namespace\__storeI328($l9 + 2144, 0);
namespace\__fill($__bloodpdfEngineM, $l19, 0, 48);
namespace\__storeI32($l20 + 7, 0);
namespace\__storeI64($l20, 0);
namespace\__storeI3216($l9 + 2595, 0);
namespace\__storeI64($l9 + 2552, 4607182418800017408);
namespace\__storeI328($l9 + 2597, 0);
namespace\__storeI64($l9 + 2576, 4607182418800017408);
namespace\__storeI64($l9 + 2568, 4607182418800017408);
namespace\__storeI64($l9 + 2560, 0);
if (($l12)) { goto B188; }
$l27 = 1.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 1.0;
goto B187;
B188:
$l30 = (namespace\__loadF64($l9 + 704));
$l29 = (namespace\__loadF64($l9 + 696));
$l28 = (namespace\__loadF64($l9 + 680));
$l17 = (namespace\__loadF64($l9 + 672));
$l27 = (namespace\__loadF64($l9 + 1152));
$l31 = (namespace\__loadF64($l9 + 1128));
B187:
namespace\__storeF64($l9 + 1968, $l29);
namespace\__storeF64($l9 + 1944, $l17);
namespace\__storeF64($l9 + 1960, $l27);
namespace\__storeF64($l9 + 1936, $l31);
namespace\__storeF64($l9 + 1976, $l30);
namespace\__storeF64($l9 + 1952, $l28);
if (((((F1568::run($l0, $l1, 1, $l22)) & 255) !== 0))) { goto B219; }
$l25 = (F1568::run($l0, $l1, 4, $l22));
if (((($l25 & 255) !== 1))) { goto B223; }
$l32 = (((($l25 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($l12)) { goto B229; }
F909::run(($l9 + 1440) & 0xFFFFFFFF, $l23);
if ((((namespace\__loadI328U($l9 + 1440)) === 1))) { goto B234; }
$l17 = 0.0;
$l27 = 1.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 1.0;
goto B233;
B234:
$l30 = (namespace\__loadF64($l9 + 1488));
$l29 = (namespace\__loadF64($l9 + 1480));
$l28 = (namespace\__loadF64($l9 + 1464));
$l17 = (namespace\__loadF64($l9 + 1456));
$l27 = (namespace\__loadF64($l9 + 1472));
$l31 = (namespace\__loadF64($l9 + 1448));
B233:
namespace\__storeF64($l9 + 1424, $l29);
namespace\__storeF64($l9 + 1400, $l17);
namespace\__storeF64($l9 + 1416, $l27);
namespace\__storeF64($l9 + 1392, $l31);
namespace\__storeF64($l9 + 1432, $l30);
namespace\__storeF64($l9 + 1408, $l28);
F1569::run($l8, ($l9 + 1392) & 0xFFFFFFFF);
B229:
namespace\__copy($__bloodpdfEngineM, ($l9 + 1936) & 0xFFFFFFFF, $l23, 48);
$t61 = namespace\__loadI32($l9 + 1264);
F1570::run(($l9 + 1440) & 0xFFFFFFFF, $l23, $t61);
namespace\__storeF64($l9 + 1880, $l18);
$l26 = (namespace\__loadI32($l9 + 2600));
$l25 = (namespace\__loadI64($l9 + 2608));
F1571::run(($l9 + 1368) & 0xFFFFFFFF, (($l25 === 0)) ? 1299392 : $l26, $l25, $l23);
$t64 = namespace\__loadF64($l9 + 1256);
$l32 = (F1572::run($l0, $l32, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 2624) & 0xFFFFFFFF, ($l9 + 1368) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $t64, $l5, $l6, $l8, 16384.0));
F1573::run(($l9 + 1440) & 0xFFFFFFFF);
if (((($l32 & 1) === 0))) { goto B280; }
F1574::run(($l9 + 1984) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 2616)) === 0))) { goto B217; }
namespace\f85($l26);
goto B217;
B280:
namespace\__storeI32($l9 + 2585, (namespace\__loadI32($l9 + 1268)));
namespace\__storeI328($l9 + 2584, 1);
goto B218;
B223:
F1574::run(($l9 + 1984) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 2616)) === 0))) { goto B217; }
namespace\f85((namespace\__loadI6432U($l9 + 2600)));
goto B217;
B219:
$l26 = (namespace\__loadI32($l9 + 1264));
F1575::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1936) & 0xFFFFFFFF, $l3, $l4, $l26);
namespace\__copy($__bloodpdfEngineM, $l21, ($l9 + 1440) & 0xFFFFFFFF, 80);
namespace\__storeI328($l9 + 1392, 0);
F1576::run(($l9 + 1440) & 0xFFFFFFFF, $l0, $l1, $l2, $l22, ($l9 + 1312) & 0xFFFFFFFF, ($l9 + 1392) & 0xFFFFFFFF, ($l9 + 1936) & 0xFFFFFFFF, $l3, $l4, $l26);
namespace\__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 1440) & 0xFFFFFFFF, 160);
$l26 = (namespace\__loadI32($l9 + 2600));
$l25 = (namespace\__loadI64($l9 + 2608));
B218:
F1571::run(($l9 + 1344) & 0xFFFFFFFF, (($l25 === 0)) ? 1299392 : $l26, $l25, ($l9 + 1936) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 2616)) === 0))) { goto B316; }
namespace\f85($l26);
B316:
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l9 + 1360)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l9 + 1352)));
namespace\__storeI64($l19, (namespace\__loadI64($l9 + 1344)));
namespace\__storeF64($l9 + 2568, (namespace\__loadF64($l9 + 1256)));
F1419::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
B217:
F1414::run($l8);
if (($l15)) { goto B116; }
if ((($l16 === 0))) { goto B116; }
if (($l7 & 1)) { goto B116; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 1984) & 0xFFFFFFFF, ($l9 + 816) & 0xFFFFFFFF, 312);
F1428::run(($l9 + 1984) & 0xFFFFFFFF);
F1413::run($l8, ($l9 + 1984) & 0xFFFFFFFF);
B116:
F1565::run(($l9 + 816) & 0xFFFFFFFF);
if (($l12)) { goto B97; }
F1414::run($l8);
B97:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 464) & 0xFFFFFFFF;
continue 1;
}
B85:
$l13 = (namespace\__loadI64(0 + 1299160));
$l25 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l25 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1)))) | ($l13 & -4294967296));
F1577::run($l10, ($l10) ? ((($l24 === 0)) ? $l11 : 0) : $l11, $l24);
namespace\__storeI6432(0 + 1299160, $l13);
$__bloodpdfEngineG0 = ($l9 + 2656) & 0xFFFFFFFF;
}
}
