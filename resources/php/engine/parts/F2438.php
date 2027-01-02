<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2438 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI32($l0));
$l5 = 32;
$l6 = (namespace\__loadI64($l0 + 8));
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B11; }
F2437::run(($l3 + 4) & 0xFFFFFFFF, ($l4 + $l5) & 0xFFFFFFFF, $l1, $l2);
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B17; }
namespace\__store24($l3 + 8, 0, $l7, $l4);
F2071::run(($l3 + 8) & 0xFFFFFFFF, $l7, $l7, 3898545973);
$l4 = (namespace\__loadI32($l3 + 8));
$l7 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l7, $l4);
B17:
$t8 = namespace\__loadI32($l3 + 4);
namespace\__storeI32((($l4 + $l5) & 0xFFFFFFFF), $t8);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
B11:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
