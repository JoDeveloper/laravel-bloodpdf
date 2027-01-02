<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F317 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l2 = ($__bloodpdfEngineG0 - 1952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__copy($__bloodpdfEngineM, ($l2 + 464) & 0xFFFFFFFF, 1238816, 464);
F1790::run(($l2 + 464) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l2, ($l2 + 464) & 0xFFFFFFFF, 464);
F1790::run($l2);
F352::run(($l2 + 464) & 0xFFFFFFFF);
$l3 = (namespace\__loadI328U($l2 + 462));
$l4 = (namespace\__loadI328U($l2 + 461));
$l5 = (namespace\__loadI328U($l2 + 460));
$l6 = (namespace\__loadI328U($l2 + 459));
$l7 = (namespace\__loadI328U($l2 + 458));
$l8 = (namespace\__loadI328U($l2 + 457));
$l9 = (namespace\__loadI328U($l2 + 456));
namespace\__storeI64($l2 + 1368, (namespace\__loadI64($l2 + 384)));
namespace\__storeI64($l2 + 1376, (namespace\__loadI64($l2 + 392)));
namespace\__storeI64($l2 + 1384, (namespace\__loadI64($l2 + 400)));
namespace\__storeI64($l2 + 1360, (namespace\__loadI64($l2 + 424)));
namespace\__storeI64($l2 + 1352, (namespace\__loadI64($l2 + 416)));
namespace\__storeI64($l2 + 1344, (namespace\__loadI64($l2 + 408)));
namespace\__copy($__bloodpdfEngineM, ($l2 + 1216) & 0xFFFFFFFF, $l2, 128);
namespace\__copy($__bloodpdfEngineM, ($l2 + 1088) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l2 + 960) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF, 128);
namespace\__storeI328($l2 + 935, $l9 & 1);
namespace\__storeI328($l2 + 934, $l8 & 1);
namespace\__storeI328($l2 + 933, $l7 & 1);
namespace\__storeI328($l2 + 932, $l6 & 1);
namespace\__storeI328($l2 + 931, $l5 & 1);
namespace\__storeI328($l2 + 930, $l4 & 1);
namespace\__storeI64($l2 + 952, (namespace\__loadI64($l2 + 448)));
namespace\__storeI64($l2 + 944, (namespace\__loadI64($l2 + 440)));
namespace\__storeI64($l2 + 936, (namespace\__loadI64($l2 + 432)));
$l10 = $l3 & 1;
$l11 = ((($l2 + 1864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = ((($l2 + 1464) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l13 = ((($l2 + 1464) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l1 + 8));
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l14))) { goto B78; }
$l9 = ((namespace\__loadI32($l1)) + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l16 = ($l9 + 80) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l16)) === 0))) { goto B83; }
namespace\__storeI328($l2 + 931, 0);
$l10 = 1;
B83:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l17 = ($l9 + 72) & 0xFFFFFFFF;
F2002::run(($l2 + 1864) & 0xFFFFFFFF, $l9);
if ((((namespace\__loadI328U($l2 + 1864)) === 0))) { continue 1; }
$l3 = (namespace\__loadI32($l2 + 1872));
$l18 = (namespace\__loadI64($l2 + 1880));
F2517::run($l11, ($l2 + 935) & 0xFFFFFFFF, ($l2 + 934) & 0xFFFFFFFF, ($l2 + 933) & 0xFFFFFFFF, ($l2 + 932) & 0xFFFFFFFF, ($l2 + 931) & 0xFFFFFFFF, ($l2 + 930) & 0xFFFFFFFF);
$l19 = (\is_int($v64 = $l18 + -1) ? $v64 : namespace\__add64($l18, -1));
if (((($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B104; }
$l20 = (namespace\__loadI32($l2 + 1376));
namespace\__copy($__bloodpdfEngineM, ($l2 + 1608) & 0xFFFFFFFF, ($l3 + (((($l19 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 128);
F2518::run(($l2 + 1608) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l2 + 1736) & 0xFFFFFFFF, ($l2 + 1608) & 0xFFFFFFFF, 128);
$l8 = ($l9 + 24) & 0xFFFFFFFF;
$l21 = (namespace\__loadI64($l9 + 32));
$l5 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = namespace\__mul32((($l19 & 0xFFFFFFFF)), 56);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = $l19;
if ((($l21 === $l22))) { goto B122; }
$l6 = (namespace\__loadI32($l8));
$l3 = ($l6 + $l4) & 0xFFFFFFFF;
$l5 = (namespace\f66($l3, 1241568)) | $l5;
$l19 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t32 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l19 < -6917529027641081856));
$l19 = ($l7) ? (((($l19 >> 56) & 255)) & 31) : $t32;
if ((($l19 === 9))) { goto B134; }
if ((($l19 !== 14))) { goto B133; }
$t35 = namespace\__loadI32($l3);
if ((((namespace\f21(($l7) ? $l3 : $t35, 1058380, 14)) === 0))) { goto B121; }
goto B133;
B134:
$t38 = namespace\__loadI32($l3);
if ((((namespace\f21(($l7) ? $l3 : $t38, 1053988, 9)) === 0))) { goto B121; }
B133:
$l19 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l4 = ($l4 + 56) & 0xFFFFFFFF;
if (((namespace\f325(((($l6 + $l4) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, 1238696)) & 1)) { goto B121; }
continue 1;
}
B122:
$l22 = (namespace\__loadI64($l9 + 32));
$l19 = 0;
$l3 = 4294967240;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 !== $l19))) { goto B170; }
$l19 = $l22;
goto B167;
B170:
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
$t45 = namespace\__loadI32($l8);
$l3 = ($l3 + 56) & 0xFFFFFFFF;
if (((((F421::run(($t45 + $l3) & 0xFFFFFFFF, 1248800)) & 1) === 0))) { continue 1; }
break;
}
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
B167:
$l4 = (int)((($l19 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)));
if ((($l18 !== 1))) { goto B189; }
if ((((namespace\__loadI64($l2 + 1816)) !== 0))) { goto B189; }
if ((((namespace\__loadI64($l2 + 1840)) === 0))) { goto B188; }
B189:
$l3 = 0;
$l19 = (namespace\__loadI64($l2 + 1768));
goto B187;
B188:
$l3 = 0;
$l22 = (namespace\__loadI64($l2 + 1768));
if ((((namespace\__loadI64($l16)) === 0))) { goto B207; }
$l19 = $l22;
goto B187;
B207:
$l19 = 1;
if ((((1 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B187; }
$t58 = ($l22 & 0xFFFFFFFF);
if ($t58 === 0) { goto B219; } elseif ($t58 === 1) { goto B218; } else { goto B219; }
B219:
$l19 = 0;
$l22 = (namespace\__loadI64($l2 + 1792));
if (((((int)(($l22 === 0))) === 0))) { goto B217; }
$l3 = 1;
goto B187;
B218:
$l22 = (namespace\__loadI64($l2 + 1752));
$t62 = namespace\__loadI64($l2 + 1744);
if (((((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t62) !== 0))) { goto B187; }
$l3 = (int)(((namespace\__loadI64($l2 + 1792)) === 0));
goto B187;
B217:
$l21 = (namespace\__loadI64($l2 + 1752));
$t66 = namespace\__loadI64($l2 + 1744);
$l3 = ((int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t66) === 0))) & ((int)(($l22 === 1)));
B187:
namespace\__copy($__bloodpdfEngineM, ($l2 + 1464) & 0xFFFFFFFF, $l11, 80);
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l13, (namespace\__loadI64($l8)));
F2366::run($l13);
namespace\__storeI64($l12, (namespace\__loadI64($l17)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l17 + 8)));
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l17 + 16)));
$l22 = (namespace\__loadI64($l9 + 96));
F2361::run($l12);
namespace\__storeI328($l2 + 1603, $l3);
namespace\__storeI328($l2 + 1602, $l4);
namespace\__storeI328($l2 + 1601, $l5 & 1);
namespace\__storeI328($l2 + 1600, 0);
namespace\__storeI64($l2 + 1592, $l22);
$t74 = namespace\f69(($l2 + 1368) & 0xFFFFFFFF, 144, 2296586169);
namespace\__copy($__bloodpdfEngineM, $t74, ($l2 + 1464) & 0xFFFFFFFF, 144);
if ((($l19 === 0))) { goto B269; }
$l3 = (namespace\__loadI32($l2 + 1760));
namespace\__storeI64($l2 + 1440, (namespace\__loadI64($l3)));
namespace\__storeI64($l2 + 1448, (namespace\__loadI64($l3 + 8)));
$l19 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l2 + 1456, $l19);
if ((($l19 > 0))) { goto B282; }
if ((($l19 !== -5764607523034234880))) { goto B281; }
B282:
namespace\f115(($l2 + 1440) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l2 + 1456));
B281:
F2519::run(($l2 + 1736) & 0xFFFFFFFF);
$t83 = namespace\__loadI32($l2 + 1440);
$t84 = namespace\__loadI32($l2 + 1444);
$t85 = namespace\__loadI64($l2 + 1448);
F2520::run(($l2 + 1216) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t83, $t84, $t85, $l19, $l20);
continue 2;
B269:
if ((((namespace\__loadI64($l2 + 1792)) === 0))) { goto B299; }
$l3 = (namespace\__loadI32($l2 + 1784));
namespace\__storeI64($l2 + 1416, (namespace\__loadI64($l3)));
namespace\__storeI64($l2 + 1424, (namespace\__loadI64($l3 + 8)));
$l19 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l2 + 1432, $l19);
if ((($l19 > 0))) { goto B313; }
if ((($l19 !== -5764607523034234880))) { goto B312; }
B313:
namespace\f115(($l2 + 1416) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l2 + 1432));
B312:
F2519::run(($l2 + 1736) & 0xFFFFFFFF);
$t95 = namespace\__loadI32($l2 + 1416);
$t96 = namespace\__loadI32($l2 + 1420);
$t97 = namespace\__loadI64($l2 + 1424);
F2520::run(($l2 + 1088) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t95, $t96, $t97, $l19, $l20);
continue 2;
B299:
$l19 = (namespace\__loadI64($l2 + 1752));
$t99 = namespace\__loadI64($l2 + 1744);
if (((((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $t99) === 0))) { goto B330; }
$l19 = (namespace\__loadI64($l2 + 1752));
namespace\__storeI64($l2 + 1408, $l19);
namespace\__storeI64($l2 + 1400, (namespace\__loadI64($l2 + 1744)));
namespace\__storeI64($l2 + 1392, (namespace\__loadI64($l2 + 1736)));
if ((($l19 > 0))) { goto B344; }
if ((($l19 !== -5764607523034234880))) { goto B343; }
B344:
namespace\f115(($l2 + 1392) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l2 + 1408));
B343:
F2519::run(($l2 + 1736) & 0xFFFFFFFF);
$t107 = namespace\__loadI32($l2 + 1392);
$t108 = namespace\__loadI32($l2 + 1396);
$t109 = namespace\__loadI64($l2 + 1400);
F2520::run(($l2 + 960) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t107, $t108, $t109, $l19, $l20);
continue 2;
B330:
F2519::run(($l2 + 1736) & 0xFFFFFFFF);
namespace\__storeI32((namespace\f69(($l2 + 936) & 0xFFFFFFFF, 4, 2296586169)), $l20);
continue 2;
B121:
$l19 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l10 = 1;
continue 1;
}
B104:
break;
}
namespace\f45(1148293084, 71);
namespace\__trap();
B78:
namespace\__storeI64($l0 + 400, (namespace\__loadI64($l2 + 1384)));
namespace\__storeI64($l0 + 392, (namespace\__loadI64($l2 + 1376)));
namespace\__storeI64($l0 + 384, (namespace\__loadI64($l2 + 1368)));
namespace\__storeI64($l0 + 408, (namespace\__loadI64($l2 + 1344)));
namespace\__storeI64($l0 + 416, (namespace\__loadI64($l2 + 1352)));
namespace\__storeI64($l0 + 424, (namespace\__loadI64($l2 + 1360)));
namespace\__copy($__bloodpdfEngineM, $l0, ($l2 + 1216) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l0 + 128) & 0xFFFFFFFF, ($l2 + 1088) & 0xFFFFFFFF, 128);
namespace\__copy($__bloodpdfEngineM, ($l0 + 256) & 0xFFFFFFFF, ($l2 + 960) & 0xFFFFFFFF, 128);
namespace\__storeI328($l0 + 462, $l10);
namespace\__storeI64($l0 + 448, (namespace\__loadI64($l2 + 952)));
namespace\__storeI64($l0 + 440, (namespace\__loadI64($l2 + 944)));
namespace\__storeI64($l0 + 432, (namespace\__loadI64($l2 + 936)));
namespace\__storeI328($l0 + 461, (namespace\__loadI328U($l2 + 930)));
namespace\__storeI328($l0 + 460, (namespace\__loadI328U($l2 + 931)));
namespace\__storeI328($l0 + 459, (namespace\__loadI328U($l2 + 932)));
namespace\__storeI328($l0 + 458, (namespace\__loadI328U($l2 + 933)));
namespace\__storeI328($l0 + 457, (namespace\__loadI328U($l2 + 934)));
namespace\__storeI328($l0 + 456, (namespace\__loadI328U($l2 + 935)));
$__bloodpdfEngineG0 = ($l2 + 1952) & 0xFFFFFFFF;
}
}
