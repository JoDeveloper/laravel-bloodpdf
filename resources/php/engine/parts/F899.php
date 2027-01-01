<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F899 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
namespace\__zero24($l6 + 8);
namespace\f98(($l6 + 8) & 0xFFFFFFFF, 1093284, 16);
F713::run(($l6 + 8) & 0xFFFFFFFF, $l1 & 255);
$l1 = $l2 & 1;
namespace\f98(($l6 + 8) & 0xFFFFFFFF, ($l1) ? 1061387 : 1061422, ($l1) ? 34 : 33);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l7))) { goto B13; }
if ((($l7 === 0))) { goto B18; }
namespace\f99(($l6 + 8) & 0xFFFFFFFF, 32);
B18:
$t2 = namespace\__loadF64($l3);
F716::run(($l6 + 8) & 0xFFFFFFFF, $t2);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
B13:
F429::run(($l6 + 8) & 0xFFFFFFFF, 1219192, $l5);
namespace\f98(($l6 + 8) & 0xFFFFFFFF, 1068513, 23);
$l3 = (F903::run($l0, ($l6 + 8) & 0xFFFFFFFF));
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return $l3;
}
}
