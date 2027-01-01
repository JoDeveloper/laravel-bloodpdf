<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3246 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = ($l0 + 96) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l1 === 0);
if ($t1) { break 2; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
F64::run($l3);
$l3 = ($l3 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l0);
} while (false);
}
}
