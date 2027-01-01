<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1934 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = namespace\__loadI64((($l0 + 3564) & 0xFFFFFFFF));
$t1 = namespace\__loadI32((($l0 + 3572) & 0xFFFFFFFF));
$l2 = (F1935::run($t0, $t1, $l1));
if (((($l2 & 255) !== 1))) { goto B8; }
$s0 = (((($l2 >> 32) & 4294967295)) & 0xFFFFFFFF);
return $s0;
B8:
$l2 = (namespace\__loadI64($l1 + 16));
$t5 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t5;
$l5 = ($l4 & 0xFFFFFFFF);
$t6 = namespace\__loadI32($l1);
$l6 = ($l3) ? $l1 : $t6;
$l2 = (namespace\__loadI64($l0 + 3280));
$l1 = ((((($l2 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 === 0))) === 0))) { goto B31; }
$s0 = 0;
return $s0;
B31:
$l3 = ((namespace\__loadI32($l0 + 3272)) + $l1) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t11 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l7 < -6917529027641081856));
if ((((($l8) ? (((($l7 >> 56) & 255)) & 31) : $t11) !== $l4))) { goto B38; }
if ((($l4 === 0))) { goto B37; }
$t14 = namespace\__loadI32($l3);
if ((((namespace\f21(($l8) ? $l3 : $t14, $l6, $l5)) === 0))) { goto B37; }
B38:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 4294967264) & 0xFFFFFFFF;
continue 1;
B37:
break;
}
return (namespace\__loadI32((($l3 + 24) & 0xFFFFFFFF)));
}
}
