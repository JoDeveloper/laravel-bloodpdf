<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3167 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
if ((($l2 === 0))) { goto B2; }
$l3 = ($l0 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B6; }
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
namespace\f64($l3);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
B6:
namespace\f80($l0);
B2:
}
}
