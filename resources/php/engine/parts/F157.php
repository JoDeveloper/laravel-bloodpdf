<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F157 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
if (((namespace\__loadI328U($l0)))) { goto B10; }
$l3 = 0;
$l4 = (namespace\__loadI64($l0 + 24));
$t3 = namespace\__loadI64($l0 + 16);
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t3;
if ((($l5 === 0))) { goto B10; }
$l2 = ($l0 + 8) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B23; }
F158::run($l1, $l2, $l3);
$t6 = namespace\__loadI64($l1 + 8);
$l4 = (\is_int($v64 = $l3 + $t6) ? $v64 : namespace\__add64($l3, $t6));
if (((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B9; }
$l0 = (namespace\__loadI32($l1));
$l3 = $l4;
continue 1;
}
B23:
$l2 = 0;
if ((($l0 === 0))) { goto B10; }
if (((((F159::run($l0)) & 1) === 0))) { goto B10; }
$l2 = (F160::run($l0)) ^ 1;
B10:
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B9:
namespace\f45(524991548, 31);
namespace\__trap();
}
}
