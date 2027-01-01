<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2014 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0.0;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l2))) { goto B8; }
$l2 = $l1;
goto B5;
B8:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l3 = (namespace\__loadF64($l0));
$l0 = ($l0 + 40) & 0xFFFFFFFF;
if (((((int)(($l3 > (0.25)))) === 0))) { continue 1; }
break;
}
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
B5:
return (int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
