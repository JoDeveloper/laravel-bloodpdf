<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1111 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (((((namespace\f923($l1, 1247528)) & 1) === 0))) { goto B9; }
$l3 = (namespace\__loadI64($l1 + 16));
$t3 = namespace\__loadI64($l1 + 8);
$l3 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3;
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
$l3 = 0;
namespace\f67(($l2 + 16) & 0xFFFFFFFF, $l1, 0, $l4);
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__storeI64($l2 + 72, $l4);
namespace\__storeI64($l2 + 64, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l2 + 56, (namespace\__loadI64($l2 + 16)));
F925::run($l2, ($l2 + 56) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 8));
$l6 = (namespace\__loadI64($l2));
if ((($l4 < 1))) { goto B35; }
namespace\f64(($l2 + 56) & 0xFFFFFFFF);
B35:
$l4 = 0;
if ((($l6 !== 1))) { goto B8; }
$l4 = \unpack('q', \pack('e', (namespace\__fdiv((\unpack('e', \pack('q', $l5))[1]), (100.0)))))[1];
$l3 = 1;
goto B8;
B13:
namespace\f45(68088602, 9);
namespace\__trap();
B9:
F925::run(($l2 + 40) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l2 + 48));
$l3 = (namespace\__loadI64($l2 + 40));
B8:
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
