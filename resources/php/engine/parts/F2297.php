<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2297 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
$l8 = 0;
$l9 = 0;
$l5 = ($l3 & 0xFFFFFFFF);
$l6 = (namespace\__loadI32($l0));
$l7 = (namespace\__loadI64($l0 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B10; }
$l8 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t4) !== $l3))) { goto B15; }
$t6 = namespace\__loadI32($l6);
if ((((namespace\f21(($l9) ? $l6 : $t6, $l1, $l5)) === 0))) { goto B9; }
B15:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
B10:
F343::run($l0, $l1, 0, $l3, 0);
B9:
}
}
