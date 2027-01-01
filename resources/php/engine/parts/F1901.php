<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1901 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
F1889::run($l0, $l1);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
