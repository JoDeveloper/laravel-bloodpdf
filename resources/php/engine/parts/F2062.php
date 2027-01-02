<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2062 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__zero24($l5 + 152);
namespace\__storeI64($l5 + 144, 0);
$l6 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
if (((((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t1) === 0))) { goto B14; }
F285::run(($l5 + 144) & 0xFFFFFFFF, $l1, $l2, $l3);
if (((namespace\__loadI328U($l5 + 144)))) { goto B13; }
namespace\__storeI64($l5 + 204, 0);
namespace\__storeI32($l5 + 200, 1098293);
namespace\__storeI64($l5 + 212, 0);
namespace\__storeI32($l5 + 220, 0);
goto B12;
B14:
$l6 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l5 + 216, $l6);
namespace\__storeI64($l5 + 208, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l5 + 200, (namespace\__loadI64($l4)));
if ((($l6 > 0))) { goto B37; }
if ((($l6 !== -5764607523034234880))) { goto B12; }
B37:
namespace\f115(($l5 + 200) & 0xFFFFFFFF);
goto B12;
B13:
namespace\__storeI64($l5 + 216, (namespace\__loadI64($l5 + 168)));
namespace\__storeI64($l5 + 208, (namespace\__loadI64($l5 + 160)));
namespace\__storeI64($l5 + 200, (namespace\__loadI64($l5 + 152)));
B12:
namespace\__storeI64($l5 + 312, (namespace\__loadI64($l5 + 216)));
namespace\__storeI64($l5 + 304, (namespace\__loadI64($l5 + 208)));
namespace\__storeI64($l5 + 296, (namespace\__loadI64($l5 + 200)));
namespace\f65(($l5 + 72) & 0xFFFFFFFF, ($l5 + 296) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 88));
$l7 = (namespace\__loadI64($l5 + 80));
$l4 = (namespace\__loadI32($l5 + 76));
$l3 = (namespace\__loadI32($l5 + 72));
if ((((namespace\__loadI64($l5 + 312)) < 1))) { goto B68; }
namespace\f64(($l5 + 296) & 0xFFFFFFFF);
B68:
namespace\__storeI64($l5 + 288, $l6);
namespace\__storeI64($l5 + 280, $l7);
namespace\__storeI32($l5 + 276, $l4);
namespace\__storeI32($l5 + 272, $l3);
if (((((namespace\f66(($l5 + 272) & 0xFFFFFFFF, 1241304)) & 1) === 0))) { goto B80; }
$l8 = (($l6 >> 56) & 255);
$l4 = (int)(($l6 < -6917529027641081856));
if ((namespace\__ltu64((($l4) ? ($l8 & 30) : $l7), 2))) { goto B80; }
namespace\__storeI32($l5 + 124, 0);
namespace\__storeI64($l5 + 136, (($l6 === 0)) ? 0 : -5764607523034234880);
$l6 = ($l4) ? ($l8 & 31) : $l7;
namespace\__storeI64($l5 + 128, $l6);
namespace\__storeI32($l5 + 120, ($l4) ? (($l5 + 272) & 0xFFFFFFFF) : $l3);
namespace\f574(($l5 + 8) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, 1, $l6, 0, 3460364709);
$l7 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l5 + 248, $l7);
$l6 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 264, $l6);
$l8 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l5 + 256, $l8);
namespace\__storeI64($l5 + 192, $l6);
namespace\__storeI64($l5 + 176, $l7);
namespace\__storeI64($l5 + 184, $l8);
if ((($l6 > 0))) { goto B107; }
if ((($l6 !== -5764607523034234880))) { goto B106; }
B107:
namespace\f115(($l5 + 176) & 0xFFFFFFFF);
B106:
if ((($l6 < 1))) { goto B115; }
namespace\f64(($l5 + 248) & 0xFFFFFFFF);
B115:
if ((((namespace\__loadI64($l5 + 288)) < 1))) { goto B79; }
namespace\f64(($l5 + 272) & 0xFFFFFFFF);
goto B79;
B80:
F1118::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 272) & 0xFFFFFFFF, 1241304);
if (((((int)(((namespace\__loadI64($l5 + 56)) === 0))) === 0))) { goto B128; }
$l9 = (namespace\__loadI64($l5 + 64));
$l7 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if (((((int)(($l7 === 0))) === 0))) { goto B127; }
namespace\f45(1730182354, 41);
namespace\__trap();
B128:
$l6 = 0;
$l3 = 0;
$l4 = 1098293;
if ((((namespace\__loadI64($l5 + 288)) < 1))) { goto B143; }
namespace\f64(($l5 + 272) & 0xFFFFFFFF);
$l6 = 0;
B143:
$l7 = 0;
goto B78;
B127:
$l6 = (namespace\__loadI64($l5 + 288));
$t40 = namespace\__loadI64($l5 + 280);
$l3 = (int)(($l6 < -6917529027641081856));
$l8 = ($l3) ? (((($l6 >> 56) & 255)) & 31) : $t40;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B153; }
namespace\__storeI64($l5 + 104, $l8);
namespace\__storeI32($l5 + 100, 0);
namespace\__storeI64($l5 + 112, (($l6 === 0)) ? 0 : -5764607523034234880);
$t42 = namespace\__loadI32($l5 + 272);
namespace\__storeI32($l5 + 96, ($l3) ? (($l5 + 272) & 0xFFFFFFFF) : $t42);
namespace\f574(($l5 + 32) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF, (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1)), $l8, 0, 3460364709);
$l7 = (namespace\__loadI64($l5 + 32));
namespace\__storeI64($l5 + 224, $l7);
$l6 = (namespace\__loadI64($l5 + 48));
namespace\__storeI64($l5 + 240, $l6);
$l8 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 232, $l8);
namespace\__storeI64($l5 + 192, $l6);
namespace\__storeI64($l5 + 176, $l7);
namespace\__storeI64($l5 + 184, $l8);
if ((($l6 > 0))) { goto B180; }
if ((($l6 !== -5764607523034234880))) { goto B179; }
B180:
namespace\f115(($l5 + 176) & 0xFFFFFFFF);
B179:
if ((($l6 < 1))) { goto B188; }
namespace\f64(($l5 + 224) & 0xFFFFFFFF);
B188:
if ((((namespace\__loadI64($l5 + 288)) < 1))) { goto B79; }
namespace\f64(($l5 + 272) & 0xFFFFFFFF);
goto B79;
B153:
if ((($l6 < 1))) { goto B199; }
namespace\f64(($l5 + 272) & 0xFFFFFFFF);
B199:
namespace\__storeI64($l5 + 180, 0);
namespace\__storeI32($l5 + 176, 1098293);
namespace\__storeI64($l5 + 188, 0);
namespace\__storeI32($l5 + 196, 0);
B79:
$l7 = (namespace\__loadI64($l5 + 192));
$l6 = (namespace\__loadI64($l5 + 184));
$l3 = (namespace\__loadI32($l5 + 180));
$l4 = (namespace\__loadI32($l5 + 176));
B78:
namespace\__storeI32($l0, $l4);
namespace\__storeI32($l0 + 4, $l3);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 320) & 0xFFFFFFFF;
}
}
