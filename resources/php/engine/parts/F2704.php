<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2704 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l2 = (\is_int($v64 = $l2 + -8) ? $v64 : namespace\__add64($l2, -8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + 8) ? $v64 : namespace\__add64($l2, 8));
$l4 = $l1;
$l1 = namespace\__rotl64((namespace\__mul64($l4, -4078282918271054303)), 56);
if (((($l1 ^ \PHP_INT_MIN) < (184467440738 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
F2703::run($l3, $l4, $l2);
$l2 = (namespace\__loadI64($l3));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
