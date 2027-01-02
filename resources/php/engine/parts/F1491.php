<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1491 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l1 = (namespace\__loadI64($l0 + 40));
$l2 = 0;
$l3 = 106;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l2))) { goto B10; }
$l2 = $l1;
goto B7;
B10:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l4 = ((namespace\__loadI32($l0 + 32)) + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) !== 3))) { continue 1; }
break;
}
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
B7:
return (int)((($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
