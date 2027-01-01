<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2267 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = $l3;
F2099::run($l2, $l5);
$t0 = namespace\__loadI64($l0 + 8);
$l6 = (\is_int($v64 = $l1 + $t0) ? $v64 : namespace\__add64($l1, $t0));
if (((($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
$l1 = (namespace\__loadI64($l2 + 8));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B8; }
$l7 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B20; }
namespace\__store24($l4 + 8, 0, $l1, $l7);
F534::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l1, 2023233473);
$l7 = (namespace\__loadI32($l4 + 8));
$l1 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l2, (namespace\__loadI64($l4 + 24)), $l1, $l7);
B20:
namespace\__storeI64((($l7 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
F726::run($l0, $l5);
namespace\f98($l0, 1094106, 7);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
B9:
namespace\f45(1011616736, 11);
namespace\__trap();
B8:
namespace\f48(1011616736, 7);
namespace\__trap();
}
}
