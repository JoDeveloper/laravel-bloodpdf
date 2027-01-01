<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1950 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l1 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
F721::run($l0);
$l0 = ($l0 + 232) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
