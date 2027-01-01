<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F294 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l0 = ($l0 + 1610) & 0xFFFFFFFF;
$l2 = $l2 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
__storeI328($l0, $l2);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l0 = ($l0 + 1624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
