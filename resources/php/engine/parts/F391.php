<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F391 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B9; }
namespace\f93(($l3 + 24) & 0xFFFFFFFF, 22);
namespace\f94(($l3 + 24) & 0xFFFFFFFF, 1089599, 15);
$t1 = namespace\__loadI32($l0);
F740::run(($l3 + 24) & 0xFFFFFFFF, $t1);
F734::run($l3, ($l3 + 24) & 0xFFFFFFFF);
$l4 = (namespace\__loadI32($l3));
$l5 = (namespace\__loadI64($l3 + 8));
$l6 = (namespace\__loadI64($l3 + 16));
$l7 = (namespace\f69($l2, 24, 503607319));
namespace\__store24($l7, $l6, $l5, $l4);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
B9:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
