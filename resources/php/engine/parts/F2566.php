<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2566 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2563::run($l3);
$l5 = (((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : 1;
namespace\f20($l4, $l2, 0, $l5, 0);
if ((!(($l1 ^ \PHP_INT_MIN) < (281474976710656 ^ \PHP_INT_MIN)))) { goto B10; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((namespace\__ltu64(($l5 | $l2), 4294967296))) { goto B16; }
if ((((namespace\__loadI64($l4 + 8)) !== 0))) { goto B9; }
B16:
if ((((-9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
namespace\__storeI64($l0, $l1);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $l1 + 8) ? $v64 : namespace\__add64($l1, 8)));
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
B10:
F24::run(7, $l3);
namespace\__trap();
B9:
F24::run(7, $l3);
namespace\__trap();
B8:
F24::run(7, $l3);
namespace\__trap();
}
}
