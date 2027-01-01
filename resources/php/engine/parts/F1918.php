<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1918 {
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
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l9 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if ((($l8 > 12))) { goto B20; }
$l10 = (namespace\__loadI64($l1 + 152));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B20; }
$l11 = (namespace\__loadI32($l7 + 344));
if ((($l11 <= 16383))) { goto B19; }
B20:
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B18;
B19:
$l12 = ($l7 + 344) & 0xFFFFFFFF;
namespace\__storeI32($l12, ($l11 + 1) & 0xFFFFFFFF);
if (((((namespace\f386(1231648, $l3)) & 1) === 0))) { goto B40; }
F1900::run(($l9 + 584) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l3 = (namespace\__loadI32($l9 + 584));
$l10 = (namespace\__loadI64($l9 + 592));
F1919::run($l0, (($l10 === 0)) ? 1299072 : $l3, $l10);
if ((((namespace\__loadI64($l9 + 600)) === 0))) { goto B18; }
namespace\f85($l3);
goto B18;
B40:
$t11 = namespace\__loadI32($l3);
$l13 = (namespace\__loadI64($l3 + 16));
$l14 = (int)(($l13 < -6917529027641081856));
$l11 = ($l14) ? $l3 : $t11;
$l15 = 0;
$t13 = namespace\__loadI64($l3 + 8);
$l16 = ($l14) ? (((($l13 >> 56) & 255)) & 31) : $t13;
$l13 = (\is_int($v64 = $l16 + -3) ? $v64 : namespace\__add64($l16, -3));
if ((((2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B62; }
$t15 = ($l13 & 0xFFFFFFFF);
if ($t15 === 0) { goto B68; } elseif ($t15 === 1) { goto B62; } elseif ($t15 === 2) { goto B69; } else { goto B68; }
B69:
if (((namespace\f21($l11, 1059115, 5)))) { goto B62; }
$l17 = (F1894::run($l1, $l2, 1244304, $l4, $l6));
$l18 = (F1894::run($l1, $l2, 1244376, $l5, $l6));
$l4 = (F1894::run($l1, $l2, 1247376, $l4, $l6));
namespace\__storeF64($l0 + 24, (F1894::run($l1, $l2, 1240696, $l5, $l6)));
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l18);
namespace\__storeF64($l0, $l17);
goto B18;
B68:
$l15 = 1;
if (((namespace\f21($l11, 1056916, 3)))) { goto B62; }
$l17 = (F1894::run($l1, $l2, 1244304, $l4, $l6));
$l18 = (F1894::run($l1, $l2, 1244376, $l5, $l6));
F1895::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l2, 1247376, $l4, $l6);
$l19 = (namespace\__loadF64($l9 + 152));
$l10 = (namespace\__loadI64($l9 + 144));
F1895::run(($l9 + 128) & 0xFFFFFFFF, $l1, $l2, 1240696, $l5, $l6);
$l6 = (namespace\__loadF64($l9 + 136));
$l13 = (namespace\__loadI64($l9 + 128));
namespace\__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l19);
namespace\__storeF64($l0 + 8, $l18);
namespace\__storeF64($l0, $l17);
namespace\__storeF64($l0 + 24, (($l13 === 0)) ? $l5 : $l6);
goto B18;
B62:
if (((((namespace\f386(1225592, $l3)) & 1) === 0))) { goto B114; }
namespace\__zero24($l9 + 560);
namespace\__storeI64($l9 + 552, 0);
if ((($l16 !== 6))) { goto B123; }
if (((namespace\f21($l11, 1056768, 6)))) { goto B123; }
$l11 = 1;
$l3 = (F1920::run($l1, $l2, $l12));
goto B122;
B123:
$l3 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 144)) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
$l11 = 0;
B122:
$l12 = ($l8 + 1) & 0xFFFFFFFF;
$l15 = ((($l9 + 440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l20 = 0;
$l21 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 4294967295))) { goto B144; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B113; }
$l2 = ((namespace\__loadI32($l1 + 144)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 26) & 0xFFFFFFFF))) !== 1))) { goto B151; }
if (((((F1899::run($l1, $l3)) & 1) === 0))) { goto B151; }
F869::run(($l9 + 24) & 0xFFFFFFFF, $l1, $l3);
$l16 = (namespace\__loadI64($l9 + 40));
namespace\__storeI64($l9 + 272, $l16);
namespace\__storeI64($l9 + 264, (namespace\__loadI64($l9 + 32)));
namespace\__storeI64($l9 + 256, (namespace\__loadI64($l9 + 24)));
F1742::run($l9, ($l9 + 256) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l9 + 16));
$l22 = (namespace\__loadI64($l9 + 8));
$l8 = (namespace\__loadI32($l9));
if ((($l16 < 1))) { goto B175; }
namespace\f64(($l9 + 256) & 0xFFFFFFFF);
B175:
namespace\__storeI64($l9 + 536, $l22);
namespace\__storeI32($l9 + 532, 0);
namespace\__storeI32($l9 + 528, $l8);
namespace\__storeI64($l9 + 544, $l13);
F1918::run(($l9 + 496) & 0xFFFFFFFF, $l1, $l3, ($l9 + 528) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l12);
if ((($l13 < 1))) { goto B185; }
namespace\f64(($l9 + 528) & 0xFFFFFFFF);
B185:
$l17 = (namespace\__loadF64($l9 + 520));
$l18 = (namespace\__loadF64($l9 + 512));
if ((($l18 > (0.0)))) { goto B192; }
if (((((int)(($l17 > (0.0)))) === 0))) { goto B151; }
B192:
F1897::run(($l9 + 440) & 0xFFFFFFFF, $l1, $l3, 1225568);
if ((((namespace\__loadI328U($l9 + 440)) === 0))) { goto B202; }
namespace\__storeI64($l9 + 488, (namespace\__loadI64($l15 + 16)));
namespace\__storeI64($l9 + 480, (namespace\__loadI64($l15 + 8)));
namespace\__storeI64($l9 + 472, (namespace\__loadI64($l15)));
F1891::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 472) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 488)) < 1))) { goto B213; }
namespace\f64(($l9 + 472) & 0xFFFFFFFF);
B213:
namespace\__copy($__bloodpdfEngineM, ($l9 + 392) & 0xFFFFFFFF, ($l9 + 184) & 0xFFFFFFFF, 48);
$t64 = namespace\__loadF64($l9 + 496);
$t65 = namespace\__loadF64($l9 + 504);
F1561::run(($l9 + 368) & 0xFFFFFFFF, $t64, $t65, $l18, $l17, 0.0, 0.0);
$l3 = (namespace\__loadI32($l9 + 368));
$l13 = (namespace\__loadI64($l9 + 376));
F1565::run(($l9 + 160) & 0xFFFFFFFF, (($l13 === 0)) ? 1299072 : $l3, $l13, ($l9 + 392) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l9 + 384)) === 0))) { goto B228; }
namespace\f85($l3);
B228:
if ((($l20 === 0))) { goto B234; }
namespace\f85($l21);
B234:
$l20 = (namespace\__loadI64($l9 + 176));
$l21 = (namespace\__loadI32($l9 + 160));
$l13 = (namespace\__loadI64($l9 + 168));
F1919::run(($l9 + 336) & 0xFFFFFFFF, (($l13 === 0)) ? 1299072 : $l21, $l13);
goto B201;
B202:
namespace\__storeI64($l9 + 360, (namespace\__loadI64($l9 + 520)));
namespace\__storeI64($l9 + 352, (namespace\__loadI64($l9 + 512)));
namespace\__storeI64($l9 + 344, (namespace\__loadI64($l9 + 504)));
namespace\__storeI64($l9 + 336, (namespace\__loadI64($l9 + 496)));
B201:
F1557::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 552) & 0xFFFFFFFF, ($l9 + 336) & 0xFFFFFFFF, $l14);
namespace\__storeI64($l9 + 576, (namespace\__loadI64($l9 + 208)));
namespace\__storeI64($l9 + 568, (namespace\__loadI64($l9 + 200)));
namespace\__storeI64($l9 + 560, (namespace\__loadI64($l9 + 192)));
namespace\__storeI64($l9 + 552, (namespace\__loadI64($l9 + 184)));
$l14 = 1;
B151:
if (($l11)) { goto B144; }
$l3 = (namespace\__loadI32((($l2 + 8) & 0xFFFFFFFF)));
continue 1;
}
B144:
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l9 + 576)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l9 + 568)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l9 + 560)));
namespace\__storeI64($l0, (namespace\__loadI64($l9 + 552)));
if ((($l20 === 0))) { goto B18; }
namespace\f85($l21);
goto B18;
B114:
if ((($l15 === 0))) { goto B288; }
if (((namespace\f21($l11, 1057957, 3)))) { goto B288; }
F1921::run(($l9 + 304) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI328U($l9 + 304)) === 0))) { goto B288; }
$l13 = (namespace\__loadI64($l9 + 328));
$l3 = ($l9 + 312) & 0xFFFFFFFF;
$l10 = (F1562::run($l1, $l7, 0, $l3));
if ((($l13 < 1))) { goto B303; }
namespace\f64($l3);
B303:
if (((($l10 & 255) !== 1))) { goto B288; }
$l3 = (((($l10 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((F1899::run($l1, $l3)) & 1)) { goto B310; }
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B18;
B310:
$l17 = (F1894::run($l1, $l2, 1244304, $l4, $l6));
$l18 = (F1894::run($l1, $l2, 1244376, $l5, $l6));
F869::run(($l9 + 104) & 0xFFFFFFFF, $l1, $l3);
$l16 = (namespace\__loadI64($l9 + 120));
namespace\__storeI64($l9 + 248, $l16);
namespace\__storeI64($l9 + 240, (namespace\__loadI64($l9 + 112)));
namespace\__storeI64($l9 + 232, (namespace\__loadI64($l9 + 104)));
F1742::run(($l9 + 80) & 0xFFFFFFFF, ($l9 + 232) & 0xFFFFFFFF);
$l10 = (namespace\__loadI64($l9 + 96));
$l13 = (namespace\__loadI64($l9 + 88));
$l11 = (namespace\__loadI32($l9 + 80));
if ((($l16 < 1))) { goto B340; }
namespace\f64(($l9 + 232) & 0xFFFFFFFF);
B340:
namespace\__storeI32($l9 + 284, 0);
namespace\__storeI32($l9 + 280, $l11);
namespace\__storeI64($l9 + 296, $l10);
namespace\__storeI64($l9 + 288, $l13);
$l12 = (int)(($l10 < -6917529027641081856));
if ((((($l12) ? (((($l10 >> 56) & 255)) & 31) : $l13) !== 6))) { goto B349; }
if (((namespace\f21(($l12) ? (($l9 + 280) & 0xFFFFFFFF) : $l11, 1055763, 6)))) { goto B349; }
if ((($l10 < 1))) { goto B356; }
namespace\f64(($l9 + 280) & 0xFFFFFFFF);
B356:
F1895::run(($l9 + 64) & 0xFFFFFFFF, $l1, $l2, 1247376, $l4, $l6);
$l19 = (namespace\__loadF64($l9 + 72));
$l10 = (namespace\__loadI64($l9 + 64));
F1895::run(($l9 + 48) & 0xFFFFFFFF, $l1, $l2, 1240696, $l5, $l6);
$l6 = (namespace\__loadF64($l9 + 56));
$l13 = (namespace\__loadI64($l9 + 48));
namespace\__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l19);
namespace\__storeF64($l0 + 8, $l18);
namespace\__storeF64($l0, $l17);
namespace\__storeF64($l0 + 24, (($l13 === 0)) ? $l5 : $l6);
goto B18;
B349:
F1918::run(($l9 + 184) & 0xFFFFFFFF, $l1, $l3, ($l9 + 280) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l8 + 1) & 0xFFFFFFFF);
if ((($l10 < 1))) { goto B378; }
namespace\f64(($l9 + 280) & 0xFFFFFFFF);
B378:
$l6 = (namespace\__loadF64($l9 + 184));
$l5 = (namespace\__loadF64($l9 + 192));
$l4 = (namespace\__loadF64($l9 + 200));
namespace\__storeF64($l0 + 24, (namespace\__loadF64($l9 + 208)));
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l18 + $l5);
namespace\__storeF64($l0, $l17 + $l6);
goto B18;
B288:
namespace\__zero24($l0 + 8);
namespace\__storeI64($l0, 0);
goto B18;
B113:
namespace\f48(1306029916, 159);
namespace\__trap();
B18:
$__bloodpdfEngineG0 = ($l9 + 608) & 0xFFFFFFFF;
}
}
