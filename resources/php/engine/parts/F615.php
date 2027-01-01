<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F615 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = (namespace\__loadI64($l0 + 40));
$l4 = 0;
$l5 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l4))) { goto B9; }
$l4 = $l3;
goto B6;
B9:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$t2 = namespace\__loadI32($l0 + 32);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
if (((((F769::run(($t2 + $l5) & 0xFFFFFFFF, $l1, $l2, 0)) & 1) === 0))) { continue 1; }
break;
}
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
B6:
return (int)((($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
}
}
