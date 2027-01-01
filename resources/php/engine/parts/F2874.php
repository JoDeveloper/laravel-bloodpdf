<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2874 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = $l0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === 0);
if ($t1) { break 2; }
do {
$t2 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l3);
F85::run($t4);
} while (false);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l0);
} while (false);
}
}
