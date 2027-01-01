<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1983 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l5 = 0;
$l1 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l3 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l0);
$l2 = ($l2) ? $l0 : $t2;
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== $l1))) { goto B16; }
$l1 = $l3;
goto B15;
B16:
$l0 = (namespace\__loadI328U($l2));
if ((($l0 === 64))) { goto B15; }
$l5 = $l0 | 32;
$l4 = $l4 & 255;
if ((($l4 !== 118))) { goto B14; }
if ((($l5 < 98))) { goto B14; }
B15:
$s0 = (int)((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
return $s0;
B14:
$l4 = (($l0 === 46)) ? 48 : (((((($l0 + 4294967248) & 0xFFFFFFFF) & 255) < 10)) ? 48 : ((($l4 === 48)) ? $l5 : 0));
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
return $s0;
}
}
