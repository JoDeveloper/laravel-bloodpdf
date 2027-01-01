<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2318 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l2 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
if (((((int)(($l1 === 0))) === 0))) { goto B6; }
$s0 = $l2;
return $s0;
B6:
$l3 = (F2320::run($l0, $l3));
$l0 = ($l0 + 624) & 0xFFFFFFFF;
$l2 = namespace\__add64($l2, (((int)(($l3 === 0)))));
if (((($l2 ^ \PHP_INT_MIN) < (4096 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
return 4096;
}
}
