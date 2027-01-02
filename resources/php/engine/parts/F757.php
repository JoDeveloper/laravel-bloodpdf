<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F757 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI6432U($l0);
namespace\f2422(($l4 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 104, 8, $l3);
$l3 = (namespace\__loadI32($l4 + 8));
$l2 = (namespace\__loadI64($l4 + 16));
namespace\__store24($l0, (namespace\__loadI64($l4 + 24)), $l2, $l3);
$l0 = ($l3 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B17; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
namespace\f115($l0);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
B17:
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
