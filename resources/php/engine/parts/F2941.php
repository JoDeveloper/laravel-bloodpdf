<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2941 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B7; }
$l2 = (namespace\__loadI64($l0 + 8));
if ((($l2 !== 0))) { goto B11; }
namespace\__zero24($l0);
goto B7;
B11:
$t4 = namespace\__loadI32($l0);
namespace\f2422(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 240, 8, 1);
$l3 = (namespace\__loadI32($l1 + 8));
$l2 = (namespace\__loadI64($l1 + 16));
namespace\__store24($l0, (namespace\__loadI64($l1 + 24)), $l2, $l3);
$l0 = ($l3 + 72) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B7; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
namespace\f115($l0);
$l0 = ($l0 + 240) & 0xFFFFFFFF;
continue 1;
}
B7:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
