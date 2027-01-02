<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1668 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = namespace\__loadI6432U($l0);
namespace\f2422(($l3 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 32, 8, 3975276861);
$l4 = (namespace\__loadI32($l3 + 8));
$l2 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l2, $l4);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B17; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
namespace\f115($l4);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B17:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
