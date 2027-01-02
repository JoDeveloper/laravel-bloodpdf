<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2190 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 48) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 136, $l3);
$l4 = (namespace\__loadI64($l2 + 56));
namespace\__storeI64($l2 + 128, $l4);
namespace\__storeI64($l2 + 120, (namespace\__loadI64($l2 + 48)));
if (((namespace\f923(($l2 + 120) & 0xFFFFFFFF, 1227640)) & 1)) { goto B21; }
$l4 = (namespace\__loadI64($l2 + 136));
namespace\__storeI64($l2 + 88, $l4);
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l2 + 72, (namespace\__loadI64($l2 + 120)));
if ((($l4 <= 0))) { goto B20; }
goto B19;
B21:
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
$l5 = (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2));
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B36; }
namespace\f67(($l2 + 24) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 0, $l5);
namespace\__storeI64($l2 + 88, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l2 + 72, (namespace\__loadI64($l2 + 24)));
if ((($l3 < 1))) { goto B16; }
goto B17;
B36:
namespace\f45(1219215623, 11);
namespace\__trap();
B20:
if ((($l4 !== -5764607523034234880))) { goto B18; }
B19:
namespace\f115(($l2 + 72) & 0xFFFFFFFF);
B18:
if ((($l3 < 1))) { goto B16; }
B17:
namespace\f64(($l2 + 120) & 0xFFFFFFFF);
B16:
namespace\__storeI64($l2 + 112, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2 + 72)));
F925::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\__loadI64($l2 + 8));
if ((((namespace\__loadI64($l2 + 112)) < 1))) { goto B76; }
namespace\f64(($l2 + 96) & 0xFFFFFFFF);
B76:
$l1 = ((int)(($l4 === 1))) & ((int)(((\unpack('e', \pack('q', $l3))[1]) >= (0.0))));
namespace\__storeI64($l0 + 8, ($l1) ? $l3 : 0);
namespace\__storeI64($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
}
}
