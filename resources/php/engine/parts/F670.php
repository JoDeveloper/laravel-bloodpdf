<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F670 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__zero24($l4 + 8);
$l5 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
$l2 = ((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l3 = (((((($l3 * 920) & 0xFFFFFFFF)) + $l1) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B12; }
$t1 = namespace\__loadI64($l3);
F836::run(($l4 + 8) & 0xFFFFFFFF, $t1);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
B12:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 8)));
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
