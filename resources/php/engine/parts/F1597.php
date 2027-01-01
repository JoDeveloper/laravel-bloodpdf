<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1597 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l3 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l2);
$l4 = ($l4) ? $l2 : $t2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l3))) { goto B15; }
$l3 = $l1;
goto B12;
B15:
$l7 = (namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l7 < -6917529027641081856));
if ((((($l2) ? (((($l7 >> 56) & 255)) & 31) : $t5) !== $l5))) { goto B21; }
if ((($l5 === 0))) { goto B12; }
$t8 = namespace\__loadI32($l0);
if ((((namespace\f21(($l2) ? $l0 : $t8, $l4, $l6)) === 0))) { goto B12; }
B21:
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l0 = ($l0 + 48) & 0xFFFFFFFF;
continue 1;
}
B12:
return (int)((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
