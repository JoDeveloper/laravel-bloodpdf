<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2025 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F726::run(($l3 + 208) & 0xFFFFFFFF, $l0, $l1, $l2);
if (($addr = $l3 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B10; }
namespace\__storeI64($l3 + 200, (namespace\__loadI64($l3 + 232)));
namespace\__storeI64($l3 + 192, (namespace\__loadI64($l3 + 224)));
namespace\__storeI64($l3 + 184, (namespace\__loadI64($l3 + 216)));
namespace\f65(($l3 + 64) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 80));
$l5 = (namespace\__loadI64($l3 + 72));
$l1 = (namespace\__loadI32($l3 + 68));
$l2 = (namespace\__loadI32($l3 + 64));
if ((((namespace\__loadI64($l3 + 200)) < 1))) { goto B30; }
namespace\f64(($l3 + 184) & 0xFFFFFFFF);
B30:
namespace\__storeI32($l3 + 164, $l1);
namespace\__storeI32($l3 + 160, $l2);
namespace\__storeI64($l3 + 176, $l4);
namespace\__storeI64($l3 + 168, $l5);
$l6 = 0;
$l7 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5;
if ((($l7 !== 0))) { goto B41; }
if ((($l4 < 1))) { goto B9; }
namespace\f64(($l3 + 160) & 0xFFFFFFFF);
goto B9;
B41:
$l0 = (namespace\f66(($l3 + 160) & 0xFFFFFFFF, 1233672));
if (($l0 & 1)) { goto B51; }
if (((((namespace\f66(($l3 + 160) & 0xFFFFFFFF, 1236120)) & 1) === 0))) { goto B50; }
B51:
namespace\__storeI64($l3 + 96, $l7);
namespace\__storeI32($l3 + 92, 0);
namespace\__storeI64($l3 + 104, (($l4 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l3 + 88, (($l4 < -6917529027641081856)) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
namespace\f581(($l3 + 40) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, 1, $l7, 1, 2383992483);
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l3 + 56)));
namespace\__storeI64($l3 + 120, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 40)));
namespace\f65(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 32));
$l5 = (namespace\__loadI64($l3 + 24));
$l1 = (namespace\__loadI32($l3 + 20));
$l2 = (namespace\__loadI32($l3 + 16));
if ((((namespace\__loadI64($l3 + 176)) < 1))) { goto B50; }
namespace\f64(($l3 + 160) & 0xFFFFFFFF);
B50:
namespace\__storeI32($l3 + 140, $l1);
namespace\__storeI32($l3 + 136, $l2);
namespace\__storeI64($l3 + 152, $l4);
namespace\__storeI64($l3 + 144, $l5);
$l6 = 0;
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B90; }
if ((($l4 < 1))) { goto B9; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
goto B9;
B90:
F2027::run($l3, ($l3 + 136) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 8));
$l6 = (namespace\__loadI64($l3));
if ((($l4 < 1))) { goto B103; }
namespace\f64(($l3 + 136) & 0xFFFFFFFF);
B103:
if ((($l6 !== 1))) { goto B10; }
$l4 = ((($l5 ^ \PHP_INT_MIN) < (2000000000 ^ \PHP_INT_MIN))) ? $l5 : 2000000000;
$l6 = ((($l0 & 1) ? ((\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4))) : $l4) << (32 & 63)) | 1;
goto B9;
B10:
$l6 = 0;
B9:
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
return $l6;
}
}
