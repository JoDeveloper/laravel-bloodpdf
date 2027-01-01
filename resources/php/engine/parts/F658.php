<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F658 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 8);
$l4 = (namespace\__loadI64($l1 + 2648));
$l5 = (\is_int($v64 = $l4 - $l2) ? $v64 : namespace\__sub64($l4, $l2));
$l4 = ((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l2 = (((($l2 * 920) & 0xFFFFFFFF)) + 600) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B15; }
$t3 = namespace\__loadI64((((namespace\__loadI32($l1 + 2640)) + $l2) & 0xFFFFFFFF));
F808::run(($l3 + 8) & 0xFFFFFFFF, $t3);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l2 = ($l2 + 920) & 0xFFFFFFFF;
continue 1;
}
B15:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 8)));
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
