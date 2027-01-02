<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1692 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F285::run(($l4 + 368) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = 0;
if (($addr = $l4 + 368) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B11; }
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l4 + 392)));
namespace\__storeI64($l4 + 352, (namespace\__loadI64($l4 + 384)));
namespace\__storeI64($l4 + 344, (namespace\__loadI64($l4 + 376)));
namespace\f65(($l4 + 152) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 168));
$l7 = (namespace\__loadI64($l4 + 160));
$l2 = (namespace\__loadI32($l4 + 156));
$l3 = (namespace\__loadI32($l4 + 152));
if ((((namespace\__loadI64($l4 + 360)) < 1))) { goto B31; }
namespace\f64(($l4 + 344) & 0xFFFFFFFF);
B31:
namespace\__storeI32($l4 + 324, $l2);
namespace\__storeI32($l4 + 320, $l3);
namespace\__storeI64($l4 + 336, $l6);
namespace\__storeI64($l4 + 328, $l7);
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7;
if ((($l7 === 0))) { goto B42; }
if (((((namespace\f923(($l4 + 320) & 0xFFFFFFFF, 1247528)) & 1) === 0))) { goto B41; }
B42:
if ((($l6 < 1))) { goto B11; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
goto B11;
B41:
if (((((namespace\f923(($l4 + 320) & 0xFFFFFFFF, 1227640)) & 1) === 0))) { goto B58; }
namespace\__storeI32($l4 + 204, 0);
namespace\__storeI64($l4 + 216, (($l6 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l4 + 200, (($l6 < -6917529027641081856)) ? (($l4 + 320) & 0xFFFFFFFF) : $l3);
namespace\__storeI64($l4 + 208, $l7);
$l6 = (\is_int($v64 = $l7 + -2) ? $v64 : namespace\__add64($l7, -2));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B56; }
namespace\f574(($l4 + 48) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 256, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 248, (namespace\__loadI64($l4 + 48)));
namespace\f65(($l4 + 24) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 312, $l6);
namespace\__storeI64($l4 + 304, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 296, (namespace\__loadI64($l4 + 24)));
if ((((namespace\__loadI64($l4 + 336)) < 1))) { goto B84; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
B84:
F925::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 16));
$l7 = (namespace\__loadI64($l4 + 8));
if ((($l6 < 1))) { goto B95; }
namespace\f64(($l4 + 296) & 0xFFFFFFFF);
B95:
$l5 = 0;
$l6 = 0;
if ((($l7 !== 1))) { goto B10; }
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l8))[1]) * (0.75))))[1];
goto B57;
B58:
if (((((namespace\f923(($l4 + 320) & 0xFFFFFFFF, 1227592)) & 1) === 0))) { goto B107; }
namespace\__storeI32($l4 + 180, 0);
namespace\__storeI64($l4 + 192, (($l6 === 0)) ? 0 : -5764607523034234880);
namespace\__storeI32($l4 + 176, (($l6 < -6917529027641081856)) ? (($l4 + 320) & 0xFFFFFFFF) : $l3);
namespace\__storeI64($l4 + 184, $l7);
$l6 = (\is_int($v64 = $l7 + -2) ? $v64 : namespace\__add64($l7, -2));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B55; }
namespace\f574(($l4 + 112) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 0, $l6, 1, 2783598063);
namespace\__storeI64($l4 + 240, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l4 + 232, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l4 + 224, (namespace\__loadI64($l4 + 112)));
namespace\f65(($l4 + 88) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l4 + 104));
namespace\__storeI64($l4 + 288, $l7);
namespace\__storeI64($l4 + 280, (namespace\__loadI64($l4 + 96)));
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l4 + 88)));
if ((((namespace\__loadI64($l4 + 336)) < 1))) { goto B133; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
B133:
F925::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l4 + 80));
$l5 = (namespace\__loadI64($l4 + 72));
if ((($l7 < 1))) { goto B10; }
namespace\f64(($l4 + 272) & 0xFFFFFFFF);
goto B10;
B107:
F925::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 144));
$l7 = (namespace\__loadI64($l4 + 136));
if ((((namespace\__loadI64($l4 + 336)) < 1))) { goto B154; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
B154:
$l6 = 0;
if ((($l7 !== 1))) { goto B10; }
$l6 = \unpack('q', \pack('e', ((\unpack('e', \pack('q', $l8))[1]) * (0.75))))[1];
B57:
$l5 = 1;
goto B10;
B56:
namespace\f45(1391799031, 30);
namespace\__trap();
B55:
namespace\f45(1391799031, 54);
namespace\__trap();
B11:
$l6 = 0;
B10:
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
