<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F257 {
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
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l1 + 32));
if (((($l5 ^ \PHP_INT_MIN) < (128 ^ \PHP_INT_MIN)))) { goto B29; }
F258::run($l2);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 64);
namespace\__store24($l0 + 8, 0, 44, 1089621);
namespace\__storeI328($l0, 1);
goto B28;
B29:
$l6 = (namespace\__loadI64($l1 + 96));
if (((($l6 ^ \PHP_INT_MIN) < (134217728 ^ \PHP_INT_MIN)))) { goto B43; }
F258::run($l2);
namespace\__fill($__bloodpdfEngineM, $l2, 0, 64);
namespace\__store24($l0 + 8, 0, 54, 1090287);
namespace\__storeI328($l0, 1);
goto B28;
B43:
$l7 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 24, 0);
$l8 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 32, 0);
$l9 = (namespace\__loadI64($l2 + 40));
namespace\__storeI64($l2 + 40, 0);
namespace\__storeI64($l4 + 2112, $l9);
namespace\__storeI64($l4 + 2104, $l8);
namespace\__storeI64($l4 + 2096, $l7);
$l7 = (\is_int($v64 = 134217728 - $l6) ? $v64 : namespace\__sub64(134217728, $l6));
F259::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF, (((67108864 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l7 : 67108864);
$l10 = ($l4 + 144) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 136)))) { goto B73; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 2408) & 0xFFFFFFFF, $l10, 792);
$l8 = (namespace\__loadI64($l4 + 2456));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B72; }
F260::run(($l4 + 2408) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 16)) < 1))) { goto B83; }
namespace\f64($l2);
B83:
namespace\__zero24($l2);
namespace\__store24($l0 + 8, 0, 54, 1090287);
namespace\__storeI328($l0, 1);
goto B28;
B73:
$l1 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l10)));
if ((((namespace\__loadI64($l2 + 16)) < 1))) { goto B106; }
namespace\f64($l2);
B106:
namespace\__zero24($l2);
namespace\__storeI328($l0, 1);
goto B28;
B72:
namespace\f65(($l4 + 112) & 0xFFFFFFFF, $l2);
$l7 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 2136, $l7);
$l9 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 2128, $l9);
namespace\__storeI64($l4 + 2120, (namespace\__loadI64($l4 + 112)));
$l9 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l9;
if ((($l7 < 1))) { goto B128; }
namespace\f64(($l4 + 2120) & 0xFFFFFFFF);
B128:
$l11 = (int)(($l9 === 0));
if (($l11)) { goto B134; }
namespace\f65(($l4 + 88) & 0xFFFFFFFF, $l2);
namespace\__storeI64($l4 + 2160, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 2152, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 2144, (namespace\__loadI64($l4 + 88)));
if ((((namespace\__loadI64($l2 + 16)) < 1))) { goto B145; }
namespace\f64($l2);
B145:
namespace\__zero24($l2);
goto B133;
B134:
if ((((namespace\__loadI64($l2 + 16)) < 1))) { goto B156; }
namespace\f64($l2);
B156:
namespace\__zero24($l2);
$l7 = (namespace\__loadI64($l4 + 2512));
$t31 = namespace\__loadI64($l4 + 2504);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t31) === 0))) { goto B165; }
$l7 = (namespace\__loadI64($l4 + 2512));
namespace\__storeI64($l4 + 2160, $l7);
namespace\__storeI64($l4 + 2152, (namespace\__loadI64($l4 + 2504)));
namespace\__storeI64($l4 + 2144, (namespace\__loadI64($l4 + 2496)));
if ((($l7 > 0))) { goto B178; }
if ((($l7 !== -5764607523034234880))) { goto B133; }
B178:
namespace\f115(($l4 + 2144) & 0xFFFFFFFF);
goto B133;
B165:
namespace\__store24($l4 + 2144, 0, 10, 1057439);
B133:
namespace\__storeI64($l4 + 2400, (namespace\__loadI64($l4 + 2160)));
namespace\__storeI64($l4 + 2392, (namespace\__loadI64($l4 + 2152)));
namespace\__storeI64($l4 + 2384, (namespace\__loadI64($l4 + 2144)));
F261::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 2384) & 0xFFFFFFFF);
$l12 = 0;
namespace\__storeI32($l4 + 2364, 0);
namespace\__storeI64($l4 + 2376, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 2368, (namespace\__loadI64($l4 + 72)));
namespace\__storeI32($l4 + 2360, (namespace\__loadI32($l4 + 64)));
if (((((namespace\__loadI328U($l4 + 2416)) & 1) === 0))) { goto B208; }
$l13 = 1;
goto B207;
B208:
$l13 = 1;
if (((F262::run(($l4 + 2360) & 0xFFFFFFFF)) & 1)) { goto B207; }
$l13 = 0;
$l12 = (F263::run(($l4 + 2360) & 0xFFFFFFFF));
B207:
$l14 = (namespace\__loadI3216U($l2 + 56));
if ((($l14 === 0))) { goto B224; }
if ((($l9 !== 0))) { goto B223; }
if ((($l14 !== 400))) { goto B223; }
if (((namespace\__loadI3216U($l2 + 58)) & 65535)) { goto B223; }
B224:
$l14 = (namespace\__loadI3216U($l4 + 3184));
B223:
$l15 = (namespace\__loadI328U($l2 + 60));
$l16 = (namespace\__loadI328U($l4 + 3190));
$l17 = 0;
namespace\__fill($__bloodpdfEngineM, ($l4 + 2232) & 0xFFFFFFFF, 0, 128);
F264::run(($l4 + 2232) & 0xFFFFFFFF, 0, 0);
$l7 = 0;
namespace\f70(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$l18 = (namespace\__loadI64($l4 + 56));
$l19 = (namespace\__loadI32($l4 + 48));
namespace\__storeI3216($l19, 0);
$l9 = 0;
$l20 = 0;
if ((((namespace\__loadI328U($l4 + 3192)) !== 1))) { goto B256; }
$l7 = 9025;
$l17 = ((F265::run(9025, 2, 962019231)) & 0xFFFFFFFF);
$l10 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI3216($l10, 32768);
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((($l7 !== 0))) { continue 1; }
break;
}
$l9 = 256;
$l20 = ((namespace\f266(256, 8, 962019231)) & 0xFFFFFFFF);
$l7 = 9025;
B256:
F267::run(($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, $l5);
$l21 = (namespace\__loadI328U($l4 + 2168));
if ((($l21 !== 1))) { goto B279; }
$t67 = namespace\f69(($l1 + 48) & 0xFFFFFFFF, 56, 962019231);
namespace\__copy($__bloodpdfEngineM, $t67, ($l4 + 2176) & 0xFFFFFFFF, 56);
$l6 = (namespace\__loadI64($l1 + 96));
B279:
$l8 = (\is_int($v64 = $l6 + $l8) ? $v64 : namespace\__add64($l6, $l8));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B289; }
namespace\f45(481009615, 193);
namespace\__trap();
B289:
namespace\__storeI64($l1 + 96, $l8);
$l22 = (namespace\__loadI3216U($l2 + 58));
namespace\f70(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$l6 = (namespace\__loadI64($l4 + 40));
$l23 = (namespace\__loadI32($l4 + 32));
namespace\__storeI3216($l23, 65535);
namespace\f70(($l4 + 16) & 0xFFFFFFFF, 0, 0, 0, 4, 962019231);
$l8 = (namespace\__loadI64($l4 + 24));
$l24 = (namespace\__loadI32($l4 + 16));
namespace\__storeI32($l24, 0);
namespace\f70($l4, 0, 0, 0, 1, 962019231);
$l25 = (namespace\__loadI64($l4 + 8));
$l26 = (namespace\__loadI32($l4));
namespace\__storeI328($l26, 0);
$l27 = (namespace\f266(128, 2, 962019231));
namespace\__fill($__bloodpdfEngineM, ($l4 + 1984) & 0xFFFFFFFF, 0, 57);
namespace\__fill($__bloodpdfEngineM, ($l4 + 1856) & 0xFFFFFFFF, 0, 128);
namespace\__storeI64($l4 + 2064, (namespace\__loadI64($l4 + 2376)));
namespace\__storeI64($l4 + 2056, (namespace\__loadI64($l4 + 2368)));
namespace\__storeI64($l4 + 2048, (namespace\__loadI64($l4 + 2360)));
namespace\__storeI64($l4 + 2072, (namespace\__loadI64($l4 + 2384)));
namespace\__storeI64($l4 + 2080, (namespace\__loadI64($l4 + 2392)));
namespace\__storeI64($l4 + 2088, (namespace\__loadI64($l4 + 2400)));
$l28 = (namespace\__loadF64($l2 + 48));
namespace\__copy($__bloodpdfEngineM, ($l4 + 936) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, 792);
namespace\__copy($__bloodpdfEngineM, ((($l4 + 936) & 0xFFFFFFFF) + 792) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 128);
$l10 = (namespace\f69(($l1 + 24) & 0xFFFFFFFF, 1624, 962019231));
namespace\__copy($__bloodpdfEngineM, $l10, ($l4 + 936) & 0xFFFFFFFF, 1160);
namespace\__store24($l10 + 1208, $l8, 1, $l24);
namespace\__store24($l10 + 1184, $l6, 1, $l23);
namespace\__store24($l10 + 1160, $l18, 1, $l19);
namespace\__fill($__bloodpdfEngineM, ($l10 + 1232) & 0xFFFFFFFF, 0, 120);
namespace\__storeI64($l10 + 1400, 0);
namespace\__storeI64($l10 + 1392, 128);
namespace\__storeI64($l10 + 1384, 128);
namespace\__storeI32($l10 + 1380, 0);
namespace\__storeI6432($l10 + 1376, $l27);
namespace\__store24($l10 + 1352, $l25, 1, $l26);
namespace\__storeI64($l10 + 1408, 0);
namespace\__storeI64($l10 + 1416, 0);
namespace\__store24($l10 + 1448, $l9, $l9, $l20);
namespace\__store24($l10 + 1424, $l7, $l7, $l17);
namespace\__fill($__bloodpdfEngineM, ($l10 + 1472) & 0xFFFFFFFF, 0, 120);
namespace\__storeI328($l10 + 1616, 0);
namespace\__storeI328($l10 + 1615, $l3 & 1);
namespace\__storeI328($l10 + 1614, $l12 & 1);
namespace\__storeI328($l10 + 1613, $l13);
namespace\__storeI328($l10 + 1612, ($l11) ? (($l15 & 255) ? $l15 : (($l16 & 1) ? 1 : $l15)) : $l15);
namespace\__storeI3216($l10 + 1610, 0);
namespace\__storeI328($l10 + 1609, $l21);
namespace\__storeI328($l10 + 1608, 0);
$l2 = $l14 & 65535;
namespace\__storeI3216($l10 + 1606, (($l22 > $l2)) ? $l22 : $l2);
namespace\__storeI3216($l10 + 1604, $l14);
$l2 = ((($l5 & 0xFFFFFFFF)) + 14) & 0xFFFFFFFF;
namespace\__storeI32($l10 + 1600, $l2);
namespace\__storeF64($l10 + 1592, $l28);
namespace\__storeI32($l0 + 8, $l2);
namespace\__storeI328($l0, 0);
B28:
$__bloodpdfEngineG0 = ($l4 + 3200) & 0xFFFFFFFF;
}
}
