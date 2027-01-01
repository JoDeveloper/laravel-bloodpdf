<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2085 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = (namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF)));
$t1 = namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? (((($l1 >> 56) & 255)) & 31) : $t1;
if (((((int)(($l1 === 0))) === 0))) { goto B7; }
$l3 = 0;
goto B6;
B7:
$t3 = namespace\__loadI32($l0);
$l3 = (F1750::run(($l2) ? $l0 : $t3, $l1, 0));
B6:
$l1 = (namespace\__loadI64($l0 + 56));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B25; }
$l2 = ((namespace\__loadI32($l0 + 48)) + $l4) & 0xFFFFFFFF;
$t8 = namespace\__loadI32($l2);
$l5 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$l6 = (int)(($l5 < -6917529027641081856));
$t10 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l3 = (F1750::run(($l6) ? $l2 : $t8, ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t10, 1)) | $l3;
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B25:
return $l3;
}
}
