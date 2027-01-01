<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F287 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l25 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 24, 0);
$l6 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 32, 0);
$l7 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 40, 0);
namespace\__storeI64($l4 + 2112, $l7);
namespace\__storeI64($l4 + 2104, $l6);
namespace\__storeI64($l4 + 2096, $l5);
F254::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF);
$l8 = ((($l4 + 136) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 136)))) { goto B43; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 2408) & 0xFFFFFFFF, $l8, 792);
$l7 = (namespace\__loadI64($l1 + 32));
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = ($l8 + 14) & 0xFFFFFFFF;
if ((($l9 < $l8))) { goto B40; }
namespace\f65(($l4 + 112) & 0xFFFFFFFF, $l2);
$l5 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 2136, $l5);
$l6 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 2128, $l6);
namespace\__storeI64($l4 + 2120, (namespace\__loadI64($l4 + 112)));
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((($l5 < 1))) { goto B64; }
namespace\f64(($l4 + 2120) & 0xFFFFFFFF);
B64:
$l10 = (int)(($l6 === 0));
if (($l10)) { goto B42; }
namespace\f65(($l4 + 88) & 0xFFFFFFFF, $l2);
namespace\__storeI64($l4 + 2160, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 2152, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 2144, (namespace\__loadI64($l4 + 88)));
if ((((namespace\__loadI64($l2 + 16)) < 1))) { goto B79; }
namespace\f64($l2);
B79:
namespace\__zero24($l2);
goto B41;
B43:
$l11 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l8)));
if ((((namespace\__loadI64($l2 + 16)) < 1))) { goto B97; }
namespace\f64($l2);
B97:
namespace\__zero24($l2);
namespace\__storeI328($l0, 1);
goto B39;
B42:
if ((((namespace\__loadI64($l2 + 16)) < 1))) { goto B109; }
namespace\f64($l2);
B109:
namespace\__zero24($l2);
$l5 = (namespace\__loadI64($l4 + 2512));
$t25 = namespace\__loadI64($l4 + 2504);
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t25) === 0))) { goto B118; }
$l5 = (namespace\__loadI64($l4 + 2512));
namespace\__storeI64($l4 + 2160, $l5);
namespace\__storeI64($l4 + 2152, (namespace\__loadI64($l4 + 2504)));
namespace\__storeI64($l4 + 2144, (namespace\__loadI64($l4 + 2496)));
if ((($l5 > 0))) { goto B131; }
if ((($l5 !== -5764607523034234880))) { goto B41; }
B131:
namespace\f73(($l4 + 2144) & 0xFFFFFFFF);
goto B41;
B118:
namespace\__store24($l4 + 2144, 0, 10, 1057012);
B41:
namespace\__storeI64($l4 + 2400, (namespace\__loadI64($l4 + 2160)));
namespace\__storeI64($l4 + 2392, (namespace\__loadI64($l4 + 2152)));
namespace\__storeI64($l4 + 2384, (namespace\__loadI64($l4 + 2144)));
F288::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 2384) & 0xFFFFFFFF);
$l12 = 0;
namespace\__storeI32($l4 + 2364, 0);
namespace\__storeI64($l4 + 2376, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 2368, (namespace\__loadI64($l4 + 72)));
namespace\__storeI32($l4 + 2360, (namespace\__loadI32($l4 + 64)));
if (((((namespace\__loadI328U($l4 + 2416)) & 1) === 0))) { goto B161; }
$l13 = 1;
goto B160;
B161:
$l13 = 1;
if (((F289::run(($l4 + 2360) & 0xFFFFFFFF)) & 1)) { goto B160; }
$l13 = 0;
$l12 = (F290::run(($l4 + 2360) & 0xFFFFFFFF));
B160:
$l14 = (namespace\__loadI3216U($l2 + 56));
if ((($l14 === 0))) { goto B177; }
if ((($l6 !== 0))) { goto B176; }
if ((($l14 !== 400))) { goto B176; }
if (((namespace\__loadI3216U($l2 + 58)) & 65535)) { goto B176; }
B177:
$l14 = (namespace\__loadI3216U($l4 + 3184));
B176:
$l11 = (namespace\__loadI328U($l2 + 60));
$l8 = (namespace\__loadI328U($l4 + 3190));
$l15 = 0;
namespace\__fill($__bloodpdfEngineM, ($l4 + 2232) & 0xFFFFFFFF, 0, 128);
F291::run(($l4 + 2232) & 0xFFFFFFFF, 0, 0);
$l5 = 0;
namespace\f75(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$l16 = (namespace\__loadI64($l4 + 56));
$l17 = (namespace\__loadI32($l4 + 48));
namespace\__storeI3216($l17, 0);
$l18 = ($l11) ? $l11 : (($l8 & 1) ? 1 : $l11);
$l6 = 0;
$l19 = 0;
if ((((namespace\__loadI328U($l4 + 3192)) !== 1))) { goto B210; }
$l5 = 9025;
$l15 = ((F292::run(9025, 2, 962019231)) & 0xFFFFFFFF);
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI3216($l8, 32768);
$l8 = ($l8 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 !== 0))) { continue 1; }
break;
}
$l6 = 256;
$l19 = ((namespace\f267(256, 8, 962019231)) & 0xFFFFFFFF);
$l5 = 9025;
B210:
$l3 = $l3 & 1;
$l8 = ($l1 + 24) & 0xFFFFFFFF;
$l12 = $l12 & 1;
$l10 = ($l10) ? $l18 : $l11;
F293::run(($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, $l7);
$l18 = (namespace\__loadI328U($l4 + 2168));
if ((($l18 !== 1))) { goto B237; }
$t61 = namespace\f74(($l1 + 48) & 0xFFFFFFFF, 56, 962019231);
namespace\__copy($__bloodpdfEngineM, $t61, ($l4 + 2176) & 0xFFFFFFFF, 56);
B237:
$l11 = (namespace\__loadI3216U($l2 + 58));
namespace\f75(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$l7 = (namespace\__loadI64($l4 + 40));
$l1 = (namespace\__loadI32($l4 + 32));
namespace\__storeI3216($l1, 65535);
namespace\f75(($l4 + 16) & 0xFFFFFFFF, 0, 0, 0, 4, 962019231);
$l20 = (namespace\__loadI64($l4 + 24));
$l21 = (namespace\__loadI32($l4 + 16));
namespace\__storeI32($l21, 0);
namespace\f75($l4, 0, 0, 0, 1, 962019231);
$l22 = (namespace\__loadI64($l4 + 8));
$l23 = (namespace\__loadI32($l4));
namespace\__storeI328($l23, 0);
$l24 = (namespace\f267(128, 2, 962019231));
namespace\__fill($__bloodpdfEngineM, ($l4 + 1984) & 0xFFFFFFFF, 0, 57);
namespace\__fill($__bloodpdfEngineM, ($l4 + 1856) & 0xFFFFFFFF, 0, 128);
namespace\__storeI64($l4 + 2064, (namespace\__loadI64($l4 + 2376)));
namespace\__storeI64($l4 + 2056, (namespace\__loadI64($l4 + 2368)));
namespace\__storeI64($l4 + 2048, (namespace\__loadI64($l4 + 2360)));
namespace\__storeI64($l4 + 2072, (namespace\__loadI64($l4 + 2384)));
namespace\__storeI64($l4 + 2080, (namespace\__loadI64($l4 + 2392)));
namespace\__storeI64($l4 + 2088, (namespace\__loadI64($l4 + 2400)));
$l25 = (namespace\__loadF64($l2 + 48));
namespace\__copy($__bloodpdfEngineM, ($l4 + 936) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, 792);
namespace\__copy($__bloodpdfEngineM, ((($l4 + 936) & 0xFFFFFFFF) + 792) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 128);
$l8 = (namespace\f74($l8, 1624, 962019231));
namespace\__copy($__bloodpdfEngineM, $l8, ($l4 + 936) & 0xFFFFFFFF, 1160);
namespace\__store24($l8 + 1208, $l20, 1, $l21);
namespace\__store24($l8 + 1184, $l7, 1, $l1);
namespace\__store24($l8 + 1160, $l16, 1, $l17);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1232) & 0xFFFFFFFF, 0, 120);
namespace\__storeI64($l8 + 1400, 0);
namespace\__storeI64($l8 + 1392, 128);
namespace\__storeI64($l8 + 1384, 128);
namespace\__storeI32($l8 + 1380, 0);
namespace\__storeI6432($l8 + 1376, $l24);
namespace\__store24($l8 + 1352, $l22, 1, $l23);
namespace\__storeI64($l8 + 1408, 0);
namespace\__storeI64($l8 + 1416, 0);
namespace\__store24($l8 + 1448, $l6, $l6, $l19);
namespace\__store24($l8 + 1424, $l5, $l5, $l15);
namespace\__fill($__bloodpdfEngineM, ($l8 + 1472) & 0xFFFFFFFF, 0, 120);
namespace\__storeI328($l8 + 1616, 0);
namespace\__storeI328($l8 + 1615, $l3);
namespace\__storeI328($l8 + 1614, $l12);
namespace\__storeI328($l8 + 1613, $l13);
namespace\__storeI328($l8 + 1612, $l10);
namespace\__storeI3216($l8 + 1610, 0);
namespace\__storeI328($l8 + 1609, $l18);
namespace\__storeI328($l8 + 1608, 0);
$l2 = $l14 & 65535;
namespace\__storeI3216($l8 + 1606, (($l11 > $l2)) ? $l11 : $l2);
namespace\__storeI3216($l8 + 1604, $l14);
namespace\__storeI32($l8 + 1600, $l9);
namespace\__storeF64($l8 + 1592, $l25);
namespace\__storeI32($l0 + 8, $l9);
namespace\__storeI328($l0, 0);
goto B39;
B40:
namespace\f45(481009615, 6);
namespace\__trap();
B39:
$__bloodpdfEngineG0 = ($l4 + 3200) & 0xFFFFFFFF;
}
}
