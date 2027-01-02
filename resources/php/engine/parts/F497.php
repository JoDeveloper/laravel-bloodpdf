<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F497 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B9; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B6; }
$t2 = namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF));
F831::run($l1, $l4, $t2);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B9:
$l7 = (namespace\__loadI64((($l2 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l6 + 24, $l7);
namespace\__storeI64($l6 + 16, (namespace\__loadI64((($l2 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l6 + 8, (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF))));
if ((($l7 > 0))) { goto B31; }
if ((($l7 !== -5764607523034234880))) { goto B30; }
B31:
namespace\f115(($l6 + 8) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l6 + 24));
B30:
$t9 = namespace\__loadI32($l6 + 8);
$t10 = namespace\__loadI32($l6 + 12);
$t11 = namespace\__loadI64($l6 + 16);
F829::run($l0, $l2, $t9, $t10, $t11, $l7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 1;
}
B6:
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
