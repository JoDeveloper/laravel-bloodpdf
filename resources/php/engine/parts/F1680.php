<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1680 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l3 = ($l3 + 4294967216) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$t0 = namespace\__loadI32($l6);
$l7 = ((int)(($l4 !== 0))) & ((int)(($t0 !== 0)));
if ((($l7 === 0))) { goto B5; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l3 = ($l3 + 80) & 0xFFFFFFFF;
if (((((F1032::run($l0, $l1, $l2, $l3, $l5, $l6)) & 1) === 0))) { continue 1; }
break;
}
B5:
return $l7;
}
}
