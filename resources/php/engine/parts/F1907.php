<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1907 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65(($l3 + 104) & 0xFFFFFFFF, $l0);
$l4 = (namespace\__loadI64($l3 + 120));
namespace\__storeI64($l3 + 144, $l4);
namespace\__storeI64($l3 + 136, (namespace\__loadI64($l3 + 112)));
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l3 + 104)));
F887::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 96));
namespace\__storeI64($l3 + 192, $l5);
$l6 = (namespace\__loadI64($l3 + 88));
namespace\__storeI64($l3 + 184, $l6);
namespace\__storeI64($l3 + 176, (namespace\__loadI64($l3 + 80)));
$l7 = $l5;
if ((($l4 < 1))) { goto B38; }
namespace\f64(($l3 + 128) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 192));
$l6 = (namespace\__loadI64($l3 + 184));
B38:
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l6) !== 0))) { goto B48; }
$l0 = 1;
if ((($l5 < 1))) { goto B47; }
namespace\f64(($l3 + 176) & 0xFFFFFFFF);
goto B47;
B48:
F1028::run(($l3 + 152) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF, 44);
if ((($l5 < 1))) { goto B58; }
namespace\f64(($l3 + 176) & 0xFFFFFFFF);
B58:
$l8 = (namespace\__loadI64($l3 + 168));
$l9 = (namespace\__loadI64($l3 + 160));
$l10 = (namespace\__loadI32($l3 + 152));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l9))) { goto B77; }
namespace\f65(($l3 + 56) & 0xFFFFFFFF, ($l10 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 72));
namespace\__storeI64($l3 + 264, $l4);
namespace\__storeI64($l3 + 256, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 248, (namespace\__loadI64($l3 + 56)));
F887::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 312, $l7);
$l5 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 304, $l5);
namespace\__storeI64($l3 + 296, (namespace\__loadI64($l3 + 32)));
if ((($l4 < 1))) { goto B97; }
namespace\f64(($l3 + 248) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 312));
$l5 = (namespace\__loadI64($l3 + 304));
B97:
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B108; }
if ((($l7 >= 1))) { goto B107; }
goto B73;
B108:
namespace\f934(($l3 + 200) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l3 + 216));
$l0 = (namespace\__loadI32($l3 + 200));
$l5 = (namespace\__loadI64($l3 + 208));
if ((($l5 !== 0))) { goto B106; }
namespace\f325($l0, 0, $l11);
if ((((namespace\__loadI64($l3 + 312)) < 1))) { goto B73; }
B107:
namespace\f64(($l3 + 296) & 0xFFFFFFFF);
goto B73;
B106:
$l12 = 0;
$l7 = (namespace\__loadI64($l0 + 16));
$t34 = namespace\__loadI64($l0 + 8);
$l13 = (int)(($l7 < -6917529027641081856));
$l7 = namespace\__add64((($l13) ? (((($l7 >> 56) & 255)) & 31) : $t34), -3);
if ((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B75; }
$t36 = ($l7 & 0xFFFFFFFF);
if ($t36 === 0) { goto B140; } elseif ($t36 === 1) { goto B76; } else { goto B140; }
B140:
$t37 = namespace\__loadI32($l0);
$l14 = (namespace\f21(($l13) ? $l0 : $t37, 1050904, 3));
if ((($l5 === 1))) { goto B75; }
$l13 = 0;
if (($l14)) { goto B74; }
$l13 = (namespace\f66(($l0 + 24) & 0xFFFFFFFF, 1236392)) ^ 1;
$l12 = $l13;
goto B74;
B77:
namespace\f325($l10, $l9, $l8);
$l0 = 0;
goto B47;
B76:
$t42 = namespace\__loadI32($l0);
$l13 = (int)(((namespace\__loadI32((($l13) ? $l0 : $t42))) === 2037149295));
goto B74;
B75:
$l13 = 0;
B74:
$l7 = $l13 & 1;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B170; }
$l14 = $l13 & 1;
$l13 = ($l0 + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\f66($l13, 1236392)) & 1)) { goto B170; }
$l4 = (namespace\__loadI64($l13 + 16));
$l15 = ((($l4 >> 56) & 255)) & 31;
$l16 = (namespace\__loadI64($l13 + 8));
$l17 = (int)(($l4 < -6917529027641081856));
if ((((($l17) ? $l15 : $l16) !== 3))) { goto B179; }
$t50 = namespace\__loadI32($l13);
if ((((namespace\f21(($l17) ? $l13 : $t50, 1050904, 3)) === 0))) { goto B170; }
B179:
if ((((namespace\__loadI64($l3 + 312)) < 1))) { goto B193; }
namespace\f64(($l3 + 296) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l13 + 16));
$l15 = ((($l4 >> 56) & 255)) & 31;
$l16 = (namespace\__loadI64($l13 + 8));
B193:
$l17 = (int)(($l4 < -6917529027641081856));
$l4 = namespace\__add64((($l17) ? $l15 : $l16), -3);
if ((((2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B204; }
$t58 = ($l4 & 0xFFFFFFFF);
if ($t58 === 0) { goto B209; } elseif ($t58 === 1) { goto B204; } elseif ($t58 === 2) { goto B210; } else { goto B209; }
B210:
$t59 = namespace\__loadI32($l13);
if (((namespace\f21(($l17) ? $l13 : $t59, 1051139, 5)))) { goto B204; }
goto B169;
B209:
$t62 = namespace\__loadI32($l13);
if ((((namespace\f21(($l17) ? $l13 : $t62, 1055928, 3)) === 0))) { goto B169; }
B204:
$l18 = 0;
goto B168;
B170:
namespace\f325($l0, $l5, $l11);
$l0 = (F994::run(($l3 + 296) & 0xFFFFFFFF, $l1, $l2, 12.0, 0, 1, 0));
if ((((namespace\__loadI64($l3 + 312)) < 1))) { goto B231; }
namespace\f64(($l3 + 296) & 0xFFFFFFFF);
if (($l0 & 1)) { goto B73; }
goto B72;
B231:
if (($l0 & 1)) { goto B73; }
goto B72;
B169:
$l18 = 1;
B168:
$l15 = ($l14) ? 2 : 1;
if ((!(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B247; }
$l13 = ($l0 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l4 = (namespace\__loadI64($l13 + 16));
$t72 = namespace\__loadI64($l13 + 8);
$l14 = (int)(($l4 < -6917529027641081856));
if ((((($l14) ? (((($l4 >> 56) & 255)) & 31) : $t72) !== 3))) { goto B251; }
$t74 = namespace\__loadI32($l13);
$l15 = ((namespace\f21(($l14) ? $l13 : $t74, 1059702, 3))) ? $l15 : ($l7 | 2);
B251:
if ((!(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B247; }
namespace\__zero24($l3 + 272);
$l14 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 24);
$l7 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l7))) { goto B270; }
if ((!(($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B275; }
namespace\f99(($l3 + 272) & 0xFFFFFFFF, 32);
B275:
$l13 = ($l0 + $l14) & 0xFFFFFFFF;
$t79 = namespace\__loadI32($l13);
$l4 = (namespace\__loadI64((($l13 + 16) & 0xFFFFFFFF)));
$l17 = (int)(($l4 < -6917529027641081856));
$t81 = namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF));
namespace\f98(($l3 + 272) & 0xFFFFFFFF, ($l17) ? $l13 : $t79, ($l17) ? (((($l4 >> 56) & 255)) & 31) : $t81);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 1;
}
B270:
namespace\f325($l0, $l5, $l11);
$l0 = (namespace\__loadI32($l3 + 272));
$l7 = (namespace\__loadI64($l3 + 280));
F682::run(($l3 + 8) & 0xFFFFFFFF, (($l7 === 0)) ? 1299392 : $l0, $l7);
$l7 = (namespace\__loadI64($l3 + 24));
namespace\__storeI64($l3 + 240, $l7);
namespace\__storeI64($l3 + 232, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l3 + 224, (namespace\__loadI64($l3 + 8)));
if ((((namespace\__loadI64($l3 + 288)) === 0))) { goto B305; }
namespace\f85($l0);
B305:
$l0 = (F994::run(($l3 + 224) & 0xFFFFFFFF, $l1, $l2, 12.0, 0, 1, 0));
if ((($l7 < 1))) { goto B246; }
namespace\f64(($l3 + 224) & 0xFFFFFFFF);
goto B246;
B247:
namespace\f325($l0, $l5, $l11);
$l0 = 1;
B246:
if (((($l12 & 1) === ($l18 & $l0)))) { goto B72; }
B73:
namespace\f325($l10, $l9, $l8);
$l0 = 1;
goto B47;
B72:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B47:
$__bloodpdfEngineG0 = ($l3 + 320) & 0xFFFFFFFF;
return $l0;
}
}
