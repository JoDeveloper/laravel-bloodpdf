<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2149 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 56) & 0xFFFFFFFF, $l0);
$l3 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 120, $l3);
$l4 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 112, $l4);
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l2 + 56)));
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4;
if ((($l4 !== 0))) { goto B17; }
if ((($l3 < 1))) { goto B16; }
namespace\f64(($l2 + 104) & 0xFFFFFFFF);
goto B16;
B17:
if (((namespace\f888(($l2 + 104) & 0xFFFFFFFF, 1230088)) & 1)) { goto B28; }
F890::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 48));
$l3 = (namespace\__loadI64($l2 + 40));
if ((((namespace\__loadI64($l2 + 120)) >= 1))) { goto B27; }
goto B26;
B28:
$l3 = (\is_int($v64 = $l4 + -2) ? $v64 : namespace\__add64($l4, -2));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
namespace\f67(($l2 + 16) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, 0, $l3);
$l3 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 96, $l3);
namespace\__storeI64($l2 + 88, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l2 + 16)));
if ((((namespace\__loadI64($l2 + 120)) < 1))) { goto B54; }
namespace\f64(($l2 + 104) & 0xFFFFFFFF);
B54:
F890::run($l2, ($l2 + 80) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 8));
$l5 = (namespace\__loadI64($l2));
if ((($l3 < 1))) { goto B65; }
namespace\f64(($l2 + 80) & 0xFFFFFFFF);
B65:
$l1 = (($l5 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l4))[1]);
goto B16;
B42:
namespace\f45(61489255, 19);
namespace\__trap();
B27:
namespace\f64(($l2 + 104) & 0xFFFFFFFF);
B26:
$l1 = (($l3 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l4))[1]);
B16:
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return $l1;
}
}
