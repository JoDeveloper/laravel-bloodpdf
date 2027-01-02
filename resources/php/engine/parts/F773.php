<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F773 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ((($l3 >= 256))) { goto B5; }
$l4 = 4294967295;
$t1 = namespace\__loadI64($l0 + 2352);
$l5 = (namespace\__loadI32((($l1 + 96) & 0xFFFFFFFF)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B9; }
$l4 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l5 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B9:
$t6 = namespace\__loadF64($l1);
$t7 = namespace\__loadF64($l1 + 8);
F668::run($l0, $l4, $l2, $t6, $t7);
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l1 + 40));
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B5; }
$t10 = namespace\__loadI32($l1 + 32);
F773::run($l0, ($t10 + $l3) & 0xFFFFFFFF, $l2, $l4);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
}
B5:
}
}
