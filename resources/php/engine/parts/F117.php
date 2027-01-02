<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F117 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l1 & 65535;
if ((($l5 === 65535))) { goto B26; }
if (($l5)) { goto B25; }
namespace\__storeI328($l0 + 1616, 1);
$l6 = 0;
if ((((namespace\__loadI328U($l0 + 1610)) === 0))) { goto B14; }
$l5 = (F74::run($l0, 65533));
if (((($l5 & 65535) === 0))) { goto B38; }
F1328::run(($l4 + 80) & 0xFFFFFFFF, $l0, $l5);
$l7 = (namespace\__loadI64($l4 + 88));
if ((((namespace\__loadI64($l4 + 96)) === 0))) { goto B46; }
namespace\f80((namespace\__loadI6432U($l4 + 80)));
B46:
if ((($l7 === 0))) { goto B37; }
B38:
$l5 = (F74::run($l0, 63));
if (((($l5 & 65535) === 0))) { goto B56; }
F1328::run(($l4 + 56) & 0xFFFFFFFF, $l0, $l5);
$l7 = (namespace\__loadI64($l4 + 64));
if ((((namespace\__loadI64($l4 + 72)) === 0))) { goto B64; }
namespace\f80((namespace\__loadI6432U($l4 + 56)));
B64:
if ((($l7 === 0))) { goto B37; }
B56:
$l5 = 65535;
$l8 = (F74::run($l0, 32));
if (((($l8 & 65535) === 0))) { goto B37; }
F1328::run(($l4 + 32) & 0xFFFFFFFF, $l0, $l8);
$l7 = (namespace\__loadI64($l4 + 40));
if ((((namespace\__loadI64($l4 + 48)) === 0))) { goto B82; }
namespace\f80((namespace\__loadI6432U($l4 + 32)));
B82:
$l5 = (($l7 === 0)) ? $l8 : 4294967295;
B37:
$l8 = 63;
if ((((($l2 + 1) & 0xFFFFFFFF) < 2))) { goto B92; }
if ((((($l2 + 4294901762) & 0xFFFFFFFF) < 2))) { goto B92; }
if ((($l2 === 65279))) { goto B92; }
$l8 = $l2;
B92:
$l5 = (F1329::run($l0, $l5, $l8, $l3));
if (((($l5 & 65535) === 0))) { goto B14; }
$l7 = (namespace\__loadI64($l0 + 1360));
if ((!namespace\__ltu64(($l5 & 65535), $l7))) { goto B24; }
$l9 = (namespace\__loadI32($l0 + 1352));
$l10 = $l5 & 65535;
if (((namespace\__loadI328U((($l9 + $l10) & 0xFFFFFFFF))))) { goto B15; }
if ((((namespace\__loadI64($l0 + 1368)) !== 0))) { goto B115; }
namespace\__store24($l4 + 152, 0, $l7, $l9);
F1330::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l7, 3693084755);
$l9 = (namespace\__loadI32($l4 + 152));
$l7 = (namespace\__loadI64($l4 + 160));
namespace\__store24($l0 + 1352, (namespace\__loadI64($l4 + 168)), $l7, $l9);
B115:
namespace\__storeI328((($l9 + $l10) & 0xFFFFFFFF), 1);
$l0 = (namespace\f69(($l0 + 1304) & 0xFFFFFFFF, 8, 3693084755));
namespace\__storeI3216($l0 + 4, $l5);
namespace\__storeI32($l0, $l8);
goto B15;
B26:
$l6 = (F1329::run($l0, 65535, $l2, $l3));
goto B19;
B25:
$l11 = $l1 & 65535;
$l7 = (namespace\__loadI64($l0 + 1408));
if ((($l7 !== 0))) { goto B146; }
$l8 = (namespace\__loadI3216U($l0 + 772));
$l5 = $l8 & 65535;
if ((($l5 > 4096))) { goto B146; }
if (($l5)) { goto B157; }
$l5 = 0;
$l7 = 0;
goto B156;
B157:
$l7 = $l8 & 65535;
$l5 = ((namespace\f266($l7, 2, 3693084755)) & 0xFFFFFFFF);
B156:
if ((((namespace\__loadI64($l0 + 1416)) === 0))) { goto B168; }
namespace\f80((namespace\__loadI6432U($l0 + 1400)));
B168:
namespace\__store24($l0 + 1400, $l7, $l7, $l5);
B146:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B181; }
$t51 = namespace\__loadI32($l0 + 1400);
$l8 = $l1 & 65535;
$l5 = (namespace\__loadI3216U((($t51 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($l5)) { goto B180; }
goto B21;
B181:
$l8 = $l1 & 65535;
F597::run(($l4 + 16) & 0xFFFFFFFF, ($l0 + 792) & 0xFFFFFFFF, $l8);
$l6 = 0;
$l7 = (namespace\__loadI64($l4 + 16));
$l5 = ((($l7 & 255) === 1)) ? (((((($l7 >> 16) & 281474976710655)) & 0xFFFFFFFF)) | 1) : 0;
if (((($l5 & 1) === 0))) { goto B21; }
$l5 = $l5 >> (16 & 31);
if ((($l5 === 0))) { goto B17; }
B180:
if (((($l3 & 65535) !== 65535))) { goto B20; }
$l11 = (namespace\__loadI64($l0 + 1216));
$l7 = $l5;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B207; }
$l9 = (namespace\__loadI32($l0 + 1208));
$l8 = (namespace\__loadI32((($l9 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l8 !== $l2))) { goto B206; }
goto B22;
B207:
namespace\f48(1846542377, 248);
namespace\__trap();
B206:
if ((($l8 !== 4294967295))) { goto B23; }
if ((((($l2 + 4294840320) & 0xFFFFFFFF) >= 2816))) { goto B226; }
namespace\__storeI328($l0 + 1608, 1);
B226:
if ((((namespace\__loadI64($l0 + 1224)) !== 0))) { goto B231; }
namespace\__store24($l4 + 152, 0, $l11, $l9);
namespace\f579(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$l9 = (namespace\__loadI32($l4 + 152));
$l11 = (namespace\__loadI64($l4 + 160));
namespace\__store24($l0 + 1208, (namespace\__loadI64($l4 + 168)), $l11, $l9);
B231:
namespace\__storeI32((($l9 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
goto B22;
B24:
namespace\f48(1846542377, 136);
namespace\__trap();
B23:
$l6 = (F1329::run($l0, $l1, $l2, 65535));
goto B19;
B22:
$l6 = $l5;
goto B18;
B21:
$l9 = ($l0 + 792) & 0xFFFFFFFF;
$l6 = (F1331::run($l0, $l1, 65535, ((($l3 & 65535) === 65535)) ? $l2 : 4294967295));
F264::run($l9, $l8, $l6 & 65535);
$l7 = (namespace\__loadI64($l0 + 1408));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B267; }
$l5 = (namespace\__loadI32($l0 + 1400));
if ((((namespace\__loadI64($l0 + 1416)) !== 0))) { goto B274; }
namespace\__store24($l4 + 152, 0, $l7, $l5);
F1325::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l7, 3693084755);
$l5 = (namespace\__loadI32($l4 + 152));
$l7 = (namespace\__loadI64($l4 + 160));
namespace\__store24($l0 + 1400, (namespace\__loadI64($l4 + 168)), $l7, $l5);
B274:
namespace\__storeI3216((($l5 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
B267:
namespace\f70($l4, 0, 0, 0, 2, 3693084755);
$l7 = (namespace\__loadI64($l4 + 8));
$l5 = (namespace\__loadI32($l4));
namespace\__storeI3216($l5, $l1);
namespace\__storeI64($l4 + 136, 1);
namespace\__storeI32($l4 + 132, 0);
namespace\__storeI64($l4 + 144, $l7);
namespace\__storeI32($l4 + 128, $l5);
$l7 = 1;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B310; }
$t84 = namespace\__loadI3216U((((namespace\__loadI32($l4 + 128)) + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1328::run(($l4 + 104) & 0xFFFFFFFF, $l0, $t84);
$l7 = (namespace\__loadI64($l4 + 112));
$l13 = (namespace\__loadI32($l4 + 104));
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B309; }
$t88 = namespace\__loadI32($l0 + 872);
$t89 = namespace\__loadI64($l0 + 880);
$l5 = (namespace\__loadI3216U($l8));
if ((((F598::run($l9, $t88, $t89, $l5)) !== -1))) { goto B325; }
$t93 = namespace\__loadI3216U($l0 + 772);
if ((($l5 >= ($t93 & 65535)))) { goto B325; }
$l10 = (F1331::run($l0, $l5, 65535, 4294967295));
F264::run($l9, $l5, $l10 & 65535);
$l11 = (namespace\__loadI64($l0 + 1408));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B339; }
$l14 = (namespace\__loadI32($l0 + 1400));
if ((((namespace\__loadI64($l0 + 1416)) !== 0))) { goto B346; }
namespace\__store24($l4 + 152, 0, $l11, $l14);
F1325::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$l14 = (namespace\__loadI32($l4 + 152));
$l11 = (namespace\__loadI64($l4 + 160));
namespace\__store24($l0 + 1400, (namespace\__loadI64($l4 + 168)), $l11, $l14);
B346:
namespace\__storeI3216((($l14 + (($l5 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
B339:
namespace\__storeI3216((namespace\f69(($l4 + 128) & 0xFFFFFFFF, 2, 3693084755)), $l5);
B325:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = ($l8 + 2) & 0xFFFFFFFF;
continue 1;
}
B310:
if ((((namespace\__loadI64($l4 + 144)) === 0))) { goto B375; }
namespace\f80((namespace\__loadI6432U($l4 + 128)));
B375:
if (((($l3 & 65535) === 65535))) { goto B19; }
goto B20;
B309:
if ((((namespace\__loadI64($l4 + 120)) === 0))) { goto B386; }
namespace\f80($l13);
B386:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l7 = (namespace\__loadI64($l4 + 136));
continue 1;
}
B20:
$l6 = (F1329::run($l0, $l1, $l2, $l3));
B19:
if (($l6 & 65535)) { goto B401; }
$l6 = 0;
goto B17;
B401:
$l7 = $l6 & 65535;
B18:
$l11 = (namespace\__loadI64($l0 + 1360));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B16; }
$l5 = (namespace\__loadI32($l0 + 1352));
$l8 = $l6 & 65535;
if (((namespace\__loadI328U((($l5 + $l8) & 0xFFFFFFFF))))) { goto B17; }
if ((((($l2 + 1) & 0xFFFFFFFF) < 2))) { goto B421; }
if ((((($l2 + 4294901762) & 0xFFFFFFFF) < 2))) { goto B421; }
if ((($l2 === 57344))) { goto B421; }
if ((($l2 === 65279))) { goto B421; }
if ((((namespace\__loadI64($l0 + 1368)) !== 0))) { goto B419; }
namespace\__store24($l4 + 152, 0, $l11, $l5);
F1330::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$l5 = (namespace\__loadI32($l4 + 152));
$l7 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l0 + 1368, (namespace\__loadI64($l4 + 168)));
namespace\__storeI64($l0 + 1360, $l7);
namespace\__storeI32($l0 + 1356, 0);
goto B420;
B421:
if ((((namespace\__loadI328U($l0 + 1611)) !== 1))) { goto B17; }
$l2 = 8203;
if ((((namespace\__loadI64($l0 + 1368)) !== 0))) { goto B419; }
namespace\__store24($l4 + 152, 0, $l11, $l5);
F1330::run(($l4 + 152) & 0xFFFFFFFF, $l11, $l11, 3693084755);
$l5 = (namespace\__loadI32($l4 + 152));
$l7 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l0 + 1368, (namespace\__loadI64($l4 + 168)));
namespace\__storeI64($l0 + 1360, $l7);
namespace\__storeI32($l0 + 1356, 0);
B420:
namespace\__storeI32($l0 + 1352, $l5);
B419:
namespace\__storeI328((($l5 + $l8) & 0xFFFFFFFF), 1);
$l5 = (namespace\f69(($l0 + 1304) & 0xFFFFFFFF, 8, 3693084755));
namespace\__storeI3216($l5 + 4, $l6);
namespace\__storeI32($l5, $l2);
B17:
namespace\__storeI328($l0 + 1616, 1);
goto B14;
B16:
namespace\f48(1846542377, 420);
namespace\__trap();
B15:
$l6 = $l5;
B14:
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
return $l6;
}
}
