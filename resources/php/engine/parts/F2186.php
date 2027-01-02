<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2186 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B2; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
namespace\f64($l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B2:
}
}
