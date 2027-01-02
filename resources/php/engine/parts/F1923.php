<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1923 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B1; }
F1907::run($l0, $l1);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
B1:
}
}
