<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1691 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F285::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1247936);
$l4 = 0;
if (($addr = $l3 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B11; }
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 232)));
namespace\__storeI64($l3 + 192, (namespace\__loadI64($l3 + 224)));
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 216)));
namespace\f65(($l3 + 64) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 80));
$l6 = (namespace\__loadI64($l3 + 72));
$l1 = (namespace\__loadI32($l3 + 68));
$l2 = (namespace\__loadI32($l3 + 64));
if ((((namespace\__loadI64($l3 + 200)) < 1))) { goto B31; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B31:
namespace\__storeI64($l3 + 176, $l5);
namespace\__storeI64($l3 + 168, $l6);
namespace\__storeI32($l3 + 164, $l1);
namespace\__storeI32($l3 + 160, $l2);
if (((((namespace\f923(($l3 + 160) & 0xFFFFFFFF, 1247528)) & 1) === 0))) { goto B42; }
$l7 = (($l5 >> 56) & 255);
$l1 = (int)(($l5 < -6917529027641081856));
if ((namespace\__ltu64(1, (($l1) ? ($l7 & 30) : $l6)))) { goto B41; }
B42:
if ((($l5 < 1))) { goto B11; }
namespace\f64(($l3 + 160) & 0xFFFFFFFF);
goto B11;
B41:
namespace\__storeI32($l3 + 92, 0);
namespace\__storeI64($l3 + 104, (($l5 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l3 + 88, ($l1) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
$l5 = ($l1) ? ($l7 & 31) : $l6;
namespace\__storeI64($l3 + 96, $l5);
namespace\f574(($l3 + 40) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, 0, (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1)), 1, 3779974415);
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l3 + 56)));
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 40)));
namespace\f65(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l3 + 152, $l5);
namespace\__storeI64($l3 + 144, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l3 + 136, (namespace\__loadI64($l3 + 16)));
if ((((namespace\__loadI64($l3 + 176)) < 1))) { goto B76; }
namespace\f64(($l3 + 160) & 0xFFFFFFFF);
B76:
F925::run($l3, ($l3 + 136) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l3 + 8));
$l7 = (namespace\__loadI64($l3));
if ((($l5 < 1))) { goto B87; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
B87:
$l4 = 0;
$l5 = 0;
if ((($l7 !== 1))) { goto B10; }
$l2 = (int)(((\unpack('e', \pack('q', $l6))[1]) > (0.0)));
$l5 = ($l2) ? $l6 : 0;
$l4 = $l2;
goto B10;
B11:
$l5 = 0;
B10:
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
