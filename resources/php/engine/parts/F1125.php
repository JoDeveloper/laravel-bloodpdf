<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1125 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0;
$l13 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
namespace\__zero24($l13 + 312);
namespace\__storeI64($l13 + 304, 0);
$l14 = (namespace\__loadI64($l1 + 736));
$l15 = $l3;
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B25; }
$l16 = ((namespace\__loadI32($l1 + 728)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l13 + 448) & 0xFFFFFFFF, $l16, $l6);
F144::run(($l13 + 416) & 0xFFFFFFFF, $l16);
F551::run(($l13 + 384) & 0xFFFFFFFF, $l16, $l6);
$l17 = (namespace\__loadF64($l13 + 464));
$l18 = (namespace\__loadF64($l13 + 448));
$l19 = (namespace\__loadF64($l13 + 416));
$l20 = (namespace\__loadF64($l13 + 432));
$l21 = (namespace\__loadF64($l13 + 472));
$l22 = (namespace\__loadF64($l13 + 456));
$l23 = (namespace\__loadF64($l13 + 440));
$l24 = (namespace\__loadF64($l13 + 424));
$l25 = (($l21 + $l22) + $l23) + $l24;
if (((($l9 & 255) === 0))) { goto B54; }
$l6 = 0.0;
$l10 = $l10 - $l25;
if (((((int)(($l10 >= (0.0)))) === 0))) { goto B53; }
$l6 = $l10;
if ((($l10 != (0.0)))) { goto B53; }
$l6 = 0.0;
goto B53;
B54:
namespace\f552(($l13 + 16) & 0xFFFFFFFF, ($l16 + 1448) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l13 + 16)) !== 1))) { goto B68; }
$t16 = namespace\__loadI328U((($l16 + 3037) & 0xFFFFFFFF));
$t17 = namespace\__loadI64($l13 + 24);
$t18 = F553::run($t16, \unpack('e', \pack('q', $t17))[1], $l22, $l21, $l24, $l23);
$l6 = (F554::run($l16, $t18, $l6, $l22, $l21, $l24, $l23));
goto B53;
B68:
$l10 = 0.0;
$l26 = 0.0;
$t20 = namespace\__loadF64($l13 + 408);
$t21 = namespace\__loadF64($l13 + 392);
$l27 = (($l6 - $l25) - $t20) - $t21;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B81; }
$l26 = $l27;
if ((($l27 != (0.0)))) { goto B81; }
$l26 = 0.0;
B81:
$l28 = (namespace\__loadI64($l5 + 16));
$t25 = namespace\__loadI64($l5 + 8);
if (((((($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t25) === 0))) { goto B92; }
F1545::run(($l13 + 32) & 0xFFFFFFFF, $l2, $l5, $l16);
$l10 = (namespace\__loadF64($l13 + 40));
B92:
if ((($l10 < $l26))) { goto B102; }
if ((($l10 == $l26))) { goto B105; }
$l10 = $l26;
goto B102;
B105:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
B102:
$l6 = (F554::run($l16, $l10, $l6, $l22, $l21, $l24, $l23));
B53:
namespace\__zero24($l13 + 360);
$l28 = (namespace\__loadI64($l5 + 16));
$t32 = namespace\__loadI64($l5 + 8);
if (((((int)((((($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t32) === 0))) === 0))) { goto B120; }
$l23 = 0.0;
goto B119;
B120:
namespace\__zero24($l13 + 336);
F1216::run(($l13 + 336) & 0xFFFFFFFF, $l2, $l5, $l16, $l3, $l4, $l8);
F1217::run(($l13 + 304) & 0xFFFFFFFF, $l1, $l2, ($l13 + 336) & 0xFFFFFFFF, $l23 + $l21, $l19 + $l18, $l6, $l3, 1299392, 0);
namespace\__storeI64($l13 + 376, (namespace\__loadI64($l13 + 320)));
namespace\__storeI64($l13 + 368, (namespace\__loadI64($l13 + 312)));
namespace\__storeI64($l13 + 360, (namespace\__loadI64($l13 + 304)));
$l23 = (namespace\__loadF64($l13 + 328));
namespace\f154(0, 0, 0);
$l14 = (namespace\__loadI64($l1 + 736));
B119:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B24; }
$l16 = ($l13 + 168) & 0xFFFFFFFF;
$l5 = ($l13 + 136) & 0xFFFFFFFF;
$l21 = (($l18 + $l17) + $l19) + $l20;
$l9 = ((namespace\__loadI32($l1 + 728)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((($l11 & 255) === 0))) { goto B154; }
$l18 = 0.0;
$l19 = $l12 - $l21;
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B153; }
$l18 = $l19;
if ((($l19 != (0.0)))) { goto B153; }
$l18 = 0.0;
goto B153;
B154:
namespace\f552($l13, ($l9 + 1472) & 0xFFFFFFFF, $l7);
if ((((namespace\__loadI64($l13)) !== 1))) { goto B168; }
$t46 = namespace\__loadI328U((($l9 + 3037) & 0xFFFFFFFF));
$t47 = namespace\__loadI64($l13 + 8);
$t48 = F1191::run($t46, \unpack('e', \pack('q', $t47))[1], $l18, $l17, $l19, $l20);
$l18 = (F1124::run($l9, $t48, $l7, $l18, $l17, $l19, $l20));
goto B153;
B168:
if (((((int)(($l6 > (0.0)))) === 0))) { goto B179; }
$l10 = (namespace\__loadF64($l9 + 2928));
if (((((int)(($l10 > (0.001)))) === 0))) { goto B179; }
$l10 = namespace\__fdiv($l6, $l10);
if ((($l23 > $l10))) { goto B179; }
if ((($l10 != $l10))) { goto B179; }
if ((($l23 == $l10))) { goto B191; }
$l23 = $l10;
goto B179;
B191:
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
B179:
$l18 = (F1124::run($l9, $l23, $l7, $l18, $l17, $l19, $l20));
B153:
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l13 + 472)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l13 + 464)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l13 + 456)));
namespace\__storeI64($l5, (namespace\__loadI64($l13 + 448)));
namespace\__storeI64($l16, (namespace\__loadI64($l13 + 416)));
namespace\__storeI64($l16 + 8, (namespace\__loadI64($l13 + 424)));
namespace\__storeI64($l16 + 16, (namespace\__loadI64($l13 + 432)));
namespace\__storeI64($l16 + 24, (namespace\__loadI64($l13 + 440)));
namespace\__storeI64($l13 + 104, (namespace\__loadI64($l13 + 384)));
namespace\__storeI64($l13 + 112, (namespace\__loadI64($l13 + 392)));
namespace\__storeI64($l13 + 120, (namespace\__loadI64($l13 + 400)));
namespace\__storeI64($l13 + 128, (namespace\__loadI64($l13 + 408)));
$l16 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l13 + 104) & 0xFFFFFFFF));
namespace\__storeI64($l13 + 80, 0);
namespace\__storeI64($l13 + 72, 0);
namespace\__storeF64($l13 + 96, $l21 + $l18);
namespace\__storeF64($l13 + 88, $l25 + $l6);
F146::run(($l13 + 200) & 0xFFFFFFFF, 0, ($l13 + 72) & 0xFFFFFFFF, $l3, $l16, 0, 0, ($l13 + 360) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l9 + 3036)) === 0))) { goto B233; }
if ((((namespace\__loadI32($l9 + 2984)) === 2294967296))) { goto B233; }
$l14 = (F148::run(($l13 + 200) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
$l15 = (namespace\__loadI64($l1 + 4112));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B23; }
$l3 = (namespace\__loadI32($l1 + 4104));
$l16 = (namespace\__loadI32($l9 + 2984));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B250; }
namespace\__store24($l13 + 32, 0, $l15, $l3);
namespace\f149(($l13 + 32) & 0xFFFFFFFF, $l15, $l15, 2292641235);
$l3 = (namespace\__loadI32($l13 + 32));
$l15 = (namespace\__loadI64($l13 + 40));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l13 + 48)), $l15, $l3);
B250:
namespace\__storeI32((((($l3 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l16);
B233:
F962::run($l1, $l2, ($l13 + 200) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, $l0, ($l13 + 200) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l13 + 480) & 0xFFFFFFFF;
return;
B25:
namespace\f48(1146320617, 1);
namespace\__trap();
B24:
namespace\f48(1146320617, 160);
namespace\__trap();
B23:
namespace\f48(1146320617, 263);
namespace\__trap();
}
}
