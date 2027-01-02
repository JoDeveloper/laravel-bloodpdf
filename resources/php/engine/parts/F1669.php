<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1669 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l2);
$l4 = ($l4) ? $l2 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l1 === 0))) === 0))) { goto B12; }
$s0 = 0;
return $s0;
B12:
$l3 = (namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l3 < -6917529027641081856));
if ((((($l2) ? (((($l3 >> 56) & 255)) & 31) : $t5) !== $l5))) { goto B19; }
if ((($l5 === 0))) { goto B18; }
$t8 = namespace\__loadI32($l0);
if ((((namespace\f21(($l2) ? $l0 : $t8, $l4, $l6)) === 0))) { goto B18; }
B19:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 32) & 0xFFFFFFFF;
continue 1;
B18:
break;
}
return ((namespace\__loadI6432U($l0 + 24)) << (32 & 63)) | 1;
}
}
