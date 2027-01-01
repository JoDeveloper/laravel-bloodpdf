<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2237 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 80));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B12; }
namespace\f97(($l2 + 24) & 0xFFFFFFFF, 22);
namespace\f98(($l2 + 24) & 0xFFFFFFFF, 1088764, 15);
$t3 = namespace\__loadI32((((namespace\__loadI32($l0 + 72)) + $l4) & 0xFFFFFFFF));
F728::run(($l2 + 24) & 0xFFFFFFFF, $t3);
F264::run($l2, ($l2 + 24) & 0xFFFFFFFF);
$l5 = (namespace\__loadI32($l2));
$l6 = (namespace\__loadI64($l2 + 8));
$l7 = (namespace\__loadI64($l2 + 16));
$l8 = (namespace\f74($l1, 24, 503607319));
namespace\__store24($l8, $l7, $l6, $l5);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
B12:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
