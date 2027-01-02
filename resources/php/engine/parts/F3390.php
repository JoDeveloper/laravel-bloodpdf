<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3390 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
if ((($l2 === 0))) { goto B3; }
$l3 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B7; }
if ((((namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF))) === 0))) { goto B12; }
namespace\f80((namespace\__loadI6432U($l3)));
B12:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l3 = ($l3 + 64) & 0xFFFFFFFF;
continue 1;
}
B7:
namespace\f80($l0);
B3:
}
}
